<?php
// print_r($result);exit();
$userid                 = $userdata['id'];
$id                     = isset($result['cl_id']) ? $result['cl_id'] : '';
$cocid                  = $result['id'];
$logdate                = isset($result['cl_log_date']) && date('Y-m-d', strtotime($result['cl_log_date'])) != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_log_date'])) : '';
$completiondate         = isset($result['cl_completion_date']) && $result['cl_completion_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';
$orderno                = isset($result['cl_order_no']) ? $result['cl_order_no'] : '';
$name                   = isset($result['cl_name']) ? $result['cl_name'] : '';
$address                = isset($result['cl_address']) ? $result['cl_address'] : '';
$street                 = isset($result['cl_street']) ? $result['cl_street'] : '';
$number                 = isset($result['cl_number']) ? $result['cl_number'] : '';
$provinceid             = isset($result['cl_province']) ? $result['cl_province'] : '';
$cityid                 = isset($result['cl_city']) ? $result['cl_city'] : '';
$suburbid               = isset($result['cl_suburb']) ? $result['cl_suburb'] : '';
$contactno              = isset($result['cl_contact_no']) ? $result['cl_contact_no'] : '';
$alternateno            = isset($result['cl_alternate_no']) ? $result['cl_alternate_no'] : '';
$email                  = isset($result['cl_email']) ? $result['cl_email'] : '';
$installationtypeid     = isset($result['cl_installationtype']) ? explode(',', $result['cl_installationtype']) : [];
$specialisationsid      = isset($result['cl_specialisations']) ? explode(',', $result['cl_specialisations']) : [];
$installationdetail     = isset($result['cl_installation_detail']) ? $result['cl_installation_detail'] : '';
$file1                  = isset($result['cl_file1']) ? $result['cl_file1'] : '';
$file2                  = isset($result['cl_file2']) ? array_filter(explode(',', $result['cl_file2'])) : [];
$agreementid            = isset($result['cl_agreement']) ? $result['cl_agreement'] : '';
$ncnoticeid             = isset($result['cl_ncnotice']) ? $result['cl_ncnotice'] : '';
$ncemail                = isset($result['cl_ncemail']) ? $result['cl_ncemail'] : '';
$ncreason               = isset($result['cl_ncreason']) ? $result['cl_ncreason'] : '';
$filepath               = base_url() . 'assets/uploads/plumber/' . $userid . '/log/';
$pdfimg                 = base_url() . 'assets/images/pdf.png';
$uploadimg              = base_url() . 'assets/images/upload.png';
$profileimg             = base_url() . 'assets/images/profile.jpg';
$pagedata['cocstatus']          = $this->config->item('cocstatus');
foreach ($specialisationsid as $value) {
    array_push($installationtypeid, $value);
}

$other_ins_agencies_name    = isset($other_ins_agencies['name']) ? $other_ins_agencies['name'] : '';
$other_ins_agencies_id    = isset($other_ins_agencies['id']) ? $other_ins_agencies['id'] : '';
// $insurance_agencies_id = isset($result['insurance_agencies']) ? (($result['insurance_agencies'] == $other_ins_agencies_id) ? 'other' : $result['insurance_agencies']) : '';
$insurance_agencies_id = isset($result['insurance_agencies']) ? $result['insurance_agencies'] : '';

if (!empty($other_ins_agencies_id) && $insurance_agencies_id == $other_ins_agencies_id) {
    $insurance_agencies_id = 'other';
}
// $insuranceAgenciesList = ['' => 'Select Insurance Agency', '0' => 'Not applicable'];
// $insuranceAgencies     = isset($active_ins_agencies) ? $active_ins_agencies : [];
// if (count($insuranceAgencies) > 0) {
//     $insuranceAgenciesList     = array_merge(['' => 'Select Insurance Agency', '0' => 'Not applicable'] + array_column($insuranceAgencies, 'name', 'id'), ['other' => 'Other']);
// }

$insuranceAgenciesList = [
    '' => 'Select Insurance Agency',
    '0' => 'Not applicable'
];

foreach ($active_ins_agencies as $agency) {
    $insuranceAgenciesList[$agency['id']] = $agency['name'];
}

$insuranceAgenciesList['other'] = 'Other';
$pagedata['cocstatus']          = $this->config->item('cocstatus');
$cocstatus                      = $result['coc_status'];
if ($file1 != '') {
    $explodefile1       = explode('.', $file1);
    $extfile1           = array_pop($explodefile1);
    $file1img           = (in_array($extfile1, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $file1;
    $file1imgurl        = $filepath . $file1;
} else {
    $file1img         = $uploadimg;
    $file1imgurl      = 'javascript:void(0);';
}
$coctypeid              = isset($result['type']) ? $result['type'] : '';
if ($pagetype == 'action' && $cocstatus != '2') {
    $heading            = 'Log ';
    $actionbtn          = '1';
    $disablefield       = '';
    $disablefieldarray  = [];
} elseif ($pagetype == 'view' || $cocstatus == '2') {
    $heading            = 'View ';
    $actionbtn          = '0';
    $disablefield       = 'disabled="disabled"';
    $disablefieldarray  = ['disabled' => 'disabled'];
} elseif ($pagetype == 'action') {
    $heading            = 'Log ';
    $actionbtn          = '1';
    $disablefield       = '';
    $disablefieldarray  = [];
} else if ($pagetype == 'view' && $cocstatus == '10') {
    $heading            = 'View ';
    $actionbtn          = '0';
    $disablefield       = 'disabled="disabled"';
    $disablefieldarray  = ['disabled' => 'disabled'];
}
$coc_status_allowed = ['3', '4', '5'];

$statusLabel                    = isset($statusCodes[$cocstatus]) ? $statusCodes[$cocstatus] : 'Unknown';
if ($cocstatus == 2) {
    $disablefield       = 'disabled="disabled"';
    $disablefieldarray  = ['disabled' => 'disabled'];
}
$special_arr = [];
foreach ($specialisations as $row) {
    if ($row['specialisations'] != '') {
        array_push($special_arr, $row['specialisations']);
    }
}
$dropimages = [];
if (!empty($result['cl_file2'])) {
    $file1Images = explode(',', $result['cl_file2']);
    foreach ($file1Images as $file) {
        $url = $filepath . $file;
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
$image = $result['cl_file2'];
?>
<?php
$cocdropimages = [];
if (!empty($cocimage)) {
    $url = $filepath . $cocimage;
    $iname = basename($url);
    $strFormat = base64_encode($url);
    $ext = pathinfo($url, PATHINFO_EXTENSION);
    $newimage = $url;

    if ($ext == 'pdf') {
        $newimage = base_url('assets/images/pdf-icon.svg');
    }

    $cocdropimages[] = [
        'url' => $newimage,
        'name' => $iname,
        'filename' => $file1,
        'strFormat' => $strFormat,
        'ext' => $ext,
        'image' => $url
    ];
    $lastArrayValue = end($cocdropimages);
}
$cocimage = $result['cl_file1'];
?>
<?php
/* COC log design 04-11-2026 */
$coc_gallery     = isset($coc_gallery) ? $coc_gallery : [];
$cocMaxAttached  = 10;
$cocTypeLabel    = ($coctypeid == 1) ? 'Electronic' : (($coctypeid == 2) ? 'Paper' : 'Unknown');
$cocBadgeMap     = ['2' => ['Logged', 'state-logged'], '4' => ['Available', 'state-available'], '5' => ['Customer allocated', 'state-saved'], '7' => ['Cancelled', 'state-cancelled'], '10' => ['Expired', 'state-expired']];
$cocStatusBadge  = isset($cocBadgeMap[$cocstatus]) ? $cocBadgeMap[$cocstatus] : [isset($pagedata['cocstatus'][$cocstatus]) ? $pagedata['cocstatus'][$cocstatus] : 'Unknown', 'state-cancelled'];

// Non-compliance records keep their own process. Without them the plumber answers the PSAN question first
$cocPsanGate     = ($actionbtn == '1' && count($noncompliance) == 0);
$cocPsan         = isset($coc_psan) ? $coc_psan : ['choice' => '', 'linked' => null, 'options' => []];
$cocPsanLinked   = ($cocPsan['choice'] === 'linked');
$cocPsanAnswered = ($id != '' || $cocPsan['choice'] !== '');
$cocGatedAttr    = ($cocPsanGate && !$cocPsanAnswered) ? 'hidden' : '';
$cocStatusPill   = ($actionbtn == '1') ? '<span class="coc-section-status is-incomplete">Incomplete</span>' : '';
// 17-11-2026: plumbers without the PSAN training (allow_psan 0) cannot link or create a PSAN here
$allow_psan        = isset($userdata['allow_psan']) ? $userdata['allow_psan'] : '0';

// Declaration: COCs logged before the new wording keep the A or B statement they were logged with
$cocDeclaration       = $this->config->item('cocdeclaration');
$cocDeclared          = ($agreementid == $cocDeclaration['id']);
$cocPlumberName       = $userdata['name'] . ' ' . $userdata['surname'];
$cocLegacyDeclaration = '';
if ($actionbtn != '1' && $agreementid == '1') {
    $cocLegacyDeclaration = 'A: The above plumbing work was carried out by me or under my supervision, and that it complies in all respects to the plumbing regulations, laws, National Compulsory Standards and Local bylaws.';
} elseif ($actionbtn != '1' && $agreementid == '2') {
    $cocLegacyDeclaration = 'B: I have fully inspected and tested the work started but not completed by another Licensed plumber. I further certify that the inspected and tested work and the necessary completion work was carried out by me or under my supervision- complies in all respects to the plumbing regulations, laws, National Compulsory Standards and Local bylaws.';
}

// Installation pin
$cocPinLat       = isset($result['cl_latitude']) ? $result['cl_latitude'] : '';
$cocPinLng       = isset($result['cl_longitude']) ? $result['cl_longitude'] : '';
$cocHasPin       = is_numeric($cocPinLat) && is_numeric($cocPinLng);

$cocAddressLine  = trim($number . ' ' . $street);
$cocAddressParts = array_filter([$name, $address, $cocAddressLine]);
// 17-11-2026: View COC header shows the full address like the prototype: owner · complex, number street, suburb, city, province
$cocFullAddress  = implode(', ', array_filter(array_map('trim', [$address, $cocAddressLine, isset($result['cl_suburb_name']) ? (string) $result['cl_suburb_name'] : '', isset($result['cl_city_name']) ? (string) $result['cl_city_name'] : '', isset($result['cl_province_name']) ? (string) $result['cl_province_name'] : ''])));
$cocHeaderLine   = implode(' · ', array_filter([trim($name), $cocFullAddress]));

ob_start();
?>
<?php /* 17-11-2026: View COC header title left aligned; signed paper COC shown smaller */ ?>
<style>
    .coc-flow .coc-issued-header > div { text-align: left; }
    .coc-flow .coc-paper-preview { max-width: 280px; max-height: 280px; object-fit: contain; border: 1px solid #e6ddd1; }
</style>
<div class="coc-flow-topline">
    <a href="<?php echo base_url() . 'plumber/cocstatement/index'; ?>" class="coc-flow-back">&larr; Back to COC Documents</a>
</div>
<header class="coc-issued-header">
    <div>
        <span class="coc-issued-eyebrow">Certificate of Compliance</span>
        <h1>COC <?php echo html_escape($cocid); ?></h1>
        <?php if ($cocHeaderLine !== '') { ?>
            <p><?php echo html_escape($cocHeaderLine); ?></p>
        <?php } ?>
    </div>
    <span class="coc-issued-status <?php echo $cocStatusBadge[1]; ?>"><?php echo html_escape($cocStatusBadge[0]); ?></span>
</header>
<?php
$cocIssuedHeader = ob_get_clean();

// Read-only photos: attached photos come from coc_log.file2, other job photos are gallery rows that were not attached
$cocGalleryNames = array_column($coc_gallery, 'original_name', 'file_name');
$cocOtherPhotos  = array_filter($coc_gallery, function ($row) use ($file2) {
    return !in_array($row['file_name'], $file2);
});

$cocPhotoTile = function ($fileName, $label, $number) use ($filepath, $pdfimg) {
    $url     = $filepath . $fileName;
    $isPdf   = in_array(strtolower(pathinfo($fileName, PATHINFO_EXTENSION)), ['pdf', 'tiff', 'tif']);
    $image   = $isPdf ? $pdfimg : $url;
    $viewer  = $isPdf ? 'class="coc-issued-photo-open" target="_blank" rel="noopener"' : 'class="coc-issued-photo-open coc-issued-photo-dialog-link" data-photo-title="Installation photo ' . $number . '"';
    $eyeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
    // A renamed photo can lose its extension, and the download still needs it to open
    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
    $saveAs  = (strtolower(pathinfo($label, PATHINFO_EXTENSION)) == strtolower($fileExt)) ? $label : $label . '.' . $fileExt;
    $getIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/></svg>';

    return '<figure class="coc-issued-photo">' .
        '<a href="' . html_escape($url) . '" ' . $viewer . ' aria-label="View ' . html_escape($label) . '"><img src="' . html_escape($image) . '" alt="' . html_escape($label) . '"><span class="coc-issued-photo-view">' . $eyeIcon . '</span></a>' .
        '<a class="coc-issued-photo-download" href="' . html_escape($url) . '" download="' . html_escape($saveAs) . '" aria-label="Download ' . html_escape($label) . '" title="Download photo">' . $getIcon . '</a>' .
        '<figcaption>' . html_escape($label) . '</figcaption>' .
        '</figure>';
};

ob_start();
?>
<section class="ds-card coc-issued-photos">
    <h2>Photos attached to this COC</h2>
    <p>Supporting evidence captured with this certificate. View and download only.</p>
    <p class="coc-issued-count"><?php echo count($file2); ?> photo<?php echo (count($file2) == 1) ? '' : 's'; ?></p>
    <?php if (count($file2)) { ?>
        <div class="coc-issued-photo-grid">
            <?php $cocPhotoNumber = 0; foreach ($file2 as $value) { echo $cocPhotoTile($value, isset($cocGalleryNames[$value]) ? $cocGalleryNames[$value] : $value, ++$cocPhotoNumber); } ?>
        </div>
    <?php } ?>
</section>
<?php if (count($cocOtherPhotos)) { ?>
    <details class="ds-card coc-issued-photos">
        <summary>Other job photos <span><?php echo count($cocOtherPhotos); ?></span></summary>
        <p>Retained in the installation gallery. These photos are not attached to this COC. View and download only.</p>
        <div class="coc-issued-photo-grid">
            <?php $cocPhotoNumber = 0; foreach ($cocOtherPhotos as $row) { echo $cocPhotoTile($row['file_name'], $row['original_name'], ++$cocPhotoNumber); } ?>
        </div>
    </details>
<?php } ?>
<?php
$cocPhotoPanels = ob_get_clean();

// Read-only PSAN details of a logged COC (Cocpsan_Model::summary).
// 16-11-2026 (client): a COC with a PSAN shows one "PSAN" card (PDF, details and what was rectified under this COC);
// a COC with legacy non-compliances shows a "Non Compliances" card with the report; otherwise "Existing plumbing conditions".
$cocPsanSummary  = isset($coc_psan_summary) ? $coc_psan_summary : [];
$cocPsanPanel    = '';
$cocPsanPdfPanel = '';
$cocFileIcon     = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>';
if ($actionbtn != '1') {
    $ps          = $cocPsanSummary;
    $cocHasPsan  = !empty($ps) && in_array($ps['choice'], ['new', 'linked']) && empty($ps['pending']) && empty($ps['missing']) && !empty($ps['psan']);
    ob_start();
    if ($cocHasPsan) {
?>
<section class="ds-card coc-issued-psan">
    <h2>PSAN</h2>
    <?php /* 19-11-2026 (client): one way to open the PSAN, the View PSAN page (no separate PSAN.pdf link) */ ?>
    <div class="coc-issued-psan-box">
        <strong><?php echo ($ps['choice'] === 'new') ? 'PSAN issued with this COC' : 'Linked PSAN'; ?> · <?php echo html_escape($ps['psan']['number']); ?></strong>
        <p><?php echo html_escape(implode(' · ', array_filter([$ps['psan']['assessed'] !== '' ? 'Assessed ' . $ps['psan']['assessed'] : '', $ps['psan']['observations'] . ' observation' . ($ps['psan']['observations'] == 1 ? '' : 's')]))); ?></p>
        <a class="ds-button outline" href="<?php echo base_url() . 'plumber/psanstatement/index/view/' . (int) $ps['psan']['id']; ?>">View PSAN</a>
    </div>
    <?php if ($ps['choice'] === 'linked') { ?>
        <h3>Rectified under this COC</h3>
        <?php if (!empty($ps['rectified'])) { ?>
            <ul class="coc-issued-psan-list">
                <?php foreach ($ps['rectified'] as $rect) { ?>
                    <li><strong><?php echo html_escape($rect['item']); ?></strong><span><?php echo html_escape(implode(' · ', array_filter([$rect['risk'], $rect['date'] !== '' ? 'Rectified ' . $rect['date'] : '']))); ?></span></li>
                <?php } ?>
            </ul>
        <?php } else { ?>
            <p class="coc-issued-psan-note">No observations were marked rectified under this COC.</p>
        <?php } ?>
        <?php if ($ps['overview'] !== '') { ?>
            <details class="coc-issued-psan-overview">
                <summary>Updated assessment overview</summary>
                <p><?php echo nl2br(html_escape($ps['overview'])); ?></p>
            </details>
        <?php } ?>
    <?php } ?>
</section>
<?php } elseif (empty($ps) && count($noncompliance) > 0) { ?>
<section class="ds-card coc-issued-psan">
    <h2>Non Compliances</h2>
    <a class="coc-issued-psan-file" href="<?php echo base_url() . $noncompliancereport; ?>" target="_blank" rel="noopener">
        <?php echo $cocFileIcon; ?>
        <span><strong>Non-Compliance.pdf</strong><small>Open document &#8599;</small></span>
    </a>
</section>
<?php } else { ?>
<section class="ds-card coc-issued-psan">
    <h2>Existing plumbing conditions</h2>
    <?php if (empty($ps)) { ?>
        <p class="coc-issued-psan-note">No previous conditions.</p>
    <?php } elseif ($ps['choice'] === 'none') { ?>
        <div class="coc-issued-psan-box">
            <strong>No PSAN issued</strong>
            <p>Reason: <?php echo html_escape($ps['reason'] !== '' ? $ps['reason'] : 'Not recorded'); ?></p>
            <?php if (!empty($ps['notice'])) { ?>
                <p>Assessment notice: <a href="<?php echo html_escape($ps['notice']['url']); ?>" target="_blank" rel="noopener"><?php echo html_escape($ps['notice']['name']); ?></a></p>
            <?php } ?>
        </div>
    <?php } elseif (!empty($ps['pending'])) { ?>
        <div class="coc-issued-psan-box">
            <strong>New PSAN · not issued yet</strong>
            <p>The PSAN created with this COC is issued when the COC is logged.</p>
        </div>
    <?php } else { ?>
        <div class="coc-issued-psan-box"><strong>PSAN not available</strong><p>The PSAN recorded for this COC could not be found.</p></div>
    <?php } ?>
</section>
<?php
    }
    $cocPsanPanel = ob_get_clean();
}
?>
<div class="logpaper-coc coc-flow">
    <div class="log-coc">
        <?php if ($coctypeid == 1 && $logdate != '' && $cocstatus != 3 && $cocstatus != 5): ?>
            <?php echo $cocIssuedHeader; ?>
            <?php $iframe_src = base_url() . $electroniccocreport . '?v=' . time(); ?>
            <div class="coc-issued-layout">
                <div class="coc-issued-documents">
                    <section class="ds-card coc-issued-document">
                        <header class="coc-issued-document-head">
                            <h2>Issued certificate</h2>
                            <a class="ds-button outline" href="<?php echo $iframe_src; ?>" target="_blank" rel="noopener">Open PDF</a>
                        </header>
                        <div class="coc-pdf-frame">
                            <!-- Loading Indicator Wrapper -->
                            <div id="pdf-loader" class="coc-pdf-loader">
                                <i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>
                                <div>Loading Electronic COC PDF...</div>
                                <small>This may take a few moments if it is generating for the first time.</small>
                            </div>
                            <!-- The Iframe (hides loader when finished loading) -->
                            <iframe src="<?php echo $iframe_src; ?>" title="Electronic COC" onload="document.getElementById('pdf-loader').style.display='none';"></iframe>
                        </div>
                    </section>

                    <!-- <?php if (count($noncompliance) > 0) { ?>
                        <section class="ds-card coc-issued-document">
                            <header class="coc-issued-document-head">
                                <h2>Non-compliance report</h2>
                                <a class="ds-button outline" href="<?php echo base_url() . $noncompliancereport; ?>" target="_blank" rel="noopener">Open PDF</a>
                            </header>
                            <div class="coc-pdf-frame">
                                <div id="nc-pdf-loader" class="coc-pdf-loader">
                                    <i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>
                                    <div>Loading Non Compliance PDF...</div>
                                </div>
                                <iframe src="<?php echo base_url() . $noncompliancereport; ?>" title="Non-compliance report" onload="document.getElementById('nc-pdf-loader').style.display='none';"></iframe>
                            </div>
                        </section>
                    <?php } ?> -->
                </div>
                <aside class="coc-issued-support"><?php echo $cocPhotoPanels . $cocPsanPdfPanel . $cocPsanPanel; ?></aside>
            </div>
        <?php else: ?>
            <?php if ($actionbtn == '1') { ?>
                <?php echo isset($notification) ? $notification : ''; ?>
                <div class="coc-flow-topline">
                    <span><?php echo html_escape($cocStatusBadge[0]); ?> · editable · <?php echo $cocTypeLabel; ?></span>
                    <a href="<?php echo base_url() . 'plumber/cocstatement/index'; ?>" class="coc-flow-back">&larr; Back to COC Documents</a>
                </div>

                <?php /* Installation photo gallery: the shared partial, same as the PSAN page (picker with Take photo, Add from gallery and a drop area) */ ?>
                <?php echo $this->load->view('common/installation-gallery', [
                    'gallery_prefix'       => 'coc',
                    'gallery_description'  => 'This gallery is a repository for all photos of this job. Adding a photo here does not include it in a document. Only photos you attach to this COC are shown on it.',
                    'gallery_attach_label' => 'Attach selected to COC',
                    'gallery_picker_title' => 'Choose COC photos',
                    'gallery_picker_help'  => 'Choose attachments from the Installation photo gallery. Up to ' . $cocMaxAttached . ' photos per COC.',
                    'gallery_picker_full'  => true
                ], true); ?>

                <header class="coc-flow-intro">
                    <h1>Certificate of Compliance</h1>
                    <p>Complete the sections below, review your details and log the COC. Fields marked <span aria-hidden="true">*</span> are required.</p>
                </header>
            <?php } else { ?>
                <?php echo $cocIssuedHeader; ?>
                <?php if ($coctypeid == '2' && $file1 != '') { ?>
                    <section class="ds-card coc-flow-card">
                        <h2 class="coc-flow-title">Signed Paper COC</h2>
                        <?php if (in_array(strtolower(pathinfo($file1, PATHINFO_EXTENSION)), ['pdf', 'tiff', 'tif'])) { ?>
                            <a class="ds-button outline" href="<?php echo html_escape($filepath . $file1); ?>" target="_blank" rel="noopener">Open paper COC</a>
                        <?php } else { ?>
                            <a href="<?php echo html_escape($filepath . $file1); ?>" target="_blank" rel="noopener"><img class="coc-paper-preview" src="<?php echo html_escape($filepath . $file1); ?>" alt="Signed paper COC"></a>
                        <?php } ?>
                    </section>
                <?php } ?>
            <?php } ?>

            <form class="form" id="form" method="post" enctype="multipart/form-data">
                <div class="coc-flow-columns">
                    <div class="coc-flow-column">
                        <?php if ($cocPsanGate) { ?>
                            <?php /* 17-11-2026: a disabled "Yes" (no PSAN training, allow_psan 0) must look disabled.
                                     18-11-2026 (client): "not allowed" cursor on hover, and the course message under both questions. */ ?>
                            <style>
                                .coc-flow .coc-psan-choices label:has(input:disabled),
                                .coc-flow #coc-psan .coc-psan-create-question .segmented label:has(input:disabled) span { opacity: .45; }
                                .coc-flow .coc-psan-choices label:has(input:disabled),
                                .coc-flow .coc-psan-choices label:has(input:disabled) input,
                                .coc-flow #coc-psan .coc-psan-create-question .segmented label:has(input:disabled),
                                .coc-flow #coc-psan .coc-psan-create-question .segmented label:has(input:disabled) input,
                                .coc-flow #coc-psan .coc-psan-create-question .segmented label:has(input:disabled) span { cursor: not-allowed; }
                                .coc-flow .coc-psan-course-note { margin: 0 0 14px; padding: 10px 12px; background: #faf8f5; border: 1px solid #e6ddd1; border-radius: 4px; font-size: 12px; line-height: 18px; color: #626b76; }
                            </style>
                            <section class="ds-card coc-flow-card coc-flow-section" id="psan-link-start">
                                <h2 class="coc-flow-title">Link an existing PSAN? <span class="coc-section-status is-incomplete">Incomplete</span></h2>
                                <p class="coc-section-help">If a PSAN was issued before this work, link it here to use its owner details, address and photos.</p>
                                <div class="coc-psan-choices">
                                    <label><input type="radio" name="psan_link_choice" value="yes" <?php echo $cocPsanLinked ? 'checked="checked"' : ''; ?> <?php echo $allow_psan == '0' ? 'disabled': '' ?>> <span>Yes, link a PSAN</span></label>
                                    <label><input type="radio" name="psan_link_choice" value="no" <?php echo (!$cocPsanLinked && $cocPsanAnswered) ? 'checked="checked"' : ''; ?>> <span>No, continue without one</span></label>
                                </div>
                                <?php if ($allow_psan == '0') { ?>
                                    <p class="coc-psan-course-note">Complete the mandatory PSAN course in the Learning Hub to unlock linking a PSAN.</p>
                                <?php } ?>
                                <label class="coc-field" id="psan_record_dropdown_wrapper" hidden>
                                    <span>Issued PSAN</span>
                                    <select id="select_psan_record">
                                        <option value="">Select an issued PSAN</option>
                                        <?php foreach ($cocPsan['options'] as $option) { ?>
                                            <option value="<?php echo (int) $option['id']; ?>" <?php echo ($cocPsanLinked && $cocPsan['psanId'] == $option['id']) ? 'selected="selected"' : ''; ?>><?php echo html_escape(implode(' · ', array_filter([$option['number'], $option['owner'] !== '' ? $option['owner'] : 'Owner not recorded', $option['date']]))); ?></option>
                                        <?php } ?>
                                    </select>
                                </label>
                                <div class="coc-psan-summary" id="coc_psan_summary" hidden></div>
                                <p class="coc-psan-hint" aria-live="polite">Choose an option above to continue.</p>
                            </section>
                        <?php } ?>

                        <section class="ds-card coc-flow-card coc-flow-section coc-certificate-card coc-flow-gated" id="coc-certificate" <?php echo $cocGatedAttr; ?>>
                            <h2 class="coc-flow-title">Certificate details <?php echo $cocStatusPill; ?></h2>
                            <dl class="coc-certificate-meta">
                                <div><dt>COC number</dt><dd><?php echo html_escape($cocid); ?></dd></div>
                                <div><dt>Certificate type</dt><dd><?php echo $cocTypeLabel; ?></dd></div>
                                <div><dt>Licensed plumber</dt><dd><?php echo html_escape($userdata['name'] . ' ' . $userdata['surname']); ?></dd></div>
                                <div><dt>PIRB registration number</dt><dd><?php echo html_escape($userdata['registration_no']); ?></dd></div>
                            </dl>
                            <div class="coc-flow-fields coc-flow-fields-single">
                                <label class="coc-field">
                                    <span>Plumbing Work Completion Date *</span>
                                    <input type="text" class="form-control completion_date show-err-nxt" name="completion_date" data-date="datepicker" value="<?php echo (!empty($completiondate)) ? date('d/m/Y', strtotime($completiondate)) : ''; ?>" placeholder="Enter completion date" autocomplete="off" <?php echo $disablefield; ?>>
                                </label>
                                <div class="coc-field">
                                    <span>Insurance *</span>
                                    <?php echo form_dropdown('insurance_agencies', $insuranceAgenciesList, $insurance_agencies_id, ['id' => 'insurance_agencies', 'class' => 'form-control show-err-nxt'] + $disablefieldarray); ?>
                                </div>
                                <label class="coc-field order-no-wrapper">
                                    <span>Order Claim (optional)</span>
                                    <input type="text" class="form-control" placeholder="Enter Order No" name="order_no" value="<?php echo html_escape($orderno); ?>" <?php echo $disablefield; ?>>
                                </label>
                            </div>
                        </section>
                    </div>

                   <section class="ds-card coc-flow-card coc-flow-section coc-owner-address coc-flow-gated" id="coc-owner" <?php echo $cocGatedAttr; ?>>
                        <h2 class="coc-flow-title">Owner &amp; installation address <?php echo $cocStatusPill; ?></h2>
                        <h3 class="coc-flow-subtitle">Owner’s details</h3>
                        <div class="coc-flow-fields">
                            <label class="coc-field">
                                <span>Owner’s Name *</span>
                                <input type="text" class="form-control" name="name" value="<?php echo html_escape($name); ?>" placeholder="Enter Owner's Name" <?php echo $disablefield; ?>>
                            </label>
                            <label class="coc-field">
                                <span>Mobile Contact *</span>
                                <input type="tel" class="form-control" name="contact_no" id="contact_no" value="<?php echo html_escape($contactno); ?>" placeholder="Enter Mobile Number" inputmode="tel" maxlength="20" autocomplete="off" <?php echo $disablefield; ?>>
                            </label>
                            <label class="coc-field">
                                <span>Alternative Contact Number (optional)</span>
                                <input type="text" class="form-control" name="alternate_no" id="alternate_no" value="<?php echo html_escape($alternateno); ?>" placeholder="Enter Alternative Number" <?php echo $disablefield; ?>>
                            </label>
                            <label class="coc-field">
                                <span>Email Address (optional)</span>
                                <input type="email" class="form-control email" name="email" value="<?php echo html_escape($email); ?>" placeholder="Enter Email Address" <?php echo $disablefield; ?>>
                            </label>
                        </div>
                        <h3 class="coc-flow-subtitle">Installation address</h3>
                        <div class="coc-flow-fields">
                            <label class="coc-field">
                                <span>Name of Complex (Optional)</span>
                                <input type="text" class="form-control" name="address" value="<?php echo html_escape($address); ?>" placeholder="Enter Complex Name" <?php echo $disablefield; ?>>
                            </label>
                            <label class="coc-field">
                                <span>House Number *</span>
                                <input type="text" class="form-control" name="number" value="<?php echo html_escape($number); ?>" placeholder="Enter House Number" <?php echo $disablefield; ?>>
                            </label>
                            <label class="coc-field">
                                <span>Street Name *</span>
                                <input type="text" class="form-control" name="street" value="<?php echo html_escape($street); ?>" placeholder="Enter Street Name" <?php echo $disablefield; ?>>
                            </label>
                            <div class="coc-field">
                                <span>Province *</span>
                                <?php echo form_dropdown('province', $province, $provinceid, ['id' => 'province', 'class' => 'form-control'] + $disablefieldarray); ?>
                            </div>
                            <div class="coc-field">
                                <span>City *</span>
                                <?php echo form_dropdown('city', [], $cityid, ['id' => 'city', 'class' => 'form-control'] + $disablefieldarray); ?>
                            </div>
                            <div class="coc-field">
                                <span>Suburb *</span>
                                <?php echo form_dropdown('suburb', [], $suburbid, ['id' => 'suburb', 'class' => 'form-control'] + $disablefieldarray); ?>
                            </div>
                        </div>
                        <?php if ($actionbtn == '1') { ?>
                            <section class="site-pin d-none" id="coc_site_pin" aria-label="Installation location">
                                <strong>Find installation address</strong>
                                <p class="site-pin-info">Enter the address above manually, or use a pin to find and fill it in.</p>
                                <div class="site-pin-actions">
                                    <button type="button" class="ds-button outline site-pin-open">Find address using pin</button>
                                    <button type="button" class="ds-button outline site-pin-remove" hidden>Remove pin</button>
                                    <a class="ds-button outline site-pin-directions" target="_blank" rel="noopener noreferrer" hidden>Open directions</a>
                                </div>
                                <iframe class="site-pin-frame" title="Saved installation location" loading="lazy" referrerpolicy="no-referrer" hidden></iframe>
                                <input type="hidden" name="latitude" id="coc_latitude" value="<?php echo html_escape($cocPinLat); ?>">
                                <input type="hidden" name="longitude" id="coc_longitude" value="<?php echo html_escape($cocPinLng); ?>">
                            </section>
                        <?php } elseif ($cocHasPin) { ?>
                            <section class="site-pin d-none" aria-label="Installation location">
                                <strong>Installation location</strong>
                                <p class="site-pin-info"><?php echo html_escape($cocPinLat . ', ' . $cocPinLng); ?></p>
                                <div class="site-pin-actions">
                                    <a class="ds-button outline" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo rawurlencode($cocPinLat . ',' . $cocPinLng); ?>" target="_blank" rel="noopener noreferrer">Open directions</a>
                                </div>
                                <iframe class="site-pin-frame" title="Installation location" loading="lazy" referrerpolicy="no-referrer" src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo rawurlencode(($cocPinLng - 0.003) . ',' . ($cocPinLat - 0.002) . ',' . ($cocPinLng + 0.003) . ',' . ($cocPinLat + 0.002)); ?>&amp;layer=mapnik&amp;marker=<?php echo rawurlencode($cocPinLat . ',' . $cocPinLng); ?>"></iframe>
                            </section>
                        <?php } ?>
                    </section>
                </div>

                <section class="ds-card coc-flow-card coc-flow-section coc-work-card coc-flow-gated" id="coc-work" <?php echo $cocGatedAttr; ?>>
                    <h2 class="coc-flow-title">Plumbing work covered by this COC <?php echo $cocStatusPill; ?></h2>
                    <div class="coc-work-columns">
                        <fieldset class="installation-checkboxes">
                            <legend>Type of installation, replacement and/or repair *</legend>
                            <p>Select all that apply.</p>
                            <div class="installation-codes" id="checkboxes">
                                <?php
                                if ($cocstatus == 4 || $cocstatus == 5 || $cocstatus == 2) {
                                    $i = 1;
                                    foreach ($installations as $key => $value) {
                                        $check = true;

                                        if ($i == 4 && !in_array("1", $special_arr)) {
                                            $check = false;
                                        }

                                        if ($i == 8 && !in_array("4", $special_arr)) {
                                            $check = false;
                                        }

                                        if (
                                            ($pagetype == 'view' || !in_array($cocstatus, $coc_status_allowed)) &&
                                            !in_array($value['id'], $installationtypeid)
                                        ) {
                                            $check = false;
                                        }
                                ?>
                                        <label class="code-choice <?php echo $check ? '' : 'is-unavailable'; ?>">
                                            <?php if ($check == true) { ?>
                                                <input
                                                    type="checkbox"
                                                    data-checkbox="#checkboxes"
                                                    name="installation[]"
                                                    class="installationtypebox"
                                                    id="<?php echo 'installationtype-' . $key . '-' . $value['code']; ?>"
                                                    value="<?php echo $value['id']; ?>"
                                                    <?php echo (in_array($value['id'], $installationtypeid)) ? 'checked="checked"' : ''; ?>
                                                    <?php echo $disablefield; ?>>
                                            <?php } else { ?>
                                                <input type="checkbox" disabled="disabled" aria-label="Not available for your registration">
                                            <?php } ?>
                                            <span>Code <?php echo $value['code']; ?>: <?php echo $value['name']; ?></span>
                                        </label>
                                <?php
                                        $i++;
                                    }
                                }
                                ?>
                            </div>
                        </fieldset>

                        <div class="coc-work-details">
                            <label class="coc-field">
                                <span>Installation Details *</span>
                                <textarea class="form-control" name="installation_detail" rows="4" placeholder="Enter Details of the work undertaken or scope of work for which the COC is being issued for" <?php echo ($disablefield) ? 'disabled' : ''; ?>><?php echo html_escape($installationdetail); ?></textarea>
                            </label>

                            <?php if ($actionbtn == '1') { ?>
                                <h3 class="coc-flow-subtitle">COC photos (optional)</h3>
                                <div class="coc-attached-box">
                                    <div class="coc-attached-photos" id="coc_attached_photos"></div>
                                    <button type="button" class="coc-choose-photos">+ Photo</button>
                                </div>
                                <p class="coc-attached-help"><span class="coc-attached-count"></span> · Removing an attachment keeps the original in the Installation photo gallery.</p>
                                <div id="coc_attached_inputs">
                                    <?php foreach ($file2 as $value) { ?>
                                        <input type="hidden" value="<?php echo html_escape($value); ?>" class="file2" name="file2[]">
                                    <?php } ?>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                    <?php if ($coctypeid == '2' && $actionbtn == '1') { ?>
                        <section class="coc-paper-upload" aria-label="Signed Paper COC">
                            <h3 class="coc-flow-subtitle">Signed Paper COC*</h3>
                            <div class="coc-paper-slot" id="paper-document">
                                <div class="coc-paper-items">
                                    <div class="job-coc-photo coc-paper-tile" id="coc_paper_tile" hidden></div>
                                    <button type="button" class="coc-paper-add" id="browsebtn1" aria-label="Upload paper COC">+ Paper COC</button>
                                </div>
                                <small id="coc_paper_help">0/1 attachment · Add the signed paper COC</small>
                            </div>
                            <div class="error-message error_class_1" name="paperimage"></div>
                            <div id="file_dropzone" hidden></div>
                            <div class="drop_preview_zone" hidden></div>
                        </section>
                    <?php } ?>
                </section>

                <?php if ($actionbtn != '1') { ?>
                    <?php echo $cocPhotoPanels; ?>
                    <?php echo $cocPsanPdfPanel; ?>
                    <?php echo $cocPsanPanel; ?>
                <?php } ?>

                <?php if (count($noncompliance) > 0) { ?>
                    <section class="ds-card coc-flow-card coc-flow-section coc-nc-card" id="coc-nc">
                        <h2 class="coc-flow-title">Non-Compliance Details <?php echo $cocStatusPill; ?></h2>
                            <div class="primary--card non-compliance-card">
                                <div class="row">
                                    <div class="col-12 col-xl-5">
                                        <h3 class="title--secondary">Pre-Existing Non Compliance Conditions</h3>
                                        <p class="mb-4">
                                            Non-compliance Notices protects you from being held responsible for Pre-Existing work and fixes the client refused.
                                        </p>

                                        <div class="form-group fieldset-input mb-4">
                                            <label for="">Did you Inform the Owner?</label>
                                            <?php echo form_dropdown('ncnotice', $ncnotice, $ncnoticeid, ['id' => 'ncnotice', 'class' => 'form-control'] + $disablefieldarray); ?>
                                        </div>
                                        <div class="ncreason_wrapper displaynone">
                                            <!-- Tested -->
                                            <div class="form-group fieldset-input mb-3">
                                                <label for="">Why is it Not Applicable?</label>
                                                <textarea name="ncreason" class="form-control" placeholder="Enter reason for sending Non-compliance Report" <?php echo $disablefield; ?>><?php echo $ncreason; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="ncemail_wrapper">
                                            <div class="checkbox d-flex justify-content-between align-items-center">
                                                <div class="form-group d-flex justify-content-between align-items-center">
                                                    <label class="custom-control-label" for="ownerNonCompliance">
                                                        <input type="checkbox" id="ncemail" name="ncemail" class="custom-control-input installationtypebox" value="1" <?php echo ($ncemail == '1') ? 'checked="checked"' : ''; ?> <?php echo $disablefield; ?>>
                                                        Email the Owner a copy of the Non-Compliances
                                                    </label>
                                                    <p class="ncemail_error error_class_1 displaynone text-danger mt-1" style="font-size: 0.85rem; font-weight: 600;">Missing Client Email Address!</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-12 col-xl-7">
                                        <h3 class="title--secondary">Non-Compliances</h3>
                                        <p>
                                            Details of any non-compliance of the pre-existing plumbing installation on which work was done that needs to be brought to the attention of owner/user
                                        </p>

                                        <div id="non-compliance-list"></div>

                                        <div class="non-Compliancebutton">
                                            <?php if ($actionbtn == '1') { ?>
                                                <button type="button" data-bs-toggle="modal" id="noncompliancemodalbtn" data-bs-target="#noncompliancemodal" class="btn btn-primary">Add a Non Compliance</button>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </section>
                <?php } ?>

                <?php if ($cocPsanGate) { ?>
                    <section class="ds-card coc-flow-card coc-flow-section coc-psan-card coc-flow-gated" id="coc-psan" <?php echo $cocGatedAttr; ?>>
                        <h2 class="coc-flow-title">Existing plumbing conditions <?php echo $cocStatusPill; ?></h2>
                        <p class="coc-section-help">Record existing plumbing conditions separately from the work covered by this COC.</p>
                        <?php if ($allow_psan == '0') { ?>
                            <p class="coc-psan-course-note">Complete the mandatory PSAN course in the Learning Hub to unlock creating a PSAN.</p>
                        <?php } ?>
                        <div class="coc-psan-body psan-app coc-psan-embed">
                            <div class="coc-psan-dynamic" aria-live="polite"></div>
                            <div class="coc-psan-new-host" hidden></div>
                        </div>
                        <input type="hidden" name="psan_section" value="1">
                        <div id="coc_psan_inputs"></div>
                    </section>
                <?php } ?>

                <section class="ds-card coc-flow-card coc-flow-section coc-declaration coc-flow-gated" id="coc-declaration" <?php echo $cocGatedAttr; ?>>
                    <h2 class="coc-flow-title">Licensed plumber’s declaration <?php echo $cocStatusPill; ?></h2>
                    <div class="declaration">
                        <?php if ($cocLegacyDeclaration != '') { ?>
                            <p class="coc-declaration-lead">Recorded declaration</p>
                            <p class="coc-declaration-intro">I <span class="declaration-identity"><?php echo html_escape($cocPlumberName); ?></span>, Licensed registration number <span class="declaration-identity"><?php echo html_escape($userdata['registration_no']); ?></span></p>
                            <label class="declaration-choice">
                                <input type="checkbox" checked="checked" disabled="disabled">
                                <span class="declaration-content"><?php echo $cocLegacyDeclaration; ?></span>
                            </label>
                        <?php } else { ?>
                            <p class="coc-declaration-lead"><?php echo ($actionbtn == '1') ? 'Read and confirm the declaration below' : 'Recorded declaration'; ?></p>
                            <label class="declaration-choice">
                                <input type="checkbox" id="agreement" name="agreement" value="<?php echo $cocDeclaration['id']; ?>" <?php echo $cocDeclared ? 'checked="checked"' : ''; ?> <?php echo $disablefield; ?>>
                                <span class="declaration-content">
                                    <span class="coc-declaration-intro">I, <span class="declaration-identity" id="declaration_name" data-value="<?php echo html_escape($cocPlumberName); ?>" aria-label="Licensed plumber name"><?php echo $cocDeclared ? html_escape($cocPlumberName) : '________'; ?></span>, Licensed Registration Number <span class="declaration-identity" id="declaration_registration" data-value="<?php echo html_escape($userdata['registration_no']); ?>" aria-label="Licensed registration number"><?php echo $cocDeclared ? html_escape($userdata['registration_no']) : '________'; ?></span>, hereby declare that:</span>
                                    <ul class="coc-declaration-statements">
                                        <?php foreach ($cocDeclaration['statements'] as $statement) { ?>
                                            <li><?php echo html_escape($statement); ?></li>
                                        <?php } ?>
                                    </ul>
                                </span>
                            </label>
                            <?php if ($actionbtn == '1') { ?>
                                <!-- Clears the stored declaration when a draft is saved unticked -->
                                <input type="hidden" name="agreement" id="agreement_clear" value="0" <?php echo $cocDeclared ? 'disabled="disabled"' : ''; ?>>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </section>

                <input type="hidden" value="<?php echo $id; ?>" name="id">
                <input type="hidden" value="<?php echo $cocid; ?>" name="coc_id">
                <input type="hidden" name="image" id="image" class="image" value="<?php echo html_escape($image); ?>" />
                <input type="hidden" name="file1" id="cocimage" value="<?php echo html_escape($cocimage); ?>" />
                <input type="hidden" id="coctypeid" value="<?php echo $coctypeid; ?>">
                <input type="hidden" name="specialisations[]" class="specialisation_id" id="specialisation_id" value="">
                <input type="hidden" name="installationtype[]" class="installation_id" id="installation_id" value="">

                <?php if ($actionbtn == '1') { ?>
                    <div class="coc-flow-actions coc-flow-gated" <?php echo $cocGatedAttr; ?>>
                        <p class="coc-log-requirements" id="coc_log_requirements" aria-live="polite"></p>
                        <button type="button" class="ds-button outline coc-next-missing">Go to next missing field</button>
                        <div class="save-log">
                            <input type="submit" value="" name="submit" id="submitbtn" class="displaynone" style="display: none;">
                            <button type="button" class="ds-button outline savecocbtn">Save draft</button>
                            <button type="button" class="ds-button logcocbtn">Log COC</button>
                        </div>
                    </div>
                <?php } ?>
            </form>
        <?php endif; ?>
    </div>
    <div class="coc-flow-toast" id="coc_flow_toast" role="status" aria-live="polite" hidden></div>
    <?php if ($cocPsanGate) { ?>
        <!-- New PSAN created with this COC: the same dialogs as the PSAN page (psanstatement.php), styled by .psan-app -->
        <div class="psan-app coc-psan-dialogs">
            <dialog class="psan-batch-dialog" id="coc_psan_batch" aria-labelledby="coc-psan-batch-title">
                <header>
                    <div>
                        <h2 id="coc-psan-batch-title">Add Observations</h2>
                        <p>Select an installation type, tick the observations and add photos and optional notes to each.</p>
                    </div>
                    <button type="button" class="ds-button outline" data-batch-cancel>Cancel</button>
                </header>
                <form>
                    <div class="psan-batch-scroll">
                        <fieldset class="psan-batch-installation">
                            <legend>1. Installation type</legend>
                            <div class="simple-installation-grid"></div>
                        </fieldset>
                        <section class="psan-batch-findings" hidden>
                            <div class="psan-batch-navigation">
                                <div class="psan-batch-tools"><label>Search observations<input type="search" data-batch-search placeholder="Search issue areas or observations"></label></div>
                                <div class="psan-batch-quick" aria-label="Filter observations by issue area"></div>
                            </div>
                            <p class="psan-batch-source">Observations from the PIRB assessment listing for this installation type. Review each observation and its severity before logging.</p>
                            <div data-batch-groups></div>
                            <p data-batch-no-results hidden>No observations match your search.</p>
                        </section>
                        <p role="status" data-batch-loading hidden>No observation choices are available yet.</p>
                    </div>
                    <footer>
                        <div>
                            <strong data-batch-count>0 selected</strong>
                            <p data-batch-error role="status">Select an installation type to continue.</p>
                        </div>
                        <button type="submit" class="ds-button" disabled data-batch-save>Add Observations</button>
                    </footer>
                </form>
            </dialog>

            <dialog class="psan-delete-confirmation" id="coc_psan_delete" aria-labelledby="coc-psan-delete-title">
                <h2 id="coc-psan-delete-title">Delete observation?</h2>
                <p>This will remove the observation from this PSAN.</p>
                <div class="actions">
                    <button type="button" class="ds-button outline" data-cancel-delete>Cancel</button>
                    <button type="button" class="ds-button" data-confirm-delete>Confirm delete</button>
                </div>
            </dialog>

            <dialog class="psan-document-dialog" id="coc_psan_review">
                <header>
                    <div>
                        <h2 data-review-title>New PSAN</h2>
                        <p data-review-state>Draft preview · not issued</p>
                    </div>
                    <button type="button" class="ds-button outline" data-close-psan>Close</button>
                </header>
                <div class="psan-document-scroll"><div class="psan-paper-pages"></div></div>
            </dialog>

            <dialog id="coc_psan_info">
                <form method="dialog"><button class="close" aria-label="Close dialog">×</button></form>
                <h2 data-info-title></h2>
                <div data-info-content></div>
            </dialog>

            <?php /* Photos for an observation: same picker as the PSAN page (common/installation-gallery with gallery_picker_full), inside .psan-app for its styles */ ?>
            <dialog class="job-photo-dialog" id="coc_psan_picker" aria-labelledby="coc_psan_picker_title">
                <header class="job-dialog-header">
                    <h2 id="coc_psan_picker_title">Photos for this observation</h2>
                    <button type="button" class="ds-button outline job-picker-cancel">Cancel</button>
                </header>
                <div class="job-picker-body">
                    <p>Choose attachments from the Installation photo gallery. Up to 3 photos per observation.</p>
                    <div class="job-photo-capture">
                        <button type="button" class="ds-button job-picker-camera">
                            <svg class="job-capture-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h4l2-3h4l2 3h4a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z" /><circle cx="12" cy="12.5" r="4" /></svg>
                            Take photo
                        </button>
                        <button type="button" class="ds-button outline job-picker-add">
                            <svg class="job-capture-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" /><circle cx="8" cy="8" r="1.5" /><path d="m3 17 5-5 4 4 4-6 5 7" /></svg>
                            Add from gallery
                        </button>
                    </div>
                    <input type="file" id="coc_psan_picker_input" accept="image/jpeg,image/png,image/webp" multiple hidden>
                    <input type="file" id="coc_psan_picker_camera" accept="image/*" capture="environment" hidden>
                    <div class="installation-photo-drop">
                        <div class="job-picker-grid"></div>
                        <div class="gallery-drop-guidance">
                            <strong>Drag and Drop Installation Photos here</strong>
                            <span>Or use Take photo / Add from gallery · JPG, PNG or WebP · up to 10 MB each</span>
                            <span>Select photo(s) to attach to the required document or observation.</span>
                        </div>
                    </div>
                </div>
                <footer class="job-dialog-footer">
                    <span class="job-picker-count">0 selected</span>
                    <button type="button" class="ds-button job-picker-done">Use selected photos</button>
                </footer>
            </dialog>
        </div>
    <?php } ?>
    <?php if ($actionbtn != '1') { ?>
        <dialog class="coc-photo-viewer" id="coc_photo_viewer" aria-labelledby="coc_photo_viewer_title">
            <header>
                <h2 id="coc_photo_viewer_title"></h2>
                <button type="button" class="coc-photo-viewer-close" aria-label="Close photo">&times;</button>
            </header>
            <img src="" alt="">
        </dialog>
    <?php } ?>
    <?php if ($actionbtn == '1') { ?>
        <dialog class="site-pin-dialog" id="coc_site_pin_dialog" aria-labelledby="coc_site_pin_title">
            <header>
                <h2 id="coc_site_pin_title">Find installation address</h2>
                <button type="button" class="ds-button outline site-pin-cancel">Cancel</button>
            </header>
            <p>Use your current location or move the pin to the property. Check the address, then select Use this address.</p>
            <div class="site-pin-actions">
                <button type="button" class="ds-button outline site-pin-gps">Use my current location</button>
            </div>
            <p class="site-pin-status" role="status" aria-live="polite">Loading map…</p>
            <div class="site-pin-layout">
                <div class="site-pin-map-panel">
                    <div class="site-pin-map" aria-label="Choose installation location"></div>
                    <details class="site-pin-coordinate-details">
                        <summary>Coordinates (optional)</summary>
                        <div class="site-pin-coordinates">
                            <label>Latitude <input type="number" step="any" min="-90" max="90" id="coc_pin_lat" aria-label="Pin latitude"></label>
                            <label>Longitude <input type="number" step="any" min="-180" max="180" id="coc_pin_lng" aria-label="Pin longitude"></label>
                        </div>
                    </details>
                </div>
                <section class="site-address-preview" aria-label="Suggested address">
                    <h3>Review address</h3>
                    <p class="site-address-help">Select a location to find its address.</p>
                    <div class="site-address-fields" hidden>
                        <label>House number <input type="text" data-address="house" aria-label="Suggested house number"></label>
                        <label>Street <input type="text" data-address="street" aria-label="Suggested street"></label>
                        <label>Province <select data-area="province" aria-label="Province"></select><small class="site-pin-area-hint"></small></label>
                        <label>City <select data-area="city" aria-label="City"></select><small class="site-pin-area-hint"></small></label>
                        <label>Suburb <select data-area="suburb" aria-label="Suburb"></select><small class="site-pin-area-hint"></small></label>
                    </div>
                </section>
            </div>
            <p>Only accepted details fill the form. You can still correct them manually and add a complex or unit number afterwards.</p>
            <button type="button" class="ds-button site-pin-confirm" disabled>Use this address</button>
        </dialog>
    <?php } ?>
    <div id="noncompliancemodal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form class="noncomplianceform">
                    <div class="modal-header py-0">
                        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                        <h4 class="modal-title title--primary">Non Compliance</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Installation Type</label>
                                    <?php
                                    echo form_dropdown('installationtype', $installationtype, '', ['id' => 'nc_installationtype', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sub Type</label>
                                    <?php
                                    echo form_dropdown('subtype', [], '', ['id' => 'nc_subtype', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Statement</label>
                                    <?php
                                    echo form_dropdown('statement', [], '', ['id' => 'nc_statement', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Non compliance details</label>
                                    <textarea name="details" rows="6" class="form-control" id="nc_details"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Possible remedial actions</label>
                                    <textarea name="action" rows="6" class="form-control" id="nc_action" disabled></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>SANS/Regulation/Bylaw Reference</label>
                                    <textarea name="reference" rows="6" class="form-control" id="nc_reference"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="form-group">
                                        <div class="imageappend"></div>
                                    </div>

                                    <p>(Image/File Size Smaller than 5mb)</p>
                                    <!-- <div class="ncfileappend"></div> -->
                                </div>

                                <div class="form-group ncloader displaynone">
                                    <div>
                                        <!-- <img src="<?php echo base_url() . 'assets/images/ajax-loader.gif'; ?>" width="100"> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <input type="hidden" name="id" id="nc_id">
                        <input type="hidden" name="user_id" value="<?php echo $userid; ?>">
                        <input type="hidden" value="<?php echo $cocid; ?>" name="coc_id">
                        <button type="button" class="btn btn-success noncompliancesubmit" id="noncomsubmit">Submit</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal" id="closeBtn">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Log COC one-time code (10-11-2026): steps are drawn by otpchoose() / otpentercode(), same as Issue PSAN -->
    <div class="modal fade coc-otp-modal" id="otpmodal" tabindex="-1" role="dialog" aria-labelledby="otpmodalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <header class="coc-otp-head">
                        <h2 id="otpmodalLabel">Verify and log COC</h2>
                        <button type="button" class="coc-otp-close otpclose" aria-label="Close">&times;</button>
                    </header>
                    <div class="coc-otp-body" data-otp-body></div>
                </div>
            </div>
        </div>
    </div>
    <?php /* 17-11-2026: while the COC is being logged (code check, then the server saves the COC, makes the PDFs and
             sends the emails) the whole page is covered so nothing can be clicked or typed. Shown by cocBusy(true). */ ?>
    <style>
        .coc-busy { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(17, 24, 39, .55); cursor: wait; }
        .coc-busy[hidden] { display: none; }
        /* Only the loader on the shade (no box); the OTP popup stays visible underneath */
        .coc-busy-spinner { display: inline-block; width: 52px; height: 52px; border: 5px solid rgba(255, 255, 255, .35); border-top-color: #fff; border-radius: 50%; animation: coc-busy-spin .8s linear infinite; }
        .coc-busy-text { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
        @keyframes coc-busy-spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .coc-busy-spinner { animation-duration: 2.4s; } }
    </style>
    <div class="coc-busy" id="coc_busy" role="alertdialog" aria-modal="true" aria-labelledby="coc_busy_title" aria-describedby="coc_busy_text" aria-busy="true" tabindex="-1" hidden>
        <span class="coc-busy-spinner" aria-hidden="true"></span>
        <?php /* Read by screen readers only */ ?>
        <span class="coc-busy-text" id="coc_busy_title">Logging your COC&hellip;</span>
        <span class="coc-busy-text" id="coc_busy_text">This can take up to a minute. Please don't close or refresh this page.</span>
    </div>
</div>
<?php if ($cocstatus == '10' && !empty($result['allocation_date'])) {

    $allocatedDate = $result['allocation_date'];

    // Add 3 years
    $calculatedExpiry = date('Y-m-d', strtotime($allocatedDate . ' +3 years'));

    // Minimum allowed expiry date
    $minimumDate = date('Y-m-d', strtotime('2026-03-01'));

    // Clamp logic
    if ($calculatedExpiry < $minimumDate) {
        $expirydate = $minimumDate;
    } else {
        $expirydate = $calculatedExpiry;
    }
    $expirydate = date('d/m/Y', strtotime($expirydate));


?>
    <div class="modal fade" id="expirymodal" tabindex="-1" role="dialog" aria-labelledby="expirymodalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h5 class="mb-15">This COC has expired on <?php echo $expirydate; ?></h5>
                            <div class="col-md-12 text-center">
                                <button type="button" class="btn btn-primary savecocbtn" onclick="window.open('https://www.pirb.co.za/#colophon', '_blank')">
                                    Contact the PIRB
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

<script type="text/javascript">
    var actionbtn = '<?php echo $actionbtn; ?>';
    var userid = '<?php echo $userid; ?>';
    var filepath = '<?php echo $filepath; ?>';
    var pdfimg = '<?php echo $pdfimg; ?>';
    var installationcount = '<?php echo count($installation); ?>';
    var specialisationscount = '<?php echo count($specialisations); ?>';
    var ncemailid = '<?php echo $ncemail; ?>';
    var cocstatus = '<?php echo $cocstatus; ?>';
    var coctypeid = '<?php echo $coctypeid; ?>';

    $(function() {
        $('body').addClass('logcocstatementbody');

        //datepicker('.completion_date', ['pastfivedate', 'enddate'],{ format: 'dd/mm/yyyy' });
        datepicker('.completion_date', ['pastfivedate', 'enddate'], {
            'dateformat': 'dd/mm/yyyy'
        });
        citysuburb(['#province', '#city', '#suburb'], ['<?php echo $cityid; ?>', '<?php echo $suburbid; ?>']);
        fileupload([".file1_file", "./assets/uploads/plumber/" + userid + "/log/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff']], ['.file1', '.file1_img', filepath, pdfimg]);
        fileupload([".file2_file", "./assets/uploads/plumber/" + userid + "/log/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif', 'star']], ['file2[]', '.file2append', filepath, pdfimg], 'multiple');
        // fileupload(["#nc_file", "./assets/uploads/plumber/"+userid+"/log/", ['jpg','gif','jpeg','png','pdf','tiff']], ['file[]', '.ncfileappend', filepath, pdfimg], 'multiple');
        fileupload1(['image', ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff', 'tif'], 'multiple', "assets/uploads/plumber/" + userid + "/log/"], ['.imageappend', 'image', ['', '<?php echo $profileimg; ?>']]);

        subtypereportinglist(['#nc_installationtype', '#nc_subtype', '#nc_statement'], ['', ''], noncompliancedata);
        /* 16-11-2026: the shared dropdown loader (custom.js) now starts the statement list on "Select Report Statement"
           and only reacts to a statement change when there is a 4th (findings) dropdown, so picking a statement here
           no longer filled Details / Action / Reference. Fill them whenever a statement is picked. */
        $(document).off('change.ncstatement').on('change.ncstatement', '#nc_statement', function() {
            if ($(this).val()) noncompliancedata();
        });
        // Mobile Contact is a plain number field (like the prototype); the alternative number keeps its mask
        //inputmask('#alternate_no', 1);
        select2('#province, #city, #suburb, #ncnotice, #insurance_agencies');

        var noncompliancelists = $.parseJSON('<?php echo addslashes(json_encode($noncompliance)); ?>');
        if (noncompliancelists.length > 0) {
            $(noncompliancelists).each(function(i, v) {
                var noncompliancedata = {
                    status: 1,
                    result: v
                }
                noncompliance(noncompliancedata);
            })
        }

        installationdefaultimage();
        noncomplianceextras();
        ncreason('<?php echo $ncnoticeid; ?>');
        if (ncemailid == '1') $('#ncemail').data('ncEmailValue', true);
        $.validator.addMethod("startsWithZero", function(value, element) {
            // First digit of the number, so "0821234567" and an older "(082) 123-4567" both pass
            return this.optional(element) || value.replace(/\D/g, '').charAt(0) === '0';
        }, "Phone number must start with 0");


        // $.validator.addMethod("isRequiredFile", function(value, element) {
        //         // Check if Dropzone has files or if the cocimage variable is not empty
        //         return myDropzone.files.length > 0 || "<?php echo $cocimage; ?>" !== '';
        //     }, "Please select the paper coc");
        $.validator.addMethod("isRequiredFile", function(value, element) {
            // Check if Dropzone has files or if the cocimage variable is not empty
            var myDropzone = Dropzone.forElement("#file_dropzone");
            return myDropzone.files.length > 0 || "<?php echo $cocimage; ?>" !== '';
        }, "Please select the paper coc");

        validation(
            '.form', {
                paperimage: {
                    required: true
                },
                completion_date: {
                    required: true
                },
                order_no: {
                    maxlength: 20
                },
                name: {
                    required: true
                },
                street: {
                    required: true
                },
                number: {
                    required: true
                },
                province: {
                    required: true
                },
                city: {
                    required: true
                },
                suburb: {
                    required: true
                },
                contact_no: {
                    required: true,
                    startsWithZero: true
                },
                email: {
                    email: true
                },
                installation_detail: {
                    required: true
                },
                /*file1:{
                    required:   function() {
                        return ($("#coctypeid").val() == "2");
                    }           
                },*/
                'installation[]': {
                    required: function() {
                        return $(".specialisationsbox:checked").length == 0;
                    }
                },
                ncnotice: {
                    required: function() {
                        return ($("#ncnotice").length > 0 && $("#ncnotice").is(":visible"));
                    }
                },
                ncreason: {
                    required: function() {
                        return ($("#ncnotice").length > 0 && $("#ncnotice").is(":visible") && $("#ncnotice").val() == "1");
                    }
                },
                agreement: {
                    required: true
                },
                insurance_agencies: {
                    required: true
                },
                other_ins_agencies: {
                    required: function() {
                        return ($("#insurance_agencies").val() == "other");
                    }
                }

            }, {

                completion_date: {
                    required: "Please select completion date"
                },
                order_no: {
                    maxlength: "Order no should not exceed 25 characters."
                },
                name: {
                    required: "Please fill the owner name"
                },
                street: {
                    required: "Please fill the street"
                },
                number: {
                    required: "Please fill the number"

                },
                province: {
                    required: "Please select the province"
                },
                city: {
                    required: "Please select the city"
                },
                suburb: {
                    required: "Please select the suburb"
                },
                contact_no: {
                    required: "Please fill the contact no",
                    pattern: "Contact number must start with 0"
                },
                email: {
                    email: 'Please fill email with valid email address'
                },
                installation_detail: {
                    required: "Please fill the installation details"
                },
                file1: {
                    required: "Please select the coc"
                },

                file_dropzone: {
                    required: "Please select the paper coc"

                },
                'installation[]': {
                    required: "Please check the installation type",
                    maxlength: "Please check the installation type"
                },
                ncnotice: {
                    required: "Please check the non compliance notice"
                },
                ncreason: {
                    required: "Please fill the reason field"
                },
                file_dropzone: {
                    isRequiredFile: "Please select the paper coc"
                },
                agreement: {
                    required: "Please check the agreement",
                    maxlength: "Please check the agreement"
                },
                insurance_agencies: {
                    required: "Please choose the insurance agencies"
                },
                other_ins_agencies: {
                    required: "Please enter insurance agencies"
                }
            },

            {
                ignore: []
            }
        );

        validation(
            '.noncomplianceform', {
                installationtype: {
                    required: true
                },
                subtype: {
                    required: true
                },
                statement: {
                    required: true
                },
                details: {
                    required: true
                },
                action: {
                    required: true
                },
                reference: {
                    required: true
                }

            }, {
                installationtype: {
                    required: "Please select installation type"
                },
                subtype: {
                    required: "Please select subtype"
                },
                statement: {
                    required: "Please fill the statement"
                },
                details: {
                    required: "Please fill the non compliance details"
                },
                action: {
                    required: "Please fill the possible remedial actions"
                },
                reference: {
                    required: "Please fill the SANS/Regulation/Bylaw Reference"
                }
            }


        );
    })

    $('#datepicker-icon').click(function() {
        $('.completion_date').datepicker('show');
    });
    $('.file2_file').click(function(e) {
        if ($(document).find('.file2append .multipleupload').length >= 10) {
            $(this).val('');
            sweetalertautoclose('Reached maxmium limit.');
            return false;
        }
    })

    function installationdefaultimage() {
        if ($(document).find('.file2append .multipleupload').length) {
            $('.installation_default_image').hide();
        } else {
            $('.installation_default_image').show();
        }
    }

    $(document).on('click', '.savecocbtn', function() {
        $('.savecocbtn').attr("disabled", true);
        if ($('.form').data("validator")) {
            $('.form').data("validator").cancelSubmit = true;
        }
        installation_type();
        $('#submitbtn').attr('value', 'save').click();
    })
    //added by thilip
    function installation_type() {
        var checkbox = $('.installationtypebox');
        var install = [];
        var special = [];
        for (var i = 0; i < checkbox.length; i++) {
            if (checkbox[i].checked) {
                if (checkbox[i].value == '4' || checkbox[i].value == '8') {
                    special.push(checkbox[i].value);
                } else {
                    install.push(checkbox[i].value);
                }
            }
        }
        $('.installation_id').val(install);
        $('.specialisation_id').val(special);
    }
    //end 
    /* ===================== Logging overlay (17-11-2026) =====================
     * cocBusy(true): the page is covered (#coc_busy), keys are blocked and the OTP popup cannot be closed.
     * cocBusy(false): back to normal (wrong code, failed check, form not valid, paper COC upload error, Back button).
     * Kept on window because the paper COC upload code further down also uses it. */
    var cocBusyOn = false;
    function cocBusyLeave(e) { e.preventDefault(); e.returnValue = ''; }
    window.cocBusy = function(on) {
        cocBusyOn = !!on;
        if (!on) otpbusy = false; /* the code can be checked again */
        var $busy = $('#coc_busy');
        if (on && !$busy.parent().is('body')) $busy.appendTo('body'); /* above the OTP popup and its backdrop */
        $busy.prop('hidden', !on);
        $(document).off('keydown.cocbusy');
        window.removeEventListener('beforeunload', cocBusyLeave);
        if (on) {
            $(document).on('keydown.cocbusy', function(e) { e.preventDefault(); e.stopImmediatePropagation(); });
            window.addEventListener('beforeunload', cocBusyLeave);
            $busy.trigger('focus');
        }
    };
    window.cocBusyActive = function() { return cocBusyOn; };
    /* Just before the form really goes to the server: no "leave page?" question for our own submit */
    function cocBusySubmitting() { window.removeEventListener('beforeunload', cocBusyLeave); }

    /* While logging, the OTP popup stays open (no close button, Esc or click outside) */
    $('#otpmodal').on('hide.bs.modal', function(e) {
        if (cocBusyOn) e.preventDefault();
    });
    /* The form was not valid after all: show the fields again */
    $('.form').on('invalid-form.validate', function() {
        if (!cocBusyOn) return;
        cocBusy(false);
        otpbusy = false;
        $('#otpmodal').modal('hide');
    });
    /* Back button after logging: the browser may show this page from its cache, still covered */
    window.addEventListener('pageshow', function(e) {
        if (e.persisted && cocBusyOn) {
            cocBusy(false);
            otpbusy = false;
        }
    });

    /* ===================== Log COC one-time code (10-11-2026, same as Issue PSAN) ===================== */

    var otpbusy = false,
        otpmethod = '',
        otpemailmasked = <?php echo json_encode(isset($otp_email_masked) ? $otp_email_masked : ''); ?>,
        otpmobilemasked = <?php echo json_encode(isset($otp_mobile_masked) ? $otp_mobile_masked : ''); ?>,
        otplockwarning = 'Logging this COC permanently locks the certificate and its attached information. It cannot be edited afterwards. Any new PSAN created with this COC is also issued and locked. Rectification of a previously issued PSAN is recorded separately; its original findings remain unchanged.';

    function otpesc(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    /* Step 1: where to send the one-time code (registered plumber email or mobile; WhatsApp later) */
    function otpchoose() {
        /* The method used last stays selected after "Change delivery method" */
        var first = (otpmethod === 'email' && otpemailmasked) || (otpmethod === 'sms' && otpmobilemasked) ? otpmethod : (otpemailmasked ? 'email' : (otpmobilemasked ? 'sms' : ''));

        function option(value, label, masked) {
            return '<label class="issue-delivery-option' + (masked ? '' : ' is-disabled') + '"><input type="radio" name="issue-delivery" value="' + value + '"' + (value === first ? ' checked' : '') + (masked ? '' : ' disabled') + '><span>' + label + (masked ? ' · ' + otpesc(masked) : ' · not on your profile') + '</span></label>';
        }

        $('#otpmodal [data-otp-body]').html('<div class="issue-lock-warning"><strong>This document will be locked</strong><p>' + otplockwarning + '</p></div>' +
            '<p>Choose where to receive your one-time code using your registered plumber contact details.</p>' +
            '<fieldset class="issue-delivery"><legend>Delivery method</legend>' +
            option('email', 'Email', otpemailmasked) +
            option('sms', 'SMS', otpmobilemasked) +
            '<label class="issue-delivery-option is-disabled"><input type="radio" name="issue-delivery" value="whatsapp" disabled><span>WhatsApp</span><small class="issue-delivery-soon">Coming soon</small></label>' +
            '</fieldset>' +
            (first ? '' : '<p role="alert">No registered email address or mobile number was found on your profile. Update your profile, then try again.</p>') +
            '<p role="alert" data-otp-error></p><button type="button" class="ds-button" data-otp-send' + (first ? '' : ' disabled') + '>Send code</button>');
    }

    /* The code goes only to the chosen method */
    function otpsendcode(resend) {
        if (otpbusy) return;
        if (!resend) otpmethod = $('#otpmodal [name=issue-delivery]:checked').val() || '';
        if (!otpmethod) {
            $('#otpmodal [data-otp-error]').text('Choose where to receive the code.');
            return;
        }

        otpbusy = true;
        $('#otpmodal [data-otp-error]').text('');
        $('#otpmodal [data-otp-send], #otpmodal [data-otp-resend]').prop('disabled', true);

        $.ajax({
            url: '<?php echo base_url() . "plumber/cocstatement/index/sendCode"; ?>',
            type: 'post',
            dataType: 'json',
            data: {
                coc_id: <?php echo json_encode($cocid); ?>,
                method: otpmethod
            }
        }).done(function(res) {
            otpbusy = false;
            if (!res.status) {
                $('#otpmodal [data-otp-send], #otpmodal [data-otp-resend]').prop('disabled', false);
                $('#otpmodal [data-otp-error]').text(res.message || 'The code could not be sent. Try again.');
                return;
            }
            otpentercode(res.sample || '', resend, res.sentto || '');
        }).fail(function() {
            otpbusy = false;
            $('#otpmodal [data-otp-send], #otpmodal [data-otp-resend]').prop('disabled', false);
            $('#otpmodal [data-otp-error]').text('The code could not be sent. Try again.');
        });
    }

    /* Step 2: enter the code */
    function otpentercode(sample, resend, sentto) {
        var to = (otpmethod === 'email' ? 'email ' : 'SMS ') + otpesc(sentto);
        $('#otpmodal [data-otp-body]').html('<p>Verify your code to log COC and lock this document.</p>' +
            '<p role="status">' + (resend ? 'A new code was sent to ' : 'Code sent to ') + to + '.</p>' +
            (/^\d+$/.test(sample) ? '<p class="issue-otp-demo">Test mode: use code <strong>' + otpesc(sample) + '</strong>.</p>' : '') +
            '<label class="issue-otp-code"><span>One-time code</span><input type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="5" pattern="[0-9]{5}" data-otp-code></label><p role="alert" data-otp-error></p>' +
            '<div class="issue-otp-actions"><button type="button" class="ds-button outline" data-otp-change>Change delivery method</button><button type="button" class="ds-button outline" data-otp-resend>Resend code</button><button type="button" class="ds-button" data-otp-verify disabled>Verify &amp; log COC</button></div>');
        $('#otpmodal [data-otp-code]').trigger('focus');
    }

    function otpcodeok() {
        return /^\d{5}$/.test($('#otpmodal [data-otp-code]').val());
    }

    $(document).on('click', '.logcocbtn', function() {
        if ($('.form').valid()) {
            installation_type();
            otpchoose();
            $('#otpmodal').modal('show');
        }
    });

    $(document).on('click', '#otpmodal [data-otp-change]', function() {
        if (!otpbusy) otpchoose();
    });

    $(document).on('click', '#otpmodal [data-otp-send]', function() {
        otpsendcode(false);
    });

    $(document).on('click', '#otpmodal [data-otp-resend]', function() {
        otpsendcode(true);
    });

    $(document).on('input', '#otpmodal [data-otp-code]', function() {
        this.value = this.value.replace(/\D/g, '').substring(0, 5);
        $('#otpmodal [data-otp-verify]').prop('disabled', !otpcodeok());
        $('#otpmodal [data-otp-error]').text('');
    });

    $(document).on('keydown', '#otpmodal [data-otp-code]', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (otpcodeok()) $('#otpmodal [data-otp-verify]').trigger('click');
        }
    });

    /* Checked by ajaxotpverification, then the form is submitted as "log" */
    /* 17-11-2026: the page is covered from this click until the next page loads (cocBusy); it is uncovered again
       only when the COC is not logged after all (wrong code, failed check, invalid form, upload error) */
    $(document).on('click', '#otpmodal [data-otp-verify]', function() {
        if (otpbusy) return;
        otpbusy = true;
        var $verify = $(this).prop('disabled', true);
        cocBusy(true);

        function notLogged(message) {
            otpbusy = false;
            cocBusy(false);
            $('#otpmodal [data-otp-error]').text(message);
            $verify.prop('disabled', !otpcodeok());
            $('#otpmodal [data-otp-code]').trigger('focus');
        }

        $.ajax({
            url: '<?php echo base_url() . 'ajax/index/ajaxotpverification'; ?>',
            type: 'post',
            dataType: 'json',
            data: {
                otp: $('#otpmodal [data-otp-code]').val()
            }
        }).done(function(data) {
            if (data == 0) return notLogged('The code is incorrect. Check it and try again.');
            cocBusySubmitting();
            $('#submitbtn').attr('value', 'log').click();
        }).fail(function() {
            notLogged('The code could not be checked. Check your connection and try again.');
        });
    });

    $('#noncompliancemodal').on('shown.bs.modal', function() {
        $('.imageappend a').removeAttr('href').removeAttr('target');
    });

    $('#noncompliancemodal').on('hidden.bs.modal', function() {
        noncomplianceclear();
        $(".imagemultiple").remove();
        $(".imagecontent").css("display", "block");

    })
    $('#noncompliancemodalbtn').click(function() {
        fileupload1(['image', '', 'multiple', "assets/uploads/plumber/" + userid + "/log/"], ['.imageappend', 'image', ['', '<?php echo $profileimg; ?>']]);
    })
    $('.noncompliancesubmit').click(function() {
        if ($('.noncomplianceform').valid()) {
            var form = $('.noncomplianceform')[0];
            var data = new FormData(form);
            //var data = $('.noncomplianceform').serialize();
            ajax('<?php echo base_url() . "ajax/index/ajaxnoncomplianceaction"; ?>', data, noncompliance, {
                beforesend: function() {
                    $('.ncloader').removeClass('displaynone');
                },
                'contenttype': 1,
                'processdata': 1
            });
            $('.noncomplianceform').find(".error_class_1").remove();
        }
    })

    function noncompliance(data) {
        if (data.status == 1) {
            var result = data.result;

            if (result.file != '' && result.file != null) {
                var filesplit = result.file.split(',');
                var attachmentarray = [];

                $(filesplit).each(function(i, v) {
                    var ext = v.split('.').pop().toLowerCase();
                    if (ext == 'jpg' || ext == 'jpeg' || ext == 'png') {
                        attachmentarray.push('<a data-lightbox="img" href="' + filepath + v + '" class="noncomplianceappendimg"><img src="' + filepath + v + '" ></a>');
                    } else if (ext == 'pdf') {
                        attachmentarray.push('<a href="' + filepath + v + '" target="_blank"  class="noncomplianceappendimg"><img src="<?php echo base_url() . "assets/images/pdf.png" ?> " width="100"></a>');
                    }
                })

                var attachment = attachmentarray.join('');
            } else {
                var attachment = '';
            }

            if (actionbtn == '1') {
                var complianceaction = '<div class="d-flex gap-2">\
                    <button type="button" class="view-btn noncomplianceedit" data-id="' + result.id + '">Edit</button>\
                    <button type="button" class="view-btn noncomplianceremove" data-id="' + result.id + '" style="background: #ef4444;">Delete</button>\
                </div>';
            } else {
                var complianceaction = '';
            }

            $(document).find('.noncomplianceappend[data-id="' + result.id + '"]').remove();

            var appenddata = '<div class="primary--card--top nonComplianceCard mb-3 noncomplianceappend" data-id="' + result.id + '">\
                <div class="card--header">\
                    <h3 class="title--secondary">' + (result.action || 'Non-Compliance') + '</h3>\
                    ' + complianceaction + '\
                </div>\
                <div class="card--body">\
                    <div class="">\
                        <p class="cmd-header">Comments</p>\
                        <p class="cmd-desc">' + (result.details || 'No details provided.') + '</p>\
                    </div>\
                    <div class="nc-attachments d-flex flex-wrap gap-2">' + attachment + '</div>\
                </div>\
            </div>';

            $('#non-compliance-list').append(appenddata);
        }

        $('#noncompliancemodal').modal('hide');
        const lb = lightbox(); /* 20/04/2023 */

        noncomplianceextras();
    }

    $(document).on('click', '.noncomplianceedit', function() {
        ajax('<?php echo base_url() . "ajax/index/ajaxnoncomplianceaction"; ?>', {
            'id': $(this).attr('data-id'),
            'action': 'edit'
        }, noncomplianceedit);
    })

    function noncomplianceedit(data) {
        if (data.status == 1) {
            var result = data.result;

            $('#nc_installationtype').val(result.installationtype);
            $('#nc_statement').val(result.statement);
            $('#nc_details').val(result.details);
            $('#nc_action').val(result.action);
            $('#nc_reference').val(result.reference);
            $('#nc_id').val(result.id);

            subtypereportinglist(['#nc_installationtype', '#nc_subtype', '#nc_statement'], [result.subtype, result.statement], noncompliancedata);

            // fileupload1(['image', '', 'multiple', "assets/uploads/plumber/" + userid + "/log/"], ['.imageappend', 'image', [result.file, filepath]]);

            var fileValue = (result.file != '' && result.file != null) ? result.file : '';
            var fileSource = (fileValue != '') ? filepath : '<?php echo $profileimg; ?>';
            fileupload1(['image', '', 'multiple', "assets/uploads/plumber/" + userid + "/log/"], ['.imageappend', 'image', [fileValue, fileSource]]);


            $('#noncompliancemodal').modal('show');
        }
    }

    $(document).on('click', '.noncomplianceremove', function() {
        ajax('<?php echo base_url() . "ajax/index/ajaxnoncomplianceaction"; ?>', {
            'id': $(this).attr('data-id'),
            'action': 'delete'
        }, noncomplianceremove);
        $(this).closest('.noncomplianceappend').remove();
        noncomplianceextras();
    })

    function noncomplianceremove(data) {}

    function noncomplianceclear() {
        $('#nc_installationtype,#nc_subtype,#nc_statement,#nc_details,#nc_action,#nc_reference,#nc_id').val('');
        $('.ncfileappend .multipleupload').remove();
        $('.noncomplianceform').find("p.error_class_1").remove();
        $('.noncomplianceform').find(".error_class_1").removeClass('error_class_1');
    }

    function noncomplianceextras() {
        if ($(document).find('.noncomplianceappend').length) {
            $('.noncompliancenotfound').hide();
            $('.ncemail_wrapper').show();
        } else {
            $('.noncompliancenotfound').show();
            $('.ncemail_wrapper').hide();
        }
    }

    function noncompliancedata() {
        $('#nc_details, #nc_action, #nc_reference').val('');

        //setTimeout(function(){
        var installationtype = $('#nc_installationtype').val();
        var subtype = $('#nc_subtype').val();
        var statement = $('#nc_statement').val();

        if (installationtype != null && subtype != null && statement != null) {
            ajax('<?php echo base_url() . "ajax/index/ajaxnoncompliancelisting"; ?>', {
                'installationtype': installationtype,
                'subtype': subtype,
                'statement': statement
            }, '', {
                success: function(data) {
                    if (data.status == 1) {
                        var result = data.result;

                        $('#nc_details').val(result.details)
                        $('#nc_action').val(result.action)
                        $('#nc_reference').val(result.reference)
                    }
                }
            });
        }
        //}, 1000);
    }

    $('#ncemail').click(function() {
        if ($('.email').val() == '') {
            $('#ncemail').prop('checked', false);
            $('.ncemail_error').show();
            $('.email').focus();
            return false;
        }

        var previousValue = $(this).data('ncEmailValue');
        if (previousValue) {
            $(this).prop('checked', !previousValue);
            $(this).data('ncEmailValue', !previousValue);
        } else {
            $(this).data('ncEmailValue', true);
            $("#ncemail:not(:checked)").data("ncEmailValue", false);
        }

        if ($(this).is(':checked')) {
            $('#ncnotice').val('2').trigger('change');
        } else {
            $('#ncnotice').val('').trigger('change');
        }
    })

    $(document).on('keyup', '.email', function() {
        $('.ncemail_error').hide();
    })

    function formaddress() {
        return new Promise((resolve, reject) => {
            setTimeout(function() {
                var address = [];

                if ($('[name="address"]').val() != '') address.push($.trim($('[name="address"]').val()));
                if ($('[name="street"]').val() != '') address.push($.trim($('[name="street"]').val()));
                if ($('[name="number"]').val() != '') address.push($.trim($('[name="number"]').val()));
                if ($('#province').val() != '') address.push($.trim($('#province option:selected').text()));
                if ($('#city option').length && $('#city').val() != '') address.push($.trim($('#city option:selected').text()));
                if ($('#suburb option').length && $('#suburb').val() != '') address.push($.trim($('#suburb option:selected').text()));

                if (address.join('') != '') {
                    address.push('South Africa');
                    var result = address.join(', ');
                } else {
                    var result = '';
                }

                console.log(result);
                resolve(result);
            }, 1000);
        });
    }

    $('#ncnotice').change(function() {
        ncreason($(this).val());
    })

    function ncreason(value) {
        $('.ncreason_wrapper').addClass('displaynone');
        $('.ncnote_wrapper').addClass('displaynone');
        $('.logcocbtn').removeAttr('disabled');

        if (value == '1') {
            $('.ncreason_wrapper').removeClass('displaynone');
        }

        if (value == '3') {
            $('.ncnote_wrapper').removeClass('displaynone');
            $('.logcocbtn').attr('disabled', 'disabled');
        }
    }

    function redirectToURL() {

        <?php echo "window.location.href = 'plumber/cocstatement/index';" ?>

    }
    $(document).on('click', '.imagecontent img', function(e) {
        e.preventDefault(); // stop link open
        $(this).closest('.imageappend').find('.image_file').click();
    });
    $(document).ready(function() {
        $('#file-upload-label').click(function() {
            $('#file1_file').click();
        });

        // Optional: If you want to show the selected file name after selection
        $('#file1_file').change(function() {
            var fileName = $(this).val().split('\\').pop(); // Get the file name
            $('#file-upload-label').text('Selected file: ' + fileName);
        });
    });
    $('#closeBtn').click(function() {
        $("#noncompliancemodal").modal("hide");
    });
    $('#noncomsubmit').click(function() {
        if ($('.noncomplianceform').valid()) {
            $("#noncompliancemodal").modal("hide");
        }
    });
    $('.otpclose').click(function() {
        $('#otpmodal').modal('hide');
    });
    document.addEventListener('DOMContentLoaded', function() {

    });
    $("#province").change(function() {
        $("#province-error").hide();
        $("#province").focus();
    });

    $("#city").change(function() {
        $("#city-error").hide();
        $("#city").focus();
    });
    $("#suburb").change(function() {
        $("#suburb-error").hide();
        $("#suburb").focus();
    });
    $("#ncnotice").change(function() {
        $("#ncnotice-error").hide();
        $("#ncnotice").focus();
    });
    //$("#file_dropzone").change(function(){alert('sdsdf');
    $('#file_dropzone').on('change', function() { //alert('sdsdf');

    });
    $(".logcocbtn").on("click", function() {
        if (coctypeid == '2') {
            var myDropzone = Dropzone.forElement("#file_dropzone");
            var count = myDropzone.files.length;
            var papercoc = $('#cocimage').val();
            var type = "<?php echo $coctypeid; ?>";
            var errorMessageContainer = $(".coc-paper-upload .error-message.error_class_1[name='paperimage']");
            myDropzone.on("addedfile", function() {
                errorMessageContainer.text('');
            });
        }
        if (type == 2) {
            if (count === 0 && papercoc == '') {
                var errorMessage = "Paper COC Upload required";
                errorMessageContainer.text(errorMessage);
                errorMessageContainer.siblings('input[name="paperimage"]').focus();
                $('.form').valid();
                return false;
            } else {
                errorMessageContainer.text('');
            }
        } else if (type == 1) {}
    });

    function hideErrorMessage(errorId) {
        var errorElement = document.getElementById(errorId);
        errorElement.style.display = "none";
    }
    $('.completion_date').on('change', function() {
        $(this).removeClass('error_class_1');
        $('#completion_date-error').removeClass('error_class_1').hide();
    });

    $('#insurance_agencies').on('change', function() {
        var ins = $(this).val();

        if ((ins == 'not-applicable') || (ins == '0')) {
            $('input[name="order_no"]').prop('disabled', true).hide();
            $('.order-no-wrapper').hide();
            $('.other-ins-wrapper').remove();
        } else if (ins == 'other') {
            $('.other-ins-wrapper').remove();

            $('.order-no-wrapper').after(
                '<div class="coc-field other-ins-wrapper">' +
                '<span>Other Insurance *</span>' +
                '<input type="text" class="form-control" placeholder="Enter Other Insurance" name="other_ins_agencies" value="<?php echo $other_ins_agencies_name; ?>">' +
                '<input type="hidden" name="other_ins_agencies_id" value="<?php echo $other_ins_agencies_id; ?>">' +
                '</div>'
            );

            $('input[name="order_no"]').prop('disabled', false).show();
            $('.order-no-wrapper').show();
        } else {
            $('input[name="order_no"]').prop('disabled', false).show();
            $('.order-no-wrapper').show();
            $('.other-ins-wrapper').remove();
        }
    }).trigger('change');
</script>

<!-- <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" /> -->
<script>
    var cocdropimages = JSON.parse('<?php echo json_encode($cocdropimages); ?>');
    Dropzone.autoDiscover = false;
    console.log(coctypeid);
    if (coctypeid == '2' && actionbtn == '1') {
        Dropzone.autoDiscover = false;
        $('#file_dropzone').dropzone({
            url: "<?php echo base_url() . "ajax/index/ajaxfileupload1"; ?>",
            paramName: "file",
            uploadMultiple: true,
            parallelUploads: 1,
            maxFiles: 1,
            maxFilesize: 5, // MB
            clickable: '#browsebtn1',
            acceptedFiles: "image/jpeg,image/png,image/jpg,application/pdf",
            thumbnailWidth: "80",
            thumbnailHeight: "80",
            thumbnail: function(file, dataUrl) {
                var ext = file.name.split('.').pop();
                var newimage = file.name;
                var filesrc = '<?php echo $filepath; ?>' + file.name;
                if (file.upload)
                    file.previewElement.querySelector('a').href = "javascript:(0);";
                else
                    file.previewElement.querySelector('a').href = filesrc;

                var previewImg = file.previewElement.querySelector('img');
                if (ext == 'pdf') {

                    newimage = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";

                } else {
                    newimage = dataUrl;
                }
                previewImg.src = newimage;
                previewImg.width = 100;
                previewImg.height = 100;
                $('#preview-template1 .paperimage img').attr('src', newimage);
                $('#preview-template1 .paperimage img').addClass('paper_img');
                if ($('#preview-template1 .paperimage img').hasClass('paper_img')) { //$('[data-dz-thumbnail]').hide();
                    $('.drop_preview_zone').hide();
                } else {
                    $('.drop_preview_zone').show();
                }

            },
            previewsContainer: ".drop_preview_zone",
            // previewTemplate: '  <div class="dummy"><div class="dz-image"><img class="loading-img" src="<?php echo base_url("assets/images/ajax-loader.gif"); ?>"><img data-dz-thumbnail="" alt="" src=""><a class="" href="javascript:undefined;" ></a></div><div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div></div></div>',
            previewTemplate: '<div class="dz-preview dz-image-preview"><div class="dummy"><div class="dz-image">' + '<a data-lightbox="img" href=""><div class="loading-container"><img class="loading-img" src="<?php echo base_url("assets/images/ajax-loader.gif"); ?>" alt="Loading..."></div>' + '<a class="dz-remove" href="javascript:;" data-dz-remove=""><img src="<?php echo base_url("assets/images/img-delete-icon.svg"); ?>" alt="Click me to remove the file."/></a></div>' +
                '<div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div>' +
                '<div class="dz-error-message error_class_1"><span data-dz-errormessage=""></span></div></div></div>',
            autoProcessQueue: false,
            init: function() {
                var myDropzone = this;
                var count = myDropzone.files.length;
                var processing = false;

                $(".form").submit(function(e) {

                    var formAction = $('#submitbtn').val();
                    var curImageFiles = myDropzone.files.length;
                    console.log(formAction);

                    if (curImageFiles > 0) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (formAction == 'save') {
                            myDropzone.processQueue();
                        } else {
                            if ($(".form").valid()) {
                                myDropzone.processQueue();
                            }
                        }
                    } else {
                        $(".form").unbind('submit').submit();
                        $('#submitbtn').click();
                    }
                });

                $.each(dropimages, function(key, value) {
                    var mockFile = {
                        name: value.name,
                        size: 1024,
                        status: Dropzone.QUEUED,
                        existingfile: true
                    }; //accepted: true,

                    myDropzone.displayExistingFile(mockFile, value.url);
                    count = count + 1;
                });
                myDropzone.options.maxFiles = myDropzone.options.maxFiles - count;

                this.on('addedfile', function(file) {
                    if (myDropzone.files.length > 1) {
                        var lastFile = myDropzone.files[myDropzone.files.length - 2];
                        myDropzone.removeFile(lastFile);
                    }
                    var ext = file.name.split('.').pop();
                    var newimage = file.name;
                    var previewImg = file.previewElement.querySelector('img');
                    if (ext == 'pdf' || ext == 'PDF') { //alert(555);

                        newimage = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";
                        $('#preview-template1 .paperimage img').attr('src', newimage);
                        $('#preview-template1 .drop_preview_zone').show();
                        $('#preview-template1 .paperimage img').addClass('paper_img');
                        if ($('#preview-template1 .paperimage img').hasClass('paper_img')) { //$('#preview-template1').hide();
                            $('#preview-template1 .dummy').hide();
                            // $('#preview-template1 .dz-remove').hide();
                        }
                        previewImg.src = newimage;
                        previewImg.width = 50;
                        previewImg.height = 50;
                    }
                });

                this.on("removedfile", function(file) {
                    if (file.existingfile == true) {
                        var imageVal = $('#cocimage').val();
                        var curVal = imageVal.replace(file.name, '');
                        var curVal = curVal.replace(',,', ',');
                        var curVal = curVal.replace(/^,/, '');
                        var curVal = curVal.replace(/,\s*$/, "");


                        $('#cocimage').val(curVal);

                        myDropzone.options.maxFiles = myDropzone.options.maxFiles + 1;
                    }
                });

                this.on("sendingmultiple", function(file, xhr, formData) {
                    var data = $('.form').serializeArray();
                    formData.append('type', 'jpg|gif|jpeg|png|tiff|tif|pdf');
                    formData.append('path', 'assets/uploads/plumber/' + userid + '/log/');
                });
                this.on("maxfilesexceeded", function(file) {
                    //alert("Maximum allowed 1 image/document!");
                    myDropzone.removeFile(file);
                });
                this.on("successmultiple", function(files, response) {
                    if (response) {
                        var retunrVal = jQuery.parseJSON(response);
                        var imageVal = $('#cocimage').val();
                        var images = imageVal;
                        if (imageVal != '')
                            images = imageVal + ',' + retunrVal.success;
                        else
                            images = retunrVal.success;

                        var images = images.replace(',,', ',');
                        var images = images.replace(/^,/, '');
                        var images = images.replace(/,\s*$/, "");
                        var lastimage = images.split(',');
                        let image_value = lastimage[lastimage.length - 1];

                        $('#cocimage').val(image_value);
                    }
                });
                this.on("queuecomplete", function(file, response) {
                    var curFiles = myDropzone.files.length;
                    var formAction = $('#submitbtn').val();
                    if (curFiles > 0) {
                        $(".form").unbind('submit').submit();
                        if (formAction == 'save') {
                            $('#submitbtn').click();
                        } else {
                            if ($(".form").valid())
                                //$('#cocimage').val(images);
                                $('#submitbtn').click();
                        }
                    }
                });
                this.on("error", function(file, errorMessage) {
                    /* 17-11-2026: the paper COC did not upload, so the COC is not logged: uncover the page */
                    if (window.cocBusyActive && window.cocBusyActive()) {
                        window.cocBusy(false);
                        $('#otpmodal').modal('hide');
                    }
                    // Files rejected in the browser never reach the server, so they should not stay on the page
                    if (!file.xhr) {
                        this.removeFile(file);
                        alert(file.size > this.options.maxFilesize * 1024 * 1024 ? "File is too large. Maximum allowed size is 5MB." : "Upload a JPG, PNG or PDF file.");
                    }
                });
            },
        });
    }
    /* Dropzone starts */
    var exist_file = '';
    var removed = '';
    var dropimages = JSON.parse('<?php echo json_encode($dropimages); ?>');

    /* expriry modal popup */
    <?php if ($cocstatus == '10'): ?>

        $(document).ready(function() {
            $("#expirymodal").modal("show");
        });
    <?php endif; ?>
</script>

<?php if ($actionbtn == '1') { ?>
    <script>
        window.cocFlowConfig = {
            cocId: <?php echo json_encode($cocid); ?>,
            cocType: <?php echo json_encode($coctypeid); ?>,
            endpoint: <?php echo json_encode(base_url() . 'plumber/cocstatement/index/'); ?>,
            attached: <?php echo json_encode(array_values($file2)); ?>,
            maxAttached: <?php echo $cocMaxAttached; ?>,
            pdfIcon: <?php echo json_encode(base_url('assets/images/pdf-icon.svg')); ?>,
            filePath: <?php echo json_encode($filepath); ?>,
            editable: true,
            psan: <?php echo $cocPsanGate ? json_encode($cocPsan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null'; ?>,
            /* New PSAN editor: the same risk icons and wording as the PSAN page (psanstatement.php) */
            psanEditor: <?php echo json_encode([
                'plumber'      => $cocPlumberName,
                'registration' => $userdata['registration_no'],
                'logo'         => base_url('assets/images/pitrb-logo.png'),
                'observations' => base_url() . 'plumber/psanstatement/index/observations',
                /* Severity and risk type lists from config (riskseverity, risktype_classification), in config order */
                'severities'   => isset($cocPsan['severities']) ? $cocPsan['severities'] : [],
                'riskTypes'    => isset($cocPsan['riskTypes']) ? $cocPsan['riskTypes'] : [],
                'infoIcon'     => '<svg viewBox="0 0 20 20" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M10 1a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm1 14H9V9h2v6Zm-1-8a1.1 1.1 0 1 1 0-2.2A1.1 1.1 0 0 1 10 7Z"/></svg>',
                'symbols'      => [
                    'all'      => '<rect x="6" y="5" width="20" height="25" rx="2"/><path d="M12 5V2h8v3M11 12h10M11 18h10M11 24h10"/>',
                    'critical' => '<path d="M10 2h12l8 8v12l-8 8H10l-8-8V10z"/><path d="M16 9v9m0 5v1"/>',
                    'high'     => '<path d="M16 3 30 28H2z"/><path d="M16 12v7m0 4v1"/>',
                    'medium'   => '<circle cx="16" cy="16" r="14"/><path d="M16 8v11m0 5v1"/>',
                    'low'      => '<circle cx="16" cy="16" r="14"/><path d="m8 16 5 5 11-12"/>',
                    'safety'   => '<path d="m16 2 12 4-1 11c-1 6-6 10-11 13C11 27 6 23 5 17L4 6z"/><path d="M16 9v10m0 4v1"/>',
                    'system'   => '<path d="M4 5v10h10v12h14V17M1 5h6M1 11h6M25 17h6M25 23h6"/><circle cx="20" cy="8" r="5"/><path d="m18 8 2 2 3-4"/>'
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
        };
    </script>
    <?php /* Log COC page: PSAN question, progress, photo gallery and editor (17-11-2026: moved inline from assets/js/coc-log-flow.js, like the other plumber pages) */ ?>
    <script>
/* Plumber log COC page: PSAN question, completion progress, installation photo gallery and photo editor. */
$(function () {
	var config = window.cocFlowConfig;
	if (!config) return;

	var $form = $('#form');

	function esc(value) {
		return $('<div>').text(value === null || value === undefined ? '' : value).html().replace(/"/g, '&quot;');
	}

	var toastTimer;
	function toast(message) {
		var $toast = $('#coc_flow_toast').text(message).prop('hidden', false);
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { $toast.prop('hidden', true); }, 4000);
	}

	/* ---- PSAN ---- the "Link an existing PSAN?" step and the Existing plumbing conditions section live in the Existing plumbing conditions script below ---- */
	function psanMissing(part) {
		return window.CocPsan ? window.CocPsan.missing(part) : [];
	}

	/* ---- Completion progress ---- */
	function hasValue(selector) {
		return $.trim($(selector).val() || '') !== '';
	}

	function hasPaperCoc() {
		if (config.cocType != '2') return true;
		if (hasValue('#cocimage')) return true;
		var zone = (window.Dropzone && $('#file_dropzone').length) ? Dropzone.forElement('#file_dropzone') : null;
		return !!(zone && zone.files.length);
	}

	/* Each entry is a missing-field check for one section, in page order */
	function missingFields() {
		var items = [];
		var add = function (section, selector, label) { items.push({ section: section, selector: selector, label: label }); };

		$.each(psanMissing('start'), function (i, item) { add(item.section, item.selector, item.label); });

		if (!hasValue('[name="completion_date"]')) add('.coc-certificate-card', '[name="completion_date"]', 'Completion date');
		if (!hasValue('#insurance_agencies')) add('.coc-certificate-card', '#insurance_agencies', 'Insurance');
		if ($('#insurance_agencies').val() === 'other' && !hasValue('[name="other_ins_agencies"]')) add('.coc-certificate-card', '[name="other_ins_agencies"]', 'Other insurance');

		if (!hasValue('[name="name"]')) add('.coc-owner-address', '[name="name"]', 'Owner name');
		if (($('#contact_no').val() || '').replace(/\D/g, '') === '') add('.coc-owner-address', '#contact_no', 'Mobile contact');
		if (!hasValue('[name="number"]')) add('.coc-owner-address', '[name="number"]', 'House number');
		if (!hasValue('[name="street"]')) add('.coc-owner-address', '[name="street"]', 'Street name');
		if (!hasValue('#province')) add('.coc-owner-address', '#province', 'Province');
		if (!hasValue('#city')) add('.coc-owner-address', '#city', 'City');
		if (!hasValue('#suburb')) add('.coc-owner-address', '#suburb', 'Suburb');

		if (!$('.installationtypebox:checked').length) add('.coc-work-card', '.installationtypebox:first', 'Installation type');
		if (!hasValue('[name="installation_detail"]')) add('.coc-work-card', '[name="installation_detail"]', 'Installation details');
		if (!hasPaperCoc()) add('.coc-work-card', '#browsebtn1', 'Signed paper COC');

		if ($('#ncnotice').length) {
			if (!hasValue('#ncnotice')) add('.coc-nc-card', '#ncnotice', 'Non-compliance notice');
			if ($('#ncnotice').val() === '1' && !hasValue('[name="ncreason"]')) add('.coc-nc-card', '[name="ncreason"]', 'Non-compliance reason');
		}

		$.each(psanMissing('section'), function (i, item) { add(item.section, item.selector, item.label); });

		if (!$('input[name="agreement"]:checked').length) add('.coc-declaration', 'input[name="agreement"]:first', 'Declaration');

		return items;
	}

	function refreshProgress() {
		if (!$form.length || !config.editable) return;
		var missing = missingFields();
		var noticeBlocked = $('#ncnotice').val() === '3';

		$('.coc-section-status').each(function () {
			var $card = $(this).closest('.coc-flow-section');
			var pending = $.grep(missing, function (item) { return $card.is(item.section); }).length > 0;
			$(this).text(pending ? 'Incomplete' : 'Complete').toggleClass('is-incomplete', pending);
		});

		$('#coc_log_requirements').text(
			noticeBlocked ? 'You are required by law to notify the owner of all non-compliances before logging.' :
			missing.length ? 'Complete the required fields and declaration (' + missing.length + ' remaining).' :
			'All required details are complete. Ready to log.'
		);
		$('.logcocbtn').prop('disabled', missing.length > 0 || noticeBlocked);
		$('.coc-next-missing').prop('hidden', !missing.length);

		var $highlight = $('.coc-missing-highlight');
		if ($highlight.length && !$.grep(missing, function (item) { return $highlight.is(item.selector) || $highlight.find(item.selector).length; }).length) {
			$highlight.removeClass('coc-missing-highlight');
		}
	}

	$('.coc-next-missing').on('click', function () {
		var item = missingFields()[0];
		if (!item) return;

		var $target = $(item.selector).first();
		var $select2 = $target.next('.select2-container');
		var $focus = $select2.length ? $select2.find('.select2-selection') : $target;
		var $region = $target.closest('label, .coc-field, #checkboxes, .declaration, .coc-paper-upload, #psan-link-start, .coc-psan-question, .coc-psan-observation, .coc-psan-overview');

		$('.coc-missing-highlight').removeClass('coc-missing-highlight');
		($region.length ? $region : $target).addClass('coc-missing-highlight');
		$focus[0].scrollIntoView({ block: 'center' });
		$focus.trigger('focus');
	});

	/* ---- Declaration ---- the plumber's name and number appear only once it is confirmed ---- */
	$('#agreement').on('change', function () {
		var checked = this.checked;
		$('#declaration_name, #declaration_registration').each(function () {
			$(this).text(checked ? $(this).data('value') : '________');
		});
		$('#agreement_clear').prop('disabled', checked);
	});

	$form.on('input change', refreshProgress);
	$(document).ajaxComplete(refreshProgress);
	refreshProgress();

	/* ---- Installation photo gallery ---- */
	var $gallery = $('#job-photos');
	if (!$gallery.length) return;

	var images = [];
	var galleryListeners = [];
	var attached = config.attached.slice();
	var selected = {};
	var expanded = false;

	function post(action, data, extras) {
		return $.ajax($.extend({ url: config.endpoint + action, type: 'post', data: data, dataType: 'json' }, extras || {}));
	}

	function byFile(fileName) {
		return $.grep(images, function (image) { return image.file_name === fileName; })[0];
	}

	function byId(id) {
		return $.grep(images, function (image) { return String(image.id) === String(id); })[0];
	}

	function thumb(image) {
		return image.is_image ? image.url : config.pdfIcon;
	}

	function renderGallery() {
		$gallery.find('.job-photo-count').text(images.length);
		$gallery.find('.job-photo-library').prop('hidden', !expanded);
		$gallery.find('.job-photo-toggle').attr('aria-expanded', String(expanded)).find('.job-photo-toggle-text').text(expanded ? 'Hide gallery' : 'View gallery');

		$gallery.find('.job-photo-grid').html($.map(images, function (image) {
			var isSelected = !!selected[image.id];
			var isAttached = attached.indexOf(image.file_name) !== -1;
			return '<article class="job-photo-tile' + (isSelected ? ' is-selected' : '') + '" data-photo-id="' + esc(image.id) + '">' +
				'<button type="button" class="job-photo-open" aria-pressed="' + isSelected + '" aria-label="Select photo ' + esc(image.name) + '" title="Tap to select photo"><img src="' + esc(thumb(image)) + '" alt="' + esc(image.name) + '"></button>' +
				'<input type="text" class="gallery-photo-name" maxlength="120" value="' + esc(image.name) + '" aria-label="Photo name" title="Rename photo">' +
				(image.is_image ? '<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + esc(image.name) + '">Edit</button>' : '') +
				(isAttached ? '<div class="job-photo-tags"><span>Attached to COC</span></div>' : '') +
				'</article>';
		}).join(''));

		$gallery.find('.installation-photo-drop').toggleClass('has-photos', images.length > 0);
		$.each(galleryListeners, function (i, listener) { listener(images); });

		var count = $.map(selected, function () { return 1; }).length;
		$gallery.find('.job-photo-selected-count').text(count ? count + ' selected' : 'No photos selected');
		$gallery.find('.job-photo-attach, .job-photo-delete').prop('disabled', !count);

		renderAttached();
	}

	function renderAttached() {
		$('#coc_attached_inputs').html($.map(attached, function (fileName) {
			return '<input type="hidden" name="file2[]" class="file2" value="' + esc(fileName) + '">';
		}).join(''));

		$('#coc_attached_photos').html($.map(attached, function (fileName) {
			var image = byFile(fileName);
			if (!image) return '';
			return '<div class="job-coc-photo" data-file="' + esc(fileName) + '">' +
				'<img src="' + esc(thumb(image)) + '" alt="' + esc(image.name) + '">' +
				'<button type="button" class="job-coc-remove" aria-label="Remove ' + esc(image.name) + ' from COC" title="Remove from COC">&times;</button>' +
				(image.is_image ? '<button type="button" class="job-coc-edit" aria-label="Edit ' + esc(image.name) + '">Edit</button>' : '') +
				'</div>';
		}).join(''));

		$('.coc-attached-count').text(attached.length + ' of ' + config.maxAttached + ' photos');
	}

	function setAttached(next) {
		if (next.length > config.maxAttached) {
			toast('Attach up to ' + config.maxAttached + ' photos to a COC.');
			return false;
		}
		attached = next;
		return true;
	}

	function loadGallery() {
		post('galleryList', { coc_id: config.cocId }).done(function (response) {
			if (!response.status) return toast(response.message);
			images = response.images;
			renderGallery();
		}).fail(function () {
			toast('The photo gallery could not be loaded. Refresh the page and try again.');
		});
	}

	/* Phone camera photos are often 3-8 MB, more than many servers accept in one upload (PHP upload_max_filesize).
	   Photos over 1.5 MB are scaled to at most 2400 px on the long side and saved as JPEG before upload;
	   smaller photos, and any photo the browser cannot redraw, are sent as they are. done(blob, name) */
	var PHOTO_SHRINK_FROM = 1.5 * 1024 * 1024;
	var PHOTO_MAX_EDGE = 2400;

	function shrinkPhoto(file, done) {
		var canvas = document.createElement('canvas');
		if (file.size <= PHOTO_SHRINK_FROM || !window.URL || !canvas.toBlob) return done(file, file.name);

		var url = URL.createObjectURL(file);
		var image = new Image();
		image.onload = function () {
			var scale = Math.min(1, PHOTO_MAX_EDGE / Math.max(image.naturalWidth, image.naturalHeight));
			canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
			canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
			var ctx = canvas.getContext('2d');
			ctx.fillStyle = '#fff'; // PNG transparency becomes white in the JPEG
			ctx.fillRect(0, 0, canvas.width, canvas.height);
			ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
			URL.revokeObjectURL(url);
			canvas.toBlob(function (blob) {
				if (!blob || blob.size >= file.size) return done(file, file.name);
				done(blob, (file.name || 'photo').replace(/\.[^.]*$/, '') + '.jpg');
			}, 'image/jpeg', 0.85);
		};
		image.onerror = function () {
			URL.revokeObjectURL(url);
			done(file, file.name);
		};
		image.src = url;
	}

	function uploadFiles(files) {
		var list = Array.prototype.slice.call(files);
		var added = 0;
		var failed = '';

		function done() {
			if (added) {
				expanded = true;
				toast(added + ' photo' + (added === 1 ? '' : 's') + ' added to the Installation photo gallery. Select where to use them.');
			}
			if (failed) toast(failed);
			renderGallery();
			renderPicker();
		}

		(function next() {
			var file = list.shift();
			if (!file) return done();

			/* Some Android cameras give no type; the server checks the real file type */
			if (file.type !== '' && ['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
				failed = 'Use JPG, PNG or WebP photos under 10 MB.';
				return next();
			}

			toast('Uploading ' + (file.name || 'photo') + '...');
			shrinkPhoto(file, function (photo, name) {
				if (photo.size > 10 * 1024 * 1024) {
					failed = 'Use JPG, PNG or WebP photos under 10 MB.';
					return next();
				}

				var data = new FormData();
				data.append('coc_id', config.cocId);
				data.append('photo', photo, name);

				post('galleryUpload', data, { processData: false, contentType: false }).done(function (response) {
					if (response.status) {
						images.push(response.image);
						added++;
					} else {
						failed = response.message;
					}
				}).fail(function () {
					failed = 'A photo could not be uploaded. Check your connection and try again.';
				}).always(next);
			});
		})();
	}

	$gallery.on('click', '.job-photo-camera', function () { $('#job_camera_input').trigger('click'); });
	$gallery.on('click', '.job-photo-add', function () { $('#job_gallery_input').trigger('click'); });

	$('#job_camera_input, #job_gallery_input').on('change', function () {
		uploadFiles(this.files);
		this.value = '';
	});

	$gallery.on('click', '.job-photo-toggle', function () {
		expanded = !expanded;
		renderGallery();
	});

	$gallery.on('click', '.job-photo-open', function () {
		var id = $(this).closest('.job-photo-tile').data('photo-id');
		if (selected[id]) delete selected[id]; else selected[id] = true;
		renderGallery();
	});

	$gallery.on('change', '.gallery-photo-name', function () {
		var $input = $(this);
		var image = byId($input.closest('.job-photo-tile').data('photo-id'));
		var value = $.trim($input.val());

		if (value === '') return $input.val(image.name);

		post('galleryRename', { id: image.id, name: value }).done(function (response) {
			if (!response.status) {
				$input.val(image.name);
				return toast(response.message);
			}
			image.name = response.name;
			renderGallery();
		}).fail(function () {
			$input.val(image.name);
			toast('The photo could not be renamed.');
		});
	});

	$gallery.on('keydown', '.gallery-photo-name', function (e) {
		if (e.key === 'Enter') { e.preventDefault(); this.blur(); }
	});

	$gallery.on('click', '.job-photo-attach', function () {
		var next = attached.slice();
		$.each(selected, function (id) {
			var image = byId(id);
			if (image && next.indexOf(image.file_name) === -1) next.push(image.file_name);
		});
		if (!setAttached(next)) return;
		selected = {};
		renderGallery();
		refreshProgress();
		toast('Selected photos attached to the COC. Save or log the COC to keep this.');
	});

	$gallery.on('click', '.job-photo-delete', function () {
		var ids = $.map(selected, function (value, id) { return id; });
		var inUse = $.grep(ids, function (id) { return attached.indexOf(byId(id).file_name) !== -1; });

		if (inUse.length) return toast('Remove these photos from the COC before deleting them.');
		if (!window.confirm('Delete ' + ids.length + ' photo' + (ids.length === 1 ? '' : 's') + ' from this gallery?')) return;

		post('galleryDelete', { ids: ids }).done(function (response) {
			if (!response.status) return toast(response.message);
			images = $.grep(images, function (image) { return ids.indexOf(String(image.id)) === -1; });
			selected = {};
			renderGallery();
		}).fail(function () {
			toast('The photos could not be deleted.');
		});
	});

	/* Drag and drop onto the whole gallery card */
	var dragDepth = 0;
	function isFileDrag(e) {
		var types = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.types;
		return types && Array.prototype.indexOf.call(types, 'Files') !== -1;
	}
	$gallery.on('dragenter', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		dragDepth++;
		$gallery.addClass('is-photo-drop-active');
	}).on('dragover', function (e) {
		if (isFileDrag(e)) e.preventDefault();
	}).on('dragleave', function (e) {
		if (!isFileDrag(e)) return;
		dragDepth = Math.max(0, dragDepth - 1);
		if (!dragDepth) $gallery.removeClass('is-photo-drop-active');
	}).on('drop', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		dragDepth = 0;
		$gallery.removeClass('is-photo-drop-active');
		uploadFiles(e.originalEvent.dataTransfer.files);
	});

	/* ---- Attached photos in the plumbing work section ---- */
	$('#coc_attached_photos').on('click', '.job-coc-remove', function () {
		var fileName = $(this).closest('.job-coc-photo').data('file');
		attached = $.grep(attached, function (name) { return name !== fileName; });
		renderGallery();
	});

	$('#coc_attached_photos').on('click', '.job-coc-edit', function () {
		var fileName = $(this).closest('.job-coc-photo').data('file');
		openEditor(byFile(fileName), fileName);
	});

	/* ---- Choose from gallery ---- */
	var picker = document.getElementById('coc_photo_picker');
	var picked = {};

	function renderPicker() {
		if (!picker.open) return;
		$(picker).find('.job-picker-grid').html($.map(images, function (image) {
			var isPicked = !!picked[image.file_name];
			return '<button type="button" class="job-picker-photo' + (isPicked ? ' is-selected' : '') + '" data-file="' + esc(image.file_name) + '" aria-pressed="' + isPicked + '">' +
				'<img src="' + esc(thumb(image)) + '" alt="' + esc(image.name) + '"><span>' + esc(image.name) + '</span></button>';
		}).join(''));
		/* With no photos the drop area's guidance (Take photo / Add from gallery / drag and drop) is what shows, as on the PSAN page */
		$(picker).find('.installation-photo-drop').toggleClass('has-photos', images.length > 0);
		var count = $.map(picked, function () { return 1; }).length;
		$(picker).find('.job-picker-count').text(count + ' selected');
	}

	$('.coc-choose-photos').on('click', function () {
		picked = {};
		$.each(attached, function (i, name) { picked[name] = true; });
		picker.showModal();
		renderPicker();
	});

	$(picker).on('click', '.job-picker-photo', function () {
		var fileName = $(this).data('file');
		if (picked[fileName]) {
			delete picked[fileName];
		} else if ($.map(picked, function () { return 1; }).length >= config.maxAttached) {
			return toast('Attach up to ' + config.maxAttached + ' photos to a COC.');
		} else {
			picked[fileName] = true;
		}
		renderPicker();
	});

	/* Take photo / Add from gallery / drop area inside the picker (same as the PSAN page): new photos go to the gallery
	   and show in the picker to be selected */
	$(picker).on('click', '.job-picker-add', function () { $('#coc_picker_input').trigger('click'); });
	$(picker).on('click', '.job-picker-camera', function () { $('#coc_picker_camera').trigger('click'); });
	$('#coc_picker_input, #coc_picker_camera').on('change', function () {
		uploadFiles(this.files);
		this.value = '';
	});
	$(picker).on('dragenter dragover', '.installation-photo-drop', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		e.stopPropagation();
		e.originalEvent.dataTransfer.dropEffect = 'copy';
		$(this).addClass('is-photo-drop-active');
	}).on('dragleave', '.installation-photo-drop', function (e) {
		e.stopPropagation();
		$(this).removeClass('is-photo-drop-active');
	}).on('drop', '.installation-photo-drop', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		e.stopPropagation();
		$(this).removeClass('is-photo-drop-active');
		uploadFiles(e.originalEvent.dataTransfer.files);
	});
	$(picker).on('click', '.job-picker-cancel', function () { picker.close(); });
	$(picker).on('click', '.job-picker-done', function () {
		/* Keep the attached order, then add newly picked photos in gallery order */
		var next = $.grep(attached, function (name) { return picked[name]; });
		$.each(images, function (i, image) {
			if (picked[image.file_name] && next.indexOf(image.file_name) === -1) next.push(image.file_name);
		});
		attached = next;
		picker.close();
		renderGallery();
	});

	/* ---- Photo editor: edits are saved as a new copy, the original stays in the gallery ---- */
	var editor = document.getElementById('coc_photo_editor');
	var canvas = document.getElementById('coc_editor_canvas');
	var ctx = canvas.getContext('2d');
	var $crop = $('#coc_editor_crop');
	var edit = null;

	function snapshot() {
		edit.history = edit.history.slice(0, edit.index + 1);
		edit.history.push(canvas.toDataURL('image/jpeg', 0.92));
		if (edit.history.length > 15) edit.history.shift();
		edit.index = edit.history.length - 1;
		edit.changed = true;
		syncEditor();
	}

	function restore(index) {
		var image = new Image();
		image.onload = function () {
			canvas.width = image.naturalWidth;
			canvas.height = image.naturalHeight;
			ctx.drawImage(image, 0, 0);
			edit.index = index;
			syncEditor();
		};
		image.src = edit.history[index];
	}

	function syncEditor() {
		$(editor).find('[data-tool]').each(function () {
			$(this).attr('aria-pressed', String($(this).data('tool') === edit.tool));
		});
		$(editor).find('.editor-undo').prop('disabled', edit.index <= 0);
		$(editor).find('.editor-redo').prop('disabled', edit.index >= edit.history.length - 1);
		$(editor).find('.editor-apply-crop').prop('hidden', !edit.cropRect);
		$(editor).find('.editor-save').prop('disabled', !edit.changed);
		$(editor).find('.editor-status').text(edit.changed ? 'Unsaved changes' : 'Original photo · no changes yet');
		$crop.prop('hidden', !edit.cropRect);
		if (edit.cropRect) {
			var scale = canvas.getBoundingClientRect().width / canvas.width;
			$crop.css({ left: edit.cropRect.x * scale, top: edit.cropRect.y * scale, width: edit.cropRect.w * scale, height: edit.cropRect.h * scale });
		}
	}

	function openEditor(image, replaceFile, onSaved) {
		var source = new Image();
		source.onload = function () {
			var longest = Math.max(source.naturalWidth, source.naturalHeight);
			var ratio = longest > 2000 ? 2000 / longest : 1;
			canvas.width = Math.round(source.naturalWidth * ratio);
			canvas.height = Math.round(source.naturalHeight * ratio);
			ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
			edit = { image: image, replaceFile: replaceFile || '', onSaved: onSaved || null, tool: 'draw', history: [], index: -1, changed: false, cropRect: null };
			$(editor).find('.job-dialog-header p').text(image.isPaper ? 'The edited copy replaces this paper COC when you save or log the COC.' : 'Save an edited copy. The original and attached photos stay unchanged.');
			$(editor).find('.editor-save').text(image.isPaper ? 'Use edited copy' : 'Save as new photo');
			edit.history.push(canvas.toDataURL('image/jpeg', 0.92));
			edit.index = 0;
			editor.showModal();
			syncEditor();
		};
		source.onerror = function () {
			toast('This photo could not be opened.');
		};
		source.src = image.url;
	}

	$gallery.on('click', '.gallery-photo-edit', function () {
		openEditor(byId($(this).closest('.job-photo-tile').data('photo-id')));
	});

	function canvasPoint(e) {
		var rect = canvas.getBoundingClientRect();
		return {
			x: Math.max(0, Math.min(canvas.width, (e.clientX - rect.left) * canvas.width / rect.width)),
			y: Math.max(0, Math.min(canvas.height, (e.clientY - rect.top) * canvas.height / rect.height))
		};
	}

	var pointerStart = null;

	canvas.addEventListener('pointerdown', function (e) {
		if (!edit) return;
		e.preventDefault();
		canvas.setPointerCapture(e.pointerId);
		pointerStart = canvasPoint(e);
		if (edit.tool === 'draw') {
			ctx.strokeStyle = $('#coc_editor_colour').val();
			ctx.lineWidth = Number($('#coc_editor_size').val()) * (canvas.width / canvas.getBoundingClientRect().width);
			ctx.lineCap = 'round';
			ctx.lineJoin = 'round';
			ctx.beginPath();
			ctx.moveTo(pointerStart.x, pointerStart.y);
		} else {
			edit.cropRect = null;
			syncEditor();
		}
	});

	canvas.addEventListener('pointermove', function (e) {
		if (!pointerStart) return;
		var point = canvasPoint(e);
		if (edit.tool === 'draw') {
			ctx.lineTo(point.x, point.y);
			ctx.stroke();
		} else {
			edit.cropRect = {
				x: Math.min(pointerStart.x, point.x),
				y: Math.min(pointerStart.y, point.y),
				w: Math.abs(point.x - pointerStart.x),
				h: Math.abs(point.y - pointerStart.y)
			};
			syncEditor();
		}
	});

	function endPointer() {
		if (!pointerStart) return;
		pointerStart = null;
		if (edit.tool === 'draw') {
			snapshot();
		} else if (edit.cropRect && (edit.cropRect.w < 10 || edit.cropRect.h < 10)) {
			edit.cropRect = null;
			syncEditor();
		}
	}
	canvas.addEventListener('pointerup', endPointer);
	canvas.addEventListener('pointercancel', endPointer);

	$(editor).on('click', '[data-tool]', function () {
		edit.tool = $(this).data('tool');
		edit.cropRect = null;
		syncEditor();
	});

	$(editor).on('click', '.editor-apply-crop', function () {
		var rect = edit.cropRect;
		var copy = document.createElement('canvas');
		copy.width = Math.round(rect.w);
		copy.height = Math.round(rect.h);
		copy.getContext('2d').drawImage(canvas, rect.x, rect.y, rect.w, rect.h, 0, 0, copy.width, copy.height);
		canvas.width = copy.width;
		canvas.height = copy.height;
		ctx.drawImage(copy, 0, 0);
		edit.cropRect = null;
		edit.tool = 'draw';
		snapshot();
	});

	$(editor).on('click', '.editor-rotate', function () {
		var copy = document.createElement('canvas');
		copy.width = canvas.height;
		copy.height = canvas.width;
		var copyCtx = copy.getContext('2d');
		copyCtx.translate(copy.width, 0);
		copyCtx.rotate(Math.PI / 2);
		copyCtx.drawImage(canvas, 0, 0);
		canvas.width = copy.width;
		canvas.height = copy.height;
		ctx.drawImage(copy, 0, 0);
		edit.cropRect = null;
		snapshot();
	});

	$(editor).on('click', '.editor-undo', function () {
		if (edit.index > 0) { edit.cropRect = null; restore(edit.index - 1); }
	});
	$(editor).on('click', '.editor-redo', function () {
		if (edit.index < edit.history.length - 1) { edit.cropRect = null; restore(edit.index + 1); }
	});
	$(editor).on('click', '.editor-cancel', function () { editor.close(); });

	$(editor).on('click', '.editor-save', function () {
		var $save = $(this).prop('disabled', true);

		canvas.toBlob(function (blob) {
			if (edit.image.isPaper) {
				var baseName = edit.image.name.replace(/\.[^.]+$/, '').replace(/-edited$/, '');
				paperZone.addFile(new File([blob], baseName + '-edited.jpg', { type: 'image/jpeg' }));
				editor.close();
				return toast('Edited paper COC ready. Save or log the COC to keep it.');
			}

			var data = new FormData();
			data.append('id', edit.image.id);
			data.append('photo', blob, 'edited.jpg');

			post('galleryCopy', data, { processData: false, contentType: false }).done(function (response) {
				if (!response.status) {
					$save.prop('disabled', false);
					return toast(response.message);
				}
				images.push(response.image);
				if (edit.replaceFile) {
					attached = $.map(attached, function (name) { return name === edit.replaceFile ? response.image.file_name : name; });
				}
				if (edit.onSaved) edit.onSaved(response.image);
				expanded = true;
				editor.close();
				renderGallery();
				toast('Edited copy added to the Installation photo gallery.');
			}).fail(function () {
				$save.prop('disabled', false);
				toast('The edited photo could not be saved.');
			});
		}, 'image/jpeg', 0.9);
	});

	/* ---- Signed paper COC ---- the file still uploads through Dropzone when the form is saved ---- */
	var $paperSlot = $('#paper-document');
	var paperZone = ($paperSlot.length && window.Dropzone) ? Dropzone.forElement('#file_dropzone') : null;

	function currentPaper() {
		var queued = paperZone.files[paperZone.files.length - 1];
		if (queued) {
			if (!queued.localUrl) queued.localUrl = URL.createObjectURL(queued);
			return { name: queued.name, url: queued.localUrl, isImage: /^image\/(jpeg|jpg|png)$/.test(queued.type), isPaper: true };
		}
		var saved = $.trim($('#cocimage').val()).split(',').pop();
		if (!saved) return null;
		return { name: saved, url: config.filePath + saved, isImage: /\.(jpe?g|png|gif|webp)$/i.test(saved), isPaper: true };
	}

	function renderPaper() {
		var paper = currentPaper();
		$('#browsebtn1').prop('hidden', !!paper);
		$('#coc_paper_tile').prop('hidden', !paper).html(paper ?
			'<img src="' + esc(paper.isImage ? paper.url : config.pdfIcon) + '" alt="' + esc(paper.name) + '">' +
			'<button type="button" class="job-coc-remove coc-paper-remove" aria-label="Remove paper COC" title="Remove paper COC">&times;</button>' +
			'<button type="button" class="job-coc-edit coc-paper-open" aria-label="' + (paper.isImage ? 'Edit ' : 'View ') + esc(paper.name) + '">' + (paper.isImage ? 'Edit' : 'View') + '</button>' : '');
		$('#coc_paper_help').text(!paper ? '0/1 attachment · Add the signed paper COC' : (paper.isImage ? '1/1 photo · Tap Edit to draw, crop or rotate' : '1/1 attachment · Tap View to open'));
		$paperSlot.closest('.coc-paper-upload').find('.error-message').text('');
		refreshProgress();
	}

	if (paperZone) {
		paperZone.on('addedfile', renderPaper);
		paperZone.on('removedfile', renderPaper);
		renderPaper();

		$paperSlot.on('click', '.coc-paper-remove', function () {
			$('#cocimage').val('');
			paperZone.removeAllFiles(true);
			renderPaper();
		});

		$paperSlot.on('click', '.coc-paper-open', function () {
			var paper = currentPaper();
			if (paper.isImage) openEditor(paper); else window.open(paper.url, '_blank', 'noopener');
		});
	}

	/* ---- Find installation address ---- the pin posts with the form, so it saves with the COC ---- */
	var pinDialog = document.getElementById('coc_site_pin_dialog');
	var $pinCard = $('#coc_site_pin');
	var leaflet = null;
	var pinMap = null;
	var pinMarker = null;
	var pinChosen = null;
	var pinRequest = null;
	var pinTimer = null;
	var pinAlternatives = {};

	function validPin(pin) {
		return !!pin && isFinite(pin.lat) && isFinite(pin.lng) && pin.lat !== null && pin.lng !== null && Math.abs(pin.lat) <= 90 && Math.abs(pin.lng) <= 180;
	}

	/* The map is limited to South Africa (the area dropdowns only hold South African places).
	   The box also covers Lesotho and Eswatini; the address lookup's country code rules those out. */
	var saBounds = [[-35.0, 16.3], [-22.0, 33.0]];
	var saOutside = 'This location is outside South Africa. Choose a point in South Africa.';

	function inSouthAfrica(pin) {
		return validPin(pin) && pin.lat >= saBounds[0][0] && pin.lat <= saBounds[1][0] && pin.lng >= saBounds[0][1] && pin.lng <= saBounds[1][1];
	}

	function savedPin() {
		var pin = { lat: parseFloat($('#coc_latitude').val()), lng: parseFloat($('#coc_longitude').val()) };
		return validPin(pin) ? pin : null;
	}

	function storePin(pin) {
		$('#coc_latitude').val(pin ? pin.lat.toFixed(7) : '');
		$('#coc_longitude').val(pin ? pin.lng.toFixed(7) : '');
	}

	function renderPinCard(pin, message) {
		var bounds = pin ? [pin.lng - 0.003, pin.lat - 0.002, pin.lng + 0.003, pin.lat + 0.002].join(',') : '';
		$pinCard.find('.site-pin-info').text(message || (pin ? 'Location pinned · ' + pin.lat.toFixed(6) + ', ' + pin.lng.toFixed(6) : 'Enter the address above manually, or use a pin to find and fill it in.'));
		$pinCard.find('.site-pin-open').text(pin ? 'Adjust pin' : 'Find address using pin');
		$pinCard.find('.site-pin-remove').prop('hidden', !pin);
		$pinCard.find('.site-pin-directions').prop('hidden', !pin).attr('href', pin ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(pin.lat + ',' + pin.lng) : null);
		$pinCard.find('.site-pin-frame').prop('hidden', !pin).attr('src', pin ? 'https://www.openstreetmap.org/export/embed.html?bbox=' + encodeURIComponent(bounds) + '&layer=mapnik&marker=' + encodeURIComponent(pin.lat + ',' + pin.lng) : null);
	}

	function loadLeaflet() {
		if (window.L) return Promise.resolve(window.L);
		if (!leaflet) {
			leaflet = new Promise(function (resolve, reject) {
				var css = document.createElement('link');
				css.rel = 'stylesheet';
				css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
				document.head.appendChild(css);
				var script = document.createElement('script');
				script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
				script.onload = function () { resolve(window.L); };
				script.onerror = function () {
					leaflet = null;
					reject(new Error('Map unavailable. Check your connection and try again.'));
				};
				document.head.appendChild(script);
			});
		}
		return leaflet;
	}

	function pinStatus(message) {
		$(pinDialog).find('.site-pin-status').text(message);
	}

	/* House and street are text; province, city and suburb are ids from the area tables (the same values as the form's dropdowns) */
	function suggestedAddress() {
		var address = {};
		$(pinDialog).find('[data-address]').each(function () { address[$(this).data('address')] = $.trim($(this).val()); });
		$(pinDialog).find('[data-area]').each(function () { address[$(this).data('area')] = $(this).val() || ''; });
		return address;
	}

	function syncPinConfirm() {
		var address = suggestedAddress();
		$(pinDialog).find('.site-pin-confirm').prop('disabled', !validPin(pinChosen) || $(pinDialog).find('.site-address-fields').prop('hidden') || !address.street || !address.province || !address.city || !address.suburb);
	}

	var pinNames = {};
	var pinAreaVersion = 0;
	var areaPlaceholders = { province: 'Select Province', city: 'Select your City', suburb: 'Select your Suburb' };

	function pinArea(kind) {
		return $(pinDialog).find('[data-area="' + kind + '"]');
	}

	/* Fills one popup dropdown and picks the map's name when it is in the list; otherwise says so under the dropdown */
	function fillPinArea(kind, items) {
		var $select = pinArea(kind).empty().append(new Option(areaPlaceholders[kind], ''));
		$.each(items, function (i, item) { $select.append(new Option(item.name, item.id)); });
		var match = items.length ? findPlace($select, pinNames[kind] || []) : '';
		$select.val(match);
		var mapName = $.grep(pinNames[kind] || [], function (name) { return !!name; })[0];
		$select.closest('label').find('.site-pin-area-hint').text(mapName && !match ? 'Map: "' + mapName + '" is not in the list. Select from the list.' : '');
		return match;
	}

	/* Loads the cities of the chosen province (or suburbs of the chosen city) into the popup, then the level below */
	function loadPinArea(kind) {
		var version = ++pinAreaVersion;
		var data = { provinceid: pinArea('province').val() };
		if (kind === 'suburb') data.cityid = pinArea('city').val();

		fillPinArea(kind, []);
		if (kind === 'city') fillPinArea('suburb', []);
		syncPinConfirm();
		if (!data.provinceid || (kind === 'suburb' && !data.cityid)) return;

		$.ajax({
			url: baseurl() + 'ajax/index/' + (kind === 'city' ? 'ajaxcity' : 'ajaxsuburb'),
			type: 'post',
			data: data,
			dataType: 'json',
			global: false
		}).done(function (response) {
			if (!pinDialog.open || version !== pinAreaVersion) return;
			var match = fillPinArea(kind, response && response.status == '1' ? response.result : []);
			if (kind === 'city' && match) loadPinArea('suburb'); else syncPinConfirm();
		});
	}

	function showSuggestion(address, alternatives) {
		alternatives = alternatives || {};
		$(pinDialog).find('[data-address]').each(function () { $(this).val(address[$(this).data('address')] || ''); });
		pinNames = {
			province: [address.province],
			city: [address.city].concat(alternatives.city || []),
			suburb: [address.suburb].concat(alternatives.suburb || [])
		};
		fillPinArea('province', $.map($('#province option').toArray(), function (option) {
			return option.value !== '' ? { id: option.value, name: $.trim($(option).text()) } : null;
		}));
		loadPinArea('city');
		$(pinDialog).find('.site-address-fields').prop('hidden', false);
		$(pinDialog).find('.site-address-help').text('Check these details. Select the province, city and suburb from the lists before accepting.');
		syncPinConfirm();
	}

	function clearSuggestion(message) {
		$(pinDialog).find('.site-address-fields').prop('hidden', true);
		$(pinDialog).find('.site-address-help').text(message);
		syncPinConfirm();
	}

	function cancelPinLookup() {
		clearTimeout(pinTimer);
		if (pinRequest) pinRequest.abort();
		pinRequest = null;
	}

	function lookupPin(pin) {
		pinRequest = $.ajax({
			url: 'https://nominatim.openstreetmap.org/reverse',
			data: { format: 'json', addressdetails: 1, zoom: 18, lat: pin.lat, lon: pin.lng, 'accept-language': 'en' },
			dataType: 'json',
			global: false
		}).done(function (response) {
			var a = response && response.address;
			if (!a) return lookupFailed();
			/* Inside the map box but not South Africa (Lesotho, Eswatini, a neighbouring border strip) */
			if (a.country_code && a.country_code !== 'za') {
				pinAlternatives = {};
				clearSuggestion(saOutside);
				return pinStatus(saOutside);
			}
			pinAlternatives = {
				city: [a.city_district, a.town, a.city, a.village, a.municipality, a.county],
				suburb: [a.suburb, a.quarter, a.neighbourhood, a.city_district, a.residential]
			};
			showSuggestion({
				house: a.house_number || '',
				street: a.road || a.pedestrian || a.residential || '',
				suburb: a.suburb || a.quarter || a.neighbourhood || '',
				city: a.city || a.town || a.village || a.municipality || '',
				province: (a.state || a.province || '').replace(/ Province$/i, '')
			}, pinAlternatives);
			pinStatus('Address found. Review and correct the suggested details, then use this address.');
		}).fail(function (xhr, status) {
			if (status !== 'abort') lookupFailed();
		});
	}

	function lookupFailed() {
		pinAlternatives = {};
		showSuggestion({});
		pinStatus('Could not find a full address for this pin. Enter the details below, or cancel and enter them in the main form.');
	}

	function choosePin(lat, lng, address) {
		var pin = { lat: lat, lng: lng };
		if (!validPin(pin)) return;
		if (!inSouthAfrica(pin)) {
			/* Keep the previous pin: the marker and coordinates go back to it */
			var back = inSouthAfrica(pinChosen) ? pinChosen : null;
			if (pinMarker && back) pinMarker.setLatLng([back.lat, back.lng]);
			$('#coc_pin_lat').val(back ? back.lat.toFixed(6) : '');
			$('#coc_pin_lng').val(back ? back.lng.toFixed(6) : '');
			return pinStatus(saOutside);
		}
		pinChosen = pin;
		$('#coc_pin_lat').val(lat.toFixed(6));
		$('#coc_pin_lng').val(lng.toFixed(6));
		cancelPinLookup();
		if (pinMap) {
			if (!pinMarker) {
				pinMarker = L.marker([lat, lng], { draggable: true }).addTo(pinMap);
				pinMarker.on('dragend', function () {
					var point = pinMarker.getLatLng();
					choosePin(point.lat, point.lng);
				});
			} else {
				pinMarker.setLatLng([lat, lng]);
			}
		}
		if (address) {
			showSuggestion(address);
			pinStatus('Review the suggested address before accepting.');
			return;
		}
		clearSuggestion('Finding the address for this pin…');
		pinStatus('Finding address…');
		/* The public address service allows one request a second */
		pinTimer = setTimeout(function () { lookupPin(pin); }, 1100);
	}

	/* Finds a dropdown option by name. Address services and our lists often name a place differently */
	function cleanPlace(name) {
		return String(name || '').toLowerCase()
			.replace(/\b(city of|metropolitan municipality|local municipality|district municipality|municipality|metropolitan|metro|province)\b/g, ' ')
			.replace(/[^a-z0-9]+/g, ' ')
			.trim();
	}

	function findPlace(selector, names) {
		var options = $.map($(selector).find('option').toArray(), function (option) {
			return option.value !== '' ? { value: option.value, name: cleanPlace($(option).text()) } : null;
		});
		var wanted = $.grep($.map(names, cleanPlace), function (name) { return name !== ''; });
		var match = '';

		$.each(wanted, function (i, name) {
			var exact = $.grep(options, function (option) { return option.name === name; });
			if (exact.length) { match = exact[0].value; return false; }
		});
		if (match) return match;

		$.each(wanted, function (i, name) {
			var partial = $.grep(options, function (option) {
				return name.length >= 4 && option.name.length >= 4 && (option.name.indexOf(name) !== -1 || name.indexOf(option.name) !== -1);
			});
			if (partial.length === 1) { match = partial[0].value; return false; }
		});
		return match;
	}

	function afterPlacesLoad(callback) {
		if ($.active === 0) callback(); else $(document).one('ajaxStop', callback);
	}

	function selectPlace(selector, value) {
		$(selector).val(value).trigger('change');
	}

	function reportFilled(missing) {
		var message = missing.length ?
			'Address filled. Select the ' + missing.join(' and ') + ' from the list above. Save or log the COC to keep the pin.' :
			'Address filled. Check the details and add any complex or unit number. Save or log the COC to keep the pin.';
		renderPinCard(savedPin(), message);
		toast(message);
		refreshProgress();
	}

	if (pinDialog) {
		renderPinCard(savedPin());

		$pinCard.on('click', '.site-pin-remove', function () {
			storePin(null);
			renderPinCard(null);
			toast('Pin removed. Save or log the COC to keep this change.');
		});

		$pinCard.on('click', '.site-pin-open', function () {
			pinChosen = savedPin();
			pinAlternatives = {};
			$('#coc_pin_lat, #coc_pin_lng').val('');
			clearSuggestion('Select a location to find its address.');
			pinStatus('Loading map…');
			pinDialog.showModal();

			loadLeaflet().then(function () {
				if (!pinDialog.open) return;
				var start = inSouthAfrica(pinChosen);
				pinMap = L.map($(pinDialog).find('.site-pin-map')[0], {
					maxBounds: L.latLngBounds(saBounds).pad(0.05),
					maxBoundsViscosity: 1.0,
					minZoom: 5
				}).setView(start ? [pinChosen.lat, pinChosen.lng] : [-28.5, 24.7], start ? 18 : 5);
				L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
					maxZoom: 19,
					bounds: L.latLngBounds(saBounds).pad(0.05),
					attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
				}).addTo(pinMap);
				pinMap.on('click', function (e) { choosePin(e.latlng.lat, e.latlng.lng); });
				if (pinChosen) choosePin(pinChosen.lat, pinChosen.lng); else pinStatus('Use your current location or tap the map.');
				pinMap.invalidateSize();
			}).catch(function (error) {
				if (pinDialog.open) pinStatus(error.message + ' You can still use current location or enter coordinates.');
			});
		});

		$(pinDialog).on('input', '[data-address]', syncPinConfirm);

		$(pinDialog).on('change', '[data-area]', function () {
			var kind = $(this).data('area');
			$(this).closest('label').find('.site-pin-area-hint').text('');
			if (kind === 'province') loadPinArea('city');
			else if (kind === 'city') loadPinArea('suburb');
			else syncPinConfirm();
		});

		$(pinDialog).on('input', '#coc_pin_lat, #coc_pin_lng', function () {
			var lat = document.getElementById('coc_pin_lat');
			var lng = document.getElementById('coc_pin_lng');
			var typed = { lat: Number(lat.value), lng: Number(lng.value) };
			/* Checked here, not in choosePin, so a half-typed number is not reset while typing */
			if (lat.value !== '' && lng.value !== '' && lat.validity.valid && lng.validity.valid && inSouthAfrica(typed)) {
				choosePin(typed.lat, typed.lng);
				if (pinMap) pinMap.setView([pinChosen.lat, pinChosen.lng], 18);
			} else {
				var outside = lat.value !== '' && lng.value !== '' && validPin(typed);
				pinChosen = null;
				cancelPinLookup();
				clearSuggestion(outside ? saOutside : 'Select a location to find its address.');
				if (outside) pinStatus(saOutside);
			}
		});

		$(pinDialog).on('click', '.site-pin-gps', function () {
			if (!navigator.geolocation) return pinStatus('Location is unavailable. Choose a point on the map.');
			pinStatus('Finding your current location…');
			navigator.geolocation.getCurrentPosition(function (position) {
				if (!pinDialog.open) return;
				if (!inSouthAfrica({ lat: position.coords.latitude, lng: position.coords.longitude })) {
					return pinStatus('Your current location is outside South Africa. Choose a point in South Africa on the map.');
				}
				choosePin(position.coords.latitude, position.coords.longitude);
				if (pinMap) pinMap.setView([pinChosen.lat, pinChosen.lng], 18);
			}, function () {
				if (pinDialog.open) pinStatus('Could not get your location. Allow location access or choose a point on the map instead.');
			}, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
		});

		$(pinDialog).on('click', '.site-pin-cancel', function () { pinDialog.close(); });

		$(pinDialog).on('click', '.site-pin-confirm', function () {
			var address = suggestedAddress();
			storePin(pinChosen);
			pinDialog.close();
			/* The popup dropdowns hold area ids, so the form gets the exact rows the plumber chose */
			if (address.house) $('[name="number"]').val(address.house).trigger('change');
			if (address.street) $('[name="street"]').val(address.street).trigger('change');
			selectAreas({ province: address.province, city: address.city, suburb: address.suburb }, function () { reportFilled([]); });
		});

		pinDialog.addEventListener('close', function () {
			cancelPinLookup();
			if (pinMap) pinMap.remove();
			pinMap = null;
			pinMarker = null;
			$pinCard.find('.site-pin-open').trigger('focus');
		});
	}

	/* Province, then city, then suburb: each list loads after the one above it is chosen */
	function selectAreas(ids, done) {
		if (!ids.province) return done && done();
		selectPlace('#province', ids.province);
		afterPlacesLoad(function () {
			if (ids.city) selectPlace('#city', ids.city);
			afterPlacesLoad(function () {
				if (ids.suburb) selectPlace('#suburb', ids.suburb);
				if (done) done();
			});
		});
	}

	/* Used by the Existing plumbing conditions script below */
	window.cocFlowApi = {
		toast: toast,
		refreshProgress: refreshProgress,
		loadGallery: loadGallery,
		selectAreas: selectAreas,
		setPin: function (pin) { storePin(pin); renderPinCard(pin); },
		galleryImages: function () { return images; },
		onGallery: function (listener) { galleryListeners.push(listener); },
		editPhoto: function (image, onSaved) { openEditor(image, '', onSaved); },
		/* Take photo / Add from gallery / drop inside the observation photo picker: uploads go to the Installation photo gallery */
		uploadPhotos: function (files) { uploadFiles(files); },
		isFileDrag: isFileDrag,
		lockPin: function (locked) { $pinCard.find('.site-pin-actions button').prop('hidden', locked); if (!locked) renderPinCard(savedPin()); }
	};

	loadGallery();
	renderGallery();
});
    </script>
    <?php /* Existing plumbing conditions / new PSAN created with the COC (17-11-2026: moved inline from assets/js/coc-psan.js, like the other plumber pages) */ ?>
    <script>
/* New PSAN created with a COC (Log COC page, Existing plumbing conditions), 06-11-2026.
 * Same markup, wording and rules as the PSAN page editor (assets/js/psan-statement.js), so the page styles under
 * .psan-app apply unchanged. Differences: the owner, address and Installation photo gallery are the COC's own, the draft
 * is posted with the COC form (psan_new_draft) and the PSAN is issued when the COC is logged (Cocpsan_Model). */
(function () {
	/* Severity and risk type lists come from the page (cocFlowConfig.psanEditor.severities / riskTypes), which reads
	 * config riskseverity and risktype_classification, the lists the admin uses on PSAN Listing. Nothing is hard-coded. */
	function riskLists(cfg) {
		var lists = { severities: [], labels: {}, attention: {}, types: [], typeLabels: {} };
		$.each((cfg && cfg.severities) || [], function (i, s) { lists.severities.push(s.slug); lists.labels[s.slug] = s.name; lists.attention[s.slug] = s.attention; });
		$.each((cfg && cfg.riskTypes) || [], function (i, t) { lists.types.push(t.slug); lists.typeLabels[t.slug] = t.name; });
		return lists;
	}
	var MAX_PHOTOS = 3;
	var TRASH_SMALL = '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';
	var TRASH_LARGE = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';

	function esc(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}
	function plural(count, word) { return count + ' ' + word + (count === 1 ? '' : 's'); }
	function makeId(prefix) { return prefix + '-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8); }

	/* opts: host (jQuery), draft, cfg (cocFlowConfig.psanEditor), types (installation types), api (cocFlowApi), onChange */
	function create(opts) {
		var cfg = opts.cfg, api = opts.api, $host = opts.host;
		var R = riskLists(cfg), SEVERITIES = R.severities, RISK_LABELS = R.labels, ATTENTION = R.attention, RISK_TYPES = R.types, TYPE_LABELS = R.typeLabels;
		function hasSeverity(o) { return SEVERITIES.indexOf(o.risk) >= 0; }
		function typeLabel(t) { return TYPE_LABELS[t] || ''; }
		var S = $.extend({ reviewDate: '', comments: '', overview: '', overviewRevision: '', overviewAcknowledgedRevision: '', overviewEdited: false, overviewAcknowledged: false, observations: [] }, opts.draft || {});
		S.observations = (S.observations || []).map(function (o) { o.images = (o.images || []).map(String); return o; });

		var $batch = $('#coc_psan_batch'), $delete = $('#coc_psan_delete'), $review = $('#coc_psan_review'), $info = $('#coc_psan_info'), picker = document.getElementById('coc_psan_picker');
		var findingsByType = {};

		/* ---------- Helpers shared with the PSAN page ---------- */
		function gallery() { return $.grep(api.galleryImages(), function (image) { return image.is_image; }); }
		function photoById(id) { return $.grep(gallery(), function (image) { return String(image.id) === String(id); })[0] || null; }
		function observationPhotos(o) { return (o.images || []).map(photoById).filter(Boolean); }
		function installationName(code) {
			var type = $.grep(opts.types, function (t) { return String(t.id) === String(code); })[0];
			return type ? type.name : '';
		}
		function categoryIcon(key) {
			return '<span class="observation-category-icon issue-category-' + key + '" aria-hidden="true"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + cfg.symbols[key] + '</svg></span>';
		}
		function filterButton(key, label) {
			return '<button type="button" class="issue-category issue-category-' + key + '" data-issue-filter="' + key + '" aria-pressed="' + (key === 'all') + '"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + cfg.symbols[key] + '</svg><span>' + label + '</span><b>0</b></button>';
		}
		function matchesFilter(o, filter) { return filter === 'all' || o.risk === filter || (o.riskTypes || []).indexOf(filter) >= 0; }
		function showModal(el) { if (!el.open) el.showModal(); }
		function closeModal(el) { if (el.open) el.close(); }
		function openDialog(title, html) {
			$info.find('[data-info-title]').text(title);
			$info.find('[data-info-content]').html(html);
			showModal($info[0]);
		}

		/* Overview bookkeeping: identical to the PSAN page */
		function fingerprint() { return JSON.stringify({ date: S.reviewDate, comments: S.comments, issues: S.observations }); }
		function ackKey() { return JSON.stringify([fingerprint(), S.overview || '']); }
		function overviewAcknowledged() { return !!(S.overview || '').trim() && S.overviewAcknowledged === true && S.overviewAcknowledgedRevision === ackKey(); }
		function overviewStale() { return !!S.overview && S.overviewRevision !== fingerprint(); }
		function clearStaleAcknowledgement() {
			if (overviewAcknowledged()) return;
			S.overviewAcknowledged = false;
			$host.find('#coc-psan-overview-ack').prop('checked', false);
		}
		/* 18-11-2026 (client concern 5): the assessment overview wording */
		function overviewText(observations) {
			var total = observations.length;
			if (!total) return 'No pre-existing issues were recorded in the parts of the installation assessed.';

			var order = ['critical', 'high', 'medium', 'low', 'unrated'];
			var condition = {
				critical: 'in need of urgent attention',
				high: 'in need of prompt attention',
				medium: 'in need of attention',
				low: 'in need of minor attention',
				unrated: 'in need of further assessment'
			};
			var nextstep = {
				critical: 'Urgent action is required. Contact your plumber as soon as possible to discuss the critical findings and any immediate safety precautions.',
				high: 'Arrange for your plumber to assess and address the high-priority findings as soon as reasonably possible.',
				medium: 'Discuss the recommended repairs with your plumber to help prevent deterioration or future problems.',
				low: 'Discuss these lower-priority findings with your plumber when planning maintenance.',
				unrated: 'Ask your plumber to explain the findings and recommend next steps.'
			};
			var counts = { critical: 0, high: 0, medium: 0, low: 0, unrated: 0 };
			var safety = 0, system = 0;

			observations.forEach(function(o) {
				var risk = (o.risk && o.risk !== 'unrated' && counts[o.risk] !== undefined) ? o.risk : 'unrated';
				var types = o.riskTypes || [];
				counts[risk]++;
				if (types.indexOf('safety') !== -1) safety++;
				if (types.indexOf('system') !== -1) system++;
			});

			function joined(items) {
				return items.length > 1 ? items.slice(0, -1).join(', ') + ' and ' + items[items.length - 1] : items[0];
			}

			var present = order.filter(function(risk) { return counts[risk] > 0; });
			var highest = present[0];
			var severity = joined(present.map(function(risk) { return counts[risk] + ' ' + risk; }));

			var affected = [];
			if (safety) affected.push(safety + (safety === 1 ? ' affects' : ' affect') + ' safety');
			if (system) affected.push(system + (system === 1 ? ' affects' : ' affect') + ' system performance');

			return 'The assessed installation is ' + condition[highest] + ', with ' + total + ' pre-existing ' + (total === 1 ? 'issue' : 'issues') + ' recorded (' + severity + '). ' +
				(affected.length ? 'Of the recorded issues, ' + joined(affected) + '. ' : '') + nextstep[highest];
		}

		function generateOverview() {
			S.overview = overviewText(S.observations);
			S.overviewRevision = fingerprint();
			S.overviewEdited = false;
		}

		function changed() { if (opts.onChange) opts.onChange(); }

		/* ---------- Markup (prototype: psan-in-coc) ---------- */
		$host.html(
			'<section class="psan-coc-assessment">' +
				'<div class="psan-coc-intro"><strong>New PSAN · number assigned when the COC is logged</strong>' +
				'<p>Customer, address and the Installation photo gallery are shared with this COC. Record existing conditions separately from the work covered by the COC.</p>' +
				'<p>Logging this COC will issue this PSAN, add it to PSAN Documents and lock both documents.</p></div>' +
				'<section class="psan-coc-details"><h3>Assessment details</h3>' +
					'<label class="coc-field"><span>Date of Assessment *</span><input type="date" class="form-control" id="coc-psan-review-date"></label>' +
					'<div data-psan-comments><label class="coc-field"><span>Note/Comment<br>(Will not appear on the Assessment Report)</span><textarea class="form-control" id="coc-psan-comments" rows="3"></textarea></label></div>' +
				'</section>' +
				'<section class="psan-in-coc-editor psan-assessment-section psan-simple" data-filter="all">' +
					'<section class="simple-observed-block" aria-label="Observations">' +
						'<div class="simple-issue-heading"><div><h3>Observations</h3><p>Select a category to view and manage observations.</p></div><button type="button" class="ds-button" data-add-issue>Add Observations</button></div>' +
						'<div class="simple-issue-filters compact-issue-filters" aria-label="Filter observed issues" hidden>' +
							'<div class="compact-filter-row">' + filterButton('all', 'All') + SEVERITIES.map(function (r) { return filterButton(r, esc(RISK_LABELS[r])); }).join('') +
							'<button type="button" class="filter-info" data-filter-help="severity" aria-label="About risk severity" title="About risk severity">' + cfg.infoIcon + '</button></div>' +
							'<div class="compact-filter-row">' + RISK_TYPES.map(function (t) { return filterButton(t, esc(typeLabel(t))); }).join('') +
							'<button type="button" class="filter-info" data-filter-help="type" aria-label="About risk type" title="About risk type">' + cfg.infoIcon + '</button></div>' +
						'</div>' +
						'<div class="simple-issue-list"></div>' +
						'<section class="simple-overview psan-overview-section" aria-label="Assessment overview based on your observations" hidden>' +
							'<div class="simple-issue-heading"><div><h3 class="coc-flow-title">Assessment overview based on your observations</h3></div><button type="button" class="ds-button outline" data-generate-overview>Generate assessment overview</button></div>' +
							'<p class="assessment-overview-explanation">Add all your observations, then select Generate overview. Review and edit the generated text before acknowledging it.</p>' +
							'<div class="psan-overview-editor" hidden><p class="simple-overview-status" role="status"></p>' +
							'<label class="coc-field"><span>Assessment overview — editable</span><textarea class="form-control" id="coc-psan-overview" rows="6"></textarea></label></div>' +
							'<p class="psan-ai-review-notice" hidden><strong>Simulated AI-generated overview</strong><br>This overview is generated from the assessment details and observations recorded in this document. AI can make mistakes. Read it carefully, check that it accurately reflects your assessment, and edit where needed before logging.</p>' +
							'<label class="psan-declaration-choice psan-overview-acknowledgement" hidden><input type="checkbox" id="coc-psan-overview-ack"><span>I have read and checked this assessment overview, made any necessary corrections, and confirm that it accurately reflects my assessment and observations.</span></label>' +
						'</section>' +
					'</section>' +
				'</section>' +
				'<div class="psan-coc-review-actions"><button type="button" class="ds-button outline" data-review-new-psan>View PSAN</button><small>Draft only. The PSAN is issued when you log this COC.</small></div>' +
			'</section>'
		);
		var $assessment = $host.find('.psan-assessment-section');
		$host.find('#coc-psan-review-date').val(S.reviewDate);
		$host.find('#coc-psan-comments').val(S.comments);

		/* ---------- Observations ---------- */
		function observationCard(o, i, risk) {
			var photos = observationPhotos(o), title = o.assessmentItem || o.description || o.title || 'Observation', slots = '';
			for (var slot = 0; slot < MAX_PHOTOS; slot++) {
				var p = photos[slot];
				slots += p
					? '<div class="observation-photo-slot"><a href="' + esc(p.url) + '" target="_blank" rel="noopener" title="Edit photo" aria-label="Edit photo ' + esc(p.name) + '" data-edit-photo="' + i + ':' + slot + '"><img src="' + esc(p.url) + '" alt="' + esc(p.name) + '"><span class="psan-photo-edit-label">Edit</span></a><button type="button" class="photo-trash" data-detach-photo="' + i + ':' + slot + '" aria-label="Remove photo ' + (slot + 1) + ' from observation" title="Remove photo from observation">' + TRASH_SMALL + '</button></div>'
					: '<button type="button" class="finding-photo-add" data-finding-photos="' + i + '" aria-label="Add photo ' + (slot + 1) + '">+ Photo</button>';
			}
			var details = [['Why this matters', o.why], ['Recommended action', o.action]].filter(function (row) { return row[1] && String(row[1]).trim(); }).map(function (row) { return '<section><h5>' + row[0] + '</h5><p>' + esc(row[1]) + '</p></section>'; }).join('');
			return '<article class="observation-document-card"><button type="button" class="observation-remove observation-trash" data-remove-observation="' + i + '" aria-label="Remove observation" title="Remove observation">' + TRASH_LARGE + '</button>' +
				'<h3 class="observation-finding">' + esc(title) + '</h3><p class="finding-attention">' + esc(o.attention || ATTENTION[risk] || '') + '</p>' +
				'<div class="observation-card-top"><dl><div><dt>Risk type</dt><dd>' + ((o.riskTypes || []).map(function (t) { return '<span class="observation-risk-type">' + categoryIcon(t) + esc(typeLabel(t)) + '</span>'; }).join('') || 'Not recorded') + '</dd></div></dl>' +
				'<div class="observation-severity-select"><div class="severity-label"><label for="coc-psan-severity-' + i + '">Severity</label><button type="button" class="severity-info" aria-label="About changing severity" title="About changing severity">' + cfg.infoIcon + '</button></div>' +
				'<span class="observation-select-with-icon">' + categoryIcon(risk) + '<select id="coc-psan-severity-' + i + '" data-observation-severity="' + i + '">' + (SEVERITIES.indexOf(risk) < 0 ? '<option value="" selected disabled>Select severity</option>' : '') + SEVERITIES.map(function (r) { return '<option value="' + r + '"' + (r === risk ? ' selected' : '') + '>' + esc(RISK_LABELS[r] + (ATTENTION[r] ? ' – ' + ATTENTION[r] : '')) + '</option>'; }).join('') + '</select></span></div></div>' +
				(o.finding && o.finding !== o.assessmentItem ? '<p class="observation-selected-finding"><strong>Observation:</strong> ' + esc(o.finding) + '</p>' : '') +
				'<div class="observation-card-middle"><div class="observation-card-photos">' + slots + '<small class="observation-photo-caption">' + photos.length + '/' + MAX_PHOTOS + ' photos · Tap Edit to draw, crop or rotate</small></div><div class="observation-card-actions"></div></div>' +
				'<div class="observation-inline-details"><div class="observation-detail-columns">' + details + '</div><label class="observation-inline-notes"><span>Additional notes (optional) <small class="notes-document-hint">· Shown on the PSAN</small></span><textarea rows="2" maxlength="500" data-finding-notes="' + i + '" placeholder="Add details about this observation or its location">' + esc(o.comments || '') + '</textarea></label></div></article>';
		}
		function observationGroups(filter) {
			var html = SEVERITIES.map(function (risk) {
				var rows = S.observations.map(function (o, i) { return { o: o, i: i }; }).filter(function (row) { return row.o.risk === risk && matchesFilter(row.o, filter); });
				if (!rows.length) return '';
				return '<section class="observation-severity-group"><h4 class="observation-severity-title severity-' + risk + '">' + categoryIcon(risk) + esc(RISK_LABELS[risk]) + '</h4>' + rows.map(function (row) { return observationCard(row.o, row.i, risk); }).join('') + '</section>';
			}).join('');
			var unset = S.observations.map(function (o, i) { return { o: o, i: i }; }).filter(function (row) { return !hasSeverity(row.o) && matchesFilter(row.o, filter); });
			if (unset.length) html += '<section class="observation-severity-group"><h4 class="observation-severity-title">Severity not selected</h4>' + unset.map(function (row) { return observationCard(row.o, row.i, ''); }).join('') + '</section>';
			return html || '<p class="simple-empty">' + (S.observations.length ? 'No observations match this category.' : 'No observations yet. Add an observed issue to get started.') + '</p>';
		}
		function setFilter(filter) { $assessment.attr('data-filter', filter); render(); }
		function render() {
			var filter = $assessment.attr('data-filter') || 'all', has = S.observations.length > 0, overview = (S.overview || '').trim();
			$assessment.toggleClass('psan-no-observations', !has);
			clearStaleAcknowledgement();
			$assessment.find('.simple-issue-filters').prop('hidden', !has);
			$assessment.find('[data-issue-filter]').each(function () {
				var key = $(this).data('issueFilter');
				$(this).attr('aria-pressed', String(filter === key));
				$(this).find('b').text(S.observations.filter(function (o) { return matchesFilter(o, key); }).length);
			});
			var count = S.observations.filter(function (o) { return matchesFilter(o, filter); }).length;
			var description = filter === 'all' ? '' : (RISK_LABELS[filter] || typeLabel(filter)).toLowerCase();
			var feedback = has && filter !== 'all' ? '<div class="observation-list-feedback" role="status"><span>Showing ' + count + (description ? ' ' + esc(description) : '') + ' observation' + (count === 1 ? '' : 's') + '</span><button type="button" class="observation-show-all">Show all</button></div>' : '';
			$assessment.find('.simple-issue-list').html(has ? feedback + observationGroups(filter) : '');

			$assessment.find('.psan-overview-section').prop('hidden', !has);
			$assessment.find('[data-generate-overview]').prop('disabled', !has).text(S.overview ? 'Regenerate overview' : 'Generate assessment overview');
			$assessment.find('.psan-overview-editor').prop('hidden', !S.overview);
			var $overview = $host.find('#coc-psan-overview');
			if ($overview.val() !== (S.overview || '')) $overview.val(S.overview || '');
			$assessment.find('.psan-ai-review-notice, .psan-overview-acknowledgement').prop('hidden', !overview);
			$host.find('#coc-psan-overview-ack').prop('checked', overviewAcknowledged());
			refreshStaleUi();
		}
		function refreshStaleUi() {
			clearStaleAcknowledgement();
			var stale = overviewStale();
			$assessment.find('.simple-overview-status').text(stale ? 'Needs updating — assessment details changed.' : 'Generated from the latest assessment details.');
			$assessment.find('[data-generate-overview]').toggleClass('overview-needs-update', stale);
			$host.find('#coc-psan-overview-ack').prop('disabled', !(S.overview || '').trim() || stale);
		}
		function assessmentChanged() {
			S.overviewAcknowledged = false;
			render();
			changed();
		}
		function photoSlot(value) {
			var parts = String(value).split(':').map(Number), o = S.observations[parts[0]];
			return { observation: o, photo: observationPhotos(o)[parts[1]] };
		}

		$host.on('input change', '#coc-psan-review-date', function () { S.reviewDate = this.value; refreshStaleUi(); changed(); });
		$host.on('input', '#coc-psan-comments', function () { S.comments = this.value; refreshStaleUi(); changed(); });
		$host.on('click', '[data-add-issue]', openAddObservations);
		$host.on('click', '[data-review-new-psan]', openReview);
		$assessment.on('click', '[data-issue-filter]', function () { setFilter($(this).data('issueFilter')); });
		$assessment.on('click', '.observation-show-all', function () { setFilter('all'); });
		$assessment.on('click', '[data-filter-help]', function () {
			var severity = $(this).data('filterHelp') === 'severity';
			openDialog(severity ? 'Risk severity' : 'Risk type', '<p>' + (severity ? 'Severity indicates how serious and urgent an observation is. Select a category to filter the observations.' : 'Risk type indicates whether an observation affects safety, system performance, or both. Select a category to filter the observations.') + '</p>');
		});
		$assessment.on('click', '.severity-info', function () {
			openDialog('Your professional judgement', '<p>The severity shown is a suggested starting point. You may change it using your professional judgement to reflect the conditions and urgency you assessed on site. Check the selected level before logging the COC.</p>');
		});
		$assessment.on('change', '[data-observation-severity]', function () {
			var o = S.observations[Number($(this).data('observationSeverity'))];
			o.risk = this.value;
			o.attention = ATTENTION[this.value] || '';
			assessmentChanged();
		});
		/* No re-render here: rebuilding on blur would swallow the click that caused the blur */
		$assessment.on('input', '[data-finding-notes]', function () {
			S.observations[Number($(this).data('findingNotes'))].comments = this.value;
			S.overviewAcknowledged = false;
			refreshStaleUi();
			changed();
		});
		$assessment.on('click', '[data-edit-photo]', function (event) {
			event.preventDefault();
			var slot = photoSlot($(this).attr('data-edit-photo'));
			if (!slot.photo) return;
			api.editPhoto(slot.photo, function (copy) {
				slot.observation.images = slot.observation.images.map(function (id) { return id === String(slot.photo.id) ? String(copy.id) : id; });
				assessmentChanged();
			});
		});
		$assessment.on('click', '[data-detach-photo]', function () {
			var slot = photoSlot($(this).attr('data-detach-photo'));
			slot.observation.images = (slot.observation.images || []).filter(function (id) { return !slot.photo || id !== String(slot.photo.id); });
			assessmentChanged();
		});
		$assessment.on('click', '[data-finding-photos]', function () {
			var o = S.observations[Number($(this).data('findingPhotos'))];
			openPicker(o.images || [], function (ids) { o.images = ids; assessmentChanged(); });
		});
		var pendingDelete = null;
		$assessment.on('click', '[data-remove-observation]', function () {
			pendingDelete = Number($(this).data('removeObservation'));
			showModal($delete[0]);
			$delete.find('[data-cancel-delete]').trigger('focus');
		});
		$delete.on('click', '[data-cancel-delete]', function () { closeModal($delete[0]); });
		$delete.on('click', '[data-confirm-delete]', function () {
			if (pendingDelete !== null) S.observations.splice(pendingDelete, 1);
			pendingDelete = null;
			closeModal($delete[0]);
			assessmentChanged();
		});
		$host.on('input', '#coc-psan-overview', function () {
			S.overview = this.value;
			S.overviewEdited = true;
			refreshStaleUi();
			changed();
		});
		$host.on('change', '#coc-psan-overview-ack', function () {
			S.overviewAcknowledged = this.checked;
			S.overviewAcknowledgedRevision = this.checked ? ackKey() : '';
			changed();
		});
		$assessment.on('click', '[data-generate-overview]', function () {
			if (S.overviewEdited && !window.confirm('Replace your edited overview with a new generated summary?')) return;
			generateOverview();
			S.overviewAcknowledged = false;
			render();
			changed();
		});

		/* ---------- Photos for an observation: chosen from the COC's Installation photo gallery ---------- */
		var pick = { selected: [], onSelected: null };
		function openPicker(existing, onSelected) {
			pick = { selected: existing.slice(), onSelected: onSelected };
			showModal(picker);
			drawPicker();
		}
		/* Same tiles as the PSAN page picker: tap the photo to select it, Edit saves a copy and selects the copy.
		   With no photos the drop area's guidance (Take photo / Add from gallery / drag and drop) shows instead. */
		function drawPicker() {
			if (!picker.open) return;
			var photos = gallery();
			$(picker).find('.job-picker-grid').html($.map(photos, function (image) {
				var on = pick.selected.indexOf(String(image.id)) >= 0;
				return '<div class="job-picker-photo' + (on ? ' is-selected' : '') + '" data-id="' + esc(image.id) + '">' +
					'<button type="button" class="picker-photo-open" aria-label="Select photo ' + esc(image.name) + '" aria-pressed="' + on + '" title="Tap to select photo"><img src="' + esc(image.url) + '" alt="' + esc(image.name) + '"></button><span>' + esc(image.name) + '</span>' +
					'<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + esc(image.name) + '">Edit</button></div>';
			}).join(''));
			$(picker).find('.installation-photo-drop').toggleClass('has-photos', photos.length > 0);
			$(picker).find('.job-picker-count').text(pick.selected.length + ' selected');
			$(picker).find('.job-picker-done').prop('disabled', !pick.selected.length);
		}
		$(picker).on('click', '.picker-photo-open', function () {
			var id = String($(this).closest('.job-picker-photo').data('id')), at = pick.selected.indexOf(id);
			if (at >= 0) pick.selected.splice(at, 1);
			else if (pick.selected.length >= MAX_PHOTOS) return api.toast('Choose up to ' + MAX_PHOTOS + ' photos.');
			else pick.selected.push(id);
			drawPicker();
		});
		$(picker).on('click', '.gallery-photo-edit', function () {
			var photo = photoById($(this).closest('.job-picker-photo').data('id'));
			if (!photo) return;
			api.editPhoto(photo, function (copy) {
				if (!picker.open) return;
				var at = pick.selected.indexOf(String(photo.id));
				if (at >= 0) pick.selected.splice(at, 1);
				if (pick.selected.length < MAX_PHOTOS) pick.selected.push(String(copy.id));
				drawPicker();
			});
		});
		$(picker).on('click', '.job-picker-add', function () { $('#coc_psan_picker_input').trigger('click'); });
		$(picker).on('click', '.job-picker-camera', function () { $('#coc_psan_picker_camera').trigger('click'); });
		$('#coc_psan_picker_input, #coc_psan_picker_camera').on('change', function () {
			var files = $.makeArray(this.files);
			this.value = '';
			if (files.length) api.uploadPhotos(files);
		});
		$(picker).on('dragenter dragover', '.installation-photo-drop', function (e) {
			if (!api.isFileDrag(e)) return;
			e.preventDefault();
			e.stopPropagation();
			e.originalEvent.dataTransfer.dropEffect = 'copy';
			$(this).addClass('is-photo-drop-active');
		}).on('dragleave', '.installation-photo-drop', function (e) {
			e.stopPropagation();
			$(this).removeClass('is-photo-drop-active');
		}).on('drop', '.installation-photo-drop', function (e) {
			if (!api.isFileDrag(e)) return;
			e.preventDefault();
			e.stopPropagation();
			$(this).removeClass('is-photo-drop-active');
			api.uploadPhotos(e.originalEvent.dataTransfer.files);
		});
		$(picker).on('click', '.job-picker-cancel', function () { closeModal(picker); });
		$(picker).on('click', '.job-picker-done', function () {
			if (!pick.selected.length) return;
			var done = pick.onSelected, ids = pick.selected.slice();
			closeModal(picker);
			if (done) done(ids);
		});
		api.onGallery(function () {
			drawPicker();
			/* A photo deleted from the gallery drops out of the observations */
			var known = {};
			$.each(gallery(), function (i, image) { known[String(image.id)] = true; });
			var dropped = false;
			$.each(S.observations, function (i, o) {
				var keep = $.grep(o.images || [], function (id) { return known[id]; });
				if (keep.length !== (o.images || []).length) { o.images = keep; dropped = true; }
			});
			if (dropped) assessmentChanged(); else if ($host.is(':visible')) render();
		});

		/* ---------- Add Observations dialog: same as the PSAN page, choices from psan_listing ---------- */
		var $batchForm = $batch.find('form'), $batchSave = $batch.find('[data-batch-save]'), $batchLoading = $batch.find('[data-batch-loading]'), $batchSection = $batch.find('.psan-batch-findings'), $batchGroups = $batch.find('[data-batch-groups]'), $batchQuick = $batch.find('.psan-batch-quick'), $batchSearch = $batch.find('[data-batch-search]');
		var bt = { pending: new Map(), code: '', options: [], activeArea: 'all', selectedOnly: false };
		$batch.find('.simple-installation-grid').html($.map(opts.types, function (type) {
			/* 19-11-2026: Solar / Heat Pump without the plumber's matching specialisation: toggle disabled */
			if (type.missing) return '<label class="is-unavailable" title="Requires the ' + esc(type.missing) + ' specialisation on your registration"><input type="radio" name="coc-batch-installation" value="' + esc(type.id) + '" disabled><span>' + esc(type.name) + '<small>Requires ' + esc(type.missing) + ' specialisation</small></span></label>';
			return '<label><input type="radio" name="coc-batch-installation" value="' + esc(type.id) + '"><span>' + esc(type.name) + '</span></label>';
		}).join(''));
		if (!opts.types.length) $batchLoading.prop('hidden', false);

		function batchOptions(typeId) {
			if (findingsByType[typeId]) return Promise.resolve(findingsByType[typeId]);
			return new Promise(function (resolve, reject) {
				$.ajax({ url: cfg.observations, method: 'GET', data: { type: typeId }, dataType: 'json', global: false }).done(function (res) {
					if (!res.status) { reject(new Error(res.message || 'Observation choices could not load. Close and try again.')); return; }
					findingsByType[typeId] = res.items;
					resolve(res.items);
				}).fail(function (xhr) {
					reject(new Error((xhr.responseJSON && xhr.responseJSON.message) || 'Observation choices could not load. Close and try again.'));
				});
			});
		}
		function batchChosen() { return Array.from(bt.pending.values()).filter(function (entry) { return entry.selected; }); }
		function batchError(selected) {
			if (!bt.code) return 'Select an installation type.';
			if (!selected.length) return 'Select at least one observation.';
			var missing = selected.filter(function (entry) { return !entry.images.length; }).length;
			if (missing) return 'Add at least one supporting photo to ' + plural(missing, 'selected observation') + '.';
			return '';
		}
		function openAddObservations() {
			bt = { pending: new Map(), code: '', options: [], activeArea: 'all', selectedOnly: false };
			$batch.find('[name=coc-batch-installation]').prop('checked', false);
			$batchSection.prop('hidden', true);
			$batchGroups.empty(); $batchQuick.empty(); $batchSearch.val('');
			if (opts.types.length) $batchLoading.prop('hidden', true);
			refreshBatch();
			$batch.find('[data-batch-error]').text('Select an installation type to continue.');
			showModal($batch[0]);
		}
		function applyBatchFilter() {
			var term = $.trim($batchSearch.val()).toLowerCase(), anyGroup = false;
			$batchGroups.children().each(function () {
				var $group = $(this), visible = 0;
				$group.find('.psan-batch-row').each(function () {
					var entry = bt.pending.get(String($(this).data('findingId')));
					var hidden = !!((bt.selectedOnly && !entry.selected) || (bt.activeArea !== 'all' && bt.activeArea !== $group.attr('data-area')) || (term && String($(this).attr('data-search')).indexOf(term) < 0));
					$(this).prop('hidden', hidden);
					if (!hidden) visible++;
				});
				$group.prop('hidden', !visible);
				if (visible) anyGroup = true;
				$group.find('.psan-batch-item').each(function () { $(this).prop('hidden', !$(this).find('.psan-batch-row').filter(function () { return !this.hidden; }).length); });
			});
			$batch.find('[data-batch-no-results]').prop('hidden', anyGroup);
		}
		function refreshBatch() {
			var selected = batchChosen(), error = batchError(selected);
			$batchSave.prop('disabled', !!error).text('Add ' + plural(selected.length, 'observation'));
			$batch.find('[data-batch-count]').text(selected.length + ' selected');
			$batch.find('[data-batch-error]').text(error || 'Ready to add the selected observations.');
			$batchGroups.children().each(function () {
				var $checks = $(this).find('[data-finding-check]'), ticked = $checks.filter(':checked').length;
				$(this).find('[data-area-count]').text(ticked ? ticked + ' selected' : plural($checks.length, 'observation'));
			});
			$batchQuick.find('button').each(function () {
				var key = $(this).attr('data-area-filter');
				$(this).attr('aria-pressed', String(key === 'selected' ? bt.selectedOnly : !bt.selectedOnly && bt.activeArea === key));
				$(this).find('b').text(key === 'all' ? bt.options.length : key === 'selected' ? selected.length : bt.options.filter(function (o) { return o.area === key; }).length);
			});
			applyBatchFilter();
		}
		function renderEvidence($row, entry) {
			var $holder = $row.find('.psan-batch-evidence').empty().prop('hidden', !entry.selected);
			if (!entry.selected) return;
			var photos = entry.images.map(photoById).filter(Boolean), slots = '';
			for (var i = 0; i < MAX_PHOTOS; i++) {
				var photo = photos[i];
				slots += '<div class="finding-photo-slot">' + (photo
					? '<button type="button" class="finding-photo-add" data-batch-edit="' + i + '" aria-label="Edit photo ' + (i + 1) + '"><img src="' + esc(photo.url) + '" alt="' + esc(photo.name || 'Supporting photo') + '"><span class="psan-photo-edit-label">Edit</span></button><button type="button" class="photo-trash" data-batch-remove="' + i + '" aria-label="Remove photo ' + (i + 1) + '" title="Remove photo from observation">' + TRASH_SMALL + '</button>'
					: '<button type="button" class="finding-photo-add" data-batch-photos aria-label="Add photo ' + (i + 1) + '">+ Photo</button>') + '</div>';
			}
			$holder.html('<label class="psan-batch-notes">Additional notes (optional) · Shown on the PSAN<textarea rows="2" maxlength="500" data-batch-notes placeholder="Add details about this observation or its location">' + esc(entry.comments) + '</textarea></label>' +
				'<div class="psan-batch-photo-heading"><strong>Supporting photos · ' + photos.length + '/' + MAX_PHOTOS + '</strong></div><div class="psan-batch-photos">' + slots + '</div>');
		}
		function drawBatch(items) {
			bt.options = items.slice().sort(function (a, b) { return a.area.localeCompare(b.area); });
			bt.activeArea = 'all'; bt.selectedOnly = false; bt.pending = new Map();
			$batchSection.prop('hidden', false);
			$batchSearch.val('');
			var areas = Array.from(new Set(bt.options.map(function (item) { return item.area; })));
			$batchQuick.html([['all', 'All'], ['selected', 'Selected']].concat(areas.map(function (area) { return [area, area]; })).map(function (pair) {
				return '<button type="button" data-area-filter="' + esc(pair[0]) + '">' + esc(pair[1]) + ' <b></b></button>';
			}).join(''));
			$batchGroups.html(areas.map(function (area) {
				var matching = bt.options.filter(function (item) { return item.area === area; });
				return '<section class="psan-batch-area" data-area="' + esc(area) + '"><header><strong>' + esc(area) + '</strong><span data-area-count></span></header>' +
					Array.from(new Set(matching.map(function (item) { return item.statement; }))).map(function (statement) {
						return '<section class="psan-batch-item">' + matching.filter(function (item) { return item.statement === statement; }).map(function (item) {
							bt.pending.set(String(item.id), { selected: false, images: [], comments: '' });
							return '<div class="psan-batch-row" data-finding-id="' + esc(item.id) + '" data-search="' + esc((area + ' ' + statement + ' ' + item.finding).toLowerCase()) + '">' +
								'<label class="psan-batch-finding"><small class="psan-batch-area-label">' + esc(area) + '</small><span>' + esc(item.finding) + '</span><input type="checkbox" data-finding-check aria-label="' + esc(item.finding) + '"></label>' +
								'<div class="psan-batch-evidence" hidden></div></div>';
						}).join('') + '</section>';
					}).join('') + '</section>';
			}).join(''));
			refreshBatch();
		}
		var rowEntry = function (el) { var $row = $(el).closest('.psan-batch-row'); return { $row: $row, entry: bt.pending.get(String($row.data('findingId'))) }; };
		$batch.on('click', '[data-batch-cancel]', function () { closeModal($batch[0]); });
		$batch.on('change', '[name=coc-batch-installation]', function () {
			if (batchChosen().length && !window.confirm('Changing installation type will clear the selected observations, photos and notes in this unsaved batch. Continue?')) {
				$batch.find('[name=coc-batch-installation]').filter(function () { return this.value === bt.code; }).prop('checked', true);
				return;
			}
			var requested = this.value;
			bt.code = requested;
			bt.pending = new Map(); bt.options = [];
			$batchGroups.empty(); $batchQuick.empty();
			$batchSection.prop('hidden', true);
			$batchLoading.prop('hidden', false).text('Preparing observation choices.');
			batchOptions(requested).then(function (items) {
				if (!$batch[0].open || bt.code !== requested) return;
				if (!items.length) { $batchLoading.text('No observations have been set up for this installation type yet.'); return; }
				$batchLoading.prop('hidden', true);
				drawBatch(items);
			}).catch(function (error) {
				if ($batch[0].open && bt.code === requested) $batchLoading.text(error.message);
			});
			refreshBatch();
		});
		$batch.on('click', '[data-area-filter]', function () {
			var key = $(this).attr('data-area-filter');
			bt.activeArea = key === 'selected' ? 'all' : key;
			bt.selectedOnly = key === 'selected';
			refreshBatch();
		});
		$batchSearch.on('input', applyBatchFilter);
		$batch.on('change', '[data-finding-check]', function () {
			var row = rowEntry(this);
			row.entry.selected = this.checked;
			renderEvidence(row.$row, row.entry);
			refreshBatch();
		});
		$batch.on('input', '[data-batch-notes]', function () { rowEntry(this).entry.comments = this.value; });
		$batch.on('click', '[data-batch-photos]', function () {
			var row = rowEntry(this);
			openPicker(row.entry.images, function (ids) {
				if (!$batch[0].open) return;
				row.entry.images = ids;
				renderEvidence(row.$row, row.entry);
				refreshBatch();
			});
		});
		$batch.on('click', '[data-batch-edit]', function () {
			var row = rowEntry(this), index = Number($(this).attr('data-batch-edit')), photo = row.entry.images.map(photoById).filter(Boolean)[index];
			if (!photo) return;
			api.editPhoto(photo, function (copy) {
				if (!$batch[0].open) return;
				row.entry.images[row.entry.images.indexOf(String(photo.id))] = String(copy.id);
				renderEvidence(row.$row, row.entry);
				refreshBatch();
			});
		});
		$batch.on('click', '[data-batch-remove]', function () {
			var row = rowEntry(this), index = Number($(this).attr('data-batch-remove'));
			row.entry.images.splice(index, 1);
			renderEvidence(row.$row, row.entry);
			refreshBatch();
		});
		$batchForm.on('submit', function (event) {
			event.preventDefault();
			if (batchError(batchChosen())) { refreshBatch(); return; }
			var additions = bt.options.filter(function (item) { return bt.pending.get(String(item.id)).selected; }).map(function (item) {
				var entry = bt.pending.get(String(item.id)), text = item.finding;
				return { id: makeId('obs'), codes: [bt.code], issueArea: item.area, title: text, description: text, risk: item.risk || '', riskTypes: (item.riskTypes || []).slice(), why: item.why || '', action: item.action || '', reference: item.reference || '', comments: $.trim(entry.comments), images: entry.images.slice(), listingId: item.listingId, assessmentItem: item.finding, finding: item.finding, attention: item.attention || '' };
			});
			S.observations = S.observations.concat(additions);
			closeModal($batch[0]);
			assessmentChanged();
			api.toast(plural(additions.length, 'observation') + ' added. Review severity and details before logging.');
		});

		/* ---------- View PSAN: the PSAN page's document, with the COC's owner and address ---------- */
		function cocValue(name) { return $.trim($('#form [name="' + name + '"]').val() || ''); }
		function cocArea(id) { var $option = $('#form #' + id + ' option:selected'); return $option.val() ? $.trim($option.text()) : ''; }
		function ownerData() {
			return { owner: cocValue('name'), mobile: cocValue('contact_no'), alternate: cocValue('alternate_no'), email: cocValue('email'), complex: cocValue('address'), house: cocValue('number'), street: cocValue('street'), suburb: cocArea('suburb'), city: cocArea('city'), province: cocArea('province') };
		}
		function documentMarkup() {
			var v = function (x) { return esc(x || 'Not recorded'); }, observations = S.observations, d = ownerData(), id = 'New PSAN';
			var address = [d.complex, [d.house, d.street].filter(Boolean).join(' '), d.suburb, d.city, d.province].filter(Boolean).join(', ');
			var section = function (title, body, cls) { return '<section class="psan-paper-section ' + (cls || '') + '"><h2>' + title + '</h2>' + body + '</section>'; };
			var rows = function (items) { return '<dl>' + items.map(function (r) { return '<div><dt>' + r[0] + '</dt><dd>' + v(r[1]) + '</dd></div>'; }).join('') + '</dl>'; };
			var header = '<header class="psan-paper-header"><img src="' + esc(cfg.logo) + '" alt="Plumbing Industry Registration Board"><div><h1>System Assessment Notice</h1><p>Understanding your plumbing assessment</p></div><div class="psan-paper-reference"><strong>' + v(id) + '</strong><span>Assessment: ' + v(S.reviewDate) + '</span><span>Issued: Not recorded</span><span>DRAFT · issued when the COC is logged</span></div></header>';
			var sheet = function (body) { return '<article class="psan-paper is-draft">' + header + '<div class="psan-paper-body">' + body + '</div><footer><span>' + v(id) + '</span><span class="psan-paper-page"></span></footer></article>'; };
			var intro = section('About this report', '<p>Your plumber has recorded the conditions observed, why they may matter, and suggested next steps to help you make an informed decision.</p><p><strong>This PSAN is not a Certificate of Compliance (CoC) and does not certify compliance.</strong> Existing conditions may fall outside the agreed work or insurance cover. Ask your plumber to explain the priorities and any proposed costs before agreeing to further work.</p>', 'psan-paper-purpose');
			var details = '<div class="psan-paper-two">' + section('Property & assessment', rows([['Owner / customer', d.owner], ['Installation address', address], ['Contact', [d.mobile, d.alternate].filter(Boolean).join(' / ')], ['Email', d.email], ['Assessment date', S.reviewDate]])) + section('Licensed plumber', rows([['Name', cfg.plumber], ['PIRB registration', cfg.registration]])) + '</div>';
			var counts = section('Assessment at a glance', '<div class="psan-paper-counts"><div><strong>' + observations.length + '</strong><span>Total observations</span></div>' + SEVERITIES.map(function (r) { return '<div class="severity-' + r + '">' + categoryIcon(r) + '<strong>' + observations.filter(function (o) { return o.risk === r; }).length + '</strong><span>' + esc(RISK_LABELS[r]) + '</span></div>'; }).join('') + '</div><p class="psan-paper-risk-counts">Risk type: ' + RISK_TYPES.map(function (t) { return esc(typeLabel(t)) + ' ' + observations.filter(function (o) { return (o.riskTypes || []).indexOf(t) >= 0; }).length; }).join(' · ') + ' <small>(An observation may affect both.)</small></p>');
			var overview = section('Assessment overview', '<p class="psan-paper-overview">' + v(S.overview || 'The assessment overview has not yet been generated.') + '</p>');
			var next = section('What happens next?', '<p>Ask your plumber which observations need attention first and request a quotation if you would like to proceed. You choose whether to proceed with quoted work. Follow-up and rectification can be recorded when this PSAN is linked to a COC. The original assessment stays unchanged. Once the relevant work is completed and found compliant, your plumber can issue a CoC for that work.</p>');
			var declaration = section('Licensed plumber’s declaration', '<p>I, <strong>' + v(cfg.plumber) + '</strong>, Licensed registration number <strong>' + v(cfg.registration) + '</strong>, confirm that I have inspected and assessed the plumbing system identified on this document to the best of my knowledge and ability.</p><p>I acknowledge this document is a PIRB System Assessment Notice (PSAN) and is not a Certificate of Compliance (CoC) and does not certify compliance.</p><p>I have completed this system assessment in accordance with my professional judgement and the applicable legislation, regulations, standards and local by-laws relevant to the plumbing system assessed.</p><small>Draft declaration · confirmed with the COC declaration when the COC is logged.</small>', 'psan-paper-declaration');
			var scope = section('Please keep in mind', '<p>This assessment covers visible, accessible plumbing at the time of assessment. Concealed or inaccessible components were not inspected. Conditions can change. This notice does not replace a warranty, guarantee or manufacturer’s instructions. For help checking a plumber’s registration or understanding this report, visit <strong>www.pirb.co.za</strong> or contact PIRB. Verification does not commit you to accepting a quotation.</p>', 'psan-paper-scope');
			var legend = section('Understanding the observations', '<div class="psan-paper-legend">' + SEVERITIES.map(function (r) { return '<div class="severity-' + r + '">' + categoryIcon(r) + '<strong>' + esc(RISK_LABELS[r]) + '</strong><span>' + esc(ATTENTION[r]) + '</span></div>'; }).join('') + '</div>');
			var cards = SEVERITIES.reduce(function (all, r) {
				return all.concat(observations.filter(function (o) { return o.risk === r; }).map(function (o) {
					var photos = observationPhotos(o);
					return '<section class="psan-paper-finding severity-' + r + '"><header>' + categoryIcon(r) + '<h2>' + esc(RISK_LABELS[r]) + ' · ' + v(o.issueArea || o.title) + '</h2></header><p class="psan-paper-meta"><strong>Installation:</strong> ' + v((o.codes || []).map(installationName).filter(Boolean).join(', ')) + ' &nbsp; <strong>Risk type:</strong> ' + v((o.riskTypes || []).map(typeLabel).filter(Boolean).join(' / ')) + '</p>' +
						[['Attention', o.attention || ATTENTION[o.risk]], ['What was observed', o.assessmentItem || o.description || o.title], ['Why this matters', o.why], ['Recommended next steps', o.action], ['Additional notes', o.comments], ['Technical reference', o.reference]].filter(function (row) { return row[1] || row[0] === 'What was observed'; }).map(function (row) { return '<div class="psan-paper-finding-row"><h3>' + row[0] + '</h3><p>' + v(row[1]) + '</p></div>'; }).join('') +
						(photos.length ? '<div class="psan-paper-photos">' + photos.map(function (p) { return '<figure><img src="' + esc(p.url) + '" alt="' + esc(p.name) + '"><figcaption>' + esc(p.name) + '</figcaption></figure>'; }).join('') + '</div>' : '<p class="psan-paper-no-photo">No supporting photos recorded.</p>') + '</section>';
				}));
			}, []);
			return sheet(intro + details + counts + overview + next + declaration + scope) + sheet('<h2 class="psan-paper-observations-title">Observed conditions &amp; recommended next steps</h2>' + legend + '<div class="psan-paper-findings">' + (cards.join('') || '<p>No observations recorded.</p>') + '</div>');
		}
		var reviewObserver = null;
		function openReview() {
			var $pages = $review.find('.psan-paper-pages'), token = {};
			openReview.token = token;
			$review.find('[data-review-title]').text('New PSAN');
			$review.find('[data-review-state]').text('Draft preview · issued when the COC is logged');
			$pages.css('zoom', '').html(documentMarkup());
			showModal($review[0]);
			Promise.all($pages.find('img').toArray().map(function (image) {
				return image.decode().catch(function () { $(image).replaceWith(document.createTextNode('Photo unavailable')); });
			})).then(function () {
				if (!$review[0].open || openReview.token !== token) return;
				/* Move whole findings onto continuation sheets; never shrink photos or clip text */
				var overflows = function ($page) { return $page.find('.psan-paper-body')[0].getBoundingClientRect().bottom > $page.find('footer')[0].getBoundingClientRect().top - 12; };
				var $first = $pages.children().first();
				var makePage = function () {
					var $page = $first.clone().removeClass('psan-paper-compact');
					$page.find('.psan-paper-body').html('<h2 class="psan-paper-observations-title">Observed conditions · continued</h2>');
					$pages.append($page);
					return $page;
				};
				if (overflows($first)) $first.addClass('psan-paper-compact');
				var $findings = $pages.find('.psan-paper-finding'), $page = $findings.first().closest('.psan-paper');
				$findings.detach().each(function () {
					$page.find('.psan-paper-body').append(this);
					if (overflows($page)) { $page = makePage(); $page.find('.psan-paper-body').append(this); }
				});
				var total = $pages.children().length;
				$pages.children().each(function (i) { $(this).find('.psan-paper-page').text('Page ' + (i + 1) + ' of ' + total); });
				var fit = function () { $pages.css('zoom', Math.min(1, ($pages.parent()[0].clientWidth - 8) / 794)); };
				fit();
				if (reviewObserver) reviewObserver.disconnect();
				reviewObserver = new ResizeObserver(fit);
				reviewObserver.observe($pages.parent()[0]);
			});
		}
		$review.on('click', '[data-close-psan]', function () { closeModal($review[0]); });

		/* ---------- What the COC page needs ---------- */
		function missing() {
			var items = [], add = function (selector, label) { items.push({ section: '.coc-psan-card', selector: selector, label: label }); };
			if (!S.reviewDate) add('#coc-psan-review-date', 'PSAN assessment date');
			if (!S.observations.length) { add('#coc-psan [data-add-issue]', 'PSAN observations'); return items; }
			if (S.observations.some(function (o) { return !hasSeverity(o); })) add('#coc-psan [data-observation-severity]', 'PSAN observation severity');
			if (S.observations.some(function (o) { return !observationPhotos(o).length; })) add('#coc-psan .finding-photo-add', 'PSAN observation photos');
			if (!S.overview || overviewStale()) add('#coc-psan [data-generate-overview]', 'PSAN overview');
			else if (!overviewAcknowledged()) add('#coc-psan-overview-ack', 'Acknowledge PSAN overview');
			return items;
		}
		function serialize() {
			var draft = $.extend({}, S, { overviewAcknowledged: overviewAcknowledged() });
			return JSON.stringify(draft);
		}

		render();
		return { render: render, missing: missing, serialize: serialize, count: function () { return S.observations.length; } };
	}

	window.CocPsanNew = { create: create, riskLists: riskLists };
})();

/* Plumber Log COC page, 06-11-2026: "Link an existing PSAN?" and the Existing plumbing conditions section.
 * Linking, unlinking and the own-notice upload are saved straight away. Ticks, the overview and the reason are posted
 * with the COC form (Save draft / Log COC) and checked again on the server (Cocpsan_Model). */
$(function () {
	var config = window.cocFlowConfig;
	var api = window.cocFlowApi;
	if (!config || !config.psan || !api) return;

	var P = config.psan;
	var S = {
		linkChoice: $('input[name="psan_link_choice"]:checked').val() || '',
		candidate: '',
		linked: P.linked,
		linkMissing: !!P.linkMissing,
		rectified: {},
		overview: P.overview || '',
		overviewAck: !!P.overviewAck,
		overviewFor: P.overviewFor,
		overviewBasis: null,
		create: P.choice === 'none' ? 'no' : (P.choice === 'new' ? 'yes' : ''),
		reason: P.reason || '',
		notice: P.notice,
		busy: false
	};
	$.each(P.rectified || [], function (i, id) { S.rectified[id] = true; });

	var $start = $('#psan-link-start');
	var $card = $('#coc-psan');
	var $dyn = $card.find('.coc-psan-dynamic');
	var $newHost = $card.find('.coc-psan-new-host');
	var newEditor = null;
	var OWNER_FIELDS = ['name', 'contact_no', 'alternate_no', 'email', 'address', 'number', 'street'];
	var OWN_NOTICE = '3';
	var PENDING_TEXT = 'Rectified under this COC (effective when logged)';

	function esc(value) {
		return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}

	function post(action, data, extras) {
		return $.ajax($.extend({ url: config.endpoint + action, type: 'post', data: data, dataType: 'json' }, extras || {}));
	}

	function linked() { return !!S.linked; }
	function answered() { return linked() || S.linkMissing || S.linkChoice === 'no'; }
	function tickedIds() { return $.map(S.rectified, function (v, id) { return v ? id : null; }).sort(); }
	function sameIds(a, b) { return !!a && !!b && a.join(',') === b.join(','); }

	/* What the generated overview was based on: the ticks plus the COC work details */
	function basis() {
		return JSON.stringify([tickedIds(), $.trim($('#form [name="completion_date"]').val() || ''), $.trim($('#form [name="installation_detail"]').val() || '')]);
	}
	function overviewStale() {
		if (!S.overview) return false;
		if (!sameIds(S.overviewFor, tickedIds())) return true;
		return S.overviewBasis !== null && S.overviewBasis !== basis();
	}

	/* ---------- Owner details and address while linked ---------- */
	function lockOwner(detail) {
		var $owner = $('#coc-owner');
		$owner.find('.coc-psan-owner-note').remove();

		if (!detail) {
			$.each(OWNER_FIELDS, function (i, name) { $('#form [name="' + name + '"]').prop('readonly', false).removeClass('coc-psan-locked'); });
			$('#province, #city, #suburb').prop('disabled', false).removeClass('coc-psan-locked').trigger('change.select2');
			api.lockPin(false);
			return;
		}

		$.each(OWNER_FIELDS, function (i, name) {
			$('#form [name="' + name + '"]').val(detail.owner[name] || '').prop('readonly', true).addClass('coc-psan-locked');
		});

		var ids = detail.areaIds;
		var unmatched = $.grep(['province', 'city', 'suburb'], function (key) { return !ids[key]; });
		var disableMatched = function () {
			var cleared = false;
			$.each(['province', 'city', 'suburb'], function (i, key) {
				/* An area the PSAN names but the list does not have is cleared (with the ones below it) so the plumber chooses it */
				if (!ids[key] && !cleared) cleared = true;
				if (cleared && $('#' + key).val()) $('#' + key).val('');
				$('#' + key).prop('disabled', !!ids[key]).toggleClass('coc-psan-locked', !!ids[key]).trigger('change.select2');
			});
			api.refreshProgress();
		};
		if ($('#province').val() === ids.province && $('#city').val() === ids.city && $('#suburb').val() === ids.suburb) disableMatched();
		else api.selectAreas(ids, disableMatched);

		if (detail.pin) api.setPin(detail.pin);
		api.lockPin(true);

		var note = 'Owner details and address come from linked ' + detail.number + '. Unlink the PSAN to change them.';
		if (unmatched.length) {
			note += ' The PSAN’s ' + $.map(unmatched, function (key) { return key + ' “' + (detail.areaNames[key] || 'not recorded') + '”'; }).join(', ') + ' is not in the list, so select it above.';
		}
		$owner.find('.coc-flow-title').after('<p class="coc-psan-owner-note">' + esc(note) + '</p>');
	}

	/* ---------- "Link an existing PSAN?" ---------- */
	function optionById(id) {
		return $.grep(P.options, function (o) { return String(o.id) === String(id); })[0];
	}

	function renderStart() {
		var showSelect = S.linkChoice === 'yes';
		$('#psan_record_dropdown_wrapper').prop('hidden', !showSelect && !linked());
		$('#select_psan_record').prop('disabled', linked() || S.linkMissing);
		var $summary = $('#coc_psan_summary');
		var html = '';

		if (S.linkMissing) {
			html = '<strong>The linked PSAN is no longer available.</strong><p>Unlink it and choose again.</p><button type="button" class="ds-button outline coc-psan-unlink">Unlink PSAN</button>';
		} else if (linked()) {
			html = '<strong>' + esc(S.linked.number) + ' · Linked</strong><p>' + esc(S.linked.ownerName || 'Owner not recorded') + '</p><p>' + esc(S.linked.location || 'Property details not recorded on this notice.') + '</p>' +
				'<p class="psan-flow-note">Customer details have been carried into this COC. Check them below. The submitted PSAN stays unchanged.</p>' +
				'<div class="coc-psan-actions"><button type="button" class="ds-button outline coc-psan-unlink">Unlink PSAN</button></div>';
		} else if (showSelect && S.candidate) {
			var option = optionById(S.candidate);
			if (option) {
				html = '<strong>' + esc(option.number) + (option.date ? ' · Issued ' + esc(option.date) : '') + '</strong><p>' + esc(option.owner || 'Owner not recorded') + '</p><p>' + esc(option.location || 'Property details not recorded on this notice.') + '</p>' +
					'<p class="psan-flow-note">Linking replaces this COC’s customer and address fields with those recorded on the PSAN and adds its photos to the Installation photo gallery. Work details stay as entered.</p>' +
					'<button type="button" class="ds-button coc-psan-link"' + (S.busy ? ' disabled' : '') + '>' + (S.busy ? 'Linking…' : 'Link PSAN &amp; use these details') + '</button>';
			}
		}
		$summary.html(html).prop('hidden', html === '');

		$start.find('.coc-psan-hint').text(
			S.linkMissing ? 'Unlink the PSAN to continue.' :
			linked() ? 'Continue with the COC below. Record rectified observations under Existing plumbing conditions.' :
			S.linkChoice === 'yes' ? (P.options.length ? 'Select the PSAN, then link it to continue.' : 'You have no issued PSANs to link. Choose No to continue.') :
			S.linkChoice === 'no' ? 'Continue with the COC below. You can record existing conditions under Existing plumbing conditions.' :
			'Choose an option above to continue.'
		);

		$('.coc-flow-gated').prop('hidden', !answered());
	}

	$start.on('change', 'input[name="psan_link_choice"]', function () {
		var value = this.value;
		if (value === 'no' && (linked() || S.linkMissing)) {
			if (!window.confirm('Unlink ' + (S.linked ? S.linked.number : 'the PSAN') + '? The owner details, address and photos stay on this COC so you can change them.')) {
				$('input[name="psan_link_choice"][value="yes"]').prop('checked', true);
				return;
			}
			return unlink(function () { S.linkChoice = 'no'; render(); });
		}
		S.linkChoice = value;
		render();
	});

	$start.on('change', '#select_psan_record', function () {
		S.candidate = this.value;
		renderStart();
	});

	$start.on('click', '.coc-psan-link', function () {
		if (!S.candidate || S.busy) return;
		if (newEditor && newEditor.count() && !window.confirm('Linking this PSAN replaces the new PSAN you started under Existing plumbing conditions. Continue?')) return;
		S.busy = true;
		renderStart();
		post('psanLink', { coc_id: config.cocId, psan_id: S.candidate }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.linked = response.linked;
			S.linkMissing = false;
			S.linkChoice = 'yes';
			S.rectified = {};
			S.overview = '';
			S.overviewAck = false;
			S.overviewFor = null;
			S.create = '';
			S.reason = '';
			/* The server dropped any new PSAN draft when linking */
			newEditor = null;
			P.newDraft = null;
			$newHost.empty();
			lockOwner(S.linked);
			api.loadGallery();
			api.toast(S.linked.number + ' linked. Check the owner details and address.');
		}).fail(function () {
			api.toast('The PSAN could not be linked. Check your connection and try again.');
		}).always(function () {
			S.busy = false;
			render();
		});
	});

	function unlink(done) {
		post('psanUnlink', { coc_id: config.cocId }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.linked = null;
			S.linkMissing = false;
			S.candidate = '';
			S.rectified = {};
			S.overview = '';
			S.overviewAck = false;
			S.overviewFor = null;
			$('#select_psan_record').val('');
			lockOwner(null);
			api.toast('PSAN unlinked. The owner details, address and photos stay on this COC.');
			if (done) done();
		}).fail(function () {
			api.toast('The PSAN could not be unlinked. Check your connection and try again.');
		}).always(render);
	}

	$start.on('click', '.coc-psan-unlink', function () {
		if (!window.confirm('Unlink ' + (S.linked ? S.linked.number : 'the PSAN') + '? The owner details, address and photos stay on this COC so you can change them.')) return;
		unlink(function () { S.linkChoice = 'yes'; });
	});

	/* ---------- Existing plumbing conditions (prototype: psan-in-coc) ---------- */
	var editorCfg = config.psanEditor || { symbols: {}, infoIcon: '' };
	var linkedRisk = window.CocPsanNew.riskLists(editorCfg);

	function categoryIcon(key) {
		return '<span class="observation-category-icon issue-category-' + key + '" aria-hidden="true"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + (editorCfg.symbols[key] || '') + '</svg></span>';
	}

	/* Read-only card of a linked PSAN observation, with the rectification tick on the right */
	function linkedCard(o) {
		var ticked = !!S.rectified[o.id];
		var status = o.rectified ? 'Rectified' : (ticked ? 'Rectification pending COC log' : 'Pending Client Decision');
		var photos = $.map(o.photos, function (p) {
			return '<div class="observation-photo-slot"><a href="' + esc(p.url) + '" target="_blank" rel="noopener" aria-label="View supporting photo"><img src="' + esc(p.url) + '" alt="' + esc(p.name) + '" loading="lazy"></a></div>';
		}).join('');
		var details = [['Why this matters', o.why], ['Recommended action', o.action]].filter(function (row) { return row[1] && $.trim(row[1]); }).map(function (row) { return '<section><h5>' + row[0] + '</h5><p>' + esc(row[1]) + '</p></section>'; }).join('');
		return '<article class="observation-document-card">' +
			'<div class="linked-status-controls"><strong class="psan-resolution' + (o.rectified ? ' is-fixed' : (ticked ? ' is-pending' : '')) + '">' + esc(status) + '</strong>' +
			(o.rectified ? '' : '<label class="psan-rectify-check linked-rectify-toggle"><input type="checkbox" data-rectify="' + esc(o.id) + '"' + (ticked ? ' checked' : '') + '> Rectified under this COC</label>') + '</div>' +
			'<h3 class="observation-finding">' + esc(o.item || 'Observation') + '</h3>' +
			(o.finding && o.finding !== o.item ? '<p class="observation-selected-finding"><strong>Observation:</strong> ' + esc(o.finding) + '</p>' : '') +
			(photos ? '<div class="observation-card-middle"><div class="observation-card-photos">' + photos + '</div><div class="observation-card-actions"></div></div>' : '') +
			'<div class="observation-inline-details"><div class="observation-detail-columns">' + details + '</div>' +
			(o.comments ? '<label class="observation-inline-notes"><span>Additional notes</span><textarea rows="2" readonly>' + esc(o.comments) + '</textarea></label>' : '') + '</div>' +
			(o.rectified ? '<section class="linked-rectification"><div class="psan-rectification-history"><strong>Rectified under COC ' + esc(o.rectified.cocId) + (o.rectified.date ? ' on ' + esc(o.rectified.date) : '') + '</strong></div></section>' : '') +
			'</article>';
	}

	function linkedGroups(observations) {
		var html = $.map(linkedRisk.severities, function (risk) {
			var rows = $.grep(observations, function (o) { return o.risk === risk; });
			if (!rows.length) return '';
			return '<section class="observation-severity-group"><h4 class="observation-severity-title severity-' + risk + '">' + categoryIcon(risk) + esc(linkedRisk.labels[risk]) + '</h4>' + $.map(rows, linkedCard).join('') + '</section>';
		}).join('');
		var unset = $.grep(observations, function (o) { return linkedRisk.severities.indexOf(o.risk) < 0; });
		return html + (unset.length ? '<section class="observation-severity-group"><h4 class="observation-severity-title">Severity not recorded</h4>' + $.map(unset, linkedCard).join('') + '</section>' : '');
	}

	function linkedOverview() {
		if (!tickedIds().length) return '';
		var stale = overviewStale();
		return '<section class="simple-overview linked-assessment-overview">' +
			'<div class="simple-issue-heading"><h3>Assessment overview based on your observations</h3><button type="button" class="ds-button' + (S.overview && !stale ? ' outline' : '') + ' coc-psan-generate">' + (S.overview ? 'Regenerate overview' : 'Generate assessment overview') + '</button></div>' +
			'<p>This overview reflects the original assessment and the observations marked rectified under this COC. Generate it after selecting all rectifications, then review and edit it.</p>' +
			(S.overview ?
				'<p class="simple-overview-status coc-psan-overview-status" role="status">' + (stale ? 'Needs updating — rectification or COC details changed.' : 'Generated from the latest rectification and COC details.') + '</p>' +
				'<label class="coc-field"><span>Assessment overview — editable</span><textarea class="form-control" rows="6" id="coc_psan_overview">' + esc(S.overview) + '</textarea></label>' +
				'<label class="psan-declaration-choice psan-overview-acknowledgement"><input type="checkbox" id="coc_psan_overview_ack"' + (S.overviewAck ? ' checked' : '') + (stale ? ' disabled' : '') + '><span>I have read and checked this updated assessment overview, made any necessary corrections, and confirm that it accurately reflects my assessment and the rectification recorded under this COC.</span></label>'
				: '') +
			'</section>';
	}

	/* "Do you need to create a PSAN?" sits at the top right of the card, as in the prototype */
	function createQuestion() {
		/* 17-11-2026: "Yes" is disabled for plumbers without the PSAN training (allow_psan 0) */
		var option = function (value, label) { return '<label><input type="radio" name="coc_psan_create" value="' + value + '"' + (S.create === value ? ' checked' : '') + (value === 'yes' ? ' <?php echo $allow_psan == '0' ? 'disabled': '' ?>' : '') + '><span>' + label + '</span></label>'; };
		return '<div class="psan-question coc-psan-create-question"><h3>Do you need to create a PSAN?</h3><div class="segmented">' + option('yes', 'Yes') + option('no', 'No') + '</div></div>';
	}

	function reasonPanel() {
		var reasons = $.map(P.reasons, function (label, key) { return '<option value="' + esc(key) + '"' + (S.reason === key ? ' selected' : '') + '>' + esc(label) + '</option>'; }).join('');
		return '<div class="psan-panel coc-psan-no-panel">' +
			'<label class="psan-field coc-field"><span>Reason</span><select class="form-control" id="coc_psan_reason"><option value="">Select a reason</option>' + reasons + '</select></label>' +
			(S.reason === OWN_NOTICE ?
				'<div class="psan-own-document">' +
					(S.notice ?
						'<p class="coc-psan-notice-file"><a href="' + esc(S.notice.url) + '" target="_blank" rel="noopener">' + esc(S.notice.name) + '</a> <button type="button" class="text-button coc-psan-notice-remove">Remove document</button></p>' :
						'<button type="button" class="psan-upload coc-psan-notice-add"><span><strong>Drag and Drop Assessment Notice here</strong><small>Or click to upload · PDF, JPG or PNG · up to 20 MB</small></span></button>') +
					'<input type="file" id="coc_psan_notice_file" accept="application/pdf,image/jpeg,image/png" hidden>' +
				'</div>' : '') +
			'</div>';
	}

	function ensureEditor() {
		if (newEditor || !window.CocPsanNew) return newEditor;
		newEditor = window.CocPsanNew.create({
			host: $newHost,
			draft: P.newDraft,
			cfg: editorCfg,
			types: P.installationTypes || [],
			api: api,
			onChange: function () { renderInputs(); syncDeclaration(); api.refreshProgress(); }
		});
		return newEditor;
	}

	function creating() { return !linked() && !S.linkMissing && S.linkChoice === 'no' && S.create === 'yes'; }

	function renderSection() {
		var html;
		$card.toggleClass('coc-psan-has-question', !linked() && !S.linkMissing && S.linkChoice === 'no');

		if (S.linkMissing) {
			html = '<p class="coc-psan-note">The linked PSAN is no longer available. Unlink it under “Link an existing PSAN?” and choose again.</p>';
		} else if (linked()) {
			var d = S.linked;
			var open = $.grep(d.observations, function (o) { return !o.rectified; }).length;
			html = '<section class="psan-linked-conditions">' +
				'<div class="psan-coc-intro"><strong>Linked PSAN · ' + esc(d.number) + '</strong>' +
				'<p>The original assessment and photos are locked. Record rectification separately below; it takes effect when this COC is logged.</p>' +
				'<a class="ds-button outline" data-view-linked-psan href="' + esc(d.viewUrl) + '" target="_blank" rel="noopener">View PSAN</a></div>' +
				(d.overview ? '<section class="simple-overview card"><h3>Assessment overview</h3><p class="linked-overview-copy">' + esc(d.overview) + '</p></section>' : '') +
				'<section class="simple-observed-block"><div class="simple-issue-heading"><div><h3>Observations</h3><p>' + (d.observations.length ? (open ? 'Tick observations rectified by the work covered in this COC.' : 'All observations on this PSAN are already rectified.') : 'This PSAN has no observations.') + '</p></div></div>' +
				'<div class="simple-issue-list">' + linkedGroups(d.observations) + '</div>' + linkedOverview() + '</section>' +
				'</section>';
		} else if (S.linkChoice === 'no') {
			html = createQuestion() + (S.create === 'no' ? reasonPanel() : '');
		} else {
			html = '<p class="psan-flow-help">Choose whether to link an existing PSAN at the start of this COC. If there isn’t one, you can create a new notice here.</p>';
		}

		$dyn.html(html);
		if (creating()) ensureEditor();
		$newHost.prop('hidden', !creating());
		if (creating() && newEditor) newEditor.render();
		renderInputs();
		syncDeclaration();
	}

	/* The posted fields, rebuilt from the state */
	function renderInputs() {
		var inputs = [];
		var add = function (name, value) { inputs.push('<input type="hidden" name="' + name + '" value="' + esc(value) + '">'); };

		if (linked()) {
			$.each(tickedIds(), function (i, id) { add('psan_rectified[]', id); });
			add('psan_overview', S.overview);
			add('psan_overview_for', (S.overviewFor || []).join(','));
			add('psan_overview_ack', S.overviewAck && !overviewStale() ? '1' : '0');
		} else if (S.linkChoice === 'no') {
			add('psan_choice', S.create === 'no' ? 'none' : (S.create === 'yes' ? 'new' : ''));
			add('psan_reason', S.create === 'no' ? S.reason : '');
			if (S.create === 'yes' && newEditor) add('psan_new_draft', newEditor.serialize());
		}
		$('#coc_psan_inputs').html(inputs.join(''));
	}

	/* A new PSAN or the plumber's own notice goes with the COC, so the declaration covers it too */
	function syncDeclaration() {
		var $list = $('.coc-declaration-statements');
		var accompanies = !linked() && S.linkChoice === 'no' && (S.create === 'yes' || (S.create === 'no' && S.reason === OWN_NOTICE));
		$list.find('.coc-psan-declaration').remove();
		if (accompanies) {
			$list.append('<li class="coc-psan-declaration">Where a PSAN or assessment notice accompanies this COC, I also confirm that it accurately records my assessment and observations, and that I completed the assessment in accordance with my professional judgement and applicable requirements.</li>');
		}
	}

	$card.on('change', '[data-rectify]', function () {
		S.rectified[$(this).data('rectify')] = this.checked;
		S.overviewAck = false;
		renderSection();
		api.refreshProgress();
	});

	$card.on('click', '.coc-psan-generate', function () {
		var d = S.linked;
		var ids = tickedIds();
		var selected = {};
		$.each(ids, function (i, id) { selected[id] = true; });
		var work = $.trim($('#form [name="installation_detail"]').val() || '');

		S.overview = 'Assessment follow-up — ' + d.number + '\nWork completion date: ' + ($.trim($('#form [name="completion_date"]').val() || '') || 'Not recorded') + '\n\n' +
			$.map(d.observations, function (o, i) {
				var status = selected[o.id] ? PENDING_TEXT : (o.rectified ? 'Previously rectified under COC ' + o.rectified.cocId : 'Remains outstanding');
				return (i + 1) + '. ' + (o.item || o.area || 'Observation') + '\nStatus: ' + status;
			}).join('\n\n') +
			'\n\nWork covered by this COC: ' + (work || 'Not recorded');
		S.overviewFor = ids;
		S.overviewBasis = basis();
		S.overviewAck = false;
		renderSection();
		api.refreshProgress();
		$('#coc_psan_overview').trigger('focus');
	});

	$card.on('input', '#coc_psan_overview', function () {
		S.overview = this.value;
		S.overviewAck = false;
		$('#coc_psan_overview_ack').prop('checked', false);
		renderInputs();
	});

	$card.on('change', '#coc_psan_overview_ack', function () {
		S.overviewAck = this.checked;
		renderInputs();
	});

	$card.on('change', 'input[name="coc_psan_create"]', function () {
		S.create = this.value;
		renderSection();
		api.refreshProgress();
	});

	$card.on('change', '#coc_psan_reason', function () {
		S.reason = this.value;
		renderSection();
		api.refreshProgress();
	});

	function uploadNotice(file) {
		if (!file) return;
		if (['application/pdf', 'image/jpeg', 'image/png'].indexOf(file.type) === -1 || file.size > 20 * 1024 * 1024) return api.toast('Upload a PDF, JPG or PNG file up to 20 MB.');

		var data = new FormData();
		data.append('coc_id', config.cocId);
		data.append('notice', file);
		api.toast('Uploading ' + file.name + '…');
		post('psanNotice', data, { processData: false, contentType: false }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.notice = response.notice;
			renderSection();
			api.refreshProgress();
			api.toast('Assessment notice uploaded.');
		}).fail(function () {
			api.toast('The notice could not be uploaded. Check your connection and try again.');
		});
	}

	$card.on('click', '.coc-psan-notice-add', function () { $('#coc_psan_notice_file').trigger('click'); });
	$card.on('change', '#coc_psan_notice_file', function () {
		var file = this.files[0];
		this.value = '';
		uploadNotice(file);
	});
	$card.on('dragover', '.coc-psan-notice-add', function (e) { e.preventDefault(); $(this).addClass('is-dragging'); });
	$card.on('dragleave', '.coc-psan-notice-add', function () { $(this).removeClass('is-dragging'); });
	$card.on('drop', '.coc-psan-notice-add', function (e) {
		e.preventDefault();
		$(this).removeClass('is-dragging');
		var files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
		if (files && files.length) uploadNotice(files[0]);
	});

	$card.on('click', '.coc-psan-notice-remove', function () {
		post('psanNoticeRemove', { coc_id: config.cocId }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.notice = null;
			renderSection();
			api.refreshProgress();
		}).fail(function () {
			api.toast('The notice could not be removed. Try again.');
		});
	});

	/* A change to the work details can make the generated rectification overview out of date */
	$('#form').on('input change', '[name="completion_date"], [name="installation_detail"]', function () {
		if (!linked() || !S.overview) return;
		var wasStale = $card.find('.coc-psan-overview-status').text().indexOf('Needs updating') === 0;
		if (overviewStale() !== wasStale) {
			if (overviewStale()) S.overviewAck = false;
			renderSection();
		}
	});

	/* The log confirmation says what will happen to the PSAN */
	$('#otpmodal').on('show.bs.modal', function () {
		var $list = $(this).find('.noticebox ul');
		$list.find('.coc-psan-log-notice').remove();
		var count = linked() ? tickedIds().length : 0;
		if (count) {
			$list.append('<li class="coc-psan-log-notice">Logging will record ' + count + ' observation' + (count === 1 ? '' : 's') + ' on ' + esc(S.linked.number) + ' as rectified under this COC. The original PSAN assessment stays unchanged.</li>');
		} else if (creating()) {
			$list.append('<li class="coc-psan-log-notice">Logging will also issue the new PSAN, add it to PSAN Documents and lock both documents. Original observations cannot be edited afterwards.</li>');
		}
	});

	/* ---------- Progress ---------- */
	function missing(part) {
		var items = [];
		var add = function (section, selector, label) { items.push({ section: section, selector: selector, label: label }); };

		if (part === 'start') {
			if (S.linkMissing) add('#psan-link-start', '.coc-psan-unlink', 'Linked PSAN');
			else if (!answered()) add('#psan-link-start', S.linkChoice === 'yes' ? (S.candidate ? '.coc-psan-link' : '#select_psan_record') : 'input[name="psan_link_choice"]:first', 'PSAN question');
			return items;
		}

		if (!answered() || S.linkMissing) return items;

		if (linked()) {
			if (tickedIds().length) {
				if (!S.overview) add('.coc-psan-card', '.coc-psan-generate', 'PSAN overview');
				else if (overviewStale()) add('.coc-psan-card', '.coc-psan-generate', 'Regenerate PSAN overview');
				else if (!S.overviewAck) add('.coc-psan-card', '#coc_psan_overview_ack', 'Acknowledge PSAN overview');
			}
		} else if (S.create === 'yes') {
			if (newEditor) items = items.concat(newEditor.missing());
		} else if (S.create !== 'no') {
			add('.coc-psan-card', 'input[name="coc_psan_create"]:first', 'Do you need to create a PSAN?');
		} else if (!S.reason) {
			add('.coc-psan-card', '#coc_psan_reason', 'Reason for no PSAN');
		} else if (S.reason === OWN_NOTICE && !S.notice) {
			add('.coc-psan-card', '.coc-psan-notice-add', 'Assessment notice');
		}
		return items;
	}

	window.CocPsan = { missing: missing };

	function render() {
		renderStart();
		renderSection();
		api.refreshProgress();
	}

	if (S.linked) S.candidate = String(S.linked.id);
	if (linked()) lockOwner(S.linked);

	/* Opened from an issued PSAN's "Link to an available COC" (?psan=<id>): start with "Yes" and that PSAN selected.
	   The plumber still clicks "Link PSAN & use these details", because linking replaces the owner and address straight away. */
	var wantedPsan = (window.location.search.match(/[?&]psan=(\d+)/) || [])[1];
	if (wantedPsan) {
		if (!S.linked && !S.linkMissing) {
			if (optionById(wantedPsan)) {
				S.linkChoice = 'yes';
				S.candidate = wantedPsan;
				$('input[name="psan_link_choice"][value="yes"]').prop('checked', true);
				$('#select_psan_record').val(wantedPsan);
			} else {
				api.toast('That PSAN can no longer be linked to a COC.');
			}
		}
		/* Drop ?psan= so a reload or a later unlink does not select it again */
		if (window.history && history.replaceState) history.replaceState(null, '', window.location.pathname + window.location.search.replace(/([?&])psan=\d+&?/, '$1').replace(/[?&]$/, '') + window.location.hash);
	}

	render();
});
    </script>
<?php } else { ?>
    <script>
        (function() {
            var viewer = document.getElementById('coc_photo_viewer');
            var image = viewer.querySelector('img');

            document.addEventListener('click', function(e) {
                var link = e.target.closest('.coc-issued-photo-dialog-link');
                if (!link) return;
                e.preventDefault();
                document.getElementById('coc_photo_viewer_title').textContent = link.dataset.photoTitle;
                image.src = link.href;
                image.alt = link.querySelector('img').alt;
                viewer.showModal();
            });

            viewer.querySelector('.coc-photo-viewer-close').addEventListener('click', function() {
                viewer.close();
            });
            // A click on the dark area outside the popup lands on the dialog itself
            viewer.addEventListener('click', function(e) {
                if (e.target === viewer) viewer.close();
            });
            viewer.addEventListener('close', function() {
                image.removeAttribute('src');
            });
        })();
    </script>
<?php } ?>
