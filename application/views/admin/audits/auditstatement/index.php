<?php

//echo "hi";die;

$customauditstatus = [

	'2' => 'Pending',

	'3' => 'Refix Required',

	'1' => 'Audit Complete',

	'4' => 'Audit Complete (Refix incomplete)',

	'5' => 'On Hold',

	'6'	=>	'Pending (Submitted)',
	'7'	=>	'Pending (Scheduled)', /* New Audit Status*/

];

?>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Manage Allocated Audits</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Manage Allocated Audits</li>

			</ol>

		</div>

	</div>

</div>

<?php echo $notification; ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">



				<form class="mt-4 form" action="" method="post" id="filter">



					<h5 class="card-title">COC Range</h5>

					<div class="row">

						<div class="col-md-6">

							<div class="form-group">

								<label>Start CoC Range</label>

								<input type="text" class="form-control" id="start_coc_range" name="start_coc_range" value="">

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>End CoC Range</label>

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

					

					<h5 class="card-title">Audit Status</h5>	

					<div class="row">

						<?php foreach($customauditstatus as $key => $value){ ?>

							<div class="col-md-6">

								<div class="form-group">

									<div class="col-md-12">

										<div class="custom-control custom-checkbox">

											<input type="checkbox" class="custom-control-input auditstatus" name="auditstatus[]" value="<?php echo $key; ?>" id="<?php echo $key.'-'.$value; ?>">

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

							<button type="button" name="submit" value="submit" class="btn btn-primary search">Apply Filter</button>

						</div>

					</div>

				</form>

				

				<div class="table-responsive m-t-40 displaynone tablesection">

					<table class="table table-bordered table-striped datatables fullwidth">

						<thead>

							<tr>

								<th>COC Number</th>

								<th>Status</th>

								<th>Auditor</th>

								<th>Auditor Phone (Mobile)</th>

								<th>Allocated Assigned Date</th>

								<th>Refix Due Date</th>

								<th>Refix Complete Date</th>

								<th>Action</th>

							</tr>							

						</thead>

					</table>

				</div>



			</div>

		</div>

	</div>

</div>



<div id="cancelcocmodal" class="modal fade" role="dialog">

	<div class="modal-dialog modal-lg">

		<div class="modal-content">

			<div class="modal-body">

				<form action="" method="post" class="cancelcocform">

					<div class="row">						

						<div class="col-md-12 text-center">

							<label class="checkbox-inline">

								<input type="checkbox" name="cancelcoc" id="cancelcoc_checkbox">

								Cancel COC

							</label>

						</div>

						  <div class="col-md-12 cancelreasonwrapper d-none">
    <!-- <label>Cancel Reason</label> -->
    <select name="cancel_reason_id" id="cancel_reason_id" class="form-control">
        <option value="">Select Cancel Reason</option>
        <?php foreach ($cancelReasons as $r) { ?>
            <option value="<?= $r['id'] ?>"><?= $r['reason'] ?></option>
        <?php } ?>
    </select>
</div>

						<div class="col-md-12 text-center">

							<input type="hidden" name="coc_id" id="coc_id">

							<input type="hidden" name="audit_id" id="audit_id">

							<input type="hidden" name="plumber_id" id="plumber_id">

							<button type="submit" name="cancelcocsubmit" class="btn btn-success cancelcocsubmit">Confirm</button>

							<button type="button" class="btn btn-success" data-dismiss="modal">Close</button>

						</div>

					</div>

				</form>

			</div>

		</div>

	</div>

</div>



<script>

	$(function(){



		datepicker('#start_date_range');

		/*** Start - 19/07/2022 ***/
		//datepicker('#end_date_range');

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

			$('.tablesection').removeClass('displaynone');

			datatable(1);

		});

		$('.reset').on('click',function(){

			$('.tablesection').addClass('displaynone');

			var _form = $('.form');

			_form.find('input[type="text"], input[type="number"]').val('');

			_form.find('input[type="checkbox"]').prop('checked', false);

			location.reload();



		});

		

		validation(
    '.cancelcocform',
    {
        cancelcoc : {
            required: true
        },
        cancel_reason_id : {
            required: function () {
                return $('#cancelcoc_checkbox').is(':checked');
            }
        }
    },
    {
        cancelcoc : {
            required : "Please check Cancel COC."
        },
        cancel_reason_id : {
            required : "Please select a cancel reason."
        }
    },
    {
        ignore : []
    }
);

		/*var options = {

			url 	: 	'<?php //echo base_url()."admin/audits/auditstatement/index/DTAuditStatement"; ?>',

			data 	: 	{ page : 'adminauditorstatement' },

			columns : 	[

							{ "data": "cocno" },

							{ "data": "status" },

							{ "data": "auditorname" },

							{ "data": "auditormobile" },

							{ "data": "auditordate" },

							{ "data": "refixdate" },

							{ "data": "refixcompletedate" },

							{ "data": "action" }

						],

			target	:	[7],

			sort	:	'0'

		};

		

		ajaxdatatables('.datatables', options);*/

	});

	

	$(document).on('click', '#cancelcoc', function(){

		$('#coc_id').val($(this).attr('data-id'));

		$('#audit_id').val($(this).attr('data-auditid'));

		$('#plumber_id').val($(this).attr('data-plumberid'));

		$('#cancelcocmodal').modal('show');

	})


     $(document).on('change', '#cancelcoc_checkbox', function () {

    if ($(this).is(':checked')) {
        $('.cancelreasonwrapper').removeClass('d-none');
    } else {
        $('.cancelreasonwrapper').addClass('d-none');
        $('#cancel_reason_id').val('');
    }

})


function datatable(destroy=0){

	var options = {

			url 	: 	'<?php echo base_url()."admin/audits/auditstatement/index/DTAuditStatement"; ?>',

			data 	: 	{ 	page 			: 'adminauditorstatement',

							startrange 		: $('#start_coc_range').val(),

							endrange 		: $('#end_coc_range').val(),

							startdate 		: $('#start_date_range').val(),

							enddate 		: $('#end_date_range').val(),

							audit_status 	: $('.auditstatus:checked').map(function(){return $(this).val();}).get(),

						},

			destroy :   destroy, 

			columns : 	[

							{ "data": "cocno" },

							{ "data": "status" },

							{ "data": "auditorname" },

							{ "data": "auditormobile" },

							{ "data": "auditordate" },

							{ "data": "refixdate" },

							{ "data": "refixcompletedate" },

							{ "data": "action" }

						],

			target	:	[7],

			sort	:	'0'

		};

		

		ajaxdatatables('.datatables', options);

}

</script>

