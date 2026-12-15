<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Coc_Model');
		$this->load->model('Rates_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('CC_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Installationtype_Model');
		$this->load->model('Noncompliance_Model');
		$this->load->model('Diary_Model');
	}
	
	public function index()
	{	
		$userid 					=	$this->getUserID();
		$userdata					= 	$this->getUserDetails();
		$userdata1					= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		// print_r($userdata1);exit();
		$userdatacoc_count			= 	$this->Coc_Model->COCcount(['user_id' => $userid]);
		// print_r($userdatacoc_count);exit();
		$pagedata['notification'] 	= 	$this->getNotification();
		$pagedata['province'] 		= 	$this->getProvinceList();		
		$pagedata['userid']			= 	$userid;
		$pagedata['userdata']		= 	$userdata;
		$pagedata['userdata1']		= 	$userdata1;
		$pagedata['username']		= 	$userdata1;
		$pagedata['coc_count']		= 	$userdatacoc_count;
		$pagedata['deliverycard']	= 	$this->config->item('purchasecocdelivery');
		$pagedata['coctype']		= 	$this->config->item('coctype');
		$pagedata['settings']		= 	$this->Systemsettings_Model->getList('row');
		$pagedata['logcoc']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4','5']]);
		$pagedata['cocpaperwork']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
		$pagedata['cocelectronic']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
		$pagedata['postage']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
		$pagedata['couriour']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
		$pagedata['collectedbypirb']= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
		 //$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $userid]);
		//$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0','1'], 'userid' => $userid]);
		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $userid]);
		$pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));
		
		/* NEW CPD - 28/02/2023 */
		$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($userid);
		$pagedata['coc_tab_counts'] = $this->Coc_Model->getCocStatementCounts($userid);

		$data['plugins']			= 	['validation', 'datepicker'];
		//$pagedata['result'] 		= $this->Coc_Model->getList('row', ['id' => $userid, 'status' => ['0','1']]);
		$pagedata['customview'] 	= 	$this->load->view('common/custom',  '', true);
		$pagedata['result'] 		= $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['usersdetail']);
		//print_r($pagedata['result']);die;
		// echo "<pre>";print_r($pagedata);exit();

		///new add 10/02/2024//
		//$data['userid'] = $userid;
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		if (!empty($userdata1) && ($userdata1['designation'] == '4' || $userdata1['designation'] == '6'))
		{
			// echo "string";exit();
		 $data['content'] 			= $this->load->view($this->rootDir.'plumber/cocstatement/index', (isset($pagedata) ? $pagedata : ''), true);
			
		}else{
			redirect('plumbers'); 
		}
		//$data['content'] 			= $this->load->view('plumber/cocstatement/index', (isset($pagedata) ? $pagedata : ''), true);
		
		
		$this->layout($data);
	}

	public function insertOrders(){
	
		if ($this->input->post()) { //print_r($_POST);
        //die;
			$this->session->set_userdata('pay_purchaseorder', $this->input->post());	
			echo '1';		
		}
	}

	public function genreateOrderID(){
		$result = $this->db->order_by('id',"desc")->get('coc_orders')->row_array();
		echo "sgfsgs";
		if ($result) {
			$sequence_number  	= $result['order_id'];
			$product_code 		= $sequence_number+1;						
			$code 				=  str_pad($product_code,6,'0',STR_PAD_LEFT);
			$full_code 			= $code;
			return $full_code;
		}else{
			$oderID = '000001';
			return $oderID;
		}
	}

	public function genreateInvID(){
		$result = $this->db->order_by('id',"desc")->get('coc_orders')->row_array();
		echo "sgfsgs";
		if ($result) {
			$sequence_number  	= $result['inv_id'];
			$product_code 		= $sequence_number[1]+1;						
			$code 				=  str_pad($product_code,6,'0',STR_PAD_LEFT);
			$full_code 			= $code;
			return $full_code;
		}else{
			$invID = '000001';
			return $invID;
		}
	}

	public function paymentsuccess(){
		$this->session->set_flashdata('success','COC Purchase Sucessfully.');
		//redirect('plumbers/plumber/myaccounts/index');
		redirect($this->rootDir.'plumber/cocstatement/index');
	}
	
	public function paymentnotify(){
		header( 'HTTP/1.0 200 OK' );
		flush();
		
		$result = $_POST;
		print_r($result);die;
		$this->Coc_Model->purchasecoc($result);
	}

	public function paymentcancel(){
		echo "Your Payment Is Cancelled.";
		redirect($this->rootDir.'plumber/cocstatement/index');
	}

	public function fnb()
	{	
		$userid 					=	$this->getUserID();
		$userdata					= 	$this->getUserDetails();
		$userdata1					= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$userdatacoc_count			= 	$this->Coc_Model->COCcount(['user_id' => $userid]);

		$pagedata['notification'] 	= 	$this->getNotification();
		$pagedata['province'] 		= 	$this->getProvinceList();		
		$pagedata['userid']			= 	$userid;
		$pagedata['userdata']		= 	$userdata;
		$pagedata['userdata1']		= 	$userdata1;
		$pagedata['username']		= 	$userdata1;
		$pagedata['coc_count']		= 	$userdatacoc_count;
		$pagedata['deliverycard']	= 	$this->config->item('purchasecocdelivery');
		$pagedata['coctype']		= 	$this->config->item('coctype');
		$pagedata['settings']		= 	$this->Systemsettings_Model->getList('row');
		$pagedata['logcoc']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4','5']]);
		$pagedata['cocpaperwork']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
		$pagedata['cocelectronic']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
		$pagedata['postage']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
		$pagedata['couriour']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
		$pagedata['collectedbypirb']= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $userid]);
		$pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));

		$data['plugins']			= 	['validation', 'datepicker'];
		//$pagedata['result'] 		= $this->Coc_Model->getList('row', ['id' => $userid, 'status' => ['0','1']]);
		$pagedata['customview'] 	= 	$this->load->view('common/custom',  '', true);
		$data['content'] 			= 	$this->load->view('plumber/purchasecoc/purchasecoc', (isset($pagedata) ? $pagedata : ''), true);
		
		$this->layout2($data);
	}

	public function createMerchantNumber(){
		$post 				= $this->input->post();
             Print_r($post);die;
		$post['page_type'] 	= '1';
		$post['user_type'] 	= $this->getUserDetails()['type'];

		$merchantdata = $this->CC_Model->fnbAction($post);
		echo  $merchantdata;
	}

	public function successURL(){
		
		$result 		= $_GET;
		$validateurl 	= $this->config->item('validatetrasctionurl');

		if (isset($result['txnToken'])) {
			$curldata = $this->curlRequest($validateurl, 'GET', ['txnToken' => $result['txnToken']]);
			print_r($curldata);die;
		}else{Print_r($result);die;
			$this->session->set_flashdata('success','Something went wrong please try again.');
			redirect('plumber/myaccounts/index');
		}

		$this->Coc_Model->purchasecocfnb($curldata);
		$this->session->set_flashdata('success','COC Purchase Sucessfully.');
		redirect('plumbers/plumber/myaccounts/index');
	}

	public function failureURL(){

		$result 		= $_GET;
		$validateurl 	= $this->config->item('validatetrasctionurl');

		if (isset($result['txnToken'])) {
			$curldata = $this->curlRequest($validateurl, 'GET', ['txnToken' => $result['txnToken']]);
		}else{
			$this->session->set_flashdata('success','Something went wrong please try again.');
			redirect('plumber/myaccounts/index');
		}

		$payload 		= json_decode(stripslashes($curldata), true);
		if (($payload['responseCode'] == 'FAILED' || $payload['responseCode'] == 'null') && $payload['status'] == 'FAILED: Failed due to 3D Secure') {

			$failurefile = fopen("assets/payment/paymentfailure.txt","a");
			fwrite($failurefile,json_encode($curldata). PHP_EOL);
			fclose($failurefile);
			$message = 'Purchase failed. Please try again or contact the PIRB for support.';

		}elseif ($payload['responseCode'] == '9999' && $payload['status'] == 'FAILED: Failed to process transaction') {

			$failurefile = fopen("assets/payment/paymentfailure.txt","a");
			fwrite($failurefile,json_encode($curldata). PHP_EOL);
			fclose($failurefile);
			$message = 'Your Payment Is Cancelled.';
		}else{

			$failurefile = fopen("assets/payment/paymentfailure.txt","a");
			fwrite($failurefile,json_encode($curldata). PHP_EOL);
			fclose($failurefile);
			$message = 'Your Payment Is Cancelled.';
		}

		$this->session->set_flashdata('success',$message);
		redirect('plumber/purchasecoc/index/fnb');
	}


	public function DTCocStatement()
	{
		
      	$userid 		= $this->getUserID();
		$post 			= $this->input->post();
		$totalcount 	= $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['2','4','5','7']]+$post, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);
		$results 		= $this->Coc_Model->getCOCList('all', ['user_id' => $userid, 'coc_status' => ['2','4','5','7']]+$post, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);
		
		$totalrecord 	= [];
		if(count($results) > 0){
			$action = '';
			foreach($results as $result){
				if($post['psidconfig']=='1'){
					$action = '<a href="' .base_url().$this->rootDir.'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa-solid fa-chevron-right"></i></a>';
				}else{
					if($result['coc_status']=='5' || $result['coc_status']=='4'){
						$action = '<a href="' .base_url().$this->rootDir.'plumber/cocstatement/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa-solid fa-chevron-right"></i></a>';
					}elseif($result['coc_status']=='2'){
						$action = '<a href="' .base_url().$this->rootDir.'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa-solid fa-chevron-right"></i></a>';
					}elseif($result['coc_status']=='7'){
						$action 	= '';
					}
				}
				
				if($result['coc_status']=='2' && $result['auditorid']!='0'){
					$cocstatus = '7'+$result['audit_status'];					
				}else{
					$cocstatus = $result['coc_status'];
				}
				
				$coctype = isset($this->config->item('coctype')[$result['type']]) ? $this->config->item('coctype')[$result['type']] : '';
			
				
				if($result['cl_address']!=''){
					$address = $result['cl_address'];
				}else{
					$address = $result['cl_street'].'<br>'.$result['cl_suburb_name'].'<br>'.$result['cl_city_name'].'<br>'.$result['cl_province_name'];
				}
                
                $cocstatus = isset($this->config->item('cocauditstatus')[$cocstatus]) ? $this->config->item('cocauditstatus')[$cocstatus] : '';

                $cocstatus = preg_replace('/\((.*?)\)/', '<span>$1</span>', $cocstatus);
				
				$totalrecord[] = 	[
					'cocno' 			=> 	$result['id'],
					'cocstatus' 		=> 	$cocstatus,
					'coctype' 			=> 	$coctype,
					'address' 			=> 	$address,
	// 				'purchased' => (date('d-m-Y', strtotime($result['allocation_date'])) != '01/01/1970') 
    // ? date('d/m/Y', strtotime($result['allocation_date']))
    // : '/',
    'purchased' 		=> 	isset($result['allocation_date']) && $result['allocation_date']!='1970-01-01' ? date('d/m/Y', strtotime($result['allocation_date'])) : '',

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
	
	public function view($id)
	{
		$this->coclogaction(
			$id, 
			['pagetype' => 'view', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => $this->rootDir.'plumber/cocstatement/index/electroniccocreport/'.$id, 'noncompliancereport' => $this->rootDir.'plumber/cocstatement/index/noncompliancereport/'.$id], 
			['redirect' => $this->rootDir.'plumber/cocstatement/index', 'userid' => $this->getUserID()]
			
		);
	}
	
	public function action($id)
	{

		$this->coclogaction(

			$id, 
			['pagetype' => 'action', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumbers/plumber/cocstatement/index/electroniccocreport/'.$id, 'noncompliancereport' => 'plumbers/plumber/cocstatement/index/noncompliancereport/'.$id], 
			['redirect' => $this->rootDir.'plumber/cocstatement/index', 'userid' => $this->getUserID()]
		); 
	}
	
	public function electroniccocreport($id)
	{	
		$userid = $this->getUserID();
		$this->pdfelectroniccocreport($id, $userid);

	}
	
	public function noncompliancereport($id)
	{	
		$userid = $this->getUserID();
		$this->pdfnoncompliancereport($id, $userid);
	}
	public function updateCocElectronic() {
		$this->load->model('Plumber_Model'); 
		$userid 					=	$this->getUserID();

		$this->Plumber_Model->updateCocElectronic($userid);
 
      
      // redirect($this->rootDir.'plumber/cocstatement/index?grand', 'refresh');

    } 
}
	



