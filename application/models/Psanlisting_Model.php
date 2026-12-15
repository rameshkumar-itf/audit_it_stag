<?php

class Psanlisting_Model extends CC_Model
{
	public function getList($type, $requestdata = [])
	{
		$this->db->select('pl.*, it.name as installationname, ist.name as subtypename');
		$this->db->from('psan_listing pl');
		$this->db->join('installationtype it', 'it.id=pl.installationtype and it.status!="2"', 'left');
		$this->db->join('installationsubtype ist', 'ist.id=pl.subtype and ist.status!="2"', 'left');


		if (isset($requestdata['id'])) $this->db->where('pl.id', $requestdata['id']);
		if (isset($requestdata['installationtype'])) $this->db->where('pl.installationtype', $requestdata['installationtype']);
		if (isset($requestdata['subtype'])) $this->db->where('pl.subtype', $requestdata['subtype']);
		if (isset($requestdata['statement'])) $this->db->where('pl.statement', $requestdata['statement']);
		if (isset($requestdata['status'])) {
			if (is_array($requestdata['status'])) {
				$this->db->where_in('pl.status', $requestdata['status']);
			} else {
				$this->db->where('pl.status', $requestdata['status']);
			}
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
			$column = ['pl.id', 'it.name', 'ist.name', 'pl.observation', 'pl.details', 'pl.status'];
			if (isset($column[$requestdata['order']['0']['column']])) {
				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		} else {
			$this->db->order_by('pl.id', 'DESC');
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = strtolower(trim($requestdata['search']['value']));
			$this->db->group_start();
			$this->db->like('it.name', $searchvalue);
			$this->db->or_like('ist.name', $searchvalue);
			$this->db->or_like('pl.observation', $searchvalue);
			$this->db->or_like('pl.details', $searchvalue);
			$this->db->or_like('pl.action', $searchvalue);
			$this->db->or_like('pl.reference', $searchvalue);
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

		$userid    = $this->getUserID();
		$id        = isset($data['id']) ? $data['id'] : '';
		$datetime  = date('Y-m-d H:i:s');

		$request = [
			'updated_at' => $datetime,
			'updated_by' => $userid
		];

		if (isset($data['installationtype'])) $request['installationtype'] = $data['installationtype'];
		if (isset($data['subtype']))          $request['subtype']          = $data['subtype'];
		if (isset($data['details']))          $request['details']          = $data['details'];
		if (isset($data['action']))           $request['action']           = $data['action'];
		if (isset($data['reference']))        $request['reference']        = $data['reference'];
		if(isset($data['observation'])) 	  $request['observation'] 	   = $data['observation'];
		if(isset($data['risk_type_classification'])) $request['risk_type_classification'] = $data['risk_type_classification'];
		if(isset($data['risk_severity'])) $request['risk_severity'] = $data['risk_severity'];
		$request['status'] = (isset($data['status'])) ? $data['status'] : '0';

		if ($id == '') {
			/* 18-11-2026: PSAN listings have no statement; the old column stays for existing records */
			$request['statement'] 	= 0;
			if (!isset($request['observation'])) $request['observation'] = '';
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;

			$this->db->insert('psan_listing', $request);
		} else {
			$this->db->update('psan_listing', $request, ['id' => $id]);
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
		$id = $data['id'];

		$this->db->trans_begin();

		$delete = $this->db->delete(
			'psan_listing',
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
