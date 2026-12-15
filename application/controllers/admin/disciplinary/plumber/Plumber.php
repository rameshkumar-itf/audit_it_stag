<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Plumber extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Plumber_Model');
		$this->load->model('Documentsletters_Model');
		$this->load->model('Diary_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('Communication_Model');
		$this->load->model('CC_Model');
		$this->load->model('Limitation_Model');
		$this->load->model('Disciplinary_Model');
	}
	
	public function index($pagestatus='',$id='')
	{	
		$result = "";
		if($id!='') {
			$this->checkUserPermission('46', '2', '1');
			$result = $this->Disciplinary_Model->getList('row', ['id' => $id, 'status' => ['1']]);

			if($result){
				$pagedata['result'] = $result;
			}else{
				set_flash_message('error', 'No Record Found.');
				redirect('admin/disciplinary/plumber/plumber'); 
			}
		}

    	if ($this->input->post()) {
			$post              = $this->input->post();  			

			$adminid           = $this->getUserID();
			$admindetail       = $this->getUserDetails($adminid);

			$adminname         = $admindetail['name'];
			$limitation_data   = $this->Limitation_Model->getLimitation('row', ['id' => $post['limitation']]);

			$results = $this->Disciplinary_Model->action($post);
			
		  	if($id!=''){
		  		if($result['limitation'] != $post['limitation'])
		  		{
			  		$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $post['user_id'], 'type' => '1', 'message' => 'Disciplinary Action - ' . $result['user_limitation'].' disabled at '.date('Y-m-d H:i:s')]);
			  		$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $post['user_id'], 'type' => '1', 'message' => 'Disciplinary Action - ' . $limitation_data['limitation'].' enabled at '.date('Y-m-d H:i:s')]);
			  	}
		  	}else{
		   		$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $post['user_id'], 'type' => '1', 'message' => 'Disciplinary Action - ' . $limitation_data['limitation'].' enabled at '.date('Y-m-d H:i:s')]);
		   	}

			$message = 'Disciplinary updated successfully.';

			if (isset($results)) {
				set_flash_message('success', $message);
			} else {
				set_flash_message('error', 'Try Later.');
			}
			redirect('admin/disciplinary/plumber/plumber'); 
	  	}	
  
		$this->checkUserPermission('46', '1');

		$pagedata['notification'] 	= $this->getNotification();
		$limitation_data 	= $this->Limitation_Model->getLimitation('all');
  	
  		$disabledLimitation = ($result && $result['status'] === '1') ? $result['limitation'] : '';
  
      	$limitationsOptions = ['' => ['label' => 'None', 'disabled' => '']];
	    foreach ($limitation_data as $limitation) {
		  	$isDisabled = ($limitation['id'] == $disabledLimitation) ? 'disabled' : '';
		  	$limitationsOptions[$limitation['id']] = [
		  			'label' => $limitation['limitation'],
		  			'disabled' => $isDisabled
		  	];
	    }

	    $pagedata['id'] 				= $id;
    	$pagedata['limitationsOptions'] = $limitationsOptions;
		$pagedata['checkpermission']    = $this->checkUserPermission('46', '2');
		$pagedata['pagestatus']		 	= $this->getPageStatus($pagestatus);
		$data['plugins']				= ['datatables', 'datatablesresponsive', 'sweetalert'];
		$data['content'] 				= $this->load->view('admin/disciplinary/plumber/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);		
	}
	
	
	public function DTLimitation()
	{ 
		$post = $this->input->post();
	
  		$totalcount = $this->Disciplinary_Model->getList('count', ['status' => [$post['pagestatus']]]+$post);
  		$results = $this->Disciplinary_Model->getList('all', ['status' => [$post['pagestatus']]]+$post);
  		$checkpermission = $this->checkUserPermission('46', '2');

  		$checkpagepermission = $this->checkUserPermission('18', '3');

  		$viewAction = $checkpagepermission ? '<a href="{{LINK}}" data-toggle="tooltip" data-placement="top" title="View"><img src="' . base_url() . 'assets/css/icons/png/fa-view.png" alt="view" style="width: 24px;height: 23px;padding: 2.88px 1px 2.88px 1px;gap: 0px;opacity: 0px;">
					</a>' : '<img src="' . base_url() . 'assets/css/icons/png/fa-view.png" alt="view" style="width: 24px;height: 23px;padding: 2.88px 1px 2.88px 1px;gap: 0px;opacity: 0px;" title="You don\'t have access to this action.">';

  		$totalrecord = [];
  		if (count($results) > 0) 
  		{
    		foreach ($results as $result) {

    			// $viewAction = $checkpagepermission ? '<a href="'.base_url().'admin/plumber/index/action/'.$result['user_id'].'" data-toggle="tooltip" data-placement="top" title="View"><img src="' . base_url() . 'assets/css/icons/png/fa-view.png" alt="view" style="width: 24px;height: 23px;padding: 2.88px 1px 2.88px 1px;gap: 0px;opacity: 0px;">
				// 	</a>' : '<img src="' . base_url() . 'assets/css/icons/png/fa-view.png" alt="view" style="width: 24px;height: 23px;padding: 2.88px 1px 2.88px 1px;gap: 0px;opacity: 0px;">';

				$viewlink = base_url().'admin/plumber/index/action/'.$result['user_id'];

				$viewAction = str_replace("{{LINK}}", $viewlink, $viewAction);					

    			//echo $viewAction;
				if($post['pagestatus']  =='1'){			
					$action = $checkpermission ? '<div class="table-action">'.$viewAction.'
					<a href="' . base_url() . 'admin/disciplinary/plumber/plumber/index/' . $post['pagestatus'] . '/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit">
					<img src="' . base_url() . 'assets/css/icons/png/fa-edit.png" alt="Edit" style="width: 24px;height: 23px;padding: 2.88px 1px 2.88px 1px;gap: 0px;opacity: 0px;">
					</a><a href="javascript:void(0);" class="delete" data-id="' . $result['id'] . '" title="Delete">
					<img src="' . base_url() . 'assets/css/icons/png/fa-archive.png" alt="Delete" style="width: 24px;height: 23px;padding: 2.88px 1px 2.88px 1px;gap: 0px;opacity: 0px;">
					</a>
					</div>' : '--';
				}else{
					$action = $checkpermission ? ((!empty($viewAction)) ? ('<div class="table-action">'.$viewAction.'</div>'):'--'): '--';
				}

				$totalrecord[] = [
					'registration_noname' => $result['registration_noname'],
					'reason'              => $result['reason'],
					'status'              => $result['status'],
					'created_at' 		  => ($post['pagestatus'] == '1') ? (!empty($result['created_at']) ? date('Y-m-d', strtotime($result['created_at'])) : '-') : (!empty($result['modified_at']) ? date('Y-m-d', strtotime($result['modified_at'])) : '-'),					
					'action'              => $action
				];
			}
		}

		$json = [
		    "draw"            => isset($post['draw']) ? intval($post['draw']) : 0,
		    "recordsTotal"    => intval($totalcount),
		    "recordsFiltered" => intval($totalcount),
		    "data"            => $totalrecord
		];

		echo json_encode($json);
	}

	public function delete()
	{		
		$post = $this->input->post();
		$adminid           = $this->getUserID();
		$admindetail       = $this->getUserDetails($adminid);
		$adminname         = $admindetail['name'];		
		$result            = $this->Disciplinary_Model->getList('row', ['id' => $post['id'], 'status' => ['1']]);
		$limitation_data   = $this->Limitation_Model->getLimitation('row', ['id' => $result['limitation']]);

		$results = $this->Disciplinary_Model->delete($post['id'], $post['status']);
	    if ($results == '1') {
	    	$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $result['user_id'], 'type' => '1', 'message' => 'Disciplinary Action - ' . $limitation_data['limitation'].' disabled at '.date('Y-m-d H:i:s')]);
	        set_flash_message('success', 'Record was Archived');
	    } else {
	        set_flash_message('error', 'Error Archiving the Record.');		
	    }
	    redirect('admin/disciplinary/plumber/plumber/' . $plumberid);
	}

	public function getlimitations() 
	{
		$plumber_id = $this->input->post('plumber_id');
		$result = $this->Disciplinary_Model->getList('all', ['user_id' => $plumber_id, 'status' => ['1']]);
		$disabledLimitations = [];
		if (!empty($result)) {
			foreach ($result as $row) {
				if (isset($row['limitation'])) {
					$disabledLimitations[] = $row['limitation'];  
				}
			}
		}
		$response = ['disabledLimitations' => $disabledLimitations];
		header('Content-Type: application/json');
		echo json_encode($response);
	}

	
}
