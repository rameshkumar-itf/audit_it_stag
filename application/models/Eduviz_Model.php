<?php

class Eduviz_Model extends CC_Model
{

	public function getdetails( $requestdata=[])
	{
		$this->db->select('*');
		$this->db->from('eduviz_data');
		if(isset($requestdata['id']))			$this->db->where('id', $requestdata['id']);
		if(isset($requestdata['ids']))			$this->db->where_in('id', $requestdata['ids']);
				
		if(isset($requestdata['search']) && $requestdata['search']!='') {
			$searchvalue = $requestdata['search'];
			$this->db->group_start();
			$this->db->like('eduviz_data.student_id', $searchvalue);
			$this->db->or_like('eduviz_data.game_id', $searchvalue);
			$this->db->or_like('DATE_FORMAT(eduviz_data.date,"%Y-%m-%d")', $searchvalue);
			$this->db->group_end();
			// $this->db->or_like('DATE_FORMAT(eduviz_data.date,"%Y-%m-%d")', date('Y-m-d', strtotime($searchvalue)));
		}
		if(isset($requestdata['status'])){
			$this->db->where_in('status', $requestdata['status']);
		}
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function get_subdetails( $requestdata=[])
	{
		$this->db->select('*');
		$this->db->from('eduviz_sub');
		if(isset($requestdata['id']))			$this->db->where('user_id', $requestdata['id']);
		if(isset($requestdata['update_id']))	$this->db->where('id', $requestdata['update_id']);
		if(isset($requestdata['ids']))			$this->db->where_in('id', $requestdata['ids']);
		if(isset($requestdata['status']))		$this->db->where_in('status', $requestdata['status']);
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function getstudentname()
	{
		$this->db->select('*');
		$this->db->from('eduviz_student');
		$this->db->order_by('student_name', 'ASC');
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function getgames()
	{
		$this->db->select('*');
		$this->db->from('eduviz_games');
		$this->db->order_by('name', 'ASC');
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function getlearners($requestdata=[])
	{
		$this->db->select('*');
		$this->db->from('eduviz_learners');
		if (!empty($requestdata['grade'])) {
			$this->db->where('grade', $requestdata['grade']);	
		}
		if (!empty($requestdata['class'])) {
			$this->db->where('class', $requestdata['class']);	
		}
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function geteditlearners($id)
	{
		$this->db->select('*');
		$this->db->from('eduviz_learnerdata');
		$this->db->where('id', $id);
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function getgrade()
	{
		$this->db->select('grade');
		$this->db->distinct();
		$this->db->from('eduviz_learners');
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;

	}

	public function getclass()
	{
		$this->db->select('class');
		$this->db->distinct();
		$this->db->from('eduviz_learners');
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;

	}

	public function get_file_count($id)
	{
		$this->db->select('file');
		$this->db->from('eduviz_chat_file');
		$this->db->where('id', $id);
		$query = $this->db->get();
		$result = $query->num_rows();

		return $result;

	}

	public function get_images($id)
	{
		$this->db->select('file');
		$this->db->from('eduviz_chat_file');
		$this->db->where('id', $id);
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;

	}

	public function getactivity($id)
	{
		$this->db->select('*');
		$this->db->from('eduviz_activity');
		$this->db->where('user_id', $id);
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
	}

	public function getuser($id)
	{
		$this->db->select('name,surname');
		$this->db->from('users_detail');
		$this->db->where('user_id', $id);
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get();
		$result = $query->row_array();

		return $result;
	}

	public function addstudent($data)
	{		
			$userid			= 	$this->getUserID();
			$datetime		= 	date('Y-m-d H:i:s');

			if(isset($data['value'])) 	$request['student_name'] 	= $data['value'];

			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('eduviz_student', $request);
	}

	public function addgame($data)
	{		
			$userid			= 	$this->getUserID();
			$datetime		= 	date('Y-m-d H:i:s');

			if(isset($data['value'])) 	$request['name'] 	= $data['value'];

			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('eduviz_games', $request);
	}

	public function action($data){
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	(isset($data['select_id'])) ? $data['select_id'] : '';
		$datetime		= 	date('Y-m-d H:i:s');

		
		$request		=	[
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];

		if(isset($data['student'])) 	$request['student_id'] 	= $data['student'];
		
		if(isset($data['games'])) 		$request['game_id'] 	= $data['games'];

		if(isset($data['status']))		$request['status'] 		= $data['status'];

		if(isset($data['checkbox']))	$request['checkbox'] 	= $data['checkbox'];
		
		if(isset($data['lock_value']))	$request['lock_value'] 	= $data['lock_value'];

		if(isset($data['date'])) {
			// $date 			=   date($data['date']);

			$new_date 		=	date('Y-m-d', strtotime($data['date']));
			// print_r($new_date);exit();
			$request['date'] 		= $new_date;
		}	


		if($id==''){
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('eduviz_data', $request);
			$insert_id = $this->db->insert_id();
		}else{
			$this->db->update('eduviz_data', $request, ['id' => $id]);
			$insert_id = $id;
		}

		if($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return false;
		}
		else
		{
			$this->db->trans_commit();
			return $insert_id;
		}
	}
	public function sub_action($data){
		$this->db->trans_begin();
		$userid			= 	$this->getUserID();
		$id 			= 	(isset($data['select_id'])) ? $data['select_id'] : '';

		

		if(isset($data['parent'])) 		$request['user_id'] 	= $data['parent'];

		if(isset($data['student'])) 	$request['name'] 		= $data['student'];

		if(isset($data['type'])) 		$request['type'] 		= $data['type'];
		
		if(isset($data['status']))		$request['status'] 		= $data['status'];


		if($id==''){
			$this->db->insert('eduviz_sub', $request);
			$insert_id = $this->db->insert_id();
		}else{
			$this->db->update('eduviz_sub', $request, ['id' => $id]);
			$insert_id = $id;
		}

		if($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return false;
		}
		else
		{
			$this->db->trans_commit();
			return $insert_id;
		}
	}

	public function activity($first_id,$id,$data)
	{
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	isset($id) ? $id : '' ;
		$datetime		= 	date('Y-m-d H:i:s');
		
		$request		=	[
								'user_id' 	=> $id,
								'time' 		=> $datetime,
								'updated_by'=> $userid
							];

		if(isset($data['student'])) {	
			$content 	= 'Student name'; 	
			$updated_data = $data['student'];
		}
		
		if(isset($data['games'])) 	{	
			$content 	= 'Class'; 			
			$updated_data = $data['games'];
		}

		if(isset($data['status']))	{	
			$content 	= 'Status'; 		
			$updated_data = ($data['status'] == 1)?'Active':'Inactive';
		}

		if(isset($data['checkbox'])){	
			$content 	= 'Checkbox'; 		
			$updated_data = ($data['checkbox'] == 1)?'Active':'Inactive';
		}
		
		if(isset($data['lock_value'])){	
			$content 	= 'Lock_value'; 	
			$updated_data = ($data['lock_value'] == 1)?'Active':'Inactive';
		}

		if(isset($data['date'])) 	{	
			$content 	= 'Date of birth'; 	
			$updated_data = date('d M, Y', strtotime($data['date']));
		}

		$count 	= (isset($data['count'])) ? $data['count'] :'';

		if(empty($first_id)){
			$request['action'] = "Record was Created with ".$content;
		}
		elseif ($first_id == 'duplicate'){
			$request['action'] = "Record was Created Via Duplication";
		}
		elseif ($first_id == 'chat'){
			$request['action'] = "Posted a new message";
		}
		elseif ($first_id == 'files'){
			$request['action'] = $count." file(s) was added";
		}
		else{
			$request['action'] = $content." was updated to ".$updated_data;
		}
		// print_r($request);exit();
		$this->db->insert('eduviz_activity', $request);
		$insertid 	= $this->db->insert_id();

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

	public function action1($id)
	{
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	isset($id) ? $id : '' ;
		$datetime		= 	date('Y-m-d H:i:s');
		
		$request		=	[
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid,
			'status'			=> '2'
		];

		$this->db->update('eduviz_data', $request, ['id' => $id]);
		$insertid 	= $id;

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

	public function action1_sub($id)
	{
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	isset($id) ? $id : '' ;
		
		$request		=	[
			'status'			=> '2'
		];

		$this->db->update('eduviz_sub', $request, ['id' => $id]);
		$insertid 	= $id;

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

	public function empty($data)
	{
		$id 	= isset($data['id']) ? $data['id'] : '' ;
		$type = isset($data['type']) ? $data['type'] : '';
		if ($type == 'date') {
			$request['date'] 				= '';
		}
		elseif ($type == 'student') {
			$request['student_id'] 	= '';
		}
		elseif ($type == 'games') {
			$request['game_id'] 		= '';
		}
		$this->db->update('eduviz_data', $request, ['id' => $id]);
		
		return $id;
	}

	public function deletelearners($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('eduviz_learnerdata');

	}

	public function learneraction($id,$data)
	{
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	isset($id) ? $id : '' ;
		$datetime		= 	date('Y-m-d H:i:s');
		$request['id']  	= $id;
		$request['data_id'] = $data[0];
		$request['grade'] 	= $data[1];
		$request['class'] 	= $data[2];
		$request['name'] 	= $data[3];
		$request['gender'] 	= ($data[4] == "M") ? '1' : '2';
		
		$this->db->insert('eduviz_learnerdata', $request);
		$insertid 	= $id;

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

	public function duplicate_learner($id,$data)
	{
		$this->db->trans_begin();
		
		$userid			= 	$this->getUserID();
		$id 			= 	isset($id) ? $id : '' ;
		$datetime		= 	date('Y-m-d H:i:s');
		
		$request['id']  	= $id;
		$request['data_id'] = $data['data_id'];
		$request['grade'] 	= $data['grade'];
		$request['class'] 	= $data['class'];
		$request['name'] 	= $data['name'];
		$request['gender'] 	= $data['gender'];
		

		$this->db->insert('eduviz_learnerdata', $request);
		$insertid 	= $id;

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

    public function insertChatMessage($data)
    {
    // $data = [
    //     'user' => $user_id,
    //     'chat_message' => $message,
    //     'created_by' =>$user_id,
        
    // ];

    	$this->db->insert('eduviz_chat', $data);
		$insertid 	= $this->db->insert_id();

		return $insertid;

	}

	public function getChatMessagesForUser($data)
	{
    	// $user_id = isset($id) ? $id : '';

    	$this->db->select('*');
		$this->db->from('eduviz_chat');
		if (isset($data['insert']) && $data['insert'] !='') {
			$this->db->where('id', $data['insert']);	
		}
		if (isset($data['id']) && $data['id'] !='') {
			$this->db->where('user', $data['id']);	
			// $this->db->where('parent_id', '0');	
		}
		if (isset($data['parent_id']) && $data['parent_id'] !='') {
			$this->db->where('parent_id', $data['id']);	
		}
		// $this->db->order_by('id', 'DESC');
		$query = $this->db->get();
		$result = $query->result_array();

		return $result;
    
    	// $this->db->where('user', $user_id);
    	// $query = $this->db->get('eduviz_chat');
    
    	// $result = $query->result();
    
    	// $chatData = [];
     
    	// foreach ($result as $chat) {
        // 	$chatData[] = [
        // 	    'chat_message' => $chat->chat_message,
        // 	    'created_at' => $chat->created_at,
       	// 	];
   		//  }

    	// return $chatData;
 	}
  public function insertFiles($data)
  {
  	// print_r($data);exit();
 		$request['id']   = isset($data['id']) ? $data['id'] : '';
 		$request['file'] = isset($data['file_name']) ? $data['file_name'] :'';
 		$request['filepath'] = isset($data['file_path']) ? $data['file_path'] : '';
    $this->db->insert('eduviz_chat_file', $request);
  }

  public function getInsertFiles()
	{
    	$user_id = isset($_SESSION['userid']) ? $_SESSION['userid'] : null;
    
    		$this->db->where('user', $user_id);
    		$query = $this->db->get('eduviz_chat_file');
    
		   $result = $query->result();
	    
    	   $chatFiles = [];

    	   foreach ($result as $file) {
              $chatFiles[] = [

                'file' => $file->file,
            ];
     }
	    return $chatFiles;
	}
	public function deleteFile($fileName)
	{
    
    	$fileName = $this->security->xss_clean($fileName);

    	$fileExists = $this->db->get_where('eduviz_chat_file', ['file' => $fileName])->row();
    	echo "File Name: $fileName <br>";
    	echo "SQL Query: " . $this->db->last_query() . "<br>";
    	if ($fileExists) {
        	$this->db->where('file', $fileName);
        	$this->db->delete('eduviz_chat_file');
       		echo $this->db->last_query();
        
    		    return ['status' => 'success', 'message' => 'File deleted successfully.'];
    		} else {
    		    return ['status' => 'error', 'message' => 'File not found.'];
    	}
   }


}