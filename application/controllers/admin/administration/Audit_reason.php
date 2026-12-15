<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_reason extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Audit_reason_model');

		$this->checkUserPermission('36', '1');
	}
	
	public function index($id='')
	{
		if($id!=''){
			$this->checkUserPermission('36', '2', '1');

			$result = $this->Audit_reason_model->getList('row', ['id' => $id, 'status' => ['0','1']]);
			if($result){
				$pagedata['result'] = $result;
			}else{
				$this->session->set_flashdata('error', 'No Record Found.');
				redirect('admin/administration/audit_reason'); 
			}
		}
		
		if($this->input->post()){
			$this->checkUserPermission('36', '2', '1');

			$requestData 	= 	$this->input->post();

			if($requestData['submit']=='submit'){
				$data 	=  $this->Audit_reason_model->action($requestData);
				if($data) $message = 'Audit Reason '.(($id=='') ? 'created' : 'updated').' successfully.';
			}else{
				$data 			= 	$this->Audit_reason_model->changestatus($requestData);
				$message		= 	'Audit Reason deleted successfully.';
			}

			if(isset($data)) $this->session->set_flashdata('success', $message);
			else $this->session->set_flashdata('error', 'Try Later.');
			
			redirect('admin/administration/audit_reason'); //view
		}
		
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['checkpermission'] = $this->checkUserPermission('36', '2');
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			= $this->load->view('admin/administration/auditreason/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}
	
	public function DTAuditorreason()
	{
		$post 			= $this->input->post();
		$totalcount 	= $this->Audit_reason_model->getList('count', ['status' => ['0','1']]+$post);
		$results 		= $this->Audit_reason_model->getList('all', ['status' => ['0','1']]+$post);

		$checkpermission	=	$this->checkUserPermission('36', '2');
		$pagedata           =   $this->getUserDetails();
		$totalrecord 	= [];
		if(count($results) > 0){
			foreach($results as $result){

				if($checkpermission){
					$action = 	'<div class="table-action">
									<a href="'.base_url().'admin/administration/audit_reason/index/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
									<a href="javascript:void(0);" data-id="'.$result['id'].'" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
								</div>';
				}else{
					$action = '';
				}

				$totalrecord[] = 	[
										'reason' 		=> 	$result['reason'],
										'status' 	=> 	$this->config->item('statusicon')[$result['status']],
										'action'	=> 	$action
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

	public function AuditprocessValidation()
	{
		$requestData 		= $this->input->post();		
		$data 				= $this->Audit_reason_model->auditprocessValidator($requestData);
		
		echo $data;
	}
}
