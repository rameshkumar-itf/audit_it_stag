<?php

class Stock_Model extends CC_Model
{
	public function getRange($quantity){

		$this->db->select('*');
		$this->db->from('stock_management');
		$this->db->where(["user_id" => "0", "type" => "2"]);
		$result = $this->db->get()->result_array();
		
		$ids 		= '';
		$checkarray = [];
		
		if (count($result) >= $quantity) {
			if(count($result) > 0){
				for($i=0; $i<$quantity; $i++){
					if($i==0){
						$ids .= $result[$i]['id'];
					}else{
						if($i==($quantity-1)){		
							if(($result[$i]['id']-$result[$i-1]['id'])=='1'){
								$ids .= '-'.$result[$i]['id'];
							}else{
								$ids .= ','.$result[$i]['id'];
							}			
						}else{
							if(isset($result[$i+1]['id'])){
								$currentprevious 	= abs($result[$i]['id']-$result[$i-1]['id']);
								$currentnext 		= abs($result[$i]['id']-$result[$i+1]['id']);
								
								if(($currentprevious!='1' || $currentnext!='1') && !in_array($result[$i]['id'], $checkarray)){
									if($currentprevious!='1'){
										$ids .= ','.$result[$i]['id'];
									}elseif($currentnext!='1'){
										$ids .= '-'.$result[$i]['id'];
										$checkarray[] = $result[$i+1]['id'];
									}
								}elseif(in_array($result[$i]['id'], $checkarray)){
									$ids .= ','.$result[$i]['id'];
								}
							}
						}
					}
					
				}
			}
		}else{
			$ids = '';
		}
		
		return $ids;
	}

	public function getResellerRange($type, $requestdata,$count=0){

		$this->db->select('t1.*');
		$this->db->from('stock_management t1');	
		// $user_id = $this->getUserId();
		// if(isset($requestdata['id'])) 				$this->db->where('order_id', $requestdata['id']);
		if(isset($requestdata['user_id'])) 				$this->db->where('user_id', $requestdata['user_id']);
		// $this->db->where("user_id=$user_id");
		$this->db->where("coc_status='3'");
		$this->db->where("type='2'");
		// $this->db->where("user_id='NULL'",'OR');
		// $this->db->limit(1,0);
		// $this->db->order_by('id', 'ASC');	

		// SELECT * FROM `stock_management` WHERE user_id=0 || user_id=NULL ORDER BY id ASC LIMIT 0,1

		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			$column = ['id','inv_id','created_at','status','user_id','coc_type','delivery_type'];
			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);	
		}
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			$this->db->like('name', $searchvalue);
		}
			 			
		if ($type=='count') {
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			// elseif($type=='row') 	$result = $query->row_array();
			if($result){
			if($count>0){
				if($count==1){
					$result['allocate_start'] = $result[0]['id']; 
					$result['allocate_end'] = $result[0]['id']; 
				} else {
					
					$res_arr = array_column($result, 'id');
					foreach ($res_arr as $key => $val) {
						$arr_end = $val+($count-1);
					    $new_arr = range($val,$arr_end);    
					    $c = 0;
					    foreach($new_arr as $key1=>$val1){
					        if(in_array($val1,$res_arr)){
					            $c++;
					        }
					    }
					    if($c==$count){
					        $result['allocate_start'] = $val; 
							$result['allocate_end'] = $arr_end;
					        break;
					    }
					}
				}
			}
			}
		}
		
		return $result;
	}

	public function action($data){

		$requestdata['allocation_date'] = date('Y-m-d H:i:s');
		
		if($data['type']=='3'){
			$requestdata['coc_status'] 		= '4';	
		} 
		else if($data['type']=='6'){
			$requestdata['coc_status'] 		= '3';	
		}
		else if($data['type']=='4'){
			$requestdata['coc_status'] 		= '8';	
		}
		
		if(isset($data['coc_type'])) $requestdata['type']	= $data['coc_type'];
		if(isset($data['user_id'])) $requestdata['user_id']	= $data['user_id'];
		if(isset($data['inv_id'])) $requestdata['inv_id']	= $data['inv_id'];
		$requestdata['coc_orders_status']	= null;
		
		$requestdata1['admin_status']	= '1';

		if(isset($data['order_id'])) $inv_id	= $data['order_id'];
		
		$admin_id 	= $this->getUserID();
		$datetime	= date('Y-m-d H:i:s');
		$stocks = [];
		$diary 	= [];
		if(isset($requestdata)){
			if(isset($data['coc_type'])){
				if($data['coc_type']==1){

					$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - coc_type 1','step-1');
					$stockmanagement = $this->db->get_where('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'type' => '1'])->result_array();

					$checklastid 	= $this->db->order_by('id', 'desc')->get_where('stock_management')->row_array();
					$stock_log_lastid = $this->db->order_by('id', 'desc')->get_where('stock_log')->row_array();

					$log_data  		= [];
					$stock_count  	= count($stockmanagement);
					$start_id 		= '';
					$last_id 		= '';

					if ($stock_count > 0 && $stock_count >= $data['coc_count']) {

						$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic','stock count > request count');
						$update_start   = 0;
						$update_end 	= $data['coc_count'];

						$total_stock_id = array_column($stockmanagement, 'id');
						$ids = array_slice($total_stock_id, $update_start, $update_end);
						// print_r($ids);exit();
						$this->db->where_in('id', $ids);
						$result1 = $this->db->update('stock_management', $requestdata);
						if ($result1) {
							$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockmanage','stock updated in stockmanagement');
							
						}
						for ($i=0; $i < $update_end ; $i++) { 
							$stocks[] 	= $stockmanagement[$i]['id'];
							$diary[]	= [
											'admin_id' 	=> $admin_id, 
											'plumber_id'=> $data['user_id'], 
											'coc_id' 	=> $stockmanagement[$i]['id'], 
											'action' 	=> '6', 
											'type' 		=> '1',
											'datetime' 	=> $datetime
										];
						}
						$log_data = [];

					}elseif ($stock_count > 0 && $stock_count < $data['coc_count']) {

						$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic','request count > stock count  ');
						$coc_count 		= $data['coc_count'] - $stock_count;
						$update_start   = 0;
						$update_end 	= $stock_count;
						$total_stock_id = array_column($stockmanagement, 'id');
						$ids = array_slice($total_stock_id, $update_start, $update_end);

						$this->db->where_in('id', $ids);
						$result1 = $this->db->update('stock_management', $requestdata);
						if ($result1) {
							$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockmanage','stock updated in stockmanagement');
							
						}
						if ($stock_log_lastid !='' && $checklastid['id'] < $stock_log_lastid['range_end']) {
							$start_id 	= $stock_log_lastid['range_end']+1;
							$last_id  	= $stock_log_lastid['range_end']+$coc_count;
							$log_data 	= [
											'user_id' 		=> $data['user_id'],
											'stock' 		=> $data['coc_count'],
											'range_start' 	=> $start_id,
											'range_end' 	=> $last_id,
										];
						}else{
							$start_id  	= $checklastid['id']+1;
							$last_id  	= $checklastid['id']+$coc_count;
							$log_data 	= [
											'user_id' 		=> $data['user_id'],
											'stock' 		=> $data['coc_count'],
											'range_start' 	=> $start_id,
											'range_end' 	=> $last_id,
										];
						}
						
						$log_result = $this->db->insert('stock_log', $log_data);
						$log_id 	= $this->db->insert_id();
						if ($log_result) {
							$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockupdate','stock updated in stock log');
							
						}
						for ($i=0; $i < $update_end ; $i++) { 
							$stocks[] 	= $stockmanagement[$i]['id'];
							$diary[]	= [
											'admin_id' 	=> $admin_id, 
											'plumber_id'=> $data['user_id'], 
											'coc_id' 	=> $stockmanagement[$i]['id'], 
											'action' 	=> '6', 
											'type' 		=> '1',
											'datetime' 	=> $datetime
										];
						}
						

					}else{

						$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic','empty stock');
						if ($stock_log_lastid !='' && $checklastid['id'] < $stock_log_lastid['range_end']) {
							$start_id 	= $stock_log_lastid['range_end']+1;
							$last_id  	= $stock_log_lastid['range_end']+$data['coc_count'];
							$log_data 	= [
											'user_id' 		=> $data['user_id'],
											'stock' 		=> $data['coc_count'],
											'range_start' 	=> $start_id,
											'range_end' 	=> $last_id,
										];
						}else{
							$start_id  	= $checklastid['id']+1;
							$last_id  	= $checklastid['id']+$data['coc_count'];
							$log_data 	= [
											'user_id' 		=> $data['user_id'],
											'stock' 		=> $data['coc_count'],
											'range_start' 	=> $start_id,
											'range_end' 	=> $last_id,
										];
						}
						
						$log_result = $this->db->insert('stock_log', $log_data);
						$log_id 	= $this->db->insert_id();
						if ($log_result) {
							$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockupdate','stock updated in stock log');
							
						}

					}
					if (!empty($log_data)) {
						for ($i=$start_id; $i <= $last_id ; $i++) { 
							$requestdata['id'] = $i;
							$result1 = $this->db->insert('stock_management', $requestdata);
							$insertid = $this->db->insert_id();
							if ($result1) {
								$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockmanage','stock inserted in stockmanagement');
								
							}
							$stocks[] 	= $insertid;
							$diary[]	= [
											'admin_id' 	=> $admin_id, 
											'plumber_id'=> $data['user_id'], 
											'coc_id' 	=> $insertid, 
											'action' 	=> '6', 
											'type' 		=> '1',
											'datetime' 	=> $datetime
										];
						}
					}
	
				} else if($data['coc_type']==2) {

					$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - coc_type 2','step-1');
					$stockexplode1 = explode(',', $data['stock']);
					foreach($stockexplode1 as $explode1){
						$stockexplode2 = explode('-', $explode1);
						if(isset($stockexplode2[1])){
							for($i=$stockexplode2[0];$i<=$stockexplode2[1];$i++){
								$result1 	= $this->db->update('stock_management', $requestdata, ['id' => $i]);
								if ($result1) {
									$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockmanage','stock updated in stockmanagement');
									
								}
								$stocks[] 	= $i;
								$diary[]	= [
												'admin_id' 	=> $admin_id, 
												'plumber_id'=> $data['user_id'], 
												'coc_id' 	=> $i, 
												'action' 	=> '6', 
												'type' 		=> '1',
												'datetime' 	=> $datetime
												];
								// $this->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $data['user_id'], 'cocid' => $i, 'action' => '6', 'type' => '1']);
							}
						}else{
							$result1 	= $this->db->update('stock_management', $requestdata, ['id' => $stockexplode2[0]]);
							if ($result1) {
									$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - electronic - stockmanage','stock updated in stockmanagement');
									
								}
							$stocks[] 	= $stockexplode2[0];
							$diary[]	= [
											'admin_id' 	=> $admin_id, 
											'plumber_id'=> $data['user_id'], 
											'coc_id' 	=> $stockexplode2[0], 
											'action' 	=> '6', 
											'type' 		=> '1',
											'datetime' 	=> $datetime
											];
							// $this->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $data['user_id'], 'cocid' => $stockexplode2[0], 'action' => '6', 'type' => '1']);					
						}						
					}
				}
				$diary_update 	= $this->db->insert_batch('diary', $diary);
				if ($diary_update) {
					$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - diary comments',json_encode($diary));
				}else{
					$this->CC_Model->sentMail('azhaguthilip@itflexians.com','Purchase COC - diary comments','Error message - diary comments not updated');
				}
			}			
		
			$this->db->update('coc_orders', $requestdata1, ['id' => $data['order_id']]);
		}
		
		$result = $this->stockformat($stocks);
		return $result;
	}

	/* [09-12-2026] Admin COC Orders page (Allocate Certificates): give out the PSANs of an admin order (psan_orders row) the
	 * same way the plumber's purchase does (Purchasedoc_Model): claim free admin stock (user_id 0, psan_status 1) under a
	 * row lock, create new numbers for any shortfall (psan_stock_log), then close the PSAN order (admin_status 1).
	 * PSANs go to plumbers only (psan_status 4 = Allocated (Plumber)). Returns the numbers as range text (stockformat),
	 * '' when nothing was given out. No diary rows: diary.coc_id holds COC numbers, a PSAN number there would read as a COC. */
	public function psanAction($data){

		$userid 	= isset($data['user_id']) ? (int) $data['user_id'] : 0;
		$orderid 	= isset($data['psan_order_id']) ? (int) $data['psan_order_id'] : 0;
		$order 		= $this->db->get_where('psan_orders', ['id' => $orderid, 'admin_status' => '0'])->row_array();

		if(!$userid || !$order || (int) $order['user_id'] != $userid || (int) $order['quantity'] <= 0) return '';

		$qty 		= (int) $order['quantity'];
		$datetime 	= date('Y-m-d H:i:s');
		$stocks 	= [];

		$stockdata 	= [
			'psan_status' 			=> '4',
			'psan_orders_status' 	=> null,
			'user_id' 				=> $userid,
			'inv_id' 				=> $order['inv_id'],
			'allocation_date' 		=> $datetime,
			'allocatedby' 			=> $this->getUserID()
		];

		$this->db->trans_begin();

		try {

			/* 1. Lock & claim free pre-generated stock */
			$freerows 	= $this->db->query("SELECT id FROM psan_stock_management WHERE user_id = 0 AND psan_status = 1 ORDER BY id ASC LIMIT " . $qty . " FOR UPDATE")->result_array();
			$ids 		= array_column($freerows, 'id');

			if (!empty($ids)) {

				$this->db->where_in('id', $ids);
				$this->db->where('user_id', 0);
				$this->db->where('psan_status', '1');
				$this->db->update('psan_stock_management', $stockdata);

				if ($this->db->affected_rows() != count($ids)) {
					throw new Exception('PSAN allocation conflict: claimed ' . $this->db->affected_rows() . ' of ' . count($ids) . ' locked rows.');
				}

				$stocks = $ids;
			}

			/* 2. Shortfall: new PSAN numbers */
			$shortfall = $qty - count($stocks);

			if ($shortfall > 0) {

				$lastrow 	= $this->db->query("SELECT id FROM psan_stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE")->row_array();
				$nextid 	= ((int) (isset($lastrow['id']) ? $lastrow['id'] : 0)) + 1;
				$rangestart = $nextid;

				for ($i = 0; $i < $shortfall; $i++, $nextid++) {
					$row 		= $stockdata;
					$row['id'] 	= $nextid;
					$this->db->insert('psan_stock_management', $row);
					$stocks[] 	= $nextid;
				}

				$this->db->insert('psan_stock_log', [
					'user_id' 		=> $userid,
					'stock' 		=> $shortfall,
					'range_start' 	=> $rangestart,
					'range_end' 	=> $nextid - 1
				]);
			}

			$range = $this->stockformat($stocks);

			$this->db->update('psan_orders', [
				'admin_status' 	=> '1',
				'description' 	=> trim($order['description'] . ' ' . $range),
				'updated_at' 	=> $datetime,
				'updated_by' 	=> $this->getUserID()
			], ['id' => $orderid]);

			if ($this->db->trans_status() === FALSE) {
				throw new Exception('Transaction failed during PSAN allocation (deadlock or lock-wait timeout).');
			}

			$this->db->trans_commit();

		} catch (Exception $e) {

			$this->db->trans_rollback();
			log_message('error', 'Admin PSAN allocation failed - order ' . $orderid . ': ' . $e->getMessage());
			return '';
		}

		return $range;
	}

	public function getadminstock(){
		$this->db->select('*');
		$this->db->from('stock_management');
		$this->db->where(["user_id" => "0", "type" => "2"]);
		$result = $this->db->get()->result_array();

		return count($result);
	}

}