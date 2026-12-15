<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* PSAN Sub Types (18-11-2026): same permission as PSAN Listings (53) */
class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Psansubtype_Model');
		$this->checkUserPermission('53', '1');
	}

	public function index($id = '')
	{
		if ($id != '') {
			$this->checkUserPermission('53', '2', '1');

			$result = $this->Psansubtype_Model->getList('row', ['id' => $id, 'status' => ['0', '1']]);
			if ($result) {
				$pagedata['result'] = $result;
			} else {
				set_flash_message('error', 'No Record Found.');
				redirect('admin/administration/psansubtype/index');
			}
		}

		if ($this->input->post()) {
			$this->checkUserPermission('53', '2', '1');

			$requestData = $this->input->post();

			if (isset($requestData['submit']) && $requestData['submit'] == 'submit') {
				$data 		= $this->Psansubtype_Model->action($requestData);
				$message 	= 'PSAN Sub Type ' . (($id == '') ? 'created' : 'updated') . ' successfully.';
			} else {
				$data 		= $this->Psansubtype_Model->changestatus($requestData);
				$message 	= 'PSAN Sub Type deleted successfully.';
			}

			if ($data) set_flash_message('success', $message);
			else set_flash_message('error', 'Try Later.');

			redirect('admin/administration/psansubtype/index');
		}

		$pagedata['notification'] 			= $this->getNotification();
		$pagedata['installationtypelist'] 	= $this->getPsanInstallationTypeList();
		$pagedata['checkpermission'] 		= $this->checkUserPermission('53', '2');

		$data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] = $this->load->view('admin/administration/psansubtype/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}

	public function DTPsanSubtype()
	{
		$post 		= $this->input->post();
		$totalcount = $this->Psansubtype_Model->getList('count', ['status' => ['0', '1']] + $post);
		$results 	= $this->Psansubtype_Model->getList('all', ['status' => ['0', '1']] + $post);

		$checkpermission 	= $this->checkUserPermission('53', '2');
		$totalrecord 		= [];

		foreach ($results as $result) {
			$action = '';
			if ($checkpermission) {
				$action = '<div class="table-action">
								<a href="' . base_url() . 'admin/administration/psansubtype/index/index/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
								<a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
							</div>';
			}

			$totalrecord[] = [
				'installationtypename' 	=> html_escape($result['installationtypename']),
				'name' 					=> html_escape($result['name']),
				'status' 				=> $this->config->item('statusicon')[$result['status']],
				'action' 				=> $action
			];
		}

		echo json_encode([
			'draw' 				=> intval($post['draw']),
			'recordsTotal' 		=> intval($totalcount),
			'recordsFiltered' 	=> intval($totalcount),
			'data' 				=> $totalrecord
		]);
	}

	public function validation()
	{
		echo $this->Psansubtype_Model->validator($this->input->post());
	}
}
