<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Index extends CC_Controller

{

    public function __construct()

    {

        parent::__construct();



        $this->load->model('Companyperformancedetails_Model');

        $this->load->model('CC_Model');

        $this->load->model('Company_Model');

        $this->load->model('Companyperformance_Model');



        $this->load->model('Global_performance_Model');

        $this->load->model('Mycpd_Model');

        $this->load->model('Performancestatus_Model');



        //$this->checkUserPermission('16', '1');

    }



    public function index($id = '')

    {

        $user_id        = $this->getUserID();

        $results        = $this->Company_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'userscompany']);

        $companystatus1 = $this->config->item('companystatus');



        $pagedata['companystatus'] = $companystatus1[$results['companystatus']];



        if ($id != '') {

            //$this->checkUserPermission('16', '2', '1');



            $result = $this->Companyperformancedetails_Model->getList('row', ['user_id' => $user_id, 'id' => $id, 'status' => ['1']]);

            if ($result) {

                $pagedata['result'] = $result;

            } else {

                set_flash_message('error', 'No Record Found.');

                redirect('company/performancedetails/index');

            }

        }



        if ($this->input->post()) {

            //$this->checkUserPermission('16', '2', '1');



            $requestData = $this->input->post();



            if ($requestData['submit'] == 'submit') {

                

                if ($requestData['id'] =='') {

                    $points = $this->getPoints(['id' => $requestData['document_type']]);

                    $requestData['points'] = $points['points'];

                }



                $data = $this->Companyperformancedetails_Model->action($requestData);

                if ($data) {

                    $message = 'Performance Details ' . (($id == '') ? 'created' : 'updated') . ' successfully.';

                }



            } else {

                $data    = $this->Companyperformancedetails_Model->changestatus($requestData);

                $message = 'Performance Details deleted successfully.';

            }



            if (isset($data)) {

                set_flash_message('success', $message);

            } else {

                set_flash_message('error', 'Try Later.');

            }



            redirect('company/performancedetails/index');

        }



        $totalpoints = $this->Companyperformancedetails_Model->getList('all', ['user_id' => $user_id, 'status' => ['1'], 'date' => date("Y-m-d")]);



        $points = 0;

        foreach ($totalpoints as $totalpoint) {

            $points += $totalpoint['points'];

        }



        $globalperformancedetails   = $this->Global_performance_Model->getPointList('all');

        $documents_count = $this->Documentsletters_Model->getcompanyList('count', ['user_id' => $user_id]);   

        $companyemployeelist        = $this->Company_Model->getEmpList('all', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'], 'comp_id' => $user_id] ); 



        $employeelistuserid_results = array();

        $pagedata['companyemployeelist'] = $companyemployeelist;         



        for ( $i = 0; $i < count($companyemployeelist); $i++  ){

            $employeelistuserid_results[$i] = $companyemployeelist[$i]['user_id'];

        } 



        $rollingavg                 = $this->getRollingAverage();

        $date                       = date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));



        if( isset( $employeelistuserid_results ) ) {

            $pagedata['allplumberpoints']           = $this->Plumber_Model->performancestatus('all', ['all_plumberid' => $employeelistuserid_results, 'archive' => '0', 'date' => $date ] );



            $pagedata['getallcpdplumbersperformancestatus'] = $this->Mycpd_Model->getQueueList('all', [ 'status' => ['1'], 'all_plumberid' => $employeelistuserid_results , 'pagestatus' => '1', 'cpd_start_date' => [$rollingavg] ] );  

        }                  

        $pagedata['companydocuploadpoints'] = $this->Companyperformancedetails_Model->getList('all', ['user_id' => $user_id, 'status' => ['1'] ] );





        $pagedata['totalpoints']  = $points;

        $pagedata['notification'] = $this->getNotification();

        //$pagedata['checkpermission'] = $this->checkUserPermission('16', '2');

        $today = date("Y-m-d");





        // New code starts



        $designation_licensed = array ('6', '4');



        $licensedplumberlist    = $this->Company_Model->getEmpList('all', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'], 'comp_id' => $user_id,  'designation' => $designation_licensed  ] );



        $pagedata['countlicensedplumberlist'] = count($licensedplumberlist);



        $licensedempid_results    = array();       



        for ( $i = 0; $i < count($licensedplumberlist); $i++  ){

            $licensedempid_results[$i] = $licensedplumberlist[$i]['user_id'];

        }  



        $rollingavg                 = $this->getRollingAverage();

        $date                       = date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));





        if($licensedempid_results){



             $pagedata['getalllicensedplumbersperformancestatus'] = array();



            if( $this->config->item('company_performance_calculation') == 'temporary' )

            {

                $pagedata['getalllicensedplumbersperformancestatus']           = $this->Plumber_Model->performancestatus('all', ['all_plumberid' => $licensedempid_results, 'archive' => '0', 'date' => $date ] ); 

            } else {

                    $pagedata['current_getalllicensedplumbersperformancestatus'] = $this->Mycpd_Model->getQueueList('all', [ 'status' => ['1'], 'all_plumberid' => $licensedempid_results , 'pagestatus' => '1'] ); 

            }

        }



        //echo '<pre>'; print_r($pagedata['getalllicensedplumbersperformancestatus']); exit;         



        $designation_nonlicensed = array ('1', '2', '3', '5');



        $nonlicensedplumberlist    = $this->Company_Model->getEmpList('all', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'], 'comp_id' => $user_id, 'designation' => $designation_nonlicensed ] );



        $pagedata['countnonlicensedplumberlist'] = count($nonlicensedplumberlist);



        //echo '<pre>'; print_r($nonlicensedplumberlist); exit; 



        $nonlicensedempid_results    = array();       



        for ( $i = 0; $i < count($nonlicensedplumberlist); $i++  ){

            $nonlicensedempid_results[$i] = $nonlicensedplumberlist[$i]['user_id'];

        }



        if($nonlicensedempid_results){ 



            $pagedata['getallnonlicensedplumbersperformancestatus'] = array();



            if( $this->config->item('company_performance_calculation') == 'temporary' ){



                $pagedata['getallnonlicensedplumbersperformancestatus']           = $this->Plumber_Model->performancestatus('all', ['all_plumberid' => $nonlicensedempid_results, 'archive' => '0', 'date' => $date ] );   



           } else {

            

            $pagedata['current_getallnonlicensedplumbersperformancestatus'] = $this->Mycpd_Model->getQueueList('all', [ 'status' => ['1'], 'all_plumberid' => $nonlicensedempid_results , 'pagestatus' => '1'] );

           }       

        }



        // echo '***** <br><pre>'; print_r($pagedata['getallnonlicensedplumbersperformancestatus']); exit; 

       

        // New code Ends



        $company_performance = $this->config->item('company_performance');



        $document_type_list = array();

        if ($id == '') {

            foreach ($company_performance as $key => $value) {

                $document_types = $this->Companyperformancedetails_Model->GetDate_of_Renewal(['user_id' => $user_id, 'status' => ['1'], 'date_of_renewal' => $today, 'document_type' => $key]);

                if (!$document_types) {

                    $document_type_list[$key] = $value;

                }

            }

        } else {

            $document_type_list = $company_performance;

        }



        $pagedata['document_type_list'] = $document_type_list;

        $pagedata['userid']             = $this->getUserID();



        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker','photoswipe'];

        $data['content'] = $this->load->view('company/performancedetails/index', (isset($pagedata) ? $pagedata : ''), true);

        $this->layout2($data);

    }



    public function getPoints($data = []){

        $data = $this->Companyperformance_Model->getList('row', ['id'=> $data['id']]);

        return $data;

    }



    public function DTCompanyperformancedetails()

    {

        $user_id        = $this->getUserID();

        $statusresults  = $this->Company_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'userscompany']);

        $companystatus1 = $this->config->item('companystatus');



        $companystatus = $companystatus1[$statusresults['companystatus']];



        $post       = $this->input->post();

        $totalcount = $this->Companyperformancedetails_Model->getList('count', ['user_id' => $user_id, 'status' => ['1']] + $post);

        $results    = $this->Companyperformancedetails_Model->getList('all', ['user_id' => $user_id, 'status' => ['1']] + $post);



        //$checkpermission = $this->checkUserPermission('16', '2');



        $totalrecord = [];

        if ($totalcount > 0) {

            // foreach ($results as $result) {

            //     $profileimg  = base_url() . 'assets/images/profile.jpg';

            //     $pdfimg      = base_url() . 'assets/images/pdf.png';

            //     $attachments = isset($result['attachments']) ? $result['attachments'] : '';

            //     $filepath    = base_url() . 'assets/uploads/company/documents/' . $user_id . '/';

            //     $filepath1   = (isset($result['attachments']) && $result['attachments'] != '') ? $filepath . $result['attachments'] : base_url() . 'assets/uploads/cpdqueue/profile.jpg';

            //     if ($attachments != '') {

            //         $explodefile2 = explode('.', $attachments);

            //         $extfile2     = array_pop($explodefile2);

            //         $photoidimg   = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath1;

            //         $photoidurl   = $filepath1;

            //     } else {

            //         $photoidimg = $profileimg;

            //         $photoidurl = 'javascript:void(0);';

            //     }

            //     /* 06/05/2023 */

            //     // $files = '<a data-lightbox="img" href="' . $photoidurl . '"><img src="' . $photoidimg . '" width="80"></a>';
            //     $files = '<a class="pswp-link" href="' . $photoidurl . '"><img src="' . $photoidimg . '" width="80"></a>';




            //     $points = $this->Companyperformancedetails_Model->getList('row', ['user_id' => $user_id, 'document_type' => $result['document_type']]);

            //     $points = $points['points'];



            //     // if ($checkpermission) {

            //     if ($result['date_of_renewal'] >= date("Y-m-d")) {

            //         $action = '<div class="table-action">

            //                     <a href="' . base_url() . 'company/performancedetails/index/index/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';

            //         if ($companystatus == 'Active') {

            //             $action .= '   <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>

            //                     </div>';

            //         }

            //     } else {

            //         if ($companystatus == 'Active') {

            //             $action = '   <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>

            //                     </div>';

            //         }

            //     }

            //     /*$action = '<div class="table-action">

            //                     <a href="' . base_url() . 'company/performancedetails/index/index/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';

            //     if ($companystatus == 'Active') {

            //         $action .= '   <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>

            //                     </div>';

            //     }*/

            //     // } else {

            //     // $action = '';

            //     // }



            //     $totalrecord[] = [

            //         'updated_at'      => !empty($result['updated_at']) ? date('d-m-Y H:i:s', strtotime($result['updated_at'])) : '-',

            //         'date_of_renewal' => !empty($result['date_of_renewal']) ? date('d-m-Y', strtotime($result['date_of_renewal'])) : '-',

            //         'document_type'   => $this->config->item('company_performance')[$result['document_type']],

            //         'points'          => $result['points'],

            //         'attachments'     => $files,

            //         'action'          => isset($action),

            //     ];



            // }

            foreach ($results as $result) {

                $profileimg = base_url('assets/images/profile.jpg');
                $pdfimg     = base_url('assets/images/pdf.png');

                $attachments = $result['attachments'] ?? '';

                $serverPath = FCPATH . 'assets/uploads/company/documents/' . $user_id . '/';

                $fileUrl = base_url('assets/uploads/company/documents/' . $user_id . '/');

                if (!empty($attachments)) {

                    $extension = strtolower(pathinfo($attachments, PATHINFO_EXTENSION));

                    $photoidurl = $fileUrl . $attachments;

                    if (in_array($extension, ['pdf', 'tiff'])) {
                        $photoidimg = $pdfimg;
                    } else {
                        $photoidimg = $photoidurl;
                    }

                    if (!file_exists($serverPath . $attachments)) {
                        $photoidimg = $profileimg;
                        $photoidurl = 'javascript:void(0);';
                    }

                } else {
                    $photoidimg = $profileimg;
                    $photoidurl = 'javascript:void(0);';
                }

                if ($photoidurl != 'javascript:void(0);') {
                    $files = '<a class="pswp-link" href="' . $photoidurl . '">
                                <img src="' . $photoidimg . '" width="80">
                            </a>';
                } else {
                    $files = '<img src="' . $photoidimg . '" width="80">';
                }

                // Get points safely
                $points = $this->Companyperformancedetails_Model->getList('row',['user_id' => $user_id,'document_type' => $result['document_type']]);

                $points = $points['points'] ?? 0;

                $action = '';

                if (!empty($result['date_of_renewal']) && $result['date_of_renewal'] >= date('Y-m-d')) {

                    $action = '<div class="table-action">
                        <a href="' . base_url('company/performancedetails/index/index/' . $result['id']) . '"
                            data-toggle="tooltip" data-placement="top" title="Edit">
                            <i class="fa fa-pencil-alt"></i>
                        </a>';

                    if ($companystatus == 'Active') {
                        $action .= '<a href="javascript:void(0);" data-id="' . $result['id'] . '"
                                    class="delete" data-toggle="tooltip" data-placement="top" title="Delete">
                                    <i class="fa fa-trash"></i>
                                    </a>';
                    }

                    $action .= '</div>';

                } elseif ($companystatus == 'Active') {

                    $action = '<div class="table-action">
                                    <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip"
                                    data-placement="top" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </a>
                            </div>';
                }

                $totalrecord[] = [
                    'updated_at'      => !empty($result['updated_at']) ? date('d-m-Y H:i:s', strtotime($result['updated_at'])) : '-',
                    'date_of_renewal' => !empty($result['date_of_renewal']) ? date('d-m-Y', strtotime($result['date_of_renewal'])) : '-',
                    'document_type'   => $this->config->item('company_performance')[$result['document_type']] ?? '-',
                    'points'          => $points,
                    'attachments'     => $files,
                    'action'          => $action,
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

