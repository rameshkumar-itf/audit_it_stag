<?php

class Limitation_Model extends CC_Model
{
	public function getLimitation($type, $requestdata=[])
	{
    $this->db->select('*');
		$this->db->from('disciplinary_limitations dl');

		if(isset($requestdata['id'])) $this->db->where('dl.id', $requestdata['id']);
		if(isset($requestdata['limitation'])) $this->db->where_in('dl.limitation', $requestdata['limitation']);
		
		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
		
		return $result;
	}
	
	
}



