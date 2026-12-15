<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Index extends CC_Controller

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('professionalbonus_model');

		$this->load->model('Global_performance_Model');

		$this->load->model('FieldPerformanceLevels_model');

		$this->load->model('Auditor_Model');

		$this->load->model('achievements_model');

		$this->load->model('Mycpd_Model');

		$this->load->model('Systemsettings_Model');
	}


	public function index()
	{
		
		$pagedata['prof_rewards'] 	= $this->Global_performance_Model->getProfessionalStandings('all');

		$currentUser = $this->getUserID();

		$overall = $this->userperformancescore();


		$pagedata['overallScore'] = $overall['overallScore'];

		$pagedata['overall'] = $overall;
		
		$pagedata['pss_colors']     = $this->config->item('pss_colors');

		$pagedata['levels'] = $this->FieldPerformanceLevels_model->getLevels();		

		//added on 23-12-2025 for preformance report
		$pagedata['reports'] = $this->Plumber_Model->getperformanceReport('all',['plumber_id' => $currentUser]);

		/** new dahboard design 09-04-2026 */
		$pagedata['headertitle'] 			= 'Professional Standing Status Page';
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();


		$data['plugins'] = ['datatables', 'dattablesresponsive', 'sweetalert', 'validation', 'knob', 'rating'];

		$data['content'] = $this->load->view('plumbers/plumber/professionalstandingstatus/index', $pagedata, true);

		$this->layout($data);
	}

	// public function DTpssstaments()
	// {

	// 	$post 			= $this->input->post();

	// 	$userid 		= $this->getUserID();

	// 	$totalcount 	=  $this->Plumber_Model->getperformanceReport('count',['plumber_id' => $userid]+$post);
	// 	$results 		= $this->Plumber_Model->getperformanceReport('all',['plumber_id' => $userid]+$post);


	// 	$totalrecord 	= [];

	// 	if($totalcount > 0){	

	// 		foreach ($results as $result) {

	// 			$action = '';

	// 			// View Report Button
	// 			$action .= '<a href="' . base_url() . 'plumber/professionalstandingstatus/index/viewReport/' . $result['id'] . '" 
	// 							target="_blank" 
	// 							class="btn btn-success rounded btn-sm">
	// 							View Report
	// 						</a>';

	// 			// View HTML Button
	// 			// $action .= '<a href="' . base_url() . 'plumber/professionalstandingstatus/index/viewHtml/' . $result['id'] . '" 
	// 			// 				target="_blank" 
	// 			// 				style="margin-left:10px;">
	// 			// 				<svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
	// 			// 					<path d="M2 2L11 9.5L2 17" stroke="#10B2EE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
	// 			// 				</svg>
	// 			// 			</a>';

	// 			$totalrecord[] = [
	// 				'month'  => !empty($result['report_month']) ? date('F Y', strtotime($result['report_month'])) : '-',
	// 				'fps'    => $result['fps_score'].'%' ?? '0',
	// 				'cpd'    => $result['cpd_score'].'%' ?? '0',
	// 				'bonus'  => $result['bonus_score'].'%' ?? '0',
	// 				'action' => $action // include action here if needed in table
	// 			];
	// 		}

	// 	}

		

	// 	$json = array(

	// 		"draw"            => intval($post['draw']),   

	// 		"recordsTotal"    => $totalcount,  

	// 		"recordsFiltered" => $totalcount,

	// 		"data"            => $totalrecord

	// 	);



	// 	echo json_encode($json);

	// }

	public function DTpssstaments()
	{

		$post 			= $this->input->post();

		$userid 		= $this->getUserID();

		$totalcount 	=  $this->Plumber_Model->getperformanceCertificate('count',['plumber_id' => $userid]+$post);
		$results 		= $this->Plumber_Model->getperformanceCertificate('all',['plumber_id' => $userid]+$post);


		$totalrecord 	= [];

		if($totalcount > 0){	

			foreach ($results as $result) {

				$action = '';

				// View Report Button
				$action .= '<a href="' . base_url() . 'plumber/professionalstandingstatus/index/viewCertificate/' . $result['id'] . '" 
								target="_blank" 
								class="btn btn-success rounded btn-sm">
								View Report
							</a>';

				// View HTML Button
				// $action .= '<a href="' . base_url() . 'plumber/professionalstandingstatus/index/viewHtml/' . $result['id'] . '" 
				// 				target="_blank" 
				// 				style="margin-left:10px;">
				// 				<svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
				// 					<path d="M2 2L11 9.5L2 17" stroke="#10B2EE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
				// 				</svg>
				// 			</a>';

				$totalrecord[] = [
					'month'  => !empty($result['month']) ? date('F Y', strtotime($result['month'])) : '-',
					//'fps'    => $result['fps_score'].'%' ?? '0',
					//'cpd'    => $result['cpd_score'].'%' ?? '0',
					//'bonus'  => $result['bonus_score'].'%' ?? '0',
					'action' => $action // include action here if needed in table
				];
			}

		}

		

		$json = array(

			"draw"            => intval($post['draw']),   

			"recordsTotal"    => $totalcount,  

			"recordsFiltered" => $totalcount,

			"data"            => $totalrecord

		);



		echo json_encode($json);

	}


	public function viewCertificate($id)
	{
		$currentUser = $this->getUserID();

		$report = $this->Plumber_Model->getperformanceCertificate('row', ['plumber_id' => $currentUser,'id' => $id]);
		if(empty($report)) {
			show_404();
			return;
		}

		$file = FCPATH . $report['file_path'];

		if(!file_exists($file)) {
			show_404();
			return;
		}

		header("Content-Type: application/pdf");
		header("Content-Disposition: inline; filename=\"" . basename($file) . "\"");
		header("Content-Length: " . filesize($file));

		readfile($file);
		exit;
	}

	/** added on 23-12-2025 for view performance report */
	public function viewReport($id)
	{
		$currentUser = $this->getUserID();

		$report = $this->Plumber_Model->getperformanceReport('row', ['plumber_id' => $currentUser,'id' => $id]);
		if(empty($report)) {
			show_404();
			return;
		}

		$file = FCPATH . $report['file_path'];

		if(!file_exists($file)) {
			show_404();
			return;
		}

		header("Content-Type: application/pdf");
		header("Content-Disposition: inline; filename=\"" . basename($file) . "\"");
		header("Content-Length: " . filesize($file));

		readfile($file);
		exit;
	}

	public function viewHtml($id)
	{

		$this->load->library('phpqrcode/qrlib');

		$userid = $this->getUserID();

		$userdata = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
		$userdata1 = $this->getUserDetails($userid);

		if(empty($userdata)) {
			return false;
		}

		//Fetch performance scores
		$overall = $this->userperformancescore($userid);
		// print_r($overall);exit();

		if (empty($overall)) {
			return false;
		}
		$rollingMonth = $this->getRollingAverage();
		$startdate = date('Y-m-d', strtotime("-{$rollingMonth} months"));
		$enddate   = date('Y-m-d');

		$menationalperformancestatus = $this->Plumber_Model->professionalstatus('all', ['overall'=> 'overall','plumber_id'=>$userid]);
		$meprovinceperformancestatus = $this->Plumber_Model->professionalstatus('all', ['province'=> $userdata1['province'],'plumber_id'=>$userid]);

		/** qr for badge 27-03-2026*/

		$verifybadgeUrl = "https://pirb.co.za/verifybadge?id=" . $userid;
		//$verifybadgeUrl = "https://www.staging.audit-it.co.za/common/cron/verifyBadge?id=" . $userid;

		$badgeqrDir = FCPATH . 'assets/performance_reports/qr/badge_qr/';

		if (!file_exists($badgeqrDir)) {
			mkdir($badgeqrDir, 0775, true);
		}
		
		$badgeqrpath = 'assets/performance_reports/qr/badge_qr/' . $userid . '.png';
		$badgeqrFullPath = FCPATH . $badgeqrpath;

		QRcode::png($verifybadgeUrl, $badgeqrFullPath, QR_ECLEVEL_H, 6);

		/** qr for badge 27-03-2026*/

		
		/** 16-02-2026 generate unique id for QR Code */



		$reportId = bin2hex(random_bytes(16)); // 32-char secure token

		//$verifyUrl = "https://localhost/common/cron/verifyreport?id=" . $reportId;
		$verifyUrl = base_url() . "/common/cron/verifyReport?id=" . $reportId;

			
		$qrDir = FCPATH . 'assets/performance_reports/qr/';
		if (!file_exists($qrDir)) {
			mkdir($qrDir, 0775, true);
		}

		$qrpath = 'assets/performance_reports/qr/qr_' . $reportId . '.png';
		$qrFullPath = FCPATH . $qrpath;


		QRcode::png($verifyUrl, $qrFullPath, QR_ECLEVEL_H, 6);

		/** QR end */

		$pagedata['fps_levels']     	= $this->FieldPerformanceLevels_model->getLevels();		
		$pagedata['cpd_rewards'] 		= $this->Cpdtypesetup_Model->getRewardList('all');
		$pagedata['pss_levels'] 		= $this->Global_performance_Model->getProfessionalStandings('all');
		$pagedata['pss_colors']     	= $this->config->item('pss_colors');
		$pagedata['rollingavg'] 		= $rollingMonth;
		$pagedata['audits'] 			= $this->Auditor_Model->getAuditStatementReport(['plumberid' => $userid,'startdate' =>$startdate,'enddate' => $enddate]);
		$pagedata['history']			= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $userid,'startdate' =>$startdate,'enddate' => $enddate]);
		$pagedata['pss_achivements']    = $this->achievements_model->getData('all',[],'asc');
		$pagedata['unlocked'] 			= $this->professionalbonus_model->getUserUnlockedAchievements($userid);
		$pagedata['cpd_results'] 	    = $this->Mycpd_Model->getQueueList('all', ['user_id' => [$userid],'rollavg_month' => $rollingMonth,'pagestatus' => '1','order' => [['column' => '3', 'dir' => 'desc']]]);
		$pagedata['fps_statements']     = $this->Auditor_Model->get_statements_by_plumber($userid,$rollingMonth);
		$pagedata['nonlogcoc']			= $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['5'],'startdate' =>$startdate,'enddate' => $enddate]);
		$pagedata['logcoc']			    = $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['2'],'startdate' =>$startdate,'enddate' => $enddate]);
		//'coc_status' => ['2','4','5','7']
		$pagedata['coc_statements'] 	= $this->Coc_Model->getCOCList('all', ['user_id' => $userid, 'coc_status' => ['2','5'],'startdate' =>$startdate,'enddate' => $enddate,'page' => 'plumberscocstatement','order' => [['column' => '0', 'dir' => 'desc']]], ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);
		$pagedata['settings']	 		= $this->Systemsettings_Model->getList('row');
		$pagedata['region_performance'] = $meprovinceperformancestatus['rank']['regional'];
		$pagedata['national_performance'] = $menationalperformancestatus['rank']['national'];
		$pagedata['overview_template']  = $this->generalOverviewtemplate($userid);


		$pagedata['userdata'] = $userdata;
		$pagedata['overall'] = $overall;
		$pagedata['issued_date'] = date('F Y');
		$pagedata['reissued_date'] = date('F Y', strtotime('+1 month'));
		$pagedata['qr_image']  		= $qrpath;
		$pagedata['report_id'] 		= $reportId;
		$pagedata['badge_qr']		= $badgeqrpath;


		
		$html = $this->load->view('pdf/performancereport', $pagedata, true);

		echo $html;

	}



	

}
