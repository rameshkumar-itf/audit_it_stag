<?php
// print_r($result);exit();
// print_r($userid);exit();

$pdfimg 				= base_url() . 'assets/images/pdf.png';

$profileimg 			= base_url() . 'assets/images/profile.jpg';

$opprofileimg 			= base_url() . 'assets/images/profile.jpg';

$opfile2 				= isset($result['admin_image']) ? $result['admin_image'] : '';

$pdfimg 				= base_url() . 'assets/images/pdf.png';

$filepath1				= base_url() . 'assets/uploads/auditor/statement/';

$filepath2				= base_url() . 'assets/uploads/audit_statement/';

$adminreason 			= isset($result['admin_comments']) ? $result['admin_comments'] : '';

$opphotoidurl			= $profileimg;


$reviewpath 			= base_url() . 'assets/uploads/auditor/statement/';

$datetime 				= date('d-m-Y H:i:s');



$cocid 					= isset($result['id']) ? $result['id'] : '';



$plumberid 				= isset($result['u_id']) ? $result['u_id'] : '';

$plumberregno 			= isset($result['plumberregno']) ? $result['plumberregno'] : '';

$plumbername 			= isset($result['u_name']) ? $result['u_name'] : '';

$plumberwork 			= isset($result['u_work']) ? $result['u_work'] : '';

$plumbermobile 			= isset($result['u_mobile']) ? $result['u_mobile'] : '';

$plumberfile 			= isset($result['u_file']) ? $result['u_file'] : '';

$plumberemail = isset($result['u_email']) ? $result['u_email'] : '';

$designation = isset($this->config->item('designation2')[$result["designation"]]) ? $this->config->item('designation2')[$result["designation"]] : '';

$plumberspecialisationsid = isset($result['u_specialisations']) ? array_filter(explode(',', $result['u_specialisations'])) : [];

$approval_status = isset($result['approval_status']) ? $result['approval_status'] : '';


$disabled1 = '';

$disabled1array = [];


$disabled2 = '';

$disabled2array = [];


$filepath				= base_url() . 'assets/uploads/plumber/' . $plumberid . '/';



if ($plumberfile != '') {

	$explodefile2 		= explode('.', $plumberfile);

	$extfile2 			= array_pop($explodefile2);

	$plumberimage 		= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $plumberfile;
} else {

	$plumberimage 		= $profileimg;
}



$auditorid 				= isset($result['auditorid']) ? $result['auditorid'] : '';

$auditorname 			= isset($result['auditorname']) ? $result['auditorname'] : '';

$auditormobile 			= isset($result['auditormobile']) ? $result['auditormobile'] : '';

$auditordate 			= isset($result['audit_allocation_date']) && $result['audit_allocation_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['audit_allocation_date'])) : '';

$auditorstatus 			= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';

$audit_statusid 		= isset($result['audit_status']) ? $result['audit_status'] : '';

//echo $audit_statusid ;die; 1-auditcomplete,5- onhold,

$auditstatus_array 		= $this->config->item('auditstatus');

//print_r($auditstatus_array);die;

$completiondate 		= isset($result['cl_completion_date']) && $result['cl_completion_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';

$name 					= isset($result['cl_name']) ? $result['cl_name'] : '';

$address 				= isset($result['cl_address']) ? $result['cl_address'] : '';

$street 				= isset($result['cl_street']) ? $result['cl_street'] : '';

$number 				= isset($result['cl_number']) ? $result['cl_number'] : '';

$provinceid 			= isset($result['cl_province']) ? $result['cl_province'] : '';

$cityid 				= isset($result['cl_city']) ? $result['cl_city'] : '';

$suburbid 				= isset($result['cl_suburb']) ? $result['cl_suburb'] : '';

$contactno 				= isset($result['cl_contact_no']) ? $result['cl_contact_no'] : '';

$alternateno 			= isset($result['cl_alternate_no']) ? $result['cl_alternate_no'] : '';

$install_detail 		= isset($result['install_details']) ? $result['install_details'] : '';

$access_granted 		= isset($result['access_granted']) ? $result['access_granted'] : '';

$status 				= isset($result['audit_status']) ? $result['audit_status'] : '';

$image_val				= isset($result['image']) ? $result['image'] : '';

$statementid 			= isset($result['as_id']) ? $result['as_id'] : '';




$hold 					= isset($result['as_hold']) ? $result['as_hold'] : '';

$reason 				= isset($result['as_reason']) ? $result['as_reason'] : '';

$auditcomplete 			= isset($result['as_auditcomplete']) ? $result['as_auditcomplete'] : '';

$refixrefuse 			= isset($result['as_refix_refuse']) ? $result['as_refix_refuse'] : '';

$refixcompletedate 		= isset($result['as_refixcompletedate']) && $result['as_refixcompletedate'] != '' ? date('d-m-Y', strtotime($result['as_refixcompletedate'])) : date('d-m-Y');

$as_buttonstatus 		= isset($result['as_buttonstatus']) ? $result['as_buttonstatus'] : '';

/* 22/10/2022 */
$plumberrefuse 			= isset($result['as_plumber_refuse']) ? $result['as_plumber_refuse'] : '';

$reviewtableclass		= ['1' => 'review_failure', '2' => 'review_cautionary', '3' => 'review_compliment', '4' => 'review_noaudit'];


/* 31/07/2024 */
$audit_scheduled_date 			= (isset($result['audit_scheduled_date']) && ($result['audit_scheduled_date'] != '1970-01-01') && ($result['as_audit_date'] != '0000-00-00') && ($result['as_audit_date'] != 'NULL')) ? date('d-m-Y', strtotime($result['audit_scheduled_date'])) : '';



// if ($pagetype == 'action' && ($as_buttonstatus == '0' || $as_buttonstatus == '')) {

// 	$pagetype 		= '1';

// 	$disabled1 		= '';

// 	$disabled1array = [];

// } else if ($pagetype == 'action' && $as_buttonstatus != '0') {

// 	$pagetype 		= '1';

// 	$disabled1 		= 'disabled';

// 	$disabled1array	= ['disabled' => 'disabled'];

// } else if ($pagetype == 'view') {

// 	$pagetype 		= '2';

// 	$disabled1 		= 'disabled';

// 	$disabled1array	= ['disabled' => 'disabled'];
// }



// if ($roletype == '1') {

// 	$heading = 'Manage Allocted Audits';
// } else if ($roletype == '3' || $roletype == '5') {

// 	$heading = 'Audit Report';
// }



// if ($workmanshipid == '' && $roletype == '1') $workmanship = [];

// if ($plumberverification == '' && $roletype == '1') $yesno = [];



$chatfilepath	= base_url() . 'assets/uploads/chat/' . $cocid . '/';

$downloadurl	= base_url() . (isset($downloadattachment) ? $downloadattachment : '');


$strrefixdate 	= !empty($result['ar1_refix_date']) ? date('d-m-Y', strtotime($result['ar1_refix_date'])) : '';

$curdatestr 	= date('d-m-Y', strtotime($datetime));

$coc_incomplete_reason = isset($result['as_coc_incomplete_reason']) ? explode(',', $result['as_coc_incomplete_reason']) : '0';



// if ($result['as_onhold_setdate'] && $result['as_onhold_days']) {

// 	$stop_date = $result['as_onhold_setdate'];

// 	$onhold_date = date('Y-m-d', strtotime($stop_date . ' +' . $result['as_onhold_days'] . ' day'));

// 	$current_date = strtotime(date('Y-m-d'));

// 	$onhold_date = strtotime($onhold_date);



// 	if ($current_date > $onhold_date) {

// 		$show = 1;
// 	} else {

// 		//$result['audit_status'] =0;

// 		$show = 0;
// 		//$settings['refix_period'] ='';
// 	}
// } else {

// 	$show = 1;
// }


if ($settings['refix_period']) {	
	$onhold_days = $settings['refix_period'];
} else {

	$onhold_days = '';
}


$dropimages = [];
if (!empty($result['image'])) {
	$file1Images = explode(',', $result['image']);
	foreach ($file1Images as $file) {
		$url = $filepath2 . $file;
		$iname = basename($url);
		$strFormat = base64_encode($url);
		$ext = pathinfo($url, PATHINFO_EXTENSION);

		$newimage = $url;
		if ($ext == 'pdf') {
			$newimage = base_url('assets/images/pdf-icon.svg');
		}

		$dropimages[] = [
			'url'       => $newimage,
			'name'      => $iname,
			'filename'  => $file,
			'strFormat' => $strFormat,
			'ext'       => $ext,
			'image'     => $url
		];
	}
}

$failure_status_auditbtn = ''; //Declare variable to avoid error

/** 25-09-2026 */

$count 				= $history['count'];
$total 				= $history['total'];
$refixincomplete 	= $history['refixincomplete'];
$refixcomplete 		= $history['refixcomplete'];
$compliment 		= $history['compliment'];
$cautionary 		= $history['cautionary'];
$noaudit 			= $history['noaudit'];

$auditdate 				= isset($result['as_audit_date']) && ($result['as_audit_date'] != '1970-01-01' && $result['as_audit_date'] != '0000-00-00') ? date('d-m-Y', strtotime($result['as_audit_date'])) : '';

$workmanshipid 			= isset($result['as_workmanship']) ? $result['as_workmanship'] : '';

$plumberverification 	= isset($result['as_plumber_verification']) ? $result['as_plumber_verification'] : '';

$cocverification 		= isset($result['as_coc_verification']) ? $result['as_coc_verification'] : '';


$installation_image_ids = [];

if (!empty($result['image'])) {
    $installation_image_ids = array_filter(array_map('trim', explode(',', $result['image'])));
}


/** COC Details */

$file1 					= isset($result['cl_file1']) ? $result['cl_file1'] : '';
$file2 					= isset($result['cl_file2']) ? array_filter(explode(',', $result['cl_file2'])) : [];
$filepath				= base_url().'assets/uploads/plumber/'.$plumberid.'/log/';
$pdfimg 				= base_url().'assets/images/pdf.png';

$completiondate 			= isset($result['cl_completion_date']) && $result['cl_completion_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';
$coclogdate 				= isset($result['cl_log_date']) && $result['cl_log_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_log_date'])) : '';
$orderno 				= isset($result['cl_order_no']) ? $result['cl_order_no'] : '';
$owner_name 				= isset($result['cl_name']) ? $result['cl_name'] : '';
$owner_address 				= isset($result['cl_address']) ? $result['cl_address'] : '';
$owner_street 				= isset($result['cl_street']) ? $result['cl_street'] : '';
$owner_house_no 			= isset($result['cl_number']) ? $result['cl_number'] : '';
$owner_province         	= isset($result['cl_province_name']) ? $result['cl_province_name'] : '';
$owner_city           		= isset($result['cl_city_name']) ? $result['cl_city_name'] : '';
$owner_suburb         		= isset($result['cl_suburb_name']) ? $result['cl_suburb_name'] : '';
$owner_provinceid 			= isset($result['cl_province']) ? $result['cl_province'] : '';
$owner_cityid 				= isset($result['cl_city']) ? $result['cl_city'] : '';
$owner_suburbid 			= isset($result['cl_suburb']) ? $result['cl_suburb'] : '';
$owner_contactno 			= isset($result['cl_contact_no']) ? $result['cl_contact_no'] : '';
$owner_alternateno 			= isset($result['cl_alternate_no']) ? $result['cl_alternate_no'] : '';
$owner_email 				= isset($result['cl_email']) ? $result['cl_email'] : '';
$cl_installation_detail 	= isset($result['cl_installation_detail']) ? $result['cl_installation_detail'] : '';

$insuranceAgencies      = '';
$insuranceagencies      = array_column($insurance_agencies, null, 'id');
$sel_insurance_agencies = isset($result['insurance_agencies']) ? $result['insurance_agencies'] : '';
if($sel_insurance_agencies !=''){
	$insuranceAgencies		= isset($insuranceagencies[$sel_insurance_agencies]) ? $insuranceagencies[$sel_insurance_agencies] :'';		
}
	
$installationtypeid 		= isset($result['cl_installationtype']) ? explode(',', $result['cl_installationtype']) : [];
$specialisationsid 			= isset($result['cl_specialisations']) ? explode(',', $result['cl_specialisations']) : [];
$audit_installation_type 	= isset($result['audit_installation_type']) ? $result['audit_installation_type'] : '1';
$general_comments 			= isset($result['general_comments']) ? $result['general_comments'] : '';
$overview_status = isset($result['as_overview_status']) ? $result['as_overview_status'] : 0;
$overview = isset($result['as_overview']) ? $result['as_overview'] : '';

 if ($pagetype == 'view') {

    $disabled1 = 'disabled';
    $disabled1array = ['disabled' => 'disabled'];

}else{
	$disabled1 		= '';

	$disabled1array = [];
}

$remainingDays = null;

if (!empty($strrefixdate)) {
    $today = new DateTime('today');
    $refixDate = DateTime::createFromFormat('!d-m-Y', $strrefixdate);

    if ($refixDate !== false) {
        $remainingDays = (int) $today->diff($refixDate)->format('%r%a');
    }
}

?>


<?php echo $notification; ?>


<div class="row audit-statement">
	<!-- Left side -->
	<div class="col-md-5">

		<div class="card auditor-theme-primarycard mb-3" id="plumber-details">
			<div class="card-body p-1">
				<div class="d-flex justify-content-between">
					<div class="d-flex align-items-center gap-2">
						<img src="<?php echo $plumberimage; ?>" class="rounded-circle" width="65" height="65">
						<div class="">
							<h6><?= $plumbername; ?></h6>
							<p><span>Reg.no:</span><?= $plumberregno; ?></p>
						</div>
					</div>				
					<button class="btn auditor-theme-btn-primary" id="goToPlumberDetails">Plumber Details</button>
				</div>
			</div>
		</div>
		<?php if (($status === '2' || $status == '8' )&& $pagetype !== 'view') { ?>
			<!-- <div class="mb-3" id="working-document-section">
				<a href="<?= base_url("auditor/auditstatement/index/exportfieldReport/").$cocid; ?>" class="btn auditor-theme-btn-primary w-100" target="_blank">
					<i class="fa fa-file-pdf me-2"></i>
					Export Field Report
				</a>
			</div>
			<div class="mb-3" id="working-document-section">
				<a href="<?= base_url("auditor/auditstatement/index/viewfieldReport/").$cocid; ?>" class="btn auditor-theme-btn-primary w-100" target="_blank">
					<i class="fa fa-file-pdf me-2"></i>
					View Field Report
				</a>
			</div> -->
		<?php } ?>
		<!-- overview card -->
		<?php if (($status == '8' || $status =='1') && $overview_status == '1') { ?>

			<div class="card auditor-theme-primarycard mb-3" id="overview">
				<div class="card-body p-1">
					<div class="form-group fieldset-input">
						<label>Overview</label>
						<textarea name="overview" class="form-control" rows="4" <?= !empty($disabled1) ? $disabled1 : 'readonly'; ?>>Filled with Auto Generated content from AI Generated Report. This would be a paragraph  summarizing plumber performance with this installation. Editable Before Plumber Submits report.</textarea>
					</div>
					<?php if(($status == '8') && $overview_status == '1') { ?>
						<button type="button" class="btn regenerate-overview-btn" >
							<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.47 1.22c-2.154 0-4.21 1.284-5.638 3.52C.536 5.201.567 5.908.9 6.317s.843.368 1.139-.095c1.122-1.757 2.737-2.765 4.43-2.765 3.262 0 5.917 3.68 5.917 8.202 0 .618.36 1.118.806 1.118s.807-.5.807-1.118c0-5.756-3.378-10.44-7.53-10.44" fill="#fff"/><path d="m.808 2.027-.089.006c-.443.067-.762.62-.714 1.234L.279 6.74c.024.295.13.565.297.75s.38.27.593.24l2.507-.38c.443-.067.762-.62.714-1.234-.049-.613-.448-1.055-.89-.99l-1.704.259-.187-2.363c-.045-.572-.395-.997-.801-.997" fill="#fff"/></svg>
							<span>Regenerate </span></button>
					<?php } ?>
				</div>
			</div>

		<?php } ?>


		<form id="complianceReviewForm" method="post">

			<div class="card auditor-theme-primarycard mb-3">		
				<div class="card-body p-md-0">
					<h5 class="title--secondary"><i class="fa fa-calendar-check"></i> Compliance Review</h5>
					<div class="form-group mb-4">
						<label class="custom-form-label">Installation Type</label>
						<div class="custom-radio-toggle">
							<input type="radio" name="audit_installation_type" id="audit_installation_type_1" value="1" <?= ($audit_installation_type == 1) ? 'checked' : ''; ?> <?= $disabled1; ?>>
							<label for="audit_installation_type_1">Existing</label>
							<input type="radio" name="audit_installation_type" id="audit_installation_type_2" value="2" <?= ($audit_installation_type == 2) ? 'checked' : ''; ?> <?= $disabled1; ?>>
							<label for="audit_installation_type_2">New</label>
						</div>
					</div>
					<div class="form-group fieldset-input mb-4">
						<label>Date of Audit</label>
						<div class="input-group">
							<input type="text" class="form-control auditdate disableFuturedate" autocomplete="off" name="auditdate" placeholder="Select the Date of Audit" data-date="datepicker" value="<?php echo $auditdate; ?>" <?= $disabled1; ?>>
							<span class="input-group-text"><i class="fa fa-calendar-check"></i></span>
						</div>
					</div>
					<div class="form-group fieldset-input mb-4">
						<label>Access Granted By</label>
						<input type="text" class="form-control" name="access_granted" placeholder="Enter name"  value="<?php echo $access_granted; ?>" <?= $disabled1; ?>>
					</div>
					<?php
						$workmanshipid = (int) $workmanshipid;
					?>
					<div class="form-group">
						<label class="workmanship-title">Overall Workmanship</label>
						<div class="workmanship-rating" id="workmanshipRating">
							<?php for ($i = 1; $i <= 5; $i++) : ?>
								<i class="fa fa-star <?= ($i <= $workmanshipid) ? 'active' : ''; ?>" data-rating="<?= $i; ?>"></i>
							<?php endfor; ?>
						</div>
						<input type="hidden" name="workmanship" id="workmanship" value="<?= $workmanshipid; ?>" disabled1>
					</div>

					<div class="workmanship-questions mb-4">

						<!-- Licensed Plumber -->
						<div class="auditor-toggle-field">
							<label for="plumberverification">Was the Licensed Plumber Present?</label>

							<div class="form-check form-switch">
								<input type="checkbox" class="form-check-input" id="plumberverification" name="plumberverification" value="1" <?= (isset($plumberverification) && $plumberverification == 1) ? 'checked' : ''; ?> <?= $disabled1; ?>>
							</div>
						</div>					

						<!-- COC Completed -->
						<div class="auditor-toggle-field">
							<label for="coc_completed">	Was the COC Completed Correctly?</label>

							<div class="form-check form-switch">
								<input type="checkbox" class="form-check-input" id="cocverification" name="cocverification" value="1"
								<?= (isset($cocverification) && $cocverification == 1) ? 'checked' : ''; ?>
								<?= $disabled1; ?>
								>
							</div>
						</div>
						

					</div>
					<div class="form-group fieldset-input ">
						<label>General Comments</label>
						<textarea name="general_comments" placeholder="Enter additional notes or general comments" class="form-control" rows="4" <?= $disabled1; ?>><?= $general_comments; ?></textarea>
					</div>

				</div>
			</div>

			<!-- Installation Images -->
			<div class="card auditor-theme-primarycard mb-3" id="installation-image-section">
				<div class="card-body p-md-0">
					<h5 class="title--secondary"><i class="fa fa-calendar-check"></i> Installation Images</h5>
					<div class="form-section">
					
					<div class="form-group fieldset-input installation-image-library">

						<label>Image Library</label>

						<div class="upload">

							<div class="image-library-content">
								<div class="pswp-gallery dropzone-previews" id="preview-template"></div>
								<?php if (!empty($installation_image_ids)) : ?>
									<script>
										var savedInstallationImageIds = <?php echo json_encode(array_values($installation_image_ids)); ?>;
									</script>
								<?php else : ?>
									<script>
										var savedInstallationImageIds = [];
									</script>
								<?php endif; ?>
								<?php if($pagetype != 'view'){ ?>
									<div class="dropzone upload__content" id="file_dropzone">
										<span class="circle"></span>
										<div class="dz-message needsclick d-none">Drop your files here or <span>Browse</span></div>
									</div>
								<?php } ?>
							</div>

						</div>

					</div>
					</div>
					<div class="d-flex align-items-center gap-2">
						<i class="fa fa-info-circle" style="font-size:24px;"></i> 
						<p class="mb-0">Select an image to Edit, Crop or Remove</p>
					</div>
				</div>
			</div>

			<!-- Review Findings -->
			<div class="card auditor-theme-primarycard mb-3" id="review-findings-section">
				<div class="card-body p-md-0">
					<h5 class="title--secondary"><i class="fa-solid fa-file-signature"></i> Review Findings</h5>

					<div class="review-findings-grid">

						<!-- Left Column -->
						<div class="review-findings-column">					

							<div class="review-finding-item">
								<i class="fa fa-thumbs-up finding-icon compliments"></i>
								<div>
									<strong><?= $compliment_count ?? 0 ?> Compliments</strong>
								</div>
							</div>

							<div class="review-finding-item">
								<i class="fa fa-info-circle finding-icon disclosures"></i>
								<div>
									<strong><?= $disclosure_count ?? 0 ?> Disclosures</strong>
								</div>
							</div>

						</div>

						<!-- Right Column -->
						<div class="review-findings-column">

							<div class="review-finding-item">
								<i class="fa fa-exclamation-triangle finding-icon notices"></i>
								<div>
									<strong><?= $cautionary_count ?? 0 ?> Cautionary Notices</strong>
								</div>
							</div>

							<div class="review-finding-item">
								<i class="fa fa-wrench finding-icon corrective"></i>
								<div>
									<strong><?= $corrective_count ?? 0 ?> Corrective Actions</strong>
								</div>
							</div>

							<div class="review-findings-button">
								<button type="button" class="btn auditor-theme-btn-primary" id="manage-findingd-btn">
									Manage Findings
								</button>
							</div>

						</div>

					</div>

				</div>
			</div>

			<!-- Compliance Review Status -->
			<?php if (($status == '2' || $status == '7') && ($as_buttonstatus == '0' || $as_buttonstatus == '') &&  $overview_status == '0') {  ?>

				<div class="card auditor-theme-primarycard mb-3" id="compliance-review-status">
					<div class="card-body p-md-0">

						<!-- Compliance Review -->
						<div class="review-status-alert review-status-danger" id="complianceReviewStatus">
							<div class="review-status-icon">
								<i class="fa fa-times"></i>
							</div>

							<div class="review-status-content">
								<strong>Compliance Review</strong>
								<span id="complianceReviewStatusText">Compliance Review has not been completed</span>
							</div>
						</div>

						<!-- Review Findings -->
						<div class="review-status-alert review-status-warning" id="reviewFindingsStatus">
							<div class="review-status-icon">
								<i class="fa fa-times"></i>
							</div>

							<div class="review-status-content">
								<strong id="reviewFindingsStatusTitle">No Review Findings</strong>
								<span id="reviewFindingsStatusText">No audit findings have been recorded.</span>
							</div>
						</div>

						<!-- Generate Overview -->
						<button type="button" class="btn generate-overview-btn" id="generateOverview" disabled><i class="fa fa-wrench"></i><span>Generate Overview</span></button>

					</div>
				</div>
			<?php } ?>
			<?php //if ($status == '8') { ?>

					<!-- <?php 
					//$no_findings = 	($compliment_count ?? 0) == 0 && ($disclosure_count ?? 0) == 0 && ($cautionary_count ?? 0) == 0 && ($corrective_count ?? 0) == 0;
					?>

					<?php //if ($no_findings) { ?>

						<div class="card auditor-theme-primarycard mb-3" id="compliance-review-status">
							<div class="card-body p-md-0">

								<div class="review-status-alert review-status-warning">
									<div class="review-status-icon">
										<i class="fa fa-exclamation-triangle"></i>
									</div>

									<div class="review-status-content">
										<strong id="reviewFindingsStatusTitle">No Review Findings</strong>
										<span id="reviewFindingsStatusText">No audit findings have been recorded.</span>
									</div>
								</div>

								<button type="button"
										class="btn submit-report-btn"
										id="submitReport">
									Submit Report
								</button>

							</div>
						</div>

					<?php //} else { ?>

						<button type="button"
								class="btn submit-report-btn"
								id="submitReport">
							Submit Report
						</button>

					<?php //} ?> -->

				<?php //} ?>

				<?php if ($status == '6' || $status == '8') { ?>

					<?php 
					$no_findings = 	($compliment_count ?? 0) == 0 && ($disclosure_count ?? 0) == 0 && ($cautionary_count ?? 0) == 0 && ($corrective_count ?? 0) == 0;
					?>

					<?php if ($no_findings) { ?>

						<div class="card auditor-theme-primarycard mb-3" id="compliance-review-status">
							<div class="card-body p-md-0">

								<div class="review-status-alert review-status-warning">
									<div class="review-status-icon">
										<i class="fa fa-exclamation-triangle" style="color: #EF4B4B;"></i>
									</div>

									<div class="review-status-content">
										<strong id="reviewFindingsStatusTitle">No Review Findings</strong>
										<span id="reviewFindingsStatusText">No audit findings have been recorded.</span>
									</div>
								</div>

								<button type="button" class="btn generate-overview-btn mb-3" id="closeComplianceReview"
									<?= (($pendingCorrectiveCount ?? 0) > 0 || ($pendingEvidenceCount ?? 0) > 0) ? 'disabled' : '' ?>>
									Close out Compliance Review
								</button>		
							</div>
						</div>

					<?php } else { ?>

						<button type="button"
								class="btn submit-report-btn"
								id="submitReport">
							Submit Report
						</button>

					<?php } ?>

				<?php } ?>

			<?php if ($status == '3' ) {  ?>

				<div class="card auditor-theme-primarycard mb-3" id="compliance-review-status">
					<div class="card-body p-md-0">

							<?php if (($pendingCorrectiveCount ?? 0) > 0) { ?>
								<div class="review-status-alert review-status-danger" id="pendingCorrectiveMessage">
									<div class="review-status-icon">
										<i class="fa fa-times"></i>
									</div>

									<div class="review-status-content">
										<strong>
											 <?php
												if ($remainingDays === null) {
													echo 'Due Date Not Set';
												} elseif ($remainingDays > 0) {
													echo $remainingDays . ' Days Remaining';
												} elseif ($remainingDays === 0) {
													echo 'Due Today';
												} else {
													echo abs($remainingDays) . ' Days Overdue';
												}
												?>
										</strong>
										<span>
											You cannot close out the Compliance Review while Corrective actions are pending.
										</span>
									</div>
								</div>
							<?php } ?>

							<?php if (($pendingEvidenceCount ?? 0) > 0) { ?>
								<div class="review-status-alert review-status-danger" id="pendingEvidenceMessage">
									<div class="review-status-icon">
										<i class="fa fa-times"></i>
									</div>

									<div class="review-status-content">
										<strong>
											<?= (int) $pendingEvidenceCount ?>
											Corrective Actions needs review
										</strong>
										<span>
											You cannot close out the Compliance Review when evidence has been submitted for a corrective action.
										</span>
									</div>
								</div>
							<?php } ?>

						<!-- Generate Overview -->
						<button type="button" class="btn generate-overview-btn mb-3" id="closeComplianceReview"
							<?= (($pendingCorrectiveCount ?? 0) > 0 || ($pendingEvidenceCount ?? 0) > 0) ? 'disabled' : '' ?>>
							Close out Compliance Review
						</button>						
						<button type="button" class="btn submit-report-btn" id="resubmitReport">Resubmit Report</button>

					</div>
				</div>
			<?php } ?>
			
			<input type="hidden" name="cocid" value="<?= $cocid; ?>">
			<input type="hidden" name="plumberid" value="<?= $plumberid; ?>">
			<input type="hidden" name="id" value="<?= $statementid; ?>">
			<input type="hidden" name="auditorid" value="<?php echo $userid; ?>">			
			<input type="hidden" value="<?php echo $settings['refix_period']; ?>" name="default_refix">			
			<input type="hidden" name="workmanshippoint" id="workmanshippoint">
			<input type="hidden" name="plumberverificationpoint" id="plumberverificationpoint">
			<input type="hidden" name="cocverificationpoint" id="cocverificationpoint">
			<input type="hidden" name="reviewpoint" id="reviewpoint">	
			<input type="submit" name="submit" id="submit" class="displaynone">
		</form>

	</div>
	<!-- Right side -->
	<div class="col-md-7">		

		<div class="audit-content">
			<div class="audit-content-header">

				<div>
					<h6 class="mb-0" id="auditTabTitle">Audit Findings</h6>
				</div>

				<!-- Hamburger -->
				<div class="dropdown">

					<button class="btn audit-menu-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Switch Tab" >
						<i class="fa fa-bars"></i>
					</button>

					<ul class="dropdown-menu dropdown-menu-end audit-tabs-menu">

						<li>
							<button class="dropdown-item active" type="button" data-tab-target="#audit-findings-tab" data-tab-title="Audit Findings">
								<i class="fa fa-file-alt me-2"></i>Audit Findings
							</button>
						</li>
						<?php if($pagetype != 'view'){ ?>
						<li>
							<button class="dropdown-item" type="button" data-tab-target="#findings-tab" data-tab-title="Add Findings">
								<i class="fa fa-file-alt me-2"></i>Add Findings
							</button>
						</li>
						<?php } ?>

						<li>
							<button class="dropdown-item" type="button" data-tab-target="#coc-details-tab" data-tab-title="COC Details">
								<i class="fa fa-file-contract me-2"></i>COC Details
							</button>
						</li>
						<li>
							<button class="dropdown-item" type="button" data-tab-target="#plumber-details-tab"  data-tab-title="Plumber Details">
								<i class="fa fa-user me-2"></i>Plumber Details
							</button>
						</li>						
						<li>
							<button class="dropdown-item" type="button" data-tab-target="#auditor-chat-tab" data-tab-title="Auditor Chat">
								<i class="fa fa-comments me-2"></i>Auditor Chat
							</button>
						</li>
					</ul>

				</div>

			</div>
			<!-- tab content -->
			<div class="tab-content audit-tab-content py-4">

				<!-- Review Findings  -->
				<div class="audit-tab-panel active" id="audit-findings-tab" role="tabpanel">

					<!-- Review Findings -->
					<div class="card auditor-theme-primarycard mb-3">

						<!-- Header -->
						<div class="card-header p-1 d-flex justify-content-between align-items-center">

							<h6 class="mb-0 title--secondary"><i class="fa fa-file-alt me-2"></i>Review Findings</h6>

							<?php if($pagetype != 'view'){ ?>

							<button type="button" class="btn auditor-theme-btn-primary btn-sm" id="goToAddFindings">
								Add Findings
							</button>
							<?php } ?>

						</div>
						
						<!-- Findings Filter -->
						<div class="card-body py-2 p-md-0">

							<div class="d-flex justify-content-between align-items-center mb-2">
								<p class="finding-desc">Filter Findings</p>
							</div>


							<div class="row g-2">

								<!-- Compliments -->
								<div class="col-md-3">

        							<label class="filter-finding-card corrective w-100">
										<input type="radio" name="finding_filter" value="3" class="finding-filter">

										<svg width="29" height="24" viewBox="0 0 29 24" fill="none" xmlns="http://www.w3.org/2000/svg">

											<path d="M2.145 9.6h4.8V24h-4.8zm24 1.44c0-1.44-1.08-2.64-2.52-2.64h-7.44l1.08-5.04.023-.384a1.9 1.9 0 0 0-.552-1.332L15.345 0l-7.68 7.68a2.45 2.45 0 0 0-.72 1.716V21.6c0 1.32 1.08 2.4 2.4 2.4h10.8c.997 0 1.849-.6 2.209-1.464l3.624-8.46a2.4 2.4 0 0 0 .168-.876z"
												fill="#99af33"/>
										</svg>

										<strong>Compliments</strong>

										<span><?= $compliment_count ?? 0 ?></span>

									</label>

								</div>

								<!-- Cautionary -->
								<div class="col-md-3">

        							<label class="filter-finding-card cautionary w-100">
										<input type="radio" name="finding_filter" value="2" class="finding-filter">

										<i class="fa fa-exclamation-triangle"></i>

										<strong>Cautionary</strong>

										<span><?= $cautionary_count ?? 0 ?></span>

									</label>

								</div>

								<!-- Disclosures -->
								<div class="col-md-3">

        							<label class="filter-finding-card disclosures w-100">
										<input type="radio" name="finding_filter" value="5" class="finding-filter">

										<i class="fa fa-info-circle"></i>

										<strong>Disclosures</strong>

										<span><?= $disclosure_count ?? 0 ?></span>

									</label>

								</div>

								<!-- Corrective Actions -->
								<div class="col-md-3">

        							<label class="filter-finding-card corrective w-100">
										<input type="radio" name="finding_filter" value="1" class="finding-filter">

										<svg width="28" height="24" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#a)"><path d="M16.492 5.435a1.263 1.263 0 0 0 0 1.768l2.02 2.02a1.263 1.263 0 0 0 1.768 0l4.76-4.76a7.577 7.577 0 0 1-10.026 10.026l-8.726 8.726a2.679 2.679 0 1 1-3.789-3.788l8.727-8.726A7.577 7.577 0 0 1 21.253.674z" fill="#f44f4f"/></g><defs><clipPath id="a"><path fill="#fff" d="M0 0h27.429v24H0z"/></clipPath></defs></svg>

										<strong>Corrective Actions</strong>

										<span><?= $corrective_count ?? 0 ?></span>

									</label>

								</div>

							</div>

						</div>

					</div>
					<!-- REVIEW FINDINGS LIST -->


					<div class="review-findings-list" id="reviewFindingsList"></div>

				</div>

				<!-- Add Findings  -->
				<div class="audit-tab-panel" id="findings-tab" role="tabpanel">

					<form class="reviewform" id="addFindingsForm">

						<!-- Installation type-->
						<div class="card auditor-theme-primarycard mb-3 findings-card">

							<div class="card-body p-md-0">

								<h6 class="mb-1 title--secondary">
									Installation Type
								</h6>

								<p class="content-primary text-secondary mb-3">
									Select the parts of the installation that the finding relates to.
								</p>

								<div class="row g-2">

									<!-- Installation Type -->
									<?php if(isset($installationtype) && !empty($installationtype)){ 
										foreach($installationtype as $ins_type){
									?>
									<div class="col-12 col-md-6 col-lg-3">
										<label class="installation-option">
											<input type="radio" name="installation_type" value="<?=  $ins_type['id']; ?>"> 
											<span class="installation-radio"></span>
											<span class="installation-text"><?= $ins_type['name']; ?></span>
										</label>
									</div>
									<?php } } ?>					

								</div>

							</div>
						</div>

						<!-- Findings -->
						<div class="findings-heading mb-2">
							<h6 class="title--secondary mb-1">Findings</h6>

							<p class="content-primary text-secondary mb-0">
								Add findings to the parts of the installation that the finding relates to.
							</p>
						</div>
						
						<div class="accordion findings-accordion review-findings-list" id="findingsAccordion">

							<div class="render-message text-center text-muted py-4" id="findingsLoadingMessage">
								Please select an Installation Type.
							</div>


						</div>

						<input type="hidden" value="1" name="status" id="r_status">

						<input type="hidden" value="<?php echo $cocid; ?>" name="cocid">

						<input type="hidden" value="<?php echo $userid; ?>" name="auditorid">

						<input type="hidden" value="<?php echo $plumberid; ?>" name="plumberid">

						<input type="hidden" value="<?php echo $onhold_days; ?>" name="refixperiod">

						<div class="text-end mt-4 d-none" id="submitFindingswrapper">
							<button type="submit" class="btn auditor-theme-btn-primary">
								<i class="fa fa-plus me-2"></i>
								Add Findings
							</button>
						</div>
					</form>
				</div>



				<!-- COC Details-->
				<div class="audit-tab-panel" id="coc-details-tab" role="tabpanel">

					<!-- Job Details -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">							

							<h5 class="title--secondary"><i class="fa fa-calendar-check me-2"></i>Job Details</h5>

							<div class="coc-detail-list">

								<div class="coc-detail-row">
									<span>Work Completion Date</span>
									<strong><?= !empty($completiondate) ? $completiondate	: '-'; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Date COC Logged</span>
									<strong><?= !empty($coclogdate) ? $coclogdate	: '-'; ?></strong>
								</div>

							</div>

						</div>

					</div>


					<!-- Installation Photos -->
					<div class="card auditor-theme-primarycard mb-3">
					
						<div class="p-1">
							<h6 class="title--secondary"><i class="fa fa-calendar-check me-2"></i>Installation Details</h6>
							<p class="content-primary"><?=  $cl_installation_detail; ?></p>
						</div>


						<div class="card-body p-md-0">
							<?php if(count($file2) > 0){ ?>

							<div class="form-group fieldset-input ">
								<label>Installation Images</label>
								<div class="installation-photo-grid-section p-3">
									<div class="installation-photo-grid pswp-gallery">
										<?php foreach ($file2 as $key => $value) {												
													$explodefile2 	= explode('.', $value);
													$extfile2 		= array_pop($explodefile2);
													$file1img 		= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$value;
															
										?>
												<a href="<?php echo $filepath.$value; ?>" class="pswp-link installation-photo-item">
													<img src="<?php echo $file1img; ?>" class="installation-photo">
												</a>
												<!-- <?php //if($logdate==''){ ?>
													<i class="fa fa-times"></i>
												<?php //} ?> -->
										<?php } ?>

											<!-- Sample images - remove when actual photo array is available -->
											<!-- <div class="installation-photo-item">
												<img
													src="<?//= base_url('assets/images/coc-placeholder.jpg'); ?>"
													alt="Installation Photo"
													class="installation-photo"
												>
											</div> -->

										<?php //} ?>

									</div>
								</div>
							</div>
							<?php } ?>


						</div>



					</div>


					<!-- Installation Type -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<div class="coc-collapse-header">

								<h5 class="title--secondary mb-0">
									<svg width="12" height="12" viewBox="0 0 12 12" fill="none"
										xmlns="http://www.w3.org/2000/svg">
										<path d="M4 2.5L7.5 6L4 9.5"
											stroke="currentColor"
											stroke-width="1.3"
											stroke-linecap="round"
											stroke-linejoin="round"/>
									</svg>
									Installation Type
								</h5>

							</div>

							<div class="installation-type-list">

								<?php foreach ($cl_installation as $key => $value) { 

									if (!empty($installationtypeid) && in_array($value['id'], $installationtypeid)){ ?>

									<span class="installation-type-badge">
										<?php echo $value['name']; ?>
									</span>

								<?php } }?>
								<?php if(count($cl_specialisations) > 0){ 
									foreach ($cl_specialisations as $key => $value) { 
										if (!empty($specialisationsid) && in_array($value['id'], $specialisationsid)){ ?>

											<span class="installation-type-badge">
												<?php echo $value['name']; ?>
											</span>

								<?php } }} ?>
							</div>

						</div>

					</div>


					<!-- Owner Details -->
					<div class="card auditor-theme-primarycard mb-3">
						<div class="card-body p-md-0">

							<h5 class="title--secondary"><i class="fa-solid fa-user me-2"></i>Owner's Details</h5>

							<div class="coc-detail-list">

								<div class="coc-detail-row">
									<span>Name</span>
									<strong>
										<?= !empty($owner_name) ? $owner_name : '-'; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Mobile Contact</span>
									<strong>
										<?= !empty($owner_contactno) ? $owner_contactno : '-'; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Alternate Contact</span>
									<strong>
										<?= !empty($owner_alternateno) ? $owner_alternateno : '-'; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Email Address</span>
									<strong>
										<?= !empty($owner_email) ? $owner_email : '-'; ?>
									</strong>
								</div>

							</div>

						</div>
					</div>


					<!-- Site Location -->
					<div class="card auditor-theme-primarycard mb-3">
						<div class="card-body p-md-0">

							<h5 class="title--secondary"><i class="fa-solid fa-location-dot me-2"></i>Site Location
							</h5>

							<div class="coc-detail-list">

								<div class="coc-detail-row">
									<span>Complex Name</span>
									<strong>
										<?= !empty($owner_address) ? $owner_address : ''; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>House Number</span>
									<strong>
										<?= !empty($owner_house_no) ? $owner_house_no : ''; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Street Name</span>
									<strong>
										<?= !empty($owner_street) ? $owner_street : ''; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Suburb</span>
									<strong>
										<?= !empty($owner_suburb) ? $owner_suburb : '-'; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>City</span>
									<strong>
										<?= !empty($owner_city) ? $owner_city : '-'; ?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>Province</span>
									<strong>
										<?= !empty($owner_province) ? $owner_province : '-'; ?>
									</strong>
								</div>

							</div>

						</div>
					</div>


					<!-- Insurance & Claim -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<h5 class="title--secondary"><i class="fa fa-calendar-check me-2"></i>Insurance & Claim</h5>

							<div class="coc-detail-list">

								<div class="coc-detail-row">
									<span>Insurance</span>
									<strong>
										<?= (($insuranceAgencies!='') ? ($insuranceAgencies['name'].' - '):(($sel_insurance_agencies=='0') ? 'Not Applicable':'-'))?>
									</strong>
								</div>

								<div class="coc-detail-row">
									<span>COC Claim</span>
									<strong>
										<?= !empty($orderno) ? $orderno : '-'; ?>
									</strong>
								</div>

							</div>

						</div>

					</div>

				</div>


				<!-- Plumber Details  -->
				<div class="audit-tab-panel" id="plumber-details-tab" role="tabpanel">

					<!-- Specializations -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<h5 class="title--secondary">
								<svg width="14" height="14" viewBox="0 0 14 14" fill="none"
									xmlns="http://www.w3.org/2000/svg">
									<path
										d="M8.62 3.17a.737.737 0 0 0 0 1.032L9.798 5.38a.737.737 0 0 0 1.032 0l2.777-2.777a4.42 4.42 0 0 1-5.85 5.85l-5.09 5.09a1.562 1.562 0 1 1-2.21-2.21l5.091-5.09a4.42 4.42 0 0 1 5.849-5.85z"
										fill="currentColor"/>
								</svg>
								Specializations
							</h5>
							<div class="row">

								<?php 
									foreach ($specialisations as $key => $value) {
								?>

								<div class="col-md-4 col-6 mb-2">
									<div class="specialization-item">
										<span class="specialization-dot <?php echo (in_array($key, $plumberspecialisationsid)) ? 'active' : ''; ?>"></span>
										<span><?php echo $value; ?></span>
									</div>
								</div>
								<?php } ?>							

							</div>

						</div>

					</div>

					<!-- Contact Details -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<h5 class="title--secondary">
								<svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M8 14A7 7 0 1 0 8 0a7 7 0 0 0 0 14M6.906 9.188h.657v-1.75h-.657a.655.655 0 0 1-.656-.657c0-.363.293-.656.656-.656H8.22c.363 0 .656.293.656.656v2.407h.219c.363 0 .656.292.656.656a.655.655 0 0 1-.656.656H6.906a.655.655 0 0 1-.656-.656c0-.364.293-.656.656-.656M8 3.5a.875.875 0 1 1 0 1.75.875.875 0 0 1 0-1.75" fill="#233a5c"/>
								</svg>
								Contact Details
							</h5>

							<div class="plumber-contact-details">

								<div class="contact-detail-row">
									<span class="contact-label">Mobile Phone Number</span>
									<span class="contact-value">
										<?= !empty($plumbermobile) ? $plumbermobile : '-'; ?>
									</span>
								</div>

								<div class="contact-detail-row">
									<span class="contact-label">Work Phone Number</span>
									<span class="contact-value">
										<!-- <?//= !empty($plumberwork) ? $plumberwork : '-'; ?> -->
										 <?php echo !empty($plumberwork) ? $plumberwork : $plumbermobile; ?>
									</span>
								</div>

								<div class="contact-detail-row">
									<span class="contact-label">Email Address</span>
									<span class="contact-value">
										<?= !empty($plumberemail) ? $plumberemail : '-'; ?>
									</span>
								</div>

							</div>

						</div>

					</div>

					<!-- Plumber History -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<h5 class="title--secondary">
								<svg width="14" height="14" viewBox="0 0 14 14" fill="none"
									xmlns="http://www.w3.org/2000/svg">
									<path
										d="M8.62 3.17a.737.737 0 0 0 0 1.032L9.798 5.38a.737.737 0 0 0 1.032 0l2.777-2.777a4.42 4.42 0 0 1-5.85 5.85l-5.09 5.09a1.562 1.562 0 1 1-2.21-2.21l5.091-5.09a4.42 4.42 0 0 1 5.849-5.85z"
										fill="currentColor"/>
								</svg>
								Plumber History - AI Overview
							</h5>

							<div class="ai-overview-box">
								<?= !empty($plumber_ai_overview)
									? nl2br(htmlspecialchars($plumber_ai_overview))
									: 'Field with Auto Generated content from AI Generated Report. This would be a paragraph summarizing plumber PSC performance.'; ?>
							</div>

						</div>

					</div>

					<!-- Plumber Performance -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<h5 class="title--secondary">
								<svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#a)">
									<path d="M1.25 7a7 7 0 1 1 14 0 7 7 0 0 1-14 0m7.875-4.375a.875.875 0 1 0-1.75 0 .875.875 0 0 0 1.75 0m-.875 8.75a1.752 1.752 0 0 0 1.255-2.97l1.753-3.984a.657.657 0 0 0-1.2-.527L8.301 7.875H8.25c-.965 0-1.75.785-1.75 1.75s.785 1.75 1.75 1.75M6.063 3.938a.875.875 0 1 0-1.75 0 .875.875 0 0 0 1.75 0M3.875 7.874a.875.875 0 1 0 0-1.75.875.875 0 0 0 0 1.75M13.5 7a.875.875 0 1 0-1.75 0 .875.875 0 0 0 1.75 0" fill="#233a5c"/></g>
									<defs><clipPath id="a"><path fill="#fff" d="M0 0h16.5v14H0z"/></clipPath></defs>
								</svg>
								Plumber Performance
							</h5>

							<div class="row performance-row px-3">

								<!-- Professional Standing Score -->
								<div class="col-md-6 mb-3">

									<div class="performance-item">

										<div class="performance-label">
											<span>Professional Standing Score</span>
											<strong><?= $overall['overallScore'] ?? 0; ?>%</strong>
										</div>

										<div class="performance-progress">
											<div
												class="performance-progress-bar"
												style="width: <?= $overall['overallScore'] ?? 85; ?>%;">
											</div>
										</div>

									</div>

								</div>


								<!-- Field Performance Score -->
								<div class="col-md-6 mb-3">

									<div class="performance-item">

										<div class="performance-label">
											<span>Field Performance Score</span>
											<strong><?= $overall['field_performance_score'] ?? 0; ?>%</strong>
										</div>

										<div class="performance-progress">
											<div
												class="performance-progress-bar"
												style="width: <?= $overall['field_performance_score'] ?? 0; ?>%;">
											</div>
										</div>

									</div>

								</div>


								<!-- Audit Performance Score -->
								<div class="col-md-6 mb-3">

									<div class="performance-item">

										<div class="performance-label">
											<span>Audit Performance Score</span>
											<strong><?= round($overall['audit_scores'] * $overall['aps_factor']) ?? 0; ?>%</strong>
										</div>

										<div class="performance-progress">
											<div
												class="performance-progress-bar"
												style="width: <?= round($overall['audit_scores'] * $overall['aps_factor']) ?? 0; ?>%;">
											</div>
										</div>

									</div>

								</div>


								<!-- CPD Score -->
								<div class="col-md-6 mb-3">

									<div class="performance-item">

										<div class="performance-label">
											<span>CPD Score</span>
											<strong><?= $overall['cpd_point_score'] ?? 0; ?></strong>
										</div>

										<div class="performance-progress">
											<div
												class="performance-progress-bar"
												style="width: <?= $overall['cpd_point_score'] ?? 0; ?>%;">
											</div>
										</div>

									</div>

								</div>

							</div>

						</div>

					</div>

					<!-- Corrective Action History -->
					<div class="card auditor-theme-primarycard mb-3">

						<div class="card-body p-md-0">

							<h5 class="title--secondary">
								<svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#a)">
									<path d="M3 1c0-.553-.391-1-.875-1S1.25.447 1.25 1v10.5c0 1.381.979 2.5 2.188 2.5h10.937c.484 0 .875-.447.875-1s-.391-1-.875-1H3.438C3.197 12 3 11.775 3 11.5zm11.118 2.706a1.105 1.105 0 0 0 0-1.415.8.8 0 0 0-1.239 0L10 5.584 8.43 3.791a.8.8 0 0 0-1.238 0l-3.063 3.5a1.105 1.105 0 0 0 0 1.415c.342.39.897.39 1.239 0l2.444-2.79 1.57 1.793a.8.8 0 0 0 1.239 0l3.5-4z" fill="#233a5c"/></g><defs><clipPath id="a"><path fill="#fff" d="M0 0h16.5v14H0z"/></clipPath></defs>
								</svg>
								Corrective Action History
							</h5>

							<div class="row">

								<!-- Completed -->
								<div class="col-md-6 mb-2">

									<div class="corrective-action-card completed">

										<div class="corrective-action-count">
											<?= $refixcomplete ?? 0; ?>
										</div>

										<div class="corrective-action-content">
											<strong>Completed</strong>

											<span>
												Number of Corrective Actions that have been
												found and completed.
											</span>
										</div>

									</div>

								</div>


								<!-- Not Completed -->
								<div class="col-md-6 mb-2">

									<div class="corrective-action-card not-completed">

										<div class="corrective-action-count">
											<?= $refixincomplete ?? 0; ?>
										</div>

										<div class="corrective-action-content">
											<strong>Not Completed</strong>

											<span>
												Number of Corrective Actions that have not been
												found / completed.
											</span>
										</div>

									</div>

								</div>

							</div>

						</div>

					</div>
				</div>

				<!-- Auditor chat -->
				<div class="audit-tab-panel" id="auditor-chat-tab" role="tabpanel">

					<div class="card auditor-theme-primarycard">

						<div class="card-body p-md-0">

							<h5 class="title--secondary">
								<i class="fa fa-comments"></i>
								Auditor Chat<span id="chatviewed"></span>
							</h5>


							<div class="card bg-transparent">

								<div class="chatcontent" id="chatcontent">

									<!-- <p><a href="javascript:void(0);" data-url="<?php echo isset($seperatechat) ? base_url() . $seperatechat : ''; ?>" id="seperatechat">Open In a separate Chat Window</a></p> -->

								</div>


									<div class="chatfooter fieldset-input">

										<div class="input-group">

											<textarea class="form-control chattext" id="chattext" placeholder="Type your message here"></textarea>

											<!-- <div class="input-group-append"> -->

												<span class="input-group-text">

													<i class="fa fa-paperclip" id="chatattachment"></i>

													<input type="file" name="file" class="displaynone" id="chatattachmentfile">

												</span>

											<!-- </div> -->

										</div>

									</div>

									<audio id="beeepaudio">

										<source src="<?php echo base_url() . 'assets/music/beep.mp3'; ?>" type="audio/mpeg">

										Your browser does not support the audio element.

									</audio>


							</div>

						</div>

					</div>

				</div>

			</div>

		</div>
	</div>
</div>


<!-- Image Library popup -->
<?php
	$this->load->view('imagelibrary/image_library');
?>

<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

<script type="text/javascript">

	var imageLibraryReferenceType = 'coc';
	var imageLibraryReferenceId   = '<?php echo $cocid; ?>';
	var selectedImageLibraryId = '';
	var isViewMode = <?= $pagetype == 'view' ? 'true' : 'false'; ?>;

	var auditInstallationType = $('input[name="audit_installation_type"]:checked').val();
	
	$('input[name="audit_installation_type"]').on('change', function() {
		auditInstallationType = $(this).val();
		console.log('auditInstallationType changed:', auditInstallationType);
	});

	console.log('auditInstallationType:', auditInstallationType);
	
	$(document).ready(function () {

		$('.auditdate[data-date="datepicker"]').datepicker({
			format: 'dd-mm-yyyy',
			autoclose: true,
			todayHighlight: true
		});

	});

</script>
<script>

	var workmanshippt = JSON.parse('<?php echo json_encode($workmanshippt); ?>');

	var plumberverificationpt = JSON.parse('<?php echo json_encode($plumberverificationpt); ?>');

	var cocverificationpt = JSON.parse('<?php echo json_encode($cocverificationpt); ?>');


	// added on 24-09-2026 

		function switchAuditTab(target, title) {

			// Remove active tab
			$('.audit-tab-panel').removeClass('active');

			// Show selected tab
			$(target).addClass('active');

			// Update page title
			$('#auditTabTitle').text(title);

			// Update dropdown active state
			$('.audit-tabs-menu .dropdown-item').removeClass('active');

			$('.audit-tabs-menu .dropdown-item').each(function () {

				if ($(this).data('tab-target') === target) {
					$(this).addClass('active');
				}

			});

		}

		// Hamburger menu tab click
		$('.audit-tabs-menu .dropdown-item').on('click', function () {

			var target = $(this).data('tab-target');
			var title  = $(this).data('tab-title');

			switchAuditTab(target, title);

		});


		// Review Findings -> Add Findings
		$('#goToAddFindings').on('click', function () {

			switchAuditTab('#findings-tab', 'Add Findings');

		});

		$('#manage-findingd-btn').on('click', function () {

			switchAuditTab('#audit-findings-tab', 'Audit Findings');

		});

		$('#goToPlumberDetails').on('click',function(){
			switchAuditTab('#plumber-details-tab', 'Plumber Details');

		});


	// function saveAuditInput(field, value) {

	// 	ajax(
	// 		'<?php echo base_url() . "ajax/index/ajaxsaveauditinput"; ?>',
	// 		{
	// 			cocid: '<?php echo $cocid; ?>',
	// 			plumberid: '<?php echo $plumberid; ?>',
	// 			auditorid: '<?php echo $auditorid; ?>',
	// 			statementid: '<?php echo $statementid; ?>',
	// 			field: field,
	// 			value: value
	// 		},
	// 		'',
	// 		{
	// 			success: function(data) {

	// 				if (typeof data === 'string') {
	// 					data = JSON.parse(data);
	// 				}

	// 				if (data.status != '1') {
	// 					console.log(
	// 						'Unable to save ' + field + ':',
	// 						data.message
	// 					);
	// 				}
	// 			}
	// 		}
	// 	);
	// }

	function saveAuditInput(field, value) {
		var points = pointcalculation();

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxsaveauditinput"; ?>',
			{
				cocid: '<?php echo $cocid; ?>',
				plumberid: '<?php echo $plumberid; ?>',
				auditorid: '<?php echo $auditorid; ?>',
				statementid: '<?php echo $statementid; ?>',
				field: field,
				value: value,

				// Include these for the backend to validate/recalculate.
				workmanshippoint: points.workmanshippoint,
				plumberverificationpoint: points.plumberverificationpoint,
				cocverificationpoint: points.cocverificationpoint,
				reviewpoint: points.reviewpoint,
				point: points.point
			},
			'',
			{
				success: function (data) {
					if (typeof data === 'string') {
						try {
							data = JSON.parse(data);
						} catch (e) {
							console.error('Invalid auto-save response:', data);
							return;
						}
					}

					if (!data || data.status != '1') {
						console.error(
							'Unable to save ' + field + ':',
							data ? data.message : 'Unknown error'
						);
					}
				}
			}
		);
	}
	//update compliance status
	$(document).ready(function () {
		updateComplianceReviewStatus();
		updateReviewFindingsStatus();
	});

	$(document).on('change', 'input[name="audit_installation_type"]', function () {
		saveAuditInput('audit_installation_type', $(this).val());
		updateComplianceReviewStatus();
	});

	$(document).on('change', 'input[name="auditdate"]', function () {
		saveAuditInput('auditdate', $(this).val());
		updateComplianceReviewStatus();
	});

	$(document).on('blur', 'input[name="access_granted"]', function () {
		saveAuditInput('access_granted', $(this).val());
		updateComplianceReviewStatus();
	});	

	$(document).on('change', '#plumberverification', function () {

		saveAuditInput('plumberverification',$(this).is(':checked') ? '1' : '0');

		updateComplianceReviewStatus();
	});

	$(document).on('change', '#cocverification', function () {

		saveAuditInput('cocverification',$(this).is(':checked') ? '1' : '0');
		updateComplianceReviewStatus();
	});

	$(document).on('blur', 'textarea[name="general_comments"]', function () {
		saveAuditInput('general_comments', $(this).val());
		updateComplianceReviewStatus();

	});


	
	function getPointValue(pointMap, key) {
		var value = pointMap[key];

		return parseFloat(
			String(value == null ? '0' : value).replace(/\+/g, '')
		) || 0;
	}

	function pointcalculation() {
		var workmanship = $('#workmanship').val() || '0';

		var plumberverification =
			$('#plumberverification').is(':checked') ? '1' : '0';

		var cocverification =
			$('#cocverification').is(':checked') ? '1' : '0';

		var workmanshipval =
			getPointValue(workmanshippt, workmanship);

		var plumberverificationval =
			getPointValue(plumberverificationpt, plumberverification);

		var cocverificationval =
			getPointValue(cocverificationpt, cocverification);

		// Legacy rows only. Connect this to the new findings'
		// actual point values when that point-allocation rule is defined.
		var reviewval = 0;

		$('.reviewappend').each(function () {
			var pointText = $(this).find('td:eq(6)').text().trim();
			reviewval += parseFloat(pointText.replace(/\+/g, '')) || 0;
		});

		var total = workmanshipval +
			plumberverificationval +
			cocverificationval +
			reviewval;

		$('#workmanshippoint').val(workmanshipval);
		$('#plumberverificationpoint').val(plumberverificationval);
		$('#cocverificationpoint').val(cocverificationval);
		$('#reviewpoint').val(reviewval);
		$('#point').val(total);

		return {
			workmanshippoint: workmanshipval,
			plumberverificationpoint: plumberverificationval,
			cocverificationpoint: cocverificationval,
			reviewpoint: reviewval,
			point: total
		};
	}


	function updateReviewFindingsStatus() {
		var complimentCount = parseInt('<?php echo (int) ($compliment_count ?? 0); ?>');
		var disclosureCount = parseInt('<?php echo (int) ($disclosure_count ?? 0); ?>');
		var cautionaryCount = parseInt('<?php echo (int) ($cautionary_count ?? 0); ?>');
		var correctiveCount = parseInt('<?php echo (int) ($corrective_count ?? 0); ?>');
		

		var totalFindings = complimentCount + disclosureCount + cautionaryCount + correctiveCount;
		 	console.log({
			complimentCount,
			disclosureCount,
			cautionaryCount,
			correctiveCount,
			totalFindings
		});
	
		console.log('Status element count:', $('#reviewFindingsStatus').length);
		console.log('Title element count:', $('#reviewFindingsStatusTitle').length);
		console.log('Text element count:', $('#reviewFindingsStatusText').length);


		if(totalFindings == 0) {
			$('#reviewFindingsStatus')
				.removeClass('review-status-success')
				.addClass('review-status-warning');

			$('#reviewFindingsStatus .review-status-icon')
				.html('<i class="fa fa-exclamation-triangle" style="color: #EF4B4B;"></i>');

			$('#reviewFindingsStatusTitle')
				.text('No Review Findings');

			$('#reviewFindingsStatusText')
				.text('No audit findings have been recorded.');

			return;

		}else{

			$('#reviewFindingsStatus')
				.removeClass('review-status-warning')
				.addClass('review-status-success');
						
			$('#reviewFindingsStatus .review-status-icon')
				.html('<i class="fa fa-check"></i>');
			
			$('#reviewFindingsStatusTitle')
				.text('Review Findings');

			$('#reviewFindingsStatusText')
				.text(totalFindings + ' audit finding(s) have been recorded.');

		}
	}
	

	function updateComplianceReviewStatus() {

		var complianceData = getComplianceReviewData();

		var isComplete = complianceData.audit_installation_type && complianceData.auditdate && complianceData.access_granted &&
			complianceData.workmanship;

		if (isComplete) {

			$('#complianceReviewStatus')
				.removeClass('review-status-danger')
				.addClass('review-status-success');

			$('#complianceReviewStatus .review-status-icon')
				.html('<i class="fa fa-check"></i>');

			$('#complianceReviewStatusText')
				.text('Compliance Review has been completed');

			$('#generateOverview').prop('disabled', false);

		} else {

			$('#complianceReviewStatus')
				.removeClass('review-status-success')
				.addClass('review-status-danger');

			$('#complianceReviewStatus .review-status-icon')
				.html('<i class="fa fa-times"></i>');

			$('#complianceReviewStatusText')
				.text('Compliance Review has not been completed');

			$('#generateOverview').prop('disabled', true);
		}

		updateReviewFindingsStatus();
	}

	function getComplianceReviewData() {

		var auditInstallationType =$('input[name="audit_installation_type"]:checked').val() || '';
		var auditDate =	$('input[name="auditdate"]').val() || '';
		var accessGranted =$('input[name="access_granted"]').val() || '';
		var workmanship = $('#workmanship').val() || '';
		var plumberVerification = $('#plumberverification').is(':checked') ? '1' : '0';
		var cocVerification = $('#cocverification').is(':checked') ? '1' : '0';
		var generalComments = $('textarea[name="general_comments"]').val() || '';

		return {
			audit_installation_type: auditInstallationType,
			auditdate: auditDate,
			access_granted: accessGranted,
			workmanship: workmanship,
			plumberverification: plumberVerification,
			cocverification: cocVerification,
			general_comments: generalComments
		};
	}


	function validateComplianceReview(data) {

		if (!data.audit_installation_type) {
			alert('Please select Installation Type.');
			return false;
		}

		if (!data.auditdate) {
			alert('Please select Date of Audit.');
			return false;
		}

		if (!data.access_granted) {
			alert('Please enter Access Granted By.');
			return false;
		}

		if (!data.workmanship) {
			alert('Please select Overall Workmanship.');
			return false;
		}

		return true;
	}

	$(document).on('click', '#generateOverview', function (e) {

		e.preventDefault();

		var _this = $(this);

		var postData = {
			'cocid': '<?php echo $cocid; ?>',
			'plumberid': '<?php echo $plumberid; ?>',
			'auditorid': '<?php echo $auditorid; ?>',
			'statementid': '<?php echo $statementid; ?>',
			'audit_installation_type': $('input[name="audit_installation_type"]:checked').val() || '',
			'auditdate': $('input[name="auditdate"]').val() || '',
			'access_granted': $('input[name="access_granted"]').val() || '',
			'workmanship': $('#workmanship').val() || '',
			'plumberverification': $('input[name="plumberverification"]:checked').val() || '',
			'cocverification': $('input[name="cocverification"]:checked').val() || '',
			'general_comments': $('textarea[name="general_comments"]').val() || '',
			'installation_image_library_ids': getInstallationImageIds()
		};

		if (!validateComplianceReview(postData)) {
			return;
		}

		_this.prop('disabled', true);

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxgenerateoverview"; ?>',
			postData,
			'',
			{
				success: function(data) {

					if (typeof data === 'string') {
						data = JSON.parse(data);
					}

					_this.prop('disabled', false);

					if (data.status == '1') {
						window.location.reload();
						return;
					}

					alert(data.message || 'Unable to generate overview.');
				}
			}
		);
	});

	$(document).on('click', '#submitReport', function (e) {

		e.preventDefault();

		var $form = $('#complianceReviewForm');

		var installationImages = getInstallationImageIds();

		console.log('Installation Images:', installationImages);

		$form.find('input[name="installation_image_library_ids[]"]').remove();

		$.each(installationImages, function (index, imageId) {

			if (imageId) {

				$('<input>', {
					type: 'hidden',
					name: 'installation_image_library_ids[]',
					value: imageId
				}).appendTo($form);

			}

		});

		console.log('Form Data:', $form.serialize());

		$form.validate().cancelSubmit = true;

		$('#submit').attr('value', 'submitreport').click();

	});

	$(document).on('click', '#resubmitReport', function (e) {
		e.preventDefault();

		if (!confirm('Are you sure you want to resubmit the report?')) {
			return;
		}

		var $form = $('#complianceReviewForm');
		var installationImages = getInstallationImageIds();

		$form.find('input[name="installation_image_library_ids[]"]').remove();

		$.each(installationImages, function (index, imageId) {
			if (imageId) {
				$('<input>', {
					type: 'hidden',
					name: 'installation_image_library_ids[]',
					value: imageId
				}).appendTo($form);
			}
		});

		$form.validate().cancelSubmit = true;
		$('#submit').val('resubmitreport').click();
	});

	$(document).on('click', '#closeComplianceReview', function (e) {
		e.preventDefault();

		if (!confirm('Are you sure you want to close out this Compliance Review?')) {
			return;
		}

		var $form = $('#complianceReviewForm');
		var installationImages = getInstallationImageIds();

		$form.find('input[name="installation_image_library_ids[]"]').remove();

		$.each(installationImages, function (index, imageId) {
			if (imageId) {
				$('<input>', {
					type: 'hidden',
					name: 'installation_image_library_ids[]',
					value: imageId
				}).appendTo($form);
			}
		});

		$form.validate().cancelSubmit = true;
		$('#submit').val('finalizereport').click();
	});

	
	function getInstallationImageIds() {

		return $('input[name="installation_image_library_ids[]"]').map(function () {
				return $(this).val();
			})
			.get();
	}

	function loadSavedInstallationImages() {

		if (!savedInstallationImageIds.length) {
			return;
		}

		$.each(savedInstallationImageIds, function(index, imageId) {

			var $image = $(
				'.image-library-popup-image[data-image-id="' +
				imageId +
				'"]'
			);

			if (!$image.length) {
				return;
			}

			var imageUrl = $image.find('img').attr('src');
			var imageName = $image.find('img').attr('alt') || 'Installation Image';

			var html = `
				<div
					class="image-library-selected-image"
					data-image-library-id="${imageId}">

					<input
						type="hidden"
						name="installation_image_library_ids[]"
						value="${imageId}">

					<div class="image-library-selected-image-wrapper">

						<img
							src="${imageUrl}"
							alt="${escapeHtml(imageName)}">

						<button
							type="button"
							class="image-library-selected-view"
							data-id="${imageId}"
							title="View / Edit">

							<i class="fa fa-eye"></i>

						</button>

					</div>

				</div>
			`;

			$('#preview-template').append(html);
		});
	}


	var statusValue;


	$(document).on('change', '.reviewtype', function() {

		var _this = $(this);
		var f_id = _this.closest('.finding-card').data('review-id');

		console.log('findingd_id',f_id);
		var typeVal = _this.val();
		console.log('review type',typeVal);


		ajax(
			'<?php echo base_url() . "ajax/index/ajaxfindingaction"; ?>',
			{
				id: f_id,
				reviewtype:typeVal,
				action: 'change-finding-type'
			},
			function (response) {

				if (typeof response === 'string') {
					response = JSON.parse(response);
				}

				if (response.status == '1') {

					switchAuditTab('#audit-findings-tab', 'Audit Findings');
					window.location.reload();
					return;				

				} else {
			
					alert(
						response.message ||
						'Unable to change the review type.'
					);
				}
			}
		);

	})
</script>
<script>

	// $('input[name="finding_filter"][value="1"]').prop('checked', true).closest('.filter-finding-card').addClass('active');
	$(document).ready(function() {
		loadReviewFindings('');
	});	

	// $(document).ready(function() {
	// 	loadReviewFindings('input[name^="finding_image_library_ids"]');
	// });

	$('#addFindingsForm').on('submit', function(e) {
		e.preventDefault();

		var selectedFindings = [];
		var onhold_days = $('input[name^="default_refix"]').val();

		$('.finding-switch:checked').each(function() {
			var $switch = $(this);
			var findingId = $switch.data('finding-id');
			var images = [];

			$('.finding-image-preview[data-finding-id="' + findingId + '"]')
				.find('input[name^="finding_image_library_ids"]')
				.each(function() {
					images.push($(this).val());
				});

			selectedFindings.push({
				finding_id: findingId,
				installationtype: $switch.data('installation-type'),
				subtype: $switch.data('subtype'),
				statement: $switch.data('statement'),
				reference: $switch.data('reference') || '',
				link: $switch.data('link') || '',
				newbuild_outcome: $switch.data('newbuild-outcome') || '',
				oldbuild_outcome: $switch.data('oldbuild-outcome') || '',
				psc_risk_score: $switch.data('score') || 0,
				comments :$switch.data('comments') || '',
				refixperiod :onhold_days,
				images: images
			});
		});

		if (selectedFindings.length === 0) {
			alert('Please select at least one finding.');
			return false;
		}

		var formData = $(this).serializeArray();
		formData.push({
			name: 'audit_installation_type',
			value: auditInstallationType
		});

		formData.push({
			name: 'selected_findings',
			value: JSON.stringify(selectedFindings)
		});

		formData.push({
			name: 'action',
			value: 'add'
		})

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxfindingaction"; ?>',
			$.param(formData),
			addFindingsResponse
		);
	});

	function addFindingsResponse(response) {
		if (typeof response === 'string') {
			response = JSON.parse(response);
		}

		if (response.status == '1') {
			$('.finding-filter').prop('checked', false);
			$('.filter-finding-card').removeClass('active');

			// loadReviewFindings('');
			window.location.reload();
			return;

        	switchAuditTab('#audit-findings-tab', 'Audit Findings');
		} else {
			alert(response.message || 'Unable to add findings.');
		}
	}

	
	
	$(document).on('change', '.finding-filter', function () {

		var reviewtype = $(this).val();

		$('.filter-finding-card').removeClass('active');

		$(this).closest('.filter-finding-card').addClass('active');

		loadReviewFindings(reviewtype);
	});

	function loadReviewFindings(reviewtype = '') {

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxreviewfindings"; ?>',
			{
				cocid: '<?php echo $cocid; ?>',
				plumber_id:'<?php echo $plumberid; ?>',
				reviewtype: reviewtype
			},
			renderReviewFindings
		);
	}
		
	function renderReviewFindings(response) {

		console.log('renderReviewFindings response', response);

		if (typeof response === 'string') {
			response = JSON.parse(response);
		}

		var $container = $('#reviewFindingsList');

		if (
			response.status != '1' ||
			!response.result ||
			!response.result.length
		) {
			$container.html(
				'<div class="render-message text-center text-muted py-4">' +
				'No findings added.' +
				'</div>'
			);

			return;
		}

		var html = '';

		console.log('response.result',response.result);

		$.each(response.result, function(index, finding) {

			var findingId = finding.id;

			var collapseId = 'reviewFinding' + findingId;
			
			var actionRequired = getActionRequired(finding);
			var findingImages = renderFindingImages(finding);

			var plumberEvidenceImages = renderPlumberEvidenceImages(finding);

			html += `
				<div class="card finding-card" data-type="${finding.finding_type || ''}" data-review-id="${findingId}">
					<div class="finding-top">
						<div class="type-select-wrap">
							<span class="type-icon">
								<i class="${getFindingIcon(finding.reviewtype)}"></i>
							</span>

						<select class="form-select finding-type-select reviewtype" name="finding_type[${findingId}]" ${ isViewMode ? 'disabled' : ''}>

							<option value="3"
								${String(finding.reviewtype) === '3' ? 'selected' : ''}>								
								Compliment
							</option>

							<option value="2"
								${String(finding.reviewtype) === '2' ? 'selected' : ''}>								
								Cautionary
							</option>

							<option value="5"
								${String(finding.reviewtype) === '5' ? 'selected' : ''}>								
								Disclosure
							</option>

							<option value="1"
								${String(finding.reviewtype) === '1' ? 'selected' : ''}>								
								Corrective Actions
							</option>

						</select>

							<i class="fa fa-chevron-down select-arrow"></i>

						</div>

						<span class="impact-pill">
							PSC Impact: ${finding.point || 0}
						</span>

					</div>


					<div class="finding-summary">

						<div class="finding-summary-left">

							<button type="button" class="finding-toggle collapsed" data-bs-toggle="collapse" data-bs-target="#${collapseId}" 
								aria-expanded="false"
								aria-controls="${collapseId}">

								<i class="fa fa-chevron-down toggle-arrow"></i>

								<span>
									${finding.findings || ''}
								</span>

							</button>

							<p class="finding-desc">
								${finding.statementname || ''}
							</p>

						</div>


						<div class="occurrences">

							<span class="occ-label">
								Previous Occurrences
							</span>

							<span class="occ-item occ-like">
								<i class="fa fa-thumbs-up"></i>
								${finding.previous_compliments || 0}
							</span>

							<span class="occ-item occ-warn">
								<i class="fa fa-exclamation-triangle"></i>
								${finding.previous_cautionary || 0}
							</span>

							<span class="occ-item occ-info">
								<i class="fa fa-info-circle"></i>
								${finding.previous_disclosures || 0}
							</span>

							<span class="occ-item occ-fix">
								<i class="fa fa-wrench"></i>
								${finding.previous_corrective || 0}
							</span>

						</div>

					</div>


					<div id="${collapseId}" class="collapse">

						<div class="finding-body">

							<div class="row g-4 mb-1">

								<div class="col-md-6">

									<h6 class="section-title">
										Action Required
									</h6>

									<p class="section-text">
										${actionRequired}
									</p>
								</div>

								<div class="col-md-6">
									<div class="sans-ref">

											<span>
												<i class="fa fa-file-text"></i>
												SANS Reference
											</span>

											<strong>
												${finding.reference || ''}
											</strong>

										</div>
								</div>
							</div>
							
							${'<?php echo $status; ?>' == '3' ? `

								<div class="finding-border mb-4"></div>
							` : `` }

							<h6 class="section-title">Auditor's Findings</h6>

							<div class="row g-4 mb-4">
								

								<div class="col-md-6">
									${['8', '2', '6', '7'].includes(String('<?php echo $status; ?>')) ? `
										<div class="comment-box">
											<label for="comment${findingId}">Auditor Comments</label>
											<textarea
												id="comment${findingId}"
												name="comment[${findingId}]"
												rows="4"
												placeholder="(Optional)"
											>${finding.auditor_comments || ''}</textarea>
										</div>
									` : `
										<div class="auditor-findings-section">
											<div>
												<label class="auditor-comment-label">Auditor Comments</label>
												<div class="auditor-comment-display">
													${finding.auditor_comments || ''}
												</div>
											</div>
										</div>
									`}
								</div>

								<div class="col-md-6">
									${findingImages ? `
										<div class="finding-images">
											${findingImages}
										</div>
									` : ''}
								</div>
							</div>

							${String(finding.evidence_status) !== '0' ? `

								<div class="finding-border mb-4"></div>

								<h6 class="section-title">Plumber Evidence</h6>

								<div class="row g-4 mb-4">
									
									<div class="col-md-6">


										<div class="auditor-findings-section">
											<label class="auditor-comment-label">
												Plumber Comments
											</label>

											<div class="auditor-comment-display">
												${finding.plumber_comments || ''}
											</div>
										</div>

									</div>

									<div class="col-md-6">
										${plumberEvidenceImages ? `
											<div class="finding-images">
												${plumberEvidenceImages}
											</div>
										` : ''}
									</div>

								</div>								

							` : ''}

							${'<?php echo $status; ?>' == '3' && String(finding.evidence_status) == '1' ? `
							

								<div class="d-flex justify-content-between align-items-center">

									<button type="button" class="reject-evidence btn-text" data-id="${findingId}">
										Reject Evidence
									</button>

									<button type="button" class="accept-evidence btn-text" data-id="${findingId}">
										Accept Evidence
									</button>

								</div>

							` : ''}
							
							${'<?php echo $status; ?>' == '2' || '<?php echo $status; ?>' == '7' || '<?php echo $status; ?>' == '8' ? `

								<div class="text-center">

									<button type="button" class="btn-remove" data-id="${findingId}">
										Remove Finding
									</button>

								</div>

							` : ``}

						</div>

					</div>

				</div>
			`;
		});

		$container.html(html);
	}

	function getFindingIcon(reviewtype) {
		switch (String(reviewtype)) {
			case '1':
				return 'fas fa-wrench finding-icon corrective';
			case '2':
				return 'fas fa-exclamation-triangle finding-icon cautionary';
			case '3':
				return 'fas fa-thumbs-up finding-icon compliments';
			case '5':
				return 'fas fa-info-circle finding-icon disclosures';
			default:
				return 'fas fa-file-alt';
		}
	}

	function getActionRequired(finding) {

		switch (String(finding.reviewtype)) {

			case '1':
				return finding.ca_action_required || '';

			case '2':
				return finding.cautionary_action_required || '';

			case '3':
				return '';

			case '5':
				return finding.disclosure_action_required || '';

			default:
				return '';
		}
	}

	// function renderFindingImages(finding) {
	// 	if (!finding.review_images || !finding.review_images.length) {
	// 		return '';
	// 	}

	// 	var html = '';

	// 	$.each(finding.review_images, function(index, image) {
	// 		html += `
	// 			<img
	// 				src="${image}"
	// 				alt="Finding image">
					
	// 		`;
	// 	});

	// 	return html;
	// }
	
	function renderFindingImages(finding) {
		if (!finding.review_images || !finding.review_images.length) {
			return '';
		}

		var html = '';

		$.each(finding.review_images, function(index, image) {
			html += `
				<div class="image-library-selected-image-wrapper">

					<img
						src="<?php echo base_url();?>${image.url}"
						alt="Finding image">

					<button
						type="button"
						class="image-library-selected-view"
						data-id="${image.id}"
						title="View / Edit">

						<i class="fa fa-eye"></i>

					</button>

				</div>
			`;
		});

		return html;
	}


	function renderPlumberEvidenceImages(finding) {

		if (!finding.plumber_evidence_images ||
			!finding.plumber_evidence_images.length) {

			return '';
		}

		var html = '';

		$.each(finding.plumber_evidence_images, function(index, image) {

			// html += `
			// 	<img
			// 		src="${image}"
			// 		alt="Plumber evidence">
			// `;

			html += `
			<div class="image-library-selected-image-wrapper">

					<img
						src="<?php echo base_url();?>${image.url}"
						alt="Finding image">

					<button
						type="button"
						class="image-library-selected-viewmode"
						data-id="${image.id}"
						title="View / Edit">

						<i class="fa fa-eye"></i>

					</button>

				</div>
			`;

		});

		return html;
	}

	$(document).on('click', '.btn-remove', function () {

		var $button = $(this);
		var $card = $button.closest('.finding-card');
		var reviewId = $card.data('review-id');
		console.log('Review ID:', reviewId);

		if (!reviewId) {
			alert('Unable to identify this finding.');
			return;
		}

		if (!confirm('Are you sure you want to remove this finding?')) {
			return;
		}

		$button.prop('disabled', true).text('Removing...');

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxfindingaction"; ?>',
			{
				id: reviewId,
				action: 'delete'
			},
			function (response) {

				if (typeof response === 'string') {
					response = JSON.parse(response);
				}

				if (response.status == '1') {

					$card.addClass('removing');

					setTimeout(function () {

						$card.remove();

						if ($('#reviewFindingsList .finding-card').length === 0) {

							$('#reviewFindingsList').html(
								'<div class="render-message text-center text-muted py-4">' +
								'No findings have been added.' +
								'</div>'
							);

						}
						window.location.reload();
						return;

					}, 300);

				} else {

					$button
						.prop('disabled', false)
						.text('Remove Finding');

					alert(
						response.message ||
						'Unable to remove the finding.'
					);
				}
			}
		);
	});

	$(document).on('blur', '.finding-card textarea[name^="comment["]', function () {

		var $textarea = $(this);
		var $card = $textarea.closest('.finding-card');

		var findingId = $card.data('review-id');
		var comments = $textarea.val();

		if (!findingId) {
			return;
		}

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxfindingaction"; ?>',
			{
				id: findingId,
				comments: comments,
				action: 'update-comment'
			},
			function (response) {

				if (typeof response === 'string') {
					response = JSON.parse(response);
				}

				if (response.status != '1') {
					console.log(
						response.message || 'Unable to update comment.'
					);
				}
			}
		);
	});

	$(document).on('click', '.accept-evidence, .reject-evidence', function () {

		var $button = $(this);
		var findingId = $button.data('id');
		var evidenceStatus = $button.hasClass('accept-evidence') ? '2' : '3';

		var message = evidenceStatus === '2'
			? 'Are you sure you want to accept this evidence?'
			: 'Are you sure you want to reject this evidence?';

		if (!confirm(message)) {
			return;
		}

		$button.prop('disabled', true);

		ajax(
			'<?php echo base_url() . "ajax/index/ajaxfindingaction"; ?>',
			{
				id: findingId,
				evidence_status: evidenceStatus,
				cocid: <?php echo $cocid; ?>,
				plumberid: <?php echo $plumberid; ?>,
				auditorid: <?php echo $auditorid; ?>,
				action: 'update-evidence-status'
			},
			function (response) {

				if (typeof response === 'string') {
					response = JSON.parse(response);
				}

				if (response.status == '1') {
					loadReviewFindings('');
					window.location.reload();
				} else {
					$button.prop('disabled', false);
					alert(response.message || 'Unable to update evidence status.');
				}
			}
		);
	});


</script>

<script>
	
	$(document).on('click', '.workmanship-rating .fa-star', function () {

		if (isViewMode) {
			return;
		}

		var rating = $(this).data('rating');
		$('#workmanship').val(rating);
		// Update stars
		$('.workmanship-rating .fa-star').each(function () {
			var starRating = $(this).data('rating');
			$(this).toggleClass('active',starRating <= rating);
		});

		 saveAuditInput('workmanship', rating);
    	updateComplianceReviewStatus();

	});

	
	$(document).on('click', '.finding-filter', function () {

		var filter = $(this).data('filter');

		$('.finding-filter').removeClass('active');
		$(this).addClass('active');

		$('.finding-review-card').each(function () {

			var findingType = $(this).data('finding-type');

			if (filter === 'all' || findingType === filter) {
				$(this).show();
			} else {
				$(this).hide();
			}

		});

	});

	$(document).on('change','input[name="installation_type"]',
		function () {

			var installationTypeId = $(this).val();

			loadFindingGroups(installationTypeId);
		}
	);


	function renderFindingGroups(groups) {

		var html = '';

		if (!groups.length) {

			$('#findingsAccordion').html(
				'<div class="render-message text-center text-muted py-4">' +
				'No findings available.' +
				'</div>'
			);
			$('#submitFindingswrapper').addClass('d-none');
			return;
		}

		$.each(groups, function (index, group) {

			var headingId = 'findingHeading_' + index;
			var collapseId = 'findingCollapse_' + index;

			html += `
				<div class="accordion-item finding-section finding-blue mb-3">

					<h2 class="accordion-header py-1"
						id="${headingId}">

						<button class="finding-toggle collapsed" type="button"
							data-bs-toggle="collapse"
							data-bs-target="#${collapseId}"
							aria-expanded="false"
							aria-controls="${collapseId}">

							<i class="fa fa-chevron-down toggle-arrow"></i>

							<div>

								<h5 class="finding-title mb-1">
									${escapeFindingHtml(group.subtype_name)}
								</h5>

								<p class="finding-description mb-1">
									${escapeFindingHtml(group.statement_name)}
								</p>

							</div>

						</button>

					</h2>

					<div
						id="${collapseId}"
						class="accordion-collapse collapse"
						aria-labelledby="${headingId}"
						data-bs-parent="#findingsAccordion">

						<div class="accordion-body">

							<div class="row g-3">
			`;

			$.each(group.findings, function (findingIndex, finding) {

				var findingId = finding.id;

				html += `
					<div class="col-12 col-md-6">

						<div class="finding-switch-row mb-3">

							<div class="finding-switch-label">

								<span>
									${escapeFindingHtml(finding.findings)}
								</span>

							</div>
							<div class="auditor-toggle-field">								

								<div class="form-check form-switch d-flex align-items-center">

									<input
										class="form-check-input finding-switch"
										type="checkbox"
										role="switch"

										name="selected_findings[]"

										value="${findingId}"

										data-finding-id="${findingId}"

										data-installation-type="${group.installationtype_id}"
										data-subtype="${group.subtype_id}"
										data-statement="${group.statement_id}"
										data-comments="${finding.comments}"

										data-score="${finding.psc_risk_score || ''}"
										data-riskband="${finding.psc_risk_band || ''}"

										data-reference="${finding.regulation || ''}"
										data-link="${finding.knowledge_link || ''}"

										data-ca="${finding.ca_action_required || ''}"
										data-cautionary="${finding.cautionary_action_required || ''}"
										data-disclosure="${finding.disclosure_action_required || ''}"
										data-newbuild-outcome="${finding.newbuild_default_outcome || ''}"
										data-oldbuild-outcome="${finding.oldbuild_default_outcome || ''}"
									>

								</div>
							</div>

						</div>

						<div class="form-group fieldset-input installation-image-library d-none"

							data-finding-id="${findingId}">

							<label>Select / Upload image</label>

							<div class="upload">

								<div class="image-library-content">

									<div
										class="pswp-gallery dropzone-previews finding-image-preview"
										data-finding-id="${findingId}">
									</div>

									<div
										class="dropzone upload__content finding-image-library-trigger"
										data-finding-id="${findingId}">

										<span class="circle"></span>

										<div class="dz-message needsclick d-none">
											Drop your files here or
											<span>Browse</span>
										</div>

									</div>

								</div>

							</div>

						</div>

					</div>
				`;

			});

			html += `
							</div>

						</div>

					</div>

				</div>
			`;

		});

		$('#findingsAccordion').html(html);
		$('#submitFindingswrapper').removeClass('d-none');


		
	}

	$(document).on('change', '.finding-switch', function () {

		var findingId = $(this).data('finding-id');

		var $imageLibrary = $(
			'.installation-image-library[data-finding-id="' +
			findingId +
			'"]'
		);

		if ($(this).is(':checked')) {

			$imageLibrary.removeClass('d-none');

		} else {

			$imageLibrary.addClass('d-none');

		}

	});

	function escapeFindingHtml(value) {

		return $('<div>')
			.text(value || '')
			.html();
	}

	$(document).on('change', '.finding-switch', function () {

		var $findingRow = $(this).closest('.finding-switch-row');

		var $imageLibrary = $findingRow.find('.installation-image-library');

		if ($(this).is(':checked')) {

			$imageLibrary.removeClass('d-none');

		} else {

			$imageLibrary.addClass('d-none');

		}

	});

	var currentFindingImageId = '';

	$(document).on('click','.finding-image-library-trigger',function(e) {

			e.preventDefault();
			e.stopPropagation();

			currentFindingImageId = $(this).data('finding-id');

			selectedImageLibraryId = '';

			$('#imageLibraryGrid .image-library-popup-image')
				.removeClass('selected');

			var modal = bootstrap.Modal.getOrCreateInstance(
				document.getElementById('imageLibraryModal')
			);

			modal.show();

			getImageLibrary();
		}
	);

</script>

<script>

	/** image library 01-10-2026 */
	$(document).on('click', '#file_dropzone', function(e) {

		if (isViewMode) {
			e.preventDefault();
			e.stopImmediatePropagation();
			return false;
		}

		e.preventDefault();
		e.stopPropagation();

		selectedImageLibraryId = '';

		$('#imageLibraryGrid .image-library-popup-image')
			.removeClass('selected');

		var modal = bootstrap.Modal.getOrCreateInstance(
			document.getElementById('imageLibraryModal')
		);

		modal.show();

		getImageLibrary();
	});

	$(document).ready(function () {

		if (savedInstallationImageIds.length) {

			getImageLibrary(function () {
				loadSavedInstallationImages();
			});
		}

	});	

	// $('#exportWorkingDocument').on('click', function () {
	// 	window.open(
	// 		'<?//= base_url("auditor/auditstatement/index/fieldReport/" . $cocid); ?>',
	// 		'_blank'
	// 	);
	// });
</script>

<script>
	var cocid = '<?php echo $cocid; ?>';
	var auditorid = '<?php echo $auditorid; ?>';
	var plumberid = '<?php echo $plumberid; ?>';
	var chatpath = '<?php echo $chatfilepath; ?>';
	var fromid = auditorid;
	var toid = plumberid;
	var downloadurl = '<?php echo $downloadurl; ?>';
	var pdfimg = '<?php echo $pdfimg; ?>';

	// chat(['.chattext', '.chatcontent'], [cocid, fromid, toid], [chatpath, pdfimg, downloadurl]);
	chat(['.chattext', '.chatcontent'],[cocid, fromid, toid],[chatpath, pdfimg, downloadurl],'',
		{
			referenceType: imageLibraryReferenceType,
			referenceId: imageLibraryReferenceId
		}
	);

	window.addEventListener('message', function(e) {

		var splitid = e.data.split('-');

		if (splitid[1]) processparent(splitid[1]);

	}, false);



	// function processparent(id) {

	// 	chat(['.chattext', '.chatcontent'], [cocid, fromid, toid, id], [chatpath, pdfimg, downloadurl], 'childparent');

	// }

	function processparent(id) {
		chat(
			['.chattext', '.chatcontent'],
			[cocid, fromid, toid, id],
			[chatpath, pdfimg, downloadurl],
			'childparent',
			{
				referenceType: imageLibraryReferenceType,
				referenceId: imageLibraryReferenceId
			}
		);
	}

	const textarea = document.querySelector("#chattext");
	const minHeight = '30px'; // same as your CSS min-height

	// Auto-grow
	textarea.addEventListener('input', function() {
		textarea.style.height = 'auto';
		textarea.style.height = textarea.scrollHeight + 'px';
	});

	


</script>



