<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Index extends CC_Controller 

{

	//////////////////

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Auditor_Model');

	}

	

	public function index($pagestatus='')

	{

		$this->checkUserPermission('25', '1');



		$pagedata['notification'] 		= $this->getNotification();		

		$pagedata['checkpermission'] 	= $this->checkUserPermission('25', '2');

		$pagedata['userdetails']    	= $this->getUserDetails();

		$pagedata['pagestatus'] 		= $this->getAuditorPageStatus($pagestatus);

		//$pagedata['company'] 			= $this->getCompanyList();

		

		

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'inputmask'];

		$data['content'] 			= $this->load->view('admin/audits/index', (isset($pagedata) ? $pagedata : ''), true);

		

		$this->layout2($data);		

	}	

	

	public function DTAuditors()

	{

		

		$post 			= $this->input->post();	

		/////////////

		// if ($post['pagestatus']=='2') {

		// 	$post['pagestatus'] = '0';

		// }

		$totalcount 	= $this->Auditor_Model->getAuditorList('count', ['type' => '5', 'status' => [$post['pagestatus']]]+$post);

		$results 		= $this->Auditor_Model->getAuditorList('all', ['type' => '5', 'status' => [$post['pagestatus']]]+$post);

		//print_r($results);die;



		$checkpermission	=	$this->checkUserPermission('25', '2');



		$status = 1;



		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){	



							if($checkpermission){

					$action = 	'<div class="table-action">

																	<a href="'.base_url().'admin/audits/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

																</div>';

				}else{

					$action = '';

				}

							

				$stockcount = 0;

				$name = $result['name']." ".$result['surname'];

				$totalrecord[] = 	[										

										//'name' 			=> 	$result['name']." ".$result['surname'],

					                    'name' 			=> 	ucwords($name),

										'email' 		=> 	$result['work_phone'],										

										'contactnumber' 		=> 	$result['mobile_phone'],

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



	public function action($id='')

	{

		$this->auditorprofile($id);

	}

	

	public function DTAuditHistory()

	{

		$post 			= $this->input->post();	

		$totalcount 	= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2']]+$post, ['usersdetail', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'auditorstatement', 'auditorreview']);

		$results 		= $this->Coc_Model->getCOCList('all', ['coc_status' => ['2']]+$post, ['usersdetail', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'auditorstatement', 'auditorreview']);

		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){	



				$totalrecord[] = 	[										

										'cocno' 			=> 	$result['id'],

										'auditdate' 		=> 	((isset($result['as_audit_date']) && (strtotime($result['as_audit_date']) > 0)) ?date('d-m-Y', strtotime($result['as_audit_date'])):'-'), /* 09/08/2024 */

										'auditstatus'		=>  ((isset($result['audit_status']) && ($result['audit_status']!='') && ($result['audit_status']>0)) ? $this->config->item('auditstatus')[$result['audit_status']] : '-'),/* 09/08/2024 */

										'plumber' 			=> 	$result['u_name'],

										'suburb' 			=> 	$result['cl_suburb_name'],

										'city' 				=> 	$result['cl_city_name'],

										'province' 			=> 	$result['cl_province_name'],

										'cautionary' 		=> 	($result['ar_cautionary_point']!='') ? $result['ar_cautionary_point'] : '0',

										'refixcomplete' 	=> 	($result['ar_incomplete_point']!='') ? $result['ar_incomplete_point'] : '0',

										'refixincomplete' 	=>  ($result['ar_complete_point']!='') ? $result['ar_complete_point'] : '0',

										'noaudit' 			=> 	($result['ar_noaudit_point']!='') ? $result['ar_noaudit_point'] : '0'						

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



	public function diary($id='')

	{

		if($id!=''){

			$result = $this->Auditor_Model->getList('row', ['id' => $id, 'type' => '5', 'status' => ['1', '2']], ['usersdetail']);



			$pagedata['result'] 		= $result;



			$DBcomments = $this->Comment_Model->getList('all', ['user_id' => $id, 'type' => '5', 'status' => ['1', '2']]);

			if($DBcomments){

				$pagedata['comments']		= $DBcomments;

			}else{

				// set_flash_message('error', 'No comments Found.');

				//redirect('admin/plumber/index'); 

			}

		}



		if($this->input->post()){

			$requestData 	= 	$this->input->post();

			$data = $this->Auditor_Model->auditordiary($requestData);

			if($data) $message = 'Comment added successfully.';



			if(isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');



			redirect('admin/audits/index/diary/'.$requestData['user_id'].''); 



		}





		$pagedata['diarylist'] = $this->diaryactivity(['auditorid'=>$id]);		



		$pagedata['user_id']		= $id;

		$pagedata['user_role']		= $this->config->item('roletype');

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['roletype']		= $this->config->item('roleadmin');

		$pagedata['menu']			= $this->load->view('common/auditor/menu', ['id'=>$id],true);

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'validation'];

		$data['content'] 			= $this->load->view('admin/audits/diary', (isset($pagedata) ? $pagedata : ''), true);

		

		$this->layout2($data);		

	}

	public function audithistory($id=''){



		/* 08/02/2023 */

		if($id!='')

		{

			$result = $this->Auditor_Model->getList('row', ['id' => $id, 'type' => '5', 'status' => ['1', '2']], ['usersdetail']);

			$pagedata['result'] 		= $result;

		}



		$pagedata['notification'] = $this->getNotification();

		$pagedata['provincelist'] = $this->getProvinceList();

		$pagedata['audit_status'] = $this->config->item('audits_status1');

		$pagedata['menu']		  = $this->load->view('common/auditor/menu', ['id'=>$id],true);

		$pagedata['roletype']	  = $this->config->item('roleadmin');

		

		$pagedata['history']	  = $this->Auditor_Model->getReviewHistoryCount(['auditorid' => $id]);	

		

		$data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation','inputmask','echarts','select2'];

		$data['content'] = $this->load->view('common/auditor/audithistory', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);

	}



	public function exportcard($id ='')

	{

		$post 						= $this->input->post();



		if($id =='') $id = $post['id']; else $id = $id;				



		$save 						= FCPATH.'assets/uploads/temp/card'.$id.'.pdf';



		$customPaper 				= array(0,0,620,398);

		



		$data['result'] 			= $this->Auditor_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);	

		$data['settings'] 			= $this->Systemsettings_Model->getList('row');		



		$firstname    = isset($data['result']['name']) ? $data['result']['name'] : '';

		$surname      = isset($data['result']['surname']) ? $data['result']['surname'] : '';

		$name         = $firstname.' '.$surname; 

		$name         = ($name!='') ? $name:$data['result']['id'];



		$notificationdata 			= 'Card export for auditor '.$name;



		$body = '<!DOCTYPE html>

					<html lang="en">

					<head>

					    <meta charset="UTF-8">

					    <meta name="viewport" content="width=device-width, initial-scale=1.0">

					    <title>Auditor ID</title>

					</head>

					<body>

					    <div class="email-container">

					        <div class="email-content">

					            <p>Hi,</p>

					            <p>We have attached the Auditor Card details with this email.</p>

					            <p>Thank you.</p>

					        </div>

					    </div>

					</body>

					</html>

				';



		$html = $this->load->view('common/auditor/card_export', (isset($data) ? $data : ''), true);		



		$this->pdf->loadHtml($html);

		$this->pdf->setPaper($customPaper);

		$this->pdf->render();

		$output = $this->pdf->output();





		file_put_contents($save, $output);



		$this->CC_Model->sentMail($data['settings']['export_email'], $notificationdata, $body, $save);

		$diary_comment = 'Card successfully exported to '.$data['settings']['export_email'].' at '.date('Y-m-d H:i:s');

		$this->CC_Model->diaryactivity(['auditorid' => $data['result']['id'], 'type' => '1', 'message' => $diary_comment]);



		if(file_exists($save)) unlink($save);



		echo "1";

	}

}



