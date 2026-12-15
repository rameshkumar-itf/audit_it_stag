 <?php

	defined('BASEPATH') or exit('No direct script access allowed');



	require_once 'application/libraries/dompdf/autoload.inc.php';

	use Dompdf\Dompdf;


	#[\AllowDynamicProperties]
	class CC_Controller extends CI_Controller
	{

		public function __construct()

		{

			parent::__construct();


			// To ensure PHP session is started
			if (session_status() !== PHP_SESSION_ACTIVE) {
				session_start();
			}

			// Finds the current controller
			$current_class = strtolower($this->router->fetch_class());
			$current_dir   = strtolower($this->router->fetch_directory());

			$session_write_exceptions = ['login', 'logout', 'auth', 'registration'];

			//Close session for all controllers except the session_write_exceptions and registration flows
			if (!in_array($current_class, $session_write_exceptions) && strpos($current_dir, 'registration') === false) {
				session_write_close();
			}
			// parent::__construct();

			//  /*Session code by SP start*/

			//  if (session_status() === PHP_SESSION_ACTIVE) {  // Hihde by suresh sir mail
			//     //echo "Session is active <br>";

			//     if (!empty($_SESSION)) {
			//        /* echo "<pre>";
			//         print_r($_SESSION);
			//         echo "</pre>";*/
			//     } else {
			//         //echo "No session variables are currently set.<br>";
			//     }

			//     //  Skip session_write_close() for login/logout
			//     $current_class = $this->router->fetch_class();  
			//     $current_method = $this->router->fetch_method(); 

			//     // Add exceptions where session writing is needed
			//     $skip_controllers = ['login', 'logout', 'auth']; 

			//     if (!in_array(strtolower($current_class), $skip_controllers)) {
			//         // Only close session for other controllers
			//         session_write_close();
			//     } else {
			//         //echo "Skipping session_write_close() for $current_class<br>";
			//     }

			// } else {
			//     //echo "No active session<br>";
			// }



			/*Session code by SP end*/


			$this->load->model('CC_Model');

			$this->load->model('Users_Model');

			$this->load->model('Company_Model');

			$this->load->model('Installationtype_Model');

			$this->load->model('Audit_reason_model');

			$this->load->model('Managearea_Model');

			$this->load->model('Qualificationroute_Model');

			$this->load->model('Rates_Model');

			$this->load->model('Comment_Model');

			$this->load->model('Systemsettings_Model');

			$this->load->model('Auditor_Model');

			$this->load->model('Coc_Model');

			$this->load->model('Coc_Ordermodel');

			$this->load->model('Communication_Model');

			$this->load->model('Plumber_Model');

			$this->load->model('Paper_Model');

			$this->load->model('Noncompliance_Model');

			$this->load->model('Auditor_Reportlisting_Model');

			$this->load->model('Global_performance_Model');

			$this->load->model('Auditor_Comment_Model');

			$this->load->model('Diary_Model');

			$this->load->model('Resellers_Model');

			$this->load->model('Resellers_allocatecoc_Model');

			$this->load->model('Plumberperformance_Model');

			$this->load->model('Chat_Model');

			$this->load->model('Documentsletters_Model');

			$this->load->model('Message_Model');

			$this->load->model('Audit_reason_model');

			$this->load->model('Cpdtypesetup_Model');

			$this->load->model('Accounts_Model');

			$this->load->model('Disciplinary_Model');

			$this->load->model('Insuranceagencies_Model');

			/** added on 30-12-2025 for performance report cron */

			$this->load->model('Performancescore_Model');

			$this->load->model('FieldPerformanceLevels_model');

			$this->load->model('achievements_model');

			$this->load->model('Mycpd_Model');

			// $this->load->model('professionalbonus_model');
			$this->load->model('Professionalbonus_Model');

			$this->load->model('Image_library_model');



			$this->load->library('pdf');

			$this->load->library('phpqrcode/qrlib');



			$currenturl = current_url();

			$paymentarray = [

				base_url() . 'plumber/purchasecoc/index/paymentnotify',

				base_url() . 'company/purchasecoc/index/paymentnotify',

				base_url() . 'plumber/myaccounts/index/paymentnotify',

			];



			$segment1 = $this->uri->segment(1);
			$segment2 = $this->uri->segment(2);





			/* NEW CPD - 17/12/2022 */
			$this->settings = $this->Systemsettings_Model->getList('row');

			/* 07/10/2023 */
			$this->rootDir = '';
			// $subsource = $this->uri->segment(1);
			// $subsource_1 = $this->uri->segment(2);
			// if(isset($subsource) && (($subsource=='plumbers') || ($subsource_1=='plumbers'))){
			// 	$this->rootDir = 'plumbers/';
			// }
			// // print_r($this->rootDir);exit();

			// if(($this->rootDir!='') && ($this->rootDir=='plumbers/'))
			// {
			// 	$paymentarray = [

			// 		base_url().$this->rootDir.'plumber/purchasecoc/index/paymentnotify',

			// 		base_url().$this->rootDir.'company/purchasecoc/index/paymentnotify',

			// 		base_url().$this->rootDir.'plumber/myaccounts/index/paymentnotify',

			// 	];

			// }
			// echo $this->rootDir;

			/** Added for maintenance Mode  */
			$maintenance_exceptions = [
				'maintenance',
				'ajax',
				'webservice',
			];

			$current_method = strtolower($this->router->fetch_method());

			$is_public_registration = (
				$segment1 == 'plumber' &&
				$segment2 == 'registration' &&
				in_array($current_method, ['send_otp', 'verify_otp', 'process_payment', 'send_email_otp', 'verify_email_otp', 'paymentsuccess', 'paymentcancel', 'validate_data', 'mobilevalidation'])
			);
			// echo '<pre>';
			// print_r([
			//     'url' => $currenturl,
			//     'segment1' => $segment1,
			//     'segment2' => $this->uri->segment(2),
			//     'method' => $current_method,
			//     'is_public_registration' => $is_public_registration
			// ]);
			// exit;

			/* 26/11/2026 - common/import/PSCestimatesingle/<id> are admin only (after login) */
			if ($segment1 == 'common' && in_array(strtolower($segment2), ['cron', 'import']) && $current_method == 'pscestimatesingle') {
				$adminDetails = $this->getUserDetails();
				if (!$adminDetails || !in_array($adminDetails['type'], ['1', '2'])) redirect('');
			}

			if (!$is_public_registration && !in_array($currenturl, $paymentarray) && $segment1 != '' && $segment1 != 'login' && $segment1 != 'forgotpassword' && $segment1 != 'authentication' && $segment1 != 'ajax' && $segment1 != 'common' && $segment1 != 'webservice' && $segment1 != 'errors') $this->middleware();
			$this->rootDir = 'plumbers/';
		}



		public function layout1($data = [])
		{

			if (!isset($data['exception'])) $this->middleware('1');



			$this->load->view('template/layout1', $data);
		}



		public function layout2($data = [])

		{

			if (!isset($data['exception'])) $this->middleware();



			$data['userdata'] 					= $this->getUserDetails();
			$data['usercompany']        = $this->Company_Model->getList('row', ['id' => $data['userdata']['id'], 'type' => '4', 'status' => ['0', '1', '2']], ['userscompany']);


			$data['permission'] 				= ($data['userdata']['type'] == '2') ? $this->getUserPermission() : [];

			$data['performancestatus'] 			= ($data['userdata']['type'] == '3') ? $this->userperformancestatus() : '';

			$data['overallperformancestatus'] 	= ($data['userdata']['type'] == '3') ? $this->userperformancestatus(['overall' => '1']) : '';

			$data['provinceperformancestatus'] 	= ($data['userdata']['type'] == '3') ? $this->userperformancestatus(['province' => $data['userdata']['province']]) : '';



			if ($data['userdata']['type'] == '5') {

				$history = $this->Auditor_Model->getReviewHistoryCount(['auditorid' => $data['userdata']['id']]);

				$data['openaudits'] 	= $history['openaudits'];

				$data['auditorstatus'] 	= $data['userdata']['status'];
			} else {

				$data['openaudits'] 	= '';

				$data['auditorstatus'] 	= '';
			}



			if ($data['userdata']['type'] == '6') {

				$data['cocstock'] = $this->Coc_Model->getCOCList('count',  ['allocated_id' => $data['userdata']['id']]);
			} else {

				$data['cocstock'] 	= '';
			}



			$data['privlige_user_id'] 		= $this->config->item('privlige_user_id');
			$data['findar_url'] 		= $this->config->item('findar_url');

			$data['sidebar'] 		= $this->load->view('template/sidebar', $data, true);

			$this->load->view('template/layout2', $data);
		}



		public function middleware($type = '')

		{
			$userDetails = $this->getUserDetails();


			if ($type == '1') {

				if ($userDetails) {

					if ($userDetails['type'] == '1' || $userDetails['type'] == '2') {

						redirect('admin/dashboard/index');
					}/*elseif($userDetails['type']=='3'){
					/* Plumber Redesign - 07/02/2024 */
					/*$rootDir ='';
					if($this->rootDir!='')					
						$rootDir = $this->rootDir;
					if($userDetails['formstatus']=='1' && $userDetails['approvalstatus']=='1') {echo ($rootDir.'plumber/dashboard/index');exit;}//redirect($rootDir.'plumber/dashboard/index'); 
					elseif($userDetails['formstatus']=='1' && $userDetails['approvalstatus']=='0') {echo ($rootDir.'plumber/profile/index');exit;}//redirect($rootDir.'plumber/profile/index'); /* Changed on 03/08/2022 - previously redirects to dashboard */
					/*else {echo ($rootDir.'plumber/registration/index');exit;}//redirect($rootDir.'plumber/registration/index'); 
				}*/ elseif ($userDetails['type'] == '3') {

						$rootDir = '';
						if ($this->rootDir != '')
							$rootDir = $this->rootDir;

						if ($userDetails['formstatus'] == '1' && $userDetails['approvalstatus'] == '1') redirect('plumber/dashboard/index');

						elseif ($userDetails['formstatus'] == '1' && $userDetails['approvalstatus'] == '0') redirect('plumber/profile/index'); /* Changed after discussed with sentil & nantha - exist redirects to dashboard */

						// else redirect($rootDir . 'plumber/registration/index');
						else redirect('plumber/registration/index');
					} elseif ($userDetails['type'] == '4') {

						if ($userDetails['formstatus'] == '1') redirect('company/dashboard/index');

						else redirect('company/registration/index');
					} elseif ($userDetails['type'] == '5') {

						redirect('auditor/dashboard/index');
					} elseif ($userDetails['type'] == '6') {

						redirect('resellers/dashboard/index');
					}
				}
			} else {

				$segment1 = $this->uri->segment(1);
				$segment2 = $this->uri->segment(2);

				if (!$userDetails) {

					if ($segment1 == 'admin') {

						redirect('');
					} elseif ($segment1 == 'plumber') {

						if ($segment2 == 'register') {

							redirect('registration/plumber');
						} else {

							redirect('login/plumber');
						}
					} elseif ($segment1 == 'company') {

						redirect('login/company');
					} elseif ($segment1 == 'auditor') {

						redirect('login/auditor');
					} elseif ($segment1 == 'resellers') {

						redirect('login/resellers');
					} elseif ($segment1 == 'plumbers') {

						redirect('login/plumbers');
					}
				} else {

					if (($userDetails['type'] == '1'  || $userDetails['type'] == '2') && $segment1 != 'admin') {

						redirect('admin/plumber/index');
					} elseif ($userDetails['type'] == '3' && $segment1 != 'plumber' && $segment1 != 'plumbers') {

						if ($userDetails['formstatus'] == '1') redirect('plumber/profile/index');

						else redirect('plumber/registration/index');
					} elseif ($userDetails['type'] == '4' && $segment1 != 'company') {

						if ($userDetails['formstatus'] == '1') redirect('company/profile/index');

						else redirect('company/registration/index');
					} elseif ($userDetails['type'] == '5' && $segment1 != 'auditor') {

						redirect('auditor/profile/index');
					} elseif ($userDetails['type'] == '6' && $segment1 != 'resellers') {

						redirect('resellers/profile/index');
					}
				}
			}
		}



		public function getPageStatus($pagestatus = '')

		{

			if ($pagestatus == '' || $pagestatus == '1') {

				return '1';
			} else {

				return '0';
			}
		}



		public function getAuditorPageStatus($pagestatus = '')

		{

			if ($pagestatus == '' || $pagestatus == '1') {

				return '1';
			} else {

				return '2';
			}
		}



		public function getUserID($id = '')

		{

			$userDetails = $this->getUserDetails($id);



			if ($userDetails) {

				return $userDetails['id'];
			} else {

				return '';
			}
		}



		public function getUserDetails($id = '')

		{

			if ($id != '') {

				$userid = $id;
			} elseif ($this->session->has_userdata('userid')) {

				$userid = $this->session->userdata('userid');
			}



			if (isset($userid)) {

				$result = $this->Users_Model->getUserDetails('row', ['id' => $userid, 'status' => ['0', '1', '2']]);



				if ($result) {

					return $result;
				} else {

					return '';
				}
			} else {

				return '';
			}
		}



		public function getUserPermission()

		{

			return $this->Users_Model->getUserPermission($this->getUserID());
		}



		public function checkUserPermission($pagetype, $permissiontype, $redirect = '')

		{
			//echo $pagetype.'<br>';
			$userDetails = $this->getUserDetails();

			//echo '<pre>';print_r($userDetails);exit;

			if ($userDetails['type'] == '2') {

				$permission = $this->Users_Model->getUserPermission($this->getUserID());

				//echo '<pre>';print_r($permission);exit;



				$readpermission 	= explode(',', $permission['readpermission']);

				$writepermission 	= explode(',', $permission['writepermission']);


				//echo $pagetype.'<br>';
				if ($permissiontype == '1') {
					//echo '1';exit;

					if (!in_array($pagetype, $readpermission) && !in_array($pagetype, $writepermission)) {

						set_flash_message('error', 'Invalid Url');

						redirect('admin/dashboard/index');
					}
				}



				if ($permissiontype == '2') {
					//echo '2';exit;
					if (!in_array($pagetype, $writepermission)) {

						if ($redirect == '1') {

							set_flash_message('error', 'Invalid Url');

							redirect('admin/dashboard/index');
						}



						return false;
					} else {

						return true;
					}
				}

				if ($permissiontype == '3') {
					//echo '2';exit;
					if (!in_array($pagetype, $readpermission)) {

						if ($redirect == '1') {

							set_flash_message('error', 'Invalid Url');

							redirect('admin/dashboard/index');
						}



						return false;
					} else {

						return true;
					}
				}
			} else {

				return true;
			}
		}



		public function getNotification()

		{
			return $this->load->view('template/notification', '', true);
		}



		function parsestring($text)
		{

			$text = str_replace("\r\n", "\n", $text);
			$text = str_replace("\r", "\n", $text);



			$text = str_replace("\n", "\\n", $text);

			return $text;
		}



		/* 18-11-2026: $listingtype '1' = Non Compliance (default: non-compliances, statements, audits), '2' = PSAN */
		public function getInstallationTypeList($listingtype = '1')

		{

			$data = $this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => $listingtype]);



			if (count($data) > 0) return ['' => 'Select Installation Type'] + array_column($data, 'name', 'id');

			else return [];
		}



		public function getAuditreason()

		{

			$data = $this->Audit_reason_model->getList('all', ['status' => ['1']]);



			if (count($data) > 0) return array_column($data, 'reason', 'id');

			else return [];
		}



		public function getProvinceList()

		{

			$data = $this->Managearea_Model->getListProvince('all', ['status' => ['1']]);



			if (count($data) > 0) return ['' => 'Select Province'] + array_column($data, 'name', 'id');

			else return [];
		}

		public function getSuburbList()

		{

			$data = $this->Managearea_Model->getListSuburb('all', ['status' => ['1']]);

			if (count($data) > 0) return ['' => 'Select Suburb'] + array_column($data, 'name', 'id');

			else return [];
		}



		public function getQualificationRouteList()

		{

			$data = $this->Qualificationroute_Model->getList('all', ['status' => ['1']]);



			if (count($data) > 0) return ['' => 'Select Qualification Route'] + array_column($data, 'name', 'id');

			else return [];
		}



		public function getCompanyList()

		{

			$data = $this->Company_Model->getList('all', ['type' => '4', 'status' => ['1'], 'companystatus' => ['1']], ['users', 'usersdetail']);



			if (count($data) > 0) return ['' => 'Select Company'] + array_column($data, 'company', 'id');

			else return [];
		}


		public function getresellerCompanyList()

		{

			$data = $this->Company_Model->getList('all', ['type' => '6'], ['users', 'usersdetail']);



			if (count($data) > 0) return ['' => 'Select Company'] + array_column($data, 'company', 'id');

			else return [];
		}


		public function getPlumberPerformanceList()

		{

			$data = $this->Plumberperformance_Model->getList('all', ['status' => ['1']]);



			if (count($data) > 0) return array_column($data, 'type', 'id');

			else return [];
		}



		public function getRates($id)

		{

			$data = $this->Rates_Model->getList('row', ['id' => $id, 'status' => ['1']]);



			if ($data) return $data['amount'];

			else return '';
		}



		public function getAuditorPoints($id)

		{

			$data = $this->Global_performance_Model->getPointList('row', ['id' => $id]);



			if ($data) return $data['point'];

			else return '';
		}



		public function getWorkmanshipPoint()

		{

			return 	[

				'1' => $this->getAuditorPoints($this->config->item('verypoor')),

				'2' => $this->getAuditorPoints($this->config->item('poor')),

				'3' => $this->getAuditorPoints($this->config->item('good')),

				'4' => $this->getAuditorPoints($this->config->item('excellent')),

				'5' => $this->getAuditorPoints($this->config->item('fair'))

			];
		}



		public function getPlumberVerificationPoint()

		{

			return 	[

				'1' => $this->getAuditorPoints($this->config->item('plumberverificationyes')),

				'2' => $this->getAuditorPoints($this->config->item('plumberverificationno'))

			];
		}



		public function getCocVerificationPoint()

		{

			return 	[

				'1' => $this->getAuditorPoints($this->config->item('cocverificationyes')),

				'2' => $this->getAuditorPoints($this->config->item('cocverificationno'))

			];
		}



		public function getRollingAverage()

		{

			return $this->getAuditorPoints($this->config->item('rollingaverage'));
		}



		public function getPlumberRates()

		{

			return 	[

				'1' => $this->getRates($this->config->item('learner')),

				'2' => $this->getRates($this->config->item('assistant')),

				'3' => $this->getRates($this->config->item('operator')),

				'4' => $this->getRates($this->config->item('licensed'))

			];
		}



		public function getCityList()

		{

			$data = $this->Managearea_Model->getListCity('all', ['status' => ['1']]);



			if (count($data) > 0) return ['' => 'Select City'] + array_column($data, 'name', 'id');

			else return [];
		}



		public function getAuditorReportingList($userid)

		{

			$requestData = $this->input->post();

			$data = $this->Auditor_Reportlisting_Model->getList('all', ['status' => ['1'], 'user_id' => $userid]);



			if (count($data) > 0) return ['' => 'Select My Report Listings/Favourites'] + array_column($data, 'favour_name', 'id');

			else return [];
		}



		public function plumbercard($userid)

		{
			$data['user_id'] 			= $userid;

			$data['company'] 			= $this->getCompanyList();

			$data['designation2'] 		= $this->config->item('designation3');

			$data['specialisations'] 	= $this->config->item('specialisations');

			$data['settings'] 			= $this->Systemsettings_Model->getList('row');



			$data['result'] = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

			$roleType = (isset($data['result']) && !empty($data['result'])) ? $data['result']['type'] : '';
			$segment1 = $this->uri->segment(1);
			$dirName  = str_replace('/', '', $this->rootDir);
			if ($roleType == 3 && $segment1 == $dirName) {
				return $this->load->view('common/plumber/card_update_new', $data, true);
			} else {
				return $this->load->view('common/card', $data, true);
			}

			//return $this->load->view('common/card', $data, true) ;
			//return $this->load->view('common/plumber/card', $data, true) ;

		}

		public function plumbercardimage($userid)

		{
			$data['user_id'] 			= $userid;

			$data['company'] 			= $this->getCompanyList();

			$data['designation2'] 		= $this->config->item('designation3');

			$data['specialisations'] 	= $this->config->item('specialisations');

			$data['settings'] 			= $this->Systemsettings_Model->getList('row');



			$data['result'] = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

			return $this->load->view('common/card_image', $data, true);
			//return $this->load->view('common/plumber/card', $data, true) ;

		}



		public function plumberprofile($id, $pagedata = [], $extras = [])
		{

			$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress', 'documentsletters']);


			$plumberstatus = $result['plumberstatus'];

			$specialisation_update = $result['specialisations'];

			$old_email 		= $result['email'];
			$old_firstname 	= $result['name'];
			$old_surname 	= $result['surname'];

			$result2 = $this->Documentsletters_Model->getList('all', ['plumberid' => $id,]);

			/* 22/02/2023 */
			$registrationinvoice = $this->Accounts_Model->getList('row', ['user_id' => $id, 'inv_type' => '5']);
			if (!$result) {
				redirect($extras['redirect']);
			}

			if ($this->input->post()) {
				$requestData 					= 	$this->input->post();
				/*

			if(empty($requestData['designation']) || empty($requestData['designation2']) ){

		          	isset($requestData['email']) ? $logcontent['email'] = $requestData['email'] : '';

		          	isset($requestData['designation']) ? $logcontent['designation'] = $requestData['designation'] : '';

		          	isset($requestData['designation2']) ? $logcontent['designation2'] = $requestData['designation2'] : '';

		          	isset($requestData['registration_no']) ? $logcontent['registration_no'] = $requestData['registration_no'] : '';

		          	isset($requestData['pirbonline_regno']) ? $logcontent['pirbonline_regno'] = $requestData['pirbonline_regno'] : '';

		          	if($requestData['submit']=='approvalsubmit'){

		          		$logcontent['submit'] = $requestData['submit'];



		          	} 

		          	$msg = "<pre>".print_r($requestData, true)."</pre>";



		           mail('suresh@itflexsolutions.com', 'Designation check',$msg);

		           mail('senthilpandiyan@itflexsolutions.com', 'Designation check', $msg);

		          }

				  */

				//nonsubmit issue start

				/*if(!isset($requestData['plumberstatus']) && $plumberstatus=='0'){

			$this->db->update('users', ['status' => '1'], ['id' => $id]);

		  }*/

				//nonsubmit issue end 

				if (isset($requestData['plumberpreviousstatus']) && isset($requestData['plumberstatus']) && isset($requestData['plumberpreviousdesignation2']) && isset($requestData['designation2'])) {



					if ($requestData['plumberpreviousstatus'] != $requestData['plumberstatus'] || $requestData['plumberpreviousdesignation2'] != $requestData['designation2']) {

						$statusdata = [

							'plumber_id'         => $id,

							'old_plumber_status' => $this->config->item('plumberstatus')[$requestData['plumberpreviousstatus']],

							'plumber_status'     => $this->config->item('plumberstatus')[$requestData['plumberstatus']],

							'old_designation'    => $this->config->item('designation2')[$requestData['plumberpreviousdesignation2']],

							'designation'        => $this->config->item('designation2')[$requestData['designation2']],

							'created_by'         => $this->getUserID(),

							'created_at'         => date('Y-m-d H:i:s'),

						];



						$this->db->insert('plumber_status_log', $statusdata);
					}
				}



				if ($requestData['submit'] == 'submit' && isset($pagedata['formstatus']) && $pagedata['formstatus'] == '0') {

					$requestData['formstatus'] = '1';

					$requestData['status'] = '1';

					$status = $requestData['status'] = '1';

					$plumberstatus = $requestData['plumberstatus'] = '0';

					$this->db->update('users_detail', ['status' => $plumberstatus], ['id' => $id]);
				}

				$requestData['user_id'] 		= 	$id;

				$requestData['commonaction'] 	= 	'1';

				$userdata 						= 	$this->getUserDetails($id);



				// if (isset($requestData['coc_purchase_limit']) && $requestData['coc_purchase_limit'] > 0) {
				// Skip COC stock validation for Deceased (4) and Resigned (5)
				if (
					isset($requestData['coc_purchase_limit']) &&
					$requestData['coc_purchase_limit'] > 0 &&
					(!isset($requestData['plumberstatus']) || !in_array($requestData['plumberstatus'], ['4', '5']))
				) {

					$currentcoclimit	= $result['coc_purchase_limit'];

					$coclimit 			= $requestData['coc_purchase_limit'];

					$userpaperstock 	= $this->Paper_Model->getList('count', ['nococstatus' => '2', 'userid' => $id]);

					$orderquantity 		= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $id]);

					$userorderstock 	= array_sum(array_column($orderquantity, 'quantity'));

					// $plumberstock		= ($userpaperstock + $userorderstock);

 					/** added on 29-10-2026 */
					$plumberstockqty    = $this->Coc_Ordermodel->getCocAvailable($id);
					$plumberallocated   = $plumberstockqty['allocated_plumber']+$plumberstockqty['allocated_customer'];
					$pending_paper_orders	= $plumberstockqty['pending_paper_orders'];
					$plumberstock		= $plumberallocated+$pending_paper_orders;


					if ($coclimit < $plumberstock) {

						// set_flash_message('error', 'Plumber already has ' . $userpaperstock . ' coc without logged and ' . $userorderstock . ' coc waiting for approval.');

						// redirect($extras['redirect']);

						// set_flash_message('error', 'Plumber already has ' . $userpaperstock . ' coc without logged and ' . $userorderstock . ' coc waiting for approval. Please increase the COC Purchase Limit to continue.');
						set_flash_message('error', 'Plumber already has ' . $plumberallocated . ' coc without logged and ' . $pending_paper_orders . ' coc waiting for approval. Please increase the COC Purchase Limit to continue.');
						redirect($extras['redirect']);

					} else {

						// $stockcount = $coclimit - $plumberstock;
						$stockcount = $coclimit -$plumberstock;
						$this->Coc_Model->actionCocCount(['count' => $stockcount, 'user_id' => $id]);

					}
				}



				if (isset($requestData['plumberstatus']) && $requestData['plumberstatus'] != '7' && $requestData['plumberpreviousstatus'] == '7') {

					$diaryparam = ($extras['roletype'] == '1') ? ['adminid' => $this->getUserID(), 'type' => '1'] : ['type' => '1'];

					$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $id, 'message' => 'system has changed CPD Exemption status to' . $this->config->item('plumberstatus')[$requestData['plumberstatus']]] + $diaryparam);
				}



				unset($requestData['plumberpreviousstatus']);

				if (empty($requestData['qualification_year']) && empty($requestData['designation'])) {

					if (isset($result['qualification_year'])) 	$requestData['qualification_year'] = $result['qualification_year'];

					if (isset($result['designation'])) 	        $requestData['designation'] 		= $result['designation'];
				}



				if (!isset($requestData['specialisations'])) {

					$requestData['plumber_profile'] = 'plumber_profile';
					if (!isset($requestData['nospecialisations']))
						$requestData['specialisations'] = $specialisation_update;
					else
						$requestData['specialisations'] = '';
				}



				if (isset($pagedata['nonsubmitaction'])) 	        $requestData['nonsubmitaction'] 		= $pagedata['nonsubmitaction'];
				// echo"<pre>";
				// print_r($requestData);die;

				if (
					isset($requestData['approvalsubmit']) &&
					$requestData['approvalsubmit'] == 'approvalsubmit' &&
					isset($requestData['approval_status']) &&
					$requestData['approval_status'] == '1' &&
					isset($result['plumberstatus']) &&
					$result['plumberstatus'] == '0' &&
					isset($requestData['designation']) &&
					$requestData['designation'] == '4'
				) {
					// Licensed Plumber -> Registered Plumber
					$requestData['designation']  = '5';
					$requestData['designation2'] = '5';
				}
				$plumberdata 	=  $this->Plumber_Model->action($requestData);



				// plumber profile details update to the Findar Database.

				if ($result['findardb_id']) {

					$apiData['name']   		= $requestData['name'];

					$apiData['surname']     = $requestData['surname'];

					$apiData['designation'] = $requestData['designation2'];

					$apiData['id']          = $result['findardb_id'];



					$findar_api_url = $this->config->item('findar_api_url');



					$url = $findar_api_url . 'auditit_plumber_profile_update';



					$output = $this->curlfindarRequest($url, 'POST', $apiData);
				}



				if (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'applications' && isset($plumberdata['registration_no']) && !isset($requestData['pirbonline_registration'])) {


					/* 12/10/2023 */
					if (isset($requestData['lmsregistration']) && ($requestData['lmsregistration'] == '1')) {



						$curlData['firstname'] 	= $requestData['name'];

						$curlData['surname'] 	= $requestData['surname'];

						// $curlData['username'] 	= $plumberdata['registration_no'];

						//$curlData['password'] 	= $userdata['password_raw'];

						$curlData['email'] 		= $userdata['email'];

						$curlData['nickname'] 	= $plumberdata['registration_no'];

						$curlData['userid'] 	= $id;

						$this->lmscurl($curlData);
					}
				} elseif (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'applications' && isset($plumberdata['registration_no']) && (isset($requestData['lmsregistration']) && $requestData['lmsregistration'] == '2')) {/* 12/10/2023 */

					$curlData['userid'] 	= $id;

					$curlData['lms_status'] = '0';

					$this->lmscurlaction($curlData);
				}



				if (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'applications' && isset($requestData['pirbonline_registration']) && $requestData['pirbonline_registration'] == '1' && empty($result['pirbonline_regno'])) { //out

					$curlData['firstname'] 	= $result['name'];

					$curlData['surname'] 	= $result['surname'];

					$curlData['email'] 		= $userdata['email'];

					$curlData['password'] 	= $this->generatePassword(8); //$userdata['password_raw'];

					$curlData['username'] 	= $result['name'] . $result['surname'];

					$curlData['nickname'] 	= $result['name'];

					$curlData['userid'] 	= $id;

					$this->pirbonline_curl($curlData); //register

				}

				if (isset($requestData['email']) && $old_email != $requestData['email'] && ($result['pirbonline_regno'])) {

					$curlData['email'] 		= $requestData['email'];

					$curlData['password'] 	= $this->generatePassword(8); //$userdata['password_raw'];

					$curlData['userid'] 	= $requestData['pirbonline_regno'];

					$this->pirbonline_curlupdate($curlData); //update

				}

				if ($plumberdata) {
					if (isset($plumberdata['usersdetailid']) && ($plumberdata['usersdetailid'] != '')) {
						if (isset($requestData['name']) && isset($requestData['surname']) && ($old_firstname != $requestData['name'] || $old_surname != $requestData['surname']) && ($result['pirbonline_regno'])) {
							$curlData1['firstname']  = $requestData['name'];
							$curlData1['surname']    = $requestData['surname'];
							$curlData1['userid']     = $requestData['pirbonline_regno'];

							$this->pirbonline_curlupdatename($curlData1); //(Disabled on staging only)
						}
					}
				}

				/*if (isset($requestData['firstname']) && isset($requestData['surname']) && ($old_firstname != $requestData['firstname'] || $old_surname != $requestData['surname']) && ($result['pirbonline_regno'])) {
		        $curlData['firstname']  = $requestData['firstname'];
		        $curlData['surname']    = $requestData['surname'];
		        $curlData['userid']     = $requestData['pirbonline_regno'];

		        $this->pirbonline_curlupdatename($curlData); 
		    }*/


				/*if(isset($requestData['submit']) && $requestData['submit']=='approvalsubmit'){*/
				if (isset($requestData['approvalsubmit']) && $requestData['approvalsubmit'] == 'approvalsubmit') {

					$commentdata 	=  $this->Comment_Model->action($requestData);
				}



				if ($plumberdata || (isset($commentdata) && $commentdata)) {

					$data		= '1';

					$message 	= 'Plumber ' . (($id == '') ? 'created' : 'application submitted') . ' successfully.';
				}

				//echo "plumberdata-";print_r($plumberdata);

				//echo "data-".print_r($data);die;

				if (isset($data)) {

					//echo "<pre>";print_r($requestData);die;

					$settingsdetail = $this->Systemsettings_Model->getList('row');

					/*if(isset($requestData['submit']) && $requestData['submit']=='approvalsubmit'){*/
					if (isset($requestData['approvalsubmit']) && $requestData['approvalsubmit'] == 'approvalsubmit') {

						// 				 echo '<pre>';
						// print_r($requestData);
						// exit;

						if (isset($requestData['approval_status'])) {

							$diaryparam = ($extras['roletype'] == '1') ? ['adminid' => $this->getUserID(), 'type' => '1'] : [];

							if ($requestData['approval_status'] == '1') {

								//remove duplicate regected applications
								$this->Plumber_Model->remove_duplicate_applications('remove', ['type' => '3', 'approvalstatus' => ['2'], 'status' => ['1', '2'], 'email' => $result['email']], ['users', 'usersdetail', 'usersplumber']);


								$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $id, 'action' => '2'] + $diaryparam);

								/* NEW DESIGN - Admin Notification - 09/11/2023 */
								$adminnotification = $this->Communication_Model->getList('row', ['id' => '5', 'msgstatus' => '1']);

								if ($adminnotification) {
									$postdata['notification_id']    = '5';
									$postdata['plumber_id']         = $id;
									$body    = [
										'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname']),
										'{email}'             				=> $result['email']
									];

									$postdata['body'] = serialize($body);

									$this->Communication_Model->admin_notification_action($postdata);
								}
								/* NEW DESIGN - Admin Notification - End */



								$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '5', 'emailstatus' => '1']);



								if ($notificationdata) {

									$body 	= str_replace(['{Plumbers Name and Surname}', '{email}'], [$result['name'] . ' ' . $result['surname'], $result['email']], $notificationdata['email_body']);

									$token = $this->Users_Model->generatePlumberResetToken($id, '');

									$resetLink = base_url('reset_password/' . $token);

									// Replace existing password text with create password link
									$body = str_replace(
										'Password*:&nbsp; As chosen at the time of registration',
										'Password*: <a href="' . $resetLink . '">Create Your Password</a>',
										$body
									);



									$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body, '', 'giridharan@itflexians.com');
								}



								if ($settingsdetail && $settingsdetail['otp'] == '1') {

									$smsdata 	= $this->Communication_Model->getList('row', ['id' => '5', 'smsstatus' => '1']);



									if ($smsdata) {

										$sms = str_replace(['{primary email}'], [$result['email']], $smsdata['sms_body']);

										$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
									}
								}
							} elseif ($requestData['approval_status'] == '2') {

								$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $id, 'action' => '3'] + $diaryparam);

								/* NEW DESIGN - Admin Notification - 09/11/2023 */
								$adminnotification = $this->Communication_Model->getList('row', ['id' => '6', 'msgstatus' => '1']);

								if ($adminnotification) {
									$postdata['notification_id']    = '6';
									$postdata['plumber_id']         = $id;
									$body    = [
										'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname'])
									];

									$postdata['body'] = serialize($body);

									$this->Communication_Model->admin_notification_action($postdata);
								}
								/* NEW DESIGN - Admin Notification - End */

								$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '6', 'emailstatus' => '1']);



								if ($notificationdata) {

									$body 	= str_replace(['{Plumbers Name and Surname}'], [$result['name'] . ' ' . $result['surname']], $notificationdata['email_body']);

									$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body, '', 'giridharan@itflexians.com');
								}



								if ($settingsdetail && $settingsdetail['otp'] == '1') {

									$smsdata 	= $this->Communication_Model->getList('row', ['id' => '6', 'smsstatus' => '1']);



									if ($smsdata) {

										$sms = $smsdata['sms_body'];

										$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
									}
								}
							}
						}
					}



					if (isset($requestData['designation2']) && $requestData['designation2'] != $result['designation']) {


						/* NEW DESIGN - Admin Notification - 09/11/2023 */
						$adminnotification = $this->Communication_Model->getList('row', ['id' => '7', 'msgstatus' => '1']);

						if ($adminnotification) {
							$postdata['notification_id']    = '7';
							$postdata['plumber_id']         = $id;
							$body    = [
								'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname'])
							];

							$postdata['body'] = serialize($body);

							$this->Communication_Model->admin_notification_action($postdata);
						}
						/* NEW DESIGN - Admin Notification - End */

						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '7', 'emailstatus' => '1']);



						if ($notificationdata) {

							$body 	= str_replace(['{Plumbers Name and Surname}'], [$result['name'] . ' ' . $result['surname']], $notificationdata['email_body']);

							$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body);
						}



						if ($settingsdetail && $settingsdetail['otp'] == '1') {

							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '7', 'smsstatus' => '1']);



							if ($smsdata) {

								$sms = $smsdata['sms_body'];

								$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
							}
						}
					}



					if (isset($requestData['plumberstatus']) && $requestData['plumberstatus'] != $result['plumberstatus']) {

						/* NEW DESIGN - Admin Notification - 09/11/2023 */
						$adminnotification = $this->Communication_Model->getList('row', ['id' => '24', 'msgstatus' => '1']);

						if ($adminnotification) {
							$postdata['notification_id']    = '24';
							$postdata['plumber_id']         = $id;
							$body    = [
								'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname'])
							];

							$postdata['body'] = serialize($body);

							$this->Communication_Model->admin_notification_action($postdata);
						}
						/* NEW DESIGN - Admin Notification - End */

						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '24', 'emailstatus' => '1']);



						if ($notificationdata) {

							$body 	= str_replace(['{Plumbers Name and Surname}'], [$result['name'] . ' ' . $result['surname']], $notificationdata['email_body']);

							$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body);
						}



						if ($settingsdetail && $settingsdetail['otp'] == '1') {

							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '24', 'smsstatus' => '1']);



							if ($smsdata) {

								$sms = $smsdata['sms_body'];

								$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
							}
						}
					}



					if (isset($requestData['submit']) && $requestData['submit'] != 'approvalsubmit') {

						$diaryparam = ($extras['roletype'] == '1') ? ['adminid' => $this->getUserID(), 'type' => '1'] : ['type' => '2'];

						$this->CC_Model->diaryactivity(['plumberid' => $id, 'action' => '4'] + $diaryparam);
					}



					set_flash_message('success', $message);
				} else {

					set_flash_message('error', 'Try Later.');
				}



				redirect($extras['redirect']);
			}



			$userid			= 	$result['id'];



			if ($pagedata['roletype'] == '3') {

				$pagedata['pirbmessages'] 	= $this->Message_Model->getcustom_messages('all', ['readby_id' => $id, 'groups' => '1']);

				$pagedata['pirbmsgcount'] 	= $this->Message_Model->getcustom_messages('count', ['readby_id' => $id, 'groups' => '1']);
			}



			$pagedata['notification'] 		= $this->getNotification();

			$pagedata['province'] 			= $this->getProvinceList();

			$pagedata['city'] 				= $this->getCityList();

			$pagedata['suburb'] 				= $this->getSuburbList();

			$pagedata['qualificationroute'] = $this->getQualificationRouteList();

			$pagedata['plumberrates'] 		= $this->getPlumberRates();

			$pagedata['company'] 			= $this->getCompanyList();

			$pagedata['card'] 				= $this->plumbercard($userid);



			$pagedata['titlesign'] 			= $this->config->item('titlesign');

			$pagedata['gender'] 			= $this->config->item('gender');

			$pagedata['racial'] 			= $this->config->item('racial');

			$pagedata['yesno'] 				= $this->config->item('yesno');

			$pagedata['othernationality'] 	= $this->config->item('othernationality');

			$pagedata['nationality_options'] 		= $this->config->item('nationality');

			$pagedata['homelanguage'] 		= $this->config->item('homelanguage');

			$pagedata['disability'] 		= $this->config->item('disability');

			$pagedata['citizen'] 			= $this->config->item('citizen');

			$pagedata['deliverycard'] 		= $this->config->item('deliverycard');

			$pagedata['employmentdetail'] 	= $this->config->item('employmentdetail');

			$pagedata['qualificationtype'] 	= $this->config->item('qualificationtype');

			$pagedata['userid'] 			= $userid;

			$pagedata['result'] 			= $result;

			$pagedata['result2'] 			= $result2;



			$pagedata['designation2'] 		= $this->config->item('designation2');

			$pagedata['designation4'] 		= $this->config->item('designation4');

			$pagedata['applicationstatus'] 	= $this->config->item('applicationstatus');

			$pagedata['approvalstatus'] 	= $this->config->item('approvalstatus');

			$pagedata['rejectreason'] 		= $this->config->item('rejectreason');

			$pagedata['plumberstatus'] 		= $this->config->item('plumberstatus');

			$pagedata['specialisations'] 	= $this->config->item('specialisations');

			$pagedata['comments'] 			= $this->Comment_Model->getList('all', ['user_id' => $id]);

			$pagedata['defaultsettings'] 	= $this->Systemsettings_Model->getList('row');

			$pagedata['checkpermission'] 	= $this->checkUserPermission('18', '2');

			$pagedata['menu']				= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

			/* 22/02/2023 */
			$pagedata['registrationinvoice'] =  $registrationinvoice;

			/* 03/12/2024 */
			$pagedata['disciplinaries'] 			= $this->Disciplinary_Model->getList('all', ['user_id' => $id, 'status' => ['1']]);
			$pagedata['checkpermission'] 			= $this->checkUserPermission('18', '2');

			/** new dahboard design 09-04-2026 */
			$pagedata['headertitle'] 			= 'My Profile Page';
			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();


			/*  Start - ID card - 25/01/2023 */
			$dataCard['user_id'] 			= $id;
			$dataCard['company'] 			= $this->getCompanyList();
			$dataCard['designation22'] 		= $this->config->item('designation3');
			$dataCard['specialisations'] 	= $this->config->item('specialisations');
			$dataCard['settings'] 			= $this->Systemsettings_Model->getList('row');

			$dataCard['result'] = $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber', 'company']);
			$pagedata['cardImage'] = $this->load->view('common/plumber/card', (isset($dataCard) ? $dataCard : ''), true);

			/* End */

			$data['plugins']				= ['validation', 'datepicker', 'inputmask', 'select2', 'sweetalert', 'lightbox', 'datatables'];
			$segment1 = $this->uri->segment(1);
			if ($segment1 == 'plumber') {
				if (isset($extras['_ajax']) && $extras['_ajax'] == '1') {
					$data['content'] 				= $this->load->view('plumbers/plumber/profile/index', (isset($pagedata) ? $pagedata : ''), true);
					$this->layout($data);
				} else {
					$data['content'] 				= $this->load->view('common/plumber/profile', (isset($pagedata) ? $pagedata : ''), true);
					$this->layout2($data);
				}
			} else {
				$data['content'] 				= $this->load->view('common/plumber/profile', (isset($pagedata) ? $pagedata : ''), true);

				$this->layout2($data);
			}
		}

		// public function plumberprofile($id, $pagedata = [], $extras = [])
		// {
		// 	//edit
		// 	$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress', 'documentsletters']);
		// 	$plumberstatus = $result['plumberstatus'];
		// 	$specialisation_update = $result['specialisations'];
		// 	$old_email = $result['email'];
		// 	$old_firstname 	= $result['name'];/* 22/09/2023 */
		// 	$old_surname 	= $result['surname'];/* 22/09/2023 */
		// 	$result2 = $this->Documentsletters_Model->getList('all', ['plumberid' => $id,]);

		// 	/* 13/03/2023 */
		// 	$registrationinvoice = $this->Accounts_Model->getList('row', ['user_id' => $id, 'inv_type' => '5']);
		// 	if (!$result) {
		// 		redirect($extras['redirect']);
		// 	}

		// 	if ($this->input->post()) {

		// 		$requestData 					= 	$this->input->post();

		// 		/* //commented for status updated fro non-submitted plumber when click save on admin side 16/06/2026
		// 	if(!isset($requestData['plumberstatus']) && $plumberstatus=='0'){
		// 		$this->db->update('users', ['status' => '1'], ['id' => $id]);
		// 	}
		// 	*/


		// 		if (isset($requestData['plumberpreviousstatus']) && isset($requestData['plumberstatus']) && isset($requestData['plumberpreviousdesignation2']) && isset($requestData['designation2'])) {

		// 			if ($requestData['plumberpreviousstatus'] != $requestData['plumberstatus'] || $requestData['plumberpreviousdesignation2'] != $requestData['designation2']) {
		// 				$statusdata = [
		// 					'plumber_id'         => $id,
		// 					'old_plumber_status' => $this->config->item('plumberstatus')[$requestData['plumberpreviousstatus']],
		// 					'plumber_status'     => $this->config->item('plumberstatus')[$requestData['plumberstatus']],
		// 					'old_designation'    => $this->config->item('designation2')[$requestData['plumberpreviousdesignation2']],
		// 					'designation'        => $this->config->item('designation2')[$requestData['designation2']],
		// 					'created_by'         => $this->getUserID(),
		// 					'created_at'         => date('Y-m-d H:i:s'),
		// 				];

		// 				$this->db->insert('plumber_status_log', $statusdata);
		// 			}
		// 		}

		// 		if ($requestData['submit'] == 'submit' && isset($pagedata['formstatus']) && $pagedata['formstatus'] == '0') {
		// 			$requestData['formstatus'] = '1';
		// 			$requestData['status'] = '1';
		// 			$status = $requestData['status'] = '1';
		// 			$plumberstatus = $requestData['plumberstatus'] = '0';
		// 			$this->db->update('users_detail', ['status' => $plumberstatus], ['id' => $id]);
		// 		}
		// 		$requestData['user_id'] 		= 	$id;
		// 		$requestData['commonaction'] 	= 	'1';
		// 		$userdata						= 	$this->getUserDetails($id);


		// 		if (isset($requestData['coc_purchase_limit']) && $requestData['coc_purchase_limit'] > 0) {
		// 			$currentcoclimit	= $result['coc_purchase_limit'];
		// 			$coclimit 			= $requestData['coc_purchase_limit'];
		// 			$userpaperstock 	= $this->Paper_Model->getList('count', ['nococstatus' => '2', 'userid' => $id]);
		// 			$orderquantity 		= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $id]);
		// 			$userorderstock 	= array_sum(array_column($orderquantity, 'quantity'));
		// 			$plumberstock		= ($userpaperstock + $userorderstock);

		// 			if ($coclimit < $plumberstock) {

		// 				set_flash_message('error', 'Plumber already has ' . $userpaperstock . ' coc without logged and ' . $userorderstock . ' coc waiting for approval.');

		// 				redirect($extras['redirect']);
		// 			} else {
		// 				$stockcount = $coclimit - $plumberstock;
		// 			}

		// 			$this->Coc_Model->actionCocCount(['count' => $stockcount, 'user_id' => $id]);
		// 		}

		// 		if (isset($requestData['plumberstatus']) && $requestData['plumberstatus'] != '7' && $requestData['plumberpreviousstatus'] == '7') {
		// 			$diaryparam = ($extras['roletype'] == '1') ? ['adminid' => $this->getUserID(), 'type' => '1'] : ['type' => '1'];
		// 			//print_r($diaryparam);die;
		// 			$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $id, 'message' => 'system has changed CPD Exemption status to' . $this->config->item('plumberstatus')[$requestData['plumberstatus']]] + $diaryparam);
		// 		}
		// 		unset($requestData['plumberpreviousstatus']);
		// 		if (empty($requestData['qualification_year']) && empty($requestData['designation'])) {
		// 			if (isset($result['qualification_year'])) 	$requestData['qualification_year'] = $result['qualification_year'];
		// 			if (isset($result['designation'])) 	        $requestData['designation'] 		= $result['designation'];
		// 		}
		// 		/* 01/03/2024 */
		// 		/*if(!isset($requestData['specialisations'])){
		//         	 $requestData['specialisations'] = $specialisation_update; 
		//         	 $requestData['plumber_profile'] = 'plumber_profile';           	 
		//         	}*/
		// 		if (!isset($requestData['specialisations'])) {
		// 			$requestData['plumber_profile'] = 'plumber_profile';
		// 			if (!isset($requestData['nospecialisations']))
		// 				$requestData['specialisations'] = $specialisation_update;
		// 			else
		// 				$requestData['specialisations'] = '';
		// 		}
		// 		if (isset($pagedata['nonsubmitaction'])) 	        $requestData['nonsubmitaction'] 		= $pagedata['nonsubmitaction'];

		// 		if (
		// 			isset($requestData['approvalsubmit']) &&
		// 			$requestData['approvalsubmit'] == 'approvalsubmit' &&
		// 			isset($requestData['approval_status']) &&
		// 			$requestData['approval_status'] == '1' &&
		// 			isset($result['plumberstatus']) &&
		// 			$result['plumberstatus'] == '0' &&
		// 			isset($requestData['designation']) &&
		// 			$requestData['designation'] == '4'
		// 		) {
		// 			// Licensed Plumber -> Registered Plumber
		// 			$requestData['designation']  = '5';
		// 			$requestData['designation2'] = '5';
		// 		}
		// 		$plumberdata 	=  $this->Plumber_Model->action($requestData);

		// 		// plumber profile details update to the Findar Database.
		// 		if ($result['findardb_id']) {
		// 			$apiData['name']   		= $requestData['name'];
		// 			$apiData['surname']     = $requestData['surname'];
		// 			$apiData['designation'] = $requestData['designation2'];
		// 			$apiData['id']          = $result['findardb_id'];

		// 			$findar_api_url = $this->config->item('findar_api_url');

		// 			$url = $findar_api_url . 'auditit_plumber_profile_update';

		// 			$output = $this->curlfindarRequest($url, 'POST', $apiData);
		// 		}

		// 		if (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'applications' && isset($plumberdata['registration_no']) && !isset($requestData['pirbonline_registration'])) {
		// 			/* 12/10/2023 */
		// 			if (isset($requestData['lmsregistration']) && ($requestData['lmsregistration'] == '1')) {
		// 				$curlData['firstname'] 	= $requestData['name'];
		// 				$curlData['surname'] 	= $requestData['surname'];
		// 				// $curlData['username'] 	= $plumberdata['registration_no'];
		// 				$curlData['password'] 	= $this->generatePassword(8); //$userdata['password_raw'];
		// 				$curlData['email'] 		= $userdata['email'];
		// 				$curlData['nickname'] 	= $plumberdata['registration_no'];
		// 				$curlData['userid'] 	= $id;
		// 				$this->lmscurl($curlData);
		// 			}
		// 		} elseif (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'applications' && isset($plumberdata['registration_no']) && (isset($requestData['lmsregistration']) && $requestData['lmsregistration'] == '2')) {/* 12/10/2023 */
		// 			$curlData['userid'] 	= $id;
		// 			$curlData['lms_status'] = '0';
		// 			$this->lmscurlaction($curlData);
		// 		}

		// 		if (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'applications' && isset($requestData['pirbonline_registration']) && $requestData['pirbonline_registration'] == '1' && empty($result['pirbonline_regno'])) { //out
		// 			$curlData['firstname'] 	= $result['name'];
		// 			$curlData['surname'] 	= $result['surname'];
		// 			$curlData['email'] 		= $userdata['email'];
		// 			$curlData['password'] 	= $this->generatePassword(8); //$userdata['password_raw'];
		// 			$curlData['username'] 	= $result['name'] . $result['surname'];
		// 			$curlData['nickname'] 	= $result['name'];
		// 			$curlData['userid'] 	= $id;
		// 			$this->pirbonline_curl($curlData); //register
		// 		}
		// 		if (isset($requestData['email']) && $old_email != $requestData['email'] && ($result['pirbonline_regno'])) {
		// 			$curlData['email'] 		= $requestData['email'];
		// 			$curlData['password'] 	= $this->generatePassword(8); //$userdata['password_raw'];
		// 			$curlData['userid'] 	= $requestData['pirbonline_regno'];
		// 			$this->pirbonline_curlupdate($curlData); //update
		// 		}
		// 		/* 22/09/2023 */
		// 		if ($plumberdata) {
		// 			if (isset($plumberdata['usersdetailid']) && ($plumberdata['usersdetailid'] != '')) {
		// 				if (isset($requestData['name']) && isset($requestData['surname']) && ($old_firstname != $requestData['name'] || $old_surname != $requestData['surname']) && ($result['pirbonline_regno'])) {
		// 					$curlData1['firstname']  = $requestData['name'];
		// 					$curlData1['surname']    = $requestData['surname'];
		// 					$curlData1['userid']     = $requestData['pirbonline_regno'];

		// 					$this->pirbonline_curlupdatename($curlData1);
		// 				}
		// 			}
		// 		}

		// 		/* Changed on 25/07/2022 - 2nd on 02/08/2022 */
		// 		//if(isset($requestData['submit']) && $requestData['submit']=='approvalsubmit'){
		// 		if (isset($requestData['approvalsubmit']) && $requestData['approvalsubmit'] == 'approvalsubmit') {
		// 			$commentdata 	=  $this->Comment_Model->action($requestData);
		// 		}

		// 		if ($plumberdata || (isset($commentdata) && $commentdata)) {
		// 			$data		= '1';
		// 			$message 	= 'Plumber ' . (($id == '') ? 'created' : 'application submitted') . ' successfully.';
		// 		}

		// 		if (isset($data)) {
		// 			$settingsdetail = $this->Systemsettings_Model->getList('row');

		// 			/* Comment on 25/07/2022 - 2nd on 02/08/2022 */
		// 			//if(isset($requestData['submit']) && $requestData['submit']=='approvalsubmit'){
		// 			if (isset($requestData['approvalsubmit']) && $requestData['approvalsubmit'] == 'approvalsubmit') {
		// 				if (isset($requestData['approval_status'])) {
		// 					$diaryparam = (isset($extras['roletype']) && ($extras['roletype'] == '1')) ? ['adminid' => $this->getUserID(), 'type' => '1'] : [];
		// 					if ($requestData['approval_status'] == '1') {
		// 						//remove duplicate regected applications
		// 						$this->Plumber_Model->remove_duplicate_applications('remove', ['type' => '3', 'approvalstatus' => ['2'], 'status' => ['1', '2'], 'email' => $result['email']], ['users', 'usersdetail', 'usersplumber']);
		// 						$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $id, 'action' => '2'] + $diaryparam);

		// 						/* NEW DESIGN - Admin Notification - 07/02/2024 */
		// 						$adminnotification = $this->Communication_Model->getList('row', ['id' => '5', 'msgstatus' => '1']);
		// 						if ($adminnotification) {
		// 							$postdata['notification_id']    = '5';
		// 							$postdata['plumber_id']         = $id;
		// 							$body    = [
		// 								'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname']),
		// 								'{email}'             		=> $result['email']
		// 							];
		// 							$postdata['body'] = serialize($body);
		// 							$this->Communication_Model->admin_notification_action($postdata);
		// 						}
		// 						/* NEW DESIGN - Admin Notification - End */

		// 						// Generate account activation token & send activation email
		// 						$activation_token = md5(uniqid(rand(), true));
		// 						$this->db->update('users', ['access_token' => $activation_token], ['id' => $id]);
		// 						$activation_link  = base_url('activate/' . $activation_token);

		// 						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '5', 'emailstatus' => '1']);

		// 						if ($notificationdata) {
		// 							$body 	= str_replace(['{Plumbers Name and Surname}', '{email}'], [$result['name'] . ' ' . $result['surname'], $result['email']], $notificationdata['email_body']);
		// 							$body  .= "<br><br><strong>Action Required to Activate Your Profile:</strong><br>";
		// 							$body  .= "Please click the link below to set your password and activate your PIRB Online profile:<br>";
		// 							$body  .= "<a href='" . $activation_link . "' style='background:#28a745;color:#fff;padding:10px 18px;text-decoration:none;border-radius:5px;display:inline-block;margin-top:10px;'>Activate Account & Set Password</a><br><br>";
		// 							$body  .= "Or copy and paste this URL into your browser: " . $activation_link;

		// 							$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body);
		// 						} else {
		// 							$subject = "PIRB Application Approved - Activate Your Profile";
		// 							$body    = "Dear " . $result['name'] . " " . $result['surname'] . ",<br><br>"
		// 								. "Your PIRB Plumber Registration Application has been approved!<br><br>"
		// 								. "Please click the link below to set your password and activate your account:<br>"
		// 								. "<a href='" . $activation_link . "'>Activate Account & Set Password</a><br><br>"
		// 								. "Thank you,<br>Plumbing Industry Registration Board (PIRB)";
		// 							$this->CC_Model->sentMail($result['email'], $subject, $body);
		// 						}

		// 						if ($settingsdetail && isset($settingsdetail['otp']) && $settingsdetail['otp'] == '1') {
		// 							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '5', 'smsstatus' => '1']);

		// 							if ($smsdata) {
		// 								$sms = str_replace(['{primary email}'], [$result['email']], $smsdata['sms_body']);
		// 								$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
		// 							}
		// 						}
		// 					} elseif ($requestData['approval_status'] == '2') {
		// 						$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $id, 'action' => '3'] + $diaryparam);

		// 						/* NEW DESIGN - Admin Notification - 07/02/2024 */
		// 						$adminnotification = $this->Communication_Model->getList('row', ['id' => '6', 'msgstatus' => '1']);
		// 						if ($adminnotification) {
		// 							$postdata['notification_id']    = '6';
		// 							$postdata['plumber_id']         = $id;
		// 							$body    = [
		// 								'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname'])
		// 							];
		// 							$postdata['body'] = serialize($body);
		// 							$this->Communication_Model->admin_notification_action($postdata);
		// 						}
		// 						/* NEW DESIGN - Admin Notification - End */

		// 						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '6', 'emailstatus' => '1']);

		// 						if ($notificationdata) {
		// 							$body 	= str_replace(['{Plumbers Name and Surname}'], [$result['name'] . ' ' . $result['surname']], $notificationdata['email_body']);
		// 							$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body);
		// 						}

		// 						if ($settingsdetail && $settingsdetail['otp'] == '1') {
		// 							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '6', 'smsstatus' => '1']);

		// 							if ($smsdata) {
		// 								$sms = $smsdata['sms_body'];
		// 								$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
		// 							}
		// 						}
		// 					}
		// 				}
		// 			}

		// 			if (isset($requestData['designation2']) && $requestData['designation2'] != $result['designation']) {

		// 				/* NEW DESIGN - Admin Notification - 07/02/2024 */
		// 				$adminnotification = $this->Communication_Model->getList('row', ['id' => '7', 'msgstatus' => '1']);
		// 				if ($adminnotification) {
		// 					$postdata['notification_id']    = '7';
		// 					$postdata['plumber_id']         = $id;
		// 					$body    = [
		// 						'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname'])
		// 					];
		// 					$postdata['body'] = serialize($body);
		// 					$this->Communication_Model->admin_notification_action($postdata);
		// 				}
		// 				/* NEW DESIGN - Admin Notification - End */
		// 				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '7', 'emailstatus' => '1']);

		// 				if ($notificationdata) {
		// 					$body 	= str_replace(['{Plumbers Name and Surname}'], [$result['name'] . ' ' . $result['surname']], $notificationdata['email_body']);
		// 					$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body);
		// 				}

		// 				if ($settingsdetail && $settingsdetail['otp'] == '1') {
		// 					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '7', 'smsstatus' => '1']);

		// 					if ($smsdata) {
		// 						$sms = $smsdata['sms_body'];
		// 						$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
		// 					}
		// 				}
		// 			}

		// 			if (isset($requestData['plumberstatus']) && $requestData['plumberstatus'] != $result['plumberstatus']) {
		// 				/* NEW DESIGN - Admin Notification - 07/02/2024 */
		// 				$adminnotification = $this->Communication_Model->getList('row', ['id' => '24', 'msgstatus' => '1']);

		// 				if ($adminnotification) {
		// 					$postdata['notification_id']    = '24';
		// 					$postdata['plumber_id']         = $id;
		// 					$body    = [
		// 						'{Plumbers Name and Surname}'       => ($result['name'] . ' ' . $result['surname'])
		// 					];
		// 					$postdata['body'] = serialize($body);
		// 					$this->Communication_Model->admin_notification_action($postdata);
		// 				}
		// 				/* NEW DESIGN - Admin Notification - End */
		// 				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '24', 'emailstatus' => '1']);

		// 				if ($notificationdata) {
		// 					$body 	= str_replace(['{Plumbers Name and Surname}'], [$result['name'] . ' ' . $result['surname']], $notificationdata['email_body']);
		// 					$this->CC_Model->sentMail($result['email'], $notificationdata['subject'], $body);
		// 				}

		// 				if ($settingsdetail && $settingsdetail['otp'] == '1') {
		// 					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '24', 'smsstatus' => '1']);

		// 					if ($smsdata) {
		// 						$sms = $smsdata['sms_body'];
		// 						$this->sms(['no' => $result['mobile_phone'], 'msg' => $sms]);
		// 					}
		// 				}
		// 			}

		// 			if (isset($requestData['submit']) && $requestData['submit'] != 'approvalsubmit') {
		// 				$diaryparam = (isset($extras['roletype']) && ($extras['roletype'] == '1')) ? ['adminid' => $this->getUserID(), 'type' => '1'] : ['type' => '2'];
		// 				$this->CC_Model->diaryactivity(['plumberid' => $id, 'action' => '4'] + $diaryparam);
		// 			}

		// 			set_flash_message('success', $message);
		// 		} else {
		// 			set_flash_message('error', 'Try Later.');
		// 		}

		// 		redirect($extras['redirect']);
		// 	}

		// 	$userid			= 	$result['id'];

		// 	if ($pagedata['roletype'] == '3') {
		// 		$pagedata['pirbmessages'] 	= $this->Message_Model->getcustom_messages('all', ['readby_id' => $id, 'groups' => '1']);
		// 		$pagedata['pirbmsgcount'] 	= $this->Message_Model->getcustom_messages('count', ['readby_id' => $id, 'groups' => '1']);
		// 	}

		// 	$pagedata['notification'] 		= $this->getNotification();
		// 	$pagedata['province'] 			= $this->getProvinceList();
		// 	$pagedata['city'] 			= $this->getCityList();
		// 	$pagedata['suburb'] 			= $this->getSuburbList();
		// 	$pagedata['qualificationroute'] = $this->getQualificationRouteList();
		// 	$pagedata['plumberrates'] 		= $this->getPlumberRates();
		// 	$pagedata['company'] 			= $this->getCompanyList();
		// 	$pagedata['card'] 				= $this->plumbercard($userid);

		// 	$pagedata['titlesign'] 			= $this->config->item('titlesign');
		// 	$pagedata['gender'] 			= $this->config->item('gender');
		// 	$pagedata['racial'] 			= $this->config->item('racial');
		// 	$pagedata['yesno'] 				= $this->config->item('yesno');
		// 	$pagedata['othernationality'] 	= $this->config->item('othernationality');
		// 	$pagedata['homelanguage'] 		= $this->config->item('homelanguage');
		// 	$pagedata['disability'] 		= $this->config->item('disability');
		// 	$pagedata['citizen'] 			= $this->config->item('citizen');
		// 	$pagedata['deliverycard'] 		= $this->config->item('deliverycard');
		// 	$pagedata['employmentdetail'] 	= $this->config->item('employmentdetail');
		// 	$pagedata['qualificationtype'] 	= $this->config->item('qualificationtype');
		// 	$pagedata['userid'] 			= $userid;
		// 	$pagedata['result'] 			= $result;
		// 	$pagedata['result2'] 			= $result2;

		// 	$pagedata['designation2'] 		= $this->config->item('designation2');
		// 	$pagedata['designation4'] 		= $this->config->item('designation4');
		// 	$pagedata['applicationstatus'] 	= $this->config->item('applicationstatus');
		// 	$pagedata['approvalstatus'] 	= $this->config->item('approvalstatus');
		// 	$pagedata['rejectreason'] 		= $this->config->item('rejectreason');
		// 	$pagedata['plumberstatus'] 		= $this->config->item('plumberstatus');
		// 	$pagedata['specialisations'] 	= $this->config->item('specialisations');
		// 	$pagedata['comments'] 			= $this->Comment_Model->getList('all', ['user_id' => $id]);
		// 	$pagedata['defaultsettings'] 	= $this->Systemsettings_Model->getList('row');
		// 	$pagedata['checkpermission'] 			= $this->checkUserPermission('18', '2');
		// 	$pagedata['loggeduser']			= $this->getUserID();
		// 	$pagedata['menu']				= $this->load->view('common/plumber/menu', ['id' => $id, 'checkpermission' => $pagedata['checkpermission']], true);

		// 	/* 13/03/2023 */
		// 	$pagedata['registrationinvoice'] =  $registrationinvoice;

		// 	/* 03/12/2024 */
		// 	$pagedata['disciplinaries'] 			= $this->Disciplinary_Model->getList('all', ['user_id' => $id, 'status' => ['1']]);

		// 	/** new dahboard design 09-04-2026 */
		// 	$pagedata['headertitle'] 			= 'My Profile Page';
		// 	$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();


		// 	/*  Start - ID card - 25/01/2023 */
		// 	$dataCard['user_id'] 		= $id;
		// 	$dataCard['company'] 		= $this->getCompanyList();
		// 	$dataCard['designation22'] 	= $this->config->item('designation3');
		// 	$dataCard['specialisations'] 	= $this->config->item('specialisations');
		// 	$dataCard['settings'] 		= $this->Systemsettings_Model->getList('row');
		// 	$dataCard['result'] 		= $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber', 'company']);
		// 	$pagedata['cardImage'] 		= $this->load->view('common/plumber/card', (isset($dataCard) ? $dataCard : ''), true);
		// 	/* End */

		// 	$data['plugins']				= ['validation', 'datepicker', 'inputmask', 'select2', 'sweetalert', 'lightbox', 'datatables'];
		// 	$segment1 = $this->uri->segment(1);
		// 	if ($segment1 == 'plumber') {
		// 		if (isset($extras['_ajax']) && $extras['_ajax'] == '1') {
		// 			$data['content'] 				= $this->load->view('plumbers/plumber/profile/index', (isset($pagedata) ? $pagedata : ''), true);
		// 			$this->layout($data);
		// 		} else {
		// 			$data['content'] 				= $this->load->view('common/plumber/profile', (isset($pagedata) ? $pagedata : ''), true);
		// 			$this->layout2($data);
		// 		}
		// 	} else {
		// 		$data['content'] 				= $this->load->view('common/plumber/profile', (isset($pagedata) ? $pagedata : ''), true);
		// 		$this->layout2($data);
		// 	}
		// }

		public function generate_idcard($id = '')
		{
			$dataCard['user_id'] 			= $id;
			$dataCard['company'] 			= $this->getCompanyList();
			$dataCard['designation22'] 		= $this->config->item('designation3');
			$dataCard['specialisations'] 	= $this->config->item('specialisations');
			$dataCard['settings'] 			= $this->Systemsettings_Model->getList('row');

			$dataCard['result'] = $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber', 'company']);
			$pagedata['cardImage'] = $this->load->view('common/plumber/card', (isset($dataCard) ? $dataCard : ''), true);
		}

		/* Card - 25/01/2023 */
		public function cardImage($requestData = [])
		{
			if (!empty($requestData)) {
				$card_back = $card_front = '';
				if (isset($requestData['card_front']) && $requestData['card_front'] != '') {
					$base64		= $requestData['card_front'];
					$extension 	= 'png';
					$image 		= base64_decode($base64);
					$image_name = md5(uniqid(rand(), true));
					$filename 	= $image_name . '.' . $extension;
					$file 		= $filename;

					$path 		= FCPATH . 'assets/uploads/plumber/' . $requestData['user_id'] . '/';

					if (!is_dir($path)) {
						mkdir($path, 0777, true);
					}

					file_put_contents($path . $filename, $image);
					$card_front = $file;
				}
				if (isset($requestData['card_back']) && $requestData['card_back'] != '') {
					$base64		= $requestData['card_back'];
					$extension 	= 'png';
					$image 		= base64_decode($base64);
					$image_name = md5(uniqid(rand(), true));
					$filename 	= $image_name . '.' . $extension;
					$file 		= $filename;

					$path 		= FCPATH . 'assets/uploads/plumber/' . $requestData['user_id'] . '/';

					if (!is_dir($path)) {
						mkdir($directory . '/assets/uploads/plumber/' . $requestData['user_id'] . '/', 0777, true);
					}

					file_put_contents($path . $filename, $image);
					$card_back = $file;
				}

				if (($card_front != '') && ($card_back != '')) {
					$updateData = [
						'card_front' => $card_front,
						'card_back'	=> $card_back
					];
					$userid = $requestData['user_id'];
					$usersdetail = $this->db->update('users_detail', $updateData, ['user_id' => $requestData['user_id']]);
					if ($usersdetail)
						return TRUE;
				}
			}
		}

		public function companyprofile($id, $pagedata = [], $extras = [])

		{

			$result = $this->Company_Model->getList('row', ['id' => $id, 'type' => '4', 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'userscompany', 'physicaladdress', 'postaladdress', 'billingaddress']);

			if (!$result) {

				redirect($extras['redirect']);
			}



			if ($this->input->post()) {

				$requestData 			= 	$this->input->post();

				echo $result['coc_purchase_limit'];

				if (isset($requestData['submit']) &&  $requestData['submit'] == 'submit') {

					$requestData['formstatus'] = '1';
				}

				$requestData['user_id'] = 	$id;



				if ((isset($requestData['coc_purchase_limit'])) || (isset($requestData['submit1']) && ($requestData['submit1'] == 'approvalsubmit') && ($requestData['approval_status'] == '1'))) {


					$currentcoclimit	= $result['coc_purchase_limit'];

					$coclimit 			= $requestData['coc_purchase_limit'];

					$userpaperstock 	= $this->Paper_Model->getList('count', ['nococstatus' => '2', 'userid' => $id]);

					$orderquantity 		= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $id]);

					$userorderstock 	= array_sum(array_column($orderquantity, 'quantity'));

					$companystock		= ($userpaperstock + $userorderstock);



					if ($coclimit < $companystock) {

						set_flash_message('error', 'Company already has ' . $userpaperstock . ' coc without logged and ' . $userorderstock . ' coc waiting for approval.');



						redirect($extras['redirect']);
					} else {

						$stockcount = $coclimit - $companystock;
					}



					$this->Coc_Model->actionCocCount(['count' => $stockcount, 'user_id' => $id]);
				}


				$companydata 	=  $this->Company_Model->action($requestData);



				if (isset($requestData['submit']) && $requestData['submit'] == 'approvalsubmit') {

					$commentdata 	=  $this->Comment_Model->action($requestData);
				}



				if ($companydata || (isset($commentdata) && $commentdata)) {

					$data		= '1';

					$message 	= 'Company ' . (($id == '') ? 'created' : 'updated') . ' successfully.';
				}



				if (isset($data)) {

					set_flash_message('success', $message);
				} else {

					set_flash_message('error', 'Try Later.');
				}



				redirect($extras['redirect']);
			}



			$userid			= 	$result['id'];



			if ($pagedata['roletype'] == '4') {

				$pagedata['pirbmessages'] 	= $this->Message_Model->getcustom_messages('all', ['readby_id' => $id, 'groups' => '4']);

				$pagedata['pirbmsgcount'] 	= $this->Message_Model->getcustom_messages('count', ['readby_id' => $id, 'groups' => '4']);
			}



			$pagedata['notification'] 			= $this->getNotification();

			$pagedata['province'] 				= $this->getProvinceList();

			$pagedata['city'] 				= $this->getCityList();

			$pagedata['suburb'] 				= $this->getSuburbList();

			$pagedata['approvalstatus'] 		= $this->config->item('approvalstatus');

			$pagedata['companyrejectreason'] 	= $this->config->item('companyrejectreason');

			$pagedata['worktype'] 				= $this->config->item('worktype');

			$pagedata['worktype1'] 				= $this->config->item('worktype1');

			$pagedata['documenttype'] 			= $this->config->item('document_type');

			$pagedata['specialization']			= $this->config->item('specialization');

			$pagedata['companystatus']			= $this->config->item('companystatus');



			$pagedata['declaration'] 		= $this->config->item('companydeclaration');

			$pagedata['registerprocedure'] 	= $this->config->item('companyregisterprocedure1');

			$pagedata['acknowledgement'] 	= $this->config->item('companyacknowledgement1');

			$pagedata['companyprofilemanagement'] 	= $this->config->item('companyprofilemanagement1');
			$pagedata['codeofconduct'] 		= $this->config->item('companycodeofconduct1');
			$pagedata['jms'] 		        = $this->config->item('jobmanagementsystem1');
			$pagedata['systemuseandmisuse'] = $this->config->item('systemuseandmisus1');
			$pagedata['companyliability']   = $this->config->item('companyliability1');
			$pagedata['popia']              = $this->config->item('popia1');




			$pagedata['comments'] 				= $this->Comment_Model->getList('all', ['user_id' => $id]);

			$pagedata['result'] 				= $result;

			if (!isset($extras['menu'])) {

				$pagedata['menu']					= $this->load->view('common/company/menu', ['id' => $id], true);
			}

			$pagedata['documentlist']			= $this->Documentsletters_Model->getcompanyList('all', ['user_id' => $id]);

			//

			$data['plugins']					= ['validation', 'datepicker', 'inputmask', 'select2', 'datatables', 'sweetalert', 'lightbox']; /* 23/05/2023 */

			$data['content'] 					= $this->load->view('common/company/company', (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}

		// Company Employee Listing

		public function employee($id = [], $pagedata = [], $extras = [])

		{



			if (isset($pagedata['pagetype']) && $pagedata['pagetype'] == 'adminempdetails') {



				// comp_id = plumber ID



				$result = $this->Company_Model->getEmpList('employee', ['comp_id' => $id['id'], 'type' => '3', 'status' => ['0', '1', '2']]);

				//print_r($result[0]['user_id']);die;

				$pagedata['employee'] = $result;

				$pagedata['specialization']	= $this->config->item('specialisations');



				$pagedata['company'] 		= $this->getCompanyList();

				$pagedata['plumberstatus'] 	= $this->config->item('plumberstatus');

				$userdata1					= $this->Plumber_Model->getList('row', ['id' => $result[0]['user_id']], ['users', 'usersdetail', 'usersplumber']);



				$pagedata['user_details1'] 	= $userdata1;







				////$pagedata['history']		= $this->Auditor_Model->getReviewHistory2Count(['plumberid' => $result[0]['user_id']]);

				$pagedata['history']		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $result[0]['user_id']]);



				$pagedata['history2']		= $this->Auditor_Model->getReviewHistory2Count(['plumberid' => $result[0]['user_id']]);



				$pagedata['logged']			= $this->Coc_Model->getCOCList('count', ['user_id' => $result[0]['user_id'], 'coc_status' => ['2']]);



				$pagedata['allocated']		= $this->Coc_Model->getCOCList('count', ['user_id' => $result[0]['user_id'], 'coc_status' => ['4']]);



				$pagedata['nonlogged']		= $this->Coc_Model->getCOCList('count', ['user_id' => $result[0]['user_id'], 'coc_status' => ['5']]);



				$pagedata['user_details'] 	= $this->Plumber_Model->getList('row', ['id' => $result[0]['user_id']], ['users', 'usersdetail', 'usersplumber']);



				$pagedata['settings_cpd']	= $this->Systemsettings_Model->getList('all', ['user_id' => $result[0]['user_id']]);





				//$pagedata['loggedcoc']		= $this->Coc_Model->getCOCList('count', ['user_id' => $result[0]['user_id'], 'coc_status' => ['2']]);

			}



			if (isset($result) && !$result) {

				redirect($extras['redirect']);
			}



			if (is_array($id)) {

				$companyID =  $id['compid'];
			} else {

				$companyID =  $id;
			}



			$pagedata['menu']				= $this->load->view('common/company/menu', ['id' => $companyID], true);

			$data['plugins']				= ['datatables', 'validation', 'datepicker', 'inputmask', 'select2', 'echarts'];

			$pagedata['notification'] 		= $this->getNotification();

			$pagedata['designation2']		= $this->config->item('designation2');

			$pagedata['plumberstatus']		= $this->config->item('plumberstatus');

			$pagedata['id'] 				= $companyID;

			$pagedata['menu']				= $this->load->view('common/company/menu', ['id' => $companyID], true);

			$data['content'] 				= $this->load->view('common/company/employee_listing', (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}



		public function companydiary($id = '')

		{

			if ($id != '') {

				$result = $this->Company_Model->getList('row', ['id' => $id, 'type' => '4', 'status' => ['1', '2']], ['users', 'usersdetail', 'userscompany', 'physicaladdress', 'postaladdress']);

				$pagedata['result'] 		= $result;

				$DBcomments = $this->Comment_Model->getList('all', ['user_id' => $id, 'type' => '4', 'status' => ['1', '2']]);

				if ($DBcomments) {

					$pagedata['comments']		= $DBcomments;
				}
			}



			if ($this->input->post()) {

				$requestData 	= 	$this->input->post();

				$data = $this->Company_Model->companydiary($requestData);

				if ($data) $message = 'Comment added successfully.';



				if (isset($data)) set_flash_message('success', $message);

				else set_flash_message('error', 'Try Later.');



				redirect('admin/company/index/diary/' . $requestData['user_id'] . '');
			}





			$pagedata['diarylist'] = $this->diaryactivity(['companyid' => $id]);



			$pagedata['user_id']		= $result['id'];

			$pagedata['user_role']		= $this->config->item('roletype');

			$pagedata['notification'] 	= $this->getNotification();

			$pagedata['roletype']		= $this->config->item('roleadmin');

			$pagedata['menu']			= $this->load->view('common/company/menu', ['id' => $id], true);

			$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker'];

			$data['content'] 			= $this->load->view('common/company/diary', (isset($pagedata) ? $pagedata : ''), true);



			$this->layout2($data);
		}



		public function resellersprofile($id, $pagedata = [], $extras = [])

		{

			if ($id != '') {

				$result = $this->Resellers_Model->getList('row', ['id' => $id, 'status' => ['0', '1']], ['users', 'usersdetail', 'coccount', 'physicaladdress', 'postaladdress', 'billingaddress']);

				if ($result) {

					$pagedata['result'] = $result;
				} else {

					set_flash_message('error', 'No Record Found.');

					if ($extras['redirect']) redirect($extras['redirect']);

					else redirect('admin/resellers/index');
				}
			}



			if ($this->input->post()) {

				$requestData 				= 	$this->input->post();

				// echo "input check-";echo "<pre>";print_r($requestData);exit();



				//if($requestData['password'] =='********')   {  unset($requestData['password']);		}	



				$requestData['roletype'] 	= 	$pagedata['roletype'];



				$data 	=  $this->Resellers_Model->action($requestData);

				//echo $data;

				//exit;



				if ($data && is_array($data)) {

					set_flash_message('success', 'Resellers ' . (($id == '') ? 'created' : 'updated') . ' successfully.');

					if ($id == '') {

						$subject 	= 'Audit IT - Reseller access details';
						$email_body	= '
							<h4>Hi ' . $requestData["name"] . ',</h4>
							<p>Thank you for joining with us.</p>
							<p>Below you can find your login details.</p>
							<p>Email : ' . $requestData["email"] . '</p>
							<p>Password : ' . $requestData["password"] . '</p>
							<p>Login Link : <a href="' . base_url() . 'resellers/login/">Click Here</a></p>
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
				} elseif (!is_array($data) && $data == 'outofstock') set_flash_message('error', 'Reseller purchase limit cannot be less than reseller in stock.');

				else set_flash_message('error', 'Try Later.');



				if ($extras['redirect']) redirect($extras['redirect']);

				else redirect('admin/resellers/index');
			}



			$post1['user_id'] = $id;



			if ($pagedata['roletype'] == '6') {

				$pagedata['pirbmessages'] 	= $this->Message_Model->getcustom_messages('all', ['readby_id' => $id, 'groups' => '3']);

				$pagedata['pirbmsgcount'] 	= $this->Message_Model->getcustom_messages('count', ['readby_id' => $id, 'groups' => '3']);
			}



			$post1['search']['value'] = 'in stock';

			$pagedata['stock_count'] = $this->Resellers_allocatecoc_Model->getstockList('count', $post1);



			$pagedata['adminvalue']   = $extras['adminvalue'];

			$pagedata['notification'] 	= $this->getNotification();

			$pagedata['province'] 		= $this->getProvinceList();

			$pagedata['city'] = $this->getCityList();

			$pagedata['suburb'] = $this->getSuburbList();



			$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'inputmask', 'select2'];

			$data['content'] 			= $this->load->view('common/resellers', (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}



		public function auditorprofile($id, $extras = [])

		{

			if ($id != '') {

				$result = $this->Auditor_Model->getList('row', ['id' => $id, 'status' => ['0', '1']]);

				$area 	= $this->Auditor_Model->getareaList('all', ['id' => $id]);
				// echo "<pre>";print_r($result);exit();
				/* Exclude Plumbers - 01/10/2022 */
				$plumbers = $this->Auditor_Model->getExcludePlumberList('all', ['auditor_id' => $id]);

				if ($result) {

					$pagedata['result'] = $result;

					$pagedata['auditorareas'] 	= $area;
					/* Exclude Plumbers - 01/10/2022 */
					$pagedata['plumbers'] 	= $plumbers;
				} else {

					set_flash_message('error', 'No Record Found.');

					if ($extras['redirect']) redirect($extras['redirect']);

					else redirect('admin/audits/index');
				}
			}



			if ($this->input->post()) {

				if (isset($flag)) unset($flag);

				$requestData 	= $this->input->post();

				// echo "check-";echo "<pre>";print_r($requestData);die;

				if ($requestData['password'] == '********' || empty($requestData['password'])) {
					unset($requestData['password']);
				}

				$data 			= $this->Auditor_Model->action($requestData);



				if ($requestData['logincredentials'] == '1') {

					$this->CC_Model->diaryactivity(['auditorid' => $requestData['id'], 'action' => '16', 'type' => '4']);

					$flag = '1';
				}



				if ($requestData['statusradio'] == '1') {

					if ($requestData['auditstatus'] == '1') {

						$auditaction = '17';
					} elseif ($requestData['auditstatus'] == '2') {

						$auditaction = '18';
					}

					$this->CC_Model->diaryactivity(['auditorid' => $requestData['id'], 'action' => $auditaction, 'type' => '4']);

					$flag = '1';
				}

				if (!isset($flag)) {

					$this->CC_Model->diaryactivity(['auditorid' => $requestData['id'], 'action' => '19', 'type' => '4']);
				}





				if ($data) {
					set_flash_message('success', 'Auditor ' . (($id == '') ? 'created' : 'updated') . ' successfully.');

					if ($id == '') {
						$subject 	= 'Audit IT - Auditor access details';
						$email_body	= '
							<h4>Hi ' . $requestData["name"] . ',</h4>
							<p>Thank you for joining with us.</p>
							<p>Below you can find your login details.</p>
							<p>Email : ' . $requestData["email"] . '</p>
							<p>Password : ' . $requestData["password"] . '</p>
							<p>Login Link : <a href="' . base_url() . 'auditor/login/">Click Here</a></p>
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
				} else set_flash_message('error', 'Try Later.');



				if ($extras['redirect']) redirect($extras['redirect']);

				else redirect('admin/audits/index');
			}





			$pagedata['notification'] 		= $this->getNotification();

			$pagedata['provincelist'] 		= $this->getProvinceList();

			$pagedata['city'] 				= $this->getCityList();

			$pagedata['suburb'] 			= $this->getSuburbList();

			$pagedata['audit_status'] 		= $this->config->item('audits_status1');

			$pagedata['menu']		  		= $this->load->view('common/auditor/menu', ['id' => $id], true);

			$pagedata['roletype']	  		= $this->config->item('roleadmin');



			$pagedata['history']	  		= $this->Auditor_Model->getReviewHistoryCount(['auditorid' => $id]);
			$pagedata['installationtype']	= $this->getInstallationTypeList();

			$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['specialisations' => [], 'ids' => range(1, 8)]);

			$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['specialisations' => ['1', '4'], 'ids' => range(1, 8)]);

			$pagedata['card'] 				= $this->auditorcard($id);

			// print_r($pagedata['specialisations']);exit();



			$data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'inputmask', 'echarts', 'select2', 'lightbox']; /* 23/05/2023 */

			$data['content'] = $this->load->view('common/auditor', (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}



		public function coclogaction($id, $pagedata = [], $extras = [])
		{
			$userid							= $extras['userid'];

			$auditorid						= isset($extras['auditorid']) ? ['auditorid' => $extras['auditorid']] : [];

			/* 17-11-2026: + province, city and suburb names for the full installation address in the View COC header */
			$result							= $this->Coc_Model->getCOCList('row', ['id' => $id, 'user_id' => $userid] + $auditorid, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

			if (!$result) {

				//set_flash_message('error', 'No Record Found.');

				redirect($extras['redirect']);
			}



			$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

			$specialisations 				= explode(',', $userdata['specialisations']);



			if ($this->input->post()) {

				$settingsdetail 					= 	$this->Systemsettings_Model->getList('row');

				$requestData 						= 	$this->input->post();

				$requestData['company_details'] 	= 	$userdata['company_details'];


				// if (!isset($requestData['installationtype'])) {
				// 	if (isset($requestData['noinstallationtype'])) {
				// 		$requestData['installationtype'] =[];
				// 	}
				// }

				/* PSAN section of the plumber's Log COC page 06-11-2026: only posted by that page, never by admin, auditor or company pages */
				$psanSection 	= null;
				$psanError 		= '';
				if (isset($requestData['psan_section']) && isset($pagedata['roletype']) && $pagedata['roletype'] == $this->config->item('roleplumber') && in_array($result['coc_status'], ['4', '5'])) {
					$this->load->model('Cocpsan_Model');
					$psanSection 	= $this->Cocpsan_Model->fromPost($requestData, $id);
					$requestData 	= $this->Cocpsan_Model->applyLinkedOwner($id, $userid, $requestData);

					/* The COC is kept as a draft until the PSAN section is complete */
					if (isset($requestData['submit']) && $requestData['submit'] == 'log') {
						$psanErrors = $this->Cocpsan_Model->logErrors($id, $userid, $psanSection);
						if ($psanErrors) {
							$psanError 				= implode(' ', $psanErrors);
							$requestData['submit'] 	= 'save';
						}
					}
				}


				$data 	=  $this->Coc_Model->actionCocLog($requestData);

				if ($psanSection !== null && $data) {
					$this->Cocpsan_Model->saveSection($id, $userid, $psanSection);
					if ($requestData['submit'] == 'log' && !$this->Cocpsan_Model->finalize($id, $userid)) {
						/* The COC is logged; the page finishes the PSAN step the next time this COC is opened */
						log_message('error', 'COC ' . $id . ': PSAN section could not be finalised after logging.');
					}
				}

				// echo $this->db->last_query();exit;


				$message = '';

				if (isset($requestData['submit'])) {
					//print_r($requestData);die;
					if ($requestData['submit'] == 'save') {

						$message = 'Thanks for Saving the COC.';
					} elseif ($requestData['submit'] == 'log') {

						$message = 'Thanks for Logging the COC.';


						$this->CC_Model->diaryactivity(['plumberid' => $this->getUserID(), 'cocid' => $requestData['coc_id'], 'action' => '7', 'type' => '2']);

						/* NEW DESGIN – PORKILI */ /* NEW DESIGN - Admin Notification - 09/11/2023 */
						$adminnotification = $this->Communication_Model->getList('row', ['id' => '18', 'msgstatus' => '1']);

						if ($adminnotification) {
							$postdata['notification_id']    = '18';
							$postdata['plumber_id']         = $userid;

							$subject    = [
								'{cocno}'       => $id,
								'{Number}' => $id,
							];

							$body    = [
								'{Plumbers Name and Surname}'       => ($userdata['name'] . ' ' . $userdata['surname']),
								'{number}'							=> $id
							];

							$postdata['subject'] = serialize($subject);
							$postdata['body'] = serialize($body);

							$this->Communication_Model->admin_notification_action($postdata);
						}
						/* NEW DESIGN - Admin Notification - End */

						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '18', 'emailstatus' => '1']);



						if ($notificationdata) {

							$body 		= str_replace(['{Plumbers Name and Surname}', '{number}'], [$userdata['name'] . ' ' . $userdata['surname'], $id], $notificationdata['email_body']);

							$subject 	= str_replace(['{cocno}'], [$id], $notificationdata['subject']);
							/** added on 16-03-2026 */

							// $electronicpdf 		= FCPATH.'assets/uploads/temp/'.$requestData['coc_id'].'.pdf';	
							$filedir = FCPATH . 'assets/coc_reports/' . $userid . '/';
							$filePath = $filedir.$requestData['coc_id'].'.pdf';				

							$result = $this->pdfelectroniccocreport($requestData['coc_id'], $userid, $filedir);

							if(!$result){

								$this->cocPdfLog(
									"PDF generation failed on COC logging. COC ID: {$requestData['coc_id']}, Plumber ID: {$userid}"
								);	
								$logFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';
								if(file_exists($logFile)){
									$this->CC_Model->sentMail('rameshkumar@itflexians.com', "COC PDF Generation Error", 'COC PDF Log file',$logFile);
								}
							}
							
							if(file_exists($filePath)  && filesize($filePath) > 0){
								$this->CC_Model->sentMail($userdata['email'], $subject, $body, $filePath, 'giridharan@itflexians.com');
							}else{
								$this->CC_Model->sentMail($userdata['email'], $subject, $body, '', 'giridharan@itflexians.com');
							}

						}



						if ($settingsdetail && $settingsdetail['otp'] == '1') {

							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '18', 'smsstatus' => '1']);



							if ($smsdata) {

								$sms = str_replace(['{number of COC}'], [$id], $smsdata['sms_body']);

								$this->sms(['no' => $userdata['mobile_phone'], 'msg' => $sms]);
							}
						}


						if (isset($requestData['ncemail']) && $requestData['ncemail'] == '1') {
							/* NEW DESGIN – PORKILI */
							/***admin notification 24/11/2023**/
							$adminnotification = $this->Communication_Model->getList('row', ['id' => '23', 'msgstatus' => '1']);
							if ($adminnotification) {
								$postdata['notification_id']    = '23';
								$postdata['plumber_id']         = $userdata['id'];

								if (isset($requestData['province'])) {
									$provincename = $this->Managearea_Model->getListProvince('row', ['id' => $requestData['province']]);
									$replacetext[4] = $provincename['name'];
								}

								if (isset($requestData['city'])) {
									$cityname = $this->Managearea_Model->getListCity('row', ['id' => $requestData['city']]);
									$replacetext[5] = $cityname['name'];
								}

								if (isset($requestData['suburb'])) {
									$suburbname = $this->Managearea_Model->getListSuburb('row', ['id' => $requestData['suburb']]);
									$replacetext[6] = $suburbname['name'];
								}


								$subject    = [

									'{Customer Name}' => $userdata['name'] . ' ' . $userdata['surname'],
									'{Complex Name}'  => $requestData['address'],
									'{Street}'    	  => $requestData['street'],
									'{Number}'		  => $requestData['number'],
									//'{Province}' 	  => $requestData['province'],
									'{Province}'      => $provincename['name'],
									'{City}' 		  => $cityname['name'],
									'{Suburb}' 		  => $suburbname['name']
								];
								// $result = str_replace(array_keys($subject), array_values($subject), $provincename,$cityname,$suburbname);

								$body       = [
									'{Customer Name}'         => $requestData['name'],
									'{Plumber Name}' 	   	  => $userdata['name'] . ' ' . $userdata['surname'],
									'{plumbers company name}' => $userdata['companyname'],
									'{company contact number}' => $userdata['cwork_phone']
								];
								$postdata['subject'] = serialize($subject);
								$postdata['body'] = serialize($body);

								$this->Communication_Model->admin_notification_action($postdata);
							}
							/***End***/
							$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '23', 'emailstatus' => '1']);

							$replacetext = ['', '', '', '', '', '', ''];

							if (isset($requestData['name'])) 		$replacetext[0] = $requestData['name'];

							if (isset($requestData['address'])) 		$replacetext[1] = $requestData['address'];

							if (isset($requestData['street'])) 		$replacetext[2] = $requestData['street'];

							if (isset($requestData['number'])) 		$replacetext[3] = $requestData['number'];

							if (isset($requestData['province'])) {

								$provincename 	= 	$this->Managearea_Model->getListProvince('row', ['id' => $requestData['province']]);

								$replacetext[4] 	=  $provincename['name'];
							}

							if (isset($requestData['city'])) {

								$cityname 	= 	$this->Managearea_Model->getListCity('row', ['id' => $requestData['city']]);

								$replacetext[5] =  $cityname['name'];
							}

							if (isset($requestData['suburb'])) {

								$suburbname = 	$this->Managearea_Model->getListSuburb('row', ['id' => $requestData['suburb']]);

								$replacetext[6] =  $suburbname['name'];
							}



							if (isset($requestData['email']) && $requestData['email'] != '' && $notificationdata) {



								$subject 	= str_replace(['{Customer Name}', '{Complex Name}', '{Street}', '{Number}', '{Suburb}', '{City}', '{Province}'], $replacetext, $notificationdata['subject']);

								$body 		= str_replace(['{Customer Name}', '{Plumber Name}', '{plumbers company name}', '{company contact number}'], [$replacetext[0], $userdata['name'] . ' ' . $userdata['surname'], $userdata['companyname'], $userdata['cwork_phone']], $notificationdata['email_body']);



								$pdf 		= FCPATH . 'assets/uploads/temp/' . $requestData['coc_id'] . '.pdf';

								$this->pdfnoncompliancereport($requestData['coc_id'], $userid, $pdf);

								$this->CC_Model->sentMail($requestData['email'], $subject, $body, $pdf, $userdata['email']);
								$this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject, $body, $pdf, $userdata['email']);

								if (file_exists($pdf)) unlink($pdf);
							}



							if (isset($requestData['contact_no']) && $requestData['contact_no'] != '' && $settingsdetail && $settingsdetail['otp'] == '1') {

								$smsdata 	= $this->Communication_Model->getList('row', ['id' => '23', 'smsstatus' => '1']);



								if ($smsdata) {

									$sms = str_replace(['{Customer Name}', '{Complex Name}', '{Street}', '{Number}', '{Suburb}', '{City}', '{Province}'], $replacetext, $smsdata['sms_body']);

									$this->sms(['no' => $requestData['contact_no'], 'msg' => $sms]);
								}
							}
						}



						$cocLogCount = $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['2']], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);

						//for debug
						$subject = 'Automatic CPD Debug';

						// $body = "
						// 	User ID: {$userid}<br>
						// 	COC Count: {$cocLogCount}<br>
						// 	Remainder: " . ($cocLogCount % 15) . "<br>
						// 	Condition: " . (($cocLogCount % 15) == 0 ? 'TRUE' : 'FALSE');

						// $this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject, $body);

						if (($cocLogCount % 15) == '0') {

							$this->cpdactivity($userid);
							//$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Automatic CPD Triggered', "Calling cpdactivity() for User ID: {$userid}<br>COC Count: {$cocLogCount}");
						}
					}
				}



				if ($psanError != '' && $data) {
					/* Saved as a draft: back to the same COC so the plumber can finish the PSAN section */
					set_flash_message('error', 'The COC was saved as a draft but not logged. ' . $psanError);
					redirect(uri_string());
				}

				if ($data) set_flash_message('success', $message);

				else set_flash_message('error', 'Try Later.');



				redirect($extras['redirect']);
			}



			$pagedata['userdata'] 			= $userdata;

			$pagedata['cocid'] 				= $id;

			$pagedata['notification'] 		= $this->getNotification();

			$pagedata['province'] 			= $this->getProvinceList();

			$pagedata['designation2'] 		= $this->config->item('designation2');

			$pagedata['ncnotice'] 			= $this->config->item('ncnotice');

			$pagedata['installationtype']	= $this->getInstallationTypeList();

			$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['designation' => $userdata['designation'], 'specialisations' => [], 'ids' => range(1, 8)]);
		    /* NEW DESGIN – PORKILI */
			/***add for display all installiation type***/
			$pagedata['installations'] 	= $this->Installationtype_Model->getList('all', ['ids' => range(1, 8)]);
			$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['designation' => $userdata['designation'], 'specialisations' => $specialisations, 'ids' => range(1, 8)]);


			$pagedata['result']				= $result;



			$noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
			// print_r($userid);exit();	

			$pagedata['noncompliance']		= [];

			foreach ($noncompliance as $compliance) {

				$pagedata['noncompliance'][] = [

					'id' 		=> $compliance['id'],

					'details' 	=> $this->parsestring($compliance['details']),

					'file' 		=> $compliance['file']

				];
			}

			$pagedata['coc_gallery'] 				= $this->Image_library_model->getList('all', ['reference_type' => 'plumber_coc', 'reference_id' => $id, 'status' => ['1']]);

			/* PSAN section of the plumber's Log COC page 06-11-2026 */
			if (isset($pagedata['roletype']) && $pagedata['roletype'] == $this->config->item('roleplumber')) {
				$this->load->model('Cocpsan_Model');
				/* A logged COC whose PSAN step did not finish is completed now */
				if ($result['coc_status'] == '2') $this->Cocpsan_Model->finalize($id, $userid);
				$pagedata['coc_psan'] = $this->Cocpsan_Model->pageState($id, $userid);
			}

			/* Read-only PSAN details for every role's COC view (plumber, admin, company, auditor) */
			$this->load->model('Cocpsan_Model');
			$pagedata['coc_psan_summary'] = $this->Cocpsan_Model->summary($id);
			$pagedata['insurance_agencies'] 		= $this->Insuranceagencies_Model->getList('all');
			$pagedata['active_ins_agencies'] 		= $this->Insuranceagencies_Model->getList('all', ['status' => '1']);
			$pagedata['other_ins_agencies'] 		= $this->Insuranceagencies_Model->getList('row', ['status' => '3', 'created_by' => $userid]);
			// if (
			// 	$result['coc_status'] == '2' &&
			// 	$result['auditorid'] != '0' &&
			// 	$result['audit_status'] > 0
			// ) {
			// 	$cocstatus = 7 + $result['audit_status'];
			// } elseif ($result['coc_status'] == '10') {
			// 	$cocstatus = 13;
			// } else {
			// 	$cocstatus = $result['coc_status'];
			// }

			// ---- STEP 2: Map using cocauditstatus ----
			$cocstatus = isset($this->config->item('cocstatus')[$result['coc_status']])
				? $this->config->item('cocstatus')[$result['coc_status']]
				: '';


			// ---- STEP 3: Apply styling (brackets → span) ----
			// $cocstatus = preg_replace('/\((.*?)\)/', '<span>$1</span>', $cocstatus);

			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

			// ---- STEP 4: Set header ----
			$pagedata['headertitle'] = "COC: $id - $cocstatus";

			$data['plugins']				= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'inputmask', 'select2', 'lightbox'];


        	/* NEW DESGIN – PORKILI */
			/** 28/10/2023 logcoco layout **/
			$segment1 = $this->uri->segment(1);
			// print_r($segment1);exit();
			if ($segment1 == 'plumber') {
				if (!empty($userdata) && ($userdata['designation'] == '4' || $userdata['designation'] == '6')) {
					$data['content'] 				= $this->load->view('plumbers/plumber/cocstatement/logcocstatement', (isset($pagedata) ? $pagedata : ''), true);
					$this->layout($data);
				} else {
					redirect('plumbers');
				}
			} else {

				/***End***/
				$data['content'] 				= $this->load->view('common/logcocstatement', (isset($pagedata) ? $pagedata : ''), true);

				$this->layout2($data);
			}
		}


		public function cpdactivity($plumberID)
		{

			$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Inside cpdactivity()', 'cpdactivity() called for User ID: ' . $plumberID);

			$plumberdata 	= $this->Plumber_Model->getList('row', ['id' => $plumberID], ['users', 'usersdetail', 'usersplumber']);

			$cpddata 		= $this->Cpdtypesetup_Model->getList('row', ['id' => '17']);

			/*** Start - 13/09/2022 ***/

			$cpd = 	$this->Cpdtypesetup_Model->getAutomaticCPD(['plumber_id' => $plumberID, 'cpdtype_id' => $cpddata['id'], 'cpd_cycle' => '0']);

			$settings			= $this->Systemsettings_Model->getList('row');

			if (($settings['cpd_limit'] != '') && ($cpd['cpd_count'] > $settings['cpd_limit']))
				return;

			/*** End ***/

			if ($cpddata['status'] == '1') {

				$requestdata = [

					'user_id_hide' 		=> $plumberID,

					'search_reg_no' 	=> $plumberdata['registration_no'],

					'name_surname' 		=> $plumberdata['name'] . ' ' . $plumberdata['surname'],

					'activity_id_hide' 	=> $cpddata['id'],

					'activity' 			=> $cpddata['activity'],

					'hidden_stream_id' 	=> $cpddata['cpdstream'],

					'points' 			=> $cpddata['points'],

					'status' 			=> '1',

					// 'created_at'		=> date('Y-m-d H:i:s'),

					'approved_date'		=> date('Y-m-d H:i:s'),

					'startdate'			=> date('Y-m-d H:i:s'),

					'flag'				=> '1',

					'admin_comments' 	=> 'Approved by ' . $this->config->item('roletype')[1] . '',

					'comments' 			=> $cpddata['activity'],

				];

				$result = $this->Cpdtypesetup_Model->queue_action($requestdata);

				$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'queue_action Result', '<pre>' . print_r($result, true) . '</pre>');

				$val = '1';
			}



			return '1';
		}



		/*public function getauditreview($id, $pagedata=[], $extras=[])

	{		

		if(isset($extras['notification'])){

			$this->db->update('stock_management', ['notification' => '0'], ['id' => $id]);

		}

		

		$extraparam = [];

		if(isset($extras['auditorid'])) $extraparam['auditorid'] 	= $extras['auditorid'];

		if(isset($extras['plumberid'])) $extraparam['user_id'] 		= $extras['plumberid'];	

		$extraparam['page'] = 'review';	

		

		$result	= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']]+$extraparam, ['coclog', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);	

		if(!$result){

			set_flash_message('error', 'No Record Found.');

			redirect($extras['redirect']); 

		}

		

		$pagedata['settings'] 		= $this->Systemsettings_Model->getList('row');

		$pagedata['result']			= $result;

		

		if($this->input->post()){

			$datetime 		=  date('Y-m-d H:i:s');

			$requestData 	=  $this->input->post();

			$data 			=  $this->Auditor_Model->actionStatement($requestData);

			$settingsdetail =  $this->Systemsettings_Model->getList('row');

						

			if($data){

				if($requestData['submit']=='save' && isset($requestData['hold'])){

					$this->db->update('stock_management', ['audit_status' => '5', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

					$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '13', 'type' => '4']);



				}elseif($requestData['submit']=='save' && !isset($requestData['hold']) && $requestData['auditstatus']=='0'){

					$this->db->update('stock_management', ['audit_status' => '3', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

					$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);



				}elseif($requestData['submit']=='save' && !isset($requestData['hold']) && $requestData['auditstatus']=='1'){

					$this->db->update('stock_management', ['audit_status' => '2', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

					$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);

				}

				

				if($requestData['auditstatus']=='0'){

					$auditreviewrow = $this->Auditor_Model->getReviewList('row', ['coc_id' => $pagedata['result']['id'], 'reviewtype' => '1', 'status' => '0']);

					$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '11', 'type' => '4']);



					if($auditreviewrow){

						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '22', 'emailstatus' => '1']);

						

						if($notificationdata){

							$pdf 		= FCPATH.'assets/uploads/temp/'.$id.'.pdf';

							$this->pdfauditreport($id, $pdf);

							

							$duedate 		= ($auditreviewrow) ? date('d-m-Y', strtotime($auditreviewrow['created_at'].' +'.$pagedata['settings']['refix_period'].'days')) : '';

							

							$body 		= str_replace(['{Plumbers Name and Surname}', '{COC number}', '{refix number} ', '{due date}'], [$pagedata['result']['u_name'], $pagedata['result']['id'], $pagedata['settings']['refix_period'], $duedate], $notificationdata['email_body']);

							$subject 	= str_replace(['{cocno}'], [$id], $notificationdata['subject']);

							$this->CC_Model->sentMail($pagedata['result']['u_email'], $subject, $body, $pdf);

							if(file_exists($pdf)) unlink($pdf);  

						}

						

						if($settingsdetail && $settingsdetail['otp']=='1'){

							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '22', 'smsstatus' => '1']);

				

							if($smsdata){

								$sms = str_replace(['{number of COC}'], [$id], $smsdata['sms_body']);

								$this->sms(['no' => $pagedata['result']['u_mobile'], 'msg' => $sms]);

							}

						}

					}

				}

				

				if(isset($requestData['auditcomplete']) && $requestData['auditcomplete']=='1' && $requestData['submit']=='submitreport'){

					$chatlists = $this->Chat_Model->getList('all', ['coc_id' => $id, 'state' => '1']);

					if(count($chatlists)){

						foreach($chatlists as $chatlist){

							$this->Chat_Model->action(['id' => $chatlist['id'], 'state1' => '1', 'state2' => '1', 'viewed' => '1']);

						}

					}

					

					//Invoice and Order

					$inspectionrate = $this->currencyconvertor($this->getRates($this->config->item('inspection')));

					$invoicedata = [

						'description' 	=> 'Audit undertaken for '.$pagedata['result']['u_name'].' on COC '.$pagedata['result']['id'].'. Date of Review Submission '.date('d-m-Y', strtotime($datetime)),

						'user_id'		=> (isset($extras['auditorid'])) ? $extras['auditorid'] : '',

						'total_cost'	=> $inspectionrate,

						'status'		=> '2',

						'created_at'	=> $datetime

					];

					$this->db->insert('invoice', $invoicedata);

					$insertid = $this->db->insert_id();

					unset($invoicedata['total_cost']);

					$invoicedata = $invoicedata+['cost_value' => $inspectionrate, 'total_due' => $inspectionrate, 'inv_id' => $insertid];

					$this->db->insert('coc_orders', $invoicedata);

					

					if($requestData['auditstatus']=='1'){						

						// Email

						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '21', 'emailstatus' => '1']);

						if($notificationdata){

							$body 		= str_replace(['{Plumbers Name and Surname}', '{COC number}'], [$pagedata['result']['u_name'], $pagedata['result']['id']], $notificationdata['email_body']);

							$subject 	= str_replace(['{cocno}'], [$id], $notificationdata['subject']);

							$this->CC_Model->sentMail($pagedata['result']['u_email'], $subject, $body);

						}

						

						// SMS

						if($settingsdetail && $settingsdetail['otp']=='1'){

							$smsdata 	= $this->Communication_Model->getList('row', ['id' => '21', 'smsstatus' => '1']);

				

							if($smsdata){

								$sms = str_replace(['{number of COC}'], [$id], $smsdata['sms_body']);

								$this->sms(['no' => $pagedata['result']['u_mobile'], 'msg' => $sms]);

							}

						}

						

						// Stock

						$this->db->update('stock_management', ['audit_status' => '1', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

						

						// $this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '9', 'type' => '4']);

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '12', 'type' => '4']);

					}elseif($requestData['auditstatus']=='0'){

						$this->db->update('stock_management', ['audit_status' => '4', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

						

						// $this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '10', 'type' => '4']);

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '11', 'type' => '4']);

					}

					

					$this->Auditor_Model->actionRatio($requestData['plumberid']);

					/// check audit statements



					$auditcomplete_count = $this->db->select('count(auditcomplete) as countaudit')->get_where('auditor_statement', ['plumber_id' => $requestData['plumberid'], 'auditcomplete' => '1'])->row_array();

					$audit_list = $this->db->select('id, allocation')->get_where('compulsory_audit_listing', ['user_id' => $requestData['plumberid']])->row_array();

					

					if ($audit_list['allocation']<=$auditcomplete_count['countaudit']) {

						//$this->db->delete('compulsory_audit_listing', array('id' => $audit_list['id']));

						//$this->db->delete('compulsory_audit_listing')->where('id', $audit_list['id']);

						$this->db->where('id', $audit_list['id']);

   						$this->db->delete('compulsory_audit_listing'); 

					}



				} 

				

				set_flash_message('success', 'Successfully updated.');

			}else{

				set_flash_message('error', 'Try Later.');

			}

			

			redirect($extras['redirect']); 

		}

		

		$pagedata['userid'] 					= $this->getUserID();

		$pagedata['notification'] 				= $this->getNotification();

		$pagedata['province'] 					= $this->getProvinceList();

		$pagedata['installationtype']			= $this->getInstallationTypeList();

		$pagedata['auditorreportlist']			= $this->getAuditorReportingList((isset($extras['auditorid']) ? $extras['auditorid'] : ''));

		$pagedata['workmanshippt']				= $this->getWorkmanshipPoint();

		$pagedata['plumberverificationpt']		= $this->getPlumberVerificationPoint();

		$pagedata['cocverificationpt']			= $this->getCocVerificationPoint();

		$pagedata['noaudit']					= $this->getAuditorPoints($this->config->item('noaudit'));

		$pagedata['refixcompletept'] 			= $this->getAuditorPoints($this->config->item('refixcompletept'));	

		$pagedata['cautionarypt'] 				= $this->getAuditorPoints($this->config->item('cautionarypt'));	

		$pagedata['complimentpt'] 				= $this->getAuditorPoints($this->config->item('complimentpt'));	

		$pagedata['cpdpt'] 						= $this->getAuditorPoints($this->config->item('cpdpt'));	

		$pagedata['workmanship'] 				= $this->config->item('workmanship');

		$pagedata['yesno'] 						= $this->config->item('yesno');		

		$pagedata['reviewtype'] 				= $this->config->item('reviewtype');	

		$pagedata['reviewlist']					= $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

		$pagedata['menu']						= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);

		

		$data['plugins']			= ['datepicker', 'sweetalert', 'validation', 'select2'];

		$data['content'] 			= $this->load->view('common/auditstatement/review', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);

	}*/



		public function getauditreview($id, $pagedata = [], $extras = [])
		{
			/*** Start - 03/09/2022 ***/
			//Get Admin ID
			$this->db->select('id')->from('users')->where('type', '1');
			$admin_query = $this->db->get();
			$adminData = $admin_query->row_array();
			$adminID = $adminData['id'];
			/*** End ***/

			$logcontent = '';

			if (isset($extras['notification'])) {

				$this->db->update('stock_management', ['notification' => '0'], ['id' => $id]);
			}



			$extraparam = [];

			if (isset($extras['auditorid'])) $extraparam['auditorid'] 	= $extras['auditorid'];

			if (isset($extras['plumberid'])) $extraparam['user_id'] 		= $extras['plumberid'];

			$extraparam['page'] = 'review';



			$result	= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']] + $extraparam, ['coclog','coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);


			if (!$result) {

				set_flash_message('error', 'No Record Found.');

				redirect($extras['redirect']);
			}



			$pagedata['settings'] 		= $this->Systemsettings_Model->getList('row');

			$pagedata['result']			= $result;

		
			if ($this->input->post()) {

				//echo '<pre>';print_r($this->input->post());exit;

				$datetime 		=  date('Y-m-d H:i:s');

				$requestData 	=  $this->input->post();

				$data 			=  $this->Auditor_Model->actionStatement($requestData);

				$settingsdetail =  $this->Systemsettings_Model->getList('row');



				if ($data) {



					if ($requestData['submit'] == 'adminsubmitreport') {



						if ($requestData['auditstatus'] == '1') {

							$this->db->update('stock_management', ['audit_status' => '1', 'notification' => '1'], ['id' => $requestData['cocid']]);
						} elseif ($requestData['auditstatus'] == '0') {
							/* New Audit Status*/
							if ($requestData['audit_scheduled_date'] != '') {
								$today = new DateTime();
								$scheduled_date = new DateTime($requestData['audit_scheduled_date']);
								if ($scheduled_date > $today)
									$this->db->update('stock_management', ['audit_status' => '7', 'notification' => '1'], ['id' => $requestData['cocid']]);
							} else
								$this->db->update('stock_management', ['audit_status' => '4', 'notification' => '1'], ['id' => $requestData['cocid']]);
						}



						// $this->db->update('stock_management', ['audit_status' => $requestData['auditorstatus']], ['id' => $requestData['cocid']]);



						$created_by = $this->getuserID();



						if (isset($requestData['image2']) && $requestData['image2'] != '') {

							$imagedata = '<a href=' . base_url() . '/assets/uploads/auditor/statement/' . $requestData['image2'] . '' . ' target="_blank">' . 'Reason file link' . '</a>';
						} else {

							$imagedata = '';
						}



						$message3 = 'Made changes to the audit.';

						$commentdata = [

							'auditor_id' 	=> $requestData['auditorid'],

							'coc_id' 		=> $requestData['cocid'],

							'plumber_id' 	=> $requestData['plumberid'],

							'admin_id' 		=> $created_by,

							'message' 		=> $message3,

							'type' 			=> '1',

							'action' 		=> '12',

							'datetime' 		=> $datetime,

						];

						$this->db->insert('diary', $commentdata);



						$adminchat = [

							'cocid' 	=> $requestData['cocid'],

							'fromid' 	=> $requestData['adminid'],

							// 'toid' 		=> $requestData['plumberid'],

							'toid' 		=> $requestData['auditorid'],

							'message' 	=> $this->getUserDetails()['name'] . 'has made changes to audit.',

							'state1' 	=> '0',

							'type' 		=> '1',

						];

						$this->Chat_Model->action($adminchat);
					}

					/*** Start - 03/09/2022 ***/
					if ($requestData['submit'] == 'submitreport' && isset($requestData['report_type']) && $requestData['report_type'] == 'report2') {

						$adminchat = [
							'cocid' 	=> $requestData['cocid'],
							'fromid' 	=> $adminID,
							'toid' 		=> $requestData['auditorid'],
							'message' 	=> 'Admin : Hi ' . $pagedata['result']['u_name'] . ', The auditor has found failures relating to this COC, please see the Audit report for more details',
							'state1' 	=> '1',
							'type' 		=> '1',
							'created_by' => '2'
						];
						$this->Chat_Model->action($adminchat);
					}
					/*** End ***/



					//if($requestData['submit']=='submitreport' && isset($requestData['hold']) ){

					if ($requestData['submit'] == 'submitreport' && isset($requestData['hold']) && $requestData['hold'] == '1') {

						$this->db->update('stock_management', ['audit_status' => '5', 'notification' => '1'], ['id' => $pagedata['result']['id']]);


						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '13', 'type' => '4']);
					} elseif ($requestData['submit'] == 'submitreport' && !isset($requestData['hold']) && $requestData['auditstatus'] == '0' && !isset($requestData['auditcomplete'])) {

						$this->db->update('stock_management', ['audit_status' => '3', 'notification' => '1'], ['id' => $pagedata['result']['id']]); // make refix required

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);
					}

					// senthil code start

					elseif ($requestData['submit'] == 'submitreport' &&  $requestData['auditstatus'] == '0' && !isset($requestData['auditcomplete'])) {

						//echo "refix required status";die;

						$this->db->update('stock_management', ['audit_status' => '3', 'notification' => '1'], ['id' => $pagedata['result']['id']]); // make refix required



						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);
					}

					// senthil code end

					elseif ($requestData['submit'] == 'submitreport' && !isset($requestData['hold']) && $requestData['auditstatus'] == '1' && !isset($requestData['auditcomplete'])) {

						$this->db->update('stock_management', ['audit_status' => '2', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);
					} elseif ($requestData['submit'] == 'submitreport' && !isset($requestData['hold']) && $requestData['auditstatus'] == '1' && $requestData['auditcomplete'] == '1') {

						$this->db->update('stock_management', ['audit_status' => '6', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '14', 'type' => '4']);
					}



					if ($requestData['submit'] == 'submitreport' && $requestData['auditstatus'] == '0') {

						$auditreviewrow = $this->Auditor_Model->getReviewList('row', ['coc_id' => $pagedata['result']['id'], 'reviewtype' => '1', 'status' => '0']);

						$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '11', 'type' => '4']);



						if ($auditreviewrow) {

							$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '22', 'emailstatus' => '1']);



							if ($notificationdata) {

								$pdf 		= FCPATH . 'assets/uploads/temp/' . $id . '.pdf';

								$this->pdfauditreport($id, $pdf);



								$duedate 		= ($auditreviewrow) ? date('d-m-Y', strtotime($auditreviewrow['created_at'] . ' +' . $pagedata['settings']['refix_period'] . 'days')) : '';



								$body 		= str_replace(['{Plumbers Name and Surname}', '{COC number}', '{refix number} ', '{due date}'], [$pagedata['result']['u_name'], $pagedata['result']['id'], $pagedata['settings']['refix_period'], $duedate], $notificationdata['email_body']);

								$subject 	= str_replace(['{cocno}'], [$id], $notificationdata['subject']);

								$this->CC_Model->sentMail($pagedata['result']['u_email'], $subject, $body, $pdf);

								if (file_exists($pdf)) unlink($pdf);
							}



							if ($settingsdetail && $settingsdetail['otp'] == '1') {

								$smsdata 	= $this->Communication_Model->getList('row', ['id' => '22', 'smsstatus' => '1']);



								if ($smsdata) {

									$sms = str_replace(['{number of COC}'], [$id], $smsdata['sms_body']);

									$this->sms(['no' => $pagedata['result']['u_mobile'], 'msg' => $sms]);
								}
							}
						}
					}



					if (isset($requestData['auditcomplete']) && $requestData['auditcomplete'] == '1' && $requestData['submit'] == 'finalizereport') {

						//update performance score before without refix
						$updateperformacepts = $this->updatePerformance([

							'plumber_id' 		=> $requestData['plumberid'],

							'cocid' 			=> $requestData['cocid'],

							'overallwrk' 		=> $this->config->item('workmanship')[$requestData['workmanship']],

							'plumberprst' 		=> $this->config->item('yesno')[$requestData['plumberverification']],

							'cocverification' 	=> $this->config->item('yesno')[$requestData['cocverification']],

						]);

						// Update points if refuserefix

						$refuseRefixPts = $this->Global_performance_Model->getPointList('row', ['id' => '18']);

						$RefixPts 		= $this->Global_performance_Model->getPointList('row', ['id' => '19']);

						if ((isset($requestData['refuserefix']) && $requestData['refuserefix'] == '1') && isset($requestData['refixid']) && $requestData['refixid'] != '') {

							$reviewIdArray = array_unique(explode(',', $requestData['refixid']));

							foreach ($reviewIdArray as $reviewIdArraykey => $reviewIdArrayvalue) {

								$reviewData = $this->Auditor_Model->getReviewList('row', ['id' => $reviewIdArrayvalue]);

								$updatePts['point'] = $reviewData['point'] * $refuseRefixPts['point'];

								$this->db->update('auditor_review', $updatePts, ['id' => $reviewData['id']]);
							}
						}



						if ((isset($requestData['refuserefix']) && $requestData['refuserefix'] == '1') && isset($requestData['refixid']) && $requestData['refixid'] != '') {

							$refuseDBpoint = $refuseRefixPts['point'];
						} else {

							$refuseDBpoint = '0';
						}



						if ((isset($requestData['refuserefix']) && $requestData['refuserefix'] == '1') && isset($requestData['refixid']) && $requestData['refixid'] != '') {

							$updateperformacepts = $this->updatePerformance([

								'cocid' 			=> $requestData['cocid'],

								'overallwrk' 		=> $this->config->item('workmanship')[$requestData['workmanship']],

								'plumberprst' 		=> $this->config->item('yesno')[$requestData['plumberverification']],

								'cocverification' 	=> $this->config->item('yesno')[$requestData['cocverification']],

								'refusepts' 		=> $refuseDBpoint,

								'refixpoint' 		=> $RefixPts['point'],

							]);
						} elseif ((!isset($requestData['refuserefix'])) && isset($requestData['refixid']) && $requestData['refixid'] != '') {

							$updateperformacepts = $this->updatePerformance([

								'cocid' 			=> $requestData['cocid'],

								'overallwrk' 		=> $this->config->item('workmanship')[$requestData['workmanship']],

								'plumberprst' 		=> $this->config->item('yesno')[$requestData['plumberverification']],

								'cocverification' 	=> $this->config->item('yesno')[$requestData['cocverification']],

								'refixpoint' 		=> $RefixPts['point'],

							]);
						}

						/*** Start - 03/09/2022 ***/
						$adminchat = [
							'cocid' 	=> $requestData['cocid'],
							'fromid' 	=> $adminID,
							'toid' 		=> $requestData['auditorid'],
							'message' 	=> 'Admin : Hi ' . $pagedata['result']['u_name'] . ', This Audit has been completed and the chat function will now be disabled',
							'state1' 	=> '1',
							'type' 		=> '1',
							'created_by' => '2',
						];
						$this->Chat_Model->action($adminchat);
						/*** End ***/



						$chatlists = $this->Chat_Model->getList('all', ['coc_id' => $id, 'state' => '1']);

						if (count($chatlists)) {

							foreach ($chatlists as $chatlist) {

								$this->Chat_Model->action(['id' => $chatlist['id'], 'state1' => '1', 'state2' => '1', 'viewed' => '1']);
							}
						}


						$this->db->select('inv_id')->from('invoice')->where('coc_id', $id);
						$invoice_query 	= $this->db->get();
						$invoiceduplicate 	= $invoice_query->row_array();

						if ($invoiceduplicate == '') {
							//Invoice and Order
							/* Changed on 19/08/2022 */
							//$inspectionrate = $this->currencyconvertor($this->getRates($this->config->item('inspection')));
							$inspectionrate = number_format(($this->getRates($this->config->item('inspection')) * 100) / 100, 2, ".", "");

							$invoicedata = [

								'description' 	=> 'Audit undertaken for ' . $pagedata['result']['u_name'] . ' on COC ' . $pagedata['result']['id'] . '. Date of Review Submission ' . date('d-m-Y', strtotime($datetime)),

								'user_id'		=> (isset($extras['auditorid'])) ? $extras['auditorid'] : '',

								'total_cost'	=> $inspectionrate,

								'status'		=> '2',

								'created_at'	=> $datetime,

								'coc_id' 		=> $id,

								'inv_type'		=> '6' // 6 for audit review order on 26-05-2026

							];


							$this->db->insert('invoice', $invoicedata);
							$insertid = $this->db->insert_id();


							// unset($invoicedata['total_cost']);

							// unset($invoicedata['coc_id']);

							/* commented on 26-05-2026 for stop storing invoice data in coc_orders table. */


							//$invoicedata = $invoicedata + ['cost_value' => $inspectionrate, 'total_due' => $inspectionrate, 'inv_id' => $insertid];

							//$this->db->insert('coc_orders', $invoicedata); 

							// update line items for audit review
							$lineitemdata = [
								'inv_id' => $insertid,
								'type'	=> '1',
								'description' => $invoicedata['description'],
								'quantity' => '1',
								'cost_value' => $inspectionrate,
								'total' => $inspectionrate,
							];

							$this->db->insert('invoice_line_items', $lineitemdata);
						}

						if ($requestData['auditstatus'] == '1' || $requestData['auditcomplete'] == '1') {
							if (($requestData['plumberrefix'] == '1') && ($requestData['auditcomplete'] == '1')) {
								$this->db->update('stock_management', ['audit_status' => '4', 'notification' => '1'], ['id' => $pagedata['result']['id']]);
							} else {
								// Email

								$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '21', 'emailstatus' => '1']);

								if ($notificationdata) {

									$body 		= str_replace(['{Plumbers Name and Surname}', '{COC number}'], [$pagedata['result']['u_name'], $pagedata['result']['id']], $notificationdata['email_body']);

									$subject 	= str_replace(['{cocno}'], [$id], $notificationdata['subject']);

									$this->CC_Model->sentMail($pagedata['result']['u_email'], $subject, $body);
								}



								// SMS

								if ($settingsdetail && $settingsdetail['otp'] == '1') {

									$smsdata 	= $this->Communication_Model->getList('row', ['id' => '21', 'smsstatus' => '1']);



									if ($smsdata) {

										$sms = str_replace(['{number of COC}'], [$id], $smsdata['sms_body']);

										$this->sms(['no' => $pagedata['result']['u_mobile'], 'msg' => $sms]);
									}
								}



								// Stock

								$this->db->update('stock_management', ['audit_status' => '1', 'notification' => '1'], ['id' => $pagedata['result']['id']]);



								// $this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '9', 'type' => '4']);

								$this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '12', 'type' => '4']);
							}
						} elseif ($requestData['auditstatus'] == '0') {
							$this->db->update('stock_management', ['audit_status' => '4', 'notification' => '1'], ['id' => $pagedata['result']['id']]);

							// $this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '10', 'type' => '4']);

							// $this->CC_Model->diaryactivity(['plumberid' => $pagedata['result']['user_id'], 'auditorid' => $pagedata['result']['auditorid'], 'cocid' => $pagedata['result']['id'], 'action' => '11', 'type' => '4']);

						}




						$this->Auditor_Model->actionRatio($requestData['plumberid']);

						/// check audit statements

						/* 08/12/2022 */
						$installation_type = ($result['cl_installationtype'] != '') ? $result['cl_installationtype'] : $result['cl_specialisations'];

						/* 05/11/2022 */
						$this->Auditor_Model->archiveCompulsoryaudit(['plumberid' => $requestData['plumberid'], 'installationtype' => $result['cl_installationtype']]);

						/*$auditcomplete_count = $this->db->select('count(auditcomplete) as countaudit')->get_where('auditor_statement', ['plumber_id' => $requestData['plumberid'], 'auditcomplete' => '1'])->row_array();

					$audit_list = $this->db->select('id, allocation')->get_where('compulsory_audit_listing', ['user_id' => $requestData['plumberid']])->row_array();

					

					if ($audit_list['allocation']<=$auditcomplete_count['countaudit']) {

						//$this->db->delete('compulsory_audit_listing', array('id' => $audit_list['id']));

						//$this->db->delete('compulsory_audit_listing')->where('id', $audit_list['id']);

						$this->db->where('id', $audit_list['id']);

   						$this->db->delete('compulsory_audit_listing'); 

					}*/
					}

					$installations_detail 	= isset($requestData['installations_detail']) ? $requestData['installations_detail'] : '';
					$access_granted 		= isset($requestData['access_granted']) ? $requestData['access_granted'] : '';
					$installation_image 	= isset($requestData['image']) ? $requestData['image'] : '';

					$install_data = [
						'install_details'	=> $installations_detail,

						'access_granted'	=> $access_granted,

						'image'				=> $installation_image,
					];
					$this->db->update('auditor_statement', $install_data, ['coc_id' => $requestData['cocid']]);


					set_flash_message('success', 'Successfully updated.');
				} else {

					set_flash_message('error', 'Try Later.');
				}



				redirect($extras['redirect']);
			}

			$pagedata['userid'] 					= (isset($extras['auditorid'])) ? $extras['auditorid'] : $result['auditorid'];

			/** added on 25-09-2026 */
			$pagedata['overall'] = $this->userperformancescore(['user_id' => $result['u_id']]);
			$pagedata['history'] = $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $result['u_id']]);


			
			//$this->getUserID();

			if ($pagedata['roletype'] == '1') $pagedata['adminid'] 					= $this->getUserID();



			$pagedata['notification'] 				= $this->getNotification();

			$pagedata['province'] 					= $this->getProvinceList();

			$pagedata['installationtype']			= $this->getInstallationTypeList();

			$pagedata['audit_coc_reason']			= $this->getAuditreason(['pagetype' => $pagedata['pagetype'], 'auditstatus' => $pagedata['result']['as_auditcomplete']]);

			$pagedata['auditorreportlist']			= $this->getAuditorReportingList((isset($extras['auditorid']) ? $extras['auditorid'] : ''));

			$pagedata['workmanshippt']				= $this->getWorkmanshipPoint();

			$pagedata['plumberverificationpt']		= $this->getPlumberVerificationPoint();

			$pagedata['cocverificationpt']			= $this->getCocVerificationPoint();

			$pagedata['noaudit']					= $this->getAuditorPoints($this->config->item('noaudit'));

			$pagedata['refixcompletept'] 			= $this->getAuditorPoints($this->config->item('refixcompletept'));

			$pagedata['cautionarypt'] 				= $this->getAuditorPoints($this->config->item('cautionarypt'));

			$pagedata['complimentpt'] 				= $this->getAuditorPoints($this->config->item('complimentpt'));

			$pagedata['cpdpt'] 						= $this->getAuditorPoints($this->config->item('cpdpt'));

			$pagedata['workmanship'] 				= $this->config->item('workmanship');

			$pagedata['yesno'] 						= $this->config->item('yesno');

			$pagedata['reviewtype'] 				= $this->config->item('reviewtype');

			$pagedata['specialisations']         	= $this->config->item('specialisations');

			$pagedata['incompleteCOCReasons']       = $this->config->item('incompleteCOCReasons');


			$pagedata['reviewlist']					= $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

			$pagedata['menu']						= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);



			$data['plugins']						= ['datepicker', 'sweetalert', 'validation', 'select2', 'lightbox'];/* 14/04/2023 - Image Popop */

			$pagedata['checkuserpermission']		= $this->checkUserPermission('28', '2');

			$pagedata['userdetails']                = $this->getUserDetails();

			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

			$pagedata['headertitle'] 			= "Audit Report: $id";


			$roleType = (isset($data['result']) && !empty($data['result'])) ? $data['result']['u_type'] : '';
			$segment1 = $this->uri->segment(1);
			$dirName  = str_replace('/', '', $this->rootDir);

			if ($pagedata['roletype'] == 3 && ($segment1 == 'plumber')) {
				// print_r($segment1);exit();

				$data['content'] 					= $this->load->view('common/auditstatement/review_plumber', (isset($pagedata) ? $pagedata : ''), true);
				$this->layout($data);

			} 
			elseif($pagedata['roletype'] == 5 &&  $pagedata['userid'] != '11' && ($segment1 == 'auditor')){

				$pagedata['insurance_agencies'] 		= $this->Insuranceagencies_Model->getList('all');

 				$data['content'] 					= $this->load->view('auditor/auditstatement/review', (isset($pagedata) ? $pagedata : ''), true);
				$this->layoutV2($data);
			}else {
				$data['content'] 					= $this->load->view('common/auditstatement/review', (isset($pagedata) ? $pagedata : ''), true);
				$this->layout2($data);
			}
		}


		public function overallpts($data, $type)
		{

			$this->db->select('*');

			$this->db->from('gps_point');



			$this->db->where('description', $data);

			$this->db->where('type', $type);

			$query = $this->db->get();



			$result = $query->row_array();



			return $result;
		}



		public function getaudithistory($id, $pagedata = [], $extras = [])

		{

			$auditorid					= isset($extras['auditorid']) ? ['auditorid' => $extras['auditorid']] : [];

			$result						= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']] + $auditorid, ['auditorstatement']);

			if (!$result) {

				set_flash_message('error', 'No Record Found.');

				redirect($extras['redirect']);
			}



			$pagedata['notification'] 	= $this->getNotification();

			$pagedata['result']			= $result;

			$pagedata['history']		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $pagedata['result']['user_id']]);

			$pagedata['menu']			= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);



			$data['plugins']			= ['datatables', 'datatablesresponsive', 'datepicker', 'echarts'];

			$data['content'] 			= $this->load->view('common/auditstatement/history', (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}



		public function getauditdiary($id, $pagedata = [], $extras = [])

		{

			$auditorid					= isset($extras['auditorid']) ? ['auditorid' => $extras['auditorid']] : [];

			$result	= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']] + $auditorid, ['auditorstatement']);

			if (!$result) {

				set_flash_message('error', 'No Record Found.');

				redirect($extras['redirect']);
			}



			$pagedata['notification'] 	= $this->getNotification();

			$pagedata['result']			= $result;

			$pagedata['comments']		= $this->Auditor_Comment_Model->getList('all', ['coc_id' => $id]);

			$pagedata['diary']			= $this->diaryactivity(['cocid' => $id] + $auditorid);

			$pagedata['menu']			= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);



			$data['plugins']			= ['datatables', 'datatablesresponsive', 'datepicker', 'sweetalert', 'validation', 'select2'];

			$pagedata['checkuserpermission']	=	$this->checkUserPermission('28', '2');

			$pagedata['userdetails']            =   $this->getUserDetails();

			$data['content'] 			= $this->load->view('common/auditstatement/diary', (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}



		public function getchat($id, $data = [], $extras = [])
		{

			$auditorid	= isset($extras['auditorid']) ? ['auditorid' => $extras['auditorid']] : [];

			$result		= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']] + $auditorid, ['users', 'auditorstatement']);

			if (!$result) {

				set_flash_message('error', 'No Record Found.');

				redirect($extras['redirect']);
			}

			$data['result']	= $result;

			//if($data['plumberRoleType'] == 3)
			if ($this->rootDir == 'plumbers/') {
				$this->load->view('common/auditstatement/chat_plumber', $data);
			} else {
				$this->load->view('common/auditstatement/chat', $data);
			}
		}



		public function pdfauditreport($id, $save = '')

		{

			$pagedata['result']			= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'auditor', 'auditordetails']);

			$pagedata['reviewlist']		= $this->Auditor_Model->getReviewList('all', ['coc_id' => $id]);

			$html = $this->load->view('pdf/auditreport', (isset($pagedata) ? $pagedata : ''), true);

			$this->pdf->loadHtml($html);

			$this->pdf->setPaper('A4', 'portrait');

			$this->pdf->render();

			$output = $this->pdf->output();



			if ($save == '') {

				$this->pdf->stream('Audit Report ' . $id);
			} else {

				file_put_contents($save, $output);

				return $save;
			}
		}



		// public function pdfelectroniccocreport($id, $userid, $save = '')
		// {

		// 	$startTime = microtime(true);

		// 	$this->cocPdfLog('');
		// 	$this->cocPdfLog('============================================================');

		// 	$this->cocPdfLog('COC PDF GENERATION START | User ID: ' . $userid .' | COC ID: ' . $id);

		// 	//$startTime = microtime(true); // START TIMER

		// 	$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany']);
		// 	$pagedata['userdata']	 		= $userdata;
		// 	$pagedata['specialisations']	= explode(',', $pagedata['userdata']['specialisations']);
		// 	$pagedata['result']		    	= $this->Coc_Model->getCOCList('row', ['id' => $id], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);
		// 	$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);
		// 	$pagedata['designation2'] 		= $this->config->item('designation2');
		// 	$specialisations 				= explode(',', $userdata['specialisations']);
		// 	$pagedata['installationtype']	= $this->getInstallationTypeList();
		// 	$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['ids' => ['1', '2', '3', '5', '6', '7']]);
		// 	$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['ids' => ['4', '8']]);
		// 	$pagedata['insurance_agencies']	= $this->Insuranceagencies_Model->getList('row', ['id' => $pagedata['result']['insurance_agencies']]);
		// 	$noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 	$dataToEncode = [
		// 		'id' => $id,
		// 		'user_id' => $userid,
		// 		'from' => 'stage',
		// 	];

		// 	$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');
		// 	$verifyUrl = "https://pirb.co.za/verify-coc-report?data=" . urlencode($encoded);

		// 	$qrDir = FCPATH . 'assets/coc_qr/';

		// 	if(!is_dir($qrDir)){
		// 		mkdir($qrDir, 0775, true);
		// 	}

		// 	$qrFileName = 'qr_' . $id . '_' . uniqid('', true) . '.png';
		// 	$qrFullPath = $qrDir . $qrFileName;

		// 	QRcode::png($verifyUrl, $qrFullPath, QR_ECLEVEL_M, 6);


		// 	$pagedata['qr_image'] ='assets/coc_qr/'.$qrFileName;

		// 	/** add QR code on 17-03-2026 */

		// 	// if (count($noncompliance) > 0) {


		// 	// 	$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 	// 	$html = $this->load->view('pdf/electroniccoc_ncreport', (isset($pagedata) ? $pagedata : ''), true);
		// 	// } else {


		// 	$html = $this->load->view('pdf/electroniccocreport', (isset($pagedata) ? $pagedata : ''), true);

		// 	//}

		// 	// if($id == '460082'){
		// 	// 	echo $html;exit;
		// 	// }

		// 	$this->pdf->loadHtml($html);

		// 	$this->pdf->setPaper('A4', 'portrait');

		// 	// $this->pdf->render();

		// 	// $output = $this->pdf->output();

		// 	// $this->pdf->stream('Electronic COC Report '.$id);

		// 	/** pdf tamper proofing - 11/02/2026 */

		// 	$renderStartTime = microtime(true);

		// 	$this->cocPdfLog('COC PDF DOMPDF RENDER START | User ID: ' . $userid .' | COC ID: ' . $id);

		// 	$this->pdf->render();

		// 	$renderTime = microtime(true) - $renderStartTime;

		// 	$this->cocPdfLog('COC PDF DOMPDF RENDER SUCCESS | User ID: ' . $userid .' | COC ID: ' . $id .' | Render Time: ' . round($renderTime, 3) . ' seconds');


		// 	$outputStartTime = microtime(true);

		// 	$rawPdf = $this->pdf->output();

		// 	$outputTime = microtime(true) - $outputStartTime;

		// 	$this->cocPdfLog('COC PDF OUTPUT GENERATED | User ID: ' . $userid .' | COC ID: ' . $id .' | PDF Size: ' . strlen($rawPdf) .' bytes | Output Time: ' . round($outputTime, 3) . ' seconds');
		// 	// $finalPdf = $rawPdf;

		// 	//MAKE THE PDF TAMPER-PROOF
		// 	$tamperStartTime = microtime(true);

		// 	$finalPdf = $this->makeTamperProofPdf($rawPdf, $id);

		// 	$tamperTime = microtime(true) - $tamperStartTime;

		// 	$this->cocPdfLog('COC PDF TAMPER PROOF COMPLETED | User ID: ' . $userid .' | COC ID: ' . $id .' | Final PDF Size: ' . strlen($finalPdf) .' bytes | Tamper Time: ' . round($tamperTime, 3) . ' seconds');



		// 	// $endTime = microtime(true); //
		// 	// $executionTime = $endTime - $startTime;

		// 	// echo "With Watermark<br>";

		// 	// echo "Execution Time: " . round($executionTime, 3) . " sec";exit();

		// 	$this->cocPdfLog('COC PDF BEFORE DIRECTORY | User ID: ' . $userid .' | COC ID: ' . $id);
		// 	$dir = FCPATH . 'assets/coc_reports/' . $userid . '/';

		// 	$this->cocPdfLog('COC PDF DIRECTORY PATH | User ID: ' . $userid .' | COC ID: ' . $id .' | Path: ' . $dir);

		// 	if (!is_dir($dir)) {
		// 		$this->cocPdfLog('COC PDF DIRECTORY NOT EXISTS | Creating directory');
		// 		mkdir($dir, 0775, true);
		// 		$this->cocPdfLog('COC PDF DIRECTORY CREATED | Result: ' . (is_dir($dir) ? 'SUCCESS' : 'FAILURE'));
		// 	}
		// 	$this->cocPdfLog('COC PDF BEFORE FILE WRITE | User ID: ' . $userid .' | COC ID: ' . $id);

		// 	if ($save == '') {

		// 		$filePath = $dir . $id . '.pdf';

		// 		if (file_exists($filePath)) {
		// 			unlink($filePath);
		// 		}

		// 		file_put_contents($filePath, $finalPdf);

		// 		if(file_exists($qrFullPath)) {
		// 			unlink($qrFullPath);
		// 		}


		// 		if (file_exists($filePath) && filesize($filePath) > 0) {

		// 			$this->cocPdfLog('COC PDF FILE WRITE SUCCESS | User ID: ' . $userid .' | COC ID: ' . $id .' | Path: ' . $filePath .' | File Size: ' . filesize($filePath));
		// 		} else {

		// 			$this->cocPdfLog('COC PDF FILE WRITE FAILURE | User ID: ' . $userid .' | COC ID: ' . $id .' | Path: ' . $filePath);
		// 		}

		// 		$this->cocPdfLog('COC PDF FILE WRITE COMPLETED | User ID: ' . $userid .' | COC ID: ' . $id .' | Path: ' . $filePath);

		// 		$totalExecutionTime = microtime(true) - $startTime;

		// 		$this->cocPdfLog('COC PDF GENERATION COMPLETED | User ID: ' . $userid .' | COC ID: ' . $id .' | Total Execution Time: ' . round($totalExecutionTime, 3) . ' seconds');

		// 		$this->cocPdfLog('============================================================');
		// 		$this->cocPdfLog('');

		// 		// Clean buffer safely
		// 		if (ob_get_length()) {
		// 			ob_end_clean();
		// 		}


		// 		//Stream final tamper-proof PDF
		// 		header("Content-type: application/pdf");
		// 		//for inline display in browser
		// 		// header("Content-Disposition: inline; filename=\"Electronic COC Report {$id}.pdf\"");

		// 		// for download
		// 		header("Content-Disposition: attachment; filename=\"Electronic COC Report {$id}.pdf\"");
		// 		header("Content-Length: " . strlen($finalPdf));
		// 		header("Cache-Control: no-store, no-cache, must-revalidate");
		// 		header("Pragma: no-cache");

		// 		setcookie("pdfDownload", "done", time() + 60, "/");

		// 		echo $finalPdf;
		// 		exit;

		// 	} else {

		// 		$this->cocPdfLog('COC PDF SAVE PATH MODE | User ID: ' . $userid .' | COC ID: ' . $id .' | Save Path: ' . $save);

		// 		if (file_exists($save)) {
		// 			$this->cocPdfLog('COC PDF EXISTING FILE FOUND | User ID: ' . $userid .' | COC ID: ' . $id .' | Path: ' . $save);
		// 			unlink($save);

		// 			$this->cocPdfLog('COC PDF EXISTING FILE DELETED | User ID: ' . $userid .' | COC ID: ' . $id .' | Path: ' . $save);
		// 		}

		// 		file_put_contents($save, $finalPdf);
		// 		if(file_exists($qrFullPath)) {
		// 			unlink($qrFullPath);
		// 		}

		// 		$totalExecutionTime = microtime(true) - $startTime;

		// 		$this->cocPdfLog(
		// 			'COC PDF GENERATION COMPLETED | User ID: ' . $userid .
		// 				' | COC ID: ' . $id .
		// 				' | Total Execution Time: ' . round($totalExecutionTime, 3) . ' seconds'
		// 		);

		// 		$this->cocPdfLog('============================================================');
		// 		$this->cocPdfLog('');

		// 		return $save;
		// 	}




		// 	/** pdf tamper proofing - 11/02/2026 */
		// }

		// public function pdfelectroniccocreport($id, $userid,$save='')
		// {
		// 	try{


		// 		$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany']);

		// 		$pagedata['userdata']	 		= $userdata;

		// 		$pagedata['specialisations']	= explode(',', $pagedata['userdata']['specialisations']);

		// 		$pagedata['result']		    	= $this->Coc_Model->getCOCList('row', ['id' => $id], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);

		// 		$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 		$pagedata['designation2'] 		= $this->config->item('designation2');

		// 		// $specialisations 				= explode(',', $userdata['specialisations']);

		// 		$pagedata['installationtype']	= $this->getInstallationTypeList();

		// 		$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['ids' => ['1','2','3','5','6','7']]);

		// 		$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['ids' => ['4','8']]);

		// 		$pagedata['insurance_agencies']	= $this->Insuranceagencies_Model->getList('row', ['id' => $pagedata['result']['insurance_agencies']]);

		// 		// $noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 		$dataToEncode = [
		// 			'id' => $id,
		// 			'user_id' => $userid,
		// 			'from' => 'prod',
		// 		];

		// 		$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');

		// 		$verifyUrl = "https://pirb.co.za/verify-coc-report?data=" . urlencode($encoded);

		// 		// $qrDir = FCPATH . 'assets/coc_qr/'.$userid.'/';

		// 		// if(!is_dir($qrDir)) {
		// 		// 	mkdir($qrDir, 0775, true);
		// 		// }

		// 		// $qrpath = 'assets/coc_qr/'.$userid.'/qr_' . $id . '.png';
		// 		// $qrFullPath = FCPATH . $qrpath;

		// 		// if(file_exists($qrFullPath)) {
		// 		// 	unlink($qrFullPath);
		// 		// }

		// 		$qrDir = FCPATH . 'assets/coc_qr/';

		// 		if(!is_dir($qrDir)){
		// 			mkdir($qrDir, 0775, true);
		// 		}

		// 		$qrFileName = 'qr_' . $id . '_' . uniqid('', true) . '.png';
		// 		$qrFullPath = $qrDir . $qrFileName;

		// 		QRcode::png($verifyUrl, $qrFullPath, QR_ECLEVEL_H, 6);

		// 		// $pagedata['qr_image'] = $qrpath;

		// 		$pagedata['qr_image'] ='assets/coc_qr/'.$qrFileName;
		// 		/** add QR code on 17-03-2026 */



		// 		// if (count($noncompliance) > 0) {


		// 		// 	$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 		// 	$html = $this->load->view('pdf/electroniccoc_ncreport', (isset($pagedata) ? $pagedata : ''), true);

		// 		// }else{

		// 			$html = $this->load->view('pdf/electroniccocreport', (isset($pagedata) ? $pagedata : ''), true);
		// 		//}



		// 		$this->pdf->loadHtml($html);

		// 		$this->pdf->setPaper('A4', 'portrait');

		// 		// $this->pdf->render();

		// 		// $output = $this->pdf->output();

		// 		// $this->pdf->stream('Electronic COC Report '.$id);

		// 		/** pdf tamper proofing - 11/02/2026 */
		// 		$this->pdf->render();
		// 		$rawPdf = $this->pdf->output();
		// 		$finalPdf = $this->makeTamperProofPdf($rawPdf, $id);

		// 		if($save==''){				

		// 			$dir = FCPATH . 'assets/coc_reports/' . $userid . '/';
		// 			if (!is_dir($dir)) {
		// 				mkdir($dir, 0775, true);
		// 			}

		// 			$filePath = $dir . $id . '.pdf';

		// 			if(file_exists($filePath)) {
		// 				unlink($filePath);
		// 			}

		// 			file_put_contents($filePath, $finalPdf);

		// 			if(file_exists($qrFullPath)) {
		// 				unlink($qrFullPath);
		// 			}

		// 				// Clean buffer safely
		// 			if (ob_get_length() > 0) {
		// 				ob_end_clean();
		// 			}


		// 			//Stream final tamper-proof PDF
		// 			header("Content-type: application/pdf");

		// 			//for download
		// 			// header("Content-Disposition: attachment; filename=\"Electronic COC Report {$id}.pdf\"");
		// 			header("Content-Length: " . strlen($finalPdf));
		// 			header("Cache-Control: no-store, no-cache, must-revalidate");
		// 			header("Pragma: no-cache");
		// 			//setcookie("pdfDownload", "done", time()+60, "/");

		// 			echo $finalPdf;
		// 			exit;

		// 		}else{

		// 			if(file_exists($save)){					
		// 				unlink($save);				
		// 			}

		// 			file_put_contents($save, $finalPdf);

		// 			if(file_exists($qrFullPath)) {
		// 				unlink($qrFullPath);
		// 			}			

		// 			return $save;

		// 		}

		// 		/** pdf tamper proofing - 11/02/2026 */
		// 	}catch (Exception $e) {

		// 		$this->cocPdfLog('Error generating PDF: ' . $e->getMessage());

		// 		$absoluteFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';

		// 		if(file_exists($absoluteFile)){
		// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com', "COC PDF Generation Error", 'COC PDF Log file',$absoluteFile);
		// 		}


		// 	}
		// }

		// public function pdfelectroniccocreport($id, $userid, $save = '')
		// {
		// 	$this->cocPdfLog('============================================================');
		// 	$this->cocPdfLog('COC PDF START | COC ID: ' . $id . ' | User ID: ' . $userid . ' | Save: ' . ($save == '' ? 'NO' : 'YES'));
		// 	$this->cocPdfLog('============================================================');

		// 	$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany']);

		// 	$pagedata['userdata']	 		= $userdata;

		// 	$pagedata['specialisations']	= explode(',', $pagedata['userdata']['specialisations']);

		// 	$pagedata['result']		    	= $this->Coc_Model->getCOCList('row', ['id' => $id], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);

		// 	$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 	$pagedata['designation2'] 		= $this->config->item('designation2');

		// 	// $specialisations 				= explode(',', $userdata['specialisations']);

		// 	$pagedata['installationtype']	= $this->getInstallationTypeList();

		// 	$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['ids' => ['1', '2', '3', '5', '6', '7']]);

		// 	$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['ids' => ['4', '8']]);

		// 	$pagedata['insurance_agencies']	= $this->Insuranceagencies_Model->getList('row', ['id' => $pagedata['result']['insurance_agencies']]);

		// 	// $noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

		// 	$this->cocPdfLog('COC PDF DATA PREPARATION COMPLETE | COC ID: ' . $id);

		// 	$dataToEncode = [
		// 		'id' => $id,
		// 		'user_id' => $userid,
		// 		'from' => 'prod',
		// 	];

		// 	$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');

		// 	$verifyUrl = "https://pirb.co.za/verify-coc-report?data=" . urlencode($encoded);

		// 	$this->cocPdfLog('COC PDF VERIFICATION URL GENERATED | COC ID: ' . $id);

		// 	// $qrDir = FCPATH . 'assets/coc_qr/'.$userid.'/'; 

		// 	// if(!is_dir($qrDir)) { 

		// 	// 	mkdir($qrDir, 0775, true); 

		// 	// } 

		// 	// $qrpath = 'assets/coc_qr/'.$userid.'/qr_' . $id . '.png'; 

		// 	// $qrFullPath = FCPATH . $qrpath; 

		// 	// if(file_exists($qrFullPath)) { 

		// 	// 	unlink($qrFullPath); 

		// 	// } 

		// 	$qrDir = FCPATH . 'assets/coc_qr/';

		// 	if (!is_dir($qrDir)) {
		// 		mkdir($qrDir, 0775, true);
		// 	} else {
		// 	}

		// 	$qrFileName = 'qr_' . $id . '_' . uniqid('', true) . '.png';
		// 	$qrFullPath = $qrDir . $qrFileName;

		// 	$this->cocPdfLog('COC PDF QR GENERATION START | COC ID: ' . $id . ' | File: ' . $qrFileName);

		// 	QRcode::png($verifyUrl, $qrFullPath, QR_ECLEVEL_H, 6);

		// 	// $pagedata['qr_image'] = $qrpath; 

		// 	$pagedata['qr_image'] = 'assets/coc_qr/' . $qrFileName;
		// 	/** add QR code on 17-03-2026 */



		// 	// if (count($noncompliance) > 0) { 


		// 	// 	$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]); 

		// 	// 	$html = $this->load->view('pdf/electroniccoc_ncreport', (isset($pagedata) ? $pagedata : ''), true); 

		// 	// }else{ 

		// 	$this->cocPdfLog('COC PDF HTML GENERATION START | COC ID: ' . $id);

		// 	$html = $this->load->view('pdf/electroniccocreport', (isset($pagedata) ? $pagedata : ''), true);

		// 	$this->cocPdfLog('COC PDF HTML GENERATION COMPLETE | COC ID: ' . $id . ' | HTML SIZE: ' . strlen($html) . ' bytes');
		// 	//} 



		// 	$this->cocPdfLog('COC PDF LOAD HTML START | COC ID: ' . $id);

		// 	$this->pdf->loadHtml($html);

		// 	$this->pdf->setPaper('A4', 'portrait');

		// 	$this->cocPdfLog('COC PDF LOAD HTML COMPLETE | COC ID: ' . $id);
		
		// 		// $this->pdf->render(); 
		
		// 		// $output = $this->pdf->output(); 
		
		// 		// $this->pdf->stream('Electronic COC Report '.$id); 

		// 	/** pdf tamper proofing - 11/02/2026 */

		// 	$this->pdf->render();

		// 	$this->cocPdfLog('COC PDF RAW PDF OUTPUT START | COC ID: ' . $id);

		// 	$rawPdf = $this->pdf->output();

		// 	$this->cocPdfLog('COC PDF RAW PDF OUTPUT COMPLETE | COC ID: ' . $id . ' | Size: ' . round(strlen($rawPdf) / 1024, 2) . ' KB');

		// 	$this->cocPdfLog('COC PDF TAMPER PROOF START | COC ID: ' . $id);

		// 	$finalPdf = $this->makeTamperProofPdf($rawPdf, $id);

		// 	$this->cocPdfLog('COC PDF TAMPER PROOF COMPLETE | COC ID: ' . $id . ' | Size: ' . round(strlen($finalPdf) / 1024, 2) . ' KB');

		// 	if ($save == '') {

		// 		$dir = FCPATH . 'assets/coc_reports/' . $userid . '/';

		// 		if (!is_dir($dir)) {
		// 			mkdir($dir, 0775, true);
		// 		}

		// 		$filePath = $dir . $id . '.pdf';


		// 		// if(file_exists($filePath)) { 

		// 		// 	$this->cocPdfLog('COC PDF EXISTING FILE FOUND | COC ID: '.$id.' | Path: '.$filePath);

		// 		// 	unlink($filePath); 

		// 		// 	$this->cocPdfLog('COC PDF EXISTING FILE DELETED | COC ID: '.$id.' | Path: '.$filePath);
		// 		// } 

		// 		$this->cocPdfLog('COC PDF FILE SAVE START | COC ID: ' . $id . ' | Path: ' . $filePath);

		// 		$bytesWritten = file_put_contents($filePath, $finalPdf);

		// 		if ($bytesWritten !== false) {
		// 			$this->cocPdfLog('COC PDF FILE SAVE COMPLETE | COC ID: ' . $id . ' | Path: ' . $filePath . ' | Size: ' . round($bytesWritten / 1024, 2) . ' KB');
		// 		} else {
		// 			$this->cocPdfLog('COC PDF FILE SAVE FAILED | COC ID: ' . $id . ' | Path: ' . $filePath);
		// 		}

		// 		if (file_exists($qrFullPath)) {

		// 			$this->cocPdfLog('COC PDF QR DELETE START | COC ID: ' . $id . ' | File: ' . $qrFullPath);

		// 			unlink($qrFullPath);

		// 			$this->cocPdfLog('COC PDF QR DELETE COMPLETE | COC ID: ' . $id . ' | File: ' . $qrFullPath);
		// 		} else {
		// 			$this->cocPdfLog('COC PDF QR FILE NOT FOUND FOR DELETE | COC ID: ' . $id . ' | File: ' . $qrFullPath);
		// 		}

		// 		// Clean buffer safely 
		// 		if (ob_get_length() > 0) {

		// 			$this->cocPdfLog('COC PDF OUTPUT BUFFER FOUND | COC ID: ' . $id . ' | Length: ' . ob_get_length());

		// 			ob_end_clean();

		// 			$this->cocPdfLog('COC PDF OUTPUT BUFFER CLEANED | COC ID: ' . $id);
		// 		}


		// 		//Stream final tamper-proof PDF 
		// 		$this->cocPdfLog('COC PDF STREAM START | COC ID: ' . $id . ' | Size: ' . round(strlen($finalPdf) / 1024, 2) . ' KB');

		// 		header("Content-type: application/pdf");
		// 		header('Content-Disposition: inline; filename="Electronic COC Report ' . $id . '.pdf"');
		// 		header('Content-Length: ' . strlen($finalPdf));
		// 		header('Accept-Ranges: bytes');

		// 		$absoluteFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';

		// 		if (file_exists($absoluteFile)) {
		// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com', "COC PDF Generation Log - COC ID {$id}", 'COC PDF Log file', $absoluteFile);
		// 		}

		// 		echo $finalPdf;
		// 		exit;
		// 	} else {

		// 		$this->cocPdfLog('COC PDF CUSTOM SAVE MODE START | COC ID: ' . $id . ' | Path: ' . $save);

		// 		// if(file_exists($save)){					 
		// 		// 	unlink($save);
		// 		// } 

		// 		$bytesWritten = file_put_contents($save, $finalPdf);

		// 		if ($bytesWritten !== false) {
		// 			$this->cocPdfLog('COC PDF CUSTOM SAVE COMPLETE | COC ID: ' . $id . ' | Path: ' . $save . ' | Size: ' . round($bytesWritten / 1024, 2) . ' KB');
		// 		} else {
		// 			$this->cocPdfLog('COC PDF CUSTOM SAVE FAILED | COC ID: ' . $id . ' | Path: ' . $save);
		// 		}

		// 		if (file_exists($qrFullPath)) {

		// 			$this->cocPdfLog('COC PDF QR DELETE START | COC ID: ' . $id . ' | File: ' . $qrFullPath);

		// 			unlink($qrFullPath);

		// 			$this->cocPdfLog('COC PDF QR DELETE COMPLETE | COC ID: ' . $id . ' | File: ' . $qrFullPath);
		// 		} else {
		// 			$this->cocPdfLog('COC PDF QR FILE NOT FOUND FOR DELETE | COC ID: ' . $id . ' | File: ' . $qrFullPath);
		// 		}

		// 		$this->cocPdfLog('COC PDF COMPLETE | COC ID: ' . $id . ' | User ID: ' . $userid . ' | Custom Save Path: ' . $save);

		// 		$absoluteFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';

		// 		if (file_exists($absoluteFile)) {
		// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com', "COC PDF Generation Log - COC ID {$id}", 'COC PDF Log file', $absoluteFile);
		// 		}

		// 		return $save;
		// 	}

		// 	/** pdf tamper proofing - 11/02/2026 */
		// }
		public function pdfelectroniccocreport($id, $userid,$pdfdir='')
		{
				$this->cocPdfLog('============================================================');
				$this->cocPdfLog('COC PDF START | COC ID: '.$id.' | User ID: '.$userid.' | Save: '.($pdfdir == '' ? 'NO' : 'YES'));
				// //$this->cocPdfLog('============================================================');

				$userdata				 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany']);

				$pagedata['userdata']	 		= $userdata;

				$pagedata['specialisations']	= explode(',', $pagedata['userdata']['specialisations']);

				$pagedata['result']		    	= $this->Coc_Model->getCOCList('row', ['id' => $id], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);
			
				$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

				$pagedata['designation2'] 		= $this->config->item('designation2');

				// $specialisations 				= explode(',', $userdata['specialisations']);

				$pagedata['installationtype']	= $this->getInstallationTypeList();

				$pagedata['installation'] 		= $this->Installationtype_Model->getList('all', ['ids' => ['1','2','3','5','6','7']]);
				
				$pagedata['specialisations']	= $this->Installationtype_Model->getList('all', ['ids' => ['4','8']]);

				$pagedata['insurance_agencies']	= $this->Insuranceagencies_Model->getList('row', ['id' => $pagedata['result']['insurance_agencies']]);
				
				// $noncompliance					= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

				// //$this->cocPdfLog('COC PDF DATA PREPARATION COMPLETE | COC ID: '.$id);

				$dataToEncode = [
					'id' => $id,
					'user_id' => $userid,
					'from' => 'prod',
				];

				$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');

				$verifyUrl = "https://pirb.co.za/verify-coc-report?data=" . urlencode($encoded); 
				
				// //$this->cocPdfLog('COC PDF VERIFICATION URL GENERATED | COC ID: '.$id);
							
				// $qrDir = FCPATH . 'assets/coc_qr/'.$userid.'/'; 
		
				// if(!is_dir($qrDir)) { 
		
				// 	mkdir($qrDir, 0775, true); 
		
				// } 
		
				// $qrpath = 'assets/coc_qr/'.$userid.'/qr_' . $id . '.png'; 
		
				// $qrFullPath = FCPATH . $qrpath; 
		
				// if(file_exists($qrFullPath)) { 
		
				// 	unlink($qrFullPath); 
		
				// } 
		
				$qrDir = FCPATH . 'assets/coc_qr/'; 
		
				if(!is_dir($qrDir)){ 
					mkdir($qrDir, 0775, true); 
				}
		
				$qrFileName = 'qr_' . $id . '_' . uniqid('', true) . '.png'; 
				$qrFullPath = $qrDir . $qrFileName; 

				// //$this->cocPdfLog('COC PDF QR GENERATION START | COC ID: '.$id.' | File: '.$qrFileName);
		
				QRcode::png($verifyUrl, $qrFullPath, QR_ECLEVEL_H, 6); 

				// $pagedata['qr_image'] = $qrpath; 
		
				$pagedata['qr_image'] ='assets/coc_qr/'.$qrFileName; 
				/** add QR code on 17-03-2026 */ 
		
			
				// if (count($noncompliance) > 0) { 
		
		
				// 	$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]); 
		
				// 	$html = $this->load->view('pdf/electroniccoc_ncreport', (isset($pagedata) ? $pagedata : ''), true); 
		
				// }else{ 
		
					////$this->cocPdfLog('COC PDF HTML GENERATION START | COC ID: '.$id);

					$html = $this->load->view('pdf/electroniccocreport', (isset($pagedata) ? $pagedata : ''), true); 
					// echo $html;exit();

					////$this->cocPdfLog('COC PDF HTML GENERATION COMPLETE | COC ID: '.$id.' | HTML SIZE: '.strlen($html).' bytes');
				//} 
		
				
		
				////$this->cocPdfLog('COC PDF LOAD HTML START | COC ID: '.$id);

				$this->pdf->loadHtml($html); 

				$this->pdf->setPaper('A4', 'portrait'); 

				////$this->cocPdfLog('COC PDF LOAD HTML COMPLETE | COC ID: '.$id);
		
				// $this->pdf->render(); 
		
				// $output = $this->pdf->output(); 
		
				// $this->pdf->stream('Electronic COC Report '.$id); 
		
				/** pdf tamper proofing - 11/02/2026 */ 

				$this->pdf->render(); 

				////$this->cocPdfLog('COC PDF RAW PDF OUTPUT START | COC ID: '.$id);

				$rawPdf = $this->pdf->output(); 

				////$this->cocPdfLog('COC PDF RAW PDF OUTPUT COMPLETE | COC ID: '.$id.' | Size: '.round(strlen($rawPdf) / 1024, 2).' KB');
				$totalStart = microtime(true);

				$this->cocPdfLog('COC PDF TAMPER PROOF START | COC ID: '.$id);

				$finalPdf = $this->makeTamperProofPdf($rawPdf, $id); 

				$pdfEndTime = microtime(true);
				$pdfTime = round($pdfEndTime - $totalStart, 2);

				if (!$finalPdf) {
					$this->cocPdfLog('COC PDF TAMPER PROOF FAILED | COC ID: ' . $id .' | Time: ' . $pdfTime . ' sec');
				} else {

					$pdfSize = round(strlen($finalPdf) / 1024, 2);
					$this->cocPdfLog('COC PDF TAMPER PROOF COMPLETE | COC ID: ' . $id .' | Size: ' . $pdfSize . ' KB' .' | Time: ' . $pdfTime . ' sec');
				}

						
				if($pdfdir ==''){				 
					
					$dir = FCPATH . 'assets/coc_reports/' . $userid . '/'; 

					if (!is_dir($dir)) { 
						mkdir($dir, 0775, true); 
					}
		
					$filePath = $dir . $id . '.pdf'; 
				

					$bytesWritten = file_put_contents($filePath, $finalPdf); 

					if($bytesWritten !== false) {
						$this->cocPdfLog('COC PDF FILE SAVE COMPLETE | COC ID: '.$id.' | Path: '.$filePath.' | Size: '.round($bytesWritten / 1024, 2).' KB');
					} else {
						$this->cocPdfLog('COC PDF FILE SAVE FAILED | COC ID: '.$id.' | Path: '.$filePath);
					}
		
					if(file_exists($qrFullPath)) { 
						unlink($qrFullPath); 
					} 				
		
					// Clean buffer safely 
					if (ob_get_length() > 0) { 
						ob_end_clean(); 
					} 
		
					
					//Stream final tamper-proof PDF 
					//$this->cocPdfLog('COC PDF STREAM START | COC ID: '.$id.' | Size: '.round(strlen($finalPdf) / 1024, 2).' KB');

					header("Content-type: application/pdf"); 
					header('Content-Disposition: inline; filename="Electronic COC Report ' . $id . '.pdf"'); 
					header('Content-Length: ' . strlen($finalPdf));
					header('Accept-Ranges: bytes');

					$absoluteFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';

					if(file_exists($absoluteFile)){
						$this->CC_Model->sentMail('rameshkumar@itflexians.com',"COC PDF Generation Log - COC ID {$id}",'COC PDF Log file',$absoluteFile);
					}
		
					echo $finalPdf; 
					exit; 
		
				}else{ 

					if (!is_dir($pdfdir)) { 
						mkdir($pdfdir, 0775, true);
					}
		
					$pdffullPath = $pdfdir . $id . '.pdf'; 					
		
					$bytesWritten = file_put_contents($pdffullPath, $finalPdf); 

					if($bytesWritten !== false) {
						$this->cocPdfLog('COC PDF CUSTOM SAVE WITH FILEPATH COMPLETE | COC ID: '.$id.' | Path: '.$pdffullPath.' | Size: '.round($bytesWritten / 1024, 2).' KB');
					} else {

						$error = error_get_last();
						$this->cocPdfLog('COC PDF CUSTOM SAVE WITH FILEPATH FAILED | COC ID: ' . $id .' | Path: ' . $pdffullPath .' | Error: ' . ($error['message'] ?? 'Unknown error'));
						$absoluteFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';
						if(file_exists($absoluteFile)){
							$this->CC_Model->sentMail('rameshkumar@itflexians.com',"COC PDF Generation Log - COC ID {$id}",'COC PDF Log file',$absoluteFile);
						}

						return false;
					}
		
					if(file_exists($qrFullPath)) { 
						unlink($qrFullPath); 
					} 	
					
					return $pdffullPath;			
		
				} 
		
				/** pdf tamper proofing - 11/02/2026 */ 
		}

		public function makeTamperProofPdf($rawPdf, $fileIdentifier)
		{

			$totalStart = microtime(true);
			$tempDir = FCPATH . "temp/" . uniqid('cc_', true) . "/";
			if (!file_exists($tempDir)) mkdir($tempDir, 0777, true);

			$input      = $tempDir . "tp_raw_{$fileIdentifier}.pdf";
			$flatten    = $tempDir . "tp_flat_{$fileIdentifier}.pdf";
			$imgPrefix  = $tempDir . "tp_page_{$fileIdentifier}_";
			$final      = $tempDir . "electronic_coc_report_{$fileIdentifier}.pdf";

			file_put_contents($input, $rawPdf);

			$gs = "gs";

			// IMPORTANT: Use correct magick path (LIVE fix)
			$magick = "/usr/local/bin/magick";

			$watermarkPng = FCPATH . "assets/coc_watermark/stencil.png";

			/** 1. FLATTEN */
			$start = microtime(true);
			$cmdFlatten = "TMPDIR={$tempDir} $gs -dBATCH -dNOPAUSE -sDEVICE=pdfwrite "
				. "-sOutputFile=\"{$flatten}\" \"{$input}\"";

			exec($cmdFlatten);

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 1 - FLATTEN | COC ID: ' . $fileIdentifier .
			// 		' | Time: ' . round($time, 3) . ' sec' .
			// 		' | Size: ' . (file_exists($flatten) ? filesize($flatten) : 0) . ' bytes'
			// );

			/** 2. RASTERIZE (keep quality) */
			$start = microtime(true);
			$cmdImages = "TMPDIR={$tempDir} $gs -dNOPAUSE -dBATCH -sDEVICE=pngalpha -r200 "
				. "-sOutputFile=\"{$imgPrefix}%03d.png\" \"{$flatten}\"";

			exec($cmdImages);

			$pngFiles = glob("{$imgPrefix}*.png");

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 2 - RASTERIZE | COC ID: ' . $fileIdentifier .
			// 		' | Time: ' . round($time, 3) . ' sec' .
			// 		' | Pages: ' . count($pngFiles)
			// );


			/** 3. WATERMARK */
			$start = microtime(true);
			foreach ($pngFiles as $pageImg) {

				$pageStart = microtime(true);

				$tmpImg = $pageImg . "_tmp.png";

				$size = trim(shell_exec("$magick identify -format \"%wx%h\" \"$pageImg\""));

				$cmdOverlay = "TMPDIR={$tempDir} $magick \"$pageImg\" "
					. "\( \"$watermarkPng\" "
					. "-resize  {$size}! "
					. "-gravity center "
					. "-extent  {$size} "
					. "-alpha set -channel A -evaluate multiply 0.25 +channel \) "
					. "-compose over "
					. "-composite  \"$tmpImg\"";

				exec($cmdOverlay);
				//-resize 2480x3508\\! -alpha set -channel A -evaluate set 1% +channel 

				if (file_exists($tmpImg)) {
					rename($tmpImg, $pageImg);
				}

				$pageTime = microtime(true) - $pageStart;

				// $this->cocPdfLog(
				// 	'TAMPER WATERMARK PAGE | COC ID: ' . $fileIdentifier .
				// 		' | Page: ' . basename($pageImg) .
				// 		' | Time: ' . round($pageTime, 3) . ' sec'
				// );
			}

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 3 - WATERMARK | COC ID: ' . $fileIdentifier .
			// 		' | Total Time: ' . round($time, 3) . ' sec' .
			// 		' | Pages: ' . count($pngFiles)
			// );

			// $cmdWatermark = "TMPDIR={$tempDir} $magick mogrify "
			// 	. "-gravity center "
			// 	. "\( \"$watermarkPng\" "
			// 	. "-resize %[fx:w]x%[fx:h]! "
			// 	. "-alpha set -channel A -evaluate multiply 0.25 +channel \) "
			// 	. "-compose over -composite "
			// 	. "{$imgPrefix}*.png";

			// exec($cmdWatermark);


			/** 4. REBUILD (HDRI SAFE + QUALITY CONTROL) */

			$start = microtime(true);
			$files = implode(' ', array_map('escapeshellarg', $pngFiles));

			$cmdRebuild = "TMPDIR={$tempDir} $magick $files "
				. "-density 200 "
				. "-units PixelsPerInch "
				. "-strip "
				. "-clamp "
				. "-filter Lanczos "
				. "-compress zip "
				. "\"$final\"";

			exec($cmdRebuild);

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 4 - REBUILD | COC ID: ' . $fileIdentifier .
			// 		' | Time: ' . round($time, 3) . ' sec' .
			// 		' | Size: ' . (file_exists($final) ? filesize($final) : 0) . ' bytes'
			// );

			/** 5. TITLE */

			$start = microtime(true);
			$finalNamed = $tempDir . "Electronic_COC_Report_{$fileIdentifier}.pdf";

			$cmdTitle = "TMPDIR={$tempDir} $gs -dBATCH -dNOPAUSE -sDEVICE=pdfwrite "
				. "-sOutputFile=\"{$finalNamed}\" "
				. "-c \"[/Title (Electronic COC Report {$fileIdentifier}) /DOCINFO pdfmark\" "
				. "-f \"{$final}\"";

			exec($cmdTitle);

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 5 - TITLE | COC ID: ' . $fileIdentifier .
			// 		' | Time: ' . round($time, 3) . ' sec' .
			// 		' | Size: ' . (file_exists($finalNamed) ? filesize($finalNamed) : 0) . ' bytes'
			// );

			$start = microtime(true);

			$finalOutput = file_get_contents($finalNamed);

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 6 - READ FINAL PDF | COC ID: ' . $fileIdentifier .
			// 		' | Time: ' . round($time, 3) . ' sec'
			// );

			/** CLEANUP */

			$start = microtime(true);
			@unlink($input);
			@unlink($flatten);
			@unlink($final);

			foreach ($pngFiles as $file) @unlink($file);
			foreach (glob($tempDir . "*") as $file) @unlink($file);
			@rmdir($tempDir);

			$time = microtime(true) - $start;

			// $this->cocPdfLog(
			// 	'TAMPER STEP 7 - CLEANUP | COC ID: ' . $fileIdentifier .
			// 		' | Time: ' . round($time, 3) . ' sec'
			// );

			$totalTime = microtime(true) - $totalStart;

			$this->cocPdfLog(
				'TAMPER PROOF TOTAL | COC ID: ' . $fileIdentifier .
					' | Total Time: ' . round($totalTime, 3) . ' sec'
			);

			return $finalOutput;
		}

		//for debugging only - to test performance difference with and without watermark
		// public function makeTamperProofPdf($rawPdf, $fileIdentifier)
		// {
		// 	$debug = true;

		// 	if ($debug) {
		// 		echo "<pre>";
		// 		echo "=== DEBUG START ===\n";
		// 	}

		// 	$tempDir = FCPATH . "temp/" . uniqid('cc_', true) . "/";

		// 	if (!file_exists($tempDir)) {
		// 		mkdir($tempDir, 0777, true);
		// 	}

		// 	if ($debug) {
		// 		echo "Temp Directory: {$tempDir}\n";
		// 		echo "Writable: " . (is_writable($tempDir) ? 'YES' : 'NO') . "\n\n";
		// 	}

		// 	$input      = $tempDir . "tp_raw_{$fileIdentifier}.pdf";
		// 	$flatten    = $tempDir . "tp_flat_{$fileIdentifier}.pdf";
		// 	$imgPrefix  = $tempDir . "tp_page_{$fileIdentifier}_";
		// 	$final      = $tempDir . "electronic_coc_report_{$fileIdentifier}.pdf";

		// 	file_put_contents($input, $rawPdf);

		// 	if ($debug) {
		// 		echo "Input PDF Exists: " . (file_exists($input) ? 'YES' : 'NO') . "\n";
		// 		echo "Input PDF Size: " . filesize($input) . " bytes\n\n";
		// 	}

		// 	$gs = "gs";
		// 	$magick = "/usr/local/bin/magick";

		// 	$watermarkPng = FCPATH . "assets/coc_watermark/stencil.png";

		// 	if ($debug) {

		// 		echo "Ghostscript Path:\n";
		// 		echo shell_exec("which gs 2>&1");

		// 		echo "\nGhostscript Version:\n";
		// 		echo shell_exec("gs --version 2>&1");

		// 		echo "\nImageMagick Path:\n";
		// 		echo shell_exec("which magick 2>&1");

		// 		echo "\nImageMagick Version:\n";
		// 		echo shell_exec("magick --version 2>&1");

		// 		echo "\nWatermark File Exists: "
		// 			. (file_exists($watermarkPng) ? 'YES' : 'NO')
		// 			. "\n";

		// 		echo "Watermark Path: {$watermarkPng}\n\n";
		// 	}

		// 	/** 1. FLATTEN */

		// 	$cmdFlatten = "TMPDIR={$tempDir} $gs -dBATCH -dNOPAUSE -sDEVICE=pdfwrite "
		// 		. "-sOutputFile=\"{$flatten}\" \"{$input}\"";

		// 	$output = [];
		// 	$return = 0;

		// 	exec($cmdFlatten . " 2>&1", $output, $return);

		// 	if ($debug) {

		// 		echo "========================\n";
		// 		echo "STEP 1 : FLATTEN PDF\n";
		// 		echo "========================\n";

		// 		echo "Command:\n{$cmdFlatten}\n\n";

		// 		echo "Return Code: {$return}\n";

		// 		echo "Output:\n";
		// 		print_r($output);

		// 		echo "\nFlatten Exists: "
		// 			. (file_exists($flatten) ? 'YES' : 'NO')
		// 			. "\n";

		// 		if (file_exists($flatten)) {
		// 			echo "Flatten Size: "
		// 				. filesize($flatten)
		// 				. " bytes\n";
		// 		}

		// 		echo "\n";
		// 	}

		// 	/** 2. RASTERIZE */

		// 	$cmdImages = "TMPDIR={$tempDir} $gs -dNOPAUSE -dBATCH -sDEVICE=pngalpha -r200 "
		// 		. "-sOutputFile=\"{$imgPrefix}%03d.png\" \"{$flatten}\"";

		// 	$output = [];
		// 	$return = 0;

		// 	exec($cmdImages . " 2>&1", $output, $return);

		// 	if ($debug) {

		// 		echo "========================\n";
		// 		echo "STEP 2 : PNG GENERATION\n";
		// 		echo "========================\n";

		// 		echo "Command:\n{$cmdImages}\n\n";

		// 		echo "Return Code: {$return}\n";

		// 		echo "Output:\n";
		// 		print_r($output);

		// 		echo "\n";
		// 	}

		// 	$pngFiles = glob("{$imgPrefix}*.png");

		// 	if ($debug) {

		// 		echo "PNG Files Found: " . count($pngFiles) . "\n";

		// 		foreach ($pngFiles as $file) {
		// 			echo basename($file)
		// 				. " => "
		// 				. filesize($file)
		// 				. " bytes\n";
		// 		}

		// 		echo "\n";
		// 	}

		// 	/** 3. WATERMARK */

		// 	foreach ($pngFiles as $pageImg) {

		// 		$tmpImg = $pageImg . "_tmp.png";

		// 		$size = trim(
		// 			shell_exec("$magick identify -format \"%wx%h\" \"$pageImg\" 2>&1")
		// 		);

		// 		if ($debug) {
		// 			echo "------------------------\n";
		// 			echo "Processing Image: " . basename($pageImg) . "\n";
		// 			echo "Image Size: {$size}\n";
		// 		}

		// 		$cmdOverlay = "TMPDIR={$tempDir} $magick \"$pageImg\" "
		// 			. "\( \"$watermarkPng\" "
		// 			. "-resize {$size}! "
		// 			. "-gravity center "
		// 			. "-extent {$size} "
		// 			. "-alpha set -channel A -evaluate multiply 0.25 +channel \) "
		// 			. "-compose over "
		// 			. "-composite \"$tmpImg\"";

		// 		$output = [];
		// 		$return = 0;

		// 		exec($cmdOverlay . " 2>&1", $output, $return);

		// 		if ($debug) {

		// 			echo "Watermark Command:\n";
		// 			echo $cmdOverlay . "\n\n";

		// 			echo "Return Code: {$return}\n";

		// 			echo "Output:\n";
		// 			print_r($output);

		// 			echo "\nTmp File Exists: "
		// 				. (file_exists($tmpImg) ? 'YES' : 'NO')
		// 				. "\n\n";
		// 		}

		// 		if (file_exists($tmpImg)) {
		// 			rename($tmpImg, $pageImg);

		// 			if ($debug) {
		// 				echo "Watermark Applied Successfully\n\n";
		// 			}
		// 		}
		// 	}

		// 	/** 4. REBUILD */

		// 	$files = implode(' ', array_map('escapeshellarg', $pngFiles));

		// 	$cmdRebuild = "TMPDIR={$tempDir} $magick $files "
		// 		. "-density 200 "
		// 		. "-units PixelsPerInch "
		// 		. "-strip "
		// 		. "-clamp "
		// 		. "-filter Lanczos "
		// 		. "-compress zip "
		// 		. "\"$final\"";

		// 	$output = [];
		// 	$return = 0;

		// 	exec($cmdRebuild . " 2>&1", $output, $return);

		// 	if ($debug) {

		// 		echo "========================\n";
		// 		echo "STEP 4 : REBUILD PDF\n";
		// 		echo "========================\n";

		// 		echo "Command:\n{$cmdRebuild}\n\n";

		// 		echo "Return Code: {$return}\n";

		// 		echo "Output:\n";
		// 		print_r($output);

		// 		echo "\nFinal PDF Exists: "
		// 			. (file_exists($final) ? 'YES' : 'NO')
		// 			. "\n";

		// 		if (file_exists($final)) {
		// 			echo "Final PDF Size: "
		// 				. filesize($final)
		// 				. " bytes\n";
		// 		}

		// 		echo "\n";
		// 	}

		// 	/** 5. TITLE */

		// 	$finalNamed = $tempDir . "Electronic_COC_Report_{$fileIdentifier}.pdf";

		// 	$cmdTitle = "TMPDIR={$tempDir} $gs -dBATCH -dNOPAUSE -sDEVICE=pdfwrite "
		// 		. "-sOutputFile=\"{$finalNamed}\" "
		// 		. "-c \"[/Title (Electronic COC Report {$fileIdentifier}) /DOCINFO pdfmark\" "
		// 		. "-f \"{$final}\"";

		// 	$output = [];
		// 	$return = 0;

		// 	exec($cmdTitle . " 2>&1", $output, $return);

		// 	if ($debug) {

		// 		echo "========================\n";
		// 		echo "STEP 5 : PDF TITLE\n";
		// 		echo "========================\n";

		// 		echo "Command:\n{$cmdTitle}\n\n";

		// 		echo "Return Code: {$return}\n";

		// 		echo "Output:\n";
		// 		print_r($output);

		// 		echo "\nFinal Named PDF Exists: "
		// 			. (file_exists($finalNamed) ? 'YES' : 'NO')
		// 			. "\n";

		// 		if (file_exists($finalNamed)) {
		// 			echo "Final Named PDF Size: "
		// 				. filesize($finalNamed)
		// 				. " bytes\n";
		// 		}

		// 		echo "\n";
		// 	}

		// 	$finalOutput = file_exists($finalNamed)
		// 		? file_get_contents($finalNamed)
		// 		: '';

		// 	if ($debug) {

		// 		echo "========================\n";
		// 		echo "GENERATED FILES\n";
		// 		echo "========================\n";

		// 		foreach (glob($tempDir . "*") as $file) {

		// 			if (is_file($file)) {

		// 				echo basename($file)
		// 					. " => "
		// 					. filesize($file)
		// 					. " bytes\n";
		// 			}
		// 		}

		// 		echo "\n=== DEBUG END ===\n";
		// 		echo "Temp Files Preserved At:\n{$tempDir}\n";
		// 		echo "</pre>";
		// 	}

		// 	/*
		// 	* TEMPORARILY COMMENT CLEANUP DURING DEBUGGING
		// 	*/

		// 	/*
		// 	@unlink($input);
		// 	@unlink($flatten);
		// 	@unlink($final);

		// 	foreach ($pngFiles as $file) @unlink($file);
		// 	foreach (glob($tempDir . "*") as $file) @unlink($file);
		// 	@rmdir($tempDir);
		// 	*/

		// 	return $finalOutput;
		// }


		public function pdfnoncompliancereport($id, $userid, $save = '')
		{

			$pagedata['result']			= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail']);

			$pagedata['noncompliance'] 	= $this->Noncompliance_Model->getList('all', ['coc_id' => $id, 'user_id' => $userid]);

			$userdata				 	= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

			$pagedata['cwork_phone'] 	= $userdata['cwork_phone'];



			$html = $this->load->view('pdf/noncompliancereport', (isset($pagedata) ? $pagedata : ''), true);

			$options = new \Dompdf\Options();
			$options->set('isHtml5ParserEnabled', true);
			$options->set('isRemoteEnabled', true);

			$dompdf = new \Dompdf\Dompdf($options);
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'portrait');
			$dompdf->render();
			// $this->pdf->loadHtml($html);

			// $this->pdf->setPaper('A4', 'portrait');

			// $this->pdf->render();

			// $output = $this->pdf->output();
			$output = $dompdf->output();

			if ($save == '') {

				// $this->pdf->stream('Non Compliance Report '.$id);
				header('Content-Type: application/pdf');
				header('Content-Disposition: inline; filename="Non_Compliance_Report_' . $id . '.pdf"');
				header('Content-Length: ' . strlen($output));
				header('Accept-Ranges: bytes');

				echo $output;
				exit;
			} else {

				file_put_contents($save, $output);

				return $save;
			}
		}

		// public function cocreport($id, $title, $extras = [])
		// {
		// 	$invoice_data  			= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $id)->get()->row_array();
		// 	$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'vat percentage', json_encode($extras));

		// 	$pagedata['settings']	= $this->Systemsettings_Model->getList('row');
		// 	// print_r($invoice_data);exit();
		// 	if (!empty($invoice_data)) {
		// 		if ($invoice_data['vat_percentage'] != '') {
		// 			$pagedata['settings']['vat_percentage'] = $invoice_data['vat_percentage'];
		// 		} else {
		// 			$this->db->update('invoice_data_log', ['vat_percentage' => $pagedata['settings']['vat_percentage']], ['inv_id' => $id]);
		// 		}
		// 	} else {
		// 		$data['inv_id'] 		= $id;
		// 		$data['vat_percentage'] = $pagedata['settings']['vat_percentage'];
		// 		$this->db->insert('invoice_data_log', $data);
		// 	}

		// 	$pagedata['currency']   = $this->config->item('currency');

		// 	$pagedata['rowData'] 	= $this->Coc_Model->getListPDF('row', ['id' => $id, 'status' => ['0', '1']]);

		// 	$pagedata['rowData1'] 	= $this->Coc_Model->getPermissions('row');

		// 	$pagedata['rowData2'] 	= $this->Coc_Model->getPermissions1('row');

		// 	$pagedata['rowData3']	= $this->db->select('cost_value')->from('invoice_line_items')->where('inv_id', $id)->where('type', '1')->get()->row_array();

		// 	$pagedata['title'] 		= $title;

		// 	$pagedata['extras'] 	= $extras;

		// 	$pagedata['inv_id'] 	= $id;
		// 	$VAT          			= $pagedata['settings']["vat_percentage"];
		// 	$currency     			= $this->config->item('currency');
		// 	$rowData 				= $pagedata['rowData'];

		// 	if ($rowData['coc_type'] == '2') {
		// 		if ($rowData['delivery_type'] == '1') {
		// 			$delivery_method = 24;
		// 		} elseif ($rowData['delivery_type'] == '2') {
		// 			$delivery_method = 17;
		// 		} elseif ($rowData['delivery_type'] == '3') {
		// 			$delivery_method = 2;
		// 		} else {
		// 			$delivery_method = '';
		// 		}
		// 		$delivery_rate 	= 	$this->db->select('amount')->from('rates')->where('id', $delivery_method)->get()->row_array();
		// 		$deliverrate 	= 	$delivery_rate['amount'];
		// 	}

		// 	$latesubtotalamount 	= (isset($extras['latesubtotalamount'])) ? $extras['latesubtotalamount'] : 0;
		// 	$latediscount		 	= (isset($extras['latediscount'])) ? $extras['latediscount'] : 0;
		// 	$latevatamount 			= (isset($extras['latevatamount'])) ? $extras['latevatamount'] : 0;
		// 	$latetotalamount 		= (isset($extras['latetotalamount'])) ? $extras['latetotalamount'] : 0;
		// 	$cardfee 				= (isset($extras['cardfee'])) ? $extras['cardfee'] : 0;
		// 	$cardvatfee 			= (isset($extras['cardfee'])) ? round(($extras['cardfee'] * $VAT) / 100, 2) : 0;
		// 	$cardtotal 				= $cardfee + $cardvatfee;

		// 	$deliveryfee 			= (isset($extras['deliveryfee'])) ? $extras['deliveryfee'] : 0;
		// 	$deliveryvatfee 		= (isset($extras['deliveryfee'])) ? round(($extras['deliveryfee'] * $VAT) / 100, 2) : 0;
		// 	$deliverytotal 			= $deliveryfee + $deliveryvatfee;

		// 	$specialisationsfee 	= (isset($extras['specialisationsfee'])) ? $extras['specialisationsfee'] * $extras['specialisationsqty'] : 0;
		// 	$specialisationsvatfee 	= (isset($extras['specialisationsfee'])) ? round(($extras['specialisationsfee'] * $extras['specialisationsqty'] * $VAT) / 100, 2) : 0;
		// 	$specialisationstotal 	= $specialisationsfee + $specialisationsvatfee;

		// 	$assessmentfee 		= (isset($extras['assessmentfee'])) ? $extras['assessmentfee'] : 0;
		// 	$assessmentvatfee 	= (isset($extras['assessmentfee'])) ? round(($extras['assessmentfee'] * $VAT) / 100, 2) : 0;
		// 	$assessmenttotal 	= $assessmentfee + $assessmentvatfee;

		// 	/** 08-05-2026 */
		// 	$adminfee 		= (isset($extras['adminfee'])) ? $extras['adminfee'] : 0;
		// 	$adminvatfee 	= (isset($extras['adminfee'])) ? round(($extras['adminfee'] * $VAT) / 100, 2) : 0;
		// 	$admintotal 	= $adminfee + $adminvatfee;

		// 	$delivery_rate 		= (isset($delivery_rate['amount'])) ? $delivery_rate['amount'] : 0;
		// 	$discountrate = 0;

		// 	if ($rowData['usertype'] == '6') {

		// 		$subtotalrate 	= $delivery_rate + $rowData['cost_value'] + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee;
		// 		$rowData['total_due']  = $subtotalrate + $rowData['vat'];
		// 		$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee;
		// 		$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal;
		// 	} else {
		// 		$subtotalrate 	= $delivery_rate + $rowData['cost_value'] + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee + $assessmentfee + $adminfee;
		// 		$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee + $assessmentvatfee + $adminvatfee;
		// 		$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal + $assessmenttotal + $admintotal;
		// 	}

		// 	$this->db->update('invoice', ['total_amount' => $totalrate], ['inv_id' => $id]);
		// 	// echo "<pre>";print_r($pagedata);exit();	


		// 	$html 			= $this->load->view('pdf/coc', (isset($pagedata) ? $pagedata : ''), true);

		// 	$pdfFilePath 	= $id . '.pdf';

		// 	$filePath 		= FCPATH . 'assets/inv_pdf/';



		// 	if (file_exists($filePath . $pdfFilePath)) {
		// 		// echo $filePath.$pdfFilePath;exit();
		// 		unlink($filePath . $pdfFilePath);
		// 	}



		// 	$dompdf = new Dompdf();

		// 	$dompdf->loadHtml($html);

		// 	$dompdf->setPaper('A4', 'portrait');

		// 	$dompdf->render();

		// 	$output = $dompdf->output();

		// 	file_put_contents($filePath . $pdfFilePath, $output);



		// 	return $filePath . $pdfFilePath;
		// }

		public function cocreport($id, $title, $extras = [])
		{

			$invoice_data  			= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $id)->get()->row_array();

			$pagedata['settings']	= $this->Systemsettings_Model->getList('row');
			if (!empty($invoice_data)) {
				if ($invoice_data['vat_percentage'] != '') {
					$pagedata['settings']['vat_percentage'] = $invoice_data['vat_percentage'];
				} else {
					$this->db->update('invoice_data_log', ['vat_percentage' => $pagedata['settings']['vat_percentage']], ['inv_id' => $id]);
				}
			} else {
				$data['inv_id'] 		= $id;
				$data['vat_percentage'] = $pagedata['settings']['vat_percentage'];
				$this->db->insert('invoice_data_log', $data);
			}


			$pagedata['currency']   = $this->config->item('currency');

			$pagedata['rowData'] 	= $this->Coc_Model->getListPDF('row', ['id' => $id, 'status' => ['0', '1']]);

			$pagedata['rowData1'] 	= $this->Coc_Model->getPermissions('row');

			$pagedata['rowData2'] 	= $this->Coc_Model->getPermissions1('row');

			$pagedata['rowData3']	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $id)->where('type', '1')->get()->row_array();

			/** 23-11-2026 all line items, so the view can show the COC and PSAN unit price separately */
			$pagedata['lineItems']	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $id)->order_by('id', 'ASC')->get()->result_array();

			$pagedata['title'] 		= $title;

			$pagedata['extras'] 	= $extras;

			$pagedata['inv_id'] 	= $id;
			$VAT          			= $pagedata['settings']["vat_percentage"];
			$currency     			= $this->config->item('currency');
			$rowData 				= $pagedata['rowData'];
			$rowData3 				= $pagedata['rowData3'];

			$psanorder = $this->db->select('*')->from('psan_orders')->where('inv_id', $id)->get()->row_array();
			$pagedata['psanorder'] = $psanorder;

			// $this->CC_Model->sentMail('rameshkumar@itflexians.com','PSAN Orders', json_encode($psanorder));


			if ($rowData['inv_type'] == '1') {
				if ($rowData['coc_type'] == '2') {
					if ($rowData['delivery_type'] == '1') {
						$delivery_method = 24;
					} elseif ($rowData['delivery_type'] == '2') {
						$delivery_method = 17;
					} elseif ($rowData['delivery_type'] == '3') {
						$delivery_method = 2;
					} else {
						$delivery_method = '';
					}
					$delivery_rate 	= 	$this->db->select('amount')->from('rates')->where('id', $delivery_method)->get()->row_array();
					if (isset($rowData['delivery_cost']) && $rowData['delivery_cost'] !== '') {
						$delivery_rate = ['amount' => $rowData['delivery_cost']]; //[30-11-2026] fee charged on the order, not today's rate
					}
					$deliverrate 	= 	$delivery_rate['amount'];
				}
			}
			/** 30-11-2026 pdf/coc view needs the delivery rate for the courier line and totals */
			$pagedata['delivery_rate'] = (isset($delivery_rate['amount'])) ? $delivery_rate : ['amount' => 0];

			$latesubtotalamount 	= (isset($extras['latesubtotalamount'])) ? $extras['latesubtotalamount'] : 0;
			$latediscount		 	= (isset($extras['latediscount'])) ? $extras['latediscount'] : 0;
			$latevatamount 			= (isset($extras['latevatamount'])) ? $extras['latevatamount'] : 0;
			$latetotalamount 		= (isset($extras['latetotalamount'])) ? $extras['latetotalamount'] : 0;
			$cardfee 				= (isset($extras['cardfee'])) ? $extras['cardfee'] : 0;
			$cardvatfee 			= (isset($extras['cardfee'])) ? round(($extras['cardfee'] * $VAT) / 100, 2) : 0;
			$cardtotal 				= $cardfee + $cardvatfee;

			$deliveryfee 			= (isset($extras['deliveryfee'])) ? $extras['deliveryfee'] : 0;
			$deliveryvatfee 		= (isset($extras['deliveryfee'])) ? round(($extras['deliveryfee'] * $VAT) / 100, 2) : 0;
			$deliverytotal 			= $deliveryfee + $deliveryvatfee;

			$specialisationsfee 	= (isset($extras['specialisationsfee'])) ? $extras['specialisationsfee'] * $extras['specialisationsqty'] : 0;
			$specialisationsvatfee 	= (isset($extras['specialisationsfee'])) ? round(($extras['specialisationsfee'] * $extras['specialisationsqty'] * $VAT) / 100, 2) : 0;
			$specialisationstotal 	= $specialisationsfee + $specialisationsvatfee;

			$assessmentfee 		= (isset($extras['assessmentfee'])) ? $extras['assessmentfee'] : 0;
			$assessmentvatfee 	= (isset($extras['assessmentfee'])) ? round(($extras['assessmentfee'] * $VAT) / 100, 2) : 0;
			$assessmenttotal 	= $assessmentfee + $assessmentvatfee;

			/** 08-05-2026 */
			$adminfee 		= (isset($extras['adminfee'])) ? $extras['adminfee'] : 0;
			$adminvatfee 	= (isset($extras['adminfee'])) ? round(($extras['adminfee'] * $VAT) / 100, 2) : 0;
			$admintotal 	= $adminfee + $adminvatfee;

			$delivery_rate 	= (isset($delivery_rate['amount'])) ? $delivery_rate['amount'] : 0;
			$discountdata 	= $this->db->select('discount_amount')->from('invoice')->where('inv_id', $id)->get()->row_array();
			$discount 		= (float)($discountdata['discount_amount'] ?? 0);

			$actual_amount = 0;
			$psan_cost = 0;
			$coc_cost = 0;

			if ($rowData['inv_type'] == '1') {

				$psan_cost = !empty($psanorder)	? (float) ($psanorder['cost_value'] ?? 0) : 0;
				$coc_cost = (float) ($rowData['cost_value'] ?? 0);
				$actual_amount = $psan_cost + $coc_cost;
				//[30-11-2026] delivery fee in the VAT and total ($delivery_rate is 0 unless paper COC with courier/post)
				$taxable_amount = max(0, $actual_amount - $discount) + $delivery_rate; //[09-12-2026] CPD discount was not subtracted (Allocate made 198.04 -> 223.80), same as CC_Model::cocreport
				$rowData['vat'] = round(($taxable_amount * $VAT) / 100, 2);				$rowData['vat'] = round(($taxable_amount * $VAT) / 100, 2);
				$rowData['total_due'] = $taxable_amount + $rowData['vat'];
				//[30-11-2026] $rowData['vat'] = round(($actual_amount * $VAT) / 100, 2);
				//[30-11-2026] $rowData['total_due'] = $actual_amount + $rowData['vat'];

			} else {
				$base_amount  = $rowData3['cost_value'] ?? $rowData['cost_value'];
				$actual_amount = $base_amount;
				$taxable_amount = max(0, $base_amount - $discount);

				if ($rowData['inv_type'] == '6') {
					$rowData['vat'] = $rowData['vat'] ?? 0;
				} else {
					$rowData['vat'] = round(($taxable_amount * $VAT) / 100, 2);
				}

				$total_due = $taxable_amount + $rowData['vat'];
				$rowData['total_due'] = $total_due;
			}

			$beforeinvoiceupdate = [
				'actual_amount' => $actual_amount,
				'discount' => $discount,
				'vat' => $rowData['vat'],
				'totalrate' => $rowData['total_due']
			];

			// $this->CC_Model->sentMail('rameshkumar@itflexians.com','Before Invoice Update', json_encode($beforeinvoiceupdate));


			if ($rowData['usertype'] == '6') {

				$subtotalrate 	= $delivery_rate + $actual_amount + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee;
				// $rowData['total_due']  = $subtotalrate + $rowData['vat'];
				$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee;
				$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal;
			} else {
				$subtotalrate 	= $delivery_rate + $actual_amount + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee + $assessmentfee + $adminfee;
				$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee + $assessmentvatfee + $adminvatfee;
				$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal + $assessmenttotal + $admintotal;
			}

			$afterinvoiceupdate =[
				'subtotalrate' => $subtotalrate,
				'discount' => $discount,
				'vattotalrate' => $vattotalrate,
				'totalrate' => $totalrate
			];



			// $this->CC_Model->sentMail('rameshkumar@itflexians.com','Before Invoice Update', json_encode($afterinvoiceupdate));


			$this->db->update('invoice', ['total_cost' => $subtotalrate, 'discount_amount' => $discount, 'vat' => $vattotalrate, 'total_amount' => $totalrate], ['inv_id' => $id]);


			//$this->db->update('invoice', ['total_amount' => $totalrate], ['inv_id' => $id]);



			// $lineTotals = $this->db->select('SUM(cost_value) as subtotal')->from('invoice_line_items')->where('inv_id', $id)->get()->row_array();

			// $subtotalrate = round($lineTotals['subtotal'], 2);

			// $vattotalrate = round(($subtotalrate * $VAT) / 100,	2);

			// $totalrate = round(	$subtotalrate + $vattotalrate,2);


			// $this->db->update('invoice', ['total_cost'   => $subtotalrate,'vat'          => $vattotalrate,'total_amount' => $totalrate], ['inv_id' => $id]);


			$html 			= $this->load->view('pdf/coc', (isset($pagedata) ? $pagedata : ''), true);

			$pdfFilePath 	= $id . '.pdf';

			$filePath 		= FCPATH . 'assets/inv_pdf/';



			if (file_exists($filePath . $pdfFilePath)) {
				// echo $filePath.$pdfFilePath;exit();
				unlink($filePath . $pdfFilePath);
			}



			$dompdf = new Dompdf();

			$dompdf->loadHtml($html);

			$dompdf->setPaper('A4', 'portrait');

			$dompdf->render();

			$output = $dompdf->output();

			file_put_contents($filePath . $pdfFilePath, $output);



			return $filePath . $pdfFilePath;
		}

		


		function generaterenewalpdf($inv_id, $type = '', $pdftype = '')
		{

			// echo 'ffjljflkj';exit();
			$invoice 		= 	$this->db->get_where('invoice', ['inv_id' => $inv_id])->row_array();

			$orders 		= 	$this->db->get_where('coc_orders', ['inv_id' => $inv_id])->row_array();

			$userdata1		= 	$this->Plumber_Model->getList('row', ['id' => $invoice['user_id']], ['users', 'usersdetail', 'usersplumber']);

			$designation	= 	$userdata1['designation'];

			$settings 		= $this->Systemsettings_Model->getList('row');

			$otherfee = [];

			if ($userdata1['registration_card'] == '1') {

				$otherfee['cardfee'] = $this->getRates($this->config->item('cardfee'));
			}

			$specialisations = array_filter(explode(',', $userdata1['specialisations']));

			if (count($specialisations) > 0 && $settings['renewal_specialization'] == '1') {

				$otherfee['specialisationsfee'] = $this->getRates($this->config->item('specializationfee'));

				$otherfee['specialisationsqty'] = count($specialisations);
			}

			/* Include late item - 17/05/2024 */
			$lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where([
				'user_id' => $invoice['user_id'],
				'inv_id' => $inv_id,
				'description' => 'Late Penalty Fee'
			])->get()->row_array();

			if ($pdftype != '') $otherfee['type'] = $pdftype;



			if ($type == '1') $this->Renewal_Model->updatedata($invoice['user_id'], $designation, '3', $invoice['inv_id'], $orders['id'], $otherfee);



			$designation 	=	$this->config->item('designation2')[$designation];



			//unlink('./assets/inv_pdf/'.$inv_id.'.pdf'); 

			$rowData 		= 	$this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

			$invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();
			// print_r($invoice_data);exit();

			$description    = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
			$old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->get()->result_array();

			foreach ($old_result as $result) {
				if ($result['type'] == '1') {
					$description_line   = $result['description'];
					$description = $description_line;
				} else {
					$type   = $this->config->item('otherfee')[$result['type']];
					$otherfee[$type] = $result['cost_value'];
				}
			}
			/* Include late item - 17/05/2024 */
			if ($lateamount_result) {
				$lateamount       = $lateamount_result['cost_value'];
				$total_lateamount = $lateamount_result['total_due'];
				$vat_lateamount   = $lateamount_result['vat'];


				$this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);
			} else {
				if (isset($otherfee['latesubtotalamount']) && ($otherfee['latesubtotalamount'] != '')) {
					$invoice_data  			= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $inv_id)->get()->row_array();
					$currentvat = (!empty($invoice_data) && ($invoice_data['vat_percentage'] != '')) ? $invoice_data['vat_percentage'] : 0;
					if ($currentvat > 0 && !empty($old_result)) {
						$late_item = array_values(array_filter($old_result, function ($item) {
							return $item['type'] == 5;
						}))[0] ?? null;
						if (!empty($late_item)) {
							$lateamount       = $late_item['cost_value'];
							$vat_lateamount   = round(($late_item['cost_value'] * $currentvat) / 100, 2);
							$total_lateamount = $lateamount + $vat_lateamount;

							$this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);
						}
					} else {
						$this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);
					}
				} else {
					$this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);
				}
			}
		}



		public function mycptindex($pagestatus = '', $id = '', $userid = '')

		{

			$userdetails 	= $this->getUserDetails();

			$settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();





			$designationDB 	= $this->config->item('designation2')[$userdetails['designation']];



			if ($designationDB == 'Learner Plumber') {

				$designation = 'learner';
			} elseif ($designationDB == 'Technical Assistant Practitioner') {

				$designation = 'assistant';
			} elseif ($designationDB == 'Technical Operator Practitioner') {

				$designation = 'operating';
			} elseif ($designationDB == 'Licensed Plumber') {

				$designation = 'licensed';
			} elseif ($designationDB == 'Registered Plumber') { //Qualified Plumber

				$designation = 'qualified';
			} elseif ($designationDB == 'Master Plumber') {

				$designation = 'master';
			}

			$totalcpdDB = array_sum(array_column($settingsCPD, $designation));



			if ($id != '') {

				$dbexpirydate = $userdetails['expirydate'];

				$result = $this->Mycpd_Model->getQueueList('row', ['id' => $id, 'pagestatus' => $pagestatus]);

				if ($result) {

					$pagedata['result'] = $result;
				} else {

					set_flash_message('error', 'No Record Found.');

					redirect('plumber/mycpd/index');
				}
			}



			if ($this->input->post()) {

				$requestData 	= 	$this->input->post();

				// print_r($requestData);exit();
				$requestData['origin'] = 3; /* 09/03/2023 */
				$requestData['submitted_by'] = $this->getUserID();/* 13/03/2023 */

				/* NEW CPD - 24/12/2022 */
				if ($this->settings['cpd_mode'] == '1') {
					$requestData['image1'] = $requestData['image'];
					$requestData['image'] = explode(',', $requestData['image']);
					$requestData['submit'] = $requestData['submit_type'];
				}

				if ($requestData['submit'] == 'submit') {

					$requestData['performance_status'] = 'performance_status';



					$data 	=  $this->Mycpd_Model->actionInsert($requestData);
					if ($data) $message = 'CPD activity ' . (($id == '') ? 'submitted.' : 'updated.');
				} elseif ($requestData['submit'] == 'save') {

					// echo "<pre>";

					// print_r($requestData);die;



					$data 	=  $this->Mycpd_Model->actionSave($requestData);

					// echo "<pre>";

					// print_r($this->db->last_query());die;

					if ($data) $message = 'CPD activity ' . (($id == '') ? 'save' : 'updated') . ' successfully.';
				} else {

					$data 			= 	$this->Mycpd_Model->changestatus($requestData);

					$message		= 	'CPD activity deleted successfully.';
				}



				if (isset($data)) set_flash_message('success', $message);

				else set_flash_message('error', 'Try Later.');



				redirect('plumber/mycpd/index');
			}

			if ($pagestatus == '' || $pagestatus == '1') $pagestatuz = '1';

			else $pagestatuz = '0';



			$developmental 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'developmental']);

			$individual 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'individual']);

			$workbased 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'workbased']);



			if (count($developmental) > 0) $developmental = array_sum(array_column($developmental, 'points'));

			else $developmental = 0;

			if (count($individual) > 0) $individual = array_sum(array_column($individual, 'points'));

			else $individual = 0;

			if (count($workbased) > 0) $workbased = array_sum(array_column($workbased, 'points'));

			else $workbased = 0;

			$totalcpd = $developmental + $individual + $workbased;


			/* Start - Changed pagestatus as 2 - 05/09/2022 */
			$developmental1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'developmental']);

			$individual1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'individual']);

			$workbased1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'workbased']);
			/* End */


			if (count($developmental1) > 0) $developmental1 = array_sum(array_column($developmental1, 'points'));

			else $developmental1 = 0;

			if (count($individual1) > 0) $individual1 = array_sum(array_column($individual1, 'points'));

			else $individual1 = 0;

			if (count($workbased1) > 0) $workbased1 = array_sum(array_column($workbased1, 'points'));

			else $workbased1 = 0;

			$totalcpd1 = $developmental1 + $individual1 + $workbased1;



			// $pagedata['mycpd'] 			= $this->userperformancestatus(['performancestatus' => '1', 'auditorstatement' => '1']);

			$pagedata['totalcpdDB'] 	= $totalcpdDB;

			$pagedata['mycpd'] 			= $totalcpd;

			$pagedata['mycpd_previous']	= $totalcpd1;

			$userdata1					= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

			$pagedata['notification'] 	= $this->getNotification();

			$pagedata['cpdstreamID'] 	= $this->config->item('cpdstream');

			// $pagedata['pagestatus'] 	= $this->getPageStatus($pagestatus);

			$pagedata['pagestatus'] 	= ($pagestatus == '') ? '1' : $pagestatus;

			$pagedata['id'] 			= $userid;

			$pagedata['user_details'] 	= $userdata1;

			/* NEW CPD - 24/12/2022 */
			if ($this->settings['cpd_mode'] == '1') {
				$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
			}

			$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'knob', 'cpd', 'lightbox'];/* NEW CPD - 24/12/2022 */

			/* NEW CPD - 24/12/2022 */
			$cpdviewFile = 'plumber/mycpd/index';
			if ($this->settings['cpd_mode'] == '1')
				$cpdviewFile	= (($id != '') ? 'plumber/mycpd/modify_cpd' : 'plumber/mycpd/index_new');

			$data['content'] 			= $this->load->view($cpdviewFile, (isset($pagedata) ? $pagedata : ''), true);

			$this->layout2($data);
		}

		//Code added by thilip
		// public function mycpdindex($pagestatus='',$id='',$userid='')

		// {

		// 	$userdetails 	= $this->getUserDetails();

		// 	$settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();





		// 	$designationDB 	= $this->config->item('designation2')[$userdetails['designation']];



		// 	if ($designationDB == 'Learner Plumber') {

		// 		$designation = 'learner';

		// 	}elseif($designationDB == 'Technical Assistant Practitioner'){

		// 		$designation = 'assistant';

		// 	}elseif($designationDB == 'Technical Operator Practitioner'){

		// 		$designation = 'operating';

		// 	}elseif($designationDB == 'Licensed Plumber'){

		// 		$designation = 'licensed';

		// 	}elseif($designationDB == 'Registered Plumber'){ //Qualified Plumber

		// 		$designation = 'qualified';

		// 	}elseif($designationDB == 'Master Plumber'){

		// 		$designation = 'master';				

		// 	}

		// 	$totalcpdDB = array_sum(array_column($settingsCPD, $designation));

		// 	// print_r('hi');exit();

		// 	if($id!=''){


		// 		$dbexpirydate = $userdetails['expirydate'];

		// 		$result = $this->Mycpd_Model->getQueueList('row', ['id' => $id, 'pagestatus' => $pagestatus]);

		// 		if($result){
		// 			$pagedata['result'] = $result;

		// 		}else{

		// 			set_flash_message('error', 'No Record Found.');

		// 			redirect('plumbers/plumber/mycpd/index'); 

		// 		}

		// 	}



		// 	if($this->input->post()){

		// 		$requestData 	= 	$this->input->post();

		// 		$requestData['origin'] = 3; /* 09/03/2023 */
		// 		$requestData['submitted_by'] = $this->getUserID();/* 13/03/2023 */

		// 		/* NEW CPD - 24/12/2022 */
		// 		if($this->settings['cpd_mode'] =='1')
		// 		{
		// 			$requestData['image1'] = $requestData['image'];
		// 			$requestData['image'] = explode(',',$requestData['image']);
		// 			$requestData['submit'] = $requestData['submit_type'];
		// 		}		

		// 		if($requestData['submit']=='submit'){

		// 			$requestData['performance_status'] = 'performance_status';



		// 			$data 	=  $this->Mycpd_Model->actionInsert($requestData);
		// 			if($data) $message = 'CPD activity '.(($id=='') ? 'submitted.' : 'updated.');

		// 		}elseif($requestData['submit']=='save'){

		// 			// echo "<pre>";

		// 			// print_r($requestData);die;



		// 			$data 	=  $this->Mycpd_Model->actionSave($requestData);

		// 			// echo "<pre>";

		// 			// print_r($this->db->last_query());die;

		// 			if($data) $message = 'CPD activity '.(($id=='') ? 'saved' : 'updated').' successfully.';

		// 		}

		// 		else{

		// 			$data 			= 	$this->Mycpd_Model->changestatus($requestData);

		// 			$message		= 	'CPD activity deleted successfully.';

		// 		}



		// 		if(isset($data)) set_flash_message('success', $message);

		// 		else set_flash_message('error', 'Try Later.');



		// 		redirect('plumbers/plumber/mycpd/index'); 

		// 	}

		// 	if ($pagestatus =='' || $pagestatus =='1') $pagestatuz = '1';

		// 	else $pagestatuz = '0';



		// 	$developmental 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		// 	$individual 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'individual']);

		// 	$workbased 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		// 	$pending_points 		= $this->Mycpd_Model->pendingPoints('all',['user_id' =>$userid]);

		// 	$totalPoints = 0;
		// 	foreach ($pending_points as $row) {
		// 	    $totalPoints += $row['points'];
		// 	}


		// 	if (count($developmental) > 0) $developmental = array_sum(array_column($developmental, 'points')); 

		// 	else $developmental = 0;

		// 	if (count($individual) > 0) $individual = array_sum(array_column($individual, 'points')); 

		// 	else $individual = 0;

		// 	if (count($workbased) > 0) $workbased = array_sum(array_column($workbased, 'points')); 

		// 	else $workbased = 0;

		// 	$totalcpd = $developmental+$individual+$workbased;


		// 	/* Start - Changed pagestatus as 2 - 05/09/2022 */
		// 	$developmental1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		// 	$individual1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'individual']);

		// 	$workbased1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'workbased']);
		// 	/* End */


		// 	if (count($developmental1) > 0) $developmental1 = array_sum(array_column($developmental1, 'points')); 

		// 	else $developmental1 = 0;

		// 	if (count($individual1) > 0) $individual1 = array_sum(array_column($individual1, 'points')); 

		// 	else $individual1 = 0;

		// 	if (count($workbased1) > 0) $workbased1 = array_sum(array_column($workbased1, 'points')); 

		// 	else $workbased1 = 0;

		// 	$totalcpd1 = $developmental1+$individual1+$workbased1;



		// 	// $pagedata['mycpd'] 			= $this->userperformancestatus(['performancestatus' => '1', 'auditorstatement' => '1']);
		// 	$pagedata['pending_points'] = $totalPoints;

		// 	$pagedata['totalcpdDB'] 	= $totalcpdDB;

		// 	$pagedata['mycpd'] 			= $totalcpd;

		// 	$pagedata['mycpd_previous']	= $totalcpd1;

		// 	$userdata1					= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

		// 	$pagedata['notification'] 	= $this->getNotification();

		// 	$pagedata['cpdstreamID'] 	= $this->config->item('cpdstream');

		// 	// $pagedata['pagestatus'] 	= $this->getPageStatus($pagestatus);

		// 	$pagedata['pagestatus'] 	= ($pagestatus == '') ? '1' : $pagestatus;

		// 	$pagedata['id'] 			= $userid;

		// 	$pagedata['user_details'] 	= $userdata1;
		// 	/* NEW CPD - 24/12/2022 */
		// 	if($this->settings['cpd_mode'] =='1')
		// 	{
		// 		$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
		// 	}

		// 	$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'knob','cpd','lightbox'];/* NEW CPD - 24/12/2022 */

		// 	/* NEW CPD - 24/12/2022 */
		// 	$cpdviewFile = 'plumbers/plumber/mycpd/index';
		// 	if($this->settings['cpd_mode'] =='1')		
		// 		$pagedata['cpd_mode']	= 1;	

		// 	$data['content'] 			= $this->load->view($cpdviewFile, (isset($pagedata) ? $pagedata : ''), true);

		// 	$this->layout($data);

		// }
		//Code end by thilip


		public function userperformancestatus($data = [])
		{

			//echo "<pre>";print_r($data);die;

			$rollingavg 	= $this->getRollingAverage();

			$userid			= (isset($data['userid'])) ? $data['userid'] : $this->getUserID();

			$date			= date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));



			$extradata 				= $data;

			$extradata['date'] 		= $date;

			$extradata['archive'] 	= '0';



			if (count($data) == 0) {

				$extradata['plumberid'] = $userid;
			} elseif (count($data) > 0 && in_array('performancestatus', array_keys($data))) {

				unset($extradata['date']);

				unset($extradata['archive']);

				$extradata['plumberid'] = $userid;

				unset($data);
			}



			$results = $this->Plumber_Model->performancestatus('all', $extradata);

			//print_r($this->db->last_query());die;


			/* NEW DESIGN - 31/10/2023 */
			if (isset($data) && count($data) > 0) {

				if (isset($data['limit'])) {

					return $results;
				} elseif (isset($data['type']) && ($data['type'] = 'all')) {
					$useridsearch = array_search($userid, array_column($results, 'userid'));
					$rank =  ($useridsearch !== false) ? $useridsearch + 1 : 0;
					return ['rank' => $rank, 'results' => $results];
				} else {

					$useridsearch = array_search($userid, array_column($results, 'userid'));

					return ($useridsearch !== false) ? $useridsearch + 1 : 0;
				}
			} else {

				return count($results) ? array_sum(array_column($results, 'point')) : '0';
			}
		}



		public function performancestatusrollingaverage()
		{

			$data = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('rollingaverage')]);

			if ($data && isset($data['point']) && $data['point'] != '') {

				$this->db->trans_begin();

				$date = date('Y-m-d', strtotime(date('Y-m-d') . '-' . $data['point'] . ' months'));

				$this->db->update('auditor_statement', ['archive' => '1'], ['auditcompletedate <=' => $date, 'archive' => '0']);

				$this->db->update('cpd_activity_form', ['archive' => '1'], ['approved_date <=' => $date, 'archive' => '0']);

				$this->db->update('performance_status', ['archive' => '1'], ['enddate <=' => $date, 'archive' => '0']);



				if ($this->db->trans_status() === FALSE) {

					$this->db->trans_rollback();

					return false;
				} else {

					$this->db->trans_commit();

					return true;
				}
			}
		}



		public function performancestatusmail()

		{

			$warnings		= $this->Global_performance_Model->getWarningList('all', ['status' => ['1']]);

			$rollingavg 	= $this->getRollingAverage();

			$date			= date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));

			$settingsdetail = $this->Systemsettings_Model->getList('row');



			$datas = $this->Plumber_Model->performancestatus('all', ['plumbergroup' => '1', 'archive' => '0', 'date' => $date, 'performancestatus' => '1']);

			foreach ($datas as $data) {

				$explodepoint 	= explode(',', $data['point']);

				$plumberid		= $data['userid'];

				$warninglevel 	= '';

				$warningtext 	= '';



				foreach ($explodepoint as $plumberpoint) {

					for ($i = 0; $i < count($warnings); $i++) {



						if ($plumberpoint < 0) {

							$warningpoint = $warnings[$i]['point'];

							$warningend = isset($warnings[$i + 1]['point']) ? $warnings[$i + 1]['point'] : '0';



							if (

								($warningend != '0' && ((abs($warningpoint) <= abs($plumberpoint)) && (abs($warningend) > abs($plumberpoint)))) ||

								($warningend == '0' && ((abs($warningpoint) <= abs($plumberpoint))))

							) {

								$warninglevel = $i + 1;

								$warningtext  = $warnings[$i]['warning'];
							}
						}
					}
				}



				if ($warninglevel != '') {

					$userDetails = $this->getUserDetails($plumberid);

					$userwarning = $userDetails['performancestatus'];

					if ($userwarning != $warninglevel) {

						$this->db->update('users', ['performancestatus' => $warninglevel], ['id' => $plumberid]);

						$notificationid 	= ['9', '10', '11', '12'];

						$notificationdata 	= $this->Communication_Model->getList('row', ['id' => $notificationid[$warninglevel - 1], 'emailstatus' => '1']);



						if ($notificationdata) {

							$plumber 	= $this->Plumber_Model->getList('row', ['id' => $plumberid], ['users', 'usersdetail']);

							$body 		= str_replace(['{Plumbers Name and Surname}', '{Performance warning status}'], [$plumber['name'] . ' ' . $plumber['surname'], $warningtext], $notificationdata['email_body']);

							$this->CC_Model->sentMail($plumber['email'], $notificationdata['subject'], $body);
						}



						if ($settingsdetail && $settingsdetail['otp'] == '1') {

							$smsdata 	= $this->Communication_Model->getList('row', ['id' => $notificationid[$warninglevel - 1], 'smsstatus' => '1']);



							if ($smsdata) {

								$sms = str_replace(['{performance warning status}.'], [$warningtext], $smsdata['sms_body']);

								$this->sms(['no' => $plumber['mobile_phone'], 'msg' => $sms]);
							}
						}



						if ($warninglevel == '4') {

							$this->db->update('users', ['status' => '2'], ['id' => $plumberid]);

							$this->db->update('users_detail', ['status' => '2'], ['user_id' => $plumberid]);
						}
					}
				} else {

					$this->db->update('users', ['performancestatus' => '0'], ['id' => $plumberid]);
				}
			}
		}



		public function diaryactivity($requestdata = [])

		{

			$data['results'] 	= $this->Diary_Model->getList('all', $requestdata);

			//print_r($this->db->last_query());die;

			return $this->load->view('common/diary', $data, true);
		}

		public function sms($data)
		{
			$no = str_replace([' ', '(', ')', '-'], ['', '', '', ''], trim($data['no']));
			// print_r($data);exit();
			//if($no[0]=='0') $no = substr($no, 1);

			if (isset($data['userid']) && isset($data['email']) && isset($data['otpcode'])) {

				$body 	= '
			Hi,<br>
				Please use the following OTP code for the Audit-IT website.<br>
				OTP code: ' . $data['otpcode'] . '<br>
				Best Regards<br>
				The PIRB Team<br>
				Tel: 0861 747 275<br>
				Email: info@pirb.co.za<br>
				Please do not reply to this email, as it will not be responded to.
				';
				$this->CC_Model->sentMail($data['email'], 'OTP Verification', $body);
			}

			$sms_action['request'] = [
				'number' => $no,
				'message' => $data['msg']
			];

			$apiKey 	= $this->config->item('sms_client_id');
			$apiSecret  = $this->config->item('sms_client_secret');
			$accountApiCredentials = $apiKey . ':' . $apiSecret;

			$base64Credentials = base64_encode($accountApiCredentials);
			$authHeader = 'Authorization: Basic ' . $base64Credentials;

			$authEndpoint = $this->config->item('sms_authEndpoint');

			$authOptions = array(
				'http' => array(
					'header'  => $authHeader,
					'method'  => 'GET',
					'ignore_errors' => true
				)
			);

			$authContext  = stream_context_create($authOptions);

			$result = file_get_contents($authEndpoint, false, $authContext);

			$authResult = json_decode($result);

			$status_line = $http_response_header[0];
			preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
			$status = $match[1];

			if ($status === '200') {
				$authToken = $authResult->{'token'};
				$sms_action['auth_response'] = $authResult;

				$sendUrl = $this->config->item('sms_portal');

				$authHeader = 'Authorization: Bearer ' . $authToken;

				$sendData = '{"messages" : [ { "content" : "' . $data['msg'] . '", "destination" : "' . $no . '" } ] }';

				$options = array(
					'http' => array(
						'header'  => array("Content-Type: application/json", $authHeader),
						'method'  => 'POST',
						'content' => $sendData,
						'ignore_errors' => true
					)
				);
				$context  = stream_context_create($options);

				$sendResult = file_get_contents($sendUrl, false, $context);

				$status_line = $http_response_header[0];
				preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
				$status = $match[1];

				if ($status === '200')
					$sms_action['response'] = $sendResult;
				else
					$sms_action['error'] = ['Error' => $sendResult];
			} else
				$sms_action['error'] = ['authError' => $authResult];

			if (!empty($sms_action)) {
				if (isset($sms_action['request']))
					$request['request']			= json_encode($sms_action['request']);
				if (isset($sms_action['auth_response']))
					$request['auth_response']	= json_encode($sms_action['auth_response']);
				if (isset($sms_action['response']))
					$request['response']		= $sms_action['response'];
				if (isset($sms_action['error']))
					$request['error']			= json_encode($sms_action['error']);

				$request['datetime'] = date('Y-m-d H:i:s');
				$this->db->insert('sms_log', $request);
			}
		}



		public function sms_old($data)

		{
			$no = str_replace([' ', '(', ')', '-'], ['', '', '', ''], trim($data['no']));

			if ($no[0] == '0') $no = substr($no, 1);

			/* 10/11/2022 */
			/*$param = [

			'Type' 		=> 'sendparam',

			'username' 	=> 'PIRB Registration',

			'password' 	=> 'Plumber',

			'numto' 	=> '+'.$no,

			'data1' 	=> $data['msg']

		];*/
			/* 10/11/2022 */
			$param = [
				'Type' 		=> $this->config->item('smstype'),
				'username' 	=> $this->config->item('smsusername'),
				'password' 	=> $this->config->item('smspassword'),
				'numto' 	=> '+' . $no,
				'data1' 	=> $data['msg']
			];

			if (isset($data['userid']) && isset($data['email']) && isset($data['otpcode'])) {

				$body 	= '

			Hi,<br>



				Please use the following OTP code for the Audit-IT website.<br>

				OTP code: ' . $data['otpcode'] . '<br>



				Best Regards<br>



				The PIRB Team<br>

				Tel: 0861 747 275<br>

				Email: info@pirb.co.za<br>



				Please do not reply to this email, as it will not be responded to.

				';

				$this->CC_Model->sentMail($data['email'], 'OTP Verification', $body);

				// $this->CC_Model->sentMail('suresh@itflexsolutions.com', 'Test OTP Verification', $body);

			}


			/* 10/11/2022 */
			//$url = 'http://www.mymobileapi.com/api5/http5.aspx';
			/* 10/11/2022 */
			$url = $this->config->item('smsurl');


			if (isset($data['smsenable']) && $data['smsenable'] == '1') {

				$this->curlRequest($url, 'GET', $param);
			}
		}



		public function curlRequest($url, $method, $param = [])

		{
			$curlaction['url'] = $url;



			$curl = curl_init();



			if (!$curl) {

				die("Couldn't initialize a cURL handle");
			}





			if ($method == 'GET' && count($param) > 0) {

				$curlaction['request'] = json_encode($param);

				$url = $url . '?' . http_build_query($param);
			}

			curl_setopt($curl, CURLOPT_URL, $url);

			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json'));

			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);



			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);



			if ($method == 'POST' && count($param) > 0) {

				$param = json_encode($param);

				$curlaction['request'] = $param;

				curl_setopt($curl, CURLOPT_POSTFIELDS, $param);
			}



			$result = curl_exec($curl);



			if (curl_errno($curl)) {

				//return false;

				//echo 'cURL error: ' . curl_error($curl); 

				$curlaction['error'] = curl_error($curl);
			} else {

				// print_r(curl_getinfo($curl)); 

				$curlaction['info'] = json_encode(curl_getinfo($curl));
			}


			curl_close($curl);



			$curlaction['response'] = $result;

			$this->curlAction($curlaction);

			return $result;
		}



		public function curlAction($data)

		{

			$this->db->trans_begin();



			$datetime		= 	date('Y-m-d H:i:s');



			if (isset($data['url']))		 		$request['url'] 			= $data['url'];

			if (isset($data['request']))		 	$request['request'] 		= $data['request'];

			if (isset($data['response']))		$request['response'] 		= $data['response'];

			if (isset($data['error']))			$request['error'] 			= $data['error'];

			if (isset($data['info']))			$request['info'] 			= $data['info'];



			$request['datetime'] 	= $datetime;

			$this->db->insert('curl_log', $request);



			if ($this->db->trans_status() === FALSE) {

				$this->db->trans_rollback();

				return false;
			} else {

				$this->db->trans_commit();

				return true;
			}
		}

		public function lmscurl($data)
		{

			$url = 'https://iopsatraining.co.za/wp-json/lms/v2/users/register/';

			$method = 'GET';

			$curlaction['url'] = $url;

			$curl = curl_init();



			$param = [

				'firstname' 		=> $data['firstname'],

				'surname' 			=> $data['surname'],

				'password' 			=> $data['password'],

				// 'username' 			=> $data['username'],

				'email' 			=> $data['email'],

				'nickname' 			=> $data['nickname'],

			];

			$curlaction['request'] = json_encode($param);

			$url = $url . '?' . http_build_query($param);



			curl_setopt($curl, CURLOPT_URL, $url);

			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json'));

			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);

			$result = curl_exec($curl);

			if (curl_errno($curl)) {

				//return false;

				//echo 'cURL error: ' . curl_error($curl); 

				$curlaction['error'] = curl_error($curl);
			} else {

				// print_r(curl_getinfo($curl)); 

				$curlaction['info'] = json_encode(curl_getinfo($curl));
			}



			curl_close($curl);

			$curlaction['response'] = $result;

			$curlaction['userid'] 	= $data['userid'];

			$curlaction['lms_status'] = '1';

			$this->lmscurlaction($curlaction);

			return $result;
		}



		public function lmscurlaction($data)
		{

			$request['lms_status'] = $data['lms_status'];

			$this->db->update('users_plumber', $request, ['user_id' => $data['userid']]);

			return true;
		}



		public function pirbonline_curl($data)
		{

			//$url = 'https://www.pirbonline.co.za/wp-json/api/users/register';

			$pirbonlineurl = 'https://www.pirb.co.za/'; //$this->config->item('pirbonlinesiteurl');

			$url   = $pirbonlineurl . '/wp-json/api/users/register';

			$method = 'POST';

			$curlaction['url'] = $url;

			$curl = curl_init();



			$param = [

				'firstname' 		=> $data['firstname'],

				'surname' 			=> $data['surname'],

				'email' 			=> $data['email'],

				'password' 			=> $data['password'],

				'username' 			=> $data['username'],

				'nickname' 			=> $data['nickname'],

				//'userid' 			=> $data['userid'],

			];

			$curlaction['request'] = json_encode($param);

			$url = $url . '?' . http_build_query($param);



			//echo "url-";echo "<pre>";print_r($url);die;



			curl_setopt($curl, CURLOPT_URL, $url);

			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json'));

			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);

			$result = curl_exec($curl);

			if (curl_errno($curl)) {

				//return false;

				//echo 'cURL error: ' . curl_error($curl); 

				$curlaction['error'] = curl_error($curl);
			} else {

				// print_r(curl_getinfo($curl)); die;

				$curlaction['info'] = json_encode(curl_getinfo($curl));
			}



			curl_close($curl);

			$curlaction['response'] = $result;

			$curlaction['userid'] 	= $data['userid'];

			//$curlaction['lms_status'] = '1';

			$curlaction['pirbonline_status'] = '1';

			//echo "pirbonline_curl-";echo "<pre>";print_r($curlaction);die;

			$this->pirbonline_curlaction($curlaction);

			return $result;
		}



		public function pirbonline_curlupdate($data)
		{

			//echo "pirbonline_curlupdate-";echo "<pre>";print_r($data);die;

			//$url = 'https://www.pirbonline.co.za/wp-json/api/users/update';

			$pirbonlineurl = $this->config->item('pirbonlinesiteurl');

			$url   = $pirbonlineurl . '/wp-json/api/users/update';

			$method = 'POST';

			$curlaction['url'] = $url;

			$curl = curl_init();



			$param = [

				'userid' 			=> $data['userid'],

				'email' 			=> $data['email'],

				'password' 			=> $data['password'],



			];

			$curlaction['request'] = json_encode($param);

			// echo "pirbonline_curl-";
			// echo "<pre>";
			// print_r($param);
			// die;

			$url = $url . '?' . http_build_query($param);



			curl_setopt($curl, CURLOPT_URL, $url);

			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json'));

			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);

			$result = curl_exec($curl);

			if (curl_errno($curl)) {

				//return false;

				//echo 'cURL error: ' . curl_error($curl); 

				$curlaction['error'] = curl_error($curl);
			} else {

				// print_r(curl_getinfo($curl)); die;

				$curlaction['info'] = json_encode(curl_getinfo($curl));
			}



			curl_close($curl);

			//echo "pirbonline_curl-";echo "<pre>";print_r($curlaction);die;

			$curlaction['response'] = $result;

			$curlaction['userid'] 	= $data['userid'];

			$curlaction['pirbonline_status'] = '1';

			$curlaction['pirbonline_curlupdate'] = 'pirbonline_curlupdate';

			//echo "pirbonline_curl-";echo "<pre>";print_r($curlaction);

			$this->pirbonline_curlaction($curlaction);

			//return $result;

		}

		/* 22/09/2023 */
		public function pirbonline_curlupdatename($data)
		{
			$pirbonline_curl 	= $this->config->item('pirbonlinesiteurl');
			$url   				= $pirbonline_curl . '/wp-json/api/users/updatename';
			$method 			= 'POST';
			$curlaction['url'] 	= $url;

			$curl 	= curl_init();
			$param 	= [
				'userid'	=> $data['userid'],
				'firstname' => $data['firstname'],
				'surname'   => $data['surname'],
				'nickname'	=> $data['firstname']
			];

			$curlaction['request'] 	= json_encode($param);
			$url 					= $url . '?' . http_build_query($param);

			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json'));
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
			$result = curl_exec($curl);

			if (curl_errno($curl))
				$curlaction['error'] = curl_error($curl);
			else
				$curlaction['info'] = json_encode(curl_getinfo($curl));

			curl_close($curl);

			$curlaction['response'] 				= $result;
			$curlaction['userid']   				= $data['userid'];
			$curlaction['pirbonline_status'] 		= '1';
			$curlaction['pirbonline_curlupdate'] 	= 'pirbonline_curlupdate';

			$this->pirbonline_curlaction($curlaction);
		}


		public function pirbonline_curlaction($data)
		{

			//echo "pirbonline_curlaction request-";echo "<pre>"; 

			//echo "pirbonline_curlaction-";echo "<pre>";print_r($data);die;

			$request = json_decode($data['request'], true);

			$response = json_decode($data['response'], true);

			if ((isset($request['firstname']) && isset($request['surname']) && isset($request['email']) && isset($request['password']) && isset($request['username']) && isset($request['nickname'])) && !isset($data['pirbonline_curlupdate'])) { //update

				if ($response['status'] == '1') { // Newly registered

					//echo "resiter";die;

					//echo "data-";echo "<pre>";print_r($data);

					//echo "request-";echo "<pre>";print_r($response);



					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];

					$this->db->update('users_plumber', $requests, ['user_id' => $data['userid']]);

					//echo "status1---";die;



				} else if ($response['status'] == '0') {	// Already exists

					//echo "status0---";die;		    	

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];



					$this->db->update('users_plumber', $requests, ['user_id' => $data['userid']]);

					//echo "status0---";die;



				} else if ($response['status'] == '2') {	//exists with different password

					//echo "status2---";die;		    	

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];



					$email = $request['email'];

					$admin_mail = $settings_detail['email'];

					$body = $requests['pirbonline_comments'];



					$this->db->update('users_plumber', $requests, ['user_id' => $data['userid']]);



					//mail($admin_mail, 'Password Not Match',$body);

					//echo "status0---";die;



				}
			}





			if ((isset($request['firstname']) && isset($request['surname']) && isset($request['email']) && isset($request['password']) && isset($request['username']) && isset($request['nickname'])) && isset($data['pirbonline_curlupdate'])) { //update

				if ($response['status'] == '1') { // Newly registered

					//echo "update";die;

					//echo "data-";echo "<pre>";print_r($data);

					//echo "request-";echo "<pre>";print_r($response);



					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];

					$this->db->update('users_plumber', $requests, ['pirbonline_regno' => $data['userid']]);

					//print_r($this->db->last_query());die;

					//echo "status1---";die;



				} else if ($response['status'] == '0') {	// Already exists

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];



					$this->db->update('users_plumber', $requests, ['pirbonline_regno' => $data['userid']]);

					//echo "status0---";die;



				} else if ($response['status'] == '2') {	//exists with different password

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];



					$email = $request['email'];



					$settings_detail	 				= $this->Systemsettings_Model->getList('row');

					$admin_mail = $settings_detail['email'];

					$body = $requests['pirbonline_comments'];



					$this->db->update('users_plumber', $requests, ['pirbonline_regno' => $data['userid']]);



					mail($admin_mail, 'Password Not Match', $body);
				}
			}





			if ((isset($request['firstname']) && isset($request['surname']) && isset($request['email']) && isset($request['password']) && isset($request['username']) && isset($request['nickname'])) || !isset($data['pirbonline_curlupdate'])) { //register

				if ($response['status'] == '1') { // Newly registered

					//echo "new register";die;

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];

					$this->db->update('users_plumber', $requests, ['user_id' => $data['userid']]);

					//echo "status1---";die;



				} else if ($response['status'] == '0') {	// Already exists

					//echo "status0---";die;		    	

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];



					$this->db->update('users_plumber', $requests, ['user_id' => $data['userid']]);

					//echo "status0---";die;



				} else if ($response['status'] == '2') {	//exists with different password

					//echo "status2---";die;		    	

					$requests['pirbonline_status'] = $data['pirbonline_status'];

					$requests['pirbonline_regno'] = $response['userid'];

					$requests['pirbonline_comments'] = $response['message'];



					$email = $request['email'];



					$this->db->update('users_plumber', $requests, ['user_id' => $data['userid']]);



					$settings_detail	 				= $this->Systemsettings_Model->getList('row');

					$admin_mail = $settings_detail['email'];

					$body = $requests['pirbonline_comments'];



					mail($admin_mail, 'Password Not Match', $body);

					//echo "status0---";die;



				}
			}
		}







		public function cronLog($extras = [])
		{

			$requestdata0['filename'] 		= $extras['filename'];

			$requestdata0['start_time'] 	= $extras['start_time'];

			$requestdata0['end_time'] 		= $extras['end_time'];

			$result = $this->db->insert('cron_log', $requestdata0);
		}





		public function downloadfile($file)
		{

			if (file_exists($file)) {

				header('Content-Description: File Transfer');

				header('Content-Type: application/octet-stream');

				header('Content-Disposition: attachment; filename="' . basename($file) . '"');

				header('Expires: 0');

				header('Cache-Control: must-revalidate');

				header('Pragma: public');

				header('Content-Length: ' . filesize($file));

				readfile($file);

				exit;
			}
		}



		function base64conversion($path)
		{

			$type = pathinfo($path, PATHINFO_EXTENSION);

			$data = file_get_contents($path);

			return 'data:image/' . $type . ';base64,' . base64_encode($data);
		}



		function currencyconvertor($currency)
		{

			$amount 	= number_format(floor($currency * 100) / 100, 2, ".", "");

			$lastchr	= $amount[strlen($amount) - 1];



			if ($lastchr < 5) {

				$amount[strlen($amount) - 1] = '0';
			} else {

				$amount[strlen($amount) - 1] = '5';
			}



			return $amount;
		}



		public function plumberregistrationdocument($result)
		{

			$filename				= 'registrationletter' . date("dmY") . '.docx';

			$userid					= $result['id'];



			$postaladdress 		= isset($result['postaladdress']) ? explode('@-@', $result['postaladdress']) : [];

			$address				= isset($postaladdress[2]) ? $postaladdress[2] : '';

			$suburb 				= isset($postaladdress[3]) ? $this->Managearea_Model->getList('row', ['id' => $postaladdress[3]]) : '';

			$city					= isset($postaladdress[4]) ? $this->Managearea_Model->getListCity('row', ['id' => $postaladdress[4]]) : '';

			$province 				= isset($postaladdress[5]) ? $this->Managearea_Model->getListProvince('row', ['id' => $postaladdress[5]]) : '';

			$postalcode 			= isset($postaladdress[6]) ? $postaladdress[6] : '';

			$designationid 			= isset($result['designation']) ? $result['designation'] : '';

			$specialisationsid 		= isset($result['specialisations']) ? array_filter(explode(',', $result['specialisations'])) : [];

			$expirydatestart 		= isset($result['expirydate']) && $result['expirydate'] != '1970-01-01' ? date('d-m-Y', strtotime("-1 year", strtotime($result['expirydate']))) : '';

			$expirydateend 			= isset($result['expirydate']) && $result['expirydate'] != '1970-01-01' ? date('d-m-Y', strtotime($result['expirydate'])) : '';

			$card 					= $this->plumbercard($userid);



			$specialisations		= [];

			foreach ($specialisationsid as $specialisationsdata) {

				if (isset($this->config->item('specialisations')[$specialisationsdata])) {

					$specialisations[] = $this->config->item('specialisations')[$specialisationsdata];
				}
			}

			$designation 			= (isset($this->config->item('designation2')[$designationid]) ? $this->config->item('designation2')[$designationid] : '');

			$specialisations 		= ((count($specialisations) > 0) ? implode(',', $specialisations) : 'None');



			$cardurl 	= base_url() . 'common/import/plumbercarddesign/' . $userid;

			$imageurl 	= $_SERVER['DOCUMENT_ROOT'] . '/assets/uploads/temp/card' . $userid . '.png';

			$output 	= shell_exec('wkhtmltoimage --width 1100 --height 650 ' . $cardurl . ' ' . $imageurl);

			//$output 	= shell_exec('command -v wkhtmltoimage');

			//echo '<pre>';print_r($result);

			/*$img_path = $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/temp/card'.$userid.'.png';

		$front = base_url().'/assets/uploads/plumber/'.$userid.'/'.$result['card_front'];
		$back = base_url().'/assets/uploads/plumber/'.$userid.'/'.$result['card_back'];

		 list($width_x, $height_x) = getimagesize($front);
		 list($width_y, $height_y) = getimagesize($back);

		 echo $width_x.'-X-'.$height_x.'==='.$width_y.'-X-'.$height_y;

		 $image = imagecreatetruecolor($width_x + $width_y, $height_x);

		 $image_x = imagecreatefrompng($front);
		 $image_y = imagecreatefrompng($back);

		 imagecopy($image, $image_x, 0, 0, 0, 0, $width_x, $height_x);
		 imagecopy($image, $image_y, $width_x, 0, 0, 0, $width_y, $height_y);

		 imagepng($image, $img_path);*/



			/*$dest = imagecreatefrompng($result['card_front']);
		$src = imagecreatefromjpeg($result['card_back']);

		imagealphablending($dest, false);
		imagesavealpha($dest, true);

		imagecopymerge($dest, $src, 10, 9, 0, 0, 200, 200, 100); //have to play with these numbers for it to work for you, etc.

		header('Content-Type: image/png');
		imagepng($img_path);*/

			//imagedestroy($dest);
			//imagedestroy($src);


			//echo $cardurl.'<br>'.$imageurl;

			//echo $output; exit;


			//exit; 



			$templateDocx = new \PhpOffice\PhpWord\TemplateProcessor('./assets/docx/registrationletter.docx');

			$templateDocx->setValue(

				[

					'Current date and time',

					'Plumber name',

					'Plumber surname',

					'RegNo',

					'Delivery address street',

					'Delivery address suburb',

					'Delivery address city',

					'Delivery address province',

					'Delivery address area code',

					'Designation',

					'Specialization',

					'Expiration date start',

					'Expiration date end'

				],

				[

					date("d-m-Y H:i:s"),

					$result['name'],

					$result['surname'],

					$result['registration_no'],

					$address,

					$suburb['name'],

					$city['name'],

					$province['name'],

					$postalcode,

					$designation,

					$specialisations,

					$expirydatestart,

					$expirydateend

				]

			);

			$templateDocx->setImageValue('Card', array('path' => './assets/uploads/temp/card' . $userid . '.png', 'width' => 500, 'height' => 250, 'ratio' => false));
			//$templateDocx->setImageValue('Card front', array('path' => './assets/uploads/plumber/'.$result['card_front'], 'width' => 500, 'height' => 125, 'ratio' => false));
			//$templateDocx->setImageValue('Card', array('path' => './assets/uploads/temp/'.$result['card_back'], 'width' => 500, 'height' => 125, 'ratio' => false));

			/*

		$templateDocx->saveAs('./assets/test.docx');

		*/

			$templateDocx->saveAs('./assets/uploads/plumber/' . $userid . '/' . $filename);



			$data = [

				'description' 	=> 'Registration Confirmation Letter',

				'file1'			=> $filename,

				'plumberid'		=> $userid,

				'documentsid'	=> ''

			];



			$this->Documentsletters_Model->action($data);
		}



		public function curlfindarRequest($url, $method, $param = [])

		{

			$curl = curl_init();



			if (!$curl) {

				die("Couldn't initialize a cURL handle");
			}



			curl_setopt($curl, CURLOPT_URL, $url);

			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);

			curl_setopt($curl, CURLOPT_POSTFIELDS, $param);



			$result = curl_exec($curl);



			curl_close($curl);

			return $result;
		}


		/*** Start - 14/09/2022 ***/
		public function getauditreport($id, $pagedata = [], $extras = [])
		{

			$result	= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2']], ['coclog', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);
			if (!$result) {
				set_flash_message('error', 'No Record Found.');
				redirect($extras['redirect']);
			}

			if (($result['audit_status'] != '2') && ($result['audit_status'] != '3'))
				redirect($extras['redirect']);

			$pagedata['settings'] 		= $this->Systemsettings_Model->getList('row');
			$pagedata['result']			= $result;

			$pagedata['reports']		= $this->Auditor_Model->getReportList(['coc_id' => $id]);

			if ($this->input->post()) {
				$requestData 	=  $this->input->post();

				$coc_id 	= $requestData['id'];
				$plumber_id = $requestData['plumber_id'];
				$auditor_id = $requestData['auditor_id'];
				$review_ids = implode(',', $requestData['review']);
				$comments = $requestData['reviewreason'];
				$file = $requestData['image'];

				$this->db->insert('auditor_unusual_report', ['coc_id' => $coc_id, 'plumber_id' => $plumber_id, 'auditor_id' => $auditor_id, 'review_id' => $review_ids, 'comments' => $comments, 'file' => $file, 'created_at' => date('Y-m-d H:i:s')]);
				$insert_id = $this->db->insert_id();

				$this->CC_Model->diaryactivity(['plumberid' => $plumber_id, 'auditorid' => $auditor_id, 'cocid' => $coc_id, 'action' => '20', 'type' => '4', 'message' => 'Unusual dangerous situation reported to PIRB']);

				$filepath1 = base_url() . 'assets/uploads/auditor/statement/';
				$imageHtml = '';
				if ($file != '') {
					$imageHtml = '<p class="MsoNormal" style="text-align: justify;"><img src="' . $filepath1 . $file . '" width="50px" height="50px"></p>';
				}
				$body 		= '<p class="MsoNormal" style="text-align: justify;">' . $comments . '</p>' . $imageHtml;
				$subject 	= 'DANGER NOTICE - ' . $coc_id;/* 22/08/2023 */
				$this->CC_Model->sentMail($pagedata['settings']['audit_email'], $subject, $body, '', $pagedata['result']['u_email']);

				if (!empty($insert_id))
					set_flash_message('success', 'Successfully email sent to admin.');
				else
					set_flash_message('error', 'Try Later.');

				$redirect = $extras['redirect'] . 'report/' . $coc_id;

				redirect($redirect);
			}

			$pagedata['userid'] 					= (isset($extras['auditorid'])) ? $extras['auditorid'] : $result['auditorid'];
			$pagedata['notification'] 				= $this->getNotification();
			if ($pagedata['roletype'] == '1') $pagedata['adminid'] 					= $this->getUserID();

			$pagedata['notification'] 				= $this->getNotification();
			$pagedata['reviewlist']					= $this->Auditor_Model->getReviewList('all', ['coc_id' => $id, 'reviewtype' => '1']);
			$pagedata['menu']						= $this->load->view('common/auditstatement/menu', (isset($pagedata) ? $pagedata : ''), true);

			$data['plugins']						= ['datatables', 'datatablesresponsive', 'datepicker', 'sweetalert', 'validation', 'select2'];

			$pagedata['checkuserpermission']		= $this->checkUserPermission('28', '2');
			$pagedata['userdetails']                = $this->getUserDetails();
			$data['content'] 						= $this->load->view('common/auditstatement/report', (isset($pagedata) ? $pagedata : ''), true);
			$this->layout2($data);
		}
		/*** End ***/

		/* Redesign Code Starts - 28/09/2023 */

		public function layout($data = [])
		{
			if (!isset($data['exception'])) $this->middleware();


			if (!isset($data['page']) || ($data['page'] != 'login' && $data['page'] != 'register')) {
				$data['userdata'] 					= $this->getUserDetails();
				$data['permission'] 				= ($data['userdata']['type'] == '2') ? $this->getUserPermission() : [];
				$data['performancestatus'] 			= ($data['userdata']['type'] == '3') ? $this->userperformancestatus() : '';
				$data['overallperformancestatus'] 	= ($data['userdata']['type'] == '3') ? $this->userperformancestatus(['overall' => '1']) : '';
				$data['provinceperformancestatus'] 	= ($data['userdata']['type'] == '3') ? $this->userperformancestatus(['province' => $data['userdata']['province']]) : '';

				$data['openaudits'] = $data['auditorstatus'] = $data['cocstock'] = '';
				if ($data['userdata']['type'] == '5') {
					$history = $this->Auditor_Model->getReviewHistoryCount(['auditorid' => $data['userdata']['id']]);
					$data['openaudits'] 	= $history['openaudits'];
					$data['auditorstatus'] 	= $data['userdata']['status'];
				}

				if ($data['userdata']['type'] == '6')
					$data['cocstock'] = $this->Coc_Model->getCOCList('count',  ['allocated_id' => $data['userdata']['id']]);

				$data['sidebar']	= $this->load->view('plumbers/template/sidebar', $data, true);
			}
			$this->load->view('plumbers/template/layout', $data);
			//$this->load->view('template/layout5', $data);
		}

		public function commonviewpdf($id, $pagedata = [])
		{
			if (!empty($pagedata['pdfPath'])) {
				if (file_exists($pagedata['corePath'])) {
					header('Content-type: application/pdf');
					readfile($pagedata['pdfPath']);
				} else
					redirect($pagedata['redirect']);
			} else
				redirect($pagedata['redirect']);
		}

		public function mycpdindex($pagestatus = '', $id = '', $userid = '')
		{
			$userdetails 	= $this->getUserDetails();
			$settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();
			$designationDB 	= $this->config->item('designation2')[$userdetails['designation']];

			if ($designationDB == 'Learner Plumber') {
				$designation = 'learner';
			} elseif ($designationDB == 'Technical Assistant Practitioner') {
				$designation = 'assistant';
			} elseif ($designationDB == 'Technical Operator Practitioner') {
				$designation = 'operating';
			} elseif ($designationDB == 'Licensed Plumber') {
				$designation = 'licensed';
			} elseif ($designationDB == 'Registered Plumber') { //Qualified Plumber
				$designation = 'qualified';
			} elseif ($designationDB == 'Master Plumber') {
				$designation = 'master';
			}

			$totalcpdDB = array_sum(array_column($settingsCPD, $designation));

			if ($id != '') {
				$dbexpirydate = $userdetails['expirydate'];
				$result = $this->Mycpd_Model->getQueueList('row', ['id' => $id, 'pagestatus' => $pagestatus]);
				if ($result) {
					$pagedata['result'] = $result;
				} else {
					set_flash_message('error', 'No Record Found.');
					redirect('plumber/mycpd/index');
				}
			}

			if ($this->input->post()) {
				$requestData 	= 	$this->input->post();
				$requestData['origin'] = 3;
				$requestData['submitted_by'] = $this->getUserID();

				if ($this->settings['cpd_mode'] == '1') {
					$requestData['image1'] = $requestData['image'];
					$requestData['image'] = explode(',', $requestData['image']);
					$requestData['submit'] = $requestData['submit_type'];
				}

				if ($requestData['submit'] == 'submit') {
					$requestData['performance_status'] = 'performance_status';
					$data 	=  $this->Mycpd_Model->actionInsert($requestData);
					if ($data) $message = 'CPD activity ' . (($id == '') ? 'submitted.' : 'updated.');
				} elseif ($requestData['submit'] == 'save') {
					$data 	=  $this->Mycpd_Model->actionSave($requestData);
					if ($data) $message = 'CPD activity ' . (($id == '') ? 'saved' : 'updated') . ' successfully.';
				} else {
					$data 			= 	$this->Mycpd_Model->changestatus($requestData);
					$message		= 	'CPD activity deleted successfully.';
				}

				if (isset($data)) set_flash_message('success', $message);
				else set_flash_message('error', 'Try Later.');

				redirect('plumber/mycpd/index');
			}

			if ($pagestatus == '' || $pagestatus == '1') $pagestatuz = '1';
			else $pagestatuz = '0';

			$developmental 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'developmental']);

			$individual 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'individual']);

			$workbased 					= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'workbased']);

			$pending_points 			= $this->Mycpd_Model->pendingPoints('all', ['user_id' => $userid]);

			$totalPoints = 0;
			foreach ($pending_points as $row) {
				$totalPoints += $row['points'];
			}

			if (count($developmental) > 0) $developmental 	= array_sum(array_column($developmental, 'points'));
			else $developmental = 0;
			if (count($individual) > 0) $individual 		= array_sum(array_column($individual, 'points'));
			else $individual = 0;
			if (count($workbased) > 0) $workbased 			= array_sum(array_column($workbased, 'points'));
			else $workbased = 0;

			$totalcpd = $developmental + $individual + $workbased;

			$developmental1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'developmental']);
			$individual1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'individual']);
			$workbased1 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userid, 'status' => ['1'], 'cpd_stream' => 'workbased']);


			if (count($developmental1) > 0) $developmental1 = array_sum(array_column($developmental1, 'points'));
			else $developmental1 = 0;
			if (count($individual1) > 0) $individual1 = array_sum(array_column($individual1, 'points'));
			else $individual1 = 0;
			if (count($workbased1) > 0) $workbased1 = array_sum(array_column($workbased1, 'points'));
			else $workbased1 = 0;

			$totalcpd1 = $developmental1 + $individual1 + $workbased1;

			$pagedata['pending_points'] = $totalPoints;
			$pagedata['totalcpdDB'] 	= $totalcpdDB;
			$pagedata['mycpd'] 			= $totalcpd;
			$pagedata['mycpd_previous']	= $totalcpd1;
			$userdata1					= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
			$pagedata['notification'] 	= $this->getNotification();
			$pagedata['cpdstreamID'] 	= $this->config->item('cpdstream');

			$pagedata['pagestatus'] 	= ($pagestatus == '') ? '1' : $pagestatus;
			$pagedata['id'] 			= $userid;
			$pagedata['user_details'] 	= $userdata1;
			//$cpdScore					= $userdata1['cpd_score']; // new cpd score 11-12-2025
			$pagedata['cpd_mode'] 	= $this->settings['cpd_mode'];
			$rollingavg 	        = $this->getRollingAverage();
			$pagedata['rollingavg'] = $rollingavg;

			/** new dahboard design 2026 */
			$pagedata['headertitle'] 			= 'Continuous Professional Development Page';
			$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

			if ($this->settings['cpd_mode'] == '1') {
				$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
			}

			$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker', 'knob', 'cpd', 'lightbox'];

			$overall = $this->userperformancescore();
			// print_r($overall); die;
			/** created for new cpd graph 11-12-2025 */
			$pagedata['cpd_graph'] = $this->getcpdgraph(['cpd_score' => $overall['cpd_point_score'], 'rewards' => $pagedata['rewards'], 'cpd_level' => $overall['cpd_level']]);

			//$cpdviewFile = (($id!='') ? 'plumber/mycpd/modify_cpd':'plumber/mycpd/index_new');			
			$cpdviewFile = 'plumbers/plumber/mycpd/index';
			// if($this->settings['cpd_mode'] =='1')		
			// 	$cpdviewFile	= (($id!='') ? 'plumber/mycpd/modify_cpd':'plumber/mycpd/index_new');	

			$data['content'] 			= $this->load->view($cpdviewFile, (isset($pagedata) ? $pagedata : ''), true);

			$this->layout($data);
		}
		/* End */

		public function auditorcard($userid)
		{
			$data['user_id'] 			= $userid;
			$data['result'] 			= $this->Auditor_Model->getList('row', ['id' => $userid, 'status' => ['0', '1']]);
			$data['settings'] 			= $this->Systemsettings_Model->getList('row');

			return $this->load->view('common/auditor/card', $data, true);

			//return $this->load->view('common/card', $data, true) ;
			//return $this->load->view('common/plumber/card', $data, true) ;

		}

		public function generate_OTAK($userid = '', $email = '')
		{
			$bytes = random_bytes(32);
			$token = bin2hex($bytes) . strtotime("now") . (($email != '') ? base64_encode($email) : '');

			$hashed_token = hash('sha256', $token);

			return $hashed_token;
		}

		public function generatePassword($length = 8)
		{
			$characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
			$password = '';
			$max = strlen($characters) - 1;

			for ($i = 0; $i < $length; $i++) {
				$password .= $characters[random_int(0, $max)];
			}

			return $password;
		}

		/** new  audit performance score - Ramesh kumar R 03-12-2025 */

		public function updatePerformance($data)
		{


			$reviewdata 	= $this->Auditor_Model->getReviewList('all', ['coc_id' => $data['cocid']]);


			$reviewpoints 	= array_sum(array_column($reviewdata, 'reportlisting_point'));



			$workmanship 		= $this->overallpts($data['overallwrk'], '2');

			$plumberpresent 	= $this->overallpts($data['plumberprst'], '4');

			$cocverification 	= $this->overallpts($data['cocverification'], '6');

			$refusepoint 		= isset($data['refusepts']) ? $data['refusepts'] : '0';

			$refixpoint 		= isset($data['refixpoint']) ? $data['refixpoint'] : '0';



			$summation 			= $refusepoint + ($refixpoint);



			$total = (($summation * $reviewpoints) + $workmanship['point'] + $plumberpresent['point'] + $cocverification['point']);

			$normalizedscore = $this->auditScoreNormalize($total);


			$updatedata = [

				'point' => $total,
				'score' => $normalizedscore,
			];

			$this->db->update('auditor_statement', $updatedata, ['coc_id' => $data['cocid']]);

			return $normalizedscore;
		}

		/** new  performance score - Ramesh kumar R 03-12-2025 */

		public function auditScoreNormalize($total)
		{

			$total = floatval($total);
			$maxPossibleScore = floatval($this->settings['max_possible_score'] ?? 0);

			if ($maxPossibleScore <= 0) {
				$normalizedScore = 0;
			} else {
				$normalizedScore = ($total / $maxPossibleScore) * 100;
				// $normalizedScore = min(100, max(0, $normalizedScore));
				$normalizedScore = min(100, $normalizedScore);
			}

			return $normalizedScore;
		}

		/** New CPD Score calculation Ramesh kumar R 05-12-2025 */
		public function calculateNewCPDScore($plumberId)
		{
			$plumberId = (int)$plumberId;

			if (empty($plumberId) && $plumberId <= 0) {
				return;
			}

			$rewards = $this->Cpdtypesetup_Model->getRewardList('row', ['reward_id' => 5]);

			// Find diamond level points
			$diamondPoints = 0;

			if (isset($rewards) && !empty($rewards)) {
				$diamondPoints = $rewards['points'];
			}

			if ($diamondPoints <= 0) {
				return;
			}

			//sum of depreciated values(weighting)
			$this->db->select('SUM(depreciated_value) AS total_weight')
				->from('cpd_activity_form')
				->where('user_id', $plumberId)
				->where('depreciated_value >', '0');

			$totalRow     = $this->db->get()->row_array();
			$totalWeight  = floatval($totalRow['total_weight']);

			//percentage calculation
			$cpdPercentage = ($diamondPoints > 0)
				? ($totalWeight / $diamondPoints) * 100
				: 0;

			//Normalize 0–100
			$normalizedScore = min(100, max(0, $cpdPercentage));
			$normalizedScore = number_format($normalizedScore, 2, '.', '');

			//insert/update cpd_score table
			$this->db->select('id')->from('plumber_cpd_score')->where('plumber_id', $plumberId);
			$exists = $this->db->get()->row_array();

			if (!empty($exists)) {
				$this->db->where('plumber_id', $plumberId);
				$this->db->update('plumber_cpd_score', [
					'cpd_score' => $normalizedScore
				]);
			} else {
				$this->db->insert('plumber_cpd_score', [
					'plumber_id' => $plumberId,
					'cpd_score'  => $normalizedScore
				]);
			}
		}

		/** get overall performance score 08-12-2025*/
		public function userperformancescore($data = [])
		{

			$rollingMonths = $this->getRollingAverage();
			$userId        = isset($data['user_id']) ? $data['user_id'] : $this->getUserID();

			$startDate = date('Y-m-d', strtotime("-{$rollingMonths} months"));
			$endDate   = date('Y-m-d');

			$plumberId = $userId;

			$num_month_aps = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('num_month_aps')]);
			$num_month_aps = isset($num_month_aps['point']) ? (int)$num_month_aps['point'] : 1;

			$num_month_cls = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('num_month_cls')]);
			$num_month_cls = isset($num_month_cls['point']) ? (int)$num_month_cls['point'] : 1;

			$num_month_cpd = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('num_month_cpd')]);
			$num_month_cpd = isset($num_month_cpd['point']) ? (int)$num_month_cpd['point'] : 1;


			$request = [
				'num_month_aps'	=>  $num_month_aps,
				'num_month_cls'	=>  $num_month_cls,
				'num_month_cpd'	=> $num_month_cpd
			];


			$result = $this->Plumber_Model->getperformanceScore($plumberId, $startDate, $endDate, $request);


			$auditScores  		= $result['audit_score'] ?? [];
			$cpdScore     		= $result['cpd_score'];
			$cpdWightningScore 	= $result['cpd_weight_score'] ?? 0;
			$cpdPointScore 		= $result['cpd_points_score'] ?? 0;
			$bonusTotal   		= $result['bonus_total'];

			/**cpd factor */
			$cpdfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('cpdpt')]);
			$cpdfactor = isset($cpdfactor['point']) ? (float)$cpdfactor['point'] : 0;

			/** BS factor */
			$bsfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('bonuspt')]);
			$bsfactor = isset($bsfactor['point']) ? (float)$bsfactor['point'] : 0;

			/** FPS factor */
			$fpsfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('fpspt')]);
			$fpsfactor = isset($fpsfactor['point']) ? (float)$fpsfactor['point'] : 0;

			/** CS factor */
			$csfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('cspt')]);
			$csfactor = isset($csfactor['point']) ? (float)$csfactor['point'] : 0;

			/* DAS factor */
			$dasfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('daspt')]);
			$dasfactor = isset($dasfactor['point']) ? (float)$dasfactor['point'] : 0;

			/** CLS factor */
			$clsfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('clspt')]);
			$clsfactor = isset($clsfactor['point']) ? (float)$clsfactor['point'] : 0;

			/** APS factor */
			$apsfactor = $this->Global_performance_Model->getPointList('row', ['id' => $this->config->item('apspt')]);
			$apsfactor = isset($apsfactor['point']) ? (float)$apsfactor['point'] : 0;

			/**1. Audit Performance Score (APS)*/
			if (!empty($auditScores)) {
				$avgAudit = array_sum($auditScores) / count($auditScores);
			} else {
				$avgAudit = 0;
			}

			$confidenceModifier = $this->getConfidenceModifier(count($auditScores));

			$apsScore = $avgAudit * $confidenceModifier;
			// $apsScore = $sumAudit * $confidenceModifier;
			$apsScore = round(min(100, max(0, $apsScore)));

			/**2. Bonus Score (Sum of achievements) */
			$bonusScore = (float)$bonusTotal;

			/**3. CPD Score*/
			$cpdScore = (float)$cpdScore;
			$cpdScore = round(min(100, max(0, $cpdScore)));
			$cpdLevel = $this->getcpdLevel($cpdScore);

			/**4.COC Logging on 19-03-2026*/
			$totalCOC = $result['totalCOC'] ?? 0;
			$activeMonths = $result['activeMonths'] ?? 0;

			$activeMonthPercent = ($num_month_cls > 0) ? round(($activeMonths / $num_month_cls) * 100, 2) : 0;
			$activeMonthPercent = min(100, max(0, $activeMonthPercent));

			$avgLogged = ($num_month_cls > 0) ? round($totalCOC / $num_month_cls, 2) : 0;

			$activityPercent = $this->getActivityPercent($avgLogged);

			if ($totalCOC == 0) {
				$activityPercent = 0;
				$activeMonthPercent = 0;
			}

			$clsScore = ($activeMonthPercent * $csfactor) + ($activityPercent * $dasfactor);
			$clsScore = round(min(100, max(0, $clsScore)));

			/** Fps score */
			$fpsScore = ($clsScore * $clsfactor) + ($apsScore * $apsfactor);
			$fpsScore = round(min(100, max(0, $fpsScore)));
			$fpsLevel  = $this->getfpslevel($fpsScore);


			$overallScore = ($fpsScore * $fpsfactor) + ($bonusScore * $bsfactor) + ($cpdScore * $cpdfactor);

			$pss = min(100, max(0, $overallScore));

			$pssLevel 	= $this->getprofRewardLevel($overallScore);


			/** Overall Performance Score Summary */
			$overall = [
				'confidence_modifier'    	=> $confidenceModifier,
				'avg_audit'              	=> $avgAudit,
				'audit_scores'            	=> round($apsScore),
				'aps_factor'				=> $apsfactor,
				'cls_score' 				=> round($clsScore),
				'cls_factor'				=> $clsfactor,
				'active_month_percent' 		=> $activeMonthPercent,
				'activity_percent' 			=> $activityPercent,
				'avg_logged' 				=> $avgLogged,
				'field_performance_score' 	=> round($fpsScore),
				'fps_factor'             	=> $fpsfactor,
				'fps_level'					=> $fpsLevel,
				'bonus_score'            	=> round($bonusScore),
				'bonus_factor'           	=> $bsfactor,
				'cpd_weight_score' 			=> round((float)$cpdWightningScore),
				'cpd_point_score' 			=> round((float)$cpdPointScore),
				'cpd_score'              	=> round($cpdScore),
				'cpd_level'					=> $cpdLevel,
				'cpd_factor'             	=> $cpdfactor,
				'overallScore'		     	=> round($pss),
				'psslevel'				 	=> $pssLevel,
			];

			return $overall;

			//print_r($overall);
			//die;
		}

		public function getConfidenceModifier($auditCount)
		{
			$result = $this->Global_performance_Model->getfpsmodifierList('all', ['order_by' => 'audits_count ASC']);

			$modifier = 1.0;
			foreach ($result as $row) {
				if ($auditCount >= $row['audits_count']) {
					$modifier = (float)$row['factor'];
				}
			}
			return $modifier;
		}

		/** get overall performance score 08-12-2025 end*/

		/** new cpd graph integration 11-12-2025 */
		public function getcpdgraph($data = [])
		{
			return $this->load->view('common/plumber/cpd_graph', $data, true);
		}


		/** pdf performance report 22-12-2025 */
		public function pdfperformancereport($userid)
		{
			if (empty($userid)) {
				return false;
			}

			$userdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
			$userdata1 = $this->getUserDetails($userid);

			if (empty($userdata)) {
				return false;
			}

			$overall = $this->userperformancescore(['user_id' => $userid]);
			if (empty($overall)) {
				return false;
			}

			$exists = $this->db->select('id')->from('professional_status')
				->where('plumber_id', $userid)
				->get()
				->row_array();

			if (!empty($exists)) {

				$this->db->where('plumber_id', $userid);
				$this->db->update('professional_status', [
					'aps_score' => $overall['audit_scores'],
					'bonus_score' => $overall['bonus_score'],
					'cpd_score' => $overall['cpd_score'],
					'cls_score' => $overall['cls_score'],
					'fps_score' => $overall['field_performance_score'],
					'pss_score' => $overall['overallScore'],
					'pss_level' => $overall['psslevel']
				]);
			} else {
				$this->db->insert('professional_status', [
					'plumber_id' => $userid,
					'aps_score' => $overall['audit_scores'],
					'bonus_score' => $overall['bonus_score'],
					'cpd_score' => $overall['cpd_score'],
					'cls_score' => $overall['cls_score'],
					'fps_score' => $overall['field_performance_score'],
					'pss_score' => $overall['overallScore'],
					'pss_level' => $overall['psslevel']
				]);
			}

			$menationalperformancestatus = $this->Plumber_Model->professionalstatus('all', ['overall' => 'overall', 'plumber_id' => $userid]);
			$meprovinceperformancestatus = $this->Plumber_Model->professionalstatus('all', ['province' => $userdata1['province'], 'plumber_id' => $userid]);


			$rollingMonth = $this->getRollingAverage();
			$startdate    = date('Y-m-d', strtotime("-{$rollingMonth} months"));
			$enddate      = date('Y-m-d');

			/** qr for badge 27-03-2026*/

			$dataToEncode = [
				'id' => $userid,
				'from' => 'stage',
			];

			$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');

			$verifybadgeUrl = "https://pirb.co.za/verifybadge?data=" . urlencode($encoded);

			$badgeqrDir = FCPATH . 'assets/performance_reports/qr/badge_qr/';

			if (!is_dir($badgeqrDir)) {
				mkdir($badgeqrDir, 0775, true);
			}

			$badgeqrpath = 'assets/performance_reports/qr/badge_qr/' . $userid . '.png';

			$badgeqrfullpath = $badgeqrDir . $userid . '.png';

			QRcode::png($verifybadgeUrl, $badgeqrfullpath, QR_ECLEVEL_H, 6);

			/** qr for badge 27-03-2026*/


			/** 16-02-2026 generate unique id for QR Code */

			$reportId = bin2hex(random_bytes(16)); // 32-char secure token

			$reportdataToEncode = [
				'id' => $reportId,
				'from' => 'stage',
			];

			$reportencoded = rtrim(strtr(base64_encode(json_encode($reportdataToEncode)), '+/', '-_'), '=');

			$verifyUrl = "https://pirb.co.za/verifyreport?data=" . urlencode($reportencoded);


			$qrDir = FCPATH . 'assets/performance_reports/qr/';
			if (!file_exists($qrDir)) {
				mkdir($qrDir, 0775, true);
			}

			$qrpath = 'assets/performance_reports/qr/qr_' . $reportId . '.png';
			$qrFullPath = FCPATH . $qrpath;


			QRcode::png($verifyUrl, $qrFullPath, QR_ECLEVEL_H, 6);

			/** QR end */



			$pagedata = [
				'fps_levels'        => $this->FieldPerformanceLevels_model->getLevels(),
				'cpd_rewards'       => $this->Cpdtypesetup_Model->getRewardList('all'),
				'pss_levels'        => $this->Global_performance_Model->getProfessionalStandings('all'),
				'rollingavg'        => $rollingMonth,
				'audits'            => $this->Auditor_Model->getAuditStatementReport(['plumberid' => $userid, 'startdate' => $startdate, 'enddate' => $enddate]),
				'history'           => $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $userid, 'startdate' => $startdate, 'enddate' => $enddate]),
				'pss_achivements'   => $this->achievements_model->getData('all', [], 'asc'),
				'unlocked'          => $this->Professionalbonus_Model->getUserUnlockedAchievements($userid),
				'cpd_results'       => $this->Mycpd_Model->getQueueList('all', ['user_id' => [$userid], 'rollavg_month' => $rollingMonth, 'pagestatus' => '1', 'order' => [['column' => '3', 'dir' => 'desc']]]),
				'fps_statements'    => $this->Auditor_Model->get_statements_by_plumber($userid, $rollingMonth),
				'nonlogcoc'         => $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['5'], 'ratioc_date' => $startdate], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany',]),
				'logcoc'            => $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['2'], 'ratioc_date' => $startdate], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany',]),
				//'coc_status' => ['2','4','5','7']
				'coc_statements'	=> $this->Coc_Model->getCOCList('all', ['user_id' => $userid, 'coc_status' => ['2', '5'], 'startdate' => $startdate, 'enddate' => $enddate, 'page' => 'plumberscocstatement', 'order' => [['column' => '0', 'dir' => 'desc']]], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']),
				'settings'          => $this->Systemsettings_Model->getList('row'),
				'userdata'          => $userdata,
				'overall'           => $overall,
				'region_performance' => $meprovinceperformancestatus['rank']['regional'],
				'national_performance' => $menationalperformancestatus['rank']['national'],
				'issued_date'       => date('F Y'),
				'reissued_date'     => date('F Y', strtotime('+1 month')),
				'overview_template' => $this->generalOverviewtemplate($userid),
				'qr_image'  		=> $qrpath,
				'report_id' 		=> $reportId,
				'badge_qr'			=> $badgeqrpath
			];


			$html = $this->load->view('pdf/performancereport', $pagedata, true);

			if (ob_get_level() > 0) {
				ob_end_clean();
			}

			$options = new \Dompdf\Options();
			$options->set('isHtml5ParserEnabled', true);
			$options->set('isRemoteEnabled', false);
			$options->set('isPhpEnabled', false);

			$dompdf = new \Dompdf\Dompdf($options);
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'portrait');
			$dompdf->render();

			$basePath = FCPATH . 'assets/performance_reports/plumbers/' . $userid . '/';

			if (!is_dir($basePath) && !mkdir($basePath, 0775, true)) {
				return false;
			}

			$fileName = 'performance_' . date('Y_m') . '.pdf';
			$fullPath = $basePath . $fileName;

			if (file_exists($fullPath)) {
				unlink($fullPath);
			}


			$output = $dompdf->output();

			if (file_put_contents($fullPath, $output) === false) {
				return false;
			}

			return [
				'report_id'  => $reportId,
				'file_path'   => 'assets/performance_reports/plumbers/' . $userid . '/' . $fileName,
				'fps_score'   => (int)($overall['field_performance_score'] ?? 0),
				'cpd_score'   => (int)($overall['cpd_score'] ?? 0),
				'bonus_score' => (int)($overall['bonus_score'] ?? 0),
				'pss_score'   => (int)($overall['overallScore'] ?? 0),
				'issued_date' => $pagedata['issued_date']
			];
		}

		public function getprofRewardLevel($score)
		{

			$rewards = $this->Global_performance_Model->getProfessionalStandings('all');

			$currentLevel = $rewards[0]['level'];

			foreach ($rewards as $reward) {
				if ($score >= $reward['point']) {
					$currentLevel = $reward['level'];
				} else {
					break;
				}
			}

			return $currentLevel;
		}

		public function getNextProfRewardLevel($score)
		{
			$rewards = $this->Global_performance_Model->getProfessionalStandings('all');

			usort($rewards, function ($a, $b) {
				return $a['point'] - $b['point'];
			});

			$nextLevel = '';

			foreach ($rewards as $index => $reward) {

				if ($score >= $reward['point']) {

					if (isset($rewards[$index + 1])) {
						$nextLevel = $rewards[$index + 1]['level'];
					} else {
						$nextLevel = '';
					}
				}
			}

			return $nextLevel;
		}

		public function getNextcpdLevel($score)
		{

			$levels =  $this->Cpdtypesetup_Model->getRewardList('all');

			$nextLevel = '';

			foreach ($levels as $index => $level) {

				if ($score >= $level['points']) {

					if (isset($levels[$index + 1])) {
						$nextLevel = $levels[$index + 1]['reward_level'];
					} else {
						$nextLevel = '';
					}
				}
			}

			return $nextLevel;
		}

		public function getfpslevel($score)
		{

			$levels = $this->FieldPerformanceLevels_model->getLevels();

			$currentLevel = $levels[0]['level_name'];

			foreach ($levels as $level) {
				if ($score >= $level['level_value']) {
					$currentLevel = $level['level_name'];
				} else {
					break;
				}
			}

			return $currentLevel;
		}

		public function getcpdLevel($score)
		{

			$levels =  $this->Cpdtypesetup_Model->getRewardList('all');

			$currentLevel = $levels[0]['reward_level'];

			foreach ($levels as $level) {
				if ($score >= $level['points']) {
					$currentLevel = $level['reward_level'];
				} else {
					break;
				}
			}

			return $currentLevel;
		}

		/** pdf performance report 22-12-2025 */

		/** Professional bonus for plumber on 07-02-2025*/
		public function userbonusachivements($data = [])
		{
			$rollingMonths = $this->getRollingAverage();
			$userId        = !empty($data['user_id']) ? $data['user_id'] : $this->getUserID();

			$startDate = date('Y-m-d', strtotime("-{$rollingMonths} months"));
			$endDate   = date('Y-m-d');

			$achievements = $this->Professionalbonus_Model->getData('all');

			$response = [];

			foreach ($achievements as $achievement) {
				$isAwarded     = 0;
				$currentValue  = 0;
				$requiredValue = $achievement['count'];

				/** 1. ZERO-DEFECT – last X audits with zero caution/failure*/

				if ($achievement['category_id'] == 1) {
					$limit = $requiredValue;

					$recentAudits = $this->db
						->select("as.coc_id")
						->from("auditor_statement as as")
						->where("as.plumber_id", $userId)
						->where("as.auditcomplete", 1)
						->where("as.status", 1)
						->order_by("as.created_at", "DESC")
						->limit($limit)
						->get()
						->result_array();

					$cocIds = array_column($recentAudits, 'coc_id');

					$totalFindings = $this->db
						->select("COUNT(id) AS total_findings")
						->from("auditor_review")
						->where_in("coc_id", $cocIds)
						->where_in("reviewtype", ['1', '2'])
						->where("status", 1)
						->get()
						->row();


					$currentValue = (int)($totalFindings->total_findings ?? 0);

					$isAwarded = ($currentValue == 0) ? 1 : 0;
				}


				/*  2. FPS (Sustained Performance) */
				if ($achievement['category_id'] == 2) {
					$overallData = $this->userperformancescore(['user_id' => $userId]) ?? [];
					$fpsValue = !empty($overallData) ? (float)$overallData['field_performance_score'] : 0;


					$currentValue = $fpsValue;
					$isAwarded    = ($fpsValue >= $requiredValue) ? 1 : 0;
				}


				/* 3. CPD Activity (Rolling Months)*/
				if ($achievement['category_id'] == 3) {

					$cpdRows = $this->db->select("SUM(points) AS total")
						->from("cpd_activity_form")
						->where("user_id", $userId)
						->where("points >", "0")
						->where("created_at BETWEEN '{$startDate}' AND '{$endDate}'")
						->group_by("MONTH(approved_date)")
						->get()
						->result();

					$cpdSum = 0;
					foreach ($cpdRows as $r) {
						$cpdSum += $r->total;
					}

					$currentValue = $cpdSum / $rollingMonths;
					$isAwarded    = ($currentValue >= $requiredValue) ? 1 : 0;
				}


				/*  4. COC Activity (Rolling Months)*/
				if ($achievement['category_id'] == 4) {
					$cocRows = $this->db
						->select("COUNT(sm.id) AS total")
						->from("stock_management sm")
						->join("coc_log cl", "cl.coc_id = sm.id")
						->where("sm.user_id", $userId)
						->where("sm.coc_status", 2)
						->where("cl.log_date BETWEEN '{$startDate}' AND '{$endDate}'")
						->group_by("MONTH(cl.log_date)")
						->get()
						->result();

					$totalCoc = 0;
					foreach ($cocRows as $row) {
						$totalCoc += $row->total;
					}

					$currentValue = $totalCoc / $rollingMonths;
					$isAwarded    = ($currentValue >= $requiredValue) ? 1 : 0;
				}


				$exists = $this->Professionalbonus_Model->isBonusExists($userId, $achievement['id']);

				if ($isAwarded == 1 && $exists == 0) {
					$this->Professionalbonus_Model->insertBonus($userId, $achievement['id']);
				}

				if (
					$isAwarded == 0 && $exists == 1 &&
					method_exists($this->Professionalbonus_Model, 'revokeBonus')
				) {

					$this->Professionalbonus_Model->revokeBonus($userId, $achievement['id']);
				}


				/* -----------------------------------------------------------
			* BUILD RESPONSE
			* ----------------------------------------------------------- */
				$response[] = [
					"id"             => $achievement['id'],
					"credit_type"    => $achievement['credit_type'],
					"required_value" => $requiredValue,
					"is_awarded"     => $isAwarded,
				];
			}

			return $response;
		}

		public function generalOverviewtemplate($plumberId)
		{

			$reportMonth = date('Y-m-01');

			$previousMonth = date('Y-m-01', strtotime('-1 month', strtotime($reportMonth)));
			//rolling average months
			$rollingMonths = $this->getRollingAverage();
			$startDate = date('Y-m-d', strtotime("-{$rollingMonths} months"));
			$endDate   = date('Y-m-d');
			//overall performance score
			$overall = $this->userperformancescore(['user_id' => $plumberId]);

			/* previous month score */
			$previous = $this->db->select('pss_score,fps_score')
				->where('plumber_id', $plumberId)
				->where('report_month', $previousMonth)
				->get('plumber_performance_reports')
				->row_array();


			$lastMonthPSSScore 	= 0;
			$lastMonthFPSScore  = 0;

			if (!empty($previous)) {
				$lastMonthPSSScore = $previous['pss_score'] ?? 0;
				$lastMonthFPSScore = $previous['fps_score'] ?? 0;
			}

			//current month pss score
			$currentPSSScore = 0;
			$currentCpdScore = 0;
			$currentMonthFpsscore = 0;

			if (!empty($overall)) {
				$currentPSSScore = $overall['overallScore'] ?? 0;
				$currentCpdScore = $overall['cpd_weight_score'] ?? 0;
				$currentMonthFpsscore	= $overall['field_performance_score'] ?? 0;
			}

			/* pass rate calculation */

			$passRate = 0;

			$completed_audit = $this->db->select('COUNT(id) AS count')
				->from('auditor_statement')
				->where('plumber_id', $plumberId)
				->where('auditcomplete', 1)
				->where('auditcompletedate >=', $startDate)
				->where('auditcompletedate <=', $endDate)
				->get()
				->row_array();



			$failureCount = $this->db->select('COUNT(DISTINCT asmt.id) AS failure_count, SUM(CASE WHEN ar.reviewtype = 1 THEN 1 ELSE 0 END) AS total_failures')
				->from('auditor_statement asmt')
				->join('auditor_review ar', 'ar.coc_id = asmt.coc_id', 'left')
				->where('asmt.plumber_id', $plumberId)
				->where('asmt.auditcomplete', 1)
				->where('ar.reviewtype', '1')
				->where('asmt.auditcompletedate >=', $startDate)
				->where('asmt.auditcompletedate <=', $endDate)
				->get()
				->row_array();


			// $completed_audit = $this->db
			// 			->select("coc_id")
			// 			->from("auditor_statement")
			// 			->where("plumber_id", $plumberId)
			// 			->where("auditcomplete", 1)
			// 			->where('auditcompletedate >=', $startDate)
			// 			->where('auditcompletedate <=', $endDate)
			// 			->get()
			// 			->result_array();

			// 		$cocIds = array_column($completed_audit, 'coc_id');

			// 		$audit_completed = count($cocIds);


			// $failureAudits = $this->db
			// 		->select("COUNT(DISTINCT coc_id) AS failure_count")
			// 		->from("auditor_review")
			// 		->where_in("coc_id", $cocIds)
			// 		->where("reviewtype", '1')
			// 		->get()
			// 		->row_array();

			// 	$failureCount = $failureAudits['failure_count'] ?? 0;



			$audit_completed 	= $completed_audit['count'] ?? 0;
			$failureCount 		= $failureCount['failure_count'] ?? 0;

			$passRate = ($audit_completed > 0) ? (($audit_completed - $failureCount) / $audit_completed * 100) : 0;
			$passRate = round($passRate, 2);

			$nextPSSLevel = $this->getNextProfRewardLevel($currentPSSScore);
			// $nextcpdLevel = $this->getNextcpdLevel($currentCpdScore);

			//national ranking percentage
			$nationalperformancestatus = $this->Plumber_Model->professionalstatus('all', ['overall' => 'overall', 'plumber_id' => $plumberId]);
			$plumber_rank = $nationalperformancestatus['rank']['national'];

			$totalplumebrs   = $this->db->select('COUNT(id) AS total_plumbers')
				->from('professional_status')
				->where('pss_score >=', 1)
				->get()
				->row_array();

			$nationalRankingPercent = 0;
			if (!empty($totalplumebrs) && $totalplumebrs['total_plumbers'] > 0) {
				$nationalRankingPercent = round(($plumber_rank / $totalplumebrs['total_plumbers']) * 100, 2);
			}

			/*pending audit failures*/
			$pendingAuditFailures = $this->db->select('COUNT(DISTINCT asmt.id) AS pending_failures')
				->from('auditor_statement asmt')
				->join('auditor_review ar', 'ar.coc_id = asmt.coc_id', 'left')
				->where('asmt.plumber_id', $plumberId)
				->where('asmt.auditcomplete', 1)
				->where('ar.reviewtype', '1')
				->where('ar.status', 0)
				->where('asmt.auditcompletedate >=', date('Y-m-d', strtotime('-30 days')))
				->get()
				->row_array();
			$pendingAuditFailures = $pendingAuditFailures['pending_failures'] ?? 0;

			/*sum of cpd */
			$today = date('Y-m-d');

			$prevMonthStart = date('Y-m-d', strtotime('-60 days'));
			$prevMonthEnd   = date('Y-m-d', strtotime('-30 days'));

			$thisMonthStart = date('Y-m-d', strtotime('-30 days'));
			$thisMonthEnd   = $today;


			$sumCPDPrevMonth = $this->getCPDSum($plumberId, $prevMonthStart, $prevMonthEnd);
			$sumCPDThisMonth = $this->getCPDSum($plumberId, $thisMonthStart, $thisMonthEnd);

			$tempdata = [
				'lastMonthPSSScore' 		=> $lastMonthPSSScore,
				'currentPSSScore' 			=> $currentPSSScore,
				'sumCPDPrevMonth' 			=> $sumCPDPrevMonth,
				'sumCPDThisMonth' 			=> $sumCPDThisMonth,
				'passRate' 					=> $passRate,
				'nextPSSLevel' 				=> $nextPSSLevel,
				'pendingAuditFailures' 		=> $pendingAuditFailures,
				'nationalRankingPercent' 	=> $nationalRankingPercent,
				'lastMonthFPSScore'			=> $lastMonthFPSScore,
				'currentMonthFPSscore'		=> $currentMonthFpsscore

			];



			$template = $this->GeneralOverviewtemp($tempdata);

			return $template;
		}

		public function GeneralOverviewtemp($data = [])
		{

			$lastMonthPSSScore 		= $data['lastMonthPSSScore'];
			$currentPSSScore 		= $data['currentPSSScore'];
			$sumCPDPrevMonth 		= (int)$data['sumCPDPrevMonth'];
			$sumCPDThisMonth 		= (int)$data['sumCPDThisMonth'];
			$passRate 				= $data['passRate'];
			$nextPSSLevel 			= $data['nextPSSLevel'];
			$pendingAuditFailures 	= $data['pendingAuditFailures'];
			$nationalRankingPercent = $data['nationalRankingPercent'];
			$lastMonthFPSScore		= $data['lastMonthFPSScore'];
			$currentMonthFpsscore   = $data['currentMonthFPSscore'];

			/* kw1 */
			if ($passRate < 20) {
				$kw1 = "a Terrible";
			} elseif ($passRate < 40) {
				$kw1 = "a Poor";
			} elseif ($passRate < 60) {
				$kw1 = "an Average";
			} elseif ($passRate < 80) {
				$kw1 = "a Good";
			} else {
				$kw1 = "an Exceptional";
			}


			/* keyword #2 */
			if ($sumCPDPrevMonth > $sumCPDThisMonth) {
				$kw2 = "decreased";
			} elseif ($sumCPDPrevMonth < ($sumCPDThisMonth + 2)) {
				$kw2 = "remained consistent";
			} else {
				$kw2 = "increased";
			}



			/*  keyword #3 */
			$nextPSSLevel = trim($nextPSSLevel) ?? '';

			if ($nextPSSLevel !== "") {

				// PSS has next level
				if ($sumCPDPrevMonth >= $sumCPDThisMonth) {
					$kw3 = "closer to";
				} else {
					$kw3 = "further from";
				}
			} else {

				// Already Diamond
				if ($sumCPDPrevMonth >= $sumCPDThisMonth) {
					$kw3 = "maintaining your Diamond";
				} else {
					$kw3 = "deteriorating your Diamond";
				}
			}


			/* keyword #4 */
			if ($currentPSSScore > $lastMonthPSSScore) {
				$kw4 = "growth";
			} elseif ($currentPSSScore > ($lastMonthPSSScore - ($lastMonthPSSScore * 0.02))) {
				$kw4 = "consistency";
			} else {
				$kw4 = "reduced";
			}


			/* keyword #5*/
			if ($currentPSSScore > $lastMonthPSSScore) {
				$kw5 = "continued";
			} elseif ($currentPSSScore > ($lastMonthPSSScore - ($lastMonthPSSScore * 0.02))) {
				$kw5 = "consistent";
			} else {
				$kw5 = "waning";
			}

			/* keyword #6 */
			if ($currentMonthFpsscore > ($lastMonthFPSScore + 10)) {
				$kw6 = "significantly increased";
			} else if ($currentMonthFpsscore > ($lastMonthFPSScore + 2)) {
				$kw6 = "increased";
			} else if ($currentMonthFpsscore < ($lastMonthFPSScore - 10)) {
				$kw6 = "sharply declined";
			} else if ($currentMonthFpsscore < ($lastMonthFPSScore - 2)) {
				$kw6 = "decreased";
			} else {
				$kw6 = "remained steady";
			}


			/* template */
			$template = "
				You achieved {$kw1} audit pass rate of {$passRate}% and your field performance {$kw6}, ranking in the top {$nationalRankingPercent}% nationally. 
				Your CPD activity {$kw2} this month, moving you {$kw3} {$nextPSSLevel} status. You have {$pendingAuditFailures} outstanding Failures for this month. Overall, your 
				performance shows {$kw4} and {$kw5} professionalism.
			";


			return $template;
		}

		private function getCPDSum($plumberId, $start, $end)
		{
			$result = $this->db
				->select('SUM(points) AS total')
				->from('cpd_activity_form')
				->where('user_id', $plumberId)
				// ->where('points >', 0)
				->where('status', 1)
				->where('approved_date >=', $start)
				->where('approved_date <',  $end)
				->get()
				->row_array();

			$sumCPD = (!empty($result['total'])) ? $result['total'] : 0;

			return $sumCPD;
		}

		public function generatereportPreview($reportId)
		{
			/** Generate preview image using Imagick for qrCode 16-02-2026 */
			$exists = $this->db->select('*')
				->from('plumber_performance_reports')->where('report_id', $reportId)
				->get()->row_array();

			$previewPathRelative = '';
			$previewDir = FCPATH . 'assets/performance_reports/previews/' . $exists['plumber_id'] . '/';

			if (!is_dir($previewDir)) {
				mkdir($previewDir, 0775, true);
			}

			$previewFileName = 'preview_' . date('Y_m') . '_' . $reportId . '.jpg';
			$previewFullPath = $previewDir . $previewFileName;

			try {

				// Detect OS
				// $magickPath = "C:\\Program Files\\ImageMagick-6.9.13-Q16\\magick.exe";
				//$magickPath = "C:\\Program Files\\ImageMagick-7.1.2-Q16-HDRI\\magick.exe";

				// if (!file_exists($magickPath)) {
				// 	throw new Exception('ImageMagick not found on Windows');
				// }

				// $magick = "\"{$magickPath}\"";
				//$magick = "magick";
				$gs = "gs";

				// Securely escape paths
				// $pdfInput  = escapeshellarg($exists['file_path'] . '[0]');
				// $imageOut  = escapeshellarg($previewFullPath);
				$inputPdf  = escapeshellarg($exists['file_path']);
				$outputImg = escapeshellarg($previewFullPath);

				// $command = $magick .
				// 	" -density 120 " .
				// 	$pdfInput .
				// 	" -background white -alpha remove -colorspace RGB " .
				// 	" -quality 75 " .
				// 	"-thumbnail 1200x " .
				// 	$imageOut;
				$command = $gs .
					" -dSAFER -dBATCH -dNOPAUSE " .
					" -sDEVICE=jpeg " .
					" -dFirstPage=1 -dLastPage=1 " .
					" -r200 " .
					" -dJPEGQ=75 " .
					" -sOutputFile=" . $outputImg . " " .
					$inputPdf;

				exec($command . " 2>&1", $output, $returnCode);

				if ($returnCode === 0 && file_exists($previewFullPath)) {
					$previewPathRelative = 'assets/performance_reports/previews/' . $exists['plumber_id'] . '/' . $previewFileName;
					return $previewPathRelative;
				} else {
					log_message('error', 'ImageMagick failed: ' . implode("\n", $output));
				}
			} catch (Exception $e) {

				log_message('error', 'Preview generation exception: ' . $e->getMessage());
			}

			/** end */
		}

		/**coclog activity percent on 19-03-2026*/
		private function getActivityPercent($avgLogged)
		{
			$result = $this->db->select('activity_percent')
				->from('coc_activity_lookup')
				->where('min_value <=', $avgLogged)
				->group_start()
				->where('max_value >=', $avgLogged)
				->or_where('max_value IS NULL', null, false)
				->group_end()
				->limit(1)
				->get()
				->row_array();

			return $result['activity_percent'] ?? 0;
		}

		public function userBadge($userid = '')
		{

			if (empty($userid)) {
				return false;
			}

			$userdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
			$userdata1 = $this->getUserDetails($userid);
			if (empty($userdata)) {
				return false;
			}

			$overall = $this->userperformancescore(['user_id' => $userid]);
			if (empty($overall)) {
				return false;
			}

			$pagedata = [
				'pss_levels'        => $this->Global_performance_Model->getProfessionalStandings('all'),
				'pss_achivements'   => $this->achievements_model->getData('all', [], 'asc'),
				'unlocked'          => $this->Professionalbonus_Model->getUserUnlockedAchievements($userid),
				'userdata'          => $userdata,
				'pss_Score'         => $overall['overallScore'],
			];

			$html = $this->load->view('common/badge', $pagedata, true);

			echo $html;
		}

		public function coc_expiry_date($coc_status, $allocation_date)
		{
			$expirydate = '-';
			$expirydate_raw = null;

			if (!in_array($coc_status, ['1', '2', '7']) && !empty($allocation_date)) {

				$allocatedDate = $allocation_date;

				// Add 3 years
				$calculatedExpiry = date('Y-m-d', strtotime($allocatedDate . ' +3 years'));

				// Minimum allowed expiry date
				$minimumDate = date('Y-m-d', strtotime('2026-03-01'));

				// Clamp logic
				if ($calculatedExpiry < $minimumDate) {
					$expirydate_raw = $minimumDate;
				} else {
					$expirydate_raw = $calculatedExpiry;
				}

				$expirydate = date('d/m/Y', strtotime($expirydate_raw));
			}

			$result = [
				'expirydate' => $expirydate,
				'expirydate_raw' => $expirydate_raw
			];

			return $result;
		}

		public function getPlumberStatus()
		{

			$id = $this->getUserID();
			$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0', '1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company']);
			// $plumber_status_id = $result['plumberstatus'];
			$plumber_status_id = isset($result['plumberstatus']) ? $result['plumberstatus'] : '';
			// $plumber_status            = (isset($plumber_status_id) && $plumber_status_id != '') ? $this->config->item('plumberstatus')[$plumber_status_id] : '';


			$overall = $this->userperformancescore($id);
			$pss_level_color = 'Active';
			if (!empty($overall)) {
				$pss_level 			 = strtolower($overall['psslevel'] ?? 'Active');
				$pss_level_color     = $this->config->item('pss_colors')[$pss_level];
			}

			$data = [
				'plumber_status' => $plumber_status_id,
				'pss_level_color' => $pss_level_color
			];

			return $data;
		}

		/* 27-05-2026 */
		public function pssCertificate($userid = '', $userdata = [], $images = [])
		{

			if (empty($userid)) {
				return false;
			}

			//log
			$functionStart = microtime(true);
			$this->certificatelog('============================================================');
			$this->certificatelog("PSS START | Plumber ID: {$userid}");

			//$userdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);

			if (empty($userdata)) {
				return false;
			}

			// PSS calculation
			$start = microtime(true);

			$overall = $this->userperformancescore(['user_id' => $userid]);
			$time = microtime(true) - $start;
			$this->certificatelog("PSS calculation | Plumber ID: {$userid} | Time: " .	round($time, 3) . " sec");

			if (empty($overall)) {
				return false;
			}


			$exists = $this->db->select('id')->from('professional_status')
				->where('plumber_id', $userid)
				->get()
				->row_array();

			if (!empty($exists)) {

				$this->db->where('plumber_id', $userid);
				$this->db->update('professional_status', [
					'aps_score' => $overall['audit_scores'],
					'bonus_score' => $overall['bonus_score'],
					'cpd_score' => $overall['cpd_score'],
					'cls_score' => $overall['cls_score'],
					'fps_score' => $overall['field_performance_score'],
					'pss_score' => $overall['overallScore'],
					'pss_level' => $overall['psslevel']
				]);
			} else {
				$this->db->insert('professional_status', [
					'plumber_id' => $userid,
					'aps_score' => $overall['audit_scores'],
					'bonus_score' => $overall['bonus_score'],
					'cpd_score' => $overall['cpd_score'],
					'cls_score' => $overall['cls_score'],
					'fps_score' => $overall['field_performance_score'],
					'pss_score' => $overall['overallScore'],
					'pss_level' => $overall['psslevel']
				]);
			}

			$pss_Score = (int)($overall['overallScore'] ?? 0);
			$pss_Level = $overall['psslevel'] ?? '';

			$reportId = bin2hex(random_bytes(16));

			$dataToEncode = [
				'id' => $reportId,
				'user_id' => $userid,
				'from' => 'stage',
			];


			$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');

			$verifycertificateUrl = "https://pirb.co.za/verifycertificate?data=" . urlencode($encoded);

			$qrDir = FCPATH . 'assets/pss_certificate/qr/';

			if (!is_dir($qrDir)) {
				mkdir($qrDir, 0775, true);
			}

			$qrFileName = $userid . '_' . uniqid('', true) . '.png';
			$qrFullPath = $qrDir . $qrFileName;

			$start = microtime(true);

			QRcode::png($verifycertificateUrl, $qrFullPath, QR_ECLEVEL_M, 6);

			$qrpath = 'assets/pss_certificate/qr/' . $qrFileName;

			$time = microtime(true) - $start;
			$this->certificatelog("QR generation | Plumber ID: {$userid} | Time: " . round($time, 3) . " sec");


			$previousMonth = date('Y_m_d', strtotime('last day of previous month'));


			$pagedata = [
				'userdata'          => $userdata,
				'pss_Score'         => $pss_Score,
				'pss_Level'			=> $pss_Level,
				'qr_image'			=> $qrpath,
				'issued_date'       => date('F Y'),
				'reissued_date'     => date('F Y', strtotime('+1 month')),
				'specialisations' 	=> $this->config->item('specialisations'),
				'pss_images' 	    => $images ?? [],

			];

			$start = microtime(true);

			$html = $this->load->view('pdf/pss_certificate', $pagedata, true);

			$time = microtime(true) - $start;

			$this->certificatelog("PDF view rendering | Plumber ID: {$userid} | Time: " . round($time, 3) . " sec");

			if (ob_get_level() > 0) {
				ob_end_clean();
			}

			$start = microtime(true);

			$options = new \Dompdf\Options();
			$options->set('isHtml5ParserEnabled', true);
			$options->set('isRemoteEnabled', false);
			$options->set('isPhpEnabled', false);

			$dompdf = new \Dompdf\Dompdf($options);
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'portrait');
			$dompdf->render();

			$time = microtime(true) - $start;
			$this->certificatelog("Dompdf render | Plumber ID: {$userid} | Time: " . round($time, 3) . " sec");

			// $dompdf->stream('pss_certificate.pdf', ['Attachment' => 0]);

			$basePath = FCPATH . 'assets/pss_certificate/' . $userid . '/';

			if (!is_dir($basePath) && !mkdir($basePath, 0775, true)) {
				return false;
			}

			$fileName = 'PSC_' . $previousMonth . '.pdf';
			$fullPath = $basePath . $fileName;

			if (file_exists($fullPath)) {
				unlink($fullPath);
			}


			$start = microtime(true);

			$output = $dompdf->output();

			if (file_put_contents($fullPath, $output) === false) {
				return false;
			}

			if (file_exists($qrFullPath)) {
				unlink($qrFullPath);
			}

			$time = microtime(true) - $start;

			$this->certificatelog("Dompdf output | Plumber ID: {$userid} | Time: " . round($time, 3) . " sec");

			return [
				'file_path'   => 'assets/pss_certificate/' . $userid . '/' . $fileName,
				'pss_score'   => (int)($pss_Score ?? 0),
				'report_id'  => $reportId,
				'issued_date' => $pagedata['issued_date'],
			];
		}

		// public function pssCertificate($userid = '',$userdata=[],$images=[])
		// {

		// 	if (empty($userid)) {
		// 		return false;
		// 	}

		// 	$functionStart = microtime(true);
		// 	$this->certificatelog('============================================================');
		// 	$this->certificatelog("PSS START | Plumber ID: {$userid}");


		// 	if(empty($userdata)){
		// 		$this->certificatelog("FAILED | User data not found | Plumber ID: {$userid}");
		// 		return false;
		// 	}

		// 	$start = microtime(true);

		// 	$overall = $this->userperformancescore(['user_id' => $userid]);

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog("PSS calculation | Plumber ID: {$userid} | Time: " .round($time, 3) . " sec");

		// 	if (empty($overall)) {
		// 		$this->certificatelog("FAILED | PSS calculation returned empty result | Plumber ID: {$userid}");
		// 		return false;
		// 	}

		// 	$start = microtime(true);

		// 	$exists = $this->db->select('id')->from('professional_status')
		// 		->where('plumber_id', $userid)->get()
		// 		->row_array();

		// 	if (!empty($exists)) {

		// 		$this->db->where('plumber_id', $userid)
		// 			->update('professional_status', [
		// 				'aps_score'   => $overall['audit_scores'],
		// 				'bonus_score' => $overall['bonus_score'],
		// 				'cpd_score'   => $overall['cpd_score'],
		// 				'cls_score'   => $overall['cls_score'],
		// 				'fps_score'   => $overall['field_performance_score'],
		// 				'pss_score'   => $overall['overallScore'],
		// 				'pss_level'   => $overall['psslevel']
		// 			]);

		// 	} else {

		// 		$this->db->insert('professional_status',[
		// 				'plumber_id'  => $userid,
		// 				'aps_score'   => $overall['audit_scores'],
		// 				'bonus_score' => $overall['bonus_score'],
		// 				'cpd_score'   => $overall['cpd_score'],
		// 				'cls_score'   => $overall['cls_score'],
		// 				'fps_score'   => $overall['field_performance_score'],
		// 				'pss_score'   => $overall['overallScore'],
		// 				'pss_level'   => $overall['psslevel']
		// 			]
		// 		);
		// 	}

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog("Professional status DB | Plumber ID: {$userid} | Time: " .round($time, 3) . " sec");

		// 	$pss_Score = (int)($overall['overallScore'] ?? 0);
		// 	$pss_Level = $overall['psslevel'] ?? '';


		// 	$reportId = bin2hex(random_bytes(16));
		// 	$dataToEncode = [
		// 		'id'      => $reportId,
		// 		'user_id' => $userid,
		// 		'from'    => 'stage',
		// 	];

		// 	$encoded = rtrim(strtr(	base64_encode(json_encode($dataToEncode)),'+/','-_'),'=');

		// 	$verifycertificateUrl ="https://pirb.co.za/verifycertificate?data=" .urlencode($encoded);

		// 	$start = microtime(true);

		// 	$qrDir = FCPATH . 'assets/pss_certificate/qr/';

		// 	if(!file_exists($qrDir)) {
		// 		mkdir($qrDir, 0775, true);
		// 	}

		// 	$qrpath = 'assets/pss_certificate/qr/' . $userid . '.png';
		// 	$qrFullPath = FCPATH . $qrpath;

		// 	if (file_exists($qrFullPath)) {
		// 		unlink($qrFullPath);
		// 	}

		// 	$time = microtime(true) - $start;
		// 	$this->certificatelog("QR directory preparation | Plumber ID: {$userid} | Time: " .	round($time, 3) . " sec");


		// 	$start = microtime(true);

		// 	QRcode::png($verifycertificateUrl,$qrFullPath,QR_ECLEVEL_M,6);

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog("QR generation | Plumber ID: {$userid} | Time: " .round($time, 3) . " sec");

		// 	$previousMonth = date('Y_m_d',strtotime('last day of previous month'));

		// 	$start = microtime(true);

		// 	$pagedata = [				
		// 		'userdata'         => $userdata,
		// 		'pss_Score'        => $pss_Score,
		// 		'pss_Level'        => $pss_Level,
		// 		'qr_image'         => $qrpath,
		// 		'issued_date'      => date('F Y'),
		// 		'reissued_date'    => date('F Y', strtotime('+1 month')),
		// 		'specialisations'  => $this->config->item('specialisations'),
		// 		'pss_images' 	   => $images ?? [],
		// 	];


		// 	$time = microtime(true) - $start;
		// 	$this->certificatelog("PDF data preparation | Plumber ID: {$userid} | Time: " .	round($time, 3) . " sec");


		// 	$start = microtime(true);

		// 	$html = $this->load->view('pdf/pss_certificate',$pagedata,true);

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog("PDF view rendering | Plumber ID: {$userid} | Time: " .round($time, 3) . " sec");



		// 	if (ob_get_level() > 0) {
		// 		ob_end_clean();
		// 	}


		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Dompdf Initialization
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$start = microtime(true);

		// 	$options = new \Dompdf\Options();

		// 	$options->set(
		// 		'isHtml5ParserEnabled',
		// 		true
		// 	);

		// 	$options->set(
		// 		'isRemoteEnabled',
		// 		false
		// 	);

		// 	$options->set(
		// 		'isPhpEnabled',
		// 		false
		// 	);

		// 	$dompdf = new \Dompdf\Dompdf($options);

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog(
		// 		"Dompdf initialization | Plumber ID: {$userid} | Time: " .
		// 		round($time, 3) . " sec"
		// 	);



		// 	$dompdf->loadHtml($html);
		// 	$dompdf->setPaper('A4','portrait');




		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Dompdf Render
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$start = microtime(true);

		// 	$dompdf->render();

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog(
		// 		"Dompdf render | Plumber ID: {$userid} | Time: " .
		// 		round($time, 3) . " sec"
		// 	);


		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| PDF Directory
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$start = microtime(true);

		// 	$basePath =
		// 		FCPATH .
		// 		'assets/pss_certificate/' .
		// 		$userid .
		// 		'/';

		// 	if (
		// 		!is_dir($basePath) &&
		// 		!mkdir($basePath, 0775, true)
		// 	) {
		// 		$this->certificatelog(
		// 			"FAILED | Unable to create PDF directory | Plumber ID: {$userid}"
		// 		);

		// 		return false;
		// 	}

		// 	$fileName =
		// 		'PSC_' .
		// 		$previousMonth .
		// 		'.pdf';

		// 	$fullPath =
		// 		$basePath .
		// 		$fileName;

		// 	if (file_exists($fullPath)) {
		// 		unlink($fullPath);
		// 	}

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog(
		// 		"PDF directory preparation | Plumber ID: {$userid} | Time: " .
		// 		round($time, 3) . " sec"
		// 	);


		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Dompdf Output
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$start = microtime(true);

		// 	$output = $dompdf->output();

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog(
		// 		"Dompdf output | Plumber ID: {$userid} | Time: " .
		// 		round($time, 3) . " sec"
		// 	);


		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Write PDF File
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$start = microtime(true);

		// 	$fileWriteResult = file_put_contents(
		// 		$fullPath,
		// 		$output
		// 	);

		// 	$time = microtime(true) - $start;

		// 	$this->certificatelog(
		// 		"PDF file write | Plumber ID: {$userid} | Time: " .
		// 		round($time, 3) . " sec"
		// 	);

		// 	if ($fileWriteResult === false) {

		// 		$this->certificatelog(
		// 			"FAILED | PDF file write failed | Plumber ID: {$userid}"
		// 		);

		// 		return false;
		// 	}


		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Final PSS Certificate Timing
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$totalTime = microtime(true) - $functionStart;

		// 	$this->certificatelog(
		// 		"PSS COMPLETE | Plumber ID: {$userid} | Total Time: " .
		// 		round($totalTime, 3) . " sec"
		// 	);


		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Memory Usage
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	$this->certificatelog(
		// 		"Memory | Plumber ID: {$userid} | Current: " .
		// 		round(memory_get_usage(true) / 1024 / 1024, 2) .
		// 		" MB | Peak: " .
		// 		round(memory_get_peak_usage(true) / 1024 / 1024, 2) .
		// 		" MB"
		// 	);
		// 	$this->certificatelog('============================================================');



		// 	/*
		// 	|--------------------------------------------------------------------------
		// 	| Return Certificate Result
		// 	|--------------------------------------------------------------------------
		// 	*/

		// 	return [
		// 		'file_path'  =>
		// 			'assets/pss_certificate/' .
		// 			$userid .
		// 			'/' .
		// 			$fileName,

		// 		'pss_score'  =>
		// 			(int)($pss_Score ?? 0),

		// 		'report_id' =>
		// 			$reportId,

		// 		'issued_date' =>
		// 			$pagedata['issued_date'],
		// 	];
		// }	


		public function imageconversion($path)
		{
			if (empty($path)) {
				return '';
			}

			$type = pathinfo($path, PATHINFO_EXTENSION);
			$data = file_get_contents($path);
			if ($data === false) {
				return '';
			}
			return 'data:image/' . $type . ';base64,' . base64_encode($data);
		}

		public function pssCertificateHtml($userid = '')
		{
			if (empty($userid)) {
				return false;
			}
			$userdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
			$userdata1 = $this->getUserDetails($userid);

			if (empty($userdata)) {
				return false;
			}

			$overall = $this->userperformancescore(['user_id' => $userid]);
			if (empty($overall)) {
				return false;
			}
			$dataToEncode = [
				'id' => $userid,
				'from' => 'stage',
			];

			$encoded = rtrim(strtr(base64_encode(json_encode($dataToEncode)), '+/', '-_'), '=');

			$verifycertificateUrl = "https://pirb.co.za/verifyCertificate?data=" . urlencode($encoded);

			$qrDir = FCPATH . 'assets/pss_certificate/qr/';

			if (!file_exists($qrDir)) {
				mkdir($qrDir, 0775, true);
			}

			$qrpath = 'assets/pss_certificate/qr/' . $userid . '.png';
			$qrFullPath = FCPATH . $qrpath;

			QRcode::png($verifycertificateUrl, $qrpath, QR_ECLEVEL_H, 6);

			$pagedata = [
				'pss_levels'        => $this->Global_performance_Model->getProfessionalStandings('all'),
				'pss_achivements'   => $this->achievements_model->getData('all', [], 'asc'),
				'userdata'          => $userdata,
				'pss_Score'         => $overall['overallScore'],
				'pss_Level'			=> $overall['psslevel'],
				'qr_image'			=> $qrpath,
				'issued_date'       => date('F Y'),
				'reissued_date'     => date('F Y', strtotime('+1 month')),
				'specialisations' 	=> $this->config->item('specialisations')

			];

			$html = $this->load->view('pdf/pss_certificate', $pagedata, true);
			echo $html;

			// if (ob_get_level() > 0) {
			// 	ob_end_clean();
			// }

			// $options = new \Dompdf\Options();
			// $options->set('isHtml5ParserEnabled', true);
			// $options->set('isRemoteEnabled', false);
			// $options->set('isPhpEnabled', false);

			// $dompdf = new \Dompdf\Dompdf($options);
			// $dompdf->loadHtml($html);
			// $dompdf->setPaper('A4', 'portrait');
			// $dompdf->render();

			// $dompdf->stream('pss_certificate.pdf', ['Attachment' => 0]);

			// $basePath = FCPATH . 'assets/performance_reports/plumbers/' . $userid . '/';

			// if (!is_dir($basePath) && !mkdir($basePath, 0775, true)) {
			// 	return false;
			// }

			// $fileName = 'performance_' . date('Y_m') . '.pdf';
			// $fullPath = $basePath . $fileName;

			// if (file_exists($fullPath)) {
			// 	unlink($fullPath);
			// }


			// $output = $dompdf->output();

			// if (file_put_contents($fullPath, $output) === false) {
			// 	return false;
			// }


		}

		public function cocPdfLog($message)
		{
			$logFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';

			$logMessage = date('Y-m-d H:i:s') . ' | ' . $message . PHP_EOL;

			file_put_contents($logFile, $logMessage, FILE_APPEND);
		}


		public function certificatelog($message)
		{
			$logFile = FCPATH . 'application/logs/psc_log_after_optimization' . date('Y-m-d') . '.log';

			$logMessage = date('Y-m-d H:i:s') . ' | ' . $message . PHP_EOL;

			file_put_contents($logFile, $logMessage, FILE_APPEND);
		}


		public function pssCertificateLog($message)
		{
			$logFile = FCPATH . 'application/logs/pss_certificate_new_' . date('Y-m-d') . '.log';

			$logMessage = date('Y-m-d H:i:s') . ' | ' . $message . PHP_EOL;

			file_put_contents($logFile, $logMessage, FILE_APPEND);
		} // GD

		/** auditor redesign 18-09-2026 */
		// public function layout3($data = [])
		// {

		// 	//if (!isset($data['exception'])) $this->middleware('1');

		// 	$data['sidebar']	= $this->load->view('/template/sidebarnew', $data, true);

		// 	$this->load->view('template/layoutnew', $data);
			

		// }
		
		public function layoutV2($data = [])
		{
			// if (!isset($data['exception'])) {
			// 	$this->middleware('1');
			// }

			$data['userdata'] 					= $this->getUserDetails();

			$data['sidebar']	= $this->load->view('/template/sidebar_v2', $data, true);


			$this->load->view('template/layout_v2', $data);
		}


		public function pdfauditfieldreport($id, $save = '')
		{

			$result							= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2'],'page' => 'review'], ['coclog','coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber', 'auditordetails', 'auditorstatement']);
			$pagedata['result']				= $result;
			$pagedata['specialisations']    = $this->config->item('specialisations');
			$pagedata['overall'] 			= $this->userperformancescore(['user_id' => $result['u_id']]);
			$pagedata['history'] 			= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $result['u_id']]);
			$pagedata['top_audit_fails']	= $this->Auditor_Model->getTop20AuditFails($id,$result['u_id']);
			$pagedata['cl_installation'] 			= $this->Installationtype_Model->getList('all', ['designation' => $result['designation'], 'specialisations' => [], 'ids' => range(1, 8)]);
			$pagedata['cl_specialisations']			= $this->Installationtype_Model->getList('all', ['specialisations' => ['1', '4'], 'ids' => range(1, 8)]);
			
			$referenceId = $result['id'] ?? $id;

			$images = $this->Image_library_model->getList('all',['reference_type' => 'coc','reference_id'   => $referenceId,'status'         => ['1']]);

			$image_library_map = [];

			if (!empty($images)) {
				foreach ($images as $image) {
					$image_library_map[(string)$image['id']] = $image;
				}
			}

			$pagedata['image_library_map'] = $image_library_map;

			$html = $this->load->view('pdf/auditor_field_report', (isset($pagedata) ? $pagedata : ''), true);
			// echo $html;exit();
				

			$dompdf = new \Dompdf\Dompdf();
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'portrait');
			$dompdf->render();
			$dompdf->stream('auditor-field-summary.pdf', [
				'Attachment' => false
			]);


			// $this->pdf->loadHtml($html);

			// $this->pdf->setPaper('A4', 'portrait');

			// $this->pdf->render();

			// $output = $this->pdf->output();



			// if ($save == '') {

			// 	$this->pdf->stream('Audit Report ' . $id);
			// } else {

			// 	file_put_contents($save, $output);

			// 	return $save;
			// }
		}

		public function auditreportPdf($id, $save = '')
		{
			// $userid 		= $this->getUserID();

			$result									= $this->Coc_Model->getCOCList('row', ['id' => $id, 'coc_status' => ['2'],'page'=>'auditorstatement'], ['coclog','auditorstatement','coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'users', 'usersdetail', 'usersplumber','userscompany','auditordetails','auditorstatement']);
			$pagedata['result']						= $result;
			$pagedata['reviewlist']					= $this->Auditor_Model->getfindingList('all', ['coc_id' => $id]);
			
			$referenceId = $result['id'] ?? $id;

			$images = $this->Image_library_model->getList('all',['reference_type' => 'coc','reference_id'   => $referenceId,'status'         => ['1']]);

			$image_library_map = [];

			if (!empty($images)) {
				foreach ($images as $image) {
					$image_library_map[(string)$image['id']] = $image;
				}
			}

			$pagedata['image_library_map'] = $image_library_map;

			$pagedata['installationtype'] 			= $this->Installationtype_Model->getList('all', ['status' => ['1'], 'listing_type' => '1']);

			$pagedata['corrective_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => '1']);

			$pagedata['cautionary_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => '2']);

			$pagedata['compliment_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => 3]);

			$pagedata['disclosure_count'] 			= $this->Auditor_Model->getReviewList('count',['coc_id' => $id,'reviewtype' => 5]);

			$pagedata['overall'] 					= $this->userperformancescore(['user_id' => $result['u_id']]);


			$html = $this->load->view('pdf/audit_report', (isset($pagedata) ? $pagedata : ''), true);

			// echo $html;exit();
			$dompdf = new \Dompdf\Dompdf();
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'portrait');
			$dompdf->render();

			$canvas = $dompdf->get_canvas();
			$font = $dompdf->getFontMetrics()->get_font('Helvetica', 'normal');

			$canvas->page_text(
				$canvas->get_width() - 75,
				$canvas->get_height() - 22,
				"Page {PAGE_NUM} of {PAGE_COUNT}",
				$font,
				8,
				array(100 / 255, 116 / 255, 139 / 255)
			);
			// $dompdf->stream('auditor-field-summary.pdf', [
			// 	'Attachment' => false
			// ]);

			// $this->pdf->loadHtml($html);

			// $this->pdf->setPaper('A4', 'portrait');

			// $this->pdf->render();

			// $output = $this->pdf->output();

			// Generate the PDF binary output.
    		$output = $dompdf->output();

			if ($save == '') {

				//$this->pdf->stream('Audit Report ' . $id);
				$dompdf->stream('auditor-field-summary.pdf', [
					'Attachment' => false
				]);
			} else {

				file_put_contents($save, $output);

				return $save;
			}
		}

		/* API Key authentication - 23/11/2026
		   Shared function for API endpoints that require an API key.
		   Call at the start of the endpoint:  $client = $this->apiAuthentication('REG-01');
		   Endpoints that do not call it keep working without a key.
		   401 - key missing / invalid / revoked, 403 - no permission for the endpoint,
		   429 - too many requests (client) or too many failed keys (IP). */
		public function apiAuthentication($endpointcode)
		{
			$this->load->model('Api_Clients_Model');

			$log = ['endpoint_code' => $endpointcode];

			if ($this->Api_Clients_Model->countRecentRequests(['ip_address' => $this->input->ip_address(), 'http_status' => '401']) >= $this->config->item('api_fail_limit')) {
				$this->apiResponse('429', ['status' => '0', 'message' => 'Too many failed attempts. Try again later.'], $log + ['result' => 'rate_limited_ip']);
			}

			$header = $this->config->item('api_key_header');
			$key 	= trim((string) $this->input->get_request_header($header, TRUE));

			if ($key == '') {
				$this->apiResponse('401', ['status' => '0', 'message' => 'API key is missing. Send it in the ' . $header . ' header.'], $log + ['result' => 'missing_key']);
			}

			$client = $this->Api_Clients_Model->getClientByKey($key);

			// Unknown and revoked keys get the same message
			if (!$client || $client['status'] != 'active' || !hash_equals($client['key_hash'], $this->Api_Clients_Model->hashApiKey($key))) {
				$this->apiResponse('401', ['status' => '0', 'message' => 'API key is invalid.'], $log + ['result' => 'invalid_key']);
			}

			$log['client_id'] = $client['id'];

			if (!$this->Api_Clients_Model->checkEndpointPermission($client['id'], $client['client_type'], $endpointcode)) {
				$this->apiResponse('403', ['status' => '0', 'message' => 'This API key does not have access to ' . $endpointcode . '.'], $log + ['result' => 'forbidden']);
			}

			if ($this->Api_Clients_Model->countRecentRequests(['client_id' => $client['id']]) >= $this->config->item('api_rate_limit')) {
				$this->apiResponse('429', ['status' => '0', 'message' => 'Rate limit exceeded. Try again in a minute.'], $log + ['result' => 'rate_limited']);
			}

			unset($client['key_hash']);
			return $client;
		}

		/* Sends the API JSON response with the HTTP status code, writes api_request_log, and stops. */
		public function apiResponse($httpstatus, $data, $log = [])
		{
			$this->load->model('Api_Clients_Model');
			$this->Api_Clients_Model->actionRequestLog($log + ['http_status' => $httpstatus]);

			// Clear any stray output sent before the JSON
			while (ob_get_level() > 0) {
				ob_end_clean();
			}

			$this->output->set_status_header($httpstatus);
			header('Content-Type: application/json; charset=utf-8');
			header('Cache-Control: no-store');
			echo json_encode($data);
			exit;
		}


	}
