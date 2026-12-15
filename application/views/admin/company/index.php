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
								<th>Company Name</th>
								<th>Email Address</th><!-- 24/10/2023 -->
								<th>Status</th>
								<th>Number of Employed Licensed and Master Plumbers</th>
								<th>Number of Employed Learner,Technical Assistants,Technical Operators and Registered Plumbers</th>
								<th>COC Compliance</th>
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
			url 	: 	'<?php echo base_url()."admin/company/index/DTcompanylist"; ?>',
			columns : 	[
							{ "data": "id" },
							{ "data": "company" },
							{ "data": "email" },/* 24/10/2023 */
							{ "data": "status" },
							{ "data": "lmcount" },
							{ "data": "lttqcount" },
							{ "data": "compliance" },
							{ "data": "action" }
						],
			target 	: [6],/* 24/10/2023 */
			sort 	: '0',
			order 	: [['3', 'desc']]/* 24/10/2023 */
		};
		
		ajaxdatatables('.datatables', options);
	});
</script>
