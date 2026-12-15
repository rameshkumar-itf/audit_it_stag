<?php
if (isset($result) && $result) {
	$id 			= $result['id'];
	$clientname 	= $result['client_name'];
	$clienttype 	= $result['client_type'];
	$contactname 	= $result['contact_name'];
	$contactemail 	= $result['contact_email'];
	$notes 			= $result['notes'];
	$endpointids 	= $result['endpoint_ids'];

	$heading 		= 'Update';
} else {
	$id 			= '';
	$clientname 	= '';
	$clienttype 	= 'external';
	$contactname 	= '';
	$contactemail 	= '';
	$notes 			= '';
	$endpointids 	= [];

	$heading 		= 'Add';
}

$baseurl = base_url('admin/systemsetup/apiclients/index');
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor"><?php echo $heading; ?> API Client</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item"><a href="<?php echo $baseurl; ?>">API Clients</a></li>
				<li class="breadcrumb-item active"><?php echo $heading; ?> API Client</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">

				<form class="form apiclientform" method="post" action="<?php echo $baseurl.'/action/'.$id; ?>" autocomplete="off">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Client Name <span class="text-danger">*</span></label>
								<input type="text" class="form-control" name="client_name" id="client_name" maxlength="150" value="<?php echo html_escape($clientname); ?>" placeholder="e.g. ABC Insurance">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Client Type <span class="text-danger">*</span></label>
								<select class="form-control" name="client_type" id="client_type">
									<option value="external" <?php echo ($clienttype == 'external') ? 'selected' : ''; ?>>External (third party)</option>
									<option value="internal" <?php echo ($clienttype == 'internal') ? 'selected' : ''; ?>>Internal (PIRB application)</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Contact Person</label>
								<input type="text" class="form-control" name="contact_name" maxlength="150" value="<?php echo html_escape($contactname); ?>">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Contact Email</label>
								<input type="email" class="form-control" name="contact_email" maxlength="150" value="<?php echo html_escape($contactemail); ?>">
							</div>
						</div>
						<div class="col-12">
							<div class="form-group">
								<label>Notes</label>
								<textarea class="form-control" name="notes" rows="2" placeholder="Agreement reference, purpose, etc."><?php echo html_escape($notes); ?></textarea>
							</div>
						</div>
					</div>

					<!-- Endpoint permissions -->
					<label>Endpoint Permissions</label>
					<div class="table-responsive">
						<table class="table table-bordered table-striped fullwidth">
							<thead>
								<tr>
									<th width="100">Code</th>
									<th>API</th>
									<th width="100"><input type="checkbox" id="checkall"> Access</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($endpoints as $endpoint) { ?>
									<tr class="endpointrow" data-audience="<?php echo html_escape($endpoint['audience']); ?>">
										<td><?php echo html_escape($endpoint['code']); ?></td>
										<td>
											<?php echo html_escape($endpoint['name']); ?>
											<br><small class="text-muted"><?php echo html_escape($endpoint['description']); ?></small>
										</td>
										<td><input type="checkbox" class="endpointcheck" name="endpoints[]" value="<?php echo $endpoint['id']; ?>" <?php echo in_array($endpoint['id'], $endpointids) ? 'checked="checked"' : ''; ?>></td>
									</tr>
								<?php } ?>
								<tr class="noendpoints" style="display:none;">
									<td colspan="3" class="text-muted">No endpoints are available for this client type yet.</td>
								</tr>
							</tbody>
						</table>
					</div>
					<p class="text-muted small">The client can only call the ticked endpoints; any other endpoint returns HTTP 403. After saving, use the key icon in the client list to generate its API key.</p>

					<div class="row">
						<div class="col-md-6">
							<a href="<?php echo $baseurl; ?>" class="btn btn-secondary">Cancel</a>
						</div>
						<div class="col-md-6 text-right">
							<input type="hidden" name="id" id="DBid" value="<?php echo $id; ?>">
							<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?> Client</button>
						</div>
					</div>
				</form>

			</div>
		</div>
	</div>
</div>

<script>
	$(function(){

		validation(
			'.apiclientform',
			{
				client_name : {
					required : true,
					remote : {
						url   : '<?php echo $baseurl.'/ClientNameValidation'; ?>',
						type  : 'post',
						async : false,
						data  : {
							client_name : function(){ return $('#client_name').val(); },
							id          : function(){ return $('#DBid').val(); }
						}
					}
				},
				contact_email : { email : true }
			},
			{
				client_name : {
					required : 'Client Name field is required.',
					remote   : 'An API client with this name already exists.'
				}
			}
		);

		$('#client_type').on('change', filterEndpoints);
		filterEndpoints();
	});

	// Header tick box ticks / unticks all listed endpoints
	$(document).on('click', '#checkall', function(){
		$('.endpointcheck:visible').prop('checked', $(this).is(':checked'));
	});

	$(document).on('click', '.endpointcheck', syncCheckAll);

	function syncCheckAll(){
		var items = $('.endpointcheck:visible');
		$('#checkall').prop('checked', items.length > 0 && items.length === items.filter(':checked').length);
	}

	// Only endpoints that match the client type are shown; the others are unticked
	function filterEndpoints(){
		var type = $('#client_type').val(), shown = 0;

		$('.endpointrow').each(function(){
			var match = $(this).data('audience') === type;
			$(this).toggle(match);
			if (!match) $(this).find('.endpointcheck').prop('checked', false);
			if (match) shown++;
		});

		$('.noendpoints').toggle(shown === 0);
		syncCheckAll();
	}
</script>
