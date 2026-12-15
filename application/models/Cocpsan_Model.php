<?php

/* PSAN section of the plumber's Log COC page ("Existing plumbing conditions"), 06-11-2026.
 * coc_psan holds one row per COC with the plumber's choice. psan_rectification holds the observations of a linked PSAN
 * that were rectified under a COC. The issued PSAN itself (psan_log, psan_observation) is never changed here.
 * coc_id is stock_management.id and psan_id is psan_stock_management.id, the same as psan_log. */
class Cocpsan_Model extends CC_Model
{
	/* Reasons for not issuing a PSAN. The key is stored in coc_psan.reason. */
	const REASONS = ['1' => 'New installation', '2' => 'No existing issues', '3' => 'I issued my own assessment notice'];
	const REASON_OWN_NOTICE = '3';

	/* Owner and address fields copied from a linked PSAN: PSAN page key => COC form field (= psan_log / coc_log column) */
	const OWNER_FIELDS = ['owner' => 'name', 'mobile' => 'contact_no', 'alternate' => 'alternate_no', 'email' => 'email', 'complex' => 'address', 'house' => 'number', 'street' => 'street'];

	public function get($cocid)
	{
		$row = $this->db->get_where('coc_psan', ['coc_id' => (int) $cocid])->row_array();
		return $row ? $row : [];
	}

	public function psanNumber($id, $allocationdate)
	{
		return 'PSAN-' . (!empty($allocationdate) ? date('Y', strtotime($allocationdate)) . '-' : '') . str_pad($id, 3, '0', STR_PAD_LEFT);
	}

	/* Assessment date of a psan_log row as d/m/Y ('' when not recorded) */
	private function psanDate($date)
	{
		return (!empty($date) && !in_array($date, ['1970-01-01', '0000-00-00'])) ? date('d/m/Y', strtotime($date)) : '';
	}

	/* Issued PSANs of this plumber, newest first: the choices for "Link an existing PSAN?" */
	public function issuedPsans($userid)
	{
		$psanModel 	= $this->psanModel();
		$rows 		= $psanModel->getPSANList('all', ['user_id' => (int) $userid, 'psanstatus' => ['2']], ['psanlog', 'psanlogcity', 'psanlogsuburb']);

		$list = [];
		foreach ($rows as $row) {
			if (empty($row['pl_id'])) continue;
			$list[] = [
				'id' 		=> (int) $row['id'],
				'number' 	=> $this->psanNumber($row['id'], $row['allocation_date']),
				'owner' 	=> (string) $row['pl_name'],
				'location' 	=> $psanModel->location($row),
				'date' 		=> $this->psanDate($row['pl_assessment_date'])
			];
		}
		return $list;
	}

	/* An issued PSAN of this plumber: its psan_log row with area names (getPSANList), or [] */
	private function issuedPsan($psanid, $userid)
	{
		$row = $this->psanModel()->getPSANList('row', ['id' => (int) $psanid, 'user_id' => (int) $userid, 'psanstatus' => ['2']], ['psanlog', 'psanlogprovince', 'psanlogcity', 'psanlogsuburb']);
		return (!empty($row) && !empty($row['pl_id'])) ? $row : [];
	}

	/* Installation types that have active psan_listing rows: the New PSAN editor's installation choices */
	/* 19-11-2026: missing = specialisation the plumber lacks for Solar / Heat Pump ('' = allowed), the toggle is disabled then */
	private function observationTypes($userid)
	{
		$rows = $this->db->select('it.id, it.name, it.specialisations')->from('installationtype it')
			->where('it.status', '1')->where('it.listing_type', '2')
			->order_by('it.id')->get()->result_array();
		$have = $this->plumberSpecialisations($userid);

		return array_map(function ($row) use ($have) {
			return ['id' => (string) $row['id'], 'name' => trim($row['name']), 'missing' => $this->psanModel()->missingSpecialisation($row, $have)];
		}, $rows);
	}

	/* usersdetail.specialisations of the plumber (comma list of $config['specialisations'] ids) */
	private function plumberSpecialisations($userid)
	{
		$row = $this->db->select('specialisations')->get_where('users_detail', ['user_id' => (int) $userid])->row_array();
		return $row ? (string) $row['specialisations'] : '';
	}

	/* Observation ids of the PSAN that are already rectified under a logged COC: id => [coc_id, completed_date] */
	private function rectifiedObservations($psanid)
	{
		$rows = $this->db->select('observation_id, coc_id, completed_date')->order_by('id', 'asc')
			->get_where('psan_rectification', ['psan_id' => (int) $psanid, 'status' => 1])->result_array();
		return array_column($rows, null, 'observation_id');
	}

	/* Province, city and suburb ids for the names stored on a PSAN. A name that is not in the lists stays unmatched (''). */
	public function areaIds($data)
	{
		$ids = ['province' => '', 'city' => '', 'suburb' => ''];
		$name = function ($key) use ($data) {
			return isset($data[$key]) && is_scalar($data[$key]) ? trim((string) $data[$key]) : '';
		};

		if ($name('province') === '') return $ids;
		$province = $this->db->select('id')->where('LOWER(name)', mb_strtolower($name('province')))->where('status', '1')->get('province')->row_array();
		if (!$province) return $ids;
		$ids['province'] = (string) $province['id'];

		if ($name('city') === '') return $ids;
		$city = $this->db->select('id')->where(['province_id' => (int) $province['id'], 'status' => '1'])->where('LOWER(name)', mb_strtolower($name('city')))->get('city')->row_array();
		if (!$city) return $ids;
		$ids['city'] = (string) $city['id'];

		if ($name('suburb') === '') return $ids;
		$suburb = $this->db->select('id')->where(['city_id' => (int) $city['id'], 'status' => '1'])->where('LOWER(name)', mb_strtolower($name('suburb')))->get('suburb')->row_array();
		if ($suburb) $ids['suburb'] = (string) $suburb['id'];

		return $ids;
	}

	/* Everything the COC page shows for a linked PSAN: owner and address, observations with their earlier rectifications, overview */
	public function linkedDetail($psanid, $userid)
	{
		$psan = $this->issuedPsan($psanid, $userid);
		if (!$psan) return [];

		/* PSAN photos: image_library rows (plumber_psan). New ones are public files; older ones are served by the PSAN page. */
		$this->load->model('Image_library_model');
		$images = [];
		foreach ($this->Image_library_model->getList('all', ['reference_type' => 'plumber_psan', 'reference_id' => (int) $psanid, 'status' => ['1']]) as $image) {
			$public = strpos((string) $image['file_path'], 'assets/uploads/image_library/') === 0;
			$images[(int) $image['id']] = [
				'url' 	=> $public ? base_url() . $image['file_path'] : base_url() . 'plumber/psanstatement/index/photo/' . (int) $psanid . '/' . $image['file_name'],
				'name' 	=> $image['original_name'] != '' ? (string) $image['original_name'] : 'Photo'
			];
		}

		/* Observations: psan_observation rows of the PSAN (risk_severity / risk_type_classification are $config['riskseverity'] / ['risktype_classification'] keys) */
		$severities = $this->psanModel()->riskSeverities();
		$rectified 	= $this->rectifiedObservations($psanid);
		$observations = [];
		foreach ($this->psanModel()->getObservationList('all', ['psan_id' => (int) $psanid, 'user_id' => (int) $userid, 'status' => ['1']]) as $o) {
			$id 	= (string) $o['id'];
			$risk 	= $this->psanModel()->riskKeySlug($severities, $o['risk_severity']);
			$photos = [];
			foreach (array_filter(array_map('intval', explode(',', (string) $o['file']))) as $imageid) {
				if (isset($images[$imageid])) $photos[] = $images[$imageid];
			}
			$done 	= isset($rectified[$id]) ? $rectified[$id] : null;
			$item 	= trim((string) $o['findings']) !== '' ? trim($o['findings']) : trim((string) $o['statement_name']);

			$observations[] = [
				'id' 		=> $id,
				'item' 		=> $item,
				'area' 		=> '',
				'risk' 		=> $risk,
				'riskLabel' => ($risk !== '') ? $severities[$risk]['name'] : '',
				'finding' 	=> $item,
				'why' 		=> (string) $o['why'],
				'attention' => ($risk !== '') ? $severities[$risk]['attention'] : '',
				'action' 	=> (string) $o['listing_action'],
				'comments' 	=> (string) $o['comments'],
				'reference' => (string) $o['regulation'],
				'photos' 	=> $photos,
				'rectified' => $done ? ['cocId' => (int) $done['coc_id'], 'date' => !empty($done['completed_date']) ? date('d/m/Y', strtotime($done['completed_date'])) : ''] : null
			];
		}

		/* Owner and address straight from psan_log: the COC form fields have the same names as the psan_log columns */
		$owner = [];
		foreach (self::OWNER_FIELDS as $field) {
			$owner[$field] = trim((string) ($psan['pl_' . $field] ?? ''));
		}

		$pin = null;
		if (is_numeric($psan['pl_latitude']) && is_numeric($psan['pl_longitude']) && abs($psan['pl_latitude']) <= 90 && abs($psan['pl_longitude']) <= 180) {
			$pin = ['lat' => round((float) $psan['pl_latitude'], 7), 'lng' => round((float) $psan['pl_longitude'], 7)];
		}

		return [
			'id' 			=> (int) $psan['id'],
			'number' 		=> $this->psanNumber($psan['id'], $psan['allocation_date']),
			'reviewDate' 	=> $this->psanDate($psan['pl_assessment_date']),
			'ownerName' 	=> (string) $psan['pl_name'],
			'location' 		=> $this->psanModel()->location($psan),
			'overview' 		=> (string) ($psan['pl_overview'] ?? ''),
			'owner' 		=> $owner,
			'areaNames' 	=> ['province' => (string) ($psan['pl_province_name'] ?? ''), 'city' => (string) ($psan['pl_city_name'] ?? ''), 'suburb' => (string) ($psan['pl_suburb_name'] ?? '')],
			'areaIds' 		=> [
				'province' 	=> !empty($psan['pl_province']) ? (string) $psan['pl_province'] : '',
				'city' 		=> !empty($psan['pl_city']) ? (string) $psan['pl_city'] : '',
				'suburb' 	=> !empty($psan['pl_suburb']) ? (string) $psan['pl_suburb'] : ''
			],
			'pin' 			=> $pin,
			'observations' 	=> $observations,
			'viewUrl' 		=> base_url() . 'plumber/psanstatement/index/view/' . (int) $psan['id']
		];
	}

	/* What the Log COC page starts from */
	public function pageState($cocid, $userid)
	{
		$row 	= $this->get($cocid);
		$draft 	= (!empty($row['draft']) && is_array(json_decode($row['draft'], true))) ? json_decode($row['draft'], true) : [];
		$linked = (!empty($row) && $row['choice'] === 'linked' && !empty($row['psan_id'])) ? $this->linkedDetail($row['psan_id'], $userid) : [];

		$pending = [];
		if ($linked) {
			/* A tick for an observation rectified under another COC in the meantime no longer applies */
			$open = [];
			foreach ($linked['observations'] as $o) {
				if (!$o['rectified']) $open[$o['id']] = true;
			}
			$ticks 	= array_column($this->db->select('observation_id')->get_where('psan_rectification', ['coc_id' => (int) $cocid, 'psan_id' => (int) $row['psan_id'], 'status' => 0])->result_array(), 'observation_id');
			$pending = array_values(array_filter($ticks, function ($id) use ($open) { return isset($open[$id]); }));
		}

		return [
			'choice' 		=> (!empty($row) && $row['choice'] !== null) ? $row['choice'] : '',
			'psanId' 		=> $linked ? $linked['id'] : 0,
			'linked' 		=> $linked ? $linked : null,
			'linkMissing' 	=> (!empty($row) && $row['choice'] === 'linked' && !$linked),
			'rectified' 	=> $pending,
			'overview' 		=> (!empty($row) && $row['overview'] !== null) ? $row['overview'] : '',
			'overviewAck' 	=> !empty($row['overview_acknowledged']),
			'overviewFor' 	=> isset($draft['overviewFor']) && is_array($draft['overviewFor']) ? array_values($draft['overviewFor']) : null,
			'reason' 		=> (!empty($row) && $row['reason'] !== null) ? (string) $row['reason'] : '',
			'notice' 		=> !empty($row['own_notice_file']) ? ['name' => (string) $row['own_notice_name'], 'url' => base_url() . 'assets/uploads/plumber/' . (int) $userid . '/log/' . $row['own_notice_file']] : null,
			'logged' 		=> !empty($row['status']),
			'options' 		=> $this->issuedPsans($userid),
			'reasons' 		=> self::REASONS,
			/* New PSAN created with this COC: its draft, and the Add Observations choices */
			'newDraft' 		=> (isset($draft['newPsan']) && is_array($draft['newPsan']) && empty($row['status'])) ? $this->cleanNewDraft($cocid, $draft['newPsan']) : null,
			'newPsanId' 	=> (!empty($row) && $row['choice'] === 'new' && !empty($row['psan_id'])) ? (int) $row['psan_id'] : 0,
			'installationTypes' => $this->observationTypes($userid),
			/* Severity and risk type choices from the config, in config order */
			'severities' 	=> $this->riskList($this->psanModel()->riskSeverities()),
			'riskTypes' 	=> $this->riskList($this->psanModel()->riskTypes())
		];
	}

	/* A riskSeverities() / riskTypes() list for the page: [{slug, name, attention}] */
	private function riskList($list)
	{
		$result = [];
		foreach ($list as $slug => $entry) {
			$result[] = ['slug' => $slug, 'name' => $entry['name'], 'attention' => isset($entry['attention']) ? $entry['attention'] : ''];
		}
		return $result;
	}

	private function psanModel()
	{
		$this->load->model('Psan_Model');
		return $this->Psan_Model;
	}

	/* ---------- New PSAN created with the COC ----------
	 * The draft has the same shape as psan_log.draft (reviewDate, comments, observations, overview ...), but observation
	 * photos are ids of this COC's Installation photo gallery (image_library, plumber_coc). Owner, address and pin come
	 * from the COC itself when the PSAN is issued. */

	/* Active gallery photos of this COC, keyed by image_library id */
	private function cocGallery($cocid)
	{
		$this->load->model('Image_library_model');
		$rows = $this->Image_library_model->getList('all', ['reference_type' => 'plumber_coc', 'reference_id' => (int) $cocid, 'status' => ['1']]);
		$gallery = [];
		foreach ($rows as $row) {
			if (strpos((string) $row['mime_type'], 'image/') === 0) $gallery[(string) $row['id']] = $row;
		}
		return $gallery;
	}

	/* Keeps only what the editor may store. Photo ids must be photos in this COC's gallery. */
	public function cleanNewDraft($cocid, $draft)
	{
		if (!is_array($draft)) return null;

		$text = function ($value, $max, $trim = true) {
			if (!is_scalar($value)) return '';
			$value = (string) $value;
			return mb_substr($trim ? trim($value) : $value, 0, $max);
		};
		$get = function ($key) use ($draft) { return isset($draft[$key]) ? $draft[$key] : ''; };

		$date 	= $text($get('reviewDate'), 10);
		$valid 	= preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
		$clean 	= [
			'reviewDate' 		=> $valid ? $date : '',
			'comments' 			=> $text($get('comments'), 4000, false),
			'overview' 			=> $text($get('overview'), 20000, false),
			'overviewRevision' 	=> $text($get('overviewRevision'), 600000, false),
			'overviewAcknowledgedRevision' => $text($get('overviewAcknowledgedRevision'), 600000, false),
			'overviewEdited' 		=> ($get('overviewEdited') === true),
			'overviewAcknowledged' 	=> ($get('overviewAcknowledged') === true),
			'observations' 		=> []
		];

		$gallery = $this->cocGallery($cocid);
		foreach (array_slice(isset($draft['observations']) && is_array($draft['observations']) ? $draft['observations'] : [], 0, 200) as $o) {
			if (!is_array($o) || empty($o['id']) || !is_string($o['id']) || !preg_match('/^[A-Za-z0-9_\-]{1,80}$/', $o['id'])) continue;
			$images = [];
			foreach ((isset($o['images']) && is_array($o['images'])) ? $o['images'] : [] as $id) {
				if (is_scalar($id) && isset($gallery[(string) $id]) && !in_array((string) $id, $images, true)) $images[] = (string) $id;
			}
			$o['images'] = array_slice($images, 0, 3);
			$clean['observations'][] = $o;
		}

		return (strlen(json_encode($clean)) > 1500000) ? null : $clean;
	}

	/* What must be true before the new PSAN can be issued with the COC */
	private function newDraftErrors($draft, $userid)
	{
		if (!$draft) return ['Complete the new PSAN under Existing plumbing conditions.'];
		if ($draft['reviewDate'] === '') return ['Enter the PSAN assessment date.'];
		if (!$draft['observations']) return ['Add at least one PSAN observation.'];
		$severities = $this->psanModel()->riskSeverities();
		$locked 	= array_filter(array_column($this->observationTypes($userid), 'missing', 'id'), 'strlen');
		foreach ($draft['observations'] as $o) {
			$risk = isset($o['risk']) && is_scalar($o['risk']) ? (string) $o['risk'] : '';
			if (empty($o['codes']) || empty($o['issueArea']) || !isset($severities[$risk])) return ['Complete the installation, issue area and severity for each PSAN observation.'];
			if (empty($o['images'])) return ['Add at least one supporting photo to every PSAN observation.'];
			/* 19-11-2026: Solar / Heat Pump observations need the plumber's matching specialisation */
			$listing = (isset($o['listingId']) && ctype_digit((string) $o['listingId'])) ? $this->db->select('installationtype')->get_where('psan_listing', ['id' => (int) $o['listingId']])->row_array() : [];
			$codes 	 = array_values((array) $o['codes']);
			$type 	 = !empty($listing['installationtype']) ? (string) $listing['installationtype'] : (is_scalar($codes[0]) ? (string) $codes[0] : '');
			if (isset($locked[$type])) return ['A PSAN observation uses an installation type that requires the ' . $locked[$type] . ' specialisation on your registration. Remove it to continue.'];
		}
		if (trim($draft['overview']) === '') return ['Generate the PSAN assessment overview.'];
		if (!$draft['overviewAcknowledged']) return ['Read and acknowledge the PSAN assessment overview.'];
		return [];
	}

	/* Area names for the ids stored on the COC (the PSAN keeps names) */
	private function areaNames($province, $city, $suburb)
	{
		$name = function ($table, $id) {
			$row = ((int) $id > 0) ? $this->db->select('name')->get_where($table, ['id' => (int) $id])->row_array() : null;
			return $row ? trim($row['name']) : '';
		};
		return ['province' => $name('province', $province), 'city' => $name('city', $city), 'suburb' => $name('suburb', $suburb)];
	}

	/* 16-11-2026: gives the plumber 1 free PSAN, available to use (psan_status 4, like a purchase, but is_free = 1 and no invoice).
	 * Same numbering as a purchase: a free pre-generated stock row first, otherwise the next number.
	 * Runs inside the caller's transaction. Returns the PSAN id, or false. */
	private function allocateFreePsan($userid, $datetime)
	{
		$stock 	= ['user_id' => (int) $userid, 'psan_status' => '4', 'psan_orders_status' => null, 'is_free' => 1, 'inv_id' => 0, 'allocation_date' => $datetime];
		$free 	= $this->db->query("SELECT id FROM psan_stock_management WHERE user_id = 0 AND psan_status = '1' ORDER BY id ASC LIMIT 1 FOR UPDATE")->row_array();

		if ($free) {
			$psanid = (int) $free['id'];
			$this->db->where(['id' => $psanid, 'user_id' => 0, 'psan_status' => '1'])->update('psan_stock_management', $stock);
			if ($this->db->affected_rows() != 1) return false;
		} else {
			$last 	= $this->db->query('SELECT id FROM psan_stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE')->row_array();
			$psanid = ((int) (isset($last['id']) ? $last['id'] : 0)) + 1;
			$this->db->insert('psan_stock_management', $stock + ['id' => $psanid, 'notification' => 0, 'purchased_at' => $datetime]);
			$this->db->insert('psan_stock_log', ['user_id' => (int) $userid, 'stock' => 1, 'range_start' => $psanid, 'range_end' => $psanid, 'datetime' => $datetime]);
		}

		return $psanid;
	}

	/* Issues the free PSAN for a COC that has just been logged. Same numbering as a purchase: a free pre-generated stock
	 * row first, otherwise the next number. Returns the PSAN id, or false (nothing is kept). */
	private function issueNewPsan($cocid, $userid, $draft)
	{
		$coc = $this->db->get_where('coc_log', ['coc_id' => (int) $cocid])->row_array();
		if (!$coc || !$draft) return false;

		$gallery 	= $this->cocGallery($cocid);
		$datetime 	= date('Y-m-d H:i:s');
		$psanModel 	= $this->psanModel();
		$copied 	= [];

		$this->db->trans_begin();

		/* One PSAN per COC, even if two requests finish the log at the same time */
		$lock = $this->db->query('SELECT id, status FROM coc_psan WHERE coc_id = ? FOR UPDATE', [(int) $cocid])->row_array();
		if (!$lock || !empty($lock['status'])) {
			$this->db->trans_rollback();
			return false;
		}

		$free = $this->db->query("SELECT id FROM psan_stock_management WHERE user_id = 0 AND psan_status = '1' ORDER BY id ASC LIMIT 1 FOR UPDATE")->row_array();
		$stock = ['user_id' => (int) $userid, 'psan_status' => '2', 'psan_orders_status' => null, 'is_free' => 1, 'inv_id' => 0, 'allocation_date' => $datetime];
		if ($free) {
			$psanid = (int) $free['id'];
			$this->db->where(['id' => $psanid, 'user_id' => 0, 'psan_status' => '1'])->update('psan_stock_management', $stock);
			if ($this->db->affected_rows() != 1) {
				$this->db->trans_rollback();
				return false;
			}
		} else {
			$last 	= $this->db->query('SELECT id FROM psan_stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE')->row_array();
			$psanid = ((int) (isset($last['id']) ? $last['id'] : 0)) + 1;
			$this->db->insert('psan_stock_management', $stock + ['id' => $psanid, 'notification' => 0, 'purchased_at' => $datetime]);
			$this->db->insert('psan_stock_log', ['user_id' => (int) $userid, 'stock' => 1, 'range_start' => $psanid, 'range_end' => $psanid, 'datetime' => $datetime]);
		}

		/* The observation photos are copied from the COC gallery into the PSAN's image library (assets/uploads/image_library/plumber_psan/) */
		$this->load->model('Image_library_model');
		$directory 	= 'assets/uploads/image_library/plumber_psan/';
		$types 		= ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
		$libraryIds = [];
		if (!is_dir(FCPATH . $directory)) @mkdir(FCPATH . $directory, 0755, true);
		foreach ($draft['observations'] as $o) {
			foreach ($o['images'] as $galleryId) {
				if (isset($libraryIds[$galleryId]) || !isset($gallery[$galleryId])) continue;
				$row 	= $gallery[$galleryId];
				$source = FCPATH . $row['file_path'];
				if (!isset($types[$row['mime_type']]) || !is_file($source)) continue;

				$file = 'psan_' . (int) $psanid . '_' . bin2hex(random_bytes(8)) . '.' . $types[$row['mime_type']];
				if (!copy($source, FCPATH . $directory . $file)) continue;
				$copied[] = FCPATH . $directory . $file;

				$libraryId = $this->Image_library_model->action([
					'reference_type' 	=> 'plumber_psan',
					'reference_id' 		=> (int) $psanid,
					'file_name' 		=> $file,
					'original_name' 	=> $row['original_name'] !== '' ? $row['original_name'] : 'Photo',
					'file_path' 		=> $directory . $file,
					'mime_type' 		=> $row['mime_type'],
					'file_size' 		=> filesize(FCPATH . $directory . $file),
					'status' 			=> 1
				]);
				if ($libraryId) $libraryIds[$galleryId] = (int) $libraryId;
			}
		}

		/* psan_log: owner, address and pin come from the COC; the assessment date, comments and overview from the New PSAN editor */
		$validpin = is_numeric($coc['latitude']) && is_numeric($coc['longitude']) && abs($coc['latitude']) <= 90 && abs($coc['longitude']) <= 180;
		$this->db->insert('psan_log', [
			'psan_id' 				=> $psanid,
			'user_id' 				=> (int) $userid,
			'log_date' 				=> $datetime,
			'assessment_date' 		=> $draft['reviewDate'],
			'name' 					=> (string) $coc['name'],
			'address' 				=> (string) $coc['address'],
			'street' 				=> (string) $coc['street'],
			'number' 				=> (string) $coc['number'],
			'province' 				=> (int) $coc['province'],
			'city' 					=> (int) $coc['city'],
			'suburb' 				=> (int) $coc['suburb'],
			'latitude' 				=> $validpin ? $coc['latitude'] : null,
			'longitude' 			=> $validpin ? $coc['longitude'] : null,
			'contact_no' 			=> (string) $coc['contact_no'],
			'alternate_no' 			=> (string) $coc['alternate_no'],
			'email' 				=> (string) $coc['email'],
			'file1' 				=> '',
			'file2' 				=> '',
			'agreement' 			=> '1',
			'comments' 				=> $draft['comments'],
			'overview' 				=> $draft['overview'],
			'overview_acknowledged' => '1',
			'status' 				=> '0',
			'device_type' 			=> '1',
			'created_at' 			=> $datetime,
			'created_by' 			=> (int) $userid,
			'updated_at' 			=> $datetime,
			'updated_by' 			=> (int) $userid
		]);

		/* psan_observation rows: observation_id = psan_listing.id, statement = report_statements.id, file = image library ids */
		/* Severity and risk type are stored as their config keys; newDraftErrors() already required a valid severity */
		$severities = $psanModel->riskSeverities();
		$risktypes 	= $psanModel->riskTypes();
		foreach ($draft['observations'] as $o) {
			$text 		= function ($key) use ($o) { return isset($o[$key]) && is_scalar($o[$key]) ? trim((string) $o[$key]) : ''; };
			$listing 	= (isset($o['listingId']) && ctype_digit((string) $o['listingId'])) ? $this->db->get_where('psan_listing', ['id' => (int) $o['listingId']])->row_array() : [];
			/* 18-11-2026: the listing's own type first, a draft saved earlier can still hold the old installation type id */
			$type 		= !empty($listing['installationtype']) ? (int) $listing['installationtype'] : ((isset($o['codes'][0]) && ctype_digit((string) $o['codes'][0])) ? (int) $o['codes'][0] : 0);
			$images 	= array_values(array_filter(array_map(function ($id) use ($libraryIds) { return isset($libraryIds[$id]) ? $libraryIds[$id] : null; }, $o['images'])));
			$chosen 	= array_values(array_intersect(isset($o['riskTypes']) ? (array) $o['riskTypes'] : [], array_keys($risktypes)));
			$risktype 	= $chosen ? (int) $risktypes[$chosen[0]]['key'] : null;

			$psanModel->actionObservation([
				'userid' 			=> (int) $userid,
				'psanid' 			=> (int) $psanid,
				'installationtype' 	=> $type,
				'subtype' 			=> (int) ($listing['subtype'] ?? 0),
				'observation_id' 	=> (int) ($listing['id'] ?? 0),
				'reference' 		=> mb_substr($text('reference'), 0, 255),
				'comments' 			=> mb_substr($text('comments'), 0, 500),
				'images' 			=> $images,
				'observation' 		=> $text('finding') !== '' ? $text('finding') : $text('assessmentItem'),
				'why' 				=> $text('why'),
				'risktype' 			=> $risktype,
				'severity' 			=> isset($severities[$text('risk')]) ? (int) $severities[$text('risk')]['key'] : null,
				'status' 			=> 1
			]);
		}
		$this->db->update('coc_psan', ['psan_id' => $psanid, 'status' => 1, 'logged_at' => $datetime, 'updated_at' => $datetime, 'updated_by' => (int) $userid], ['id' => $lock['id']]);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			foreach ($copied as $file) @unlink($file);
			return false;
		}
		$this->db->trans_commit();
		return $psanid;
	}

	/* ---------- Read-only views (Part C) ---------- */

	/* What a logged COC shows under Existing plumbing conditions, for the plumber and for admin/company/auditor pages.
	 * Works from the COC's own row, so it does not depend on who is viewing. [] when the COC has no PSAN choice. */
	public function summary($cocid)
	{
		$row = $this->get($cocid);
		if (!$row || $row['choice'] === null || $row['choice'] === '') return [];

		$userid 	= (int) $row['user_id'];
		$summary 	= ['choice' => $row['choice'], 'logged' => !empty($row['status'])];

		if ($row['choice'] === 'none') {
			$summary['reason'] = isset(self::REASONS[(string) $row['reason']]) ? self::REASONS[(string) $row['reason']] : '';
			$summary['notice'] = !empty($row['own_notice_file']) ? ['name' => (string) $row['own_notice_name'], 'url' => base_url() . 'assets/uploads/plumber/' . $userid . '/log/' . $row['own_notice_file']] : null;
			return $summary;
		}

		$psan = !empty($row['psan_id']) ? $this->db->select('psm.id, psm.allocation_date, psm.is_free, pl.assessment_date')
			->from('psan_stock_management psm')->join('psan_log pl', 'pl.psan_id = psm.id AND pl.user_id = psm.user_id', 'left')
			->where(['psm.id' => (int) $row['psan_id'], 'psm.user_id' => $userid])->get()->row_array() : [];

		if ($row['choice'] === 'new' && !$psan) {
			/* Not issued yet: the COC is still a draft, or its log has not finished the PSAN step */
			$draft = (!empty($row['draft']) && is_array(json_decode($row['draft'], true))) ? json_decode($row['draft'], true) : [];
			$summary['pending'] 		= true;
			$summary['observations'] 	= isset($draft['newPsan']['observations']) && is_array($draft['newPsan']['observations']) ? count($draft['newPsan']['observations']) : 0;
			return $summary;
		}
		if (!$psan) return $summary + ['missing' => true];

		/* The PSAN's psan_observation rows, by id (the id rectifications refer to) */
		$severities = $this->psanModel()->riskSeverities();
		$items 		= [];
		foreach ($this->psanModel()->getObservationList('all', ['psan_id' => (int) $psan['id'], 'user_id' => $userid, 'status' => ['1']]) as $o) {
			$risk = $this->psanModel()->riskKeySlug($severities, $o['risk_severity']);
			$items[(string) $o['id']] = [
				'item' => trim((string) $o['findings']) !== '' ? trim($o['findings']) : (trim((string) $o['statement_name']) !== '' ? trim($o['statement_name']) : 'Observation'),
				'risk' => ($risk !== '') ? $severities[$risk]['name'] : ''
			];
		}

		$summary['psan'] = [
			'id' 			=> (int) $psan['id'],
			'number' 		=> $this->psanNumber($psan['id'], $psan['allocation_date']),
			'assessed' 		=> $this->psanDate($psan['assessment_date']),
			'observations' 	=> count($items),
			'free' 			=> !empty($psan['is_free']),
			/* The issued PSAN PDF is stored (Psan_Model::reportPdf) */
			'pdf' 			=> is_file($this->psanModel()->reportFile($userid, $psan['id']))
		];

		if ($row['choice'] === 'linked') {
			$rows = $this->db->select('observation_id, status, completed_date')->order_by('id')->get_where('psan_rectification', ['coc_id' => (int) $cocid, 'psan_id' => (int) $psan['id']])->result_array();
			$summary['rectified'] = [];
			foreach ($rows as $rect) {
				if (!$summary['logged'] && $rect['status'] != 0) continue;
				$summary['rectified'][] = [
					'item' 	=> isset($items[$rect['observation_id']]) ? $items[$rect['observation_id']]['item'] : 'Observation',
					'risk' 	=> isset($items[$rect['observation_id']]) ? $items[$rect['observation_id']]['risk'] : '',
					'date' 	=> !empty($rect['completed_date']) ? date('d/m/Y', strtotime($rect['completed_date'])) : ''
				];
			}
			$summary['overview'] = $row['overview'] !== null ? (string) $row['overview'] : '';
		}

		return $summary;
	}

	/* For the PSAN page: rectifications recorded under logged COCs, by observation id, and the updated overviews */
	public function psanHistory($psanid)
	{
		$history = ['rectifications' => [], 'overviews' => []];

		$rows = $this->db->select('observation_id, coc_id, completed_date')->order_by('id')->get_where('psan_rectification', ['psan_id' => (int) $psanid, 'status' => 1])->result_array();
		foreach ($rows as $row) {
			$history['rectifications'][$row['observation_id']][] = ['cocId' => (int) $row['coc_id'], 'date' => !empty($row['completed_date']) ? date('d/m/Y', strtotime($row['completed_date'])) : ''];
		}

		$rows = $this->db->select('coc_id, overview, logged_at')->order_by('logged_at')->get_where('coc_psan', ['psan_id' => (int) $psanid, 'choice' => 'linked', 'status' => 1])->result_array();
		foreach ($rows as $row) {
			if (trim((string) $row['overview']) === '') continue;
			$history['overviews'][] = ['cocId' => (int) $row['coc_id'], 'date' => !empty($row['logged_at']) ? date('d/m/Y', strtotime($row['logged_at'])) : '', 'text' => (string) $row['overview']];
		}

		return $history;
	}

	/* Creates or updates the COC's row */
	private function upsert($cocid, $userid, $fields)
	{
		$datetime 	= date('Y-m-d H:i:s');
		$fields 	= $fields + ['updated_at' => $datetime, 'updated_by' => (int) $userid];
		$row 		= $this->get($cocid);

		if ($row) {
			$this->db->update('coc_psan', $fields, ['id' => $row['id']]);
		} else {
			$this->db->insert('coc_psan', $fields + ['coc_id' => (int) $cocid, 'user_id' => (int) $userid, 'created_at' => $datetime, 'created_by' => (int) $userid]);
		}
	}

	/* Links an issued PSAN to a draft COC and copies the PSAN's photos into the COC's Installation photo gallery */
	public function link($cocid, $userid, $psanid)
	{
		$detail = $this->linkedDetail($psanid, $userid);
		if (!$detail) return false;

		$row = $this->get($cocid);
		if ($row && !empty($row['status'])) return false;

		$this->db->trans_begin();
		/* Ticks made against another PSAN no longer apply */
		$this->db->delete('psan_rectification', ['coc_id' => (int) $cocid, 'status' => 0]);
		$this->upsert($cocid, $userid, ['choice' => 'linked', 'psan_id' => (int) $psanid, 'reason' => null, 'overview' => null, 'overview_acknowledged' => 0, 'draft' => null]);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		}
		$this->db->trans_commit();

		$this->copyPhotos($cocid, $userid, $psanid);

		return $detail;
	}

	/* Copies each photo once. A copy the plumber deleted from the gallery is not added again. */
	private function copyPhotos($cocid, $userid, $psanid)
	{
		$this->load->model('Image_library_model');
		$rows 		= $this->Image_library_model->getList('all', ['reference_type' => 'plumber_psan', 'reference_id' => (int) $psanid, 'status' => ['1']]);
		$known 		= array_column($this->Image_library_model->getList('all', ['reference_type' => 'plumber_coc', 'reference_id' => (int) $cocid, 'status' => ['0', '1']]), 'file_name');
		$directory 	= 'assets/uploads/plumber/' . (int) $userid . '/log/';
		$copied 	= 0;

		if (!$rows) return 0;
		if (!is_dir(FCPATH . $directory) && !mkdir(FCPATH . $directory, 0755, true)) return 0;

		foreach ($rows as $row) {
			/* file_path: image_library/plumber_psan/ for new photos, psan_photos/<user>/<psan>/ for older ones */
			$source = FCPATH . (string) $row['file_path'];
			if ((string) $row['file_path'] === '' || !preg_match('/\.(jpg|jpeg|png|webp)$/i', $row['file_name']) || !is_file($source)) continue;

			$fileName = (strpos($row['file_name'], 'psan') === 0 ? '' : 'psan' . (int) $psanid . '_') . basename($row['file_name']);
			if (in_array($fileName, $known)) continue;
			if (!is_file(FCPATH . $directory . $fileName) && !copy($source, FCPATH . $directory . $fileName)) continue;

			$this->Image_library_model->action([
				'reference_type' 	=> 'plumber_coc',
				'reference_id' 		=> (int) $cocid,
				'file_name' 		=> $fileName,
				'original_name' 	=> $row['original_name'] !== '' ? $row['original_name'] : 'PSAN photo',
				'file_path' 		=> $directory . $fileName,
				'mime_type' 		=> $row['mime_type'],
				'file_size' 		=> $row['file_size'],
				'status' 			=> 1
			]);
			$copied++;
		}
		return $copied;
	}

	/* Unlinks the PSAN. Owner details, address and copied photos stay on the COC for the plumber to change. */
	public function unlink($cocid, $userid)
	{
		$row = $this->get($cocid);
		if (!$row) return true;
		if (!empty($row['status'])) return false;

		$this->db->trans_begin();
		$this->db->delete('psan_rectification', ['coc_id' => (int) $cocid, 'status' => 0]);
		$this->upsert($cocid, $userid, ['choice' => null, 'psan_id' => null, 'overview' => null, 'overview_acknowledged' => 0, 'draft' => null]);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		}
		$this->db->trans_commit();
		return true;
	}

	/* Own assessment notice: file name in the plumber's log folder */
	public function setNotice($cocid, $userid, $file, $name)
	{
		$row = $this->get($cocid);
		if ($row && !empty($row['status'])) return false;
		$this->upsert($cocid, $userid, ['own_notice_file' => $file, 'own_notice_name' => $file === null ? null : mb_substr($name, 0, 255)]);
		return true;
	}

	/* ---------- Saving with the COC form ---------- */

	/* The PSAN fields posted with the COC form, cleaned */
	public function fromPost($post, $cocid = 0)
	{
		$ids = [];
		foreach ((isset($post['psan_rectified']) && is_array($post['psan_rectified'])) ? $post['psan_rectified'] : [] as $id) {
			if (is_string($id) && preg_match('/^[A-Za-z0-9_\-]{1,80}$/', $id)) $ids[$id] = $id;
		}
		$ids = array_values($ids);
		sort($ids);

		$for = [];
		foreach (explode(',', isset($post['psan_overview_for']) && is_string($post['psan_overview_for']) ? $post['psan_overview_for'] : '') as $id) {
			if (preg_match('/^[A-Za-z0-9_\-]{1,80}$/', $id)) $for[$id] = $id;
		}
		$for = array_values($for);
		sort($for);

		$choice = isset($post['psan_choice']) && in_array($post['psan_choice'], ['none', 'new'], true) ? $post['psan_choice'] : '';
		$newDraft = null;
		if ($choice === 'new' && isset($post['psan_new_draft']) && is_string($post['psan_new_draft']) && strlen($post['psan_new_draft']) <= 2000000) {
			$newDraft = $this->cleanNewDraft($cocid, json_decode($post['psan_new_draft'], true));
		}
		$reason = isset($post['psan_reason']) && is_string($post['psan_reason']) && isset(self::REASONS[$post['psan_reason']]) ? $post['psan_reason'] : '';

		return [
			'choice' 		=> $choice,
			'reason' 		=> $reason,
			'rectified' 	=> $ids,
			'overview' 		=> isset($post['psan_overview']) && is_string($post['psan_overview']) ? mb_substr(str_replace("\r\n", "\n", $post['psan_overview']), 0, 20000) : '',
			'overviewFor' 	=> isset($post['psan_overview_for']) ? $for : null,
			'overviewAck' 	=> isset($post['psan_overview_ack']) && $post['psan_overview_ack'] === '1',
			'newDraft' 		=> $newDraft
		];
	}

	/* While a PSAN is linked the owner and address come from the PSAN, whatever the browser sent */
	public function applyLinkedOwner($cocid, $userid, $requestData)
	{
		$row = $this->get($cocid);
		if (!$row || $row['choice'] !== 'linked' || empty($row['psan_id'])) return $requestData;

		$detail = $this->linkedDetail($row['psan_id'], $userid);
		if (!$detail) return $requestData;

		foreach ($detail['owner'] as $field => $value) $requestData[$field] = $value;
		foreach ($detail['areaIds'] as $field => $value) {
			if ($value !== '') $requestData[$field] = $value;
		}
		if ($detail['pin']) {
			$requestData['latitude'] 	= $detail['pin']['lat'];
			$requestData['longitude'] 	= $detail['pin']['lng'];
		}
		return $requestData;
	}

	/* Why the COC cannot be logged yet because of the PSAN section ([] when it can) */
	public function logErrors($cocid, $userid, $section)
	{
		$row = $this->get($cocid);

		if ($row && $row['choice'] === 'linked') {
			$detail = !empty($row['psan_id']) ? $this->linkedDetail($row['psan_id'], $userid) : [];
			if (!$detail) return ['The linked PSAN is no longer available. Unlink it and choose again.'];

			$open = [];
			foreach ($detail['observations'] as $o) {
				if (!$o['rectified']) $open[$o['id']] = true;
			}
			foreach ($section['rectified'] as $id) {
				if (!isset($open[$id])) return ['An observation you ticked is already rectified under another COC. Untick it and try again.'];
			}
			if ($section['rectified']) {
				if (trim($section['overview']) === '') return ['Generate the updated PSAN assessment overview.'];
				if ($section['overviewFor'] !== $section['rectified']) return ['Regenerate the PSAN overview after changing the rectified observations.'];
				if (!$section['overviewAck']) return ['Read and acknowledge the updated PSAN assessment overview.'];
			}
			return [];
		}

		if ($section['choice'] === 'new') return $this->newDraftErrors($section['newDraft'], $userid);
		if ($section['choice'] !== 'none') return ['Complete the Existing plumbing conditions section.'];
		if ($section['reason'] === '') return ['Select a reason for not issuing a PSAN.'];
		if ($section['reason'] === self::REASON_OWN_NOTICE && empty($row['own_notice_file'])) return ['Upload the assessment notice you issued.'];
		return [];
	}

	/* Saves the section with the COC draft (or just before the log is finalised) */
	public function saveSection($cocid, $userid, $section)
	{
		$row = $this->get($cocid);
		if ($row && !empty($row['status'])) return false;

		$this->db->trans_begin();

		if ($row && $row['choice'] === 'linked' && !empty($row['psan_id'])) {
			$psanid = (int) $row['psan_id'];
			$open 	= [];
			foreach (($this->linkedDetail($psanid, $userid)['observations'] ?? []) as $o) {
				if (!$o['rectified']) $open[$o['id']] = true;
			}

			$this->db->delete('psan_rectification', ['coc_id' => (int) $cocid, 'status' => 0]);
			$datetime = date('Y-m-d H:i:s');
			foreach ($section['rectified'] as $id) {
				if (!isset($open[$id])) continue;
				$this->db->insert('psan_rectification', ['psan_id' => $psanid, 'observation_id' => $id, 'coc_id' => (int) $cocid, 'user_id' => (int) $userid, 'status' => 0,
					'created_at' => $datetime, 'created_by' => (int) $userid, 'updated_at' => $datetime, 'updated_by' => (int) $userid]);
			}

			$this->upsert($cocid, $userid, [
				'overview' 				=> $section['overview'] !== '' ? $section['overview'] : null,
				'overview_acknowledged' => $section['overviewAck'] ? 1 : 0,
				'draft' 				=> json_encode(['overviewFor' => $section['overviewFor'] !== null ? $section['overviewFor'] : []])
			]);
		} else {
			$fields = ['choice' => $section['choice'] !== '' ? $section['choice'] : null, 'reason' => $section['reason'] !== '' ? (int) $section['reason'] : null];
			/* The new PSAN draft is kept when the plumber switches to "No", so switching back does not lose it */
			if ($section['choice'] === 'new' && $section['newDraft'] !== null) $fields['draft'] = json_encode(['newPsan' => $section['newDraft']], JSON_UNESCAPED_UNICODE);
			/* The uploaded notice only belongs with the "own notice" reason */
			if ($section['choice'] === 'none' && $section['reason'] !== self::REASON_OWN_NOTICE) $fields += ['own_notice_file' => null, 'own_notice_name' => null];
			$this->upsert($cocid, $userid, $fields);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		}
		$this->db->trans_commit();
		return true;
	}

	/* After the COC is logged: the ticks become rectifications and the section is locked. Safe to run again. */
	public function finalize($cocid, $userid)
	{
		$row = $this->get($cocid);
		if (!$row || !empty($row['status'])) return true;

		$coc = $this->db->select('sm.coc_status, cl.completion_date, cl.installation_detail')
			->from('stock_management sm')->join('coc_log cl', 'cl.coc_id = sm.id', 'left')
			->where(['sm.id' => (int) $cocid, 'sm.user_id' => (int) $userid])->get()->row_array();
		if (!$coc || $coc['coc_status'] != '2') return false;

		$datetime 	= date('Y-m-d H:i:s');
		$completed 	= (!empty($coc['completion_date']) && $coc['completion_date'] != '1970-01-01') ? $coc['completion_date'] : null;
		$notes 		= trim((string) $coc['installation_detail']) !== '' ? trim((string) $coc['installation_detail']) : 'Rectified under this COC.';

		/* New PSAN: issued now, in its own transaction, which also locks this row */
		if ($row['choice'] === 'new') {
			$draft 	= (!empty($row['draft']) && is_array(json_decode($row['draft'], true))) ? json_decode($row['draft'], true) : [];
			$psanid = $this->issueNewPsan($cocid, $userid, isset($draft['newPsan']) ? $this->cleanNewDraft($cocid, $draft['newPsan']) : null);
			if ($psanid === false) return false;

			/* PDF like Issue PSAN (psanstatement issue); if it fails here, psanstatement report() makes it when it is first opened */
			$psan = $this->psanModel()->getPSANList('row', ['id' => (int) $psanid, 'user_id' => (int) $userid]);
			if (!$psan || !$this->psanModel()->reportPdf($psan, $userid)) log_message('error', 'PSAN PDF generation failed on COC log. PSAN ID: ' . $psanid . ', COC ID: ' . $cocid . ', Plumber ID: ' . $userid);
			return true;
		}

		$this->db->trans_begin();
		$fields = ['status' => 1, 'logged_at' => $datetime, 'updated_at' => $datetime, 'updated_by' => (int) $userid];

		/* Finished once only, even if two requests finish the log at the same time */
		$lock = $this->db->query('SELECT status FROM coc_psan WHERE id = ? FOR UPDATE', [(int) $row['id']])->row_array();
		if (!$lock || !empty($lock['status'])) {
			$this->db->trans_rollback();
			return true;
		}

		if ($row['choice'] === 'linked' && !empty($row['psan_id'])) {
			/* 16-11-2026 (client): each COC includes 1 free PSAN. Linking an existing PSAN does not use it, so the plumber
			   gets 1 free PSAN to use later (available, like a purchased one). Creating a new PSAN uses it (issueNewPsan);
			   choosing No PSAN forfeits it. */
			if (!$this->allocateFreePsan($userid, $datetime)) {
				$this->db->trans_rollback();
				return false;
			}

			/* An observation rectified under another COC in the meantime keeps that earlier record */
			$this->db->query('SELECT id FROM psan_rectification WHERE psan_id = ? FOR UPDATE', [(int) $row['psan_id']]);
			$taken = array_keys($this->rectifiedObservations($row['psan_id']));
			if ($taken) {
				$this->db->where(['coc_id' => (int) $cocid, 'status' => 0])->where_in('observation_id', $taken)->delete('psan_rectification');
			}
			$this->db->update('psan_rectification', ['status' => 1, 'completed_date' => $completed, 'notes' => $notes, 'updated_at' => $datetime, 'updated_by' => (int) $userid], ['coc_id' => (int) $cocid, 'status' => 0]);

			if ($row['overview'] !== null) {
				$fields['overview'] = str_replace('Rectified under this COC (effective when logged)', 'Rectified under COC ' . (int) $cocid, $row['overview']);
			}
		}
		$this->db->update('coc_psan', $fields, ['id' => $row['id']]);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		}
		$this->db->trans_commit();
		return true;
	}
}
