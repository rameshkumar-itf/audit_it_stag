<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Cron extends CC_Controller
{



	public function __construct()

	{

		parent::__construct();

		$this->load->model('Cron_Model');

		$this->load->model('Cpdtypesetup_Model');

		$this->load->model('Plumber_Model');

		$this->load->model('Renewal_Model');

		$this->load->model('Coc_Model');

		$this->load->model('Auditor_Model');

		$this->load->model('Systemsettings_Model');

		$this->load->model('Communication_Model');

		$this->load->model('CC_Model');

		$this->load->model('Users_Model');

		$this->load->model('professionalbonus_model');
	}



	public function rate()

	{

		$fileName 	= base_url() . 'common/cron/rate';

		$starttime 	= date('Y-m-d H:i:s');



		$data	=	$this->Cron_Model->display_records();



		foreach ($data as $key => $value) {



			$id = $value->id;

			if ($value->futuredate != '' and !empty($value->futuredate)) {

				$current_date 	= 	strtotime(date('Y-m-d'));

				$futuredate		=	strtotime($value->futuredate);



				if ($current_date == $futuredate) $this->Cron_Model->updaterecords($id, $value->futuredate, $value->futureammount);
			}
		}



		$endtime = date('Y-m-d H:i:s');



		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function cpdtype()
	{



		$fileName 	= base_url() . 'common/cron/cpdtype';

		$starttime 	= date('Y-m-d H:i:s');



		$this->Cpdtypesetup_Model->getCronDate();



		$endtime = date('Y-m-d H:i:s');



		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function cpdtypemonthly()
	{



		$plumberemails = '';

		$fileName 	= base_url() . 'common/cron/cpdtypemonthly';

		$starttime 	= date('Y-m-d H:i:s');



		/*** Start - 20/07/2022 ***/
		//$currentDate 		= date('m-d-Y');
		$currentDate 		= date('d-m-Y');
		/*** End ***/

		$currentMonth 		= date('m');

		$lastMonth 			= date('m', strtotime($currentMonth . ' -1'));



		$settingsplumberDetails = [];

		$cpdTable 				= '';

		$total 					= '';

		$totalDB 				= '';



		$this->db->select('t1.id as t1id, t1.name_surname, t2.id as plumberid, t3.designation, t2.renewal_date, t2.expirydate, t4.mobile_phone, t2.email');

		// $this->db->select('group_concat(concat_ws("@@@", t1.user_id, t1.name_surname,t1.cpd_stream,t1.points) separator "@-@") as cpddata');

		$this->db->from('users t2');

		$this->db->join('users_plumber t3', 't3.user_id=t2.id', 'left');

		$this->db->join('users_detail t4', 't4.user_id=t2.id', 'left');

		$this->db->join('cpd_activity_form t1', 't1.user_id=t2.id', 'left');

		$this->db->where('t2.type', '3');

		$this->db->where('t2.status', '1');

		// $this->db->where('MONTH(t1.cpd_start_date) = MONTH(CURDATE() - INTERVAL 1 MONTH)');

		// $this->db->where('MONTH(t1.cpd_start_date) = MONTH(CURDATE())');

		$this->db->group_start();

		$this->db->where('t1.status="1"');

		//$this->db->where('t4.status!="7"');
		$this->db->where_not_in('t4.status', $this->config->item('plumber_not_in_status'));

		$this->db->where('t4.status!="2"');

		$this->db->group_end();

		$this->db->group_by('t1.user_id');



		$userQuery = $this->db->get()->result_array();


		$settingsCPD = $this->db->select('*')->from('settings_cpd')->get()->result_array();

		$template 	= $this->db->select('*')->from('email_notification')->where('id', '14')->where('email_active', '1')->get()->row_array();

		$adminnotification = $this->Communication_Model->getList('row', ['id' => '14', 'msgstatus' => '1']);

		$i = 0;


		foreach ($userQuery as $userQuerykey => $userQueryvalue) {

			/*if ($i ==784) {

				echo "<pre>";print_r($userQuery[$i]);die;

			}*/

			if (isset($userQueryvalue['designation']) && $userQueryvalue['designation'] != '') {

				if (isset($settingsplumberDetails)) unset($settingsplumberDetails);

				$designationDB = $this->config->item('designation2')[$userQueryvalue['designation']];

				// echo $designationDB.'<br>';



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

				foreach ($settingsCPD as $key1 => $value1) {

					$settingsplumberDetails[] = $value1[$designation];
				}

				$totalDB = $settingsplumberDetails[0] + $settingsplumberDetails[1] + $settingsplumberDetails[2];





				$developmentalpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userQueryvalue['plumberid'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $userQueryvalue['expirydate']]);



				$individualpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userQueryvalue['plumberid'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $userQueryvalue['expirydate']]);



				$workbasedpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userQueryvalue['plumberid'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $userQueryvalue['expirydate']]);



				if (count($developmentalpts) > 0) $developmental 	= array_sum(array_column($developmentalpts, 'points'));

				else $developmental 	= 0;



				if (count($individualpts) > 0) $individual 	= array_sum(array_column($individualpts, 'points'));

				else $individual 	= 0;



				if (count($workbasedpts) > 0) $workbased 	= array_sum(array_column($workbasedpts, 'points'));

				else $workbased 	= 0;



				/*$developmental 	= isset($developmentalpts['points']) ? array_sum(array_column($developmentalpts, 'points')) : 0; 

				$individual 	= isset($individualpts['points']) ? array_sum(array_column($individualpts, 'points')) : 0; 

				$workbased 		= isset($individualpts['points']) ? array_sum(array_column($workbasedpts, 'points')) : 0; */

				$total 			= $developmental + $individual + $workbased;

				$this->db->select('SUM(t1.points) as cpdpoint');
				$this->db->from('cpd_activity_form t1');
				$this->db->join('users t2', 't2.id = t1.user_id', 'left');
				$this->db->where('t1.user_id', $userQueryvalue['plumberid']);
				$this->db->where('t2.id', $userQueryvalue['plumberid']);
				$this->db->where_in('t1.status', '1');
				$this->db->where('t1.cpd_cycle', '0');
				$this->db->where('t1.approved_date > (DATE_SUB(CURDATE() , INTERVAL 3 MONTH ))');
				$query = $this->db->get();
				$cpdresult = $query->row_array();

				$cpdTable = '<table style="width:40%; border-collapse:collapse;" class="tablcpd">

							<tr>

							<th style="border: 1px solid #000;padding:5px 10px;text-align:center;">CPD Stream</th>

							<th style="border: 1px solid #000;padding:5px 10px;text-align:center;">Your Points (YTD)</th>

							<th style="border: 1px solid #000;padding:5px 10px;text-align:center;">Preferred Points Required</th>

							

							</tr>

							<tr>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">Developmental</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $developmental . '</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $settingsplumberDetails[0] . '</td>

							</tr>

							<tr>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">Work-based</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $workbased . '</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $settingsplumberDetails[1] . '</td>

							</tr>

							<tr>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">Individual</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $individual . '</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $settingsplumberDetails[2] . '</td>

							</tr>

							<tr>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">Total</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $total . '</td>

							<td style="border: 1px solid #000;padding:5px 10px;text-align:center;">' . $totalDB . '</td>

							</tr>

							</table>';

				// echo $userQueryvalue['email'].'<br>';

				// echo $cpdTable;


				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				if ($adminnotification) {
					$postdata['notification_id']    = '14';
					$postdata['plumber_id']         = $userQueryvalue['plumberid'];

					$body    = [
						'{Plumbers Name and Surname}'           => $userQueryvalue['name_surname'],
						'{TODAYS DATE}'            	 			=> $currentDate,
						'Points Table'                  		=> $cpdTable,
						'{plumbers registration renewal date}'  => date('m-d-Y', strtotime($userQueryvalue['expirydate'])),
						'{Plumbers Name}'          				=> $userQueryvalue['name_surname'],
						'{CPD Points}' 							=> $cpdresult['cpdpoint']
					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */



				if ((isset($template['email_active']) && $template['email_active'] == '1')) { //&& $totalDB !='0'

					if (isset($array1)) unset($array1);

					if (isset($array2)) unset($array2);

					$array1 = ['{Plumbers Name and Surname}', '{TODAYS DATE}', 'Points Table', '{plumbers registration renewal date}', '{Plumbers Name}', '{CPD Points}'];

					$array2 = [$userQueryvalue['name_surname'], $currentDate, $cpdTable, date('m-d-Y', strtotime($userQueryvalue['expirydate'])), $userQueryvalue['name_surname'], $cpdresult['cpdpoint']];

					$body = str_replace($array1, $array2, $template['email_body']);

					//echo $body;

					if ($userQueryvalue['plumberid'] == '163656') {

						$this->CC_Model->sentMail($userQueryvalue['email'], $template['subject'], $body, '', 'rani@itflexsolutions.com');

						$this->CC_Model->sentMail('rani@itflexsolutions.com', $template['subject'], $body);
					}
					//$this->CC_Model->sentMail($userQueryvalue['email'],$template['subject'],$body,'','rani@itflexsolutions.com');//mmbodirendani@gmail.com,//,asureshmca@gmail.com,raniece91@gmail.com



				}

				$smsdata 	= $this->Communication_Model->getList('row', ['id' => '14', 'smsstatus' => '1']);

				if (($smsdata && isset($userQueryvalue['mobile_phone'])) && $totalDB != '0') {

					if (isset($smsbody1)) unset($smsbody1);

					if (isset($smsbody2)) unset($smsbody2);

					$smsbody1 = ['{total Points}', '{total points required}', '{next registration date}'];

					$smsbody2 = [$total, $totalDB, date('m-d-Y', strtotime($userQueryvalue['expirydate']))];

					$sms = str_replace($smsbody1, $smsbody2, $smsdata['sms_body']);

					$this->sms(['no' => $userQueryvalue['mobile_phone'], 'msg' => $sms]);
				}



				$plumberemails .= $userQueryvalue['email'] . ',';
			}
			$i++;
		}

		exit;

		$fp = fopen(FCPATH . 'assets/uploads/temp/plumberemails.txt', "wb");

		fwrite($fp, $plumberemails);

		fclose($fp);



		$txt = FCPATH . 'assets/uploads/temp/plumberemails.txt';

		$this->CC_Model->sentMail('rani@itflexsolutions.com', "plumber's mothly cpd email", '', $txt); //suresh

		//$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com',"plumber's mothly cpd email",'', $txt);


		/*$logdata = 'HTTP_USER_AGENT : ' . $_SERVER['HTTP_USER_AGENT'] . ', REMOTE_ADDR : ' . $_SERVER['REMOTE_ADDR'] . ', HTTP_REFERER :' . ($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '' ;

		$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', "plumber's mothly cpd email logs", $logdata);*/


		if (file_exists($txt)) unlink($txt);



		$endtime = date('Y-m-d H:i:s');



		if ($starttime && $endtime) {

			$cron_start = $this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function performancestatusarchive()
	{

		$fileName 	= base_url() . 'common/cron/performancestatusarchive';

		$starttime 	= date('Y-m-d H:i:s');



		$this->performancestatusrollingaverage();



		$endtime = date('Y-m-d H:i:s');



		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function performancestatuswarning()
	{

		$fileName 	= base_url() . 'common/cron/performancestatuswarning';

		$starttime 	= date('Y-m-d H:i:s');



		$this->performancestatusmail();



		$endtime = date('Y-m-d H:i:s');



		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function renewalreminder_new_1()
	{
		//Added CPD Exempted status

		$log       = '';
		$fileName  = base_url() . 'common/cron/renewalreminder_new_1';
		$starttime = date('Y-m-d H:i:s');

		$settings = $this->Systemsettings_Model->getList('row');

		// Below 2 queries are update the plumber expirystatus to 0.

		$data = array('expirystatus' => '0');
		$this->db->where(['type' => '3', 'DATE_SUB(DATE(expirydate), INTERVAL 30 DAY) = ' => date('Y-m-d')]);
		$query = $this->db->update('users', $data);

		/* Start - 30/08/2022 */
		$plumber_new_status = $this->config->item('plumber_new_status');
		array_push($plumber_new_status, '3');
		$plumberStatus = "('" . implode("','", $plumber_new_status) . "')";

		//$query1 = $this->db->query("update users a, users_detail b set b.status='3',a.status='2',a.expirystatus='0' where a.id=b.user_id and a.expirydate=DATE_SUB(curdate(), INTERVAL 1 DAY) and a.type='3' and b.status in ('1','3')");
		$query1 = $this->db->query("update users a, users_detail b set b.status='3',a.status='2',a.expirystatus='0' where a.id=b.user_id and a.expirydate=DATE_SUB(curdate(), INTERVAL 1 DAY) and a.type='3' and b.status in " . $plumberStatus);
		/* End */

		$result = $this->Renewal_Model->Get_Renewal_Users($settings['first_renewal'], '0');
		//   print_r($this->db->last_query());exit();

	    // echo '<pre>';print_r($result);die;

		foreach ($result as $data) {

			$users_detail = $this->Plumber_Model->getList('row', ['id' => $data['id'], 'invoice' => 'invoice'], ['users', 'usersdetail', 'invoice']);

			 //echo '<pre>';print_r($users_detail);die;

			if (!empty($users_detail)) {

				//echo "users_detail-";echo "<pre>";print_r($users_detail);die;

				$name             = $users_detail['name'] . $users_detail['surname'];
				$expirydate       = $users_detail['expirydate'];
				$status           = $users_detail['status'];
				$renewal_gen_date = $users_detail['created_at'];

				//echo "renewal_gen_date-";echo $renewal_gen_date;die;

				$last_invoice     = $users_detail['inv_id'];
				$recent_renewal_date = date('Y-m-d', strtotime($renewal_gen_date));
				$currentdate         = date("Y-m-d");

				//echo "currentdate-recent_renewal_date";echo $currentdate."-".$recent_renewal_date;

				//$diff                = date_diff(date_create($currentdate), date_create($recent_renewal_date));

				$diff                = date_diff(date_create($currentdate), date_create($recent_renewal_date));
				$days                = $diff->format("%a");
			} else {

				$days = '';
			}

			$userid        = $data['id'];
			$designation   = $data['designation'];
			$renewal_date1 = $data['expirydate'];
			$rdate         = strtotime($renewal_date1);
			$new_date      = strtotime('+ 1 year', $rdate);
			$renewal_date  = date('d/m/Y', $new_date);

			// print_r($days);
			// print_r($users_detail);exit();


			if ($days > 30 || empty($users_detail)) {

				$userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
				$otherfee  = $this->invoiceotherfee($userdata1);

				if (empty($users_detail)) {

					$result = $this->Renewal_Model->updatedata($userid, $designation, '2', '', '', $otherfee, 'noinvoice', 'renewalreminder_new_1');

				} else {

					$result = $this->Renewal_Model->updatedata($userid, $designation, '2', '', '', $otherfee, 'availableinvoice', 'renewalreminder_new_1');
				}

				// print_r($result);exit();

				$invoice_id  = $result['invoice_id'];

				$cocorder_id = $result['cocorder_id'];



				$log .= $userid . '-' . $invoice_id . '-' . date('d-m-Y', strtotime($renewal_date1)) . PHP_EOL;



				if ($invoice_id) {

					$inid   = $cocorder_id;

					$inv_id = $invoice_id;

					//$orders = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $invoice_id])->get()->row_array();
					$orders           = $this->db->select('*')->from('invoice')->where(['inv_id' => $last_invoice])->get()->row_array();


					$rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

					$designation = $this->config->item('designation2')[$rowData['designation']];

					$invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();

					$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
					$description_line  	= $desc_line['description'] ?? '';
					if ($description_line == '') {
						$items['description'] = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
						$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
					}

					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $otherfee);/* NEW CPD - 27/12/2022 */

					$cocTypes  = $orders['coc_type'] ?? 0;
					$quantity  = $orders['quantity'] ?? 0;

					$mail_date = date("d-m-Y", strtotime($orders['created_at']));


					/* NEW DESIGN - Admin Notification - 09/11/2023 */
					$adminnotification = $this->Communication_Model->getList('row', ['id' => '1', 'msgstatus' => '1']);

					if ($adminnotification) {
						$postdata['notification_id']    = '1';
						$postdata['plumber_id']     	= $userid;

						$body    = [
							'{Plumbers Name and Surname}' 	=> ($userdata1['name'] . " " . $userdata1['surname']),
							'{renewal_date}' 				=> $renewal_date
						];

						$postdata['body'] = serialize($body);

						$this->Communication_Model->admin_notification_action($postdata);
					}
					/* NEW DESIGN - Admin Notification - End */



					$notificationdata = $this->Communication_Model->getList('row', ['id' => '1', 'emailstatus' => '1']);

	
					if ($notificationdata) {

						//echo "entered";die;

						$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}', '{renewal_date}'];

						$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $quantity, $this->config->item('coctype2')[$cocTypes], $renewal_date];

						$body   = str_replace($array1, $array2, $notificationdata['email_body']);



						// $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $cocreport);

						$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $cocreport);

						/*** Start - 23/08/2022 ***/
						//Exist
						//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 1 - ' . $invoice_id]);

						$this->db->select('*')->from('invoice')->where('inv_id', $invoice_id);
						$invoice_query = $this->db->get();

						if ($invoice_query->num_rows() > 0) {
							$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 1 - ' . $invoice_id . ' at ' . date('Y-m-d H:i:s')]);
						} else {
							$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Automatically generated renewal invoice 1', $invoice_id);
						}
						/*** End ***/


						$DBlog = [

							'plumber_id' => $userid,

							'type'       => '2',

							'url'        => $fileName,

							'created_at' => $starttime,

						];

						$this->db->insert('trigger_renewal_log', $DBlog);

						//echo "mail sent";die;

					}

					//echo "out of the mail";die;

					if ($settings && $settings['otp'] == '1') {

						$smsdata = $this->Communication_Model->getList('row', ['id' => '1', 'smsstatus' => '1']);



						if ($smsdata) {

							$sms = $smsdata['sms_body'];

							$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
						}
					}
				}
			} else {

				$userdata1    = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

				$statusupdate = $this->db->update('users', ['expiryinvoiceid' => $last_invoice, 'expirystatus' => ('1')], ['id' => $userid]);


				$pdf_path = FCPATH . "assets/inv_pdf/" . $last_invoice . ".pdf";


				// $orders           = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $last_invoice])->get()->row_array();
				$orders           = $this->db->select('*')->from('invoice')->where(['inv_id' => $last_invoice])->get()->row_array();

				$mail_date        = date("d-m-Y", strtotime($orders['created_at']));

				$cocTypes         = $orders['coc_type'] ?? 0;
				$quantity         = $orders['quantity'] ?? 0;

				$userdata1        = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				$adminnotification = $this->Communication_Model->getList('row', ['id' => '1', 'msgstatus' => '1']);

				if ($adminnotification) {
					$postdata['notification_id']    = '1';
					$postdata['plumber_id']     	= $userid;

					$body    = [
						'{Plumbers Name and Surname}' 	=> ($userdata1['name'] . " " . $userdata1['surname']),
						'{renewal_date}' 				=> $renewal_date
					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */

				$notificationdata = $this->Communication_Model->getList('row', ['id' => '1', 'emailstatus' => '1']);

				if ($notificationdata) {

					$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}', '{renewal_date}'];

					$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $orders['quantity'] ?? 0, $this->config->item('coctype2')[$cocTypes], $renewal_date];

					$body   = str_replace($array1, $array2, $notificationdata['email_body']);

					//$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $pdf_path);

					$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $pdf_path);

					/*** Start - 23/08/2022 ***/
					//Exist
					//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 1 - ' . $last_invoice]);

					$this->db->select('*')->from('invoice')->where('inv_id', $last_invoice);
					$invoice_query = $this->db->get();

					if ($invoice_query->num_rows() > 0) {
						$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 1 - ' . $last_invoice . ' at ' . date('Y-m-d H:i:s')]);
					} else {
						$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Automatically generated renewal invoice 1 -', $last_invoice);
					}
					/*** End ***/




					$DBlog = [

						'plumber_id' => $userid,

						'type'       => '2',

						'url'        => $fileName,

						'created_at' => $starttime,

					];

					$this->db->insert('trigger_renewal_log', $DBlog);
				}



				if ($settings && $settings['otp'] == '1') {

					$smsdata = $this->Communication_Model->getList('row', ['id' => '1', 'smsstatus' => '1']);



					if ($smsdata) {

						$sms = $smsdata['sms_body'];

						$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
					}
				}
			}
		}



		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}



		$file = fopen("assets/payment/renewalreminder.txt", "a");

		fwrite($file, 'renewalreminder_new_1' . PHP_EOL);

		fwrite($file, 'Date -' . date('d-m-Y H:i:s') . PHP_EOL);

		fwrite($file, $log . PHP_EOL);

		fwrite($file, PHP_EOL);

		fwrite($file, PHP_EOL);

		fclose($file);
	}



	// public function renewalreminder_new_2()

	// {  //Added CPD Exempted status 	    

	//     $log       = '';

	//     $fileName  = base_url() . 'common/cron/renewalreminder_new_2';

	//     $starttime = date('Y-m-d H:i:s');



	//     $settings = $this->Systemsettings_Model->getList('row');

	//     $result   = $this->Renewal_Model->Get_Renewal_Users($settings['second_renewal'], '1');

	//     //  print_r($this->db->last_query());exit();

	//     // echo '<pre>';print_r($result);die;

	//     foreach ($result as $data) {

	//         $users_detail = $this->Plumber_Model->getList('row', ['id' => $data['id'], 'invoice' => 'invoice'], ['users', 'usersdetail', 'invoice']);



	//         if (!empty($users_detail)) {

	//             $name                = $users_detail['name'] . $users_detail['surname'];

	//             $expirydate          = $users_detail['expirydate'];

	//             $status              = $users_detail['status'];

	//             $renewal_gen_date    = $users_detail['created_at'];

	//             $last_invoice        = $users_detail['inv_id'];

	//             $recent_renewal_date = date('Y-m-d', strtotime($renewal_gen_date));

	//             $currentdate         = date("Y-m-d");

	//             $diff                = date_diff(date_create($currentdate), date_create($recent_renewal_date));

	//             $days                = $diff->format("%a");

	//         } else {

	//             $days = '';

	//         }

	//         $userid      = $data['id'];

	//         $designation = $data['designation'];

	//         $invoice_id  = $data['inv_id'];

	//         $cocid       = $data['cocid'];



	//         if ($days > 30 || empty($users_detail)) {

	//             $userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

	//             $otherfee  = $this->invoiceotherfee($userdata1);

	//             if (empty($users_detail)) {

	//                 $insert_result = $this->Renewal_Model->updatedata($userid, $designation, '3', $invoice_id, $cocid, $otherfee, 'noinvoice','renewalreminder_new_2');
	//                 //print_r($this->db->last_query());die;

	//             } else {

	//                 $insert_result = $this->Renewal_Model->updatedata($userid, $designation, '3', $invoice_id, $cocid, $otherfee, 'availableinvoice','renewalreminder_new_2');
	//                 //print_r($this->db->last_query());die;

	//             }



	//             $invoice_id  = $insert_result['invoice_id'];

	//             $cocorder_id = $insert_result['cocorder_id'];



	//             $log .= $userid . '-' . $invoice_id . PHP_EOL;



	//             if ($invoice_id) {

	//                 $inid   = $cocorder_id;

	//                 $inv_id = $invoice_id;



	//                 $orders = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $invoice_id])->get()->row_array();



	//                 $rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

	//                 $designation = $this->config->item('designation2')[$rowData['designation']];

	//                 // $invoice_data 	= $this->db->select()
	//                 $invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id',$inv_id)->get()->row_array();

	// 				$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id',$inv_id)->where('type','1')->get()->row_array();
	// 				$description_line  	= $desc_line['description'];
	// 				if ($description_line == '') {
	// 					$items['description'] = 'PIRB year renewal fee for '.$designation.' for '.$rowData['username'].' '.$rowData['surname'].', registration number '.$rowData['registration_no'];
	// 					$this->db->update('invoice_line_items',$items,['inv_id' => $inv_id ,'type' => '1']);
	// 				}

	//                 $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'type' => '2','mode'=>$this->settings['cpd_mode']] + $otherfee);/* NEW CPD - 27/12/2022 */



	//                 $cocTypes  = $orders['coc_type'];

	//                 $mail_date = date("d-m-Y", strtotime($orders['created_at']));

	//                 /* NEW DESIGN - Admin Notification - 09/11/2023 */
	//                 $adminnotification = $this->Communication_Model->getList('row', ['id' => '2', 'msgstatus' => '1']);

	//                 if($adminnotification)
	//                 {
	//                 	$postdata['notification_id']    = '2';
	// 					$postdata['plumber_id']     	= $userid;

	// 					$body    = [
	// 				                    '{Plumbers Name and Surname}' 	=> ($userdata1['name']. " " . $userdata1['surname'])
	// 				               ];

	// 				    $postdata['body'] = serialize($body);

	// 				    $this->Communication_Model->admin_notification_action($postdata);
	//                 }
	//                 /* NEW DESIGN - Admin Notification - End */



	//                 $notificationdata = $this->Communication_Model->getList('row', ['id' => '2', 'emailstatus' => '1']);



	//                 if ($notificationdata) {

	//                     $array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];

	//                     $array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype2')[$cocTypes]];

	//                     $body   = str_replace($array1, $array2, $notificationdata['email_body']);

	//                     $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $cocreport);

	//                      //$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $notificationdata['subject'], $body, $cocreport);

	// 					/*** Start - 23/08/2022 ***/
	// 					//Exist
	// 					//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id]);

	// 		$this->db->select('*')->from('invoice')->where('inv_id',$invoice_id);
	// 		$invoice_query = $this->db->get();

	// 		if($invoice_query->num_rows() > 0)
	// 		{
	// 			$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id.' at '.date('Y-m-d H:i:s')]);			
	// 		}	
	// 		else
	// 		{
	// 			$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Automatically generated renewal invoice 2', $invoice_id);
	// 		}
	// 		/*** End ***/



	//                     $DBlog = [

	//                         'plumber_id' => $userid,

	//                         'type'       => '2',

	//                         'url'        => $fileName,

	//                         'created_at' => $starttime,

	//                     ];

	//                     $this->db->insert('trigger_renewal_log', $DBlog);

	//                 }



	//                 if ($settings && $settings['otp'] == '1') {

	//                     $smsdata = $this->Communication_Model->getList('row', ['id' => '2', 'smsstatus' => '1']);



	//                     if ($smsdata) {

	//                         $sms = $smsdata['sms_body'];

	//                         $this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);

	//                     }

	//                 }

	//             }

	//         } else {

	//             $userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);



	//             $statusupdate = $this->db->update('users', ['expiryinvoiceid' => $last_invoice, 'expirystatus' => ('2'),'confirm_expirystatus' => ('2')], ['id' => $userid]);



	//             $pdf_path = FCPATH . "assets/inv_pdf/" . $last_invoice . ".pdf";



	//             $orders           = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $last_invoice])->get()->row_array();

	//             $mail_date        = date("d-m-Y", strtotime($orders['created_at']));

	//             $cocTypes         = $orders['coc_type'];

	//             /* NEW DESIGN - Admin Notification - 09/11/2023 */
	//             $adminnotification = $this->Communication_Model->getList('row', ['id' => '2', 'msgstatus' => '1']);

	//             if($adminnotification)
	//             {
	//             	$postdata['notification_id']    = '2';
	// 				$postdata['plumber_id']     	= $userid;

	// 				$body    = [
	// 			                    '{Plumbers Name and Surname}' 	=> ($userdata1['name']. " " . $userdata1['surname'])
	// 			               ];

	// 			    $postdata['body'] = serialize($body);

	// 			    $this->Communication_Model->admin_notification_action($postdata);
	//             }
	//             /* NEW DESIGN - Admin Notification - End */

	//             $notificationdata = $this->Communication_Model->getList('row', ['id' => '2', 'emailstatus' => '1']);

	//             if ($notificationdata) {

	//                 $array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];

	//                 $array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype2')[$cocTypes]];

	//                 $body   = str_replace($array1, $array2, $notificationdata['email_body']);

	//                 $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $pdf_path);

	//                  //$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $notificationdata['subject'], $body, $pdf_path);

	// 		/*** Start - 23/08/2022 ***/
	// 		//Exist
	// 		//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id]);

	// 		$this->db->select('*')->from('invoice')->where('inv_id',$invoice_id);
	// 		$invoice_query = $this->db->get();

	// 		if($invoice_query->num_rows() > 0)
	// 		{
	// 			$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id.' at '.date('Y-m-d H:i:s')]);
	// 		}
	// 		else
	// 		{
	// 			$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Automatically generated renewal invoice 2 -', $invoice_id);
	// 		}
	// 		/*** End ***/



	// 				    $DBlog = [

	// 				        'plumber_id' => $userid,

	// 				        'type'       => '2',

	// 				        'url'        => $fileName,

	// 				        'created_at' => $starttime,

	// 				    ];

	// 				    $this->db->insert('trigger_renewal_log', $DBlog);

	// 			}



	// 			if ($settings && $settings['otp'] == '1') {

	// 			    $smsdata = $this->Communication_Model->getList('row', ['id' => '2', 'smsstatus' => '1']);



	// 			    if ($smsdata) {

	// 			        $sms = $smsdata['sms_body'];

	// 			        $this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);

	// 			    }

	// 			}	           

	//         }

	//     }



	//     $endtime = date('Y-m-d H:i:s');

	//     if ($starttime && $endtime) {

	//         $this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);

	//     }



	//     $file = fopen("assets/payment/renewalreminder.txt", "a");

	//     fwrite($file, 'renewalreminder_new_2' . PHP_EOL);

	//     fwrite($file, 'Date -' . date('d-m-Y H:i:s') . PHP_EOL);

	//     fwrite($file, $log . PHP_EOL);

	//     fwrite($file, PHP_EOL);

	//     fwrite($file, PHP_EOL);

	//     fclose($file);

	// }

	public function renewalreminder_new_2()
	{  
		//Added CPD Exempted status 	    

		$log       = '';

		$fileName  = base_url() . 'common/cron/renewalreminder_new_2';

		$starttime = date('Y-m-d H:i:s');



		$settings = $this->Systemsettings_Model->getList('row');

		$result   = $this->Renewal_Model->Get_Renewal_Users($settings['second_renewal'], '1');

		//  print_r($this->db->last_query());exit();

	    // echo '<pre>';print_r($result);die;

		foreach ($result as $data) {

			$users_detail = $this->Plumber_Model->getList('row', ['id' => $data['id'], 'invoice' => 'invoice'], ['users', 'usersdetail', 'invoice']);


			if (!empty($users_detail)) {

				$name                = $users_detail['name'] . $users_detail['surname'];

				$expirydate          = $users_detail['expirydate'];

				$status              = $users_detail['status'];

				$renewal_gen_date    = $users_detail['created_at'];

				$last_invoice        = $users_detail['inv_id'];

				$recent_renewal_date = date('Y-m-d', strtotime($renewal_gen_date));

				$currentdate         = date("Y-m-d");

				$diff                = date_diff(date_create($currentdate), date_create($recent_renewal_date));

				$days                = $diff->format("%a");
			} else {

				$days = '';
			}
		
			$userid      = $data['id'];

			$designation = $data['designation'];

			$invoice_id  = $data['inv_id'];

			$cocid       = $data['cocid'];



			if ($days > 30 || empty($users_detail)) {

				$userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

				$otherfee  = $this->invoiceotherfee($userdata1);

				// Check type 1 line item BEFORE updatedata() on 05-09-2026
				$before_lineitem = $this->db->select('inv_id, type, quantity, cost_value, total')->from('invoice_line_items')->where('inv_id', $invoice_id)->where('type', '1')->get()->row_array();

				if(empty($before_lineitem)) {
					$message = "No type 1 line item found for invoice_id: $invoice_id, user_id: $userid";
					$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Missing Line Item Alert', $message);
				} 

				if (empty($users_detail)) {
					
					$insert_result = $this->Renewal_Model->updatedata($userid, $designation, '3', $invoice_id, $cocid, $otherfee, 'noinvoice', 'renewalreminder_new_2');

				} else {

					$insert_result = $this->Renewal_Model->updatedata($userid, $designation, '3', $invoice_id, $cocid, $otherfee, 'availableinvoice', 'renewalreminder_new_2');
					//print_r($this->db->last_query());die;

				}


				$invoice_id  = $insert_result['invoice_id'];

				$cocorder_id = $insert_result['cocorder_id'];



				$log .= $userid . '-' . $invoice_id . PHP_EOL;



				if ($invoice_id) {

					$inid   = $cocorder_id;

					$inv_id = $invoice_id;



					// $orders = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $invoice_id])->get()->row_array();
					$orders = $this->db->select('*')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();

					$rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

					$designation = $this->config->item('designation2')[$rowData['designation']];

					// $invoice_data 	= $this->db->select()
					$invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();

					$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
					$description_line  	= $desc_line['description'] ?? '';


					if($description_line == '') {
						$items['description'] = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
						$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
						
					}

					$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'type' => '2', 'mode' => $this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $otherfee);/* NEW CPD - 27/12/2022 */

					$cocTypes  = $orders['coc_type'] ?? 0;
					$quantity  = $orders['quantity'] ?? 0;

					$mail_date = date("d-m-Y", strtotime($orders['created_at']));

					/* NEW DESIGN - Admin Notification - 09/11/2023 */
					$adminnotification = $this->Communication_Model->getList('row', ['id' => '2', 'msgstatus' => '1']);

					if ($adminnotification) {
						$postdata['notification_id']    = '2';
						$postdata['plumber_id']     	= $userid;

						$body    = [
							'{Plumbers Name and Surname}' 	=> ($userdata1['name'] . " " . $userdata1['surname'])
						];

						$postdata['body'] = serialize($body);

						$this->Communication_Model->admin_notification_action($postdata);
					}
					/* NEW DESIGN - Admin Notification - End */



					$notificationdata = $this->Communication_Model->getList('row', ['id' => '2', 'emailstatus' => '1']);



					if ($notificationdata) {

						$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];

						$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $quantity, $this->config->item('coctype2')[$cocTypes]];

						$body   = str_replace($array1, $array2, $notificationdata['email_body']);

						//$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $cocreport);

	                     $this->CC_Model->sentMail('rameshkumar@itflexsolutions.com', $notificationdata['subject'], $body, $cocreport);

						/*** Start - 23/08/2022 ***/
						//Exist
						//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id]);

						$this->db->select('*')->from('invoice')->where('inv_id', $invoice_id);
						$invoice_query = $this->db->get();

						if ($invoice_query->num_rows() > 0) {
							$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id . ' at ' . date('Y-m-d H:i:s')]);
						} else {
							$this->CC_Model->sentMail('rameshkumar@itflexsolutions.com', 'Automatically generated renewal invoice 2', $invoice_id);
						}
						/*** End ***/



						$DBlog = [

							'plumber_id' => $userid,

							'type'       => '2',

							'url'        => $fileName,

							'created_at' => $starttime,

						];

						$this->db->insert('trigger_renewal_log', $DBlog);
					}



					if ($settings && $settings['otp'] == '1') {

						$smsdata = $this->Communication_Model->getList('row', ['id' => '2', 'smsstatus' => '1']);



						if ($smsdata) {

							$sms = $smsdata['sms_body'];

							$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
						}
					}
				}
			} else {

				$userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

				$statusupdate = $this->db->update('users', ['expiryinvoiceid' => $last_invoice, 'expirystatus' => ('2'), 'confirm_expirystatus' => ('2')], ['id' => $userid]);


				$pdf_path = FCPATH . "assets/inv_pdf/" . $last_invoice . ".pdf";


				// $orders           = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $last_invoice])->get()->row_array();
				$orders           = $this->db->select('*')->from('invoice')->where(['inv_id' => $last_invoice])->get()->row_array();

				$mail_date        = date("d-m-Y", strtotime($orders['created_at']));

				$cocTypes         = $orders['coc_type'] ?? 0;
				$quantity         = $orders['quantity'] ?? 0;

				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				$adminnotification = $this->Communication_Model->getList('row', ['id' => '2', 'msgstatus' => '1']);

				if ($adminnotification) {
					$postdata['notification_id']    = '2';
					$postdata['plumber_id']     	= $userid;

					$body    = [
						'{Plumbers Name and Surname}' 	=> ($userdata1['name'] . " " . $userdata1['surname'])
					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */

				$notificationdata = $this->Communication_Model->getList('row', ['id' => '2', 'emailstatus' => '1']);

				if ($notificationdata) {

					$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];

					$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $quantity, $this->config->item('coctype2')[$cocTypes]];

					$body   = str_replace($array1, $array2, $notificationdata['email_body']);

					// $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $pdf_path);

	                 $this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $pdf_path);

					/*** Start - 23/08/2022 ***/
					//Exist
					//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id]);

					$this->db->select('*')->from('invoice')->where('inv_id', $invoice_id);
					$invoice_query = $this->db->get();

					if ($invoice_query->num_rows() > 0) {
						$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 2 - ' . $invoice_id . ' at ' . date('Y-m-d H:i:s')]);
					} else {
						$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Automatically generated renewal invoice 2 -', $invoice_id);
					}
					/*** End ***/



					$DBlog = [

						'plumber_id' => $userid,

						'type'       => '2',

						'url'        => $fileName,

						'created_at' => $starttime,

					];

					$this->db->insert('trigger_renewal_log', $DBlog);
				}



				if ($settings && $settings['otp'] == '1') {

					$smsdata = $this->Communication_Model->getList('row', ['id' => '2', 'smsstatus' => '1']);



					if ($smsdata) {

						$sms = $smsdata['sms_body'];

						$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
					}
				}
			}
		}



		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}



		$file = fopen("assets/payment/renewalreminder.txt", "a");

		fwrite($file, 'renewalreminder_new_2' . PHP_EOL);

		fwrite($file, 'Date -' . date('d-m-Y H:i:s') . PHP_EOL);

		fwrite($file, $log . PHP_EOL);

		fwrite($file, PHP_EOL);

		fwrite($file, PHP_EOL);

		fclose($file);
	}



		public function renewalreminder_new_3()
		{ 
			//Added CPD Exempted status 	

		    $log       = '';

		    $fileName  = base_url() . 'common/cron/renewalreminder_new_3';

		    $starttime = date('Y-m-d H:i:s');



		    $settings = $this->Systemsettings_Model->getList('row');

		    $result   = $this->Renewal_Model->Get_Renewal_Users($settings['late_renewal'], '2'); 

			//echo '<pre>';print_r($result);exit;
		   // echo $this->db->last_query();
	        //  echo "<pre>";print_r($result);exit();
	        $log       .= 'Step-1 : ' .json_encode($result). PHP_EOL;

		    foreach ($result as $data) {

		    	//echo "result-";print_r($result);die;

		        $userid      = $data['id'];

		        $designation = $data['designation'];

		        $invoice_id  = $data['inv_id'];

		        $cocid       = $data['cocid'];

		        $designation = $data['designation'];

		        $log .= 'Step-2 : ' .$userid . '-' . $invoice_id .  PHP_EOL;



		        $userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

	            //print_r($this->db->last_query());die;

		        $otherfee      = $this->invoiceotherfee($userdata1);

		        //print_r($this->db->last_query());die;

		        $insert_result = $this->Renewal_Model->updatedata($userid, $designation, '4', $invoice_id, $cocid, $otherfee, 'availableinvoice','renewalreminder_new_3');
		        $log .= 'Step-3 : ' .$userid . '-' . json_encode($insert_result) .  PHP_EOL;





	        	//echo "result-";print_r($result);die;



		        $invoice_id   = $insert_result['invoice_id'];

		        $cocorder_id  = $insert_result['cocorder_id'];

		        $cocorder_id2 = $insert_result['cocorder_id2'];

		        $log .= $userid . '-' . $invoice_id . PHP_EOL;

	            //echo "insert_result-";print_r($insert_result);die;

		        if ($invoice_id) {
		        	$log .= 'Step-4 : ' .$userid . '- Invoice found' .  PHP_EOL;

		            $inv_id = $invoice_id;



		            // $orders      = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $invoice_id])->get()->row_array();

					$orders      = $this->db->select('*')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();


		            $rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

		            //print_r($this->db->last_query());die;

		            //echo "rowData-";echo "<pre>";print_r($rowData);die;

		            $designation = $this->config->item('designation2')[$rowData['designation']];



		            // $lateamount_result = $this->db->select('*')->from('coc_orders')->where(['id' => $cocorder_id2])->get()->row_array();

		            // $lateamount        = $lateamount_result['cost_value'];

		            // $total_lateamount  = $lateamount_result['total_due'];

		            // $vat_lateamount    = $lateamount_result['vat'];

					$lateamount_result = $this->db->select('amount')->from('rates')->where(['id' => 10])->get()->row_array();
					$lateamount = $lateamount_result['amount'];
					$vat_lateamount = round(($lateamount * $settings["vat_percentage"]) / 100,2);
					$total_lateamount = round($lateamount + $vat_lateamount,2);

		            $invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id',$inv_id)->get()->row_array();


					$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id',$inv_id)->where('type','1')->get()->row_array();
					$description_line  	= $desc_line['description'];
					if ($description_line == '') {
						$items['description'] = 'PIRB year renewal fee for '.$designation.' for '.$rowData['username'].' '.$rowData['surname'].', registration number '.$rowData['registration_no'];
						$this->db->insert('invoice_line_items',$items,['inv_id' => $inv_id ,'type' => '1']);
					}

		            $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount,'mode'=>$this->settings['cpd_mode']] + $otherfee);/* NEW CPD - 27/12/2022 */


		            $log .= 'Step-5 : ' .$userid . '- Invoice PDF Updated' .  PHP_EOL;

		            $cocTypes  = $orders['coc_type'];

		            $mail_date = date("d-m-Y", strtotime($orders['created_at']));


		            /* NEW DESIGN - Admin Notification - 09/11/2023 */
	                $adminnotification = $this->Communication_Model->getList('row', ['id' => '3', 'msgstatus' => '1']);

	                if($adminnotification)
	                {
	                	$postdata['notification_id']    = '3';
						$postdata['plumber_id']     	= $userid;

						$body    = [
					                    '{Plumbers Name and Surname}' 	=> ($userdata1['name']. " " . $userdata1['surname'])
					               ];

					    $postdata['body'] = serialize($body);

					    $this->Communication_Model->admin_notification_action($postdata);
	                }
	                /* NEW DESIGN - Admin Notification - End */



		            $notificationdata = $this->Communication_Model->getList('row', ['id' => '3', 'emailstatus' => '1']);



		            if ($notificationdata) {

		                $array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];

		                $array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype2')[$cocTypes]];

		                $body   = str_replace($array1, $array2, $notificationdata['email_body']);

		                $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $cocreport);



		                 $this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $notificationdata['subject'], $body, $cocreport);





				/*** Start - 23/08/2022 ***/
				//Exist
				//$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 3 - ' . $invoice_id]);
				$this->db->select('*')->from('invoice')->where('inv_id',$invoice_id);
				$invoice_query = $this->db->get();

				if($invoice_query->num_rows() > 0)
				{
					$this->CC_Model->diaryactivity(['plumberid' => $userid, 'type' => '5', 'message' => 'Automatically generated renewal invoice 3 - ' . $invoice_id.' at '.date('Y-m-d H:i:s')]);
				}
				else
				{
					$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Automatically generated renewal invoice 3', $invoice_id);
				}
				/*** End ***/


		                $DBlog = [

		                    'plumber_id' => $userid,

		                    'type'       => '2',

		                    'url'        => $fileName,

		                    'created_at' => $starttime,

		                ];

		                $this->db->insert('trigger_renewal_log', $DBlog);

		                $this->db->update('users', ['confirm_expirystatus' => ('0')], ['id' => $userid]);

		            }



		            if ($settings && $settings['otp'] == '1') {

		                $smsdata = $this->Communication_Model->getList('row', ['id' => '3', 'smsstatus' => '1']);



		                if ($smsdata) {

		                    $sms = $smsdata['sms_body'];

		                    $this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);

		                }

		            }

		        }

		    }



		    $endtime = date('Y-m-d H:i:s');

		    if ($starttime && $endtime) {

		        $this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);

		    }



		    $file = fopen("assets/payment/renewalreminder.txt", "a");

		    fwrite($file, 'renewalreminder_new_3' . PHP_EOL);

		    fwrite($file, 'Date -' . date('d-m-Y H:i:s') . PHP_EOL);

		    fwrite($file, $log . PHP_EOL);

		    fwrite($file, PHP_EOL);

		    fwrite($file, PHP_EOL);

		    fclose($file);

		}
	// public function renewalreminder_new_3()
	// {
	// 	echo '<pre>';

	// 	echo "==============================\n";
	// 	echo "START renewalreminder_new_3()\n";
	// 	echo "==============================\n";

	// 	$log       = '';

	// 	$fileName  = base_url() . 'common/cron/renewalreminder_new_3';

	// 	$starttime = date('Y-m-d H:i:s');

	// 	echo "\n[1] START TIME\n";
	// 	print_r($starttime);


	// 	// -----------------------------------------
	// 	// GET SETTINGS
	// 	// -----------------------------------------

	// 	echo "\n\n==============================\n";
	// 	echo "[2] GET SYSTEM SETTINGS\n";
	// 	echo "==============================\n";

	// 	$settings = $this->Systemsettings_Model->getList('row');

	// 	echo "Settings:\n";
	// 	print_r($settings);


	// 	// -----------------------------------------
	// 	// GET RENEWAL USERS
	// 	// -----------------------------------------

	// 	echo "\n\n==============================\n";
	// 	echo "[3] GET RENEWAL USERS\n";
	// 	echo "==============================\n";

	// 	$result = $this->Renewal_Model->Get_Renewal_Users(
	// 		$settings['late_renewal'],
	// 		'2'
	// 	);

	// 	echo "Renewal Users:\n";
	// 	print_r($result);

	// 	echo "\nNumber of renewal users: " . count($result);


	// 	// -----------------------------------------
	// 	// LOOP USERS
	// 	// -----------------------------------------

	// 	foreach ($result as $key => $data) {

	// 		echo "\n\n";
	// 		echo "########################################\n";
	// 		echo "PROCESSING USER #" . ($key + 1) . "\n";
	// 		echo "########################################\n";


	// 		// -----------------------------------------
	// 		// STEP 1 - BASIC DATA
	// 		// -----------------------------------------

	// 		echo "\n[4] BASIC USER DATA\n";

	// 		echo "Full data:\n";
	// 		print_r($data);

	// 		$userid      = $data['id'];
	// 		$designation = $data['designation'];
	// 		$invoice_id  = $data['inv_id'];
	// 		$cocid       = $data['cocid'];

	// 		echo "\nExtracted values:\n";

	// 		echo "User ID       : ";
	// 		print_r($userid);

	// 		echo "\nExpiry Date   : ";
	// 		print_r($data['expirydate']);

	// 		echo "\nDesignation   : ";
	// 		print_r($designation);

	// 		echo "\nInvoice ID    : ";
	// 		print_r($invoice_id);

	// 		echo "\nCOC ID        : ";
	// 		print_r($cocid);


	// 		// -----------------------------------------
	// 		// STEP 2 - GET PLUMBER DATA
	// 		// -----------------------------------------

	// 		echo "\n\n==============================\n";
	// 		echo "[5] GET PLUMBER DATA\n";
	// 		echo "==============================\n";

	// 		$userdata1 = $this->Plumber_Model->getList(
	// 			'row',
	// 			['id' => $userid],
	// 			['users', 'usersdetail', 'usersplumber']
	// 		);

	// 		echo "Plumber data:\n";
	// 		print_r($userdata1);


	// 		// -----------------------------------------
	// 		// STEP 3 - OTHER FEE
	// 		// -----------------------------------------

	// 		echo "\n\n==============================\n";
	// 		echo "[6] CALCULATE OTHER FEE\n";
	// 		echo "==============================\n";

	// 		$otherfee = $this->invoiceotherfee($userdata1);

	// 		echo "Other Fee:\n";
	// 		print_r($otherfee);


	// 		// -----------------------------------------
	// 		// STEP 4 - UPDATEDATA
	// 		// -----------------------------------------

	// 		echo "\n\n==============================\n";
	// 		echo "[7] CALL Renewal_Model->updatedata()\n";
	// 		echo "==============================\n";

	// 		echo "Arguments:\n";

	// 		echo "userid       = ";
	// 		print_r($userid);

	// 		echo "\ndesignation  = ";
	// 		print_r($designation);

	// 		echo "\ninv_type     = 4";

	// 		echo "\ninvoice_id   = ";
	// 		print_r($invoice_id);

	// 		echo "\ncocid        = ";
	// 		print_r($cocid);

	// 		echo "\notherfee     = ";
	// 		print_r($otherfee);

	// 		echo "\nmode         = availableinvoice";

	// 		echo "\nsource       = renewalreminder_new_3";


	// 		$insert_result = $this->Renewal_Model->updatedata(
	// 			$userid,
	// 			$designation,
	// 			'4',
	// 			$invoice_id,
	// 			$cocid,
	// 			$otherfee,
	// 			'availableinvoice',
	// 			'renewalreminder_new_3'
	// 		);


	// 		echo "\n\nupdatedata() RESULT:\n";
	// 		print_r($insert_result);


	// 		// -----------------------------------------
	// 		// STEP 5 - IDS FROM UPDATEDATA
	// 		// -----------------------------------------

	// 		echo "\n\n==============================\n";
	// 		echo "[8] IDS FROM updatedata()\n";
	// 		echo "==============================\n";

	// 		$invoice_id   = $insert_result['invoice_id'];
	// 		$cocorder_id  = $insert_result['cocorder_id'];
	// 		$cocorder_id2 = $insert_result['cocorder_id2'];

	// 		echo "Invoice ID    : ";
	// 		print_r($invoice_id);

	// 		echo "\nCOC Order ID  : ";
	// 		print_r($cocorder_id);

	// 		echo "\nCOC Order ID2 : ";
	// 		print_r($cocorder_id2);


	// 		// -----------------------------------------
	// 		// STEP 6 - CHECK INVOICE
	// 		// -----------------------------------------

	// 		echo "\n\n==============================\n";
	// 		echo "[9] CHECK INVOICE\n";
	// 		echo "==============================\n";

	// 		if ($invoice_id) {

	// 			echo "Invoice exists. Continue processing.\n";

	// 			$inv_id = $invoice_id;

	// 			echo "\nInvoice ID = ";
	// 			print_r($inv_id);


	// 			// -----------------------------------------
	// 			// STEP 7 - GET INVOICE
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[10] GET INVOICE DATA\n";
	// 			echo "==============================\n";

	// 			$orders = $this->db
	// 				->select('*')
	// 				->from('invoice')
	// 				->where(['inv_id' => $invoice_id])
	// 				->get()
	// 				->row_array();

	// 			echo "Invoice row:\n";
	// 			print_r($orders);

	// 			echo "\nLast Query:\n";
	// 			echo $this->db->last_query();


	// 			// -----------------------------------------
	// 			// STEP 8 - GET COC PDF DATA
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[11] GET COC PDF DATA\n";
	// 			echo "==============================\n";

	// 			$rowData = $this->Coc_Model->getListPDF(
	// 				'row',
	// 				[
	// 					'id'     => $inv_id,
	// 					'status' => ['0', '1']
	// 				]
	// 			);

	// 			echo "COC PDF Data:\n";
	// 			print_r($rowData);


	// 			// -----------------------------------------
	// 			// STEP 9 - DESIGNATION
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[12] DESIGNATION\n";
	// 			echo "==============================\n";

	// 			echo "Designation ID:\n";
	// 			print_r($rowData['designation']);

	// 			$designation = $this->config->item('designation2')[$rowData['designation']];

	// 			echo "\nDesignation Name:\n";
	// 			print_r($designation);


	// 			// -----------------------------------------
	// 			// STEP 10 - LATE RENEWAL RATE
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[13] GET LATE RENEWAL RATE\n";
	// 			echo "==============================\n";

	// 			$lateamount_result = $this->db
	// 				->select('amount')
	// 				->from('rates')
	// 				->where(['id' => 10])
	// 				->get()
	// 				->row_array();

	// 			echo "Rate data:\n";
	// 			print_r($lateamount_result);


	// 			$lateamount = $lateamount_result['amount'];

	// 			echo "\nLate Amount:\n";
	// 			print_r($lateamount);


	// 			// -----------------------------------------
	// 			// STEP 11 - VAT
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[14] CALCULATE VAT\n";
	// 			echo "==============================\n";

	// 			$vat_lateamount = round(
	// 				($lateamount * $settings["vat_percentage"]) / 100,
	// 				2
	// 			);

	// 			echo "VAT Percentage:\n";
	// 			print_r($settings["vat_percentage"]);

	// 			echo "\nVAT Amount:\n";
	// 			print_r($vat_lateamount);


	// 			// -----------------------------------------
	// 			// STEP 12 - TOTAL
	// 			// -----------------------------------------

	// 			$total_lateamount = round(
	// 				$lateamount + $vat_lateamount,
	// 				2
	// 			);

	// 			echo "\nTotal Late Amount:\n";
	// 			print_r($total_lateamount);


	// 			// -----------------------------------------
	// 			// STEP 13 - INVOICE DATA LOG
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[15] GET INVOICE DATA LOG\n";
	// 			echo "==============================\n";

	// 			$invoice_data = $this->db
	// 				->select('*')
	// 				->from('invoice_data_log')
	// 				->where('inv_id', $inv_id)
	// 				->get()
	// 				->row_array();

	// 			echo "Invoice Data Log:\n";
	// 			print_r($invoice_data);


	// 			// -----------------------------------------
	// 			// STEP 14 - DESCRIPTION
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[16] GET INVOICE DESCRIPTION\n";
	// 			echo "==============================\n";

	// 			$desc_line = $this->db
	// 				->select('description')
	// 				->from('invoice_line_items')
	// 				->where('inv_id', $inv_id)
	// 				->where('type', '1')
	// 				->get()
	// 				->row_array();

	// 			echo "Description Row:\n";
	// 			print_r($desc_line);


	// 			$description_line = $desc_line['description'];

	// 			echo "\nCurrent Description:\n";
	// 			print_r($description_line);


	// 			if ($description_line == '') {

	// 				echo "\nDescription is EMPTY.\n";
	// 				echo "Updating invoice_line_items...\n";

	// 				$items['description'] =
	// 					'PIRB year renewal fee for '
	// 					. $designation
	// 					. ' for '
	// 					. $rowData['username']
	// 					. ' '
	// 					. $rowData['surname']
	// 					. ', registration number '
	// 					. $rowData['registration_no'];

	// 				print_r($items);

	// 				$this->db->update(
	// 					'invoice_line_items',
	// 					$items,
	// 					[
	// 						'inv_id' => $inv_id,
	// 						'type'   => '1'
	// 					]
	// 				);

	// 				echo "\nDescription updated.\n";
	// 			}


	// 			// -----------------------------------------
	// 			// STEP 15 - GENERATE COC REPORT
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[17] GENERATE COC REPORT / PDF\n";
	// 			echo "==============================\n";

	// 			$cocreport = $this->cocreport(
	// 				$inv_id,
	// 				'PDF Invoice Plumber COC',
	// 				[
	// 					'description'      => 'PIRB year renewal fee for '
	// 						. $designation
	// 						. ' for '
	// 						. $rowData['username']
	// 						. ' '
	// 						. $rowData['surname']
	// 						. ', registration number '
	// 						. $rowData['registration_no'],

	// 					'latesubtotalamount' => $lateamount,
	// 					'latevatamount'      => $vat_lateamount,
	// 					'latetotalamount'    => $total_lateamount,
	// 					'mode'               => $this->settings['cpd_mode']
	// 				] + $otherfee
	// 			);

	// 			echo "COC Report result:\n";
	// 			print_r($cocreport);


	// 			// -----------------------------------------
	// 			// STEP 16 - COC TYPE
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[18] COC TYPE\n";
	// 			echo "==============================\n";

	// 			$cocTypes = $orders['coc_type'];

	// 			echo "COC Type ID:\n";
	// 			print_r($cocTypes);

	// 			$mail_date = date(
	// 				"d-m-Y",
	// 				strtotime($orders['created_at'])
	// 			);

	// 			echo "\nMail Date:\n";
	// 			print_r($mail_date);


	// 			// -----------------------------------------
	// 			// STEP 17 - USER DATA
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "[19] USER INFORMATION FOR EMAIL\n";
	// 			echo "==============================\n";

	// 			echo "Name:\n";
	// 			print_r($userdata1['name']);

	// 			echo "\nSurname:\n";
	// 			print_r($userdata1['surname']);

	// 			echo "\nEmail:\n";
	// 			print_r($userdata1['email']);

	// 			echo "\nMobile:\n";
	// 			print_r($userdata1['mobile_phone']);


	// 			// -----------------------------------------
	// 			// STEP 18 - END
	// 			// -----------------------------------------

	// 			echo "\n\n==============================\n";
	// 			echo "PROCESS COMPLETED FOR USER\n";
	// 			echo "==============================\n";

	// 			echo "User ID     : " . $userid . "\n";
	// 			echo "Invoice ID  : " . $invoice_id . "\n";
	// 			echo "Designation : " . $designation . "\n";
	// 			echo "Late Amount : " . $lateamount . "\n";
	// 			echo "VAT         : " . $vat_lateamount . "\n";
	// 			echo "Total       : " . $total_lateamount . "\n";
	// 		} else {

	// 			echo "\nNO INVOICE ID FOUND.\n";
	// 			echo "Processing inside if(\$invoice_id) will NOT execute.\n";
	// 		}
	// 	}


	// 	echo "\n\n==============================\n";
	// 	echo "END renewalreminder_new_3()\n";
	// 	echo "==============================\n";

	// 	$endtime = date('Y-m-d H:i:s');

	// 	echo "\nEnd Time:\n";
	// 	print_r($endtime);

	// 	echo '</pre>';

	// 	exit;
	// }


	public function renewalreminder_new_4()
	{

		$log		= '';

		$fileName 	= base_url() . 'common/cron/renewalreminder_new_4';

		$starttime 	= date('Y-m-d H:i:s');



		$result = $this->Renewal_Model->getUserids_alert4();

		//print_r($this->db->last_query());die;	

		$settings = $this->Systemsettings_Model->getList('row');



		foreach ($result as $data) {

			$userid = $data['id'];

			$request['status'] = '3';

			$this->db->update('users_detail', $request, ['user_id' => $userid]);



			$request1['status'] = '2';

			$this->db->update('users', $request1, ['id' => $userid]);



			$log	.= $userid . PHP_EOL;



			$DBlog = [

				'plumber_id' 	=> $userid,

				'type' 			=> '2',

				'url' 			=> $fileName,

				'created_at' 	=> $starttime

			];

			$this->db->insert('trigger_renewal_log', $DBlog);
		}



		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}



		$file = fopen("assets/payment/renewalreminder.txt", "a");

		fwrite($file, 'renewalreminder_new_4' . PHP_EOL);

		fwrite($file, 'Date -' . date('d-m-Y H:i:s') . PHP_EOL);

		fwrite($file, $log . PHP_EOL);

		fwrite($file, PHP_EOL);

		fwrite($file, PHP_EOL);

		fclose($file);
	}

	public function monthlyperformance()
	{

		$plumbers	= 	$this->Plumber_Model->getList('all', ['plumberstatus' => ['1']], ['users', 'usersdetail']);

		$date		= 	date('d-m-Y');

		$settings 	=	$this->Systemsettings_Model->getList('row');



		foreach ($plumbers as $plumber) {

			$id 			= $plumber['id'];



			$result 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id, 'archive' => '0']);

			$performance 	= array_sum(array_column($result, 'point'));

			/* NEW DESIGN - Admin Notification - 09/11/2023 */
			$adminnotification = $this->Communication_Model->getList('row', ['id' => '13', 'msgstatus' => '1']);

			if ($adminnotification) {
				$postdata['notification_id']    = '13';
				$postdata['plumber_id']     	= $id;

				$body    = [
					'{Plumbers Name and Surname}' 	=> ($plumber['name'] . ' ' . $plumber['surname']),
					'{todays dates}'				=> $date,
					'{total value of performance}'	=> $performance,
				];

				$postdata['body'] = serialize($body);

				$this->Communication_Model->admin_notification_action($postdata);
			}
			/* NEW DESIGN - Admin Notification - End */



			$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '13', 'emailstatus' => '1']);



			if ($notificationdata) {

				$array1 = ['{Plumbers Name and Surname}', '{todays dates}', '{total value of performance}'];

				$array2 = [$plumber['name'] . ' ' . $plumber['surname'], $date, $performance];



				$body 	= str_replace($array1, $array2, $notificationdata['email_body']);

				$this->CC_Model->sentMail($plumber['email'], $notificationdata['subject'], $body);
			}



			if ($settings && $settings['otp'] == '1') {

				$smsdata 	= $this->Communication_Model->getList('row', ['id' => '13', 'smsstatus' => '1']);



				if ($smsdata) {

					$sms = str_replace(['{performance warning status}'], [$performance], $smsdata['sms_body']);

					$this->sms(['no' => $plumber['mobile_phone'], 'msg' => $sms]);
				}
			}
		}
	}

	public function monthlycoc()
	{

		$plumbers	= $this->Plumber_Model->getList('all', ['plumberstatus' => ['1']], ['users', 'usersdetail']);

		$date		= date('d-m-Y');

		$settings 	= $this->Systemsettings_Model->getList('row');



		foreach ($plumbers as $plumber) {

			$id 			= $plumber['id'];

			$history		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);

			$logged			= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['2']]);

			$allocated		= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4']]);

			$nonlogged		= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['5']]);


			/* NEW DESIGN - Admin Notification - 09/11/2023 */
			$adminnotification = $this->Communication_Model->getList('row', ['id' => '19', 'msgstatus' => '1']);

			if ($adminnotification) {
				$postdata['notification_id']    = '19';
				$postdata['plumber_id']     	= $id;

				$body    = [
					'{Plumbers Name and Surname}' 	=> ($plumber['name'] . ' ' . $plumber['surname']),
					'{todays date}'					=> $date,
					'{number1}'						=> $nonlogged,
					'{number2}'						=> $allocated,
					'{number3}'						=> $logged,
					'{number4}'						=> $history['count'],
				];

				$postdata['body'] = serialize($body);

				$this->Communication_Model->admin_notification_action($postdata);
			}
			/* NEW DESIGN - Admin Notification - End */



			$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '19', 'emailstatus' => '1']);



			if ($notificationdata) {

				$array1 = ['{Plumbers Name and Surname}', '{todays date}', '{number1}', '{number2}', '{number3}', '{number4}'];

				$array2 = [$plumber['name'] . ' ' . $plumber['surname'], $date, $nonlogged, $allocated, $logged, $history['count']];



				$body 	= str_replace($array1, $array2, $notificationdata['email_body']);

				$this->CC_Model->sentMail($plumber['email'], $notificationdata['subject'], $body);
				// $this->CC_Model->sentMail("rameshkumar@itflexians.com", $notificationdata['subject'], $body);


			}



			if ($settings && $settings['otp'] == '1') {

				$smsdata 	= $this->Communication_Model->getList('row', ['id' => '19', 'smsstatus' => '1']);



				if ($smsdata) {

					$sms = str_replace(['{number}'], [$nonlogged], $smsdata['sms_body']);

					$this->sms(['no' => $plumber['mobile_phone'], 'msg' => $sms]);
				}
			}
		}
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

	public function cpdRemainder()
	{

		$log 			= '';

		$fileName 		= base_url() . 'common/cron/cpdRemainder';

		$starttime 		= date('Y-m-d H:i:s');



		$results 		= $this->Renewal_Model->getUseridsNinetydays();

		$settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();

		$template 		= $this->db->select('*')->from('email_notification')->where('id', '25')->where('email_active', '1')->get()->row_array();

		/* Added on 24/08/2022 */
		$developmentalpts = $individualpts = $workbasedpts 	= [];
		if ($results) {

			foreach ($results as $resultskey => $resultsvalue) {

				$designationDB 	= $this->config->item('designation2')[$resultsvalue['designation']];



				foreach ($settingsCPD as $key1 => $value1) {

					$settingsplumberDetails[] = $value1['licensed'];
				}

				$totalDB = $settingsplumberDetails[0] + $settingsplumberDetails[1] + $settingsplumberDetails[2];


				/* Added on 24/08/2022 */
				unset($developmentalpts);
				unset($individualpts);
				unset($workbasedpts);

				$developmentalpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$individualpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$workbasedpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $resultsvalue['expirydate']]);



				if (count($developmentalpts) > 0) $developmental 	= array_sum(array_column($developmentalpts, 'points'));

				else $developmental 	= 0;



				if (count($individualpts) > 0) $individual 	= array_sum(array_column($individualpts, 'points'));

				else $individual 	= 0;



				if (count($workbasedpts) > 0) $workbased 	= array_sum(array_column($workbasedpts, 'points'));

				else $workbased 	= 0;



				$total 			= $developmental + $individual + $workbased;



				$difference = $totalDB - $total;



				if ($difference > 0) {

					/* NEW DESIGN - Admin Notification - 09/11/2023 */
					$adminnotification = $this->Communication_Model->getList('row', ['id' => '25', 'msgstatus' => '1']);

					if ($adminnotification) {
						$postdata['notification_id']    = '25';
						$postdata['plumber_id']     	= $resultsvalue['id'];

						$body    = [
							'{insert image}' 	=> $insertimage,
							'{points}'			=> $difference
						];

						$postdata['body'] = serialize($body);

						$this->Communication_Model->admin_notification_action($postdata);
					}
					/* NEW DESIGN - Admin Notification - End */

					if ((isset($template['email_active']) && $template['email_active'] == '1')) {



						$insertimage = '<img src=' . base_url() . 'assets/images/cpd_remainder.png >';



						$array1 = ['{insert image}', '{points}'];

						$array2 = [$insertimage, $difference];

						$body 	= str_replace($array1, $array2, $template['email_body']);

						//$testmail = 'suresh@itflexsolutions.com';

						//$this->CC_Model->sentMail($resultsvalue['email'],$template['subject'],$body);

						// $this->CC_Model->sentMail($testmail,$template['subject'],$body);



						$cpdremainderlog = [

							'user_id' 		=> $resultsvalue['id'],

							'users_email' 	=> $resultsvalue['email'],

							'created_at' 	=> date('Y-m-d H:i:s'),

						];

						$this->db->insert('cpd_remainder_log', $cpdremainderlog);
					}
				}
			}

			// echo "<pre>";print_r($body);die;

			//die;

		}

		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function testmail()
	{

		// mail("manikandanrengasamy@itflexsolutions.com","My subject",'tets');

		if (mail("rameshkumar@itflexians.com", "My subject", 'tets')) {
			echo "sent";
		} else {
			echo "false";
		}
	}



	public function cpdSuspend()
	{

		$log       = '';

		$fileName  = base_url() . 'common/cron/cpdSuspend';

		$starttime = date('Y-m-d H:i:s');



		$results = $this->Renewal_Model->getRenewalPlumbers();
		// echo '<pre>';echo $this->db->last_query();
		//echo '<pre>';print_r($results);exit;

		//print_r($this->db->last_query());die;

		// total records ie 4 rows from settings_cpd table was ignorned to avoid the damage on TotalDB variable.

		//$settingsCPD     = $this->db->select('*')->from('settings_cpd')->get()->result_array();

		$settingsCPD = $this->db->select('*')->from('settings_cpd')->where_in('id', ['1', '2', '3'])->get()->result_array();

		$template    = $this->db->select('*')->from('email_notification')->where('id', '26')->where('email_active', '1')->get()->row_array();



		if ($results) {

			foreach ($results as $resultskey => $resultsvalue) {
				//echo "start";die;

				$old_status    = $resultsvalue['status'];

				$userid        = $resultsvalue['id'];

				$designationDB = $this->config->item('designation2')[$resultsvalue['designation']];



				if ($designationDB == 'Learner Plumber') {

					$designation = 'learner';
				} elseif ($designationDB == 'Technical Assistant Practitioner') {

					$designation = 'assistant';
				} elseif ($designationDB == 'Technical Operator Practitioner') {

					$designation = 'operating';
				} elseif ($designationDB == 'Licensed Plumber') {

					$designation = 'licensed';
				} elseif ($designationDB == 'Registered Plumber') {

					//Qualified Plumber

					$designation = 'qualified';
				} elseif ($designationDB == 'Master Plumber') {

					$designation = 'master';
				}



				foreach ($settingsCPD as $key1 => $value1) {

					$settingsplumberDetails[] = $value1[$designation];
				}

				// $totalDB = $settingsplumberDetails[0]+$settingsplumberDetails[1]+$settingsplumberDetails[2];

				$totalDB = array_sum(array_column($settingsCPD, $designation));



				$developmentalpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$individualpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$workbasedpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$developmental = (count($developmentalpts) > 0) ? array_sum(array_column($developmentalpts, 'points')) : 0;

				$individual    = (count($individualpts) > 0) ? array_sum(array_column($individualpts, 'points')) : 0;

				$workbased     = (count($workbasedpts) > 0) ? array_sum(array_column($workbasedpts, 'points')) : 0;



				$total = $developmental + $individual + $workbased;



				$difference = $totalDB - $total;


				//echo "difference".$difference;echo "<br>";
				//Exists
				/*if (is_numeric($difference) > 0) {      
                   //echo "success";
                   if ($difference== 0){
                   	   $plumberstatus = '1';
                   }  else {
                   //	echo "status two";
                    		$plumberstatus = '2';
                    	}

                } else {                   
                    $plumberstatus = '1';
                    //$plumberstatus = '2';
                }*/
				/* 16/11/2022 */
				if ($difference > 0) {
					$plumberstatus = '2';
				} else {
					$plumberstatus = '1';
					//$plumberstatus = '2';
				}

				//echo "plumberstatus".$plumberstatus; echo "<br>";
				//echo "old_status".$old_status;die;



				if ($plumberstatus != $old_status) {  // Must enter this scenario for update the status

					//echo "not equal to old";die;

					$this->db->update('users_detail', ['status' => $plumberstatus], ['user_id' => $userid]);

					//$this->CC_Model->diaryactivity(['plumberid' => $resultsvalue['id'], 'type' => '5', 'message' => "Set status to " . $this->config->item('plumberstatus')[$plumberstatusval] . " Achieved: " . $total . " / " . $totalDB]);



					$this->CC_Model->diaryactivity(['plumberid' => $resultsvalue['id'], 'type' => '5', 'message' => "Set status to " . $this->config->item('plumberstatus')[$plumberstatus] . " Achieved: " . $total . " / " . $totalDB]);



					if ($plumberstatus == '2') {

						$insertimage1 = '<img src=' . base_url() . 'assets/images/cpdimage.png style="margin-left: -306px !important;">';
						$insertimage2 = '<img src=' . base_url() . 'assets/images/cpdimage1.png style="margin-left: -70px !important;">';
						$name_surname = $resultsvalue['name'] . ' ' . $resultsvalue['surname'];

						$dbexpirydate   = $resultsvalue['expirydate'];
						$minusoneyear   = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));
						$datetime       = date('Y-m-d H:i:s');
						$old_expirydate = $resultsvalue['old_expirydate'];
						$renewaldate    = $resultsvalue['renewal_date'];

						if (date('d-m-Y', strtotime($datetime)) == date('d-m-Y', strtotime($dbexpirydate))) {
							$cyclestart = date('d-m-Y', strtotime('-1 year', strtotime($dbexpirydate)));
							$cycleend   = date('d-m-Y', strtotime($dbexpirydate));
						} elseif (date('d-m-Y', strtotime($datetime)) == date('d-m-Y', strtotime($old_expirydate))) {
							$cyclestart = date('d-m-Y', strtotime('-1 year', strtotime($old_expirydate)));
							$cycleend   = date('d-m-Y', strtotime($old_expirydate));
						} else {
							$cyclestart = date('d-m-Y', strtotime('-1 year', strtotime($dbexpirydate)));
							$cycleend   = date('d-m-Y', strtotime($dbexpirydate));
						}

						/* NEW DESIGN - Admin Notification - 09/11/2023 */
						$adminnotification = $this->Communication_Model->getList('row', ['id' => '26', 'msgstatus' => '1']);

						if ($adminnotification) {
							$postdata['notification_id']    = '26';
							$postdata['plumber_id']     	= $resultsvalue['id'];

							$body    = [
								'{Image 1}' 						=> $insertimage1,
								'{Registration Number}'				=> $resultsvalue['registration_no'],
								'{Current Points}' 					=> $total,
								'{Current Cycle start Year}' 		=> $cyclestart,
								'{Current Cycle end year}' 			=> $cycleend,
								'{Total Target as per designation}' => $difference,
								'{Plumber Name}' 					=> $name_surname,
								'{Image 2}' 						=> $insertimage2
							];

							$postdata['body'] = serialize($body);

							$this->Communication_Model->admin_notification_action($postdata);
						}
						/* NEW DESIGN - Admin Notification - End */

						if ((isset($template['email_active']) && $template['email_active'] == '1')) {

							$array1 = ['{Image 1}', '{Registration Number}', '{Current Points}', '{Current Cycle start Year}', '{Current Cycle end year}', '{Total Target as per designation}', '{Plumber Name}', '{Image 2}'];

							$array2 = [$insertimage1, $resultsvalue['registration_no'], $total, $cyclestart, $cycleend, $difference, $name_surname, $insertimage2];

							$body   = str_replace($array1, $array2, $template['email_body']);



							$this->CC_Model->sentMail($resultsvalue['email'], $template['subject'], $body);
						}



						$cpdsuspenlog = [

							'user_id'     => $resultsvalue['id'],

							'users_email' => $resultsvalue['email'],

							'created_at'  => date('Y-m-d H:i:s'),

						];

						$this->db->insert('cpd_suspend_log', $cpdsuspenlog);
					}
				}
			}
		}

		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	/*public function cpdSuspend()

	{

	    $results = $this->Renewal_Model->getRenewalPlumbers();



	    $settingsCPD = $this->db->select('*')->from('settings_cpd')->get()->result_array();



	    if ($results) {

	        foreach ($results as $resultskey => $resultsvalue) {

	            $designationDB = $this->config->item('designation2')[$resultsvalue['designation']];



	            if ($designationDB == 'Learner Plumber') {

	                $designation = 'learner';

	            } elseif ($designationDB == 'Technical Assistant Practitioner') {

	                $designation = 'assistant';

	            } elseif ($designationDB == 'Technical Operator Practitioner') {

	                $designation = 'operating';

	            } elseif ($designationDB == 'Licensed Plumber') {

	                $designation = 'licensed';

	            } elseif ($designationDB == 'Registered Plumber') {

	                //Qualified Plumber

	                $designation = 'qualified';

	            } elseif ($designationDB == 'Master Plumber') {

	                $designation = 'master';

	            }



	            foreach ($settingsCPD as $key1 => $value1) {

	                $settingsplumberDetails[] = $value1[$designation];

	            }



	            $totalDB = array_sum(array_column($settingsCPD, $designation));



	            $developmentalpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $resultsvalue['expirydate']]);



	            $individualpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $resultsvalue['expirydate']]);



	            $workbasedpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $resultsvalue['expirydate']]);



	            if (count($developmentalpts) > 0) {

	                $developmental = array_sum(array_column($developmentalpts, 'points'));

	            } else {

	                $developmental = 0;

	            }



	            if (count($individualpts) > 0) {

	                $individual = array_sum(array_column($individualpts, 'points'));

	            } else {

	                $individual = 0;

	            }



	            if (count($workbasedpts) > 0) {

	                $workbased = array_sum(array_column($workbasedpts, 'points'));

	            } else {

	                $workbased = 0;

	            }



	            $total = $developmental + $individual + $workbased;



	            $difference = $totalDB - $total;



	            $output = [

	                'user_id'        => $resultsvalue['id'],

	                'users_email'    => $resultsvalue['email'],

	                'designation'    => $designation,

	                'expirydate'     => $resultsvalue['expirydate'],

	                'old_expirydate' => $resultsvalue['old_expirydate'],

	                'renewal_date'   => $resultsvalue['renewal_date'],

	                'total'          => $total,

	                'totalDB'        => $totalDB,

	                'difference'     => $difference,

	            ];



	            echo "<pre>";

	            print_r($output);



	            if ($difference > 0) {

	                echo "CPD Suspend";

	            }

	            echo "<br>";

	        }

	    }

	}*/





	public function generateCpdCertificate()
	{

		$log 			= '';

		$fileName 		= base_url() . 'common/cron/generateCpdCertificate';

		$starttime 		= date('Y-m-d H:i:s');



		$results 		= $this->Renewal_Model->getRenewalPlumbers1();

		$settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();



		if ($results) {

			foreach ($results as $resultskey => $resultsvalue) {



				$designationDB 	= $this->config->item('designation2')[$resultsvalue['designation']];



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



				$developmentalpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$individualpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $resultsvalue['expirydate']]);



				$workbasedpts 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $resultsvalue['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $resultsvalue['expirydate']]);



				if (count($developmentalpts) > 0) $developmental 	= array_sum(array_column($developmentalpts, 'points'));

				else $developmental 	= 0;



				if (count($individualpts) > 0) $individual 	= array_sum(array_column($individualpts, 'points'));

				else $individual 	= 0;



				if (count($workbasedpts) > 0) $workbased 	= array_sum(array_column($workbasedpts, 'points'));

				else $workbased 	= 0;



				$total 			= $developmental + $individual + $workbased;



				$difference = $totalDB - $total;



				if ($difference <= 0) {



					$dbexpirydate 	= $resultsvalue['expirydate'];

					$minusoneyear 	= date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));

					$datetime 		= date('Y-m-d H:i:s');



					$minusoneyearTotime = date('Y-m-d H:i:s', strtotime($minusoneyear));

					$datetimeTotime 	= date('Y-m-d H:i:s', strtotime($datetime));



					if ($minusoneyearTotime > $datetimeTotime) {

						$cyclestart 	= date('d-m-Y', strtotime('-1 year', strtotime($minusoneyear)));

						$cycleend 		= date('d-m-Y', strtotime($dbexpirydate));
					} elseif ($minusoneyearTotime < $datetimeTotime) {

						$cyclestart 	= date('d-m-Y', strtotime($minusoneyear));

						$cycleend 		= date('d-m-Y', strtotime($dbexpirydate));
					} else {

						$cyclestart 	= date('d-m-Y', strtotime($datetime));

						$cycleend 		= date('d-m-Y', strtotime($dbexpirydate));
					}



					$name_surname = $resultsvalue['name'] . ' ' . $resultsvalue['surname'];



					$pdf 		= FCPATH . 'assets/uploads/temp/' . $resultsvalue['name'] . ' ' . $resultsvalue['surname'] . '.pdf';

					$this->pdfcpdcertificate($name_surname, $cyclestart, $cycleend, $pdf);



					$subject 	= 'CPD points certificate';

					$body 		= '';



					$this->CC_Model->sentMail($resultsvalue['email'], $subject, $body, $pdf);

					if (file_exists($pdf)) unlink($pdf);



					$cpdsuspenlog = [

						'user_id' 		=> $resultsvalue['id'],

						'users_email' 	=> $resultsvalue['email'],

						'created_at' 	=> date('Y-m-d H:i:s'),

					];

					$this->db->insert('cpd_cetificate_log', $cpdsuspenlog);
				}
			}
		}

		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function pdfcpdcertificate($plumbername, $cyclestart, $cycleend, $save = '')

	{

		$pagedata['plumbername']	= $plumbername;

		$pagedata['cyclestart'] 	= date('Y', strtotime($cyclestart));

		$pagedata['cycleend'] 		= date('Y', strtotime($cycleend));;



		$html = $this->load->view('pdf/cpd_certificate', (isset($pagedata) ? $pagedata : ''), true);



		$this->pdf->loadHtml($html);

		$this->pdf->setPaper('A3', 'landscape');

		$this->pdf->render();

		$output = $this->pdf->output();



		file_put_contents($save, $output);

		return $save;
	}



	public function cpdyear()

	{

		$fileName 	= base_url() . 'common/cron/cpdyear';

		$starttime 	= date('Y-m-d H:i:s');



		$cpd				= [];

		$master				= [];

		$licensed			= [];

		$operating			= [];

		$assistant			= [];

		$learner			= [];

		$qualified			= [];



		$data	= $this->Systemsettings_Model->getList('row');

		$cpdexplode 	= explode('@@@', $data['cpd']);

		for ($i = 0; $i < 3; $i++) {

			$cpddata			= (isset($cpdexplode[$i])) ? explode('@-@', $cpdexplode[$i]) : [];



			$cpd[]				= (isset($cpddata[1])) ?  $cpddata[1] : '0';

			$master[]			= (isset($cpddata[2])) ?  $cpddata[2] : '0';

			$licensed[]			= (isset($cpddata[3])) ?  $cpddata[3] : '0';

			$operating[]		= (isset($cpddata[4])) ?  $cpddata[4] : '0';

			$assistant[]		= (isset($cpddata[5])) ?  $cpddata[5] : '0';

			$learner[]			= (isset($cpddata[6])) ?  $cpddata[6] : '0';

			$qualified[]		= (isset($cpddata[7])) ?  $cpddata[7] : '0';
		}



		$year = [];

		for ($i = count($cpdexplode) - 1; $i > 2; $i--) {

			$cpddata			= (isset($cpdexplode[$i])) ? explode('@-@', $cpdexplode[$i]) : [];

			if (isset($cpddata[8])) $year[] = $cpddata[8];
		}



		if (!in_array((date('Y') - 1), $year)) {

			$data = [

				'cpd_id' => implode(',', $cpd),

				'master' => implode(',', $master),

				'licensed' => implode(',', $licensed),

				'operating' => implode(',', $operating),

				'assistant' => implode(',', $assistant),

				'learner' => implode(',', $learner),

				'qualified' => implode(',', $qualified),

				'year' => date('Y') - 1

			];



			$this->db->insert('settings_cpd', $data);
		}



		$endtime = date('Y-m-d H:i:s');



		if ($starttime && $endtime) {

			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}

	/*** Start - 15/07/2022 ***/
	public function cpdCycleUpdate()
	{
		$fileName 		= base_url() . 'common/cron/cpdCycleUpdate';
		$starttime 		= date('Y-m-d H:i:s');

		$current_date 	= date('Y-m-d H:i:s');

		$curdate = date('Y-m-d', strtotime($current_date));


		/*$this->db->select('*')->from('cron_log')->where('DATE(start_time)',$curdate)->where('filename',$fileName);
		$logquery = $this->db->get();
		
		if($logquery->num_rows() > 0)
			return false;	*/

		$month = date('m', strtotime($current_date));
		$day = date('d', strtotime($current_date));

		$this->db->select('*')->from('users')->where('MONTH(expirydate)', $month)->where('DAY(expirydate)', $day)->where('type', '3')->where('status', '1');
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$plumbers = $query->result_array();

			foreach ($plumbers as $plumber) {
				$userdata = $this->getUserDetails($plumber['id']);

				// Update plumbers CPD_Cycle
				$this->db->set('cpd_cycle', '`cpd_cycle`+ 1', false);
				$this->db->where_in('cpd_cycle', ['0', '1']);
				$this->db->where('user_id', $plumber['id']);
				$this->db->update('cpd_activity_form');

				$settingsCPD = $this->db->select('*')->from('settings_cpd')->where_in('id', ['1', '2', '3'])->get()->result_array();

				$designationDB = $this->config->item('designation2')[$userdata['designation']];

				if ($designationDB == 'Learner Plumber') {
					$designation = 'learner';
				} elseif ($designationDB == 'Technical Assistant Practitioner') {
					$designation = 'assistant';
				} elseif ($designationDB == 'Technical Operator Practitioner') {
					$designation = 'operating';
				} elseif ($designationDB == 'Licensed Plumber') {
					$designation = 'licensed';
				} elseif ($designationDB == 'Registered Plumber') {
					//Qualified Plumber
					$designation = 'qualified';
				} elseif ($designationDB == 'Master Plumber') {
					$designation = 'master';
				}

				$totalDB = array_sum(array_column($settingsCPD, $designation));

				$developmentalpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userdata['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $userdata['expirydate']]);

				$individualpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userdata['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $userdata['expirydate']]);

				$workbasedpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userdata['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $userdata['expirydate']]);

				$developmental = (count($developmentalpts) > 0) ? array_sum(array_column($developmentalpts, 'points')) : 0;
				$individual    = (count($individualpts) > 0) ? array_sum(array_column($individualpts, 'points')) : 0;
				$workbased     = (count($workbasedpts) > 0) ? array_sum(array_column($workbasedpts, 'points')) : 0;

				$total = $developmental + $individual + $workbased;

				$difference = $totalDB - $total;

				$plumberstatus = ($difference > 0) ? '2' : '1';

				if (($userdata['user_status'] != '3') && ($userdata['user_status'] != '4') && ($userdata['user_status'] != '5')) {
					$this->db->update('users_detail', ['status' => $plumberstatus], ['user_id' => $plumber['id']]);
				}

				$this->CC_Model->diaryactivity(['plumberid' => $plumber['id'], 'type' => '5', 'message' => "Set status to " . $this->config->item('plumberstatus')[$plumberstatus] . " Achieved: " . $total . " / " . $totalDB]);

				/* 09/11/2022 */
				$DBlog = [
					'plumber_id' => $plumber['id'],
					'old_status' => $userdata['user_status'],
					'new_status' => $plumberstatus,
					'created_at' => $starttime,
				];
				$this->db->insert('cpd_cycle_update_log', $DBlog);
			}
		}

		$endtime = date('Y-m-d H:i:s');
		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}
	/*** End ***/

	/*** Start - 11/08/2022 ***/
	public function getCompanyRanking()
	{
		$fileName 	= base_url() . 'common/cron/getCompanyRanking';
		$starttime 	= date('Y-m-d H:i:s');

		$this->db->select('*')->from('company_ranking_order');
		$company_query = $this->db->get();
		$company_rank_result = $company_query->result_array();

		$hasRecord = false;
		if (empty($company_rank_result))
			$hasRecord = true;


		$this->db->select('u.id as company_id,ud.company as company_name,ua.province as province');
		$this->db->from('users u');
		$this->db->join('users_detail ud', 'ud.user_id = u.id');
		$this->db->join('users_address ua', 'ua.user_id=u.id and ua.type="1"', 'left');
		$this->db->where('u.type', '4');
		$this->db->where('u.status!=', '0');
		$query = $this->db->get();
		$result = $query->result_array();

		$companyData = [];
		foreach ($result as $value) {
			$performancepoint = $this->getCompanyPerformancePoint($value['company_id']);
			$value['performance_score'] = (!empty($performancepoint)) ? $performancepoint : '0';
			$companyData[] = $value;
			$sortProvice[$value['province']][] = ['performance_score' => (!empty($performancepoint)) ? $performancepoint : '0'];
		}

		$sortProvice = array_map(function ($element) {
			$sortOrder1 = array_unique(array_column($element, 'performance_score'));
			rsort($sortOrder1);
			return $sortOrder1;
		}, $sortProvice);

		$sortOrder = array_unique(array_column($companyData, 'performance_score'));
		rsort($sortOrder);

		$orderedjsonData = $sqlData = [];
		foreach ($companyData as $jdata) {
			$curProvince = $jdata['province'];

			if ((in_array($jdata['performance_score'], $sortOrder))) {
				$orderN = 0;
				//if($jdata['performance_score'] != 0)
				{
					$orderN = implode('', array_keys($sortOrder, $jdata['performance_score'])) + 1;
				}

				$jdata['national_rank'] = $orderN;
			}

			if ((in_array($jdata['performance_score'], $sortProvice[$curProvince]))) {
				$order = 0;
				//if($jdata['performance_score'] != 0)
				{
					$order = implode('', array_keys($sortProvice[$curProvince], $jdata['performance_score'])) + 1;
				}

				$jdata['regional_rank'] = $order;
			}

			if ($hasRecord == true) {
				$sqlData['insert'][] = $jdata;
			} else {
				if ((in_array($jdata['company_id'], (array_column($company_rank_result, 'company_id'))))) {
					$sqlData['update'][] = $jdata;
				} else
					$sqlData['insert'][] = $jdata;
			}
			$orderedjsonData[] = $jdata;
		}
		if (!empty($sqlData)) {
			if (!empty($sqlData['insert']))
				$this->db->insert_batch('company_ranking_order', $sqlData['insert']);
			if (!empty($sqlData['update']))
				$this->db->update_batch('company_ranking_order', $sqlData['update'], 'company_id');
		}
		$logdata = 'HTTP_USER_AGENT : ' . $_SERVER['HTTP_USER_AGENT'] . ', REMOTE_ADDR : ' . $_SERVER["REMOTE_ADDR"]  . ', HTTP_REFERER :' . ((isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : '');
		$this->CC_Model->sentMail('rani@itflexsolutions.com', "Company Ranking Order", $logdata);

		$endtime = date('Y-m-d H:i:s');

		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}


	public function getCompanyPerformancePoint($userid = null)
	{
		$this->load->model('Companyperformancedetails_Model');

		$performanceData['companydocuploadpoints'] = $this->Companyperformancedetails_Model->getList('all', ['user_id' => $userid, 'status' => ['1']]);

		$totalcompanydocuploadpoints = array_sum(array_column($performanceData['companydocuploadpoints'], 'points'));

		//Licensed
		$designation_licensed = array('6', '4');

		$licensedplumberlist    = $this->Company_Model->getEmpList('all', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'], 'comp_id' => $userid,  'designation' => $designation_licensed]);

		$countlicensedplumberlist = count($licensedplumberlist);

		$licensedempid_results    = array();

		for ($i = 0; $i < count($licensedplumberlist); $i++) {
			$licensedempid_results[$i] = $licensedplumberlist[$i]['user_id'];
		}

		$rollingavg                 = $this->getRollingAverage();
		$date                       = date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));

		if (!empty($licensedempid_results)) {

			$performanceData['getalllicensedplumbersperformancestatus'] = array();
			if ($this->config->item('company_performance_calculation') == 'temporary') {
				$getalllicensedplumbersperformancestatus =  $this->Plumber_Model->performancestatus('all', ['all_plumberid' => $licensedempid_results, 'archive' => '0', 'date' => $date]);
			} else {
				$getalllicensedplumbersperformancestatus = $this->Mycpd_Model->getQueueList('all', ['status' => ['1'], 'all_plumberid' => $licensedempid_results, 'pagestatus' => '1']);
			}
		}

		$getalllicensedplumbersperformancestatus_value = 0;
		if (!empty($getalllicensedplumbersperformancestatus)) {
			$getalllicensedplumbersperformancestatus_value = array_sum(array_column($getalllicensedplumbersperformancestatus, 'points'));
			if ($this->config->item('company_performance_calculation') == 'temporary')
				$getalllicensedplumbersperformancestatus_value = array_sum(array_column($getalllicensedplumbersperformancestatus, 'point'));
		}

		//Non Licensed
		$designation_nonlicensed = array('1', '2', '3', '5');

		$nonlicensedplumberlist    = $this->Company_Model->getEmpList('all', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'], 'comp_id' => $userid, 'designation' => $designation_nonlicensed]);

		$countnonlicensedplumberlist = count($nonlicensedplumberlist);

		$nonlicensedempid_results    = array();

		for ($i = 0; $i < count($nonlicensedplumberlist); $i++) {
			$nonlicensedempid_results[$i] = $nonlicensedplumberlist[$i]['user_id'];
		}

		if (!empty($nonlicensedempid_results)) {

			$performanceData['getallnonlicensedplumbersperformancestatus'] = array();

			if ($this->config->item('company_performance_calculation') == 'temporary') {
				$performanceData['getallnonlicensedplumbersperformancestatus']           = $this->Plumber_Model->performancestatus('all', ['all_plumberid' => $nonlicensedempid_results, 'archive' => '0', 'date' => $date]);
			} else {
				$performanceData['getallnonlicensedplumbersperformancestatus'] = $this->Mycpd_Model->getQueueList('all', ['status' => ['1'], 'all_plumberid' => $nonlicensedempid_results, 'pagestatus' => '1']);
			}
		}

		$getallnonlicensedplumbersperformancestatus_value = 0;
		if (!empty($performanceData['getallnonlicensedplumbersperformancestatus'])) {
			$getallnonlicensedplumbersperformancestatus_value = array_sum(array_column($performanceData['getallnonlicensedplumbersperformancestatus'], 'points'));
			if ($this->config->item('company_performance_calculation') == 'temporary')
				$getallnonlicensedplumbersperformancestatus_value = array_sum(array_column($performanceData['getallnonlicensedplumbersperformancestatus'], 'point'));
		}

		$countlicensed = isset($countlicensedplumberlist) ? $countlicensedplumberlist : 0;

		$countnonlicensed = isset($countnonlicensedplumberlist) ? $countnonlicensedplumberlist : 0;

		$licensedval = 0;
		if (($getalllicensedplumbersperformancestatus_value != 0) && ($countlicensed != 0))
			$licensedval    = $getalllicensedplumbersperformancestatus_value / $countlicensed;

		$nonlicensedval = 0;
		if (($getallnonlicensedplumbersperformancestatus_value != 0) && ($countnonlicensed != 0))
			$nonlicensedval = $getallnonlicensedplumbersperformancestatus_value / $countnonlicensed;


		$add_licensedandnonlicensed = $licensedval + $nonlicensedval;

		$temporary_score = $totalcompanydocuploadpoints + $add_licensedandnonlicensed;

		$overallpoints = $totalcompanydocuploadpoints + $add_licensedandnonlicensed;;

		$current_score = number_format(($overallpoints ?? 0), 2, '.', '');

		$performanceData['performancestatus'] = $current_score;
		if ($this->config->item('company_performance_calculation') == 'temporary')
			$performanceData['performancestatus'] = $temporary_score;

		$overallPerformancePoint = round($performanceData['performancestatus']);

		return $overallPerformancePoint;
	}
	/*** End ***/


	public function updateRewardLevel()
	{
		ini_set('max_execution_time', 300); // 5 minutes
		ini_set('memory_limit', '512M');

		$fileName 		= base_url() . 'common/cron/updateRewardLevel';
		$starttime 		= date('Y-m-d H:i:s');

		$settings = $this->Systemsettings_Model->getList('row');
		$rewards  = $this->Cpdtypesetup_Model->getRewardList('all');

		$this->db->select('u.id,up.cpd_rewards_id,up.cpd_rewards_point')->from('users u')
			->join('users_plumber up', 'up.user_id=u.id', 'left')
			->where_in('u.status ', ['1', '2'])
			->where('up.approval_status', '1');
		//->where('up.user_id','163504');
		$query = $this->db->get();
		$plumbers = $query->result_array();

		//$plumbers = $this->Plumber_Model->getList('all',['type' => '3','approvalstatus'=>'1','status' => ['1', '2']],['users','usersplumber']);
		//echo $this->db->last_query();

		$data['plumbers'] = $plumbers;

		//echo '<pre>';print_r($plumbers);

		if (!empty($plumbers)) {
			foreach ($plumbers as $key => $plumber) {
				$this->db->select('id,user_id,cpdtype_id,cpd_activity,cpd_start_date,points,approved_date,depreciated_value')->from('cpd_activity_form')->where('depreciated_value >', '0')->where('user_id', $plumber['id']);
				$cpd_query = $this->db->get();
				$cpds  = $cpd_query->result_array();
				$plumbers[$key]['cpds'] = $cpds;

				foreach ($cpds as $key1 => $cpd) {
					$currentDate = new DateTime(date('Y-m-d'));

					if (!empty($cpd['approved_date'])) {

						$approved_date = new DateTime($cpd['approved_date']);

						$difference = $currentDate->diff($approved_date);

						$plumbers[$key]['cpds'][$key1]['difference'] = $difference;

						$weight = $cpd['points'] - (($difference->days / $settings['depreciating_duration']) * $cpd['points']);

						$weight = ($weight > 0) ? $weight : 0;
					} else {

						$weight = 0;
						$plumbers[$key]['cpds'][$key1]['difference'] = '';
					}

					$plumbers[$key]['cpds'][$key1]['depreciated_value1'] = $weight;

					$updateData['depreciated_value'] = number_format(($weight ?? 0), 2, '.', '');
					$this->db->where('id', $cpd['id']);
					$this->db->update('cpd_activity_form', $updateData);
				}

				$this->db->select('SUM(depreciated_value) as depreciated_value')->from('cpd_activity_form')->where('user_id', $plumber['id'])->where('depreciated_value >', '0');
				$point_query = $this->db->get();
				$cpdresult = $point_query->row_array();

				$plumbers[$key]['cpdresult'] = $cpdresult;

				$level = '1';
				if ($cpdresult['depreciated_value'] > 0) {
					foreach ($rewards as $reward) {
						if ($cpdresult['depreciated_value'] >= $reward['points'])
							$level = $reward['reward_id'];
					}
				}
				$formatted_depreciated_value = number_format(($cpdresult['depreciated_value'] ?? 0), 2, '.', '');
				$plumbers[$key]['level'] = $level;
				$plumbers[$key]['value'] = $formatted_depreciated_value;
				$updateData1['cpd_rewards_id'] = $level;
				$updateData1['cpd_rewards_point'] = ($formatted_depreciated_value != '') ? $formatted_depreciated_value : 0;
				$this->db->where('user_id', $plumber['id']);
				$this->db->update('users_plumber', $updateData1);

				/* 13/12/2023 */
				if ($plumbers[$key]['cpd_rewards_id'] != $level)
					$this->Cpdtypesetup_Model->update_invoices($plumber['id'], $level);

				/** New CPD Score Calculation method added on 05-12-2025 */
				$this->calculateNewCPDScore($plumber['id']);
			}
		}

		//echo '<pre>';print_r($plumbers);

		$endtime = date('Y-m-d H:i:s');
		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}



	public function updatecardImage()
	{


		$this->db->select('user_id')->from('users_detail')->where('card_front', '')->or_where('card_back', '');
		$query = $this->db->get();
		echo $this->db->last_query();
		$result = $query->result_array();

		if (!empty($result)) {
			foreach ($result as $plumber) {
				$data['user_id'] 			= $plumber['userid'];
				$data['company'] 			= $this->getCompanyList();
				$data['designation2'] 		= $this->config->item('designation3');
				$data['specialisations'] 	= $this->config->item('specialisations');
				$data['settings'] 			= $this->Systemsettings_Model->getList('row');

				$data['result'] = $this->Plumber_Model->getList('row', ['id' => $plumber['userid']], ['users', 'usersdetail', 'usersplumber', 'company']);
				//echo $this->load->view('common/plumber/card', (isset($data) ? $data : ''), true);
			}
		}
	}

	public function send_testSMS()
	{
		$this->sms(['no' => '0723469715', 'msg' => '1Test SMS - Staging Server']);
	}

	public function testSMS()
	{

		$apiKey = '75be29a6-4672-4f7a-99d9-b2d9b5f18de2';
		$apiSecret = 'hHOTWxK0A6eLzx6piLBRkBxSGa/1zHmi';
		$accountApiCredentials = $apiKey . ':' . $apiSecret;

		$base64Credentials = base64_encode($accountApiCredentials);
		$authHeader = 'Authorization: Basic ' . $base64Credentials;

		$authEndpoint = 'https://rest.smsportal.com/Authentication';

		$authOptions = array(
			'http' => array(
				'header'  => $authHeader,
				'method'  => 'GET',
				'ignore_errors' => true
			)
		);
		$authContext  = stream_context_create($authOptions);

		$result = file_get_contents($authEndpoint, false, $authContext);

		$authResult = json_decode($result);

		$status_line = $http_response_header[0];
		preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
		$status = $match[1];

		if ($status === '200') {
			$authToken = $authResult->{'token'};

			echo '<br> auth Token => ' . $authToken;
			echo '<pre>1-';
			print_r($authResult);
		} else {
			echo '<pre>2-';
			print_r($authResult);
		}

		$sendUrl = 'https://rest.smsportal.com/bulkmessages';

		$authHeader = 'Authorization: Bearer ' . $authToken;

		$sendData = '{"sendOptions":{"testMode":true}, "messages" : [ { "content" : "ITF - Audit IT - Test Message from Staging server", "destination" : "0723469715" } ] }';

		$options = array(
			'http' => array(
				'header'  => array("Content-Type: application/json", $authHeader),
				'method'  => 'POST',
				'content' => $sendData,
				'ignore_errors' => true
			)
		);
		$context  = stream_context_create($options);

		$sendResult = file_get_contents($sendUrl, false, $context);

		$status_line = $http_response_header[0];
		preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
		$status = $match[1];

		if ($status === '200') {
			echo '<pre>3-';
			print_r($sendResult);
		} else {
			echo '<pre>4-';
			print_r($sendResult);
		}

		/*$apiKey = '75be29a6-4672-4f7a-99d9-b2d9b5f18de2';
		$apiSecret = 'hHOTWxK0A6eLzx6piLBRkBxSGa/1zHmi';
		$accountApiCredentials = $apiKey . ':' .$apiSecret;

		$base64Credentials = base64_encode($accountApiCredentials);
		echo $base64Credentials;//exit;
		$authHeader = 'Authorization: Basic ' . $base64Credentials;

		$authEndpoint = 'https://rest.mymobileapi.com/Authentication';

		$authOptions = array(
		    'http' => array(
		        'header'  => $authHeader,
		        'method'  => 'GET',
		        'ignore_errors' => true
		    )
		);
		$authContext  = stream_context_create($authOptions);

		$result = file_get_contents($authEndpoint, false, $authContext);

		$authResult = json_decode($result);

		$status_line = $http_response_header[0];
		preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
		$status = $match[1];

		if ($status === '200') { 
		    $authToken = $authResult->{'token'};

		    echo '<br> auth Token => '.$authToken;
		    
		    echo '<pre>1-';print_r($authResult);
		}
		else {
		    echo '<pre>2-';print_r($authResult);
		}

		$sendUrl = 'https://rest.mymobileapi.com/bulkmessages';

		$authHeader = 'Authorization: Bearer ' . $authToken;

		$sendData = '{"sendOptions":{"testMode":true}, "messages" : [ { "content" : "Audit IT - Message from Staging server", "destination" : "6379874215" } ,{ "content" : "Test SMS - Audit IT - Message from Staging server", "destination" : "0723469715" } ] }';

		$options = array(
		    'http' => array(
		        'header'  => array("Content-Type: application/json", $authHeader),
		        'method'  => 'POST',
		        'content' => $sendData
		       // 'ignore_errors' => true
		        //'testMode'  => true
		    )
		);
		$context  = stream_context_create($options);

		$sendResult = file_get_contents($sendUrl, false, $context);

		 echo '<pre>5-';print_r($sendResult);

		$status_line = $http_response_header[0];
		preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
		$status = $match[1];

		if ($status === '200') {
		    echo '<pre>3-';print_r($sendResult);
		}
		else {
		   echo '<pre>4-';print_r($sendResult);
		}*/
	}

	public function testSMS_curl()
	{
		$apiKey = '75be29a6-4672-4f7a-99d9-b2d9b5f18de2';
		$apiSecret = 'hHOTWxK0A6eLzx6piLBRkBxSGa/1zHmi';
		$accountApiCredentials = $apiKey . ':' . $apiSecret;

		$base64Credentials = base64_encode($accountApiCredentials);

		$curl = curl_init();

		curl_setopt_array($curl, [
			CURLOPT_URL => "https://rest.smsportal.com/v2/Authentication",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "GET",
			CURLOPT_HTTPHEADER => [
				"Authorization: BASIC " . $base64Credentials,
				"accept: application/json"
			],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "cURL Error #:" . $err;
		} else {
			echo '<pre>';
			print_r($response);
		}

		$authResponse = json_decode($response);



		$curl1 = curl_init();

		curl_setopt_array($curl1, [
			CURLOPT_URL => "https://rest.smsportal.com/v2/BulkMessages",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "{\"sendOptions\":{\"testMode\":true},\"messages\":[{\"content\":\"Test SMS - ITF\",\"destination\":\"6379874215\"},{\"content\":\"Test SMS - ITF\",\"destination\":\"0723469715\"}]}",
			CURLOPT_HTTPHEADER => [
				"Authorization: " . $authResponse->token,
				"accept: application/json",
				"content-type: text/json"
			],
		]);

		$response1 = curl_exec($curl1);
		$err1 = curl_error($curl1);

		curl_close($curl1);

		if ($err1) {
			echo "cURL Error #:" . $err1;
		} else {
			echo '<pre>';
			print_r($response1);
		}
	}

	/* Temporary Script */
	public function create_IDcard()
	{

		$this->db->select('u.id,ud.card_front,ud.card_back')->from('users u')
			->join('users_detail ud', 'u.id = ud.user_id', 'left')
			->join('users_plumber up', 'u.id = up.user_id', 'left')
			->where('u.type', '3')
			->where_in('u.status', ['1', '2'])
			->where('up.approval_status', '1');
		$this->db->group_start();
		$this->db->where('ud.card_front', '')->or_where('ud.card_back', '');
		$this->db->group_end();
		$query = $this->db->get();
		$plumber = $query->row_array();

		/*echo $this->db->last_query();

    	echo '<pre>';print_r($plumber);
    	exit;*/

		if (!empty($plumber)) {
			$data['user_id'] 			= $plumber['id'];
			$data['company'] 			= $this->getCompanyList();
			$data['designation2'] 		= $this->config->item('designation3');
			$data['specialisations'] 	= $this->config->item('specialisations');
			$data['settings'] 			= $this->Systemsettings_Model->getList('row');

			$data['result'] = $this->Plumber_Model->getList('row', ['id' => $plumber['id']], ['users', 'usersdetail', 'usersplumber', 'company']);
			$data['plugins']				= ['validation', 'datepicker', 'inputmask', 'select2', 'sweetalert'];
			$html = $this->load->view('common/plumber/card_update', (isset($data) ? $data : ''), true);
			echo $html;
		} else {
			echo 'Card Exported';
			exit;
		}
	}

	public function store_card()
	{
		$data = $this->input->post();
		$response = 'Failed';
		if ((isset($data['card_front']) && $data['card_front'] != '') || (isset($data['card_back']) && $data['card_back'] != '')) {
			if (!empty($data)) {
				$card_back = $card_front = '';
				if (isset($data['card_front']) && $data['card_front'] != '') {
					$base64		= $data['card_front'];
					$extension 	= 'png';
					$image 		= base64_decode($base64);
					$image_name = md5(uniqid(rand(), true));
					$filename 	= $image_name . '.' . $extension;
					$file 		= $filename;

					$path 		= FCPATH . 'assets/uploads/plumber/' . $data['user_id'] . '/';

					if (!is_dir($path)) {
						mkdir($path, 0777, true);
					}

					file_put_contents($path . $filename, $image);
					$card_front = $file;
					$updateData['card_front'] =  $card_front;
				}
				if (isset($data['card_back']) && $data['card_back'] != '') {
					$base64		= $data['card_back'];
					$extension 	= 'png';
					$image 		= base64_decode($base64);
					$image_name = md5(uniqid(rand(), true));
					$filename 	= $image_name . '.' . $extension;
					$file 		= $filename;

					$path 		= FCPATH . 'assets/uploads/plumber/' . $data['user_id'] . '/';
					$directory 	= dirname(__DIR__, 3);

					if (!is_dir($path)) {
						mkdir($path, 0777, true);
					}

					file_put_contents($path . $filename, $image);
					$card_back = $file;
					$updateData['card_back'] =  $card_back;
				}
				if ($updateData != '') {
					/*$updateData = [
							'card_front'=> $card_front,
							'card_back'	=> $card_back
						];*/

					$userscard = $this->db->update('users_detail', $updateData, ['user_id' => $data['user_id']]);
					$response = 'success';
				}
			}
		}
		echo $response;
		exit;
	}

	public function convertImage()
	{
		$cardurl = "https://www.dm.gov.ae/";
		$imageurl 	= $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/test1.png';
		$output 	= shell_exec('wkhtmltoimage --quality 100 --width 1920 --height 1080 ' . $cardurl . ' ' . $imageurl); //shell_exec('wkhtmltoimage width 800"height 600'.$cardurl.' '.$imageurl);
	}

	public function updateInvoice_temp()
	{
		$fileName 		= base_url() . 'common/cron/updateRewardLevel';
		$starttime 		= date('Y-m-d H:i:s');

		$settings = $this->Systemsettings_Model->getList('row');
		$rewards  = $this->Cpdtypesetup_Model->getRewardList('all');

		$user_id = '163504';

		if (!empty($user_id)) {
			$plumbers = $this->Plumber_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'usersplumber']);

			$level = $plumbers['cpd_rewards_id'];

			$this->Cpdtypesetup_Model->update_invoices($user_id, $level);
		}
	}

	public function nonrenewal_temp()
	{
		// $this->db->select('inv_id');
		// $this->db->from('renewal_invoice');
		// // $this->db->join('invoice AS i', 'BINARY TRIM(i.internal_inv) = TRIM(rv.inv_id)', 'LEFT');
		// $query = $this->db->get();
		// $data = $query->result_array();

		// $data_id = [];
		// foreach($data as $id)
		// {
		// 	array_push($data_id, $id['inv_id']);
		// }
		$this->db->select('*');
		$this->db->from('invoice');
		// $this->db->where_in('internal_inv', $data_id);
		$this->db->where('inv_id', '3093');
		$query 		= $this->db->get();
		$results 	= $query->result_array();

		// print_r($results);exit();
		$request['description'] = 'Late Renewal Invoice';

		$completed_inv 	= [];
		$error_inv 		= [];
		foreach ($results as $result) {
			// print_r($result);exit();
			$userdata	= 	$this->Plumber_Model->getList('row', ['id' => $result['user_id']], ['users', 'usersdetail', 'usersplumber']);
			// print_r($userdata);exit();
			if ($userdata['type'] == 3) {
				// $this->db->update('invoice',$request,['inv_id' => $result['inv_id']]);
				$this->generaterenewalpdf($result['inv_id']);
				array_push($completed_inv, $result['internal_inv']);
			} else {
				array_push($error_inv, $result['internal_inv']);
			}

			break;
		}
		echo "Completed";
		echo "<pre>";
		print_r($completed_inv);
		echo "Error";
		print_r($error_inv);
	}

	public function companycoccompliancenotice()
	{
		$curr_date 	= date('d');
		$curr_month = date('m');
		$curr_year  = date('Y');
		// print_r($curr_date);
		$cron_file 	= $this->db->select('executed_date')->from('company_coc_compliance_log')->order_by('id', 'DESC')->limit(1)->get()->row_array();
		$cron_date  = isset($cron_file['executed_date']) ? $cron_file['executed_date'] : '';
		$cron_day   = $cron_month = $cron_year = '';
		if ($cron_date != '') {
			$date 		= explode('-', $cron_date);
			$cron_day   = $date[2];
			$cron_month = $date[1];
			$cron_year 	= $date[0];
		}

		if ($cron_date == '' || (($cron_day <= $curr_date) && ($cron_month < $curr_month) && ($cron_year <= $curr_year))) {
			// print_r('working');exit();
			$request2['start_time'] 	= date('Y-m-d H:i:s');
			$request['executed_date'] 	= date('Y-m-d');
			$results 	= $this->Users_Model->getcompanyUserDetails('all', ['type' => '4', 'status' => '1']);
			// echo "<pre>";print_r($results);exit();
			$comp_list  = [];
			foreach ($results as $result) {

				$designation  	= $this->Company_Model->getEmpList('count', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'comp_id' => $result['id'], 'designation' => ['4', '6']]);
				$status  	 	= $this->Company_Model->getEmpList('count', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'comp_id' => $result['id'], 'designation' => ['4', '6'], 'status' => ['3', '4', '6']]);

				if ($designation == '0' || ($status == $designation)) {
					$template = $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '31'])->get()->row_array();
					$array1 	= ['{Company Name}', '{company contact number}'];
					$array_1 	= ['{Company Name}', '{Suburb}', '{City}', '{Province}'];

					$array2 	= [$result['company'], $result['mobile_phone']];
					$array_2 	= [$result['company'], $result['suburbname'], $result['cityname'], $result['provincename']];

					$body 		= str_replace($array1, $array2, $template['email_body']);
					$subject 	= str_replace($array_1, $array_2, $template['subject']);
					$this->CC_Model->sentMail($result['email'], $subject, $body);

					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '31', 'smsstatus' => '1']);
					if ($smsdata) {
						$sms_array 	= ['{Company Name}', '{company contact number}'];
						$sms_array2 = [$result['company'], $result['mobile_phone']];
						$sms 		= str_replace($sms_array, $sms_array2, $smsdata['sms_body']);
						$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
					}

					array_push($comp_list, $result['id']);
					$request1['coc_compliance'] = '1';
					$request1['compliance_email_counter'] = '1';
					$this->db->update('users_company', $request1, ['user_id' => $result['id']]);
				} else {
					$request1['coc_compliance'] = '0';
					$request1['compliance_email_counter'] = '0';
					$this->db->update('users_company', $request1, ['user_id' => $result['id']]);
				}
			}
			$request['company_list'] = implode(',', $comp_list);
			$request2['end_time'] 	= date('Y-m-d H:i:s');
			$request2['filename'] 	= 'https://www.staging.audit-it.co.za/common/cron/companycoccompliancenotice';
			$this->db->insert('company_coc_compliance_log', $request);
			$this->db->insert('cron_log', $request2);
		}
	}

	// public function coc_count_update()
	// {
	// 	// $coc_count = $this->db->select('*')->from('coc_count')->like('count', '-')->get()->result_array();
	// 	$coc_count = $this->db->select('*')->from('coc_count')->where_in('user_id', ['163560','163726'])->get()->result_array();
	// 	print_r($coc_count);exit();

	// 	foreach ($coc_count as $result) {
	// 		$userdata1			= 	$this->db->select('coc_purchase_limit')->from('users_detail')->where('user_id', $result['user_id'])->get()->row_array();
	// 		$coc_purchase_limit = $userdata1['coc_purchase_limit'];
	// 		$orderquantity 		= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $result['user_id']]);
	// 		$userorderstock = array_sum(array_column($orderquantity, 'quantity'));
	// 		$log_coc		= $this->Coc_Model->getCOCList('count', ['user_id' => $result['user_id'], 'coc_status' => ['4','5']]);
	// 		$count  = $coc_purchase_limit - ($userorderstock +$log_coc);

	// 		$this->db->set('count', $count, FALSE)->where('user_id', $result['user_id'])->update('coc_count');

	// 	}

	// 	exit();

	// }

	public function late_renewal_invoice()
	{
		$this->db->select('rv.internal_inv AS internal_rinvoice,rv.inv_id AS invoice,rv.reg_no, i.inv_id AS invoice_id, i.internal_inv, i.user_id, i.discount_percentage');
		$this->db->from('corrected_renewal_invoice rv');
		$this->db->join('invoice i', 'BINARY TRIM(i.inv_id) = TRIM(rv.inv_id)');
		$this->db->where('i.description !=', 'Late Renewal Invoice');
		$query = $this->db->get();
		$data = $query->result_array();

		echo $this->db->last_query();
		exit();

		$this->db->select('amount');
		$this->db->from('rates');
		$this->db->where('id', '10');
		$lateamount_result = $this->db->get()->row_array();
		$lateamount = $lateamount_result['amount'];

		$this->db->select('vat_percentage');
		$this->db->from('settings_details');
		$this->db->where('id', '1');
		$vats = $this->db->get()->row_array();
		$vat = $vats['vat_percentage'];

		$request['description'] = 'Late Renewal Invoice';

		$completed_inv 	= [];
		$error_inv 		= [];
		foreach ($data as $result) {
			echo $result['invoice_id'];
			$userdata	= 	$this->Plumber_Model->getList('row', ['id' => $result['user_id']], ['users', 'usersdetail', 'usersplumber']);
			if ($userdata['type'] == 3 && ($result['reg_no'] == $userdata['registration_no'])) {
				$rate 		=  $lateamount;
				$discount_percentage = $result['discount_percentage'];
				$discount = 0;
				if ($discount_percentage > 0) {
					$discount = $rate * ($discount_percentage / 100);
					$discount = round($discount, 2);

					$request1['discount_amount']  = $discount;
					$request1['discount_percentage']  = $discount_percentage;
				}
				$rate = $rate - $discount;

				$vat_lateamount = $lateamount * $vat / 100;
				$vat_lateamount = round($vat_lateamount, 2);
				$total_lateamount = $vat_lateamount + $lateamount;

				$vat_amount = $rate * $vat / 100;
				$vat_amount = round($vat_amount, 2);
				$total 		= $vat_amount + $rate;
				$currentdate = date('Y-m-d H:i:s');

				$request1['user_id'] 		= $result['user_id'];
				$request1['quantity'] 		= '1';
				$request1['status'] 		= '0';
				$request1['cost_value'] 	= $lateamount;/* NEW CPD - 28/02/2022 */ //$rate
				$request1['coc_type'] 		= '0';
				$request1['delivery_type'] 	= '2';
				$request1['total_due'] 		= $total_lateamount;
				$request1['vat'] 			= $vat_lateamount;
				$request1['inv_id'] 		= $result['invoice_id'];
				$request1['created_at'] 	= $currentdate;
				$request1['created_by'] 	= $result['user_id'];

				$this->db->insert('coc_orders', $request1);

				if ($result['description'] == 'Renewal Fee') {
					$this->db->update('invoice', $request, ['inv_id' => $result['invoice_id']]);
					$this->generaterenewalpdf($result['invoice_id']);
					array_push($completed_inv, $result['internal_inv']);
				} else {
					array_push($error_inv, $result['internal_inv']);
				}

				exit();
			}
		}
		echo "Completed";
		echo "<pre>";
		print_r($completed_inv);
		echo "Error";
		print_r($error_inv);
	}

	public function nonsubmitted_email_notification()
	{
		$request1['start_time'] = date('Y-m-d H:i:s');
		$interval_date 			= date('Y-m-d', strtotime('-14days'));
		// echo $interval_date;exit();
		$this->db->select('*');
		$this->db->from('users u');
		$this->db->where('u.formstatus =', '0');
		$this->db->where('u.type =', '4');
		$this->db->where('DATE(u.created_at)', $interval_date);
		$query = $this->db->get();
		$company_data = $query->result_array();
		// echo "<pre>";print_r($company_data);exit();
		// echo $this->db->last_query();exit();

		$this->db->select('*');
		$this->db->from('users u');
		$this->db->where('u.formstatus =', '0');
		$this->db->where('u.type =', '3');
		$this->db->where('DATE(u.created_at)', $interval_date);
		$query = $this->db->get();
		$plumber_data = $query->result_array();
		// echo $this->db->last_query();exit();


		$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1'])->where_in('id', ['29', '30'])->get()->result_array();
		$plumber_content 	= $template[0];
		$company_content 	= $template[1];
		$company_sms 		= $this->Communication_Model->getList('row', ['id' => '30', 'smsstatus' => '1']);
		$plumber_sms 		= $this->Communication_Model->getList('row', ['id' => '29', 'smsstatus' => '1']);

		$company_list 		= [];
		$plumber_list 		= [];
		foreach ($company_data as $data) {
			$characters 	= '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ$@';
			$characters_length = strlen($characters);
			$access_token 	= '';

			for ($i = 0; $i < 10; $i++) {
				$access_token .= $characters[rand(0, $characters_length - 1)];
			}
			$access_date 	= date('Y-m-d H:i:s', strtotime('+2 days'));
			// print_r($access_token);exit();
			$this->db->update('users', ['access_token' => $access_token, 'reminder_at' => $access_date], ['id' => $data['id']]);
			$link 		= '<a href="' . base_url() . 'login/nonsubmitted/company/' . $access_token . '">Complete your profile<a>';
			// $link 		= '<a href="https://www.staging.audit-it.co.za/login/company">Complete your profile<a>';
			$result 	= $this->Users_Model->getUserDetails('row', ['id' => $data['id']]);
			// print_r($link);exit();
			$array1 	= ['{Company Name}', '{company contact number}'];
			$array_1 	= ['{Contact Person}', '{Company Name}', '{Complete your profile}'];
			// print_r($result);
			$array2 	= [$result['company'], $result['mobile_phone']];
			$array_2 	= [$result['company'], $result['company'], $link];

			$subject 		= str_replace($array1, $array2, $company_content['subject']);
			$body 	= str_replace($array_1, $array_2, $company_content['email_body']);

			// print_r($body);exit();
			$this->CC_Model->sentMail($result['email'], $subject, $body);
			$log_data 	= [
				'user_id' 	=> $result['id'],
				'email' 	=> $result['email'],
				'role_type' => '4',
				'mail_type' => '1',
				'mail_triggerred_on' => date("Y-m-d H:i:s"),
			];
			$this->db->insert('email_log', $log_data);
			// exit();
			if ($company_sms) {
				$sms_array 	= ['{Company Name}', '{company contact number}'];
				$sms_array2 = [$result['company'], $result['mobile_phone']];
				$sms 		= str_replace($sms_array, $sms_array2, $company_sms['sms_body']);
				$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
			}

			array_push($company_list, $result['id']);
		}
		// exit();
		foreach ($plumber_data as $data) {
			$characters 	= '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ$@';
			$characters_length = strlen($characters);
			$access_token 	= '';

			for ($i = 0; $i < 10; $i++) {
				$access_token .= $characters[rand(0, $characters_length - 1)];
			}
			$access_date 	= date('Y-m-d H:i:s', strtotime('+2 days'));
			// print_r($access_token);exit();
			$this->db->update('users', ['access_token' => $access_token, 'reminder_at' => $access_date], ['id' => $data['id']]);
			$link 		= '<a href="' . base_url() . 'login/nonsubmitted/plumber/' . $access_token . '">Complete your profile<a>';
			$result 	= $this->Users_Model->getUserDetails('row', ['id' => $data['id']]);
			// print_r($result);exit();
			$array1 	= ['{Plumber Name}', '{Complete your profile}'];
			$array_1 	= ['{Plumber Name}'];

			$array2 	= [$result['name'], $link];
			$array_2 	= [$result['name']];

			$body 		= str_replace($array1, $array2, $plumber_content['email_body']);
			$subject 	= str_replace($array_1, $array_2, $plumber_content['subject']);
			$this->CC_Model->sentMail($result['email'], $subject, $body);
			$log_data 	= [
				'user_id' 	=> $result['id'],
				'email' 	=> $result['email'],
				'role_type' => '3',
				'mail_type' => '1',
				'mail_triggerred_on' => date("Y-m-d H:i:s"),
			];
			$this->db->insert('email_log', $log_data);
			if ($plumber_sms) {
				$sms_array 	= ['{Plumber Name}'];
				$sms_array2 = [$result['name']];
				$sms 		= str_replace($sms_array, $sms_array2, $plumber_sms['sms_body']);
				$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
			}

			array_push($plumber_list, $result['id']);
		}
		$request1['end_time'] 	= date('Y-m-d H:i:s');
		$request1['filename'] 	= base_url() . 'common/cron/nonsubmitted_email_notification';
		$this->db->insert('cron_log', $request1);

		// print_r($plumber_content);exit();

		// echo '<pre>';print_r($company_list);exit();
	}

	public function remove_nonsubmitted_users()
	{
		// echo base_url();exit();
		$request1['start_time'] = date('Y-m-d H:i:s');
		$interval_date 	= date('Y-m-d', strtotime('-30days'));

		$this->db->select('*');
		$this->db->from('users u');
		$this->db->where('u.formstatus', '0');
		$this->db->where_in('u.type', ['3', '4']);
		$this->db->where('DATE(u.created_at) <=', $interval_date);
		$this->db->where('u.status !=', '2');
		$query = $this->db->get();
		$results = $query->result_array();
		print_r($results);
		exit();
		$request['status'] = '2';
		foreach ($results as $result) {
			// $this->db->update('users', $request, ['id' => $result['id']]);
			// print_r($result);exit();
			$this->db->insert('deleted_users', $result);
			if ($result['id'] != '') {
				$this->db->delete('users', ['id' => $result['id']]);
			}
		}

		$request1['end_time'] 	= date('Y-m-d H:i:s');
		$request1['filename'] 	= 'https://www.staging.audit-it.co.za/common/cron/remove_nonsubmitted_users';
		$this->db->insert('cron_log', $request1);
	}


	/* 12/08/2024 - Rani */
	public function complusoryAudtitArchive()
	{
		$fileName 		= base_url() . 'common/cron/complusoryAudtitArchive';
		$starttime 		= date('Y-m-d H:i:s');

		$results 		= $this->Auditor_Model->getlisting('all', ['pagestatus' => 1]);

		if (count($results) > 0) {
			foreach ($results as $result) {
				if ($result['completed'] >= $result['allocation']) {
					$request['status'] = '2';
					$request['updated_at'] = date("Y-m-d H:i:s");
					$request['updated_by'] = 0;
					$this->db->update('compulsory_audit_listing', $request, ['id' => $result['calid']]);
				}
			}
		}

		$endtime = date('Y-m-d H:i:s');
		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}

	public function registration_invoice($id = '')
	{
		$response  	= '0';
		// print_r($id);exit();
		// $post 		= $this->input->post();
		$result		= $this->Accounts_Model->getDetails($id);
		$settings 	= $this->Systemsettings_Model->getList('row');
		$userid 	= $id;
		$adminid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$fileName 	= base_url() . 'admin/plumber/index/registration_invoice';

		$log = '';
		// print_r($result);exit();
		foreach ($result as $data) {
			$designation 		= $data['designation'];
			$renewal_date1 		= $data['expirydate'];

			$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
			// print_r($userdata1);exit();
			$otherfee 	= 	$this->invoiceotherfee($userdata1);
			/* 10/05/2023 */
			if ($designation == '4') {
				$otherfee['assessmentfee'] = $this->getRates($this->config->item('assessmentfee'));
			}
			/* 16-05-2026 */
			if (in_array($designation, ['2', '3'])) {
				$otherfee['adminfee'] = $this->getRates($this->config->item('adminfee'));
			}

			$result = $this->Renewal_Model->updatedata($userid, $designation, '5', '', '', $otherfee);
			$invoice_id = $result['invoice_id'];

			$log	.= $userid . '-' . $invoice_id . '-' . date('d-m-Y') . PHP_EOL;

			if ($invoice_id) {
				$inv_id 			= $invoice_id;

				$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
				$designation =	$this->config->item('designation2')[$rowData['designation']];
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
					$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Manually generated registration invoice', $invoice_id);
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
		return true;
	}

	public function cancelregistration_invoice()
	{

		$result = $this->db->select('*')
			->from('invoice')
			->like('description', 'Registration Fee')
			->where(['status' => '0'])
			->where(['order_status !=' => '2'])
			->where('created_at <', '2024-09-01')
			->limit(1)
			->get()
			->result_array();

		// echo "<pre>";print_r($result);exit();

		foreach ($result as $value) {
			$this->registration_invoice($value['user_id']);
			$this->db->update('invoice', ['order_status' => '2'], ['inv_id' => $value['inv_id']]);
		}
	}

	public function cancelrenewal_invoice()
	{
		$result = $this->db->select('*')
			->from('invoice inv')
			->join('users_address ua', 'ua.user_id = inv.user_id')
			->where('ua.type', '3')
			->where('ua.address !=', '')
			->where('inv.status', '0')
			->like('inv.description', 'Late Renewal Fee')
			->where('inv.order_status !=', '2')
			->where('inv.created_at <', '2024-09-01')
			->get()
			->result_array();
		// echo $this->db->last_query();
		// echo "<pre>";print_r($result);exit();

		foreach ($result as $data) {
			echo "<pre>";
			echo $data['inv_id'];
			// $this->db->update('invoice',['order_status' => '2'], ['inv_id' => $data['inv_id']]);
			// exit();
			$result = $this->generate_renewal($data['user_id'], $data['inv_id']);
			if ($result == true) {
				$this->db->update('invoice', ['order_status' => '2'], ['inv_id' => $data['inv_id']]);
				echo $data['inv_id'];
				echo "<pre>";
				echo $data['user_id'];
				exit();
			}
		}
	}

	public function generate_renewal($id = '', $inv__id = '')
	{
		// $post 		= $this->input->post();
		$result		= $this->Accounts_Model->getDetails($id);
		$settings 	= $this->Systemsettings_Model->getList('row');
		$userid 	= $id;
		$adminid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$fileName 	= base_url() . 'admin/plumber/index/triggerrenewal';
		$log 		= '';
		if ($result) {
			// print_r($result);exit();

			foreach ($result as $data) {
				$designation 		= $data['designation'];
				$renewal_date1 		= $data['expirydate'];
				$rdate 				= strtotime($renewal_date1);
				$new_date 			= strtotime('+ 1 year', $rdate);
				$renewal_date 		= date('d/m/Y', $new_date);

				$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
				$otherfee 	= 	$this->invoiceotherfee($userdata1);
				$lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where(['user_id' => $userid, 'inv_id' => $inv__id, 'description' => 'Late Penalty Fee'])->get()->row_array();
				// print_r($lateamount_result);exit();
				if ($lateamount_result) {
					$insert_result = $this->Renewal_Model->updatedata($userid, $designation, '4', '', '', $otherfee, 'noinvoice', 'customfunction');
					// print_r($insert_result);exit();
					$invoice_id   = $insert_result['invoice_id'];
					$cocorder_id2 = $insert_result['cocorder_id2'];
					if ($invoice_id) {
						$inv_id = $invoice_id;

						$orders      = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $invoice_id])->get()->row_array();
						$rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
						$designation = $this->config->item('designation2')[$rowData['designation']];

						$lateamount_result = $this->db->select('*')->from('coc_orders')->where(['id' => $cocorder_id2])->get()->row_array();
						$lateamount        = $lateamount_result['cost_value'];
						$total_lateamount  = $lateamount_result['total_due'];
						$vat_lateamount    = $lateamount_result['vat'];
						$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
						$description_line  	= $desc_line['description'];
						if ($description_line == '') {
							$items['description'] = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
							$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
						}
						$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);
					}
				} else {
					$result = $this->Renewal_Model->updatedata($userid, $designation, '2', '', '', $otherfee, '');
					$invoice_id = $result['invoice_id'];
					$cocorder_id = $result['cocorder_id'];


					if ($invoice_id) {
						$inid 				= $cocorder_id;
						$inv_id 			= $invoice_id;

						// $orders = $this->db->select('*')->from('coc_orders')->where(['inv_id' => $invoice_id])->get()->row_array();//
						$orders = $this->db->select('cocod.coc_type, cocod.created_at, cocod.quantity, cocod.inv_id')->from('coc_orders as cocod')->where(['cocod.inv_id' => $invoice_id])->get()->row_array();
						$lateamount_result = $this->db->select('cost_value,total_due,vat,discount_percentage,discount_amount,id')->from('coc_orders')->where(['id' => $cocorder_id])->get()->row_array();
						$lateamount_data = $this->db->select('amount')->from('rates')->where(['id' => 10])->get()->row_array();
						$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

						$lateamount = $lateamount_data['amount'];
						$total_lateamount = $lateamount_result['total_due'];


						$vat_lateamount = $lateamount_result['vat'];
						$designation =	$this->config->item('designation2')[$rowData['designation']];

						$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
						$description_line  	= $desc_line['description'];
						if ($description_line == '') {
							$items['description'] = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
							$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
						}
						$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
					}
				}
			}
			return true;
		}
		return false;
	}

	public function cancelcoc_invoice()
	{
		$result = $this->db->select('*')
			->from('invoice inv')
			->where('inv.status', '0')
			->where('inv.coc_type ', '2')
			->where('inv.delivery_type != ', '1')
			->where('inv.order_status !=', '2')
			->where('inv.created_at <', '2024-09-01')
			->order_by('inv.inv_id', 'desc')
			->get()
			->result_array();
		// echo "<pre>";print_r($result);exit();
		foreach ($result as $data) {
			echo "<pre>";
			echo $data['inv_id'];

			$result = $this->generate_coc($data);
			if ($result == true) {
				$this->db->update('invoice', ['order_status' => '2'], ['inv_id' => $data['inv_id']]);
				echo $data['inv_id'];
				echo "<pre>";
				echo $data['user_id'];
				exit();
			}
		}
	}

	public function generate_coc($data = '')
	{
		// print_r($data);exit();
		$settings 		= 	$this->Systemsettings_Model->getList('row');
		// $requestData 	= 	$data;


		$requestData 	= 	$this->db->select('*')->from('coc_orders')->where('inv_id', $data['inv_id'])->get()->row_array();
		$userid 		=	$data['user_id'];

		if ($requestData != '') {

			if ($requestData['coc_type'] == '1') {
				$cocname 		= 'Electronic';
				$coc_type_id 	= '14';
			} elseif ($requestData['coc_type'] == '2') {
				$cocname 		= 'Paper-Based';
				$coc_type_id 	= '13';
			}
			if ($this->settings['cpd_mode'] == '1') {

				$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $data['discount_percentage'];
				$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $data['discount_amount'];
			}
			$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id', $coc_type_id)->get()->row_array();
			$cost_value = $requestData['quantity'] * $PDF_rate['amount'];
			$total_due 	= $cost_value;
			if (isset($data['discount_amount'])) {
				$total_due 	= $total_due - $data['discount_amount'];
			}
			$total_due 	= $total_due + $requestData['vat'];
			$requestData1['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData1['user_id']		= 	$userid;
			$requestData1['vat']			= 	$requestData['vat'];
			$requestData1['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData1['total_cost'] 	= 	$data['total_cost'];
			$requestData1['created_at']	= 	date('Y-m-d H:i:s');
			$requestData1['inv_type']	= 	1;
			$requestData1['coc_type']	= 	$requestData['coc_type'];
			if ($requestData['coc_type'] == '1') $requestData1['order_status'] = '1';




			$this->db->insert('invoice', $requestData1);
			$inv_id 		= $this->db->insert_id();

			if ($this->settings['cpd_mode'] == '1')
				$cpdresult1 = $this->db->update('invoice', $cpddata1, ['inv_id' => $inv_id]);


			$requestData2['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData2['user_id']		= 	$userid;
			$requestData2['created_by']		= 	$userid;
			$requestData2['created_at']		= 	date('Y-m-d H:i:s');
			$requestData2['updated_at']		=	$requestData2['created_at'];
			$requestData2['status']			= 	'0';
			$requestData2['inv_id']			= 	$inv_id;
			$requestData2['coc_type']		= 	$requestData['coc_type'];
			$requestData2['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData2['cost_value']		= 	$cost_value;
			$requestData2['quantity']		= 	$requestData['quantity'];
			$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
			$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
			$requestData2['vat']			= 	$requestData['vat'];
			$requestData2['total_due']		= 	$total_due;
			$requestData2['payment_date']	= 	date('Y-m-d');

			$this->db->insert('coc_orders', $requestData2);
			$coc_order_id 	= $this->db->insert_id();

			if ($this->settings['cpd_mode'] == '1')
				$cpdresult2 = $this->db->update('coc_orders', $cpddata, ['id' => $coc_order_id]);

			$coc_count = $this->db->select('count')->from('coc_count')->where('user_id', $userid)->get()->row_array();

			$requestData0['count'] 			= 	$coc_count['count'] - $requestData['quantity'];
			$requestData0['user_id']		= 	$userid;
			$requestData0['created_by']		= 	$userid;
			$requestData0['created_at']		= 	date('Y-m-d H:i:s');


			$insert_id 				= 	$this->db->select('id,inv_id')->from('coc_orders')->order_by('id', 'desc')->get()->row_array();
			$userdata1				= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);

			if ($insert_id) {

				$partialdescription = '';



				$inid 			= $coc_order_id;

				if (isset($request['admin_status'])) unset($request['admin_status']);


				$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
				$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id', 'desc')->get()->row_array();
				$currency   = $this->config->item('currency');

				$invoice_data['inv_id']		= $inv_id;
				$invoice_data['description'] = 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
				$invoice_data['quantity'] 	= $requestData['quantity'];
				$invoice_data['cost_value'] = round($PDF_rate['amount'], 2);
				$invoice_data['total'] 		= $total_due;
				$this->db->insert('invoice_line_items', $invoice_data);
				if ($requestData['coc_type'] == '2') {
					if ($data['delivery_type'] == '1') {
						$delivery_method = 24;
					} elseif ($data['delivery_type'] == '2') {
						$delivery_method = 17;
					} elseif ($data['delivery_type'] == '3') {
						$delivery_method = 2;
					} else {
						$delivery_method = '';
					}
					$delivery_rate 	= 	$this->db->select('amount')->from('rates')->where('id', $delivery_method)->get()->row_array();
					$deliverrate 	= number_format((($delivery_rate['amount'] ?? 0) * 100) / 100, 2, ".", "");
					if ($requestData['delivery_type'] != '1' && $deliverrate != 0) {
						$total_due 	= $total_due + $deliverrate;
						$this->db->update('coc_orders', ['total_due' => $total_due], ['inv_id' => $inv_id]);
						$invoice_data1['inv_id']		= $inv_id;
						$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
						$invoice_data1['type']			= '7';
						$invoice_data1['quantity'] 		= '';
						$invoice_data1['cost_value'] 	= $deliverrate;
						$invoice_data1['total'] 		= $deliverrate;
						$this->db->insert('invoice_line_items', $invoice_data1);
					}
				}

				$cocreport 	= $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['partialdescription' => $partialdescription, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'COC cost ']);
			}
			return true;
		}
		return false;
	}

	public function removeline_item()
	{
		// echo "string";exit();
		$inv_id = $invoice_arr[$i];
		$userid = $userid_arr[$i];

		$results = $this->Regenerate_Invoices_Model->getInvoiceList('row', ['id' => $inv_id]);
		/* 06/05/2024 */
		if ($results['inv_type'] == '4') {

			$request['description']     = 'Late Renewal Fee';
		}
		if ($results['inv_type'] == '1' && ($results['type'] == '3' || $results['type'] == '4')) {
			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

			$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['mode' => $this->settings['cpd_mode'], 'discount_text' => 'COC cost ']);/* NEW CPD - 28/02/2023 */
		} elseif (in_array($results['inv_type'], $types)) {
			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

			$userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
			$otherfee  = $this->invoiceotherfee($userdata1);

			$orders = $this->db->select('cocod.coc_type, cocod.created_at, cocod.quantity, cocod.inv_id')->from('coc_orders as cocod')->where(['cocod.inv_id' => $inv_id])->get()->row_array();

			$rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
			$designation = $this->config->item('designation2')[$rowData['designation']];

			$lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where(['user_id' => $userid, 'inv_id' => $inv_id, 'description' => 'Late Penalty Fee'])->get()->row_array();
			$invoice_data   = $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();

			if ($lateamount_result) {

				$lateamount       = $lateamount_result['cost_value'];
				$total_lateamount = $lateamount_result['total_due'];
				$vat_lateamount   = $lateamount_result['vat'];
				$description    = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
				$old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->get()->result_array();
				// print_r($old_result);exit();
				foreach ($old_result as $result) {
					if ($result['type'] == '1') {
						$description_line   = $result['description'];
						$description = $description_line;
					} else {
						$type   = $this->config->item('otherfee')[$result['type']];
						$otherfee[$type] = $result['cost_value'];
					}
				}
				$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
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
				$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
			}
		} elseif ($results['inv_type'] == '5') {
			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);
			$rowData        = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
			$designation    =   $this->config->item('designation2')[$rowData['designation']];
			$userdata1      = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
			$otherfee       = $this->invoiceotherfee($userdata1);

			if ($rowData['designation'] == '4') {
				$otherfee['assessmentfee'] = $this->getRates($this->config->item('assessmentfee'));
			}

			if (in_array($designation, ['2', '3'])) {
				$otherfee['adminfee'] = $this->getRates($this->config->item('adminfee'));
			}

			// print_r($otherfee);exit();
			$description    = 'PIRB registration fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
			$old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->get()->result_array();
			// print_r($old_result);exit();
			foreach ($old_result as $result) {
				if ($result['type'] == '1') {
					$description_line   = $result['description'];
					$description = $description_line;
				} else {
					$type   = $this->config->item('otherfee')[$result['type']];
					$otherfee[$type] = $result['cost_value'];
				}
			}
			$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber', ['description' => $description, 'mode' => $this->settings['cpd_mode']] + $otherfee);
		} elseif ($results['type'] == '5' || $results['type'] == '6') {
			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);
			$cocreport = $this->generatepdf($inv_id);
		}
	}

	public function sendmail()
	{
		echo date('Y-m-d H:i:s');
	}

	public function send_test_smtp_email()
	{
		echo '<h1>Welcome</h1>';
		$this->load->library('email');

		// SMTP Configuration
		$config['protocol']  = 'smtp';
		$config['smtp_host'] = $this->config->item('SMTP_HOST'); //getenv('SMTP_HOST');;//'pirbserver.verconsult.co.za';
		$config['smtp_port'] = 587; // Use 465 for SSL or 587 for TLS
		$config['smtp_user'] = $this->config->item('SMTP_USER'); //getenv('SMTP_USER');;//'please_do_not_reply@pirb.co.za'; // Change this
		$config['smtp_pass'] = $this->config->item('SMTP_PASS'); //getenv('SMTP_PASS');;//'Nor1@PIRB'; // Change this
		$config['smtp_crypto'] = 'tls'; // Use 'ssl' if required
		$config['mailtype']  = 'html';
		$config['charset']   = 'utf-8';
		$config['wordwrap']  = TRUE;
		$config['newline']   = "\r\n";
		$config['crlf']      = "\r\n";

		// Initialize email settings
		$this->email->initialize($config);

		// Email details
		$this->email->from('please_do_not_reply@pirb.co.za', 'PIRB Test'); // Change this
		// $this->email->to('suresh@itflexsolutions.com'); // Change recipient email
		$this->email->to('rameshkumar@itflexians.com'); // Change recipient email

		$this->email->subject('Test Email from CodeIgniter : Audti IT : SMTP');
		$this->email->message('<p>This is a test email to verify SMTP configuration.</p>');

		// Send email and check the result
		if ($this->email->send()) {
			echo 'Email sent successfully!';
		} else {
			echo 'Email failed to send!';
			echo '<pre>';
			print_r($this->email->print_debugger()); // Debugging info
			echo '</pre>';
		}
	}

	public function temp_invoice_status()
	{
		$id = '3576';
		$this->generaterenewalpdf($id);
	}

	public function checkLoginAchievementBonus()
	{
		$plumbers = $this->professionalbonus_model->getEligiblePlumbers();
		$achievements = $this->professionalbonus_model->getAchievements();

		foreach ($plumbers as $plumber) {

			foreach ($achievements as $achievement) {

				// We check if achievement is login based
				if (stripos($achievement->trigger_condition, 'Login Awards') !== false) {

					// Avoid duplicate bonus
					if ($this->professionalbonus_model->isBonusExists($plumber->plumber_id, $achievement->id) == 0) {

						$this->professionalbonus_model->insertBonus($plumber->plumber_id, $achievement->id);
						echo "Bonus Inserted | Plumber: {$plumber->plumber_id} | Achievement: {$achievement->id}<br>";
					} else {
						echo "Already Exists | Plumber: {$plumber->plumber_id} | Achievement: {$achievement->id}<br>";
					}
				}
			}
		}
		echo "completed successfully!";
	}

	/** new overall performance score calculation 08-12-2025 */
	public function overallPerformanceScore($plumber)
	{

		// 163504
		//163656
		$result = $this->userperformancescore(['user_id' => $plumber]);
		echo "<pre>";
		print_r($result);
		echo "<pre>";
	}

	/** one time audit preformance score calculation 10-12-2025*/
	public function auditscoreUpdate()
	{

		$results 	= $this->db->select('id,point')
			->from('auditor_statement')
			// ->where('auditcomplete', '1')
			->where('status', '1')
			->get()
			->result_array();


		foreach ($results as $data) {

			$total = $data['point'];

			$normalizedscore = $this->auditScoreNormalize($total);


			$updatedata = [

				// 'point' => $total,
				'score' => $normalizedscore,
			];

			$this->db->update('auditor_statement', $updatedata, ['id' => $data['id']]);
		}
	}

	/** one time cpd score update 11-12-2025*/
	public function cpdscoreUpdate()
	{
		$this->db->select('u.id,up.cpd_rewards_id,up.cpd_rewards_point')->from('users u')
			->join('users_plumber up', 'up.user_id=u.id', 'left')
			->where_in('u.status ', ['1', '2'])
			->where('up.approval_status', '1');

		$query = $this->db->get();
		$plumbers = $query->result_array();

		foreach ($plumbers as $plumber) {

			$this->calculateNewCPDScore($plumber['id']);
		}
	}

	/** performance report 22-12-2025 */
	// public function monthlyperformanceReport()
	// {
	// 	ini_set('max_execution_time', 600); // 5 minutes
	//     ini_set('memory_limit', '512M');
	// 	set_time_limit(600);

	// 	$fileName   = base_url().'common/cron/monthlyperformanceReport';
	//     $starttime  = date('Y-m-d H:i:s');


	// 	$reportMonth = date('Y-m-01');
	// 	$issuedDate  = date('d-m-Y');

	// 	// // Get all approved active plumbers
	// 	$plumbers = $this->Plumber_Model->getList('all',['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1']],['users', 'usersplumber']);

	// 	// $plumbers = [
	// 	// 	['id' => "163504"]
	// 	// ];

	// 	foreach ($plumbers as $plumber) {

	// 		$plumberId = (int)$plumber['id'];

	// 		//$plumberId = 163504;

	// 		if ($plumberId <= 0) {
	// 			continue;
	// 		}

	// 		// Generate PDF report
	// 		$result = $this->pdfperformancereport($plumberId);
	// 		if (!$result) {
	// 			continue;
	// 		}

	// 		// File path validation
	// 		$filePath = $result['file_path'] ?? '';
	// 		$absoluteFile = FCPATH . $filePath;

	// 		// Build insert/update data
	// 		$data = [
	// 			'plumber_id'   => $plumberId,
	// 			'report_month' => $reportMonth,
	// 			'fps_score'    => (int)($result['fps_score'] ?? 0),
	// 			'cpd_score'    => (int)($result['cpd_score'] ?? 0),
	// 			'bonus_score'  => (int)($result['bonus_score'] ?? 0),
	// 			'pss_score'    => (int)($result['pss_score'] ?? 0),
	// 			'file_path'    => $filePath,
	// 			'report_id'    => $result['report_id'] ?? '',
	// 			'created_at'   => date('Y-m-d H:i:s')
	// 		];

	// 		// Check existing record
	// 		$existing = $this->db
	// 			->select('id')
	// 			->from('plumber_performance_reports')
	// 			->where(['plumber_id' => $plumberId, 'report_month' => $reportMonth])
	// 			->get()
	// 			->row_array();

	// 		if ($existing) {
	// 			$this->db->where('id', $existing['id'])->update('plumber_performance_reports', $data);
	// 		} else {
	// 			$this->db->insert('plumber_performance_reports', $data);
	// 		}

	// 		// Email sending
	// 		if (file_exists($absoluteFile)) {
	// 			$subject = "Your Monthly Performance Report – " . ($result['issued_date'] ?? $issuedDate);
	// 			$body    = "Your Monthly Performance Report for " . ($result['issued_date'] ?? $issuedDate);

	// 			$this->CC_Model->sentMail($plumber['email'],$subject,$body,$absoluteFile);
	// 			// $this->CC_Model->sentMail('rameshkumar@itflexians.com',$subject,$body,$absoluteFile);

	// 		}


	// 		// $userdata1        = $this->Plumber_Model->getList('row', ['id' => $plumberId], ['users', 'usersdetail', 'usersplumber']);

	// 		// $notificationdata = $this->Communication_Model->getList('row', ['id' => '33', 'emailstatus' => '1']);

	// 		// $mail_date = date('M',strtotime($issuedDate));

	// 		// if ($notificationdata) {

	// 		// 	$array1 = ['{Plumbers Name}', '{month}'];

	// 		// 	$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date];

	// 		// 	$body   = str_replace($array1, $array2, $notificationdata['email_body']);

	// 		// 	//$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $certificateabsoluteFile);

	// 		// 		$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $certificateabsoluteFile);
	// 		// }

	// 	}


	// 	$endtime = date('Y-m-d H:i:s');
	// 	if($starttime && $endtime){
	// 		$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
	// 	}
	// }


	public function monthlyperformanceReport()
	{
		// ini_set('max_execution_time', 600);
		// ini_set('memory_limit', '512M');
		// set_time_limit(600);

		$fileName   = base_url() . 'common/cron/monthlyperformanceReport';
		$starttime  = date('Y-m-d H:i:s');


		$reportMonth = date('Y-m-01');
		$issuedDate  = date('d-m-Y');

		$limit = 50;
		$lastId = 0;

		//Get all approved active plumbers

		while (true) {

			$plumbers = $this->Plumber_Model->getList('all', ['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1'], 'limit' => $limit, 'last_id' => $lastId], ['users', 'usersplumber']);

			// $plumbers = [
			// 	['id' => "163504"]
			// ];

			if (empty($plumbers)) {
				break;
			}

			foreach ($plumbers as $plumber) {

				$plumberId = 0;

				try {

					$plumberId = (int)$plumber['id'];
					$lastId = $plumberId;;

					if ($plumberId <= 0) {
						continue;
					}

					// Generate PDF report
					$result = $this->pdfperformancereport($plumberId);

					if (!$result) {
						continue;
					}

					// File path validation
					$filePath = $result['file_path'] ?? '';
					$absoluteFile = FCPATH . $filePath;

					// Build insert/update data
					$data = [
						'plumber_id'   => $plumberId,
						'report_month' => $reportMonth,
						'fps_score'    => (int)($result['fps_score'] ?? 0),
						'cpd_score'    => (int)($result['cpd_score'] ?? 0),
						'bonus_score'  => (int)($result['bonus_score'] ?? 0),
						'pss_score'    => (int)($result['pss_score'] ?? 0),
						'file_path'    => $filePath,
						'report_id'    => $result['report_id'] ?? '',
						'created_at'   => date('Y-m-d H:i:s')
					];

					// Check existing record
					$existing = $this->db
						->select('id')
						->from('plumber_performance_reports')
						->where(['plumber_id' => $plumberId, 'report_month' => $reportMonth])
						->get()
						->row_array();


					if ($existing) {
						$this->db->where('id', $existing['id'])->update('plumber_performance_reports', $data);
					} else {
						$this->db->insert('plumber_performance_reports', $data);
					}

					// Email sending
					if (file_exists($absoluteFile)) {

						$subject = "Your Monthly Performance Report – " . ($result['issued_date'] ?? $issuedDate);
						$body    = "Your Monthly Performance Report for " . ($result['issued_date'] ?? $issuedDate);

						// $this->CC_Model->sentMail($plumber['email'],$subject,$body,$absoluteFile);
						$this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject, $body, $absoluteFile);
					}


					// $userdata1        = $this->Plumber_Model->getList('row', ['id' => $plumberId], ['users', 'usersdetail', 'usersplumber']);

					// $notificationdata = $this->Communication_Model->getList('row', ['id' => '33', 'emailstatus' => '1']);

					// $mail_date = date('M',strtotime($issuedDate));

					// if ($notificationdata) {

					// 	$array1 = ['{Plumbers Name}', '{month}'];

					// 	$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date];

					// 	$body   = str_replace($array1, $array2, $notificationdata['email_body']);

					// 	//$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $certificateabsoluteFile);

					// 		$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $certificateabsoluteFile);
					// }
				} catch (Exception $e) {

					log_message('error', 'Monthly Report Error (Plumber ID: ' . $plumberId . ') : ' . $e->getMessage());

					continue;
				}

				unset($result, $data, $existing);
				gc_collect_cycles();
			}
		}



		$endtime = date('Y-m-d H:i:s');
		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}

	public function monthlyperformanceReportByPlumber($plumberId = '')
	{

		if (!empty($plumberId)) {
			ini_set('max_execution_time', 600); // 5 minutes
			ini_set('memory_limit', '512M');
			set_time_limit(600);

			$fileName   = base_url() . 'common/cron/monthlyperformanceReport';
			$starttime  = date('Y-m-d H:i:s');

			$date = date('Y-m-d');

			$timestamp = strtotime($date);

			if (date('Y-m-d', $timestamp) === '2026-04-01') {

				$reportMonth   = '2026-03-01';
				$issuedDate    = '31-03-2026';
			} else {

				$reportMonth   = date('Y-m-01', $timestamp);
				$issuedDate    = date('d-m-Y', $timestamp);
			}



			// $userDetails = $this->getUserDetails($plumberId);

			// // Get all approved active plumbers
			// $plumbers = $this->Plumber_Model->getList('all',['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1']],['users', 'usersplumber']);

			// foreach ($plumbers as $plumber) {

			$plumberId = (int)$plumberId;

			//$plumberId = 163504;

			// if ($plumberId <= 0) {
			// 	continue;
			// }

			// Generate PDF report
			$result = $this->pdfperformancereport($plumberId);
			// if (!$result) {
			// 	continue;
			// }

			// File path validation
			$filePath = $result['file_path'] ?? '';
			$absoluteFile = FCPATH . $filePath;

			/** performance certificate */
			$certificateResult = $this->pssCertificate($plumberId);
			// if (!$certificateResult) {
			// 	continue;
			// }

			$certificatefilePath = $certificateResult['file_path'] ?? '';
			$certificateabsoluteFile = FCPATH . $certificatefilePath;



			// Build insert/update data
			$data = [
				'plumber_id'   => $plumberId,
				'report_month' => $reportMonth,
				'fps_score'    => (int)($result['fps_score'] ?? 0),
				'cpd_score'    => (int)($result['cpd_score'] ?? 0),
				'bonus_score'  => (int)($result['bonus_score'] ?? 0),
				'pss_score'    => (int)($result['pss_score'] ?? 0),
				'file_path'    => $filePath,
				'report_id'    => $result['report_id'] ?? '',
				'created_at'   => date('Y-m-d H:i:s')
			];

			// Check existing record
			$existing = $this->db->select('id')->from('plumber_performance_reports')->where(['plumber_id' => $plumberId, 'report_month' => $reportMonth])
				->get()
				->row_array();

			if ($existing) {
				$this->db->where('id', $existing['id'])->update('plumber_performance_reports', $data);
			} else {
				$this->db->insert('plumber_performance_reports', $data);
			}

			// Email sending
			if (file_exists($absoluteFile)) {
				$subject = "Your Monthly Performance Report – " . ($result['issued_date'] ?? $issuedDate);
				$body    = "Your Monthly Performance Report for " . ($result['issued_date'] ?? $issuedDate);

				// $this->CC_Model->sentMail($userDetails['email'],$subject,$body,$absoluteFile);
				$this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject, $body, $absoluteFile);
			}




			$userdata1        = $this->Plumber_Model->getList('row', ['id' => $plumberId], ['users', 'usersdetail', 'usersplumber']);

			$notificationdata = $this->Communication_Model->getList('row', ['id' => '33', 'emailstatus' => '1']);
			$mail_date = date('M', strtotime($date));

			if ($notificationdata) {

				$array1 = ['{Plumbers Name}', '{month}'];

				$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date];

				$body   = str_replace($array1, $array2, $notificationdata['email_body']);

				// $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $certificateabsoluteFile);

				$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $certificateabsoluteFile);
			}

			//}			

			$endtime = date('Y-m-d H:i:s');
			if ($starttime && $endtime) {
				$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
			}
		} else {
			echo "Invalid UserID";
		}
	}

	/** created on 06-02-2026 */
	// public function expiredOldCOC()
	// {
	// 	$fileName   = base_url().'common/cron/expiredOldCOC';
	//     $starttime  = date('Y-m-d H:i:s');

	// 	$threeYearsAgo = date('Y-m-d', strtotime('-3 years'));

	// 	// $this->db->where('user_id','8229');
	// 	// $this->db->where_in('id',['833','836']);

	// 	$this->db->where_in('coc_status', ['3','4','5','9']); 
	// 	$this->db->where('DATE(allocation_date) <', $threeYearsAgo);
	// 	$this->db->join('users u', 'u.id = sm.allocated_by', 'left');
	// 	$this->db->where_in('sm.coc_status', ['4','5','9']);

	// 	$this->db->where('DATE(sm.allocation_date) <', $threeYearsAgo);
	// 	/* Exclude reseller allocations */
	// 	$this->db->where('u.type !=', '6');

	// 	$this->db->update('stock_management', ['coc_status' => '10']);

	//     //Script Logic
	//     $endtime = date('Y-m-d H:i:s');
	//     if($starttime && $endtime){
	//         $this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
	//     }  


	// }

	// public function expiredOldCOC()
	// {
	// 	$fileName   = base_url() . 'common/cron/expiredOldCOC';
	// 	$starttime  = date('Y-m-d H:i:s');

	// 	$threeYearsAgo = date('Y-m-d', strtotime('-3 years'));

	// 	// $this->db->where('stock_management.user_id', '163504');
	// 	$this->db->where_in('stock_management.coc_status', ['4', '5', '9']);
	// 	$this->db->where('DATE(stock_management.allocation_date) <', $threeYearsAgo);

	// 	/* Exclude reseller allocations */
	// 	$this->db->where("stock_management.user_id NOT IN (SELECT id FROM users WHERE type = '6')", NULL, FALSE);

	// 	$this->db->update('stock_management', ['coc_status' => '10']);

	// 	// Script Logic
	// 	$endtime = date('Y-m-d H:i:s');
	// 	if ($starttime && $endtime) {
	// 		$this->cronLog(['filename'   => $fileName, 'start_time' => $starttime, 'end_time'   => $endtime]);
	// 	}
	// }

	public function expiredOldCOC()
	{
		$fileName  = base_url() . 'common/cron/expiredOldCOC';
		$starttime = date('Y-m-d H:i:s');

		$threeYearsAgo = date('Y-m-d', strtotime('-3 years'));

		$this->db->trans_begin();

		// Find COCs eligible for expiry.
		$this->db->select('id, user_id, coc_status');
		$this->db->from('stock_management');
		$this->db->where_in('coc_status', ['4', '5', '9']);
		$this->db->where('DATE(allocation_date) <', $threeYearsAgo);

		$this->db->where(
			"user_id NOT IN (
				SELECT id FROM users WHERE type = '6'
			)",
			NULL,
			FALSE
		);

		$expiredCocs = $this->db->get()->result_array();


		// Count expired COCs by user.
		// Only statuses 4 and 5 restore the plumber's allocation allowance.
		$expiredCountByUser = [];

		foreach ($expiredCocs as $coc) {
			if (in_array((string) $coc['coc_status'], ['4', '5'], true)) {
				$userId = (int) $coc['user_id'];

				if (!isset($expiredCountByUser[$userId])) {
					$expiredCountByUser[$userId] = 0;
				}

				$expiredCountByUser[$userId]++;
			}
		}

		// print_r($expiredCountByUser);exit();


		// Mark eligible COCs as expired.
		if (!empty($expiredCocs)) {
			$cocIds = array_column($expiredCocs, 'id');

			$this->db->where_in('id', $cocIds);
			$this->db->where_in('coc_status', ['4', '5', '9']);

			$this->db->update('stock_management', [
				'coc_status' => '10'
			]);
		}

		// Increment the existing coc_count by the number of expired
		// status 4/5 COCs for each affected user.
		foreach ($expiredCountByUser as $userId => $expiredCount) {

			$this->db
				->set('count', 'count + ' . (int) $expiredCount, FALSE)
				->where('user_id', (int) $userId)
				->update('coc_count');
		}

		// Commit or roll back the complete operation.
		// if ($this->db->trans_status() === FALSE) {
		// 	$this->db->trans_rollback();
		// } else {
		// 	$this->db->trans_commit();
		// }

		$endtime = date('Y-m-d H:i:s');

		$this->cronLog([
			'filename'   => $fileName,
			'start_time' => $starttime,
			'end_time'   => $endtime
		]);
	}


	public function professionalbonusachivements()
	{

		$fileName   = base_url() . 'common/cron/professionalbonusachivements';
		$starttime  = date('Y-m-d H:i:s');

		// Get all approved active plumbers
		$plumbers = $this->Plumber_Model->getList('all', ['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1']], ['users', 'usersplumber']);

		foreach ($plumbers as $plumber) {

			$plumberId = (int)$plumber['id'];

			$this->userbonusachivements(['user_id' => $plumberId]);
		}


		//Script Logic
		$endtime = date('Y-m-d H:i:s');
		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}

		// echo "<pre>";
		// print_r($result);
		// echo "</pre>";
	}

	public function GeneralOverviewFallback()
	{
		$data = $this->input->post();

		$tempdata = [
			'lastMonthPSSScore' 		=> $data['lastMonthPSSScore'],
			'currentPSSScore' 			=> $data['currentPSSScore'],
			'sumCPDPrevMonth' 			=> $data['sumCPDPrevMonth'],
			'sumCPDThisMonth' 			=> $data['sumCPDThisMonth'],
			'passRate' 					=> $data['passRate'],
			'nextPSSLevel' 				=> $data['nextcpdLevel'],
			'pendingAuditFailures' 		=> $data['pendingAuditFailures'],
			'nationalRankingPercent' 	=> $data['nationalRankingPercent']
		];


		$template = $this->GeneralOverviewtemp($tempdata);



		echo $template;
	}

	public function getGeneralOverview($plumberId)
	{

		$result = $this->generalOverviewtemplate($plumberId);

		echo "<pre>";
		print_r($result);
		echo "</pre>";
	}

	public function test_email()
	{
		$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Test Email', "test content");
	}

	public function test_pdf()
	{
		$data['pdf_link'] = 'https://www.staging.audit-it.co.za/assets/coc_reports/167944/460054.pdf';
		$this->load->view('pdf/coc_pdf_test', $data);
		// echo $html;
	}


	public function pss_certificate($id)
	{
		$this->pssCertificate($id);
	}
	public function pss_certificate_html($id)
	{
		$this->pssCertificateHtml($id);
	}


	/** performance certificate cron 02-06-2026 */
	// public function monthlyPSSCertificate()
	// {
	// 	ini_set('max_execution_time', 600); 
	//     ini_set('memory_limit', '512M');
	// 	set_time_limit(600);

	// 	$fileName   = base_url().'common/cron/monthlyPSSCertificate';
	//     $starttime  = date('Y-m-d H:i:s');


	// 	$month = date('Y-m-01');
	// 	$issuedDate  = date('d-m-Y');

	// 	//notification data
	// 	$notificationdata = $this->Communication_Model->getList('row', ['id' => '33', 'emailstatus' => '1']);

	// 	$mail_date = date('F',strtotime($issuedDate));

	// 	$previous_month = date('F Y', strtotime('-1 month', strtotime($issuedDate)));
	// 	$current_month = date('F Y', strtotime($issuedDate));


	// 	// // Get all approved active plumbers
	// 	// $plumbers = $this->Plumber_Model->getList('all',['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1']],['users', 'usersplumber']);

	// 	// $plumbers = [
	// 	// 	['id' => '8229'],
	// 	// 	['id' => '7146'],
	// 	// 	['id' => '13660']
	// 	// ];
	// 	$plumbers = [
	// 		['id' => '163504'],
	// 		// ['id' => '28'],
	// 		// ['id' => '7146'],
	// 		// ['id' => '13660']
	// 	];


	// 	foreach ($plumbers as $plumber) {

	// 		$plumberId = (int)$plumber['id'];

	// 		// $plumberId = 163504;

	// 		if ($plumberId <= 0) {
	// 			continue;
	// 		}

	// 		/** performance certificate */
	// 		$certificateResult = $this->pssCertificate($plumberId);

	// 		if (!$certificateResult) {
	// 			continue;
	// 		}

	// 		$certificatefilePath = $certificateResult['file_path'] ?? '';
	// 		$certificateabsoluteFile = FCPATH . $certificatefilePath;

	// 		$data = [
	// 			'plumber_id'   => $plumberId,
	// 			'pss_score'    => (int)($certificateResult['pss_score'] ?? 0),
	// 			'month' 	   => $month,
	// 			'file_path'    => $certificatefilePath,
	// 			'certificate_id' => $certificateResult['report_id'] ?? '',
	// 			'created_at'   => date('Y-m-d H:i:s')
	// 		];

	// 		$existing = $this->db->select('id')->from('plumber_pss_certificates')->where(['plumber_id' => $plumberId, 'month' => $month])
	// 			->get()
	// 			->row_array();

	// 		if ($existing) {
	// 			$this->db->where('id', $existing['id'])->update('plumber_pss_certificates', $data);
	// 		} else {
	// 			$this->db->insert('plumber_pss_certificates', $data);
	// 		}


	// 		$userdata1        = $this->Plumber_Model->getList('row', ['id' => $plumberId], ['users', 'usersdetail', 'usersplumber']);


	// 		if ($notificationdata) {

	// 			$array1 = ['{Plumbers Name}', '{month}','{Previous Month Name}','{Current Month Name}'];

	// 			$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $previous_month, $current_month];

	// 			$body   = str_replace($array1, $array2, $notificationdata['email_body']);

	// 			// $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $certificateabsoluteFile);

	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $certificateabsoluteFile);
	// 		}

	// 	}


	// 	$endtime = date('Y-m-d H:i:s');
	// 	if($starttime && $endtime){
	// 		$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
	// 	}
	// }

	/* 26-08-2026 */
	// public function monthlyPSSCertificate()
	// {
	// 	ini_set('memory_limit', '512M');
	// 	ini_set('max_execution_time', 600);//10 minutues
	// 	set_time_limit(600);

	// 	$fileName   = base_url().'common/cron/monthlyPSSCertificate';
	//     $starttime  = date('Y-m-d H:i:s');

	// 	$this->CC_Model->sentMail('rameshkumar@itflexians.com', "pss certificate cron status", 'Cron started at: ' . $starttime);


	// 	$month = date('Y-m-01');
	// 	$issuedDate  = date('d-m-Y');

	// 	$limit = 20;

	// 	$notificationdata = $this->Communication_Model->getList('row', ['id' => '33', 'emailstatus' => '1']);
	// 	$mail_date = date('F',strtotime($issuedDate));

	// 	$previous_month = date('F Y', strtotime('-1 month', strtotime($issuedDate)));
	// 	$current_month = date('F Y', strtotime($issuedDate));

	// 	// while (true) {
	// 		//Get all approved active plumbers			
	// 		$plumbers = $this->Plumber_Model->getList('all',['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1'],'limit' => $limit,'psc_month' => $month],['users', 'usersdetail', 'usersplumber', 'company']);
	// 		if (empty($plumbers)) {

	// 			$endtime = date('Y-m-d H:i:s');

	// 			//$this->CC_Model->sentMail('suresh@itflexsolutions.com','pss certificate cron status','No pending plumbers found. Cron ended at: ' . $endtime);

	// 			$this->cronLog(['filename'   => $fileName,'start_time' => $starttime,'end_time'   => $endtime]);

	// 			return;
	// 		}

	// 		// $plumbers = [
	// 		// 	['id' => '163504'],
	// 		// 	['id' => '28'],
	// 		// 	// ['id' => '7146'],
	// 		// 	// ['id' => '13660']
	// 		// ];

	// 		foreach ($plumbers as $plumber) {		

	// 			$plumberId = (int)($plumber['id'] ?? 0);

	// 			if ($plumberId <= 0) {
	// 				continue;
	// 			}

	// 			try{


	// 				/** performance certificate */
	// 				$certificateResult = $this->pssCertificate($plumberId);

	// 				if (empty($certificateResult)) {
	// 					continue;
	// 				}

	// 				$certificatefilePath = $certificateResult['file_path'] ?? '';
	// 				$certificateabsoluteFile = FCPATH . $certificatefilePath;

	// 				$data = [
	// 					'plumber_id'   => $plumberId,
	// 					'month' 	   => $month,
	// 					'pss_score'    => (int)($certificateResult['pss_score'] ?? 0),
	// 					'file_path'    => $certificatefilePath,
	// 					'certificate_id' => $certificateResult['report_id'] ?? '',
	// 					'created_at'   => date('Y-m-d H:i:s')
	// 				];

	// 				$existing = $this->db->select('id')->from('plumber_pss_certificates')->where(['plumber_id' => $plumberId, 'month' => $month])
	// 					->get()
	// 					->row_array();

	// 				if ($existing) {
	// 					$this->db->where('id', $existing['id'])->update('plumber_pss_certificates', $data);
	// 				} else {
	// 					$this->db->insert('plumber_pss_certificates', $data);
	// 				}


	// 				$userdata1        = $this->Plumber_Model->getList('row', ['id' => $plumberId], ['users', 'usersdetail', 'usersplumber']);


	// 				if($notificationdata && !empty($userdata1)) {

	// 					$array1 = ['{Plumbers Name}', '{month}','{Previous Month Name}','{Current Month Name}'];

	// 					$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $previous_month, $current_month];

	// 					$body   = str_replace($array1, $array2, $notificationdata['email_body']);

	// 					// $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $certificateabsoluteFile);

	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $certificateabsoluteFile);
	// 				}
	// 			}catch (Throwable $e) {

	// 				$errorMessage = "Plumber ID: {$plumberId}\n\n";
	// 				$errorMessage .= $e->getMessage() . "\n\n";
	// 				$errorMessage .= $e->getFile() . ' : ' . $e->getLine();

	// 				$this->CC_Model->sentMail('rameshkumar@itflexians.com','Monthly PSS Certificate Error',$errorMessage);

	// 				continue;
	// 			}			

	// 			// Free memory
	// 			unset(
	// 				$certificateResult,
	// 				$certificatefilePath,
	// 				$certificateabsoluteFile,
	// 				$data,
	// 				$existing,
	// 				$userdata1,
	// 				$body,
	// 			);

	// 		}

	// 		unset($plumbers);

	// 	//}		


	// 	$endtime = date('Y-m-d H:i:s');
	// 	$this->CC_Model->sentMail('rameshkumar@itflexians.com', "pss certificate cron status", 'Cron end at: ' . $endtime);

	// 	if($starttime && $endtime){
	// 		$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
	// 	}
	// }

	public function monthlyPSSCertificate()
	{
		ini_set('memory_limit', '512M');
		ini_set('max_execution_time', 600); //10 minutues
		set_time_limit(600);


		$cronStart = microtime(true);

		$fileName  = base_url() . 'common/cron/monthlyPSSCertificate';
		$starttime = date('Y-m-d H:i:s');

		$this->certificatelog('============================================================');
		$this->certificatelog('PSS Certificate Cron STARTED');
		$this->certificatelog('Start Time: ' . $starttime);

		//$this->CC_Model->sentMail('rameshkumar@itflexians.com', "pss certificate cron status", 'Cron started at: ' . $starttime);

		$month = date('Y-m-01');
		$issuedDate  = date('d-m-Y');

		$limit = 20;

		$previousProcessedCount = $this->db->where('month', $month)->count_all_results('plumber_pss_certificates');

		$notificationdata = $this->Communication_Model->getList('row', ['id' => '33', 'emailstatus' => '1']);
		$mail_date = date('F', strtotime($issuedDate));

		$previous_month = date('F Y', strtotime('-1 month', strtotime($issuedDate)));
		$current_month = date('F Y', strtotime($issuedDate));

		//Get all approved active plumbers			
		// $plumbers = $this->Plumber_Model->getList('all',['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1'],'limit' => $limit,'psc_month' => $month],['users', 'usersdetail', 'usersplumber', 'company']);
		$plumbers = $this->Plumber_Model->getList('all', ['type' => '3', 'approvalstatus' => ['1'], 'status' => ['1'], 'limit' => $limit,'psc_month' => $month], ['users', 'usersdetail', 'usersplumber', 'company']);
        $plumberCount = count($plumbers);

		if (empty($plumbers)) {

			$endtime = date('Y-m-d H:i:s');

			$cronTime = microtime(true) - $cronStart;
			$this->certificatelog('No pending plumbers found');
			$this->certificatelog('PSS Certificate Cron FINISHED | Total Time: ' .round($cronTime, 2) .' sec');
			$this->cronLog(['filename'   => $fileName, 'start_time' => $starttime, 'end_time'   => $endtime]);

			return;
		}

		// $plumbers = [
		// 	['id' => '163504'],
		// 	['id' => '28'],
		// 	// ['id' => '7146'],
		// 	// ['id' => '13660']
		// ];

		$images = $this->getPssCertificateImages();

		foreach ($plumbers as $plumber) {

			$plumberStart = microtime(true);


			$plumberId = (int)($plumber['id'] ?? 0);

			if ($plumberId <= 0) {
				continue;
			}

			try {

				$certificateStart = microtime(true);

				/** performance certificate */
				$certificateResult = $this->pssCertificate($plumberId, $plumber,$images);

				$certificateTime = microtime(true) - $certificateStart;
				$this->certificatelog("PDF generation completed | Plumber ID: {$plumberId} | Time: " .round($certificateTime, 2) .' sec');

				if (empty($certificateResult)) {
					continue;
				}

				$certificatefilePath = $certificateResult['file_path'] ?? '';
				$certificateabsoluteFile = FCPATH . $certificatefilePath;

				$data = [
					'plumber_id'   => $plumberId,
					'month' 	   => $month,
					'pss_score'    => (int)($certificateResult['pss_score'] ?? 0),
					'file_path'    => $certificatefilePath,
					'certificate_id' => $certificateResult['report_id'] ?? '',
					'created_at'   => date('Y-m-d H:i:s')
				];

				$existing = $this->db->select('id')->from('plumber_pss_certificates')->where(['plumber_id' => $plumberId, 'month' => $month])
					->get()
					->row_array();

				if ($existing) {
					$this->db->where('id', $existing['id'])->update('plumber_pss_certificates', $data);
				} else {
					$this->db->insert('plumber_pss_certificates', $data);
				}

				$userdata1        = $this->Plumber_Model->getList('row', ['id' => $plumberId], ['users', 'usersdetail', 'usersplumber']);

				if ($notificationdata && !empty($userdata1)) {

					$array1 = ['{Plumbers Name}', '{month}', '{Previous Month Name}', '{Current Month Name}'];

					$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $previous_month, $current_month];

					$body   = str_replace($array1, $array2, $notificationdata['email_body']);

					// $this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $certificateabsoluteFile);

					//$this->CC_Model->sentMail('rameshkumar@itflexians.com', $notificationdata['subject'], $body, $certificateabsoluteFile);

				}

				$plumberTime = microtime(true) - $plumberStart;
				$this->certificatelog("COMPLETED | Plumber ID: {$plumberId} | Total Time: " .round($plumberTime, 2) .' sec');

			} catch (Throwable $e) {

				$errorMessage = "Plumber ID: {$plumberId}\n\n";
				$errorMessage .= $e->getMessage() . "\n\n";
				$errorMessage .= $e->getFile() . ' : ' . $e->getLine();

				$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Monthly PSS Certificate Error', $errorMessage);

				continue;
			}



			// Free memory
			unset(
				$certificateResult,
				$certificatefilePath,
				$certificateabsoluteFile,
				$data,
				$existing,
				$userdata1,
				$body,
			);
			
		}

		unset($plumbers);

		$endtime = date('Y-m-d H:i:s');

		$cronTime = microtime(true) - $cronStart;

		$currentProcessedCount = $this->db->where('month', $month)->count_all_results('plumber_pss_certificates');

		$previousMilestone = floor($previousProcessedCount / 10);
		$currentMilestone  = floor($currentProcessedCount / 10);

		$this->certificatelog('PSS Certificate Cron FINISHED');
		$this->certificatelog('Total Time: ' . round($cronTime, 2) . ' sec');
		$this->certificatelog('Total Processed this batch: ' .$plumberCount);
		$this->certificatelog('Total Plumbers Processed: ' . $currentProcessedCount);

		if ($currentMilestone > $previousMilestone) {

			for ($milestone = $previousMilestone + 1; $milestone <= $currentMilestone; $milestone++) {

				$milestoneCount = $currentMilestone * 10;

				$this->CC_Model->sentMail(
						'rameshkumar@itflexians.com',
						"PSC Cron Progress - {$milestoneCount} Plumbers Processed",
						"PSC Certificate Cron Progress\n\n"
						. "Total Plumbers Processed: {$currentProcessedCount}\n"
						. "Milestone Reached: {$milestoneCount}\n"
						. "Cron Start Time: {$starttime}\n"
						. "Cron End Time: {$endtime}"
					);
			}


			// $this->CC_Model->sentMail('suresh@itflexsolutions.com', "pss certificate cron status", 'Cron end at: ' . $endtime);
		}

		//$this->CC_Model->sentMail('rameshkumar@itflexians.com', "pss certificate cron status", 'Cron end at: ' . $endtime);

		$totalPlumbers = $this->Plumber_Model->getList('count',['type' => '3','approvalstatus' => ['1'],'status' => ['1']],['users', 'usersdetail', 'usersplumber', 'company']);
		
		if ($currentProcessedCount >= $totalPlumbers) {

			$this->CC_Model->sentMail(
				'rameshkumar@itflexians.com',
				"PSC Cron Completed - {$totalPlumbers} Plumbers",
				"PSC Certificate Cron Completed\n\n"
				. "Total Plumbers: {$totalPlumbers}\n"
				. "Total Reports Generated: {$currentProcessedCount}\n"
				. "Start Time: {$starttime}\n"
				. "End Time: {$endtime}\n"
				. "Total Execution Time: " . round($cronTime, 2) . " seconds"
			);

			$absoluteFile = FCPATH . 'application/logs/psc_log_after_optimization'.date('Y-m-d').'.log';

			if(file_exists($absoluteFile)){
				$this->CC_Model->sentMail('rameshkumar@itflexians.com', "PSC Cron Log", 'PSC Cron Log file',$absoluteFile);
			}
		}

		if ($starttime && $endtime) {
			$this->cronLog(['filename' => $fileName, 'start_time' => $starttime, 'end_time' => $endtime]);
		}
	}

	private function getPssCertificateImages()
	{
		static $images = null;

		if ($images !== null) {
			return $images;
		}

		$images = [
			'site_logo'    		=> $this->imageconversion(base_url() . "assets/images/logo-img.png"),
			'saqr_img'   		=> $this->imageconversion(base_url() . "assets/images/saqr.png"),
			'user_icon' 		=> $this->imageconversion(base_url() . "assets/images/certificate/user.jpg"),
			'background_img' 	=> $this->imageconversion(base_url() . "assets/images/certificate/pss_certificte_templatenew.jpg"),
			'shield_icon'    	=> $this->imageconversion(base_url() . "assets/images/Group1.jpg"),

			'id_icon' 			=> $this->imageconversion(base_url() . "assets/images/certificate/user-id-card.jpg"),
			'shield_check' 		=> $this->imageconversion(base_url() . "assets/images/certificate/check-shield.jpg"),
			'bag' 				=> $this->imageconversion(base_url() . "assets/images/certificate/briefcase.jpg"),
			'seal_check'		=> $this->imageconversion(base_url() . "assets/images/certificate/seal-check.jpg"),
			'shield' 			=> $this->imageconversion(base_url() . "assets/images/certificate/shield.jpg"),
			'camera' 			=> $this->imageconversion(base_url() . "assets/images/camera.jpg"),
			'calendar_icon' 	=> $this->imageconversion(base_url() . "assets/images/certificate/calendar.jpg"),

			'goldside_line_right' 	=> $this->imageconversion(base_url() . "assets/images/certificate/goldside_line_right.jpg"),
			'headerside_line_right' => $this->imageconversion(base_url() . "assets/images/certificate/header-side_line.jpg"),
			'footer_line' 			=> $this->imageconversion(base_url() . "assets/images/certificate/footer-line.jpg"),
		];

		return $images;
	}

	/** onetime ecript for Updated Report Listing Structure card on 26-06-2026 */
	public function migrateReportStatements()
	{
		$this->db->trans_begin();

		$reportListings = $this->db->get('report_listing')->result_array();

		foreach ($reportListings as $row) {
			if (trim($row['statement']) == '') {
				continue;
			}

			// Check statement already exists
			// $statement = $this->db
			// 	->where('installationTypeID', $row['installation_id'])
			// 	->where('installationSubtypeID', $row['subtype_id'])
			// 	->where('StatementText', trim($row['statement']))
			// 	->get('report_statements')
			// 	->row_array();

			// if (!empty($statement))
			// {
			// 	$statementId = $statement['id'];
			// }
			// else
			// {
			$insert = [
				'installation_id'    	=> $row['installation_id'],
				'subtype_id ' 			=> $row['subtype_id'],
				'statement'         	=> trim($row['statement']),
				'status'                => $row['status'],
				'created_at'            => $row['created_at'],
				'created_by'            => $row['created_by'],
				'updated_at'            => $row['updated_at'],
				'updated_by'            => $row['updated_by'],
			];

			$this->db->insert('report_statements', $insert);

			$statementId = $this->db->insert_id();
			//}

			$this->db->where('id', $row['id']);
			$this->db->update('report_listing', [
				'statement' => $statementId
			]);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			echo "Migration Failed";
		} else {
			$this->db->trans_commit();
			echo "Migration Completed Successfully";
		}
	}


	public function auditReport($id){
		ini_set('max_execution_time', 600); //10 minutues
		$this->auditreportPdf($id);
	}


	public function plumberableToallocatecoc($id){
		$result=$this->getCocAvailableToAllocate($id);
		print_r($result);
	}

	


	
}
