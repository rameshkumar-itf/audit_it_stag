 <?php

    // echo "<pre>";print_r($result);die;

	$id 					= isset($result['cl_id']) ? $result['cl_id'] : '';

	$usertype 				= isset($result['u_type']) ? $result['u_type'] : '';

	

	$cocid 					= isset($result['id']) ? $result['id'] : '';	

	$cocallocatedby 		= isset($result['allocatedby']) ? $result['allocatedby'] : '';	

	$cocstatusid			= $result['coc_status'];                                           

	$cocstatus 				= isset($this->config->item('cocstatus')[$result['coc_status']]) ? $this->config->item('cocstatus')[$result['coc_status']] : '';

	$auditstatus 			= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';

	$coctypeid 				= $result['type'];

	$coctype 				= isset($this->config->item('coctype')[$result['type']]) ? $this->config->item('coctype')[$result['type']] : '';

	

	

	$allocationdate 		= isset($result['resellercreateddate']) && $result['resellercreateddate']!='1970-01-01' ? date('d-m-Y H:i:s', strtotime($result['resellercreateddate'])) : '';

	

	$plumberid 				= isset($result['u_id']) ? $result['u_id'] : '';

	$plumberregno 			= isset($result['plumberregno']) ? $result['plumberregno'] : $result['u_regno'];

	$plumbername 			= isset($result['u_name']) && ($usertype=='3' || $usertype=='6') ? $result['u_name'] : '';

	//$companyname 			= isset($result['resellercompany']) ? $result['resellercompany'] : (isset($result['plumbercompany']) ? $result['plumbercompany'] : '');

	$companyname 			= isset($result['resellercompany']) ? $result['resellercompany'] : (isset($result['plumbercompany']) ? $result['plumbercompany'] : (isset($result['company']) ? $result['company'] : ''));

	//$companyname 			= empty($companyname) ? $plumbername : $companyname;

	//echo $plumbername;

	$plumberstatus 			= isset($this->config->item('plumberstatus')[$result['u_status']])  && ($usertype=='3' || $usertype=='6')? $this->config->item('plumberstatus')[$result['u_status']] : '';

	

	$logdate 				= isset($result['cl_log_date']) &&  date('Y-m-d', strtotime($result['cl_log_date']))!='1970-01-01' ? date('d-m-Y', strtotime($result['cl_log_date'])) : '';

	$completiondate 		= isset($result['cl_completion_date']) && $result['cl_completion_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';

	$orderno 				= isset($result['cl_order_no']) ? $result['cl_order_no'] : '';

	$name 					= isset($result['cl_name']) ? $result['cl_name'] : '';

	$address 				= isset($result['cl_address']) ? $result['cl_address'] : '';

	$street 				= isset($result['cl_street']) ? $result['cl_street'] : '';

	$number 				= isset($result['cl_number']) ? $result['cl_number'] : '';

	$provinceid 			= isset($result['cl_province']) ? $result['cl_province'] : '';

	$cityid 				= isset($result['cl_city']) ? $result['cl_city'] : '';

	$suburbid 				= isset($result['cl_suburb']) ? $result['cl_suburb'] : '';

	$contactno 				= isset($result['cl_contact_no']) ? $result['cl_contact_no'] : '';

	$alternateno 			= isset($result['cl_alternate_no']) ? $result['cl_alternate_no'] : '';

	$logstatus 				= isset($result['cl_status']) ? $result['cl_status'] : '';

	

	$filepath				= base_url().'assets/uploads/coc/cocdetails/';

	$pdfimg 				= base_url().'assets/images/pdf.png';

	$profileimg 			= base_url().'assets/images/profile.jpg';

?>



<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">COC Details</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/cocstatement/cocdetails/index'; ?>">COC Details</a></li>

				<li class="breadcrumb-item active">View COC Details</li>

			</ol>

		</div>

	</div>

</div>

<?php echo $notification; ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<h4 class="card-title">COC Status</h4>

				<div class="row">

					<div class="col-md-6">

						<div class="form-group">

							<label>Certificate No</label>

							<input type="text" class="form-control" value="<?php echo $certificateno; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>CoC Type</label>

							<input type="text" class="form-control" value="<?php echo $coctype; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>CoC Status</label>

							<input type="text" class="form-control" value="<?php echo $cocstatus; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Audit Status</label>

							<input type="text" class="form-control" value="<?php echo $auditstatus; ?>" disabled>

						</div>

					</div>

				</div>

				

				<h4 class="card-title">Reseller Details</h4>

				<div class="row">

					<div class="col-md-6">

						<div class="form-group">

							<label>Company Name</label>

							<input type="text" class="form-control" value="<?php echo $companyname; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Date and Time of Allocation to Plumber</label>

							<input type="text" class="form-control" value="<?php echo $allocationdate; ?>" disabled>

						</div>

					</div>

				</div>

				

				<h4 class="card-title">Plumber Details</h4>

				<div class="row">

					<div class="col-md-6">

						<div class="form-group">

							<label>Registration Number</label>

							<input type="text" class="form-control" value="<?php echo $plumberregno; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Name and Surname</label>

							<input type="text" class="form-control" value="<?php echo $plumbername; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Current Status</label>

							<input type="text" class="form-control" value="<?php echo $plumberstatus; ?>" disabled>

						</div>

					</div>

				</div>

				

				

				<h4 class="card-title">COC Details</h4>

				<p><a target="blank" href="<?php echo base_url().'admin/cocstatement/cocdetails/index/viewcoc/'.$cocid.'/'.$plumberid; ?>">View COC Details in full</a></p>

				<div class="row">					

					<div class="col-md-12">

						<div class="form-group">

							<label>Date and Time of Logging COC</label>

							<input type="text" class="form-control" name="logdate" value="<?php echo $logdate; ?>" disabled>

						</div>

					</div>					

					<div class="col-md-6">

						<div class="form-group">

							<label>Certificate No</label>

							<input type="text" class="form-control" name="name" value="<?php echo $certificateno; ?>" disabled>

						</div>

					</div>					

					<div class="col-md-6">

						<div class="form-group">

							<label>Plumbing Work Completion Date</label>

							<div class="input-group">

								<input type="text" class="form-control completion_date" name="completion_date" data-date="datepicker" value="<?php echo $completiondate; ?>" disabled>

								<div class="input-group-append">

									<span class="input-group-text"><i class="icon-calender"></i></span>

								</div>

							</div>

						</div>

					</div>					

					<div class="col-md-12">

						<div class="form-group">

							<label>Owners Name</label>

							<input type="text" class="form-control" name="name" value="<?php echo $name; ?>" disabled>

						</div>

					</div>

					<div class="col-md-12">

						<div class="form-group">

							<label>Name of Complex/Flat (if applicable)</label>

							<input type="text" class="form-control" name="address" value="<?php echo $address; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Street</label>

							<input type="text" class="form-control" name="street" value="<?php echo $street; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Number</label>

							<input type="text" class="form-control" name="number" value="<?php echo $number; ?>" disabled>

						</div>

					</div>

					<div class="col-md-4">

						<div class="form-group">

							<label>Province</label>

							<?php

								echo form_dropdown('province', $province, $provinceid, ['id' => 'province', 'class'=>'form-control', 'disabled' => 'disabled']);

							?>

						</div>

					</div>

					<div class="col-md-4">

						<div class="form-group">

							<label>City</label>

							<?php 

								echo form_dropdown('city', [], $cityid, ['id' => 'city', 'class' => 'form-control', 'disabled' => 'disabled']); 

							?>

						</div>

					</div>

					<div class="col-md-4">

						<div class="form-group">

							<label>Suburb</label>

							<?php

								echo form_dropdown('suburb', [], $suburbid, ['id' => 'suburb', 'class'=>'form-control', 'disabled' => 'disabled']);

							?>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Contact Mobile</label>

							<input type="text" class="form-control" name="contact_no" id="contact_no" value="<?php echo $contactno; ?>" disabled>

						</div>

					</div>

					<div class="col-md-6">

						<div class="form-group">

							<label>Alternate Contact</label>

							<input type="text" class="form-control" name="alternate_no" id="alternate_no" value="<?php echo $alternateno; ?>" disabled>

						</div>

					</div>

				</div>

				

				<h4 class="card-title">Diary of Activities and Comments</h4>

				<div class="row">	

					<form action="" method="post" class="form1">

						<div class="col-md-12 comment_list">

							<?php

								foreach($comments as $comment){

							?>

									<p><?php echo date('d-m-Y', strtotime($comment['created_at'])).' - '.$comment['username'].' : '.$comment['comments']; ?></p>

							<?php

								}

							?>

						</div>

						<div class="col-md-12">

							<div class="form-group">

								<input type="text" class="form-control" name="comments" id="comments" value="">

								<button type="submit" class="btn btn-primary" value="comment" name="submit">Add Comment</button>

							</div>

						</div>

					</form>

				</div>

				

				<?php //if(($cocstatusid=='3' && $allocationdate=='') || ($cocstatusid=='4' && $allocationdate=='') || ($cocstatusid=='4' && $cocallocatedby!='') || (($cocstatusid=='2' || $cocstatusid=='5') && $coctypeid=='2') || ($cocstatusid=='7')){

					//echo "coctypeid".$coctypeid;echo "cocstatusid".$cocstatusid;die;

				 if((($cocstatusid=='3' && $allocationdate=='') || ($cocstatusid=='4' && $allocationdate=='') || ($cocstatusid=='4' && $cocallocatedby!='') || (($cocstatusid=='2' || $cocstatusid=='5')) || ($cocstatusid=='7') || ($cocstatusid=='9') || ($coctypeid=='2')) && $cocstatusid!='1' ){//echo $cocstatusid;die; ?>

					<h4 class="card-title">Recalled/Reallocate/Cancel a COC</h4>

					<form action="" method="post" class="form2">

						<?php if($cocstatusid=='7'){ 

							//echo "cocrecall".print_r($cocrecall);die;?>

							<?php

								if(isset($cocrecall[$cocdetails['recall']])){ echo '<h5 class="m-b-25">'.$cocrecall[$cocdetails['recall']].'</h5>'; }

								if($cocdetails['created_at']){ echo '<label>Date</label><p>'.date('d-m-Y', strtotime($cocdetails['created_at'])).'</p>'; }

								if(isset($cocreason[$cocdetails['reason']])){ echo '<label>Reason Canceling COC</label><p>'.$cocreason[$cocdetails['reason']].'</p>'; }

								

								$filename		= $cocdetails['document'];

								$explodefile 	= explode('.', $filename);

								$extfile 		= array_pop($explodefile);

								$imgpath 		= (in_array($extfile, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$filename;

								echo '<label>Document</label><p><a href="' .$imgpath.'" target="_blank"><img src="'.$imgpath.'" width="100"></a></p>';

							?>

							<input type="hidden" value="revoked" name="revoked">

							<?php if ($coctypeid=='2') { ?>

								<button type="submit" name="submit" id="revoke" value="details" class="btn btn-primary">Revoke</button>

							<?php } ?>

							

						<?php }  //echo "hi";die;?>

							<div class="row">				

								<div class="col-md-12">

									<div class="form-group">

										<div class="row">

											<?php

											// echo "cocrecall".print_r($cocrecall);die;

										//echo "coctypeid".$coctypeid;echo "cocstatusid".$cocstatusid;die;

												foreach($cocrecall as $key => $value){

													//if($coctypeid=='1' && $key=='3') continue;

													/*echo "$key".$key;

													if(($coctypeid=='1' || $coctypeid=='2') && in_array($key, ['1'])){

														echo "one";die;

													}else{

														echo "two";die;

													} */


													// print_r($coctypeid);exit();
													if(($cocstatusid=='7' )  && in_array($key, ['1','2','3'])) continue; 



													// if(($cocstatusid=='2' || $cocstatusid=='5') && $coctypeid=='2' && in_array($key, ['1','3'])) continue; 
													if(($cocstatusid=='2' || $cocstatusid=='5') && in_array($key, ['1','3'])) continue; 

											?>

											

													<div class="col-md-2">

														<div class="custom-control custom-radio">

															<input type="radio" name="recall" data-id="<?php echo $key; ?>" id="cocrecall<?php echo $key; ?>" class="custom-control-input cocrecall" value="<?php echo $key; ?>">

															<?php /*if($key=='3'){

																empty($key);

															}*/

															

															//echo "key".$key; echo "cocstatusid".$cocstatusid;

															//echo "coctypeid".$coctypeid;die;

														  $class_defined ='custom-control-label';

                                                          if($cocstatusid=='2' && $key=='3' && ($coctypeid=='1' || $coctypeid=='2')){

                                                              $class_defined='';

                                                              $value='';

                                                          }

                                                          

                                                          	//logged && reallocate && electronic

											//if($cocstatusid =='2' && $key =='3') { $key ='';?>

															<label class="<?php echo $class_defined;?>" for="cocrecall<?php echo $key; ?>"><?php echo $value; ?></label>

														</div>

													</div>

											<?php //}?>







											<?php

											//echo "key".$key;echo "value".$value;

												}

											?>

										</div>

									</div>

								</div>	

								<div class="col-md-12 coc_reallocate displaynone">

									<div class="col-md-12">

										<div class="row form-group">

											<div class="col-md-3">

												<div class="custom-control custom-radio">

													<input type="radio" id="plumber" name="user_type" class="custom-control-input" value="3">

													<label class="custom-control-label" for="plumber">Plumber</label>

												</div>

											</div>

											<?php if($coctypeid!='1'){ ?>

												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" id="reseller" name="user_type" class="custom-control-input" value="6">

														<label class="custom-control-label" for="reseller">Reseller</label>

													</div>

												</div>
												

											<?php } ?>
												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" id="company" name="user_type" class="custom-control-input" value="4">

														<label class="custom-control-label" for="company">Company</label>

													</div>

												</div>
										</div>

									</div>

									<div class="col-md-12 user_wrapper displaynone">

										<div class="form-group">

											<label></label>

											<input type="text" class="form-control" id="user_search">

											<input type="hidden" id="user_id" name="userid">

											<div id="user_suggestion"></div>

										</div>

									</div>				

								</div>		

								<div class="col-md-12 coc_cancel displaynone">

									<div class="col-md-12">

										<div class="form-group">

											<label>Reason Canceling COC</label>

											<div class="row">

												<?php

													foreach($cocreason as $key => $value){

												?>

														<div class="col-md-2">

															<div class="custom-control custom-radio">

																<input type="radio" name="reason" id="cocreason<?php echo $key.'-'.$value; ?>" class="custom-control-input" value="<?php echo $key; ?>">

																<label class="custom-control-label" for="cocreason<?php echo $key.'-'.$value; ?>"><?php echo $value; ?></label>

															</div>

														</div>

												<?php

													}

												?>

											</div>

										</div>

									</div>	

									<div class="col-md-3">

										<label>Add Document</label>

										<div class="form-group">

											<div>

												<img src="<?php echo $profileimg; ?>" class="document_image" style="width:100px;height:100px">

											</div>

											<input type="file" class="document_file mt-2">

											<input type="hidden" name="document" class="document" value="">

											<p>(Image/File Size Smaller than 5mb)</p>

										</div>

									</div>

								</div>							

								<div class="col-md-12 text-right">

									<input type="hidden" name="cocstatus"  value="<?php echo $cocstatusid;?>">
									<?php if ($cocstatusid !='7') { ?>
										<button type="submit" name="submit" id="recall" value="details" class="btn btn-primary">Cancel/Reallocate/Recalled</button>
									<?php } ?>
								</div>

							</div>


					</form>

				<?php } ?>

				

			</div>

		</div>

	</div>

</div>



<script>

	var filepath 	= '<?php echo $filepath; ?>';

	var pdfimg		= '<?php echo $pdfimg; ?>';



	$(function(){

		select2('#province, #city, #suburb');

		citysuburb(['#province','#city', '#suburb'], ['<?php echo $cityid; ?>', '<?php echo $suburbid; ?>']);

		fileupload([".document_file", "./assets/uploads/coc/cocdetails/", ['jpg','gif','jpeg','png','pdf','tiff']], ['.document', '.document_image', filepath, pdfimg]);

	

		validation(

			'.form1',

			{

				comments : {

					required	: true

				}

			},

			{

				comments 	: {

					required	: "Comment field is required."

				}

			}

		);

			

		validation(

			'.form2',

			{

				recall : {

					required: function() {
                    return $('#recall').is(':focus');
                }

				},

				reason : {

					required:  	function() {

									return $('.cocrecall:checked').val() == "2";

								}

				},

				document : {

					required:  	function() {

									return $('.cocrecall:checked').val() == "2";

								}

				},

				userid : {

					required:  	function() {

									return $('.cocrecall:checked').val() == "3";

								}

				}

			},

			{

				recall 	: {

					required	: "Please select one option."

				},

				reason 	: {

					required	: "Please select one option."

				},

				document 	: {

					required	: "Please upload document."

				},

				userid 	: {

					required	: "Please select user."

				}

			},

			{

				ignore : []

			}

		);

			

	});

	

	$("#plumber, #reseller, #company").click(function(){

		userwrapper($(this).val())

	});

	

	function userwrapper(value){

		var title = (value==3) ? 'Plumber' : ((value==4) ? 'Company' :'Reseller'); 

		$(".user_wrapper").removeClass('displaynone').find('label').text(title);

		$("#user_suggestion").removeClass('displaynone');

		//$("user_suggestion").css("display", "block");



		$("#user_search").removeClass('displaynone');



		$("#user_search, #user_id").val('');

		$("#user_suggestion").html('');

	}



	$('#user_search').keyup(function(){

		userautocomplete(["#user_search", "#user_id", "#user_suggestion"], [$(this).val(), $('[name="user_type"]:checked').val()]);
		/*** Start - 29/06/2022 ***/
		var cocType = "<?php echo (isset($coctype) && (!empty($coctype))) ? $coctype:''; ?>";

			$('#user_suggestion').show(function(){
				if((cocType == 'Electronic') && ($('[name="user_type"]:checked').val() == '3'))
				{
					$("#user_suggestion").bind("DOMNodeInserted", function() {

		   				//$(this).find('.autocompletelistuser_search').addClass('my_own_class');
		   				$('ul.autocomplete_list li').each(function () {

					        if($(this).data('electronic') == '0')
					        {
					        	$(this).remove();
					        }
		    			});
	    			});  
				}			 
		});
		/*** End ***/

	})

	

	$('.cocrecall').click(function(){

		cocrecall($(this).val())

	})

	

	function cocrecall(value){

		$('.coc_reallocate, .coc_cancel').addClass('displaynone');

		if(value=='2'){

			$('.coc_cancel').removeClass('displaynone');

		}else if(value=='3'){

			$('.coc_reallocate').removeClass('displaynone');

		}

	}

</script>

