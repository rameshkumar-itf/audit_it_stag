<?php

if (isset($result) && $result) {
	$id                       = $result['id'];
	$installation             = isset($result['installation_id']) ? $result['installation_id'] : set_value('installation');
	$regulation               = isset($result['regulation']) ? $result['regulation'] : set_value('regulation');
	$subtype                  = isset($result['subtype_id']) ? $result['subtype_id'] : set_value('subtype');
	$knowledge                = isset($result['knowledge_link']) ? $result['knowledge_link'] : set_value('knowledge');
	$comment                  = isset($result['comments']) ? $result['comments'] : set_value('comment');
	$findings                 = isset($result['findings']) ? $result['findings'] : set_value('findings');
	$risk_type_classification = isset($result['risk_type_classification']) ? $result['risk_type_classification'] : set_value('risk_type_classification');
	$risk_severity            = isset($result['risk_severity']) ? $result['risk_severity'] : set_value('risk_severity');
	$psc_risk_score           = isset($result['psc_risk_score']) ? $result['psc_risk_score'] : set_value('psc_risk_score');
	$newbuild_default_outcome = isset($result['newbuild_default_outcome']) ? $result['newbuild_default_outcome'] : set_value('newbuild_default_outcome');
	$oldbuild_default_outcome = isset($result['oldbuild_default_outcome']) ? $result['oldbuild_default_outcome'] : set_value('oldbuild_default_outcome');
	$ca_action_required       = isset($result['ca_action_required']) ? $result['ca_action_required'] : set_value('ca_action_required');
	$cautionary_action_required = isset($result['cautionary_action_required']) ? $result['cautionary_action_required'] : set_value('cautionary_action_required');
	$disclosure_action_required = isset($result['disclosure_action_required']) ? $result['disclosure_action_required'] : set_value('disclosure_action_required');
	$psc_risk_band            = isset($result['psc_risk_band']) ? $result['psc_risk_band'] : set_value('psc_risk_band');
	$status                   = isset($result['status']) ? $result['status'] : set_value('status');
	$heading                  = 'Update';
} else {
	$id                       = '';
	$installation             = set_value('installation');
	$regulation               = set_value('regulation');
	$subtype                  = set_value('subtype');
	$knowledge                = set_value('knowledge');
	$comment                  = set_value('comment');
	$findings                 = set_value('findings');
	$risk_type_classification = set_value('risk_type_classification');
	$risk_severity            = set_value('risk_severity');
	$psc_risk_score           = set_value('psc_risk_score');
	$newbuild_default_outcome = set_value('newbuild_default_outcome');
	$oldbuild_default_outcome = set_value('oldbuild_default_outcome');
	$ca_action_required       = set_value('ca_action_required');
	$cautionary_action_required = set_value('cautionary_action_required');
	$disclosure_action_required = set_value('disclosure_action_required');
	$psc_risk_band            = set_value('psc_risk_band');
	$status                   = set_value('status', '1');
	$heading                  = 'Add';
}

?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">PSAN Observations</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">PSAN Observations</li>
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
									<label>Installation Type *</label>
									<?php echo form_dropdown('installation', $installationtypelist, $installation, ['id' => 'psan_installation', 'class' => 'form-control']); ?>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="regulation">SANS/Regulation/Bylaw Reference *</label>
									<input type="text" class="form-control" id="regulation" name="regulation" value="<?php echo html_escape($regulation); ?>">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Sub Type *</label>
									<?php echo form_dropdown('subtype', [], $subtype, ['id' => 'psan_subtype', 'class' => 'form-control']); ?>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="knowledge">Knowledge Reference Link *</label>
									<input type="text" class="form-control" id="knowledge" name="knowledge" value="<?php echo html_escape($knowledge); ?>">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="comment">Comments</label>
									<textarea class="form-control" id="comment" name="comment" placeholder="Comments"><?php echo html_escape($comment); ?></textarea>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label>Observation *</label>
									<textarea class="form-control" id="findings" name="findings" rows="3" placeholder="Observation"><?php echo html_escape($findings); ?></textarea>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Risk Type Classification *</label>
									<select class="form-control" name="risk_type_classification" id="risk_type_classification">
										<option value="">Select</option>
										<option value="Safety Risk" <?php echo ($risk_type_classification == 'Safety Risk') ? 'selected' : ''; ?>>Safety Risk</option>
										<option value="System Risk" <?php echo ($risk_type_classification == 'System Risk') ? 'selected' : ''; ?>>System Risk</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Risk Severity *</label>
									<select class="form-control" name="risk_severity" id="risk_severity">
										<option value="">Select</option>
										<?php foreach (['Critical', 'High', 'Medium', 'Low'] as $value) { ?>
											<option value="<?php echo $value; ?>" <?php echo ($risk_severity == $value) ? 'selected' : ''; ?>>
												<?php echo $value; ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>PSC Risk Score *</label>
									<input type="number" class="form-control" name="psc_risk_score" id="psc_risk_score" value="<?php echo html_escape($psc_risk_score); ?>">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>New Build Default Outcome *</label>
									<select name="newbuild_default_outcome" class="form-control" id="newbuild_default_outcome">
										<option value="CA" <?php echo ($newbuild_default_outcome == 'CA') ? 'selected' : ''; ?>>CA</option>
										<option value="Disclosure" <?php echo ($newbuild_default_outcome == 'Disclosure') ? 'selected' : ''; ?>>Disclosure</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Old Build Default Outcome</label>
									<select name="oldbuild_default_outcome" class="form-control" id="oldbuild_default_outcome">
										<option value="">Select</option>
										<option value="CA" <?php echo ($oldbuild_default_outcome == 'CA') ? 'selected' : ''; ?>>CA</option>
										<option value="Disclosure" <?php echo ($oldbuild_default_outcome == 'Disclosure') ? 'selected' : ''; ?>>Disclosure</option>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>CA Action Required *</label>
									<textarea class="form-control" id="ca_action_required" name="ca_action_required" rows="4"><?php echo html_escape($ca_action_required); ?></textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Cautionary Action Required *</label>
									<textarea class="form-control" id="cautionary_action_required" name="cautionary_action_required" rows="4"><?php echo html_escape($cautionary_action_required); ?></textarea>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Disclosure Action Required *</label>
									<textarea class="form-control" id="disclosure_action_required" name="disclosure_action_required" rows="4"><?php echo html_escape($disclosure_action_required); ?></textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>PSC Risk Band</label>
									<select name="psc_risk_band" class="form-control" id="psc_risk_band">
										<option value="">Select</option>
										<?php
										$bands = [
											'Critical life-safety / maximum risk',
											'Serious safety risk',
											'High system/property or safety risk',
											'Medium system/compliance risk',
											'Low serviceability/system risk',
											'Administrative/minor impact'
										];
										foreach ($bands as $band) {
										?>
											<option value="<?php echo $band; ?>" <?php echo ($psc_risk_band == $band) ? 'selected' : ''; ?>>
												<?php echo $band; ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">
									<input type="checkbox" class="custom-control-input" <?php echo ($status == '1') ? 'checked="checked"' : ''; ?> value="1" name="status" id="psan_obs_status">
									<label class="custom-control-label" for="psan_obs_status">Active</label>
								</div>
							</div>
							<div class="col-md-6 text-right">
								<input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
								<?php if ($id != '') { ?>
									<a href="<?php echo base_url() . 'admin/administration/psanobservations/index'; ?>" class="btn btn-secondary mr-2">Cancel</a>
								<?php } ?>
								<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?></button>
							</div>
						</div>
					</form>
				<?php } ?>

				<div class="table-responsive mt_20">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>PSAN Observation ID Number</th>
								<th>Installation Type</th>
								<th>Sub Type</th>
								<th>Observation</th>
								<th>PSC Score</th>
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
	$(function() {
		var selectedSubtype   = '<?php echo $subtype; ?>';

		function loadSubtypes(installationId, defaultSubtype) {
			$('#psan_subtype').html('<option value="">Select Sub Type</option>');

			if (installationId) {
				$.ajax({
					url: '<?php echo base_url("ajax/index/ajaxsubtype"); ?>',
					type: 'post',
					dataType: 'json',
					data: { installationtypeid: installationId },
					success: function(response) {
						if (response.status == '1' && response.result.length > 0) {
							$.each(response.result, function(index, item) {
								var isSelected = (defaultSubtype && defaultSubtype == item.id) ? 'selected' : '';
								$('#psan_subtype').append('<option value="' + item.id + '" ' + isSelected + '>' + item.name + '</option>');
							});
						}
					}
				});
			}
		}

		// Initial load if editing
		var initialInstallation = $('#psan_installation').val();
		if (initialInstallation) {
			loadSubtypes(initialInstallation, selectedSubtype);
		}

		// Change triggers
		$('#psan_installation').on('change', function() {
			var insId = $(this).val();
			loadSubtypes(insId, '');
		});

		// DataTable configuration
		var options = {
			url: '<?php echo base_url() . "admin/administration/psanobservations/index/DTPsanObservation"; ?>',
			columns: [
				{ "data": "id" },
				{ "data": "installation_id" },
				{ "data": "subtype_id" },
				{ "data": "findings" },
				{ "data": "psc_risk_score" },
				{ "data": "status" },
				{ "data": "action" }
			],
			target: [6],
			sort: '0'
		};

		ajaxdatatables('.datatables', options);

		// Validation rules identical to Report Listings
		validation(
			'.form',
			{
				installation: {
					required: true
				},
				regulation: {
					required: true
				},
				subtype: {
					required: true
				},
				knowledge: {
					required: true
				},
				findings: {
					required: true
				},
				risk_type_classification: {
					required: true
				},
				risk_severity: {
					required: true
				},
				ca_action_required: {
					required: true
				},
				cautionary_action_required: {
					required: true
				},
				disclosure_action_required: {
					required: true
				},
				psc_risk_score: {
					required: true
				}
			},
			{
				installation: {
					required: "Please choose the installation type."
				},
				regulation: {
					required: "Please enter the SANS/Regulation/Bylaw Reference."
				},
				subtype: {
					required: "Please choose the subtype."
				},
				knowledge: {
					required: "Please enter the Knowledge Reference Link."
				},
				findings: {
					required: "Please enter the observation."
				},
				risk_type_classification: {
					required: "Please select the risk type classification."
				},
				risk_severity: {
					required: "Please select the risk severity."
				},
				ca_action_required: {
					required: "Please enter the CA Action Required."
				},
				cautionary_action_required: {
					required: "Please enter the Cautionary Action Required."
				},
				disclosure_action_required: {
					required: "Please enter the Disclosure Action Required."
				},
				psc_risk_score: {
					required: "Please enter the PSC Risk Score."
				}
			}, [], '1'
		);
	});

	// Delete confirmation
	$(document).on('click', '.delete', function() {
		var action = '<?php echo base_url() . 'admin/administration/psanobservations/index'; ?>';
		var data = '\
		<input type="hidden" value="' + $(this).attr('data-id') + '" name="id">\
		<input type="hidden" value="2" name="status">\
		';
		sweetalert(action, data);
	});
</script>
