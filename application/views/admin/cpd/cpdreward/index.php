<?php
	
	//$result = (isset($result)) ? $result:'';
?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">CPD Reward Levels</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">CPD Reward Levels</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<?php echo ((isset($result)) ? ('<div class="card-title">'.$result['reward_level'].'</div>'):'');?>
			<div class="card-body">
				<?php if ($checkpermission && isset($result)) { ?>
					<form class="mt-4 form" action="" method="post" id="vehicle_form">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="type">Points Required *</label>
									<input type="text" class="form-control" id="points" name="points" placeholder="Enter Points Required*" value="<?php echo set_value('points',((isset($result['points'])) ? $result['points']:''));?><?php //echo ; ?>" max="100">	
									<?php echo form_error('points'); ?>					
								</div>								 
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="allocation">COC Discount *</label>
									<input type="text" class="form-control" id="coc_discount" name="coc_discount" placeholder="Enter COC Discount *" value="<?php echo set_value('coc_discount',((isset($result['coc_discount'])) ? $result['coc_discount']:''));?>" max="100">	
									<?php echo form_error('coc_discount'); ?>					
								</div>								
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="allocation">Renewal Discount *</label>
									<input type="text" class="form-control" id="renewal_discount" name="renewal_discount" placeholder="Enter Renewal Discount *" value="<?php echo set_value('renewal_discount',((isset($result['renewal_discount'])) ? $result['renewal_discount']:'')); ?>" max="100">
									<?php echo form_error('renewal_discount'); ?>
								</div>								
							</div>
						</div>	
						
						<div class="row">							
							<div class="col-md-12 text-right">
								<input type="hidden" name="reward_id" value="<?php echo (isset($result['reward_id'])) ? $result['reward_id']:''; ?>">
								<button type="button" name="button" value="Back" id="back_btn" class="btn btn-primary">Back</button>								
								<button type="submit" name="submit" value="submit" class="btn btn-primary">Save</button>
							</div>
						</div>
					</form>
				<?php } ?>
				<div id="active" class="table-responsive m-t-40">
					<table class="table table-bordered table-striped fullwidth dataTable">
						<thead>
							<tr>
								<th style="text-align:left;">Reward Level</th>
								<th>Points Required</th>
								<th>COC Discount</th>
								<th>Renewal Discount</th>								
								<th <?php echo (($checkpermission) ? '':'style="display:none"');?>>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if(isset($rewards) && !empty($rewards))
								{
									foreach($rewards as $reward)
									{
										echo '<tr>';
										echo '<td style="text-align:left;">'.$reward['reward_level'].'</td>';
										echo '<td>'.$reward['points'].'</td>';
										echo '<td>'.$reward['coc_discount'].'%</td>';
										echo '<td>'.$reward['renewal_discount'].'%</td>';
										echo '<td '.(($checkpermission) ? '':'style="display:none"').'><div class="table-action"><a href="'.base_url().'admin/cpd/cpdtypesetup/reward/'.$reward['reward_id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a></div></td>';
										echo '</tr>';
									}
								}
								else
									echo '<tr><td colspan="4">No records found.</td></tr>'
							?>
						</tbody>
					</table>
				</div>
				<div class="row">&nbsp;</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="allocation">Depreciating CPD Duration (Days) *</label>
							<input type="number" class="form-control" id="depreciating_duration<?php echo (($checkpermission) ? '':'_1');?>" name="depreciating_duration" placeholder="Enter Renewal Discount *" value="<?php echo (isset($settings['depreciating_duration'])) ? $settings['depreciating_duration']:''; ?>">						
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">		
							<input type="hidden" name="details_id"  id="details_id" value="<?php echo (isset($settings['id'])) ? $settings['id']:''; ?>">				
							<input type="button" id="dd_btn" name="update" value="Update" class="btn btn-primary" style="margin-top:35px;display: none;">
							<button type="button" name="button" id="reset_btn" class="btn btn-primary" style="margin-top:35px;display: none;">Reset</button>		
						</div>
					</div>					
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(function(){
		validation(
			'.form',
			{
				points : {
					required	: true,
					number		: true,
				},
				coc_discount : {
					required	: true,
					number		: true,
				},
				renewal_discount: {
					required	: true,
					number		: true,	
				}	
			},
			{
				points 	: {
					required	: "Enter points required.",
					number		: "Enter valid points.",
				},
				coc_discount 	: {
					required	: "Enter COC discount.",
					number		: "Enter valid COC discount.",
				},
				renewal_discount: {
					required	: "Enter renewal discount.",
					number		: "Enter valid renewal discount.",
				}				
			},			
		);
	});
	$(document).on('change','#depreciating_duration',function(){
		$('#reset_btn').show();
		$('.error_class_1').remove();
		var element = $(this);
		var duration = $(this).val();
		if((duration!='') && (duration>0))
		{
			$('#dd_btn').show();
		}
		else
		{
			element.after('<p class="error_class_1">Please provide valid duration.</p>');
		}

	});
	$(document).on('click','#dd_btn',function(){
		$('.error_class_1').remove();
		var element = $('#depreciating_duration');
		var duration = $('#depreciating_duration').val();
		var details_id = $('#details_id').val();
		if((duration!='') && (duration>0))
		{
			$.ajax({
				url:'<?php echo base_url('admin/cpd/cpdtypesetup/reward') ;?>',
				type:'post',
				data:{depreciating_duration:duration,details_id:details_id,type:'duration'},
				beforeSend: function() 
                { 
                   $('#dd_btn').hide();$('#reset_btn').hide();
                },
				success: function(msg)
				{ 
					element.parent().after(msg);
					$('#customalert').delay(1000).fadeOut('slow');
				}
			});
		}
		else
		{
			element.after('<p class="error_class_1">Please provide valid duration.</p>');
		}
	});

	$(document).on('click','#back_btn',function(){
		$(location).prop('href', '<?php echo base_url('admin/cpd/cpdtypesetup/reward');?>');
	});

	$(document).on('click','#reset_btn',function(){
		var duration = $('#depreciating_duration').attr('value');
		$('#depreciating_duration').val(duration);
	});

</script>
