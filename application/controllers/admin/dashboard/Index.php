<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
    	// Dashboard
		//[23-11-2026 perf] the plumber and COC counts below come from 3 grouped queries instead of 33 separate ones (same filters, same numbers)
		$plumberstats = $this->Plumber_Model->getDashboardStats();
		foreach (['totalplumber','statusactive','statussuspended','statusexpired','statusexpired10years','statusresigned','statusdeceased','statuspendingsubmitted','statuspendingnonsubmitted',/*[23-11-2026 unused in view] 'statuspending','statuscpdsuspend',*/'designationl','designationtap','designationtop','designationlp','designationqp','designationmp','racial1','racial2','racial3','racial4','genderm','genderf'] as $statkey) {
			$pagedata[$statkey] = isset($plumberstats[$statkey]) ? $plumberstats[$statkey] : 0;
		}

		$cocstats = $this->Coc_Model->getDashboardCocStats(date('Y-m-d', strtotime('-365 days')), date('Y-m-d'));
		foreach (['totalcoc','totalelectroniccoc','totalpapercoc','totallogged','totalreseller','totalaudit','noauditbooked','inprogress','refixoutstanding','totalcoc_annual','totallogged_annual','totalaudit_annual'] as $statkey) {
			$pagedata[$statkey] = isset($cocstats[$statkey]) ? $cocstats[$statkey] : 0;
		}

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalplumber'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2']], ['users', 'usersplumber']);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statusactive'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['1','7','8']], ['users', 'usersdetail', 'usersplumber']);/*08/10/2024*/
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statussuspended'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['6']], ['users', 'usersdetail', 'usersplumber']);
    	// $pagedata['statusexpired'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['3']], ['users', 'usersdetail', 'usersplumber']);/*09/10/2024*/
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statusexpired'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['3'],'expiredtype' => 'lt10'], ['users', 'usersdetail', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statusexpired10years'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['3'],'expiredtype' => 'gte10'], ['users', 'usersdetail', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statusresigned'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['5']], ['users', 'usersdetail', 'usersplumber']);/*09/10/2024*/
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statusdeceased'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['4']], ['users', 'usersdetail', 'usersplumber']);/*09/10/2024*/
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statuspendingsubmitted'] 	= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['0'],'formstatus'=>['1']], ['users', 'usersdetail', 'usersplumber']);/*09/10/2024*/
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statuspendingnonsubmitted'] 	= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['0'],'formstatus'=>['0']], ['users', 'usersdetail', 'usersplumber']);/*09/10/2024*/

        // print_r($pagedata['statuspendingnonsubmitted']);
        // exit();
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statuspending'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['0']], ['users', 'usersdetail', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['statuscpdsuspend'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'plumberstatus' => ['2']], ['users', 'usersdetail', 'usersplumber']);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['designationl'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'designation' => ['1']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['designationtap'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'designation' => ['2']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['designationtop'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'designation' => ['3']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['designationlp'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'designation' => ['4']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['designationqp'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'designation' => ['5']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['designationmp'] 		= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'designation' => ['6']], ['users', 'usersplumber']);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['racial1'] 			= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'racial' => ['2']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['racial2'] 			= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'racial' => ['3']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['racial3'] 			= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'racial' => ['1']], ['users', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['racial4'] 			= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'racial' => ['4']], ['users', 'usersplumber']);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['genderm'] 			= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'gender' => ['1']], ['users', 'usersdetail', 'usersplumber']);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['genderf'] 			= $this->Plumber_Model->getPlumberStats('count', ['type' => '3', 'approvalstatus' => ['0','1'], 'status' => ['1', '2'], 'gender' => ['2']], ['users', 'usersdetail', 'usersplumber']);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalcoc']			= $this->Coc_Model->getCOCList('count');
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalelectroniccoc']	= $this->Coc_Model->getCOCList('count', ['coctype' => ['1']]);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalpapercoc']		= $this->Coc_Model->getCOCList('count', ['coctype' => ['2']]);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totallogged']		= $this->Coc_Model->getCOCList('count', ['cocstatus' => ['2']]);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalreseller']		= $this->Coc_Model->getCOCList('count', ['cocstatus' => ['3']]);
		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalaudit']			= $this->Coc_Model->getCOCList('count', ['noaudit' => '1']);


		//[23-11-2026 perf - replaced by grouped queries] $pagedata['noauditbooked'] = $this->Coc_Model->getCOCList('count', [
		//[23-11-2026 perf - replaced by grouped queries] 'auditstatusgraph' => ['2']
		//[23-11-2026 perf - replaced by grouped queries] ], []);


		//[23-11-2026 perf - replaced by grouped queries] $pagedata['inprogress'] = $this->Coc_Model->getCOCList('count', [
		//[23-11-2026 perf - replaced by grouped queries] 'auditstatusgraph' => ['6', '7']
		//[23-11-2026 perf - replaced by grouped queries] ], []);


		//[23-11-2026 perf - replaced by grouped queries] $pagedata['refixoutstanding'] = $this->Coc_Model->getCOCList('count', [
		//[23-11-2026 perf - replaced by grouped queries] 'auditstatusgraph' => ['3', '5']
		//[23-11-2026 perf - replaced by grouped queries] ], []);


    	// $startdate = date('Y-01-01');
    	// $enddate   = date('Y-12-31');
		//[23-11-2026 perf - replaced by grouped queries] $startdate = date('Y-m-d', strtotime('-365 days'));
		//[23-11-2026 perf - replaced by grouped queries] $enddate   = date('Y-m-d');

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalcoc_annual'] = $this->Coc_Model->getCOCList('count', [
		//[23-11-2026 perf - replaced by grouped queries] 'startdate' => $startdate,
		//[23-11-2026 perf - replaced by grouped queries] 'enddate'   => $enddate
		//[23-11-2026 perf - replaced by grouped queries] ]);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totallogged_annual'] = $this->Coc_Model->getCOCList('count', [
		//[23-11-2026 perf - replaced by grouped queries] 'cocstatus' => ['2'],
		//[23-11-2026 perf - replaced by grouped queries] 'startdate' => $startdate,
		//[23-11-2026 perf - replaced by grouped queries] 'enddate'   => $enddate
		//[23-11-2026 perf - replaced by grouped queries] ]);

		//[23-11-2026 perf - replaced by grouped queries] $pagedata['totalaudit_annual'] = $this->Coc_Model->getCOCList('count', [
		//[23-11-2026 perf - replaced by grouped queries] 'noaudit'   => '1',
		//[23-11-2026 perf - replaced by grouped queries] 'startdate' => $startdate,
		//[23-11-2026 perf - replaced by grouped queries] 'enddate'   => $enddate
		//[23-11-2026 perf - replaced by grouped queries] ]);

    	$pagedata['history']			= $this->Auditor_Model->getReviewHistoryCount();

    	$sixmonthgraph = [];
    	/*for($i = 0; $i <= 5; $i++){
    		$sixmonthgraph[] = [
    			'month' => date('F', strtotime('-'.$i.' months')), 
    			'electronic' => $this->Coc_Model->getCOCList('count', ['nococstatus' => ['1'], 'coctype' => ['1'], 'monthArray' => date('Y-m', strtotime('-'.$i.' months')), 'monthrange' => '1'], ['invoice']),
    			'paper' => $this->Coc_Model->getCOCList('count', ['nococstatus' => ['1'], 'coctype' => ['2'], 'monthArray' => date('Y-m', strtotime('-'.$i.' months')), 'monthrange' => '1'], ['invoice'])
    		];
    	}*/
		$salesmonths = $this->Coc_Model->SalesReportMonths(); //[23-11-2026 perf] one query instead of 12 SalesReport() calls
    	$dateStr = strtotime(date('Y-m-01'));
    	for($i = 0; $i <= 5; $i++){

    		$dateFlag = date("Y-m", strtotime(" -$i month", $dateStr));
    		$monthStr = explode('-', $dateFlag);
    		$datearray[] = $dateFlag;
    		/*if (($i == 0 && $dateFlag == '2021-03') || ($i > 0 && $dateFlag != '2021-03')) {
    			$Yearmonth 	= $dateFlag;
    			$month 		= explode('-', $Yearmonth);
    		}else{
    			$Yearmonth 	= date('Y').'-02';
    			$month 		= explode('-', $Yearmonth);
    		}*/
			//[23-11-2026 perf - replaced by grouped queries] $elec = $this->Coc_Model->SalesReport(['coctype' => '1', 'monthArray' => $dateFlag]);
			//[23-11-2026 perf - replaced by grouped queries] $paper = $this->Coc_Model->SalesReport(['coctype' => '2', 'monthArray' => $dateFlag]);
			$monthNo = (int) $monthStr[1];
			$elec  = isset($salesmonths['1'][$monthNo]) ? ['Sales' => $salesmonths['1'][$monthNo]] : [];
			$paper = isset($salesmonths['2'][$monthNo]) ? ['Sales' => $salesmonths['2'][$monthNo]] : [];

    		$sixmonthgraph[] = [
    			'month' 		=> date("F", mktime(0, 0, 0, $monthStr[1], 10)), 
    			'electronic' 	=> isset($elec['Sales']) ? $elec['Sales'] : '0',
    			'paper' 		=> isset($paper['Sales']) ? $paper['Sales'] : '0',
    		];
    	}
    	// echo $dateStr."<br>";
    	// echo "<pre>";print_r($datearray);die;
    	$pagedata['sixmonthgraph']	= array_reverse($sixmonthgraph);

    	// $pagedata['auditorStats'] = $this->Auditor_Model->getAuditorStatsLast3Months();


    	$data['plugins'] = ['knob', 'echarts', 'datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'inputmask'];
    	$data['content'] = $this->load->view('admin/dashboard/index', $pagedata, true);
    	$this->layout2($data);
    }

    // public function index()
    // {
    //     // --- STEP 1: Consolidate User Statistics ---
    //     // Instead of 20+ individual calls to getPlumberStats, we call our new optimized method once.
    //     $stats = $this->Plumber_Model->getConsolidatedDashboardStats();

    //     // Map the results back to the original variables for the view
    //     $pagedata['totalplumber']               = $stats['total_plumber'];
    //     $pagedata['statusactive']               = $stats['statusactive'];
    //     $pagedata['statussuspended']            = $stats['statussuspended'];
    //     $pagedata['statusexpired']              = $stats['statusexpired'];
    //     $pagedata['statusresigned']             = $stats['statusresigned'];
    //     $pagedata['statusdeceased']             = $stats['statusdeceased'];
    //     $pagedata['statuspendingsubmitted']     = $stats['statuspendingsubmitted'];
    //     $pagedata['statuspendingnonsubmitted']  = $stats['statuspendingnonsubmitted'];
    //     $pagedata['statuspending']              = $stats['statuspending'];
    //     $pagedata['statuscpdsuspend']           = $stats['statuscpdsuspend'];

    //     $pagedata['designationl']               = $stats['designationl'];
    //     $pagedata['designationtap']             = $stats['designationtap'];
    //     $pagedata['designationtop']             = $stats['designationtop'];
    //     $pagedata['designationlp']              = $stats['designationlp'];
    //     $pagedata['designationqp']              = $stats['designationqp'];
    //     $pagedata['designationmp']              = $stats['designationmp'];

    //     $pagedata['racial1']                    = $stats['racial1'];
    //     $pagedata['racial2']                    = $stats['racial2'];
    //     $pagedata['racial3']                    = $stats['racial3'];
    //     $pagedata['racial4']                    = $stats['racial4'];

    //     $pagedata['genderm']                    = $stats['genderm'];
    //     $pagedata['genderf']                    = $stats['genderf'];

    //     // --- STEP 2: COC and Audit Summary ---
    //     // Note: Coc_Model->getCOCList could be similarly consolidated in the future
    //     $pagedata['totalcoc']                   = $this->Coc_Model->getCOCList('count');
    //     $pagedata['totalelectroniccoc']         = $this->Coc_Model->getCOCList('count', ['coctype' => ['1']]);
    //     $pagedata['totalpapercoc']              = $this->Coc_Model->getCOCList('count', ['coctype' => ['2']]);
    //     $pagedata['totallogged']                = $this->Coc_Model->getCOCList('count', ['cocstatus' => ['2']]);
    //     $pagedata['totalreseller']              = $this->Coc_Model->getCOCList('count', ['cocstatus' => ['3']]);
    //     $pagedata['totalaudit']                 = $this->Coc_Model->getCOCList('count', ['noaudit' => '1']);

    //     $pagedata['noauditbooked'] = $this->Coc_Model->getCOCList('count', [
    //         'auditstatusgraph' => ['2']
    //     ], []);

    //     $pagedata['inprogress'] = $this->Coc_Model->getCOCList('count', [
    //         'auditstatusgraph' => ['6', '7']
    //     ], []);

    //     $pagedata['refixoutstanding'] = $this->Coc_Model->getCOCList('count', [
    //         'auditstatusgraph' => ['3', '5']
    //     ], []);

    //     // --- STEP 3: Annual Tracking ---
    //     $startdate = date('Y-m-d', strtotime('-365 days'));
    //     $enddate   = date('Y-m-d');

    //     $pagedata['totalcoc_annual'] = $this->Coc_Model->getCOCList('count', [
    //         'startdate' => $startdate,
    //         'enddate'   => $enddate
    //     ]);

    //     $pagedata['totallogged_annual'] = $this->Coc_Model->getCOCList('count', [
    //         'cocstatus' => ['2'],
    //         'startdate' => $startdate,
    //         'enddate'   => $enddate
    //     ]);

    //     $pagedata['totalaudit_annual'] = $this->Coc_Model->getCOCList('count', [
    //         'noaudit'   => '1',
    //         'startdate' => $startdate,
    //         'enddate'   => $enddate
    //     ]);

    //     $pagedata['history'] = $this->Auditor_Model->getReviewHistoryCount();

    //     // --- STEP 4: 6-Month Sales Graph ---
    //     $sixmonthgraph = [];
    //     $dateStr = strtotime(date('Y-m-01'));
    //     for ($i = 0; $i <= 5; $i++) {
    //         $dateFlag = date("Y-m", strtotime(" -$i month", $dateStr));
    //         $monthStr = explode('-', $dateFlag);

    //         $elec = $this->Coc_Model->SalesReport(['coctype' => '1', 'monthArray' => $dateFlag]);
    //         $paper = $this->Coc_Model->SalesReport(['coctype' => '2', 'monthArray' => $dateFlag]);

    //         $sixmonthgraph[] = [
    //             'month'         => date("F", mktime(0, 0, 0, $monthStr[1], 10)),
    //             'electronic'    => isset($elec['Sales']) ? $elec['Sales'] : '0',
    //             'paper'         => isset($paper['Sales']) ? $paper['Sales'] : '0',
    //         ];
    //     }
    //     $pagedata['sixmonthgraph'] = array_reverse($sixmonthgraph);

    //     // Standard view loading
    //     $data['plugins'] = ['knob', 'echarts', 'datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'inputmask'];
    //     $data['content'] = $this->load->view('admin/dashboard/index', $pagedata, true);
    //     $this->layout2($data);
    // }
    // public function index()
    // 	{
    // 		// Dashboard
    // 		$pagedata['title'] = 'Testing';

    // 		$data['plugins'] = ['knob', 'echarts', 'datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'inputmask'];


    // 		$data['content'] = $this->load->view('admin/dashboard/index', $pagedata, true);
    // 		$this->layout2($data);
    // 	}

    public function DTAuditorPerformance()
    {
        $post = $this->input->post();

        $totalcount = $this->Auditor_Model->getAuditorStatsLast3Months('count', $post);
        $data = $this->Auditor_Model->getAuditorStatsLast3Months('all', $post);

        $result = [];

        foreach ($data as $row) {

            $auditorName = trim($row['name'] . ' ' . $row['surname']);

            $result[] = [

                "auditor_name" => $auditorName,
                "audits_completed" => $row['audits_completed'],
                "audits_overdue" => $row['audits_overdue'],
                "audits_completed_no_findings" => $row['audits_completed_no_findings'],
                "audits_cancelled" => $row['audits_cancelled'],
                "avg_days_completion" => ($row['avg_days_completion'] ? round($row['avg_days_completion']) : 0)

            ];
        }

        echo json_encode([
            "draw" => intval($post['draw']),
            "recordsTotal" => $totalcount,
            "recordsFiltered" => $totalcount,
            "data" => $result
        ]);
    }
}
