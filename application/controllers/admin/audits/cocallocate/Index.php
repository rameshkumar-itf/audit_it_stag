<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Index extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Auditor_allocatecoc_Model');

		$this->load->model('Communication_Model');

		$this->load->model('Systemsettings_Model');

		$this->load->model('CC_Model');

		$this->load->model('Auditor_Model');

		$this->load->model('Coc_Model');
		$this->load->model('Coc_Ordermodel');

	}

	

	public function index()

	{

		$this->checkUserPermission('27', '1');	

		$userid = $this->getUserID();	



		if($this->input->post()){

			$requestData 	= 	$this->input->post();

			

			foreach($requestData['allocate'] as $allocate){

				$auditorid 	= $allocate['auditorid'];

				$plumberid 	= $allocate['plumberid'];

				$cocid 		= $allocate['cocid'];

				

				$result 					=  	$this->Auditor_allocatecoc_Model->action(['auditor_id' => $auditorid, 'coc_id' => $cocid]);	

			
				if($result){

					$plumberdata		= $this->getUserDetails($plumberid);				

					$auditordata		= $this->getUserDetails($auditorid);	

					/*** Start - 03/09/2022 ***/
					$adminchat = [
						'cocid' 	=> $cocid,
						'fromid' 	=> $requestData['adminid'],						
						'toid' 		=> $auditorid,
						'message' 	=> 'Admin : Hi '.$plumberdata['name'].', This COC has been allocated to an Auditor which will be in contact with you soon',
						'state1' 	=> '1',
						'type' 		=> '1',
						'created_by'=> '2'
					];
					$this->Chat_Model->action($adminchat);
					/*** End ***/

					$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $plumberid, 'auditorid' => $auditorid, 'cocid' => $cocid, 'action' => '8', 'type' => '1']);					

					/* NEW DESIGN - Admin Notification - 09/11/2023 */
                    $adminnotification = $this->Communication_Model->getList('row', ['id' => '20', 'msgstatus' => '1']);

                    if($adminnotification)
                    {
                        $postdata['notification_id']    = '20';
                        $postdata['plumber_id']         = $plumberid;

                        $subject    = ['{cocno}'       => $cocid];

                        $body    = [
                                        '{Plumbers Name and Surname}'       => $plumberdata['name'],
                                        '{COC number}'             			=> $cocid,
                                        '{Auditors Names and Surname}'      =>form_dropdown('auditors_list',  $auditordata, '', ['id' => 'auditors_list', 'class' => 'form-control'])                                      
                                   ];

                        $postdata['subject'] = serialize($subject);                       
                        $postdata['body'] = serialize($body);

                        $this->Communication_Model->admin_notification_action($postdata);
                    }
                    /* NEW DESIGN - Admin Notification - End */		

					$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '20', 'emailstatus' => '1']);

					$settingsdetail 	= $this->Systemsettings_Model->getList('row');

					

					if($notificationdata){

						$array1 = ['{Plumbers Name and Surname}','{COC number}', '{Auditors Names and Surname}'];

						$array2 = [$plumberdata['name'], $cocid, $auditordata['name']];

						

						$body 		= str_replace($array1, $array2, $notificationdata['email_body']);

						$subject 	= str_replace(['{cocno}'], [$cocid], $notificationdata['subject']);

						$this->CC_Model->sentMail($plumberdata['email'], $subject, $body);

					}

					

					if($settingsdetail && $settingsdetail['otp']=='1'){

						$smsdata 	= $this->Communication_Model->getList('row', ['id' => '20', 'smsstatus' => '1']);

			

						if($smsdata){

							$sms = str_replace(['{number of COC}', '{auditors name and surname}'], [$cocid, $auditordata['name']], $smsdata['sms_body']);

							$this->sms(['no' => $plumberdata['mobile_phone'], 'msg' => $sms]);

						}

					}

				}

			}

			

			redirect('admin/audits/cocallocate/index');

		}

		

		$pagedata['notification'] 		= $this->getNotification();

		$pagedata['company'] 			= $this->getCompanyList();

		$pagedata['province'] 			= $this->getProvinceList();

		$pagedata['plumberstatus'] 		= $this->config->item('plumberstatus');

		$pagedata['checkpermission'] 	= $this->checkUserPermission('27', '2');

		$pagedata['userdetails']        =   $this->getUserDetails();

		$pagedata['totalcoccount'] 		= $this->Auditor_allocatecoc_Model->getCOCList('count', []);		

		

		$data['plugins']				= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'select2'];



		$pagedata['getrecommendradio']	= $this->Systemsettings_Model->getList('row');	

		$pagedata['coclogged']			= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'] ] );						

		$pagedata['auditorcount'] 		= $this->Coc_Model->getCOCList('count',['auditstatus' =>['1'] ] ,['page' => 'auditordetails'] );	
		/* 06/10/2022 */
		$pagedata['installations'] 		= $this->Installationtype_Model->getList('all', ['ids' => range(1,8)]);

		$searchParams = [
			'search_keyword' => 'all_list',
			'type'           => '5'
	  ];
     $auditorList               = $this->Coc_Ordermodel->autosearchAuditor($searchParams);
	
		 $autosearchAuditorList     = array_column($auditorList, 'full_name', 'id');

		 $autosearchAuditorList     = ['' => 'Select Auditor'] + $autosearchAuditorList;

	   $pagedata['auditor_list']  = $autosearchAuditorList;

		$data['content'] 				    = $this->load->view('admin/audits/cocallocate/index', (isset($pagedata) ? $pagedata : ''), true);

		

		$this->layout2($data);		

	}

	

	

	public function DTAllocateAudit()

	{

		$rollingavg 		= $this->getRollingAverage();

		$date				= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));

		

		$post 					= $this->input->post();

		// print_r($post);exit();

		$post['rollingavg'] 	= $date;

		/*** Start - 08/09/2022 ***/
		$post['auditor_ratio'] = 'NO';
		$post['suburb'] = 'NO';
		//$post['allocate_limit'] = 100;
		/*** End ***/
		$audit_start 	= $post['audit_ratio_start'];
		$audit_end		= $post['audit_ratio_end'];
		if (!empty($post['auditor_id'])) {
			$area 			= $this->Auditor_Model->getareaList('row',['id' => $post['auditor_id']]);
			$codes 			= $this->Auditor_Model->getinstallationcodes('row',['id' => $post['auditor_id']]);
			$post['area'] 	= $area;
			$post['code'] 	= $codes;
		}
		$results 			= $this->Auditor_allocatecoc_Model->getList('all', $post);
		// $results 				= $this->Auditor_allocatecoc_Model->getList1('all', $post);

		// echo "<pre>";print_r($results);exit();
		$checkpermission	= $this->checkUserPermission('27', '2');



		$totalrecord 	= [];

		$noofcoc		= 0;

		$noofcocbr		= 0;

		

		if(count($results) > 0){

			$coccountattr = '';

			

			$perpage 			= 50; 

			$perpagecount 		= 0;

			$iterationcount 	= 0;

			$start 				= 0+(isset($post['iterationcount']) ? $post['iterationcount'] : 0);

			
			// echo "<pre>";print_r($results);exit();
			for($i=$start; $i<count($results); $i++){

				$iterationcount = $i+1;

				$result = $results[$i];

				

				if(isset($post['no_coc_allocation']) && ($post['no_coc_allocation']!='')){

					$postcocallocation 	= $post['no_coc_allocation'];

					$noofcoc 			+= $result['coccount'];

					

					if($noofcocbr==1){

						break;

					}

					

					if($noofcoc >= $postcocallocation){

						$noofcocbr = 1;

					}		

					

					if($noofcoc > $postcocallocation){

						$coccountattr = $postcocallocation;

					}else{

						$coccountattr = $result['coccount'];

					}					

				}

				

				//$audit 			= $result['audit'];

				$user_id 		= $result['user_id']; 

				//$overallpoint 	= $result['auditpoints'] + $result['cpdpoints'] + $result['performancepoints'];


				// $history		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $user_id]);

				// $loggedcoc		= $this->Coc_Model->getCOCList('count', ['user_id' => $user_id, 'coc_status' => ['2']]);

				$date_year = date('Y-m-d', strtotime('-1 year'));

				$history		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $user_id, 'ratioc_date' => $date_year]);

				$loggedcoc		= $this->Coc_Model->getCOCList('count', ['user_id' => $user_id, 'coc_status' => ['2'], 'ratioc_date' => $date_year], ['coclog']);

				if($loggedcoc > 0 && $history['count'] > 0) 
					$auditorratio 	= round(($history['count']/$loggedcoc)*100,2).'%';
				else
					$auditorratio 	= '0%';
				// if($loggedcoc > 0 && $history['count'] > 0) $auditorratio 	= round(($history['count']/$loggedcoc)*100,2).'%';

				

				$checkcocranking 	= [];

				if($post['compulsory_audit']=='1') 									$checkcocranking[] = ($result['auditassign'] <= $result['auditcomplete']) ? '0' : '1';

				/*if($post['audit_ratio_start']!='' && $post['audit_ratio_end']=='') 	$checkcocranking[] = ($audit < $post['audit_ratio_start']) ? '0' : '1';

				if($post['audit_ratio_start']=='' && $post['audit_ratio_end']!='') 	$checkcocranking[] = ($audit > $post['audit_ratio_end']) ? '0' : '1';

				if($post['audit_ratio_start']!='' && $post['audit_ratio_end']!='') 	$checkcocranking[] = ($audit >=  $post['audit_ratio_start'] && $audit <= $post['audit_ratio_end']) ? '1' : '0';*/

				//if($post['rating_start']!='' && $post['rating_end']=='') 			$checkcocranking[] = ($overallpoint < $post['rating_start']) ? '0' : '1';

				//if($post['rating_start']=='' && $post['rating_end']!='') 			$checkcocranking[] = ($overallpoint > $post['rating_end']) ? '0' : '1';

				//if($post['rating_start']!='' && $post['rating_end']!='') 			$checkcocranking[] = ($overallpoint >= $post['rating_start'] && $overallpoint <= $post['rating_end']) ? '1' : '0';

				

				if(count($checkcocranking) && array_sum($checkcocranking)=='0'){

					continue;

				}

				

				if($checkpermission){

					$action = 	"<a href='javascript:void(0);' class='cocaccordion' data-coc-count='".$coccountattr."' data-user-id='".$user_id."'><i class='fa fa-caret-up caretup'></i><i class='fa fa-caret-down caretdown displaynone'></i></a>";

				}else{

					$action = '';

				}
	
				/*** Start - 08/09/2022 ***/				
				$cautionary = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='cautionary'><i class='fa fa fa-eye'></i></a>";
				$refix_incomplete = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='refix_incomplete'><i class='fa fa fa-eye'></i></a>";
				$refix_complete = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='refix_complete'><i class='fa fa fa-eye'></i></a>";
				$rating = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='rating'><i class='fa fa fa-eye'></i></a>";
				/*** End ***/

				$valid 			= false;
				$audit_ratio 	= (int)str_replace('%', '', $auditorratio);
				if ($audit_start != '' && $audit_end != '') {
					if ($audit_ratio >= $audit_start && $audit_ratio <= $audit_end) {
						$valid 	= true;
					}
				}elseif ($audit_start != '' && $audit_end == '') {
					if ($audit_ratio >= $audit_start) {
						$valid 	= true;
					}
				}elseif ($audit_start == '' && $audit_end != '') {
					if ($audit_ratio <= $audit_end) {
						$valid 	= true;
					}
				}else {
					if ($audit_start == '' && $audit_end == '') {
						$valid 	= true;
					}
				}
				if ($valid) {

					$totalrecord[] = 	[

										'plumbername' 			=> 	$result['plumbername'],

										'regno' 				=> 	$result['regno'],

										'company' 				=> 	$result['company'],

										'city' 					=> 	$result['cityname'],

										'province' 				=> 	$result['provincename'],

										// 'audit' 				=> 	($result['audit']!='') ? $result['audit'].'%' : '',

										'audit' 				=> 	isset($auditorratio) ? $auditorratio : '',
										// 'audit' 				=> 	 '',

										/*'cautionary' 			=> 	($result['cautionary']!='') ? $result['cautionary'].'%' : '',

										'refix_incomplete' 		=> 	($result['refix_incomplete']!='') ? $result['refix_incomplete'].'%' : '',

										'refix_complete' 		=> 	($result['refix_complete']!='') ? $result['refix_complete'].'%' : '',

										'rating' 				=> 	round($overallpoint, 2),*/
										'cautionary' 				=> 	$cautionary,
										'refix_incomplete' 			=> 	$refix_incomplete,
										'refix_complete' 			=> 	$refix_complete,
										'rating' 				=> 	$rating,

										'coc_link' 				=> 	$action

									];
				}
				

				++$perpagecount;

				if($perpagecount >= $perpage) break;

			}

		}
		if ($post['sorting'] != '') {
			if ($post['sorting'] == 'Asc') {
				usort($totalrecord, function($a, $b) {
				    return (int)str_replace('%', '', $a['audit']) <=> (int)str_replace('%', '', $b['audit']);
				});
			}elseif ($post['sorting'] == 'Desc') {
				usort($totalrecord, function($a, $b) {
				    return (int)str_replace('%', '', $b['audit']) <=> (int)str_replace('%', '', $a['audit']);
				});
			}
		}
		

		echo json_encode([

			"data" => $totalrecord,

			"totalcount" => count($results),

			"iterationcount" => isset($iterationcount) ? $iterationcount : '0'

		]);

	}



	public function coc()

	{ 

		$post 			= $this->input->post();

		$result 		= $this->Auditor_allocatecoc_Model->getCOCList('all', $post);	

		//print_r($this->db->last_query());die;

		echo json_encode(array("result" => $result));

	}

	

	public function getQueue()

	{ 

		$post 					= $this->input->post();
		$post['customlimit'] 	= '50';
		// $result 				= $this->Auditor_allocatecoc_Model->getQueue('all', $post);
		$result 				= $this->Auditor_allocatecoc_Model->getQueueRowWithAuditorDetails('all', $post);

		echo json_encode(array("result" => $result));

	}

	public function getQueueRow()
	{
		$coc_id = $this->input->post('coc_id');
		

		// $result = $this->Auditor_allocatecoc_Model->getQueue('row',['coc_id' => $coc_id]);
		$result = $this->Auditor_allocatecoc_Model->getQueueRowWithAuditorDetails('row',['coc_id' => $coc_id]);

		echo json_encode($result);
	}

	

	public function actionQueue()

	{ 

		$post 			= $this->input->post();

		$result 		= $this->Auditor_allocatecoc_Model->actionQueue($post);

		echo json_encode(array("result" => $result));

	}

	/*** Start - 08/09/2022 ***/
	public function getPlumberReport()
	{
		$post 			= $this->input->post();

		$rollingavg 	= $this->getRollingAverage();
		$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));
		$user_id 		= $post['plumber_id']; 
		if($post['report_type'] == 'rating')
		{
			$performance 	= $this->Plumber_Model->performancestatus('all', ['plumberid' => $user_id, 'archive' => '0', 'date' => $date]);
			$overallpoint 	= array_sum(array_column($performance, 'point'));
			$result = round($overallpoint, 2);
		}
		else
		{
			$ratio 	= $this->Auditor_allocatecoc_Model->getAuditorRatio($post);
			$result = ($ratio[$post['report_type']]!='') ? ($ratio[$post['report_type']].'%') : '';
		}		
		echo json_encode(array("report" => $result));
		exit;
	}
	/*** End ***/

} 



