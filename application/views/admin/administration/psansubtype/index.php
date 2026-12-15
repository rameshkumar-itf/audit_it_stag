<?php
if (isset($result) && $result) {
	$id 		= $result['id'];
	$itid 		= (set_value('installationtype_id')) ? set_value('installationtype_id') : $result['installationtype_id'];
	$name 		= (set_value('name')) ? set_value('name') : $result['name'];
	$status 	= (set_value('status')) ? set_value('status') : $result['status'];
	$heading 	= 'Update';
} else {
	$id 		= '';
	$itid 		= set_value('installationtype_id');
	$name 		= set_value('name');
	$status 	= set_value('status');
	$heading 	= 'Add';
}
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">PSAN Sub Types</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">PSAN Sub Types</li>
			</ol>
		</div>
	</div>
</div>

<?php echo $notification; ?>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<?php if ($checkpermission) { ?>
					<form class="mt-4 form" action="" method="post">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="installationtype_id">PSAN Installation Type *</label>
									<?php echo form_dropdown('installationtype_id', $installationtypelist, $itid, ['id' => 'installationtype_id', 'class' => 'form-control']); ?>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="name">PSAN Sub Type *</label>
									<input type="text" class="form-control" id="name" name="name" maxlength="100" placeholder="Enter PSAN Sub Type *" value="<?php echo html_escape($name); ?>">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">
									<input type="checkbox" class="custom-control-input" name="status" id="status" <?php if ($status == '1' || $status == '') echo 'checked'; ?> value="1">
									<label class="custom-control-label" for="status">Active</label>
								</div>
							</div>
							<div class="col-md-6 text-right">
								<input type="hidden" id="DBId" name="id" value="<?php echo $id; ?>">
								<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?> PSAN Sub Type</button>
							</div>
						</div>
					</form>
				<?php } ?>

				<div class="table-responsive m-t-40">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>PSAN Installation Type</th>
								<th>PSAN Sub Type</th>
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
	$(function() {
		ajaxdatatables('.datatables', {
			url 	: '<?php echo base_url() . "admin/administration/psansubtype/index/DTPsanSubtype"; ?>',
			columns : [
				{ "data": "installationtypename" },
				{ "data": "name" },
				{ "data": "status" },
				{ "data": "action" }
			],
			target 	: [3],
			sort 	: '0'
		});

		validation(
			'.form',
			{
				installationtype_id : {
					required : true
				},
				name : {
					required : true,
					remote : {
						url 	: "<?php echo base_url() . 'admin/administration/psansubtype/index/validation'; ?>",
						type 	: "post",
						async 	: false,
						data 	: {
							name 				: function() { return $("#name").val(); },
							id 					: function() { return $("#DBId").val(); },
							installationtype_id : function() { return $("#installationtype_id").val(); }
						}
					}
				}
			},
			{
				installationtype_id : {
					required : "PSAN Installation Type field is required."
				},
				name : {
					required : "PSAN Sub Type field is required.",
					remote 	 : "PSAN Sub Type Already Exists."
				}
			}
		);

		// The same name is allowed under another installation type: check it again when the type changes
		$('#installationtype_id').on('change', function() {
			if ($('#name').val() != '') {
				$('#name').removeData('previousValue');
				$('.form').validate().element('#name');
			}
		});
	});

	// Delete
	$(document).on('click', '.delete', function() {
		var action = '<?php echo base_url() . 'admin/administration/psansubtype/index'; ?>';
		var data = '\
			<input type="hidden" value="' + $(this).attr('data-id') + '" name="id">\
			<input type="hidden" value="2" name="status">\
		';

		sweetalert(action, data);
	});
</script>
