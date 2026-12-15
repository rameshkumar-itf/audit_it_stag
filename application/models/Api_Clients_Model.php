<?php

class Api_Clients_Model extends CC_Model
{
	/* API Keystore - 23/11/2026
	   Tables: api_clients, api_endpoints, api_client_permissions, api_request_log */

	public function getList($type, $requestdata = [])
	{
		$this->db->select('c.id, c.client_name, c.client_type, c.contact_name, c.contact_email, c.notes, c.key_prefix, c.key_created_at, c.status, c.revoked_at, c.last_used_at, (c.key_hash IS NOT NULL) AS has_key, GROUP_CONCAT(e.code ORDER BY e.code SEPARATOR ", ") AS endpoints', false);
		$this->db->from('api_clients c');
		$this->db->join('api_client_permissions p', 'p.client_id = c.id', 'left');
		$this->db->join('api_endpoints e', 'e.id = p.endpoint_id', 'left');

		if (isset($requestdata['id'])) 		$this->db->where('c.id', $requestdata['id']);

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = $requestdata['search']['value'];
			$this->db->group_start();
			$this->db->like('c.client_name', $searchvalue);
			$this->db->or_like('c.client_type', $searchvalue);
			$this->db->or_like('c.status', $searchvalue);
			$this->db->or_like('c.key_prefix', $searchvalue);
			$this->db->or_like('c.contact_name', $searchvalue);
			$this->db->group_end();
		}

		$this->db->group_by('c.id');

		if ($type == 'count') {
			$sql = $this->db->get_compiled_select();
			return $this->db->query('SELECT COUNT(*) AS total FROM (' . $sql . ') t')->row()->total;
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
			$column = ['c.client_name', 'c.client_type', 'endpoints', 'c.key_prefix', 'c.status', 'c.last_used_at'];
			if (isset($column[$requestdata['order']['0']['column']])) {
				$this->db->order_by($column[$requestdata['order']['0']['column']], ($requestdata['order']['0']['dir'] == 'desc') ? 'desc' : 'asc');
			}
		} else {
			$this->db->order_by('c.client_name', 'asc');
		}

		if ($type !== 'row' && isset($requestdata['start']) && isset($requestdata['length']) && $requestdata['length'] != '-1') {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		$query = $this->db->get();

		if ($type == 'all') 		$result = $query->result_array();
		elseif ($type == 'row') 	$result = $query->row_array();

		return $result;
	}

	public function getEndpoints($audience = '')
	{
		$this->db->from('api_endpoints');
		$this->db->where('status', '1');
		if ($audience != '') 		$this->db->where('audience', $audience);
		$this->db->order_by('audience', 'asc');
		$this->db->order_by('id', 'asc');

		return $this->db->get()->result_array();
	}

	public function getClientEndpointIds($clientid)
	{
		$result = $this->db->select('endpoint_id')->get_where('api_client_permissions', ['client_id' => $clientid])->result_array();
		return array_column($result, 'endpoint_id');
	}

	public function action($data)
	{
		$userid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$id 		= isset($data['id']) ? $data['id'] : '';
		$clienttype = (isset($data['client_type']) && $data['client_type'] == 'internal') ? 'internal' : 'external';

		$request = [
			'client_name' 	=> trim($data['client_name']),
			'client_type' 	=> $clienttype,
			'contact_name' 	=> isset($data['contact_name']) ? trim($data['contact_name']) : '',
			'contact_email' => isset($data['contact_email']) ? trim($data['contact_email']) : '',
			'notes' 		=> isset($data['notes']) ? trim($data['notes']) : '',
			'updated_at' 	=> $datetime,
			'updated_by' 	=> $userid
		];

		$this->db->trans_begin();

		if ($id == '') {
			$request['status'] 		= 'active';
			$request['created_at'] 	= $datetime;
			$request['created_by'] 	= $userid;
			$this->db->insert('api_clients', $request);
			$id = $this->db->insert_id();
		} else {
			$this->db->update('api_clients', $request, ['id' => $id]);
		}

		// Endpoint permissions - only active endpoints of the same type as the client can be granted
		$endpoints 	= (isset($data['endpoints']) && is_array($data['endpoints'])) ? $data['endpoints'] : [];
		$allowed 	= array_column($this->getEndpoints($clienttype), 'id');

		$this->db->delete('api_client_permissions', ['client_id' => $id]);
		foreach ($endpoints as $endpointid) {
			if (!in_array($endpointid, $allowed)) continue;
			$this->db->insert('api_client_permissions', ['client_id' => $id, 'endpoint_id' => $endpointid, 'created_at' => $datetime, 'created_by' => $userid]);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return $id;
		}
	}

	public function ClientNameValidator($data)
	{
		$this->db->where('client_name', trim($data['client_name']));
		if (isset($data['id']) && $data['id'] != '') 		$this->db->where('id !=', $data['id']);
		$count = $this->db->count_all_results('api_clients');

		return ($count > 0) ? 'false' : 'true';
	}

	/* ---------------- API keys ---------------- */

	// New random key, e.g. pirb_3f9c... (192 bits)
	public function generateApiKey()
	{
		return 'pirb_' . bin2hex(random_bytes(24));
	}

	// Only this hash is stored. HMAC with the server secret from config/custom.php
	public function hashApiKey($key)
	{
		return hash_hmac('sha256', (string) $key, $this->config->item('api_key_pepper'));
	}

	// Issues a new key (old key stops working) and makes the client active. Returns the plain key once.
	public function issueKey($id)
	{
		$client = $this->db->get_where('api_clients', ['id' => $id])->row_array();
		if (!$client) return false;

		$userid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$key 		= $this->generateApiKey();

		$this->db->update('api_clients', [
			'key_hash' 			=> $this->hashApiKey($key),
			'key_prefix' 		=> substr($key, 0, 13),
			'key_created_at' 	=> $datetime,
			'key_created_by' 	=> $userid,
			'status' 			=> 'active',
			'revoked_at' 		=> null,
			'revoked_by' 		=> null,
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		], ['id' => $id]);

		return $key;
	}

	// Revoked key can never be re-enabled; only a new key reactivates the client
	public function revoke($id)
	{
		$userid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');

		return $this->db->update('api_clients', ['status' => 'revoked', 'revoked_at' => $datetime, 'revoked_by' => $userid, 'updated_at' => $datetime, 'updated_by' => $userid], ['id' => $id, 'status' => 'active']);
	}

	// Deletes the client; its endpoint permissions are removed by the foreign key (ON DELETE CASCADE).
	// api_request_log rows are kept for the audit trail.
	public function delete($id)
	{
		return $this->db->delete('api_clients', ['id' => $id]);
	}

	/* ---------------- Used by CC_Controller::apiAuthentication ---------------- */

	public function getClientByKey($key)
	{
		$this->db->select('id, client_name, client_type, status, key_hash');
		$this->db->from('api_clients');
		$this->db->where('key_hash', $this->hashApiKey($key));

		return $this->db->get()->row_array();
	}

	public function checkEndpointPermission($clientid, $clienttype, $endpointcode)
	{
		$this->db->from('api_client_permissions p');
		$this->db->join('api_endpoints e', 'e.id = p.endpoint_id');
		$this->db->where('p.client_id', $clientid);
		$this->db->where('e.code', $endpointcode);
		$this->db->where('e.status', '1');
		$this->db->where('e.audience', $clienttype);

		return $this->db->count_all_results() > 0;
	}

	// Requests in the last minute (rate limiting)
	public function countRecentRequests($requestdata)
	{
		$this->db->from('api_request_log');
		if (isset($requestdata['client_id'])) 		$this->db->where('client_id', $requestdata['client_id']);
		if (isset($requestdata['ip_address'])) 		$this->db->where('ip_address', $requestdata['ip_address']);
		if (isset($requestdata['http_status'])) 	$this->db->where('http_status', $requestdata['http_status']);
		$this->db->where('created_at >=', date('Y-m-d H:i:s', time() - 60));

		return $this->db->count_all_results();
	}

	public function actionRequestLog($data)
	{
		$request = [
			'client_id' 	=> isset($data['client_id']) ? $data['client_id'] : null,
			'endpoint_code' => isset($data['endpoint_code']) ? $data['endpoint_code'] : 'UNKNOWN',
			'http_status' 	=> $data['http_status'],
			'result' 		=> isset($data['result']) ? substr($data['result'], 0, 30) : null,
			'ip_address' 	=> $this->input->ip_address(),
			'request_hash' 	=> isset($data['request_hash']) ? $data['request_hash'] : null,
			'created_at' 	=> date('Y-m-d H:i:s')
		];

		$this->db->insert('api_request_log', $request);

		if (!empty($data['client_id']) && $data['http_status'] == '200') {
			$this->db->update('api_clients', ['last_used_at' => $request['created_at']], ['id' => $data['client_id']]);
		}
	}
}
