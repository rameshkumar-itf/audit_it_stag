<?php
//Company Controllers
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Plumber_Model');
        $this->load->model('Coc_Model');
        $this->load->model('Company_Model');
        $this->load->model('Stock_Model');
        $this->load->model('Company_allocatecoc_Model');
    }

    public function index($userID = '')
    {
        if ($userID != '') {
            $requestData['id']  = $userID;

            $pagedata['result'] = $this->Plumber_Model->getList('row', $requestData, ['users', 'usersdetail', 'usersplumber', 'company']);

        } else {
            redirect('company/employee_listing');
        }



        $resultid['user_id']  = $pagedata['result']['id'];

        $pagedata['cocstock'] = $this->Coc_Model->getCOCList('count', ['allocated_id' => $this->getUserID()]);

        $pagedata['plumbernonloggedcoc'] = $this->Coc_Model->getCOCList('count', ['user_id' => $pagedata['result']['id'], 'coc_status' => ['4','5']]); 

        $pagedata['available_allocate _stock'] = $this->Coc_Model->getCOCList('count', ['user_id' => $pagedata['result']['id'], 'coc_status' => ['4','']]); 



        $pagedata['array_orderqty'] = $this->Company_allocatecoc_Model->getqty('row', $resultid);



        $pagedata['card'] = $this->plumbercard($resultid['user_id']);

        // echo '<pre>';

        // echo "Plumber ID:\n";
        // print_r($pagedata['result']['id']);

        // echo "\nPlumber COC purchase limit:\n";
        // print_r($pagedata['result']['coc_purchase_limit'] ?? 'NOT AVAILABLE');

        // echo "\nCOCs with status 4 or 5:\n";
        // print_r($pagedata['plumbernonloggedcoc']);

        // echo "\nExisting coc_count record:\n";
        // print_r(
        //     $this->Company_allocatecoc_Model->getqty(
        //         'row',
        //         ['user_id' => $pagedata['result']['id']]
        //     )
        // );

        // echo '</pre>';
        // exit;

        $pagedata['cocLimit'] = (int) $pagedata['result']['coc_purchase_limit'];

        $pagedata['balace_coc'] = max( 0,$pagedata['cocLimit'] - (int) $pagedata['plumbernonloggedcoc']);

        if ($this->input->post()) {
            $requestData = $this->input->post();
            // echo "<pre>";
            // print_r($requestData);
            // exit();


            if (isset($requestData['plumberid']) > 0) {
                $plumberid = $requestData['plumberid'];
                // print_r($requestData);exit();
                $data      = $this->Company_allocatecoc_Model->action($requestData);


                if ($data) {
                    // $message = 'Plumber Allocated Coc' . (($plumberid == '') ? 'created' : 'updated') . ' successfully.';
                    $message = 'COC allocated to plumber successfully.';
                    set_flash_message('success', $message);
                } else {
                    set_flash_message('error', 'Try Later.');
                }

                redirect('company/employee_listing');
            }
        }

        $pagedata['notification']           = $this->getNotification();
        $pagedata['company']                = $this->getCompanyList();
        $pagedata['designation2']           = $this->config->item('designation2');
        $pagedata['specialisations']        = $this->config->item('specialisations');
        $pagedata['userid']                 = $this->getUserID();
        $pagedata['companydetails']         = $this->getUserDetails();

        // echo "<pre>";
        // print_r($pagedata);
        // exit();

        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'datepicker', 'inputmask', 'validation'];
        $data['content'] = $this->load->view('company/allocatecoc/index', (isset($pagedata) ? $pagedata : ''), true);

        $this->layout2($data);
    }

}
