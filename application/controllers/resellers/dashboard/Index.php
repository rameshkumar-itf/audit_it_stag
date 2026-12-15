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

		$this->load->model('Resellers_allocatecoc_Model');

	}

	

	public function index()

	{

		$coc_purchase = $coc_allocated = $purchaseArray = $purchaseArray_Result = $allocateArray = $allocateArray_Result = array();

		$user_id 						= 	$this->getUserID();

		$userdata 						= 	$this->getUserDetails();

		$post['allocated_id']			= 	$user_id;

		$pagedata['cocstock'] 			= 	$this->Coc_Model->getCOCList('count',$post);



		/* 27-11-2026: replaced by the history block below
		$post['monthrange']				= 	'6';		

		for($i = 1; $i <= 6; $i++){

			$post['monthArray']			= 	date('Y-m', strtotime('-'.$i.' months'));

			$cochistory 				= 	$this->Coc_Model->getCOCList('all',$post, ['reseller', 'invoice']);



			foreach ($cochistory as $key => $value) {			

				if($value['user_id'] 		== 	$user_id){

			   		$purchaseArray[] 		= 	!empty($value['purchased_at']) ? date("m", strtotime($value['purchased_at'])) : '-';

			   	}

			   	if($value['allocatedby'] 	== 	$user_id){

			   		$allocateArray[] 		= 	!empty($value['purchased_at']) ? date("m", strtotime($value['purchased_at'])) : '-';

			   	}

			}

		}
		*/

        $pagedata['result'] = $this->Resellers_Model->getList('row', ['id' => $user_id , 'status' => ['0','1']], ['users', 'usersdetail', 'coccount', 'physicaladdress', 'postaladdress', 'billingaddress']);

		/* 27-11-2026: replaced by the history block below
		$purchaseArray_Result			= 	array_count_values($purchaseArray);

		$allocateArray_Result			= 	array_count_values($allocateArray);

				

		for($i = 1; $i <= 6; $i++){

			$monthvalue					=	abs(date('m')-$i);

			if($monthvalue < 10){

				$monthvalue 			=  	'0'.$monthvalue; 

			}



			$coc_purchase[$i]['month']	= 	date('F', mktime(0, 0, 0, $monthvalue, 10));

			if (array_key_exists($monthvalue, $purchaseArray_Result)) {

				$coc_purchase[$i]['value']	= 	$purchaseArray_Result[$monthvalue];

			}

			else{

				$coc_purchase[$i]['value']	= 	'0';

			}

			$coc_allocated[$i]['month']	= 	date('F', mktime(0, 0, 0, $monthvalue, 10));

			if (array_key_exists($monthvalue, $allocateArray_Result)) {

				$coc_allocated[$i]['value']	= 	$allocateArray_Result[$monthvalue];

			}

			else{

				$coc_allocated[$i]['value']	= 	'0';

			}			

		}
		*/

		/* 27-11-2026: COC history graph fixed.
		   Old code only fetched COCs still held by the reseller (allocated_id = sm.user_id), so COCs allocated to plumbers were never counted (COC Allocated always 0),
		   filtered months by invoice payment_date but counted by purchased_at, mixed month numbers across years (abs(date('m')-$i)) and skipped the current month.
		   Now: one getCOCList call (comp_allocated_id = held by OR allocated by this reseller, startdate = allocation_date in range).
		   Allocation always sets allocation_date >= purchased_at, so this also returns every COC purchased in the range.
		   Purchased = purchased_at month, Allocated = allocation_date month of COCs this reseller allocated. Last 6 months including the current month. */
		$historymonths 					= 	[];
		for($i = 5; $i >= 0; $i--){
			$historykey 				= 	date('Y-m', strtotime(date('Y-m-01').' -'.$i.' months'));
			$historymonths[$historykey] = 	['month' => date('F', strtotime($historykey.'-01')), 'purchase' => 0, 'allocate' => 0];
		}
		reset($historymonths);
		$historystart 					= 	key($historymonths).'-01';

		$cochistory 					= 	$this->Coc_Model->getCOCList('all', ['comp_allocated_id' => $user_id, 'startdate' => $historystart]);

		foreach ($cochistory as $value) {
			$purchasekey 				= 	!empty($value['purchased_at']) ? date('Y-m', strtotime($value['purchased_at'])) : '';
			if (isset($historymonths[$purchasekey])) 	$historymonths[$purchasekey]['purchase']++;

			if ($value['allocatedby'] == $user_id && $value['user_id'] != $user_id) {
				$allocatekey 			= 	!empty($value['allocation_date']) ? date('Y-m', strtotime($value['allocation_date'])) : '';
				if (isset($historymonths[$allocatekey])) 	$historymonths[$allocatekey]['allocate']++;
			}
		}

		$i = 1;
		foreach ($historymonths as $historymonth) {
			$coc_purchase[$i] 			= 	['month' => $historymonth['month'], 'value' => $historymonth['purchase']];
			$coc_allocated[$i] 			= 	['month' => $historymonth['month'], 'value' => $historymonth['allocate']];
			$i++;
		}

		$pagedata['coc_purchase'] 			= 	$coc_purchase;

		$pagedata['coc_allocated'] 			= 	$coc_allocated;



		$data['plugins']					= 	['echarts', 'knob', 'zingchart'];

		$data['content'] 					= 	$this->load->view('resellers/dashboard/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);

	}

}

