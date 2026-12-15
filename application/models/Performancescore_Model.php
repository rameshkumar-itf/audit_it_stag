<?php



class Performancescore_Model extends CC_Model

{

	public function getList($type, $requestdata=[])

	{

		$this->db->select('*');

		$this->db->from('performance_score_new');

		

		if(isset($requestdata['id'])) 		$this->db->where('id', $requestdata['id']);



		$this->db->order_by('id','desc');



		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	

	

	// public function action($data)

	// {

	// 	$this->db->trans_begin();

		

	// 	$userid			= 	$this->getUserID();

	// 	$id 			= 	$data['id'];

	// 	$datetime		= 	date('Y-m-d H:i:s');

		

	// 	// $request		=	[

	// 	// 	'updated_at' 		=> $datetime,

	// 	// 	'updated_by' 		=> $userid

	// 	// ];



	// 	if(isset($data['plumber_id'])) 		$request['plumber_id'] 		= $data['plumber_id'];

	// 	if(isset($data['coc_id'])) 			$request['coc_id'] 			= $data['coc_id'];


	// 	if(isset($data['type'])) 			$request['type'] 			= $data['type'];

	// 	if(isset($data['score'])) 			$request['score'] 			= $data['score'];

	// 	// if(isset($data['date'])) 			$request['date'] 			= date('Y-m-d', strtotime($data['date']));

	

	// 	if($id==''){

	// 		//$request['created_by'] = $userid;

	// 		$this->db->insert('performance_score_new', $request);

	// 	}else{

	// 		$this->db->update('performance_score_new', $request, ['id' => $id]);

	// 	}



	// 	if($this->db->trans_status() === FALSE)

	// 	{

	// 		$this->db->trans_rollback();

	// 		return false;

	// 	}

	// 	else

	// 	{

	// 		$this->db->trans_commit();

	// 		return true;

	// 	}

	// }



}