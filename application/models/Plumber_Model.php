<?php



class Plumber_Model extends CC_Model

{

	public function getList($type, $requestdata = [], $querydata = [])
	{

		$select = [];

		if (in_array('users', $querydata)) {

			$users 			= 	[

				'u.id',
				'u.email',
				'u.formstatus',
				'u.mailstatus',
				'u.expirydate',
				'u.type',
				'u.status',
				'u.old_expirydate',
				'u.created_at',
				'u.is_modified',
				'u.mobile_phone AS user_mobile'

			]; //,'u.password_raw'



			$select[] 		= 	implode(',', $users);
		}



		if (in_array('usersdetail', $querydata)) {

			$usersdetail 	= 	[

				'ud.id as usersdetailid',
				'ud.title',
				'ud.name',
				'ud.surname',
				'ud.dob',
				'ud.gender',
				'ud.company_name',
				'ud.billing_type',
				'ud.reg_no',
				'ud.vat_no',
				'ud.billing_email',
				'ud.billing_contact',
				'ud.contact_person',
				'ud.home_phone',
				'ud.mobile_phone',
				'ud.mobile_phone2',
				'ud.work_phone',
				'ud.email2',
				'ud.file1',
				'ud.file2',
				'ud.experience_proof',
				'ud.coc_purchase_limit',
				'ud.specialisations',
				'ud.status as plumberstatus',
				'ud.card_front as card_front',
				'ud.card_back as card_back'

			];



			$select[] 		= 	implode(',', $usersdetail);
		}



		if (in_array('usersplumber', $querydata)) {

			$usersplumber 	= 	[

				'up.id as usersplumberid',
				'up.racial',
				'up.nationality',
				'up.idcard',
				'up.homelanguage',
				'up.disability',
				'up.citizen',
				'up.registration_card',
				'up.delivery_card',
				'up.employment_details',
				'up.company_details',

				'up.registration_no',
				'up.registration_date',
				'up.designation',
				'up.qualification_year',
				'up.coc_electronic',
				'up.declared_at',
				'up.message',

				'up.application_received',
				'up.application_status',
				'up.approval_status',
				'up.reject_reason',
				'up.reject_reason_other',
				'up.suspension_reason',
				'up.lms_registration',
				'up.lms_status',
				'up.pirbonline_registration',
				'up.pirbonline_status',
				'up.pirbonline_regno',
				'up.pirbonline_comments',
				'up.findardb_id',
				'cpd_rewards_id',
				'cpd_rewards_point',
				'trade_certificate',
				'up.is_postal_same_as_physical',
				'up.is_billing_same_as_physical',
				// 'cs.cpd_score' // for new cpd_score
				'up.allow_psan',

			];/* NEW CPD - 24/12/2022 */



			$select[] 		= 	implode(',', $usersplumber);
		}



		if (in_array('usersskills', $querydata)) {

			$select[]		= 	'group_concat(IF(COALESCE(ups.id, "")="", "", concat_ws("@@@", COALESCE(ups.id, ""), COALESCE(ups.user_id, ""), COALESCE(ups.date, ""), COALESCE(ups.certificate, ""), COALESCE(ups.qualification, ""), COALESCE(ups.skills, ""), COALESCE(ups.training, ""), COALESCE(ups.attachment, ""), COALESCE(qr.name, ""))) separator "@-@") as skills';
		}



		if (in_array('company', $querydata)) {

			$userscompany	= 	[

				'c.company as companyname',

				'c.mobile_phone as companymobile',
				'c.work_phone as cwork_phone'

			];



			$select[] 		= 	implode(',', $userscompany);
		}



		// if (in_array('physicaladdress', $querydata)) {

		// 	$select[] 		= 	'concat_ws("@-@", ua1.id, ua1.user_id, ua1.address, ua1.suburb, ua1.city, ua1.province, ua1.postal_code, ua1.type)  as physicaladdress';
		// }

		if (in_array('physicaladdress', $querydata)) {

			$select[] = 'concat_ws("@-@", ua1.id, ua1.user_id, ua1.address, COALESCE(ua1.house, ""),ua1.suburb, ua1.city, ua1.province, ua1.postal_code, ua1.type) as physicaladdress';
		}



		// if (in_array('postaladdress', $querydata)) {

		// 	$select[]		= 	'concat_ws("@-@", ua2.id, ua2.user_id, ua2.address, ua2.suburb, ua2.city, ua2.province, ua2.postal_code, ua2.type)  as postaladdress';
		// }

		if (in_array('postaladdress', $querydata)) {

			$select[] = 'concat_ws("@-@", ua2.id, ua2.user_id, ua2.address, COALESCE(ua2.house, ""), ua2.suburb, ua2.city, ua2.province, ua2.postal_code, ua2.type) as postaladdress';
		}

		if (in_array('documentsletters', $querydata)) {

			$usersdocumentsletters	= 	[

				'dl.file as identitydocument',

				'dl.description'

			];



			$select[] 		= 	implode(',', $usersdocumentsletters);
		}



		// if (in_array('billingaddress', $querydata)) {

		// 	$select[]		= 	'concat_ws("@-@", ua3.id, ua3.user_id, ua3.address, ua3.suburb, ua3.city, ua3.province, ua3.postal_code, ua3.type)  as billingaddress';
		// }

		if (in_array('billingaddress', $querydata)) {

			$select[] = 'concat_ws("@-@", ua3.id, ua3.user_id, ua3.address, COALESCE(ua3.house, ""), ua3.suburb, ua3.city, ua3.province, ua3.postal_code, ua3.type) as billingaddress';
		}



		if (in_array('invoice', $querydata)) {

			$invoice 			= 	[

				'inv.inv_id',
				'inv.user_id',
				'inv.created_at'

			];



			$select[] 		= 	implode(',', $invoice);
		}

		if (in_array('limitation', $querydata)) {

			$limits 		= 	[
				'group_concat(ul.limitation SEPARATOR ", ") as limits'
			];

			$select[] 		= 	implode(',', $limits);
		}



		if (in_array('alllist', $querydata)) {

			$select 		= 	[];

			$limit_param	=  (in_array('limitation', $querydata)) ? ',group_concat(ul.limitation SEPARATOR ", ") as limits' : '';

			$alllist		= 	[

				'u.id',
				'u.email',
				'u.mailstatus',
				'u.mobile_phone AS user_mobile',
				'u.formstatus',
				'ud.name',
				'ud.surname',
				'ud.status as plumberstatus',
				'up.designation',
				'up.registration_no',
				'up.application_status',
				'IF(
									(`up`.`application_received` IS NULL OR `up`.`application_received` = \'0000-00-00\'),
									`u`.`created_at`,
									`up`.`application_received`
								) AS `application_received`,',
				'u.created_at' . $limit_param

			];

			$select[] 		= 	implode(',', $alllist);
		}
		$this->db->select(implode(',', $select));

		$this->db->from('users u');

		if (in_array('usersdetail', $querydata)) 		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

		if (in_array('physicaladdress', $querydata)) 	$this->db->join('users_address ua1', 'ua1.user_id=u.id and ua1.type="1"', 'left');

		if (in_array('postaladdress', $querydata)) 		$this->db->join('users_address ua2', 'ua2.user_id=u.id and ua2.type="2"', 'left');

		if (in_array('billingaddress', $querydata)) 		$this->db->join('users_address ua3', 'ua3.user_id=u.id and ua3.type="3"', 'left');

		if (in_array('usersplumber', $querydata)) {
			$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');
			/** created for new cpd score 11-12-2025 */
			// $this->db->join('plumber_cpd_score cs', 'cs.plumber_id = up.user_id', 'left');

		}
		if (in_array('usersskills', $querydata)) 		$this->db->join('users_plumber_skill ups', 'ups.user_id=u.id', 'left');

		if (in_array('usersskills', $querydata)) 		$this->db->join('qualificationroute qr', 'qr.id=ups.skills', 'left');

		if (in_array('company', $querydata)) 			$this->db->join('users_detail c', 'c.user_id=up.company_details', 'left');

		if (in_array('documentsletters', $querydata)) 	$this->db->join('documentsletters dl', 'dl.user_id=u.id', 'left');

		if (in_array('invoice', $querydata)) 	        $this->db->join('invoice inv', 'inv.user_id=u.id', 'left');

		if (in_array('limitation', $querydata)) 	        $this->db->join('users_disciplinary ul', 'ul.user_id=u.id and ul.status="1"', 'left');



		if ((isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') || (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '')) {

			if (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberlist') {

				$this->db->join('custom c1', 'c1.c_id=up.designation and c1.type="5"', 'left');

				$this->db->join('custom c2', 'c2.c_id=ud.status and c2.type="6"', 'left');
			}
		}



		if (isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);

		if (isset($requestdata['last_id'])) 		   	$this->db->where('u.id >', $requestdata['last_id']);

		if (isset($requestdata['type'])) 				$this->db->where('u.type', $requestdata['type']);

		if (isset($requestdata['formstatus']))			$this->db->where_in('u.formstatus', $requestdata['formstatus']);

		if (isset($requestdata['status']))				$this->db->where_in('u.status', $requestdata['status']);

		if (isset($requestdata['approvalstatus']))		$this->db->where_in('up.approval_status', $requestdata['approvalstatus']);

		if (isset($requestdata['plumberstatus']))		$this->db->where_in('ud.status', $requestdata['plumberstatus']);

		if (isset($requestdata['gender']))				$this->db->where_in('ud.gender', $requestdata['gender']);

		if (isset($requestdata['designation']))			$this->db->where_in('up.designation', $requestdata['designation']);

		if (isset($requestdata['racial']))				$this->db->where_in('up.racial', $requestdata['racial']);

		if (isset($requestdata['searchregno']))			$this->db->like('up.registration_no', $requestdata['searchregno']);

		if (isset($requestdata['regno']))				$this->db->where('up.registration_no', $requestdata['regno']);


		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			if (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberlist') {

				//$column = ['up.registration_no', 'ud.name', 'ud.surname', 'c1.name', 'u.email', 'c2.name'];
				$column = ['', 'TRIM(ud.name)',  'c1.name', 'u.email', 'c2.name', ''];

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			} elseif (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberrejectedlist') {

				$column = ['up.registration_date', 'ud.name', 'u.email'];

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			} elseif (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberpendinglist') {

				// $column = ['ud.name', 'ud.surname', 'up.designation','u.email','up.application_received','up.application_status','up.application_status','up.application_status','up.application_status'];
				$column = ['', 'ud.name', 'ud.surname', 'up.designation', 'u.email', 'application_received', 'up.application_status', 'up.application_status', 'up.application_status', 'ud.status'];
				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			} elseif (isset($requestdata['page']) && $requestdata['page'] == 'adminplumbernonsubmitlist') {

				//    $column = ['ud.name', 'ud.surname', 'u.email','u.mailstatus','u.formstatus'];
				$column = ['', 'u.email', 'u.mobile_phone', 'ud.name', 'ud.surname', 'u.mailstatus', 'u.formstatus', 'u.created_at'];

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}



		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];



			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];



				$this->db->group_start();

				if ($page == 'adminplumberlist') {

					$this->db->like('up.registration_no', $searchvalue);

					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('c1.name', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);

					$this->db->or_like('c2.name', $searchvalue);
				} elseif ($page == 'adminplumberrejectedlist') {

					$this->db->like('DATE_FORMAT(up.registration_date,"%d-%m-%Y")', $searchvalue, 'both');

					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);
				} elseif ($page == 'adminplumberpendinglist') {



					if (strtolower($searchvalue) == 'yes') {

						$this->db->where('FIND_IN_SET(2, up.application_status)');

						$this->db->or_where('FIND_IN_SET(4, up.application_status)');

						$this->db->or_where('FIND_IN_SET(9, up.application_status)');
					} elseif (strtolower($searchvalue) == 'no') {

						$this->db->where('NOT FIND_IN_SET(2, up.application_status)');

						$this->db->or_where('NOT FIND_IN_SET(4, up.application_status)');

						$this->db->or_where('NOT FIND_IN_SET(9, up.application_status)');
					}



					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('up.designation', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);

					$this->db->or_like('up.application_received', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);
				} elseif ($page == 'adminplumbernonsubmitlist') {



					if (strtolower($searchvalue) == 'yes') {

						$this->db->where('FIND_IN_SET(1, u.mailstatus)');

						$this->db->or_where('FIND_IN_SET(1, u.formstatus)');
					} elseif (strtolower($searchvalue) == 'no') {

						$this->db->where('NOT FIND_IN_SET(1, u.mailstatus)');

						$this->db->or_where('NOT FIND_IN_SET(1, u.formstatus)');
					}



					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);
				}

				$this->db->group_end();
			}
		}



		if (isset($requestdata['customsearch'])) {

			if ($requestdata['customsearch'] == 'listsearch1') {

				if (isset($requestdata['search_reg_no']) && $requestdata['search_reg_no'] != '') $this->db->like('up.registration_no', $requestdata['search_reg_no']);

				if (isset($requestdata['search_plumberstatus']) && $requestdata['search_plumberstatus'] != '') $this->db->like('ud.status', $requestdata['search_plumberstatus']);

				if (isset($requestdata['search_idcard']) && $requestdata['search_idcard'] != '') $this->db->like('up.idcard', $requestdata['search_idcard']);

				if (isset($requestdata['search_mobile_phone']) && $requestdata['search_mobile_phone'] != '') $this->db->like('ud.mobile_phone', $requestdata['search_mobile_phone']);

				if (isset($requestdata['search_dob']) && $requestdata['search_dob'] != '') $this->db->like('ud.dob', date('Y-m-d', strtotime($requestdata['search_dob'])));

				if (isset($requestdata['search_company_details']) && $requestdata['search_company_details'] != '') $this->db->like('up.company_details', $requestdata['search_company_details']);
			} elseif ($requestdata['customsearch'] == 'listsearch2') {

				if (isset($requestdata['name']) || $requestdata['surname'] != '') {

					$this->db->like('ud.name', $requestdata['name']);

					$this->db->or_like('ud.surname', $requestdata['surname']);
				}
			}
		}



		if (isset($requestdata['invoice'])) {

			$this->db->where_in('inv.inv_type', ['2', '3', '4']);

			$this->db->where('inv.status!=', '1');

			$this->db->order_by('inv.created_at desc');

			$this->db->limit('1');
		}



		if (isset($requestdata['nonsubmit'])) {

			$this->db->order_by('u.id desc');
		}



		if (!isset($requestdata['invoice'])) {

			$this->db->group_by('u.id');
		}

		if (isset($requestdata['limit'])) {

			$this->db->order_by('u.id', 'ASC');

			$this->db->limit($requestdata['limit']);
		}

		if (isset($requestdata['psc_month'])) {

			$this->db->where(
				"NOT EXISTS (
					SELECT 1
					FROM plumber_pss_certificates ppc
					WHERE ppc.plumber_id = u.id
					AND ppc.month = " . $this->db->escape($requestdata['psc_month']) . "
				)",
				null,
				false
			);
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

		

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}

		//t echo $this->db->last_query();exit;
		//mail('suresh@itflexsolutions.com','lastd query',$this->db->last_query());
		//print_r($this->db->last_query());die;


		return $result;
	}  

	public function getListnew($type, $requestdata = [], $querydata = [])
	{

		$select = [];


		if (in_array('users', $querydata)) {

			$users 			= 	[

				'u.id',
				'u.email',
				'u.formstatus',
				'u.mailstatus',
				'u.expirydate',
				'u.type',
				'u.status',
				'u.old_expirydate',
				'u.created_at',
				'u.is_modified',
				'u.mobile_phone AS user_mobile'

			]; //,'u.password_raw'



			$select[] 		= 	implode(',', $users);
		}



		if (in_array('usersdetail', $querydata)) {

			$usersdetail 	= 	[

				'ud.id as usersdetailid',
				'ud.title',
				'ud.name',
				'ud.surname',
				'ud.dob',
				'ud.gender',
				'ud.company_name',
				'ud.reg_no',
				'ud.vat_no',
				'ud.billing_email',
				'ud.billing_contact',
				'ud.contact_person',
				'ud.home_phone',
				'ud.mobile_phone',
				'ud.mobile_phone2',
				'ud.work_phone',
				'ud.email2',
				'ud.file1',
				'ud.file2',
				'ud.coc_purchase_limit',
				'ud.specialisations',
				'ud.status as plumberstatus',
				'ud.card_front as card_front',
				'ud.card_back as card_back'

			];



			$select[] 		= 	implode(',', $usersdetail);
		}



		if (in_array('usersplumber', $querydata)) {

			$usersplumber 	= 	[

				'up.id as usersplumberid',
				'up.racial',
				'up.nationality',

				'up.idcard',

				'up.homelanguage',
				'up.disability',
				'up.citizen',
				'up.registration_card',
				'up.delivery_card',
				'up.employment_details',
				'up.company_details',

				'up.registration_no',
				'up.registration_date',
				'up.designation',
				'up.qualification_year',
				'up.coc_electronic',
				'up.declared_at',
				'up.message',

				'up.application_received',
				'up.application_status',
				'up.approval_status',
				'up.reject_reason',
				'up.reject_reason_other',
				'up.suspension_reason',
				'up.lms_registration',
				'up.lms_status',
				'up.pirbonline_registration',
				'up.pirbonline_status',
				'up.pirbonline_regno',
				'up.pirbonline_comments',
				'up.findardb_id',
				'cpd_rewards_id',
				'cpd_rewards_point',
				'trade_certificate',
				'up.is_postal_same_as_physical',
				'up.is_billing_same_as_physical',
				// 'cs.cpd_score' // for new cpd_score

			];/* NEW CPD - 24/12/2022 */



			$select[] 		= 	implode(',', $usersplumber);
		}



		if (in_array('usersskills', $querydata)) {

			$select[]		= 	'group_concat(IF(COALESCE(ups.id, "")="", "", concat_ws("@@@", COALESCE(ups.id, ""), COALESCE(ups.user_id, ""), COALESCE(ups.date, ""), COALESCE(ups.certificate, ""), COALESCE(ups.qualification, ""), COALESCE(ups.skills, ""), COALESCE(ups.training, ""), COALESCE(ups.attachment, ""), COALESCE(qr.name, ""))) separator "@-@") as skills';
		}



		if (in_array('company', $querydata)) {

			$userscompany	= 	[

				'c.company as companyname',

				'c.mobile_phone as companymobile',
				'c.work_phone as cwork_phone'

			];



			$select[] 		= 	implode(',', $userscompany);
		}



		if (in_array('physicaladdress', $querydata)) {

			$select[] 		= 	'concat_ws("@-@", ua1.id, ua1.user_id, ua1.address, ua1.suburb, ua1.city, ua1.province, ua1.postal_code, ua1.type)  as physicaladdress';
		}



		if (in_array('postaladdress', $querydata)) {

			$select[]		= 	'concat_ws("@-@", ua2.id, ua2.user_id, ua2.address, ua2.suburb, ua2.city, ua2.province, ua2.postal_code, ua2.type)  as postaladdress';
		}

		if (in_array('documentsletters', $querydata)) {

			$usersdocumentsletters	= 	[

				'dl.file as identitydocument',

				'dl.description'

			];



			$select[] 		= 	implode(',', $usersdocumentsletters);
		}



		if (in_array('billingaddress', $querydata)) {

			$select[]		= 	'concat_ws("@-@", ua3.id, ua3.user_id, ua3.address, ua3.suburb, ua3.city, ua3.province, ua3.postal_code, ua3.type)  as billingaddress';
		}



		if (in_array('invoice', $querydata)) {

			$invoice 			= 	[

				'inv.inv_id',
				'inv.user_id',
				'inv.created_at'

			];



			$select[] 		= 	implode(',', $invoice);
		}

		if (in_array('limitation', $querydata)) {

			$limits 		= 	[
				'group_concat(ul.limitation SEPARATOR ", ") as limits'
			];

			$select[] 		= 	implode(',', $limits);
		}



		if (in_array('alllist', $querydata)) {

			$select 		= 	[];

			$limit_param	=  (in_array('limitation', $querydata)) ? ',group_concat(ul.limitation SEPARATOR ", ") as limits' : '';

			$alllist		= 	[

				'u.id',
				'u.email',
				'u.mailstatus',
				'u.mobile_phone AS user_mobile',
				'u.formstatus',
				'ud.name',
				'ud.surname',
				'ud.status as plumberstatus',
				'up.designation',
				'up.registration_no',
				'up.application_status',
				'IF(
									(`up`.`application_received` IS NULL OR `up`.`application_received` = \'0000-00-00\'),
									`u`.`created_at`,
									`up`.`application_received`
								) AS `application_received`,',
				'u.created_at' . $limit_param

			];

			$select[] 		= 	implode(',', $alllist);
		}
		$this->db->select(implode(',', $select));

		$this->db->from('users u');

		if (in_array('usersdetail', $querydata)) 		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

		if (in_array('physicaladdress', $querydata)) 	$this->db->join('users_address ua1', 'ua1.user_id=u.id and ua1.type="1"', 'left');

		if (in_array('postaladdress', $querydata)) 		$this->db->join('users_address ua2', 'ua2.user_id=u.id and ua2.type="2"', 'left');

		if (in_array('billingaddress', $querydata)) 		$this->db->join('users_address ua3', 'ua3.user_id=u.id and ua3.type="3"', 'left');

		if (in_array('usersplumber', $querydata)) {
			$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');
			/** created for new cpd score 11-12-2025 */
			$this->db->join('plumber_cpd_score cs', 'cs.plumber_id = up.user_id', 'left');
		}
		if (in_array('usersskills', $querydata)) 		$this->db->join('users_plumber_skill ups', 'ups.user_id=u.id', 'left');

		if (in_array('usersskills', $querydata)) 		$this->db->join('qualificationroute qr', 'qr.id=ups.skills', 'left');

		if (in_array('company', $querydata)) 			$this->db->join('users_detail c', 'c.user_id=up.company_details', 'left');

		if (in_array('documentsletters', $querydata)) 	$this->db->join('documentsletters dl', 'dl.user_id=u.id', 'left');

		if (in_array('invoice', $querydata)) 	        $this->db->join('invoice inv', 'inv.user_id=u.id', 'left');

		if (in_array('limitation', $querydata)) 	        $this->db->join('users_disciplinary ul', 'ul.user_id=u.id and ul.status="1"', 'left');



		if ((isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') || (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '')) {

			if (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberlist') {

				$this->db->join('custom c1', 'c1.c_id=up.designation and c1.type="5"', 'left');

				$this->db->join('custom c2', 'c2.c_id=ud.status and c2.type="6"', 'left');
			}
		}



		if (isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);

		if (isset($requestdata['type'])) 				$this->db->where('u.type', $requestdata['type']);

		if (isset($requestdata['formstatus']))			$this->db->where_in('u.formstatus', $requestdata['formstatus']);

		if (isset($requestdata['status']))				$this->db->where_in('u.status', $requestdata['status']);

		if (isset($requestdata['approvalstatus']))		$this->db->where_in('up.approval_status', $requestdata['approvalstatus']);

		if (isset($requestdata['plumberstatus']))		$this->db->where_in('ud.status', $requestdata['plumberstatus']);

		if (isset($requestdata['gender']))				$this->db->where_in('ud.gender', $requestdata['gender']);

		if (isset($requestdata['designation']))			$this->db->where_in('up.designation', $requestdata['designation']);

		if (isset($requestdata['racial']))				$this->db->where_in('up.racial', $requestdata['racial']);

		if (isset($requestdata['searchregno']))			$this->db->like('up.registration_no', $requestdata['searchregno']);

		if (isset($requestdata['regno']))				$this->db->where('up.registration_no', $requestdata['regno']);


		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			if (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberlist') {

				//$column = ['up.registration_no', 'ud.name', 'ud.surname', 'c1.name', 'u.email', 'c2.name'];
				$column = ['', 'TRIM(ud.name)',  'c1.name', 'u.email', 'c2.name', ''];

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			} elseif (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberrejectedlist') {

				$column = ['up.registration_date', 'ud.name', 'u.email'];

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			} elseif (isset($requestdata['page']) && $requestdata['page'] == 'adminplumberpendinglist') {

				// $column = ['ud.name', 'ud.surname', 'up.designation','u.email','up.application_received','up.application_status','up.application_status','up.application_status','up.application_status'];
				$column = ['', 'ud.name', 'ud.surname', 'up.designation', 'u.email', 'application_received', 'up.application_status', 'up.application_status', 'up.application_status', 'ud.status'];
				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			} elseif (isset($requestdata['page']) && $requestdata['page'] == 'adminplumbernonsubmitlist') {

				//    $column = ['ud.name', 'ud.surname', 'u.email','u.mailstatus','u.formstatus'];
				$column = ['', 'u.email', 'u.mobile_phone', 'ud.name', 'ud.surname', 'u.mailstatus', 'u.formstatus', 'u.created_at'];

				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
			}
		}



		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];



			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];



				$this->db->group_start();

				if ($page == 'adminplumberlist') {

					$this->db->like('up.registration_no', $searchvalue);

					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('c1.name', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);

					$this->db->or_like('c2.name', $searchvalue);
				} elseif ($page == 'adminplumberrejectedlist') {

					$this->db->like('DATE_FORMAT(up.registration_date,"%d-%m-%Y")', $searchvalue, 'both');

					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);
				} elseif ($page == 'adminplumberpendinglist') {



					if (strtolower($searchvalue) == 'yes') {

						$this->db->where('FIND_IN_SET(2, up.application_status)');

						$this->db->or_where('FIND_IN_SET(4, up.application_status)');

						$this->db->or_where('FIND_IN_SET(9, up.application_status)');
					} elseif (strtolower($searchvalue) == 'no') {

						$this->db->where('NOT FIND_IN_SET(2, up.application_status)');

						$this->db->or_where('NOT FIND_IN_SET(4, up.application_status)');

						$this->db->or_where('NOT FIND_IN_SET(9, up.application_status)');
					}



					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('up.designation', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);

					$this->db->or_like('up.application_received', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);

					$this->db->or_like('up.application_status', $searchvalue);
				} elseif ($page == 'adminplumbernonsubmitlist') {



					if (strtolower($searchvalue) == 'yes') {

						$this->db->where('FIND_IN_SET(1, u.mailstatus)');

						$this->db->or_where('FIND_IN_SET(1, u.formstatus)');
					} elseif (strtolower($searchvalue) == 'no') {

						$this->db->where('NOT FIND_IN_SET(1, u.mailstatus)');

						$this->db->or_where('NOT FIND_IN_SET(1, u.formstatus)');
					}



					$this->db->or_like('ud.name', $searchvalue);

					$this->db->or_like('ud.surname', $searchvalue);

					$this->db->or_like('u.email', $searchvalue);
				}

				$this->db->group_end();
			}
		}



		if (isset($requestdata['customsearch'])) {

			if ($requestdata['customsearch'] == 'listsearch1') {

				if (isset($requestdata['search_reg_no']) && $requestdata['search_reg_no'] != '') $this->db->like('up.registration_no', $requestdata['search_reg_no']);

				if (isset($requestdata['search_plumberstatus']) && $requestdata['search_plumberstatus'] != '') $this->db->like('ud.status', $requestdata['search_plumberstatus']);

				if (isset($requestdata['search_idcard']) && $requestdata['search_idcard'] != '') $this->db->like('up.idcard', $requestdata['search_idcard']);

				if (isset($requestdata['search_mobile_phone']) && $requestdata['search_mobile_phone'] != '') $this->db->like('ud.mobile_phone', $requestdata['search_mobile_phone']);

				if (isset($requestdata['search_dob']) && $requestdata['search_dob'] != '') $this->db->like('ud.dob', date('Y-m-d', strtotime($requestdata['search_dob'])));

				if (isset($requestdata['search_company_details']) && $requestdata['search_company_details'] != '') $this->db->like('up.company_details', $requestdata['search_company_details']);
			} elseif ($requestdata['customsearch'] == 'listsearch2') {

				if (isset($requestdata['name']) || $requestdata['surname'] != '') {

					$this->db->like('ud.name', $requestdata['name']);

					$this->db->or_like('ud.surname', $requestdata['surname']);
				}
			}
		}



		if (isset($requestdata['invoice'])) {

			$this->db->where_in('inv.inv_type', ['2', '3', '4']);

			$this->db->where('inv.status!=', '1');

			$this->db->order_by('inv.created_at desc');

			$this->db->limit('1');
		}



		if (isset($requestdata['nonsubmit'])) {

			$this->db->order_by('u.id desc');
		}



		if (!isset($requestdata['invoice'])) {

			$this->db->group_by('u.id');
		}

		// if(isset($requestdata['limit']) && isset($requestdata['offset'])){

		// 	$this->db->limit($requestdata['limit'], $requestdata['offset']);

		// }



		if ($type == 'count') {

			// $result = $this->db->count_all_results();
			$this->db->select('COUNT(DISTINCT u.id) AS numrows', false);
			$query  = $this->db->get();
			$result = $query->row_array()->numrows;
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}

		//t echo $this->db->last_query();exit;
		//mail('suresh@itflexsolutions.com','lastd query',$this->db->last_query());
		//print_r($this->db->last_query());die;


		return $result;
	}




	public function action($data)
	{

		// if (isset($data['user_id']) && $data['user_id'] == '160060') {
		// 	echo '<pre>';
		// 	print_r($data);
		// 	exit;
		// }

		//echo "data -";echo "<pre>";print_r($data);die;

		if (isset($data['mailstatus'])) 				$request1['mailstatus'] 				= $data['mailstatus'];

		if (isset($data['status'])) 				$request1['status'] 				= $data['status'];

		/* Comment For Facing issue with formstatus value - 02/08/2022*/

		/*if(isset($data['nonsubmitaction']) ){

			
		$userid		= 	$this->getUserID();

		$id			= 	$data['user_id'];

		$formstatus		= 	'1';

		$datetime	= 	date('Y-m-d H:i:s');		

		

		$update 	= 	$this->db->update('users',['formstatus' => $formstatus,'updated_at' => $datetime, 'updated_by' => $userid], ['id' => $id]);

		}*/



		if (isset($data['mailstatus']) && $data['mailstatus'] == '1') {

			$userid		= 	$this->getUserID();

			$id			= 	$data['id'];

			$mailstatus		= 	$data['mailstatus'];

			$datetime	= 	date('Y-m-d H:i:s');

			$this->db->trans_begin();

			$update 	= 	$this->db->update(

				'users',

				['mailstatus' => $mailstatus, 'updated_at' => $datetime, 'updated_by' => $userid],

				['id' => $id]

			);





			if (!$update || $this->db->trans_status() === FALSE) {

				$this->db->trans_rollback();

				return false;
			} else {

				$this->db->trans_commit();

				return true;
			}
		} elseif (isset($data['status']) && $data['status'] == '2') {

			$userid		= 	$this->getUserID();

			$id			= 	$data['id'];



			$users_detail = $this->Plumber_Model->getList('row', ['type' => '3', 'id' => $id], ['users', 'usersdetail']);

			$directory 	 		= dirname(__DIR__, 4);

			//$file =  $directory.'/web3/web/assets/uploads/plumber/'.$id;

			$path = $directory . '/web3/web/assets/uploads/plumber/' . $id . '/';

			if (file_exists($path)) {

				if ($users_detail['file1']) {

					$file1 = $path . $users_detail['file1'];

					if (file_exists($file1)) {

						unlink($file1);
					}
				}



				if ($users_detail['file2']) {

					$file2 = $path . $users_detail['file2'];

					if (file_exists($file2)) {

						unlink($file2);
					}
				}
			}

			$status = $request1['status'];

			$datetime	= 	date('Y-m-d H:i:s');

			$updateData = [
				'status' => $status,
				'updated_at' => $datetime,
				'updated_by' => $userid
			];

			if (isset($data['nonsubmit_delete']) && $data['nonsubmit_delete'] == '1' && isset($data['email'])) {
				$updateData['email'] = $data['email'];
			}

			$this->db->update(
				'users',
				$updateData,
				['id' => $id]
			);


			//$data  = $this->db->delete('users', ['id' => $id]);

			//$data2 = $this->db->delete('users_detail', ['user_id' => $id]);

			//$data3 = $this->db->delete('users_address', ['user_id' => $id]);

			//$data4 = $this->db->delete('users_plumber', ['user_id' => $id]);



			return false;
		}



		//senthil code end

		$this->db->trans_begin();





		$datetime				= 	date('Y-m-d H:i:s');

		$idarray				= 	[];



		if (isset($data['title'])) 				$request1['title'] 				= $data['title'];

		if (isset($data['name'])) 				$request1['name'] 				= $data['name'];

		if (isset($data['surname'])) 			$request1['surname'] 			= $data['surname'];

		if (isset($data['dob'])) 				$request1['dob'] 				= date('Y-m-d', strtotime($data['dob']));

		if (isset($data['gender'])) 				$request1['gender'] 			= $data['gender'];

		// if (isset($data['company_name'])) 		$request1['company_name'] 		= $data['company_name'];
		if (isset($data['billing_name'])) {
			$request1['company_name'] = $data['billing_name'];
		} elseif (isset($data['company_name'])) {
			$request1['company_name'] = $data['company_name'];
		}

		if (isset($data['billing_type'])) 		$request1['billing_type'] 		= $data['billing_type'];

		if (isset($data['reg_no'])) 				$request1['reg_no'] 			= $data['reg_no'];

		if (isset($data['vat_no'])) 				$request1['vat_no'] 			= $data['vat_no'];

		if (isset($data['billing_email'])) 		$request1['billing_email'] 		= $data['billing_email'];

		if (isset($data['plumberstatus'])) 		$request1['status'] 		= $data['plumberstatus'];

		if (isset($data['billing_contact'])) 	$request1['billing_contact'] 	= $data['billing_contact'];

		if (isset($data['home_phone'])) 			$request1['home_phone'] 		= $data['home_phone'];

		if (isset($data['mobile_phone'])) 		$request1['mobile_phone'] 		= $data['mobile_phone'];

		if (isset($data['work_phone'])) 			$request1['work_phone'] 		= $data['work_phone'];

		if (isset($data['image1'])) 				$request1['file1'] 				= $data['image1'];

		if (isset($data['image2'])) 				$request1['file2'] 				= $data['image2'];

		if (isset($data['experience_proof'])) 	$request1['experience_proof'] 	= $data['experience_proof'];

		if (isset($data['mobile_phone2'])) 		$request1['mobile_phone2'] 		= $data['mobile_phone2'];

		if (isset($data['email2'])) 				$request1['email2'] 			= $data['email2'];

		if (isset($data['coc_purchase_limit'])) 	$request1['coc_purchase_limit']	= $data['coc_purchase_limit'];



		if (isset($data['plumber_profile'])) {

			$request1['specialisations'] 	= $data['specialisations'];
		} else {



			if (isset($data['specialisations'])) 	$request1['specialisations'] 	= implode(',', $data['specialisations']);
		}



		if (isset($data['commonaction']) && !isset($data['specialisations'])) 		$request1['specialisations'] 	= '';

		if (isset($data['plumberstatus'])) 		$request1['status'] 			= $data['plumberstatus'];



		if (isset($data['approval_status']) && $data['approval_status'] == '1' && !isset($data['plumberstatus'])) {
			/* 28/08/2022 - 15/09/2022 */
			//$request1['status'] 	= '1';$request1['status'] 	= '7';
			$request1['status'] 	= '8';
		}


		if (isset($request1)) {

			// $usersdetailid	= 	$data['usersdetailid'];
			$usersdetailid	= 	isset($data['usersdetailid']) ? $data['usersdetailid'] : '';

			if (isset($data['user_id'])) $request1['user_id'] = $data['user_id'];



			if ($usersdetailid == '') {

				$usersdetail = $this->db->insert('users_detail', $request1);

				$usersdetailinsertid = $this->db->insert_id();
			} else {

				$usersdetail = $this->db->update('users_detail', $request1, ['id' => $usersdetailid]);

				$usersdetailinsertid = $usersdetailid;
			}



			$idarray['usersdetailid'] = $usersdetailinsertid;
		}





		if (isset($data['racial'])) 				$request2['racial'] 				= $data['racial'];

		if (isset($data['nationality'])) 		$request2['nationality'] 			= $data['nationality'];

		// if (isset($data['othernationality'])) 	$request2['othernationality'] 		= $data['othernationality'];

		if (isset($data['idcard'])) 				$request2['idcard'] 				= $data['idcard'];

		// if (isset($data['otheridcard'])) 		$request2['otheridcard'] 			= $data['otheridcard'];

		if (isset($data['homelanguage'])) 		$request2['homelanguage'] 			= $data['homelanguage'];

		if (isset($data['disability'])) 			$request2['disability'] 			= $data['disability'];

		if (isset($data['citizen'])) 			$request2['citizen'] 				= $data['citizen'];

		if (isset($data['registration_card'])) 	$request2['registration_card'] 		= $data['registration_card'];

		if (isset($data['delivery_card'])) 		$request2['delivery_card'] 			= $data['delivery_card'];

		if (isset($data['employment_details'])) 	$request2['employment_details'] 	= $data['employment_details'];

		if (isset($data['company_details'])) 	$request2['company_details'] 		= $data['company_details'];

		if (isset($data['registration_date'])) 	$request2['registration_date'] 		= date('Y-m-d', strtotime($data['registration_date']));

		if (isset($data['designation'])) 		$request2['designation'] 			= $data['designation'];

		if (isset($data['designation2'])) 		$request2['designation'] 			= $data['designation2'];

		if (isset($data['designation4'])) 		$request2['designation'] 			= $data['designation4'];

		if (isset($data['qualification_year'])) 	$request2['qualification_year'] 	= $data['qualification_year'];

		if (isset($data['message'])) 			$request2['message'] 				= $data['message'];

		if (isset($data['application_received'])) $request2['application_received'] 	= date('Y-m-d', strtotime($data['application_received']));

		/* Hide on 22/02/2023 */
		//if(isset($data['application_status'])) 	$request2['application_status'] 	= implode(',', $data['application_status']);

		if (isset($data['approval_status'])) 	$request2['approval_status'] 		= $data['approval_status'];

		if (isset($data['reject_reason'])) 		$request2['reject_reason'] 			= implode(',', $data['reject_reason']);

		if (isset($data['reject_reason_other'])) $request2['reject_reason_other']	= $data['reject_reason_other'];

		if (isset($data['suspension_reason'])) $request2['suspension_reason'] 	  = $data['suspension_reason'];

		if (isset($data['customregno'])) 		$request2['registration_no']		= $data['customregno'];

		if (isset($data['lmsregistration'])) 	$request2['lms_registration']		= $data['lmsregistration'];

		if (isset($data['pirbonline_registration'])) 	$request2['pirbonline_registration']		= $data['pirbonline_registration'];

		if (isset($data['is_postal_same_as_physical_hidden']))
			$request2['is_postal_same_as_physical']		= $data['is_postal_same_as_physical_hidden'];
		if (isset($data['is_postal_same_as_physical']))
			$request2['is_postal_same_as_physical']		= $data['is_postal_same_as_physical'];

		if (isset($data['is_billing_same_as_physical_hidden']))
			$request2['is_billing_same_as_physical']		= $data['is_billing_same_as_physical_hidden'];
		if (isset($data['is_billing_same_as_physical']))
			$request2['is_billing_same_as_physical']		= $data['is_billing_same_as_physical'];

		// $request2['is_postal_same_as_physical']		= (isset($data['is_postal_same_as_physical_hidden'])) ? $data['is_postal_same_as_physical_hidden']:0;
		// if(isset($data['is_postal_same_as_physical'])) 	
		// 	$request2['is_postal_same_as_physical']		= $data['is_postal_same_as_physical'];

		// $request2['is_billing_same_as_physical']		= (isset($data['is_billing_same_as_physical_hidden'])) ? $data['is_postal_same_as_physical_hidden']:0;
		// if(isset($data['is_billing_same_as_physical'])) 	
		// 	$request2['is_billing_same_as_physical']		= $data['is_billing_same_as_physical'];


		if (isset($data['registration_no']) && !isset($data['approval_status']) && isset($data['user_id']) && isset($data['designation2'])) {

			$request2['registration_no'] 		= $this->plumberregistrationno($data['user_id'], $data['designation2'], ((isset($data['qualification_year'])) ? $data['qualification_year'] : ''));
		}
		/* 01/08/2024 */
		if (isset($data['trade_certificate'])) 	$request2['trade_certificate']		= $data['trade_certificate'];

		/* Start - 22/02/2023 */
		if (isset($data['application_status'])) {
			$request2['application_status']	= implode(',', $data['application_status']);

			$invoice_data['status'] = '0';
			$where = ['user_id' => $data['user_id'], 'inv_type' => '5'];
			if (in_array('9', $data['application_status'])) {
				if (isset($data['registration_invoice']) && ($data['registration_invoice'] != ''))
					$where = ['inv_id' => $data['registration_invoice'], 'user_id' => $data['user_id'], 'inv_type' => '5'];

				$invoice_data['status'] = '1';
			}
			$this->db->update('invoice', $invoice_data, $where);
			$this->regenerate_registration_invoice($where);
		}
		/* End */


		//if(isset($data['submit']) && ($data['submit']=='approvalsubmit') && isset($data['approval_status'])  && isset($data['user_id'])){
		if (isset($data['approvalsubmit']) && ($data['approvalsubmit'] == 'approvalsubmit') && isset($data['approval_status'])  && isset($data['user_id'])) {
			// For update call the registration number generation

			$usersplumberid = $data['usersplumberid'];

			if (isset($data['qualification_year']))
				$this->db->update('users_plumber', ['qualification_year' => $data['qualification_year']], ['id' => $usersplumberid]);

			$request2['registration_no'] 		= $this->plumberregistrationno($data['user_id'], $data['designation'], ((isset($data['qualification_year'])) ? $data['qualification_year'] : ''));
		}



		if (isset($data['approval_status']) && $data['approval_status'] == '1' && !isset($data['registration_date'])) {

			$request2['registration_date'] 	= date('Y-m-d');
		}



		if (isset($request2['registration_no'])) {

			$idarray['registration_no'] = $request2['registration_no'];
		} elseif (isset($data['customregno'])) {

			$idarray['registration_no'] = $data['customregno'];
		}



		if (isset($request2)) {

			if ((isset($data['usertype']) && $data['usertype'] != '1') || !isset($data['usertype'])) $request2['coc_electronic'] 	= (isset($data['coc_electronic'])) ? $data['coc_electronic'] : '0';

			$usersplumberid					= isset($data['usersplumberid']) ? $data['usersplumberid'] : '';


			if (isset($data['user_id'])) $request2['user_id'] 	= $data['user_id'];

			$idarray['request2'] = $request2;


			if ($usersplumberid == '') {

				$usersplumber = $this->db->insert('users_plumber', $request2);

				$usersplumberinsertid = $this->db->insert_id();
			} else {

				$usersplumber = $this->db->update('users_plumber', $request2, ['id' => $usersplumberid]);

				$usersplumberinsertid = $usersplumberid;
			}



			$idarray['usersplumberid'] = $usersplumberinsertid;
		}



		if (isset($data['address']) && count($data['address'])) {

			$usersaddressinsertids = [];

			foreach ($data['address'] as $key => $request3) {

				// 			echo "<pre>";
				// print_r($request3);
				// exit;

				if (isset($data['user_id'])) $request3['user_id'] = $data['user_id'];

				if ($request3['id'] == '') {

					$usersaddress = $this->db->insert('users_address', $request3);

					$usersaddressinsertids[$request3['type']] = $this->db->insert_id();
				} else {

					$usersaddress = $this->db->update('users_address', $request3, ['id' => $request3['id']]);

					$usersaddressinsertids[$request3['type']] = $request3['id'];
				}
			}



			$idarray['usersaddressinsertid'] = $usersaddressinsertids;
		}



		if (isset($data['skill_date'])) 				$request4['date'] = !empty($data['skill_date']) ? date('Y-m-d', strtotime($data['skill_date'])) : NULL;

		if (isset($data['skill_certificate'])) 			$request4['certificate'] 		= $data['skill_certificate'];

		if (isset($data['skill_qualification_type'])) 	$request4['qualification'] 		= $data['skill_qualification_type'];

		if (isset($data['skill_route'])) 				$request4['skills'] 			= $data['skill_route'];

		if (isset($data['skill_training'])) 				$request4['training'] 			= $data['skill_training'];

		if (isset($data['skill_attachment'])) 			$request4['attachment'] 		= $data['skill_attachment'];



		if (isset($request4)) {

			$skillid = (isset($data['skill_id'])) ? $data['skill_id'] : '';

			if (isset($data['user_id'])) $request4['user_id'] = $data['user_id'];



			if ($skillid == '') {

				$skill = $this->db->insert('users_plumber_skill', $request4);

				$skillid = $this->db->insert_id();
			} else {

				$skill = $this->db->update('users_plumber_skill', $request4, ['id' => $skillid]);
			}



			$idarray['skillid'] = $skillid;
		}



		if (isset($data['migrateid'])) 		$request5['migrateid'] 		= $data['migrateid'];

		if (isset($data['formstatus'])) 		$request5['formstatus'] 	= $data['formstatus'];

		if (isset($data['form_submitted_at'])) $request5['form_submitted_at'] = $data['form_submitted_at'];

		if (isset($data['email'])) 			$request5['email'] 			= $data['email'];

		if (isset($data['status'])) 			$request5['status'] 		= $data['status'];

		if (isset($data['approval_status']) && $data['approval_status'] == '1' && isset($request2['registration_date'])) $request5['expirydate'] = date('Y-m-d H:i:s', strtotime($request2['registration_date'] . ' +365 days'));

		if (isset($data['expirydate'])) $request5['expirydate'] = date('Y-m-d H:i:s', strtotime($data['expirydate']));

		if (isset($data['plumberstatus']) && ($data['plumberstatus'] == '3' || $data['plumberstatus'] == '4' || $data['plumberstatus'] == '5')) 	$request5['status'] = '2';

		if (isset($data['plumberstatus']) && ($data['plumberstatus'] == '1' || $data['plumberstatus'] == '2' || $data['plumberstatus'] == '7' || $data['plumberstatus'] == '8' || $data['plumberstatus'] == '0')) 	$request5['status'] = '1';

		if (isset($data['plumberstatus']) && $data['plumberstatus'] == '1' && isset($data['plumberpreviousstatus']) && $data['plumberpreviousstatus'] == '3' && isset($data['plumberpreviousexpirydate'])) {

			$plumberpreviousexpirydate  = explode('-', $data['plumberpreviousexpirydate']);

			$plumberday 	= (isset($plumberpreviousexpirydate[0]) && $plumberpreviousexpirydate[0] == '00') ? date('d') : date('d', strtotime($data['plumberpreviousexpirydate']));

			$plumbermonth 	= (isset($plumberpreviousexpirydate[1]) && $plumberpreviousexpirydate[1] == '00') ? date('m') : date('m', strtotime($data['plumberpreviousexpirydate']));

			$plumberyear 	= date('Y', strtotime(date('Y-m-d H:i:s') . ' +365 days'));

			$request5['expirydate'] = $plumberyear . '-' . $plumbermonth . '-' . $plumberday;
		}

		// echo '<pre>';print_r($request5);print_r($data);exit;
		if (isset($request5)) {

			if (isset($data['user_id'])) {

				$userid = $data['user_id'];

				$users = $this->db->update('users', $request5, ['id' => $userid]);
				// echo $this->db->last_query();exit;
				/* 12/10/2023 */
				if (isset($data['registrationpending'])) {

					//$status='0'; //hide for user record not showing in pending list after registration
					$status = '1';

					$this->db->update('users', ['status' => $status], ['id' => $userid]);
				}
			}
		}

		if (isset($data['message']) && ($data['message'] != '')) {
			$notificationData['subject'] 		= 'Specific Message to Plumber';
			$notificationData['msg_body'] 		= $data['message'];
			$notificationData['plumber_id']     = $data['user_id'];
			$notificationData['status'] 		= '2';
			$this->db->insert('admin_notification', $notificationData);
		}


		if ((isset($data['card_front']) && $data['card_front'] != '') || (isset($data['card_back']) && $data['card_back'] != '')) {
			if (!empty($data)) {
				$card_back = $card_front = '';
				if (isset($data['card_front']) && $data['card_front'] != '') {
					$base64		= $data['card_front'];
					$extension 	= 'png';
					$image 		= base64_decode($base64);
					$image_name = md5(uniqid(rand(), true));
					$filename 	= $image_name . '.' . $extension;
					$file 		= $filename;

					$path 		= FCPATH . 'assets/uploads/plumber/' . $data['user_id'] . '/';

					if (!is_dir($path)) {
						mkdir($path, 0777, true);
					}

					file_put_contents($path . $filename, $image);
					$card_front = $file;
				}
				if (isset($data['card_back']) && $data['card_back'] != '') {
					$base64		= $data['card_back'];
					$extension 	= 'png';
					$image 		= base64_decode($base64);
					$image_name = md5(uniqid(rand(), true));
					$filename 	= $image_name . '.' . $extension;
					$file 		= $filename;

					$path 		= FCPATH . 'assets/uploads/plumber/' . $data['user_id'] . '/';
					$directory 	= dirname(__DIR__, 3);

					if (!is_dir($path)) {
						mkdir($path, 0777, true);
					}

					file_put_contents($path . $filename, $image);
					$card_back = $file;
				}
				if (($card_front != '') && ($card_back != '')) {
					$updateData = [
						'card_front' => $card_front,
						'card_back'	=> $card_back
					];

					$userscard = $this->db->update('users_detail', $updateData, ['user_id' => $data['user_id']]);
				}
			}
		}


		if ((isset($usersdetail) || isset($usersplumber) || isset($usersaddress) || isset($skill) || isset($users)) && $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return $idarray;
		}
	}

	public function update_cardImage($data = [])
	{
		if (!empty($data)) {
			$card_back = $card_front = '';
			if (isset($data['card_front']) && $data['card_front'] != '') {
				$base64		= $data['card_front'];
				$extension 	= 'png';
				$image 		= base64_decode($base64);
				$image_name = md5(uniqid(rand(), true));
				$filename 	= $image_name . '.' . $extension;
				$file 		= $filename;

				$path 		= FCPATH . 'assets/uploads/plumber/' . $data['user_id'] . '/';

				if (!is_dir($path)) {
					mkdir($path, 0777, true);
				}

				file_put_contents($path . $filename, $image);
				$card_front = $file;
			}
			if ($card_front != '') {
				$updateData = [
					'card_front' => $card_front
				];

				$userscard = $this->db->update('users_detail', $updateData, ['user_id' => $data['user_id']]);
				if ($userscard)
					$this->db->update('users', ['is_modified' => '0'], ['id' => $data['user_id']]);
			}
		}
	}


	public function getSkillList($type, $requestdata = [])

	{

		$this->db->select('ups.*,qr.name as skillname');

		$this->db->from('users_plumber_skill ups');

		$this->db->join('qualificationroute qr', 'qr.id=ups.skills', 'left');



		if (isset($requestdata['id'])) 		$this->db->where('ups.id', $requestdata['id']);



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}



	public function deleteSkillList($id)

	{

		return $this->db->where('id', $id)->delete('users_plumber_skill');
	}



	public function plumberregistrationno($id, $value, $year, $counts = '')

	{

		$row = $this->getList('row', ['id' => $id, 'type' => '3'], ['users', 'usersdetail', 'usersplumber']);



		if (isset($row['registration_no']) && $row['registration_no'] != '') {

			$exploderegno = explode('/', $row['registration_no']);

			if (isset($exploderegno[0])) $count = $exploderegno[0];
		} else {

			$count 		= $this->db->select("MAX(SUBSTRING_INDEX(registration_no, '/', 1)) as maxcount")->get('users_plumber')->row_array();

			$count 		= ($counts == '') ? $count['maxcount'] + 1 : $counts;

			$checkcount = str_pad($count, 5, '0', STR_PAD_LEFT);

			$checkcount = ($checkcount[0] == '0') ? substr($checkcount, 1) : $checkcount;



			$checkregno = $this->getList('count', ['type' => '3', 'approvalstatus' => ['1'], 'searchregno' => $checkcount], ['users', 'usersdetail', 'usersplumber']);

			if ($checkregno > 0) {

				return $this->plumberregistrationno($id, $value, $year, ($count + 1));
			}
		}



		if ($value == '1') {

			$prefix = '/L';
		} elseif ($value == '2') {

			$prefix = '/TA';
		} elseif ($value == '3') {

			$prefix = '/TO';
		} else {

			$prefix = '/' . substr($year, 2, 2);
		}



		$regno = str_pad($count, 5, '0', STR_PAD_LEFT) . $prefix;



		return ($regno[0] == '0') ? substr($regno, 1) : $regno;
	}



	public function performancestatus($type, $requestdata = [])
	{

		if (isset($requestdata['plumberscore']) && $requestdata['plumberscore'] == 'quarter') {

			$QuaWeekDate = date("Y-m-d", strtotime('-90 days'));

			$Current_Date = date("Y-m-d");

			$First_Date = date("Y-m-01", strtotime($Current_Date . " -2 months"));

			$Last_Date = date("Y-m-t", strtotime($Current_Date));
		} elseif (isset($requestdata['plumberscore']) && $requestdata['plumberscore'] == 'thisweek') {

			$QuaWeekDate = date("Y-m-d", strtotime('monday this week'));

			$monday = strtotime('next Monday -1 week');

			$monday = date('w', $monday) == date('w') ? strtotime(date("Y-m-d", $monday) . " +7 days") : $monday;

			$sunday = strtotime(date("Y-m-d", $monday) . " +6 days");

			$First_Date = date("Y-m-d", $monday);

			$Last_Date = date("Y-m-d", $sunday);
		}

		if (!isset($requestdata['auditorstatement'])) {

			$this->db->select('astat.id as id, astat.auditcompletedate as date, "Audit" as type, astat.coc_id as comments, astat.point as point, pcs.cpd_score as cpdscore, "" as attachment, astat.plumber_id as userid, "1" as flag, concat(ud.name, " ", ud.surname) as name, ud.file2 as image, ud.company_name as company_name');

			$this->db->from('auditor_statement astat');

			$this->db->join('users u', 'u.id=astat.plumber_id', 'inner');

			$this->db->join('users_detail ud', 'ud.user_id=u.id', 'inner');

			$this->db->join('plumber_cpd_score pcs', 'pcs.plumber_id=u.id', 'inner');

			if (isset($requestdata['province']))	$this->db->join('users_address ua', 'ua.user_id=astat.plumber_id and ua.type="1" and ua.province="' . $requestdata['province'] . '"', 'inner');

			if (isset($requestdata['city']))	$this->db->join('users_address ua', 'ua.user_id=astat.plumber_id and ua.type="1" and ua.city="' . $requestdata['city'] . '"', 'inner');



			if (isset($requestdata['plumberid'])) $this->db->where('astat.plumber_id', $requestdata['plumberid']);



			if (isset($requestdata['archive'])) $this->db->where('astat.archive', $requestdata['archive']);

			if (isset($requestdata['date'])) $this->db->where('astat.auditcompletedate <', $requestdata['date']);

			if (isset($requestdata['plumberscore']) && ($requestdata['plumberscore'] == 'quarter' || $requestdata['plumberscore'] == 'thisweek')) {

				if (isset($requestdata['plumberscore'])) $this->db->where('astat.auditcompletedate >=', $QuaWeekDate);
			}



			if (!empty($requestdata['all_plumberid'])) $this->db->where_in('astat.plumber_id', $requestdata['all_plumberid']);

			if (isset($requestdata['performancerollingavgmonths']))  $this->db->where('astat.auditcompletedate > ( DATE_SUB(CURDATE() , INTERVAL ' . $requestdata['performancerollingavgmonths'] . ' MONTH ))');



			$this->db->where(['astat.auditcomplete' => '1']);

			$compileresult[] = $this->db->get_compiled_select();
		}



		if (!isset($requestdata['cpd'])) {

			$this->db->select('caf.id as id, caf.cpd_start_date as date, "CPD" as type, caf.comments as comments, caf.points as point, pcs.cpd_score as cpdscore, caf.file1 as attachment, caf.user_id as userid, "2" as flag, concat(ud.name, " ", ud.surname) as name, ud.file2 as image, ud.company_name as company_name');

			$this->db->from('cpd_activity_form caf');

			$this->db->join('users u', 'u.id=caf.user_id', 'inner');

			$this->db->join('users_detail ud', 'ud.user_id=u.id', 'inner');

			$this->db->join('plumber_cpd_score pcs', 'pcs.plumber_id=u.id', 'inner');

			if (isset($requestdata['province']))	$this->db->join('users_address ua', 'ua.user_id=caf.user_id and ua.type="1" and ua.province="' . $requestdata['province'] . '"', 'inner');

			if (isset($requestdata['city']))	$this->db->join('users_address ua', 'ua.user_id=caf.user_id and ua.type="1" and ua.city="' . $requestdata['city'] . '"', 'inner');



			if (isset($requestdata['plumberid'])) $this->db->where('caf.user_id', $requestdata['plumberid']);





			// New code for card 258 start

			if (isset($requestdata['archive']['0']) && isset($requestdata['archive']['1'])) {

				echo "one";

				$this->db->where_in('caf.archive', ['0', '1']);
			} else {

				//if($requestdata['archive']=='0'){
				if (isset($requestdata['archive']) && ($requestdata['archive'] == '0')) {

					$this->db->where_in('caf.archive', ['0', '1']);
				} else {



					if (isset($requestdata['archive'])) $this->db->where('caf.archive', $requestdata['archive']);
				}
			}

			// New code for card 258 end

			if (isset($requestdata['date'])) $this->db->where('caf.approved_date <', $requestdata['date']);

			if (isset($requestdata['plumberscore']) && ($requestdata['plumberscore'] == 'quarter' || $requestdata['plumberscore'] == 'thisweek')) {

				if (isset($requestdata['plumberscore'])) $this->db->where('caf.cpd_start_date >=', $First_Date);

				if (isset($requestdata['plumberscore'])) $this->db->where('caf.cpd_start_date <=', $Last_Date);
			}



			if (!empty($requestdata['all_plumberid'])) $this->db->where_in('caf.user_id', $requestdata['all_plumberid']);

			if (isset($requestdata['performancerollingavgmonths']))  $this->db->where('caf.cpd_start_date > ( DATE_SUB(CURDATE() , INTERVAL ' . $requestdata['performancerollingavgmonths'] . ' MONTH ))');



			//$this->db->where(['caf.status' => '1']); // hide for card 258



			// new code added 258 start

			if (isset($requestdata['lasttwo_month']) && isset($requestdata['archive']) && $requestdata['archive'] == '1') {

				$rollavg_month = isset($requestdata['rollavg_month']) ? $requestdata['rollavg_month'] : '2';

				$this->db->where(['caf.status' => '1']);

				$this->db->where("NOT DATE(caf.created_at) >= DATE(CURDATE()) - INTERVAL $rollavg_month MONTH");
			} else {

				$rollavg_month = isset($requestdata['rollavg_month']) ? $requestdata['rollavg_month'] : '2';

				$this->db->where(['caf.status' => '1']);

				$this->db->where("DATE(caf.created_at) >= DATE(CURDATE()) - INTERVAL $rollavg_month MONTH");
			}

			// new code added 258 end



			$compileresult[] = $this->db->get_compiled_select();
		}



		if (!isset($requestdata['performancestatus'])) {

			// Existing code before change the card 258

			//$this->db->select('ps.id as id, ps.date as date, "Admin" as type, ps.comments as comments, ps.point as point, ps.attachment as attachment, ps.plumber_id as userid, "3" as flag, concat(ud.name, " ", ud.surname) as name, ud.file2 as image');

			$this->db->select('ps.id as id, ps.created_at as date, "Admin" as type, ps.comments as comments, ps.point as point, pcs.cpd_score as cpdscore, ps.attachment as attachment, ps.plumber_id as userid, "3" as flag, concat(ud.name, " ", ud.surname) as name, ud.file2 as image, ud.company_name as company_name');

			$this->db->from('performance_status ps');

			$this->db->join('users u', 'u.id=ps.plumber_id', 'inner');

			$this->db->join('users_detail ud', 'ud.user_id=u.id', 'inner');

			$this->db->join('plumber_cpd_score pcs', 'pcs.plumber_id=u.id', 'inner');

			if (isset($requestdata['province']))	$this->db->join('users_address ua', 'ua.user_id=ps.plumber_id and ua.type="1" and ua.province="' . $requestdata['province'] . '"', 'inner');

			if (isset($requestdata['city']))	$this->db->join('users_address ua', 'ua.user_id=ps.plumber_id and ua.type="1" and ua.city="' . $requestdata['city'] . '"', 'inner');



			if (isset($requestdata['plumberid'])) $this->db->where('ps.plumber_id', $requestdata['plumberid']);



			if (!empty($requestdata['all_plumberid'])) $this->db->where_in('ps.plumber_id', $requestdata['all_plumberid']);



			//if(isset($requestdata['archive'])) $this->db->where('ps.archive', $requestdata['archive']);



			// New code for card 258 start

			if (isset($requestdata['archive']['0']) && isset($requestdata['archive']['1'])) {

				$this->db->where_in('ps.archive', ['0', '1']);
			} else {

				if (isset($requestdata['archive'])) $this->db->where('ps.archive', $requestdata['archive']);
			}

			// New code for card 258 end





			if (isset($requestdata['date'])) $this->db->where('ps.date <', $requestdata['date']);

			if (isset($requestdata['plumberscore']) && ($requestdata['plumberscore'] == 'quarter' || $requestdata['plumberscore'] == 'thisweek')) {



				if (isset($requestdata['plumberscore'])) $this->db->where('ps.date >=', $QuaWeekDate);
			}

			if (isset($requestdata['performancerollingavgmonths']))  $this->db->where('ps.date > ( DATE_SUB(CURDATE() , INTERVAL ' . $requestdata['performancerollingavgmonths'] . ' MONTH ))');

			$this->db->where(['ps.status' => '1']);





			$compileresult[] = $this->db->get_compiled_select();
		}





		$compileresult = implode(' UNION ', $compileresult);



		if (isset($requestdata['plumbergroup'])) $query = "select group_concat(point order by date separator ',') as point, userid from (" . $compileresult . ") as data where 1=1 group by userid order by date asc";

		elseif (isset($requestdata['overall']) || isset($requestdata['province'])) $query = "select sum(point) as point,  MAX(cpdscore) as cpdscore, name, image, company_name,userid from (" . $compileresult . ") as data where 1=1 group by userid order by sum(point) desc";

		else $query = "select * from (" . $compileresult . ") as data where 1=1 ";


		if (isset($requestdata['limit'])) $query .= ' limit ' . $requestdata['limit'] . ' ';



		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];



			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];



				if ($page == 'plumberperformancestatus') {

					$query .= ' and (DATE_FORMAT(date,"%d-%m-%Y") like "%' . $searchvalue . '%" or type like "%' . $searchvalue . '%" or comments like "%' . $searchvalue . '%" or point like "%' . $searchvalue . '%")';
				}
			}
		}

		if (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '') {

			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];

				if ($page == 'plumberperformancestatus') {

					$column = ['date', 'type', 'comments', 'point'];

					$query .= ' order by ' . $column[$requestdata['order']['0']['column']] . ' ' . $requestdata['order']['0']['dir'];
				}
			}
		}



		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$query .= ' limit ' . $requestdata['start'] . ', ' . $requestdata['length'];
		}



		$query = $this->db->query($query);



		if ($type == 'count') {

			$result = count($query->result_array());
		} else {



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}



	public function performancestatusaction($data)
	{

		$this->db->trans_begin();



		if ($data['flag'] == '1') {

			$this->db->update('auditor_statement', ['archive' => '1'], ['id' => $data['id']]);
		} elseif ($data['flag'] == '2') {

			$this->db->update('cpd_activity_form', ['archive' => '1'], ['id' => $data['id']]);
		} elseif ($data['flag'] == '3') {

			$this->db->update('performance_status', ['archive' => '1'], ['id' => $data['id']]);
		}



		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}



	// Admin diary section



	public function plumberdiary($data)
	{



		$created_by = $this->getuserID();

		$datetime 	= date('Y-m-d H:i:s');





		if (isset($data['comments'])) 		$request1['comments'] 		= $data['comments'];

		if (isset($data['user_id'])) 		$request1['user_id'] 		= $data['user_id'];

		if (isset($created_by)) 				$request1['created_by'] 	= $created_by;

		if (isset($datetime)) 				$request1['created_at'] 	= $datetime;



		$result = $this->db->insert('users_comment', $request1);

		if ($result) {

			return true;
		} else {

			return false;
		}
	}



	public function qualificationvalidation($data)
	{

		$result = $this->db->get_where('users_plumber_skill', ['user_id' => $data['id'], 'qualification' => $data['designation']])->row_array();

		if ($result) {

			return true;
		} else {

			return false;
		}
	}



	public function plumberidentitynumber($data)
	{

		if (isset($data['idcard'])) 		$post = ['idcard' => $data['idcard']];

		if (isset($data['otheridcard'])) $post = ['otheridcard' => $data['otheridcard']];



		$result = $this->db->get_where('users_plumber', ['user_id !=' => $data['id']] + $post)->row_array();

		if ($result) {

			return true;
		} else {

			return false;
		}
	}



	public function plumberidentitynumberprofile($data)
	{



		$this->db->select('ud.*, up.idcard, up.approval_status, u.formstatus');

		$this->db->from('users_plumber as up');

		$this->db->join('users_detail as ud', 'ud.user_id=up.user_id', 'left');

		$this->db->join('users as u', 'u.id=up.user_id', 'left');







		if (isset($data['idcard'])) 		$this->db->where('up.idcard', $data['idcard']);

		if (isset($data['otheridcard'])) $this->db->where('up.otheridcard', $data['otheridcard']);



		$this->db->where('u.formstatus', '1');

		// $this->db->group_start();

		$this->db->where('up.approval_status', '1');

		// $this->db->or_where('up.approval_status', '2');

		// $this->db->group_end();

		$this->db->where('up.user_id !=', $data['id']);



		$query 	= $this->db->get();

		$result = $query->row_array();

		// print_r($this->db->last_query());die;



		/*if(isset($data['idcard'])) 		$post = ['idcard' => $data['idcard']];

		if(isset($data['otheridcard'])) $post = ['otheridcard' => $data['otheridcard']];

		

		$result = $this->db->get_where('users_plumber', ['user_id !=' => $data['id']]+$post)->row_array();*/

		if ($result) {

			return true;
		} else {

			return false;
		}
	}



	public function plumberRenewalUpdate($data)
	{



		$id					= $data['editid'];

		if (isset($data['status'])) $request1['status'] = $data['status'];



		if (isset($data['internal_inv'])) $request1['internal_inv'] = $data['internal_inv'];

		if (isset($data['payment_date'])) $request1['payment_date'] = date("Y-m-d", strtotime($data['payment_date']));

		if (isset($data['payment_at'])) $request1['payment_at'] = date("Y-m-d", strtotime($data['payment_at']));



		if (isset($data['old_expirydate'])) 	$request2['old_expirydate'] 	= $data['old_expirydate'];

		if (isset($data['nextrenewaldate'])) $request2['expirydate'] 		= $data['nextrenewaldate'];



		if (isset($data['plumberstatus'])) 	$request3['status'] 			= $data['plumberstatus'];
		if (isset($data['description'])) 	$request1['description'] 			= $data['description'];



		if (isset($data['status'])) 	        $request4['status'] 			= $data['status'];

		if (isset($data['expirystatus'])) 	$request4['expirystatus'] 		= $data['expirystatus'];

		$request2['is_modified'] 		= '1';



		if (isset($request1)) {

			$userdata = $this->db->update('invoice', $request1, ['inv_id' => $id]);
		}



		if (isset($request2)) {

			$request2['renewal_date'] 		= date('Y-m-d H:i:s');

			$userdata = $this->db->update('users', $request2, ['id' => $data['user_id']]);
		}


		/* 15.07.2022 - 13/09/2022 */
		if (isset($request3)) {

			$userdata = $this->db->update('users_detail', $request3, ['user_id' => $data['user_id']]);
		}



		if (isset($request4)) {

			$userdata = $this->db->update('users', $request4, ['id' => $data['user_id']]);
		}



		return $userdata;
	}

	/*** Start - 26/07/2022 ***/
	public function getcpdPerformanceList($type, $requestdata = [], $querydata = [])
	{

		$quarterly = $weekly = '';

		if (isset($requestdata['plumberscore']) && ($requestdata['plumberscore'] == 'quarter')) {
			$QuaWeekDate = date("Y-m-d", strtotime('-90 days'));
			$Current_Date = date("Y-m-d");
			$First_Date = date("Y-m-01", strtotime($Current_Date . " -2 months"));
			$Last_Date = date("Y-m-t", strtotime($Current_Date));

			$alies = 'qscore';

			$quarterly = "(Select IF((FORMAT(SUM(caf.points),2) != ''), FORMAT(SUM(caf.points),2), '0.00') as point FROM cpd_activity_form caf WHERE caf.user_id=u.id AND caf.status='1' AND caf.cpd_start_date >='" . $First_Date . "' AND caf.cpd_start_date <='" . $Last_Date . "') as " . $alies;
		}

		if (isset($requestdata['plumberscore1']) && ($requestdata['plumberscore1'] == 'thisweek')) {
			$QuaWeekDate = date("Y-m-d", strtotime('monday this week'));
			$monday = strtotime('next Monday -1 week');
			$monday = date('w', $monday) == date('w') ? strtotime(date("Y-m-d", $monday) . " +7 days") : $monday;
			$sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
			$First_Date = date("Y-m-d", $monday);
			$Last_Date = date("Y-m-d", $sunday);

			$alies = 'wscore';

			$weekly = "(Select IF((FORMAT(SUM(caf1.points),2) != ''), FORMAT(SUM(caf1.points),2), '0.00') as point1 FROM cpd_activity_form caf1 WHERE caf1.user_id=u.id AND caf1.status='1' AND caf1.cpd_start_date >='" . $First_Date . "' AND caf1.cpd_start_date <='" . $Last_Date . "') as " . $alies;
		}

		/*$this->db->select('u.id,up.registration_no as "Plumber RegNo",ud.name as "Plumber Name" ,ud.surname as "Plumber Surname",p.name as "Plumber Province",CONCAT("'.$path.'",u.id,"/",ud.file2) as "Plumber Profile Picture URL",'.$weekly.','.$quarterly);*/

		$path = base_url() . 'assets/uploads/plumber/';
		$this->db->select('u.id,up.registration_no as pregno,ud.name as pname ,ud.surname as psurname,p.name as pprovince,CONCAT("' . $path . '",u.id,"/",ud.file2) as pprofile,' . $weekly . ',' . $quarterly);
		$this->db->from('users u');
		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');
		$this->db->join('users_address ua1', 'ua1.user_id=u.id and ua1.type="1"', 'left');
		$this->db->join('users_plumber up', 'up.user_id=u.id', 'left');
		$this->db->join('province p', 'p.id=ua1.province', 'left');

		if (isset($requestdata['type']))
			$this->db->where('u.type', $requestdata['type']);
		if (isset($requestdata['approvalstatus']))
			$this->db->where_in('up.approval_status', $requestdata['approvalstatus']);
		if (isset($requestdata['status']))
			$this->db->where_in('u.status', $requestdata['status']);

		$this->db->group_by('u.id');

		if ($type == 'count')
			$result = $this->db->count_all_results();
		else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}
	/*** End ***/

	/*** Start - 23/02/2023 ***/
	public function regenerate_registration_invoice($requestData = [])
	{
		$adminid 	= $this->getUserID();
		$datetime 	= date('Y-m-d H:i:s');
		$fileName 	= base_url() . 'admin/plumber/index/registration_invoice';
		$settings 	= $this->Systemsettings_Model->getList('row');
		if (!empty($requestData)) {
			$userid = $requestData['user_id'];
			$inv_id = isset($requestData['inv_id']) ? $requestData['inv_id'] : '';
			$inv_type = $requestData['inv_type'];

			if ($inv_id == '') {
				$this->db->select('*')->from('invoice')->where('user_id', $userid)->where('inv_type', $inv_type);
				$inv_query = $this->db->get();
				$invoice_res = $inv_query->row_array();

				$inv_id = $invoice_res['inv_id'];
			}

			if ($inv_id == '')
				return;


			$userdata1	= 	$this->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);

			$designation1 	= explode(',', $settings['renewal_card']);

			$otherfee = [];

			if ($userdata1['registration_card'] == '1' && in_array($userdata1['designation'], $designation1)) {
				$rate_id = $this->config->item('cardfee');
				$cardfeeData = $this->Rates_Model->getList('row', ['id' => $rate_id, 'status' => ['1']]);
				$otherfee['cardfee'] = ($cardfeeData) ? $cardfeeData['amount'] : '';

				if ($settings['renewal_delivery'] == '1') {
					if ($userdata1['delivery_card'] == '1') {
						$delivery_item = $this->config->item('postage');
						$otherfee['deliverycard'] 	= '1';
					} elseif ($userdata1['delivery_card'] == '2') {
						$delivery_item = $this->config->item('postage');
						$otherfee['deliverycard'] 	= '2';
					}
					$deliveryfeeData = $this->Rates_Model->getList('row', ['id' => $delivery_item, 'status' => ['1']]);
					$otherfee['deliveryfee'] 	= ($deliveryfeeData) ? $deliveryfeeData['amount'] : '';
				}
			}
			$specialisations = array_filter(explode(',', $userdata1['specialisations']));

			if ((count($specialisations) > 0) && $settings['renewal_specialization'] == '1') {

				$specialisationsfee = $this->Rates_Model->getList('row', ['id' => $this->config->item('specializationfee'), 'status' => ['1']]);

				$otherfee['specialisationsfee'] = ($specialisationsfee) ? $specialisationsfee['amount'] : '';
				$otherfee['specialisationsqty'] = count($specialisations);
			}

			if (in_array($userdata1['designation'], ['4'])) {
				$assessmentfee_item = $this->config->item('assessmentfee');
				$adminfeeData = $this->Rates_Model->getList('row', ['id' => $assessmentfee_item, 'status' => ['1']]);
				$otherfee['assessmentfee'] =  ($adminfeeData) ? $adminfeeData['amount'] : '';
			}

			/** admin fee 16-05-2026 */

			$adminFeeDesignations = ['2', '3'];

			if (in_array($userdata1['designation'], $adminFeeDesignations)) {

				$adminfee_item = $this->config->item('adminfee');

				$adminfeeData = $this->Rates_Model->getList('row', ['id' => $adminfee_item, 'status' => ['1']]);
				$otherfee['adminfee'] 	= ($adminfeeData) ? $adminfeeData['amount'] : '';
			}


			$rowData = $this->Coc_Model->getListPDF('row', ['id' => $inv_id, 'status' => ['0', '1']]);
			$designation =	$this->config->item('designation2')[$rowData['designation']];
			$cocreport = $this->cocreport($inv_id, 'PDF Invoice Plumber', ['description' => 'PIRB registration fee for ' . $designation . ' for ' . $rowData['username'] . ' ' . $rowData['surname'] . ', registration number ' . $rowData['registration_no'], 'mode' => $this->settings['cpd_mode']] + $otherfee);

			$this->db->select('*')->from('invoice')->where('inv_id', $inv_id);
			$invoice_query = $this->db->get();

			if ($invoice_query->num_rows() > 0) {
				$this->CC_Model->diaryactivity(['adminid' => $adminid, 'plumberid' => $userid, 'type' => '1', 'message' => 'Manually generated registration invoice - ' . $inv_id]);
				$response = $inv_id;
			} else {
				$this->CC_Model->sentMail('rani@itflexsolutions.com', 'Manually generated registration invoice', $inv_id);
				$response = '0';
			}

			$log = [
				'plumber_id' 	=> $userid,
				'admin_id' 		=> $adminid,
				'type' 			=> '1',
				'url' 			=> $fileName,
				'created_at' 	=> $datetime
			];
			$this->db->insert('trigger_renewal_log', $log);
		}
		return '1';
	}
	/*** End ***/
		/* NEW DESGIN – PORKILI */
	/**** update coc_electronic 28/10/2023**/
	public function updateCocElectronic($user_id)
	{
		$data = array(
			'coc_electronic' => 1,
			'declared_at'    => date('Y-m-d H:i:s')
		);
		$this->db->where('user_id', $user_id);
		$this->db->update('users_plumber', $data);
	}


	/* Edit profile Code Starts */
	public function update_plumber_address($data)
	{
		$usersAddress = '';

		$request['address']      = isset($data['address']) ? $data['address'] : '';
		$request['house']        = isset($data['house']) ? $data['house'] : '';
		$request['province']     = isset($data['province']) ? $data['province'] : '';
		$request['city']         = isset($data['city']) ? $data['city'] : '';
		$request['suburb']       = isset($data['suburb']) ? $data['suburb'] : '';
		$request['postal_code']  = isset($data['postal_code']) ? $data['postal_code'] : '';

		if (isset($request)) {
			if (isset($data['id']) &&  $data['id'] > 0) {

				$usersAddress = $this->db->update('users_address', $request, ['id' => $data['id'], 'user_id' => $data['user_id']]);
			} else {
				$request['user_id']      = isset($data['user_id']) ? $data['user_id'] : '';
				$usersAddress = $this->db->insert('users_address', $request);
			}
		}


		return $usersAddress;
	}
	// To update the billing details
	public function updating_billing_details($data)
	{

		$usersAddress = '';
		$request['company_name']           = isset($data['company_name']) ? $data['company_name'] : '';
		$request['user_id']      		   = isset($data['user_id']) ? $data['user_id'] : '';
		$request['billing_email']          = isset($data['billing_email']) ? $data['billing_email'] : '';
		$request['vat_no']     			   = isset($data['vat_no']) ? $data['vat_no'] : '';
		$request['reg_no']         		   = isset($data['reg_no']) ? $data['reg_no'] : '';
		$request['billing_contact']        = isset($data['billing_contact']) ? $data['billing_contact'] : '';
		$request['file2']        		   = isset($data['profile_image']) ? $data['profile_image'] : '';
		$usersAddress = $this->db->update('users_detail', $request, ['user_id' => $request['user_id']]);
		return $usersAddress;
	}
	// To update the contact details
	public function updating_contact_details($data)
	{

		$usersDetails = '';
		$request['user_id']         = isset($data['user_id']) ? $data['user_id'] : '';
		//$request['mobile_phone']    = isset($data['mobile_phone']) ? $data['mobile_phone'] : '';
		$request['home_phone']      = isset($data['home_phone']) ? $data['home_phone'] : '';
		$request['work_phone']      = isset($data['work_phone']) ? $data['work_phone'] : '';
		$request['email2']          = isset($data['email2']) ? $data['email2'] : '';
		$request['mobile_phone2']   = isset($data['mobile_phone2']) ? $data['mobile_phone2'] : '';
		$usersDetails = $this->db->update('users_detail', $request, ['user_id' => $request['user_id']]);
		return $usersDetails;
	}
	// To update the user delivery  details
	public function updating_delivery_details($data)
	{

		$usersDetails = '';
		$request['user_id']         = isset($data['user_id']) ? $data['user_id'] : '';
		$request['registration_card']    = isset($data['registration_card']) ? $data['registration_card'] : '';
		$request['delivery_card']      = isset($data['delivery_card']) ? $data['delivery_card'] : '';

		$usersDetails = $this->db->update('users_plumber', $request, ['user_id' => $request['user_id']]);
		return $usersDetails;
	}
	/* Edit Profile End */


	public function remove_duplicate_applications($type, $requestdata = [], $querydata = [])
	{
		$this->db->select('u.id')->from('users u');

		if (in_array('usersdetail', $querydata)) 		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');
		if (in_array('usersplumber', $querydata)) 		$this->db->join('users_plumber up', 'up.user_id=u.id', 'left');

		if (isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);
		if (isset($requestdata['type'])) 				$this->db->where('u.type', $requestdata['type']);
		if (isset($requestdata['status']))				$this->db->where_in('u.status', $requestdata['status']);
		if (isset($requestdata['approvalstatus']))		$this->db->where_in('up.approval_status', $requestdata['approvalstatus']);
		if (isset($requestdata['email'])) 				$this->db->where('u.email', $requestdata['email']);

		$this->db->group_by('u.id');

		$query = $this->db->get();
		$results = $query->result_array();
		echo $this->db->last_query();

		if ($results != '') {
			foreach ($results as $key => $result) {
				$user_data = [
					'users' 				=> $this->db->select("*")->get_where('users', ['id' => $result['id']])->row_array(),
					'users_detail' 			=> $this->db->select("*")->get_where('users_detail', ['user_id' => $result['id']])->row_array(),
					'users_plumber'			=> $this->db->select("*")->get_where('users_plumber', ['user_id' => $result['id']])->row_array(),
					'users_address' 		=> $this->db->select("*")->get_where('users_address', ['user_id' => $result['id']])->result_array(),
					'users_plumber_skill' 	=> $this->db->select("*")->get_where('users_plumber_skill', ['user_id' => $result['id']])->result_array(),
					'qualificationroute' 	=> $this->db->select('qr.*')->from('qualificationroute qr')->join('users_plumber_skill ups', 'qr.id = ups.id', 'left')->where('ups.user_id', $result['id'])->get()->result_array(),
					'documentsletters' 		=> $this->db->select("*")->get_where('documentsletters', ['user_id' => $result['id']])->row_array(),
					'invoice' 				=> $this->db->select("*")->get_where('invoice', ['user_id' => $result['id']])->row_array(),
				];

				$serialized_data = serialize($user_data);

				$log_data = [
					'user_id'    => $result['id'],
					'log_data'	 => $serialized_data,
					'created_at' => date('Y-m-d H:i:s')
				];

				$this->db->insert('users_log', $log_data);

				if ($this->db->affected_rows() > 0) {
					if ($type == 'remove') {
						$this->db->delete('users', ['id' => $result['id']]);
						$this->db->delete('users_detail', ['user_id' => $result['id']]);
						$this->db->delete('users_plumber', ['user_id' => $result['id']]);
						$this->db->delete('users_address', ['user_id' => $result['id']]);
						$this->db->delete('documentsletters', ['user_id' => $result['id']]);
						$this->db->delete('invoice', ['user_id' => $result['id']]);

						$qualificationroute	= $this->db->select("id")->get_where('users_plumber_skill', ['user_id' => $result['id']])->result_array();
						$ids = array_column($qualificationroute, 'id');
						$this->db->where_in('id', $ids)->delete('qualificationroute');
						$this->db->delete('users_plumber_skill', ['user_id' => $result['id']]);
					}
				}
			}
		}
	}

	public function get_licensedplumbers($type, $requestdata = [], $querydata = [])
	{
		// return $requestdata;
		$this->db->select('u.*, up.*, ud.*');

		$this->db->from('users as u');

		if (in_array('licensedplumber', $querydata)) {
			$this->db->join('users_plumber as up', 'up.company_details = u.id', 'left');
			$this->db->join('users_detail as ud', 'ud.user_id = up.user_id', 'left');
		}

		if (in_array('plumber', $querydata)) {
			$this->db->join('users_plumber as up', 'up.user_id = u.id', 'left');
			$this->db->join('users_detail as ud', 'ud.user_id = up.user_id', 'left');
		}

		if (isset($requestdata['id'])) 			$this->db->where('u.id', $requestdata['id']);
		if (isset($requestdata['email'])) 		$this->db->where('u.email', $requestdata['email']);
		if (isset($requestdata['status'])) 		$this->db->where_in('ud.status', $requestdata['status']);
		if (isset($requestdata['designation']))  $this->db->where('up.designation', $requestdata['designation']);

		if ($type == 'count')
			$result = $this->db->count_all_results();
		else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		// print_r($this->db->last_query()) ;die();

		return $result;
	}

	public function getfindar_licensedplumbers($type, $requestdata = [], $querydata = [])
	{
		// return $requestdata;
		$this->db->select('u.*, up.*, ud.*');

		$this->db->from('users_plumber as up');

		if (in_array('licensedplumber', $querydata)) {
			$this->db->join('users as u', 'u.id = up.user_id', 'left');
			$this->db->join('users_detail as ud', 'ud.user_id = up.user_id', 'left');
		}

		if (in_array('plumber', $querydata)) {
			$this->db->join('users_plumber as up', 'up.user_id = u.id', 'left');
			$this->db->join('users_detail as ud', 'ud.user_id = up.user_id', 'left');
		}

		if (isset($requestdata['id'])) 			$this->db->where('u.id', $requestdata['id']);
		if (isset($requestdata['email'])) 		$this->db->where('u.email', $requestdata['email']);
		if (isset($requestdata['status'])) 		$this->db->where_in('ud.status', $requestdata['status']);
		if (isset($requestdata['company'])) 		$this->db->where('up.company_details', $requestdata['company']);
		if (isset($requestdata['designation']))  $this->db->where('up.designation', $requestdata['designation']);

		if ($type == 'count')
			$result = $this->db->count_all_results();
		else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		// print_r($this->db->last_query()) ;die();

		return $result;
	}

	public function manage_job_otp($data)
	{
		$request['mobile']     	= isset($data['mobile']) ? $data['mobile'] : '';
		$request['email']     	= isset($data['email']) ? $data['email'] : '';
		$request['otp']        	= isset($data['otp']) ? $data['otp'] : '';
		$request['user_id']     = isset($data['user_id']) ? $data['user_id'] : '';
		$request['job_id']  	= isset($data['job_id']) ? $data['job_id'] : '';
		$request['status']  	= isset($data['status']) ? $data['status'] : '1';

		if (isset($data['type']) &&  $data['type'] == 0) {
			$result = $this->db->insert('findar_job_otp', $request);
		} elseif (isset($data['type']) &&  $data['type'] != 0) {
			$result = $this->db->update('findar_job_otp', $request, ['job_id' => $request['job_id'], 'user_id' => $request['user_id'], 'status' => '1']);
		}
		return $result;
	}

	/** get user performance score 08-12-2025*/
	public function getperformanceScore($plumberId, $startDate, $endDate, $request = [])
	{
		$result = [];

		$today = date('Y-m-d');
		$cutoffDate = $this->config->item('cutoffDate');


		// Default fallback (if not passed)
		$num_month_aps = $request['num_month_aps'] ?? '';
		$num_month_cls = $request['num_month_cls'] ?? '';
		$num_month_cpd = $request['num_month_cpd'] ?? '';

		// Calculate start dates dynamically
		$apsStartDate = !empty($num_month_apsdate) ? date('Y-m-d', strtotime("-{$num_month_aps} months")) : $startDate;
		$clsStartDate = !empty($num_month_cls) ? date('Y-m-d', strtotime("-{$num_month_cls} months")) : $startDate;
		$cpdStartDate = !empty($num_month_cpd) ? date('Y-m-d', strtotime("-{$num_month_cpd} months")) : $startDate;

		/** 1. Audit Performance – Average Score */
		$this->db->select('score')
			->from('auditor_statement')
			->where('plumber_id', $plumberId)
			->where('auditcomplete', 1)
			// ->where('auditcompletedate >=', $apsStartDate)
			->where('auditcompletedate >=', max($apsStartDate, $cutoffDate))
			->where('auditcompletedate <=', $endDate);

		$auditQuery = $this->db->get()->result_array();

		$auditScores = array_column($auditQuery, 'score');

		// audit score
		$result['audit_score'] = (!empty($auditScores)) ? $auditScores : [];


		/** 2. CPD Score */
		$this->db->select('SUM(depreciated_value) AS total_weight, SUM(points) AS total_points')
			->from('cpd_activity_form')
			->where('user_id', $plumberId)
			->where('depreciated_value >', '0')
			// ->where('approved_date >=', $cpdStartDate)
			// ->where('approved_date <=', $endDate);
			->where('cpd_start_date >=', $cpdStartDate)
			->where('cpd_start_date <=', $endDate);

		$totalRow     = $this->db->get()->row_array();
		$totalWeight  = floatval($totalRow['total_weight']);
		$totalPoints = floatval($totalRow['total_points']);

		$result['cpd_weight_score'] = $totalWeight;
		$result['cpd_points_score'] = $totalPoints;

		$this->db->select('cpd_score')
			->from('plumber_cpd_score')
			->where('plumber_id', $plumberId);

		$cpdQuery = $this->db->get()->row_array();
		$result['cpd_score'] = isset($cpdQuery['cpd_score']) ? (float)$cpdQuery['cpd_score'] : 0;




		/** 3. Professional Bonus score */
		$this->db->select('sum(a.score_value) as total_bonus')
			->from('professional_bonus bs')
			->join('achievements a', 'a.id = bs.achievement_id', 'left')
			->where('bs.plumber_id', $plumberId)
			->where('bs.date >=', $startDate)
			->where('bs.date <=', $endDate);

		$bonusRow = $this->db->get()->row_array();
		$result['bonus_total'] = isset($bonusRow['total_bonus']) ? (float)$bonusRow['total_bonus'] : 0;


		/** 4.COC Logging Score - CLS */

		//  1. Total coc logged
		$totalCoc = $this->db->select('COUNT(cl.id) as total_coc')
			->from('coc_log cl')
			->join('stock_management sm', 'sm.id = cl.coc_id', 'inner')
			->where('sm.user_id', $plumberId)
			->where('sm.coc_status', '2')
			->where('cl.log_date >=', $clsStartDate)
			->where('cl.log_date <=', $endDate)
			->get()->row()->total_coc ?? 0;

		// 2. Total active months (months - at least one coc was logged)
		$activeMonths = $this->db->select("COUNT(DISTINCT DATE_FORMAT(cl.log_date, '%Y-%m')) as active_months", false)
			->from('coc_log cl')
			->join('stock_management sm', 'sm.id = cl.coc_id', 'inner')
			->where('sm.user_id', $plumberId)
			->where('sm.coc_status', '2')
			->where('cl.log_date >=', $clsStartDate)
			->where('cl.log_date <=', $endDate)
			->get()->row()->active_months ?? 0;


		$result['totalCOC'] = (int)$totalCoc;
		$result['activeMonths'] = (int)$activeMonths;

		return $result;
	}

	/** added on 23-12-2025 for get performance report */
	public function getperformanceReport($type, $requestdata = [])
	{
		$this->db->from('plumber_performance_reports');

		// Filters
		if (isset($requestdata['id'])) {
			$this->db->where('id', $requestdata['id']);
		}

		if (isset($requestdata['plumber_id'])) {
			$this->db->where('plumber_id', $requestdata['plumber_id']);
		}

		if (!empty($requestdata['search']['value'])) {

			$search = $requestdata['search']['value'];

			$this->db->group_start();
			$this->db->like('fps_score', $search);
			$this->db->or_like('cpd_score', $search);
			$this->db->or_like('bonus_score', $search);
			$this->db->or_like('pss_score', $search);
			// $this->db->or_like('report_month', $search);
			$this->db->or_like("DATE_FORMAT(report_month, '%M %Y')", $search);
			$this->db->group_end();
		}

		if (isset($requestdata['order'])) {
			$columns = ['report_month', 'fps_score', 'cpd_score', 'bonus_score'];

			$col_index = $requestdata['order'][0]['column'];
			$col_dir   = $requestdata['order'][0]['dir'];

			if (isset($columns[$col_index])) {
				$this->db->order_by($columns[$col_index], $col_dir);
			}
		} else {
			$this->db->order_by('report_month', 'DESC');
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}


		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();
			// $lastQuery = $this->db->last_query();

			// echo $lastQuery;die;

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}

	public function getperformanceCertificate($type, $requestdata = [])
	{
		$this->db->select('id, plumber_id, month,file_path,certificate_id')
			->from('plumber_pss_certificates');

		// Filters
		if (isset($requestdata['id'])) {
			$this->db->where('id', $requestdata['id']);
		}

		if (isset($requestdata['plumber_id'])) {
			$this->db->where('plumber_id', $requestdata['plumber_id']);
		}

		if (!empty($requestdata['search']['value'])) {

			$search = $requestdata['search']['value'];

			$this->db->group_start();
			// $this->db->like('fps_score', $search);
			// $this->db->or_like('cpd_score', $search);
			// $this->db->or_like('bonus_score', $search);
			// $this->db->or_like('pss_score', $search);
			// $this->db->or_like('report_month', $search);
			$this->db->or_like("DATE_FORMAT(month, '%M %Y')", $search);
			$this->db->group_end();
		}

		if (isset($requestdata['order'])) {
			$columns = ['month'];

			$col_index = $requestdata['order'][0]['column'];
			$col_dir   = $requestdata['order'][0]['dir'];

			if (isset($columns[$col_index])) {
				$this->db->order_by($columns[$col_index], $col_dir);
			}
		} else {
			$this->db->order_by('month', 'DESC');
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}


		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();
			// $lastQuery = $this->db->last_query();

			// echo $lastQuery;die;

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}

	/** professional status ranking 05-01-2025*/
	public function professionalstatus($type, array $requestdata = [])
	{
		$result = [];

		$this->db->select(['ps.id', 'ps.created_at AS date', 'ps.pss_score AS score', 'ps.plumber_id AS userid', '"3" AS flag', 'CONCAT(ud.name, " ", ud.surname) AS name', 'ud.file2 AS image', 'ud.company_name']);

		$this->db->from('professional_status ps');
		$this->db->join('users u', 'u.id = ps.plumber_id', 'inner');
		$this->db->join('users_detail ud', 'ud.user_id = u.id', 'inner');

		if (!empty($requestdata['province']) || !empty($requestdata['city'])) {
			$this->db->join(
				'users_address ua',
				'ua.user_id = ps.plumber_id AND ua.type = "1"',
				'inner'
			);

			if (!empty($requestdata['province'])) {
				$this->db->where('ua.province', $requestdata['province']);
			}

			if (!empty($requestdata['city'])) {
				$this->db->where('ua.city', $requestdata['city']);
			}
		}

		if (isset($requestdata['plumber_id'])) {
			$this->db->where('ps.plumber_id', (int)$requestdata['plumber_id']);
		}

		if (!empty($requestdata['overall']) || !empty($requestdata['province'])) {
			$this->db->group_by('ps.plumber_id');
			$this->db->order_by('ps.pss_score', 'DESC');
		}

		if (isset($requestdata['limit'])) $this->db->limit($requestdata['limit']);

		$query = $this->db->get();

		if ($type == 'count') {
			return $query->num_rows();
		}

		if ($type == 'row') {
			$result = $query->row_array();
		} else {
			$result = $query->result_array();
		}



		if (!empty($requestdata['overall']) && isset($requestdata['plumber_id'])) {

			/* National Ranking */
			$national = $this->db->query("
				SELECT ranking FROM (
					SELECT plumber_id,
						RANK() OVER (ORDER BY pss_score DESC) AS ranking
					FROM professional_status
				) t
				WHERE plumber_id = ?
			", [$requestdata['plumber_id']])->row_array();

			$result['rank'] = [
				'national' => $national['ranking'] ?? null
			];
		}


		/* Regional Ranking (Province) */
		$regional = null;
		if (!empty($requestdata['province']) && isset($requestdata['plumber_id'])) {
			$regional = $this->db->query("
				SELECT ranking FROM (
					SELECT ps.plumber_id,
						RANK() OVER (ORDER BY ps.pss_score DESC) AS ranking
					FROM professional_status ps
					JOIN users_address ua 
						ON ua.user_id = ps.plumber_id
					AND ua.type = 1
					WHERE ua.province = ?
				) t
				WHERE plumber_id = ?
			", [$requestdata['province'], $requestdata['plumber_id']])->row_array();


			$result['rank'] = [
				'regional' => $regional['ranking'] ?? null
			];
		}

		return $result;
	}







	public function getPlumberStats($type, $requestdata = [], $querydata = [])
	{

		$select = [];



		if (in_array('users', $querydata)) {

			$users 			= 	['u.id', 'u.formstatus', 'u.type', 'u.status'];

			$select[] 		= 	implode(',', $users);
		}

		if (in_array('usersdetail', $querydata)) {

			$usersdetail 	= 	['ud.id as usersdetailid', 'ud.gender', 'ud.status as plumberstatus'];

			$select[] 		= 	implode(',', $usersdetail);
		}



		if (in_array('usersplumber', $querydata)) {

			$usersplumber 	= 	[
				'up.id as usersplumberid',
				'up.racial',
				'up.designation',
				'up.qualification_year',

				'up.approval_status',

			];


			$select[] 		= 	implode(',', $usersplumber);
		}



		$this->db->select(implode(',', $select));

		$this->db->from('users u');

		if (in_array('usersdetail', $querydata)) 		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

		if (in_array('usersplumber', $querydata)) {
			$this->db->join('users_plumber up', 'up.user_id = u.id', 'left');
		}


		if (isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);

		if (isset($requestdata['type'])) 				$this->db->where('u.type', $requestdata['type']);

		if (isset($requestdata['formstatus']))			$this->db->where_in('u.formstatus', $requestdata['formstatus']);

		if (isset($requestdata['status']))				$this->db->where_in('u.status', $requestdata['status']);

		if (isset($requestdata['approvalstatus']))		$this->db->where_in('up.approval_status', $requestdata['approvalstatus']);

		if (isset($requestdata['plumberstatus']))		$this->db->where_in('ud.status', $requestdata['plumberstatus']);

		if (isset($requestdata['gender']))				$this->db->where_in('ud.gender', $requestdata['gender']);

		if (isset($requestdata['designation']))			$this->db->where_in('up.designation', $requestdata['designation']);

		if (isset($requestdata['racial']))				$this->db->where_in('up.racial', $requestdata['racial']);

		if (isset($requestdata['expiredtype'])) {

			if ($requestdata['expiredtype'] == 'lt10') {
				// Expired less than 10 years
				$this->db->where('u.expirydate <', date('Y-m-d'));
				$this->db->where('u.expirydate >=', date('Y-m-d', strtotime('-10 years')));
			}

			if ($requestdata['expiredtype'] == 'gte10') {
				// Expired 10 years or more
				$this->db->where('u.expirydate <', date('Y-m-d', strtotime('-10 years')));
			}
		}




		if ($type == 'count') {

			$result = $this->db->count_all_results();
		}

		return $result;
	}

	/**
	 * 23-11-2026 admin dashboard perf */
	public function getDashboardStats()
	{
		$today 		= $this->db->escape(date('Y-m-d'));
		$tenyears 	= $this->db->escape(date('Y-m-d', strtotime('-10 years')));
		$base 		= "u.type = '3' AND up.approval_status IN ('0','1') AND u.status IN ('1','2')";

		$a = $this->db->query("
			SELECT
				COUNT(u.id) AS totalplumber,
				SUM(CASE WHEN up.designation IN ('1') THEN 1 ELSE 0 END) AS designationl,
				SUM(CASE WHEN up.designation IN ('2') THEN 1 ELSE 0 END) AS designationtap,
				SUM(CASE WHEN up.designation IN ('3') THEN 1 ELSE 0 END) AS designationtop,
				SUM(CASE WHEN up.designation IN ('4') THEN 1 ELSE 0 END) AS designationlp,
				SUM(CASE WHEN up.designation IN ('5') THEN 1 ELSE 0 END) AS designationqp,
				SUM(CASE WHEN up.designation IN ('6') THEN 1 ELSE 0 END) AS designationmp,
				SUM(CASE WHEN up.racial IN ('2') THEN 1 ELSE 0 END) AS racial1,
				SUM(CASE WHEN up.racial IN ('3') THEN 1 ELSE 0 END) AS racial2,
				SUM(CASE WHEN up.racial IN ('1') THEN 1 ELSE 0 END) AS racial3,
				SUM(CASE WHEN up.racial IN ('4') THEN 1 ELSE 0 END) AS racial4
			FROM users u
			LEFT JOIN users_plumber up ON up.user_id = u.id
			WHERE " . $base
		)->row_array();

		$b = $this->db->query("
			SELECT
				SUM(CASE WHEN ud.status IN ('1','7','8') THEN 1 ELSE 0 END) AS statusactive,
				SUM(CASE WHEN ud.status IN ('6') THEN 1 ELSE 0 END) AS statussuspended,
				SUM(CASE WHEN ud.status IN ('3') AND u.expirydate < " . $today . " AND u.expirydate >= " . $tenyears . " THEN 1 ELSE 0 END) AS statusexpired,
				SUM(CASE WHEN ud.status IN ('3') AND u.expirydate < " . $tenyears . " THEN 1 ELSE 0 END) AS statusexpired10years,
				SUM(CASE WHEN ud.status IN ('5') THEN 1 ELSE 0 END) AS statusresigned,
				SUM(CASE WHEN ud.status IN ('4') THEN 1 ELSE 0 END) AS statusdeceased,
				SUM(CASE WHEN ud.status IN ('0') AND u.formstatus IN ('1') THEN 1 ELSE 0 END) AS statuspendingsubmitted,
				SUM(CASE WHEN ud.status IN ('0') AND u.formstatus IN ('0') THEN 1 ELSE 0 END) AS statuspendingnonsubmitted,
				SUM(CASE WHEN ud.status IN ('0') THEN 1 ELSE 0 END) AS statuspending,
				SUM(CASE WHEN ud.status IN ('2') THEN 1 ELSE 0 END) AS statuscpdsuspend,
				SUM(CASE WHEN ud.gender IN ('1') THEN 1 ELSE 0 END) AS genderm,
				SUM(CASE WHEN ud.gender IN ('2') THEN 1 ELSE 0 END) AS genderf
			FROM users u
			LEFT JOIN users_detail ud ON ud.user_id = u.id
			LEFT JOIN users_plumber up ON up.user_id = u.id
			WHERE " . $base
		)->row_array();

		$result = [];
		foreach (array_merge((array) $a, (array) $b) as $key => $value) $result[$key] = (int) $value;

		return $result;
	}


	//Plumber Reg Search

	public function autosearchPlumberReg($postData)
	{

		// $designations = array('4', '5', '6' );
		// if(isset($postData['source']) && ($postData['source']=='PRIB'))
		// 	$designations = array('1', '4', '5', '6' );

		if (!isset($postData['plumber_status'])) {

			$this->db->select('up.registration_no, u2.id, u1.name, u1.surname,u1.status as plumberstatus');
		} else {

			$this->db->select('up.registration_no, u2.id, u1.name, u1.surname,u2.status as plumberstatus');
		}

		$this->db->from('users_detail u1');

		$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and (u2.status = "1" OR u2.status = "2")', 'left');

		$this->db->join('users_plumber up', 'up.user_id=u1.user_id', 'left');

		if (isset($postData['plumbernull'])) {

			$this->db->where('u2.id IS NOT NULL', NULL, FALSE);
		}

		//$this->db->where_in('up.designation', $designations);

		// for activePlumber API start

		if (!isset($postData['search_keyword'])) {

			$postData['search_keyword'] = $postData['regno'];
		}

		// for activePlumber API end

		$this->db->like('up.registration_no', $postData['search_keyword']);

		// $this->db->or_like('u1.surname',$postData['search_keyword']);

		$this->db->group_by("u1.id");

		$query = $this->db->get();

		$result1 = $query->result_array();



		if (empty($result1)) {

			$this->db->select('u1.name,u1.surname,u2.id');

			$this->db->from('users_detail u1');

			$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"', 'inner');

			$this->db->join('users_plumber up', 'up.user_id=u1.user_id', 'inner');

			//$this->db->where_in('up.designation', $designations);

			$this->db->like('u1.surname', $postData['search_keyword']);

			$this->db->group_by("u1.id");

			$query = $this->db->get();

			$result = $query->result_array();
		} else {

			$result = $result1;
		}

		return $result;
	}
}
