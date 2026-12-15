<?php

$custominvoicestatus = ['1' => 'Paid', '0' => 'Unpaid'];

?>
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Company COC Invoices</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Company COC Invoices</li>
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
								<label>Company name</label>
								<input type="text" class="form-control" id="company_name" name="company_name" value="">
							</div>
						</div>
					</div>
					<h5 class="card-title">COC Range</h5>
					<div class="row">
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
								<th>Company Name </th>
								<th>Company Reg Number </th>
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
			url 	: '<?php echo base_url()."admin/accounts/companyinvoices/index/DTAccounts"; ?>',
			data    :   { 
						//page 					: 'companyaccounts',
						//customsearch 			: 'listsearch1',
						start_date_range 		: $('#start_date_range').val(),
						end_date_range 			: $('#end_date_range').val(),
						company_name		 	: $('#company_name').val(),
						start_coc_range 		: $('#start_coc_range').val(),
						end_coc_range 			: $('#end_coc_range').val(),
						start_invoice_range		: $('#start_invoice_range').val(),
						end_invoice_range		: $('#end_invoice_range').val(),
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
