<?php
if (isset($result) && $result) {
	$id               = $result['id'];	 	
	$installationtype = isset($result['installationtype']) ? $result['installationtype'] : set_value('installationtype');	
	$subtype          = isset($result['subtype']) ? $result['subtype'] : set_value('subtype');	
	$observation	  = isset($result['observation']) ? $result['observation'] : set_value('observation');
	
	$details          = isset($result['details']) ? $result['details'] : set_value('details');	
	$action           = isset($result['action']) ? $result['action'] : set_value('action');	
	$reference        = isset($result['reference']) ? $result['reference'] : set_value('reference');	
	$status           = isset($result['status']) ? $result['status'] : set_value('status');	
	$risk_type_classification = isset($result['risk_type_classification']) ? $result['risk_type_classification'] : set_value('risk_type_classification');
	$risk_severity = isset($result['risk_severity']) ? $result['risk_severity'] : set_value('risk_severity');
	$heading          = 'Update';
} else {
	$id               = '';	
	$installationtype = set_value('installationtype');
	$subtype          = set_value('subtype');
	$observation	  = set_value('observation');
	$details          = set_value('details');
	$action           = set_value('action');
	$reference        = set_value('reference');
	$status           = set_value('status', '1');
	$risk_type_classification = set_value('risk_type_classification');
	$risk_severity = set_value('risk_severity');
	$heading          = 'Add';
}
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">PSAN Listings</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">PSAN Listings</li>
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

									<label for="installationtype">Installation Type</label>

									<?php echo form_dropdown('installationtype', $installationtypelist, $installationtype, ['id' => 'installationtype', 'class' => 'form-control']); ?>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group"> 

									<label for="subtype">Sub Type</label>

									<?php echo form_dropdown('subtype', [], $subtype, ['id' => 'subtype', 'class' => 'form-control']); ?>

								</div>

							</div>								

							<?php /* 18-11-2026: observation = What was observed, details = Why it matters */ ?>
							<div class="col-md-12">
								<div class="form-group">
									<label for="observation">What was observed *</label>
									<textarea class="form-control" id="observation" name="observation" rows="3" placeholder="Enter what was observed"><?php echo html_escape($observation); ?></textarea>
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="details">Why it matters *</label>
									<textarea class="form-control" id="details" name="details" placeholder="Enter why it matters"><?php echo html_escape($details); ?></textarea>						
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="action">Recommended action *</label>
									<textarea class="form-control" id="action" name="action" placeholder="Enter recommended action"><?php echo html_escape($action); ?></textarea>						
								</div>
							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Risk Type Classification</label>

									<select class="form-control" name="risk_type_classification">

										<option value="">Select</option>

										<?php
											foreach ($risktype_classification as $key => $value) {
										?>

											<option
												value="<?php echo $key; ?>"
												<?php echo ($risk_type_classification == $key) ? 'selected' : ''; ?>>

												<?php echo $value; ?>

											</option>
										<?php } ?>

									</select>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Risk Severity</label>

									<select class="form-control" name="risk_severity">
										<option value="">Select</option>
										<?php
										foreach ($riskseverity as $key => $value) {

										?>

											<option
												value="<?php echo $key; ?>"
												<?php echo ($risk_severity == $key) ? 'selected' : ''; ?>>

												<?php echo $value; ?>

											</option>

										<?php } ?>

									</select>

								</div>

							</div>

							<div class="col-md-12">
								<div class="form-group">
									<label for="reference">SANS/Regulation/Bylaw Reference *</label>
									<input type="text" class="form-control" id="reference" name="reference" placeholder="Enter SANS/Regulation/Bylaw Reference" value="<?php echo html_escape($reference); ?>">
								</div>
							</div>
							<div class="col-md-6">
								<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">
									<input type="checkbox" class="custom-control-input" <?php echo ($status == '1') ? 'checked="checked"' : ''; ?> value="1" name="status" id="psanstatus">
									<label class="custom-control-label" for="psanstatus">Active</label>
								</div>
							</div>
							<div class="col-md-6 text-right">
								<input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
								<!-- <?php if ($id != '') { ?>
									<a href="<?php echo base_url() . 'admin/administration/psanlisting/index'; ?>" class="btn btn-secondary mr-2">Cancel</a>
								<?php } ?> -->
								<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?></button>
							</div>
						</div>
					</form>
				<?php } ?>

				<div class="table-responsive m-t-40">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>PSAN Listing Number</th>
								<th>Installation Type</th>
								<th>Sub Type</th>
								<th>What was observed</th>
								<th>Why it matters</th>
								<th>Active</th>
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
		/* 18-11-2026: the sub types of the chosen PSAN installation type */
		function loadpsansubtypes(selected){
			var $subtype = $('#subtype').html('<option value="">Select Sub Type</option>');
			if($('#installationtype').val() == '') return;

			ajax('<?php echo base_url() . "ajax/index/ajaxsubtype"; ?>', {installationtypeid : $('#installationtype').val()}, function(data){
				$.each(data.result, function(i, item){
					$subtype.append($('<option>').val(item.id).text(item.name));
				});
				if(selected) $subtype.val(selected);
			});
		}

		$('#installationtype').on('change', function(){ loadpsansubtypes(''); });
		loadpsansubtypes('<?php echo $subtype; ?>');

		var options = {
			url     : '<?php echo base_url() . "admin/administration/psanlisting/index/DTPsanListing"; ?>',
			columns : [	
				{ "data": "id" },
				{ "data": "installationname" },
				{ "data": "subtypename" },
				{ "data": "observation" },
				{ "data": "details" },
				{ "data": "status" },
				{ "data": "action" }
			],
			target  : [6],
			sort    : '0'
		};
		
		ajaxdatatables('.datatables', options);
		
		validation(
			'.form',
			{
				installationtype : {
					required : true
				},
				subtype : {
					required : true
				},
				observation : {
					required : true
				},
				details : {
					required : true
				},
				action : {
					required : true
				},
				reference : {
					required : true
				}
			},
			{
				installationtype : {
					required : "Please choose the installation type."
				},
				subtype : {
					required : "Please choose the subtype."
				},
				observation : {
					required : "Please enter what was observed."
				},
				details : {
					required : "Please enter why it matters."
				},
				action : {
					required : "Please enter the possible remedial actions."
				},
				reference : {
					required : "Please enter the SANS/Regulation/Bylaw Reference."
				}
			}
		);
	});

	// Delete
	$(document).on('click', '.delete', function(){
		var action = '<?php echo base_url() . "admin/administration/psanlisting/index"; ?>';
		var data   = '\
			<input type="hidden" value="' + $(this).attr('data-id') + '" name="id">\
			<input type="hidden" value="2" name="status">\
		';
		sweetalert(action, data);
	});

</script>
