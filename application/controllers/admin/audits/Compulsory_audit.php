<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Compulsory_audit extends CC_Controller 
{
	//////////////////
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Auditor_Model');

		$this->checkUserPermission('26', '1');
	}
	
	public function index($status='',$id='')
	{
		if($id!=''){

			$this->checkUserPermission('26', '2', '1');

			$result = $this->Auditor_Model->getlisting('row', ['id' => $id]);
			if($result){
				$pagedata['result'] = $result;
				/* 05/11/2022 */
				if($result['status'] == '2')
				{
					set_flash_message('error', 'Cannot modify archived record.');
					redirect('admin/audits/Compulsory_audit/index'); 
				}
			}else{
				set_flash_message('error', 'No Record Found.');
				redirect('admin/audits/Compulsory_audit/index'); 
			}
		}
		if($this->input->post()){
			$this->checkUserPermission('26', '2', '1');

			$requestData 	= 	$this->input->post();

			if(isset($requestData['user_id_hide'])) 	$user_id 	= $requestData['user_id_hide'];
			
			/*if($requestData['submit']=='submit'){

				$recordcheck = $this->Auditor_Model->recordcheck($user_id);
				//print_r($recordcheck);die;
				if ($recordcheck!=0 && $id=='') {
					$message = 'Record already exist please update';
				}else{
					
					$data 	=  $this->Auditor_Model->audit_compulsory($requestData, $extraparam);
					if($data) $message = 'Compulsory Audit Listing '.(($id=='') ? 'created' : 'updated').' successfully.';
				}
				
				
				
			}*/

			if($requestData['submit']=='submit'){

				$data 	=  $this->Auditor_Model->audit_compulsory($requestData, $extraparam);
				if($data) $message = 'Compulsory Audit Listing '.(($id=='') ? 'created' : 'updated').' successfully.';				
			}

			if(isset($data)){
				set_flash_message('success', $message);
			}elseif($recordcheck!=0){
				set_flash_message('success', $message);
			}
			else{
				set_flash_message('error', 'Try Later.');
			}
			
			redirect('admin/audits/Compulsory_audit/index'); 
		}
		/* 05/11/2022 */
		if(empty($status))
			$status ='1';

		$pagedata['pagestatus'] 		= $status;/* 05/11/2022 */
		$pagedata['notification'] 	= $this->getNotification();		
		$pagedata['checkpermission'] = $this->checkUserPermission('26', '2');
		/* 06/10/2022 */
		$pagedata['installations'] 		= $this->Installationtype_Model->getList('all', ['ids' => range(1,8)]);
		
		
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
		$data['content'] 			= $this->load->view('admin/audits/compulsoryaudit/index', (isset($pagedata) ? $pagedata : ''), true);
		
		$this->layout2($data);		
	}	
	
	public function DTListings()
	{
		
		$post 			= $this->input->post();	
		$totalcount 	= $this->Auditor_Model->getlisting('count',$post);
		$results 		= $this->Auditor_Model->getlisting('all',$post);

		$checkpermission	=	$this->checkUserPermission('26', '2');

		$totalrecord 	= [];
		if(count($results) > 0){
			foreach($results as $result){	

			if($checkpermission){
					/* 05/11/2022 */
					$displaynone = (($result['completed'] > 0 ) ? '':'class="displaynone"');
					$displaynone1 = ((($result['completed'] >= $result['allocation'] ) || ($result['status'] == '2')) ? 'class="displaynone"':'');
					$action = 	'<div class="table-action">
									<a href="'.base_url().'admin/audits/Compulsory_audit/index/'.$post['pagestatus'].'/'.$result['calid'].'" data-toggle="tooltip" data-placement="top" title="Edit" '.$displaynone1.'><i class="fa fa-pencil-alt"></i></a>
									<a href="'.base_url().'admin/audits/Compulsory_audit/completedListings/'.$result['calid'].'" target="_blank" data-toggle="tooltip" data-placement="top" title="view audit listings" '.$displaynone.'><i class="fa fa-file-alt"></i></a>
									<a href="'.base_url().'admin/audits/Compulsory_audit/archive/'.$result['calid'].'" data-toggle="tooltip" data-placement="top" title="Archive" ><i class="fas fa-times"></i></a>
								</div>';
				}else{
					$action = '';
				}

				$installation_code = str_replace('0','Any',$result['installation_type']);

				$submit_at = !empty($result['created_at']) ? date('d-m-Y', strtotime($result['created_at'])) : '';

               	$today = date('d-m-Y');

				$age = !empty($submit_at) ? intval(intval(strtotime($today) - strtotime($submit_at)) / (3600*24)) : 0;
							
				$stockcount = 0;
				$totalrecord[] = 	[										
										'name' 			=> 	$result['name']." ".$result['surname'],
										'reg' 			=> 	$result['registration_no'],							
										'installation_type'  => 	($result['installation_type']!='') ? $installation_code :'--',		
										'allocation' 	=> 	$result['allocation'],
										'complete' 		=> 	$result['completed'],
										'age'			=> 	$age,
										'province'		=>	$result['province_name'],
										'suburb'		=>	$result['suburb_name'],
										'action'		=> 	$action
									];
			}
		}
		
		$json = array(
			// "draw"            => intval($post['draw']),   
			"recordsTotal"    => intval($totalcount),  
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord
		);

		echo json_encode($json);
	}

	/* Start - 19/10/2022 */
	public function installationValidation()
	{
		$requestData 			= $this->input->post();		
		$data 					= $this->Auditor_Model->recordcheck($requestData);		
		echo $data;exit;
	}

	public function completedListings($id='')
	{
		$compulsory_allocation = $this->Auditor_Model->getlisting('row',['id' => $id]);

		if($compulsory_allocation){
			$pagedata['result'] = $compulsory_allocation;
		}else{
			set_flash_message('error', 'No Record Found.');
			redirect('admin/audits/Compulsory_audit/index'); 
		}
		
		$pagedata['notification'] 		= $this->getNotification();		
		$pagedata['checkpermission'] 	= $this->checkUserPermission('26', '2');
		$pagedata['allocation_id'] 		= $id;	

		if($compulsory_allocation['installation_type'] != '0')				
			$pagedata['installations'] 		= $this->Installationtype_Model->getList('row', ['id' => $compulsory_allocation['installation_type']]);
		
		$data['plugins']				= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
		$data['content'] 				= $this->load->view('admin/audits/compulsoryaudit/listings', (isset($pagedata) ? $pagedata : ''), true);
		
		$this->layout2($data);		

	}

	public function DTCompletedListings()
	{
		$post 			= $this->input->post();	
		$totalcount 	= $this->Auditor_Model->getCompletedAllocations('count',$post);
		$results 		= $this->Auditor_Model->getCompletedAllocations('all',$post);

		$checkpermission	=	$this->checkUserPermission('26', '2');
		$totalrecord 	= [];
		if(count($results) > 0){
			foreach($results as $result)
			{					
				$totalrecord[] = 	[										
										'coc_id' 				=> 	$result['coc_id'],
										'installationtype'  	=> 	($result['installationtype']!='') ? $result['installationtype'] :(($result['specialisations']!='') ? $result['specialisations']:'--'),/* 08/12/2022 */						
										'auditorname' 			=> 	$result['auditorname'],
										'audit_allocation_date' => 	$result['audit_allocation_date'],
										'auditcompletedate'		=> 	$result['auditcompletedate']
									];
			}
		}
		
		$json = array(
			// "draw"            => intval($post['draw']),   
			"recordsTotal"    => intval($totalcount),  
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord
		);

		echo json_encode($json);
	}

	public function testsms()
	{
		$this->sms(['no' => '0723469715', 'msg' => "Message from Staging server"]);
	}

	/* End */

	public function action($id='')
	{die;
		//$this->auditorprofile($id);
	}

	// Plumber Reg number search
	public function userRegDetails()
	{

		$postData = $this->input->post();		  
		if($postData['type'] == 3)
		{
			$data 	=   $this->Auditor_Model->autosearchPlumberReg($postData);
		}

	  	// echo json_encode($data); exit;

	  	$html ='';

		if(!empty($data) && count($data)>0 ) {
			$html .='<ul id="name-list">';
		
			foreach($data as $key=>$val) {
				$reg_no = $val["registration_no"];
				$name_surname = $val["name"].' '.$val["surname"];

				$html .= '<li onClick="selectuser('. $reg_no .', ' . $val["id"] . ', \'' . addslashes($name_surname) . '\');">' . $name_surname . '</li>';		
			}
			$html .='</ul>';
		}
		echo $html;
		
	}

	public function archive($id='')
	{
		$data 	=  $this->Auditor_Model->update_archive($id, '2');
		if ($data) {
			set_flash_message('error', 'Moved to Archive.');
			redirect('admin/audits/Compulsory_audit/index'); 
		}
	}


	/* Map - COC Allocation for Audits */

	public function coc_allocation()
	{
		$data = ['pagestatus' => '1'];
		$pagedata['checkpermission'] = $this->checkUserPermission('26', '2');
		$pagedata['auditors'] =$this->Auditor_Model->getAuditorList('all', ['type' => '5', 'pagestatus' => '1']);

		$pagedata['plumbers'] = $this->Auditor_Model->getlisting('all',['pagestatus'=>'1']);//$this->DTListings($data);

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
		$data['content'] 			= $this->load->view('admin/audits/compulsoryaudit/allocation', (isset($pagedata) ? $pagedata : ''), true);
		
		$this->layout2($data);	
	}
	
}

