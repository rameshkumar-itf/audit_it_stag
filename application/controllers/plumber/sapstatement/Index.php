<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Coc_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Installationtype_Model');
		$this->load->model('Noncompliance_Model');
		$this->load->model('Rates_Model');
		$this->load->model('Systemsettings_Model');
		$this->load->model('CC_Model');
		$this->load->model('Plumber_Model');
		$this->load->model('Diary_Model');
		$this->load->model('Coc_Ordermodel');
	}

	public function index()
	{
		$userid 					= $this->getUserID();
		$userdata					= $this->getUserDetails();
		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$userdatacoc_count			= $this->Coc_Model->COCcount(['user_id' => $userid]);
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['province'] 			= $this->getProvinceList();
		$pagedata['userid']			= $userid;
		$pagedata['userdata']		= $userdata;
		$pagedata['userdata1']		= $userdata1;
		$pagedata['username']		= $userdata1;
		$pagedata['coc_count']		= $userdatacoc_count;
		$pagedata['deliverycard']	= $this->config->item('purchasecocdelivery');
		$pagedata['coctype']		= $this->config->item('coctype');
		$pagedata['settings']		= $this->Systemsettings_Model->getList('row');
		$pagedata['logcoc']			= $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['4', '5']]);
		$pagedata['nonlog']			=	$this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['5']]);
		$pagedata['cocpaperwork']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);
		$pagedata['cocelectronic']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
		$pagedata['postage']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);
		$pagedata['couriour']		= $this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);
		$pagedata['collectedbypirb'] = $this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);
		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $userid]);
		$pagedata['userorderstock']	= array_sum(array_column($orderquantity ?? [], 'quantity'));
		$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($userid);
		$pagedata['result'] 		= $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['usersdetail']);
		$pagedata['customview'] 	= $this->load->view('common/custom',  '', true);
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$pagedata['first_electronic'] = $this->Coc_Ordermodel->getFirstElectronicPurchaseDate($userid);

		/** new dahboard design 09-04-2026 */
		$pagedata['headertitle'] 			= 'SAP Statements';
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

		// echo "string";exit();
		$data['content'] 			= $this->load->view('plumbers/plumber/sapstatement/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout($data);
	}

	public function cocorders()
	{
		if ($this->input->post()) {
			$post = $this->input->post();
			$customstr 		= $post['custom_str1'];
			$customData 	= json_decode($customstr, true);
			// $requestData 	= $customData;	
			$user_id 		= $customData['userid'];
			$usersDetail 	= $this->Users_Model->getUserDetails('row', ['id' => $user_id]);
			$pagedata['settings']	= $this->Systemsettings_Model->getList('row');
			$requestData 	= [
				'created_at' 	=> date('Y-m-d H:i:s'),
				'order_id' 		=> '',
				'inv_id' 		=> '',
				'purchase_type' => '3',
				'user_id' 		=> $customData['userid'],
				'user_limit' 	=> $post['user_limit'],
				'quantity'		=> $customData['quantity'],
				'comment' 		=> '',
				'coc_type' 		=> $customData['coc_type'],
				'delivery_type' => $customData['delivery_type'],
				'status' 		=> '0',
				'internal_inv' 	=> '',
				'tracking_no' 	=> '',
				'cost_value' 	=> $customData['cost_value'],
				'delivery_cost' => $customData['delivery_cost'],
				'vat' 			=> $customData['vat'],
				'total_due' 	=> $customData['total_due'],
				'discount_percentage' => $customData['discountpercentage'],
				'vat_percentage' => $pagedata['settings']['vat_percentage'],
			];
			$requestData['type'] 	= isset($usersDetail['type']) ? $usersDetail['type'] : '';
			$requestData['rewards']		=   $this->Cpdtypesetup_Model->getRewardLevel($requestData['user_id']);

			$data 		=  	$this->Coc_Ordermodel->action($requestData);
			$inv_id 	= $this->db->select('inv_id')->from('invoice')->where(['user_id' => $requestData['user_id']])->order_by('inv_id', 'DESC')->limit(1)->get()->row_array();

			// print_r($inv_id);
			// echo "<pre>";print_r($post);exit;
			echo json_encode($inv_id);
		}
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
		redirect('plumber/cocstatement/index');
		//redirect($this->rootDir.'plumber/cocstatement/index');
	}

	public function paymentnotify()
	{
		header('HTTP/1.0 200 OK');
		flush();

		$result = $_POST;

		$this->Coc_Model->purchasecoc($result);
		/*$to = 'solaiporkili@gmail.com';
    		$subject = 'Payment Notification frorm purchasecoc';
    		$message = 'Payment Result: ' . json_encode($result);

    		// Send email
   		mail($to, $subject, $message);*/
	}

	public function paymentcancel()
	{
		echo "Your Payment Is Cancelled.";
		redirect('plumber/cocstatement/index');
		//redirect($this->rootDir.'plumber/cocstatement/index');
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

	public function DTCocStatement()
	{
		$userid 		= $this->getUserID();
		$post 			= $this->input->post();
		$totalcount 		= $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['2', '4', '5', '7', '10']] + $post, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);
		$results 		= $this->Coc_Model->getCOCList('all', ['user_id' => $userid, 'coc_status' => ['2', '4', '5', '7', '10']] + $post, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);
		// print_r($results);exit();
		$totalrecord 	= [];
		if (count($results) > 0) {
			$action = '';
			foreach ($results as $result) {
				/*if(isset($userid) && ($userid=='8229'|| $userid == '7146'))
				{*/
				// if($post['psidconfig']=='1'){
				// $action = '<a href="'.base_url().'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa-solid fa-chevron-right"></i></a>';
				// }else{
				// 	if($result['coc_status']=='5' || $result['coc_status']=='4'){
				// 		$action = '<a href="'.base_url().'plumber/cocstatement/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa-solid fa-chevron-right"></i></a>';
				// 	}elseif($result['coc_status']=='2'){
				// 		$action = '<a href="'.base_url().'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa-solid fa-chevron-right"></i></a>';
				// 	}elseif($result['coc_status']=='7'){
				// 		$action 	= '';
				// 	}elseif($result['coc_status']=='10'){
				// 		$action = '<a href="'.base_url().'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa-solid fa-chevron-right"></i></a>';
				// 	}
				// }
				if ($post['psidconfig'] == '1') {
					$action = '<a href="' . base_url() . 'plumber/cocstatement/index/view/' . $result['id'] . '" 
                class="btn btn-outline-secondary btn-sm" 
                title="View">View COC</a>';
				} else {
					if ($result['coc_status'] == '5' || $result['coc_status'] == '4') {
						$action = '<a href="' . base_url() . 'plumber/cocstatement/index/action/' . $result['id'] . '" 
                    class="btn btn-brown btn-sm" 
                    title="Edit">Log COC</a>';
					} elseif ($result['coc_status'] == '2') {
						$action = '<a href="' . base_url() . 'plumber/cocstatement/index/view/' . $result['id'] . '" 
                    class="btn btn-outline-secondary btn-sm" 
                    title="View">View COC</a>';
					} elseif ($result['coc_status'] == '7') {
						$action = '';
					} elseif ($result['coc_status'] == '10') {
						$action = '<a href="' . base_url() . 'plumber/cocstatement/index/view/' . $result['id'] . '" 
                    class="btn btn-outline-secondary btn-sm" 
                    title="View">View COC</a>';
					}
				}
				/*}
				else
				{
				if($post['psidconfig']=='1'){
					$action = '<a href="'.base_url().'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';
				}else{
					if($result['coc_status']=='5' || $result['coc_status']=='4'){
						$action = '<a href="'.base_url().'plumber/cocstatement/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';
					}elseif($result['coc_status']=='2'){
						$action = '<a href="'.base_url().'plumber/cocstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';
					}elseif($result['coc_status']=='7'){
						$action 	= '';
					}
				}
				}*/

				if ($result['coc_status'] == '2' && $result['auditorid'] != '0') {
					$cocstatus = 7 + $result['audit_status'];
				} elseif ($result['coc_status'] == '10') {
					$cocstatus = '13';
				} else {
					$cocstatus = $result['coc_status'];
				}

				$coctype = isset($this->config->item('coctype')[$result['type']]) ? $this->config->item('coctype')[$result['type']] : '';

				if ($result['cl_address'] != '') {
					$address = $result['cl_address'];
				} else {
					$address = $result['cl_street'] . '<br>' . $result['cl_suburb_name'] . '<br>' . $result['cl_city_name'] . '<br>' . $result['cl_province_name'];
				}

				//$cocstatus = isset($this->config->item('cocauditstatus')[$cocstatus]) ? $this->config->item('cocauditstatus')[$cocstatus] : '';
				//$purchased = (date('d-m-Y', strtotime($result['allocation_date']))!='01-01-1970') ? date('d-m-Y', strtotime($result['allocation_date'])) : '-';
				/*if(isset($userid) && ($userid=='8229'|| $userid == '7146'))
				{*/
				//$cocstatus = isset($this->config->item('cocauditstatus')[$cocstatus]) ? $this->config->item('cocauditstatus')[$cocstatus] : '';
				// $cocstatus = isset($this->config->item('cocstatus')[$cocstatus]) ? $this->config->item('cocstatus')[$cocstatus] : '';

				//$cocstatus = preg_replace('/\((.*?)\)/', '<span>$1</span>', $cocstatus);
				/* added on 08-06-2026 by ramesh for staus mismatch issue */
				$cocstatus 	= isset($this->config->item('cocstatus')[$result['coc_status']]) ? $this->config->item('cocstatus')[$result['coc_status']] : '';

				if ($result['coc_status'] == '1' && $result['coc_orders_status'] == '6') {
					$cocstatus = 'Recalled';
				}
				if (!empty($result['allocation_date'])) {
					$purchased = (date('d-m-Y', strtotime($result['allocation_date'])) != '01-01-1970') ? date('d/m/Y', strtotime($result['allocation_date'])) : '-';
				} else {
					$purchased = '-';
				}
				//}

				$expiry_result = $this->coc_expiry_date($result['coc_status'], $result['allocation_date']);
				$expirydate = $expiry_result['expirydate'];
				$expirydate_raw = $expiry_result['expirydate_raw'];

				$logDate = '-';

				if (!empty($result['cl_log_date'])) {
					$timestamp = strtotime($result['cl_log_date']);

					if ($timestamp !== false) {
						$logDate = date('d-m-Y', $timestamp);
					}
				}

				//(date('d-m-Y', strtotime($result['cl_log_date'])) != '01-01-1970') ? date('d-m-Y', strtotime($result['cl_log_date'])) : '-'

				$totalrecord[] = 	[
					'cocno' 			=> 	$result['id'],
					'cocstatus' 		=> 	$cocstatus,
					'purchased' 		=> 	$purchased,
					'logdate' 			=> 	$logDate,
					'coctype' 			=> 	$coctype,
					'customer'          => (!empty($result['cl_name']) && $result['cl_name'] !== null) ? $result['cl_name'] : '-',
					'address' 			=> 	$address,
					'company' 			=> 	$result['plumbercompany'],
					'reseller' 			=> 	$result['resellername'],
					'expiryDate'		=>  $expirydate,
					'expiryDate_raw'	=> $expirydate_raw,
					'action'			=> 	'
													<div class="table-action">
														' . $action . '
													</div>
												'
				];
			}
		}

		// ---- Sorting for Expiry Date (Server-side) ----

		$orderColumn = isset($post['order'][0]['column']) ? $post['order'][0]['column'] : null;
		$orderDir    = isset($post['order'][0]['dir']) ? $post['order'][0]['dir'] : 'asc';


		if ($orderColumn == 5) {

			usort($totalrecord, function ($a, $b) use ($orderDir) {

				$A = $a['expiryDate_raw'];
				$B = $b['expiryDate_raw'];

				// Always push NULL to bottom
				if (empty($A) && empty($B)) return 0;
				if (empty($A)) return 1;
				if (empty($B)) return -1;

				// Compare actual dates
				if ($orderDir === 'asc') {
					return strtotime($A) - strtotime($B); // earliest first
				} else {
					return strtotime($B) - strtotime($A); // latest first
				}
			});
		}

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
			['pagetype' => 'view', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumber/cocstatement/index/electroniccocreport/' . $id, 'noncompliancereport' => 'plumber/cocstatement/index/noncompliancereport/' . $id],
			['redirect' => 'plumber/cocstatement/index', 'userid' => $this->getUserID()]
		);
	}

	// public function action($id)
	// {
	// 	$this->coclogaction(
	// 		$id,
	// 		['pagetype' => 'action', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumber/cocstatement/index/electroniccocreport/' . $id, 'noncompliancereport' => 'plumber/cocstatement/index/noncompliancereport/' . $id],
	// 		['redirect' => 'plumber/cocstatement/index', 'userid' => $this->getUserID()]
	// 	);
	// }



	public function electroniccocreport($id)
	{
		$userid = $this->getUserID();

		$pdfdir= FCPATH . 'assets/coc_reports/' . $userid . '/';


		$file = $pdfdir . $id . '.pdf';

		// PDF already exists
		if (file_exists($file)) {

			$fileSize = filesize($file);

			$this->cocPdfLog('ELECTRONIC COC PDF EXISTS | COC ID: ' . $id .
				' | Plumber ID: ' . $userid .
				' | Size: ' . round($fileSize / 1024, 2) . ' KB'
			);
			

		} else {

			// Generate PDF
			$startTime = microtime(true);

			$this->cocPdfLog('ELECTRONIC COC PDF GENERATION START | COC ID: ' . $id .' | Plumber ID: ' . $userid);

			$result = $this->pdfelectroniccocreport($id, $userid,$pdfdir);

			$endTime = microtime(true);
			$generationTime = round($endTime - $startTime, 2);

			if (!$result || !file_exists($file) || filesize($file) <= 0) {

				$this->cocPdfLog('ELECTRONIC COC PDF GENERATION FAILED | COC ID: ' . $id .
					' | Plumber ID: ' . $userid .
					' | Time: ' . $generationTime . ' sec'
				);
				$logFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';
				if(file_exists($logFile)){
					$this->CC_Model->sentMail('rameshkumar@itflexians.com', "COC PDF Generation Error", 'COC PDF Log file',$logFile);
				}
				return;

				// set_flash_message('error', 'Unable to generate the Electronic COC PDF.');
				// redirect('plumber/cocstatement/index');
			}

			$fileSize = filesize($file);

			$this->cocPdfLog('ELECTRONIC COC PDF GENERATION COMPLETE | COC ID: ' . $id .
				' | Plumber ID: ' . $userid .
				' | Size: ' . round($fileSize / 1024, 2) . ' KB' .
				' | Time: ' . $generationTime . ' sec'
			);
			
		}

		// Stream PDF inline
		if (file_exists($file) && filesize($file) > 0) {		

			header("Content-Type: application/pdf");
			header("Content-Disposition: inline; filename=\"Electronic COC Report {$id}.pdf\"");
			header("Content-Length: " . filesize($file));

			readfile($file);
			exit;
		}

		// PDF generation failed
		$this->cocPdfLog('ELECTRONIC COC PDF STREAM FAILED | COC ID: ' . $id .' | Plumber ID: ' . $userid);
		$logFile = FCPATH . 'application/logs/coc_pdf_' . date('Y-m-d') . '.log';
		if(file_exists($logFile)){
			$this->CC_Model->sentMail('rameshkumar@itflexians.com', "COC PDF Generation Error", 'COC PDF Log file',$logFile);
		}

		// set_flash_message('error', 'Unable to generate the Electronic COC PDF.');
		// redirect('plumber/cocstatement/index');
	}

	public function noncompliancereport($id)
	{
		$userid = $this->getUserID();
		$this->pdfnoncompliancereport($id, $userid);
	}

	public function updateCocElectronic()
	{
		$userid = $this->getUserID();
		$this->Plumber_Model->updateCocElectronic($userid);
	}

	public function action($id)
	{

		// $this->coclogaction(
		// 	$id,
		// 	['pagetype' => 'action', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumber/cocstatement/index/electroniccocreport/' . $id, 'noncompliancereport' => 'plumber/cocstatement/index/noncompliancereport/' . $id],
		// 	['redirect' => 'plumber/cocstatement/index', 'userid' => $this->getUserID()]
		// );
		$userid 					=	$this->getUserID();
		$userdata					= 	$this->getUserDetails();
		$userdata1					= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$pagedata['notification'] 	= 	$this->getNotification();
		$pagedata['province'] 		= 	$this->getProvinceList();		
		$pagedata['userid']			= 	$userid;
		$pagedata['userdata']		= 	$userdata;
		$pagedata['userdata1']		= 	$userdata1;
		$pagedata['username']		= 	$userdata1;
		$pagedata['settings']		= 	$this->Systemsettings_Model->getList('row');
		// $pagedata['userorderstock']	= array_sum(array_column($orderquantity, 'quantity'));
		
		$data['plugins']			= 	['validation', 'datepicker'];
		$pagedata['result'] 		= $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['usersdetail']);
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];

	
		$data['content'] 			= $this->load->view('plumbers/plumber/psanstatement/index', (isset($pagedata) ? $pagedata : ''), true);
			
				
		$this->layout($data);
	}
	

}
	



