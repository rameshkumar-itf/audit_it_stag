<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Forgotpassword extends CC_Controller

{

	public function index($usertype = '')

	{

		if ($usertype != '') {

			if (!isset($this->config->item('usertype1')[$usertype])) {

				redirect('');
			}



			$usertype 		= $this->config->item('usertype1')[$usertype];

			$usertypename 	= $this->config->item('usertype2')[$usertype];

			$postusertype	= [$usertype];
		} else {

			$usertype 		= '';

			$usertypename 	= '';

			$postusertype	= ['1', '2'];
		}



		if ($this->input->post()) {
			$this->CC_Model->sentMail('giridharan@itflexians.com', "Testing--", 'hello', '', '	giridharan@itflexians.com');
			$requestData 			= $this->input->post();

			$requestData['type'] 	= $postusertype;
			$token = $this->input->post('cf-turnstile-response');
			$secret = $this->config->item('turnstile_secretkey');

			//echo $token;

			$response = file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, stream_context_create([
				'http' => [
					'method' => 'POST',
					'header' => 'Content-type: application/x-www-form-urlencoded',
					'content' => http_build_query([
						'secret' => $secret,
						'response' => $token,
						'remoteip' => $this->input->ip_address()
					])
				]
			]));

			// $result = json_decode($response);

			//   echo '<pre>';print_r($result);

			//   exit;

			$data 			= $this->Users_Model->forgotPassword($requestData);



			if ($data == '1') set_flash_message('success', 'Please check your email inbox and follow the steps, as instructed, to reset your password.');

			elseif ($data == '3') set_flash_message('error', 'Incorrect Email ID.');

			else set_flash_message('error', 'Try Later.');



			redirect('login/' . $usertypename);
		}



		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['usertype']		= $usertype;

		$pagedata['usertypename']	= $usertypename;



		$data['plugins'] 			= ['validation'];

		$data['content'] 			= $this->load->view('authentication/forgotpassword/index', $pagedata, true);



		$this->layout1($data);
	}



	public function verification($id, $usertype = '')

	{

		if ($usertype != '') {

			if (!isset($this->config->item('usertype1')[$usertype])) {

				redirect('');
			}



			$usertype 		= $this->config->item('usertype1')[$usertype];

			$usertypename 	= $this->config->item('usertype2')[$usertype];

			$requesttype	= $usertype;
		} else {

			$usertype 		= '';

			$usertypename 	= '';

			$requesttype	= '1';
		}



		$checkID 	= $this->Users_Model->checkEncryptUserID($id, ['type' => $requesttype]);



		if ($checkID == '2') {

			set_flash_message('error', 'Try Later.');

			redirect('login/' . $usertypename);
		}



		if ($this->input->post()) {

			$this->form_validation->set_rules('newpassword', 		'New Password',				'trim|required|min_length[6]');

			$this->form_validation->set_rules('confirmnewpassword', 'Confirm New Password',		'trim|required|min_length[6]|matches[newpassword]');



			if ($this->form_validation->run() != FALSE) {

				$requestData 			= $this->input->post();

				$requestData['id']		= $id;

				$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0', '1', '2']], ['users', 'usersplumber']);

				// $old_password = $result['password_raw'];

				// if($old_password!=$requestData['newpassword'] && $result['pirbonline_regno']!='0' && $result['pirbonline_regno']!=NULL){ //update

				// 	$curlData['email'] 		= $result['email'];

				// 	$curlData['password'] 	= $requestData['newpassword'];

				// 	$curlData['userid'] 	= $result['pirbonline_regno'];				

				// 	//$this->pirbonline_curlupdate($curlData); // update

				// 	//echo "working";die;

				// }



				$data 					= $this->Users_Model->resetPassword($requestData);



				if ($data) set_flash_message('success', 'Password changed successfully.');

				else set_flash_message('error', 'Try Later.');



				redirect('login/' . $usertypename);
			}
		}



		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['usertype']		= $usertype;

		$pagedata['usertypename']	= $usertypename;



		$data['plugins'] 			= ['validation'];

		$data['content'] 			= $this->load->view('authentication/forgotpassword/verification', $pagedata, true);

		$this->layout1($data);
	}


	public function reset($token = '')
	{
		$this->load->model('Users_Model');
		$this->load->model('Plumber_Model');

		if (empty($token)) {
			set_flash_message('error', 'Invalid or expired password reset link.');
			redirect('login/plumber');
		}

		$userData = $this->Users_Model->validatePlumberResetToken($token);

		if (!$userData) {
			set_flash_message('error', 'This password reset link is invalid or has expired.');
			redirect('login/plumber');
		}

		$errorMessage = '';

		if ($this->input->post()) {
			$newpassword        = (string)$this->input->post('newpassword');
			$confirmnewpassword = (string)$this->input->post('confirmnewpassword');

			if (strlen($newpassword) < 8) {
				$errorMessage = 'Password must be at least 8 characters long.';
			} elseif (!preg_match('/[A-Z]/', $newpassword)) {
				$errorMessage = 'Password must contain at least 1 uppercase letter.';
			} elseif (!preg_match('/[a-z]/', $newpassword)) {
				$errorMessage = 'Password must contain at least 1 lowercase letter.';
			} elseif (!preg_match('/[0-9]/', $newpassword)) {
				$errorMessage = 'Password must contain at least 1 numeric character.';
			} elseif ($newpassword !== $confirmnewpassword) {
				$errorMessage = 'Password and confirmed password do not match.';
			} else {
				// Re-confirm that one-time hashed user_id has not expired / been used
				$recheckUser = $this->Users_Model->validatePlumberResetToken($token);

				if (!$recheckUser) {
					set_flash_message('error', 'This password reset link is invalid or has expired.');
					redirect('login/plumber');
				}

				$updateData = [
					'id'          => $recheckUser['id'],
					'newpassword' => $newpassword
				];

				$updated = $this->Users_Model->resetPassword($updateData);

				if ($updated) {
					set_flash_message('success', 'Password changed successfully. Please log in with your new password.');
					redirect('login/plumber');
				} else {
					$errorMessage = 'Try Later.';
				}
			}
		}

		$pagedata['token']        = $token;
		$pagedata['email']        = $userData['email'];
		$pagedata['errorMessage'] = $errorMessage;
		$pagedata['notification'] = $this->getNotification();

		$data['page']        = 'login';
		$data['headertitle'] = 'Reset Password';
		$data['plugins']     = ['validation'];
		$data['content']     = $this->load->view('plumbers/authentication/forgotpassword/reset_password', $pagedata, true);

		$this->layout($data);
	}
}
