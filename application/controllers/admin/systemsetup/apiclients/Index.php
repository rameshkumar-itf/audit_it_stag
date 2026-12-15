<?php
defined('BASEPATH') or exit('No direct script access allowed');

/* System Setup > API Clients - 23/11/2026
   index  - client list (Edit / Generate Key / Revoke / Delete)
   action - add / edit client with endpoint permissions
   Permission 54. */

class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Api_Clients_Model');
	}

	public function index()
	{
		$this->checkUserPermission('54', '1');

		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['checkpermission'] 	= $this->checkUserPermission('54', '2');
		$data['plugins'] 				= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 				= $this->load->view('admin/systemsetup/apiclients/index', $pagedata, true);

		$this->layout2($data);
	}

	public function DTApiClients()
	{
		$this->checkUserPermission('54', '1');

		$post 				= $this->input->post();
		$checkpermission 	= $this->checkUserPermission('54', '2');
		$totalcount 		= $this->Api_Clients_Model->getList('count', $post);
		$results 			= $this->Api_Clients_Model->getList('all', $post);

		$totalrecord = [];
		foreach ($results as $result) {
			$name = html_escape($result['client_name']);

			$status = ($result['status'] == 'active') ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Revoked</span>';

			if (!$result['has_key']) {
				$key = '<span class="text-muted">No key issued</span>';
			} else {
				$key = '<code>' . html_escape($result['key_prefix']) . '&hellip;</code><br><small class="text-muted">Issued ' . date('d-m-Y H:i', strtotime($result['key_created_at'])) . '</small>';
			}

			$action = '';
			if ($checkpermission) {
				$keylabel = ($result['status'] == 'revoked') ? 'Issue New Key &amp; Reactivate' : ($result['has_key'] ? 'Regenerate Key' : 'Generate Key');

				$action .= '<div class="table-action">';
				$action .= '<a href="' . base_url() . 'admin/systemsetup/apiclients/index/action/' . $result['id'] . '" class="mr-2" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';
				$action .= '<a href="javascript:void(0)" class="text-primary mr-2 generatekey" data-id="' . $result['id'] . '" data-name="' . $name . '" data-haskey="' . ($result['has_key'] ? '1' : '0') . '" data-toggle="tooltip" data-placement="top" title="' . $keylabel . '"><i class="fa fa-key"></i></a>';
				if ($result['status'] == 'active') {
					$action .= '<a href="javascript:void(0)" class="text-warning mr-2 revokeclient" data-id="' . $result['id'] . '" data-name="' . $name . '" data-toggle="tooltip" data-placement="top" title="Revoke"><i class="fa fa-ban"></i></a>';
				}
				$action .= '<a href="javascript:void(0)" class="text-danger delete" data-id="' . $result['id'] . '" data-name="' . $name . '" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>';
				$action .= '</div>';
			}

			$totalrecord[] = [
				'client_name' 	=> $name . ($result['contact_name'] != '' ? '<br><small class="text-muted">' . html_escape($result['contact_name']) . '</small>' : ''),
				'client_type' 	=> ucfirst($result['client_type']),
				'endpoints' 	=> ($result['endpoints'] != '') ? html_escape($result['endpoints']) : '<span class="text-muted">None</span>',
				'key_prefix' 	=> $key,
				'status' 		=> $status,
				'last_used_at' 	=> ($result['last_used_at'] != '') ? date('d-m-Y H:i', strtotime($result['last_used_at'])) : '<span class="text-muted">Never</span>',
				'action' 		=> $action
			];
		}

		$json = array(
			"draw" 				=> intval($post['draw']),
			"recordsTotal" 		=> intval($totalcount),
			"recordsFiltered" 	=> intval($totalcount),
			"data" 				=> $totalrecord,
		);

		echo json_encode($json);
	}

	// Add / Edit client with endpoint permissions
	public function action($id = '')
	{
		$this->checkUserPermission('54', '2', '1');

		if ($id != '') {
			$result = $this->Api_Clients_Model->getList('row', ['id' => $id]);
			if ($result) {
				$result['endpoint_ids'] = $this->Api_Clients_Model->getClientEndpointIds($id);
				$pagedata['result'] 	= $result;
			} else {
				set_flash_message('error', 'No Record Found.');
				redirect('admin/systemsetup/apiclients/index');
			}
		}

		if ($this->input->post()) {
			$requestData 	= $this->input->post();
			$requestData['id'] = $id;

			if (!isset($requestData['client_name']) || trim($requestData['client_name']) == '' || $this->Api_Clients_Model->ClientNameValidator($requestData) == 'false') {
				set_flash_message('error', 'Client Name is required and must be unique.');
				redirect('admin/systemsetup/apiclients/index/action/' . $id);
			}

			if (isset($requestData['contact_email']) && $requestData['contact_email'] != '' && !filter_var($requestData['contact_email'], FILTER_VALIDATE_EMAIL)) {
				set_flash_message('error', 'Contact Email is not valid.');
				redirect('admin/systemsetup/apiclients/index/action/' . $id);
			}

			$data = $this->Api_Clients_Model->action($requestData);

			if ($data) {
				$message = 'API client ' . (($id == '') ? 'created' : 'updated') . ' successfully.' . (($id == '') ? ' Use the key icon in the list to generate its API key.' : '');
				set_flash_message('success', $message);
			} else {
				set_flash_message('error', 'Try Later.');
			}

			redirect('admin/systemsetup/apiclients/index');
		}

		$pagedata['endpoints'] 			= $this->Api_Clients_Model->getEndpoints();
		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['checkpermission'] 	= $this->checkUserPermission('54', '2');
		$data['plugins'] 				= ['sweetalert', 'validation'];
		$data['content'] 				= $this->load->view('admin/systemsetup/apiclients/action', $pagedata, true);

		$this->layout2($data);
	}

	public function ClientNameValidation()
	{
		echo $this->Api_Clients_Model->ClientNameValidator([
			'id' 			=> $this->input->post('id'),
			'client_name' 	=> $this->input->post('client_name')
		]);
	}

	// Issues a new key and returns it once. The old key stops working.
	public function generateKey()
	{
		if (!$this->input->post('id') || !$this->checkUserPermission('54', '2')) {
			echo json_encode(['status' => '0', 'message' => 'Access denied.']);
			exit;
		}

		$key = $this->Api_Clients_Model->issueKey($this->input->post('id'));

		if ($key) {
			echo json_encode(['status' => '1', 'key' => $key]);
		} else {
			echo json_encode(['status' => '0', 'message' => 'Unable to generate a key for this client.']);
		}
	}

	public function revoke()
	{
		if (!$this->input->post('id') || !$this->checkUserPermission('54', '2')) {
			echo json_encode(['status' => '0', 'message' => 'Access denied.']);
			exit;
		}

		$this->Api_Clients_Model->revoke($this->input->post('id'));

		echo json_encode(['status' => '1', 'message' => 'API client revoked. Its key no longer works.']);
	}

	// Delete (posted by the sweetalert confirm, like System Users)
	public function delete()
	{
		$this->checkUserPermission('54', '2', '1');

		if ($this->input->post('id')) {
			$data = $this->Api_Clients_Model->delete($this->input->post('id'));
			if ($data) set_flash_message('success', 'API client deleted successfully.');
			else set_flash_message('error', 'Try Later.');
		}

		redirect('admin/systemsetup/apiclients/index');
	}
}
