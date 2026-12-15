
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Regenerate Invoices</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Regenerate Invoices</li>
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
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="invoicestype">Type of Invoices</label>
								<?php
echo form_dropdown('invoicestype', $invoicestypes, '', ['id' => 'invoicestype', 'class' => 'form-control']);
?>
							</div>
						</div>
					</div>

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

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Plumber / Auditor / Company name</label>
								<input type="text" class="form-control" id="searchname" name="searchname" value="">
							</div>
						</div>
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
								<th></th>
								<th>Invoice Number</th>
								<th>Date</th>
								<th>Plumber / Auditor / Company name</th>
								<th>Invoice Description</th>
							</tr>
						</thead>
					</table>
					<?php if ($permission) { ?>
					<div id="remove_items" class="displaynone">
						<h5 class="card-title">Remove line items from Renewal/Registration invoices</h5>
						<div class="row">
							<div class="col-md-3">
								<input type="checkbox" class="line_items" name="line_items[]" value="5">
								<label>Remove Late renewal Fee</label>
							</div>
							<div class="col-md-3">
								<input type="checkbox" class="line_items" name="line_items[]" value="2">
								<label>Remove Plumber card Fee</label>
							</div>
							<div class="col-md-3">
								<input type="checkbox" class="line_items" name="line_items[]" value="6">
								<label>Remove Admin/Induction fee</label>
							</div>
							<div class="col-md-3">
								<input type="checkbox" class="line_items" name="line_items[]" value="4">
								<label>Remove Specialisation Fee</label>
							</div>
						</div>
					</div>	
					
					<div class="row">
						<div class="col-md-12 text-left">
							<span class="modalloader displaynone"></span>
							<button type="button" class="btn btn-primary generate-btn">Generate Invoices</button>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(function(){
		$('.modalloader').html('<img src="<?php echo base_url() . 'assets/images/ajax-loader.gif'; ?>" height="50"/>');

		datepicker('#start_date_range');
		/*** Start - 20/07/2022 ***/
		//datepicker('#end_date_range');	

		$('#start_date_range').change(function(){
		   $("#end_date_range").val('');
		   $("#end_date_range").datepicker("destroy");
	       	   datepicker('#end_date_range','',{customstartdate:$(this).datepicker('getDate')});
		});
		/*** End ***/

		$('.search').on('click',function(){
			$('.tablediv').removeClass('displaynone');
			datatable(1);
		});

		$('.reset').on('click',function(){
			var _form = $('.form');
			$('.tablediv').addClass('displaynone');
			_form.find('input[type="text"], input[type="number"], select').val('');
		});
		$('#invoicestype').on('change',function(){
			var type 	= $(this).val();
			if (type == '2' || type == '5') {
				$('#remove_items').removeClass('displaynone');
			}else {
				$('#remove_items').addClass('displaynone');
			}
		})

		$('.generate-btn').click(function(){
			var id 		  = [];
			var user_id   = [];
			var line_item = [];
			$('.line_items:checked').each(function(i){
				line_item[i] = $(this).val();
			});
	        $('.checkbox:checked').each(function(i){
	          id[i] = $(this).val();
	          user_id[i] = $(this).attr("data-value")
	        });
	        if(id != '') {
	        	$('.modalloader').removeClass('displaynone');
				$(this).prop('disabled', true);

				var form_data = new FormData();
		        form_data.append("id", id);
		        form_data.append("user_id", user_id);
		        form_data.append("line_item", line_item);
		        form_data.append("invoicestype", $('#invoicestype').val());

		        $.ajax({
			      	data: form_data,
			        type: 'POST',
			        url: '<?php echo base_url() . 'admin/accounts/regenerateinvoices/Index/regenerateinvoice'; ?>',
			        contentType: false,
		            cache: false,
		            processData:false,
		            success:function(data)
			        {
			        	// alert(data);
			        	$('.modalloader').addClass('displaynone');
			        	sweetalertautoclose('Invoices Regenerated sucessfully.');
			        	// location.reload();
			        }
			   	});
		    }else{
		    	alert('Please select any record to regenerate invoice.');
		    }
		});

	});

	function datatable(destroy=0){
		var options = {
			url 	: '<?php echo base_url() . "admin/accounts/regenerateinvoices/Index/DTAccounts"; ?>',
			data    :   {
							start_invoice_range 	: $('#start_invoice_range').val(),
							end_invoice_range		: $('#end_invoice_range').val(),
							start_date_range 		: $('#start_date_range').val(),
							end_date_range 			: $('#end_date_range').val(),
							invoicestype 			: $('#invoicestype').val(),
							searchname 				: $('#searchname').val(),
							invstatus 				: '1',
						},
			destroy :   destroy,
			columns : 	[
					{ "data": "action" },
					{ "data": "inv_id" },
					{ "data": "created_at" },
					{ "data": "name" },
					{ "data": "description" },
			],
			target : [0],
			// sort : '2',
			order : [[1, 'desc']],
		};

		ajaxdatatables('.datatables', options);

		var inv_start 	= $('#start_invoice_range').val();
		var inv_end 	= $('#end_invoice_range').val();
		var inv_type 	= $('#invoicestype').val();
		if (inv_start != '' && (inv_start == inv_end)) {
			$.ajax({
		      	data: {id : inv_start},
		        type: 'POST',
		        url: '<?php echo base_url() . 'admin/accounts/regenerateinvoices/Index/get_invoicetype'; ?>',
		        dataType: 'json',
	            success:function(data)
		        {
		        	console.log(data.inv_type);
		        	var type 	= data.inv_type;
		        	if (type == '2' || type == '3' || type == '4' || type == '5') {
						$('#remove_items').removeClass('displaynone');
		        	}else {
						$('#remove_items').addClass('displaynone');
		        	}
		        }
		   	});
		}else if(inv_type == '2' || inv_type == '5') {
			$('#remove_items').removeClass('displaynone');
		}else {
			$('#remove_items').addClass('displaynone');
		}
	}

</script>