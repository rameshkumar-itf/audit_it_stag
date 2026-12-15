<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Users_Model');
		$this->load->model('CC_Model');
		/*$this->rootDir = '';
		$subsource = $this->uri->segment(2);
		if(isset($subsource) && ($subsource=='plumber')){
			$this->rootDir = 'plumbers';
		}*/
	}

	
	public function index($usertype='')
	{
		
		$usertype = ($usertype=='') ? 'plumbers':$usertype;

		/* PWA (OPTIONAL): when the installed app opens (start_url = login/plumbers?source=pwa)
		   and the user still has a valid session, skip the login form and go to their dashboard. */
		if(!$this->input->post() && $this->input->get('source')=='pwa'){
			$this->middleware('1'); // redirects only if a user is logged in; otherwise continues to the login form
		}
		/* /PWA */

		$config_usertype = '3';
		
		if($usertype!=''){
			if(!isset($config_usertype)){
				redirect('');
			}
			
			$usertype 		= $config_usertype;
			$usertypename 	= 'plumbers';//this->config->item('usertype2')[$usertype];
			$requesttype	= [$usertype];
		}else{
			$usertype 		= '';
			$usertypename 	= '';
			$requesttype	= ['1', '2'];
		}
		if($this->input->post())
		{	
			$requestData 	= $this->input->post();
			if($requestData['submit']=='login'){
				$requestData['type'] = $requesttype;
				

				$data = $this->Users_Model->login($requestData);
				if(empty($data['result'])){
					$this->session->set_flashdata('error', 'Invalid Credentials.');
				}
				if(!empty($data['result'])){				
				$data = $this->Users_Model->getUserDetails('row', ['id' => $data['result']]);

				
				$status			= $data['status'];
				$approvalstatus	= $data['approvalstatus'];
				$mailstatus		= $data['mailstatus'];
				$id				= $data['id'];		

				$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0','1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress','documentsletters']);
			
				if((isset($data['pirbonline_regno']) && $data['pirbonline_regno']==NULL ) || (isset($data['pirbonline_regno']) && $data['pirbonline_regno']==0 ) || (empty($data['pirbonline_regno'])) )  
				{

					if($data['type']=='3'){
					$curlData['firstname'] 	= $result['name'];
					$curlData['surname'] 	= $result['surname'];				
					$curlData['email'] 		= $data['email'];
					$curlData['password'] 	= $this->generatePassword(8);//$data['password_raw'];
					$curlData['username'] 	= $result['name'].$result['surname'];
					$curlData['nickname'] 	= $result['name'];
					$curlData['userid'] 	= $id;
					//echo "<pre>";print_r($curlData);die;
					$this->pirbonline_curl($curlData);//register

				    }
					
				}


				if($status!='2' && $approvalstatus!='2' ){
					if($mailstatus=='1'){						
						$this->session->set_userdata('userid', $id);						
						$this->middleware('1');
					}elseif($mailstatus=='0'){
						$this->session->set_flashdata('error', 'Please activate your account by verifying the link sent to your E-mail id.');
					}else{	
						$this->session->set_flashdata('error', 'Invalid Credentials.');
					}
				}
                else if($approvalstatus=='2'){// rejected plumber
					$this->session->set_flashdata('error', 'Application has been rejected, please contact the PIRB for further information.');
				}


				else{
					$this->session->set_flashdata('error', 'Your account is disabled. Please contact admin.');
				}
			}
				
			}elseif($requestData['submit']=='register'){
				$this->CC_Model->sentMail('rani@itflexians.com', "Registration issue",'hi','','	rani@itflexians.com');
				$requestData['id'] 		= '';
				$requestData['status'] 	= '0';

				$token = $this->input->post('cf-turnstile-response');
				$secret = $this->config->item('turnstile_secretkey');

				//echo $token;

				$response = file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, stream_context_create([
			        'http' => [
			            'method' => 'POST',
			            'header' => 'Content-type: application/x-www-form-urlencoded',
			            'content' => http_build_query([
			                'secret' => $secret,
			                'response' => $token,
			                'remoteip' => $this->input->ip_address()
			            ])
			        ]
			    ]));

			    $result = json_decode($response);

			    //echo '<pre>';print_r($result);

			    //exit;
			    if (!empty($result->success)) {



					$data 					= $this->Users_Model->actionUsers($requestData);
					
					if($data){
						$id 		= 	$data;
						$subject 	= 	'Email Verification';
						$message 	= 	'<div>Thank you for creating an account/profile on the PIRB\'s Audit-IT System.</div>
										<br>
										<div>Please click on the link below to verify your email address:</div>
										<br>
										<div><a href="'.base_url().'login/verification/'.$id.'/'.$usertypename.'">Click Here</a></div>
										<br>
										<div>Once verified, you will automatically be redirected to the Login Page, and may then log into your new account/profile to complete the required Application to Register forms.</div>
										<br>
										<div>Best Regards</div>
										<br>
										<div>The PIRB Team</div>
										<div>Tel: 0861 747 275</div>
										<div>Email: info@pirb.co.za</div>
										<br>
										<div>Please do not reply to this email, as it will not be responded to.</div>
										';
					
						$this->CC_Model->sentMail($requestData['email'], $subject, $message);
					
						$this->session->set_flashdata('success', 'Successfully Registered. Kindly check your inbox for account activation details.');

						}else{
							$this->session->set_flashdata('error', 'Try Later.');	
						} 
				}else{
					$this->session->set_flashdata('error', 'Verification failed, Try Later.');	
				}
			}
			redirect('login/'.$usertypename); 
		}
		
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['usertype']		= $usertype;
		$pagedata['usertypename']	= $usertypename;
		$data['plugins']			= ['validation'];
		$data['page']				= 'login';
		$data['headertitle']		= 'Plumber Portal';
		// $data['sidebar']			= $this->load->view('plumbers/template/sidebar', $data, true);
		$data['content'] = $this->load->view($this->rootDir.'/authentication/login/index', $pagedata, true);
		$this->layout($data);
	}
	
	public function verification($id, $usertype='')
	{
		if($usertype!=''){
			if(!isset($this->config->item('usertype1')[$usertype])){
				redirect('');
			}
			
			$usertype 		= $this->config->item('usertype1')[$usertype];
			$usertypename 	= $this->config->item('usertype2')[$usertype];
		}else{
			$usertype 		= '';
			$usertypename 	= '';
		}
		
		$data 		= $this->Users_Model->verification($id);
		
		if($data){
			$this->session->unset_userdata('userid');
			$this->session->set_flashdata('success', 'Successfully Verified.');
		}else{
			$this->session->set_flashdata('error', 'Try Later.');
		}
		
		redirect('login/'.$usertypename); 
	}
	
	public function emailvalidation()
	{	
		$requestData 		= $this->input->post();
		$requestData['id'] 	= isset($requestData['id']) ? $requestData['id'] : '';
		$data 				= $this->Users_Model->emailvalidation($requestData);
		echo $data;
	}
}
