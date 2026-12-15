<?php
$id 					= isset($result['calid']) ? $result['calid'] : ''; 
if(isset($result['name']) && isset($result['surname'])) $name =  $result['name'].' '.$result['surname'];
else $name = ''; 
$allocation 			= isset($result['allocation']) ? $result['allocation'] : ''; 

$user_id 				= isset($result['uid']) ? $result['uid'] : ''; 
$registration_no 		= isset($result['registration_no']) ? $result['registration_no'] : ''; 

$status					= isset($result['status']) ? $result['status'] : ''; 

$heading				= isset($result['calid']) ? 'Update' : 'Add'; 
?>
<style type="text/css">
	.select2-container--default .select2-selection--multiple .select2-selection__choice 
	{
	    background: #fb9678 !important;
	    color: #fff !important;
	    border-color: #fb9678 !important;
	}
</style>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Compulsory Audit Listing</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Compulsory Audit Listing</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<?php if($checkpermission){  ?>
				<form class="mt-4 form" action="" method="post">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
							<label for="activity">Plumber</label>
								<input type="search" autocomplete="off" class="form-control" <?php if($id!='') echo 'readonly'; ?> id="search_name" name="search_name" placeholder="Search Plumber" onkeyup="search_func(this.value);" value="<?php echo $name; ?>">
								<div id="plumber_suggesstion" style="display: none;"></div>		
							</div>			
						</div>
						<div class="col-md-6">
							<div class="form-group">
							<label for="activity">Number of Compulsory Audit Allocations:</label>
								<input type="number" autocomplete="off" class="form-control" <?php if($id!='') echo 'readonly'; ?> id="allocation" name="allocation" value="<?php echo $allocation; ?>" min='1'>
							</div>			
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="installation_type">Installation Type</label>	
								<?php 
									if(isset($result['installation_type']))
									{
										echo '<ul><li>'.(($result['installation_type'] == '0') ? 'Any' : $installations['name']).'</li></ul>';
									}
								?>										
							</div>			
						</div>
					</div>
					
				</form>
			<?php } ?>				
				<div class="table-responsive m-t-40">
					<table class="table table-bordered table-striped datatables fullwidth">
						<thead>
							<tr>
								<th>COC No</th>
								<th>Installation Types</th>
								<th>Auditor Name</th>
								<th>Audit Allocated Date</th>	
								<th>Audit Completed Date</th>							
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
	/* 05/11/2022 */
	var pagestatus = '<?php echo $status; ?>';
	var allocation_id = '<?php echo $allocation_id; ?>';

		var options = {
			url 	: 	'<?php echo base_url()."admin/audits/compulsory_audit/DTCompletedListings"; ?>',
			data 	: {id:allocation_id,pagestatus : pagestatus},
			columns : 	[
				{ "data": "coc_id" },
				{"data": "installationtype" },
				{ "data": "auditorname" },
				{ "data": "audit_allocation_date" },
				{ "data": "auditcompletedate" }
			],
			target : [4],
		};
		
		ajaxdatatables('.datatables', options);
		
});

</script>
