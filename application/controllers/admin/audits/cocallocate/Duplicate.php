<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Duplicate extends CC_Controller 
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
					
					/*** Start - 06/09/2022 ***/
					$adminchat = [
						'cocid' 	=> $cocid,
						'fromid' 	=> $requestData['adminid'],						
						'toid' 		=> $auditorid,
						'message' 	=> 'Admin : Hi '.$plumberdata['name'].', This COC has been allocated to an Auditor which will be in contact with you soon',
						'state1' 	=> '1',
						'type' 		=> '1',
						'created_by'	=> '2'
					];
					$this->Chat_Model->action($adminchat);
					/*** End ***/
					$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $plumberid, 'auditorid' => $auditorid, 'cocid' => $cocid, 'action' => '8', 'type' => '1']);
					/* NEW DESIGN - Admin Notification - 07/02/2024 */
			                $adminnotification = $this->Communication_Model->getList('row', ['id' => '20', 'msgstatus' => '1']);
			
			                if($adminnotification)
			                {
			                        $postdata['notification_id']    = '20';
			                        $postdata['plumber_id']         = $plumberid;
			
			                        $subject    = ['{cocno}'       => $cocid];
			
			                        $body    = [
			                                        '{Plumbers Name and Surname}'       => $plumberdata['name'],
			                                        '{COC number}'             			=> $cocid,
			                                        '{Auditors Names and Surname}'      => $auditordata['name']                                        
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
			
			redirect('admin/audits/cocallocate/duplicate');
		}
		
		$pagedata['notification'] 		= $this->getNotification();
		//$pagedata['company'] 			= $this->getCompanyList();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['plumberstatus'] 		= $this->config->item('plumberstatus');
		$pagedata['checkpermission'] 		= $this->checkUserPermission('27', '2');
		$pagedata['userdetails']        	= $this->getUserDetails();
		$pagedata['totalcoccount'] 		= $this->Auditor_allocatecoc_Model->getCOCList('count', []);		
		
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'select2'];
		$pagedata['getrecommendradio']		= $this->Systemsettings_Model->getList('row');	
		$pagedata['coclogged']		= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'] ] );				
		$pagedata['auditorcount'] 	= $this->Coc_Model->getCOCList('count',['auditstatus' =>['1'] ] ,['page' => 'auditordetails'] );	
		/* 30/11/2022 */
		$pagedata['installations'] 	= $this->Installationtype_Model->getList('all', ['ids' => range(1,8)]);
		$searchParams 				= 	[
											'search_keyword' => 'all_list',
											'type'           => '5'
								  		];
		$auditorList               	= $this->Coc_Ordermodel->autosearchAuditor($searchParams);
	
		$autosearchAuditorList     	= array_column($auditorList, 'full_name', 'id');

		$autosearchAuditorList     	= ['' => 'Select Auditor'] + $autosearchAuditorList;

	   	$pagedata['auditor_list']  	= $autosearchAuditorList;

		$data['content'] 			= $this->load->view('admin/audits/cocallocate/duplicate', (isset($pagedata) ? $pagedata : ''), true);
		
		$this->layout2($data);		
	}
	
	
	public function DTAllocateAudit($pagination=0)
	{
		// echo '1';exit;
		$post 				= $this->input->post();
		// print_r($post);exit();
		/*** Start - 08/09/2022 ***/
		$post['auditor_ratio'] = 'NO';
		$post['suburb'] = 'NO';
		$post['allocate_limit'] = 100;
		/*** End ***/
		$audit_start 	= $post['audit_ratio_start'];
		$audit_end		= $post['audit_ratio_end'];
		$post['test']	= '0';
		// echo "<pre>";echo date("Y/m/d H:i:s");
		
		$results 			= $this->getList('all', $post);
		// echo $this->db->last_query();exit;
		$checkpermission	= $this->checkUserPermission('27', '2');
		
		// echo '<pre>';print_r($results);exit;

		$totalrecord 	= [];
		$noofcoc		= 0;
		$noofcocbr		= 0;
		// echo "<pre>";echo date("Y/m/d H:i:s");
		if(count($results) > 0){
			$coccountattr = '';
			
			foreach($results as $index => $result){

				// print_r($result);exit();
				
				if($post['no_coc_allocation']!=''){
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
				/*$rollingavg 	= $this->getRollingAverage();
				$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));*/
				$user_id 		= $result['user_id']; 
				/* For performance issue - 07/09/2022 */
				/*$performance 	= $this->Plumber_Model->performancestatus('all', ['plumberid' => $user_id, 'archive' => '0', 'date' => $date]);
				$overallpoint 	= array_sum(array_column($performance, 'point'));*/
				$overallpoint = 0;

				$date_year = date('Y-m-d', strtotime('-1 year'));

				$provincename 	= $this->province($result['provincename']);
				$cityname 		= $this->Auditor_allocatecoc_Model->getcity($result['cityname']);

				$city  	= $cityname['name'];
				// print_r($city);exit();

				$history		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $user_id, 'ratioc_date' => $date_year]);
				// echo "<pre>";print_r($history);

				if($post['test']=='1')
					$loggedcoc = $result['loggedcoc'];
				else
					$loggedcoc		= $this->Coc_Model->getCOCList('count', ['user_id' => $user_id, 'coc_status' => ['2'], 'ratioc_date' => $date_year], ['coclog']);
				// echo $this->db->last_query();exit;
				

				if($loggedcoc > 0 && $history['count'] > 0) 
					$auditorratio 	= round(($history['count']/$loggedcoc)*100,2).'%';
				else
					$auditorratio 	= '0%';
				//$auditorratio  = '0%';

				// if($post['compulsory_audit']=='1')	
				// {
				// 	$audit_summary = $this->get_audit_complete('row', $post,$user_id);
				// 	$result['auditassign']		= $audit_summary['auditassign'];
				// 	$result['auditcomplete']	= $audit_summary['auditcomplete'];
				// }
				
				$checkcocranking 	= [];
				if($post['compulsory_audit']=='1')	
					$checkcocranking[] = ($result['auditassign'] <= $result['auditcomplete']) ? '0' : '1';
				/*if($post['audit_ratio_start']!='' && $post['audit_ratio_end']=='') 	$checkcocranking[] = ($audit < $post['audit_ratio_start']) ? '0' : '1';
				if($post['audit_ratio_start']=='' && $post['audit_ratio_end']!='') 	$checkcocranking[] = ($audit > $post['audit_ratio_end']) ? '0' : '1';
				if($post['audit_ratio_start']!='' && $post['audit_ratio_end']!='') 	$checkcocranking[] = ($audit >=  $post['audit_ratio_start'] && $audit <= $post['audit_ratio_end']) ? '1' : '0';
				if($post['rating_start']!='' && $post['rating_end']=='') 			$checkcocranking[] = ($overallpoint < $post['rating_start']) ? '0' : '1';
				if($post['rating_start']=='' && $post['rating_end']!='') 			$checkcocranking[] = ($overallpoint > $post['rating_end']) ? '0' : '1';
				if($post['rating_start']!='' && $post['rating_end']!='') 			$checkcocranking[] = ($overallpoint >= $post['rating_start'] && $overallpoint <= $post['rating_end']) ? '1' : '0';*/
				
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
				$audit_ratio 	= (float)str_replace('%', '', $auditorratio);
				if ($audit_start != '' && $audit_end != '') {
					if ((float)$audit_ratio >= (float)$audit_start && (float)$audit_ratio <= (float)$audit_end) {
						$valid 	= true;
					}
				}elseif ($audit_start != '' && $audit_end == '') {
					if ((float)$audit_ratio >= (float)$audit_start) {
						$valid 	= true;
					}
				}elseif ($audit_start == '' && $audit_end != '') {
					if ((float)$audit_ratio <= (float)$audit_end) {
						$valid 	= true;
					}
				}else {
					if ($audit_start == '' && $audit_end == '') {
						$valid 	= true;
					}
				}
				// print_r($audit_ratio);exit();
				if ($valid) {
					$totalrecord[] = 	[
											'plumbername' 			=> 	$result['plumbername'],
											'regno' 				=> 	$result['regno'],
											'company' 				=> 	$result['company'],
											'city' 					=> 	$city,
											'province' 				=> 	$provincename,
											// 'audit' 				=> 	($result['audit']!='') ? $result['audit'].'%' : '',
											'audit' 				=> 	isset($auditorratio) ? $auditorratio : '',
											/*'cautionary' 				=> 	($result['cautionary']!='') ? $result['cautionary'].'%' : '',
											'refix_incomplete' 			=> 	($result['refix_incomplete']!='') ? $result['refix_incomplete'].'%' : '',
											'refix_complete' 			=> 	($result['refix_complete']!='') ? $result['refix_complete'].'%' : '',
											'rating' 				=> 	round($overallpoint, 2),*//* For performance issue - 07/09/2022 */
											'cautionary' 				=> 	$cautionary,
											'refix_incomplete' 			=> 	$refix_incomplete,
											'refix_complete' 			=> 	$refix_complete,
											'rating' 				=> 	$rating,	
											'coc_link' 				=> 	$action
										];
				}
			}
		}
		// exit();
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
		
		// echo "<pre>";print_r($totalrecord);exit();
		// echo "<pre>";echo date('Y/m/d H:i:s');exit();
		
		$this->load->library('pagination');
		$config['base_url'] 			= base_url().'admin/audits/cocallocate/index/DTAllocateAudit/';
		$config['total_rows'] 			= count($totalrecord);
		$config['per_page'] 			= 50;
		$config['num_tag_open'] 		= '<span class="paginate_button">';
		$config['num_tag_close'] 		= '</span>';
		$config['cur_tag_open'] 		= '<span class="paginate_button current">';
		$config['cur_tag_close'] 		= '</span>';
		$config['first_link'] 			= FALSE;
		$config['last_link'] 			= FALSE;
		$config['next_link'] 			= '>>';
		$config['next_tag_open'] 		= '<span class="paginate_button next">';
		$config['next_tag_close'] 		= '</span>';
		$config['prev_link'] 			= '<<';
		$config['prev_tag_open'] 		= '<span class="paginate_button previous">';
		$config['prev_tag_close'] 		= '</span>';
        $config['page_query_string'] 	= FALSE;
        $config['use_page_numbers'] 	= TRUE;
		
		$this->pagination->initialize($config);
		
		$perpage = $config['per_page'];
		if($pagination!= 0){
          $pagination = ($pagination-1) * $perpage;
        }
		
		$entries1 = $pagination+1;
		$entries2 = (($pagination+$perpage) >= count($totalrecord)) ? count($totalrecord) : $pagination+$perpage;
		$json = array(
			"data"   		=> array_slice($totalrecord, $pagination, $perpage),
			"pagination"   	=> $this->pagination->create_links(),
			"info"   		=> 'Showing '.$entries1.' to '.$entries2.' of '.count($totalrecord).' entries'
		);

		echo json_encode($json);
	}

	public function province($provin)
	{
		$this->load->library('session');

		$province_arr 	= $this->session->userdata('province');
		$province  	  	= '';
		if ($province_arr =="") {
			// echo "string";
			$province_arr 	= $this->Auditor_allocatecoc_Model->getprovince();
			$this->session->set_userdata('province', $province_arr);
		}
		foreach($province_arr as $prov)
		{
			if ($provin == $prov['id']) {
				$province  =  $prov['name'];
				break;
			}
		}
		return $province;

	}

	public function coc()
	{ 
		$post 			= $this->input->post();
		$result 		= $this->Auditor_allocatecoc_Model->getCOCList('all', $post);
		echo json_encode(array("result" => $result));
	}
	
	public function getQueue()
	{ 
		$post 					= $this->input->post();
		$post['customlimit'] 	= '50';
		$result 				= $this->Auditor_allocatecoc_Model->getQueue('all', $post);
		echo json_encode(array("result" => $result));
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

	public function getList($type, $requestdata=[])
	{	
		$auditcomplete	= 	'';
		$noofcoc		= 	'';
		
		if(isset($requestdata['compulsory_audit']) && ($requestdata['compulsory_audit']!='')){
			
			/* 30/11/2022 */
			if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!=''))
			{
				/* 08/12/2022 */
				$auditcomplete	= 	',
									if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
									(
										SELECT
										count(ast.auditcomplete)
										FROM auditor_statement ast		
										LEFT JOIN coc_log cl1 ON ast.coc_id = cl1.coc_id
										WHERE sm.user_id = ast.plumber_id  and ast.auditcomplete = "1" and (CASE 
											WHEN (cal.installation_type != "0" AND cl1.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
											WHEN (cal.installation_type != "0" AND cl1.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl1.specialisations)>"0"
											ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
											END) and sm.audit_allocation_date >= DATE(cal.created_at) AND sm.id=ast.coc_id
									) as auditcomplete
								';
			}
			else
			{
				$auditcomplete	= 	',
							if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
							(
								SELECT
								count(ast.auditcomplete)
								FROM auditor_statement ast
								WHERE sm.user_id = ast.plumber_id and ast.auditcomplete = "1"
							) as auditcomplete
						';
			}
		}
		
		
		if(isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation']!=''){
			$noofcoc = ', count(distinct(cl.id)) as coccount';
		}
		
		if(isset($requestdata['suburb']) && $requestdata['suburb']=='NO')
			$suburb_fields = '';		
		else
			$suburb_fields = ',s.name as suburbname';

		if(isset($requestdata['auditor_ratio']) && $requestdata['auditor_ratio']=='NO'){
			$auditor_ratio_fields = '';
		}
		else
		{
			$auditor_ratio_fields = ',ar.audit,
			ar.refix_incomplete,
			ar.refix_complete,
			ar.cautionary';
		}
		
		$this->db->select('
		    sm.user_id,
		    concat(ud.name, " ", ud.surname) as plumbername,
		    up.registration_no as regno,
		    cd.company,
		    ua2.province as provincename,
		    ua2.city as cityname
		    '.$suburb_fields.$auditor_ratio_fields.$auditcomplete.$noofcoc
		);
		$this->db->from('stock_management sm');
		$this->db->join('users_detail ud', 'sm.user_id=ud.user_id', 'left');
		$this->db->join('users_plumber up', 'sm.user_id=up.user_id', 'left');
		$this->db->join('users_detail cd', 'cd.user_id=up.company_details', 'left');
		$this->db->join('users_address ua2', 'sm.user_id=ua2.user_id AND ua2.type="2"', 'left');
		if (!isset($requestdata['suburb'])) {
		    $this->db->join('suburb s', 'ua2.suburb=s.id', 'left');
		}
		if (!isset($requestdata['auditor_ratio'])) {
		    $this->db->join('auditor_ratio ar', 'sm.user_id=ar.plumber_id', 'left');
		}

		// Subquery to find user_ids with audit_status = "2"
		// $subquery = $this->db->select('user_id')
		//                      ->from('stock_management')
		//                      ->where('audit_status', '2')
		//                      ->get_compiled_select();

		// Print the compiled subquery for debugging
		// echo $subquery;
		if (isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit'] != '') {
		   $this->db->join('compulsory_audit_listing cal', 'sm.user_id = cal.user_id AND cal.status != "2"', 'inner');
			$this->db->where('sm.user_id NOT IN (SELECT user_id FROM stock_management WHERE audit_status = "2")', NULL, FALSE);

		    // $this->db->where("sm.user_id NOT IN ($subquery)", NULL, FALSE);
		}

		if ((isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') || (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') || (isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation'] != '') || (isset($requestdata['installation_type']) && $requestdata['installation_type'] != '' && $requestdata['installation_type'] != '0')) {
		    $this->db->join('coc_log cl', 'sm.id=cl.coc_id AND sm.user_id=cl.created_by', 'left');
		}

		if (isset($requestdata['installation_type']) && $requestdata['installation_type'] != '' && $requestdata['installation_type'] != '0') {
		    $this->db->where("FIND_IN_SET('".$requestdata['installation_type']."', cal.installation_type)");
		}

		if (isset($requestdata['province']) && $requestdata['province'] != '') {
		    $this->db->where('ua2.province', $requestdata['province']);
		}

		if (isset($requestdata['city']) && $requestdata['city'] != '') {
		    $this->db->where('ua2.city', $requestdata['city']);
		}

		if (isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') {
		    $this->db->where('DATE(cl.log_date) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));
		}
		if (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') {
		    $this->db->where('DATE(cl.log_date) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));
		}
		if (isset($requestdata['start_coc_range']) && $requestdata['start_coc_range'] != '') {
		    $this->db->where('sm.id >=', $requestdata['start_coc_range']);
		}
		if (isset($requestdata['end_coc_range']) && $requestdata['end_coc_range'] != '') {
		    $this->db->where('sm.id <=', $requestdata['end_coc_range']);
		}
		if (isset($requestdata['user_id']) && $requestdata['user_id'] != '') {
		    $this->db->where('sm.user_id', $requestdata['user_id']);
		}

		$this->db->where(['sm.auditorid' => '0', 'sm.coc_status' => '2']);

		$this->db->group_by('sm.user_id');

		if (isset($requestdata['allocate_limit']) && $requestdata['allocate_limit'] != '') {
		    $this->db->limit($requestdata['allocate_limit']);
		}

		if ($type == 'count') {
		    $result = $this->db->count_all_results();
		} else {
		    $query = $this->db->get();

		    if ($type == 'all') {
		        $result = $query->result_array();
		    } elseif ($type == 'row') {
		        $result = $query->row_array();
		    }
		}

		// Print the last query for debugging
		// echo $this->db->last_query();

		return $result;

	}

	public function getListCustom($type, $requestdata=[])
	{ 
		$auditcomplete	= 	'';
		$noofcoc		= 	'';
		$loggedcoc		= '';
		
		if(isset($requestdata['compulsory_audit']) && ($requestdata['compulsory_audit']!='') && isset($requestdata['test']) && ($requestdata['test']!='1')){
			/*$auditcomplete	= 	',
									if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
									(
										SELECT
										count(ast.auditcomplete)
										FROM auditor_statement ast
										WHERE sm.user_id = ast.plumber_id and ast.auditcomplete = "1"
									) as auditcomplete
								';*/
			/* 30/11/2022 */
			if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!=''))
			{
				/*$auditcomplete	= 	',
							if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
							(
								SELECT
								count(ast.auditcomplete)
								FROM auditor_statement ast		
								LEFT JOIN coc_log cl1 ON ast.coc_id = cl1.coc_id
								LEFT JOIN stock_management sm1 ON sm1.id=ast.coc_id	
								WHERE sm.user_id = ast.plumber_id  and ast.auditcomplete = "1" and (CASE WHEN cal.installation_type != "0" THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
									ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
									END) and sm1.audit_allocation_date >= cal.created_at
							) as auditcomplete
						';*/
				/* 08/12/2022 */
				$auditcomplete	= 	',
									if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
									(
										SELECT
										count(ast.auditcomplete)
										FROM auditor_statement ast		
										LEFT JOIN coc_log cl1 ON ast.coc_id = cl1.coc_id
										LEFT JOIN stock_management sm1 ON sm1.id=ast.coc_id	
										WHERE sm.user_id = ast.plumber_id  and ast.auditcomplete = "1" and (CASE 
											WHEN (cal.installation_type != "0" AND cl1.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
											WHEN (cal.installation_type != "0" AND cl1.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl1.specialisations)>"0"
											ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
											END) and sm1.audit_allocation_date >= DATE(cal.created_at)
									) as auditcomplete
								';
			}
			else
			{
				$auditcomplete	= 	',
							if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
							(
								SELECT
								count(ast.auditcomplete)
								FROM auditor_statement ast
								WHERE sm.user_id = ast.plumber_id and ast.auditcomplete = "1"
							) as auditcomplete
						';
			}
		}

		if(isset($requestdata['test']) && ($requestdata['test']=='1'))
		{
			$loggedcoc =", (SELECT count(sm.id) FROM stock_management sm WHERE sm.user_id>0 AND ( sm.coc_status IN('2') OR sm.coc_orders_status IN('2'))) as loggedcoc";
		}

		//$loggedcoc =", SELECT count(sm.id) FROM stock_management sm WHERE sm.user_id=ud.user_id AND ( sm.coc_status IN('2') OR sm.coc_orders_status IN('2') ) as loggedcoc";
		
		if(isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation']!=''){
			$noofcoc = ', count(distinct(cl.id)) as coccount';
		}
		
		if(isset($requestdata['suburb']) && $requestdata['suburb']=='NO')
			$suburb_fields = '';		
		else
			$suburb_fields = ',s.name as suburbname';

		if(isset($requestdata['auditor_ratio']) && $requestdata['auditor_ratio']=='NO'){
			$auditor_ratio_fields = '';
		}
		else
		{
			$auditor_ratio_fields = ',ar.audit,
			ar.refix_incomplete,
			ar.refix_complete,
			ar.cautionary';
		}
		
		$this->db->select('
			sm.user_id,
			concat(ud.name, " ", ud.surname) as plumbername,
			up.registration_no as regno,
			cd.company,
			p.name as provincename,
			c.name as cityname			
		'.$suburb_fields.$auditor_ratio_fields.$noofcoc.$loggedcoc);
		$this->db->from('stock_management sm');
		$this->db->join('users u', 'sm.user_id=u.id', 'left');
		$this->db->join('users_detail ud', 'sm.user_id=ud.user_id', 'left');
		$this->db->join('users_plumber up', 'sm.user_id=up.user_id', 'left');
		$this->db->join('users_detail cd', 'cd.user_id=up.company_details', 'left');
		$this->db->join('users_address ua2', 'sm.user_id=ua2.user_id and ua2.type="2"', 'left');
		$this->db->join('province p', 'ua2.province=p.id','left');		
		$this->db->join('city c', 'ua2.city=c.id','left');	
		if(!isset($requestdata['suburb']))/* 08/09/2022 */
			$this->db->join('suburb s', 'ua2.suburb=s.id','left');
		if(!isset($requestdata['auditor_ratio']))/* 08/09/2022 */
			$this->db->join('auditor_ratio ar', 'sm.user_id=ar.plumber_id','left');	
		/* 30/11/2022*/	
		if(isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit']!='') $this->db->join('compulsory_audit_listing cal', 'sm.user_id=cal.user_id and cal.status!="2"','inner');/* changed join & added extra on condition 30/11/2022 */			
		if((isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') || (isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') || (isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation']!='')  || (isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0'))) $this->db->join('coc_log cl', 'sm.id=cl.coc_id and sm.user_id=cl.created_by','left');
		if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0'))
		{
			$this->db->where("FIND_IN_SET('".$requestdata['installation_type']."', cal.installation_type)");
		}
		if(isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') 			$this->db->where('DATE(cl.log_date) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));
		if(isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') 				$this->db->where('DATE(cl.log_date) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));
		if(isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='')				$this->db->where('sm.id>=', $requestdata['start_coc_range']);
		if(isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='') 					$this->db->where('sm.id<=', $requestdata['end_coc_range']);
		if(isset($requestdata['user_id']) && $requestdata['user_id']!='')								$this->db->where('sm.user_id', $requestdata['user_id']);
		//if(isset($requestdata['province']) && $requestdata['province']!='') 							$this->db->where('ua2.province', $requestdata['province']);
		//if(isset($requestdata['city']) && $requestdata['city']!='') 									$this->db->where('ua2.city', $requestdata['city']);
		
		$this->db->where(['sm.auditorid' => '0', 'sm.coc_status' => '2']);
		
		$this->db->group_by('sm.user_id');
		/* 08/09/2022 */
		if(isset($requestdata['allocate_limit']) && $requestdata['allocate_limit']!='')		
				$this->db->limit($requestdata['allocate_limit']);
		
		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
		//echo $this->db->last_query();
		return $result;
	}

	public function get_audit_complete($type, $requestdata=[],$user_id)
	{
		if(isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit']!='')
		{
			
			if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!=''))			
			{	
				$auditcomplete	= 	',
									if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
									(
										SELECT
										count(ast.auditcomplete)
										FROM auditor_statement ast		
										LEFT JOIN coc_log cl1 ON ast.coc_id = cl1.coc_id
										LEFT JOIN stock_management sm1 ON sm1.id=ast.coc_id	
										WHERE sm.user_id = ast.plumber_id  and ast.auditcomplete = "1" and (CASE 
											WHEN (cal.installation_type != "0" AND cl1.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
											WHEN (cal.installation_type != "0" AND cl1.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl1.specialisations)>"0"
											ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
											END) and sm1.audit_allocation_date >= DATE(cal.created_at)
									) as auditcomplete
								';
			}
			else
			{
				$auditcomplete	= 	',
							if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
							(
								SELECT
								count(ast.auditcomplete)
								FROM auditor_statement ast
								WHERE sm.user_id = ast.plumber_id and ast.auditcomplete = "1"
							) as auditcomplete
						';
			}
		}

		$this->db->select($auditcomplete);
		$this->db->from('stock_management sm');
		
		if(isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit']!='') $this->db->join('compulsory_audit_listing cal', 'sm.user_id=cal.user_id and cal.status!="2"','inner');		
		if((isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') || (isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') || (isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation']!='')  || (isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0'))) $this->db->join('coc_log cl', 'sm.id=cl.coc_id and sm.user_id=cl.created_by','left');
		if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0'))
		{
			$this->db->where("FIND_IN_SET('".$requestdata['installation_type']."', cal.installation_type)");
		}		
		
		$this->db->where(['sm.auditorid' => '0', 'sm.coc_status' => '2']);

		$this->db->where('sm.user_id',$user_id);
		
		$this->db->group_by('sm.user_id');		
		
		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
		//echo $this->db->last_query();
		return $result;
	}
} 

