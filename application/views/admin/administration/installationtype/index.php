<?php
if(isset($result) && $result){

	$id 			= $result['id'];
	$name 			= (set_value('name')) ? set_value('name') : $result['name'];
	$status 		= (set_value('status')) ? set_value('status') : $result['status'];
	$listing_type	= $result['listing_type'];

	$heading		= 'Update';
}else{
	$id 			= '';
	$name			= set_value('name');
	$status			= set_value('status');
	$listing_type	= set_value('listing_type', '1');

	$heading		= 'Add';
}
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Installation Type</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Installation Type</li>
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
						<label for="name">Installation Type *</label>
						<textarea class="form-control" id="name" name="name" placeholder="Enter Installation Type *"><?php echo $name; ?></textarea>
					</div>
					<?php /* 18-11-2026: Non Compliance or PSAN. Set when created: its sub types and listings depend on it */ ?>
					<div class="form-group">
						<label for="listing_type">Type *</label>
						<?php echo form_dropdown('listing_type', $this->config->item('installationlistingtype'), $listing_type, ['id' => 'listing_type', 'class' => 'form-control'] + (($id != '') ? ['disabled' => 'disabled'] : [])); ?>
						<?php if($id != ''){ ?><small class="form-text text-muted">The Type cannot be changed after the installation type is created.</small><?php } ?>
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
							<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?> Installtion Type</button>
						</div>
					</div>
				</form>
				<?php } ?>
				<div class="table-responsive mt_20">
					<table class="table table-bordered table-striped datatables fullwidth text_left">
						<thead>
							<tr>
								<th>Installation Type</th>
								<th>Type</th>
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
		
		var options = {
			url 	: 	'<?php echo base_url()."admin/administration/installationtype/DTInstallationType"; ?>',
			columns : 	[
			{ "data": "name" },
			{ "data": "listing_type" },
			{ "data": "status" },
			{ "data": "action" }
			],
			target	:	[1, 3],
			sort	:	'0'
		};
		
		ajaxdatatables('.datatables', options);
		
		validation(
			'.form',
			{
				name : {
					required	: true,
					remote		: 	{
							url	: "<?php echo base_url().'admin/administration/installationtype/InstallationTypeValidation'; ?>",
							type: "post",
							async: false,
							data: {
								name: function() {
									return $( "#name" ).val();
								},
								id: function() {
									return $( "#id" ).val();
								},
								listing_type: function() {
									return $( "#listing_type" ).val();
								}
							}

						}
				}
			},
			{
				name 	: {
					required	: "Installation Type field is required.",
					remote		: "Installation Type Already Exists."
				}
			},[],'1'
			);
	});
	
	// The same name is allowed once per Type: check the name again when the Type changes
	$('#listing_type').on('change', function(){
		if($('#name').val() != ''){
			$('#name').removeData('previousValue');
			$('.form').validate().element('#name');
		}
	});

	// Delete

	$(document).on('click', '.delete', function(){
		var action 	= 	'<?php echo base_url().'admin/administration/installationtype'; ?>';
		var data	= 	'\
		<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
		<input type="hidden" value="2" name="status">\
		';

		sweetalert(action, data);
	})
</script>
