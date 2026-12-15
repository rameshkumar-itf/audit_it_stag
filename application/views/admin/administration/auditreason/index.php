<?php
if(isset($result) && $result){

	$id 			= $result['id'];
	$reason 			= (set_value('reason')) ? set_value('reason') : $result['reason'];
	$status 		= (set_value('status')) ? set_value('status') : $result['status'];
	
	$heading		= 'Update';
}else{
	$id 			= '';
	$reason			= set_value('reason');
	$status			= set_value('status');

	$heading		= 'Add';
}
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Audit Reason</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Audit Reason</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<?php if($checkpermission){ ?>
				<form class="mt-4 form" action="" method="post">
					<div class="form-group">
						<label for="reason">Audit reason *</label>
						<textarea class="form-control" id="reason" name="reason" placeholder="Enter Audit reason *"><?php echo $reason; ?></textarea>
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">
								<input type="checkbox" class="custom-control-input" name="status" id="status" <?php if($status=='1') echo 'checked'; if($status=='') echo 'checked'; ?> value="1">
								<label class="custom-control-label" for="status">Active</label>
							</div>
						</div>
						<div class="col-md-6 text-right">
							<input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
							<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?> Audit reason</button>
						</div>
					</div>
				</form>
				<?php } ?>
				<div class="table-responsive mt_20">
					<table class="table table-bordered table-striped datatables fullwidth text_left">
						<thead>
							<tr>
								<th>Audit Reason</th>
								<th>Status</th>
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
		
		var options = {//db affect
			url 	: 	'<?php echo base_url()."admin/administration/audit_reason/DTAuditorreason"; ?>',
			columns : 	[
			{ "data": "reason" },
			{ "data": "status" },
			{ "data": "action" }
			],
			target	:	[2],
			sort	:	'0'
		};
		
		ajaxdatatables('.datatables', options);
		
		validation(
			'.form',
			{
				reason : {
					required	: true,
					remote		: 	{
							url	: "<?php echo base_url().'admin/administration/audit_reason/AuditprocessValidation'; ?>",
							type: "post",
							async: false,
							data: {
								reason: function() {
									return $( "#reason" ).val();
								},
								id: function() {
									return $( "#id" ).val();
								}
							}

						}
				}
			},
			{
				reason 	: {
					required	: "Audit reason field is required.",
					remote		: "Audit reason Already Exists."
				}
			},[],'1'
			);
	});
	
	// Delete
	
	$(document).on('click', '.delete', function(){
		var action 	= 	'<?php echo base_url().'admin/administration/audit_reason'; ?>';
		var data	= 	'\
		<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
		<input type="hidden" value="2" name="status">\
		';

		sweetalert(action, data);
	})
</script>
