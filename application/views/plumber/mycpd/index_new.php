<?php

$cpd_id 				= isset($result['id']) ? $result['id'] : '';
$user_id 				= isset($result['user_id']) ? $result['user_id'] : $id;
$reg_number 			= isset($result['reg_number']) ? $result['reg_number'] : $user_details['registration_no'];
$name_surname 			= isset($result['name_surname']) ? $result['name_surname'] : $user_details['name'].' '.$user_details['surname'];
$cpd_activity 			= isset($result['cpd_activity']) ? $result['cpd_activity'] : '';
$cpd_start_date 		= isset($result['cpd_start_date']) ? date("d-m-Y",strtotime($result['cpd_start_date'])) : '';
$comments 				= isset($result['comments']) ? $result['comments'] : '';
$admincomments 			= isset($result['admin_comments']) ? $result['admin_comments'] : '';
$points 				= isset($result['points']) ? $result['points'] : '';
$cpd_stream 			= isset($result['cpd_stream']) ? $result['cpd_stream'] : '';
$status 				= isset($result['status']) ? $result['status'] : '';
$admin_comments 		= isset($result['admin_comments']) ? $result['admin_comments'] : '';

$cpdtype_id 			= isset($result['cpdtype_id']) ? $result['cpdtype_id'] : '';

$streamname 			= isset($strem_id) ? $strem_id : '';


$profileimg 			= base_url().'assets/images/profile.jpg';
$profileimg_ad 			= base_url().'assets/images/profile.jpg';
$pdfimg 				= base_url().'assets/images/pdf.png';
$image 					= isset($result['file1']) ? $result['file1'] : '';
$image_ad 				= isset($result['file2']) ? $result['file2'] : '';
$filepath 				= base_url().'assets/uploads/cpdqueue/';

$filepathcpd = (isset($result['file1']) && $result['file1'] != '') ? $filepath : base_url() . 'assets/uploads/cpdqueue/profile.jpg';

$filepath1				= (isset($result['file1']) && $result['file1']!='') ? $filepath.$result['file1'] : base_url().'assets/uploads/cpdqueue/profile.jpg';

$filepath_ad				= (isset($result['file2']) && $result['file2']!='') ? $filepath.$result['file2'] : base_url().'assets/uploads/cpdqueue/profile.jpg';

$heading 				= isset($result['id']) ? 'Submit' : 'Submit';

	if($image!=''){
		$explodefile2 	= explode('.', $image);
		$extfile2 		= array_pop($explodefile2);
		$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath1;
	}else{
		$photoidimg 	= $profileimg;
	}

	if($image_ad!=''){
		$explodefile_ad 	= explode('.', $image_ad);
		$extfile_ad 		= array_pop($explodefile_ad);
		$photoidimg2 		= (in_array($extfile_ad, ['pdf', 'tiff'])) ? $pdfimg : $filepath_ad;
	}else{
		$photoidimg2 	= $profileimg_ad;
	}

	$reward_colors = [
			    'blue' 		=> '#2babdb',
			    'bronze' 	=> '#d67d02',
			    'silver' 	=> '#b4b6bb',
			    'gold' 		=> '#ffcd00',
			    'diamond' 	=> '#d1e7ed'
			];

	$nextlevelcolor = '#f4f4f4';$curlevelcolor = '#48bade';
	$curKey = array_search($user_details['cpd_rewards_id'],array_column($rewards,'reward_id'));
	$curRewardLevel = strtolower($rewards[$curKey]['reward_level']);
	$curlevelcolor = $reward_colors[$curRewardLevel];

	$max_reward_point = 0;
	if(!empty($rewards))
	{	
		$i=0;	
		foreach($rewards as $reward)
		{
			$max_reward_point = $user_details['cpd_rewards_point'];
			if($user_details['cpd_rewards_point'] < $reward['points'])
			{
				$max_reward_point =  $reward['points'];
				$nextlevelcolor = $reward_colors[strtolower($reward['reward_level'])];
				break;
			}
			if($i=='4')
			{
				$max_reward_point =  $reward['points'];
				$nextlevelcolor = $reward_colors['diamond'];
			}
			$i++;	
		}
	}

	$percentage = 0;
	if($max_reward_point > 0)
		$percentage = number_format((($user_details['cpd_rewards_point']/$max_reward_point)*100), 2, '.', '');	
?>
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">My CPD</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'plumber/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">My CPD</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 col-lg-5">
						<div class="performance-status">
		                   <h2>Performance Status</h2>
		                   <div class="perform-box">
		                   	<?php /* ?>role="progressbar" aria-valuenow="<?php echo $user_details['cpd_rewards_point'];?>" aria-valuemin="0" aria-valuemax="100" style="--value:<?php echo $user_details['cpd_rewards_point'];?>"<?php */ ?>
		                        <div class="perform-circle" style="display:none;">
		                                <?php $curKey = array_search($user_details['cpd_rewards_id'],array_column($rewards,'reward_id'));?>
				                         <img src="<?php echo base_url('assets/images/').strtolower($rewards[$curKey]['reward_level']).'.png';?>">
				                        <h5><span><?php echo $user_details['cpd_rewards_point'];?></span> <?php echo ucwords($rewards[$curKey]['reward_level']);?> </h5>
		                        </div>
		                        <div class="circular-progress">
	                      			<svg viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo $percentage;?>">
										<circle r="45" cx="50" cy="50" stroke="<?php echo $nextlevelcolor;?>" stroke-opacity="0.5" />
										<path class="meter" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="<?php echo $curlevelcolor;?>" />
										<text x="50" y="68" text-anchor="middle" dominant-baseline="central"><?php echo $user_details['cpd_rewards_point'];?></text>
										<text x="50" y="80" text-anchor="middle" dominant-baseline="central"><?php echo ucwords($rewards[$curKey]['reward_level']);?></text>
										<image href="<?php echo base_url('assets/images/').strtolower($rewards[$curKey]['reward_level']).'.png';?>" width="40"  class="image" x="30" y="20"/>
									</svg>
								</div>
		                        <div class="perform-btn">
		                            <a href="<?php echo $this->config->item('cpd_external_links')['about_cpd'];?>" class="btn btn-info " target="_blank">About CPD</a>
		                            <a href="<?php echo $this->config->item('cpd_external_links')['rewards_benefits'];?>" class="btn btn-info " target="_blank">Rewards & Benefits</a>
		                        </div>
		                    </div>
		              	</div>						
					</div>
					<div class="col-md-12 col-lg-7">
						<div class="premium-grid">
							<?php 
								if(!empty($rewards))
								{
									$user_details['cpd_rewards_point'] = ($user_details['cpd_rewards_point']!='') ? $user_details['cpd_rewards_point']:0;			
									foreach($rewards as $reward)
									{
										echo '<div class="premium-list">';
										echo '<img src="'.base_url('assets/images/').strtolower($reward['reward_level']).'.png'.'">';
										echo '<h3>'.ucwords($reward['reward_level']).'</h3>';
										echo '<span class="premium-number">'.$reward['points'].'</span>';
										echo (($user_details['cpd_rewards_point'] >= $reward['points']) ? '<h5><span class="acheived-color">Achieved</span></h5>': ('<h5>'.(($reward['points']-$user_details['cpd_rewards_point']).'<em>points to </em>'.$reward['reward_level'])).'</h5>');
										echo '</div>';
									}
								}
							?>
						</div>						
					</div>
				</div>
				<!-- Performance Status Row Div End -->
				<div class="active-cpd-points">
					<div class="row">							
						<div class="col-md-12 col-lg-<?php echo (($pagestatus!='1') ? '12':'8');?>">
							<div class="cpd-points-cnt">
								<h5>
									Active CPD Points
									<?php if($pagestatus!='2'):?>
									<span><a href="<?php echo base_url('plumber/mycpd/index/index/2'); ?>">Browse more points <i class="fas fa-arrow-right"></i> </a></span>
									<?php endif;?>
								</h5>										
								<div class="table-responsive">
									<table class="table datatables cpdtable">
										<thead>
											<tr>
												<th class="cpd-act-date"><span>Date</span></th>
												<th><span>Activty</span></th>		
												<th><span>Comments</span></th>
												<th>Attachment</span></th>				
												<th><span>Points</span></th>								
												<th><span>Weighting<i class="fa fa-question-circle"  data-placement="top" data-toggle="tooltip" title="The value that your CPD points contribute to your CPD Rewards level"></i>&nbsp; </span></th>								
												<th><span>Status</span></th>
											</tr>
										</thead>
									</table>
								</div>												
							</div>	
							<a href="<?php echo base_url('plumber/mycpd/index'); ?>" class="custom-back" style="float: right;<?php echo (($pagestatus!='2') ? 'display:none;':'');?>">Back</a>					
						</div>
						<div class="col-md-12 col-lg-4" <?php echo (($pagestatus!='1') ? 'style="display:none;"':'');?>>
							<div class="submit-cpd-box">
								<h2>Submit CPD Activity</h2>
								<div class="submit-cpd-cnt">
									<form class="form submit-cpd-form" method="post" enctype="multipart/form-data">
										<div class="form-group">
												<div class="customdropdownarrow">
													<input type="text" class="form-control" id="activity" name="activity" placeholder = "Type CPD Activity*" <?php echo (($status=='1' || $status=='2') ?"readonly":'onclick="search_activity();"');?> autocomplete="off" onkeyup="search_activity(this.value);" value="<?php echo $cpd_activity; ?>">
												</div>
												<input type="hidden" id="activity_id_hide" name="activity_id_hide" value="<?php echo $cpdtype_id; ?>">
												<div id="activity_suggesstion" style="display: none;"></div>
										</div>
										<div class="form-group">
											<input type="text" <?php echo (($status=='1') ? "readonly":''); ?> autocomplete="off" class="form-control" id="startdate" name="startdate" placeholder="Date activity took place on" value="<?php echo $cpd_start_date; ?>">
										</div>
										<div class="form-group">
											<textarea class="form-control" <?php echo (($status=='1') ? "readonly":''); ?> id="comments" placeholder="Comments" name="comments" ><?php echo $comments; ?></textarea>
										</div>
										<div class="form-group">
											<div class="dropzone dropzone-default dropzone-success dz-clickable" id="file_dropzone" action="">
									        	<div class="dz-message needsclick">
									        		Drop your files here or <span>Select A File</span>
									            </div>
									        </div>
										    <div class="dropzone-previews" id="preview-template"></div>
										</div>
										<!-- Hidden Fields -->
										<input type="hidden" name="image" id="image" value="" />
										<input type="hidden" name="attachment" id="attachment">	
										<input type="hidden" id="points" name="points" value="<?php echo $points; ?>">
										<input type="hidden" id="cpdstream" name="cpdstream" value="<?php echo $streamname; ?>">
										<input type="hidden" id="hidden_stream_id" name="hidden_stream_id" value="<?php echo $cpd_stream; ?>">
										<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
										<input type="hidden" name="cpd_id" value="<?php echo $cpd_id; ?>">
										<input type="hidden" id="name_surname" name="name_surname" value="<?php  echo $name_surname; ?>">
										<input type="hidden" id="hidden_regnumber" name="hidden_regnumber" value="<?php echo $reg_number; ?>">	
										<div class="form-group cpd-declare">
											<div class="custom-control custom-checkbox">
                                				<input type="checkbox" class="custom-control-input" <?php if ($status=='0') { echo "checked='checked'"; } ?> name="declaration" id="declaration"  value="1">
												<label class="custom-control-label" for="declaration">I declare that the information contained in this CPD Activity form is complete, accurate and true. I further declare that I understand that I must keep verifiable evidence of all my CPD Activities for at least two years, as the PIRB may conduct a random audit of my activities, which would require me to submit the evidence to the PIRB.</label>
                          					</div>                                 
                        				</div>  
                         				<p class="cpd-error-message">Note: Your CPD activities will be sent to the PIRB for approval, this process could take up to 5 days.</p>
			                        	<?php if ($status!='1') { ?>
										<div class="cpd-sub-btn">							
											<?php if ($status!='0') { ?>
											<button type="submit" id="addupdate1" name="submit" value="save" class="subBtn cpd-save">Save</button>
											<?php } ?>
											<button type="submit" id="addupdate" name="submit" value="submit" class="subBtn cpd-subit"><?php echo $heading; ?></button>
										</div>
										<?php } ?>
									</form>
								</div>
							</div>
						</div>
					</div>				
				</div>		
			</div>
		</div>
	</div>
</div>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<!--<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />-->
<script>
	Dropzone.autoDiscover = false;

  	$('#file_dropzone').dropzone({
        url: "<?php echo base_url()."ajax/index/ajaxfileupload1"; ?>",
        paramName: "file", // The name that will be used to transfer the file
        uploadMultiple: true,
				parallelUploads: 5,
        maxFiles: 5,
        maxFilesize: 2, // MB
        clickable: '.dz-clickable',
        //addRemoveLinks: true,
        acceptedFiles: "image/jpeg,image/png,image/jpg,application/pdf",
       	thumbnailWidth:"50",
       	thumbnailHeight:"50",
       	thumbnail: function(file, dataUrl) {       		
		    // Display the image in your file.previewElement
		},
        previewsContainer: ".dropzone-previews",
        previewTemplate: '<div class="dz-preview dz-image-preview"><div class="dz-image"><img data-dz-thumbnail="" alt="" src=""><a class="dz-remove" href="javascript:undefined;" data-dz-remove=""><img src="<?php echo base_url('assets/images/close-icon.svg');?>" alt="Click me to remove the file."/></a></div><div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div><div class="dz-error-message"><span data-dz-errormessage=""></span></div></div>',
        autoProcessQueue: false,        
    	init: function() {    	
    			var myDropzone = this;	   

					$(".form").submit(function(e) {
			        e.preventDefault();
			        e.stopPropagation();
			        if($(".form").valid())
			        {
			        	myDropzone.processQueue();
			        }

			    });
       		
       			this.on('addedfile', function(file) {
				    var ext = file.name.split('.').pop();
				    var newimage = file.name;
			        var previewImg = file.previewElement.querySelector('img');
			        if(ext=='pdf')
			        {
				      	newimage = "<?php echo base_url('assets/images/pdf-icon.svg');?>"; 
				    }
				    else if(ext == 'png')
				    {
				    	newimage = "<?php echo base_url('assets/images/png-icon.png');?>"; 
				    }
				    else if((ext == 'jpg') || (ext == 'jpeg'))
				    {
				    	newimage = "<?php echo base_url('assets/images/jpg-icon.png');?>"; 
				    }	
				    previewImg.src = newimage;
	    			previewImg.width = 50;
	    			previewImg.height = 50;				    
				});

		    	this.on("sendingmultiple", function(file, xhr, formData) {
			   		var data = $('.form').serializeArray();
			   		formData.append('type', 'jpg|gif|jpeg|png|tiff|tif|pdf');
		          	formData.append('path', 'assets/uploads/cpdqueue');
		          	console.log(file);   	                       
			    });		    
	    		this.on("maxfilesexceeded", function(file){
            		alert("Maximum allowed 5 image/document!");
            		myDropzone.removeFile(file);
        		});
	 			this.on("successmultiple", function(files,response) {
			 		if(response)
			 		{						 				
			 				var retunrVal = jQuery.parseJSON(response);
			 				$('#image').val(retunrVal.success); 						 			       	
			 		}
			 	});	 
			},
		  	queuecomplete: function(file, response){
		      	$(".form").unbind('submit').submit();
		      	if($(".form").valid())
		      	{
			      		var curSubmit = $(".curClick").attr('value');
			      		$('#addupdate').after('<input type="hidden" name="submit_type" id="submit_type" value="'+curSubmit+'"/>');
			      		$(".curClick").click();	      		
			      		if(curSubmit=='submit')
			      		{
			      			$('#addupdate').prop('disabled', false).css('opacity','unset');
			      		}
			      		$(".curClick").click();
			      		$('#addupdate').prop('disabled', true).css('opacity','0.4');
		      	}
			},
	  });
</script>
<script>
	/* Circular Progress Bar */
	var meters = document.querySelectorAll('svg[data-value] .meter');
	meters.forEach((path) => {
	  	var length = path.getTotalLength();  
	    var value = parseInt(path.parentNode.getAttribute('data-value'));
	  	var to = length * ((100 - value) / 100);
	  	path.getBoundingClientRect();
	  	path.style.strokeDashoffset = Math.max(0, to);   
	});

	$(function()
	{
		var pagestatus = '<?php echo $pagestatus;?>';
		
		$('#addupdate').prop('disabled',true).css('opacity','0.4');
		
		if($('#declaration').is(':checked')){
			$('#addupdate').prop('disabled', false).css('opacity','unset');
		}else{
			$('#addupdate').prop('disabled', true).css('opacity','0.4');
		}

		var click_count = 0;
		$('#declaration').on('click',function(){
			click_count += 1;
			if($(this).is(':checked')){
				$('#addupdate').prop('disabled', false).css('opacity','unset');
			}else{
				$('#addupdate').prop('disabled', true).css('opacity','0.4');
			}	
		});

		var filepath 	= '<?php echo $filepath; ?>';
		var pdfimg		= '<?php echo $pdfimg; ?>';

		fileupload1(['image', ['jpg','gif','jpeg','png','pdf','tiff','tif'], 'multiple', "assets/uploads/cpdqueue"], ['.imageappend', 'image', ['<?php echo $image; ?>', '<?php echo $filepathcpd; ?>']]);
		
		var options = {
			lengthchange: ((pagestatus != '2') ?  '0' : true),
			search: ((pagestatus != '2') ?  '0' : true),
			url 	: 	'<?php echo base_url()."plumber/mycpd/index/DTCpdQueue"; ?>',			
			columns : 	[
				{ "data": "date" },
				{ "data": "acivity" },
				{ "data": "comments" ,visible:((pagestatus != '2') ?  false : true)},
				{ "data": "attachment",visible:((pagestatus != '2') ?  false : true),orderable:false },	
				{ "data": "points" },			
				{ "data": "weighting"},			
				{ "data": "status" }
			],
			data : {pagestatus : '<?php echo $pagestatus; ?>',user_id : '<?php echo $id; ?>'},
			sort :	'0',
			order: [3,((pagestatus != '2') ?  'asc' : 'desc')],
			rowid: 'row_id',	
		};

		ajaxdatatables('.datatables', options);
		
		$(document).on('click','.cpdtable tbody tr', function(e){
			var rowItemId =  $(this).attr('id');
			$(location).attr('href', "<?php echo base_url().'plumber/mycpd/index/index/';?>"+pagestatus+'/'+rowItemId);
		});

		validation(
			'.form',
			{				
				activity_id_hide : {
					required	: true,
				},
				startdate : {
					required	: true,
				},	
				attachment : {
					required	:  {
						depends: function (element) {
							return $(".dropzone-previews").find('div').length == 0;
						}
					},
				},

			},
			{
				activity_id_hide 	: {
					required	: "Activity field is required & choose correct option."
				},
				startdate 	: {
					required	: "Activity date is required."
				},	
				attachment : {
					required	: "Image is required."
				},		
			},
			{
				ignore : []
			}
		);			
	});

	$('#activity').focusout(function(){
		setTimeout(function(){ $('#activity_suggesstion').hide(); }, 500);			
	});

	$('.form').submit(function(){
		$('#duplicatesubmit').remove();
		if(!$(this).valid()){
			if($('#activity_id_hide').hasClass('error_class_1')){
				$('#activity').val('');
			}
		}
		else
		{
			$('#addupdate').prop('disabled', true).css('opacity','0.4');
			$('#addupdate').after('<input type="hidden" name="submit" id="duplicatesubmit" value="submit"/>');
		}
	});

	$(document).ready(function() {		
		datepicker('#startdate', ['enddate']);
	});

  // Search activity
	var req2 = null;
	function search_activity(value='')
	{
		$("#activity_suggesstion").html('');
		$("#points, #cpdstream, #activity_id_hide").val('');
		req2 = $.ajax({
			type: "POST",
			url: '<?php echo base_url()."plumber/mycpd/index/activityDetails"; ?>',
			data: {'search_keyword' : value},    
			async:false,    
			beforeSend: function(){
			},
			success: function(data)
			{          	
					$("#activity_suggesstion").html('');
					$("#points").val('');
					$("#cpdstream").val('');
					$("#activity_suggesstion").show();      	
					$("#activity_suggesstion").html(data);			
					$("#activity").css("background","#FFF");
			}
		});
	}

	function selectActivity(activity,id,strt_date,streams,cpdPoints,streamID) 
	{
		$("#activity").val(activity);
		$("#points").val(cpdPoints);
		$("#cpdstream").val(streams);
		$("#activity_id_hide").val(id);
		$("#hidden_stream_id").val(streamID);
		$("#activity_suggesstion").hide();
	}

	// Delete	
	$(document).on('click', '.delete', function(){
		var action 	= 	'<?php echo base_url().'admin/cpd/cpdtypesetup'; ?>';
		var data	= 	'\
		<input type="hidden" value="'+$(this).attr('data-id')+'" name="id">\
		<input type="hidden" value="2" name="status">\
		';
		sweetalert(action, data);
	});
	
	$('.form').submit(function(){
		var stream = $("#hidden_stream_id").val();
		if($.inArray(stream, ['1','2','3']) !== -1){}else{
			$("#points, #cpdstream, #activity_id_hide").val('');
			$('.form').valid();
			return false;
		}
	});

	$('.subBtn').on('click',function(){
		$('.subBtn').removeClass('curClick');
		$(this).addClass('curClick');
	});
</script>
