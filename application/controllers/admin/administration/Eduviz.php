<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Eduviz extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Installationtype_Model');
		$this->load->model('Eduviz_Model');

		$this->checkUserPermission('2', '1');
	}

	public function index($id='')
	{
		$student_name 				= $this->Eduviz_Model->getstudentname();
		$games_name 				= $this->Eduviz_Model->getgames();

		$student					= [''];
		$games 						= [''];

		foreach ($student_name as $item) {
		    $student[$item['id']] 	= $item['student_name'];
		}
		foreach ($games_name as $item) {
		    $games[$item['id']] 	= $item['name'];
		}

		$pagedata['students'] 		= $student;
		$pagedata['games'] 			= $games;
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['checkpermission'] = $this->checkUserPermission('2', '2');
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		// print_r($data);exit();
		$data['content'] 			= $this->load->view('admin/administration/eduviz/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}

	public function DTeduviz()
	{
		$post 			= $this->input->post();
		$id 			= isset($post['id']) ? $post['id'] : '';
		$student_name 	= $this->Eduviz_Model->getstudentname();
		$games_name 	= $this->Eduviz_Model->getgames();

		$student		= [''];
		$game			= [''];

		foreach ($student_name as $item) {
		    $student[$item['id']] 	= $item['student_name'];
		}
		foreach ($games_name as $item) {
		    $game[$item['id']] 		= $item['name'];
		}

		$students		= $student;
		$gamess 		= $game;
		
		$results 		= $this->Eduviz_Model->getdetails(['status' => ['0','1']]+$post);
		$totalrecord 	= [];
		$i = 0;
		$checkbox = '';
		if (count($results)>0) {
			foreach($results as $result){

				$file_count 		= $this->Eduviz_Model->get_file_count($result['id']);

				$files_total 		= ($file_count > 0) ? '('.$file_count.')':'';

				$selected_student 	= array_search($result['student_id'], $students);

				$selected_games 	= array_search($result['game_id'], $gamess);

				$date 				= ($result['date'] != '0000-00-00') ? $result['date'] : '';

				$disp_date 			= !empty($date)? ((date('Y') == date('Y', strtotime($date)))? date('d M', strtotime($date)) : date('d M, Y', strtotime($date)) ) : '';

				$date_display 		= !empty($disp_date) ? $disp_date : '<i class="fas fa-plus-circle"></i>';

				$student_id 		= (!empty($result['student_id'])) ? $result['student_id'] : "";

				$student_display 	= !empty($student_id) ? $student_id : '<i class="fas fa-plus-circle"></i>';

				$game_id 			= (!empty($result['game_id'])) ? $result['game_id'] : "";

				$game_display 		= !empty($game_id) ? $game_id : '<i class="fas fa-plus-circle"></i>';

				$dateIcon 			= ($result['date'] == '0000-00-00') ? '<i id="fa'.$result['id'].'" class="fas fa-calendar-alt"></i><i id="cir'.$result['id'].'" class="fas fa-plus-circle"></i>' : '';

				$close_date			= (!empty($disp_date)) ? '<i data-id="'.$result['id'].'" data-type="date" class="fa-solid fa-xmark" aria-hidden="true"></i>' : '';
				$close_student 		= (!empty($student_id)) ? '<i data-id="'.$result['id'].'" data-type="student" class="fa-solid fa-xmark" aria-hidden="true"></i>' : '';
				$close_game 		= (!empty($game_id)) ? '<i data-id="'.$result['id'].'" data-type="games" class="fa-solid fa-xmark" aria-hidden="true"></i>' : '';
				$checkbox 		= '<input type="checkbox" data-type="type" data-id="'.$result['id'].'" class="check_install_type">';

				$datepicker 	= '<span class="parent_row" data-id="'.$result['id'].'"><i class="fa-solid fa-angle-right"></i></span><span class="disp_date" onclick="disp_date(this)">'.$date_display.'</span><span class="input_date displaynone"><div class="input-container">'.$dateIcon.'
								    
								    <input type="text" class="form-control startdate" name="startdate" id="startdate'.$result['id'].'"  value="'.$date.'" data-id="'.$result['id'].'" onblur="eventonblur(this,event)" autocomplete="off">
								</div></span><span class="close_icon" >'.$close_date.'</span';

				$student 		= '<span class="disp_student" onclick="disp_student(this)">'.$student_display.'</span><span class="input_student displaynone" >'. form_dropdown('students', $students, $selected_student,'id="student'.$result['id'].'" class="student select2" data-id="'.$result['id'].'"  ').'</span><span class="close_icon" >'.$close_student.'</span';
				
				$games 			= '<span class="disp_games" onclick="disp_game(this)">'.$game_display.'</span><span class="input_games displaynone">'.form_dropdown('games', $gamess, $selected_games,'id="games'.$result['id'].'" class="game select2" data-id="'.$result['id'].'" ').'</span><span class="close_icon" >'.$close_game.'</span';

				$learners 		= '<button type="button" class="learners btn" data-toggle="modal" data-target="#learnerModal" data-id="'.$result['id'].'" >Learner</button>';

				$chat 			= '<span class="chat__icon" data-id="'.$result['id'].'" > <i class="fa-regular fa-comment"></i></span>';

				$files 			= '<div class="image_upload" data-id="'.$result['id'].'">
  									<label for="file-input">
    									<i class="fa fa-plus" aria-hidden="true"></i>
  									</label><span class="file'.$result['id'].'" id="file'.$result['id'].'">'.$files_total.'</span>
                                </div>';

				$check 			= '<input type="checkbox" data-id="'.$result['id'].'" class="table_checkbox"'.($result['checkbox'] == 1 ? 'checked' : '').'>';

				$lock  			= '<div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input  switch_input" data-id="'.$result['id'].'" id="ind_banners_'.$result['id'].'" data-item="ind_banners" name="ind_banners[]" value="B" '.($result['lock_value'] == 1 ? 'checked' : '').'>
                                <label class="custom-control-label" for="ind_banners_'.$result['id'].'" id="ind_ads_text"></label>
                               </div>';

				$status  		= $this->config->item('statusbar')[$result['status']].'<ul class="type_status" data-id="'.$result['id'].'" onblur="status_toggle(this)"  style="display:none;">
												<li class="active" value="1" onclick="update_status(this)">Active</li>
												<li class="inactive" value="0" onclick="update_status(this)">Inactive</li>
												</ul>';

				$totalrecord[] = 	[
										'check'  	=>  $checkbox,
										'dob' 		=> 	$datepicker,
										'student' 	=> 	$student,
										'games'		=> 	$games,
										'learners'	=> 	$learners,
										'chat'		=> 	$chat,
										'files'		=> 	$files,
										'checkbox'	=> 	$check,
										'lock'		=> 	$lock,
										'status'	=> 	$status,
										'id' 		=>  $result['id'],
									];
				$i++;
			}
			
		}
		$totalrecord[] = 	[
										'check'  	=>  '',
										'dob' 		=>  '<span id="editable" onclick="additem(this)">+Add new</span>',
										'student' 	=> 	'',
										'games'		=> 	'',
										'learners'	=> 	'',
										'chat'		=> 	'',
										'files'		=> 	'',
										'checkbox'	=> 	'',
										'lock'		=> 	'',
										'status'	=> 	'',

									];
		$json = array(   
			"recordsTotal"    => intval(count($results)),  
			"recordsFiltered" => intval(count($results)),
			"data"            => $totalrecord
		);
		echo json_encode($json);
	}

	public function DTeduviz_sub()
	{
		$post 	= $this->input->post();
		$id 	= isset($post['id']) ? $post['id'] : '';
		$student_name 	= $this->Eduviz_Model->getstudentname();
		$student		= [''];

		foreach ($student_name as $item) {
		    $student[$item['id']] 	= $item['student_name'];
		}

		$students		= $student;
		
		$results 	= $this->Eduviz_Model->get_subdetails(['status' => ['0','1']]+$post);
		$totalrecord 	= [];
		$i = 0;
		$checkbox = '';
		if(count($results) > 0)
		{
			foreach ($results as $result) 
			{
				$checkbox 		= '<input type="checkbox" data-type="sub_type" data-parent="'.$result['user_id'].'" data-id="'.$result['id'].'" class="check_sub_type">';

				$selected_student 	= array_search($result['name'], $students);

				$student_id 		= (!empty($result['name'])) ? $result['name'] : "";

				$type_value			= (!empty($result['type'])) ? $result['type'] : "";

				$student_display 	= !empty($student_id) ? $student_id : '<i class="fas fa-plus-circle"></i>';

				$type_display 		= !empty($type_value) ? $type_value : '<i class="fas fa-plus-circle"></i>';

				$student 			= '<span class="disp_student" onclick="disp_student(this)">'.$student_display.'</span><span class="input_student displaynone">'. form_dropdown('students', $students, $selected_student,'id="student'.$i.'" class="student_sub select2" data-parent="'.$result['user_id'].'" data-id="'.$result['id'].'" onblur="studentonblur(this,event)" ').'</span>';
				$type 			= '<span class="disp_type" onclick="disp_type(this)">'.$type_display.'</span><span class="input_type displaynone"><input type="text" data-parent="'.$result['user_id'].'" data-id="'.$result['id'].'" value="'.$result['type'].'" onkeyup="eventhandler(this,event)" onblur="typeonblur(this,event)" ></span>';
				$status  		= $this->config->item('statusbar_subtype')[$result['status']].'<ul class="type_substatus" data-parent="'.$result['user_id'].'" data-id="'.$result['id'].'" onblur="status_toggle(this)"  style="display:none;">
												<li class="active" value="1" onclick="update_substatus(this)">Active</li>
												<li class="inactive" value="0" onclick="update_substatus(this)">Inactive</li>
												</ul>';
				$totalrecord[] = 	[
										'check'  	=>  $checkbox,
										'student' 	=> 	$student,
										'type' 		=>  $type,
										'status'	=> 	$status,
										'id'		=>  $result['user_id'],
									];
				$i++;
			}
		}
		

		$totalrecord[] = 	[
								'check'  	=>  '',
								'student' 	=>  '<span id="editable" data-id="'.$id.'" onclick="add_subitem(this)">+Add new</span>',
								'type' 		=>  '',
								'status'	=> 	'',
								'id'		=>  '',

							];
		echo json_encode($totalrecord);
	}

	public function fileupload()
	{
		$post 	= $this->input->post();
		print_r($_FILES);exit();
	}

	public function update_name()
	{
		$post 	= $this->input->post('data');
		if (strpos($post['category'], 'student') !== false) {
			$this->Eduviz_Model->addstudent($post);
		}else{
			$this->Eduviz_Model->addgame($post);
		}
	}

	public function update()
	{
		$post 	= $this->input->post('data');

		$first_id = $post['select_id'];
		
		$id 	= $this->Eduviz_Model->action($post);

		$this->Eduviz_Model->activity($first_id,$id,$post);

		echo json_encode($id);

	}

	public function update_empty()
	{
		$post 	= $this->input->post();
		$id 	= $this->Eduviz_Model->empty($post);
		echo json_encode($id);
	}

	public function update_sub()
	{
		$post 	= $this->input->post('data');
		
		$id 	= $this->Eduviz_Model->sub_action($post);


		echo json_encode($id);

	}

	public function delete()
	{
		$post 	= $this->input->post();
		$delete_id  	= isset($post['id']) ? $post['id'] : '';
		$delete_sub_id  = isset($post['sub_id']) ? $post['sub_id'] : '';
		if(!empty($delete_id)){
			foreach($delete_id as $id)
			{
				$data 	=  $this->Eduviz_Model->action1($id);
			}
		}
		if (!empty($delete_sub_id)) {
			foreach($delete_sub_id as $id)
			{
				$data 	=  $this->Eduviz_Model->action1_sub($id);
			}
		}
		

		echo json_encode($post);

	}

	public function activity()
	{
		$post 	= $this->input->post();
		$id 	= $post['id'];
		$data  	= $this->Eduviz_Model->getactivity($id);
		$records =	[];
		// echo "<pre>";print_r($data);exit();
		foreach($data as $value)
		{	
			$updated_by = $value['updated_by'];
			$get_user 	= $this->Eduviz_Model->getuser($updated_by);
			$firstname 	= isset($get_user['name']) ? $get_user['name'] : '';
			$lastname 	= isset($get_user['surname']) ? $get_user['surname'] : '';
			$name  		= $firstname.$lastname;
			$f_name  	= isset($get_user['name'][0]) ? $get_user['name'][0] : '';
			$l_name  	= isset($get_user['surname'][0]) ? $get_user['surname'][0] : '';
			
			$curr_date 	= date('Y-m-d');
			$curr_time  = new DateTime();
			$date 		= date('Y-m-d', strtotime($value['time']));
			$date_time  = new DateTime($value['time']);
			$time_diff  = $curr_time->diff($date_time);
			$day  		= $time_diff->days;
			if ($day == '0') {
				
				$time   = ($time_diff->format('%H') !='00') ? $time_diff->format('%H h') : $time_diff->format('%i mins');
			}else {
				$time 	= $time_diff->days.'d';
			}
			$records[] 	= [
							'time' 		=> '<div class="d-flex align-items-center"><i class="fa-regular fa-clock"></i> '.$time.'</div>',
							'action' 	=> '<div class="row align-items-center"><div class="rounded-image">
											  <div class="initials-overlay">'.$f_name.$l_name.'</div>
											</div><div class="table_content"> '.$value['action'].'</div></div>'
							];
		}
		echo json_encode($records);

	}

	public function duplicate()
	{
		$post 	= $this->input->post();
		$dup_id = $post['id'];
		$duplicate_id 	= [];
		foreach ($dup_id as $id) {
			$data['id'] = $id;
			$results 	= $this->Eduviz_Model->getdetails(['status' => ['0','1']]+$data);
			// print_r($results);exit();
			foreach ($results as $result) {
				$data 	= 	[
								'student' 	=> $result['student_id'],
								'games' 	=> $result['game_id'],
								'date' 		=> $result['date'],
								'checkbox'  => $result['checkbox'],
								'lock_value'=> $result['lock_value'],
								'status' 	=> $result['status']
							];
				$datas 			= $this->Eduviz_Model->action($data);
				array_push($duplicate_id,$datas);
				$datas_act 		= $this->Eduviz_Model->activity('duplicate',$datas,$data);
				$learner_data 	= $this->Eduviz_Model->geteditlearners($id);
				
				foreach ($learner_data as $learner) {
					$dup_learner = $this->Eduviz_Model->duplicate_learner($datas,$learner);
				}

			}

		}
		echo json_encode($duplicate_id);

	}

	public function duplicate_sub()
	{
		$post 	= $this->input->post();
		$dup_id = $post['sub_id'];
		$duplicate_id 	= [];
		foreach ($dup_id as $id) {
			$data['update_id'] = $id;
			$results 	= $this->Eduviz_Model->get_subdetails(['status' => ['0','1']]+$data);
			// print_r($results);exit();
			foreach ($results as $result) {
				$data 	= 	[
								'parent' 	=> $result['user_id'],
								'student' 	=> $result['name'],
								'type' 		=> $result['type'],
								'status' 	=> $result['status']
							];
				$datas 	= $this->Eduviz_Model->sub_action($data);
				array_push($duplicate_id,$datas);
			}
		}
		echo json_encode($duplicate_id);

	}

	public function learners()
	{
		$post 	= $this->input->post();
		$id 	= $post['id'];
		$data['grade'] = (isset($post['grade'])) ? $post['grade'] :"";
		$data['class'] = (isset($post['combo'])) ? $post['combo'] :"";
		$datas 	=  $this->Eduviz_Model->getlearners($data);
		$total_records = [];
		foreach($datas as $data)
		{
			$gender = ($data['gender'] == 1) ? 'M' : 'F';
			$total_records[] = [
								'id' 		=> $data['id'],
								'grade'		=> $data['grade'],
								'class' 	=> $data['class'],
								'name' 		=> $data['name'],
								'gender' 	=> $gender
								];
		}
		 echo json_encode($total_records);
	}

	public function edit_learners()
	{
		$post 	= $this->input->post();
		$id 	= $post['id'];
		$datas 	=  $this->Eduviz_Model->geteditlearners($id);
		$total_records = [];
		foreach($datas as $data)
		{
			$gender = ($data['gender'] == 1) ? 'M' : 'F';
			$total_records[] = [
								'id' 		=> $data['data_id'],
								'grade'		=> $data['grade'],
								'class' 	=> $data['class'],
								'name' 		=> $data['name'],
								'gender' 	=> $gender
								];
		}
		 echo json_encode($total_records);
	}

	public function options()
	{
		$grade = $this->Eduviz_Model->getgrade();
		$class = $this->Eduviz_Model->getclass();
		$data  = [
					'grade' => $grade,
					'class' => $class
				];

		echo json_encode($data);	
	}

	public function save_learners()
	{
		$post 	= $this->input->post();
		$id  	= $post['select_id'];
		$edit_data 	= $post['data'];
		$delete = $this->Eduviz_Model->deletelearners($id);
		if (count($edit_data) >0) {
			foreach($edit_data as $data)
			{
				$datas 	=  $this->Eduviz_Model->learneraction($id,$data);
			}
		}
		echo json_encode($datas);
		
	}

	public function do_upload()
	{
		$id = $this->input->post('id');
		$config['upload_path'] = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR.'eduviz_file'.DIRECTORY_SEPARATOR;
	    $config['allowed_types'] = 'gif|jpg|jpeg|png';
	    $config['max_size'] = 2048; 

	    $this->load->library('upload', $config);

	    if (!$this->upload->do_upload('file')) {
	        $error = array('error' => $this->upload->display_errors());
	        echo json_encode($error);
	    } else {
	        $upload_data = $this->upload->data();
	        // print_r($upload_data);exit();
	        $file_data = array(
	        	'id'        => $id,
	            'file_name' => $upload_data['file_name'],
	            'file_type' => $upload_data['file_type'],
	            'file_size' => $upload_data['file_size'],
	            'file_path' => $upload_data['full_path'] 
	        );

	        $this->Eduviz_Model->insertFiles($file_data);

	        // $data = array('upload_data' => $upload_data);
			$file_count 		= $this->Eduviz_Model->get_file_count($id);
			$data = [
						'id' 	=> $id,
						'count' => $file_count
					];
	        echo json_encode($data);
	    }
	}

	public function upload_filecount()
	{
		$post 	= $this->input->post();
		$id 	= $post['id'];

		$datas 	= $this->Eduviz_Model->activity('files',$id,$post);

		echo json_encode($id);
	}

	public function get_files()
	{
		$post 		= $this->input->post();
		$id 		= $post['id'];
		$images  	= $this->Eduviz_Model->get_images($id);
		echo json_encode($images);
	}

	public function eduvicfileupload()
	{ 
    	$config['upload_path'] =  FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR;
    	$config['allowed_types'] = 'gif|jpg|png|pdf|csv';
    	$this->load->library('upload', $config);

    	$uploaded_files = [];

    	foreach ($_FILES['files']['name'] as $key => $name) {
        	$_FILES['file'] = [
            	'name'     => $_FILES['files']['name'][$key],
            	'type'     => $_FILES['files']['type'][$key],
            	'tmp_name' => $_FILES['files']['tmp_name'][$key],
            	'error'    => $_FILES['files']['error'][$key],
            	'size'     => $_FILES['files']['size'][$key]
       		];
 
        if ($this->upload->do_upload('file')) {
            $data = ['upload_data' => $this->upload->data()];
            $uploaded_files[] = $data['upload_data']['file_name'];
        }
    	}
    	 $this->load->model('Eduviz_Model');
    	 $this->Eduviz_Model->insertFiles($uploaded_files);
    	 $chatData = $this->Eduviz_Model->getChatMessagesForUser();
    	 echo json_encode(['chatData' => $chatData]);
	}
	public function eduvizchat()
	{
		$post 	= $this->input->post();
		$id 		= isset($post['id']) ? $post['id'] :'';
		$userid 	= $this->getUserID();
		$message 	= isset($post['message']) ? $post['message'] :'';
		$parent  	= isset($post['parent_id']) ? $post['parent_id'] : '';
		$liked  	= isset($post['liked_msg']) ? $post['liked_msg'] : '';
    	if (!empty($message)) {
	        $current_user_id = $id;
			// print_r($post);exit();

	        $data 	= [
	        			'user' 			=> $id,
	        			'chat_message' 	=> $message,
	        			'parent_id' 	=> $parent,
	        			'liked_msg' 	=> $liked,
	        			'created_by'	=> $userid
	        		];

	        // $message = $_POST["message"];

	        // error_log('Received message: ' . $message);

	        $insertid	= $this->Eduviz_Model->insertChatMessage($data);
	        // print_r($insertid);exit();
	        $get_back['insert'] = $insertid;

			$datas 	= $this->Eduviz_Model->activity('chat',$id,$data);

        	$chatData 	= $this->Eduviz_Model->getChatMessagesForUser($get_back);
        	// print_r($chatData);exit();
   		}else{
        	$chatData 	= $this->Eduviz_Model->getChatMessagesForUser($post);
   		} 
        $result 	= [];
        if (count($chatData)>0) {
        	foreach($chatData as $chats)
        	{	
        		$created_by = $chats['created_by'];
				$get_user 	= $this->Eduviz_Model->getuser($created_by);
				$name  		= $get_user['name'].$get_user['surname'];
				$f_name  	= isset($get_user['name'][0]) ? $get_user['name'][0] : '';
				$l_name  	= isset($get_user['surname'][0]) ? $get_user['surname'][0] : '';
			
				$curr_date 	= date('Y-m-d');
				$curr_time  = new DateTime();
				$date 		= date('Y-m-d', strtotime($chats['created_at']));
				$date_time  = new DateTime($chats['created_at']);
				$time_diff  = $curr_time->diff($date_time);
				$day  		= $time_diff->days;
				if ($day == '0') {
					
					$time   = ($time_diff->format('%H') !='00') ? $time_diff->format('%H h') : $time_diff->format('%i mins');
				}else {
					$time 	= $time_diff->days.'d';
				}
        		$result[] 	= [
        						'id' 		=> $chats['id'],
        						'user_id' 	=> $chats['user'],
        						'user'  	=> '<div>
								                    <div class="user__profile">
								                        <div class="rounded-image">
								                            <div class="initials-overlay">'.$f_name.$l_name.'</div>
								                            <div class="user__info">
								                                <div class="user_details">
								                                    <div class="profile">
								                                        <div class="initials-overlay">'.$f_name.$l_name.'</div>
								                                        <div class="details">
								                                            <p class="user__title">'.$name.'</p>
								                                            <div> 12:42 PM, Pretoria</div>
								                                            <span class="text__badge">Member</span>
								                                        </div>
								                                    </div>            
								                                </div>
								                                <div class="contact__detail">
								                                    <span>Contact Details</span>
								                                    <i class="fa-solid fa-angle-down"></i>
								                                </div>
								                                        
								                                <div class="contact__content">
								                                    <div class="contact">
								                                        <i class="fa-regular fa-envelope"></i>
								                                        <p>support@articulateit.co.za</p>
								                                        <button>Copy</button>   
								                                    </div>
								                                </div>
								                            </div>
								                    </div>
								                    <div class="table_content">'.$name.'</div>
								                </div> ',
								'user__name'=> '<p class="child_userName">'.$name.'</p>',
								'message'   => $chats['chat_message'],
								'parent_id' => $chats['parent_id'],
								'liked' 	=> $chats['liked_msg'],
								'time' 		=> '<div class="d-flex align-items-center">'.$time.'</div>',
								'created_at'=> $chats['created_at']
        					];
        	}
        }
        // print_r($result);exit();
        echo json_encode(['chatData' => $result]);
	}
	public function getChatData()
	{
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $chatData = $this->Eduviz_Model->getChatMessagesForUser($current_user_id);

         echo json_encode(['chatData' => $chatData]);
       
    } else {
        $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $chatData = $this->Eduviz_Model->getChatMessagesForUser($current_user_id);

        echo json_encode(['chatData' => $chatData]);
    }
	}

	public function fetchStoredMessages()
	{ 
    	$chatMessages = $this->Eduviz_Model->getStoredChatMessages();
    	echo json_encode(['chatMessages' => $chatMessages]);
	}
	public function getChatMessagesForUser() {
    	$chatData = $this->Eduviz_Model->getChatMessagesForUser();
    	echo json_encode(['chatData' => $chatData]);
	}

	public function getInsertFiles() {
    	$chatFiles = $this->Eduviz_Model->getInsertFiles();
    	echo json_encode(['chatFiles' => $chatFiles]);
	}

	public function deleteImage()
	{

    	if ($this->input->is_ajax_request()) {
    	   $fileName = $this->input->post('fileName');
    	   $result = $this->Eduviz_Model->deleteFile($fileName);

    	    echo json_encode($result);
    	} else {
        
    	    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    	}
	}

}
