<?php

 //echo print_r($plumberstatus);die;

//echo print_r($usersplumber);die;?>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Plumber Register</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Plumber Register</li>

			</ol>

			
			<?php if (isset($checkpermission) && $checkpermission) { ?>
				<a href="<?php echo base_url('admin/plumber/index/manual_registration'); ?>" class="btn btn-info ml-3"><i class="fa fa-user-plus mr-1"></i> Manually Register Plumber</a>
			<?php } ?>

		</div>

	</div>

</div>

<?php echo $notification; ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body noscrollx hide_scroll">

				

				<div class="table table_container m-t-40">

					<table class="table table-bordered table-striped datatables fullwidth table_innercontainer resize_table">

						<thead>

							<tr><th class="table_unset_width">#</th>

								<th class="table_unset_width">Name</th>

								<th class="table_unset_width">Surname</th>

								<th class="table_unset_width">Designation</th>

								<th class="table_unset_width">Email Address</th>

								<th class="table_unset_width">Amount of days Pending</th>

								<th class="table_unset_width">Payment Received</th>

								<th class="table_unset_width">Qualification Verified</th>

								<th class="table_unset_width">Declaration Signed</th>

								<th class="table_unset_width">Status</th>

								<th class="table_unset_width">Action</th>								

								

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

		datepicker('.dob');

		datatable();

	});

	

	$('.search').on('click',function(){		

		datatable(1);

	});

	

	function datatable(destroy=0){

	var options = {
		url: '<?php echo base_url()."admin/plumber/index/DTPendingPlumber"; ?>',

		data: { 
			page: 'adminplumberpendinglist', 
			customsearch: 'listsearch1', 
			search_reg_no: $('#reg_no').val(), 
			search_plumberstatus: $('#plumberstatus').val(), 
			search_idcard: $('#idcard').val(), 
			search_mobile_phone: $('#mobile_phone').val(), 
			search_dob: $('#dob').val(), 
			search_company_details: $('#company_details').val()
		},  			

		destroy: destroy, 
		order: [[5, 'asc']],

		columns: [ 
			{ 
				"data": null, 
				"render": function (data, type, row, meta) {
					return meta.row + meta.settings._iDisplayStart + 1;
				},
				"orderable": false 
			},
			{ "data": "name" },
			{ "data": "surname" },
			{ "data": "designation" },
			{ "data": "email" },
			{ "data": "pendingdays" },
			{ "data": "payment" },
			{ "data": "qualification" },
			{ "data": "declaration" },
			{ "data": "status" },
			{ "data": "action" }
		],


		columnDefs: [
			{
				targets: 5,
				type: 'num'
			}
		],

		target: [10],
		sort: '0',

		initcomplete: function() {
			var tableWidth = $('table').width();
			var screenWidth = $(window).width();
			if ((tableWidth > 1190) || (screenWidth < 1550))
				$('.table_innercontainer').addClass('table-responsive');
			else
				$('.table_innercontainer').removeClass('table-responsive');
		}
	};

	ajaxdatatables('.datatables', options);
}

	

	// Delete

	

	$(document).on('click', '.delete', function(){

		var action 	= 	'<?php echo base_url().'admin/plumber/index'; ?>';

		var data	= 	'\
							<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
							<input type="hidden" value="2" name="status">\
						';

						

		sweetalert(action, data);

	})

	// Dynamic table width function

	$(window).resize( function() {

      $(".resize_table").DataTable().columns.adjust().draw();

  	});

</script>

