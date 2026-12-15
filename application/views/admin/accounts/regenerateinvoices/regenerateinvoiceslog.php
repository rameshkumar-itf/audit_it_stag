<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Regenerate Invoices Log</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Regenerate Invoices Log</li>
			</ol>
		</div>
	</div>
</div>

<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div id="active" class="table-responsive m-t-40">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>Admin Name</th>
								<th>Date</th>
								<th>Invoice Number</th>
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
			url 	: '<?php echo base_url() . "admin/accounts/regenerateinvoices/Index/DTLogs"; ?>',
			columns : 	[
			{ "data": "name" },
			{ "data": "created_at" },
			{ "data": "invoice_id" },
			],
			// target : [8],
			sort : '0'

		};

		ajaxdatatables('.datatables', options);
	});
</script>
