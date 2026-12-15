<?php
//balasankar
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/dompdf/autoload.inc.php';

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Renewal_Model');
        $this->load->model('Auditor_Model');
        $this->load->model('CC_Model');
        $this->load->model('Systemsettings_Model');
    }

    public function index($pagestatus = '', $id = '')
    {
        $pagedata['permission']    = $this->checkUserPermission('52', '2');
        $pagedata['notification']  = $this->getNotification();
        $pagedata['provincelist']  = $this->getProvinceList();
        $pagedata['invoicestypes'] = $this->config->item('invoicestypes');
        $pagedata['msggrp']        = $this->config->item('messagegroup');
        $data['plugins']           = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
        $data['content']           = $this->load->view('admin/accounts/manualinvoices/index', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function checkInvoiceWarnings()
    {
        $post = $this->input->post();

        $id = $post['user_id'];

		$lineItems = $this->input->post('line_item');
		$lineItems = is_array($lineItems) ? $lineItems : [];
        
        $userdata1					= $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber']);
        $unpaidCount                = $this->db->where('user_id', $id)->where_in('inv_type', [2,3,4])->where('status', '0')->count_all_results('invoice');
		//$invoicedetails				= $this->Accounts_Model->getInvdeatils('row', ['user_id' => $id, 'inv_types' => ['2', '3', '4']]);


        $expirydate    = $userdata1['expirydate'];
        $plumberstatus = $userdata1['plumberstatus'];
        $current_date  = date("Y-m-d");

        // Timestamps for comparisons
        $expirydateminus90  = strtotime($expirydate . ' -90 days');
        $current_timestamp  = strtotime($current_date);
        $expiry_timestamp   = strtotime($expirydate);

        $warnings = [];

        if ($current_timestamp <= $expiry_timestamp && $current_timestamp <= $expirydateminus90) {
            $warnings[] = "Plumber Renewal is more than 3 months away.";
        }

      
        if($unpaidCount > 0) {
            $warnings[] = "Plumber has {$unpaidCount} Unpaid Renewal Invoice(s).";
        }

        if ($current_date > $expirydate && !in_array(5, $lineItems)) {
            $warnings[] = "Plumber has passed renewal date - Late Renewal should apply.";
        }

        if (!empty($warnings)) {
            echo json_encode([
                'status'   => 'warn',
                'warnings' => $warnings
            ]);
        } else {
            echo json_encode([
                'status' => 'success'
            ]);
        }



    }

    // Plumber Reg number search
	public function userRegDetails()
	{


		$postData = $this->input->post();
		$data = []; 

		if($postData['type'] == 3)
		{

			$postData['plumbernull']= 'plumbernull';

			$data 	=   $this->Plumber_Model->autosearchPlumberReg($postData);

		}

    	if(!empty($data) && count($data)>0) {

		?>

			<ul id="name-list">

                <?php

                	foreach($data as $key=>$val) {

						$reg_no = $val['registration_no'] ?? '';

						$name_surname  = trim(($val['name'] ?? '') . ' ' .($val['surname'] ?? ''));
						$plumberstatus = $val['plumberstatus'] ?? '';

                ?>

                <li onClick="selectuser('<?php echo $reg_no; ?>','<?php echo $val["id"]; ?>','<?php echo $name_surname; ?>','<?php echo $plumberstatus; ?>');"><?php echo $name_surname; ?></li>

                <?php } ?>

			</ul>

        <?php 	} 

	}

    
	public function manualtriggerinvoice()
	{

		$post 		= $this->input->post();
		$data = [];

		$userid = $post['user_id'];
        $selectedItems = isset($post['line_item']) ? $post['line_item'] : [];

        if (!is_array($selectedItems)) {
            $selectedItems = explode(',', $selectedItems);
        }

        $addCardFee = in_array('2', $selectedItems) || in_array(2, $selectedItems);
        $addLateFee = in_array('5', $selectedItems) || in_array(5, $selectedItems);
        

        $result = $this->Accounts_Model->getDetails($userid);
        $settings 	= $this->Systemsettings_Model->getList('row');

		$adminid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$fileName 	= base_url() . 'admin/plumber/index/triggerrenewal';
		$log 		= '';

		foreach ($result as $data) {

			$designation 		= $data['designation'];
			$renewal_date1 		= $data['expirydate'];

			if (!empty($renewal_date1)) {
				$rdate = strtotime($renewal_date1);
				$new_date = strtotime('+1 year', $rdate);
				$renewal_date = date('d/m/Y', $new_date);
			} else {
				$renewal_date = '-';
			}


			$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);


            $otherfee = [];

            if($addCardFee)
            {
                $otherfee = $this->invoiceotherfee($userdata1,true);

            }


            /* Generate Renewal Invoice  */

			$result = $this->Renewal_Model->updatedata($userid, $designation, '2', '', '', $otherfee, 'triggerinv_available');

			$invoice_id = $result['invoice_id'];

			// $cocorder_id = $result['cocorder_id'];



			$log	.= $userid . '-' . $invoice_id . '-' . !empty($renewal_date1) ? date('d-m-Y', strtotime($renewal_date1)) : '00-00-0000' . PHP_EOL;



			if ($invoice_id) {

				$inv_id 			= $invoice_id;

				$orders = $this->db->select('inv_id, created_at')->from('invoice')->where('inv_id', $invoice_id)->get()->row_array();				
				$lateamount_data = $this->db->select('amount')->from('rates')->where(['id' => 10])->get()->row_array();	

				$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);

				$lateamount = $lateamount_data['amount'];
				$vat_lateamount = round(($lateamount * $settings["vat_percentage"]) / 100,2);

				$total_lateamount = round($lateamount + $vat_lateamount,2);

				/** added on 22-06-2026 end */

				$designation 	= $this->config->item('designation2')[$rowData['designation']];


				$desc_line 			= $this->db->select('description')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();
				$description_line  	= $desc_line['description'];

				if($description_line == '') {
					$items['description'] = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
					$this->db->update('invoice_line_items', $items, ['inv_id' => $inv_id, 'type' => '1']);
				}


				// if ($renewal_date1 >= $datetime) {

				// 	$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);/* NEW CPD - 27/12/2022 */
				
                // } else {

                    if ($addLateFee) {

                        $settings_vatPer = $settings["vat_percentage"];
                        $latediscount = 0;
                        $vat_lateamount = 0;
                        $latesubtotalamount = $lateamount;
                        if ($lateamount > 0) {
                            $vat_lateamount = ($lateamount / 100) * $settings_vatPer;			
                        }

                        $new_total = $lateamount + $vat_lateamount;
                        $late_amt_line 	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '5')->get()->row_array();

                        if ($late_amt_line == '') {
                            $lineitems['inv_id'] 		= $inv_id;
                            $lineitems['type'] 			= '5';
                            $lineitems['description'] 	= 'Late Renewal Fee';
                            $lineitems['quantity'] 		= '1';
                            $lineitems['cost_value'] 	= $lateamount;
                            $lineitems['total'] 		= $lateamount;
                            $this->db->insert('invoice_line_items', $lineitems);
                        }

					    $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'latesubtotalamount' => $latesubtotalamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $new_total, 'latediscount' => $latediscount, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'Renewal Fee '] + $otherfee);

                    }else{

                        $this->db->where('inv_id', $inv_id)->where('type', '5')->delete('invoice_line_items');

                        $cocreport = $this->cocreport($inv_id,'PDF Invoice Plumber COC',['description'   => 'PIRB year renewal fee for '.$designation.' for '.$rowData['username'].' '.$rowData['surname'].', registration number '.$rowData['registration_no'],'mode'          => $this->settings['cpd_mode'],'discount_text' => 'Renewal Fee'] + $otherfee);
                    }

				//}

				$mail_date = !empty($orders['created_at']) ? date("d-m-Y", strtotime($orders['created_at'])) : '-';
				
				/* NEW DESIGN - Admin Notification - 09/11/2023 */
				$adminnotification = $this->Communication_Model->getList('row', ['id' => '16', 'msgstatus' => '1']);

				if ($adminnotification) {
					$postdata['notification_id']    = '16';
					$postdata['plumber_id']         = $userid;

					$body    = [
						'{Plumbers Name and Surname}'   => $userdata1['name'] . " " . $userdata1['surname'],
						'{invtype}' 					=> $this->config->item('invtype')[2]
					];

					$postdata['body'] = serialize($body);

					$this->Communication_Model->admin_notification_action($postdata);
				}
				/* NEW DESIGN - Admin Notification - End */

				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '16', 'emailstatus' => '1']);


				if ($notificationdata) {

					$array1 = ['{Plumbers Name and Surname}','{invtype}'];

					$inv_type = 2;

					$array2 = [$userdata1['name'] . " " . $userdata1['surname'],$this->config->item('invtype')[$inv_type]];


					$body 	= str_replace($array1, $array2, $notificationdata['email_body']);

					$this->CC_Model->sentMail($userdata1['email'], $notificationdata['subject'], $body, $cocreport);

					// test

					$this->CC_Model->sentMail('rameshkumar@itflexsolutions.com', $notificationdata['subject'], $body, $cocreport);
					/*** Start - 23/08/2022 ***/

					$this->db->select('*')->from('invoice')->where('inv_id', $invoice_id);
					$invoice_query = $this->db->get();

					if ($invoice_query->num_rows() > 0) {
						$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $userid, 'type' => '1', 'message' => 'Manually generated renewal invoice - ' . $invoice_id]);
					} else {
						$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Manually generated renewal invoice', $invoice_id);
					}
					/*** End ***/
				}


				if ($settings && $settings['otp'] == '1') {

					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '1', 'smsstatus' => '1']);



					if ($smsdata) {

						$sms = $smsdata['sms_body'];

						$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
					}
				}
			}

			$log = [

				'plumber_id' 	=> $userid,

				'admin_id' 		=> $adminid,

				'type' 			=> '1',

				'url' 			=> $fileName,

				'created_at' 	=> $datetime

			];

			$this->db->insert('trigger_renewal_log', $log);
		}

		echo json_encode([
            'status' => 'success',
            'invoice_id' => $invoice_id
        ]);
	}

	public function invoiceotherfee($userdata1, $manual = false)
	{

		$otherfee 		= [];

		$settings 		= $this->Systemsettings_Model->getList('row');

		$designation 	= explode(',', $settings['renewal_card']);



		// if($userdata1['registration_card']=='1' && $settings['renewal_card'] =='1'){

		if (($manual ||$userdata1['registration_card'] == '1') && in_array($userdata1['designation'], $designation)) {



			$otherfee['cardfee'] = $this->getRates($this->config->item('cardfee'));

			if ($settings['renewal_delivery'] == '1') {

				if ($userdata1['delivery_card'] == '1') {

					$otherfee['deliveryfee'] 	= $this->getRates($this->config->item('postage'));

					$otherfee['deliverycard'] 	= '1';
				} elseif ($userdata1['delivery_card'] == '2') {

					$otherfee['deliveryfee'] 	= $this->getRates($this->config->item('couriour'));

					$otherfee['deliverycard'] 	= '2';
				}
			}
		}

		$specialisations = array_filter(explode(',', $userdata1['specialisations']));

		if ((count($specialisations) > 0) && $settings['renewal_specialization'] == '1') {

			$otherfee['specialisationsfee'] = $this->getRates($this->config->item('specializationfee'));

			$otherfee['specialisationsqty'] = count($specialisations);
		}


		return $otherfee;
	}  


}