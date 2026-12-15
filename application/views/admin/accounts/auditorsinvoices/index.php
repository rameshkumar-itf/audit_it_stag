<?php

//echo "hi";die;

$custominvoicestatus = ['1' => 'Paid', '0' => 'Unpaid'];

$role = $userdetails['type'];/* 13/03/2023 */

?>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Auditors Invoices</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Auditors Invoices</li>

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

								<th>Auditor</th>

								<th>Invoice Description</th>

								<th>Total Invoice Value</th>

								<th>Payment Status</th>

								<th>Auditors Invoice Numbers</th>	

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

	var userRole = '<?php echo $role; ?>';/* 13/03/2023 */

	$(function(){



		datepicker('#start_date_range');

		//datepicker('#end_date_range');

		
		/*** Start - 16/07/2022 ***/
		/*$('#start_date_range').change(function(){

           datepicker('#end_date_range',['currentdate'],$(this).val());

           $('#start_date_range').attr('disabled', 'disabled');



		});*/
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

			_form.find('input[type="text"], input[type="number"]').val('');

			_form.find('input[type="checkbox"]').prop('checked', false);

			location.reload();



		});

		

		/*var options = {

			url 	: '<?php echo base_url()."admin/accounts/auditorsinvoices/Index/DTAccounts"; ?>',

			columns : 	[

				{ "data": "inv_id" },

				{ "data": "created_at" },

				{ "data": "name" },

				{ "data": "description" },

				{ "data": "total_cost" },

				{ "data": "status" },

				{ "data": "internal_inv" },

				{ "data": "action" }				

			],

			target : [7],

			sort : '0',

			order : [[5, 'asc']]

			

		};

		

		ajaxdatatables('.datatables', options);*/

		

	

	});

	

	$(document).on('click', '.form input[type="button"]', function(){

		$('.error_class_1').remove();

		

		var _form = $(this).parents('.form');
		var invoice = _form.attr('data-inv');

		/* 13/03/2023 */
		if(userRole != '5')
		{	
			/* 12/05/2023 */		
			//if(userRole == '1')
				updateinvoice(invoice);
			/*else
				_form.submit();*/
		}
		else
		{

			if(_form.find('input[name="internal_inv"]').val()==''){

				_form.append('<p class="error_class_1">Internal Inv Number field is required.</p>')

				return false;

			}else{

				ajax('<?php echo base_url()."ajax/index/ajaxauditorinvoicevalidation"; ?>', {'internalinv' : _form.find('input[name="internal_inv"]').val()}, '', { 

					success:function(data){

						if(data=='0'){

							_form.append('<p class="error_class_1">Internal Inv Number already exists.</p>')

							return false;

						}else{

							_form.submit();

						}

					}

				})

			}
		}
		

	})

	/* 12/05/2023 */
	function updateinvoice(invoice)
	{
		var internal_inv = $('#form_'+invoice).find('input[name="internal_inv"]').val();		
		$.ajax({
                data: {internal_inv:internal_inv,editid:invoice,type:'audit'},
                type: 'POST',
                url: '<?php echo base_url()."ajax/index/ajaxinvoiceupdate"; ?>',            
                beforeSend:function(){
                	$('#form_'+invoice).find('input').prop('disabled',true)
                	$('#form_'+invoice).find('input[type="button"]').val('Loading...');
                },
                success:function(data)
                { 
                    if(data==1){                    	
                    	$('#form_'+invoice).after(internal_inv);
						$('#form_'+invoice).remove();
                    }
					else{
						$('#form_'+invoice).append('<p class="error_class_1">Try Later.</p>');
						return false;
					}
                }
            });
	}

	/**/

	function datatable(destroy=0){

		var options = {

		url 	: '<?php echo base_url()."admin/accounts/auditorsinvoices/Index/DTAccounts"; ?>',

		data    :   { 

						page 					: 'auditaccounts',

						customsearch 			: 'listsearch1',

						start_coc_range 		: $('#start_coc_range').val(),

						end_coc_range 			: $('#end_coc_range').val(),

						start_date_range 		: $('#start_date_range').val(),

						end_date_range 			: $('#end_date_range').val(),
						start_invoice_range		: $('#start_invoice_range').val(),
						end_invoice_range		: $('#end_invoice_range').val(),

						invstatus 				: $('.invoicestatus:checked').map(function(){return $(this).val();}).get(),
						user_role				: userRole/* 13/03/2023 */

					},  

		destroy :   destroy, 

		columns : 	[

		{ "data": "inv_id" },

				{ "data": "created_at" },

				{ "data": "name" },

				{ "data": "description" },

				{ "data": "total_cost" },

				{ "data": "status" },

				{ "data": "internal_inv" },

				{ "data": "action" }

		

		],

		target : [7],

		sort : '0',

		order : [[1, 'desc']]

		

	};

		

		ajaxdatatables('.datatables', options);

	}

	

	

</script>

