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

$filepath1				= (isset($result['file1']) && $result['file1']!='') ? $filepath : base_url().'assets/uploads/cpdqueue/profile.jpg';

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
	$dropimages=[];
	if(!empty($result['file1']))
	{
		$file1Images = explode(',',$result['file1']);
		foreach($file1Images as $file)
		{
			$url = $filepath.$file;
			$name = basename($url);
			$strFormat = base64_encode($url);
			$ext = pathinfo($url, PATHINFO_EXTENSION);

			$newimage = $url;

		 	if($ext=='pdf')
	        {
		      	$newimage = base_url('assets/images/pdf-icon.svg'); 
		    }
		    elseif($ext == 'png')
		    {
		    	$newimage = base_url('assets/images/png-icon.png'); 
		    }
		    elseif(($ext == 'jpg') || ($ext == 'jpeg'))
		    {
		    	$newimage = base_url('assets/images/jpg-icon.png');
		    }	

			$dropimages[] = [
					'url'		=> $newimage,
					'name'		=> $name,
					'filename'	=> $file,
					'strFormat'	=> $strFormat,
					'ext'		=> $ext,
					'image'		=> $url
				];
			
			
		}
	}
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
				<form class="form" method="post" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-12 col-lg-6 form-group">
	                        <h2><?php echo $cpd_activity; ?></h2>
	                        <input type="hidden" id="activity_id_hide" name="activity_id_hide" value="<?php echo $cpdtype_id; ?>">		
							<input type="hidden" id="activity" name="activity" value="<?php echo $cpd_activity; ?>">
	                    </div>
	                    <div class="col-md-12 col-lg-6 form-group">
	                        <input type="text" <?php echo (($status=='1') ? "readonly":''); ?> autocomplete="off" class="form-control" id="startdate" name="startdate" placeholder="Enter Start Date *" value="<?php echo $cpd_start_date; ?>">
	                    </div>
	                </div>
	                <div class="row">						
						<div class="col-md-12">	
							<div class="business-cnt">					
								<div class="form-group">
									<textarea class="form-control" <?php if ($status=='1') {
										echo "readonly";
									} ?> id="comments" rows="4" cols="50"  placeholder="Enter Comments" name="comments" ><?php echo $comments; ?></textarea>
								</div>
							</div>
							<?php if ($status!='1') { ?>						
							<div class="form-group">
								<div class="dropzone dropzone-default dropzone-success dz-clickable" id="file_dropzone" action="" style="background-color: #FFFFFF;">
						        	<div class="dz-message needsclick">
						        		Drop your files here or <span>Select A File</span>
						            </div>
						        </div>
						    	<div class="dropzone-previews"></div>
							</div>		
							<?php } 
								else
								{  
									if(!empty($dropimages)) 
									{ 
										echo '<div class="drag-drop-image">';
										foreach($dropimages as $images)
										{
											$icon = $images['url'];
											if($images['ext']=='pdf')
												$icon = base_url('assets/images/pdf-icon.svg');
											elseif($images['ext'] == 'png')
												$icon = base_url('assets/images/png-icon.svg');
											elseif(($images['ext'] == 'jpg') || ($images['ext'] == 'jpeg'))
												$icon = base_url('assets/images/jpg-icon.svg');

											$target = ($images['ext']=='pdf') ? 'target="_blank"':'';
											
											echo '<a data-lightbox="img" href="'.$images['image'].'" '.$target.'><img src="'.$icon.'" width="50" heigth="50"></a>';
										}
										echo '</div>';
									}
								}
							?>								
							<!-- Hidden Fields -->
							<input type="hidden" name="image" id="image" value="<?php echo $image;?>" />
							<input type="hidden" name="attachments" id="attachments" value="">	
							<input type="hidden" id="points" name="points" value="<?php echo $points; ?>">
							<input type="hidden" id="cpdstream" name="cpdstream" value="<?php echo $streamname; ?>">
							<input type="hidden" id="hidden_stream_id" name="hidden_stream_id" value="<?php echo $cpd_stream; ?>">
							<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
							<input type="hidden" name="cpd_id" value="<?php echo $cpd_id; ?>">
							<input type="hidden" id="name_surname" name="name_surname" value="<?php  echo $name_surname; ?>">
							<input type="hidden" id="hidden_regnumber" name="hidden_regnumber" value="<?php echo $reg_number; ?>">	
							<!-- PIRB OFFICE SECTION -->
							<?php if ($status=='1' || $status=='2'): ?>
							<div class="form-group cpd-approval-status">
								<h3>CPD Activity Approval Status:</h3>
			                    <input type="checkbox" id="approved" name="approved" value="approved" <?php echo (($status==1) ? 'checked="checked"':'class="disable"'); ?> disabled>
			                    <label  <?php echo (($status==1) ? '':'class="disable"'); ?>> Approved</label> 
			                    <input type="checkbox" id="rejected" name="rejected" value="rejected" <?php echo (($status==2) ? 'checked="checked"':'class="disable"'); ?> disabled>
			                    <label <?php echo (($status==2) ? '':'class="disable"'); ?>> Rejected</label>
							</div>
							<div class="admin-comments">
		                    	<p>Admin Comments:</p>
		                    	<textarea class="form-control" <?php echo (($status=='1' || $status=='2' || $status=='3') ?  'readonly':'');?> id="admincomments" placeholder="Enter Comments" name="admincomments" ><?php echo $admincomments; ?></textarea>
		                    	<?php 
		                    		if(!empty($image_ad)){ 
		                    			$ext = pathinfo($image_ad, PATHINFO_EXTENSION);
		                    	?>
		                    	<a href="<?php echo $filepath.$image_ad;?>"><img src="<?php echo base_url().'assets/images/'.$ext.'.png';?>"></a>
		                    	<?php } ?>
		                    </div>
							<?php endif; ?>
							<!-- PIRB OFFICE SECTION END -->
							<?php //echo (($status=='3' || $status=='0') ? '':'style="display:none;');?>
							<div class="form-group col-md-12 cpd-declare" <?php echo (($status!='1') ? '':'style="display:none;');?>>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" class="custom-control-input" <?php if ($status=='0') { echo "checked='checked'"; } ?> name="declaration" id="declaration"  value="1">
									<label class="custom-control-label" for="declaration">I declare that the information contained in this CPD Activity form is complete, accurate and true. I further declare that I understand that I must keep verifiable evidence of all my CPD Activities for at least two years.</label>
								</div>
							</div>
							<p class="col-md-12 cpd-error-message" <?php echo (($status=='3' || $status=='0' ) ? '':'style="display:none;"');?> >Note: Your CPD activities will be sent to the PIRB for approval, this process could take up to 5 days.</p>
						</div>
					</div>
					<div class="cpd-sub-btn">
						<?php /* ?><div class="row  col-lg-12">	
							<div class="col-lg-<?php echo ($status=='1') ? '11':(($status=='2'  || $status=='0') ? '9': '7'); ?>"></div>						
							<div class="col-lg-<?php echo ($status=='1') ? '1':(($status=='2' || $status=='0') ? '3': '5'); ?>">
								<a href="<?php echo base_url('plumber/mycpd/index'); ?>" class="custom-back back" style="margin-top: 0px;">Back</a>
								<?php if ($status!='1') { ?>
								<?php if ($status=='3') { ?>
									<button type="submit" id="addupdate1" name="submit" value="save" class="cpd-save subBtn">Save</button>
								<?php } ?>
								<button type="submit" id="addupdate" name="submit" value="submit" class="cpd-subit subBtn"><?php echo $heading; ?></button>	
							<?php } ?>
							</div>
							<br>
						</div><?php */ ?>
						<div class="row  col-lg-12">
							<div class="col-lg-<?php echo ($status=='1') ? '12':'9'; ?>">
								<a href="<?php echo base_url('plumber/mycpd/index'); ?>" class="custom-back back" style="margin-top: 0px;<?php echo ($status=='1') ? 'float: right;':''; ?>">Back</a>
							</div>	
							<?php if ($status!='1') { ?>
							<div class="col-lg-<?php echo ($status=='1') ? '0':'3'; ?>">	
								<?php if ($status=='3') { ?>
									<button type="submit" id="addupdate1" name="submit" value="save" class="cpd-save subBtn">Save</button>
								<?php } ?>
								<button type="submit" id="addupdate" name="submit" value="submit" class="cpd-subit subBtn"><?php echo $heading; ?></button>	
							<?php } ?>
							</div>
						</div>
					</div>								
				</form>		
			</div>
		</div>
	</div>
</div>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<!--<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />-->

<script>
	var exist_file = '';var removed='';
	var dropimages = JSON.parse('<?php echo json_encode($dropimages);?>');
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
       	console.log(file) ;
		    var ext = file.name.split('.').pop();
			var newimage = file.name;

			var filesrc = '<?php echo $filepath;?>'+file.name;
			/*if(file.upload)
				var filesrc = dataURL;*/
		    
		    /*file.previewElement.querySelector('a').href=filesrc;*/

		    if(file.upload)
				file.previewElement.querySelector('a').href="javascript:(0);";
			else
				file.previewElement.querySelector('a').href=filesrc;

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

		},
        previewsContainer: ".dropzone-previews",
        previewTemplate: '<div class="dz-preview dz-image-preview"><div class="dz-image"><a data-lightbox="img" href=""><img data-dz-thumbnail="" alt="" src=""></a><a class="dz-remove" href="javascript:undefined;" data-dz-remove=""><img src="<?php echo base_url('assets/images/close-icon.svg');?>" alt="Click me to remove the file."/></a></div><div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div><div class="dz-error-message"><span data-dz-errormessage=""></span></div></div>',
        autoProcessQueue: false,
        init: function() {    	
	    	var myDropzone = this;
	    	var count= myDropzone.files.length;    	
	    	var processing = false;

			$(".form").submit(function(e) {
				if($(".form").valid())
				{
					var curImageFiles = myDropzone.files.length;
					if(curImageFiles>0)
					{						
						e.preventDefault();
						e.stopPropagation();
						myDropzone.processQueue();
					}
					else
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
				}				
		    });

		    $.each(dropimages, function(key,value) {
                var mockFile = { name: value.name, size: 1024, status: Dropzone.QUEUED, existingfile:true };//accepted: true,
               
                myDropzone.displayExistingFile(mockFile, value.url);
                count = count+1; 
            });
            myDropzone.options.maxFiles = myDropzone.options.maxFiles - count;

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

            this.on("removedfile", function(file) 
	      	{
	      		if(file.existingfile==true)
	      		{
	      			var imageVal = $('#image').val();
	      			var curVal = imageVal.replace(file.name,'');
	      			var curVal = curVal.replace(',,',',');
		 			var curVal = curVal.replace(/^,/, '');
		 			var curVal = curVal.replace(/,\s*$/, "");


	      			$('#image').val(curVal);	

	      			myDropzone.options.maxFiles = myDropzone.options.maxFiles + 1;
	      		}
	        });

	    	this.on("sendingmultiple", function(file, xhr, formData) {
		   		var data = $('.form').serializeArray();
		   		formData.append('type', 'jpg|gif|jpeg|png|tiff|tif|pdf');
	            formData.append('path', 'assets/uploads/cpdqueue');	                       
		    });		    
		    this.on("maxfilesexceeded", function(file){
	            alert("Maximum allowed 5 image/document!");
	            myDropzone.removeFile(file);
	        });	        
		 	this.on("successmultiple", function(files,response) {	
		 		if(response)
		 		{
		 			var retunrVal = jQuery.parseJSON(response);		
		 			var imageVal = $('#image').val();
		 			var images = imageVal;
		 			if(imageVal!='')	   		 				
		 				images = imageVal+','+retunrVal.success;
		 			else
		 				images= retunrVal.success;

		 			var images = images.replace(',,',',');
		 			var images = images.replace(/^,/, '');
		 			var images = images.replace(/,\s*$/, "");
		 			$('#image').val(images);		 			      	
		 		}
		 	}); 		 	
		 	this.on("queuecomplete", function(file, response){
		 		var curFiles = myDropzone.files.length;
		 		if(curFiles>0)
		 		{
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
			     }
	      	});	  	
		},	   
	});
</script>

<script>
	$(function()
	{		
		$('#addupdate').prop('disabled',true);
		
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
		
		
		validation(
			'.form',
			{			
				startdate : {
					required	: true,
				},	
				attachments : {
					required	:  {
						depends: function (element) {
							return $(".dropzone-previews").find('div').length == 0;
						}
					},
				},
			},
			{
				startdate 	: {
					required	: "Activity date is required."
				},	
				attachments :  {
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
	
	$( document ).ready(function() {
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
	        success: function(data){          	
	        	$("#activity_suggesstion").html('');
				$("#points").val('');
				$("#cpdstream").val('');
	        	$("#activity_suggesstion").show();      	
				$("#activity_suggesstion").html(data);			
				$("#activity").css("background","#FFF");
	        }
	    });		
	}

	function selectActivity(activity,id,strt_date,streams,cpdPoints,streamID) {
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
