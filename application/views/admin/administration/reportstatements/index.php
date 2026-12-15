<?php
if(isset($result) && $result)
{	
	$id 			= $result['id'];	 	
	$installation 	= isset($result['installation_id']) ? $result['installation_id'] : set_value ('installation');	
	$subtype 		= isset($result['subtype_id']) ? $result['subtype_id'] : set_value ('subtype');
	$statement 		= isset($result['statement']) ? $result['statement'] : set_value ('statement');

	$status 		= isset($result['status']) ? $result['status'] : set_value ('status');	
	$heading		= 'Update';
}
else
{
	$id 			= '';	
	$installation 	= set_value('installation');
	$subtype 		= set_value('subtype');
	$statement 		= set_value('statement');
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
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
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
				<?php if($checkpermission){ ?>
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
									<label>Sub Type</label>
									<?php echo form_dropdown('subtype', [], $subtype, ['id' => 'repo_subtype', 'class' => 'form-control']); ?>
								</div>								
							</div>
						</div>					

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="name">Statement</label>
									<textarea class="form-control" id="statement" name="statement" placeholder="Statement" ><?php echo $statement;?></textarea>
								</div>
							</div>						
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">
									<input type="checkbox" class="custom-control-input" name="status" id="status" <?php if($status=='1') echo 'checked'; if($status=='') echo 'checked'; ?> value="1">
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
		
		subtypereportinglist(['#repo_installation','#repo_subtype'], ['<?php echo $subtype; ?>', '']);

		var options = {
			url 	: 	'<?php echo base_url()."admin/administration/reportstatements/index/DTReportStatements"; ?>',
			columns : 	[	

			{ "data": "id" },
			{ "data": "installation_id" },
			{ "data": "subtype_id" },
			{ "data": "statement"},	
			{ "data": "status" },			
			{ "data": "action" }
			],
			target	:	[5],
			sort	:	'0'
		};
		
		ajaxdatatables('.datatables', options);
		
		validation(
			'.form',
			{
				installation : {
					required	: true,
					// remote		: 	{
					// 	url	: "<?php //echo base_url().//'admin/administration/reportlisting/InstallationTypeValidation'; ?>",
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
				knowledge :{
					required : true,
				},
				statement: {
					required: true,
				},
			
			},
			{
				installation 	: {
					required	: "Please choose the installationtype.",
					//remote		: "Installation Type Already Exists."
				},
				
				// subtype : {
				// 	required: "Please choose the subtype"
				// },
				
				statement : {
					required : "Please enter the statement"
				},				

			},[],'1'
			);
	});
	
	// Delete
	
	$(document).on('click', '.delete', function(){
		var action 	= 	'<?php echo base_url().'admin/administration/reportstatements/index'; ?>';
		var data	= 	'\
		<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
		<input type="hidden" value="2" name="status">\
		';

		sweetalert(action, data);
	})
</script>
