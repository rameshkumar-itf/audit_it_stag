<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Company</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Company Register List</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>PIRB Company ID</th>
								<th>Email Address</th>								
								<th>Mail Status</th>	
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
		
		var options = {
			url 	: 	'<?php echo base_url()."admin/company/index/DTcompanynonsubmitted"; ?>',
			columns : 	[
							{ "data": "id" },
							{ "data": "email" },
							{ "data": "mail_status" },
							{ "data": "created_at" },	
							{ "data": "action" }
						],
			target 	: [4],
			sort 	: '0',
			order 	: [['0', 'desc']]
		};
		
		ajaxdatatables('.datatables', options);
	});

	$(document).on('click', '.deletecompany', function(){
		var company_id = $(this).data('id');	

		var url = '<?php echo base_url() . 'admin/company/index/delete_company'; ?>';
			$('<form method="post" action="' + url + '"><input type="hidden" name="company_id" value="' + company_id + '"></form>').appendTo('body').submit();		
	})

	$(document).on('click', '.verifymail_status', function(){
		var company_id = $(this).data('id');

		var url = '<?php echo base_url() . 'admin/company/index/verifymail_status'; ?>';
			$('<form method="post" action="' + url + '"><input type="hidden" name="company_id" value="' + company_id + '"></form>').appendTo('body').submit();	
	})
	
</script>
