<?php

class Coc_Model extends CC_Model
{
	/* COC gallery 04-11-2026 - a deleted gallery photo also leaves the saved COC attachments */
	public function removeCocLogFiles($cocid, $files)
	{
		$log = $this->db->select('id, file2')->get_where('coc_log', ['coc_id' => $cocid])->row_array();

		if (empty($log)) return;

		$remaining = array_diff(array_filter(explode(',', (string) $log['file2'])), $files);

		$this->db->update('coc_log', ['file2' => implode(',', $remaining)], ['id' => $log['id']]);
	}

	/* COC Documents design 02-11-2026 - tab counts, using the same status filters as DTCocStatement */
	public function getCocStatementCounts($userid)
	{
		$base = ['user_id' => $userid, 'coc_status' => ['2', '4', '5', '7', '10']];

		return [
			'all'    => $this->getCOCList('count', $base),
			'ready'  => $this->getCOCList('count', $base + ['cocstatus' => ['4', '5']]),
			'logged' => $this->getCOCList('count', $base + ['cocstatus' => ['2']]),
			'saved'  => $this->getCOCList('count', $base + ['cocstatus' => ['5']])
		];
	}

	public function getCOCList($type, $requestdata = [], $querydata = [])
	{

		// print_r($requestdata);exit();
		$select 	= [];
		$select[] 	= 'sm.*';

		if (in_array('users', $querydata)) {
			$users 				= 	['u.id as u_id, u.type as u_type, u.email as u_email'];
			$select[] 			= 	implode(',', $users);
		}

		if (in_array('usersdetail', $querydata)) {
			$usersdetail 		= 	['concat(ud.name, " ", ud.surname) as u_name,  ud.mobile_phone as u_mobile, ud.work_phone as u_work, ud.file2 as u_file, ud.status as u_status', 'ud.specialisations as u_specialisations', 'ud.reg_no as u_regno', 'ud.company'];
			$select[] 			= 	implode(',', $usersdetail);
		}

		if (in_array('usersplumber', $querydata)) {
			$usersplumber 		= 	['up.registration_no as plumberregno', 'up.company_details', 'up.designation as designation'];
			$select[] 			= 	implode(',', $usersplumber);
		}

		if (in_array('coclog', $querydata)) {
			$coclog 			= 	[
				'cl.id cl_id',
				'cl.log_date cl_log_date',
				'cl.completion_date cl_completion_date',
				'cl.order_no cl_order_no',
				'cl.name cl_name',
				'cl.address cl_address',
				'cl.street cl_street',
				'cl.number cl_number',
				'cl.province cl_province',
				'cl.city cl_city',
				'cl.suburb cl_suburb',
				'cl.latitude cl_latitude',
				'cl.longitude cl_longitude',
				'cl.contact_no cl_contact_no',
				'cl.alternate_no cl_alternate_no',
				'cl.email cl_email',
				'cl.installationtype cl_installationtype',
				'cl.specialisations cl_specialisations',
				'cl.installation_detail cl_installation_detail',
				'cl.file1 cl_file1',
				'cl.file2 cl_file2',
				'cl.agreement cl_agreement',
				'cl.ncnotice cl_ncnotice',
				'cl.ncemail cl_ncemail',
				'cl.ncreason cl_ncreason',
				'cl.status cl_status,cl.incomplete_coc_reason',
				'cl.insurance_agencies'
			];
			$select[] 		= 		implode(',', $coclog);
		}

		if (in_array('coclogprovince', $querydata)) {
			$coclogprovince 	= 	['p.name as cl_province_name'];
			$select[] 			= 	implode(',', $coclogprovince);
		}

		if (in_array('coclogcity', $querydata)) {
			$coclogcity 		= 	['c.name as cl_city_name'];
			$select[] 			= 	implode(',', $coclogcity);
		}

		if (in_array('coclogsuburb', $querydata)) {
			$coclogsuburb 		= 	['s.name as cl_suburb_name'];
			$select[] 			= 	implode(',', $coclogsuburb);
		}

		if (in_array('coclogcompany', $querydata)) {
			$coclogcompany 		= 	['cd1.company as plumbercompany'];
			$select[] 			= 	implode(',', $coclogcompany);
		}

		if (in_array('reseller', $querydata)) {
			$reseller 			= 	['pa.createddate as resellercreateddate'];
			$select[] 			= 	implode(',', $reseller);
		}

		if (in_array('resellerdetails', $querydata)) {
			$resellerdetails 	= 	['rd.company as resellercompany, concat(rd.name, " ", rd.surname) as resellername, rd.user_id as resellersid'];
			$select[] 			= 	implode(',', $resellerdetails);
		}

		if (in_array('companydetails', $querydata)) {
			$companydetails 	= 	['cpd.company as companys, concat(rd.name, " ", rd.surname) as companyname, cpd.user_id as companysid'];
			$select[] 			= 	implode(',', $companydetails);
		}

		if (in_array('auditor', $querydata)) {
			$auditor 			= 	['a.email as auditoremail'];
			$select[] 			= 	implode(',', $auditor);
		}

		if (in_array('auditordetails', $querydata)) {
			$auditordetails 	= 	['concat(ad.name, " ", ad.surname) as auditorname, ad.mobile_phone as auditormobile, ad.status as auditorstatus'];
			if (isset($requestdata['status'])) 			$request['audit_status'] 				= $requestdata['status'];
			$select[] 			= 	implode(',', $auditordetails);
		}

		if (in_array('auditorstatement', $querydata)) {
			$auditorstatement 	= 	[
				'aas.id as_id',
				'aas.audit_date as_audit_date',
				'aas.workmanship as_workmanship',
				'aas.plumber_verification as_plumber_verification',
				'aas.coc_verification as_coc_verification',
				'aas.hold as_hold',
				'aas.reason as_reason',
				'aas.auditcomplete as_auditcomplete',
				'aas.refixcompletedate as_refixcompletedate',
				'aas.refix_refuse as_refix_refuse',
				'aas.buttonstatus as_buttonstatus',
				'aas.admin_comments admin_comments',
				'aas.admin_image admin_image',
				'aas.coc_incomplete_reason as_coc_incomplete_reason',
				'aas.onhold_setdate as_onhold_setdate',
				'aas.onhold_days as_onhold_days',
				'aas.plumber_refuse as_plumber_refuse',
				'install_details',
				'	access_granted',
				'image',
				'workmanship_point',
				'plumberverification_point',
				'cocverification_point',
				'review_point',
				'aas.point as aas_point',
				'audit_installation_type',
				'general_comments',
				'aas.overview_status AS as_overview_status',
				'aas.overview AS as_overview',
				'aas.evidence_accepted AS as_evidenceaccepted',
			];
			$select[] 			= 	implode(',', $auditorstatement);
		}

		if (in_array('auditorreview', $querydata)) {
			$auditorreview 		= 	[
				'ar.incomplete_point ar_incomplete_point',
				'ar.complete_point ar_complete_point',
				'ar.cautionary_point ar_cautionary_point',
				'ar.noaudit_point ar_noaudit_point',
				'ar.refix_date ar_refix_date'
			];
			$select[] 			= 	implode(',', $auditorreview);
		}

		if (isset($requestdata['page']) && (in_array($requestdata['page'], ['adminauditorstatement', 'auditorstatement', 'plumberauditorstatement', 'review']))) {
			$auditorreview1 	= 	[
				'ar1.refix_date ar1_refix_date'
			];
			$select[] 			= 	implode(',', $auditorreview1);
		}

		$this->db->select(implode(',', $select));
		$this->db->from('stock_management sm');
		if (in_array('users', $querydata))				$this->db->join('users u', 'u.id=sm.user_id', 'left'); // Users
		if (in_array('usersdetail', $querydata))			$this->db->join('users_detail ud', 'ud.user_id=sm.user_id', 'left'); // Users Detail
		if (in_array('usersplumber', $querydata))		$this->db->join('users_plumber up', 'up.user_id=sm.user_id', 'left'); // Users Plumber
		if (in_array('coclog', $querydata)) 				$this->db->join('coc_log cl', 'cl.coc_id=sm.id', 'left'); // Coc Log
		if (in_array('coclogprovince', $querydata)) 		$this->db->join('province p', 'p.id=cl.province', 'left'); // Coc Log Province
		if (in_array('coclogcity', $querydata)) 			$this->db->join('city c', 'c.id=cl.city', 'left'); // Coc Log City
		if (in_array('coclogsuburb', $querydata)) 		$this->db->join('suburb s', 's.id=cl.suburb', 'left'); // Coc Log Suburb
		if (in_array('coclogcompany', $querydata))		$this->db->join('users_detail cd1', 'cd1.user_id=cl.company_details', 'left'); // Coc Log Company Details
		if (in_array('reseller', $querydata))			$this->db->join('plumberallocate pa', 'pa.stockid=sm.id', 'left'); // Reseller
		if (in_array('resellerdetails', $querydata))		$this->db->join('users_detail rd', 'rd.user_id=pa.resellersid', 'left'); // Reseller Details
		if (in_array('companydetails', $querydata))		$this->db->join('users_detail cpd', 'cpd.user_id=sm.user_id', 'left'); // Company Details
		if (in_array('auditor', $querydata))				$this->db->join('users a', 'a.id=sm.auditorid', 'left'); // Auditor
		if (in_array('auditordetails', $querydata))		$this->db->join('users_detail ad', 'ad.user_id=sm.auditorid', 'left'); // Auditor Details
		if (in_array('auditorstatement', $querydata))	$this->db->join('auditor_statement aas', 'aas.coc_id=sm.id', 'left'); // Auditor Statement
		if (in_array('auditorreview', $querydata))		$this->db->join('auditor_review ar', 'ar.coc_id=sm.id', 'left'); // Auditor Review
		if (in_array('invoice', $querydata))				$this->db->join('invoice i', 'i.inv_id=sm.inv_id', 'left'); // Auditor Review

		if ((isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') || (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '')) {
			// $this->db->join('custom c1', 'c1.c_id=sm.coc_status and c1.type=1', 'left');
			$this->db->join('custom c1', 'CAST(c1.c_id AS CHAR) = sm.coc_status AND c1.type=1', 'left');
			$this->db->join('custom c2', 'c2.c_id=sm.audit_status and c2.type="2"', 'left');
			$this->db->join('custom c3', 'c3.c_id=sm.type and c3.type="3"', 'left');
		}
		if (isset($requestdata['page']) && (in_array($requestdata['page'], ['adminauditorstatement', 'auditorstatement', 'plumberauditorstatement', 'review']))) {
			$this->db->join('auditor_review ar1', 'ar1.coc_id=sm.id and ar1.reviewtype="1"', 'left');
		}

		if (isset($requestdata['startrange']) && $requestdata['startrange'] != '')				$this->db->where('sm.id >=', $requestdata['startrange']);
		if (isset($requestdata['endrange']) && $requestdata['endrange'] != '')					$this->db->where('sm.id <=', $requestdata['endrange']);
		if (isset($requestdata['coctype']) && count($requestdata['coctype']) > 0)			$this->db->where_in('sm.type', $requestdata['coctype']);
		if (isset($requestdata['cocstatus']) && count($requestdata['cocstatus']) > 0)		$this->db->where_in('sm.coc_status', $requestdata['cocstatus']);
		if (isset($requestdata['nococstatus']) && count($requestdata['nococstatus']) > 0)	$this->db->where_not_in('sm.coc_status', $requestdata['nococstatus']);
		if (isset($requestdata['startdate']) && $requestdata['startdate'] != '')				$this->db->where('DATE(sm.allocation_date) >=', date('Y-m-d', strtotime($requestdata['startdate'])));
		if (isset($requestdata['enddate']) && $requestdata['enddate'] != '')					$this->db->where('DATE(sm.allocation_date) <=', date('Y-m-d', strtotime($requestdata['enddate'])));
		/* COC Documents design 02-11-2026 - logged COCs use the logged date, all others the allocated date. Needs the coclog join */
		$documentdate = "DATE(CASE WHEN sm.coc_status = '2' THEN COALESCE(cl.log_date, sm.allocation_date) ELSE sm.allocation_date END)";
		if (isset($requestdata['documentstartdate']) && $requestdata['documentstartdate'] != '')	$this->db->where($documentdate . ' >= ' . $this->db->escape(date('Y-m-d', strtotime($requestdata['documentstartdate']))), null, false);
		if (isset($requestdata['documentenddate']) && $requestdata['documentenddate'] != '')		$this->db->where($documentdate . ' <= ' . $this->db->escape(date('Y-m-d', strtotime($requestdata['documentenddate']))), null, false);
		if (isset($requestdata['ratioc_date']) && $requestdata['ratioc_date'] != '')			$this->db->where('cl.log_date >=', $requestdata['ratioc_date']);
		if (isset($requestdata['audit_status']) && $requestdata['audit_status'] != '')			$this->db->where_in('sm.audit_status', $requestdata['audit_status']);
		if (isset($requestdata['province']) && $requestdata['province'] != '')					$this->db->where('cl.province', $requestdata['province']);
		if (isset($requestdata['city']) && $requestdata['city'] != '')							$this->db->where('cl.city', $requestdata['city']);
		if (isset($requestdata['auditorid']) && $requestdata['auditorid'] != '')				$this->db->where('sm.auditorid', $requestdata['auditorid']);
		if (isset($requestdata['noaudit']))													$this->db->where('sm.auditorid !=', '');
		if (isset($requestdata['auditcomplete']))											$this->db->where('aas.auditcomplete', '1');
		if (isset($requestdata['user_id']) && $requestdata['user_id'] != '')					$this->db->where('sm.user_id', $requestdata['user_id']);
		if (isset($requestdata['id']) && $requestdata['id'] != '')								$this->db->where('sm.id', $requestdata['id']);
		if (isset($requestdata['auditstatus']) && count($requestdata['auditstatus']) > 0) {
			$this->db->where_in('sm.audit_status', $requestdata['auditstatus']);
			$this->db->where('sm.coc_status', '2');
			$this->db->where('sm.auditorid !=', '0');
		}

		if (isset($requestdata['auditstatusgraph']) && count($requestdata['auditstatusgraph']) > 0) {
			$this->db->where_in('sm.audit_status', $requestdata['auditstatusgraph']);
			// $this->db->where('sm.coc_status', '2');
			$this->db->where('sm.auditorid !=', '0');
		}
		if (isset($requestdata['coc_status']) && count($requestdata['coc_status']) > 0) {
			$this->db->group_start();
			$this->db->where_in('sm.coc_status', $requestdata['coc_status']);
			$this->db->or_where_in('sm.coc_orders_status', $requestdata['coc_status']);
			$this->db->group_end();
		}
		if (isset($requestdata['allocated_id'])) {
			$this->db->group_start();
			$this->db->where('sm.user_id', $requestdata['allocated_id']);
			// $this->db->or_where('sm.allocatedby', $requestdata['allocated_id']);
			$this->db->group_end();
		}

		if (isset($requestdata['comp_allocated_id'])) {
			$this->db->group_start();
			$this->db->where('sm.user_id', $requestdata['comp_allocated_id']);
			$this->db->or_where('sm.allocatedby', $requestdata['comp_allocated_id']);
			$this->db->group_end();
		}
		if (isset($requestdata['monthrange'])) {
			$monthArray 	=	explode('-', $requestdata['monthArray']);
			$this->db->where('YEAR(i.payment_date) = ' . $monthArray[0] . ' AND ' . 'MONTH(i.payment_date) = ' . $monthArray[1]);
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = $requestdata['search']['value'];

			if (isset($requestdata['page'])) {
				$page = $requestdata['page'];
				$this->db->group_start();
				if ($page == 'plumbercocstatement') {

					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c1.name', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(sm.allocation_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(cl.log_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('c3.name', $searchvalue, 'both');
					$this->db->or_like('cl.name', $searchvalue, 'both');
					$this->db->or_like('cl.address', $searchvalue, 'both');
					$this->db->or_like('cd1.company', $searchvalue, 'both');
					$this->db->or_like('rd.name', $searchvalue, 'both');
				} elseif ($page == 'plumberscocstatement') {
					/**new datatable for plumbers coc** 31/10/2023**/
					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c1.name', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(sm.allocation_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(cl.log_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('c3.name', $searchvalue, 'both');
					$this->db->or_like('cl.name', $searchvalue, 'both');
					$this->db->or_like('cl.address', $searchvalue, 'both');
					$this->db->or_like('cd1.company', $searchvalue, 'both');
					$this->db->or_like('rd.name', $searchvalue, 'both');
				} elseif ($page == 'admincocdetails') {
					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c3.name', $searchvalue, 'both');
					$this->db->or_like('c1.name', $searchvalue, 'both');
					$this->db->or_like('concat(ud.name, " ", ud.surname)', $searchvalue, 'both');
					$this->db->or_like('concat(rd.name, " ", rd.surname)', $searchvalue, 'both');
					$this->db->or_like('concat(ad.name, " ", ad.surname)', $searchvalue, 'both');
				} elseif ($page == 'auditorstatement') {
					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c1.name', $searchvalue, 'both');
					$this->db->or_like('concat(ud.name, " ", ud.surname)', $searchvalue, 'both');
					$this->db->or_like('ud.mobile_phone', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(sm.audit_allocation_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(ar1.refix_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(aas.refixcompletedate,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('s.name', $searchvalue, 'both');
					$this->db->or_like('cl.name', $searchvalue, 'both');
					$this->db->or_like('cl.contact_no', $searchvalue, 'both');
				} elseif ($page == 'plumberauditorstatement') {
					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c2.name', $searchvalue, 'both');
					$this->db->or_like('cl.name', $searchvalue, 'both');
					$this->db->or_like('cl.address', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(ar1.refix_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(aas.refixcompletedate,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(sm.audit_allocation_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('ad.name', $searchvalue, 'both');
				} elseif ($page == 'adminauditorstatement') {
					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c1.name', $searchvalue, 'both');
					$this->db->or_like('ad.name', $searchvalue, 'both');
					$this->db->or_like('ad.mobile_phone', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(sm.audit_allocation_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(ar1.refix_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(aas.refixcompletedate,"%d-%m-%Y")', $searchvalue, 'both');
				} elseif ($page == 'auditorprofile') {
					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(aas.audit_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('concat(ud.name, " ", ud.surname)', $searchvalue, 'both');
					$this->db->or_like('s.name', $searchvalue, 'both');
					$this->db->or_like('c.name', $searchvalue, 'both');
					$this->db->or_like('p.name', $searchvalue, 'both');
					$this->db->or_like('ar.incomplete_point', $searchvalue, 'both');
					$this->db->or_like('ar.complete_point', $searchvalue, 'both');
					$this->db->or_like('ar.cautionary_point', $searchvalue, 'both');
					$this->db->or_like('ar.noaudit_point', $searchvalue, 'both');
				} elseif (($page == 'plumbersdashboard')) {

					$this->db->like('sm.id', $searchvalue, 'both');
					$this->db->or_like('c1.name', $searchvalue, 'both');
					$this->db->or_like('DATE_FORMAT(sm.allocation_date,"%d-%m-%Y")', $searchvalue, 'both');
					// $this->db->or_like('DATE_FORMAT(cl.log_date,"%d-%m-%Y")', $searchvalue, 'both');
					$this->db->or_like('c3.name', $searchvalue, 'both');
					$this->db->or_like('cl.name', $searchvalue, 'both');
					// $this->db->or_like('cl.address', $searchvalue, 'both');
					// $this->db->or_like('cd1.company', $searchvalue, 'both');					
					// $this->db->or_like('rd.name', $searchvalue, 'both');		

				}
				$this->db->group_end();
			}
		}

		if (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '') {
			if (isset($requestdata['page'])) {
				$page = $requestdata['page'];
				if ($page == 'plumbercocstatement') {
					$column = ['sm.id', 'c1.name', 'sm.allocation_date', 'cl.log_date', 'c3.name', 'cl.name', 'cl.address', 'cd1.company', 'rd.name'];
					/* NEW DESGIN – PORKILI *//*add new  datatbale column 30/10/2023**/
				} elseif ($page == 'plumberscocstatement') {
					$column = ['sm.id', 'cl.name', 'sm.type', 'cl.address', 'sm.allocation_date', 'cl.log_date', 'c3.name',  'cd1.company', 'rd.name'];
				} elseif ($page == 'admincocdetails') {
					$column = ['sm.id', 'c3.name', 'c1.name', 'ud.name', 'rd.name', 'ad.name'];
				} elseif ($page == 'auditorstatement') {
					$column = ['sm.id', 'sm.audit_status', 'ud.name', 'ud.mobile_phone', 'sm.audit_allocation_date', 'ar1.refix_date', 'aas.refixcompletedate', 's.name', 'cl.name', 'cl.contact_no'];
				} elseif ($page == 'plumberauditorstatement') {
					$column = ['sm.id', 'c2.name', 'cl.name', 'cl.address', 'ar1.refix_date', 'aas.refixcompletedate', 'sm.audit_allocation_date', 'ad.name'];
				} elseif ($page == 'adminauditorstatement') {
					$column = ['sm.id', 'c1.name', 'ad.name', 'ad.mobile_phone', 'sm.audit_allocation_date', 'ar1.refix_date', 'aas.refixcompletedate'];
				} elseif ($page == 'auditorprofile') {
					$column = ['sm.id', 'aas.audit_date', 'ud.name', 's.name', 'c.name', 'p.name', 'ar.incomplete_point', 'ar.complete_point', 'ar.cautionary_point', 'ar.noaudit_point'];
				} elseif ($page == 'plumbersdashboard') {
					$column = ['sm.id', 'cl.name', 'sm.type', 'sm.allocation_date', 'cl.log_date', 'c3.name'];
				}

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}
		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		//[24-11-2026 perf] $this->db->group_by('sm.id');
		/* 24-11-2026 perf: a count with no joins has one row per sm.id already, so GROUP BY changes nothing,
		   but it makes count_all_results copy every stock_management row into a temp table (COUNT(*) FROM (SELECT sm.* ... GROUP BY sm.id)).
		   Skipped only for that case; every other call still groups as before. */
		$smonlycount = ($type == 'count' && empty($querydata) && !isset($requestdata['page'])
			&& !(isset($requestdata['search']['value']) && $requestdata['search']['value'] != '')
			&& !(isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != ''));
		if (!$smonlycount) $this->db->group_by('sm.id');


		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();
			$lastQuery = $this->db->last_query();

			// echo $lastQuery;die;

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		// echo $this->db->last_query();


		return $result;
	}

	/* [10-12-2026 perf] Admin > COC Statement > COC Details list (getCOCList kept for every other page).
	   Step 1 filters / sorts / pages stock_management alone (no joins, no GROUP BY), step 2 loads the
	   display columns for that page's ids only. Same filters and search columns as getCOCList page 'admincocdetails'. */
	public function getAdminCocDetailsList($type, $requestdata = [])
	{
		$this->db->select('sm.id');
		$this->db->from('stock_management sm');

		if (isset($requestdata['startrange']) && $requestdata['startrange'] != '')	$this->db->where('sm.id >=', $requestdata['startrange']);
		if (isset($requestdata['endrange']) && $requestdata['endrange'] != '')		$this->db->where('sm.id <=', $requestdata['endrange']);
		if (!empty($requestdata['coctype']) && is_array($requestdata['coctype']))		$this->db->where_in('sm.type', $requestdata['coctype']);

		/* allocation_date not wrapped in DATE() so an index can be used (same days as DATE(sm.allocation_date) >= / <=) */
		if (isset($requestdata['startdate']) && $requestdata['startdate'] != '')
			$this->db->where('sm.allocation_date >=', date('Y-m-d 00:00:00', strtotime($requestdata['startdate'])));
		if (isset($requestdata['enddate']) && $requestdata['enddate'] != '')
			$this->db->where('sm.allocation_date <', date('Y-m-d 00:00:00', strtotime($requestdata['enddate'] . ' +1 day')));

		/* Province / City: same coc_log row must match both (as the getCOCList join did) */
		$coclog = [];
		if (isset($requestdata['province']) && $requestdata['province'] != '')	$coclog[] = 'cl.province = ' . $this->db->escape($requestdata['province']);
		if (isset($requestdata['city']) && $requestdata['city'] != '')			$coclog[] = 'cl.city = ' . $this->db->escape($requestdata['city']);
		if (count($coclog) > 0)
			$this->db->where('EXISTS (SELECT 1 FROM coc_log cl WHERE cl.coc_id = sm.id AND ' . implode(' AND ', $coclog) . ')', null, false);

		if (!empty($requestdata['auditstatus']) && is_array($requestdata['auditstatus'])) {
			$this->db->where_in('sm.audit_status', $requestdata['auditstatus']);
			$this->db->where('sm.coc_status', '2');
			$this->db->where('sm.auditorid !=', '0');
		}

		if (!empty($requestdata['coc_status']) && is_array($requestdata['coc_status'])) {
			$this->db->group_start();
			$this->db->where_in('sm.coc_status', $requestdata['coc_status']);
			$this->db->or_where_in('sm.coc_orders_status', $requestdata['coc_status']);
			$this->db->group_end();
		}

		/* search: sm.id, coc type name, coc status name, plumber / reseller / auditor full name */
		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = $requestdata['search']['value'];
			$searchlike  = "LIKE '%" . $this->db->escape_like_str($searchvalue) . "%' ESCAPE '!'";

			/* custom is a small lookup table: resolve matching names to ids first so sm.type / sm.coc_status can be matched with IN */
			$typeids   = array_column($this->db->query("SELECT c_id FROM custom WHERE type = '3' AND name " . $searchlike)->result_array(), 'c_id');
			$statusids = array_column($this->db->query("SELECT c_id FROM custom WHERE type = '1' AND name " . $searchlike)->result_array(), 'c_id');

			$this->db->group_start();
			$this->db->like('sm.id', $searchvalue, 'both');
			if (count($typeids) > 0)	$this->db->or_where_in('sm.type', $typeids);
			if (count($statusids) > 0)	$this->db->or_where_in('sm.coc_status', array_map('strval', $statusids));
			$this->db->or_where('EXISTS (SELECT 1 FROM users_detail ud WHERE ud.user_id = sm.user_id AND CONCAT(ud.name, " ", ud.surname) ' . $searchlike . ')', null, false);
			$this->db->or_where('EXISTS (SELECT 1 FROM plumberallocate pa INNER JOIN users_detail rd ON rd.user_id = pa.resellersid WHERE pa.stockid = sm.id AND CONCAT(rd.name, " ", rd.surname) ' . $searchlike . ')', null, false);
			$this->db->or_where('EXISTS (SELECT 1 FROM users_detail ad WHERE ad.user_id = sm.auditorid AND CONCAT(ad.name, " ", ad.surname) ' . $searchlike . ')', null, false);
			$this->db->group_end();
		}

		if ($type == 'count') {
			return $this->db->count_all_results();
		}

		/* table columns: cocno, coctype, status, plumber, reseller, company, auditor (expiry / action not sortable) */
		$column = [
			'sm.id',
			'(SELECT c3.name FROM custom c3 WHERE c3.c_id = sm.type AND c3.type = "3" LIMIT 1)',
			'(SELECT c1.name FROM custom c1 WHERE CAST(c1.c_id AS CHAR) = sm.coc_status AND c1.type = "1" LIMIT 1)',
			'(SELECT ud.name FROM users_detail ud WHERE ud.user_id = sm.user_id LIMIT 1)',
			'(SELECT rd.name FROM plumberallocate pa INNER JOIN users_detail rd ON rd.user_id = pa.resellersid WHERE pa.stockid = sm.id LIMIT 1)',
			'(SELECT ud.company FROM users_detail ud WHERE ud.user_id = sm.user_id LIMIT 1)',
			'(SELECT ad.name FROM users_detail ad WHERE ad.user_id = sm.auditorid LIMIT 1)'
		];
		$firstcolumn = '';
		if (isset($requestdata['order']['0']['column']) && isset($column[$requestdata['order']['0']['column']])) {
			$firstcolumn = $column[$requestdata['order']['0']['column']];
			$dir 		 = (isset($requestdata['order']['0']['dir']) && strtolower($requestdata['order']['0']['dir']) == 'desc') ? 'DESC' : 'ASC';
			$this->db->order_by($firstcolumn, $dir, false);
		}
		/* tie-break so pages do not repeat / skip rows (not needed when already sorted by coc number) */
		if ($firstcolumn != 'sm.id')
			$this->db->order_by('sm.id', 'ASC');

		if (isset($requestdata['start']) && isset($requestdata['length']) && $requestdata['length'] > 0) {
			$this->db->limit((int) $requestdata['length'], (int) $requestdata['start']);
		}

		$ids = array_column($this->db->get()->result_array(), 'id');
		if (count($ids) == 0) return [];

		/* Step 2: only the columns the COC Details table shows, for this page's ids, kept in step 1 order */
		$this->db->select('
			sm.id, sm.type, sm.coc_status, sm.coc_orders_status, sm.allocation_date,
			u.type as u_type,
			concat(ud.name, " ", ud.surname) as u_name,
			ud.company as companys,
			concat(ad.name, " ", ad.surname) as auditorname,
			(SELECT concat(rd.name, " ", rd.surname) FROM plumberallocate pa INNER JOIN users_detail rd ON rd.user_id = pa.resellersid WHERE pa.stockid = sm.id LIMIT 1) as resellername
		', false);
		$this->db->from('stock_management sm');
		$this->db->join('users u', 'u.id=sm.user_id', 'left');
		$this->db->join('users_detail ud', 'ud.user_id=sm.user_id', 'left');
		$this->db->join('users_detail ad', 'ad.user_id=sm.auditorid', 'left');
		$this->db->where_in('sm.id', $ids);
		$this->db->group_by('sm.id');
		$this->db->order_by('FIELD(sm.id, ' . implode(',', array_map('intval', $ids)) . ')', '', false);

		return $this->db->get()->result_array();
	}

	public function COCcount($requestdata = [])
	{
		$query = $this->db->select('*')->from('coc_count')->where('user_id', $requestdata['user_id'])->get()->row_array();
		// 		$lastQuery = $this->db->last_query();

		// echo $lastQuery;die;
		// 		print_r($query);die;
		return $query;
	}
	public function getListPDF($type, $requestdata = [])
	{
		$select = ',t2.discount_percentage as discountpercentage,t2.discount_amount as discount';/* NEW CPD - 27/12/2022 */
		$query = $this->db->select('t1.*,t1.status,t1.created_at,
        	t2.inv_id as invoice_id, t2.total_due, t2.quantity, t2.cost_value,t2.delivery_cost, t2.total_due, t3.reg_no, t3.id, t3.name username, t3.surname surname, t3.company company, t3.company_name company_name, t3.vat_no vat_no,t3.vat_vendor, t3.email2, t3.home_phone, t3.file2, t4.address, t4.suburb, t4.city,t4.province,t4.postal_code, t5.id, t5.name as province,t6.id, t6.province_id, t6.name as city,t7.id, t7.province_id, t7.city_id, t7.name as suburb,t8.registration_no, t8.designation,ub.bank_name, ub.branch_code, ub.account_name, ub.account_no, ub.account_type, t9.type as usertype, t3.billing_email as billingemail, t3.billing_contact as billingcontact, t4.house' . $select);/* NEW CPD - 27/12/2022 */
		$this->db->select(
			'
			group_concat(concat_ws("@@@", t4.id, t4.suburb, t4.city,t4.province, t5.name, t6.name, t7.name, t4.house) separator "@-@") as areas'
		);

		$this->db->from('invoice t1');

		$this->db->join('coc_orders t2', 't2.inv_id = t1.inv_id', 'left');

		$this->db->join('users t9', 't9.id=t1.user_id', 'left');

		$this->db->join('users_detail t3', 't3.user_id = t1.user_id', 'left');

		$this->db->join('users_address t4', 't4.user_id = t1.user_id AND t4.type="3"', 'left');

		$this->db->join('users_plumber t8', 't8.user_id = t1.user_id', 'left');

		$this->db->join('province t5', 't5.id=t4.province', 'left');

		$this->db->join('city t6', 't6.id=t4.city', 'left');

		$this->db->join('suburb t7', 't7.id=t4.suburb', 'left');

		$this->db->join('users_bank ub', 'ub.user_id=t1.user_id', 'left');

		if (isset($requestdata['id'])) $this->db->where('t1.inv_id', $requestdata['id']);

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	public function getPermissions($type1)
	{
		$this->db->select('*');
		$this->db->from('settings_details');

		if ($type1 == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type1 == 'all') 		$result = $query->result_array();
			elseif ($type1 == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	public function getPermissions1($type2)
	{
		$this->db->select('st1.*, p1.id, p1.name');
		$this->db->select('group_concat(concat_ws("@@@", st1.province, p1.name) separator "@-@") as provincesettings');
		$this->db->from('settings_address st1', 'st1.type="2"');
		$this->db->join('province p1', 'p1.id = st1.province', 'left');

		if ($type2 == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type2 == 'all') 		$result = $query->result_array();
			elseif ($type2 == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	public function action($requestdata, $flag)
	{
		//$datetime		= 	date('Y-m-d H:i:s');

		if ($flag == 1) {
			$result 		= $this->db->insert('invoice', $requestdata);
			$inv_id 		= $this->db->insert_id();
			return $inv_id;
		} elseif ($flag == 2) {
			$result 		= $this->db->insert('coc_orders', $requestdata);
		} else {
			$coc_count 		= $this->db->select('count')->from('coc_count')->where('user_id', $requestdata['user_id'])->get()->row_array();
			$result 		= $this->db->update('coc_count', $requestdata, ['user_id' => $requestdata['user_id']]);

			$request_log['user_id'] 		= $requestdata['user_id'];
			$request_log['action']  		= 'count updated in COC log action';
			$request_log['previous_count'] 	= $coc_count['count'];
			$request_log['updated_count'] 	= $coc_count['count'] + 1;
			$request_log['up_down'] 		= '1';
			$this->db->insert('coc_count_log', $request_log);

			if ($result) {
				return '1';
			} else {
				return '0';
			}
		}
	}

	public function checkcocpermitted($userid)
	{
		$query = $this->db
			->select('coc_purchase_limit, coc_electronic')
			->from('users_plumber')
			->where('user_id', $userid)
			->get()
			->row_array();

		if ($query) {
			return $query;
		} else {
			return '0';
		}
	}

	public function actionCocLog($data)
	{
		$this->db->trans_begin();

		$userid			= 	$this->getUserID();
		$id 			= 	$data['id'];
		$datetime		= 	date('Y-m-d H:i:s');

		if (isset($data['coc_id']) && $id == '') {
			$checkcoc = $this->db->get_where('coc_log', ['coc_id' => $data['coc_id']])->row_array();
			if ($checkcoc) return true;
		}

		$custom_log = [
			'user_id' 			=> $userid,
			'coc_id' 			=> $data['coc_id'],
			'custom_statement' 	=> 'Log coc action started',
			'created_at' 		=> $datetime,
			'device_type' 		=> '1',
		];
		$this->db->insert('custom_log', $custom_log);

		$request		=	[
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];

		if (isset($data['coc_id'])) 				$request['coc_id'] 					= $data['coc_id'];
		if (isset($data['completion_date'])) 	$request['completion_date'] 		= date('Y-m-d', strtotime(str_replace('/', '-', $data['completion_date'])));
		if (isset($data['order_no'])) 			$request['order_no'] 				= $data['order_no'];
		if (isset($data['name'])) 				$request['name'] 					= $data['name'];
		if (isset($data['address'])) 			$request['address'] 				= $data['address'];
		if (isset($data['street'])) 				$request['street'] 					= $data['street'];
		if (isset($data['number'])) 				$request['number'] 					= $data['number'];
		if (isset($data['province'])) 			$request['province'] 				= $data['province'];
		if (isset($data['city'])) 				$request['city'] 					= $data['city'];
		if (isset($data['suburb'])) 				$request['suburb'] 					= $data['suburb'];
		if (isset($data['latitude']) && isset($data['longitude'])) {
			// An empty or out of range pin clears the stored location
			$validpin 				= is_numeric($data['latitude']) && is_numeric($data['longitude']) && abs($data['latitude']) <= 90 && abs($data['longitude']) <= 180;
			$request['latitude'] 	= $validpin ? $data['latitude'] : null;
			$request['longitude'] 	= $validpin ? $data['longitude'] : null;
		}
		if (isset($data['contact_no'])) 			$request['contact_no'] 				= $data['contact_no'];
		if (isset($data['alternate_no'])) 		$request['alternate_no'] 			= $data['alternate_no'];
		if (isset($data['email'])) 				$request['email'] 					= $data['email'];
		if (isset($data['installationtype'])) 	$request['installationtype'] 		= implode(',', $data['installationtype']);
		if (isset($data['specialisations'])) 	$request['specialisations'] 		= implode(',', $data['specialisations']);
		if (isset($data['installation_detail'])) $request['installation_detail'] 	= $data['installation_detail'];
		if (isset($data['file1'])) 				$request['file1'] 					= $data['file1'];
		if (isset($data['agreement'])) 			$request['agreement'] 				= $data['agreement'];
		if (isset($data['file1'])) 				$request['file1'] 					= $data['file1'];
		if (isset($data['company_details'])) 	$request['company_details'] 		= $data['company_details'];
		if (isset($data['ncnotice'])) 			$request['ncnotice'] 				= $data['ncnotice'];
		if (isset($data['ncemail'])) 			$request['ncemail'] 				= $data['ncemail'];
		if (isset($data['ncreason'])) 			$request['ncreason'] 				= $data['ncreason'];
		if (isset($data['submit']) && $data['submit'] == 'log') $request['log_date'] 	= date('Y-m-d H:i:s');

		if (isset($data['insurance_agencies'])) {
			$request['insurance_agencies'] 		= $data['insurance_agencies'];
			if (($data['insurance_agencies'] == 'not-applicable') || ($data['insurance_agencies'] == '0')) {
				$request['insurance_agencies'] 		= '0';
				$request['order_no'] 				= '';
			} elseif ($data['insurance_agencies'] == 'other') {
				$other_id 					= $data['other_ins_agencies_id'];
				$ins_request['name'] 		= $data['other_ins_agencies'];
				$ins_request['status'] 		= '3';
				$ins_request['created_at'] 	= $datetime;
				$ins_request['created_by'] 	= $userid;
				if ($other_id != '') {
					$this->db->update('insurance_agencies', $ins_request, ['id' => $other_id]);
					$request['insurance_agencies'] 	= $other_id;
				} else {
					$this->db->insert('insurance_agencies', $ins_request);
					$new_ins_id = $this->db->insert_id();
					$request['insurance_agencies'] 	= $new_ins_id;
				}
			}
		}


		$request['file2'] 					= (isset($data['file2'])) ? implode(',', $data['file2']) : '';

		if ($id == '') {
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;

			// rectify duplicate entries
			$cocData = $this->cocLogCheck('row', ['coc_id' => $data['coc_id']]);
			if ($cocData == '') {
				$this->db->insert('coc_log', $request);

				$custom_log2 = [
					'user_id' 			=> $userid,
					'coc_id' 			=> $data['coc_id'],
					'custom_statement' 	=> 'new select executed and inserted in log table',
					'created_at' 		=> $datetime,
					'device_type' 		=> '1',
				];
				$this->db->insert('custom_log', $custom_log2);
			} else {
				$this->db->update('coc_log', $request, ['id' => $cocData['id']]);
				$custom_log3 = [
					'user_id' 			=> $userid,
					'coc_id' 			=> $data['coc_id'],
					'custom_statement' 	=> 'new select executed and updated in log table',
					'created_at' 		=> $datetime,
					'device_type' 		=> '1',
				];
				$this->db->insert('custom_log', $custom_log3);
			}
			// $this->db->insert('coc_log', $request);
		} else {
			$this->db->update('coc_log', $request, ['id' => $id]);
		}

		if (isset($data['submit'])) {
			if ($data['submit'] == 'save') {
				$cocstatus = '5';
			} elseif ($data['submit'] == 'log') {
				$coc_count = $this->db->select('count')->from('coc_count')->where('user_id', $userid)->get()->row_array();

				$cocstatus = '2';
				$this->db->set('count', 'count + 1', FALSE);
				$this->db->where('user_id', $userid);
				$increase_count = $this->db->update('coc_count');

				$request_log['user_id'] 		= $userid;
				$request_log['action']  		= 'count updated in COC log action';
				$request_log['previous_count'] 	= $coc_count['count'];
				$request_log['updated_count'] 	= $coc_count['count'] + 1;
				$request_log['up_down'] 		= '1';
				$this->db->insert('coc_count_log', $request_log);
				// $checkreseller = $this->getCOCList('row', ['id'=>$data['coc_id']]);
				// if($checkreseller['resellersid'] != ''){
				// 	$this->db->set('count', 'count + 1',FALSE);
				// 	$this->db->where('user_id', $checkreseller['resellersid']);
				// 	$this->db->update('coc_count');
				// }

				$custom_log1 = [
					'user_id' 			=> $userid,
					'coc_id' 			=> $data['coc_id'],
					'custom_statement' 	=> 'Log coc action started and changed to status 2 in stock management',
					'created_at' 		=> $datetime,
					'device_type' 		=> '1',
				];
				$this->db->insert('custom_log', $custom_log1);
			}

			if (isset($cocstatus)) {

				$this->db->update('stock_management', ['coc_status' => $cocstatus], ['id' => $data['coc_id']]);

				$custom_log1 = [
					'user_id' 			=> $userid,
					'coc_id' 			=> $data['coc_id'],
					'custom_statement' 	=> 'Log coc action started and changed to status 2 in stock management',
					'created_at' 		=> $datetime,
					'device_type' 		=> '1',
				];
				$this->db->insert('custom_log', $custom_log1);
			}
		}

		/*** Start - 29/10/2022 ***/
		if (isset($data['submit']) && $data['submit'] == 'log') {
			/* 08/12/2022 */
			$field = (isset($data['installationtype'])) ? 'installationtype' : ((isset($data['specialisations'])) ? 'specialisations' : 'installationtype');

			$installation_type = (isset($data['installationtype'])) ? $data['installationtype'] : ((isset($data['specialisations'])) ? $data['specialisations'] : '');

			$request1['installation_type'] = '0';
			if ($installation_type != '') {
				if (in_array('4', $installation_type))
					$request1['installation_type'] = '4';
				elseif (in_array('8', $installation_type))
					$request1['installation_type'] = '8';
			}

			$this->db->select('c.id,c.coc_id,c.log_date,l.user_id');
			$this->db->from('coc_log as c');
			$this->db->join('custom_log as l', 'l.coc_id=c.coc_id');
			$this->db->where('l.user_id', $userid);
			$this->db->where('c.log_date !=', NULL);
			if ($installation_type != '') {
				if ((in_array('4', $installation_type)) || (in_array('8', $installation_type))) {
					$this->db->where('FIND_IN_SET("' . $request1['installation_type'] . '",c.' . $field . ')>0');
				}
			}
			$this->db->group_by('c.coc_id');
			$cocquery = $this->db->get();
			$cocresult = $cocquery->result_array();
			if (count($cocresult) == 1) {
				$request1 = [];
				if ($installation_type != '') {
					$request1['installation_type'] = '0';
					if ($installation_type != '') {
						if (in_array('4', $installation_type))
							$request1['installation_type'] = '4';
						elseif (in_array('8', $installation_type))
							$request1['installation_type'] = '8';
					}
					$request1['user_id']	= $userid;
					$request1['allocation']		= '1';
					$request1['created_at'] = date("Y-m-d H:i:s");
					$request1['type'] = '2';

					$this->db->select('*')->from('compulsory_audit_listing');
					$this->db->where('user_id', $request1['user_id']);
					if ($installation_type != '') {
						if ((in_array('4', $installation_type)) || (in_array('8', $installation_type))) {
							$this->db->where('(installation_type = "' . $request1['installation_type'] . '" OR installation_type = "0")');
						}
					}
					$this->db->where('status', '1');
					$query = $this->db->get();
					if ($query->num_rows() == 0) {
						$this->db->insert('compulsory_audit_listing', $request1);
					}
				}
			}
		}
		/*** End ***/
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	public function cocLogCheck($type, $data = [])
	{
		$this->db->select('cl.*');
		$this->db->from('coc_log as cl');

		if (isset($data['coc_id'])) 				$this->db->where('cl.coc_id', $data['coc_id']);

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	// Coc Details

	public function getCOcDetails($type, $requestdata = [])
	{
		$this->db->select('*');
		$this->db->from('coc_details');

		if (isset($requestdata['id']))		$this->db->where('id', $requestdata['id']);
		if (isset($requestdata['coc_id']))	$this->db->where('coc_id', $requestdata['coc_id']);

		$this->db->order_by('id', 'desc');

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	public function actionCocDetails($data)
	{
		// echo "<pre>";
		// echo "STEP 1 - Request Data\n";
		// print_r($data);
		// exit;
		$this->db->trans_begin();
		// echo "coc_model" . print_r($data);
		// die;
		$userid			= 	$this->getUserID();
		$datetime		= 	date('Y-m-d H:i:s');
		$cocid			=	$data['coc_id'];

		if (isset($data['revoked']) && !isset($data['recall'])) {
			$insert_data 	= 	[
				'coc_id' 	=> $cocid,
				'status'	=> '4',
				'user_id' 	=> isset($data['userid']) ? $data['userid'] : '',
				'cancelled' => '',
				'reallocated' => '',
				'action' 	=> 'COC revoked',
				'created_by' => $userid,
			];
			$this->db->insert('coc_action_log', $insert_data);
			$this->db->update('stock_management', ['coc_status' => '4', 'coc_orders_status' => null], ['id' => $cocid]);
			$this->db->delete('coc_cancel_log', ['coc_id' => $cocid]);
			$return = '1';
		} else {
			$recall			=	$data['recall'];

			$request		=	[
				'coc_id' 			=> $cocid,
				'recall' 			=> $recall,
				'reason' 			=> isset($data['reason']) && $recall == '2' ? $data['reason'] : '',
				'document' 			=> isset($data['document']) && $recall == '2' ? $data['document'] : '',
				'user_id' 			=> isset($data['userid']) && $recall == '3' ? $data['userid'] : '',
				'created_at' 		=> $datetime,
				'created_by' 		=> $userid,
				'updated_at' 		=> $datetime,
				'updated_by' 		=> $userid
			];

			$this->db->insert('coc_details', $request);

			$stock 			= $this->getCOCList('row', ['id' => $cocid]);
			$stockuserid 	= $stock['user_id'];
			// 			echo "<pre>";
			// echo "STEP 2 - Stock Details\n";
			// print_r($stock);
			// echo "\nStock User ID : ".$stockuserid;
			// exit;
			$coc_count 		= $this->db->select('count')->from('coc_count')->where('user_id', $stockuserid)->get()->row_array();
			// 			echo "<pre>";
			// echo "STEP 3 - COC Count\n";
			// print_r($coc_count);
			// exit;
			// print_r($recall);exit();
			if ($recall == '1') {
				$actions = 'COC Recalled';
				$this->db->set('count', 'count + 1', FALSE);
				$this->db->where('user_id', $stockuserid);
				$this->db->update('coc_count');

				$request_log['user_id'] = $stockuserid;
				$request_log['action']  = 'count updated in COC Recall action';
				$request_log['previous_count'] 	= $coc_count['count'];
				$request_log['updated_count'] 	= $coc_count['count'] + 1;
				$request_log['up_down'] 		= '1';
				$this->db->insert('coc_count_log', $request_log);

				$this->db->update('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'allocatedby' => null], ['id' => $cocid]);
				$this->db->delete('plumberallocate', ['stockid' => $cocid]);
				$return = '1';
			} elseif ($recall == '2') {
				// 				echo "<pre>";
				// echo "STEP 4 - Cancel Flow";
				// exit; 
				$actions = 'COC Cancelled';
				$getstock	= $this->db->get_where('stock_management', ['id' => $cocid])->row_array();
				// 				echo "<pre>";
				// echo "STEP 5 - Stock Management Record\n";
				// print_r($getstock);
				// exit;
				$auditorid 	= $getstock['auditorid'];

				// Update CoC Count table after CoC Cancel
				$stockcheck = $this->getCOCCount('row', ['user_id' => $stockuserid]);
				// 				echo "<pre>";
				// echo "STEP 6 - Stock Check\n";
				// print_r($stockcheck);
				// exit;
				if ($stockcheck['count'] > 0) {
					// 					echo "<pre>";
					// echo "STEP 7 - Inside Count > 0";
					// exit;
					$this->db->set('count', 'count + 1', FALSE);
					$this->db->where('user_id', $stockuserid);
					$this->db->update('coc_count');

					$request_log['user_id'] = $stockuserid;
					$request_log['action']  = 'count updated in COC Cancel action';
					$request_log['previous_count'] 	= $coc_count['count'];
					$request_log['updated_count'] 	= $coc_count['count'] + 1;
					$request_log['up_down'] 		= '1';
					$this->db->insert('coc_count_log', $request_log);

					$this->db->set('count', 'count - 1', FALSE);
					$this->db->where('user_id', $data['userid']);
					$this->db->update('coc_count');

					$request_log['user_id'] = $data['userid'];
					$request_log['action']  = 'count updated in COC Cancel action';
					$request_log['previous_count'] 	= $coc_count['count'];
					$request_log['updated_count'] 	= $coc_count['count'] - 1;
					$request_log['up_down'] 		= '2';
					$this->db->insert('coc_count_log', $request_log);
					// 					echo "<pre>";
					// echo "STEP 8\n";

					// echo "isset(cocstatus) : ";
					// var_dump(isset($cocstatus));

					// echo "<br><br>";

					// echo "cocstatus : ";
					// print_r(isset($cocstatus) ? $cocstatus : "NOT DEFINED");

					// echo "<br><br>";

					// echo "Current Stock Status : ";
					// print_r($getstock['coc_status']);

					// echo "<br><br>";

					// echo "Current Order Status : ";
					// print_r($getstock['coc_orders_status']);

					// exit;

					$this->db->update('stock_management', ['user_id' => $stockuserid, 'coc_orders_status' => '8'], ['id' => $cocid]);
					$this->db->delete('plumberallocate', ['stockid' => $cocid]);
					// 					echo "<pre>";
					// echo "STEP 9 - Update Array\n";

					// $array = [
					//     'user_id' => $stockuserid,
					//     'coc_status' => isset($cocstatus) ? $cocstatus : 'UNDEFINED',
					//     'coc_orders_status' => '8'
					// ];

					// print_r($array);

					// echo "<br><br>Current stock_management row:<br>";
					// print_r($getstock);

					// exit;

					//senthil code start
					//$this->db->update('stock_management', ['user_id' => null]);
					//senthil code end
				}

				if (isset($data['reason'])) {
					$this->db->set('user_id', NULL);
					$this->db->where('id', $cocid);
					$this->db->update('stock_management');
				}

				// if ($auditorid != '0') {
				if (!empty($auditorid) && $auditorid != '0') {
					$auditor = $this->db->get_where('users', ['id' => $auditorid])->row_array();

					$this->db->delete('auditor_statement', ['coc_id' => $cocid]);
					$this->db->delete('auditor_review', ['coc_id' => $cocid]);
					$this->db->delete('auditor_comment', ['coc_id' => $cocid]);
					$this->db->delete('diary', ['coc_id' => $cocid, 'auditor_id' => $auditorid]);

					$subject 	= 'Audit it coc cancellation';
					$body 		= 'Hi,<br>your coc number ' . $cocid . ' has been cancelled by admin';
					if (!empty($auditor) && !empty($auditor['email'])) {
						$this->sentMail($auditor['email'], $body, $subject);
					}
				}
				$logdata['coc_id'] 		= $cocid;
				$logdata['plumber_id'] 	= $stockuserid;
				$logdata['auditor_id']   = !empty($auditorid) ? $auditorid : '0';
				$logdata['coc_status'] 	= $getstock['coc_status'];
				$logdata['created_by'] 	= $userid;
				$logdata['created_at'] 	= $datetime;
				$this->db->insert('coc_cancel_log', $logdata);


				$this->db->update('stock_management', ['coc_status' => '7', 'coc_orders_status' => '7', 'auditorid' => null, 'audit_status' => null, 'audit_allocation_date' => null], ['id' => $cocid]);

				$testSubject = 'Staging Test - CoC Cancelled';
                $testBody = 'CoC ID <b>' . $cocid . '</b> has been cancelled successfully after the latest code changes.';
                $this->sentMail('giridharan@itflexians.com',  $testSubject , $testBody);

				$return = '2';
			} elseif ($recall == '3') {
				// return $data;
				$actions = 'COC Reallocated';
				if ($data['cocstatus'] == '5') {
					$cocstatus = '5';
				} else {
					$cocstatus = (isset($data['user_type']) && $data['user_type'] == '3') ? '4' : ((isset($data['user_type']) && $data['user_type'] == '4') ? '9' : '3');
					$reallocated 	= (isset($data['user_type']) && $data['user_type'] == '3') ? '1' : ((isset($data['user_type']) && $data['user_type'] == '4') ? '2' : '3');
				}
				if (isset($data['userid']) && $stockuserid != $data['userid']) {
					$stockcheck = $this->getCOCCount('row', ['user_id' => $data['userid']]);
					if ($stockcheck['count'] > 0) {
						$this->db->set('count', 'count + 1', FALSE);
						$this->db->where('user_id', $stockuserid);
						$this->db->update('coc_count');

						$request_log['user_id'] = $stockuserid;
						$request_log['action']  = 'count updated in COC Reallocate action';
						$request_log['previous_count'] 	= $coc_count['count'];
						$request_log['updated_count'] 	= $coc_count['count'] + 1;
						$request_log['up_down'] 		= '1';
						$this->db->insert('coc_count_log', $request_log);

						$this->db->set('count', 'count - 1', FALSE);
						$this->db->where('user_id', $data['userid']);
						$this->db->update('coc_count');

						$request_log['user_id'] = $data['userid'];
						$request_log['action']  = 'count updated in COC Reallocate action';
						$request_log['previous_count'] 	= $coc_count['count'];
						$request_log['updated_count'] 	= $coc_count['count'] - 1;
						$request_log['up_down'] 		= '2';
						$this->db->insert('coc_count_log', $request_log);

						$this->db->update('stock_management', ['user_id' => $data['userid'], 'coc_status' => $cocstatus, 'coc_orders_status' => '8'], ['id' => $cocid]);
						$this->db->delete('plumberallocate', ['stockid' => $cocid]);
						$return = '3';
					} else {
						$return = '4';
					}
				} else {
					$return = '5';
				}
			}
			$insert_data 	= 	[
				'coc_id' 		=> $cocid,
				'status'		=> $recall,
				'user_id' 		=> isset($data['userid']) ? $data['userid'] : '',
				'cancelled' 	=> isset($data['reason']) ? $data['reason'] : '',
				'reallocated' 	=> isset($reallocated) ? $reallocated : '',
				'action' 		=> $actions,
				'created_by'	=> $userid,
			];
			$this->db->insert('coc_action_log', $insert_data);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			if (isset($return)) return $return;
			else return true;
		}
	}

	public function allocate_plumber($data)
	{
		$this->db->trans_begin();
		// echo "coc_model".print_r($data);die;
		$userid			= 	$this->getUserID();
		$datetime		= 	date('Y-m-d H:i:s');
		$cocid			=	$data['coc_id'];
		$recall			=	$data['recall'];

		$request		=	[
			'coc_id' 			=> $cocid,
			'recall' 			=> $recall,
			'reason' 			=> isset($data['reason']) && $recall == '2' ? $data['reason'] : '',
			'document' 			=> isset($data['document']) && $recall == '2' ? $data['document'] : '',
			'user_id' 			=> isset($data['userid']) && $recall == '3' ? $data['userid'] : '',
			'created_at' 		=> $datetime,
			'created_by' 		=> $userid,
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];

		$this->db->insert('coc_details', $request);

		$stock 			= $this->getCOCList('row', ['id' => $cocid]);
		$stockuserid 	= $stock['user_id'];
		$coc_count 		= $this->db->select('count')->from('coc_count')->where('user_id', $stockuserid)->get()->row_array();
		// print_r($recall);exit();
		if ($recall == '3') {
			// return $data;
			$actions = 'COC Reallocated';
			if ($data['cocstatus'] == '5') {
				$cocstatus = '5';
			} else {
				$cocstatus = (isset($data['user_type']) && $data['user_type'] == '3') ? '4' : ((isset($data['user_type']) && $data['user_type'] == '4') ? '9' : '3');
				$reallocated 	= (isset($data['user_type']) && $data['user_type'] == '3') ? '1' : ((isset($data['user_type']) && $data['user_type'] == '4') ? '2' : '3');
			}
			if (isset($data['userid']) && $stockuserid != $data['userid']) {
				$stockcheck = $this->getCOCCount('row', ['user_id' => $data['userid']]);
				if ($stockcheck['count'] > 0) {
					$this->db->set('count', 'count + 1', FALSE);
					$this->db->where('user_id', $stockuserid);
					$this->db->update('coc_count');

					$request_log['user_id'] = $stockuserid;
					$request_log['action']  = 'count updated in COC Reallocate action';
					$request_log['previous_count'] 	= $coc_count['count'];
					$request_log['updated_count'] 	= $coc_count['count'] + 1;
					$request_log['up_down'] 		= '1';
					$this->db->insert('coc_count_log', $request_log);

					$this->db->set('count', 'count - 1', FALSE);
					$this->db->where('user_id', $data['userid']);
					$this->db->update('coc_count');

					$request_log['user_id'] = $data['userid'];
					$request_log['action']  = 'count updated in COC Reallocate action';
					$request_log['previous_count'] 	= $coc_count['count'];
					$request_log['updated_count'] 	= $coc_count['count'] - 1;
					$request_log['up_down'] 		= '2';
					$this->db->insert('coc_count_log', $request_log);
					if (isset($data['findarallot'])) {
						$this->db->update('stock_management', ['user_id' => $data['userid'], 'coc_status' => $cocstatus, 'coc_orders_status' => NULL], ['id' => $cocid]);
					} else {
						$this->db->update('stock_management', ['user_id' => $data['userid'], 'coc_status' => $cocstatus, 'coc_orders_status' => '8'], ['id' => $cocid]);
					}

					$this->db->delete('plumberallocate', ['stockid' => $cocid]);
					$return = '3';
				} else {
					$return = '4';
				}
			} else {
				$return = '5';
			}
		}
		$insert_data 	= 	[
			'coc_id' 		=> $cocid,
			'status'		=> $recall,
			'user_id' 		=> isset($data['userid']) ? $data['userid'] : '',
			'cancelled' 	=> isset($data['reason']) ? $data['reason'] : '',
			'reallocated' 	=> isset($reallocated) ? $reallocated : '',
			'action' 		=> $actions,
			'created_by'	=> $userid,
		];
		$this->db->insert('coc_action_log', $insert_data);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			if (isset($return)) return $return;
			else return true;
		}
	}

	// Coc Count

	public function getCOCCount($type, $requestdata = [])
	{
		$this->db->select('*');
		$this->db->from('coc_count');

		if (isset($requestdata['id']))		$this->db->where('id', $requestdata['id']);
		if (isset($requestdata['user_id']))	$this->db->where('user_id', $requestdata['user_id']);

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	public function actionCocCount($data)
	{
		$this->db->trans_begin();

		$userid			= 	$this->getUserID();
		$datetime		= 	date('Y-m-d H:i:s');

		$request		=	[
			'count' 			=> $data['count'],
			'user_id' 			=> $data['user_id'],
			'updated_at' 		=> $datetime,
			'updated_by' 		=> $userid
		];

		$count 		= $this->getCOCCount('count', ['user_id' => $data['user_id']]);

		if ($count == '0') {
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('coc_count', $request);

			$request_log['user_id'] = $data['user_id'];
			$request_log['action']  = 'count inserted by admin action';
			$request_log['previous_count'] 	= $count;
			$request_log['updated_count'] 	= $count + $data['count'];
			$request_log['up_down'] 		= '1';
			$this->db->insert('coc_count_log', $request_log);
		} else {
			$coc_count 	= $this->db->select('count')->from('coc_count')->where('user_id', $data['user_id'])->get()->row_array();
			$this->db->update('coc_count', $request, ['user_id' => $data['user_id']]);

			$request_log['user_id'] = $data['user_id'];
			$request_log['action']  = 'count updated by admin action';
			$request_log['previous_count'] 	= $coc_count['count'];
			$request_log['updated_count'] 	= $coc_count['count'] + $data['count'];
			$request_log['up_down'] 		= '1';
			$this->db->insert('coc_count_log', $request_log);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	// Cancel Coc


	public function cancelcoc($data)
	{
		$cocid = $data['coc_id'];

		$this->db->insert('auditor_cancellations', [
			'coc_id'          => $data['coc_id'],
			'auditor_id'      => $data['audit_id'],
			'cancel_reason_id' => $data['cancel_reason_id'],
			'cancelled_at'    => date('Y-m-d H:i:s'),
			'cancelled_by'    => $this->getUserID()
		]); //GD

		$this->db->delete('auditor_statement', ['coc_id' => $cocid]);
		$this->db->delete('auditor_review', ['coc_id' => $cocid]);
		// $this->db->update('stock_management', ['auditorid' => '0'], ['id' => $cocid]);
		$this->db->update('stock_management', ['auditorid' => '0', 'audit_status' => NULL], ['id' => $cocid]);

		return true;
	}

	// public function purchasecoc($result)
	// {		
	// 	$invoicecheck 	= 	$this->db->get_where('invoice', ['payment_id' => $result['pf_payment_id']])->row_array();
	// 	$settings 		= 	$this->Systemsettings_Model->getList('row');
	// 	$requestData 	= 	json_decode(stripslashes($result['custom_str1']), true);		

	// 	$userid 		=	$requestData['userid'];

	// 	$checkdata		= 	'0';

	// 	if($userid=='7146'){
	// 		$checkdata = '1';
	// 	}elseif(!$invoicecheck){
	// 		$checkdata = '1';
	// 	}

	// 	if($requestData['quantity'] > 100)
	// 		$this->CC_Model->sentMail('rani@itflexsolutions','Purchase COC - Step 1',json_encode($requestData));

	// 	if($checkdata=='1' && $result['payment_status']=='COMPLETE'){

	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rani@itflexsolutions','Purchase COC - Step 2',json_encode($requestData));

	// 		if ($requestData['coc_type'] == '1') {
	// 			$cocname = 'Electronic';
	// 		}elseif($requestData['coc_type'] == '2'){
	// 			$cocname = 'Paper-Based';
	// 		}


	// 		$requestData1['description'] 	= 	'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance';

	// 		$requestData1['user_id']		= 	$userid;
	// 		$requestData1['vat']			= 	$requestData['vat'];
	// 		$requestData1['delivery_type'] 	= 	$requestData['delivery_type'];
	// 		$requestData1['total_cost'] 	= 	$requestData['total_due'];
	// 		$requestData1['created_at']		= 	date('Y-m-d H:i:s');
	// 		$requestData1['inv_type']		= 	1;
	// 		$requestData1['coc_type']		= 	$requestData['coc_type'];
	// 		$requestData1['payment_id']		= 	$result['pf_payment_id'];
	// 		$requestData1['payfast_fee']	= 	$result['amount_fee']; /* 17/02/2023 */
	// 		$requestData1['payment_date']	= 	date('Y-m-d');
	// 		if($requestData['coc_type']=='1') $requestData1['order_status'] = '1';

	// 		/* NEW CPD - 27/12/2022 */
	// 		if($this->settings['cpd_mode']=='1')
	// 		{
	// 			//Discount Calculation
	// 			/*$actual_amount 		= $requestData['coc_type']+$requestData['delivery_type'];
	// 			$actual_amount 		= number_format($actual_amount, 2,".","");
	// 			$discount_percentage= $requestData['discount'];
	// 			$vat 				= $requestData['vat'];

	// 			$discount_amount=0;
	// 			if($discount_percentage > 0)
	// 				$discount_amount 	= (($actual_amount)*($discount_percentage/100));

	// 			$discount_amount 	= number_format($discount_amount, 2,".","");
	// 			$cur_actual_amount 	= $actual_amount - $discount_amount;
	// 			$vat_amount 		= (($cur_actual_amount)*($vat/100));
	// 			$vat_amount			= number_format($vat_amount, 2,".","");
	// 			$total_amount 		= $cur_actual_amount+$vat_amount;				

	// 			$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $discount_percentage;
	// 			$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $discount_amount;
	// 			$cpddata['vat'] = $cpddata1['vat'] 	= $vat_amount;
	// 			$cpddata['total_due'] = $cpddata1['total_cost'] = number_format($total_amount, 2,".","");*/

	// 			$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $requestData['discountpercentage'];
	// 			$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $requestData['discount'];
	// 		}

	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 3',json_encode($requestData));

	// 		$log = 'Invoice - '.json_encode($requestData1).PHP_EOL;
	// 		$this->db->insert('invoice',$requestData1);
	// 		$inv_id 		= $this->db->insert_id();

	// 		/* NEW CPD - 27/12/2022 */
	// 		if($this->settings['cpd_mode']=='1')
	// 			$cpdresult1 = $this->db->update('invoice', $cpddata1,['inv_id'=>$inv_id]);

	// 		$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '5', 'type' => '2']);

	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 4',json_encode($requestData));

	// 		$requestData2['description'] 	= 	'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance';
	// 		$requestData2['user_id']		= 	$userid;
	// 		$requestData2['created_by']		= 	$userid;
	// 		$requestData2['created_at']		= 	date('Y-m-d H:i:s');
	// 		$requestData2['updated_at']		=	$requestData2['created_at'];
	// 		$requestData2['status']			= 	'0';
	// 		$requestData2['inv_id']			= 	$inv_id;
	// 		$requestData2['coc_type']		= 	$requestData['coc_type'];
	// 		$requestData2['delivery_type'] 	= 	$requestData['delivery_type'];
	// 		$requestData2['cost_value']		= 	$requestData['cost_value'];
	// 		$requestData2['quantity']		= 	$requestData['quantity'];
	// 		$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
	// 		$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
	// 		$requestData2['vat']			= 	$requestData['vat'];
	// 		$requestData2['total_due']		= 	$requestData['total_due'];
	// 		$requestData2['payment_date']	= 	date('Y-m-d');

	// 		$log .= 'Order - '.json_encode($requestData2).PHP_EOL;

	// 		$this->db->insert('coc_orders',$requestData2);
	// 		$coc_order_id 	= $this->db->insert_id();


	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 5',json_encode($requestData));

	// 		/* NEW CPD - 27/12/2022 */
	// 		if($this->settings['cpd_mode']=='1')
	// 			$cpdresult2 = $this->db->update('coc_orders', $cpddata,['id'=>$coc_order_id]);


	// 		$coc_count = $this->db->select('count')->from('coc_count')->where('user_id', $userid)->get()->row_array();
	// 		$requestData0['count'] 			= 	$coc_count['count'] - $requestData['quantity'];
	// 		$requestData0['user_id']		= 	$userid;
	// 		$requestData0['created_by']		= 	$userid;
	// 		$requestData0['created_at']		= 	date('Y-m-d H:i:s');			
	// 		$log .= 'Coc Count - '.json_encode($requestData0).PHP_EOL;
	// 		$this->db->update('coc_count', $requestData0, ['user_id' => $userid]);

	// 		$request_log['user_id'] 		= $userid;
	// 		$request_log['action']  		= 'count updated in purchase COC action';
	// 		$request_log['previous_count'] 	= $coc_count['count'];
	// 		$request_log['updated_count'] 	= $requestData0['count'];
	// 		$request_log['up_down'] 		= '2';
	// 		$this->db->insert('coc_count_log',$request_log);


	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 6',json_encode($requestData));

	// 		// $insert_id 				= 	$this->db->select('id,inv_id')->from('coc_orders')->order_by('id','desc')->get()->row_array();
	// 		$insert_id = [
	// 			'id'     => $coc_order_id,
	// 			'inv_id' => $inv_id
	// 		];

	// 		$userdata1				= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);
	// 		$request['status'] 		= 	'1';

	// 		if ($insert_id) {

	// 			if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 7',json_encode($requestData));

	// 			$partialdescription = '';

	// 			if($requestData['coc_type']=='1'){

	// 				if($requestData['quantity'] > 100)
	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 8',json_encode($requestData));

	// 				$stocks = [];
	// 				$log .= 'Electronic COC'.PHP_EOL;

	// 				$cocrequestdata = [
	// 					'coc_status' 				=> '4',
	// 					'type' 						=> $requestData['coc_type'],
	// 					'coc_orders_status' 		=> null,
	// 					'user_id' 					=> $userid,
	// 					'inv_id' 					=> $inv_id
	// 				];

	// 				$stockmanagement = $this->db->get_where('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'type' => '1'])->result_array();

	// 				$checklastid 	= $this->db->order_by('id', 'desc')->get_where('stock_management')->row_array();
	// 				$stock_log_lastid = $this->db->order_by('id', 'desc')->get_where('stock_log')->row_array();

	// 				$log_data  		= [];
	// 				$diary  		= [];
	// 				$stock_count  	= count($stockmanagement);
	// 				$start_id 		= '';
	// 				$last_id 		= '';
	// 				$datetime		= date('Y-m-d H:i:s');


	// 				if ($stock_count > 0 && $stock_count >= $requestData['quantity']) {

	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','plumber Purchase COC - electronic','stock count > request count');

	// 					$update_start   = 0;
	// 					$update_end 	= $requestData['quantity'];

	// 					$total_stock_id = array_column($stockmanagement, 'id');
	// 					$ids = array_slice($total_stock_id, $update_start, $update_end);

	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage - ids list',json_encode($ids));

	// 					// $this->db->where_in('id', $ids);

	// 					$this->db->where_in('id', $ids);
	// 					$this->db->where('user_id', 0);
	// 					$this->db->where('coc_status', 1);
	// 					$this->db->where('coc_orders_status', '6');

	// 					$result1 = $this->db->update('stock_management', $cocrequestdata);

	// 					if (!$result1 || $this->db->affected_rows() != count($ids)) {

	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage','COC allocation conflict.');

	// 					}

	// 					if ($result1) {
	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage','stock updated in stockmanagement');

	// 					}



	// 					for ($i=0; $i < $update_end ; $i++){

	// 						$stocks[] 	= $stockmanagement[$i]['id'];
	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage - inside loop stocks list',json_encode($stocks));
	// 						$log .= $stockmanagement[$i]['id'].PHP_EOL;
	// 						$diary[]	= [
	// 										'admin_id' 	=> '1', 
	// 										'plumber_id'=> $userid, 
	// 										'coc_id' 	=> $stockmanagement[$i]['id'], 
	// 										'action' 	=> '6', 
	// 										'type' 		=> '1',
	// 										'datetime' 	=> $datetime
	// 									];

	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage - inside loop - diary entry',json_encode($diary));										
	// 					}

	// 					$log_data = [];


	// 				}elseif ($stock_count > 0 && $stock_count < $requestData['quantity']) {

	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic','request count > stock count : else part ');
	// 					$coc_count 		= $requestData['quantity'] - $stock_count;
	// 					$update_start   = 0;
	// 					$update_end 	= $stock_count;
	// 					$total_stock_id = array_column($stockmanagement, 'id');						
	// 					$ids = array_slice($total_stock_id, $update_start, $update_end);

	// 					$this->db->where_in('id', $ids);
	// 					$this->db->where('user_id', 0);
	// 					$this->db->where('coc_status', 1);
	// 					$this->db->where('coc_orders_status', '6');

	// 					$result1 = $this->db->update('stock_management', $cocrequestdata);

	// 					if (!$result1 || $this->db->affected_rows() != count($ids)) {

	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage','COC allocation conflict.');

	// 					}

	// 					if ($result1) {
	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage','stock updated in stockmanagement : else part');

	// 					}



	// 					if ($stock_log_lastid !='' && $checklastid['id'] < $stock_log_lastid['range_end']) {
	// 						$start_id 	= $stock_log_lastid['range_end']+1;
	// 						$last_id  	= $stock_log_lastid['range_end']+$coc_count;
	// 						$log_data 	= [
	// 										'user_id' 		=> $userid,
	// 										'stock' 		=> $requestData['quantity'],
	// 										'range_start' 	=> $start_id,
	// 										'range_end' 	=> $last_id,
	// 									];
	// 					}else{
	// 						$start_id  	= $checklastid['id']+1;
	// 						$last_id  	= $checklastid['id']+$coc_count;
	// 						$log_data 	= [
	// 										'user_id' 		=> $userid,
	// 										'stock' 		=> $requestData['quantity'],
	// 										'range_start' 	=> $start_id,
	// 										'range_end' 	=> $last_id,
	// 									];
	// 					}

	// 					$log_result = $this->db->insert('stock_log', $log_data);
	// 					$log_id 	= $this->db->insert_id();

	// 					if ($log_result) {
	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockupdate','stock updated in stock log');

	// 					}
	// 					for ($i=0; $i < $update_end ; $i++) { 
	// 						$stocks[] 	= $stockmanagement[$i]['id'];
	// 						$log .= $stockmanagement[$i]['id'].PHP_EOL;
	// 						$diary[]	= [
	// 										'admin_id' 	=> '1', 
	// 										'plumber_id'=> $userid, 
	// 										'coc_id' 	=> $stockmanagement[$i]['id'], 
	// 										'action' 	=> '6', 
	// 										'type' 		=> '1',
	// 										'datetime' 	=> $datetime
	// 									];
	// 					}


	// 				}else{

	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic','empty stock');
	// 					if ($stock_log_lastid !='' && $checklastid['id'] < $stock_log_lastid['range_end']) {
	// 						$start_id 	= $stock_log_lastid['range_end']+1;
	// 						$last_id  	= $stock_log_lastid['range_end']+$requestData['quantity'];
	// 						$log_data 	= [
	// 										'user_id' 		=> $userid,
	// 										'stock' 		=> $requestData['quantity'],
	// 										'range_start' 	=> $start_id,
	// 										'range_end' 	=> $last_id,
	// 									];
	// 					}else{
	// 						$start_id  	= $checklastid['id']+1;
	// 						$last_id  	= $checklastid['id']+$requestData['quantity'];
	// 						$log_data 	= [
	// 										'user_id' 		=> $userid,
	// 										'stock' 		=> $requestData['quantity'],
	// 										'range_start' 	=> $start_id,
	// 										'range_end' 	=> $last_id,
	// 									];
	// 					}

	// 					$log_result = $this->db->insert('stock_log', $log_data);
	// 					$log_id 	= $this->db->insert_id();
	// 					if ($log_result) {
	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockupdate','stock updated in stock log');

	// 					}

	// 				}

	// 				$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - before log data',json_encode($log_data));

	// 				if (!empty($log_data)){

	// 					for ($i=$start_id; $i <= $last_id ; $i++) { 

	// 						$cocrequestdata['id'] = $i;
	// 						$result1 = $this->db->insert('stock_management', $cocrequestdata);
	// 						$insertid = $this->db->insert_id();

	// 						if ($result1) {
	// 							$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage','stock inserted in stockmanagement');

	// 						}
	// 						$stocks[] 	= $insertid;
	// 						$log .= $insertid.PHP_EOL;
	// 						$diary[]	= [
	// 										'admin_id' 	=> '1', 
	// 										'plumber_id'=> $userid, 
	// 										'coc_id' 	=> $insertid, 
	// 										'action' 	=> '6', 
	// 										'type' 		=> '1',
	// 										'datetime' 	=> $datetime
	// 									];
	// 					}
	// 				}
	// 				$diary_update  	= $this->db->insert_batch('diary', $diary);

	// 				if ($diary_update) {
	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - diary comments',json_encode($requestData));
	// 				}else{
	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - diary comments','Error message - diary comments not updated');
	// 				}

	// 				// for($m=1;$m<=$requestData['quantity'];$m++){
	// 				// 	$stockmanagement = $this->db->get_where('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'type' => '1'])->row_array();
	// 				// 	$cocrequestdata = [
	// 				// 		'coc_status' 				=> '4',
	// 				// 		'type' 						=> $requestData['coc_type'],
	// 				// 		'coc_orders_status' 		=> null,
	// 				// 		'user_id' 					=> $userid,
	// 				// 		'inv_id' 					=> $inv_id
	// 				// 	];

	// 				// 	if($stockmanagement){
	// 				// 		if($requestData['quantity'] > 100)
	// 				// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 9',json_encode($requestData));
	// 				// 		$this->db->update('stock_management', $cocrequestdata, ['id' => $stockmanagement['id']]);
	// 				// 		$cocinsertid = $stockmanagement['id'];
	// 				// 		if ($this->db->affected_rows() < 1) {
	// 				// 		    $this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Stock not update',json_encode($requestData));
	// 				// 		}
	// 				// 	}else{
	// 				// 		if($requestData['quantity'] > 100)
	// 				// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 10',json_encode($requestData));
	// 				// 		$checklastid = $this->db->order_by('id', 'desc')->get('stock_management')->row_array();
	// 				// 		if($checklastid && $checklastid['id'] < $this->config->item('customstockno')) $cocrequestdata['id'] = $this->config->item('customstockno');
	// 				// 		$this->db->insert('stock_management', $cocrequestdata);
	// 				// 		$cocinsertid = $this->db->insert_id();
	// 				// 		if ($this->db->insert_id() == '') {
	// 				// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Stock not update',json_encode($requestData));
	// 				// 		} 
	// 				// 	}
	// 				// 	$stocks[] = $cocinsertid;
	// 				// 	$log .= $cocinsertid.PHP_EOL;
	// 				// 	$this->diaryactivity(['adminid' => '1', 'plumberid' => $userid, 'cocid' => $cocinsertid, 'action' => '6', 'type' => '1']);		
	// 				// }	
	// 				$partialdescription 		= $this->stockformat($stocks);
	// 				$request['admin_status']	= '1';
	// 				$request['description']		= 'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance '.$partialdescription;
	// 			}

	// 			if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('ramesh@itflexians.com','Purchase COC - Step 11',json_encode($requestData));

	// 			$inid 			= $coc_order_id;				
	// 			$result_order 	= $this->db->update('coc_orders', $request, ['id' => $inid,'user_id' => $userid ]);

	// 			if(isset($request['admin_status'])) unset($request['admin_status']);

	// 			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id,'user_id' => $userid]);

	// 			$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
	// 			$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id','desc')->get()->row_array();
	// 			$currency   = $this->config->item('currency');
	// 			$coc_type_id= ($requestData['coc_type']=='1') ? '14' : '13';
	// 			$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id',$coc_type_id)->get()->row_array();
	// 			$invoice_data['inv_id']		= $inv_id;
	// 			$invoice_data['description']= 'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance '.$partialdescription;
	// 			$invoice_data['quantity'] 	= $requestData['quantity'];
	// 			$invoice_data['cost_value'] = round($PDF_rate['amount'],2);
	// 			$invoice_data['total'] 		= $requestData['cost_value'];
	// 			$this->db->insert('invoice_line_items',$invoice_data);

	// 			if($requestData['coc_type']=='2'){
	// 				if ($requestData['delivery_type'] != '1' && $requestData['delivery_cost'] != 0 ) {
	// 					$invoice_data1['inv_id']		= $inv_id;
	// 					$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
	// 					$invoice_data1['type']			= '7';
	// 					$invoice_data1['quantity'] 		= '';
	// 					$invoice_data1['cost_value'] 	= $requestData['delivery_cost'];
	// 					$invoice_data1['total'] 		= $requestData['delivery_cost'];
	// 					$this->db->insert('invoice_line_items',$invoice_data1);
	// 				}

	// 			}

	// 			// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','invoice_data',json_encode($invoice_data));

	// 			$cocreport 	= $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['partialdescription' => $partialdescription,'mode' => $this->settings['cpd_mode'],'discount_text'=>'COC cost ']);/* NEW CPD - 27/12/2022 */				
	// 			$cocTypes 	= $orders['coc_type'];
	// 			$mail_date 	= date("d-m-Y", strtotime($orders['created_at']));

	// 			if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('ramesh@itflexians.com','Purchase COC - Step 12',json_encode($requestData));

	// 			$array1 = ['{Plumbers Name and Surname}','{date of purchase}', '{Number of COC}','{COC Type}'];		
	// 			$array2 = [$userdata1['name']." ".$userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];
	// 			$body 	= str_replace($array1, $array2, $template['email_body']);

	// 			if ($template['email_active'] == '1') {
	// 				$this->CC_Model->sentMail($userdata1['email'],$template['subject'],$body,$cocreport);

	// 				if($settings && $settings['otp']=='1'){
	// 					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '17', 'smsstatus' => '1']);

	// 					if($smsdata){
	// 						$sms = str_replace(['{number of COC}'], [$orders['quantity']], $smsdata['sms_body']);
	// 						$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
	// 					}
	// 				}
	// 			}
	// 		}

	// 		if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('ramesh@itflexians.com','Purchase COC - Step 13',json_encode($requestData));
	// 		$successfile = fopen("assets/payment/paymentsuccess.txt","a");
	// 		fwrite($successfile,$log);
	// 		fwrite($successfile,'Payment - '.json_encode($result).PHP_EOL);
	// 		fwrite($successfile,PHP_EOL);
	// 		fwrite($successfile,PHP_EOL);
	// 		fclose($successfile);
	// 	}else{
	// 		// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','failure',json_encode($result));
	// 		$failurefile = fopen("assets/payment/paymentfailure.txt","a");
	// 		fwrite($failurefile,json_encode($result). PHP_EOL);
	// 		fclose($failurefile);
	// 	}
	// 	// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','working',json_encode($result));
	// 	$currentDate = date("d-m-Y");
	// 	$filepath 	 = "assets/payment/payment_".$currentDate.".txt";
	// 	$directory = dirname($filePath);
	// 	if (!is_dir($directory)) {
	// 		mkdir($directory, 0777, true);
	// 	}
	// 	$file = fopen($filepath,"a");
	// 	fwrite($file,json_encode($result). PHP_EOL);
	// 	fclose($file);
	// }

	// public function purchasecoc($result)
	// {		
	// 	$invoicecheck 	= 	$this->db->get_where('invoice', ['payment_id' => $result['pf_payment_id']])->row_array();
	// 	$settings 		= 	$this->Systemsettings_Model->getList('row');
	// 	$requestData 	= 	json_decode(stripslashes($result['custom_str1']), true);		

	// 	$userid 		=	$requestData['userid'];

	// 	$checkdata		= 	'0';

	// 	if($userid=='7146'){
	// 		$checkdata = '1';
	// 	}elseif(!$invoicecheck){
	// 		$checkdata = '1';
	// 	}

	// 	if($requestData['quantity'] > 100)
	// 		$this->CC_Model->sentMail('rani@itflexsolutions','Purchase COC - Step 1',json_encode($requestData));

	// 	if($checkdata=='1' && $result['payment_status']=='COMPLETE'){

	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rani@itflexsolutions','Purchase COC - Step 2',json_encode($requestData));

	// 		if ($requestData['coc_type'] == '1') {
	// 			$cocname = 'Electronic';
	// 		}elseif($requestData['coc_type'] == '2'){
	// 			$cocname = 'Paper-Based';
	// 		}


	// 		$requestData1['description'] 	= 	'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance';

	// 		$requestData1['user_id']		= 	$userid;
	// 		$requestData1['vat']			= 	$requestData['vat'];
	// 		$requestData1['delivery_type'] 	= 	$requestData['delivery_type'];
	// 		$requestData1['total_cost'] 	= 	$requestData['total_due'];
	// 		$requestData1['created_at']		= 	date('Y-m-d H:i:s');
	// 		$requestData1['inv_type']		= 	1;
	// 		$requestData1['coc_type']		= 	$requestData['coc_type'];
	// 		$requestData1['payment_id']		= 	$result['pf_payment_id'];
	// 		$requestData1['payfast_fee']	= 	$result['amount_fee']; /* 17/02/2023 */
	// 		$requestData1['payment_date']	= 	date('Y-m-d');
	// 		if($requestData['coc_type']=='1') $requestData1['order_status'] = '1';

	// 		/* NEW CPD - 27/12/2022 */
	// 		if($this->settings['cpd_mode']=='1')
	// 		{
	// 			//Discount Calculation
	// 			/*$actual_amount 		= $requestData['coc_type']+$requestData['delivery_type'];
	// 			$actual_amount 		= number_format($actual_amount, 2,".","");
	// 			$discount_percentage= $requestData['discount'];
	// 			$vat 				= $requestData['vat'];

	// 			$discount_amount=0;
	// 			if($discount_percentage > 0)
	// 				$discount_amount 	= (($actual_amount)*($discount_percentage/100));

	// 			$discount_amount 	= number_format($discount_amount, 2,".","");
	// 			$cur_actual_amount 	= $actual_amount - $discount_amount;
	// 			$vat_amount 		= (($cur_actual_amount)*($vat/100));
	// 			$vat_amount			= number_format($vat_amount, 2,".","");
	// 			$total_amount 		= $cur_actual_amount+$vat_amount;				

	// 			$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $discount_percentage;
	// 			$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $discount_amount;
	// 			$cpddata['vat'] = $cpddata1['vat'] 	= $vat_amount;
	// 			$cpddata['total_due'] = $cpddata1['total_cost'] = number_format($total_amount, 2,".","");*/

	// 			$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $requestData['discountpercentage'];
	// 			$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $requestData['discount'];
	// 		}

	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 3',json_encode($requestData));

	// 		$log = 'Invoice - '.json_encode($requestData1).PHP_EOL;
	// 		$this->db->insert('invoice',$requestData1);
	// 		$inv_id 		= $this->db->insert_id();

	// 		/* NEW CPD - 27/12/2022 */
	// 		if($this->settings['cpd_mode']=='1')
	// 			$cpdresult1 = $this->db->update('invoice', $cpddata1,['inv_id'=>$inv_id]);

	// 		$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '5', 'type' => '2']);

	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 4',json_encode($requestData));

	// 		$requestData2['description'] 	= 	'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance';
	// 		$requestData2['user_id']		= 	$userid;
	// 		$requestData2['created_by']		= 	$userid;
	// 		$requestData2['created_at']		= 	date('Y-m-d H:i:s');
	// 		$requestData2['updated_at']		=	$requestData2['created_at'];
	// 		$requestData2['status']			= 	'0';
	// 		$requestData2['inv_id']			= 	$inv_id;
	// 		$requestData2['coc_type']		= 	$requestData['coc_type'];
	// 		$requestData2['delivery_type'] 	= 	$requestData['delivery_type'];
	// 		$requestData2['cost_value']		= 	$requestData['cost_value'];
	// 		$requestData2['quantity']		= 	$requestData['quantity'];
	// 		$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
	// 		$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
	// 		$requestData2['vat']			= 	$requestData['vat'];
	// 		$requestData2['total_due']		= 	$requestData['total_due'];
	// 		$requestData2['payment_date']	= 	date('Y-m-d');

	// 		$log .= 'Order - '.json_encode($requestData2).PHP_EOL;

	// 		$this->db->insert('coc_orders',$requestData2);
	// 		$coc_order_id 	= $this->db->insert_id();


	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 5',json_encode($requestData));

	// 		/* NEW CPD - 27/12/2022 */
	// 		if($this->settings['cpd_mode']=='1')
	// 			$cpdresult2 = $this->db->update('coc_orders', $cpddata,['id'=>$coc_order_id]);


	// 		$coc_count = $this->db->select('count')->from('coc_count')->where('user_id', $userid)->get()->row_array();
	// 		$requestData0['count'] 			= 	$coc_count['count'] - $requestData['quantity'];
	// 		$requestData0['user_id']		= 	$userid;
	// 		$requestData0['created_by']		= 	$userid;
	// 		$requestData0['created_at']		= 	date('Y-m-d H:i:s');			
	// 		$log .= 'Coc Count - '.json_encode($requestData0).PHP_EOL;
	// 		$this->db->update('coc_count', $requestData0, ['user_id' => $userid]);

	// 		$request_log['user_id'] 		= $userid;
	// 		$request_log['action']  		= 'count updated in purchase COC action';
	// 		$request_log['previous_count'] 	= $coc_count['count'];
	// 		$request_log['updated_count'] 	= $requestData0['count'];
	// 		$request_log['up_down'] 		= '2';
	// 		$this->db->insert('coc_count_log',$request_log);


	// 		if($requestData['quantity'] > 100)
	// 			$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 6',json_encode($requestData));

	// 		// $insert_id 				= 	$this->db->select('id,inv_id')->from('coc_orders')->order_by('id','desc')->get()->row_array();
	// 		$insert_id = [
	// 			'id'     => $coc_order_id,
	// 			'inv_id' => $inv_id
	// 		];

	// 		$userdata1				= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);
	// 		$request['status'] 		= 	'1';

	// 		if ($insert_id) {

	// 			if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 7',json_encode($requestData));

	// 			$partialdescription = '';

	// 			/* ================================================================
	// 			 *  ELECTRONIC COC ALLOCATION  (race-safe replacement)
	// 			 * ================================================================ */
	// 			if($requestData['coc_type']=='1'){

	// 				if($requestData['quantity'] > 100)
	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Purchase COC - Step 8',json_encode($requestData));

	// 				$stocks   = [];
	// 				$diary    = [];
	// 				$qty      = (int)$requestData['quantity'];
	// 				$datetime = date('Y-m-d H:i:s');
	// 				$log 	 .= 'Electronic COC'.PHP_EOL;

	// 				$cocrequestdata = [
	// 					'coc_status' 				=> '4',
	// 					'type' 						=> $requestData['coc_type'],
	// 					'coc_orders_status' 		=> null,
	// 					'user_id' 					=> $userid,
	// 					'inv_id' 					=> $inv_id
	// 				];

	// 				$this->db->trans_begin();

	// 				/* --- 1. Lock & claim free pre-generated stock -------*/

	// 				$lockSql = "SELECT id
	// 							  FROM stock_management
	// 							 WHERE user_id = 0
	// 							   AND coc_status = 1
	// 							   AND coc_orders_status = 6
	// 							   AND type = 1
	// 							 ORDER BY id ASC
	// 							 LIMIT ".$qty."
	// 							 FOR UPDATE"; // FOR UPDATE SKIP LOCKED ;On MySQL 5.7 drop "SKIP LOCKED".

	// 				$freeRows = $this->db->query($lockSql)->result_array();
	// 				$ids      = array_column($freeRows, 'id');

	// 				if(!empty($ids)){

	// 					$this->db->where_in('id', $ids);
	// 					$this->db->where('user_id', 0);
	// 					$this->db->where('coc_status', 1);
	// 					$this->db->where('coc_orders_status', '6');
	// 					$this->db->update('stock_management', $cocrequestdata);

	// 					if($this->db->affected_rows() != count($ids)){
	// 						$this->db->trans_rollback();
	// 						$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic - stockmanage','COC allocation conflict - rolled back.');
	// 						$ids = [];
	// 					}else{
	// 						foreach($ids as $sid){
	// 							$stocks[] = $sid;
	// 							$log 	.= $sid.PHP_EOL;
	// 							$diary[]  = [
	// 											'admin_id' 	=> '1',
	// 											'plumber_id'=> $userid,
	// 											'coc_id' 	=> $sid,
	// 											'action' 	=> '6',
	// 											'type' 		=> '1',
	// 											'datetime' 	=> $datetime
	// 										];
	// 						}
	// 					}
	// 				}

	// 				/* --- 2. Shortfall: payment already captured ------*/
	// 				$shortfall = $qty - count($stocks);
	// 				if($shortfall > 0){

	// 					$lastRow = $this->db->query("SELECT id FROM stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE")->row_array();
	// 					$nextId  = ((int) (isset($lastRow['id']) ? $lastRow['id'] : 0)) + 1;

	// 					$floor = (int) $this->config->item('customstockno');
	// 					if($floor && $nextId < $floor) $nextId = $floor;

	// 					$range_start = $nextId;

	// 					for($i=0; $i < $shortfall; $i++, $nextId++){
	// 						$row       = $cocrequestdata;
	// 						$row['id'] = $nextId;
	// 						unset($row['id']);
	// 						$this->db->insert('stock_management', $row);

	// 						$stocks[] = $nextId;
	// 						$log 	.= $nextId.PHP_EOL;
	// 						$diary[]  = [
	// 										'admin_id' 	=> '1',
	// 										'plumber_id'=> $userid,
	// 										'coc_id' 	=> $nextId,
	// 										'action' 	=> '6',
	// 										'type' 		=> '1',
	// 										'datetime' 	=> $datetime
	// 									];
	// 					}

	// 					$this->db->insert('stock_log', [
	// 						'user_id' 		=> $userid,
	// 						'stock' 		=> $shortfall,
	// 						'range_start' 	=> $range_start,
	// 						'range_end' 	=> $nextId - 1,
	// 					]);
	// 				}

	// 				if(!empty($diary))
	// 					$this->db->insert_batch('diary', $diary);

	// 				if($this->db->trans_status() === FALSE){
	// 					$this->db->trans_rollback();
	// 					$this->CC_Model->sentMail('rameshkumar@itflexians.com','Plumber Purchase COC - electronic','COC allocation FAILED - manual action needed');
	// 				}else{
	// 					$this->db->trans_commit();
	// 				}

	// 				$partialdescription 		= $this->stockformat($stocks);
	// 				$request['admin_status']	= '1';
	// 				$request['description']		= 'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance '.$partialdescription;
	// 			}
	// 			/* ================ END race-safe allocation ==================== */

	// 			if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('ramesh@itflexians.com','Purchase COC - Step 11',json_encode($requestData));

	// 			$inid 			= $coc_order_id;				
	// 			$result_order 	= $this->db->update('coc_orders', $request, ['id' => $inid,'user_id' => $userid ]);

	// 			if(isset($request['admin_status'])) unset($request['admin_status']);

	// 			$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id,'user_id' => $userid]);

	// 			$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
	// 			$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id','desc')->get()->row_array();
	// 			$currency   = $this->config->item('currency');
	// 			$coc_type_id= ($requestData['coc_type']=='1') ? '14' : '13';
	// 			$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id',$coc_type_id)->get()->row_array();
	// 			$invoice_data['inv_id']		= $inv_id;
	// 			$invoice_data['description']= 'Purchase of '.$requestData['quantity'].' '.$cocname.' Certificate(s) of Compliance '.$partialdescription;
	// 			$invoice_data['quantity'] 	= $requestData['quantity'];
	// 			$invoice_data['cost_value'] = round($PDF_rate['amount'],2);
	// 			$invoice_data['total'] 		= $requestData['cost_value'];
	// 			$this->db->insert('invoice_line_items',$invoice_data);

	// 			if($requestData['coc_type']=='2'){
	// 				if ($requestData['delivery_type'] != '1' && $requestData['delivery_cost'] != 0 ) {
	// 					$invoice_data1['inv_id']		= $inv_id;
	// 					$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
	// 					$invoice_data1['type']			= '7';
	// 					$invoice_data1['quantity'] 		= '';
	// 					$invoice_data1['cost_value'] 	= $requestData['delivery_cost'];
	// 					$invoice_data1['total'] 		= $requestData['delivery_cost'];
	// 					$this->db->insert('invoice_line_items',$invoice_data1);
	// 				}

	// 			}

	// 			// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','invoice_data',json_encode($invoice_data));

	// 			$cocreport 	= $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['partialdescription' => $partialdescription,'mode' => $this->settings['cpd_mode'],'discount_text'=>'COC cost ']);/* NEW CPD - 27/12/2022 */				
	// 			$cocTypes 	= $orders['coc_type'];
	// 			$mail_date 	= date("d-m-Y", strtotime($orders['created_at']));

	// 			if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('ramesh@itflexians.com','Purchase COC - Step 12',json_encode($requestData));

	// 			$array1 = ['{Plumbers Name and Surname}','{date of purchase}', '{Number of COC}','{COC Type}'];		
	// 			$array2 = [$userdata1['name']." ".$userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];
	// 			$body 	= str_replace($array1, $array2, $template['email_body']);

	// 			if ($template['email_active'] == '1') {
	// 				$this->CC_Model->sentMail($userdata1['email'],$template['subject'],$body,$cocreport);

	// 				if($settings && $settings['otp']=='1'){
	// 					$smsdata 	= $this->Communication_Model->getList('row', ['id' => '17', 'smsstatus' => '1']);

	// 					if($smsdata){
	// 						$sms = str_replace(['{number of COC}'], [$orders['quantity']], $smsdata['sms_body']);
	// 						$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
	// 					}
	// 				}
	// 			}
	// 		}

	// 		if($requestData['quantity'] > 100)
	// 				$this->CC_Model->sentMail('ramesh@itflexians.com','Purchase COC - Step 13',json_encode($requestData));
	// 		$successfile = fopen("assets/payment/paymentsuccess.txt","a");
	// 		fwrite($successfile,$log);
	// 		fwrite($successfile,'Payment - '.json_encode($result).PHP_EOL);
	// 		fwrite($successfile,PHP_EOL);
	// 		fwrite($successfile,PHP_EOL);
	// 		fclose($successfile);
	// 	}else{
	// 		// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','failure',json_encode($result));
	// 		$failurefile = fopen("assets/payment/paymentfailure.txt","a");
	// 		fwrite($failurefile,json_encode($result). PHP_EOL);
	// 		fclose($failurefile);
	// 	}
	// 	// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','working',json_encode($result));
	// 	$currentDate = date("d-m-Y");
	// 	$filepath 	 = "assets/payment/payment_".$currentDate.".txt";
	// 	$directory = dirname($filePath);
	// 	if (!is_dir($directory)) {
	// 		mkdir($directory, 0777, true);
	// 	}
	// 	$file = fopen($filepath,"a");
	// 	fwrite($file,json_encode($result). PHP_EOL);
	// 	fclose($file);
	// }

	public function purchasecoc($result)
	{
		$invoicecheck 	= 	$this->db->get_where('invoice', ['payment_id' => $result['pf_payment_id']])->row_array();
		$settings 		= 	$this->Systemsettings_Model->getList('row');
		$requestData 	= 	json_decode(stripslashes($result['custom_str1']), true);

		$userid 		=	$requestData['userid'];

		$checkdata		= 	'0';

		if ($userid == '7146') {
			$checkdata = '1';
		} elseif (!$invoicecheck) {
			$checkdata = '1';
		}

		if ($requestData['quantity'] > 100)
			$this->CC_Model->sentMail('rani@itflexsolutions', 'Purchase COC - Step 1', json_encode($requestData));

		if ($checkdata == '1' && $result['payment_status'] == 'COMPLETE') {

			if ($requestData['quantity'] > 100)
				$this->CC_Model->sentMail('rani@itflexsolutions', 'Purchase COC - Step 2', json_encode($requestData));

			if ($requestData['coc_type'] == '1') {
				$cocname = 'Electronic';
			} elseif ($requestData['coc_type'] == '2') {
				$cocname = 'Paper-Based';
			}


			$requestData1['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';

			$requestData1['user_id']		= 	$userid;
			$requestData1['vat']			= 	$requestData['vat'];
			$requestData1['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData1['total_cost'] 	= 	$requestData['total_due'];
			$requestData1['created_at']		= 	date('Y-m-d H:i:s');
			$requestData1['inv_type']		= 	1;
			$requestData1['coc_type']		= 	$requestData['coc_type'];
			$requestData1['payment_id']		= 	$result['pf_payment_id'];
			$requestData1['payfast_fee']	= 	$result['amount_fee']; /* 17/02/2023 */
			$requestData1['payment_date']	= 	date('Y-m-d');
			if ($requestData['coc_type'] == '1') $requestData1['order_status'] = '1';

			/* NEW CPD - 27/12/2022 */
			if ($this->settings['cpd_mode'] == '1') {
				//Discount Calculation
				/*$actual_amount 		= $requestData['coc_type']+$requestData['delivery_type'];
				$actual_amount 		= number_format($actual_amount, 2,".","");
				$discount_percentage= $requestData['discount'];
				$vat 				= $requestData['vat'];

				$discount_amount=0;
				if($discount_percentage > 0)
					$discount_amount 	= (($actual_amount)*($discount_percentage/100));

				$discount_amount 	= number_format($discount_amount, 2,".","");
				$cur_actual_amount 	= $actual_amount - $discount_amount;
				$vat_amount 		= (($cur_actual_amount)*($vat/100));
				$vat_amount			= number_format($vat_amount, 2,".","");
				$total_amount 		= $cur_actual_amount+$vat_amount;				

				$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $discount_percentage;
				$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $discount_amount;
				$cpddata['vat'] = $cpddata1['vat'] 	= $vat_amount;
				$cpddata['total_due'] = $cpddata1['total_cost'] = number_format($total_amount, 2,".","");*/

				$cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $requestData['discountpercentage'];
				$cpddata['discount_amount'] = $cpddata1['discount_amount'] 	= $requestData['discount'];
			}

			if ($requestData['quantity'] > 100)
				$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 3', json_encode($requestData));

			$log = 'Invoice - ' . json_encode($requestData1) . PHP_EOL;
			$this->db->insert('invoice', $requestData1);
			$inv_id 		= $this->db->insert_id();

			/* NEW CPD - 27/12/2022 */
			if ($this->settings['cpd_mode'] == '1')
				$cpdresult1 = $this->db->update('invoice', $cpddata1, ['inv_id' => $inv_id]);

			$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '5', 'type' => '2']);

			if ($requestData['quantity'] > 100)
				$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 4', json_encode($requestData));

			$requestData2['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData2['user_id']		= 	$userid;
			$requestData2['created_by']		= 	$userid;
			$requestData2['created_at']		= 	date('Y-m-d H:i:s');
			$requestData2['updated_at']		=	$requestData2['created_at'];
			$requestData2['status']			= 	'0';
			$requestData2['inv_id']			= 	$inv_id;
			$requestData2['coc_type']		= 	$requestData['coc_type'];
			$requestData2['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData2['cost_value']		= 	$requestData['cost_value'];
			$requestData2['quantity']		= 	$requestData['quantity'];
			$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
			$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
			$requestData2['vat']			= 	$requestData['vat'];
			$requestData2['total_due']		= 	$requestData['total_due'];
			$requestData2['payment_date']	= 	date('Y-m-d');

			$log .= 'Order - ' . json_encode($requestData2) . PHP_EOL;

			$this->db->insert('coc_orders', $requestData2);
			$coc_order_id 	= $this->db->insert_id();


			if ($requestData['quantity'] > 100)
				$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 5', json_encode($requestData));

			/* NEW CPD - 27/12/2022 */
			if ($this->settings['cpd_mode'] == '1')
				$cpdresult2 = $this->db->update('coc_orders', $cpddata, ['id' => $coc_order_id]);


			$coc_count = $this->db->select('count')->from('coc_count')->where('user_id', $userid)->get()->row_array();
			$requestData0['count'] 			= 	$coc_count['count'] - $requestData['quantity'];
			$requestData0['user_id']		= 	$userid;
			$requestData0['created_by']		= 	$userid;
			$requestData0['created_at']		= 	date('Y-m-d H:i:s');
			$log .= 'Coc Count - ' . json_encode($requestData0) . PHP_EOL;
			$this->db->update('coc_count', $requestData0, ['user_id' => $userid]);

			$request_log['user_id'] 		= $userid;
			$request_log['action']  		= 'count updated in purchase COC action';
			$request_log['previous_count'] 	= $coc_count['count'];
			$request_log['updated_count'] 	= $requestData0['count'];
			$request_log['up_down'] 		= '2';
			$this->db->insert('coc_count_log', $request_log);


			if ($requestData['quantity'] > 100)
				$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 6', json_encode($requestData));

			// $insert_id 				= 	$this->db->select('id,inv_id')->from('coc_orders')->order_by('id','desc')->get()->row_array();
			$insert_id = [
				'id'     => $coc_order_id,
				'inv_id' => $inv_id
			];

			$userdata1				= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);
			$request['status'] 		= 	'1';

			if ($insert_id) {

				if ($requestData['quantity'] > 100)
					$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 7', json_encode($requestData));

				$partialdescription = '';

				if ($requestData['coc_type'] == '1') {

					if ($requestData['quantity'] > 100)
						$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 8', json_encode($requestData));

					$stocks   = [];
					$diary    = [];
					$qty      = (int) $requestData['quantity'];
					$datetime = date('Y-m-d H:i:s');
					$log 	 .= 'Electronic COC' . PHP_EOL;

					$cocrequestdata = [
						'coc_status' 				=> '4',
						'type' 						=> $requestData['coc_type'],
						'coc_orders_status' 		=> null,
						'user_id' 					=> $userid,
						'inv_id' 					=> $inv_id
					];

					if ($qty > 0) {

						$this->db->trans_begin();

						$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 1', json_encode(['step' => 'Transaction Started', 'user' => $userid, 'invoice' => $inv_id, 'qty' => $qty], JSON_PRETTY_PRINT));

						try {

							/*  1. Lock & claim free pre-generated stock */
							$lockSql = "SELECT id
										  FROM stock_management
										 WHERE user_id = 0
										   AND coc_status = 1
										   AND coc_orders_status = 6
										   AND type = 1
										 ORDER BY id ASC
										 LIMIT " . $qty . "
										 FOR UPDATE";

							$freeRows = $this->db->query($lockSql)->result_array();
							$ids      = array_column($freeRows, 'id');

							$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 2', json_encode(['step' => 'Free Stock Retrieved', 'count' => count($ids), 'ids' => $ids], JSON_PRETTY_PRINT));

							if (!empty($ids)) {

								$this->db->where_in('id', $ids);
								$this->db->where('user_id', 0);
								$this->db->where('coc_status', 1);
								$this->db->where('coc_orders_status', '6');
								$this->db->update('stock_management', $cocrequestdata);

								$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 3', json_encode(['step' => 'Stock Updated', 'affected_rows' => $this->db->affected_rows()], JSON_PRETTY_PRINT));

								if ($this->db->affected_rows() != count($ids)) {
									throw new Exception('COC allocation conflict: claimed ' . $this->db->affected_rows() . ' of ' . count($ids) . ' locked rows.');
								}

								foreach ($ids as $sid) {
									$stocks[] = $sid;
									$log 	.= $sid . PHP_EOL;
									$diary[]  = [
										'admin_id' 	=> '1',
										'plumber_id' => $userid,
										'coc_id' 	=> $sid,
										'action' 	=> '6',
										'type' 		=> '1',
										'datetime' 	=> $datetime
									];
								}
							}

							/* --- 2. Shortfall: payment already captured -----------*/
							$shortfall = $qty - count($stocks);
							if ($shortfall > 0) {

								$lastRow = $this->db->query("SELECT id FROM stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE")->row_array();
								$nextId  = ((int) (isset($lastRow['id']) ? $lastRow['id'] : 0)) + 1;

								$floor = (int) $this->config->item('customstockno');
								if ($floor && $nextId < $floor) $nextId = $floor;

								$range_start = $nextId;

								for ($i = 0; $i < $shortfall; $i++, $nextId++) {
									$row       = $cocrequestdata;
									$row['id'] = $nextId;
									$this->db->insert('stock_management', $row);

									$stocks[] = $nextId;
									$log 	.= $nextId . PHP_EOL;
									$diary[]  = [
										'admin_id' 	=> '1',
										'plumber_id' => $userid,
										'coc_id' 	=> $nextId,
										'action' 	=> '6',
										'type' 		=> '1',
										'datetime' 	=> $datetime
									];
								}

								$this->db->insert('stock_log', [
									'user_id' 		=> $userid,
									'stock' 		=> $shortfall,
									'range_start' 	=> $range_start,
									'range_end' 	=> $nextId - 1,
								]);

								$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 4', json_encode(['step' => 'New Stock Generated', 'shortfall' => $shortfall, 'range_start' => $range_start, 'range_end' => $nextId - 1], JSON_PRETTY_PRINT));
							}

							if (!empty($diary))
								$this->db->insert_batch('diary', $diary);

							if ($this->db->trans_status() === FALSE) {
								throw new Exception('Transaction failed during COC allocation (deadlock or lock-wait timeout).');
							}

							$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - SUCCESS', json_encode(['step' => 'Ready to Commit', 'allocated_stock' => $stocks, 'status' => 'SUCCESS'], JSON_PRETTY_PRINT));

							$this->db->trans_commit();
						} catch (Exception $e) {

							// allocation since the plumber has already paid.
							$this->db->trans_rollback();
							$stocks = [];
							$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - FAILED', json_encode(['step' => 'Exception', 'user' => $userid, 'invoice' => $inv_id, 'qty' => $qty, 'allocated_stock' => $stocks, 'error' => $e->getMessage()], JSON_PRETTY_PRINT));
						}
					}

					$partialdescription 		= $this->stockformat($stocks);
					$request['admin_status']	= '1';
					$request['description']		= 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
				}

				if ($requestData['quantity'] > 100)
					$this->CC_Model->sentMail('ramesh@itflexians.com', 'Purchase COC - Step 11', json_encode($requestData));

				$inid 			= $coc_order_id;
				$result_order 	= $this->db->update('coc_orders', $request, ['id' => $inid, 'user_id' => $userid]);

				if (isset($request['admin_status'])) unset($request['admin_status']);

				$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

				$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
				$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id', 'desc')->get()->row_array();
				$currency   = $this->config->item('currency');
				$coc_type_id = ($requestData['coc_type'] == '1') ? '14' : '13';
				$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id', $coc_type_id)->get()->row_array();
				$invoice_data['inv_id']		= $inv_id;
				$invoice_data['description'] = 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
				$invoice_data['quantity'] 	= $requestData['quantity'];
				$invoice_data['cost_value'] = round($PDF_rate['amount'], 2);
				$invoice_data['total'] 		= $requestData['cost_value'];
				$this->db->insert('invoice_line_items', $invoice_data);

				if ($requestData['coc_type'] == '2') {
					if ($requestData['delivery_type'] != '1' && $requestData['delivery_cost'] != 0) {
						$invoice_data1['inv_id']		= $inv_id;
						$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
						$invoice_data1['type']			= '7';
						$invoice_data1['quantity'] 		= '';
						$invoice_data1['cost_value'] 	= $requestData['delivery_cost'];
						$invoice_data1['total'] 		= $requestData['delivery_cost'];
						$this->db->insert('invoice_line_items', $invoice_data1);
					}
				}

				// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','invoice_data',json_encode($invoice_data));

				$cocreport 	= $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['partialdescription' => $partialdescription, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'COC cost ']);/* NEW CPD - 27/12/2022 */
				$cocTypes 	= $orders['coc_type'];
				$mail_date 	= date("d-m-Y", strtotime($orders['created_at']));

				if ($requestData['quantity'] > 100)
					$this->CC_Model->sentMail('ramesh@itflexians.com', 'Purchase COC - Step 12', json_encode($requestData));

				$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];
				$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];
				$body 	= str_replace($array1, $array2, $template['email_body']);

				if ($template['email_active'] == '1') {
					$this->CC_Model->sentMail($userdata1['email'], $template['subject'], $body, $cocreport);

					if ($settings && $settings['otp'] == '1') {
						$smsdata 	= $this->Communication_Model->getList('row', ['id' => '17', 'smsstatus' => '1']);

						if ($smsdata) {
							$sms = str_replace(['{number of COC}'], [$orders['quantity']], $smsdata['sms_body']);
							$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
						}
					}
				}
			}

			if ($requestData['quantity'] > 100)
				$this->CC_Model->sentMail('ramesh@itflexians.com', 'Purchase COC - Step 13', json_encode($requestData));
			$successfile = fopen("assets/payment/paymentsuccess.txt", "a");
			fwrite($successfile, $log);
			fwrite($successfile, 'Payment - ' . json_encode($result) . PHP_EOL);
			fwrite($successfile, PHP_EOL);
			fwrite($successfile, PHP_EOL);
			fclose($successfile);
		} else {
			// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','failure',json_encode($result));
			$failurefile = fopen("assets/payment/paymentfailure.txt", "a");
			fwrite($failurefile, json_encode($result) . PHP_EOL);
			fclose($failurefile);
		}
		// $this->CC_Model->sentMail('azhaguthilip@itflexians.com','working',json_encode($result));
		$currentDate = date("d-m-Y");
		$filepath 	 = "assets/payment/payment_" . $currentDate . ".txt";
		$directory = dirname($filepath); // fixed: was $filePath (undefined) - notice on PHP 7.4, fatal on PHP 8
		if (!is_dir($directory)) {
			mkdir($directory, 0777, true);
		}
		$file = fopen($filepath, "a");
		fwrite($file, json_encode($result) . PHP_EOL);
		fclose($file);
	}


	public function purchasecocCompany($result)
	{
		$testfile = fopen("assets/payment/testdetails.txt", "a");
		fwrite($testfile, 'Payment - ' . json_encode($result) . PHP_EOL);
		fwrite($testfile, PHP_EOL);
		fclose($testfile);
		$invoicecheck 	= 	$this->db->get_where('invoice', ['payment_id' => $result['pf_payment_id']])->row_array();
		$settings 		= 	$this->Systemsettings_Model->getList('row');
		$requestData 	= 	json_decode(stripslashes($result['custom_str1']), true);

		$userid 		=	$requestData['userid'];

		$checkdata		= 	'0';

		if ($userid == '7146') {
			$checkdata = '1';
		} elseif (!$invoicecheck) {
			$checkdata = '1';
		}

		if ($checkdata == '1' && $result['payment_status'] == 'COMPLETE') {
			if ($requestData['coc_type'] == '1') {
				$cocname = 'Electronic';
			} elseif ($requestData['coc_type'] == '2') {
				$cocname = 'Paper-Based';
			}

			$requestData1['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData1['user_id']		= 	$userid;
			$requestData1['vat']			= 	$requestData['vat'];
			$requestData1['delivery_type'] 	= 	'0';
			$requestData1['total_cost'] 	= 	$requestData['total_due'];
			$requestData1['created_at']		= 	date('Y-m-d H:i:s');
			$requestData1['inv_type']		= 	1;
			$requestData1['coc_type']		= 	$requestData['coc_type'];
			$requestData1['payment_id']		= 	$result['pf_payment_id'];
			$requestData1['payfast_fee']	= 	$result['amount_fee']; /* 17/02/2023 */
			$requestData1['payment_date']	= 	date('Y-m-d');
			if ($requestData['coc_type'] == '1') $requestData1['order_status'] = '1';

			$log = 'Invoice - ' . json_encode($requestData1) . PHP_EOL;
			$this->db->insert('invoice', $requestData1);
			$inv_id 		= $this->db->insert_id();

			$this->CC_Model->diaryactivity(['companyid' => $userid, 'action' => '5', 'type' => '2']);

			$requestData2['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData2['user_id']		= 	$userid;
			$requestData2['created_by']		= 	$userid;
			$requestData2['created_at']		= 	date('Y-m-d H:i:s');
			$requestData2['updated_at']		=	$requestData2['created_at'];
			$requestData2['status']			= 	'0';
			$requestData2['inv_id']			= 	$inv_id;
			$requestData2['coc_type']		= 	$requestData['coc_type'];
			$requestData2['delivery_type'] 	= 	'0';
			$requestData2['cost_value']		= 	$requestData['cost_value'];
			$requestData2['quantity']		= 	$requestData['quantity'];
			// $requestData2['delivery_cost']	= 	0.00;
			$requestData2['delivery_cost']	= 	'0.00';
			$requestData2['vat']			= 	$requestData['vat'];
			$requestData2['total_due']		= 	$requestData['total_due'];
			$requestData2['payment_date']	= 	date('Y-m-d');

			$log .= 'Order - ' . json_encode($requestData2) . PHP_EOL;
			$this->db->insert('coc_orders', $requestData2);
			$coc_order_id 	= $this->db->insert_id();

			$requestData0['count'] 			= 	$requestData['permittedcoc'] - $requestData['quantity'];
			$requestData0['user_id']		= 	$userid;
			$requestData0['created_by']		= 	$userid;
			$requestData0['created_at']		= 	date('Y-m-d H:i:s');

			$log .= 'Coc Count - ' . json_encode($requestData0) . PHP_EOL;
			$this->db->update('coc_count', $requestData0, ['user_id' => $userid]);

			$request_log['user_id'] 		= $userid;
			$request_log['action']  		= 'count updated in company purchase COC action';
			$request_log['previous_count'] 	= $requestData['permittedcoc'];
			$request_log['updated_count'] 	= $requestData0['count'];
			$request_log['up_down'] 		= '2';
			$this->db->insert('coc_count_log', $request_log);

			$insert_id 				= 	$this->db->select('id,inv_id')->from('coc_orders')->order_by('id', 'desc')->get()->row_array();
			$userdata1				= 	$this->Company_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);
			$request['status'] 		= 	'1';

			if ($insert_id) {
				$partialdescription = '';

				if ($requestData['coc_type'] == '1') {
					$stocks = [];
					$log .= 'Electronic COC' . PHP_EOL;
					for ($m = 1; $m <= $requestData['quantity']; $m++) {
						$stockmanagement = $this->db->get_where('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'type' => '1'])->row_array();

						$cocrequestdata = [
							'coc_status' 				=> '9',
							'type' 						=> $requestData['coc_type'],
							'coc_orders_status' 		=> null,
							'user_id' 					=> $userid,
							'inv_id' 					=> $inv_id
						];

						if ($stockmanagement) {
							$this->db->update('stock_management', $cocrequestdata, ['id' => $stockmanagement['id']]);
							$cocinsertid = $stockmanagement['id'];
						} else {
							$checklastid = $this->db->order_by('id', 'desc')->get('stock_management')->row_array();
							if ($checklastid && $checklastid['id'] < $this->config->item('customstockno')) $cocrequestdata['id'] = $this->config->item('customstockno');

							$this->db->insert('stock_management', $cocrequestdata);
							$cocinsertid = $this->db->insert_id();
						}
						$stocks[] = $cocinsertid;
						$log .= $cocinsertid . PHP_EOL;
						$this->diaryactivity(['adminid' => '1', 'companyid' => $userid, 'cocid' => $cocinsertid, 'action' => '6', 'type' => '1']);
					}
					$partialdescription 		= $this->stockformat($stocks);
					$request['admin_status']	= '1';
					$request['description']		= 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
				}


				$inid 			= $coc_order_id;
				$result_order 	= $this->db->update('coc_orders', $request, ['id' => $inid, 'user_id' => $userid]);

				if (isset($request['admin_status'])) unset($request['admin_status']);

				$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

				$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
				$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id', 'desc')->get()->row_array();
				$currency   = $this->config->item('currency');

				$coc_type_id = ($requestData['coc_type'] == '1') ? '14' : '13';
				$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id', $coc_type_id)->get()->row_array();
				$invoice_data['inv_id']		= $inv_id;
				$invoice_data['description'] = 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
				$invoice_data['quantity'] 	= $requestData['quantity'];
				$invoice_data['cost_value'] = round($PDF_rate['amount'], 2);
				$invoice_data['total'] 		= $requestData['cost_value'];
				$this->db->insert('invoice_line_items', $invoice_data);
				if ($requestData['coc_type'] == '2') {
					$invoice_data1['inv_id']		= $inv_id;
					$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
					$invoice_data1['type']			= '7';
					$invoice_data1['quantity'] 		= '';
					$invoice_data1['cost_value'] 	= $requestData['delivery_cost'];
					$invoice_data1['total'] 		= $requestData['delivery_cost'];
					$this->db->insert('invoice_line_items', $invoice_data1);
				}

				$cocreport 	= $this->cocreport($inv_id, 'PDF Invoice Company COC', ['partialdescription' => $partialdescription]);
				$cocTypes 	= $orders['coc_type'];
				$mail_date 	= date("d-m-Y", strtotime($orders['created_at']));

				$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];
				$array2 = [$userdata1['company'], $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];
				$body 	= str_replace($array1, $array2, $template['email_body']);

				if ($template['email_active'] == '1') {
					$this->CC_Model->sentMail($userdata1['email'], $template['subject'], $body, $cocreport);

					if ($settings && $settings['otp'] == '1') {
						$smsdata 	= $this->Communication_Model->getList('row', ['id' => '17', 'smsstatus' => '1']);

						if ($smsdata) {
							$sms = str_replace(['{number of COC}'], [$orders['quantity']], $smsdata['sms_body']);
							$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
						}
					}
				}
			}

			$successfile = fopen("assets/payment/paymentsuccess.txt", "a");
			fwrite($successfile, $log);
			fwrite($successfile, 'Payment - ' . json_encode($result) . PHP_EOL);
			fwrite($successfile, PHP_EOL);
			fwrite($successfile, PHP_EOL);
			fclose($successfile);
		} else {
			$failurefile = fopen("assets/payment/paymentfailure.txt", "a");
			fwrite($failurefile, json_encode($result) . PHP_EOL);
			fclose($failurefile);
		}

		$currentDate = date("d-m-Y");
		$filepath 	 = "assets/payment/payment_" . $currentDate . ".txt";
		$directory = dirname($filePath);
		if (!is_dir($directory)) {
			mkdir($directory, 0777, true);
		}
		$file = fopen($filepath, "a");
		fwrite($file, json_encode($result) . PHP_EOL);
		fclose($file);
	}

	public function custompayments($result)
	{
		// $requestData 	= 	json_decode(stripslashes($result['custom_str1']), true);

		$data['requestData'] = 'ssss';
		$data['result'] = 'ssss';
		$this->db->insert('payments', $data);
	}

	public function SalesReport($data = [])
	{
		$monthArray 	=	explode('-', $data['monthArray']);

		$query = $this->db->query('Select sum(quantity) AS Sales FROM coc_orders AS C INNER JOIN invoice AS I ON C.inv_id = I.inv_id WHERE C.admin_status = "1" AND EXTRACT(MONTH from CURRENT_TIMESTAMP) - EXTRACT(MONTH from C.payment_date) < "6" AND (EXTRACT(YEAR from CURRENT_TIMESTAMP) = EXTRACT(YEAR from C.payment_date) OR EXTRACT(YEAR from CURRENT_TIMESTAMP) - 1 = EXTRACT(YEAR from C.payment_date)) AND MONTH(C.payment_date) = ' . $monthArray[1] . ' and C.coc_type="' . $data['coctype'] . '" AND C.payment_date >= DATE_SUB(NOW(),INTERVAL 6 MONTH)');
		$result = $query->row_array();
		return $result;
	}

	/**
	 * 23-11-2026 admin dashboard perf: the 12 SalesReport() calls in one query.
	 * Same conditions as SalesReport() without the month / coc_type filter, grouped by them instead.
	 * Returns [coc_type][month number] => Sales (string, as SalesReport returned it).
	 */
	public function SalesReportMonths()
	{
		$sixmonthdate = $this->db->escape(date('Y-m-d', strtotime('-6 months')));
		$query = $this->db->query('Select C.coc_type AS coc_type, MONTH(C.payment_date) AS month, sum(quantity) AS Sales FROM coc_orders AS C INNER JOIN invoice AS I ON C.inv_id = I.inv_id WHERE C.admin_status = "1" AND EXTRACT(MONTH from CURRENT_TIMESTAMP) - EXTRACT(MONTH from C.payment_date) < "6" AND (EXTRACT(YEAR from CURRENT_TIMESTAMP) = EXTRACT(YEAR from C.payment_date) OR EXTRACT(YEAR from CURRENT_TIMESTAMP) - 1 = EXTRACT(YEAR from C.payment_date)) AND C.coc_type IN ("1","2") AND C.payment_date >= '.$sixmonthdate.' GROUP BY C.coc_type, MONTH(C.payment_date)');

		$result = [];
		foreach ($query->result_array() as $row) $result[$row['coc_type']][(int) $row['month']] = $row['Sales'];

		return $result;
	}

	/* 23-11-2026 admin dashboard perf */
	public function getDashboardCocStats($startdate, $enddate)
	{
		$sd 	= $this->db->escape(date('Y-m-d', strtotime($startdate)));
		$ed 	= $this->db->escape(date('Y-m-d', strtotime($enddate)));
		$annual = "DATE(sm.allocation_date) >= " . $sd . " AND DATE(sm.allocation_date) <= " . $ed;

		$row = $this->db->query("
			SELECT
				COUNT(sm.id) AS totalcoc,
				SUM(CASE WHEN sm.type IN ('1') THEN 1 ELSE 0 END) AS totalelectroniccoc,
				SUM(CASE WHEN sm.type IN ('2') THEN 1 ELSE 0 END) AS totalpapercoc,
				SUM(CASE WHEN sm.coc_status IN ('2') THEN 1 ELSE 0 END) AS totallogged,
				SUM(CASE WHEN sm.coc_status IN ('3') THEN 1 ELSE 0 END) AS totalreseller,
				SUM(CASE WHEN sm.auditorid != '' THEN 1 ELSE 0 END) AS totalaudit,
				SUM(CASE WHEN sm.audit_status IN ('2') AND sm.auditorid != '0' THEN 1 ELSE 0 END) AS noauditbooked,
				SUM(CASE WHEN sm.audit_status IN ('6','7') AND sm.auditorid != '0' THEN 1 ELSE 0 END) AS inprogress,
				SUM(CASE WHEN sm.audit_status IN ('3','5') AND sm.auditorid != '0' THEN 1 ELSE 0 END) AS refixoutstanding,
				SUM(CASE WHEN " . $annual . " THEN 1 ELSE 0 END) AS totalcoc_annual,
				SUM(CASE WHEN sm.coc_status IN ('2') AND " . $annual . " THEN 1 ELSE 0 END) AS totallogged_annual,
				SUM(CASE WHEN sm.auditorid != '' AND " . $annual . " THEN 1 ELSE 0 END) AS totalaudit_annual
			FROM stock_management sm
		")->row_array();

		$result = [];
		foreach ((array) $row as $key => $value) $result[$key] = (int) $value;

		return $result;
	}

	public function purchasecocfnb($result)
	{

		$settings 		= $this->Systemsettings_Model->getList('row');
		$payload 		= json_decode(stripslashes($result), true);
		$merchantid 	= $payload['metadata']['2']['merchantOrderNumber'];
		$requestData 	= $this->fnbList('row', ['merchantid' => $merchantid]);
		$userid 		= $requestData['user_id'];

		if ($payload['responseCode'] == '000' && $payload['status'] == 'APPROVED: APPROVED') {
			if ($requestData['coc_type'] == '1') {
				$cocname = 'Electronic';
			} elseif ($requestData['coc_type'] == '2') {
				$cocname = 'Paper-Based';
			}

			$requestData1['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData1['user_id']		= 	$userid;
			$requestData1['vat']			= 	$requestData['vat'];
			$requestData1['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData1['total_cost'] 	= 	$requestData['total_due'];
			$requestData1['created_at']		= 	date('Y-m-d H:i:s');
			$requestData1['inv_type']		= 	1;
			$requestData1['coc_type']		= 	$requestData['coc_type'];
			$requestData1['payment_id']		= 	$merchantid;
			$requestData1['payment_date']	= 	date('Y-m-d');
			if ($requestData['coc_type'] == '1') $requestData1['order_status'] = '1';

			$log = 'Invoice - ' . json_encode($requestData1) . PHP_EOL;
			$this->db->insert('invoice', $requestData1);
			$inv_id 		= $this->db->insert_id();

			$this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '5', 'type' => '2']);

			$requestData2['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';
			$requestData2['user_id']		= 	$userid;
			$requestData2['created_by']		= 	$userid;
			$requestData2['created_at']		= 	date('Y-m-d H:i:s');
			$requestData2['updated_at']		=	$requestData2['created_at'];
			$requestData2['status']			= 	'0';
			$requestData2['inv_id']			= 	$inv_id;
			$requestData2['coc_type']		= 	$requestData['coc_type'];
			$requestData2['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData2['cost_value']		= 	$requestData['cost_value'];
			$requestData2['quantity']		= 	$requestData['quantity'];
			$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
			$requestData2['delivery_cost']	= 	$requestData['delivery_cost'];
			$requestData2['vat']			= 	$requestData['vat'];
			$requestData2['total_due']		= 	$requestData['total_due'];
			$requestData2['payment_date']	= 	date('Y-m-d');

			$log .= 'Order - ' . json_encode($requestData2) . PHP_EOL;
			$this->db->insert('coc_orders', $requestData2);
			$coc_order_id 	= $this->db->insert_id();

			$requestData0['count'] 			= 	$requestData['permittedcoc'] - $requestData['quantity'];
			$requestData0['user_id']		= 	$userid;
			$requestData0['created_by']		= 	$userid;
			$requestData0['created_at']		= 	date('Y-m-d H:i:s');

			$log .= 'Coc Count - ' . json_encode($requestData0) . PHP_EOL;
			$this->db->update('coc_count', $requestData0, ['user_id' => $userid]);

			$request_log['user_id'] 		= $userid;
			$request_log['action']  		= 'count updated in company purchase COC action';
			$request_log['previous_count'] 	= $requestData['permittedcoc'];
			$request_log['updated_count'] 	= $requestData0['count'];
			$request_log['up_down'] 		= '2';
			$this->db->insert('coc_count_log', $request_log);

			$insert_id 				= 	$this->db->select('id,inv_id')->from('coc_orders')->order_by('id', 'desc')->get()->row_array();
			$userdata1				= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);
			$request['status'] 		= 	'1';

			if ($insert_id) {
				$partialdescription = '';

				if ($requestData['coc_type'] == '1') {
					$stocks = [];
					$log .= 'Electronic COC' . PHP_EOL;
					for ($m = 1; $m <= $requestData['quantity']; $m++) {
						$stockmanagement = $this->db->get_where('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'type' => '1'])->row_array();

						$cocrequestdata = [
							'coc_status' 				=> '4',
							'type' 						=> $requestData['coc_type'],
							'coc_orders_status' 		=> null,
							'user_id' 					=> $userid,
							'inv_id' 					=> $inv_id
						];

						if ($stockmanagement) {
							$this->db->update('stock_management', $cocrequestdata, ['id' => $stockmanagement['id']]);
							$cocinsertid = $stockmanagement['id'];
						} else {
							$checklastid = $this->db->order_by('id', 'desc')->get('stock_management')->row_array();
							if ($checklastid && $checklastid['id'] < $this->config->item('customstockno')) $cocrequestdata['id'] = $this->config->item('customstockno');

							$this->db->insert('stock_management', $cocrequestdata);
							$cocinsertid = $this->db->insert_id();
						}
						$stocks[] = $cocinsertid;
						$log .= $cocinsertid . PHP_EOL;
						$this->diaryactivity(['adminid' => '1', 'plumberid' => $userid, 'cocid' => $cocinsertid, 'action' => '6', 'type' => '1']);
					}
					$partialdescription 		= $this->stockformat($stocks);
					$request['admin_status']	= '1';
					$request['description']		= 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
				}


				$inid 			= $coc_order_id;
				$result_order 	= $this->db->update('coc_orders', $request, ['id' => $inid, 'user_id' => $userid]);

				if (isset($request['admin_status'])) unset($request['admin_status']);

				$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $inv_id, 'user_id' => $userid]);

				$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
				$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id', 'desc')->get()->row_array();
				$currency   = $this->config->item('currency');
				$cocreport 	= $this->cocreport($inv_id, 'PDF Invoice Plumber COC', ['partialdescription' => $partialdescription]);
				$cocTypes 	= $orders['coc_type'];
				$mail_date 	= date("d-m-Y", strtotime($orders['created_at']));

				$array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}'];
				$array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $orders['quantity'], $this->config->item('coctype')[$cocTypes]];
				$body 	= str_replace($array1, $array2, $template['email_body']);

				if ($template['email_active'] == '1') {
					$this->CC_Model->sentMail($userdata1['email'], $template['subject'], $body, $cocreport);

					if ($settings && $settings['otp'] == '1') {
						$smsdata 	= $this->Communication_Model->getList('row', ['id' => '17', 'smsstatus' => '1']);

						if ($smsdata) {
							$sms = str_replace(['{number of COC}'], [$orders['quantity']], $smsdata['sms_body']);
							$this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
						}
					}
				}
			}

			$successfile = fopen("assets/payment/paymentsuccess.txt", "a");
			fwrite($successfile, $log);
			fwrite($successfile, 'Payment - ' . json_encode($result) . PHP_EOL);
			fwrite($successfile, PHP_EOL);
			fwrite($successfile, PHP_EOL);
			fclose($successfile);
		} else {
			$failurefile = fopen("assets/payment/paymentfailure.txt", "a");
			fwrite($failurefile, json_encode($result) . PHP_EOL);
			fclose($failurefile);
		}

		$file = fopen("assets/payment/payment.txt", "a");
		fwrite($file, json_encode($result) . PHP_EOL);
		fclose($file);
	}
}
