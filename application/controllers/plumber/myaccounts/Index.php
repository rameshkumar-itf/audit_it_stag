<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Index extends CC_Controller

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('Accounts_Model');

		$this->load->model('Plumber_Model');

		$this->load->model('Systemsettings_Model');

		$this->rootDir = 'plumbers/';
	}



	public function index()

	{

		if ($this->input->post()) {

			$requestData 	= 	$this->input->post();



			if ($requestData['submit'] == 'submit') {

				$data 	=  $this->Accounts_Model->action($requestData);

				if ($data) $message = 'Plumber COC Invoices Type ' . (($id == '') ? 'created' : 'updated') . ' successfully.';
			} else {

				$data 			= 	$this->Accounts_Model->changestatus($requestData);

				$message		= 	'Plumber COC Invoices deleted successfully.';
			}



			if (isset($data)) set_flash_message('success', $message);

			else set_flash_message('error', 'Try Later.');



			redirect('admin/accounts/Accounts/');
		}

		/*  Start - ID card - 30/06/2023 */
		$userid 		= $this->getUserID();
		$dataCard['user_id'] 			= $userid;
		$dataCard['company'] 			= $this->getCompanyList();
		$dataCard['designation22'] 		= $this->config->item('designation3');
		$dataCard['specialisations'] 	= $this->config->item('specialisations');
		$dataCard['settings'] 			= $this->Systemsettings_Model->getList('row');

		$dataCard['result'] = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber', 'company']);
		$pagedata['cardImage'] = $this->load->view('common/plumber/card', (isset($dataCard) ? $dataCard : ''), true);

		/* End */
		/** new dahboard design 09-04-2026 */
		$pagedata['headertitle'] 			= 'My Accounts Page';
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();


		$pagedata['notification'] 			= $this->getNotification();



		$data['plugins']					= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];

		// $data['content'] 					= $this->load->view('plumber/myaccounts/index', (isset($pagedata) ? $pagedata : ''), true);

		// $this->layout2($data);
		$data['content'] 					= $this->load->view($this->rootDir . '/plumber/myaccounts/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout($data);
	}

	public function updateCardImage()
	{
		if ($this->input->post()) {
			$postData = $this->input->post();
			$plumberdata 	=  $this->Plumber_Model->update_cardImage($postData);
			echo '1';
			exit;
		} else {
			echo '0';
			exit;
		}
	}


	public function DTAccounts()

	{

		$post 			= $this->input->post();



		$userid 		= $this->getUserID();



		$userdata1		= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'limitation']);



		$totalcount 	= $this->Accounts_Model->getList('count', ['user_id' => $userid] + $post);

		$results 		= $this->Accounts_Model->getList('all', ['user_id' => $userid] + $post);

		//print_r($this->db->last_query());

		$is_limits = false;
		if ($userdata1['limits'] != '') {
			if (in_array('1', array_map('trim', explode(',', $userdata1['limits'])))) {
				$is_limits = true;
			}
		}

		$totalrecord 	= [];

		// echo '<pre>';print_r($results);exit;

		if (count($results) > 0) {

			foreach ($results as $result) {

				// $result   = $this->Renewal_Model->Get_Renewal_Users($settings['late_renewal'], '2');
				$invoicestatus = 	isset($this->config->item('payment_status2')[$result['status']]) ? $this->config->item('payment_status2')[$result['status']] : '';
				$show_pay_btn = true;
				$coc_type = $result['coc_type'];
				if ($result['status'] == '0'  && $result['inv_type'] == '1') {
					if ($result['coc_type'] == '0' || $result['coc_type'] == 'NULL' || $result['coc_type'] == '') {
						$coc_order_data 	= 	$this->db->select('coc_type,delivery_type')->from('coc_orders')->where('inv_id', $result['inv_id'])->order_by('id', 'desc')->get()->row_array();

						if (!empty($coc_order_data) && $coc_order_data['coc_type'] > '0' && $coc_order_data['coc_type'] != 'NULL' && $coc_order_data['coc_type'] != '') {
							$coc_type = $coc_order_data['coc_type'];
						} else {

							if ($result['order_status'] == '0') {
								$show_pay_btn = false;
							}
						}
					}
				}

				$action = '';

				if (($result['status'] == '0' || $result['status'] == '') && $result['order_status'] != '2') //&& $result['coc_type']=='0'
				{

					$this->session->set_userdata('pay_purchaseorder', $result['inv_id']);

					$action = 	'
									<input type="hidden" id="feeamt" class="feeamt" value="' . $result['total_amount'] . '">

									<input type="hidden" id="name" class="name" value="' . $userdata1['name'] . '">

									<input type="hidden" id="surname" class="surname" value="' . $userdata1['surname'] . '">

									<input type="hidden" id="usremail" class="usremail" value="' . $userdata1['email'] . '">

									<input type="hidden" id="uid" class="uid" value="' . $userid . '">

									<input type="hidden" id="invoiceid" class="invoiceid" value="' . $result['inv_id'] . '">
									<input type="hidden" id="coc_type" class="coc_type" value="' . $result['coc_type'] . '">
									<input type="hidden" id="inv_type" class="inv_type" value="' . $result['inv_type'] . '">									

										<button class="pay payfastpayment">Pay Now

											<script>																					

												$(".payfastpayment").click(function(){

													var parentTd = $(this).closest("td"); 
													var tdValue = parentTd.text().trim();

													var customdata = {

														name_first 		: parentTd.find(".name").val(),

														name_last 		: parentTd.find(".surname").val(),

														totaldue1 		: parentTd.find(".feeamt").val(),

														email_address 	: parentTd.find(".usremail").val(),

														userid 			: parentTd.find(".uid").val(),

														invoiceid 		: parentTd.find(".invoiceid").val(),
														coc_type		: parentTd.find(".coc_type").val(),										


													};	

													$("#paymentcustomdata").val(JSON.stringify(customdata));

													$("#name_first").val($(this).parent().parent().find("#name").val());

													$("#name_last").val($(this).parent().parent().find("#surname").val());

													$("#totaldue1").val(parseFloat($(this).parent().parent().find("#feeamt").val()).toFixed(2));

													$("#email_address").val($(this).parent().parent().find("#usremail").val());
													var item_name = (parentTd.find(".coc_type").val()!="0") ? "Coc Purchase":"Registration";
													$("#item_name").val(item_name);
													$("#item_description").val(item_name);

													$("#paymentsubmit").trigger("click");			

												});

											</script>

										</button>

									

								';
				}
				/*else
					$action = 	'';	*/

				//$action = 	'<a  href="' .base_url().'assets/inv_pdf/'.$result['inv_id'].'.pdf" target="_blank" ><i class="fa-solid fa-chevron-right"></i></a>';


				// if ($result['total_cost'] != '') {

				// 	$amt = $this->config->item('currency') . number_format($result['total_amount'] ?? 0, 2, '.', '');

				// 	//$amt = 100;


				// } else {

				// 	$amt = $this->config->item('currency') . number_format($result['total_due'] ?? 0, 2, '.', '');
				// }

				// if ($result['total_cost'] != '') {

				// 	$amount = (float) ($result['total_amount'] ?? 0);
				// 	$amt = $this->config->item('currency') . number_format($amount, 2, '.', '');
				// } else {

				// 	$due = (float) ($result['total_due'] ?? 0);
				// 	$amt = $this->config->item('currency') . number_format($due, 2, '.', '');
				// }
				
				$amount = $result['total_amount'] ?? null;

				if ($amount === null || $amount === '') {
					$amount = $result['total_due'] ?? null;
				}

				if ($amount === null || $amount === '') {
					$amount = $result['total_cost'] ?? 0;
				}

				$amt = $this->config->item('currency') . ' ' . number_format((float) $amount, 2, '.', ',');


				if (($result['inv_type'] != '1') && ($result['inv_type'] != '5')) {
					if ($is_limits) {
						$action = '';
					}
				}

				if (!$show_pay_btn) {
					$action = '';
				}

				// if($result['inv_type']=='1'){
				// 	$action ='';
				// }


				$totalrecord[] = 	[

					'description' 	=> 	$result['description'],

					'invoiceno' 	=> 	$result['inv_id'],

					'invoicedate' 	=> 	!empty($result['created_at']) ? date('d/m/Y', strtotime($result['created_at'])) : '-',

					'invoicevalue' 	=> 	$amt,

					'invoicestatus' => 	'<span class="' . strtolower($invoicestatus) . '">' . $invoicestatus . '</span>',
					'paymentdate' 	=> !empty($result['payment_date']) ? date("d/m/Y", strtotime($result['payment_date'])) : '-',/* Added on 20/07/2022*/

					'orderstatus' 	=> 	ucwords(strtolower($result['orderstatusname'])),

					// 		'action' => '<div class="d-flex justify-content-between gap-2">
					//     <div>'
					// 			. (isset($action) && $action != ''
					// 				? $action
					// 				: '<a href="' . base_url() . 'plumber/myaccounts/index/viewPdf/' . $result['inv_id'] . '" target="_blank" class="btn btn-sm btn-secondary">View Invoice</a>'
					// 			) . '
					//     </div>
					//     <div>
					//         <a class="viewPdf" href="' . base_url() . 'plumber/myaccounts/index/viewPdf/' . $result['inv_id'] . '" target="_blank">
					//             <i class="fa-solid fa-chevron-right"></i>
					//         </a>
					//     </div>
					// </div>'

					'action' => '<div class="d-flex justify-content-start gap-2">'

						// If unpaid → show Pay Now + View
						. ((isset($action) && $action != '')
							? $action . '
						<a href="' . base_url() . 'plumber/myaccounts/index/viewPdf/' . $result['inv_id'] . '" 
						target="_blank" 
						class="btn btn-sm btn-secondary">
						View
						</a>'
							// If paid → show only View
							: '<a href="' . base_url() . 'plumber/myaccounts/index/viewPdf/' . $result['inv_id'] . '" 
								target="_blank" 
								class="btn btn-sm btn-secondary">
								View
							</a>'
						)

						. '</div>'
				];
			}
		}





		$json = array(

			"draw"            => intval($post['draw']),

			"recordsTotal"    => intval($totalcount),

			"recordsFiltered" => intval($totalcount),

			"data"            => $totalrecord

		);



		echo json_encode($json);
	}

	public function viewPdf($inv_id)
	{
		$corePath = './assets/inv_pdf/' . $inv_id . '.pdf';
		$pdfPath = base_url() . 'assets/inv_pdf/' . $inv_id . '.pdf'; //If face any path issue, replace base_url() with APPPATH		
		$this->commonviewpdf($inv_id, ['corePath' => $corePath, 'pdfPath' => $pdfPath, 'redirect' => base_url() . 'plumber/profile/index']);
	}

	


	public function getPDF1($id)
	{





		if ($id != '') {

			$settings = $this->Systemsettings_Model->getList('row');



			$rowData = $this->Accounts_Model->getList('row', ['id' => $id, 'status' => ['0', '1', '7', '8', '9']]);

			$rowData1 = $this->Accounts_Model->getPermissions('row', ['id' => $id, 'status' => ['0', '1', '7', '8', '9']]);

			$rowData2 = $this->Accounts_Model->getPermissions1('row', ['id' => $id, 'status' => ['0', '1', '7', '8', '9']]);



			$amount = $rowData['total_due'] * $rowData['quantity'];



			$invoiceDate = !empty($rowData['created_at']) ? date("d-m-Y", strtotime($rowData['created_at'])) : '-';





			$base_url = base_url();







			if ($rowData["status"] == 'paid') {



				$paid = "<img src='" . $base_url . "/assets/images/paid.jpg'>";
			} else {



				$paid = "<img style='width: 290px' src='" . $base_url . "/assets/images/unpaid.jpg'>";
			}



			$html = '<!DOCTYPE html>

<html>

<head>

	<title>PDF Invoice Plumber COC</title>

</head>



<style type="text/css">

td {

    width: 50%;

}

</style>

<body>



<table style="width: 70%; margin: 0 auto; border: 1px solid #000; padding: 0 10px 0 10px;">

	<tbody>

		<tr>

			<td style="text-align: left;">

				<img class="logo" style="width: 250px;" src="' . $base_url . '/assets/images/pitrb-logo.png">

			</td>

			<td style="text-align: right;">

					<p style="width: auto; display: inline-block; border: 1px solid #000; padding: 8px 30px 8px 30px;">Invoice Number</p>

					<p style="width: auto; display: inline-block; padding: 8px 30px 8px 30px; border: 1px solid #000; margin-left: -5px; border-left: none;">' . $rowData['inv_id'] . '</p>

			</td>

		</tr>

		<tr>

			<td>

				<div style="border: 1px solid; width: 70%; margin-top: 40px; margin-left: 20px;">

					<p style="border-bottom: 1px solid #000; margin-top: 10px; padding: 0 10px 10px 10px; font-weight: 600;">Company Details</p>

					<p>' . $rowData2['address'] . '</p>

					<p>' . $rowData2['suburb'] . '</p>

					<p>' . $rowData2['city'] . '</p>

					<p>' . $rowData1['email'] . '</p>

					<p>' . $rowData1['work_phone'] . '</p>

					<p>' . $rowData1['email'] . '</p>

					<p>' . $rowData1['reg_no'] . '</p>

					<p>' . $rowData1['vat_no'] . '</p>

				</div>

			</td>

			<td style="text-align: right;">

           ' . $paid . '

        

        </td>



		</tr>

		<tr>

			<td>

				<div style="border: 1px solid; width: 70%; margin-top: 40px; margin-left: 20px;">

					<p style="border-bottom: 1px solid #000; margin-top: 10px; padding: 0 10px 10px 10px; font-weight: 600;">Billing Details</p>

					<p>' . $rowData['address'] . '</p>

					<p>' . $rowData['suburb'] . '</p>

					<p>' . $rowData['city'] . '</p>

					<p>' . $rowData['email2'] . '</p>

					<p>' . $rowData['reg_no'] . '</p>

					<p>' . $rowData['vat_no'] . '</p>

				</div>

			</td>

			<td style="vertical-align: top;">

				<div style="margin-top: 40px; border: 1px solid #000;">

					<p style="width: 140px; display: inline-block; margin: 0px 5px 0 5px; padding: 10px;   font-size: 14px; font-weight: 600; border-right: 1px solid #000; text-align: center;">Customer Company Reg</p>

					<p style="width: 110px; display: inline-block; margin: 0px 5px 0 5px; padding: 10px;    font-size: 14px; font-weight: 600; border-right: 1px solid #000;">Customer VAT Reg</p>

					<p style="width: 89px; display: inline-block; margin: 0px 5px 0 5px; padding: 10px;    font-size: 14px; font-weight: 600;">Invoice Date</p>

				</div>

				<div style="border: 1px solid #000; margin-top: -1px;">

					<p style="width: 140px; display: inline-block; margin: 0px 5px 0 5px; padding: 10px;   font-size: 14px; border-right: 1px solid #000; text-align: center;">' . $rowData['reg_no'] . '</p>

					<p style="width: 110px; display: inline-block; margin: 0px 5px 0 5px; padding: 10px;   font-size: 14px; border-right: 1px solid #000;">' . $rowData['vat_no'] . '</p>

					<p style="width: 89px; display: inline-block; margin: 0px 5px 0 5px; padding: 10px;   font-size: 14px;">' . $invoiceDate . '</p>

				</div>

			</td>

		</tr>

		<tr>

			<td>

				<div style="margin-left: 20px; border: 1px solid; width: 30%; margin-top: 20px; text-align: center;">

					<p style="padding: 3px; margin-top: 0; margin-bottom: 10px; border-bottom: 1px solid #000;">Terms</p>

					<p style="padding: 3px; margin-top: 0; margin-bottom: 10px;">COD</p>

				</div>

			</td>

		</tr>

		<tr>

			<td colspan="2">

				<div style="border: 1px solid #000; margin: 20px;">

					<div style="border-bottom: 1px solid #000; padding: 0 20px 0 20px;">

						<p style="width: 50%; display: inline-block; border-right: 1px solid #000; margin: 0;    padding: 10px 0 10px 0;">Description</p>

						<p style="    width: 10%; display: inline-block; margin: 0; padding: 10px 0 10px 0;    border-right: 1px solid #000;text-align: center;">QTY</p>

						<p style="width: 19%;display: inline-block; margin: 0; padding: 10px 0 10px 0;    border-right: 1px solid #000; text-align: center;">Rate</p>

						<p style="width: 18%; display: inline-block; margin: 0; padding: 10px 0 10px 0;    text-align: center;">Amount</p>

					</div>

					<div style="border-bottom: 1px solid #000; padding: 0 20px 0 20px;">

						<p style="width: 50%; display: inline-block; border-right: 1px solid #000; margin: 0;    padding: 10px 0 10px 0;">Purchase of {number} PIRB Certificate of Compliance</p>

						<p style="width: 10%; display: inline-block; margin: 0; padding: 10px 0 10px 0;    border-right: 1px solid #000;text-align: center;">' . $rowData['quantity'] . '</p>

						<p style="width: 19%;display: inline-block; margin: 0; padding: 10px 0 10px 0;    border-right: 1px solid #000; text-align: center;">' . $rowData['total_due'] . '</p>

						<p style="width: 18%; display: inline-block; margin: 0; padding: 10px 0 10px 0;    text-align: center;">' . $amount . '</p>

					</div>

					<div style="padding: 0 20px 0 20px;">

						<p style="width: 50%; display: inline-block; border-right: 1px solid #000; margin: 0;    padding: 10px 0 10px 0;">Courier/Regsitered Post Fee</p>

						<p style="width: 10%; display: inline-block; margin: 0; padding: 10px 0 10px 0;    border-right: 1px solid #000;text-align: center;"></p>

						<p style="width: 19%;display: inline-block; margin: 0; padding: 10px 0 10px 0;    border-right: 1px solid #000; text-align: center;"></p>

						<p style="width: 18%; display: inline-block; margin: 0; padding: 10px 0 10px 0;    text-align: center;"></p>

					</div>

				</div>

			</td>

		</tr>

		<tr>

			<td>

				<div style="margin-left: 20px;">

					<p style="font-weight: 600;">Banking Detail</p>

					<p>' . $rowData1['bank_name'] . '</p>            

					<p>' . $rowData1['branch_code'] . '</p>

					<p>' . $rowData2['address'] . '</p>

					<p>' . $rowData2['suburb'] . '</p>

					<p>' . $rowData2['city'] . '</p>

				</div>

			</td>

			<td>

				<div style="text-align: center; border: 1px solid #000; width: 50%; float: right; margin-right: 20px;">

					<div style="border-bottom: 1px solid #000;">

						<p style="width: 47%; display: inline-block; margin: 0; padding: 6px 0 6px 0;    border-right: 1px solid #000;">Sub Total</p>

						<p style="width: 50%; display: inline-block; margin: 0; padding: 6px 0 6px 0;"></p>

					</div>

					<div style="border-bottom: 1px solid #000;">

						<p style="width: 47%; display: inline-block; margin: 0; padding: 6px 0 6px 0;    border-right: 1px solid #000;">VAT ' . $settings["vat_percentage"] . '%</p>

						<p style="width: 50%; display: inline-block; margin: 0; padding: 6px 0 6px 0;"></p>

					</div>

					<div>

						<p style="width: 47%; display: inline-block; margin: 0; padding: 6px 0 6px 0;    border-right: 1px solid #000;">Total</p>

						<p style="width: 50%; display: inline-block; margin: 0; padding: 6px 0 6px 0;">' . $amount . '</p>

					</div>

				</div>

			</td>

		</tr>

	</tbody>

</table>





</body>

</html>';





			$pdfFilePath = "download.pdf";

			$this->pdf->loadHtml($html);

			$this->pdf->setPaper('A4', 'portrait');

			$this->pdf->render();

			$this->pdf->stream($pdfFilePath);

			//}

		}
	}



	/// Payments



	/*public function returnurl(){

		$userid = $this->getUserID();

		$current_date = date('Y-m-d H:i:s');

		$invId 	= $this->session->userdata('pay_purchaseorder');

		$requestData['status'] = '1';

		$requestData3['flag'] 	= '2';

		$futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($current_date)) );

		//print_r($futureDate);die;



		$requestData1['expirydate'] = $futureDate;

		$requestData1['renewal_date'] = $current_date;



		$query 	= $this->db->update('invoice', $requestData, ['inv_id' => $invId,'user_id' => $userid]);

		$query2 = $this->db->update('users', $requestData1, ['id' => $userid]);

		//$query3 = $this->db->update('cpd_activity_form', $requestData3);

		

		$result = $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress']);

		//$this->plumberregistrationdocument($result);

		

		if ($query && $query2) {

			set_flash_message('success','Registration Renewed Sucessfully.');

			redirect('plumber/profile/Index');

		}

		

	}



	public function returnurl(){

		$userid = $this->getUserID();

		$userdata = $this->getUserDetails();

		$dbexpirydate = $userdata['expirydate'];

		$current_date = date('Y-m-d H:i:s');

		$invId 	= $this->session->userdata('pay_purchaseorder');

		$requestData['status'] = '1';

		$requestData3['flag'] 	= '2';

		// $futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($current_date)) );

		//print_r($futureDate);die;



		if (strtotime(date('Y-m-d', strtotime($current_date))) >= strtotime(date('Y-m-d', strtotime($dbexpirydate)))) {

			$futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($dbexpirydate)) );

		}else{

			$futureDate = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($current_date)) );

		}



		$requestData1['expirydate'] = $futureDate;

		$requestData1['renewal_date'] = $current_date;

		$requestData1['old_expirydate'] = $dbexpirydate;

		

		$query 	= $this->db->update('invoice', $requestData, ['inv_id' => $invId,'user_id' => $userid]);

		$query2 = $this->db->update('users', $requestData1, ['id' => $userid]);

		//$query3 = $this->db->update('cpd_activity_form', $requestData3);

		

		$result = $this->Plumber_Model->getList('row', ['id' => $userid, 'type' => '3', 'status' => ['1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress']);

		//$this->plumberregistrationdocument($result);

		

		if ($query && $query2) {

			set_flash_message('success','Registration Renewed Sucessfully.');

			redirect('plumber/profile/Index');

		}

		

	}

	

	public function cancelurl(){

		set_flash_message('success','Payement Cancel.');
		redirect('plumber/profile/Index');

	}

	

	public function notifyurl(){

		set_flash_message('success','Registration Renewed Sucessfully.');
		redirect('plumber/profile/Index');

	}*/



	public function paymentsuccess()
	{

		set_flash_message('success', 'Payment Completed Sucessfully.');

		//redirect('plumber/profile/Index');
		redirect('plumber/myaccounts/Index');
	}



	public function paymentcancel()
	{

		set_flash_message('success', 'Payement Cancel.');

		/*** Start - 07-01-2022 ***/
		//Exist
		//redirect('plumber/profile/Index');
		redirect('plumber/myaccounts/Index');
		/*** End ***/
	}



	public function paymentnotify()
	{


		$this->CC_Model->sentMail('rani@itflexians.com', 'Payfat - Step0', 'enter');
		//$this->CC_Model->sentMail('raniramadoss1991@gmail.com','Payfat - Step0',json_encode($result));


		header('HTTP/1.0 200 OK');

		flush();


		$payload 		= $_POST;

		$payloadData 	= json_decode(stripslashes($payload['custom_str1']), true);

		$userid 		= $payloadData['userid'];

		$userdata 		= $this->getUserDetails($userid);

		$dbexpirydate 	= $userdata['expirydate'];

		$current_date 	= date('Y-m-d H:i:s');

		$invId 			= $payloadData['invoiceid'];


		if ($payloadData['inv_type'] == '1') {

			$result 		= $payload;

			$invoicecheck 	= 	$this->db->get_where('invoice', ['payment_id' => $payload['pf_payment_id']])->row_array();
			$settings 		= 	$this->Systemsettings_Model->getList('row');
			$requestData 	= 	$payloadData;

			$checkdata		= 	'0';

			if ($userid == '7146') {
				$checkdata = '1';
			} elseif (!$invoicecheck) {
				$checkdata = '1';
			}


			$requestData1['user_id']		= 	$userid;
			$requestData1['vat']			= 	$requestData['vat'];
			$requestData1['delivery_type'] 	= 	$requestData['delivery_type'];
			$requestData1['total_cost'] 	= 	$requestData['total_due'];
			$requestData1['created_at']		= 	date('Y-m-d H:i:s');
			$requestData1['inv_type']		= 	1;
			$requestData1['coc_type']		= 	$requestData['coc_type'];
			$requestData1['payment_id']		= 	$payload['pf_payment_id'];
			$requestData1['payfast_fee']	= 	$payload['amount_fee']; /* 17/02/2023 */
			$requestData1['payment_date']	= 	date('Y-m-d');
			if ($requestData['coc_type'] == '1') $requestData1['order_status'] = '1';

			if ($checkdata == '1' && $payload['payment_status'] == 'COMPLETE') {
				if ($requestData['coc_type'] == '1') {
					$cocname = 'Electronic';
				} elseif ($requestData['coc_type'] == '2') {
					$cocname = 'Paper-Based';
				}

				$coc_order_data 	= 	$this->db->select('id,inv_id,quantity')->from('coc_orders')->where('inv_id', $invId)->order_by('id', 'desc')->get()->row_array();

				$this->CC_Model->sentMail('rani@itflexians.com', 'Payfat - Step 3.1 -', json_encode($coc_order_data));
				$userdata1	= 	$this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);
				$request['status'] = 	'1';

				$coc_order_id				= $coc_order_data['id'];
				$requestData['quantity']	= $coc_order_data['quantity'];

				$requestData1['description'] 	= 	'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance';


				if ($coc_order_id) {

					$partialdescription = '';

					if ($requestData['coc_type'] == '1') {

						$stocks = [];
						$log .= 'Electronic COC' . PHP_EOL;

						$cocrequestdata = [
							'coc_status' 				=> '4',
							'type' 						=> $requestData['coc_type'],
							'coc_orders_status' 		=> null,
							'user_id' 					=> $userid,
							'inv_id' 					=> $invId
						];

						$stockmanagement = $this->db->get_where('stock_management', ['user_id' => '0', 'coc_status' => '1', 'coc_orders_status' => '6', 'type' => '1'])->result_array();

						$checklastid 	= $this->db->order_by('id', 'desc')->get_where('stock_management')->row_array();
						$stock_log_lastid = $this->db->order_by('id', 'desc')->get_where('stock_log')->row_array();

						$log_data  		= [];
						$diary  		= [];
						$stock_count  	= count($stockmanagement);
						$start_id 		= '';
						$last_id 		= '';
						$datetime		= date('Y-m-d H:i:s');

						if ($stock_count > 0 && $stock_count >= $requestData['quantity']) {
							$update_start   = 0;
							$update_end 	= $requestData['quantity'];

							$total_stock_id = array_column($stockmanagement, 'id');
							$ids = array_slice($total_stock_id, $update_start, $update_end);
							// print_r($ids);exit();
							$this->db->where_in('id', $ids);
							$result1 = $this->db->update('stock_management', $cocrequestdata);

							for ($i = 0; $i < $update_end; $i++) {
								$stocks[] 	= $stockmanagement[$i]['id'];
								$log .= $stockmanagement[$i]['id'] . PHP_EOL;
								$diary[]	= [
									'admin_id' 	=> '1',
									'plumber_id' => $userid,
									'coc_id' 	=> $stockmanagement[$i]['id'],
									'action' 	=> '6',
									'type' 		=> '1',
									'datetime' 	=> $datetime
								];
							}
						} elseif ($stock_count > 0 && $stock_count < $requestData['quantity']) {
							$coc_count 		= $requestData['quantity'] - $stock_count;
							$update_start   = 0;
							$update_end 	= $stock_count;
							$total_stock_id = array_column($stockmanagement, 'id');
							$ids = array_slice($total_stock_id, $update_start, $update_end);

							$this->db->where_in('id', $ids);
							$result1 = $this->db->update('stock_management', $cocrequestdata);

							if ($stock_log_lastid != '' && $checklastid['id'] < $stock_log_lastid['range_end']) {
								$start_id 	= $stock_log_lastid['range_end'] + 1;
								$last_id  	= $stock_log_lastid['range_end'] + $coc_count;
								$log_data 	= [
									'user_id' 		=> $userid,
									'stock' 		=> $requestData['quantity'],
									'range_start' 	=> $start_id,
									'range_end' 	=> $last_id,
								];
							} else {
								$start_id  	= $checklastid['id'] + 1;
								$last_id  	= $checklastid['id'] + $coc_count;
								$log_data 	= [
									'user_id' 		=> $userid,
									'stock' 		=> $requestData['quantity'],
									'range_start' 	=> $start_id,
									'range_end' 	=> $last_id,
								];
							}

							$log_result = $this->db->insert('stock_log', $log_data);
							$log_id 	= $this->db->insert_id();

							for ($i = 0; $i < $update_end; $i++) {
								$stocks[] 	= $stockmanagement[$i]['id'];
								$log .= $stockmanagement[$i]['id'] . PHP_EOL;
								$diary[]	= [
									'admin_id' 	=> '1',
									'plumber_id' => $userid,
									'coc_id' 	=> $stockmanagement[$i]['id'],
									'action' 	=> '6',
									'type' 		=> '1',
									'datetime' 	=> $datetime
								];
							}
						} else {

							if ($stock_log_lastid != '' && $checklastid['id'] < $stock_log_lastid['range_end']) {
								$start_id 	= $stock_log_lastid['range_end'] + 1;
								$last_id  	= $stock_log_lastid['range_end'] + $requestData['quantity'];
								$log_data 	= [
									'user_id' 		=> $userid,
									'stock' 		=> $requestData['quantity'],
									'range_start' 	=> $start_id,
									'range_end' 	=> $last_id,
								];
							} else {
								$start_id  	= $checklastid['id'] + 1;
								$last_id  	= $checklastid['id'] + $requestData['quantity'];
								$log_data 	= [
									'user_id' 		=> $userid,
									'stock' 		=> $requestData['quantity'],
									'range_start' 	=> $start_id,
									'range_end' 	=> $last_id,
								];
							}
							$log_result = $this->db->insert('stock_log', $log_data);
							$log_id 	= $this->db->insert_id();
						}

						if ($log_data != '') {
							for ($i = $start_id; $i <= $last_id; $i++) {
								$cocrequestdata['id'] = $i;
								$result1 = $this->db->insert('stock_management', $cocrequestdata);
								$insertid = $this->db->insert_id();

								$stocks[] 	= $insertid;
								$log .= $insertid . PHP_EOL;
								$diary[]	= [
									'admin_id' 	=> '1',
									'plumber_id' => $userid,
									'coc_id' 	=> $insertid,
									'action' 	=> '6',
									'type' 		=> '1',
									'datetime' 	=> $datetime
								];
							}
						}
						$diary_update  	= $this->db->insert_batch('diary', $diary);

						$partialdescription 		= $this->CC_Model->stockformat($stocks);
						$request['admin_status']	= '1';
						$request['description']		= 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
					}

					$inid 			= $coc_order_id;
					$result_order 	= $this->db->update('coc_orders', $request, ['id' => $inid, 'user_id' => $userid]);

					if (isset($request['admin_status'])) unset($request['admin_status']);

					$result_invoice = $this->db->update('invoice', $request, ['inv_id' => $invId, 'user_id' => $userid]);

					$template 	= $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '17'])->get()->row_array();
					$orders 	= $this->db->select('*')->from('coc_orders')->where(['user_id' => $userid])->order_by('id', 'desc')->get()->row_array();
					$currency   = $this->config->item('currency');
					$coc_type_id = ($requestData['coc_type'] == '1') ? '14' : '13';
					$PDF_rate 	= $this->db->select('amount')->from('rates')->where('id', $coc_type_id)->get()->row_array();
					$invoice_data['inv_id']		= $invId;
					$invoice_data['description'] = 'Purchase of ' . $requestData['quantity'] . ' ' . $cocname . ' Certificate(s) of Compliance ' . $partialdescription;
					$invoice_data['quantity'] 	= $requestData['quantity'];
					$invoice_data['cost_value'] = round($PDF_rate['amount'], 2);
					$invoice_data['total'] 		= $requestData['cost_value'];
					$this->db->insert('invoice_line_items', $invoice_data);
					if ($requestData['coc_type'] == '2') {
						if ($requestData['delivery_type'] != '1' && $requestData['delivery_cost'] != 0) {
							$invoice_data1['inv_id']		= $invId;
							$invoice_data1['description']	= 'Courier/Regsitered Post Fee';
							$invoice_data1['type']			= '7';
							$invoice_data1['quantity'] 		= '';
							$invoice_data1['cost_value'] 	= $requestData['delivery_cost'];
							$invoice_data1['total'] 		= $requestData['delivery_cost'];
							$this->db->insert('invoice_line_items', $invoice_data1);
						}
					}

					$cocreport 	= $this->cocreport($invId, 'PDF Invoice Plumber COC', ['partialdescription' => $partialdescription, 'mode' => $this->settings['cpd_mode'], 'discount_text' => 'COC cost ']);/* NEW CPD - 27/12/2022 */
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
				fwrite($successfile, 'Payment - ' . json_encode($payload) . PHP_EOL);
				fwrite($successfile, PHP_EOL);
				fwrite($successfile, PHP_EOL);
				fclose($successfile);
			} else {
				$failurefile = fopen("assets/payment/paymentfailure.txt", "a");
				fwrite($failurefile, json_encode($payload) . PHP_EOL);
				fclose($failurefile);
			}

			$currentDate = date("d-m-Y");
			$filepath 	 = "assets/payment/payment_" . $currentDate . ".txt";
			$directory = dirname($filePath);
			if (!is_dir($directory)) {
				mkdir($directory, 0777, true);
			}
			$file = fopen($filepath, "a");
			fwrite($file, json_encode($payload) . PHP_EOL);
			fclose($file);
		} else {

			$settingsCPD = $this->db->select('*')->from('settings_cpd')->where_in('id', ['1', '2', '3'])->get()->result_array();

			$designationDB = $this->config->item('designation2')[$userdata['designation']];

			if ($designationDB == 'Learner Plumber') {

				$designation = 'learner';
			} elseif ($designationDB == 'Technical Assistant Practitioner') {

				$designation = 'assistant';
			} elseif ($designationDB == 'Technical Operator Practitioner') {

				$designation = 'operating';
			} elseif ($designationDB == 'Licensed Plumber') {

				$designation = 'licensed';
			} elseif ($designationDB == 'Registered Plumber') {

				//Qualified Plumber

				$designation = 'qualified';
			} elseif ($designationDB == 'Master Plumber') {

				$designation = 'master';
			}


			$totalDB = array_sum(array_column($settingsCPD, $designation));


			$developmentalpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userdata['id'], 'status' => ['1'], 'cpd_stream' => 'developmental', 'dbexpirydate' => $userdata['expirydate']]);



			$individualpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userdata['id'], 'status' => ['1'], 'cpd_stream' => 'individual', 'dbexpirydate' => $userdata['expirydate']]);



			$workbasedpts = $this->Auditor_Model->admingetcpdpoints('all', ['pagestatus' => '2', 'plumberid' => $userdata['id'], 'status' => ['1'], 'cpd_stream' => 'workbased', 'dbexpirydate' => $userdata['expirydate']]);



			$developmental = (count($developmentalpts) > 0) ? array_sum(array_column($developmentalpts, 'points')) : 0;

			$individual    = (count($individualpts) > 0) ? array_sum(array_column($individualpts, 'points')) : 0;

			$workbased     = (count($workbasedpts) > 0) ? array_sum(array_column($workbasedpts, 'points')) : 0;



			$total = $developmental + $individual + $workbased;



			$difference = $totalDB - $total;



			$plumberstatus = ($difference > 0) ? '2' : '1';


			if ($payload['payment_status'] == 'COMPLETE') {

				$requestData['status'] 			= '1';
				$requestData['internal_inv'] 	= $payload['pf_payment_id'];
				$requestData['payment_id']		= $payload['pf_payment_id'];
				$requestData['payfast_fee']		= $payload['amount_fee']; /* 17/02/2023 */
				$requestData['payment_date']	= date('Y-m-d');
				$requestData['payment_at'] 	 	= date('Y-m-d');
				$requestData3['flag'] 			= '2';

				$diff = 0;
				$plus90days = '';
				$plus120days = '';
				$futureDate = '';

				if (!empty($dbexpirydate) && !empty($current_date)) {

					$date1 = new DateTime($dbexpirydate);
					$date2 = new DateTime($current_date);
					$interval = $date1->diff($date2);
					$diff = $interval->y;

					$plus90days  = date('Y-m-d H:i:s', strtotime('+90 days', strtotime($current_date)));
					$plus120days = date('Y-m-d H:i:s', strtotime('+120 days', strtotime($current_date)));
					$futureDate  = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($dbexpirydate)));
				}

				while (!empty($futureDate) && $futureDate <= $plus120days) { /* 20/07/2023 */
					$futureDate  = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($futureDate)));
				}
				/*** End ***/

				$requestData1['expirydate'] 	= $futureDate;
				$requestData1['renewal_date'] 	= $current_date;
				$requestData1['old_expirydate'] = $dbexpirydate;
				$requestData1['expirystatus']   = 0;
				$requestData1['status'] 		= '1';
				$requestData1['is_modified'] 	= '1';


				$query 	= $this->db->update('invoice', $requestData, ['inv_id' => $invId, 'user_id' => $userid]);
				$query2 = $this->db->update('users', $requestData1, ['id' => $userid]);


				/* 15.07.2022 - 13/09/2022 */
				$this->db->update('users_detail', ['status' => $plumberstatus], ['user_id' => $userid]);
				$fileName = base_url() . 'plumber/myaccounts/index';
				$datetime = date('Y-m-d H:i:s');

				$log = [

					'plumber_id'      => $userid,
					'inv_id'          => $invId,
					'type'            => '2',
					'old_expiry_date' => $dbexpirydate,
					'expiry_date'     => $futureDate,
					'old_status'      => $userdata['user_status'],
					'status'          => $plumberstatus,
					'url'             => $fileName,
					'created_at'      => $datetime,
				];
				$this->db->insert('renewal_payments_log', $log);
			}
		}
	}
}
