<?php



class Auditor_allocatecoc_Model extends CC_Model

{

	public function getList($type, $requestdata=[])

	{ 

		$auditcomplete	= 	'';

		$noofcoc		= 	'';

		

		if(isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit']!=''){

			if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!=''))
			{
				$auditcomplete	= 	',
									if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
									(
										SELECT
										count(ast.auditcomplete)
										FROM auditor_statement ast		
										LEFT JOIN coc_log cl1 ON ast.coc_id = cl1.coc_id
										WHERE sm.user_id = ast.plumber_id  and ast.auditcomplete = "1" and (CASE 
											WHEN (cal.installation_type != "0" AND cl1.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
											WHEN (cal.installation_type != "0" AND cl1.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl1.specialisations)>"0"
											ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
											END) and sm.audit_allocation_date >= DATE(cal.created_at) and sm.id=ast.coc_id
									) as auditcomplete
								';
			}
			else
			{
				$auditcomplete	= 	',
									if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign,
									(
										SELECT
										count(ast.auditcomplete)
										FROM auditor_statement ast
										WHERE sm.user_id = ast.plumber_id and ast.auditcomplete = "1"
									) as auditcomplete
								';
			}
		}

		

		if(isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation']!=''){

			$noofcoc = ', count(distinct(cl.id)) as coccount';

		}

		

		/*$auditpoints = ',(SELECT sum(astat.point) FROM auditor_statement astat WHERE sm.user_id = astat.plumber_id and astat.archive="0" and astat.auditcompletedate < "'.$requestdata['rollingavg'].'") as auditpoints';

		$cpdpoints = ',(SELECT sum(caf.points) FROM cpd_activity_form caf WHERE sm.user_id = caf.user_id and caf.archive="0" and caf.approved_date < "'.$requestdata['rollingavg'].'") as cpdpoints';

		$performancepoints = ',(SELECT sum(ps.point) FROM performance_status ps WHERE sm.user_id = ps.plumber_id and ps.archive="0" and ps.date < "'.$requestdata['rollingavg'].'") as performancepoints';*/
		
		if(isset($requestdata['suburb']) && $requestdata['suburb']=='NO')
			$suburb_fields = '';		
		else
			$suburb_fields = ',s.name as suburbname';

		if(isset($requestdata['auditor_ratio']) && $requestdata['auditor_ratio']=='NO'){
			$auditor_ratio_fields = '';
		}
		else
		{
			$auditor_ratio_fields = ',ar.audit,
			ar.refix_incomplete,
			ar.refix_complete,
			ar.cautionary';
		}


		 

		$this->db->select('

			sm.user_id,

			concat(ud.name, " ", ud.surname) as plumbername,

			up.registration_no as regno,

			cd.company,

			p.name as provincename,

			c.name as cityname

		'.$suburb_fields.$auditor_ratio_fields.$auditcomplete.$noofcoc);//$auditpoints.$cpdpoints.$performancepoints.

		$this->db->from('stock_management sm');

		$this->db->join('users u', 'sm.user_id=u.id', 'left');

		$this->db->join('users_detail ud', 'sm.user_id=ud.user_id', 'left');

		$this->db->join('users_plumber up', 'sm.user_id=up.user_id', 'left');

		$this->db->join('users_detail cd', 'cd.user_id=up.company_details', 'left');

		$this->db->join('users_address ua2', 'sm.user_id=ua2.user_id and ua2.type="2"', 'left');

		$this->db->join('province p', 'ua2.province=p.id','left');		

		$this->db->join('city c', 'ua2.city=c.id','left');				

		if(!isset($requestdata['suburb']))/* 08/09/2022 */
			$this->db->join('suburb s', 'ua2.suburb=s.id','left');

		if(!isset($requestdata['auditor_ratio']))/* 08/09/2022 */
			$this->db->join('auditor_ratio ar', 'sm.user_id=ar.plumber_id','left');	

		if(isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit']!='') {
			$this->db->join('compulsory_audit_listing cal', 'sm.user_id=cal.user_id and cal.status!="2"','inner');
			$this->db->where('sm.user_id NOT IN (SELECT user_id FROM stock_management WHERE audit_status = "2")', NULL, FALSE);	
		}

		if(isset($requestdata['code']) && $requestdata['code'] != '') 
			$this->db->join('coc_log cl2', 'sm.id=cl2.coc_id','left');

		if((isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') || (isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') || (isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation']!='') || (isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0'))) $this->db->join('coc_log cl', 'sm.id=cl.coc_id and sm.user_id=cl.created_by','left');
		// print_r($requestdata['area']['pname']);exit();
		if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0'))
		{
			$this->db->where("FIND_IN_SET('".$requestdata['installation_type']."', cal.installation_type)");
		}
		if(isset($requestdata['area']['province']) && $requestdata['area']['province']!='') 			$this->db->where('cl2.province', $requestdata['area']['province']);
		if(isset($requestdata['area']['city']) && $requestdata['area']['city']!='') 			$this->db->where('cl2.city', $requestdata['area']['city']);
		if(isset($requestdata['area']['suburb']) && $requestdata['area']['suburb']!='') 			$this->db->where('cl2.suburb', $requestdata['area']['suburb']);

		if (isset($requestdata['code'])) {
		    $ins_code = explode(',', $requestdata['code']['installationtype']);
		    $spe_code = explode(',', $requestdata['code']['specialisationtype']);
		    $conditions = array();
		    foreach ($ins_code as $code) {
		        $conditions[] = "FIND_IN_SET('" . trim($code) . "', cl2.installationtype)";
		    }
		    foreach ($spe_code as $code) {
		        $conditions[] = "FIND_IN_SET('". trim($code) ."',cl2.specialisations)";
		    }
		    $this->db->where("(" . implode(" OR ", $conditions) . ")");
		}
		if(isset($requestdata['province']) && $requestdata['province']!='') 			$this->db->where('p.id', $requestdata['province']);

		if(isset($requestdata['city']) && $requestdata['city']!='') 			$this->db->where('c.id', $requestdata['city']);

		if(isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') 			$this->db->where('DATE(cl.log_date) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));

		if(isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') 				$this->db->where('DATE(cl.log_date) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));

		if(isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='')				$this->db->where('sm.id>=', $requestdata['start_coc_range']);

		if(isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='') 					$this->db->where('sm.id<=', $requestdata['end_coc_range']);

		if(isset($requestdata['user_id']) && $requestdata['user_id']!='')								$this->db->where('sm.user_id', $requestdata['user_id']);

		

		$this->db->where(['sm.auditorid' => '0', 'sm.coc_status' => '2']);

		$this->db->group_by('sm.user_id');

		/* 08/09/2022 */
		if(isset($requestdata['allocate_limit']) && $requestdata['allocate_limit']!='')		
				$this->db->limit($requestdata['allocate_limit']);

		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			// echo $this->db->last_query();exit; 

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	public function getList1($type, $requestdata = []) {

	    $this->db->select('
	        sm.user_id,
	        CONCAT(ud.name, " ", ud.surname) as plumbername,
	        up.registration_no as regno,
	        cd.company,
	        p.name as provincename,
	        c.name as cityname
	    ');

	    if (!isset($requestdata['suburb'])) {
	        $this->db->select('s.name as suburbname');
	        $this->db->join('suburb s', 'ua2.suburb = s.id', 'left');
	    }

	    if (!isset($requestdata['auditor_ratio'])) {
	        $this->db->select('ar.audit, ar.refix_incomplete, ar.refix_complete, ar.cautionary');
	        $this->db->join('auditor_ratio ar', 'sm.user_id = ar.plumber_id', 'left');
	    }

	    if (isset($requestdata['compulsory_audit']) && $requestdata['compulsory_audit'] != '') {
	        $this->db->join('compulsory_audit_listing cal', 'sm.user_id = cal.user_id and cal.status != "2"', 'inner');
	    }

	    $this->db->from('stock_management sm');
	    $this->db->join('users u', 'sm.user_id = u.id', 'left');
	    $this->db->join('users_detail ud', 'sm.user_id = ud.user_id', 'left');
	    $this->db->join('users_plumber up', 'sm.user_id = up.user_id', 'left');
	    $this->db->join('users_detail cd', 'cd.user_id = up.company_details', 'left');
	    $this->db->join('users_address ua2', 'sm.user_id = ua2.user_id and ua2.type = "2"', 'left');
	    $this->db->join('province p', 'ua2.province = p.id', 'left');
	    $this->db->join('city c', 'ua2.city = c.id', 'left');

	    if ((isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') ||
	        (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') ||
	        (isset($requestdata['no_coc_allocation']) && $requestdata['no_coc_allocation'] != '') ||
	        (isset($requestdata['installation_type']) && ($requestdata['installation_type'] != '') && ($requestdata['installation_type'] != '0'))
	    ) {
	        $this->db->join('coc_log cl', 'sm.id = cl.coc_id and sm.user_id = cl.created_by', 'left');
	    }

	    if (isset($requestdata['installation_type']) && ($requestdata['installation_type'] != '') && ($requestdata['installation_type'] != '0')) {
	        $this->db->where("FIND_IN_SET('" . $requestdata['installation_type'] . "', cal.installation_type)");
	    }

	    if (isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') {
	        $this->db->where('DATE(cl.log_date) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));
	    }

	    if (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') {
	        $this->db->where('DATE(cl.log_date) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));
	    }

	    if (isset($requestdata['start_coc_range']) && $requestdata['start_coc_range'] != '') {
	        $this->db->where('sm.id >=', $requestdata['start_coc_range']);
	    }

	    if (isset($requestdata['end_coc_range']) && $requestdata['end_coc_range'] != '') {
	        $this->db->where('sm.id <=', $requestdata['end_coc_range']);
	    }

	    if (isset($requestdata['user_id']) && $requestdata['user_id'] != '') {
	        $this->db->where('sm.user_id', $requestdata['user_id']);
	    }

	    $this->db->where(['sm.auditorid' => '0', 'sm.coc_status' => '2']);
	    $this->db->group_by('sm.user_id');

	    if (isset($requestdata['allocate_limit']) && $requestdata['allocate_limit'] != '') {
	        $this->db->limit($requestdata['allocate_limit']);
	    }

	    if ($type == 'count') {
	        $result = $this->db->count_all_results();
	    } else {
	        $query = $this->db->get();
			// echo $this->db->last_query();exit; 

	        if ($type == 'all') {
	            $result = $query->result_array();
	        } elseif ($type == 'row') {
	            $result = $query->row_array();
	        }
	    }

	    return $result;
	}




	public function getCOCList($type, $requestdata=[])

	{ 
		/* 02/12/2022*/
		$select ='';
		if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') )
		{				
			$audit	= ',(
							SELECT
							count(ast.auditcomplete)
							FROM auditor_statement ast		
							LEFT JOIN coc_log cl1 ON ast.coc_id = cl1.coc_id
							LEFT JOIN stock_management sm1 ON sm1.id=ast.coc_id	
							WHERE sm.user_id = ast.plumber_id  and ast.auditcomplete = "1" and (CASE WHEN (cal.installation_type != "0" AND cl1.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
								WHEN (cal.installation_type != "0" AND cl1.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl1.specialisations)>"0"
								ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
								END) and sm1.audit_allocation_date >= DATE(cal.created_at)
						) as auditcomplete
						,(
							SELECT
							count(sm1.id)
							FROM stock_management sm1		
							LEFT JOIN coc_log cl1 ON sm1.id = cl1.coc_id
							WHERE sm.user_id = cal.user_id  and sm1.coc_status="2" and (sm1.audit_status != "1" OR sm1.audit_status != NULL) and 
								(CASE WHEN (cal.installation_type != "0" AND cl1.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl1.installationtype)>"0"
									WHEN (cal.installation_type != "0" AND cl1.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl1.specialisations)>"0"
								ELSE (cl1.installationtype>="0" OR cl1.installationtype="")
								END) and sm1.audit_allocation_date >= DATE(cal.created_at)
						) as auditallocate
					';
			$select = ',cal.installation_type,if(cal.allocation is null or cal.allocation = "", 0, cal.allocation) as auditassign'.$audit;
			
		}

		$this->db->select('cl.coc_id, IF(cl.specialisations = "", cl.installationtype, concat(cl.installationtype, ",", cl.specialisations)) as installationcode, p.name as provincename, c.name as cityname, s.name as suburbname'.$select);

		$this->db->from('coc_log cl');		

		$this->db->join('province p', 'cl.province=p.id','left');	

		$this->db->join('city c', 'cl.city=c.id','left');					

		$this->db->join('suburb s', 'cl.suburb=s.id','left');	

		$this->db->join('stock_management sm', 'sm.id=cl.coc_id','left');	

		$this->db->join('auditor_allocation aa', 'aa.coc_id=cl.coc_id','left');	

		/*02/12/2022*/
		if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') ) 
		{
			$this->db->join('compulsory_audit_listing cal', 'cal.user_id=sm.user_id and 
				cal.status!="2"');

			if($requestdata['installation_type']!='0')
			{
				$this->db->group_start();
				$this->db->where("FIND_IN_SET('".$requestdata['installation_type']."', cl.installationtype)");
				$this->db->or_where("FIND_IN_SET('".$requestdata['installation_type']."', cl.specialisations)");
				$this->db->group_end();
			}
			if($requestdata['installation_type']=='0')
				$this->db->where("CASE WHEN (cal.installation_type != '0' AND cl.installationtype!='') THEN FIND_IN_SET(cal.installation_type,cl.installationtype)>'0'
					WHEN (cal.installation_type != '0' AND cl.installationtype='') THEN FIND_IN_SET(cal.installation_type,cl.specialisations)>'0'
				ELSE (cl.installationtype>='0' OR cl.installationtype='')
			END");

		}

		/*if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']!='0')) 	$this->db->where("FIND_IN_SET('".$requestdata['installation_type']."', cl.installationtype)");

		if(isset($requestdata['installation_type']) && ($requestdata['installation_type']!='') && ($requestdata['installation_type']=='0')) 
		{
			$this->db->join('compulsory_audit_listing cal', 'cal.user_id=sm.user_id and cal.status!="2"');
			$this->db->where("CASE WHEN cal.installation_type != '0' THEN FIND_IN_SET(cal.installation_type,cl.installationtype)>'0'
				ELSE (cl.installationtype>='0' OR cl.installationtype='')
			END");
		}		*/

		$this->db->where(['sm.auditorid' => '0', 'sm.coc_status' => '2', 'aa.coc_id' => NULL]);

		

		if(isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') 	$this->db->where('DATE(cl.log_date) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));

		if(isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') 		$this->db->where('DATE(cl.log_date) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));

		if(isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='')		$this->db->where('sm.id>=', $requestdata['start_coc_range']);

		if(isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='') 			$this->db->where('sm.id<=', $requestdata['end_coc_range']);

		if(isset($requestdata['user_id']) && $requestdata['user_id']!='') 						$this->db->where('sm.user_id', $requestdata['user_id']);

		if(isset($requestdata['province']) && $requestdata['province']!='') 					$this->db->where('p.id', $requestdata['province']);

		if(isset($requestdata['city']) && $requestdata['city']!='') 							$this->db->where('c.id', $requestdata['city']);	

		if(isset($requestdata['coc_count']) && $requestdata['coc_count']!='') 					$this->db->limit($requestdata['coc_count']);		

		$this->db->group_by('cl.id');
	

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			//echo $this->db->last_query();exit; 

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		//echo $this->db->last_query();

		return $result;

	}

	

	public function autosearchPlumber($postData){ 

		

		$designations = array('4', '5', '6' );

		$this->db->select('u1.name,u1.surname,u2.id,u1.coc_purchase_limit');

		$this->db->from('users_detail u1');

		$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"','inner');

		$this->db->join('users_plumber up', 'up.user_id=u1.user_id','inner');

		$this->db->where_in('up.designation', $designations);

		$this->db->like('u1.name',$postData['search_keyword']);

		// $this->db->or_like('u1.surname',$postData['search_keyword']);

		$this->db->group_by("u1.id");		

		$query = $this->db->get();

		$result1 = $query->result_array(); 



		if (empty($result1)) {

			$this->db->select('u1.name,u1.surname,u2.id,u1.coc_purchase_limit');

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



		// print_r($result);

		// echo $this->db->last_query();



		return $result;



	}



	public function getstockList($type, $requestdata=[]){ 		



		$this->db->select('sm.*,ud.name as name,ud.surname as surname,up.registration_no as registration_no,pa.invoiceno as invoiceno,pd.company_name as company ');

		$this->db->from('stock_management sm');

		$this->db->join('plumberallocate pa', 'pa.stockid=sm.id','left');

		$this->db->join('users_detail ud', 'ud.user_id=sm.user_id','left');

		$this->db->join('users_plumber up', 'up.user_id=sm.user_id','left');

		$this->db->join('users_detail pd', 'pd.id=pa.company_details', 'left');

		$this->db->where('sm.type', '2');

		$this->db->where('sm.coc_status', '3');



		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){

			$this->db->limit($requestdata['length'], $requestdata['start']);

		}

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			$column = ['sm.id','sm.id','sm.id','sm.id','sm.id','sm.id'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = strtolower((trim($requestdata['search']['value'])));

			if($searchvalue === 'allocated'){

				$this->db->where('sm.allocatedby',$requestdata['user_id']);

			}

			elseif($searchvalue === 'in stock'){

				$this->db->where('sm.user_id',$requestdata['user_id']);

			}

			else{

				$this->db->like('sm.id', $searchvalue);

				$this->db->or_like('pa.invoiceno', $searchvalue);

				$this->db->or_like('ud.name', $searchvalue);

				$this->db->or_like('ud.surname', $searchvalue);

				$this->db->or_like('up.registration_no', $searchvalue);

				$this->db->or_like('pd.company_name', $searchvalue);

			}

		}

		else{

			$this->db->where('sm.user_id',$requestdata['user_id']);

			$this->db->or_where('sm.allocatedby',$requestdata['user_id']);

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



	public function getqty($type, $requestdata=[])

	{ 

		

		$this->db->select('count as sumqty');

		$this->db->from('coc_count');



		if(isset($requestdata['user_id']))	$this->db->where('user_id', $requestdata['user_id']);



		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}



	public function getrange($type, $requestdata=[])

	{ 

		

		$this->db->select('*');

		$this->db->from('stock_management');	



		if(isset($requestdata['coc_status']))	$this->db->where('coc_status', $requestdata['coc_status']);

		if(isset($requestdata['type']))	$this->db->where('type', $requestdata['type']);







		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	

	public function action($data){



		$requestdata['auditorid'] 				= 	$data['auditor_id'];	

		$requestdata['audit_status']			=	2;

		$requestdata['audit_allocation_date']	=	date('Y-m-d H:i:s');

		$requestdata['notification']			=	'1';

				

		$result = $this->db->update('stock_management', $requestdata, ['id' => $data['coc_id']]);

		$this->db->delete('auditor_allocation', ['coc_id' => $data['coc_id']]);

		return $result;	

	}	

	

	public function getQueue($type, $requestdata=[])
	{ 

		$this->db->select('*');

		$this->db->from('auditor_allocation');

		
		/** added on 04-06-2026 */
		if(isset($requestdata['coc_id'])) $this->db->where('coc_id', $requestdata['coc_id']);

		if(isset($requestdata['customlimit'])) $this->db->limit(''.$requestdata['customlimit'].'');

		

		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		

		return $result;

	}

	public function getQueueRowWithAuditorDetails($type, $requestdata = [])
	{
		$currentdate = date('Y-m-d');
		$first_day_of_month = date('Y-m-01', strtotime($currentdate));
		$last_day_of_month  = date('Y-m-t', strtotime($currentdate));

		$openaudit = "(
			SELECT COUNT(sm.id)
			FROM stock_management sm
			LEFT JOIN auditor_statement ars ON ars.coc_id = sm.id
			WHERE sm.auditorid = aa.auditor_id
			AND ars.auditcomplete = 0
		) AS openaudit";

		$mtd = "(
			SELECT COUNT(sm.id)
			FROM stock_management sm
			WHERE sm.auditorid = aa.auditor_id
			AND audit_allocation_date >= '{$first_day_of_month}'
			AND audit_allocation_date <= '{$last_day_of_month}'
		) AS mtd";

		$this->db->select("
			aa.*,
			CONCAT(ud.name,' ',ud.surname) AS auditor_name,
			av.allocation_allowed AS allowedaudit,
			{$openaudit},
			{$mtd}
		");

		$this->db->from('auditor_allocation aa');
		$this->db->join('users_detail ud', 'ud.user_id = aa.auditor_id', 'left');
		$this->db->join('auditor_availability av', 'av.user_id = aa.auditor_id', 'left');

		if(isset($requestdata['coc_id'])) {
			$this->db->where('aa.coc_id', $requestdata['coc_id']);
		}

		if(isset($requestdata['customlimit']) && !empty($requestdata['customlimit'])) {
			$this->db->limit((int)$requestdata['customlimit']);
		}

		if($type == 'count') {

			return $this->db->count_all_results();

		} else {

			$query = $this->db->get();

			if($type == 'all') {
				return $query->result_array();
			}

			if($type == 'row') {
				return $query->row_array();
			}
		}
	}



	public function actionQueue($data){

		if($data['type']=='insert'){

			unset($data['type']);

			$data['created_at'] = date('Y-m-d H:i:s');

			$data['created_by'] = $this->getUserID();

			$data['updated_at'] = date('Y-m-d H:i:s');

			$data['updated_by'] = $this->getUserID();

			$this->db->insert('auditor_allocation', $data);

		}elseif($data['type']=='update'){

			unset($data['type']);

			$data['updated_at'] = date('Y-m-d H:i:s');

			$data['updated_by'] = $this->getUserID();

			$this->db->update('auditor_allocation', $data, ['coc_id' => $data['coc_id']]);

		}elseif($data['type']=='delete'){

			$this->db->delete('auditor_allocation', ['coc_id' => $data['coc_id']]);

		}

		

		return '1';

	}	

	/*** Start - 08/09/2022 ***/
	public function getAuditorRatio($data)
	{
		$this->db->select($data['report_type'])->from('auditor_ratio')->where('plumber_id',$data['plumber_id']);
		$query = $this->db->get();
		$result = $query->row_array();
		return $result;
	}
	/*** End ***/

	public function getprovince()
	{ 

		$this->db->select('*');

		$this->db->from('province');

		$query = $this->db->get();

		$result = $query->result_array();

		return $result;

	}

	public function getcity($id)
	{ 

		$this->db->select('name');

		$this->db->from('city');

		if(isset($id))	$this->db->where('id', $id);


		$query = $this->db->get();

		$result = $query->row_array();

		return $result;

	}

}