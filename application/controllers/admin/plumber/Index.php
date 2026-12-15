<?php

//edit

defined('BASEPATH') or exit('No direct script access allowed');

require_once 'application/libraries/dompdf/autoload.inc.php';

use Dompdf\Dompdf;



class Index extends CC_Controller

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Plumber_Model');

		$this->load->model('Mycpd_Model');

		$this->load->model('Coc_Model');

		$this->load->model('Installationtype_Model');

		$this->load->model('Noncompliance_Model');

		$this->load->model('Accounts_Model');

		$this->load->model('Documentsletters_Model');

		$this->load->model('Diary_Model');

		$this->load->model('Performancestatus_Model');

		$this->load->model('Systemsettings_Model');

		$this->load->model('Renewal_Model');

		$this->load->model('Communication_Model');

		$this->load->model('Regenerate_Invoices_Model');
		$this->load->model('CC_Model');/* 09/10/2024 */
	}



	public function index()

	{

		$this->checkUserPermission('18', '1');



		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['company'] 		= $this->getCompanyList();

		$pagedata['plumberstatus'] 	= $this->config->item('plumberstatus');

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');



		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker'];

		$data['content'] 			= $this->load->view('admin/plumber/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}





	public function DTPlumber()

	{

		$post 			= $this->input->post();



		$totalcount 	= $this->Plumber_Model->getList('count', ['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1', '2']] + $post, ['users', 'usersdetail', 'usersplumber', 'limitation', 'alllist']);

		$results 		= $this->Plumber_Model->getList('all', ['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1', '2']] + $post, ['users', 'usersdetail', 'usersplumber', 'limitation', 'alllist']);


		$checkpermission = $this->checkUserPermission('18', '2');

		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {



				if ($checkpermission) {

					$action = '<div class="table-action">

									<a href="' . base_url() . 'admin/plumber/index/action/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

								</div>';
				} else {

					$action = '';
				}



				$designation 	= isset($this->config->item('designation2')[$result["designation"]]) ? $this->config->item('designation2')[$result["designation"]] : '';

				$status 		= isset($this->config->item('plumberstatus')[$result["plumberstatus"]]) ? $this->config->item('plumberstatus')[$result["plumberstatus"]] : '';

				$limits = '';
				if (!empty($result['limits'])) {
					$limitations = explode(',', $result['limits']);
					$disciplinary_notes = $this->config->item('disciplinary_note') ?? [];

					$limits = implode(',', array_filter(array_map(function ($limitation) use ($disciplinary_notes) {
						$limitation = trim($limitation);
						return $disciplinary_notes[$limitation] ?? '';
					}, $limitations)));
				}
				$limits = str_replace(',', ', ', $limits);

				$plumber = '';
				if (ucwords($result['name']) != '')
					$plumber .= ucwords($result['name']);
				if ($result['surname'] != '')
					$plumber .= ($plumber != '' ? ' ' : '') . $result['surname'];
				if ($result['registration_no'] != '')
					$plumber .= ($plumber != '' ? ' ' : '') . '(' . $result['registration_no'] . ')';

				$totalrecord[] = 	[

					'reg_no' 		    => 	$result['registration_no'],

					'name' 			    => 	ucwords($result['name']),

					'surname' 		  => 	$result['surname'],

					'plumber'		    =>  $plumber,

					'designation' 	=> 	$designation,

					'email' 		    => 	$result['email'],

					'status' 		    => 	$status,

					'limits' 		    => ($limits != '') ? $limits : '-',

					'action'		    => 	$action

				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function action($id)
	{

		$this->plumberprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'applications'], ['redirect' => 'admin/plumber/index/action/' . $id]);
	}



	public function pending()

	{

		$this->checkUserPermission('35', '1');



		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['company'] 		= $this->getCompanyList();



		$pagedata['plumberstatus'] 	= $this->config->item('plumberstatus');

		//echo print_r($pagedata['plumberstatus']);die;

		$pagedata['checkpermission'] = $this->checkUserPermission('35', '2');



		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker'];

		$data['content'] 			= $this->load->view('admin/plumber/pending', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}



	public function pendingaction($id)

	{

		$this->plumberprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'applications'], ['redirect' => 'admin/plumber/index/pending']);
	}

	public function manual_registration()
	{
		$this->checkUserPermission('35', '2', '1');

		$this->load->model('Rates_Model');
		$this->load->model('Users_Model');

		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['qualificationroute'] = $this->getQualificationRouteList();
		$pagedata['plumberrates'] 		= $this->getPlumberRates();
		$pagedata['company'] 			= $this->getCompanyList();
		$pagedata['adminfee'] 			= $this->getRates($this->config->item('assessmentfee'));
		$pagedata['cardfee'] 			= $this->getRates($this->config->item('cardfee'));
		$pagedata['rates'] 				= $this->Rates_Model->getRatesByName();

		$pagedata['titlesign'] 			= $this->config->item('titlesign');
		$pagedata['gender'] 			= $this->config->item('gender');
		$pagedata['racial'] 			= $this->config->item('racial');
		$pagedata['yesno'] 				= $this->config->item('yesno');
		$pagedata['othernationality'] 	= $this->config->item('othernationality');
		$pagedata['nationality_options'] = $this->config->item('nationality');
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

		$pagedata['settings'] 			= $this->Systemsettings_Model->getList('row');
		$pagedata['userid'] 			= '';
		$pagedata['result'] 			= [];

		$data['plugins']				= ['sweetalert', 'validation', 'datepicker', 'inputmask', 'select2', 'csschart'];
		$data['content'] 				= $this->load->view('admin/plumber/manual_registration', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}

	public function mobilevalidation()
	{
		$this->load->model('Users_Model');
		$mobile = trim($this->input->post('mobile_phone'));
		$exists = $this->Users_Model->checkUniquePlumberMobile($mobile);
		echo $exists ? 'false' : 'true';
	}

	public function manual_registration_save()
	{
		header('Content-Type: application/json');
		$this->checkUserPermission('35', '2', '1');

		$post = $this->input->post();
		if (empty($post)) {
			echo json_encode(['status' => '0', 'message' => 'No data submitted.']);
			return;
		}

		$this->load->model('Users_Model');

		// 1. Required fields validation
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
			'designation'       => 'Registration Category',
			'registration_card' => 'Registration Card',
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

		// SA ID: required + digits-only only when nationality == '0' (South African)
		$idcard = isset($post['idcard']) ? trim($post['idcard']) : '';
		if (isset($post['nationality']) && $post['nationality'] == '0') {
			if ($idcard === '') {
				echo json_encode([
					'status'  => '0',
					'field'   => 'idcard',
					'message' => 'ID Number is required for South African nationals.'
				]);
				return;
			}
			if (!ctype_digit($idcard) || strlen($idcard) != 13) {
				echo json_encode([
					'status'  => '0',
					'field'   => 'idcard',
					'message' => 'Please enter a valid South African ID Number (13 digits).'
				]);
				return;
			}
		}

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

		// Trade certificate requirement for designation 4 (Licensed Plumber)
		if (isset($post['designation']) && $post['designation'] == '4') {
			$tradeCert = !empty($post['skill_attachment']) ? $post['skill_attachment'] : (!empty($post['trade_certificate']) ? $post['trade_certificate'] : '');
			if (empty($tradeCert)) {
				echo json_encode([
					'status'  => '0',
					'field'   => 'trade_certificate_file',
					'message' => 'Trade Certificate document is required for Licensed Plumbers.'
				]);
				return;
			}
		}

		$phys_addr = isset($post['address'][1]['address']) ? trim($post['address'][1]['address']) : '';
		if (empty($phys_addr)) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'address[1][address]',
				'message' => 'Physical Street Address is required.'
			]);
			return;
		}

		$email = trim($post['email']);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'email',
				'message' => 'Please enter a valid email address.'
			]);
			return;
		}

		// Email uniqueness check
		$existingEmail = $this->Users_Model->checkUniquePlumberEmail($email);
		if ($existingEmail) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'email',
				'message' => 'Email address is already in use by another active or pending plumber.'
			]);
			return;
		}

		// Mobile uniqueness check
		$existingMobile = $this->Users_Model->checkUniquePlumberMobile($post['mobile_phone']);
		if ($existingMobile) {
			echo json_encode([
				'status'  => '0',
				'field'   => 'mobile_phone',
				'message' => 'Mobile number is already registered with another active or pending plumber.'
			]);
			return;
		}

		// Absorb any stray PHP output (notices/warnings) so JSON is never corrupted
		ob_start();

		try {

			// Payment received option (1 = Yes, 0 = No)
			$paymentReceived = isset($post['payment_received']) && $post['payment_received'] == '1';

			$datetime = date('Y-m-d H:i:s');

			// Create user record
			$this->db->insert('users', [
				'email'         => $email,
				'mobile_phone'  => isset($post['mobile_phone']) ? $post['mobile_phone'] : '',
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

			if (!$userid) {
				ob_end_clean();
				echo json_encode(['status' => '0', 'message' => 'Unable to create plumber account. Please try again.']);
				return;
			}

			// Commit application details to database via Plumber_Model
			$requestData = $post;
			$requestData['user_id'] = $userid;
			$requestData['formstatus'] = '1';
			$requestData['application_status'] = $paymentReceived ? ['9'] : [];
			$requestData['lmsregistration'] = '2';
			$requestData['pirbonline_registration'] = '2';
			$requestData['registrationpending'] = 'registrationpending';

			$this->Plumber_Model->action($requestData);

			// Move temporary uploaded files to user folder
			$user_dir = FCPATH . 'assets/uploads/plumber/' . $userid . '/';
			if (!is_dir($user_dir)) {
				@mkdir($user_dir, 0777, true);
			}
			$temp_dir = FCPATH . 'assets/uploads/plumber/temp/';
			foreach (['file1', 'file2', 'trade_certificate', 'image1', 'image2', 'skill_attachment'] as $k) {
				if (!empty($requestData[$k]) && file_exists($temp_dir . $requestData[$k])) {
					@rename($temp_dir . $requestData[$k], $user_dir . $requestData[$k]);
				}
			}

			// Invoice generation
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
			$pdfFile = '';

			if ($paymentReceived) {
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
			} else {
				// Ensure invoice remains unpaid
				$this->db->update(
					'invoice',
					[
						'status'       => '0',
						'payment_date' => null,
						'payment_at'   => null
					],
					['user_id' => $userid, 'inv_type' => '5']
				);
			}

			if ($invoice_id) {
				try {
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
				} catch (\Throwable $pdfEx) {
					log_message('error', 'Invoice PDF generation error: ' . $pdfEx->getMessage());
				}
			}

			// Generate application PDF
			$appPdfFile = '';
			try {
				$appPdfFile = $this->generateApplicationPdf($userid, $requestData);
			} catch (\Throwable $appEx) {
				log_message('error', 'Application PDF generation error: ' . $appEx->getMessage());
			}

			// Plumber Notification / Email
			try {
				$plumberdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
				$notificationdata = $this->Communication_Model->getList('row', ['id' => '4', 'emailstatus' => '1']);

				if ($plumberdata) {
					$subject = ($notificationdata && !empty($notificationdata['subject']))
						? $notificationdata['subject']
						: ($paymentReceived ? 'PIRB Registration Application & Paid Invoice' : 'PIRB Registration Application & Invoice');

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

						if ($companyName === '') {
							$emailBody = str_replace(['()', '( )'], '', $emailBody);
						}
					} else {
						$emailBody = "Dear " . ($plumberdata['name'] ?? '') . " " . ($plumberdata['surname'] ?? '') .
							",<br><br>Thank you for submitting your PIRB registration application. Please find attached your registration application document" .
							($invoice_id ? " and invoice" : "") .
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
			} catch (\Throwable $mailEx) {
				log_message('error', 'Mail sending error: ' . $mailEx->getMessage());
			}

			// Admin Notification
			try {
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
			} catch (\Throwable $notiEx) {
				log_message('error', 'Admin notification error: ' . $notiEx->getMessage());
			}

			try {
				$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '1', 'type' => '2']);
			} catch (\Throwable $dEx) {
				log_message('error', 'Diary activity error: ' . $dEx->getMessage());
			}

			set_flash_message('success', 'Plumber manually registered successfully.');

			ob_end_clean();
			echo json_encode([
				'status'       => '1',
				'message'      => 'Plumber manually registered successfully.',
				'redirect_url' => base_url('admin/plumber/index/pending')
			]);
		} catch (\Throwable $e) {
			ob_end_clean();
			log_message('error', 'manual_registration_save exception: ' . $e->getMessage());
			echo json_encode([
				'status'  => '0',
				'message' => 'An error occurred while processing the registration: ' . $e->getMessage()
			]);
		}
	}

	public function rejected()

	{

		$this->checkUserPermission('19', '1');



		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['checkpermission'] = $this->checkUserPermission('19', '2');



		$data['plugins']			= ['datatables', 'datatablesresponsive'];

		$data['content'] 			= $this->load->view('admin/plumber/rejected', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}





	public function DTPendingPlumber()

	{ // error occured (to be remove 0)



		$post 			= $this->input->post();



		$totalcount 	= $this->Plumber_Model->getList('count', ['type' => '3', 'approvalstatus' => ['0'], 'status' => ['1']] + $post, ['users', 'usersdetail', 'usersplumber', 'alllist']);

		$results 		= $this->Plumber_Model->getList('all', ['type' => '3', 'approvalstatus' => ['0'], 'status' => ['1']] + $post, ['users', 'usersdetail', 'usersplumber', 'alllist']);

		//print_r($this->db->last_query());die;

		$checkpermission = $this->checkUserPermission('35', '2');

		$totalrecord 	= [];

		if (count($results) > 0) {



			foreach ($results as $result) {



				if ($checkpermission) {

					$action = '<div class="table-action">

									<a href="' . base_url() . 'admin/plumber/index/pendingaction/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

								</div>';
				} else {

					$action = '';
				}



				$designation 	= isset($this->config->item('designation2')[$result["designation"]]) ? $this->config->item('designation2')[$result["designation"]] : '';

				$status 		= isset($this->config->item('plumberstatus')[$result["plumberstatus"]]) ? $this->config->item('plumberstatus')[$result["plumberstatus"]] : '';



				if (in_array("2", explode(",", $result['application_status']))) $qualification = $this->config->item('yesno')['1'];

				else $qualification = $this->config->item('yesno')['2'];



				if (in_array("4", explode(",", $result['application_status']))) $declaration = $this->config->item('yesno')['1'];

				else $declaration = $this->config->item('yesno')['2'];



				if (in_array("9", explode(",", $result['application_status']))) $payment = $this->config->item('yesno')['1'];

				else $payment = $this->config->item('yesno')['2'];



				$application_submit = !empty($result['application_received'])  ? date('d-m-Y', strtotime($result['application_received'])) : date('d-m-Y', strtotime($result['created_at']));

				$current_day = date('d-m-Y', strtotime(date('Y-m-d')));

				$pending_days = intval(intval(strtotime($current_day) - strtotime($application_submit)) / (3600 * 24));



				$totalrecord[] = 	[

					'reg_no' 		=> 	$result['registration_no'],

					'name' 			=> 	ucwords($result['name']),

					'surname' 		=> 	ucwords($result['surname']),

					'designation' 	=> 	$designation,

					'email'         => 	$result['email'],

					'pendingdays'   => 	$pending_days,

					'qualification' =>  $qualification,

					'declaration' 	=> 	$declaration,

					'payment'       =>  $payment,

					'status' 		=> 	$status,

					'action'		=> 	$action

				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function DTRejectedPlumber()

	{

		$post 			= $this->input->post();



		$totalcount 	= $this->Plumber_Model->getList('count', ['type' => '3', 'approvalstatus' => ['2'], 'status' => ['1']] + $post, ['users', 'usersdetail', 'usersplumber']);

		$results 		= $this->Plumber_Model->getList('all', ['type' => '3', 'approvalstatus' => ['2'], 'status' => ['1']] + $post, ['users', 'usersdetail', 'usersplumber']);
		//print_r($this->db->last_query());die;


		$checkpermission = $this->checkUserPermission('19', '2');



		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {



				if ($checkpermission) {

					$action = '<div class="table-action">

									<a href="' . base_url() . 'admin/plumber/index/rejectedaction/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

								</div>';
				} else {

					$action = '';
				}





				$rejectreason 	= $this->config->item('rejectreason');



				$reasonforrejection = [];

				$exploderejectreasons 	= explode(',', $result['reject_reason']);

				foreach ($exploderejectreasons as $exploderejectreason) {

					$rejectreasondata = isset($rejectreason[$exploderejectreason]) ? $rejectreason[$exploderejectreason] : '';

					if ($exploderejectreason == 4) {

						$reasonforrejection[] = $rejectreasondata . ' - ' . $result['reject_reason_other'];
					} else {

						$reasonforrejection[] = $rejectreasondata;
					}
				}



				$name = $result['name'] . " " . $result['surname'];

				$totalrecord[] = 	[

					'applicationreceived' 	=> 	!empty($result['application_received']) ? date('d-m-Y', strtotime($result['application_received'])) : '',

					'name' 					=> 	ucwords($name),
					'email' 				=> 	$result['email'],

					'reason' 				=> 	implode(', ', $reasonforrejection),

					'action'				=> 	$action

				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function rejectedaction($id)

	{

		$this->plumberprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'rejectedapplications'], ['redirect' => 'admin/plumber/index/rejected']);
	}

	public function nonsubmit()

	{

		//code for delete start	



		$this->checkUserPermission('40', '1');

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['company'] 		= $this->getCompanyList();

		$pagedata['plumberstatus'] 	= $this->config->item('plumberstatus');

		$pagedata['checkpermission'] = $this->checkUserPermission('40', '2');

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker'];

		$data['content'] 			= $this->load->view('admin/plumber/nonsubmit', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);



		if ($this->input->post()) {

			$this->checkUserPermission('40', '1');

			$requestData 	= 	$this->input->post();



			if (isset($requestData['mailstatus']) && $requestData['mailstatus'] == '1') {



				$data 			= 	$this->Plumber_Model->action($requestData);

				$message		= 	'E-Mail address got Verified successfully.';
			} else {

				//print_r($requestData);die;

				$id = $requestData['id'];

				// Get the existing email before removing the account
				$user = $this->Plumber_Model->getList(
					'row',
					[
						'id' => $id,
						'type' => '3'
					],
					['users']
				);

				if ($user) {

					// Keep the original record but make the email unique
					$requestData['email'] = 'removed_' . $id . '_' . $user['email'];
					$requestData['status'] = '2';
					$requestData['nonsubmit_delete'] = '1';

					$data = $this->Plumber_Model->action($requestData);

					$message = 'Account got removed successfully.';
				} else {

					$data = false;
					$message = 'User not found.';
				}
			}



			if (isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');

			redirect('admin/plumber/index/nonsubmit');
		}

		//code for delete end



	}

	public function DTnonsubmit()

	{

		$post 			= $this->input->post();

		//print_r($post);die;

		$totalcount 	= $this->Plumber_Model->getList('count', ['type' => '3', 'mailstatus' => ['0', '1'], 'formstatus' => ['0'], 'status' => ['0']] + $post, ['users', 'usersdetail', 'usersplumber', 'alllist']);

		$results 		= $this->Plumber_Model->getList('all', ['type' => '3', 'mailstatus' => ['0', '1'], 'formstatus' => ['0'], 'status' => ['0'], 'nonsubmit' => 1] + $post, ['users', 'usersdetail', 'usersplumber', 'alllist']);

		//print_r($results);die;

		//print_r($results['0']['id']);die;

		//echo $this->db->last_query();die;

		$checkpermission = $this->checkUserPermission('40', '2');

		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {

				$mailstatus = $result['mailstatus'];

				if ($checkpermission) {

					if ($mailstatus == '0') {

						$mailstatusaction = '<a href="javascript:void(0);" data-id="' . $result['id'] . '" class="mailstatus" data-toggle="tooltip" data-placement="top" title="Verify Mail Status"><i class="fa fa-envelope"></i></a>';
					} else {

						$mailstatusaction = '';
					}



					$action = '<div class="table-action">

									<a href="' . base_url() . 'admin/plumber/index/nonsubmitaction/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

									<a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>

								' . $mailstatusaction . '

								</div>';
				} else {

					$action = '';
				}



				if (in_array("1", explode(",", $result['mailstatus']))) $mailstatus = $this->config->item('yesno')['1'];

				else $mailstatus = $this->config->item('yesno')['2'];



				if (in_array("1", explode(",", $result['formstatus']))) $formstatus = $this->config->item('yesno')['1'];

				else $formstatus = $this->config->item('yesno')['2'];



				$totalrecord[] = 	[

					'reg_no' 		=> 	$result['registration_no'],

					'name' 			=> 	$result['name'],

					'surname' 		=> 	$result['surname'],

					'mobile' 		=> !empty($result['user_mobile']) ? $result['user_mobile'] : '',

					'email'         => 	$result['email'],

					'mailstatus'    =>  $mailstatus,

					'formstatus' 	=> 	$formstatus,

					'action'		=> 	$action,
					'created_at'	=> 	!empty($result['created_at']) ? date("d-m-Y", strtotime($result['created_at'])) : '-',

				];
			}
		}



		$json = array(



			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}

	public function nonsubmitaction($id)

	{

		$this->plumberprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'applications', 'formstatus' => '0', 'nonsubmitaction' => 'nonsubmitaction'], ['redirect' => 'admin/plumber/index/pending']);
	}



	public function cpd($id, $pagestatus = '')

	{

		$pagedata['company'] 		= $this->getCompanyList();

		$pagedata['plumberstatus'] 	= $this->config->item('plumberstatus');

		// $pagedata['pagestatus'] 	= $this->getPageStatus($pagestatus);

		$pagedata['pagestatus'] 	= ($pagestatus == '') ? '1' : $pagestatus;

		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail', 'usersplumber']);

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['id'] 			= $id;

		$pagedata['user_details'] 	= $userdata1;

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();

		$userdetails 				= $this->getUserDetails($id);

		$dbexpirydate 				= $userdetails['expirydate'];





		$developmental 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => $pagedata['pagestatus'], 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		$individual 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => $pagedata['pagestatus'], 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

		$workbased 					= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => $pagedata['pagestatus'], 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		$developmentalprev 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '0', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		$individualprev 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '0', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

		$workbasedprev 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '0', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);



		$pagedata['developmental'] 		=  (count($developmental) > 0) 	? array_sum(array_column($developmental, 'points')) : 0;

		$pagedata['individual'] 		=  (count($individual) > 0) ? array_sum(array_column($individual, 'points')) : 0;

		$pagedata['workbased'] 			=  (count($workbased) > 0) ? array_sum(array_column($workbased, 'points')) : 0;

		$pagedata['developmentalpre'] 	=  (count($developmentalprev) > 0) ? array_sum(array_column($developmentalprev, 'points')) : 0;

		$pagedata['individualpre'] 		=  (count($individualprev) > 0) ? array_sum(array_column($individualprev, 'points')) : 0;

		$pagedata['workbasedpre'] 		=  (count($workbasedprev) > 0) ? array_sum(array_column($workbasedprev, 'points')) : 0;



		$pagedata['settings_cpd']	= $this->Systemsettings_Model->getList('all');

		$pagedata['history']		= $this->Auditor_Model->getReviewHistory2Count(['plumberid' => $id]);

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'echarts'];



		/* NEW CPD - 27/01/20203 */
		if ($this->settings['cpd_mode'] == '1') {
			$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');

			$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'cpd'];
		}

		/** created for new cpd graph 11-12-2025 */
		//$cpdScore					= $userdata1['cpd_score']; // new cpd score 11-12-2025
		$overall = $this->userperformancescore(['user_id' => $id]);
		$pagedata['cpd_graph'] = $this->getcpdgraph(['cpd_score' => $overall['cpd_point_score'], 'rewards' => $pagedata['rewards'], 'cpd_level' => $overall['cpd_level']]);

		$cpdviewFile	= (($this->settings['cpd_mode'] == '1') ? 'admin/plumber/cpd_new' : 'admin/plumber/cpd');

		$data['content'] 			= $this->load->view($cpdviewFile, (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}





	// public function DTCpdQueue()

	// {

	// 	$post 			= $this->input->post();



	// 	$totalcount 	= $this->Mycpd_Model->getQueueList('count', ['status' => $post['pagestatus'], 'user_id' => $post['user_id']]+$post);

	// 	$results 		= $this->Mycpd_Model->getQueueList('all', ['status' => $post['pagestatus'], 'user_id' => $post['user_id']]+$post);



	// 	$totalrecord 	= [];

	// 	if(count($results) > 0){

	// 		foreach($results as $result){

	// 			if ($result['status']==0) {

	// 				$statuz 	= 'Pending';

	// 				$awardPts 	= '';

	// 				$action 	= '';//'<div class="table-action"><a href="'.base_url().'plumber/mycpd/index/index/'.$post['pagestatus'].'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a></div>';

	// 			}elseif($result['status']==3){

	// 				$statuz 	= 'Not Submited';

	// 				$awardPts 	= '';

	// 				$action 	= '';//'<div class="table-action"><a href="'.base_url().'plumber/mycpd/index/index/'.$post['pagestatus'].'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a></div>';

	// 			}



	// 			else{

	// 				$statuz 	= $this->config->item('approvalstatus')[$result['status']];

	// 				$awardPts 	= $result['points'];

	// 				$action 	= '<div class="table-action"><a href="'.base_url().'admin/plumber/index/viewcpd/'.$post['pagestatus'].'/'.$result['id'].'/'.$post['user_id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a></div>';

	// 			}



	// 			// Attachments

	// 			if ($result['file1']!='') {

	// 				$attach = '<div class="table-action">

	// 				<a href="'.base_url().'assets/uploads/cpdqueue/'.$result['file1'].'" target="_blank" data-toggle="tooltip" data-placement="top" title="View Attachments"><i class="fa fa-download"></i></a>

	// 				</div>';

	// 			}else{

	// 				$attach = '';

	// 			}





	// 			$totalrecord[] = 	[

	// 				'date' 					=> 	date("m-d-Y", strtotime($result['cpd_start_date'])),

	// 				'acivity' 				=> 	$result['cpd_activity'],

	// 				'streams' 				=> 	$this->config->item('cpdstream')[$result['cpd_stream']],

	// 				'comments' 				=> 	$result['comments'],

	// 				'points' 				=> 	$awardPts,

	// 				'attachment' 			=> 	$attach,

	// 				'status' 				=> 	$statuz,

	// 				'action'				=> 	$action

	// 			];

	// 		}

	// 	}



	// 	$json = array(

	// 		"draw"            => intval($post['draw']),   

	// 		"recordsTotal"    => intval($totalcount),  

	// 		"recordsFiltered" => intval($totalcount),

	// 		"data"            => $totalrecord

	// 	);



	// 	echo json_encode($json);

	// }



	public function DTCpdQueue()

	{
		$checkpermission = $this->checkUserPermission('18', '2');

		$post 			= $this->input->post();



		$userdetails 				= $this->getUserDetails($post['user_id']);

		$dbexpirydate 				= $userdetails['expirydate'];



		//$totalcount 	= $this->Mycpd_Model->getQueueList('count', ['status' => [$post['pagestatus']], 'user_id' => [$post['user_id']], 'dbexpirydate' => $userdetails['expirydate']]+$post);

		//$results 		= $this->Mycpd_Model->getQueueList('all', ['status' => [$post['pagestatus']], 'user_id' => [$post['user_id']], 'dbexpirydate' => $userdetails['expirydate']]+$post);

		/* NEW CPD - 27/01/20203 */
		if ($this->settings['cpd_mode'] == '1') {
			$post['page'] = 'admin';
		}


		$totalcount 	= $this->Mycpd_Model->getQueueList('count', ['user_id' => [$post['user_id']]] + $post);

		$results 		= $this->Mycpd_Model->getQueueList('all', ['user_id' => [$post['user_id']]] + $post);

		//echo '<pre>';print_r($results);die;



		$pagestatus = $post['pagestatus'];



		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {

				if ($result['status'] == '0') {
					$color 		= 'pending-color';/* NEW CPD - 27/01/20203 */
					$statuz 	= 'Pending';
					$awardPts 	= '';
					$action 	= '
					<div class="table-action">
					<a href="' . base_url() . 'admin/plumber/mycpd/index/index/' . $post['user_id'] . '/' . $result['id'] . '/' . $pagestatus . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
					</div>
					';
				} elseif ($result['status'] == '1') {
					$statuz 	= $this->config->item('approvalstatus')[$result['status']];
					$color 		= 'approved-color';/* NEW CPD - 27/01/20203 */
					$awardPts 	= $result['points'];
					$addclass 	= '<i class="fa fa-pencil-alt"></i>';
					$classtitle = 'Edit';

					$action 	= '

					<div class="table-action">

					<a href="' . base_url() . 'admin/plumber/mycpd/index/index/' . $post['user_id'] . '/' . $result['id'] . '/' . $pagestatus . '" data-toggle="tooltip" data-placement="top" title="' . $classtitle . '">' . $addclass . '</a>

					</div>

					';
				} elseif ($result['status'] == '2') {
					$statuz 	= $this->config->item('approvalstatus')[$result['status']];
					$color 		= 'declined-color';/* NEW CPD - 27/01/20203 */
					$awardPts 	= 0;
					$addclass 	= '<i class="fa fa-eye"></i>';
					$classtitle = 'View';
					$action 	= '

					<div class="table-action">

					<a href="' . base_url() . 'admin/plumber/mycpd/index/index/' . $post['user_id'] . '/' . $result['id'] . '/' . $pagestatus . '" data-toggle="tooltip" data-placement="top" title="' . $classtitle . '">' . $addclass . '</a>

					</div>

					';
				} elseif ($result['status'] == '3') {
					$statuz 	= 'Not Submitted';
					$color 		= '';/* NEW CPD - 27/01/20203 */
					$awardPts 	= 0;
					$addclass 	= '<i class="fa fa-eye"></i>';
					$classtitle = 'Edit';
					$action 	= '
					<div class="table-action">
					<a href="' . base_url() . 'admin/plumber/mycpd/index/index/' . $post['user_id'] . '/' . $result['id'] . '/' . $pagestatus . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
					</div>
					';
				}


				/*			if ($result['status']!=3) {



					if ($result['status']==0) {

						$color 		= 'pending-color';/* NEW CPD - 27/01/20203 */

				/*$statuz 	= 'Pending';

					$awardPts 	= '';

					$action 	= '

					<div class="table-action">

					<a href="'.base_url().'admin/plumber/mycpd/index/index/'.$post['user_id'].'/'.$result['id'].'/'.$pagestatus.'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

					</div>

					';

				}			

				else{

					$statuz 	= $this->config->item('approvalstatus')[$result['status']];

					if ($statuz!='Rejected') {

						$color 		= 'approved-color';/* NEW CPD - 27/01/20203 */
				/*$awardPts 	= $result['points'];

						$addclass 	= '<i class="fa fa-pencil-alt"></i>';

						$classtitle = 'Edit';

					}else{

						$color 		= 'declined-color';/* NEW CPD - 27/01/20203 */

				/*$awardPts 	= 0;

						$addclass 	= '<i class="fa fa-eye"></i>';

						$classtitle = 'View';

					}

					

					$action 	= '

					<div class="table-action">

					<a href="'.base_url().'admin/plumber/mycpd/index/index/'.$post['user_id'].'/'.$result['id'].'/'.$pagestatus.'" data-toggle="tooltip" data-placement="top" title="'.$classtitle.'">'.$addclass.'</a>

					</div>

					';

				}

				if ($result['status']==3)
				{
					echo 'ji';
					$statuz 	= $this->config->item('approvalstatus')[$result['status']];
					$action 	= '

					<div class="table-action">

					<a href="'.base_url().'admin/plumber/mycpd/index/index/'.$post['user_id'].'/'.$result['id'].'/'.$pagestatus.'" data-toggle="tooltip" data-placement="top" title="'.$classtitle.'">'.$addclass.'</a>

					</div>

					';
				}*/


				// Attachments
				$attach = '';
				if ($result['file1'] != '') {
					$attach = '<div class="table-action">
					<a href="' . base_url() . 'assets/uploads/cpdqueue/' . $result['file1'] . '" target="_blank" data-toggle="tooltip" data-placement="top" title="View Attachments"><i class="fa fa-download"></i></a>
					</div>';
				}


				/* NEW CPD - 27/01/20203 */
				if (($this->settings['cpd_mode'] == '1') && ($statuz == 'Rejected'))
					$statuz = 'Declined';

				$finalAction = ($checkpermission) ? $action : '';

				$totalrecord[] = 	[

					'date' 					=> 	!empty($result['cpd_start_date']) ? date("d-m-Y", strtotime($result['cpd_start_date'])) : '-',

					'acivity' 				=> 	$result['cpd_activity'],

					'streams' 				=> 	isset($this->config->item('cpdstream')[$result['cpd_stream']]) ? $this->config->item('cpdstream')[$result['cpd_stream']] : '',

					'comments' 				=> 	$result['comments'],

					'points' 				=> 	$awardPts,

					'attachment' 			=> 	$attach,

					'status' 				=> (($this->settings['cpd_mode'] == '1') ? ('<span class="' . $color . '">' . $statuz . '</span>') : $statuz),/* NEW CPD - 27/01/20203 */
					'weighting'				=>  $result['depreciated_value'],/* NEW CPD - 27/01/20203 */
					'action'				=> 	$finalAction

				];

				//}



			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function viewcpd($pagestatus = '', $id = '', $userid = '')

	{

		$this->mycptindex($pagestatus, $id, $userid);
	}



	// public function performance($id, $pagestatus='')
	// {	

	// 	if($this->input->post()){

	// 		$requestData	=	$this->input->post();

	// 		$data 			= 	$this->Performancestatus_Model->action($requestData);

			

	// 		if(isset($data)) set_flash_message('success', 'Successfully Saved.');

	// 		else set_flash_message('error', 'Try Later.');

				

	// 		redirect('admin/plumber/index/performance/'.$id); 

	// 	}

		

	// 	$userid 					= $id;

	// 	$rollingavg 				= $this->getRollingAverage();

	// 	$date						= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));

	// 	$pagestatus					= ($pagestatus=='2' ? '1' : '0');

	// 	$extraparam					= $pagestatus=='0' ? ['date' => $date] : [];

		

	// 	$pagedata['plumberid'] 		= $id;

	// 	$pagedata['userdata']		= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail']);

	// 	$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

	// 	$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id'=>$id,'checkpermission'=>$pagedata['checkpermission']],true);

	// 	$pagedata['notification'] 	= $this->getNotification();

	// 	$pagedata['performancelist']= $this->getPlumberPerformanceList();

	// 	$pagedata['pagestatus'] 	= $pagestatus;

	// 	$pagedata['warning']		= $this->Global_performance_Model->getWarningList('all', ['status' => ['1']]);

		

	// 	//$pagedata['results']		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid,'archive' => $pagestatus]+$extraparam);

	// 	$pagedata['results']		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement','archive' => $pagestatus]+$extraparam);
	// 	$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'select2', 'echarts','lightbox'];/* 23/05/2023 */


	// 	/*** Start - 07/12/2022 - Revoke auditorstatement,cpd ***/
	// 	//$pagedata['allplumberpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'archive' => '0', 'date' => $date ] );		

	// 	$pagedata['allplumberpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid,'auditorstatement' => 'auditorstatement',  'archive' => '0', 'date' => $date ] );	
	// 	/*** End ***/
	// 	$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid,  'auditorstatement' => 'auditorstatement', 'archive' => '0', 'date' => $date   ]  );	


	// 	$data['content'] 			= $this->load->view('admin/plumber/performance', (isset($pagedata) ? $pagedata : ''), true);

		

	// 	$this->layout2($data);

	// }

	/** new professional status tab on 22-01-2026 by Ramesh Kumar R*/

	public function performance($id, $pagestatus = '')
	{

		$userid 					= $id;

		$rollingavg 				= $this->getRollingAverage();

		$date						= date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));

		$pagestatus					= ($pagestatus == '2' ? '1' : '0');



		$pagedata['plumberid'] 		= $id;

		$pagedata['userdata']		= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail']);

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['pagestatus'] 	= $pagestatus;

		$pagedata['warning']		= $this->Global_performance_Model->getWarningList('all', ['status' => ['1']]);

		$pagedata['prof_rewards'] 	= $this->Global_performance_Model->getProfessionalStandings('all');

		$overall 					= $this->userperformancescore(['user_id' => $id]);

		$pagedata['overall'] 		= $overall;

		$pagedata['pss_colors']     = $this->config->item('pss_colors');

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'select2', 'echarts', 'lightbox'];/* 23/05/2023 */

		$data['content'] 			= $this->load->view('admin/plumber/performance', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}

	/** new professional status tab on 22-01-2026 end by Ramesh Kumar R*/


	public function DTPerformancestatus()

	{

		$post 			= $this->input->post();



		$userid 		= $post['id'];

		$rollingavg 	= $this->getRollingAverage();

		$date			= date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));



		if ($post['archive'] == '0') {

			$post['date'] = $date;
		}

		// below count is used to plumber's performance status

		$totalcount 	= $this->Plumber_Model->performancestatus('count', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement'] + $post);



		// Existing code 258 date issues 

		//$results 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid,'cpd' => 'cpd']+$post);	

		$rollavg 				= $this->Global_performance_Model->getPointList('all');

		$rollavg_month  = $rollavg['12']['point'];



		$results 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement', 'performancestatus' => 'performancestatus', 'lasttwo_month' => 'lasttwo_month', 'rollavg_month' => $rollavg_month] + $post);



		$totalrecord 	= [];

		if (count($results) > 0) {

			$pdfimg 	= base_url() . 'assets/images/pdf.png';



			foreach ($results as $result) {



				if ($result['type'] != 'Audit') {

					$filepath	= ($result['flag'] == '2') ? base_url() . 'assets/uploads/cpdqueue/' : base_url() . 'assets/uploads/plumber/' . $userid . '/performance/';

					$attachment = $result['attachment'];

					if ($attachment != '') {

						$explodeattachment 	= explode('.', $attachment);

						$extfile 			= array_pop($explodeattachment);

						$file 				= (in_array($extfile, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $attachment;

						$attachment 		= '<a data-lightbox="img"  href="' . $filepath . $attachment . '"><img src="' . $file . '" width="100"></a>';/* 23/05/2023*/
					} else {

						$attachment 		= '';
					}



					$totalrecord[] = 	[

						'date' 				=> 	!empty($result['date']) ? date('d-m-Y', strtotime($result['date'])) : '-',

						'type' 				=> 	$result['type'],

						'comments' 			=> 	$result['comments'],

						'point' 			=> 	$result['point'],

						'attachment' 		=> 	$attachment,

						'action'			=> 	'

																	<div class="table-action">	

																		<a href="javascript:void(0);" class="archive" data-id="' . $result['id'] . '" data-flag="' . $result['flag'] . '"><i class="fa fa-archive"></i></a>

																	</div>

																'

					];
				}
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}

	public function performanceaction()
	{

		$requestData	=	$this->input->post();

		$data 			= 	$this->Plumber_Model->performancestatusaction($requestData);



		if (isset($data)) set_flash_message('success', 'Successfully archived.');

		else set_flash_message('error', 'Try Later.');



		redirect('admin/plumber/index/performance/' . $requestData['plumberid']);
	}

	/** new professional status tab on 22-01-2026 by Ramesh Kumar R*/

	public function fieldPerformance($id, $pagestatus = '')
	{

		$userid 					= $id;

		$pagedata['id'] 			= $id;

		$rollingavg 				= $this->getRollingAverage();

		$date						= date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));

		$pagestatus					= ($pagestatus == '2' ? '1' : '0');

		$pagedata['plumberid'] 		= $id;

		$pagedata['userdata']		= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail']);

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['pagestatus'] 	= $pagestatus;

		$pagedata['warning']		= $this->Global_performance_Model->getWarningList('all', ['status' => ['1']]);


		$overall 					= $this->userperformancescore(['user_id' => $id]);
		$confidenceModifier 		= $overall['confidence_modifier'];

		$avgAudit 					= $overall['avg_audit'];
		$pagedata['overallScore'] 	= $overall['overallScore'];

		$pagedata['confidenceModifier'] = $confidenceModifier;

		$pagedata['avgAudit']					 = $avgAudit;

		$pagedata['levels'] 					= $this->FieldPerformanceLevels_model->getLevels();

		$pagedata['field_performance_score'] 	= $overall['field_performance_score'];

		$pagedata['fps_level']   				= $overall['fps_level'];

		$pagedata['fps_colors']     			= $this->config->item('fps_colors');

		$pagedata['FPS_Score'] = $this->Auditor_Model->get_statements_by_plumber($userid, $rollingavg);

		$pagedata['audit_conducted'] = $this->Auditor_Model->get_audit_complete_count_by_plumber($userid, $rollingavg);

		$system_model	= $this->Systemsettings_Model->getList('row');

		$pagedata['max_audit']	= $system_model['max_possible_score'];

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'select2', 'echarts', 'lightbox'];/* 23/05/2023 */

		$data['content'] 			= $this->load->view('admin/plumber/fieldperformance', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}


	public function DTfieldformancestatus()
	{

		$post 			= $this->input->post();



		$userid 		= $post['id'];


		$rollingavg 				= $this->getRollingAverage();

		$date						= date('Y-m-d', strtotime(date('Y-m-d') . '-' . $rollingavg . ' months'));
		//$rollingDate = date('Y-m-d', strtotime("-{$rollingavg} months"));
		//$cutoffDate  = '2026-04-01';

		// Take the later date (max)
		//$date = ($rollingDate > $cutoffDate) ? $rollingDate : $cutoffDate;

		$total 				    = $this->Auditor_Model->get_fps_statements('count', ['plumber_id' => $userid, 'date' => $date]);

		$results 				= $this->Auditor_Model->get_fps_statements('all', ['plumber_id' => $userid, 'date' => $date] + $post);

		$totalrecord 	= [];

		if ($total > 0) {



			foreach ($results as $result) {

				$fullAddress = array_filter([$result['address'] ?? '', $result['street'] ?? '', $result['city'] ?? '']);

				$totalrecord[] = 	[

					'date' 				=> 	!empty($result['auditcompletedate']) ? date('d-m-Y', strtotime($result['auditcompletedate'])) : '-',

					'coc' 				=> 	$result['coc_id'],

					'audit' 			=> 	$this->config->item('auditstatus')[$result['audit_status']] ?? '-',

					'address' 			=> !empty($fullAddress) ? implode(', ', $fullAddress) : '-',

					'fps' 				=> 	$result['score'],

					'action'			=> 	'

														<a href="javascript:void(0);" onclick="openFPSModal(' . $result['coc_id'] . ')">
															<svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
																<path d="M2 2L11 9.5L2 17"
																	stroke="#10B2EE"
																	stroke-width="3"
																	stroke-linecap="round"
																	stroke-linejoin="round" />
															</svg>
														</a>
														'
				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => $total,

			"recordsFiltered" => $total,

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}

	public function getfpspoints()
	{
		$coc_id      = $this->input->post('coc_id');
		$id			= $this->input->post('id');

		if (empty($coc_id)) {
			echo json_encode([]);
			return;
		}

		$overall = $this->userperformancescore();


		$fps_points = $this->Auditor_Model->get_fps_breakdown_by_coc('row', ['coc_id' => $coc_id, 'plumber_id' => $id]);



		header('Content-Type: application/json');

		echo json_encode($fps_points ?? []);
	}


	public function professionalbonus($id, $pagestatus = '')
	{

		$userid 					= $id;

		$pagedata['id'] 			= $userid;

		$rollingavg 				= $this->getRollingAverage();

		$date						= date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));

		$pagestatus					= ($pagestatus == '2' ? '1' : '0');

		$pagedata['plumberid'] 		= $id;

		$pagedata['userdata']		= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail']);

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['pagestatus'] 	= $pagestatus;

		$pagedata['warning']		= $this->Global_performance_Model->getWarningList('all', ['status' => ['1']]);

		$overall 					= $this->userperformancescore(['user_id' => $id]);

		$pagedata['bonus_score'] 	= $overall['bonus_score'];

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'select2', 'echarts', 'lightbox'];/* 23/05/2023 */

		$data['content'] 			= $this->load->view('admin/plumber/professionalbonus', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}

	public function DTprofessionalbonus()
	{

		$post 			= $this->input->post();


		$userid 		= $post['id'];


		// $rollingavg 				= $this->getRollingAverage();

		// $date						= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));

		unset($post['id']);

		$pss_achivements   		= $this->achievements_model->getData('all', $post);

		$unlocked_achivement    = $this->Professionalbonus_Model->getUserUnlockedAchievements($userid);

		$totalrecord 	= [];

		if (count($pss_achivements) > 0) {

			foreach ($pss_achivements as $result) {

				$isUnlocked = in_array($result['id'], $unlocked_achivement);

				if ($isUnlocked) {
					$score = '+' . $result['score_value'];
				} else {
					$score = "";
				}



				$totalrecord[] = 	[

					'achivement' 		=> 	$result['credit_type'],

					'points' 			=> 	$result['score_value'],

					'achived' 			=> 	$score,
				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => count($pss_achivements),

			"recordsFiltered" => count($pss_achivements),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}

	/** new professional status tab on 22-01-2026 by Ramesh Kumar R*/


	public function coc($id, $pagestatus = '')

	{

		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail']);

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['id'] 			= $id;

		$pagedata['user_details'] 	= $userdata1;

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['history']		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);

		$pagedata['logged']			= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['2']]);

		$pagedata['allocated']		= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4']]);

		$pagedata['nonlogged']		= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['5']]);

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'echarts'];

		$data['content'] 			= $this->load->view('admin/plumber/coc', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}



	public function DTCocStatement()

	{



		$post 			= $this->input->post();



		$user_id = $post['user_id'];





		$totalcount 	= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2', '4', '5', '10'], 'user_id' => $user_id] + $post, ['coclog', 'coclogcompany', 'reseller', 'resellerdetails']);

		$results 		= $this->Coc_Model->getCOCList('all', ['coc_status' => ['2', '4', '5', '10'], 'user_id' => $user_id] + $post, ['coclog', 'coclogcompany', 'reseller', 'resellerdetails']);


		$totalrecord 	= [];

		if (count($results) > 0) {

			$action = '';

			foreach ($results as $result) {

				if ($result['coc_status'] == '5' || $result['coc_status'] == '4') {

					$action = ''; //'<a href="'.base_url().'admin/plumber/index/actioncoc/'.$result['id'].'/'.$user_id.'" data-toggle="tooltip" data-placement="top" title="Edit" disbled><i class="fa fa-pencil-alt"></i></a>';

				} elseif ($result['coc_status'] == '2') {

					$action = '<a href="' . base_url() . 'admin/plumber/index/viewcoc/' . $result['id'] . '/' . $user_id . '" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';
				} elseif ($result['coc_status'] == '7') {

					$action = '';
				}
				$expiryDate = '-';

				if (!in_array($result['coc_status'], ['1', '2', '7']) && !empty($result['allocation_date'])) {

					$allocationDate = $result['allocation_date'];

					$allocatedTimestamp = strtotime($allocationDate . ' +3 years');

					$minExpiryTimestamp = strtotime('2026-03-01');

					if ($allocatedTimestamp < $minExpiryTimestamp) {
						$expiryDate = date('d-m-Y', $minExpiryTimestamp);
					} else {
						$expiryDate = date('d-m-Y', $allocatedTimestamp);
					}
				}




				$cocstatus = isset($this->config->item('cocstatus')[$result['coc_status']]) ? $this->config->item('cocstatus')[$result['coc_status']] : '';

				$coctype = isset($this->config->item('coctype')[$result['type']]) ? $this->config->item('coctype')[$result['type']] : '';

				$purchased = '-';

				if (!empty($result['allocation_date'])) {
					$purchased = date('d-m-Y', strtotime($result['allocation_date']));
				}

				$logdate = '-';
				if (!empty($result['cl_log_date'])) {
					$logdate = date('d-m-Y', strtotime($result['cl_log_date']));
				}

				$totalrecord[] = 	[

					'cocno' 			=> 	$result['id'],

					'cocstatus' 		=> 	$cocstatus,

					'purchased' 		=> $purchased,

					'logdate' 			=> $logdate,

					'coctype' 			=> 	$coctype,

					'customer' 			=> 	$result['cl_name'],

					'address' 			=> 	$result['cl_address'],

					'company' 			=> 	$result['plumbercompany'],

					'reseller' 			=> 	$result['resellername'],

					'expiry_date'  => $expiryDate,

					'action'			=> 	'

																	<div class="table-action">

																		' . $action . '

																	</div>

																'

				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function viewcoc($id, $plumberid = '')

	{

		$this->coclogaction(

			$id,

			['pagetype' => 'view', 'roletype' => $this->config->item('roleadmin'), 'electroniccocreport' => 'admin/plumber/index/electroniccocreport/' . $id . '/' . $plumberid, 'noncompliancereport' => 'admin/plumber/index/noncompliancereport/' . $id . '/' . $plumberid],

			['redirect' => 'admin/plumber/index', 'userid' => $plumberid]

		);
	}



	public function actioncoc($id, $plumberid = '')

	{

		$this->coclogaction(

			$id,

			['pagetype' => 'action', 'roletype' => $this->config->item('roleadmin'), 'electroniccocreport' => 'admin/plumber/index/electroniccocreport/' . $id . '/' . $plumberid, 'noncompliancereport' => 'admin/plumber/index/noncompliancereport/' . $id . '/' . $plumberid],

			['redirect' => 'admin/plumber/index', 'userid' => $plumberid]

		);
	}



	public function electroniccocreport($id, $plumberid = '')

	{

		$userid = $plumberid;

		$this->pdfelectroniccocreport($id, $userid);
	}



	public function noncompliancereport($id, $plumberid = '')

	{

		$userid = $plumberid;

		$this->pdfnoncompliancereport($id, $userid);
	}



	public function audit($id)

	{

		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail']);

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['id'] 			= $id;

		$pagedata['user_details'] 	= $userdata1;

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();



		$pagedata['history']		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);



		$pagedata['loggedcoc']		= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['2']]);




		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'echarts'];

		$data['content'] 			= $this->load->view('admin/plumber/audit', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}



	public function DTAuditStatement()

	{



		$post 			= $this->input->post();

		$userid 		= $post['user_id'];

		$totalcount 	= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'], 'user_id' => $userid, 'noaudit' => ''] + $post, ['coclog', 'auditordetails', 'auditorstatement']);

		$results 		= $this->Coc_Model->getCOCList('all', ['coc_status' => ['2'], 'user_id' => $userid, 'noaudit' => ''] + $post, ['coclog', 'auditordetails', 'auditorstatement']);



		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {

				$auditstatus 	= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';

				$action 		= '<a href="' . base_url() . 'admin/plumber/index/viewaudit/' . $result['id'] . '/' . $userid . '" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';



				$refixdate 			= ($result['ar1_refix_date'] != '') ? '<p class="' . ((date('Y-m-d') > date('Y-m-d', strtotime($result['ar1_refix_date']))) && $result['as_refixcompletedate'] == '' ? "tagline" : "") . '">' . date('d-m-Y', strtotime($result['ar1_refix_date'])) . '</p>' : '';

				$refixcompletedate 	= ($result['as_refixcompletedate'] != '') ? '<p class="successtagline">' . date('d-m-Y', strtotime($result['as_refixcompletedate'])) . '</p>' : '';



				$totalrecord[] 	= 	[

					'cocno' 			=> 	$result['id'],

					'status' 			=> 	$auditstatus,

					'consumer' 			=> 	$result['cl_name'],

					'address' 			=> 	$result['cl_address'],

					'refixdate' 		=> 	$refixdate,

					'refixcompletedate' => 	$refixcompletedate,

					'auditordate' 		=> 	isset($result['audit_allocation_date']) && $result['audit_allocation_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['audit_allocation_date'])) : '',

					'auditor' 			=> 	$result['auditorname'],

					'action'			=> 	'

																	<div class="table-action">

																		' . $action . '

																	</div>

																'

				];
			}
		}



		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function viewaudit($id, $plumberid = '')

	{

		$this->getauditreview($id, ['pagetype' => 'view', 'viewcoc' => 'admin/plumber/index/viewcocaudit/' . $id . '/' . $plumberid, 'auditreport' => 'admin/plumber/index/auditreport/' . $id . '/' . $plumberid, 'roletype' => $this->config->item('roleadmin')], ['redirect' => 'admin/audits/auditstatement/index']);
	}



	public function viewcocaudit($id, $plumberid = '')

	{

		$this->coclogaction(

			$id,

			['pagetype' => 'view', 'roletype' => $this->config->item('roleadmin'), 'electroniccocreport' => 'admin/audits/auditstatement/index/electroniccocreport/' . $id . '/' . $plumberid, 'noncompliancereport' => 'admin/audits/auditstatement/index/noncompliancereport/' . $id . '/' . $plumberid],

			['redirect' => 'admin/audits/auditstatement/index', 'userid' => $plumberid]

		);
	}



	public function auditreport($id, $plumberid = '')

	{

		$this->pdfauditreport($id);
	}



	public function accounts($id)

	{
		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber']);

		$invoicedetails				= $this->Accounts_Model->getInvdeatils('row', ['user_id' => $id, 'inv_types' => ['2', '3', '4']]);

		// echo "<pre>";print_r($invoicedetails);die;

		$pagedata['invoicedetails']	= $invoicedetails;

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['id'] 			= $id;

		$pagedata['user_details'] 	= $userdata1;

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$pagedata['notification'] 	= $this->getNotification();

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];

		$data['content'] 			= $this->load->view('admin/plumber/accounts', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}



	public function triggerrenewal()
	{

		$post 		= $this->input->post();

		$result		= $this->Accounts_Model->getDetails($post['id']);

		$settings 	= $this->Systemsettings_Model->getList('row');

		$userid 	= $post['id'];

		$adminid 	= $this->getUserID();

		$datetime 	= date('Y-m-d H:i:s');

		$fileName 	= base_url() . 'admin/plumber/index/triggerrenewal';

		$log 		= '';

		foreach ($result as $data) {

			$designation 		= $data['designation'];

			$renewal_date1 		= $data['expirydate'];

			if (!empty($renewal_date1)) {
				$rdate = strtotime($renewal_date1);
				$new_date = strtotime('+1 year', $rdate);
				$renewal_date = date('d/m/Y', $new_date);
			} else {
				$renewal_date = '-';
			}


			$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

			$otherfee 	= 	$this->invoiceotherfee($userdata1);

			$result = $this->Renewal_Model->updatedata($userid, $designation, '2', '', '', $otherfee, 'triggerinv_available');

			$invoice_id = $result['invoice_id'];

			$cocorder_id = $result['cocorder_id'];



			$log	.= $userid . '-' . $invoice_id . '-' . !empty($renewal_date1) ? date('d-m-Y', strtotime($renewal_date1)) : '00-00-0000' . PHP_EOL;



			if ($invoice_id) {

				$inid 				= $cocorder_id;

				$inv_id 			= $invoice_id;

				$orders = $this->db->select('inv_id, created_at')->from('invoice')->where('inv_id', $invoice_id)->get()->row_array();
				// $lateamount_result = $this->db->select('cost_value,total_due,vat,discount_percentage,discount_amount,id')->from('coc_orders')->where(['id' => $cocorder_id])->get()->row_array();
				$lateamount_data = $this->db->select('amount')->from('rates')->where(['id' => 10])->get()->row_array();

				$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

				$lateamount = $lateamount_data['amount'];

				$vat_lateamount = round(($lateamount * $settings["vat_percentage"]) / 100, 2);

				$total_lateamount = round($lateamount + $vat_lateamount, 2);

				/** added on 22-06-2026 end */

				$designation 	= $this->config->item('designation2')[$rowData['designation']];

				// $invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();

				$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
				$description_line  	= $desc_line['description'];

				if ($description_line == '') {
					$items['description'] = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
					$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
				}

				if ($renewal_date1 >= $datetime) {

					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 27/12/2022 */
				} else {

					$settings_vatPer = $settings["vat_percentage"];
					$latediscount = 0;
					$vat_lateamount = 0;
					$latesubtotalamount = $lateamount;
					if ($lateamount > 0) {
						$vat_lateamount = ($lateamount / 100) * $settings_vatPer;
					}

					$new_total = $lateamount + $vat_lateamount;
					$late_amt_line 	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '5')->get()->row_array();

					if ($late_amt_line == '') {
						$lineitems['inv_id'] 		= $inv_id;
						$lineitems['type'] 			= '5';
						$lineitems['description'] 	= 'Late Renewal Fee';
						$lineitems['quantity'] 		= '1';
						$lineitems['cost_value'] 	= $lateamount;
						$lineitems['total'] 		= $lateamount;
						$this->db->insert('invoice_line_items', $lineitems);
					}

					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'latesubtotalamount' => $latesubtotalamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $new_total, 'latediscount' => $latediscount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 27/12/2022 */
				}

				$mail_date = !empty($orders['created_at']) ? date("d-m-Y", strtotime($orders['created_at'])) : '-';

				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				$adminnotification = $this->Communication_Model->getList('row', ['id' => '16', 'msgstatus' => '1']);

				if ($adminnotification) {
					$postdata['notification_id']    = '16';
					$postdata['plumber_id']         = $userid;

					$body    = [
						'{Plumbers Name and Surname}'   => $userdata1['name'] . " " . $userdata1['surname'],
						'{invtype}' 					=> $this->config->item('invtype')[2]
					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */

				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '16', 'emailstatus' => '1']);


				if ($notificationdata) {

					$array1 = ['{Plumbers Name and Surname}', '{invtype}'];

					$inv_type = 2;

					$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $this->config->item('invtype')[$inv_type]];


					$body 	= str_replace($array1, $array2, $notificationdata['email_body']);

					$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $cocreport);

					// test

					$this->CC_Model->sentMail('rameshkumar@itflexsolutions.com', $notificationdata['subject'], $body, $cocreport);
					/*** Start - 23/08/2022 ***/

					$this->db->select('*')->from('invoice')->where('inv_id', $invoice_id);
					$invoice_query = $this->db->get();

					if ($invoice_query->num_rows() > 0) {
						$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $userid, 'type' => '1', 'message' => 'Manually generated renewal invoice - ' . $invoice_id]);
					} else {
						$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Manually generated renewal invoice', $invoice_id);
					}
					/*** End ***/
				}


				if ($settings && $settings['otp'] == '1') {

					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '1', 'smsstatus' => '1']);



					if ($smsdata) {

						$sms = $smsdata['sms_body'];

						$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
					}
				}
			}

			$log = [

				'plumber_id' 	=> $userid,

				'admin_id' 		=> $adminid,

				'type' 			=> '1',

				'url' 			=> $fileName,

				'created_at' 	=> $datetime

			];

			$this->db->insert('trigger_renewal_log', $log);
		}

		echo "1";
	}


	public function invoiceotherfee($userdata1)
	{

		$otherfee 		= [];

		$settings 		= $this->Systemsettings_Model->getList('row');

		$designation 	= explode(',', $settings['renewal_card']);



		// if($userdata1['registration_card']=='1' && $settings['renewal_card'] =='1'){

		if ($userdata1['registration_card'] == '1' && in_array($userdata1['designation'], $designation)) {



			$otherfee['cardfee'] = $this->getRates($this->config->item('cardfee'));

			if ($settings['renewal_delivery'] == '1') {

				if ($userdata1['delivery_card'] == '1') {

					$otherfee['deliveryfee'] 	= $this->getRates($this->config->item('postage'));

					$otherfee['deliverycard'] 	= '1';
				} elseif ($userdata1['delivery_card'] == '2') {

					$otherfee['deliveryfee'] 	= $this->getRates($this->config->item('couriour'));

					$otherfee['deliverycard'] 	= '2';
				}
			}
		}

		$specialisations = array_filter(explode(',', $userdata1['specialisations']));

		if ((count($specialisations) > 0) && $settings['renewal_specialization'] == '1') {

			$otherfee['specialisationsfee'] = $this->getRates($this->config->item('specializationfee'));

			$otherfee['specialisationsqty'] = count($specialisations);
		}


		return $otherfee;
	}



	public function DTAccounts()

	{

		$post 			= $this->input->post();

		$userid 		= $post['user_id'];

		$userdata1		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);

		$totalcount 	= $this->Accounts_Model->getList('count', ['user_id' => $userid] + $post);

		$results 		= $this->Accounts_Model->getList('all', ['user_id' => $userid] + $post);

		//print_r($results);exit();

		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {

				$invoicestatus = 	isset($this->config->item('payment_status2')[$result['status']]) ? $this->config->item('payment_status2')[$result['status']] : '';

				//print_r($this->db->last_query());



				if ($result['status'] == '0') {

					$this->session->set_userdata('pay_purchaseorder', $result['inv_id']);



					$action = 	'

									<input type="hidden" id="feeamt" value="' . $result['total_cost'] . '">

									<input type="hidden" id="name" value="' . $userdata1['name'] . '">

									<input type="hidden" id="surname" value="' . $userdata1['surname'] . '">

									<input type="hidden" id="usremail" value="' . $userdata1['email'] . '">

									<a <a href="javascript:void(0);"> <i class="fa fa-credit-card payfastpayment">

									<script>

									$(".payfastpayment").click(function(){

									$("#name_first").val($("#name").val());

									$("#name_last").val($("#surname").val());

									$("#totaldue1").val($("#feeamt").val());

									$("#email_address").val($("#usremail").val());

									$( "#paymentsubmit" ).trigger( "click" );								

									

								});

								</script></i></a>

								';



					$action1 = '<a href="javascript:void(0);" class="regenerateinvoices" data-inv_id="' . $result['inv_id'] . '" data-user_id="' . $result['user_id'] . '"> <i class="fa fa-refresh" style="color: black;font-size:28px;"></i></a>';
				} else {

					$action = 	'';

					$action1 = '';
				}
				if ($result['total_amount'] != '') {
					$totaldue 		= number_format($result['total_amount'] ?? 0, 2, '.', '');
				} else {
					$cost_value 	= number_format($result['cost_value'] ?? 0, 2, '.', '');
					$totaldue 		= ($cost_value -
						(!empty($result['discount_amount']) ? $result['discount_amount'] : 0)
						+ (!empty($result['delivery_cost']) ? $result['delivery_cost'] : 0)
						+ (!empty($result['vat']) ? $result['vat'] : 0));
				}
				if ($result['order_status'] != '0') {
					$order_status 	= $result['orderstatusname'];
				} else {
					$order_status 	= '-';
				}

				$totalrecord[] = 	[

					'description' 	=> 	$result['description'],

					'invoiceno' 	=> 	$result['inv_id'],

					'invoicedate' 	=> 	!empty($result['created_at']) ? date('d-m-Y', strtotime($result['created_at'])) : '-',

					'invoicevalue' 	=> 	number_format($totaldue, 2, '.', ''),

					'invoicestatus' => 	$invoicestatus,
					'paymentdate' => !empty($result['payment_date']) ? date("d-m-Y", strtotime($result['payment_date'])) : '-',/* Added on 18/07/2022*/
					'orderstatus' 	=> 	$order_status,

					'action'	    => 	'

																<div class="col-md-6">

																	<a  href="' . base_url() . 'assets/inv_pdf/' . $result['inv_id'] . '.pdf" target="_blank" ><img src="' . base_url() . 'assets/images/pdf.png" height="50" width="50"></a>								

																	' . (isset($action1) ? $action1 : '') . '

																</div>'

				];
			}
		}





		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function documents($plumberid, $documentsid = '')

	{

		if ($documentsid != '') {

			$result = $this->Documentsletters_Model->getList('row', ['id' => $documentsid]);

			if ($result) {

				$pagedata['result'] = $result;
			} else {

				set_flash_message('error', 'No Record Found.');

				if ($extras['redirect']) redirect($extras['redirect']);

				else redirect('admin/plumber/index');
			}
		}



		if ($this->input->post()) {

			$requestData 	= 	$this->input->post();



			if (isset($requestData['submit']) && $requestData['submit'] == 'Generate Card Letter') {

				$result = $this->Plumber_Model->getList('row', ['id' => $plumberid, 'type' => '3', 'status' => ['1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress']);

				$this->plumberregistrationdocument($result);

				set_flash_message('success', 'Documents Letters created successfully.');

				redirect('admin/plumber/index/documents/' . $plumberid);
			} else {

				$result 	=  $this->Documentsletters_Model->action($requestData);

				if ($result) {

					set_flash_message('success', 'Documents Letters ' . (($result == '') ? 'created' : 'updated') . ' successfully.');

					redirect('admin/plumber/index/documents/' . $plumberid);
				} else {

					set_flash_message('error', 'Try Later.');
				}
			}
		}



		$userdata1	= $this->Plumber_Model->getList('row', ['id' => $plumberid], ['usersdetail', 'usersplumber']);

		$pagedata['user_details'] 	= $userdata1;

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['plumberid'] 		= $plumberid;

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']			= $this->load->view('common/plumber/menu', ['id' => $plumberid, 'checkpermission' => $pagedata['checkpermission']], true);

		$data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'inputmask', 'lightbox']; /* 23/05/2023 */

		$data['content'] = $this->load->view('admin/plumber/documents', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}



	public function DTDocuments()

	{



		$post 		= $this->input->post();

		$totalcount =  $this->Documentsletters_Model->getList('count', $post);

		$results 	=  $this->Documentsletters_Model->getList('all', $post);

		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {



				// $timestamp = strtotime($result['created_at']);

				// $newDate = date('d-F-Y H:i:s', $timestamp);

				$newDate = !empty($result['created_at']) ? date('d-F-Y H:i:s', strtotime($result['created_at'])) : '-';

				$filename = isset($result['file']) ? $result['file'] : '';



				$filepath	= base_url() . 'assets/uploads/plumber/' . $post['plumberid'] . '/';

				$pdfimg 	= base_url() . 'assets/images/pdf.png';

				$docimg 	= base_url() . 'assets/images/docx.png';

				$file 		= '';



				if ($filename != '') {

					$explodefile 	= explode('.', $filename);

					$extfile 		= array_pop($explodefile);

					$imgpath 		= (in_array($extfile, ['pdf', 'tiff'])) ? $pdfimg : ((in_array($extfile, ['docx'])) ? $docimg : $filepath . $filename);

					$file = '<div class="col-md-6"><a data-lightbox="img" href="' . $filepath . $filename . '"><img src="' . $imgpath . '" width="100"></div></a>';/* 23/05/2023 */
				}



				$action = '<div class="table-action"><a href="' . base_url() . 'admin/plumber/index/documents/' . $result['user_id'] . '/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a><a href="' . base_url() . 'admin/plumber/index/Deletefunc/' . $result['user_id'] . '/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash" style="color:red;"></i></a><a href="' . base_url() . 'assets/uploads/plumber/' . $result['file'] . '" download><i class="fa fa-download" style="color:blue;"></i></a></div>';



				$totalrecord[] = 	[

					'description' => 	$result['description'],

					'datetime' 	 => 	$newDate,

					'file' 	 	 => 	$file,

					'action' 	 => 	$action,



				];
			}
		}



		$json = array(

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}



	public function Deletefunc($plumberid, $documentsid = '')

	{



		$result = $this->Documentsletters_Model->deleteid($documentsid);

		if ($result == '1') {

			// $url = FCPATH."assets/uploads/plumber/".$documentsid.".pdf";

			// unlink($url);

			set_flash_message('success', 'Record was Deleted');
		} else {

			set_flash_message('error', 'Error to delete the Record.');
		}



		$this->index();

		redirect('admin/plumber/index/documents/' . $plumberid);
	}



	public function diary($id = '')

	{

		////////////////////// $plumberid,$documentsid=''

		if ($id != '') {

			$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['1', '2']], ['usersdetail']);



			$pagedata['result'] 		= $result;



			$DBcomments = $this->Comment_Model->getList('all', ['user_id' => $id, 'type' => '3', 'status' => ['1', '2']]);

			//echo "<pre>";print_r($DBcomments);die;

			if ($DBcomments) {

				$pagedata['comments']		= $DBcomments;
			} else {

				// set_flash_message('error', 'No comments Found.');

				//redirect('admin/plumber/index'); 

			}
		}



		if ($this->input->post()) {

			$requestData 	= 	$this->input->post();

			$data = $this->Plumber_Model->plumberdiary($requestData);

			//echo "<pre>";print_r($data);die;

			if ($data) $message = 'Comment added successfully.';



			if (isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');



			redirect('admin/plumber/index/diary/' . $requestData['user_id'] . '');
		}





		$pagedata['diarylist'] = $this->diaryactivity(['plumberid' => $id]);

		//print_r($pagedata['diarylist']);die;

		//print_r($this->db->last_query());die;



		$pagedata['user_id']		= $id;

		$pagedata['user_role']		= $this->config->item('roletype');

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['checkpermission'] = $this->checkUserPermission('18', '2');

		$pagedata['menu']				= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker'];

		$data['content'] 			= $this->load->view('admin/plumber/diary', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}



	public function exportcard($id = '')
	{

		$post 						= $this->input->post();



		if ($id == '') $id = $post['id'];
		else $id = $id;



		$data['company'] 			= $this->getCompanyList();

		$data['designation2'] 		= $this->config->item('designation3');

		$data['specialisations'] 	= $this->config->item('specialisations');

		$data['settings'] 			= $this->Systemsettings_Model->getList('row');

		$save 						= FCPATH . 'assets/uploads/temp/Card Export ' . $id . '.pdf';

		$customPaper 				= array(0, 0, 620, 398);





		$data['result'] = $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber', 'company']);



		$notificationdata = 'Card export for plumber ' . $data['result']['registration_no'];

		$body = '';

		$html = $this->load->view('common/card_export', (isset($data) ? $data : ''), true);

		//  echo $html;die;

		$this->pdf->loadHtml($html);

		// $this->pdf->setPaper('A3', 'potrait');

		$this->pdf->setPaper($customPaper);

		$this->pdf->render();

		$output = $this->pdf->output();



		// if(file_exists($save)) unlink($save);

		// $this->pdf->stream('Card export '.$id.'.pdf');die;



		file_put_contents($save, $output);

		$this->CC_Model->sentMail($data['settings']['export_email'], $notificationdata, $body, $save);
		$this->CC_Model->sentMail('seenivasan@itflexians.com', $notificationdata, $body, $save);

		/* 30/08/2022 */
		$diary_comment = 'Card successfully exported to ' . $data['settings']['export_email'] . ' at ' . date('Y-m-d H:i:s');
		$this->CC_Model->diaryactivity(['plumberid' => $id, 'type' => '1', 'message' => $diary_comment]);

		if (file_exists($save)) unlink($save);

		echo "1";
	}



	/*public function regenerateinvoice_old()

    {

        $post = $this->input->post();             



        $inv_id = $post['inv_id'];

        $userid = $post['user_id'];



        $adminid  = $this->getUserID();

        $datetime = date('Y-m-d H:i:s');

        $date     = date('Y-m-d');

        $fileName = base_url() . 'admin/plumber/index/accounts/'.$userid;

        $types    = array(2, 3, 4);



        $request['created_at']   = $datetime;

        $request['invoice_date'] = $date;



        $results = $this->Regenerate_Invoices_Model->getInvoiceList('row', ['id' => $inv_id]);



        if ($results['inv_type'] == '1' && ($results['type'] == '3' || $results['type'] == '4')) {

        	$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);



            $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC');

		} elseif (in_array($results['inv_type'], $types)) {

        	$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);



			$userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

            $otherfee  = $this->invoiceotherfee($userdata1);



            $orders = $this->db->select('cocod.coc_type, cocod.created_at, cocod.quantity, cocod.inv_id')->from('coc_orders as cocod')->where(['cocod.inv_id' => $inv_id])->get()->row_array();



            $rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

            $designation = $this->config->item('designation2')[$rowData['designation']];



            $lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where(['user_id' => $userid, 'inv_id' => $inv_id, 'description' => 'Late Penalty Fee'])->get()->row_array();



			if ($lateamount_result) {

            	$lateamount       = $lateamount_result['cost_value'];

                $total_lateamount = $lateamount_result['total_due'];

                $vat_lateamount   = $lateamount_result['vat'];



                $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount] + $otherfee);

            } else {

            	$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no']] + $otherfee);

           	}

        } elseif ($results['type'] == '5') {

        	$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

            $this->generatepdf($inv_id);

        }



        $log = [

            'plumber_id' => $userid,

            'invoice_id' => $inv_id,

            'admin_id'   => $adminid,

            'url'        => $fileName,

            'created_at' => $datetime,

        ];

        $this->db->insert('regenerateinvoices_log', $log);         

        echo "1";

    }*/

	public function regenerateinvoice()
	{

		$post = $this->input->post();

		$result		= $this->Accounts_Model->getDetails($post['user_id']);

		$settings 	= $this->Systemsettings_Model->getList('row');

		$renewal_date1 		= '';
		foreach ($result as $data) {

			$designation 		= $data['designation'];

			$renewal_date1 		= $data['expirydate'];
		}



		$inv_id = $post['inv_id'];

		$userid = $post['user_id'];



		$adminid  = $this->getUserID();

		$datetime = date('Y-m-d H:i:s');

		$date     = date('Y-m-d');

		$fileName = base_url() . 'admin/plumber/index/accounts/' . $userid;

		$types    = array(2, 3, 4);



		$request['created_at']   = $datetime;

		$request['invoice_date'] = $date;

		// Change description late renewal from renewal Fee by  SKR [27-05-2024]
		$results = $this->Regenerate_Invoices_Model->getInvoiceList('row', ['id' => $inv_id]);

		if ($results['inv_type'] == '4') {
			$request['description'] 	= 'Late Renewal Fee';
		}


		if ($results['inv_type'] == '1' && ($results['type'] == '3' || $results['type'] == '4')) {

			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

			$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['mode' => $this->settings['cpd_mode'], 'discount_text' => 'COC cost ']);/* NEW CPD - 27/12/2022 */
		} elseif (in_array($results['inv_type'], $types)) {

			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

			$userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

			$otherfee  = $this->invoiceotherfee($userdata1);

			//$orders = $this->db->select('cocod.coc_type, cocod.created_at, cocod.quantity, cocod.inv_id')->from('coc_orders as cocod')->where(['cocod.inv_id' => $inv_id])->get()->row_array();

			$rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
			$designation = $this->config->item('designation2')[$rowData['designation']];

			// $lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where(['user_id' => $userid, 'inv_id' => $inv_id, 'description' => 'Late Penalty Fee'])->get()->row_array();
			// $lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where('user_id', $userid)->where('inv_id', $inv_id)->where_in('description', ['Late Penalty Fee', 'Late Renewal Fee'])->get()->row_array();

			/* added on 22-05-2026 */
			$lateamount_result = $this->db->select('cost_value')->from('invoice_line_items')->where(['inv_id' => $inv_id, 'type'   => '5'])->get()->row_array();
			/** added on 22-06-2026 end */

			$invoice_data   = $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();
			if ($results['status'] == '1') {
				$otherfee['sublogo'] = base_url() . "assets/images/paid.png";
			}

			if ($lateamount_result) {
				// $lateamount       = $lateamount_result['cost_value'];
				// $total_lateamount = $lateamount_result['total_due'];
				// $vat_lateamount   = $lateamount_result['vat'];
				$lateamount = $lateamount_result['cost_value'];
				$vat_lateamount = round(($lateamount * $settings["vat_percentage"]) / 100, 2);
				$total_lateamount = round($lateamount + $vat_lateamount, 2);

				$description    = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
				$old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->get()->result_array();

				foreach ($old_result as $result) {
					if ($result['type'] == '1') {
						$description_line   = $result['description'];
						$description = $description_line;
					} else {
						$type   = $this->config->item('otherfee')[$result['type']];
						$otherfee[$type] = $result['cost_value'];
					}
				}

				if ($renewal_date1 >= $datetime) {
					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 27/12/2022 */
				} else {
					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
				}
			} else {
				$description = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
				$old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->get()->result_array();
				foreach ($old_result as $result) {
					if ($result['type'] == '1') {
						$description_line   = $result['description'];
						$description = $description_line;
					} else {
						$type   = $this->config->item('otherfee')[$result['type']];
						$otherfee[$type] = $result['cost_value'];
					}
				}
				$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
			}

			/*$lateamount_data = $this->db->select('amount')->from('rates')->where(['id' => 10])->get()->row_array();

				$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0','1']]);



               	$lateamount = $lateamount_data['amount']; 

				$total_lateamount = $lateamount_result['total_due'];

				$vat_lateamount = $lateamount_result['vat'];				

				$designation =	$this->config->item('designation2')[$rowData['designation']];

				$description = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
                $old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id',$inv_id)->get()->result_array();
                foreach($old_result as $result){
                    if($result['type'] == '1'){
                        $description_line   = $result['description'];
                        $description = $description_line;
                    }else{
                        $type   = $this->config->item('otherfee')[$result['type']];
                        $otherfee[$type] = $result['cost_value'];
                    }
                }
				

				if($renewal_date1 >= $datetime){

                  $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description,'mode'=>$this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $otherfee);

				}

				else{

					$settings_vatPer = $settings["vat_percentage"];

					$latediscount = 0;
					$vat_lateamount = 0;
					$latesubtotalamount = $lateamount;
					if($lateamount > 0) {

						$vat_lateamount = ($lateamount/100)*$settings_vatPer;
						//if($this->settings['cpd_mode'] == '1')
						//{
						//	$reward	= 	$this->Cpdtypesetup_Model->getRewardLevel($userid);
						//	$discount_percentage = $reward['renewal_discount'];

						//	$latediscount = $lateamount * ($discount_percentage / 100);
						//	$latediscount = round($latediscount,2);

						//	$lateamount = $lateamount - $latediscount;	

						//	$vat_lateamount = ($lateamount/100)*$settings_vatPer;

						//	$latesubtotalamount = $lateamount+$latediscount;	
						//}
					}

					$new_total 	= $lateamount+$vat_lateamount;
		            
					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'latesubtotalamount' => $latesubtotalamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $new_total,'latediscount'=>$latediscount,'mode'=>$this->settings['cpd_mode'],'discount_text'=>'Renewal Fee ']+$otherfee);	
				}  */
		} elseif ($results['type'] == '5' || $results['inv_type'] == '6') {
			$request['inv_type'] = '6';
			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

			$cocreport = $this->generatepdf($inv_id);
		}



		$log = [

			'plumber_id' => $userid,

			'invoice_id' => $inv_id,

			'admin_id'   => $adminid,

			'url'        => $fileName,

			'created_at' => $datetime,

		];

		$this->db->insert('regenerateinvoices_log', $log);

		/* 09/10/2024 */
		$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $userid, 'type' => '1', 'message' => 'Invoice regenerated - ' . $inv_id . ' at ' . date('Y-m-d H:i:s')]);

		/* Notification - Start */
		$adminnotification  = $this->Communication_Model->getList('row', ['id' => '32', 'msgstatus' => '1']);
		$notificationdata   = $this->Communication_Model->getList('row', ['id' => '32', 'emailstatus' => '1']);
		$smsdata            = $this->Communication_Model->getList('row', ['id' => '32', 'smsstatus' => '1']);

		$userdata1  =   $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

		if ($adminnotification) {
			$postdata['notification_id']    = '32';
			$postdata['plumber_id']         = $userid;

			$body    = [
				'{Plumbers Name and Surname}'   => $userdata1['name'] . " " . $userdata1['surname'],
				'{invoice no}'                  => $inv_id,
			];

			$postdata['body'] = serialize($body);

			$this->Communication_Model->admin_notification_action($postdata);
		}

		if ($notificationdata) {
			$array1 = ['{Plumbers Name and Surname}', '{invoice no}'];
			$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $inv_id];
			$body   = str_replace($array1, $array2, $notificationdata['email_body']);
			$subject   = str_replace('{invoice no}', $inv_id, $notificationdata['subject']);
			$this->CC_Model->sentMail($userdata1['email'], $subject, $body, $cocreport);
			$this->CC_Model->sentMail('rani@itflexians.com', $subject, $body, $cocreport);
		}
		if ($smsdata) {
			$sms = str_replace(['{invoice no}', '{email address}'], [$inv_id, $userdata1['email']], $smsdata['sms_body']);
			$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
		}
		/* Notification - End */

		echo "1";
	}

	public function generatepdf($inv_id)
	{
		$rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
		$designation = '';
		if ($rowData['designation'] != '')
			$designation = $this->config->item('designation2')[$rowData['designation']];
		$extra_type = (($rowData['usertype'] != '6') ? '2' : '');
		$cocreport   = $this->cocreport($inv_id, 'PDF Invoice Auditor', [
			'description' => $rowData['description'],
			'type'        => $extra_type,
			'logo'        => base_url() . "assets/uploads/auditor/" . $rowData["file2"],
			'sublogo'     => base_url() . "assets/images/unpaid.png",
			'terms'       => "30 Days",
		]);

		return $cocreport;
	}

	/*** Start - 22/02/2023 ***/
	public function registration_invoice()
	{
		$response  	= '0';
		$post 		= $this->input->post();
		$result		= $this->Accounts_Model->getDetails($post['id']);
		$settings 	= $this->Systemsettings_Model->getList('row');
		$userid 	= $post['id'];
		$adminid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$fileName 	= base_url() . 'admin/plumber/index/registration_invoice';

		$log = '';
		foreach ($result as $data) {

			$designation 		= $data['designation'];
			$renewal_date1 		= $data['expirydate'];

			$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

			$otherfee 	= 	$this->invoiceotherfee($userdata1);
			/* 10/05/2023 */
			// if (in_array($designation, ['2', '3', '4'])) { //if ($designation == '4') {
			// 	$otherfee['assessmentfee'] = $this->getRates($this->config->item('assessmentfee'));
			// }

			if (in_array($designation, ['4'])) { //if ($designation == '4') {
				$otherfee['assessmentfee'] = $this->getRates($this->config->item('assessmentfee'));
			}

			if (in_array($designation, ['2', '3'])) {
				$otherfee['adminfee'] = $this->getRates($this->config->item('adminfee'));
			}

			$result = $this->Renewal_Model->updatedata($userid, $designation, '5', '', '', $otherfee);
			$invoice_id = $result['invoice_id'];

			$log	.= $userid . '-' . $invoice_id . '-' . date('d-m-Y') . PHP_EOL;

			if ($invoice_id) {
				$inv_id 			= $invoice_id;

				$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
				$designation 	=	$this->config->item('designation2')[$rowData['designation']];
				$invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();
				$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
				// print_r($desc_line);exit();
				$description_line  	= $desc_line['description'];
				if ($description_line == '') {
					$items['description'] = 'PIRB registration fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
					$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
				}

				$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber', ['description' => 'PIRB registration fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode']] + $otherfee);

				$this->db->select('*')->from('invoice')->where('inv_id', $invoice_id);
				$invoice_query = $this->db->get();

				if ($invoice_query->num_rows() > 0) {
					$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $userid, 'type' => '1', 'message' => 'Manually generated registration invoice - ' . $invoice_id]);
					$response = $invoice_id;
				} else {
					$this->CC_Model->sentMail('azhaguthilip@itflexians.com', 'Manually generated registration invoice', $invoice_id);
					$response = '0';
				}
			}
			$log = [
				'plumber_id' 	=> $userid,
				'admin_id' 		=> $adminid,
				'type' 			=> '1',
				'url' 			=> $fileName,
				'created_at' 	=> $datetime
			];
			$this->db->insert('trigger_renewal_log', $log);
		}
		echo $response;
		exit;
	}
	/*** End ***/


	/* Card - 25/01/2023 */
	public function updateCardImage()
	{
		echo 'hi';
		exit;
		if ($this->input->post()) {
			$postData = $this->input->post();
			$plumberdata 	=  $this->Plumber_Model->update_cardImage($postData);
			echo '1';
			exit;
		} else {
			echo 'failure';
			exit;
		}
	}


	/* 17/02/2023 */
	public function exportcl($id = '')
	{

		//$id 		= '156895';//
		$post 		= $this->input->post();

		if ($id == '') $id = $post['id'];
		else $id = $id;

		$data['company'] 			= $this->getCompanyList();
		$data['designation2'] 		= $this->config->item('designation3');
		$data['specialisations'] 	= $this->config->item('specialisations');
		$data['titlesign'] 			= $this->config->item('titlesign');
		$data['settings'] 			= $this->Systemsettings_Model->getList('row');
		$save 						= FCPATH . 'assets/uploads/plumber/' . $id . '/Confirmation_Letter_Export_' . $id . '.pdf';

		$path = 'assets/uploads/plumber/' . $id . '/Confirmation_Letter_Export_' . $id . '.pdf';

		//echo $save;exit;
		$customPaper 				= array(0, 0, 610, 1000);


		$data['result'] = $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber', 'company']);
		//$data['card'] 				= $this->load->view('common/card_export', (isset($data) ? $data : ''), true);

		$notificationdata = 'Confirmation Letter Export for plumber ' . $data['result']['registration_no'];
		$body = '';
		$html = $this->load->view('pdf/confirmationletter', (isset($data) ? $data : ''), true);
		//echo $html;//exit;

		if (file_exists($save)) unlink($save);

		$this->pdf->loadHtml($html);
		$this->pdf->setPaper($customPaper);
		$this->pdf->render();
		$output = $this->pdf->output();
		file_put_contents($save, $output);

		//$this->CC_Model->sentMail($data['settings']['export_email'], $notificationdata, $body, $save);
		$diary_comment = 'Confirmation Letter successfully exported to ' . $data['settings']['export_email'] . ' at ' . date('Y-m-d H:i:s');
		$this->CC_Model->diaryactivity(['plumberid' => $id, 'type' => '1', 'message' => $diary_comment]);
		echo $path;

		/*$dompdf = new Dompdf();
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		$output = $dompdf->output();
		file_put_contents($save, $output);*/

		// echo $html;exit;
		/*$this->pdf->loadHtml($html);
		// $this->pdf->setPaper('A3', 'potrait');
		$this->pdf->setPaper($customPaper);
		$this->pdf->render();
		$output = $this->pdf->output();
		
		// if(file_exists($save)) unlink($save);
		// $this->pdf->stream('Card export '.$id.'.pdf');die;

		file_put_contents($save, $output);
		//$this->CC_Model->sentMail($data['settings']['export_email'], $notificationdata, $body, $save);
		$diary_comment = 'Confirmation Letter successfully exported to '.$data['settings']['export_email'].' at '.date('Y-m-d H:i:s');
		$this->CC_Model->diaryactivity(['plumberid' => $id, 'type' => '1', 'message' => $diary_comment]);
		if(file_exists($save)) unlink($save);
		echo "1";	*/
	}

	public function generateApplicationPdf($userid, $requestData = [])
		{
			if (!isset($this->Plumber_Model)) {
				$this->load->model('Plumber_Model');
			}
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

		public function buildRegistrationOtherFee($requestData)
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
}
