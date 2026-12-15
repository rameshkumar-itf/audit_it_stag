<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Index extends CC_Controller

{

    public function __construct()

    {

        parent::__construct();

        $this->load->model('Plumber_Model');

        $this->load->model('Global_performance_Model');

        $this->load->model('Mycpd_Model');

        $this->rootDir = 'plumbers/';

    }



    public function index($pagestatus = '')

    {

        $userdata                                = $this->getUserDetails();

        $userid                                  = $this->getUserID();
        // $pagedata['myprovinceperformancestatus'] = $this->userperformancestatus(['province' => $userdata['province']]);        
        // $pagedata['performancestatus']           = $this->userperformancestatus();
        // $pagedata['mycityperformancestatus']     = $this->userperformancestatus(['city' => $userdata['city']]);
        $rollingavg = $this->getRollingAverage();
        $date       = date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));
        $pagestatus = ($pagestatus == '2' ? '1' : '0');
        $extraparam = $pagestatus == '0' ? ['date' => $date] : [];
        $pagedata['notification'] = $this->getNotification();
        $pagedata['pagestatus']   = $pagestatus;
        $pagedata['warning']      = $this->Global_performance_Model->getWarningList('all', ['status' => ['1']]);
        $pagedata['results']      = $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'archive' => $pagestatus] + $extraparam);
        $data['plugins']            = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'echarts'];
        $pagedata['performancerollingavgmonths'] = $this->Global_performance_Model->getPointList('all');
        $performancerollingavgmonths = $pagedata['performancerollingavgmonths'][12]['point'];
        $pagedata['performancerollingavgmonths_results'] = $this->Mycpd_Model->getQueueList('all', ['status' => ['1'], 'user_id' => [$userid], 'pagestatus' => '1', 'cpd_start_date' => [$performancerollingavgmonths]]);
        $pagedata['mycpd_results']  = $this->Mycpd_Model->getQueueList('all', ['status' => ['1'], 'user_id' => [$userid], 'pagestatus' => '1']);
        $pagedata['cpdpoints']      = $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement', 'archive' => '0', 'date' => $date]);  
    //if(isset($userid) && ($userid=='8229' || $userid == '7146')){
        $pagedata['allcpdpoints']   =  $this->Plumber_Model->performancestatus('all', ['auditorstatement' => 'auditorstatement','archive' => '0', 'date' => $date   ] ); 
        $pagedata['myprovinceperformancestatus']    = $this->userperformancestatus(['province' => $userdata['province'],'type'=>'all']);       
        $pagedata['myregionperformancestatus']      = $this->userperformancestatus(['overall' => '1', 'limit' => '3','province' => $userdata['province'],'type'=>'all']);
        $pagedata['myprovinceperformancestatus1']   = $this->userperformancestatus(['province' => $userdata['province'],'userid'=>$userid,'type'=>'all']);
        $pagedata['mycityperformancestatus1']       = $this->userperformancestatus(['province' => $userdata['province'],'userid'=>$userid,'type'=>'all']);
        $pagedata['user_id']        = $userid;
        $pagedata['userdata']       = $userdata;
        $pagedata['provinces']      = $this->Managearea_Model->getListProvince('all');
        $pagedata['userdetails']    = $this->Plumber_Model->getList('row', ['id' => $userid], ['usersdetail', 'usersplumber']);

        // $data['content'] = $this->load->view('plumber/performancestatus/index', (isset($pagedata) ? $pagedata : ''), true);
        // $this->layout2($data);
        $data['content'] = $this->load->view($this->rootDir.'plumber/performancestatus/index', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout($data);

    }



    public function DTPerformancestatus()

    {

        $userid     = $this->getUserID();
        $rollingavg = $this->getRollingAverage();
        $date       = date('Y-m-d', strtotime(date('Y-m-d') . '+' . $rollingavg . ' months'));

        $post = $this->input->post();
        if ($post['archive'] == '0') {
            $post['date'] = $date;
        }
        $totalcount = $this->Plumber_Model->performancestatus('count', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement'] + $post);
        //Existing code blocked to resolve the records repeatation
        //$results    = $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement'] + $post);
        $results    = $this->Plumber_Model->performancestatus('all', ['plumberid' => $userid, 'auditorstatement' => 'auditorstatement','performancestatus' => 'performancestatus','lasttwo_month' => 'lasttwo_month'] + $post); 
        $totalrecord = [];
        if (count($results) > 0) {
            $filepath = base_url() . 'assets/uploads/cpdqueue/';
            $pdfimg   = base_url() . 'assets/images/pdf.png';

            foreach ($results as $result) {
                $attachment = $result['attachment'];
                if ($attachment != '') {
                    $explodeattachment = explode('.', $attachment);
                    $extfile           = array_pop($explodeattachment);
                    $file              = (in_array($extfile, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $attachment;
                    $attachment        = '<a data-lightbox="img" href="' . $filepath . $attachment . '"><img src="' . $file . '" width="50"></a>';
                } else {
                    $attachment = '';
                }

                $totalrecord[] = [
                    'date'       => !empty($result['date']) ? date('d-m-Y', strtotime($result['date'])) : '-',
                    'type'       => $result['type'],
                    'comments'   => $result['comments'],
                    'point'      => $result['point'],
                    'attachment' => $attachment,
                    'action'     => '
                                                                    <div class="table-action">
                                                                        <a href="javascript:void(0);" class="archive" data-id="' . $result['id'] . '" data-flag="' . $result['flag'] . '"><i class="fa fa-archive"></i></a>
                                                                    </div>
                                                                ',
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



    public function action()

    {

        $requestData = $this->input->post();

        $data        = $this->Plumber_Model->performancestatusaction($requestData);



        if (isset($data)) {

            set_flash_message('success', 'Successfully archived.');

        } else {

            set_flash_message('error', 'Try Later.');

        }



        redirect('plumber/performancestatus/index');

    }

}

