<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Psanlisting_Model');
		$this->checkUserPermission('53', '1');
	}

	public function index($id = '')
	{ 
		if ($id != '') {		
			$this->checkUserPermission('53', '2', '1');
			
			$result = $this->Psanlisting_Model->getList('row', ['id' => $id, 'status' => ['0', '1']]);
			
			if ($result) {
				$pagedata['result'] = $result;
			} else {
				set_flash_message('error', 'No Record Found.');
				redirect('admin/administration/psanlisting/index'); 
			}
		}

		if ($this->input->post()) {
			$this->checkUserPermission('53', '2', '1');
			
			$requestData = $this->input->post();
			$id          = isset($requestData['id']) ? $requestData['id'] : '';		

			if (isset($requestData['submit']) && $requestData['submit'] == 'submit') {
				$data = $this->Psanlisting_Model->action($requestData);
				if ($data) {
					$message = 'PSAN Listing ' . (($id == '') ? 'created' : 'updated') . ' successfully.';
				}
			} else {
				$data    = $this->Psanlisting_Model->changestatus($requestData);
				$message = 'PSAN Listing deleted successfully.';
			}

			if (isset($data)) {
				set_flash_message('success', $message);
			} else {
				set_flash_message('error', 'Try Later.');
			}

			redirect('admin/administration/psanlisting/index'); 
		}

		$pagedata['notification']         = $this->getNotification();
		$pagedata['installationtypelist'] = $this->getInstallationTypeList('2'); 
		$pagedata['checkpermission']      = $this->checkUserPermission('53', '2');
		$pagedata['riskseverity']             = $this->config->item('riskseverity');
		$pagedata['risktype_classification'] = $this->config->item('risktype_classification');

		$data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] = $this->load->view('admin/administration/psanlisting/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}

	public function DTPsanListing()
	{
		$post        = $this->input->post();		
		$totalcount  = $this->Psanlisting_Model->getList('count', ['status' => ['0', '1']] + $post);
		$results     = $this->Psanlisting_Model->getList('all', ['status' => ['0', '1']] + $post);

		$checkpermission = $this->checkUserPermission('53', '2');
		$totalrecord     = [];

		if (count($results) > 0) {
			foreach ($results as $result) {
				if ($checkpermission) {
					$action = '<div class="table-action">
								<a href="' . base_url() . 'admin/administration/psanlisting/index/index/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
								<a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
							</div>';
				} else {
					$action = '';
				}

				$totalrecord[] = [
					'id'               => $result['id'],
					'installationname' => $result['installationname'],
					'subtypename'      => $result['subtypename'],
					'observation'      => html_escape($result['observation']),
					'details'          => $result['details'],
					'status'           => $this->config->item('statusicon')[$result['status']],
					'action'           => $action
				];
			}
		}

		$json = array(
			"draw"            => intval($post['draw']),   
			"recordsTotal"    => intval($totalcount),  
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord
		);

		echo json_encode($json);
	}
}
