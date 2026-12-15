<?php
/*if(isset($result) && $result){

	$id 				= $result['id'];

	$activity 			= (set_value('activity')) ? set_value('activity') : $result['activity'];

	$startdate 			= (set_value('startdate')) ? set_value('startdate') : $result['startdate'];

	$points 			= (set_value('points')) ? set_value('points') : $result['points'];

	$cpdstream 			= (set_value('cpdstream')) ? set_value('cpdstream') : $result['cpdstream'];

	$enddate 			= (set_value('enddate')) ? set_value('enddate') : $result['enddate'];

	$productcode 		= (set_value('productcode')) ? set_value('productcode') : $result['productcode'];

	$qrcode 			= (set_value('qrcode')) ? set_value('qrcode') : $result['qrcode'];

	$status 			= (set_value('status')) ? set_value('status') : $result['status'];

	

	$heading			= 'Update';

}else{

	$id 				= '';

	$activity			= set_value('activity');

	$startdate			= set_value('startdate');

	$points				= set_value('points');

	$enddate			= set_value('enddate');

	$productcode		= set_value('productcode');

	$qrcode				= set_value('qrcode');

	$cpdstream			= set_value('cpdstream');

	$status				= set_value('status');



	$heading			= 'Add';

}*/

?>

<style type="text/css">
	.dataTables_wrapper{
		z-index: 9999;
	}
</style>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">My Accounts</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'plumber/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">My Accounts</li>

			</ol>

		</div>

	</div>

</div>

<?php echo $notification; ?>



				

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">



				<form id="pyamentform" action="<?php echo $this->config->item('paymenturl'); ?>" method="post">

					<input id="merchant_id" name="merchant_id" value="<?php echo $this->config->item('paymentid'); ?>" type="hidden">

					<input id="merchant_key" name="merchant_key" value="<?php echo $this->config->item('paymentkey'); ?>" type="hidden">

					<input id="return_url" name="return_url" value="<?php echo base_url().'plumber/myaccounts/index/paymentsuccess'; ?>" type="hidden">

					<input id="cancel_url" name="cancel_url" value="<?php echo base_url().'plumber/myaccounts/index/paymentcancel'; ?>" type="hidden">

					<input id="notify_url" name="notify_url" value="<?php echo base_url().'plumber/myaccounts/index/paymentnotify'; ?>" type="hidden">

					<input id="name_first" name="name_first" type="hidden">

					<input id="name_last" name="name_last" type="hidden">

					<input id="email_address" name="email_address" type="hidden">

					<input type="hidden" id="totaldue1" class="form-control" readonly name="amount">

					<input id="item_name" name="item_name" value="registration" type="hidden">

					<input id="item_description" name="item_description" value="registration" type="hidden">

					<input type="hidden" name="custom_str1" id="paymentcustomdata">

					<!--- <input id="payment_method" name="payment_method" value="cc" type="hidden"> --->

					<input type="submit" name="submit" id="paymentsubmit" value="submit" style="display: none;">

				</form>



				

				<div id="active" class="table-responsive m-t-40">

					<table class="table table-bordered table-striped datatables fullwidth">

						<thead>

							<tr>

								<th>Description</th>

								<th>Invoice Number</th>

								<th>Invoice Date</th>

								<th>Invoice Value</th>

								<th>Invoice Status</th>
								<th>Payment Date</th><!-- Added on 20/07/2022 -->

								<th>Order Status</th>

								<th>Action</th>	

							</tr>

						</thead>

					</table>

				</div>



			</div>

		</div>

	</div>

</div>

<!-- ID Card - 30/06/2023 -->
<?php
	$generate_card = ($result['is_modified']=='1') ? '1':'0';
	if($result['is_modified']=='1')
	{
		if(isset($cardImage))
		{
			if (!function_exists('imageconversion')) {

		        function imageconversion($path){
		            $type = pathinfo($path, PATHINFO_EXTENSION);
		            $data = file_get_contents($path);
		            return 'data:image/' . $type . ';base64,' . base64_encode($data);
		        }
		    }
			$plumber_icon_1 = imageconversion(base_url().'assets/images/card/Learner_plumber.png');
		    $card_bg_color_1 = '#009b00';
		    $card_text_1 = $designation22['1'];
		    $plumber_icon_2 = imageconversion(base_url().'assets/images/card/Technical_Assistant.png');
		    $card_bg_color_2 = '#00f';
		    $card_text_2 = $designation22['2'];
		    $plumber_icon_3 = imageconversion(base_url().'assets/images/card/Technical_Operator.png');
		    $card_bg_color_3 = '#800080';
		    $card_text_3 = $designation22['3'];
		    $plumber_icon_4 = imageconversion(base_url().'assets/images/card/licensed_plumber.png');
		    $card_bg_color_4 = '#e80000';
		    $card_text_4 = $designation22['4'];
		    $plumber_icon_5 = imageconversion(base_url().'assets/images/card/licensed_plumber.png');
		    $card_bg_color_5 = '#804000';
		    $card_text_5 = $designation22['5'];
		    $plumber_icon_6 = imageconversion(base_url().'assets/images/card/Master-plumber.png');
		    $card_bg_color_6 = '#ff8000';
		    $card_text_6 = $designation22['6'];

			echo '<div>'.$cardImage.'</div>';
		}
	}
?>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.js" type="text/javascript"></script>

<script>

	var call_ID_generate = '<?php echo $generate_card;  ?>';		
	if(call_ID_generate == '1'){
		createCardImage('auto');
	}	

	$(function(){

		var options = {

			url 	: 	'<?php echo base_url()."plumber/myaccounts/index/DTAccounts"; ?>',

			data	: 	{page : 'plumberaccount'},

			columns : 	[

							{ "data": "description" },

							{ "data": "invoiceno" },

							{ "data": "invoicedate" },

							{ "data": "invoicevalue" },

							{ "data": "invoicestatus" },
							{ "data": "paymentdate" },/* Added on 20/07/2022*/

							{ "data": "orderstatus" },

							{ "data": "action" }

						],

			target : [6],

			sort : '0'

		};
		ajaxdatatables('.datatables', options);

						
	});



	// $(document).ready(function(){

	// 	$('#paymentsubmit').click(function(){

	// 		alert('submit');

	// 		$('#pyamentform').submit();

	// 	});

	// });

</script>

