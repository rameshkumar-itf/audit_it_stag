<?php

// echo "<pre>";print_r($registrationinvoice);die;

//echo "pagetype-".$pagetype;die;

$usersdetailid 			= isset($result['usersdetailid']) ? $result['usersdetailid'] : '';

$usersplumberid 		= isset($result['usersplumberid']) ? $result['usersplumberid'] : '';



$email 					= isset($result['email']) ? $result['email'] : '';

$type 					= isset($result['type']) ? $result['type'] : '';



$titleid 				= isset($result['title']) ? $result['title'] : '';

$dob 					= isset($result['dob']) && $result['dob'] != '1970-01-01' ? date('d-m-Y', strtotime($result['dob'])) : '';

$name 					= isset($result['name']) ? $result['name'] : '';

$surname 				= isset($result['surname']) ? $result['surname'] : '';

$genderid 				= isset($result['gender']) ? $result['gender'] : '';

$racialid 				= isset($result['racial']) ? $result['racial'] : '';

$nationality 			= isset($result['nationality']) ? $result['nationality'] : '';

$idcard 				= isset($result['idcard']) ? $result['idcard'] : '';

$othernationalityid 	= isset($result['othernationality']) ? $result['othernationality'] : '';



$otheridcard 			= isset($result['otheridcard']) ? $result['otheridcard'] : '';

$homelanguageid 		= isset($result['homelanguage']) ? $result['homelanguage'] : '';

$disabilityid 			= isset($result['disability']) ? $result['disability'] : '';

$citizenid 				= isset($result['citizen']) ? $result['citizen'] : '';

$file1 					= isset($result['file1']) ? $result['file1'] : '';

$file2 					= isset($result['file2']) ? $result['file2'] : '';

$registrationcard 		= isset($result['registration_card']) ? $result['registration_card'] : '';

$deliverycardid 		= isset($result['delivery_card']) ? $result['delivery_card'] : '';

$homephone 				= isset($result['home_phone']) ? $result['home_phone'] : '';

$mobilephone 			= isset($result['mobile_phone']) ? $result['mobile_phone'] : '';

$workphone 				= isset($result['work_phone']) ? $result['work_phone'] : '';

$companyname 			= isset($result['company_name']) ? $result['company_name'] : '';

$regno 					= isset($result['reg_no']) ? $result['reg_no'] : '';

$vatno 					= isset($result['vat_no']) ? $result['vat_no'] : '';

$billingemail 			= isset($result['billing_email']) ? $result['billing_email'] : '';

$billingcontact 		= isset($result['billing_contact']) ? $result['billing_contact'] : '';

$employmentdetailsid	= isset($result['employment_details']) ? $result['employment_details'] : '';

$companydetailsid		= isset($result['company_details']) ? $result['company_details'] : '';

$designationid			= isset($result['designation']) ? $result['designation'] : '';

$formstatus             = isset($result['formstatus']) ? $result['formstatus'] : '';
// print_r($formstatus);exit();
$physicaladdress 		= isset($result['physicaladdress']) ? explode('@-@', $result['physicaladdress']) : [];



// $addressid1 			= isset($physicaladdress[0]) ? $physicaladdress[0] : '';

// $address1				= isset($physicaladdress[2]) ? $physicaladdress[2] : '';

// $suburb1 				= isset($physicaladdress[3]) ? $physicaladdress[3] : '';

// $city1 					= isset($physicaladdress[4]) ? $physicaladdress[4] : '';

// $province1 				= isset($physicaladdress[5]) ? $physicaladdress[5] : '';

// $postalcode1 			= isset($physicaladdress[6]) ? $physicaladdress[6] : '';

$addressid1 = isset($physicaladdress[0]) ? $physicaladdress[0] : '';

$address1 = isset($physicaladdress[2]) ? $physicaladdress[2] : '';

$house1 = isset($physicaladdress[3]) ? $physicaladdress[3] : '';

$suburb1 = isset($physicaladdress[4]) ? $physicaladdress[4] : '';

$city1 = isset($physicaladdress[5]) ? $physicaladdress[5] : '';

$province1 = isset($physicaladdress[6]) ? $physicaladdress[6] : '';

$postalcode1 = isset($physicaladdress[7]) ? $physicaladdress[7] : '';



$postaladdress 			= isset($result['postaladdress']) ? explode('@-@', $result['postaladdress']) : [];

$addressid2 = isset($postaladdress[0]) ? $postaladdress[0] : '';

$address2 = isset($postaladdress[2]) ? $postaladdress[2] : '';

$house2 = isset($postaladdress[3]) ? $postaladdress[3] : '';

$suburb2 = isset($postaladdress[4]) ? $postaladdress[4] : '';

$city2 = isset($postaladdress[5]) ? $postaladdress[5] : '';

$province2 = isset($postaladdress[6]) ? $postaladdress[6] : '';

$postalcode2 = isset($postaladdress[7]) ? $postaladdress[7] : '';



$billingaddress 		= isset($result['billingaddress']) ? explode('@-@', $result['billingaddress']) : [];

$addressid3 = isset($billingaddress[0]) ? $billingaddress[0] : '';

$address3 = isset($billingaddress[2]) ? $billingaddress[2] : '';

$house3 = isset($billingaddress[3]) ? $billingaddress[3] : '';

$suburb3 = isset($billingaddress[4]) ? $billingaddress[4] : '';

$city3 = isset($billingaddress[5]) ? $billingaddress[5] : '';

$province3 = isset($billingaddress[6]) ? $billingaddress[6] : '';

$postalcode3 = isset($billingaddress[7]) ? $billingaddress[7] : '';



$lms_registration 		= isset($result['lms_registration']) ? $result['lms_registration'] : '';

$lms_status 			= isset($result['lms_status']) ? $result['lms_status'] : '';



$pirbonline_registration 		= isset($result['pirbonline_registration']) ? $result['pirbonline_registration'] : '';

$pirbonline_regno 		= isset($result['pirbonline_regno']) ? $result['pirbonline_regno'] : '';

$pirbonline_status 			= isset($result['pirbonline_status']) ? $result['pirbonline_status'] : '';

$pirbonline_comments 			= isset($result['pirbonline_comments']) ? $result['pirbonline_comments'] : '';



$skills 				= isset($result['skills']) ? array_filter(explode('@-@', $result['skills'])) : [];

$is_postal_same_as_physical = (isset($result['is_postal_same_as_physical']) && ($result['is_postal_same_as_physical'] == '1')) ? $result['is_postal_same_as_physical'] : '';

$is_billing_same_as_physical  = (isset($result['is_billing_same_as_physical']) && ($result['is_billing_same_as_physical'] == '1')) ? $result['is_billing_same_as_physical'] : '';

$filepath				= base_url() . 'assets/uploads/plumber/' . $userid . '/';

$pdfimg 				= base_url() . 'assets/images/pdf.png';

$profileimg 			= base_url() . 'assets/images/profile.jpg';
//echo '<pre>';print_r($result);


if (empty($file1)) {



	$count = count($result2);

	for ($i = 0; $i <= $count; $i++) {

		$document_desc = $result2[$i]['description'];

		$document_file = $result2[$i]['file'];

		if (isset($document_desc) && (strtolower($document_desc) == 'id document' || strtolower($document_desc) == 'iddocument')) {

			$ID_document = $document_file;

			break;
		} elseif (isset($document_desc) && (strtolower($document_desc) == 'id' || strtolower($document_desc) == 'identity' || strtolower($document_desc) == 'passport')) {



			$ID_document = $document_file;
		}
	}
} else {

	$ID_document = $file1;
}



if ($ID_document != '') {

	$explodefile1 	= explode('.', $ID_document);

	$extfile1 		= array_pop($explodefile1);

	$identityimg 	= (in_array($extfile1, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $ID_document;

	$identityurl 	= $filepath . $ID_document;
} else {

	$identityimg 	= $profileimg;

	$identityurl	= 'javascript:void(0);';
}



if ($file2 != '') {

	$explodefile2 	= explode('.', $file2);

	$extfile2 		= array_pop($explodefile2);

	$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $file2;

	$photoidurl		= $filepath . $file2;
} else {

	$photoidimg 	= $profileimg;

	$photoidurl		= 'javascript:void(0);';
}



$email2 				= isset($result['email2']) ? $result['email2'] : '';

$mobilephone2 			= isset($result['mobile_phone2']) ? $result['mobile_phone2'] : '';



$application_status 	= isset($result['application_status']) ? explode(',', $result['application_status']) : [];

$approval_status 		= isset($result['approval_status']) ? $result['approval_status'] : '';

$reject_reason 			= isset($result['reject_reason']) ? explode(',', $result['reject_reason']) : [];

$reject_reason_other 	= isset($result['reject_reason_other']) ? $result['reject_reason_other'] : '';

$suspension_reason = isset($result['suspension_reason']) ? $result['suspension_reason'] : '';

$registration_no 		= isset($result['registration_no']) ? $result['registration_no'] : '';

$registration_date 		= isset($result['registration_date']) && $result['registration_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['registration_date'])) : '';

$renewal_date 			= isset($result['expirydate']) && $result['expirydate'] != '1970-01-01' ? date('d-m-Y', strtotime($result['expirydate'])) : '';

$plumberstatusid 		= isset($result['plumberstatus']) ? $result['plumberstatus'] : '';

//echo "<pre>" ;print_r($result);die;
if ($plumberstatusid == '7' && $pagetype == 'profile') {

	$plumberstatusid 		= '1';
}

$designation2id 		= isset($result['designation']) ? $result['designation'] : '';

$designation4id 		= isset($result['designation']) ? $result['designation'] : '';

$qualificationyear 		= isset($result['qualification_year']) ? $result['qualification_year'] : '';

$specialisationsid 		= isset($result['specialisations']) ? array_filter(explode(',', $result['specialisations'])) : [];

$cocpurchaselimit 		= isset($result['coc_purchase_limit']) && $result['coc_purchase_limit'] != '0' ? $result['coc_purchase_limit'] : 0;

$cocelectronic 			= isset($result['coc_electronic']) ? $result['coc_electronic'] : '';

$message 				= isset($result['message']) ? $result['message'] : '';



$roletype 				= isset($roletype) ? $roletype : '';

$pagetype 				= isset($pagetype) ? $pagetype : '';

/*** Start - 28/09/2022 ***/
$disabled3 = '';
	/*if($roletype=='1' && $approval_status=='1')
	{
		$disabled3 			= 'disabled';
	}*/
/*** End ***/

if ($roletype == '3' && $approval_status == '0') {

	$disabled1 			= 'disabled';

	$disabled1array 	= ['disabled' => 'disabled'];

	$disabled2 			= '';

	$disabled2array 	= [];



	$disablebtn			= '1';
} elseif ($roletype == '3' && $approval_status == '1') {

	$disabled1 			= '';

	$disabled1array 	= [];

	$disabled2 			= 'disabled';

	$disabled2array 	= ['disabled' => 'disabled'];
	$disabled3 			= 'disabled';
} else {

	$disabled1 			= '';

	$disabled1array 	= [];

	$disabled2 			= '';

	$disabled2array 	= [];
}





if ($roletype == '1') {

	$dynamictabtitle 	= 'Plumbers';

	$dynamicheading 	= 'Plumber Register';

	$dynamictitle 		= 'Plumbers Registration Details';
} elseif ($roletype == '3') {

	$dynamictabtitle 	= 'My';

	$dynamicheading 	= 'My Profile';

	$dynamictitle 		= 'My PIRB Registration Details';
}



$cardcolor = ['1' => 'learner_plumber', '2' => 'technical_assistant', '3' => 'technical_operator', '4' => 'licensed_plumber', '5' => 'qualified_plumber', '6' => 'master_plumber'];

if ($roletype != '1' && in_array($plumberstatusid, $this->config->item('psidconfig'))) {

	if ($roletype == '3' && $approval_status == '1') {

		unset($psidconfig);
	} else {

		$psidconfig = '1';
	}
}



$plumbercoc = $defaultsettings['plumber_certificate'];



$popupcount = isset($pirbmsgcount) ? $pirbmsgcount : 0;

$disciplinaries = (isset($disciplinaries) && (!empty($disciplinaries))) ? $disciplinaries : [];

$checkpermission = isset($checkpermission) ? $checkpermission : '';

// echo '<pre>';
// // print_r($designation2id);
// // print_r($designation4id);
// print_r($plumberstatusid);
// exit;

//echo "roletype-";$roletype;
//echo "approval_status-";$approval_status;die;

$isLicensedPlumber = in_array($designationid, [4, 5]);

?>

<style>
	#displaynone {

		display: none;

	}

	.dob-section .input-group {

		display: block;

	}



	.dob-section .input-group .input-group-append {

		position: absolute;

		right: 0;

		top: 0px;

	}



	.dob-section .input-group .input-group-append span.input-group-text {

		padding: 16px;

	}
</style>





<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor"><?php echo $dynamicheading; ?></h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item">Home</li>

				<li class="breadcrumb-item active"><?php echo $dynamicheading; ?></li>

			</ol>

		</div>

	</div>

</div>

<?php if ($formstatus == '0') { ?>

	<div class="col-md-12 text-right">

		<a href="<?php echo base_url(); ?>admin/plumber/index/nonsubmit"><button type="button" id="back" class="btn btn-primary">Back</button></a>

	</div>

<?php } ?>

<?php echo $notification;

if ($formstatus != '0') { ?>

	<?php if ($roletype == '1') {
		echo isset($menu) ? $menu : '';
	} ?>

<?php } ?>

<!-- <?php if ($this->session->flashdata('error')) { ?>
    <div id="validationError" class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php } ?> -->

<form class="form2" method="post" action="">

	<?php if ($roletype == '1' && ($approval_status == '0')) { ?>

		<!--<form class="form1" method="post">-->

		<?php if ($formstatus != '0') { ?>

			<div class="row">

				<div class="col-12">

					<div class="card">

						<div class="card-body">





							<div class="row">

								<div class="col-md-6">

									<!-- <div class="form-group">

										<label>Application Status</label>

										<?php
										foreach ($applicationstatus as $key => $value) {

											if ($key % 2 == 1) {
												echo "<div class='row'>";
											}

											if ($key != 8) {
										?>
												<div class="col-md-6">
													<div class="custom-control custom-checkbox">
														<input type="checkbox"
															id="<?php echo $key . '-' . $value; ?>"
															class="custom-control-input applicationstatus"
															name="application_status[]"
															value="<?php echo $key; ?>"
															<?php echo (in_array($key, $application_status)) ? 'checked="checked"' : ''; ?>>

														<label class="custom-control-label" for="<?php echo $key . '-' . $value; ?>">
															<?php echo $value; ?>
														</label>
													</div>
												</div>
										<?php
											}

											if ($key % 2 == 0 || count($applicationstatus) == $key) {
												echo "</div>";
											}
										}
										?>

									</div> -->

									<div class="form-group">
										<label>Application Status</label>

										<!-- Required -->
										<div class="row">
											<?php foreach ($isLicensedPlumber ? [1, 2] : [1] as $key) {
												if ($plumberstatusid == 0 && !$isLicensedPlumber && $key == 2) {
													continue;
												}

												$value = $applicationstatus[$key]; ?>
												<div class="col-md-6">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" id="<?php echo $key . '-' . $value; ?>"
															class="custom-control-input applicationstatus"
															name="application_status[]"
															value="<?php echo $key; ?>"
															<?php echo (in_array($key, $application_status)) ? 'checked="checked"' : ''; ?>>
														<label class="custom-control-label" for="<?php echo $key . '-' . $value; ?>">
															<?php echo $value; ?>
														</label>
													</div>
												</div>
											<?php } ?>
										</div>

										<div class="row">
											<?php foreach ([3, 6] as $key) {
												$value = $applicationstatus[$key]; ?>
												<div class="col-md-6">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" id="<?php echo $key . '-' . $value; ?>"
															class="custom-control-input applicationstatus"
															name="application_status[]"
															value="<?php echo $key; ?>"
															<?php echo (in_array($key, $application_status)) ? 'checked="checked"' : ''; ?>>
														<label class="custom-control-label" for="<?php echo $key . '-' . $value; ?>">
															<?php echo $value; ?>
														</label>
													</div>
												</div>
											<?php } ?>
										</div>

										<div class="row">
											<?php foreach ([7, 9] as $key) {
												$value = $applicationstatus[$key]; ?>
												<div class="col-md-6">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" id="<?php echo $key . '-' . $value; ?>"
															class="custom-control-input applicationstatus"
															name="application_status[]"
															value="<?php echo $key; ?>"
															<?php echo (in_array($key, $application_status)) ? 'checked="checked"' : ''; ?>>
														<label class="custom-control-label" for="<?php echo $key . '-' . $value; ?>">
															<?php echo $value; ?>
														</label>
													</div>
												</div>
											<?php } ?>
										</div>

										<div class="mt-2 mb-2">
											<strong>Only applies to Paper Applications (Optional)</strong>
										</div>

										<div class="row">
											<?php foreach ([4, 5] as $key) {
												$value = $applicationstatus[$key]; ?>
												<div class="col-md-6">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" id="<?php echo $key . '-' . $value; ?>"
															class="custom-control-input applicationstatus"
															name="application_status[]"
															value="<?php echo $key; ?>"
															<?php echo (in_array($key, $application_status)) ? 'checked="checked"' : ''; ?>>
														<label class="custom-control-label" for="<?php echo $key . '-' . $value; ?>">
															<?php echo $value; ?>
														</label>
													</div>
												</div>
											<?php } ?>
										</div>
									</div>

									<div class="form-group">

										<div class="row">

											<div class="col-md-6">

												<label>Approval Status *</label>

											</div>

											<?php

											foreach ($approvalstatus as $key => $value) {

											?>

												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="approval_status" id="<?php echo $key . '-' . $value; ?>" class="custom-control-input approvalstatus" value="<?php echo $key; ?>" <?php echo ($key == $approval_status) ? 'checked="checked"' : ''; ?>>

														<label class="custom-control-label" for="<?php echo $key . '-' . $value; ?>"><?php echo $value; ?></label>

													</div>

												</div>

											<?php

											}

											?>

										</div>

									</div>





									<div class="form-group reject_wrapper displaynone">

										<div class="row">

											<div class="col-md-6">

												<label>Reason for Rejection</label>

											</div>

											<div class="col-md-6">

												<?php

												foreach ($rejectreason as $key => $value) {

												?>

													<div class='custom-control custom-checkbox'>

														<input type='checkbox' class='custom-control-input reject_reason' name='reject_reason[]' id="<?php echo $key . '-' . $value; ?>" value="<?php echo $key; ?>" <?php echo (in_array($key, $reject_reason)) ? 'checked="checked"' : ''; ?>>

														<label class='custom-control-label' for="<?php echo $key . '-' . $value; ?>"><?php echo $value; ?></label>

													</div>

												<?php

												}

												?>

												<div class="form-group reject_reason_other_wrapper displaynone">
													<input type="text" class="form-control" placeholder="If Other specify" name="reject_reason_other" value="<?php echo $reject_reason_other; ?>">

												</div>

											</div>

										</div>

									</div>



									<?php if ($approval_status != '2') { ?>

										<div class="row" id="displaynone">

											<h4 class="card-title">Register on pirbonline.co.za LMS system</h4>

											<?php if (empty($pirbonline_regno)) { ?>



												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="pirbonline_registration" id="registration_yes" class="custom-control-input" value="1" <?php if ($pirbonline_registration == '1') {
																																											echo 'checked="checked"';
																																										}
																																										if ($pagetype != 'applications') { ?> disabled <?php }
																																																					if ($pirbonline_status == '1') {
																																																						echo "disabled";
																																																					} ?>>

														<label class="custom-control-label" for="registration_yes">Yes</label>

													</div>

												</div>



												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="pirbonline_registration" id="registration_no" class="custom-control-input" value="2" <?php if ($pirbonline_registration == '2') {
																																											echo 'checked="checked"';
																																										}
																																										if ($pagetype != 'applications') { ?> disabled <?php }
																																																					if ($pirbonline_status == '1') {
																																																						echo "disabled";
																																																					} ?>>

														<label class="custom-control-label" for="registration_no">No</label>

													</div>

												</div>

											<?php } ?>



											<?php if ($pirbonline_status == '1') { ?>

												<div class="col-md-6">

													<label><?php echo $pirbonline_comments; ?></label>

												</div>

											<?php } ?>

										</div>

									<?php } ?>





								</div>

								<div class="col-md-6">

									<div class="form-group">

										<label>Comments</label>

										<div id="commentdisplay">

											<?php

											foreach ($comments as $comment) {

											?>

												<p><?php echo date('d-m-Y', strtotime($comment['created_at'])) . ' ' . $comment['createdby'] . ' ' . $comment['comments']; ?></p>

											<?php

											}

											?>

										</div>

										<input type="text" class="form-control" placeholder="Type your comments here" name="comments">



										<?php if ($designationid == '4') { ?>

											<div class="offset-md-6 qualificationyear_wrapper">

												<div class="form-group">

													<label>Year in which Plumbing Qualification was obtained</label>
													<input type="hidden" class="form-control" name="approval_designation" id="approval_designation" value="<?php echo $designationid; ?>">
													<input type="text" class="form-control" name="qualification_year" value="<?php echo $qualificationyear; ?>" placeholder="2010">

												</div>

											</div>

										<?php } ?>



										<div class="text-right">

											<input type="hidden" name="usersplumberid" value="<?php echo $usersplumberid; ?>">

											<input type="hidden" name="usersdetailid" value="<?php echo $usersdetailid; ?>">



											<input type="hidden" name="designation" value="<?php echo $designationid; ?>">

											<input type="hidden" name="qual_year" value="<?php echo $qualificationyear; ?>">

											<input type="hidden" name="pirbonline_registration" value="<?php echo $pirbonline_registration; ?>">

											<input type="hidden" name="pirbonline_regno" value="<?php echo $pirbonline_regno; ?>">
											<!--<input type="submit" value="" name="submit" id="approvalbtn" class="displaynone">
										<button type="submit" name="submit" id="approvalsubmit" value="approvalsubmit" class="btn btn-primary" >Submit</button>-->
											<!-- Start - 22/02/2023 -->
											<?php if ($registrationinvoice == ''): ?>
												<button type="button" id="generate_invoice" class="btn btn-primary subBtn" style="float: left;">Generate Invoice</button>
											<?php endif; ?>
											<input type="hidden" name="registration_invoice" id="registration_invoice" value="<?php echo $registrationinvoice['inv_id']; ?>">
											<!-- End - 22/02/2023 -->
											<input type="hidden" class="form-control" name="approvalsubmit" id="approvalsubmit" value="approvalsubmit">
											<button type="button" id="plumbersubmit" class="btn btn-primary">Submit</button>

										</div>

									</div>

								</div>

							</div>



						</div>

					</div>

				</div>

			</div>

		<?php } ?>

		<!--</form>-->
	<?php } ?>



	<!--<form class="form2" method="post" action="">-->

	<div class="row">

		<div class="col-12">

			<div class="card">

				<div class="card-body">

					<?php
					/* 03/12/2024 */
					if (!empty($disciplinaries)) {
						foreach ($disciplinaries as $disciplinary) {
							$limitation = $icon = '';
							//disciplinary_note
							$limitation = isset($this->config->item('disciplinary_note')[$disciplinary['limitation']]) ? $this->config->item('disciplinary_note')[$disciplinary['limitation']] : '';
							$icon = isset($this->config->item('disciplinary_icon')[$disciplinary['limitation']]) ? $this->config->item('disciplinary_icon')[$disciplinary['limitation']] : '';
							if ($limitation != '') {
								$iconTag = ($icon != '') ? ('<img src="' . base_url() . 'assets/images/icons/' . $icon . '">') : '';
								echo '<div class="restriction-note"> ' . $iconTag . '<h5> User is ' . $limitation . ' Restricted!</h5></div>';
							}
						}
					}
					?>


					<h4 class="card-title"><?php echo $dynamictitle; ?></h4>

					<?php if ($approval_status == '2') { ?>
						<button type="button" id="plumber_re_open" class="btn btn-primary manage_rejected" data-plumber="<?php echo $user_id; ?>" data-action="reopen">Re-Open</button>
						<button type="button" id="plumber_delete" class="btn btn-primary manage_rejected" data-plumber="<?php echo $user_id; ?>" data-action="delete">Delete</button>
					<?php } ?>

					<?php if (($roletype == '1' && $approval_status == '1') || $roletype == '3') { ?>

						<div class="col-md-12 application_field_wrapper">

							<?php if ($disabled1 != '') { ?>

								<div class="application_field_status">

									<p>Application Pending</p>

								</div>

							<?php } ?>

							<div class="row">

								<div class="col-md-12 add_full_width">

									<div class="form-group">

										<label>Registration Number</label>

										<input type="text" class="form-control" value="<?php echo $registration_no; ?>" disabled>

										<input type="hidden" value="<?php echo $registration_no; ?>" name="registration_no" <?php echo $disabled1 . $disabled2; ?>>

									</div>

								</div>

							</div>

							<div class="row">

								<div class="col-md-6">

									<div class="form-group">

										<label>First Registration Date</label>

										<input type="text" class="form-control" value="<?php echo $registration_date; ?>" disabled>

									</div>

								</div>

								<div class="col-md-6">

									<div class="form-group">

										<label>Next Renewal Date</label>

										<input type="text" class="form-control" value="<?php echo $renewal_date; ?>" disabled>

										<input type="hidden" name="plumberpreviousexpirydate" value="<?php echo $renewal_date; ?>">

									</div>

								</div>

							</div>



							<?php if (isset($pirbmessages)) {

								$iteration = '1';

								foreach ($pirbmessages as $pirbmessageskey => $pirbmessagesvalue) { ?>

									<div class="modal fade mw-100" id="pirb_msg_modal<?php echo $iteration; ?>" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="exampleModalLabel<?php echo $iteration; ?>" aria-hidden="true">

										<div class="modal-dialog" role="document">

											<div class="modal-content">

												<div class="modal-header">

													<h5 class="modal-title" id="exampleModalLabel<?php echo $iteration; ?>">Pirb Messages</h5>

													<button type="button" class="close" id="custom_close" onclick="popupclose('<?php echo $pirbmessagesvalue['id'] ?>')" id="close-btn<?php echo $iteration; ?>" data-msgid="<?php echo $pirbmessagesvalue['id'] ?>" data-dismiss="modal" <?php if ($pirbmsgcount > 1) { ?> data-toggle="modal" data-target="#pirb_msg_modal<?php echo $iteration + 1; ?>" <?php } ?>>&times;</button>

												</div>



												<div class="modalcontant">

													<div class="modal-body">

														<div class="append_msg">

															<?php echo $pirbmessagesvalue['message'] ?>

														</div>

													</div>



												</div>



											</div>

										</div>

									</div>

							<?php $iteration++;
								}
							} ?>





							<div class="row">

								<div class="col-md-6">

									<div class="form-group">

										<label>Status</label>

										<?php

										echo form_dropdown('plumberstatus', $plumberstatus, $plumberstatusid, ['id' => 'plumberstatus', 'class' => 'form-control'] + $disabled1array + $disabled2array);

										?>

										<input type="hidden" name="plumberpreviousstatus" value="<?php echo $plumberstatusid; ?>">

									</div>



									<div class="form-group row displaynone" id="suspension_reason">

										<div class="col-md-12">

											<label>Suspended Reason</label>

											<textarea class="form-control" rows="5" name="suspension_reason" <?php echo $disabled1 . $disabled2; ?>><?php echo $suspension_reason; ?></textarea>

										</div>

									</div>

									<?php if (!empty($suspension_reason)) { ?>



										<div class="form-group row" id="suspension_reason2">

											<div class="col-md-12">

												<label>Suspended Reason</label>

												<textarea class="form-control" rows="5" name="suspension_reason" <?php echo $disabled1 . $disabled2; ?>><?php echo $suspension_reason; ?></textarea>

											</div>

										</div>



									<?php } ?>



									<div class="offset-md-6 qualificationyear_wrapper displaynone">

										<div class="form-group">

											<label>Year in which Plumbing Qualification was obtained</label>

											<input type="text" class="form-control" name="qualification_year" value="<?php echo $qualificationyear; ?>" <?php echo $disabled1 . $disabled2; ?> placeholder="2010">

										</div>

									</div>



								</div>

								<div class="col-md-6">

									<div class="form-group">

										<label>PIRB Designation</label>

										<input type="hidden" name="plumberpreviousdesignation2" value="<?php echo $designation2id; ?>">

										<?php

										echo form_dropdown('designation2', $designation2, $designation2id, ['id' => 'designation2', 'class' => 'form-control'] + $disabled1array + $disabled2array);

										?>

									</div>

									<?php

									if (!empty($dob)) {

										$date 			= explode("-", $dob);

										$year 			= $date['2'];

										$mydate 		= date("Y");

										$currentyear 	= $mydate;

										$age 			= $currentyear - $year;

										if ($age >= 60) { ?>

											<img height="70" src="<?php echo base_url() . 'assets/images/Proud_Plumber_logo_new.jpg'; ?>" />

									<?php }
									} ?>

								</div>

							</div>

							<div class="form-group row specialisations_wrapper displaynone">

								<div class="col-md-12">

									<label>PIRB Specialisations:</label>

								</div>

								<?php

								foreach ($specialisations as $key => $value) {

								?>

									<div class='col-md-4'>

										<div class='custom-control custom-checkbox'>

											<input type='checkbox' class='custom-control-input' name='specialisations[]' id='<?php echo $key . '-' . $value; ?>' value='<?php echo $key; ?>' <?php echo (in_array($key, $specialisationsid)) ? 'checked="checked"' : ''; ?> <?php echo $disabled1 . $disabled2; ?> enabled>

											<label class='custom-control-label' for='<?php echo $key . '-' . $value; ?>'><?php echo $value; ?></label>

										</div>

									</div>

								<?php

								}

								?>

							</div>

							<div class="form-group row">

								<div class="col-md-6">

									<label>Number of CoC's Able to purchase:</label>

									<input type="number" class="form-control coc_purchase_limit" name="coc_purchase_limit" value="<?php echo $cocpurchaselimit; ?>" <?php echo $disabled1 . $disabled2; ?>>

								</div>

								<div class="col-md-6">

									<div class="custom-control custom-checkbox">

										<input type="checkbox" class="custom-control-input" id="coc_electronic" name="coc_electronic" value="1" <?php echo ($cocelectronic == '1') ? 'checked="checked"' : ''; ?> <?php echo $disabled1; ?> <?php if ($roletype == '1') {
																																																												echo 'disabled="disabled"';
																																																											} ?>>

										<label class="custom-control-label" for="coc_electronic">Allow for Electronic COC's loging</label>

									</div>

								</div>

							</div>

							<div class="form-group row">

								<div class="col-md-12">

									<label>Specific Message to Plumber</label>

									<textarea class="form-control" rows="5" name="message" <?php echo $disabled1 . $disabled2; ?>><?php echo $message; ?></textarea>

								</div>

							</div>

						</div>

					<?php } ?>





					<?php

					if ($roletype == '1' || ($roletype == '3' && $approval_status == '1')) {

						echo $card;
					}

					if ($roletype == '1' && $formstatus != '0') { ?>
						<!-- 17/03/2023 -->
						<div class="row">
							<a href='javascript:void(0)' class="active_link_btn exportcard-class">Export Card</a>
							<div class="modalloader"></div>
							<?php if ($approval_status == '1') : ?>
								<a href='javascript:void(0)' class="btn btn-primary export_confirmation" style="padding: 10px;">Export Confirmation Letter</a>
								<div class="modalloader1"></div>
							<?php endif; ?>
						</div>
					<?php }

					?>



					<div class="accordion add_top_value" id="plumberaccordion">

						<div class="card">

							<div class="card-header" id="PlumbersPersonalDetails">

								<h2 class="mb-0">

									<button class="btn btn-link tog-button tab1" type="button" aria-expanded="true" aria-controls="tab1">

										<?php echo $dynamictabtitle; ?> Personal Details

									</button>

								</h2>

							</div>

							<div id="tab1" class="toggle-open tab1" aria-labelledby="PlumbersPersonalDetails" data-parent="#plumberaccordion">

								<div class="card-body">



									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Title *</label>

												<?php

												echo form_dropdown('title', $titlesign, $titleid, ['id' => 'title', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<label>Date of Birth *</label>

											<div class="form-group dob-section">

												<div class="input-group">

													<input type="text" class="form-control disableFuturedate" id="dob" name="dob" value="<?php echo $dob; ?>" <?php echo $disabled1; ?>>

													<div class="input-group-append">

														<span class="input-group-text"><i class="icon-calender"></i></span>

													</div>

												</div>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Name *</label>
												<!-- Added $disabled2 - 12/08/2022 -->
												<input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" <?php echo $disabled1 . $disabled2; ?>>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Surname *</label>
												<!-- Added $disabled2 - 12/08/2022 -->
												<input type="text" class="form-control" name="surname" id="surname" value="<?php echo $surname; ?>" <?php echo $disabled1 . $disabled2; ?>>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Gender *</label>

												<?php

												echo form_dropdown('gender', $gender, $genderid, ['id' => 'gender', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Racial Status *</label>

												<?php

												echo form_dropdown('racial', $racial, $racialid, ['id' => 'racial', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);

												?>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Nationality *</label>

												<?php

												// echo form_dropdown('nationality', $yesno, $nationality, ['id' => 'nationality', 'class' => 'form-control'] + $disabled1array);
												echo form_dropdown(
													'nationality',
													$nationality_options,
													$nationality,
													['class' => 'form-control', 'id' => 'nationality'] + $disabled1array
												);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>ID Number</label>
												<!-- Added $disabled2 - 12/08/2022 -->
												<input type="text" class="form-control" name="idcard" id="idcard" value="<?php echo $idcard; ?>" <?php echo $disabled1 . $disabled2; ?>>

											</div>

										</div>

									</div>

									<div class="row othernationalityidcardbox">

										<!-- <div class="col-md-6">

											<div class="form-group">

												<label>Other Nationality <span class="othernationality_required">*</span></label>

												<?php

												echo form_dropdown('othernationality', $othernationality, $othernationalityid, ['id' => 'othernationality', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div> -->

										<!-- <div class="col-md-6">

											<div class="form-group">

												<label>Alternative ID *</label>
												
												<input type="text" class="form-control" name="otheridcard" id="otheridcard" value="<?php echo $otheridcard; ?>" <?php echo $disabled1 . $disabled2; ?>>

											</div>

										</div> -->

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Home Language *</label>

												<?php

												echo form_dropdown('homelanguage', $homelanguage, $homelanguageid, ['id' => 'homelanguage', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Disability *</label>

												<?php

												echo form_dropdown('disability', $disability, $disabilityid, ['id' => 'disability', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Citizen Residential Status *</label>

												<?php

												echo form_dropdown('citizen', $citizen, $citizenid, ['id' => 'citizen', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

									</div>

									<!--

									<div class="row add_top_value">

										<div class="col-md-6">

											<h4 class="card-title">Photo ID *</h4>

											<div class="form-group">

												<div>

													<a href="<?php echo $photoidurl; ?>" target="_blank"><img src="<?php echo $photoidimg; ?>" class="photo_image" width="100"></a>

												</div>

												<input type="file" class="photo_file" <?php echo $disabled1; ?>>

												<input type="hidden" name="image2" class="photo" value="<?php echo $file2; ?>">

												<p>(Image/File Size Smaller than 5mb)</p>

											</div>

										</div>

										<?php if ($roletype == '3') { ?>

											<div class="col-md-6">

												<ul class="file_up_points">

													<li>Photos must be no more than 6 months old</li>

													<li>Photos must be high quality</li>

													<li>Photos must be in colour</li>

													<li>Photos must have clear preferably white background</li>

													<li>Photos must be in sharp focus and clear</li>

													<li>Photo must be only of your head and shoulders</li>

													<li>You must be looking directly at the camera</li>

													<li>No sunglasses or hats</li>

													<li>File name is your NAME and SURNAME.</li>

												</ul>

												<a href="javascript:void(0);" data-toggle="modal" data-target="#photomodal">See Examples</a>

											</div>

										<?php } ?>

									</div>

                                      -->

									<?php

									if ($roletype == '3' || ($roletype == '1' && $registration_no == '')) { ?>

										<div class="row add_top_value">



											<div class="row">

												<h4 class="card-title">Register on IOPSA's LMS system</h4>

												<p>Note: The E-Learning management system is a platform and marketplace that enables anyone to create and share relevant educational courses, be it for free or paid. Here you will find the PIRB’s mandatory induction programme, Continuous Professional Development (CPD) courses and so much more.</p>

												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="lmsregistration" id="registrationyes" class="custom-control-input" value="1" <?php if ($lms_registration == '1') {
																																									echo 'checked="checked"';
																																								}
																																								if ($pagetype != 'applications') { ?> disabled <?php }
																																																			if ($lms_status == '1') {
																																																				echo "disabled";
																																																			} ?>>

														<label class="custom-control-label" for="registrationyes">Yes</label>

													</div>

												</div>

												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="lmsregistration" id="registrationno" class="custom-control-input" value="2" <?php if ($lms_registration == '2') {
																																									echo 'checked="checked"';
																																								}
																																								if ($pagetype != 'applications') { ?> disabled <?php }
																																																			if ($lms_status == '1') {
																																																				echo "disabled";
																																																			} ?>>

														<label class="custom-control-label" for="registrationno">No</label>

													</div>

												</div>

												<?php if ($lms_status == '1') { ?>

													<div class="col-md-6">

														<label>An account with the email <?php echo $email; ?> already exists on iopsatraining.co.za.</label>

													</div>

												<?php } ?>

											</div>







											<!-- <div class="row">

												<h4 class="card-title">Register on pirbonline.co.za LMS system</h4>

												<p>Note: The Plumbing Industry Registration Board works proactively to promote better plumbing practices in South Africa.

												Here you will find the PIRB’s mandatory induction programme, Continuous Professional Development (CPD) courses and so much more.</p>

												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="pirbonline_registration" id="registration_yes" class="custom-control-input" value="1" <?php if ($pirbonline_registration == '1') {
																																											echo 'checked="checked"';
																																										}
																																										if ($pagetype != 'applications') { ?> disabled <?php }
																																																					if ($pirbonline_status == '1') {
																																																						echo "disabled";
																																																					} ?>>

														<label class="custom-control-label" for="registration_yes">Yes</label>

													</div>

												</div>

												<div class="col-md-3">

													<div class="custom-control custom-radio">

														<input type="radio" name="pirbonline_registration" id="registration_no" class="custom-control-input" value="2" <?php if ($pirbonline_registration == '2') {
																																											echo 'checked="checked"';
																																										}
																																										if ($pagetype != 'applications') { ?> disabled <?php }
																																																					if ($pirbonline_status == '1') {
																																																						echo "disabled";
																																																					} ?>>

														<label class="custom-control-label" for="registration_no">No</label>

													</div>

												</div>

												<?php if ($pirbonline_status == '1') { ?>

													<div class="col-md-6">

														<label><?php echo $pirbonline_comments; ?></label>

													</div>

												<?php } ?>

											</div> -->









										</div>

									<?php } ?>



									<h4 class="card-title">Registration Card</h4>

									<!-- <p>Due to the high number of card returns and cost incurred, the registration fees do not include a registration card. Registration cards are available but must be requested separately.  If the registration card option is selected you will be billed accordingly.</p>					 -->

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Registration Card Required *</label>

												<?php

												echo form_dropdown('registration_card', $yesno, $registrationcard, ['id' => 'registration_card', 'class' => 'form-control', 'id' => 'registration_card'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6 deliverycardbox">

											<div class="form-group">

												<label>Method of Delivery of Card <span class="delivery_card_required">*</span></label>

												<?php
												unset($deliverycard[1]);
												echo form_dropdown('delivery_card', $deliverycard, $deliverycardid, ['id' => 'delivery_card', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

									</div>



								</div>

							</div>

						</div>
						<div class="row add_top_value">

							<div class="col-md-5">

								<h4 class="card-title">Identity Document *</h4>

								<div class="form-group">

									<div>

										<a data-lightbox="img" href="<?php echo $identityurl; ?>"><img src="<?php echo $identityimg; ?>" class="document_image" width="100"></a>

									</div>

									<input type="file" id="file" class="document_file" <?php echo $disabled3; ?>>

									<label for="file" class="choose_file" <?php echo (($disabled3 != '') ? 'style="opacity:0.4"' : ''); ?>>Choose File</label>

									<input type="hidden" name="image1" class="document percentageslide" value="<?php

																												echo $ID_document; ?>">

									<p>(Image/File Size Smaller than 5mb)</p>

								</div>

								<?php if ($roletype == '1' && !empty($result['experience_proof'])) { /* 02-12-2026: uploaded on the registration form */ ?>
									<h4 class="card-title">Proof of Practising Experience</h4>
									<div class="form-group">
										<a href="<?php echo $filepath . rawurlencode($result['experience_proof']); ?>" target="_blank"><?php echo htmlspecialchars($result['experience_proof'], ENT_QUOTES, 'UTF-8'); ?></a>
									</div>
								<?php } ?>

							</div>

							<div class="col-md-3">

								<h4 class="card-title">Photo ID *</h4>

								<div class="form-group">

									<div>
										<!-- 12/04/2023 -->
										<a data-lightbox="img" href="<?php echo $photoidurl; ?>" target="_blank"><img src="<?php echo $photoidimg; ?>" class="photo_image" width="100"></a>

									</div>

									<input type="file" id="file_2" class="photo_file">

									<label for="file_2" class="choose_file">Choose File</label>

									<input type="hidden" name="image2" class="photo percentageslide" value="<?php echo $file2; ?>">

									<p>(Image/File Size Smaller than 5mb)</p>

								</div>

							</div>

							<div class="col-md-4">
								<h4 class="card-title no-width">Important Information</h4>
								<ul class="file_up_points">
									<li>Photos must be no more than 6 months old</li>

									<li>Photos must be high quality</li>

									<li>Photos must be in colour</li>

									<li>Photos must have clear preferably white background</li>

									<li>Photos must be in sharp focus and clear</li>

									<li>Photo must be only of your head and shoulders</li>

									<li>You must be looking directly at the camera</li>

									<li>No sunglasses or hats</li>

									<li>File name is your NAME and SURNAME.</li>

								</ul>

								<a href="javascript:void(0);" data-toggle="modal" data-target="#photomodal">See Examples</a>

							</div>

						</div>



						<div class="card">

							<div class="card-header" id="PlumbersContactDetails">

								<h2 class="mb-0">

									<button class="btn btn-link tog-button tab2" type="button" aria-expanded="true" aria-controls="tab2">

										<?php echo $dynamictabtitle; ?> Contact Details

									</button>

								</h2>

							</div>

							<div id="tab2" class="toggle-open" aria-labelledby="PlumbersContactDetails" data-parent="#plumberaccordion">

								<div class="card-body">



									<div class="row">

										<div class="col-md-6">

											<h4 class="card-title">Physical Address</h4>

											<p class="tagline">Note: All delivery services will be sent to this address.</p>

											<div class="form-group">

												<label>Physical Address *</label>

												<input type="hidden" class="form-control" name="address[1][id]" value="<?php echo $addressid1; ?>">

												<input type="hidden" class="form-control" name="address[1][type]" value="1">

												<input type="text" class="form-control" name="address[1][address]" value="<?php echo $address1; ?>" <?php echo $disabled1; ?>>

											</div>





											<div class="form-group">

												<label>House Number</label>

												<input type="text"
													class="form-control"
													name="address[1][house]"
													value="<?php echo $house1; ?>"
													<?php echo $disabled1; ?>>

											</div>






										</div>

										<div class="col-md-6">

											<h4 class="card-title mb-0">Postal Address</h4>
											<label class="checkbox">
												<input type="checkbox" name="is_postal_same_as_physical" data-checkbox="checkbox1" value="1" <?php echo (($is_postal_same_as_physical == '1') ? 'checked="checked"' : ''); ?>>
												<input type="hidden" name="is_postal_same_as_physical_hidden" id="is_postal_same_as_physical_hidden" value="<?php echo (($is_postal_same_as_physical == '1') ? '1' : '0'); ?>">
												<p class="chklabel">Same as Physical address</p>
											</label>

											<p class="tagline">Note: All postal services will be sent to this address.</p>

											<div class="form-group">

												<label>Postal Address *</label>

												<input type="hidden" class="form-control" name="address[2][id]" value="<?php echo $addressid2; ?>">

												<input type="hidden" class="form-control" name="address[2][type]" value="2">

												<input type="text" class="form-control" name="address[2][address]" value="<?php echo $address2; ?>" <?php echo $disabled1; ?>>





											</div>

											<div class="form-group">

												<label>House Number</label>

												<input type="text"
													class="form-control"
													name="address[2][house]"
													value="<?php echo $house2; ?>"
													<?php echo $disabled1; ?>>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Province *</label>

												<?php

												echo form_dropdown('address[1][province]', $province, $province1, ['id' => 'province1', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Province *</label>

												<?php

												echo form_dropdown('address[2][province]', $province, $province2, ['id' => 'province2', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>City *</label>

												<?php

												echo form_dropdown('address[1][city]', [], $city1, ['id' => 'city1', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>City *</label>

												<?php

												echo form_dropdown('address[2][city]', [], $city2, ['id' => 'city2', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Suburb *</label>

												<?php

												echo form_dropdown('address[1][suburb]', [], $suburb1, ['id' => 'suburb1', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>



										<div class="col-md-6">

											<div class="form-group">

												<label>Suburb *</label>

												<?php

												echo form_dropdown('address[2][suburb]', [], $suburb2, ['id' => 'suburb2', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Area code *</label>

												<input type="text"
													class="form-control"
													name="address[1][postal_code]"
													value="<?php echo $postalcode1; ?>"
													<?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Area code *</label>

												<input type="text" class="form-control" name="address[2][postal_code]" value="<?php echo $postalcode2; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

									</div>

									<h4 class="card-title">Contact Details</h4>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Home Phone:</label>

												<input type="text" class="form-control" name="home_phone" id="home_phone" value="<?php echo $homephone; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Mobile Phone *</label>
												<!-- Added $disabled2 - 12/08/2022 -->
												<input type="text" class="form-control" name="mobile_phone" id="mobile_phone" value="<?php echo $mobilephone; ?>" <?php echo $disabled1 . $disabled2; ?>>

												<p>Note: All SMS and OTP notifications will be sent to this mobile number above.</p>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Work Phone:</label>

												<input type="text" class="form-control" name="work_phone" id="work_phone" value="<?php echo !empty($workphone) ? $workphone : $mobilephone; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Secondary Mobile Phone</label>

												<input type="text" class="form-control" name="mobile_phone2" id="mobile_phone2" value="<?php echo $mobilephone2; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Email Address *</label>

												<input type="text" class="form-control emailvalid" id="email" name="email" value="<?php echo $email; ?>" <?php echo $disabled1 . $disabled2; ?>>

												<p>Note: This email will be used as your user profile name and all emails notifications will be sent to it.</p>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Secondary Email Address</label>

												<input type="text" class="form-control" name="email2" id="email2" value="<?php echo $email2; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

									</div>



								</div>

							</div>

						</div>





						<div class="card">

							<div class="card-header" id="PlumbersBillingDetails">

								<h2 class="mb-0">

									<button class="btn btn-link tog-button tab3" type="button" aria-expanded="true" aria-controls="tab3">

										<?php echo $dynamictabtitle; ?> Billing Details

									</button>

								</h2>

							</div>

							<div id="tab3" class="toggle-open" aria-labelledby="PlumbersBillingDetails" data-parent="#plumberaccordion">

								<div class="card-body">



									<div class="row">

										<div class="col-md-4">

											<div class="form-group">

												<label>Billing Name *</label>

												<input type="text" class="form-control" name="company_name" value="<?php echo $companyname; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-4">

											<div class="form-group">

												<label>Company Reg Number</label>

												<input type="text" class="form-control" name="reg_no" value="<?php echo $regno; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-4">

											<div class="form-group">

												<label>Company VAT Number</label>

												<input type="text" class="form-control" name="vat_no" value="<?php echo $vatno; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

									</div>

									<div class="row">

										<div class="col-md-6">

											<div class="form-group">

												<label>Billing Email *</label>

												<input type="text" class="form-control percentageslide" name="billing_email" value="<?php echo $billingemail; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Billing Contact *</label>

												<input type="text" class="form-control percentageslide" id="billing_contact" name="billing_contact" value="<?php echo $billingcontact; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

									</div>
									<h4 class="card-title">Billing Address</h4>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label class="checkbox">
													<input type="checkbox" name="is_billing_same_as_physical" data-checkbox="checkbox1" value="1" <?php echo (($is_billing_same_as_physical == '1') ? 'checked="checked"' : ''); ?>>
													<input type="hidden" name="is_billing_same_as_physical_hidden" id="is_billing_same_as_physical_hidden" value="<?php echo (($is_billing_same_as_physical == '1') ? '1' : '0'); ?>">
													<p class="chklabel">Same as Physical address</p>
												</label>
											</div>
										</div>
									</div>
									<div class="row">

										<div class="col-md-12">

											<div class="form-group">

												<label>Billing Address *</label>

												<input type="hidden" class="form-control" name="address[3][id]" value="<?php echo $addressid3; ?>" <?php echo $disabled1; ?>>

												<input type="hidden" class="form-control" name="address[3][type]" value="3">

												<input type="text" class="form-control" name="address[3][address]" value="<?php echo $address3; ?>" <?php echo $disabled1; ?>>








											</div>

											<div class="form-group">

												<label>House Number</label>

												<input type="text"
													class="form-control"
													name="address[3][house]"
													value="<?php echo $house3; ?>"
													<?php echo $disabled1; ?>>

											</div>

										</div>

										<div class="col-md-12">

											<div class="form-group">

												<label>Province *</label>

												<?php

												echo form_dropdown('address[3][province]', $province, $province3, ['id' => 'province3', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-12">

											<div class="form-group">

												<label>City *</label>

												<?php

												echo form_dropdown('address[3][city]', [], $city3, ['id' => 'city3', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-12">

											<div class="form-group">

												<label>Suburb *</label>

												<?php

												echo form_dropdown('address[3][suburb]', [], $suburb3, ['id' => 'suburb3', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-6">

											<div class="form-group">

												<label>Area code *</label>

												<input type="text" class="form-control" name="address[3][postal_code]" value="<?php echo $postalcode3; ?>" <?php echo $disabled1; ?>>

											</div>

										</div>

									</div>



								</div>

							</div>

						</div>





						<div class="card">

							<div class="card-header" id="PlumbersEmloymentDetails">

								<h2 class="mb-0">

									<button class="btn btn-link tog-button tab4" type="button" aria-expanded="true" aria-controls="tab4">

										<?php echo $dynamictabtitle; ?> Emloyment Details

									</button>

								</h2>

							</div>

							<div id="tab4" class="toggle-open" aria-labelledby="PlumbersEmloymentDetails" data-parent="#plumberaccordion">

								<div class="card-body">



									<div class="row">

										<div class="col-md-12">

											<div class="form-group">

												<label>Your Employment Status</label>

												<?php

												echo form_dropdown('employment_details', $employmentdetail, $employmentdetailsid, ['id' => 'employment_details', 'class' => 'form-control', 'id' => 'employment_details'] + $disabled1array);

												?>

											</div>

										</div>

										<div class="col-md-12 companydetailsbox">

											<div class="form-group">



												<label>Company *</label>

												<?php

												echo form_dropdown('company_details', $company, $companydetailsid, ['id' => 'company_details', 'class' => 'form-control'] + $disabled1array);

												?>

											</div>

											<?php if ($roletype == '3') { ?>

												<p>If the Company does not appear on this list please ask the company to register with the PIRB. Once they have been approved and registered, return to the list and select the company</p>

												<!--<a href="javascript:void(0)">Register Company with the PIRB</a>-->

											<?php } ?>

										</div>

									</div>



								</div>

							</div>



						</div>

						<?php if ($formstatus == '0') { ?>

							<div class="card">

								<div class="card-header" id="PlumbersDesignation">

									<h2 class="mb-0">

										<button class="btn btn-link tog-button tab6" type="button" aria-expanded="true" aria-controls="tab6">

											<?php echo $dynamictabtitle; ?> Designation

										</button>

									</h2>

								</div>

								<!--senthil code start-->

								<div id="tab6" class="toggle-open" aria-labelledby="PlumbersDesignation" data-parent="#plumberaccordion">

									<div class="card-body">



										<div class="row">

											<div class="col-md-12 designationbox">

												<div class="form-group">

													<label>PIRB Designation</label>

													<?php

													echo form_dropdown('designation4', $designation4, $designation4id, ['id' => 'designation4', 'class' => 'form-control']);

													?>

												</div>

											</div>

											<?php if (isset($result['skills'])) { ?>

												<div class="designationattachment displaynone">

													<h4 class="card-title">Attachments</h4>

													<p>Please attach ALL your relevant trade certificates, course certificates, evidence that supports your registration application:</p>

													<table class="table table-bordered skilltable">

														<tr>

															<td>Date of Qualification/Skill Obtained</td>

															<td>Certificate Number</td>

															<td>Qualification Type</td>

															<td>Qualification Route</td>

															<td>Training Provider</td>

															<td>Attachments</td>

															<td>Action</td>

														</tr>

														<tr class="skillnotfound">
															<td colspan="7">No Record Found</td>
														</tr>

													</table>

													<div class="col-md-12 text-right">

														<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#skillmodal">Add Cert/Skill</button>

													</div>

													<input type="hidden" class="attachmenthidden" name="attachmenthidden">

													<?php echo $criminalact; ?>

												</div>

											<?php } ?>

										</div>



									</div>

								</div>



							</div>

						<?php } ?>





						<?php if (
							($approval_status == '1' && ($plumberstatusid == '0' || $plumberstatusid == '1' || $plumberstatusid == '8')) ||
							($approval_status == '0' && ($plumberstatusid == '0' || $plumberstatusid == '1') && $formstatus == '1') ||
							($approval_status == '2' && $plumberstatusid == '0')
						) { ?>






							<div class="card qualification_tab_wrapper displaynone">

								<div class="card-header" id="PlumbersQualificationCertificateDetails">

									<h2 class="mb-0">

										<button class="btn btn-link" type="button" data-toggle="collapse" data-target="#tab5" aria-expanded="true" aria-controls="tab5">

											<?php echo $dynamictabtitle; ?> Qualification/Certificate Details

										</button>

									</h2>

								</div>

								<div id="tab5" class="collapse show" aria-labelledby="PlumbersQualificationCertificateDetails" data-parent="#plumberaccordion">

									<div class="card-body">



										<table class="table table-bordered skilltable">

											<tr>

												<td>Date of Qualification/Skill Obtained</td>

												<td>Certificate Number</td>

												<td>Qualification Type</td>

												<td>Qualification Route</td>

												<td>Training Provider</td>

												<td>Attachments</td>

												<?php if (!isset($psidconfig) && $disabled1 == '') { ?>

													<td>Action</td>

												<?php } ?>

											</tr>

											<tr class="skillnotfound">
												<td colspan="7">No Record Found</td>
											</tr>

										</table>

										<?php if (!isset($psidconfig) && $roletype != '3') { ?>

											<div>

												<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#skillmodal">Add Cert/Skill</button>

											</div>

										<?php } ?>

										<input type="hidden" class="attachmenthidden" name="attachmenthidden">



									</div>

								</div>

							</div>

						<?php } ?>



					</div>



					<?php if (!isset($psidconfig)) { ?>

						<div class="col-md-12 text-right">

							<input type="hidden" name="usersdetailid" value="<?php echo $usersdetailid; ?>">

							<input type="hidden" name="usersplumberid" value="<?php echo $usersplumberid; ?>">

							<input type="hidden" name="usertype" value="<?php echo $roletype; ?>">

							<input type="hidden" name="pirbonline_registration" value="<?php echo $pirbonline_registration; ?>">

							<input type="hidden" name="pirbonline_regno" value="<?php echo $pirbonline_regno; ?>">

							<input type="hidden" name="card_front" id="card_front" value="">
							<input type="hidden" name="card_back" id="card_back" value="">

							<?php if (!isset($disablebtn)) {

								if ($formstatus == '0') { ?>

									<div class="col-md-12 text-right">



										<button type="button" id="submit2" class="btn btn-primary saveplumber">Save</button>

									</div>

								<?php } ?>



								<!--  <input type="submit" value="" name="submit" id="submitbtn" class="displaynone"> -->

								<?php //if($approval_status!=2) {
								?>



								<input type="submit" value="" name="submit" id="submitbtn" class="displaynone">

								<?php

								$btnDisplaycondt = '';
								$id = 'id="plumbersubmit"';

								if ($roletype == '1') {
									if (($approval_status == '0')) {
										if ($formstatus != '0') {
											$btnDisplaycondt = 'style="display:none;"';
											$id = '';
										}
									}
								}
								?>


								<button type="button" <?php echo $id; ?> class="btn btn-primary" <?php echo $btnDisplaycondt; ?>>Submit</button> <?php //}
																																					?>



							<?php  } ?>

						</div>

					<?php } ?>



				</div>

			</div>

		</div>

	</div>

</form>



<div id="skillmodal" class="modal fade" role="dialog">

	<div class="modal-dialog modal-lg">

		<div class="modal-content">

			<form class="skillform">

				<div class="modal-header">

					<h4 class="modal-title">Add a Qualification/Skill</h4>

					<button type="button" class="close" data-dismiss="modal">&times;</button>

				</div>

				<div class="modal-body">

					<div class="row">

						<div class="col-md-12">

							<div class="form-group">

								<label>Date of Qualification/Skill Obtained</label>

								<div class="input-group">

									<input type="text" class="form-control skill_date" name="skill_date" data-date='datepicker'>

									<div class="input-group-append">

										<span class="input-group-text"><i class="icon-calender"></i></span>

									</div>

								</div>

							</div>

						</div>

						<div class="col-md-12">

							<div class="form-group">

								<label>Certificate Number</label>

								<input type="text" class="form-control skill_certificate" name="skill_certificate">

							</div>

						</div>

						<div class="col-md-12">

							<div class="form-group">

								<label>Qualification Type *</label>

								<?php

								echo form_dropdown('skill_qualification_type', $qualificationtype, '', ['id' => 'skill_qualification_type', 'class' => 'form-control skill_qualification_type']);

								?>

							</div>

						</div>

						<div class="col-md-12">

							<div class="form-group">

								<label>Qualification/Skills Route</label>

								<?php

								echo form_dropdown('skill_route', $qualificationroute, '', ['id' => 'skill_route', 'class' => 'form-control skill_route']);

								?>

							</div>

						</div>

						<div class="col-md-12">

							<div class="form-group">

								<label>Training Provider</label>

								<input name="skill_training" type="text" class="form-control skill_training">

							</div>

						</div>

						<div class="col-md-12">

							<div class="form-group">

								<div>

									<img src="<?php echo base_url() . 'assets/images/profile.jpg'; ?>" class="skill_attachment_image" width="100">

								</div>

								<input type="file" class="skill_attachment_file">

								<input type="hidden" name="skill_attachment" class="skill_attachment">

								<p>(Image/File Size Smaller than 5mb)</p>

							</div>

						</div>

					</div>

				</div>

				<div class="modal-footer">

					<input type="hidden" name="skill_id" class="skill_id">

					<input type="hidden" name="user_id" value="<?php echo $userid; ?>">

					<button type="button" class="btn btn-success skillsubmit">Submit</button>

					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

				</div>

			</form>

		</div>

	</div>

</div>



<div id="photomodal" class="modal fade" role="dialog">

	<div class="modal-dialog">

		<div class="modal-content">

			<div class="modal-body">

				<div class="row">

					<div class="col-md-12 text-center">

						<img src="<?php echo base_url() . 'assets/images/photoid.png'; ?>">

					</div>

				</div>

			</div>

		</div>

	</div>

</div>
<!-- ID Card - 25/01/2023 -->
<?php
$generate_card = ($result['is_modified'] == '1') ? '1' : '0';
if (isset($cardImage)) {
	if (!function_exists('imageconversion')) {

		function imageconversion($path)
		{
			$type = pathinfo($path, PATHINFO_EXTENSION);
			$data = file_get_contents($path);
			return 'data:image/' . $type . ';base64,' . base64_encode($data);
		}
	}
	$plumber_icon_1 = imageconversion(base_url() . 'assets/images/card/Learner_plumber.png');
	$card_bg_color_1 = '#009b00';
	$card_text_1 = $designation22['1'];
	$plumber_icon_2 = imageconversion(base_url() . 'assets/images/card/Technical_Assistant.png');
	$card_bg_color_2 = '#00f';
	$card_text_2 = $designation22['2'];
	$plumber_icon_3 = imageconversion(base_url() . 'assets/images/card/Technical_Operator.png');
	$card_bg_color_3 = '#800080';
	$card_text_3 = $designation22['3'];
	$plumber_icon_4 = imageconversion(base_url() . 'assets/images/card/licensed_plumber.png');
	$card_bg_color_4 = '#e80000';
	$card_text_4 = $designation22['4'];
	$plumber_icon_5 = imageconversion(base_url() . 'assets/images/card/licensed_plumber.png');
	$card_bg_color_5 = '#804000';
	$card_text_5 = $designation22['5'];
	$plumber_icon_6 = imageconversion(base_url() . 'assets/images/card/Master-plumber.png');
	$card_bg_color_6 = '#ff8000';
	$card_text_6 = $designation22['6'];

	echo '<div>' . $cardImage . '</div>';
}
?>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.js" type="text/javascript"></script>
<script type="text/javascript">
	var call_ID_generate = '<?php echo $generate_card;  ?>';
	if (call_ID_generate == '1') {
		createCardImage('auto');
	}



	var userid = '<?php echo $userid; ?>';

	var filepath = '<?php echo $filepath; ?>';

	var pdfimg = '<?php echo $pdfimg; ?>';

	var type = '<?php echo $type; ?>';

	var roletype = '<?php echo $roletype; ?>';

	var qualificationtype = $.parseJSON('<?php echo json_encode($qualificationtype); ?>');



	var pirbmsgcount = '<?php echo $popupcount; ?>';



	$(function() {

		select2('#plumberstatus, #designation2, #title, #gender, #racial, #nationality, #othernationality, #homelanguage, #disability, #citizen, #registration_card, #delivery_card, #province1, #city1, #suburb1, #province2, #city2, #suburb2, #province3, #city3, #suburb3, #employment_details, #company_details, #skill_qualification_type, #skill_route');

		datepicker('.dob');
		customDatepicker('.skill_date', ['ydEnddate']); /* 13/07/2022 - card 293 & 296 */

		//inputmask('#home_phone, #work_phone, #mobile_phone, #mobile_phone2, #billing_contact', 1);

		fileupload([".document_file", "./assets/uploads/plumber/" + userid + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff']], ['.document', '.document_image', filepath, pdfimg]);

		fileupload([".photo_file", "./assets/uploads/plumber/" + userid + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff']], ['.photo', '.photo_image', filepath, pdfimg]);

		fileupload([".skill_attachment_file", "./assets/uploads/plumber/" + userid + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff']], ['.skill_attachment', '.skill_attachment_image', filepath, pdfimg]);

		citysuburb(['#province1', '#city1', '#suburb1'], ['<?php echo addslashes($city1); ?>', '<?php echo addslashes($suburb1); ?>']);

		citysuburb(['#province2', '#city2', '#suburb2'], ['<?php echo addslashes($city2); ?>', '<?php echo addslashes($suburb2); ?>']);

		citysuburb(['#province3', '#city3', '#suburb3'], ['<?php echo addslashes($city3); ?>', '<?php echo addslashes($suburb3); ?>']);



		var nationality = $('#nationality').val();

		othernationalityidcardbox(nationality, 1);



		var registrationcard = $('#registration_card').val();

		deliverycardbox(registrationcard);



		var employmentdetails = $('#employment_details').val();

		companydetailsbox(employmentdetails);



		var designationid = '<?php echo $designationid; ?>';

		if (designationid != '') $('input[name="designation"][value="' + designationid + '"]').prop('checked', true);

		designationattachment(designationid);



		var designation2id = '<?php echo $designation2id; ?>';

		designationcondition(designation2id);



		var approvalstatus = '<?php echo $approval_status; ?>';

		if (approvalstatus != '') $('.approvalstatus[value="' + approvalstatus + '"]').data('approvalStatusValue', true);

		rejectwrapper(approvalstatus);



		applicationstatus();

		rejectother();



		var skill = $.parseJSON('<?php echo addslashes(json_encode($skills)); ?>');

		if (skill.length > 0) {

			$(skill).each(function(i, v) {

				var skillsplit = v.split('@@@');

				var skilldata = {
					status: 1,
					result: {
						id: skillsplit[0],
						date: skillsplit[2],
						certificate: skillsplit[3],
						qualification: skillsplit[4],
						skillname: skillsplit[8],
						training: skillsplit[6],
						attachment: skillsplit[7]
					}
				}

				skills(skilldata);

			})

		}



		$('.exportcard-class').click(function() {

			var id = '<?php echo $userid; ?>';

			var form_data = new FormData();

			form_data.append("id", id);

			$.ajax({

				data: form_data,

				type: 'POST',

				url: '<?php echo base_url() . 'admin/plumber/index/exportcard'; ?>',

				contentType: false,

				cache: false,

				processData: false,

				beforeSend: function() {

					$('.modalloader').html('<img src="<?php echo base_url() . 'assets/images/ajax-loader.gif'; ?>" height="50" width="50"/>');

				},

				success: function(data)

				{

					$('.modalloader').hide();

					sweetalertautoclose('Card Exported Sucessfully.');



				}

			});

		});

		$.validator.addMethod("newEmailValidation", function(value, element) {

			if (value === '') {
				return true;
			}

			var response = '';

			$.ajax({
				url: "<?php echo base_url() . 'authentication/login/new_emailvalidation'; ?>",
				type: "post",
				async: false,
				data: {
					email: value,
					id: userid,
					type: 3
				},
				success: function(data) {
					response = $.trim(data);
				}
			});

			if (response == 'invalid') {
				$(element).data('email-validation-error', 'invalid');
				return false;
			}

			if (response == 'exists') {
				$(element).data('email-validation-error', 'exists');
				return false;
			}

			$(element).removeData('email-validation-error');

			return true;

		}, function(value, element) {

			var error = $(element).data('email-validation-error');

			if (error == 'invalid') {
				return "Please Enter Valid Mail";
			}

			return "Email already exists.";
		});



		$.validator.addMethod("southAfricanIdDob", function(value, element) {

			var dob = $('#dob').val();

			// Skip validation if fields are empty
			if (value === '' || dob === '') {
				return true;
			}

			// Expect DOB format: dd-mm-yyyy
			var dobParts = dob.split('-');

			if (dobParts.length !== 3) {
				return false;
			}

			var day = dobParts[0];
			var month = dobParts[1];
			var year = dobParts[2].slice(-2);

			// Compare with first 6 digits of SA ID
			var idDob = year + month + day;

			return value.substring(0, 6) === idDob;

		}, "South African ID or Date of Birth is incorrect");


		validation(

			'.form2',

			{



				title: {

					required: true,

				},

				dob: {

					required: true,

				},

				name: {

					required: true,

					lettersonly: true

				},

				surname: {

					required: true,

					//lettersonly	: true,

					lettersandhypenonly: true,

				},

				gender: {

					required: true,

				},

				racial: {

					required: true,

				},

				nationality: {

					required: true,

				},

				idcard: {
					digits: true,
					maxlength: 13,

					minlength: 13,

					southAfricanIdDob: true,

					remote: {

						url: "<?php echo base_url() . 'ajax/index/ajaxplumberidentitynumberprofile'; ?>",

						type: "post",

						async: false,

						data: {

							idcard: function() {
								return $("#idcard").val();
							},

							id: userid,

							roletype: roletype

						}

					}

				},

				othernationality: {

					required: function() {

						return $('#nationality').val() == "2";

					}

				},

				otheridcard: {

					required: function() {

						return $('#nationality').val() == "2";

					},

					remote: {

						url: "<?php echo base_url() . 'ajax/index/ajaxplumberidentitynumberprofile'; ?>",

						type: "post",

						async: false,

						data: {

							otheridcard: function() {
								return $("#otheridcard").val();
							},

							id: userid,

							roletype: roletype

						}

					}

				},

				homelanguage: {

					required: true,

				},

				disability: {

					required: false,

				},

				citizen: {

					required: true,

				},

				/*image1 : {

					required	: true,

				},*/

				image2: {

					required: true,

				},

				registration_card: {

					required: true,

				},

				delivery_card: {

					required: function() {

						return $('#registration_card').val() == "1";

					}

				},

				'address[1][address]': {

					required: true,

				},

				'address[2][address]': {

					required: true,

				},

				'address[1][suburb]': {

					required: true,

				},

				'address[2][suburb]': {

					required: true,

				},

				'address[1][city]': {

					required: true,

				},

				'address[2][city]': {

					required: true,

				},

				'address[1][province]': {

					required: true,

				},

				'address[1][house]': {
					digits: true
				},

				'address[2][house]': {
					digits: true
				},

				'address[3][house]': {
					digits: true
				},

				'address[2][province]': {

					required: true,

				},

				'address[1][postal_code]': {

					//required	: true,

					number: true,

					maxlength: 4,

					minlength: 4

				},

				'address[2][postal_code]': {

					//required	: true,

					number: true,

					maxlength: 4,

					minlength: 4

				},

				mobile_phone: {

					required: true,

					//minlength	: min,

				},

				email: {

					required: true,

					email: true,

					// remote: {

					// 	url: "<?php echo base_url() . 'authentication/login/emailvalidation'; ?>",

					// 	type: "post",

					// 	async: false,

					// 	data: {

					// 		id: userid,

					// 		type: type

					// 	}

					// }

					newEmailValidation: true



				},

				email2: {

					//required	: true,

					//email		: true,				

				},

				company_name: {

					required: true,
					noSpace: true /* Added on 11/07/2022 */

				},

				billing_email: {

					required: true,

					email: true

				},

				billing_contact: {

					required: true

				},

				'address[3][address]': {

					required: true,

				},

				'address[3][suburb]': {

					required: true,

				},

				'address[3][city]': {

					required: true,

				},

				'address[3][province]': {

					required: true,

				},

				'address[3][postal_code]': {

					//required	: true,

					number: true,

					maxlength: 4,

					minlength: 4

				},

				company_details: {

					required: function() {

						return $("#employment_details").val() == "1";

					}

				},

				designation4: {

					required: true,

				},

				//attachmenthidden 	: {

				//required:  	function() {

				//return roletype!="3" && ($("#designation2").val() == "4" || $("#designation2").val() == "5" || $("#designation2").val() == "6");

				//},

				//remote	: 	{

				//url		: 	"<?php echo base_url() . 'ajax/index/ajaxqualificationvalidation'; ?>",

				//type	: 	"post",

				//async	: 	false,

				//data	: 	{

				//id 			: 	userid,

				//roletype 	: 	roletype,

				//designation	: 	function() {

				//return $("#designation2").val();

				//}

				//}

				//}

				//},

				qualification_year: {

					required: function() {

						if ($('#approval_designation').val() != ' ') {
							return ($("#approval_designation").val() == "4" || $("#approval_designation").val() == "5" || $("#approval_designation").val() == "6");
						} else {
							return (($("#designation2").val() == "4") || ($("#designation2").val() == "5") || ($("#designation2").val() == "6"));
						}

					},

					number: true,

					maxlength: 4,

					minlength: 4

				},

				suspension_reason: {

					required: function() {

						return ($("#plumberstatus").val() == "6");



					}

				}



			},

			{

				title: {

					required: "Tittle field is required.",

				},

				name: {

					required: "Name field is required."

				},

				dob: {

					required: "DOB field is required.",

				},

				surname: {

					required: "Surname field is required.",

				},

				gender: {

					required: "Gender field is required.",

				},

				racial: {

					required: "Racial field is required.",

				},

				nationality: {

					required: "nationality field is required.",

				},

				idcard: {
					digits: "Please Enter Numbers Only.",
					maxlength: "Please Enter 13 Numbers Only.",

					minlength: "Please Enter 13 Numbers Only.",

					southAfricanIdDob: "South African ID or Date of Birth is incorrect",

					remote: "ID Number already exists."

				},

				othernationality: {

					required: "Other nationality field is required.",

				},

				otheridcard: {

					required: "Alternative ID Card field is required.",

					remote: "Alternative ID already exists."

				},

				homelanguage: {

					required: "Home Language field is required.",

				},

				disability: {

					required: "Disability field is required.",

				},

				citizen: {

					required: "Citizen field is required.",

				},

				image1: {

					required: "Identity Document field is required.",

				},

				image2: {

					required: "Photo ID field is required.",

				},

				registration_card: {

					required: "Registration Card field is required.",

				},

				delivery_card: {

					required: "Delivery_card field is required.",

				},

				'address[1][address]': {

					required: "Address  field is required.",

				},

				'address[2][address]': {

					required: "Address  field is required.",

				},

				'address[1][suburb]': {

					required: "Suburb  field is required.",

				},

				'address[2][suburb]': {

					required: "Suburb  field is required.",

				},

				'address[1][city]': {

					required: "City  field is required.",

				},

				'address[2][city]': {

					required: "City  field is required.",

				},

				'address[1][province]': {

					required: "Province  field is required.",

				},

				'address[2][province]': {

					required: "Province  field is required.",

				},

				'address[1][house]': {
					digits: "Please Enter Numbers Only."
				},

				'address[2][house]': {
					digits: "Please Enter Numbers Only."
				},

				'address[3][house]': {
					digits: "Please Enter Numbers Only."
				},

				'address[1][postal_code]': {
					digits: "Please Enter Numbers Only.",
					minlength: "Please Enter 4 Digits.",
					maxlength: "Please Enter 4 Digits."
				},

				'address[2][postal_code]': {

					//required	: "Postal code field is required.",

					number: "Numbers Only.",

					maxlength: "Please enter 4 number.",

					minlength: "Please enter 4 number"

				},

				mobile_phone: {

					required: "Mobile phone  field is required.",

					//minlength	: "Please enter 10 number.",

				},

				email: {

					required: "Email  field is required.",

					email: "Please Enter Valid Mail",

					remote: "Email already exists."

				},

				email2: {

					//required	: "Secondary Email is required.",

					//email       : "Please Enter Valid Mail",

					//remote		: "Email already exists."

				},

				company_name: {

					required: "Billing name field is required.",

				},

				billing_email: {

					required: "Billing email field is required.",

					email: "Enter valid email address"

				},

				billing_contact: {

					required: "Billing contact field is required.",

				},

				'address[3][address]': {

					required: "Address field is required.",

				},

				'address[3][suburb]': {

					required: "Suburb field is required.",

				},

				'address[3][city]': {

					required: "City field is required.",

				},

				'address[3][province]': {

					required: "province field is required.",

				},

				'address[3][postal_code]': {

					//required	: "Postal Code field is required.",

					number: "Numbers Only",

					maxlength: "Please enter 4 number.",

					minlength: "Please enter 4 number"

				},

				company_details: {

					required: "Please select company.",

				},

				designation4: {

					required: "Please select designation.",

				},

				attachmenthidden: {

					required: "No qualifications found",

					remote: "Add the relevant qualification to the table."

				},

				qualification_year: {

					required: "Please select qualification year.",

					number: "Numbers Only",

					maxlength: "Please enter 4 digits number.",

					minlength: "Please enter 4 digits number."

				},

				suspension_reason: {

					required: "Please enter Suspension reason.",

				}

			},

			{

				ignore: [],


			}

		);

		$('.form2').validate({
			invalidHandler: function(event, validator) {

				if (validator.errorList.length) {

					var firstError = $(validator.errorList[0].element);

					$('html, body').animate({
						scrollTop: firstError.offset().top - 120
					}, 500);

					firstError.focus();
				}
			}
		});



		validation(

			'.skillform',

			{

				// skill_date: {

				// 	required: true,

				// },

				// skill_certificate: {

				// 	required: true,

				// },

				skill_qualification_type: {

					required: true,

				},

				// skill_route: {

				// 	required: true,

				// },

				// skill_training: {

				// 	required: true,

				// },

				skill_attachment: {

					required: true,

				}

			},

			{

				// skill_date: {

				// 	required: "Please Enter Skill Date.",

				// },

				// skill_certificate: {

				// 	required: "Please Enter Skill certificate Number.",

				// },

				skill_qualification_type: {

					required: "Please Select Qualification Type.",

				},

				// skill_route: {

				// 	required: "Please Select Employment Status.",

				// },

				// skill_training: {

				// 	required: "Please Enter Training Provider.",

				// },

				skill_attachment: {

					required: "Choose File Please",

				}

			},

			{

				ignore: []

			}



		);



		/*validation(

			'.form1',

			{

				qualification_year : {

					required	: true,

				}

			},

			{

				qualification_year 	: {

					required	: "Please Enter qualification year.",

				}

			}



			);*/





		if (pirbmsgcount > 0) {

			$('#pirb_msg_modal' + 1).modal('show');

		}



		// $('#custom_close').click(function(){

		// 	$.ajax({

		//       	data: {'msgid' : $(this).attr('data-msgid'), 'userid' : '<?php echo $userid; ?>'},

		//         type: 'POST',

		//         url: '<?php echo base_url() . 'plumber/profile/index/readmesg'; ?>',

		//            success:function(data)

		//         {

		//          	console.log(data);

		//         }

		// 	});

		// });



	})

	/* 13/07/2022 - card 293 & 296 */
	function customDatepicker(selector, extras = [], custom = {}) {
		var options = {};
		options['format'] = 'dd-mm-yyyy';
		options['autoclose'] = true;
		if ($.inArray('ydEnddate', extras) != -1) {
			var prevdate = new Date();
			prevdate.setDate(prevdate.getDate() - 1)
			options['endDate'] = prevdate;
		}

		$(selector).datepicker(options).on('keypress paste', function(e) {
			e.preventDefault();
			return false;
		});
	}

	$('#nationality').change(function() {

		othernationalityidcardbox($(this).val());

	})



	function popupclose(id) {

		$.ajax({

			data: {
				'msgid': id,
				'userid': '<?php echo $userid; ?>'
			},

			type: 'POST',

			url: '<?php echo base_url() . 'ajax/index/readmesg'; ?>',

			async: false,

			success: function(data)

			{

				console.log(data);

			}

		});

	}





	function othernationalityidcardbox(value, citizen = '') {

		if (value == '2') {

			// $('#idcard').val('').prop('readonly', true);

			// $('#otheridcard').prop('readonly', false);

			// $('.othernationalityidcardbox').show();

		} else { 

			$('#idcard').prop('readonly', false);

			$('#otheridcard').val('').prop('readonly', true);

			$('.othernationalityidcardbox').hide();

		}



		$('#citizen option[value="4"]').removeAttr('disabled');



		if (value == '1') {

			$('#citizen').val('4').trigger('change');;

		} else if (value == '2') {

			$('#citizen option[value="4"]').attr('disabled', 'disabled');

			$('#citizen').val('2').trigger('change');

		}



		if (citizen == 1) $('#citizen').val('<?php echo $citizenid; ?>').trigger('change');

	}



	$('#registration_card').change(function() {

		deliverycardbox($(this).val());

	})



	function deliverycardbox(value) {

		if (value == '1') {

			$('.deliverycardbox').show();

		} else {

			$('.deliverycardbox').hide();

		}

	}



	$('#employment_details').change(function() {

		companydetailsbox($(this).val());

	})



	function companydetailsbox(value) {

		if (value == '1') {

			$('.companydetailsbox').show();

		} else {

			$('.companydetailsbox').hide();

		}

	}



	$('.designation').click(function() {

		designationattachment($(this).val());

	})



	function designationattachment(value) {

		if (value == '4') {

			$('.designationattachment').removeClass('displaynone');

		} else {

			$('.designationattachment').addClass('displaynone');

		}

	}

	$('#designation4').click(function() {

		designation4attachment($(this).val());

	})



	function designation4attachment(value) {

		if (value == '4') {

			$('.designationattachment').removeClass('displaynone');

		} else {

			$('.designationattachment').addClass('displaynone');

		}

	}



	$('#skillmodal').on('hidden.bs.modal', function() {

		skillsclear();

	})



	$('.skillsubmit').click(function() {

		if ($('.skillform').valid())

		{

			var data = $('.skillform').serialize();

			ajax('<?php echo base_url() . "ajax/index/ajaxskillaction"; ?>', data, skills);

		}

	})



	function skills(data) {

		if (data.status == 1) {

			var result = data.result;



			$(document).find('.skillappend[data-id="' + result.id + '"]').remove();



			if (result.attachment != undefined && result.attachment != '') {

				var ext = result.attachment.split('.').pop().toLowerCase();

				if (ext == 'jpg' || ext == 'jpeg' || ext == 'png') {

					var attachment = '<a href="' + filepath + (result.attachment) + '" target="_blank"><img src="' + filepath + (result.attachment) + '" width="50"></a>';

				} else if (ext == 'pdf') {

					var attachment = '<a href="' + filepath + (result.attachment) + '" target="_blank"><?php echo base_url() . "assets/images/pdf.png" ?></a>';

				}

			} else {

				var attachment = '';

			}



			var psidconfig = '<?php echo !isset($psidconfig) ? "1" : ''; ?>';

			var disabled1 = '<?php echo $disabled1; ?>';



			if (psidconfig == '1' && disabled1 == '') {
				var action = '<td>\
									<a href="javascript:void(0);" class="skilledit" data-id="' + result.id + '"><i class="fa fa-pencil-alt"></i></a>\
									<a href="javascript:void(0);" class="skillremove" data-id="' + result.id + '"><i class="fa fa-trash"></i></a>\
								</td>';
			} else {
				var action = '';
			}

			var appenddata = '\
								<tr class="skillappend" data-id="' + result.id + '">\
									<td>' + (result.date ? formatdate(result.date, 1) : '') + '</td>\
									<td>' + ((result.certificate != undefined && result.certificate != '') ? result.certificate : "") + '</td>\
									<td>' + ((result.qualification != undefined && result.qualification != '' && qualificationtype[result.qualification] != undefined) ? qualificationtype[result.qualification] : "") + '</td>\
									<td>' + ((result.skillname != undefined && result.skillname != '') ? result.skillname : "") + '</td>\
									<td>' + ((result.training != undefined && result.training != '') ? result.training : "") + '</td>\
									<td>' + ((attachment != undefined && attachment != '') ? attachment : "") + '</td>\
									' + action + '\
								</tr>\
							';


			$('.skilltable').append(appenddata);

		}



		$('#skillmodal').modal('hide');



		skillsextras();

	}



	$(document).on('click', '.skilledit', function() {

		ajax('<?php echo base_url() . "ajax/index/ajaxskillaction"; ?>', {
			'skillid': $(this).attr('data-id'),
			'action': 'edit'
		}, skillsedit);

	})



	function skillsedit(data) {

		if (data.status == 1) {

			var result = data.result;



			$('.skill_date').val(result.date ? formatdate(result.date, 1) : '');

			$('.skill_certificate').val(((result.certificate != undefined && result.certificate != '') ? result.certificate : ""));

			$('.skill_qualification_type').val(((result.qualification != undefined && result.qualification != '') ? result.qualification : "")).trigger('change');

			$('.skill_route').val(((result.skills != undefined && result.skills != '') ? result.skills : "")).trigger('change');

			$('.skill_training').val(((result.training != undefined && result.training != '') ? result.training : ""));

			$('.skill_attachment').val(((result.attachment != undefined && result.attachment != '') ? result.attachment : ""));



			if (result.attachment != undefined && result.attachment != '') {

				var ext = result.attachment.split('.').pop().toLowerCase();

				if (ext == 'jpg' || ext == 'jpeg' || ext == 'png') {

					$('.skill_attachment_image').attr('src', filepath + (result.attachment));

				} else if (ext == 'pdf') {

					$('.skill_attachment_image').attr('src', '<?php echo base_url() . "assets/images/pdf.png" ?>');

				}

			}



			$('.skill_id').val(result.id);

			$('#skillmodal').modal('show');

		}

	}





	$(document).on('click', '.skillremove', function() {

		ajax('<?php echo base_url() . "ajax/index/ajaxskillaction"; ?>', {
			'skillid': $(this).attr('data-id'),
			'action': 'delete'
		}, skillsremove);

		$(this).parent().parent().remove();

		skillsextras();



		$('.attachmenthidden').valid();

	})



	function skillsremove(data) {}



	function skillsclear() {

		$('.skill_date, .skill_certificate, .skill_training, .skill_attachment').val('');

		$('.skill_attachment_image').attr("src", "<?php echo base_url() . 'assets/images/profile.jpg'; ?>");

		$('.skillform').find("p.error_class_1").remove();

		$('.skillform').find(".error_class_1").removeClass('error_class_1');

		$('.skill_route').val('').trigger('change');

		$('.skill_qualification_type').val('').trigger('change');



		$('.attachmenthidden').valid();

	}



	function skillsextras() {

		if ($(document).find('.skillappend').length) {

			$('.skillnotfound').hide();

			$('.attachmenthidden').val('1');

		} else {

			$('.skillnotfound').show();

			$('.attachmenthidden').val('');

		}



		$(".attachmenthidden").removeData("previousValue");

	}



	$('#plumbersubmit').click(function() {

		if ($('.form2').valid() && $('.form2').valid()) {

			input_check();

			//$('.form2').submit();

			//$('#submitbtn').attr('value', 'submit').click();		  



		} else {

			$('.error_class_1').parents('.collapse').addClass('show');

			setTimeout(function() {
				var firstError = $('.error_class_1').first();
				if (firstError.length) {
					$('html, body').animate({
						scrollTop: firstError.offset().top - 120
					}, 500);
					firstError.focus();
				}
			}, 200);

		}

	})



	// senthil code start

	function input_check() {

		//mobile_phone,billing_contact is only required

		var mobileField_return = mobile_phone();



		if (mobileField_return == '1') var home_phone_return = home_phone();

		if (home_phone_return == '1') var work_phone_return = work_phone();

		if (work_phone_return == '1') var mobile_phone2_return = mobile_phone2();



		if (mobile_phone2_return == '1') var billing_contact_return = billing_contact();



		if (billing_contact_return == '1') var secondaryemail_return = secondaryemail_check();



		if (secondaryemail_return == '1') {

			//$('.form2').submit();
			$('#submitbtn').attr('value', 'submit').click();

		}



		function mobile_phone() {

			var phone_number = $('#mobile_phone').val();

			var phone = phone_number.trim();

			var firstThree = phone.substring(0, 1);



			if (phone.indexOf('0') == 0) {

				var final_return = 'true';

				if (phone.length < '10') {

					alert("Enter 10 digit Mobile Number");

					$('#mobile_phone').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else if (phone.length > '10') {

					alert("Enter only 10 digit");

					$('#mobile_phone').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					//alert("input is correct_mobilephone");

					final_return = 1;

					return final_return;



				}



			} else if (firstThree == '+') {

				if (phone.length < '12') {

					var final_return = 'true';

					alert("Enter 12 digit Mobile Number");

					$('#mobile_phone').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else if (phone.length > '12') {



					alert("Enter only 12 digit");

					$('#mobile_phone').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					final_return = 1;

					return final_return;

				}



			} else if (isNaN(phone)) {

				alert("Allowed only numbers");

				$('#mobile_phone').focus();

				event.preventDefault();

				final_return = 0;

				return final_return;

			} else {

				alert("Number must start with zero or +");

				$('#mobile_phone').focus();

			}

		}

		// 

		function billing_contact() {

			var billing_contact = $('#billing_contact').val();

			var billing_contactfirstThree = billing_contact.substring(0, 1);







			if (billing_contact.indexOf('0') == 0) {

				var final_return = 'true';

				if (billing_contact.length < '10') {

					alert("Enter 10 digit Mobile Number");

					$('#billing_contact').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else if (billing_contact.length > '10') {

					alert("Enter only 10 digit");

					$('#billing_contact').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					final_return = 1;

					return final_return;



				}



			} else if (billing_contactfirstThree == '+') {

				if (billing_contact.length < '12') {

					alert("Enter 12 digit Mobile Number");

					$('#billing_contact').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else if (billing_contact.length > '12') {

					alert("Enter only 12 digit");

					$('#billing_contact').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					//alert("check");

					final_return = 1;

					return final_return;

				}



			} else if (isNaN(billing_contact)) {

				alert("Allowed only numbers");

				$('#billing_contact').focus();

				event.preventDefault();

				final_return = 0;

				return final_return;

			} else {

				alert("Number must start with zero or +");

				$('#billing_contact').focus();

			}



		}

		//

		function home_phone() {

			var home_phone = $('#home_phone').val();

			var home_phonefirstThree = home_phone.substring(0, 1);



			if (home_phone === "") {

				final_return = 1;

				return final_return;

			} else {

				if (home_phone.indexOf('0') == 0) {

					var final_return = 'true';

					if (home_phone.length < '10') {

						alert("Enter 10 digit Mobile Number");

						$('#home_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else if (home_phone.length > '10') {

						alert("Enter only 10 digit");

						$('#home_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else {

						final_return = 1;

						return final_return;



					}



				} else if (home_phonefirstThree == '+') {

					if (home_phone.length < '12') {

						alert("Enter 12 digit Mobile Number");

						$('#home_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else if (home_phone.length > '12') {

						alert("Enter only 12 digit");

						$('#home_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else {

						final_return = 1;

						return final_return;

					}



				} else if (isNaN(home_phone)) {

					alert("Allowed only numbers");

					$('#home_phone').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					alert("Number must start with zero or +");

					$('#home_phone').focus();

				}

			}



		}



		function work_phone() {

			var work_phone = $('#work_phone').val();

			var work_phonefirstThree = work_phone.substring(0, 1);



			if (work_phone === "") {

				final_return = 1;

				return final_return;

			} else {



				if (work_phone.indexOf('0') == 0) {

					var final_return = 'true';

					if (work_phone.length < '10') {

						alert("Enter 10 digit Mobile Number");

						$('#work_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else if (work_phone.length > '10') {

						alert("Enter only 10 digit");

						$('#work_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else {

						final_return = 1;

						return final_return;

						$('.form2').submit();



					}



				} else if (work_phonefirstThree == '+') {

					if (work_phone.length < '12') {

						alert("Enter 12 digit Mobile Number");

						$('#work_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else if (work_phone.length > '12') {

						alert("Enter only 12 digit");

						$('#work_phone').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else {

						final_return = 1;

						return final_return;

					}



				} else if (isNaN(work_phone)) {

					alert("Allowed only numbers");

					$('#work_phone').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					alert("Number must start with zero or +");

					$('#work_phone').focus();

				}

			}

		}



		function mobile_phone2() {

			var mobile_phone2 = $('#mobile_phone2').val();

			var mobile_phone2firstThree = mobile_phone2.substring(0, 1);



			if (mobile_phone2 === "") {

				final_return = 1;

				return final_return;

			} else {



				if (mobile_phone2.indexOf('0') == 0) {

					var final_return = 'true';

					if (mobile_phone2.length < '10') {

						alert("Enter 10 digit Mobile Number");

						$('#mobile_phone2').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else if (mobile_phone2.length > '10') {

						alert("Enter only 10 digit");

						$('#mobile_phone2').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else {

						final_return = 1;

						return final_return;

						//$('.form2').submit();

						//$('#submitbtn').attr('value', 'submit').click();



					}



				} else if (mobile_phone2firstThree == '+') {

					if (mobile_phone2.length < '12') {

						alert("Enter 12 digit Mobile Number");

						$('#mobile_phone2').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else if (mobile_phone2.length > '12') {

						alert("Enter only 12 digit");

						$('#mobile_phone2').focus();

						event.preventDefault();

						final_return = 0;

						return final_return;

					} else {

						//alert("check");

						final_return = 1;

						return final_return;

						//$('.form2').submit();

					}



				} else if (isNaN(mobile_phone2)) {

					alert("Allowed only numbers");

					$('#mobile_phone2').focus();

					event.preventDefault();

					final_return = 0;

					return final_return;

				} else {

					alert("Number must start with zero or +");

					$('#mobile_phone2').focus();

				}

			}

		}

	}



	$('#submit2').click(function() {

		$('.saveplumber').attr("disabled", true);

		$('.form2').data("validator").cancelSubmit = true;



		if ($('.emailvalid').val() != '') {

			$.ajax({

				url: "<?php echo base_url() . 'authentication/login/emailvalidation'; ?>",

				type: "post",

				async: false,

				data: {
					id: userid,
					type: type,
					email: $('.emailvalid').val()
				},

				success: function(result) {

					console.log(result);

					if (result.trim() == 'false') {

						alert('Email already exists.');

						$('.savecompany').attr("disabled", false);

					} else {



						$('#submitbtn').attr('value', 'save').click();

						//$('.form2').submit();

					}

				}

			});

		} else {

			$('#submitbtn').attr('value', 'save').click();

		}

	})

	$('.applicationstatus').click(function() {

		applicationstatus();

	})



	// function applicationstatus(){

	// 	var approveenable = 0;

	// 	$('.applicationstatus').each(function(){

	// 		if(!$(this).is(':checked')){

	// 			approveenable = 1;

	// 		}

	// 	})



	// 	if(approveenable==1){

	// 		$('.approvalstatus[value="1"]').attr('disabled', 'disabled');

	// 	}else if(approveenable==0){

	// 		$('.approvalstatus[value="1"]').removeAttr('disabled');

	// 	}	

	// }
	function applicationstatus() {

		var approveenable = 0;

		$('.applicationstatus').each(function() {

			var value = $(this).val();

			// Ignore optional statuses
			if (value == 4 || value == 5) {
				return true;
			}

			if (!$(this).is(':checked')) {
				approveenable = 1;
			}

		});

		if (approveenable == 1) {
			$('.approvalstatus[value="1"]').attr('disabled', 'disabled');
		} else {
			$('.approvalstatus[value="1"]').removeAttr('disabled');
		}

	}


	$('.approvalstatus').click(function() {



		var previousValue = $(this).data('approvalStatusValue');

		if (previousValue) {

			$(this).prop('checked', !previousValue);

			$(this).data('approvalStatusValue', !previousValue);

		} else {

			$(this).data('approvalStatusValue', true);

			$(".approvalstatus:not(:checked)").data("approvalStatusValue", false);

		}



		rejectwrapper((($(this).is(':checked')) ? $(this).val() : 0));

	})



	function rejectwrapper(value) {

		$('.reject_wrapper').addClass('displaynone');

		$('.pending_approval_status').remove();



		if (value == '0') {

			$('.reject_wrapper').append('<input type="hidden" value="0" name="approval_status" class="pending_approval_status">');

		} else if (value == '2') {

			$('.reject_wrapper').removeClass('displaynone');

		}

	}



	$('.reject_reason').click(function() {

		rejectother();

	})



	function rejectother() {

		var flag = 0;



		$('.reject_reason').each(function() {

			if ($(this).is(':checked') && $(this).val() == '4') {

				flag = 1;

			}

		})



		if (flag == 1) {

			$('.reject_reason_other_wrapper').removeClass('displaynone');

		} else {

			$('.reject_reason_other_wrapper').addClass('displaynone');

		}

	}



	$('#designation2').change(function() {

		var value = $(this).val();

		designationcondition(value);



		if (value == '4' || value == '6') {

			if ($('.coc_purchase_limit').val() == '0') {

				$('.coc_purchase_limit').val('<?php echo $plumbercoc; ?>');

			}

		} else {

			$('.coc_purchase_limit').val('0');

		}

	})

	function designationcondition(value) {

		if (value == '4' || value == '5' || value == '6') {

			$('.qualificationyear_wrapper').removeClass('displaynone');

			$('.specialisations_wrapper').removeClass('displaynone');

			$('.qualification_tab_wrapper').removeClass('displaynone');

		} else {

			$('.qualificationyear_wrapper').addClass('displaynone');

			$('.specialisations_wrapper').addClass('displaynone');

			$('.qualification_tab_wrapper').addClass('displaynone');

		}

	}

	$(".card-header").each(function() {

		$(this).click(function() {

			$(this).next().slideToggle();

			$(this).next().toggleClass("open__");

		});

	});

	$("#plumberstatus").on('change', function() {

		//window.alert("hi");

		var status = $("#plumberstatus").val();

		if (status == 6) {

			$("#suspension_reason").removeClass('displaynone');

			$("#suspension_reason2").hide();

		} else {

			$("#suspension_reason").addClass('displaynone');

		}

	});



	$(document).ready(function() {



		var currentDate = new Date();

		$('.disableFuturedate').datepicker({

			format: 'dd-mm-yyyy',

			autoclose: true,

			endDate: "currentDate",

			maxDate: currentDate

		}).on('changeDate', function(ev) {

			$(this).datepicker('show');

		});

		$('.disableFuturedate').keyup(function() {

			if (this.value.match(/[^0-9]/g)) {

				this.value = this.value.replace(/[^0-9^-]/g, '');

			}

		});

	});





	function secondaryemail_check() {

		var validRegex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

		var receivedEmail = document.getElementById("email2").value.trim();

		if (receivedEmail == "") {

			final_return = 1;

			return final_return;

		} else if (!receivedEmail.toLowerCase().match(validRegex)) {

			alert("Please enter valid email address");

			$("#email2").focus();

			event.preventDefault();

			final_return = 0;

			return final_return;

		} else {

			final_return = 1;

			return final_return;

		}

	}
	/*** Start - ID card - 25/01/2023 ***/

	$(document).on('change', '#designation2, #name, #surname, #employment_details, #company_details', function() {
		updateIDcard();
	}).trigger('load');
	updateIDcard();

	function updateIDcard() {
		$('#card_specialisations, .desi_3, .desi_6, .desi_45, #comp_sec_1, #comp_sec_2, #logo_12, #bk_card_title').hide();
		var name = $('#name').val() + ' ' + $('#surname').val();
		var employed = $('#employment_details').val();
		var company = $('#company_details option:selected').text();
		var designation = $('#designation2').val();

		console.log(designation);

		$('#cardname').html(name);
		$('.cardcompany').html(company);

		var card_designation, card_bg, card_icon;
		if (designation == 1) {
			card_designation = '<?php echo $card_text_1; ?>';
			card_bg = '<?php echo $card_bg_color_1; ?>';
			card_icon = '<?php echo $plumber_icon_1; ?>';
			$('#logo_12, #comp_sec_2').show();
		} else if (designation == 2) {
			card_designation = '<?php echo $card_text_2; ?>';
			card_bg = '<?php echo $card_bg_color_2; ?>';
			card_icon = '<?php echo $plumber_icon_2; ?>';
			$('#logo_12, #comp_sec_2').show();
		} else if (designation == 3) {
			card_designation = '<?php echo $card_text_3; ?>';
			card_bg = '<?php echo $card_bg_color_3; ?>';
			card_icon = '<?php echo $plumber_icon_3; ?>';

			$('#bk_card_title').html('This card holder is technically proficient and declared competent in the following categories:').show();
			$('.desi_3, #comp_sec_2').show();

			$('#back_1_div').css('border-bottom', '1px solid #737476');
			$('#bk_div_right').css('border-right', '1px solid #737476');
			$('#bk_div_bottom').css('border-top', '1px solid #737476');
		} else if (designation == 4) {
			card_designation = '<?php echo $card_text_4; ?>';
			card_bg = '<?php echo $card_bg_color_4; ?>';
			card_icon = '<?php echo $plumber_icon_4; ?>';

			$('#bk_card_title').html('This card holder is only entitled to purchase and issue Plumbing COC’s for the following categories of plumbing and plumbing specialisations').show();
			$('#card_specialisations, #comp_sec_1, .desi_6').show();
			//$('.desi45').hide();

			$('#back_1_div').css('border-bottom', '1px solid #737476');
			$('#bk_div_right').css('border-right', '1px solid #737476');
			$('#bk_div_bottom').css('border-top', '1px solid #737476');
		} else if (designation == 5) {
			card_designation = '<?php echo $card_text_5; ?>';
			card_bg = '<?php echo $card_bg_color_5; ?>';
			card_icon = '<?php echo $plumber_icon_5; ?>';

			$('#bk_card_title').html('This card holder is only entitled to purchase and issue Plumbing COC’s for the following categories of plumbing and plumbing specialisations').show();
			$('#card_specialisations, #comp_sec_1, .desi_6').show();

			$('#back_1_div').css('border-bottom', '1px solid #737476');
			$('#bk_div_right').css('border-right', '1px solid #737476');
			$('#bk_div_bottom').css('border-top', '1px solid #737476');
		} else if (designation == 6) {
			card_designation = '<?php echo $card_text_6; ?>';
			card_bg = '<?php echo $card_bg_color_6; ?>';
			card_icon = '<?php echo $plumber_icon_6; ?>';

			$('#bk_card_title').html('This card holder is only entitled to purchase and issue Plumbing COC’s for the following categories of plumbing and plumbing specialisations').show();
			$('#card_specialisations, #comp_sec_1, .desi_6, .desi_45').show();

			$('#back_1_div').css('border-bottom', '1px solid #737476');
			$('#bk_div_right').css('border-right', '1px solid #737476');
			$('#bk_div_bottom').css('border-top', '1px solid #737476');
		}

		$('#image_frame').css('border', '2px solid' + card_bg);
		$('.designation_frame').css('background', card_bg);
		$('#designation_frame_tool').attr('src', card_icon);
		$('.card_designation').html(card_designation);
	}

	$('input[name="specialisations[]"]').change(function() {
		///e.preventDefault();
		//e.stopPropagation();

		$('#nospecialisations').remove();
		var length = $('.specialisations_chk').length;
		var checkedlength = $(".specialisations_chk:checked:visible").length;
		if (checkedlength < 1) {
			$(document).find('input[name="pirbonline_regno"]').after('<input type="hidden" name="nospecialisations" id="nospecialisations" value="0">');
		}

		console.log('ji');
		var centerids = [];
		centerids.push('<p style="font-weight: 600;font-size: 9px;margin-bottom: 0px;">specialisations</p>');
		$('input[name="specialisations[]"]').each(function() {
			if (this.checked) {
				var spe = '<p style="font-size: 8px;margin-bottom: 0px;margin-left: 20px;" >' + $(this).attr('id').split('-').pop() + '</p>';
				centerids.push(spe);
			}
		});
		console.log(centerids);
		$(document).find('#card_specialisations').html(centerids);
	});

	/* ID Card Generation */

	/*var carddesignation = $('#designation2').val();
	$(document).on('change','#designation2',function(){
		carddesignation = $('#designation2').val();
	});*/

	/* End */

	$('.form2').submit(function(e) {
		var approvalstatus = '<?php echo $approval_status; ?>';

		if (approvalstatus == '0') {
			approvalstatus = $('input[name="approval_status"]:checked').length;
		}

		if (approvalstatus > 0) {
			var card1 = $('#card_back').val();
			var card2 = $('#card_front').val();

			if ((card1 == '') || (card2 == '')) {
				e.preventDefault();
				var name = $('#name').val() + ' ' + $('#surname').val();
				var employed = $('#employment_details').val();
				var company = $('#company_details option:selected').text();
				var designation = $('#designation2').val();

				$('#plumbersubmit').text('Loading ....').prop('disabled', true);
				createCardImage('manual', name, company, designation);
			} else {
				return true;
			}
		} else {
			return true;
		}
	});

	/*** Start - 22/02/2023 ***/
	$(document).on('click', '#generate_invoice', function() {
		var user_id = $('#user_id').val();

		$.ajax({
			url: '<?php echo base_url() . 'admin/plumber/index/registration_invoice'; ?>',
			data: {
				id: user_id
			},
			type: 'POST',
			success: function(data) {
				$('#registration_invoice').val(data);
				sweetalertautoclose('Registration invoice generated sucessfully.');
				location.reload();
			}
		});

	});
	/*** End ***/

	/*** 17/03/2023 ***/
	$('.export_confirmation').on('click', function() {
		var id = '<?php echo $userid; ?>';
		$.ajax({
			url: '<?php echo base_url() . 'admin/plumber/index/exportcl'; ?>',
			data: {
				id: id
			},
			type: 'POST',
			beforeSend: function() {
				$('.modalloader1').html('<img src="<?php echo base_url() . 'assets/images/ajax-loader.gif'; ?>" height="50" width="50"/>');
			},
			success: function(data) {
				$('.modalloader1').hide();
				data = $.trim(data);
				sweetalertautoclose('Confirmation Letter Exported Sucessfully.');
				var link = document.createElement('a');
				console.log(data);
				console.log('<?php echo base_url(); ?>');
				console.log('<?php echo base_url(); ?>' + data);
				link.href = '<?php echo base_url(); ?>' + data;
				link.download = "Confirmation Letter";
				console.log(link);
				link.click();
			}
		});
	});
	/*** End ***/


	$(document).ready(function() {
		var permission = '<?php echo $checkpermission; ?>';

		if (permission == '') {
			$('button:not(.btn.btn-link)').remove();
			$('form :input').prop('disabled', true);
		}
	});

	$(document).on('click', '.manage_rejected', function() {
		var action = $(this).data('action');
		var plumber = $(this).data('plumber');

		if (!plumber && !action) return false;

		var url = '<?php echo base_url() . 'ajax/index/updateRejectedapplication'; ?>';
		var data = '\
						<input type="hidden" value="' + plumber + '" name="plumber">\
						<input type="hidden" value="' + action + '" name="action">\
					';

		sweetalert(url, data);

	});

	// function handlePostalCheckbox(element, targetIndex) {
	// 	if (element.is(':checked')) {
	// 		// $(`input[name="address[${targetIndex}][address]"]`).attr('readonly', true);
	// 		// $(`input[name="address[${targetIndex}][address]"]`).val($('input[name="address[1][address]"]').val());

	// 		let $addressInput = $(`input[name="address[${targetIndex}][address]"]`);

	// 		// store latest user-entered value
	// 		$addressInput.data('old-value', $addressInput.val());

	// 		$addressInput
	// 			.attr('readonly', true)
	// 			.val($('input[name="address[1][address]"]').val());


	// 		if (targetIndex == 2) {
	// 			$('input[name="is_postal_same_as_physical_hidden"]').val('1');
	// 		}
	// 		if (targetIndex == 3) {
	// 			$('input[name="is_billing_same_as_physical_hidden"]').val('1');
	// 		}

	// 		if (!$(`#province${targetIndex}_display`).length) {
	// 			var provinceText = $('#province1').select2('data')[0].text;
	// 			var provinceId = $('#province1').val();
	// 			$(`select#province${targetIndex}`).prop('disabled', true);
	// 			$(`select#province${targetIndex}`).siblings('.select2-container').hide();
	// 			$(`select#province${targetIndex}`).after(`
	//             <input type="text" id="province${targetIndex}_display" class="form-control" readonly value="${provinceText}">
	//             <input type="hidden" name="address[${targetIndex}][province]" id="province${targetIndex}_temp" value="${provinceId}">
	//         `);
	// 		}
	// 		if (!$(`#city${targetIndex}_display`).length) {
	// 			var cityText = $('#city1').select2('data')[0].text;
	// 			var cityId = $('#city1').val();
	// 			$(`select#city${targetIndex}`).prop('disabled', true);
	// 			$(`select#city${targetIndex}`).siblings('.select2-container').hide();
	// 			$(`select#city${targetIndex}`).after(`
	//             <input type="text" id="city${targetIndex}_display" class="form-control" readonly value="${cityText}">
	//             <input type="hidden" name="address[${targetIndex}][city]" id="city${targetIndex}_temp" value="${cityId}">
	//         `);
	// 		}
	// 		if (!$(`#suburb${targetIndex}_display`).length) {
	// 			var suburbText = $('#suburb1').select2('data')[0].text;
	// 			var suburbId = $('#suburb1').val();
	// 			$(`select#suburb${targetIndex}`).prop('disabled', true);
	// 			$(`select#suburb${targetIndex}`).siblings('.select2-container').hide();
	// 			$(`select#suburb${targetIndex}`).after(`
	//             <input type="text" id="suburb${targetIndex}_display" class="form-control" readonly value="${suburbText}">
	//             <input type="hidden" name="address[${targetIndex}][suburb]" id="suburb${targetIndex}_temp" value="${suburbId}">
	//         `);
	// 		}
	// 	} else {
	// 		if (targetIndex == 2) {
	// 			$('input[name="is_postal_same_as_physical_hidden"]').val('0');
	// 		}

	// 		if (targetIndex == 3) {
	// 			$('input[name="is_billing_same_as_physical_hidden"]').val('0');
	// 		}

	// 		let $addressInput = $(`input[name="address[${targetIndex}][address]"]`);
	// 		let oldValue = $addressInput.data('old-value') || '';

	// 		$addressInput
	// 			.removeAttr('readonly')
	// 			.val(oldValue);

	// 		if ($(`#province${targetIndex}_display`).length) {
	// 			$(`select#province${targetIndex}`).siblings('.select2-container').show();
	// 			$(`select#province${targetIndex}`).prop('disabled', false);
	// 			$(`#province${targetIndex}_display, #province${targetIndex}_temp`).remove();
	// 		}

	// 		if ($(`#city${targetIndex}_display`).length) {
	// 			$(`select#city${targetIndex}`).siblings('.select2-container').show();
	// 			$(`select#city${targetIndex}`).prop('disabled', false);
	// 			$(`#city${targetIndex}_display, #city${targetIndex}_temp`).remove();
	// 		}

	// 		if ($(`#suburb${targetIndex}_display`).length) {
	// 			$(`select#suburb${targetIndex}`).siblings('.select2-container').show();
	// 			$(`select#suburb${targetIndex}`).prop('disabled', false);
	// 			$(`#suburb${targetIndex}_display, #suburb${targetIndex}_temp`).remove();
	// 		}
	// 	}
	// }

	function handlePostalCheckbox(element, targetIndex) {
		if (element.is(':checked')) {
			let $addressInput = $(`input[name="address[${targetIndex}][address]"]`);
			let $houseInput = $(`input[name="address[${targetIndex}][house]"]`);
			let $postalInput = $(`input[name="address[${targetIndex}][postal_code]"]`);

			// store latest user-entered values before overwriting
			$addressInput.data('old-value', $addressInput.val());
			$houseInput.data('old-value', $houseInput.val());
			$postalInput.data('old-value', $postalInput.val());

			$addressInput
				.attr('readonly', true)
				.val($('input[name="address[1][address]"]').val());

			$houseInput
				.attr('readonly', true)
				.val($('input[name="address[1][house]"]').val());

			$postalInput
				.attr('readonly', true)
				.val($('input[name="address[1][postal_code]"]').val());

			if (targetIndex == 2) {
				$('input[name="is_postal_same_as_physical_hidden"]').val('1');
			}
			if (targetIndex == 3) {
				$('input[name="is_billing_same_as_physical_hidden"]').val('1');
			}

			if (!$(`#province${targetIndex}_display`).length) {
				var provinceText = $('#province1').select2('data')[0].text;
				var provinceId = $('#province1').val();
				$(`select#province${targetIndex}`).prop('disabled', true);
				$(`select#province${targetIndex}`).siblings('.select2-container').hide();
				$(`select#province${targetIndex}`).after(`
            <input type="text" id="province${targetIndex}_display" class="form-control" readonly value="${provinceText}">
            <input type="hidden" name="address[${targetIndex}][province]" id="province${targetIndex}_temp" value="${provinceId}">
        `);
			}
			if (!$(`#city${targetIndex}_display`).length) {
				var cityText = $('#city1').select2('data')[0].text;
				var cityId = $('#city1').val();
				$(`select#city${targetIndex}`).prop('disabled', true);
				$(`select#city${targetIndex}`).siblings('.select2-container').hide();
				$(`select#city${targetIndex}`).after(`
            <input type="text" id="city${targetIndex}_display" class="form-control" readonly value="${cityText}">
            <input type="hidden" name="address[${targetIndex}][city]" id="city${targetIndex}_temp" value="${cityId}">
        `);
			}
			if (!$(`#suburb${targetIndex}_display`).length) {
				var suburbText = $('#suburb1').select2('data')[0].text;
				var suburbId = $('#suburb1').val();
				$(`select#suburb${targetIndex}`).prop('disabled', true);
				$(`select#suburb${targetIndex}`).siblings('.select2-container').hide();
				$(`select#suburb${targetIndex}`).after(`
            <input type="text" id="suburb${targetIndex}_display" class="form-control" readonly value="${suburbText}">
            <input type="hidden" name="address[${targetIndex}][suburb]" id="suburb${targetIndex}_temp" value="${suburbId}">
        `);
			}
		} else {
			if (targetIndex == 2) {
				$('input[name="is_postal_same_as_physical_hidden"]').val('0');
			}
			if (targetIndex == 3) {
				$('input[name="is_billing_same_as_physical_hidden"]').val('0');
			}

			let $addressInput = $(`input[name="address[${targetIndex}][address]"]`);
			let $houseInput = $(`input[name="address[${targetIndex}][house]"]`);
			let $postalInput = $(`input[name="address[${targetIndex}][postal_code]"]`);

			$addressInput.removeAttr('readonly').val($addressInput.data('old-value') || '');
			$houseInput.removeAttr('readonly').val($houseInput.data('old-value') || '');
			$postalInput.removeAttr('readonly').val($postalInput.data('old-value') || '');

			if ($(`#province${targetIndex}_display`).length) {
				$(`select#province${targetIndex}`).siblings('.select2-container').show();
				$(`select#province${targetIndex}`).prop('disabled', false);
				$(`#province${targetIndex}_display, #province${targetIndex}_temp`).remove();
			}
			if ($(`#city${targetIndex}_display`).length) {
				$(`select#city${targetIndex}`).siblings('.select2-container').show();
				$(`select#city${targetIndex}`).prop('disabled', false);
				$(`#city${targetIndex}_display, #city${targetIndex}_temp`).remove();
			}
			if ($(`#suburb${targetIndex}_display`).length) {
				$(`select#suburb${targetIndex}`).siblings('.select2-container').show();
				$(`select#suburb${targetIndex}`).prop('disabled', false);
				$(`#suburb${targetIndex}_display, #suburb${targetIndex}_temp`).remove();
			}
		}
	}

	// $(document).on('click change', 'input[name="address[1][address]"], #province1, #city1, #suburb1 ', function() {
	// 	const physicalAddress = $('input[name="address[1][address]"]').val();

	// 	// ===== POSTAL ADDRESS =====
	// 	if ($('input[name="is_postal_same_as_physical"]').is(':checked')) {
	// 		$('input[name="address[2][address]"]')
	// 			.attr('readonly', true)
	// 			.val(physicalAddress);
	// 	}

	// 	// ===== BILLING ADDRESS =====
	// 	if ($('input[name="is_billing_same_as_physical"]').is(':checked')) {
	// 		$('input[name="address[3][address]"]')
	// 			.attr('readonly', true)
	// 			.val(physicalAddress);
	// 	}

	// 	var provinceText = $('#province1').select2('data')[0].text;
	// 	var provinceId = $('#province1').val();
	// 	if ($('#province2_display').length) {
	// 		$('#province2_display').val(provinceText);
	// 		$('#province2_temp').val(provinceId);
	// 	}
	// 	if ($('#province3_display').length) {
	// 		$('#province3_display').val(provinceText);
	// 		$('#province3_temp').val(provinceId);
	// 	}

	// 	var provinceText = $('#city1').select2('data')[0].text;
	// 	var provinceId = $('#city1').val();
	// 	if ($('#city2_display').length) {
	// 		$('#city2_display').val(provinceText);
	// 		$('#city2_temp').val(provinceId);
	// 	}
	// 	if ($('#city3_display').length) {
	// 		$('#city3_display').val(provinceText);
	// 		$('#city3_temp').val(provinceId);
	// 	}

	// 	var provinceText = $('#suburb1').select2('data')[0].text;
	// 	var provinceId = $('#suburb1').val();
	// 	if ($('#suburb2_display').length) {
	// 		$('#suburb2_display').val(provinceText);
	// 		$('#suburb2_temp').val(provinceId);
	// 	}
	// 	if ($('#suburb3_display').length) {
	// 		$('#suburb3_display').val(provinceText);
	// 		$('#suburb3_temp').val(provinceId);
	// 	}

	// });

	$(document).on('click change', 'input[name="address[1][address]"], input[name="address[1][house]"], input[name="address[1][postal_code]"], #province1, #city1, #suburb1', function() {
		const physicalAddress = $('input[name="address[1][address]"]').val();
		const physicalHouse = $('input[name="address[1][house]"]').val();
		const physicalPostal = $('input[name="address[1][postal_code]"]').val();

		// ===== POSTAL ADDRESS =====
		if ($('input[name="is_postal_same_as_physical"]').is(':checked')) {
			$('input[name="address[2][address]"]').attr('readonly', true).val(physicalAddress);
			$('input[name="address[2][house]"]').attr('readonly', true).val(physicalHouse);
			$('input[name="address[2][postal_code]"]').attr('readonly', true).val(physicalPostal);
		}

		// ===== BILLING ADDRESS =====
		if ($('input[name="is_billing_same_as_physical"]').is(':checked')) {
			$('input[name="address[3][address]"]').attr('readonly', true).val(physicalAddress);
			$('input[name="address[3][house]"]').attr('readonly', true).val(physicalHouse);
			$('input[name="address[3][postal_code]"]').attr('readonly', true).val(physicalPostal);
		}

		var provinceText = $('#province1').select2('data')[0].text;
		var provinceId = $('#province1').val();
		if ($('#province2_display').length) {
			$('#province2_display').val(provinceText);
			$('#province2_temp').val(provinceId);
		}
		if ($('#province3_display').length) {
			$('#province3_display').val(provinceText);
			$('#province3_temp').val(provinceId);
		}

		var cityText = $('#city1').select2('data')[0].text;
		var cityId = $('#city1').val();
		if ($('#city2_display').length) {
			$('#city2_display').val(cityText);
			$('#city2_temp').val(cityId);
		}
		if ($('#city3_display').length) {
			$('#city3_display').val(cityText);
			$('#city3_temp').val(cityId);
		}

		var suburbText = $('#suburb1').select2('data')[0].text;
		var suburbId = $('#suburb1').val();
		if ($('#suburb2_display').length) {
			$('#suburb2_display').val(suburbText);
			$('#suburb2_temp').val(suburbId);
		}
		if ($('#suburb3_display').length) {
			$('#suburb3_display').val(suburbText);
			$('#suburb3_temp').val(suburbId);
		}
	});

	$(document).ready(function() {
		$('input[name="is_postal_same_as_physical"]').click(function() {
			handlePostalCheckbox($(this), 2);
		});

		$('input[name="is_billing_same_as_physical"]').click(function() {
			handlePostalCheckbox($(this), 3);
		});

		$('input[name="is_postal_same_as_physical"]').each(function() {
			if ($(this).is(':checked')) {
				handlePostalCheckbox($(this), 2);
			}
		});

		$('input[name="is_billing_same_as_physical"]').each(function() {
			if ($(this).is(':checked')) {
				handlePostalCheckbox($(this), 3);
			}
		});


	});





	/*function createCardImage()    
	{
	    var front= false;var back= false;
	    console.log('hello');
	    html2canvas(document.querySelector("#cardFront"), {
	            allowTaint: true,
	            useCORS: true,           
	        }).then(canvas => {     
	        document.body.appendChild(canvas);  
	        document.querySelector('#card_front').value = canvas.toDataURL().split(',').pop();       
	    });
	    html2canvas(document.querySelector("#cardBack"), {
	            allowTaint: true,
	            useCORS: true
	        }).then(canvas => {        
	        document.querySelector('#card_back').value = canvas.toDataURL().split(',').pop();
	        console.log(canvas.getContext("2d"));
	        document.body.appendChild(canvas);
	        return false;
	        //$('#plumbersubmit').text('Continue Submit').prop('disabled',false);
	        $('#plumbersubmit').trigger('click');    
	    });
	} */

	/*** End ***/
</script>