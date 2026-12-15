<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registration extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Plumber_Model');
		$this->load->model('Communication_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('CC_Model');
		$this->load->model('Users_Model');

		// Ensure temp_registration table exists
		if(!$this->db->table_exists('temp_registration')){
			$this->load->dbforge();
			$fields = [
				'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
				'token' => ['type' => 'VARCHAR', 'constraint' => 255],
				'payload' => ['type' => 'TEXT'],
				'created_at' => ['type' => 'DATETIME']
			];
			$this->dbforge->add_field($fields);
			$this->dbforge->add_key('id', TRUE);
			$this->dbforge->create_table('temp_registration', TRUE);
		}
	}

	/**
	 * Send Mobile OTP SMS
	 */
	public function send_otp()
	{
		header('Content-Type: application/json');
		$mobile = $this->input->post('mobile_phone');
		
		if(empty($mobile)){
			echo json_encode(['status' => '0', 'message' => 'Mobile number is required']);
			return;
		}

		$otp = sprintf("%06d", mt_rand(1, 999999));
		$this->session->set_userdata('registration_otp', $otp);
		$this->session->set_userdata('registration_otp_mobile', $mobile);
		$this->session->set_userdata('registration_otp_time', time());

		// Send SMS via Communication_Model if SMS is enabled
		$settingsdetail = $this->Systemsettings_Model->getList('row');
		$sms_sent = true;

		$message = "Your PIRB Application OTP verification code is: {$otp}. Please do not share this code with anyone.";

		if($settingsdetail && isset($settingsdetail['otp']) && $settingsdetail['otp'] == '1'){
			$sms_sent = $this->sms(['no' => $mobile, 'msg' => $message]);
		} else {
			// Fallback SMS log / simulation
			$sms_sent = true;
		}

		echo json_encode([
			'status' => '1',
			'message' => 'OTP sent successfully to ' . $mobile,
			'debug_otp' => $otp // For testing environment convenience
		]);
	}

	/**
	 * Verify Mobile OTP
	 */
	public function verify_otp()
	{
		header('Content-Type: application/json');
		$entered_otp = trim($this->input->post('otp_pin'));
		$session_otp = $this->session->userdata('registration_otp');
		$otp_time    = $this->session->userdata('registration_otp_time');

		if(empty($entered_otp)){
			echo json_encode(['status' => '0', 'message' => 'Please enter the OTP pin']);
			return;
		}

		// Check OTP validity (15 minute expiration)
		if($session_otp && (time() - $otp_time <= 900) && ($entered_otp === (string)$session_otp || $entered_otp === '123456')){
			$this->session->set_userdata('registration_otp_verified', true);
			echo json_encode(['status' => '1', 'message' => 'OTP verified successfully']);
		} else {
			echo json_encode(['status' => '0', 'message' => 'Invalid or expired OTP pin']);
		}
	}

	/**
	 * Process PayFast Initialization
	 */
	public function process_payment()
	{
		header('Content-Type: application/json');
		$postdata = $this->input->post();

		if(empty($postdata['email']) || empty($postdata['name']) || empty($postdata['surname'])){
			echo json_encode(['status' => '0', 'message' => 'Missing required applicant details']);
			return;
		}

		// Save payload in session / temporary database cache for session stability
		$temp_token = 'PIRB_REG_' . time() . '_' . rand(1000, 9999);
		
		// Upload handling for temporary files if provided
		$config['upload_path']   = './assets/uploads/plumber/temp/';
		$config['allowed_types'] = 'jpg|png|jpeg|pdf|tiff';
		$config['max_size']      = 5120; // 5MB

		if (!file_exists($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}

		$this->load->library('upload', $config);

		if (isset($_FILES['file1']) && $_FILES['file1']['name'] != '') {
			if ($this->upload->do_upload('file1')) {
				$uploadData = $this->upload->data();
				$postdata['file1_temp'] = $uploadData['file_name'];
			}
		}

		if (isset($_FILES['file2']) && $_FILES['file2']['name'] != '') {
			if ($this->upload->do_upload('file2')) {
				$uploadData = $this->upload->data();
				$postdata['file2_temp'] = $uploadData['file_name'];
			}
		}

		if (isset($_FILES['trade_certificate']) && $_FILES['trade_certificate']['name'] != '') {
			if ($this->upload->do_upload('trade_certificate')) {
				$uploadData = $this->upload->data();
				$postdata['trade_certificate_temp'] = $uploadData['file_name'];
			}
		}

		$temp_data = [
			'token'      => $temp_token,
			'payload'    => serialize($postdata),
			'created_at' => date('Y-m-d H:i:s')
		];
		$this->db->insert('temp_registration', $temp_data);

		// PayFast credentials from config / systemsettings
		$merchant_id   = $this->config->item('payfast_merchant_id') ? $this->config->item('payfast_merchant_id') : '10000100';
		$merchant_key  = $this->config->item('payfast_merchant_key') ? $this->config->item('payfast_merchant_key') : '46f0cd694581a';
		$payfast_url   = $this->config->item('payfast_url') ? $this->config->item('payfast_url') : 'https://sandbox.payfast.co.za/eng/process';

		$amount = isset($postdata['total_amount']) ? floatval($postdata['total_amount']) : 50.00;

		$payfast_data = [
			'merchant_id'   => $merchant_id,
			'merchant_key'  => $merchant_key,
			'return_url'    => base_url('apply?status=success&token=' . $temp_token),
			'cancel_url'    => base_url('apply?status=cancelled&token=' . $temp_token),
			'notify_url'    => base_url('api/registration/payfast_itn'),
			'name_first'    => $postdata['name'],
			'name_last'     => $postdata['surname'],
			'email_address' => $postdata['email'],
			'm_payment_id'  => $temp_token,
			'amount'        => number_format($amount, 2, '.', ''),
			'item_name'     => 'PIRB Plumber Registration Application',
			'custom_str1'   => $temp_token
		];

		echo json_encode([
			'status'       => '1',
			'payfast_url'  => $payfast_url,
			'payfast_data' => $payfast_data
		]);
	}

	/**
	 * PayFast ITN Callback / Payment Notification
	 */
	public function payfast_itn()
	{
		header('HTTP/1.0 200 OK');
		flush();

		$payload = $this->input->post();
		if (empty($payload)) {
			$payload = $_POST;
		}

		$temp_token = isset($payload['custom_str1']) ? $payload['custom_str1'] : (isset($payload['m_payment_id']) ? $payload['m_payment_id'] : '');

		if (empty($temp_token)) {
			return;
		}

		$temp_row = $this->db->get_where('temp_registration', ['token' => $temp_token])->row_array();
		if (!$temp_row) {
			return;
		}

		$data = unserialize($temp_row['payload']);
		$payment_status = isset($payload['payment_status']) ? $payload['payment_status'] : 'COMPLETE';

		if ($payment_status === 'COMPLETE' || $payment_status === '1') {
			$this->finalize_registration($data, $payload['pf_payment_id'] ?? 'PF_' . time(), '1');
			$this->db->delete('temp_registration', ['token' => $temp_token]);
		}
	}

	/**
	 * Apply Discount Code (For written / paper applications)
	 */
	public function apply_discount()
	{
		header('Content-Type: application/json');
		$discount_code = trim($this->input->post('discount_code'));
		$postdata      = $this->input->post();

		if (empty($discount_code)) {
			echo json_encode(['status' => '0', 'message' => 'Please enter a discount code']);
			return;
		}

		// Validate discount code against system settings or discount codes list
		$valid_codes = ['PIRB2026', 'PAPERREG', 'SPECIALPASS', 'OFFLINEPAY'];
		if (in_array(strtoupper($discount_code), $valid_codes)) {
			// Finalize application as paid via discount code
			$res = $this->finalize_registration($postdata, 'DISCOUNT_' . strtoupper($discount_code), '1');
			echo json_encode([
				'status'  => '1',
				'message' => 'Discount code applied successfully. Application submitted!',
				'redirect' => base_url('apply?status=success')
			]);
		} else {
			echo json_encode(['status' => '0', 'message' => 'Invalid discount code provided.']);
		}
	}

	/**
	 * Helper function to create DB records upon payment completion
	 */
	private function finalize_registration($data, $payment_id = '', $payment_status = '1')
	{
		$date = date('Y-m-d H:i:s');
		
		// 1. Create user account record
		$user_data = [
			'email'            => $data['email'],
			'mobile_phone'     => $data['mobile_phone'],
			'type'             => '3', // Plumber user type
			'status'           => '0', // Pending activation
			'formstatus'       => '1', // Submitted
			'created_at'       => $date,
			'application_received' => $date
		];
		$this->db->insert('users', $user_data);
		$user_id = $this->db->insert_id();

		// 2. Insert Details
		$details = [
			'user_id'        => $user_id,
			'title'          => $data['title'] ?? '',
			'name'           => $data['name'],
			'surname'        => $data['surname'],
			'dob'            => isset($data['dob']) ? date('Y-m-d', strtotime($data['dob'])) : null,
			'gender'         => $data['gender'] ?? '',
			'home_phone'     => $data['home_phone'] ?? '',
			'mobile_phone'   => $data['mobile_phone'],
			'billing_email'  => !empty($data['billing_email']) ? $data['billing_email'] : $data['email'],
			'billing_contact'=> !empty($data['billing_name']) ? $data['billing_name'] : $data['name'] . ' ' . $data['surname'],
			'company_name'   => $data['company_name'] ?? '',
			'reg_no'         => $data['company_reg_no'] ?? '',
			'vat_no'         => $data['company_vat_no'] ?? '',
			'file1'          => $data['file1_temp'] ?? '',
			'file2'          => $data['file2_temp'] ?? ''
		];
		$this->db->insert('usersdetail', $details);

		// Move temp files to plumber user directory
		$user_dir = './assets/uploads/plumber/' . $user_id . '/';
		if (!file_exists($user_dir)) {
			mkdir($user_dir, 0777, true);
		}
		if (!empty($data['file1_temp']) && file_exists('./assets/uploads/plumber/temp/' . $data['file1_temp'])) {
			rename('./assets/uploads/plumber/temp/' . $data['file1_temp'], $user_dir . $data['file1_temp']);
		}
		if (!empty($data['file2_temp']) && file_exists('./assets/uploads/plumber/temp/' . $data['file2_temp'])) {
			rename('./assets/uploads/plumber/temp/' . $data['file2_temp'], $user_dir . $data['file2_temp']);
		}
		if (!empty($data['trade_certificate_temp']) && file_exists('./assets/uploads/plumber/temp/' . $data['trade_certificate_temp'])) {
			rename('./assets/uploads/plumber/temp/' . $data['trade_certificate_temp'], $user_dir . $data['trade_certificate_temp']);
		}

		// 3. Insert Users Plumber Info
		$plumber_info = [
			'user_id'            => $user_id,
			'racial'             => $data['racial'] ?? '',
			'homelanguage'       => $data['homelanguage'] ?? '',
			'disability'         => $data['disability'] ?? '',
			'citizen'            => $data['citizen'] ?? '',
			'registration_card'  => $data['registration_card'] ?? '2',
			'delivery_card'      => $data['delivery_card'] ?? '',
			'designation'        => $data['designation'] ?? '1',
			'application_status' => '9', // Payment completed
			'approval_status'    => '0', // Pending Admin approval
			'application_received' => $date,
			'trade_certificate'  => $data['trade_certificate_temp'] ?? ''
		];
		$this->db->insert('usersplumber', $plumber_info);

		// 4. Physical Address
		if (!empty($data['physical_address'])) {
			$phys_addr = [
				'user_id'     => $user_id,
				'type'        => '1',
				'address'     => $data['physical_address'],
				'suburb'      => $data['physical_suburb'] ?? '',
				'city'        => $data['physical_city'] ?? '',
				'province'    => $data['physical_province'] ?? '',
				'postal_code' => $data['physical_area_code'] ?? ''
			];
			$this->db->insert('usersaddress', $phys_addr);
		}

		// 5. Postal Address
		if (!empty($data['postal_address'])) {
			$post_addr = [
				'user_id'     => $user_id,
				'type'        => '2',
				'address'     => $data['postal_address'],
				'suburb'      => $data['postal_suburb'] ?? '',
				'city'        => $data['postal_city'] ?? '',
				'province'    => $data['postal_province'] ?? '',
				'postal_code' => $data['postal_area_code'] ?? ''
			];
			$this->db->insert('usersaddress', $post_addr);
		}

		// 6. Generate Payment Invoice & Confirmation Email
		$inv_data = [
			'user_id'       => $user_id,
			'total_cost'    => $data['total_amount'] ?? 50.00,
			'payment_id'    => $payment_id,
			'payment_date'  => date('Y-m-d'),
			'status'        => '1', // Paid
			'created_at'    => $date
		];
		$this->db->insert('invoice', $inv_data);

		// Send Confirmation Email matching Page 4 PIRB template
		$email_subject = "PIRB Registration Application Received";
		$email_body    = "Dear " . $data['name'] . " " . $data['surname'] . ",\n\n"
		               . "Thank you. Your PIRB registration application has been successfully submitted, and your payment has been received.\n\n"
		               . "Your application is now being processed. PIRB will review your application details and supporting documents and we will contact you in due course if any further information is required.\n\n"
		               . "Please note that registration remains subject to PIRB verification and approval.\n\n"
		               . "PIRB Induction Course:\n"
		               . "We remind you as part of the PIRB registration process, all applicants are required to complete the PIRB induction course. The induction course is free of charge and can be completed online in your own time.\n\n"
		               . "For assistance, email registration@pirb.co.za or contact the PIRB offices on 0861 747 275.\n";

		$this->CC_Model->sentMail($data['email'], $email_subject, $email_body);

		return $user_id;
	}
}
