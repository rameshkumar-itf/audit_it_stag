<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* External verification API - 23/11/2026
   All endpoints require an API key (header X-API-Key) with permission for the endpoint.
   Clients and keys: Admin > System Setup > API Clients.

   URLs (config/routes.php):
   POST api/v1/registered-person         REG-01  registration_number
   POST api/v1/registered-person/match   REG-02  registration_number, name, surname
   POST api/v1/company                   COM-01  company_id or company_name
   POST api/v1/company/match             COM-02  company_id, company_name
   POST api/v1/coc                       COC-01  coc_number
   POST api/v1/coc/match                 COC-02  coc_number, registration_number */

class Thirdparty extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();

		// Only the api/v1/ URLs are public; the direct webservice/thirdparty/... URLs return 404
		if ($this->uri->segment(1) != 'api' || $this->uri->segment(2) != 'v1') {
			show_404();
		}

		$this->load->model('Plumber_Model');
		$this->load->model('Company_Model');
		$this->load->model('Coc_Model');
		$this->load->model('Installationtype_Model');
	}

	// REG-01 Registered Person Details
	public function registered_person()
	{
		$client = $this->apiAuthentication('REG-01');
		$post 	= $this->apiPost('REG-01', $client, ['registration_number']);

		$plumber = $this->getRegisteredPlumber($post['registration_number']);

		if (!$plumber) {
			$this->apiResult('REG-01', $client, $post, 'not_found', 'No record found.', ['record_found' => 'No']);
		}

		$plumberstatus 	= $this->config->item('plumberstatus');
		$designation 	= $this->config->item('designation2');
		$status 		= isset($plumberstatus[$plumber['plumberstatus']]) ? $plumberstatus[$plumber['plumberstatus']] : '';

		$result = [
			'record_found' 				=> 'Yes',
			'name' 						=> trim($plumber['name']),
			'surname' 					=> trim($plumber['surname']),
			'pirb_registration_number' 	=> trim($plumber['registration_no']),
			'registration_status' 		=> $status,
			'designation' 				=> isset($designation[$plumber['designation']]) ? $designation[$plumber['designation']] : '',
			'specialisations' 			=> $this->getLabels($plumber['specialisations'], $this->config->item('specialisations')),
			'status_effective_date' 	=> $this->getStatusEffectiveDate($plumber, $status),
			'company_employed_with' 	=> trim((string) $plumber['companyname'])
		];

		$this->apiResult('REG-01', $client, $post, 'found', 'Record found.', $result);
	}

	// REG-02 Registered Person Match - Yes / No / Unable to Verify only
	public function registered_person_match()
	{
		$client = $this->apiAuthentication('REG-02');
		$post 	= $this->apiPost('REG-02', $client, ['registration_number', 'name', 'surname']);

		$plumber = $this->getRegisteredPlumber($post['registration_number']);

		if (!$plumber) {
			$match = 'Unable to Verify';
		} elseif ($this->normaliseText($plumber['name']) == $this->normaliseText($post['name']) && $this->normaliseText($plumber['surname']) == $this->normaliseText($post['surname'])) {
			$match = 'Yes';
		} else {
			$match = 'No';
		}

		$this->apiResult('REG-02', $client, $post, $match, 'Verification complete.', ['match' => $match]);
	}

	// COM-01 PIRB Company Details - company_id, or exact company_name
	public function company()
	{
		$client = $this->apiAuthentication('COM-01');
		$post 	= $this->apiPost('COM-01', $client, []);

		if ($post['company_id'] == '' && $post['company_name'] == '') {
			$this->apiResponse('400', ['status' => '0', 'message' => 'Provide company_id or company_name.'], ['endpoint_code' => 'COM-01', 'client_id' => $client['id'], 'result' => 'bad_input']);
		}

		if ($post['company_id'] != '') {
			$companyids = [$post['company_id']];
		} else {
			$companyids = $this->getCompanyIdsByName($post['company_name']);
		}

		$plumberstatus 	= $this->config->item('plumberstatus');
		$companystatus 	= $this->config->item('companystatus');
		$companies 		= [];

		foreach ($companyids as $companyid) {
			$company = $this->getApprovedCompany($companyid);
			if (!$company) continue;

			$plumbers 	= [];
			$employees 	= $this->Company_Model->getEmpList('all', ['comp_id' => $company['id'], 'approvalstatus' => ['1'], 'status' => ['1', '2']]);

			foreach ($employees as $employee) {
				// Active (1, 7, 8) and Expired (3) registered plumbers only
				if (!in_array($employee['plumberstatus'], ['1', '3', '7', '8']) || trim((string) $employee['registration_no']) == '') continue;

				$plumbers[] = [
					'name' 						=> trim($employee['name']),
					'surname' 					=> trim($employee['surname']),
					'pirb_registration_number' 	=> trim($employee['registration_no']),
					'registration_status' 		=> isset($plumberstatus[$employee['plumberstatus']]) ? $plumberstatus[$employee['plumberstatus']] : ''
				];
			}

			$companies[] = [
				'pirb_company_name' 			=> trim($company['company']),
				'pirb_company_id' 				=> $company['id'],
				'company_registration_number' 	=> trim((string) $company['reg_no']),
				'pirb_status' 					=> isset($companystatus[$company['companystatus']]) ? $companystatus[$company['companystatus']] : '',
				'registered_plumbers' 			=> $plumbers
			];
		}

		if (count($companies) == 0) {
			$this->apiResult('COM-01', $client, $post, 'not_found', 'No record found.', ['record_found' => 'No', 'companies' => []]);
		}

		$this->apiResult('COM-01', $client, $post, 'found', 'Record found.', ['record_found' => 'Yes', 'companies' => $companies]);
	}

	// COM-02 PIRB Company Match - Yes / No / Unable to Verify only
	public function company_match()
	{
		$client = $this->apiAuthentication('COM-02');
		$post 	= $this->apiPost('COM-02', $client, ['company_id', 'company_name']);

		$company = $this->getApprovedCompany($post['company_id']);

		if (!$company || trim((string) $company['company']) == '') {
			$match = 'Unable to Verify';
		} elseif ($this->normaliseText($company['company']) == $this->normaliseText($post['company_name'])) {
			$match = 'Yes';
		} else {
			$match = 'No';
		}

		$this->apiResult('COM-02', $client, $post, $match, 'Verification complete.', ['match' => $match]);
	}

	// COC-01 CoC Details
	public function coc()
	{
		$client = $this->apiAuthentication('COC-01');
		$post 	= $this->apiPost('COC-01', $client, ['coc_number']);

		$coc = $this->getCoc($post['coc_number']);

		if (!$coc) {
			$this->apiResult('COC-01', $client, $post, 'not_found', 'No record found.', ['coc_number' => $post['coc_number'], 'coc_record_found' => 'No']);
		}

		$cocstatus 	= $this->config->item('cocstatus');
		$logged 	= ($coc['cl_log_date'] != '' && substr($coc['cl_log_date'], 0, 4) != '0000');
		$isplumber 	= ($coc['u_type'] == '3');

		// Category of plumbing works: installation types + specialisations logged on the CoC
		$categories = [];
		$typeids 	= array_filter(explode(',', (string) $coc['cl_installationtype']));
		if (count($typeids) > 0) {
			$installationtypes 	= $this->Installationtype_Model->getList('all', ['ids' => $typeids]);
			$categories 		= array_column($installationtypes, 'name');
		}
		$categories = array_merge($categories, $this->getLabels($coc['cl_specialisations'], $this->config->item('specialisations_logcoc')));

		$result = [
			'coc_number' 							=> $coc['id'],
			'coc_record_found' 						=> 'Yes',
			'coc_logged' 							=> $logged ? 'Yes' : 'No',
			'date_logged' 							=> $logged ? date('Y-m-d', strtotime($coc['cl_log_date'])) : '',
			'coc_status' 							=> isset($cocstatus[$coc['coc_status']]) ? $cocstatus[$coc['coc_status']] : '',
			'issuing_plumber_name' 					=> $isplumber ? trim(preg_replace('/\s+/', ' ', $coc['u_name'])) : '',
			'issuing_plumber_registration_number' 	=> $isplumber ? trim((string) $coc['plumberregno']) : '',
			'category_of_plumbing_works' 			=> $categories,
			'pirb_company_name' 					=> trim((string) $coc['plumbercompany'])
		];

		$this->apiResult('COC-01', $client, $post, 'found', 'Record found.', $result);
	}

	// COC-02 CoC Issuer Match - Yes / No / Unable to Verify only
	public function coc_match()
	{
		$client = $this->apiAuthentication('COC-02');
		$post 	= $this->apiPost('COC-02', $client, ['coc_number', 'registration_number']);

		$coc 	= $this->getCoc($post['coc_number']);
		$regno 	= $coc ? $this->normaliseRegNo($coc['plumberregno']) : '';

		if (!$coc || $coc['u_type'] != '3' || $regno == '') {
			$match = 'Unable to Verify';
		} elseif ($regno == $this->normaliseRegNo($post['registration_number'])) {
			$match = 'Yes';
		} else {
			$match = 'No';
		}

		$this->apiResult('COC-02', $client, $post, $match, 'Verification complete.', ['match' => $match]);
	}

	/* ---------------- Lookups (existing models) ---------------- */

	// Same rules as Admin > Plumber list: type 3, user status 1/2, approved
	private function getRegisteredPlumber($regno)
	{
		$regno = trim($regno);
		if ($regno == '') return false;

		$result = $this->Plumber_Model->getList('all', ['type' => '3', 'status' => ['1', '2'], 'approvalstatus' => ['1'], 'regno' => $regno], ['users', 'usersdetail', 'usersplumber', 'company']);

		// Registration number must identify exactly one plumber
		return (count($result) == 1) ? $result[0] : false;
	}

	// Same rules as Admin > Company list: type 4, form submitted, approved
	private function getApprovedCompany($companyid)
	{
		if (!ctype_digit((string) $companyid)) return false;

		return $this->Company_Model->getList('row', ['id' => $companyid, 'type' => '4', 'approvalstatus' => ['1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'userscompany']);
	}

	// Exact company name (case and spacing ignored) - no partial matches, max 10
	private function getCompanyIdsByName($name)
	{
		$name = mb_strtolower(trim(preg_replace('/\s+/', ' ', $name)), 'UTF-8');

		$this->db->select('u.id');
		$this->db->from('users u');
		$this->db->join('users_detail ud', 'ud.user_id = u.id');
		$this->db->where('u.type', '4');
		$this->db->where('LOWER(TRIM(ud.company)) =', $name);
		$this->db->limit(10);
		$result = $this->db->get()->result_array();

		return array_column($result, 'id');
	}

	private function getCoc($cocnumber)
	{
		if (!ctype_digit((string) $cocnumber)) return false;

		return $this->Coc_Model->getCOCList('row', ['id' => $cocnumber], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogcompany']);
	}

	// Latest status change into the current status; else expiry date (Expired) or registration date (Active)
	private function getStatusEffectiveDate($plumber, $status)
	{
		if ($status != '') {
			$this->db->select('created_at');
			$this->db->where('plumber_id', $plumber['id']);
			$this->db->where('plumber_status', $status);
			$this->db->order_by('id', 'desc');
			$this->db->limit(1);
			$log = $this->db->get('plumber_status_log')->row_array();

			if ($log) return date('Y-m-d', strtotime($log['created_at']));
		}

		if ($plumber['plumberstatus'] == '3' && $plumber['expirydate'] != '' && substr($plumber['expirydate'], 0, 4) != '0000') {
			return date('Y-m-d', strtotime($plumber['expirydate']));
		}

		if (in_array($plumber['plumberstatus'], ['1', '7', '8']) && $plumber['registration_date'] != '' && substr($plumber['registration_date'], 0, 4) != '0000') {
			return date('Y-m-d', strtotime($plumber['registration_date']));
		}

		return '';
	}

	/* ---------------- Request / response ---------------- */

	// POST only; accepts form fields or a JSON body. Returns the permitted fields, trimmed.
	private function apiPost($endpointcode, $client, $required)
	{
		$log = ['endpoint_code' => $endpointcode, 'client_id' => $client['id']];

		if ($this->input->method() != 'post') {
			header('Allow: POST');
			$this->apiResponse('405', ['status' => '0', 'message' => 'Use POST.'], $log + ['result' => 'bad_method']);
		}

		$data = $this->input->post();

		if (stripos((string) $this->input->get_request_header('Content-Type', TRUE), 'application/json') !== false) {
			$data = json_decode($this->input->raw_input_stream, true);
			if (!is_array($data)) {
				$this->apiResponse('400', ['status' => '0', 'message' => 'Request body is not valid JSON.'], $log + ['result' => 'bad_json']);
			}
		}

		$post 		= [];
		$missing 	= [];
		foreach (['registration_number', 'name', 'surname', 'company_id', 'company_name', 'coc_number'] as $field) {
			$post[$field] = (isset($data[$field]) && is_scalar($data[$field])) ? trim((string) $data[$field]) : '';
			if (mb_strlen($post[$field], 'UTF-8') > 150) {
				$this->apiResponse('400', ['status' => '0', 'message' => $field . ' is too long.'], $log + ['result' => 'bad_input']);
			}
		}

		foreach ($required as $field) {
			if ($post[$field] == '') $missing[] = $field;
		}

		if (count($missing) > 0) {
			$this->apiResponse('400', ['status' => '0', 'message' => 'Missing required field(s): ' . implode(', ', $missing) . '.'], $log + ['result' => 'bad_input']);
		}

		return $post;
	}

	private function apiResult($endpointcode, $client, $post, $logresult, $message, $result)
	{
		$result['verification_timestamp'] = date('c');

		// Request fingerprint for the log - HMAC, never the raw input
		$requesthash = $this->Api_Clients_Model->hashApiKey(json_encode(array_filter($post)));

		$this->apiResponse('200', ['status' => '1', 'message' => $message, 'result' => $result], ['endpoint_code' => $endpointcode, 'client_id' => $client['id'], 'result' => $logresult, 'request_hash' => $requesthash]);
	}

	/* ---------------- Matching ---------------- */

	private function normaliseRegNo($value)
	{
		return strtoupper(preg_replace('/\s+/', '', trim((string) $value)));
	}

	// Lower case, accents and punctuation removed, single spaces: "  Jöhn  O'Neil " -> "john oneil"
	private function normaliseText($value)
	{
		$value = trim((string) $value);

		if (class_exists('Normalizer')) {
			$value = preg_replace('/\p{Mn}+/u', '', Normalizer::normalize($value, Normalizer::FORM_D));
		}

		$value = mb_strtolower($value, 'UTF-8');
		$value = preg_replace('/[^\p{L}\p{N}\s]+/u', '', $value);

		return trim(preg_replace('/\s+/u', ' ', $value));
	}

	private function getLabels($ids, $labels)
	{
		$result = [];
		foreach (explode(',', (string) $ids) as $id) {
			$id = trim($id);
			if ($id != '' && isset($labels[$id])) $result[] = $labels[$id];
		}
		return $result;
	}
}
