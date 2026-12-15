<?php

class Psan_Model extends CC_Model
{
	/* riskSeverities() / riskTypes(), read from the config once per request */
	private $riskLists = [];

	public function getPSANList($type, $requestdata = [], $querydata = [])
	{

		$select 	= [];
		$select[] 	= 'pm.*';

		if (in_array('users', $querydata)) {
			$users 				= 	['u.id as u_id, u.type as u_type, u.email as u_email'];
			$select[] 			= 	implode(',', $users);
		}

		if (in_array('usersdetail', $querydata)) {
			$usersdetail 		= 	['concat(ud.name, " ", ud.surname) as u_name,  ud.mobile_phone as u_mobile, ud.work_phone as u_work, ud.file2 as u_file, ud.status as u_status', 'ud.specialisations as u_specialisations', 'ud.reg_no as u_regno', 'ud.company'];
			$select[] 			= 	implode(',', $usersdetail);
		}

		if (in_array('usersplumber', $querydata)) {
			$usersplumber 		= 	['up.registration_no as plumberregno', 'up.company_details', 'up.designation as designation'];
			$select[] 			= 	implode(',', $usersplumber);
		}

		if (in_array('psanlog', $querydata)) {
			$psanlog 			= 	[
				'pl.id pl_id',
				'pl.log_date pl_log_date',
				'pl.assessment_date pl_assessment_date',
				'pl.name pl_name',
				'pl.address pl_address',
				'pl.street pl_street',
				'pl.number pl_number',
				'pl.province pl_province',
				'pl.city pl_city',
				'pl.suburb pl_suburb',
				'pl.latitude pl_latitude',
				'pl.longitude pl_longitude',
				'pl.contact_no pl_contact_no',
				'pl.alternate_no pl_alternate_no',
				'pl.email pl_email',				
				'pl.file1 pl_file1',
				'pl.file2 pl_file2',
				'pl.agreement pl_agreement',
				'pl.comments pl_comments',
				'pl.overview pl_overview',
				'pl.overview_acknowledged pl_overview_acknowledged',
				'pl.otp_seen pl_otp_seen',
				'pl.otp_attempts pl_otp_attempts',
				'pl.status pl_status'
			];
			$select[] 		= 		implode(',', $psanlog);
		}

		if (in_array('psanlogprovince', $querydata)) {
			$psanlogprovince 	= 	['p.name as pl_province_name'];
			$select[] 			= 	implode(',', $psanlogprovince);
		}

		if (in_array('psanlogcity', $querydata)) {
			$psanlogcity 		= 	['c.name as pl_city_name'];
			$select[] 			= 	implode(',', $psanlogcity);
		}

		if (in_array('psanlogsuburb', $querydata)) {
			$psanlogsuburb 		= 	['s.name as pl_suburb_name'];
			$select[] 			= 	implode(',', $psanlogsuburb);
		}


		$this->db->select(implode(',', $select));
		/* The latest logged COC that linked this PSAN (Cocpsan_Model, table coc_psan) */
		if (in_array('psanlog', $querydata)) 				$this->db->select('(SELECT MAX(cp.coc_id) FROM coc_psan cp WHERE cp.psan_id = pm.id AND cp.status = 1) AS pl_coc_id', false);
		$this->db->from('psan_stock_management pm');
		if (in_array('users', $querydata))				$this->db->join('users u', 'u.id=pm.user_id', 'left'); // Users
		if (in_array('usersdetail', $querydata))			$this->db->join('users_detail ud', 'ud.user_id=pm.user_id', 'left'); // Users Detail
		if (in_array('usersplumber', $querydata))		$this->db->join('users_plumber up', 'up.user_id=pm.user_id', 'left'); // Users Plumber
		if (in_array('psanlog', $querydata)) 				$this->db->join('psan_log pl', 'pl.psan_id=pm.id', 'left'); // Coc Log
		if (in_array('psanlogprovince', $querydata)) 		$this->db->join('province p', 'p.id=pl.province', 'left'); // Coc Log Province
		if (in_array('psanlogcity', $querydata)) 			$this->db->join('city c', 'c.id=pl.city', 'left'); // Coc Log City
		if (in_array('psanlogsuburb', $querydata)) 		$this->db->join('suburb s', 's.id=pl.suburb', 'left'); // Coc Log Suburb

		if (isset($requestdata['user_id']) && $requestdata['user_id'] != '')					$this->db->where('pm.user_id', $requestdata['user_id']);
		if (isset($requestdata['id']) && $requestdata['id'] != '')								$this->db->where('pm.id', $requestdata['id']);
		/* Statuses shown in the Document Center / PSAN list: 4,5 Available, 2 Issued, 7 Cancelled, 10 Expired */
		if (isset($requestdata['documentlist'])) 												$this->db->where_in('pm.psan_status', ['2', '4', '5', '7', '10']);

		if (isset($requestdata['psanstatus']) && count((array) $requestdata['psanstatus']) > 0) {
			/* Filter names from the list pages; posted values are only keys into this list. Status codes are used as they are. */
			$conditions = [
				'available' => "pm.psan_status IN ('4', '5')",
				'issued'    => "pm.psan_status = '2'",
				'linked'    => "(pm.psan_status = '2' AND EXISTS (SELECT 1 FROM coc_psan cp WHERE cp.psan_id = pm.id AND cp.status = 1))",
				'cancelled' => "pm.psan_status = '7'",
				'expired'   => "pm.psan_status = '10'"
			];
			$selected 	= [];
			$codes 		= [];
			foreach ((array) $requestdata['psanstatus'] as $status) {
				if (is_string($status) && isset($conditions[$status])) 	$selected[$status] = $conditions[$status];
				elseif (is_scalar($status) && ctype_digit((string) $status)) 	$codes[] = (string) $status;
			}
			if ($codes) $selected[] = "pm.psan_status IN ('" . implode("','", $codes) . "')";

			if (count($selected) > 0) 	$this->db->where('(' . implode(' OR ', $selected) . ')', null, false);
			else 						$this->db->where('1 = 0', null, false);
		}

		/* Date range and search work on the psan_log details (querydata psanlog) */
		if (in_array('psanlog', $querydata)) {
			foreach (['documentstartdate' => '>=', 'documentenddate' => '<='] as $field => $operator) {
				$date = isset($requestdata[$field]) && is_string($requestdata[$field]) && $requestdata[$field] != '' ? strtotime($requestdata[$field]) : false;
				if ($date !== false) $this->db->where('pl.assessment_date ' . $operator, date('Y-m-d', $date));
			}

			if (isset($requestdata['search']['value']) && is_string($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
				$searchvalue = $requestdata['search']['value'];
				$this->db->group_start();
				$this->db->like('pm.id', $searchvalue);
				$this->db->or_like("CONCAT('PSAN-', YEAR(pm.allocation_date), '-', LPAD(pm.id, GREATEST(3, CHAR_LENGTH(pm.id)), '0'))", $searchvalue);
				$this->db->or_like('pl.name', $searchvalue);
				$this->db->or_like('pl.street', $searchvalue);
				$this->db->or_like('pl.address', $searchvalue);
				$this->db->group_end();
			}
		}

		if ($type !== 'count') {
			$direction = (isset($requestdata['order'][0]['dir']) && strtolower($requestdata['order'][0]['dir']) === 'asc') ? 'asc' : 'desc';
			$this->db->order_by('pm.id', $direction);
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length']) && (int) $requestdata['length'] > 0) {
			$this->db->limit((int) $requestdata['length'], max(0, (int) $requestdata['start']));
		}

		$this->db->group_by('pm.id');


		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();
			$lastQuery = $this->db->last_query();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	/* Saves the PSAN form to psan_log (one row per PSAN), like Coc_Model::actionCocLog.
	 * submit = 'save' keeps the PSAN Available (psan_status 5), 'log' also sets log_date and marks it Issued (2). */
	public function actionPsanLog($data)
	{
		$this->db->trans_begin();

		$userid			= 	$this->getUserID();
		$datetime		= 	date('Y-m-d H:i:s');
		$psanid 		= 	isset($data['psan_id']) ? (int) $data['psan_id'] : 0;
		$log 			= 	$this->db->get_where('psan_log', ['psan_id' => $psanid])->row_array();
		$id 			= 	$log ? $log['id'] : '';

		$request		=	[
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];

		if (isset($data['assessment_date'])) 	$request['assessment_date'] 	= $data['assessment_date'] != '' ? date('Y-m-d', strtotime(str_replace('/', '-', $data['assessment_date']))) : '1970-01-01';
		if (isset($data['name'])) 				$request['name'] 				= $data['name'];
		if (isset($data['address'])) 			$request['address'] 			= $data['address'];
		if (isset($data['street'])) 				$request['street'] 				= $data['street'];
		if (isset($data['number'])) 				$request['number'] 				= $data['number'];
		if (isset($data['province'])) 			$request['province'] 			= (int) $data['province'];
		if (isset($data['city'])) 				$request['city'] 				= (int) $data['city'];
		if (isset($data['suburb'])) 				$request['suburb'] 				= (int) $data['suburb'];
		if (array_key_exists('latitude', $data) && array_key_exists('longitude', $data)) {
			// An empty or out of range pin clears the stored location
			$validpin 				= is_numeric($data['latitude']) && is_numeric($data['longitude']) && abs($data['latitude']) <= 90 && abs($data['longitude']) <= 180;
			$request['latitude'] 	= $validpin ? $data['latitude'] : null;
			$request['longitude'] 	= $validpin ? $data['longitude'] : null;
		}
		if (isset($data['contact_no'])) 			$request['contact_no'] 			= $data['contact_no'];
		if (isset($data['alternate_no'])) 		$request['alternate_no'] 		= $data['alternate_no'];
		if (isset($data['email'])) 				$request['email'] 				= $data['email'];
		if (isset($data['file1'])) 				$request['file1'] 				= $data['file1'];
		if (isset($data['file2'])) 				$request['file2'] 				= is_array($data['file2']) ? implode(',', $data['file2']) : $data['file2'];
		if (isset($data['agreement'])) 			$request['agreement'] 			= $data['agreement'];
		if (isset($data['comments'])) 			$request['comments'] 			= $data['comments'];
		if (isset($data['overview'])) 			$request['overview'] 			= $data['overview'];
		if (isset($data['overview_acknowledged'])) $request['overview_acknowledged'] = $data['overview_acknowledged'] ? '1' : '0';
		if (isset($data['otp_seen'])) 			$request['otp_seen'] 			= $data['otp_seen'];
		if (isset($data['otp_attempts'])) 		$request['otp_attempts'] 		= (int) $data['otp_attempts'];
		if (isset($data['status'])) 				$request['status'] 				= $data['status'];
		if (isset($data['submit']) && $data['submit'] == 'log') $request['log_date'] = $datetime;

		if ($id == '') {
			/* psan_log columns are NOT NULL without defaults: a first save fills the ones not sent */
			$request += [
				'assessment_date' 	=> '1970-01-01', 'name' => '', 'address' => '', 'street' => '', 'number' => '',
				'province' 			=> 0, 'city' => 0, 'suburb' => 0, 'contact_no' => '', 'alternate_no' => '', 'email' => '',
				'file1' 			=> '', 'file2' => '', 'agreement' => '', 'status' => '0', 'device_type' => '1'
			];
			$request['psan_id'] 	= $psanid;
			$request['user_id'] 	= $userid;
			$request['created_at'] 	= $datetime;
			$request['created_by'] 	= $userid;

			$this->db->insert('psan_log', $request);
		} else {
			$this->db->update('psan_log', $request, ['id' => $id]);
		}

		if (isset($data['submit'])) {
			if ($data['submit'] == 'save') 		$psanstatus = '5';
			elseif ($data['submit'] == 'log') 	$psanstatus = '2';

			if (isset($psanstatus)) $this->db->update('psan_stock_management', ['psan_status' => $psanstatus], ['id' => $psanid, 'user_id' => $userid]);

			/* A one-time code works once, so it cannot be used again for another PSAN */
			if ($data['submit'] == 'log') $this->db->delete('otp', ['user_id' => $userid]);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	/* What must be filled in before a PSAN is issued, read from the saved psan_log row (getPSANList with psanlog).
	 * The page checks the same things; this is the authority. */
	public function issueErrors($row, $observationcount)
	{
		$errors = [];
		$labels = ['pl_name' => 'Owner\'s name', 'pl_contact_no' => 'Mobile contact', 'pl_number' => 'House number', 'pl_street' => 'Street name'];
		foreach ($labels as $key => $label) {
			if (!isset($row[$key]) || trim((string) $row[$key]) === '') $errors[] = $label . ' is required.';
		}
		foreach (['pl_province' => 'Province', 'pl_city' => 'City', 'pl_suburb' => 'Suburb'] as $key => $label) {
			if (empty($row[$key])) $errors[] = $label . ' is required.';
		}
		if (!empty($row['pl_email']) && !filter_var($row['pl_email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email address is not valid.';
		if (empty($row['pl_assessment_date']) || in_array($row['pl_assessment_date'], ['1970-01-01', '0000-00-00'])) $errors[] = 'Date of assessment is required.';
		if ($observationcount < 1) $errors[] = 'Add at least one assessment observation.';
		if (trim((string) ($row['pl_overview'] ?? '')) === '') $errors[] = 'Generate the assessment overview.';
		if (($row['pl_overview_acknowledged'] ?? '0') != '1') $errors[] = 'Acknowledge the assessment overview.';
		if (($row['pl_agreement'] ?? '') != '1') $errors[] = 'Confirm the licensed plumber\'s declaration.';

		return $errors;
	}

	/* Checks the code from the shared ajax/index/ajaxotp (table otp, one row per user). Five wrong tries need a new code. */
	public function checkIssueCode($row, $code)
	{
		$userid = $this->getUserID();
		$latest = $this->db->get_where('otp', ['user_id' => $userid])->row_array();
		if (!$latest || $latest['otp'] === null) return ['ok' => false, 'message' => 'Request a one-time code first.'];
		if (empty($row['pl_id'])) return ['ok' => false, 'message' => 'Save the PSAN before issuing it.'];

		$marker 	= $latest['id'] . ':' . $latest['otp'];
		$attempts 	= ($row['pl_otp_seen'] === $marker) ? (int) $row['pl_otp_attempts'] : 0;
		if ($attempts >= 5) return ['ok' => false, 'message' => 'Too many incorrect attempts. Request a new code.'];

		if (!is_string($code) || !preg_match('/^\d{5}$/', $code) || (int) $code !== (int) $latest['otp']) {
			$this->db->update('psan_log', ['otp_seen' => $marker, 'otp_attempts' => $attempts + 1], ['id' => $row['pl_id']]);
			return ['ok' => false, 'message' => 'The code is incorrect. Check it and try again.'];
		}

		return ['ok' => true, 'message' => ''];
	}

	/* "Complex, 12 Main Road, Suburb, City" from a row of getPSANList with psanlog (+ psanlogcity, psanlogsuburb, psanlogprovince) */
	public function location($row, $withprovince = false)
	{
		$street = trim(trim((string) ($row['pl_number'] ?? '')) . ' ' . trim((string) ($row['pl_street'] ?? '')));
		$parts 	= [trim((string) ($row['pl_address'] ?? '')), $street, trim((string) ($row['pl_suburb_name'] ?? '')), trim((string) ($row['pl_city_name'] ?? ''))];
		if ($withprovince) $parts[] = trim((string) ($row['pl_province_name'] ?? ''));

		return implode(', ', array_filter($parts, 'strlen'));
	}

	/* Logged COCs that took this PSAN forward (coc_psan, status 1), oldest first: the "View COC" buttons on the issued PSAN page */
	public function linkedCocs($psanid)
	{
		return array_map('intval', array_column($this->db->select('coc_id')->from('coc_psan')
			->where(['psan_id' => (int) $psanid, 'status' => 1])
			->order_by('logged_at', 'ASC')->order_by('id', 'ASC')
			->get()->result_array(), 'coc_id'));
	}

	/* The plumber's COCs that can still be logged (stock_management coc_status 4/5), newest first: the choices for
	 * "Link to an available COC" on the issued PSAN page. The PSAN is then linked in the COC's PSAN section. */
	public function availableCocs($userid, $limit = 50)
	{
		return $this->db->select('sm.id, cl.name AS owner, cl.number, cl.street')
			->from('stock_management sm')
			->join('coc_log cl', 'cl.coc_id = sm.id', 'left')
			->where('sm.user_id', (int) $userid)
			->where_in('sm.coc_status', ['4', '5'])
			->order_by('sm.id', 'DESC')
			->limit((int) $limit)
			->get()->result_array();
	}

	public function getStatementCounts($userid)
	{
		$counts = ['all' => $this->getPSANList('count', ['user_id' => $userid, 'documentlist' => true])];
		foreach (['available', 'issued', 'linked'] as $status) {
			$counts[$status] = $this->getPSANList('count', ['user_id' => $userid, 'psanstatus' => [$status]]);
		}

		return $counts;
	}

	public function getObservationGroups($installationTypeId)
	{
		$this->db->select('pl.*,ist.name AS subtype_name');

		$this->db->from('psan_listing pl');

		$this->db->join('installationsubtype ist',	'ist.id = pl.subtype AND ist.installationtype_id = pl.installationtype','inner');

		$this->db->where('pl.installationtype',$installationTypeId);

		$this->db->where('pl.status', '1');
		$this->db->where('ist.status', '1');

		$this->db->order_by('ist.id', 'ASC');
		$this->db->order_by('pl.id', 'ASC');

		return $this->db->get()->result_array();
	}

	/* 19-11-2026: Solar and Heat Pump installation types need the plumber's matching specialisation
	 * ($config['specialisations']: 1 = Solar, 4 = Heat Pump; usersdetail.specialisations is a comma list of those ids).
	 * The type's own `specialisations` column wins (like the COC types 4 and 8); if it is empty the name decides.
	 * Returns the specialisation name the plumber is missing, or '' when they may use the type. */
	public function missingSpecialisation($type, $plumberSpecialisations)
	{
		$names 	= (array) $this->config->item('specialisations');
		$have 	= array_filter(array_map('trim', explode(',', (string) $plumberSpecialisations)), 'strlen');
		$need 	= array_filter(array_map('trim', explode(',', (string) ($type['specialisations'] ?? ''))), 'strlen');

		if (!$need) {
			$name = strtolower((string) ($type['name'] ?? ''));
			if (strpos($name, 'solar') !== false) $need = ['1'];
			elseif (preg_match('/heat\s*pump/', $name)) $need = ['4'];
		}

		if (!$need || array_intersect($need, $have)) return '';

		$first = reset($need);
		return isset($names[$first]) ? $names[$first] : 'a matching';
	}


	// public function getObservationGroups($typeid)
	// {
	// 	$groups = [];
	// 	foreach ($this->getObservationItems($typeid) as $item) {
	// 		$key = $item['area'] . "\n" . $item['statement'];
	// 		if (!isset($groups[$key])) {
	// 			$groups[$key] = [
	// 				'installationtype_id' => (string) $typeid, 
	// 				'subtype_name' => $item['area'], 
	// 				'statement_name' => $item['statement'], 
	// 				'findings' => []];
	// 		}
	// 		$groups[$key]['findings'][] = $item;
	// 	}

	// 	return array_values($groups);
	// }

	/* ---------- Observations recorded on a PSAN (psan_observation with psan_id set) ----------
	 * observation_id = psan_listing.id, statement = report_statements.id */

	public function getObservationList($type, $requestdata = [])
	{
		$this->db->select('po.*, pl.action AS listing_action, rs.statement AS statement_name');
		$this->db->from('psan_observation po');
		$this->db->join('psan_listing pl', 'pl.id = po.observation_id', 'left');
		$this->db->join('report_statements rs', 'rs.id = po.statement', 'left');

		/* psan_id NULL = the admin's default rows, never part of a PSAN */
		$this->db->where('po.psan_id IS NOT NULL', null, false);

		if (isset($requestdata['id']) && $requestdata['id'] != '')				$this->db->where('po.id', $requestdata['id']);
		if (isset($requestdata['psan_id']) && $requestdata['psan_id'] != '')		$this->db->where('po.psan_id', $requestdata['psan_id']);
		if (isset($requestdata['user_id']) && $requestdata['user_id'] != '')		$this->db->where('po.user_id', $requestdata['user_id']);
		if (isset($requestdata['status']) && count($requestdata['status']) > 0)	$this->db->where_in('po.status', $requestdata['status']);

		$this->db->order_by('po.id', 'ASC');

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	/* Insert (no id) or update (id) one psan_observation row, like Auditor_Model::actionFindings */
	public function actionObservation($data)
	{
		$this->db->trans_begin();

		$userid 		= $this->getUserID();
		$id 			= $data['id'] ?? '';
		$datetime 		= date('Y-m-d H:i:s');

		$request = [
			'updated_at' => $datetime,
			'updated_by' => $userid
		];

		if (isset($data['userid'])) 			$request['user_id'] 					= $data['userid'];

		if (isset($data['psanid'])) 			$request['psan_id'] 					= $data['psanid'];

		if (isset($data['installationtype'])) 	$request['installation_id'] 			= $data['installationtype'];

		if (isset($data['subtype'])) 			$request['subtype_id'] 					= $data['subtype'];

		if (isset($data['statement'])) 			$request['statement'] 					= $data['statement']; // report_statements.id

		if (isset($data['observation_id'])) 	$request['observation_id'] 				= $data['observation_id']; // psan_listing.id

		if (isset($data['reference'])) 			$request['regulation'] 					= $data['reference'];

		if (isset($data['link'])) 				$request['knowledge_link'] 				= $data['link'];

		if (isset($data['comments'])) 			$request['comments'] 					= $data['comments'];

		if (isset($data['images'])) 			$request['file'] 						= is_array($data['images']) ? implode(',', $data['images']) : $data['images'];

		if (isset($data['observation'])) 		$request['findings'] 					= $data['observation'];

		if (isset($data['why'])) 				$request['why'] 						= $data['why'];

		if (isset($data['risktype'])) 			$request['risk_type_classification'] 	= $data['risktype'];

		if (isset($data['severity'])) 			$request['risk_severity'] 				= $data['severity'];

		if (isset($data['status'])) 			$request['status'] 						= $data['status'];

		if ($id == '') {

			$request['created_at'] = $datetime;

			$request['created_by'] = $userid;

			$this->db->insert('psan_observation', $request);

			$insertid = $this->db->insert_id();

		} else {

			$this->db->update('psan_observation', $request, ['id' => $id]);
			$insertid = $id;
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	public function deleteObservation($id, $psanid, $userid)
	{
		$this->db->delete('psan_observation', ['id' => (int) $id, 'psan_id' => (int) $psanid, 'user_id' => (int) $userid]);
		return $this->db->affected_rows() > 0;
	}

	/* Risk severities from $config['riskseverity'] ('1' => 'Critical – Urgent attention required' ...), keyed by a slug
	 * of the name (critical, high ...) that the PSAN pages use for filters, classes and icons */
	public function riskSeverities()
	{
		if (!isset($this->riskLists['severity'])) {
			$list = [];
			foreach ((array) $this->config->item('riskseverity') as $key => $label) {
				$parts 	= preg_split('/\s+[–-]\s+/u', trim($label), 2);
				$slug 	= $this->riskSlug($parts[0]);
				if ($slug === '') continue;
				$list[$slug] = ['key' => (string) $key, 'name' => trim($parts[0]), 'attention' => isset($parts[1]) ? trim($parts[1]) : '', 'label' => trim($label)];
			}
			$this->riskLists['severity'] = $list;
		}
		return $this->riskLists['severity'];
	}

	/* Risk types from $config['risktype_classification'] ('1' => 'Safety Risk' ...), keyed by slug (safety, system) */
	public function riskTypes()
	{
		if (!isset($this->riskLists['type'])) {
			$list = [];
			foreach ((array) $this->config->item('risktype_classification') as $key => $label) {
				$slug = $this->riskSlug($label);
				if ($slug === '') continue;
				$list[$slug] = ['key' => (string) $key, 'name' => trim($label)];
			}
			$this->riskLists['type'] = $list;
		}
		return $this->riskLists['type'];
	}

	/* Slug of a stored key (risk_severity / risk_type_classification) in one of the lists above, '' when not in the config */
	public function riskKeySlug($list, $key)
	{
		foreach ($list as $slug => $entry) {
			if ($entry['key'] === (string) $key) return $slug;
		}
		return '';
	}

	/* First word of a config label, lower case: 'Critical – ...' => critical, 'Safety Risk' => safety */
	private function riskSlug($label)
	{
		return preg_match('/^\s*([A-Za-z]+)/', (string) $label, $match) ? strtolower($match[1]) : '';
	}

	public function getObservationItems($typeid)
	{
		if (!ctype_digit((string) $typeid)) return [];

		$rows = $this->db->select('pl.*, ist.name AS area')
			->from('psan_listing pl')
			->join('installationsubtype ist', 'ist.id = pl.subtype AND ist.installationtype_id = pl.installationtype AND ist.status != "2"', 'left')
			->where('pl.installationtype', (int) $typeid)
			->where('pl.status', '1')
			->order_by('ist.id')->order_by('pl.id')
			->get()->result_array();

		$items = [];
		foreach ($rows as $row) {
			$items[] = $this->observationItem($row);
		}

		return $items;
	}

	/* One Add Observations choice from a psan_listing row: severity and risk type are the admin's psan_listing values */
	public function observationItem($row)
	{
		/* 18-11-2026: observation = What was observed, details = Why it matters */
		$statement 	= trim((string) $row['statement']);
		$finding 	= trim((string) $row['observation']);
		$severities = $this->riskSeverities();
		$severity 	= $this->riskKeySlug($severities, $row['risk_severity']);
		$type 		= $this->riskKeySlug($this->riskTypes(), $row['risk_type_classification']);

		return [
			'id' 			=> 'L' . (int) $row['id'],
			'listingId' 	=> (int) $row['id'],
			'area' 			=> trim((string) $row['area']) !== '' ? trim($row['area']) : 'General',
			'statement' 	=> $statement,
			'finding' 		=> $finding !== '' ? $finding : $statement,
			'why' 			=> trim((string) $row['details']),
			'action' 		=> trim((string) $row['action']),
			'reference' 	=> trim((string) $row['reference']),
			'risk' 			=> $severity,
			'attention' 	=> ($severity !== '') ? $severities[$severity]['attention'] : '',
			'riskTypes' 	=> ($type !== '') ? [$type] : []
		];
	}

	/* ---------- PSAN PDF (moved from plumber/psanstatement 10-11-2026 so the COC log can make it too) ----------
	 * dompdf (views/pdf/psanreport.php), stored in assets/psan_reports/<user>/<psan>.pdf and served by psanstatement report() */

	/* PSAN-2026-003 (same as the PSAN page and Cocpsan_Model::psanNumber) */
	private function reportNumber($row)
	{
		return 'PSAN-' . (!empty($row['allocation_date']) ? date('Y', strtotime($row['allocation_date'])) . '-' : '') . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
	}

	/* COC reference on the PDF: psan_log.coc_id, else the COC this PSAN was issued with (coc_psan, choice new) */
	private function reportCoc($psanid, $log)
	{
		if (!empty($log['pl_coc_id'])) return (string) $log['pl_coc_id'];
		$row = $this->db->select('coc_id')->get_where('coc_psan', ['psan_id' => (int) $psanid, 'choice' => 'new'])->row_array();
		return !empty($row['coc_id']) ? (string) $row['coc_id'] : 'Not linked';
	}

	public function reportFile($userid, $psanid)
	{
		return FCPATH . 'assets/psan_reports/' . (int) $userid . '/' . (int) $psanid . '.pdf';
	}

	/* Builds the PDF and stores it for report(). Returns the file path, or false. */
	public function reportPdf($row, $userid)
	{
		$output = $this->reportOutput($row, $userid);
		if ($output === false) return false;

		$file = $this->reportFile($userid, $row['id']);
		if (!is_dir(dirname($file)) && !mkdir(dirname($file), 0775, true)) return false;
		if (file_put_contents($file, $output) === false) return false;

		return $file;
	}

	/* The PDF (views/pdf/psanreport.php) from psan_log and psan_observation. $draft: preview before issue. Returns the PDF bytes, or false. */
	public function reportOutput($row, $userid, $draft = false)
	{
		$this->load->model(['Plumber_Model', 'Installationtype_Model', 'Image_library_model']);

		try {
			$log 	= $this->getPSANList('row', ['id' => $row['id'], 'user_id' => $userid], ['psanlog', 'psanlogprovince', 'psanlogcity', 'psanlogsuburb']);
			if (empty($log['pl_id'])) return false;

			$value 	= function ($list, $key) { return is_array($list) && isset($list[$key]) && is_scalar($list[$key]) ? trim((string) $list[$key]) : ''; };
			$join 	= function ($parts, $glue) { return implode($glue, array_filter(array_map('trim', $parts), 'strlen')); };

			$plumber = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

			/* Image library id => file on disk (file_path of the plumber_psan rows) */
			$files 	= [];
			foreach ($this->Image_library_model->getList('all', ['reference_type' => 'plumber_psan', 'reference_id' => $row['id'], 'status' => ['1']]) as $image) {
				if ($image['file_path'] != '' && is_file(FCPATH . $image['file_path'])) $files[(int) $image['id']] = FCPATH . $image['file_path'];
			}

			$types 			= array_column($this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => '2']), 'name', 'id');
			$severities 	= ['1' => 'critical', '2' => 'high', '3' => 'medium', '4' => 'low'];
			$order 			= ['critical' => 0, 'high' => 1, 'medium' => 2, 'low' => 3];
			$counts 		= ['total' => 0, 'critical' => 0, 'high' => 0, 'medium' => 0, 'low' => 0, 'safety' => 0, 'system' => 0];
			$observations 	= [];

			/* The psan_observation rows of this PSAN (file = image library ids) */
			foreach ($this->getObservationList('all', ['psan_id' => $row['id'], 'user_id' => $userid, 'status' => ['1']]) as $index => $o) {
				$risk 		= isset($severities[(string) $o['risk_severity']]) ? $severities[(string) $o['risk_severity']] : 'medium';
				$risktypes 	= (string) $o['risk_type_classification'] === '1' ? ['safety'] : ['system'];

				$counts['total']++;
				$counts[$risk]++;
				foreach ($risktypes as $type) $counts[$type]++;

				$photos = [];
				foreach (array_filter(array_map('intval', explode(',', (string) $o['file']))) as $imageid) {
					if (count($photos) >= 3 || !isset($files[$imageid])) continue;
					$photo = count($photos) === 0 ? $this->reportPhoto($files[$imageid], 400, 300) : $this->reportPhoto($files[$imageid], 196, 148);
					if ($photo) $photos[] = $photo;
				}

				$installation 	= isset($types[$o['installation_id']]) ? $types[$o['installation_id']] : '';
				$title 			= $value($o, 'findings') !== '' ? $o['findings'] : $value($o, 'statement_name');

				$observations[] = [
					'sort' 		=> $order[$risk] * 10000 + (int) $index,
					'title' 	=> $title !== '' ? $title : 'Observation',
					'risk' 		=> $risk,
					'risktypes' => $risktypes,
					'why' 		=> $value($o, 'why'),
					'action' 	=> $value($o, 'listing_action'),
					'notes' 	=> $value($o, 'comments'),
					'photos' 	=> $photos,
					'barimage' 	=> $this->reportBar($installation)
				];
			}

			/* Most serious first, like the sample PSAN */
			usort($observations, function ($a, $b) { return $a['sort'] - $b['sort']; });

			$issuedate 	= !empty($log['pl_log_date']) ? $log['pl_log_date'] : date('Y-m-d H:i:s');
			$date 		= $value($log, 'pl_assessment_date');
			$state 		= ['overview' => $value($log, 'pl_overview')];

			$report = [
				'reference' 	=> $this->reportNumber($row),
				'cocreference' 	=> $this->reportCoc($row['id'], $log),
				'issuedate' 	=> $draft ? 'Not issued' : date('Y-m-d', strtotime($issuedate)),
				'logo' 			=> 'data:image/png;base64,' . base64_encode(file_get_contents(FCPATH . 'assets/images/pitrb-logo.png')),
				'qr' 			=> $draft ? '' : $this->reportQr($row['id'], $userid),
				'property' 		=> [
					'address' 		=> $this->location($log, true),
					'owner' 		=> $value($log, 'pl_name'),
					'contact' 		=> $join([$value($log, 'pl_contact_no'), $value($log, 'pl_alternate_no')], ' / '),
					'email' 		=> $value($log, 'pl_email'),
					'date' 			=> ($date != '' && $date != '1970-01-01') ? $date : ''
				],
				'plumber' 		=> [
					'company' 		=> $value($plumber, 'companyname'),
					'name' 			=> $join([$value($plumber, 'name'), $value($plumber, 'surname')], ' '),
					'registration' 	=> $value($plumber, 'registration_no'),
					'contact' 		=> $value($plumber, 'mobile_phone') !== '' ? $value($plumber, 'mobile_phone') : $value($plumber, 'user_mobile'),
					'email' 		=> $value($plumber, 'email')
				],
				'counts' 		=> $counts,
				'overview' 		=> $value($state, 'overview'),
				'observations' 	=> $observations
			];

			$html = $this->load->view('pdf/psanreport', ['report' => $report], true);

			/* 16-11-2026: a new dompdf instance for every PSAN PDF. The shared $this->pdf cannot render twice in one request:
			   logging a COC that issues a PSAN rendered this PDF first, and the electronic COC PDF after it then failed
			   (dompdf "get_content_box() on null"), so the COC Logged email was never sent. */
			$this->load->library('pdf');
			$pdf = new Pdf();
			$pdf->loadHtml($html);
			$pdf->setPaper('A4', 'portrait');
			$pdf->render();

			/* "Page x of y" bottom right of every page (dompdf cannot count pages in CSS) */
			$canvas = $pdf->getCanvas();
			$canvas->page_text($canvas->get_width() - 100, $canvas->get_height() - 24, 'Page {PAGE_NUM} of {PAGE_COUNT}', $pdf->getFontMetrics()->getFont('Helvetica'), 8, [0.2, 0.2, 0.2]);

			return $pdf->output();
		} catch (Throwable $e) {
			log_message('error', 'PSAN PDF error. PSAN ID: ' . $row['id'] . ' | ' . $e->getMessage());
			return false;
		}
	}

	/* Verification QR, like the electronic COC report (CC_Controller: verify-coc-report): base64url JSON {id, user_id, from}.
	 * pirb.co.za/verify-psan-report forwards the data to webservice/api/verifyPSANReport, which shows the issued PSAN PDF.
	 * Returns a PNG data URI, or '' (the PDF then shows the "Verification URL pending" box). */
	private function reportQr($psanid, $userid)
	{
		$encoded 	= rtrim(strtr(base64_encode(json_encode(['id' => (int) $psanid, 'user_id' => (int) $userid, 'from' => 'stage'])), '+/', '-_'), '=');
		$verifyUrl 	= 'https://pirb.co.za/verifypsanreport?data=' . urlencode($encoded);

		$file = tempnam(sys_get_temp_dir(), 'psanqr');
		if ($file === false) return '';

		QRcode::png($verifyUrl, $file, QR_ECLEVEL_H, 6);
		$png = is_file($file) ? file_get_contents($file) : false;
		@unlink($file);

		return $png ? 'data:image/png;base64,' . base64_encode($png) : '';
	}

	/* A photo cropped to fill width x height (dompdf has no object-fit), as a JPEG data URI */
	private function reportPhoto($path, $width, $height)
	{
		$info = @getimagesize($path);
		if (!$info) return '';

		switch ($info[2]) {
			case IMAGETYPE_JPEG: 	$source = @imagecreatefromjpeg($path); break;
			case IMAGETYPE_PNG: 	$source = @imagecreatefrompng($path); break;
			case IMAGETYPE_WEBP: 	$source = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false; break;
			default: 				$source = false;
		}
		if (!$source) return '';

		$sw 	= imagesx($source);
		$sh 	= imagesy($source);
		$scale 	= max($width / $sw, $height / $sh);
		$cw 	= (int) round($width / $scale);
		$ch 	= (int) round($height / $scale);

		$canvas = imagecreatetruecolor($width, $height);
		imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
		imagecopyresampled($canvas, $source, 0, 0, (int) (($sw - $cw) / 2), (int) (($sh - $ch) / 2), $width, $height, $cw, $ch);

		ob_start();
		imagejpeg($canvas, null, 82);
		$jpeg = ob_get_clean();
		imagedestroy($source);
		imagedestroy($canvas);

		return 'data:image/jpeg;base64,' . base64_encode($jpeg);
	}

	/* The dark side bar of an observation: the installation type written bottom to top (dompdf cannot rotate text) */
	private function reportBar($text)
	{
		$text = trim($text) !== '' ? $text : 'Observation';
		$font = APPPATH . 'libraries/dompdf/lib/fonts/DejaVuSans-Bold.ttf';
		$w = 84;
		$h = 450;

		$image = imagecreatetruecolor($w, $h);
		imagefill($image, 0, 0, imagecolorallocate($image, 0x1f, 0x4e, 0x79));
		$white = imagecolorallocate($image, 255, 255, 255);

		/* Shrink long names so they fit the bar */
		for ($size = 17; $size > 10; $size--) {
			$box = imagettfbbox($size, 0, $font, $text);
			if (abs($box[2] - $box[0]) <= $h - 30) break;
		}
		$box 	= imagettfbbox($size, 0, $font, $text);
		$length = abs($box[2] - $box[0]);
		imagettftext($image, $size, 90, (int) (($w + $size) / 2), (int) (($h + $length) / 2), $white, $font, $text);

		ob_start();
		imagepng($image);
		$png = ob_get_clean();
		imagedestroy($image);

		return '<img src="data:image/png;base64,' . base64_encode($png) . '" style="width: 28px; height: 150px;">';
	}
}