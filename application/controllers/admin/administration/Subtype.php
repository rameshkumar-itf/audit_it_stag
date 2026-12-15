<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Subtype  extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Subtype_Model');



		$this->checkUserPermission('3', '1');

	}

	

	public function index($id='')

	{

		if($id!=''){

			$this->checkUserPermission('3', '2', '1');



			$result = $this->Subtype_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);

			if($result){

				$pagedata['result'] = $result;

			}else{

				set_flash_message('error', 'No Record Found.');

				redirect('admin/administration/subtype'); 

			}

		}

		

		if($this->input->post()){

			$this->checkUserPermission('3', '2', '1');



			$requestData 	= 	$this->input->post();



			if($requestData['submit']=='submit'){

				$data 	=  $this->Subtype_Model->action($requestData);

				if($data) $message = 'Sub Type'.(($id=='') ? 'created' : 'updated').' successfully.';

			}else{

				$data 			= 	$this->Subtype_Model->changestatus($requestData);

				$message		= 	'Sub Type Type deleted successfully.';

			}



			if(isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');

			

			redirect('admin/administration/subtype'); 

		}

		

		$pagedata['notification'] 			= $this->getNotification();

		/* 18-11-2026: both Types, labelled, because names can repeat between Non Compliance and PSAN */
		$listingtypes 						= $this->config->item('installationlistingtype');
		$pagedata['installationtypelist'] 	= ['' => 'Select Installation Type'];
		foreach($this->Installationtype_Model->getList('all', ['status' => ['1']]) as $type){
			$pagedata['installationtypelist'][$type['id']] = $type['name'].' ('.$listingtypes[$type['listing_type']].')';
		}

		$pagedata['checkpermission'] 		= $this->checkUserPermission('3', '2');

		$data['plugins']					= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];

		$data['content'] 					= $this->load->view('admin/administration/subtype/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);

	}

	

	public function DTSubtype()

	{

		$post 			= $this->input->post();

		$totalcount 	= $this->Subtype_Model->getList('count', ['status' => ['0','1']]+$post);

		$results 		= $this->Subtype_Model->getList('all', ['status' => ['0','1']]+$post);



		$checkpermission	=	$this->checkUserPermission('3', '2');

		

		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){



				if($checkpermission){

					$action = 	'<div class="table-action">

									<a href="'.base_url().'admin/administration/subtype/index/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

									<a href="javascript:void(0);" data-id="'.$result['id'].'" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>

								</div>';

				}else{

					$action = '';

				}



				$totalrecord[] = 	[

										'installationtypename' 		=> 	$result['installationtypename'].(isset($this->config->item('installationlistingtype')[$result['listing_type']]) ? ' ('.$this->config->item('installationlistingtype')[$result['listing_type']].')' : ''),

										'name' 						=> 	$result['name'],

										'status' 					=> 	$this->config->item('statusicon')[$result['status']],

										'action'					=> 	$action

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



	public function SubTypeValidation()

	{

		$requestData 		= $this->input->post();

		$data 				= $this->Subtype_Model->subValidator($requestData);

		

		echo $data;

	}

}

