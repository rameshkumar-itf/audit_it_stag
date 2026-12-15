<?php

if (isset($result) && $result) {


	$id 			= $result['id'];

	$installation 	= isset($result['installation_id']) ? $result['installation_id'] : set_value('installation');

	$regulation 	= isset($result['regulation']) ? $result['regulation'] : set_value('regulation');

	$subtype 		= isset($result['subtype_id']) ? $result['subtype_id'] : set_value('subtype');

	$knowledge 		= isset($result['knowledge_link']) ? $result['knowledge_link'] : set_value('knowledge');

	$statement_id   = isset($result['report_statement_id']) ? $result['report_statement_id'] : set_value('report_statement_id');

	$comment 		= isset($result['comments']) ? $result['comments'] : set_value('comment');

	$findings		= isset($result['findings']) ? $result['findings'] : set_value('findings');

	$risk_type_classification = isset($result['risk_type_classification']) ? $result['risk_type_classification'] : set_value('risk_type_classification');

	$risk_severity = isset($result['risk_severity']) ? $result['risk_severity'] : set_value('risk_severity');

	$psc_risk_score = isset($result['psc_risk_score']) ? $result['psc_risk_score'] : set_value('psc_risk_score');

	$newbuild_default_outcome = isset($result['newbuild_default_outcome']) ? $result['newbuild_default_outcome'] : set_value('newbuild_default_outcome');
	$oldbuild_default_outcome = isset($result['oldbuild_default_outcome']) ? $result['oldbuild_default_outcome'] : set_value('oldbuild_default_outcome');

	$ca_action_required = isset($result['ca_action_required']) ? $result['ca_action_required'] : set_value('ca_action_required');
	$cautionary_action_required = isset($result['cautionary_action_required']) ? $result['cautionary_action_required'] : set_value('cautionary_action_required');
	$disclosure_action_required = isset($result['disclosure_action_required']) ? $result['disclosure_action_required'] : set_value('disclosure_action_required');

	$psc_risk_band = isset($result['psc_risk_band']) ? $result['psc_risk_band'] : set_value('psc_risk_band');


	$status 		= isset($result['status']) ? $result['status'] : set_value('status');

	$heading		= 'Update';
} else {

	$id 			= '';

	$installation 	= set_value('installation');

	$regulation 	= set_value('regulation');

	$subtype 		= set_value('subtype');

	$knowledge 		= set_value('knowledge');

	$statement_id 		= set_value('report_statement_id');

	$comment 		= set_value('comment');

	$findings		= set_value('findings');

	$risk_type_classification = set_value('risk_type_classification');

	$risk_severity = set_value('risk_severity');

	$psc_risk_score = set_value('psc_risk_score');

	$newbuild_default_outcome = set_value('newbuild_default_outcome');
	$oldbuild_default_outcome = set_value('oldbuild_default_outcome');
	$ca_action_required = set_value('ca_action_required');

	$cautionary_action_required = set_value('cautionary_action_required');
	$disclosure_action_required = set_value('disclosure_action_required');

	$psc_risk_band = set_value('psc_risk_band');
	$status 		= set_value('status');

	$heading		= 'Add';
}

?>



<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Report Statement Listings</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Report Statement Listings</li>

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

									<label>Installation Type</label>

									<?php echo form_dropdown('installation', $installationtypelist, $installation, ['id' => 'repo_installation', 'class' => 'form-control']); ?>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">SANS/Regulation/Bylaw Reference</label>

									<input type="text" class="form-control" id="regulation" name="regulation" value="<?php echo $regulation; ?>">

								</div>

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label>Sub Type</label>

									<?php echo form_dropdown('subtype', [], $subtype, ['id' => 'repo_subtype', 'class' => 'form-control']); ?>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Knowledge Reference link</label>

									<input type="text" class="form-control" id="knowledge" name="knowledge" value="<?php echo $knowledge; ?>">

								</div>

							</div>

						</div>



						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Statement</label>

									<!-- <textarea class="form-control" id="statement" name="statement" placeholder="Statement" ><?php //echo $statement;
																																	?></textarea> -->
									<?php echo form_dropdown('statement_id', [], $statement_id, ['id'    => 'repo_statement', 'class' => 'form-control']); ?>
								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Comments</label>

									<textarea class="form-control" id="comment" name="comment" placeholder="Comments"><?php echo $comment; ?></textarea>

								</div>

							</div>

						</div>



						<!-- <h4 class="card-title">Performance Point Allocation</h4>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Compliment</label>

									<input type="number" class="form-control" id="compliment" name="compliment" value="<?php echo $compliment; ?>">

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Refix (Complete)</label>

									<input type="number" class="form-control" id="refix_complete" name="refix_complete" value="<?php echo $refix_complete; ?>">

								</div>

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Cautionary</label>

									<input type="number" class="form-control" id="caution" name="caution" value="<?php echo $caution; ?>">

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label for="name">Refix (In-Complete)</label>

									<input type="number" class="form-control" id="refix_in" name="refix_in" value="<?php //echo $refix_incomp; 
																													?>">

								</div>

							</div>

						</div> -->
						<!-- new fields 29-06-2026  -->
						<div class="row">

							<div class="col-md-12">

								<div class="form-group">

									<label>Findings</label>

									<textarea class="form-control" name="findings" rows="3"><?php echo $findings; ?></textarea>

								</div>

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label>Risk Type Classification</label>

									<select class="form-control" name="risk_type_classification">

										<option value="">Select</option>

										<option value="Safety Risk"
											<?php echo ($risk_type_classification == 'Safety Risk') ? 'selected' : ''; ?>>
											Safety Risk
										</option>

										<option value="System Risk"
											<?php echo ($risk_type_classification == 'System Risk') ? 'selected' : ''; ?>>
											System Risk
										</option>

									</select>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Risk Severity</label>

									<select class="form-control" name="risk_severity">
										<option value="">Select</option>
										<?php
										foreach (['Critical', 'High', 'Medium', 'Low'] as $value) {

										?>

											<option
												value="<?php echo $value; ?>"
												<?php echo ($risk_severity == $value) ? 'selected' : ''; ?>>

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

									<label>PSC Risk Score</label>

									<input type="number" class="form-control" name="psc_risk_score" value="<?php echo $psc_risk_score; ?>">

								</div>

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label>New Build Default Outcome</label>

									<select
										name="newbuild_default_outcome"
										class="form-control">

										<option value="CA"
											<?php echo ($newbuild_default_outcome == 'CA') ? 'selected' : ''; ?>>
											CA
										</option>

										<option value="Disclosure"
											<?php echo ($newbuild_default_outcome == 'Disclosure') ? 'selected' : ''; ?>>
											Disclosure
										</option>

									</select>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Old Build Default Outcome</label>

									<select name="oldbuild_default_outcome" class="form-control">

										<option value="">Select</option>

										<option value="CA"
											<?php echo ($oldbuild_default_outcome == 'CA') ? 'selected' : ''; ?>>
											CA
										</option>

										<option value="Disclosure"
											<?php echo ($oldbuild_default_outcome == 'Disclosure') ? 'selected' : ''; ?>>
											Disclosure
										</option>

									</select>

								</div>

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label>CA Action Required</label>

									<textarea class="form-control" id="ca_action_required" name="ca_action_required" rows="4"><?php echo $ca_action_required; ?></textarea>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Cautionary Action Required</label>

									<textarea class="form-control" id="cautionary_action_required" name="cautionary_action_required" rows="4"><?php echo $cautionary_action_required; ?></textarea>

								</div>

							</div>
							

						</div>
						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label>Disclosure Action Required</label>

									<textarea class="form-control" id="disclosure_action_required" name="disclosure_action_required" rows="4"><?php echo $disclosure_action_required; ?></textarea>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>PSC Risk Band</label>

									<select
										name="psc_risk_band"
										class="form-control">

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

											<option
												value="<?php echo $band; ?>"
												<?php echo ($psc_risk_band == $band) ? 'selected' : ''; ?>>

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

									<input type="checkbox" class="custom-control-input" <?php echo ($status == '1') ? 'checked="checked"' : ''; ?> value="1" name="status" id="vatvendor">

									<label class="custom-control-label" for="vatvendor">Active</label>

								</div>

							</div>

							<div class="col-md-6 text-right">

								<input type="hidden" id="id" name="id" value="<?php echo $id; ?>">

								<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?></button>

							</div>

						</div>

					</form>

				<?php } ?>

				<div class="table-responsive mt_20">

					<table class="table table-bordered table-striped datatables fullwidth">

						<thead>

							<tr>

								<th>Report Listing ID Number</th>

								<th>Installation Type</th>

								<th>Sub Type</th>

								<th>Statement</th>

								<th>Finding</th>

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

		console.log("enteered on js fucntionm");

		// subtypereportinglist(['#repo_installation','#repo_subtype'], ['<?php //echo $subtype; 
																			?>', '']);
		subtypereportinglist(['#repo_installation', '#repo_subtype', '#repo_statement'], ['<?php echo $subtype; ?>', '<?php echo $statement_id; ?>']);



		var options = {

			url: '<?php echo base_url() . "admin/administration/reportlisting/index/DTReportListing"; ?>',

			columns: [



				{
					"data": "id"
				},

				{
					"data": "installation_id"
				},

				{
					"data": "subtype_id"
				},

				{
					"data": "statement"
				},

				{
					"data": "findings"
				},

				{
					"data": "psc_risk_score"
				},

				{
					"data": "status"
				},

				{
					"data": "action"
				}

			],

			target: [7],

			sort: '0'

		};



		ajaxdatatables('.datatables', options);



		validation(

			'.form',

			{

				installation: {

					required: true,

					// remote		: 	{

					// 	url	: "<?php //echo base_url().//'admin/administration/reportlisting/InstallationTypeValidation'; 
										?>",

					// 	type: "post",

					// 	async: false,

					// 	data: {

					// 		name: function() {

					// 			return $( "#name" ).val();

					// 		},

					// 		id: function() {

					// 			return $( "#id" ).val();

					// 		}

					// 	}



					// }

				},



				regulation: {

					required: true,

				},

				// subtype : {

				// 	required: true,	

				// },

				knowledge: {

					required: true,

				},

				statement: {

					required: true,

				},

				statement_id: {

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

					required: "Please choose the installationtype.",

					//remote		: "Installation Type Already Exists."

				},

				regulation: {

					required: "Please enter the SANS/Regulation/Bylaw Reference"



				},

				// subtype : {

				// 	required: "Please choose the subtype"

				// },

				knowledge: {

					required: "Please enter the Knowledge Reference Link"

				},

				statement: {

					required: "Please select the statement"

				},

				comment: {

					required: "Please enter the comments"

				},

				risk_type_classification: {

					required: "Please enter the findings"

				},

				statement: {

					required: "Please select the risk type classification"

				},
				risk_severity: {

					required: "Please select the risk severity"

				},
				newbuild_default_outcome: {

					required: "Please select the newbuild_default_outcome"

				},
				// oldbuild_default_outcome: {

				// 	required: "Please select the oldbuild_default_outcome"

				// },

				ca_action_required: {
					required: "Please enter the CA Action Required."
				},

				cautionary_action_required: {
					required: "Please enter the Cautionary Action Required."
				},

				disclosure_action_required: {
					required: "Please enter the Disclosure Action Required."
				}


			}, [], '1'

		);

	});



	// Delete



	$(document).on('click', '.delete', function() {

		var action = '<?php echo base_url() . 'admin/administration/reportlisting/index'; ?>';

		var data = '\
		<input type="hidden" value="' + $(this).attr('data-id') + '" name="id">\
		<input type="hidden" value="2" name="status">\
		';
		sweetalert(action, data);

	})
</script>