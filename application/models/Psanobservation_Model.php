<?php

class Psanobservation_Model extends CC_Model
{
	public function getList($type, $requestdata = [])
	{
		$this->db->select('t1.*, t2.name, t3.name insname');
		$this->db->from('psan_observation t1');
		$this->db->join('installationsubtype t2', 't2.installationtype_id = t1.installation_id AND t2.id = t1.subtype_id AND t2.status != "2"', 'left');
		$this->db->join('installationtype t3', 't3.id = t1.installation_id AND t3.status != "2"', 'left');

		if (isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);
		if (isset($requestdata['installationtypeid'])) $this->db->where('t1.installation_id', $requestdata['installationtypeid']);
		if (isset($requestdata['installation_id'])) $this->db->where('t1.installation_id', $requestdata['installation_id']);
		if (isset($requestdata['subtypeid'])) $this->db->where('t1.subtype_id', $requestdata['subtypeid']);
		if (isset($requestdata['subtype_id'])) $this->db->where('t1.subtype_id', $requestdata['subtype_id']);
		if (isset($requestdata['statementid'])) $this->db->where('t1.statement', $requestdata['statementid']);
		if (isset($requestdata['statement'])) $this->db->where('t1.statement', $requestdata['statement']);
		if (isset($requestdata['reference'])) $this->db->where('t1.regulation', $requestdata['reference']);
		
		if (isset($requestdata['status'])) {
			if (is_array($requestdata['status'])) {
				$this->db->where_in('t1.status', $requestdata['status']);
			} else {
				$this->db->where('t1.status', $requestdata['status']);
			}
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
			$column = ['t1.id', 't3.name', 't2.name', 't1.findings', 't1.psc_risk_score', 't1.status'];
			if (isset($column[$requestdata['order']['0']['column']])) {
				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		} else {
			$this->db->order_by('t1.id', 'DESC');
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = strtolower(trim($requestdata['search']['value']));
			$this->db->group_start();
			$this->db->like('t3.name', $searchvalue);
			$this->db->or_like('t2.name', $searchvalue);
			$this->db->or_like('t1.findings', $searchvalue);
			$this->db->or_like('t1.regulation', $searchvalue);
			$this->db->or_like('t1.risk_type_classification', $searchvalue);
			$this->db->or_like('t1.risk_severity', $searchvalue);
			$this->db->or_like('t1.psc_risk_score', $searchvalue);
			$this->db->group_end();
		}

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') $result = $query->result_array();
			elseif ($type == 'row') $result = $query->row_array();
		}

		return $result;
	}

	public function action($data)
	{
		$this->db->trans_begin();

		$userid   = $this->getUserID();
		$id       = isset($data['id']) ? $data['id'] : '';
		$datetime = date('Y-m-d H:i:s');

		$request = [
			'updated_at' => $datetime,
			'updated_by' => $userid
		];

		if (isset($data['installation'])) $request['installation_id'] = $data['installation'];
		if (isset($data['installation_id'])) $request['installation_id'] = $data['installation_id'];
		if (isset($data['subtype'])) $request['subtype_id'] = $data['subtype'];
		if (isset($data['subtype_id'])) $request['subtype_id'] = $data['subtype_id'];
		if (isset($data['statement_id'])) $request['statement'] = $data['statement_id'];
		if (isset($data['statement'])) $request['statement'] = $data['statement'];
		if (isset($data['regulation'])) $request['regulation'] = $data['regulation'];
		if (isset($data['knowledge'])) $request['knowledge_link'] = $data['knowledge'];
		if (isset($data['knowledge_link'])) $request['knowledge_link'] = $data['knowledge_link'];
		if (isset($data['comment'])) $request['comments'] = $data['comment'];
		if (isset($data['comments'])) $request['comments'] = $data['comments'];
		if (isset($data['findings'])) $request['findings'] = $data['findings'];
		if (isset($data['observation'])) $request['findings'] = $data['observation'];
		if (isset($data['risk_type_classification'])) $request['risk_type_classification'] = $data['risk_type_classification'];
		if (isset($data['risk_severity'])) $request['risk_severity'] = $data['risk_severity'];
		if (isset($data['psc_risk_score'])) $request['psc_risk_score'] = $data['psc_risk_score'];
		if (isset($data['newbuild_default_outcome'])) $request['newbuild_default_outcome'] = $data['newbuild_default_outcome'];
		if (isset($data['oldbuild_default_outcome'])) $request['oldbuild_default_outcome'] = $data['oldbuild_default_outcome'];
		if (isset($data['ca_action_required'])) $request['ca_action_required'] = $data['ca_action_required'];
		if (isset($data['cautionary_action_required'])) $request['cautionary_action_required'] = $data['cautionary_action_required'];
		if (isset($data['disclosure_action_required'])) $request['disclosure_action_required'] = $data['disclosure_action_required'];
		if (isset($data['psc_risk_band'])) $request['psc_risk_band'] = $data['psc_risk_band'];

		$request['status'] = (isset($data['status'])) ? $data['status'] : '0';

		if ($id == '') {
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;

			$this->db->insert('psan_observation', $request);
		} else {
			$this->db->update('psan_observation', $request, ['id' => $id]);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	public function changestatus($data)
	{
		$id       = $data['id'];
		$status   = isset($data['status']) ? $data['status'] : '2';
		$userid   = $this->getUserID();
		$datetime = date('Y-m-d H:i:s');

		$this->db->trans_begin();

		$delete = $this->db->update(
			'psan_observation',
			['status' => $status, 'updated_at' => $datetime, 'updated_by' => $userid],
			['id' => $id]
		);

		if (!$delete || $this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}
}
