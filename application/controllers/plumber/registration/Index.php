<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}
		$this->load->model('CC_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Communication_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('Diary_Model');
		$this->load->model('Coc_Model');
		$this->load->model('Renewal_Model');

		$this->load->model('Rates_Model');
	}

	// public function index()
	// {
	// 	$userid		= 	$this->getUserID();
	// 	$result		= 	$this->Plumber_Model->getList('row', ['id' => $userid, 'status' => ['0', '1']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress']);
	// 	//echo '<pre>';print_r($result);exit();

	// 	if (!$result) {
	// 		redirect('admin/plumber/index');
	// 	}

	// 	if ($result['formstatus'] == '1') {
	// 		redirect('plumber/profile/index');
	// 	}

	// 	if ($this->input->post()) {
	// 		$requestData 				= 	$this->input->post();
	// 		$requestData['user_id']	 	= 	$userid;
	// 		$requestData['formstatus'] 	= 	'1';

	// 		$isNewForm = ($this->input->get('view') == 'new' || isset($requestData['is_new_form']));
	// 		if ($isNewForm) {
	// 			// Application status 9 = Payment Received (Ticked in Pending Plumber queue)
	// 			$requestData['application_status'] = ['9'];
	// 		}

	// 		$form_data = $this->db->select('access_token')->from('users')->where('id', $userid)->get()->row_array();
	// 		$date 	= date('Y-m-d H:i:s');
	// 		if (!empty($form_data['access_token'])) {
	// 			$requestData['form_submitted_at'] = $date;
	// 		}
	// 		$log_data['profile_created_on'] = $date;
	// 		$emailsent = $this->db->update('email_log', $log_data, ['user_id' => $userid]);

	// 		$requestData['registrationpending'] = 'registrationpending';

	// 		$data 						=  	$this->Plumber_Model->action($requestData);

	// 		if (isset($data)) {
	// 			if ($isNewForm) {
	// 				$this->load->model('Renewal_Model');
	// 				$designation = isset($requestData['designation']) ? $requestData['designation'] : '1';

	// 				// Build other-fee array from what the user selected (card + delivery)
	// 				$otherfee = $this->buildRegistrationOtherFee($requestData);

	// 				// Generate registration invoice with correct fees (inv_type = 5)
	// 				$this->Renewal_Model->updatedata($userid, $designation, '5', '', '', $otherfee, 'availableinvoice', 'customfunction');

	// 				// Mark invoice as Paid (status = 1) for payment received
	// 				$this->db->update('invoice', ['status' => '1'], ['user_id' => $userid, 'inv_type' => '5']);
	// 			}

	// 			$plumberdata 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

	// 			/* NEW DESIGN - Admin Notification - 09/11/2023 */
	// 			$adminnotification = $this->Communication_Model->getList('row', ['id' => '4', 'msgstatus' => '1']);

	// 			if ($adminnotification) {
	// 				$postdata['notification_id']    = '4';
	// 				$postdata['plumber_id']         = $userid;

	// 				$body    = [
	// 					'{Plumbers Name and Surname}'       => $plumberdata['name'] . ' ' . $plumberdata['surname'],
	// 					'{Company}'             			=> isset($plumberdata['companyname']) ? $plumberdata['companyname'] : ''
	// 				];

	// 				$postdata['body'] = serialize($body);

	// 				$this->Communication_Model->admin_notification_action($postdata);
	// 			}
	// 			/* NEW DESIGN - Admin Notification - End */

	// 			$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '4', 'emailstatus' => '1']);

	// 			if ($notificationdata) {
	// 				$body 	= str_replace(['{Plumbers Name and Surname}', '{Company}'], [$plumberdata['name'] . ' ' . $plumberdata['surname'], isset($plumberdata['companyname']) ? $plumberdata['companyname'] : ''], $notificationdata['email_body']);
	// 				$this->CC_Model->sentMail($plumberdata['email'], $notificationdata['subject'], $body);
	// 			}

	// 			$settingsdetail = $this->Systemsettings_Model->getList('row');
	// 			if ($settingsdetail && $settingsdetail['otp'] == '1') {
	// 				$smsdata 	= $this->Communication_Model->getList('row', ['id' => '4', 'smsstatus' => '1']);

	// 				if ($smsdata) {
	// 					$sms = $smsdata['sms_body'];
	// 					$this->sms(['no' => $plumberdata['mobile_phone'], 'msg' => $sms]);
	// 				}
	// 			}

	// 			$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '1', 'type' => '2']);
	// 			set_flash_message('success', 'Thanks for submitting the application. You will get notified through email about the application status.');
	// 		} else {
	// 			set_flash_message('error', 'Try Later.');
	// 		}

	// 		if ($isNewForm) {
	// 			redirect('plumber/registration/index?view=new&status=success');
	// 		} else {
	// 			redirect('plumber/profile/index');
	// 		}
	// 	}


	// 	$pagedata['notification'] 		= $this->getNotification();
	// 	$pagedata['notification1'] 		= $this->getNotification();
	// 	$pagedata['province'] 			= $this->getProvinceList();
	// 	$pagedata['qualificationroute'] = $this->getQualificationRouteList();
	// 	$pagedata['plumberrates'] 		= $this->getPlumberRates();
	// 	$pagedata['company'] 			= $this->getCompanyList();
	// 	$pagedata['adminfee'] 			= $this->getRates($this->config->item('assessmentfee'));/* 10/05/2023 */
	// 	$pagedata['cardfee'] 			= $this->getRates($this->config->item('cardfee'));

	// 	$pagedata['rates'] = $this->Rates_Model->getRatesByName();

	// 	$pagedata['titlesign'] 			= $this->config->item('titlesign');
	// 	$pagedata['gender'] 			= $this->config->item('gender');
	// 	$pagedata['racial'] 			= $this->config->item('racial');
	// 	$pagedata['yesno'] 				= $this->config->item('yesno');
	// 	$pagedata['othernationality'] 	= $this->config->item('othernationality');
	// 	$pagedata['homelanguage'] 		= $this->config->item('homelanguage');
	// 	$pagedata['disability'] 		= $this->config->item('disability');
	// 	$pagedata['citizen'] 			= $this->config->item('citizen');
	// 	$pagedata['deliverycard'] 		= $this->config->item('deliverycard');
	// 	$pagedata['employmentdetail'] 	= $this->config->item('employmentdetail');
	// 	$pagedata['designation1'] 		= $this->config->item('designation1');
	// 	$pagedata['criminalact'] 		= $this->config->item('criminalact');
	// 	$pagedata['registerprocedure'] 	= $this->config->item('registerprocedure');
	// 	$pagedata['acknowledgement'] 	= $this->config->item('acknowledgement');
	// 	$pagedata['codeofconduct'] 		= $this->config->item('codeofconduct');
	// 	$pagedata['declaration'] 		= $this->config->item('declaration');
	// 	$pagedata['qualificationtype'] 	= $this->config->item('qualificationtype');
	// 	$pagedata['userid'] 			= $userid;
	// 	$pagedata['result'] 			= $result;
	// 	$pagedata['settings'] = $this->Systemsettings_Model->getList('row');

	// 	$data['page']				= 'register';

	// 	$view = $this->input->get('view'); // ?view=new or ?view=old

	// 	if ($view == 'new') {
	// 		$viewFile = 'plumber/registration/index_new';
	// 	} else {
	// 		$viewFile = 'plumber/registration/index'; // old form
	// 	}

	// 	$data['plugins'] = ['sweetalert', 'validation', 'datepicker', 'inputmask', 'select2', 'csschart'];
	// 	$data['content'] = $this->load->view($viewFile, (isset($pagedata) ? $pagedata : ''), true);

	// 	$this->layout2($data);
	// }

	public function index($usertype = '')
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		if ($usertype != '') {
			if (!isset($this->config->item('usertype1')[$usertype])) {
				redirect('');
			}
			$usertype 		= $this->config->item('usertype1')[$usertype];
			$usertypename 	= $this->config->item('usertype2')[$usertype];
			$requesttype	= [$usertype];
		} else {
			$usertype 		= '';
			$usertypename 	= '';
			$requesttype	= ['1', '2'];
		}

		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['qualificationroute'] = $this->getQualificationRouteList();
		$pagedata['plumberrates'] 		= $this->getPlumberRates();
		$pagedata['company'] 			= $this->getCompanyList();
		$pagedata['adminfee'] 			= $this->getRates($this->config->item('assessmentfee'));
		$pagedata['cardfee'] 			= $this->getRates($this->config->item('cardfee'));
		// 01-12-2026: delivery fees from rates (same ids as buildRegistrationOtherFee / invoice)
		$pagedata['postagefee'] 		= $this->getRates($this->config->item('postage'));
		$pagedata['courierfee'] 		= $this->getRates($this->config->item('couriour'));
		$pagedata['collectfee'] 		= $this->getRates($this->config->item('collectedbypirb'));
		$pagedata['rates'] 				= $this->Rates_Model->getRatesByName();

		$pagedata['titlesign'] 			= $this->config->item('titlesign');
		$pagedata['gender'] 			= $this->config->item('gender');
		$pagedata['racial'] 			= $this->config->item('racial');
		$pagedata['yesno'] 				= $this->config->item('yesno');
		$pagedata['othernationality'] 	= $this->config->item('othernationality');
		$pagedata['nationality_options'] 		= $this->config->item('nationality');
		$pagedata['homelanguage'] 		= $this->config->item('homelanguage');
		$pagedata['disability'] 		= $this->config->item('disability');
		$pagedata['citizen'] 			= $this->config->item('citizen');
		$pagedata['deliverycard'] 		= $this->config->item('deliverycard');
		$pagedata['employmentdetail'] 	= $this->config->item('employmentdetail');
		$pagedata['designation1'] 		= $this->config->item('designation1');
		$pagedata['criminalact'] 		= $this->config->item('criminalact');
		$pagedata['registerprocedure'] 	= $this->config->item('registerprocedure');
		$pagedata['acknowledgement'] 	= $this->config->item('acknowledgement');
		$pagedata['codeofconduct'] 		= $this->config->item('codeofconduct');
		$pagedata['declaration'] 		= $this->config->item('declaration');
		$pagedata['qualificationtype'] 	= $this->config->item('qualificationtype');
		$pagedata['designationInfo'] 	= $this->config->item('designationInfo');

		// Retrieve any session application data if preserved
		$sessionReg = isset($_SESSION['registration_data']) ? $_SESSION['registration_data'] : [];
		$pagedata['userid']     = '';
		$pagedata['result']     = !empty($sessionReg) ? $sessionReg : [];
		$pagedata['reg_status'] = $this->input->get('status');
		$pagedata['inv_id']     = $this->input->get('inv_id');

		$pagedata['settings'] = $this->Systemsettings_Model->getList('row');

		$pagedata['usertype']		= $usertype;
		$pagedata['usertypename']	= $usertypename;
		$data['page']				= 'register';
		$data['exception']			= 1;
		$data['headertitle']		= 'Plumber Portal';
		$data['from']				= 'old' . $usertypename;
		$data['sidebar']			= $this->load->view('plumbers/template/sidebar2', $data, true);

		$data['plugins'] = ['sweetalert', 'validation', 'datepicker', 'inputmask', 'select2', 'csschart'];

		$data['content'] = $this->load->view('plumbers/authentication/registration/index', $pagedata, true);

		$this->layout($data);
	}

	public function index_new($usertype = '')
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		if ($usertype != '') {
			if (!isset($this->config->item('usertype1')[$usertype])) {
				redirect('');
			}
			$usertype 		= $this->config->item('usertype1')[$usertype];
			$usertypename 	= $this->config->item('usertype2')[$usertype];
			$requesttype	= [$usertype];
		} else {
			$usertype 		= '';
			$usertypename 	= '';
			$requesttype	= ['1', '2'];
		}

		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['qualificationroute'] = $this->getQualificationRouteList();
		$pagedata['plumberrates'] 		= $this->getPlumberRates();
		$pagedata['company'] 			= $this->getCompanyList();
		$pagedata['adminfee'] 			= $this->getRates($this->config->item('assessmentfee'));
		$pagedata['cardfee'] 			= $this->getRates($this->config->item('cardfee'));
		// 01-12-2026: delivery fees from rates (same ids as buildRegistrationOtherFee / invoice)
		$pagedata['postagefee'] 		= $this->getRates($this->config->item('postage'));
		$pagedata['courierfee'] 		= $this->getRates($this->config->item('couriour'));
		$pagedata['collectfee'] 		= $this->getRates($this->config->item('collectedbypirb'));
		$pagedata['rates'] 				= $this->Rates_Model->getRatesByName();

		$pagedata['titlesign'] 			= $this->config->item('titlesign');
		$pagedata['gender'] 			= $this->config->item('gender');
		$pagedata['racial'] 			= $this->config->item('racial');
		$pagedata['yesno'] 				= $this->config->item('yesno');
		$pagedata['othernationality'] 	= $this->config->item('othernationality');
		$pagedata['nationality_options'] 		= $this->config->item('nationality');
		$pagedata['homelanguage'] 		= $this->config->item('homelanguage');
		$pagedata['disability'] 		= $this->config->item('disability');
		$pagedata['citizen'] 			= $this->config->item('citizen');
		$pagedata['deliverycard'] 		= $this->config->item('deliverycard');
		$pagedata['employmentdetail'] 	= $this->config->item('employmentdetail');
		$pagedata['designation1'] 		= $this->config->item('designation1');
		$pagedata['criminalact'] 		= $this->config->item('criminalact');
		$pagedata['registerprocedure'] 	= $this->config->item('registerprocedure');
		$pagedata['acknowledgement'] 	= $this->config->item('acknowledgement');
		$pagedata['codeofconduct'] 		= $this->config->item('codeofconduct');
		$pagedata['declaration'] 		= $this->config->item('declaration');
		$pagedata['qualificationtype'] 	= $this->config->item('qualificationtype');
		$pagedata['designationInfo'] 	= $this->config->item('designationInfo');

		// Retrieve any session application data if preserved
		$sessionReg = isset($_SESSION['registration_data']) ? $_SESSION['registration_data'] : [];
		$pagedata['userid']     = '';
		$pagedata['result']     = !empty($sessionReg) ? $sessionReg : [];
		$pagedata['reg_status'] = $this->input->get('status');
		$pagedata['inv_id']     = $this->input->get('inv_id');

		$pagedata['settings'] = $this->Systemsettings_Model->getList('row');

		$pagedata['usertype']		= $usertype;
		$pagedata['usertypename']	= $usertypename;
		$data['page']				= 'register';
		$data['exception']			= 1;
		$data['headertitle']		= 'Plumber Portal';
		$data['from']				= 'old' . $usertypename;
		$data['sidebar']			= $this->load->view('plumbers/template/sidebar2', $data, true);

		$data['plugins'] = ['sweetalert', 'validation', 'datepicker', 'inputmask', 'select2', 'csschart'];

		$data['content'] = $this->load->view('plumbers/authentication/registration/index_new', $pagedata, true);

		$this->layout($data);
	}

	public function ajaxregistration()
	{
		$post 				= $this->input->post();
		$post['user_id'] 	= $this->getUserID();
		$result = $this->Plumber_Model->action($post);

		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}

	public function validate_data()
	{
		header('Content-Type: application/json');
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$post = $this->input->post();

		// List of required fields
		$required_fields = [
			'title'             => 'Title',
			'name'              => 'First Name',
			'surname'           => 'Surname',
			'dob'               => 'Date of Birth',
			'gender'            => 'Gender',
			'racial'            => 'Racial category',
			'nationality'       => 'Nationality',
			'homelanguage'      => 'Home Language',
			'citizen'           => 'Citizenship',
			'registration_card' => 'Registration Card',
			// 'billing_contact'   => 'Billing Contact',
			'mobile_phone'      => 'Mobile Phone',
			'email'             => 'Email Address'
		];

		foreach ($required_fields as $field => $label) {
			if (!isset($post[$field]) || trim($post[$field]) === '') {
				echo json_encode([
					'status'  => '0',
					'field'   => $field,
					'message' => $label . ' is required.'
				]);
				return;
			}
		}

		// Nationality check (ignoring ZA ID Luhn/DOB match per instructions, but verifying presence)
		if (!isset($post['nationality']) || trim($post['nationality']) === '') {

			echo json_encode([
				'status'  => '0',
				'field'   => 'nationality',
				'message' => 'Please select your nationality.'
			]);

			return;
		}

		$idcard = isset($post['idcard']) ? trim($post['idcard']) : '';

		if ($idcard !== '' && $post['nationality'] == '0') {

			if (!ctype_digit($idcard) || strlen($idcard) != 13) {

				echo json_encode([
					'status'  => '0',
					'field'   => 'idcard',
					'message' => 'Please enter a valid South African ID Number.'
				]);

				return;
			}
		}

		// Delivery card if card requested
		if (isset($post['registration_card']) && $post['registration_card'] == '1') {
			if (!isset($post['delivery_card']) || trim($post['delivery_card']) === '') {
				echo json_encode([
					'status'  => '0',
					'field'   => 'delivery_card',
					'message' => 'Delivery card option is required when requesting a physical card.'
				]);
				return;
			}
		}

		// Physical address check
		$phys_addr = isset($post['address'][1]['address']) ? trim($post['address'][1]['address']) : '';
		if (empty($phys_addr)) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'address[1][address]',
				'message' => 'Physical Street Address is required.'
			]);
			return;
		}

		// Email validation
		$email = trim($post['email']);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'email',
				'message' => 'Please enter a valid email address.'
			]);
			return;
		}

		// Email uniqueness check (not used by other active or pending plumber)
		$existingEmail = $this->Users_Model->checkUniquePlumberEmail($email);

		if ($existingEmail) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'email',
				'message' => 'Email address is already in use by another active or pending plumber.'
			]);
			return;
		}

		// Mobile uniqueness check (not used by other active or pending plumber)
		// Uses Users_Model->checkUniquePlumberMobile() which normalises the number
		// and checks both users.mobile_phone and users_detail.mobile_phone
		$existingMobile = $this->Users_Model->checkUniquePlumberMobile($post['mobile_phone']);

		if ($existingMobile) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'mobile_phone',
				'message' => 'Mobile number is already registered with another active or pending plumber.'
			]);
			return;
		}

		// Store application data in session
		$existingData = isset($_SESSION['registration_data']) && is_array($_SESSION['registration_data'])
			? $_SESSION['registration_data']
			: [];

		$uploadFields = [
			'image1',
			'image2',
			'skill_attachment',
			'file1',
			'file2',
			'trade_certificate',
			'experience_proof'
		];

		foreach ($uploadFields as $field) {
			if (
				(!isset($post[$field]) || trim($post[$field]) === '') &&
				isset($existingData[$field]) &&
				$existingData[$field] !== ''
			) {
				$post[$field] = $existingData[$field];
			}
		}

		$_SESSION['registration_data'] = array_merge($existingData, $post);

		echo json_encode([
			'status'  => '1',
			'message' => 'Validation successful'
		]);
	}

	// 02-12-2026: System Settings OTP = 0 is test mode (OTP shown on screen, test codes accepted), same rule as ajax/index/ajaxotp
	private function isOtpTestMode()
	{
		$settings = $this->Systemsettings_Model->getList('row');
		return ($settings && $settings['otp'] == '0');
	}

	// 02-12-2026: both OTPs must be verified for the same email and mobile number that are submitted
	private function isOtpVerified($email, $mobile)
	{
		$mobile = str_replace([' ', '(', ')', '-'], ['', '', '', ''], trim($mobile));

		return !empty($_SESSION['email_verified']) && !empty($_SESSION['mobile_verified'])
			&& isset($_SESSION['email_verified_address'], $_SESSION['mobile_verified_number'])
			&& strtolower($_SESSION['email_verified_address']) === strtolower(trim($email))
			&& $_SESSION['mobile_verified_number'] === $mobile;
	}

	public function send_email_otp()
	{
		header('Content-Type: application/json');
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$email = trim($this->input->post('email'));
		if (empty($email) && isset($_SESSION['registration_data']['email'])) {
			$email = trim($_SESSION['registration_data']['email']);
		}

		if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			echo json_encode(['status' => '0', 'message' => 'Valid email address is required.']);
			return;
		}

		$otp = sprintf("%06d", mt_rand(100000, 999999));
		$_SESSION['email_otp'] = $otp;
		$_SESSION['email_otp_time'] = time();
		$_SESSION['email_otp_address'] = $email;

		$subject = 'PIRB Registration Application - Email Verification PIN';
		$message = "Dear Applicant,<br><br>"
			. "Your PIRB Plumber Registration verification PIN is: <strong>{$otp}</strong><br><br>"
			. "Please enter this PIN in the registration form to verify your email address.<br><br>"
			. "Thank you,<br>"
			. "Plumbing Industry Registration Board (PIRB)";

		$this->CC_Model->sentMail($email, $subject, $message);

		echo json_encode([
			'status'  => '1',
			'message' => 'OTP sent successfully to ' . $email,
			'otp'     => $this->isOtpTestMode() ? $otp : '',
			'email'   => $email
		]);
	}

	public function verify_email_otp()
	{
		header('Content-Type: application/json');
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$otp   = trim($this->input->post('otp'));
		$email = trim($this->input->post('email'));

		$sessionOtp  = isset($_SESSION['email_otp']) ? $_SESSION['email_otp'] : '';
		$sessionTime = isset($_SESSION['email_otp_time']) ? $_SESSION['email_otp_time'] : 0;

		if (empty($otp)) {
			echo json_encode(['status' => '0', 'message' => 'Please enter the email OTP PIN.']);
			return;
		}

		$sentAddress = isset($_SESSION['email_otp_address']) ? $_SESSION['email_otp_address'] : '';
		if ($email === '') $email = $sentAddress;

		// Valid for 15 minutes and only for the address it was sent to; test codes only in test mode
		if (($sessionOtp && $otp === $sessionOtp && strtolower($email) === strtolower($sentAddress) && (time() - $sessionTime <= 900))
			|| ($this->isOtpTestMode() && in_array($otp, ['123456', '1234'], true))) {
			$_SESSION['email_verified'] = true;
			$_SESSION['email_verified_address'] = $email;
			echo json_encode(['status' => '1', 'message' => 'Email verified successfully.']);
		} else {
			echo json_encode(['status' => '0', 'message' => 'Incorrect or expired Email OTP PIN.']);
		}
	}

	public function send_otp()
	{
		header('Content-Type: application/json');
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$mobile = $this->input->post('mobile_phone');
		if (empty($mobile) && isset($_SESSION['registration_data']['mobile_phone'])) {
			$mobile = $_SESSION['registration_data']['mobile_phone'];
		}

		$mobile = str_replace([' ', '(', ')', '-'], ['', '', '', ''], trim($mobile));

		if (empty($mobile)) {
			echo json_encode([
				'status'  => '0',
				'message' => 'Mobile number is required'
			]);
			return;
		}

		$otp = sprintf("%06d", mt_rand(100000, 999999));
		$_SESSION['mobile_otp'] = $otp;
		$_SESSION['mobile_otp_time'] = time();
		$_SESSION['mobile_otp_number'] = $mobile;

		// Store OTP against mobile number
		$query = $this->db->get_where('otp', ['mobile' => $mobile]);

		if ($query->num_rows() == 1) {
			$this->db->update(
				'otp',
				['otp' => $otp],
				['mobile' => $mobile]
			);
		} else {
			$this->db->insert('otp', [
				'otp'    => $otp,
				'mobile' => $mobile
			]);
		}

		$settingsdetail = $this->Systemsettings_Model->getList('row');

		if ($settingsdetail && $settingsdetail['otp'] == '0') {
			$this->sms([
				'no'        => $mobile,
				'otpcode'   => $otp,
				'msg'       => 'PIRB Registration: One Time Password is ' . $otp,
				'userid'    => 0,
				'email'     => '',
				'smsenable' => '0'
			]);
		} else {
			$this->sms([
				'no'        => $mobile,
				'otpcode'   => $otp,
				'msg'       => 'PIRB Registration: One Time Password is ' . $otp,
				'userid'    => 0,
				'email'     => '',
				'smsenable' => '1'
			]);
		}

		echo json_encode(['status' => '1', 'message' => 'OTP sent successfully', 'otp' => $this->isOtpTestMode() ? $otp : '', 'mobile' => $mobile]);
	}

	public function verify_otp()
	{
		header('Content-Type: application/json');
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$otp    = trim($this->input->post('otp'));
		$mobile = trim($this->input->post('mobile_phone'));
		if (empty($mobile) && isset($_SESSION['registration_data']['mobile_phone'])) {
			$mobile = $_SESSION['registration_data']['mobile_phone'];
		}
		$mobile = str_replace([' ', '(', ')', '-'], ['', '', '', ''], $mobile);

		$sessionOtp  = isset($_SESSION['mobile_otp']) ? $_SESSION['mobile_otp'] : '';
		$sessionTime = isset($_SESSION['mobile_otp_time']) ? $_SESSION['mobile_otp_time'] : 0;

		$result = $this->db
			->from('otp')
			->where([
				'otp'    => $otp,
				'mobile' => $mobile
			])
			->get()
			->row_array();

		$sentNumber = isset($_SESSION['mobile_otp_number']) ? $_SESSION['mobile_otp_number'] : '';

		// Valid for 15 minutes and only for the number it was sent to; test codes only in test mode
		if (($sessionOtp && $otp === $sessionOtp && $mobile === $sentNumber && (time() - $sessionTime <= 900))
			|| ($this->isOtpTestMode() && ($result || in_array($otp, ['123456', '1234'], true)))) {
			$_SESSION['mobile_verified'] = true;
			$_SESSION['mobile_verified_number'] = $mobile;
			echo json_encode([
				'status'  => '1',
				'message' => 'Mobile phone verified successfully'
			]);
		} else {
			echo json_encode([
				'status'  => '0',
				'message' => 'Incorrect or expired Mobile OTP PIN'
			]);
		}
	}


	public function process_payment()
	{
		header('Content-Type: application/json');
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$data = $this->input->post();

		// 02-12-2026: no submission or payment without both OTPs
		$otpEmail  = isset($data['email']) ? $data['email'] : (isset($_SESSION['registration_data']['email']) ? $_SESSION['registration_data']['email'] : '');
		$otpMobile = isset($data['mobile_phone']) ? $data['mobile_phone'] : (isset($_SESSION['registration_data']['mobile_phone']) ? $_SESSION['registration_data']['mobile_phone'] : '');
		if (!$this->isOtpVerified($otpEmail, $otpMobile)) {
			echo json_encode(['status' => '0', 'message' => 'Please verify your email address and mobile number first.']);
			return;
		}

		// Keep existing registration data, including uploaded file names
		$existingData = isset($_SESSION['registration_data']) && is_array($_SESSION['registration_data'])
			? $_SESSION['registration_data']
			: [];

		if (!empty($data)) {
			$_SESSION['registration_data'] = array_merge($existingData, $data);
		}

		$regData = isset($_SESSION['registration_data'])
			? $_SESSION['registration_data']
			: $data;

		/*
	 * Preserve existing uploaded files when retrying payment.
	 * If the retry request does not contain a file value, keep
	 * the previously uploaded filename from the session.
	 */
		$uploadFields = [
			'file1',
			'file2',
			'trade_certificate',
			'image1',
			'image2',
			'skill_attachment',
			'experience_proof'
		];

		foreach ($uploadFields as $field) {
			if (
				(!isset($data[$field]) || $data[$field] === '') &&
				isset($existingData[$field]) &&
				$existingData[$field] !== ''
			) {
				$regData[$field] = $existingData[$field];
			}
		}

		$amount = isset($regData['total_amount'])
			? floatval($regData['total_amount'])
			: 0.00;

		// If registration total is R0.00 (e.g. Learner Plumber free, no card), skip payment portal completely but generate invoice and mark payment received
		if ($amount <= 0) {
			// Buffer output to prevent PHP warnings from corrupting JSON response
			ob_start();
			try {
				$invoice_id = $this->finalizeRegistration($regData, true);
				ob_end_clean();
				echo json_encode([
					'status'       => '1',
					'skip_payment' => true,
					'redirect_url' => base_url('registration/plumber?status=success' . ($invoice_id ? '&inv_id=' . $invoice_id : ''))
				]);
			} catch (\Throwable $e) {
				ob_end_clean();
				log_message('error', 'Free registration error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
				echo json_encode([
					'status'  => '0',
					'message' => 'Unable to complete registration. Please try again.'
				]);
			}
			return;
		}

		// Generate a new payment token for this payment attempt
		$token = uniqid('reg_');

		$regData['token'] = $token;

		$_SESSION['registration_data'] = $regData;
		$_SESSION['reg_payment_token'] = $token;

		// Store temporary backup in payment_temp
		$this->db->insert('payment_temp', [
			'token'      => $token,
			'user_id'    => 0,
			'form_data'  => json_encode($regData),
			'created_at' => date('Y-m-d H:i:s')
		]);

		$name = isset($regData['name'])
			? $regData['name']
			: '';

		$surname = isset($regData['surname'])
			? $regData['surname']
			: '';

		$email = isset($regData['email'])
			? $regData['email']
			: '';

		echo json_encode([
			'status'       => '1',
			'skip_payment' => false,
			'token'        => $token,
			'amount'       => number_format($amount, 2, '.', ''),
			'name'         => $name,
			'surname'      => $surname,
			'email'        => $email
		]);
	}


	public function paymentsuccess()
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		// 1. First retrieve registration data from session
		$requestData = isset($_SESSION['registration_data']) ? $_SESSION['registration_data'] : [];

		// Fallback to payment_temp if session was lost during cross-domain redirect
		// Retrieve payment token from PayFast first, then session
		$token = $this->input->get('custom_str1');

		if (empty($token) && isset($_SESSION['reg_payment_token'])) {
			$token = $_SESSION['reg_payment_token'];
		}

		// If session data is unavailable, retrieve ONLY using this payment token
		if (empty($requestData) && !empty($token)) {

			$row = $this->db
				->where('token', $token)
				->where('user_id', 0)
				->get('payment_temp')
				->row_array();

			if ($row) {
				$requestData = json_decode($row['form_data'], true);
			}
		}

		if (empty($requestData)) {
			redirect('registration/plumber?status=failed');
			return;
		}

		$invoice_id = $this->finalizeRegistration($requestData, true, $token);

		redirect('registration/plumber?status=success&inv_id=' . $invoice_id);
	}

	private function finalizeRegistration($requestData, $is_paid = true, $token = '')
	{
		$email = isset($requestData['email']) ? trim($requestData['email']) : '';
		$datetime = date('Y-m-d H:i:s');

		$this->db->insert('users', [
			'email'         => $email,
			'mobile_phone'  => isset($requestData['mobile_phone']) ? $requestData['mobile_phone'] : '',
			'password_raw1' => '',
			'password'      => '',
			'type'          => '3',
			'status'        => '1', // Pending approval
			'formstatus'    => '1', // Submitted
			'mailstatus'    => '1',
			'created_at'    => $datetime,
			'updated_at'    => $datetime,
		]);
		$userid = $this->db->insert_id();

		// Commit application details to database via Plumber_Model
		$requestData['user_id'] = $userid;
		$requestData['formstatus'] = '1';
		// Application status 9 = Payment Received (Ticked in Pending Plumber queue)
		$requestData['application_status'] = ['9'];
		$requestData['lmsregistration'] = '2';
		$requestData['pirbonline_registration'] = '2';
		if (isset($requestData['experience_proof'])) $requestData['experience_proof'] = basename($requestData['experience_proof']);

		$this->Plumber_Model->action($requestData);

		// Move temporary uploaded files to user folder
		$user_dir = FCPATH . 'assets/uploads/plumber/' . $userid . '/';
		if (!is_dir($user_dir)) {
			@mkdir($user_dir, 0777, true);
		}
		$temp_dir = FCPATH . 'assets/uploads/plumber/temp/';
		foreach (['file1', 'file2', 'trade_certificate', 'image1', 'image2', 'skill_attachment', 'experience_proof'] as $k) {
			if (!empty($requestData[$k]) && file_exists($temp_dir . $requestData[$k])) {
				@rename($temp_dir . $requestData[$k], $user_dir . $requestData[$k]);
			}
		}

		$invoice_id = 0;
		$pdfFile = '';

		// Generate registration invoice ONLY if payment was required/received
		if ($is_paid) {
			$this->load->model('Renewal_Model');
			$designation = isset($requestData['designation']) ? $requestData['designation'] : '1';
			$otherfee = $this->buildRegistrationOtherFee($requestData);

			$invoiceResult = $this->Renewal_Model->updatedata(
				$userid,
				$designation,
				'5',
				'',
				'',
				$otherfee,
				'availableinvoice',
				'customfunction'
			);

			$invoice_id = isset($invoiceResult['invoice_id']) ? $invoiceResult['invoice_id'] : 0;

			// Mark invoice as paid
			$this->db->update(
				'invoice',
				[
					'status'       => '1',
					'payment_date' => date('Y-m-d'),
					'payment_at'   => date('Y-m-d H:i:s')
				],
				['user_id' => $userid, 'inv_type' => '5']
			);

			if ($invoice_id) {
				$rowData = $this->Coc_Model->getListPDF('row', ['id' => $invoice_id, 'status' => ['0', '1']]);
				if ($rowData) {
					$designationName = isset($this->config->item('designation2')[$rowData['designation']]) ? $this->config->item('designation2')[$rowData['designation']] : 'Plumber';
					$description = 'PIRB registration fee for ' . $designationName . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];

					$descLine = $this->db->select('description')->from('invoice_line_items')->where('inv_id', $invoice_id)->where('type', '1')->get()->row_array();
					if (!$descLine || empty($descLine['description'])) {
						$this->db->update('invoice_line_items', ['description' => $description], ['inv_id' => $invoice_id, 'type' => '1']);
					}

					$pdfExtras = array_merge($otherfee, [
						'description' => $description,
						'mode'        => isset($this->settings['cpd_mode']) ? $this->settings['cpd_mode'] : '',
						'adminfee'    => '0'
					]);

					$this->cocreport($invoice_id, 'PDF Invoice Plumber', $pdfExtras);
				}
				if (file_exists(FCPATH . 'assets/inv_pdf/' . $invoice_id . '.pdf')) {
					$pdfFile = FCPATH . 'assets/inv_pdf/' . $invoice_id . '.pdf';
				}
			}
		}

		// Generate application PDF
		$appPdfFile = $this->generateApplicationPdf($userid, $requestData);

		$plumberdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
		$notificationdata = $this->Communication_Model->getList('row', ['id' => '4', 'emailstatus' => '1']);

		if ($plumberdata) {
			$subject = ($notificationdata && !empty($notificationdata['subject']))
				? $notificationdata['subject']
				: ($is_paid ? 'PIRB Registration Application & Invoice' : 'PIRB Registration Application');

			if ($notificationdata && !empty($notificationdata['email_body'])) {
				$companyName = trim($plumberdata['companyname'] ?? '');

				$emailBody = str_replace(
					['{Plumbers Name and Surname}', '{Company}'],
					[
						trim(($plumberdata['name'] ?? '') . ' ' . ($plumberdata['surname'] ?? '')),
						$companyName
					],
					$notificationdata['email_body']
				);

				// Remove empty brackets if no company is assigned
				if ($companyName === '') {
					$emailBody = str_replace(['()', '( )'], '', $emailBody);
				}
			} else {
				$emailBody = "Dear " . ($plumberdata['name'] ?? '') . " " . ($plumberdata['surname'] ?? '') .
					",<br><br>Thank you for submitting your PIRB registration application. Please find attached your registration application document" .
					($is_paid ? " and invoice" : "") .
					" for your records.<br><br>Kind regards,<br>Plumbing Industry Registration Board (PIRB)";
			}

			$this->CC_Model->sentattachment_Mail(
				$plumberdata['email'],
				$subject,
				$emailBody,
				($pdfFile && file_exists($pdfFile)) ? $pdfFile : '',
				($appPdfFile && file_exists($appPdfFile)) ? $appPdfFile : '',
				'girigps333@gmail.com'
			);
		}

		// Admin Notification
		$adminnotification = $this->Communication_Model->getList('row', ['id' => '4', 'msgstatus' => '1']);
		if ($adminnotification) {
			$postdata['notification_id'] = '4';
			$postdata['plumber_id']      = $userid;
			$compNameAdmin = isset($requestData['company_name']) ? $requestData['company_name'] : '';
			if (empty($compNameAdmin) && !empty($plumberdata['companyname'])) {
				$compNameAdmin = $plumberdata['companyname'];
			}
			$body = [
				'{Plumbers Name and Surname}' => $requestData['name'] . ' ' . $requestData['surname'],
				'{Company}'                   => $compNameAdmin
			];
			$postdata['body'] = serialize($body);
			$this->Communication_Model->admin_notification_action($postdata);
		}

		$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '1', 'type' => '2']);

		// Clean up payment_temp
		if (!empty($token)) {
			$this->db->delete('payment_temp', ['token' => $token]);
		}

		// Clear session application data
		unset($_SESSION['registration_data']);
		unset($_SESSION['email_otp']);
		unset($_SESSION['mobile_otp']);
		unset($_SESSION['email_verified']);
		unset($_SESSION['mobile_verified']);
		unset($_SESSION['email_verified_address']);
		unset($_SESSION['mobile_verified_number']);
		unset($_SESSION['reg_payment_token']);

		return $invoice_id;
	}

	public function paymentcancel()
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}
		// Application data in $_SESSION['registration_data'] is preserved so user can re-submit
		redirect('registration/plumber?status=failed');
	}

	public function paymentnotify()
	{
		echo '<pre>';

		echo 'POST DATA:' . PHP_EOL;
		print_r($_POST);

		$payload = $_POST;

		echo PHP_EOL . 'PAYMENT STATUS: ';
		echo isset($payload['payment_status']) ? $payload['payment_status'] : 'NOT SET';

		$token = isset($payload['custom_str1']) ? $payload['custom_str1'] : '';

		echo PHP_EOL . PHP_EOL . 'TOKEN: ' . $token . PHP_EOL;

		$row = $this->db->get_where('payment_temp', ['token' => $token])->row_array();

		echo PHP_EOL . 'DB ROW:' . PHP_EOL;
		print_r($row);

		if ($row) {
			$requestData = json_decode($row['form_data'], true);

			echo PHP_EOL . 'FORM DATA:' . PHP_EOL;
			print_r($requestData);
		} else {
			echo PHP_EOL . 'NO ROW FOUND IN payment_temp';
		}

		exit;
	}


	public function generateApplicationPdf($userid, $requestData = [])
	{
		$plumberdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
		$dataMerged = array_merge(is_array($plumberdata) ? $plumberdata : [], is_array($requestData) ? $requestData : []);

		$pdfData   = [];
		$pdfTicked = [];

		// 1. Title
		$titleVal = isset($dataMerged['title']) ? trim((string)$dataMerged['title']) : '';
		$titlesignConfig = (array)$this->config->item('titlesign');
		$titleText = isset($titlesignConfig[$titleVal]) ? $titlesignConfig[$titleVal] : $titleVal;
		$titleLower = strtolower($titleText);
		if ($titleVal === '1' || $titleLower === 'mr') {
			$pdfTicked[] = 'title_mr';
		} elseif ($titleVal === '2' || $titleLower === 'mrs') {
			$pdfTicked[] = 'title_mrs';
		} elseif ($titleVal === '3' || $titleLower === 'miss' || $titleLower === 'ms') {
			$pdfTicked[] = 'title_ms';
		} elseif ($titleLower === 'dr') {
			$pdfTicked[] = 'title_dr';
		} elseif (!empty($titleText)) {
			$pdfTicked[] = 'title_other';
			$pdfData['title_other'] = $titleText;
		}

		// 2. Personal Details
		$pdfData['first_name'] = isset($dataMerged['name']) ? $dataMerged['name'] : '';
		$pdfData['surname']    = isset($dataMerged['surname']) ? $dataMerged['surname'] : '';
		$idNum = !empty($dataMerged['idcard']) ? $dataMerged['idcard'] : (!empty($dataMerged['identity_no']) ? $dataMerged['identity_no'] : '');
		$pdfData['id_number']  = $idNum;
		$dob = !empty($dataMerged['dob']) ? $dataMerged['dob'] : '';
		$pdfData['dob']        = !empty($dob) ? date('d/m/Y', strtotime($dob)) : '';

		// 3. Nationality
		$natVal  = isset($dataMerged['nationality']) ? (string)$dataMerged['nationality'] : '';
		$natList = (array)$this->config->item('nationality');
		$natText = isset($natList[$natVal]) ? $natList[$natVal] : $natVal;
		$pdfData['nationality'] = $natText;

		// 4. Home Language
		$langVal  = isset($dataMerged['homelanguage']) ? (string)$dataMerged['homelanguage'] : '';
		$langList = (array)$this->config->item('homelanguage');
		$langText = isset($langList[$langVal]) ? $langList[$langVal] : $langVal;
		switch ($langVal) {
			case '1':
				$pdfTicked[] = 'lang_afrikaans';
				break;
			case '2':
				$pdfTicked[] = 'lang_english';
				break;
			case '3':
				$pdfTicked[] = 'lang_isindebele';
				break;
			case '6':
				$pdfTicked[] = 'lang_sesotho';
				break;
			case '7':
				$pdfTicked[] = 'lang_setswana';
				break;
			case '8':
				$pdfTicked[] = 'lang_siswati';
				break;
			case '9':
				$pdfTicked[] = 'lang_tshivenda';
				break;
			case '11':
				$pdfTicked[] = 'lang_isixhosa';
				break;
			case '13':
				$pdfTicked[] = 'lang_isizulu';
				break;
			default:
				if (!empty($langText) && $langText !== 'Select Your Home Language') {
					$pdfTicked[] = 'lang_other';
					$pdfData['lang_other'] = $langText;
				}
				break;
		}

		// 5. Gender
		$genderVal  = isset($dataMerged['gender']) ? (string)$dataMerged['gender'] : '';
		$genderList = (array)$this->config->item('gender');
		$genderText = isset($genderList[$genderVal]) ? $genderList[$genderVal] : $genderVal;
		if ($genderVal === '1' || strtolower($genderText) === 'male') {
			$pdfTicked[] = 'gender_male';
		} elseif ($genderVal === '2' || strtolower($genderText) === 'female') {
			$pdfTicked[] = 'gender_female';
		} elseif (!empty($genderText)) {
			$pdfTicked[] = 'gender_other';
			$pdfData['gender_other'] = $genderText;
		}

		// 6. Racial Status
		$racialVal  = isset($dataMerged['racial']) ? (string)$dataMerged['racial'] : '';
		$racialList = (array)$this->config->item('racial');
		$racialText = isset($racialList[$racialVal]) ? $racialList[$racialVal] : $racialVal;
		switch ($racialVal) {
			case '1':
				$pdfTicked[] = 'race_black';
				break;
			case '2':
				$pdfTicked[] = 'race_coloured';
				break;
			case '3':
				$pdfTicked[] = 'race_indian';
				break;
			case '4':
				$pdfTicked[] = 'race_white';
				break;
			default:
				if (!empty($racialText) && $racialText !== 'Select Racial Status') {
					$pdfTicked[] = 'race_other';
					$pdfData['race_other'] = $racialText;
				}
				break;
		}

		// 7. South African Status & Citizen / Residential Status
		$citizenVal  = isset($dataMerged['citizen']) ? (string)$dataMerged['citizen'] : '';
		$citizenList = (array)$this->config->item('citizen');
		$citizenText = isset($citizenList[$citizenVal]) ? $citizenList[$citizenVal] : $citizenVal;

		if ($natVal === '0' || $natVal === '15' || strtolower($natText) === 'south african' || $citizenVal === '4') {
			$pdfTicked[] = 'sa_citizen';
		} elseif ($citizenVal === '3') {
			$pdfTicked[] = 'sa_pr';
		} else {
			$pdfTicked[] = 'sa_other';
			$pdfData['sa_other'] = !empty($natText) ? $natText : 'Other';
		}

		if ($citizenVal === '4' || strtolower($citizenText) === 'south african') {
			$pdfTicked[] = 'res_citizen';
		} elseif ($citizenVal === '3' || strtolower($citizenText) === 'permanent') {
			$pdfTicked[] = 'res_pr';
		} else {
			$pdfTicked[] = 'res_other';
			$pdfData['res_other'] = !empty($citizenText) ? $citizenText : 'Other';
		}

		// 8. Disability
		$disabilityVal  = isset($dataMerged['disability']) ? (string)$dataMerged['disability'] : '';
		$disabilityList = (array)$this->config->item('disability');
		$disabilityText = isset($disabilityList[$disabilityVal]) ? $disabilityList[$disabilityVal] : $disabilityVal;
		if ($disabilityVal === '' || $disabilityVal === '9' || strtolower(trim($disabilityText)) === 'none') {
			$pdfTicked[] = 'disability_no';
			$pdfData['disability_text'] = '';
		} else {
			$pdfTicked[] = 'disability_yes';
			$pdfData['disability_text'] = $disabilityText;
		}

		// 9. Contact Details
		$pdfData['mobile'] = !empty($dataMerged['mobile_phone']) ? $dataMerged['mobile_phone'] : (!empty($dataMerged['user_mobile']) ? $dataMerged['user_mobile'] : '');
		$pdfData['email']  = !empty($dataMerged['email']) ? $dataMerged['email'] : '';

		// 10. Address lookup
		$addresses = $this->db->get_where('users_address', ['user_id' => $userid])->result_array();
		$physAddr  = [];
		$postAddr  = [];
		foreach ($addresses as $addr) {
			if ($addr['type'] == '1') {
				$physAddr = $addr;
			} elseif ($addr['type'] == '2') {
				$postAddr = $addr;
			}
		}
		if (empty($physAddr) && isset($requestData['address'][1])) {
			$physAddr = $requestData['address'][1];
		}
		if (empty($postAddr) && isset($requestData['address'][2])) {
			$postAddr = $requestData['address'][2];
		}

		$resolveAreaName = function ($table, $id) {
			if (empty($id) || !is_numeric($id)) return (string)$id;
			$row = $this->db->select('name')->from($table)->where('id', $id)->get()->row_array();
			return $row ? $row['name'] : (string)$id;
		};

		$physHouse  = isset($physAddr['house']) ? trim($physAddr['house']) : '';
		$physStreet = isset($physAddr['address']) ? trim($physAddr['address']) : '';
		$pdfData['phys_street']   = ($physHouse !== '' ? $physHouse . ' ' : '') . $physStreet;
		$pdfData['phys_province'] = isset($physAddr['province']) ? $resolveAreaName('province', $physAddr['province']) : '';
		$pdfData['phys_city']     = isset($physAddr['city']) ? $resolveAreaName('city', $physAddr['city']) : '';
		$pdfData['phys_suburb']   = isset($physAddr['suburb']) ? $resolveAreaName('suburb', $physAddr['suburb']) : '';
		$pdfData['phys_code']     = isset($physAddr['postal_code']) ? $physAddr['postal_code'] : '';

		$isPostalSame = (
			(isset($dataMerged['is_postal_same_as_physical']) && $dataMerged['is_postal_same_as_physical'] == '1') ||
			(isset($dataMerged['is_postal_same_as_physical_hidden']) && $dataMerged['is_postal_same_as_physical_hidden'] == '1')
		);

		if ($isPostalSame) {
			$pdfTicked[] = 'post_same_as_phys';
			$pdfData['post_street']   = $pdfData['phys_street'];
			$pdfData['post_province'] = $pdfData['phys_province'];
			$pdfData['post_city']     = $pdfData['phys_city'];
			$pdfData['post_suburb']   = $pdfData['phys_suburb'];
			$pdfData['post_code']     = $pdfData['phys_code'];
		} else {
			$postHouse  = isset($postAddr['house']) ? trim($postAddr['house']) : '';
			$postStreet = isset($postAddr['address']) ? trim($postAddr['address']) : '';
			$pdfData['post_street']   = ($postHouse !== '' ? $postHouse . ' ' : '') . $postStreet;
			$pdfData['post_province'] = isset($postAddr['province']) ? $resolveAreaName('province', $postAddr['province']) : '';
			$pdfData['post_city']     = isset($postAddr['city']) ? $resolveAreaName('city', $postAddr['city']) : '';
			$pdfData['post_suburb']   = isset($postAddr['suburb']) ? $resolveAreaName('suburb', $postAddr['suburb']) : '';
			$pdfData['post_code']     = isset($postAddr['postal_code']) ? $postAddr['postal_code'] : '';
		}

		// 11. What are you applying for
		$desig = isset($dataMerged['designation']) ? (string)$dataMerged['designation'] : '1';
		if ($desig === '4') {
			$pdfTicked[] = 'apply_licensed';
		} elseif ($desig === '3') {
			$pdfTicked[] = 'apply_operator';
		} elseif ($desig === '2') {
			$pdfTicked[] = 'apply_assistant';
		} else {
			$pdfTicked[] = 'apply_learner';
		}

		// 12. Registration Card
		$cardVal = isset($dataMerged['registration_card']) ? (string)$dataMerged['registration_card'] : '';
		if ($cardVal === '1') {
			$pdfTicked[] = 'card_yes';
			$delCard = isset($dataMerged['delivery_card']) ? (string)$dataMerged['delivery_card'] : '';
			if ($delCard === '1') {
				$pdfTicked[] = 'card_mail';
			} elseif ($delCard === '2') {
				$pdfTicked[] = 'card_courier';
			} elseif ($delCard === '3') {
				$pdfTicked[] = 'card_collect';
			}
		} else {
			$pdfTicked[] = 'card_no';
		}

		// 13. Billing & Payment
		$isEmployed = (isset($dataMerged['employment_details'])
			? ((string)$dataMerged['employment_details'] === '1')
			: !empty($dataMerged['company_details']));
		$billingType = ($isEmployed && isset($dataMerged['billing_type'])) ? (string)$dataMerged['billing_type'] : '1';

		$companyName = '';
		if ($isEmployed) {
			$companyDetailsId = !empty($dataMerged['company_details'])
				? $dataMerged['company_details']
				: (!empty($requestData['company_details']) ? $requestData['company_details'] : '');

			if (!empty($companyDetailsId)) {
				if (is_numeric($companyDetailsId)) {
					$companyList = (array)$this->getCompanyList();
					if (isset($companyList[$companyDetailsId]) && !empty($companyList[$companyDetailsId])) {
						$companyName = trim($companyList[$companyDetailsId]);
					} else {
						$compRow = $this->db->select('company, company_name')->from('users_detail')->where('user_id', $companyDetailsId)->get()->row_array();
						if ($compRow) {
							$companyName = !empty($compRow['company']) ? trim($compRow['company']) : (!empty($compRow['company_name']) ? trim($compRow['company_name']) : '');
						}
					}
				} else {
					$companyName = trim($companyDetailsId);
				}
			}

			// Fallback to plumberdata companyname (joined from users_plumber -> users_detail c)
			if (empty($companyName) && !empty($plumberdata['companyname'])) {
				$companyName = trim($plumberdata['companyname']);
			}

			// Fallback to company_name from form / request
			if (empty($companyName) && !empty($dataMerged['company_name'])) {
				$companyName = trim($dataMerged['company_name']);
			}

			// Fallback to billing_name if billing_type was Company
			if (empty($companyName) && $billingType === '2' && !empty($dataMerged['billing_name'])) {
				$companyName = trim($dataMerged['billing_name']);
			}
		}

		$pdfData['company_name'] = $companyName;
		$pdfData['company_details'] = $companyName;

		if ($billingType === '2') {
			$pdfTicked[] = 'bill_company';
			$pdfData['company_reg'] = !empty($dataMerged['reg_no']) ? $dataMerged['reg_no'] : (!empty($plumberdata['companyregno']) ? $plumberdata['companyregno'] : '');
			$pdfData['company_vat'] = !empty($dataMerged['vat_no']) ? $dataMerged['vat_no'] : (!empty($plumberdata['companyvatno']) ? $plumberdata['companyvatno'] : '');
		} else {
			$pdfTicked[] = 'bill_applicant';
			$pdfData['company_reg'] = '';
			$pdfData['company_vat'] = '';
		}

		// 14. Supporting Documents
		if (!empty($dataMerged['file1']) || !empty($dataMerged['image1'])) {
			$pdfTicked[] = 'doc_id';
		}
		if (!empty($dataMerged['file2']) || !empty($dataMerged['image2'])) {
			$pdfTicked[] = 'doc_photo';
		}
		if (!empty($dataMerged['trade_certificate']) || !empty($dataMerged['skill_attachment'])) {
			$pdfTicked[] = 'doc_trade';
		}
		if (!empty($dataMerged['experience_proof'])) {
			$pdfTicked[] = 'doc_experience';
		}

		// 15. Declaration and Signature
		$pdfData['sign_name']      = trim($pdfData['first_name'] . ' ' . $pdfData['surname']);
		$pdfData['sign_id']        = $pdfData['id_number'];
		$pdfData['sign_signature'] = 'Electronically signed on ' . date('d/m/Y') . ' at ' . date('H:i');
		$pdfData['sign_date']      = date('d/m/Y');

		// 16. Render PDF
		$viewData = [
			'data'   => $pdfData,
			'ticked' => $pdfTicked,
		];
		$html = $this->load->view('pdf/application', $viewData, true);

		require_once 'application/libraries/dompdf/autoload.inc.php';
		$dompdf = new \Dompdf\Dompdf();
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		$pdfOutput = $dompdf->output();

		$userDir = FCPATH . 'assets/uploads/plumber/' . $userid . '/';
		if (!is_dir($userDir)) {
			@mkdir($userDir, 0777, true);
		}
		$appPdfPath = $userDir . 'application.pdf';
		file_put_contents($appPdfPath, $pdfOutput);

		return $appPdfPath;
	}

	private function buildRegistrationOtherFee($requestData)
	{
		// Start with no admin fee (registration form does not charge admin fee)
		$otherfee = ['adminfee' => '0'];

		// If the plumber requested a physical registration card
		if (isset($requestData['registration_card']) && $requestData['registration_card'] == '1') {

			$otherfee['cardfee'] = $this->getRates($this->config->item('cardfee'));

			// delivery_card:
			// 1 = Registered Post
			// 2 = Courier
			// 3 = Collect from PIRB

			if (isset($requestData['delivery_card']) && $requestData['delivery_card'] == '1') {

				$otherfee['deliveryfee']  = $this->getRates($this->config->item('postage'));
				$otherfee['deliverycard'] = '1';
			} elseif (isset($requestData['delivery_card']) && $requestData['delivery_card'] == '2') {

				$otherfee['deliveryfee']  = $this->getRates($this->config->item('couriour'));
				$otherfee['deliverycard'] = '2';
			} elseif (isset($requestData['delivery_card']) && $requestData['delivery_card'] == '3') {

				$otherfee['deliveryfee']  = $this->getRates($this->config->item('collectedbypirb'));
				$otherfee['deliverycard'] = '3';
			}
		}

		return $otherfee;
	}

	public function mobilevalidation()
	{
		$mobile = trim($this->input->post('mobile_phone'));

		$exists = $this->Users_Model->checkUniquePlumberMobile($mobile);

		echo $exists ? 'false' : 'true';
	}
}
