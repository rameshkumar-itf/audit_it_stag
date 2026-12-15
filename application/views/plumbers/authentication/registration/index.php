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
$experience_proof 		= isset($result['experience_proof']) ? $result['experience_proof'] : '';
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

<div class="pirb-reg-page">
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

<?php
// 01-12-2026 new registration design (application-flow): placeholders, defaults and section data
$e = function ($v) {
	return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
};

$selectopt = ['' => 'Select an option'];
if (!isset($result['gender'])) $genderid = '';
if ($registrationcard == '') $registrationcard = '2';
if ($billingtype != '2') $billingtype = '1';

// Disability: Yes/No question, type list only when Yes (9 = None)
// 02-12-2026: System Settings OTP = 0 is test mode, the OTP is shown in the popups
$otptestmode = (isset($settings['otp']) && $settings['otp'] == '0');
$disabilitytypes = $disability;
unset($disabilitytypes[''], $disabilitytypes[9]);
$hasdisability = ($disabilityid != '' && $disabilityid != '9') ? '1' : '2';

// Registration categories: designation value => rates key (same mapping as the previous dropdown)
$designationcards = ['4' => '6', '3' => '4', '2' => '3', '1' => '23'];
$designationinfobyrate = [];
foreach ($designationInfo as $info) $designationinfobyrate[$info['rate']] = $info;

// Registration procedure stages: [inner SVG, title, text]
$proceduresteps = [
	['<path d="M7 3h13v16H7zM4 7v14h12M10 7h7M10 10h7M10 13h4"></path><path d="m14 18 6-6 2 2-6 6-3 1z"></path>', 'Complete application', 'Start your PIRB registration application.'],
	['<path d="M4 14v7h16v-7M12 16V3m-5 5 5-5 5 5"></path>', 'Submit application', 'Submit your completed application and supporting documents.'],
	['<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18M6 15h4m3 0h3"></path>', 'Online Payment', 'Make your online payment as part of your application submission.'],
	['<rect x="5" y="4" width="14" height="18" rx="2"></rect><rect x="9" y="2" width="6" height="4" rx="1"></rect><path d="m8 11 1 1 2-2m2 1h3m-8 6 1 1 2-2m2 1h3"></path>', 'PIRB verifies', 'PIRB checks your details and documents.'],
	['<path d="M12 10v8" stroke-width="3"></path><circle cx="12" cy="6" r="1" fill="currentColor" stroke="none"></circle>', 'Missing information', 'PIRB may contact you if anything is unclear.'],
	['<path d="m12 2 8 3v6c0 5-4 8-8 11-4-3-8-6-8-11V5z"></path><path d="m8 11 3 3 5-6"></path>', 'Registration decision', 'Your application is approved or declined.'],
	['<rect x="3" y="2" width="18" height="20" rx="3"></rect><circle cx="12" cy="8" r="3"></circle><path d="M7 19v-3c0-4 10-4 10 0v3z"></path>', 'Activate profile', 'If approved, activate your PIRB online profile.'],
	['<path d="m2 8 10-5 10 5-10 5zM6 10v7c4 3 8 3 12 0v-7m4-2v9"></path>', 'Complete induction', 'Create a free PIRB LMS account and complete induction.'],
];

// Right-hand progress list: section number => label
$progressitems = [
	2  => 'Applicant details',
	3  => 'Contact details',
	4  => 'Physical address',
	5  => 'Postal address',
	6  => 'Registration category',
	7  => 'Registration card',
	8  => 'Billing details',
	9  => 'Required documents',
	10 => 'Code of Conduct &amp; Terms',
	11 => 'Declaration &amp; acceptance',
];

$uploadicon_doc = '<svg class="upload-outline" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3H5v18h14V8zM14 3v5h5M12 18v-7m-3 3 3-3 3 3"></path></svg>';
$uploadtick     = '<svg class="upload-tick" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 8 3 3 7-7"></path></svg>';
$infoicon       = '<span class="payment-info-icon" role="img" aria-label="Important information">i</span>';
?>

	<!-- 02-12-2026: only the message is shown after payment, Retry payment shows the form again -->
	<div class="application-flow" <?php if ($reg_status == 'success' || $reg_status == 'failed') echo 'style="display:none;"'; ?>>
		<div class="flow-heading">
			<h1 id="step-title" tabindex="-1">PIRB Online Registration</h1>
		</div>
		<div class="flow-columns">
			<div>
				<form id="pirbRegistrationForm" action="<?php echo base_url('plumber/registration/index?view=new'); ?>" method="post" enctype="multipart/form-data">
					<input type="hidden" name="is_new_form" value="1">
					<input type="hidden" name="usersdetailid" id="usersdetailid" value="<?php echo $e($usersdetailid); ?>">
					<input type="hidden" name="usersplumberid" id="usersplumberid" value="<?php echo $e($usersplumberid); ?>">

					<!-- Employment status follows "Invoice to be raised in": Company = Employed (1), Applicant = Unemployed (2) -->
					<input type="hidden" name="employment_details" id="employment_details" value="<?php echo ($billingtype == '2') ? '1' : '2'; ?>">
					<input type="hidden" name="employement_status" id="employement_status" value="<?php echo ($billingtype == '2') ? '1' : '2'; ?>">
					<input type="hidden" name="company_name" id="company_name" value="<?php echo $e($initialcompanyname); ?>">
					<input type="hidden" name="total_amount" id="total_amount" value="0.00">

					<p class="required-note">* Required information</p>

					<!-- 1. Registration procedure -->
					<section class="card flow-card" id="section-1" tabindex="-1">
						<h2><span class="section-number">1</span>Registration procedure</h2>
						<p class="section-copy">Your PIRB registration is the start of your professional journey. Apply correctly. Complete the process. Keep it active.</p>
						<div class="registration-intro">
							<strong>Please read this before completing your application:</strong>
							<p>Complete all required sections in full and upload the required supporting documents. When you submit your application, you will be directed to make payment online as part of the submission process. PIRB will process your application once payment has been received. Registration remains subject to PIRB verification and approval.</p>
							<p>Have your ID or passport copy, profile photograph and relevant qualification or experience documents ready.</p>
							<strong>Follow the registration steps below:</strong>
							<p>The steps below show what you must do, what PIRB will check, and what happens after your application is submitted. If information is missing or unclear, PIRB may contact you and your application may be delayed.</p>
						</div>
						<ol class="registration-stages" aria-label="Registration procedure">
							<?php foreach ($proceduresteps as $i => $step) { ?>
								<li><span class="procedure-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $step[0]; ?></svg></span>
									<div class="procedure-stage-copy">
										<h3><span class="stage-order"><?php echo ($i + 1); ?>. </span><?php echo $step[1]; ?></h3>
										<p><?php echo $step[2]; ?></p>
									</div>
								</li>
							<?php } ?>
						</ol>
						<div class="callout payment-notice"><?php echo $infoicon; ?>
							<div><strong>Payment does not guarantee registration.</strong>
								<p>Registration remains subject to PIRB verification and approval. Refunds, where applicable, follow PIRB&rsquo;s refund policy.</p>
							</div>
						</div>
					</section>

					<!-- 2. Applicant details -->
					<section class="card flow-card" id="section-2" tabindex="-1">
						<h2><span class="section-number">2</span>Applicant details</h2>
						<p class="section-copy">Use the details on your ID or passport.</p>
						<div class="flow-fields">
							<label class="field"><span>Title *</span><?php echo form_dropdown('title', $selectopt + $titlesign, $titleid, ['id' => 'title']); ?></label>
							<label class="field"><span>First name/s *</span><input type="text" id="name" name="name" value="<?php echo $e($name); ?>"></label>
							<label class="field"><span>Surname *</span><input type="text" id="surname" name="surname" value="<?php echo $e($surname); ?>"></label>
							<label class="field"><span>ID / Passport number *</span><input type="text" id="idcard" name="idcard" value="<?php echo $e($idcard); ?>"></label>
							<label class="field"><span>Date of birth *</span><input type="text" class="disableFuturedate" id="dob" name="dob" value="<?php echo $e($dob); ?>" placeholder="dd-mm-yyyy" autocomplete="off"></label>
							<label class="field"><span>Nationality *</span><?php echo form_dropdown('nationality', $selectopt + $nationality_options, $nationality, ['id' => 'nationality']); ?></label>
							<label class="field"><span>Gender *</span><?php echo form_dropdown('gender', $selectopt + $gender, $genderid, ['id' => 'gender']); ?></label>
							<label class="field"><span>Racial status *</span><?php echo form_dropdown('racial', $selectopt + $racial, $racialid, ['id' => 'racial']); ?></label>
							<label class="field"><span>Home language *</span><?php echo form_dropdown('homelanguage', $selectopt + $homelanguage, $homelanguageid, ['id' => 'homelanguage']); ?></label>
							<label class="field"><span>South African / Residential status *</span><?php echo form_dropdown('citizen', $selectopt + $citizen, $citizenid, ['id' => 'citizen']); ?></label>
						</div>
						<fieldset class="inline-choices">
							<legend class="caption">Do you have a disability?</legend>
							<div class="toggle">
								<label><input type="radio" name="has_disability" id="has_disability_1" value="1" <?php echo ($hasdisability == '1') ? 'checked' : ''; ?>>Yes</label>
								<label><input type="radio" name="has_disability" id="has_disability_2" value="2" <?php echo ($hasdisability == '2') ? 'checked' : ''; ?>>No</label>
							</div>
						</fieldset>
						<input type="hidden" name="disability" id="disability" value="<?php echo $e($disabilityid); ?>">
						<div id="disability-details" class="flow-fields" <?php echo ($hasdisability == '1') ? '' : 'hidden'; ?>>
							<label class="field"><span>If yes, please specify *</span><?php echo form_dropdown('disability_type', $selectopt + $disabilitytypes, ($hasdisability == '1') ? $disabilityid : '', ['id' => 'disability_type']); ?></label>
						</div>
					</section>

					<!-- 3. Contact details -->
					<section class="card flow-card" id="section-3" tabindex="-1">
						<h2><span class="section-number">3</span>Contact details</h2>
						<p class="section-copy">Your mobile number and email address will be used to contact you. Your email address will also be your PIRB login username.</p>
						<div class="flow-fields">
							<label class="field"><span>Mobile number *</span><input type="tel" id="mobile_phone" name="mobile_phone" value="<?php echo $e($mobilephone); ?>"></label>
							<label class="field"><span>Email address *</span><input type="email" id="email" name="email" value="<?php echo $e($email); ?>"></label>
						</div>
					</section>

					<!-- 4. Physical address -->
					<section class="card flow-card" id="section-4" tabindex="-1">
						<h2><span class="section-number">4</span>Physical address</h2>
						<p class="section-copy">Provide your physical address.</p>
						<input type="hidden" name="address[1][id]">
						<input type="hidden" name="address[1][type]" value="1">
						<div class="flow-fields">
							<label class="field"><span>Street number &amp; name *</span><input type="text" name="address[1][address]" value="<?php echo $e($address1); ?>"></label>
							<label class="field"><span>Province *</span><?php echo form_dropdown('address[1][province]', $selectopt + $province, $province1, ['id' => 'province1']); ?></label>
							<label class="field"><span>City *</span><?php echo form_dropdown('address[1][city]', [], $city1, ['id' => 'city1']); ?></label>
							<label class="field"><span>Suburb *</span><?php echo form_dropdown('address[1][suburb]', [], $suburb1, ['id' => 'suburb1']); ?></label>
							<label class="field"><span>Area code *</span><input type="text" name="address[1][postal_code]" value="<?php echo $e($postalcode1); ?>"></label>
						</div>
					</section>

					<!-- 5. Postal address -->
					<section class="card flow-card" id="section-5" tabindex="-1">
						<h2><span class="section-number">5</span>Postal address</h2>
						<p class="section-copy">Provide the address where you receive post.</p>
						<input type="hidden" name="address[2][id]">
						<input type="hidden" name="address[2][type]" value="2">
						<label class="same">Same as physical address<input type="checkbox" id="same_postal_chk" name="is_postal_same_as_physical" value="1" <?php echo ($is_postal_same_as_physical == '1') ? 'checked' : ''; ?>></label>
						<div id="postal-fields" <?php echo ($is_postal_same_as_physical == '1') ? 'hidden' : ''; ?>>
							<div class="flow-fields">
								<label class="field"><span>Street number &amp; name *</span><input type="text" name="address[2][address]" value="<?php echo $e($address2); ?>"></label>
								<label class="field"><span>Province *</span><?php echo form_dropdown('address[2][province]', $selectopt + $province, $province2, ['id' => 'province2']); ?></label>
								<label class="field"><span>City *</span><?php echo form_dropdown('address[2][city]', [], $city2, ['id' => 'city2']); ?></label>
								<label class="field"><span>Suburb *</span><?php echo form_dropdown('address[2][suburb]', [], $suburb2, ['id' => 'suburb2']); ?></label>
								<label class="field"><span>Area code *</span><input type="text" name="address[2][postal_code]" value="<?php echo $e($postalcode2); ?>"></label>
							</div>
						</div>
					</section>

					<!-- 6. What are you applying for? -->
					<section class="card flow-card" id="section-6" tabindex="-1">
						<h2><span class="section-number">6</span>What are you applying for?</h2>
						<p class="section-copy">Choose one registration category.</p>
						<div class="choice-grid">
							<?php foreach ($designationcards as $value => $ratekey) {
								if (!isset($rates[$ratekey])) continue;
								$info  = isset($designationinfobyrate[$ratekey]) ? $designationinfobyrate[$ratekey] : [];
								$title = !empty($info['title']) ? $info['title'] : $rates[$ratekey]['supplyitem'];
							?>
								<div class="designation-option">
									<label class="choice-card"><input type="radio" name="designation" id="designation_<?php echo $value; ?>" value="<?php echo $value; ?>" data-fee="<?php echo $e((float)$rates[$ratekey]['amount']); ?>" data-title="<?php echo $e($title); ?>" data-error-target="#designation_error" <?php echo ($designationid == $value) ? 'checked' : ''; ?>><strong><?php echo $e($title); ?></strong></label>
									<?php if (!empty($info)) { ?>
										<details class="designation-requirements">
											<summary><span>View requirements</span><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"></path></svg></summary>
											<div>
												<?php foreach ($info['sections'] as $section) { ?>
													<h3><?php echo $e($section['heading']); ?></h3>
													<p><?php echo $e($section['intro']); ?></p>
													<ul>
														<?php foreach ($section['points'] as $point) { ?>
															<li><?php echo $e($point); ?></li>
														<?php } ?>
													</ul>
													<?php if (!empty($section['outro'])) { ?>
														<p><?php echo $e($section['outro']); ?></p>
													<?php } ?>
												<?php } ?>
												<?php if (!empty($info['note'])) { ?>
													<p><?php echo $e($info['note']); ?></p>
												<?php } ?>
											</div>
										</details>
									<?php } ?>
								</div>
							<?php } ?>
						</div>
						<div id="designation_error"></div>
						<?php /* 02-12-2026: rates popup off until client confirmation, remove the PDF link below when enabling it again
						<p class="field-help"><a href="#" id="view-registration-rates">View the current registration fees &#8599;</a></p>
						*/ ?>
						<p class="field-help"><a href="https://www.pirb.co.za/wp-content/uploads/2026/06/Pricing-Breakdown-2026_2027.pdf" target="_blank" rel="noopener">View the current registration fees &#8599;</a></p>
						<div class="callout payment-notice"><?php echo $infoicon; ?>
							<div>
								<p>Specialisation and Master Plumber designations can only be applied for after initial PIRB registration has been approved.</p>
							</div>
						</div>
					</section>

					<!-- 7. Registration card -->
					<section class="card flow-card" id="section-7" tabindex="-1">
						<h2><span class="section-number">7</span>Registration card</h2>
						<p class="section-copy">A physical registration ID card is optional. Card and delivery fees apply if selected.</p>
						<fieldset class="inline-choices">
							<legend class="caption">Would you require a physical registration ID card?</legend>
							<div class="toggle">
								<label><input type="radio" name="registration_card" id="registration_card_1" value="1" <?php echo ($registrationcard == '1') ? 'checked' : ''; ?>>Yes</label>
								<label><input type="radio" name="registration_card" id="registration_card_2" value="2" <?php echo ($registrationcard == '2') ? 'checked' : ''; ?>>No</label>
							</div>
						</fieldset>
						<?php /* 02-12-2026: card fees popup off until client confirmation, remove the PDF link below when enabling it again
						<p class="field-help"><a href="#" id="view-card-fees">View the current card fees &#8599;</a></p>
						*/ ?>
						<p class="field-help"><a href="https://www.pirb.co.za/wp-content/uploads/2026/06/Pricing-Breakdown-2026_2027.pdf" target="_blank" rel="noopener">View the current card fees &#8599;</a></p>
						<div id="delivery-options" <?php echo ($registrationcard == '1') ? '' : 'hidden'; ?>>
							<fieldset class="inline-choices">
								<legend class="caption">Delivery method</legend>
								<div class="toggle">
									<label><input type="radio" name="delivery_card" id="delivery_card_3" value="3" <?php echo ($deliverycardid == '3' || $deliverycardid == '') ? 'checked' : ''; ?>>Collect</label>
									<label><input type="radio" name="delivery_card" id="delivery_card_1" value="1" <?php echo ($deliverycardid == '1') ? 'checked' : ''; ?>>Mail</label>
									<label><input type="radio" name="delivery_card" id="delivery_card_2" value="2" <?php echo ($deliverycardid == '2') ? 'checked' : ''; ?>>Courier</label>
								</div>
							</fieldset>
						</div>
					</section>

					<!-- 8. Billing and payment details -->
					<section class="card flow-card" id="section-8" tabindex="-1">
						<h2><span class="section-number">8</span>Billing and payment details</h2>
						<p class="section-copy">Choose who the invoice should be issued to. Payment is completed online as part of this application.</p>
						<fieldset class="inline-choices">
							<legend class="caption">Invoice to be raised in</legend>
							<div class="toggle">
								<label><input type="radio" name="billing_type" id="billing_type_1" value="1" <?php echo ($billingtype == '1') ? 'checked' : ''; ?>>Applicant</label>
								<label><input type="radio" name="billing_type" id="billing_type_2" value="2" <?php echo ($billingtype == '2') ? 'checked' : ''; ?>>Company</label>
							</div>
						</fieldset>
						<div id="company-fields" <?php echo ($billingtype == '2') ? '' : 'hidden'; ?>>
							<div class="flow-fields">
								<label class="field"><span>Company name *</span><?php echo form_dropdown('company_details', $company, $companydetailsid, ['id' => 'company_details']); ?></label>
								<label class="field"><span>Company registration number</span><input type="text" id="reg_no" name="reg_no" value="<?php echo $e($regno); ?>"></label>
								<label class="field"><span>Company VAT number</span><input type="text" id="vat_no" name="vat_no" value="<?php echo $e($vatno); ?>"></label>
							</div>
						</div>

						<!-- 03-12-2026: recipient name and email follow the applicant / selected company -->
						<input type="hidden" name="billing_name" id="billing_name" value="<?php echo $e($billingname); ?>">
						<input type="hidden" name="billing_email" id="billing_email" value="<?php echo $e($billingemail); ?>">

						<!-- Billing address (Applicant and Company): same as the physical address or entered manually -->
						<div id="billing-address-section">
							<h3>Billing address</h3>
							<input type="hidden" name="address[3][id]">
							<input type="hidden" name="address[3][type]" value="3">
							<input type="hidden" name="is_billing_same_as_physical_hidden" id="is_billing_same_as_physical_hidden" value="<?php echo ($is_billing_same_as_physical == '1') ? '1' : '0'; ?>">
							<label class="same">Same as physical address<input type="checkbox" id="same_billing_chk" name="is_billing_same_as_physical" value="1" <?php echo ($is_billing_same_as_physical == '1') ? 'checked' : ''; ?>></label>
							<div id="billing-address-fields" <?php echo ($is_billing_same_as_physical == '1') ? 'hidden' : ''; ?>>
								<div class="flow-fields">
									<label class="field"><span>Street number &amp; name *</span><input type="text" name="address[3][address]" value="<?php echo $e($address3); ?>"></label>
									<label class="field"><span>Province *</span><?php echo form_dropdown('address[3][province]', $selectopt + $province, $province3, ['id' => 'province3']); ?></label>
									<label class="field"><span>City *</span><?php echo form_dropdown('address[3][city]', [], $city3, ['id' => 'city3']); ?></label>
									<label class="field"><span>Suburb *</span><?php echo form_dropdown('address[3][suburb]', [], $suburb3, ['id' => 'suburb3']); ?></label>
									<label class="field"><span>Area code *</span><input type="text" name="address[3][postal_code]" value="<?php echo $e($postalcode3); ?>"></label>
								</div>
							</div>
						</div>
						<div class="callout payment-notice"><?php echo $infoicon; ?>
							<div>
								<p>Payment does not guarantee registration. If not approved, any refund follows PIRB&rsquo;s refund policy, less applicable fees and costs.</p>
							</div>
						</div>
					</section>

					<!-- 9. Required documents -->
					<section class="card flow-card" id="section-9" tabindex="-1">
						<h2><span class="section-number">9</span>Required documents</h2>
						<p class="section-copy">Upload clear, readable evidence. Additional requirements depend on your chosen category.</p>
						<div class="flow-fields">
							<div class="upload-wrap">
								<label class="upload document-upload">Photo ID / Profile photo *<span class="upload-content"><svg class="upload-outline" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h4l2-3h4l2 3h4v13H4z"></path><circle cx="12" cy="13" r="4"></circle></svg><span class="upload-description"><span class="upload-file-line"><?php echo $uploadtick; ?><span class="file-copy" data-doc="image2" aria-live="polite">Choose file</span></span><small>JPG, PNG or WebP &middot; up to 5 MB</small></span></span><input type="file" id="file_2" name="file_2" class="photo_file" aria-label="Photo ID / Profile photo" accept=".jpg,.jpeg,.png,.webp"></label>
								<input type="hidden" name="image2" class="photo" value="<?php echo $e($file2); ?>">
							</div>
							<div class="upload-wrap">
								<label class="upload document-upload">ID / Passport copy *<span class="upload-content"><?php echo $uploadicon_doc; ?><span class="upload-description"><span class="upload-file-line"><?php echo $uploadtick; ?><span class="file-copy" data-doc="image1" aria-live="polite">Choose file</span></span><small>PDF, JPG or PNG &middot; up to 5 MB</small></span></span><input type="file" id="file_1" name="file_1" class="document_file" aria-label="ID / Passport copy" accept=".pdf,.jpg,.jpeg,.png,.tiff,.tif,.webp"></label>
								<input type="hidden" name="image1" class="document" value="<?php echo $e($file1); ?>">
							</div>
						</div>
						<h3>Photo requirements</h3>
						<ul>
							<li>Recent: less than six months old.</li>
							<li>Clear, in colour, head-and-shoulders only.</li>
							<li>Plain or white background; no sunglasses or hats.</li>
							<li>No AI-generated images.</li>
						</ul>
						<div class="flow-fields">
							<div class="upload-wrap">
								<label class="upload document-upload"><span class="upload-title">Trade certificate / Results / Proof of training (where applicable)<span class="trade-req" hidden> *</span></span><span class="upload-content"><?php echo $uploadicon_doc; ?><span class="upload-description"><span class="upload-file-line"><?php echo $uploadtick; ?><span class="file-copy" data-doc="skill_attachment" aria-live="polite">Choose file</span></span><small>PDF, JPG or PNG &middot; up to 5 MB</small></span></span><input type="file" id="trade_certificate_file_new" name="trade_certificate_file" class="trade_certificate_file" aria-label="Trade certificate / Results / Proof of training" accept=".pdf,.jpg,.jpeg,.png,.tiff,.tif,.webp"></label>
								<input type="hidden" name="skill_attachment" class="skill_attachment" value="<?php echo $e($skill_attachment); ?>">
							</div>
							<div class="upload-wrap">
								<label class="upload document-upload"><span class="upload-title">Proof of practising experience (where applicable)</span><span class="upload-content"><?php echo $uploadicon_doc; ?><span class="upload-description"><span class="upload-file-line"><?php echo $uploadtick; ?><span class="file-copy" data-doc="experience_proof" aria-live="polite">Choose file</span></span><small>PDF, JPG or PNG &middot; up to 5 MB</small></span></span><input type="file" id="experience_proof_file" name="experience_proof_file" class="experience_proof_file" aria-label="Proof of practising experience" accept=".pdf,.jpg,.jpeg,.png"></label>
								<input type="hidden" name="experience_proof" class="experience_proof" value="<?php echo $e($experience_proof); ?>">
							</div>
						</div>
						<div class="callout payment-notice"><?php echo $infoicon; ?>
							<div>
								<p>Missing, unclear or inapplicable supporting documents may delay the application or place it on hold.</p>
							</div>
						</div>
					</section>

					<!-- 10. Code of Conduct and Terms of Registration -->
					<section class="card flow-card" id="section-10" tabindex="-1">
						<h2><span class="section-number">10</span>Code of Conduct and Terms of Registration</h2>
						<p class="section-copy">Read both documents before making your declaration.</p>
						<div class="document-links">
							<a class="document-link" href="https://www.pirb.co.za/" target="_blank" rel="noopener"><span class="document-card-heading"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 8 3v5c0 5-4 8-8 10-4-2-8-5-8-10V6z"></path><path d="m8 12 3 3 5-6"></path></svg><strong>Code of Conduct</strong></span><small>Professional conduct, responsibilities and accountabilities.</small><span class="document-card-action">Read document <span aria-hidden="true">&#8599;</span><span class="sr-only"> (opens in a new tab)</span></span></a>
							<a class="document-link" href="https://www.pirb.co.za/terms/" target="_blank" rel="noopener"><span class="document-card-heading"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3H5v18h14V8zM14 3v5h5M8 12h8M8 16h6"></path></svg><strong>Terms of Registration</strong></span><small>How registration is applied for, verified, maintained, renewed and administered.</small><span class="document-card-action">Read document <span aria-hidden="true">&#8599;</span><span class="sr-only"> (opens in a new tab)</span></span></a>
						</div>
						<button type="button" class="document-confirm" id="confirm-documents" aria-pressed="false"><span class="document-confirm-mark" aria-hidden="true"></span><span>I have read and understood both documents</span></button>
						<input type="hidden" name="coc_terms" id="coc_terms" value="" data-error-target="#document-confirm-error">
						<div id="document-confirm-error" class="confirmation-error"></div>
					</section>

					<!-- 11. Applicant declaration, acceptance and signature -->
					<section class="card flow-card" id="section-11" tabindex="-1">
						<h2><span class="section-number">11</span>Applicant declaration, acceptance and signature</h2>
						<p class="section-copy">By accepting below, you confirm that:</p>
						<ul>
							<li>The information and documents submitted are true, correct and complete.</li>
							<li>PIRB may verify your identity, qualifications, documents and application details.</li>
							<li>Payment does not guarantee registration; registration is subject to verification and approval and may be declined.</li>
							<li>You have read, understood and agree to comply with the PIRB Plumbers&rsquo; Code of Conduct and Terms and Conditions of Registration.</li>
							<li>You consent to processing of your personal information for registration, verification, compliance and related administrative purposes.</li>
							<li>All applicants must complete the free online PIRB induction course as part of registration.</li>
						</ul>
						<label class="check"><input type="checkbox" name="declaration" id="declaration" value="1" data-error-target="#declaration_error"><span>I have read, understood and accept all the declarations above.</span></label>
						<div id="declaration_error"></div>
						<div class="flow-fields">
							<label class="field"><span>Full name &mdash; electronic acceptance *</span><input type="text" id="declaration_name" name="declaration_name" value="" readonly></label>
							<label class="field"><span>ID / Passport number *</span><input type="text" id="declaration_idno" name="declaration_idno" value="" readonly></label>
							<label class="field"><span>Date *</span><input type="date" id="declaration_date" name="declaration_date" value="<?php echo date('Y-m-d'); ?>"></label>
						</div>
						<div class="callout payment-notice"><?php echo $infoicon; ?>
							<div>
								<p>Your submitted details will populate the registration PDF, emailed to you as a record of submission. This is not confirmation of registration approval.</p>
							</div>
						</div>
					</section>

					<div class="flow-actions">
						<a class="button outline" style="text-decoration:none" href="<?php echo base_url('login/plumber'); ?>">Cancel and return to login</a>
						<button class="button" id="btnSubmitApp" type="button" disabled>Checkout and Submit</button>
					</div>
				</form>
			</div>

			<div class="flow-aside">
				<details class="card application-progress" id="application-progress" open>
					<summary><span>Your application progress<span id="progress-count" role="status">0 of <?php echo count($progressitems); ?> sections complete</span></span><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"></path></svg></summary>
					<progress id="application-completion" value="0" max="<?php echo count($progressitems); ?>" aria-label="Application sections completed"></progress>
					<div class="progress-expanded">
						<ul id="progress-list">
							<?php foreach ($progressitems as $no => $label) { ?>
								<li><a href="#section-<?php echo $no; ?>" data-progress="<?php echo $no; ?>"><span class="progress-circle" aria-hidden="true"></span><span><?php echo $label; ?></span><span class="sr-only"> &mdash; incomplete</span></a></li>
							<?php } ?>
						</ul>
					</div>
				</details>
				<script>
					// Progress box: closed by default on small screens (same 850px breakpoint as custom.css), open on desktop
					(function() {
						var progress = document.getElementById('application-progress');
						var small = window.matchMedia('(max-width: 850px)');
						function setProgress() {
							progress.open = !small.matches;
						}
						setProgress();
						if (small.addEventListener) small.addEventListener('change', setProgress);
					})();
				</script>
				<section class="card support-card" aria-labelledby="support-title">
					<div class="support-heading"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 12H2v7h4v-7zm16 0h2v7h-4v-7zm0 7c0 3-3 3-6 3"></path></svg>
						<h2 id="support-title">Need help with your application?</h2>
					</div>
					<p>Stuck on a question or having trouble completing the form? Contact the PIRB team &mdash; we&rsquo;re here to help.</p>
					<div class="support-actions">
						<a href="mailto:mail@pirb.co.za"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 6 9 7 9-7"></path></svg><span><strong>Email us</strong><small>mail@pirb.co.za</small></span></a>
						<a href="tel:0861747275"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 3 4 1 1 5-3 2c2 3 3 4 6 6l2-3 5 1 1 4c-1 3-5 3-9 0S3 11 3 7c0-2 1-3 2-4z"></path></svg><span><strong>Call us</strong><small>0861 747 275</small></span></a>
					</div>
				</section>
			</div>
		</div>

		<!-- Checkout summary: shown after validation, before email / SMS verification and PayFast -->
		<dialog id="checkoutDialog" aria-labelledby="dialog-title" class="checkout-dialog">
			<button type="button" id="close-dialog" aria-label="Close dialog">&times;</button>
			<h2 id="dialog-title">Checkout and Submit</h2>
			<div id="dialog-body">
				<p class="checkout-category" id="checkout_category"></p>
				<h3>Payment summary</h3>
				<dl class="fees">
					<div><dt>Registration</dt><dd id="disp_cat_fee">R0.00</dd></div>
					<div><dt>Physical card</dt><dd id="disp_card_fee">R0.00</dd></div>
					<div><dt>Delivery</dt><dd id="disp_del_fee">R0.00</dd></div>
					<div><dt>Subtotal</dt><dd id="disp_sub_total">R0.00</dd></div>
					<div><dt>VAT (<?php echo (float)($settings['vat_percentage'] ?? 15); ?>%)</dt><dd id="disp_vat">R0.00</dd></div>
					<div class="total"><dt>Total</dt><dd class="disp_total">R0.00</dd></div>
				</dl>
				<p>Payment does not guarantee registration. Your application remains subject to PIRB verification and approval.</p>
				<p class="checkout-next">Next, we will verify your email address and mobile number with one-time PINs<span id="checkout_payment_note">, then take you to PayFast to pay</span>.</p>
				<div class="checkout-actions">
					<button type="button" class="button outline" id="back-to-application">Back to application</button>
					<button type="button" class="button" id="make-payment">Make payment</button>
				</div>
			</div>
		</dialog>

		<!-- 02-12-2026: registration rates (replaces the Registration Categories popup, requirements are under each category) -->
		<dialog id="ratesDialog" aria-labelledby="rates-title" class="checkout-dialog">
			<button type="button" class="dialog-close" aria-label="Close dialog">&times;</button>
			<h2 id="rates-title">Registration rates</h2>
			<p class="checkout-category">Current registration fee for each category.</p>
			<dl class="fees rates-list">
				<?php foreach ($designationcards as $ratekey) {
					if (!isset($rates[$ratekey])) continue;
					$ratetitle = !empty($designationinfobyrate[$ratekey]['title']) ? $designationinfobyrate[$ratekey]['title'] : $rates[$ratekey]['supplyitem'];
				?>
					<div><dt><?php echo $e($ratetitle); ?></dt><dd>R<?php echo number_format((float)$rates[$ratekey]['amount'], 2); ?></dd></div>
				<?php } ?>
			</dl>
			<p class="checkout-category">All fees exclude VAT.</p>
			<div class="checkout-actions rates-actions">
				<button type="button" class="button dialog-close-btn">Close</button>
			</div>
		</dialog>

		<!-- 02-12-2026: registration card fees (same style as the registration rates popup) -->
		<?php
		// 01-12-2026: card and delivery fees from rates (fallbacks are the previous hardcoded values)
		$feecard    = ($cardfee !== '' && $cardfee !== null) ? (float)$cardfee : 50.00;
		$feepost    = (isset($postagefee) && $postagefee !== '') ? (float)$postagefee : 56.53;
		$feecourier = (isset($courierfee) && $courierfee !== '') ? (float)$courierfee : 143.48;
		$feecollect = (isset($collectfee) && $collectfee !== '') ? (float)$collectfee : 0.00;
		?>
		<dialog id="cardFeesDialog" aria-labelledby="card-fees-title" class="checkout-dialog">
			<button type="button" class="dialog-close" aria-label="Close dialog">&times;</button>
			<h2 id="card-fees-title">Registration card fees</h2>
			<p class="checkout-category">Current card and delivery fees.</p>
			<dl class="fees rates-list">
				<div><dt>Registration ID card</dt><dd>R<?php echo number_format($feecard, 2); ?></dd></div>
				<div><dt>Delivery &mdash; Collect</dt><dd>R<?php echo number_format($feecollect, 2); ?></dd></div>
				<div><dt>Delivery &mdash; Mail</dt><dd>R<?php echo number_format($feepost, 2); ?></dd></div>
				<div><dt>Delivery &mdash; Courier</dt><dd>R<?php echo number_format($feecourier, 2); ?></dd></div>
			</dl>
			<p class="checkout-category">All fees exclude VAT.</p>
			<div class="checkout-actions rates-actions">
				<button type="button" class="button dialog-close-btn">Close</button>
			</div>
		</dialog>

		<!-- 02-12-2026: Step 1 of 2 (same style as the checkout popup) -->
		<dialog id="emailOtpModal" aria-labelledby="emailOtpModalLabel" class="checkout-dialog otp-dialog">
			<button type="button" class="dialog-close" aria-label="Close dialog">&times;</button>
			<h2 id="emailOtpModalLabel">Email verification</h2>
			<p class="checkout-category">Step 1 of 2</p>
			<p class="otp-text">A 6-digit verification PIN has been sent to your email address:<strong id="otpemail"></strong></p>
			<?php if ($otptestmode) { ?>
				<p class="otp-dev">Development Email OTP: <strong id="emailotpdevcode">------</strong></p>
			<?php } ?>
			<label class="field"><span>Email OTP</span><input type="text" id="email_otp_input" class="otp-input" inputmode="numeric" autocomplete="one-time-code" placeholder="Enter OTP" maxlength="6"></label>
			<div id="email_otp_err" class="otp-error" role="alert"></div>
			<div class="checkout-actions">
				<button type="button" class="button outline" id="btnResendEmailOtp" disabled>Resend OTP Pin (<span id="email_cooldown_sec">30</span>s)</button>
				<button type="button" class="button" id="btnVerifyEmailOtp">Verify Email &amp; Continue</button>
			</div>
		</dialog>

		<!-- 02-12-2026: Step 2 of 2 (same style as the checkout popup) -->
		<dialog id="mobileOtpModal" aria-labelledby="mobileOtpModalLabel" class="checkout-dialog otp-dialog">
			<button type="button" class="dialog-close" aria-label="Close dialog">&times;</button>
			<h2 id="mobileOtpModalLabel">Mobile phone verification</h2>
			<p class="checkout-category">Step 2 of 2</p>
			<p class="otp-text">Email verified! A 6-digit OTP has now been sent via SMS to your mobile phone:<strong id="otpmobile"></strong></p>
			<?php if ($otptestmode) { ?>
				<p class="otp-dev">Development Mobile OTP: <strong id="mobileotpdevcode">------</strong></p>
			<?php } ?>
			<label class="field"><span>Mobile OTP</span><input type="text" id="mobile_otp_input" class="otp-input" inputmode="numeric" autocomplete="one-time-code" placeholder="Enter OTP" maxlength="6"></label>
			<div id="mobile_otp_err" class="otp-error" role="alert"></div>
			<div class="checkout-actions">
				<button type="button" class="button outline" id="btnResendMobileOtp" disabled>Resend OTP Pin (<span id="mobile_cooldown_sec">30</span>s)</button>
				<button type="button" class="button" id="btnVerifyMobileOtp">Verify Mobile &amp; Proceed to Payment</button>
			</div>
		</dialog>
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
		cardFee: <?= json_encode($feecard) ?>,
		registeredPostFee: <?= json_encode($feepost) ?>,
		courierFee: <?= json_encode($feecourier) ?>,
		collectFee: <?= json_encode($feecollect) ?>,
		vatPercent: <?= json_encode((float)($settings['vat_percentage'] ?? 15)) ?>
	};

	var MAX_UPLOAD_BYTES = 5 * 1024 * 1024;

	function selectedDesignation() {
		return $('input[name="designation"]:checked').val() || '';
	}

	// Trade certificate is shown for every category and required for Licensed Plumber (4)
	function toggleTradeSection() {
		var required = selectedDesignation() == '4';
		$('.trade-req').prop('hidden', !required);
		if (!required && $('#pirbRegistrationForm').data('validator')) {
			$('.skill_attachment').valid();
		}
	}

	function getSubmitBtnHtml() {
		return 'Checkout and Submit';
	}

	// Calculate dynamic registration fees (shown in the checkout popup)
	function updateFeeBreakdown() {

		var $designation = $('input[name="designation"]:checked');
		var catFee = parseFloat($designation.data('fee')) || 0;

		toggleTradeSection();

		// Registration card selected
		var cardFee = ($('input[name="registration_card"]:checked').val() == '1') ?
			parseFloat(RATE_CONFIG.cardFee) :
			0;

		// Delivery fee based on selected option
		var deliveryType = $('input[name="delivery_card"]:checked').val();
		var delFee = 0;

		if (deliveryType == '1') {
			// Delivery By Registered Post (Mail)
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

		$('#checkout_category').text($designation.data('title') || '');
		$('#disp_cat_fee').text('R' + catFee.toFixed(2));
		$('#disp_card_fee').text('R' + cardFee.toFixed(2));
		$('#disp_del_fee').text('R' + delFee.toFixed(2));
		$('#disp_sub_total').text('R' + subTotal.toFixed(2));
		$('#disp_vat').text('R' + vat.toFixed(2));
		$('.disp_total').text('R' + total.toFixed(2));

		$('#total_amount').val(total.toFixed(2));

		// R0.00 applications are submitted without PayFast
		$('#make-payment').text(total <= 0 ? 'Submit application' : 'Make payment');
		$('#checkout_payment_note').prop('hidden', total <= 0);
		$('#btnVerifyMobileOtp').html(total <= 0 ? 'Verify Mobile &amp; Submit Application' : 'Verify Mobile &amp; Proceed to Payment');
	}

	function toggleDeliveryMethod() {
		if ($('#registration_card_1').is(':checked')) {
			$('#delivery-options').prop('hidden', false);

			// Select default delivery method if none is selected
			if (!$('input[name="delivery_card"]:checked').length) {
				$('#delivery_card_3').prop('checked', true);
			}
		} else {
			$('#delivery-options').prop('hidden', true);

			// Clear delivery selection when Physical Card is No
			$('input[name="delivery_card"]').prop('checked', false);
		}
	}

	// Checkout is enabled once the documents are confirmed and the declaration accepted
	function checkSubmitEligibility() {
		var ok = $('#coc_terms').val() == '1' && $('#declaration').is(':checked');
		if (!isSubmitting) {
			$('#btnSubmitApp').prop('disabled', !ok);
		}
	}

	function selectedCompanyName() {
		var compName = $('#company_details option:selected').val() ? $('#company_details option:selected').text().trim() : '';
		if (compName === 'Select your Company Details' || compName === 'Select Company') {
			compName = '';
		}
		return compName;
	}

	// Invoice to be raised in: Applicant (1) or Company (2)
	function billingdetailsbox(value) {
		if (value == '2') {
			$('#company-fields').prop('hidden', false);
			$('#employment_details, #employement_status').val('1');

			var compName = selectedCompanyName();
			$('#company_name').val(compName);
			$('#billing_name').val(compName);
		} else {
			$('#company-fields').prop('hidden', true);
			$('#employment_details, #employement_status').val('2');

			$('#company_details').val('').trigger('change.select2');
			$('#company_details').removeClass('error_class_1 error');
			$('#company_details-error').remove();
			$('#company_name').val('');
			$('#billing_name').val(($('#name').val() + ' ' + $('#surname').val()).trim());
		}
		$('#billing_email').val($('#email').val().trim());
	}

	// Electronic acceptance fields follow the applicant details
	function syncSignature() {
		$('#declaration_name').val(($.trim($('#name').val()) + ' ' + $.trim($('#surname').val())).trim());
		$('#declaration_idno').val($.trim($('#idcard').val()));
	}

	function toggleDisability() {
		if ($('#has_disability_1').is(':checked')) {
			$('#disability-details').prop('hidden', false);
			$('#disability').val($('#disability_type').val());
		} else {
			$('#disability-details').prop('hidden', true);
			$('#disability_type').val('').trigger('change.select2');
			$('#disability_type').removeClass('error_class_1 error');
			$('#disability_type-error').remove();
			$('#disability').val('9');
		}
	}

	// Billing address is copied from the physical address only when the switch is on
	function billingSameAsPhysical() {
		return $('#same_billing_chk').is(':checked');
	}

	// Postal (2) or billing (3) = physical: the fields are hidden and the physical values are posted instead
	function handlePostalCheckbox(element, n) {
		var same = (n == 3) ? billingSameAsPhysical() : element.is(':checked');
		var $address = $('input[name="address[' + n + '][address]"]');
		var $code = $('input[name="address[' + n + '][postal_code]"]');

		$(n == 3 ? '#billing-address-fields' : '#postal-fields').prop('hidden', same);
		if (n == 3) $('#is_billing_same_as_physical_hidden').val(same ? '1' : '0');

		if (same) {
			if (!$address.prop('readonly')) {
				$address.data('old-value', $address.val());
				$code.data('old-value', $code.val());
			}
			$address.prop('readonly', true).val($('input[name="address[1][address]"]').val());
			$code.prop('readonly', true).val($('input[name="address[1][postal_code]"]').val());

			$.each(['province', 'city', 'suburb'], function(i, part) {
				var $select = $('#' + part + n);
				var $temp = $('#' + part + n + '_temp');
				$select.prop('disabled', true).removeClass('error_class_1 error');
				$('#' + part + n + '-error').remove();
				if (!$temp.length) {
					$temp = $('<input type="hidden" id="' + part + n + '_temp" name="address[' + n + '][' + part + ']">').insertAfter($select);
				}
				$temp.val($('#' + part + '1').val());
			});
		} else {
			$address.prop('readonly', false).val($address.data('old-value') || '');
			$code.prop('readonly', false).val($code.data('old-value') || '');

			$.each(['province', 'city', 'suburb'], function(i, part) {
				$('#' + part + n).prop('disabled', false);
				$('#' + part + n + '_temp').remove();
			});
		}
	}

	// Upload tiles: show the uploaded file name and a tick
	function refreshDocNames() {
		$('.file-copy[data-doc]').each(function() {
			var key = $(this).data('doc');
			var $hidden = $('input[name="' + key + '"]');
			var value = $hidden.val();
			if (value !== $hidden.data('last-value')) {
				$hidden.data('original-name', $hidden.data('pending-name') || '');
			}
			$hidden.data('last-value', value).removeData('pending-name');
			$(this).text(value ? ($hidden.data('original-name') || value) : 'Choose file');
			$(this).closest('.document-upload').toggleClass('has-file', !!value);
		});
	}

	// Right-hand progress list, count and bar
	function filled(selector) {
		var v = $(selector).val();
		return v !== undefined && v !== null && $.trim(v) !== '';
	}

	function checked(name) {
		return $('input[name="' + name + '"]:checked').length > 0;
	}

	function updateProgress() {
		var status = {
			2: filled('#title') && filled('#name') && filled('#surname') && filled('#idcard') && filled('#dob') &&
				filled('#nationality') && filled('#gender') && filled('#racial') && filled('#homelanguage') && filled('#citizen') &&
				checked('has_disability') && ($('#has_disability_2').is(':checked') || filled('#disability_type')),
			3: filled('#mobile_phone') && filled('#email'),
			4: filled('input[name="address[1][address]"]') && filled('#province1') && filled('#city1') && filled('#suburb1') && filled('input[name="address[1][postal_code]"]'),
			5: $('#same_postal_chk').is(':checked') || (filled('input[name="address[2][address]"]') && filled('#province2') && filled('#city2') && filled('#suburb2') && filled('input[name="address[2][postal_code]"]')),
			6: checked('designation'),
			7: checked('registration_card') && ($('#registration_card_2').is(':checked') || checked('delivery_card')),
			8: checked('billing_type') && ($('#billing_type_1').is(':checked') || filled('#company_details')) &&
				(billingSameAsPhysical() || (filled('input[name="address[3][address]"]') && filled('#province3') && filled('#city3') && filled('#suburb3') && filled('input[name="address[3][postal_code]"]'))),
			9: filled('input[name="image1"]') && filled('input[name="image2"]') && (selectedDesignation() != '4' || filled('input[name="skill_attachment"]')),
			10: $('#coc_terms').val() == '1',
			11: $('#declaration').is(':checked') && filled('#declaration_name') && filled('#declaration_idno') && filled('#declaration_date')
		};

		var done = 0,
			total = 0;
		$.each(status, function(key, isDone) {
			total++;
			if (isDone) done++;
			var $a = $('#progress-list a[data-progress="' + key + '"]');
			$a.toggleClass('is-complete', !!isDone);
			$a.find('.progress-circle').text(isDone ? '✓' : '');
			$a.find('.sr-only').text(isDone ? ' — completed' : ' — incomplete');
		});
		$('#progress-count').text(done + ' of ' + total + ' sections complete');
		$('#application-completion').val(done);
		markEmptySelects();
	}

	// Grey "Select an option" text, as the design's select:required:invalid
	function markEmptySelects() {
		$('.application-flow .field select').each(function() {
			$(this).toggleClass('is-empty', !$(this).val());
		});
	}

	var isSubmitting = false;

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
		// Sync Billing Name with applicant name (when Applicant is selected)
		$('#name, #surname').on('input', function() {
			if ($('input[name="billing_type"]:checked').val() != '2') {
				$('#billing_name').val(($('#name').val() + ' ' + $('#surname').val()).trim());
			}
		});

		// Sync Billing Email with applicant email
		$('#email').on('input', function() {
			$('#billing_email').val($('#email').val().trim());
		});

		// Company selected for the invoice
		$('#company_details').on('change', function() {
			var compName = selectedCompanyName();
			if ($('input[name="billing_type"]:checked').val() == '2') {
				$('#company_name').val(compName);
				$('#billing_name').val(compName);
			} else {
				$('#company_name').val('');
			}
		});

		$(document).on('change', 'input[name="designation"], input[name="delivery_card"]', function() {
			updateFeeBreakdown();
		});

		$(document).on('change', 'input[name="registration_card"]', function() {
			toggleDeliveryMethod();
			updateFeeBreakdown();
		});

		$(document).on('change', 'input[name="billing_type"]', function() {
			billingdetailsbox($(this).val());
		});

		$(document).on('change', 'input[name="has_disability"]', function() {
			toggleDisability();
		});

		$('#disability_type').on('change', function() {
			if ($('#has_disability_1').is(':checked')) {
				$('#disability').val($(this).val());
			}
		});

		$('#name, #surname, #idcard').on('input change', syncSignature);
		syncSignature();

		// Searchable dropdowns, same as the previous form
		select2('#title, #gender, #racial, #nationality, #homelanguage, #citizen, #disability_type, #province1, #city1, #suburb1, #province2, #city2, #suburb2, #province3, #city3, #suburb3, #company_details');

		// The dropdowns sit inside <label class="field">: stop the label clicking the hidden select
		// (it opens the browser's own list), a click on the label text opens the select2 list instead
		$(document).on('click', '.application-flow label.field', function(e) {
			var $select = $(this).find('select.select2-hidden-accessible');
			if (!$select.length) return;
			e.preventDefault();
			if (!$(e.target).closest('.select2-container').length && !$select.prop('disabled')) {
				$select.select2('open');
			}
		});

		// Clear a dropdown's error as soon as a value is chosen
		$(document).on('change', '.application-flow .field select', function() {
			if ($(this).hasClass('error_class_1') && $('#pirbRegistrationForm').data('validator')) {
				$(this).valid();
			}
		});

		datepicker('.disableFuturedate');

		toggleDeliveryMethod();
		updateFeeBreakdown();
		checkSubmitEligibility();
		billingdetailsbox($('input[name="billing_type"]:checked').val() || '1');
		toggleDisability();

		// Size check runs before the shared fileupload() handlers (bound below)
		$(document).on('change', '.photo_file, .document_file, .trade_certificate_file, .experience_proof_file', function(e) {
			var file = this.files && this.files[0];
			if (!file) return;
			if (file.size > MAX_UPLOAD_BYTES) {
				e.stopImmediatePropagation();
				$(this).val('');
				alert('The file is larger than 5 MB. Please choose a smaller file.');
				return false;
			}
			$(this).closest('.upload-wrap').find('input[type="hidden"]').data('pending-name', file.name);
		});

		// File uploads using existing system fileupload helper
		var uploadDir = (userid && userid != '') ? ("./assets/uploads/plumber/" + userid + "/") : "./assets/uploads/plumber/temp/";
		fileupload([".document_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.document', '', filepath, pdfimg]);
		fileupload([".photo_file", uploadDir, ['jpg', 'jpeg', 'png', 'webp']], ['.photo', '', filepath, pdfimg]);
		fileupload([".trade_certificate_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.skill_attachment', '', filepath, pdfimg]);
		fileupload([".experience_proof_file", uploadDir, ['jpg', 'jpeg', 'png', 'pdf']], ['.experience_proof', '', filepath, pdfimg]);

		// After each upload request: show the file name and re-check the field
		$(document).ajaxComplete(function(event, xhr, settings) {
			if (typeof markEmptySelects === 'function') markEmptySelects();
			if (settings && settings.url && settings.url.indexOf('ajaxfileupload') !== -1) {
				refreshDocNames();
				$('input[name="image1"], input[name="image2"], input[name="skill_attachment"]').each(function() {
					if ($(this).val() !== '') $(this).valid();
				});
				updateProgress();
			}
		});


		citysuburb(['#province1', '#city1', '#suburb1'], ['<?php echo $city1; ?>', '<?php echo $suburb1; ?>'], ['#addcity1', '#addcitysubmit1', '#addsuburb1', '#addsuburbsubmit1']);
		citysuburb(['#province2', '#city2', '#suburb2'], ['<?php echo $city2; ?>', '<?php echo $suburb2; ?>'], ['#addcity2', '#addcitysubmit2', '#addsuburb2', '#addsuburbsubmit2']);
		citysuburb(['#province3', '#city3', '#suburb3'], ['<?php echo $city3; ?>', '<?php echo $suburb3; ?>'], ['#addcity3', '#addcitysubmit3', '#addsuburb3', '#addsuburbsubmit3']);

		// Physical to Postal Address Copying
		$('#same_postal_chk').on('change', function() {
			handlePostalCheckbox($(this), 2);
		});

		if ($('#same_postal_chk').is(':checked')) {
			handlePostalCheckbox($('#same_postal_chk'), 2);
		}

		// Physical to Billing Address Copying
		$('#same_billing_chk').on('change', function() {
			handlePostalCheckbox($(this), 3);
		});

		if (billingSameAsPhysical()) {
			handlePostalCheckbox($('#same_billing_chk'), 3);
		}

		$('#nationality').on('change', function() {
			$('#idcard').valid();
		});

		$('#dob').on('change', function() {
			$('#idcard').valid();
		});

		$(document).on('click change keyup', 'input[name="address[1][address]"], input[name="address[1][postal_code]"], #province1, #city1, #suburb1', function() {

			if ($('#same_postal_chk').is(':checked')) {
				handlePostalCheckbox($('#same_postal_chk'), 2);
			}
			if (billingSameAsPhysical()) {
				handlePostalCheckbox($('#same_billing_chk'), 3);
			}
		});

		$('#declaration').on('change', function() {
			checkSubmitEligibility();
		});

		// "I have read and understood both documents" toggle
		$('#confirm-documents').on('click', function() {
			var pressed = $(this).attr('aria-pressed') !== 'true';
			$(this).attr('aria-pressed', pressed ? 'true' : 'false');
			$(this).find('.document-confirm-mark').text(pressed ? '\u2713' : '');
			$('#coc_terms').val(pressed ? '1' : '');
			if ($('#pirbRegistrationForm').data('validator')) $('#coc_terms').valid();
			checkSubmitEligibility();
			updateProgress();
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
				has_disability: {
					required: true
				},
				disability_type: {
					required: function() {
						return $('#has_disability_1').is(':checked');
					}
				},
				image1: {
					required: true
				},
				image2: {
					required: true
				},
				designation: {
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
				billing_type: {
					required: true
				},
				company_details: {
					required: function() {
						return $('input[name="billing_type"]:checked').val() == "2";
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

				'address[2][address]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[3][address]': {
					required: function() {
						return !billingSameAsPhysical();
					}
				},
				'address[2][suburb]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[3][suburb]': {
					required: function() {
						return !billingSameAsPhysical();
					}
				},
				'address[2][city]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[3][city]': {
					required: function() {
						return !billingSameAsPhysical();
					}
				},
				'address[2][province]': {
					required: function() {
						return !$('#same_postal_chk').is(':checked');
					}
				},
				'address[3][province]': {
					required: function() {
						return !billingSameAsPhysical();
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
				'address[3][postal_code]': {
					required: function() {
						return !billingSameAsPhysical();
					},
					number: true,
					maxlength: 4,
					minlength: 4
				},
				skill_attachment: {
					required: function() {
						return selectedDesignation() == '4';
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
					newEmailValidation: true
				},
				coc_terms: {
					required: true
				},
				declaration: {
					required: true
				},
				declaration_name: {
					required: true
				},
				declaration_idno: {
					required: true
				},
				declaration_date: {
					required: true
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
					required: "South African / Residential status field is required."
				},
				has_disability: {
					required: "Please answer the disability question."
				},
				disability_type: {
					required: "Please select the type of disability."
				},
				image1: {
					required: "ID / Passport copy is required."
				},
				image2: {
					required: "Photo ID is required."
				},
				designation: {
					required: "Please choose a registration category."
				},
				registration_card: {
					required: "Registration Card field is required."
				},
				delivery_card: {
					required: "Delivery method is required."
				},
				billing_type: {
					required: "Please choose who the invoice is raised in."
				},
				company_details: {
					required: "Please select company."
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
					required: "Area code field is required.",
					number: "Numbers Only.",
					maxlength: "Please enter 4 number.",
					minlength: "Please enter 4 number"
				},
				'address[2][address]': {
					required: "Street address field is required."
				},
				'address[3][address]': {
					required: "Street address field is required."
				},
				'address[2][suburb]': {
					required: "Suburb field is required."
				},
				'address[3][suburb]': {
					required: "Suburb field is required."
				},
				'address[2][city]': {
					required: "City field is required."
				},
				'address[3][city]': {
					required: "City field is required."
				},
				'address[2][province]': {
					required: "Province field is required."
				},
				'address[3][province]': {
					required: "Province field is required."
				},
				'address[2][postal_code]': {
					required: "Area code field is required.",
					number: "Numbers only.",
					maxlength: "Please enter 4 digits.",
					minlength: "Please enter 4 digits."
				},
				'address[3][postal_code]': {
					required: "Area code field is required.",
					number: "Numbers only.",
					maxlength: "Please enter 4 digits.",
					minlength: "Please enter 4 digits."
				},
				skill_attachment: {
					required: "Trade Certificate file is required."
				},
				mobile_phone: {
					required: "Mobile phone field is required.",
					remote: "Mobile Number is already used by another user."
				},
				email: {
					required: "Email field is required.",
					email: "Please Enter Valid Mail",
					remote: "Email already exists."
				},
				coc_terms: {
					required: "Please confirm that you have read and understood both documents."
				},
				declaration: {
					required: "Please accept the declarations."
				},
				declaration_name: {
					required: "Complete your first name/s and surname in Applicant details."
				},
				declaration_idno: {
					required: "Complete your ID / Passport number in Applicant details."
				},
				declaration_date: {
					required: "Date is required."
				}
			}, {
				ignore: []
			}
		);

		// Errors for radio cards, checkboxes and uploads go to their own holders
		var regValidator = $('#pirbRegistrationForm').data('validator');
		if (regValidator) {
			var defaultPlacement = regValidator.settings.errorPlacement;
			regValidator.settings.errorPlacement = function(error, element) {
				var target = element.attr('data-error-target');
				if (target) {
					$(target).empty().append(error);
				} else if (element.closest('.upload-wrap').length) {
					element.closest('.upload-wrap').append(error);
				} else if (element.closest('.toggle').length) {
					element.closest('.toggle').after(error);
				} else if (element.closest('.field').length) {
					element.closest('.field').append(error);
				} else {
					defaultPlacement(error, element);
				}
			};
		}

		refreshDocNames();
		updateProgress();
		$('#pirbRegistrationForm').on('input change', updateProgress);

		// Progress list: scroll to the section without adding #section-N to the URL,
		// keeping the heading clear of the fixed portal header
		$('#progress-list').on('click', 'a[href^="#section-"]', function(e) {
			var target = document.getElementById(this.getAttribute('href').substring(1));
			if (!target) return;
			e.preventDefault();
			var header = document.querySelector('.hearder-main');
			var offset = (header ? header.getBoundingClientRect().bottom : 0) + 16;
			window.scrollTo({
				top: target.getBoundingClientRect().top + window.pageYOffset - offset,
				behavior: 'smooth'
			});
			target.focus({
				preventScroll: true
			});
		});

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

		// OTP popups (native <dialog>)
		var otpContinuing = false;

		function openOtpDialog(id) {
			var dialog = document.getElementById(id);
			otpContinuing = false;
			// Already open when the OTP is resent
			if (!dialog.open) dialog.showModal();
			$('#' + id + ' .otp-input').trigger('focus');
		}

		function closeOtpDialog(id) {
			otpContinuing = true;
			document.getElementById(id).close();
		}

		$('.otp-dialog').on('close', function() {
			// Closing without verifying (x, Esc) returns to the form
			if (!otpContinuing) resetSubmitButton();
		});

		function triggerEmailOtp() {
			var email = $('#email').val();
			$('#otpemail').text(email);
			$('#email_otp_input').val('');
			$('#email_otp_err').text('');
			startEmailCooldown(30);
			openOtpDialog('emailOtpModal');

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
			openOtpDialog('mobileOtpModal');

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
						resetSubmitButton();
						alert(payRes.message || 'Unable to initialize application submission. Please try again.');
					}
				},
				error: function() {
					alert('Application processing failed. Please try again.');
				}
			});
		}

		function resetSubmitButton() {
			isSubmitting = false;
			$('#btnSubmitApp').html(getSubmitBtnHtml());
			checkSubmitEligibility();
		}

		// Checkout popup (native <dialog>)
		var checkoutDialog = document.getElementById('checkoutDialog');
		var checkoutContinuing = false;

		function openCheckout() {
			updateFeeBreakdown();
			checkoutContinuing = false;
			$('#btnSubmitApp').html(getSubmitBtnHtml());
			if (checkoutDialog && typeof checkoutDialog.showModal === 'function') {
				checkoutDialog.showModal();
			} else {
				// Browsers without <dialog> support continue straight to verification
				checkoutContinuing = true;
				triggerEmailOtp();
			}
		}

		if (checkoutDialog) {
			// Closing without "Make payment" (x, Back, Esc) returns to the form
			checkoutDialog.addEventListener('close', function() {
				if (!checkoutContinuing) {
					resetSubmitButton();
				}
			});
		}

		$('#close-dialog, #back-to-application').on('click', function() {
			checkoutDialog.close();
		});

		// Registration rates and card fees popups
		/* 02-12-2026: rates popup off until client confirmation (the link opens the pricing PDF)
		$('#view-registration-rates').on('click', function(e) {
			e.preventDefault();
			document.getElementById('ratesDialog').showModal();
		});
		*/

		/* 02-12-2026: card fees popup off until client confirmation (the link opens the pricing PDF)
		$('#view-card-fees').on('click', function(e) {
			e.preventDefault();
			document.getElementById('cardFeesDialog').showModal();
		});
		*/

		$('.application-flow').on('click', '.dialog-close, .dialog-close-btn', function() {
			this.closest('dialog').close();
		});

		$('#make-payment').on('click', function() {
			checkoutContinuing = true;
			checkoutDialog.close();
			$('#btnSubmitApp').html('<i class="fa fa-spinner fa-spin mr-2"></i>&nbsp;Processing...');
			triggerEmailOtp();
		});

		// Submit Application Click
		$('#btnSubmitApp').on('click', function() {

			if (isSubmitting) {
				return false;
			}

			if (billingSameAsPhysical()) {
				handlePostalCheckbox($('#same_billing_chk'), 3);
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
				.html('<i class="fa fa-spinner fa-spin mr-2"></i>&nbsp; Validating...');

			$.ajax({
				url: '<?php echo base_url("plumber/registration/index/validate_data"); ?>',
				type: 'POST',
				data: $('#pirbRegistrationForm').serialize(),
				dataType: 'json',

				success: function(valRes) {

					if (valRes.status != '1') {

						// Validation failed, allow user to correct the form
						resetSubmitButton();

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

					// Validation successful: show the checkout summary.
					// The button stays disabled while the popup is open.
					openCheckout();
				},

				error: function() {

					// AJAX validation failed due to server/network error.
					// Allow retry.
					resetSubmitButton();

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
					if (res.status == '1') {
						closeOtpDialog('emailOtpModal');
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
					if (res.status == '1') {
						closeOtpDialog('mobileOtpModal');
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

			$('.application-flow').show();

			$('html, body').animate({
				scrollTop: $('#pirbRegistrationForm').offset().top - 20
			}, 500);

		});
	});
</script>
