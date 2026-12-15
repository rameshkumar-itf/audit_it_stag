<?php
	
	if($roletype=='1'){
		$heading = 'Manage Allocted Audits';
	}else if($roletype=='3' || $roletype=='5'){
		$heading = 'Audit Report';
	}

	$pdfimg 				= base_url().'assets/images/pdf.png';
	$profileimg 			= base_url().'assets/images/profile.jpg';
	$pdfimg 				= base_url().'assets/images/pdf.png';
	$filepath1				= base_url().'assets/uploads/auditor/statement/';
	$opphotoidurl = $opprofileimg = $profileimg;
	$reviewpath 			= base_url().'assets/uploads/auditor/statement/';	


	$reported_ids = explode(',',implode(',',array_column($reports, 'review_id')));


	$displaynone = (!empty($reports)) ? '':(($roletype=='5') ? 'displaynone':'');


?>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor"><?php echo $heading; ?></h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">Home</li>
				<li class="breadcrumb-item active"><?php echo $heading; ?></li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<?php if($roletype=='1' || $roletype=='5'){ echo isset($menu) ? $menu : ''; } ?>


<?php if($roletype=='5'): ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<form class="mt-4 form" action="" method="post" class="report_form" name="report_form" id="report_form" enctype="multipart/form-data">				
				<h4 class="card-title">Audit Review</h4>
				<div class="row form-group">
					<div class="col-md-12">
						<div class="table-responsive">
							<table class="table table-bordered reviewtable">
								<thead>
									<tr>
										<th>#</th>
										<th>Review Type</th>
										<th>Statement</th>
										<th width="50%">Comments</th>
										<th>SANS/Regulation/Bylaw Reference</th>
										<th>Knowledge Reference link</th>
										<th>Images</th>
										<th>Performance Points</th>
										<th style="min-width:160px!important;">Refix Status</th>		
									</tr>
								</thead>
								<tbody>
									<?php 
										if(!empty($reviewlist)):
											//echo '<pre>';print_r($result);
											foreach ($reviewlist as $key => $review):
												?>
												<tr class="reviewappend review_failure" data-id="<?php echo $review['id'];?>" data-date="<?php echo $review['updated_at'];?>" data-incompletept="<?php echo $review['incomplete_point'];?>" data-completept="<?php echo $review['complete_point'];?>">
													<td>
														<?php  if(!in_array($review['id'], $reported_ids)):?>	
														<input type="checkbox" class="review" name="review[]" id="reviewcheck_<?php echo $review['id'];?>" onclick="checkcheckbox();" value="<?php echo $review['id'];?>"/>
														<?php endif;?>
													</td>
													<td>Failure</td>
													<td><?php echo $review['statementname'];?></td>
													<td><?php echo $review['comments'];?></td>
													<td><?php echo $review['reference'];?></td>
													<td><?php echo $review['link'];?></td>
													<td><?php echo ($review['file'] != '') ? ('<img src="'.$filepath1.$review['file'].'" width="50px" height="50px">'):'';?></td>
													<td><?php echo $review['point'];?></td>
													<td><?php echo ($review['status']=='0') ? 'InComplete':'Complete';?></td>
												</tr>
												<?php
											endforeach;
										else:
											echo '<tr class="reviewnotfound"> <td colspan="9">No Record Found</td></tr>';
										endif;
									?>
								</tbody>
							</table>
						</div>
					</div>		
					<div>&nbsp;&nbsp;&nbsp;</div>
					<div class="row" id="commentSection">
						<div class="col-md-6">
							<h4 class="card-title">Description Text *</h4>
							<div class="form-group">
								<textarea class="form-control" id="reviewreason" name="reviewreason" placeholder="Type your description here"></textarea> 
							</div>
						</div>
						<div class="col-md-6 up1" style="margin-left: 538px;margin-top: -165px;">
							<h4 class="card-title">Photo</h4>
							<div class="form-group">
								<div>									
									<a href="<?php echo $opphotoidurl; ?>" target="_blank"><img src="<?php echo $opprofileimg; ?>" class="photo_image" width="100"></a>
								</div>
								<input type="file" id="file_2" class="photo_file">
								<label for="file_2" class="choose_file">Choose File</label>
								<input type="hidden" name="image" class="photo" value="<?php //echo $opfile2; ?>">
								<p>(Image/File Size Smaller than 5mb)</p>
							</div>
						</div>
						<div class="row text-right">
							<input type="hidden" id="id" name="id" class="id" value="<?php echo $result['id']; ?>">
							<input type="hidden" id="plumber_id" name="plumber_id" class="plumber_id" value="<?php echo $result['user_id']; ?>">
							<input type="hidden" id="auditor_id" name="auditor_id" class="auditor_id" value="<?php echo $result['auditorid']; ?>">
							<button type="submit" name="submit" class="btn btn-primary">Submit</button>
						</div>
					</div>
				</div>
			</form>			
		</div>
	</div>
</div>		
<?php endif;?>
<div class="row <?php echo $displaynone;?>">
	<div class="col-12">
		<div class="card">					
			<h4 class="card-title">Auditor Report</h4>
			<div class="row form-group">
				<div class="col-md-12">
					<div class="table-responsive">
						<table class="table table-bordered parenttable">
							<thead>
								<tr>
									<th>#</th>
									<th>Description</th>
									<th>Image</th>									
									<th>Review Detail</th>
								</tr>
							</thead>
							<tbody class="parenttablebody">
								<?php 
									if(!empty($reports)):
										$i=1;$k=0;
										foreach ($reports as $key => $report):
										?>
											<tr class="parenttablecontent">
												<td><?php echo $i;?></td>
												<td><?php echo $report['comments'];?></td>
												<td><?php echo ($report['file'] != '') ? ('<img src="'.$filepath1.$report['file'].'" width="50px" height="50px">'):'';?></td>
												<td><a href='javascript:void(0);' class='cocaccordion' data-index="<?php echo $k; ?>"><i class='fa fa-caret-up caretup'></i><i class='fa fa-caret-down caretdown displaynone'></i></a></td>
											</tr>
											<tr class="childrow" id="childrow<?php echo $k; ?>">
												<td colspan="4">
													<?php //echo $report['review_id'];?>
													<div class="childwrapper" style="max-height: 350px;overflow: auto;">
														<table class="childtable tablestripe">
															<thead>
																<tr>
																	<th>#</th>
																	<th>Statement</th>
																	<!--<th style="min-width:360px!important;">Comments</th>-->
																	<th>SANS/Regulation/Bylaw Reference</th>
																	<th>Knowledge Reference link</th>
																	<!--<th>Images</th>-->
																	<th>Performance Points</th>
																	<th>Refix Status</th>
																</tr>
															</thead>
															<tbody>
																<?php 
																	$reported_review = explode(',',$report['review_id']);
																	if(!empty($reviewlist)):
																		$j=1;
																		foreach ($reviewlist as $key => $review):
																			if(in_array($review['id'],$reported_review)):
																			?>
																			<tr>
																				<td><?php echo $j;?></td>
																				<td><?php echo $review['statementname'];?></td>
																				<?php /* ?><td><?php echo $review['comments'];?></td><?php */ ?>
																				<td><?php echo $review['reference'];?></td>
																				<td><?php echo $review['link'];?></td>
																				<?php /* ?><td><?php echo $review['file'];?></td><?php */ ?>
																				<td><?php echo $review['point'];?></td>
																				<td><?php echo ($review['status']=='0') ? 'InComplete':'Complete';?></td>
																			</tr>
																			<?php
																			$j++;
																			endif;
																		endforeach;
																	else:
																		echo '<tr class="reviewnotfound"> <td colspan="6">No Record Found</td></tr>';
																	endif;
																?>						
															</tbody>
														</table>
													</div>												
												</td>
											</tr>
										<?php
										$i++;$k++;
										endforeach;
									else:
										echo '<tr class="reviewnotfound"> <td colspan="4">No Record Found</td></tr>';
									endif;
								?>								
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>	
<script>
$(function(){

	$('#commentSection').hide();

	var reviewpath 	= '<?php echo $reviewpath; ?>';
	var pdfimg		= '<?php echo $pdfimg; ?>';


	fileupload([".photo_file", "./assets/uploads/auditor/statement/", ['jpg','gif','jpeg','png','pdf','tiff']], ['.photo', '.photo_image', reviewpath, pdfimg]);
	
	validation(
		'.form',
		{
			reviewreason : {
				required	: true
			}
		},
		{
			reviewreason 	: {
				required	: "Please enter description."
			}
		}
	);
});

$(document).on('click', '.cocaccordion', function(){

		var _this					= $(this);
		var rowindex				= $(this).parent().parent().attr('data-index');
		var userid 					= $(this).attr('data-user-id');
		var coc_count 				= $(this).attr('data-coc-count');
		var max_allocate_plumber 	= $('#max_allocate_plumber').val();		

		_this.parent().parent().toggleClass("open").next(".childrow").toggleClass("open");		

		if(_this.parent().parent().hasClass("open")){
			_this.parent().find('.fa-caret-down').removeClass('displaynone');
			_this.parent().find('.fa-caret-up').addClass('displaynone');
		}else{
			_this.parent().find('.fa-caret-down').addClass('displaynone');
			_this.parent().find('.fa-caret-up').removeClass('displaynone');
		}

		$(document).find('#childrow'+rowindex+' .removecoc').remove();
});	

// Checkbox checked
function checkcheckbox()
{
   // Total checkboxes
   var length = $('.review').length;

   // Total checked checkboxes
   var totalchecked = 0;
   $('.review').each(function(){
      if($(this).is(':checked')){
         totalchecked+=1;
      }
   });
   
   // Checked unchecked checkbox
   if(totalchecked > 0){
      $("#commentSection").show();
   }else{
      $('#commentSection').hide();
   }
}
</script>

