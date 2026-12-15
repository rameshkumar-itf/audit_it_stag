

<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Index extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Coc_Ordermodel');

		$this->load->model('CC_Model');

		$this->load->model('Rates_Model');

		$this->load->model('Systemsettings_Model');

		$this->load->model('Plumber_Model');

		$this->load->model('Coc_Model');

		$this->load->model('Ordercomments_Model');

		$this->load->model('Stock_Model');

		$this->load->model('Company_Model');



		$this->checkUserPermission('7', '1');

	}

	

	public function index($id='')

	{

		$this->checkUserPermission('7', '2', '1');

		$deliverycard 	= $this->config->item('purchasecocdelivery');

		$coctype		= $this->config->item('coctype');

		

		$pagedata['closed_status'] = '';

		if($id!='' && $id!='closed'){

			/* [09-12-2026] An order can hold COCs and/or PSANs: COC orders open by coc_orders id as before,
			 * PSAN-only orders (no coc_orders row) by "psan-<psan_orders id>" */
			//$result = $this->Coc_Ordermodel->getCocorderList('row', ['id' => $id]);
			//$comments = $this->Ordercomments_Model->getCommentsList('all', ['order_id' => $id]);
			if(strpos($id, 'psan-')===0){
				$result = $this->Coc_Ordermodel->getDocumentOrderList('row', ['psan_order_id' => (int) substr($id, 5)]);
			}else{
				$result = $this->Coc_Ordermodel->getDocumentOrderList('row', ['id' => $id]);
			}

			$comments = (!empty($result['id'])) ? $this->Ordercomments_Model->getCommentsList('all', ['order_id' => $result['id']]) : [];

			

			if(!empty($result) && $result['coc_type']=='2'){ //[09-12-2026] !empty: no notice when the invoice is not found

				$stock = $this->Stock_Model->getRange($result['quantity']);

				if($stock!=''){

					$pagedata['stock'] = $stock;

				}

			} 



			if($comments){

				$pagedata['comments'] = $comments;

			}

			

			if($result){

				if ($result['type'] == '4') {

                    $pagedata['full_name'] = $result['company'];

                } else {

                    $pagedata['full_name'] = $result['name'] . ' ' . $result['surname'];

                }



				$pagedata['result'] = $result;

			}else{

				set_flash_message('error', 'No Record Found.');

				redirect('admin/cocstatement/cocorders/index'); 

			}

		} else if($id!='' && $id=='closed'){

			$pagedata['closed_status'] = 'closed';

		}

		

		if($this->input->post()){ //coc generation

			$this->checkUserPermission('7', '2', '1');



			$requestData 	= 	$this->input->post();	

			$user_id = $requestData['user_id'];

			$usersDetail = $this->Users_Model->getUserDetails('row', ['id' => $user_id]);

			$requestData['type'] 				= isset($usersDetail['type']) ? $usersDetail['type'] : '';


			/* 26/07/2023 */
			/*if(isset($requestData['type']) && $requestData['type']=='6'){

                $rates = $this->Rates_Model->getList('row', ['id' => '15']);

                $requestData['cost_value'] = $rates['amount'];

                $requestData['total_due']  = $requestData['cost_value'] + $requestData['delivery_cost'] +  $requestData['vat'];

            }*/
			// echo "<pre>";print_r($requestData);exit;
			// echo "<pre>";print_r($this->input->post());exit;
			if($this->input->post('submit')){

				/*echo "<br>"."second chekck";

                echo "<pre>";print_r($requestData);die;*/
                /* [09-12-2026] COC and/or PSAN order - same checks as the page, on the server.
                 * Type of COC (electronic/paper) and delivery work as before for resellers/companies; a new plumber order is electronic only.
                 * PSANs only for plumbers allowed to buy them (users_plumber.allow_psan), at most 50 per order (plumber Document Centre limit). */
                $isnew 		= (empty($requestData['inv_id']));
                $cocqty 	= isset($requestData['quantity']) ? (int) $requestData['quantity'] : 0;
                $psanqty 	= isset($requestData['psan_quantity']) ? (int) $requestData['psan_quantity'] : 0;
                $ordererror = '';

                if($cocqty > 0 && empty($requestData['coc_type'])) $ordererror = 'Please select the type of COC.';

                /* new plumber orders: electronic COCs only (whatever the plumber's coc_electronic flag) */
                if($ordererror=='' && $isnew && $cocqty > 0 && $requestData['type']=='3' && $requestData['coc_type']!='1') $ordererror = 'Plumber COC orders are electronic only.';

                if($ordererror=='' && ($cocqty < 0 || $psanqty < 0 || ($cocqty + $psanqty) < 1)) $ordererror = 'Please enter the number of COCs and/or PSANs to order.';

                if($ordererror=='' && $psanqty > 0){
                	$psanuser = ($requestData['type']=='3') ? $this->Plumber_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'usersplumber']) : [];

                	if(empty($psanuser['allow_psan'])) 		$ordererror = 'PSANs can only be ordered for plumbers who are allowed to purchase PSANs.';
                	else if($isnew && $psanqty > 50) 		$ordererror = 'You cannot order more than 50 PSANs at a time.';
                }

                if($cocqty <= 0) unset($requestData['coc_type'], $requestData['delivery_type']);

                if($ordererror!=''){
                	set_flash_message('error', $ordererror);
                	$editkey = !empty($requestData['order_id']) ? $requestData['order_id'] : (!empty($requestData['psan_order_id']) ? 'psan-'.$requestData['psan_order_id'] : '');
                	redirect('admin/cocstatement/cocorders/index'.((!$isnew && $editkey!='') ? '/index/'.$editkey : ''));
                }

                /* NEW CPD - 27/12/2022 */
                $requestData['rewards']		=   $this->Cpdtypesetup_Model->getRewardLevel($requestData['user_id']);

				$data 		=  	$this->Coc_Ordermodel->action($requestData);

				if($data){

					set_flash_message('success', 'Order saved successfully.');										

				}else{

					set_flash_message('error', 'Try Later.');

				}

					

				redirect('admin/cocstatement/cocorders/index'); 			

			} 

			

			if($this->input->post('allocate_certificate')){

				/* [09-12-2026] An order can hold COCs and/or PSANs. Each part is given out only while it is still pending
				 * (admin_status 0), so pressing Allocate again after a failed part does not give the other part out twice.
				 * PSANs first, so the invoice PDF made in the COC step below already has the PSAN numbers. */
				$cocorder 	= !empty($requestData['order_id']) ? $this->db->get_where('coc_orders', ['id' => $requestData['order_id']])->row_array() : [];
				$cocwanted 	= (!empty($cocorder) && $cocorder['admin_status']=='0');
				$psanwanted = !empty($requestData['psan_order_id']);

				$psandata 	= $psanwanted ? $this->Stock_Model->psanAction($requestData) : '';
				$psanorder 	= $psanwanted ? $this->db->get_where('psan_orders', ['id' => $requestData['psan_order_id']])->row_array() : [];
				$psaninvdesc = (!empty($psanorder)) ? ' and '.$psanorder['description'] : '';

				//$data 			=  	$this->Stock_Model->action($requestData);
				$data 			=  	$cocwanted ? $this->Stock_Model->action($requestData) : '';

				/* PSAN-only order: close the invoice and rebuild its PDF here (the COC step below does it otherwise) */
				if(!$cocwanted && $psandata && !empty($psanorder)){
					$this->db->update('invoice', ['order_status' => '1', 'description' => $psanorder['description']], ['inv_id' => $psanorder['inv_id']]);
					$this->cocreport($psanorder['inv_id'], 'PDF Invoice Plumber PSAN', ['partialdescription' => $psandata]);
				}



				if($data){

					$inv_id 		= $this->db->select('*')->from('coc_orders')->where(['id' => $requestData['order_id']])->get()->row_array();

					$userdata1		= $this->Plumber_Model->getList('row', ['id' => $requestData['user_id']], ['users', 'usersdetail']);

					$settingsdetail = $this->Systemsettings_Model->getList('row');

					

					if ($inv_id) {

						 if ($requestData['type'] == '4') {

                            $userdata1  = $this->Company_Model->getList('row', ['id' => $requestData['user_id'], 'type' => '4'], ['users', 'usersdetail']);

                            $pdf_title  = 'PDF Invoice Company COC';

                            $pdf_title1 = $userdata1['company_name'];

                        } elseif ($requestData['type'] == '6') {
                            //[30-11-2026] reseller - was looked up as a plumber (type 3)
                            $userdata1  = $this->Resellers_Model->getList('row', ['id' => $requestData['user_id']], ['users', 'usersdetail']);
                            $pdf_title  = 'PDF Invoice Reseller COC';
                            $pdf_title1 = $userdata1['company'] ?? '';

                        } else {

                            $userdata1  = $this->Plumber_Model->getList('row', ['id' => $requestData['user_id'], 'type' => '3'], ['users', 'usersdetail']);

                            //$pdf_title  = 'PDF Invoice Plumber COC';
                            $pdf_title  = (!empty($psanorder)) ? 'PDF Invoice Plumber COC and PSAN' : 'PDF Invoice Plumber COC'; //[09-12-2026]

                            $pdf_title1 = $userdata1['name'] . " " . $userdata1['surname'];

                        }


						$cocreport = $this->cocreport($inv_id['inv_id'], $pdf_title, ['partialdescription' => $data]);

						//[09-12-2026] the invoice description keeps the PSAN part (with its numbers) when the order has one
						//$this->db->update('invoice', ['order_status' => '1', 'description' => $inv_id['description'].' '.$data], ['inv_id' => $inv_id['inv_id']]);
						$this->db->update('invoice', ['order_status' => '1', 'description' => $inv_id['description'].' '.$data.$psaninvdesc], ['inv_id' => $inv_id['inv_id']]);

						$this->db->update('coc_orders', ['description' => $inv_id['description'].' '.$data], ['id' => $requestData['order_id']]);

						

						if($requestData['type']=='3'){

							$invoicedata = $this->db->select('*')->from('invoice')->where(['inv_id' => $inv_id['inv_id']])->get()->row_array();

							/* NEW DESIGN - Admin Notification - 09/11/2023 */
		                    $adminnotification = $this->Communication_Model->getList('row', ['id' => '8', 'msgstatus' => '1']);

		                    if($adminnotification || ($invoicedata['msg_track']!='0'))
		                    {		      
		                        $postdata['notification_id']    = '8';
		                        $postdata['plumber_id']         = $requestData['user_id'];

		                        $body    = [
		                                        '{Plumbers Name and Surname}'       => $pdf_title1,
		                                        '{order type}'             			=> $coctype[$invoicedata['coc_type']],
		                                        '{method of delivery}'      		=> isset($invoicedata['delivery_type']) ? $deliverycard[$invoicedata['delivery_type']]:'',
		                                        '{tracking number}'      			=> $invoicedata['tracking_no']
		                                   ];

		                        $postdata['body'] = serialize($body);

		                        $this->Communication_Model->admin_notification_action($postdata);
		                    }
		                    /* NEW DESIGN - Admin Notification - End */							

							if($invoicedata['email_track']!='0'){

								$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '8', 'emailstatus' => '1']);

						

								if($notificationdata){

									$body 	= str_replace(['{Plumbers Name and Surname}', '{order type}', '{method of delivery}', '{tracking number}'], [$pdf_title1, $coctype[$invoicedata['coc_type']],  $deliverycard[$invoicedata['delivery_type']], $invoicedata['tracking_no']], $notificationdata['email_body']);

									$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body);

								}

							}	

							

							if($invoicedata['sms_track']!='0'){

								if($settingsdetail && $settingsdetail['otp']=='1'){

									$smsdata 	= $this->Communication_Model->getList('row', ['id' => '8', 'smsstatus' => '1']);

						

									if($smsdata){

										$sms = str_replace(['{order type}', '{method of delivery}', '{tracking number}'], [$coctype[$invoicedata['coc_type']], $deliverycard[$invoicedata['delivery_type']], $invoicedata['tracking_no']], $smsdata['sms_body']);

										$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);

									}

								}

							}							
							

							$template = $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();

							$orders = $this->db->select('*')->from('coc_orders')->where(['user_id' => $requestData['user_id']])->order_by('id','desc')->get()->row_array();


							/* NEW DESIGN - Admin Notification - 09/11/2023 */
		                    $adminnotification = $this->Communication_Model->getList('row', ['id' => '17', 'msgstatus' => '1']);

		                    if($adminnotification || isset($requestData['msg_coc_track']))
		                    {
		                        $postdata['notification_id']    = '17';
		                        $postdata['plumber_id']         = $requestData['user_id'];
		                        
		                        $body    = [
		                                        '{Plumbers Name and Surname}'       => $userdata1['name']." ".$userdata1['surname'],
		                                        '{date of purchase}'             	=> !empty($orders['created_at']) ? date("d-m-Y", strtotime($orders['created_at'])) :'-',
		                                        '{Number of COC}'      				=> $orders['quantity'],                                    
		                                        '{COC Type}'      					=> $this->config->item('coctype')[$orders['coc_type']]
		                                   ];

		                        $postdata['body'] = serialize($body);

		                        $this->Communication_Model->admin_notification_action($postdata);
		                    }
		                    /* NEW DESIGN - Admin Notification - End */



							if(isset($requestData['email_coc_track'])){								

								$cocTypes = $orders['coc_type'];

								$mail_date = !empty($orders['created_at']) ? date("d-m-Y", strtotime($orders['created_at'])) : '-';

								 

								

								$array1 = ['{Plumbers Name and Surname}','{date of purchase}', '{Number of COC}','{COC Type}'];

								$array2 = [$userdata1['name']." ".$userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];



								$body = str_replace($array1, $array2, $template['email_body']);



								if ($template['email_active'] == '1') {



									$this->CC_Model->sentMail($userdata1['email'],$template['subject'],$body,$cocreport);

								}

							}

							

							if(isset($requestData['sms_coc_track'])){

								if($settingsdetail && $settingsdetail['otp']=='1'){

									$smsdata 	= $this->Communication_Model->getList('row', ['id' => '17', 'smsstatus' => '1']);

									

									if($smsdata){

										$sms = str_replace(['{number of COC}'], [$orders['quantity']], $smsdata['sms_body']);

										$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);

									}

								}

							}

						}

					}

					//set_flash_message('success', 'Order allocated successfully.');

				}

				//else{
				//	set_flash_message('error', 'Try Later.');
				//}

				/* [09-12-2026] message covers both parts */
				if(($cocwanted && !$data) || ($psanwanted && !$psandata)){
					$failed = [];
					if($cocwanted && !$data) 		$failed[] = 'COCs';
					if($psanwanted && !$psandata) 	$failed[] = 'PSANs';
					set_flash_message('error', 'The '.implode(' and ', $failed).' could not be allocated. Try Later.');
				}else if(!$cocwanted && !$psanwanted){
					set_flash_message('error', 'Try Later.');
				}else{
					set_flash_message('success', 'Order allocated successfully.');
				}

				redirect('admin/cocstatement/cocorders/index');

			}

		}



		$userid 					=	$this->getUserID();

		$userdata					= 	$this->getUserDetails();	

		$pagedata['notification'] 	= 	$this->getNotification();

		$pagedata['province'] 		= 	$this->getProvinceList();

		$pagedata['adminstock'] 	= 	$this->Stock_Model->getadminstock();

		$pagedata['checkpermission'] = $this->checkUserPermission('7', '2');

		
		$pagedata['userid']			= 	$userid;

		$pagedata['userdata']		= 	$userdata;

		$pagedata['deliverycard']	= 	$deliverycard; 

		$pagedata['coctype']		= 	$coctype;

		$pagedata['settings']		= 	$this->Systemsettings_Model->getList('row');

		$pagedata['cocpaperwork']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocpaperwork')]);

		$pagedata['cocelectronic']	=	$this->Rates_Model->getList('row', ['id' => $this->config->item('cocelectronic')]);

		$pagedata['cocsupplier']	=	$this->Rates_Model->getList('row', ['id' => '15']); /* 26/07/2023 */

		$pagedata['postage']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('postage')]);

		$pagedata['couriour']		= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('couriour')]);

		$pagedata['collectedbypirb']= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('collectedbypirb')]);

		$pagedata['psan']			= 	$this->Rates_Model->getList('row', ['id' => $this->config->item('psan')]); /* [09-12-2026] PSAN rate (27), as the plumber Document Centre */

		$pagedata['psan_purchase_max']	= 	50; /* [09-12-2026] same limit as the plumber Document Centre */

		$pagedata['cocabletoallocate']= $this->Coc_Ordermodel->getCocAvailable($userid);

		$pagedata['customview'] 	= 	$this->load->view('common/custom',  '', true);

		

		$data['plugins']			= 	['validation', 'datepicker','datatables', 'datatablesresponsive', 'sweetalert'];

		$data['content'] 			= 	$this->load->view('admin/cocstatement/cocorders/index', (isset($pagedata) ? $pagedata : ''), true);

		

		$this->layout2($data);

	}





	public function DTCocOrder()

	{ 

		$post 			= $this->input->post();



		/* [09-12-2026] one row per invoice: COC and/or PSAN order */
		//$totalcount 	= $this->Coc_Ordermodel->getCocorderList('count', ['status' => [$post['admin_status']]]+$post);
		//$results 		= $this->Coc_Ordermodel->getCocorderList('all', ['status' => [$post['admin_status']]]+$post);
		$totalcount 	= $this->Coc_Ordermodel->getDocumentOrderList('count', $post);

		$results 		= $this->Coc_Ordermodel->getDocumentOrderList('all', $post);

		//echo "<pre>";print_r($post);die;

		// print_r($this->db->last_query());die;

		$checkpermission	=	$this->checkUserPermission('7', '2');



		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){



				$payment_status_1 = isset($this->config->item('payment_status')[$result['status']]) ? $this->config->item('payment_status')[$result['status']] : '';				

				$coctype = isset($this->config->item('coctype')[$result['coc_type']]) ? $this->config->item('coctype')[$result['coc_type']] : '';

				$deliverytype = isset($this->config->item('purchasecocdelivery')[$result['delivery_type']]) ? $this->config->item('purchasecocdelivery')[$result['delivery_type']] : '';

				if($result['type']=='6' || $result['type'] == '4'){

					$name = $result['company'];

				} else {

					$name = $result['name']." ".$result['surname'];					

				}



				if($checkpermission){

					$action = 	'<div class="table-action">

									<a href="'.base_url().'admin/cocstatement/cocorders/index/index/'.(($result['id']!='') ? $result['id'] : 'psan-'.$result['psan_order_id']).'" data-toggle="tooltip" data-placement="top" title="Edit">

									<i class="fa fa-pencil-alt"></i></a>																	

								</div>';

				}else{

					$action = '';

				}



				$totalrecord[] 	= 	[

										//'id' 			=> 	$result['id'],
										'id' 			=> 	($result['id']!='') ? $result['id'] : 'PSAN '.$result['psan_order_id'], //[09-12-2026] PSAN-only order: its psan_orders id

										'user_id' 		=> 	$name,

										'description' 	=> 	$result['description'],

										'coc_type' 		=> 	$coctype,

										'delivery_type'	=> 	$deliverytype,

										'quantity' 		=> 	($result['quantity']!='') ? $result['quantity'] : 0,

										'psan_quantity'	=> 	($result['psan_quantity']!='') ? $result['psan_quantity'] : 0, //[09-12-2026]

										'status' 		=> 	$payment_status_1,

										'inv_id' 		=> 	$result['inv_id'],

										'internal_inv' 	=> 	$result['internal_inv'],									

										'created_at'	=> 	!empty($result['created_at']) ? date('d-m-Y', strtotime($result['created_at'])) : '-',

										'address' 		=> 	$result['address'],

										'tracking_no' 	=> 	$result['tracking_no'],																	

										'action'		=> 	$action														

									];



				

			}



			foreach ($totalrecord as $key => $value) {

				if($post['admin_status']=='closed'){

					unset($totalrecord[$key]['action']);	

				}

			}

			

		}

		

		$json = array(

			"draw"            => intval($post['draw']),   

			"recordsTotal"    => intval($totalcount),  

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);

		

	}



	public function add_comments()

	{ 

		$post = $this->input->post();		

		$data 	=   $this->Ordercomments_Model->action($post);

		

		echo json_encode($data);

	}



	/* [09-12-2026] Order form: can the chosen plumber be given PSANs (users_plumber.allow_psan)? Kept here so the shared
	 * user search (custom.js userautocomplete) is unchanged. The save step checks the same. */
	public function allowpsan()
	{
		$userid = (int) $this->input->post('user_id');
		$result = $userid ? $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3'], ['users', 'usersdetail', 'usersplumber']) : [];
		$allow 	= !empty($result['allow_psan']) ? '1' : '0';

		echo json_encode(['status' => '1', 'message' => '', 'result' => ['allow_psan' => $allow]]);
	}



}

