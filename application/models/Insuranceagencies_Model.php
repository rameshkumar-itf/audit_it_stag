<?php

class Insuranceagencies_Model extends CC_Model
{
	public function getList($type, $requestdata=[])
	{
		$this->db->select('insa.*');
		$this->db->from('insurance_agencies as insa');
		
		if(isset($requestdata['id'])) 						$this->db->where('insa.id', $requestdata['id']);
		if(isset($requestdata['name'])) 					$this->db->where('insa.name', $requestdata['name']);
		if(isset($requestdata['status']))					$this->db->where_in('insa.status', $requestdata['status']);
		if(isset($requestdata['created_by']))				$this->db->where('insa.created_by', $requestdata['created_by']);
		
		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}
		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){
			$column = ['insa.name', 'insa.status'];
			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
		}
		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){
			$searchvalue = $requestdata['search']['value'];
			$this->db->group_start();
				$this->db->like('insa.name', $searchvalue);
				$this->db->or_like('insa.status', $searchvalue);
			$this->db->group_end();
		}
		
		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
		
		return $result;
	}
	
	public function action($data)
	{
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	$data['id'];
		$datetime		= 	date('Y-m-d H:i:s');
		
		$request		=	[
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];
		
		if(isset($data['name'])) 	$request['name'] 	= $data['name'];
		$request['status'] 	= (isset($data['status'])) ? $data['status'] : '0';

		if($id==''){
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('insurance_agencies', $request);
			$insertid = $this->db->insert_id();
		}else{
			$this->db->update('insurance_agencies', $request, ['id' => $id]);
			$insertid = $id;
		}

		if($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return false;
		}
		else
		{
			$this->db->trans_commit();
			return $insertid;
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
			'insurance_agencies', 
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

	public function insaValidator($data)
	{		
		$id 				= $data['id'];
		$insa 				= $data['name'];
		
		$this->db->where('name', $insa);
		if($id!='') $this->db->where('id !=', $id);
		$query = $this->db->get('insurance_agencies');
		
		if($query->num_rows() > 0){
			return 'false';
		}else{
			return 'true';
		}
	}
}