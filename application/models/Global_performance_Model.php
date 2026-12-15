<?php



class Global_performance_Model extends CC_Model

{

	public function getPointList($type, $requestdata=[])

	{

		$this->db->select('*');

		$this->db->from('gps_point');

		

		if(isset($requestdata['id'])) 				$this->db->where('id', $requestdata['id']);

		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}



	public function getPointList1($type, $requestdata=[])

	{

		$this->db->select('*');

		$this->db->from('gps_point');

		

		if(isset($requestdata['id'])) 				$this->db->where('id', $requestdata['id']);

		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	

	public function getWarningList($type, $requestdata=[])

	{

		$this->db->select('*');

		$this->db->from('gps_notification');

		

		if(isset($requestdata['id'])) 				$this->db->where('id', $requestdata['id']);

		if(isset($requestdata['status']))	$this->db->where_in('status', $requestdata['status']);

		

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

		// echo "<pre>";

		// print_r($data);die;

		 $this->db->trans_begin();

		

		$userid	  = 	$this->getUserID();

		$id       =     $data['id'];

		

       $point = $data['points'];



       foreach($point as $k => $v)

    	{

        

    		$this->db->update('gps_point', ['point' => $v],['id' => $k]);





    	}



        $notification_points = $data['points1'];

   

    	  foreach($notification_points as $n => $p)

    	{



    		$this->db->update('gps_notification', ['point' => $p],['id' => $n]);

    	

 

    	}

    	  for ($i=1; $i <= 4; $i++) { 

		    if (isset($data['status'][$i])=='on') {

		   		$vals = '1';

		   		$this->db->update('gps_notification', ['status' => $vals],['id' => $i]);

		   	}else{

				$vals = '0';

				$this->db->update('gps_notification', ['status' => $vals],['id' => $i]);

		   	}

    	  }

		/** Professional standings added on 06-12-2025 */
		
		$standings = $data['points2'];

		foreach($standings as $n => $p)
    	{
    		$this->db->update('professional_standings', ['point' => $p],['id' => $n]); 

    	}

		/** fps confidence modifiers added 02-12-2025 */

		$fps_audits = $data['modifier_a'];

		foreach($fps_audits as $fa => $fv)

		{

			$this->db->update('fps_modifiers', ['audits_count' => $fv],['id' => $fa]);

		}

		$fps_factors = $data['modifier_f'];

		foreach($fps_factors as $ff => $fv)

		{

			$this->db->update('fps_modifiers', ['factor' => $fv],['id' => $ff]);
		}
       

    	

		// if($this->db->trans_status() === FALSE || if($notice_point_update))

		if($this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else		{



			$this->db->trans_commit();

			return true;

		}

	

	}

	/** fps confidence modifiers added 02-12-2025 */

	public function getfpsmodifierList($type, $requestdata=[])
	{

		$this->db->select('id,wording,audits_count,factor');

		$this->db->from('fps_modifiers');

		

		if(isset($requestdata['id'])) 				$this->db->where('id', $requestdata['id']);

		if(isset($requestdata['order_by'])) 			$this->db->order_by($requestdata['order_by']);
		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	
	public function getProfessionalStandings($type, $requestdata=[])
	{

		$this->db->select('id,level,point');

		$this->db->from('professional_standings');

		

		if(isset($requestdata['id'])) 				$this->db->where('id', $requestdata['id']);

		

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







