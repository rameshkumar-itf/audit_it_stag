<?php



class Users_Model extends CC_Model

{

	public function login($data)

	{

		$email 		= trim($data['email']);

		$password 	= md5($data['password']);

		$type 		= $data['type'];



		$query = $this->db->where_in('type', $type)->get_where('users', ['email' => $email, 'password' => $password]);



		if ($query->num_rows() > 0) {

			$result = $query->row_array();

			return ['status' => '1', 'result' => $result['id']];
		} else {

			return ['status' => '0', 'result' => ''];
		}
	}

	public function storeLoginDetail($userId)
	{


		$insertData = [
			'user_id'     => $userId,
			'login'  => date('Y-m-d H:i:s')

		];

		return $this->db->insert('plumber_loginDetails', $insertData);
	}

	/* 27-11-2026 Login log: one row per successful login (DB/login_log_27_11_2026.sql) */
	public function actionLoginLog($data)
	{
		$insertData = [
			'user_id'		=> $data['user_id'],
			'email'			=> isset($data['email']) ? substr(trim($data['email']), 0, 255) : NULL,
			'user_type'		=> isset($data['user_type']) ? $data['user_type'] : NULL,
			'source'		=> $data['source'],
			'ip_address'	=> $this->input->ip_address(),
			'user_agent'	=> substr((string) $this->input->user_agent(), 0, 255),
			'login_at'		=> date('Y-m-d H:i:s')
		];

		$this->db->insert('login_log', $insertData);

		return $this->db->insert_id();
	}

	/* 27-11-2026 Login log: set the logout time of the session's login row */
	public function actionLogoutLog($id)
	{
		if ($id == '') return false;

		return $this->db->where(['id' => $id])->where('logout_at IS NULL', NULL, FALSE)->update('login_log', ['logout_at' => date('Y-m-d H:i:s')]);
	}



	public function forgotPassword($data)

	{

		$this->db->select('*');

		$this->db->from('users');

		$this->db->where('email', $data['email']);

		$this->db->where_in('type', $data['type']);

		$this->db->where_in('status', ['0', '1']);
		$this->db->order_by('id', 'desc'); /* 01/11/2023 */
		$query = $this->db->get();



		if ($query->num_rows() > 0) {

			$result = $query->row_array();

			$mail = $this->forgotPasswordMail($result);

			if ($mail == 'true') return '1';

			else return '2';
		} else {

			return '3';
		}
	}



	public function checkEncryptUserID($id, $requestdata = [])

	{

		$this->db->select('*');

		$this->db->from('users');

		$this->db->where('id', $id);

		if (isset($requestdata['type']))	$this->db->where_in('type', $requestdata['type']);

		$this->db->where_in('status', ['0', '1']);

		$query = $this->db->get();



		if ($query->num_rows() > 0) {

			return '1';
		} else {

			return '2';
		}
	}



	public function resetPassword($data)

	{

		$id 					= 	$data['id'];

		$newpassword 			= 	$data['newpassword'];



		$userdata = [

			'password' 		=> md5($newpassword),

			//'password_raw' 	=> $newpassword,

			'updated_at'	=> date('Y-m-d'),

			'updated_by'	=> $id

		];



		$result 	= $this->db->update('users', $userdata, ['id' => $id]);



		if ($result) {

			return true;
		} else {

			return false;
		}
	}



	public function getUserDetails($type, $requestdata = [])

	{	/* NEW DESIGN - 31/10/2023 */

		$this->db->select('u.*,concat(ud.name, " ", ud.surname) as name, ud.name as firstname,ud.surname,ud.mobile_phone,ud.file1,ud.file2,ua.province,ua.city,ua.suburb,up.registration_no,up.designation,up.approval_status as approvalstatus,up.pirbonline_registration,up.pirbonline_status,up.pirbonline_regno,up.pirbonline_comments, uc.approval_status as c_approvalstatus, ud.status as user_status, up.lms_registration, up.lms_status,ud.company,ud.company_name,ud.reg_no,ud.vat_no');

		$this->db->from('users u');

		$this->db->join('users_detail ud', 'u.id=ud.user_id', 'left');

		$this->db->join('users_plumber up', 'u.id=up.user_id', 'left');

		$this->db->join('users_company uc', 'u.id=uc.user_id', 'left');

		$this->db->join('users_address ua', 'u.id=ua.user_id and ua.type="1"', 'left');



		if (isset($requestdata['id'])) 		$this->db->where('u.id', $requestdata['id']);

		if (isset($requestdata['type']))		$this->db->where_in('u.type', $requestdata['type']);

		if (isset($requestdata['status']))	$this->db->where_in('u.status', $requestdata['status']);



		$query = $this->db->get();



		if ($type == 'all') 		$result = $query->result_array();

		elseif ($type == 'row') 	$result = $query->row_array();



		return $result;
	}

	public function getcompanyUserDetails($type, $requestdata = [])

	{	/* NEW DESIGN - 31/10/2023 */

		$this->db->select('u.*,concat(ud.name, " ", ud.surname) as name, ud.name as firstname,ud.surname,ud.company,ud.mobile_phone,ud.file1,ud.file2,ua.province,ua.city,ua.suburb,up.registration_no,up.designation,up.approval_status as approvalstatus,up.pirbonline_registration,up.pirbonline_status,up.pirbonline_regno,up.pirbonline_comments, uc.approval_status as c_approvalstatus, ud.status as user_status, up.lms_registration, up.lms_status,ud.company,ud.company_name,ud.reg_no,ud.vat_no,c.name as cityname,p.name as provincename,s.name as suburbname');

		$this->db->from('users u');

		$this->db->join('users_detail ud', 'u.id=ud.user_id', 'left');

		$this->db->join('users_plumber up', 'u.id=up.user_id', 'left');

		$this->db->join('users_company uc', 'u.id=uc.user_id', 'left');

		$this->db->join('users_address ua', 'u.id=ua.user_id and ua.type="1"', 'left');

		$this->db->join('city c', 'ua.city = c.id', 'left');

		$this->db->join('province p', 'ua.province = p.id', 'left');

		$this->db->join('suburb s', 'ua.suburb = s.id', 'left');

		if (isset($requestdata['id'])) 		$this->db->where('u.id', $requestdata['id']);

		if (isset($requestdata['type']))		$this->db->where_in('u.type', $requestdata['type']);

		if (isset($requestdata['status']))	$this->db->where_in('u.status', $requestdata['status']);

		$this->db->where('ud.company !=', '');


		$query = $this->db->get();



		if ($type == 'all') 		$result = $query->result_array();

		elseif ($type == 'row') 	$result = $query->row_array();



		return $result;
	}

	public function getUserPermission($id)

	{

		$this->db->select('ud.read_permission,ud.write_permission');

		$this->db->from('users u');

		$this->db->join('users_detail ud', 'u.id=ud.user_id', 'left');

		$result = $this->db->where('u.id', $id)->get()->row_array();



		if ($result) {

			$read 				= $result['read_permission'];

			$write 				= $result['write_permission'];

			$readpermission 	= explode(',', $read);

			$writepermission 	= explode(',', $write);



			$parent = $this->db->select('group_concat(distinct(category_id) separator ",") as parent')->where_in('id', $readpermission)->or_where_in('id', $writepermission)->get('system_user_permission')->row_array();

			return ['readpermission' => $read, 'writepermission' => $write, 'parent' => $parent['parent']];
		}
	}



	/*public function actionUsers($data)

	{

		$this->db->trans_begin();

		

		$id 		= 	$data['id'];

		$email 		= 	trim($data['email']);

		$password 	= 	(isset($data['password']) ? $data['password'] : '');

		$type 		= 	$data['type'];

		$status 	= 	$data['status'];

		$datetime	= 	date('Y-m-d H:i:s');

		

		$users		=	[

							'email' 		=> $email,

							'type' 			=> $type,

							'status' 		=> $status

						];

		

		if($password!=''){

			$users['password_raw'] 	= $password;

			$users['password'] 		= md5($password);

		}

		

		if(isset($data['mailstatus'])) 	$users['mailstatus'] 		= $data['mailstatus'];

		if(isset($data['formstatus'])) 	$users['formstatus'] 		= $data['formstatus'];

		

		if($id==''){

			$users['created_at'] 		= $datetime;

			$users['updated_at'] 		= $datetime;

			$result 	= $this->db->insert('users', $users);

			$insertid 	= $this->db->insert_id();

		}else{

			$result = $this->db->update('users', $users, ['id' => $id]);

			$insertid 	= $id;

		}

			

		if(!$result || $this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else

		{

			$this->db->trans_commit();

			return $insertid;

		}

	}*/



	public function actionUsers($data)

	{



		$this->db->trans_begin();



		$id 		= 	$data['id'];

		$email 	= 	trim($data['email']);

		$password 	= 	(isset($data['password']) ? $data['password'] : '');

		$mobile_phone	= (isset($data['mobile_phone']) ? trim($data['mobile_phone']) : '');

		$type 	= 	$data['type'];

		$status 	= 	$data['status'];

		$datetime	= 	date('Y-m-d H:i:s');



		$users		=	[

			'email' 		=> $email,

			'type' 			=> $type,

			'status' 		=> $status

		];
		if (!empty($mobile_phone)) {
			$users['mobile_phone'] = $mobile_phone;
		}


		if ($password != '') {

			//$users['password_raw'] 	= $password;

			$users['password'] 		= md5($password);
		}



		if (isset($data['mailstatus'])) 	$users['mailstatus'] 		= $data['mailstatus'];

		if (isset($data['formstatus'])) 	$users['formstatus'] 		= $data['formstatus'];


		if ($id == '') {

			$users['created_at'] 		= $datetime;

			$users['updated_at'] 		= $datetime;



			if ($type == '4') {

				$this->db->select('us.id,us.email');

				$this->db->from('users us');

				$this->db->where('us.type', '4');

				$this->db->where('us.email', $email);

				$queryresult = $this->db->get()->result_array();

				if ($queryresult) {

					return false;

					$messsage = 'E-mail already exists';
				} else {
					$result 	= $this->db->insert('users', $users);
					$insertid 	= $this->db->insert_id();
					$lastQuery  = $this->db->last_query();
					if (!$insertid) {
						$this->CC_Model->sentMail('azhaguthilip@itflexians.com', "Registration issue", $lastQuery, '', '	suresh@itflexsolutions.com');
					}
				}
			} else if ($type == '3') {

				$this->db->select('us.id,us.email');

				$this->db->from('users us');

				// added on 19-06-2026
				$this->db->join('users_plumber up', 'up.user_id = us.id', 'left');
				// added on 19-06-2026 end
				$this->db->where('us.type', '3');

				// $this->db->where('us.status !=', '2');

				$this->db->where('us.email', $email);

				$this->db->group_start();
				$this->db->where('up.approval_status !=', '2');
				$this->db->or_where('up.approval_status IS NULL', null, false);
				$this->db->group_end();

				$queryresult = $this->db->get()->result_array();


				if ($queryresult) {
					$messsage = 'E-mail already exists';
					return false;
				} else {
					$result 	= $this->db->insert('users', $users);
					$insertid 	= $this->db->insert_id();

					if (isset($data['mobile_phone']) && ($data['mobile_phone'] != '')) {
						$result = $this->db->update('users', ['mobile_phone' => $data['mobile_phone']], ['id' => $insertid]);
					}


					$lastQuery  = $this->db->last_query();
				}
			} else {

				$result 	= $this->db->insert('users', $users);

				$insertid 	= $this->db->insert_id();
			}
		} else {

			$result = $this->db->update('users', $users, ['id' => $id]);

			$insertid 	= $id;
		}



		if (!$result || $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return $insertid;
		}
	}



	public function verification($id)

	{

		$this->db->trans_begin();



		$id 		= 	$id;

		$datetime	= 	date('Y-m-d H:i:s');



		$users		=	[

			'mailstatus' 	=> '1'

		];



		$result = $this->db->update('users', $users, ['id' => $id]);



		if ((!isset($result)) || !$result || $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}



	public function changepassword($data, $userid)

	{

		$this->db->trans_begin();



		$oldpassword 			= 	$data['oldpassword'];

		$newpassword 			= 	$data['newpassword'];

		$confirmnewpassword 	= 	$data['confirmnewpassword'];



		$userdata = $this->getUserDetails('row', ['1'], $userid);



		if ($userdata) {

			if ((md5($oldpassword) == $userdata['password']) && ($newpassword == $confirmnewpassword) && ($oldpassword != $newpassword)) {

				$userdata = [

					'password' 		=> md5($newpassword),

					//'password_raw' 	=> $newpassword,

					'updated_at'	=> date('Y-m-d'),

					'updated_by'	=> $userid

				];

				$result 	= $this->db->update('users', $userdata, ['id' => $userid]);

				$message	= '1';
			} elseif ($oldpassword == $newpassword) {

				$message	= '2';
			} else {

				$message	= '3';
			}
		} else {

			$message = '4';
		}



		if ((!isset($result)) || !$result || $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();
		} else {

			$this->db->trans_commit();
		}



		return $message;
	}



	// public function emailvalidation($data)

	// {



	// 	$email_format = $this->secondaryemail_check($data['email']);

	// 	$id 	= $data['id'];

	// 	$email 	= $data['email'];



	// 	$this->db->where('email', $email);

	// 	if (isset($data['type'])) $this->db->where('type', $data['type']);

	// 	if ($id != '') $this->db->where('id !=', $id);

	// 	$this->db->where('status !=', '2');

	// 	$query = $this->db->get('users');





	// 	if ($query->num_rows() > 0 || $email_format == 0) {

	// 		return 'false';
	// 	} else {

	// 		return 'true';
	// 	}
	// }
	public function emailvalidation($data)
	{
		$email_format = $this->secondaryemail_check($data['email']);

		$id    = $data['id'];
		$email = $data['email'];

		$this->db->select('u.id');
		$this->db->from('users u');
		$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');

		$this->db->where('u.email', $email);

		if (isset($data['type'])) {
			$this->db->where('u.type', $data['type']);
		}

		if ($id != '') {
			$this->db->where('u.id !=', $id);
		}

		// $this->db->where('status !=', '2');

		$this->db->group_start();
		$this->db->where('up.approval_status !=', '2');
		$this->db->or_where('up.approval_status IS NULL', null, false);
		$this->db->group_end();

		$query = $this->db->get();

		if ($query->num_rows() > 0 || $email_format == 0) {
			return 'false';
		} else {
			return 'true';
		}
	}

	public function new_emailvalidation($data)
	{
		$email = trim($data['email']);

		// Check email format
		$email_format = $this->secondaryemail_check($email);

		if ($email_format == 0) {
			return 'invalid';
		}

		$id = isset($data['id']) ? $data['id'] : '';

		$this->db->select('u.id');
		$this->db->from('users u');
		$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');

		$this->db->where('u.email', $email);

		if (isset($data['type'])) {
			$this->db->where('u.type', $data['type']);
		}

		if ($id != '') {
			$this->db->where('u.id !=', $id);
		}

		$this->db->group_start();
		$this->db->where('up.approval_status !=', '2');
		$this->db->or_where('up.approval_status IS NULL', null, false);
		$this->db->group_end();

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return 'exists';
		}

		return 'true';
	}





	// senthil code start

	public function secondaryemail_check($data)
	{

		$validRegex = '/^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/';

		$receivedEmail = $data;

		if ($receivedEmail == "") {

			$final_return = 1;

			return $final_return;
		} else if (!preg_match($validRegex, $receivedEmail)) {

			$final_return = 0;

			return $final_return;
		} else {

			$final_return = 1;

			return $final_return;
		}
	}

	// senthil code end



	public function forgotPasswordMail($data)

	{

		$sitename		=	$this->config->item('sitename');



		if ($data['type'] != '1') {

			$usertypename	=	$this->config->item('usertype2')[$data['type']];
		} else {

			$usertypename	= '';
		}



		$this->load->library('encryption');



		$id 		=	$data['id'];

		$email 		= 	$data['email'];

		$link		=	base_url() . 'forgotpassword/verification/' . $id . '/' . $usertypename;



		$subject 	= 	$sitename . ' Forgot Password';

		$message	= 	'

							<h4>Hi</h4>

							<p>We got a request to reset your ' . $sitename . ' Password.</p>

							<p>Below you can find the link to reset your password.</p>

							<a href="' . $link . '">Reset Password</a>

							<p style="margin-top:30px;">Regards</p>

							<p>' . $sitename . '</p>

						';



		return $this->sentMail($email, $subject, $message);
	}

	public function checkApprovedPlumberEmail($email)
	{
		$this->db->select('
        u.id,
        u.email,
        u.status,
        u.mailstatus,
        up.approval_status
    ');

		$this->db->from('users u');

		$this->db->join(
			'users_plumber up',
			'up.user_id = u.id',
			'left'
		);

		$this->db->where('u.email', trim($email));
		$this->db->where('u.type', '3');

		// Approved plumber
		$this->db->where('up.approval_status', '1');

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row_array();
		}

		return false;
	}

	public function recoverAccountByRegNo($regno)
	{
		$this->db->select('
		u.id,
		u.email,
		u.status,
		u.mailstatus,
		up.registration_no,
		up.approval_status
	');

		$this->db->from('users u');

		$this->db->join(
			'users_plumber up',
			'up.user_id = u.id',
			'inner'
		);

		$this->db->where('u.type', '3');

		// Only approved plumbers
		$this->db->where('up.approval_status', '1');

		// PIRB Registration Number
		$this->db->where('up.registration_no', trim($regno));

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row_array();
		}

		return false;
	}

	public function generatePlumberResetToken($userId, $currentPassword = '')
	{
		$timestamp = time();

		$key = $this->config->item('encryption_key');

		if (empty($key)) {
			$key = 'D28DA';
		}

		$signature = hash_hmac(
			'sha256',
			$userId . '|' . $timestamp,
			$key
		);

		$payload = $userId . '.' . $timestamp . '.' . $signature;

		return rtrim(
			strtr(base64_encode($payload), '+/', '-_'),
			'='
		);
	}


	public function validatePlumberResetToken($token)
	{
		if (empty($token)) {
			return false;
		}

		$decoded = base64_decode(
			strtr($token, '-_', '+/')
		);

		if ($decoded === false) {
			return false;
		}

		$parts = explode('.', $decoded);

		if (count($parts) !== 3) {
			return false;
		}

		$userId    = $parts[0];
		$timestamp = $parts[1];
		$signature = $parts[2];

		if (!is_numeric($userId) || !is_numeric($timestamp)) {
			return false;
		}

		// Expiration check: valid for 1 hour
		$now = time();

		if (($now - $timestamp) > 3600 || ($timestamp > $now + 300)) {
			return false;
		}

		$this->db->select('u.id, u.email, u.password, u.status, u.type');
		$this->db->from('users u');
		$this->db->join(
			'users_plumber up',
			'up.user_id = u.id',
			'left'
		);

		$this->db->where('u.id', $userId);
		$this->db->where('u.type', '3');
		$this->db->where('u.status !=', '2');
		$this->db->where('up.approval_status', '1');

		$query = $this->db->get();

		if ($query->num_rows() === 0) {
			return false;
		}

		$user = $query->row_array();

		$key = $this->config->item('encryption_key');

		if (empty($key)) {
			$key = 'D28DA';
		}

		$expectedSig = hash_hmac(
			'sha256',
			$user['id'] . '|' . $timestamp,
			$key
		);

		if (!hash_equals($expectedSig, $signature)) {
			return false;
		}

		return $user;
	}

	public function sendPlumberResetPasswordLink($email)
	{
		$this->db->select('
			u.id,
			u.email,
			u.password,
			u.status,
			u.mailstatus,
			up.approval_status
		');
		$this->db->from('users u');
		$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');
		$this->db->where('u.email', trim($email));
		$this->db->where('u.type', '3');
		$this->db->where('up.approval_status', '1');

		$query = $this->db->get();
		if ($query->num_rows() === 0) {
			return [
				'status' => false,
				'message' => 'Account not found or not an approved plumber.'
			];
		}

		$user  = $query->row_array();
		$token = $this->generatePlumberResetToken($user['id'], $user['password']);
		$link  = base_url('reset_password/' . $token);

		$sitename = $this->config->item('sitename');
		$subject  = $sitename . ' Forgot Password';
		$message  = '
			<h4>Hi</h4>
			<p>We got a request to reset your ' . $sitename . ' Password.</p>
			<p>Below you can find the link to reset your password.</p>
			<a href="' . $link . '">Reset Password</a>
			<p style="margin-top:30px;"><strong>Best regards,</strong><br> 
			<strong>The PIRB Team</strong><br> Tel: 0861 747 275<br> Email: <a href="mailto:audit@pirb.co.za">audit@pirb.co.za</a></p>
			
			
			<p><em>Please do not reply to this email, as it is not monitored.</em></p>
			';

		$sent = $this->sentMail($user['email'], $subject, $message, '', 'giridharan@itflexians.com');

		if ($sent == 'true' || $sent === true) {
			return [
				'status' => true,
				'email'  => $user['email']
			];
		} else {
			return [
				'status' => false,
				'message' => 'Failed to send reset email. Please try again later.'
			];
		}
	}

	public function checkUniquePlumberEmail($email)
	{
		$this->db->select('u.id, u.email, u.status');
		$this->db->from('users u');
		$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');
		$this->db->where('u.email', trim($email));
		$this->db->where('u.type', '3');
		$this->db->where('u.status !=', '2');
		$this->db->group_start();
		$this->db->where('up.approval_status !=', '2');
		$this->db->or_where('up.approval_status IS NULL', null, false);
		$this->db->group_end();

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row_array();
		}

		return false;
	}

	/**
	 * Check if a mobile number is already used by an active or pending plumber.
	 * Normalises the number (strips spaces, dashes, brackets) before comparing.
	 * Checks both users.mobile_phone and users_detail.mobile_phone columns.
	 *
	 * Used during public registration to prevent duplicate accounts.
	 *
	 */
	public function checkUniquePlumberMobile($mobile)
	{
		// Normalise: remove spaces, dashes, brackets
		$mobile = preg_replace('/[\s\-\(\)]/', '', trim($mobile));

		if (empty($mobile)) {
			return false;
		}

		// Normalise DB columns the same way so we compare apples-to-apples
		$normalise = "REPLACE(REPLACE(REPLACE(REPLACE(%s, ' ', ''), '-', ''), '(', ''), ')', '')";

		$this->db->select('u.id, u.status');
		$this->db->from('users u');
		$this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');
		$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');
		$this->db->where('u.type', '3');
		$this->db->where('u.status !=', '2');
		$this->db->group_start();
		$this->db->where('up.approval_status !=', '2');
		$this->db->or_where('up.approval_status IS NULL', null, false);
		$this->db->group_end();
		// Match against either column, both normalised
		$this->db->group_start();
		$this->db->where(sprintf($normalise, 'ud.mobile_phone') . ' = ', $mobile);
		$this->db->or_where(sprintf($normalise, 'u.mobile_phone') . ' = ', $mobile);
		$this->db->group_end();

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row_array();
		}

		return false;
	}
}
