<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Coc_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Installationtype_Model');
		$this->load->model('Noncompliance_Model');
		$this->load->model('Rates_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('CC_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Diary_Model');
		$this->load->model('Coc_Ordermodel');
		$this->load->model('Psan_Model');
		$this->load->model('Image_library_model');
	}

	/* Installation photo gallery of a PSAN: image_library rows, reference type plumber_psan, reference id = PSAN id.
	 * New photos are stored in assets/uploads/image_library/<reference type>/ */
	const GALLERY_TYPE = 'plumber_psan';

	private function galleryDirectory()
	{
		return 'assets/uploads/image_library/' . self::GALLERY_TYPE . '/';
	}

	public function index()
	{
		$userid 					= $this->getUserID();
		$userdata					= $this->getUserDetails();
		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$userdatacoc_count			= $this->Coc_Model->COCcount(['user_id' => $userid]);
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['userid']			= $userid;
		$pagedata['userdata']		= $userdata;
		$pagedata['userdata1']		= $userdata1;
		$pagedata['username']		= $userdata1;
		$pagedata['coc_count']		= $userdatacoc_count;
		$pagedata['deliverycard']	= $this->config->item('purchasecocdelivery');
		$pagedata['coctype']		= $this->config->item('coctype');
		$pagedata['settings']		= $this->Systemsettings_Model->getList('row');
		$pagedata['logcoc']			= $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4', '5']]);
		$pagedata['nonlog']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['5']]);
		$pagedata['cocpaperwork']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
		$pagedata['cocelectronic']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
		$pagedata['psan']			= $this->Rates_Model->getList('row', ['id' => $this->config->item('psan')]);
		$pagedata['psan_tab_counts'] = $this->Psan_Model->getStatementCounts($userid);
		$pagedata['postage']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
		$pagedata['couriour']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
		$pagedata['collectedbypirb'] = $this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $userid]);
		$pagedata['userorderstock']	= array_sum(array_column($orderquantity ?? [], 'quantity'));
		$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($userid);
		$pagedata['result'] 		= $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['usersdetail']);
		$pagedata['customview'] 	= $this->load->view('common/custom',  '', true);
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$pagedata['first_electronic'] = $this->Coc_Ordermodel->getFirstElectronicPurchaseDate($userid);

		/** new dahboard design 09-04-2026 */
		$pagedata['headertitle'] 			= 'PSAN Statements';
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

		// echo "string";exit();
		$data['content'] 			= $this->load->view('plumbers/plumber/psanstatement/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout($data);
	}

	public function DTPsanStatement()
	{
		$userid 		= $this->getUserID();
		$post 			= (array) $this->input->post();
		$params 		= ['user_id' => $userid, 'documentlist' => true] + array_intersect_key($post, array_flip(['psanstatus', 'documentstartdate', 'documentenddate', 'search', 'order', 'start', 'length']));
		$totalcount 	= $this->Psan_Model->getPSANList('count', $params, ['psanlog']);
		$results 		= $this->Psan_Model->getPSANList('all', $params, ['psanlog', 'psanlogcity', 'psanlogsuburb']);

		/* Restricted plumbers (psidconfig) can only view issued PSANs, same as COCs */
		$userdata1 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$restricted 	= in_array($userdata1['plumberstatus'], (array) $this->config->item('psidconfig'));

		$allow_psan        = isset($userdata1['allow_psan']) ? $userdata1['allow_psan'] : '0';

		$statusdisplay = [
			'2'  => ['Issued', 'state-logged'],
			'4'  => ['Available', 'state-available'],
			'5'  => ['Available', 'state-available'],
			'7'  => ['Cancelled', 'state-cancelled'],
			'10' => ['Expired', 'state-expired']
		];
		$buttonstyle = 'style="font-size:10px; color: #9ca3af; border-color: #6c757d;"';

		$totalrecord = [];
		foreach ($results as $result) {
			$timestamp 	= !empty($result['allocation_date']) ? strtotime($result['allocation_date']) : false;
			$assessment = (!empty($result['pl_assessment_date']) && $result['pl_assessment_date'] != '1970-01-01') ? strtotime($result['pl_assessment_date']) : false;
			$status 	= $statusdisplay[$result['psan_status']];
			$action 	= '';
			$location 	= $this->Psan_Model->location($result);

			// if ($result['psan_status'] == '2') {
			// 	$action = '<a class="btn btn-sm btn-no-hover" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/view/' . $result['id'] . '">View PSAN</a>';
			// } elseif (!$restricted && in_array($result['psan_status'], ['4', '5'])) {
			// 	$action = '<a class="btn btn-sm btn-no-hover" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/action/' . $result['id'] . '">Continue PSAN</a>';
			// }

			if ($result['psan_status'] == '2') {
				$action = '<a class="btn btn-sm btn-no-hover ' . (!$allow_psan ? 'disabled' : '') . '" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/view/' . $result['id'] . '" ' . (!$allow_psan ? 'aria-disabled="true" tabindex="-1" onclick="return false;"' : '') . '>View PSAN</a>';

			} elseif (!$restricted && in_array($result['psan_status'], ['4', '5'])) {
				$action = '<a class="btn btn-sm btn-no-hover ' . (!$allow_psan ? 'disabled' : '') . '" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/action/' . $result['id'] . '" ' . (!$allow_psan ? 'aria-disabled="true" tabindex="-1" onclick="return false;"' : '') . '>Continue PSAN</a>';
			}

			$totalrecord[] = [
				'psanno' 		=> 'PSAN-' . ($timestamp ? date('Y', $timestamp) . '-' : '') . str_pad($result['id'], 3, '0', STR_PAD_LEFT),
				'status_label' 	=> $status[0],
				'status_class' 	=> $status[1],
				'owner' 		=> !empty($result['pl_name']) ? html_escape($result['pl_name']) : '----',
				'location' 		=> $location != '' ? html_escape($location) : '----',
				'date_display' 	=> $assessment ? date('d/m/Y', $assessment) : '----',
				'linked_coc' 	=> ($result['psan_status'] == '2' && !empty($result['pl_coc_id'])) ? 'COC ' . (int) $result['pl_coc_id'] : '',
				'has_action' 	=> ($action != ''),
				'action' 		=> '<div class="table-action">' . ($action != '' ? $action : '<span class="statement-unavailable">Unavailable</span>') . '</div>'
			];
		}

		echo json_encode([
			"draw"            => isset($post['draw']) ? intval($post['draw']) : 0,
			"recordsTotal"    => intval($totalcount),
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord
		]);
	}

	public function action($id = '')
	{
		$userid 	= $this->getUserID();
		$result		= $this->Psan_Model->getPSANList('row', ['id' => $id, 'user_id' => $userid], ['psanlog', 'psanlogprovince', 'psanlogcity', 'psanlogsuburb']);
		if (!$result) {
			//set_flash_message('error', 'No Record Found.');
			redirect('plumber/psanstatement/index');
		}
		// print_r($result);exit();
				
		$userdata			= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
		$allow_psan         = isset($userdata['allow_psan']) ? $userdata['allow_psan'] : '0';

		if(!$allow_psan) {
			set_flash_message('error', 'Please complete the mandatory PSAN training course in the Learning Hub to access this feature.');			
			redirect('plumber/psanstatement/index');
		}
		/* Issued PSANs can always be viewed; Available ones only edited by plumbers allowed to (psidconfig), like COCs */
		if (!in_array($result['psan_status'], ['2', '4', '5']) || ($result['psan_status'] != '2' && $this->isRestricted())) {
			set_flash_message('error', 'This PSAN cannot be opened.');
			redirect('plumber/psanstatement/index');
		}

		/* Issued: a read-only page with the issued PSAN PDF and the COCs that followed it up, not the locked form */
		if ($result['psan_status'] == '2') {
			$pagedata['psan_id'] 				= $result['id']; // passed to the COC page (?psan=) so it opens with this PSAN selected
			$pagedata['notification'] 			= $this->getNotification();
			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();
			$pagedata['headertitle'] 			= $this->psanNumber($result) . ' — Issued';
			$pagedata['psan_number'] 			= $this->psanNumber($result);
			$pagedata['psan_owner'] 			= trim((string) ($result['pl_name'] ?? ''));
			$pagedata['psan_address'] 			= $this->Psan_Model->location($result, true);
			$pagedata['psan_report_url'] 		= base_url() . 'plumber/psanstatement/index/report/' . $result['id'];
			$pagedata['psan_cocs'] 				= $this->Psan_Model->linkedCocs($result['id']);
			/* Not linked yet: available COCs to continue in (restricted plumbers cannot log COCs) */
			$pagedata['psan_available_cocs'] 	= (!$pagedata['psan_cocs'] && !$this->isRestricted()) ? $this->Psan_Model->availableCocs($userid) : [];
			$pagedata['psan_can_link'] 			= !$this->isRestricted();

			$data['plugins']	= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
			$data['content'] 	= $this->load->view('plumbers/plumber/psanstatement/psanissued', $pagedata, true);
			$this->layout($data);
			return;
		}

		$mobile 						= preg_replace('/\D/', '', (string) ($userdata['mobile_phone'] ?? ''));
		$pagedata['psan_mobile_masked'] = strlen($mobile) >= 7 ? substr($mobile, 0, 3) . ' *** ' . substr($mobile, -4) : '';
		$pagedata['psan_email_masked'] 	= $this->maskEmail((string) ($userdata['email'] ?? ''));
		$pagedata['userdata'] 			= $userdata;
		$pagedata['psan_id'] 			= $id;
		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['psan_provinces'] 	= array_diff_key($pagedata['province'], ['' => '']);
		$pagedata['designation2'] 		= $this->config->item('designation2');
		$pagedata['installationtype'] 	= $this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => '2']);
		/* Solar / Heat Pump types: the Add Observations toggle is disabled without the matching specialisation */
		foreach ($pagedata['installationtype'] as $key => $type) {
			$pagedata['installationtype'][$key]['missing_specialisation'] = $this->Psan_Model->missingSpecialisation($type, $userdata['specialisations'] ?? '');
		}
		$psannumber 					= $this->psanNumber($result);
		$pagedata['headertitle'] 		= $psannumber;
		$pagedata['psan_number'] 		= $psannumber;
		$base 							= base_url() . 'plumber/psanstatement/index/';
		$pagedata['result']				= $result;
		$pagedata['psan_state']			= $this->logState($result);

		// print_r($pagedata);exit();

		$pagedata['psan_urls'] 				= [
			'save' 		=> $base . 'save/' . $result['id'],
			'upload' 	=> $base . 'upload/' . $result['id'],
			'removephoto' => $base . 'removephoto/' . $result['id'],
			'issue' 	=> $base . 'issue/' . $result['id'],
			'observations' => $base . 'observations',
			'otp' 		=> base_url() . 'ajax/index/ajaxotp',
			'city' 		=> base_url() . 'ajax/index/ajaxcity',
			'suburb' 	=> base_url() . 'ajax/index/ajaxsuburb'
		];

		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'select2'];
		$data['content'] 			= $this->load->view('plumbers/plumber/psanstatement/psanstatement', $pagedata, true);
		$this->layout($data);
	}

	/* What the page starts from: the psan_log row (getPSANList with psanlog + area names) and the gallery */
	private function logState($result)
	{
		$date = isset($result['pl_assessment_date']) ? (string) $result['pl_assessment_date'] : '';
		$state = [
			'reviewDate' 			=> ($date != '' && $date != '1970-01-01' && $date != '0000-00-00') ? $date : '',
			'declarationConfirmed' 	=> isset($result['pl_agreement']) && $result['pl_agreement'] == '1',
			'comments' 				=> (string) ($result['pl_comments'] ?? ''),
			'overview' 				=> (string) ($result['pl_overview'] ?? ''),
			'overviewAcknowledged' 	=> ($result['pl_overview_acknowledged'] ?? '0') == '1',
			'issued' 				=> $result['psan_status'] == '2',
			'issuedAt' 				=> ($result['psan_status'] == '2' && !empty($result['pl_log_date'])) ? date('c', strtotime($result['pl_log_date'])) : null,
			'data' 					=> [
				'owner' 	=> (string) ($result['pl_name'] ?? ''),
				'mobile' 	=> (string) ($result['pl_contact_no'] ?? ''),
				'alternate' => (string) ($result['pl_alternate_no'] ?? ''),
				'email' 	=> (string) ($result['pl_email'] ?? ''),
				'complex' 	=> (string) ($result['pl_address'] ?? ''),
				'house' 	=> (string) ($result['pl_number'] ?? ''),
				'street' 	=> (string) ($result['pl_street'] ?? ''),
				'province' 	=> (string) ($result['pl_province_name'] ?? ''),
				'city' 		=> (string) ($result['pl_city_name'] ?? ''),
				'suburb' 	=> (string) ($result['pl_suburb_name'] ?? '')
			],
			'images' 				=> $this->galleryPhotos($result['id'])
		];

		if (isset($result['pl_latitude'], $result['pl_longitude']) && is_numeric($result['pl_latitude']) && is_numeric($result['pl_longitude'])) {
			$state['pin'] = ['lat' => (float) $result['pl_latitude'], 'lng' => (float) $result['pl_longitude']];
		}

		/* Issued: rectification recorded under logged COCs that linked this PSAN (Cocpsan_Model); the PSAN itself stays unchanged */
		if ($state['issued']) {
			$this->load->model('Cocpsan_Model');
			$history 							= $this->Cocpsan_Model->psanHistory($result['id']);
			$state['rectifications'] 			= (object) $history['rectifications'];
			$state['rectificationOverviews'] 	= $history['overviews'];
		}

		return $state;
	}

	private function psanNumber($row)
	{
		return 'PSAN-' . (!empty($row['allocation_date']) ? date('Y', strtotime($row['allocation_date'])) . '-' : '') . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
	}
	
	/* ---------- helpers ---------- */

	private function respond($data, $code = 200)
	{
		http_response_code($code);
		header('Content-Type: application/json');
		echo json_encode($data);
		exit;
	}

	

	private function ownedPsan($id)
	{
		return (ctype_digit((string) $id) && $id != '') ? ($this->Psan_Model->getPSANList('row', ['id' => $id, 'user_id' => $this->getUserID()]) ?: []) : [];
	}

	/* Gallery rows of the PSAN in the shape the page keeps in psan.images (oldest first) */
	private function galleryPhotos($psanid)
	{
		$images = $this->Image_library_model->getList('all', ['reference_type' => self::GALLERY_TYPE, 'reference_id' => (int) $psanid, 'status' => ['1']]);

		return array_map(function ($image) use ($psanid) {
			return [
				'id' 		=> 'lib-' . $image['id'],
				'libraryId' => (int) $image['id'],
				'file' 		=> $image['file_name'],
				'name' 		=> $image['original_name'] != '' ? $image['original_name'] : 'Photo',
				'src' 		=> $this->gallerySrc($psanid, $image),
				'addedAt' 	=> date('c', strtotime($image['created_at']))
			];
		}, array_reverse($images));
	}

	/* New photos are public files (assets/uploads/image_library/plumber_psan/). Photos saved before that stay in the
	 * private assets/psan_photos/ folder and are still served by photo(). */
	private function gallerySrc($psanid, $image)
	{
		if (strpos($image['file_path'], $this->galleryDirectory()) === 0) return base_url() . $image['file_path'];
		return $this->photoUrl($psanid, $image['file_name']);
	}

	

	/* Restricted plumbers (psidconfig) can view issued PSANs but not create or change them */
	private function isRestricted($userdata1 = null)
	{
		if ($userdata1 === null) $userdata1 = $this->Plumber_Model->getList('row', ['id' => $this->getUserID()], ['users', 'usersdetail', 'usersplumber']);
		return in_array($userdata1['plumberstatus'], (array) $this->config->item('psidconfig'));
	}

	private function photoUrl($id, $file)
	{
		return base_url() . 'plumber/psanstatement/index/photo/' . (int) $id . '/' . $file;
	}

	/* Guard for the save / upload / issue calls: POST only, own PSAN, not issued, plumber allowed to edit */
	private function editablePsan($id)
	{
		if ($this->input->method() !== 'post') $this->respond(['status' => 0, 'message' => 'Invalid request.'], 405);

		$row = $this->ownedPsan($id);
		if (empty($row)) $this->respond(['status' => 0, 'message' => 'PSAN not found.'], 404);
		if (!in_array($row['psan_status'], ['4', '5']) || $this->isRestricted()) $this->respond(['status' => 0, 'message' => 'This PSAN can no longer be edited.'], 403);

		return $row;
	}

	/* ---------- pages ---------- */

	public function view($id = '')
	{
		$this->action($id);
	}

	

	/* ---------- form calls (all POST except photo) ---------- */

	public function save($id = '')
	{
		$row 	= $this->editablePsan($id);
		$raw 	= file_get_contents('php://input', false, null, 0, 2000001);
		if ($raw === false || strlen($raw) > 2000000) $this->respond(['status' => 0, 'message' => 'The PSAN is too large to save.'], 413);

		$state 	= json_decode($raw, true);
		if (!is_array($state)) $this->respond(['status' => 0, 'message' => 'Could not save the PSAN.'], 422);

		/* Page fields -> psan_log columns */
		$value 	= function ($list, $key, $length = 0) {
			$text = is_array($list) && isset($list[$key]) && is_scalar($list[$key]) ? trim(strip_tags((string) $list[$key])) : '';
			return $length ? mb_substr($text, 0, $length) : $text;
		};
		$data 	= isset($state['data']) && is_array($state['data']) ? $state['data'] : [];
		$date 	= $value($state, 'reviewDate');
		$pin 	= isset($state['pin']) && is_array($state['pin']) ? $state['pin'] : [];

		$saved = $this->Psan_Model->actionPsanLog([
			'psan_id' 			=> $row['id'],
			'assessment_date' 	=> preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : '',
			'name' 				=> $value($data, 'owner', 100),
			'contact_no' 		=> $value($data, 'mobile', 50),
			'alternate_no' 		=> $value($data, 'alternate', 50),
			'email' 			=> $value($data, 'email', 50),
			'address' 			=> $value($data, 'complex'),
			'number' 			=> $value($data, 'house', 100),
			'street' 			=> $value($data, 'street', 100),
			'province' 			=> ctype_digit($value($data, 'provinceid')) ? $value($data, 'provinceid') : 0,
			'city' 				=> ctype_digit($value($data, 'cityid')) ? $value($data, 'cityid') : 0,
			'suburb' 			=> ctype_digit($value($data, 'suburbid')) ? $value($data, 'suburbid') : 0,
			'latitude' 			=> isset($pin['lat']) ? $pin['lat'] : null,
			'longitude' 		=> isset($pin['lng']) ? $pin['lng'] : null,
			'agreement' 		=> !empty($state['declarationConfirmed']) ? '1' : '0',
			'comments' 			=> $value($state, 'comments', 5000),
			'overview' 			=> $value($state, 'overview', 60000),
			'overview_acknowledged' => !empty($state['overviewAcknowledged']),
			'submit' 			=> 'save'
		]);

		if ($saved) $this->respond(['status' => 1, 'saved_at' => date('c')]);
		$this->respond(['status' => 0, 'message' => 'Could not save the PSAN.'], 422);
	}

	public function upload($id = '')
	{
		$row 	= $this->editablePsan($id);
		$file 	= isset($_FILES['photo']) ? $_FILES['photo'] : null;

		if (!$file || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) $this->respond(['status' => 0, 'message' => 'No photo was received.'], 400);
		if ($file['size'] > 10 * 1024 * 1024) $this->respond(['status' => 0, 'message' => 'Photos must be under 10 MB.'], 413);

		/* The real file type decides the extension, never the name the browser sent */
		$types 	= ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
		$mime 	= (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
		if (!isset($types[$mime]) || @getimagesize($file['tmp_name']) === false) $this->respond(['status' => 0, 'message' => 'Use JPG, PNG or WebP photos.'], 415);

		$count = $this->Image_library_model->getList('count', ['reference_type' => self::GALLERY_TYPE, 'reference_id' => $row['id'], 'status' => ['1']]);
		if ($count >= 100) $this->respond(['status' => 0, 'message' => 'This gallery is full. Delete photos you no longer need.'], 422);

		/* assets/uploads/image_library/plumber_psan/ (folder per reference type) */
		$directory 	= $this->galleryDirectory();
		$name 		= 'psan_' . (int) $row['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $types[$mime];
		if (!is_dir(FCPATH . $directory) && !mkdir(FCPATH . $directory, 0755, true)) $this->respond(['status' => 0, 'message' => 'The photo could not be stored.'], 500);
		if (!move_uploaded_file($file['tmp_name'], FCPATH . $directory . $name)) $this->respond(['status' => 0, 'message' => 'The photo could not be stored.'], 500);

		$label 	= mb_substr(trim(strip_tags((string) $file['name'])), 0, 120);
		$id 	= $this->Image_library_model->action([
			'reference_type' 	=> self::GALLERY_TYPE,
			'reference_id' 		=> $row['id'],
			'file_name' 		=> $name,
			'original_name' 	=> $label !== '' ? $label : 'Photo',
			'file_path' 		=> $directory . $name,
			'mime_type' 		=> $mime,
			'file_size' 		=> $file['size'],
			'status' 			=> 1
		]);

		if (!$id) {
			@unlink(FCPATH . $directory . $name);
			$this->respond(['status' => 0, 'message' => 'The photo could not be stored.'], 500);
		}

		$this->respond(['status' => 1, 'id' => (int) $id, 'file' => $name, 'src' => base_url() . $directory . $name]);
	}

	/* Gallery delete (POST ids[] = library ids of this PSAN). A photo attached to an observation stays until it is removed there. */
	public function removephoto($id = '')
	{
		$row 	= $this->editablePsan($id);
		$ids 	= $this->input->post('ids');
		if (!is_array($ids) || !$ids) $this->respond(['status' => 0, 'message' => 'No photos were selected.'], 400);

		/* Library ids used by this PSAN's observations (psan_observation.file) */
		$used = [];
		foreach ($this->Psan_Model->getObservationList('all', ['psan_id' => $row['id'], 'status' => ['1']]) as $observation) {
			$used = array_merge($used, array_map('intval', array_filter(explode(',', (string) $observation['file']))));
		}

		$removed = [];
		foreach (array_unique(array_map('intval', array_filter($ids, 'is_scalar'))) as $imageid) {
			$image = $this->Image_library_model->getList('row', ['id' => $imageid, 'reference_type' => self::GALLERY_TYPE, 'reference_id' => $row['id'], 'status' => ['1']]);
			if (!$image || in_array((int) $image['id'], $used, true)) continue;
			if (!$this->Image_library_model->remove(['id' => $image['id']])) continue;

			if ($image['file_path'] != '' && is_file(FCPATH . $image['file_path'])) @unlink(FCPATH . $image['file_path']);
			$removed[] = (int) $image['id'];
		}

		if (count($removed) !== count(array_unique(array_map('intval', $ids)))) $this->respond(['status' => 0, 'message' => 'Some photos could not be deleted.', 'removed' => $removed], 422);

		$this->respond(['status' => 1, 'removed' => $removed]);
	}

	/* Add Observations choices, list and changes: ajax/index/ajaxpsanobservationgroup, ajaxpsanobservations, ajaxpsanobservationaction */

	/* Photos saved before the image_library/plumber_psan/ folder are in the private assets/psan_photos/ folder: only the owner sees them */
	public function photo($id = '', $file = '')
	{
		$row = $this->ownedPsan($id);
		if (empty($row) || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', (string) $file)) show_404();

		$images = array_column($this->Image_library_model->getList('all', ['reference_type' => self::GALLERY_TYPE, 'reference_id' => $row['id'], 'status' => ['1']]), null, 'file_name');
		if (!isset($images[$file])) show_404();

		$path = FCPATH . $images[$file]['file_path'];
		if (!is_file($path)) show_404();

		$mimes = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
		header('Content-Type: ' . $mimes[pathinfo($file, PATHINFO_EXTENSION)]);
		header('Content-Length: ' . filesize($path));
		header('Cache-Control: private, max-age=86400');
		header('X-Content-Type-Options: nosniff');
		readfile($path);
		exit;
	}

	/* New PSAN editor on the Log COC page (assets/js/coc-psan.js): the Add Observations choices of one installation type.
	 * GET type = installationtype id. Same psan_listing rows as ajax/index/ajaxpsanobservationgroup, as one flat list. */
	public function observations()
	{
		$type = (string) $this->input->get('type');
		if (!ctype_digit($type)) $this->respond(['status' => 0, 'message' => 'Select an installation type.', 'items' => []], 422);

		/* 19-11-2026: Solar / Heat Pump need the plumber's matching specialisation (the toggle is disabled on the page too) */
		$typerow = $this->Installationtype_Model->getList('row', ['id' => (int) $type]);
		$userdata = $this->Plumber_Model->getList('row', ['id' => $this->getUserID()], ['users', 'usersdetail']);
		$missing = $typerow ? $this->Psan_Model->missingSpecialisation($typerow, $userdata['specialisations'] ?? '') : '';
		if ($missing !== '') $this->respond(['status' => 0, 'message' => 'This installation type requires the ' . $missing . ' specialisation on your registration.', 'items' => []], 403);

		/* Severity and risk type: the admin's psan_listing values, named by $config['riskseverity'] / ['risktype_classification'] */
		$severities = $this->Psan_Model->riskSeverities();
		$risktypes 	= $this->Psan_Model->riskTypes();
		$items 		= [];

		foreach ($this->Psan_Model->getObservationGroups($type) as $row) {
			/* 18-11-2026: observation = What was observed, details = Why it matters */
			$text 		= trim((string) $row['observation']);
			$risk 		= $this->Psan_Model->riskKeySlug($severities, $row['risk_severity']);
			$risktype 	= $this->Psan_Model->riskKeySlug($risktypes, $row['risk_type_classification']);

			$items[] = [
				'id' 			=> 'L' . $row['id'],
				'listingId' 	=> (int) $row['id'],
				'area' 			=> trim((string) $row['subtype_name']) !== '' ? trim($row['subtype_name']) : 'General',
				'statement' 	=> '',
				'observation' 	=> $text,
				'finding' 		=> $text,
				'why' 			=> trim((string) $row['details']),
				'action' 		=> trim((string) $row['action']),
				'reference' 	=> trim((string) $row['reference']),
				'risk' 			=> $risk,
				'riskTypes' 	=> ($risktype !== '') ? [$risktype] : [],
				'attention' 	=> ($risk !== '') ? $severities[$risk]['attention'] : ''
			];
		}

		$this->respond(['status' => 1, 'items' => $items]);
	}

	/* "E******@pirb.co.za" */
	private function maskEmail($email)
	{
		$email = trim($email);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return '';
		$at = strrpos($email, '@');
		return substr($email, 0, 1) . '******' . substr($email, $at);
	}

	/* Issue PSAN step 1: the one-time code, sent only by the delivery method the plumber chose (POST method = email | sms).
	 * Same otp table and test mode as ajax/index/ajaxotp (system setting otp = 0 returns the code so it can be shown). */
	public function sendcode($id = '')
	{
		$row 		= $this->editablePsan($id);
		$method 	= (string) $this->input->post('method');
		$userdata 	= $this->getUserDetails();
		$userid 	= $this->getUserID();
		$mobile 	= str_replace([' ', '(', ')', '-'], '', trim((string) ($userdata['mobile_phone'] ?? '')));
		$email 		= trim((string) ($userdata['email'] ?? ''));

		if (!in_array($method, ['email', 'sms'], true)) $this->respond(['status' => 0, 'message' => 'Choose where to receive the code.'], 422);
		if ($method == 'email' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $this->respond(['status' => 0, 'message' => 'No registered email address was found on your profile.'], 422);
		if ($method == 'sms' && strlen(preg_replace('/\D/', '', $mobile)) < 7) $this->respond(['status' => 0, 'message' => 'No registered mobile number was found on your profile.'], 422);

		$otp = rand(10000, 99999);
		if ($this->db->get_where('otp', ['user_id' => $userid])->num_rows() > 0) {
			$this->db->update('otp', ['otp' => $otp, 'mobile' => $mobile, 'email' => $email], ['user_id' => $userid]);
		} else {
			$this->db->insert('otp', ['otp' => $otp, 'mobile' => $mobile, 'email' => $email, 'user_id' => $userid]);
		}

		if ($method == 'email') {
			$body = 'Hi,<br>Please use the following OTP code to issue ' . html_escape($this->psanNumber($row)) . ' on the Audit-IT website.<br>OTP code: ' . $otp . '<br>Best Regards<br>The PIRB Team<br>Tel: 0861 747 275<br>Email: info@pirb.co.za<br>Please do not reply to this email, as it will not be responded to.';
			$this->CC_Model->sentMail($email, 'OTP Verification', $body);
		} else {
			/* No email key, so sms() only sends the SMS */
			$this->sms(['no' => $mobile, 'msg' => 'One Time Password is ' . $otp, 'userid' => $userid]);
		}

		$settings = $this->Systemsettings_Model->getList('row');
		$this->respond([
			'status' 	=> 1,
			'sentto' 	=> $method == 'email' ? $this->maskEmail($email) : (substr(preg_replace('/\D/', '', $mobile), 0, 3) . ' *** ' . substr(preg_replace('/\D/', '', $mobile), -4)),
			'sample' 	=> ($settings && $settings['otp'] == '0') ? (string) $otp : ''
		]);
	}

	/* Issues from the SAVED draft (not from what the browser sends now), after the one-time code is checked */
	public function issue($id = '')
	{
		$row 	= $this->editablePsan($id);
		$userid = $this->getUserID();

		/* What is issued is what was saved: the psan_log row and the psan_observation rows */
		$log 	= $this->Psan_Model->getPSANList('row', ['id' => $row['id'], 'user_id' => $userid], ['psanlog']);
		$count 	= $this->Psan_Model->getObservationList('count', ['psan_id' => $row['id'], 'user_id' => $userid, 'status' => ['1']]);

		$errors = $this->Psan_Model->issueErrors($log, $count);
		if ($errors) $this->respond(['status' => 0, 'message' => implode(' ', $errors)], 422);

		$check = $this->Psan_Model->checkIssueCode($log, (string) $this->input->post('code'));
		if (!$check['ok']) $this->respond(['status' => 0, 'message' => $check['message']], 422);

		/* submit = log: log_date is set, psan_status becomes 2 (Issued) and the one-time code is used up */
		$issued = $this->Psan_Model->actionPsanLog(['psan_id' => $row['id'], 'otp_attempts' => 0, 'submit' => 'log']);
		if ($issued) {
			/* PDF like the electronic COC report; if it fails here, report() makes it when it is first opened */
			$row['psan_status'] = '2';
			if (!$this->Psan_Model->reportPdf($row, $userid)) log_message('error', 'PSAN PDF generation failed on issue. PSAN ID: ' . $row['id'] . ', Plumber ID: ' . $userid);

			$this->respond(['status' => 1, 'issued_at' => date('c'), 'report' => base_url() . 'plumber/psanstatement/index/report/' . $row['id']]);
		}
		$this->respond(['status' => 0, 'message' => 'The PSAN could not be issued. Try again.'], 500);
	}

	/* ---------- PSAN PDF (same idea as the electronic COC report: dompdf, saved once, served by report()).
	 * Built by Psan_Model (reportPdf / reportOutput), so a PSAN issued with a COC gets the same PDF. ---------- */

	/* The PDF of an issued PSAN; made now if it is missing */
	public function report($id = '')
	{
		$userid = $this->getUserID();
		$row 	= $this->ownedPsan($id);
		if (empty($row) || $row['psan_status'] != '2') show_404();

		$file = $this->Psan_Model->reportFile($userid, $row['id']);
		if (!is_file($file) || filesize($file) <= 0) $file = $this->Psan_Model->reportPdf($row, $userid);

		if (!$file) {
			set_flash_message('error', 'The PSAN PDF could not be generated. Try again.');
			redirect('plumber/documentcenter/index');
		}

		if (ob_get_length() > 0) ob_end_clean();
		header('Content-Type: application/pdf');
		header('Content-Disposition: inline; filename="' . $this->psanNumber($row) . '.pdf"');
		header('Content-Length: ' . filesize($file));
		header('Cache-Control: private, no-cache');
		header('X-Content-Type-Options: nosniff');
		readfile($file);
		exit;
	}

	/* Review PSAN before issue: the same PDF as the issued report, built from what is saved now and not stored */
	public function preview($id = '')
	{
		$row = $this->ownedPsan($id);
		if (empty($row) || !in_array($row['psan_status'], ['4', '5'])) show_404();

		$output = $this->Psan_Model->reportOutput($row, $this->getUserID(), true);
		if ($output === false) show_error('The PSAN preview could not be generated. Try again.', 500);

		if (ob_get_length() > 0) ob_end_clean();
		header('Content-Type: application/pdf');
		header('Content-Disposition: inline; filename="' . $this->psanNumber($row) . '-preview.pdf"');
		header('Content-Length: ' . strlen($output));
		header('Cache-Control: private, no-store');
		header('X-Content-Type-Options: nosniff');
		echo $output;
		exit;
	}


	public function paymentsuccess()
	{
		/* docs = what the page sent to PayFast (coc, psan or both); only picks the message */
		$docs 		= array_intersect(explode(',', (string) $this->input->get('docs')), ['coc', 'psan']);
		$messages 	= ['coc,psan' => 'COC and PSAN purchased successfully.', 'coc' => 'COC purchased successfully.', 'psan' => 'PSAN purchased successfully.'];
		$key 		= implode(',', array_values(array_intersect(['coc', 'psan'], $docs)));
		set_flash_message('success', isset($messages[$key]) ? $messages[$key] : 'COC Purchase Sucessfully.');
		redirect('plumber/psanstatement/index');
		//redirect($this->rootDir.'plumber/cocstatement/index');
	}

	public function paymentnotify()
	{
		header('HTTP/1.0 200 OK');
		flush();

		$result = $_POST;		

    		$subject = 'Payment Notification frorm purchasecoc';
    		$message = 'Payment Result: ' . json_encode($_POST);

    		// Send email
		$this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject,$message);

		$this->Purchasedoc_Model->purchasedoc($result);


		// $this->Coc_Model->purchasecoc($result);
		
	}

	public function paymentcancel()
	{
		echo "Your Payment Is Cancelled.";
		redirect('plumber/psanstatement/index');
		//redirect($this->rootDir.'plumber/cocstatement/index');
	}
}
