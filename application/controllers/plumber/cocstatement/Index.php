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
		$pagedata['psan']			= $this->Rates_Model->getList('row', ['id' => $this->config->item('psan')]);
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
		$pagedata['headertitle'] 			= 'COC Documents';
		$pagedata['coc_tab_counts'] = $this->Coc_Model->getCocStatementCounts($userid);
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

		// echo "string";exit();
		$data['content'] 			= $this->load->view('plumbers/plumber/cocstatement/index', (isset($pagedata) ? $pagedata : ''), true);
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

	/* [07-12-2026] PayFast signature (from git version, without payfast_log): the page posts its payment form here just
	 * before posting it to PayFast; the answer is the value for the form's `signature` field. */
	public function payfastsign()
	{
		$post = $this->input->post();
		if (empty($post)) return $this->galleryJson(['status' => false]);

		$this->load->model('Purchasedoc_Model');
		$signature 	= $this->Purchasedoc_Model->formSignature($post);

		$this->galleryJson(['status' => true, 'signature' => $signature]);
	}

	public function paymentsuccess()
	{
		/* docs = what the COC statement page sent to PayFast (coc, psan or both); only picks the message */
		$docs 		= array_intersect(explode(',', (string) $this->input->get('docs')), ['coc', 'psan']);
		$messages 	= ['coc,psan' => 'COC and PSAN purchased successfully.', 'coc' => 'COC purchased successfully.', 'psan' => 'PSAN purchased successfully.'];
		$key 		= implode(',', array_values(array_intersect(['coc', 'psan'], $docs)));
		set_flash_message('success', isset($messages[$key]) ? $messages[$key] : 'COC Purchase Sucessfully.');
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
				$action = '';
				
				if ($post['psidconfig'] == '1') {
					$action = '<a href="' . base_url() . 'plumber/cocstatement/index/view/' . $result['id'] . '" 
                class="btn btn-outline-secondary btn-sm" 
                title="View">View COC</a>';
				} else {
					if ($result['coc_status'] == '5' || $result['coc_status'] == '4') {
						$action = '<a href="' . base_url() . 'plumber/cocstatement/index/action/' . $result['id'] . '" 
                    class="btn btn-brown btn-sm" 
                    title="Edit">' . ($result['coc_status'] == '5' ? 'Continue COC' : 'Log COC') . '</a>';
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

				
				
				$cocstatus 	= isset($this->config->item('cocstatus')[$result['coc_status']]) ? $this->config->item('cocstatus')[$result['coc_status']] : '';

				if ($result['coc_status'] == '1' && $result['coc_orders_status'] == '6') {
					$cocstatus = 'Recalled';
				}
				if (!empty($result['allocation_date'])) {
					$purchased = (date('d-m-Y', strtotime($result['allocation_date'])) != '01-01-1970') ? date('d/m/Y', strtotime($result['allocation_date'])) : '-';
				} else {
					$purchased = '-';
				}
				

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

				
				$statusdisplay = [
					'2'  => ['Logged', 'state-logged'],
					'4'  => ['Available', 'state-available'],
					'5'  => ['Customer allocated', 'state-saved'],
					'7'  => ['Cancelled', 'state-cancelled'],
					'10' => ['Expired', 'state-expired']
				];
				$statuslabel = isset($statusdisplay[$result['coc_status']]) ? $statusdisplay[$result['coc_status']][0] : $cocstatus;
				$statusclass = isset($statusdisplay[$result['coc_status']]) ? $statusdisplay[$result['coc_status']][1] : 'state-cancelled';

				$location = !empty($result['cl_address']) ? $result['cl_address'] : implode(', ', array_filter([$result['cl_street'], $result['cl_suburb_name'], $result['cl_city_name'], $result['cl_province_name']]));

				if ($result['coc_status'] == '2' && $logDate != '-') {
					$datedisplay = date('d/m/Y', strtotime($result['cl_log_date']));
				} else {
					$datedisplay = ($purchased != '-') ? $purchased : '----';
				}

				$totalrecord[] = 	[
					'status_label' 		=> 	$statuslabel,
					'status_class' 		=> 	$statusclass,
					'is_paper' 			=> 	($result['type'] == '2'),
					'owner' 			=> 	!empty($result['cl_name']) ? html_escape($result['cl_name']) : '----',
					'location' 			=> 	($location != '') ? html_escape($location) : '----',
					'date_display' 		=> 	$datedisplay,
					'has_action' 		=> 	($action != ''),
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
														' . ($action != '' ? $action : '<span class="statement-unavailable">Unavailable</span>') . '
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

	/* COC gallery 04-11-2026 - plumber photo library. Uses reference type plumber_coc so auditor photos (type coc) stay separate */
	private function galleryCoc($cocid, $editable = true)
	{
		$userid = $this->getUserID();
		$cocid 	= (int) $cocid;

		// getCOCList skips the owner filter when user_id is empty
		if (empty($userid) || $cocid <= 0) return false;

		$result = $this->Coc_Model->getCOCList('row', ['id' => $cocid, 'user_id' => $userid], ['coclog']);

		if (empty($result)) return false;
		if ($editable && !in_array($result['coc_status'], ['4', '5'])) return false;

		return $result;
	}

	private function galleryImage($id)
	{
		$image = $this->Image_library_model->getList('row', ['id' => (int) $id, 'reference_type' => 'plumber_coc', 'status' => ['1']]);

		if (empty($image) || !$this->galleryCoc($image['reference_id'])) return false;

		return $image;
	}

	private function galleryPhoto($image)
	{
		return [
			'id' 		=> $image['id'],
			'name' 		=> $image['original_name'],
			'file_name' => $image['file_name'],
			'url' 		=> base_url() . $image['file_path'],
			'is_image' 	=> (strpos($image['mime_type'], 'image/') === 0)
		];
	}

	private function galleryJson($data)
	{
		echo json_encode($data);
	}

	private function galleryStore($cocid, $name)
	{
		$mimes 	= ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
		$file 	= isset($_FILES['photo']) ? $_FILES['photo'] : [];

		/* PHP drops a photo over upload_max_filesize (error 1); a request over post_max_size is caught in galleryUpload() */
		if (!empty($file) && in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE])) {
			return ['status' => false, 'message' => 'This photo is larger than the server accepts (' . ini_get('upload_max_filesize') . '). Choose a smaller photo.'];
		}
		if (empty($file) || $file['error'] != UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
			log_message('error', 'COC gallery upload failed. COC ID: ' . (int) $cocid . ', PHP upload error: ' . (isset($file['error']) ? $file['error'] : 'no file'));
			return ['status' => false, 'message' => 'Photo upload failed.'];
		}

		if ($file['size'] > 10 * 1024 * 1024) {
			return ['status' => false, 'message' => 'Photos must be 10 MB or smaller.'];
		}

		$finfo 	= finfo_open(FILEINFO_MIME_TYPE);
		$mime 	= finfo_file($finfo, $file['tmp_name']);
		finfo_close($finfo);

		if (!isset($mimes[$mime]) || !getimagesize($file['tmp_name'])) {
			return ['status' => false, 'message' => 'Use JPG, PNG or WebP photos.'];
		}

		$count = $this->Image_library_model->getList('count', ['reference_type' => 'plumber_coc', 'reference_id' => $cocid, 'status' => ['1']]);

		if ($count >= 100) {
			return ['status' => false, 'message' => 'This gallery is full. Delete photos you no longer need.'];
		}

		$directory 	= 'assets/uploads/plumber/' . $this->getUserID() . '/log/';
		$fileName 	= 'gallery_' . $cocid . '_' . bin2hex(random_bytes(8)) . '.' . $mimes[$mime];

		if (!is_dir(FCPATH . $directory) && !mkdir(FCPATH . $directory, 0755, true)) {
			return ['status' => false, 'message' => 'Unable to save photo.'];
		}

		if (!move_uploaded_file($file['tmp_name'], FCPATH . $directory . $fileName)) {
			return ['status' => false, 'message' => 'Unable to save photo.'];
		}

		$id = $this->Image_library_model->action([
			'reference_type' 	=> 'plumber_coc',
			'reference_id' 		=> $cocid,
			'file_name' 		=> $fileName,
			'original_name' 	=> $name,
			'file_path' 		=> $directory . $fileName,
			'mime_type' 		=> $mime,
			'file_size' 		=> $file['size'],
			'status' 			=> 1
		]);

		if (!$id) {
			unlink(FCPATH . $directory . $fileName);
			return ['status' => false, 'message' => 'Unable to save photo.'];
		}

		return ['status' => true, 'image' => $this->galleryPhoto($this->Image_library_model->getList('row', ['id' => $id]))];
	}

	private function galleryName($name)
	{
		return mb_substr(trim(strip_tags((string) $name)), 0, 120);
	}

	/* Photos already saved on a draft COC join the gallery. Deleted rows count as known, so they do not come back */
	private function galleryImportAttached($coc)
	{
		$files = array_filter(explode(',', (string) $coc['cl_file2']));

		if (empty($files)) return;

		$rows 	= $this->Image_library_model->getList('all', ['reference_type' => 'plumber_coc', 'reference_id' => $coc['id'], 'status' => ['0', '1']]);
		$known 	= array_column($rows, 'file_name');
		$mimes 	= ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'tif' => 'image/tiff', 'tiff' => 'image/tiff', 'pdf' => 'application/pdf'];

		foreach ($files as $file) {
			$file = basename($file);
			$ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

			if (in_array($file, $known) || !isset($mimes[$ext])) continue;

			$this->Image_library_model->action([
				'reference_type' 	=> 'plumber_coc',
				'reference_id' 		=> $coc['id'],
				'file_name' 		=> $file,
				'original_name' 	=> $file,
				'file_path' 		=> 'assets/uploads/plumber/' . $this->getUserID() . '/log/' . $file,
				'mime_type' 		=> $mimes[$ext],
				'status' 			=> 1
			]);
		}
	}

	public function galleryList()
	{
		$coc = $this->galleryCoc($this->input->post('coc_id'));

		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);

		$this->galleryImportAttached($coc);

		$images = $this->Image_library_model->getList('all', ['reference_type' => 'plumber_coc', 'reference_id' => $coc['id'], 'status' => ['1']]);

		$this->galleryJson(['status' => true, 'images' => array_map([$this, 'galleryPhoto'], array_reverse($images))]);
	}

	public function galleryUpload()
	{
		/* A request over post_max_size arrives with no POST data at all, so say the photo is too large rather than "no access" */
		if (empty($_POST) && empty($_FILES) && (int) $this->input->server('CONTENT_LENGTH') > 0) {
			return $this->galleryJson(['status' => false, 'message' => 'This photo is larger than the server accepts (' . ini_get('post_max_size') . '). Choose a smaller photo.']);
		}

		$coc = $this->galleryCoc($this->input->post('coc_id'));

		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);

		$name = isset($_FILES['photo']['name']) ? $this->galleryName($_FILES['photo']['name']) : '';

		$this->galleryJson($this->galleryStore($coc['id'], ($name != '') ? $name : 'Photo'));
	}

	public function galleryCopy()
	{
		$image = $this->galleryImage($this->input->post('id'));

		if (!$image) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this photo.']);

		$name = pathinfo($image['original_name'], PATHINFO_FILENAME);

		$this->galleryJson($this->galleryStore($image['reference_id'], $this->galleryName($name . ' (edited).jpg')));
	}

	public function galleryRename()
	{
		$image 	= $this->galleryImage($this->input->post('id'));
		$name 	= $this->galleryName($this->input->post('name'));

		if (!$image) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this photo.']);
		if ($name == '') return $this->galleryJson(['status' => false, 'message' => 'Enter a photo name.']);

		$this->Image_library_model->action(['id' => $image['id'], 'original_name' => $name]);

		$this->galleryJson(['status' => true, 'name' => $name]);
	}

	public function galleryDelete()
	{
		$ids 	= (array) $this->input->post('ids');
		$images = [];

		foreach ($ids as $id) {
			$image = $this->galleryImage($id);

			if (!$image) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this photo.']);

			$images[] = $image;
		}

		foreach ($images as $image) {
			$this->Image_library_model->remove(['id' => $image['id']]);
			$this->Coc_Model->removeCocLogFiles($image['reference_id'], [$image['file_name']]);
		}

		$this->galleryJson(['status' => true]);
	}

	/* ---------- PSAN section of the Log COC page 06-11-2026 (Cocpsan_Model) ---------- */

	/* POST coc_id, psan_id: links an issued PSAN of this plumber to the draft COC */
	public function psanLink()
	{
		$coc 	= $this->galleryCoc($this->input->post('coc_id'));
		$psanid = (string) $this->input->post('psan_id');

		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);
		if (!ctype_digit($psanid)) return $this->galleryJson(['status' => false, 'message' => 'Select a PSAN to link.']);

		$this->load->model('Cocpsan_Model');
		$detail = $this->Cocpsan_Model->link($coc['id'], $this->getUserID(), (int) $psanid);
		if (!$detail) return $this->galleryJson(['status' => false, 'message' => 'This PSAN cannot be linked. Choose one of your issued PSANs.']);

		$this->galleryJson(['status' => true, 'linked' => $detail]);
	}

	/* POST coc_id */
	public function psanUnlink()
	{
		$coc = $this->galleryCoc($this->input->post('coc_id'));
		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);

		$this->load->model('Cocpsan_Model');
		if (!$this->Cocpsan_Model->unlink($coc['id'], $this->getUserID())) return $this->galleryJson(['status' => false, 'message' => 'The PSAN could not be unlinked. Try again.']);

		$this->galleryJson(['status' => true]);
	}

	/* POST coc_id, notice (file): the assessment notice the plumber issued, PDF, JPG or PNG up to 20 MB */
	public function psanNotice()
	{
		$coc 	= $this->galleryCoc($this->input->post('coc_id'));
		$file 	= isset($_FILES['notice']) ? $_FILES['notice'] : [];

		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);
		if (empty($file) || $file['error'] != UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) return $this->galleryJson(['status' => false, 'message' => 'The notice could not be uploaded.']);
		if ($file['size'] > 20 * 1024 * 1024) return $this->galleryJson(['status' => false, 'message' => 'The notice must be 20 MB or smaller.']);

		/* The real file type decides the extension, never the name the browser sent */
		$types 	= ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
		$mime 	= (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
		if (!isset($types[$mime]) || ($mime != 'application/pdf' && !getimagesize($file['tmp_name']))) return $this->galleryJson(['status' => false, 'message' => 'Upload a PDF, JPG or PNG file.']);

		$directory 	= 'assets/uploads/plumber/' . $this->getUserID() . '/log/';
		$fileName 	= 'psannotice_' . $coc['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $types[$mime];
		if (!is_dir(FCPATH . $directory) && !mkdir(FCPATH . $directory, 0755, true)) return $this->galleryJson(['status' => false, 'message' => 'The notice could not be stored.']);
		if (!move_uploaded_file($file['tmp_name'], FCPATH . $directory . $fileName)) return $this->galleryJson(['status' => false, 'message' => 'The notice could not be stored.']);

		$name = $this->galleryName($file['name']);
		$this->load->model('Cocpsan_Model');
		if (!$this->Cocpsan_Model->setNotice($coc['id'], $this->getUserID(), $fileName, $name != '' ? $name : 'Assessment notice')) {
			unlink(FCPATH . $directory . $fileName);
			return $this->galleryJson(['status' => false, 'message' => 'The notice could not be stored.']);
		}

		$this->galleryJson(['status' => true, 'notice' => ['name' => $name != '' ? $name : 'Assessment notice', 'url' => base_url() . $directory . $fileName]]);
	}

	/* POST coc_id */
	public function psanNoticeRemove()
	{
		$coc = $this->galleryCoc($this->input->post('coc_id'));
		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);

		$this->load->model('Cocpsan_Model');
		if (!$this->Cocpsan_Model->setNotice($coc['id'], $this->getUserID(), null, '')) return $this->galleryJson(['status' => false, 'message' => 'The notice could not be removed.']);

		$this->galleryJson(['status' => true]);
	}

	/* ---------- Log COC one-time code 10-11-2026 (same as Issue PSAN, psanstatement sendcode) ---------- */

	/* "E******@pirb.co.za" */
	private function otpMaskEmail($email)
	{
		$email = trim((string) $email);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return '';
		return substr($email, 0, 1) . '******' . substr($email, strrpos($email, '@'));
	}

	/* "083 *** 0000" */
	private function otpMaskMobile($mobile)
	{
		$mobile = preg_replace('/\D/', '', (string) $mobile);
		return strlen($mobile) >= 7 ? substr($mobile, 0, 3) . ' *** ' . substr($mobile, -4) : '';
	}

	/* POST coc_id, method = email | sms: the code is sent only by the chosen method. Same otp table and test mode as
	 * ajax/index/ajaxotp (system setting otp = 0 returns the code so it can be shown); ajaxotpverification checks it. */
	public function sendCode()
	{
		$coc 		= $this->galleryCoc($this->input->post('coc_id'));
		$method 	= (string) $this->input->post('method');
		$userdata 	= $this->getUserDetails();
		$userid 	= $this->getUserID();
		$mobile 	= str_replace([' ', '(', ')', '-'], '', trim((string) ($userdata['mobile_phone'] ?? '')));
		$email 		= trim((string) ($userdata['email'] ?? ''));

		if (!$coc) return $this->galleryJson(['status' => false, 'message' => 'You do not have access to this COC.']);
		if (!in_array($method, ['email', 'sms'], true)) return $this->galleryJson(['status' => false, 'message' => 'Choose where to receive the code.']);
		if ($method == 'email' && $this->otpMaskEmail($email) == '') return $this->galleryJson(['status' => false, 'message' => 'No registered email address was found on your profile.']);
		if ($method == 'sms' && $this->otpMaskMobile($mobile) == '') return $this->galleryJson(['status' => false, 'message' => 'No registered mobile number was found on your profile.']);

		$otp = rand(10000, 99999);
		if ($this->db->get_where('otp', ['user_id' => $userid])->num_rows() > 0) {
			$this->db->update('otp', ['otp' => $otp, 'mobile' => $mobile, 'email' => $email], ['user_id' => $userid]);
		} else {
			$this->db->insert('otp', ['otp' => $otp, 'mobile' => $mobile, 'email' => $email, 'user_id' => $userid]);
		}

		if ($method == 'email') {
			$body = 'Hi,<br>Please use the following OTP code to log COC ' . (int) $coc['id'] . ' on the Audit-IT website.<br>OTP code: ' . $otp . '<br>Best Regards<br>The PIRB Team<br>Tel: 0861 747 275<br>Email: info@pirb.co.za<br>Please do not reply to this email, as it will not be responded to.';
			$this->CC_Model->sentMail($email, 'OTP Verification', $body);
		} else {
			/* No email key, so sms() only sends the SMS */
			$this->sms(['no' => $mobile, 'msg' => 'One Time Password is ' . $otp, 'userid' => $userid]);
		}

		$settings = $this->Systemsettings_Model->getList('row');
		$this->galleryJson([
			'status' 	=> true,
			'sentto' 	=> $method == 'email' ? $this->otpMaskEmail($email) : $this->otpMaskMobile($mobile),
			'sample' 	=> ($settings && $settings['otp'] == '0') ? (string) $otp : ''
		]);
	}

	public function view($id)
	{
		$this->coclogaction(
			$id,
			['pagetype' => 'view', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumber/cocstatement/index/electroniccocreport/' . $id, 'noncompliancereport' => 'plumber/cocstatement/index/noncompliancereport/' . $id],
			['redirect' => 'plumber/cocstatement/index', 'userid' => $this->getUserID()]
		);
	}

	public function action($id)
	{
		/* Log COC one-time code: the registered contact details, masked for the delivery method choice */
		$userdata = $this->getUserDetails();

		$this->coclogaction(
			$id,
			['pagetype' => 'action', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumber/cocstatement/index/electroniccocreport/' . $id, 'noncompliancereport' => 'plumber/cocstatement/index/noncompliancereport/' . $id, 'otp_email_masked' => $this->otpMaskEmail($userdata['email'] ?? ''), 'otp_mobile_masked' => $this->otpMaskMobile($userdata['mobile_phone'] ?? '')],
			['redirect' => 'plumber/cocstatement/index', 'userid' => $this->getUserID()]
		);
	}



	// public function electroniccocreport($id)
	// {
	// 	$userid = $this->getUserID();

	// 	$file = FCPATH . 'assets/coc_reports/' . $userid . '/' . $id . '.pdf';

	// 	// If file not exists → generate first
	// 	if (!file_exists($file)) {
	// 		$this->pdfelectroniccocreport($id, $userid, $file);
	// 	}

	// 	// Stream file inline (for iframe)
	// 	header("Content-Type: application/pdf");
	// 	header("Content-Disposition: inline; filename=\"Electronic COC Report {$id}.pdf\"");
	// 	header("Content-Length: " . filesize($file));

	// 	readfile($file);
	// 	exit;
	// }

	// public function electroniccocreport($id)
	// {
	// 	$userid = $this->getUserID();

	// 	$file = FCPATH . 'assets/coc_reports/' . $userid . '/' . $id . '.pdf';

	// 	// Generate PDF if file does not exist or is empty
	// 	if (!file_exists($file) || filesize($file) <= 0) {
	// 		$this->pdfelectroniccocreport($id, $userid, $file);
	// 	}

	// 	// Stream PDF inline
	// 	if (file_exists($file) && filesize($file) > 0) {

	// 		header("Content-Type: application/pdf");
	// 		header("Content-Disposition: inline; filename=\"Electronic COC Report {$id}.pdf\"");
	// 		header("Content-Length: " . filesize($file));

	// 		readfile($file);
	// 		exit;
	// 	}

	// 	// PDF generation failed
	// 	set_flash_message('error','Unable to generate the Electronic COC PDF.');
	// 	redirect('plumber/cocstatement/index');
	// }

	// public function electroniccocreport($id)
	// {
	// 	$userid = $this->getUserID();

	// 	$file = FCPATH . 'assets/coc_reports/' . $userid . '/' . $id . '.pdf';

	// 	// Generate PDF if it does not exist
	// 	if (!file_exists($file)) {

	// 		$result = $this->pdfelectroniccocreport($id, $userid, $file);

	// 		if (!$result || !file_exists($file) || filesize($file) <= 0) {
	// 			set_flash_message('error', 'Unable to generate the Electronic COC PDF.');
	// 			redirect('plumber/cocstatement/index');
	// 		}
	// 	}

	// 	// Stream PDF inline if it exists and is not empty
	// 	if (file_exists($file) && filesize($file) > 0) {

	// 		header("Content-Type: application/pdf");
	// 		header("Content-Disposition: inline; filename=\"Electronic COC Report {$id}.pdf\"");
	// 		header("Content-Length: " . filesize($file));

	// 		readfile($file);
	// 		exit;
	// 	}

	// 	// PDF generation failed
	// 	set_flash_message('error', 'Unable to generate the Electronic COC PDF.');
	// 	redirect('plumber/cocstatement/index');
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
}
