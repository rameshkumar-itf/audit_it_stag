<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Company_Model');
        $this->checkUserPermission('37', '1');
    }

    public function index()
    {
    	//echo "index1";die;
        $pagedata['notification'] = $this->getNotification();
        $pagedata['provincelist'] = $this->getProvinceList();
        $pagedata['msggrp']       = $this->config->item('messagegroup');
        $data['plugins']          = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation','datepicker'];
        $data['content']          = $this->load->view('admin/accounts/resellerinvoices/index', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function DTAccounts()
    {
        $post = $this->input->post();

        $totalcount = $this->Resellers_Model->getInvoiceList('count', ['status' => ['0', '1', '7', '8', '9']] + $post);
        $results    = $this->Resellers_Model->getInvoiceList('all', ['status' => ['0', '1', '7', '8', '9']] + $post);
        $checkpermission = $this->checkUserPermission('37', '2');

        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {

                $originalDate = $result['created_at'] ?? '';
                $newDate      = !empty($originalDate) ? date("d-m-Y H:i:s", strtotime($originalDate)) : '-';

                // $date=date("d-m-Y",);
                // if ($result['inv_id'] == '3313') {
                //     print_r($result);exit();
                // }
                // if ($result['total_due'] != '') {
                    
                //     $amt = $this->config->item('currency') . ' ' . $result['total_due'];
                // } else {
                //     $amt = $result['total_due'];
                // }
                $amount = $result['total_amount'] ?? null;

				if ($amount === null || $amount === '') {
					$amount = $result['total_due'] ?? null;
				}

				if ($amount === null || $amount === '') {
					$amount = $result['total_cost'] ?? 0;
				}

				$amt = $this->config->item('currency') . ' ' . number_format((float) $amount, 2, '.', ',');

                $totalrecord[] = [
                    'inv_id'          => $result['inv_id'],
                    'created_at'      => $newDate,
                    'name'            => $result['company'],
                    'registration_no' => $result['reg_no'],
                    'description'     => $result['description'],
                    'total_cost'      => $amt,
                    'action'          => '<div class="col-md-6">
								            <a target="_blank" href="' . base_url() . 'assets/inv_pdf/' . $result['inv_id'] . '.pdf" >
								            	<img src="' . base_url() . 'assets/images/pdf.png" height="50" width="50">
								            </a>
							              </div>',
                    'internal_inv'    => $result['internal_inv'],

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
