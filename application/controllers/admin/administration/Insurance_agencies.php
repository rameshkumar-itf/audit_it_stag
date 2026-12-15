<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Insurance_agencies extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Insuranceagencies_Model');



		$this->checkUserPermission('3', '1');

	}

	

	public function index($id='')

	{

		if($id!=''){

			$this->checkUserPermission('3', '2', '1');



			$result = $this->Insuranceagencies_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);

			if($result){

				$pagedata['result'] = $result;

			}else{

				set_flash_message('error', 'No Record Found.');

				redirect('admin/administration/insurance_agencies'); 

			}

		}

		

		if($this->input->post()){

			$this->checkUserPermission('3', '2', '1');



			$requestData 	= 	$this->input->post();



			if($requestData['submit']=='submit'){

				$data 	=  $this->Insuranceagencies_Model->action($requestData);

				if($data) $message = 'Insurance Agency'.(($id=='') ? 'created' : 'updated').' successfully.';

			}else{

				$data 			= 	$this->Insuranceagencies_Model->changestatus($requestData);

				$message		= 	'Insurance Agency deleted successfully.';

			}



			if(isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');

			

			redirect('admin/administration/insurance_agencies'); 

		}

		

		$pagedata['notification'] 			= $this->getNotification();

		$pagedata['checkpermission'] 		= $this->checkUserPermission('3', '2');

		$data['plugins']					= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];

		$data['content'] 					= $this->load->view('admin/administration/insuranceagencies/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);

	}

	

	public function DTInsuranceagencies()

	{

		$post 			= $this->input->post();

		$totalcount 	= $this->Insuranceagencies_Model->getList('count', ['status' => ['0','1']]+$post);

		$results 		= $this->Insuranceagencies_Model->getList('all', ['status' => ['0','1']]+$post);



		$checkpermission	=	$this->checkUserPermission('3', '2');

		

		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){



				if($checkpermission){

					$action = 	'<div class="table-action">

									<a href="'.base_url().'admin/administration/insurance_agencies/index/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

									<a href="javascript:void(0);" data-id="'.$result['id'].'" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>

								</div>';

				}else{

					$action = '';

				}



				$totalrecord[] = 	[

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



	public function insaValidation()

	{

		$requestData 		= $this->input->post();

		$data 				= $this->Insuranceagencies_Model->insaValidator($requestData);

		

		echo $data;

	}

}

