<?php
$baseurl = base_url('admin/systemsetup/apiclients/index');
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">API Clients</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">API Clients</li>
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
								<th>Client</th>
								<th>Type</th>
								<th>Endpoints</th>
								<th>API Key</th>
								<th>Status</th>
								<th>Last Used</th>
								<th>Action</th>
							</tr>
						</thead>
					</table>
				</div>
				<div class="col-md-12 text-right">
					<?php if ($checkpermission) { ?>
					<button type="button" onclick="window.location.href='<?php echo $baseurl.'/action'; ?>';" class="btn btn-primary">Add Client</button>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(function(){

		var options = {
			url 	: 	'<?php echo $baseurl.'/DTApiClients'; ?>',
			columns : 	[
				{ "data": "client_name" },
				{ "data": "client_type" },
				{ "data": "endpoints" },
				{ "data": "key_prefix" },
				{ "data": "status" },
				{ "data": "last_used_at" },
				{ "data": "action" }
			],
			target 	: [2, 3, 6],
			sort 	: '0'
		};

		ajaxdatatables('.datatables', options);
	});

	// Delete - same confirm as System Users
	$(document).on('click', '.delete', function(){
		var action 	= 	'<?php echo $baseurl.'/delete'; ?>';
		var data	= 	'<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">';

		sweetalert(action, data);
	});

	// Generate / regenerate a key. The key is shown once and never stored in plain text.
	$(document).on('click', '.generatekey', function(){
		var id = $(this).data('id'), name = $(this).data('name'), haskey = $(this).data('haskey') == 1;

		Swal.fire({
			title : haskey ? 'Regenerate API key?' : 'Generate API key?',
			html  : haskey
				? 'The current key for <b>' + name + '</b> will stop working immediately.'
				: 'A new API key will be issued for <b>' + name + '</b>.',
			icon : 'warning',
			showCancelButton : true,
			confirmButtonText : 'Yes, generate',
			cancelButtonText : 'Cancel'
		}).then(function(result){
			if (!result.value) return;

			$.post('<?php echo $baseurl.'/generateKey'; ?>', { id : id }, function(res){
				if (res.status !== '1') {
					Swal.fire('Error', res.message || 'Unable to generate key.', 'error');
					return;
				}
				Swal.fire({
					title : 'API key for ' + name,
					icon  : 'success',
					html  : '<p class="text-danger mb-2"><b>Copy this key now. It will not be shown again.</b></p>'
						  + '<input type="text" id="newapikey" class="form-control text-center" readonly>'
						  + '<button type="button" class="btn btn-sm btn-info mt-2" id="copyapikey">Copy to clipboard</button>'
						  + '<p class="small text-muted mt-2 mb-0">Send it to the client securely. They pass it in the <code>X-API-Key</code> header.</p>',
					allowOutsideClick : false,
					confirmButtonText : 'I have copied the key',
					onOpen : function(){ $('#newapikey').val(res.key).select(); }
				}).then(function(){
					$('.datatables').DataTable().ajax.reload(null, false);
				});
			}, 'json').fail(function(){
				Swal.fire('Error', 'Unable to generate key.', 'error');
			});
		});
	});

	$(document).on('click', '#copyapikey', function(){
		var input = document.getElementById('newapikey');
		input.select();
		if (navigator.clipboard) {
			navigator.clipboard.writeText(input.value);
		} else {
			document.execCommand('copy');
		}
		$(this).text('Copied');
	});

	// Revoke: key stops working immediately; only a new key can reactivate the client.
	$(document).on('click', '.revokeclient', function(){
		var id = $(this).data('id'), name = $(this).data('name');

		Swal.fire({
			title : 'Revoke ' + name + '?',
			html  : 'Its API key stops working immediately. To restore access you must issue a new key.',
			icon  : 'warning',
			showCancelButton : true,
			confirmButtonColor : '#d33',
			confirmButtonText : 'Yes, revoke',
			cancelButtonText : 'Cancel'
		}).then(function(result){
			if (!result.value) return;

			$.post('<?php echo $baseurl.'/revoke'; ?>', { id : id }, function(res){
				Swal.fire(res.status === '1' ? 'Revoked' : 'Error', res.message, res.status === '1' ? 'success' : 'error');
				$('.datatables').DataTable().ajax.reload(null, false);
			}, 'json').fail(function(){
				Swal.fire('Error', 'Unable to revoke client.', 'error');
			});
		});
	});
</script>
