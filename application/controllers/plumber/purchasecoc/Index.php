<?php

defined('BASEPATH') or exit('No direct script access allowed');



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

		$this->load->model('Diary_Model');

		$this->load->model(('Purchasedoc_Model'));
	}



	public function index()

	{

		$userid 					=	$this->getUserID();

		$userdata					= 	$this->getUserDetails();

		$userdata1					= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

		//echo '<pre>';print_r($userdata1);die;

		$userdatacoc_count			= 	$this->Coc_Model->COCcount(['user_id' => $userid]);

		//print_r($this->db->last_query());die;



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

		$pagedata['logcoc']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4', '5']]);

		//print_r($this->db->last_query());die;

		$pagedata['cocpaperwork']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);

		$pagedata['cocelectronic']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);

		$pagedata['postage']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);

		$pagedata['couriour']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);

		$pagedata['collectedbypirb'] = 	$this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);

		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0', '1'], 'userid' => $userid]);

		//print_r($this->db->last_query());die;

		//echo "<pre>";print_r($orderquantity);die;

		$pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));

		//print_r($pagedata['userorderstock']);die;

		/* NEW CPD - 27/12/2022 */

		$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($userid);



		$data['plugins']			= 	['validation', 'datepicker'];

		//$pagedata['result'] 		= $this->Coc_Model->getList('row', ['id' => $userid, 'status' => ['0','1']]);

		$pagedata['customview'] 	= 	$this->load->view('common/custom',  '', true);

		$data['content'] 			= 	$this->load->view('plumber/purchasecoc/index', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}



	public function insertOrders()
	{

		if ($this->input->post()) {

			$this->session->set_userdata('pay_purchaseorder', $this->input->post());

			echo '1';
		}
	}



	public function genreateOrderID()
	{

		$result = $this->db->order_by('id', "desc")->get('coc_orders')->row_array();

		if ($result) {

			$sequence_number  	= $result['order_id'];

			$product_code 		= $sequence_number + 1;

			$code 				=  str_pad($product_code, 6, '0', STR_PAD_LEFT);

			$full_code 			= $code;

			return $full_code;
		} else {

			$oderID = '000001';

			return $oderID;
		}
	}



	public function genreateInvID()
	{

		$result = $this->db->order_by('id', "desc")->get('coc_orders')->row_array();

		if ($result) {

			$sequence_number  	= $result['inv_id'];

			$product_code 		= $sequence_number[1] + 1;

			$code 				=  str_pad($product_code, 6, '0', STR_PAD_LEFT);

			$full_code 			= $code;

			return $full_code;
		} else {

			$invID = '000001';

			return $invID;
		}
	}



	public function paymentsuccess()
	{

		set_flash_message('success', 'COC Purchase Sucessfully.');

		redirect('plumber/myaccounts/index');
	}



	public function paymentnotify()
	{

		header('HTTP/1.0 200 OK');

		flush();

		$result = $_POST;

		$subject = 'Payment Notification frorm purchasecoc';
		$message = 'Payment Result: ' . json_encode($_POST);

		// Send email
		$this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject, $message);

		// $this->Coc_Model->purchasecoc($result);
		$this->Purchasedoc_Model->purchasedoc($result);
	}



	public function paymentcancel()
	{

		echo "Your Payment Is Cancelled.";

		redirect('plumber/purchasecoc/index');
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

		$pagedata['logcoc']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4', '5']]);

		$pagedata['cocpaperwork']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);

		$pagedata['cocelectronic']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);

		$pagedata['postage']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);

		$pagedata['couriour']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);

		$pagedata['collectedbypirb'] = 	$this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);

		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => '0', 'userid' => $userid]);

		$pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));



		$data['plugins']			= 	['validation', 'datepicker'];

		//$pagedata['result'] 		= $this->Coc_Model->getList('row', ['id' => $userid, 'status' => ['0','1']]);

		$pagedata['customview'] 	= 	$this->load->view('common/custom',  '', true);

		$data['content'] 			= 	$this->load->view('plumber/purchasecoc/purchasecoc', (isset($pagedata) ? $pagedata : ''), true);



		$this->layout2($data);
	}



	public function createMerchantNumber()
	{

		$post 				= $this->input->post();



		$post['page_type'] 	= '1';

		$post['user_type'] 	= $this->getUserDetails()['type'];



		$merchantdata = $this->CC_Model->fnbAction($post);

		echo  $merchantdata;
	}



	public function successURL()
	{



		$result 		= $_GET;

		$validateurl 	= $this->config->item('validatetrasctionurl');



		if (isset($result['txnToken'])) {

			$curldata = $this->curlRequest($validateurl, 'GET', ['txnToken' => $result['txnToken']]);
		} else {

			set_flash_message('success', 'Something went wrong please try again.');

			redirect('plumber/myaccounts/index');
		}



		$this->Coc_Model->purchasecocfnb($curldata);

		set_flash_message('success', 'COC Purchase Sucessfully.');

		redirect('plumber/myaccounts/index');
	}



	public function failureURL()
	{



		$result 		= $_GET;

		$validateurl 	= $this->config->item('validatetrasctionurl');



		if (isset($result['txnToken'])) {

			$curldata = $this->curlRequest($validateurl, 'GET', ['txnToken' => $result['txnToken']]);
		} else {

			set_flash_message('success', 'Something went wrong please try again.');

			redirect('plumber/myaccounts/index');
		}



		$payload 		= json_decode(stripslashes($curldata), true);

		if (($payload['responseCode'] == 'FAILED' || $payload['responseCode'] == 'null') && $payload['status'] == 'FAILED: Failed due to 3D Secure') {



			$failurefile = fopen("assets/payment/paymentfailure.txt", "a");

			fwrite($failurefile, json_encode($curldata) . PHP_EOL);

			fclose($failurefile);

			$message = 'Purchase failed. Please try again or contact the PIRB for support.';
		} elseif ($payload['responseCode'] == '9999' && $payload['status'] == 'FAILED: Failed to process transaction') {



			$failurefile = fopen("assets/payment/paymentfailure.txt", "a");

			fwrite($failurefile, json_encode($curldata) . PHP_EOL);

			fclose($failurefile);

			$message = 'Your Payment Is Cancelled.';
		} else {



			$failurefile = fopen("assets/payment/paymentfailure.txt", "a");

			fwrite($failurefile, json_encode($curldata) . PHP_EOL);

			fclose($failurefile);

			$message = 'Your Payment Is Cancelled.';
		}



		set_flash_message('success', $message);

		redirect('plumber/purchasecoc/index/fnb');
	}
}
