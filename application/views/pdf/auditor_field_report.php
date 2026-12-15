<?php

// if (!function_exists('base64conversion')) {

//     function base64conversion($path){

//       $type = pathinfo($path, PATHINFO_EXTENSION);

//       $data = file_get_contents($path);

//       return 'data:image/' . $type . ';base64,' . base64_encode($data);

//     }
// }

// print_r($cl_installation);exit();


if (!function_exists('base64conversion')) {

  function base64conversion($path)
  {
    // Check whether the file exists and is readable
    if (empty($path) || !is_file($path) || !is_readable($path)) {
      return '';
    }

    // Read the file safely
    $data = file_get_contents($path);

    if ($data === false) {
      return '';
    }

    $type = pathinfo($path, PATHINFO_EXTENSION);

    return 'data:image' . $type . ';base64,' . base64_encode($data);
  }
}


// print_r($result);exit();

$cocid          = isset($result['id']) ? $result['id'] : '';
$auditdate         = isset($result['as_audit_date']) && ($result['as_audit_date'] != '1970-01-01' && $result['as_audit_date'] != '0000-00-00') ? date('d-m-Y', strtotime($result['as_audit_date'])) : '';
$access_granted = isset($result['access_granted']) ? $result['access_granted'] : '';
$as_plumber_verification = isset($result['as_plumber_verification']) ? $result['as_plumber_verification'] : '';
$as_coc_verification = isset($result['as_coc_verification']) ? $result['as_coc_verification'] : '';
$as_workmanship = isset($result['as_workmanship']) ? $result['as_workmanship'] : '';
$general_comments = isset($result['general_comments']) ? $result['general_comments'] : '';
$plumber_name =  isset($result['u_name']) ? $result['u_name'] : '';
$reg_no = isset($result['plumberregno']) ? $result['plumberregno'] : '';



$completiondate       = isset($result['cl_completion_date']) && $result['cl_completion_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';
$coclogdate         = isset($result['cl_log_date']) && $result['cl_log_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_log_date'])) : '';
$orderno         = isset($result['cl_order_no']) ? $result['cl_order_no'] : '';
$owner_name         = isset($result['cl_name']) ? $result['cl_name'] : '';
$owner_address         = isset($result['cl_address']) ? $result['cl_address'] : '';
$owner_street         = isset($result['cl_street']) ? $result['cl_street'] : '';
$owner_house_no       = isset($result['cl_number']) ? $result['cl_number'] : '';
$owner_province           = isset($result['cl_province_name']) ? $result['cl_province_name'] : '';
$owner_city               = isset($result['cl_city_name']) ? $result['cl_city_name'] : '';
$owner_suburb             = isset($result['cl_suburb_name']) ? $result['cl_suburb_name'] : '';
$owner_provinceid       = isset($result['cl_province']) ? $result['cl_province'] : '';
$owner_cityid         = isset($result['cl_city']) ? $result['cl_city'] : '';
$owner_suburbid       = isset($result['cl_suburb']) ? $result['cl_suburb'] : '';
$owner_contactno       = isset($result['cl_contact_no']) ? $result['cl_contact_no'] : '-';
$owner_alternateno       = isset($result['cl_alternate_no']) ? $result['cl_alternate_no'] : '-';
$owner_email         = isset($result['cl_email']) ? $result['cl_email'] : '';
$cl_installation_detail   = isset($result['cl_installation_detail']) ? $result['cl_installation_detail'] : '';

// $insuranceAgencies      = '';
// $insuranceagencies      = array_column($insurance_agencies, null, 'id');
// $sel_insurance_agencies = isset($result['insurance_agencies']) ? $result['insurance_agencies'] : '';
// if($sel_insurance_agencies !=''){
// 	$insuranceAgencies		= isset($insuranceagencies[$sel_insurance_agencies]) ? $insuranceagencies[$sel_insurance_agencies] :'';		
// }

$installationtypeid     = isset($result['cl_installationtype']) ? explode(',', $result['cl_installationtype']) : [];
$specialisationsid       = isset($result['cl_specialisations']) ? explode(',', $result['cl_specialisations']) : [];
$audit_installation_type   = isset($result['audit_installation_type']) ? $result['audit_installation_type'] : '1';


$audit = $audit ?? [];
$esc = static function ($value): string {
  if (is_array($value)) $value = implode(', ', $value);
  return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$checked = static function ($actual, $expected): string {
  $isChecked = (string)$actual === (string)$expected;

  return '<span class="checkbox-box">'
    . ($isChecked ? '&#10003;' : '')
    . '</span>';
};

$logoPath = base64conversion(FCPATH . 'assets/images/pitrb-logo.png');

$plumberid         = isset($result['u_id']) ? $result['u_id'] : '';

$plumberregno       = isset($result['plumberregno']) ? $result['plumberregno'] : '-';

$plumbername       = isset($result['u_name']) ? $result['u_name'] : '-';

$plumberwork       = isset($result['u_work']) ? $result['u_work'] : '-';

$plumbermobile       = isset($result['u_mobile']) ? $result['u_mobile'] : '-';

$plumberfile       = isset($result['u_file']) ? $result['u_file'] : '';

$plumberemail = isset($result['u_email']) ? $result['u_email'] : '-';

$designation = isset($this->config->item('designation2')[$result["designation"]]) ? $this->config->item('designation2')[$result["designation"]] : '';

$plumberspecialisationsid = isset($result['u_specialisations']) ? array_filter(explode(',', $result['u_specialisations'])) : [];

$approval_status = isset($result['approval_status']) ? $result['approval_status'] : '';

$file1           = isset($result['cl_file1']) ? $result['cl_file1'] : '';
$file2           = isset($result['cl_file2']) ? array_filter(explode(',', $result['cl_file2'])) : [];

$pdfimg         = FCPATH . 'assets/images/pdf.png';

$filepath        = FCPATH . 'assets/uploads/plumber/' . $plumberid . '/log/';

$plumberfilepath        = FCPATH . 'assets/uploads/plumber/' . $plumberid . '/';
$defaultProfileImage    = FCPATH . 'assets/images/default-profile.png';


if ($plumberfile != '') {

  $explodefile2     = explode('.', $plumberfile);

  $extfile2       = array_pop($explodefile2);

  $plumberimage     = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $plumberfilepath . $plumberfile;
} else {

  $plumberimage     = $defaultProfileImage;
}

if (empty($plumberimage) || !is_file($plumberimage)) {
    $plumberimage = $defaultProfileImage;
}


$detailsImage = ($audit['audit_coc_details_image'] ?? '');
$submittedImages = ($audit['submitted_images'] ?? []);
$topFails = $top_audit_fails ?? [];
$standing = ($audit['professional_standing'] ?? []);

// $commentLines = max(7, (int)($audit['comment_lines'] ?? 8));

$commentLines = 7;

$phone_home_icon = FCPATH . 'assets/images/smartphone-icon.png';
$phone_work_icon = FCPATH . 'assets/images/phone-icon.png';
$mail_icon = FCPATH . 'assets/images/mail-icon.png';
$location_icon = FCPATH . 'assets/images/location-pin-icon.png';


$refixincomplete   = $history['refixincomplete'] ?? 0;
$refixcomplete     = $history['refixcomplete'] ?? 0;


// Image library IDs stored in result['image'], e.g. "22,23"
$imageIds = !empty($result['image'])
  ? (is_array($result['image'])
    ? array_filter(array_map('trim', $result['image']))
    : array_filter(array_map('trim', explode(',', (string)$result['image'])))
  )
  : [];

$file2 = !empty($result['cl_file2'])
  ? (is_array($result['cl_file2'])
    ? array_filter(array_map('trim', $result['cl_file2']))
    : array_filter(array_map('trim', explode(',', (string)$result['cl_file2'])))
  )
  : [];

// Resolve image IDs using the image library map.
$galleryFiles = [];

foreach ($imageIds as $imageId) {
  $imageId = (string)$imageId;

  if (isset($image_library_map[$imageId])) {
    $galleryFiles[] = [
      'type' => 'library',
      'data' => $image_library_map[$imageId]
    ];
  }
}

// Add legacy COC filenames.
foreach ($file2 as $filename) {
  $galleryFiles[] = [
    'type' => 'legacy',
    'data' => $filename
  ];
}

// Limit the gallery to 8 entries.
$galleryFiles = array_slice($galleryFiles, 0, 8);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Plumber and COC Review Summary</title>
  <style>
    @page {
      size: A4 portrait;
      margin: 5mm 10mm 13mm;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: sans-serif;
      color: #171717;
      font-size: 12px;
    }

    .page {
      position: relative;
      width: 100%;
    }

    .page-break {
      page-break-before: always;
    }

    .brand {
      display: table;
      /* width:100%; */
      min-height: 25mm;
      margin-bottom: 1mm;
    }

    .brand>* {
      display: table-cell;
      vertical-align: middle;
    }

    .brand>div:last-child {
      padding-left: 13px;
    }

    .logo {
      width: 49mm;
      max-height: 22mm;
      object-fit: contain;
    }

    .logo-placeholder {
      width: 49mm;
      height: 20mm;
      border-bottom: 1px solid #aaa;
      color: #6d6d6d;
      font: bold 13px sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    h1 {
      font-family: sans-serif;
      font-size: 30px;
      margin: 0 0 1mm;
      font-weight: bold;
    }

    .subtitle {
      font-family: sans-serif;
      font-size: 16px;
      margin-bottom: 1mm;
    }

    .cocline {
      font-family: sans-serif;
      font-size: 14px;
    }

    .section-title {
      background: #194568;
      color: white;
      font: bold 14px sans-serif;
      padding: 1.5mm 2mm;
      border-radius: 2mm 2mm 0 0;
    }

    .panel {
      border: 1px solid #c9cdd0;
      border-radius: 2mm;
      overflow: hidden;
      margin-bottom: 2mm;
    }

    .panel-body {
      padding: 2mm;
    }

    .audit-review-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .audit-review-table td {
      width: 50%;
      padding: 1.2mm 1mm;
      vertical-align: middle;
      white-space: nowrap;
    }

    .audit-review-table .field-label {
      font-family: sans-serif;
      font-size: 13px;
      vertical-align: middle;
    }

    .audit-review-table .line {
      display: inline-block;
      border: 1px solid #ddd;
      height: 4mm;
      padding: 1mm;
      vertical-align: middle;
    }

    .audit-review-table .date-line {
      width: 48mm;
    }

    .audit-review-table .access-line {
      width: 48mm;
    }

    .options {
      white-space: nowrap;
      font-family: sans-serif;
      vertical-align: middle;
      line-height: 12px;
    }

    .option-item {
      display: inline-block;
      white-space: nowrap;
      vertical-align: middle;
      line-height: 12px;
      margin-right: 5px;
    }

    .option-item .checkbox-box {
      display: inline-block;
      vertical-align: middle;
      margin-right: 3px;
      margin-top: -1px;
    }

    .audit-review-table td,
    .workmanship-table td {
      vertical-align: middle;
    }

    /* .checkbox-box {
    display: inline-block;
    width: 12px;
    height: 12px;
    border: 1px solid #000;
    vertical-align: middle;
    text-align: center;
    line-height: 5px;
    font-family: DejaVu Sans, sans-serif;
    font-size: 17px;
    font-weight: bold;
    margin-right: 2px;
    box-shadow: 1px 1px 0px #000;
} */

    .checkbox-box {
      display: inline-block;
      width: 12px;
      height: 12px;
      border-top: 1px solid #000;
      border-left: 1px solid #000;
      border-right: 2px solid #000;
      border-bottom: 2px solid #000;
      text-align: center;
      vertical-align: middle;
      line-height: 5px;
      font-family: DejaVu Sans, sans-serif;
      font-size: 17px;
      font-weight: bold;
      color: #000000;
    }

    .workmanship-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      margin-top: 1mm;
    }

    .workmanship-table td {
      padding: 1mm;
      white-space: nowrap;
      vertical-align: middle;
    }

    .workmanship-table td .option-item {
      margin-right: 2px;
    }

    .workmanship-label {
      width: 20%;
      font-weight: bold;
    }

    .checkbox-mark {
      font-family: sans-serif;
      font-size: 13px;
    }

    .comments {
      border: 1px solid #d4d4d4;
      border-radius: 2mm;
      padding: 1.5mm 2mm;
      margin-top: 1mm;
    }

    .comments-label {
      font-family: sans-serif;
      font-weight: bold;
      margin-bottom: 2mm;
    }

    .comment-line {
      height: 5mm;
      border-bottom: 2px dotted #555;
      line-height: 1.3rem;
    }

    .two-col {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0mm 0;
    }

    .profile-body {
      padding: 2mm;
    }

    .profile-head {
      font: bold 12px sans-serif;
      margin-bottom: 2mm;
    }

    .profile-top {
      display: table;
      width: 100%;
      min-height: 20mm;
    }

    .profile-top>div:first-child {
      display: table-cell;
      vertical-align: top;
    }

    .profile-top>img,
    .profile-top>.photo-placeholder {
      display: table-cell;
      vertical-align: top;
    }

    .plumber-photo {
      width: 20mm;
      height: 22mm;
      /* border: 1px solid #222; */
    }

    .photo-placeholder {
      width: 25mm;
      height: 27mm;
      border: 1px solid #222;
      text-align: center;
      font: 9px sans-serif;
      padding: 1mm;
    }

    .muted-label {
      font-size: 13px;
      font-weight: bold;
      margin-top: 3mm;
      border-bottom: 1px solid #ddd;
      padding-bottom: 1mm;
    }

    .small-lines {
      line-height: 1.55;
    }

    .overview {
      position: relative;
      /* min-height:35mm;  */
      padding: 2mm;
      line-height: 1.35;
      border: 1px solid #ddd;
      border-radius: 2mm;
      margin-top: 2mm;
      font-size: 10px;
    }

    .ai-note {
      position: absolute;
      right: 3mm;
      bottom: 3mm;
      width: 25mm;
      background: #075071;
      color: white;
      text-align: center;
      padding: 3mm 2mm;
      border-radius: 2mm;
      font-size: 7px;
    }

    .standing-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 10px;
      margin-top: 1mm;
    }

    .standing-table td {
      padding: 0.8mm;
      /* border-bottom:1px solid #ddd;  */
    }

    .standing-table td:last-child {
      text-align: right;
    }

    .details-placeholder {
      min-height: 52mm;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      border: 1px solid #eee;
      color: #777;
      margin-top: 3mm;
    }

    .details-image {
      max-width: 100%;
      max-height: 68mm;
      object-fit: contain;
      margin-top: 3mm;
    }

    .footer {
      position: fixed;
      bottom: -8mm;
      left: 0;
      right: 0;
      text-align: center;
      font-size: 8px;
      line-height: 1.35;
      border-top: 1px solid #ddd;
      padding-top: 1.5mm;
      color: #333;
    }

    .page-heading-right {
      text-align: right;
      font: 11px sans-serif;
      margin-bottom: 8mm;
    }

    .gallery {
      padding: 2mm;
    }

    .gallery table {
      width: 100%;
      table-layout: fixed;
      border-collapse: collapse;
    }

    .gallery td {
      /* width: 25%; */
      padding: 2mm;
      vertical-align: top;
      text-align: center;
    }

    .gallery img {
      display: block;
      width: 100%;
      height: 30mm;
      border: 1px solid #ddd;
      padding: 1mm;
      background-color: #fff;
    }

    .gallery-empty {
      min-height: 35mm;
      color: #777;
      text-align: center;
      padding: 15mm;
      font-size: 9pt;
    }

    .gallery .file-unavailable {
      width: 100%;
      height: 25mm;
      box-sizing: border-box;
      border: 1px solid #ddd;
      text-align: center;
      padding-top: 8mm;
      color: #777;
      font-size: 8pt;
    }

    .fails {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      font-size: 7px;
    }

    .fails th {
      background: #d4d4d4;
      font-weight: bold;
      text-align: center;
    }

    .fails th,
    .fails td {
      border: 1px solid #222;
      padding: 0.7mm 1mm;
      height: 4.8mm;
      overflow-wrap: break-word;
      font-size: 11px;
    }

    .fails th:nth-child(1) {
      width: 7%
    }

    .fails th:nth-child(2) {
      width: 19%
    }

    .fails th:nth-child(3) {
      width: 19%
    }

    .fails th:nth-child(4) {
      width: 25%
    }

    .fails th:nth-child(5) {
      width: 22%
    }

    .fails th:nth-child(6) {
      width: 8%
    }

    .notice {
      min-height: 115mm;
      position: relative;
      text-align: center;
      padding-top: 15mm;
    }

    .notice-card {
      width: 100%;
      height: 80mm;
      border: 1px solid #d1d1d1;
      border-radius: 2mm;
    }

    .notice-card .section-title {
      text-align: center;
    }

    .notice-placeholder {
      text-align: center;
      margin-top: 25mm;
      color: #777;
      font: 14px sans-serif;
    }


    .contact-card {
      width: 95%;
      border: 1px solid #e0e4e8;
      border-radius: 5px;
      padding: 5px 7px;
      margin-top: 5px;
      background-color: #ffffff;
    }

    .contact-title {
      font-family: sans-serif;
      font-size: 13px;
      font-weight: bold;
      color: #333333;
      margin-bottom: 5px;
    }

    .contact-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .contact-table td {
      padding: 2px 1px;
      vertical-align: middle;
      font-family: sans-serif;
      font-size: 10px;
      line-height: 1.2;
    }

    .contact-icon {
      width: 9%;
      color: #354d68;
      font-size: 13px;
      text-align: left;
    }

    .contact-label {
      width: 30%;
      color: #687386;
      white-space: nowrap;
    }

    .contact-value {
      width: 61%;
      color: #333333;
      font-weight: bold;
      text-align: right;
      overflow-wrap: break-word;
    }


    .specialisation-section {
      width: 100%;
      margin-top: 2px;
    }

    .specialisation-label {
      font-size: 13px;
      margin-bottom: 3px;
    }

    .specialization-wrapper {
      width: 100%;
      line-height: 2.4;
    }

    .specialization-badge {
      display: inline-block;
      padding: 1px 5px;
      margin: 0 3px 3px 0;
      border: 1px solid #b9e5c7;
      border-radius: 5px;
      background-color: #f0faf3;
      color: #287444;
      font-family: sans-serif;
      font-size: 10px;
      line-height: 1.5;
      /* white-space: nowrap; */
    }

    .check-icon {
      font-size: 10px;
      font-family: DejaVu Sans, sans-serif;
      font-weight: bold;
      color: #299653;
      margin-right: 3px;
    }

    .installation-details {
      border-radius: 5px;
      border: 1px solid #dce1e6;
      background: #f5f6f7;
      padding: 13px;
    }
  </style>
</head>

<body>
  <div class="page">
    <div class="brand">
      <?php if ($logoPath): ?><img class="logo" src="<?= $logoPath ?>" alt="Plumbing Industry Registration Board"><?php else: ?>
        <div class="logo-placeholder">PLUMBING INDUSTRY<br>REGISTRATION BOARD</div>
      <?php endif; ?>
      <div>
        <h1>Auditor Field</h1>
        <div class="subtitle">Plumber and COC Review Summary</div>
        <div class="cocline">COC No: <?= $cocid; ?></div>
      </div>
    </div>

    <div class="panel">
      <div class="section-title">Audit Review</div>
      <div class="panel-body">
        <table class="audit-review-table">
          <tr>
            <td>
              <span class="field-label">Date of Audit:</span>
              <span class="line date-line"><?= $esc($auditdate) ?></span>
            </td>
            <td>
              <span class="field-label">Access Granted by:</span>
              <span class="line access-line"><?= $esc($access_granted) ?></span>
            </td>
          </tr>
          <tr>
            <td>
              <span class="field-label">Licensed Plumber Present:</span>
              <span class="options">
                <span class="option-item"><?= $checked($as_plumber_verification, '1') ?><span class="option-label">Yes</span></span>
                <span class="option-item"><?= $checked($as_plumber_verification, '0') ?><span class="option-label">No</span></span>
              </span>
            </td>
            <td>
              <span class="field-label">COC Completed Correctly:</span>
              <span class="options">
                <span class="option-item"><?= $checked($as_coc_verification, '1') ?><span class="option-label">Yes</span></span>
                <span class="option-item"><?= $checked($as_coc_verification, '0') ?><span class="option-label">No</span></span>
              </span>
            </td>
          </tr>
        </table>
        <table class="workmanship-table">
          <tr>
            <td class="workmanship-label">Overall Workmanship:</td>
            <td><span class="option-item"><?= $checked($as_workmanship, '1') ?><span class="option-label">Very Poor</span></span></td>
            <td><span class="option-item"><?= $checked($as_workmanship, '2') ?><span class="option-label">Poor</span></span></td>
            <td><span class="option-item"><?= $checked($as_workmanship, '5') ?><span class="option-label">Fair</span></span></td>
            <td><span class="option-item"><?= $checked($as_workmanship, '3') ?><span class="option-label">Good</span></span></td>
            <td><span class="option-item"><?= $checked($as_workmanship, '4') ?><span class="option-label">Excellent</span></span></td>
          </tr>
        </table>
        <div class="comments">
          <div class="comments-label">Note/General Comments:</div>
          <?php
          $lines = preg_split('/\R/', (string)$general_comments);
          for ($i = 0; $i < $commentLines; $i++):
          ?><div class="comment-line"><?= isset($lines[$i]) ? $esc($lines[$i]) : '&nbsp;' ?></div><?php endfor; ?>
        </div>
      </div>
    </div>

    <table class="two-col">
      <tr>
        <td style="width:45%; vertical-align:top; padding:0;">
          <div class="panel">
            <div class="section-title">PLUMBER PROFILE</div>
            <div class="profile-body">
              <div class="profile-top">
                <div class="small-lines">
                  <div>Plumber Name: <?= $esc($plumbername) ?></div>
                  <div>Registration No: <?= $esc($plumberregno) ?></div>
                  <div class="specialisation-section">
                    <div class="specialisation-label">Specialisations:</div>

                    <div class="specialization-wrapper">
                      <?php foreach ($specialisations as $key => $value) { ?>
                        <?php if (in_array($key, $plumberspecialisationsid)) { ?>
                          <span class="specialization-badge">
                            <span class="check-icon">&#10003;</span>
                            <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>
                          </span>

                      <?php }
                      } ?>
                    </div>
                  </div>
                </div>
                <?php if ($plumberimage): ?>
                  <img class="plumber-photo" src="<?= base64conversion($plumberimage); ?>" alt="Plumber">
                <?php else: ?>
                  <div class="photo-placeholder">Image of<br>Plumber</div>
                <?php endif; ?>
              </div>
              <div class="contact-card">
                <div class="contact-title">Contact Information</div>
                <table class="contact-table" width="100%">
                  <tr>
                    <td class="contact-icon">
                      <!-- &#9742; -->
                      <img src="<?= base64conversion($phone_work_icon); ?>" width="15px" height="15px">

                    </td>
                    <td class="contact-label">Phone (Work)</td>
                    <td class="contact-value"><?= $esc($plumberwork); ?></td>
                  </tr>
                  <tr>
                    <td class="contact-icon">
                      <!-- &#9743; -->
                      <img src="<?= base64conversion($phone_home_icon); ?>" width="12px">

                    </td>
                    <td class="contact-label">Phone (Mobile)</td>
                    <td class="contact-value"><?= $esc($plumbermobile); ?></td>
                  </tr>
                  <tr>
                    <td class="contact-icon">
                      <!-- &#9993; -->
                      <img src="<?= base64conversion($mail_icon); ?>" width="13px" height="15px">
                    </td>
                    <td class="contact-label">Email Address</td>
                    <td class="contact-value"><?= $esc($plumberemail); ?></td>
                  </tr>
                </table>
              </div>

              <div class="profile-head" style="margin-top:3mm">Professional Overview of Plumber</div>
              <div class="overview"><?= nl2br($esc(($result['professional_overview'] ?? '-'))) ?></div>
              <div class="profile-head" style="margin-top:3mm">Professional Standing Snapshot</div>
              <table class="standing-table">
                <tr>
                  <td>Professional Standing Certificate</td>
                  <td><?= $overall['overallScore'] ?? 0; ?></td>
                </tr>
                <tr>
                  <td>Field Performance Score</td>
                  <td><?= $overall['field_performance_score'] ?? 0; ?></td>
                </tr>
                <tr>
                  <td>Audit Performance Score</td>
                  <td><?= $overall['audit_scores'] ?? 0; ?></td>
                </tr>
                <tr style="border-bottom: 1px dotted #ddd;">
                  <td>CPD Score</td>
                  <td><?= $overall['cpd_point_score'] ?? 0; ?></td>
                </tr>
                <tr>
                  <td>Corrective Actions Completed</td>
                  <td><?= $refixcomplete ?? 0; ?></td>
                </tr>
                <tr>
                  <td>Corrective Actions Outstanding</td>
                  <td><?= $refixincomplete ?? 0; ?></td>
                </tr>
              </table>
            </div>
          </div>
        </td>
        <td style="width:2%; vertical-align:top; padding:0;"></td>
        <td style="width:53%; vertical-align:top; padding:0;">
          <div class="panel">
            <div class="section-title">AUDIT/COC DETAILS</div>
            <div class="profile-body">
              <div>Date of COC Logged: <?= $esc($coclogdate) ?></div>
              <div style="margin-top:4mm">Installation Type (Code):</div>
              <div style="margin-top:2mm">
                <!-- <? //= $esc(implode(', ', $installationtypeid)) 
                      ?> -->
                <?php foreach ($cl_installation as $key => $value) {

                  if (!empty($installationtypeid) && in_array($value['id'], $installationtypeid)) { ?>

                    <span class="specialization-badge">
                      <?php echo !empty($value['alias_name']) ? $value['alias_name'] : $value['name']; ?>
                    </span>

                <?php }
                } ?>
                <?php if (count($cl_specialisations) > 0) {
                  foreach ($cl_specialisations as $key => $value) {
                    if (!empty($specialisationsid) && in_array($value['id'], $specialisationsid)) { ?>

                      <span class="specialization-badge">
                      <?php echo !empty($value['alias_name']) ? $value['alias_name'] : $value['name']; ?>
                      </span>

                <?php }
                  }
                } ?>
              </div>
              <div class="contact-card">
                <table class="standing-table">
                  <tr>
                    <td>Owner's Name</td>
                    <td><?= $esc($owner_name); ?> </td>
                  </tr>
                  <tr>
                    <td>Plumbing Work Completion Date</td>
                    <td><?= $esc($completiondate); ?> </td>
                  </tr>
                  <tr>
                    <td>Name of Complex/Flat</td>
                    <td><?= $esc($owner_address); ?> </td>
                  </tr>
                </table>
              </div>
              <div class="contact-card">
                <div class="contact-title">Contact Numbers</div>
                <table class="contact-table" width="100%">
                  <tr>
                    <td class="contact-icon">
                      <!-- &#9742; -->
                      <img src="<?= base64conversion($phone_work_icon); ?>" width="15px">
                    </td>
                    <td class="contact-label">Contact Mobile</td>
                    <td class="contact-value"><?= $esc($owner_contactno); ?></td>
                  </tr>
                  <tr>
                    <td class="contact-icon">
                      <!-- &#9742; -->
                      <img src="<?= base64conversion($phone_work_icon); ?>" width="15px">
                    </td>
                    <td class="contact-label">Alternate Contact</td>
                    <td class="contact-value"><?= $esc($owner_alternateno); ?></td>
                  </tr>
                </table>
              </div>
              <div class="contact-card">
                <div class="contact-title">Location</div>
                <table class="contact-table" width="100%">
                  <tr>
                    <td width="4%">
                      <img src="<?= base64conversion($location_icon); ?>" width="15px">
                    </td>
                    <td class="contact-label">
                      <?=
                      $owner_house_no . ',' . $owner_street . '<br>' . $owner_suburb . ',' . $owner_city . '<br>' . $owner_province;
                      ?>
                    </td>
                  </tr>
                </table>
              </div>

              <div class="profile-head" style="margin-top:3mm">Installation Details</div>
              <div class="installation-details">
                <?= $cl_installation_detail; ?>
              </div>
            </div>
          </div>
        </td>
      </tr>
    </table>
    <div class="footer">© Plumbing Industry Registration Board (PIRB). This Plumber and COC Review Summary remains the property of PIRB. Unauthorised copying, alteration,<br> reproduction or use of this review, including any misrepresentation, is strictly prohibited.</div>
  </div>


  <div class="page page-break">
    <div class="page-heading-right">Plumber and COC Review Summary<br>COC No: <?= $esc($cocid) ?></div>
    <div class="panel">
      <div class="section-title">Submitted Images/Files</div>

      <div class="gallery">

        <?php if (!empty($galleryFiles)): ?>
          <table>
            <tbody>
              <?php foreach (array_chunk($galleryFiles, 4) as $imageRow): ?>
                <tr>
                  <?php foreach ($imageRow as $galleryItem): ?>
                    <?php
                    $localPath = '';

                    if (($galleryItem['type'] ?? '') === 'library') {
                      $imageRecord = $galleryItem['data'];

                      // Match the filename field returned by Image_library_model.
                      $filename = $imageRecord['file_name']
                        ?? $imageRecord['filename']
                        ?? $imageRecord['image']
                        ?? $imageRecord['file']
                        ?? '';

                      if ($filename !== '') {
                        $filename = (string)$filename;

                        // First check whether the stored value is already a valid path.
                        if (is_file($filename)) {
                          $localPath = $filename;
                        } elseif (is_file(FCPATH . ltrim($filename, '/'))) {
                          $localPath = FCPATH . ltrim($filename, '/');
                        } else {
                          // Adjust this fallback if your image library uses another directory.
                          $localPath = FCPATH
                            . 'assets/uploads/image_library/'
                            . basename($filename);
                        }
                      }
                    } else {
                      $value = (string)($galleryItem['data'] ?? '');
                      $extension = strtolower(pathinfo($value, PATHINFO_EXTENSION));

                      if (in_array($extension, ['pdf', 'tiff'], true)) {
                        $localPath = FCPATH . 'assets/images/pdf.png';
                      } else {
                        $localPath = FCPATH
                          . 'assets/uploads/plumber/'
                          . $plumberid
                          . '/log/'
                          . basename($value);
                      }
                    }

                    $imageSrc = $localPath !== ''
                      ? base64conversion($localPath)
                      : '';
                    ?>

                    <td>
                      <?php if ($imageSrc !== ''): ?>
                        <img
                          src="<?= $esc($imageSrc); ?>"
                          alt="Submitted audit file">
                      <?php else: ?>
                        <div class="file-unavailable">
                          Image unavailable
                        </div>
                      <?php endif; ?>
                    </td>
                  <?php endforeach; ?>

                  <?php for ($blank = count($imageRow); $blank < 4; $blank++): ?>
                    <td></td>
                  <?php endfor; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="gallery-empty">
            No submitted images/files available.
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="panel" style="margin-top:12mm">
      <div class="section-title">Top 20 Audit fails</div>
      <div class="panel-body">
        <table class="fails">
          <thead>
            <tr>
              <th>No</th>
              <th>Installation type</th>
              <th>Installation subtype</th>
              <th>Statement</th>
              <th>Findings</th>
              <th>Finding Count</th>
            </tr>
          </thead>
          <tbody>
            <?php for ($i = 0; $i < 20; $i++):
              $item = $topFails[$i] ?? [];
            ?><tr>
                <td><?= $i + 1 ?></td>
                <td><?= $esc($item['installation_type'] ?? '') ?></td>
                <td><?= $esc($item['installation_subtype'] ?? '') ?></td>
                <td><?= $esc($item['statement'] ?? '') ?></td>
                <td><?= $esc($item['findings'] ?? '') ?></td>
                <td><?= $esc($item['finding_count'] ?? '') ?></td>
              </tr><?php endfor; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="footer">© Plumbing Industry Registration Board (PIRB). This Plumber and COC Review Summary remains the property of PIRB. Unauthorised copying, alteration,<br> reproduction or use of this review, including any misrepresentation, is strictly prohibited.</div>
  </div>

  <div class="page page-break">
    <div class="page-heading-right">Plumber and COC Review Summary<br>COC No: <?= $esc($cocid) ?></div>
    <div class="panel">
      <div class="section-title">System Assessment Notice</div>
      <div class="panel-body notice">
        <div class="notice-placeholder"><?= nl2br($esc(($audit['system_assessment_notice'] ?? 'To be advised once new SAN is completed'))) ?></div>
      </div>
    </div>
    <div class="footer">© Plumbing Industry Registration Board (PIRB). This Plumber and COC Review Summary remains the property of PIRB. Unauthorised copying, alteration,<br> reproduction or use of this review, including any misrepresentation, is strictly prohibited.</div>
  </div>
</body>

</html>