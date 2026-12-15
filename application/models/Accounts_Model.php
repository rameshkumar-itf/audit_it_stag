<?php

class Accounts_Model extends CC_Model
{
	public function getList($type, $requestdata=[])
	{	//echo $requestdata['page'];	
        $query=$this->db->select('
			t1.*,
        	t2.inv_id as inv_id2, sum(t2.total_due) as total_due, sum(t2.quantity) as quantity, sum(t2.cost_value) as cost_value, sum(t2.delivery_cost) as delivery_cost,
			t3.reg_no, t3.id, t3.name name, t3.surname surname, t3.company_name company_name, t3.vat_no vat_no, t3.email2, t3.home_phone,
			t4.type,t4.address,t4.province, t4.suburb, t4.city,t5.registration_no,sum(t6.cost_value) as invoice_cost,
			c1.name as orderstatusname
		');
        $this->db->from('invoice t1');
        $this->db->join('coc_orders t2','t2.inv_id = t1.inv_id', 'left');
        $this->db->join('users_detail t3', 't3.user_id = t1.user_id', 'left');
        $this->db->join('users_address t4', 't4.user_id = t1.user_id AND t4.type=1', 'left');
		$this->db->join('users_plumber t5', 't5.user_id = t1.user_id', 'left');
		$this->db->join('invoice_line_items t6', 't6.inv_id = t1.inv_id', 'left');
		$this->db->join('users u', 'u.id=t1.user_id', 'inner');
		$this->db->join('custom c1', 'c1.c_id=t1.order_status and c1.type="7"', 'left');
		if((isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='') || (isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='')	 )
			$this->db->join('stock_management sm', 'sm.inv_id=t1.inv_id', 'left');
		/* [01-12-2026] PSAN Range, like COC Range (psan_stock_management.inv_id is set when the PSAN is bought) */
		if((isset($requestdata['start_psan_range']) && $requestdata['start_psan_range']!='') || (isset($requestdata['end_psan_range']) && $requestdata['end_psan_range']!=''))
			$this->db->join('psan_stock_management psm', 'psm.inv_id=t1.inv_id', 'left');
		$this->db->where('u.type', '3');
		
		if(isset($requestdata['id'])) 		$this->db->where('t1.inv_id', $requestdata['id']);
		if(isset($requestdata['user_id'])) 	$this->db->where('t1.user_id', $requestdata['user_id']);
		/* 22/02/2023 */
		if(isset($requestdata['inv_type'])) 	$this->db->where('t1.inv_type', $requestdata['inv_type']);
		
		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if(isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') 			
			$this->db->where('DATE(t1.created_at) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));

		if(isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') 				
			$this->db->where('DATE(t1.created_at) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));

		if(isset($requestdata['reg_no']) && $requestdata['reg_no']!='') 
			$this->db->like('t5.registration_no', $requestdata['reg_no']);	

		if(isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='')
			$this->db->where('sm.id >=', $requestdata['start_coc_range']);

		if(isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='')	
			$this->db->where('sm.id <=', $requestdata['end_coc_range']);

		/* [01-12-2026] PSAN Range: plain id (12) or the displayed number (PSAN-2026-012), id = part after the last dash */
		if(isset($requestdata['start_psan_range']) && $requestdata['start_psan_range']!='')
			$this->db->where('psm.id >=', (int) substr(strrchr('-'.trim($requestdata['start_psan_range']), '-'), 1));

		if(isset($requestdata['end_psan_range']) && $requestdata['end_psan_range']!='')
			$this->db->where('psm.id <=', (int) substr(strrchr('-'.trim($requestdata['end_psan_range']), '-'), 1));

		/* [04-12-2026] Document Range radio filters by itself: COC = has coc_orders, PSAN = has psan_orders (same check as CC_Model invoice PDF) */
		if(isset($requestdata['rangetype']) && $requestdata['rangetype']=='coc')
			$this->db->where('EXISTS (SELECT 1 FROM coc_orders co WHERE co.inv_id = t1.inv_id)', null, false);

		if(isset($requestdata['rangetype']) && $requestdata['rangetype']=='psan')
			$this->db->where('EXISTS (SELECT 1 FROM psan_orders po WHERE po.inv_id = t1.inv_id)', null, false);

		if(isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range']!='')
			$this->db->where('t1.inv_id >=', $requestdata['start_invoice_range']);

		if(isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range']!='')	
			$this->db->where('t1.inv_id <=', $requestdata['end_invoice_range']);

		if(isset($requestdata['invstatus']) && $requestdata['invstatus']!='') 	
			$this->db->where_in('t1.status', $requestdata['invstatus']);

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['page'])){
				$page = $requestdata['page'];
				if($page=='plumberaccount'){
					$column = ['t1.description', 't1.inv_id', 't1.created_at', 't2.total_due', 't1.status', 't1.payment_date', 'c1.name'];
				}
			}else{
				$column = ['inv_id', 'created_at', 'name', 'registration_no', 'description', 'total_cost', 'internal_inv'];
			}			
			
			if(isset($requestdata['order']['2']['column']) && isset($requestdata['order']['2']['dir'])){
				$this->db->order_by("CASE 
			        WHEN (t1.status = '0' AND t1.order_status != '2') THEN 0 
			        WHEN (t1.status = '1' AND t1.order_status != '2') THEN 1 
			        WHEN t1.order_status = '2' THEN 2 
			        ELSE 3 
			    END ASC");
			    $this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
			else
			{
				if(isset($column[$requestdata['order']['0']['column']]) && $requestdata['order']['0']['dir'])
					$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
				if(isset($requestdata['order']['1']['column']) && isset($requestdata['order']['1']['dir']))
					$this->db->order_by($column[$requestdata['order']['1']['column']], $requestdata['order']['1']['dir']);
			}
		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			$this->db->group_start();			
				if(isset($requestdata['page'])){
					$page = $requestdata['page'];
					if($page=='plumberaccount'){
						$this->db->like('t1.description', $searchvalue);
						$this->db->or_like('t1.inv_id', $searchvalue);
						$this->db->or_like('DATE_FORMAT(t1.created_at,"%d-%m-%Y")', $searchvalue);
						$this->db->or_like('t2.total_due', $searchvalue);
					}
				}else{
					$this->db->like('t1.inv_id', $searchvalue);
					$this->db->or_like('t1.description', $searchvalue);
					$this->db->or_like('DATE_FORMAT(t1.created_at,"%d-%m-%Y")', $searchvalue);
					$this->db->or_like('t1.total_cost', $searchvalue);
					$this->db->or_like('t1.internal_inv', $searchvalue);
					$this->db->or_like('t3.name', $searchvalue);
					$this->db->or_like('t3.surname', $searchvalue);
					$this->db->or_like('t5.registration_no', $searchvalue);
				}
			$this->db->group_end();
		}
		
		$this->db->group_by('t1.inv_id');
		
		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();

			//echo $this->db->last_query();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
   
		return $result;
	}

	/* [07-12-2026] Admin Plumber Document Invoices list (admin/accounts/Accounts/DTAccounts) - copy of getList made fast for 196k+ invoices.
	   getList above is kept as it is (plumber accounts, API, PDF use it).
	   Step 1: count / page ids from invoice + users only, no GROUP BY, joined filters as EXISTS, LIMIT/OFFSET on the ids.
	   Step 2: the getList select/joins for only the ids of this page, same columns as getList. */
	public function getPlumberInvoiceList($type, $requestdata=[])
	{
		$this->db->select('t1.inv_id');
		$this->db->from('invoice t1');
		$this->db->join('users u', 'u.id=t1.user_id', 'inner');
		$this->db->where('u.type', '3');

		if(isset($requestdata['id'])) 		$this->db->where('t1.inv_id', $requestdata['id']);
		if(isset($requestdata['user_id'])) 	$this->db->where('t1.user_id', $requestdata['user_id']);
		if(isset($requestdata['inv_type'])) $this->db->where('t1.inv_type', $requestdata['inv_type']);

		/* created_at not wrapped in DATE() so the index can be used (same days as DATE(t1.created_at) >= / <=) */
		if(isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='')
			$this->db->where('t1.created_at >=', date('Y-m-d 00:00:00', strtotime($requestdata['start_date_range'])));

		if(isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='')
			$this->db->where('t1.created_at <', date('Y-m-d 00:00:00', strtotime($requestdata['end_date_range'].' +1 day')));

		if(isset($requestdata['reg_no']) && $requestdata['reg_no']!='')
			$this->db->where("EXISTS (SELECT 1 FROM users_plumber t5 WHERE t5.user_id = t1.user_id AND t5.registration_no LIKE '%".$this->db->escape_like_str($requestdata['reg_no'])."%' ESCAPE '!')", null, false);

		/* COC Range: same stock_management row must match start and end (as the getList join did) */
		$cocrange = [];
		if(isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='')
			$cocrange[] = 'sm.id >= '.$this->db->escape($requestdata['start_coc_range']);
		if(isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='')
			$cocrange[] = 'sm.id <= '.$this->db->escape($requestdata['end_coc_range']);
		if(count($cocrange) > 0)
			$this->db->where('EXISTS (SELECT 1 FROM stock_management sm WHERE sm.inv_id = t1.inv_id AND '.implode(' AND ', $cocrange).')', null, false);

		/* PSAN Range: plain id (12) or the displayed number (PSAN-2026-012), id = part after the last dash */
		$psanrange = [];
		if(isset($requestdata['start_psan_range']) && $requestdata['start_psan_range']!='')
			$psanrange[] = 'psm.id >= '.(int) substr(strrchr('-'.trim($requestdata['start_psan_range']), '-'), 1);
		if(isset($requestdata['end_psan_range']) && $requestdata['end_psan_range']!='')
			$psanrange[] = 'psm.id <= '.(int) substr(strrchr('-'.trim($requestdata['end_psan_range']), '-'), 1);
		if(count($psanrange) > 0)
			$this->db->where('EXISTS (SELECT 1 FROM psan_stock_management psm WHERE psm.inv_id = t1.inv_id AND '.implode(' AND ', $psanrange).')', null, false);

		if(isset($requestdata['rangetype']) && $requestdata['rangetype']=='coc')
			$this->db->where('EXISTS (SELECT 1 FROM coc_orders co WHERE co.inv_id = t1.inv_id)', null, false);

		if(isset($requestdata['rangetype']) && $requestdata['rangetype']=='psan')
			$this->db->where('EXISTS (SELECT 1 FROM psan_orders po WHERE po.inv_id = t1.inv_id)', null, false);

		if(isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range']!='')
			$this->db->where('t1.inv_id >=', $requestdata['start_invoice_range']);

		if(isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range']!='')
			$this->db->where('t1.inv_id <=', $requestdata['end_invoice_range']);

		if(isset($requestdata['invstatus']) && $requestdata['invstatus']!='')
			$this->db->where_in('t1.status', $requestdata['invstatus']);

		/* same search columns as getList; name / surname / reg no as EXISTS */
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue 	= $requestdata['search']['value'];
			$searchlike 	= "LIKE '%".$this->db->escape_like_str($searchvalue)."%' ESCAPE '!'";
			$this->db->group_start();
				$this->db->like('t1.inv_id', $searchvalue);
				$this->db->or_like('t1.description', $searchvalue);
				$this->db->or_like('DATE_FORMAT(t1.created_at,"%d-%m-%Y")', $searchvalue);
				$this->db->or_like('t1.total_cost', $searchvalue);
				$this->db->or_like('t1.internal_inv', $searchvalue);
				$this->db->or_where('EXISTS (SELECT 1 FROM users_detail t3 WHERE t3.user_id = t1.user_id AND (t3.name '.$searchlike.' OR t3.surname '.$searchlike.'))', null, false);
				$this->db->or_where('EXISTS (SELECT 1 FROM users_plumber t5 WHERE t5.user_id = t1.user_id AND t5.registration_no '.$searchlike.')', null, false);
			$this->db->group_end();
		}

		if($type=='count'){
			return $this->db->count_all_results();
		}

		$column = [
			't1.inv_id',
			't1.created_at',
			'(SELECT t3.name FROM users_detail t3 WHERE t3.user_id = t1.user_id LIMIT 1)',
			'(SELECT t5.registration_no FROM users_plumber t5 WHERE t5.user_id = t1.user_id LIMIT 1)',
			't1.description',
			't1.total_cost',
			't1.internal_inv'
		];

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			if(isset($requestdata['order']['2']['column']) && isset($requestdata['order']['2']['dir'])){
				$this->db->order_by("CASE
			        WHEN (t1.status = '0' AND t1.order_status != '2') THEN 0
			        WHEN (t1.status = '1' AND t1.order_status != '2') THEN 1
			        WHEN t1.order_status = '2' THEN 2
			        ELSE 3
			    END ASC", '', false);
				if(isset($column[$requestdata['order']['0']['column']]))
					$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir'], false);
			}else{
				if(isset($column[$requestdata['order']['0']['column']]) && $requestdata['order']['0']['dir'])
					$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir'], false);
				if(isset($requestdata['order']['1']['column']) && isset($requestdata['order']['1']['dir']) && isset($column[$requestdata['order']['1']['column']]))
					$this->db->order_by($column[$requestdata['order']['1']['column']], $requestdata['order']['1']['dir'], false);
			}
		}
		/* tie-break so pages do not repeat / skip rows (not needed when already sorted by invoice number) */
		if(!isset($requestdata['order']['0']['column']) || $requestdata['order']['0']['column']!='0' || isset($requestdata['order']['2']['column']))
			$this->db->order_by('t1.inv_id', 'asc');

		if(isset($requestdata['start']) && isset($requestdata['length']) && $requestdata['length'] > 0){
			$this->db->limit((int) $requestdata['length'], (int) $requestdata['start']);
		}

		$ids = array_column($this->db->get()->result_array(), 'inv_id');
		if(count($ids) == 0) return [];

		/* Step 2: same select / joins as getList, only for this page's ids, kept in step 1 order */
		$this->db->select('
			t1.*,
        	t2.inv_id as inv_id2, sum(t2.total_due) as total_due, sum(t2.quantity) as quantity, sum(t2.cost_value) as cost_value, sum(t2.delivery_cost) as delivery_cost,
			t3.reg_no, t3.id, t3.name name, t3.surname surname, t3.company_name company_name, t3.vat_no vat_no, t3.email2, t3.home_phone,
			t4.type,t4.address,t4.province, t4.suburb, t4.city,t5.registration_no,sum(t6.cost_value) as invoice_cost,
			c1.name as orderstatusname
		');
        $this->db->from('invoice t1');
        $this->db->join('coc_orders t2','t2.inv_id = t1.inv_id', 'left');
        $this->db->join('users_detail t3', 't3.user_id = t1.user_id', 'left');
        $this->db->join('users_address t4', 't4.user_id = t1.user_id AND t4.type=1', 'left');
		$this->db->join('users_plumber t5', 't5.user_id = t1.user_id', 'left');
		$this->db->join('invoice_line_items t6', 't6.inv_id = t1.inv_id', 'left');
		$this->db->join('custom c1', 'c1.c_id=t1.order_status and c1.type="7"', 'left');
		$this->db->where_in('t1.inv_id', $ids);
		$this->db->group_by('t1.inv_id');
		$this->db->order_by('FIELD(t1.inv_id, '.implode(',', array_map('intval', $ids)).')', '', false);

		$query = $this->db->get();

		if($type=='row') 	return $query->row_array();
		return $query->result_array();
	}

	public function getInvdeatils($type, $requestdata=[]){

		$this->db->select('t1.*');
        $this->db->from('invoice t1');
  //       $this->db->join('coc_orders t2','t2.inv_id = t1.inv_id', 'left');
  //       $this->db->join('users_detail t3', 't3.user_id = t1.user_id', 'left');
  //       $this->db->join('users_address t4', 't4.user_id = t1.user_id AND t4.type=1', 'left');
		// $this->db->join('users_plumber t5', 't5.user_id = t1.user_id', 'left');
		// $this->db->join('users u', 'u.id=t1.user_id', 'left');
		// $this->db->join('custom c1', 'c1.c_id=t1.order_status and c1.type="7"', 'left');
		// $this->db->where('u.type', '3');
		
		if(isset($requestdata['id'])) 		$this->db->where('t1.inv_id', $requestdata['id']);
		if(isset($requestdata['user_id'])) 	$this->db->where('t1.user_id', $requestdata['user_id']);
		if(isset($requestdata['inv_type'])) $this->db->where('t1.inv_type', $requestdata['inv_type']);
		if(isset($requestdata['status'])) 	$this->db->where('t1.status', $requestdata['status']);
		if(isset($requestdata['inv_types'])) $this->db->where_in('t1.inv_type', $requestdata['inv_types']);

        $this->db->order_by('t1.created_at desc');
		$this->db->limit(1); 

		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
   
		return $result;

	}

	public function getDetails($id)
	{
		$this->db->select('us.id, us.expirydate, up.designation');		
		$this->db->from('users us');
		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'left');
		//$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.id' => $id]);
		$this->db->where(['us.type' => '3','us.id' => $id],['us.status' => '1','us.status' => '2']);
		$this->db->group_by('us.id');
		$result = $this->db->get()->result_array();		
		
		return $result;
	}
	
    public function getPermissions($type1)
	{ 
		$this->db->select('*');
		$this->db->from('settings_details');
		
      if($type1=='count'){
			$result = $this->db->count_all_results();
			
		}else{
			$query = $this->db->get();
			
			
			if($type1=='all') 		$result = $query->result_array();
			elseif($type1=='row') 	$result = $query->row_array();
		}
		
		return $result;
	}

	 public function getPermissions1($type2)
	{ 
		$this->db->select('*');
		$this->db->from('settings_address');
		
      if($type2=='count'){
			$result = $this->db->count_all_results();
			
		}else{
			$query = $this->db->get();
			
			
			if($type2=='all') 		$result = $query->result_array();
			elseif($type2=='row') 	$result = $query->row_array();
		}
		
		return $result;
	}



	
	public function action($data)
	{
		//print_r($data);die;
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	$data['id'];
		$datetime		= 	date('Y-m-d H:i:s');
		
		$request		=	[
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];
							//print_r($data);die;
		
		if(isset($data['activity'])) 		$request['activity'] 		= $data['activity'];
		if(isset($data['points'])) 			$request['points'] 			= $data['points'];
		if(isset($data['productcode'])) 	$request['productcode'] 	= $data['productcode'];
		if(isset($data['cpdstream'])) 		$request['cpdstream'] 		= $data['cpdstream'];
		if(isset($data['qrcode'])) 			$request['qrcode'] 			= $data['qrcode'];
		$request['status'] 												= (isset($data['status'])) ? $data['status'] : '0';
		if(isset($data['startdate'])) 		$request['startdate'] 		= date('Y-m-d',strtotime($data['startdate'])); 
		if(isset($data['enddate'])) 		$request['enddate'] 		= date('Y-m-d',strtotime($data['enddate']));
		
		if($id==''){
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('cpdtypes', $request);
		}else{
			$this->db->update('cpdtypes', $request, ['id' => $id]);
		}
		
		if($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return false;
		}
		else
		{
			$this->db->trans_commit();
			return true;
		}
	}
	public function getCronDate(){
		$this->db->select('id, enddate, status');
		$this->db->from('cpdtypes');
		$this->db->where('enddate <', date('Y-m-d'));
		$query = $this->db->get()->result_array();
		foreach ($query as $key => $value) {
			//print_r($value);
			$this->db->update('cpdtypes', ['status' => '0'], ['id' => $value['id']]);
		}
	}
	
	public function changestatus($data)
	{
		$userid		= 	$this->getUserID();
		$id			= 	$data['id'];
		$status		= 	$data['status'];
		$datetime	= 	date('Y-m-d H:i:s');
		
		$this->db->trans_begin();
		
		$delete 	= 	$this->db->update(
			'installationtype', 
			['status' => $status, 'updated_at' => $datetime, 'updated_by' => $userid], 
			['id' => $id]
		);
		
		if(!$delete || $this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return false;
		}
		else
		{
			$this->db->trans_commit();
			return true;
		}
	}
}
