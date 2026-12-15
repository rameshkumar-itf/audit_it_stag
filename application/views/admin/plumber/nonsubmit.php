<?php
 //echo print_r($result);die;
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
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				
				<div class="table-responsive m-t-40">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>								
								
								<th>#</th>		
								<th>Email Address</th>
								<th>Mobile Number</th>
								<th>User Name</th>
								<th>User Surname</th>
								<th>Mail Status</th>
								<th>Form Status</th>
								<th>Created Date</th>
								<th>Action</th>	
								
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
			url 	: 	'<?php echo base_url()."admin/plumber/index/DTnonsubmit"; ?>',
			data    :   { page : 'adminplumbernonsubmitlist', customsearch : 'listsearch1', search_reg_no:$('#reg_no').val(), search_plumberstatus:$('#plumberstatus').val(), search_idcard:$('#idcard').val(), search_mobile_phone:$('#mobile_phone').val(), search_dob:$('#dob').val(), search_company_details:$('#company_details').val()},  			
			destroy :   destroy,  			
			columns : 	[
							{ 
                "data": null, 
                "render": function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1; // Generates Entry Number
                },
                "orderable": false // Prevent sorting on this column
            },
							{ "data": "email" },
							{ "data": "mobile" },
							{ "data": "name" },
							{ "data": "surname" },	
							{ "data": "mailstatus" },
							{ "data": "formstatus" },
							{ "data": "created_at" },							
							{ "data": "action" }
						],
			target	:	[8],
			sort	:	'0'
		};
		
		ajaxdatatables('.datatables', options);
	}
	
	// Delete
	
	$(document).on('click', '.delete', function(){
		var action 	= 	'<?php echo base_url().'admin/plumber/index/nonsubmit'; ?>';
		var data	= 	'\
							<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
							<input type="hidden" value="2" name="status">\
						';
						
		sweetalert(action, data);
	})

	$(document).on('click', '.mailstatus', function(){
		var action 	= 	'<?php echo base_url().'admin/plumber/index/nonsubmit'; ?>';
		var data	= 	'\
							<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
							<input type="hidden" value="1" name="mailstatus">\
						';
						
		sweetalert(action, data);
	})
</script>
