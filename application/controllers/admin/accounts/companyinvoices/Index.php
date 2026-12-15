<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Company_Model');
        $this->load->model('Documentsletters_Model');
        $this->load->model('Companyperformancedetails_Model');
        $this->load->model('Companyperformance_Model');
        $this->load->model('Company_allocatecoc_Model');
    }

    public function index()
    {
        $this->checkUserPermission('20', '1');

        $pagedata['notification'] = $this->getNotification();
        $pagedata['checkpermission'] = $this->checkUserPermission('20', '2');
        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
        $data['content'] = $this->load->view('admin/company/index', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function DTcompanylist()
    {
        $post = $this->input->post();
        $totalcount 	= $this->Company_Model->getList('count', ['type' => '4', 'approvalstatus' => [ '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'],'page' => 'approved'] + $post, ['users', 'usersdetail', 'userscompany']);/*'0'*/ /* 24/10/2023 */
        $results 		= $this->Company_Model->getList('all', ['type' => '4', 'approvalstatus' => [ '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2'],'page' => 'approved'] + $post, ['users', 'usersdetail', 'userscompany', 'lttqcount', 'lmcount']);/*'0'*/ /* 24/10/2023 */
        // echo "<pre>";print_r($results);exit();
        $companystatus	= $this->config->item('companystatus');

        $checkpermission = $this->checkUserPermission('20', '2');


        
        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {

                if ($checkpermission) {
                    $action = '<div class="table-action">
                                    <a href="' . base_url() . 'admin/company/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
                                </div>';
                }else{
                    $action = '';
                }
                $compliance = ($result['coc_compliance'] == '1') ? 'Yes' : 'No';
				$companystatus1 = isset($companystatus[$result['companystatus']]) ? $companystatus[$result['companystatus']] : '';
                $totalrecord[] = [
									'id' 			=> $result['id'],
									'company' 		=> $result['company'],
									'status' 		=> $companystatus1,
									'lmcount' 		=> $result['lmcount'],
									'lttqcount' 	=> $result['lttqcount'],
                                    'email'         => $result['email'],/* 24/10/2023 */
                                    'compliance'    => $compliance,/*21/06/2024*/
									'action' 		=>  $action,
                ];
            }
        }
       
        $json = array(
            "draw" => intval($post['draw']),
            "recordsTotal" => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data" => $totalrecord,
        );

        echo json_encode($json);
    }

    public function DTemplist()
    {
        $post = $this->input->post();
        $totalcount     = $this->Company_Model->getEmpList('count', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2']] + $post);
        $results        = $this->Company_Model->getEmpList('all', ['type' => '4', 'approvalstatus' => ['0', '1'], 'formstatus' => ['1'], 'status' => ['0', '1', '2']] + $post);
        // echo $this->db->last_query();exit();
        $companystatus  = $this->config->item('companystatus');

        $rollingavg                 = $this->getRollingAverage();
        $date                       = date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));

        $totalrecord = [];
        if (count($results) > 0) {
            // echo "<pre>";print_r($results);exit();
            foreach ($results as $result) {
                $desigcount     = $this->Company_Model->getdesignationCount(['designation' => $result['designation']]);
                //print_r($desigcount);
                $performance = $this->Plumber_Model->performancestatus('all', ['plumberid' => $result['user_id'], 'archive' => '0', 'date' => $date]); 
                $plumbernonlogcoc   = $this->Coc_Model->getCOCList('count', ['user_id' => $result['user_id'], 'coc_status' => ['4','5']]); 


                $array_orderqty = $this->Company_allocatecoc_Model->getqty('row', ['user_id' => $result['user_id']]);
                $balace_coc     = isset($array_orderqty['sumqty']) ? $array_orderqty['sumqty'] : '0';

                $per_points = array_sum(array_column($performance, 'point'));
                // print_r($performance);die;
                $points     = $this->Company_Model->cpdPoints($result['user_id']);

                if ($points[0]['cpd']!=''){
                     $points         = $points[0]['cpd'];
                }else{
                    $points         = '0';
                } 
                if( $per_points!=''){
                    $performance    = $per_points;
                }else{
                    
                    $performance    = '0';
                }
                if ($result['designation']=='6' || $result['designation']=='4') {
                   $divclass = 'lm';
                   $divclass2 = 'lm2';
                }else{
                    $divclass = 'other';
                    $divclass2 = 'other2';
                }

                if(empty($results['expirydate']) ){
                    $results['expirydate'] ='01-01-1972';
                    $results['expirydate'] = '';
                }
               
                // $overall = round((number_format($points+$performance)/$desigcount[0]['desigcount']),1);
                /* 20/03/2023 */
                $pointeithperformance = ($points+$performance);
                $overall = 0;
                if($pointeithperformance>0)
                    $overall = round((($points+$performance)/($desigcount[0]['desigcount'])),2);
                $companystatus1 = isset($companystatus[$result['status']]) ? $companystatus[$result['status']] : '';
                $result['status'] = ($result['status']!='') ? $result['status']:0;
                $totalrecord[] = [
                                    'reg'           => $result['registration_no'],
                                    // 'designation'   => $this->config->item('designation2')[$result['designation']],
                                    'designation'   => isset($this->config->item('designation2')[$result['designation']]) ? $this->config->item('designation2')[$result['designation']] :'-',
                                    'status'        => $this->config->item('plumberstatus')[$result['status']],
                                    'namesurname'   => $result['name'].' '.$result['surname'],
                                    'cpdstatus'     => round(($points),2),
                                    // 'perstatus'     => '<input type="hidden" value="'.$performance.'" class="'.$divclass2.'">'.$performance.'',
                                    // 'rating'        => '<input type="hidden" value="'.$overall.'" class="'.$divclass.'">'.$overall.'',
                                    'nonlogcoc'     => $plumbernonlogcoc,
                                    'nococ'         => $balace_coc,
                                    'nextrenewal'         =>  isset($result['expirydate']) && $result['expirydate']!='1970-01-01' ? date('d-m-Y', strtotime($result['expirydate'])) : '',
                                    'action'        => '
                                                            <div class="table-action">
                                                                <a href="' . base_url() . 'admin/company/index/empaction/'.$post['comp_id'].'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>
                                                            </div>
                                                        ',
                ];
            }             
        }
       
        $json = array(
            "draw" => intval($post['draw']),
            "recordsTotal" => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data" => $totalrecord,
        );

        echo json_encode($json);
    }

    public function empaction($compid,$id)
    {
       $this->employee(['compid' => $compid, 'id' => $id], ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'adminempdetails'], ['redirect' => 'admin/company/company/employee_listing']);
    }
	
	public function action($id)
    {
        $this->companyprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'adminprofile'], ['redirect' => 'admin/company/index']);
    }

    public function rejected()
    {
         $this->checkUserPermission('21', '1');

        $pagedata['notification']   = $this->getNotification();
        $pagedata['checkpermission'] = $this->checkUserPermission('21', '2');
        
        $data['plugins']            = ['datatables', 'datatablesresponsive'];
        $data['content']            = $this->load->view('admin/company/rejected', (isset($pagedata) ? $pagedata : ''), true);
        
        $this->layout2($data);      
    }

    public function DTRejectedCompany()
    {
        $post = $this->input->post();
        // print_r($post);die;
        $totalcount     = $this->Company_Model->getList('count', ['type' => '4', 'approvalstatus' => ['2'], 'status' => ['0', '1', '2'],'page' => 'rejected'] + $post, ['users', 'usersdetail', 'userscompany']);
        $results        = $this->Company_Model->getList('all', ['type' => '4', 'approvalstatus' => ['2'], 'status' => ['0', '1', '2'],'page' => 'rejected'] + $post, ['users', 'usersdetail', 'userscompany']);
        // print_r($results);exit();
        // print_r($this->db->last_query());die;
        $companystatus  = $this->config->item('companystatus');

        $checkpermission = $this->checkUserPermission('21', '2');

        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {

                if ($checkpermission) {
                    $action = 	'<div class="table-action">
									<a href="' . base_url() . 'admin/company/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
								</div>';
                }else{
                    $action = '';
                }

                $res_reason = explode(',',$result['reject_reason']);
                $reason     = [];
                foreach($res_reason as $data)
                {
                    $reason[] = $this->config->item('companyrejectreason')[$data];
                }


                $companystatus = $result['companystatus']!='' && isset($companystatus[$result['companystatus']]) ? $companystatus[$result['companystatus']] : '';
                $totalrecord[] = [
                                    'date'          => !empty($result['created_at']) ? date('d-m-Y', strtotime($result['created_at'])) : '',
                                    'company'       => $result['company'],
                                    'email'         => $result['email'],
                                    'reason'        => implode(',', $reason),
                                    'action'        => $action,
                ];
            }
        }
       
        $json = array(
            "draw" => intval($post['draw']),
            "recordsTotal" => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data" => $totalrecord,
        );

        echo json_encode($json);
    }
    
    public function rejectedaction($id)
    {
       // $this->plumberprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'rejectedapplications'], ['redirect' => 'admin/plumber/index/rejected']);
         $this->companyprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'rejectedapplications'], ['redirect' => 'admin/company/index/rejected']);
    }

    // Empployee Lsiting
    public function emplist($id){
         $this->employee($id, ['roletype' => $this->config->item('roleadmin'),'redirect' => 'admin/company/index/index']);
    }
	
	 public function diary($id){
        //print_r($id);die;
        $this->companydiary($id, ['roletype' => $this->config->item('roleadmin'),'redirect' => 'admin/company/index/index']);
    }

        // Accounts
    public function accounts($compId)
    {
        $userdata1                = $this->Company_Model->getList('row', ['id' => $compId], ['users', 'usersdetail']);
        $pagedata['user_details'] = $userdata1;
        $pagedata['roletype']     = $this->config->item('roleadmin');
        $pagedata['notification'] = $this->getNotification();
        $pagedata['companyid']    = $compId;
        $pagedata['menu']         = $this->load->view('common/company/menu', ['id' => $compId], true);
        $data['plugins']          = ['datatables', 'datatablesresponsive'];
        $data['content']          = $this->load->view('admin/company/accounts', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function DTAccounts()
    {
        $post = $this->input->post();
        
        $totalcount = $this->Company_Model->getInvoiceList('count', $post);
        $results    = $this->Company_Model->getInvoiceList('all', $post);
            
        // echo $this->db->last_query();
        // exit();

        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                $invoicestatus = isset($this->config->item('payment_status2')[$result['status']]) ? $this->config->item('payment_status2')[$result['status']] : '';

                $originalDate = $result['created_at'];
                $newDate      = !empty($originalDate) ? date("d-m-Y H:i:s", strtotime($originalDate)) : '-';

                // $date=date("d-m-Y",);
                if ($result['total_due'] != '') {
                    $amt = $this->config->item('currency') . ' ' . $result['total_due'];
                } else {
                    $amt = $this->config->item('currency').' '.$result['total_due'];
                }

                $totalrecord[] = [
                    'description'   => $result['description'],
                    'inv_id'        => $result['inv_id'],
                    'created_at'    => $newDate,
                    'total_cost'    => $amt,
                    'invoicestatus' => $invoicestatus,
                    'action'        => '<div class="col-md-6">
                                            <a  href="' . base_url() . 'assets/inv_pdf/' . $result['inv_id'] . '.pdf" target="_blank" ><img src="' . base_url() . 'assets/images/pdf.png" height="50" width="50"></a>
                                        </div>',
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

    // Document Letters
    public function documents($compId,$documentsid='')
    {
        if($documentsid!=''){
            $result = $this->Documentsletters_Model->getcompanyList('row', ['id' => $documentsid]);
            if($result){
                $pagedata['result'] = $result;              

            }else{
                set_flash_message('error', 'No Record Found.');
                if($extras['redirect']) redirect($extras['redirect']); 
                else redirect('admin/company/index'); 
            }
        }
        
        if($this->input->post()){
            $requestData    =   $this->input->post();           
            $result     =  $this->Documentsletters_Model->action2($requestData);             
            if($result){
             set_flash_message('success', 'Documents Letters '.(($result==1) ? 'created' : 'updated').' successfully.');

             redirect('admin/company/index/documents/'.$compId);
            }
            else{
             set_flash_message('error', 'Try Later.');
            }

        }


        $userdata1  = $this->Company_Model->getList('row', ['id' => $compId], ['users', 'usersdetail']);
        $pagedata['user_details']   = $userdata1;
        $pagedata['roletype']       = $this->config->item('roleadmin');
        $pagedata['notification']   = $this->getNotification();
        $pagedata['companyid']      = $compId;
        $pagedata['menu']           = $this->load->view('common/company/menu', ['id'=>$compId],true);
        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation','inputmask','lightbox']; /* 01/06/2023 */
        $data['content'] = $this->load->view('admin/company/documents', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }


    public function DTDocuments()
    {
        $post       = $this->input->post();         
        $totalcount =  $this->Documentsletters_Model->getcompanyList('count',$post);
        $results    =  $this->Documentsletters_Model->getcompanyList('all',$post);
        $totalrecord    = [];
        if(count($results) > 0){
            foreach($results as $result){
                //echo date('Y-m-d', strtotime($result['updated_at']))!='0001-30-0001 00:00:00';die;
                // $created_at = strtotime($result['created_at']);
                // $upload_date = date("d-m-Y H:i:s", $created_at);

                $upload_date = !empty($result['created_at']) ? date("d-m-Y H:i:s", strtotime($result['created_at'])) : '-';

                if(!empty($result['updated_at'])) {

                    $update_date = date("d-m-Y H:i:s", strtotime($result['updated_at']));
                    $full_date = $upload_date.' / '.$update_date;

                 }else{
                     $full_date = $upload_date;
                 }

                $filename = isset($result['file']) ? $result['file'] : '';
                
                $filepath   = base_url().'assets/uploads/company/';
                $pdfimg     = base_url().'assets/images/pdf.png';
                $file       = '';
                $download   = '';
                
                if($filename!=''){
                    $explodefile    = explode('.', $filename);
                    $extfile        = array_pop($explodefile);
                    $imgpath        = (in_array($extfile, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$filename;
                    $file           = '<div class="col-md-6"><a data-lightbox="img" href="' .$imgpath.'"><img src="'.$imgpath.'" width="100"></div></a>';/* 01/06/2023 */

                    $download       = '<a href="' .base_url().'assets/uploads/company/'.$result['file'].'" download><i class="fa fa-download" style="color:blue;"></i></a>';
                }
                
                $action = '<div class="table-action"><a href="' . base_url() . 'admin/company/index/documents/'.$result['user_id'].'/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a><a href="'.base_url().'admin/company/index/Deletefunc/'.$result['user_id'].'/' . $result['id'] .'" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash" style="color:red;"></i></a>'.$download.'</div>';

                $totalrecord[] =    [   
                                        'description'=>     $result['description'], 
                                        'datetime'   =>     $full_date,
                                        'file'       =>     $file,
                                        'action'     =>     $action,
                                        
                                    ];
            }
        }
        
        $json = array(            
            "recordsTotal"    => intval($totalcount),  
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecord
        );

        echo json_encode($json);
    }


    public function Deletefunc($compId,$documentsid='')
    {       
        
        $result = $this->Documentsletters_Model->deleteid_comp($documentsid);
        if($result == '1'){
            // $url = FCPATH."assets/uploads/plumber/".$documentsid.".pdf";
            // unlink($url);
            set_flash_message('success', 'Record was Deleted');
        }
        else{
            set_flash_message('error', 'Error to delete the Record.');      
        }

        $this->index();
        redirect('admin/company/index/documents/'.$compId);
    }


    public function perfomacerating($compid = '', $id ='')
    {
        $user_id        = $compid;
        $results        = $this->Company_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'userscompany']);
        $companystatus1 = $this->config->item('companystatus');

        $pagedata['companystatus'] = $companystatus1[$results['companystatus']];

        if ($id != '') {
            $result = $this->Companyperformancedetails_Model->getList('row', ['user_id' => $user_id, 'id' => $id, 'status' => ['1']]);
            if ($result) {
                $pagedata['result'] = $result;
            } else {
                set_flash_message('error', 'No Record Found.');
                redirect('admin/company/index/perfomacerating/'.$user_id.'');
            }
        }

        if ($this->input->post()) {

            $requestData = $this->input->post();
            
            if (isset($requestData['submit']) && $requestData['submit'] == 'submit') {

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
            redirect('admin/company/index/perfomacerating/'.$user_id.'');
        }

        $totalpoints = $this->Companyperformancedetails_Model->getList('all', ['user_id' => $user_id, 'status' => ['1'], 'date' => date("Y-m-d")]);

        $points = 0;
        foreach ($totalpoints as $totalpoint) {
            $points += $totalpoint['points'];
        }

        $pagedata['totalpoints']  = $points;
        $pagedata['notification'] = $this->getNotification();
        $today = date("Y-m-d");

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
        $pagedata['userid']             = $user_id;

        $data['plugins']            = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
        $pagedata['menu']           = $this->load->view('common/company/menu', ['id'=>$user_id],true);
        $data['content']            = $this->load->view('common/company/performancedetails/index', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function getPoints($data = []){
        $data = $this->Companyperformance_Model->getList('row', ['id'=> $data['id']]);
        return $data;
    }

    public function DTCompanyperformancedetails()
    {
        $post           = $this->input->post();
        $user_id        = $post['compid'];
        $statusresults  = $this->Company_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'userscompany']);
        $companystatus1 = $this->config->item('companystatus');

        $companystatus = $companystatus1[$statusresults['companystatus']];

        
        $totalcount = $this->Companyperformancedetails_Model->getList('count', ['user_id' => $user_id, 'status' => ['1']] + $post);
        $results    = $this->Companyperformancedetails_Model->getList('all', ['user_id' => $user_id, 'status' => ['1']] + $post);

        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                $profileimg  = base_url() . 'assets/images/profile.jpg';
                $pdfimg      = base_url() . 'assets/images/pdf.png';
                $attachments = isset($result['attachments']) ? $result['attachments'] : '';
                $filepath    = base_url() . 'assets/uploads/company/documents/' . $user_id . '/';
                $filepath1   = (isset($result['attachments']) && $result['attachments'] != '') ? $filepath . $result['attachments'] : base_url() . 'assets/uploads/cpdqueue/profile.jpg';
                if ($attachments != '') {
                    $explodefile2 = explode('.', $attachments);
                    $extfile2     = array_pop($explodefile2);
                    $photoidimg   = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath1;
                    $photoidurl   = $filepath1;
                } else {
                    $photoidimg = $profileimg;
                    $photoidurl = 'javascript:void(0);';
                }

                $files = '<a href="' . $photoidurl . '" target="_blank"><img src="' . $photoidimg . '" width="80"></a>';

                $points = $this->Companyperformancedetails_Model->getList('row', ['user_id' => $user_id, 'document_type' => $result['document_type']]);
                $points = $points['points'];

                /*$action = '<div class="table-action">
                                <a href="' . base_url() . 'admin/company/index/perfomacerating/'.$user_id.'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';
                if ($companystatus == 'Active') {
                    $action .= '   <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
                                </div>';
                }*/
                if ($result['date_of_renewal'] >= date("Y-m-d")) {
                    $action = '<div class="table-action">
                                <a href="' . base_url() . 'admin/company/index/perfomacerating/'.$user_id.'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>';
                    if ($companystatus == 'Active') {
                        $action .= '   <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
                                </div>';
                    }
                } else {
                    if ($companystatus == 'Active') {
                        $action = '   <a href="javascript:void(0);" data-id="' . $result['id'] . '" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
                                </div>';
                    }
                }

                $totalrecord[] = [
                    'updated_at'      => !empty($result['updated_at']) ? date('d-m-Y H:i:s', strtotime($result['updated_at'])) : '-',
                    'date_of_renewal' => !empty($result['date_of_renewal']) ? date('d-m-Y', strtotime($result['date_of_renewal'])) : '-',
                    'document_type'   => $this->config->item('company_performance')[$result['document_type']],
                    'points'          => $result['points'],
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

    public function deleteDoc(){

        $post       = $this->input->post();
        $data       = $this->Companyperformancedetails_Model->changestatus($post);
        $message    = 'Performance Details deleted successfully.';
        if (isset($data)) {
            set_flash_message('success', $message);
        } else {
            set_flash_message('error', 'Try Later.');
        }
        redirect('admin/company/index/perfomacerating/'.$post['userid'].'');
    }

    // COC Statement
    public function cocstatement($compId)
    {
        $pagedata['usersid'] = $this->getUserID();

        $coc_purchase               = $this->Coc_Model->COCcount(['user_id' => $compId]);
        $pagedata['userorderstock'] = $this->Coc_Model->getCOCList('count', ['allocated_id' => $compId]);
        $pagedata['coc_purchase']   = isset($coc_purchase['count']) ? $coc_purchase['count'] : '0';

        $userdata1                = $this->Company_Model->getList('row', ['id' => $compId], ['users', 'usersdetail']);
        $pagedata['user_details'] = $userdata1;
        $pagedata['roletype']     = $this->config->item('roleadmin');
        $pagedata['notification'] = $this->getNotification();
        $pagedata['companyid']    = $compId;
        $pagedata['menu']         = $this->load->view('common/company/menu', ['id' => $compId], true);
        $data['plugins']          = ['datatables', 'datatablesresponsive'];
        $data['content']          = $this->load->view('admin/company/cocstatement', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function ajaxdtcompany()
    {
        $post       = $this->input->post();
        $totalcount = $this->Company_Model->getstockList('count', $post);
        $results    = $this->Company_Model->getstockList('all', $post);

        // echo "<pre>";
        // print_r($this->db->last_query());
        // exit();
        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                $cocstatus = '';

                if ($result['allocatedby'] > 0) {
                    $name      = $result['name'] . " " . $result['surname'];
                    // $timestamp = strtotime($result['allocation_date']);
                    // $newDate   = date('d-F-Y H:i:s', $timestamp);
                    $newDate = !empty($result['allocation_date']) ?  date('d-F-Y H:i:s', strtotime($result['allocation_date'])) : '-';
                } else {
                    $name    = "";
                    $newDate = "";
                }

                if ($result['coc_status'] == '8') {
                    $cocstatus = "In Stock";
                } else if ($result['coc_status'] == '2') {
                    $cocstatus = "Logged";
                } else if ($result['coc_status'] == '4') {
                    $cocstatus = "Non Logged";
                } else if ($result['coc_status'] == '9') {
                    $cocstatus = "Allocated (Company)";
                }

                if ($result['cl_address'] != '') {
                    $address = $result['cl_address'];
                } else {
                    $address = $result['cl_street'] . '<br>' . $result['cl_suburb_name'] . '<br>' . $result['cl_city_name'] . '<br>' . $result['cl_province_name'];
                }

                if ($result['coc_status'] == '2') {
                    $action = '<a href="' . base_url() . 'admin/company/index/view/' . $result['id'] . '/' . $result['user_id'] . '" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';
                } else {
                    $action = '';
                }

               $expiryDate = '-';

				if (!in_array($result['coc_status'], ['1', '2', '7']) && !empty($result['allocation_date'])) {

					$allocationDate = $result['allocation_date'];

					$allocatedTimestamp = strtotime($allocationDate . ' +3 years');

					$minExpiryTimestamp = strtotime('2026-03-01');

					if ($allocatedTimestamp < $minExpiryTimestamp) {
						$expiryDate = date('d-m-Y', $minExpiryTimestamp);
					} else {
						$expiryDate = date('d-m-Y', $allocatedTimestamp);
					}
				}

                $stockcount    = 0;
                $totalrecord[] = [
                    'cocno'    => $result['id'],
                    'status'   => $cocstatus,
                    'datetime' => $newDate,
                    'name'     => $name,
                    'customer' => $result['cl_name'],
                    'address'  => $address,
                    'expiry_date'  => $expiryDate, 
                    'action'   => $action,
                ];
            }
        }

        $json = array(
            "recordsTotal"    => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data"            => $totalrecord,
        );

        echo json_encode($json);
    }

    public function view($id, $user_id)
    {
        $this->coclogaction(
            $id,
            ['pagetype' => 'view', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'admin/company/index/electroniccocreport/' . $id . '/' . $user_id, 'noncompliancereport' => 'admin/company/index/noncompliancereport/' . $id . '/' . $user_id],
            ['redirect' => 'admin/company/index/cocstatement', 'userid' => $user_id]
        );
    }

    public function electroniccocreport($id, $user_id)
    {
        $this->pdfelectroniccocreport($id, $user_id);
    }

    public function noncompliancereport($id, $user_id)
    {
        $this->pdfnoncompliancereport($id, $user_id);
    }

    // Audit Statement
    public function audit($compId)
    {
        $pagedata['usersid']      = $this->getUserID();
        $userdata1                = $this->Company_Model->getList('row', ['id' => $compId], ['users', 'usersdetail']);
        $pagedata['user_details'] = $userdata1;
        $pagedata['roletype']     = $this->config->item('roleadmin');
        $pagedata['notification'] = $this->getNotification();
        $pagedata['companyid']    = $compId;
        $pagedata['menu']         = $this->load->view('common/company/menu', ['id' => $compId], true);
        $data['plugins']          = ['datatables', 'datatablesresponsive'];
        $data['content']          = $this->load->view('admin/company/audit', (isset($pagedata) ? $pagedata : ''), true);
        $this->layout2($data);
    }

    public function DTaudit()
    {
        $userid = $this->input->post('companyid');

        $post       = $this->input->post();
        $totalcount = $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'], 'allocated_id' => $userid, 'noaudit' => ''] + $post, ['coclog', 'auditordetails', 'auditorstatement']);
        $results    = $this->Coc_Model->getCOCList('all', ['coc_status' => ['2'], 'allocated_id' => $userid, 'noaudit' => ''] + $post, ['coclog', 'auditordetails', 'auditorstatement']);

        // echo $this->db->last_query(); exit();

        $time = strtotime("-1 year", time());
        $date = date("Y-m-d", $time);

        $totalrecord = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                $auditstatus = isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';
                $action      = '<a href="' . base_url() . 'admin/company/index/viewaudit/' . $result['id'] . '/' . $result['user_id'] . '" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';

                $refixdate = ($result['ar1_refix_date'] != '') ? '<p class="' . (($date > date('Y-m-d', strtotime($result['ar1_refix_date']))) && $result['as_refixcompletedate'] == '' ? "tagline" : "") . '">' . date('d-m-Y', strtotime($result['ar1_refix_date'])) . '</p>' : '';

                $totalrecord[] = [
                    'cocno'     => $result['id'],
                    'status'    => $auditstatus,
                    'consumer'  => $result['cl_name'],
                    'address'   => $result['cl_address'],
                    'refixdate' => $refixdate,
                    'auditor'   => $result['auditorname'],
                    'action'    => '<div class="table-action">' . $action . '</div>',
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

    public function viewaudit($id, $user_id)
    {
        $this->getauditreview($id, ['pagetype' => 'view', 'viewcoc' => 'admin/company/index/viewcoc', 'downloadattachment' => 'admin/company/index/downloadattachment', 'seperatechat' => 'admin/company/index/seperatechat/' . $id . '/view', 'auditreport' => 'admin/company/index/auditreport/' . $id, 'roletype' => $this->config->item('roleplumber')], ['redirect' => 'admin/company/index', 'plumberid' => $user_id, 'notification' => '1']);
    }

    public function viewcoc($id, $plumberid)
    {
        $this->coclogaction(
            $id,
            ['pagetype' => 'view', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'admin/company/index/auditelectroniccocreport/' . $id . '/' . $plumberid, 'noncompliancereport' => 'admin/company/index/auditnoncompliancereport/' . $id . '/' . $plumberid],
            ['redirect' => 'admin/company/index', 'userid' => $plumberid]
        );
    }

    public function seperatechat($id, $pagetype)
    {
        $this->getchat($id, ['roletype' => $this->config->item('roleplumber'), 'pagetype' => $pagetype], ['redirect' => 'admin/company/index']);
    }

    public function auditreport($id)
    {
        $this->pdfauditreport($id);
    }

    public function auditelectroniccocreport($id, $userid)
    {
        $this->pdfelectroniccocreport($id, $userid);
    }

    public function auditnoncompliancereport($id, $userid)
    {
        $this->pdfnoncompliancereport($id, $userid);
    }

    public function downloadattachment($cocid, $file)
    {
        $file = './assets/uploads/chat/' . $cocid . '/' . $file;
        $this->downloadfile($file);
    }

    public function nonsubmitted()
    {
        $this->checkUserPermission('41', '1');
        $pagedata['notification'] = $this->getNotification();
        $pagedata['checkpermission'] = $this->checkUserPermission('41', '2');

        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
        $data['content'] = $this->load->view('admin/company/nonsubmitted', (isset($pagedata) ? $pagedata : ''), true);

        $this->layout2($data);
    }

    public function DTcompanynonsubmitted()
    {
        $post = $this->input->post();

        /*$totalcount = $this->Company_Model->getList('count', ['type' => '4', 'formstatus' => ['0'], 'status' => ['0', '1'], 'page' => 'companynonsubmitted'] + $post, ['users', 'usersdetail', 'userscompany']);
        $results = $this->Company_Model->getList('all', ['type' => '4', 'formstatus' => ['0'], 'status' => ['0', '1'], 'page' => 'companynonsubmitted'] + $post, ['users', 'usersdetail', 'userscompany']); */

         $totalcount = $this->Company_Model->getList('count', ['type' => '4', 'formstatus' => ['0'], 'status' => ['0', '1'], 'page' => 'companynonsubmitted'] + $post, ['users']);
        $results = $this->Company_Model->getList('all', ['type' => '4', 'formstatus' => ['0'], 'status' => ['0', '1'], 'page' => 'companynonsubmitted'] + $post, ['users']);       

        $checkpermission = $this->checkUserPermission('41', '2');

        $totalrecord = [];

        if (count($results) > 0) {
            foreach ($results as $result) {
                if ($result['mailstatus'] == 0) {
                    $mailvalue = 'No';
                } else {
                    $mailvalue = 'Yes';
                }

                if ($checkpermission) {
                    if ($result['mailstatus'] == 0) {
                        $mailaction = '<a href="javascript:void(0);" class="verifymail_status" data-id="' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Verify Mail"><i class="fa fa-envelope"></i></a>';
                    } else {
                        $mailaction = '';
                    }

                    $action = '<div class="table-action">
                                    <a href="' . base_url() . 'admin/company/index/nonsubmittedaction/' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
                                    <a href="javascript:void(0);" class="deletecompany" data-id="' . $result['id'] . '" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
                                    ' . $mailaction . '
                                </div>';
                } else {
                    $action = '';
                }

                $totalrecord[] = [
                    'id'          => $result['id'],
                    'email'       => $result['email'],
                    'mail_status' => $mailvalue,
                    'action'      => $action,
                    'created_at'  => !empty($result['created_at']) ? date("d-m-Y", strtotime($result['created_at'])) : '-',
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

    public function nonsubmittedaction($id)
    {
        $this->companyprofile($id, ['roletype' => $this->config->item('roleadmin'), 'pagetype' => 'adminprofile'], ['redirect' => 'admin/company/index/nonsubmitted', 'menu' => 0]);
    }

    function delete_company()
    {
        /*$value = [
        'status' => '2',
        ];
        $data    = $this->db->update('users', $value, ['id' => $post['company_id']]);*/

        if ($this->input->post() && $this->input->post('company_id')) {
            $post    = $this->input->post();
            $results = $this->Company_Model->getList('row', ['type' => '4', 'id' => $post['company_id']], ['users', 'usersdetail']);

            if ($results) {
                $path = 'assets/uploads/company/' . $results['id'] . '/';

                if (file_exists($path)) {

                    if ($results['file1']) {
                        $file1 = $path . $results['file1'];

                        if (file_exists($file1)) {
                            unlink($file1);
                        }
                    }

                    if ($results['file2']) {
                        $file1 = $path . $results['file2'];

                        if (file_exists($file2)) {
                            unlink($file2);
                        }
                    }
                }

                $data  = $this->db->delete('users', ['id' => $post['company_id']]);
                $data2 = $this->db->delete('users_detail', ['user_id' => $post['company_id']]);
                $data3 = $this->db->delete('users_address', ['user_id' => $post['company_id']]);
                $data4 = $this->db->delete('users_company', ['user_id' => $post['company_id']]);

                $message = 'Company Details deleted successfully.';
            }
        }

        if (isset($data)) {
            set_flash_message('success', $message);
        } else {
            set_flash_message('error', 'Try Later.');
        }

        redirect('admin/company/index/nonsubmitted');
    }

    public function verifymail_status()
    {
        $post = $this->input->post();

        $value = [
            'mailstatus' => '1',
        ];

        $data = $this->db->update('users', $value, ['id' => $post['company_id']]);

        $message = 'E-Mail address got Verified successfully.';
        if (isset($data)) {
            set_flash_message('success', $message);
        } else {
            set_flash_message('error', 'Try Later.');
        }

        redirect('admin/company/index/nonsubmitted');
    }
    /*New Code lines 28/01/2023*/
    public function pending()
    {
        $this->checkUserPermission('20', '1');
        $pagedata['notification'] = $this->getNotification();
        $pagedata['checkpermission'] = $this->checkUserPermission('20', '2');

        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
        $data['content'] = $this->load->view('admin/company/pendingcompany', (isset($pagedata) ? $pagedata : ''), true);

        $this->layout2($data);
    }

    public function DTPendingCompany()
    {
        $post = $this->input->post();
        $totalcount     = $this->Company_Model->getList('count', ['type' => '4', 'approvalstatus' => ['0'], 'formstatus' => ['1'], 'status' => ['0', '1', '2']] + $post, ['users', 'usersdetail', 'userscompany']);
        $results        = $this->Company_Model->getList('all', ['type' => '4', 'approvalstatus' => ['0'], 'formstatus' => ['1'], 'status' => ['0', '1', '2']] + $post, ['users', 'usersdetail', 'userscompany', 'lttqcount', 'lmcount']);
       
        $companystatus  = $this->config->item('companystatus');

        $checkpermission = $this->checkUserPermission('20', '2');        
        
        $totalrecord = [];

        if (count($results) > 0) {
            foreach ($results as $result) {

                if ($checkpermission) {
                    $action = '<div class="table-action">
                                    <a href="'.base_url().'admin/company/index/action/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
                                </div>';
                }else{
                    $action = '';
                }

                $companystatus1 = isset($companystatus[$result['companystatus']]) ? $companystatus[$result['companystatus']] : '';

                $application_submit = !empty($result['declaration_date']) ? date('d-m-Y', strtotime($result['declaration_date'])) : '-';

                $current_day = date('d-m-Y', strtotime(date('Y-m-d')));

                $pending_days= intval(intval(strtotime($current_day) - strtotime($application_submit)) / (3600*24));
                $totalrecord[] = [
                                    'id'            => $result['id'],
                                    'company'       => $result['company'],
                                    'email'         => $result['email'],
                                    'pendingdays'   => $pending_days,
                                    'lmcount'       => $result['lmcount'],
                                    'lttqcount'     => $result['lttqcount'],
                                    'action'        =>  $action,
                ];
            }
        }
       
        $json = array(
            "draw" => intval($post['draw']),
            "recordsTotal" => intval($totalcount),
            "recordsFiltered" => intval($totalcount),
            "data" => $totalrecord,
        );

        echo json_encode($json);
        exit;
    }
    /*Code line ends 28/01/2023 */

}
