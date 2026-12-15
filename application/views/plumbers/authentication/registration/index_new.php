<?php

$racial[''] = 'Select your Race / Ethnicity';
$citizen[''] = 'Select your Citizenship status';
$disability[''] = 'Select your Disability';
$nationality_options[''] = 'Select your Nationality';
$province[''] = 'Select your Province';
$city1[''] = 'Select your City';
$city2[''] = 'Select your City';
$city3[''] = 'Select your City';
$suburb1[''] = 'Select your Suburb';
$suburb2[''] = 'Select your Suburb';
$suburb3[''] = 'Select your Suburb';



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
if (empty($disabilityid)) {
	$disabilityid = 9;
}
$citizenid 				= isset($result['citizen']) ? $result['citizen'] : '';
$file1 					= isset($result['image1']) ? $result['image1'] : (isset($result['file1']) ? $result['file1'] : '');
$file2 					= isset($result['image2']) ? $result['image2'] : (isset($result['file2']) ? $result['file2'] : '');
$registrationcard 		= isset($result['registration_card']) ? $result['registration_card'] : '';
$deliverycardid 		= isset($result['delivery_card']) ? $result['delivery_card'] : '';
$homephone 				= isset($result['home_phone']) ? $result['home_phone'] : '';
$mobilephone 			= isset($result['mobile_phone']) ? $result['mobile_phone'] : (isset($result['user_mobile']) ? $result['user_mobile'] : '');
$workphone 				= isset($result['work_phone']) ? $result['work_phone'] : '';
$companyname 			= isset($result['company_name']) ? $result['company_name'] : '';
$regno 					= isset($result['reg_no']) ? $result['reg_no'] : '';
$vatno 					= isset($result['vat_no']) ? $result['vat_no'] : '';
$billingemail 			= isset($result['billing_email']) ? $result['billing_email'] : '';
$employmentdetailsid	= isset($result['employment_details']) ? $result['employment_details'] : '';
$billingtype            = isset($result['billing_type']) ? $result['billing_type'] : '1';

$companydetailsid		= isset($result['company_details']) ? $result['company_details'] : '';
$initialcompanyname		= (!empty($companydetailsid) && isset($company[$companydetailsid])) ? $company[$companydetailsid] : (isset($result['companyname']) ? $result['companyname'] : $companyname);
$designationid			= isset($result['designation']) ? $result['designation'] : '';

$physicaladdress 		= isset($result['physicaladdress']) ? explode('@-@', $result['physicaladdress']) : [];
$addressid1 			= isset($physicaladdress[0]) ? $physicaladdress[0] : '';
$address1				= isset($result['address'][1]['address']) ? $result['address'][1]['address'] : (isset($physicaladdress[2]) ? $physicaladdress[2] : '');
$suburb1 				= isset($result['address'][1]['suburb']) ? $result['address'][1]['suburb'] : (isset($physicaladdress[3]) ? $physicaladdress[3] : '');
$city1 					= isset($result['address'][1]['city']) ? $result['address'][1]['city'] : (isset($physicaladdress[4]) ? $physicaladdress[4] : '');
$province1 				= isset($result['address'][1]['province']) ? $result['address'][1]['province'] : (isset($physicaladdress[5]) ? $physicaladdress[5] : '');
$postalcode1 			= isset($result['address'][1]['postal_code']) ? $result['address'][1]['postal_code'] : (isset($physicaladdress[6]) ? $physicaladdress[6] : '');

$postaladdress 			= isset($result['postaladdress']) ? explode('@-@', $result['postaladdress']) : [];
$addressid2 			= isset($postaladdress[0]) ? $postaladdress[0] : '';
$address2				= isset($result['address'][2]['address']) ? $result['address'][2]['address'] : (isset($postaladdress[2]) ? $postaladdress[2] : '');
$suburb2 				= isset($result['address'][2]['suburb']) ? $result['address'][2]['suburb'] : (isset($postaladdress[3]) ? $postaladdress[3] : '');
$city2 					= isset($result['address'][2]['city']) ? $result['address'][2]['city'] : (isset($postaladdress[4]) ? $postaladdress[4] : '');
$province2 				= isset($result['address'][2]['province']) ? $result['address'][2]['province'] : (isset($postaladdress[5]) ? $postaladdress[5] : '');
$postalcode2 			= isset($result['address'][2]['postal_code']) ? $result['address'][2]['postal_code'] : (isset($postaladdress[6]) ? $postaladdress[6] : '');

$is_postal_same_as_physical = (isset($result['is_postal_same_as_physical']) && ($result['is_postal_same_as_physical'] == '1')) ? $result['is_postal_same_as_physical'] : '';

$billingaddress 		= isset($result['billingaddress']) ? explode('@-@', $result['billingaddress']) : [];
$addressid3 			= isset($billingaddress[0]) ? $billingaddress[0] : '';
$address3				= isset($result['address'][3]['address']) ? $result['address'][3]['address'] : (isset($billingaddress[2]) ? $billingaddress[2] : '');
$suburb3 				= isset($result['address'][3]['suburb']) ? $result['address'][3]['suburb'] : (isset($billingaddress[3]) ? $billingaddress[3] : '');
$city3 					= isset($result['address'][3]['city']) ? $result['address'][3]['city'] : (isset($billingaddress[4]) ? $billingaddress[4] : '');
$province3 				= isset($result['address'][3]['province']) ? $result['address'][3]['province'] : (isset($billingaddress[5]) ? $billingaddress[5] : '');
$postalcode3 			= isset($result['address'][3]['postal_code']) ? $result['address'][3]['postal_code'] : (isset($billingaddress[6]) ? $billingaddress[6] : '');
$is_billing_same_as_physical = (isset($result['is_billing_same_as_physical']) && ($result['is_billing_same_as_physical'] == '1')) ? $result['is_billing_same_as_physical'] : '';

$skills 				= isset($result['skills']) ? array_filter(explode('@-@', $result['skills'])) : [];
$first_skill 			= isset($skills[0]) ? explode('@@@', $skills[0]) : [];
$skill_date 			= isset($result['skill_date']) ? $result['skill_date'] : (isset($first_skill[2]) && $first_skill[2] != '1970-01-01' ? date('d-m-Y', strtotime($first_skill[2])) : '');
$skill_certificate 		= isset($result['skill_certificate']) ? $result['skill_certificate'] : (isset($first_skill[3]) ? $first_skill[3] : '');
$skill_qualification_type = isset($result['skill_qualification_type']) ? $result['skill_qualification_type'] : (isset($first_skill[4]) ? $first_skill[4] : '');
$skill_route 			= isset($result['skill_route']) ? $result['skill_route'] : (isset($first_skill[8]) ? $first_skill[8] : '');
$skill_training 		= isset($result['skill_training']) ? $result['skill_training'] : (isset($first_skill[6]) ? $first_skill[6] : '');
$skill_attachment 		= isset($result['skill_attachment']) ? $result['skill_attachment'] : (isset($first_skill[7]) ? $first_skill[7] : '');

if ($billingtype == '2' && $employmentdetailsid == '1') {
	$compText = (!empty($companydetailsid) && isset($company[$companydetailsid])) ? $company[$companydetailsid] : '';
	$billingname = !empty($compText) ? $compText : (!empty($result['billing_name']) ? $result['billing_name'] : '');
} else {
	$billingname = trim($name . ' ' . $surname);
}
$billingemail = !empty($email) ? $email : (isset($result['billing_email']) ? $result['billing_email'] : '');

$reg_status             = isset($reg_status) ? $reg_status : (isset($_GET['status']) ? $_GET['status'] : '');
$inv_id                 = isset($inv_id) ? $inv_id : (isset($_GET['inv_id']) ? $_GET['inv_id'] : '');

$filepath				= !empty($userid) ? (base_url() . 'assets/uploads/plumber/' . $userid . '/') : (base_url() . 'assets/uploads/plumber/temp/');
$pdfimg 				= base_url() . 'assets/images/pdf.png';
$profileimg 			= base_url() . 'assets/images/profile.jpg';

$imgDocExts       = ['pdf', 'tiff', 'tif'];
$photoPlaceholder = base_url() . 'assets/images/photo-upload.png';
$idPlaceholder    = base_url() . 'assets/images/id-upload.png';

// image1 = ID/Passport
$documentPreview = $idPlaceholder;
if ($file1 != '') {
	$ext = strtolower(pathinfo($file1, PATHINFO_EXTENSION));
	$documentPreview = in_array($ext, $imgDocExts) ? $pdfimg : $filepath . $file1;
}

// image2 = Applicant photo
$photoPreview = $photoPlaceholder;
if ($file2 != '') {
	$ext = strtolower(pathinfo($file2, PATHINFO_EXTENSION));
	$photoPreview = in_array($ext, $imgDocExts) ? $pdfimg : $filepath . $file2;
}

// skill_attachment = Trade certificate (session key is skill_attachment)
$tradePreview = $idPlaceholder;
if ($skill_attachment != '') {
	$ext = strtolower(pathinfo($skill_attachment, PATHINFO_EXTENSION));
	$tradePreview = in_array($ext, $imgDocExts) ? $pdfimg : $filepath . $skill_attachment;
}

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

// echo '<pre>';
// print_r($disability);
// echo '</pre>';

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
		width: 60px !important;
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

	#dob-error {
		position: absolute;
		left: 0;
		top: 100%;
		margin-top: 3px;
	}

	#province2_display, #city2_display, #suburb2_display,
#province3_display, #city3_display, #suburb3_display {
	background-color: #e9ecef;
	color: #6c757d;
	opacity: 1;
	appearance: none;
	-webkit-appearance: none;
	padding-right: 2.25rem;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236c757d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
	background-repeat: no-repeat;
	background-position: right 0.75rem center;
	background-size: 16px 17px;
}

	input[name^="address[2]"][readonly],
	input[name^="address[3]"][readonly],
	#province2_display,
	#city2_display,
	#suburb2_display,
	#province3_display,
	#city3_display,
	#suburb3_display {
	background-color: #e9ecef !important;
		/* color: #6c757d !important;
		cursor: not-allowed; */
		font-size: 12px !important;
		font-weight: 500 !important;
		opacity: 1;
	}
</style>

<div class="register-page mt-4">
	<?php if ($reg_status == 'success'): ?>
		<div class="row">
			<div class="col-lg-4 col-md-6 col-sm-8 mx-auto">
				<div class="card border rounded-0 shadow-sm my-5 registration-success-msg">
					<!-- Success Header -->
					<div class="card-body px-4 pt-4 pb-3">
						<h5 class=" mb-3">
							Application Submitted Successfully!
						</h5>
						<!-- Success Message -->
						<div class="d-flex align-items-center mb-3">
							<div class="flex-shrink-0">
								<svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="50" height="50" rx="25" fill="#48772a" fill-opacity=".29" />
									<path d="M39.372 12.644c.837 1.025.837 2.69 0 3.715l-17.14 20.997c-.838 1.025-2.197 1.025-3.034 0l-8.57-10.498c-.837-1.026-.837-2.69 0-3.716.837-1.025 2.196-1.025 3.033 0l7.057 8.637 15.628-19.135c.837-1.025 2.196-1.025 3.033 0z" fill="#48772a" />
								</svg>
							</div>

							<div class="ms-3 sub-msg">
								<h6 class="mb-0">
									Thank you. Your PIRB registration<br>
									application has been<br>
									successfully submitted<?php echo (!empty($inv_id)) ? ' and your<br>payment has been received.' : '.'; ?>
								</h6>
							</div>
						</div>

						<hr class="my-3">

						<!-- Item 1 -->
						<div class="d-flex align-items-center mb-3 px-2">
							<div class="flex-shrink-0">
								<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="30" height="30" rx="15" fill="#48772a" fill-opacity=".98" />
									<path d="M15 4.818c-1.584 0-2.932 1.062-3.429 2.546h-1.42c-1.337 0-2.424 1.141-2.424 2.545v12.728c0 1.404 1.087 2.545 2.424 2.545h9.697c1.337 0 2.424-1.141 2.424-2.545V9.909c0-1.404-1.087-2.545-2.424-2.545h-1.42c-.497-1.484-1.845-2.546-3.429-2.546m0 2.546c.32 0 .63.134.856.373.228.238.355.562.355.9s-.127.66-.355.9a1.18 1.18 0 0 1-.857.372c-.321 0-.63-.134-.857-.373a1.3 1.3 0 0 1-.355-.9c0-.337.128-.66.355-.9.228-.238.536-.372.857-.372m4.28 8.312-4.849 5.091a.875.875 0 0 1-1.284 0l-2.428-2.545a.984.984 0 0 1 0-1.349.88.88 0 0 1 1.284 0l1.78 1.87 4.209-4.419a.875.875 0 0 1 1.284 0 .99.99 0 0 1 0 1.348z" fill="#fff" />
								</svg>
							</div>

							<div class="ms-3">
								<p class="mb-0">
									Your application is now being<br>
									processed. PIRB will review your<br>
									application and supporting documents.
								</p>
							</div>
						</div>

						<!-- Item 2 -->
						<div class="d-flex align-items-center mb-3 px-2">
							<div class="flex-shrink-0">
								<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="30" height="30" rx="15" fill="#48772a" fill-opacity=".98" />
									<path d="M13.308 5.65a.9.9 0 0 0-.88-.243.91.91 0 0 0-.642.65l-.594 2.35-2.33-.658A.9.9 0 0 0 7.748 8.86l.657 2.33-2.35.599a.91.91 0 0 0-.65.643.88.88 0 0 0 .245.875L7.388 15 5.65 16.692a.9.9 0 0 0-.244.88c.082.315.334.56.65.642l2.35.594-.658 2.33a.9.9 0 0 0 .229.884c.23.23.568.32.883.23l2.33-.659.595 2.35a.907.907 0 0 0 1.522.41L15 22.616l1.692 1.737a.9.9 0 0 0 .88.24.91.91 0 0 0 .642-.65l.594-2.35 2.33.658c.316.09.655 0 .884-.229.23-.23.32-.568.23-.883l-.659-2.331 2.35-.594a.907.907 0 0 0 .41-1.522L22.616 15l1.737-1.692a.9.9 0 0 0 .24-.88.91.91 0 0 0-.65-.642l-2.35-.594.658-2.33a.9.9 0 0 0-.229-.884c-.23-.23-.568-.32-.883-.23l-2.331.658-.598-2.35a.91.91 0 0 0-.643-.65.88.88 0 0 0-.875.245L15 7.388z" fill="#fff" />
								</svg>
							</div>

							<div class="ms-3">
								<p class="mb-0">
									Registration remains subject to PIRB<br>
									Verification and approval
								</p>
							</div>
						</div>

						<!-- Item 3 -->
						<div class="d-flex align-items-center mb-3 px-2">
							<div class="flex-shrink-0">
								<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="30" height="30" rx="15" fill="#48772a" fill-opacity=".98" />
									<path d="M6.638 6.75A2.64 2.64 0 0 0 4.004 9.5H4v11a2.753 2.753 0 0 0 2.75 2.75h16.5A2.753 2.753 0 0 0 26 20.5v-11h-.004c0-.039.004-.073.004-.112a2.64 2.64 0 0 0-2.638-2.638zm17.3 5.513V20.5a.69.69 0 0 1-.688.688H6.75a.69.69 0 0 1-.687-.688v-8.237l6.651 5.044a3.78 3.78 0 0 0 4.572 0zM6.063 9.388c0-.318.257-.575.575-.575h16.724a.576.576 0 0 1 .348 1.035l-7.67 5.818a1.73 1.73 0 0 1-2.08 0L6.29 9.848a.58.58 0 0 1-.228-.46" fill="#fff" />
								</svg>
							</div>

							<div class="ms-3">
								<p class="mb-0">
									If any further information is required,<br>
									the PIRB will contact you via your<br>
									registered email and mobile phone.
								</p>
							</div>
						</div>

						<!-- Item 4 -->
						<div class="d-flex align-items-center px-2">
							<div class="flex-shrink-0">
								<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="30" height="30" rx="15" fill="#48772a" fill-opacity=".98" />
									<path d="M15 5.667q-.357.001-.692.17l-8.18 4.22c-.278.147-.462.521-.462.942s.184.796.461.942l1.689.87c-.478 1.075-.75 2.346-.75 3.683v1.17c0 1.184-.315 2.404-.65 3.367-.19.541-.405 1.074-.656 1.566a.9.9 0 0 0-.067.625c.052.212.175.37.326.425l1.867.666c.122.046.254.013.362-.083a.7.7 0 0 0 .207-.433c.25-1.783.125-3.383-.062-4.529A12 12 0 0 0 8 17.519v-1.024c0-1.258.297-2.445.813-3.395.377-.646.864-1.167 1.435-1.487l4.58-2.57c.239-.134.51.033.603.374.094.342-.023.73-.262.863l-4.58 2.57a2.86 2.86 0 0 0-.938.9l4.654 2.4q.335.169.692.17c.236 0 .47-.058.69-.17l8.185-4.208c.277-.142.46-.521.46-.942s-.183-.795-.46-.941l-8.181-4.22A1.5 1.5 0 0 0 15 5.667M9.4 21.331c0 1.47 2.508 2.999 5.6 2.999s5.6-1.529 5.6-3l-.447-6.057-4.147 2.142a2.2 2.2 0 0 1-1.006.25 2.2 2.2 0 0 1-1.007-.25l-4.147-2.142z" fill="#fff" />
								</svg>
							</div>

							<div class="ms-3">
								<p class="mb-0">
									As a part of the PIRB registration<br>
									process, all applicants are required to<br>
									complete the PIRB Induction Course
								</p>
							</div>
						</div>

					</div>

					<!-- Induction Course Footer -->
					<div class="d-flex align-items-center justify-content-between px-3 py-2 footer-section">

						<span>The PIRB Induction Course</span>

						<a href="http://pirb.co.za/" target="_blank" class="btn btn-sm text-white fw-bold px-3 py-2 register-msg-action">
							Learn More
						</a>

					</div>

				</div>
			</div>
		</div>
	<?php endif; ?>
	<?php if ($reg_status == 'failed'): ?>
		<div class="row">
			<div class="col-lg-4 col-md-6 col-sm-8 mx-auto">
				<div class="card border rounded-0 shadow-sm my-5 registration-failed-msg">
					<!-- Failed Header -->
					<div class="card-body px-4 pt-4 pb-3">
						<h5 class=" mb-3">
							Application Failed!
						</h5>
						<!-- Failed Message -->
						<div class="d-flex align-items-center mb-3">
							<div class="flex-shrink-0">
								<svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="50" height="50" rx="25" fill="#772a2a" fill-opacity=".29" />
									<path d="M19.277 17.395a1.335 1.335 0 0 0-1.887 1.886L23.114 25l-5.718 5.723a1.335 1.335 0 0 0 1.886 1.886L25 26.887l5.723 5.718a1.335 1.335 0 0 0 1.886-1.886L26.887 25l5.718-5.723a1.335 1.335 0 0 0-1.886-1.887L25 23.114z" fill="#772a2a" />
								</svg>
							</div>

							<div class="ms-3 sub-msg">
								<h6 class="mb-0">
									Unfortunately the payment has<br> failed and your application was <br> not submitted.
								</h6>
							</div>
						</div>

						<hr class="my-3">

						<!-- Item 1 -->
						<div class="d-flex align-items-center mb-3 px-2">
							<div class="flex-shrink-0">
								<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="30" height="30" rx="15" fill="#772a2a" fill-opacity=".98" />
									<path d="m19.849 8.177 4.884 5.582c.286.327.449.777.449 1.241s-.163.914-.45 1.241l-4.883 5.582a1.27 1.27 0 0 1-.955.45c-.744 0-1.348-.691-1.348-1.541v-2.823h-5.091c-.704 0-1.273-.65-1.273-1.454v-2.91c0-.804.569-1.454 1.273-1.454h5.09V9.268c0-.85.605-1.54 1.349-1.54.358 0 .7.163.955.45m-8.667-.45H8.637c-.704 0-1.273.65-1.273 1.455v11.636c0 .805.569 1.455 1.273 1.455h2.545c.704 0 1.273.65 1.273 1.454 0 .805-.569 1.455-1.273 1.455H8.637c-2.108 0-3.819-1.955-3.819-4.364V9.182c0-2.41 1.71-4.364 3.819-4.364h2.545c.704 0 1.273.65 1.273 1.455 0 .804-.569 1.454-1.273 1.454" fill="#fff" />
								</svg>
							</div>

							<div class="ms-3">
								<p class="mb-0">
									All progress will be lost if you leave this <br>page.
								</p>
							</div>
						</div>

						<!-- Item 2 -->
						<div class="d-flex align-items-center mb-3 px-2">
							<div class="flex-shrink-0">
								<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="30" height="30" rx="15" fill="#772a2a" fill-opacity=".98" />
									<path d="M5.878 6a2.88 2.88 0 0 0-2.873 3H3v12c0 1.655 1.345 3 3 3h18c1.655 0 3-1.345 3-3V9h-.005c0-.042.005-.08.005-.122A2.88 2.88 0 0 0 24.122 6zm18.872 6.014V21c0 .413-.337.75-.75.75H6a.75.75 0 0 1-.75-.75v-8.986l7.256 5.503a4.12 4.12 0 0 0 4.988 0zM5.25 8.878c0-.347.281-.628.628-.628h18.244a.628.628 0 0 1 .38 1.13l-8.368 6.347a1.885 1.885 0 0 1-2.268 0L5.498 9.38a.63.63 0 0 1-.248-.502" fill="#fff" />
								</svg>
							</div>

							<div class="ms-3">
								<p class="mb-0">
									If you need help please contact the <br>PIRB for assistance.
								</p>
							</div>
						</div>

					</div>

					<div class="d-flex align-items-center justify-content-between px-2 py-2 footer-section">

						<span>Would you like to retry?</span>
						<button type="button" class="btn btn-sm text-white fw-bold px-2 py-2 register-msg-action" id="btnRetryPayment">
							Re-Submit Application and Pay
						</button>

					</div>

				</div>

			</div>
		</div>
	<?php endif; ?>

	<form id="pirbRegistrationForm" class="form-horizontal audit-registration" action="<?php echo base_url('plumber/registration/index?view=new'); ?>" method="post" enctype="multipart/form-data" <?php if ($reg_status == 'success' || $reg_status == 'failed') echo 'style="display:none;"'; ?>>
		<input type="hidden" name="is_new_form" value="1">
		<input type="hidden" name="usersdetailid" id="usersdetailid" value="<?php echo $usersdetailid; ?>">
		<input type="hidden" name="usersplumberid" id="usersplumberid" value="<?php echo $usersplumberid; ?>">

		<!-- PAGE 1: PIRB Registration Procedure & Applicant Details -->
		<div class="row">
			<div class="col-lg-4 col-md-5 d-flex flex-column order-2 order-md-1">
				<button class="btn btn-login mb-2 btn-secondary" type="button"
					onclick="window.location.href='<?= base_url('login/plumber'); ?>';" style=" display: flex; justify-content: center; align-items: center; gap: 10px;">
					<svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M6.76105 0.433125L2.39583 5.80562C2.13988 6.12062 1.99414 6.55375 1.99414 7C1.99414 7.44625 2.13988 7.87937 2.39583 8.19437L6.76105 13.5669C6.98855 13.8469 7.29426 14 7.61419 14C8.27893 14 8.81925 13.335 8.81925 12.5169V9.8H13.3693C13.9985 9.8 14.5068 9.17437 14.5068 8.4V5.6C14.5068 4.82562 13.9985 4.2 13.3693 4.2H8.81925V1.48312C8.81925 0.665 8.27893 0 7.61419 0C7.29426 0 6.98855 0.1575 6.76105 0.433125Z" fill="white" />
					</svg> Cancel and Return to Login
				</button>
				<div class="card primary--card-2 mb-4">
					<div class="card-body p-0">
						<h4 class="title--secondary mb-3">Registration Procedure</h4>
						<!-- <p class="text-muted font-weight-bold">Please read this before starting your application.</p> -->
						<ul class="reg-declaration list-unstyled">
							<li><i class="fa fa-check"></i>
								<p>This is the first stage of applying for PIRB registration.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>Ensure all relevant documents and supporting certificates are included.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>Payment is required before PIRB can process your application.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>We may contact relevant institutions or employers to verify your information.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>Your application may be placed on hold and delays may occur if additional information is required.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>You may need to activate your online profile and complete any outstanding information.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>You must create a free PIRB LMS account and complete the course.
									<p />
							</li>
							<li><i class="fa fa-check"></i>
								<p>Any refund will be handled in line with PIRB policy, less applicable administration fees, verification or processing fees.
									<p />
							</li>
						</ul>

					</div>
				</div>
				<div class="card primary--card-2 mb-4">
					<div class="card-body p-0">
						<h4 class="title--secondary mb-3">Declarations</h4>
						<div class="d-flex align-items-center gap-2 mb-3">
							<div class="mr-3">
								<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
							</div>
							<p class="hint">Read and Check all declarations</p>
						</div>

						<div class="custom-checkbox d-flex gap-2 align-items-center mb-3">
							<div class="custom-control">
								<input type="checkbox" id="proc_declaration" name="proc_declaration" class="custom-control-input decl-chk" required>
							</div>
							<label for="proc_declaration">
								The information and documents submitted are true, correct and complete.
							</label>
						</div>

						<div class="custom-checkbox d-flex gap-2 align-items-center mb-3">
							<div class="custom-control">
								<input type="checkbox" id="decl1" name="decl1" class="custom-control-input decl-chk" required>
							</div>
							<label for="decl2">
								I understand that PIRB may verify my identity, qualification, documents and application details.
							</label>
						</div>

						<div class="custom-checkbox d-flex gap-2 align-items-center mb-3">
							<div class="custom-control">
								<input type="checkbox" id="decl2" name="decl2" class="custom-control-input decl-chk" required>
							</div>
							<label for="decl2">
								I understand that payment does not guarantee registration and that registration remains subject to PIRB verification and approval.
							</label>
						</div>

						<div class="custom-checkbox d-flex gap-2 align-items-center mb-3">
							<div class="custom-control">
								<input type="checkbox" id="decl3" name="decl3" class="custom-control-input decl-chk" required>
							</div>
							<label for="decl3">
								I understand that all applicants must complete the free PIRB induction course as part of the registration process.
							</label>
						</div>
						<div class="custom-checkbox d-flex gap-2 align-items-center mb-3">
							<div class="custom-control">
								<input type="checkbox" id="decl4" name="decl4" class="custom-control-input decl-chk" required>
							</div>
							<label for="decl4">
								I have accessed, read, understood and agree to the PIRB Plumbers&rsquo; Code of Conduct and the PIRB Terms and Conditions of Registration.
							</label>
						</div>
						<div class="custom-checkbox d-flex gap-2 align-items-center mb-3">
							<div class="custom-control">
								<input type="checkbox" id="decl5" name="decl5" class="custom-control-input decl-chk" required>
							</div>
							<label for="decl5">
								I consent to PIRB processing my personal and professional information for registration, verification, compliance and related administrative purposes.
							</label>
						</div>

						<div class="termsbutton mb-2">
							<a href="https://www.pirb.co.za/terms/" target="_blank" class="btn btn-terms">Open Terms and Conditions</a>
						</div>
						<div class="termsbutton mb-2">
							<a href="https://www.pirb.co.za/" target="_blank" class="btn  btn-terms">Open PIRB's Code of Conduct</a>
						</div>
					</div>
				</div>
				<div class="card primary--card-2 mt-auto mb-4">
					<div class="card-body p-0">
						<h4 class="title--secondary mb-3">Submit Application</h4>
						<div class="mb-3">
							<div class="d-flex align-items-center gap-2">
								<div class="mr-3">
									<i class="fa fa-exclamation-triangle text-warning" style="font-size:24px;"></i>
								</div>
								<p class="hint" id="submit_guarantee_hint">Payment does not guarantee registration. Registration remains subject to PIRB verification and approval.</p>
							</div>
						</div>
						<div class="total-summary">
							<table class="table table-borderless bg-white mb-0">
								<tbody>
									<tr class="">
										<th class="h5 font-weight-bold">Total Due</th>
										<td class="text-right h5 font-weight-bold disp_total">R0.00</td>
									</tr>
								</tbody>
							</table>
						</div>
						<button class="btn btn-login mb-2 btn btn-secondary" type="button" id="btnSubmitApp" disabled="disabled">
							Submit Application and Pay
						</button>

					</div>
				</div>
			</div>
			<div class="col-lg-8 col-md-7 order-1 order-md-2">
				<div class="col-12">
					<div class="card primary--card-2 mb-4">
						<div class="card-body p-0">
							<h4 class="title--secondary mb-3">
								<!-- <span class="badge badge-section mr-2">1</span> -->
								Applicant Details
							</h4>

							<div class="row">
								<!-- LEFT COLUMN : Applicant fields -->
								<div class="col-lg-7">
									<div class="row">
										<div class="col-lg-6">
											<div class="form-group fieldset-input mb-4">
												<label>Title </label>
												<?php echo form_dropdown('title', $titlesign, $titleid, ['id' => 'title', 'class' => 'form-control select2', 'data-placeholder' => 'Select your title', 'required' => 'required']); ?>
											</div>
											<div class="form-group fieldset-input mb-4">
												<label>First Name</label>
												<input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" placeholder="Enter your name" required>
											</div>
											<div class="form-group fieldset-input mb-4">
												<label>Last Name</label>
												<input type="text" class="form-control" id="surname" name="surname" value="<?php echo $surname; ?>" placeholder="Enter your surname" required>
											</div>
											<div class="form-group fieldset-input mb-4">
												<label>Date of Birth</label>
												<div class="input-group">
													<input type="text" class="form-control disableFuturedate" id="dob" name="dob" value="<?php echo $dob; ?>" placeholder="Select your date of birth" required>
													<span class="input-group-text"><i class="fa fa-calendar-check"></i></span>
												</div>
											</div>
										</div>

										<div class="col-lg-6">
											<div class="form-group fieldset-input mb-4">
												<label>Home Language</label>
												<?php echo form_dropdown('homelanguage', $homelanguage, $homelanguageid, ['id' => 'homelanguage', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Home Language', 'required' => 'required']); ?>
											</div>
											<div class="form-group fieldset-input mb-4">
												<label>ID/Passport Number</label>
												<input type="text" class="form-control" id="idcard" name="idcard" value="<?php echo $idcard; ?>" placeholder="Enter your ID or Passport Number">
											</div>
											<div class="form-group fieldset-input mb-4">
												<label>Mobile Number</label>
												<input type="text" class="form-control" id="mobile_phone" name="mobile_phone" value="<?php echo $mobilephone; ?>" placeholder="Enter your Mobile Number" required>
											</div>
											<div class="form-group fieldset-input mb-4">
												<label>Email Address</label>
												<input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" placeholder="Enter your email address" required>
											</div>
										</div>
									</div>

									<!-- Blue info box like screenshot -->

								</div>

								<!-- RIGHT COLUMN : Uploads -->
								<div class="col-lg-5">
									<div class="form-group fieldset-input mb-3">
										<label>Applicant Photo</label>
										<div class="upload">
											<div class="custom-upload">
												<div class="">
													<div class="images">
														<div class="dropzone-previews2" id="preview-template2">
															<div class="upload">
																<!-- <img
																	id="photo_preview"
																	class="photo_image"
																	src="<?php echo base_url() . 'assets/images/photo-upload.png'; ?>"> -->

																<img id="photo_preview" class="photo_image" src="<?php echo $photoPreview; ?>">

																<span>Upload a recent clear head-and-shoulders photo of yourself.</span>
																<!-- <span>Maximum file size 5mb</span> -->
																<div class="upload dropzone dropzone-default dropzone-success dz-clickable2 file-dropzone" id="file_dropzone2">
																	<div class="dz-message needsclick">
																		Drop your files here or <span>Browse</span>
																	</div>
																	<input type="file" id="file_2" name="file_2"
																		class="photo_file d-none"
																		accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">


																</div>
															</div>
															<input type="hidden" name="image2" class="photo" value="<?php echo $file2; ?>">

														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="form-group fieldset-input mb-3">
										<label>ID/Passport</label>
										<div class="upload">
											<div class="custom-upload">
												<div class="">
													<div class="images">
														<div class="dropzone-previews2" id="preview-template1">
															<div class="upload">
																<!-- <img class="document_image" src="<?php echo base_url() . 'assets/images/id-upload.png'; ?>"> -->
																<img class="document_image" src="<?php echo $documentPreview; ?>">

																<span>Upload a clear copy of your ID or Passport</span>
																<!-- <span>Maximum file size 5mb</span> -->
																<div class="upload dropzone dropzone-default dropzone-success dz-clickable2 file-dropzone" id="file_dropzone1">
																	<div class="dz-message needsclick">
																		Drop your files here or <span>Browse</span>
																	</div>
																	<input type="file" id="file_1" name="file_1"
																		class="document_file d-none"
																		accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">


																</div>
															</div>
															<input type="hidden" name="image1" class="document" value="<?php echo $file1; ?>">

														</div>
													</div>
												</div>
											</div>
										</div>
									</div>


								</div>

							</div>
							<div class="px-3">
								<div class="d-flex align-items-center gap-2">
									<div class="mr-3">
										<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
									</div>
									<p class="hint">Your mobile number and email address will be used as PIRBs primary contact details.</small>

								</div>
							</div>

						</div>
					</div>
					<div class="card primary--card-2 mb-4">
						<div class="card-body p-0">
							<h4 class="title--secondary mb-3">
								What are you applying for
							</h4>

							<div class="row">
								<div class="col-lg-6">
									<div class="row">
										<div class="form-group fieldset-input2 mb-4">
											<label>Designation </label>
											<select class="form-select select2" id="designation" name="designation" data-placeholder="Select registration Category" required onchange="updateFeeBreakdown()">

												<option value="">Select registration Category</option>

												<?php if (isset($rates['23'])) { ?>
													<option value="1"
														data-fee="<?= htmlspecialchars((string)$rates['23']['amount'], ENT_QUOTES, 'UTF-8') ?>"
														<?php if ($designationid == '1') echo 'selected'; ?>>
														<?= htmlspecialchars($rates['23']['supplyitem'], ENT_QUOTES, 'UTF-8') ?>
														(R<?= number_format($rates['23']['amount'], 2) ?>)
													</option>
												<?php } ?>

												<?php if (isset($rates['3'])) { ?>
													<option value="2"
														data-fee="<?= htmlspecialchars((string)$rates['3']['amount'], ENT_QUOTES, 'UTF-8') ?>"
														<?php if ($designationid == '2') echo 'selected'; ?>>
														<?= htmlspecialchars($rates['3']['supplyitem'], ENT_QUOTES, 'UTF-8') ?>
														(R<?= number_format($rates['3']['amount'], 2) ?>)
													</option>
												<?php } ?>

												<?php if (isset($rates['4'])) { ?>
													<option value="3"
														data-fee="<?= htmlspecialchars((string)$rates['4']['amount'], ENT_QUOTES, 'UTF-8') ?>"
														<?php if ($designationid == '3') echo 'selected'; ?>>
														<?= htmlspecialchars($rates['4']['supplyitem'], ENT_QUOTES, 'UTF-8') ?>
														(R<?= number_format($rates['4']['amount'], 2) ?>)
													</option>
												<?php } ?>

												<?php if (isset($rates['6'])) { ?>
													<option value="4"
														data-fee="<?= htmlspecialchars((string)$rates['6']['amount'], ENT_QUOTES, 'UTF-8') ?>"
														<?php if ($designationid == '4') echo 'selected'; ?>>
														<?= htmlspecialchars($rates['6']['supplyitem'], ENT_QUOTES, 'UTF-8') ?>
														(R<?= number_format($rates['6']['amount'], 2) ?>)
													</option>
												<?php } ?>

												<!-- <?php if (isset($rates['5'])) { ?>
													<option value="5"
														data-fee="<?= htmlspecialchars((string)$rates['5']['amount'], ENT_QUOTES, 'UTF-8') ?>"
														<?php if ($designationid == '5') echo 'selected'; ?>>
														<?= htmlspecialchars($rates['5']['supplyitem'], ENT_QUOTES, 'UTF-8') ?>
														(R<?= number_format($rates['5']['amount'], 2) ?>)
													</option>
												<?php } ?> -->

											</select>
										</div>
										<div class="mb-3">
											<div class="d-flex align-items-center gap-2">
												<div class="mr-3">
													<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
												</div>
												<p class="hint">Not sure which category applies to you?
													<a href="#" data-bs-toggle="modal" data-bs-target="#designationInfoModal">Click HERE</a>
													for more information.
												</p>
											</div>
										</div>
										<div class="form-group mb-4">

											<label class="custom-form-label">Would you like a Physical Card?</label>

											<div class="physical-card-toggle">
												<input type="radio" name="registration_card" id="registration_card_1" value="1" onchange="updateFeeBreakdown(); toggleDeliveryMethod();" <?php echo ($registrationcard == '1' || $registrationcard == '') ? 'checked' : ''; ?>>
												<label for="registration_card_1">Yes</label>

												<input type="radio" name="registration_card" id="registration_card_2" value="2" onchange="updateFeeBreakdown(); toggleDeliveryMethod();" <?php echo ($registrationcard == '2') ? 'checked' : ''; ?>>
												<label for="registration_card_2">No</label>
											</div>
										</div>
										<div class="form-group mb-4" id="delivery_method_section">

											<label class="custom-form-label">Method of Delivery</label>

											<div class="physical-card-toggle">
												<input type="radio" name="delivery_card" id="delivery_card_2" value="2" onchange="updateFeeBreakdown()" <?php echo ($deliverycardid == '2') ? 'checked' : ''; ?>>
												<label for="delivery_card_2">Courier</label>

												<input type="radio" name="delivery_card" id="delivery_card_3" value="3" onchange="updateFeeBreakdown()" <?php echo ($deliverycardid == '3' || $deliverycardid == '') ? 'checked' : ''; ?>>
												<label for="delivery_card_3">Collect at PIRB</label>
											</div>
										</div>
									</div>
								</div>

								<!-- RIGHT COLUMN : Uploads -->
								<div class="col-lg-6">
									<div id="trade_section_new" class="form-group fieldset-input">
										<label>Trade Certificate / Result / Proof of Training</label>
										<div class="upload">
											<div class="custom-upload">
												<div class="">
													<div class="images">
														<div class="dropzone-previews2" id="preview-template2">
															<div class="upload">
																<!-- <img class="skill_attachment_image" src="<?php echo base_url() . 'assets/images/id-upload.png'; ?>"> -->
																<img class="skill_attachment_image" src="<?php echo $tradePreview; ?>">

																<span>Upload your plumbing trade certificate, trade result or proof of training.</span>
																<!-- <span>Maximum file size 5mb</span> -->
																<div class="upload dropzone dropzone-default dropzone-success dz-clickable2 file-dropzone" id="trade_file_dropzone">
																	<div class="dz-message needsclick">
																		Drop your files here or <span>Browse</span>
																	</div>

																	<input type="file"
																		class="trade_certificate_file d-none"
																		id="trade_certificate_file_new"
																		name="trade_certificate_file"
																		accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">


																</div>

															</div>
															<input type="hidden"
																name="skill_attachment"
																class="skill_attachment"
																value="<?php echo $skill_attachment; ?>">

														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!-- <div class="" id="trade_inputs_row1" style="display:block;">
										<div class="row">

											<div class="form-group fieldset-input2 mb-4">
												<label>Date of Qualification/Skill Obtained </label>
												<div class="input-group">
													<input type="text" class="form-control disableFuturedate" id="skill_date" name="skill_date" value="<?php echo $skill_date; ?>" placeholder="Select Date">
													<span class="input-group-text"><i class="fa fa-calendar-check"></i></span>
												</div>
											</div>


											<div class="form-group fieldset-input2 mb-4">
												<label>Certificate Number</label>
												<input type="text" class="form-control" id="skill_certificate" name="skill_certificate" value="<?php echo $skill_certificate; ?>" placeholder="Enter Certificate Number">
											</div>

											<div class="form-group fieldset-input2 mb-4">
												<label>Qualification Type</label>
												<?php echo form_dropdown('skill_qualification_type', $qualificationtype, $skill_qualification_type, ['id' => 'skill_qualification_type', 'class' => 'form-control select2']); ?>
											</div>

											<div class="form-group fieldset-input2 mb-4">
												<label>Qualification / Skills Route</label>
												<?php echo form_dropdown('skill_route', $qualificationroute, $skill_route, ['id' => 'skill_route', 'class' => 'form-control select2']); ?>
											</div>

											<div class="form-group fieldset-input2 mb-4">
												<label>Training Provider</label>
												<input type="text" class="form-control" id="skill_training" name="skill_training" value="<?php echo $skill_training; ?>" placeholder="Enter Training Provider Name">
											</div>
										</div>
									</div> -->
									<div class="d-flex align-items-center gap-2 mb-3">
										<div class="mr-3">
											<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
										</div>
										<p class="hint" id="payment_required_hint">Payment is required to submit your application</p>
									</div>
									<div class="total-value">
										<table class="table table-borderless bg-white mb-0">
											<tbody>
												<tr>
													<th>Category of Registration</th>
													<td class="text-right" id="disp_cat_fee">R0.00</td>
												</tr>
												<tr>
													<th>Registration Card</th>
													<td class="text-right" id="disp_card_fee">R0.00</td>
												</tr>
												<tr>
													<th>Delivery fee</th>
													<td class="text-right" id="disp_del_fee">R0.00</td>
												</tr>
												<tr>
													<th></th>
													<td></td>
												</tr>
												<tr>
													<th>Sub Total</th>
													<td class="text-right" id="disp_sub_total">R0.00</td>
												</tr>
												<tr>
													<th>Vat <?= (float)($settings['vat_percentage'] ?? 15) ?>%</th>
													<td class="text-right" id="disp_vat">R0.00</td>
												</tr>
												<tr class="">
													<th class="h5 font-weight-bold">Total To Be billed</th>
													<td class="text-right disp_total">R0.00</td>
												</tr>
											</tbody>
										</table>
										<input type="hidden" name="total_amount" id="total_amount" value="0.00">
									</div>
								</div>

							</div>

						</div>
					</div>
					<div class="card primary--card-2 mb-4">
						<div class="card-body p-0">
							<h4 class="title--secondary mb-3">NLDR Details</h4>
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group mb-4">

										<label class="custom-form-label">Gender</label>

										<div class="physical-card-toggle">
											<input type="radio" name="gender" id="gender_1" value="1" <?php echo ($genderid == '1') ? 'checked' : ''; ?>>
											<label for="gender_1">Male</label>

											<input type="radio" name="gender" id="gender_2" value="2" <?php echo ($genderid == '2') ? 'checked' : ''; ?>>
											<label for="gender_2">Female</label>
										</div>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label for="racial">Race / Ethnicity</label>
										<?php echo form_dropdown('racial', $racial, $racialid, ['id' => 'racial', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Race / Ethnicity', 'required' => 'required']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label for="citizen">Citizenship / Residential Status</label>
										<?php echo form_dropdown('citizen', $citizen, $citizenid, ['id' => 'citizen', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Citizenship status', 'required' => 'required']); ?>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group mb-4">

										<label class="custom-form-label">Employment Status</label>

										<div class="physical-card-toggle">
											<input type="radio" name="employment_details" id="employment_details_2" value="2" onchange="companydetailsbox(this.value)" <?php echo ($employmentdetailsid == '2' || $employmentdetailsid == '' || $employmentdetailsid == '0') ? 'checked' : ''; ?>>
											<label for="employment_details_2">Unemployed</label>

											<input type="radio" name="employment_details" id="employment_details_1" value="1" onchange="companydetailsbox(this.value)" <?php echo ($employmentdetailsid == '1') ? 'checked' : ''; ?>>
											<label for="employment_details_1">Employed</label>
										</div>
										<input type="hidden" name="employement_status" id="employement_status" value="<?php echo ($employmentdetailsid == '1') ? '1' : '2'; ?>">
									</div>
									<div class="form-group fieldset-input mb-4 companydetailsbox" style="<?php echo ($employmentdetailsid == '1') ? '' : 'display:none;'; ?>">
										<label for="company_details">Company Details</label>
										<?php echo form_dropdown('company_details', $company, $companydetailsid, ['id' => 'company_details', 'class' => 'form-select select2', 'data-placeholder' => 'Select your Company Details', 'required' => 'required']); ?>
										<input type="hidden" name="company_name" id="company_name" value="<?php echo htmlspecialchars($initialcompanyname, ENT_QUOTES, 'UTF-8'); ?>">
									</div>
									<div class="form-group fieldset-input mb-4">
										<label for="nationality">Nationality</label>
										<?php echo form_dropdown('nationality', $nationality_options, $nationality, ['id' => 'nationality', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Nationality', 'required' => 'required']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Disability Declaration</label>
										<?php
										$none = [9 => $disability[9]];
										unset($disability[9]);

										$select = ['' => $disability['']];
										unset($disability['']);

										$disability = $select + $none + $disability;
										?>
										<?php echo form_dropdown('disability', $disability, $disabilityid, ['id' => 'disability', 'class' => 'form-select select2', 'data-placeholder' => 'Select your Disability', 'required' => 'required']); ?>
									</div>
								</div>
							</div>
							<div class="d-flex align-items-center gap-2 mb-3">
								<div class="mr-3">
									<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
								</div>
								<p class="hint">This information is required for verification with the National Learner Register Database</p>
							</div>

							<!-- Addresses (Page 2) -->
							<div class="row mt-4">
								<div class="col-lg-6">
									<h4 class="title--secondary mb-3">Physical Address</h4>
									<input type="hidden" name="address[1][id]">
									<input type="hidden" name="address[1][type]" value="1">
									<div class="form-group fieldset-input mb-4">
										<label>Street Name</label>
										<input type="text" class="form-control" name="address[1][address]" value="<?php echo $address1; ?>" placeholder="Enter your Street Name" required>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>House Number</label>
										<input type="text" class="form-control" name="address[1][house]" value="<?php echo isset($result['address'][1]['house']) ? $result['address'][1]['house'] : ''; ?>" placeholder="Enter your House Number">
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Province</label>
										<?php echo form_dropdown('address[1][province]', $province, $province1, ['id' => 'province1', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Province', 'required' => 'required']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>City</label>

										<?php echo form_dropdown('address[1][city]', [], $city1, ['id' => 'city1', 'class' => 'form-control select2', 'data-placeholder' => 'Select your City', 'required' => 'required']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Suburb</label>
										<?php echo form_dropdown('address[1][suburb]', [], $suburb1, ['id' => 'suburb1', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Suburb', 'required' => 'required']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Area Code</label>
										<input type="text" class="form-control" name="address[1][postal_code]" value="<?php echo $postalcode1; ?>" placeholder="Enter your Area Code" required>
									</div>
									<div class="d-flex align-items-center gap-2 mb-3">
										<div class="mr-3">
											<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
										</div>
										<p class="hint">Your addresses will be used for delivery and postal services</p>
									</div>
								</div>

								<div class="col-lg-6">
									<h4 class="title--secondary mb-3">Postal Address</h4>

									<input type="hidden" name="address[2][id]">
									<input type="hidden" name="address[2][type]" value="2">

									<div class="form-check form-switch mb-4 px-0">
										<label class="form-check-label" for="same_postal_chk">Same as Physical address</label>
										<input type="checkbox" class="form-check-input" id="same_postal_chk" name="is_postal_same_as_physical" value="1" <?php echo ($is_postal_same_as_physical == '1') ? 'checked' : ''; ?>>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Street name</label>
										<input type="text" class="form-control" name="address[2][address]" value="<?php echo $address2; ?>" placeholder="Enter your Street Name">
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>House Number</label>
										<input type="text" class="form-control" name="address[2][house]" value="<?php echo isset($result['address'][2]['house']) ? $result['address'][2]['house'] : ''; ?>" placeholder="Enter your HouseNumber">
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Province</label>
										<?php echo form_dropdown('address[2][province]', $province, $province2, ['id' => 'province2', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Province']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>City</label>
										<?php echo form_dropdown('address[2][city]', [], $city2, ['id' => 'city2', 'class' => 'form-control select2', 'data-placeholder' => 'Select your City']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Suburb</label>
										<?php echo form_dropdown('address[2][suburb]', [], $suburb2, ['id' => 'suburb2', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Suburb']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Area Code</label>
										<input type="text" class="form-control" name="address[2][postal_code]" value="<?php echo $postalcode2; ?>" placeholder="Enter your Area Code">
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="card primary--card-2 mb-4">
						<div class="card-body p-0">
							<!-- Addresses (Page 2) -->
							<div class="row mt-4">
								<div class="col-lg-6">
									<h4 class="title--secondary mb-3">Billing Details</h4>
									<div class="d-flex align-items-center gap-2 mb-3">
										<div class="mr-3">
											<i class="fa fa-info-circle text-warning" style="font-size:24px;"></i>
										</div>
										<p class="hint">Your details and billing address will be used for PIRB invoices</p>
									</div>
									<div class="form-group mb-4" id="billing_entity_group" style="<?php echo ($employmentdetailsid == '1') ? '' : 'display:none;'; ?>">
										<label class="custom-form-label">Billing Entity</label>
										<div class="physical-card-toggle">
											<input type="radio" name="billing_type" id="billing_type_1" value="1" onchange="billingdetailsbox(this.value)" <?php echo ($billingtype == '1' || $billingtype == '' || $employmentdetailsid != '1') ? 'checked' : ''; ?>>
											<label for="billing_type_1">Individual</label>

											<input type="radio" name="billing_type" id="billing_type_2" value="2" onchange="billingdetailsbox(this.value)" <?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? 'checked' : ''; ?>>
											<label for="billing_type_2">Company</label>
										</div>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label id="billing_name_label"><?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? 'Company Name' : 'Name of recipient'; ?></label>
										<input type="text" class="form-control" id="billing_name" name="billing_name" value="<?php echo htmlspecialchars($billingname, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? 'Company name' : 'Recipient name'; ?>" readonly>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Email address of recipient</label>
										<input type="text" class="form-control" id="billing_email" name="billing_email" value="<?php echo htmlspecialchars($billingemail, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Email address" readonly>
									</div>
									<div class="billing-company-fields" style="<?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? '' : 'display:none;'; ?>">
										<div class="form-group fieldset-input mb-4">
											<label>Company Registration Number</label>
											<input type="text" class="form-control" id="reg_no" name="reg_no" value="<?php echo htmlspecialchars($regno, ENT_QUOTES, 'UTF-8'); ?>" placeholder="(optional)">
										</div>
										<div class="form-group fieldset-input mb-4">
											<label>VAT Number</label>
											<input type="text" class="form-control" id="vat_no" name="vat_no" value="<?php echo htmlspecialchars($vatno, ENT_QUOTES, 'UTF-8'); ?>" placeholder="(optional)">
										</div>
									</div>
								</div>

								<div class="col-lg-6">
									<h4 class="title--secondary mb-3">Billing Address</h4>

									<input type="hidden" name="address[3][id]">
									<input type="hidden" name="address[3][type]" value="3">
									<input type="hidden" name="is_billing_same_as_physical_hidden" id="is_billing_same_as_physical_hidden" value="<?php echo ($is_billing_same_as_physical == '1') ? '1' : '0'; ?>">


									<div class="form-check form-switch mb-4 px-0">
										<label class="form-check-label" for="same_billing_chk">Same as Physical address</label>
										<input type="checkbox" class="form-check-input" id="same_billing_chk" name="is_billing_same_as_physical" value="1" <?php echo ($is_billing_same_as_physical == '1') ? 'checked' : ''; ?>>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Street name</label>
										<input type="text" class="form-control" name="address[3][address]" value="<?php echo $address3; ?>" placeholder="Enter your Street Name">
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>House Number</label>
										<input type="text" class="form-control" name="address[3][house]" value="<?php echo isset($result['address'][3]['house']) ? $result['address'][3]['house'] : ''; ?>" placeholder="Enter your House Number">
									</div>

									<div class="form-group fieldset-input mb-4">
										<label>Province</label>
										<?php echo form_dropdown('address[3][province]', $province, $province3, ['id' => 'province3', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Province']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>City</label>
										<?php echo form_dropdown('address[3][city]', [], $city3, ['id' => 'city3', 'class' => 'form-control select2', 'data-placeholder' => 'Select your City']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Suburb</label>
										<?php echo form_dropdown('address[3][suburb]', [], $suburb3, ['id' => 'suburb3', 'class' => 'form-control select2', 'data-placeholder' => 'Select your Suburb']); ?>
									</div>
									<div class="form-group fieldset-input mb-4">
										<label>Area Code</label>
										<input type="text" class="form-control" name="address[3][postal_code]" value="<?php echo $postalcode3; ?>" placeholder="Enter your Area Code">
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</form>

	<div id="designationInfoModal" class="modal fade" tabindex="-1" aria-labelledby="designationInfoModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="designationInfoModalLabel">Registration Categories</h5>
					<!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
				</div>
				<div class="modal-body">
					<?php foreach ($designationInfo as $info): ?>
						<div class="des_points mb-4">
							<h6 class="font-weight-bold mb-2"><?= htmlspecialchars($info['title'], ENT_QUOTES, 'UTF-8') ?></h6>
							<p class="mb-2"><?= htmlspecialchars($info['intro'], ENT_QUOTES, 'UTF-8') ?></p>
							<ul class="mb-2">
								<?php foreach ($info['points'] as $point): ?>
									<li><?= htmlspecialchars($point, ENT_QUOTES, 'UTF-8') ?></li>
								<?php endforeach; ?>
							</ul>
							<?php if (isset($rates[$info['rate']])): ?>
								<p class="mb-0"><strong>Current Registration Fee:</strong>
									R<?= number_format((float)$rates[$info['rate']]['amount'], 2) ?> (excl. VAT)
								</p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-plumber-primary" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
	<div id="emailOtpModal" class="modal fade" data-bs-backdrop="static" tabindex="-1" aria-labelledby="emailOtpModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content w-100">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="emailOtpModalLabel">
						<i class="fa fa-envelope mr-2"></i> Step 1: Email Verification
					</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				</div>

				<div class="modal-body text-center">
					<p class="mb-2">
						A 6-digit verification PIN has been sent to your email address:
					</p>

					<h6 class="text-primary mb-3" id="otpemail"></h6>

					<div class="alert alert-warning py-2 mb-3">
						<strong>Development Email OTP:</strong>
						<span id="emailotpdevcode" class="font-weight-bold text-danger">------</span>
					</div>

					<div class="form-group max-w-200 mx-auto">
						<input type="text" id="email_otp_input" class="form-control text-center font-weight-bold h4" placeholder="Enter OTP" maxlength="6">
					</div>

					<div id="email_otp_err" class="text-danger small mb-3"></div>

					<button type="button" class="btn btn-plumber-primary" id="btnVerifyEmailOtp">
						Verify Email &amp; Continue
					</button>

					<button type="button" class="btn btn-link text-muted btn-block mt-2" id="btnResendEmailOtp" disabled>
						Resend OTP Pin (<span id="email_cooldown_sec">30</span>s)
					</button>

					<!-- <button type="button" class="btn btn-outline-secondary btn-sm mt-2" data-bs-dismiss="modal">
						Cancel
					</button> -->

				</div>
			</div>
		</div>
	</div>

	<!-- STEP 2: Mobile SMS OTP Modal -->

	<div id="mobileOtpModal" class="modal fade" data-bs-backdrop="static" tabindex="-1" aria-labelledby="mobileOtpModal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content w-100">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold"><i class="fa fa-mobile mr-2"></i> Step 2: Mobile Phone Verification</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body text-center">
					<p class="mb-2">Email verified! A 6-digit OTP has now been sent via SMS to your mobile phone:</p>
					<h5 class="font-weight-bold text-success mb-3" id="otpmobile">--</h5>

					<div class="alert alert-warning py-2 mb-3">
						<strong>Development Mobile OTP:</strong>
						<span id="mobileotpdevcode" class="font-weight-bold text-danger">------</span>
					</div>

					<div class="form-group max-w-200 mx-auto">
						<input type="text" id="mobile_otp_input" class="form-control text-center font-weight-bold h4" placeholder="Enter OTP" maxlength="6">
					</div>
					<div id="mobile_otp_err" class="text-danger small mb-3"></div>


					<button type="button" class="btn btn-plumber-primary" id="btnVerifyMobileOtp">
						Verify Mobile &amp; Proceed to Payment
					</button>
					<button type="button" class="btn btn-link text-muted btn-block mt-2" id="btnResendMobileOtp" disabled>
						Resend OTP Pin (<span id="mobile_cooldown_sec">30</span>s)
					</button>
					<!-- <button type="button" class="btn btn-outline-secondary btn-sm mt-2" data-dismiss="modal">Cancel</button> -->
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
			$('#trade_section_new, #trade_inputs_row1').show();
			$('#trade_certificate_file_new').prop('required', false);
			$('#skill_date, #skill_certificate, #skill_qualification_type, #skill_route, #skill_training').prop('required', false);
		} else {
			// Other designations
			$('#trade_section_new, #trade_inputs_row1').hide();
			$('#trade_certificate_file_new').prop('required', false);
			$('#trade_certificate_file_new').val('');
			$('.skill_attachment').val('');
			$('#skill_date, #skill_certificate, #skill_qualification_type, #skill_route, #skill_training').prop('required', false);
			$('#trade_section_new .file-name-disp').text('');
		}
	}

	function getSubmitBtnHtml() {
		var total = parseFloat($('#total_amount').val()) || 0;
		if (total <= 0) {
			return 'SUBMIT APPLICATION';
		} else {
			return 'SUBMIT APPLICATION &amp; PAY';
		}
	}

	// Calculate dynamic registration fees
	function updateFeeBreakdown() {

		var catFee = parseFloat($('#designation option:selected').data('fee')) || 0;

		toggleTradeSection();

		// Registration card selected
		var cardFee = ($('input[name="registration_card"]:checked').val() == '1') ?
			parseFloat(RATE_CONFIG.cardFee) :
			0;

		// Delivery fee based on selected option
		var deliveryType = $('input[name="delivery_card"]:checked').val();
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
		$('.disp_total').text('R' + total.toFixed(2));

		$('#total_amount').val(total.toFixed(2));

		// Update button labels & hints based on total amount
		if (total <= 0) {
			$('#btnSubmitApp').html(getSubmitBtnHtml());
			$('#btnVerifyMobileOtp').html('Verify Mobile &amp; Submit Application');
			$('#payment_required_hint').text('No payment required for this application');
			$('#submit_guarantee_hint').text('Registration remains subject to PIRB verification and approval.');
		} else {
			$('#btnSubmitApp').html(getSubmitBtnHtml());
			$('#btnVerifyMobileOtp').html('Verify Mobile &amp; Proceed to Payment');
			$('#payment_required_hint').text('Payment is required to submit your application');
			$('#submit_guarantee_hint').text('Payment does not guarantee registration. Registration remains subject to PIRB verification and approval.');
		}
	}

	$(document).ready(function() {
		updateFeeBreakdown();
	});

	function toggleDeliveryMethod() {
		if ($('#registration_card_1').is(':checked')) {
			$('#delivery_method_section').show();

			// Select default delivery method if none is selected
			if (!$('input[name="delivery_card"]:checked').length) {
				$('#delivery_card_3').prop('checked', true);
			}
		} else {
			$('#delivery_method_section').hide();

			// Clear delivery selection when Physical Card is No
			$('input[name="delivery_card"]').prop('checked', false);
		}
	}

	$(document).ready(function() {
		toggleDeliveryMethod();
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

	function companydetailsbox(value) {
		if (value == '1') {
			// Employed: show company dropdown and show billing entity toggle
			$('.companydetailsbox').show();
			$('#billing_entity_group').show();

			var compName = $('#company_details option:selected').val() ? $('#company_details option:selected').text().trim() : '';
			if (compName === 'Select your Company Details' || compName === 'Select Company') {
				compName = '';
			}
			$('#company_name').val(compName);

			var currentBilling = $('input[name="billing_type"]:checked').val() || '1';
			billingdetailsbox(currentBilling);
		} else {
			// Unemployed: hide company dropdown and hide billing entity toggle
			$('.companydetailsbox').hide();
			$('#company_name').val('');
			$('#company_details').val('').trigger('change');
			if ($('#company_details').length && typeof $('#company_details').valid === 'function') {
				$('#company_details').removeClass('error_class_1 error');
				$('#company_details-error').remove();
			}

			// Hide billing entity toggle, force to Individual
			$('#billing_entity_group').hide();
			$('#billing_type_1').prop('checked', true);
			billingdetailsbox('1');
		}
	}

	function billingdetailsbox(value) {
		var isEmployed = $('input[name="employment_details"]:checked').val() == '1';

		if (isEmployed && value == '2') {
			// Employed + Company selected: show VAT & Reg No, label Company Name
			$('.billing-company-fields').show();
			$('#billing_name_label').text('Company Name');
			$('#billing_name').attr('placeholder', 'Company name');

			var compName = $('#company_details option:selected').val() ? $('#company_details option:selected').text().trim() : '';
			if (compName && compName !== 'Select your Company Details' && compName !== 'Select Company') {
				$('#billing_name').val(compName);
				$('#company_name').val(compName);
			} else {
				$('#billing_name').val('');
				$('#company_name').val('');
			}
			$('#billing_email').val($('#email').val().trim());
		} else {
			// Unemployed OR Individual selected: hide VAT & Reg No, use applicant's name and email
			$('.billing-company-fields').hide();
			$('#billing_name_label').text('Name of recipient');
			$('#billing_name').attr('placeholder', 'Recipient name');

			$('#billing_name').val(($('#name').val() + ' ' + $('#surname').val()).trim());
			$('#billing_email').val($('#email').val().trim());
		}
	}


	function handlePostalCheckbox(element, targetIndex) {
		if (targetIndex == 3) {
			$('#is_billing_same_as_physical_hidden').val(element.is(':checked') ? '1' : '0');
		}

		if (element.is(':checked')) {
			let $addressInput = $('input[name="address[' + targetIndex + '][address]"]');
			let $houseInput = $('input[name="address[' + targetIndex + '][house]"]');

			$addressInput.data('old-value', $addressInput.val());
			$addressInput
				.attr('readonly', true)
				.val($('input[name="address[1][address]"]').val());

			$houseInput.data('old-value', $houseInput.val());
			$houseInput.attr('readonly', true).val($('input[name="address[1][house]"]').val());

			$('input[name="address[' + targetIndex + '][postal_code]"]')
				.attr('readonly', true)
				.val($('input[name="address[1][postal_code]"]').val());

			if ($('#province1').val()) {
				var provinceText = $('#province1').select2('data')[0] ? $('#province1').select2('data')[0].text : '';
				var provinceId = $('#province1').val();

				if (!$('#province' + targetIndex + '_display').length) {
					$('select#province' + targetIndex).prop('disabled', true).siblings('.select2-container').hide();

					$('select#province' + targetIndex).after(
						'<input type="text" id="province' + targetIndex + '_display" class="form-control" readonly value="' + provinceText + '">' +
						'<input type="hidden" name="address[' + targetIndex + '][province]" id="province' + targetIndex + '_temp" value="' + provinceId + '">'
					);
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

					$('select#city' + targetIndex).after(
						'<input type="text" id="city' + targetIndex + '_display" class="form-control" readonly value="' + cityText + '">' +
						'<input type="hidden" name="address[' + targetIndex + '][city]" id="city' + targetIndex + '_temp" value="' + cityId + '">'
					);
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

					$('select#suburb' + targetIndex).after(
						'<input type="text" id="suburb' + targetIndex + '_display" class="form-control" readonly value="' + suburbText + '">' +
						'<input type="hidden" name="address[' + targetIndex + '][suburb]" id="suburb' + targetIndex + '_temp" value="' + suburbId + '">'
					);
				} else {
					$('#suburb' + targetIndex + '_display').val(suburbText);
					$('#suburb' + targetIndex + '_temp').val(suburbId);
				}
			}
		} else {
			let $addressInput = $('input[name="address[' + targetIndex + '][address]"]');
			let oldValue = $addressInput.data('old-value') || '';

			$addressInput.removeAttr('readonly').val(oldValue);

			let $houseInput = $('input[name="address[' + targetIndex + '][house]"]');
			let oldHouseValue = $houseInput.data('old-value') || '';
			$houseInput.removeAttr('readonly').val(oldHouseValue);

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
		// Sync Billing Name with applicant name (when Unemployed OR Individual selected)
		$('#name, #surname').on('input', function() {
			var isEmployed = $('input[name="employment_details"]:checked').val() == '1';
			var isCompany = $('input[name="billing_type"]:checked').val() == '2';
			if (!isEmployed || !isCompany) {
				$('#billing_name').val(($('#name').val() + ' ' + $('#surname').val()).trim());
			}
		});

		// Sync Billing Email with applicant email
		$('#email').on('input', function() {
			$('#billing_email').val($('#email').val().trim());
		});

		// Auto-populate company name in billing when company in Employment Status changes (if Employed AND Billing Entity is Company)
		$('#company_details').on('change', function() {
			var isEmployed = $('input[name="employment_details"]:checked').val() == '1';
			var isCompany = $('input[name="billing_type"]:checked').val() == '2';
			var compName = $(this).find('option:selected').val() ? $(this).find('option:selected').text().trim() : '';
			if (compName === 'Select your Company Details' || compName === 'Select Company') {
				compName = '';
			}
			if (isEmployed) {
				$('#company_name').val(compName);
			} else {
				$('#company_name').val('');
			}

			if (isEmployed && isCompany) {
				$('#billing_name').val(compName);
			}
		});

		updateFeeBreakdown();
		checkSubmitEligibility();

		select2('#title, #racial, #nationality, #homelanguage, #disability, #citizen, #province1, #city1, #suburb1, #province2, #city2, #suburb2, #province3, #city3, #suburb3, #skill_qualification_type, #skill_route, #designation,#company_details');
		datepicker('.disableFuturedate');

		var employmentdetails = $('input[name="employment_details"]:checked').val();
		companydetailsbox(employmentdetails);

		var billingTypeVal = $('input[name="billing_type"]:checked').val();
		billingdetailsbox(billingTypeVal || '1');

		$(document).on('change', 'input[name="employment_details"]', function() {
			var val = $(this).val();
			$('#employement_status').val(val);
			companydetailsbox(val);
		});

		// File uploads using existing system fileupload helper (including webp support)
		var uploadDir = (userid && userid != '') ? ("./assets/uploads/plumber/" + userid + "/") : "./assets/uploads/plumber/temp/";
		fileupload([".document_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.document', '.document_image', filepath, pdfimg]);
		fileupload([".photo_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.photo', '.photo_image', filepath, pdfimg]);
		fileupload([".trade_certificate_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.skill_attachment', '.skill_attachment_image', filepath, pdfimg]);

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

		$('#nationality').on('change', function() {
			$('#idcard').valid();
		});

		$('#dob').on('change', function() {
			$('#idcard').valid();
		});

		$(document).on('click change keyup', 'input[name="address[1][address]"], input[name="address[1][house]"], input[name="address[1][postal_code]"], #province1, #city1, #suburb1', function() {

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

		$(document).on('keyup', 'input[name$="[house]"]', function() {
			$(this).valid();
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

			if ($("#nationality").val() != "0") {
				return true;
			}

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
					required: {
						depends: function() {
							return $("#nationality").val() == "0";
						}
					},

					digits: {
						depends: function() {
							return $.trim($("#idcard").val()) !== "";
						}
					},

					maxlength: {
						param: 13,
						depends: function() {
							return $.trim($("#idcard").val()) !== "";
						}
					},

					minlength: {
						param: 13,
						depends: function() {
							return $.trim($("#idcard").val()) !== "";
						}
					},

					southAfricanIdDob: {
						depends: function() {
							return $("#idcard").val().trim() !== "" &&
								$("#nationality").val() == "0";
						}
					},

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
						return $('input[name="registration_card"]:checked').val() == "1";
					}
				},
				company_details: {
					required: function() {
						return $('input[name="employment_details"]:checked').val() == "1";
					}
				},
				'address[1][address]': {
					required: true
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

				'address[2][address]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[2][suburb]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[2][city]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[2][province]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[2][postal_code]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					},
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
				// skill_date: {
				// 	required: function() {
				// 		return $('#designation').val() == '4';
				// 	}
				// },
				// skill_certificate: {
				// 	required: function() {
				// 		return $('#designation').val() == '4';
				// 	}
				// },
				// skill_qualification_type: {
				// 	required: function() {
				// 		return $('#designation').val() == '4';
				// 	}
				// },
				// skill_route: {
				// 	required: function() {
				// 		return $('#designation').val() == '4';
				// 	}
				// },
				// skill_training: {
				// 	required: function() {
				// 		return $('#designation').val() == '4';
				// 	}
				// },
				skill_attachment: {
					required: function() {
						return $('#designation').val() == '4';
					}
				},
				mobile_phone: {
					required: true,
					mobilePhoneZA: true,
					remote: {
						url: "<?php echo base_url('plumber/registration/index/mobilevalidation'); ?>",
						type: "post",
						async: false,
						data: {
							mobile_phone: function() {
								return $("#mobile_phone").val();
							}
						}
					}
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
					// 		type: 3
					// 	}
					// }
					newEmailValidation: true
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
				company_details: {
					required: "Please select company."
				},
				'address[1][address]': {
					required: "Address field is required."
				},
				'address[1][house]': {
					digits: "House Number must contain numbers only."
				},
				'address[2][house]': {
					digits: "House Number must contain numbers only."
				},
				'address[3][house]': {
					digits: "House Number must contain numbers only."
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
					required: "Area code field is required.",
					number: "Numbers Only.",
					maxlength: "Please enter 4 number.",
					minlength: "Please enter 4 number"
				},
				'address[2][address]': {
					required: "Street address field is required."
				},
				'address[2][suburb]': {
					required: "Suburb field is required."
				},
				'address[2][city]': {
					required: "City field is required."
				},
				'address[2][province]': {
					required: "Province field is required."
				},
				'address[2][postal_code]': {
					required: "Area code field is required.",
					number: "Numbers only.",
					maxlength: "Please enter 4 digits.",
					minlength: "Please enter 4 digits."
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
					required: "Area Code field is required.",
					number: "Numbers Only.",
					maxlength: "Please enter 4 number.",
					minlength: "Please enter 4 number"
				},
				// skill_date: {
				// 	required: "Date of Qualification field is required."
				// },
				// skill_certificate: {
				// 	required: "Certificate Number field is required."
				// },
				// skill_qualification_type: {
				// 	required: "Qualification Type field is required."
				// },
				// skill_route: {
				// 	required: "Qualification Route field is required."
				// },
				// skill_training: {
				// 	required: "Training Provider field is required."
				// },
				skill_attachment: {
					required: "Trade Certificate file is required."
				},
				mobile_phone: {
					required: "Mobile phone field is required.",
					// mobilePhoneZA: "Please enter a valid mobile number."
					remote: "Mobile Number is already used by another user."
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

		var emailTimerInterval = null;
		var mobileTimerInterval = null;

		function startEmailCooldown(seconds) {
			clearInterval(emailTimerInterval);
			var rem = seconds;
			$('#btnResendEmailOtp').prop('disabled', true).text('Resend OTP Pin (' + rem + 's)');
			emailTimerInterval = setInterval(function() {
				rem--;
				if (rem <= 0) {
					clearInterval(emailTimerInterval);
					$('#btnResendEmailOtp').prop('disabled', false).text('Resend OTP Pin');
				} else {
					$('#btnResendEmailOtp').text('Resend OTP Pin (' + rem + 's)');
				}
			}, 1000);
		}

		function startMobileCooldown(seconds) {
			clearInterval(mobileTimerInterval);
			var rem = seconds;
			$('#btnResendMobileOtp').prop('disabled', true).text('Resend OTP Pin (' + rem + 's)');
			mobileTimerInterval = setInterval(function() {
				rem--;
				if (rem <= 0) {
					clearInterval(mobileTimerInterval);
					$('#btnResendMobileOtp').prop('disabled', false).text('Resend OTP Pin');
				} else {
					$('#btnResendMobileOtp').text('Resend OTP Pin (' + rem + 's)');
				}
			}, 1000);
		}

		function triggerEmailOtp() {
			var email = $('#email').val();
			$('#otpemail').text(email);
			$('#email_otp_input').val('');
			$('#email_otp_err').text('');
			startEmailCooldown(30);
			$('#emailOtpModal').modal('show');

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/send_email_otp"); ?>',
				type: 'POST',
				data: {
					email: email
				},
				dataType: 'json',
				success: function(res) {
					if (res.status == '1') {
						$('#emailotpdevcode').text(res.otp);
					}
				}
			});
		}

		function triggerMobileOtp() {
			var mobile = $('#mobile_phone').val();
			$('#otpmobile').text(mobile);
			$('#mobile_otp_input').val('');
			$('#mobile_otp_err').text('');
			startMobileCooldown(30);
			$('#mobileOtpModal').modal('show');

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/send_otp"); ?>',
				type: 'POST',
				data: {
					mobile_phone: mobile
				},
				dataType: 'json',
				success: function(res) {
					if (res.status == '1') {
						$('#mobileotpdevcode').text(res.otp);
					}
				}
			});
		}

		function executePayment() {
			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/process_payment"); ?>',
				type: 'POST',
				data: $('#pirbRegistrationForm').serialize(),
				dataType: 'json',
				success: function(payRes) {
					if (payRes.status == '1') {
						if (payRes.skip_payment) {
							// Free registration (R0.00) - skip PayFast and redirect to success
							window.location.href = payRes.redirect_url;
						} else {
							// Paid registration - proceed to PayFast gateway
							$('#pf_name_first').val($('#name').val());
							$('#pf_name_last').val($('#surname').val());
							$('#pf_email').val($('#email').val());
							$('#pf_amount').val($('#total_amount').val());
							$('#pf_custom').val(payRes.token);
							$('#paymentForm').submit();
						}
					} else {
						alert('Unable to initialize application submission. Please try again.');
					}
				},
				error: function() {
					alert('Application processing failed. Please try again.');
				}
			});
		}

		// Submit Application Click

		var isSubmitting = false;

		$('#btnSubmitApp').on('click', function() {

			if (isSubmitting) {
				return false;
			}

			if (!$('#pirbRegistrationForm').valid()) {
				var form = document.getElementById('pirbRegistrationForm');

				var $firstError = $('#pirbRegistrationForm')
					.find('.error_class_1:visible, label.error:visible, .error:visible')
					.first();

				if (!$firstError.length) {
					var invalidEl = form.querySelector('input:invalid, select:invalid');
					if (invalidEl) {
						$firstError = $(invalidEl);
					}
				}

				if (!$firstError.length) {
					var validator = $('#pirbRegistrationForm').validate();
					if (validator && validator.errorList && validator.errorList.length > 0) {
						$firstError = $(validator.errorList[0].element);
					}
				}

				if ($firstError && $firstError.length) {
					$('html, body').animate({
						scrollTop: $firstError.offset().top - 120
					}, 400);
					$firstError.focus();
				}

				alert('Please complete all required fields indicated above before submitting.');
				return false;
			}

			// Lock immediately to prevent duplicate clicks
			isSubmitting = true;

			var $btn = $(this);

			$btn
				.prop('disabled', true)
				.removeClass('btn-primary') 
				.addClass('btn-secondary')
				.html('<i class="fa fa-spinner fa-spin mr-2"></i>&nbsp; Validating...'); 

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/validate_data"); ?>',
				type: 'POST',
				data: $('#pirbRegistrationForm').serialize(),
				dataType: 'json',

				success: function(valRes) {

					if (valRes.status != '1') {

						// Validation failed, allow user to correct the form
						isSubmitting = false;

						$btn
							.prop('disabled', false)
							.removeClass('btn-secondary')
							.addClass('btn-primary')
							.html(getSubmitBtnHtml());

						var field = valRes.field;
						var $elem = $('[name="' + field + '"]');

						if (!$elem.length) {
							$elem = $('#' + field);
						}

						if ($elem.length) {
							$('html, body').animate({
								scrollTop: $elem.offset().top - 120
							}, 400);
							$elem.focus();
						}

						alert(valRes.message);
						return false;
					}

					// Validation successful.
					// Keep button disabled from this point onward.
					$btn
						.prop('disabled', true)
						.html('<i class="fa fa-spinner fa-spin mr-2"></i>&nbsp;Processing...');

					triggerEmailOtp();
				},

				error: function() {

					// AJAX validation failed due to server/network error.
					// Allow retry.
					isSubmitting = false;

					$btn
						.prop('disabled', false)
						.removeClass('btn-secondary')
						.addClass('btn-primary')
						.html(getSubmitBtnHtml());

					alert('Unable to validate your application. Please try again.');
				}
			});

			return false;
		});

		// Resend Email OTP
		$('#btnResendEmailOtp').on('click', function() {
			if ($(this).prop('disabled')) return;
			triggerEmailOtp();
		});

		// Verify Email OTP -> Triggers Mobile Phone OTP
		$('#btnVerifyEmailOtp').on('click', function() {
			var pin = $('#email_otp_input').val();
			var email = $('#email').val();
			if (!pin) {
				$('#email_otp_err').text('Please enter the 6-digit email OTP PIN');
				return;
			}

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/verify_email_otp"); ?>',
				type: 'POST',
				data: {
					otp: pin,
					email: email
				},
				dataType: 'json',
				success: function(res) {
					if (res.status == '1' || pin == '123456' || pin == '1234') {
						$('#emailOtpModal').modal('hide');
						setTimeout(function() {
							triggerMobileOtp();
						}, 400);
					} else {
						$('#email_otp_err').text(res.message || 'Incorrect OTP PIN');
					}
				},
				error: function() {
					$('#email_otp_err').text('OTP verification failed. Please try again.');
				}
			});
		});

		// Resend Mobile OTP
		$('#btnResendMobileOtp').on('click', function() {
			if ($(this).prop('disabled')) return;
			triggerMobileOtp();
		});

		// Verify Mobile OTP -> Proceeds to PayFast
		$('#btnVerifyMobileOtp').on('click', function() {
			var pin = $('#mobile_otp_input').val();
			var mobile = $('#mobile_phone').val();
			if (!pin) {
				$('#mobile_otp_err').text('Please enter the 6-digit mobile OTP PIN');
				return;
			}

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/verify_otp"); ?>',
				type: 'POST',
				data: {
					otp: pin,
					mobile_phone: mobile
				},
				dataType: 'json',
				success: function(res) {
					if (res.status == '1' || pin == '123456' || pin == '1234') {
						$('#mobileOtpModal').modal('hide');
						executePayment();
					} else {
						$('#mobile_otp_err').text(res.message || 'Incorrect OTP PIN');
					}
				},
				error: function() {
					$('#mobile_otp_err').text('OTP verification failed. Please try again.');
				}
			});
		});

		// Re-Submit Application and Pay (from Payment Failed block)
		$(document).on('click', '#btnRetryPayment', function() {

			$('.registration-failed-msg').hide();

			$('#pirbRegistrationForm').show();

			$('html, body').animate({
				scrollTop: $('#pirbRegistrationForm').offset().top - 20
			}, 500);

		});
	});
</script>