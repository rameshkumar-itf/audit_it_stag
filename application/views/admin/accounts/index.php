<?php
if(isset($result) && $result){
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
}

$custominvoicestatus = ['1' => 'Paid', '0' => 'Unpaid'];
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Plumber Document Invoices</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Plumber Document Invoices</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<form class="mt-4 form" action="" method="post">
					<h5 class="card-title">Date Range</h5>
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Start Date Range</label>
								<div class="input-group">
									<input type="text" autocomplete="off" class="form-control" id="start_date_range" name="start_date_range" data-date="datepicker" value="">
									<div class="input-group-append">
										<span class="input-group-text"><i class="icon-calender"></i></span>
									</div>
								</div>							
							</div>
						</div>
						<div class="col-md-6">						
							<div class="form-group">
								<label>End Date Range</label>
								<div class="input-group">
									<input type="text" autocomplete="off" class="form-control" id="end_date_range" name="end_date_range" data-date="datepicker" value="">
									<div class="input-group-append">
										<span class="input-group-text"><i class="icon-calender"></i></span>
									</div>
								</div>							
							</div>
						</div>
					</div>
					<h5 class="card-title">Filters</h5>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Plumber Reg/No</label>
								<input type="search" class="form-control" id="reg_no" name="reg_no" value="">
							</div>
						</div>
					</div>
					<?php /* [01-12-2026] Document Range: choose COC or PSAN (radio, one at a time) to show its range; was COC Range only */ ?>
					<h5 class="card-title">Document Range</h5>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<div class="col-md-12">
									<div class="custom-control custom-radio">
										<input type="radio" name="rangetype" class="custom-control-input rangetype" value="coc" id="rangetype-coc">
										<label class="custom-control-label" for="rangetype-coc">COC Range</label>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<div class="col-md-12">
									<div class="custom-control custom-radio">
										<input type="radio" name="rangetype" class="custom-control-input rangetype" value="psan" id="rangetype-psan">
										<label class="custom-control-label" for="rangetype-psan">PSAN Range <img src="<?php echo base_url().'assets/images/gif-new.gif'; ?>" alt="new" style="width: 31px;border-radius: 3px;"></label>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row rangebox displaynone" id="coc_range_box">
						<div class="col-md-6">
							<div class="form-group">
								<label>Start COC Range</label>
								<input type="text" class="form-control" id="start_coc_range" name="start_coc_range" value="">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>End COC Range</label>
								<input type="text" class="form-control" id="end_coc_range" name="end_coc_range" value="">
							</div>
						</div>
					</div>
					<div class="row rangebox displaynone" id="psan_range_box">
						<div class="col-md-6">
							<div class="form-group">
								<label>Start PSAN Range</label>
								<input type="text" class="form-control" id="start_psan_range" name="start_psan_range" value="">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>End PSAN Range</label>
								<input type="text" class="form-control" id="end_psan_range" name="end_psan_range" value="">
							</div>
						</div>
					</div>
					<h5 class="card-title">Invoice ID Range</h5>
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Start Invoice ID Range</label>
								<input type="text" class="form-control" id="start_invoice_range" name="start_invoice_range" value="">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>End Invoice ID Range</label>
								<input type="text" class="form-control" id="end_invoice_range" name="end_invoice_range" value="">
							</div>
						</div>
					</div>
					<h5 class="card-title">Invoice Status</h5>	
					<div class="row">
						<?php foreach($custominvoicestatus as $key => $value){ ?>
							<div class="col-md-4">
								<div class="form-group">
									<div class="col-md-12">
										<div class="custom-control custom-checkbox">
											<input type="checkbox" class="custom-control-input invoicestatus" name="invoicestatus[]" value="<?php echo $key; ?>" id="<?php echo $key.'-'.$value; ?>">
										<label class="custom-control-label" for="<?php echo $key.'-'.$value; ?>"><?php echo $value; ?></label>
										</div>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>			
					<div class="row">
						<div class="col-md-12 text-right">
							<button type="button" name="reset" value="reset" class="btn btn-primary reset">Reset</button>
							<button type="button" name="submit" value="submit" class="btn btn-primary search">Apply Filters</button>
						</div>
					</div>						
				</form>
				
				<div id="active" class="table-responsive m-t-40 tablediv displaynone">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>Invoice Number</th>
								<th>Date</th>
								<th>Plumber Name and Surname</th>
								<th>Plumber Reg Number </th>
								<th>Invoice Description </th>
								<th>Total Invoice Value</th>
								<th>Internal Inv Number</th>	
								<th></th>		
							</tr>
						</thead>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>

<script>
	$(function(){
		//datatable(1);

		datepicker('#start_date_range');

		$('#start_date_range').change(function(){
		   $("#end_date_range").val('');
		   $("#end_date_range").datepicker("destroy");
	       	   datepicker('#end_date_range','',{customstartdate:$(this).datepicker('getDate')});
		});

		//[01-12-2026] Document Range: radio, one at a time; hidden range is cleared so only one range is sent
		$('.rangetype').on('change', function(){
			$('.rangebox').addClass('displaynone').find('input').val('');
			if($(this).is(':checked')) $('#'+$(this).val()+'_range_box').removeClass('displaynone');
		});

		$('.search').on('click',function(){
			$('.tablediv').removeClass('displaynone');
			datatable(1);
		});

		$('.reset').on('click',function(){
			var _form = $('.form');
			$('.tablediv').addClass('displaynone');
			_form.find('input[type="text"], input[type="number"]').val('');
			_form.find('input[type="checkbox"]').prop('checked', false);
			location.reload();
		});	
	});


	function datatable(destroy=0){

		var options = {
			url 	: '<?php echo base_url()."admin/accounts/Accounts/DTAccounts"; ?>',
			data    :   { 
						//page 					: 'cocaccounts',
						//customsearch 			: 'listsearch1',
						start_date_range 		: $('#start_date_range').val(),
						end_date_range 			: $('#end_date_range').val(),
						reg_no		 			: $('#reg_no').val(),
						start_coc_range 		: $('#start_coc_range').val(),
						end_coc_range 			: $('#end_coc_range').val(),
						start_psan_range 		: $('#start_psan_range').val(), //[01-12-2026]
						end_psan_range 			: $('#end_psan_range').val(), //[01-12-2026]
						rangetype 				: $('.rangetype:checked').val() || '', //[04-12-2026] radio filters by itself
						start_invoice_range 	: $('#start_invoice_range').val(),
						end_invoice_range 		: $('#end_invoice_range').val(),
						invstatus 				: $('.invoicestatus:checked').map(function(){return $(this).val();}).get(),
					},  
			destroy :   destroy,
			columns : 	[
				{ "data": "inv_id" },
				{ "data": "created_at" },
				{ "data": "name" },
				{ "data": "registration_no" },
				{ "data": "description" },
				{ "data": "total_cost" },
				{ "data": "internal_inv" },
				{ "data": "action" }
			],
			target	:	[7],
			sort	:	'0'
			
		};		
		ajaxdatatables('.datatables', options);
	}
	
	// Delete
	
	
</script>
