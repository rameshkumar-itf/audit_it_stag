<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Index extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Coc_Model');

		$this->load->model('Systemsettings_Model');
		/** added on 01-10-2026 */
		$this->load->model('Image_library_model');

	}

	

	public function index()

	{
		$theme ="old";
		$userdata 					= $this->getUserDetails();

		$pagedata['user_id'] 	= $userdata['id'];

		$pagedata['userdata'] 	= $userdata;

		$pagedata['notification'] 	= $this->getNotification();

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert'];

		$data['content'] 			= $this->load->view('auditor/auditstatement/index', (isset($pagedata) ? $pagedata : ''), true);

		if($theme == 'new'){

			$this->layoutV2($data);

		}else{
			$this->layout2($data);

		}

	}

	

	public function DTAuditStatement()

	{

		$userid 		= $this->getUserID();

		$post 			= $this->input->post();

		if (!empty($post['status'])) {

                $post['audit_status'] = $post['status'];

                unset($post['status']); 
            }

		$totalcount 	= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'], 'auditorid' => $userid]+$post, ['coclog', 'coclogsuburb', 'usersdetail', 'auditorstatement']);

		$results 		= $this->Coc_Model->getCOCList('all', ['coc_status' => ['2'], 'auditorid' => $userid]+$post, ['coclog', 'coclogsuburb', 'usersdetail', 'auditorstatement']);

		//print_r($this->db->last_query());die;

		$totalrecord 	= [];

		if(count($results) > 0){

			

			foreach($results as $result){

				$auditstatus 	= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';

				if($result['as_auditcomplete']=='1'){

					$action 		= '<a href="'.base_url().'auditor/auditstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';

				}else{

					$action 		= '<a href="'.base_url().'auditor/auditstatement/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';

				}

				

				$refixdate 			= ($result['ar1_refix_date']!='') ? '<p class="'.((date('Y-m-d') > date('Y-m-d', strtotime($result['ar1_refix_date']))) && $result['as_refixcompletedate']=='' ? "tagline" : "").'">'.date('d-m-Y', strtotime($result['ar1_refix_date'])).'</p>' : '';

				$refixcompletedate 	= ($result['as_refixcompletedate'] !='') ? '<p class="successtagline">'.date('d-m-Y', strtotime($result['as_refixcompletedate'])).'</p>' : '';

				$evidenceaccepted 	= ($result['as_evidenceaccepted'] !='') ? '<p class="successtagline">'.date('d-m-Y', strtotime($result['as_evidenceaccepted'])).'</p>' : '';

				

				$totalrecord[] 	= 	[

										'notification' 		=> 	$result['notification'],

										'cocno' 			=> 	$result['id'],

										'status' 			=> 	$auditstatus,

										'plumber' 			=> 	$result['u_name'],

										'plumbermobile' 	=> 	$result['u_mobile'],

										'allocateddate' 	=> 	isset($result['audit_allocation_date']) && $result['audit_allocation_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['audit_allocation_date'])) : '',

										//'allocateddate' 	=> 	$result['audit_allocation_date'],

										'refixdate' 		=> 	$refixdate,

										'evidenceaccepted' => 	$evidenceaccepted,

										'refixcompletedate' => 	$refixcompletedate,										

										'suburb' 			=> 	$result['cl_suburb_name'],

										'ownername' 		=> 	$result['cl_name'],

										'ownermobile' 		=> 	$result['cl_contact_no'],

										'action'			=> 	'

																	<div class="table-action">

																		'.$action.'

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

	

	public function action($id)
	{
		$userid 					= $this->getUserID();
		$page ="new";

		if($page == "old"){

			$this->getauditreview($id, ['pagetype' => 'action', 'viewcoc' => 'auditor/auditstatement/index/viewcoc', 'downloadattachment' => 'auditor/auditstatement/index/downloadattachment', 'seperatechat' => 'auditor/auditstatement/index/seperatechat/'.$id.'/action', 'roletype' => $this->config->item('roleauditor')], ['redirect' => 'auditor/auditstatement/index', 'auditorid' => $this->getUserID(), 'notification' => '1']);

		}
		else{

			/*** Start - 03/09/2022 ***/
			//Get Admin ID
			$this->db->select('id')->from('users')->where('type', '1');
			$admin_query = $this->db->get();
			$adminData = $admin_query->row_array();
			$adminID = $adminData['id'];
			/*** End ***/

			//notification
			$this->db->update('stock_management', ['notification' => '0'], ['id' => $id]);


			$extraparam = [];

			if (isset($extras['auditorid'])) $extraparam['auditorid'] 	= $extras['auditorid'];

			if (isset($extras['plumberid'])) $extraparam['user_id'] 		= $extras['plumberid'];

			$extraparam['page'] = 'review';

			$pagedata['pagetype'] = 'action';


			$result	= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']] + $extraparam, ['coclog','coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);
			
			if (!$result) {

				set_flash_message('error', 'No Record Found.');
				redirect('auditor/auditstatement/index');
			}

			$pagedata['settings'] 		= $this->Systemsettings_Model->getList('row');

			$pagedata['result']			= $result;		
			
			
			if ($this->input->post()) {

				$datetime = date('Y-m-d H:i:s');
				$requestData = $this->input->post();
				$submitAction = $requestData['submit'] ?? '';

				if (empty($requestData['cocid']) ||	(string) $requestData['cocid'] !== (string) $id) {
					set_flash_message('error', 'Invalid audit request.');
					redirect('auditor/auditstatement/index');
					return;
				}

				$installationImages = [];

				if (isset($requestData['installation_image_library_ids']) && is_array($requestData['installation_image_library_ids'])) {
					$installationImages = array_filter(
						$requestData['installation_image_library_ids']
					);
				}

				unset($requestData['installation_image_library_ids']);

				$requestData['image'] = implode(',', $installationImages);
				$requestData['reportdate'] = $datetime;

				$settingsdetail = $this->Systemsettings_Model->getList('row');

				/* Finalize Report */
				if ($submitAction === 'finalizereport') {

					$audit = $this->db->get_where('stock_management', ['id' => $id])->row_array();

					// if (!$audit || (string) $audit['audit_status'] == '3') {
					// 	set_flash_message('error', 'This audit cannot be finalized.');
					// 	redirect('auditor/auditstatement/index');
					// 	return;
					// }

					$reviewList = $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

					$hasCorrectiveActions = false;
					$pendingCorrectiveActions = false;

					foreach ($reviewList as $review) {

						if ((string) $review['reviewtype'] !== '1') {
							continue;
						}

						$hasCorrectiveActions = true;

						if ((string) ($review['status'] ?? '0') === '0' || (!empty($review['evidence_file']) &&	(string) ($review['evidence_status'] ?? '0') !== '2')) {
							$pendingCorrectiveActions = true;
							break;
						}
					}

					if ($pendingCorrectiveActions) {
						set_flash_message('error','All Corrective Actions must be completed and submitted evidence must be accepted before closing the audit.');
						redirect('auditor/auditstatement/index');
						return;
					}

					$workmanshipConfig = $this->config->item('workmanship');
					$yesNoConfig = $this->config->item('yesno');

					$workmanship = $requestData['workmanship'] ?? null;
					$plumberVerification = $requestData['plumberverification'] ?? null;
					$cocVerification = $requestData['cocverification'] ?? null;

					// if (!isset($workmanshipConfig[$workmanship]) || !isset($yesNoConfig[$plumberVerification]) || !isset($yesNoConfig[$cocVerification])) {
					// 	set_flash_message('error', 'Please complete all required audit fields.');
					// 	redirect('auditor/auditstatement/index');
					// 	return;
					// }

					$requestData['auditcomplete'] = '1';

					// $this->db->trans_begin();

					$statementSaved = $this->Auditor_Model->actionStatement($requestData);

					// if (!$statementSaved) {
					// 	$this->db->trans_rollback();
					// 	set_flash_message('error', 'Unable to save the audit report.');
					// 	redirect('auditor/auditstatement/index');
					// 	return;
					// }

					/* Update performance score.*/

					$this->updatePerformance(['plumber_id' => $requestData['plumberid'],'cocid' => $id,	'overallwrk' => $workmanshipConfig[$workmanship],'plumberprst' => $yesNoConfig[$plumberVerification],'cocverification' => $yesNoConfig[$cocVerification]]);

					/* Create invoice only if one does not already exist.*/
					$existingInvoice = $this->db->select('inv_id')->get_where('invoice', ['coc_id' => $id])->row_array();

					if (empty($existingInvoice)) {

						$inspectionRate = number_format($this->getRates($this->config->item('inspection')),	2,'.','');

						$invoiceDescription ='Audit undertaken for ' .$pagedata['result']['u_name'] .' on COC ' . $id .'. Date of Review Submission ' .date('d-m-Y', strtotime($datetime));

						$invoiceData = [
							'description' => $invoiceDescription,
							'user_id' => $pagedata['result']['auditorid'],
							'total_cost' => $inspectionRate,
							'status' => '2',
							'created_at' => $datetime,
							'coc_id' => $id,
							'inv_type' => '6'
						];

						$this->db->insert('invoice', $invoiceData);

						$invoiceId = $this->db->insert_id();

						// if(!$invoiceId) {
						// 	$this->db->trans_rollback();
						// 	set_flash_message('error', 'Unable to create the audit invoice.');
						// 	redirect('auditor/auditstatement/index');
						// 	return;
						// }

						$this->db->insert('invoice_line_items', [
							'inv_id' => $invoiceId,
							'type' => '1',
							'description' => $invoiceDescription,
							'quantity' => '1',
							'cost_value' => $inspectionRate,
							'total' => $inspectionRate
						]);
					}

					/* Send completion chat notification. */

					$this->Chat_Model->action([
						'cocid' => $id,
						'fromid' => $this->getUserID(),
						'toid' => $pagedata['result']['auditorid'],
						'message' => 'Admin: Hi ' .
							$pagedata['result']['u_name'] .
							', this audit has been completed and the chat function will now be disabled.',
						'state1' => '1',
						'type' => '1',
						'created_by' => '2'
					]);

					$chatLists = $this->Chat_Model->getList('all', ['coc_id' => $id,'state' => '1']);

					if (!empty($chatLists)) {
						foreach ($chatLists as $chat) {
							$this->Chat_Model->action([
								'id' => $chat['id'],
								'state1' => '1',
								'state2' => '1',
								'viewed' => '1'
							]);
						}
					}

					/* Final audit status.
						1 = Audit Complete.
					*/
					$this->db->update('stock_management',['audit_status' => '1','notification' => '1'],['id' => $id]);

					$this->CC_Model->diaryactivity([
						'plumberid' => $pagedata['result']['user_id'],
						'auditorid' => $pagedata['result']['auditorid'],
						'cocid' => $id,
						'action' => '12',
						'type' => '4'
					]);

					$this->Auditor_Model->actionRatio($requestData['plumberid']);

					$this->Auditor_Model->archiveCompulsoryaudit([
						'plumberid' => $requestData['plumberid'],
						'installationtype' => $pagedata['result']['cl_installationtype']
					]);

					// if ($this->db->trans_status() === false) {
					// 	$this->db->trans_rollback();
					// 	set_flash_message('error', 'Unable to finalize the audit report.');
					// 	redirect('auditor/auditstatement/index');
					// 	return;
					// }

					// $this->db->trans_commit();

					
					$notificationData = $this->Communication_Model->getList('row', ['id' => '21','emailstatus' => '1']);

					if ($notificationData) {

							$pdf 		= FCPATH . 'assets/uploads/temp/' . $id . '.pdf';

							// $this->pdfauditreport($id, $pdf);
							$this->auditreportPdf($id, $pdf);

							$body = str_replace(
								['{Plumbers Name and Surname}', '{COC number}'],
								[
									$pagedata['result']['u_name'],
									$id
								],
								$notificationData['email_body']
							);

						$subject = str_replace(['{cocno}'],	[$id],$notificationData['subject']);

						$this->CC_Model->sentMail($pagedata['result']['u_email'],$subject,$body,$pdf);
						// $this->CC_Model->sentMail('rameshkumar@itflexians.com',$subject,$body,$pdf);

					}

					/* Send completion SMS when enabled.*/
					if ($settingsdetail && $settingsdetail['otp'] == '1') {

						$smsData = $this->Communication_Model->getList('row', ['id' => '21','smsstatus' => '1']);

						if ($smsData) {

							$sms = str_replace(['{number of COC}'],[$id],$smsData['sms_body']);

							$this->sms(['no' => $pagedata['result']['u_mobile'],'msg' => $sms]);
						}
					}

					set_flash_message('success', 'Audit report finalized successfully.');
					redirect('auditor/auditstatement/index');
					return;
				}

				/* SUBMIT REPORT / RESUBMIT REPORT	*/
				if ( $submitAction === 'submitreport' || $submitAction === 'resubmitreport') {

					$reviewList = $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

					$auditStatus = '6';

					foreach ($reviewList as $review) {
						if ((string) $review['reviewtype'] === '1' && $review['status'] == '0') {
							$auditStatus = '3';	// make refix required
							break;
						}
					}

					$data = $this->Auditor_Model->actionStatement($requestData);

					if(!$data) {
						set_flash_message('error', 'Try Later.');
						redirect('auditor/auditstatement/index');
						return;
					}

					if($auditStatus == '3'){
						$adminchat = [
							'cocid' 	=> $requestData['cocid'],
							'fromid' 	=> $adminID,
							'toid' 		=> $requestData['auditorid'],
							'message' 	=> 'Admin : Hi ' . $pagedata['result']['u_name'] . ', The auditor has found failures relating to this COC, please see the Audit report for more details',
							'state1' 	=> '1',
							'type' 		=> '1',
							'created_by' => '2'
						];
						$this->Chat_Model->action($adminchat);

						$this->db->update('stock_management',['audit_status' => '3','notification' => '1'],['id' => $id]);
						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);
						
						$auditreviewrow = $this->Auditor_Model->getReviewList('row', ['coc_id' => $pagedata['result']['id'], 'reviewtype' => '1', 'status' => '0']);

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '11', 'type' => '4']);

						if ($auditreviewrow) {

							$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '22', 'emailstatus' => '1']);



							if ($notificationdata) {

								$pdf 		= FCPATH . 'assets/uploads/temp/' . $id . '.pdf';

								// $this->pdfauditreport($id, $pdf);
								$this->auditreportPdf($id, $pdf);



								$duedate 		= ($auditreviewrow) ? date('d-m-Y', strtotime($auditreviewrow['created_at'] . ' +' . $pagedata['settings']['refix_period'] . 'days')) : '';



								$body 		= str_replace(['{Plumbers Name and Surname}', '{COC number}', '{refix number} ', '{due date}'], [$pagedata['result']['u_name'], $pagedata['result']['id'], $pagedata['settings']['refix_period'], $duedate], $notificationdata['email_body']);

								$subject 	= str_replace(['{cocno}'], [$id], $notificationdata['subject']);

								$this->CC_Model->sentMail($pagedata['result']['u_email'], $subject, $body, $pdf);
								// $this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject, $body, $pdf);

								if (file_exists($pdf)) unlink($pdf);
							}



							if ($settingsdetail && $settingsdetail['otp'] == '1') {

								$smsdata 	= $this->Communication_Model->getList('row', ['id' => '22', 'smsstatus' => '1']);



								if ($smsdata) {

									$sms = str_replace(['{number of COC}'], [$id], $smsdata['sms_body']);

									$this->sms(['no' => $pagedata['result']['u_mobile'], 'msg' => $sms]);
								}
							}
						}

					}else{
						$this->db->update('stock_management',['audit_status' => '6','notification' => '1'],['id' => $id]);

					}




					set_flash_message('success', 'Successfully updated.');
					redirect('auditor/auditstatement/index');
					return;
				}

				/*
				* Other form submissions.
				*/
				// $data = $this->Auditor_Model->actionStatement($requestData);

				if ($data) {
					set_flash_message('success', 'Successfully updated.');
				} else {
					set_flash_message('error', 'Try Later.');
				}

				redirect('auditor/auditstatement/index');
				return;
			}


			$pagedata['userid'] 					= (isset($extras['auditorid'])) ? $extras['auditorid'] : $result['auditorid'];
			$plumberid								= $result['u_id'];
			
			$plumberuserdata				 		= $this->Plumber_Model->getList('row', ['id' => $plumberid], ['users', 'usersdetail', 'usersplumber', 'company']);


			/** added on 25-09-2026 */
			$pagedata['overall'] 					= $this->userperformancescore(['user_id' => $result['u_id']]);
			$pagedata['history'] 					= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $result['u_id']]);
			$pagedata['insurance_agencies'] 		= $this->Insuranceagencies_Model->getList('all');
			$pagedata['cl_installation'] 			= $this->Installationtype_Model->getList('all', ['designation' => $plumberuserdata['designation'], 'specialisations' => [], 'ids' => range(1, 8)]);
			$pagedata['cl_specialisations']			= $this->Installationtype_Model->getList('all', ['specialisations' => ['1', '4'], 'ids' => range(1, 8)]);


			$pagedata['notification'] 				= $this->getNotification();

			$pagedata['province'] 					= $this->getProvinceList();

			// $pagedata['installationtype']			= $this->getInstallationTypeList();
			$pagedata['installationtype'] 			= $this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => '1']);

			$pagedata['audit_coc_reason']			= $this->getAuditreason(['pagetype' => 'action', 'auditstatus' => $pagedata['result']['as_auditcomplete']]);

			$pagedata['auditorreportlist']			= $this->getAuditorReportingList((isset($extras['auditorid']) ? $extras['auditorid'] : ''));

			$pagedata['workmanshippt']				= $this->getWorkmanshipPoint();

			$pagedata['plumberverificationpt']		= $this->getPlumberVerificationPoint();

			$pagedata['cocverificationpt']			= $this->getCocVerificationPoint();

			$pagedata['noaudit']					= $this->getAuditorPoints($this->config->item('noaudit'));

			$pagedata['refixcompletept'] 			= $this->getAuditorPoints($this->config->item('refixcompletept'));

			$pagedata['cautionarypt'] 				= $this->getAuditorPoints($this->config->item('cautionarypt'));

			$pagedata['complimentpt'] 				= $this->getAuditorPoints($this->config->item('complimentpt'));

			$pagedata['cpdpt'] 						= $this->getAuditorPoints($this->config->item('cpdpt'));

			$pagedata['workmanship'] 				= $this->config->item('workmanship');

			$pagedata['yesno'] 						= $this->config->item('yesno');

			$pagedata['reviewtype'] 				= $this->config->item('reviewtype');

			$pagedata['specialisations']         	= $this->config->item('specialisations');

			$pagedata['incompleteCOCReasons']       = $this->config->item('incompleteCOCReasons');


			$pagedata['reviewlist']					= $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

			$pagedata['corrective_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => '1']);

			$pagedata['cautionary_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => '2']);

			$pagedata['compliment_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => 3]);

			$pagedata['disclosure_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => 5]);

			$pagedata['pendingCorrectiveCount'] = $this->Auditor_Model->getReviewList('count', ['coc_id' => $id,'reviewtype' => '1','status' => '0']);

			$pagedata['pendingEvidenceCount'] = $this->Auditor_Model->getReviewList('count', ['coc_id' => $id,'reviewtype' => '1','evidence_status' => '1']);

			$pagedata['menu']						= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);



			$data['plugins']						= ['datepicker', 'sweetalert', 'validation', 'select2','photoswipe'];/* 14/04/2023 - Image Popop */

			$pagedata['checkuserpermission']		= $this->checkUserPermission('28', '2');

			$pagedata['userdetails']                = $this->getUserDetails();

			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

			$auditstatus 	= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';
			$action = '';

			$status = isset($result['audit_status']) ? $result['audit_status'] : '';

			if ($status === '2' || $status == '7' || $status == '8') {
				$action = '
					<a href="' . base_url("auditor/auditstatement/index/exportfieldReport/" . $id) . '"
					class="btn auditor-theme-btn-primary btn-sm px-2 py-1" target="_blank">
						<i class="fa fa-file-pdf me-1"></i> Export Field Report
					</a>

					<a href="' . base_url("auditor/auditstatement/index/viewfieldReport/" . $id) . '"
					class="btn auditor-theme-btn-primary btn-sm px-2 py-1 d-none" target="_blank">
						<i class="fa fa-file-pdf me-1"></i> View Field Report
					</a>';
			}

			$pagedata['headertitle'] = '
				<div class="d-flex align-items-center flex-nowrap gap-2">
					<span>Audit Report#' . $id . ' - ' . $auditstatus . '</span>
					' . $action . '
				</div>';


			$roleType = (isset($data['result']) && !empty($data['result'])) ? $data['result']['u_type'] : '';
			$segment1 = $this->uri->segment(1);
			$dirName  = str_replace('/', '', $this->rootDir);			

			$data['content'] 					= $this->load->view('auditor/auditstatement/review', (isset($pagedata) ? $pagedata : ''), true);
			$this->layoutV2($data);
		
		}

	}

	

	public function view($id)

	{
		$userid 					= $this->getUserID();
		$page ="new";

		if($page == "old"){

			$this->getauditreview($id, ['pagetype' => 'view', 'viewcoc' => 'auditor/auditstatement/index/viewcoc', 'downloadattachment' => 'auditor/auditstatement/index/downloadattachment', 'seperatechat' => 'auditor/auditstatement/index/seperatechat/'.$id.'/view', 'auditreport' => 'auditor/auditstatement/index/auditreport/'.$id, 'roletype' => $this->config->item('roleauditor')], ['redirect' => 'auditor/auditstatement/index', 'auditorid' => $this->getUserID()]);
		}
		else{

			if (isset($extras['notification'])) {

				$this->db->update('stock_management', ['notification' => '0'], ['id' => $id]);
			}



			$extraparam = [];

			if (isset($extras['auditorid'])) $extraparam['auditorid'] 	= $extras['auditorid'];

			if (isset($extras['plumberid'])) $extraparam['user_id'] 		= $extras['plumberid'];

			$extraparam['page'] = 'review';

			$pagedata['pagetype'] = 'view';



			$result	= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']] + $extraparam, ['coclog','coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);
			if (!$result) {

				set_flash_message('error', 'No Record Found.');
				redirect('auditor/auditstatement/index');
			}

			$pagedata['settings'] 		= $this->Systemsettings_Model->getList('row');

			$pagedata['result']			= $result;


			$pagedata['userid'] 					= (isset($extras['auditorid'])) ? $extras['auditorid'] : $result['auditorid'];
			$plumberid								= $result['u_id'];
			
			$plumberuserdata				 		= $this->Plumber_Model->getList('row', ['id' => $plumberid], ['users', 'usersdetail', 'usersplumber', 'company']);


			/** added on 25-09-2026 */
			$pagedata['overall'] 					= $this->userperformancescore(['user_id' => $result['u_id']]);
			$pagedata['history'] 					= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $result['u_id']]);
			$pagedata['insurance_agencies'] 		= $this->Insuranceagencies_Model->getList('all');
			$pagedata['cl_installation'] 			= $this->Installationtype_Model->getList('all', ['designation' => $plumberuserdata['designation'], 'specialisations' => [], 'ids' => range(1, 8)]);
			$pagedata['cl_specialisations']			= $this->Installationtype_Model->getList('all', ['specialisations' => ['1', '4'], 'ids' => range(1, 8)]);


			$pagedata['notification'] 				= $this->getNotification();

			$pagedata['province'] 					= $this->getProvinceList();

			// $pagedata['installationtype']			= $this->getInstallationTypeList();
			$pagedata['installationtype'] 			= $this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => '1']);

			$pagedata['audit_coc_reason']			= $this->getAuditreason(['pagetype' => 'action', 'auditstatus' => $pagedata['result']['as_auditcomplete']]);

			$pagedata['auditorreportlist']			= $this->getAuditorReportingList((isset($extras['auditorid']) ? $extras['auditorid'] : ''));

			$pagedata['workmanshippt']				= $this->getWorkmanshipPoint();

			$pagedata['plumberverificationpt']		= $this->getPlumberVerificationPoint();

			$pagedata['cocverificationpt']			= $this->getCocVerificationPoint();

			$pagedata['noaudit']					= $this->getAuditorPoints($this->config->item('noaudit'));

			$pagedata['refixcompletept'] 			= $this->getAuditorPoints($this->config->item('refixcompletept'));

			$pagedata['cautionarypt'] 				= $this->getAuditorPoints($this->config->item('cautionarypt'));

			$pagedata['complimentpt'] 				= $this->getAuditorPoints($this->config->item('complimentpt'));

			$pagedata['cpdpt'] 						= $this->getAuditorPoints($this->config->item('cpdpt'));

			$pagedata['workmanship'] 				= $this->config->item('workmanship');

			$pagedata['yesno'] 						= $this->config->item('yesno');

			$pagedata['reviewtype'] 				= $this->config->item('reviewtype');

			$pagedata['specialisations']         	= $this->config->item('specialisations');

			$pagedata['incompleteCOCReasons']       = $this->config->item('incompleteCOCReasons');


			$pagedata['reviewlist']					= $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

			$pagedata['corrective_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => '1']);

			$pagedata['cautionary_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => '2']);

			$pagedata['compliment_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => 3]);

			$pagedata['disclosure_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => 5]);

			$pagedata['pendingCorrectiveCount'] = $this->Auditor_Model->getReviewList('count', ['coc_id' => $id,'reviewtype' => '1','status' => '0']);

			$pagedata['pendingEvidenceCount'] = $this->Auditor_Model->getReviewList('count', ['coc_id' => $id,'reviewtype' => '1','evidence_status' => '1']);

			$pagedata['menu']						= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);



			$data['plugins']						= ['datepicker', 'sweetalert', 'validation', 'select2', 'lightbox'];/* 14/04/2023 - Image Popop */

			$pagedata['checkuserpermission']		= $this->checkUserPermission('28', '2');

			$pagedata['userdetails']                = $this->getUserDetails();

			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

			$auditstatus 	= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';


			$pagedata['headertitle'] 			= "Audit Report#$id - $auditstatus";


			$roleType = (isset($data['result']) && !empty($data['result'])) ? $data['result']['u_type'] : '';
			$segment1 = $this->uri->segment(1);
			$dirName  = str_replace('/', '', $this->rootDir);			

			$data['content'] 					= $this->load->view('auditor/auditstatement/review', (isset($pagedata) ? $pagedata : ''), true);
			$this->layoutV2($data);
		
		}
	}

	

	public function viewcoc($id, $plumberid)

	{

		$this->coclogaction(

			$id, 

			['pagetype' => 'view', 'roletype' => $this->config->item('roleauditor'), 'electroniccocreport' => 'auditor/auditstatement/index/electroniccocreport/'.$id.'/'.$plumberid, 'noncompliancereport' => 'auditor/auditstatement/index/noncompliancereport/'.$id.'/'.$plumberid], 

			['redirect' => 'auditor/auditstatement/index', 'userid' => $plumberid, 'auditorid' => $this->getUserID()]

		);

	}

	

	public function seperatechat($id, $pagetype)

	{

		$this->getchat($id, ['roletype' => $this->config->item('roleauditor'), 'pagetype' => $pagetype], ['redirect' => 'auditor/auditstatement/index']);

	}

	

	public function history($id)

	{

		$this->getaudithistory($id, ['roletype' => $this->config->item('roleauditor')], ['redirect' => 'auditor/auditstatement/index', 'auditorid' => $this->getUserID()]);

	}

	

	public function diary($id)

	{

		if($this->input->post()){

			$requestData 				=   $this->input->post();

			$requestData['coc_id'] 		= 	$id;

			$requestData['user_id'] 	= 	$this->getUserID();

			

			$commentdata 	=  $this->Auditor_Comment_Model->action($requestData);	

			

			if($commentdata) set_flash_message('success', 'Comment Added Successfully.');	

			else set_flash_message('error', 'Try Later.');

			

			redirect('auditor/auditstatement/index/diary/'.$id); 

		}			

		

		$this->getauditdiary($id, ['roletype' => $this->config->item('roleauditor')], ['redirect' => 'auditor/auditstatement/index', 'auditorid' => $this->getUserID()]);

	}

	

	public function auditreport($id)

	{

		$this->pdfauditreport($id);

	}



	public function electroniccocreport($id, $userid)

	{	

		$this->pdfelectroniccocreport($id, $userid);

	}

	

	public function noncompliancereport($id, $userid)

	{	

		$this->pdfnoncompliancereport($id, $userid);

	}

	

	public function downloadattachment($cocid, $file){

		$file = './assets/uploads/chat/'.$cocid.'/'.$file;

		$this->downloadfile($file);

	}



	/*** Start - 14/09/2022 ***/

	public function report($id)

	{

		$this->getauditreport($id, ['roletype' => $this->config->item('roleauditor')], ['redirect' => 'auditor/auditstatement/index/']);

	}

	/*** End ***/


	/** 01-10-2026 */
	public function getImageLibrary()
	{
		$referenceType = trim($this->input->post('reference_type'));
		$referenceId   = (int) $this->input->post('reference_id');

		if ($referenceType == '' || $referenceId <= 0) {

			echo json_encode(['status'  => false,'message' => 'Invalid image library reference.']);
			return;
		}

		if (!$this->validateImageLibraryReference($referenceType, $referenceId)) {

			echo json_encode(['status'  => false,'message' => 'You do not have access to this image library.']);
			return;
		}

		$images = $this->Image_library_model->getList('all', ['reference_type' => $referenceType,'reference_id'   => $referenceId,'status'  => ['1']]);

		echo json_encode(['status' => true,'images' => $images]);
	}

	public function saveImageLibrary()
	{
		$referenceType = trim($this->input->post('reference_type'));
		$referenceId   = (int) $this->input->post('reference_id');
		$fileName      = trim($this->input->post('file_name'));

		if ($referenceType == '' || $referenceId <= 0 || $fileName == '') {
			echo json_encode([
				'status'  => false,
				'message' => 'Invalid image details.'
			]);
			return;
		}

		if (!$this->validateImageLibraryReference($referenceType, $referenceId)) {
			echo json_encode([
				'status'  => false,
				'message' => 'You do not have access to this image library.'
			]);
			return;
		}

		$extension = strtolower(
			pathinfo($fileName, PATHINFO_EXTENSION)
		);

		$allowedExtensions = [
			'jpg',
			'jpeg',
			'png',
			'webp'
		];

		if (!in_array($extension, $allowedExtensions)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Invalid image format.'
			]);
			return;
		}

		$filePath = 'assets/uploads/image_library/' . $fileName;

		$data = [
			'reference_type' => $referenceType,
			'reference_id'   => $referenceId,
			'file_name'      => $fileName,
			'original_name'  => $fileName,
			'file_path'      => $filePath,
			'mime_type'      => 'image/' . ($extension == 'jpg' ? 'jpeg' : $extension),
			'status'         => 1
		];

		$imageId = $this->Image_library_model->action($data);

		if (!$imageId) {

			echo json_encode([
				'status'  => false,
				'message' => 'Unable to save image.'
			]);

			return;
		}

		echo json_encode([
			'status' => true,
			'id'     => $imageId
		]);
	}

	public function updateImageLibrary()
	{
		$id = (int) $this->input->post('id');

		if ($id <= 0) {
			echo json_encode([
				'status'  => false,
				'message' => 'Invalid image.'
			]);
			return;
		}

		$image = $this->Image_library_model->getList(
			'row',
			[
				'id'     => $id,
				'status' => ['1']
			]
		);

		if (empty($image)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Image not found.'
			]);
			return;
		}

		if (!$this->validateImageLibraryReference(
			$image['reference_type'],
			$image['reference_id']
		)) {
			echo json_encode([
				'status'  => false,
				'message' => 'You do not have access to this image.'
			]);
			return;
		}

		if (
			!isset($_FILES['image']) ||
			$_FILES['image']['error'] != UPLOAD_ERR_OK
		) {
			echo json_encode([
				'status'  => false,
				'message' => 'Image upload failed.'
			]);
			return;
		}

		$extension = strtolower(
			pathinfo($image['file_name'], PATHINFO_EXTENSION)
		);

		$allowedExtensions = [
			'jpg',
			'jpeg',
			'png',
			'webp'
		];

		if (!in_array($extension, $allowedExtensions)) {
			$extension = 'png';
		}

		$filePath = FCPATH . $image['file_path'];

		if (!move_uploaded_file(
			$_FILES['image']['tmp_name'],
			$filePath
		)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Unable to update image file.'
			]);
			return;
		}

		$updated = $this->Image_library_model->action([
			'id'        => $id,
			'file_size' => filesize($filePath),
			'mime_type' => 'image/' . (
				$extension == 'jpg'
					? 'jpeg'
					: $extension
			)
		]);

		if ($updated === false) {
			echo json_encode([
				'status'  => false,
				'message' => 'Unable to update image record.'
			]);
			return;
		}

		echo json_encode([
			'status' => true,
			'id'     => $id
		]);
	}

	public function removeImageLibrary()
	{
		$id = (int) $this->input->post('id');

		if ($id <= 0) {
			echo json_encode([
				'status'  => false,
				'message' => 'Invalid image.'
			]);
			return;
		}

		$image = $this->Image_library_model->getList('row', [
			'id'     => $id,
			'status' => ['1']
		]);

		if (empty($image)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Image not found.'
			]);
			return;
		}

		if (!$this->validateImageLibraryReference(
			$image['reference_type'],
			$image['reference_id']
		)) {
			echo json_encode([
				'status'  => false,
				'message' => 'You do not have access to this image.'
			]);
			return;
		}

		$removed = $this->Image_library_model->remove([
			'id' => $id
		]);

		echo json_encode([
			'status' => $removed ? true : false
		]);
	}

	private function validateImageLibraryReference($referenceType, $referenceId)
	{
		if ($referenceType == '' || $referenceId <= 0) {
			return false;
		}

		if ($referenceType == 'coc') {

			$userid = $this->getUserID();

			$result = $this->Coc_Model->getCOCList('row',['id'         => $referenceId,'coc_status' => ['2'],'auditorid'  => $userid],['coclog','coclogprovince','coclogcity','coclogsuburb','coclogcompany','users','usersdetail','usersplumber','auditordetails','auditorstatement']);

			return !empty($result);
		}

		return false;
	}

	public function exportfieldReport($id)
	{

		$this->pdfauditfieldreport($id);

	}


	public function viewfieldReport($id)

	{

		$result							= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']], ['coclog','coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);
		$pagedata['result']				= $result;
		$pagedata['specialisations']    = $this->config->item('specialisations');
		$pagedata['overall'] 			= $this->userperformancescore(['user_id' => $result['u_id']]);
		$pagedata['history'] 			= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $result['u_id']]);
		$pagedata['top_audit_fails']	= $this->Auditor_Model->getTop20AuditFails($id,$result['u_id']);
		$pagedata['cl_installation'] 			= $this->Installationtype_Model->getList('all', ['designation' => $result['designation'], 'specialisations' => [], 'ids' => range(1, 8)]);
		$pagedata['cl_specialisations']			= $this->Installationtype_Model->getList('all', ['specialisations' => ['1', '4'], 'ids' => range(1, 8)]);

		$html = $this->load->view('pdf/auditor_field_report', (isset($pagedata) ? $pagedata : ''), true);			

		echo $html;
		
	}
	
}

