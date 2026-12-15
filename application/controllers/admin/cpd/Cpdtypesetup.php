<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Cpdtypesetup extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		



		

		$this->load->model('Cpdtypesetup_Model');

		$this->load->model('CC_Model');

		$this->load->model('Plumber_Model');



		//$this->checkUserPermission('16', '1');

		

	}

	

	public function index($pagestatus='',$id='')

	{

		

		if($id!=''){



			$this->checkUserPermission('16', '2', '1');





			$result = $this->Cpdtypesetup_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);

			//

			if($result){

				$pagedata['result'] = $result;

			}else{

				set_flash_message('error', 'No Record Found.');

				redirect('admin/cpd/Cpdtypesetup'); 

			}

		}

		

		if($this->input->post()){



			$this->checkUserPermission('16', '2', '1');



			$requestData 	= 	$this->input->post();

           //print_r($requestData);die;

			if($requestData['submit']=='submit'){

				$check_code 	= $this->productCode();

				if ($id=='') {

					if ($check_code!='') {

						$full_code = $check_code;

						// QR CODE

						$text 								= $full_code;

						$file_name 							= $text ."-Qrcode.png";

						$Qrcode_path 						= FCPATH."assets/qrcode/".$file_name;

						define('IMAGE_WIDTH',1000);

						define('IMAGE_HEIGHT',1000);

						QRcode::png($text,$Qrcode_path,'L', '10', '10');

						$requestData['qrcode']				= $file_name;

					}

				}else{

					$full_code 	= 	$requestData['productcode'];

				}

				

				$requestData['productcode']			= $full_code;

				$data 	=  $this->Cpdtypesetup_Model->action($requestData);

				if($data) $message = 'CPD Type '.(($id=='') ? 'created' : 'updated').' successfully.';

			}else{

				$data 			= 	$this->Cpdtypesetup_Model->changestatus($requestData);

				$message		= 	'CPD Type deleted successfully.';

			}



			if(isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');

			

			redirect('admin/cpd/Cpdtypesetup'); 

		}

		

		$pagedata['notification'] 	= $this->getNotification();

		$pagedata['cpdstreamID'] 	= $this->config->item('cpdstream');

		$pagedata['checkpermission'] = $this->checkUserPermission('16', '2');

		$pagedata['pagestatus'] 	= $this->getPageStatus($pagestatus);

		$pagedata['id'] 			= $this->getUserID();

		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker','lightbox'];/* 23/05/2023 */

		$data['content'] 			= $this->load->view('admin/cpd/cpdtypesetup/index', (isset($pagedata) ? $pagedata : ''), true);

		$this->layout2($data);

	}



	public function productCode(){

		$result = $this->db->order_by('id',"desc")->get('cpdtypes')->row_array();

		if ($result) {

			$sequence_number  = explode("-",$result['productcode']);

			$product_code = $sequence_number[1]+1;						

			$code 		=  str_pad($product_code,6,'0',STR_PAD_LEFT);

			$full_code = "CPD-".$code;

			return $full_code;

		}else{

			$cpd = 'CPD-000001';

			return $cpd;

		}

	}



	public function DTCpdType()

	{

		$post 			= $this->input->post();



		$totalcount 	= $this->Cpdtypesetup_Model->getList('count', ['status' => [$post['pagestatus']]]+$post);

		$results 		= $this->Cpdtypesetup_Model->getList('all', ['status' => [$post['pagestatus']]]+$post);

        

		$checkpermission	=	$this->checkUserPermission('16', '2');

		

		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){

				if ($result['cpdstream'] !='0') {

					if ($checkpermission) {

						$action = '<div class="table-action">

								<a href="'.base_url().'admin/cpd/cpdtypesetup/index/'.$post['pagestatus'].'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

								</div>';

					}else{

						$action = '';

					}



					$totalrecord[] = 	[

						'productcode' 		=> 	$result['productcode'],

						'activity' 			=> 	$result['activity'],

						'startdate' 		=> 	!empty($result['startdate']) ? date('m-d-Y',strtotime($result['startdate'])) : '-',

						'enddate' 			=> 	!empty($result['startdate']) ? date('m-d-Y',strtotime($result['enddate'])) : '-',

						'cpdstream' 		=> 	$this->config->item('cpdstream')[$result['cpdstream']],

						'points' 			=> 	$result['points'],

											//'status' 	=> 	$this->config->item('statusicon')[$result['status']],

						'action'			=> 	$action

					];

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



	public function getPDF($id){



		if($id!=''){

			$rowData = $this->Cpdtypesetup_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);

			if($rowData){

				$fileName = $rowData['productcode'];



				$html = '<!DOCTYPE html>

				<html>

				<head>

				<title>CPD PDF</title>

				</head>

				<body>



				<table style="width: 80%; display: table; margin: 0 auto; ">

				<tbody>

				<tr style="text-align: center;">

				<td colspan="2" style="font-family:Helvetica;"><img style="width: 200px;" src="'.$this->base64conversion(base_url()."assets/images/pitrb-logo.png").'"></td>

				</tr>

				<tr style="text-align: center;">

				<td style="width: 50%; text-align: right;padding: 60px 20px 10px 0; font-weight: 700; font-family:Helvetica;">ACTIVITY NAME:</td>

				<td style="font-family:Helvetica; text-align: left; padding: 60px 0 10px 0;">'.$rowData['activity'].'</td>

				</tr>

				<tr style=" font-family:Helvetica; text-align: center;">

				<td style=" font-family:Helvetica;width: 60%; text-align: right; padding: 10px 20px 10px 0; font-weight: 700;">CPD POINTS FOR THIS ACTVITY:</td>

				<td style="font-family:Helvetica; text-align: left; padding: 10px 0 10px 0;">'.$rowData['points'].'</td>

				</tr>

				<tr style="font-family:Helvetica; text-align: center;">

				<td style="font-family:Helvetica; width: 50%; text-align: right; padding: 10px 20px 10px 0; font-weight: 700;">CPD STREAM:</td>

				<td style="font-family:Helvetica; text-align: left; padding: 10px 0 10px 0;">'.$this->config->item('cpdstream')[$rowData['cpdstream']].'</td>

				</tr>

				<tr style="text-align: center;">

				<td style="font-family:Helvetica; width: 50%; text-align: right; padding: 10px 20px 10px 0; font-weight: 700;">CPD ACTIVITY END DATE:</td>

				<td style="font-family:Helvetica; text-align: left; padding: 10px 0 10px 0;">'.!empty($rowData['enddate']) ? date('d-m-Y',strtotime($rowData['enddate'])) : '-'.'</td>

				</tr>

				<tr style="text-align: center;">

				<td style="font-family:Helvetica; width: 50%; text-align: right; padding: 10px 20px 10px 0; font-weight: 700;">CPD PRODUCT CODE:</td>

				<td style="font-family:Helvetica; text-align: left; padding: 10px 0 10px 0;">'.$rowData['productcode'].'</td>

				</tr>

				<tr style="text-align: center;">

				<td colspan="2" style="font-family:Helvetica;">

				<img style="width: 210px; padding-top: 70px;" src="'.$this->base64conversion(base_url()."assets/qrcode/".$rowData['qrcode']).'">

				<p style="font-family:Helvetica; font-size: 12px">Use App Plumber to Scan this QR Code</p>

				</td>

				</tr>

				</tbody>

				</table>

				</body>

				</html>';

				$pdfFilePath = "".$fileName.".pdf";

				$this->pdf->loadHtml($html);

				$this->pdf->setPaper('A4', 'portrait');

				$this->pdf->render();

				$this->pdf->stream($pdfFilePath);

			}

		}		

	}



	// CPD Queue:



	public function index_queue($pagestatus = '', $id = '')

	{
	    if ($id != '' && !$this->input->post()) {

	        $this->checkUserPermission('17', '2', '1');



	        $result = $this->Cpdtypesetup_Model->getQueueList('row', ['id' => $id, 'pagestatus' => [$pagestatus]], ['users_detail']);	      



	        if ($result) {

	            $pagedata['result'] = $result;

	            if ($result['cpd_activity'] != '') {

	                $pagedata['strem_id'] = isset($this->config->item('cpdstream')[$pagedata['result']['cpd_stream']]) ? $this->config->item('cpdstream')[$pagedata['result']['cpd_stream']] : '';

	            } else {

	                $pagedata['strem_id'] = '';

	            }

	        } else {

	            set_flash_message('error', 'No Record Found.');

	            redirect('admin/cpd/cpdtypesetup/index_queue');

	        }

	    }



	    if ($this->input->post()) {

	        $this->checkUserPermission('17', '2', '1');



	        $requestData = $this->input->post();

	        $requestData['performance_status'] = 'performance_status';
	        $requestData['origin'] = '4';/* 09/03/2023 */
	        $requestData['submitted_by'] = $this->getUserID();/* 13/03/2023 */
			$requestData['approved_by'] = $this->getUserID();/* 13/03/2023 */


	        if ($requestData['submit'] == 'submit') {

	            $global_result 				= $this->Global_performance_Model->getPointList('all');

	            $global_points = $global_result['16']['point']; 

	            $cpd_points = $requestData['points'];

	            $requestData['performance_point'] = $cpd_points * $global_points;

	            $data = $this->Cpdtypesetup_Model->queue_action($requestData);

				// echo "<pre>";
				// print_r($data);
				// echo "</pre>";
				// exit;  


	            if($data) {

	            	$data['cpd_cycle']=$requestData['cpd_cycle'];

	                // if ($data['status'] == '1') {

	                    $this->cpdValidator($data);
						
						

	                // }



	                $message = 'CPD activity ' . (($id == '') ? 'submitted.' : 'updated');

	            }/* 06/07/2023 */
	            else
			    {
			    	set_flash_message('success', 'Try Later.');
			    	redirect('admin/cpd/cpdtypesetup/index_queue'); 
			    }

	        } else {

	            $data    = $this->Installationtype_Model->changestatus($requestData);

	            $message = 'CPD activity deleted.';

	        }



	        //print_r($data);die;

	        if (isset($data)) {

	            set_flash_message('success', $message);

	        } else {

	            set_flash_message('error', 'Try Later.');

	        }



	        if ($data['cpd_status'] == '1') {

	            $notificationdata = $this->Communication_Model->getList('row', ['id' => '27', 'emailstatus' => '1']);
	            /* NEW DESIGN  */
	            $adminnotification = $this->Communication_Model->getList('row', ['id' => '27', 'msgstatus' => '1']);

	        } else {

	            $notificationdata = $this->Communication_Model->getList('row', ['id' => '28', 'emailstatus' => '1']);
	            /* NEW DESIGN  */
	            $adminnotification = $this->Communication_Model->getList('row', ['id' => '28', 'msgstatus' => '1']);

	        }



	        $status   = isset($this->config->item('approvalstatus')[$data['cpd_status']]) ? $this->config->item('approvalstatus')[$data['cpd_status']] : '';

	        $recordid = $data['id'];

	        $user_id       = $data['user_id'];

	        $userdata      = $this->getUserDetails($user_id);

	        $user_email    = $userdata['email'];

	        $activity_name = $requestData['activity_id_hide'];

	        $admin_comments = $requestData['admin_comments'];

	        $activitylink = base_url() . "plumber/mycpd/index/index/1/" . $recordid;
		/*** Start - 06/07/2022 ***/
	        $cpd_points = $requestData['points'];
	        /*** End ***/

	        //added for testing rejected



	        //echo "cpd no";echo "<pre>";print_r($data);die;

	        if ($requestData['status'] == 2) {

	        	/* NEW DESIGN - Admin Notification - 09/11/2023 */
                $Rejectedadminnotification = $this->Communication_Model->getList('row', ['id' => '28', 'msgstatus' => '1']);

                if($Rejectedadminnotification)
                {
                    $Rejectedpostdata['notification_id']    = '28';
                    $Rejectedpostdata['plumber_id']         = $user_id;

                    $Rejectedbody    = [
                                    '{Plumbers Name and Surname}'   => $data['plumbername'],
                                    '{CPD Status}'             		=> $status,
                                    '{Activity Name}'               => $activity_name,
                                    '{Comment}'      				=> $admin_comments,
                                    '{Activity Link}'          		=> '<a href=" ' . $activitylink . '">' . base_url() . '</a>',
                                    '{Reg No}' 						=> $data['reg_no'],
                                    '{CPD No}'                    	=> $recordid,
                                    '{CPD Points}'                  => $cpd_points
                               ];
                   
                    $Rejectedpostdata['body'] = serialize($Rejectedbody);

                    $this->Communication_Model->admin_notification_action($Rejectedpostdata);
                }
                /* NEW DESIGN - Admin Notification - End */

	            $Rejectednotificationdata = $this->Communication_Model->getList('row', ['id' => '28','emailstatus'=>'1']);

	            //print_r($Rejectednotificationdata);
		    //Added {CPD Points} & $cpd_points on 06/07/2022 
	            $Rejectedbody             = str_replace(['{Plumbers Name and Surname}', '{CPD Status}', '{Activity Name}', '{Comment}', '{Activity Link}', '{Reg No}', '{CPD No}','{CPD Points}'], [$data['plumbername'], $status, $activity_name, $admin_comments, '<a href=" ' . $activitylink . '">' . base_url() . '</a>', $data['reg_no'], $recordid,$cpd_points], $Rejectednotificationdata['email_body']);	

	            if(isset($Rejectednotificationdata['email_active']) && $Rejectednotificationdata['email_active']=='1'){

	            	//echo "send";die;

                  $this->CC_Model->sentMail($user_email, $Rejectednotificationdata['subject'], $Rejectedbody);

                  //$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $Rejectednotificationdata['subject'], $Rejectedbody);

                  if(!empty($recordid)){

                  	$msg = '<pre>' . print_r($data, true) . '</pre>';



                  	//$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $Rejectednotificationdata['subject'], $Rejectedbody);



                  	//$this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $Rejectednotificationdata['subject'], $msg);

                  }

                }

	            

	        }



			//added for testing rejected end

			/* NEW DESIGN - Admin Notification - 09/11/2023 */
            if($adminnotification)
            {
                $postdata['notification_id']    = $adminnotification['id'];
                $postdata['plumber_id']         = $user_id;

                $body    = [
                                '{Plumbers Name and Surname}'     	=> $data['plumbername'],
                                '{CPD Status}'             			=> $status,
                                '{Activity Name}'                   => $activity_name,
                                '{Comment}'        					=> $admin_comments,
                                '{Activity Link}'          			=> '<a href=" ' . $activitylink . '">' . base_url() . '</a>',
                                '{Reg No}' 							=> $data['reg_no'],
                                '{CPD No}'                    		=> $data['id'],
                                '{CPD Points}'                      => $cpd_points
                           ];
               
                $postdata['body'] = serialize($body);

                $this->Communication_Model->admin_notification_action($postdata);
            }
            /* NEW DESIGN - Admin Notification - End */

	        if ($notificationdata) {
		    //Added {CPD Points} & $cpd_points on 06/07/2022 
	            $body = str_replace(['{Plumbers Name and Surname}', '{CPD Status}', '{Activity Name}','{Comment}', '{Activity Link}', '{Reg No}', '{CPD No}','{CPD Points}'], [$data['plumbername'], $status, $activity_name, $admin_comments, '<a href=" ' . $activitylink . '">' . base_url() . '</a>', $data['reg_no'], $data['id'], $cpd_points], $notificationdata['email_body']);

	            $this->CC_Model->sentMail($user_email, $notificationdata['subject'], $body);

	            /*if ($requestData['status'] == '2') {	               

	                $this->CC_Model->sentMail('senthilpandiyan@itflexsolutions.com', $notificationdata['subject'], $body);

	            }*/

	           

	        }

	        //echo $body;die;

	        redirect('admin/cpd/cpdtypesetup/index_queue');

	    }



	    $pagedata['notification'] = $this->getNotification();

	    $pagedata['cpdstreamID']  = $this->config->item('cpdstream');

	    $status                   = $this->getPageStatus($pagestatus);



	    if ($status == '1') {

	        $pagedata['pagestatus'] = '0';

	    } else {

	        $pagedata['pagestatus'] = '1';

	    }



	    $pagedata['id']              = $this->getUserID();

	    $pagedata['checkpermission'] = $this->checkUserPermission('17', '2');

	    $pagedata['approvalstatus']  = $this->config->item('approvalstatus');

	    $data['plugins']             = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker','lightbox'];/* 23/05/2023 */

	    $data['content']             = $this->load->view('admin/cpd/cpdqueue/index', (isset($pagedata) ? $pagedata : ''), true);

	    $this->layout2($data);

	}



	public function cpdValidator($data = [])

	{

	    $plumberdata = $this->Plumber_Model->getList('row', ['id' => $data['plumberid']], ['users', 'usersdetail', 'usersplumber']);



	    if ($plumberdata['plumberstatus'] == '2') {

	        $this->db->update('cpd_activity_form', ['cpd_cycle' => '1'], ['id' => $data['id']]);



	        // $settingscpd     = $this->db->select('*')->from('settings_cpd')->where('year', (date('Y')-1))->get()->row_array();

	        $settingsCPD = $this->db->select('*')->from('settings_cpd')->where_in('id', ['1', '2', '3'])->get()->result_array();



	        $designationDB = $this->config->item('designation2')[$plumberdata['designation']];



	        if ($designationDB == 'Learner Plumber') {

	            $designation = 'learner';

	        } elseif ($designationDB == 'Technical Assistant Practitioner') {

	            $designation = 'assistant';

	        } elseif ($designationDB == 'Technical Operator Practitioner') {

	            $designation = 'operating';

	        } elseif ($designationDB == 'Licensed Plumber') {

	            $designation = 'licensed';

	        } elseif ($designationDB == 'Registered Plumber') {

	            //Qualified Plumber

	            $designation = 'qualified';

	        } elseif ($designationDB == 'Master Plumber') {

	            $designation = 'master';

	        }

	        $totalDB = array_sum(array_column($settingsCPD, $designation));



	        $developmentalpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $plumberdata['id'], 'status' => ['1'], 'cpd_stream' => 'developmental']);

	        $individualpts    = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $plumberdata['id'], 'status' => ['1'], 'cpd_stream' => 'individual']);

	        $workbasedpts     = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $plumberdata['id'], 'status' => ['1'], 'cpd_stream' => 'workbased']);



	        $developmental = (count($developmentalpts) > 0) ? array_sum(array_column($developmentalpts, 'points')) : 0;

	        $individual    = (count($individualpts) > 0) ? array_sum(array_column($individualpts, 'points')) : 0;

	        $workbased     = (count($workbasedpts) > 0) ? array_sum(array_column($workbasedpts, 'points')) : 0;

	        $total         = $developmental + $individual + $workbased;



	        $difference = $totalDB - $total;



	        if ($difference <= 0) {

	   			// if ($data['cpd_cycle'] == 0) {

				//     $plumberstatus = 1;

				// } else if ($data['cpd_cycle'] == 1) {

				//     $plumberstatus = 2;

				// }

				

				// $this->db->update('users_detail', ['status' => $plumberstatus], ['user_id' => $data['plumberid']]);

				$this->db->update('users_detail', ['status' => '1'], ['user_id' => $data['plumberid']]);

	            $this->CC_Model->diaryactivity(['plumberid' => $data['plumberid'], 'type' => '5', 'message' => "Set status to " . $this->config->item('plumberstatus')['1'] . " Achieved: " . $total . " / " . $totalDB]);

	        }

	    }

	}



	// Plumber Reg number search

	public function userRegDetails()

	{



		$postData = $this->input->post();		  

		if($postData['type'] == 3)

		{

			$postData['plumbernull']= 'plumbernull';

			//echo "<pre>";print_r($postData);die;

			$data 	=   $this->Cpdtypesetup_Model->autosearchPlumberReg($postData);

		}



	  	// echo json_encode($data); exit;



		if(!empty($data) && count($data)>0 ) {

		?>

			<ul id="name-list">

			<?php

			foreach($data as $key=>$val) {

				$reg_no = $val["registration_no"];

				$name_surname = $val["name"].' '.$val["surname"];

				$plumberstatus=$val["plumberstatus"];

				

			?>

			<li onClick="selectuser('<?php echo $reg_no; ?>','<?php echo $val["id"]; ?>','<?php echo $name_surname; ?>','<?php echo $plumberstatus; ?>');"><?php echo $name_surname; ?></li>

			<?php } ?>

			</ul>

<?php 	} 

	}



		//CPD Activity search

	public function activityDetails()

	{

		$postData = $this->input->post();

		$cpdverify = $this->Cpdtypesetup_Model->cpdverification($postData);

		/* 04/07/2023 */
		if (count($cpdverify) > 0) {
			$act = [];/* 06/07/2023 */
			foreach ($cpdverify as $cpdverifykey => $cpdverifyvalue) {

				if ($cpdverifyvalue['cpdtype_id']!='0') {

					/* 04/07/2023 */
					/*if($cpdverifyvalue['cpdtype_id'] == '151')
						continue;*/
					/* 06/07/2023 */
					if($cpdverifyvalue['allow_repeat']!='')					
					{
						if($cpdverifyvalue['allow_repeat']=='2')
						{
							@$act[$cpdverifyvalue['cpdtype_id']]++;				
						}
						elseif(($cpdverifyvalue['allow_repeat']=='3') || ($cpdverifyvalue['allow_repeat']=='1'))
						{
							if($cpdverifyvalue['cpd_cycle'] == '0')
							{
								@$act[$cpdverifyvalue['cpdtype_id']]++;								
							}							
						}

						if($cpdverifyvalue['repeat_amount']>0) 
                        { 
                        	if(($cpdverifyvalue['allow_repeat']=='2') && (@$act[$cpdverifyvalue['cpdtype_id']] <= $cpdverifyvalue['repeat_amount'] ) )
                        		continue;        
                        	elseif(@$act[$cpdverifyvalue['cpdtype_id']] < $cpdverifyvalue['repeat_amount'] )  
                        		continue;                                 
                        }
					}		
					$postData['cpdidarray'][] = $cpdverifyvalue['cpdtype_id'];

				}

			}

		}

		if($postData)

		{

			$data 	=   $this->Cpdtypesetup_Model->autosearchActivity($postData);

			//print_r($this->db->last_query());die;

		}

	  	// echo json_encode($data); exit;



		if(!empty($data)) {

		?>

			<ul id="name-list1">

			<?php

			foreach($data as $key=>$val) {

				if ($val['startdate'] && !empty($val['startdate'])) {

					$startDate1 = date('m-d-Y', strtotime($val['startdate']));

				}

				$activity 		= $val["activity"];

				$startDate 		= $startDate1;

				$cpd_Stream 	= $this->config->item('cpdstream')[$val["cpdstream"]];

				$cpd_Stream_id 	= $val["cpdstream"];

				$cpdPoints 		= $val["points"];

				$activity1 		= str_replace("'", "\\'", $activity);

				$activity1 		= str_replace('"', "&quot;", $activity1);

				//$activity1 		= addcslashes($activity, "'");

			?>

			<li onClick="selectActivity('<?php echo $activity1; ?>','<?php echo $val["id"]; ?>','<?php echo $startDate; ?>','<?php echo $cpd_Stream; ?>','<?php echo $cpdPoints; ?>','<?php echo $cpd_Stream_id; ?>');"><?php echo $activity; ?></li>

			<?php } ?>

			</ul>

<?php 	} 

	}



	public function DTCpdQueue()

	{

		$post 			= $this->input->post();



		$totalcount 	= $this->Cpdtypesetup_Model->getQueueList('count', ['status' => [$post['pagestatus']]]+$post);

		$results 		= $this->Cpdtypesetup_Model->getQueueList('all', ['status' => [$post['pagestatus']]]+$post);

		//print_r($this->db->last_query());die;

		$checkpermission	=	$this->checkUserPermission('17', '2');

		

		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){
				$daysold ='';
				if (!empty($result['submitted_at'])) {
					$resultdate = new DateTime($result['submitted_at']);
					$curr_date 	= new DateTime();
					// print_r($result['created_at']);exit();
					$days 		= $curr_date->diff($resultdate);
					$daysold  	= $days->days;
				}
				
				// print_r($daysold);exit();

				if ($checkpermission) {

					$action = '<div class="table-action">

									<a href="'.base_url().'admin/cpd/cpdtypesetup/index_queue/'.$post['pagestatus'].'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>

								</div>';

				}else{

					$action = '';

				}



				if ($result['status']==0) {

					$statuz = 'Pending';

				}elseif ($result['status']==3) {

					$statuz = 'Not Submitted';

				}else{

					$statuz = $this->config->item('approvalstatus')[$result['status']];

				}



				



				$totalrecord[] = 	[

					'date' 					=> 	!empty($result['cpd_start_date']) ? date('d-m-Y',strtotime($result['cpd_start_date'])) : '-',

					'namesurname' 			=> 	$result['name_surname'],

					'reg_number' 			=> 	$result['reg_number'],

					'acivity' 				=> 	$result['cpd_activity'],

					'points' 				=> 	$result['points'],

					'status' 				=> 	$statuz,

					'daysold' 				=>  $daysold,

					'action'				=> 	$action

				];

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



	public function massimport(){

              //echo "massimport-1";

		if (isset($_FILES) && !$this->input->post()) {

			//echo "massimport-2";

			$directory 	 = dirname(__DIR__, 4);

			// $filename =  $_FILES["file"]["name"];

			$filename =  'cpd template.xlsx';

			$upload_path = $directory.'/assets/uploads/temp/';

			if (!file_exists($upload_path.$filename)) {

				//echo "massimport-3";

		        $location = $upload_path.$filename;

		        if (move_uploaded_file($_FILES["file"]["tmp_name"], $location)) {

		        	echo json_encode($_FILES["file"]["name"]);

		        }else{

		        	echo json_encode('errors');

		        }

			}else{

				//echo "massimport-4";

				unlink($upload_path.$filename);

				$location = $upload_path.$filename;

		        if (move_uploaded_file($_FILES["file"]["tmp_name"], $location)) {

		        	echo json_encode($_FILES["file"]["name"]);

		        }else{

		        	echo json_encode('errors');

		        }

			}

		}

		if ($this->input->post()) {

			//echo "massimport-5";

			$post = $this->input->post();

			//echo "massimport -";print_r($post);die;

			$directory 	 = dirname(__DIR__, 4);

			// $filename =  $_FILES["filename"]["name"];

			$filename =  'cpd template.xlsx';

			$upload_path = $directory.'/assets/uploads/temp/';

			$file 	= $upload_path.$filename;

			$type 	= \PhpOffice\PhpSpreadsheet\IOFactory::identify($file);

			$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type);

			$spreadsheet = $reader->load($file);

			$datas 	= $spreadsheet->getActiveSheet()->toArray();

			$datas[0][2] = 'Errors';

			$rawdata = $datas;

			unset($datas[0]);

			if (isset($exceldata)) {unset($exceldata);}

			$i = 0;

			foreach ($datas as $key => $value) {

				if($value[0] !=''){

				

					$this->db->select('u.*, up.user_id, up.registration_no, concat(ud.name, " ", ud.surname) as name');

					$this->db->from('users u');

					$this->db->join('users_plumber up', 'up.user_id=u.id', 'left');

					$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

					$this->db->where('up.registration_no', $value[0]);

					$query = $this->db->get();

					$result = $query->row_array();

					// if ($value[1] !='') {

					// 	$cpdpoints = $value[1];

					// }else{

					// 	$cpdpoints = $post['cpdpoints'];

					// }

					if (isset($value[1]) && $value[1] !='' && $value[1] !='0') {

						$cpdpoints = $value[1];

					}elseif(isset($value[1]) && $value[1] !='' && $value[1] =='0'){

						$cpdpoints = $post['cpdpoints'];

					}else{

						$cpdpoints = $post['cpdpoints'];

					}



					if ($result) {

						

						$exceldata[$i][0] = $value[0];

						$exceldata[$i][1] = $cpdpoints;

						$exceldata[$i][2] = $result['user_id'];

						$exceldata[$i][3] = $result['name'];

						$exceldata[$i][4] = 'Plumber found';

					}else{

						$exceldata[$i][0] = $value[0];

						$exceldata[$i][1] = $cpdpoints;

						/*** Start - Changes on 07/05/2022***/
						//Exist
						//$exceldata[$i][2] = $result['user_id'];
						//$exceldata[$i][3] = $result['name'];
						$exceldata[$i][2] = isset($result['user_id']) ?  $result['user_id'] : '';
						$exceldata[$i][3] = isset($result['name']) ?  $result['name'] : '';
						/*** End ***/
						$exceldata[$i][4] = 'Plumber not found';

					}

					$i++;

				}

			}

			$j = 0;

			

			if (isset($exceldata)) {

				foreach ($exceldata as $exceldatakey => $exceldatavalue) {



					$this->db->select('*');

					$this->db->from('cpd_activity_form');

					$this->db->where('reg_number', $exceldatavalue[0]);

					$this->db->where('cpdtype_id', $post['cpdid']);

					$query1 = $this->db->get();

					$result2 = $query1->row_array();

					if ($result2) {
						/* 06/07/2023 */
						$this->db->select('count(cpd.id) as cpd_count,ct.id,ct.allow_repeat,ct.repeat_amount')
								 ->from('cpdtypes ct')
								 ->join('cpd_activity_form cpd','cpd.cpdtype_id = ct.id')
								 ->where('IF(ct.allow_repeat="3",cpd.cpd_cycle="0",cpd.cpd_cycle IS NOT NULL)')
								 ->where('cpd.reg_number', $exceldatavalue[0])
								 ->where('ct.id',$post['cpdid']);
						$query2 = $this->db->get();
						$result3 = $query2->row_array();	
						/* 04/07/2023 */
						if ($result2['status'] == '1' || $result2['status'] == '0' || $result2['status'] == '1') {
							if ($result2['status'] == '1') {
								$cellstatus = 'approved';
							}elseif($result2['status'] == '0'){
								$cellstatus = 'pending';
							}
							$cpddata[$j][0]	= $exceldatavalue[0];
							$cpddata[$j][1] = $exceldatavalue[1];
							$cpddata[$j][2] = $exceldatavalue[2];
							$cpddata[$j][3] = $exceldatavalue[3];
							$cpddata[$j][4] = $exceldatavalue[4];
							$cpddata[$j][5] = '0';
							$cpddata[$j][6] = 'Activity already '.$cellstatus.'';
							/* 04/07/2023 */
							/*if($result2['cpdtype_id'] == '151')
							{
								$cpddata[$j][5] = '1';
								$cpddata[$j][6] = 'Activity should insert';
							}*/
							/* 06/07/2023 */
							if(($result3['repeat_amount']>0) && ($result3['cpd_count'] <= $result3['repeat_amount']))
							{
								if((isset($cpdverifyvalue['allow_repeat']) && $cpdverifyvalue['allow_repeat']=='2') && ($result3['cpd_count'] <= $result3['repeat_amount']))
								{
									$cpddata[$j][5] = '1';
									$cpddata[$j][6] = 'Activity should insert';
								}
								elseif($result3['cpd_count'] < $result3['repeat_amount'])  
								{
									$cpddata[$j][5] = '1';
									$cpddata[$j][6] = 'Activity should insert';
								}
								
							}
							
						}elseif($result2['status'] == '2'){

							$cpddata[$j][0]	= $exceldatavalue[0];

							$cpddata[$j][1] = $exceldatavalue[1];

							$cpddata[$j][2] = $exceldatavalue[2];

							$cpddata[$j][3] = $exceldatavalue[3];

							$cpddata[$j][4] = $exceldatavalue[4];

							$cpddata[$j][5] = '1';

							$cpddata[$j][6] = 'Activity should insert';

						}elseif($result2['status'] == '3'){

							$cpddata[$j][0]	= $exceldatavalue[0];

							$cpddata[$j][1] = $exceldatavalue[1];

							$cpddata[$j][2] = $exceldatavalue[2];

							$cpddata[$j][3] = $exceldatavalue[3];

							$cpddata[$j][4] = $exceldatavalue[4];

							$cpddata[$j][5] = '0';

							$cpddata[$j][6] = 'Activity not submitted';

						}

					}else{

						if ($exceldatavalue[4] == 'Plumber not found') {

							$cpddata[$j][0] = $exceldatavalue[0];

							$cpddata[$j][1] = $exceldatavalue[1];

							$cpddata[$j][2] = $exceldatavalue[2];

							$cpddata[$j][3] = $exceldatavalue[3];

							$cpddata[$j][4] = $exceldatavalue[4];

							$cpddata[$j][5] = '0';

							$cpddata[$j][6] = 'Plumber not found';

						}else{

							$cpddata[$j][0] = $exceldatavalue[0];

							$cpddata[$j][1] = $exceldatavalue[1];

							$cpddata[$j][2] = $exceldatavalue[2];

							$cpddata[$j][3] = $exceldatavalue[3];

							$cpddata[$j][4] = $exceldatavalue[4];

							$cpddata[$j][5] = '1';

							$cpddata[$j][6] = 'Activity should insert';

						}

					}

					

				$j++;

				}

			}
			$phpExcel = new Spreadsheet();

			$phpExcel->setActiveSheetIndex(0)

					->setCellValue('A1','Reg No') // reg

			        ->setCellValue('B1','Points') // point

			        ->setCellValue('C1','User id') //user id 

			        ->setCellValue('D1','Name Surname') // name

			        ->setCellValue('E1','Errors') // error

			        ->setCellValue('F1','Status') // status

			        ->setCellValue('G1','Errors'); // status

			if (isset($cpddata)) {

				$k = 0;

				foreach ($cpddata as $cpddatakey => $cpddatavalue) {

					$counter = $k+1;

					$row = $k+2;

					$phpExcel->setActiveSheetIndex(0)

					         ->setCellValue('A'.$row.'',$cpddatavalue[0]) // reg

					         ->setCellValue('B'.$row.'',$cpddatavalue[1]) // point

					         ->setCellValue('C'.$row.'',$cpddatavalue[2]) //user id 

					         ->setCellValue('D'.$row.'',$cpddatavalue[3]) // name

					         ->setCellValue('E'.$row.'',$cpddatavalue[4]) // error

					         ->setCellValue('F'.$row.'',$cpddatavalue[5]) // status

					         // ->setCellValue('G'.$row.'',$cpddatavalue[4].' '.$cpddatavalue[6]); // status

					         ->setCellValue('G'.$row.'',$cpddatavalue[6]); // status

					$k++;

				}

				$writer = new Xlsx($phpExcel);

				$writer->save($directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx');



				$templatepath = $directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx';

				$type1 	= \PhpOffice\PhpSpreadsheet\IOFactory::identify($templatepath);

				$reader1 = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type1);

				$spreadsheet1 = $reader1->load($templatepath);

				$datas1 	= $spreadsheet1->getActiveSheet()->toArray();

				$tabledata = '<table style = "border-collapse: collapse;width: 100%;">

							<tr>

							    <th>Reg No</th>

							    <th>Error</th>

							</tr>';

				foreach ($datas1 as $datas1key => $datas1value) {

					if (($datas1value[5] == "0" && $datas1value[6] == "Activity already approved") || ($datas1value[5] == "0" && $datas1value[6] == "Plumber not found" || $datas1value[6] == "Activity not submitted")) {

						$tabledata .= '<tr>

								    <td>'.$datas1value[0].'</td>

								    <td>'.$datas1value[6].'</td>

							  	</tr>';

					}

				}

				$tabledata .= '</table>';

				if (file_exists($directory.'/assets/uploads/temp/cpd_template.xlsx')) {

					unlink($directory.'/assets/uploads/temp/cpd_template.xlsx');

				}

				echo $tabledata;

			}

		}

	}



	// public function proceed2(){

	// 	$post = $this->input->post();

	// 		$directory 	 = dirname(__DIR__, 4);

	// 		$filename =  $_FILES["filename"]["name"];

	// 		$upload_path = $directory.'/assets/uploads/temp/';

	// 		$file 	= $upload_path.$filename;

	// 		$type 	= \PhpOffice\PhpSpreadsheet\IOFactory::identify($file);

	// 		$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type);

	// 		$spreadsheet = $reader->load($file);

	// 		$datas 	= $spreadsheet->getActiveSheet()->toArray();

	// 		$datas[0][2] = 'Errors';

	// 		$rawdata = $datas;

	// 		unset($datas[0]);

	// 		if (isset($exceldata)) {unset($exceldata);}

	// 		$i = 0;

	// 		foreach ($datas as $key => $value) {

	// 			$this->db->select('u.*, up.user_id, up.registration_no, concat(ud.name, " ", ud.surname) as name');

	// 			$this->db->from('users u');

	// 			$this->db->join('users_plumber up', 'up.user_id=u.id', 'left');

	// 			$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

	// 			$this->db->where('up.registration_no', $value[0]);

	// 			$query = $this->db->get();

	// 			$result = $query->row_array();

	// 			if ($value[1] !='') {

	// 				$cpdpoints = $value[1];

	// 			}else{

	// 				$cpdpoints = $post['cpdpoints'];

	// 			}

	// 			if ($result) {

					

	// 				$exceldata[$i][0] = $value[0];

	// 				$exceldata[$i][1] = $cpdpoints;

	// 				$exceldata[$i][2] = $result['user_id'];

	// 				$exceldata[$i][3] = $result['name'];

	// 				$exceldata[$i][4] = 'Plumber found';

	// 			}else{

	// 				$exceldata[$i][0] = $value[0];

	// 				$exceldata[$i][1] = $cpdpoints;

	// 				$exceldata[$i][2] = $result['user_id'];

	// 				$exceldata[$i][3] = $result['name'];

	// 				$exceldata[$i][4] = 'Plumber not found';

	// 			}

	// 			$i++;

	// 		}

	// 		$j = 0;

			

	// 		if (isset($exceldata)) {

	// 			foreach ($exceldata as $exceldatakey => $exceldatavalue) {



	// 				$this->db->select('*');

	// 				$this->db->from('cpd_activity_form');

	// 				$this->db->where('reg_number', $exceldatavalue[0]);

	// 				$this->db->where('cpdtype_id', $post['cpdid']);

	// 				$query1 = $this->db->get();

	// 				$result2 = $query1->row_array();

	// 				if ($result2) {

	// 					if ($result2['status'] == '1' || $result2['status'] == '0') {

	// 						$cpddata[$j][0]	= $exceldatavalue[0];

	// 						$cpddata[$j][1] = $exceldatavalue[1];

	// 						$cpddata[$j][2] = $exceldatavalue[2];

	// 						$cpddata[$j][3] = $exceldatavalue[3];

	// 						$cpddata[$j][4] = $exceldatavalue[4];

	// 						$cpddata[$j][5] = '0';

	// 						$cpddata[$j][6] = 'Activity already approved';

	// 					}elseif($result2['status'] == '2'){

	// 						$cpddata[$j][0]	= $exceldatavalue[0];

	// 						$cpddata[$j][1] = $exceldatavalue[1];

	// 						$cpddata[$j][2] = $exceldatavalue[2];

	// 						$cpddata[$j][3] = $exceldatavalue[3];

	// 						$cpddata[$j][4] = $exceldatavalue[4];

	// 						$cpddata[$j][5] = '1';

	// 						$cpddata[$j][6] = 'Activity should insert';

	// 					}

	// 				}else{

	// 					if ($exceldatavalue[4] == 'Plumber not found') {

	// 						$cpddata[$j][0] = $exceldatavalue[0];

	// 						$cpddata[$j][1] = $exceldatavalue[1];

	// 						$cpddata[$j][2] = $exceldatavalue[2];

	// 						$cpddata[$j][3] = $exceldatavalue[3];

	// 						$cpddata[$j][4] = $exceldatavalue[4];

	// 						$cpddata[$j][5] = '0';

	// 						$cpddata[$j][6] = 'Plumber not found';

	// 					}else{

	// 						$cpddata[$j][0] = $exceldatavalue[0];

	// 						$cpddata[$j][1] = $exceldatavalue[1];

	// 						$cpddata[$j][2] = $exceldatavalue[2];

	// 						$cpddata[$j][3] = $exceldatavalue[3];

	// 						$cpddata[$j][4] = $exceldatavalue[4];

	// 						$cpddata[$j][5] = '1';

	// 						$cpddata[$j][6] = 'Activity should insert';

	// 					}

	// 				}

					

	// 			$j++;

	// 			}

	// 		}

	// 		$phpExcel = new Spreadsheet();

	// 		$phpExcel->setActiveSheetIndex(0)

	// 				->setCellValue('A1','Reg No') // reg

	// 		        ->setCellValue('B1','Points') // point

	// 		        ->setCellValue('C1','User id') //user id 

	// 		        ->setCellValue('D1','Name Surname') // name

	// 		        ->setCellValue('E1','Errors') // error

	// 		        ->setCellValue('F1','Status') // status

	// 		        ->setCellValue('G1','Errors'); // status

	// 		if (isset($cpddata)) {

	// 			$k = 0;

	// 			foreach ($cpddata as $cpddatakey => $cpddatavalue) {

	// 				$counter = $k+1;

	// 				$row = $k+2;

	// 				$phpExcel->setActiveSheetIndex(0)

	// 				         ->setCellValue('A'.$row.'',$cpddatavalue[0]) // reg

	// 				         ->setCellValue('B'.$row.'',$cpddatavalue[1]) // point

	// 				         ->setCellValue('C'.$row.'',$cpddatavalue[2]) //user id 

	// 				         ->setCellValue('D'.$row.'',$cpddatavalue[3]) // name

	// 				         ->setCellValue('E'.$row.'',$cpddatavalue[4]) // error

	// 				         ->setCellValue('F'.$row.'',$cpddatavalue[5]) // status

	// 				         // ->setCellValue('G'.$row.'',$cpddatavalue[4].' '.$cpddatavalue[6]); // status

	// 				         ->setCellValue('G'.$row.'',$cpddatavalue[6]); // status

	// 				$k++;

	// 			}

	// 			$writer = new Xlsx($phpExcel);

	// 			$writer->save($directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx');



	// 			$templatepath = $directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx';

	// 			$type1 	= \PhpOffice\PhpSpreadsheet\IOFactory::identify($templatepath);

	// 			$reader1 = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type1);

	// 			$spreadsheet1 = $reader1->load($templatepath);

	// 			$datas1 	= $spreadsheet1->getActiveSheet()->toArray();

	// 			$tabledata = '<table style = "border-collapse: collapse;width: 100%;">

	// 						<tr>

	// 						    <th>Reg No</th>

	// 						    <th>Error</th>

	// 						</tr>';

	// 			foreach ($datas1 as $datas1key => $datas1value) {

	// 				if ($datas1value[5] == "0") {

	// 					$tabledata .= '<tr>

	// 							    <td>'.$datas1value[0].'</td>

	// 							    <td>'.$datas1value[6].'</td>

	// 						  	</tr>';

	// 				}

	// 			}

	// 			$tabledata .= '</table>';

	// 			if (file_exists($directory.'/assets/uploads/temp/cpd_template.xlsx')) {

	// 				unlink($directory.'/assets/uploads/temp/cpd_template.xlsx');

	// 			}

	// 			echo $tabledata;

	// 		}



	// }

	

	public function proceed1(){

		$filename 		=  $_FILES["filename"]["name"];

		$post 			= $this->input->post();

		$directory 		= dirname(__DIR__, 4);

		$temppath 		= $directory.'/assets/uploads/temp/cpd template.xlsx';

		$file 			= $temppath;

		$type 			= \PhpOffice\PhpSpreadsheet\IOFactory::identify($file);

		$reader 		= \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type);

		$spreadsheet 	= $reader->load($file);

		$datas 			= $spreadsheet->getActiveSheet()->toArray();

		unset($datas[0]);

		$tabledata = '<table style = "border-collapse: collapse;width: 100%;">

						<tr>

						    <th>Reg No</th>

						    <th>Points(optional)</th>

						</tr>';

			foreach ($datas as $dataskey => $datasvalue) {

				$tabledata .= '<tr><td>'.$datasvalue[0].'</td>';
				$tabledata .= '<td>'.(isset($datasvalue[1]) ? $datasvalue[1] : ' ').'</td>';
				$tabledata .= '</tr>';

			}

		$tabledata .= '</table>';

		echo $tabledata;

	}



	public function importdownload(){

		$directory 	 	= dirname(__DIR__, 4);

		$templatepath 	= $directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx';

		if (file_exists($directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx')) {

			unlink($directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx');

		}

		$file 			= $templatepath;

		$type 			= \PhpOffice\PhpSpreadsheet\IOFactory::identify($file);

		$reader 		= \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type);

		$spreadsheet 	= $reader->load($file);

		$datas 			= $spreadsheet->getActiveSheet()->toArray();

		unset($datas[0]);

		$phpExcel = new Spreadsheet();

			$phpExcel->setActiveSheetIndex(0)

					->setCellValue('A1','Reg No') // reg

			        ->setCellValue('B1','Points(optional)') // point

			        ->setCellValue('C1','User id') //user id 

			        ->setCellValue('D1','Name Surname') // name

			        ->setCellValue('E1','Errors'); // status

		$k = 0;

		foreach ($datas as $dataskey => $datasvalue) {

			if (($datasvalue[5] == '0' && $datasvalue[6] =='Plumber not found') || ($datasvalue[5] == '0' && $datasvalue[6] =='Activity already approved') || ($datasvalue[5] == '0' && $datasvalue[6] =='Activity not submitted')) {

				$row = $k+2;

					$phpExcel->setActiveSheetIndex(0)

					         ->setCellValue('A'.$row.'',$datasvalue[0]) // reg

					         ->setCellValue('B'.$row.'',$datasvalue[1]) // point

					         ->setCellValue('C'.$row.'',$datasvalue[2]) //user id 

					         ->setCellValue('D'.$row.'',$datasvalue[3]) // name

					         // ->setCellValue('G'.$row.'',$cpddatavalue[4].' '.$cpddatavalue[6]); // status

					         ->setCellValue('E'.$row.'',$datasvalue[6]); // status

			}$k++;

		}

		$writer = new Xlsx($phpExcel);

		$writer->save($directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx');

		// if (file_exists($templatepath)) {

		// 	unlink($templatepath);

		// }

		echo "file downloaded";



	}

	public function importproceed(){

		// $tempfile = $_FILES["filename"]["name"];

		$post 	= $this->input->post();

		$userid = $this->getUserID();

		$userdetails = $this->getUserDetails();

		$directory 	 = dirname(__DIR__, 4);

		$templatepath = $directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx';

		$file 	= $templatepath;

		$type 	= \PhpOffice\PhpSpreadsheet\IOFactory::identify($file);

		$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($type);

		$spreadsheet = $reader->load($file);

		$datas 	= $spreadsheet->getActiveSheet()->toArray();

		unset($datas[0]);



		foreach ($datas as $key => $value) {

			if ($value[6] == 'Activity already approved' || $value[6] == 'Activity already pending' || $value[6] == 'Activity not submitted') {

				$this->db->select('*');

				$this->db->from('cpd_activity_form');

				$this->db->where('reg_number', $value[0]);

				$this->db->where('cpdtype_id', $post['cpdid']);

				$this->db->where('status', '0');

				$this->db->or_where('status', '3');



				$query = $this->db->get();

				$result = $query->row_array();

				if ($result && $result!='') {

					$updatedata = [

						'status' => '1',

						'points' => $value[1],

						//'admin_comments' => 'Approved by '.$this->config->item('roletype')[$userdetails['roletype']].'',

						'admin_comments'	=>'Approved by '.$userdetails['name'].'',

						'approved_date'		=> date('Y-m-d H:i:s'),

						'updated_by' => $userid,

					];
					$updatedata['origin'] = '1';/* 09/03/2023 */
					$updatedata['submitted_by'] = $this->getUserID();/* 13/03/2023 */

					$this->db->update('cpd_activity_form', $updatedata, ['id' => $result['id']]);

				}

			}



			if ($value[5] =='1') {

				$formdata = [

					'user_id_hide' 		=> $value[2],

					'search_reg_no' 	=> $value[0],

					'name_surname' 		=> $value[3],

					'activity_id_hide' 	=> $post['cpdid'],

					'activity' 			=> $post['activity'],

					'hidden_stream_id' 	=> $post['cpdstream'],

					'points' 			=> $value[1],

					'status' 			=> '1',

					// 'created_at'		=> date('Y-m-d H:i:s'),

					'approved_date'		=> date('Y-m-d H:i:s'),

					'startdate'			=> date('Y-m-d H:i:s'),

					'flag'				=> '1',

					//'admin_comments' 	=> 'Approved by '.$this->config->item('roletype')[$userdetails['roletype']].'',

					'admin_comments'	=>'Approved by '.$userdetails['name'].'',

					// 'created_by'		=> $userid,



				];

				

				$global_result 				= $this->Global_performance_Model->getPointList('all');

	            $global_points = $global_result['16']['point']; 

	            $cpd_points = $value[1];

	            $formdata['performance_point'] = $cpd_points * $global_points;



	            $formdata['performance_status'] = 'performance_status';

	            $formdata['origin'] = '1';/* 09/03/2023 */
	            $formdata['submitted_by'] = $this->getUserID();/* 13/03/2023 */


				$data 	=  $this->Cpdtypesetup_Model->queue_action($formdata);


				// print_r($data);exit();
				$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '27', 'emailstatus' => '1']);

				$status 			= isset($this->config->item('approvalstatus')[$data['cpd_status']]) ? $this->config->item('approvalstatus')[$data['cpd_status']] : '';

			    $recordid=$data['cpd_id'];

                $user_id=$data['user_id'];

			    $userdata					= $this->getUserDetails($user_id);            

                $user_email=$userdata['email']; 

                $activity_name = $formdata['activity'];

				$activitylink=base_url()."plumber/mycpd/index/index/1/".$recordid;


				/* NEW DESIGN - Admin Notification - 09/11/2023 */
                $adminnotification = $this->Communication_Model->getList('row', ['id' => '27', 'msgstatus' => '1']);

                if($adminnotification)
                {
                    $postdata['notification_id']    = '26';
                    $postdata['plumber_id']         = $user_id;

                    $body    = [
                                    '{Plumbers Name and Surname}'   => $data['plumbername'],
                                    '{CPD Status}'             		=> $status,
                                    '{Activity Name}'               => $activity_name,
                                    '{Activity Link}'        		=> '<a href=" '.$activitylink.'">'.base_url().'</a>',
                                    '{Reg No}'          			=> $data['reg_no'],
                                    '{CPD No}' 						=> $data['cpd_id']
                               ];
                   
                    $postdata['body'] = serialize($body);

                    $this->Communication_Model->admin_notification_action($postdata);
                }
                /* NEW DESIGN - Admin Notification - End */

				if($notificationdata){				

								$body 	= str_replace(['{Plumbers Name and Surname}', '{CPD Status}','{Activity Name}','{Activity Link}','{Reg No}','{CPD No}'], [$data['plumbername'],$status,$activity_name,'<a href=" '.$activitylink.'">'.base_url().'</a>',$data['reg_no'],$data['cpd_id']], $notificationdata['email_body']);

								$this->CC_Model->sentMail($user_email, $notificationdata['subject'], $body);

							}

                //echo $body;die;

			}

		}
		$temp 	 			= $directory.'/assets/uploads/temp/cpd template.xlsx';

		// $temp 	 			= $directory.'/assets/uploads/temp/'.$tempfile.'';

		

		if (file_exists($temp)) {

			unlink($temp);

		}

		if (file_exists($templatepath)) {

			unlink($templatepath);

		}

		if (file_exists($directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx')) {

			unlink($directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx');

		}

		echo "CPD Added Successfully.";

	}



	public function sampletemplate(){

		$post = $this->input->post();

		$directory 	 = dirname(__DIR__, 4);

		$sampledirectory 	 = $directory.'/assets/uploads/cpdmassimport/sample';

		if (!is_dir($sampledirectory)) {

			mkdir($sampledirectory, 0755, true);

		}

		if (!file_exists($sampledirectory.'/'.$post['filename'].'')) {

			$phpExcel = new Spreadsheet();

			$phpExcel->setActiveSheetIndex(0)

					->setCellValue('A1','Reg No') // reg

			        ->setCellValue('B1','Points(optional)'); // point

			$writer = new Xlsx($phpExcel);

			$writer->save($sampledirectory.'/'.$post['filename'].'');

		}

		echo "csv template";

	}



	public function error_unlink(){

		$directory 	 		= dirname(__DIR__, 4);

		$errortemplate 	 	= $directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx';

		if (file_exists($errortemplate)) {

			unlink($errortemplate);

		}

		echo "1";

	}



	public function cancel(){



		// $filename =  $_FILES["file"]["name"];

		$directory 	 = dirname(__DIR__, 4);

		$templatepath = $directory.'/assets/uploads/cpdmassimport/cpd_template.xlsx';

		$errortemplate 	 = $directory.'/assets/uploads/cpdmassimport/cpd_errors.xlsx';

		$temp 	 			= $directory.'/assets/uploads/temp/cpd template.xlsx';

		

		if (file_exists($temp)) {

			unlink($temp);

		}

		if (file_exists($templatepath)) {

			unlink($templatepath);

		}

		if (file_exists($errortemplate)) {

			unlink($errortemplate);

		}



		echo "Canceled..";



	}	

	/* NEW CPD - Reward Level - 17/12/2022 */
	public function reward($reward_id='')
	{
		if($reward_id!='')
		{

			$this->checkUserPermission('43', '2', '1');

			$result = $this->Cpdtypesetup_Model->getRewardList('row', ['reward_id' => $reward_id]);
			if($result)
				$pagedata['result'] = $result;
			else
			{
				set_flash_message('error', 'No Record Found.');
				redirect('admin/cpd/Cpdtypesetup/reward'); 
			}
		}
		if($this->input->post())
		{
			$this->checkUserPermission('43', '2', '1');
			$requestData 	= 	$this->input->post();

			if(isset($requestData['type']) && ($requestData['type']=='duration'))
			{
				$resultData1	=  $this->Cpdtypesetup_Model->rewardDurationAction($requestData);
				if($resultData1) $message = 'Depreciating CPD Duration updated successfully.';

					if(isset($resultData1))
						$response = '<div id="customalert" class="alert alert-success alert-rounded">Depreciating CPD Duration updated successfully.</div>'	;
					else
						$response = '<p class="error_class_1">Try Later.</p>';	
					
					echo $response;exit;
			}
			else
			{

				$this->form_validation->set_rules('points', 'points required', 'trim|required|numeric');
				$this->form_validation->set_rules('coc_discount', 'COC discount', 'trim|required|numeric');
				$this->form_validation->set_rules('renewal_discount', 'renewal discount', 'trim|required|numeric');

				$this->form_validation->set_message('required', 'Please provide a %s.');
				$this->form_validation->set_message('integer', 'Please provide digits only.');			

				$this->form_validation->set_error_delimiters('<p class="error_class_1">', '</p>');

				if($this->form_validation->run() == TRUE) 
				{					
					$resultData	=  $this->Cpdtypesetup_Model->rewardAction($requestData);
				
					if($resultData) $message = 'CPD reward level updated successfully.';

					if(isset($resultData))
						set_flash_message('success', $message);			
					else
						set_flash_message('error', 'Try Later.');			
				
					redirect('admin/cpd/Cpdtypesetup/reward');			
				}
			}
		}

		$pagedata['notification'] 	 = $this->getNotification();
		$pagedata['checkpermission'] = $this->checkUserPermission('43', '2');
		$pagedata['id'] 			 = $this->getUserID();
		$pagedata['rewards']		 = $this->Cpdtypesetup_Model->getRewardList('all');
		$pagedata['settings']		 = $this->Systemsettings_Model->getList('row');
		$data['plugins']			 = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			 = $this->load->view('admin/cpd/cpdreward/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}



	

}

