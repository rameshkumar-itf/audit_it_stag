<?php
//balasankar
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/dompdf/autoload.inc.php';

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Regenerate_Invoices_Model');
        $this->load->model('Auditor_Model');
        $this->load->model('CC_Model');/* 09/10/2024 */
        $this->load->model('Systemsettings_Model');
    }

    public function index($pagestatus = '', $id = '')
    {
        $pagedata['permission']    = $this->checkUserPermission('38', '2');
        $pagedata['notification']  = $this->getNotification();
        $pagedata['provincelist']  = $this->getProvinceList();
        $pagedata['invoicestypes'] = $this->config->item('invoicestypes');
        $pagedata['msggrp']        = $this->config->item('messagegroup');
        $data['plugins']           = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
        $data['content']           = $this->load->view('admin/accounts/regenerateinvoices/index', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function DTAccounts()
    {
        $post = $this->input->post();

        if ($post['invoicestype'] == '1') {
            $post['type']     = ['3', '4'];
            $post['inv_type'] = '1';
        } elseif ($post['invoicestype'] == '2') {
            $post['Renewal'] = 'Renewal';
        } elseif ($post['invoicestype'] == '3') {
            $post['type'] = '5';
        }elseif ($post['invoicestype'] == '4') {
            $post['type'] = '6';
        }elseif ($post['invoicestype'] == '5') {
            $post['Registration'] = 'Registration';
        }
        
        $post['invstatus'] = ['0','1'];

        //edit
        $totalcount = $this->Regenerate_Invoices_Model->getInvoiceList('count', $post);
        $results    = $this->Regenerate_Invoices_Model->getInvoiceList('all', $post);
        // echo $this->db->last_query();die();

        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                // print_r($result);

                $originalDate = isset($result['created_at']) && $result['created_at'] != '1970-01-01' && $result['created_at'] != '0000-00-00' ? date('d-m-Y', strtotime($result['created_at'])) : '';

                if ($result['total_cost'] != '') {
                    $amt = $this->config->item('currency') . ' ' . $result['total_cost'];
                } else {
                    $amt = $result['total_cost'];
                }

                if ($result['name']) {
                    $name = $result['name'] . ' ' . $result['surname'];
                } else {
                    $name = $result['company_name'];
                }

                $totalrecord[] = [
                    'inv_id'      => $result['inv_id'],
                    'created_at'  => $originalDate,
                    'name'        => $name,
                    'description' => $result['description'],
                    'action'      => '
                    <div class="col-md-6">
                        <input type="checkbox" class="checkbox" name="selector[]" value="' . $result['inv_id'] . '" data-value="' . $result['user_id'] . '">
                    </div>
                    ',
                ];
            }
        }
        // print_r($totalrecord);exit();
        $json = array(
            "draw"            => intval($post['draw']),
            "recordsTotal"    => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecord,
        );

        echo json_encode($json);
    }

    public function get_invoicetype()
    {
        $post   = $this->input->post();
        // print_r($post);exit();
        $data   = [
                    'start_invoice_range'   => $post['id'],
                    'end_invoice_range'     => $post['id'],
                ];
        $result = $this->Regenerate_Invoices_Model->getInvoiceList('row', $data);
        // print_r($result);exit();
        $type   = [];
        if ($result) {
            $type   = [
                        'inv_type'  => $result['inv_type'],
                    ];
        }
        echo json_encode($type);
        
    }

    public function regenerateinvoice()
    {
        $post = $this->input->post();
        // echo 'hi';
        $invoice_ids = $post['id'];
        $invoice_arr = explode(",", $invoice_ids);

        $user_ids   = $post['user_id'];
        $userid_arr = explode(",", $user_ids);

        $lineitems  = $post['line_item'];
        $lineitems_arr  = explode(",", $lineitems);
        $inv_line_arr   = [];
        
        $adminid  = $this->getUserID();
        $datetime = date('Y-m-d H:i:s');
        $date     = date('Y-m-d');
        $fileName = base_url() . 'admin/accounts/regenerateinvoices/index';
        $types    = array(2, 3, 4);
        $log_data = [];
        $settings 	= $this->Systemsettings_Model->getList('row');

        if (!empty($lineitems)) {
            foreach($lineitems_arr as $line) {
                $type   = $this->config->item('otherfee')[$line];
                array_push($inv_line_arr,$type);
            }
            $log_data   = [
                            'user_id'           => $adminid,
                            'cardfee'           => in_array('2',$lineitems_arr) ? '1' : '0',
                            'specialisationsfee'=> in_array('4',$lineitems_arr) ? '1' : '0',
                            'latesubtotalamount'=> in_array('5',$lineitems_arr) ? '1' : '0',
                            'assessmentfee'     => in_array('6',$lineitems_arr) ? '1' : '0',
                            'created_at'        => $datetime,
                        ];
        }
        $request['created_at']   = $datetime;
        $request['invoice_date'] = $date;

        $invoice_count = count($invoice_arr);
        if ($invoice_ids) {
            for ($i = 0; $i < $invoice_count; $i++) {
                $inv_id = $invoice_arr[$i];
                $userid = $userid_arr[$i];
                if (!empty($lineitems)) {
                    $log_data['inv_id'] = $inv_id;
                    $removal_trace      = $this->db->insert('line_items_removal_trace', $log_data);
                }
                // Changed description Renewal for type  by SKR [27-05-2024] 
                $results = $this->Regenerate_Invoices_Model->getInvoiceList('row', ['id' => $inv_id]);
                // print_r($results);exit();
                if($results['inv_type']=='4'){
        
                    $request['description'] 	= 'Late Renewal Fee';
                }
                if ($results['inv_type'] == '1' && ($results['type'] == '3' || $results['type'] == '4')) {
                    // echo "first";exit();
                    $result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);
                    $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC',['mode' => $this->settings['cpd_mode'],'discount_text'=>'COC cost ']);/* NEW CPD - 28/02/2023 */

                } elseif ($results['inv_type'] == '6' || $results['type'] == '5') { 
                    // Handle audit review invoices on 26-05-2026
                    $request['inv_type'] = '6';
                    $result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

                    // $inv_line_items = $this->db->select('*')->from('invoice_line_items')->where('inv_id', $inv_id)->where('type', '1')->get()->row_array();

                    // if(empty($inv_line_items)) {

                    //     $invoice_line = [
                    //         'inv_id' 	=> $inv_id,
                    //         'quantity' 	=> '1',
                    //         'cost_value' => $results[],
                    //         'total' 	=>  $results[],
                    //     ];
                    //     $this->db->insert('invoice_line_items', $invoice_line);

                    // }

                    $cocreport = $this->generatepdf($inv_id);

                } elseif (in_array($results['inv_type'], $types)) {
                    // echo "second";exit();
                  
                    $result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

                    $userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
                    $otherfee  = $this->invoiceotherfee($userdata1);
                    $orders = $this->db->select('cocod.coc_type, cocod.created_at, cocod.quantity, cocod.inv_id')->from('coc_orders as cocod')->where(['cocod.inv_id' => $inv_id])->get()->row_array();

                    $rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
                    $designation = $this->config->item('designation2')[$rowData['designation']];

                    // $lateamount_result = $this->db->select('cost_value,total_due,vat')->from('coc_orders')->where(['user_id' => $userid, 'inv_id' => $inv_id, 'description' => 'Late Penalty Fee'])->get()->row_array();
                    $lateamount_result = $this->db->select('cost_value')->from('invoice_line_items')->where(['inv_id' => $inv_id, 'type' => '5'])->get()->row_array();

                    // echo "<pre>";print_r($lateamount_result);exit();

                    $invoice_data   = $this->db->select('*')->from('invoice_data_log')->where('inv_id',$inv_id)->get()->row_array();
                    $inv_line_fee   = [];

                    if ($results['status'] == '1') {
                        $inv_line_fee['sublogo'] = base_url()."assets/images/paid.png";
                    } 



                    if ($lateamount_result) {
                        $lateamount       = $lateamount_result['cost_value'];
                        // $total_lateamount = $lateamount_result['total_due'];
                        // $vat_lateamount   = $lateamount_result['vat'];
                        $vat_lateamount = round(($lateamount * $settings["vat_percentage"]) / 100,2);
                        $total_lateamount = round($lateamount + $vat_lateamount,2);
                        
                        $description    = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
                        $old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id',$inv_id)->get()->result_array();
                        // print_r($old_result);exit();
                        foreach($old_result as $result){
                            if($result['type'] == '1'){
                                $description_line   = $result['description'];
                                $description = $description_line;
                            }else{
                                $type   = $this->config->item('otherfee')[$result['type']];
                                $otherfee[$type] = $result['cost_value'];
                            }
                        }
                        foreach($otherfee as $key => $fee) {
                            if (!in_array($key,$inv_line_arr)) {
                                $inv_line_fee[$key] = $fee;
                            }
                        }
                        // print_r($inv_line_fee);
                        // if (isset($inv_line_fee['latesubtotalamount']) && $inv_line_fee['latesubtotalamount'] !='') {
                        //     $inv_line_fee['latevatamount']  = $vat_lateamount;
                        //     $inv_line_fee['latetotalamount']= $total_lateamount;
                        // }
                        if ($lateamount_result) {

                            $inv_line_fee['latesubtotalamount'] = $lateamount;

                            $inv_line_fee['latevatamount'] = $vat_lateamount;

                            $inv_line_fee['latetotalamount'] = $total_lateamount;
                        }
                        
                        // $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'type' => '2', 'latesubtotalamount' => $lateamount, 'latevatamount' => $vat_lateamount, 'latetotalamount' => $total_lateamount,'mode' => $this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
                        $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description, 'mode' => $this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $inv_line_fee);

                    } else {
                        $description = 'PIRB year renewal fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'];
                        $old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id',$inv_id)->get()->result_array();

                        foreach($old_result as $result){
                            if($result['type'] == '1'){
                                $description_line   = $result['description'];
                                $description = $description_line;
                            }else{
                                $type   = $this->config->item('otherfee')[$result['type']];
                                $otherfee[$type] = $result['cost_value'];
                            }
                        }
                        foreach($otherfee as $key => $fee) {
                            if (!in_array($key,$inv_line_arr)) {
                                $inv_line_fee[$key] = $fee;
                            }
                        }
                        // echo "<pre>";print_r($otherfee);exit();
                        $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description,'mode' => $this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $inv_line_fee);

                        // $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['description' => $description,'mode' => $this->settings['cpd_mode'],'discount_text'=>'Renewal Fee '] + $otherfee);/* NEW CPD - 28/02/2023 */
                    }
                } elseif ($results['inv_type'] == '5') {
                    // print_r($request);exit();
                    $result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);
                    $rowData        = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0','1']]);
                    $designation    =   $this->config->item('designation2')[$rowData['designation']];
                    $userdata1      = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
                    $otherfee       = $this->invoiceotherfee($userdata1);
                    if ($rowData['designation'] == '4') {
                        $otherfee['assessmentfee'] = $this->getRates($this->config->item('assessmentfee'));
                    }

                    if(in_array($rowData['designation'], ['2', '3'])) { 
                        $otherfee['adminfee'] = $this->getRates($this->config->item('adminfee'));
                    }

                    $inv_line_fee   = [];
                    $description    = 'PIRB registration fee for '.$designation.' for '.$rowData['username'].' '.$rowData['surname'].', registration number '.$rowData['registration_no'];
                    $old_result  = $this->db->select('*')->from('invoice_line_items')->where('inv_id',$inv_id)->get()->result_array();
                    // print_r($old_result);exit();
                    foreach($old_result as $result){
                        if($result['type'] == '1'){
                            $description_line   = $result['description'];
                            $description = $description_line;
                        }else{
                            $type   = $this->config->item('otherfee')[$result['type']];
                            $otherfee[$type] = $result['cost_value'];
                        }
                    }
                    foreach($otherfee as $key => $fee) {
                        if (!in_array($key,$inv_line_arr)) {
                            $inv_line_fee[$key] = $fee;
                        }
                    }
                    $cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber', ['description' => $description,'mode'=>$this->settings['cpd_mode']]+$inv_line_fee);
                } elseif ( $results['type'] == '6') {
                    // echo "Third";exit();
                    $result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);
                    $cocreport = $this->generatepdf($inv_id);
                }
                // echo "none";exit();
                $log = [
                    'plumber_id' => $userid,
                    'invoice_id' => $inv_id,
                    'admin_id'   => $adminid,
                    'url'        => $fileName,
                    'created_at' => $datetime,
                ];
                $this->db->insert('regenerateinvoices_log', $log);
                /* 09/10/2024 */
                $this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $userid, 'type' => '1', 'message' => 'Invoice regenerated - ' . $inv_id.' at '.date('Y-m-d H:i:s')]);

                /* Notification - Start */
                $adminnotification  = $this->Communication_Model->getList('row', ['id' => '32', 'msgstatus' => '1']);
                $notificationdata   = $this->Communication_Model->getList('row', ['id' => '32', 'emailstatus' => '1']);
                $smsdata            = $this->Communication_Model->getList('row', ['id' => '32', 'smsstatus' => '1']);

                $userdata1  =   $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

                if($adminnotification)
                {
                    $postdata['notification_id']    = '32';
                    $postdata['plumber_id']         = $userid;

                    $body    = [
                                    '{Plumbers Name and Surname}'   => $userdata1['name'] . " " . $userdata1['surname'],
                                    '{invoice no}'                  => $inv_id,
                               ];
                   
                    $postdata['body'] = serialize($body);

                    $this->Communication_Model->admin_notification_action($postdata);
                }                

                if($notificationdata)
                {
                    $array1 = ['{Plumbers Name and Surname}', '{invoice no}'];
                    $array2 = [$userdata1['name'] . " " . $userdata1['surname'], $inv_id];
                    $body   = str_replace($array1, $array2, $notificationdata['email_body']);
                    $subject   = str_replace('{invoice no}', $inv_id, $notificationdata['subject']);
                    $this->CC_Model->sentMail($userdata1['email'], $subject, $body,$cocreport);
                    $this->CC_Model->sentMail('rani@itflexians.com', $subject, $body,$cocreport);
                }  
                if($smsdata)
                {
                    $sms = str_replace(['{invoice no}','{email address}'], [$inv_id,$userdata1['email']], $smsdata['sms_body']);
                    $this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
                } 
                /* Notification - End */             
            }
        }
        echo "1";
    }

    public function invoiceotherfee($userdata1)
    {
        $otherfee    = [];
        $settings    = $this->Systemsettings_Model->getList('row');
        $designation = explode(',', $settings['renewal_card']);

        // if($userdata1['registration_card']=='1' && $settings['renewal_card'] =='1'){
        if ($userdata1['registration_card'] == '1' && in_array($userdata1['designation'], $designation)) {

            $otherfee['cardfee'] = $this->getRates($this->config->item('cardfee'));
            if($settings['renewal_delivery']=='1'){
            if($userdata1['delivery_card']=='1'){
                $otherfee['deliveryfee']    = $this->getRates($this->config->item('postage'));
                $otherfee['deliverycard']   = '1';
            }elseif($userdata1['delivery_card']=='2'){
                $otherfee['deliveryfee']    = $this->getRates($this->config->item('couriour'));
                $otherfee['deliverycard']   = '2';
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

    public function generatepdf($inv_id)
    {
        $rowData     = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
        $designation = '';
        if($rowData['designation']!='')
            $designation = $this->config->item('designation2')[$rowData['designation']];
        $extra_type = (($rowData['usertype'] != '6') ? '2':'');
        $cocreport   = $this->cocreport($inv_id, 'PDF Invoice Auditor', [
            'description' => $rowData['description'],
            'type'        => $extra_type,
            'logo'        => base_url() . "assets/uploads/auditor/" . $rowData["file2"],
            'sublogo'     => base_url() . "assets/images/unpaid.png",
            'terms'       => "30 Days",
        ]);

        return $cocreport;
    }

    public function regenerateinvoiceslog()
    {
        $pagedata['notification'] = $this->getNotification();
        $pagedata['provincelist'] = $this->getProvinceList();
        $pagedata['msggrp']       = $this->config->item('messagegroup');
        $data['plugins']          = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
        $data['content']          = $this->load->view('admin/accounts/regenerateinvoices/regenerateinvoiceslog', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function DTLogs()
    {
        $post       = $this->input->post();
        $totalcount = $this->Regenerate_Invoices_Model->getLog('count', $post);
        $results    = $this->Regenerate_Invoices_Model->getLog('all', $post);

        // echo json_encode($totalcount); die;
        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                $newDate       = date("d-m-Y H:i:s", strtotime($result['created_at']));
                $totalrecord[] = [
                    'name'       => $result['name'] . ' ' . $result['surname'],
                    'created_at' => $newDate,
                    'invoice_id' => $result['invoice_id'],
                ];
            }
        }

        $json = array(
            "draw"            => intval($post['draw']),
            "recordsTotal"    => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecord,
        );

        echo json_encode($json);
    }
}