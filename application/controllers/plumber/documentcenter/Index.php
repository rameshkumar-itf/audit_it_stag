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
		$this->load->model('Purchasedoc_Model');
		$this->load->model('Psan_Model');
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

		$pagedata['cocelectronic']	= $this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);
		$pagedata['psan'] 			= $this->Rates_Model->getList('row', ['id' => $this->config->item('psan')]);

		$orderquantity 				= $this->Coc_Ordermodel->getCocorderList('all', ['admin_status' => ['0'], 'userid' => $userid]);
		$pagedata['userorderstock']	= array_sum(array_column($orderquantity ?? [], 'quantity'));
		$pagedata['reward']			= $this->Cpdtypesetup_Model->getRewardLevel($userid);
		$pagedata['result'] 		= $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['usersdetail']);
		$pagedata['customview'] 	= $this->load->view('common/custom',  '', true);
		$pagedata['first_electronic'] = $this->Coc_Ordermodel->getFirstElectronicPurchaseDate($userid);

		$pagedata['headertitle'] 			= 'Document center';
		$pagedata['coc_tab_counts'] = $this->Coc_Model->getCocStatementCounts($userid);
		$pagedata['psan_tab_counts'] = $this->Psan_Model->getStatementCounts($userid);
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			= $this->load->view('plumbers/plumber/documentcenter/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout($data);
	}

	public function DTCocStatement()
	{
		$userid 		= $this->getUserID();
		$post 			= $this->input->post();
		$totalcount 	= $this->Coc_Model->getCOCList('count', ['user_id' => $userid, 'coc_status' => ['2', '4', '5', '7', '10']] + $post, ['coclog', 'coclogprovince', 'coclogcity', 'coclogsuburb', 'coclogcompany', 'reseller', 'resellerdetails']);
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

				/* COC Documents design 02-11-2026 */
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

	public function DTPsanStatement()
	{
		$userid 		= $this->getUserID();
		$post 			= (array) $this->input->post();
		$params 		= ['user_id' => $userid, 'documentlist' => true] + array_intersect_key($post, array_flip(['psanstatus', 'documentstartdate', 'documentenddate', 'search', 'order', 'start', 'length']));
		$totalcount 	= $this->Psan_Model->getPSANList('count', $params, ['psanlog']);
		$results 		= $this->Psan_Model->getPSANList('all', $params, ['psanlog', 'psanlogcity', 'psanlogsuburb']);

		/* Restricted plumbers (psidconfig) can only view issued PSANs, same as COCs */
		$userdata1 		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$restricted 	= in_array($userdata1['plumberstatus'], (array) $this->config->item('psidconfig'));

		$allow_psan        = isset($userdata1['allow_psan']) ? $userdata1['allow_psan'] : '0';

		$statusdisplay = [
			'2'  => ['Issued', 'state-logged'],
			'4'  => ['Available', 'state-available'],
			'5'  => ['Available', 'state-available'],
			'7'  => ['Cancelled', 'state-cancelled'],
			'10' => ['Expired', 'state-expired']
		];
		$buttonstyle = 'style="font-size:10px; color: #9ca3af; border-color: #6c757d;"';

		$totalrecord = [];
		foreach ($results as $result) {
			$timestamp 	= !empty($result['allocation_date']) ? strtotime($result['allocation_date']) : false;
			$assessment = (!empty($result['pl_assessment_date']) && $result['pl_assessment_date'] != '1970-01-01') ? strtotime($result['pl_assessment_date']) : false;
			$status 	= $statusdisplay[$result['psan_status']];
			$action 	= '';
			$location 	= $this->Psan_Model->location($result);

			// if ($result['psan_status'] == '2') {
			// 	$action = '<a class="btn btn-sm btn-no-hover" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/view/' . $result['id'] . '">View PSAN</a>';
			// } elseif (!$restricted && in_array($result['psan_status'], ['4', '5'])) {
			// 	$action = '<a class="btn btn-sm btn-no-hover" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/action/' . $result['id'] . '">Continue PSAN</a>';
			// }

			if ($result['psan_status'] == '2') {
				$action = '<a class="btn btn-sm btn-no-hover ' . (!$allow_psan ? 'disabled' : '') . '" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/view/' . $result['id'] . '" ' . (!$allow_psan ? 'aria-disabled="true" tabindex="-1" onclick="return false;"' : '') . '>View PSAN</a>';

			} elseif (!$restricted && in_array($result['psan_status'], ['4', '5'])) {
				$action = '<a class="btn btn-sm btn-no-hover ' . (!$allow_psan ? 'disabled' : '') . '" ' . $buttonstyle . ' href="' . base_url() . 'plumber/psanstatement/index/action/' . $result['id'] . '" ' . (!$allow_psan ? 'aria-disabled="true" tabindex="-1" onclick="return false;"' : '') . '>Continue PSAN</a>';
			}

			$totalrecord[] = [
				'psanno' 		=> 'PSAN-' . ($timestamp ? date('Y', $timestamp) . '-' : '') . str_pad($result['id'], 3, '0', STR_PAD_LEFT),
				'status_label' 	=> $status[0],
				'status_class' 	=> $status[1],
				'owner' 		=> !empty($result['pl_name']) ? html_escape($result['pl_name']) : '----',
				'location' 		=> $location != '' ? html_escape($location) : '----',
				'date_display' 	=> $assessment ? date('d/m/Y', $assessment) : '----',
				'linked_coc' 	=> ($result['psan_status'] == '2' && !empty($result['pl_coc_id'])) ? 'COC ' . (int) $result['pl_coc_id'] : '',
				'has_action' 	=> ($action != ''),
				'action' 		=> '<div class="table-action">' . ($action != '' ? $action : '<span class="statement-unavailable">Unavailable</span>') . '</div>'
			];
		}

		echo json_encode([
			"draw"            => isset($post['draw']) ? intval($post['draw']) : 0,
			"recordsTotal"    => intval($totalcount),
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord
		]);
	}

	/* [07-12-2026] PayFast signature for the purchase form (documentcenter + psanstatement views), same as git version */
	public function payfastsign()
	{
		$post = $this->input->post();

		if (empty($post)) return $this->returnJson(['status' => false]);

		$signature 	= $this->Purchasedoc_Model->formSignature($post);

		$this->returnJson(['status' => true, 'signature' => $signature]);
	}

	private function returnJson($data)
	{
		echo json_encode($data);
	}

	public function paymentsuccess()
	{
		/* docs = what the page sent to PayFast (coc, psan or both); only picks the message */
		$docs 		= array_intersect(explode(',', (string) $this->input->get('docs')), ['coc', 'psan']);
		$messages 	= ['coc,psan' => 'COC and PSAN purchased successfully.', 'coc' => 'COC purchased successfully.', 'psan' => 'PSAN purchased successfully.'];
		$key 		= implode(',', array_values(array_intersect(['coc', 'psan'], $docs)));
		set_flash_message('success', isset($messages[$key]) ? $messages[$key] : 'COC Purchase Sucessfully.');
		redirect('plumber/documentcenter/index');
	}

	public function paymentnotify()
	{
		header('HTTP/1.0 200 OK');
		flush();

		$result = $_POST;		

    		$subject = 'Payment Notification frorm purchasecoc';
    		$message = 'Payment Result: ' . json_encode($_POST);

    		// Send email
		$this->CC_Model->sentMail('rameshkumar@itflexians.com', $subject,$message);

		$this->Purchasedoc_Model->purchasedoc($result);

		// $this->Coc_Model->purchasecoc($result);
		
	}

	public function paymentcancel()
	{
		echo "Your Payment Is Cancelled.";
		redirect('plumber/documentcenter/index');
	}
	


}
