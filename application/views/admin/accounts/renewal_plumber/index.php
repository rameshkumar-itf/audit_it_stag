<?php

$custominvoicestatus = ['1' => 'Paid', '0' => 'Unpaid'];

?>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Renewal Plumber Registration Invoices</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Renewal Plumber Registration Invoices</li>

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
					<h5 class="card-title">Invoice ID Range</h5>
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="start_invoice_range">Start Invoice ID Range</label>
								<input type="text" autocomplete="off" class="form-control" id="start_invoice_range" name="start_invoice_range" value="">
							</div>
						</div>
						<div class="col-md-6">						
							<div class="form-group">
								<label for="end_invoice_range">End Invoice ID Range</label>
								<input type="text" autocomplete="off" class="form-control" id="end_invoice_range" name="end_invoice_range"  value="">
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

								<th>Pro-Forma/Invoice Number</th>

								<th>Date</th>

								<th>Plumber Name and Surname</th>

								<th>Plumber Reg Number </th>

								<th>Invoice Description </th>

								<th>Total Invoice Value</th>

								<th>Payment Status</th>

								<th>Payment Date</th>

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



<div id="paymentmodal" class="modal fade" role="dialog">

	<div class="modal-dialog">

		<div class="modal-content" style="text-align: center;">			

			<div class="modal-header">

				<h4 class="modal-title add-title">Update the payment date</h4>

				<button type="button" class="close" data-dismiss="modal">&times;</button>

			</div>

			<div class="modal-body">

				<form class="paymentform" method="post" onsubmit="confirmBtn.disabled = true; return true;">

					<div class="row">

						<div class="col-md-12">

							<div class="form-group">

								<input type="text" autocomplete="off" placeholder="Payment Date" class="form-control datepicker" name="payment_date" id="payment_date" data-date="datepicker" required>

								<input type="hidden" name="editid" id="payment_id">

								<input type="hidden" name="user_id" id="payment_user_id">

								<input type="button" class="btn btn-primary" name="confirmBtn" id="confirmBtn" value="Confirm">

							</div>											

						</div>

					</div>

				</form>														

			</div>			

		</div>

	</div>

</div>



<script>
	$(function(){
		//datatable(1);

		datepicker(".datepicker",["enddate"]);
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

		$(document).on('click', '#paymentbtn', function() {
			$('#payment_id').val($(this).attr('data-payment_id'));
			$('#payment_user_id').val($(this).attr('data-payment_user_id'));
			$('#paymentmodal').modal('show');
		});

		$(document).on('click', '#confirmBtn', function(){

			var _form = $(this).parents('.paymentform');
			var invoice = _form.find('#payment_id').val();
			var user_id = _form.find('#payment_user_id').val();
			var payment_date = _form.find('#payment_date').val();

			if(payment_date!='')
			{
				$.ajax({
	                data: {user_id:user_id,payment_date:payment_date,editid:invoice,type:'ajax'},
	                type: 'POST',
	                url: '<?php echo base_url()."admin/accounts/renewal_plumber/Index/index"; ?>',            
	                beforeSend:function(){
	                	console.log('ji');
	                	$('.error_class_1').remove();
	                	_form.find('input').prop('disabled',true)
	                	_form.find('input[type="button"]').val('Loading...');
	                },
	                success:function(data)
	                { 
	                    if(data==1){  
	                    	$('.error_class_1').remove();
	                    	_form.find('input').prop('disabled',false);
	                    	_form.find('input').val(" ");
	                		_form.find('input[type="button"]').val('Confirm');
	                    	$('#paymentmodal').modal('hide');    
	                    	$('tr#'+invoice).find('td:nth-child(8)').text(payment_date);	
							// location.reload();														
	                    }
						else{
							_form.append('<p class="error_class_1">Try Later.</p>')
							return false;
						}
	                }
	            });
			}
			else
			{
				_form.append('<p class="error_class_1">Please enter Internal Inv Number.</p>')
			}
		});

		$(document).on('click', '.form input[type="button"]', function(){

			$('.error_class_1').remove();
			var _form = $(this).parents('.form');
			var invoice = _form.attr('data-inv');
			var internal_inv = $('#form_'+invoice).find('input[name="internal_inv"]').val();
			var user_id = $('#form_'+invoice).find('input[name="user_id"]').val();
				
			if(internal_inv!='')
			{
				$.ajax({
	                data: {internal_inv:internal_inv,editid:invoice,user_id:user_id,type:'renewal'},
	                type: 'POST',
	                url: '<?php echo base_url()."ajax/index/ajaxinvoiceupdate"; ?>',            
	                beforeSend:function(){
	                	$('.error_class_1').remove();
	                	$('#form_'+invoice).find('input').prop('disabled',true)
	                	$('#form_'+invoice).find('input[type="button"]').val('Loading...');
	                },
	                success:function(data)
	                { 
	                    if(data==1){                    	
	                    	$('#form_'+invoice).after(internal_inv);
							$('#form_'+invoice).remove();
							$('.error_class_1').remove();
	                    }
						else{
							$('#form_'+invoice).append('<p class="error_class_1">Try Later.</p>')
							return false;
						}
	                }
	            });
			}
			else
			{
				$('#form_'+invoice).append('<p class="error_class_1">Please enter Internal Inv Number.</p>')
			}
		});

		$(document).on('click', '.removeinvoices', function(){

			var inv_id = $(this).data('inv_id');
			var user_id = $(this).data('user_id');

			if(inv_id!='')
			{
				Swal.fire({
					title: 'Are you sure?',
					text: "you would like to remove invoice #"+inv_id+ "? This action cannot be undone",
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Yes',
					cancelButtonText:'No'
				}).then((result) => {
					if (result.value) {						
						$.ajax({
		                    url: '<?php echo base_url()."ajax/Index/ajaxinvoiceremove"; ?>',
		                    type: 'post',
		                    data: {inv_id: inv_id,user_id:user_id},
		                    beforeSend: function() 
		                    { 
		                       sweetalertautoclose('Processing...','',2000);
		                    },
		                    success: function(response){
		                        if(response){
		                        	sweetalertautoclose('Invoice removed successfully.');
		                        	$('.datatables').DataTable().ajax.reload();
		                        }
		                   }
		                });
					}
				})
            } 
		});
	});

	function datatable(destroy=0){
		var options = {

			url 	: '<?php echo base_url()."admin/accounts/renewal_plumber/Index/DTAccounts"; ?>',
			data    :   { 
						page 					: 'renewalaccounts',
						customsearch 			: 'listsearch1',
						start_date_range 		: $('#start_date_range').val(),
						end_date_range 			: $('#end_date_range').val(),
						reg_no		 			: $('#reg_no').val(),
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
				{ "data": "status" },
				{ "data": "payment_date" },
				{ "data": "internal_inv" },
				{ "data": "action" }
			],	
			target : [9],
			sort : '0',
			rowid: 'inv_id'		
		};	
		ajaxdatatables('.datatables', options);
	}
</script>

