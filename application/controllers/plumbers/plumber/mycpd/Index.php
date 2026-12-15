<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class index extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		

		$this->load->model('Mycpd_Model');

		

	}

	

	public function index($pagestatus='',$id='')

	{

		// echo "pagestatus-".$pagestatus;die;

		$userid = $this->getUserID();		

		$this->mycpdindex($pagestatus,$id,$userid);

		

	}



	// Plumber Reg number search

	public function userRegDetails()

	{



		$postData = $this->input->post();		  

		if($postData['type'] == 3)

		{

			$data 	=   $this->Mycpd_Model->autosearchPlumberReg($postData);

		}



	  	// echo json_encode($data); exit;



		if(!empty($data) && count($data)>0 ) {

		?>

			<ul id="name-list">

			<?php

			foreach($data as $key=>$val) {

				$reg_no = $val["registration_no"];

				$name_surname = $val["name"].' '.$val["surname"];

				// if(isset($val["surname"])){

				// 	$name = $name.' '.$val["surname"];

				// }

			?>

			<li onClick="selectuser('<?php echo $reg_no; ?>','<?php echo $val["id"]; ?>','<?php echo $name_surname; ?>');"><?php echo $reg_no; ?></li>

			<?php } ?>

			</ul>

<?php 	} 

	}



		//CPD Activity search

	public function activityDetails()

	{



		$postData 			= $this->input->post();

		$userid 			= $this->getUserID();

		$postData['userid'] = $userid;



		$cpdverify = $this->Mycpd_Model->cpdverification($postData);

		//print_r($this->db->last_query());die;

		if (count($cpdverify) > 0) {

			$act = []; /* 06/07/2023 */
			foreach ($cpdverify as $cpdverifykey => $cpdverifyvalue) {

				if ($cpdverifyvalue['cpdtype_id']!='0') {

					/* 06/07/2023 */
					if($cpdverifyvalue['allow_repeat']!='')					
					{
						if($cpdverifyvalue['allow_repeat']=='2')
						{
							@$act[$cpdverifyvalue['cpdtype_id']]++;				
						}
						elseif(($cpdverifyvalue['allow_repeat']=='3')  || ($cpdverifyvalue['allow_repeat']=='1'))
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

			$postData['pagetype'] = 'plumbercpd';

			$data 	=   $this->Mycpd_Model->autosearchActivity($postData);

			//print_r($this->db->last_query());die;

		}

	  	//echo json_encode($data); exit;



		if(!empty($data)) {

		?>

			<ul id="name-list1">

			<?php

			foreach($data as $key=>$val) {

				if ($val["activity"] !='') {

				///

				//print_r($val['startdate']);die;

				if ($val['startdate']) {

					$startDate1 = date('m-d-Y', strtotime($val['startdate']));

				}

				$activity 		= $val["activity"];

				$startDate 		= $startDate1;

				$cpd_Stream 	= (isset($this->config->item('cpdstream')[$val["cpdstream"]])) ? $this->config->item('cpdstream')[$val["cpdstream"]] : '';

				$cpd_Stream_id 	= $val["cpdstream"];

				$cpdPoints 		= $val["points"];

			?>

			<li onClick="selectActivity('<?php echo $activity; ?>','<?php echo $val["id"]; ?>','<?php echo $startDate; ?>','<?php echo $cpd_Stream; ?>','<?php echo $cpdPoints; ?>','<?php echo $cpd_Stream_id; ?>');"><?php echo $activity; ?></li>

			<?php } } ?>

			</ul>

<?php 	} 

	}


	//code added by thilip
	public function DTCpdQueue1()

	{

		$post 			= $this->input->post();		


		// print_r($post);exit();
		$userdetails 	= $this->getUserDetails();

		

		$dbexpirydate = $userdetails['expirydate'];

		// $dbexpirydate = $userdetails['renewal_date'];



		$totalcount 	= $this->Mycpd_Model->getQueueList('count', ['user_id' => [$post['user_id']]]+$post);



		$results 		= $this->Mycpd_Model->getQueueList('all', ['user_id' => [$post['user_id']] ]+$post);	
		// echo '<pre>';print_r($results);exit();





		//echo '<pre>'; print_r($this->db->last_query()); exit; 





		// print_r($this->db->last_query());die;

		/*$totalcount 	= $this->Mycpd_Model->getQueueList('count', ['status' => [$post['pagestatus']], 'user_id' => [$post['user_id']], 'dbexpirydate' => $userdetails['renewal_date']]+$post);

		$results 		= $this->Mycpd_Model->getQueueList('all', ['status' => [$post['pagestatus']], 'user_id' => [$post['user_id']], 'dbexpirydate' => $userdetails['renewal_date']]+$post);*/



		// print_r($this->getUserDetails());die;

		$totalrecord 	= [];

		if(count($results) > 0){

			foreach($results as $result){

				if ($result['status']==0) {

					$color 		= 'pending';/* NEW CPD - 24/12/2022 */

					$statuz 	= 'Pending';

					$awardPts 	= '';

					$action 	= '


					<a onClick="tempfunction('.$post['pagestatus'].','.$result['id'].')" ><i class="fa-solid fa-chevron-right"></i></a>


					';

				}elseif($result['status']==1){
					$color 		= 'approve';/* NEW CPD - 24/12/2022 */

					$statuz 	= 'Approved';

					$awardPts 	= $result['points'];

					$action 	= '

						<a onClick="tempfunction('.$post['pagestatus'].','.$result['id'].')" ><i class="fa-solid fa-chevron-right"></i></a>

					';
					
				}elseif($result['status']==3){

					$color 		= 'not-submit';/* NEW CPD - 24/12/2022 */

					$statuz 	= 'Not Submitted';

					$awardPts 	= '';

					$action 	= '


					<a onClick="tempfunction('.$post['pagestatus'].','.$result['id'].')" ><i class="fa-solid fa-chevron-right"></i></a>


					';

				}else{


						$color 		= 'reject';/* NEW CPD - 24/12/2022 */

						$statuz 	= 'Rejected';

						$awardPts 	= 0;

					

					

					// $action 	= '

					// <div class="table-action">

					// <a href="'.base_url().'plumber/mycpd/index/index/'.$post['pagestatus'].'/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>

					// </div>

					//';

					$action 	= '

						<a onClick="tempfunction('.$post['pagestatus'].','.$result['id'].')" ><i class="fa-solid fa-chevron-right"></i></a>

					';

				}



				// Attachments
				

				if ($result['file1']!='') {

					$file1Images 	= 	explode(',',$result['file1']);
					$images 		=	$file1Images[0];

					$attach = '<span><a data-lightbox="img" href="'.base_url().'assets/uploads/cpdqueue/'.$images.'" target="_blank" class="lb-initialized"><img src="'.base_url().'assets/uploads/cpdqueue/'.$images. '" alt="Image" class="photo_image"></a></span>';

				}else{

					$attach = '<span></span>';

				}

				/* NEW CPD - 24/12/2022 */

				if(($this->settings['cpd_mode']=='1') && ($statuz=='Rejected'))

					$statuz = 'Declined';



				$totalrecord[] = 	[

					'date' 					=> 	date("d/m/Y", strtotime($result['cpd_start_date'])),

					'acivity' 				=> 	$result['cpd_activity'],

					'streams' 				=> 	isset($this->config->item('cpdstream')[$result['cpd_stream']]) ? $this->config->item('cpdstream')[$result['cpd_stream']] : '',

					'comments' 				=> 	$result['comments'],

					'points' 				=> 	$awardPts,

					'attachment' 			=> 	'<div class="img_icon">'.$attach.'</div>',

					'status' 				=> 	(($this->settings['cpd_mode']=='1') ? ('<span class="'.$color.'">'.$statuz.'</span>'):$statuz),/* NEW CPD - 24/12/2022 */

					'weighting'				=>  $result['depreciated_value'],/* NEW CPD - 24/12/2022 */

					'row_id'				=>  $result['id'],/* NEW CPD - 24/12/2022 */

					'action'				=> 	$action

				];

			}

		}

		// print_r($totalrecord);exit();

		$json = array(

			"draw"            => intval($post['draw']),   

			"recordsTotal"    => intval($totalcount),  

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);

	}
	//code end by thilip



	public function year_cron(){

		$userid 					= $this->getUserID();

		$currentyear 				= strtotime(date("Y"));

		$requestData1['flag'] 		= '2';

		

		$date = $this->db->select('*')->from('cpd_activity_form')->where('user_id',$userid)->get()->result_array();

		foreach ($date as $key => $value) {

			$DBYear = date("Y",strtotime($value['created_at']));

			$strDBYear  = strtotime(date("Y",strtotime($value['created_at'])));

			if ($strDBYear<$currentyear) {

				

				$query = $this->db->update('cpd_activity_form', $requestData1, ['id' => $value['id']]);

			}



		}

		

	}



	public function getAttachment($data){

		

		$query = $this->db->select('*')->from('cpd_activity_form')->where('id',$data)->get()->row_array();



		if(preg_match('/^[^.][-a-z0-9_.]+[a-z]$/i', $query['file1'])){

        $filepath = FCPATH.'assets/uploads/cpdqueue/'.$query['file1'];

        if(file_exists($filepath)) {

            header('Content-Description: File Transfer');

            header('Content-Type: application/octet-stream');

            header('Content-Disposition: attachment; filename="'.basename($filepath).'"');

            header('Expires: 0');

            header('Cache-Control: must-revalidate');

            header('Pragma: public');

            header('Content-Length: ' . filesize($filepath));

            flush(); // Flush system output buffer

            readfile($filepath);

            die();

        } else {

            http_response_code(404);

	        die();

        }

    } else {

        die("Invalid file name!");

    }



		

	}

	//code added by thilip
	public function edit_cpd()
	{
		// print_r($this->input->post());exit();

		$post 			= $this->input->post();

		$pagestatus 	= $post['page'];

		$id 			= $post['id'];

		$userdetails 	= $this->getUserDetails();

		$settingsCPD 	= $this->db->select('*')->from('settings_cpd')->get()->result_array();

		$designationDB 	= $this->config->item('designation2')[$userdetails['designation']];

		if ($id != '') {
			$dbexpirydate = $userdetails['expirydate'];

			$result = $this->Mycpd_Model->getQueueList('row',['id' => $id,'pagestatus' => $pagestatus]);

			if($result){

				$pagedata['result'] = $result;

			}
		}
		echo json_encode($pagedata);exit();
	}

	public function edit_page()
	{

			$formDataArray 		= 	$this->input->post('formdata');
			
			$decodedFormData 	= urldecode($formDataArray);
			parse_str($decodedFormData, $requestData);
			// print_r($requestData);exit();
			$requestData['origin'] = 3; /* 09/03/2023 */
			$requestData['submitted_by'] = $this->getUserID();/* 13/03/2023 */

			/* NEW CPD - 24/12/2022 */
			if($this->settings['cpd_mode'] =='1')
			{
				$requestData['image1'] = $requestData['image'];
				$requestData['image'] = explode(',',$requestData['image']);
				$requestData['submit'] = $requestData['submit_type'];
			}		

			if($requestData['submit']=='submit'){
				// echo "string";exit();

				$requestData['performance_status'] = 'performance_status';



				$data 	=  $this->Mycpd_Model->actionInsert($requestData);
				if($data) $message = 'CPD activity updated.';

			}elseif($requestData['submit']=='save'){
				// echo "<pre>";

				// print_r($requestData);die;



				$data 	=  $this->Mycpd_Model->actionSave($requestData);

				// echo "<pre>";

				// print_r($this->db->last_query());die;

				if($data) $message = 'CPD activity updated successfully.';

			}

			else{

				$data 			= 	$this->Mycpd_Model->changestatus($requestData);

				$message		= 	'CPD activity deleted successfully.';

			}



			if(isset($data)) $this->session->set_flashdata('success', $message);

			else $this->session->set_flashdata('error', 'Try Later.');

			

			echo json_encode(array('success' => true));	
	}

	function pendingpoints()
	{
		$data 	= $this->input->post();
		$pending_points 			= $this->Mycpd_Model->pendingPoints('all',['user_id' =>$data['id']]);
		$totalPoints = 0;
		foreach ($pending_points as $row) {
		    $totalPoints += $row['points'];
		}
		echo json_encode($totalPoints);	

	}


}

