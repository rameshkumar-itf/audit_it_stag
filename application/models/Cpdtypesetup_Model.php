<?php

class Cpdtypesetup_Model extends CC_Model

{

	public function getList($type, $requestdata=[])

	{

		$this->db->select('*');

		$this->db->from('cpdtypes');

		

		if(isset($requestdata['id'])) 		$this->db->where('id', $requestdata['id']);

		if(isset($requestdata['status']))	$this->db->where_in('status', $requestdata['status']);

		/* 14/12/2022 */

		if(isset($requestdata['productcode']))	$this->db->where('productcode', $requestdata['productcode']);

		$this->db->where('activity !=', '');

		

		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){

			$this->db->limit($requestdata['length'], $requestdata['start']);

		}

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			$column = ['productcode', 'activity', 'startdate', 'enddate', 'cpdstream', 'points'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = $requestdata['search']['value'];

			$this->db->group_start();

				$this->db->like('activity', $searchvalue);

				$this->db->or_like('startdate', $searchvalue);

				$this->db->or_like('enddate', $searchvalue);

				$this->db->or_like('points', $searchvalue);

				$this->db->or_like('productcode', $searchvalue);

				$this->db->or_like('cpdstream', $searchvalue);

				$this->db->or_like('status', $searchvalue);

			$this->db->group_end();

		}

		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}



	

	

	public function action($data)

	{

		//print_r($data);die;

		$this->db->trans_begin();

		

		$userid			= 	$this->getUserID();

		$id 			= 	$data['id'];

		$datetime		= 	date('Y-m-d H:i:s');

		

		$request		=	[

			'updated_at' 		=> $datetime,

			'updated_by' 		=> $userid

		];

							//print_r($data);die;

		

		if(isset($data['activityname'])) 	$request['activity'] 		= $data['activityname'];

		if(isset($data['points'])) 			$request['points'] 			= $data['points'];

		if(isset($data['productcode'])) 	$request['productcode'] 	= $data['productcode'];

		if(isset($data['cpdstream1'])) 		$request['cpdstream'] 		= $data['cpdstream1'];

		if(isset($data['qrcode'])) 			$request['qrcode'] 			= $data['qrcode'];

		if(isset($data['startdate'])) 		$request['startdate'] 		= date('Y-m-d',strtotime($data['startdate'])); 

		if(isset($data['enddate'])) 		$request['enddate'] 		= date('Y-m-d',strtotime($data['enddate']));

		if(isset($requestdata['activity_id_hide'])) $requestData1['cpdtype_id']  		= $requestdata['activity_id_hide'];



		if(isset($data['image1'])) 			$request['image'] 			= $data['image1'];

		if(isset($data['imagelink'])) 		$request['link'] 			= $data['imagelink'];

		if(isset($data['description'])) 	$request['description'] 	= $data['description'];

		if(isset($data['proofrequired'])) 	$request['proof'] 			= $data['proofrequired'];





		$request['status'] 					= (isset($data['status'])) ? $data['status'] : '0';

		$request['hidden'] 					= (isset($data['hidden_option'])) ? $data['hidden_option'] : '0';



		$request['auto_approval'] 					= (isset($data['auto_approval'])) ? $data['auto_approval'] : '0';/* 14/12/2022 */

		/* 06/07/2023 */
		if(isset($data['allow_repeat'])) 	$request['allow_repeat'] 	= $data['allow_repeat'];
		if(isset($data['repeat_amount'])) 	$request['repeat_amount'] 	= $data['repeat_amount'];

		

		if($id==''){

			$request['created_at'] = $datetime;

			$request['created_by'] = $userid;

			$this->db->insert('cpdtypes', $request);

		}else{

			

			$this->db->update('cpdtypes', $request, ['id' => $id]);

			//senthil

			//$returndata = ['cpd_id' => $id,'cpd_status' =>$requestdata['status'],'reg_no' => $requestdata['search_reg_no'], 'plumbername' => $requestdata['name_surname'],];

			//return $returndata;

		}

		

		if($this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else

		{

			$this->db->trans_commit();

			return true;

		}

	}



	public function queue_action($requestdata){

		$user_id 	= $this->getUserID();

		$id 		= isset($requestdata['id']) ? $requestdata['id'] : '';

		$datetime	= 	date('Y-m-d H:i:s');

		

		if(isset($requestdata['search_reg_no'])) 	$requestData1['reg_number']    		= $requestdata['search_reg_no'];



		if(isset($requestdata['user_id_hide']))  	$requestData1['user_id'] 	    	= $requestdata['user_id_hide'];

		

		if(isset($requestdata['name_surname']))  	$requestData1['name_surname']  		= $requestdata['name_surname'];

		if(isset($requestdata['activity'])) 		$requestData1['cpd_activity']  		= $requestdata['activity'];

		if(isset($requestdata['activity_id_hide'])) $requestData1['cpdtype_id']  		= $requestdata['activity_id_hide'];

		if(isset($requestdata['startdate'])) 	 	$requestData1['cpd_start_date'] 	= date('Y-m-d', strtotime($requestdata['startdate']));

		if(isset($requestdata['comments'])) 	 	$requestData1['comments'] 			= $requestdata['comments'];

		// if(isset($requestdata['image1'])) 		 	$requestData1['file1'] 				= $requestdata['image1'];

		if(isset($requestdata['image'])) $requestData1['file1'] 				= implode(',', $requestdata['image']);

		if(isset($requestdata['points'])) 		 	$requestData1['points'] 			= $requestdata['points'];

		if(isset($requestdata['hidden_stream_id'])) $requestData1['cpd_stream'] 		= $requestdata['hidden_stream_id'];

		if(isset($requestdata['status'])) 		 	$requestData1['status'] 			= $requestdata['status'];

		if(isset($requestdata['admin_comments'])) 	$requestData1['admin_comments'] 	= $requestdata['admin_comments'];

		if(isset($requestdata['image_ad'])) 		$requestData1['file2'] 				= $requestdata['image_ad'];

		if(isset($requestdata['approved_date'])) 	$requestData1['approved_date'] 		= $requestdata['approved_date'];

		if(isset($requestdata['flag'])) 			$requestData1['flag'] 				= $requestdata['flag'];

		if(isset($requestdata['cpd_cycle'])) 			$requestData1['cpd_cycle'] 				= $requestdata['cpd_cycle'];

		if(isset($requestdata['user_id_hide'])) 	$plumber_id  		= $requestdata['user_id_hide'];

		if(isset($requestdata['performance_point'])) 	$performance_point 		= $requestdata['performance_point'];

		//if(isset($user_id)) 	$requestdata['created_by']		= $requestdata['user_id'];

		/* 06/07/2023 */
		if(isset($requestData1['cpd_cycle']) && ($requestData1['cpd_cycle']=='1'))
		{
			$this->db->select('count(cpd.id) as cpd_count,ct.id,ct.allow_repeat,ct.repeat_amount')
					 ->from('cpdtypes ct')
					 ->join('cpd_activity_form cpd','cpd.cpdtype_id = ct.id')
					 ->where('IF(ct.allow_repeat!="2",cpd.cpd_cycle="1",cpd.cpd_cycle IS NOT NULL)')
					 ->where('cpd.user_id', $requestData1['user_id'])
					 ->where('ct.id',$requestData1['cpdtype_id']);
			$query2 = $this->db->get();
			$result3 = $query2->row_array();
			
			$repeatAmount = (int)$result3['repeat_amount'];

			if($result3['cpd_count'] > $repeatAmount)
				return false;
			
		}


				




		/* NEW CPD - 24/12/2022 */

		//Depreciation value - Calculation

		if(isset($requestdata['status'])) 

		{

			$weight = '0';

			if(($requestdata['status']=='1'))

			{

				$weight = $this->CPDdepreciatedvalue([ 'cpd_points' => $requestdata['points'],'curDate' => $datetime,'approved_date' => date('Y-m-d')]);

			}

			$requestData1['depreciated_value'] = $weight;

		}	



		/* 09/03/2023 */

		$requestData1['origin'] 		= '6';

		if(isset($requestdata['origin'])) 	

			$requestData1['origin'] 		= $requestdata['origin'];





		// added for cpd achived or not -start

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

		//echo '<pre>';print_r($settings_cpd);

		

		if($designation == '1'){

			$developmental1 = isset($devarray[6]) ? $devarray[6] : '';

			$workbased1 = isset($workarray[6]) ? $workarray[6] : '';

			$individual1 = isset($indarray[6]) ? $indarray[6] : '';

		}

		elseif($designation == '2'){

			$developmental1 = isset($devarray[5]) ? $devarray[5] : '';

			$workbased1 = isset($workarray[5]) ? $workarray[5] : '';

			$individual1 = isset($indarray[5]) ? $indarray[5] : '';

		}

		elseif($designation == '3'){

			$developmental1 = isset($devarray[4]) ? $devarray[4] : '';

			$workbased1 = isset($workarray[4]) ? $workarray[4] : '';

			$individual1 = isset($indarray[4]) ? $indarray[4] : '';

		}

		elseif($designation == '4'){

			$developmental1 = isset($devarray[3]) ? $devarray[3] : '';

			$workbased1 = isset($workarray[3]) ? $workarray[3] : '';

			$individual1 = isset($indarray[3]) ? $indarray[3] : '';

		}

		elseif($designation == '5'){

			$developmental1 = isset($devarray[7]) ? $devarray[7] : '';

			$workbased1 = isset($workarray[7]) ? $workarray[7] : '';

			$individual1 = isset($indarray[7]) ? $indarray[7] : '';

		}

		elseif($designation == '6'){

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

		echo "<br>";echo "individual1-".$individual1;*/


		
        if($developmental >= $developmental1 &&  $workbased >= $workbased1 && $individual >= $individual1){

        	$archive ='0';

        } else{

        	$archive ='1';

        }
        /*echo '<br>';
        echo  $archive;die;

			exit;*/
			// echo '<pre>';print_r($requestdata);exit;

					//



		// added for cpd achived or not - end

		if($id==''){			

			

			if(empty($user_id) ){

                	$request['created_by'] = $requestdata['user_id'];

                	$requestData1['created_by'] = $requestdata['user_id'];

                	$requestData1['submitted_by'] = $requestdata['user_id'];

			} else{  

				$requestData1['archive']	   = $archive;

				$request['created_by'] = $user_id;

				$requestData1['created_by']	= 	$user_id;

				$requestData1['approved_date'] = date('Y-m-d');

				$requestData1['submitted_by'] = $user_id;

				if(isset($requestdata['approved_by'])) 	

					$requestData1['approved_by'] 		= $requestdata['approved_by'];

			}

			$requestData1['created_at'] = 	$datetime;         

			$query = $this->db->insert('cpd_activity_form', $requestData1);

			 //$this->db->insert('cpd_activity_form', $query);

             $id = $this->db->insert_id();

			if($this->config->item('cpd_act_performance_include') === 'Yes'){
				if($requestdata['performance_status']=='performance_status') {

					$request['plumber_id'] = $plumber_id;

					$request['cpd_id']     = isset($id) ? $id : '';

					$request['date']       = $requestData1['cpd_start_date']; 

					$request['enddate']    = date('Y-m-d H:i:s'); /* 14/08/2024 */            	

					$request['comments']   = $requestData1['admin_comments'];

					$request['point']      = $performance_point;

					//$request['status']     = "0";

					$request['created_at'] = $datetime;

				



					

					$request['archive']	   = $archive;

					if(isset($requestdata['status']) && $requestdata['status']=='1')   {

						$request['status']     = "1";

					$query = $this->db->insert('performance_status', $request);



					}



				}
			}

		}else{ // existing cpd

			

			//$requestData1['submitted_by'] 		= $requestdata['submitted_by']; 

			

			$requestData1['updated_at'] = 	$datetime;

			$requestData1['updated_by']	= 	$user_id;

			if (isset($requestdata['status']) && ($requestdata['status'] == '1' || $requestdata['status'] == '2')) {

				$requestData1['approved_date'] = date('Y-m-d');

				if(isset($requestdata['approved_by'])) 	

						$requestData1['approved_by'] 		= $requestdata['approved_by'];

				//return $requestdata;

			}

		
			if($this->config->item('cpd_act_performance_include') === 'Yes'){

				if ($requestdata['performance_status']=='performance_status' && isset($requestData1['status'])) {

					$request['plumber_id'] = $plumber_id;

					$request['cpd_id']     = $requestdata['cpd_id']; 

					$request['date']       = $requestdata['startdate']; 

					$request['enddate']    = date('Y-m-d H:i:s'); /* 14/08/2024 */ 

					$request['comments']   = $requestdata['admin_comments'];

					$request['point']      = $requestdata['points'];

					$request['status']     = $requestdata['status'];

					$request['created_at'] = $datetime;

					$request['created_by'] = $user_id;

					$request['archive']	   = $archive;				

					if($request['status']=='1')               {

					$query = $this->db->insert('performance_status', $request);

				}
			}



            	//$query = $this->db->update('performance_status', $request, ['id' => $id]);



            }

       

            if(empty($requestdata['archive_status']) && isset($requestdata['cpd_status']) && $requestdata['cpd_status']=='0' ){

				$requestData1['archive'] = $archive;

			} 

			$requestData1['archive'] = $archive;

			$query = $this->db->update('cpd_activity_form', $requestData1, ['id' => $id]);

			$insertid = $id;

		}

		/*if(isset($requestData1['cpd_cycle']))

			{

				if($requestData1['cpd_cycle']==0)

				{

					$plumberstatus=1;

				}

				else if($requestData1['cpd_cycle']==1)

				{

					$plumberstatus=2;

				}

				$plumberid = $requestData1['user_id'];

				$this->db->update('users_detail',['status' =>$plumberstatus],['user_id' =>$plumberid]);



			}*/

		/* NEW CPD - 24/12/2022 */

		$this->updateRewardLevel($requestdata['user_id_hide']);

		/** New CPD Score calculation 05-12-2025 */
		if(isset($requestdata['status']) && $requestdata['status'] == '1') {
			$this->calculateNewCPDScore($requestdata['user_id_hide']);
		}

	

		$returndata = [

			'cpd_id' => $id,

			'cpd_status' => isset($requestdata['status']) ? $requestdata['status'] : '',

			'startdate' => $requestData1['cpd_start_date'],

			'plumberid' => $requestdata['user_id_hide'],

			'reg_no' => $requestdata['search_reg_no'],

			'plumbername' => $requestdata['name_surname'],

			'user_id' =>$requestdata['user_id_hide']
		];

		return $returndata;

	}



	public function getQueueList($type, $requestdata=[],$querydata=[])

	{		

		if ($requestdata['pagestatus'] == '1') {

			$requestdata['pagestatus'] = array('1','2');

		}

         if(in_array('users_detail', $querydata)){

       	//echo "hi";die;

       	$this->db->select('ca.*, ud.status as cpd_status');

       	$this->db->from('cpd_activity_form ca');

       	$this->db->join('users_detail ud','ud.user_id = ca.user_id');

       }else{

		$this->db->select('ca.*');

		$this->db->from('cpd_activity_form ca');

		}

		

		if(isset($requestdata['id'])) 		$this->db->where('ca.id', $requestdata['id']);

		if(isset($requestdata['status']))	$this->db->where_in('ca.status', $requestdata['pagestatus']);



		

		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){

			$this->db->limit($requestdata['length'], $requestdata['start']);

		}

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			$column = ['ca.cpd_start_date', 'ca.name_surname', 'ca.reg_number', 'ca.cpd_activity', 'ca.points', 'ca.status'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = $requestdata['search']['value'];

			$this->db->group_start();

				$this->db->like('ca.reg_number', $searchvalue);

				$this->db->or_like('ca.name_surname', $searchvalue);

				$this->db->or_like('ca.cpd_activity', $searchvalue);

				$this->db->or_like('ca.cpd_start_date', $searchvalue);

				$this->db->or_like('ca.points', $searchvalue);

				$this->db->or_like('ca.status', $searchvalue);

			$this->db->group_end();



		}

		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	public function getCronDate(){

		$this->db->select('id, enddate, status');

		$this->db->from('cpdtypes');

		$this->db->where('enddate <', date('Y-m-d'));

		$query = $this->db->get()->result_array();

		foreach ($query as $key => $value) {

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

		

		if(!$delete || $this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else

		{

			$this->db->trans_commit();

			return true;

		}

	}



	//Plumber Reg Search

	public function autosearchPlumberReg($postData){ 

		$designations = array('4', '5', '6' );
		if(isset($postData['source']) && ($postData['source']=='PRIB'))
			$designations = array('1', '4', '5', '6' );

      if(!isset($postData['plumber_status']) ){

		$this->db->select('up.registration_no, u2.id, u1.name, u1.surname,u1.status as plumberstatus');

		}else{

			$this->db->select('up.registration_no, u2.id, u1.name, u1.surname,u2.status as plumberstatus');

		}



		$this->db->from('users_detail u1');

		$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"','left');

		$this->db->join('users_plumber up', 'up.user_id=u1.user_id','left');

		if(isset($postData['plumbernull'])) {

			$this->db->where('u2.id IS NOT NULL', NULL, FALSE);

		}

		$this->db->where_in('up.designation', $designations);

		// for activePlumber API start

		if(!isset($postData['search_keyword']) )

		{

			$postData['search_keyword'] = $postData['regno'];

		}

		// for activePlumber API end

		$this->db->like('up.registration_no',$postData['search_keyword']);

		// $this->db->or_like('u1.surname',$postData['search_keyword']);

		$this->db->group_by("u1.id");		

		$query = $this->db->get();

		$result1 = $query->result_array(); 



		if (empty($result1)) {

			$this->db->select('u1.name,u1.surname,u2.id');

			$this->db->from('users_detail u1');

			$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"','inner');

			$this->db->join('users_plumber up', 'up.user_id=u1.user_id','inner');

			$this->db->where_in('up.designation', $designations);

			$this->db->like('u1.surname',$postData['search_keyword']);

			$this->db->group_by("u1.id");		

			$query = $this->db->get();

			$result = $query->result_array();

		}

		else{

			$result = $result1;

		}



		

		// echo $this->db->last_query();



		return $result;



	}



		//CPD Activity Search

	public function autosearchActivity($postData){ 

		// $currentDate = date('Y-m-d');



		// $this->db->select('cp1.id, cp1.activity, cp1.startdate, cp1.points, cp1.cpdstream');

		// $this->db->from('cpdtypes cp1');



		// $this->db->like('cp1.activity',$postData['search_keyword']);



		// //$this->db->where('cp1.status="1" AND cp1.startdate="'.$currentDate.'"');

		// $this->db->where('cp1.status="1" AND cp1.startdate>="'.$currentDate.'" OR cp1.enddate>"'.$currentDate.'"');

		

		// $this->db->group_by("cp1.id");		

		// $query = $this->db->get();

		// $result1 = $query->result_array(); 

        if(!isset($postData['search_keyword']) )

		{

			$postData['search_keyword'] = $postData['search_reg_no'];

		}

		$currentDate = date('Y-m-d H:i:s');



		$this->db->select('cp1.id, cp1.activity, cp1.startdate, cp1.points, cp1.cpdstream');

		$this->db->from('cpdtypes cp1');



		$this->db->like('cp1.activity',$postData['search_keyword']);



		$this->db->where('cp1.status="1"');

		$this->db->where('cp1.startdate<="'.$currentDate.'"');

		$this->db->where('cp1.enddate>"'.$currentDate.'"');

		if(isset($postData['cpdidarray'])) $this->db->where_not_in('cp1.id', $postData['cpdidarray']);

		

		//$this->db->group_by("cp1.id");	

		$this->db->group_by("cp1.activity");	

		$query = $this->db->get();

		$result1 = $query->result_array(); 



		return $result1;



	}

    

    public function selectActivity($postData){ 

        $this->db->select('cp1.id, cp1.activity, cp1.startdate, cp1.points, cp1.cpdstream');

		$this->db->from('cpdtypes cp1');

		$this->db->where('cp1.id',$postData['activity_id']);

		$query = $this->db->get();

		$result1 = $query->result_array();

		return $result1[0]; 

    }



	public function cpdverification($requestdata){

		 if(!isset($requestdata['plumberid']) )

		{

			$requestdata['plumberid'] = $requestdata['user_id_hide'];

		}


		/* 06/07/2023 */
		$this->db->select('cp1.*,ct.allow_repeat,ct.repeat_amount');

		$this->db->from('cpd_activity_form cp1');
		$this->db->join('cpdtypes ct','ct.id = cp1.cpdtype_id');
		$this->db->where('cp1.user_id', $requestdata['plumberid']);

		$query = $this->db->get();

		$result1 = $query->result_array();

		return $result1; 



	}



	/*** Start - 13/09/2022 ***/

	public function getAutomaticCPD($postData){ 



		print_r($postData);

        $this->db->select('count(*) as cpd_count')->from('cpd_activity_form')->where('user_id',$postData['plumber_id'])->where('cpdtype_id',$postData['cpdtype_id'])->where('cpd_cycle',$postData['cpd_cycle']);

		$query = $this->db->get();

		$result1 = $query->row_array();

		return $result1; 

    }

    /*** End ***/ 



    /*** NEW CPD - Start - 17/12/2022 ***/

	public function getRewardList($type,$requestdata='')

	{ 

        $this->db->select('reward_level,points,coc_discount,renewal_discount,reward_id')->from('cpd_rewards_level');

        if(isset($requestdata['reward_id']) && ($requestdata['reward_id']!=''))

       		$this->db->where('reward_id',$requestdata['reward_id']);


		$query = $this->db->get();

		if($type=='all') 		$result = $query->result_array();

		elseif($type=='row') 	$result = $query->row_array();

		return $result; 

    }

    public function rewardAction($data)

	{ 

		if(isset($data['points'])) 	

			$request['points'] 		= $data['points'];

		if(isset($data['coc_discount'])) 			

			$request['coc_discount'] 	= $data['coc_discount'];

		if(isset($data['renewal_discount'])) 	

			$request['renewal_discount'] 	= $data['renewal_discount'];	



        if($data['reward_id'] !='')

        { 

        	$this->db->update('cpd_rewards_level', $request, ['reward_id' => $data['reward_id']]);

        	return true;

        }

        else

        	return false;

    }

    public function rewardDurationAction($data)

	{ 

		if(isset($data['depreciating_duration'])) 	

			$request['depreciating_duration'] 		= $data['depreciating_duration'];

		if(isset($data['details_id'])) 	

			$details_id 		= $data['details_id'];			



        if($data['details_id'] !='')

        { 

        	$this->db->update('settings_details', $request, ['id' => $details_id]);

        	return true;

        }

        else

        	return false;

    }    



    public function CPDdepreciatedvalue($data=[])

    {

    	$weight = 0;

    	$settings = $this->Systemsettings_Model->getList('row');

    	if(!empty($data))

    	{

    		$requestdata = $data;

	    	$cpd_points = $requestdata['cpd_points'];

			$curDate = new DateTime($requestdata['curDate']);

			$approved_date = new DateTime($requestdata['approved_date']);



			$difference = $curDate->diff($approved_date);



			$weight1 = $cpd_points - (($difference->days/$settings['depreciating_duration'])*$cpd_points);

			$weight = number_format($weight1, 2, '.', '');

			$weight = ($weight > 0) ? $weight:0; /* 21/06/2023 */

		}

		return $weight;

	}



	public function updateRewardLevel($id)

	{
		$plumbers = $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail','usersplumber']); //$this->Users_Model->getUserDetails('row', ['id' => $id, 'status' => ['0','1','2']]); /* 13/12/2023 */

		$this->db->select('SUM(depreciated_value) as depreciated_value')->from('cpd_activity_form')->where('depreciated_value >','0')->where('user_id',$id);//->where('approved_date >= (DATE_SUB(CURDATE() , INTERVAL 3 MONTH ))')

		$query = $this->db->get();

		$cpdresult = $query->row_array();



		$rewards = $this->getRewardList('all');



		$level = '1';

		if($cpdresult['depreciated_value'] > 0)

		{

			foreach ($rewards as $reward) 

	        {

	        	if($cpdresult['depreciated_value'] >= $reward['points'])

	        	 	$level = $reward['reward_id'];

	        }

	    }

	    $formatted_depreciated_value =  number_format($cpdresult['depreciated_value'], 2, '.', '');

        $updateData['cpd_rewards_id'] = $level;

        $updateData['cpd_rewards_point'] = ($formatted_depreciated_value != '') ? $formatted_depreciated_value : 0;

        $this->db->where('user_id',$id);

        $this->db->update('users_plumber',$updateData);

        /* 13/12/2023 */
        if($plumbers['cpd_rewards_id']!=$level)
        	$this->update_invoices($id,$level);

	}

	/** New CPD Score calculation 05-12-2025 */
	public function calculateNewCPDScore($plumberId)
	{

		if (empty($plumberId) || !is_numeric($plumberId) || $plumberId <= 0) {
			return; 
		}

		$rewards = $this->Cpdtypesetup_Model->getRewardList('row', ['reward_id' => 5]);

		// Find diamond level points
		$diamondPoints = 0;

		if(isset($rewards) && !empty($rewards)) {
			$diamondPoints = $rewards['points'];
		}

		if($diamondPoints <= 0) {
			return;
		}

		//sum of depreciated values(weighting)
		$this->db->select('SUM(depreciated_value) AS total_weight')
				->from('cpd_activity_form')
				->where('user_id', $plumberId)
				->where('depreciated_value >', '0');

		$totalRow     = $this->db->get()->row_array();
		$totalWeight  = floatval($totalRow['total_weight']);

		//percentage calculation
		$cpdPercentage = ($diamondPoints > 0)
			? ($totalWeight / $diamondPoints) * 100
			: 0;

		//Normalize 0–100
		$normalizedScore = min(100, max(0, $cpdPercentage));
		$normalizedScore = number_format($normalizedScore, 2, '.', '');

		//insert/update cpd_score table
		$this->db->select('id')->from('plumber_cpd_score')->where('plumber_id', $plumberId);
		$exists = $this->db->get()->row_array();

		if (!empty($exists)) {
			$this->db->where('plumber_id', $plumberId);
			$this->db->update('plumber_cpd_score', [
				'cpd_score' => $normalizedScore
			]);
		} else {
			$this->db->insert('plumber_cpd_score', [
				'plumber_id' => $plumberId,
				'cpd_score'  => $normalizedScore
			]);
		}
	}
	

	public function getRewardLevel($id)

	{

		$this->db->select('rl.coc_discount,rl.renewal_discount,rl.points,u.id,rl.reward_level,rl.reward_id')->from('users u');

		$this->db->join('users_plumber up','up.user_id = u.id');

		$this->db->join('cpd_rewards_level rl','rl.reward_id = up.cpd_rewards_id');

		$this->db->where('up.user_id',$id);

		$query = $this->db->get();

		$rewards = $query->row_array();



		return $rewards;			

	}

	/* 13/12/2023 */
	public function update_invoices($id,$level)
	{
		$settings = $this->Systemsettings_Model->getList('row');
		$rewards  = $this->Cpdtypesetup_Model->getRewardList('all');

		$this->db->select('c.description,c.id,c.cost_value,c.delivery_cost,i.inv_id,i.user_id,i.inv_type')->from('coc_orders c')
    			->join('invoice i','i.inv_id=c.inv_id')
    			->where('i.user_id',$id)
    			->where('i.status','0')
    			->where_in('i.inv_type',['1','2','3','4']);
    	$query = $this->db->get();
    	$invoices_orders = $query->result_array();

    	if(!empty($invoices_orders))
    	{
    		$levelID = ($level>0) ? ($level-1):$level;
    		foreach($invoices_orders as $invoices_order)
    		{    			
    			if($invoices_order['inv_type']=='1')
    				$discount_percentage 	= $rewards[$levelID]['coc_discount'];
    			else
    				$discount_percentage 	= $rewards[$levelID]['renewal_discount'];

    			$actual_amount 			= $invoices_order['cost_value']+$invoices_order['delivery_cost'];
    			$actual_amount 			= number_format($actual_amount, 2,".","");		        			
    			$vat 					= $settings['vat_percentage'];		       			

				$discount_amount=0;
				if($discount_percentage > 0)
					$discount_amount 	= (($actual_amount)*($discount_percentage/100));

				$discount_amount 	= number_format($discount_amount, 2,".","");
				$cur_actual_amount 	= $actual_amount - $discount_amount;
				$vat_amount 		= (($cur_actual_amount)*($vat/100));
				$vat_amount			= number_format($vat_amount, 2,".","");
				$total_amount 		= $cur_actual_amount+$vat_amount;

				$cocorderData['discount_percentage'] 	= $discount_percentage;
				$cocorderData['discount_amount'] 		= $discount_amount;
				$cocorderData['vat'] 					= $vat_amount;
				$cocorderData['total_due'] 				=  number_format($total_amount, 2,".","");

				$this->db->update('coc_orders', $cocorderData,['id'=>$invoices_order['id']]);

				$sumotherfee = $this->db->select('sum(cost_value) as cost, sum(vat) as vat, sum(total_due) as total, sum(discount_amount) as discount_amount')->from('coc_orders')->where(['inv_id' => $invoices_order['inv_id']])->get()->row_array();

				$this->db->update('invoice', ['total_cost' => $sumotherfee['cost'], 'vat' => $sumotherfee['vat'],'discount_amount' => $sumotherfee['discount_amount'],'discount_percentage' => $discount_percentage], ['inv_id' => $invoices_order['inv_id']]);
    		}
    	}

    	$this->db->select('inv_id,inv_type,description')->from('invoice')
    			->where('user_id',$id)
    			->where('status','0')
    			->where_in('inv_type',['1','2','3','4']);
    	$query = $this->db->get();
    	$invoices = $query->result_array();

    	if(!empty($invoices))
    	{
    		foreach($invoices as $invoice)
    		{
    			$inv_id = $invoice['inv_id'];    			

    			$title = "PDF Invoice Plumber COC";
    			$description = $invoice['description'];
    			$discount_text = "Renewal Fee";
    			if($invoice['inv_type']=='1')
    			{
    				$discount_text = "COC cost";
    				$description = $invoice['description'];
    				$cocreport 	= $this->cocreport($invoice['inv_id'], $title, ['description' => $description,'mode' => $this->settings['cpd_mode'],'discount_text'=>'COC cost ']);	
    			}
    			else
    			{
    				$invoice 		= 	$this->db->get_where('invoice', ['inv_id' => $inv_id])->row_array();
					$orders 		= 	$this->db->get_where('coc_orders', ['inv_id' => $inv_id])->row_array();
					$userdata1		= 	$this->Plumber_Model->getList('row', ['id' => $invoice['user_id']], ['users', 'usersdetail', 'usersplumber']);
					$designation	= 	$userdata1['designation'];	
					$otherfee = [];
					if($userdata1['registration_card']=='1'){
						$cardfee = $this->Rates_Model->getList('row', ['id' => ($this->config->item('cardfee')), 'status' => ['1']]);
						$otherfee['cardfee'] = $cardfee ? $cardfee['amount']:'';
					}
					$specialisations = array_filter(explode(',', $userdata1['specialisations']));
					if(count($specialisations) > 0){
						$specializationfee = $this->Rates_Model->getList('row', ['id' => ($this->config->item('specializationfee')), 'status' => ['1']]);
						$otherfee['specialisationsfee'] = $specializationfee ? $specializationfee['amount']:'';
						$otherfee['specialisationsqty'] = count($specialisations);
					}					
					
					$designation 	=	$this->config->item('designation2')[$designation];
					//unlink('./assets/inv_pdf/'.$inv_id.'.pdf'); 
					$rowData 		= 	$this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0','1']]);
					$invoice_data  	= $this->db->select('*')->from('invoice_data_log')->where('inv_id',$inv_id)->get()->row_array();
					

					$this->cocreport($inv_id, $title, ['description' => 'PIRB year renewal fee for '.$designation.' for '.$rowData['username'].' '.$rowData['surname'].', registration number '.$rowData['registration_no'],'mode'=>$this->settings['cpd_mode']]+$otherfee);
    			}    			
    		}
    	}
	}
	/*** End ***/

}