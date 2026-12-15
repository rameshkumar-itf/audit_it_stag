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

//$is_postal_same_as_physical = (isset($result['is_postal_same_as_physical']) && ($result['is_postal_same_as_physical'] == '1')) ? $result['is_postal_same_as_physical'] : (empty($result) ? '1' : '');

$is_postal_same_as_physical = (isset($result['is_postal_same_as_physical']) && ($result['is_postal_same_as_physical'] == '1')) ? $result['is_postal_same_as_physical'] :'';


$billingaddress 		= isset($result['billingaddress']) ? explode('@-@', $result['billingaddress']) : [];
$addressid3 			= isset($billingaddress[0]) ? $billingaddress[0] : '';
$address3				= isset($result['address'][3]['address']) ? $result['address'][3]['address'] : (isset($billingaddress[2]) ? $billingaddress[2] : '');
$suburb3 				= isset($result['address'][3]['suburb']) ? $result['address'][3]['suburb'] : (isset($billingaddress[3]) ? $billingaddress[3] : '');
$city3 					= isset($result['address'][3]['city']) ? $result['address'][3]['city'] : (isset($billingaddress[4]) ? $billingaddress[4] : '');
$province3 				= isset($result['address'][3]['province']) ? $result['address'][3]['province'] : (isset($billingaddress[5]) ? $billingaddress[5] : '');
$postalcode3 			= isset($result['address'][3]['postal_code']) ? $result['address'][3]['postal_code'] : (isset($billingaddress[6]) ? $billingaddress[6] : '');
// $is_billing_same_as_physical = (isset($result['is_billing_same_as_physical']) && ($result['is_billing_same_as_physical'] == '1')) ? $result['is_billing_same_as_physical'] : (empty($result) ? '1' : '');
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

// skill_attachment = Trade certificate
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

	#province2_display,
	#city2_display,
	#suburb2_display,
	#province3_display,
	#city3_display,
	#suburb3_display {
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
		font-size: 12px !important;
		font-weight: 500 !important;
		opacity: 1;
	}

	.cursor-pointer {
		cursor: pointer;
	}

	/* ===== Design polish v3: full-width stacked cards ===== */
	:root {
		--pirb-blue: #1264b3;
		--pirb-ink: #263238;
		--pirb-muted: #78909c;
		--pirb-line: #e3e8ec;
		--pirb-bg: #f7f9fb;
		--pirb-radius: 10px;
	}

	/* ---- Cards ---- */
	.reg-card {
		background: #fff;
		border: 1px solid var(--pirb-line);
		border-radius: var(--pirb-radius);
		box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
		margin-bottom: 1.25rem;
	}

	.reg-card__head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		padding: .9rem 1.5rem;
		border-bottom: 1px solid var(--pirb-line);
	}

	.reg-card__title {
		margin: 0;
		font-size: 1rem;
		font-weight: 700;
		color: var(--pirb-ink);
		display: flex;
		align-items: center;
	}

	.reg-card__title::before {
		width: 4px;
		height: 18px;
		margin-right: 10px;
		border-radius: 2px;
		background: var(--pirb-blue);
	}

	.reg-card__body {
		padding: 1.5rem;
	}

	.reg-card__body .form-group {
		margin-bottom: 1.25rem;
	}

	.reg-section+.reg-section {
		margin-top: 1.5rem;
		padding-top: 1.5rem;
		border-top: 1px dashed var(--pirb-line);
	}

	.reg-section__head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		margin-bottom: 1rem;
	}

	.reg-section__title {
		margin: 0;
		font-size: .8rem;
		font-weight: 700;
		letter-spacing: .05em;
		text-transform: uppercase;
		color: var(--pirb-muted);
	}

	.reg-section__head .custom-control {
		margin: 0;
	}

	.reg-section__head .custom-control-label {
		font-size: 12px;
		font-weight: 600;
		white-space: nowrap;
		line-height: 1.7;
	}

	/* ---- Labels & inputs ---- */
	.reg-card .fieldset-input>label,
	.reg-card .fieldset-input2>label,
	.reg-card .form-group>label,
	.reg-card .custom-form-label {
		font-family: inherit !important;
		font-size: 12.5px !important;
		font-weight: 600 !important;
		color: #455a64 !important;
		margin-bottom: 6px;
		display: block;
	}

	/* .reg-card .form-control,
	.reg-card .select2-container--default .select2-selection--single {
		height: 40px;
		border: 1px solid #cfd8dc;
		border-radius: 8px;
		font-size: 13px;
		background: #fff;
	} */

	.reg-card .form-control::placeholder {
		color: #a7b4bb;
	}

	.reg-card .form-control:focus {
		border-color: var(--pirb-blue);
		box-shadow: 0 0 0 3px rgba(18, 100, 179, .12);
	}

	.reg-card .select2-container .select2-selection--single .select2-selection__rendered {
		line-height: 38px;
		font-size: 13px;
	}

	.reg-card .select2-container--default .select2-selection--single .select2-selection__arrow {
		height: 38px;
	}

	.reg-card .select2-container {
		width: 100% !important;
	}

	/* ---- Radios as pills ---- */
	.reg-card .form-group .custom-control-inline {
		margin-right: .5rem;
		padding: 0;
	}

	.reg-card .form-group .custom-control-inline .custom-control-label {
		padding: 7px 14px 7px 32px;
		border: 1px solid #cfd8dc;
		border-radius: 999px;
		font-size: 13px;
		font-weight: 500;
		cursor: pointer;
		background: #fff;
		transition: all .15s;
	}

	.reg-card .form-group .custom-control-inline .custom-control-label::before,
	.reg-card .form-group .custom-control-inline .custom-control-label::after {
		left: 10px;
		top: 9px;
	}

	.reg-card .form-group .custom-control-inline .custom-control-input:checked~.custom-control-label {
		border-color: var(--pirb-blue);
		background: #eaf4ff;
		color: var(--pirb-blue);
		font-weight: 600;
	}

	/* ---- Procedure list & declarations in two columns ---- */
	.reg-steps {
		list-style: none;
		margin: 0;
		padding: 0;
	}

	.reg-steps li {
		break-inside: avoid;
		font-size: 13px;
		color: #546e7a;
		padding: 3px 0;
	}

	.reg-decl {
		column-count: 2;
		column-gap: 2.5rem;
	}

	.reg-decl .custom-control {
		break-inside: avoid;
		margin-bottom: .75rem;
	}

	.reg-decl .custom-control-label {
		font-size: 13px;
		color: #455a64;
		line-height: 1.45;
	}

	/* ---- Upload tiles: thumbnail left, text + dropzone right ---- */
	.dropzone-previews2>.upload {
		display: grid;
		grid-template-columns: 64px 1fr;
		column-gap: 14px;
		row-gap: 6px;
		align-items: center;
		padding: 12px;
		border: 1px solid var(--pirb-line);
		border-radius: var(--pirb-radius);
		background: var(--pirb-bg);
	}

	.dropzone-previews2>.upload>img {
		grid-row: 1 / span 2;
		width: 64px !important;
		height: 64px;
		object-fit: cover;
		border-radius: 8px;
		margin: 0 !important;
		background: #fff;
	}

	.dropzone-previews2>.upload>span.d-block {
		margin: 0 !important;
		line-height: 1.3;
		font-size: 12px;
	}

	.file-dropzone {
		padding: 10px;
		border-width: 1.5px;
		font-size: 12px;
		background: #fff;
	}

	.file-dropzone .dz-message span {
		color: var(--pirb-blue);
		font-weight: 600;
		text-decoration: underline;
	}

	/* ---- Fee breakdown ---- */
	.total-value {
		background: var(--pirb-bg) !important;
		border-radius: var(--pirb-radius) !important;
	}

	.total-value th {
		text-align: left !important;
		font-weight: 500;
		color: #546e7a;
	}

	.total-value td {
		text-align: right !important;
		font-variant-numeric: tabular-nums;
	}

	.total-value tr.font-weight-bold th,
	.total-value tr.font-weight-bold td {
		color: var(--pirb-ink);
		font-weight: 700;
	}

	/* ---- Payment received ---- */
	.pay-card {
		border: 1px solid var(--pirb-line);
		border-radius: var(--pirb-radius);
		height: 100%;
		overflow: hidden;
	}

	.pay-card__head {
		background: #eaf4ff;
		color: var(--pirb-blue);
		font-weight: 700;
		padding: .65rem 1rem;
		border-bottom: 1px solid var(--pirb-line);
	}

	.pay-card__body {
		padding: 1rem;
	}

	.pay-opts .custom-control {
		display: block;
		margin: 0 0 8px;
		padding: 0;
	}

	.pay-opts .custom-control-label {
		display: block;
		padding: 11px 14px 11px 40px;
		border: 1px solid var(--pirb-line);
		border-radius: 8px;
		background: #fff;
		font-size: 13px;
	}

	.pay-opts .custom-control-label::before,
	.pay-opts .custom-control-label::after {
		left: 14px;
		top: 13px;
	}

	.pay-opts #payment_received_yes:checked~label {
		border-color: #28a745;
		background: #f1fbf4;
	}

	.pay-opts #payment_received_no:checked~label {
		border-color: #f0ad4e;
		background: #fff8ec;
	}

	/* ---- Sticky action bar ---- */
	.reg-actionbar {
		position: sticky;
		bottom: 0;
		z-index: 50;
		display: flex;
		align-items: center;
		gap: 16px;
		flex-wrap: wrap;
		padding: 12px 20px;
		margin-top: 1rem;
		background: #fff;
		border: 1px solid var(--pirb-line);
		border-radius: var(--pirb-radius);
		box-shadow: 0 -4px 16px rgba(16, 24, 40, .08);
	}

	.reg-actionbar__info {
		flex: 1 1 260px;
		font-size: 12px;
		color: var(--pirb-muted);
	}

	.reg-actionbar__total {
		display: flex;
		flex-direction: column;
		align-items: flex-end;
		line-height: 1.2;
	}

	.reg-actionbar__total span {
		font-size: 11px;
		color: var(--pirb-muted);
		text-transform: uppercase;
		letter-spacing: .05em;
	}

	.reg-actionbar__total strong {
		font-size: 1.3rem;
		color: var(--pirb-blue);
	}

	#btnSubmitApp {
		border-radius: 8px;
		letter-spacing: .4px;
		padding: 10px 22px;
	}

	@media (max-width: 767px) {

		.reg-steps,
		.reg-decl {
			column-count: 1;
		}

		.reg-card__body {
			padding: 1rem;
		}

		.reg-actionbar {
			position: static;
		}
	}
</style>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Manually Register Plumber</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>">Home</a></li>
				<li class="breadcrumb-item"><a href="<?php echo base_url('admin/plumber/index/pending'); ?>">Pending Plumbers</a></li>
				<li class="breadcrumb-item active">Manually Register Plumber</li>
			</ol>
		</div>
	</div>
</div>

<?php echo isset($notification) ? $notification : ''; ?>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">

				<div class="d-flex justify-content-between align-items-center mb-3">
					<h4 class="card-title mb-0">Manual Plumber Registration Form</h4>
					<a href="<?php echo base_url('admin/plumber/index/pending'); ?>" class="btn btn-secondary btn-sm">
						<i class="fa fa-arrow-left mr-1"></i> Back to Pending Plumbers
					</a>
				</div>
				<hr class="mt-2 mb-4">

				<form id="pirbRegistrationForm" class="form-horizontal audit-registration" action="<?php echo base_url('admin/plumber/index/manual_registration_save'); ?>" method="post" enctype="multipart/form-data">
					<input type="hidden" name="is_new_form" value="1">
					<input type="hidden" name="usersdetailid" id="usersdetailid" value="<?php echo $usersdetailid; ?>">
					<input type="hidden" name="usersplumberid" id="usersplumberid" value="<?php echo $usersplumberid; ?>">

					<!-- Registration procedure -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">Registration Procedure</h5>
						</div>
						<div class="reg-card__body">
							<ul class="reg-steps">
								<li><i class="fa fa-check text-success mr-2"></i> This is the official PIRB manual registration portal.</li>
								<li><i class="fa fa-check text-success mr-2"></i> Ensure all relevant documents and supporting certificates are uploaded.</li>
								<li><i class="fa fa-check text-success mr-2"></i> Mark payment status appropriately (Paid or Unpaid).</li>
								<li><i class="fa fa-check text-success mr-2"></i> Institution/employer qualification details will be verified by PIRB.</li>
								<li><i class="fa fa-check text-success mr-2"></i> Plumber will receive confirmation email with application and invoice PDF.</li>
								<li><i class="fa fa-check text-success mr-2"></i> Plumber must complete the free PIRB LMS induction course.</li>
							</ul>
						</div>
					</div>

					<!-- Applicant details -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">Applicant Details</h5>
						</div>
						<div class="reg-card__body">
							<div class="row">
								<div class="col-lg-8">
									<div class="row">
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>Title <span class="text-danger">*</span></label>
												<?php echo form_dropdown('title', $titlesign, $titleid, ['id' => 'title', 'class' => 'form-control select2', 'data-placeholder' => 'Select title', 'required' => 'required']); ?>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>First Name <span class="text-danger">*</span></label>
												<input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" placeholder="Enter first name" required>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>Last Name <span class="text-danger">*</span></label>
												<input type="text" class="form-control" id="surname" name="surname" value="<?php echo $surname; ?>" placeholder="Enter surname" required>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>Date of Birth <span class="text-danger">*</span></label>
												<div class="input-group">
													<input type="text" class="form-control disableFuturedate" id="dob" name="dob" value="<?php echo $dob; ?>" placeholder="Select date of birth" required>
													<span class="input-group-text"><i class="fa fa-calendar-check"></i></span>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>Home Language <span class="text-danger">*</span></label>
												<?php echo form_dropdown('homelanguage', $homelanguage, $homelanguageid, ['id' => 'homelanguage', 'class' => 'form-control select2', 'data-placeholder' => 'Select Home Language', 'required' => 'required']); ?>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>ID/Passport Number</label>
												<input type="text" class="form-control" id="idcard" name="idcard" value="<?php echo $idcard; ?>" placeholder="Enter ID or Passport Number">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>Mobile Number <span class="text-danger">*</span></label>
												<input type="text" class="form-control" id="mobile_phone" name="mobile_phone" value="<?php echo $mobilephone; ?>" placeholder="Enter Mobile Number" required>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group fieldset-input">
												<label>Email Address <span class="text-danger">*</span></label>
												<input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" placeholder="Enter email address" required>
											</div>
										</div>
									</div>
								</div>

								<div class="col-lg-4">
									<div class="form-group fieldset-input">
										<label>Applicant Photo <span class="text-danger">*</span></label>
										<div class="upload">
											<div class="custom-upload">
												<div class="images">
													<div class="dropzone-previews2" id="preview-template2">
														<div class="upload">
															<img id="photo_preview" class="photo_image mb-2" src="<?php echo $photoPreview; ?>">
															<span class="d-block small text-muted mb-2">Upload recent clear head-and-shoulders photo.</span>
															<div class="upload dropzone dropzone-default dropzone-success dz-clickable2 file-dropzone" id="file_dropzone2">
																<div class="dz-message needsclick small">
																	Drop photo here or <span>Browse</span>
																</div>
																<input type="file" id="file_2" name="file_2" class="photo_file d-none" accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">
															</div>
														</div>
														<input type="hidden" name="image2" class="photo" value="<?php echo $file2; ?>">
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="form-group fieldset-input">
										<label>ID / Passport Document <span class="text-danger">*</span></label>
										<div class="upload">
											<div class="custom-upload">
												<div class="images">
													<div class="dropzone-previews2" id="preview-template1">
														<div class="upload">
															<img class="document_image mb-2" src="<?php echo $documentPreview; ?>">
															<span class="d-block small text-muted mb-2">Upload clear copy of ID or Passport.</span>
															<div class="upload dropzone dropzone-default dropzone-success dz-clickable2 file-dropzone" id="file_dropzone1">
																<div class="dz-message needsclick small">
																	Drop document here or <span>Browse</span>
																</div>
																<input type="file" id="file_1" name="file_1" class="document_file d-none" accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">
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

							<div class="alert-info py-2 px-3 small mb-0">
								<i class="fa fa-info-circle mr-1"></i> The mobile number and email address will be used as the primary contact details for PIRB communications.
							</div>
						</div>
					</div>

					<!-- Registration category & card -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">Registration Category &amp; Card</h5>
						</div>
						<div class="reg-card__body">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group fieldset-input2">
										<label>Registration Category / Designation <span class="text-danger">*</span></label>
										<select class="form-select select2" id="designation" name="designation" data-placeholder="Select registration Category" required onchange="updateFeeBreakdown()">
											<option value="">Select registration Category</option>
											<?php if (isset($rates['23'])) { ?>
												<option value="1" data-fee="<?= htmlspecialchars((string)$rates['23']['amount'], ENT_QUOTES, 'UTF-8') ?>" <?php if ($designationid == '1') echo 'selected'; ?>>
													<?= htmlspecialchars($rates['23']['supplyitem'], ENT_QUOTES, 'UTF-8') ?> (R<?= number_format($rates['23']['amount'], 2) ?>)
												</option>
											<?php } ?>
											<?php if (isset($rates['3'])) { ?>
												<option value="2" data-fee="<?= htmlspecialchars((string)$rates['3']['amount'], ENT_QUOTES, 'UTF-8') ?>" <?php if ($designationid == '2') echo 'selected'; ?>>
													<?= htmlspecialchars($rates['3']['supplyitem'], ENT_QUOTES, 'UTF-8') ?> (R<?= number_format($rates['3']['amount'], 2) ?>)
												</option>
											<?php } ?>
											<?php if (isset($rates['4'])) { ?>
												<option value="3" data-fee="<?= htmlspecialchars((string)$rates['4']['amount'], ENT_QUOTES, 'UTF-8') ?>" <?php if ($designationid == '3') echo 'selected'; ?>>
													<?= htmlspecialchars($rates['4']['supplyitem'], ENT_QUOTES, 'UTF-8') ?> (R<?= number_format($rates['4']['amount'], 2) ?>)
												</option>
											<?php } ?>
											<?php if (isset($rates['6'])) { ?>
												<option value="4" data-fee="<?= htmlspecialchars((string)$rates['6']['amount'], ENT_QUOTES, 'UTF-8') ?>" <?php if ($designationid == '4') echo 'selected'; ?>>
													<?= htmlspecialchars($rates['6']['supplyitem'], ENT_QUOTES, 'UTF-8') ?> (R<?= number_format($rates['6']['amount'], 2) ?>)
												</option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group">
										<label class="custom-form-label d-block">Physical Registration Card?</label>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="registration_card" id="registration_card_1" value="1" class="custom-control-input" onchange="updateFeeBreakdown(); toggleDeliveryMethod();" <?php echo ($registrationcard == '1' || $registrationcard == '') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="registration_card_1">Yes</label>
										</div>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="registration_card" id="registration_card_2" value="2" class="custom-control-input" onchange="updateFeeBreakdown(); toggleDeliveryMethod();" <?php echo ($registrationcard == '2') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="registration_card_2">No</label>
										</div>
									</div>

									<div class="form-group" id="delivery_method_section">
										<label class="custom-form-label d-block">Method of Delivery</label>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="delivery_card" id="delivery_card_2" value="2" class="custom-control-input" onchange="updateFeeBreakdown()" <?php echo ($deliverycardid == '2') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="delivery_card_2">Courier</label>
										</div>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="delivery_card" id="delivery_card_3" value="3" class="custom-control-input" onchange="updateFeeBreakdown()" <?php echo ($deliverycardid == '3' || $deliverycardid == '') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="delivery_card_3">Collect at PIRB</label>
										</div>
									</div>
								</div>

								<div class="col-lg-6" id="trade_section_new">
									<div class="form-group fieldset-input">
										<label>Trade Certificate / Result / Proof of Training</label>
										<div class="upload">
											<div class="custom-upload">
												<div class="images">
													<div class="dropzone-previews2" id="preview-template3">
														<div class="upload">
															<img class="skill_attachment_image mb-2" src="<?php echo $tradePreview; ?>">
															<span class="d-block small text-muted mb-2">Upload plumbing trade certificate, trade result or proof of training.</span>
															<div class="upload dropzone dropzone-default dropzone-success dz-clickable2 file-dropzone" id="trade_file_dropzone">
																<div class="dz-message needsclick small">
																	Drop files here or <span>Browse</span>
																</div>
																<input type="file" class="trade_certificate_file d-none" id="trade_certificate_file_new" name="trade_certificate_file" accept=".jpg,.jpeg,.png,.pdf,.tiff,.tif,.webp">
															</div>
														</div>
														<input type="hidden" name="skill_attachment" class="skill_attachment" value="<?php echo $skill_attachment; ?>">
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="row mt-2">
								<div class="col-lg-6 mb-3 mb-lg-0">
									<div class="total-value p-3 rounded border h-100">
										<h6 class="font-weight-bold mb-3 text-dark">Fee Breakdown</h6>
										<table class="table table-borderless table-sm mb-0">
											<tbody>
												<tr>
													<th>Category Registration Fee:</th>
													<td class="text-right" id="disp_cat_fee">R0.00</td>
												</tr>
												<tr>
													<th>Registration Card:</th>
													<td class="text-right" id="disp_card_fee">R0.00</td>
												</tr>
												<tr>
													<th>Delivery Fee:</th>
													<td class="text-right" id="disp_del_fee">R0.00</td>
												</tr>
												<tr class="border-top">
													<th>Sub Total:</th>
													<td class="text-right" id="disp_sub_total">R0.00</td>
												</tr>
												<tr>
													<th>VAT (<?= (float)($settings['vat_percentage'] ?? 15) ?>%):</th>
													<td class="text-right" id="disp_vat">R0.00</td>
												</tr>
												<tr class="border-top font-weight-bold">
													<th class="h6 font-weight-bold mb-0">Total Amount:</th>
													<td class="text-right h6 font-weight-bold disp_total text-primary mb-0">R0.00</td>
												</tr>
											</tbody>
										</table>
										<input type="hidden" name="total_amount" id="total_amount" value="0.00">
									</div>
								</div>

								<div class="col-lg-6">
									<div class="pay-card">
										<div class="pay-card__head"><i class="fa fa-cash-register mr-1"></i> Payment Received Status</div>
										<div class="pay-card__body">
											<p class="text-muted small mb-3">
												Specify if the registration payment has already been received (e.g. Cash or EFT paid at PIRB office).
											</p>
											<label class="font-weight-bold text-dark d-block mb-2" style="font-size:13px;">
												Payment Received? <span class="text-danger">*</span>
											</label>
											<div class="pay-opts">
												<div class="custom-control custom-radio">
													<input type="radio" id="payment_received_yes" name="payment_received" value="1" class="custom-control-input" checked>
													<label class="custom-control-label font-weight-bold text-success cursor-pointer" for="payment_received_yes">
														<i class="fa fa-check-circle mr-1"></i> YES &mdash; Generate Invoice as Paid
													</label>
												</div>
												<div class="custom-control custom-radio">
													<input type="radio" id="payment_received_no" name="payment_received" value="0" class="custom-control-input">
													<label class="custom-control-label font-weight-bold text-warning cursor-pointer" for="payment_received_no">
														<i class="fa fa-clock mr-1"></i> NO &mdash; Generate Invoice as Unpaid
													</label>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- NLDR details -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">NLDR Details</h5>
						</div>
						<div class="reg-card__body">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label class="custom-form-label d-block">Gender <span class="text-danger">*</span></label>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="gender" id="gender_1" value="1" class="custom-control-input" <?php echo ($genderid == '1') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="gender_1">Male</label>
										</div>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="gender" id="gender_2" value="2" class="custom-control-input" <?php echo ($genderid == '2') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="gender_2">Female</label>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="custom-form-label d-block">Employment Status <span class="text-danger">*</span></label>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="employment_details" id="employment_details_2" value="2" class="custom-control-input" onchange="companydetailsbox(this.value)" <?php echo ($employmentdetailsid == '2' || $employmentdetailsid == '' || $employmentdetailsid == '0') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="employment_details_2">Unemployed</label>
										</div>
										<div class="custom-control custom-radio custom-control-inline">
											<input type="radio" name="employment_details" id="employment_details_1" value="1" class="custom-control-input" onchange="companydetailsbox(this.value)" <?php echo ($employmentdetailsid == '1') ? 'checked' : ''; ?>>
											<label class="custom-control-label" for="employment_details_1">Employed</label>
										</div>
										<input type="hidden" name="employement_status" id="employement_status" value="<?php echo ($employmentdetailsid == '1') ? '1' : '2'; ?>">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group fieldset-input">
										<label for="racial">Race / Ethnicity <span class="text-danger">*</span></label>
										<?php echo form_dropdown('racial', $racial, $racialid, ['id' => 'racial', 'class' => 'form-control select2', 'data-placeholder' => 'Select Race / Ethnicity', 'required' => 'required']); ?>
									</div>
								</div>

								<div class="col-md-6 companydetailsbox" style="<?php echo ($employmentdetailsid == '1') ? '' : 'display:none;'; ?>">
									<div class="form-group fieldset-input">
										<label for="company_details">Company Details <span class="text-danger">*</span></label>
										<?php echo form_dropdown('company_details', $company, $companydetailsid, ['id' => 'company_details', 'class' => 'form-select select2', 'data-placeholder' => 'Select Company Details']); ?>
										<input type="hidden" name="company_name" id="company_name" value="<?php echo htmlspecialchars($initialcompanyname, ENT_QUOTES, 'UTF-8'); ?>">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group fieldset-input">
										<label for="nationality">Nationality <span class="text-danger">*</span></label>
										<?php echo form_dropdown('nationality', $nationality_options, $nationality, ['id' => 'nationality', 'class' => 'form-control select2', 'data-placeholder' => 'Select Nationality', 'required' => 'required']); ?>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group fieldset-input">
										<label for="citizen">Citizenship / Residential Status <span class="text-danger">*</span></label>
										<?php echo form_dropdown('citizen', $citizen, $citizenid, ['id' => 'citizen', 'class' => 'form-control select2', 'data-placeholder' => 'Select Citizenship status', 'required' => 'required']); ?>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group fieldset-input">
										<label>Disability Declaration <span class="text-danger">*</span></label>
										<?php
										$none = [9 => $disability[9]];
										unset($disability[9]);
										$select = ['' => $disability['']];
										unset($disability['']);
										$disability = $select + $none + $disability;
										?>
										<?php echo form_dropdown('disability', $disability, $disabilityid, ['id' => 'disability', 'class' => 'form-select select2', 'data-placeholder' => 'Select Disability', 'required' => 'required']); ?>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Physical & postal address -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">Addresses</h5>
						</div>
						<div class="reg-card__body">
							<div class="reg-section">
								<div class="reg-section__head">
									<h6 class="reg-section__title">Physical Address</h6>
								</div>
								<input type="hidden" name="address[1][id]">
								<input type="hidden" name="address[1][type]" value="1">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group fieldset-input">
											<label>Street Name <span class="text-danger">*</span></label>
											<input type="text" class="form-control" name="address[1][address]" value="<?php echo $address1; ?>" placeholder="Enter Street Name" required>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group fieldset-input">
											<label>House Number</label>
											<input type="text" class="form-control" name="address[1][house]" value="<?php echo isset($result['address'][1]['house']) ? $result['address'][1]['house'] : ''; ?>" placeholder="House No.">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group fieldset-input">
											<label>Area Code <span class="text-danger">*</span></label>
											<input type="text" class="form-control" name="address[1][postal_code]" value="<?php echo $postalcode1; ?>" placeholder="Area Code" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>Province <span class="text-danger">*</span></label>
											<?php echo form_dropdown('address[1][province]', $province, $province1, ['id' => 'province1', 'class' => 'form-control select2', 'data-placeholder' => 'Select Province', 'required' => 'required']); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>City <span class="text-danger">*</span></label>
											<?php echo form_dropdown('address[1][city]', [], $city1, ['id' => 'city1', 'class' => 'form-control select2', 'data-placeholder' => 'Select City', 'required' => 'required']); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>Suburb <span class="text-danger">*</span></label>
											<?php echo form_dropdown('address[1][suburb]', [], $suburb1, ['id' => 'suburb1', 'class' => 'form-control select2', 'data-placeholder' => 'Select Suburb', 'required' => 'required']); ?>
										</div>
									</div>
								</div>
							</div>

							<div class="reg-section">
								<div class="reg-section__head">
									<h6 class="reg-section__title">Postal Address</h6>
									<div class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" id="same_postal_chk" name="is_postal_same_as_physical" value="1" <?php echo ($is_postal_same_as_physical == '1') ? 'checked' : ''; ?>>
										<label class="custom-control-label" for="same_postal_chk">Same as Physical address</label>
									</div>
								</div>
								<input type="hidden" name="address[2][id]">
								<input type="hidden" name="address[2][type]" value="2">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group fieldset-input">
											<label>Street Name</label>
											<input type="text" class="form-control" name="address[2][address]" value="<?php echo $address2; ?>" placeholder="Enter Street Name">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group fieldset-input">
											<label>House Number</label>
											<input type="text" class="form-control" name="address[2][house]" value="<?php echo isset($result['address'][2]['house']) ? $result['address'][2]['house'] : ''; ?>" placeholder="House No.">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group fieldset-input">
											<label>Area Code</label>
											<input type="text" class="form-control" name="address[2][postal_code]" value="<?php echo $postalcode2; ?>" placeholder="Area Code">
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>Province</label>
											<?php echo form_dropdown('address[2][province]', $province, $province2, ['id' => 'province2', 'class' => 'form-control select2', 'data-placeholder' => 'Select Province']); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>City</label>
											<?php echo form_dropdown('address[2][city]', [], $city2, ['id' => 'city2', 'class' => 'form-control select2', 'data-placeholder' => 'Select City']); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>Suburb</label>
											<?php echo form_dropdown('address[2][suburb]', [], $suburb2, ['id' => 'suburb2', 'class' => 'form-control select2', 'data-placeholder' => 'Select Suburb']); ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Billing -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">Billing</h5>
						</div>
						<div class="reg-card__body">
							<div class="reg-section">
								<div class="reg-section__head">
									<h6 class="reg-section__title">Billing Details</h6>
								</div>
								<div class="row">
									<div class="col-12" id="billing_entity_group" style="<?php echo ($employmentdetailsid == '1') ? '' : 'display:none;'; ?>">
										<div class="form-group">
											<label class="custom-form-label d-block">Billing Entity</label>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" name="billing_type" id="billing_type_1" value="1" class="custom-control-input" onchange="billingdetailsbox(this.value)" <?php echo ($billingtype == '1' || $billingtype == '' || $employmentdetailsid != '1') ? 'checked' : ''; ?>>
												<label class="custom-control-label" for="billing_type_1">Individual</label>
											</div>
											<div class="custom-control custom-radio custom-control-inline">
												<input type="radio" name="billing_type" id="billing_type_2" value="2" class="custom-control-input" onchange="billingdetailsbox(this.value)" <?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? 'checked' : ''; ?>>
												<label class="custom-control-label" for="billing_type_2">Company</label>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group fieldset-input mb-md-0">
											<label id="billing_name_label"><?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? 'Company Name' : 'Name of recipient'; ?></label>
											<input type="text" class="form-control" id="billing_name" name="billing_name" value="<?php echo htmlspecialchars($billingname, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? 'Company name' : 'Recipient name'; ?>" readonly>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group fieldset-input mb-md-0">
											<label>Email address of recipient</label>
											<input type="text" class="form-control" id="billing_email" name="billing_email" value="<?php echo htmlspecialchars($billingemail, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Email address" readonly>
										</div>
									</div>
									<div class="col-12 billing-company-fields" style="<?php echo ($billingtype == '2' && $employmentdetailsid == '1') ? '' : 'display:none;'; ?>">
										<div class="row mt-3">
											<div class="col-md-6">
												<div class="form-group fieldset-input mb-md-0">
													<label>Company Registration Number</label>
													<input type="text" class="form-control" id="reg_no" name="reg_no" value="<?php echo htmlspecialchars($regno, ENT_QUOTES, 'UTF-8'); ?>" placeholder="(optional)">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group fieldset-input mb-md-0">
													<label>VAT Number</label>
													<input type="text" class="form-control" id="vat_no" name="vat_no" value="<?php echo htmlspecialchars($vatno, ENT_QUOTES, 'UTF-8'); ?>" placeholder="(optional)">
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="reg-section">
								<div class="reg-section__head">
									<h6 class="reg-section__title">Billing Address</h6>
									<div class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" id="same_billing_chk" name="is_billing_same_as_physical" value="1" <?php echo ($is_billing_same_as_physical == '1') ? 'checked' : ''; ?>>
										<label class="custom-control-label" for="same_billing_chk">Same as Physical address</label>
									</div>
								</div>
								<input type="hidden" name="address[3][id]">
								<input type="hidden" name="address[3][type]" value="3">
								<input type="hidden" name="is_billing_same_as_physical_hidden" id="is_billing_same_as_physical_hidden" value="<?php echo ($is_billing_same_as_physical == '1') ? '1' : '0'; ?>">
								<div class="row">
									<div class="col-md-6">
										<div class="form-group fieldset-input">
											<label>Street name</label>
											<input type="text" class="form-control" name="address[3][address]" value="<?php echo $address3; ?>" placeholder="Enter Street Name">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group fieldset-input">
											<label>House Number</label>
											<input type="text" class="form-control" name="address[3][house]" value="<?php echo isset($result['address'][3]['house']) ? $result['address'][3]['house'] : ''; ?>" placeholder="House No.">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group fieldset-input">
											<label>Area Code</label>
											<input type="text" class="form-control" name="address[3][postal_code]" value="<?php echo $postalcode3; ?>" placeholder="Area Code">
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>Province</label>
											<?php echo form_dropdown('address[3][province]', $province, $province3, ['id' => 'province3', 'class' => 'form-control select2', 'data-placeholder' => 'Select Province']); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>City</label>
											<?php echo form_dropdown('address[3][city]', [], $city3, ['id' => 'city3', 'class' => 'form-control select2', 'data-placeholder' => 'Select City']); ?>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group fieldset-input mb-md-0">
											<label>Suburb</label>
											<?php echo form_dropdown('address[3][suburb]', [], $suburb3, ['id' => 'suburb3', 'class' => 'form-control select2', 'data-placeholder' => 'Select Suburb']); ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Declarations -->
					<div class="reg-card">
						<div class="reg-card__head">
							<h5 class="reg-card__title">Declarations</h5>
							<span class="small text-muted"><i class="fa fa-info-circle text-warning mr-1"></i> Acknowledge declarations on behalf of applicant</span>
						</div>
						<div class="reg-card__body">
							<div class="reg-decl">
								<div class="custom-control custom-checkbox">
									<input type="checkbox" id="proc_declaration" name="proc_declaration" class="custom-control-input decl-chk" required checked>
									<label class="custom-control-label" for="proc_declaration">The information and documents submitted are true, correct and complete.</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" id="decl1" name="decl1" class="custom-control-input decl-chk" required checked>
									<label class="custom-control-label" for="decl1">PIRB may verify identity, qualification, documents and application details.</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" id="decl2" name="decl2" class="custom-control-input decl-chk" required checked>
									<label class="custom-control-label" for="decl2">Payment does not guarantee registration; registration remains subject to PIRB verification and approval.</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" id="decl3" name="decl3" class="custom-control-input decl-chk" required checked>
									<label class="custom-control-label" for="decl3">Applicant understands they must complete the free PIRB induction course.</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" id="decl4" name="decl4" class="custom-control-input decl-chk" required checked>
									<label class="custom-control-label" for="decl4">Applicant agrees to the PIRB Plumbers&rsquo; Code of Conduct and Terms of Registration.</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" id="decl5" name="decl5" class="custom-control-input decl-chk" required checked>
									<label class="custom-control-label" for="decl5">Consent given to PIRB processing personal and professional information for registration.</label>
								</div>
							</div>
						</div>
					</div>

					<!-- Sticky action bar -->
					<div class="reg-actionbar">
						<div class="reg-actionbar__info" id="submit_guarantee_hint">
							Registration application will be queued under Pending Plumbers for administrative verification.
						</div>
						<div class="reg-actionbar__total">
							<span>Total Fee</span>
							<strong class="disp_total">R0.00</strong>
						</div>
						<!-- <a class="btn btn-light border" href="<?= base_url('admin/plumber/index/pending'); ?>">
							<i class="fa fa-arrow-left mr-1"></i> Cancel
						</a> -->
						<button class="btn btn-primary text-uppercase font-weight-bold" type="button" id="btnSubmitApp">
							<i class="fa fa-user-plus mr-2"></i> Manually Register Plumber
						</button>
					</div>
				</form>

			</div>
		</div>
	</div>
</div>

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
			$('#trade_section_new').show();
		} else {
			$('#trade_section_new').hide();
			$('#trade_certificate_file_new').val('');
			$('.skill_attachment').val('');
			$('#trade_section_new .file-name-disp').text('');
		}
	}

	function getSubmitBtnHtml() {
		return 'MANUALLY REGISTER PLUMBER';
	}

	function updateFeeBreakdown() {
		var catFee = parseFloat($('#designation option:selected').data('fee')) || 0;
		toggleTradeSection();

		var cardFee = ($('input[name="registration_card"]:checked').val() == '1') ?
			parseFloat(RATE_CONFIG.cardFee) : 0;

		var deliveryType = $('input[name="delivery_card"]:checked').val();
		var delFee = 0;

		if (deliveryType == '1') {
			delFee = parseFloat(RATE_CONFIG.registeredPostFee) || 0;
		} else if (deliveryType == '2') {
			delFee = parseFloat(RATE_CONFIG.courierFee) || 0;
		} else if (deliveryType == '3') {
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
	}

	function toggleDeliveryMethod() {
		if ($('#registration_card_1').is(':checked')) {
			$('#delivery_method_section').show();
			if (!$('input[name="delivery_card"]:checked').length) {
				$('#delivery_card_3').prop('checked', true);
			}
		} else {
			$('#delivery_method_section').hide();
			$('input[name="delivery_card"]').prop('checked', false);
		}
	}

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
			$('.companydetailsbox').hide();
			$('#company_name').val('');
			$('#company_details').val('').trigger('change');
			if ($('#company_details').length && typeof $('#company_details').valid === 'function') {
				$('#company_details').removeClass('error_class_1 error');
				$('#company_details-error').remove();
			}

			$('#billing_entity_group').hide();
			$('#billing_type_1').prop('checked', true);
			billingdetailsbox('1');
		}
	}

	function billingdetailsbox(value) {
		var isEmployed = $('input[name="employment_details"]:checked').val() == '1';

		if (isEmployed && value == '2') {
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
		// Sync Billing Name with applicant name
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
		toggleDeliveryMethod();
		checkSubmitEligibility();

		select2('#title, #racial, #nationality, #homelanguage, #disability, #citizen, #province1, #city1, #suburb1, #province2, #city2, #suburb2, #province3, #city3, #suburb3, #designation, #company_details');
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

		// File uploads using system fileupload helper
		var uploadDir = (userid && userid != '') ? ("./assets/uploads/plumber/" + userid + "/") : "./assets/uploads/plumber/temp/";
		fileupload([".document_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.document', '.document_image', filepath, pdfimg]);
		fileupload([".photo_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.photo', '.photo_image', filepath, pdfimg]);
		fileupload([".trade_certificate_file", uploadDir, ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'webp']], ['.skill_attachment', '.skill_attachment_image', filepath, pdfimg]);

		// Drag and drop file upload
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

		// Dropzone click handling
		$(document).on('click', '.file-dropzone', function(e) {
			var $target = $(e.target);
			if ($target.is('a, img') || $target.closest('a').length > 0) {
				var $a = $target.is('a') ? $target : $target.closest('a');
				var $hiddenInput = $(this).find('input[type="hidden"]');
				var hiddenVal = $hiddenInput.length > 0 ? $hiddenInput.val() : '';
				var href = $a.attr('href');

				if (!hiddenVal || hiddenVal.trim() === '' || href === 'javascript:void(0);' || href === '#' || !href) {
					e.preventDefault();
					e.stopPropagation();
					var $input = $(this).find('input[type="file"]');
					if ($input.length > 0) {
						$input.trigger('click');
					}
					return false;
				}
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

		$('#nationality, #dob').on('change', function() {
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

		var mobilePhoneError = 'Invalid mobile number';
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
		}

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
			if (value === '' || dob === '') {
				return true;
			}
			var dobParts = dob.split('-');
			if (dobParts.length !== 3) {
				return false;
			}
			var day = dobParts[0];
			var month = dobParts[1];
			var year = dobParts[2].slice(-2);
			var idDob = year + month + day;
			return value.substring(0, 6) === idDob;
		}, "South African ID or Date of Birth is incorrect");

		$('select.select2').on('change', function() {
			$(this).valid();
		});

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
							return $('#nationality').val() == '0';
						}
					},
					digits: {
						depends: function() {
							return $.trim($('#idcard').val()) !== '' && $('#nationality').val() == '0';
						}
					},
					maxlength: {
						param: 13,
						depends: function() {
							return $.trim($('#idcard').val()) !== '' && $('#nationality').val() == '0';
						}
					},
					minlength: {
						param: 13,
						depends: function() {
							return $.trim($('#idcard').val()) !== '' && $('#nationality').val() == '0';
						}
					},
					southAfricanIdDob: {
						depends: function() {
							return $.trim($('#idcard').val()) !== '' && $('#nationality').val() == '0';
						}
					},
					remote: {
						param: {
							url: "<?php echo base_url('ajax/index/ajaxplumberidentitynumberprofile'); ?>",
							type: "post",
							async: false,
							data: {
								idcard: function() {
									return $('#idcard').val();
								},
								id: userid
							}
						},
						depends: function() {
							return $.trim($('#idcard').val()) !== '' && $('#nationality').val() == '0';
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
				designation: {
					required: true
				},
				registration_card: {
					required: true
				},
				delivery_card: {
					required: function() {
						return $('input[name="registration_card"]:checked').val() == '1';
					}
				},
				company_details: {
					required: function() {
						return $('input[name="employment_details"]:checked').val() == '1';
					}
				},
				skill_attachment: {
					required: function() {
						return $('#designation').val() == '4';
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
					number: {
						depends: function() {
							return !$('#same_postal_chk').is(':checked') && $.trim($('input[name="address[2][postal_code]"]').val()) !== '';
						}
					},
					maxlength: 4,
					minlength: 4
				},
				billing_contact: {
					required: false
				},
				'address[3][address]': {
					required: function() {
						return !$('#same_billing_chk').is(':checked');
					}
				},
				'address[3][suburb]': {
					required: function() {
						return !$('#same_billing_chk').is(':checked');
					}
				},
				'address[3][city]': {
					required: function() {
						return !$('#same_billing_chk').is(':checked');
					}
				},
				'address[3][province]': {
					required: function() {
						return !$('#same_billing_chk').is(':checked');
					}
				},
				'address[3][postal_code]': {
					required: function() {
						return !$('#same_billing_chk').is(':checked');
					},
					number: {
						depends: function() {
							return !$('#same_billing_chk').is(':checked') && $.trim($('input[name="address[3][postal_code]"]').val()) !== '';
						}
					},
					maxlength: 4,
					minlength: 4
				},
				mobile_phone: {
					required: true,
					mobilePhoneZA: true,
					remote: {
						url: "<?php echo base_url('admin/plumber/index/mobilevalidation'); ?>",
						type: "post",
						async: false,
						data: {
							mobile_phone: function() {
								return $('#mobile_phone').val();
							}
						}
					}
				},
				email: {
					required: true,
					email: true,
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
				designation: {
					required: "Registration Category is required."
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
				skill_attachment: {
					required: "Trade Certificate document is required for Licensed Plumbers."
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
					maxlength: "Please enter 4 digits.",
					minlength: "Please enter 4 digits."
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
					maxlength: "Please enter 4 digits.",
					minlength: "Please enter 4 digits."
				},
				mobile_phone: {
					required: "Mobile phone field is required.",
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

		// Direct Manual Registration Submission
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
					if ($firstError.hasClass('select2-hidden-accessible')) {
						var $s2 = $firstError.next('.select2-container');
						if ($s2.length) {
							$firstError = $s2;
						}
					}
					$('html, body').animate({
						scrollTop: $firstError.offset().top - 120
					}, 400);
					$firstError.focus();
				}

				alert('Please complete all required fields indicated above before submitting.');
				return false;
			}

			isSubmitting = true;
			var $btn = $(this);
			$btn
				.prop('disabled', true)
				.removeClass('btn-primary')
				.addClass('btn-secondary')
				.html('<i class="fa fa-spinner fa-spin mr-2"></i> Registering Plumber...');

			$.ajax({
				url: '<?php echo base_url("admin/plumber/index/manual_registration_save"); ?>',
				type: 'POST',
				data: $('#pirbRegistrationForm').serialize(),
				dataType: 'json',

				success: function(res) {
					if (res && (res.status == '1' || res.status == 1)) {
						var redirectUrl = res.redirect_url || '<?php echo base_url("admin/plumber/index/pending"); ?>';
						isSubmitting = false;

						var redirected = false;
						function doRedirect() {
							if (!redirected) {
								redirected = true;
								window.location.href = redirectUrl;
							}
						}

						if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
							Swal.fire({
								title: "Success!",
								text: res.message || "Plumber registered successfully.",
								icon: "success",
								confirmButtonText: "OK",
								timer: 2500,
								timerProgressBar: true
							}).then(function() {
								doRedirect();
							});
						} else if (typeof swal === 'function') {
							var sResult = swal({
								title: "Success!",
								text: res.message || "Plumber registered successfully.",
								icon: "success",
								type: "success",
								confirmButtonText: "OK",
								timer: 2500
							}, function() {
								doRedirect();
							});
							if (sResult && typeof sResult.then === 'function') {
								sResult.then(function() {
									doRedirect();
								});
							}
						} else {
							alert(res.message || "Plumber registered successfully.");
							doRedirect();
						}

						// Fallback redirect after 2.6s
						setTimeout(doRedirect, 2600);

					} else {
						isSubmitting = false;

						$btn
							.prop('disabled', false)
							.removeClass('btn-secondary')
							.addClass('btn-primary')
							.html('<i class="fa fa-user-plus mr-2"></i> ' + getSubmitBtnHtml());

						if (res && res.field) {
							var $elem = $('[name="' + res.field + '"]');

							if (!$elem.length) {
								$elem = $('#' + res.field);
							}

							if ($elem.length) {
								if ($elem.hasClass('select2-hidden-accessible')) {
									var $s2 = $elem.next('.select2-container');
									if ($s2.length) {
										$elem = $s2;
									}
								}
								$('html, body').animate({
									scrollTop: $elem.offset().top - 120
								}, 400);

								$elem.focus();
							}
						}

						alert((res && res.message) ? res.message : 'Registration failed. Please check the inputs.');
					}
				},

				error: function() {
					isSubmitting = false;
					$btn
						.prop('disabled', false)
						.removeClass('btn-secondary')
						.addClass('btn-primary')
						.html('<i class="fa fa-user-plus mr-2"></i> ' + getSubmitBtnHtml());

					alert('An unexpected error occurred while registering the plumber. Please try again.');
				}
			});

			return false;
		});
	});
</script>