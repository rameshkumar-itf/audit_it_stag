<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Index extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Coc_Model');

		$this->load->model('Coc_Ordermodel');

		$this->load->model('Auditor_Model');

		$this->load->model('Friends_Model');

		$this->load->model('Plumber_Model');

		$this->load->model('Mycpd_Model');

		$this->load->model('Global_performance_Model');

		$this->load->model('FieldPerformanceLevels_model');
		

		

		
		

	}

	

	public function index()

	{

		/*$id 										= $this->getUserID();

		$userdata 									= $this->getUserDetails();

		$userdata1									= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail', 'usersplumber']);

		$settingsCPD 								= $this->db->select('*')->from('settings_cpd')->get()->result_array();



		$developmental 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		$individual 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

		$workbased 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		

		$developmental 	= (count($developmental) > 0) ? array_sum(array_column($developmental, 'points')) : 0; 

		$individual 	= (count($individual) > 0) ? array_sum(array_column($individual, 'points')) : 0;  

		$workbased 		= (count($workbased) > 0) ? array_sum(array_column($workbased, 'points')) : 0; 

		$totalcpd 		= $developmental+$individual+$workbased;



		$developmental1 		= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		$individual1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

		$workbased1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		

		$developmental1 	= (count($developmental1) > 0) ? array_sum(array_column($developmental1, 'points')) : 0; 

		$individual1 		= (count($individual1) > 0) ? array_sum(array_column($individual1, 'points')) : 0;  

		$workbased1 		= (count($workbased1) > 0) ? array_sum(array_column($workbased1, 'points')) : 0; 

		$totalcpd1 			= $developmental1+$individual1+$workbased1;

		

		$designationDB 	= $this->config->item('designation2')[$userdata['designation']];



		if ($designationDB == 'Learner Plumber') {

			$designation = 'learner';

		}elseif($designationDB == 'Technical Assistant Practitioner'){

			$designation = 'assistant';

		}elseif($designationDB == 'Technical Operator Practitioner'){

			$designation = 'operating';

		}elseif($designationDB == 'Licensed Plumber'){

			$designation = 'licensed';

		}elseif($designationDB == 'Registered Plumber'){ //Qualified Plumber

			$designation = 'qualified';

		}elseif($designationDB == 'Master Plumber'){

			$designation = 'master';				

		}

		$totalcpdDB = array_sum(array_column($settingsCPD, $designation));

		

		// $pagedata['mycpd'] 							= $this->userperformancestatus(['performancestatus' => '1', 'auditorstatement' => '1']);

		$pagedata['userdetails'] 					= $userdata1;

		$pagedata['mycpd'] 							= $totalcpd;

		$pagedata['mycpd_previous'] 				= $totalcpd1;

		$pagedata['totalcpdDB'] 					= $totalcpdDB;

		$pagedata['nonlogcoc']						= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

		$adminstock 								= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $id]);

		$pagedata['adminstock']						= array_sum(array_column($adminstock, 'quantity'));

		$coccount									= $this->Coc_Model->COCcount(['user_id' => $id]);

		$pagedata['coccount']						= (isset($coccount) ? $coccount['count']:'');//$coccount['count'];

		

		$history									= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);

		$pagedata['auditcoc'] 						= $history['total'];

		$pagedata['auditrefixincomplete'] 			= $history['refixincomplete'];

		$auditorratio								= $this->Auditor_Model->getAuditorRatio('row', ['userid' => $id]);

		$pagedata['auditorratio']					= ($auditorratio) ? $auditorratio['audit'].'%' : '0%';

		

		$pagedata['performancestatus'] 				= $this->userperformancestatus();

		$pagedata['overallperformancestatus'] 		= $this->userperformancestatus(['overall' => '1']);

		$pagedata['overallperformancestatuslimit'] 	= $this->userperformancestatus(['overall' => '1', 'limit' => '3']);

		$pagedata['provinceperformancestatus'] 		= $this->userperformancestatus(['province' => $userdata['province']]);

		$pagedata['provinceperformancestatuslimit'] = $this->userperformancestatus(['province' => $userdata['province'], 'limit' => '3']);

		

		$friends 									= $this->Friends_Model->getList('all', ['userid' => $id, 'fromto' => $id, 'status' => ['1'], 'limit' => '10']);

		$friendsarray								= [];

		if(count($friends) > 0){

			foreach($friends as $friend){

				$friendperformance = $this->userperformancestatus(['overall' => '1', 'userid' => $friend['userid']]);

				$friendsarray[] =  $friend+['rank' => $friendperformance];

			}

			

			array_multisort(array_column($friendsarray, 'rank'), SORT_ASC, $friendsarray);

		}

		

		$pagedata['friends'] 						= $friendsarray;



		$rollingavg 	= $this->getRollingAverage();

		$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));



		$pagedata['allplumberpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id, 'archive' => '0', 'date' => $date ] );

        // Existing code 

		//$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id,  'auditorstatement' => 'auditorstatement', 'archive' => '0', 'date' => $date   ]  );	

		// New code

		$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id,'auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ]  );/* 08/12/2022 */

		/*$pagedata['cpd_mode'] 	=	$this->settings['cpd_mode'];

		/* NEW CPD - 28/12/2022 */
		/*if($this->settings['cpd_mode'] =='1')
		{
			$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
		}

		/* NEW DESIGN - 26/10/2023 */
		/*$pagedata['user_id'] = $id;
		$pagedata['userdata'] 	= $userdata;
		$pagedata['provinces'] 	= $this->Managearea_Model->getListProvince('all');
		$pagedata['audits'] = $this->Auditor_Model->getAuditStatementReport(['plumberid' => $id]);		
		$pagedata['coc'] = $this->Coc_Model->getCOCList('all',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['4','5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

		$this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

		$pagedata['allcpdpoints'] =  $this->Plumber_Model->performancestatus('all', ['auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ] ); 
		$pagedata['myprovinceperformancestatus'] = $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all']);		
		$pagedata['myregionperformancestatus']     = $this->userperformancestatus(['overall' => '1', 'limit' => '3','province' => $userdata['province'],'type'=>'all']);
		$pagedata['myprovinceperformancestatus1'] = $this->userperformancestatus(['province' => $userdata['province'],'userid'=>$id,'type'=>'all']);
		$pagedata['mycityperformancestatus1']     = $this->userperformancestatus(['province' => $userdata['province'],'userid'=>$id,'type'=>'all']);

		$pagedata['messages']  = $this->Communication_Model->getAdminNotificationList('all',['plumberid'=>$id]);

		$data['plugins']			= ['echarts', 'knob', 'zingchart','cpd','select2'];/* NEW CPD - 28/12/2022 */

		/*$data['content'] 			= $this->load->view($this->rootDir.'plumber/dashboard/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout($data);*/

		$id 										= $this->getUserID();
		$userdata 									= $this->getUserDetails();
		$userdata1									= $this->Plumber_Model->getList('row', ['id' => $id], ['usersdetail', 'usersplumber']);
		$settingsCPD 								= $this->db->select('*')->from('settings_cpd')->get()->result_array();
		
		$pagedata['userdetails'] 					= $userdata1;		

		$rollingavg 	= $this->getRollingAverage();
		$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));
		$pagedata['rollingavg']	 = $rollingavg;

		$pagedata['cpd_mode'] 	=	$this->settings['cpd_mode'];

		/* NEW CPD - 28/12/2022 */
		if($this->settings['cpd_mode'] =='1')
		{
			$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
		}

		/* NEW PSS - 11/12/2025 ---strat */
		$pagedata['prof_rewards'] 	= $this->Global_performance_Model->getProfessionalStandings('all');

		/* NEW PSS - 11/12/2025 ---end */

		/* NEW DESIGN - 26/10/2023 */
		$pagedata['user_id'] = $id;
		$pagedata['userdata'] 	= $userdata;
		$pagedata['provinces'] 	= $this->Managearea_Model->getListProvince('all');
		$pagedata['audits'] = $this->Auditor_Model->getAuditStatementReport(['plumberid' => $id]);		
		$pagedata['coc'] = $this->Coc_Model->getCOCList('all',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['4','5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

		$pagedata['coc_unlog'] = $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

		$pagedata['coc_log'] = $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['2'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
        //   print_r($pagedata['coc_unlog']);
		//   print_r($pagedata['coc_log']);exit();

		$this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

		$pagedata['allcpdpoints'] =  $this->Plumber_Model->performancestatus('all', ['auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ] ); 
		$pagedata['myprovinceperformancestatus'] = $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all']);	
		$pagedata['meprovinceperformancestatus'] = $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all','userid'=>$id]);
		//$pagedata['myregionperformancestatus']     = $this->userperformancestatus(['overall' => '1', 'limit' => '3','province' => $userdata['province'],'type'=>'all']);
		$pagedata['myregionperformancestatus']     =  $this->Plumber_Model->professionalstatus('all', ['overall' => '1', 'limit' => '3', 'province'=> $userdata['province']]);
		$pagedata['messages']  = $this->Communication_Model->getAdminNotificationList('all',['plumberid'=>$id]);

		$overall = $this->userperformancescore();

		/** created for new cpd graph 11-12-2025 */
		$cpdScore					= $userdata1['cpd_score']; // new cpd score 11-12-2025
		$pagedata['cpd_graph']      = $this->getcpdgraph(['cpd_score' => $overall['cpd_weight_score'],'rewards'=> $pagedata['rewards'],'cpd_level' => $overall['cpd_level']]);


       $pagedata['overallScore'] = $overall['overallScore'];
	   $pagedata['pss_level']   =  $overall['psslevel'] ?? 'blue';
		$pagedata['pss_colors']     = $this->config->item('pss_colors');


	   $pagedata['bonusScore'] = $overall['bonus_score'];

	   $pagedata['field_performance_score'] = $overall['field_performance_score'];
	   $pagedata['fps_level']   			= $overall['fps_level'];
	   $pagedata['fps_colors']     			= $this->config->item('fps_colors');

	   $pagedata['levels'] = $this->FieldPerformanceLevels_model->getLevels();

    


		$data['plugins']			= ['echarts', 'knob', 'zingchart','cpd','select2'];
		$data['content'] 			= $this->load->view($this->rootDir.'plumber/dashboard/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout($data);

	}

	public function message()
	{
		$post 	= $this->input->post();
		$result = $this->Communication_Model->getAdminNotificationList('row',['plumberid' => $post['plumberid'],'id' => $post['id']]);

		$response=[];
		if(!empty($result))
		{
			$response['resultData'] = $result;
			$subject_data = (!empty($result['subject_data']) ? unserialize($result['subject_data']):'');
            $body_data = (!empty($result['body_data']) ? unserialize($result['body_data']):'');
            //$email_subject = $result['subject'];
            $msg_subject = str_replace('{cocno}', '{Number}', $result['subject']);
            $msg_body = $result['msg_body'];
            
            $response['subject']    = !empty($subject_data) ? str_replace(array_keys($subject_data), array_values($subject_data), $msg_subject):$msg_subject;
            $response['body']       = !empty($body_data) ? str_replace(array_keys($body_data), array_values($body_data), $msg_body):$msg_body;
		}

		echo json_encode($response);
		exit;		
	}

	public function action()
	{
		$post 	= $this->input->post();
		$result = $this->Communication_Model->admin_notification_action($post);
		echo 1;
		exit;		
	}

}

