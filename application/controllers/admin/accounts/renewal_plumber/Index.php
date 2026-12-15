<?php

defined('BASEPATH') or exit('No direct script access allowed');



require_once APPPATH . 'libraries/dompdf/autoload.inc.php';

use Dompdf\Dompdf;



class Index extends CC_Controller

{



	public function __construct()

	{

		parent::__construct();

		$this->load->model('Renewal_Model');

		$this->load->model('Plumber_Model');

		$this->load->model('Coc_Model');

		$this->load->model('Communication_Model');

		$this->load->model('Systemsettings_Model');
	}



	// public function index($pagestatus = '', $id = '')

	// {
	// 	$adminid  = $this->getUserID();

	// 	$this->checkUserPermission('22', '1');



	// 	if ($id != '') {

	// 		$this->checkUserPermission('22', '2', '1');



	// 		$result = $this->Renewal_Model->getList('row', ['id' => $id, 'status' => ['0', '1']]);



	// 		if ($result) {

	// 			$pagedata['result'] = $result;
	// 		} else {

	// 			set_flash_message('error', 'No Record Found.');

	// 			redirect('admin/accounts/Accounts/');
	// 		}
	// 	}



	// 	if ($this->input->post()) {

	// 		$this->checkUserPermission('22', '2', '1');



	// 		$requestData 	= $this->input->post();

	// 		$jsValidate = isset($requestData['type']) ? $requestData['type'] : '';

	// 		if (isset($requestData['internal_inv']) && $requestData['internal_inv']) {

	// 			$data = $this->Plumber_Model->plumberRenewalUpdate($requestData);

	// 			if ($data) {

	// 				set_flash_message('success', 'Internal Inv Number updated successfully.');
	// 			} else {

	// 				set_flash_message('error', 'Try Later.');
	// 			}

	// 			redirect('admin/accounts/renewal_plumber/index');
	// 		}



	// 		$plumberdata = $this->bindplumberData($requestData['user_id'], $requestData['payment_date']);



	// 		$requestData['status']	= '1';

	// 		$requestData['expirystatus']	= '0';

	// 		$requestData['payment_at'] = date("Y-m-d");

	// 		$id	= $requestData['editid'];

	// 		// $data 	=  $this->Auditor_Model->action2($requestData);



	// 		$data 	=  $this->Plumber_Model->plumberRenewalUpdate(array_merge($requestData, $plumberdata));

	// 		if ($data) $message = 'Records ' . (($id == '') ? 'created' : 'updated') . ' successfully.';



	// 		if (isset($data)) {
	// 			// print_r($data);exit();

	// 			// if ($jsValidate != '') {
	// 			// 	$return = 1;

	// 			// 	echo $return;
	// 			// 	exit;
	// 			// } else {
	// 			// 	set_flash_message('success', $message);
	// 			// }

	// 			$this->generaterenewalpdf($id);

	// 			if($jsValidate!='')
	// 				$return = 1;
	// 			else
	// 				set_flash_message('success', $message);				

	// 			$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $requestData['user_id'], 'type' => '1', 'message' => "Invoice " . $id . " - Paid"]);


	// 			$invtype 		= $this->config->item('invtype');

	// 			$invoicedata 	= $this->db->select('*')->from('invoice')->where(['inv_id' => $id])->get()->row_array();

	// 			$userdata		= $this->Plumber_Model->getList('row', ['id' => $invoicedata['user_id']], ['users', 'usersdetail']);

	// 			$settingsdetail = $this->Systemsettings_Model->getList('row');

	// 			/* NEW DESIGN - Admin Notification - 09/11/2023 */
	// 			$adminnotification = $this->Communication_Model->getList('row', ['id' => '15', 'msgstatus' => '1']);

	// 			if ($adminnotification) {
	// 				$postdata['notification_id']    = '15';
	// 				$postdata['plumber_id']         = $id;

	// 				$body    = [
	// 					'{Plumbers Name and Surname}' => ($userdata['name'] . ' ' . $userdata['surname']),
	// 					'{payment recieved for}'      => $invoicedata['description']

	// 				];

	// 				$postdata['body'] = serialize($body);

	// 				$this->Communication_Model->admin_notification_action($postdata);
	// 			}
	// 			/* NEW DESIGN - Admin Notification - End */



	// 			$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '15', 'emailstatus' => '1']);



	// 			if ($notificationdata) {

	// 				$paid_invoice = $pdf_path = FCPATH . "assets/inv_pdf/" . $id . ".pdf";

	// 				$body 	= str_replace(['{Plumbers Name and Surname}', '{payment recieved for}'], [$userdata['name'] . ' ' . $userdata['surname'], $invoicedata['description']], $notificationdata['email_body']);

	// 				//$this->CC_Model->sentMail($userdata['email'], $notificationdata['subject'], $body);

	// 				$this->CC_Model->sentMail($userdata['email'], $notificationdata['subject'], $body, $paid_invoice);
	// 			}



	// 			if ($settingsdetail && $settingsdetail['otp'] == '1') {

	// 				$smsdata 	= $this->Communication_Model->getList('row', ['id' => '15', 'smsstatus' => '1']);



	// 				if ($smsdata) {

	// 					$sms = str_replace(['{payment recieved for}', $invoicedata['description'], $smsdata['sms_body']]);

	// 					$this->sms(['no' => $userdata['mobile_phone'], 'msg' => $sms]);
	// 				}
	// 			}


	// 			/* NEW DESIGN - Admin Notification - 09/11/2023 */
	// 			$adminnotification = $this->Communication_Model->getList('row', ['id' => '16', 'msgstatus' => '1']);

	// 			if ($adminnotification) {
	// 				$postdata['notification_id']    = '16';
	// 				$postdata['plumber_id']         = $id;

	// 				$body    = [
	// 					'{Plumbers Name and Surname}' => ($userdata['name'] . ' ' . $userdata['surname']),
	// 					'{invocie type}'      		  => $invtype[$invoicedata['inv_type']]

	// 				];

	// 				$postdata['body'] = serialize($body);

	// 				$this->Communication_Model->admin_notification_action($postdata);
	// 			}
	// 			/* NEW DESIGN - Admin Notification - End */

	// 			$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '16', 'emailstatus' => '1']);



	// 			if ($notificationdata) {

	// 				$body 	= str_replace(['{Plumbers Name and Surname}', '{invocie type}'], [$userdata['name'] . ' ' . $userdata['surname'], $invtype[$invoicedata['inv_type']]], $notificationdata['email_body']);

	// 				$this->CC_Model->sentMail($userdata['email'], $notificationdata['subject'], $body);

	// 				$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $notificationdata['subject'], $body);
	// 			}



	// 			if ($settingsdetail && $settingsdetail['otp'] == '1') {

	// 				$smsdata 	= $this->Communication_Model->getList('row', ['id' => '16', 'smsstatus' => '1']);



	// 				if ($smsdata) {

	// 					$sms = str_replace(['{invocie type}', $invtype[$invoicedata['inv_type']], $smsdata['sms_body']]);
	// 					$this->sms(['no' => $userdata['mobile_phone'], 'msg' => $sms]);
	// 				}
	// 			}



	// 			// $this->CC_Model->sentMail('balasankar@itflexsolutions.com', 'Admin After payment', 'Admin is successfully updated payment Admin After payment'.$id);



	// 			$adminid 	= $this->getUserID();

	// 			$fileName 	= base_url() . 'admin/accounts/renewal_plumber/index';

	// 			$datetime 	= date('Y-m-d H:i:s');

	// 			$log = [

	// 				'plumber_id'      => $requestData['user_id'],

	// 				'admin_id'        => $adminid,

	// 				'inv_id'          => $id,

	// 				'type'            => '1',

	// 				'old_expiry_date' => (($plumberdata['old_expirydate'] != NULL) || ($plumberdata['old_expirydate'] != '')) ? $plumberdata['old_expirydate'] : '0000-00-00',

	// 				'expiry_date'     => $plumberdata['nextrenewaldate'],

	// 				'old_status'      => $plumberdata['old_plumberstatus'],

	// 				'status'          => $plumberdata['plumberstatus'],

	// 				'url'             => $fileName,

	// 				'created_at'      => $datetime,

	// 			];

	// 			$this->db->insert('renewal_payments_log', $log);
	// 		} else {
	// 			if ($jsValidate != '')
	// 				$return = 0;
	// 			else
	// 				set_flash_message('error', 'Try Later.');
	// 		}
	// 		if($jsValidate!=''){
	// 			echo $return;exit;
	// 		}
	// 		else
	// 			redirect('admin/accounts/renewal_plumber/index'); 

	// 		// if ($jsValidate == '') {
	// 		// 	redirect('admin/accounts/renewal_plumber/index');
	// 		// }
	// 	}



	// 	$pagedata['notification'] 			= $this->getNotification();

	// 	$pagedata['provincelist'] 			= $this->getProvinceList();

	// 	$pagedata['checkpermission'] 		= $this->checkUserPermission('22', '2');

	// 	$pagedata['msggrp'] 				= $this->config->item('messagegroup');

	// 	$data['plugins']					= ['datatables', 'datepicker', 'datatablesresponsive', 'sweetalert', 'validation'];

	// 	$data['content'] 					= $this->load->view('admin/accounts/renewal_plumber/index', (isset($pagedata) ? $pagedata : ''), true);

	// 	$this->layout2($data);
	// }

	public function index($pagestatus = '', $id = '')

	{
		$adminid  = $this->getUserID();

		$this->checkUserPermission('22', '1');



		if ($id != '') {

			$this->checkUserPermission('22', '2', '1');



			$result = $this->Renewal_Model->getList('row', ['id' => $id, 'status' => ['0', '1']]);



			if ($result) {

				$pagedata['result'] = $result;
			} else {

				set_flash_message('error', 'No Record Found.');

				redirect('admin/accounts/Accounts/');
			}
		}



		if ($this->input->post()) {

			$this->checkUserPermission('22', '2', '1');



			$requestData 	= $this->input->post();

			$this->CC_Model->sentMail(
				'giridharan@itflexians.com',
				'PAYMENT DEBUG START',
				'<pre>' . print_r($requestData, true) . '</pre>'
			);

			$jsValidate = isset($requestData['type']) ? $requestData['type'] : '';

			if (isset($requestData['internal_inv']) && $requestData['internal_inv']) {

				$data = $this->Plumber_Model->plumberRenewalUpdate($requestData);

				$this->CC_Model->sentMail(
					'giridharan@itflexians.com',
					'Internal Invoice Update',
					'<pre>' . print_r($data, true) . '</pre>'
				);

				if ($data) {

					set_flash_message('success', 'Internal Inv Number updated successfully.');
				} else {

					set_flash_message('error', 'Try Later.');
				}

				redirect('admin/accounts/renewal_plumber/index');
			}



			$plumberdata = $this->bindplumberData($requestData['user_id'], $requestData['payment_date']);



			$requestData['status']	= '1';

			$requestData['expirystatus']	= '0';

			$requestData['payment_at'] = date("Y-m-d");

			$id	= $requestData['editid'];

			// $data 	=  $this->Auditor_Model->action2($requestData);



			$data 	=  $this->Plumber_Model->plumberRenewalUpdate(array_merge($requestData, $plumberdata));

			$this->CC_Model->sentMail(
				'giridharan@itflexians.com',
				'Renewal Update Result',
				'<pre>' . print_r($data, true) . '</pre>'
			);

			if ($data) $message = 'Records ' . (($id == '') ? 'created' : 'updated') . ' successfully.';



			if (isset($data)) {
				// print_r($data);exit();

				// if ($jsValidate != '') {
				// 	$return = 1;

				// 	echo $return;
				// 	exit;
				// } else {
				// 	set_flash_message('success', $message);
				// }

				$this->generaterenewalpdf($id);

				$this->CC_Model->sentMail(
					'giridharan@itflexians.com',
					'PDF GENERATED',
					'PDF generated successfully for Invoice ID : ' . $id
				);

				if ($jsValidate != '')
					$return = 1;
				else
					set_flash_message('success', $message);

				$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $requestData['user_id'], 'type' => '1', 'message' => "Invoice " . $id . " - Paid"]);


				$invtype 		= $this->config->item('invtype');

				$invoicedata 	= $this->db->select('*')->from('invoice')->where(['inv_id' => $id])->get()->row_array();

				$userdata		= $this->Plumber_Model->getList('row', ['id' => $invoicedata['user_id']], ['users', 'usersdetail']);

				$settingsdetail = $this->Systemsettings_Model->getList('row');

				$this->CC_Model->sentMail(
					'giridharan@itflexians.com',
					'Before Customer Mail',
					'Going to send mail to : ' . $userdata['email']
				);

				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				$adminnotification = $this->Communication_Model->getList('row', ['id' => '15', 'msgstatus' => '1']);

				if ($adminnotification) {
					$postdata['notification_id']    = '15';
					$postdata['plumber_id']         = $id;

					$body    = [
						'{Plumbers Name and Surname}' => ($userdata['name'] . ' ' . $userdata['surname']),
						'{payment recieved for}'      => $invoicedata['description']

					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */



				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '15', 'emailstatus' => '1']);



				if ($notificationdata) {

					$paid_invoice = $pdf_path = FCPATH . "assets/inv_pdf/" . $id . ".pdf";

					$body 	= str_replace(['{Plumbers Name and Surname}', '{payment recieved for}'], [$userdata['name'] . ' ' . $userdata['surname'], $invoicedata['description']], $notificationdata['email_body']);

					//$this->CC_Model->sentMail($userdata['email'], $notificationdata['subject'], $body);

					$this->CC_Model->sentMail($userdata['email'], $notificationdata['subject'], $body, $paid_invoice);

					$this->CC_Model->sentMail(
						'giridharan@itflexians.com',
						'After Customer Mail',
						'Customer mail completed successfully'
					);
				}



				if ($settingsdetail && $settingsdetail['otp'] == '1') {

					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '15', 'smsstatus' => '1']);



					if ($smsdata) {

					$this->CC_Model->sentMail(
                            'giridharan@itflexians.com',
                            'Before SMS',
                            'Sending SMS to : ' . $userdata['mobile_phone']
                        );


						$sms = str_replace(['{payment recieved for}', $invoicedata['description'], $smsdata['sms_body']]);

						$this->sms(['no' => $userdata['mobile_phone'], 'msg' => $sms]);

						   $this->CC_Model->sentMail(
                            'giridharan@itflexians.com',
                            'After SMS',
                            'SMS sent successfully'
                        );
					}
				}


				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				$adminnotification = $this->Communication_Model->getList('row', ['id' => '16', 'msgstatus' => '1']);

				if ($adminnotification) {
					$postdata['notification_id']    = '16';
					$postdata['plumber_id']         = $id;

					$body    = [
						'{Plumbers Name and Surname}' => ($userdata['name'] . ' ' . $userdata['surname']),
						'{invocie type}'      		  => $invtype[$invoicedata['inv_type']]

					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */

				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '16', 'emailstatus' => '1']);



				if ($notificationdata) {

					$body 	= str_replace(['{Plumbers Name and Surname}', '{invocie type}'], [$userdata['name'] . ' ' . $userdata['surname'], $invtype[$invoicedata['inv_type']]], $notificationdata['email_body']);

					$this->CC_Model->sentMail($userdata['email'], $notificationdata['subject'], $body);

					$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $notificationdata['subject'], $body);
				}



				if ($settingsdetail && $settingsdetail['otp'] == '1') {

					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '16', 'smsstatus' => '1']);



					if ($smsdata) {

						$sms = str_replace(['{invocie type}', $invtype[$invoicedata['inv_type']], $smsdata['sms_body']]);
						$this->sms(['no' => $userdata['mobile_phone'], 'msg' => $sms]);
					}
				}



				// $this->CC_Model->sentMail('balasankar@itflexsolutions.com', 'Admin After payment', 'Admin is successfully updated payment Admin After payment'.$id);



				$adminid 	= $this->getUserID();

				$fileName 	= base_url() . 'admin/accounts/renewal_plumber/index';

				$datetime 	= date('Y-m-d H:i:s');

				$log = [

					'plumber_id'      => $requestData['user_id'],

					'admin_id'        => $adminid,

					'inv_id'          => $id,

					'type'            => '1',

					'old_expiry_date' => (($plumberdata['old_expirydate'] != NULL) || ($plumberdata['old_expirydate'] != '')) ? $plumberdata['old_expirydate'] : '0000-00-00',

					'expiry_date'     => $plumberdata['nextrenewaldate'],

					'old_status'      => $plumberdata['old_plumberstatus'],

					'status'          => $plumberdata['plumberstatus'],

					'url'             => $fileName,

					'created_at'      => $datetime,

				];

				$this->db->insert('renewal_payments_log', $log);

				  $this->CC_Model->sentMail(
                    'giridharan@itflexians.com',
                    'FINAL AJAX RETURN',
                    'Return Value : ' . $return
                );
			} else {
				if ($jsValidate != '')
					$return = 0;
				else
					set_flash_message('error', 'Try Later.');
			}
			if ($jsValidate != '') {
				echo $return;
				exit;
			} else
				redirect('admin/accounts/renewal_plumber/index');

			// if ($jsValidate == '') {
			// 	redirect('admin/accounts/renewal_plumber/index');
			// }
		}



		$pagedata['notification'] 			= $this->getNotification();

		$pagedata['provincelist'] 			= $this->getProvinceList();

		$pagedata['checkpermission'] 		= $this->checkUserPermission('22', '2');

		$pagedata['msggrp'] 				= $this->config->item('messagegroup');

		$data['plugins']					= ['datatables', 'datepicker', 'datatablesresponsive', 'sweetalert', 'validation'];

		$data['content'] 					= $this->load->view('admin/accounts/renewal_plumber/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);
	}

	

	public function DTAccounts()

	{

		$post 			= $this->input->post();

		$post['status'] = '1';

		$totalcount 	= $this->Renewal_Model->getList('count', $post);

		$results 		= $this->Renewal_Model->getList('all', $post);

		$checkpermission	=	$this->checkUserPermission('22', '2');

		// echo json_encode($totalcount); die;

		$totalrecord 	= [];

		if (count($results) > 0) {

			foreach ($results as $result) {

				$originalDate = $result['created_at'];

				$currentdate = date("d-m-Y H:i:s");

				$lastyeardate = date("d-m-Y H:i:s", strtotime('-1 year', strtotime($currentdate)));

				$newDate = date("d-m-Y H:i:s", strtotime($originalDate));



				if ($result['status'] == '1') {

					$status       = "Paid";

					$payment_date = ($result['payment_date']) ? date("d-m-Y", strtotime($result['payment_date'])) : '-';

					$internal_inv = ($result['internal_inv']) ? $result['internal_inv'] : '<form class="form" method="post" id="form_' . $result['inv_id'] . '" data-inv="' . $result['inv_id'] . '"><div class="table-action"><input type="text" name="internal_inv" autocomplete="off" placeholder="Internal Inv Number" required><input type="hidden" name="editid" value="' . $result['inv_id'] . '"><input type="hidden" name="user_id" value="' . $result['user_id'] . '"><input type="button" value="Update"></i></div></form>';
				} else {

					if (strtotime(date("d-m-Y", strtotime($originalDate))) >= strtotime(date("d-m-Y", strtotime($lastyeardate)))) {

						$is_limits = false;
						if ($result['limits'] != '') {
							if (in_array('1', array_map('trim', explode(',', $result['limits'])))) {
								$is_limits = true;
							}
						}

						$payment_date = ($result['payment_date']) ? date("d-m-Y", strtotime($result['payment_date'])) : ((!$is_limits) ? ('<input type="button" value="Set Date" id="paymentbtn" data-payment_id="' . $result['inv_id'] . '" data-payment_user_id="' . $result['user_id'] . '">') : 'Renewal Restricted!');

						$internal_inv = ($result['internal_inv']) ? $result['internal_inv'] : '<form class="form" method="post" id="form_' . $result['inv_id'] . '" data-inv="' . $result['inv_id'] . '"><div class="table-action"><input type="text" name="internal_inv" autocomplete="off" placeholder="Internal Inv Number" required><input type="hidden" name="editid" value="' . $result['inv_id'] . '"><input type="hidden" name="user_id" value="' . $result['user_id'] . '"><input type="button" value="Update"></i></div></form>';
					} else {

						$payment_date = ($result['payment_date']) ? date("d-m-Y", strtotime($result['payment_date'])) : '~';

						$internal_inv = ($result['internal_inv']) ? $result['internal_inv'] : '~';
					}

					$status = "Unpaid";



					/*if($result['userstatus'] == '1'){

						

						if($checkpermission){



							$internal_inv = '<div class="table-action"><a href="'.base_url().'admin/accounts/renewal_plumber/Index/Deletefunc/'.$result['inv_id'].'" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a></div>';

						}else{

							$internal_inv = '';

						}						

					}

					*/
				}



				if ($checkpermission) {

					$internal_inv = $internal_inv;

					$payment_date = $payment_date;
				} else {

					$internal_inv = '';

					$payment_date = '';
				}
				// print_r($result);exit();
				if ($result['total_amount']) {
					$amt = $result['total_amount'];
				} elseif ($result['cost_value'] != '') {
					// if ($result['inv_id'] =='3308') {
					// 	print_r($result);exit();
					// }
					$totaldue 	= ($result['cost_value'] - $result['discount_amount'] + $result['total_vat']);
					$amt = $this->config->item('currency') . ' ' . $totaldue;
				} else {

					$amt = $result['cost_value'];
				}



				$totalrecord[] = 	[

					'inv_id' 		=> 	$result['inv_id'],

					'created_at'    =>  $newDate,

					'name' 		    => 	$result['name'] . ' ' . $result['surname'],

					'registration_no' => $result['registration_no'],

					'description'   =>  $result['description'],

					'total_cost'    => 	$amt,

					'action'	    => 	'



					<div class="col-md-6">
					<a  href="' .base_url().'assets/inv_pdf/'.$result['inv_id'].'.pdf?q=' . time() . '"  target="_blank">
						<img src="' . base_url() . 'assets/images/pdf.png" height="50" width="50">
					</a>' . (($status == "Unpaid") ? ('
					<a href="javascript:void(0);" class="removeinvoices" data-inv_id="' . $result['inv_id'] . '" data-user_id="' . $result['user_id'] . '"> 
						<i class="fas fa-times" style="color: black;font-size:20px;"></i>
					</a>') : '') . '
					</div>
					',

					'status'    		=> 	$status,

					'payment_date'   	=> $payment_date,

					'internal_inv' 		=> 	$internal_inv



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



	public function Deletefunc($id)

	{

		$result = $this->Renewal_Model->deleteid($id);

		if ($result == '1') {

			$url = FCPATH . "assets/inv_pdf/" . $id . ".pdf";

			unlink($url);

			set_flash_message('success', 'Record was Deleted');
		} else {

			set_flash_message('error', 'Error to delete the Record.');
		}



		$this->index();

		redirect('admin/accounts/renewal_plumber/Index/');
	}



	public function bindplumberData($id, $payment_date)
	{

		/* Hide on 15/072022 */
		// Update plumbers CPD_Cycle	        	

		/*$this->db->set('cpd_cycle', '`cpd_cycle`+ 1', false);

		$this->db->where_in('cpd_cycle', ['0', '1']);

		$this->db->where('user_id', $id);

		$this->db->update('cpd_activity_form');*/



		$plumberdata 	= $this->getUserDetails($id);

		$dbexpirydate 	= $plumberdata['expirydate'];

		$current_date 	= date('Y-m-d H:i:s');



		// $settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();

		$settingsCPD = $this->db->select('*')->from('settings_cpd')->where_in('id', ['1', '2', '3'])->get()->result_array();



		$designationDB 	= $this->config->item('designation2')[$plumberdata['designation']];



		if ($designationDB == 'Learner Plumber') {

			$designation = 'learner';
		} elseif ($designationDB == 'Technical Assistant Practitioner') {

			$designation = 'assistant';
		} elseif ($designationDB == 'Technical Operator Practitioner') {

			$designation = 'operating';
		} elseif ($designationDB == 'Licensed Plumber') {

			$designation = 'licensed';
		} elseif ($designationDB == 'Registered Plumber') { //Qualified Plumber

			$designation = 'qualified';
		} elseif ($designationDB == 'Master Plumber') {

			$designation = 'master';
		}



		$totalDB = array_sum(array_column($settingsCPD, $designation));



		$developmentalpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $plumberdata['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $plumberdata['expirydate']]);



		$individualpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $plumberdata['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $plumberdata['expirydate']]);



		$workbasedpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $plumberdata['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $plumberdata['expirydate']]);





		$developmental = (count($developmentalpts) > 0) ? array_sum(array_column($developmentalpts, 'points')) : 0;

		$individual    = (count($individualpts) > 0) ? array_sum(array_column($individualpts, 'points')) : 0;

		$workbased     = (count($workbasedpts) > 0) ? array_sum(array_column($workbasedpts, 'points')) : 0;



		$total = $developmental + $individual + $workbased;



		$difference = $totalDB - $total;



		$plumberstatus = ($difference > 0) ? '2' : '1';


		/* 15.07.2022 */
		//$this->CC_Model->diaryactivity(['plumberid' => $id, 'type' => '5', 'message' => "Set status to " . $this->config->item('plumberstatus')[$plumberstatus] . " Achieved: " . $total . " / " . $totalDB]);



		$date1 = new DateTime($dbexpirydate);

		$date2 = new DateTime($payment_date);

		$interval = $date1->diff($date2);

		$diff = $interval->y;



		/*if ($diff > 1) {

		    $futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($payment_date)));

		    $futureDate = date('Y', strtotime('+1 year', strtotime($payment_date)));

		    $futureDate = $futureDate . "-" . date('m-d', strtotime($dbexpirydate));

		} elseif ($diff <= 1) {

		    $futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($dbexpirydate)));

		}*/

		/*** Start - 14/07/2022 ***/

		/*$plus90days = date('Y-m-d H:i:s', strtotime('+90 days', strtotime($payment_date)));
		if($futureDate<=$plus90days)
		{
		    $futureDate = date('Y', strtotime('+1 year', strtotime($futureDate)));
		    $futureDate = $futureDate . "-" . date('m-d', strtotime($dbexpirydate));
		}*/
		/*** End ***/

		/*** Start - 21/07/2022 ***/
		$plus90days = date('Y-m-d H:i:s', strtotime('+90 days', strtotime($current_date)));

		$plus120days = date('Y-m-d H:i:s', strtotime('+120 days', strtotime($current_date))); /* 20/07/2023 */

		$futureDate  = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($dbexpirydate)));

		while ($futureDate <= $plus120days) { /* 20/07/2023 */
			$futureDate  = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($futureDate)));
		}
		/*** End ***/



		// if (strtotime(date('Y-m-d', strtotime($current_date))) >= strtotime(date('Y-m-d', strtotime($dbexpirydate)))) {

		// 	$futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($dbexpirydate)) );

		// }else{

		// 	$futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($current_date)) );

		// }



		$data = [

			'old_expirydate' 	=> $plumberdata['expirydate'],

			'old_plumberstatus' => $plumberdata['user_status'],

			'plumberstatus' 	=> $plumberstatus,

			'nextrenewaldate' 	=> $futureDate

		];



		return $data;
	}
}
