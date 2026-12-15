<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('Plumber_Model');
		
	}
	
	public function index($id='')
	{
		$userid 					= $this->getUserID();
		$userdetails 				= $this->getUserDetails();
		$pagedata['notification'] 	= $this->getNotification();		
		$pagedata['result'] 		= $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['usersdetail', 'usersplumber']);
		$pagedata['userdetails'] 	= $userdetails;	
		$pagedata['randon_pass'] 	= $this->generatePassword(8);	
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			= $this->load->view('plumber/lms/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
		
	}

	public function lmsaction(){
		$post = $this->input->post();
		// echo "<pre>";print_r($post);
		$request['lms_status'] = $post['lms_status'];
		$this->db->update('users_plumber', $request, ['user_id' => $post['uid']]);
		echo '1';
	}

	//start
	public function pirbonline_action(){
		$post = $this->input->post();
		$request['lms_status'] = $post['lms_status'];
		$this->db->update('users_plumber', $request, ['user_id' => $post['uid']]);
		echo '1';
	}

	function pirbonline_autologin()
	{

	    $users      = $this->getUserDetails();
	    $errors     = array();
	    $user_email = $users['email'];
	    //echo $users['id'].$users['email'];
	    $password	= $this->generate_OTAK($users['id'],$users['email']);
	    //$password   = $users['password_raw'];
	    //$remember   = $users['password_raw'];
	    //$remember   = ($remember) ? "true" : "false";

	    $user_login = $users['name'];

	    // $second_website_url = 'https://www.pirbonline.co.za/';
	    $second_website_url = 'https://www.pirb.co.za/';
	    if ($user_email != '') {

	        $email_encoded      = rtrim(strtr(base64_encode($user_email), '+/', '-_'), '='); //email encryption
	        $user_login_encoded = rtrim(strtr(base64_encode($user_login), '+/', '-_'), '='); //username encryption
	        $password_encoded   = $password;//rtrim(strtr(base64_encode($password), '+/', '-_'), '='); //username encryption

	        // $second_website_url = "https://www.pirbonline.co.za/sso.php?key=" . $email_encoded . "&detail=" . $password_encoded;
	        $second_website_url = "https://www.pirb.co.za/sso.php?key=" . $email_encoded ."&detail=" . $password_encoded;

	        $this->CC_Model->update_OTAK($users['id'],$users['email'],$password);

	        echo "<script type='text/javascript' language='javascript'>
				  open('$second_website_url', '_self');
			      </script>";

	    }
	}

}
