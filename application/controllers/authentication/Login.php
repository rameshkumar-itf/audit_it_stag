<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();

		if (isset($_SERVER['HTTP_ORIGIN'])) {
			$http_origin = $_SERVER['HTTP_ORIGIN'];
		} else if (isset($_SERVER['HTTP_REFERER'])) {
			$http_origin = $_SERVER['HTTP_REFERER'];
		} else {
			$http_origin = $_SERVER['SERVER_NAME'];
		}

		$website = $this->config->item('cors_website');


		if (in_array($http_origin, $website))	//($http_origin==$tt)//	
		{
			header("Access-Control-Allow-Origin: $http_origin");
		}

		$this->load->model('Users_Model');
		$this->load->model('CC_Model');
	}

	/* PWA 26-11-2026: open the login page on the same host as base_url, e.g. https://staging.audit-it.co.za/...
	   -> https://www.staging.audit-it.co.za/..., so the installed app and the rest of the site use one address.
	   GET requests only, and only when the two hosts differ just by "www." (localhost / IP are never redirected). */
	private function pwa_use_base_host()
	{
		if (strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') !== 'GET') return;
		$base_host = strtolower((string) parse_url(base_url(), PHP_URL_HOST));
		$host      = strtolower(preg_replace('/:\d+$/', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : ''));
		if ($base_host === '' || $host === '' || 'www.' . $host !== $base_host) return;
		$scheme = (string) parse_url(base_url(), PHP_URL_SCHEME);
		redirect(($scheme !== '' ? $scheme : 'https') . '://' . $base_host . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/'), 'location', 302);
	}

	public function index($usertype = '')
	{
		// print_r($usertype);exit();

		$this->pwa_use_base_host(); /* PWA 26-11-2026: staging.audit-it.co.za -> www.staging.audit-it.co.za */

		/* PWA 26-11-2026: when the installed app opens (manifest start_url = login/plumber?source=pwa)
		   and the plumber still has a valid session, skip the login form and go to their dashboard. */
		if ($usertype == 'plumber' && !$this->input->post() && $this->input->get('source') == 'pwa') {
			$this->middleware('1'); // redirects only if a user is logged in; otherwise continues to the login form
		}
		/* /PWA */

		if ($usertype != '') {
			if (!isset($this->config->item('usertype1')[$usertype])) {
				redirect('');
			}
			$usertype 		= $this->config->item('usertype1')[$usertype];
			// print_r($usertype);exit();
			$usertypename 	= $this->config->item('usertype2')[$usertype];
			$requesttype	= [$usertype];
		} else {
			$usertype 		= '';
			$usertypename 	= '';
			$requesttype	= ['1', '2'];
		}

		if ($this->input->post()) {
			$requestData 	= $this->input->post();

			// print_r($requestData);die;
			if ($requestData['submit'] == 'login') {
				$token = $this->input->post('cf-turnstile-response');
				$secret = $this->config->item('turnstile_secretkey');
				$verifyUrl = $this->config->item('turnstile_verify_url');


				//echo $token;

				$response = file_get_contents($verifyUrl, false, stream_context_create([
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

				$result = json_decode($response);

				// echo '<pre>';print_r($result);

				// exit;
				$requestData['type'] = $requesttype;


				$data = $this->Users_Model->login($requestData);


				if (empty($data['result'])) {

					$email = trim($requestData['email']);

					// Check whether the email exists
					$emailExists = $this->db
						->where_in('type', $requesttype)
						->get_where('users', ['email' => $email])
						->num_rows();

					if ($emailExists > 0) {

						// Save email so it survives the redirect
						$this->session->set_userdata('login_password_email', $email);

						set_flash_message('error', 'Incorrect Password.');

						$this->session->set_userdata('login_password_error', true);
					} else {

						set_flash_message('error', 'Incorrect Email / Password.');
					}
				}
				if (!empty($data['result'])) {
					$data = $this->Users_Model->getUserDetails('row', ['id' => $data['result']]);
					$status			= $data['status'];
					$approvalstatus	= $data['approvalstatus'];
					$mailstatus		= $data['mailstatus'];
					$id				= $data['id'];

					$loginlog		= ['user_id' => $id, 'email' => $data['email'], 'user_type' => $data['type'], 'source' => 'web']; /* 27-11-2026 Login log */

					$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress', 'documentsletters', 'limitation']);

					$is_limits = false;
					if ($result['limits'] != '') {
						if (in_array('2', array_map('trim', explode(',', $result['limits'])))) {
							$is_limits = true;
							set_flash_message('error', "You're restricted for login due to the disciplinary action.");
						}
					}

					if (!$is_limits) {

						if ((isset($data['pirbonline_regno']) && $data['pirbonline_regno'] == NULL) || (isset($data['pirbonline_regno']) && $data['pirbonline_regno'] == 0) || (empty($data['pirbonline_regno']))) {
							if ($data['type'] == '3') {
								$curlData['firstname'] 	= $result['name'];
								$curlData['surname'] 	= $result['surname'];
								$curlData['email'] 		= $data['email'];
								//$curlData['password'] 	= $data['password_raw'];
								$curlData['username'] 	= $result['name'] . $result['surname'];
								$curlData['nickname'] 	= $result['name'];
								$curlData['userid'] 	= $id;
								$this->pirbonline_curl($curlData); //register

							}
						}


						if ($status != '2' && $approvalstatus != '2') {
							if ($mailstatus == '1') {
								$this->session->set_userdata('userid', $id);

								if ($data['type'] == '3') {
									$this->Users_Model->storeLoginDetail($data['id']);
								}

								$this->session->set_userdata('loginlogid', $this->Users_Model->actionLoginLog($loginlog)); /* 27-11-2026 Login log */


								$this->middleware('1');
							} elseif ($mailstatus == '0') {
								set_flash_message('error', 'Please activate your account by verifying the link sent to your E-mail id.');
							} else {
								set_flash_message('error', 'Incorrect Email / Password.');
							}
						} else if ($approvalstatus == '2') { // rejected plumber
							set_flash_message('error', 'Application has been rejected, please contact the PIRB for further information.');
						} else {
							set_flash_message('error', 'Your account is disabled. Please contact admin.');
						}
					}
				}
			} elseif ($requestData['submit'] == 'register') {
				$this->CC_Model->sentMail('rani@itflexians.com', "Registration issue--", 'hello', '', '	rani@itflexians.com');
				$requestData['id'] 		= '';
				$requestData['status'] 	= '0';

				$token = $this->input->post('cf-turnstile-response');
				$secret = $this->config->item('turnstile_secretkey');

				echo $token;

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

				$result = json_decode($response);

				//echo '<pre>';print_r($result);

				//exit;
				if (!empty($result->success)) {
					$data 					= $this->Users_Model->actionUsers($requestData);

					$lastQuery = $this->db->last_query();
					if ($data) {
						$id 		= 	$data;
						$subject 	= 	'Email Verification';
						$message 	= 	'<div>Thank you for creating an account/profile on the PIRB\'s Audit-IT System.</div>
										<br>
										<div>Please click on the link below to verify your email address:</div>
										<br>
										<div><a href="' . base_url() . 'login/verification/' . $id . '/' . $usertypename . '">Click Here</a></div>
										<br>
										<div>Once verified, you will automatically be redirected to the Login Page, and may then log into your new account/profile to complete the required Application to Register forms.</div>
										<br>
										<div>Best Regards</div>
										<br>
										<div>The PIRB Team</div>
										<div>Tel: 0861 747 275</div>
										<div>Email: info@pirb.co.za</div>
										<br>
										<div>Please do not reply to this email, as it will not be responded to.</div>
										';

						$this->CC_Model->sentMail($requestData['email'], $subject, $message);

						set_flash_message('success', 'Successfully Registered. Kindly check your inbox for account activation details.');
					} else {
						$this->CC_Model->sentMail('azhaguthilip@itflexians.com', "Registration issue", $lastQuery, '', '	suresh@itflexsolutions.com');

						set_flash_message('error', 'Try Later.');
					}
				} else {
					set_flash_message('error', 'Verification failed, Try Later.');
				}
			}

			if ($this->session->userdata('login_password_error')) {

				$this->session->unset_userdata('login_password_error');

				redirect('login/' . $usertypename . '?stage=password');
			}

			redirect('login/' . $usertypename);
		}

		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['usertype']		= $usertype;
		$pagedata['usertypename']	= $usertypename;
		$data['plugins']			= ['validation'];
		$data['page']				= 'login';
		$data['from']				= 'old' . $usertypename;
		$data['headertitle']		= 'Plumber Portal';
		$data['sidebar']			= $this->load->view('plumbers/template/sidebar2', $data, true);

		if ($usertype == '3') {

			$data['content'] = $this->load->view('plumbers/authentication/login/index', $pagedata, true);
			$this->layout($data);
		} elseif ($usertype == '5' && $data['page'] != 'login') {

			// Auditor
			$data['headertitle']		= 'Auditor Portal';
			$data['content'] = $this->load->view('authentication/login/index', $pagedata, true);
			$this->layoutV2($data);
		} else {
			$data['content'] = $this->load->view('authentication/login/index', $pagedata, true);
			$this->layout1($data);
		}
	}

	public function verification($id, $usertype = '')
	{
		if ($usertype != '') {
			if (!isset($this->config->item('usertype1')[$usertype])) {
				redirect('');
			}

			$usertype 		= $this->config->item('usertype1')[$usertype];
			$usertypename 	= $this->config->item('usertype2')[$usertype];
		} else {
			$usertype 		= '';
			$usertypename 	= '';
		}

		$data 		= $this->Users_Model->verification($id);

		if ($data) {
			$this->session->unset_userdata('userid');
			set_flash_message('success', 'Successfully Verified.');
		} else {
			set_flash_message('error', 'Try Later.');
		}

		redirect('login/' . $usertypename);
	}

	public function emailvalidation()
	{
		$requestData 		= $this->input->post();
		//echo "emailvalidation-".print_r($requestData);die;
		$requestData['id'] 	= isset($requestData['id']) ? $requestData['id'] : '';
		$data 				= $this->Users_Model->emailvalidation($requestData);
		//print_r($this->db->last_query());die;
		echo $data;
	}

	public function new_emailvalidation()
	{
		$requestData = $this->input->post();

		$requestData['id'] = isset($requestData['id']) ? $requestData['id'] : '';

		$data = $this->Users_Model->new_emailvalidation($requestData);

		echo $data;
	}

	public function nonsubmitted($usertype, $id)
	{
		$date 	= date('Y-m-d H:i:s');
		$data 	= $this->db->select('id,reminder_at')->from('users')->where('access_token', $id)->where('reminder_at >', $date)->get()->row_array();
		// $this->db->last_query();exit();
		if ($data) {
			$this->session->set_userdata('userid', $data['id']);
			$this->session->set_userdata('loginlogid', $this->Users_Model->actionLoginLog(['user_id' => $data['id'], 'user_type' => (isset($this->config->item('usertype1')[$usertype]) ? $this->config->item('usertype1')[$usertype] : ''), 'source' => 'web'])); /* 27-11-2026 Login log */
			redirect($usertype . '/registration/index');
		} else {
			if ($usertype == 'plumber') {
				redirect('plumbers');
			} else {
				redirect($usertype);
			}
		}
	}


	public function check_email()
	{
		$email = trim($this->input->post('email'));

		if ($email == '') {
			echo json_encode([
				'status' => false,
				'message' => 'Email field is required.'
			]);
			return;
		}

		$data = $this->Users_Model->checkApprovedPlumberEmail($email);

		if (!empty($data)) {

			echo json_encode([
				'status' => true,
				'email' => $data['email']
			]);
		} else {

			echo json_encode([
				'status' => false,
				'message' => 'Account not found.'
			]);
		}
	}

	public function recover_account()
	{
		$regno = trim($this->input->post('regno'));

		if ($regno == '') {
			echo json_encode([
				'status' => false,
				'message' => 'Registration Number is required.'
			]);
			return;
		}

		$data = $this->Users_Model->recoverAccountByRegNo($regno);

		if (!empty($data)) {

			$email = $data['email'];

			// Mask email before sending it to the browser
			$maskedEmail = $this->maskEmail($email);

			echo json_encode([
				'status' => true,
				'email' => $maskedEmail
			]);
		} else {

			echo json_encode([
				'status' => false,
				'message' => 'Account not found.'
			]);
		}
	}

	private function maskEmail($email)
	{
		$emailParts = explode('@', $email);

		if (count($emailParts) != 2) {
			return $email;
		}

		$username = $emailParts[0];
		$domain   = $emailParts[1];

		$usernameLength = strlen($username);

		if ($usernameLength <= 3) {
			// too short to safely show first 3 + last 2, just mask most of it
			$maskedUsername = substr($username, 0, 1) . str_repeat('*', 8);
		} elseif ($usernameLength <= 5) {
			// not enough room for 3 + 2 without overlap, show first char + last char
			$maskedUsername = substr($username, 0, 1) . str_repeat('*', 8) . substr($username, -1);
		} else {
			$maskedUsername = substr($username, 0, 3) . str_repeat('*', 8) . substr($username, -2);
		}

		return $maskedUsername . '@' . $domain;
	}

	public function send_reset_link()
	{
		$email = trim($this->input->post('email'));

		if ($email == '') {
			echo json_encode([
				'status' => false,
				'message' => 'Email field is required.'
			]);
			return;
		}

		$response = $this->Users_Model->sendPlumberResetPasswordLink($email);
		echo json_encode($response);
	}
}
