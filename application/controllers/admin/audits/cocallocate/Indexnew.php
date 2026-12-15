<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Indexnew extends CC_Controller 

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Auditor_allocatecoc_Model');

		$this->load->model('Communication_Model');

		$this->load->model('Systemsettings_Model');

		$this->load->model('CC_Model');

		$this->load->model('Auditor_Model');

		$this->load->model('Coc_Model');
		$this->load->model('Coc_Ordermodel');

	}

	

	public function index()

	{

		$this->checkUserPermission('27', '1');	

		$userid = $this->getUserID();	



		if($this->input->post()){

			$requestData 	= 	$this->input->post();

			

			foreach($requestData['allocate'] as $allocate){

				$auditorid 	= $allocate['auditorid'];

				$plumberid 	= $allocate['plumberid'];

				$cocid 		= $allocate['cocid'];

				

				$result 					=  	$this->Auditor_allocatecoc_Model->action(['auditor_id' => $auditorid, 'coc_id' => $cocid]);	

			
				if($result){

					$plumberdata		= $this->getUserDetails($plumberid);				

					$auditordata		= $this->getUserDetails($auditorid);	

					/*** Start - 03/09/2022 ***/
					$adminchat = [
						'cocid' 	=> $cocid,
						'fromid' 	=> $requestData['adminid'],						
						'toid' 		=> $auditorid,
						'message' 	=> 'Admin : Hi '.$plumberdata['name'].', This COC has been allocated to an Auditor which will be in contact with you soon',
						'state1' 	=> '1',
						'type' 		=> '1',
						'created_by'=> '2'
					];
					$this->Chat_Model->action($adminchat);
					/*** End ***/

					$this->CC_Model->diaryactivity(['adminid' => $this->getUserID(), 'plumberid' => $plumberid, 'auditorid' => $auditorid, 'cocid' => $cocid, 'action' => '8', 'type' => '1']);					

					/* NEW DESIGN - Admin Notification - 09/11/2023 */
                    $adminnotification = $this->Communication_Model->getList('row', ['id' => '20', 'msgstatus' => '1']);

                    if($adminnotification)
                    {
                        $postdata['notification_id']    = '20';
                        $postdata['plumber_id']         = $plumberid;

                        $subject    = ['{cocno}'       => $cocid];

                        $body    = [
                                        '{Plumbers Name and Surname}'       => $plumberdata['name'],
                                        '{COC number}'             			=> $cocid,
                                        '{Auditors Names and Surname}'      =>form_dropdown('auditors_list',  $auditordata, '', ['id' => 'auditors_list', 'class' => 'form-control'])                                      
                                   ];

                        $postdata['subject'] = serialize($subject);                       
                        $postdata['body'] = serialize($body);

                        $this->Communication_Model->admin_notification_action($postdata);
                    }
                    /* NEW DESIGN - Admin Notification - End */		

					$notificationdata 	= $this->Communication_Model->getList('row', ['id' => '20', 'emailstatus' => '1']);

					$settingsdetail 	= $this->Systemsettings_Model->getList('row');

					

					if($notificationdata){

						$array1 = ['{Plumbers Name and Surname}','{COC number}', '{Auditors Names and Surname}'];

						$array2 = [$plumberdata['name'], $cocid, $auditordata['name']];

						

						$body 		= str_replace($array1, $array2, $notificationdata['email_body']);

						$subject 	= str_replace(['{cocno}'], [$cocid], $notificationdata['subject']);

						$this->CC_Model->sentMail($plumberdata['email'], $subject, $body);

					}

					

					if($settingsdetail && $settingsdetail['otp']=='1'){

						$smsdata 	= $this->Communication_Model->getList('row', ['id' => '20', 'smsstatus' => '1']);

			

						if($smsdata){

							$sms = str_replace(['{number of COC}', '{auditors name and surname}'], [$cocid, $auditordata['name']], $smsdata['sms_body']);

							$this->sms(['no' => $plumberdata['mobile_phone'], 'msg' => $sms]);

						}

					}

				}

			}

			

			redirect('admin/audits/cocallocate/indexnew');

		}

		

		$pagedata['notification'] 		= $this->getNotification();

		//$pagedata['company'] 			= $this->getCompanyList();

		//$pagedata['province'] 			= $this->getProvinceList();

		//$pagedata['plumberstatus'] 		= $this->config->item('plumberstatus');

		$pagedata['checkpermission'] 	= $this->checkUserPermission('27', '2');

		$pagedata['userdetails']        =   $this->getUserDetails();

		//$pagedata['totalcoccount'] 		= $this->Auditor_allocatecoc_Model->getCOCList('count', []);		

		

		$data['plugins']				= ['datatables', 'datatablesresponsive', 'datepicker','sweetalert','select2'];



		$pagedata['getrecommendradio']	= $this->Systemsettings_Model->getList('row');	

		$pagedata['coclogged']			= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'] ] );	



		///echo $this->db->last_query();
		//echo $pagedata['coclogged'];

		//SELECT COUNT(*) AS `numrows` FROM ( SELECT `sm`.* FROM `stock_management` `sm` WHERE ( `sm`.`coc_status` IN('2') OR `sm`.`coc_orders_status` IN('2') ) GROUP BY `sm`.`id` ) CI_count_all_results

		//SELECT COUNT(*) AS `numrows` FROM ( SELECT `sm`.* FROM `stock_management` `sm` WHERE ( `sm`.`coc_status` IN('2') OR `sm`.`coc_orders_status` IN('2') ) GROUP BY `sm`.`id` ) CI_count_all_results328

		//SELECT COUNT(*) AS `numrows` FROM ( SELECT sm.id FROM `stock_management` `sm` WHERE `sm`.`coc_status` = '2' AND `sm`.`coc_orders_status` IN('2') GROUP BY `sm`.`id` ) CI_count_all_results


		
		$this->db->select("sm.id", false);
		$this->db->from('stock_management sm');		
		$this->db->where_in('sm.coc_orders_status', '2');
		$this->db->or_where('sm.coc_status', '2');
		$this->db->group_by('sm.id');
		//$query   = $this->db->get();
		$results = $this->db->count_all_results();
		//echo $this->db->last_query();
		//echo '<pre>';print_r($results);

		$pagedata['auditorcount'] 		= $this->Coc_Model->getCOCList('count',['auditstatus' =>['1'] ] ,['page' => 'auditordetails'] );	
		/* 06/10/2022 */
		//$pagedata['installations'] 		= $this->Installationtype_Model->getList('all', ['ids' => range(1,8)]);

	// 	$searchParams = [
	// 		'search_keyword' => 'all_list',
	// 		'type'           => '5'
	 //  ];
     // $auditorList               = $this->Coc_Ordermodel->autosearchAuditor($searchParams);
	
	// 	 $autosearchAuditorList     = array_column($auditorList, 'full_name', 'id');

	// 	 $autosearchAuditorList     = ['' => 'Select Auditor'] + $autosearchAuditorList;

	 //   $pagedata['auditor_list']  = $autosearchAuditorList;

		$data['content'] 				    = $this->load->view('admin/audits/cocallocate/indexnew', (isset($pagedata) ? $pagedata : ''), true);

		

		$this->layout2($data);		

	}

	public function new()
	{
		$post 		= $this->input->post();

		$default_days 		= isset($post['coc_log_date']) && ($post['coc_log_date'] != '') ? $post['coc_log_date'] : 18;
		$start_date_range   = isset($post['start_date_range']) && ($post['start_date_range'] != '') ? $post['start_date_range'] : 0;
		$end_date_range   	= isset($post['end_date_range']) && ($post['end_date_range'] != '') ? $post['end_date_range'] : 0;
		$default_ratio 		= isset($post['audit_ratio']) && ($post['audit_ratio'] != '') ? $post['audit_ratio'] : 4.5;
		$default_operator 	= isset($post['audit_ratio']) && ($post['audit_ratio'] != '') ? '<=' : '>=';
		$sort 				= isset($post['sorting']) && ($post['sorting'] != '') ? strtolower($post['sorting']) : 'asc';
		$compulsory_audit   = isset($post['compulsory_audit']) && ($post['compulsory_audit'] == '1') ? '1' : '0';
		$coc_number			= isset($post['coc_number']) && ($post['coc_number'] !='') ? $post['coc_number'] : '0';
		$actionsrc			= isset($post['actionsrc']) && ($post['actionsrc'] !='') ? $post['actionsrc'] : '0';

		$date_year = date('Y-m-d 00:00:00', strtotime('-1 year'));

		if($start_date_range==0 && $end_date_range==0){
			$today = new DateTime();
			$thisWeekSunday = clone $today;
			if ($today->format('w') == 0) {
			    $thisWeekSunday = $today;
			} else {
			    $thisWeekSunday->modify('last sunday');
			}

			$lastWeekMonday = clone $thisWeekSunday;
			$lastWeekMonday->modify('-6 days');

			$from_date = $lastWeekMonday->format('Y-m-d') . ' 00:00:00';
    		$to_date   = $thisWeekSunday->format('Y-m-d') . ' 23:59:59';
		}else{
			$from_date = date('Y-m-d 00:00:00', strtotime($start_date_range));
    		$to_date   = date('Y-m-d 23:59:59', strtotime($end_date_range));
		}
		//$from_date = date('Y-m-d 00:00:00', strtotime("-$default_days days"));
		//$to_date   = date('Y-m-d 23:59:59');

		

		// $audit_sql = 'select user_id,count(id) as auditcount from stock_management where auditorid !="0" and (audit_allocation_date) >="'.$date_year.'" group by user_id';

		// $coc_sql = 'select sm.user_id,count(sm.id) as coccount from stock_management sm join coc_log cl on cl.coc_id=sm.id where sm.coc_status ="2" and (cl.log_date) >="'.$date_year.'" group by user_id';		

		// $this->db->select("
		//         sm.user_id,
		//         concat(ud.name, ' ', ud.surname) as plumbername,
		//         up.registration_no as regno,
		// 		cd.company,
		// 		p.name as provincename,
		// 		c.name as cityname,
		//         a.auditcount,
		//         c.coccount,
		//         ROUND((CASE WHEN c.coccount > 0 
		//              THEN (a.auditcount / c.coccount) * 100 
		//              ELSE 0 END), 2) AS auditratio
		//     ", false);
		// $this->db->from('stock_management sm');
	    // $this->db->join('users_detail ud', 'sm.user_id=ud.user_id', 'left');
	    // $this->db->join('users_plumber up', 'sm.user_id=up.user_id', 'left');
	    // $this->db->join('users_detail cd', 'cd.user_id=up.company_details', 'left');
	    // $this->db->join('users_address ua2', 'sm.user_id=ua2.user_id and ua2.type="2"', 'left');
	    // $this->db->join('province p', 'ua2.province=p.id','left');
	    // $this->db->join('city c', 'ua2.city=c.id','left');
	    // $this->db->join("($audit_sql) a", 'a.user_id = sm.user_id', 'left');
	    // $this->db->join("($coc_sql) c", 'c.user_id = sm.user_id', 'left');
	    // $this->db->join('coc_log cl', 'cl.coc_id = sm.id');
	    // if($compulsory_audit=='1'){
	    // 	$this->db->join('compulsory_audit_listing comp', 'comp.user_id = sm.user_id');
	    // 	$this->db->where('comp.status', '1') ;
	    // }
	    // if($coc_number > '0'){
	    // 	$this->db->where('sm.id', $coc_number) ;
	    // }
	    // $this->db->where('sm.coc_status', '2');
	    // /*$this->db->group_start();
	    //     $this->db->where('(cl.log_date) >=', $from_date);
	    //     $this->db->where('(cl.log_date) <=', $to_date);
	    // $this->db->group_end();*/
	    // $this->db->group_by('sm.user_id');
	    // //$this->db->having("auditratio $default_operator", $default_ratio);
	    // //$this->db->order_by('auditratio', $sort); 
	    // if(isset($post['start']) && isset($post['length'])){
		// 	$this->db->limit($post['length'], $post['start']);
		// }

		// $query   = $this->db->get();
		// $results = $query->result_array();	


		//$totalcount = $this->getPlumbersList('count',$date_year,$coc_number,$from_date,$to_date,$post,$compulsory_audit);

		$default_operator = '<=';		
		$results = $this->getPlumbersList('all',$date_year,$coc_number,$from_date,$to_date,$post,$compulsory_audit, $sort,$default_operator,$default_ratio);
		//echo $this->db->last_query();

		$ops = [
		    '<='  => fn($a,$b) => $a < $b,
		    '>='  => fn($a,$b) => $a > $b
		];	

		

		$totalrecord = [];
		if(!empty($results)){

				$page  = isset($post['draw']) ? (int)$post['draw'] : 1;
			    $limit = isset($post['length']) ? (int)$post['length'] : 1;
				$offset = isset($post['start']) ? (int)$post['start'] : 0;

				$filteredCount = 0;$i=0;
			    foreach ($results as $result) {
			        // $auditratio = ($result['coccount'] > 0 && $result['auditcount'] > 0)
			        //     ? round(($result['auditcount'] / $result['coccount']) * 100, 2)
			        //     : 0;

			        // if (!$ops[$default_operator]($auditratio, $default_ratio)) {
			        //     continue;
			        // }			        

			        $totalrecord[] = [
			            'plumbername' => $result['plumbername'],
			            'regno'       => $result['regno'],
			            'company'     => $result['company'],
			            'city'        => $result['cityname'],
			            'province'    => $result['provincename'],
			            'audit'       => $result['auditratio'],
			            'user_id'     => $result['user_id'],
			            'coccount'    => $result['coccount'],
			            'coc_link'    => "<a href='javascript:void(0);' class='cocaccordion' data-coc-count='' data-user-id='".$result['user_id']."'><i class='fa fa-caret-up caretup'></i><i class='fa fa-caret-down caretdown displaynone'></i></a>"
			        ];
			        $filteredCount++;
			        $i++;
			    }

			    // usort($totalrecord, function($a, $b) use ($sort) {
			    //     return $sort == 'asc'
			    //         ? $a['audit'] <=> $b['audit']
			    //         : $b['audit'] <=> $a['audit'];
			    // });
		}

		//$paged_data = array_slice($totalrecord, $offset, $limit);
		
		$json = array(
			//"draw"            => intval($post['draw']),   
			"recordsTotal"    => count($totalrecord),  
			"recordsFiltered" => count($totalrecord),
			"i"            	  => $sort,
			"data"            => $totalrecord,
			"page" 			  => intval($post['start']),
		);

		echo json_encode($json);	
	}

	public function getPlumbersList($type,$date_year,$coc_number,$from_date,$to_date,$post,$compulsory_audit, $sort,$default_operator,$default_ratio){
		$this->db->select("
		        sm.user_id,
		        concat(ud.name, ' ', ud.surname) as plumbername,
		        up.registration_no as regno,
				cd.company,
				p.name as provincename,
				c.name as cityname,				
    			COUNT(CASE WHEN sm.coc_status = '2' AND cl.log_date >= '$date_year' THEN sm.id END) AS coccount,
    			 ROUND(
		            CASE WHEN COUNT(CASE WHEN sm.coc_status = '2' AND cl.log_date >= '$date_year' THEN sm.id END) > 0
		            THEN (COUNT(CASE WHEN sm.auditorid != '0' AND sm.audit_allocation_date >= '$date_year' THEN sm.id END) /
		                  COUNT(CASE WHEN sm.coc_status = '2' AND cl.log_date >= '$date_year' THEN sm.id END)) * 100
		            ELSE 0 END, 2
		        ) AS auditratio         		        
		    ", false);
		//$this->db->from('stock_management sm');
		$this->db->from('coc_log cl');	 
		$this->db->join('stock_management sm', 'sm.id = cl.coc_id','left'); 
	    $this->db->join('users_detail ud', 'sm.user_id=ud.user_id', 'left');
	    $this->db->join('users_plumber up', 'sm.user_id=up.user_id', 'left');
	    $this->db->join('users_detail cd', 'cd.user_id=up.company_details', 'left');
	    $this->db->join('users_address ua2', 'sm.user_id=ua2.user_id and ua2.type="2"', 'left');
	    $this->db->join('province p', 'ua2.province=p.id','left');
	    $this->db->join('city c', 'ua2.city=c.id','left');
	    //$this->db->join('coc_log cl', 'cl.coc_id = sm.id');
	    $this->db->join('auditor_allocation aa', 'aa.coc_id=cl.coc_id','left');	
	    if($compulsory_audit=='1'){
	    	$this->db->join('compulsory_audit_listing comp', 'comp.user_id = sm.user_id');
	    	$this->db->where('comp.status', '1') ;
	    }
	    if($coc_number > '0'){
	    	$this->db->where('sm.id', $coc_number) ;
	    }
	    $this->db->where('sm.coc_status', '2');
	    // $this->db->where('sm.auditorid', '0');
		$this->db->where('sm.auditorid IS NULL', null, false);	    
		$this->db->where('aa.coc_id IS NULL', null, false);
	    // $this->db->group_start();
	    //     $this->db->where('(cl.log_date) >=', $from_date);
	    //     $this->db->where('(cl.log_date) <=', $to_date);
	    // $this->db->group_end();
	    $this->db->group_by('sm.user_id');
	    $this->db->having("auditratio $default_operator", $default_ratio);
	    $this->db->order_by('sm.user_id', 'asc'); 
	    $this->db->order_by('auditratio', $sort); 


	    //if($type!=='count' && isset($post['start']) && isset($post['length'])){
		 	$this->db->limit($post['length'], $post['start']);
		//}


		if($type=='count'){
			$results = $this->db->count_all_results();
		}else{

			$query   = $this->db->get();
			$results = $query->result_array();
		}
		//echo $this->db->last_query();
		return $results;
	}

	public function coc_new()
	{ 
		$post 		= $this->input->post();

		$default_days 		= isset($post['coc_log_date']) && ($post['coc_log_date'] != '') ? $post['coc_log_date'] : 18;
		$start_date_range   = isset($post['start_date_range']) && ($post['start_date_range'] != '') ? $post['start_date_range'] : 0;
		$end_date_range   	= isset($post['end_date_range']) && ($post['end_date_range'] != '') ? $post['end_date_range'] : 0;
		$default_ratio 		= isset($post['audit_ratio']) && ($post['audit_ratio'] != '') ? $post['audit_ratio'] : 4.5;
		$default_operator 	= isset($post['audit_ratio']) && ($post['audit_ratio'] != '') ? '<=' : '>=';
		$sort 				= isset($post['sorting']) && ($post['sorting'] != '') ? strtolower($post['sorting']) : 'asc';
		$compulsory_audit   = isset($post['compulsory_audit']) && ($post['compulsory_audit'] == '1') ? '1' : '0';
		$coc_number			= isset($post['coc_number']) && ($post['coc_number'] !='') ? $post['coc_number'] : '0';
		$actionsrc			= isset($post['actionsrc']) && ($post['actionsrc'] !='') ? $post['actionsrc'] : '0';

		$user_id			= isset($post['user_id']) && ($post['user_id'] !='') ? $post['user_id'] : '0';

		$default_operator = '<=';		
		$date_year = date('Y-m-d 00:00:00', strtotime('-1 year'));

		if($start_date_range==0 && $end_date_range==0){
			$today = new DateTime();
			$thisWeekSunday = clone $today;
			if ($today->format('w') == 0) {
			    $thisWeekSunday = $today;
			} else {
			    $thisWeekSunday->modify('last sunday');
			}

			$lastWeekMonday = clone $thisWeekSunday;
			$lastWeekMonday->modify('-6 days');

			$from_date = $lastWeekMonday->format('Y-m-d') . ' 00:00:00';
    		$to_date   = $thisWeekSunday->format('Y-m-d') . ' 23:59:59';
		}else{
			$from_date = date('Y-m-d 00:00:00', strtotime($start_date_range));
    		$to_date   = date('Y-m-d 23:59:59', strtotime($end_date_range));
		}		

		$this->db->select("
		        sm.user_id,
		        cl.coc_id,
		        IF(cl.specialisations = '', cl.installationtype, concat(cl.installationtype, ',', cl.specialisations)) as installationcode,
				p.name as provincename,
				c.name as cityname,
				s.name as suburbname,
		        COUNT(CASE WHEN sm.coc_status = '2' AND cl.log_date >= '$date_year' THEN sm.id END) AS coccount,
    			 ROUND(
		            CASE WHEN COUNT(CASE WHEN sm.coc_status = '2' AND cl.log_date >= '$date_year' THEN sm.id END) > 0
		            THEN (COUNT(CASE WHEN sm.auditorid IS NOT NULL AND sm.audit_allocation_date >= '$date_year' THEN sm.id END) /
		                  COUNT(CASE WHEN sm.coc_status = '2' AND cl.log_date >= '$date_year' THEN sm.id END)) * 100
		            ELSE 0 END, 2
		        ) AS auditratio 		        
		    ", false);
		$this->db->from('coc_log cl');	 
		$this->db->join('stock_management sm', 'sm.id = cl.coc_id','left'); 
	    $this->db->join('province p', 'cl.province=p.id','left');
	    $this->db->join('city c', 'cl.city=c.id','left');
	    $this->db->join('suburb s', 'cl.suburb=s.id','left');	
	    $this->db->join('auditor_allocation aa', 'aa.coc_id=cl.coc_id','left');	
	    if($coc_number > '0'){
	    	$this->db->where('sm.id', $coc_number) ;
	    }
	    $this->db->where('sm.coc_status', '2');
	    $this->db->where('sm.auditorid IS NULL', null, false);
	    $this->db->where('aa.coc_id IS NULL', null, false);
	    if($user_id > '0'){
		    $this->db->where('sm.user_id', $user_id);
		}
	    /*$this->db->group_start();
	        $this->db->where('(cl.log_date) >=', $from_date);
	        $this->db->where('(cl.log_date) <=', $to_date);
	    $this->db->group_end();*/
	    $this->db->group_by('cl.id');
	    $this->db->having("auditratio $default_operator", $default_ratio);
	    $this->db->order_by('auditratio', $sort); 

		$query   = $this->db->get();
		$results = $query->result_array();	

		//echo $this->db->last_query();

		echo json_encode(array("result" => $results));
	}

	public function getcoc(){
		$post 			= $this->input->post();

		$coc_number			= isset($post['coc_number']) && ($post['coc_number'] !='') ? $post['coc_number'] : '0';

		$this->db->select("
				sm.user_id,
		        cl.coc_id,
		        IF(cl.specialisations = '', cl.installationtype, concat(cl.installationtype, ',', cl.specialisations)) as installationcode,
				p.name as provincename,
				c.name as cityname,
				s.name as suburbname,
				sm.coc_status	        
		    ", false);
		$this->db->from('coc_log cl');
		$this->db->join('stock_management sm', 'sm.id=cl.coc_id','left');	 
	    $this->db->join('province p', 'cl.province=p.id','left');
	    $this->db->join('city c', 'cl.city=c.id','left');
	    $this->db->join('suburb s', 'cl.suburb=s.id','left');
	    $this->db->where('cl.coc_id', $coc_number) ;	    

		$query   = $this->db->get();
		$results = $query->row_array();	

		echo json_encode(array("result" => $results));		
	}


	

	

	public function DTAllocateAudit()

	{

		$rollingavg 		= $this->getRollingAverage();

		$date				= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));

		

		$post 					= $this->input->post();

		// print_r($post);exit();

		$post['rollingavg'] 	= $date;

		/*** Start - 08/09/2022 ***/
		$post['auditor_ratio'] = 'NO';
		$post['suburb'] = 'NO';
		//$post['allocate_limit'] = 100;
		/*** End ***/
		$audit_start 	= $post['audit_ratio_start'];
		$audit_end		= $post['audit_ratio_end'];
		if (!empty($post['auditor_id'])) {
			$area 			= $this->Auditor_Model->getareaList('row',['id' => $post['auditor_id']]);
			$codes 			= $this->Auditor_Model->getinstallationcodes('row',['id' => $post['auditor_id']]);
			$post['area'] 	= $area;
			$post['code'] 	= $codes;
		}
		$results 			= $this->Auditor_allocatecoc_Model->getList('all', $post);
		// $results 				= $this->Auditor_allocatecoc_Model->getList1('all', $post);

		// echo "<pre>";print_r($results);exit();
		$checkpermission	= $this->checkUserPermission('27', '2');



		$totalrecord 	= [];

		$noofcoc		= 0;

		$noofcocbr		= 0;

		

		if(count($results) > 0){

			$coccountattr = '';

			

			$perpage 			= 50; 

			$perpagecount 		= 0;

			$iterationcount 	= 0;

			$start 				= 0+(isset($post['iterationcount']) ? $post['iterationcount'] : 0);

			
			// echo "<pre>";print_r($results);exit();
			for($i=$start; $i<count($results); $i++){

				$iterationcount = $i+1;

				$result = $results[$i];

				

				if(isset($post['no_coc_allocation']) && ($post['no_coc_allocation']!='')){

					$postcocallocation 	= $post['no_coc_allocation'];

					$noofcoc 			+= $result['coccount'];

					

					if($noofcocbr==1){

						break;

					}

					

					if($noofcoc >= $postcocallocation){

						$noofcocbr = 1;

					}		

					

					if($noofcoc > $postcocallocation){

						$coccountattr = $postcocallocation;

					}else{

						$coccountattr = $result['coccount'];

					}					

				}

				

				//$audit 			= $result['audit'];

				$user_id 		= $result['user_id']; 

				//$overallpoint 	= $result['auditpoints'] + $result['cpdpoints'] + $result['performancepoints'];


				// $history		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $user_id]);

				// $loggedcoc		= $this->Coc_Model->getCOCList('count', ['user_id' => $user_id, 'coc_status' => ['2']]);

				$date_year = date('Y-m-d', strtotime('-1 year'));

				$history		= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $user_id, 'ratioc_date' => $date_year]);

				$loggedcoc		= $this->Coc_Model->getCOCList('count', ['user_id' => $user_id, 'coc_status' => ['2'], 'ratioc_date' => $date_year], ['coclog']);

				if($loggedcoc > 0 && $history['count'] > 0) 
					$auditorratio 	= round(($history['count']/$loggedcoc)*100,2).'%';
				else
					$auditorratio 	= '0%';
				// if($loggedcoc > 0 && $history['count'] > 0) $auditorratio 	= round(($history['count']/$loggedcoc)*100,2).'%';

				

				$checkcocranking 	= [];

				if($post['compulsory_audit']=='1') 									$checkcocranking[] = ($result['auditassign'] <= $result['auditcomplete']) ? '0' : '1';

				/*if($post['audit_ratio_start']!='' && $post['audit_ratio_end']=='') 	$checkcocranking[] = ($audit < $post['audit_ratio_start']) ? '0' : '1';

				if($post['audit_ratio_start']=='' && $post['audit_ratio_end']!='') 	$checkcocranking[] = ($audit > $post['audit_ratio_end']) ? '0' : '1';

				if($post['audit_ratio_start']!='' && $post['audit_ratio_end']!='') 	$checkcocranking[] = ($audit >=  $post['audit_ratio_start'] && $audit <= $post['audit_ratio_end']) ? '1' : '0';*/

				//if($post['rating_start']!='' && $post['rating_end']=='') 			$checkcocranking[] = ($overallpoint < $post['rating_start']) ? '0' : '1';

				//if($post['rating_start']=='' && $post['rating_end']!='') 			$checkcocranking[] = ($overallpoint > $post['rating_end']) ? '0' : '1';

				//if($post['rating_start']!='' && $post['rating_end']!='') 			$checkcocranking[] = ($overallpoint >= $post['rating_start'] && $overallpoint <= $post['rating_end']) ? '1' : '0';

				

				if(count($checkcocranking) && array_sum($checkcocranking)=='0'){

					continue;

				}

				

				if($checkpermission){

					$action = 	"<a href='javascript:void(0);' class='cocaccordion' data-coc-count='".$coccountattr."' data-user-id='".$user_id."'><i class='fa fa-caret-up caretup'></i><i class='fa fa-caret-down caretdown displaynone'></i></a>";

				}else{

					$action = '';

				}
	
				/*** Start - 08/09/2022 ***/				
				$cautionary = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='cautionary'><i class='fa fa fa-eye'></i></a>";
				$refix_incomplete = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='refix_incomplete'><i class='fa fa fa-eye'></i></a>";
				$refix_complete = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='refix_complete'><i class='fa fa fa-eye'></i></a>";
				$rating = "<a href='javascript:void(0);' class='plumber_report' data-user-id='".$user_id."' data-fetch-report='rating'><i class='fa fa fa-eye'></i></a>";
				/*** End ***/

				$valid 			= false;
				$audit_ratio 	= (int)str_replace('%', '', $auditorratio);
				if ($audit_start != '' && $audit_end != '') {
					if ($audit_ratio >= $audit_start && $audit_ratio <= $audit_end) {
						$valid 	= true;
					}
				}elseif ($audit_start != '' && $audit_end == '') {
					if ($audit_ratio >= $audit_start) {
						$valid 	= true;
					}
				}elseif ($audit_start == '' && $audit_end != '') {
					if ($audit_ratio <= $audit_end) {
						$valid 	= true;
					}
				}else {
					if ($audit_start == '' && $audit_end == '') {
						$valid 	= true;
					}
				}
				if ($valid) {

					$totalrecord[] = 	[

										'plumbername' 			=> 	$result['plumbername'],

										'regno' 				=> 	$result['regno'],

										'company' 				=> 	$result['company'],

										'city' 					=> 	$result['cityname'],

										'province' 				=> 	$result['provincename'],

										// 'audit' 				=> 	($result['audit']!='') ? $result['audit'].'%' : '',

										'audit' 				=> 	isset($auditorratio) ? $auditorratio : '',
										// 'audit' 				=> 	 '',

										/*'cautionary' 			=> 	($result['cautionary']!='') ? $result['cautionary'].'%' : '',

										'refix_incomplete' 		=> 	($result['refix_incomplete']!='') ? $result['refix_incomplete'].'%' : '',

										'refix_complete' 		=> 	($result['refix_complete']!='') ? $result['refix_complete'].'%' : '',

										'rating' 				=> 	round($overallpoint, 2),*/
										'cautionary' 				=> 	$cautionary,
										'refix_incomplete' 			=> 	$refix_incomplete,
										'refix_complete' 			=> 	$refix_complete,
										'rating' 				=> 	$rating,

										'coc_link' 				=> 	$action

									];
				}
				

				++$perpagecount;

				if($perpagecount >= $perpage) break;

			}

		}
		if ($post['sorting'] != '') {
			if ($post['sorting'] == 'Asc') {
				usort($totalrecord, function($a, $b) {
				    return (int)str_replace('%', '', $a['audit']) <=> (int)str_replace('%', '', $b['audit']);
				});
			}elseif ($post['sorting'] == 'Desc') {
				usort($totalrecord, function($a, $b) {
				    return (int)str_replace('%', '', $b['audit']) <=> (int)str_replace('%', '', $a['audit']);
				});
			}
		}
		

		echo json_encode([

			"data" => $totalrecord,

			"totalcount" => count($results),

			"iterationcount" => isset($iterationcount) ? $iterationcount : '0'

		]);

	}



	public function coc()

	{ 

		$post 			= $this->input->post();

		$result 		= $this->Auditor_allocatecoc_Model->getCOCList('all', $post);	

		//print_r($this->db->last_query());die;

		echo json_encode(array("result" => $result));

	}

	

	public function getQueue()

	{ 

		$post 					= $this->input->post();
		// print_r($post);die;
		$post['customlimit'] 	= '50';
		$result 				= $this->Auditor_allocatecoc_Model->getQueue('all', $post);

		echo json_encode(array("result" => $result));

	}

	

	public function actionQueue()

	{ 

		$post 			= $this->input->post();

		$result 		= $this->Auditor_allocatecoc_Model->actionQueue($post);

		echo json_encode(array("result" => $result));

	}

	/*** Start - 08/09/2022 ***/
	public function getPlumberReport()
	{
		$post 			= $this->input->post();

		$rollingavg 	= $this->getRollingAverage();
		$date			= date('Y-m-d', strtotime(date('Y-m-d').'+'.$rollingavg.' months'));
		$user_id 		= $post['plumber_id']; 
		if($post['report_type'] == 'rating')
		{
			$performance 	= $this->Plumber_Model->performancestatus('all', ['plumberid' => $user_id, 'archive' => '0', 'date' => $date]);
			$overallpoint 	= array_sum(array_column($performance, 'point'));
			$result = round($overallpoint, 2);
		}
		else
		{
			$ratio 	= $this->Auditor_allocatecoc_Model->getAuditorRatio($post);
			$result = ($ratio[$post['report_type']]!='') ? ($ratio[$post['report_type']].'%') : '';
		}		
		echo json_encode(array("report" => $result));
		exit;
	}
	/*** End ***/

} 



