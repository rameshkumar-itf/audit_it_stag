<?php

if((isset($result) && $result)) {
	$id 				  = $result['id'];
	$limitation 	= isset($result['limitation']) ? $result['limitation'] : '';
	$user_id 	    = isset($result['user_id']) ? $result['user_id'] : '';
  $reason 			= isset($result['reason']) ? $result['reason'] : '';
  $reg_no_name 	= isset($result['registration_noname']) ? $result['registration_noname'] : '';
	$heading			= 'Update';
}else{
	// echo "1";die;
	$id 				  ='';
	$limitation 	= '';
	$user_id 	    =  '';
  $reason 			=  '';
	$heading			= 'Add';
	$reg_no_name  ="";
}

$submitBtn			= ($id!='') ? 'Update' : 'Add';
$datecolumn			= ($pagestatus=='1') ? 'Created' : 'Archived'  ;
$disabled			= ($id!='') ? 'disabled' : '';
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Plumber Diciplinary</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Plumber Diciplinary</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<form class="mt-4 form <?php echo (($pagestatus=='1') ? '':'displaynone');?>" action="" method="post">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Plumber / Reg Number</label>
                				<input type="search" autocomplete="off" class="form-control" name="user_search" id="user_search" value="<?php echo $reg_no_name; ?>" <?php echo $disabled;?>>
								<div id="user_suggestion" ></div>
								<div class="search_icon">
									<i class="fa fa-search" aria-hidden="true"></i>
								</div>
                				<input type="hidden" id="user_id" name="user_id" value="<?php echo $user_id; ?>">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Reason:</label>
								<input type="text" class="form-control" id="reason" name="reason" value="<?php echo $reason; ?>">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Limitations:</label>
					            <select name="limitation" id="limitation" class="form-control">
					          		<?php foreach ($limitationsOptions as $ids => $option): ?>
					          			<option value="<?= $ids; ?>"<?= ($ids == $limitation) ? 'selected' : ''; ?>>
					            			<?= $option['label']; ?>
					           			</option>
					          		<?php endforeach; ?>
					           </select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 text-right">
				            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
				            <input type="hidden" id='status' name="status" value="1">
							<input type="submit" name="submit" value="<?php echo $submitBtn; ?>" class="btn btn-primary search">
						</div>
					</div>
				</form>
        		<div class="row">
					<div class="col-md-6">
						<a href="<?php echo base_url().'admin/disciplinary/plumber/plumber/index/1'; ?>" class="active_link_btn">Active</a>               
						<a href="<?php echo base_url().'admin/disciplinary/plumber/plumber/index/2'; ?>" class="archive_link_btn">Archive</a>
					</div>					
				</div>
				<div class="table-responsive m-t-40">
					<table class="table table-bordered table-striped datatables fullwidth" id="datatables">
						<thead>
							<tr>
								<th>Plumber</th>
								<th>Date <?php echo $datecolumn;?></th>
								<th>Reason</th>
								<th>Action</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
		
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script>

$(document).ready(function() {

	$('#user_search').keyup(function() {
    var strlength = $.trim($('#user_search').val()).length;    
    if (strlength > 0) {
        userautocomplete(["#user_search", "#user_id", "#user_suggestion"], [$(this).val(), 3]);
        $("#user_suggestion").show();
    } else {
        $("#user_suggestion").hide();
        $("#user_suggestion").html('');
    }
});


$(document).on('click', '.autocompletelistuser_search', function() { 
    var selectedName = $(this).data('name'); 
    var selectedId = $(this).data('id'); 
    $('#user_search').val(selectedName); 
    $('#user_id').val(selectedId); 
    $("#user_suggestion").hide();
	fetchAvailableLimitations(selectedId);
});  


function fetchAvailableLimitations(plumberId) {
	$.ajax({
			url: '<?php echo base_url("admin/disciplinary/plumber/Plumber/getlimitations"); ?>', 
			type: 'POST',
			data: { plumber_id: plumberId },
			success: function(response) {
					if (response.disabledLimitations) {
							var disabledLimitations = response.disabledLimitations;
							$('#limitation option').each(function() {
									var optionVal = $(this).val();
									if (disabledLimitations.includes(optionVal)) {
											$(this).prop('disabled', true);
									} else {
											$(this).prop('disabled', false);
									}
							});
					} else {
							console.error("Invalid response structure:", response);
					}
			},
			error: function(xhr, status, error) {
					console.error("Error fetching limitations: " + error);
			}
	});
}

//  validation
$("form").validate({
	rules: {
			user_search: {
					required: true
			},
			limitation: {
					required: true
			}
	},
	messages: {
			user_search: {
					required: "Please enter a plumber name or registration number"
			},
			limitation: {
					required: "Please select a limitation or choose a different one, as the current limitation is already active for this plumber."
			}
	},
	errorElement: 'div',
	errorPlacement: function(error, element) {
			error.addClass('invalid-feedback');
			error.insertAfter(element);
	}
});

//  datatable
function datatable() {
	const options = {
			ajax: {
					url: '<?php echo base_url("admin/disciplinary/plumber/Plumber/DTLimitation"); ?>',
					type: 'POST',
					data: { pagestatus: '<?php echo $pagestatus; ?>' }
			},
			destroy: true,
			columns: [
					{ data: "registration_noname" },
					{ data: "created_at" },
					{ data: "reason" },
					{ data: "action" },
			],
			order: [[0, 'asc']],
			responsive: true
	};

	try {
			$('#datatables').DataTable(options);
	} catch (error) {
			console.error('DataTables initialization error:', error);
	}
}

datatable();
});

$(document).on('click', '.delete', function(){
	var action 	= 	'<?php echo base_url().'admin/disciplinary/plumber/plumber/delete'; ?>';
	var data	= 	'\
						<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
						<input type="hidden" value="0" name="status">\
					';
					
	sweetalert(action, data);
})


</script>
