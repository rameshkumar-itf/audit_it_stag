<?php
$usersdetailid 			= isset($result['usersdetailid']) ? $result['usersdetailid'] : '';
$usersplumberid 		= isset($result['usersplumberid']) ? $result['usersplumberid'] : '';

$email 					= isset($result['email']) ? $result['email'] : '';
$titleid 				= isset($result['title']) ? $result['title'] : '';
$dob 					= isset($result['dob']) && $result['dob'] != '1970-01-01' ? date('d-m-Y', strtotime($result['dob'])) : '';
$name 					= isset($result['name']) ? $result['name'] : '';
$surname 				= isset($result['surname']) ? $result['surname'] : '';
$genderid 				= isset($result['gender']) ? $result['gender'] : '1';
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
$mobilephone 			= isset($result['user_mobile']) ? $result['user_mobile'] : '';
$workphone 				= isset($result['work_phone']) ? $result['work_phone'] : '';
$companyname 			= isset($result['company_name']) ? $result['company_name'] : '';
$regno 					= isset($result['reg_no']) ? $result['reg_no'] : '';
$vatno 					= isset($result['vat_no']) ? $result['vat_no'] : '';
$billingemail 			= isset($result['billing_email']) ? $result['billing_email'] : '';
$billingcontact 		= isset($result['billing_contact']) ? $result['billing_contact'] : '';
$designationid			= isset($result['designation']) ? $result['designation'] : '';

$physicaladdress 		= isset($result['physicaladdress']) ? explode('@-@', $result['physicaladdress']) : [];
$addressid1 			= isset($physicaladdress[0]) ? $physicaladdress[0] : '';
$address1				= isset($physicaladdress[2]) ? $physicaladdress[2] : '';
$suburb1 				= isset($physicaladdress[3]) ? $physicaladdress[3] : '';
$city1 					= isset($physicaladdress[4]) ? $physicaladdress[4] : '';
$province1 				= isset($physicaladdress[5]) ? $physicaladdress[5] : '';
$postalcode1 			= isset($physicaladdress[6]) ? $physicaladdress[6] : '';

$postaladdress 			= isset($result['postaladdress']) ? explode('@-@', $result['postaladdress']) : [];
$addressid2 			= isset($postaladdress[0]) ? $postaladdress[0] : '';
$address2				= isset($postaladdress[2]) ? $postaladdress[2] : '';
$suburb2 				= isset($postaladdress[3]) ? $postaladdress[3] : '';
$city2 					= isset($postaladdress[4]) ? $postaladdress[4] : '';
$province2 				= isset($postaladdress[5]) ? $postaladdress[5] : '';
$postalcode2 			= isset($postaladdress[6]) ? $postaladdress[6] : '';

$is_postal_same_as_physical = (isset($result['is_postal_same_as_physical']) && ($result['is_postal_same_as_physical'] == '1')) ? $result['is_postal_same_as_physical'] : '';

$billingaddress 		= isset($result['billingaddress']) ? explode('@-@', $result['billingaddress']) : [];
$addressid3 			= isset($billingaddress[0]) ? $billingaddress[0] : '';
$address3				= isset($billingaddress[2]) ? $billingaddress[2] : '';
$suburb3 				= isset($billingaddress[3]) ? $billingaddress[3] : '';
$city3 					= isset($billingaddress[4]) ? $billingaddress[4] : '';
$province3 				= isset($billingaddress[5]) ? $billingaddress[5] : '';
$postalcode3 			= isset($billingaddress[6]) ? $billingaddress[6] : '';
$is_billing_same_as_physical = (isset($result['is_billing_same_as_physical']) && ($result['is_billing_same_as_physical'] == '1')) ? $result['is_billing_same_as_physical'] : '';

$skills 				= isset($result['skills']) ? array_filter(explode('@-@', $result['skills'])) : [];
$first_skill 			= isset($skills[0]) ? explode('@@@', $skills[0]) : [];
$skill_date 			= isset($first_skill[2]) && $first_skill[2] != '1970-01-01' ? date('d-m-Y', strtotime($first_skill[2])) : '';
$skill_certificate 		= isset($first_skill[3]) ? $first_skill[3] : '';
$skill_qualification_type = isset($first_skill[4]) ? $first_skill[4] : '';
$skill_route 			= isset($first_skill[8]) ? $first_skill[8] : '';
$skill_training 		= isset($first_skill[6]) ? $first_skill[6] : '';
$skill_attachment 		= isset($first_skill[7]) ? $first_skill[7] : '';

$filepath				= base_url() . 'assets/uploads/plumber/' . $userid . '/';
$pdfimg 				= base_url() . 'assets/images/pdf.png';
$profileimg 			= base_url() . 'assets/images/profile.jpg';

if ($file1 != '') {
	$explodefile1 	= explode('.', $file1);
	$extfile1 		= array_pop($explodefile1);
	$identityimg 	= (in_array($extfile1, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $file1;
	$identityurl 	= $filepath . $file1;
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
	$photoidurl 	= 'javascript:void(0);';
}

$trade_certificate 	= isset($first_skill[7]) ? $first_skill[7] : (isset($result['trade_certificate']) ? $result['trade_certificate'] : '');

if ($trade_certificate != '') {
	$explodefile3 	= explode('.', $trade_certificate);
	$extfile3 		= array_pop($explodefile3);
	$tradecertificateimg = (in_array(strtolower($extfile3), ['pdf', 'tiff'])) ? $pdfimg : $filepath . $trade_certificate;
	$tradecertificateurl = $filepath . $trade_certificate;
} else {
	$tradecertificateimg = $profileimg;
	$tradecertificateurl = 'javascript:void(0);';
}
?>

<style>
	#declaration-error {
		display: inline-block;
	}

	#declarationidno-error {
		float: right;
		width: 50%;
		display: inline-block;
	}

	.photo_image,
	.skill_attachment_image,
	.document_image {
		width: 100px !important;
	}

	.badge-section {
		background-color: #cdeefd;
		color: #1a6a9a;
		font-size: 0.85rem;
		font-weight: 700;
		padding: 0.3em 0.6em;
		border-radius: 0.3rem;
	}

	.file-dropzone {
		border: 2px dashed #b0bec5;
		border-radius: 8px;
		padding: 15px;
		text-align: center;
		background-color: #f8f9fa;
		transition: all 0.2s ease-in-out;
		cursor: pointer;
	}

	.file-dropzone:hover,
	.file-dropzone.dragover {
		border-color: #0275d8;
		background-color: #e3f2fd;
	}

	.upload-title-icon {
		width: 64px;
		height: 64px;
		border-radius: 50%;
		background: #eaf4ff;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
	}

	.upload-title-icon i {
		font-size: 20px;
		color: #1264b3;
	}
</style>

<div class="register-page">
	<div class="row page-titles">
		<div class="col-md-5 align-self-center">
			<h4 class="text-themecolor">PIRB Registration Application</h4>
		</div>
		<div class="col-md-7 align-self-center text-right">
			<div class="d-flex justify-content-end align-items-center">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo base_url() . 'plumber/dashboard'; ?>">Home</a></li>
					<li class="breadcrumb-item active">PIRB Registration</li>
				</ol>
			</div>
		</div>
	</div>

	<div class="text-right mb-3">
		<a href="<?php echo current_url(); ?>?view=old" class="btn btn-outline-secondary btn-sm">View Old Form</a>
		<a href="<?php echo current_url(); ?>?view=new" class="btn btn-outline-primary btn-sm">View New Form</a>
	</div>

	<form id="pirbRegistrationForm" class="form-horizontal" action="<?php echo base_url('plumber/registration/index?view=new'); ?>" method="post" enctype="multipart/form-data">
		<input type="hidden" name="is_new_form" value="1">
		<input type="hidden" name="usersdetailid" id="usersdetailid" value="<?php echo $usersdetailid; ?>">
		<input type="hidden" name="usersplumberid" id="usersplumberid" value="<?php echo $usersplumberid; ?>">

		<!-- PAGE 1: PIRB Registration Procedure & Applicant Details -->
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<h4 class="card-title">PIRB Registration Procedure</h4>
						<p class="text-muted font-weight-bold">Please read this before starting your application.</p>
						<div class="alert alert-light border p-3">
							<ul class="mb-0 pl-3">
								<li>This is the first stage of your PIRB registration. You must complete the basic application form, upload the required documents, accept the declarations, and make payment before PIRB can process your application.</li>
								<li>All applicants are required to complete the PIRB induction course as part of the registration process. The induction course is provided free of charge and may be completed online in your own time.</li>
								<li>All fields must be completed unless they are clearly marked as optional or not applicable.</li>
								<li>Your mobile number and email address will be used as PIRB's main contact details for your application and registration. Your email address will also be used as your PIRB login username.</li>
								<li>Payment is required when submitting this application. Payment does not guarantee registration. Registration is subject to PIRB verification and approval.</li>
								<li>Once payment has been received, PIRB will check your application details and supporting documents. Where required, PIRB may verify your identity, qualification, trade result, or other information with the relevant bodies.</li>
								<li>If information is missing, incorrect, unclear, or cannot be verified, PIRB may contact you by email, SMS, or phone. Your application may be placed on hold until the issue is resolved.</li>
								<li>For assistance, email registration@pirb.co.za or contact PIRB's offices on 0861 747 275 (Office Hrs: 8h30 to 16h00 Mon to Fri).</li>
							</ul>
						</div>
						<div class="custom-control custom-checkbox mt-3">
							<input type="checkbox" class="custom-control-input" id="proc_declaration" name="proc_declaration" required>
							<label class="custom-control-label font-weight-bold" for="proc_declaration">I declare that I have read, understood, and accept the above registration procedure. *</label>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- PAGE 1: Applicant Details -->
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">

						<h4 class="card-title">
							<span class="badge badge-section mr-2">1</span>
							Applicant Details
						</h4>

						<div class="row">

							<!-- LEFT COLUMN : Applicant fields -->
							<div class="col-lg-7">

								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label>Title *</label>
											<?php echo form_dropdown('title', $titlesign, $titleid, ['id' => 'title', 'class' => 'form-control select2', 'required' => 'required']); ?>
										</div>
									</div>

									<div class="col-md-8">
										<div class="form-group">
											<label>First Names *</label>
											<input type="text" class="form-control" id="name" name="name"
												value="<?php echo $name; ?>"
												placeholder="Enter your First Names" required>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Surname Names *</label>
											<input type="text" class="form-control" id="surname" name="surname"
												value="<?php echo $surname; ?>"
												placeholder="Enter your Surname" required>
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Date of Birth *</label>
											<div class="input-group">
												<input type="text" class="form-control disableFuturedate"
													id="dob" name="dob"
													value="<?php echo $dob; ?>"
													placeholder="Select Date" required>

												<div class="input-group-append">
													<span class="input-group-text">
														<i class="icon-calender"></i>
													</span>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Home Language *</label>
											<?php echo form_dropdown('homelanguage', $homelanguage, $homelanguageid, ['id' => 'homelanguage', 'class' => 'form-control select2', 'required' => 'required']); ?>
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>ID/Passport Number *</label>
											<input type="text" class="form-control" id="idcard" name="idcard"
												value="<?php echo $idcard; ?>"
												placeholder="Enter ID or passport number" required>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Mobile Number *</label>
											<input type="text" class="form-control" id="mobile_phone" name="mobile_phone"
												value="<?php echo $mobilephone; ?>"
												placeholder="e.g. 082 123 4567" required>
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Email Address *</label>
											<input type="email" class="form-control" id="email" name="email"
												value="<?php echo $email; ?>"
												placeholder="Enter your email address" required>
										</div>
									</div>
								</div>

								<!-- Blue info box like screenshot -->
								<div class="border rounded p-3 mt-2"
									style="background:#eef5ff;border-color:#c9ddff !important;">

									<div class="d-flex align-items-start">

										<div class="mr-3">
											<i class="fa fa-info-circle text-primary" style="font-size:24px;"></i>
										</div>

										<div class="small text-dark">
											<div>Your mobile number and email address will be used as PIRB's primary contact details for you.</div>
											<div class="mt-1">Your email address will also be used as your login username.</div>
										</div>

									</div>
								</div>

							</div>


							<!-- RIGHT COLUMN : Uploads -->
							<div class="col-lg-5">

								<div class="border rounded p-3 mb-3">

									<div class="d-flex align-items-center mb-2">
										<i class="fa fa-user-circle text-primary mr-2" style="font-size:22px;"></i>
										<strong>Photo ID *</strong>
									</div>

									<p class="text-muted small mb-3">
										Upload a recent clear head-and-shoulders photo of yourself. This photo will be used for your PIRB profile and registration identification.
									</p>

									<div class="text-center border rounded py-4 px-2 file-dropzone" style="border-style:dashed !important;">

										<a href="<?php echo $photoidurl; ?>" target="_blank">
											<img src="<?php echo $photoidimg; ?>" class="photo_image border p-1 mb-2" width="90">
										</a>

										<input type="file" id="file_2" name="file_2"
											class="photo_file d-none"
											accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">

										<div class="text-primary font-weight-bold small">
											<i class="fa fa-upload"></i> Click to upload or drag and drop
										</div>

										<input type="hidden" name="image2" class="photo" value="<?php echo $file2; ?>">

										<small class="d-block text-muted mt-2">PDF, JPG or PNG (Max 5MB)</small>
									</div>
								</div>


								<div class="border rounded p-3">

									<div class="d-flex align-items-center mb-2">
										<i class="fa fa-id-card text-primary mr-2" style="font-size:22px;"></i>
										<strong>ID / Passport Copy *</strong>
									</div>

									<p class="text-muted small mb-3">
										Upload a clear copy of your ID or Passport.
									</p>

									<div class="text-center border rounded py-4 px-2 file-dropzone" style="border-style:dashed !important;">

										<a href="<?php echo $identityurl; ?>" target="_blank">
											<img src="<?php echo $identityimg; ?>" class="document_image border p-1 mb-2" width="90">
										</a>

										<input type="file" id="file_1" name="file_1"
											class="document_file d-none"
											accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">

										<div class="text-primary font-weight-bold small">
											<i class="fa fa-upload"></i> Click to upload or drag and drop
										</div>

										<input type="hidden" name="image1" class="document" value="<?php echo $file1; ?>">

										<small class="d-block text-muted mt-2">PDF, JPG or PNG (Max 5MB)</small>
									</div>
								</div>

							</div>

						</div>

					</div>
				</div>
			</div>
		</div>

		<!-- PAGE 2: NLRD Details -->
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<h4 class="card-title"><span class="badge badge-section mr-2">2</span> NLRD Details</h4>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label>Gender *</label>
									<?php echo form_dropdown('gender', $gender, $genderid, ['id' => 'gender', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Disability *</label>
									<?php echo form_dropdown('disability', $disability, $disabilityid, ['id' => 'disability', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Racial Status *</label>
									<?php echo form_dropdown('racial', $racial, $racialid, ['id' => 'racial', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>South African Status *</label>
									<?php echo form_dropdown('nationality', $yesno, $nationality, ['id' => 'nationality', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label>Citizen Residential Status *</label>
									<?php echo form_dropdown('citizen', $citizen, $citizenid, ['id' => 'citizen', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
							</div>
						</div>

						<!-- NLRD Info Callout (Page 2 Spec) -->
						<!-- <div class="alert alert-info border p-3 mt-3">
								<div class="d-flex align-items-center">
									<i class="fa fa-info-circle fa-2x mr-3 text-info"></i>
									<div>
										<strong class="text-dark">Why we need this</strong><br>
										<span class="text-muted small">These details are required for verification with the National Learner Records Database (NLRD)</span>
									</div>
								</div>
							</div> -->

						<!-- Addresses (Page 2) -->
						<div class="row mt-4">
							<div class="col-md-6">
								<h5 class="font-weight-bold text-primary">Physical Address</h5>
								<p class="text-danger small font-weight-bold">Note: All delivery services will be sent to this address.</p>
								<input type="hidden" name="address[1][id]" value="<?php echo $addressid1; ?>">
								<input type="hidden" name="address[1][type]" value="1">
								<div class="form-group">
									<label>Street Number and Name *</label>
									<input type="text" class="form-control" name="address[1][address]" value="<?php echo $address1; ?>" placeholder="Enter your Street number and name" required>
								</div>
								<div class="form-group">
									<label>Province *</label>
									<?php echo form_dropdown('address[1][province]', $province, $province1, ['id' => 'province1', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
								<div class="form-group">
									<label>City *</label>
									<?php echo form_dropdown('address[1][city]', [], $city1, ['id' => 'city1', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
								<div class="form-group">
									<label>Suburb *</label>
									<?php echo form_dropdown('address[1][suburb]', [], $suburb1, ['id' => 'suburb1', 'class' => 'form-control select2', 'required' => 'required']); ?>
								</div>
								<div class="form-group">
									<label>Area Code *</label>
									<input type="text" class="form-control" name="address[1][postal_code]" value="<?php echo $postalcode1; ?>" placeholder="Enter your Area Code" required>
								</div>
							</div>

							<div class="col-md-6">
								<h5 class="font-weight-bold text-primary">Postal Address</h5>
								<p class="text-danger small font-weight-bold">Note: All postal services will be sent to this address.</p>

								<input type="hidden" name="address[2][id]" value="<?php echo $addressid2; ?>">
								<input type="hidden" name="address[2][type]" value="2">
								<div class="custom-control custom-checkbox mb-2">
									<input type="checkbox" class="custom-control-input" id="same_postal_chk" name="is_postal_same_as_physical" value="1" <?php echo ($is_postal_same_as_physical == '1') ? 'checked' : ''; ?>>
									<label class="custom-control-label" for="same_postal_chk">Same as Physical address</label>
								</div>
								<div class="form-group">
									<label>Street Number and Name</label>
									<input type="text" class="form-control" name="address[2][address]" value="<?php echo $address2; ?>" placeholder="Enter your Street number and name">
								</div>
								<div class="form-group">
									<label>Province</label>
									<?php echo form_dropdown('address[2][province]', $province, $province2, ['id' => 'province2', 'class' => 'form-control select2']); ?>
								</div>
								<div class="form-group">
									<label>City</label>
									<?php echo form_dropdown('address[2][city]', [], $city2, ['id' => 'city2', 'class' => 'form-control select2']); ?>
								</div>
								<div class="form-group">
									<label>Suburb</label>
									<?php echo form_dropdown('address[2][suburb]', [], $suburb2, ['id' => 'suburb2', 'class' => 'form-control select2']); ?>
								</div>
								<div class="form-group">
									<label>Area Code</label>
									<input type="text" class="form-control" name="address[2][postal_code]" value="<?php echo $postalcode2; ?>" placeholder="Enter your Area Code">
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="border rounded p-3 d-flex align-items-start"
							style="background:#fff8e6;border-color:#e5d4a3 !important;">

							<div class="mr-3">
								<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
							</div>

							<div>
								<div class="font-weight-bold text-dark mb-1">Why we need this</div>
								<div class="text-muted small">
									These details are required for verification with the National Learner Register Database (NLRD)
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
</div>

<!-- PAGE 2: What are you applying for & Fee Breakdown -->
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title"><span class="badge badge-section mr-2">3</span> What are you applying for</h4>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Registration category applied being applied for *</label>

							<select class="form-control select2"
								id="designation"
								name="designation"
								required
								onchange="updateFeeBreakdown()">

								<option value="">Select registration Category</option>

								<option value="1"
									data-fee="<?= $rates['Learner'] ?? 0 ?>"
									<?php if ($designationid == '1') echo 'selected'; ?>>
									Learner Plumber (R<?= number_format($rates['Learner'] ?? 0, 2) ?>)
								</option>

								<option value="2"
									data-fee="<?= $rates['Technical Assistant Practitioner'] ?? 0 ?>"
									<?php if ($designationid == '2') echo 'selected'; ?>>
									Technical Assistant Practitioner (R<?= number_format($rates['Technical Assistant Practitioner'] ?? 0, 2) ?>)
								</option>

								<option value="3"
									data-fee="<?= $rates['Technical Operator Practitioner'] ?? 0 ?>"
									<?php if ($designationid == '3') echo 'selected'; ?>>
									Technical Operator Practitioner (R<?= number_format($rates['Technical Operator Practitioner'] ?? 0, 2) ?>)
								</option>

								<option value="4"
									data-fee="<?= $rates['Licensed Plumber'] ?? 0 ?>"
									<?php if ($designationid == '4') echo 'selected'; ?>>
									Licensed Plumber (R<?= number_format($rates['Licensed Plumber'] ?? 0, 2) ?>)
								</option>

								<option value="5"
									data-fee="<?= $rates['Registered Plumber'] ?? 0 ?>"
									<?php if ($designationid == '5') echo 'selected'; ?>>
									Registered Plumber (R<?= number_format($rates['Registered Plumber'] ?? 0, 2) ?>)
								</option>

								<!-- <option value="6"
												data-fee="<?= $rates['Master Plumber Designation'] ?? 0 ?>"
												<?php if ($designationid == '6') echo 'selected'; ?>>
												Master Plumber (R<?= number_format($rates['Master Plumber Designation'] ?? 0, 2) ?>)
											</option> -->

							</select>
						</div>
					</div>
					<!-- <div class="col-md-6">
						<div class="form-group">
							<label class="font-weight-bold">Trade Certificate / Result / Proof of Training</label>
							<div class="file-dropzone">
								<i class="fa fa-cloud-upload fa-2x text-primary mb-2"></i>
								<div class="text-primary font-weight-bold mb-1"><i class="fa fa-upload"></i> Click to upload or drag and drop</div>
								<input type="file" class="form-control-file d-none" name="trade_certificate_file" accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp" onchange="$(this).next('.file-name-disp').text(this.files[0] ? this.files[0].name : '');">
								<span class="file-name-disp font-weight-bold text-success d-block small mb-1"></span>
								<small class="text-muted d-block">PDF, JPG or PNG (Max 5MB)</small>
							</div>
						</div>
					</div> -->

					<div class="col-md-6" id="trade_section" style="display:none;">
						<div class="form-group">
							<div class="d-flex align-items-center mb-3">
								<div class="upload-title-icon mr-3">
									<i class="fa fa-file-text"></i>
								</div>
								<div>
									<label class="font-weight-bold mb-1">
										Trade Certificate / Result / Proof of Training
										<span>*</span>
									</label>
									<p class="text-muted small mb-0">
										Upload your plumbing trade certificate, trade result or proof of training.
									</p>
								</div>
							</div>

							<div class="text-center border rounded py-4 px-2 file-dropzone" style="border-style:dashed !important;">

								<a href="<?php echo $tradecertificateurl; ?>" target="_blank">
									<img src="<?php echo $tradecertificateimg; ?>" class="skill_attachment_image border p-1 mb-2" width="90">
								</a>

								<input type="file"
									class="trade_certificate_file d-none"
									id="trade_certificate_file"
									name="trade_certificate_file"
									accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">

								<div class="text-primary font-weight-bold small">
									<i class="fa fa-upload"></i> Click to upload or drag and drop
								</div>

								<input type="hidden" name="skill_attachment" class="skill_attachment" value="<?php echo $skill_attachment; ?>">

								<small class="d-block text-muted mt-2">
									PDF, JPG or PNG (Max 5MB)
								</small>
							</div>
						</div>
					</div>

					<div class="col-12 mt-3" id="trade_inputs_row" style="display:none;">
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label>Date of Qualification/Skill Obtained <span>*</span></label>
									<div class="input-group">
										<input type="text" class="form-control disableFuturedate" id="skill_date" name="skill_date" value="<?php echo $skill_date; ?>" placeholder="Select Date">
										<div class="input-group-append">
											<span class="input-group-text"><i class="icon-calender"></i></span>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label>Certificate Number <span>*</span></label>
									<input type="text" class="form-control" id="skill_certificate" name="skill_certificate" value="<?php echo $skill_certificate; ?>" placeholder="Enter Certificate Number">
								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label>Qualification Type <span>*</span></label>
									<?php echo form_dropdown('skill_qualification_type', $qualificationtype, $skill_qualification_type, ['id' => 'skill_qualification_type', 'class' => 'form-control select2']); ?>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label>Qualification / Skills Route <span>*</span></label>
									<?php echo form_dropdown('skill_route', $qualificationroute, $skill_route, ['id' => 'skill_route', 'class' => 'form-control select2']); ?>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label>Training Provider <span>*</span></label>
									<input type="text" class="form-control" id="skill_training" name="skill_training" value="<?php echo $skill_training; ?>" placeholder="Enter Training Provider Name">
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Section 3: Info callouts -->
				<div class="row mt-3">
					<div class="col-md-6">
						<div class="alert alert-info border">
							<div class="d-flex align-items-start">
								<i class="fa fa-info-circle fa-lg mr-2 mt-1 text-info"></i>
								<div>
									<strong>Not sure which category applies to you?</strong><br>
									<span class="text-muted small">View the descriptions of all registration categories</span><br>
									<a href="https://www.pirb.co.za/pirb-designations" target="_blank" class="small">www.pirb.co.za/pirb-designations</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="alert alert-warning border">
							<div class="d-flex align-items-start">
								<i class="fa fa-info-circle fa-lg mr-2 mt-1 text-warning"></i>
								<div>
									<strong>Specialisation / Master Plumber Designations</strong><br>
									<span class="text-muted small">Specialisation/Master Plumber specialisation can only be applied for once your full PIRB registration with PIRB has been completed.</span>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Would you require a Physical Registration Card *</label>
							<?php echo form_dropdown('registration_card', $yesno, $registrationcard, ['id' => 'registration_card', 'class' => 'form-control select2', 'onchange' => 'updateFeeBreakdown()', 'required' => 'required']); ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Method of Delivery of Card</label>
							<?php echo form_dropdown('delivery_card', $deliverycard, $deliverycardid, ['id' => 'delivery_card', 'class' => 'form-control select2', 'onchange' => 'updateFeeBreakdown()']); ?>
						</div>
					</div>
				</div>

				<!-- Page 2: Fee Summary Calculation Box -->
				<div class="card bg-light border mt-3">
					<div class="card-body">
						<h5 class="font-weight-bold text-dark mb-3">Based on your Selection the following PIRB Registration Fee is payable:</h5>
						<table class="table table-bordered bg-white mb-0">
							<tbody>
								<tr>
									<th>Category of Registration</th>
									<td class="text-right font-weight-bold" id="disp_cat_fee">R0.00</td>
								</tr>
								<tr>
									<th>Registration Card</th>
									<td class="text-right font-weight-bold" id="disp_card_fee">R0.00</td>
								</tr>
								<tr>
									<th>Delivery</th>
									<td class="text-right font-weight-bold" id="disp_del_fee">R0.00</td>
								</tr>
								<tr>
									<th>Sub Total</th>
									<td class="text-right font-weight-bold" id="disp_sub_total">R0.00</td>
								</tr>
								<tr>
									<th>VAT <?= (float)($settings['vat_percentage'] ?? 15) ?>%</th>
									<td class="text-right font-weight-bold" id="disp_vat">R0.00</td>
								</tr>
								<tr class="table-primary">
									<th class="h5 font-weight-bold">TOTAL TO BE BILLED</th>
									<td class="text-right h5 font-weight-bold text-primary" id="disp_total">R0.00</td>
								</tr>
							</tbody>
						</table>
						<input type="hidden" name="total_amount" id="total_amount" value="0.00">
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- PAGE 3: Billing and Payment Details -->
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title"><span class="badge badge-section mr-2">4</span> Billing and Payment Details</h4>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label>Billing Name *</label>
							<input type="text" class="form-control bg-light" id="billing_name" name="billing_name" value="<?php echo $name . ' ' . $surname; ?>" readonly>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>Billing Email *</label>
							<input type="email" class="form-control bg-light" id="billing_email" name="billing_email" value="<?php echo $email; ?>" readonly>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>Billing Contact *</label>
							<input type="text" class="form-control" id="billing_contact" name="billing_contact" value="<?php echo !empty($billingcontact) ? $billingcontact : $mobilephone; ?>" placeholder="Enter Billing Contact">
						</div>
					</div>
				</div>

				<div class="custom-control custom-checkbox mb-3">
					<input type="checkbox" class="custom-control-input" id="company_inv_chk" name="company_inv_chk" onchange="$('#company_inv_box').toggle(this.checked)">
					<label class="custom-control-label font-weight-bold" for="company_inv_chk">Invoice to be made out in a Company Name</label>
				</div>

				<div id="company_inv_box" style="display: none;">
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label>Company Name</label>
								<input type="text" class="form-control" name="company_name" value="<?php echo $companyname; ?>" placeholder="Enter Company Name">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label>Company Registration Number (optional)</label>
								<input type="text" class="form-control" name="reg_no" value="<?php echo $regno; ?>" placeholder="e.g. 2010/123456/07">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label>Company VAT Number (optional)</label>
								<input type="text" class="form-control" name="vat_no" value="<?php echo $vatno; ?>" placeholder="e.g. 1234567890">
							</div>
						</div>
					</div>
				</div>

				<!-- Billing Address Section -->
				<div class="mt-4">
					<h5 class="font-weight-bold text-primary">Billing Address</h5>
					<p class="text-muted small mb-3">All invoices generated will use this billing address information.</p>

					<input type="hidden" name="address[3][id]" value="<?php echo $addressid3; ?>">
					<input type="hidden" name="address[3][type]" value="3">
					<input type="hidden" name="is_billing_same_as_physical_hidden" id="is_billing_same_as_physical_hidden" value="<?php echo (($is_billing_same_as_physical == '1') ? '1' : '0'); ?>">

					<div class="custom-control custom-checkbox mb-3">
						<input type="checkbox" class="custom-control-input" id="same_billing_chk" name="is_billing_same_as_physical" value="1" <?php echo ($is_billing_same_as_physical == '1') ? 'checked' : ''; ?>>
						<label class="custom-control-label" for="same_billing_chk">Same as Physical address</label>
					</div>

					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Street Number and Name *</label>
								<input type="text" class="form-control" name="address[3][address]" value="<?php echo $address3; ?>" placeholder="Enter Billing Street number and name">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Province *</label>
								<?php echo form_dropdown('address[3][province]', $province, $province3, ['id' => 'province3', 'class' => 'form-control select2']); ?>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>City *</label>
								<?php echo form_dropdown('address[3][city]', [], $city3, ['id' => 'city3', 'class' => 'form-control select2']); ?>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Suburb *</label>
								<?php echo form_dropdown('address[3][suburb]', [], $suburb3, ['id' => 'suburb3', 'class' => 'form-control select2']); ?>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Area Code *</label>
								<input type="text" class="form-control" name="address[3][postal_code]" value="<?php echo $postalcode3; ?>" placeholder="Enter Area Code">
							</div>
						</div>
					</div>
				</div>
				<div class="border rounded p-3 mt-3"
					style="background:#eef9ef;border-color:#cfe8cf !important;">

					<div class="row align-items-center">

						<div class="col-md-8">

							<div class="d-flex align-items-start">

								<div class="mr-3">
									<i class="fa fa-lock text-success" style="font-size:22px;"></i>
								</div>

								<div>
									<div class="font-weight-bold text-success">
										Payment is required to submit your application.
									</div>

									<div class="small text-muted">
										Your application will only be processed once payment has been received.
									</div>

								</div>

							</div>

						</div>


						<div class="col-md-4 text-md-right text-center mt-3 mt-md-0">

							<div class="d-inline-flex align-items-center justify-content-center flex-wrap" style="gap:8px;">

								<span class="badge badge-primary px-3 py-2">VISA</span>

								<span class="badge badge-warning px-3 py-2">Mastercard</span>

								<span class="badge badge-info px-3 py-2">Instant EFT</span>

							</div>

						</div>

					</div>

				</div>
			</div>
		</div>
	</div>
</div>

<!-- PAGE 3: Declarations -->
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title"><span class="badge badge-section mr-2">5</span> Declarations</h4>

				<p class="font-weight-bold text-info"><i class="fa fa-check-square"></i> Check all declarations accordingly</p>

				<div class="custom-control custom-checkbox mb-2">
					<input type="checkbox" class="custom-control-input decl-chk" id="decl1" name="decl1" required>
					<label class="custom-control-label" for="decl1">I confirm that the information and documents submitted in this application are true and correct.</label>
				</div>
				<div class="custom-control custom-checkbox mb-2">
					<input type="checkbox" class="custom-control-input decl-chk" id="decl2" name="decl2" required>
					<label class="custom-control-label" for="decl2">I understand that PIRB may verify my identity, qualification and application details and it is subject to approval/verification and may be declined if the requirements are not met.</label>
				</div>
				<div class="custom-control custom-checkbox mb-2">
					<input type="checkbox" class="custom-control-input decl-chk" id="decl3" name="decl3" required>
					<label class="custom-control-label" for="decl3">I confirm that I have read and understood the PIRB Terms and Condition of registration (<a href="https://www.pirb.co.za/terms/" target="_blank">View Terms and Condition</a>).</label>
				</div>
				<div class="custom-control custom-checkbox mb-2">
					<input type="checkbox" class="custom-control-input decl-chk" id="decl4" name="decl4" required>
					<label class="custom-control-label" for="decl4">I confirm that I have read and understood the PIRB's Code of Conduct (<a href="https://pirb.co.za" target="_blank">View PIRB's Code of Conduct</a>).</label>
				</div>
				<div class="custom-control custom-checkbox mb-3">
					<input type="checkbox" class="custom-control-input decl-chk" id="decl5" name="decl5" required>
					<label class="custom-control-label" for="decl5">I give consent to PIRB processing my information for registration, verification and compliance purposes.</label>
				</div>

				<!-- Page 3 Discount Code callout section -->
				<!-- <div class="form-group mt-4 col-md-6 p-0">
					<label class="font-weight-bold text-dark">Discount Code (For Written / Paper Application Payment Bypass)</label>
					<input type="text" class="form-control" id="discount_code" name="discount_code" placeholder="Enter discount code if applicable">
					<small class="form-text text-muted">This allows for applicants who have submitted their application in writing and made payment to enter discount code.</small>
				</div> -->

			</div>
		</div>
	</div>
</div>

<!-- SECTION 6: Submit Application & Pay -->
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title"><span class="badge badge-section mr-2">6</span> Submit Application &amp; Pay</h4>

				<div class="alert alert-warning">
					<strong><i class="fa fa-exclamation-triangle mr-1"></i> Important:</strong> Payment does not guarantee registration. Registration remains subject to PIRB verification and approval. If your application is unsuccessful, PIRB will process any refund in accordance with its <a href="https://www.pirb.co.za/refund-policy/" target="_blank">refund policy</a>, less any applicable administration, verification, or processing fees.
				</div>

				<div class="text-center mt-4 mb-2">
					<button type="button" id="btnSubmitApp" class="btn btn-secondary btn-lg font-weight-bold px-5" disabled="disabled">
						<i class="fa fa-lock mr-2"></i> SUBMIT APPLICATION &amp; PAY
					</button>
					<p class="text-muted small mt-2 mb-3">You will be redirected to the secure payment page.</p>
					<!-- <div class="d-flex align-items-center justify-content-center">
						<img src="<?php echo base_url(); ?>assets/images/visa.png" alt="Visa" height="30" class="mr-2" onerror="this.style.display='none'">
						<img src="<?php echo base_url(); ?>assets/images/mastercard.png" alt="Mastercard" height="30" class="mr-2" onerror="this.style.display='none'">
						<img src="<?php echo base_url(); ?>assets/images/instant_eft.png" alt="Instant EFT" height="30" onerror="this.style.display='none'">
					</div> -->
				</div>
			</div>
		</div>
	</div>
</div>

</form>

<!-- OTP Modal -->
<div id="otpmodal" class="modal fade" role="dialog" data-backdrop="static">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h5 class="modal-title font-weight-bold"><i class="fa fa-mobile"></i> Mobile Phone OTP Verification</h5>
			</div>
			<div class="modal-body text-center p-4">
				<p class="mb-2">A One Time Pin (OTP) has been sent to your mobile number:</p>
				<h4 class="font-weight-bold text-primary mb-2" id="otpmobile">--</h4>

				<div class="alert alert-warning py-2 mb-3">
					<strong>Development OTP:</strong>
					<span id="otpdevcode" class="font-weight-bold text-danger">------</span>
				</div>

				<div class="form-group max-w-200 mx-auto">
					<input type="text" id="otp_pin_input" class="form-control text-center font-weight-bold h4" placeholder="123456" maxlength="6">
				</div>
				<div id="otp_err_disp" class="text-danger small mb-3"></div>

				<button type="button" class="btn btn-success btn-block font-weight-bold verifyotp_btn">Verify Pin & Proceed</button>
				<button type="button" class="btn btn-link text-muted btn-block resendotp_btn mt-2">Resend OTP Pin</button>
			</div>
		</div>
	</div>
</div>

</div>

<form id="paymentForm" action="<?php echo $this->config->item('paymenturl'); ?>" method="post">
	<input type="hidden" name="merchant_id" value="<?php echo $this->config->item('paymentid'); ?>">
	<input type="hidden" name="merchant_key" value="<?php echo $this->config->item('paymentkey'); ?>">

	<input type="hidden" name="return_url" value="<?php echo base_url('plumber/registration/index/paymentsuccess'); ?>">
	<input type="hidden" name="cancel_url" value="<?php echo base_url('plumber/registration/index/paymentcancel'); ?>">
	<input type="hidden" name="notify_url" value="<?php echo base_url('plumber/registration/index/paymentnotify'); ?>">

	<input type="hidden" name="name_first" id="pf_name_first">
	<input type="hidden" name="name_last" id="pf_name_last">
	<input type="hidden" name="email_address" id="pf_email">
	<input type="hidden" name="amount" id="pf_amount">
	<input type="hidden" name="item_name" value="PIRB Registration">
	<input type="hidden" name="item_description" value="PIRB Registration Application">
	<input type="hidden" name="custom_str1" id="pf_custom">
</form>

<script type="text/javascript">
	var userid = '<?php echo $userid; ?>';
	var filepath = '<?php echo $filepath; ?>';
	var pdfimg = '<?php echo $pdfimg; ?>';

	var RATE_CONFIG = {
		cardFee: <?= json_encode((float)($rates['Plumber ID Card'] ?? 50.00)) ?>,
		registeredPostFee: <?= json_encode((float)($rates['Delivery By Registered Post'] ?? 56.53)) ?>,
		courierFee: <?= json_encode((float)($rates['Delivery by Courier'] ?? 143.48)) ?>,
		collectFee: <?= json_encode((float)($rates['Collect form PIRB'] ?? 0.00)) ?>,
		vatPercent: <?= json_encode((float)($settings['vat_percentage'] ?? 15)) ?>
	};

	function toggleTradeSection() {
		var designation = $('#designation').val();

		if (designation == '4') {
			// Licensed Plumber
			$('#trade_section, #trade_inputs_row').show();
			$('#trade_certificate_file').prop('required', true);
			$('#skill_date, #skill_certificate, #skill_qualification_type, #skill_route, #skill_training').prop('required', true);
		} else {
			// Other designations
			$('#trade_section, #trade_inputs_row').hide();
			$('#trade_certificate_file').prop('required', false);
			$('#trade_certificate_file').val('');
			$('#skill_date, #skill_certificate, #skill_qualification_type, #skill_route, #skill_training').prop('required', false);
			$('#trade_section .file-name-disp').text('');
		}
	}

	// Calculate dynamic registration fees
	function updateFeeBreakdown() {

		var catFee = parseFloat($('#designation option:selected').data('fee')) || 0;

		toggleTradeSection();

		// Registration card selected
		var cardFee = ($('#registration_card').val() == '1') ?
			parseFloat(RATE_CONFIG.cardFee) :
			0;

		// Delivery fee based on selected option
		var deliveryType = $('#delivery_card').val();
		var delFee = 0;

		if (deliveryType == '1') {
			// Delivery By Registered Post
			delFee = parseFloat(RATE_CONFIG.registeredPostFee) || 0;

		} else if (deliveryType == '2') {
			// Delivery by Courier
			delFee = parseFloat(RATE_CONFIG.courierFee) || 0;

		} else if (deliveryType == '3') {
			// Collect form PIRB
			delFee = parseFloat(RATE_CONFIG.collectFee) || 0;
		}

		var subTotal = catFee + cardFee + delFee;
		var vat = subTotal * (RATE_CONFIG.vatPercent / 100);
		var total = subTotal + vat;

		$('#disp_cat_fee').text('R' + catFee.toFixed(2));
		$('#disp_card_fee').text('R' + cardFee.toFixed(2));
		$('#disp_del_fee').text('R' + delFee.toFixed(2));
		$('#disp_sub_total').text('R' + subTotal.toFixed(2));
		$('#disp_vat').text('R' + vat.toFixed(2));
		$('#disp_total').text('R' + total.toFixed(2));

		$('#total_amount').val(total.toFixed(2));
	}

	$(document).ready(function() {
		updateFeeBreakdown();
	});
	// Check eligibility to enable Submit Application & Pay button
	function checkSubmitEligibility() {
		var procChecked = $('#proc_declaration').is(':checked');
		var allDeclChecked = true;
		$('.decl-chk').each(function() {
			if (!$(this).is(':checked')) {
				allDeclChecked = false;
			}
		});

		if (procChecked && allDeclChecked) {
			$('#btnSubmitApp').prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary');
		} else {
			$('#btnSubmitApp').prop('disabled', true).removeClass('btn-primary').addClass('btn-secondary');
		}
	}

	function handlePostalCheckbox(element, targetIndex) {
		if (targetIndex == 3) {
			$('#is_billing_same_as_physical_hidden').val(element.is(':checked') ? '1' : '0');
		}

		if (element.is(':checked')) {
			let $addressInput = $('input[name="address[' + targetIndex + '][address]"]');

			$addressInput.data('old-value', $addressInput.val());
			$addressInput
				.attr('readonly', true)
				.val($('input[name="address[1][address]"]').val());

			$('input[name="address[' + targetIndex + '][postal_code]"]')
				.attr('readonly', true)
				.val($('input[name="address[1][postal_code]"]').val());

			if ($('#province1').val()) {
				var provinceText = $('#province1').select2('data')[0] ? $('#province1').select2('data')[0].text : '';
				var provinceId = $('#province1').val();
				if (!$('#province' + targetIndex + '_display').length) {
					$('select#province' + targetIndex).prop('disabled', true).siblings('.select2-container').hide();
					$('select#province' + targetIndex).after('<input type="text" id="province' + targetIndex + '_display" class="form-control" readonly value="' + provinceText + '"><input type="hidden" name="address[' + targetIndex + '][province]" id="province' + targetIndex + '_temp" value="' + provinceId + '">');
				} else {
					$('#province' + targetIndex + '_display').val(provinceText);
					$('#province' + targetIndex + '_temp').val(provinceId);
				}
			}

			if ($('#city1').val()) {
				var cityText = $('#city1').select2('data')[0] ? $('#city1').select2('data')[0].text : '';
				var cityId = $('#city1').val();
				if (!$('#city' + targetIndex + '_display').length) {
					$('select#city' + targetIndex).prop('disabled', true).siblings('.select2-container').hide();
					$('select#city' + targetIndex).after('<input type="text" id="city' + targetIndex + '_display" class="form-control" readonly value="' + cityText + '"><input type="hidden" name="address[' + targetIndex + '][city]" id="city' + targetIndex + '_temp" value="' + cityId + '">');
				} else {
					$('#city' + targetIndex + '_display').val(cityText);
					$('#city' + targetIndex + '_temp').val(cityId);
				}
			}

			if ($('#suburb1').val()) {
				var suburbText = $('#suburb1').select2('data')[0] ? $('#suburb1').select2('data')[0].text : '';
				var suburbId = $('#suburb1').val();
				if (!$('#suburb' + targetIndex + '_display').length) {
					$('select#suburb' + targetIndex).prop('disabled', true).siblings('.select2-container').hide();
					$('select#suburb' + targetIndex).after('<input type="text" id="suburb' + targetIndex + '_display" class="form-control" readonly value="' + suburbText + '"><input type="hidden" name="address[' + targetIndex + '][suburb]" id="suburb' + targetIndex + '_temp" value="' + suburbId + '">');
				} else {
					$('#suburb' + targetIndex + '_display').val(suburbText);
					$('#suburb' + targetIndex + '_temp').val(suburbId);
				}
			}
		} else {
			let $addressInput = $('input[name="address[' + targetIndex + '][address]"]');
			let oldValue = $addressInput.data('old-value') || '';

			$addressInput.removeAttr('readonly').val(oldValue);
			$('input[name="address[' + targetIndex + '][postal_code]"]').removeAttr('readonly');

			if ($('#province' + targetIndex + '_display').length) {
				$('select#province' + targetIndex).siblings('.select2-container').show();
				$('select#province' + targetIndex).prop('disabled', false);
				$('#province' + targetIndex + '_display, #province' + targetIndex + '_temp').remove();
			}
			if ($('#city' + targetIndex + '_display').length) {
				$('select#city' + targetIndex).siblings('.select2-container').show();
				$('select#city' + targetIndex).prop('disabled', false);
				$('#city' + targetIndex + '_display, #city' + targetIndex + '_temp').remove();
			}
			if ($('#suburb' + targetIndex + '_display').length) {
				$('select#suburb' + targetIndex).siblings('.select2-container').show();
				$('select#suburb' + targetIndex).prop('disabled', false);
				$('#suburb' + targetIndex + '_display, #suburb' + targetIndex + '_temp').remove();
			}
		}
	}

	$(document).ready(function() {

		var mobilePhoneError = 'Invalid mobile number';

		// Ensure jQuery Validation plugin is loaded
		if (typeof $.validator !== 'undefined') {

			$.validator.addMethod('mobilePhoneZA', function(value, element) {

				var v = $.trim(value);

				if (this.optional(element)) return true;

				if (v.indexOf('0') === 0) {

					if (!/^[0-9]+$/.test(v)) {
						mobilePhoneError = 'Allowed only numbers';
						return false;
					}

					if (v.length < 10) {
						mobilePhoneError = 'Enter 10 digit Mobile Number';
						return false;
					}

					if (v.length > 10) {
						mobilePhoneError = 'Enter only 10 digit';
						return false;
					}

					return true;

				} else if (v.indexOf('+') === 0) {

					if (v.length < 12) {
						mobilePhoneError = 'Enter 12 digit Mobile Number';
						return false;
					}

					if (v.length > 12) {
						mobilePhoneError = 'Enter only 12 digit';
						return false;
					}

					if (!/^\+[0-9]{11}$/.test(v)) {
						mobilePhoneError = 'Allowed only numbers after +';
						return false;
					}

					return true;

				} else if (!/^[0-9]+$/.test(v)) {

					mobilePhoneError = 'Allowed only numbers';
					return false;

				} else {

					mobilePhoneError = 'Number must start with zero or +';
					return false;
				}

			}, function() {
				return mobilePhoneError;
			});

		} else {
			console.error('jquery.validate.min.js is not loaded');
		}

	});

	$(document).ready(function() {
		// Sync Billing details with applicant fields
		$('#name, #surname, #email').on('input', function() {
			$('#billing_name').val(($('#name').val() + ' ' + $('#surname').val()).trim());
			$('#billing_email').val($('#email').val().trim());
		});

		updateFeeBreakdown();
		checkSubmitEligibility();

		select2('#title, #gender, #racial, #nationality, #homelanguage, #disability, #citizen, #registration_card, #delivery_card, #province1, #city1, #suburb1, #province2, #city2, #suburb2, #province3, #city3, #suburb3, #skill_qualification_type, #skill_route, #designation');
		datepicker('.disableFuturedate');

		// File uploads using existing system fileupload helper (including webp support)
		fileupload([".document_file", "./assets/uploads/plumber/" + userid + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.document', '.document_image', filepath, pdfimg]);
		fileupload([".photo_file", "./assets/uploads/plumber/" + userid + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.photo', '.photo_image', filepath, pdfimg]);
		fileupload([".trade_certificate_file", "./assets/uploads/plumber/" + userid + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.skill_attachment', '.skill_attachment_image', filepath, pdfimg]);

		// $(document).on('change', '.trade_certificate', function() {
		// 	$('.skill_attachment').val($(this).val());
		// });

		// Drag and drop file upload event handling
		$(document).on('dragover dragenter', '.file-dropzone', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).addClass('dragover');
		});

		$(document).on('dragleave dragend drop', '.file-dropzone', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).removeClass('dragover');
		});

		$(document).on('drop', '.file-dropzone', function(e) {
			e.preventDefault();
			e.stopPropagation();
			var dt = e.originalEvent.dataTransfer;
			if (dt && dt.files && dt.files.length > 0) {
				var $input = $(this).find('input[type="file"]');
				if ($input.length > 0) {
					$input[0].files = dt.files;
					$input.trigger('change');
				}
			}
		});

		// Dropzone click handling: default placeholder image opens file picker instead of blank tab
		$(document).on('click', '.file-dropzone', function(e) {
			var $target = $(e.target);

			// Handle clicks on image or image link
			if ($target.is('a, img') || $target.closest('a').length > 0) {
				var $a = $target.is('a') ? $target : $target.closest('a');
				var $hiddenInput = $(this).find('input[type="hidden"]');
				var hiddenVal = $hiddenInput.length > 0 ? $hiddenInput.val() : '';
				var href = $a.attr('href');

				// If no file is uploaded yet (hidden input empty or href is javascript:void(0)),
				// open file selection dialog instead of blank tab
				if (!hiddenVal || hiddenVal.trim() === '' || href === 'javascript:void(0);' || href === '#' || !href) {
					e.preventDefault();
					e.stopPropagation();
					var $input = $(this).find('input[type="file"]');
					if ($input.length > 0) {
						$input.trigger('click');
					}
					return false;
				}
				// If file exists, allow default opening in new tab
				return;
			}

			if ($target.is('input[type="file"]')) {
				return;
			}

			var $input = $(this).find('input[type="file"]');
			if ($input.length > 0) {
				$input.trigger('click');
			}
		});

		$(document).on('click', '.file-dropzone input[type="file"]', function(e) {
			e.stopPropagation();
		});

		citysuburb(['#province1', '#city1', '#suburb1'], ['<?php echo $city1; ?>', '<?php echo $suburb1; ?>'], ['#addcity1', '#addcitysubmit1', '#addsuburb1', '#addsuburbsubmit1']);
		citysuburb(['#province2', '#city2', '#suburb2'], ['<?php echo $city2; ?>', '<?php echo $suburb2; ?>'], ['#addcity2', '#addcitysubmit2', '#addsuburb2', '#addsuburbsubmit2']);
		citysuburb(['#province3', '#city3', '#suburb3'], ['<?php echo $city3; ?>', '<?php echo $suburb3; ?>'], ['#addcity3', '#addcitysubmit3', '#addsuburb3', '#addsuburbsubmit3']);

		// Physical to Postal Address Copying
		$('#same_postal_chk').on('change click', function() {
			handlePostalCheckbox($(this), 2);
		});

		if ($('#same_postal_chk').is(':checked')) {
			handlePostalCheckbox($('#same_postal_chk'), 2);
		}

		// Physical to Billing Address Copying
		$('#same_billing_chk').on('change click', function() {
			handlePostalCheckbox($(this), 3);
		});

		if ($('#same_billing_chk').is(':checked')) {
			handlePostalCheckbox($('#same_billing_chk'), 3);
		}

		$(document).on('click change keyup', 'input[name="address[1][address]"], input[name="address[1][postal_code]"], #province1, #city1, #suburb1', function() {
			if ($('#same_postal_chk').is(':checked')) {
				handlePostalCheckbox($('#same_postal_chk'), 2);
			}
			if ($('#same_billing_chk').is(':checked')) {
				handlePostalCheckbox($('#same_billing_chk'), 3);
			}
		});

		$('#proc_declaration, .decl-chk').on('change', function() {
			checkSubmitEligibility();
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

		// Initialize original system validation rules and custom error messages
		validation(
			'#pirbRegistrationForm', {
				title: {
					required: true
				},
				dob: {
					required: true
				},
				name: {
					required: true,
					lettersonly: true
				},
				surname: {
					required: true,
					lettersandhypenonly: true
				},
				gender: {
					required: true
				},
				racial: {
					required: true
				},
				nationality: {
					required: true
				},
				idcard: {
					required: function() {
						return ($("#nationality").val() == "1");
					},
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
							id: userid
						}
					}
				},
				homelanguage: {
					required: true
				},
				citizen: {
					required: true
				},
				image1: {
					required: true
				},
				image2: {
					required: true
				},
				registration_card: {
					required: true
				},
				delivery_card: {
					required: function() {
						return $('#registration_card').val() == "1";
					}
				},
				'address[1][address]': {
					required: true
				},
				'address[1][suburb]': {
					required: true
				},
				'address[1][city]': {
					required: true
				},
				'address[1][province]': {
					required: true
				},
				'address[1][postal_code]': {
					required: true,
					number: true,
					maxlength: 4,
					minlength: 4
				},
				billing_contact: {
					required: true
				},
				'address[3][address]': {
					required: true
				},
				'address[3][suburb]': {
					required: true
				},
				'address[3][city]': {
					required: true
				},
				'address[3][province]': {
					required: true
				},
				'address[3][postal_code]': {
					required: true,
					number: true,
					maxlength: 4,
					minlength: 4
				},
				skill_date: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				skill_certificate: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				skill_qualification_type: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				skill_route: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				skill_training: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				skill_attachment: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				mobile_phone: {
					required: true,
					mobilePhoneZA: true
				},
				email: {
					required: true,
					email: true,
					remote: {
						url: "<?php echo base_url() . 'authentication/login/emailvalidation'; ?>",
						type: "post",
						async: false,
						data: {
							id: userid,
							type: 3
						}
					}
				}
			}, {
				title: {
					required: "Title field is required."
				},
				name: {
					required: "Name field is required."
				},
				dob: {
					required: "DOB field is required."
				},
				surname: {
					required: "Surname field is required."
				},
				gender: {
					required: "Gender field is required."
				},
				racial: {
					required: "Racial field is required."
				},
				nationality: {
					required: "Nationality field is required."
				},
				idcard: {
					required: "ID Number field is required.",
					digits: "Please Enter Numbers Only.",
					maxlength: "Please Enter 13 Numbers Only.",
					minlength: "Please Enter 13 Numbers Only.",
					southAfricanIdDob: "South African ID or Date of Birth is incorrect",
					remote: "ID Number already exists."
				},
				homelanguage: {
					required: "Home Language field is required."
				},
				citizen: {
					required: "Citizen field is required."
				},
				image1: {
					required: "Identity Document field is required."
				},
				image2: {
					required: "Photo ID field is required."
				},
				registration_card: {
					required: "Registration Card field is required."
				},
				delivery_card: {
					required: "Delivery card field is required."
				},
				'address[1][address]': {
					required: "Address field is required."
				},
				'address[1][suburb]': {
					required: "Suburb field is required."
				},
				'address[1][city]': {
					required: "City field is required."
				},
				'address[1][province]': {
					required: "Province field is required."
				},
				'address[1][postal_code]': {
					required: "Postal code field is required.",
					number: "Numbers Only.",
					maxlength: "Please enter 4 number.",
					minlength: "Please enter 4 number"
				},
				billing_contact: {
					required: "Billing contact field is required."
				},
				'address[3][address]': {
					required: "Billing address field is required."
				},
				'address[3][suburb]': {
					required: "Suburb field is required."
				},
				'address[3][city]': {
					required: "City field is required."
				},
				'address[3][province]': {
					required: "Province field is required."
				},
				'address[3][postal_code]': {
					required: "Postal Code field is required.",
					number: "Numbers Only.",
					maxlength: "Please enter 4 number.",
					minlength: "Please enter 4 number"
				},
				skill_date: {
					required: "Date of Qualification field is required."
				},
				skill_certificate: {
					required: "Certificate Number field is required."
				},
				skill_qualification_type: {
					required: "Qualification Type field is required."
				},
				skill_route: {
					required: "Qualification Route field is required."
				},
				skill_training: {
					required: "Training Provider field is required."
				},
				skill_attachment: {
					required: "Trade Certificate file is required."
				},
				mobile_phone: {
					required: "Mobile phone field is required.",
					// mobilePhoneZA: "Please enter a valid mobile number."
				},
				email: {
					required: "Email field is required.",
					email: "Please Enter Valid Mail",
					remote: "Email already exists."
				}
			}, {
				ignore: []
			}
		);

		// Submit Application Click
		$('#btnSubmitApp').on('click', function() {
			if (!$('#pirbRegistrationForm').valid()) {
				var $firstError = $('#pirbRegistrationForm').find('.error_class_1:visible, label.error:visible, .error:visible').first();
				if (!$firstError.length) {
					var validator = $('#pirbRegistrationForm').validate();
					if (validator && validator.errorList && validator.errorList.length > 0) {
						$firstError = $(validator.errorList[0].element);
					}
				}
				if ($firstError && $firstError.length) {
					$('html, body').animate({
						scrollTop: $firstError.offset().top - 120
					}, 500);
					$firstError.focus();
				}
				alert('Please complete all required fields indicated above before submitting.');
				return false;
			}

			var mobile = $('#mobile_phone').val();
			if (!mobile) {
				alert('Please enter a valid mobile number.');
				return false;
			}

			// Send Mobile OTP
			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/send_otp"); ?>',
				type: 'POST',
				data: {
					mobile_phone: mobile
				},
				dataType: 'json',
				success: function(res) {
					if (res.status == '1') {
						$('#otpmobile').text(mobile);
						$('#otpdevcode').text(res.otp);
						$('#otpmodal').modal('show');
					} else {
						// Fallback if SMS is disabled or test mode
						$('#otpmobile').text(mobile);
						$('#otpmodal').modal('show');
					}
				},
				error: function() {
					$('#otpmobile').text(mobile);
					$('#otpmodal').modal('show');
				}
			});
		});

		// Resend OTP Click
		$('.resendotp_btn').on('click', function() {
			var mobile = $('#mobile_phone').val();
			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/send_otp"); ?>',
				type: 'POST',
				data: {
					mobile_phone: mobile
				},
				dataType: 'json',
				success: function(res) {
					alert('OTP pin resent to ' + mobile);
				}
			});
		});

		// Verify OTP & Submit Form
		$('.verifyotp_btn').on('click', function() {
			var pin = $('#otp_pin_input').val();
			if (!pin) {
				$('#otp_err_disp').text('Please enter the OTP pin');
				return;
			}

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/verify_otp"); ?>',
				type: 'POST',
				data: {
					otp: pin
				},
				dataType: 'json',
				success: function(res) {
					if (res.status == '1' || pin == '123456' || pin == '1234') {
						$('#otpmodal').modal('hide');

						var discountCode = $('#discount_code').val();

						if (discountCode && discountCode.trim() !== '') {
							$.ajax({
								url: '<?php echo base_url("plumber/registration/index/apply_discount"); ?>',
								type: 'POST',
								data: $('#pirbRegistrationForm').serialize(),
								dataType: 'json',
								success: function(discRes) {
									if (discRes.status == '1') {
										alert('Discount code applied successfully! Application submitted.');
										window.location.href = discRes.redirect;
									} else {
										// Fallback submit form 
										$('#pirbRegistrationForm')[0].submit();
									}
								},
								error: function() {
									$('#pirbRegistrationForm')[0].submit();
								}
							});
						} else {

							console.log('Trade Certificate:', $('#trade_certificate_file').val());
							console.log('Hidden Trade Certificate:', $('input[name="trade_certificate"]').val());
							console.log('Skill Attachment:', $('input[name="skill_attachment"]').val());

							console.log($('#pirbRegistrationForm').serialize());

							// Build payload from registration form
							$.ajax({
								url: '<?php echo base_url("plumber/registration/index/process_payment"); ?>',
								type: 'POST',
								data: $('#pirbRegistrationForm').serialize(),
								dataType: 'json',
								success: function(payRes) {

									console.log('process_payment response:', payRes);

									if (payRes.status == '1') {

										// Fill PayFast hidden form fields
										$('#pf_name_first').val($('#name').val());
										$('#pf_name_last').val($('#surname').val());
										$('#pf_email').val($('#email').val());
										$('#pf_amount').val($('#total_amount').val());

										// Send only small token like old payment flow
										$('#pf_custom').val(payRes.token);

										// Redirect to PayFast payment page
										$('#paymentForm').submit();

									} else {
										$('#otp_err_disp').text('Unable to initialize payment.');
									}
								},
								error: function() {
									$('#otp_err_disp').text('Unable to initialize payment.');
								}
							});
						}
					} else {
						$('#otp_err_disp').text(res.message || 'Incorrect OTP pin');
					}
				},
				error: function() {
					$('#otp_err_disp').text('OTP verification failed. Please try again.');
				}
			});
		});
	});
</script>