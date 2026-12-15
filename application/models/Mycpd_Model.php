<?php



class Mycpd_Model extends CC_Model

{

	public function getQueueList($type, $requestdata = [])

	{



		//echo '<pre>'; print_r($requestdata); exit; 



		/*

		$year            = date('Y');

		$current_date    = date('Y-m-d');

		$current_datestr = strtotime($current_date);

		$renewal_date = date("Y-m-d", strtotime($requestdata['dbexpirydate']));



		$renewal_datestr = strtotime($renewal_date);



		$plusoneyearstr = strtotime('1 year', strtotime($current_date));



		if ($renewal_datestr >= $plusoneyearstr) {

		    $end_date = date('Y-m-d', strtotime('-1 year', strtotime($renewal_date)));			    

		    $start_date = date('Y-m-d', strtotime('-1 year', strtotime($end_date)));

		} elseif ($renewal_datestr >= $current_datestr) {

		    $end_date = $renewal_date;			    

		    $start_date = date('Y-m-d', strtotime('-1 year', strtotime($end_date)));

		} elseif ($renewal_datestr <= $current_datestr) {

		    $end_date   = date('m-d', strtotime($renewal_date));

    		$end_date   = $year . "-" . $end_date;			    

		    $start_date = date('Y-m-d', strtotime('-1 year', strtotime($end_date)));

		}

		$start_date = $start_date . " 00:00:00";

		$end_date   = $end_date . " 23:59:59";		

		$datetime = date('Y-m-d H:i:s');

		*/

		// $datetime = '2020-10-22 00:00:00.000000';

		/* NEW CPD - 24/12/2022 */

		if ($this->settings['cpd_mode'] == '1') {

			$this->db->select('t1.*, if(t1.status="2", 0, t1.points) as custompoint, t2.renewal_date, t2.expirydate,ud.status as cpd_status');

			$this->db->from('cpd_activity_form t1');

			$this->db->join('users t2', 't2.id = t1.user_id', 'left');

			$this->db->join('users_detail ud', 'ud.user_id = t2.id', 'left');



			if (isset($requestdata['user_id'][0])) $this->db->where('t1.user_id', $requestdata['user_id'][0]);

			if (isset($requestdata['user_id'][0])) $this->db->where('t2.id', $requestdata['user_id'][0]);



			// New code starts

			if (!empty($requestdata['all_plumberid'])) $this->db->where_in('t1.user_id', $requestdata['all_plumberid']);

			if (!empty($requestdata['all_plumberid'])) $this->db->where_in('t2.id', $requestdata['all_plumberid']);

			// New code ends



			if (isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);







			if (isset($requestdata['status'][0])) $this->db->where('t1.status', $requestdata['status'][0]);



			if (isset($requestdata['cpd_start_date'][0]))  $this->db->where('t1.cpd_start_date > ( DATE_SUB(CURDATE() , INTERVAL ' . $requestdata['cpd_start_date'][0] . ' MONTH  ))');



			if ((isset($requestdata['pagestatus'])) && ($requestdata['pagestatus'] == '1'))



				$this->db->where('t1.depreciated_value > ', '0');

				if (isset($requestdata['validDate'])) {

    $this->db->group_start();

    // show all non-approved statuses
    $this->db->where('t1.status !=', '1');

    // approved records within valid date only
    $this->db->or_group_start();
    $this->db->where('t1.status', '1');
    $this->db->where('DATE(t1.cpd_start_date) >=', $requestdata['validDate']);
    $this->db->group_end();

    $this->db->group_end();
}


			if (isset($requestdata['rollavg_month'])) {

				$this->db->where(['t1.status' => '1']);

				$this->db->where("DATE(t1.created_at) >= DATE_SUB(CURDATE(), INTERVAL {$requestdata['rollavg_month']} MONTH)");
			}
		} else {



			if ($requestdata['pagestatus'] == '1') {

				$this->db->select('t1.*, if(t1.status="2", 0, t1.points) as custompoint, t2.renewal_date, t2.expirydate,ud.status as cpd_status');

				$this->db->from('cpd_activity_form t1');

				$this->db->join('users t2', 't2.id = t1.user_id', 'left');

				$this->db->join('users_detail ud', 'ud.user_id = t2.id', 'left');

				if (isset($requestdata['user_id'][0])) $this->db->where('t1.user_id', $requestdata['user_id'][0]);

				if (isset($requestdata['user_id'][0])) $this->db->where('t2.id', $requestdata['user_id'][0]);



				// New code starts

				if (!empty($requestdata['all_plumberid'])) $this->db->where_in('t1.user_id', $requestdata['all_plumberid']);

				if (!empty($requestdata['all_plumberid'])) $this->db->where_in('t2.id', $requestdata['all_plumberid']);

				// New code ends



				if (isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);





				if (isset($requestdata['status'][0])) $this->db->where('t1.status', $requestdata['status'][0]);



				if (isset($requestdata['cpd_start_date'][0]))  $this->db->where('t1.cpd_start_date > ( DATE_SUB(CURDATE() , INTERVAL ' . $requestdata['cpd_start_date'][0] . ' MONTH  ))');





				/*$dbexpirydate = $requestdata['dbexpirydate'];

				$minusoneyear = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));



				$minusoneyearTotime = date('Y-m-d H:i:s', strtotime($minusoneyear));

				$datetimeTotime 	= date('Y-m-d H:i:s', strtotime($datetime));



				if ($minusoneyearTotime > $datetimeTotime) {

					$queryDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($minusoneyear)));

				}elseif($minusoneyearTotime < $datetimeTotime){

					$queryDate = $minusoneyear;

				}else{

					$queryDate = $datetime;

				}*/



				// $this->db->where('t2.expirydate>=','t1.created_at', false);

				// $this->db->where('t1.created_at >=', $queryDate);

				/*$this->db->where('t1.cpd_start_date >=', $queryDate);*/



				// $this->db->where('t1.cpd_start_date BETWEEN "' . $start_date . '" and "' . $end_date . '"');



				$this->db->where('t1.cpd_cycle', '0');
			} elseif ($requestdata['pagestatus'] == '2') {



				$this->db->select('t1.*, if(t1.status="2", 0, t1.points) as custompoint, t2.renewal_date, t2.expirydate,ud.status as cpd_status');

				$this->db->from('cpd_activity_form t1');

				// $this->db->join('users t2', 't2.id = t1.user_id', 'right');

				$this->db->join('users t2', 't2.id = t1.user_id', 'left');


				$this->db->join('users_detail ud', 'ud.user_id = t2.id', 'left');

				if (isset($requestdata['user_id'][0])) $this->db->where('t1.user_id', $requestdata['user_id'][0]);

				if (isset($requestdata['user_id'][0])) $this->db->where('t2.id', $requestdata['user_id'][0]);

				if (isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);

				//  $this->db->where_in('t1.status', ['0', '1', '3']);








				/*$dbexpirydate = $requestdata['dbexpirydate'];

				$minusoneyear = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));



				$minusoneyearTotime = date('Y-m-d H:i:s', strtotime($minusoneyear));

				$datetimeTotime 	= date('Y-m-d H:i:s', strtotime($datetime));



				if ($minusoneyearTotime > $datetimeTotime) {

					$queryDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($minusoneyear)));

				}elseif($minusoneyearTotime < $datetimeTotime){

					$queryDate = $minusoneyear;

				}else{

					$queryDate = $datetime;

				}*/



				// $this->db->where('t2.expirydate<=','t1.created_at', false);

				// $this->db->where('t1.created_at <', $queryDate);

				/*$this->db->where('t1.cpd_start_date <', $queryDate);*/



				// $this->db->where('t1.cpd_start_date <', $start_date);


				//   $this->db->where('t1.depreciated_value >', '0');
				$this->db->where('t1.cpd_cycle', '1');
				if (isset($requestdata['validDate'])) {

					$this->db->group_start();

					// show all non-approved statuses
					$this->db->where('t1.status !=', '1');

					// OR approved records within valid date only
					$this->db->or_group_start();
					$this->db->where('t1.status', '1');
					$this->db->where('t1.cpd_start_date >=', $requestdata['validDate']);
					$this->db->group_end();

					$this->db->group_end();
				}
			} elseif ($requestdata['pagestatus'] == '3') {



				$this->db->select('t1.*, if(t1.status="2", 0, t1.points) as custompoint, t2.renewal_date, t2.expirydate');

				$this->db->from('cpd_activity_form t1');

				$this->db->join('users t2', 't2.id = t1.user_id');



				if (isset($requestdata['user_id'][0])) $this->db->where('t1.user_id', $requestdata['user_id'][0]);

				if (isset($requestdata['user_id'][0])) $this->db->where('t2.id', $requestdata['user_id'][0]);

				if (isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);





				/*$dbexpirydate = $requestdata['dbexpirydate'];

				$minusoneyear = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));



				$minusoneyearTotime = date('Y-m-d H:i:s', strtotime($minusoneyear));

				$datetimeTotime 	= date('Y-m-d H:i:s', strtotime($datetime));



				if ($minusoneyearTotime > $datetimeTotime) {

					$queryDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($minusoneyear)));

				}elseif($minusoneyearTotime < $datetimeTotime){

					$queryDate = $minusoneyear;

				}else{

					$queryDate = $datetime;

				}*/



				// $this->db->where('t2.expirydate<=','t1.created_at', false);

				// $this->db->where('t1.created_at <', $queryDate);

				/*$this->db->where('t1.cpd_start_date <', $queryDate);*/



				// $this->db->where('t1.cpd_start_date <', $start_date);



				$this->db->where('t1.cpd_cycle>=', '2');
			}
		}

		//print_r($this->db->where_in('flag', $requestdata['flag']));die;





		// $this->db->select('t1.*, t2.renewal_date');

		// $this->db->from('cpd_activity_form t1');

		// $this->db->join('users t2', 't2.id = t1.user_id', 'right')->order_by('t1.id','DESC');



		// if(isset($requestdata['user_id'][0])) 	$this->db->where('t1.user_id', $requestdata['user_id'][0]);

		// if(isset($requestdata['user_id'][0])) 	$this->db->where('t2.id', $requestdata['user_id'][0]);

		// $this->db->where('t2.renewal_date>=','CURDATE()', false);

		//print_r($this->db->last_query());

		// if(isset($requestdata['status']))		$this->db->where_in('flag', $requestdata['flag']);

		// $this->db->where_in('flag', $requestdata['flag']);







		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			if ($requestdata['order']['0']['column'] == '4') {

				$this->db->order_by('custompoint', $requestdata['order']['0']['dir']);
			} else {

				$column = ['t1.id', 't1.cpd_activity', 't1.cpd_stream', 't1.comments', '', '', 't1.status'];

				if ($this->settings['cpd_mode'] == '1') {

					// $column = ['t1.cpd_activity', 't1.comments', '', 't1.cpd_start_date', '', 't1.depreciated_value', 't1.status'];

					$column = ['t1.cpd_start_date', 't1.comments', '', 't1.cpd_activity', '', 't1.depreciated_value', 't1.status'];



					if (isset($requestdata['page']) && ($requestdata['page'] == 'admin')) {

						// $column = ['t1.cpd_activity', 't1.comments', '', 't1.cpd_start_date', '', 't1.depreciated_value', 't1.cpd_stream', 't1.status'];
						$column = ['t1.cpd_start_date', 't1.cpd_activity', 't1.comments', '', '', 't1.depreciated_value', 't1.cpd_stream', 't1.status'];
					}
				}



				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			//$searchvalue = $requestdata['search']['value'];

			$searchvalue = trim($requestdata['search']['value']);

			if (strtolower($searchvalue) == 'approve') {

				$this->db->where('t1.status', '1');
			} elseif (strtolower($searchvalue) == 'reject') {

				$this->db->where('t1.status', '2');
			} elseif (strtolower($searchvalue) == 'not submited') {

				$this->db->where('t1.status', '3');
			} elseif (strtolower($searchvalue) == 'pending') {

				$this->db->where('t1.status', '0');
			} elseif (strtolower($searchvalue) == 'individual') {

				$this->db->where('t1.cpd_stream', '3');
			} elseif (strtolower($searchvalue) == 'developmental') {

				$this->db->where('t1.cpd_stream', '1');
			} elseif (strtolower($searchvalue) == 'work based') {

				$this->db->where('t1.cpd_stream', '2');
			} elseif ((strtolower($searchvalue) == 'decline') || (strtolower($searchvalue) == 'declined')) {

				$this->db->where('t1.status', '2');
			}/* NEW CPD - 24/12/2022 */ else {

				$this->db->group_start();

				$this->db->like('t1.reg_number', $searchvalue);

				$this->db->or_like('t1.name_surname', $searchvalue);

				$this->db->or_like('t1.cpd_activity', $searchvalue);

				$this->db->or_like('t1.cpd_start_date', $searchvalue);

				$this->db->or_like('t1.points', $searchvalue);

				$this->db->or_like('t1.comments', $searchvalue);

				// $this->db->or_like('status', $searchvalue);

				$this->db->group_end();
			}
		}



		if (isset($requestdata['search_type']) && $requestdata['search_type'] != '') {

			$search_rule = $requestdata['search_rule'];

			if ($requestdata['search_type'] == 'sorting') {

				$this->db->order_by('t1.' . $search_rule['search_field'], $search_rule['search_value']);
			} elseif ($requestdata['search_type'] == 'filter') {

				if ($search_rule['search_field'] == 'status')

					$this->db->where('t1.' . $search_rule['search_field'], $search_rule['search_value']);

				else

					$this->db->where('t1.' . $search_rule['search_field'] . '!=', $search_rule['search_value']);
			} else {

				$this->db->group_start();

				$this->db->like('t1.reg_number', $search_rule['search_value']);

				$this->db->or_like('t1.name_surname', $search_rule['search_value']);

				$this->db->or_like('t1.cpd_activity', $search_rule['search_value']);

				$this->db->or_like('t1.cpd_start_date', $search_rule['search_value']);

				$this->db->or_like('t1.points', $search_rule['search_value']);

				$this->db->or_like('t1.depreciated_value', $search_rule['search_value']);

				$this->db->or_like('t1.comments', $search_rule['search_value']);

				// $this->db->or_like('status', $searchvalue);

				$this->db->group_end();
			}
		}


		// echo '<pre>';
		// print_r($requestdata);
		// exit;


		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			// echo $this->db->last_query();

			// echo '<pre>';print_r($requestdata);

			// exit; 	



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}


		// echo '<pre>';print_r($result);exit();
		return $result;
	}




	public function actionInsert($requestdata)
	{

		//echo "<pre>";print_r($requestdata);die;

		if (isset($requestdata['pirb_site'])) {

			$user_id 	= '2';
		} else {



			$user_id 	= $this->getUserID();
		}

		if (isset($requestdata['id'])) $id    		= $requestdata['id'];

		if (isset($requestdata['cpd_id'])) $cpd_id 	= $requestdata['cpd_id'];

		$datetime	= 	date('Y-m-d H:i:s');



		if (isset($requestdata['hidden_regnumber'])) $requestData1['reg_number']    		= $requestdata['hidden_regnumber'];

		if (!isset($requestdata['hidden_regnumber']) && isset($requestdata['regno'])) $requestData1['reg_number']    		= $requestdata['regno'];

		if (isset($requestdata['user_id']))  		$requestData1['user_id'] 	    	= $requestdata['user_id'];

		if (!isset($requestdata['user_id']) && isset($requestdata['plumberid']))  		$requestData1['user_id'] 	    	= $requestdata['plumberid'];



		if (isset($requestdata['name_surname']))  	$requestData1['name_surname']  		= $requestdata['name_surname'];

		if (isset($requestdata['activity'])) 		$requestData1['cpd_activity']  		= $requestdata['activity'];

		if (isset($requestdata['activity_id_hide'])) $requestData1['cpdtype_id']  		= $requestdata['activity_id_hide'];



		if (!isset($requestdata['activity_id_hide']) && isset($requestdata['activity_id'])) $requestData1['cpdtype_id']  		= $requestdata['activity_id'];



		if (isset($requestdata['startdate'])) 	 	$requestData1['cpd_start_date'] 	= date("Y-m-d H:i:s", strtotime($requestdata['startdate']));

		if (isset($requestdata['comments'])) 	 	$requestData1['comments'] 			= $requestdata['comments'];



		//if(isset($requestdata['image'])) 		 	$requestData1['file1'] 				= $requestdata['image'];

		//print_r($requestdata['image']);die;		

		if (isset($requestdata['image']) && count($requestdata['image']) > 0) {

			$requestData1['file1'] = implode(',', $requestdata['image']);
		}

		if (isset($requestdata['points'])) 		 	$requestData1['points'] 			= $requestdata['points'];

		if (isset($requestdata['hidden_stream_id'])) $requestData1['cpd_stream'] 		= $requestdata['hidden_stream_id'];

		$requestData1['status'] 														= '0';



		/* 09/03/2023 */

		$requestData1['origin'] 		= '6';

		if (isset($requestdata['origin']))

			$requestData1['origin'] 		= $requestdata['origin'];



		/* 13/03/2023 */

		if (isset($requestdata['submitted_by'])) 	$requestData1['submitted_by']  		= $requestdata['submitted_by'];



		// added for cpd achived or not start

		$userdata1		= 	$this->Plumber_Model->getList('row', ['id' => $requestData1['user_id']], ['users', 'usersdetail', 'usersplumber']);

		$designation	= 	$userdata1['designation'];

		$settings_cpd	= $this->Systemsettings_Model->getList('all');



		$developmental 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $requestData1['user_id'], 'status' => ['1'], 'cpd_stream' => 'developmental']);

		//echo "<pre>";print_r($developmental);die;

		$individual 				= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $requestData1['user_id'], 'status' => ['1'], 'cpd_stream' => 'individual']);

		$workbased 					= $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '1', 'plumberid' => $requestData1['user_id'], 'status' => ['1'], 'cpd_stream' => 'workbased']);

		//

		$developmental_overall		=  (count($developmental) > 0) 	? array_sum(array_column($developmental, 'points')) : 0;

		$individual_overall			=  (count($individual) > 0) ? array_sum(array_column($individual, 'points')) : 0;

		$workbased_overall 			=  (count($workbased) > 0) ? array_sum(array_column($workbased, 'points')) : 0;

		//

		$cpdarray = explode("@@@", $settings_cpd[0]['cpd']);

		$devarray = explode("@-@", $cpdarray[0]);

		$workarray = explode("@-@", $cpdarray[1]);

		$indarray = explode("@-@", $cpdarray[2]);



		if ($designation == '1') {

			$developmental1 = isset($devarray[6]) ? $devarray[6] : '';

			$workbased1 = isset($workarray[6]) ? $workarray[6] : '';

			$individual1 = isset($indarray[6]) ? $indarray[6] : '';
		} elseif ($designation == '2') {

			$developmental1 = isset($devarray[5]) ? $devarray[5] : '';

			$workbased1 = isset($workarray[5]) ? $workarray[5] : '';

			$individual1 = isset($indarray[5]) ? $indarray[5] : '';
		} elseif ($designation == '3') {

			$developmental1 = isset($devarray[4]) ? $devarray[4] : '';

			$workbased1 = isset($workarray[4]) ? $workarray[4] : '';

			$individual1 = isset($indarray[4]) ? $indarray[4] : '';
		} elseif ($designation == '4') {

			$developmental1 = isset($devarray[3]) ? $devarray[3] : '';

			$workbased1 = isset($workarray[3]) ? $workarray[3] : '';

			$individual1 = isset($indarray[3]) ? $indarray[3] : '';
		} elseif ($designation == '5') {

			$developmental1 = isset($devarray[7]) ? $devarray[7] : '';

			$workbased1 = isset($workarray[7]) ? $workarray[7] : '';

			$individual1 = isset($indarray[7]) ? $indarray[7] : '';
		} elseif ($designation == '6') {

			$developmental1 = isset($devarray[2]) ? $devarray[2] : '';

			$workbased1 = isset($workarray[2]) ? $workarray[2] : '';

			$individual1 = isset($indarray[2]) ? $indarray[2] : '';
		}



		$developmental = isset($developmental_overall) ? $developmental_overall : '';

		$workbased 	   = isset($workbased_overall) ? $workbased_overall : '';



		$individual    = isset($individual_overall) ? $individual_overall : '';



		/*echo "developmental-".$developmental;

		echo "<br>";echo "workbased-".$workbased;

		echo "<br>";echo "individual-".$individual;

        echo "<br>";echo "************";

		echo "developmental1-".$developmental1;

		echo "<br>";echo "workbased1-".$workbased1;

		echo "<br>";echo "individual1-".$individual1;die;*/



		if ($developmental >= $developmental1 &&  $workbased >= $workbased1 && $individual >= $individual1) {

			$archive = '0';
		} else {

			$archive = '1';
		}





		//





		// added for cpd achived or not end

		if ($cpd_id == '') {

			$requestData1['created_at'] 	= $datetime;

			$requestData1['created_by']		= $user_id;

			$requestData1['submitted_at'] 	= $datetime;

			if (empty($user_id))  	$requestData1['created_by'] 	    	= $requestdata['plumberid'];



			$query = $this->db->insert('cpd_activity_form', $requestData1);

			// Newly added for card 258 start

			if ($requestdata['performance_status'] == 'performance_status' && isset($requestData1['status'])) {

				$request['plumber_id'] = $user_id;

				$request['date']       = $requestData1['cpd_start_date'];

				$request['comments']   = $requestdata['comments'];

				$request['point']      = $requestData1['points'];



				$request['created_at'] = $datetime;







				$request['archive']	   = $archive;

				if (isset($requestdata['status']) && $requestdata['status'] == '1') {

					$request['status']     = '1';

					$query = $this->db->insert('performance_status', $request);
				}
			}

			// Newly added for card 258 end

		} else {
			$submitted_data 	= $this->db->select('submitted_at')->from('cpd_activity_form')->where('id', $cpd_id)->get()->row_array();
			$submitted_date 	= $submitted_data['submitted_at'];
			if (empty($submitted_date)) {
				$requestData1['submitted_at'] 	= $datetime;
			}
			$requestData1['updated_at'] = 	$datetime;

			$requestData1['updated_by']	= 	$user_id;

			// Newly added for card 258 start

			if ($requestdata['performance_status'] == 'performance_status' && isset($requestData1['status'])) {

				$request['plumber_id'] = $user_id;

				$request['date']       = $requestData1['cpd_start_date'];

				$request['comments']   = $requestdata['comments'];

				$request['point']      = $requestData1['points'];

				$request['status']     = '1';

				$request['created_at'] = $datetime;

				$request['created_by'] = $user_id;

				$request['archive']	   = $archive;

				if ($request['status'] == '1') {

					$query = $this->db->insert('performance_status', $request);
				}
			}

			// Newly added for card 258 end
			// print_r($requestData1);exit();
			$query = $this->db->update('cpd_activity_form', $requestData1, ['id' => $cpd_id]);
		}

		return $query;
	}



	public function actionSave($requestdata)
	{



		$user_id 	= $this->getUserID();

		//$id 		= $requestdata['id'];

		$cpd_id 	= $requestdata['cpd_id'];

		$datetime	= date('Y-m-d H:i:s');

		// echo "<pre>";

		// print_r($requestdata);die;



		if (isset($requestdata['hidden_regnumber'])) 	$requestData1['reg_number']    		= $requestdata['hidden_regnumber'];

		if (isset($requestdata['user_id']))  			$requestData1['user_id']		 	= $requestdata['user_id'];

		if (isset($requestdata['name_surname']))  		$requestData1['name_surname']  		= $requestdata['name_surname'];

		if (isset($requestdata['activity'])) 			$requestData1['cpd_activity']  		= $requestdata['activity'];

		if (isset($requestdata['startdate'])) 	 		$requestData1['cpd_start_date'] 	= date('Y-m-d', strtotime($requestdata['startdate']));

		if (isset($requestdata['comments'])) 	 		$requestData1['comments'] 			= $requestdata['comments'];

		if (isset($requestdata['image1'])) 		 		$requestData1['file1'] 				= $requestdata['image1'];

		if (isset($requestdata['points'])) 		 		$requestData1['points'] 			= $requestdata['points'];

		if (isset($requestdata['hidden_stream_id'])) 	$requestData1['cpd_stream'] 		= $requestdata['hidden_stream_id'];

		if (isset($requestdata['activity_id_hide'])) 	$requestData1['cpdtype_id']  		= $requestdata['activity_id_hide'];

		$requestData1['status'] 															= '3';



		/* 09/03/2023 */

		$requestData1['origin'] 		= '6';

		if (isset($requestdata['origin']))

			$requestData1['origin'] 		= $requestdata['origin'];



		/* 13/03/2023 */

		if (isset($requestdata['submitted_by'])) 	$requestData1['submitted_by']  		= $requestdata['submitted_by'];





		if ($cpd_id == '') {

			$requestData1['created_at'] = 	$datetime;

			$requestData1['created_by']	= 	$user_id;



			$query = $this->db->insert('cpd_activity_form', $requestData1);
		} else {

			$requestData1['updated_at'] = 	$datetime;

			$requestData1['updated_by']	= 	$user_id;



			$query = $this->db->update('cpd_activity_form', $requestData1, ['id' => $cpd_id]);
		}

		return $query;
	}





	public function getCronDate()
	{

		$this->db->select('id, enddate, status');

		$this->db->from('cpdtypes');

		$this->db->where('enddate <', date('Y-m-d'));

		$query = $this->db->get()->result_array();

		foreach ($query as $key => $value) {

			//print_r($value);

			$this->db->update('cpdtypes', ['status' => '0'], ['id' => $value['id']]);
		}
	}



	public function changestatus($data)

	{

		$userid		= 	$this->getUserID();

		$id			= 	$data['id'];

		$status		= 	$data['status'];

		$datetime	= 	date('Y-m-d H:i:s');



		$this->db->trans_begin();



		$delete 	= 	$this->db->update(

			'installationtype',

			['status' => $status, 'updated_at' => $datetime, 'updated_by' => $userid],

			['id' => $id]

		);



		if (!$delete || $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}



	//Plumber Reg Search

	public function autosearchPlumberReg($postData)
	{



		$designations = array('4', '5', '6');

		$this->db->select('u1.reg_no, u2.id, u1.name, u1.surname');

		$this->db->from('users_detail u1');

		$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"', 'left');

		$this->db->join('users_plumber up', 'up.user_id=u1.user_id', 'left');

		$this->db->where_in('up.designation', $designations);

		$this->db->like('u1.reg_no', $postData['search_keyword']);

		// $this->db->or_like('u1.surname',$postData['search_keyword']);

		$this->db->group_by("u1.id");

		$query = $this->db->get();

		$result1 = $query->result_array();



		if (empty($result1)) {

			$this->db->select('u1.name,u1.surname,u2.id');

			$this->db->from('users_detail u1');

			$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"', 'inner');

			$this->db->join('users_plumber up', 'up.user_id=u1.user_id', 'inner');

			$this->db->where_in('up.designation', $designations);

			$this->db->like('u1.surname', $postData['search_keyword']);

			$this->db->group_by("u1.id");

			$query = $this->db->get();

			$result = $query->result_array();
		} else {

			$result = $result1;
		}



		// print_r($result);

		// echo $this->db->last_query();



		return $result;
	}



	//CPD Activity Search

	public function autosearchActivity($postData)
	{

		$currentDate = date('Y-m-d'); //date('Y-m-d H:i:s');/* 21/01/2023 */



		$this->db->select('cp1.id, cp1.activity, cp1.startdate, cp1.points, cp1.cpdstream');

		$this->db->from('cpdtypes cp1');



		$this->db->like('cp1.activity', $postData['search_keyword']);



		$this->db->where('cp1.status="1"');

		$this->db->where('cp1.startdate<="' . $currentDate . '"');

		$this->db->where('cp1.enddate>="' . $currentDate . '"');

		if (isset($postData['cpdidarray'])) $this->db->where_not_in('cp1.id', $postData['cpdidarray']);

		if (isset($postData['pagetype']) && $postData['pagetype'] == 'plumbercpd') {

			$this->db->where('cp1.hidden', '0');
		}



		if (isset($postData['cpdid']) && ($postData['cpdid'] != ''))

			$this->db->where('cp1.id', $postData['cpdid']);/* QR code - 27/01/2023 */



		$this->db->group_by("cp1.id");

		$query = $this->db->get();

		$result1 = $query->result_array();



		return $result1;
	}



	public function cpdverification($requestdata)
	{

		/* 06/07/2023 */
		$this->db->select('cp1.*,ct.allow_repeat,ct.repeat_amount');
		$this->db->from('cpd_activity_form cp1');
		$this->db->join('cpdtypes ct', 'ct.id = cp1.cpdtype_id');
		$this->db->where('cp1.user_id', $requestdata['userid']);

		$query = $this->db->get();

		$result1 = $query->result_array();

		return $result1;
	}

	//code added by thilip
	public function pendingPoints($type, $requestdata)
	{
		// print_r($requestdata);exit();
		$this->db->select('points');

		$this->db->from('cpd_activity_form');

		$this->db->where('user_id', $requestdata['user_id']);
		$this->db->where('status', '0');


		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();


			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}
}
