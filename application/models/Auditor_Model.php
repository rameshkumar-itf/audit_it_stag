<?php

///////

class Auditor_Model extends CC_Model

{

	public function getList($type, $requestdata = [])

	{

		$user 			= ['u.id as id', 'u.email', 'u.type', 'u.status as usstatus'];

		//Commented on 25/01/23
		//$usersdetail 	= ['ud.id as userdetailid','ud.name','ud.surname','ud.company_name','ud.reg_no','ud.vat_no','ud.vat_vendor','ud.billing_email','ud.billing_contact','ud.mobile_phone','ud.work_phone','ud.file1','ud.file2','ud.identity_no'];		

		/* New line 25/01/2023 */
		$usersdetail 	= ['ud.id as userdetailid', 'ud.name', 'ud.surname', 'ud.gender', 'ud.company_name', 'ud.reg_no', 'ud.vat_no', 'ud.vat_vendor', 'ud.billing_email', 'ud.billing_contact', 'ud.mobile_phone', 'ud.work_phone', 'ud.file1', 'ud.file2', 'ud.identity_no', 'ud.installationtype', 'ud.specialisationtype', 'ud.user_reg_no'];

		/* End line*/

		$useraddress 	= ['ua.id as useraddressid', 'ua.address', 'ua.province', 'ua.city', 'ua.suburb', 'ua.postal_code'];



		$userbank 		= ['ub.id as userbankid', 'ub.bank_name', 'ub.branch_code', 'ub.account_name', 'ub.account_no', 'account_type'];

		$auditor 		= ['ub1.id as available', 'ub1.user_id', 'ub1.allocation_allowed', 'ub1.status'];



		$this->db->select(
			'

			' . implode(',', $user) . ',

			' . implode(',', $usersdetail) . ',

			' . implode(',', $useraddress) . ',

			' . implode(',', $auditor) . ',

			' . implode(',', $userbank) . ',

			group_concat(concat_ws("@@@", uaa.id, uaa.province, uaa.city, uaa.suburb, p.name, c.name, s.name, uaa.city, uaa.status) separator "@-@") as areas'

		);

		$this->db->from('users as u');

		$this->db->join('users_detail as ud', 'ud.user_id=u.id', 'left');

		$this->db->join('users_address as ua', 'ua.user_id=u.id and ua.type="3"', 'left');

		$this->db->join('users_bank as ub', 'ub.user_id=u.id', 'left');

		$this->db->join('auditor_availability as ub1', 'ub1.user_id=u.id', 'left');

		$this->db->join('users_auditor_area as uaa', 'uaa.user_id=u.id', 'left');

		$this->db->join('province as p', 'p.id=uaa.province', 'left');

		$this->db->join('city as c', 'c.id=uaa.city', 'left');

		$this->db->join('suburb as s', 's.id=uaa.suburb', 'left');



		if (isset($requestdata['id'])) 			$this->db->where('u.id', $requestdata['id']);

		//if(isset($requestdata['status'])) 		$this->db->where_in('u.status', $requestdata['status']);



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}



	// Admin Auditor 



	public function getAuditorList($type, $requestdata = [])
	{

		/////////////print_r($requestdata['pagestatus']);die;

		$users 			= 	[

			'u.id',
			'u.email',
			'u.formstatus',
			'u.status',
			'u.type'

		];

		$auditor 		= ['av.id as auditavailable', 'av.user_id', 'av.allocation_allowed', 'av.status as avstatus'];

		$usersdetail 	= 	[

			'ud.id as usersdetailid',
			'ud.user_id as usersid',
			'ud.title',
			'ud.name',
			'ud.surname',
			'ud.dob',
			'ud.gender',
			'ud.company_name',
			'ud.company',
			'ud.reg_no',
			'ud.vat_no',
			'ud.contact_person',
			'ud.home_phone',
			'ud.mobile_phone',
			'ud.mobile_phone2',
			'ud.work_phone',
			'ud.email2',
			'ud.file1',
			'ud.file2',
			'ud.coc_purchase_limit',
			'ud.vat_vendor'

		];

		$billingaddress	= 	[

			'p.name as province, c.name as city, s.name as suburb'

		];

		$bankdetails	= 	[

			'ub.bank_name, ub.branch_code, ub.account_name, ub.account_no, ub.account_type'

		];





		$this->db->select('

			' . implode(',', $users) . ',

			' . implode(',', $auditor) . ',

			' . implode(',', $usersdetail) . ',

			' . implode(',', $billingaddress) . ',

			' . implode(',', $bankdetails) . ',

			concat_ws("@-@", ua1.id, ua1.user_id, ua1.address, ua1.suburb, ua1.city, ua1.province, ua1.postal_code, ua1.type)  as physicaladdress,

			concat_ws("@-@", ua2.id, ua2.user_id, ua2.address, ua2.suburb, ua2.city, ua2.province, ua2.postal_code, ua2.type)  as postaladdress,

			concat_ws("@-@", ua3.id, ua3.user_id, ua3.address, ua3.suburb, ua3.city, ua3.province, ua3.postal_code, ua3.type)  as billingaddress');



		$this->db->from('users u');



		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');



		$this->db->join('users_address ua1', 'ua1.user_id=u.id', 'left');



		$this->db->join('auditor_availability as av', 'av.user_id=u.id', 'left');



		$this->db->join('users_address ua2', 'ua2.user_id=u.id and ua2.type="2"', 'left');



		$this->db->join('users_address ua3', 'ua3.user_id=u.id and ua3.type="3"', 'left');



		$this->db->join('users_bank ub', 'ub.user_id=u.id', 'left');



		$this->db->join('province as p', 'p.id=ua3.province', 'left');

		$this->db->join('city as c', 'c.id=ua3.city', 'left');

		$this->db->join('suburb as s', 's.id=ua3.suburb', 'left');



		if (isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);

		if (isset($requestdata['type'])) 				$this->db->where('u.type', $requestdata['type']);

		//$this->db->where('u.type', '5');

		if (isset($requestdata['pagestatus'])) 			$this->db->where('u.status', $requestdata['pagestatus']);



		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			$column = ['ud.name', 'ud.work_phone', 'ud.surname', 'ud.mobile_phone'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];

			$this->db->group_start();

			$this->db->like('ud.name', $searchvalue);

			$this->db->or_like('ud.surname', $searchvalue);

			$this->db->or_like('ud.work_phone', $searchvalue);

			$this->db->or_like('ud.mobile_phone', $searchvalue);

			$this->db->group_end();
		}



		$this->db->group_by('u.id');



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}

		//print_r($this->db->last_query());die;



		return $result;
	}



	public function getInvoiceList($type, $requestdata = [])
	{



		$this->db->select('inv.*, ud.name, ud.surname, ud.vat_vendor');

		$this->db->from('invoice inv');

		$this->db->join('users_detail ud', 'ud.user_id=inv.user_id', 'left');

		$this->db->join('users u', 'u.id=inv.user_id', 'inner');

		// $this->db->where('u.type', '5');

		// $this->db->where('inv.inv_type','6'); /* 26/05/2026 */
		$this->db->group_start();
			$this->db->where('inv.inv_type', '6');
			$this->db->or_where('u.type', '5');
		$this->db->group_end();



		if (isset($requestdata['status'])) $this->db->where('inv.status', $requestdata['status']);

		if (isset($requestdata['statuslist'])) $this->db->where_in('inv.status', $requestdata['statuslist']);

		if (isset($requestdata['id'])) $this->db->where('inv.inv_id', $requestdata['id']);

		if (isset($requestdata['user_id'])) $this->db->where('inv.user_id', $requestdata['user_id']);



		if (isset($requestdata['start_coc_range']) && $requestdata['start_coc_range'] != '')				$this->db->where('inv.coc_id >=', $requestdata['start_coc_range']);

		if (isset($requestdata['end_coc_range']) && $requestdata['end_coc_range'] != '')					$this->db->where('inv.coc_id <=', $requestdata['end_coc_range']);

		if (isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') 			$this->db->where('DATE(inv.created_at) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));

		if (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') 				$this->db->where('DATE(inv.created_at) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));

		if (isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range'] != '') 		$this->db->where('inv.inv_id >=', $requestdata['start_invoice_range']);

		if (isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range'] != '') 			$this->db->where('inv.inv_id <=', $requestdata['end_invoice_range']);

		if (isset($requestdata['invstatus']) && $requestdata['invstatus'] != '') 							$this->db->where_in('inv.status', $requestdata['invstatus']);



		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			$column = ['inv.invoice_no', 'inv.created_at', 'ud.name', 'inv.description', 'inv.total_cost', 'inv.status', 'inv.internal_inv'];

			//$column = ['inv.inv_id', 'inv.description', 'inv.invoice_no', 'inv.invoice_date', 'inv.total_cost', 'inv.total_cost', 'inv.internal_inv', 'ud.name'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = trim($requestdata['search']['value']);

			if (strtolower($searchvalue) == 'paid') {

				$this->db->where('inv.status', '1');
			} elseif (strtolower($searchvalue) == 'unpaid') {

				$this->db->where('inv.status', '0');
			} elseif (strtolower($searchvalue) == 'not submitted') {

				$this->db->where('inv.status', '2');
			} else {

				$this->db->group_start();

				$this->db->like('inv.inv_id', $searchvalue);

				$this->db->or_like('inv.description', $searchvalue);

				$this->db->or_like('inv.invoice_no', $searchvalue);

				$this->db->or_like('inv.invoice_date', $searchvalue);

				// $this->db->or_like('inv.created_at', $searchvalue);

				$this->db->or_like('inv.total_cost', $searchvalue);

				$this->db->or_like('inv.internal_inv', $searchvalue);

				$this->db->or_like('ud.name', $searchvalue);

				$this->db->group_end();
			}
		}



		// $this->db->group_by('u.id');



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		// print_r($this->db->last_query());die;



		return $result;
	}

	/* [08-12-2026 perf] Admin > Accounts > Auditor Invoices list (getInvoiceList kept for the auditor portal / API).
	   Step 1 = only inv_id with the same joins / filters / search / sort as getInvoiceList, created_at range instead of DATE(),
	   tie-break inv.inv_id; Step 2 = getInvoiceList's select for only this page's ids, kept in step 1 order. */
	public function getAuditorInvoiceList($type, $requestdata = [])
	{
		$this->db->select('inv.inv_id');
		$this->db->from('invoice inv');
		$this->db->join('users_detail ud', 'ud.user_id=inv.user_id', 'left');
		$this->db->join('users u', 'u.id=inv.user_id', 'inner');
		$this->db->group_start();
			$this->db->where('inv.inv_type', '6');
			$this->db->or_where('u.type', '5');
		$this->db->group_end();

		if (isset($requestdata['status'])) $this->db->where('inv.status', $requestdata['status']);
		if (isset($requestdata['statuslist'])) $this->db->where_in('inv.status', $requestdata['statuslist']);
		if (isset($requestdata['id'])) $this->db->where('inv.inv_id', $requestdata['id']);
		if (isset($requestdata['user_id'])) $this->db->where('inv.user_id', $requestdata['user_id']);

		if (isset($requestdata['start_coc_range']) && $requestdata['start_coc_range'] != '')				$this->db->where('inv.coc_id >=', $requestdata['start_coc_range']);
		if (isset($requestdata['end_coc_range']) && $requestdata['end_coc_range'] != '')					$this->db->where('inv.coc_id <=', $requestdata['end_coc_range']);

		/* created_at not wrapped in DATE() so the index can be used (same days as DATE(inv.created_at) >= / <=) */
		if (isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') 			$this->db->where('inv.created_at >=', date('Y-m-d 00:00:00', strtotime($requestdata['start_date_range'])));
		if (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') 				$this->db->where('inv.created_at <', date('Y-m-d 00:00:00', strtotime($requestdata['end_date_range'].' +1 day')));

		if (isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range'] != '') 		$this->db->where('inv.inv_id >=', $requestdata['start_invoice_range']);
		if (isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range'] != '') 			$this->db->where('inv.inv_id <=', $requestdata['end_invoice_range']);
		if (isset($requestdata['invstatus']) && $requestdata['invstatus'] != '') 							$this->db->where_in('inv.status', $requestdata['invstatus']);

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = trim($requestdata['search']['value']);
			if (strtolower($searchvalue) == 'paid') {
				$this->db->where('inv.status', '1');
			} elseif (strtolower($searchvalue) == 'unpaid') {
				$this->db->where('inv.status', '0');
			} elseif (strtolower($searchvalue) == 'not submitted') {
				$this->db->where('inv.status', '2');
			} else {
				$this->db->group_start();
				$this->db->like('inv.inv_id', $searchvalue);
				$this->db->or_like('inv.description', $searchvalue);
				$this->db->or_like('inv.invoice_no', $searchvalue);
				$this->db->or_like('inv.invoice_date', $searchvalue);
				$this->db->or_like('inv.total_cost', $searchvalue);
				$this->db->or_like('inv.internal_inv', $searchvalue);
				$this->db->or_like('ud.name', $searchvalue);
				$this->db->group_end();
			}
		}

		if ($type == 'count') {
			return $this->db->count_all_results();
		}

		$column = ['inv.invoice_no', 'inv.created_at', 'ud.name', 'inv.description', 'inv.total_cost', 'inv.status', 'inv.internal_inv'];
		$firstcolumn = '';
		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir']) && isset($column[$requestdata['order']['0']['column']])) {
			$firstcolumn = $column[$requestdata['order']['0']['column']];
			$this->db->order_by($firstcolumn, $requestdata['order']['0']['dir']);
		}
		/* tie-break so pages do not repeat / skip rows */
		$this->db->order_by('inv.inv_id', 'asc');

		if (isset($requestdata['start']) && isset($requestdata['length']) && $requestdata['length'] > 0) {
			$this->db->limit((int) $requestdata['length'], (int) $requestdata['start']);
		} elseif ($type == 'row') {
			$this->db->limit(1);
		}

		$ids = array_column($this->db->get()->result_array(), 'inv_id');
		if (count($ids) == 0) return [];

		/* Step 2: same select / joins as getInvoiceList, only for this page's ids */
		$this->db->select('inv.*, ud.name, ud.surname, ud.vat_vendor');
		$this->db->from('invoice inv');
		$this->db->join('users_detail ud', 'ud.user_id=inv.user_id', 'left');
		$this->db->where_in('inv.inv_id', array_unique($ids));
		$this->db->order_by('FIELD(inv.inv_id, '.implode(',', array_map('intval', array_unique($ids))).')', '', false);

		$query = $this->db->get();

		if ($type == 'row') 	return $query->row_array();
		return $query->result_array();
	}



	public function action2($data)

	{

		$id	= $data['editid'];

		$request1['status'] = $data['status'];

		if (isset($data['invoicedate']) && $data['invoicedate'] != '1970-01-01') $request1['invoice_date'] = date('Y-m-d', strtotime($data['invoicedate']));

		if (isset($data['invoice_no'])) $request1['invoice_no'] = $data['invoice_no'];

		if (isset($data['total_cost'])) $request1['total_cost'] = $data['total_cost'];

		if (isset($data['vat'])) $request1['vat'] = $data['vat'];

		if (isset($data['internal_inv'])) $request1['internal_inv'] = $data['internal_inv'];

		if (isset($request1)) {

			$userdata = $this->db->update('invoice', $request1, ['inv_id' => $id]);
		}



		if (isset($data['total_cost'])) $request2['cost_value'] = $data['total_cost'];

		if (isset($data['vat'])) $request2['vat'] = $data['vat'];

		if (isset($data['total'])) $request2['total_due'] = $data['total'];

		if (isset($request2)) {

			$userdata = $this->db->update('coc_orders', $request2, ['inv_id' => $id]);
		}





		return $userdata;
	}



	public function invoicenovalidation($data)

	{

		$id 	= $data['id'];

		$invoiceno 	= $data['invoice_no'];

		$this->db->where('invoice_no', $invoiceno);

		if (isset($data['userid'])) $this->db->where('user_id', $data['userid']);

		if ($id != '') $this->db->where('inv_id !=', $id);

		$query = $this->db->get('invoice');



		if ($query->num_rows() > 0) {

			return 'false';
		} else {

			return 'true';
		}
	}





	public function action($data)

	{

		$this->db->trans_begin();



		$userid			= 	$this->getUserID();

		$datetime		= 	date('Y-m-d H:i:s');

		$id				= 	$data['id'];


		// echo "<pre>";print_r($data);exit();
		if (isset($data['email'])) 				$request1['email'] 				= $data['email'];

		//if(isset($data['password'])) 			$request1['password_raw'] 		= $data['password'];

		if (isset($data['password'])) 			$request1['password'] 			= md5($data['password']);

		if (isset($data['status'])) 				$request1['status'] 			= $data['status'];

		$request1['mailstatus'] = '1';

		$request1['status'] 					= isset($data['status']) ? $data['status'] : '2';



		if (isset($request1)) {

			if ($id == '') {

				$request1['type']	 		= '5';

				$request1['created_at']		= 	date('Y-m-d H:i:s');



				$userdata = $this->db->insert('users', $request1);

				$id = $this->db->insert_id();
			} else {

				$request1['updated_at']		= 	date('Y-m-d H:i:s');

				$userdata = $this->db->update('users', $request1, ['id' => $id]);
			}
		}



		if (isset($id)) 							$request0['user_id'] 			= $id;

		if (isset($data['allowed'])) 			$request0['allocation_allowed']	= $data['allowed'];

		if (isset($data['auditstatus'])) 		$request0['status'] 			= $data['auditstatus'];



		if (isset($request0)) {

			$auditoravaid			= $data['auditoravaid'];

			if ($auditoravaid == '') {

				$request0['created_at'] 		= $datetime;

				$auditoravaid1 = $this->db->insert('auditor_availability', $request0);
			} else {

				$request0['updated_at'] 		= $datetime;

				$auditoravaid1 = $this->db->update('auditor_availability', $request0, ['id' => $auditoravaid]);
			}
		}





		if (isset($data['name'])) 				$request2['name'] 				= $data['name'];

		if (isset($data['surname'])) 			$request2['surname'] 			= $data['surname'];

		if (isset($data['company_name'])) 		$request2['company_name'] 		= $data['company_name'];

		if (isset($data['reg_no'])) 				$request2['reg_no'] 			= $data['reg_no'];

		if (isset($data['vat_no'])) 				$request2['vat_no'] 			= $data['vat_no'];



		$request2['vat_vendor'] 				= isset($data['vat_vendor']) ? $data['vat_vendor'] : '0';



		if (isset($data['billing_email'])) 		$request2['billing_email'] 		= $data['billing_email'];

		if (isset($data['billing_contact'])) 	$request2['billing_contact'] 	= $data['billing_contact'];

		if (isset($data['work_phone'])) 			$request2['work_phone'] 		= $data['work_phone'];

		if (isset($data['mobile_phone'])) 		$request2['mobile_phone'] 		= $data['mobile_phone'];

		if (isset($data['file1'])) 				$request2['file1'] 				= $data['file1'];

		if (isset($data['file2'])) 				$request2['file2'] 				= $data['file2'];

		if (isset($data['idno'])) 				$request2['identity_no'] 		= $data['idno'];

		/* new line thilip 24/01/2023*/
		if (isset($data['gender'])) 				$request2['gender'] 			= $data['gender'];
		/* end line 24/01/2023*/
		if (isset($data['installationtype'])) {
			$request2['installationtype'] 		= implode(',', $data['installationtype']);
		} else {
			$request2['installationtype'] 		= '';
		}

		if (isset($data['specialisations'])) {
			$request2['specialisationtype'] 	= implode(',', $data['specialisations']);
		} else {
			$request2['specialisationtype'] 	= '';
		}

		if (isset($data['user_reg_no'])) 	$request2['user_reg_no'] 		= $data['user_reg_no'];

		if (isset($request2)) {

			$request2['user_id'] 	= $id;

			$userdetailid			= $data['userdetailid'];



			if ($userdetailid == '') {

				$userdetaildata = $this->db->insert('users_detail', $request2);
			} else {

				$userdetaildata = $this->db->update('users_detail', $request2, ['id' => $userdetailid]);
			}
		}





		if (isset($data['address'])) 			$request3['address'] 		= $data['address'];

		if (isset($data['province'])) 			$request3['province'] 		= $data['province'];

		if (isset($data['city'])) 				$request3['city'] 			= $data['city'];

		if (isset($data['suburb'])) 				$request3['suburb'] 		= $data['suburb'];

		if (isset($data['postal_code'])) 		$request3['postal_code'] 	= $data['postal_code'];



		if (isset($request3)) {

			$request3['user_id'] 	= $id;

			$request3['type'] 		= '3';

			$useraddressid			= $data['useraddressid'];



			if ($useraddressid == '') {

				$useraddressdata = $this->db->insert('users_address', $request3);
			} else {

				$useraddressdata = $this->db->update('users_address', $request3, ['id' => $useraddressid]);
			}
		}





		if (isset($data['bank_name'])) 				$request4['bank_name'] 		= $data['bank_name'];

		if (isset($data['branch_code'])) 			$request4['branch_code'] 	= $data['branch_code'];

		if (isset($data['account_name'])) 			$request4['account_name'] 	= $data['account_name'];

		if (isset($data['account_no'])) 				$request4['account_no'] 	= $data['account_no'];

		if (isset($data['account_type'])) 			$request4['account_type'] 	= $data['account_type'];





		if (isset($request4)) {

			$request4['user_id'] 	= $id;

			$userbankid				= $data['userbankid'];



			if ($userbankid == '') {

				$userbankdata = $this->db->insert('users_bank', $request4);
			} else {

				$userbankdata = $this->db->update('users_bank', $request4, ['id' => $userbankid]);
			}
		}



		if (isset($data['area']) && count($data['area'])) {

			$auditorids = array_column($data['area'], 'id');

			$this->db->where('user_id', $id)->where_not_in('id', $auditorids)->delete('users_auditor_area');



			foreach ($data['area'] as $key => $request5) {

				$request5['user_id'] = $id;



				if ($request5['id'] == '') {

					$usersarea = $this->db->insert('users_auditor_area', $request5);
				} else {

					$usersarea = $this->db->update('users_auditor_area', $request5, ['id' => $request5['id']]);
				}
			}
		} else {

			$this->db->where('user_id', $id)->delete('users_auditor_area');
		}
		/*** Exclude Plumbers - 01/10/2022 ***/
		if (isset($data['plumber']) && count($data['plumber'])) {
			$plumberdata['plumbers'] = implode(',', $data['plumber']);

			$this->db->select('*')->from('auditor_exclude_plumbers')->where('auditor_id', $id);
			$query = $this->db->get();

			if (!empty($query->result_array())) {
				$usersarea = $this->db->update('auditor_exclude_plumbers', $plumberdata, ['auditor_id' => $id]);
			} else {
				$plumberdata['auditor_id'] = $id;
				$usersarea = $this->db->insert('auditor_exclude_plumbers', $plumberdata);
			}
		} else
			$this->db->where('auditor_id', $id)->delete('auditor_exclude_plumbers');
		/*** End ***/


		if ((!isset($userdata) && !isset($userdetaildata) && !isset($useraddressdata) && !isset($userbankdata) && !isset($usersarea)) && $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}



	public function profileAction($data)

	{

		$this->db->trans_begin();



		$userid			= 	$this->getUserID();

		$datetime		= 	date('Y-m-d H:i:s');

		$id				= 	$data['id'];



		if (isset($data['email'])) 				$request1['email'] 				= $data['email'];

		//if(isset($data['password'])) 			$request1['password_raw'] 		= $data['password'];

		if (isset($data['password'])) 			$request1['password'] 			= md5($data['password']);

		if (isset($data['status'])) 				$request1['status'] 			= $data['status'];





		if (isset($request1)) {

			if ($id == '') {

				$request1['type']	 		= '5';

				$request1['created_at']		= 	date('Y-m-d H:i:s');



				$userdata = $this->db->insert('users', $request1);

				$id = $this->db->insert_id();
			} else {

				$request1['updated_at']		= 	date('Y-m-d H:i:s');

				$userdata = $this->db->update('users', $request1, ['id' => $id]);
			}
		}



		if (isset($id)) 							$request0['user_id'] 			= $id;

		if (isset($data['allowed'])) 			$request0['allocation_allowed']	= $data['allowed'];

		if (isset($data['auditstatus'])) 			$request0['status'] 			= $data['auditstatus'];



		if (isset($request0)) {

			$auditoravaid			= $data['auditoravaid'];

			if ($auditoravaid == '') {

				$request0['created_at'] 		= $datetime;

				$auditoravaid1 = $this->db->insert('auditor_availability', $request0);
			} else {

				$request0['updated_at'] 		= $datetime;

				$auditoravaid1 = $this->db->update('auditor_availability', $request0, ['id' => $auditoravaid]);
			}
		}





		if (isset($data['name'])) 				$request2['name'] 				= $data['name'];

		if (isset($data['surname'])) 			$request2['surname'] 			= $data['surname'];

		if (isset($data['company_name'])) 		$request2['company_name'] 		= $data['company_name'];

		if (isset($data['reg_no'])) 				$request2['reg_no'] 			= $data['reg_no'];

		if (isset($data['vat_no'])) 				$request2['vat_no'] 			= $data['vat_no'];



		$request2['vat_vendor'] 				= isset($data['vat_vendor']) ? $data['vat_vendor'] : '0';



		if (isset($data['billing_email'])) 		$request2['billing_email'] 		= $data['billing_email'];

		if (isset($data['billing_contact'])) 	$request2['billing_contact'] 	= $data['billing_contact'];

		if (isset($data['work_phone'])) 			$request2['work_phone'] 		= $data['work_phone'];

		if (isset($data['mobile_phone'])) 		$request2['mobile_phone'] 		= $data['mobile_phone'];

		if (isset($data['file1'])) 				$request2['file1'] 				= $data['file1'];

		if (isset($data['file2'])) 				$request2['file2'] 				= $data['file2'];

		if (isset($data['idno'])) 				$request2['identity_no'] 		= $data['idno'];



		if (isset($request2)) {

			$request2['user_id'] 	= $id;

			$userdetailid			= $data['userdetailid'];



			if ($userdetailid == '') {

				$userdetaildata = $this->db->insert('users_detail', $request2);
			} else {

				$userdetaildata = $this->db->update('users_detail', $request2, ['id' => $userdetailid]);
			}
		}





		if (isset($data['address'])) 			$request3['address'] 		= $data['address'];

		if (isset($data['province'])) 			$request3['province'] 		= $data['province'];

		if (isset($data['city'])) 				$request3['city'] 			= $data['city'];

		if (isset($data['suburb'])) 				$request3['suburb'] 		= $data['suburb'];

		if (isset($data['postal_code'])) 		$request3['postal_code'] 	= $data['postal_code'];



		if (isset($request3)) {

			$request3['user_id'] 	= $id;

			$request3['type'] 		= '3';

			$useraddressid			= $data['useraddressid'];



			if ($useraddressid == '') {

				$useraddressdata = $this->db->insert('users_address', $request3);
			} else {

				$useraddressdata = $this->db->update('users_address', $request3, ['id' => $useraddressid]);
			}
		}





		if (isset($data['bank_name'])) 				$request4['bank_name'] 		= $data['bank_name'];

		if (isset($data['branch_code'])) 			$request4['branch_code'] 	= $data['branch_code'];

		if (isset($data['account_name'])) 			$request4['account_name'] 	= $data['account_name'];

		if (isset($data['account_no'])) 				$request4['account_no'] 	= $data['account_no'];

		if (isset($data['account_type'])) 			$request4['account_type'] 	= $data['account_type'];





		if (isset($request4)) {

			$request4['user_id'] 	= $id;

			$userbankid				= $data['userbankid'];



			if ($userbankid == '') {

				$userbankdata = $this->db->insert('users_bank', $request4);
			} else {

				$userbankdata = $this->db->update('users_bank', $request4, ['id' => $userbankid]);
			}
		}



		if (isset($data['area']) && count($data['area'])) {

			$auditorids = array_column($data['area'], 'id');

			$this->db->where('user_id', $id)->where_not_in('id', $auditorids)->delete('users_auditor_area');



			foreach ($data['area'] as $key => $request5) {

				$request5['user_id'] = $id;



				if ($request5['id'] == '') {

					$usersarea = $this->db->insert('users_auditor_area', $request5);
				} else {

					$usersarea = $this->db->update('users_auditor_area', $request5, ['id' => $request5['id']]);
				}
			}
		} else {

			$this->db->where('user_id', $id)->delete('users_auditor_area');
		}



		if ((!isset($userdata) && !isset($userdetaildata) && !isset($useraddressdata) && !isset($userbankdata) && !isset($usersarea)) && $this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}


	public function getReviewList($type, $requestdata = [])
	{

		$this->db->select('ar.*,rs.statement statementname,rl.findings findings,i.name installationtypename,s.name subtypename,concat(ad.name, " ", ad.surname) auditorname');

		$this->db->from('auditor_review ar');

		$this->db->join('report_statements rs', 'rs.id=ar.statement', 'left');

		$this->db->join('report_listing rl', 'rl.id=ar.findings', 'left');

		$this->db->join('installationtype i', 'i.id=ar.installationtype', 'left');

		$this->db->join('installationsubtype s', 's.id=ar.subtype', 'left');

		$this->db->join('users_detail ad', 'ad.user_id=ar.auditor_id', 'left');

		$this->db->join('custom c4', 'c4.c_id=ar.reviewtype and c4.type="4"', 'left');



		if (isset($requestdata['id'])) 			$this->db->where('ar.id', $requestdata['id']);

		if (isset($requestdata['coc_id'])) 		$this->db->where('ar.coc_id', $requestdata['coc_id']);

		if (isset($requestdata['reviewtype'])) 	$this->db->where('ar.reviewtype', $requestdata['reviewtype']);

		if (isset($requestdata['auditorid'])) 	$this->db->where('ar.auditor_id', $requestdata['auditorid']);

		if (isset($requestdata['plumberid'])) 	$this->db->where('ar.plumber_id', $requestdata['plumberid']);

		if (isset($requestdata['status'])) 		$this->db->where('ar.status', $requestdata['status']);

		if (isset($requestdata['evidence_status'])) $this->db->where('ar.evidence_status', $requestdata['evidence_status']);



		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];



			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];

				$this->db->group_start();

				if ($page == 'adminaudithistroy') {

					$this->db->like('DATE_FORMAT(ar.created_at,"%d-%m-%Y")', $searchvalue, 'both');

					$this->db->or_like('ad.name', $searchvalue, 'both');

					$this->db->or_like('i.name', $searchvalue, 'both');

					$this->db->or_like('s.name', $searchvalue, 'both');

					$this->db->or_like('rl.statement', $searchvalue, 'both');

					$this->db->or_like('c4.name', $searchvalue, 'both');
				}

				$this->db->group_end();
			}
		}

		if (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '') {

			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];

				if ($page == 'adminaudithistroy') {

					$column = ['ar.created_at', 'ad.name', 'i.name', 's.name', 'rl.statement', 'c4.name'];

					$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
				}
			}
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}


	public function actionReview($data)

	{

		$this->db->trans_begin();



		$userid			= 	$this->getUserID();

		$id 			= 	$data['id'];

		$datetime		= 	date('Y-m-d H:i:s');



		$request		=	[

			'updated_at' 		=> $datetime,

			'updated_by' 		=> $userid

		];



		if (isset($data['cocid']))		 				$request['coc_id'] 				= $data['cocid'];

		if (isset($data['auditorid']))		 			$request['auditor_id'] 			= $data['auditorid'];

		if (isset($data['plumberid']))					$request['plumber_id'] 			= $data['plumberid'];

		if (isset($data['reviewtype']))		 			$request['reviewtype'] 			= $data['reviewtype'];

		if (isset($data['favourites'])) 				$request['favourites'] 			= $data['favourites'];

		if (isset($data['installationtype'])) 			$request['installationtype'] 	= $data['installationtype'];

		if (isset($data['subtype'])) 					$request['subtype'] 			= $data['subtype'];

		if (isset($data['statement'])) 					$request['statement'] 			= $data['statement'];

		if (isset($data['finding'])) 					$request['findings'] 			= $data['finding'];

		if (isset($data['reference'])) 					$request['reference'] 			= $data['reference'];

		if (isset($data['link'])) 						$request['link'] 				= $data['link'];

		if (isset($data['comments'])) 					$request['comments'] 			= $data['comments'];

		if (isset($data['file'])) 						$request['file'] 				= implode(',', $data['file']);

		if (isset($data['incompletepoint'])) 			$request['incomplete_point'] 	= $data['incompletepoint'];

		if (isset($data['completepoint'])) 				$request['complete_point'] 		= $data['completepoint'];

		if (isset($data['cautionarypoint'])) 			$request['cautionary_point'] 	= $data['cautionarypoint'];

		if (isset($data['complimentpoint'])) 			$request['compliment_point'] 	= $data['complimentpoint'];

		if (isset($data['noauditpoint'])) 				$request['noaudit_point'] 		= $data['noauditpoint'];

		if (isset($data['point'])) 						$request['point'] 				= $data['point'];

		if (isset($data['point'])) 						$request['reportlisting_point'] = $data['point'];

		if (isset($data['status'])) 						$request['status'] 				= $data['status'];



		if (isset($data['reviewreason'])) 				$request['reason'] 				= $data['reviewreason'];

		if (isset($data['image2'])) 						$request['image2'] 				= $data['image2'];



		if ($id == '') {

			$request['created_at'] = $datetime;

			$request['created_by'] = $userid;

			$this->db->insert('auditor_review', $request);

			$insertid = $this->db->insert_id();
		} else {
			/* 08/11/2022 */
			if (!isset($data['file']) && (isset($data['no_image']) && ($data['no_image'] == '1')))
				$request['file'] = '';

			$this->db->update('auditor_review', $request, ['id' => $id]);

			$insertid = $id;
		}



		if (isset($data['refixperiod']) && isset($data['status'])) {

			$list = $this->getReviewList('row', ['id' => $insertid]);



			if ($list['reviewtype'] == '1') {

				$reviewstatus			= $data['status'];

				$listrefixdate 			= $list['refix_date'];



				if ($listrefixdate == '' && $reviewstatus == '0') {

					$refixdate 			= date('Y-m-d', strtotime(date('d-m-Y') . ' +' . $data['refixperiod'] . 'days'));

					$this->db->update('auditor_review', ['refix_date' => $refixdate], ['id' => $insertid]);
				}



				/*

				$reviewstatus			= $data['status'];

				$refixdate 				= date('Y-m-d', strtotime(date('d-m-Y').' +'.$data['refixperiod'].'days'));

				$refixcompletedate 		= date('Y-m-d');

				

				$listrefixdate 			= $list['refix_date'];

				$listrefixcompletedate 	= $list['refix_complete_date'];

				

				if((($listrefixdate!='' && $listrefixcompletedate!='') || ($listrefixdate=='' && $listrefixcompletedate=='')) && $reviewstatus=='0'){

					$this->db->update('auditor_review', ['refix_date' => $refixdate, 'refix_complete_date' => NULL], ['id' => $insertid]);

				}elseif($listrefixdate!='' && $listrefixcompletedate=='' && $reviewstatus=='1'){

					$this->db->update('auditor_review', ['refix_complete_date' => $refixcompletedate], ['id' => $insertid]);

				}

				*/
			}
		}



		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return $insertid;
		}
	}



	public function action_Auditonhold($data)

	{
		$this->db->select('MAX(refix_date) as refixDate')->from('auditor_review')->where('coc_id', $data['cocid']);
		$query = $this->db->get();
		$refixDate = $query->row_array();


		$currentDate = new DateTime(date('Y-m-d'));
		$refix_date = new DateTime($refixDate['refixDate']);

		$difference = $currentDate->diff($refix_date);

		//echo '<pre>';print_r($difference);

		if (($difference->days > 0) && ($difference->days <= $data['default_refix'])) {
			$data['refixdays'] = $data['refixdays'] + $difference->days;
		}

		if (isset($data['datetime']))		 				$request['onhold_setdate'] 	= $data['datetime'];
		if (isset($data['refixdays']))		 				$request['onhold_days'] 	= $data['refixdays'];
		if (isset($data['reason']))		 					$request['reason'] 			= $data['reason'];
		if (isset($data['hold']))		 					$request['hold'] 			= $data['hold'];

		$refix_days = date('Y-m-d', strtotime($request['onhold_setdate'] . '+ ' . $request['onhold_days'] . 'days'));

		$auditstatus = '5';

		$result1 = $this->db->update('stock_management', ['audit_status' => $auditstatus], ['id' => $data['cocid']]);

		$result2 = $this->db->update('auditor_review', ['refix_date' => $refix_days], ['coc_id' => $data['cocid']]);

		$result = $this->db->update('auditor_statement', $request, ['id' => $data['id']]);

		return $result;

		/* Existing Code - 24/03/2023 */
		/*if(isset($data['datetime']))		 				$request['onhold_setdate'] 				= $data['datetime'];

		if(isset($data['refixdays']))		 				$request['onhold_days'] 				= $data['refixdays'] + $data['default_refix']; // onhold calculation

		if(isset($data['reason']))		 				$request['reason'] 				= $data['reason'];

		if(isset($data['hold']))		 				$request['hold'] 				= $data['hold'];

		$refix_days = date('Y-m-d', strtotime($request['onhold_setdate'].'+ '.$request['onhold_days'].'days'));

        $auditstatus ='5';

		$result1 =$this->db->update('stock_management',['audit_status' => $auditstatus], ['id' => $data['cocid']]);

		$result2 =$this->db->update('auditor_review',['refix_date' => $refix_days], ['coc_id' => $data['cocid']]);

		$result = $this->db->update('auditor_statement', $request, ['id' => $data['id']]); 

		return $result;*/
	}



	public function deleteReview($id)

	{

		return $this->db->where('id', $id)->delete('auditor_review');
	}





	public function getReviewRating($type, $requestdata = [])

	{

		$this->db->select('*');

		$this->db->from('auditor_rating');



		if (isset($requestdata['id'])) 			$this->db->where('id', $requestdata['id']);

		if (isset($requestdata['cocid'])) 		$this->db->where('coc_id', $requestdata['cocid']);

		if (isset($requestdata['auditorid'])) 	$this->db->where('auditor_id', $requestdata['auditorid']);

		if (isset($requestdata['plumberid'])) 	$this->db->where('plumber_id', $requestdata['plumberid']);



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}



	public function actionReviewRating($data)

	{

		$this->db->trans_begin();



		$userid			= 	$this->getUserID();

		$datetime		= 	date('Y-m-d H:i:s');



		$request		=	[

			'plumber_id' 		=> $userid,

			'created_at' 		=> $datetime,

			'created_by' 		=> $userid,

			'updated_at' 		=> $datetime,

			'updated_by' 		=> $userid

		];



		if (isset($data['cocid']))		 				$request['coc_id'] 				= $data['cocid'];

		if (isset($data['auditorid']))		 			$request['auditor_id'] 			= $data['auditorid'];

		if (isset($data['rating'])) 						$request['rating'] 				= $data['rating'];

		if (isset($data['comments'])) 					$request['comments'] 			= $data['comments'];



		$this->db->insert('auditor_rating', $request);

		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}



	/**
	 * 23-11-2026 perf: same result as the old version (commented below), 3 queries instead of 9.
	 * Each query groups the counts that used the same tables and joins:
	 *   1. stock_management                                        -> count, openaudits
	 *   2. auditor_review + auditor_statement (count(ar.id))       -> total, refixincomplete, refixcomplete, noaudit
	 *   3. auditor_review + stock_management (+ auditor_statement) -> refixincompletestats, cautionary, compliment (COUNT DISTINCT)
	 * Filters and their quirks are kept as they were (e.g. ratioc_date only applies to 'count',
	 * startDate/endDate only to 'refixincomplete').
	 */
	public function getReviewHistoryCount($requestdata = [])
	{
		$startDate = isset($requestdata['startDate']) ? $requestdata['startDate'] : '';
		$endDate   = isset($requestdata['endDate']) ? $requestdata['endDate'] : '';

		/* stock_management filters (old $plumberdata1 + $auditordata1) */
		$smwhere = ['1 = 1'];
		if (isset($requestdata['plumberid'])) {
			$smwhere[] = 'user_id = ' . $this->db->escape($requestdata['plumberid']);
			$smwhere[] = "auditorid != '0'";
		}
		if (isset($requestdata['auditorid'])) $smwhere[] = 'auditorid = ' . $this->db->escape($requestdata['auditorid']);
		$countcase = isset($requestdata['ratioc_date']) ? 'audit_allocation_date >= ' . $this->db->escape($requestdata['ratioc_date']) : '1 = 1';

		/* auditor_review filters (old $plumberdata2 + $auditordata2) */
		$arwhere = ['1 = 1'];
		if (isset($requestdata['plumberid'])) $arwhere[] = 'ar.plumber_id = ' . $this->db->escape($requestdata['plumberid']);
		if (isset($requestdata['auditorid'])) $arwhere[] = 'ar.auditor_id = ' . $this->db->escape($requestdata['auditorid']);
		$refixdate = (!empty($startDate) && !empty($endDate))
			? ' AND ast.auditcompletedate >= ' . $this->db->escape($startDate) . ' AND ast.auditcompletedate <= ' . $this->db->escape($endDate)
			: '';

		$stock = $this->db->query("
			SELECT
				COUNT(CASE WHEN " . $countcase . " THEN id END) AS count,
				COUNT(CASE WHEN audit_status IN ('2','3','5','7','6') THEN id END) AS openaudits
			FROM stock_management
			WHERE " . implode(' AND ', $smwhere)
		)->row_array();

		$review = $this->db->query("
			SELECT
				COUNT(ar.id) AS total,
				COUNT(CASE WHEN ar.reviewtype = '1' AND ar.status = '0'" . $refixdate . " THEN ar.id END) AS refixincomplete,
				COUNT(CASE WHEN ar.reviewtype = '1' AND ar.status = '1' THEN ar.id END) AS refixcomplete,
				COUNT(CASE WHEN ar.reviewtype = '4' THEN ar.id END) AS noaudit
			FROM auditor_review ar
			LEFT JOIN auditor_statement ast ON ast.coc_id = ar.coc_id
			WHERE " . implode(' AND ', $arwhere)
		)->row_array();

		$completed = $this->db->query("
			SELECT
				COUNT(DISTINCT CASE WHEN ar.reviewtype = '1' AND ar.status != 0 AND astt.auditcompletedate IS NOT NULL AND astt.auditcompletedate != '' THEN ar.coc_id END) AS refixincompletestats,
				COUNT(DISTINCT CASE WHEN ar.reviewtype = '2' THEN ar.coc_id END) AS cautionary,
				COUNT(DISTINCT CASE WHEN ar.reviewtype = '3' THEN ar.coc_id END) AS compliment
			FROM auditor_review ar
			LEFT JOIN stock_management sm ON sm.id = ar.coc_id
			LEFT JOIN auditor_statement astt ON astt.coc_id = ar.coc_id
			WHERE sm.audit_status IN ('1','4') AND " . implode(' AND ', $arwhere)
		)->row_array();

		return [
			'count' 				=> $stock['count'],
			'openaudits' 			=> $stock['openaudits'],
			'total' 				=> $review['total'],
			'refixincomplete' 		=> $review['refixincomplete'],
			'refixincompletestats' 	=> $completed['refixincompletestats'],
			'refixcomplete' 		=> $review['refixcomplete'],
			'cautionary' 			=> $completed['cautionary'],
			'compliment' 			=> $completed['compliment'],
			'noaudit' 				=> $review['noaudit']
		];
	}

	//[23-11-2026 perf - replaced by the 3-query version above]
	// public function getReviewHistoryCount($requestdata = [])
	// 
	// {
	// // print_r($requestdata);exit();
	// $plumberdata1 = isset($requestdata['plumberid']) ? ['user_id' => $requestdata['plumberid'], 'auditorid !=' => '0'] : [];
	// $ratioc_date  = isset($requestdata['ratioc_date']) ? ['audit_allocation_date >=' => $requestdata['ratioc_date']] : [];
	// 
	// $auditordata1 = isset($requestdata['auditorid']) ? ['auditorid' => $requestdata['auditorid']] : [];
	// 
	// $plumberdata2 = isset($requestdata['plumberid']) ? ['ar.plumber_id' => $requestdata['plumberid']] : [];
	// 
	// $auditordata2 = isset($requestdata['auditorid']) ? ['ar.auditor_id' => $requestdata['auditorid']] : [];
	// 
	// $startDate = isset($requestdata['startDate']) ? $requestdata['startDate'] : '';
	// $endDate = isset($requestdata['endDate']) ? $requestdata['endDate'] : '';
	// 
	// 
	// 
	// $count = $this->db->select('count(id) as count')->where($plumberdata1 + $auditordata1 + $ratioc_date)->get('stock_management')->row_array();
	// 
	// // print_r($count);exit();
	// // echo $this->db->last_query();
	// 
	// 
	// $openaudits = 	$this->db->select('count(id) as count')
	// 
	// ->group_start()
	// 
	// ->where(['audit_status' => '2'])
	// 
	// ->or_where(['audit_status' => '3'])
	// 
	// ->or_where(['audit_status' => '5'])
	// ->or_where(['audit_status' => '7'])
	// ->or_where(['audit_status' => '6'])/* New Audit Status*/
	// 
	// ->group_end()
	// 
	// ->where(['1' => '1'] + $plumberdata1 + $auditordata1)
	// 
	// ->get('stock_management')
	// 
	// ->row_array();
	// 
	// 
	// 
	// $total 	= 	$this->db->select('count(ar.id) as count')
	// 
	// ->join('auditor_statement as', 'as.coc_id=ar.coc_id', 'left')
	// 
	// ->where(['1' => '1'] + $plumberdata2 + $auditordata2)
	// 
	// ->get('auditor_review ar')
	// 
	// ->row_array();
	// 
	// 
	// 
	// $refixincomplete = $this->db->select('count(ar.id) as count')
	// ->from('auditor_review ar')
	// ->join('auditor_statement ast', 'ast.coc_id=ar.coc_id', 'left')
	// ->where(['ar.reviewtype' => '1', 'ar.status' => '0'] + $plumberdata2 + $auditordata2);
	// 
	// if (!empty($startDate) && !empty($endDate)) {
	// $this->db->where('ast.auditcompletedate >=', $startDate);
	// $this->db->where('ast.auditcompletedate <=', $endDate);
	// }
	// 
	// $refixincomplete = $this->db->get()->row_array();
	// 
	// 
	// 
	// 
	// $refixincompletestats 	= 	$this->db->select('COUNT(DISTINCT ar.coc_id) as count')
	// 
	// ->from('auditor_review ar')
	// ->join('stock_management ast', 'ast.id = ar.coc_id', 'left')
	// 
	// ->join('auditor_statement astt', 'astt.coc_id=ar.coc_id', 'left')
	// ->where('ar.reviewtype', '1')
	// ->where('ar.status !=', 0)
	// 
	// ->where_in('ast.audit_status', ['1', '4'])
	// ->where($plumberdata2)
	// ->where($auditordata2)
	// 
	// ->where('astt.auditcompletedate IS NOT NULL', null, false)
	// ->where('astt.auditcompletedate !=', '')
	// 
	// ->get()
	// ->row_array();
	// 
	// 
	// 
	// 
	// 
	// $refixcomplete 		= 	$this->db->select('count(ar.id) as count')
	// 
	// ->join('auditor_statement as', 'as.coc_id=ar.coc_id', 'left')
	// 
	// ->where(['ar.reviewtype' => '1', 'ar.status' => '1'] + $plumberdata2 + $auditordata2)
	// 
	// ->get('auditor_review ar')
	// 
	// ->row_array();
	// 
	// // $cautionary         =   $this->db->select('count(ar.id) as count')
	// 
	// //                     ->join('auditor_statement as', 'as.coc_id=ar.coc_id', 'left')
	// 
	// //                     ->where(['ar.reviewtype' => '2']+$plumberdata2+$auditordata2)
	// 
	// //                     ->get('auditor_review ar')
	// 
	// //                     ->row_array();
	// 
	// 
	// 
	// $cautionary = $this->db
	// ->select('COUNT(DISTINCT ar.coc_id) as count')
	// ->from('auditor_review ar')
	// ->join('stock_management ast', 'ast.id = ar.coc_id', 'left')
	// ->where('ar.reviewtype', '2')
	// ->where_in('ast.audit_status', ['1', '4'])
	// ->where($plumberdata2)
	// ->where($auditordata2)
	// ->get()
	// ->row_array();
	// 
	// 
	// // $compliment 		= 	$this->db->select('count(ar.id) as count')
	// 
	// // 	->join('auditor_statement as', 'as.coc_id=ar.coc_id', 'left')
	// 
	// // 	->where(['ar.reviewtype' => '3'] + $plumberdata2 + $auditordata2)
	// 
	// // 	->get('auditor_review ar')
	// 
	// // 	->row_array();
	// 
	// // 	$compliment = $this->db
	// // ->select('COUNT(DISTINCT ar.coc_id) as count')
	// // ->join('auditor_statement as', 'as.coc_id = ar.coc_id', 'left')
	// // ->where([
	// //     'ar.reviewtype' => '3',
	// //     'as.auditcomplete' => 1
	// // ] + $plumberdata2 + $auditordata2)
	// // ->get('auditor_review ar')
	// // ->row_array();
	// 
	// $compliment = $this->db
	// ->select('COUNT(DISTINCT ar.coc_id) as count')
	// ->from('auditor_review ar')
	// ->join('stock_management ast', 'ast.id = ar.coc_id', 'left')
	// ->where('ar.reviewtype', '3')
	// ->where_in('ast.audit_status', ['1', '4'])
	// ->where($plumberdata2)
	// ->where($auditordata2)
	// ->get()
	// ->row_array();
	// 
	// 
	// 
	// $noaudit 			= 	$this->db->select('count(ar.id) as count')
	// 
	// ->join('auditor_statement as', 'as.coc_id=ar.coc_id', 'left')
	// 
	// ->where(['ar.reviewtype' => '4'] + $plumberdata2 + $auditordata2)
	// 
	// ->get('auditor_review ar')
	// 
	// ->row_array();
	// 
	// 
	// 
	// $result = [
	// 
	// 'count' => $count['count'],
	// 
	// 'openaudits' => $openaudits['count'],
	// 
	// 'total' => $total['count'],
	// 
	// 'refixincomplete' => $refixincomplete['count'],
	// 
	// 'refixincompletestats' => $refixincompletestats['count'],
	// 
	// 'refixcomplete' => $refixcomplete['count'],
	// 
	// 'cautionary' => $cautionary['count'],
	// 
	// 'compliment' => $compliment['count'],
	// 
	// 'noaudit' => $noaudit['count']
	// 
	// ];
	// 
	// 
	// 
	// return $result;
	// }



	public function getReviewHistory2Count($requestdata = [])

	{

		$plumberid = $requestdata['plumberid'];



		$developmental = $this->db->select('sum(points) as count')->where(['user_id' => $plumberid, 'cpd_stream' => '1', 'status' => '1'])->get('cpd_activity_form')->row_array();

		$workbased = $this->db->select('sum(points) as count')->where(['user_id' => $plumberid, 'cpd_stream' => '2', 'status' => '1'])->get('cpd_activity_form')->row_array();

		$individual = $this->db->select('sum(points) as count')->where(['user_id' => $plumberid, 'cpd_stream' => '3', 'status' => '1'])->get('cpd_activity_form')->row_array();



		$result = [

			'developmental' => $developmental['count'],

			'workbased' => $workbased['count'],

			'individual' => $individual['count']

		];



		return $result;
	}

	public function getcpdpoints($type, $requestdata = [])
	{



		$plumberid = $requestdata['plumberid'];

		$this->db->select('t1.*, SUM(t1.points) as count, t2.renewal_date, t2.expirydate');

		$this->db->from('cpd_activity_form t1');

		$this->db->join('users t2', 't2.id = t1.user_id', 'left');

		$this->db->where('t1.user_id', $plumberid);

		$this->db->where('t2.id', $plumberid);

		$this->db->where_in('t1.status', $requestdata['status']);



		if ($requestdata['cpd_stream'] == 'developmental') {

			$this->db->where('t1.cpd_stream', '1');
		} elseif ($requestdata['cpd_stream'] == 'workbased') {

			$this->db->where('t1.cpd_stream', '2');
		} elseif ($requestdata['cpd_stream'] == 'individual') {

			$this->db->where('t1.cpd_stream', '3');
		}



		if ($requestdata['pagestatus'] == '1') {

			$this->db->where('t2.expirydate>=', 't1.created_at', false);
		} elseif ($requestdata['pagestatus'] == '0') {

			$this->db->where('t2.expirydate<=', 't1.created_at', false);
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}





	/*public function admingetcpdpoints($type, $requestdata=[]){



		$datetime = date('Y-m-d H:i:s');

		$plumberid = $requestdata['plumberid'];

		$this->db->select('t1.*, t2.renewal_date, t2.expirydate');

		$this->db->from('cpd_activity_form t1');

		$this->db->join('users t2', 't2.id = t1.user_id', 'left');

		$this->db->where('t1.user_id', $plumberid);

		$this->db->where('t2.id', $plumberid);

		$this->db->where_in('t1.status', $requestdata['status']);



		if ($requestdata['cpd_stream'] =='developmental') {

			$this->db->where('t1.cpd_stream', '1');

		}elseif($requestdata['cpd_stream'] =='workbased'){

			$this->db->where('t1.cpd_stream', '2');

		}elseif($requestdata['cpd_stream'] =='individual'){

			$this->db->where('t1.cpd_stream', '3');

		}



		if ($requestdata['pagestatus'] == '1') {

			// $this->db->where('t2.expirydate>=','t1.created_at', false);

			// $this->db->where('DATE_SUB(t2.expirydate, INTERVAL 1 YEAR)<=',$datetime);

			// $this->db->where('t1.created_at>=', $datetime);

			$this->db->where('t1.created_at >= DATE_SUB(t2.expirydate, INTERVAL 1 YEAR)');

		}elseif($requestdata['pagestatus'] == '0'){

			// $this->db->where('t2.expirydate<=','t1.created_at', false);

			// $this->db->where('DATE_SUB(t2.expirydate, INTERVAL 1 YEAR)<=',$datetime);

			// $this->db->where('t1.created_at<', $datetime);

			$this->db->where('t1.created_at < DATE_SUB(t2.expirydate, INTERVAL 1 YEAR)');

		}



		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		return $result;

	}*/

	public function admingetcpdpoints($type, $requestdata = [])
	{



		$datetime = date('Y-m-d H:i:s');

		$plumberid = $requestdata['plumberid'];

		$this->db->select('t1.*, t2.renewal_date, t2.expirydate');

		$this->db->from('cpd_activity_form t1');

		$this->db->join('users t2', 't2.id = t1.user_id', 'left');

		$this->db->where('t1.user_id', $plumberid);

		$this->db->where('t2.id', $plumberid);

		$this->db->where_in('t1.status', $requestdata['status']);



		if ($requestdata['cpd_stream'] == 'developmental') {

			$this->db->where('t1.cpd_stream', '1');
		} elseif ($requestdata['cpd_stream'] == 'workbased') {

			$this->db->where('t1.cpd_stream', '2');
		} elseif ($requestdata['cpd_stream'] == 'individual') {

			$this->db->where('t1.cpd_stream', '3');
		}



		if ($requestdata['pagestatus'] == '1') {



			/*

			$dbexpirydate = $requestdata['dbexpirydate'];

			$minusoneyear = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));



			$minusoneyearTotime = date('Y-m-d H:i:s', strtotime($minusoneyear));

			$datetimeTotime 	= date('Y-m-d H:i:s', strtotime($datetime));



			if ($minusoneyearTotime > $datetimeTotime) {

				$queryDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($minusoneyear)));

			}elseif($minusoneyearTotime < $datetimeTotime){

				$queryDate = $minusoneyear;

			}else{

				$queryDate = $datetime;

			}

			*/

			// $this->db->where('t1.created_at >=', $queryDate);

			// $this->db->where('t1.cpd_start_date >=', $queryDate);

			$this->db->where('t1.cpd_cycle', '0');
			//$this->db->where('t1.approved_date >', 'DATE_SUB($currentDate , INTERVAL 3 MONTH )');

		} elseif ($requestdata['pagestatus'] == '2') {

			/*

			$dbexpirydate = $requestdata['dbexpirydate'];

			$minusoneyear = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($dbexpirydate)));



			$minusoneyearTotime = date('Y-m-d H:i:s', strtotime($minusoneyear));

			$datetimeTotime 	= date('Y-m-d H:i:s', strtotime($datetime));



			if ($minusoneyearTotime > $datetimeTotime) {

				$queryDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($minusoneyear)));

			}elseif($minusoneyearTotime < $datetimeTotime){

				$queryDate = $minusoneyear;

			}else{

				$queryDate = $datetime;

			}

			*/

			// $this->db->where('t1.created_at <', $queryDate);

			// $this->db->where('t1.cpd_start_date <', $queryDate);

			$this->db->where('t1.cpd_cycle', '1');
		} elseif ($requestdata['pagestatus'] == '3') {

			$this->db->where('t1.cpd_cycle>=', '2');
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}



	/*public function developmental($type, $requestdata=[]){



		$plumberid = $requestdata['plumberid'];



		$this->db->select('t1.*, SUM(t1.points) as count, t2.renewal_date, t2.expirydate');

		$this->db->from('cpd_activity_form t1');

		$this->db->join('users t2', 't2.id = t1.user_id', 'left');

		$this->db->where('t1.user_id', $plumberid);

		$this->db->where('t2.id', $plumberid);

		$this->db->where('t1.cpd_stream', '1');

		$this->db->where_in('t1.status', $requestdata['status']);



		if ($requestdata['pagestatus'] == '1') {

			$this->db->where('t2.expirydate>=','t1.created_at', false);

		}elseif($requestdata['pagestatus'] == '0'){

			$this->db->where('t2.expirydate<=','t1.created_at', false);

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



	public function workbased($type, $requestdata=[]){



		$plumberid = $requestdata['plumberid'];



		$this->db->select('t1.*, SUM(t1.points) as count, t2.renewal_date, t2.expirydate');

		$this->db->from('cpd_activity_form t1');

		$this->db->join('users t2', 't2.id = t1.user_id', 'left');

		$this->db->where('t1.user_id', $plumberid);

		$this->db->where('t2.id', $plumberid);

		$this->db->where('t1.cpd_stream', '2');

		$this->db->where_in('t1.status', $requestdata['status']);



		if ($requestdata['pagestatus'] == '1') {

			$this->db->where('t2.expirydate>=','t1.created_at', false);

		}elseif($requestdata['pagestatus'] == '0'){

			$this->db->where('t2.expirydate<=','t1.created_at', false);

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

	public function individual($type, $requestdata=[]){



		$plumberid = $requestdata['plumberid'];



		$this->db->select('t1.*, SUM(t1.points) as count, t2.renewal_date, t2.expirydate');

		$this->db->from('cpd_activity_form t1');

		$this->db->join('users t2', 't2.id = t1.user_id', 'left');

		$this->db->where('t1.user_id', $plumberid);

		$this->db->where('t2.id', $plumberid);

		$this->db->where('t1.cpd_stream', '3');

		$this->db->where_in('t1.status', $requestdata['status']);



		if ($requestdata['pagestatus'] == '1') {

			$this->db->where('t2.expirydate>=','t1.created_at', false);

		}elseif($requestdata['pagestatus'] == '0'){

			$this->db->where('t2.expirydate<=','t1.created_at', false);

		}



		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}

		return $result;

	}*/





	/*public function actionStatement($data)

	{

		$this->db->trans_begin();

		

		$userid			= 	$this->getUserID();

		$id 			= 	$data['id'];

		$datetime		= 	date('Y-m-d H:i:s');

		

		$request		=	[

			'updated_at' 		=> $datetime,

			'updated_by' 		=> $userid

		];



		if(isset($data['cocid']))		 				$request['coc_id'] 						= $data['cocid'];

		if(isset($data['auditorid']))		 			$request['auditor_id'] 					= $data['auditorid'];

		if(isset($data['plumberid']))		 			$request['plumber_id'] 					= $data['plumberid'];

		if(isset($data['auditdate']))		 			$request['audit_date'] 					= date('Y-m-d', strtotime($data['auditdate']));

		if(isset($data['workmanship'])) 				$request['workmanship'] 				= $data['workmanship'];

		if(isset($data['plumberverification'])) 		$request['plumber_verification'] 		= $data['plumberverification'];

		if(isset($data['cocverification'])) 			$request['coc_verification'] 			= $data['cocverification'];

		if(isset($data['workmanshippoint'])) 			$request['workmanship_point'] 			= $data['workmanshippoint'];

		if(isset($data['plumberverificationpoint']))	$request['plumberverification_point'] 	= $data['plumberverificationpoint'];

		if(isset($data['cocverificationpoint'])) 		$request['cocverification_point'] 		= $data['cocverificationpoint'];

		if(isset($data['reviewpoint'])) 				$request['review_point'] 				= $data['reviewpoint'];

		if(isset($data['point'])) 						$request['point'] 						= $data['point'];

		if(isset($data['reason'])) 						$request['reason'] 						= $data['reason'];

		if(isset($data['reportdate']))		 			$request['reportdate'] 					= date('Y-m-d H:i:s');

		if(isset($data['refuserefix']))		 			$request['refix_refuse'] 				= $data['refuserefix'];

		if(isset($data['auditcomplete']) && isset($data['submit']) && $data['submit']=='submitreport')	$request['auditcomplete'] 		= $data['auditcomplete'];

		if(isset($data['auditcomplete']) && isset($data['submit']) && $data['submit']=='submitreport') 	$request['status'] 				= '1';

		if(isset($data['auditcomplete']) && isset($data['submit']) && $data['submit']=='submitreport') 	$request['auditcompletedate'] 	= date('Y-m-d');



		$request['refixcompletedate'] 	= (isset($data['refixcompletedate']) && $data['refixcompletedate']!='') ? date('Y-m-d', strtotime($data['refixcompletedate'])) : NULL;	

		$request['hold'] 				= (isset($data['hold'])) ? $data['hold'] : '0';

		

		if($id==''){

			$request['created_at'] = $datetime;

			$request['created_by'] = $userid;

			$this->db->insert('auditor_statement', $request);

		}else{

			$this->db->update('auditor_statement', $request, ['id' => $id]);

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

	}*/



	public function actionStatement($data)

	{

		$this->db->trans_begin();



		$userid			= 	$this->getUserID();

		$id 			= 	$data['id'] ?? '';

		$datetime		= 	date('Y-m-d H:i:s');



		$request		=	[

			'updated_at' 		=> $datetime,

			'updated_by' 		=> $userid

		];


		$request1 = [];


		if (isset($data['cocid']))		 				$request['coc_id'] 						= $data['cocid'];

		if (isset($data['auditorid']))		 			$request['auditor_id'] 					= $data['auditorid'];

		if (isset($data['plumberid']))		 			$request['plumber_id'] 					= $data['plumberid'];

		if (isset($data['auditdate']))		 			$request['audit_date'] 					= date('Y-m-d', strtotime($data['auditdate']));

		if (isset($data['workmanship'])) 				$request['workmanship'] 				= $data['workmanship'];

		if (isset($data['plumberverification'])) 		$request['plumber_verification'] 		= $data['plumberverification'];

		if (isset($data['cocverification'])) 			$request['coc_verification'] 			= $data['cocverification'];

		if (isset($data['workmanshippoint'])) 			$request['workmanship_point'] 			= $data['workmanshippoint'];

		if (isset($data['plumberverificationpoint']))	$request['plumberverification_point'] 	= $data['plumberverificationpoint'];

		if (isset($data['cocverificationpoint'])) 		$request['cocverification_point'] 		= $data['cocverificationpoint'];

		if (isset($data['reviewpoint'])) 				$request['review_point'] 				= $data['reviewpoint'];

		if (isset($data['point'])) 						$request['point'] 						= $data['point'];

		if (isset($data['point'])) 						$request['point'] 						= $data['point'];

		if (isset($data['reportdate']))		 			$request['reportdate'] 					= date('Y-m-d H:i:s');


		if (isset($data['reasontext']))		 			$request['admin_comments'] 				= $data['reasontext'];

		if (isset($data['image2']))		 				$request['admin_image'] 				= $data['image2'];

		// if(isset($data['refuserefix']))		 			$request['refix_refuse'] 				= $data['refuserefix'];



		if (isset($data['cocverification_reason']))      $request['coc_incomplete_reason']       = implode(",", $data['cocverification_reason']);

		/* 31/07/2024 */
		if (isset($data['audit_scheduled_date']))		$request1['audit_scheduled_date'] 		= date('Y-m-d', strtotime($data['audit_scheduled_date']));/* New Audit Status*/

		/* added on 06/10/2026 */
		if (isset($data['audit_installation_type'])) 	$request['audit_installation_type'] = $data['audit_installation_type'];

		if(isset($data['general_comments'])) 			$request['general_comments'] = $data['general_comments'];

		if(isset($data['access_granted'])) 				$request['access_granted'] = $data['access_granted'];

		if(isset($data['image'])) 						$request['image'] = $data['image'];

		

		if (isset($data['submit']) && $data['submit'] == 'finalizereport') {

			$buttonstatus = '1';
		} elseif (isset($data['submit']) && $data['submit'] == 'submitreport') {

			$buttonstatus = '2';
		} else {

			$buttonstatus = '0';
		}



		$request['buttonstatus'] 					= $buttonstatus;



		$request['refix_refuse'] 				= (isset($data['refuserefix'])) ? $data['refuserefix'] : '0';

		if (isset($data['auditcomplete']) && isset($data['submit']) && $data['submit'] == 'finalizereport')	$request['auditcomplete'] 		= $data['auditcomplete'];

		if (isset($data['auditcomplete']) && isset($data['submit']) && $data['submit'] == 'finalizereport') 	$request['status'] 				= '1';

		if (isset($data['auditcomplete']) && isset($data['submit']) && $data['submit'] == 'finalizereport') 	$request['auditcompletedate'] 	= date('Y-m-d');



		// Admin audit compelte:

		if (isset($data['adminauditcomplete']))	$request['auditcomplete'] 		= $data['adminauditcomplete'];



		if(isset($data['refixcompletedate']) && $data['refixcompletedate'] != '') $request['refixcompletedate'] 	= date('Y-m-d', strtotime($data['refixcompletedate']));

		$request['hold'] 				= (isset($data['hold'])) ? $data['hold'] : '0';



		if (isset($data['adminid']))		 				$request['update_admin_id'] 			= $data['adminid'];

		if (isset($data['update_device']))		 		$request['update_device_type'] 			= $data['update_device'];

		/* 22/10/2022 */
		$request['plumber_refuse'] 				= ((isset($data['plumberrefix'])) && (!empty($data['plumberrefix']))) ? $data['plumberrefix'] : '0';


		if ($id == '') {
			$request['created_at'] = $datetime;
			$request['created_by'] = $userid;
			$this->db->insert('auditor_statement', $request);

			/* 06/11/2025 */
			if (!empty($data['cocid']) && !empty($request1)) {
				$this->db->update('stock_management', $request1, ['id' => $data['cocid']]);

				if (!empty($request1['audit_scheduled_date'])) {
					$today = new DateTime();
					$scheduled_date = new DateTime($request1['audit_scheduled_date']);
					if ($scheduled_date > $today) {
						$this->db->update('stock_management', ['audit_status' => 7], ['id' => $data['cocid']]);
					}
				}
			}
			/* End 06/11/2025 */
		} else {
			$this->db->update('auditor_statement', $request, ['id' => $id]);

			/* New Audit Status */
			if (!empty($data['cocid']) && !empty($request1)) {
				$this->db->update('stock_management', $request1, ['id' => $data['cocid']]);

				if (!empty($request1['audit_scheduled_date'])) {
					$today = new DateTime();
					$scheduled_date = new DateTime($request1['audit_scheduled_date']);
					if ($scheduled_date > $today) {
						$this->db->update('stock_management', ['audit_status' => 7], ['id' => $data['cocid']]);
					}
				}
			}
		}
		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}



	public function getAuditorRatio($type, $requestdata = [])

	{

		$this->db->select('*');

		$this->db->from('auditor_ratio');



		if (isset($requestdata['userid'])) 			$this->db->where('plumber_id', $requestdata['userid']);



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}



	public function actionRatio($id)

	{

		$this->db->trans_begin();



		$noofaudit 	= $this->db->select('count(id) as noofaudit')->get_where('stock_management', ['user_id' => $id, 'coc_status' => '2', 'auditorid !=' => '0'])->row_array();

		$nooflogged = $this->db->select('count(id) as nooflogged')->get_where('stock_management', ['user_id' => $id, 'coc_status' => '2'])->row_array();



		$reviewhistory = $this->getReviewHistoryCount(['plumberid' => $id]);



		$total 				= $reviewhistory['total'];

		$refixincomplete 	= $reviewhistory['refixincomplete'];

		$refixcomplete 		= $reviewhistory['refixcomplete'];

		$cautionary 		= $reviewhistory['cautionary'];



		$noofaudit 	= round(($noofaudit['noofaudit'] / $nooflogged['nooflogged']) * 100, 2);

		$incomplete = ($refixincomplete != 0) ? round(($refixincomplete / $total) * 100, 2) : '0';

		$complete 	= ($refixcomplete != 0) ? round(($refixcomplete / $total) * 100, 2) : '0';

		$cautionary = ($cautionary != 0) ? round(($cautionary / $total) * 100, 2) : '0';



		$request		=	[

			'plumber_id' 		=> $id,

			'audit' 			=> $noofaudit,

			'refix_incomplete' 	=> $incomplete,

			'refix_complete' 	=> $complete,

			'cautionary' 		=> $cautionary

		];



		$ratio = $this->db->where('plumber_id', $id)->get('auditor_ratio')->row_array();



		if ($ratio) {

			$this->db->update('auditor_ratio', $request, ['id' => $ratio['id']]);
		} else {

			$this->db->insert('auditor_ratio', $request);
		}



		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return false;
		} else {

			$this->db->trans_commit();

			return true;
		}
	}

	/// Complsory Audit

	public function audit_compulsory($data, $pageData)
	{

		//print_r($extraparam);die;

		if (isset($data['user_id_hide'])) 	$request['user_id'] 	= $data['user_id_hide'];

		if (isset($data['allocation'])) 		$request['allocation'] 	= $data['allocation'];

		if (isset($data['installation_type'])) 		$request['installation_type'] 	= $data['installation_type'];

		if ($data['id'] == '' && $pageData == 0)
			$action = 'insert';
		else
			$action = 'update';

		if (isset($data['installation_type']) && ($data['installation_type'] == '0')) {
			if ($action == 'update')
				$this->db->where('id !=', $data['id']);
			$this->db->where('user_id', $request['user_id'])->delete('compulsory_audit_listing');
		} else {
			$this->db->select('*')->from('compulsory_audit_listing')->where('user_id', $request['user_id'])->where('installation_type', '0')->where('status', '1');
			$query = $this->db->get();
			if ($query->num_rows() > 0) {
				if ($action == 'update')
					$this->db->where('id !=', $data['id']);

				$this->db->where('user_id', $request['user_id'])->where('installation_type', '0')->where('status', '1')->delete('compulsory_audit_listing');
			}
		}

		if ($action == 'insert') {

			$request['created_at'] = date("Y-m-d H:i:s");

			$request['created_by'] = $this->getUserID();

			$this->db->insert('compulsory_audit_listing', $request);

			return true;
		}

		// elseif($data['id']=='' && $pageData!=0){



		// 	if(isset($data['allocation'])) 		$dataall 					= $data['allocation'];

		// 	if(isset($pageData)) 				$updaterec['allocation'] 	= $pageData+$dataall;

		// 	$user_id = $request['user_id'];

		// 	$request['created_at'] = date("Y-m-d H:i:s");

		// 	$request['created_by'] = $this->getUserID();

		// 	$this->db->update('compulsory_audit_listing',$updaterec, ['user_id' => $user_id]);



		// 	return true;

		// }

		else {
			/* 05/11/2022 */
			$compulsory_record = $this->Auditor_Model->getlisting('row', ['id' => $data['id']]);
			if ($request['allocation'] == $compulsory_record['completed']) {
				$request['status'] = '2';
				$request['archive_date'] = date('Y-m-d H:i:s');
			}

			$request['updated_at'] = date("Y-m-d H:i:s");

			$request['updated_by'] = $this->getUserID();

			$this->db->update('compulsory_audit_listing', $request, ['id' => $data['id']]);

			return true;
		}
	}

	// compusory auditor



	public function getlisting($type, $requestdata = [])
	{

		//print_r($requestdata);die;

		$this->db->select('u1.id as uid, cal.id as calid, cal.installation_type as installation_type, up.registration_no, ud.name, ud.surname, cal.allocation, cal.status,ua.province as province,ua.suburb as suburb,p.name as province_name,s.name as suburb_name,cal.created_at,
			(
				SELECT
				count(ast.auditcomplete)
				FROM auditor_statement ast
				LEFT JOIN coc_log cl ON ast.coc_id = cl.coc_id
				LEFT JOIN stock_management sm ON sm.id=ast.coc_id	
				WHERE u1.id = ast.plumber_id  and ast.auditcomplete = "1" and
				(CASE WHEN (cal.installation_type != "0" AND cl.installationtype!="") THEN FIND_IN_SET(cal.installation_type,cl.installationtype)>"0"
					WHEN (cal.installation_type != "0" AND cl.installationtype="") THEN FIND_IN_SET(cal.installation_type,cl.specialisations)>"0"
					ELSE (cl.installationtype>="0" OR cl.installationtype="")	
					END)	
					and
				(CASE WHEN (cal.status="2") THEN (sm.audit_allocation_date >= DATE(cal.created_at) and sm.audit_allocation_date <= cal.archive_date ) 
						ELSE sm.audit_allocation_date >= DATE(cal.created_at)
						END
				)
			)	
			as completed');

		$this->db->from('users u1');

		$this->db->join('users_plumber up', 'u1.id = up.user_id', 'LEFT');

		$this->db->join('users_detail ud', 'u1.id = ud.user_id', 'LEFT');

		$this->db->join('users_address ua', 'u1.id = ua.user_id and ua.type="1"', 'LEFT');

		$this->db->join('province p', 'p.id = ua.province', 'LEFT');

		$this->db->join('suburb s', 's.id = ua.suburb', 'LEFT');

		$this->db->join('compulsory_audit_listing cal', 'u1.id = cal.user_id', 'LEFT');

		//$this->db->join('auditor_statement ast', 'u1.id = ast.plumber_id', 'LEFT');

		$this->db->where('u1.id = cal.user_id');

		//$this->db->group_by('cal.user_id');

		if (isset($requestdata['id'])) $this->db->where('cal.id', $requestdata['id']);

		/* 05/11/2022 */
		if (isset($requestdata['pagestatus'])) $this->db->where('cal.status', $requestdata['pagestatus']);


		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			$column = ['ud.name', 'up.registration_no', 'cal.allocation', 'cal.allocation', 'ud.surname', 'cal.allocation', 'cal.created_at', 'ua.province', 'ua.suburb'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
		}

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];

			$this->db->group_start();

			$this->db->like('ud.name', $searchvalue);

			$this->db->or_like('up.registration_no', $searchvalue);

			$this->db->or_like('cal.allocation', $searchvalue);

			$this->db->or_like('cal.allocation', $searchvalue);

			$this->db->group_end();
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}

		// print_r($this->db->last_query());die;


		return $result;
	}





	/*public function recordcheck($id){

		if(isset($id)) 						$request['user_id'] 	= $id;

		$this->db->select('*');
		$this->db->from('compulsory_audit_listing');
		$this->db->where('user_id',$request['user_id']);
		$result = $this->db->get()->row_array();
		
		if ($result!='') {
			return $result;
		}else{
			return 0;
		}
	}*/

	/* 19/10/2022 */
	public function recordcheck($requestData)
	{
		$this->db->select('*');
		$this->db->from('compulsory_audit_listing');
		if ($requestData['id'] != '')
			$this->db->where('id !=', $requestData['id']);
		$this->db->where('user_id', $requestData['user_id']);
		$this->db->where('installation_type', $requestData['installation_type']);
		$this->db->where('status', '1');/* 05/11/2022 */

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return 'false';
		} else {
			return 'true';
		}
	}


	//Plumber Reg Search for compusory auditor

	public function autosearchPlumberReg($postData)
	{

		$plumber_new_status = $this->config->item('plumber_new_status');
		array_push($plumber_new_status, '2');

		$designations = array('4', '6');

		//$this->db->select('up.registration_no, up.designation, u2.id, u1.name, u1.surname');

		$this->db->select('up.registration_no, up.designation, u.id, ud.name, ud.surname');



		// $this->db->from('users u2');

		// $this->db->join('users_detail u1', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"','left');		

		// $this->db->join('users_plumber up', 'up.user_id=u1.user_id','left');

		// $this->db->where_in('up.designation', $designations);

		// $this->db->group_by("u1.id");		

		// $query = $this->db->get();

		// $result1 = $query->result_array(); 



		// if (empty($result1)) {

		// 	$this->db->select('u1.name,u1.surname,u2.id');

		// 	$this->db->from('users_detail u1');

		// 	$this->db->join('users u2', 'u1.user_id=u2.id and u2.type="3" and u2.status="1"','inner');

		// 	$this->db->join('users_plumber up', 'up.user_id=u1.user_id','inner');

		// 	$this->db->where_in('up.designation', $designations);

		// 	$this->db->like('u1.surname',$postData['search_keyword']);

		// 	$this->db->group_by("u1.id");		

		// 	$query = $this->db->get();

		// 	$result = $query->result_array();

		// }

		// else{

		// 	$result = $result1;

		// }

		// return $result;



		$this->db->from('users_detail ud');

		$this->db->join('users u', 'u.id=ud.user_id', 'inner');

		$this->db->join('users_plumber up', 'up.user_id=ud.user_id', 'inner');

		$this->db->join('coc_count cc', 'cc.user_id=ud.user_id', 'inner');
		/* 25/08/2022 */
		//$this->db->where(['ud.status' => '1', 'u.type' => '3']);
		$this->db->where('u.type', '3');
		$this->db->where_in('ud.status', $plumber_new_status);


		$this->db->where_in('up.designation', ['4', '6']);



		$this->db->group_start();

		$this->db->like('ud.name', $postData['search_keyword']);

		$this->db->or_like('ud.surname', $postData['search_keyword']);

		$this->db->or_like('up.registration_no', $postData['search_keyword']);

		$this->db->group_end();



		$this->db->group_by("ud.id");

		$query = $this->db->get();

		$result = $query->result_array();



		return $result;
	}



	public function auditorinvoicevalidation($data)

	{

		$internalinv 	= $data['internalinv'];



		$this->db->where('i.internal_inv', $internalinv);

		$this->db->join('users u', 'u.id=i.user_id and type="5"', 'inner');

		$query = $this->db->get('invoice i');



		if ($query->num_rows() > 0) {

			return '0';
		} else {

			return '1';
		}
	}



	// Admin diary section



	public function auditordiary($data)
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



	public function getareaList($type, $requestdata = [])
	{

		$this->db->select('uaa.id, uaa.province, uaa.city, uaa.suburb, p.name pname, c.name cname, s.name sname, uaa.status');

		$this->db->from('users_auditor_area as uaa');



		$this->db->join('province as p', 'p.id=uaa.province', 'left');

		$this->db->join('city as c', 'c.id=uaa.city', 'left');

		$this->db->join('suburb as s', 's.id=uaa.suburb', 'left');



		if (isset($requestdata['id'])) 	$this->db->where('uaa.user_id', $requestdata['id']);





		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}

	/*** Start - 14/09/2022 ***/
	public function getReportList($postData = '')
	{
		$this->db->select('*')->from('auditor_unusual_report')->where('coc_id', $postData['coc_id']);
		$query = $this->db->get();
		$result = $query->result_array();
		return $result;
	}
	/*** End ***/

	/*** Exclude Plumbers - Start - 01/10/2022 ***/
	public function getExcludePlumberList($type = null, $postData = null)
	{
		$this->db->select('*')->from('auditor_exclude_plumbers ap')
			->join('users_detail ud', 'find_in_set(ud.user_id,ap.plumbers) > 0', 'left', false)
			->join('users_plumber up', 'up.user_id = ud.user_id')
			->where('auditor_id', $postData['auditor_id']);
		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();
			//echo $this->db->last_query();
			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}
	/*** End ***/

	/*** Start - 19/10/2022 ***/
	public function getCompletedAllocations($type, $requestdata = [])
	{
		$this->db->select('cal.user_id,ast.coc_id,concat(ad.name, " ", ad.surname) as auditorname, ad.mobile_phone as auditormobile, cl.installationtype,cl.specialisations,sm.audit_allocation_date,cal.created_at,ast.auditcompletedate');
		$this->db->from('compulsory_audit_listing cal');
		$this->db->join('auditor_statement ast', 'ast.plumber_id = cal.user_id', 'left');
		$this->db->join('coc_log cl', 'cl.coc_id=ast.coc_id', 'left');
		$this->db->join('users_detail ad', 'ad.user_id=ast.auditor_id', 'left');
		$this->db->join('stock_management sm', 'sm.id=ast.coc_id', 'left');

		if (isset($requestdata['id'])) $this->db->where('cal.id', $requestdata['id']);

		$this->db->where('ast.auditcomplete', '1');
		$this->db->where('(CASE WHEN (cal.installation_type != "0" AND cl.installationtype != "") THEN FIND_IN_SET(cal.installation_type,cl.installationtype)>"0" WHEN (cal.installation_type != "0" AND cl.installationtype = "") THEN FIND_IN_SET(cal.installation_type,cl.specialisations)>"0" ELSE (cl.installationtype>="0" OR cl.installationtype="") END)');

		if (isset($requestdata['pagestatus']) && ($requestdata['pagestatus'] == '1'))
			$this->db->where('sm.audit_allocation_date >= DATE(cal.created_at)');
		elseif (isset($requestdata['pagestatus']) && ($requestdata['pagestatus'] == '2'))
			$this->db->where('sm.audit_allocation_date >= DATE(cal.created_at) AND sm.audit_allocation_date <= DATE(cal.archive_date)');

		$this->db->group_by('sm.id');

		if (($type == 'count') || ($type == 'total')) {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}

	public function archiveCompulsoryaudit($requestData = [])
	{
		/* 08/12/2022 */
		$this->db->select('count(ast.auditcomplete) as auditcomplete,cal.allocation as auditassign');
		$this->db->from('auditor_statement ast');
		$this->db->join('coc_log cl', 'ast.coc_id = cl.coc_id', 'LEFT');
		$this->db->join('stock_management sm', 'sm.id=ast.coc_id', 'LEFT');
		$this->db->join('compulsory_audit_listing cal', 'ast.plumber_id = cal.user_id AND cal.status="1"', 'LEFT');
		/*$this->db->where("(CASE WHEN (cal.installation_type != '0') THEN FIND_IN_SET(cal.installation_type,cl.installationtype)>'0' ELSE cl.installationtype>='0' END)");*/
		$this->db->where("(CASE 
			WHEN (cal.installation_type != '0' AND cl.installationtype!='') THEN (FIND_IN_SET(cal.installation_type,cl.installationtype)>'0') 
			WHEN (cal.installation_type != '0' AND cl.installationtype='') THEN (FIND_IN_SET(cal.installation_type,cl.specialisations)>'0') 
			ELSE (cl.installationtype >='0' OR cl.installationtype='') 
							END)");
		$this->db->where('cal.user_id', $requestData['plumberid']);
		$this->db->where("(CASE WHEN (cal.installation_type != '0') THEN FIND_IN_SET(cal.installation_type,'" . $requestData['installationtype'] . "')>'0' ELSE cal.installation_type>='0' END)");
		$this->db->where('sm.audit_allocation_date >= DATE(cal.created_at)');
		$this->db->group_by('cal.user_id');
		$query = $this->db->get();
		$result = $query->row_array();

		if (!empty($result)) {
			$updatedata = ['status' => '1'];
			if ($result['auditcomplete'] >= $result['auditassign'])
				$updatedata = ['status' => '2', 'archive_date' => date('Y-m-d H:i:s')];

			$this->db->where('user_id', $requestData['plumberid']);
			$this->db->where('allocation', $result['auditcomplete']);
			$this->db->where("(CASE WHEN (installation_type != '0') THEN FIND_IN_SET(installation_type,'" . $requestData['installationtype'] . "')>'0' ELSE installation_type>='0' END)");
			$this->db->where('status', '1');
			$this->db->update('compulsory_audit_listing', $updatedata);
		}
		return true;
	}
	/*** End ***/

	/* NEW DESIGN - 26/10/2023 */
	public function getAuditStatementReport($requestdata = [])
{
    $result = [];
    $plumberdata = isset($requestdata['plumberid']) ? ['user_id' => $requestdata['plumberid'], 'auditorid !=' => '0'] : [];
    $plumberdata1 = isset($requestdata['plumberid']) ? ['plumber_id' => $requestdata['plumberid']] : [];

    $startDate = isset($requestdata['startdate']) ? date('Y-m-d', strtotime($requestdata['startdate'])) : '';
    $endDate   = isset($requestdata['enddate']) ? date('Y-m-d', strtotime($requestdata['enddate'])) : '';

    // Total
    $result['total'] = $this->db->select('count(id) as count')
        ->where($plumberdata)
        ->get('stock_management')
        ->row_array();

    // In Progress
    $this->db->select('count(id) as count');
    $this->db->where_in('audit_status', ['2', '3', '5']);
    $this->db->where($plumberdata);

    if (!empty($startDate)) {
        $this->db->where('audit_allocation_date >=', $startDate);
    }
    if (!empty($endDate)) {
        $this->db->where('audit_allocation_date <=', $endDate);
    }

    $result['inprogress'] = $this->db->get('stock_management')->row_array();

    // Refix Due
    $this->db->select('count(id) as count');
    $this->db->where($plumberdata);
    $this->db->where('audit_status', '3');

    if (!empty($startDate)) {
        $this->db->where('audit_allocation_date >=', $startDate);
    }
    if (!empty($endDate)) {
        $this->db->where('audit_allocation_date <=', $endDate);
    }

    $result['refixdue'] = $this->db->get('stock_management')->row_array();

    // Failures
    $result['failures'] = $this->db->select('COUNT(DISTINCT coc_id) as count')
        ->where($plumberdata1)
        ->where('reviewtype', '1')
        ->get('auditor_review')
        ->row_array();

    // Failure Ratio
    $result['failure_ratio'] = $this->db->select('COUNT(DISTINCT ar.coc_id) as count')
        ->join('stock_management as sm', 'sm.id=ar.coc_id')
        ->where('ar.plumber_id', $requestdata['plumberid'])
        ->where('ar.reviewtype', '1')
        ->where_in('sm.audit_status', ['1', '4'])
        ->get('auditor_review ar')
        ->row_array();

    // Total Ratio
    $result['total_ratio'] = $this->db->select('count(id) as count')
        ->where($plumberdata)
        ->where_in('audit_status', ['1', '4'])
        ->get('stock_management')
        ->row_array();

    // Latest Records
    $result['refix_required'] = $this->db->select('id,allocation_date')
        ->where($plumberdata)
        ->where('audit_status', '3')
        ->order_by('id', 'desc')
        ->get('stock_management')
        ->row_array();

    $result['pending'] = $this->db->select('id,allocation_date')
        ->where($plumberdata)
        ->where('audit_status', '2')
        ->order_by('id', 'desc')
        ->get('stock_management')
        ->row_array();

    $result['completed'] = $this->db->select('id,allocation_date')
        ->where($plumberdata)
        ->where('audit_status', '1')
        ->order_by('id', 'desc')
        ->get('stock_management')
        ->row_array();

    $this->db->select('IFNULL(SUM(ar.incomplete_point), 0) as total_incomplete_point');
    $this->db->from('auditor_review ar');
    $this->db->join('stock_management sm', 'sm.id = ar.coc_id', 'left');
    $this->db->where('ar.plumber_id', $requestdata['plumberid']);

    if (!empty($startDate)) {
        $this->db->where('sm.audit_allocation_date >=', $startDate);
    }
    if (!empty($endDate)) {
        $this->db->where('sm.audit_allocation_date <=', $endDate);
    }

    $result['total_incomplete_point'] = $this->db->get()->row_array();

    return $result;
}
	/* End */

	public function getinstallationcodes($type, $requestdata = [])
	{
		$this->db->select('ud.user_id,ud.installationtype,ud.specialisationtype');
		$this->db->from('users_detail ud');

		if (isset($requestdata['id'])) $this->db->where('ud.user_id', $requestdata['id']);

		if (($type == 'count') || ($type == 'total')) {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}
		return $result;
	}

	public function update_archive($id, $status)
	{

		$request['status'] = '2';
		$request['updated_at'] = date("Y-m-d H:i:s");
		$request['updated_by'] = $this->getUserID();
		$this->db->update('compulsory_audit_listing', $request, ['id' => $id]);
		return true;
	}




	public function get_statements_by_plumber($plumber_id, $rollingMonth)
	{
		$cutoffDate = '2026-04-01';

		$rollingAvg = date('Y-m-d', strtotime('-' . $rollingMonth . 'months'));

		return $this->db->select('a.*, a.point AS statement_point, c.*, ar.*,sm.audit_status,sm.coc_status,p.name  AS province,ci.name AS city,s.name  AS suburb')
			->from('auditor_statement a')
			->join('coc_log c', 'c.coc_id = a.coc_id', 'left')
			->join('auditor_review ar', 'ar.coc_id = a.coc_id', 'left')
			->join('stock_management sm', 'sm.id = a.coc_id', 'left')
			->join('province as p', 'p.id=c.province', 'left')
			->join('city as ci', 'ci.id=c.city', 'left')
			->join('suburb as s', 's.id=c.suburb', 'left')
			->where('a.plumber_id', $plumber_id)
			->where('a.auditcomplete', 1)
			// ->where('a.auditcompletedate >=', $rollingAvg)
			/** 09-04-2026 */
			->where('a.auditcompletedate >=', max($rollingAvg, $cutoffDate))

			->group_by('a.coc_id')
			->order_by('a.created_at', 'ASC')
			->get()
			->result_array();
	}

	/** created for dynamic table on 24-01-2025 by Ramesh */
	public function get_fps_statements($type, $requestdata = [])
	{
		$cutoffDate = $this->config->item('cutoffDate');

		if ($type === 'count') {
			$this->db->select('a.coc_id');
		} else {
			$this->db->select('a.coc_id, a.point AS statement_point,
				a.auditcompletedate,a.workmanship_point,a.plumberverification_point,a.cocverification_point,a.score,
				c.coc_id,c.address,c.province as  provinice,c.city as city,c.suburb as suburb, sm.audit_status,
				sm.coc_status, p.name AS province, ci.name AS city, s.name AS suburb,
				SUM(ar.compliment_point) AS total_compliment_point,
            	SUM(ar.cautionary_point)   AS total_cautionary_point,
            	SUM(ar.complete_point)     AS total_complete_point,
            	SUM(ar.incomplete_point)   AS total_incomplete_point,
            	SUM(ar.noaudit_point)      AS total_noaudit_point');
		}

		// $this->db->select('a.*, a.point AS statement_point, c.*, ar.*,sm.audit_status,sm.coc_status,p.name  AS province,ci.name AS city,s.name  AS suburb')
		$this->db->from('auditor_statement a')
			->join('coc_log c', 'c.coc_id = a.coc_id', 'left')
			->join('auditor_review ar', 'ar.coc_id = a.coc_id', 'left')
			->join('stock_management sm', 'sm.id = a.coc_id', 'left')
			->join('province as p', 'p.id=c.province', 'left')
			->join('city as ci', 'ci.id=c.city', 'left')
			->join('suburb as s', 's.id=c.suburb', 'left');


		if (isset($requestdata['plumber_id']) && $requestdata['plumber_id'] != '')		$this->db->where('a.plumber_id', $requestdata['plumber_id']);

		if (isset($requestdata['date']) && $requestdata['date'] != '') {

			if (!empty($cutoffDate)) {
				$effectiveDate = ($requestdata['date'] > $cutoffDate) ? $requestdata['date'] : $cutoffDate;
			} else {
				$effectiveDate = $requestdata['date'];
			}

			$this->db->where('a.auditcompletedate >=', $effectiveDate);
		}

		$this->db->where('a.auditcomplete', 1);

		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
			$searchvalue = $requestdata['search']['value'];

			$this->db->group_start();
			$this->db->like('a.coc_id', $searchvalue, 'both');
			$this->db->or_like('a.score', $searchvalue, 'both');
			$this->db->or_like('DATE_FORMAT(a.auditcompletedate,"%d-%m-%Y")', $searchvalue, 'both');
			$this->db->or_like('p.name', $searchvalue, 'both');
			$this->db->or_like('ci.name', $searchvalue, 'both');
			$this->db->or_like('s.name', $searchvalue, 'both');
			$this->db->or_like('a.workmanship_point', $searchvalue, 'both');
			$this->db->or_like('a.plumberverification_point', $searchvalue, 'both');
			$this->db->or_like('a.cocverification_point', $searchvalue, 'both');


			$this->db->group_end();
		}

		if (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '') {


			$column = [
				'a.auditcompletedate',
				'a.coc_id',
				'sm.audit_status',
				'',
				'a.workmanship_point',
				'a.plumberverification_point',
				'a.cocverification_point',
				'total_noaudit_point',
				'total_incomplete_point',
				'total_complete_point',
				'total_cautionary_point',
				'total_compliment_point',
				'score'
			];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		$this->db->group_by('a.coc_id');

		$this->db->order_by('a.created_at', 'ASC');


		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();


			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}



	public function get_audit_complete_count_by_plumber($plumber_id, $rollingMonth = null)
	{
		$cutoffDate = $this->config->item('cutoffDate');

		$this->db
			->from('auditor_statement AS a')
			->where('a.plumber_id', $plumber_id)
			->where('a.auditcomplete', 1);

		if (!empty($rollingMonth)) {
			$rollingDate = date('Y-m-d', strtotime('-' . $rollingMonth . ' months'));
			if (!empty($cutoffDate)) {
				$effectiveDate = ($rollingDate > $cutoffDate) ? $rollingDate : $cutoffDate;
			} else {
				$effectiveDate = $rollingDate;
			}
			$this->db->where('a.auditcompletedate >=', $effectiveDate);
		}

		return $this->db->count_all_results();
	}



	// public function get_fps_breakdown_by_coc($type, $requestdata = [])
	// {
	//     $this->db
	//          ->select('a.*, a.point AS statement_point, c.address, ar.*')
	//         ->from('auditor_statement a')
	//         ->join('coc_log c', 'c.coc_id = a.coc_id', 'left')
	//         ->join('auditor_review ar', 'ar.coc_id = a.coc_id', 'left');

	//     if (isset($requestdata['plumber_id'])) {
	//         $this->db->where('a.plumber_id', $requestdata['plumber_id']);
	//     }

	//     if (isset($requestdata['coc_id'])) {
	//         $this->db->where('a.coc_id', $requestdata['coc_id']);
	//     }

	//     if ($type === 'all') {
	//         $this->db->order_by('a.created_at', 'DESC');
	//     }

	//     $query = $this->db->get();

	//     if ($type === 'all') {
	//         return $query->result_array();
	//     } elseif ($type === 'row') {
	//         return $query->row_array();
	//     }

	//     return [];
	// }

	public function get_fps_breakdown_by_coc($type, $requestdata = [])
	{
		$this->db
			->select('
            a.*,
            a.point AS statement_point,
            c.address,

            SUM(ar.compliment_point)   AS total_compliment_point,
            SUM(ar.cautionary_point)   AS total_cautionary_point,
            SUM(ar.complete_point)     AS total_complete_point,
            SUM(ar.incomplete_point)   AS total_incomplete_point,
            SUM(ar.noaudit_point)      AS total_noaudit_point
        ')
			->from('auditor_statement a')
			->join('coc_log c', 'c.coc_id = a.coc_id', 'left')
			->join('auditor_review ar', 'ar.coc_id = a.coc_id', 'left');

		if (!empty($requestdata['plumber_id'])) {
			$this->db->where('a.plumber_id', $requestdata['plumber_id']);
		}

		if (!empty($requestdata['coc_id'])) {
			$this->db->where('a.coc_id', $requestdata['coc_id']);
		}

		// Important: Group by coc_id to sum multiple rows
		$this->db->group_by('a.coc_id');

		if ($type === 'all') {
			$this->db->order_by('a.created_at', 'DESC');
		}

		$query = $this->db->get();

		if ($type === 'all') {
			return $query->result_array();
		} elseif ($type === 'row') {
			return $query->row_array();
		}

		return [];
	}

	// public function getAuditorStatsLast3Months()
	// {
	// 	$this->db->select("
	// 		u.id as auditor_id,
	// 		CONCAT(ud.name,' ',ud.surname) as auditor_name,

	// 		/* Completed Audits */
	// 		COUNT(DISTINCT CASE 
	// 			WHEN sm.audit_status IN (1,4)
	// 			THEN sm.id
	// 		END) as audits_completed,

	// 		/* Overdue (Refix date passed & not completed) */
	// 		COUNT(DISTINCT CASE 
	// 			WHEN ar.refix_date IS NOT NULL
	// 			AND ar.refix_date <> ''
	// 			AND ar.refix_date < $currentDate
	// 			AND (aas.refixcompletedate IS NULL OR aas.refixcompletedate = '')
	// 			THEN sm.id
	// 		END) as audits_overdue,

	// 		/* Completed with No Findings */
	// 		COUNT(DISTINCT CASE 
	// 			WHEN sm.audit_status IN (1,4)
	// 			AND IFNULL(ar.incomplete_point,0) = 0
	// 			AND IFNULL(ar.cautionary_point,0) = 0
	// 			THEN sm.id
	// 		END) as audits_completed_no_findings,

	// 		/* Average Days Until Completion */
	// 		ROUND(AVG(CASE 
	// 			WHEN sm.audit_status IN (1,4)
	// 			AND aas.auditcompletedate IS NOT NULL
	// 			AND sm.audit_allocation_date IS NOT NULL
	// 			THEN DATEDIFF(aas.auditcompletedate, sm.audit_allocation_date)
	// 		END),2) as avg_days_completion,

	// 		/* Cancelled Audits (Last 3 Months) */
	// 		COUNT(DISTINCT CASE 
	// 			WHEN ac.cancelled_at >= DATE_SUB($currentDate, INTERVAL 3 MONTH)
	// 			THEN ac.coc_id
	// 		END) as audits_cancelled
	// 	");

	// 	$this->db->from('users u');

	// 	$this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');

	// 	/* Audits allocated in last 3 months */
	// 	$this->db->join(
	// 		'stock_management sm',
	// 		'sm.auditorid = u.id 
	// 		AND sm.audit_allocation_date >= DATE_SUB($currentDate, INTERVAL 3 MONTH)',
	// 		'left'
	// 	);

	// 	$this->db->join('auditor_statement aas', 'aas.coc_id = sm.id', 'left');

	// 	$this->db->join('auditor_review ar', 'ar.coc_id = sm.id', 'left');

	// 	$this->db->join(
	// 		'auditor_cancellations ac',
	// 		'ac.auditor_id = u.id',
	// 		'left'
	// 	);

	// 	/* Only Active Auditors */
	// 	$this->db->where('u.type', '5');
	// 	$this->db->where('u.status', '1');

	// 	$this->db->group_by('u.id');
	// 	$this->db->order_by('auditor_name', 'ASC');

	// 	return $this->db->get()->result_array();
	// }

	// public function getAuditorStatsLast3Months($type = 'all', $post = [])
	// {
	// 	$currentDate = date("Y-m-d") ;
	// 	$this->db->select("
	//     u.id as auditor_id,
	//     CONCAT(ud.name,' ',ud.surname) as auditor_name,

	//     COUNT(DISTINCT CASE 
	//         WHEN sm.audit_status IN (1,4)
	//         AND sm.audit_allocation_date >= DATE_SUB('$currentDate', INTERVAL 3 MONTH)
	//         THEN sm.id
	//     END) as audits_completed,

	//     COUNT(DISTINCT CASE 
	//         WHEN ar.refix_date IS NOT NULL
	//         AND ar.refix_date <> ''
	//         AND ar.refix_date < '$currentDate'
	//         AND (aas.refixcompletedate IS NULL OR aas.refixcompletedate = '')
	//         AND sm.audit_allocation_date >= DATE_SUB('$currentDate', INTERVAL 3 MONTH)
	//         THEN sm.id
	//     END) as audits_overdue,

	//     COUNT(DISTINCT CASE 
	//         WHEN sm.audit_status IN (1,4)
	//         AND IFNULL(ar.incomplete_point,0) = 0
	//         AND IFNULL(ar.cautionary_point,0) = 0
	//         AND sm.audit_allocation_date >= DATE_SUB('$currentDate', INTERVAL 3 MONTH)
	//         THEN sm.id
	//     END) as audits_completed_no_findings,

	//     (
	//         SELECT ROUND(
	//             AVG(
	//         GREATEST(
	//             DATEDIFF(aas2.auditcompletedate, sm2.audit_allocation_date),
	//             0
	//         )
	//     ), 2
	//         )
	//         FROM stock_management sm2
	//         LEFT JOIN auditor_statement aas2 
	//             ON aas2.coc_id = sm2.id
	//         WHERE sm2.auditorid = u.id
	//         AND sm2.audit_status IN (1,4)
	//         AND aas2.auditcompletedate IS NOT NULL
	//         AND sm2.audit_allocation_date >= DATE_SUB('$currentDate', INTERVAL 3 MONTH)
	//     ) as avg_days_completion,

	//     COUNT(DISTINCT CASE 
	//         WHEN ac.cancelled_at >= DATE_SUB('$currentDate', INTERVAL 3 MONTH)
	//         THEN ac.coc_id
	//     END) as audits_cancelled
	// ");

	// 	$this->db->from('users u');
	// 	$this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');
	// 	$this->db->join('stock_management sm', 'sm.auditorid = u.id', 'left');
	// 	$this->db->join('auditor_statement aas', 'aas.coc_id = sm.id', 'left');
	// 	$this->db->join('auditor_review ar', 'ar.coc_id = sm.id', 'left');
	// 	$this->db->join('auditor_cancellations ac', 'ac.auditor_id = u.id', 'left');

	// 	$this->db->where('u.type', '5');
	// 	$this->db->where('u.status', '1');

	// 	/* SEARCH */
	// 	if (!empty($post['search']['value'])) {
	// 		$this->db->like("CONCAT(ud.name,' ',ud.surname)", $post['search']['value']);
	// 	}

	// 	$this->db->group_by('u.id');

	// 	/* SORTING */
	// 	$columns = [
	// 		'auditor_name',
	// 		'audits_completed',
	// 		'audits_overdue',
	// 		'audits_completed_no_findings',
	// 		'audits_cancelled',
	// 		'avg_days_completion'
	// 	];

	// 	if (isset($post['order'])) {
	// 		$column = $post['order'][0]['column'];
	// 		$dir = $post['order'][0]['dir'];

	// 		if (isset($columns[$column])) {
	// 			$this->db->order_by($columns[$column], $dir);
	// 		}
	// 	} else {
	// 		$this->db->order_by('auditor_name', 'ASC');
	// 	}

	// 	/* COUNT */
	// 	if ($type == 'count') {
	// 		return $this->db->get()->num_rows();
	// 	}

	// 	/* PAGINATION */
	// 	if (isset($post['length']) && $post['length'] != -1) {
	// 		$this->db->limit($post['length'], $post['start']);
	// 	}

	// 	return $this->db->get()->result_array();
	// }

	// 	public function getAuditorStatsLast3Months($type = 'all', $post = [])
	// {
	//     $currentDate    = date("Y-m-d");
	//     $threeMonthsAgo = date("Y-m-d", strtotime("-3 months"));

	//     // 🔹 BASE QUERY
	//     $this->db->select("
	//         u.id as auditor_id,
	//         ud.name,
	//         ud.surname,

	//         COUNT(DISTINCT CASE 
	//             WHEN sm.audit_status IN (1,4)
	//             AND sm.audit_allocation_date >= '$threeMonthsAgo'
	//             THEN sm.id
	//         END) as audits_completed,

	//         COUNT(DISTINCT CASE 
	//             WHEN ar.refix_date IS NOT NULL
	//             AND ar.refix_date <> ''
	//             AND ar.refix_date < '$currentDate'
	//             AND (aas.refixcompletedate IS NULL OR aas.refixcompletedate = '')
	//             AND sm.audit_allocation_date >= '$threeMonthsAgo'
	//             THEN sm.id
	//         END) as audits_overdue,

	//         COUNT(DISTINCT CASE 
	//             WHEN sm.audit_status IN (1,4)
	//             AND IFNULL(ar.incomplete_point,0) = 0
	//             AND IFNULL(ar.cautionary_point,0) = 0
	//             AND sm.audit_allocation_date >= '$threeMonthsAgo'
	//             THEN sm.id
	//         END) as audits_completed_no_findings,

	//         ROUND(
	//             AVG(
	//                 CASE 
	//                     WHEN sm.audit_status IN (1,4)
	//                     AND aas.auditcompletedate IS NOT NULL
	//                     AND sm.audit_allocation_date >= '$threeMonthsAgo'
	//                     THEN GREATEST(
	//                         DATEDIFF(aas.auditcompletedate, sm.audit_allocation_date),
	//                         0
	//                     )
	//                 END
	//             ), 2
	//         ) as avg_days_completion,

	//         COUNT(DISTINCT CASE 
	//             WHEN ac.cancelled_at >= '$threeMonthsAgo'
	//             THEN ac.coc_id
	//         END) as audits_cancelled
	//     ");

	//     $this->db->from('users u');
	//     $this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');
	//     $this->db->join('stock_management sm', 'sm.auditorid = u.id', 'left');
	//     $this->db->join('auditor_statement aas', 'aas.coc_id = sm.id', 'left');
	//     $this->db->join('auditor_review ar', 'ar.coc_id = sm.id', 'left');
	//     $this->db->join('auditor_cancellations ac', 'ac.auditor_id = u.id', 'left');

	//     $this->db->where('u.type', '5');
	//     $this->db->where('u.status', '1');


	//     if (!empty($post['search']['value'])) {
	//         $search = $post['search']['value'];
	//         $this->db->group_start();
	//         $this->db->like('ud.name', $search);
	//         $this->db->or_like('ud.surname', $search);
	//         $this->db->group_end();
	//     }

	//     $this->db->group_by('u.id');


	//     if ($type == 'count') {
	//         return $this->db->get()->num_rows(); // simple and safe
	//     }

	//     /* 🔽 SORTING */
	//     $columns = [
	//         'ud.name',
	//         'audits_completed',
	//         'audits_overdue',
	//         'audits_completed_no_findings',
	//         'audits_cancelled',
	//         'avg_days_completion'
	//     ];

	//     if (isset($post['order'])) {
	//         $column = $post['order'][0]['column'];
	//         $dir    = $post['order'][0]['dir'];

	//         if (isset($columns[$column])) {
	//             $this->db->order_by($columns[$column], $dir);
	//         }
	//     } else {
	//         $this->db->order_by('ud.name', 'ASC');
	//     }

	//     /* 📄 PAGINATION */
	//     if (isset($post['length']) && $post['length'] != -1) {
	//         $this->db->limit($post['length'], $post['start']);
	//     }

	//     return $this->db->get()->result_array();
	// }

	// public function getAuditorStatsLast3Months($type = 'all', $post = [])
	// {
	//     $currentDate    = date("Y-m-d");
	//     $threeMonthsAgo = date("Y-m-d", strtotime("-3 months"));

	//     $this->db->select("
	//         u.id as auditor_id,
	//         ud.name,
	//         ud.surname,

	//         COUNT(DISTINCT CASE 
	//             WHEN sm.audit_status IN (1,4)
	//             THEN sm.id
	//         END) as audits_completed,

	//         COUNT(DISTINCT CASE 
	//             WHEN ar.refix_date IS NOT NULL
	//             AND ar.refix_date <> ''
	//             AND ar.refix_date < '$currentDate'
	//             AND (aas.refixcompletedate IS NULL OR aas.refixcompletedate = '')
	//             THEN sm.id
	//         END) as audits_overdue,

	//         COUNT(DISTINCT CASE 
	//             WHEN sm.audit_status IN (1,4)
	//             AND IFNULL(ar.incomplete_point,0) = 0
	//             AND IFNULL(ar.cautionary_point,0) = 0
	//             THEN sm.id
	//         END) as audits_completed_no_findings,

	//         /* ✅ CORRECT AVG (NO DUPLICATION) */
	//         ROUND(AVG(avg_tbl.days), 2) as avg_days_completion,

	//         COUNT(DISTINCT CASE 
	//             WHEN ac.cancelled_at >= '$threeMonthsAgo'
	//             THEN ac.coc_id
	//         END) as audits_cancelled
	//     ");

	//     $this->db->from('users u');

	//     $this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');

	//     /* 🔥 FILTERED stock_management */
	//     $this->db->join(
	//         "(SELECT id, auditorid, audit_status, audit_allocation_date 
	//           FROM stock_management 
	//           WHERE audit_allocation_date >= '$threeMonthsAgo') sm",
	//         'sm.auditorid = u.id',
	//         'left',
	//         false
	//     );

	//     $this->db->join('auditor_statement aas', 'aas.coc_id = sm.id', 'left');
	//     $this->db->join('auditor_review ar', 'ar.coc_id = sm.id', 'left');
	//     $this->db->join('auditor_cancellations ac', 'ac.auditor_id = u.id', 'left');

	//     /* 🚀 AVG DERIVED TABLE (KEY FIX) */
	//     $this->db->join(
	//         "(SELECT 
	//             sm2.id,
	//             sm2.auditorid,
	//             DATEDIFF(aas2.auditcompletedate, sm2.audit_allocation_date) as days
	//           FROM stock_management sm2
	//           LEFT JOIN auditor_statement aas2 ON aas2.coc_id = sm2.id
	//           WHERE sm2.audit_status IN (1,4)
	//           AND aas2.auditcompletedate IS NOT NULL
	//           AND sm2.audit_allocation_date >= '$threeMonthsAgo'
	//         ) avg_tbl",
	//         'avg_tbl.auditorid = u.id',
	//         'left',
	//         false
	//     );

	//     $this->db->where('u.type', '5');
	//     $this->db->where('u.status', '1');

	//     /* 🔍 SEARCH */
	//     if (!empty($post['search']['value'])) {
	//         $search = $post['search']['value'];
	//         $this->db->group_start();
	//         $this->db->like('ud.name', $search);
	//         $this->db->or_like('ud.surname', $search);
	//         $this->db->group_end();
	//     }

	//     $this->db->group_by('u.id');

	//     /* 📊 COUNT */
	//     if ($type == 'count') {
	//         return $this->db->get()->num_rows();
	//     }

	//     /* 🔽 SORTING */
	//     $columns = [
	//         'ud.name',
	//         'audits_completed',
	//         'audits_overdue',
	//         'audits_completed_no_findings',
	//         'audits_cancelled',
	//         'avg_days_completion'
	//     ];

	//     if (isset($post['order'])) {
	//         $column = $post['order'][0]['column'];
	//         $dir    = $post['order'][0]['dir'];

	//         if (isset($columns[$column])) {
	//             $this->db->order_by($columns[$column], $dir);
	//         }
	//     } else {
	//         $this->db->order_by('ud.name', 'ASC');
	//     }

	//     /* 📄 PAGINATION */
	//     if (isset($post['length']) && $post['length'] != -1) {
	//         $this->db->limit($post['length'], $post['start']);
	//     }

	//     return $this->db->get()->result_array();
	// }

	public function getAuditorStatsLast3Months($type = 'all', $post = [])
	{
		$currentDate    = date("Y-m-d");
		$threeMonthsAgo = date("Y-m-d", strtotime("-3 months"));

		//[23-11-2026 perf] count = number of active auditors; same result as num_rows() of the grouped query below, without running it
		if ($type == 'count') {
			$this->db->select('COUNT(DISTINCT u.id) as total');
			$this->db->from('users u');
			$this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');
			$this->db->where('u.type', '5');
			$this->db->where('u.status', '1');
			if (!empty($post['search']['value'])) {
				$search = $post['search']['value'];
				$this->db->group_start();
				$this->db->like('ud.name', $search);
				$this->db->or_like('ud.surname', $search);
				$this->db->group_end();
			}
			$countrow = $this->db->get()->row_array();
			return isset($countrow['total']) ? (int) $countrow['total'] : 0;
		}

		$this->db->select("
        u.id as auditor_id,
        ud.name,
        ud.surname,

        COUNT(DISTINCT CASE 
            WHEN sm.audit_status IN (1,4)
            THEN sm.id
        END) as audits_completed,

        COUNT(DISTINCT CASE 
            WHEN ar.refix_date IS NOT NULL
            AND ar.refix_date <> ''
            AND ar.refix_date < '$currentDate'
            AND (aas.refixcompletedate IS NULL OR aas.refixcompletedate = '')
            THEN sm.id
        END) as audits_overdue,

        COUNT(DISTINCT CASE 
            WHEN sm.audit_status IN (1,4)
            AND IFNULL(ar.incomplete_point,0) = 0
            AND IFNULL(ar.cautionary_point,0) = 0
            THEN sm.id
        END) as audits_completed_no_findings,

       
        IFNULL(avg_tbl.avg_days_completion, 0) as avg_days_completion,

        IFNULL(ac.audits_cancelled, 0) as audits_cancelled
    ");
		//[23-11-2026 perf] was: COUNT(DISTINCT CASE WHEN ac.cancelled_at >= '$threeMonthsAgo' THEN ac.coc_id END) as audits_cancelled

		$this->db->from('users u');

		$this->db->join('users_detail ud', 'ud.user_id = u.id', 'left');


		$this->db->join(
			"(SELECT id, auditorid, audit_status, audit_allocation_date 
          FROM stock_management 
          WHERE audit_allocation_date >= '$threeMonthsAgo') sm",
			'sm.auditorid = u.id',
			'left',
			false
		);

		$this->db->join('auditor_statement aas', 'aas.coc_id = sm.id', 'left');
		$this->db->join('auditor_review ar', 'ar.coc_id = sm.id', 'left');
		//[23-11-2026 perf] joining every cancellation per auditor multiplied the audit rows; count them per auditor first
		// $this->db->join('auditor_cancellations ac', 'ac.auditor_id = u.id', 'left');
		$this->db->join(
			"(SELECT auditor_id, COUNT(DISTINCT coc_id) AS audits_cancelled
          FROM auditor_cancellations
          WHERE cancelled_at >= '$threeMonthsAgo'
          GROUP BY auditor_id) ac",
			'ac.auditor_id = u.id',
			'left',
			false
		);


		$this->db->join(
			"(SELECT
            sm2.auditorid,
            ROUND(AVG(
                GREATEST(
                    DATEDIFF(aas2.auditcompletedate, sm2.audit_allocation_date),
                    0
                )
            ), 2) AS avg_days_completion
          FROM stock_management sm2
          LEFT JOIN auditor_statement aas2 
                ON aas2.coc_id = sm2.id
          WHERE sm2.audit_status IN (1,4)
          AND aas2.auditcompletedate IS NOT NULL
          AND sm2.audit_allocation_date >= '$threeMonthsAgo'
          GROUP BY sm2.auditorid
        ) avg_tbl",
			'avg_tbl.auditorid = u.id',
			'left',
			false
		);

		$this->db->where('u.type', '5');
		$this->db->where('u.status', '1');


		if (!empty($post['search']['value'])) {
			$search = $post['search']['value'];
			$this->db->group_start();
			$this->db->like('ud.name', $search);
			$this->db->or_like('ud.surname', $search);
			$this->db->group_end();
		}

		$this->db->group_by('u.id');


		//[23-11-2026 perf] count is handled at the top of this method
		// if ($type == 'count') {
		// 	return $this->db->get()->num_rows();
		// }


		$columns = [
			'ud.name',
			'audits_completed',
			'audits_overdue',
			'audits_completed_no_findings',
			'audits_cancelled',
			'avg_days_completion'
		];

		if (isset($post['order'])) {
			$column = $post['order'][0]['column'];
			$dir    = $post['order'][0]['dir'];

			if (isset($columns[$column])) {
				$this->db->order_by($columns[$column], $dir);
			}
		} else {
			$this->db->order_by('ud.name', 'ASC');
		}


		if (isset($post['length']) && $post['length'] != -1) {
			$this->db->limit($post['length'], $post['start']);
		}

		return $this->db->get()->result_array();
	}

	/** Add findings for an auditor on 02-10-2026 */
	public function getfindingList($type, $requestdata = [])
	{

		$this->db->select('ar.*,ar.comments as auditor_comments,rs.statement statementname, rl.id AS finding_id,rl.findings AS findings,rl.installation_id,rl.subtype_id,rl.statement AS report_statement_id,rl.risk_type_classification,rl.risk_severity,rl.newbuild_default_outcome,rl.oldbuild_default_outcome,rl.ca_action_required,rl.cautionary_action_required,rl.disclosure_action_required,rl.psc_risk_band,
    	rl.regulation,rl.knowledge_link,rl.comments,rl.psc_risk_score,i.name installationtypename,s.name subtypename,concat(ad.name, " ", ad.surname) auditorname');

		$this->db->from('auditor_review ar');

		$this->db->join('report_statements rs', 'rs.id=ar.statement', 'left');

		$this->db->join('report_listing rl', 'rl.id=ar.findings', 'left');

		$this->db->join('installationtype i', 'i.id=ar.installationtype', 'left');

		$this->db->join('installationsubtype s', 's.id=ar.subtype', 'left');

		$this->db->join('users_detail ad', 'ad.user_id=ar.auditor_id', 'left');

		$this->db->join('custom c4', 'c4.c_id=ar.reviewtype and c4.type="4"', 'left');



		if (isset($requestdata['id'])) 			$this->db->where('ar.id', $requestdata['id']);

		if (isset($requestdata['coc_id'])) 		$this->db->where('ar.coc_id', $requestdata['coc_id']);

		if (isset($requestdata['reviewtype'])) 	$this->db->where('ar.reviewtype', $requestdata['reviewtype']);

		if (isset($requestdata['auditorid'])) 	$this->db->where('ar.auditor_id', $requestdata['auditorid']);

		if (isset($requestdata['plumberid'])) 	$this->db->where('ar.plumber_id', $requestdata['plumberid']);

		if (isset($requestdata['status'])) 		$this->db->where('ar.status', $requestdata['status']);



		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = $requestdata['search']['value'];



			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];

				$this->db->group_start();

				if ($page == 'adminaudithistroy') {

					$this->db->like('DATE_FORMAT(ar.created_at,"%d-%m-%Y")', $searchvalue, 'both');

					$this->db->or_like('ad.name', $searchvalue, 'both');

					$this->db->or_like('i.name', $searchvalue, 'both');

					$this->db->or_like('s.name', $searchvalue, 'both');

					$this->db->or_like('rl.statement', $searchvalue, 'both');

					$this->db->or_like('c4.name', $searchvalue, 'both');
				}

				$this->db->group_end();
			}
		}

		if (isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column'] != '' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir'] != '') {

			if (isset($requestdata['page'])) {

				$page = $requestdata['page'];

				if ($page == 'adminaudithistroy') {

					$column = ['ar.created_at', 'ad.name', 'i.name', 's.name', 'rl.statement', 'c4.name'];

					$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
				}
			}
		}

		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		return $result;
	}

	
	public function actionFindings($data)
	{
		$this->db->trans_begin();

		$userid = $this->getUserID();
		$id 			= 	$data['id'] ?? '';
		$datetime = date('Y-m-d H:i:s');

		$request = [
			'updated_at' => $datetime,
			'updated_by' => $userid
		];

		if (isset($data['cocid']))	$request['coc_id'] = $data['cocid'];

		if (isset($data['auditorid']))	$request['auditor_id'] = $data['auditorid'];

		if (isset($data['plumberid']))	$request['plumber_id'] = $data['plumberid'];

		if (isset($data['reviewtype']))	$request['reviewtype'] = $data['reviewtype'];

		if (isset($data['installationtype'])) $request['installationtype'] = $data['installationtype'];

		if (isset($data['subtype'])) $request['subtype'] = $data['subtype'];

		if (isset($data['statement'])) $request['statement'] = $data['statement'];

		if (isset($data['finding_id'])) $request['findings'] = $data['finding_id'];

		if (isset($data['reference'])) $request['reference'] = $data['reference'];

		if (isset($data['link'])) $request['link'] = $data['link'];

		if (isset($data['comments'])) $request['comments'] = $data['comments'];

		if (isset($data['images'])) $request['file'] = is_array($data['images']) ? implode(',', $data['images']) :  $data['images'];

		if (isset($data['evidence_file'])) $request['evidence_file'] = is_array($data['evidence_file']) ? implode(',', $data['evidence_file']) : $data['evidence_file'];

		if (isset($data['evidence_status'])) $request['evidence_status'] = $data['evidence_status'];

		if (isset($data['evidence_accepted'])) $request['evidence_accepted'] = $data['evidence_accepted'];

		if (isset($data['plumber_comments'])) $request['plumber_comments'] = $data['plumber_comments'];

		if (isset($data['point'])) 	$request['point'] = $data['point'];

		if (isset($data['point'])) 	$request['reportlisting_point'] = $data['point'];

		if (isset($data['status'])) $request['status'] 				= $data['status'];

	
		if ($id == '') {

			$request['created_at'] = $datetime;

			$request['created_by'] = $userid;

			$this->db->insert('auditor_review', $request);

			$insertid = $this->db->insert_id();

		} else {

			$this->db->update('auditor_review', $request, ['id' => $id]);
			$insertid = $id;
		}

		
		if (isset($data['refixperiod']) && isset($data['status'])) {

			$list = $this->getReviewList('row', ['id' => $insertid]);



			if ($list['reviewtype'] == '1') {

				$reviewstatus			= $data['status'];

				$listrefixdate 			= $list['refix_date'];



				if ($listrefixdate == '' && $reviewstatus == '0') {

					$refixdate 			= date('Y-m-d', strtotime(date('d-m-Y') . ' +' . $data['refixperiod'] . 'days'));

					$this->db->update('auditor_review', ['refix_date' => $refixdate], ['id' => $insertid]);
				}			
			}
		}


		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	public function getPreviousFindingOccurrencesByPlumber($plumber_id, $current_coc_id)
	{
		$this->db->select("findings,

			SUM(CASE WHEN reviewtype = 3 THEN 1 ELSE 0 END) AS previous_compliments,

			SUM(CASE WHEN reviewtype = 2 THEN 1 ELSE 0 END) AS previous_cautionary,

			SUM(CASE WHEN reviewtype = 5 THEN 1 ELSE 0 END) AS previous_disclosures,

			SUM(CASE WHEN reviewtype = 1 THEN 1 ELSE 0 END) AS previous_corrective
			
		", false);

		$this->db->from('auditor_review');

		$this->db->where('plumber_id', $plumber_id);
		$this->db->where('coc_id !=', $current_coc_id);

		$this->db->where_in('reviewtype', [1, 2, 3, 5]);

		$this->db->group_by('findings');

		$query = $this->db->get();

		$result = [];

		foreach ($query->result_array() as $row) {

			$result[$row['findings']] = [
				'previous_compliments' => (int) $row['previous_compliments'],
				'previous_cautionary'  => (int) $row['previous_cautionary'],
				'previous_disclosures' => (int) $row['previous_disclosures'],
				'previous_corrective'  => (int) $row['previous_corrective']
			];
		}

		return $result;
	}

	public function getTop20AuditFails($cocid,$plumberid)
	{
		$this->db->select('i.name AS installation_type,s.name AS installation_subtype,rs.statement AS statement,rl.findings AS findings,COUNT(*) AS finding_count');

		$this->db->from('auditor_review ar');

		$this->db->join('report_statements rs','rs.id = ar.statement','left');

		$this->db->join('report_listing rl','rl.id = ar.findings','left');

		$this->db->join('installationtype i','i.id = ar.installationtype','left');

		$this->db->join('installationsubtype s','s.id = ar.subtype','left');

		$this->db->where('ar.reviewtype', '1');
		$this->db->where('ar.plumber_id', $plumberid);
		$this->db->where('ar.coc_id', $cocid);

		$this->db->group_by([
			'ar.installationtype',
			'ar.subtype',
			'ar.statement',
			'ar.findings'
		]);

		$this->db->order_by('finding_count', 'DESC');
		$this->db->limit(20);

		return $this->db->get()->result_array();
	}


	

	
}
