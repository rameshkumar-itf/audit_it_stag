<?php



class Coc_Ordermodel extends CC_Model

{

	public function getCocorderList($type, $requestdata){


		/* NEW DESIGN */
		// $this->db->select('t1.*');
		$select = ',inv.discount_percentage,inv.discount_amount';/* NEW CPD 27/12/2022 */
		$this->db->select('t1.*,inv.payment_date,inv.email_track,inv.sms_track,t2.name,t2.surname,t3.type, concat(t3.address, ",", t5.name) as address, t2.company, t4.type, cc.count,inv.msg_track'.$select);/* NEW CPD 27/12/2022 */

		$this->db->from('coc_orders t1');

		$this->db->join('invoice inv', 'inv.inv_id=t1.inv_id', 'left');

		$this->db->join('users_detail t2', 't1.user_id=t2.user_id', 'left');

		$this->db->join('users_address t3', 't1.user_id=t3.user_id AND t3.type="3"', 'left');

		$this->db->join('users t4', 't1.user_id=t4.id', 'left');

		$this->db->join('coc_count cc', 't1.user_id=cc.user_id');		

		$this->db->join('city t5', 't3.city=t5.id','left');		





		$this->db->where_in('inv.inv_type', ['1']);



		if(isset($requestdata['id'])) 				$this->db->where('t1.id', $requestdata['id']);

		if(isset($requestdata['userid'])) 			$this->db->where('t1.user_id', $requestdata['userid']);



		if(isset($requestdata['admin_status']) && $requestdata['admin_status']=='closed'){

			$this->db->where('admin_status!="0"');

		} else if(isset($requestdata['admin_status']) && isset($requestdata['admin_status']['0']) && isset($requestdata['admin_status']['1'])){             

             $this->db->where_in('admin_status', ['0','1']);

		} else {			

			$this->db->where('admin_status', '0');

		}



		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){

			$this->db->limit($requestdata['length'], $requestdata['start']);

		}

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			if(isset($requestdata['admin_status']) && $requestdata['admin_status']=='closed'){

				$column = ['t1.id','t1.description','t1.inv_id','t1.created_at','t1.status','t1.internal_inv','t2.name','t1.coc_type','t1.quantity','t1.delivery_type','t3.address','t1.tracking_no'];

			} else {

				$column = ['t1.id','t1.inv_id','t1.created_at','t1.status','t1.internal_inv','t2.name','t1.coc_type','t1.quantity','t1.delivery_type','t3.address','t1.tracking_no'];

			}

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);	

		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$this->db->group_start();

				$searchvalue = strtolower(trim($requestdata['search']['value']));

				if($searchvalue=='paid'){

					$this->db->where('t1.status', '1');

				}

				else if($searchvalue=='not paid'){

					$this->db->where('t1.status', '0');

				}

				else if($searchvalue=='electronic'){

					$this->db->where('t1.coc_type', '1');

				}

				else if($searchvalue=='paper based'){

					$this->db->where('t1.coc_type', '2');

				}

				else if($searchvalue=='collected at pirb'){

					$this->db->where('t1.delivery_type', '1');

				}

				else if($searchvalue=='by courier'){

					$this->db->where('t1.delivery_type', '2');

				}

				else if($searchvalue=='by register post'){

					$this->db->where('t1.delivery_type', '3');

				}			

				else {

					$this->db->like('concat(t2.name, " ", t2.surname)', $searchvalue);

					$this->db->or_like('concat(t3.address, ",", t5.name)', $searchvalue);

					$this->db->or_like('cc.count', $searchvalue);

					$this->db->or_like('t1.id', $searchvalue);

					$this->db->or_like('t1.inv_id', $searchvalue);

					$this->db->or_like('t1.internal_inv', $searchvalue);

					$this->db->or_like('t1.tracking_no', $searchvalue);

					$this->db->or_like('t1.created_at', date('Y-m-d',strtotime($searchvalue)));

				}

			$this->db->group_end();

		}

					

		if ($type=='count') {

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			//echo $this->db->last_query();die;

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}



	/* [09-12-2026] Admin COC Orders page (admin/cocstatement/cocorders): the COC orders listed as before (one row per
	 * coc_orders row - some old invoices have several - with the same inner join on coc_count), each with the PSAN part of
	 * its invoice (psan_orders), plus PSAN-only orders. getCocorderList is left as it is for its other callers (plumber
	 * pages, API). The COC fields come first where both exist.
	 * Row keys: id = coc_orders.id (empty for a PSAN-only order), psan_order_id, quantity = COC count, psan_quantity.
	 * Filters: id (coc_orders.id) or psan_order_id (PSAN-only order), admin_status 'closed' or pending (default). */
	public function getDocumentOrderList($type, $requestdata){

		$userid = 'IF(t1.id IS NULL, po.user_id, t1.user_id)';

		/* Pending (0) while either part is still open, so a part that was not allocated can be retried */
		$adminstatus = 'IF(t1.admin_status = "0" OR po.admin_status = "0", "0", COALESCE(t1.admin_status, po.admin_status))';

		$this->db->select('
			t1.id, t1.coc_type, t1.delivery_type, t1.quantity, t1.cost_value, t1.delivery_cost, t1.admin_status as coc_admin_status,
			po.id as psan_order_id, po.quantity as psan_quantity, po.cost_value as psan_cost_value, po.admin_status as psan_admin_status,
			inv.inv_id, '.$userid.' as user_id, inv.payment_date, inv.email_track, inv.sms_track, inv.msg_track, inv.discount_percentage, inv.discount_amount,
			IF(t1.id IS NULL, po.status, t1.status) as status,
			IF(t1.id IS NULL, po.internal_inv, t1.internal_inv) as internal_inv,
			IF(t1.id IS NULL, po.tracking_no, t1.tracking_no) as tracking_no,
			IF(t1.id IS NULL, po.created_at, t1.created_at) as created_at,
			IF(t1.id IS NULL, po.created_by, t1.created_by) as created_by,
			CONCAT_WS(" and ", t1.description, po.description) as description,
			'.$adminstatus.' as admin_status,
			t2.name, t2.surname, t2.company, t4.type, concat(t3.address, ",", t5.name) as address, cc.count
		', false);

		$this->db->from('invoice inv');
		$this->db->join('coc_orders t1', 't1.inv_id=inv.inv_id', 'left');
		$this->db->join('psan_orders po', 'po.inv_id=inv.inv_id', 'left');
		$this->db->join('users_detail t2', $userid.'=t2.user_id', 'left', false);
		$this->db->join('users_address t3', $userid.'=t3.user_id AND t3.type="3"', 'left', false);
		$this->db->join('users t4', $userid.'=t4.id', 'left', false);
		$this->db->join('coc_count cc', $userid.'=cc.user_id', '', false); /* inner, as getCocorderList */
		$this->db->join('city t5', 't3.city=t5.id', 'left');

		$this->db->where('inv.inv_type', '1');
		$this->db->where('(t1.id IS NOT NULL OR po.id IS NOT NULL)', null, false);

		if(isset($requestdata['id'])) 				$this->db->where('t1.id', $requestdata['id']);
		if(isset($requestdata['psan_order_id'])) 	$this->db->where(['po.id' => $requestdata['psan_order_id'], 't1.id' => NULL]);

		if(isset($requestdata['admin_status']) && $requestdata['admin_status']=='closed'){
			$this->db->where($adminstatus.' != "0"', null, false);
		} else {
			$this->db->where($adminstatus.' = "0"', null, false);
		}

		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		/* Same columns as the page's table (Total PSAN added after Total COC) */
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			$column = ['inv.inv_id','inv.inv_id','created_at','status','internal_inv','t2.name','t1.coc_type','t1.quantity','po.quantity','t1.delivery_type','t3.address','tracking_no'];
			if(isset($requestdata['admin_status']) && $requestdata['admin_status']=='closed') array_splice($column, 1, 0, 'description');

			$columnno 	= $requestdata['order']['0']['column'];
			$dir 		= (strtolower($requestdata['order']['0']['dir'])=='asc') ? 'asc' : 'desc';
			if(isset($column[$columnno])) $this->db->order_by($column[$columnno], $dir);
		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$this->db->group_start();

				$searchvalue = strtolower(trim($requestdata['search']['value']));

				if($searchvalue=='paid'){
					$this->db->where('inv.status', '1');
				}
				else if($searchvalue=='not paid'){
					$this->db->where('inv.status', '0');
				}
				else if($searchvalue=='electronic'){
					$this->db->where('t1.coc_type', '1');
				}
				else if($searchvalue=='paper based'){
					$this->db->where('t1.coc_type', '2');
				}
				else if($searchvalue=='psan'){
					$this->db->where('po.id IS NOT NULL', null, false);
				}
				else if($searchvalue=='collected at pirb'){
					$this->db->where('t1.delivery_type', '1');
				}
				else if($searchvalue=='by courier'){
					$this->db->where('t1.delivery_type', '2');
				}
				else if($searchvalue=='by register post'){
					$this->db->where('t1.delivery_type', '3');
				}
				else {
					$this->db->like('concat(t2.name, " ", t2.surname)', $searchvalue);
					$this->db->or_like('t2.company', $searchvalue);
					$this->db->or_like('concat(t3.address, ",", t5.name)', $searchvalue);
					$this->db->or_like('cc.count', $searchvalue);
					$this->db->or_like('t1.id', $searchvalue);
					$this->db->or_like('po.id', $searchvalue);
					$this->db->or_like('inv.inv_id', $searchvalue);
					$this->db->or_like('inv.internal_inv', $searchvalue);
					$this->db->or_like('inv.tracking_no', $searchvalue);
					$this->db->or_like('inv.created_at', date('Y-m-d',strtotime($searchvalue)));
				}

			$this->db->group_end();
		}

		if ($type=='count') {
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}

		return $result;
	}



	public function action($data){

		$adminid  = $this->getUserID();

		$settings 		= $this->db->get('settings_details')->row_array();

		$currency    	= $this->config->item('currency');

		// echo json_encode($data);exit;

		/* [09-12-2026] Admin COC Orders page: one invoice can hold COCs (coc_orders) and/or PSANs (psan_orders), like the
		 * plumber's Document Centre purchase (Purchasedoc_Model). quantity = COC count, psan_quantity = PSAN count. */
		$cocqty 	= isset($data['quantity']) ? (int) $data['quantity'] : 0;
		$psanqty 	= isset($data['psan_quantity']) ? (int) $data['psan_quantity'] : 0;
		$psancost 	= ($psanqty > 0 && isset($data['psan_cost_value'])) ? (float) $data['psan_cost_value'] : 0;
		$cocdesc 	= ($cocqty > 0) ? 'Purchase of '.$cocqty.' PIRB Certificate of Compliance' : '';
		$psandesc 	= ($psanqty > 0) ? 'Purchase of '.$psanqty.' PSAN(s)' : '';
		$psanvat 	= ($psanqty > 0) ? round($psancost * ((isset($data['vat_percentage']) ? (float) $data['vat_percentage'] : 0) / 100), 2) : 0;

		//[09-12-2026] if(isset($data['quantity'])) 		$requestdata['description'] 	= 'Purchase of '.$data['quantity'].' PIRB Certificate of Compliance';
		if(isset($data['quantity']) || isset($data['psan_quantity'])) 	$requestdata['description'] 	= implode(' and ', array_filter([$cocdesc, $psandesc]));

		if(isset($data['created_at'])) 	    $requestdata['created_at'] 		= date('Y-m-d H:i:s', strtotime($data['created_at']));

		if(isset($data['user_id']))			$requestdata['user_id'] 		= $data['user_id'];	

		if(isset($data['inv_id']))			$requestdata['inv_id'] 			= $data['inv_id'];	

		if(isset($data['coc_type'])) 		$requestdata['coc_type'] 		= $data['coc_type'];

		if(isset($data['delivery_type'])) 	$requestdata['delivery_type'] 	= $data['delivery_type'];

		if(isset($data['status'])) 			$requestdata['status'] 			= $data['status'];

		if(isset($data['internal_inv'])) 	$requestdata['internal_inv'] 	= $data['internal_inv'];

		if(isset($data['total_due'])) 		$requestdata['total_cost'] 	 	= $data['total_due'];

		if(isset($data['tracking_no'])) 	$requestdata['tracking_no']  	= $data['tracking_no'];

		//if(isset($data['email_track'])) 	$requestdata['email_track']  	= $data['email_track'];

		//if(isset($data['sms_track'])) 		$requestdata['sms_track']  		= $data['sms_track'];

		if(isset($data['status']) && $data['status']=='1') 	$requestdata['payment_date'] 	= date('Y-m-d', strtotime($data['payment_date']));

		if(isset($data['status']) && $data['status']=='0') 	$requestdata['payment_date'] 	= NULL;

		/* NEW DESIGN */
		$requestdata['msg_track']  			= (isset($data['msg_track']))  ? $data['msg_track']:0;
		$requestdata['sms_track']  			= (isset($data['sms_track']))  ? $data['sms_track']:0;
		$requestdata['email_track']  		= (isset($data['email_track']))  ? $data['email_track']:0;

		if(isset($requestdata)){	



			if(isset($data['total_due'])) unset($requestdata['total_cost']);



			$requestdata1 			= 	$requestdata;	

			

			if(isset($data['quantity'])) 		$requestdata1['quantity'] 		= $data['quantity'];

			if(isset($data['cost_value'])) 		$requestdata1['cost_value'] 	= $data['cost_value'];

			if(isset($data['delivery_cost'])) 	$requestdata1['delivery_cost'] 	= $data['delivery_cost'];

			if(isset($data['vat'])) 		    $requestdata1['vat'] 			= $data['vat'];

			if(isset($data['total_due'])) 		$requestdata1['total_due'] 		= $data['total_due'];

			$requestdata1['admin_status'] 	= (isset($data['admin_status']) && $data['admin_status']=='on') ? '2' : '0';

			if(isset($data['order_id']))		$requestdata1['id'] 				= $data['order_id'];

			/* [09-12-2026] coc_orders keeps only its own (COC) description; the invoice has both */
			if($psanqty > 0) 					$requestdata1['description'] 		= $cocdesc;

			/* NEW DESIGN */
			if(isset($requestdata['email_track'])) 	unset($requestdata1['email_track']);

			if(isset($requestdata['sms_track'])) 		unset($requestdata1['sms_track']);
		
			if(isset($requestdata['msg_track'])) 		unset($requestdata1['msg_track']);	
			/* NEW DESIGN */					


			/* NEW CPD - 27/12/2022 */
			if(($this->settings['cpd_mode']=='1') && ($data['type'] == '3'))
			{
				//Discount Calculation
				$actual_amount 		= $requestdata1['cost_value']+$requestdata1['delivery_cost']+$psancost; //[09-12-2026] + PSAN cost (discount below stays on the COC cost only)
				$actual_amount 		= number_format($actual_amount, 2,".","");
				$discount_percentage= (isset($requestdata['inv_id']) && $requestdata['inv_id']!='') ? $data['discount_percentage']:$data['rewards']['coc_discount'];
				$vat 				= $data['vat_percentage'];
				$discount_amount=0;
				if($discount_percentage > 0)
					$discount_amount 	= (($requestdata1['cost_value'])*($discount_percentage/100));
				$discount_amount 	= number_format($discount_amount, 2,".","");
				$cur_actual_amount 	= $actual_amount - $discount_amount;
				$vat_amount 		= (($cur_actual_amount)*($vat/100));
				$vat_amount			= number_format($vat_amount, 2,".","");
				$total_amount 		= $cur_actual_amount+$vat_amount;

				$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $discount_percentage;
				$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $discount_amount;
				$cpddata['vat'] = $cpddata1['vat'] 	= $vat_amount;
				$cpddata['total_due'] = $cpddata1['total_cost'] = number_format($total_amount, 2,".","");

				//[09-12-2026] coc_orders VAT = COC part only when PSANs are on the same invoice (as Purchasedoc_Model)
				if($psanqty > 0) $cpddata['vat'] = number_format($vat_amount - $psanvat, 2,".","");

				//echo '<pre>';print_r($cpddata1);print_r($cpddata);
			}



			if(isset($requestdata['inv_id']) && $requestdata['inv_id']!=''){

				// echo json_encode($requestdata);exit();

				if(isset($data['admin_status']) && $data['admin_status']=='on') $requestdata['order_status']  = '2';

				$diary_note = '0';
				if(isset($data['status']) && $data['status']=='1'){
					$inv_status 		= $this->db->select('status')->from('invoice')->where('inv_id', $requestdata['inv_id'])->get()->row_array();
					if($inv_status!='1' && $data['status']=='1')
						$diary_note = '1';
				}

				$result1 = $this->db->update('invoice', $requestdata,['inv_id'=>$requestdata['inv_id']]);	
				
				/* NEW CPD - 27/12/2022 */
				if(($this->settings['cpd_mode']=='1') && ($data['type'] == '3'))
					$result2 = $this->db->update('invoice', $cpddata1,['inv_id'=>$requestdata['inv_id']]);		

				/* [09-12-2026] PSAN-only orders have no coc_orders row */
				$cocpart = (isset($requestdata1['id']) && $requestdata1['id']!='');
				$result  = false;

				if($cocpart){
				$result = $this->db->update('coc_orders', $requestdata1,['id'=>$requestdata1['id']]);
				/* NEW CPD - 27/12/2022 */
				if(($this->settings['cpd_mode']=='1') && ($data['type'] == '3'))
					$result3 = $this->db->update('coc_orders', $cpddata,['id'=>$requestdata1['id']]);
				}

				/* [09-12-2026] PSAN part of the same invoice: same payment status, invoice number and cancel as the COC part */
				if(!empty($data['psan_order_id'])){
					$psanupdate = [
						'status' 		=> isset($requestdata['status']) ? $requestdata['status'] : '0',
						'internal_inv' 	=> isset($requestdata['internal_inv']) ? $requestdata['internal_inv'] : NULL,
						'payment_date' 	=> isset($requestdata['payment_date']) ? $requestdata['payment_date'] : NULL,
						'admin_status' 	=> (isset($data['admin_status']) && $data['admin_status']=='on') ? '2' : '0',
						'updated_at' 	=> date('Y-m-d H:i:s'),
						'updated_by' 	=> $adminid
					];
					if($psandesc!='') $psanupdate['description'] = $psandesc;

					$psanresult = $this->db->update('psan_orders', $psanupdate, ['id' => $data['psan_order_id'], 'inv_id' => $requestdata['inv_id']]);
					if(!$cocpart) $result = $psanresult;
				}

				if($diary_note=='1'){
					$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $data['user_id'], 'type' => '1', 'message' => "Invoice " . $requestdata['inv_id'] . " - Paid"]);
				}
				


				// $counnt = "count + 1";

				// $increase_count = $this->db->update('coc_count', $counnt,['user_id'=>$data['user_id']]);



				if (isset($data['admin_status']) && $cocpart && $cocqty > 0) { //[09-12-2026] only a COC part gives COCs back

					$this->db->set('count', 'count + '.$data['quantity'].'',FALSE);

					$this->db->where('user_id', $data['user_id']); 

					$increase_count = $this->db->update('coc_count'); 

					$coc_count 		= $this->db->select('count')->from('coc_count')->where('user_id', $data['user_id'])->get()->row_array();
					$request_log['user_id'] 		= $data['user_id'];
					$request_log['action']  		= 'count updated in COC log action';
					$request_log['previous_count'] 	= $coc_count['count'];
					$request_log['updated_count'] 	= $coc_count['count']+$data['quantity'];
					$request_log['up_down'] 		= '1';
					$this->db->insert('coc_count_log',$request_log);

				}



				if(isset($requestdata['order_status']) && $requestdata['order_status']  == '2' && $cocpart) { //[09-12-2026] isset: was an undefined-index notice on every non-cancel save

					$requestdata1['user_id'] =NULL;

                  $result2 = $this->db->update('coc_orders', $requestdata1,['id'=>$requestdata1['id']]);

				}

				

				// echo $this->db->last_query();exit;

			} else {
				/* NEW CPD - 27/12/2022 */
				if(($this->settings['cpd_mode']=='1') && ($data['type'] == '3'))
				{
					
					//Discount Calculation
					$actual_amount 		= $requestdata1['cost_value']+$requestdata1['delivery_cost']+$psancost; //[09-12-2026] + PSAN cost (discount below stays on the COC cost only)
					$actual_amount 		= number_format($actual_amount, 2,".","");
					$discount_percentage= $data['rewards']['coc_discount'];
					$vat 				= $data['vat_percentage'];

					$discount_amount=0;
					if($discount_percentage > 0)
						$discount_amount 	= (($requestdata1['cost_value'])*($discount_percentage/100));

					$discount_amount 	= number_format($discount_amount, 2,".","");
					$cur_actual_amount 	= $actual_amount - $discount_amount;
					$vat_amount 		= (($cur_actual_amount)*($vat/100));
					$vat_amount			= number_format($vat_amount, 2,".","");
					$total_amount 		= $cur_actual_amount+$vat_amount;


					$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $discount_percentage;
					$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $discount_amount;
					$cpddata['vat'] = $cpddata1['vat'] 	= $vat_amount;
					$cpddata['total_due'] = $cpddata1['total_cost'] = number_format($total_amount, 2,".","");

					//[09-12-2026] coc_orders VAT = COC part only when PSANs are on the same invoice (as Purchasedoc_Model)
					if($psanqty > 0) $cpddata['vat'] = number_format($vat_amount - $psanvat, 2,".","");

					//echo '<pre>';print_r($cpddata1);print_r($cpddata);exit;
				}

				//[09-12-2026] inv_type 1 (COC/PSAN purchase) set here instead of relying on the enum's first value
				//$result1 = $this->db->insert('invoice', $requestdata);
				$result1 = $this->db->insert('invoice', $requestdata + ['inv_type' => '1']);

				$inv_id = $this->db->insert_id();

				if(isset($data['status']) && $data['status']=='1')
					$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $data['user_id'], 'type' => '1', 'message' => "Invoice " . $inv_id . " - Paid"]);

				/* NEW CPD - 27/12/2022 */
				if(($this->settings['cpd_mode']=='1') && ($data['type'] == '3'))
					$result2 = $this->db->update('invoice', $cpddata1,['inv_id'=>$inv_id]);



				if(isset($data['total_due'])) unset($requestdata['total_cost']);

			

				$requestdata1 			= 	$requestdata;			

				$requestdata1['inv_id']	=	$inv_id;	

				if(isset($data['quantity'])) 		$requestdata1['quantity'] 		= $data['quantity'];

				if(isset($data['cost_value'])) 		$requestdata1['cost_value'] 	= $data['cost_value'];

				if(isset($data['delivery_cost'])) 	$requestdata1['delivery_cost'] 	= $data['delivery_cost'];

				if(isset($data['vat'])) 		    $requestdata1['vat'] 			= $data['vat'];
				if(isset($data['coc_type'])) 		$requestdata1['coc_type'] 		= $data['coc_type'];

				if(isset($data['total_due'])) 		$requestdata1['total_due'] 		= $data['total_due'];

				if(isset($requestdata['email_track'])) 	unset($requestdata1['email_track']);

				if(isset($requestdata['sms_track'])) 		unset($requestdata1['sms_track']);
				/* NEW DESIGN */
				if(isset($requestdata['msg_track'])) 		unset($requestdata1['msg_track']);

				/* [09-12-2026] coc_orders keeps only its own (COC) description; the invoice has both */
				if($psanqty > 0) 							$requestdata1['description'] = $cocdesc;


				//echo "<pre>";print_r($requestData);exit;

				/* [09-12-2026] COC part only when COCs are ordered (an admin order can be PSAN only) */
				$result 		= false;
				$coc_order_id 	= '';

				if($cocqty > 0){

				$result = $this->db->insert('coc_orders', $requestdata1);
				$coc_order_id = $this->db->insert_id();

				/* NEW CPD - 27/12/2022 */
				if(($this->settings['cpd_mode']=='1') && ($data['type'] == '3'))
					$result3 = $this->db->update('coc_orders', $cpddata,['id'=>$coc_order_id]);
				else if($psanqty > 0 && isset($data['vat'])) //[09-12-2026] posted VAT covers COC + PSAN: keep the COC part here
					$this->db->update('coc_orders', ['vat' => round((float) $data['vat'] - $psanvat, 2)], ['id' => $coc_order_id]);

				$this->db->set('count', 'count - '.$data['quantity'].'',FALSE);

				$this->db->where('user_id', $data['user_id']); 

				$decrease_count = $this->db->update('coc_count'); 

				$coc_count 		= $this->db->select('count')->from('coc_count')->where('user_id', $data['user_id'])->get()->row_array();

				$request_log['user_id'] 		= $data['user_id'];
				$request_log['action']  		= 'count updated in admin action';
				$request_log['previous_count'] 	= $coc_count['count'];
				$request_log['updated_count'] 	= $coc_count['count']-$data['quantity'];
				$request_log['up_down'] 		= '2';
				$this->db->insert('coc_count_log',$request_log);

				}

				/* [09-12-2026] PSAN part on the same invoice. Stock is given out later by Allocate Certificates
				 * (Stock_Model::psanAction), the same step as the COCs. No CPD discount on PSANs. */
				$psan_order_id = '';

				if($psanqty > 0){

					$psanorder = [
						'user_id' 		=> $requestdata['user_id'],
						'description' 	=> $psandesc,
						'quantity' 		=> $psanqty,
						'cost_value' 	=> $psancost,
						'vat' 			=> $psanvat,
						'total_due' 	=> isset($cpddata['total_due']) ? $cpddata['total_due'] : (isset($data['total_due']) ? $data['total_due'] : 0),
						'status' 		=> isset($requestdata['status']) ? $requestdata['status'] : '0',
						'inv_id' 		=> $inv_id,
						'internal_inv' 	=> isset($requestdata['internal_inv']) ? $requestdata['internal_inv'] : NULL,
						'admin_status' 	=> '0',
						'otherfee' 		=> 0,
						'payment_date' 	=> isset($requestdata['payment_date']) ? $requestdata['payment_date'] : NULL,
						'created_at' 	=> isset($requestdata['created_at']) ? $requestdata['created_at'] : date('Y-m-d H:i:s'),
						'updated_at' 	=> date('Y-m-d H:i:s'),
						'updated_by' 	=> $adminid
					];

					$psanresult 	= $this->db->insert('psan_orders', $psanorder);
					$psan_order_id 	= $this->db->insert_id();

					if($cocqty <= 0) $result = $psanresult;
				}



				if ($data['purchase_type'] == '4') {

					$userdata1	= 	$this->Company_Model->getList('row', ['id' => $requestdata['user_id'], 'type' => '4'], ['users', 'usersdetail']);

                    $pdf_title = 'PDF Invoice Company COC';

                    $pdf_title1 = $userdata1['company_name'] ?? '';

				} elseif ($data['purchase_type'] == '6') {
					//[09-12-2026] reseller (type 6) was looked up as a plumber (type 3), so no email address was found - same as the controller's allocate step
					$userdata1	= 	$this->Resellers_Model->getList('row', ['id' => $requestdata['user_id']], ['users', 'usersdetail']);

                    $pdf_title = 'PDF Invoice Reseller COC';

                    $pdf_title1 = $userdata1['company'] ?? '';

				} else {

					$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $requestdata['user_id'], 'type' => '3'], ['users', 'usersdetail']);

                   	//$pdf_title = 'PDF Invoice Plumber COC';
                   	$pdf_title = ($cocqty > 0 && $psanqty > 0) ? 'PDF Invoice Plumber COC and PSAN' : (($psanqty > 0) ? 'PDF Invoice Plumber PSAN' : 'PDF Invoice Plumber COC'); //[09-12-2026] same titles as Purchasedoc_Model

                    $pdf_title1 = ($userdata1['name'] ?? '')." ".($userdata1['surname'] ?? '');

				}



				//$request['status'] 		= 	'1';

				 if ($inv_id && $userdata1 || $inv_id && empty($userdata1)) {

					//$result 			= $this->db->update('invoice', $request, ['inv_id' => $inv_id,'user_id' => $requestdata['user_id']]);

				 	//$result 			= $this->db->update('coc_orders', $request, ['inv_id' => $inv_id,'user_id' => $requestdata['user_id'] ]);



				 	$template = $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();



				 	//[09-12-2026] the order inserted above (was the user's latest coc_orders row); none for a PSAN-only order
				 	//$orders = $this->db->select('*')->from('coc_orders')->where(['user_id' => $requestdata['user_id']])->order_by('id','desc')->get()->row_array();
				 	$orders = ($coc_order_id!='') ? $this->db->select('*')->from('coc_orders')->where(['id' => $coc_order_id])->get()->row_array() : [];
				// invoice PDF
				 	// print_r($orders);exit();

				 	//if ($orders != '') {
				 	if (!empty($orders)) {
				 		$coc_type_id= ($orders['coc_type']=='1') ? '14' : '13';
						$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id',$coc_type_id)->get()->row_array();
						$invoice_data['inv_id']		= $orders['inv_id'];
						$invoice_data['description']= $orders['description'];
						$invoice_data['quantity'] 	= $orders['quantity'];
						$invoice_data['cost_value'] = round($PDF_rate['amount'],2);
						//$invoice_data['total'] 		= $orders['total_due'];
						$invoice_data['total'] 		= ($psanqty > 0) ? $orders['cost_value'] : $orders['total_due']; //[09-12-2026] with PSANs the line is the COC cost only (as Purchasedoc_Model)
						$this->db->insert('invoice_line_items',$invoice_data);
						if($orders['coc_type']=='2'){
							$invoice_data1['inv_id']		= $orders['inv_id'];
							$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
							$invoice_data1['type']			= '7';
							$invoice_data1['quantity'] 		= '';
							$invoice_data1['cost_value'] 	= $orders['delivery_cost'];
							$invoice_data1['total'] 		= $orders['delivery_cost'];
							$this->db->insert('invoice_line_items',$invoice_data1);
						}
				 	}

				 	/* [09-12-2026] PSAN invoice line (rate 27), as Purchasedoc_Model */
				 	if ($psanqty > 0) {
				 		$PSAN_rate 	= $this->db->select('amount')->from('rates')->where('id', $this->config->item('psan'))->get()->row_array();
				 		$this->db->insert('invoice_line_items', [
				 			'inv_id' 		=> $inv_id,
				 			'type' 			=> '1',
				 			'description' 	=> $psandesc,
				 			'quantity' 		=> $psanqty,
				 			'cost_value' 	=> round(isset($PSAN_rate['amount']) ? $PSAN_rate['amount'] : 0, 2),
				 			'total' 		=> $psancost
				 		]);
				 	}

				 	/* NEW CPD - 27/12/2022 */
					//$cocreport = $this->cocreport($inv_id, $pdf_title,['mode' => $this->settings['cpd_mode'],'discount_text'=>'COC cost ']);
					$cocreport = $this->cocreport($inv_id, $pdf_title,['mode' => $this->settings['cpd_mode'],'discount_text'=>(($cocqty > 0) ? 'COC cost ' : 'PSAN cost ')]); //[09-12-2026]



					 //[09-12-2026] $orders is empty for a PSAN-only order
					 //$cocTypes = $orders['coc_type'];
					 //$mail_date = date("d-m-Y", strtotime($orders['created_at']));
					 $cocTypes 	= !empty($orders) ? $orders['coc_type'] : '';
					 $mail_date = date("d-m-Y", strtotime(!empty($orders) ? $orders['created_at'] : $requestdata['created_at']));


					/* NEW DESIGN - Admin Notification - 09/11/2023 */
                    $adminnotification = $this->Communication_Model->getList('row', ['id' => '17', 'msgstatus' => '1']);

                    //if($adminnotification)
                    if($adminnotification && !empty($orders)) //[09-12-2026] COC purchase message: only when COCs are ordered
                    {
                        $postdata['notification_id']    = '17';
                        $postdata['plumber_id']         = $requestdata['user_id'];

                        $body    = [
                                        '{Plumbers Name and Surname}'    => $pdf_title1,
                                        '{date of purchase}'             => $mail_date,
                                        '{Number of COC}'                => $orders['quantity'],
                                        '{COC Type}'        			 => $this->config->item('coctype')[$cocTypes]
                                   ];
                       
                        $postdata['body'] = serialize($body);

                        $this->Communication_Model->admin_notification_action($postdata);
                    }
                    /* NEW DESIGN - Admin Notification - End */
				 	// echo json_encode($cocTypes);exit();

					  

				 	

				 	 $array1 = ['{Plumbers Name and Surname}','{date of purchase}', '{Number of COC}','{COC Type}'];

					 


				 	// print_r($orders['quantity']);exit();
					//[09-12-2026] COC only: template 17 as before. With PSANs: template 35, the plumber's COC/PSAN purchase email (Purchasedoc_Model)
					if ($psanqty <= 0) {

					$array2 = [$pdf_title1, $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];



					$body = str_replace($array1, $array2, $template['email_body']);



				 	if ($template['email_active'] == '1') {



				 		$this->CC_Model->sentMail($userdata1['email'],$template['subject'],$body,$cocreport);

				 	}

					} else {

						$template35 = $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '35'])->get()->row_array();

						if ($template35 && !empty($userdata1['email'])) {

							$coctypes 			= $this->config->item('coctype');
							$purchase_details 	= '';

							if ($cocqty > 0) {
								$purchase_details .= '
									<p style="text-align: justify;">
										<span style="font-size: 10.5pt; font-family: Helvetica,sans-serif; color: #626262;">
											Number of COC Purchased: ' . $cocqty . '
										</span>
									</p>

									<p style="text-align: justify;">
										<span style="font-size: 10.5pt; font-family: Helvetica,sans-serif; color: #626262;">
											Type of COC: ' . htmlspecialchars(isset($coctypes[$cocTypes]) ? $coctypes[$cocTypes] : '', ENT_QUOTES, 'UTF-8') . '
										</span>
									</p>';
							}

							$purchase_details .= '
								<p style="text-align: justify;">
									<span style="font-size: 10.5pt; font-family: Helvetica,sans-serif; color: #626262;">
										Number of PSAN Purchased: ' . $psanqty . '
									</span>
								</p>';

							$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Purchased Document Type}', '{purchase_details}'];
							$array2 = [$pdf_title1, $mail_date, (($cocqty > 0) ? 'COC and PSAN' : 'PSAN'), $purchase_details];
							$body 	= str_replace($array1, $array2, $template35['email_body']);

							$this->CC_Model->sentMail($userdata1['email'], $template35['subject'], $body, $cocreport);
						}
					}

			 	}

			}

		}

		

		return $result;

	}



	

	public function autosearchPlumber($postData){

		

		$this->db->select('concat(ud.name, " ", ud.surname, " (", up.registration_no, ")") as name,cc.count,u.type,ud.status,u.id,up.coc_electronic');

		$this->db->from('users_detail ud');

		$this->db->join('users u', 'u.id=ud.user_id','inner');

		$this->db->join('users_plumber up', 'up.user_id=ud.user_id','inner');

		$this->db->join('coc_count cc', 'cc.user_id=ud.user_id','inner');

		//$this->db->where(['ud.status' => '1', 'u.type' => '3','up.coc_electronic'=>'1']);
		
		/*** Start ***/
		//Exist - Changed on 29/06/2022
		//$this->db->where(['u.type' => '3','up.coc_electronic'=>'1']);
		$this->db->where(['u.type' => '3']);
		/*** End  ***/

		$this->db->where_in('up.designation', ['4', '6']);
		/* 25/08/2022 */
		//$this->db->where_in('ud.status', ['1', '7']);
		$this->db->where_in('ud.status', $this->config->item('plumber_new_status'));




		$this->db->group_start();

			$this->db->like('ud.name',$postData['search_keyword']);

			$this->db->or_like('ud.surname',$postData['search_keyword']);		

			$this->db->or_like('up.registration_no',$postData['search_keyword']);

		$this->db->group_end();



		$this->db->group_by("ud.id");		

		$query = $this->db->get();

		$result = $query->result_array();

		

		return $result;

	}



	public function autosearchReseller($postData){

		

		$this->db->select('ud.status, concat(ud.name, " ", ud.surname, " (", ud.company, ")") as name,cc.count,u.id, "0" as coc_electronic');

		$this->db->from('users_detail ud');

		$this->db->join('users u', 'u.id=ud.user_id','inner');

		$this->db->join('coc_count cc', 'cc.user_id=ud.user_id','inner');

		$this->db->where(['ud.status' => '1', 'u.type' => '6']);

		

		$this->db->group_start();

			$this->db->like('ud.name',$postData['search_keyword']);

			$this->db->or_like('ud.surname',$postData['search_keyword']);

			$this->db->or_like('ud.company',$postData['search_keyword']);

		$this->db->group_end();

		

		$this->db->group_by("ud.id");

		

		$query = $this->db->get();

		$result = $query->result_array();



		$result_new = array();

		foreach ($result as $key => $value) {

			if($value['name']!='' && $value['status']==1){

				$result_new[] = $value;

			}

		}

		

		return $result_new;

	}



	public function autosearchCompany($postData){		

		$this->db->select('ud.status, concat(ud.company, " (", ud.reg_no, ")") as name,cc.count,u.id, "2" as coc_electronic');

		//$this->db->select('ud.status, concat(ud.company, " (", ud.reg_no, ")") as name,u.id, "2" as coc_electronic');

		$this->db->from('users_detail ud');

		$this->db->join('users u', 'u.id=ud.user_id','inner');

		$this->db->join('coc_count cc', 'cc.user_id=ud.user_id','inner');

		$this->db->where(['ud.status' => '1', 'u.type' => '4']);

		

		$this->db->group_start();

			$this->db->like('ud.company',$postData['search_keyword']);

		$this->db->group_end();

		

		$this->db->group_by("ud.id");

		

		$query = $this->db->get();

		$result = $query->result_array();



		// echo $this->db->last_query();

		// exit();



		$result_new = array();

		foreach ($result as $key => $value) {

			if($value['name']!='' && $value['status']==1){

				$result_new[] = $value;

			}

		}

		

		return $result_new;

	}

	

	public function autosearchAuditor($postData){

// print_r($postData);die;
		$currentdate = date('Y-m-d');

		$first_day_of_month = date('Y-m-01', strtotime($currentdate));

		$last_day_of_month = date('Y-m-t', strtotime($currentdate));

		if(isset($postData['province'])){

			$provincecitysuburbdata 	= trim($postData['province']).'@@@'.trim($postData['city']).'@@@'.trim($postData['suburb']);

			$provincecitydata 			= trim($postData['province']).'@@@'.trim($postData['city']);

			$provincedata 				= trim($postData['province']);

		}

		

		// $openaudit 	= 	',(

		// 					select count(sm.id) 

		// 					from stock_management sm

		// 					left join auditor_statement as ars on ars.coc_id=sm.id

		// 					where sm.auditorid=ud.user_id and (ars.auditcomplete=0 or ars.auditcomplete IS NULL)

		// 				) as openaudit';

		$openaudit 	= 	',(

							select count(sm.id) 

							from stock_management sm

							left join auditor_statement as ars on ars.coc_id=sm.id

							where sm.auditorid=ud.user_id and ars.auditcomplete=0

						) as openaudit';

						

		// $mtd 		= 	',(

		// 					select count(sm.id) 

		// 					from stock_management sm

		// 					where sm.auditorid=ud.user_id and month(audit_allocation_date) = '.date('m').' and year(audit_allocation_date) = '.date('Y').'

		// 				) as mtd';

		$mtd 		= 	',(

							select count(sm.id) 

		 					from stock_management sm

		 					where sm.auditorid=ud.user_id and audit_allocation_date >= '.$first_day_of_month.' and audit_allocation_date <= '.$last_day_of_month.'

		 				) as mtd';

		

		$this->db->select('

			u.id, 

			concat(ud.name, " ", ud.surname) as name,

			aa.allocation_allowed as allowedaudit,

			ud.installationtype, ud.specialisationtype,

			group_concat(concat_ws("@@@", p2.name, c2.name, s2.name, uaa.status) order by uaa.status desc separator "@-@") as arealist2

		'.$openaudit.$mtd);

		$this->db->from('users_detail ud');

		$this->db->join('users u', 'u.id=ud.user_id','inner');		

		$this->db->join('auditor_availability aa', 'aa.user_id=ud.user_id','left');

		$this->db->join('users_auditor_area uaa', 'uaa.user_id=ud.user_id','left');

		$this->db->join('province p2', 'uaa.province=p2.id','left');		

		$this->db->join('city c2', 'uaa.city=c2.id','left');				

		$this->db->join('suburb s2', 'uaa.suburb=s2.id','left');			

		/*** Exclude Plumbers - 01/10/2022 ***/
		if(isset($postData['plumber']) && !empty($postData['plumber']))		
		{
			$this->db->join('auditor_exclude_plumbers aep', 'ud.user_id = aep.auditor_id','left',false);
			$this->db->where('(NOT FIND_IN_SET("'.$postData['plumber'].'",aep.plumbers) OR aep.plumbers IS NULL)',NULL,FALSE);
		}
		/*** End ***/

		$this->db->where(['u.status' => '1','u.type' => '5','aa.status' => '1']);
		// if (isset($postData['code'])) {
		// 	print_r($postData['code']);exit();

		//     $ins_code = explode(',', $postData['code']);
		    
		//     $conditions = array();
		    
		//     foreach ($ins_code as $code) {
		//         $conditions[] = "FIND_IN_SET('" . trim($code) . "', installationtype)";
		//     }
		//     foreach ($ins_code as $code) {
		//         $conditions[] = "FIND_IN_SET('". trim($code) ."',specialisationtype)";
		//     }
		//     $this->db->where("(" . implode(" OR ", $conditions) . ")");
		// }

		    
		

		$this->db->group_start();

			$this->db->where(['ud.name !=' => '']);

			$this->db->or_where(['ud.surname !=' => '']);

		$this->db->group_end();

		if($postData['search_keyword'] =="all_list"){

		  $this->db->select("CONCAT(ud.name, ' ', ud.surname) as full_name");
			$this->db->order_by('full_name', 'ASC');

		}else{
			$this->db->group_start();

			$this->db->like('ud.name', $postData['search_keyword'], 'both');

			$this->db->or_like('ud.surname', $postData['search_keyword'], 'both');

		 $this->db->group_end();
		}

		

		
		

		$this->db->group_by("ud.id");

		

		if(isset($postData['auditorid'])) $this->db->where(['u.id' => $postData['auditorid']]);

		

		$this->db->having("openaudit < aa.allocation_allowed");

		

		if(!isset($postData['auditorid']) && isset($postData['row']) && $postData['row']=='1'){

			$this->db->having("arealist2 LIKE '%$provincecitysuburbdata%'");

		}

		

		$query 		= $this->db->get();
		

		if(isset($postData['row']) && $postData['row']=='1') 	$results = $query->row_array();

		else 													$results = $query->result_array();

		

		if(!isset($postData['row']) && isset($postData['province'])){

			$result		= [];



			foreach($results as $k => $res){
				// print_r($res);exit();
				$result[$k] 			= '0';

				$results[$k]['sort'] 	= '0';

				$results[$k]['color'] 	= '0';

				

				$arealist2 			= array_filter(explode('@-@', $res['arealist2']));

				$checklist 			= '';

				$checklistremove 	= '';

				

				$provincecityarray 	= [];

				$area_status 		= '';

				for($i=0; $i<count($arealist2); $i++){

					if(isset($arealist2[$i])){

						$arealist2explode = explode('@@@', $arealist2[$i]);

						$area2status = end($arealist2explode);

						array_pop($arealist2explode);

						$area2implode = implode('@@@', $arealist2explode);



						if($area2implode==$provincecitysuburbdata || $area2implode==$provincecitydata || $area2implode==$provincedata){

							if($area2status=='2'){

								$checklist = '0';

								$checklistremove = '1';	

								

								if($area2implode==$provincecitydata) $provincecityarray[] = $provincedata;

							}elseif($area2status=='1'){								

								if($area2implode==$provincecitysuburbdata) {

									$area_status  				= '1';

									$result[$k] 				= '5';

									$results[$k]['sort'] 		= '5';	

									$results[$k]['color'] 		= '5';

								}elseif($area2implode==$provincecitydata) {

									$area_status  				= '1';

									$result[$k] 				= '4';

									$results[$k]['sort'] 		= '4';	

									$results[$k]['color'] 		= '4';

								}elseif($area2implode==$provincedata){

									$area_status  				= '1';

									$result[$k] 				= '3';

									$results[$k]['sort'] 		= '3';

									$results[$k]['color'] 		= '3';

								}



								if($area2implode==$provincedata && in_array($area2implode, $provincecityarray)){

									$checklist = '0';

									$checklistremove = '1';	

									break;

								}else{

									$checklist = '1';

									$checklistremove = '0';

								}

							}

							

							if($area2implode==$provincecitysuburbdata)	break;

						}

					}

				}

				if (isset($postData['code']) && $area_status == '') {
					$ins_code = explode(',', $postData['code']);
					$installationtype 	= explode(',', $res['installationtype']);
					$specialisations 	= explode(',', $res['specialisationtype']);
					$code_match 		= [];
					foreach($installationtype as $inscode){
						if (in_array($inscode , $ins_code)) {
							array_push($code_match, 'true');
						}
					}
					foreach($specialisations as $inscode){
						if (in_array($inscode , $ins_code)) {
							array_push($code_match, 'true');
						}
					}
					if (empty($code_match)) {
						$area_status 			= '2';
						$result[$k] 			= '1';
						$results[$k]['sort'] 	= '1';	
						$results[$k]['color'] 	= '1';
					}
				}

				if ($area_status != '1' && $area_status != '2') {
					$result[$k] 			= '2';
					$results[$k]['sort'] 	= '2';
				}

				if($checklistremove=='1'){

					unset($result[$k]);

					unset($results[$k]);

				}elseif($checklist=='1'){

					//$result[$k] 			= '1';

					//$results[$k]['sort'] 	= '1';

					continue;

				}

			}

			

			

			array_multisort($result, SORT_DESC, $results);

		}

		// if (isset($postData['code'])) {
		// 	print_r($results);exit();
		// }
		return $results;

	}

	public function getFirstElectronicPurchaseDate($userid)
	{
		$row = $this->db
			->select('created_at')
			->from('coc_orders')
			->where('user_id', $userid)
			->where('coc_type', '1')
			->order_by('id', 'ASC')
			->limit(1)
			->get()
			->row_array();

		return $row;
	}


	public function getCocAvailable($userId)
	{
		// Get the plumber's purchase limit.
		$user = $this->db->select('coc_purchase_limit')->from('users_detail')->where('user_id', (int) $userId)->get()->row_array();

		if (!$user) {
			return [
				'purchase_limit'          => 0,
				'allocated_plumber'       => 0,
				'allocated_customer'      => 0,
				'pending_paper_orders'    => 0,
				'available_count'         => 0
			];
		}

		$purchaseLimit = (int) $user['coc_purchase_limit'];

		// Count COCs already allocated to the plumber and customer.
		$allocated = $this->db->select('coc_status, COUNT(*) AS total', false)->from('stock_management')
			->where('user_id', (int) $userId)
			->where_in('coc_status', ['4', '5'])
			->group_by('coc_status')
			->get()
			->result_array();

		$allocatedPlumber = 0;
		$allocatedCustomer = 0;

		foreach ($allocated as $row) {
			if ((int) $row['coc_status'] === 4) {
				$allocatedPlumber = (int) $row['total'];
			} elseif ((int) $row['coc_status'] === 5) {
				$allocatedCustomer = (int) $row['total'];
			}
		}

		// Get pending paper-based COC order quantities.
		$pendingOrder = $this->db
			->select('COALESCE(SUM(t1.quantity), 0) AS total', false)
			->from('coc_orders t1')
			->join('invoice inv', 'inv.inv_id = t1.inv_id', 'left')
			->where('t1.user_id', (int) $userId)
			->where('t1.admin_status', '0')
			->where('inv.inv_type', '1')
			->where('t1.coc_type', '2')
			->get()
			->row_array();

		$pendingPaperOrders = (int) ($pendingOrder['total'] ?? 0);

		// Calculate the available allocation count.
		$availableCount = max(0,$purchaseLimit - $allocatedPlumber - $allocatedCustomer	- $pendingPaperOrders);

		return [
			'purchase_limit'       => $purchaseLimit,
			'allocated_plumber'    => $allocatedPlumber,
			'allocated_customer'   => $allocatedCustomer,
			'pending_paper_orders' => $pendingPaperOrders,
			'available_count'      => $availableCount
		];
	}

}

