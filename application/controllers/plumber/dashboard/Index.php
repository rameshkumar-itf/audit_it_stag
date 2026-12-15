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
		$this->load->model('Rates_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('Cpdtypesetup_Model');
		

	}

	// public function index()
	// {

	// 	$id 										= $this->getUserID();

	// 	$userdata 									= $this->getUserDetails();

	// 	$userdata1									= $this->Plumber_Model->getList('row', ['id' => $id], ['users','usersdetail', 'usersplumber']);

	// 	$settingsCPD 								= $this->db->select('*')->from('settings_cpd')->get()->result_array();



	// 	$developmental 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

	// 	$individual 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

	// 	$workbased 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		

	// 	$developmental 	= (count($developmental) > 0) ? array_sum(array_column($developmental, 'points')) : 0; 

	// 	$individual 	= (count($individual) > 0) ? array_sum(array_column($individual, 'points')) : 0;  

	// 	$workbased 		= (count($workbased) > 0) ? array_sum(array_column($workbased, 'points')) : 0; 

	// 	$totalcpd 		= $developmental+$individual+$workbased;



	// 	$developmental1 		= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

	// 	$individual1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

	// 	$workbased1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		

	// 	$developmental1 	= (count($developmental1) > 0) ? array_sum(array_column($developmental1, 'points')) : 0; 

	// 	$individual1 		= (count($individual1) > 0) ? array_sum(array_column($individual1, 'points')) : 0;  

	// 	$workbased1 		= (count($workbased1) > 0) ? array_sum(array_column($workbased1, 'points')) : 0; 

	// 	$totalcpd1 			= $developmental1+$individual1+$workbased1;

		

	// 	$designationDB 	= $this->config->item('designation2')[$userdata['designation']];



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

		

	// 	// $pagedata['mycpd'] 							= $this->userperformancestatus(['performancestatus' => '1', 'auditorstatement' => '1']);

	// 	$pagedata['userdetails'] 					= $userdata1;

	// 	$pagedata['mycpd'] 							= $totalcpd;

	// 	$pagedata['mycpd_previous'] 				= $totalcpd1;

	// 	$pagedata['totalcpdDB'] 					= $totalcpdDB;	

	// 	// $pagedata['nonlogcoc']						= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

	// 	$adminstock 								= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $id]);

	// 	$pagedata['adminstock']						= array_sum(array_column($adminstock, 'quantity'));

	// 	$coccount									= $this->Coc_Model->COCcount(['user_id' => $id]);

	// 	$pagedata['coccount']						= (isset($coccount) ? $coccount['count']:'');//$coccount['count'];

		

	// 	$history									= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);

	// 	$pagedata['auditcoc'] 						= $history['total'];

	// 	$pagedata['auditrefixincomplete'] 			= $history['refixincomplete'];

	// 	$auditorratio								= $this->Auditor_Model->getAuditorRatio('row', ['userid' => $id]);

	// 	$pagedata['auditorratio']					= ($auditorratio) ? $auditorratio['audit'].'%' : '0%';

		

	// 	$pagedata['performancestatus'] 				= $this->userperformancestatus();

	// 	$pagedata['overallperformancestatus'] 		= $this->userperformancestatus(['overall' => '1']);

	// 	$pagedata['overallperformancestatuslimit'] 	= $this->userperformancestatus(['overall' => '1', 'limit' => '3']);

	// 	$pagedata['provinceperformancestatus'] 		= $this->userperformancestatus(['province' => $userdata['province']]);

	// 	$pagedata['provinceperformancestatuslimit'] = $this->userperformancestatus(['province' => $userdata['province'], 'limit' => '3']);

	// 	$userdatacoc_count			= $this->Coc_Model->COCcount(['user_id' => $id]);

	// 	$pagedata['coc_count']		= $userdatacoc_count;


	// 	$pagedata['settings']						= $this->Systemsettings_Model->getList('row');
	// 	$pagedata['coctype']		= $this->config->item('coctype');
	// 	$pagedata['cocpaperwork']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
	// 	$pagedata['cocelectronic']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
	// 	$pagedata['postage']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
	// 	$pagedata['couriour']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
	// 	$pagedata['collectedbypirb'] = $this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
	// 	$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $id]);
	// 	$pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));
	// 	$pagedata['first_electronic'] = $this->Coc_Ordermodel->getFirstElectronicPurchaseDate($id);
	// 	$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($id);

	// 	$pagedata['deliverycard']	= $this->config->item('purchasecocdelivery');
	// 	$pagedata['logcoc']			= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4', '5']]);
	// 	$pagedata['nonlog']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['5']]);




	// 	$friends 									= $this->Friends_Model->getList('all', ['userid' => $id, 'fromto' => $id, 'status' => ['1'], 'limit' => '10']);

	// 	$friendsarray								= [];

	// 	if(count($friends) > 0){

	// 		foreach($friends as $friend){

	// 			$friendperformance = $this->userperformancestatus(['overall' => '1', 'userid' => $friend['userid']]);

	// 			$friendsarray[] =  $friend+['rank' => $friendperformance];

	// 		}

			

	// 		array_multisort(array_column($friendsarray, 'rank'), SORT_ASC, $friendsarray);

	// 	}

		

	// 	$pagedata['friends'] 						= $friendsarray;
	


	// 	$rollingavg 	= $this->getRollingAverage();
	// 	$pagedata['rollingavg'] = $rollingavg;

	// 	$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));



	// 	$pagedata['allplumberpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id, 'archive' => '0', 'date' => $date ] );

    //     // Existing code 

	// 	//$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id,  'auditorstatement' => 'auditorstatement', 'archive' => '0', 'date' => $date   ]  );	

	// 	// New code

	// 	$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id,'auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ]  );/* 08/12/2022 */

	// 	$pagedata['cpd_mode'] 	=	$this->settings['cpd_mode'];


	// 	/* NEW CPD - 28/12/2022 */
	// 	// if($this->settings['cpd_mode'] =='1')
	// 	{
	// 		$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
	// 	}
	// 	$pagedata['user_id'] 	= $id;
	// 	$pagedata['userdata'] 	= $userdata;
	// 	$pagedata['provinces'] 	= $this->Managearea_Model->getListProvince('all');
	// 	$pagedata['audits'] 	= $this->Auditor_Model->getAuditStatementReport(['plumberid' => $id]);		
	// 	// $pagedata['coc'] 		= $this->Coc_Model->getCOCList('all',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['4','5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

	// 	$pagedata['coc_unlog'] = $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

	// 	$pagedata['coc_log'] = $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['2'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

	// 	$this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

	// 	$pagedata['allcpdpoints'] =  $this->Plumber_Model->performancestatus('all', ['auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ] ); 
	// 	$pagedata['myprovinceperformancestatus'] = $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all']);		
	// 	//$pagedata['myregionperformancestatus']     = $this->userperformancestatus(['overall' => '1', 'limit' => '3','province' => $userdata['province'],'type'=>'all']);
	// 	$pagedata['myregionperformancestatus']     =  $this->Plumber_Model->professionalstatus('all', ['overall' => '1', 'limit' => '3', 'province'=> $userdata['province']]);

	// 	// $pagedata['messages']  = $this->Communication_Model->getAdminNotificationList('all',['plumberid'=>$id]);

	// 	$overall = $this->userperformancescore();

	// 	/** created for new cpd graph 11-12-2025 */
	// 	//$cpdScore					= $userdata1['cpd_score']; // new cpd score 11-12-2025
	// 	// $pagedata['cpd_graph']      = $this->getcpdgraph(['cpd_score' => $overall['cpd_weight_score'],'rewards'=> $pagedata['rewards'],'cpd_level' => $overall['cpd_level']]);

    //     // $pagedata['overallScore'] = $overall['overallScore'];
	// 	// $pagedata['pss_level']   =  $overall['psslevel'] ?? 'blue';


	// 	// $pagedata['field_performance_score'] 	= $overall['field_performance_score'];
	// 	// $pagedata['fps_level']   				= $overall['fps_level'];
	// 	// $pagedata['fps_colors']     			= $this->config->item('fps_colors');



	// 	// $pagedata['bonusScore'] = $overall['bonus_score'];


	// 	/** new dashboard chnages 30-03-2026*/
	// 	/** overall performance */
	// 	$overall = $this->userperformancescore();
	// 	$pagedata['overall']	= $overall; 

	// 	/* rewards & levels */
	// 	$pagedata['prof_rewards'] 	= $this->Global_performance_Model->getProfessionalStandings('all');
	// 	$pagedata['cpd_rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
	// 	$pagedata['fps_levels'] 	= $this->FieldPerformanceLevels_model->getLevels();

	// 	$pagedata['headertitle'] 	= 'Dashboard';
	// 	$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();


	// 	$pagedata['customview'] 	= $this->load->view('common/custom',  '', true);

		


	// 	$data['plugins']			= ['echarts', 'knob', 'zingchart','cpd','select2','datatables', 'datatablesresponsive', 'validation'];/* NEW CPD - 28/12/2022 */

	// 	$data['content'] 			= $this->load->view('plumbers/plumber/dashboard/index', (isset($pagedata) ? $pagedata : ''), true);	

	// 	$this->layout($data);

	// }
	

	/** New dashboard design */
	public function index()
	{

		$id 										= $this->getUserID();

		$userdata 									= $this->getUserDetails();

		$userdata1									= $this->Plumber_Model->getList('row', ['id' => $id], ['users','usersdetail', 'usersplumber']);

		//[21-11-2026 perf - unused in view] $settingsCPD 								= $this->db->select('*')->from('settings_cpd')->get()->result_array();



		//[21-11-2026 perf - unused in view] $developmental 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		//[21-11-2026 perf - unused in view] $individual 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

		//[21-11-2026 perf - unused in view] $workbased 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		

		//[21-11-2026 perf - unused in view] $developmental 	= (count($developmental) > 0) ? array_sum(array_column($developmental, 'points')) : 0; 

		//[21-11-2026 perf - unused in view] $individual 	= (count($individual) > 0) ? array_sum(array_column($individual, 'points')) : 0;  

		//[21-11-2026 perf - unused in view] $workbased 		= (count($workbased) > 0) ? array_sum(array_column($workbased, 'points')) : 0; 

		//[21-11-2026 perf - unused in view] $totalcpd 		= $developmental+$individual+$workbased;



		//[21-11-2026 perf - unused in view] $developmental1 		= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'developmental']);

		//[21-11-2026 perf - unused in view] $individual1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'individual']);

		//[21-11-2026 perf - unused in view] $workbased1 			= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $id, 'status' => ['1'], 'cpd_stream' => 'workbased']);

		

		//[21-11-2026 perf - unused in view] $developmental1 	= (count($developmental1) > 0) ? array_sum(array_column($developmental1, 'points')) : 0; 

		//[21-11-2026 perf - unused in view] $individual1 		= (count($individual1) > 0) ? array_sum(array_column($individual1, 'points')) : 0;  

		//[21-11-2026 perf - unused in view] $workbased1 		= (count($workbased1) > 0) ? array_sum(array_column($workbased1, 'points')) : 0; 

		//[21-11-2026 perf - unused in view] $totalcpd1 			= $developmental1+$individual1+$workbased1;

		

		//[21-11-2026 perf - unused in view] $designationDB 	= $this->config->item('designation2')[$userdata['designation']];



		//[21-11-2026 perf - unused in view] if ($designationDB == 'Learner Plumber') {

			//[21-11-2026 perf - unused in view] $designation = 'learner';

		//[21-11-2026 perf - unused in view] }elseif($designationDB == 'Technical Assistant Practitioner'){

			//[21-11-2026 perf - unused in view] $designation = 'assistant';

		//[21-11-2026 perf - unused in view] }elseif($designationDB == 'Technical Operator Practitioner'){

			//[21-11-2026 perf - unused in view] $designation = 'operating';

		//[21-11-2026 perf - unused in view] }elseif($designationDB == 'Licensed Plumber'){

			//[21-11-2026 perf - unused in view] $designation = 'licensed';

		//[21-11-2026 perf - unused in view] }elseif($designationDB == 'Registered Plumber'){ //Qualified Plumber

			//[21-11-2026 perf - unused in view] $designation = 'qualified';

		//[21-11-2026 perf - unused in view] }elseif($designationDB == 'Master Plumber'){

			//[21-11-2026 perf - unused in view] $designation = 'master';				

		//[21-11-2026 perf - unused in view] }

		//[21-11-2026 perf - unused in view] $totalcpdDB = array_sum(array_column($settingsCPD, $designation));

		

		// $pagedata['mycpd'] 							= $this->userperformancestatus(['performancestatus' => '1', 'auditorstatement' => '1']);

		$pagedata['userdetails'] 					= $userdata1;

		//[21-11-2026 perf - unused in view] $pagedata['mycpd'] 							= $totalcpd;

		//[21-11-2026 perf - unused in view] $pagedata['mycpd_previous'] 				= $totalcpd1;

		//[21-11-2026 perf - unused in view] $pagedata['totalcpdDB'] 					= $totalcpdDB;	

		// $pagedata['nonlogcoc']						= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

		//[21-11-2026 perf - unused in view] $adminstock 								= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $id]);

		//[21-11-2026 perf - unused in view] $pagedata['adminstock']						= array_sum(array_column($adminstock, 'quantity'));

		//[21-11-2026 perf - unused in view] $coccount									= $this->Coc_Model->COCcount(['user_id' => $id]);

		//[21-11-2026 perf - unused in view] $pagedata['coccount']						= (isset($coccount) ? $coccount['count']:'');//$coccount['count'];

		

		//[21-11-2026 perf - unused in view] $history									= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);

		//[21-11-2026 perf - unused in view] $pagedata['auditcoc'] 						= $history['total'];

		//[21-11-2026 perf - unused in view] $pagedata['auditrefixincomplete'] 			= $history['refixincomplete'];

		//[21-11-2026 perf - unused in view] $auditorratio								= $this->Auditor_Model->getAuditorRatio('row', ['userid' => $id]);

		//[21-11-2026 perf - unused in view] $pagedata['auditorratio']					= ($auditorratio) ? $auditorratio['audit'].'%' : '0%';

		

		//[21-11-2026 perf - unused in view] $pagedata['performancestatus'] 				= $this->userperformancestatus();

		//[21-11-2026 perf - unused in view] $pagedata['overallperformancestatus'] 		= $this->userperformancestatus(['overall' => '1']);

		//[21-11-2026 perf - unused in view] $pagedata['overallperformancestatuslimit'] 	= $this->userperformancestatus(['overall' => '1', 'limit' => '3']);

		//[21-11-2026 perf - unused in view] $pagedata['provinceperformancestatus'] 		= $this->userperformancestatus(['province' => $userdata['province']]);

		//[21-11-2026 perf - unused in view] $pagedata['provinceperformancestatuslimit'] = $this->userperformancestatus(['province' => $userdata['province'], 'limit' => '3']);

		$userdatacoc_count			= $this->Coc_Model->COCcount(['user_id' => $id]);

		$pagedata['coc_count']		= $userdatacoc_count;


		$pagedata['settings']						= $this->Systemsettings_Model->getList('row');
		$pagedata['coctype']		= $this->config->item('coctype');
		$pagedata['cocpaperwork']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
		$pagedata['cocelectronic']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
		$pagedata['postage']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
		$pagedata['couriour']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
		$pagedata['collectedbypirb'] = $this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $id]);
		$pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));
		$pagedata['first_electronic'] = $this->Coc_Ordermodel->getFirstElectronicPurchaseDate($id);
		$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($id);

		$pagedata['deliverycard']	= $this->config->item('purchasecocdelivery');
		$pagedata['logcoc']			= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4', '5']]);
		$pagedata['nonlog']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['5']]);




		//[21-11-2026 perf - unused in view] $friends 									= $this->Friends_Model->getList('all', ['userid' => $id, 'fromto' => $id, 'status' => ['1'], 'limit' => '10']);

		//[21-11-2026 perf - unused in view] $friendsarray								= [];

		//[21-11-2026 perf - unused in view] if(count($friends) > 0){

			//[21-11-2026 perf - unused in view] foreach($friends as $friend){

				//[21-11-2026 perf - unused in view] $friendperformance = $this->userperformancestatus(['overall' => '1', 'userid' => $friend['userid']]);

				//[21-11-2026 perf - unused in view] $friendsarray[] =  $friend+['rank' => $friendperformance];

			//[21-11-2026 perf - unused in view] }

			

			//[21-11-2026 perf - unused in view] array_multisort(array_column($friendsarray, 'rank'), SORT_ASC, $friendsarray);

		//[21-11-2026 perf - unused in view] }

		

		//[21-11-2026 perf - unused in view] $pagedata['friends'] 						= $friendsarray;
	


		$rollingavg 	= $this->getRollingAverage();
		$pagedata['rollingavg'] = $rollingavg;

		$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));



		//[21-11-2026 perf - unused in view] $pagedata['allplumberpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id, 'archive' => '0', 'date' => $date ] );

        // Existing code 

		//$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id,  'auditorstatement' => 'auditorstatement', 'archive' => '0', 'date' => $date   ]  );	

		// New code

		$pagedata['cpdpoints'] 	 		= $this->Plumber_Model->performancestatus('all', ['plumberid' => $id,'auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ]  );/* 08/12/2022 */

		$pagedata['cpd_mode'] 	=	$this->settings['cpd_mode'];


		/* NEW CPD - 28/12/2022 */
		// if($this->settings['cpd_mode'] =='1')
		{
			//[21-11-2026 perf - unused in view] $pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
		}
		$pagedata['user_id'] 	= $id;
		$pagedata['userdata'] 	= $userdata;
		$pagedata['provinces'] 	= $this->Managearea_Model->getListProvince('all');
		$pagedata['audits'] 	= $this->Auditor_Model->getAuditStatementReport(['plumberid' => $id]);		
		// $pagedata['coc'] 		= $this->Coc_Model->getCOCList('all',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['4','5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

		$pagedata['coc_unlog'] = $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

		$pagedata['coc_log'] = $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['2'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);

		//[21-11-2026 perf - unused in view] $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4','5']]);

		//[21-11-2026 perf - unused in view] $pagedata['allcpdpoints'] =  $this->Plumber_Model->performancestatus('all', ['auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ] ); 
		//[21-11-2026 perf - unused in view] $pagedata['myprovinceperformancestatus'] = $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all']);		
		$pagedata['myprovinceperformancestatus'] = ['rank' => 0, 'results' => []]; // placeholder - ranking block is commented out in the view (21-11-2026 perf)
		//$pagedata['myregionperformancestatus']     = $this->userperformancestatus(['overall' => '1', 'limit' => '3','province' => $userdata['province'],'type'=>'all']);
		$pagedata['myregionperformancestatus']     =  $this->Plumber_Model->professionalstatus('all', ['overall' => '1', 'limit' => '3', 'province'=> $userdata['province']]);

		// $pagedata['messages']  = $this->Communication_Model->getAdminNotificationList('all',['plumberid'=>$id]);

		//[21-11-2026 perf - unused in view] $overall = $this->userperformancescore();

		/** created for new cpd graph 11-12-2025 */
		//$cpdScore					= $userdata1['cpd_score']; // new cpd score 11-12-2025
		// $pagedata['cpd_graph']      = $this->getcpdgraph(['cpd_score' => $overall['cpd_weight_score'],'rewards'=> $pagedata['rewards'],'cpd_level' => $overall['cpd_level']]);

        // $pagedata['overallScore'] = $overall['overallScore'];
		// $pagedata['pss_level']   =  $overall['psslevel'] ?? 'blue';


		// $pagedata['field_performance_score'] 	= $overall['field_performance_score'];
		// $pagedata['fps_level']   				= $overall['fps_level'];
		// $pagedata['fps_colors']     			= $this->config->item('fps_colors');



		// $pagedata['bonusScore'] = $overall['bonus_score'];


		/** new dashboard chnages 30-03-2026*/
		/** overall performance */
		$overall = $this->userperformancescore();
		$pagedata['overall']	= $overall; 

		/* rewards & levels */
		$pagedata['prof_rewards'] 	= $this->Global_performance_Model->getProfessionalStandings('all');
		$pagedata['cpd_rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
		$pagedata['fps_levels'] 	= $this->FieldPerformanceLevels_model->getLevels();

		$pagedata['headertitle'] 	= 'Dashboard';
		// $pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();


		//[21-11-2026 perf - unused in view] $pagedata['customview'] 	= $this->load->view('common/custom',  '', true);

		


		//[21-11-2026 perf - unused in view] $data['plugins']			= ['echarts', 'knob', 'zingchart','cpd','select2','datatables', 'datatablesresponsive', 'validation'];/* NEW CPD - 28/12/2022 */
		$data['plugins']			= [/*'echarts', 'knob', 'zingchart',*/'cpd','select2','datatables', 'datatablesresponsive', 'validation'];/* 21-11-2026 perf - echarts, knob, zingchart unused in dashboard view */

		$data['content'] 			= $this->load->view('plumbers/plumber/dashboard/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout($data);

	}

	// public function index()
	// {

	// 	$id 							= $this->getUserID();
	// 	$userdata 						= $this->getUserDetails();
	// 	$userdata1						= $this->Plumber_Model->getList('row', ['id' => $id], ['users','usersdetail', 'usersplumber']);
	// 	$pagedata['userdetails'] 		= $userdata1;
	// 	$userdatacoc_count				= $this->Coc_Model->COCcount(['user_id' => $id]);
	// 	$pagedata['coc_count']			= $userdatacoc_count;
	// 	$pagedata['settings']			= $this->Systemsettings_Model->getList('row');
	// 	$pagedata['coctype']			= $this->config->item('coctype');
	// 	$pagedata['cocpaperwork']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
	// 	$pagedata['cocelectronic']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
	// 	$pagedata['postage']			= $this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
	// 	$pagedata['couriour']			= $this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
	// 	$pagedata['collectedbypirb'] 	= $this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
	// 	$orderquantity 					= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $id]);
	// 	$pagedata['userorderstock']		= array_sum(array_column($orderquantity, 'quantity'));
	// 	$pagedata['first_electronic'] 	= $this->Coc_Ordermodel->getFirstElectronicPurchaseDate($id);
	// 	$pagedata['reward']				= $this->Cpdtypesetup_Model->getRewardLevel($id);
	// 	$pagedata['deliverycard']		= $this->config->item('purchasecocdelivery');
	// 	$pagedata['logcoc']				= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['4', '5']]);
	// 	$pagedata['nonlog']				= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['5']]);
	// 	$rollingavg 					= $this->getRollingAverage();
	// 	$pagedata['rollingavg'] 		= $rollingavg;
	// 	$date							= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));
	// 	$pagedata['cpd_mode'] 			= $this->settings['cpd_mode'];

	// 	if($this->settings['cpd_mode'] =='1')
	// 	{
	// 		$pagedata['rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
	// 	}
	// 	$pagedata['user_id'] 						= $id;
	// 	$pagedata['userdata'] 						= $userdata;
	// 	$pagedata['provinces'] 						= $this->Managearea_Model->getListProvince('all');
	// 	$pagedata['audits'] 						= $this->Auditor_Model->getAuditStatementReport(['plumberid' => $id]);		
	// 	$pagedata['coc_unlog'] 						= $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
	// 	$pagedata['coc_log'] 						= $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['2'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3'],['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
	// 	$pagedata['allcpdpoints'] 					= $this->Plumber_Model->performancestatus('all', ['auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ] ); 
	// 	$pagedata['myprovinceperformancestatus'] 	= $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all']);		
	// 	$pagedata['myregionperformancestatus']     	= $this->Plumber_Model->professionalstatus('all', ['overall' => '1', 'limit' => '3', 'province'=> $userdata['province']]);

	// 	// $pagedata['messages']  = $this->Communication_Model->getAdminNotificationList('all',['plumberid'=>$id]);

	// 	/** new dashboard chnages 30-03-2026*/
	// 	/** overall performance */
	// 	$overall = $this->userperformancescore();
	// 	$pagedata['overall']	= $overall; 

	// 	/* rewards & levels */
	// 	$pagedata['prof_rewards'] 	= $this->Global_performance_Model->getProfessionalStandings('all');
	// 	$pagedata['cpd_rewards'] 	= $this->Cpdtypesetup_Model->getRewardList('all');
	// 	$pagedata['fps_levels'] 	= $this->FieldPerformanceLevels_model->getLevels();

	// 	$pagedata['headertitle'] 	= 'Dashboard';
	// 	$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();
	// 	// $pagedata['customview'] 	= $this->load->view('common/custom',  '', true);

	// 	$data['plugins']			= ['echarts', 'knob', 'zingchart','cpd','select2','datatables', 'datatablesresponsive', 'validation'];/* NEW CPD - 28/12/2022 */

	// 	$data['content'] 			= $this->load->view('plumbers/plumber/dashboard/index', (isset($pagedata) ? $pagedata : ''), true);	

	// 	$this->layout($data);

	// }



	/* For new dashboard design 03-04-2026*/
	public function getmessages()
	{
		$id = $this->getUserID();

		$messages = $this->Communication_Model->getAdminNotificationList(
			'all',
			['plumberid' => $id]
		);

		// always define response
		$data = [
			'status' => 1,
			'count'  => !empty($messages) ? count($messages) : 0,
			'html'   => $this->load->view('plumbers/template/messages',['messages' => $messages],true)
		];

		echo json_encode($data);
		exit;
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

	public function DTCocStatement()
	{
		
      	$id 		= $this->getUserID();
		$post 			= $this->input->post();

		// $totalcount 	= $this->Coc_Model->getCOCList('count',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['4','5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3']+$post,['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
		// $results 		= $this->Coc_Model->getCOCList('all',['user_id' => $id, 'coctype'=>['1'],'coc_status'=>['4','5'],'orderby'=>['column'=>'id','order'=>'desc'],'start'=>'0','length'=>'3']+$post,['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
		$totalcount 	= $this->Coc_Model->getCOCList('count', ['user_id' => $id,'coctype'=>['1'], 'coc_status' => ['4', '5']] + $post, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
		$results 		= $this->Coc_Model->getCOCList('all', ['user_id' => $id,'coctype'=>['1'], 'coc_status' => ['4', '5']] + $post,['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb']);
		$totalrecord 	= [];
		$pattern = '/^([^(]+)\s*\(([^)]+)\)/';

		if(count($results) > 0){
			$action = '';
			foreach($results as $result){
				// $status = isset($this->config->item('cocauditstatus')[$result['coc_status']]) ? $this->config->item('cocauditstatus')[$result['coc_status']] : '';
				$status = isset($this->config->item('cocstatus')[$result['coc_status']]) ? $this->config->item('cocstatus')[$result['coc_status']] : '';

				$coctype = isset($this->config->item('coctype')[$result['type']]) ? $this->config->item('coctype')[$result['type']] : '';

				$string = "Non-Logged Allocated (Customer)";

				$status1 = $status2 = '';
				if (preg_match($pattern, $status, $matches)) {
					$status1 = trim($matches[1]);
					$status2 = trim($matches[2]);
				} 	
				$action = '<a href="' . base_url() . 'plumber/cocstatement/index/action/' . $result['id'] . '" 
                    class="btn btn-brown btn-sm" 
                    title="Edit">Log COC</a>';		

				$status_string = ((!empty($status1)) && (!empty($status2))) ? ($status1 . '<span>' . $status2 . '</span>') : $status;

				$expiry_result = $this->coc_expiry_date($result['coc_status'], $result['allocation_date']);
				$expirydate = $expiry_result['expirydate'];
				$expirydate_raw = $expiry_result['expirydate_raw'];

			
                			
				$totalrecord[] = 	[
					'cocno' 			=> 	$result['id'],
					'cocstatus' 		=> 	$status_string,
					'coctype' 			=> 	$coctype,
    				'allocation' 		=> 	isset($result['allocation_date']) && $result['allocation_date']!='1970-01-01' ? date('d/m/Y', strtotime($result['allocation_date'])) : '',
					'expiration'		=>  $expirydate,
					'action'			=> 	'
					<div class="table-action">
					'.$action.'
					</div>
					'
				];
			}
		}
		//echo"1";die;
		$json = array(
			"draw"            => intval($post['draw']),   
			"recordsTotal"    => intval($totalcount),  
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord

		);

		echo json_encode($json);
	}

}

