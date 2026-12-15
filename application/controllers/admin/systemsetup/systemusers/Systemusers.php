<?php
////////////
defined('BASEPATH') OR exit('No direct script access allowed');

class Systemusers extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Systemusers_Model');
	}
	
	public function index()
	{		
		$this->checkUserPermission('9', '1');

		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['checkpermission'] = $this->checkUserPermission('9', '2');
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			= $this->load->view('admin/systemsetup/systemusers/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}
	
	public function DTSystemusersList()
	{
		$post 			= $this->input->post();
		$totalcount 	= $this->Systemusers_Model->getList('count', ['u_type' => ['2'], 'status' => ['1', '2']]+$post);
        $results 		= $this->Systemusers_Model->getList('all', ['u_type' => ['2'], 'status' => ['1', '2']]+$post);

        $checkpermission	=	$this->checkUserPermission('9', '2');

		$totalrecord 	= [];
		
		if(count($results) > 0){
			foreach($results as $result){

				if($checkpermission){
					$action = 	'<div class="table-action">
									<a href="'.base_url().'admin/systemsetup/systemusers/systemusers/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>	
								</div>';
				}else{
					$action = '';
				}

				if ($result['status']=='2' || $result['status']== 2) {
					$user_status = '0';
				}else{
					$user_status = '1';
				}

				$totalrecord[] = 	[
										'u_name' 			=> 	$result['name'],
                                        'u_surname' 		=> 	$result['surname'],
                                        'u_email' 			=> 	$result['email'],
                                        //'u_password_raw' 	=> 	$result['password_raw'],
                                        'u_type' 			=> 	$this->config->item('roletype')[$result['roletype']],
                                        'status' 			=> 	$this->config->item('statusicon')[$user_status],
										'action'			=> 	$action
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
	
	public function action($id='')
	{
		if($id!=''){
			$this->checkUserPermission('9', '2', '1');

			$result = $this->Systemusers_Model->getList('row', ['id' => $id, 'status' => ['0','1', '2']]);
			//print_r($this->db->last_query());die;
			if($result){
				$pagedata['result'] = $result;
			}else{
				set_flash_message('error', 'No Record Found.');
				redirect('admin/systemsetup/systemusers/systemusers/index'); 
			}
		}
		
		if($this->input->post()){
			$this->checkUserPermission('9', '2', '1');

			$requestData 	= 	$this->input->post();
			// print_r($requestData);exit();
			if($requestData['submit']=='submit'){
				$data 	=  $this->Systemusers_Model->action($requestData);
				if($data) {
					$message = 'System User '.(($id=='') ? 'created' : 'updated').' successfully.';

					if($id==''){
						$subject 	= 'Audit IT - System User access details';
						$email_body	= '
								<h4>Hi '.$requestData["name"].',</h4>
								<p>Thank you for joining with us.</p>
								<p>Below you can find your login details.</p>
								<p>Email : '.$requestData["email"].'</p>
								<p>Password : '.$requestData["password"].'</p>
								<p>Login Link : <a href="'.base_url().'login/">Click Here</a></p>
								<div>Best Regards</div>
								<br>
								<div>The PIRB Team</div>
								<div>Tel: 0861 747 275</div>
								<div>Email: info@pirb.co.za</div>
								<br>
								<div>Please do not reply to this email, as it will not be responded to.</div>
							';
						$this->CC_Model->sentMail($requestData['email'], $subject, $email_body);
					}
				}
			}else{
				$data 			= 	$this->Systemusers_Model->changestatus($requestData);
				$message = 'System Users deleted successfully.';
			}

			if(isset($data)) set_flash_message('success', $message);
			else set_flash_message('error', 'Try Later.');
			
			redirect('admin/systemsetup/systemusers/systemusers'); 
		}

		$permission_list = $this->Systemusers_Model->getPermissions(); 
        $fotmatted_list = array();
        for($k=0;$k<count($permission_list);$k++) 
        {
	        $fotmatted_list[$permission_list[$k]->cat_name][$k]['id'] = $permission_list[$k]->id;
	        $fotmatted_list[$permission_list[$k]->cat_name][$k]['category_id'] = $permission_list[$k]->category_id;
         	$fotmatted_list[$permission_list[$k]->cat_name][$k]['name'] = $permission_list[$k]->name;
        }

        $pagedata['permission_list'] 	= $fotmatted_list;		
		$pagedata['notification'] 		= $this->getNotification();
		$pagedata['checkpermission'] 	= $this->checkUserPermission('9', '2');
		$pagedata['roletype'] 			= $this->config->item('roletype');
		$data['plugins']				= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 				= $this->load->view('admin/systemsetup/systemusers/action', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}

	public function DTemailValidation()
    {
        $requestData = $this->input->post();
        $data = $this->Systemusers_Model->emailValidator($requestData);
        echo $data;
    }
  }




