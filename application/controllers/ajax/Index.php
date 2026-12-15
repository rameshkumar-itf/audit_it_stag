<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();

		//[24-11-2026 security] Internal AJAX endpoints are for logged-in users only.
		// The public registration page (registration/plumber) calls these without a login, so they stay open.
		$publicmethods = ['ajaxplumberidentitynumberprofile', 'ajaxfileupload', 'ajaxcity', 'ajaxsuburb', 'ajaxcityaction', 'ajaxsuburbaction'];
		if (!in_array(strtolower($this->router->fetch_method()), $publicmethods) && $this->getUserID() == '') {
			$this->output->set_status_header(401);
			header('Content-Type: application/json');
			echo json_encode(['status' => '0', 'message' => 'Your session has expired. Please log in again.']);
			exit;
		}

		$this->load->model('CC_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Company_Model');
		$this->load->model('Managearea_Model');
		$this->load->model('Subtype_Model');
		$this->load->model('Noncompliancelisting_Model');
		$this->load->model('Noncompliance_Model');
		$this->load->model('Coc_Ordermodel');
		$this->load->model('Reportlisting_Model');
		$this->load->model('Plumberperformance_Model');
		$this->load->model('Auditor_Reportlisting_Model');
		$this->load->model('Chat_Model');
		$this->load->model('Auditor_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('Message_Model');
		$this->load->model('Regenerate_Invoices_Model');
		$this->load->model('Renewal_Model');
		$this->load->model('Company_allocatecoc_Model');
		$this->load->model('Reportstatement_Model');
		$this->load->model('Resellers_allocatecoc_Model');
		$this->load->model('Image_library_model');
		$this->load->model('Coc_Model');
		$this->load->model('Psan_Model');
		$this->load->model('Psanlisting_Model');
		$this->load->model('Psanobservation_Model');

	}

	public function ajaxfileupload()
	{
		$post = $this->input->post();
		$path = strval($post['path']);
		$type = strval($post['type']);
		$type_check = explode("|", $post['type']);
		if (isset($type_check['7']) && $type_check['7'] == 'star') {
			$type = '*';
		}
		$result = $this->CC_Model->fileUpload('file', $path, $type);
		echo json_encode($result);
	}

	public function ajaxfileupload1()
	{
		$post = $this->input->post();
		$path = $post['path'];
		$type = $post['type'];
		$this->createDirectory($path);
		$result = [];

		$count = count($_FILES['file']['name']);

		for ($i = 0; $i < $count; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				$_FILES['files']['name'] = $_FILES['file']['name'][$i];
				$_FILES['files']['type'] = $_FILES['file']['type'][$i];
				$_FILES['files']['tmp_name'] = $_FILES['file']['tmp_name'][$i];
				$_FILES['files']['error'] = $_FILES['file']['error'][$i];
				$_FILES['files']['size'] = $_FILES['file']['size'][$i];

				$config['upload_path'] = $path;
				// $config['file_name']     = $_FILES['files']['name'][$i];
				$config['allowed_types'] = ($type == '') ? 'jpeg|jpg|png' : $type;
				$config['remove_spaces'] = true;
				$config['encrypt_name'] = true;

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('files')) {
					$uploadData = $this->upload->data();
					$filename = $uploadData['file_name'];

					$result[] = $filename;
				} else {
					echo $this->upload->display_errors();
				}
			}
		}

		echo json_encode(['success' => implode(',', $result)]);
	}

	public function ajax_fileupload()
	{
		$post 	= $this->input->post();
		$path 	= $post['path'];
		$type 	= isset($post['type']) ? json_decode($post['type'], true) : ['jpeg', 'jpg', 'png', 'jfif'];
		$coc 	= isset($post['cocinfo']) ? json_decode($post['cocinfo'], true) : [];
		$logData['fileupload'] 	= date('Y-m-d H:i:s');
		$logData['cocdetails']	= $coc;
		$upload_max_filesize = ini_get('upload_max_filesize');
		$post_max_size = ini_get('post_max_size');
		$logData['upload_max_filesize'] =  $upload_max_filesize;
		$logData['post_max_size'] 		=  $post_max_size;
		$logData['files_record'] 		=  [];

		$result = [];

		$count = count($_FILES['file']['name']);
		// print_r($_FILES['file']['name']);exit();
		for ($i = 0; $i < $count; $i++) {
			if (!empty($_FILES['file']['name'][$i])) {
				// echo "st";exit();

				$fileName = $_FILES['file']['name'][$i];
				$fileTmpName = $_FILES['file']['tmp_name'][$i];
				$fileSize = $_FILES['file']['size'][$i];
				$fileError = $_FILES['file']['error'][$i];
				$fileType = $_FILES['file']['type'][$i];
				$fileLog = [
					'file_number' => $i,
					'name' => $fileName,
					'temporary_path' => $fileTmpName,
					'size' => $fileSize . ' bytes',
					'error' => $fileError,
					'type' => $fileType
				];
				$logData['files_record']	= $fileLog;
				$this->CC_Model->sentMail('azhaguthilip@itflexians.com', 'Image upload - ' . $coc['cocnumber'], json_encode($logData));
				$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				$mimeType = mime_content_type($fileTmpName);
				// echo "string";exit();

				// Check if the file extension is allowed
				if (in_array($fileExt, $type)) {
					// Optional: Check MIME type for additional validation
					if ($fileExt == 'jfif' && $mimeType != 'image/jpeg') {
						$errors[] = "The MIME type for jfif files must be image/jpeg.";
						continue;
					}

					if ($fileError === 0) {
						if ($fileSize <= 5242880) { // 5MB max size
							$newFileName = uniqid('', true) . '.' . $fileExt;
							$fileDestination = $path . $newFileName;
							// echo $fileDestination;
							if (move_uploaded_file($fileTmpName, $fileDestination)) {
								$result[] = $newFileName;
							} else {
								$errors[] = "There was an error uploading {$fileName}.";
							}
						} else {
							$errors[] = "{$fileName} is too large.";
						}
					} else {
						$errors[] = "There was an error uploading {$fileName}.";
					}
				} else {
					$errors[] = "The filetype of {$fileName} is not allowed.";
				}
			}
		}
		if (strlen(implode(',', $result)) > 0) {
			$logData['cocdetails']	= $coc;
			$logData['success'] 	= "Success";
			$this->CC_Model->sentMail('azhaguthilip@itflexians.com', 'Success message', json_encode($logData));
		}

		echo json_encode(['success' => implode(',', $result)]);
	}

	public function ajaxsubtype()
	{
		$post = $this->input->post();
		// print_r($post);exit();
		$result = $this->Subtype_Model->getList('all', ['status' => ['1']] + $post);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxreportlisting()
	{
		$post = $this->input->post();
		// print_r($post);exit();
		$result = $this->Reportlisting_Model->getList('all', ['status' => ['1']] + $post);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	/** added on 29-06-2026 */
	public function ajaxreportstatement()
	{
		$post = $this->input->post();

		$result = $this->Reportstatement_Model->getList('all', ['status' => ['1']] + $post);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxreportfinding()
	{
		$post = $this->input->post();

		$result = $this->Reportlisting_Model->getList('all', [
			'installationtypeid' => $post['installationtypeid'],
			'subtypeid'          => $post['subtypeid'],
			'statementid'        => $post['statementid'],
			'status'             => ['1']
		]);

		if (count($result) > 0) {
			$json = [
				'status' => '1',
				'result' => $result
			];
		} else {
			$json = [
				'status' => '0',
				'result' => []
			];
		}

		echo json_encode($json);
	}

	public function ajaxpsanstatement()
	{
		$post = $this->input->post();
		$installationtype = isset($post['installationtypeid']) ? $post['installationtypeid'] : (isset($post['installationtype']) ? $post['installationtype'] : '');
		$subtype = isset($post['subtypeid']) ? $post['subtypeid'] : (isset($post['subtype']) ? $post['subtype'] : '');

		$params = ['status' => ['1']];
		if ($installationtype != '') $params['installationtype'] = $installationtype;
		if ($subtype != '') $params['subtype'] = $subtype;

		$result = $this->Psanlisting_Model->getList('all', $params);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxpsanobservation()
	{
		$post = $this->input->post();
		$installationtype = isset($post['installationtypeid']) ? $post['installationtypeid'] : (isset($post['installation_id']) ? $post['installation_id'] : '');
		$subtype = isset($post['subtypeid']) ? $post['subtypeid'] : (isset($post['subtype_id']) ? $post['subtype_id'] : '');
		$statementid = isset($post['statementid']) ? $post['statementid'] : (isset($post['statement']) ? $post['statement'] : '');

		$params = ['status' => ['1']];
		if ($installationtype != '') $params['installation_id'] = $installationtype;
		if ($subtype != '') $params['subtype_id'] = $subtype;
		if ($statementid != '') $params['statement'] = $statementid;

		$result = $this->Psanobservation_Model->getList('all', $params);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}


	public function ajaxcity()
	{
		$post = $this->input->post();
		$post['orderby'] = "c.name asc";
		$result = $this->Managearea_Model->getListCity('all', $post);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxcityaction()
	{
		$post = $this->input->post();
		$checkname = $this->Managearea_Model->citynamevalidation(['name' => $post['city1']]);

		if ($checkname == '0') {
			$result = $this->Managearea_Model->action($post);

			if ($result) {
				$resultdata = $this->Managearea_Model->getListCity('row', ['id' => $result]);
				$json = ['status' => '1', 'result' => $resultdata];
			} else {
				$json = ['status' => '0', 'result' => []];
			}
		} else {
			$json = ['status' => '2', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxsuburb()
	{
		$post = $this->input->post();
		$post['orderby'] = "name asc";
		$result = $this->Managearea_Model->getListSuburb('row', $post);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxsuburbaction()
	{
		$post = $this->input->post();
		$checkname = $this->Managearea_Model->suburbnamevalidation(['name' => $post['suburb']]);

		if ($checkname == '0') {
			$result = $this->Managearea_Model->action($post);

			if ($result) {
				$resultdata = $this->Managearea_Model->getListSuburb('row', ['id' => $result]);
				$json = ['status' => '1', 'result' => $resultdata];
			} else {
				$json = ['status' => '0', 'result' => []];
			}
		} else {
			$json = ['status' => '2', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxskillaction()
	{
		$post = $this->input->post();

		if (isset($post['action']) && $post['action'] == 'delete') {
			$result = $this->Plumber_Model->deleteSkillList($post['skillid']);
		} else {
			if (isset($post['action']) && $post['action'] == 'edit') {
				$result['skillid'] = $post['skillid'];
			} else {
				$result = $this->Plumber_Model->action($post);
			}

			$result = $this->Plumber_Model->getSkillList('row', ['id' => $result['skillid']]);
		}

		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}

	public function ajaxnoncompliancelisting()
	{
		$post = $this->input->post();
		$result = $this->Noncompliancelisting_Model->getList('row', $post + ['status' => ['1']]);
		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}

	public function ajaxnoncomplianceaction()
	{
		$post = $this->input->post();

		if (isset($post['action']) && $post['action'] == 'delete') {
			$result = $this->Noncompliance_Model->delete($post['id']);
		} else {
			if (isset($post['action']) && $post['action'] == 'edit') {
				$result = $post['id'];
			} else {

				if (empty($post['id']) && isset($post['coc_id'])) {
					$existingCount = $this->Noncompliance_Model->getList('count', ['coc_id' => $post['coc_id']]);
					if ($existingCount == 0) {
						echo json_encode(['status' => '0', 'message' => 'Non-compliances can only be added to COCs that already have existing non-compliances.']);
						return;
					}
				}
				$result = $this->Noncompliance_Model->action($post);
			}

			$result = $this->Noncompliance_Model->getList('row', ['id' => $result]);
		}

		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}

	/*public function ajaxreviewaction()
			 {
				 $post 				= $this->input->post();
				 
				 if(isset($post['action']) && $post['action']=='delete'){
					 $result = $this->Auditor_Model->deleteReview($post['id']);
				 }else{
					 if(isset($post['action']) && $post['action']=='edit'){
						 $result = $post['id'];
					 }else{
						 $result = $this->Auditor_Model->actionReview($post);
					 }
					 
					 $result = $this->Auditor_Model->getReviewList('row', ['id' => $result]);
				 }
				 
				 if($result){
					 $json = ['status' => '1', 'result' => $result];
				 }else{
					 $json = ['status' => '0'];
				 }
				 
				 echo json_encode($json);
			 }*/

	public function ajaxreviewaction()
	{
		$post = $this->input->post();
		$created_by = $this->getuserID();
		$datetime = date('Y-m-d H:i:s');
		// print_r($post);die;
		if (isset($post['action']) && $post['action'] == 'delete') {

			if (isset($post['roletype']) && $post['roletype'] == '1') {
				$review_data = $this->Auditor_Model->getReviewList('row', ['id' => $post['id']]);
				if (isset($post['image3']) && $post['image3'] != '') {
					$imagedata = '- <a href=' . base_url() . '/assets/uploads/auditor/statement/' . $post['image3'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
				} else {
					$imagedata = '';
				}

				$message = 'Review ' . $review_data['statementname'] . ' ' . $this->config->item('reviewtype')[$review_data['reviewtype']] . ' removed - ' . $post['reasontext'] . ' ' . $imagedata . '';

				$commentdata = [
					'auditor_id' => $review_data['auditor_id'],
					'coc_id' => $review_data['coc_id'],
					'plumber_id' => $review_data['plumber_id'],
					'admin_id' => $created_by,
					'message' => $message,
					'type' => '1',
					'action' => '1',
					'datetime' => $datetime,
				];
				$this->db->insert('diary', $commentdata);
			}

			$result = $this->Auditor_Model->deleteReview($post['id']);
		} else {
			if (isset($post['action']) && $post['action'] == 'edit') {
				$result = $post['id'];

				/*if ((isset($post['roletype']) && $post['roletype'] =='1') && (isset($post['reviewreason']) && isset($post['image2']))) {
															$AddedreviewData = $this->Auditor_Model->getReviewList('row', ['id' => $result]);
															if (isset($post['image2']) && $post['image2'] !=''){
																$imagedata = '- <a href='.base_url().'/assets/uploads/auditor/statement/'.$post['image2'].''.' target="_blank">'.'Reason file link'.'</a>';
															}else{
																$imagedata = '';
															}

															$message = 'Review '.$AddedreviewData['statementname'].' '.$this->config->item('reviewtype')[$AddedreviewData['reviewtype']].' edited - '.$post['reviewreason'].' '.$imagedata.'';


																	$commentdata = [
																	'auditor_id' 	=> $AddedreviewData['auditor_id'],
																	'coc_id' 		=> $AddedreviewData['coc_id'],
																	'plumber_id' 	=> $AddedreviewData['plumber_id'],
																	'admin_id' 		=> $created_by,
																	'message' 		=> $message,
																	'type' 			=> '1',
																	'action' 		=> '1',
																	'datetime' 		=> $datetime,
																	];
																	print_r($commentdata);die;
																	$this->db->insert('diary',$commentdata);
														}*/
			} else {
				// print_r($post);die;
				$result = $this->Auditor_Model->actionReview($post);

				// if (isset($post['roletype']) && $post['roletype'] =='1' && $post['rqst_type'] !='change_status' && $post['id'] =='') {
				if ((isset($post['hiddenroletype']) && $post['hiddenroletype'] == '1') && $post['id'] == '') {
					$AddedreviewData = $this->Auditor_Model->getReviewList('row', ['id' => $result]);
					if (isset($post['image2']) && $post['image2'] != '') {
						$imagedata = '- <a href=' . base_url() . '/assets/uploads/auditor/statement/' . $post['image2'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
					} else {
						$imagedata = '';
					}

					$message = 'Review ' . $AddedreviewData['statementname'] . ' ' . $this->config->item('reviewtype')[$AddedreviewData['reviewtype']] . ' added - ' . $post['reviewreason'] . ' ' . $imagedata . '';


					$commentdata = [
						'auditor_id' => $post['auditorid'],
						'coc_id' => $post['cocid'],
						'plumber_id' => $post['plumberid'],
						'admin_id' => $created_by,
						'message' => $message,
						'type' => '1',
						'action' => '1',
						'datetime' => $datetime,
					];
					$this->db->insert('diary', $commentdata);
				} elseif (isset($post['roletype']) && $post['roletype'] == '1' && $post['rqst_type'] == 'change_status' && $post['id'] != '') {
					if ($post['status'] == '1') {
						$update_status = "Completed";
					} else {
						$update_status = "Incomplete";
					}

					$AddedreviewData = $this->Auditor_Model->getReviewList('row', ['id' => $post['id']]);
					if (isset($post['image2']) && $post['image2'] != '') {
						$imagedata = '- <a href=' . base_url() . '/assets/uploads/auditor/statement/' . $post['image2'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
					} else {
						$imagedata = '';
					}

					$message = 'Review ' . $AddedreviewData['statementname'] . ' ' . $this->config->item('reviewtype')[$AddedreviewData['reviewtype']] . ' updated to ' . $update_status . ' - ' . $post['reviewreason'] . ' ' . $imagedata . '';


					$commentdata = [
						'auditor_id' => $post['auditorid'],
						'coc_id' => $post['cocid'],
						'plumber_id' => $post['plumberid'],
						'admin_id' => $created_by,
						'message' => $message,
						'type' => '1',
						'action' => '1',
						'datetime' => $datetime,
					];
					$this->db->insert('diary', $commentdata);
				} elseif ((isset($post['hiddenroletype']) && isset($post['id'])) && ($post['hiddenroletype'] == '1' && $post['id'] != '')) {

					$AddedreviewData = $this->Auditor_Model->getReviewList('row', ['id' => $post['id']]);
					if (isset($post['image2']) && $post['image2'] != '') {
						$imagedata = '- <a href=' . base_url() . '/assets/uploads/auditor/statement/' . $post['image2'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
					} else {
						$imagedata = '';
					}

					$message = 'Review ' . $AddedreviewData['statementname'] . ' ' . $this->config->item('reviewtype')[$AddedreviewData['reviewtype']] . ' edited - ' . $post['reviewreason'] . ' ' . $imagedata . '';


					$commentdata = [
						'auditor_id' => $AddedreviewData['auditor_id'],
						'coc_id' => $AddedreviewData['coc_id'],
						'plumber_id' => $AddedreviewData['plumber_id'],
						'admin_id' => $created_by,
						'message' => $message,
						'type' => '1',
						'action' => '1',
						'datetime' => $datetime,
					];
					$this->db->insert('diary', $commentdata);
				}
			}

			$result = $this->Auditor_Model->getReviewList('row', ['id' => $result]);
		}

		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}


	public function ajaxaudit_onholdaction()
	{

		$post = $this->input->post();
		$created_by = $this->getuserID();
		$post['datetime'] = date('Y-m-d');
		$post['hold'] = '1';
		$result = $this->Auditor_Model->action_Auditonhold($post);
		$this->CC_Model->diaryactivity(['auditorid' => $post['auditorid'], 'plumberid' => $post['plumberid'], 'cocid' => $post['cocid'], 'type' => '4', 'message' => "refix-period should be incremented by " . $post['refixdays'] . " days, " . $post['reason']]);

		return $result;
	}

	public function ajaxreviewrating()
	{
		$post = $this->input->post();
		$result = $this->Auditor_Model->getReviewRating('row', $post);

		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}

	public function ajaxauditorreportinglist()
	{
		$post = $this->input->post();
		$data = $this->Auditor_Reportlisting_Model->getList('row', ['id' => $post['id'], 'status' => ['1']]);

		if ($data) {
			$json = ['status' => '1', 'result' => $data];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxplumberperformancelist()
	{
		$post = $this->input->post();
		$data = $this->Plumberperformance_Model->getList('row', ['id' => $post['id']]);

		if ($data) {
			$json = ['status' => '1', 'result' => $data];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxuserautocomplete()
	{
		$post = $this->input->post();

		if ($post['type'] == 3) {
			$data = $this->Coc_Ordermodel->autosearchPlumber($post);
			foreach ($data as &$row) {
				$cocAllocation = $this->Coc_Ordermodel->getCocAvailable($row['id']);
				$row['count'] = $cocAllocation['available_count'];
			}

		} else if ($post['type'] == 6) {
			$data = $this->Coc_Ordermodel->autosearchReseller($post);
		} else if ($post['type'] == 5) {
			$data = $this->Coc_Ordermodel->autosearchAuditor($post);
		} else if ($post['type'] == 4) {
			$data = $this->Coc_Ordermodel->autosearchCompany($post);
		}


		echo json_encode($data);
	}


	public function ajaxchat()
	{
		$post = $this->input->post();
		$result = $this->Chat_Model->getList('all', $post);

		if (count($result)) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxchatviewed()
	{
		$post = $this->input->post();
		$result = $this->Chat_Model->getList('count', $post);

		if ($result != 0) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxchataction()
	{
		$post = $this->input->post();
		$result = $this->Chat_Model->action($post);

		if ($result) {
			$json = ['status' => '1', 'result' => ['id' => $result]];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxdelete()
	{
		$post = $this->input->post();
		$result = $this->Chat_Model->delete($post);

		if ($result) {
			$json = ['status' => '1', 'result' => []];
		} else {
			$json = ['status' => '0', 'result' => []];
		}

		echo json_encode($json);
	}

	public function ajaxdtaudithistory()
	{
		$post = $this->input->post();
		$totalcount = $this->Auditor_Model->getReviewList('count', $post);
		$results = $this->Auditor_Model->getReviewList('all', $post);

		$totalrecord = [];
		if (count($results) > 0) {
			foreach ($results as $result) {
				$totalrecord[] = [
					'date' => !empty($result['created_at']) ? date('d-m-Y', strtotime($result['created_at'])) : '-',
					'auditor' => $result['auditorname'],
					'installationtype' => $result['installationtypename'],
					'subtype' => $result['subtypename'],
					'statementname' => $result['statementname'],
					'finding' => $this->config->item('reviewtype')[$result['reviewtype']]
				];
			}
		}

		$json = array(
			"draw" => intval($post['draw']),
			"recordsTotal" => intval($totalcount),
			"recordsFiltered" => intval($totalcount),
			"data" => $totalrecord
		);

		echo json_encode($json);
	}


	/*public function ajaxotp(){
				 $post		= $this->input->post();
				 $userdata 	= $this->getUserDetails();
				 $userid 	= $userdata['id'];
				 $mobile 	= str_replace([' ', '(', ')', '-'], ['', '', '', ''], trim(isset($post['mobile']) ? $post['mobile'] : $userdata['mobile_phone']));
				 $otp		= rand (10000, 99999);
				 
				 $query = $this->db->get_where('otp', ['user_id' => $userid]);
				 if ($query->num_rows() == 1) {
					 $this->db->update('otp', ['otp' => $otp, 'mobile' => $mobile], ['user_id' => $userid]);
				 }else{
					 $this->db->insert('otp', ['otp' => $otp, 'mobile' => $mobile, 'user_id' => $userid]);
				 }		
				 
				 $settingsdetail = $this->Systemsettings_Model->getList('row');
				 if($settingsdetail && $settingsdetail['otp']=='0'){
					 echo $otp;
					 $this->sms(['no' => $mobile, 'otpcode' => $otp, 'msg' => 'One Time Password is '.$otp, 'userid' => $userdata['id'], 'email' => $userdata['email'], 'smsenable' => '0']);
				 }else{
					 $this->sms(['no' => $mobile, 'otpcode' => $otp, 'msg' => 'One Time Password is '.$otp, 'userid' => $userdata['id'], 'email' => $userdata['email'], 'smsenable' => '1']);
					 echo '';
				 }
			 }*/

	public function ajaxotp()
	{
		$post = $this->input->post();

		if (isset($post['pagetype']) && $post['pagetype'] == 'reseller_allocation') {
			$userid = $post['plumberid'];
			$userdata = $this->getUserDetails($userid);
		} else {
			$userdata = $this->getUserDetails();
			$userid = $userdata['id'];
		}

		$mobile = str_replace([' ', '(', ')', '-'], ['', '', '', ''], trim(isset($post['mobile']) ? $post['mobile'] : $userdata['mobile_phone']));
		$otp = rand(10000, 99999);

		$query = $this->db->get_where('otp', ['user_id' => $userid]);
		if ($query->num_rows() == 1) {
			$this->db->update('otp', ['otp' => $otp, 'mobile' => $mobile], ['user_id' => $userid]);
		} else {
			$this->db->insert('otp', ['otp' => $otp, 'mobile' => $mobile, 'user_id' => $userid]);
		}

		$settingsdetail = $this->Systemsettings_Model->getList('row');
		if ($settingsdetail && $settingsdetail['otp'] == '0') {
			echo $otp;
			$this->sms(['no' => $mobile, 'otpcode' => $otp, 'msg' => 'One Time Password is ' . $otp, 'userid' => $userdata['id'], 'email' => $userdata['email'], 'smsenable' => '0']);
		} else {
			$this->sms(['no' => $mobile, 'otpcode' => $otp, 'msg' => 'One Time Password is ' . $otp, 'userid' => $userdata['id'], 'email' => $userdata['email'], 'smsenable' => '1']);
			echo '';
		}
	}

	/*public function ajaxotpverification(){
				 $requestdata 	= $this->input->post();
				 $userid 		= $this->getUserID();
				 
				 $result = $this->db->from('otp')->where(['otp' => $requestdata['otp'], 'user_id' => $userid])->get()->row_array();
				 
				 if ($result) {
					 echo '1';
				 }else{
					 echo '0';
				 }
			 }*/
	public function ajaxotpverification()
	{
		$requestdata = $this->input->post();
		if (isset($requestdata['pagetype']) && $requestdata['pagetype'] == 'reseller_allocation') {
			$userid = $requestdata['plumberid'];
		} else {
			$userid = $this->getUserID();
		}

		$result = $this->db->from('otp')->where(['otp' => $requestdata['otp'], 'user_id' => $userid])->get()->row_array();

		if ($result) {
			echo '1';
		} else {
			echo '0';
		}
	}

	/* 20-11-2026: one-time code before purchasing COCs / PSANs (popup common/purchase-otp, same steps as Log COC).
	 * POST method = email | sms: the code goes only to the chosen registered contact. Same otp table as ajaxotp, and
	 * ajaxotpverification checks it. The code is returned (sample) only in test mode (system setting otp = 0). */
	public function ajaxpurchasecode()
	{
		$userdata 	= $this->getUserDetails();
		$userid 	= isset($userdata['id']) ? $userdata['id'] : '';
		$method 	= (string) $this->input->post('method');
		$mobile 	= str_replace([' ', '(', ')', '-'], '', trim((string) ($userdata['mobile_phone'] ?? '')));
		$email 		= trim((string) ($userdata['email'] ?? ''));
		$sentto 	= '';

		$this->output->set_content_type('application/json');
		if ($userid == '') return $this->output->set_output(json_encode(['status' => false, 'message' => 'Your session has ended. Log in again.']));
		if (!in_array($method, ['email', 'sms'], true)) return $this->output->set_output(json_encode(['status' => false, 'message' => 'Choose where to receive the code.']));

		if ($method == 'email' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$sentto = substr($email, 0, 1) . '******' . substr($email, strrpos($email, '@'));
		} elseif ($method == 'sms' && strlen(preg_replace('/\D/', '', $mobile)) >= 7) {
			$digits = preg_replace('/\D/', '', $mobile);
			$sentto = substr($digits, 0, 3) . ' *** ' . substr($digits, -4);
		}
		if ($sentto == '') return $this->output->set_output(json_encode(['status' => false, 'message' => $method == 'email' ? 'No registered email address was found on your profile.' : 'No registered mobile number was found on your profile.']));

		$otp = rand(10000, 99999);
		if ($this->db->get_where('otp', ['user_id' => $userid])->num_rows() > 0) {
			$this->db->update('otp', ['otp' => $otp, 'mobile' => $mobile, 'email' => $email], ['user_id' => $userid]);
		} else {
			$this->db->insert('otp', ['otp' => $otp, 'mobile' => $mobile, 'email' => $email, 'user_id' => $userid]);
		}

		if ($method == 'email') {
			$body = 'Hi,<br>Please use the following OTP code to purchase documents on the Audit-IT website.<br>OTP code: ' . $otp . '<br>Best Regards<br>The PIRB Team<br>Tel: 0861 747 275<br>Email: info@pirb.co.za<br>Please do not reply to this email, as it will not be responded to.';
			$this->CC_Model->sentMail($email, 'OTP Verification', $body);
		} else {
			/* No email key, so sms() only sends the SMS */
			$this->sms(['no' => $mobile, 'msg' => 'One Time Password is ' . $otp, 'userid' => $userid]);
		}

		$settings = $this->Systemsettings_Model->getList('row');
		return $this->output->set_output(json_encode([
			'status' 	=> true,
			'sentto' 	=> $sentto,
			'sample' 	=> ($settings && $settings['otp'] == '0') ? (string) $otp : ''
		]));
	}

	public function ajaxdtresellers()
	{
		$post = $this->input->post();
		$totalcount = $this->Resellers_allocatecoc_Model->getstockList('count', $post);
		$results = $this->Resellers_allocatecoc_Model->getstockList('all', $post);

		$totalrecord = [];
		if (count($results) > 0) {
			foreach ($results as $result) {
				if ($result['allocatedby'] > 0 && $result['coc_status'] != '10') {

					$status = "Allocated";
					$name = $result['name'] . " " . $result['surname'];
					// $timestamp = strtotime($result['allocation_date']);
					// $newDate = date('d-F-Y H:i:s', $timestamp);
					$newDate = !empty($result['allocation_date']) ? date('d-F-Y H:i:s', strtotime($result['allocation_date'])) : '-';
				} else if ($result['allocatedby'] > 0 && $result['coc_status'] == '10') {
					$status = "Expired";
					$name = $result['name'] . " " . $result['surname'];
					// $timestamp = strtotime($result['allocation_date']);
					// $newDate = date('d-F-Y H:i:s', $timestamp);
					$newDate = !empty($result['allocation_date']) ? date('d-F-Y H:i:s', strtotime($result['allocation_date'])) : '-';
				} else if ($result['coc_status'] == '10') {
					$status = "Expired";
					$name = "";
					$newDate = "";
				} else {
					$status = "In stock";
					$name = "";
					$newDate = "";
				}

				$expiryDate = '-';
				$expirydate_raw = null;


				if (!in_array($result['coc_status'], ['1', '2', '7']) && !empty($result['allocation_date'])) {

					$allocationDate = $result['allocation_date'];

					$allocatedTimestamp = strtotime($allocationDate . ' +3 years');

					$minExpiryTimestamp = strtotime('2026-03-01');

					if ($allocatedTimestamp < $minExpiryTimestamp) {
						$expirydate_raw = date('Y-m-d', $minExpiryTimestamp);
					} else {
						$expirydate_raw = date('Y-m-d', $allocatedTimestamp);
					}

					$expiryDate   = date('d-m-Y', strtotime($expirydate_raw));
				}

				$stockcount = 0;
				$totalrecord[] = [
					'cocno' => $result['id'],
					'status' => $status,
					'datetime' => $newDate,
					'expiry_date'  => $expiryDate,
					'expirydate_raw' => $expirydate_raw,
					'invoiceno' => $result['invoiceno'],
					'name' => $name,
					'registration_no' => $result['registration_no'],
					'company' => $result['company'],

				];
			}
		}

		// ---- Sorting for Expiry Date (Server-side) ----

		$orderColumn = isset($post['order'][0]['column']) ? $post['order'][0]['column'] : null;
		$orderDir    = isset($post['order'][0]['dir']) ? $post['order'][0]['dir'] : 'asc';


		if ($orderColumn == 6) {

			usort($totalrecord, function ($a, $b) use ($orderDir) {

				$A = $a['expirydate_raw'];
				$B = $b['expirydate_raw'];

				// Always push NULL to bottom
				if (empty($A) && empty($B)) return 0;
				if (empty($A)) return 1;
				if (empty($B)) return -1;

				// Compare actual dates
				if ($orderDir === 'asc') {
					return strtotime($A) - strtotime($B); // earliest first
				} else {
					return strtotime($B) - strtotime($A); // latest first
				}
			});
		}


		$json = array(
			"recordsTotal" => intval($totalcount),
			"recordsFiltered" => intval($totalcount),
			"data" => $totalrecord
		);

		echo json_encode($json);
	}


	public function ajaxauditorinvoicevalidation()
	{
		$post = $this->input->post();
		$result = $this->Auditor_Model->auditorinvoicevalidation($post);
		echo $result;
	}

	public function ajaxqualificationvalidation()
	{
		$post = $this->input->post();
		if (in_array($post['designation'], ['4', '5', '6']) && (!isset($post['roletype']) || (isset($post['roletype']) && $post['roletype'] != '3'))) {
			$result = $this->Plumber_Model->qualificationvalidation($post);

			if ($result)
				$result = "true";
			else
				$result = "false";
		} else {
			$result = "true";
		}
		echo $result;
	}

	public function ajaxplumberidentitynumber()
	{
		$post = $this->input->post();
		$result = $this->Plumber_Model->plumberidentitynumber($post);

		if ($result)
			$result = "false";
		else
			$result = "true";

		echo $result;
	}

	public function ajaxplumberidentitynumberprofile()
	{
		$post = $this->input->post();
		$result = $this->Plumber_Model->plumberidentitynumberprofile($post);

		if ($result)
			$result = "false";
		else
			$result = "true";

		echo $result;
	}

	public function readmesg()
	{
		$post = $this->input->post();

		$data = $this->Message_Model->getcustom_messages('row', ['messageid' => $post['msgid']]);

		if (isset($data['read_by']) && $data['read_by'] != '') {

			$idarray = explode(',', $data['read_by']);
			array_push($idarray, $post['userid']);

			$requestdata['read_by'] = implode(',', $idarray);
			$requestdata['id'] = $post['msgid'];
		} else {
			$requestdata['read_by'] = $post['userid'];
			$requestdata['id'] = $post['msgid'];
		}

		$push = $this->Message_Model->custom_message_action($requestdata);

		if ($push) {
			echo "1";
		} else {
			echo "0";
		}
	}
	/* 23/05/2023 */
	public function ajaxinvoiceupdate()
	{
		$post = $this->input->post();
		$return = 0;
		if ($post) {

			$requestData = $this->input->post();
			// print_r($requestData);exit();
			if ($requestData['type'] == 'renewal') {
				$inv_id = $requestData['editid'];
				$results = $this->Regenerate_Invoices_Model->getInvoiceList('row', ['id' => $inv_id]);

				/* 05/06/2024 */
				if ($results['inv_type'] == '4') {

					$requestData['description'] = 'Late Renewal Fee';
				}
				$data = $this->Plumber_Model->plumberRenewalUpdate($requestData);
				if ($data) {
					$return = 1;
				} else {
					$return = 0;
				}
			} elseif ($requestData['type'] == 'audit') {
				$requestData['status'] = '1';
				$id = $requestData['editid'];
				$data = $this->Auditor_Model->action2($requestData);
				if ($data)
					$message = 'Records ' . (($id == '') ? 'created' : 'updated') . ' successfully.';

				if (isset($data)) {
					$rowData = $this->Coc_Model->getListPDF('row', ['id' => $id, 'status' => ['0', '1']]);
					$cocreport = $this->cocreport($id, 'PDF Invoice Auditor', [
						'description' => $rowData['description'],
						'type' => '2',
						'logo' => ($rowData["file2"] != '' && file_exists("./assets/uploads/auditor/" . $rowData["file2"])) ? base_url() . "assets/uploads/auditor/" . $rowData["file2"] : base_url() . "assets/images/profile.jpg",
						'sublogo' => base_url() . "assets/images/paid.png",
						'terms' => "30 Days"
					]);
					//$this->index->generatepdf($id);
					$return = 1;
				} else {
					$return = 0;
				}
			}
		}
		echo $return;
	}
	/* NEW DESIGN - 07/02/2024 */
	public function ajaxregionperformancestatus()
	{
		$post = $this->input->post();
		if (isset($post) && $post['province'] != '') {
			// $result = $this->userperformancestatus(['overall' => '1', 'limit' => '3', 'province' => $post['province'], 'type' => 'all']);
			$result   =    $this->Plumber_Model->professionalstatus('all', ['overall' => '1', 'limit' => '3', 'province' => $post['province']]);

		}
		echo json_encode($result);
		exit;
	}
	public function plumbersprofile()
	{
		$post = $this->input->post();
		$str_formdata = $post['formdata'];
		$requestData = [];
		parse_str($str_formdata, $requestData);
		$requestData['user_id'] = $this->getUserID();
		$plumberdata = $this->Plumber_Model->action($requestData);
		echo json_encode($plumberdata);
		exit();
	}
	/* NEW DESIGN - END */

	public function ajaxinvoiceremove()
	{
		$userDetails = $this->getUserDetails();
		$updated_by = ($userDetails != '') ? $userDetails['name'] : '';

		$post = $this->input->post();
		$return = false;
		if (isset($post) && ($post != '')) {
			$requestData = $this->input->post();
			$result = $this->Renewal_Model->deleteid($requestData['inv_id'], 'Invoice delete by Admin');

			if ($result) {

				$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $requestData['user_id'], 'message' => ($updated_by . ' Removed Unpaid Invoice ' . $requestData['inv_id']), 'action' => '1', 'type' => '1']);
				$return = true;
			}
		}
		echo $return;
	}





	// Audit-To-Findar-Autologin system //
	//  user details or not  in findar  
	public function proxy_url()
	{
		//[24-11-2026 security] The user's details now come from the login session, not from the request,
		// so nobody can create a Findar login key for another user. Same values the sidebar used to post.
		// $post = $this->input->post();
		$post = $this->getUserDetails();

		// $userid = $post['userid'];
		$userid = $post['id'];

		$otak = $this->generate_OTAK($userid, $post['email']);

		$this->CC_Model->update_OTAK($userid, $post['email'], $otak);

		$email = filter_var($post['email'], FILTER_SANITIZE_EMAIL);
		// $company_name = htmlspecialchars($post['company_name'], ENT_QUOTES, 'UTF-8');
		$company_name = htmlspecialchars((string) $post['company'], ENT_QUOTES, 'UTF-8');
		$type = htmlspecialchars($post['type'], ENT_QUOTES, 'UTF-8');
		$status = htmlspecialchars($post['status'], ENT_QUOTES, 'UTF-8');

		// Prepare the data array
		$data = array(
			'email' => $email,
			'company_name' => $company_name,
			'type' => $type,
			'status' => $status
		);

		$findar_url = $this->config->item('findar_url');

		$targetUrl = $findar_url . 'auto_login';


		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => $targetUrl,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($data),
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/x-www-form-urlencoded'
			)
		));

		// Execute cURL request
		$responsedata = curl_exec($curl);

		// Check for errors
		if ($responsedata === false) {
			$error = curl_error($curl);
			curl_close($curl);
			throw new Exception("cURL Error: " . $error);
		}

		curl_close($curl);

		echo json_encode([
			'status'       => 1,
			'otak'         => $otak,
			'responsedata' => $responsedata
		]);

		// Output the response
		//echo $responsedata;

	}

	//  create  account in findar
	public function create_process()
	{

		$post = $this->input->post();

		$password = $this->generatePassword(8);

		$id = $post["audit_userid"];

		$result = $this->Company_Model->getList('row', ['id' => $id, 'type' => '4', 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'userscompany', 'physicaladdress', 'postaladdress', 'billingaddress']);
		$mobile_phone = preg_replace('/[()\s-]/', '', $result['mobile_phone']);


		if (!empty($result['specialisations'])) {
			$result['specialisations'] = explode(',', $result['specialisations']);
			// now it’s an array [1,4] → solar, heat
		}

		if (!empty($result['physicaladdress'])) {

			$address_parts = explode("@-@", $result['physicaladdress']);
		} else {
			$address_parts = "";
		}

		$otak = $this->generate_OTAK($id, $result['email']);

		$data = array(
			'email' => $result['email'],
			'status' => $post['status'],
			'company_name' => $result['company_name'],
			'type' => $result['type'],
			'mobile_phone' => isset($mobile_phone) ? $mobile_phone : '',
			'password' => $password, //$otak,//$post['password_raw'],
			'password_raw' => $password, //$otak,//$post['password_raw'],
			'contact_person' => $result['contact_person'],
			'last_name' => isset($post['surname']) ? $post['surname'] : '',
			'websiteurl' => $result['websiteurl'],
			'work_phone' => $result['work_phone'],
			'vat_no' => isset($post['vat_no']) ? $post['vat_no'] : '',
			'reg_no' => isset($post['reg_no']) ? $post['reg_no'] : '',
			'audit_userid' => $post['audit_userid'],
			'address' => $address_parts,
			'specialisations'       => $result['specialisations']


		);


		$findar_url = $this->config->item('findar_url');
		$targetUrl = $findar_url . 'user_accept';

		$curl = curl_init();

		curl_setopt($curl, CURLOPT_URL, $targetUrl);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt(
			$curl,
			CURLOPT_HTTPHEADER,
			array(
				'Content-Type: application/x-www-form-urlencoded'
			)
		);


		$responsedata = curl_exec($curl);

		// print_r($responsedata);die;

		if ($responsedata === false) {
			$error = curl_error($curl);
			throw new Exception("cURL Error: " . $error);
		}

		curl_close($curl);




		//echo $responsedata;

		echo json_encode([
			'status'       => 1,
			'otak'         => $otak,
			'responsedata' => $responsedata
		]);
	}

	//  auto_response for  team member's  migrating process

	public function auto_response()
	{
		$provinceList = $this->getProvinceList();
		$cityList = $this->getCityList();

		if (isset($_POST['company_email'])) {

			$post['company_email'] = $_POST['company_email'];
			$post['company_id'] = $_POST['company_id'];
			$results = $this->Company_Model->match_regno('all', ['type' => '4', 'address_type' => '1', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['1', '2']] + $post);
			$licensed_active 		= $this->Company_Model->match_regno('all', ['type' => '4', 'address_type' => '1', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['1', '2'], 'role_type' => ['4', '6'], 'plumber_status' => ['1', '7', '8']] + $post);

			$licensed_inactive 		= $this->Company_Model->match_regno('all', ['type' => '4', 'address_type' => '1', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['1', '2'], 'role_type' => ['4', '6'], 'plumber_status' => ['0', '2', '3', '4', '5', '6']] + $post);

			$nonlicensed_active 	= $this->Company_Model->match_regno('all', ['type' => '4', 'address_type' => '1', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['1', '2'], 'role_type' => ['1', '2', '3', '5'], 'plumber_status' => ['1', '7', '8']] + $post);
			$nonlicensed_inactive 	= $this->Company_Model->match_regno('all', ['type' => '4', 'address_type' => '1', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['1', '2'], 'role_type' => ['1', '2', '3', '5'], 'plumber_status' => ['0', '2', '3', '4', '5', '6']] + $post);
			$results 	= array_merge($licensed_active, $licensed_inactive, $nonlicensed_active, $nonlicensed_inactive);
			// print_r($results);die;
			foreach ($results as &$result) {
				if (isset($provinceList[$result['province']])) {
					$result['province'] = $provinceList[$result['province']];
				}
				if (isset($cityList[$result['city']])) {
					$result['city'] = $cityList[$result['city']];
				}


				if (isset($result['mobile_phone'])) { // Fixed this line
					$result['mobile_phone'] = preg_replace('/[()\s-]/', '', $result['mobile_phone']);
				}


				if (isset($result['work_phone'])) { // Fixed this line
					$result['work_phone'] = preg_replace('/[()\s-]/', '', $result['work_phone']);
				}
			}
			if (!empty($result['specialisations'])) {
				$result['specialisations'] = explode(',', $result['specialisations']);
				// now it’s an array [1,4] → solar, heat
			}

			$responseData = array(
				'active_count' 	=> count($licensed_active),
				'companyid' 	=> $post,
				'result' 		=> $results
			);

			header('Content-Type: application/json');

			echo json_encode($responseData);
		} else {
			$responseData = array(
				'error' => 'No userid parameter received'
			);
			header('Content-Type: application/json');
			echo json_encode($responseData);
		}

		exit();
	}










	//  KL for  team member's  migrating process

	public function auto_w()
	{
		$provinceList = $this->getProvinceList();
		$cityList = $this->getCityList();

		$post['company_email'] = 'dev-test.1910@outlook.com';
		$post['company_id'] = '167260';

		$results = $this->Company_Model->match_regno('all', ['type' => '4', 'address_type' => '1', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['1', '2']] + $post);
		echo "<pre>";
		print_r($results);
		die;
	}





	public function getting_plumber()
	{
		if (!isset($_POST['plumber_id'])) {
			echo json_encode(['error' => 'Missing plumber ID']);
			return;
		}

		$id = $_POST['plumber_id'];
		$provinceList = $this->getProvinceList();
		$cityList = $this->getCityList();

		$post = [
			'company_id' => $_POST['company_id'] ?? null,
			'plumber_auditdb_id' => $id
		];

		$filters = [
			'type' => '4',
			'address_type' => '1',
			'approvalstatus' => ['1'],
			'formstatus' => ['1'],
			'status' => ['1', '2']
		] + $post;

		$results = $this->Company_Model->match_regno('row', $filters);

		if ($results) {
			$results['province'] = $provinceList[$results['province']] ?? $results['province'];
			$results['city'] = $cityList[$results['city']] ?? $results['city'];

			foreach (['mobile_phone', 'work_phone'] as $phoneField) {
				if (!empty($results[$phoneField])) {
					$results[$phoneField] = preg_replace('/[()\s-]/', '', $results[$phoneField]);
				}
			}
		}

		$post = [
			'company_id' => $_POST['company_id'] ?? null,
			'plumber_auditdb_id' => $id
		];
		header('Content-Type: application/json');
		echo json_encode([
			'company' => $post,
			'result' => $results
		]);
	}





	public function reg_no_team_member()
	{

		// print_r($_POST);die;

		if (isset($_POST['plumber_auditdb_id'])) {

			// $post['registration_no'] = $_POST['registration_no'];
			$post['plumber_auditdb_id'] = $_POST['plumber_auditdb_id'];
			$post['company_email'] = $_POST['company_email'];
			$results = $this->Company_Model->match_regno('all', ['type' => '4', 'approvalstatus' => ['1'], 'formstatus' => ['1']] + $post);

			if (!empty($results)) {
				$status = "true";
			} else {
				$status = "false";
			}
			$responseData = array(
				'registration_no' => $post,
				'result' => $status
			);

			header('Content-Type: application/json');

			echo json_encode($responseData);
		} else {
			$responseData = array(
				'error' => 'No userid parameter received'
			);
			header('Content-Type: application/json');
			echo json_encode($responseData);
		}

		exit();
	}


	public function enable_team_member()
	{


		if (isset($_POST['registration_no'])) {

			$post['registration_no'] = $_POST['registration_no'];
			$post['auditdb_id'] = $_POST['plumber_auditdb_id'];
			$results = $this->Company_Model->match_regno('all', ['type' => '4', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['0']] + $post);
			$responseData = array(
				'registration_no' => $post,
				'result' => $results
			);

			header('Content-Type: application/json');

			echo json_encode($responseData);
		} else {
			$responseData = array(
				'error' => 'No userid parameter received'
			);
			header('Content-Type: application/json');
			echo json_encode($responseData);
		}

		exit();
	}




	public function updatefindar_id()
	{
		// Check if 'audit_userid' and 'findar_id' are set in the POST request
		if (isset($_POST['audit_userid']) && isset($_POST['findar_id'])) {

			$request['migratorfindardb_id'] = $_POST['findar_id'];
			$id = $_POST["audit_userid"];

			$result = $this->Company_Model->getList('row', [
				'id' => $id,
				'type' => '4',
				'status' => ['0', '1', '2']
			], [
				'users',
				'usersdetail',
				'userscompany',
				'physicaladdress',
				'postaladdress',
				'billingaddress'
			]);

			if ($result) {
				$data = $this->db->update('users', $request, ['id' => $result['id']]);

				$responseData = array(
					'status' => $data ? true : false
				);
			} else {
				$responseData = array(
					'error' => 'User not found or invalid status/type'
				);
			}
		} else {
			$responseData = array(
				'error' => 'Missing audit_userid or findar_id parameter'
			);
		}

		header('Content-Type: application/json');
		echo json_encode($responseData);

		exit();
	}





	public function company_profile()
	{



		// Validate the POST data
		if (!isset($_POST['company_id'])) {
			$responseData = array(
				'status' => 'error',
				'message' => 'No company_id parameter received'
			);
			header('Content-Type: application/json');
			echo json_encode($responseData);
			exit();
		}

		// Fetch the company details from the database
		$result = $this->Company_Model->getList('row', ['id' => $_POST['company_id'], 'type' => '4', 'status' => ['0', '1', '2']], [
			'users',
			'usersdetail',
			'userscompany',
			'physicaladdress',
			'postaladdress',
			'billingaddress'
		]);

		// Check if the company data was found
		if (!$result) {
			$responseData = array(
				'status' => 'error',
				'message' => 'No company found for the given company_id'
			);
			header('Content-Type: application/json');
			echo json_encode($responseData);
			exit();
		}

		// Prepare the data for the response
		$data = array(
			'email' => $result['email'],
			'status' => $result['status'],
			'company_name' => $result['company_name'],
			'type' => $result['type'],
			'mobile_phone' => isset($result['mobile_phone']) ? $result['mobile_phone'] : '',
			'password' => "", //$result['password_raw'],
			'contact_person' => $result['contact_person'],
			'last_name' => isset($result['surname']) ? $result['surname'] : '',
			'websiteurl' => $result['websiteurl'],
			'work_phone' => $result['work_phone'],
			'vat_no' => isset($result['vat_no']) ? $result['vat_no'] : '',
			'reg_no' => isset($result['reg_no']) ? $result['reg_no'] : '',
			'audit_userid' => $result['id'],
		);

		// Create the response
		$responseData = array(
			'status' => 'success',
			'result' => $data
		);

		// Send the response as JSON
		header('Content-Type: application/json');
		echo json_encode($responseData);
		exit();
	}

	public function getinstallation_type()
	{
		$result = $this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => '1']);
		echo json_encode($result);
		exit();
	}

	public function getinstallation_code()
	{
		$result = $this->Installationtype_Model->getList('all', ['ids' => range(1, 8)]);
		echo json_encode($result);
		exit();
	}

	public function get_licensedplumber()
	{
		$post 	= $this->input->post();
		// echo "<pre>";print_r($post);exit();
		// echo json_encode($post);exit();
		$result['plumberdata'] = $this->Plumber_Model->getfindar_licensedplumbers('all', ['company' => $post['companyid'], 'designation' => '4', 'status' => ['1', '7', '8']], ['licensedplumber']);
		// $query 	= $this->db->last_query();
		if ($post['companyid'] != '') {
			$result['coc_count'] 	= $this->db->from('stock_management')
				->where(['user_id' => $post['companyid'], 'coc_status' => '9', 'type' => '1'])
				->count_all_results();
		}
		echo json_encode($result);
		exit();
	}

	public function update_data()
	{
		$post 	= $this->input->post();

		$date 	= date('Y-m-d H:i:s');
		$plumber = $post['plumber'];
		$companydetails = $this->db->get_where('users_plumber', ['user_id' => $plumber])->row_array();
		if ($companydetails) {
			$companyid 		= $companydetails['company_details'];
		} else {
			$companyid 		= '';
		}
		$cocdata = [
			'coc_id' 			=> $post['coc_id'],
			'log_date'  		=> $post['log_date'],
			'completion_date' 	=> $post['completion_date'],
			'order_no' 			=> $post['order_no'],
			'name' 				=> $post['name'],
			'address' 			=> $post['complexname'],
			'street'  			=> $post['street'],
			'number' 			=> $post['number'],
			'province'  		=> $post['province'],
			'city' 				=> $post['city'],
			'suburb' 			=> $post['suburb'],
			'contact_no'		=> $post['contact_no'],
			'alternate_no' 		=> $post['alternate_no'],
			'email' 			=> $post['email'],
			'installationtype' 	=> $post['installationtype'],
			'specialisations' 	=> $post['specialisations'],
			'installation_detail' => $post['installation_detail'],
			'file1' 			=> $post['file1'],
			'file2' 			=> $post['file2'],
			'agreement' 		=> $post['agreement'],
			'company_details'   => $companyid,
			'ncnotice' 			=> $post['ncnotice'],
			'ncemail' 			=> $post['ncemail'],
			'ncreason' 			=> $post['ncreason'],
			'status' 			=> $post['status'],
			'device_type' 		=> $post['device_type'],
			'incomplete_coc_reason' => $post['incomplete_coc_reason'],
			'created_at' 		=> $post['created_at'],
			'created_by' 		=> 0,
		];
		$result = $this->db->insert('coc_log', $cocdata);
		$ncdata = isset($post['ncdata']) ? $post['ncdata'] : [];
		// https://www.staging.audit-it.co.za/assets/uploads/plumber/107847/log/test-a-back.jpg
		$userid = '';
		if (count($ncdata) > 0) {
			foreach ($ncdata as $value) {
				$userid = $value['user_id'];
				$noncomp 	= [
					'user_id' 			=> $value['user_id'],
					'coc_id' 			=> $value['coc_id'],
					'installationtype' 	=> $value['installationtype'],
					'subtype' 			=> $value['subtype'],
					'statement' 		=> $value['statement'],
					'details' 			=> $value['details'],
					'action' 			=> $value['action'],
					'reference' 		=> $value['reference'],
					'file' 				=> $value['file'],
					'status' 			=> $value['status'],
					'created_at' 		=> $value['created_at'],
					'created_by' 		=> $value['created_by'],
				];
				$result = $this->db->insert('noncompliance', $noncomp);
			}
		}

		$baseDir = FCPATH . 'assets/uploads/plumber/';
		$logDir = $baseDir . $plumber . '/log/';

		if (!is_dir($logDir)) {
			if (!mkdir($logDir, 0755, true) && !is_dir($logDir)) {
				die('Failed to create directory: ' . $logDir);
			}
		}
		// echo json_encode($value['user_id']);exit();

		$uploadedFiles = [];
		if (!empty($post['files'])) {
			foreach ($post['files'] as $file) {
				// echo json_encode($file);exit();

				$sourceFile = $file;
				$targetFile = $logDir . basename($file);

				if (copy($sourceFile, $targetFile)) {
					$results = "File copied successfully to: " . $targetFile;
				} else {
					$results = "Failed to copy file: " . $file;
				}
			}
		}

		if ($result) {
			$this->CC_Model->diaryactivity(['plumberid' => $this->getUserID(), 'cocid' => $post['coc_id'], 'action' => '7', 'type' => '2']);
			$pdf 		= FCPATH . 'assets/uploads/temp/' . $post['coc_id'] . '.pdf';
			$this->pdf_electroniccocreport($post['coc_id'], $plumber);
			$this->db->update('stock_management', ['coc_status' => '2'], ['id' => $post['coc_id']]);
			$this->pdf_noncompliancereport($post['coc_id'], $plumber, $pdf);
			// $this->CC_Model->sentMail($post['email'], $subject, $body, $pdf, $post['email']);
			// if(file_exists($pdf)) unlink($pdf);
		}
		echo json_encode($result);
		exit();
	}

	public function pdf_electroniccocreport($id, $userid)
	{
		// echo "string";exit();
		$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany']);

		$pagedata['userdata']	 		= $userdata;
		$pagedata['specialisations']	= explode(',', $pagedata['userdata']['specialisations']);
		$pagedata['result']		    	= $this->Coc_Model->getCOCList('row', ['id' => $id], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);
		$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
		$pagedata['designation2'] 		= $this->config->item('designation2');
		$specialisations 				= explode(',', $userdata['specialisations']);
		$pagedata['installationtype']	= $this->getInstallationTypeList();
		$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['ids' => ['1', '2', '3', '5', '6', '7']]);
		$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['ids' => ['4', '8']]);


		$noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
		if (count($noncompliance) > 0) {
			$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
			$html = $this->load->view('pdf/electroniccoc_ncreport', (isset($pagedata) ? $pagedata : ''), true);
		} else {
			$html = $this->load->view('pdf/electroniccocreport', (isset($pagedata) ? $pagedata : ''), true);
		}
		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'portrait');
		$this->pdf->render();
		$output = $this->pdf->output();
		$folderPath = FCPATH . 'assets/uploads/reports/';
		if (!is_dir($folderPath)) {
			// echo $folderPath;
			mkdir($folderPath, 0755, true); // Create the folder if it doesn't exist
		}
		$fileName = 'COC_' . $id . '.pdf';

		$filePath = $folderPath . $fileName;
		$base_url = base_url();
		file_put_contents($filePath, $output);
		return '1';
	}

	public function pdf2electroniccocreport($id, $userid)
	{
		$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany']);

		$pagedata['userdata']	 		= $userdata;
		$pagedata['specialisations']	= explode(',', $pagedata['userdata']['specialisations']);
		$pagedata['result']		    	= $this->Coc_Model->getCOCList('row', ['id' => $id], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);
		$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
		$pagedata['designation2'] 		= $this->config->item('designation2');
		$specialisations 				= explode(',', $userdata['specialisations']);
		$pagedata['installationtype']	= $this->getInstallationTypeList();
		$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['ids' => ['1', '2', '3', '5', '6', '7']]);
		$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['ids' => ['4', '8']]);


		$noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
		if (count($noncompliance) > 0) {
			$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
			$html = $this->load->view('pdf/electroniccoc_ncreport', (isset($pagedata) ? $pagedata : ''), true);
		} else {
			// print_r($pagedata['result']);exit();
			$html = $this->load->view('pdf/electroniccocreport', (isset($pagedata) ? $pagedata : ''), true);
		}

		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'portrait');
		$this->pdf->render();
		$output = $this->pdf->output();
		$this->pdf->stream('Electronic COC Report ' . $id);
	}

	public function pdf_noncompliancereport($id, $userid, $save = '')
	{
		$pagedata['result']			= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);
		$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
		$userdata				 	= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
		$pagedata['cwork_phone'] 	= $userdata['cwork_phone'];
		$html = $this->load->view('pdf/noncompliancereport', (isset($pagedata) ? $pagedata : ''), true);
		$this->pdf->loadHtml($html);
		$this->pdf->setPaper('A4', 'portrait');
		$this->pdf->render();
		$output = $this->pdf->output();
		if ($save == '') {
			$this->pdf->stream('Non Compliance Report ' . $id);
		} else {
			file_put_contents($save, $output);
			return $save;
		}
	}

	public function get_address()
	{
		$post 	= $this->input->post();
		$date 	= date('Y-m-d H:i:s');
		$type 	= $post['type'];
		$data 	= '';
		if ($type == 1) {
			$getProvince = $this->db->get_where('province', ['name' => $post['address']])->row_array();
			if ($getProvince) {
				$data 	= $getProvince['id'];
			} else {
				$data 	= '';
			}
		} elseif ($type == 2) {
			$getCity 	= $this->db->get_where('city', ['name' => $post['address'], 'province_id' => $post['province']])->row_array();
			if ($getCity) {
				$data 	= $getCity['id'];
			} else {
				$city 	= [
					'province_id' 	=> $post['province'],
					'name' 			=> $post['address'],
					'status' 		=> '1',
					'created_at' 	=> $date,
					'created_by' 	=> '0',
				];
				$result = $this->db->insert('city', $city);
				$insertid 	= $this->db->insert_id();
				$data 	= $insertid;
			}
		} elseif ($type == 3) {
			$getSuburb 	= $this->db->get_where('suburb', ['name' => $post['address'], 'province_id' => $post['province'], 'city_id' => $post['city']])->row_array();
			if ($getSuburb) {
				$data 	= $getSuburb['id'];
			} else {
				$suburb = [
					'province_id' 	=> $post['province'],
					'city_id' 		=> $post['city'],
					'name' 			=> $post['address'],
					'status' 		=> '1',
					'created_at' 	=> $date,
					'created_by' 	=> '0',
				];
				$result = $this->db->insert('suburb', $suburb);
				$insertid 	= $this->db->insert_id();
				$data 	= $insertid;
			}
		}
		echo json_encode($data);
		exit();
	}

	public function reserve_coc()
	{
		$post 	= $this->input->post();
		$previous = '';
		if ($post['coc_id'] != '' && $post['coc_id'] != 0) {
			$previous = 1;
			$result = $this->Coc_Model->getCOCList('row', ['id' => $post['coc_id'], 'user_id' => $post['plumber_id'], 'coc_status' => ['4'], 'type' => '1']);
		} else {
			$previous = 0;
			$result = $this->Coc_Model->getCOCList('row', ['user_id' => $post['company_id'], 'coc_status' => ['9'], 'type' => '1']);
		}
		if ($result == null) {
			$previous = 0;
			$result = $this->Coc_Model->getCOCList('row', ['user_id' => $post['company_id'], 'coc_status' => ['9'], 'type' => '1']);
		}
		// echo json_encode($previous);exit();

		$returndata = [];
		$coc_data   = '';
		if ($result) {

			$cocdata = [
				'recall' 	=> '3',
				'user_type' => '3',
				'userid' 	=> $post['plumber_id'],
				'document' 	=> '',
				'cocstatus' => '9',
				'submit' 	=> 'details',
				'coc_id' 	=> $result['id'],
				'findarallot' => '',
			];

			if ($previous == 1) {
				$returndata = [
					'cocid' => $result['id'],
					'resid' => '1',
				];
			} else {
				$countdetails 	= $this->db->get_where('coc_count', ['user_id' => $post['plumber_id']])->row_array();
				$balance_coc  			= $countdetails['count'];
				$datetime				= date('Y-m-d H:i:s');
				$idarray				= [];
				$request['createddate'] = $datetime;
				$plumber_id 			= $post['plumber_id'];
				$companyid  			= $post['company_id'];
				$request['companyid'] 	= $post['company_id'];
				$request['plumberid']	= $post['plumber_id'];
				$request['company_details'] = $post['company_id'];
				$companycoc = $this->Company_allocatecoc_Model->getstockList('row', ['roletype' => '6', 'user_id' => $companyid, 'querytype' => 'companystocks']);

				$coc_data 	= $this->db->last_query();
				$data 			=  $this->coc_allocation($post['company_id'], $post['plumber_id']);

				if ($balance_coc > 0) {
					$returndata = [
						'cocid' => $data,
						'resid' => '1',
					];
				} else {
					$returndata = [
						'cocid' => '',
						'resid' => '3',
					];
				}
			}
		} else {

			$returndata 	= [
				'cocid' => '',
				'resid' => '2',
			];
		}

		echo json_encode($returndata);
		exit();
	}

	//[24-11-2026 security] Test function: reserved a CoC for fixed IDs through a plain URL. Not used anywhere.
	/*public function callfunction()
	{
		$result 	= $this->reservecoc_dup('35', '163504');
		echo "<pre>";
		print($result);
		exit();
	}*/

	public function coc_allocation($companyid = '', $plumberid = '')
	{
		$datetime				= 	date('Y-m-d H:i:s');
		$idarray				= 	[];
		$request['createddate'] = $datetime;
		$plumber_id 			= $plumberid;
		// $companydetails = $this->db->get_where('users_plumber', ['user_id' => $plumber_id])->row_array();
		$countdetails 	= $this->db->get_where('coc_count', ['user_id' => $plumber_id])->row_array();
		$balance_coc  	= $countdetails['count'];
		// print_r($balance_coc);exit();
		// if ($companydetails) {
		// 	$companyid 		= $companydetails['company_details'];
		// }else {
		// 	$companyid 		= '';
		// }
		$request['companyid'] 	= $companyid;
		if (isset($data['plumberid'])) 			$request['plumberid'] 			= $data['plumberid'];
		if (isset($data['company_details'])) 	$request['company_details'] 	= $data['company_details'];
		$companycoc = $this->Company_allocatecoc_Model->getstockList('row', ['roletype' => '6', 'user_id' => $companyid, 'querytype' => 'companystocks']);
		// print_r($companycoc);exit();
		$range = 1;
		$request['coc_id'] =	$companycoc['id'];
		$users = $this->db->insert('plumberallocate_company', $request);
		$plumberallocate = $this->db->insert_id();
		$idarray['plumberallocateid'] = $plumberallocate;

		$request2['coc_status'] 		= '4';
		$request2['user_id'] 			= $plumber_id;
		$request2['allocation_date'] 	= $datetime;
		$request2['allocatedby'] 		= $companyid;
		$updateid 						= $companycoc['id'];
		$users1 = $this->db->update('stock_management', $request2, ['id' => $updateid]);
		$idarray['stockid'] = $updateid;

		$coccount 			= $balance_coc - 1;
		$cocupdateid 		= $plumber_id;
		$request10['count'] = $coccount;
		$users10 			= $this->db->update('coc_count', $request10, ['user_id' => $cocupdateid]);
		$idarray['cocupdateid'] = $cocupdateid;

		$request_log['user_id'] 		= $cocupdateid;
		$request_log['action']  		= 'count updated in company allocate coc update action';
		$request_log['previous_count'] 	= $balance_coc;
		$request_log['updated_count'] 	= $coccount;
		$request_log['up_down'] 		= '2';
		$this->db->insert('coc_count_log', $request_log);

		$result_resel 	= $this->db->get_where('coc_count', ['user_id' => $companyid])->row_array();
		$balance_coc2 			= $result_resel['count'];
		$coccount2 				= $balance_coc2 + 1;
		$request11['count'] 	= $coccount2;
		$users11 				= $this->db->update('coc_count', $request11, ['user_id' => $companyid]);
		$idarray['companyid'] 	= $companyid;

		$request_log['user_id'] 		= $companyid;
		$request_log['action']  		= 'count updated in company coc update action';
		$request_log['previous_count'] 	= $balance_coc2;
		$request_log['updated_count'] 	= $coccount2;
		$request_log['up_down'] 		= '1';
		$this->db->insert('coc_count_log', $request_log);

		return $updateid;
		// print_r($updateid);exit();
	}

	public function checkotp()
	{
		$post 	= $this->input->post();
		$job_id = $post['job_id'];
		$plumber = $post['plumber_id'];
		$result = $this->db->select('otp')->from('findar_job_otp')->where('job_id', $job_id)->where('user_id', $plumber)->where('status', 1)->limit(1)->get()->row_array();
		echo json_encode($result);
		exit();
	}

	public function sendotp()
	{
		$post 		= $this->input->post();
		$job_id 	= $post['job_id'];
		$plumber 	= $post['plumber_id'];
		$type 		= $post['type'];
		$coc_id 	= $post['coc_id'];
		$result 	= $this->Plumber_Model->get_licensedplumbers('row', ['id' => $plumber], ['plumber']);
		$otp 		= '';
		$clientdata  = $post['client_data'];
		$installationcodes 	= $this->Installationtype_Model->getList('all', ['ids' => range(1, 8)]);

		$bodyelement = '<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style=" font-family: Helvetica, sans-serif; font-size: 10.5pt;">
						        Good Day {plumbername},
						    </span>
						</p>
						<p class="MsoNormal" style="text-align: justify; line-height: normal; margin: 18.75pt 0cm 18.75pt 0cm;">
						    <span style="font-size: 10.5pt; font-family: \'Helvetica\', sans-serif;">
						        By entering or sharing the below OTP you will acknowledge and confirm to log the Certificate of Compliance (COC), and agree to the following:
						        <br><br>
						        &bull; An incorrect statement of fact, including any omission, is an offense under the PIRB Code of Conduct and will be subject to PIRB disciplinary procedures.
						        <br>
						        &bull; A completed Certificate of Compliance must be provided to the owner or consumer.
						        <br>
						        &bull; The relevant plumbing work certified as compliant through the issuance of this certificate may be audited by a PIRB Auditor to verify that the workmanship and health & safety standards meet the applicable regulations and requirements.
						        <br>
						        &bull; If this Certificate of Compliance is selected for audit, you must fully cooperate with the PIRB Auditor and facilitate the necessary access to conduct the audit.
						        <br>
						        <b>&bull; Warning:</b> Unauthorized access or misuse of the OTP is a serious offense. Submitting a COC without the licensed plumber&rsquo;s knowledge or consent may result in prosecution and disciplinary action.
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style=" font-family: Helvetica, sans-serif; font-size: 10.5pt;">
						        Installation Details
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style=" font-family: Helvetica, sans-serif; font-size: 10.5pt;">
								{clientname} - {clientaddress}
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style=" font-family: Helvetica, sans-serif; font-size: 10.5pt;">
								{installationdetails}
						    </span>
						</p>
						{installationcodes}
						<p class="MsoNormal" style="margin-bottom: .0001pt; text-align: justify; line-height: normal;">
						    <span style="font-size: 10.5pt; font-family: \'Helvetica\', sans-serif; mso-fareast-font-family: \'Times New Roman\'; border: none windowtext 1.0pt; mso-border-alt: none windowtext 0cm; padding: 0cm; mso-fareast-language: EN-ZA;">
						        Your One-Time Password (OTP) for Log COC process
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: .0001pt; text-align: justify; line-height: normal;margin: 18.75pt 0cm 18.75pt 0cm;">
						    <span style="font-size: 13.5pt; font-family: \'Helvetica\', sans-serif; mso-fareast-font-family: \'Times New Roman\'; border: none windowtext 1.0pt; mso-border-alt: none windowtext 0cm; padding: 0cm; mso-fareast-language: EN-ZA;">
						        <b>{OTP}</b>
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style=" font-family: Helvetica, sans-serif; font-size: 10.5pt;">
						        Best Regards
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style="font-size: 10.5pt; font-family: \'Helvetica\', sans-serif; mso-fareast-font-family: \'Times New Roman\'; border: none windowtext 1.0pt; mso-border-alt: none windowtext 0cm; padding: 0cm; mso-fareast-language: EN-ZA;">
						        The Findar Team
						    </span>
						</p>
						<p class="MsoNormal" style="margin-bottom: .0001pt; text-align: justify; line-height: normal;">
						    <span style="font-size: 10.5pt; font-family: \'Helvetica\', sans-serif; mso-fareast-font-family: \'Times New Roman\'; border: none windowtext 1.0pt; mso-border-alt: none windowtext 0cm; padding: 0cm; mso-fareast-language: EN-ZA;">
						        Please do not reply to this email, as it will not be responded to.
						    </span>
						</p>';
		$smscontent = 'Your OTP for Log COC process is: {OTP}.';
		$return 	= '';
		$findar_url = $this->config->item('findar_url');
		$file       = $findar_url . 'assets/uploads/draftcoc/Installation_Image.pdf';
		$file2      = $findar_url . 'assets/uploads/draftcoc/Non-Compliance.pdf';
		$target     = FCPATH . 'assets/uploads/draftcoc/' . basename($file);
		$target2 	= FCPATH . 'assets/uploads/draftcoc/' . basename($file2);
		if (file_exists($target)) {
			unlink($target);
		}
		if (copy($file, $target)) {
			$results = "File copied successfully to: " . $target;
		} else {
			$results = "Failed to copy file: " . $file;
		}

		if (file_exists($target2)) {
			unlink($target2);
		}
		if (copy($file2, $target2)) {
			$results = "File copied successfully to: " . $target2;
		} else {
			$results = "Failed to copy file: " . $file2;
		}
		$cc 	= 'azhaguthilip@itflexians.com';
		$clientname 	= $clientdata['name'];
		$clientaddress	= $clientdata['street'] . ' ' . $clientdata['suburb'] . ' ' . $clientdata['city'] . ' ' . $clientdata['province'];
		$installdetail 	= $clientdata['installationdetails'];
		$selectedcodes 	= $clientdata['installcodes'];
		$installcodes 	= '';
		foreach ($installationcodes as $code) {
			if (in_array($code['id'], $selectedcodes)) {
				$installcodes 	.= '<p class="MsoNormal" style="margin-bottom: 10px; text-align: justify; line-height: normal;">
						    <span style=" font-family: Helvetica, sans-serif; font-size: 10.5pt;">' . $code['name'] . '	
						    </span>
						</p>';
			}
		}
		if ($result) {
			if ($type == 0 || $type == 2) {
				// if ($type == 2) {
				// 	$data 	= [
				// 				'type' 		=> $type,
				// 				'job_id' 	=> $job_id,
				// 				'user_id' 	=> $plumber,
				// 				'email' 	=> $result['email'],
				// 				'otp' 		=> $otp,
				// 				'mobile' 	=> $result['mobile_phone'],
				// 				'status' 	=> '2',
				// 			];
				// 	$dataresult = $this->Plumber_Model->manage_job_otp($data);
				// }
				for ($i = 0; $i < 5; $i++) {
					$otp .= rand(0, 9);
				}

				$mail_array = ['{plumbername}', '{OTP}', '{clientname}', '{clientaddress}', '{installationdetails}', '{installationcodes}'];
				$mail_array2 = [$result['name'], $otp, $clientname, $clientaddress, $installdetail, $installcodes];
				$body 		= str_replace($mail_array, $mail_array2, $bodyelement);
				// $body 		= $otp;
				$subject 	= 'Verify OTP';
				$this->CC_Model->sentattachment_Mail($result['email'], $subject, $body, $target, $target2, $cc);
				// $this->CC_Model->sentattachment_Mail('azhaguthilip@itflexians.com',$subject,$body,$target,$target2,$cc);

				$sms_array 	= ['{OTP}'];
				$sms_array2 = [$otp];
				$smsbody 	= str_replace($sms_array, $sms_array2, $smscontent);

				$this->sms(['no' => $result['mobile_phone'], 'msg' => $smsbody]);
				$data 	= [
					'type' 		=> $type,
					'job_id' 	=> $job_id,
					'user_id' 	=> $plumber,
					'email' 	=> $result['email'],
					'otp' 		=> $otp,
					'mobile' 	=> $result['mobile_phone'],
				];
				$dataresult = $this->Plumber_Model->manage_job_otp($data);
			} elseif ($type == 3) {
				$otpdata 	= $this->db->select('otp')->from('findar_job_otp')->where('job_id', $job_id)->where('user_id', $plumber)->where('status', 1)->limit(1)->get()->row_array();
				// print_r($otp);exit();
				$otp 		= $otpdata['otp'];
				$mail_array = ['{plumbername}', '{OTP}', '{clientname}', '{clientaddress}', '{installationdetails}', '{installationcodes}'];
				$mail_array2 = [$result['name'], $otp, $clientname, $clientaddress, $installdetail, $installcodes];
				$body 		= str_replace($mail_array, $mail_array2, $bodyelement);
				// $body 		= $otp;
				$subject 	= 'Verify OTP';
				$this->CC_Model->sentattachment_Mail($result['email'], $subject, $body, $target, $target2, $cc);
				// $this->CC_Model->sentattachment_Mail('azhaguthilip@itflexians.com',$subject,$body,$target,$target2,$cc);

				$sms_array 	= ['{OTP}'];
				$sms_array2 = [$otp];
				$smsbody 	= str_replace($sms_array, $sms_array2, $smscontent);

				$this->sms(['no' => $result['mobile_phone'], 'msg' => $smsbody]);
			} elseif ($type == 1) {
				$data 	= [
					'type' 		=> $type,
					'job_id' 	=> $job_id,
					'user_id' 	=> $plumber,
					'email' 	=> $result['email'],
					'otp' 		=> $otp,
					'mobile' 	=> $result['mobile_phone'],
					'status' 	=> '2',
				];
				$dataresult = $this->Plumber_Model->manage_job_otp($data);
			} elseif ($type == 4) {
				$otpdata 	= $this->db->select('otp')->from('findar_job_otp')->where('job_id', $job_id)->where('user_id', $plumber)->where('status', 1)->limit(1)->get()->row_array();
				$otp 		= $otpdata['otp'];
				if ($otp == $post['otp']) {
					$return = 1;
				} else {
					$return = 2;
				}
			}
		}

		echo json_encode($return);
		exit();
	}

	public function createDirectory($path)
	{
		$location = explode('/', $path);
		for ($i = 0; $i < count($location); $i++) {
			if ($location[$i] != '.') {
				$dir = implode('/', array_slice($location, 0, $i + 1));
				if (!is_dir($dir)) {
					$mask = umask(0);
					mkdir($dir, 0755);
					umask($mask);
				}
			}
		}
	}

	public function getcocdetails()
	{
		$post 		= $this->input->post();
		if ($post) {
			// echo json_encode($post);exit();
			$userid 		 	= $post['user_id'];
			$userdata1         	= $this->Company_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'userscompany']);
			$userdatacoc_count 	= $this->Coc_Model->COCcount(['user_id' => $userid]);

			$pagedata['notification']    = $this->getNotification();
			$pagedata['province']        = $this->getProvinceList();
			$pagedata['userid']          = $userid;
			// $pagedata['userdata']        = $userdata;
			$pagedata['userdata1']       = $userdata1;
			$pagedata['username']        = $userdata1;
			$pagedata['coc_count']       = $userdatacoc_count;
			$pagedata['deliverycard']    = $this->config->item('purchasecocdelivery');
			$pagedata['coctype']         = $this->config->item('coctype');
			$pagedata['settings']        = $this->Systemsettings_Model->getList('row');
			$pagedata['logcoc']          = $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4', '5']]);
			$pagedata['cocpaperwork']    = $this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
			$pagedata['cocelectronic']   = $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
			$pagedata['postage']         = $this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
			$pagedata['couriour']        = $this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
			$pagedata['collectedbypirb'] = $this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
			$orderquantity               = $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $userid]);
			$pagedata['userorderstock']  = $this->Coc_Model->getCOCList('count', ['allocated_id' => $userid]);
			echo json_encode($pagedata);
			exit();
		}
	}

	public function updateRejectedapplication()
	{
		$post 		= $this->input->post();
		if ($post) {
			$plumber_id = $post['plumber'];
			$action 	= $post['action'];

			if ($action == 'reopen') {
				$data = $this->db->update('users_plumber', ['approval_status' => '0'], ['user_id' => $plumber_id]);
				redirect('admin/plumber/index/pendingaction/' . $plumber_id);
			} else if ($action == 'delete') {
				$data = $this->db->delete('users_plumber', ['user_id' => $plumber_id]);
				$data = $this->db->delete('users', ['id' => $plumber_id]);
				$data = $this->db->delete('users_detail', ['user_id' => $plumber_id]);
				redirect('admin/plumber/index/rejected/');
			}
		} else {
			redirect('admin/plumber/index/rejected/');
		}
	}

	/** new auditor findings on 02-10-2026 */
	public function ajaxfindingsgroup()
	{
		$installationTypeId = $this->input->post('installationtypeid');

		if (
			!is_numeric($installationTypeId) ||
			(int) $installationTypeId <= 0
		) {
			echo json_encode([
				'status' => '0',
				'result' => []
			]);
			return;
		}

		$rows = $this->Reportlisting_Model->getDynamicFindings(
			(int) $installationTypeId
		);

		$groups = [];

		foreach ($rows as $row) {
			$subtypeId = $row['subtype_id'];
			$statementId = $row['statement_id'];

			$key = $subtypeId . '_' . $statementId;

			if (!isset($groups[$key])) {
				$groups[$key] = [
					'installationtype_id' => $installationTypeId,
					'subtype_id' => $subtypeId,
					'subtype_name' => $row['subtype_name'],
					'statement_id' => $statementId,
					'statement_name' => $row['statement_name'],
					'statement_reference' => $row['regulation'] ?? '',
					'statement_comments' => $row['comments'] ?? '',
					'findings' => []
				];
			}

			$groups[$key]['findings'][] = $row;
		}

		echo json_encode([
			'status' => empty($groups) ? '0' : '1',
			'result' => array_values($groups)
		]);
	}

	public function ajaxaddfindings()
	{
		$post = $this->input->post();

		$selected_findings = [];

		if (!empty($post['selected_findings'])) {

			$selected_findings = json_decode(
				$post['selected_findings'],
				true
			);

			if (!is_array($selected_findings)) {
				echo json_encode([
					'status' => '0',
					'message' => 'Invalid finding data.'
				]);
				return;
			}
		}

		/* No findings selected
		* 4 = No Audit Findings
		*/
		if (empty($selected_findings)) {

			$selected_findings[] = [
				'reviewtype' => 4
			];
		}

		$noaudit			= $this->getAuditorPoints($this->config->item('noaudit'));
		$refixcompletept	= $this->getAuditorPoints($this->config->item('refixcompletept'));
		$cautionarypt		= $this->getAuditorPoints($this->config->item('cautionarypt'));
		$complimentpt		= $this->getAuditorPoints($this->config->item('complimentpt'));


		/* Determine default review type */
		foreach ($selected_findings as $finding) {

			$data = $post;

			if (isset($finding['reviewtype']) && $finding['reviewtype'] == 4) {

				$data['reviewtype'] = 4;
				$data['point'] = round(floatval($noaudit), 2);
				$data['reportlisting_point'] = 0;
			} else {

				if (!isset($finding['newbuild_outcome']) || !isset($finding['oldbuild_outcome'])) {
					echo json_encode([
						'status' => '0',
						'message' => 'Default outcome is missing.'
					]);
					return;
				}

				if ($post['audit_installation_type'] == 1) {
					$defaultOutcome = $finding['oldbuild_outcome'];
				} elseif ($post['audit_installation_type'] == 2) {
					$defaultOutcome = $finding['newbuild_outcome'];
				} else {
					$defaultOutcome = 'CA';
				}

				if ($defaultOutcome == 'CA') {
					$data['reviewtype'] = 1;
				} elseif ($defaultOutcome == 'Disclosure') {
					$data['reviewtype'] = 5;
				} else {
					$data['reviewtype'] = 1;
					// echo json_encode([
					// 	'status' => '0',
					// 	'message' => 'Invalid default outcome.'
					// ]);
					// return;
				}

				$psc_risk_score = floatval($post['psc_risk_score'] ?? 0);

				$pscScore = 0;

				if ($data['reviewtype'] == 1) {
					$pscScore = round($psc_risk_score * floatval($refixcompletept), 2);
				} elseif ($data['reviewtype'] == 2) {
					$pscScore = round($psc_risk_score * floatval($cautionarypt), 2);
				} elseif ($data['reviewtype'] == 3) {
					$pscScore = round($psc_risk_score * floatval($complimentpt), 2);
				}

				$data['point'] = $pscScore;
				$data['reportlisting_point'] = $psc_risk_score;
			}

			$data['installationtype'] = $finding['installationtype'] ?? '';
			$data['subtype'] = $finding['subtype'] ?? '';
			$data['statement'] = $finding['statement'] ?? '';
			$data['finding_id'] = $finding['finding_id'] ?? '';
			$data['reference'] = $finding['reference'] ?? '';
			$data['link'] = $finding['link'] ?? '';
			$data['images'] = $finding['images'] ?? [];

			$result = $this->Auditor_Model->actionFindings($data);

			if (!$result) {
				echo json_encode([
					'status' => '0',
					'message' => 'Unable to add findings.'
				]);
				return;
			}
		}

		echo json_encode(['status' => '1', 'message' => 'Findings added successfully.', 'result' => $result]);
	}

	public function ajaxreviewfindings()
	{
		$post = $this->input->post();

		$cocid = isset($post['cocid']) ? $post['cocid'] : '';
		$plumberId = isset($post['plumber_id']) ? $post['plumber_id'] : '';

		$request = [
			'coc_id' => $cocid,
		];

		if (isset($post['reviewtype']) && $post['reviewtype'] !== '') {
			$request['reviewtype'] = $post['reviewtype'];
		}

		$reviewlist = $this->Auditor_Model->getfindingList('all', $request);

		/*
		* Previous Occurrences
		*/
		if (!empty($reviewlist)) {

			/*
			* Get all finding IDs from the current audit.
			*/
			$findingIds = [];


			foreach ($reviewlist as $review) {

				if (!empty($review['finding_id'])) {
					$findingIds[] = $review['finding_id'];
				}
			}

			$findingIds = array_unique($findingIds);


			$previousOccurrences = [];

			if ($plumberId && !empty($findingIds)) {

				$previousRows = $this->db
					->select('findings, reviewtype, COUNT(*) AS occurrence_count')
					->from('auditor_review')
					->where('plumber_id', $plumberId)
					->where('coc_id !=', $cocid)
					->where_in('findings', $findingIds)
					->where_in('reviewtype', [1, 2, 3, 5])
					->group_by(['findings', 'reviewtype'])
					->get()
					->result_array();


				foreach ($previousRows as $row) {

					$findingId = $row['findings'];
					$reviewType = (int) $row['reviewtype'];
					$count = (int) $row['occurrence_count'];

					if (!isset($previousOccurrences[$findingId])) {

						$previousOccurrences[$findingId] = [
							'previous_compliments' => 0,
							'previous_cautionary'  => 0,
							'previous_disclosures' => 0,
							'previous_corrective'  => 0,
						];
					}



					switch ($reviewType) {

						case 3:
							$previousOccurrences[$findingId]['previous_compliments'] = $count;
							break;

						case 2:
							$previousOccurrences[$findingId]['previous_cautionary'] = $count;
							break;

						case 5:
							$previousOccurrences[$findingId]['previous_disclosures'] = $count;
							break;

						case 1:
							$previousOccurrences[$findingId]['previous_corrective'] = $count;
							break;
					}
				}
			}

			foreach ($reviewlist as &$review) {

				/*
				* Default all Previous Occurrences to 0.
				*/
				$review['previous_compliments'] = 0;
				$review['previous_cautionary'] = 0;
				$review['previous_disclosures'] = 0;
				$review['previous_corrective'] = 0;


				if (
					!empty($review['finding_id']) &&
					isset($previousOccurrences[$review['finding_id']])
				) {

					$review['previous_compliments'] =
						$previousOccurrences[$review['finding_id']]['previous_compliments'];

					$review['previous_cautionary'] =
						$previousOccurrences[$review['finding_id']]['previous_cautionary'];

					$review['previous_disclosures'] =
						$previousOccurrences[$review['finding_id']]['previous_disclosures'];

					$review['previous_corrective'] =
						$previousOccurrences[$review['finding_id']]['previous_corrective'];
				}

				/*
				* Existing Review Images Logic
				*/
				$review['review_images'] = [];

				if (!empty($review['file'])) {

					$fileIds = array_filter(
						array_map('trim', explode(',', $review['file']))
					);

					if (!empty($fileIds)) {

						$images = $this->db
							->where_in('id', $fileIds)
							->get('image_library')
							->result_array();

						foreach ($images as $image) {

							if (!empty($image['file_path'])) {
								$review['review_images'][] = [
									'id'  => $image['id'],
									'url' => $image['file_path']
								];
							}
						}
					}
				}

				$review['plumber_evidence_images'] = [];

				if (!empty($review['evidence_file'])) {

					$evidenceIds = array_filter(
						array_map('trim', explode(',', $review['evidence_file']))
					);

					if (!empty($evidenceIds)) {

						$evidenceImages = $this->db
							->where_in('id', $evidenceIds)
							->get('image_library')
							->result_array();

						foreach ($evidenceImages as $image) {

							if (!empty($image['file_path'])) {
								$review['plumber_evidence_images'][] = [
									'id'  => $image['id'],
									'url' => $image['file_path']
								];
							}
						}
					}
				}
			}

			unset($review);
		}

		echo json_encode([
			'status' => '1',
			'result' => $reviewlist
		]);
	}

	public function ajaxremovefinding()
	{
		if (
			$this->input->post() &&
			$this->input->post('id')
		) {

			$id = $this->input->post('id');

			$review = $this->Auditor_Model->getReviewList(
				'row',
				['id' => $id]
			);

			if (!$review) {

				echo json_encode([
					'status' => '0',
					'message' => 'Finding not found.',
					'result' => []
				]);

				return;
			}

			$this->db->delete(
				'auditor_review',
				['id' => $id]
			);

			if ($this->db->affected_rows() > 0) {

				echo json_encode([
					'status' => '1',
					'message' => 'Finding removed successfully.',
					'result' => [
						'id' => $id
					]
				]);
			} else {

				echo json_encode([
					'status' => '0',
					'message' => 'Unable to remove the finding.',
					'result' => []
				]);
			}
		} else {

			echo json_encode([
				'status' => '0',
				'message' => 'Invalid request.',
				'result' => []
			]);
		}
	}

	// public function ajaxsaveauditinput()
	// {
	// 	$post = $this->input->post();

	// 	if (
	// 		empty($post['cocid']) ||
	// 		empty($post['auditorid']) ||
	// 		empty($post['field'])
	// 	) {
	// 		echo json_encode([
	// 			'status' => '0',
	// 			'message' => 'Invalid request.'
	// 		]);
	// 		return;
	// 	}

	// 	$allowedFields = [
	// 		'audit_installation_type',
	// 		'auditdate',
	// 		'access_granted',
	// 		'workmanship',
	// 		'plumberverification',
	// 		'cocverification',
	// 		'general_comments'
	// 	];

	// 	if (!in_array($post['field'], $allowedFields)) {
	// 		echo json_encode([
	// 			'status' => '0',
	// 			'message' => 'Invalid field.'
	// 		]);
	// 		return;
	// 	}

	// 	$statementId = !empty($post['statementid'])
	// 		? $post['statementid']
	// 		: '';

	// 	if ($statementId == '') {

	// 		$statement = $this->db
	// 			->where('coc_id', $post['cocid'])
	// 			->where('auditor_id', $post['auditorid'])
	// 			->order_by('id', 'DESC')
	// 			->limit(1)
	// 			->get('auditor_statement')
	// 			->row_array();

	// 		if (!empty($statement)) {
	// 			$statementId = $statement['id'];
	// 		}
	// 	}

	// 	$data = [
	// 		'id' => $statementId,
	// 		'cocid' => $post['cocid'],
	// 		'plumberid' => $post['plumberid'] ?? '',
	// 		'auditorid' => $post['auditorid'],
	// 		$post['field'] => isset($post['value']) ? $post['value'] : ''
	// 	];

	// 	$result = $this->Auditor_Model->actionStatement($data);

	// 	if ($result) {
	// 		echo json_encode([
	// 			'status' => '1',
	// 			'message' => 'Saved successfully.',
	// 			'statementid' => $statementId
	// 		]);
	// 		return;
	// 	}

	// 	echo json_encode([
	// 		'status' => '0',
	// 		'message' => 'Unable to save.'
	// 	]);
	// }
	public function ajaxsaveauditinput()
	{
		$post = $this->input->post();

		if (
			empty($post['cocid']) ||
			empty($post['auditorid']) ||
			empty($post['field']) ||
			!isset($post['value'])
		) {
			echo json_encode([
				'status'  => '0',
				'message' => 'Invalid request.'
			]);
			return;
		}

		// Only allow fields that can be updated through auto-save.
		$allowedFields = [
			'audit_installation_type',
			'auditdate',
			'access_granted',
			'workmanship',
			'plumberverification',
			'cocverification',
			'general_comments',
			'workmanshippoint',
			'plumberverificationpoint',
			'cocverificationpoint',
			'reviewpoint',
			'point'
		];

		if (!in_array($post['field'], $allowedFields, true)) {
			echo json_encode([
				'status'  => '0',
				'message' => 'Invalid field.'
			]);
			return;
		}

		$cocid     = $post['cocid'];
		$auditorid = $post['auditorid'];
		$statementId = !empty($post['statementid'])
			? $post['statementid']
			: '';

		// Find the existing statement if the frontend has no statement ID.
		if ($statementId === '') {
			$statement = $this->db
				->where('coc_id', $cocid)
				->where('auditor_id', $auditorid)
				->order_by('id', 'DESC')
				->limit(1)
				->get('auditor_statement')
				->row_array();

			if (!empty($statement)) {
				$statementId = $statement['id'];
			}
		}

		$data = [
			'id'        => $statementId,
			'cocid'     => $cocid,
			'plumberid' => $post['plumberid'] ?? '',
			'auditorid' => $auditorid,
			$post['field'] => $post['value']
		];

		// Include calculated point values when the AJAX request sends them.
		$pointFields = [
			'workmanshippoint',
			'plumberverificationpoint',
			'cocverificationpoint',
			'reviewpoint',
			'point'
		];

		foreach ($pointFields as $pointField) {
			if (isset($post[$pointField])) {
				$data[$pointField] = $post[$pointField];
			}
		}

		$result = $this->Auditor_Model->actionStatement($data);

		if (!$result) {
			echo json_encode([
				'status'  => '0',
				'message' => 'Unable to save.'
			]);
			return;
		}

		// Resolve the ID after the first insert as well as after an update.
		if ($statementId === '') {
			$statement = $this->db
				->select('id')
				->where('coc_id', $cocid)
				->where('auditor_id', $auditorid)
				->order_by('id', 'DESC')
				->limit(1)
				->get('auditor_statement')
				->row_array();

			if (!empty($statement)) {
				$statementId = $statement['id'];
			}
		}

		echo json_encode([
			'status'      => '1',
			'message'     => 'Saved successfully.',
			'statementid' => $statementId
		]);
	}

	public function ajaxgenerateoverview()
	{
		$post = $this->input->post();

		if (empty($post['cocid'])) {
			echo json_encode([
				'status' => '0',
				'message' => 'COC ID is required.'
			]);
			return;
		}

		$installationImages = [];

		if (isset($post['installation_image_library_ids']) && is_array($post['installation_image_library_ids'])) {
			$installationImages = array_filter(
				$post['installation_image_library_ids']
			);
		}

		unset($post['installation_image_library_ids']);

		$post['image'] = implode(',', $installationImages);

		$statement = $this->db->select('id')->where('coc_id', $post['cocid'])->order_by('id', 'DESC')->get('auditor_statement')->row_array();

		if (!empty($statement['id'])) {
			$post['id'] = $statement['id'];
		}

		$post['reportdate'] = date('Y-m-d H:i:s');

		$data = $this->Auditor_Model->actionStatement($post);

		if (!$data) {
			echo json_encode([
				'status' => '0',
				'message' => 'Unable to save audit details.'
			]);
			return;
		}

		/* Generate overview here */

		$overview = 'Test overview';

		if (empty($overview)) {
			echo json_encode([
				'status' => '0',
				'message' => 'Unable to generate overview.'
			]);
			return;
		}

		$overviewUpdated = $this->db->update(
			'auditor_statement',
			['overview' => $overview, 'overview_status' => '1', 'updated_at' => date('Y-m-d H:i:s')],
			['coc_id' => $post['cocid']]
		);

		if (!$overviewUpdated) {
			echo json_encode([
				'status' => '0',
				'message' => 'Unable to save overview.'
			]);
			return;
		}

		$statusUpdated = $this->db->update('stock_management', ['audit_status' => '8', 'notification' => '1'], ['id' => $post['cocid']]);

		if (!$statusUpdated) {
			echo json_encode([
				'status' => '0',
				'message' => 'Unable to update audit status.'
			]);
			return;
		}

		echo json_encode([
			'status' => '1',
			'message' => 'Overview generated successfully.',
			'overview' => $overview
		]);
	}

	public function ajaxfindingaction()
	{
		$post = $this->input->post();
		$created_by = $this->getuserID();
		$datetime = date('Y-m-d H:i:s');

		if (isset($post['action']) && $post['action'] == 'delete') {

			if (isset($post['roletype']) && $post['roletype'] == '1') {
				$review_data = $this->Auditor_Model->getReviewList('row', ['id' => $post['id']]);
				if (isset($post['image3']) && $post['image3'] != '') {
					$imagedata = '- <a href=' . base_url() . '/assets/uploads/auditor/statement/' . $post['image3'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
				} else {
					$imagedata = '';
				}

				$message = 'Review ' . $review_data['statementname'] . ' ' . $this->config->item('reviewtype')[$review_data['reviewtype']] . ' removed - ' . $post['reasontext'] . ' ' . $imagedata . '';

				$commentdata = [
					'auditor_id' => $review_data['auditor_id'],
					'coc_id' => $review_data['coc_id'],
					'plumber_id' => $review_data['plumber_id'],
					'admin_id' => $created_by,
					'message' => $message,
					'type' => '1',
					'action' => '1',
					'datetime' => $datetime,
				];
				$this->db->insert('diary', $commentdata);
			}

			$result = $this->Auditor_Model->deleteReview($post['id']);
		} else if (isset($post['action']) && $post['action'] == 'change-finding-type') {

			$id = $post['id'];
			$reviewType = $post['reviewtype'];

			$review = $this->Auditor_Model->getfindingList('row', ['id' => $id]);
			if (!$review) {
				echo json_encode(['status' => '0', 'message' => 'Finding not found.', 'result' => []]);
				return;
			}

			$findingdata = $this->Reportlisting_Model->getList('row', [
				'id' => $review['finding_id'],
				'installationtypeid' => $review['installationtype'],
				'subtypeid' => $review['subtype'],
				'statementid' => $review['statement']
			]);



			$noaudit			= $this->getAuditorPoints($this->config->item('noaudit'));
			$refixcompletept	= $this->getAuditorPoints($this->config->item('refixcompletept'));
			$cautionarypt		= $this->getAuditorPoints($this->config->item('cautionarypt'));
			$complimentpt		= $this->getAuditorPoints($this->config->item('complimentpt'));


			$psc_risk_score = floatval($findingdata['psc_risk_score'] ?? 0);

			$pscScore = 0;

			if ($reviewType == 1) {
				// $pscScore = round($psc_risk_score * floatval($refixcompletept), 2);//complete point
				$pscScore = $psc_risk_score;
			} elseif ($reviewType == 2) {
				$pscScore = round($psc_risk_score * floatval($cautionarypt), 2);
			} elseif ($reviewType == 3) {
				$pscScore = round($psc_risk_score * floatval($complimentpt), 2);
			}

			$post['point'] = $pscScore;
			// $post['reportlisting_point'] = $psc_risk_score;
			$post['status'] = ($reviewType == 1) ? '0' : '1';

			$result = $this->Auditor_Model->actionFindings($post);

			if ($result) {
				if ($reviewType != 1) {
					$this->db->update('auditor_review', ['refix_date' => null], ['id' => $post['id']]);
				}
			}
		} else if (isset($post['action']) && $post['action'] == 'update-comment') {

			if (empty($post['id'])) {
				echo json_encode(['status' => '0', 'message' => 'Invalid finding.']);
				return;
			}


			$result = $this->Auditor_Model->actionFindings($post);


			echo json_encode([
				'status' => '1',
				'message' => 'Comment updated successfully.'
			]);

			return;
		} else if (isset($post['action']) && $post['action'] == 'update-evidence-status') {
			if (empty($post['id']) || !isset($post['evidence_status']) || !in_array((string) $post['evidence_status'], ['2', '3'], true)) {
				echo json_encode([
					'status' => '0',
					'message' => 'Invalid evidence status.'
				]);
				return;
			}

			$evidenceStatus = (string) $post['evidence_status'];
			$reviewStatus = ($evidenceStatus === '2') ? '1' : '0';

			$result = $this->Auditor_Model->actionFindings(['id' => $post['id'], 'evidence_status' => $evidenceStatus,'evidence_accepted' => $evidenceStatus === '2' ? date('Y-m-d') : null, 'status' => $reviewStatus]);

			if ($result) {

				if ($evidenceStatus === '2') {
					$refixcompdate = date('Y-m-d');
					$evidenceAcceptedDate = date('Y-m-d');
					$this->db->update('auditor_statement', ['refixcompletedate' => $refixcompdate,'evidence_accepted' => $evidenceAcceptedDate], ['coc_id' => $post['cocid'], 'plumber_id' =>  $post['plumberid'], 'auditor_id' => $post['auditorid']]);
				}

				// if ($reviewStatus == '1') {
				// 	$update_status = "Completed";
				// } else {
				// 	$update_status = "Incomplete";
				// }

				// $AddedreviewData = $this->Auditor_Model->getReviewList('row', ['id' => $post['id']]);

				// if (isset($post['image2']) && $post['image2'] != '') {
				// 	$imagedata = '- <a href=' . base_url() . '/assets/uploads/auditor/statement/' . $post['image2'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
				// } else {
				// 	$imagedata = '';
				// }

				// $message = 'Review ' . $AddedreviewData['statementname'] . ' ' . $this->config->item('reviewtype')[$AddedreviewData['reviewtype']] . ' updated to ' . $update_status . ' - ' . $post['reviewreason'] . ' ' . $imagedata . '';


				// $commentdata = [
				// 	'auditor_id' => $post['auditorid'],
				// 	'coc_id' => $post['cocid'],
				// 	'plumber_id' => $post['plumberid'],
				// 	'admin_id' => $created_by,
				// 	'message' => $message,
				// 	'type' => '1',
				// 	'action' => '1',
				// 	'datetime' => $datetime,
				// ];
				// $this->db->insert('diary', $commentdata);
				echo json_encode([
					'status' => '1',
					'message' => 'Evidence status updated successfully.'
				]);
			} else {
				echo json_encode([
					'status' => '0',
					'message' => 'Unable to update evidence status.'
				]);
			}

			return;
		} else if (isset($post['action']) && $post['action'] == 'submit-corrective-evidence') {

			$findingId = (int) ($post['id'] ?? 0);
			$cocId     = (int) ($post['cocid'] ?? 0);
			$comments  = trim($post['plumber_comments'] ?? '');

			if ($findingId <= 0 || $cocId <= 0) {
				echo json_encode([
					'status'  => '0',
					'message' => 'Invalid finding details.'
				]);
				return;
			}

			// Load the existing finding.
			$review = $this->Auditor_Model->getReviewList(
				'row',
				['id' => $findingId]
			);

			if (
				empty($review) ||
				(int) $review['coc_id'] !== $cocId ||
				(string) $review['reviewtype'] !== '1'
			) {
				echo json_encode([
					'status'  => '0',
					'message' => 'Invalid Corrective Action.'
				]);
				return;
			}


			if ((string) $review['evidence_status'] === '1') {
				echo json_encode([
					'status'  => '0',
					'message' => 'Evidence has already been submitted and is awaiting review.'
				]);
				return;
			}


			$evidenceReferences = $post['evidence_file'] ?? [];

			if (empty($evidenceReferences)) {
				echo json_encode([
					'status'  => '0',
					'message' => 'Please upload at least one evidence file.'
				]);
				return;
			}

			$result = $this->Auditor_Model->actionFindings([
				'id'              => $findingId,
				'cocid'           => $cocId,
				'evidence_file'   => $evidenceReferences,
				'evidence_status' => '1',
				'plumber_comments' => $comments
			]);

			echo json_encode([
				'status'  => $result ? '1' : '0',
				'message' => $result
					? 'Corrective Action evidence submitted successfully.'
					: 'Unable to submit evidence.'
			]);
			return;
		} else if (isset($post['action']) && $post['action'] == 'add') {

			$selected_findings = [];

			if (!empty($post['selected_findings'])) {

				$selected_findings = json_decode($post['selected_findings'], true);

				if (!is_array($selected_findings)) {
					echo json_encode([
						'status' => '0',
						'message' => 'Invalid finding data.'
					]);
					return;
				}
			}

			/* No findings selected
				* 4 = No Audit Findings
				*/
			if (empty($selected_findings)) {

				$selected_findings[] = [
					'reviewtype' => 4
				];
			}

			$noaudit			= $this->getAuditorPoints($this->config->item('noaudit'));
			$refixcompletept	= $this->getAuditorPoints($this->config->item('refixcompletept'));
			$cautionarypt		= $this->getAuditorPoints($this->config->item('cautionarypt'));
			$complimentpt		= $this->getAuditorPoints($this->config->item('complimentpt'));


			/* Determine default review type */
			foreach ($selected_findings as $finding) {

				$data = $post;


				if (isset($finding['reviewtype']) && $finding['reviewtype'] == 4) {

					$data['reviewtype'] = 4;
					$data['point'] = round(floatval($noaudit), 2);
					$data['reportlisting_point'] = 0;
				} else {

					if (!isset($finding['newbuild_outcome']) || !isset($finding['oldbuild_outcome'])) {
						echo json_encode([
							'status' => '0',
							'message' => 'Default outcome is missing.'
						]);
						return;
					}

					if ($post['audit_installation_type'] == 1) {
						$defaultOutcome = $finding['oldbuild_outcome'];
					} elseif ($post['audit_installation_type'] == 2) {
						$defaultOutcome = $finding['newbuild_outcome'];
					} else {
						echo json_encode([
							'status' => '0',
							'message' => 'Invalid build type.'
						]);
						return;
					}

					if ($defaultOutcome === 'CA') {
						$data['reviewtype'] = 1;
					} elseif ($defaultOutcome === 'Disclosure') {
						$data['reviewtype'] = 5;
					} else {
						echo json_encode([
							'status' => '0',
							'message' => 'Invalid default outcome.'
						]);
						return;
					}



					$psc_risk_score = floatval($finding['psc_risk_score'] ?? 0);

					$pscScore = 0;

					if ($data['reviewtype'] == 1) {
						// $pscScore = round($psc_risk_score * floatval($refixcompletept), 2);//complete point
						$pscScore = $psc_risk_score;
					} elseif ($data['reviewtype'] == 2) {
						$pscScore = round($psc_risk_score * floatval($cautionarypt), 2);
					} elseif ($data['reviewtype'] == 3) {
						$pscScore = round($psc_risk_score * floatval($complimentpt), 2);
					}

					$data['point'] = $pscScore;
					// $data['reportlisting_point'] = $psc_risk_score;


				}

				$data['installationtype'] = $finding['installationtype'] ?? '';
				$data['subtype'] = $finding['subtype'] ?? '';
				$data['statement'] = $finding['statement'] ?? '';
				$data['finding_id'] = $finding['finding_id'] ?? '';
				$data['reference'] = $finding['reference'] ?? '';
				$data['link'] = $finding['link'] ?? '';
				$data['images'] = $finding['images'] ?? [];
				$data['comments'] = $finding['comments'] ?? [];
				$data['status'] = ($data['reviewtype'] == 1) ? '0' : '1';

				$result = $this->Auditor_Model->actionFindings($data);

				if (!$result) {
					echo json_encode([
						'status' => '0',
						'message' => 'Unable to add findings.'
					]);
					return;
				}
			}
		}


		if ($result) {
			$json = ['status' => '1', 'result' => $result];
		} else {
			$json = ['status' => '0'];
		}

		echo json_encode($json);
	}



	/* ---------- PSAN observations (plumber PSAN page): same pattern as the auditor findings above ----------
	 * ajaxpsanobservationgroup  = ajaxfindingsgroup  (choices of one installation type)
	 * ajaxpsanobservations      = ajaxreviewfindings (observations of the PSAN)
	 * ajaxpsanobservationaction = ajaxfindingaction  (add / delete / change-severity / update-comment / update-images)
	 * Rows are psan_observation with psan_id set (Psan_Model). Only the plumber's own PSAN, and only while it is Available. */

	public function ajaxpsanobservationgroup()
	{
		$post 	= $this->input->post();
		$id 	= isset($post['psanid']) && is_scalar($post['psanid']) ? (string) $post['psanid'] : '';
		$installationTypeId = isset($post['installationtypeid']) && is_scalar($post['installationtypeid']) ? (string) $post['installationtypeid'] : '';
		// $psan 	= $this->Psan_Model->ownedPsan(isset($post['psanid']) ? $post['psanid'] : '', $this->getUserID());
		$psan 	= ctype_digit($id) ? $this->Psan_Model->getPSANList('row', ['id' => $id, 'user_id' => $this->getUserID()]) : [];

		if (!$psan || !ctype_digit($installationTypeId)) {
			echo json_encode(['status' => '0', 'message' => 'Select an installation type.', 'result' => []]);
			return;
		}

		$rows = $this->Psan_Model->getObservationGroups($installationTypeId);
		$groups = [];

		/* psan_listing: risk_severity 1=Critical 2=High 3=Medium 4=Low, risk_type_classification 1=Safety 2=System */
		$severities = ['1' => 'critical', '2' => 'high', '3' => 'medium', '4' => 'low'];

		foreach ($rows as $row) {
			$subtypeId = $row['subtype'];

			/* 18-11-2026: observation = What was observed, details = Why it matters */
			$observation = trim((string) $row['observation']);
			$area 		= trim((string) $row['subtype_name']);

			$key = $subtypeId;

			if (!isset($groups[$key])) {
				$groups[$key] = [
					'installationtype_id' => $installationTypeId,
					'subtype_id' => $subtypeId,
					'subtype_name' => $row['subtype_name'],
					'observation' => []
				];
			}

			/* One choice of the Add Observations popup (id, listingId, area, statement, observation are what it draws) */
			$groups[$key]['observation'][] = [
				'id' 			=> 'L' . $row['id'],
				'listingId' 	=> (int) $row['id'],
				'area' 			=> $area !== '' ? $area : 'General',
				'statement' 	=> '',
				'observation' 	=> $observation,
				'why' 			=> trim((string) $row['details']),
				'action' 		=> trim((string) $row['action']),
				'reference' 	=> trim((string) $row['reference']),
				'risk' 			=> isset($severities[$row['risk_severity']]) ? $severities[$row['risk_severity']] : 'medium',
				'riskTypes' 	=> $row['risk_type_classification'] == '1' ? ['safety'] : ['system']
			];
		}

		echo json_encode([
			'status' 	=> empty($groups) ? '0' : '1',
			'message' 	=> empty($groups) ? 'No observations have been set up for this installation type yet.' : '',
			'result' 	=> array_values($groups)
		]);
	}

	/* The plumber's own PSAN. $editable: also Available (4/5) and the plumber not restricted (psidconfig). */
	private function psanForObservations($psanid, $editable = true)
	{
		$psanid = is_scalar($psanid) ? (string) $psanid : '';
		if (!ctype_digit($psanid) || (int) $psanid <= 0) return [];

		$userid = $this->getUserID();
		$psan 	= $this->Psan_Model->getPSANList('row', ['id' => $psanid, 'user_id' => $userid]);
		if (!$psan) return [];

		if ($editable) {
			if (!in_array($psan['psan_status'], ['4', '5'])) return [];
			$plumber = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
			if (!$plumber || in_array($plumber['plumberstatus'], (array) $this->config->item('psidconfig'))) return [];
		}

		return $psan;
	}

	/* Photo ids from the page: 1 to 3 active image library ids of this PSAN (reference type plumber_psan) */
	private function psanObservationPhotos($psanid, $images)
	{
		$ids = array_values(array_unique(array_filter(array_map('intval', array_filter((array) $images, 'is_scalar')))));

		if (!$ids) 				return ['ok' => false, 'message' => 'Add at least one supporting photo to each observation.'];
		if (count($ids) > 3) 	return ['ok' => false, 'message' => 'Choose up to 3 photos per observation.'];

		$library = $this->Image_library_model->getList('all', ['reference_type' => 'plumber_psan', 'reference_id' => (int) $psanid, 'status' => ['1']]);
		if (array_diff($ids, array_map('intval', array_column($library, 'id')))) {
			return ['ok' => false, 'message' => 'A selected photo is no longer in the Installation photo gallery. Choose the photos again.'];
		}

		return ['ok' => true, 'ids' => $ids];
	}

	/* psan_observation rows of the PSAN in the shape the PSAN page draws (images = image library ids) */
	private function psanObservationList($psanid)
	{
		/* risk_severity 1=Critical 2=High 3=Medium 4=Low, risk_type_classification 1=Safety 2=System (same codes as psan_listing) */
		$severities = ['1' => 'critical', '2' => 'high', '3' => 'medium', '4' => 'low'];
		$attention 	= ['critical' => 'Urgent attention required', 'high' => 'Prompt attention recommended', 'medium' => 'Attention recommended', 'low' => 'For your information'];
		$rows 		= $this->Psan_Model->getObservationList('all', ['psan_id' => $psanid, 'user_id' => $this->getUserID(), 'status' => ['1']]);
		$result 	= [];

		foreach ($rows as $row) {
			$risk 		= isset($severities[(string) $row['risk_severity']]) ? $severities[(string) $row['risk_severity']] : 'medium';
			/* The card heading is the observation itself (psan_observation.findings); the report statement only when there is none */
			$statement 	= trim((string) $row['findings']) !== '' ? trim($row['findings']) : trim((string) $row['statement_name']);

			$result[] = [
				'id' 				=> (int) $row['id'],
				'listingId' 		=> (int) $row['observation_id'],
				'codes' 			=> $row['installation_id'] ? [(string) $row['installation_id']] : [],
				'title' 			=> $statement,
				'description' 		=> $statement,
				'assessmentItem' 	=> $statement,
				'observation' 		=> (string) $row['findings'],
				'why' 				=> (string) $row['why'],
				'action' 			=> (string) $row['listing_action'],
				'reference' 		=> (string) $row['regulation'],
				'comments' 			=> (string) $row['comments'],
				'images' 			=> array_values(array_filter(array_map('intval', explode(',', (string) $row['file'])))),
				'risk' 				=> $risk,
				'riskTypes' 		=> (string) $row['risk_type_classification'] === '1' ? ['safety'] : ['system'],
				'attention' 		=> $attention[$risk]
			];
		}

		return $result;
	}

	/* = ajaxreviewfindings: the observations of the PSAN */
	public function ajaxpsanobservations()
	{
		$post 	= $this->input->post();
		$psan 	= $this->psanForObservations(isset($post['psanid']) ? $post['psanid'] : '', false);

		if (!$psan) {
			echo json_encode(['status' => '0', 'message' => 'PSAN not found.', 'result' => []]);
			return;
		}

		echo json_encode(['status' => '1', 'result' => $this->psanObservationList($psan['id'])]);
	}

	/* = ajaxfindingaction: add / delete / change-severity / update-comment / update-images */
	public function ajaxpsanobservationaction()
	{
		$post 	= $this->input->post();
		$userid = $this->getUserID();
		$action = isset($post['action']) ? $post['action'] : '';
		$id 	= isset($post['id']) && is_scalar($post['id']) ? (string) $post['id'] : '';
		$psan 	= $this->psanForObservations(isset($post['psanid']) ? $post['psanid'] : '');

		if (!$psan) {
			echo json_encode(['status' => '0', 'message' => 'This PSAN can no longer be changed.']);
			return;
		}

		/* Every action except add works on one existing observation of this PSAN */
		$observation = [];
		if ($action != 'add') {
			$observation = ctype_digit($id) ? $this->Psan_Model->getObservationList('row', ['id' => $id, 'psan_id' => $psan['id'], 'user_id' => $userid, 'status' => ['1']]) : [];
			if (!$observation) {
				echo json_encode(['status' => '0', 'message' => 'Observation not found. Reload the page.']);
				return;
			}
		}

		$result = ['ok' => true, 'message' => ''];

		if ($action == 'add') {

			/* selected_observations = [{listing_id, installationtype, comments, images: [library ids]}] */
			$selected = isset($post['selected_observations']) ? json_decode($post['selected_observations'], true) : null;
			if (!is_array($selected) || !$selected) {
				echo json_encode(['status' => '0', 'message' => 'Select at least one observation.']);
				return;
			}

			$rows = [];

			foreach (array_slice($selected, 0, 100) as $item) {
				$listingid 	= is_array($item) && isset($item['listing_id']) && ctype_digit((string) $item['listing_id']) ? (int) $item['listing_id'] : 0;
				$listing 	= $listingid ? $this->db->select('pl.*')
					->from('psan_listing pl')
					->where('pl.id', $listingid)->where('pl.status', '1')
					->get()->row_array() : [];

				if (!$listing) {
					$result = ['ok' => false, 'message' => 'A selected observation is no longer available. Close the dialog and try again.'];
					break;
				}

				$photos = $this->psanObservationPhotos($psan['id'], isset($item['images']) ? $item['images'] : []);
				if (!$photos['ok']) {
					$result = $photos;
					break;
				}

				/* Texts and default severity are copied from psan_listing: observation = What was observed, details = Why it matters */
				$text 		= trim((string) $listing['observation']);

				$rows[] = [
					'userid' 			=> $userid,
					'psanid' 			=> (int) $psan['id'],
					'installationtype' 	=> (int) $listing['installationtype'],
					'subtype' 			=> (int) $listing['subtype'],
					'observation_id' 	=> (int) $listing['id'],
					'reference' 		=> mb_substr(trim((string) $listing['reference']), 0, 255),
					'comments' 			=> isset($item['comments']) && is_scalar($item['comments']) ? mb_substr(trim((string) $item['comments']), 0, 500) : '',
					'images' 			=> $photos['ids'],
					'observation' 		=> $text,
					'why' 				=> trim((string) $listing['details']),
					'risktype' 			=> $listing['risk_type_classification'] == '1' ? 1 : 2,
					'severity' 			=> in_array((string) $listing['risk_severity'], ['1', '2', '3', '4'], true) ? (int) $listing['risk_severity'] : 3,
					'status' 			=> 1
				];
			}

			/* All selected observations are saved or none (actionObservation's own transaction nests inside this one) */
			if ($result['ok']) {
				$this->db->trans_begin();
				foreach ($rows as $row) {
					if (!$this->Psan_Model->actionObservation($row)) break;
				}

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$result = ['ok' => false, 'message' => 'The observations could not be saved. Try again.'];
				} else {
					$this->db->trans_commit();
				}
			}

		} else if ($action == 'delete') {

			if (!$this->Psan_Model->deleteObservation($observation['id'], $psan['id'], $userid)) $result = ['ok' => false, 'message' => 'The observation could not be removed. Try again.'];

		} else if ($action == 'change-severity') {

			/* The page sends critical / high / medium / low; stored as 1 / 2 / 3 / 4 */
			$codes 		= ['critical' => 1, 'high' => 2, 'medium' => 3, 'low' => 4];
			$severity 	= isset($post['severity']) && is_scalar($post['severity']) ? strtolower((string) $post['severity']) : '';
			if (!isset($codes[$severity])) {
				$result = ['ok' => false, 'message' => 'Choose a severity.'];
			} else {
				if (!$this->Psan_Model->actionObservation(['id' => $observation['id'], 'severity' => $codes[$severity]])) $result = ['ok' => false, 'message' => 'The severity could not be saved. Try again.'];
			}

		} else if ($action == 'update-comment') {

			$comments = isset($post['comments']) && is_scalar($post['comments']) ? mb_substr(trim((string) $post['comments']), 0, 500) : '';
			if (!$this->Psan_Model->actionObservation(['id' => $observation['id'], 'comments' => $comments])) $result = ['ok' => false, 'message' => 'The note could not be saved. Try again.'];

		} else if ($action == 'update-images') {

			$photos = $this->psanObservationPhotos($psan['id'], isset($post['images']) ? $post['images'] : []);
			if (!$photos['ok']) {
				$result = $photos;
			} else {
				if (!$this->Psan_Model->actionObservation(['id' => $observation['id'], 'images' => $photos['ids']])) $result = ['ok' => false, 'message' => 'The photos could not be saved. Try again.'];
			}

		} else {
			$result = ['ok' => false, 'message' => 'Invalid action.'];
		}

		if ($result['ok']) {
			echo json_encode(['status' => '1', 'result' => $this->psanObservationList($psan['id'])]);
		} else {
			echo json_encode(['status' => '0', 'message' => $result['message']]);
		}
	}

	public function saveChatImageToLibrary()
	{
		$referenceType = trim($this->input->post('reference_type'));
		$referenceId   = (int) $this->input->post('reference_id');
		$cocid         = (int) $this->input->post('cocid');
		$fileName      = basename(trim($this->input->post('file_name')));

		if (
			$referenceType == '' ||
			$referenceId <= 0 ||
			$cocid <= 0 ||
			$fileName == ''
		) {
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

		$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

		$allowedExtensions = [
			'jpg',
			'jpeg',
			'png',
			'webp',
			'gif',
			'tif',
			'tiff'
		];

		if (!in_array($extension, $allowedExtensions, true)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Invalid image format.'
			]);
			return;
		}

		// The existing chat uploader stores the uploaded image here.
		$sourcePath = FCPATH . 'assets/uploads/chat/' . $cocid . '/' . $fileName;

		if (!is_file($sourcePath)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Uploaded chat image was not found.'
			]);
			return;
		}

		$libraryDirectory = FCPATH . 'assets/uploads/image_library/';

		if (
			!is_dir($libraryDirectory) &&
			!mkdir($libraryDirectory, 0755, true)
		) {
			echo json_encode([
				'status'  => false,
				'message' => 'Unable to create image library directory.'
			]);
			return;
		}

		// Use a unique filename to prevent collisions.
		$libraryFileName = 'chat_' . $referenceId . '_'
			. bin2hex(random_bytes(8)) . '.' . $extension;

		$destinationPath = $libraryDirectory . $libraryFileName;

		if (!copy($sourcePath, $destinationPath)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Unable to copy image to the library.'
			]);
			return;
		}

		$mimeTypes = [
			'jpg'  => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'png'  => 'image/png',
			'webp' => 'image/webp',
			'gif'  => 'image/gif',
			'tif'  => 'image/tiff',
			'tiff' => 'image/tiff'
		];

		$data = [
			'reference_type' => $referenceType,
			'reference_id'   => $referenceId,
			'file_name'      => $libraryFileName,
			'original_name'  => $fileName,
			'file_path'      => 'assets/uploads/image_library/'	. $libraryFileName,
			'mime_type'      => $mimeTypes[$extension],
			'status'         => 1
		];

		$imageId = $this->Image_library_model->action($data);

		if (!$imageId) {
			// Remove the copied file if the database insert fails.
			if (is_file($destinationPath)) {
				unlink($destinationPath);
			}

			echo json_encode([
				'status'  => false,
				'message' => 'Unable to save image library record.'
			]);
			return;
		}

		echo json_encode([
			'status' => true,
			'id'     => $imageId,
			'file_name' => $libraryFileName
		]);
	}

	public function getImageLibrary()
	{
		$referenceType = trim($this->input->post('reference_type'));
		$referenceId   = (int) $this->input->post('reference_id');

		if ($referenceType == '' || $referenceId <= 0) {

			echo json_encode(['status'  => false, 'message' => 'Invalid image library reference.']);
			return;
		}

		if (!$this->validateImageLibraryReference($referenceType, $referenceId)) {

			echo json_encode(['status'  => false, 'message' => 'You do not have access to this image library.']);
			return;
		}

		$images = $this->Image_library_model->getList('all', ['reference_type' => $referenceType, 'reference_id'   => $referenceId, 'status'  => ['1']]);

		echo json_encode(['status' => true, 'images' => $images]);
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

		// if (!$this->validateImageLibraryReference($referenceType, $referenceId)) {
		// 	echo json_encode([
		// 		'status'  => false,
		// 		'message' => 'You do not have access to this image library.'
		// 	]);
		// 	return;
		// }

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

			$result = $this->Coc_Model->getCOCList('row', ['id' => $referenceId, 'coc_status' => ['2'], 'auditorid'  => $userid], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);

			return !empty($result);
		}

		return false;
	}

	/** learning hub complition status */						
	public function ajaxCompletePsanCourse()
	{
		$userid =$this->getUserID();

		if (empty($userid)) {
			echo json_encode(['status' => '0','message' => 'Unauthorized access.']);
			return;
		}

		$userdata = $this->Plumber_Model->getList('row',['id' => $userid],['users', 'usersdetail', 'usersplumber', 'company']);

		if (empty($userdata)) {
			echo json_encode(['status' => '0','message' => 'Plumber details not found.']);
			return;
		}

		if ((int)$userdata['allow_psan'] === 1) {
			echo json_encode(['status' => '1','message' => 'PSAN features are already unlocked.']);
			return;
		}

		$this->db->where('user_id', $userid);
		$result = $this->db->update('users_plumber', ['allow_psan' => '1','course_completed_at' => date('Y-m-d H:i:s')]);

		if ($result) {
			$json = [
				'status' => '1',
				'message' => 'PSAN features unlocked successfully.'
			];
		} else {
			$json = [
				'status' => '0',
				'message' => 'Unable to unlock PSAN features. Please try again.'
			];
		}

		echo json_encode($json);
	}


}
