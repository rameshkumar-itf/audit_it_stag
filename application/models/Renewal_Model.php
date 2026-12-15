<?php



class Renewal_Model extends CC_Model

{

	public function getList($type, $requestdata = [])

	{

		$this->db->select('inv.*,sum(c.cost_value) as cost_value, sum(c.vat) as total_vat, sum(c.discount_amount) as total_discount, ud.name, ud.surname, ud.status as userstatus, up.registration_no, us.expirydate, group_concat(ul.limitation SEPARATOR ", ") as limits');

		$this->db->from('invoice inv');

		$this->db->join('coc_orders c', 'c.inv_id = inv.inv_id', 'left');

		$this->db->join('users_detail ud', 'ud.user_id = inv.user_id', 'left');

		$this->db->join('users_plumber up', 'up.user_id = inv.user_id', 'left');

		$this->db->join('users_disciplinary ul', 'ul.user_id = inv.user_id and ul.status="1"', 'left');

		$this->db->join('users us', 'us.id = inv.user_id', 'left');

		$this->db->group_start();

		$this->db->where('inv.inv_type', '2');

		$this->db->or_where('inv.inv_type', '3');

		$this->db->or_where('inv.inv_type', '4');
		$this->db->or_where('inv.inv_type', '5'); /* 09/06/2023 */

		$this->db->group_end();

		// $this->db->order_by("inv.inv_id", "desc"); 

		$this->db->group_by('inv.inv_id');


		if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {

			$this->db->limit($requestdata['length'], $requestdata['start']);
		}

		if (isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '')
			$this->db->where('DATE(inv.created_at) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));

		if (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '')
			$this->db->where('DATE(inv.created_at) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));

		if (isset($requestdata['reg_no']) && $requestdata['reg_no'] != '')
			$this->db->like('up.registration_no', $requestdata['reg_no']);

		if (isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range'] != '')
			$this->db->where('inv.inv_id >=', $requestdata['start_invoice_range']);

		if (isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range'] != '')
			$this->db->where('inv.inv_id <=', $requestdata['end_invoice_range']);

		if (isset($requestdata['invstatus']) && $requestdata['invstatus'] != '')
			$this->db->where_in('inv.status', $requestdata['invstatus']);


		if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {

			$column = ['inv.inv_id', 'inv.created_at', 'ud.name', 'up.registration_no', 'inv.description', 'inv.total_cost', 'inv.status', 'inv.payment_date', 'inv.internal_inv'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
		}



		if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {

			$searchvalue = trim($requestdata['search']['value']);

			if ($searchvalue == 'Paid') {

				$this->db->where('inv.status', '1');
			} elseif ($searchvalue == 'Unpaid') {

				$this->db->where('inv.status', '0');
			} else {

				$this->db->group_start();

				$this->db->like('inv.inv_id', $searchvalue);

				$this->db->or_like('ud.name', $searchvalue);

				$this->db->or_like('ud.surname', $searchvalue);

				$this->db->or_like('up.registration_no', $searchvalue);

				$this->db->or_like('inv.description', $searchvalue);

				$this->db->or_like('inv.total_cost', $searchvalue);

				$this->db->or_like('inv.internal_inv', $searchvalue);

				$this->db->or_like('inv.payment_date', $searchvalue);

				$this->db->group_end();
			}
		}



		if ($type == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();



			if ($type == 'all') 		$result = $query->result_array();

			elseif ($type == 'row') 	$result = $query->row_array();
		}



		// echo $this->db->last_query();

		// exit;





		return $result;
	}



	/*public function getUserids()

	{

		$this->db->select('us.id, us.expirydate, up.designation');		

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '0', 'DATE_SUB(DATE(us.expirydate), INTERVAL 30 DAY) <=' => date('Y-m-d'), 'DATE(us.expirydate) >=' => date('Y-m-d')]);

		$this->db->group_by('us.id');

		//$this->db->limit(20); // to get 20 members for live testing.

		$result = $this->db->get()->result_array();		

		echo $this->db->last_query();

		return $result;

	}*/



	public function getUserids($days)

	{

		$this->db->select('us.id, us.expirydate, up.designation');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'left');

		$this->db->join('users_detail as ud', 'ud.user_id=us.id', 'left');



		$this->db->where_in('ud.status', ['1', '2', '3', '6']);

		$this->db->where(['us.type' => '3', 'us.expirystatus' => '0', 'DATE_SUB(DATE(us.expirydate), INTERVAL ' . $days . ' DAY) <=' => date('Y-m-d'), 'DATE(us.expirydate) >=' => date('Y-m-d')]);



		$this->db->group_by('us.id');

		//$this->db->limit(20); // to get 20 members for live testing.

		$result = $this->db->get()->result_array();

		// echo $this->db->last_query();die;

		return $result;
	}



	public function getUseridsNinetydays()

	{

		$this->db->select('us.id, us.email, us.expirydate, up.designation');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		// $this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '0', 'up.designation' => '4']);

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '0', 'up.designation' => '4']);

		$this->db->where('DATE(us.expirydate) = DATE_ADD(DATE(curdate()), INTERVAL 90 DAY)');

		$this->db->group_by('us.id');

		$result = $this->db->get()->result_array();

		// echo '<pre>'.$this->db->last_query();die;

		return $result;
	}



	public function getRenewalPlumbers()

	{

		$date = date('Y-m-d');

		$this->db->select('us.id, us.email, us.expirydate, us.old_expirydate, us.renewal_date, up.designation, up.registration_no, ud.name, ud.surname, us.old_expirydate, ud.status');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		$this->db->join('users_detail as ud', 'ud.user_id=us.id', 'inner');

		// $this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '0']);

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '0', 'up.designation' => '4']);

		// $this->db->where(['us.type' => '3']);

		// $this->db->where_in('us.status', ['1','2']);

		// $this->db->where('ud.status !=', '2');

		$this->db->where_in('ud.status', ['1', '2']);

		/*$this->db->group_start();

				$this->db->where('DATE(us.expirydate) <= DATE(curdate())');

				// $this->db->or_where('DATE(us.old_expirydate) <= DATE(curdate())');

				$this->db->or_where('DATE(us.old_expirydate) >= DATE(curdate())');

		$this->db->group_end();*/

		$this->db->group_by('us.id');

		$result = $this->db->get()->result_array();

		// echo '<pre>'.$this->db->last_query();die;

		return $result;
	}



	public function getRenewalPlumbers1()

	{

		$this->db->select('us.id, us.email, us.expirydate, us.old_expirydate, us.renewal_date, up.designation, up.registration_no, ud.name, ud.surname, us.old_expirydate, ud.status');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		$this->db->join('users_detail as ud', 'ud.user_id=us.id', 'inner');

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '0']);

		$this->db->group_start();

		$this->db->where('DATE(us.expirydate) = DATE(curdate())');

		$this->db->or_where('DATE(us.old_expirydate) = DATE(curdate())');

		$this->db->group_end();

		$this->db->group_by('us.id');

		$result = $this->db->get()->result_array();

		// echo '<pre>'.$this->db->last_query();die;

		return $result;
	}



	/*public function getUserids_alert2() 

	{	

		$this->db->select('us.id, us.expirydate, up.designation, inv.inv_id, coc.id as cocid');	

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		$this->db->join('invoice inv', 'inv.inv_id=us.expiryinvoiceid', 'inner');

		$this->db->join('coc_orders coc', 'coc.inv_id=inv.inv_id', 'inner');

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '1', 'DATE(us.expirydate) <=' => date('Y-m-d'), 'inv.inv_type' => '2', 'inv.status' => '0']);

		$this->db->group_by('us.id');

		$result = $this->db->get()->result_array();			

		

		return $result;

	}*/



	public function getUserids_alert2($days)

	{
		/* 30/08/2022 */
		$plumber_new_status = $this->config->item('plumber_new_status');
		array_push($plumber_new_status, '2', '3', '6');

		$this->db->select('us.id, us.expirydate, up.designation, inv.inv_id, coc.id as cocid');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'left');

		$this->db->join('invoice inv', 'inv.inv_id=us.expiryinvoiceid', 'left');

		$this->db->join('coc_orders coc', 'coc.inv_id=inv.inv_id', 'left');

		// $this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '1', 'DATE(us.expirydate) <=' => date('Y-m-d'), 'inv.inv_type' => '2', 'inv.status' => '0']);



		$this->db->join('users_detail as ud', 'ud.user_id=us.id', 'left');

		//$this->db->where_in('ud.status',['1', '2', '3', '6']);/* 30/08/2022 */

		$this->db->where_in('ud.status', $plumber_new_status);/* 30/08/2022 */


		$this->db->where(['us.type' => '3', 'us.expirystatus' => '1', 'DATE(us.expirydate) <=' => date('Y-m-d', strtotime('+' . $days . ' days')), 'inv.inv_type' => '2', 'inv.status' => '0']);

		$this->db->group_by('us.id');

		$result = $this->db->get()->result_array();



		return $result;
	}



	/*public function getUserids_alert3()

	{

		$this->db->select('us.id, us.expirydate, up.designation, inv.inv_id, coc.id as cocid');		

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		$this->db->join('invoice inv', 'inv.inv_id=us.expiryinvoiceid', 'inner');

		$this->db->join('coc_orders coc', 'coc.inv_id=inv.inv_id', 'inner');

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '2', 'DATE_ADD(DATE(us.expirydate), INTERVAL 1 DAY) <=' => date('Y-m-d'), 'inv.inv_type' => '3', 'inv.status' => '0']);

		$this->db->group_by('us.id');	

		$result = $this->db->get()->result_array();	

		

		return $result;

	}*/



	public function getUserids_alert3($days)

	{
		/* 30/08/2022 */
		$plumber_new_status = $this->config->item('plumber_new_status');
		array_push($plumber_new_status, '2', '3', '6');

		$this->db->select('us.id, us.expirydate, up.designation, inv.inv_id, coc.id as cocid');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'left');

		$this->db->join('invoice inv', 'inv.inv_id=us.expiryinvoiceid', 'left');

		$this->db->join('coc_orders coc', 'coc.inv_id=inv.inv_id', 'left');

		// $this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '2', 'DATE_ADD(DATE(us.expirydate), INTERVAL 1 DAY) <=' => date('Y-m-d'), 'inv.inv_type' => '3', 'inv.status' => '0']);

		$this->db->join('users_detail as ud', 'ud.user_id=us.id', 'left');

		//$this->db->where_in('ud.status',['1', '2', '3', '6']);/* 30/08/2022 */
		$this->db->where_in('ud.status', $plumber_new_status);/* 30/08/2022 */


		$this->db->where(['us.type' => '3', 'us.expirystatus' => '2', 'DATE_ADD(DATE(us.expirydate), INTERVAL ' . $days . ' DAY) <=' => date('Y-m-d'), 'inv.inv_type' => '2', 'inv.status' => '0']);

		$this->db->group_by('us.id');

		$result = $this->db->get()->result_array();



		return $result;
	}



	public function getUserids_alert4()

	{

		$this->db->select('us.id, us.email, us.expirydate, up.designation, inv.inv_id, ud.name, ud.surname, ud.mobile_phone');

		$this->db->from('users us');

		$this->db->join('users_plumber as up', 'up.user_id=us.id', 'inner');

		$this->db->join('users_detail as ud', 'ud.user_id=us.id', 'inner');

		$this->db->join('invoice inv', 'inv.inv_id=us.expiryinvoiceid', 'inner');

		/* 09/11/2022 */
		//$this->db->where(['us.type' => '3', 'us.status' => '1', 'us.expirystatus' => '3', 'inv.inv_type' => '4', 'inv.status' => '0']);

		$this->db->where(['us.type' => '3', 'us.status' => '1', 'inv.inv_type !=' => '1', 'inv.status' => '0', 'DATE(us.expirydate) <' => date('Y-m-d')]);
		/* 09/11/2022 */

		$result = $this->db->get()->result_array();

		return $result;
	}





	public function checkinv($userid)

	{

		$this->db->select('*');

		$this->db->from('invoice');

		$this->db->where(['user_id' => $userid, 'status' => '0']);

		$this->db->where_in('inv_type', ['2', '3', '4']);

		$result = $this->db->get()->result_array();

		return $result;
	}



	public function get_lateamount()

	{

		$this->db->select('amount');

		$this->db->from('rates');

		$this->db->where('id', '10');

		$lateamount_result = $this->db->get()->row_array();

		return $lateamount_result;
	}



	// public function updatedata($userid,$designation,$inv_type,$invoice_id='',$cocid='',$otherfee=[],$invoice='',$requestFrom='')

	// {		

	// 	$currentdate = date('Y-m-d H:i:s');	



	// 	$this->db->select('amount');

	// 	$this->db->from('rates');
	// 	/* 04/05/2023 */

	// 	if($designation == '1')		$this->db->where('id', $this->config->item('learner'));

	// 	elseif($designation == '2')	$this->db->where('id', $this->config->item('assistant'));

	// 	elseif($designation == '3')	$this->db->where('id', $this->config->item('operator'));

	// 	elseif($designation == '4')	$this->db->where('id', $this->config->item('licensed'));

	// 	elseif($designation == '5')	$this->db->where('id', $this->config->item('qualified'));

	// 	elseif($designation == '6')	$this->db->where('id', $this->config->item('master'));

	// 	else 						$this->db->where('supplyitem', 'Registration Rates');


	// 	$rates = $this->db->get()->row_array(); 

	// 	$rate = $rates['amount'];

	// 	/* NEW CPD - 27/12/2022 */
	// 	$actual_rate = $rate;

	// 	/*$actual_discount= $late_discount = $late_discount1 = 0; 
	// 	$discount = $discount_percentage = 0;*/
	// 	if($this->settings['cpd_mode'] == '1')
	// 	{
	// 		if($inv_type !='5')
	// 		{
	// 			$reward	= 	$this->Cpdtypesetup_Model->getRewardLevel($userid);
	// 			$discount_percentage = 0;
	// 			$discount =0;
	// 			if($discount_percentage>0)
	// 			{
	// 				$discount = $actual_rate * ($discount_percentage / 100);
	// 				$discount = round($discount,2);
	// 			}
	// 			$rate = $actual_rate - $discount;

	// 			$request1['discount_amount'] = $request['discount_amount'] = $discount;
	// 			$request1['discount_percentage'] = $request['discount_percentage'] = $discount_percentage;
	// 		}
	// 	}

	// 	/*if($discount_percentage>0)
	// 	{
	// 		$discount = $actual_rate * ($discount_percentage / 100);
	// 		$discount = round($discount,2);
	// 	}
	// 	if($discount > 0)
	// 	{
	// 		$rate = $actual_rate - $discount;			
	// 		$request1['discount_amount'] = $request['discount_amount'] = $discount;
	// 		$request1['discount_percentage'] = $request['discount_percentage'] = $discount_percentage;
	// 	}*/



	// 	$this->db->select('vat_percentage');

	// 	$this->db->from('settings_details');

	// 	$this->db->where('id', '1');

	// 	$vats = $this->db->get()->row_array();

	// 	$vat = $vats['vat_percentage'];



	// 	if ($invoice == 'triggerinv_available' || $invoice == 'availableinvoice' && $inv_type!='4') {			

	//         $this->db->select('inv_id');

	//         $this->db->from('invoice');

	//         $this->db->where('user_id',$userid);

	//         $this->db->where('inv_type!=','1');

	//         $this->db->where('status!=','1');

	//         $this->db->order_by('created_at',"desc");

	//         //$this->db->limit(1);

	//         $invoice_list = $this->db->get();

	//         $recentdate_id = $invoice_list->result_array();

	//         //print_r($recentdate_id);die;

	//         foreach ($recentdate_id as $value) {

	//             $inv_id =$value['inv_id'];

	//             //echo "<br>";echo "invoice_id".$inv_id."<br>";

	//             $path = FCPATH."assets/inv_pdf/".$inv_id.".pdf";

	//             if(file_exists($path)) {

	//             unlink($path);} 


	//             $this->db->select('*')->from('invoice')->where('inv_id',$inv_id);
	//             $old_invoice = $this->db->get();
	//             $oldData = $old_invoice->result_array();


	//             // $this->db->where('inv_id',$inv_id);

	//             // $this->db->delete('invoice');

	//             // $invoicelog = [
	// 		    //     'inv_id' 	 	=> $inv_id,
	// 		    //     'type'       	=> $inv_type,
	// 		    //     'request_from'	=> $requestFrom,
	// 		    //     'message'    	=> $invoice.' - Invoice delete from updatedata fn',
	// 		    //     'old_data'	 	=> json_encode($oldData),
	// 		    //     'created_at' 	=> date('Y-m-d H:i:s'),
	// 		    // ];
	// 		    // $this->db->insert('invoice_delete_log', $invoicelog);               

	//             // $this->db->delete('coc_orders', array('inv_id' => $inv_id,'otherfee'=>'1'));	

	// 			/** Update invoice order status 15-05-2026 */

	//             $this->db->where('inv_id',$inv_id);
	// 			$this->db->update('invoice', ['order_status' => '2']);

	//             $invoicelog = [
	// 		        'inv_id' 	 	=> $inv_id,
	// 		        'type'       	=> $inv_type,
	// 		        'request_from'	=> $requestFrom,
	// 		        'message'    	=> $invoice.' - Invoice delete from updatedata fn',
	// 		        'old_data'	 	=> json_encode($oldData),
	// 		        'created_at' 	=> date('Y-m-d H:i:s'),
	// 		    ];
	// 		    $this->db->insert('invoice_delete_log', $invoicelog);               

	//             $this->db->delete('coc_orders', array('inv_id' => $inv_id,'otherfee'=>'1'));	

	//         }	        

	// 	}



	// 	if($inv_type == '4'){

	// 		$this->db->select('amount');

	// 		$this->db->from('rates');

	// 		$this->db->where('id', '10');

	// 		$lateamount_result = $this->db->get()->row_array();

	// 		$lateamount = $lateamount_result['amount'];	

	// 		$rate1 = $rate + $lateamount;

	// 		/*if($discount_percentage>0)
	// 		{
	// 			$late_discount = $lateamount * ($discount_percentage / 100);
	// 			$late_discount = round($late_discount,2);
	// 			$lateamount = $lateamount - $late_discount;

	// 			$late_discount1 = $rate1 * ($discount_percentage / 100);
	// 			$late_discount1 = round($late_discount1,2);

	// 			$rate1 = $rate1 - $late_discount1;
	// 		}*/

	// 		$vat_amount1 = $rate1 * $vat / 100;

	// 		$vat_amount1 = round($vat_amount1,2);



	// 		$vat_lateamount = $lateamount * $vat / 100;

	// 		$vat_lateamount = round($vat_lateamount,2);

	// 		$total_lateamount = $vat_lateamount + $lateamount;

	// 	}



	// 	$vat_amount = $rate * $vat / 100;

	// 	$vat_amount = round($vat_amount,2);

	// 	$total = $vat_amount + $rate;



	// 	$result['invoice_id'] 	= $invoice_id;

	// 	$result['cocorder_id']  = $cocid;	

	// 	// Change description late renewal from renewal Fee by  SKR [27-05-2024]

	// 	if($inv_type=='4'){
	// 		$request['description'] 	= 'Late Renewal Fee';

	// 	}else{
	// 		$request['description'] 	= 'Renewal Fee';
	// 	}




	// 	$request['user_id'] 		= $userid;

	// 	$request['status'] 			= '0';

	// 	$request['inv_type'] 		= $inv_type;

	// 	$request['coc_type'] 		= '0';

	// 	$request['delivery_type'] 	= '2';		

	// 	$request['created_at'] 		= $currentdate;			

	// 	$request['total_cost'] 		= $actual_rate;/* NEW CPD - 27/12/2022 */

	// 	$request['vat'] 			= $vat_amount;


	// 	/* 22/02/2023 */
	// 	if($inv_type=='5')
	// 	{
	// 		$request['description'] 	= 'Registration Fee';
	// 	}
	// 	/* 22/02/2023 */
	// 	if($inv_type == '2' || $inv_type == '3' || $inv_type == '5'){

	// 		$this->db->insert('invoice', $request);

	// 		$result['invoice_id'] = $this->db->insert_id();

	// 	}elseif($inv_type == '4'){			

	// 		$request['total_cost'] = $rate1;

	// 		$request['vat'] = $vat_amount1;

	// 		//$request['discount_amount'] = $late_discount1;

	// 	}

	// 	if ($inv_type == '4' ) {

	// 		// echo " two-";

	//         $this->db->select('inv_id');

	//         $this->db->from('invoice');

	//         $this->db->where('user_id',$userid);

	//         $this->db->where('inv_type!=','1');

	//         $this->db->where('status!=','1');

	//         $this->db->order_by('created_at',"desc");

	//         $this->db->limit(1);

	//         $invoice_list = $this->db->get();

	//         $recentdate_id = $invoice_list->row_array();



	//         if ($recentdate_id) {

	//             $inv_id =$recentdate_id['inv_id'];

	//             //print_r($request);

	//             //echo "<br>";echo "invoice_id".$inv_id;

	//             $path = FCPATH."assets/inv_pdf/".$inv_id.".pdf";

	//             // if(file_exists($path)) {

	//             // unlink($path);}

	//             $this->db->select('*')->from('invoice')->where('inv_id',$inv_id);
	//             $old_invoice = $this->db->get();	
	//             $oldData = $old_invoice->result_array();

	//             if ($requestFrom != 'customfunction') {
	//             	$this->db->where('inv_id',$inv_id);

	//             	$this->db->update('invoice', ['order_status' => '2']);
	//             }
	//             //$this->db->insert('invoice', $request);

	//             $this->db->insert('invoice', $request);

	//             $result['invoice_id'] = $this->db->insert_id();

	//             $invoicelog = [
	// 		        'inv_id' 	  => $inv_id,
	// 		        'type'        => $inv_type,
	// 		        'message'     => $invoice.' - Invoice delete and insert from updatedata fn insert id#'.$result['invoice_id'],
	// 		        'request_from'=> $requestFrom,
	// 		        'old_data'	  => json_encode($oldData),
	// 		        'created_at'  => date('Y-m-d H:i:s'),
	// 		    ];
	// 		    $this->db->insert('invoice_delete_log', $invoicelog);

	//         }

	// 	}	



	// 	$invoice_id = $result['invoice_id'];

	// 	$this->db->update('invoice', $request, ['inv_id' => $invoice_id]);

	// 	$this->db->update('users', ['expiryinvoiceid' => $invoice_id, 'expirystatus' => ($inv_type-1)], ['id' => $userid]);


	// 	// Change description late renewal from renewal Fee by  SKR [27-05-2024]

	// 	if($inv_type=='4'){
	// 		$request1['description'] 	= 'Late Renewal Fee';

	// 	}else{
	// 		$request1['description'] 	= 'Renewal Fee';
	// 	}


	// 	$request1['user_id'] 		= $userid;

	// 	$request1['quantity'] 		= '1';

	// 	$request1['status'] 		= '0';

	// 	$request1['cost_value'] 	= $actual_rate;/* NEW CPD - 27/12/2022 *///$rate

	// 	$request1['coc_type'] 		= '0';

	// 	$request1['delivery_type'] 	= '2';

	// 	$request1['total_due'] 		= $total;	

	// 	$request1['vat'] 			= $vat_amount;

	// 	$request1['inv_id'] 		= $invoice_id;			

	// 	$request1['created_at'] 	= $currentdate;

	// 	$request1['created_by'] 	= $userid;

	// 	if($inv_type=='5')
	// 	{
	// 		$request1['description'] 	= 'Registration Fee';
	// 	}


	// 	if($inv_type == '2' || $inv_type == '5' || $requestFrom == 'customfunction'){

	// 		$this->db->insert('coc_orders', $request1);

	// 		$result['cocorder_id']  = $this->db->insert_id();



	// 		$invoice_line['inv_id'] 	= $invoice_id;
	// 		$invoice_line['quantity'] 	= '1';
	// 		$invoice_line['cost_value'] = $actual_rate;
	// 		$invoice_line['total'] 		= $actual_rate;	
	// 		$this->db->insert('invoice_line_items',$invoice_line);

	// 	}



	// 	$cocid = $result['cocorder_id'];

	// 	$this->db->update('coc_orders', $request1, ['id' => $cocid]);

	// 	if ($inv_type == '4') {
	// 		$invoice_line['inv_id'] 	= $invoice_id;
	// 		$invoice_line['quantity'] 	= '1';
	// 		$invoice_line['cost_value'] = $actual_rate;
	// 		$invoice_line['total'] 		= $actual_rate;	
	// 		$this->db->insert('invoice_line_items',$invoice_line);
	// 	}

	// 	if($inv_type == '4'){

	// 		$request1['description'] 	= 'Late Penalty Fee';

	// 		$request1['cost_value'] 	= $lateamount;

	// 		$request1['total_due'] 		= $total_lateamount;

	// 		$request1['vat'] 			= $vat_lateamount;
	// 		/*$request1['discount_percentage'] = $discount_percentage;
	// 		$request1['discount_amount'] =	$late_discount;*/



	// 		$this->db->insert('coc_orders', $request1);

	// 		$result['cocorder_id2'] 	= $this->db->insert_id();

	// 		$invoice_line['inv_id'] 	= $invoice_id;
	// 		$invoice_line['description']= 'Late Penalty Fee';
	// 		$invoice_line['type']		= '5';
	// 		$invoice_line['quantity'] 	= '1';
	// 		$invoice_line['cost_value'] = $lateamount;
	// 		$invoice_line['total'] 		= $total_lateamount;	
	// 		$this->db->insert('invoice_line_items',$invoice_line);

	// 	}



	// 	if(count($otherfee) > 0){

	// 		$this->db->delete('coc_orders', array('inv_id' => $invoice_id, 'otherfee' => '1'));



	// 		for($i=0; $i<5; $i++){

	// 			if($i==0 && isset($otherfee['cardfee'])){

	// 				$description 	= 'Plumber ID Card';

	// 				$otherrate		= $otherfee['cardfee'];

	// 				$otherqty 		= '1';

	// 				$type 			= '2';

	// 			}elseif($i==1 && isset($otherfee['deliveryfee'])){

	// 				$description 	= ($otherfee['deliverycard']=='1') ? 'Delivery By Registered Post' : 'Delivery by Courier';

	// 				$otherrate		= $otherfee['deliveryfee'];

	// 				$otherqty 		= '0';

	// 				$type 			= '3';

	// 			}elseif($i==2 && isset($otherfee['specialisationsfee'])){

	// 				$description 	= 'Specialization Rate';

	// 				$otherrate		= $otherfee['specialisationsqty']*$otherfee['specialisationsfee'];

	// 				$otherqty		= $otherfee['specialisationsqty'];

	// 				$type 			= '4';

	// 			}elseif($i==3 && isset($otherfee['assessmentfee'])){

	// 				$description   = 'Admin / Induction fee';

	// 				$otherrate     = $otherfee['assessmentfee'];

	// 				$otherqty      = 1;

	// 				$type          = '6';

	// 			}elseif($i==4 && isset($otherfee['adminfee'])){

	// 				$description   = 'Admin Fee';

	// 				$otherrate     = $otherfee['adminfee'];

	// 				$otherqty      = 1;

	// 				$type          = '8';

	// 			}else{

	// 				continue;

	// 			}

	// 			/*if($discount_percentage>0)
	// 			{
	// 				$other_discount = $otherrate * ($discount_percentage / 100);
	// 				$other_discount = round($other_discount,2);
	// 				$otherrate = $otherrate - $other_discount;

	// 				$otherfeedata['discount_amount'] = $other_discount;
	// 				$otherfeedata['discount_percentage'] = $discount_percentage;
	// 			}*/


	// 			$vatotherrate 	= ($otherrate * $vat) / 100;

	// 			$otherratevat 	= round($vatotherrate,2);



	// 			$othertotal		= $otherrate + $otherratevat;



	// 			$otherfeedata['description']= $description;

	// 			$otherfeedata['user_id'] 	= $userid;

	// 			$otherfeedata['quantity'] 	= $otherqty;

	// 			$otherfeedata['status'] 	= '0';

	// 			$otherfeedata['cost_value'] = $otherrate;

	// 			$otherfeedata['coc_type'] 	= '0';

	// 			$otherfeedata['delivery_type'] = '0';

	// 			$otherfeedata['total_due'] 	= $othertotal;	

	// 			$otherfeedata['vat'] 		= $otherratevat;

	// 			$otherfeedata['inv_id'] 	= $invoice_id;			

	// 			$otherfeedata['created_at'] = $currentdate;

	// 			$otherfeedata['created_by'] = $userid;

	// 			$otherfeedata['otherfee'] 	= '1';

	// 			$this->db->insert('coc_orders', $otherfeedata);

	// 			$desc_line 			= $this->db->select('*')->from('invoice_line_items')->where('inv_id',$invoice_id)->where('type',$type)->get()->row_array();
	// 			if (empty($desc_line)) {
	// 				$lineitems['inv_id'] 		= $invoice_id;
	// 				$lineitems['type'] 			= $type;
	// 				$lineitems['description'] 	= $description;
	// 				$lineitems['quantity'] 		= $otherqty;
	// 				$lineitems['cost_value'] 	= $otherrate;
	// 				$lineitems['total'] 		= $othertotal;	
	// 				$this->db->insert('invoice_line_items', $lineitems);
	// 			}



	// 		}			

	// 	}



	// 	$sumotherfee = $this->db->select('sum(cost_value) as cost, sum(vat) as vat, sum(total_due) as total, sum(discount_amount) as discount_amount')->from('coc_orders')->where(['inv_id' => $invoice_id, 'otherfee' => '1'])->get()->row_array();

	// 	$originalfee = $this->db->select('total_cost, vat, discount_amount')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();

	// 	$this->db->update('invoice', ['total_cost' => $originalfee['total_cost']+$sumotherfee['cost'], 'vat' => $originalfee['vat']+$sumotherfee['vat']], ['inv_id' => $invoice_id]);
	// 	//,'discount_amount' => $originalfee['discount_amount']+$sumotherfee['discount_amount']


	// 	return $result;

	// }


	public function updatedata($userid, $designation, $inv_type, $invoice_id = '', $cocid = '', $otherfee = [], $invoice = '', $requestFrom = '')
	{

		$currentdate = date('Y-m-d H:i:s');



		$this->db->select('amount');

		$this->db->from('rates');
		/* 04/05/2023 */

		if ($designation == '1')		$this->db->where('id', $this->config->item('learner'));

		elseif ($designation == '2')	$this->db->where('id', $this->config->item('assistant'));

		elseif ($designation == '3')	$this->db->where('id', $this->config->item('operator'));

		elseif ($designation == '4')	$this->db->where('id', $this->config->item('licensed'));

		elseif ($designation == '5')	$this->db->where('id', $this->config->item('qualified'));

		elseif ($designation == '6')	$this->db->where('id', $this->config->item('master'));

		else 						$this->db->where('supplyitem', 'Registration Rates');


		$rates = $this->db->get()->row_array();

		$rate = $rates['amount'] ?? 0;

		/* NEW CPD - 27/12/2022 */
		$actual_rate = $rate;

		/*$actual_discount= $late_discount = $late_discount1 = 0; 
		$discount = $discount_percentage = 0;*/
		if ($this->settings['cpd_mode'] == '1') {

			$reward	= 	$this->Cpdtypesetup_Model->getRewardLevel($userid);
			$discount_percentage = $reward['renewal_discount'] ?? 0;
			
			if ($inv_type != '5') {

				$discount = 0;
				if ($discount_percentage > 0) {
					$discount = $actual_rate * ($discount_percentage / 100);
					$discount = round($discount, 2);
				}
				$rate = $actual_rate - $discount;

				$request1['discount_amount'] = $request['discount_amount'] = $discount;
				$request1['discount_percentage'] = $request['discount_percentage'] = $discount_percentage;
			}
		}


		/*if($discount_percentage>0)
		{
			$discount = $actual_rate * ($discount_percentage / 100);
			$discount = round($discount,2);
		}
		if($discount > 0)
		{
			$rate = $actual_rate - $discount;			
			$request1['discount_amount'] = $request['discount_amount'] = $discount;
			$request1['discount_percentage'] = $request['discount_percentage'] = $discount_percentage;
		}*/



		$this->db->select('vat_percentage');

		$this->db->from('settings_details');

		$this->db->where('id', '1');

		$vats = $this->db->get()->row_array();

		$vat = $vats['vat_percentage'];



		if ($invoice == 'triggerinv_available' || $invoice == 'availableinvoice' && $inv_type != '4') {

			$this->db->select('inv_id');

			$this->db->from('invoice');

			$this->db->where('user_id', $userid);

			$this->db->where('inv_type!=', '1');

			$this->db->where('status!=', '1');

			$this->db->order_by('created_at', "desc");

			//$this->db->limit(1);

			$invoice_list = $this->db->get();

			$recentdate_id = $invoice_list->result_array();

			//print_r($recentdate_id);die;

			foreach ($recentdate_id as $value) {

				$inv_id = $value['inv_id'];

				//echo "<br>";echo "invoice_id".$inv_id."<br>";

				$path = FCPATH . "assets/inv_pdf/" . $inv_id . ".pdf";

				if (file_exists($path)) {

					unlink($path);
				}


				$this->db->select('*')->from('invoice')->where('inv_id', $inv_id);
				$old_invoice = $this->db->get();
				$oldData = $old_invoice->result_array();


	            $this->db->where('inv_id',$inv_id);

	            $this->db->delete('invoice');

	            $invoicelog = [
			        'inv_id' 	 	=> $inv_id,
			        'type'       	=> $inv_type,
			        'request_from'	=> $requestFrom,
			        'message'    	=> $invoice.' - Invoice delete from updatedata fn',
			        'old_data'	 	=> json_encode($oldData),
			        'created_at' 	=> date('Y-m-d H:i:s'),
			    ];

			    $this->db->insert('invoice_delete_log', $invoicelog); 

				$this->db->delete('coc_orders', array('inv_id' => $inv_id,'otherfee'=>'1'));	

			}
		}



		if ($inv_type == '4') {

			$this->db->select('amount');

			$this->db->from('rates');

			$this->db->where('id', '10');

			$lateamount_result = $this->db->get()->row_array();

			$lateamount = $lateamount_result['amount'];

			$rate1 = $rate + $lateamount;

			/*if($discount_percentage>0)
			{
				$late_discount = $lateamount * ($discount_percentage / 100);
				$late_discount = round($late_discount,2);
				$lateamount = $lateamount - $late_discount;
			
				$late_discount1 = $rate1 * ($discount_percentage / 100);
				$late_discount1 = round($late_discount1,2);

				$rate1 = $rate1 - $late_discount1;
			}*/

			$vat_amount1 = $rate1 * $vat / 100;

			$vat_amount1 = round($vat_amount1, 2);



			$vat_lateamount = $lateamount * $vat / 100;

			$vat_lateamount = round($vat_lateamount, 2);

			$total_lateamount = $vat_lateamount + $lateamount;
		}



		$vat_amount = $rate * $vat / 100;

		$vat_amount = round($vat_amount, 2);

		$total = $vat_amount + $rate;



		$result['invoice_id'] 	= $invoice_id;

		$result['cocorder_id']  = $cocid;

		// Change description late renewal from renewal Fee by  SKR [27-05-2024]

		if ($inv_type == '4') {
			$request['description'] 	= 'Late Renewal Fee';
		} else {
			$request['description'] 	= 'Renewal Fee';
		}




		$request['user_id'] 		= $userid;

		$request['status'] 			= '0';

		$request['inv_type'] 		= $inv_type;

		$request['coc_type'] 		= '0';

		$request['delivery_type'] 	= '2';

		$request['created_at'] 		= $currentdate;

		$request['total_cost'] 		= $actual_rate;/* NEW CPD - 27/12/2022 */

		$request['vat'] 			= $vat_amount;


		/* 22/02/2023 */
		if ($inv_type == '5') {
			$request['description'] 	= 'Registration Fee';
		}
		/* 22/02/2023 */
		if ($inv_type == '2' || $inv_type == '3' || $inv_type == '5') {

			$this->db->insert('invoice', $request);

			$result['invoice_id'] = $this->db->insert_id();

		} elseif ($inv_type == '4') {

			$request['total_cost'] = $rate1;

			$request['vat'] = $vat_amount1;

			//$request['discount_amount'] = $late_discount1;

		}

		if ($inv_type == '4') {

			// echo " two-";

			$this->db->select('inv_id');

			$this->db->from('invoice');

			$this->db->where('user_id', $userid);

			$this->db->where('inv_type!=', '1');

			$this->db->where('status!=', '1');

			$this->db->order_by('created_at', "desc");

			$this->db->limit(1);

			$invoice_list = $this->db->get();

			$recentdate_id = $invoice_list->row_array();



			if ($recentdate_id) {

				$inv_id = $recentdate_id['inv_id'];

				//print_r($request);

				//echo "<br>";echo "invoice_id".$inv_id;

				$path = FCPATH . "assets/inv_pdf/" . $inv_id . ".pdf";

				// if(file_exists($path)) {

				// unlink($path);}

				$this->db->select('*')->from('invoice')->where('inv_id', $inv_id);
				$old_invoice = $this->db->get();
				$oldData = $old_invoice->result_array();

				if ($requestFrom != 'customfunction') {
					$this->db->where('inv_id', $inv_id);

					$this->db->update('invoice', ['order_status' => '2']);
				}
				//$this->db->insert('invoice', $request);

				$this->db->insert('invoice', $request);

				$result['invoice_id'] = $this->db->insert_id();

				$invoicelog = [
					'inv_id' 	  => $inv_id,
					'type'        => $inv_type,
					'message'     => $invoice . ' - Invoice delete and insert from updatedata fn insert id#' . $result['invoice_id'],
					'request_from' => $requestFrom,
					'old_data'	  => json_encode($oldData),
					'created_at'  => date('Y-m-d H:i:s'),
				];
				$this->db->insert('invoice_delete_log', $invoicelog);
			}
		}



		$invoice_id = $result['invoice_id'];

		$this->db->update('invoice', $request, ['inv_id' => $invoice_id]);

		$this->db->update('users', ['expiryinvoiceid' => $invoice_id, 'expirystatus' => ($inv_type - 1)], ['id' => $userid]);


		// Change description late renewal from renewal Fee by  SKR [27-05-2024]

		if ($inv_type == '4') {
			$request1['description'] 	= 'Late Renewal Fee';
		} else {
			$request1['description'] 	= 'Renewal Fee';
		}


		$request1['user_id'] 		= $userid;

		$request1['quantity'] 		= '1';

		$request1['status'] 		= '0';

		$request1['cost_value'] 	= $actual_rate;/* NEW CPD - 27/12/2022 */ //$rate

		$request1['coc_type'] 		= '0';

		$request1['delivery_type'] 	= '2';

		$request1['total_due'] 		= $total;

		$request1['vat'] 			= $vat_amount;

		$request1['inv_id'] 		= $invoice_id;

		$request1['created_at'] 	= $currentdate;

		$request1['created_by'] 	= $userid;

		if ($inv_type == '5') {
			$request1['description'] 	= 'Registration Fee';
		}


		if ($inv_type == '2' || $inv_type == '5' || $requestFrom == 'customfunction') {

			if($inv_type =='1'){
				$this->db->insert('coc_orders', $request1);
				$result['cocorder_id']  = $this->db->insert_id();
			}


			$invoice_line['inv_id'] 	= $invoice_id;
			$invoice_line['type'] 		= '1';
			$invoice_line['quantity'] 	= '1';
			$invoice_line['cost_value'] = $actual_rate;
			$invoice_line['total'] 		= $actual_rate;
			$this->db->insert('invoice_line_items', $invoice_line);
		}

		if($inv_type == '3'){

			$pirb_lineitems=$this->db->select('*')->from('invoice_line_items')->where('inv_id', $invoice_id)->where('type', '1')->get()->result_array();

			if(empty($pirb_lineitems)){

				$invoice_line['inv_id'] 	= $invoice_id;
				$invoice_line['type'] 		= '1';
				$invoice_line['quantity'] 	= '1';
				$invoice_line['cost_value'] = $actual_rate;
				$invoice_line['total'] 		= $actual_rate;
				$this->db->insert('invoice_line_items', $invoice_line);
			}

		}


		$cocid = $result['cocorder_id'];

		if($inv_type == '1'){
			$this->db->update('coc_orders', $request1, ['id' => $cocid]);
		}

		if ($inv_type == '4') {
			$invoice_line['inv_id'] 	= $invoice_id;
			$invoice_line['type'] 		= '1';
			$invoice_line['quantity'] 	= '1';
			$invoice_line['cost_value'] = $actual_rate;
			$invoice_line['total'] 		= $actual_rate;
			$this->db->insert('invoice_line_items', $invoice_line);
		}

		if ($inv_type == '4') {

			$request1['description'] 	= 'Late Penalty Fee';

			$request1['cost_value'] 	= $lateamount;

			$request1['total_due'] 		= $total_lateamount;

			$request1['vat'] 			= $vat_lateamount;
			/*$request1['discount_percentage'] = $discount_percentage;
			$request1['discount_amount'] =	$late_discount;*/



			// $this->db->insert('coc_orders', $request1); // commented on 26-05-2026

			$result['cocorder_id2'] 	= $this->db->insert_id();

			$invoice_line['inv_id'] 	= $invoice_id;
			$invoice_line['description'] = 'Late Penalty Fee';
			$invoice_line['type']		= '5';
			$invoice_line['quantity'] 	= '1';
			$invoice_line['cost_value'] = $lateamount;
			$invoice_line['total'] 		= $lateamount;
			$this->db->insert('invoice_line_items', $invoice_line);
		}



		if (count($otherfee) > 0) {

			$this->db->delete('coc_orders', array('inv_id' => $invoice_id, 'otherfee' => '1'));



			for ($i = 0; $i < 5; $i++) {

				if ($i == 0 && isset($otherfee['cardfee'])) {

					$description 	= 'Plumber ID Card';

					$otherrate		= $otherfee['cardfee'];

					$otherqty 		= '1';

					$type 			= '2';
				} elseif ($i == 1 && isset($otherfee['deliveryfee'])) {

					$description 	= ($otherfee['deliverycard'] == '1') ? 'Delivery By Registered Post' : 'Delivery by Courier';

					$otherrate		= $otherfee['deliveryfee'];

					$otherqty 		= '0';

					$type 			= '3';
				} elseif ($i == 2 && isset($otherfee['specialisationsfee'])) {

					$description 	= 'Specialization Rate';

					$otherrate		= $otherfee['specialisationsqty'] * $otherfee['specialisationsfee'];

					$otherqty		= $otherfee['specialisationsqty'];

					$type 			= '4';
				} elseif ($i == 3 && isset($otherfee['assessmentfee'])) {

					$description   = 'Admin / Induction fee';

					$otherrate     = $otherfee['assessmentfee'];

					$otherqty      = 1;

					$type          = '6';
				} elseif ($i == 4 && isset($otherfee['adminfee'])) {

					$description   = 'Admin Fee';

					$otherrate     = $otherfee['adminfee'];

					$otherqty      = 1;

					$type          = '8';
				} else {

					continue;
				}

				/*if($discount_percentage>0)
				{
					$other_discount = $otherrate * ($discount_percentage / 100);
					$other_discount = round($other_discount,2);
					$otherrate = $otherrate - $other_discount;
				
					$otherfeedata['discount_amount'] = $other_discount;
					$otherfeedata['discount_percentage'] = $discount_percentage;
				}*/


				$vatotherrate 	= ($otherrate * $vat) / 100;

				$otherratevat 	= round($vatotherrate, 2);



				$othertotal		= $otherrate + $otherratevat;



				$otherfeedata['description'] = $description;

				$otherfeedata['user_id'] 	= $userid;

				$otherfeedata['quantity'] 	= $otherqty;

				$otherfeedata['status'] 	= '0';

				$otherfeedata['cost_value'] = $otherrate;

				$otherfeedata['coc_type'] 	= '0';

				$otherfeedata['delivery_type'] = '0';

				$otherfeedata['total_due'] 	= $othertotal;

				$otherfeedata['vat'] 		= $otherratevat;

				$otherfeedata['inv_id'] 	= $invoice_id;

				$otherfeedata['created_at'] = $currentdate;

				$otherfeedata['created_by'] = $userid;

				$otherfeedata['otherfee'] 	= '1';

				if($inv_type == '1'){

					$this->db->insert('coc_orders', $otherfeedata);
				}


				$desc_line 			= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $invoice_id)->where('type', $type)->get()->row_array();
				if (empty($desc_line)) {
					$lineitems['inv_id'] 		= $invoice_id;
					$lineitems['type'] 			= $type;
					$lineitems['description'] 	= $description;
					$lineitems['quantity'] 		= $otherqty;
					$lineitems['cost_value'] 	= $otherrate;
					$lineitems['total'] 		= $otherrate;
					// $lineitems['total'] 		= $othertotal;	

					$this->db->insert('invoice_line_items', $lineitems);
				}
			}
		}



		// $sumotherfee = $this->db->select('sum(cost_value) as cost, sum(vat) as vat, sum(total_due) as total, sum(discount_amount) as discount_amount')->from('coc_orders')->where(['inv_id' => $invoice_id, 'otherfee' => '1'])->get()->row_array();

		// $originalfee = $this->db->select('total_cost, vat, discount_amount')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();

		// $this->db->update('invoice', ['total_cost' => $originalfee['total_cost']+$sumotherfee['cost'], 'vat' => $originalfee['vat']+$sumotherfee['vat']], ['inv_id' => $invoice_id]);
		//,'discount_amount' => $originalfee['discount_amount']+$sumotherfee['discount_amount']

		if($inv_type == '1'){

			$originalfee = $this->db->select('total_cost, vat, discount_amount')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();
			$this->db->update('invoice', ['total_cost' => $originalfee['total_cost'], 'vat' => $originalfee['vat']], ['inv_id' => $invoice_id]);

		}else{

			$invoiceTotals = $this->db->select('SUM(cost_value) as subtotal')->from('invoice_line_items')->where('inv_id', $invoice_id)->get()->row_array();

			$discountdata = $this->db->select('discount_amount')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();

			$subtotal = (float)$invoiceTotals['subtotal'];
			$discount = (float)$discountdata['discount_amount'] ?? 0;

			$discountedSubtotal = max(0, $subtotal - $discount);

			$vat_total = round(($discountedSubtotal * $vat) / 100, 2);
			$grand_total = round($discountedSubtotal + $vat_total, 2);

			// print_r([
			// 	'subtotal' => $subtotal,
			// 	'discount' => $discount,
			// 	'vat_total' => $vat_total,
			// 	'grand_total' => $grand_total
			// ]);die;

			$this->db->update('invoice', ['total_cost' => round($subtotal, 2),'discount_amount' => $discount, 'vat' => $vat_total,'total_amount' => $grand_total], ['inv_id' => $invoice_id]);

		}

		

		return $result;
	}

	// public function updatedata($userid, $designation, $inv_type, $invoice_id = '', $cocid = '', $otherfee = [], $invoice = '', $requestFrom = '')
	// {

	// 	$currentdate = date('Y-m-d H:i:s');



	// 	$this->db->select('amount');

	// 	$this->db->from('rates');
	// 	/* 04/05/2023 */

	// 	if ($designation == '1')		$this->db->where('id', $this->config->item('learner'));

	// 	elseif ($designation == '2')	$this->db->where('id', $this->config->item('assistant'));

	// 	elseif ($designation == '3')	$this->db->where('id', $this->config->item('operator'));

	// 	elseif ($designation == '4')	$this->db->where('id', $this->config->item('licensed'));

	// 	elseif ($designation == '5')	$this->db->where('id', $this->config->item('qualified'));

	// 	elseif ($designation == '6')	$this->db->where('id', $this->config->item('master'));

	// 	else 						$this->db->where('supplyitem', 'Registration Rates');


	// 	$rates = $this->db->get()->row_array();

	// 	$rate = $rates['amount'];

	// 	/* NEW CPD - 27/12/2022 */
	// 	$actual_rate = $rate;

	// 	/*$actual_discount= $late_discount = $late_discount1 = 0; 
	// 	$discount = $discount_percentage = 0;*/
	// 	if ($this->settings['cpd_mode'] == '1') {
	// 		if ($inv_type != '5') {
	// 			$reward	= 	$this->Cpdtypesetup_Model->getRewardLevel($userid);
	// 			$discount_percentage = 0;
	// 			$discount = 0;
	// 			if ($discount_percentage > 0) {
	// 				$discount = $actual_rate * ($discount_percentage / 100);
	// 				$discount = round($discount, 2);
	// 			}
	// 			$rate = $actual_rate - $discount;

	// 			$request1['discount_amount'] = $request['discount_amount'] = $discount;
	// 			$request1['discount_percentage'] = $request['discount_percentage'] = $discount_percentage;
	// 		}
	// 	}

	// 	/*if($discount_percentage>0)
	// 	{
	// 		$discount = $actual_rate * ($discount_percentage / 100);
	// 		$discount = round($discount,2);
	// 	}
	// 	if($discount > 0)
	// 	{
	// 		$rate = $actual_rate - $discount;			
	// 		$request1['discount_amount'] = $request['discount_amount'] = $discount;
	// 		$request1['discount_percentage'] = $request['discount_percentage'] = $discount_percentage;
	// 	}*/



	// 	$this->db->select('vat_percentage');

	// 	$this->db->from('settings_details');

	// 	$this->db->where('id', '1');

	// 	$vats = $this->db->get()->row_array();

	// 	$vat = $vats['vat_percentage'];



	// 	if ($invoice == 'triggerinv_available' || $invoice == 'availableinvoice' && $inv_type != '4') {

	// 		$this->db->select('inv_id');

	// 		$this->db->from('invoice');

	// 		$this->db->where('user_id', $userid);

	// 		$this->db->where('inv_type!=', '1');

	// 		$this->db->where('status!=', '1');

	// 		$this->db->order_by('created_at', "desc");

	// 		//$this->db->limit(1);

	// 		$invoice_list = $this->db->get();

	// 		$recentdate_id = $invoice_list->result_array();

	// 		//print_r($recentdate_id);die;

	// 		foreach ($recentdate_id as $value) {

	// 			$inv_id = $value['inv_id'];

	// 			//echo "<br>";echo "invoice_id".$inv_id."<br>";

	// 			$path = FCPATH . "assets/inv_pdf/" . $inv_id . ".pdf";

	// 			if (file_exists($path)) {

	// 				unlink($path);
	// 			}


	// 			$this->db->select('*')->from('invoice')->where('inv_id', $inv_id);
	// 			$old_invoice = $this->db->get();
	// 			$oldData = $old_invoice->result_array();


	//             $this->db->where('inv_id',$inv_id);

	//             $this->db->delete('invoice');

	//             $invoicelog = [
	// 		        'inv_id' 	 	=> $inv_id,
	// 		        'type'       	=> $inv_type,
	// 		        'request_from'	=> $requestFrom,
	// 		        'message'    	=> $invoice.' - Invoice delete from updatedata fn',
	// 		        'old_data'	 	=> json_encode($oldData),
	// 		        'created_at' 	=> date('Y-m-d H:i:s'),
	// 		    ];
	// 		    $this->db->insert('invoice_delete_log', $invoicelog);               

	//             $this->db->delete('coc_orders', array('inv_id' => $inv_id,'otherfee'=>'1'));	



	// 		}
	// 	}



	// 	if ($inv_type == '4') {

	// 		$this->db->select('amount');

	// 		$this->db->from('rates');

	// 		$this->db->where('id', '10');

	// 		$lateamount_result = $this->db->get()->row_array();

	// 		$lateamount = $lateamount_result['amount'];

	// 		$rate1 = $rate + $lateamount;

	// 		/*if($discount_percentage>0)
	// 		{
	// 			$late_discount = $lateamount * ($discount_percentage / 100);
	// 			$late_discount = round($late_discount,2);
	// 			$lateamount = $lateamount - $late_discount;
			
	// 			$late_discount1 = $rate1 * ($discount_percentage / 100);
	// 			$late_discount1 = round($late_discount1,2);

	// 			$rate1 = $rate1 - $late_discount1;
	// 		}*/

	// 		$vat_amount1 = $rate1 * $vat / 100;

	// 		$vat_amount1 = round($vat_amount1, 2);



	// 		$vat_lateamount = $lateamount * $vat / 100;

	// 		$vat_lateamount = round($vat_lateamount, 2);

	// 		$total_lateamount = $vat_lateamount + $lateamount;
	// 	}



	// 	$vat_amount = $rate * $vat / 100;

	// 	$vat_amount = round($vat_amount, 2);

	// 	$total = $vat_amount + $rate;



	// 	$result['invoice_id'] 	= $invoice_id;

	// 	$result['cocorder_id']  = $cocid;

	// 	// Change description late renewal from renewal Fee by  SKR [27-05-2024]

	// 	if ($inv_type == '4') {
	// 		$request['description'] 	= 'Late Renewal Fee';
	// 	} else {
	// 		$request['description'] 	= 'Renewal Fee';
	// 	}




	// 	$request['user_id'] 		= $userid;

	// 	$request['status'] 			= '0';

	// 	$request['inv_type'] 		= $inv_type;

	// 	$request['coc_type'] 		= '0';

	// 	$request['delivery_type'] 	= '2';

	// 	$request['created_at'] 		= $currentdate;

	// 	$request['total_cost'] 		= $actual_rate;/* NEW CPD - 27/12/2022 */

	// 	$request['vat'] 			= $vat_amount;


	// 	/* 22/02/2023 */
	// 	if ($inv_type == '5') {
	// 		$request['description'] 	= 'Registration Fee';
	// 	}
	// 	/* 22/02/2023 */
	// 	if ($inv_type == '2' || $inv_type == '3' || $inv_type == '5') {

	// 		$this->db->insert('invoice', $request);

	// 		$result['invoice_id'] = $this->db->insert_id();
	// 	} elseif ($inv_type == '4') {

	// 		$request['total_cost'] = $rate1;

	// 		$request['vat'] = $vat_amount1;

	// 		//$request['discount_amount'] = $late_discount1;

	// 	}

	// 	if ($inv_type == '4') {

	// 		// echo " two-";

	// 		$this->db->select('inv_id');

	// 		$this->db->from('invoice');

	// 		$this->db->where('user_id', $userid);

	// 		$this->db->where('inv_type!=', '1');

	// 		$this->db->where('status!=', '1');

	// 		$this->db->order_by('created_at', "desc");

	// 		$this->db->limit(1);

	// 		$invoice_list = $this->db->get();

	// 		$recentdate_id = $invoice_list->row_array();



	// 		if ($recentdate_id) {

	// 			$inv_id = $recentdate_id['inv_id'];

	// 			//print_r($request);

	// 			//echo "<br>";echo "invoice_id".$inv_id;

	// 			$path = FCPATH . "assets/inv_pdf/" . $inv_id . ".pdf";

	// 			// if(file_exists($path)) {

	// 			// unlink($path);}

	// 			$this->db->select('*')->from('invoice')->where('inv_id', $inv_id);
	// 			$old_invoice = $this->db->get();
	// 			$oldData = $old_invoice->result_array();

	// 			if ($requestFrom != 'customfunction') {
	// 				$this->db->where('inv_id', $inv_id);

	// 				$this->db->update('invoice', ['order_status' => '2']);
	// 			}
	// 			//$this->db->insert('invoice', $request);

	// 			$this->db->insert('invoice', $request);

	// 			$result['invoice_id'] = $this->db->insert_id();

	// 			$invoicelog = [
	// 				'inv_id' 	  => $inv_id,
	// 				'type'        => $inv_type,
	// 				'message'     => $invoice . ' - Invoice delete and insert from updatedata fn insert id#' . $result['invoice_id'],
	// 				'request_from' => $requestFrom,
	// 				'old_data'	  => json_encode($oldData),
	// 				'created_at'  => date('Y-m-d H:i:s'),
	// 			];
	// 			$this->db->insert('invoice_delete_log', $invoicelog);
	// 		}
	// 	}



	// 	$invoice_id = $result['invoice_id'];

	// 	$this->db->update('invoice', $request, ['inv_id' => $invoice_id]);

	// 	$this->db->update('users', ['expiryinvoiceid' => $invoice_id, 'expirystatus' => ($inv_type - 1)], ['id' => $userid]);


	// 	// Change description late renewal from renewal Fee by  SKR [27-05-2024]

	// 	if ($inv_type == '4') {
	// 		$request1['description'] 	= 'Late Renewal Fee';
	// 	} else {
	// 		$request1['description'] 	= 'Renewal Fee';
	// 	}


	// 	$request1['user_id'] 		= $userid;

	// 	$request1['quantity'] 		= '1';

	// 	$request1['status'] 		= '0';

	// 	$request1['cost_value'] 	= $actual_rate;/* NEW CPD - 27/12/2022 */ //$rate

	// 	$request1['coc_type'] 		= '0';

	// 	$request1['delivery_type'] 	= '2';

	// 	$request1['total_due'] 		= $total;

	// 	$request1['vat'] 			= $vat_amount;

	// 	$request1['inv_id'] 		= $invoice_id;

	// 	$request1['created_at'] 	= $currentdate;

	// 	$request1['created_by'] 	= $userid;

	// 	if ($inv_type == '5') {
	// 		$request1['description'] 	= 'Registration Fee';
	// 	}


	// 	if ($inv_type == '2' || $inv_type == '5' || $requestFrom == 'customfunction') {

	// 		$this->db->insert('coc_orders', $request1);

	// 		$result['cocorder_id']  = $this->db->insert_id();

	// 		$invoice_line['inv_id'] 	= $invoice_id;
	// 		$invoice_line['quantity'] 	= '1';
	// 		$invoice_line['cost_value'] = $actual_rate;
	// 		$invoice_line['total'] 		= $actual_rate;
	// 		$this->db->insert('invoice_line_items', $invoice_line);
	// 	}



	// 	$cocid = $result['cocorder_id'];

	// 	if($inv_type == '1'){
	// 		$this->db->update('coc_orders', $request1, ['id' => $cocid]);
	// 	}

	// 	if ($inv_type == '4') {
	// 		$invoice_line['inv_id'] 	= $invoice_id;
	// 		$invoice_line['quantity'] 	= '1';
	// 		$invoice_line['cost_value'] = $actual_rate;
	// 		$invoice_line['total'] 		= $actual_rate;
	// 		$this->db->insert('invoice_line_items', $invoice_line);
	// 	}

	// 	if ($inv_type == '4') {

	// 		$request1['description'] 	= 'Late Penalty Fee';

	// 		$request1['cost_value'] 	= $lateamount;

	// 		$request1['total_due'] 		= $total_lateamount;

	// 		$request1['vat'] 			= $vat_lateamount;
	// 		/*$request1['discount_percentage'] = $discount_percentage;
	// 		$request1['discount_amount'] =	$late_discount;*/
		
	// 		// $this->db->insert('coc_orders', $request1); // commented on 26-05-2026

	// 		$result['cocorder_id2'] 	= $this->db->insert_id();

	// 		$invoice_line['inv_id'] 	= $invoice_id;
	// 		$invoice_line['description'] = 'Late Penalty Fee';
	// 		$invoice_line['type']		= '5';
	// 		$invoice_line['quantity'] 	= '1';
	// 		$invoice_line['cost_value'] = $lateamount;
	// 		$invoice_line['total'] 		= $lateamount;
	// 		$this->db->insert('invoice_line_items', $invoice_line);
	// 	}



	// 	if (count($otherfee) > 0) {

	// 		$this->db->delete('coc_orders', array('inv_id' => $invoice_id, 'otherfee' => '1'));



	// 		for ($i = 0; $i < 5; $i++) {

	// 			if ($i == 0 && isset($otherfee['cardfee'])) {

	// 				$description 	= 'Plumber ID Card';

	// 				$otherrate		= $otherfee['cardfee'];

	// 				$otherqty 		= '1';

	// 				$type 			= '2';
	// 			} elseif ($i == 1 && isset($otherfee['deliveryfee'])) {

	// 				$description 	= ($otherfee['deliverycard'] == '1') ? 'Delivery By Registered Post' : 'Delivery by Courier';

	// 				$otherrate		= $otherfee['deliveryfee'];

	// 				$otherqty 		= '0';

	// 				$type 			= '3';
	// 			} elseif ($i == 2 && isset($otherfee['specialisationsfee'])) {

	// 				$description 	= 'Specialization Rate';

	// 				$otherrate		= $otherfee['specialisationsqty'] * $otherfee['specialisationsfee'];

	// 				$otherqty		= $otherfee['specialisationsqty'];

	// 				$type 			= '4';
	// 			} elseif ($i == 3 && isset($otherfee['assessmentfee'])) {

	// 				$description   = 'Admin / Induction fee';

	// 				$otherrate     = $otherfee['assessmentfee'];

	// 				$otherqty      = 1;

	// 				$type          = '6';
	// 			} elseif ($i == 4 && isset($otherfee['adminfee'])) {

	// 				$description   = 'Admin Fee';

	// 				$otherrate     = $otherfee['adminfee'];

	// 				$otherqty      = 1;

	// 				$type          = '8';
	// 			} else {

	// 				continue;
	// 			}

	// 			/*if($discount_percentage>0)
	// 			{
	// 				$other_discount = $otherrate * ($discount_percentage / 100);
	// 				$other_discount = round($other_discount,2);
	// 				$otherrate = $otherrate - $other_discount;
				
	// 				$otherfeedata['discount_amount'] = $other_discount;
	// 				$otherfeedata['discount_percentage'] = $discount_percentage;
	// 			}*/


	// 			$vatotherrate 	= ($otherrate * $vat) / 100;

	// 			$otherratevat 	= round($vatotherrate, 2);



	// 			$othertotal		= $otherrate + $otherratevat;



	// 			$otherfeedata['description'] = $description;

	// 			$otherfeedata['user_id'] 	= $userid;

	// 			$otherfeedata['quantity'] 	= $otherqty;

	// 			$otherfeedata['status'] 	= '0';

	// 			$otherfeedata['cost_value'] = $otherrate;

	// 			$otherfeedata['coc_type'] 	= '0';

	// 			$otherfeedata['delivery_type'] = '0';

	// 			$otherfeedata['total_due'] 	= $othertotal;

	// 			$otherfeedata['vat'] 		= $otherratevat;

	// 			$otherfeedata['inv_id'] 	= $invoice_id;

	// 			$otherfeedata['created_at'] = $currentdate;

	// 			$otherfeedata['created_by'] = $userid;

	// 			$otherfeedata['otherfee'] 	= '1';

	// 			if($inv_type == '1')
	// 			$this->db->insert('coc_orders', $otherfeedata);
	// 			}

	// 			$desc_line 			= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $invoice_id)->where('type', $type)->get()->row_array();
	// 			if (empty($desc_line)) {
	// 				$lineitems['inv_id'] 		= $invoice_id;
	// 				$lineitems['type'] 			= $type;
	// 				$lineitems['description'] 	= $description;
	// 				$lineitems['quantity'] 		= $otherqty;
	// 				$lineitems['cost_value'] 	= $otherrate;
	// 				$lineitems['total'] 		= $otherrate;
	// 				// $lineitems['total'] 		= $othertotal;	

	// 				$this->db->insert('invoice_line_items', $lineitems);
	// 			}
	// 		}
	// 	}



	// 	// $sumotherfee = $this->db->select('sum(cost_value) as cost, sum(vat) as vat, sum(total_due) as total, sum(discount_amount) as discount_amount')->from('coc_orders')->where(['inv_id' => $invoice_id, 'otherfee' => '1'])->get()->row_array();

	// 	// $originalfee = $this->db->select('total_cost, vat, discount_amount')->from('invoice')->where(['inv_id' => $invoice_id])->get()->row_array();

	// 	// $this->db->update('invoice', ['total_cost' => $originalfee['total_cost']+$sumotherfee['cost'], 'vat' => $originalfee['vat']+$sumotherfee['vat']], ['inv_id' => $invoice_id]);
	// 	//,'discount_amount' => $originalfee['discount_amount']+$sumotherfee['discount_amount']

	// 	$invoiceTotals = $this->db->select('SUM(cost_value) as subtotal')->from('invoice_line_items')->where('inv_id', $invoice_id)->get()->row_array();

	// 	$vat_total = round(($invoiceTotals['subtotal'] * $vat) / 100, 2);

	// 	$grand_total = round($invoiceTotals['subtotal'] + $vat_total, 2);

	// 	$this->db->update('invoice', ['total_cost'   => round($invoiceTotals['subtotal'], 2),'vat'          => $vat_total,'total_amount' => $grand_total], ['inv_id' => $invoice_id]);

	// 	return $result;
	// }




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



	public function deleteid($id, $message = '')
	{

		$message = (isset($message) && ($message != '')) ? $message : 'Invoice delete from deleteid fn';

		$url = FCPATH . "assets/inv_pdf/" . $id . ".pdf";

		if (file_exists($url))
			unlink($url);

		$this->db->select('*')->from('invoice')->where('inv_id', $id);
		$old_invoice = $this->db->get();
		$oldData = $old_invoice->result_array();


		$this->db->where('inv_id', $id);

		$result = $this->db->delete('invoice');

		$invoicelog = [
			'inv_id' 	 	=> $id,
			'type'       	=> '',
			'message'    	=> $message,
			'request_from'	=> '',
			'old_data'	  	=> json_encode($oldData),
			'created_at' 	=> date('Y-m-d H:i:s'),
		];
		$this->db->insert('invoice_delete_log', $invoicelog);

		$this->db->where('inv_id', $id);

		$result1 = $this->db->delete('coc_orders');

		return $result;
	}





	public function getPermissions1($type2)

	{

		$this->db->select('*');

		$this->db->from('settings_address');



		if ($type2 == 'count') {

			$result = $this->db->count_all_results();
		} else {

			$query = $this->db->get();





			if ($type2 == 'all') 		$result = $query->result_array();

			elseif ($type2 == 'row') 	$result = $query->row_array();
		}



		return $result;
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



	function Get_Renewal_Users($days, $expirystatus)

	{
		/* 30/08/2022 */
		$plumber_new_status = $this->config->item('plumber_new_status');
		array_push($plumber_new_status, '2', '3', '6');
		// print_r($plumber_new_status);exit();
		$this->db->select('u.id, u.expirydate, up.designation, inv.inv_id, coc.id as cocid');

		$this->db->from('users u');

		$this->db->join('users_plumber as up', 'up.user_id=u.id', 'left');

		$this->db->join('users_detail as ud', 'ud.user_id=u.id', 'left');

		$this->db->join('invoice inv', 'inv.inv_id=u.expiryinvoiceid', 'left');

		$this->db->join('coc_orders coc', 'coc.inv_id=inv.inv_id', 'left');



		//$this->db->where_in('ud.status', ['1', '2', '3', '6','7']);/* 30/08/2022 */
		$this->db->where_in('ud.status', $plumber_new_status);/* 30/08/2022 */


		$this->db->group_start();
		$this->db->where('u.expirystatus', $expirystatus);
		$this->db->or_where('u.confirm_expirystatus', $expirystatus);
		$this->db->group_end();



		if ($expirystatus == 2) {

			$this->db->where(['u.type' => '3', 'DATE_ADD(DATE(u.expirydate), INTERVAL ' . $days . ' DAY) =' => date('Y-m-d')]);
		} else {

			$this->db->where(['u.type' => '3', 'DATE_SUB(DATE(u.expirydate), INTERVAL ' . $days . ' DAY) <=' => date('Y-m-d'), 'DATE(u.expirydate) >=' => date('Y-m-d')]);

			$this->db->where("NOT EXISTS (SELECT 1	FROM trigger_renewal_log trl WHERE trl.plumber_id = u.id AND trl.type = '2'	AND trl.created_at >= DATE_SUB(DATE(u.expirydate),INTERVAL " . (int)$days . " DAY))",null,false);
		}



		$this->db->group_by('u.id');

		$result = $this->db->get()->result_array();

		// echo $h;die;

		return $result;
	}


	function Get_Renewal_late($data)
	{
		/* 30/08/2022 */
		$plumber_new_status = $this->config->item('plumber_new_status');
		array_push($plumber_new_status, '2', '3', '6');

		$this->db->select('u.id, u.expirydate, up.designation, inv.inv_id, coc.id as cocid');

		$this->db->from('users u');

		$this->db->join('users_plumber as up', 'up.user_id=u.id', 'left');

		$this->db->join('users_detail as ud', 'ud.user_id=u.id', 'left');

		$this->db->join('invoice inv', 'inv.inv_id=u.expiryinvoiceid', 'left');

		$this->db->join('coc_orders coc', 'coc.inv_id=inv.inv_id', 'left');



		//$this->db->where_in('ud.status', ['1', '2', '3', '6','7']);/* 30/08/2022 */
		$this->db->where_in('ud.status', $plumber_new_status);/* 30/08/2022 */

		$this->db->where('u.expirystatus', $data['expirystatus']);
		$this->db->where('u.inv_id', $data['inv_id']);

		// $this->db->where('u.expirystatus', $data['expirystatus']);



		if ($data['expirystatus'] == 2) {

			$this->db->where(['u.type' => '3', 'DATE_ADD(DATE(u.expirydate), INTERVAL ' . $data['days'] . ' DAY) <=' => date('Y-m-d')]);
		} else {

			$this->db->where(['u.type' => '3', 'DATE_SUB(DATE(u.expirydate), INTERVAL ' . $data['days'] . ' DAY) <=' => date('Y-m-d'), 'DATE(u.expirydate) >=' => date('Y-m-d')]);
		}



		$this->db->group_by('u.id');

		$result = $this->db->get()->result_array();
		// $h=$this->db->last_query();
		// echo $h;die;

		return $result;
	}
}
