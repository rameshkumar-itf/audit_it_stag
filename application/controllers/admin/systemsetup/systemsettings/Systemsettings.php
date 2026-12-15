<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Systemsettings extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Systemsettings_Model');

	}

	

	public function index()

	{

		$this->checkUserPermission('11', '1');



		if($this->input->post()){



			$this->checkUserPermission('11', '2', '1');



			$requestData 	= 	$this->input->post();

			$data 			=  $this->Systemsettings_Model->action($requestData);

			if($data) set_flash_message('success', 'System Settings '.(($id=='') ? 'updated' : 'updated').' successfully.');

			else set_flash_message('error', 'Try Later.');

			

			redirect('admin/systemsetup/systemsettings/Systemsettings'); 

		}

		

		$pagedata['notification'] 			= $this->getNotification();

		$pagedata['provinceList'] 			= $this->getProvinceList();

		$pagedata['checkpermission'] 		= $this->checkUserPermission('11', '2');

		$pagedata['cpdstream']	 			= $this->config->item('cpdstream');

		$pagedata['designation2'] 			= $this->config->item('designation2');

		$pagedata['status']	 				= $this->config->item('status2');

		$pagedata['result']	 				= $this->Systemsettings_Model->getList('row');

		$data['plugins']					= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation','datepicker'];

		$data['content'] 					= $this->load->view('admin/systemsetup/systemsettings/index', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);

	}



}

