<?php



class Resellers_Model extends CC_Model

{

	public function getStockCount()

	{

		$this->db->select('COUNT(id) as COUNT');

		$this->db->from('stock_management');

		$this->db->where('user_id', '0');

		$query = $this->db->get();

		$result = $query->row_array();

		return $result;	

	}

	public function getList($type, $requestdata=[], $querydata=[])

	{ 

		$select = [];

		

		if(in_array('users', $querydata)){

			$users 			= 	[ 

									'u.id','u.email','u.formstatus','u.status' 
								];//,'u.password_raw'


			

			$select[] 		= 	implode(',', $users);

		}

		

		if(in_array('usersdetail', $querydata)){

			$usersdetail 	= 	[ 

									'ud.id as usersdetailid','ud.user_id as usersid','ud.title','ud.name','ud.surname','ud.dob','ud.gender','ud.company_name','ud.company','ud.reg_no','ud.vat_no','ud.contact_person','ud.home_phone','ud.mobile_phone','ud.mobile_phone2','ud.work_phone','ud.email2','ud.file1','ud.file2','ud.coc_purchase_limit', 'ud.vat_vendor','ud.billing_email','ud.billing_contact'

								];

								

			$select[] 		= 	implode(',', $usersdetail);

		}

		

		if(in_array('coccount', $querydata)){

			$coccountnt 	= 	[ 

									'cc.id as coccountid, cc.count as count'

								];

			

			$select[] 		= 	implode(',', $coccountnt);

		}

		

		if(in_array('physicaladdress', $querydata)){

			$select[] 		= 	'concat_ws("@-@", ua1.id, ua1.user_id, ua1.address, ua1.suburb, ua1.city, ua1.province, ua1.postal_code, ua1.type)  as physicaladdress';

		}

		

		if(in_array('postaladdress', $querydata)){

			$select[]		= 	'concat_ws("@-@", ua2.id, ua2.user_id, ua2.address, ua2.suburb, ua2.city, ua2.province, ua2.postal_code, ua2.type)  as postaladdress';

		}

		

		if(in_array('billingaddress', $querydata)){

			$select[]		= 	'concat_ws("@-@", ua3.id, ua3.user_id, ua3.address, ua3.suburb, ua3.city, ua3.province, ua3.postal_code, ua3.type)  as billingaddress';

		}

		

		$this->db->select(implode(',', $select));

		$this->db->from('users u');

		if(in_array('usersdetail', $querydata))			$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

		if(in_array('physicaladdress', $querydata)) 	$this->db->join('users_address ua1', 'ua1.user_id=u.id and ua1.type="1"', 'left');

		if(in_array('postaladdress', $querydata))		$this->db->join('users_address ua2', 'ua2.user_id=u.id and ua2.type="2"', 'left');

		if(in_array('billingaddress', $querydata))		$this->db->join('users_address ua3', 'ua3.user_id=u.id and ua3.type="3"', 'left');	

		if(in_array('coccount', $querydata))			$this->db->join('coc_count cc', 'cc.user_id=u.id', 'left');	

		

		if(isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);



		$this->db->where('u.type', '6');



		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){

			$this->db->limit($requestdata['length'], $requestdata['start']);

		}

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			$column = ['u.id', 'ud.company','u.email','ud.mobile_phone','cc.count' ];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

		}

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = $requestdata['search']['value'];

			$this->db->group_start();

				$this->db->like('ud.name', $searchvalue);

				$this->db->or_like('u.email', $searchvalue);

				$this->db->or_like('ud.mobile_phone', $searchvalue);

				$this->db->or_like('ud.company', $searchvalue);

			$this->db->group_end();

		}

		if ((isset($requestdata['customsearch']) && $requestdata['customsearch'] == 'resellersearch')) {
			$this->db->join('users_address ua_1', 'ua_1.user_id = u.id AND ua_1.type = "2"', 'left');
			
	  }

	
		
		if(isset($requestdata['customsearch'])){			

			if($requestdata['customsearch']=='resellersearch'){

				if(isset($requestdata['search_email']) && $requestdata['search_email']!='') $this->db->like('u.email', $requestdata['search_email']);

				if(isset($requestdata['search_suburb']) && $requestdata['search_suburb']!='') $this->db->like('ua_1.suburb', $requestdata['search_suburb']);

				if(isset($requestdata['search_province']) && $requestdata['search_province']!='') $this->db->like('ua_1.province', $requestdata['search_province']);

				if(isset($requestdata['search_city']) && $requestdata['search_city']!='') $this->db->like('ua_1.city', $requestdata['search_city']);

				if(isset($requestdata['search_company_details']) && $requestdata['search_company_details']!='') $this->db->like('ud.company', $requestdata['search_company_details']);

			}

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



	public function getCocList($type, $requestdata=[])

	{ 



		$users 			= 	[ 

								'u.id','u.email','u.formstatus','u.status' 

							];//,'u.password_raw'

		$usersdetail 	= 	[ 

								'ud.id as usersdetailid','ud.user_id as usersid','ud.title','ud.name','ud.surname','ud.dob','ud.gender','ud.company_name','ud.company','ud.reg_no','ud.vat_no','ud.contact_person','ud.home_phone','ud.mobile_phone','ud.mobile_phone2','ud.work_phone','ud.email2','ud.file1','ud.file2','ud.coc_purchase_limit', 'ud.vat_vendor'

							];



		$this->db->select('

			'.implode(',', $users).',

			'.implode(',', $usersdetail).',

			concat_ws("@-@", ua1.id, ua1.user_id, ua1.address, ua1.suburb, ua1.city, ua1.province, ua1.postal_code, ua1.type)  as physicaladdress,

			concat_ws("@-@", ua2.id, ua2.user_id, ua2.address, ua2.suburb, ua2.city, ua2.province, ua2.postal_code, ua2.type)  as postaladdress,

			concat_ws("@-@", ua3.id, ua3.user_id, ua3.address, ua3.suburb, ua3.city, ua3.province, ua3.postal_code, ua3.type)  as billingaddress');



		$this->db->from('users u');

		$this->db->join('users_detail ud', 'ud.user_id=u.id', 'left');

		$this->db->join('users_address ua1', 'ua1.user_id=u.id and ua1.type="1"', 'left');

		$this->db->join('users_address ua2', 'ua2.user_id=u.id and ua2.type="2"', 'left');

		$this->db->join('users_address ua3', 'ua3.user_id=u.id and ua3.type="3"', 'left');		

		

		if(isset($requestdata['id'])) 					$this->db->where('u.id', $requestdata['id']);



		$this->db->where('u.type', '6');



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

		$datetime					= 	date('Y-m-d H:i:s');

		$idarray					= 	[];

		

		if(isset($data['email'])) 				$request['email'] 				= $data['email'];

		if(isset($data['password'])) 			$request['password'] 			= md5($data['password']);

		//if(isset($data['password'])) 			$request['password_raw'] 		= $data['password'];

		$request['type'] 		= '6';

		$request['mailstatus'] 	= '1';

		$request['formstatus'] 	= '1';
		
		$request['status'] 		= (isset($data['status'])) ? $data['status'] : '0';

		

		//users insert & update

		if(isset($request)){	

			$usersid	= 	$data['usersid'];			

			if($usersid==''){					

				$users = $this->db->insert('users', $request);

				$usersid = $this->db->insert_id();

			}

			else{



				$users = $this->db->update('users', $request, ['id' => $usersid]);

			}					

		}



		//coc_count insert & update

		$request10['user_id'] = $usersid;

		$request10['created_by'] = $usersid;

		$request10['created_at'] = $datetime;

		$coccountid	= 	$data['coccountid'];

		if($coccountid==''){

			$request10['count']  = $data['coc_purchase_limit'];

			$coccount = $this->db->insert('coc_count', $request10);

			$coccountinsertid = $this->db->insert_id();

		}else{

			$newcoc = isset($data['coc_purchase_limit']) ? $data['coc_purchase_limit'] : '0';



			$stockcount = $this->db->select('count(id) as stockcount')->from('stock_management')->where('user_id', $usersid)->get()->row_array();

			$stockcount = isset($stockcount['stockcount']) ? $stockcount['stockcount'] : '0';



			$totalstock = $newcoc - $stockcount;

			

			if($totalstock < 0){

				return 'outofstock';

			}

			

			$request10['count'] = $totalstock;



			$coccount = $this->db->update('coc_count', $request10, ['id' => $coccountid]);

			$coccountinsertid = $coccountid;

			$request_log['user_id'] 		= $coccountid;
			$request_log['action']  		= 'count updated in Reseller stock update action';
			$request_log['previous_count'] 	= $newcoc;
			$request_log['updated_count'] 	= $totalstock;
			$request_log['up_down'] 		= '2';
			$this->db->insert('coc_count_log',$request_log);

		}

		

		if(isset($data['title'])) 				$request1['title'] 				= $data['title'];

		if(isset($data['name'])) 				$request1['name'] 				= $data['name'];

		if(isset($data['surname'])) 			$request1['surname'] 			= $data['surname'];

		if(isset($data['dob'])) 				$request1['dob'] 				= date('Y-m-d', strtotime($data['dob']));

		if(isset($data['gender'])) 				$request1['gender'] 			= $data['gender'];		

		if(isset($data['company_name'])) 		$request1['company_name'] 		= $data['company_name'];

		if(isset($data['reg_no'])) 				$request1['reg_no'] 			= $data['reg_no']; 

		if(isset($data['vat_no'])) 				$request1['vat_no'] 			= $data['vat_no'];

		if(isset($data['vat_vendor'])) 			$request1['vat_vendor'] 		= $data['vat_vendor'];

		if(isset($data['home_phone'])) 			$request1['home_phone'] 		= $data['home_phone'];

		if(isset($data['mobile_phone'])) 		$request1['mobile_phone'] 		= $data['mobile_phone'];

		if(isset($data['work_phone'])) 			$request1['work_phone'] 		= $data['work_phone'];

		if(isset($data['image1'])) 				$request1['file1'] 				= $data['image1'];

		if(isset($data['image2'])) 				$request1['file2'] 				= $data['image2'];

		if(isset($data['mobile_phone2'])) 		$request1['mobile_phone2'] 		= $data['mobile_phone2'];

		if(isset($data['email2'])) 				$request1['email2'] 			= $data['email2'];

		if(isset($data['company'])) 			$request1['company'] 			= $data['company'];

		if(isset($data['coc_purchase_limit'])) 	$request1['coc_purchase_limit'] = $data['coc_purchase_limit'];

		if(isset($data['billing_email'])) 	$request1['billing_email'] = $data['billing_email'];

		if(isset($data['billing_contact'])) 	$request1['billing_contact'] = $data['billing_contact'];



		$request1['vat_vendor'] = (isset($data['vat_vendor'])) ? $data['vat_vendor'] : '0';

		

		//users_detail insert & update

		if(isset($request1)){

			$usersdetailid	= 	$data['usersdetailid'];

			

			$request1['user_id'] = $usersid;

			if(isset($data['roletype']) && $data['roletype']=='1'){

				$request1['status'] = (isset($data['status'])) ? $data['status'] : '0';			

			}else{

				isset($data['status']) ? $request1['status'] = $data['status'] : '0';	

			}

			if($usersdetailid==''){

				$usersdetail = $this->db->insert('users_detail', $request1);

				$usersdetailinsertid = $this->db->insert_id();

			}else{

				$usersdetail = $this->db->update('users_detail', $request1, ['id' => $usersdetailid]);

				$usersdetailinsertid = $usersdetailid;

			}

			

			$idarray['usersdetailid'] = $usersdetailinsertid;

		}

		

		//users_address insert & update

		if(isset($data['address']) && count($data['address'])){

			$usersaddressinsertids = [];

			foreach($data['address'] as $key => $request3){

				// if(isset($data['user_id'])) $request3['user_id'] = $data['user_id'];

				$request3['user_id'] = $usersid;

				if($request3['id']==''){

					$usersaddress = $this->db->insert('users_address', $request3);

					$usersaddressinsertids[$request3['type']] = $this->db->insert_id();

				}else{

					$usersaddress = $this->db->update('users_address', $request3, ['id' => $request3['id']]);

					$usersaddressinsertids[$request3['type']] = $request3['id'];

				}

			}

			

			$idarray['usersaddressinsertid'] = $usersaddressinsertids;

		}	

				

		if($this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else

		{

			$this->db->trans_commit();

			return $idarray;

		}

	}

		public function getInvoiceList($type, $requestdata=[])



	{		

         // echo "<pre>";print_r($requestdata);die;

        $query=$this->db->select('



			t1.*,



        	t2.inv_id as inv_id2, sum(t2.total_due) as total_due, sum(t2.quantity) as quantity, sum(t2.cost_value) as cost_value, sum(t2.delivery_cost) as delivery_cost,



			t3.reg_no, t3.id, t3.name name, t3.surname surname, t3.company company, t3.company_name company_name,t3.vat_no vat_no, t3.email2, t3.home_phone,



			t4.type,t4.address,t4.province, t4.suburb, t4.city,



			c1.name as orderstatusname



		');



        $this->db->from('invoice t1');



        $this->db->join('coc_orders t2','t2.inv_id = t1.inv_id', 'left');



        $this->db->join('users_detail t3', 't3.user_id = t1.user_id', 'left');



        $this->db->join('users_address t4', 't4.user_id = t1.user_id AND t4.type=1', 'left');



		//$this->db->join('users_company t5', 't5.user_id = t1.user_id', 'left');



		$this->db->join('users u', 'u.id=t1.user_id', 'inner');



		$this->db->join('custom c1', 'c1.c_id=t1.order_status and c1.type="7"', 'left');

		if((isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='') || (isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='')	 )
			$this->db->join('stock_management sm', 'sm.inv_id=t1.inv_id', 'left');



		$this->db->where('u.type', '6');



		



		if(isset($requestdata['id'])) 		$this->db->where('t1.inv_id', $requestdata['id']);



		if(isset($requestdata['user_id'])) 	$this->db->where('t1.user_id', $requestdata['user_id']);



		



		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){



			$this->db->limit($requestdata['length'], $requestdata['start']);



		}

		if(isset($requestdata['start_date_range']) && $requestdata['start_date_range']!='') 			
			$this->db->where('DATE(t1.created_at) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));

		if(isset($requestdata['end_date_range']) && $requestdata['end_date_range']!='') 				
			$this->db->where('DATE(t1.created_at) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));

		if(isset($requestdata['reseller_name']) && $requestdata['reseller_name']!='') 
			$this->db->like('t3.company', $requestdata['reseller_name']);	

		if(isset($requestdata['start_coc_range']) && $requestdata['start_coc_range']!='')
			$this->db->where('sm.id >=', $requestdata['start_coc_range']);

		if(isset($requestdata['end_coc_range']) && $requestdata['end_coc_range']!='')	
			$this->db->where('sm.id <=', $requestdata['end_coc_range']);

		if(isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range']!='') 		
			$this->db->where('t1.inv_id >=', $requestdata['start_invoice_range']);

		if(isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range']!='') 			
			$this->db->where('t1.inv_id <=', $requestdata['end_invoice_range']);	

		if(isset($requestdata['invstatus']) && $requestdata['invstatus']!='') 	
			$this->db->where_in('t1.status', $requestdata['invstatus']);



		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

             //echo "first";

			if(isset($requestdata['page'])){

                    //echo "second";

				$page = $requestdata['page'];



				if($page=='companyaccount'){

                            // echo "third";die;

					$column = ['t1.description', 't1.inv_id', 't1.created_at', 't2.total_due', 't1.status'];



				}



			}else{

                   //echo "fourth";die;

				$column = ['inv_id', 'created_at', 'company_name', 'reg_no', 'description', 'total_cost', 'internal_inv'];



			}			



			



			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);



		}







		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){



			$searchvalue = strtolower(trim($requestdata['search']['value']));



			$this->db->group_start();			



			if($searchvalue=='paid'){



				$this->db->where('t1.status', '1');



			}



			else if($searchvalue=='not paid' || $searchvalue=='unpaid'){



				$this->db->where('t1.status', '0');



			}



			else{					



				if(isset($requestdata['page'])){



					$page = $requestdata['page'];



					if($page=='companyaccount'){



						$this->db->like('t1.description', $searchvalue);



						$this->db->or_like('t1.inv_id', $searchvalue);



						$this->db->or_like('DATE_FORMAT(t1.created_at,"%d-%m-%Y")', $searchvalue);



						$this->db->or_like('t2.total_due', $searchvalue);



						$this->db->or_like('t1.status', $searchvalue);



					}



				}else{



					$this->db->like('t1.inv_id', $searchvalue);



					$this->db->or_like('t1.description', $searchvalue);



					$this->db->or_like('DATE_FORMAT(t1.created_at,"%d-%m-%Y")', $searchvalue);



					$this->db->or_like('t1.total_cost', $searchvalue);



					$this->db->or_like('t1.internal_inv', $searchvalue);



					$this->db->or_like('t3.company_name', $searchvalue);



					$this->db->or_like('t3.company', $searchvalue);



					$this->db->or_like('t3.reg_no', $searchvalue);



				}			



			}



			$this->db->group_end();



		}



		



		$this->db->group_by('t1.inv_id');



		



		if($type=='count'){



			$result = $this->db->count_all_results();



		}else{



			$query = $this->db->get();



			



			if($type=='all') 		$result = $query->result_array();



			elseif($type=='row') 	$result = $query->row_array();



		}



   



		return $result;



	}

	/* [08-12-2026 perf] Admin > Accounts > Reseller Invoices list (getInvoiceList kept as it is).
	   Same 2-step query as Company Invoices (Company_Model::getUserTypeInvoiceList) with users type 6 and the Reseller Name filter. */
	public function getResellerInvoiceList($type, $requestdata=[])
	{
		$this->load->model('Company_Model');
		return $this->Company_Model->getUserTypeInvoiceList('6', $type, $requestdata, 'reseller_name');
	}



}