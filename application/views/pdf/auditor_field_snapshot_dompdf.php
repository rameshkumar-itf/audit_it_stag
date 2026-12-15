<?php
/**
 * Auditor Field - Plumber and COC Review Summary
 * HTML template intended for Dompdf (A4 portrait).
 *
 * Expected data (all optional):
 * $audit = [
 *   'coc_number'=>'...', 'audit_date'=>'...', 'access_granted_by'=>'...',
 *   'licensed_plumber_present'=>'Yes|No', 'coc_completed_correctly'=>'Yes|No',
 *   'workmanship'=>'Very Poor|Poor|Fair|Good|Excellent', 'comments'=>'...',
 *   'plumber_name'=>'...', 'registration_no'=>'...', 'specialisations'=>[],
 *   'plumber_image'=>'/absolute/path/or/url', 'date_coc_logged'=>'...',
 *   'installation_type_code'=>'1, 2, 3', 'professional_overview'=>'...',
 *   'professional_standing'=>[], 'audit_coc_details_image'=>'...',
 *   'submitted_images'=>[], 'top_audit_fails'=>[], 'system_assessment_notice'=>'...'
 * ];
 *
 * Usage:
 * require 'vendor/autoload.php';
 * $audit = [...];
 * ob_start(); include 'auditor_field_snapshot_template.php'; $html = ob_get_clean();
 * $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => true]);
 * $dompdf->loadHtml($html); $dompdf->setPaper('A4', 'portrait'); $dompdf->render();
 * $dompdf->stream('auditor-field-summary.pdf', ['Attachment' => false]);
 */
$audit = $audit ?? [];
$esc = static function ($value): string {
    if (is_array($value)) $value = implode(', ', $value);
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$val = static function (string $key, $default = '') use (&$audit) {
    return $audit[$key] ?? $default;
};
$checked = static function ($actual, $expected): string {
    return (string)$actual === (string)$expected ? '&#9745;' : '&#9744;';
};
$logoPath = $val('logo_path', ''); // Optional path/URL to PIRB logo.
$plumberImage = $val('plumber_image', '');
$detailsImage = $val('audit_coc_details_image', '');
$submittedImages = $val('submitted_images', []);
$topFails = $val('top_audit_fails', []);
$standing = $val('professional_standing', []);
$commentLines = max(7, (int)$val('comment_lines', 8));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Plumber and COC Review Summary</title>
<style>
@page { size: A4 portrait; margin: 11mm 10mm 13mm; }
* { box-sizing: border-box; }
body { margin:0; font-family: DejaVu Sans, Arial, sans-serif; color:#171717; font-size:9pt; }
.page { position:relative; width:100%; }
.page-break { page-break-before:always; }
.brand { display:table; width:100%; min-height:25mm; margin-bottom:4mm; }
.brand > * { display:table-cell; vertical-align:middle; }
.brand > div:last-child { padding-left:10px; }
.logo { width:49mm; max-height:22mm; object-fit:contain; }
.logo-placeholder { width:49mm; height:20mm; border-bottom:1px solid #aaa; color:#6d6d6d; font: bold 10pt Georgia,serif; display:flex; align-items:center; justify-content:center; text-align:center; }
h1 { font-family: Georgia, "Times New Roman", serif; font-size:22pt; margin:0 0 1mm; font-weight:bold; }
.subtitle { font-family:Georgia,"Times New Roman",serif; font-size:12pt; margin-bottom:1mm; }
.cocline { font-family:Georgia,"Times New Roman",serif; font-size:11pt; }
.section-title { background:#194568; color:white; font:bold 11pt Georgia,serif; padding:2.5mm 3mm; border-radius:2mm 2mm 0 0; }
.panel { border:1px solid #c9cdd0; border-radius:2mm; overflow:hidden; margin-bottom:5mm; }
.panel-body { padding:3mm; }
.audit-grid { width:100%; }
.audit-grid .field { width:49%; display:inline-block; vertical-align:top; margin-bottom:3mm; }
.field { min-height:6mm; }
.field strong { font-family:Georgia,"Times New Roman",serif; white-space:nowrap; font-size:9pt; }
.line { display:inline-block; border:1px solid #ddd; min-height:6mm; width:38%; padding:1mm; vertical-align:middle; }
.options { white-space:nowrap; font-family:Georgia,"Times New Roman",serif; }
.workmanship { margin-top:2mm; }
.comments { border:1px solid #d4d4d4; border-radius:2mm; padding:2.5mm 3mm; margin-top:2mm; }
.comments-label { font-family:Georgia,"Times New Roman",serif; font-weight:bold; margin-bottom:2mm; }
.comment-line { height:6.4mm; border-bottom:1px dotted #555; }
.two-col { width:100%; border-collapse:separate; border-spacing:3mm 0; }
.profile-body { padding:3mm; }
.profile-head { font:bold 10.5pt Georgia,serif; margin-bottom:2mm; }
.profile-top { display:table; width:100%; min-height:27mm; }
.profile-top > div:first-child { display:table-cell; vertical-align:top; }
.profile-top > img, .profile-top > .photo-placeholder { display:table-cell; vertical-align:top; }
.plumber-photo { width:25mm; height:27mm; border:1px solid #222; }
.photo-placeholder { width:25mm; height:27mm; border:1px solid #222; text-align:center; font:9pt Georgia,serif; padding:1mm; }
.muted-label { font-size:8pt; font-weight:bold; margin-top:3mm; border-bottom:1px solid #ddd; padding-bottom:1mm; }
.small-lines { line-height:1.55; }
.overview { position:relative; min-height:35mm; padding:2mm; line-height:1.35; border:1px solid #ddd; border-radius:2mm; margin-top:2mm; font-size:7.5pt; }
.ai-note { position:absolute; right:3mm; bottom:3mm; width:25mm; background:#075071; color:white; text-align:center; padding:3mm 2mm; border-radius:2mm; font-size:7pt; }
.standing-table { width:100%; border-collapse:collapse; font-size:7pt; margin-top:2mm; }
.standing-table td { padding:1.2mm; border-bottom:1px solid #ddd; }
.standing-table td:last-child { text-align:right; }
.details-placeholder { min-height:52mm; display:flex; align-items:center; justify-content:center; text-align:center; border:1px solid #eee; color:#777; margin-top:3mm; }
.details-image { max-width:100%; max-height:68mm; object-fit:contain; margin-top:3mm; }
.footer { position:fixed; bottom:-8mm; left:0; right:0; text-align:center; font-size:6.2pt; line-height:1.35; border-top:1px solid #ddd; padding-top:1.5mm; color:#333; }
.page-heading-right { text-align:right; font:11pt Georgia,serif; margin-bottom:8mm; }
.gallery { padding:4mm; }
.gallery table { width:100%; table-layout:fixed; }
.gallery td { width:25%; padding:2mm; vertical-align:top; }
.gallery img { width:100%; height:43mm; border:1px solid #ddd; }
.gallery-empty { min-height:35mm; color:#777; text-align:center; padding:15mm; }
.fails { width:100%; border-collapse:collapse; table-layout:fixed; font-size:7pt; }
.fails th { background:#d4d4d4; font-weight:bold; text-align:center; }
.fails th,.fails td { border:1px solid #222; padding:1.2mm 1mm; height:5.8mm; overflow-wrap:break-word; }
.fails th:nth-child(1){width:7%}.fails th:nth-child(2){width:19%}.fails th:nth-child(3){width:19%}.fails th:nth-child(4){width:25%}.fails th:nth-child(5){width:22%}.fails th:nth-child(6){width:8%}
.notice { min-height:115mm; position:relative; text-align:center; padding-top:15mm; }
.notice-card { width:100%; height:80mm; border:1px solid #d1d1d1; border-radius:2mm; }
.notice-card .section-title { text-align:center; }
.notice-placeholder { text-align:center; margin-top:25mm; color:#777; font:14pt Georgia,serif; }

</style>
</head>
<body>
<div class="page">
  <div class="brand">
    <?php if ($logoPath): ?><img class="logo" src="<?= $esc($logoPath) ?>" alt="Plumbing Industry Registration Board"><?php else: ?>
      <div class="logo-placeholder">PLUMBING INDUSTRY<br>REGISTRATION BOARD</div>
    <?php endif; ?>
    <div>
      <h1>Auditor Field</h1>
      <div class="subtitle">Plumber and COC Review Summary</div>
      <div class="cocline">COC No: <?= $esc($val('coc_number', '{COC Number}')) ?></div>
    </div>
  </div>

  <div class="panel">
    <div class="section-title">Audit Review</div>
    <div class="panel-body">
      <div class="audit-grid">
        <div class="field"><strong>Date of Audit:</strong><span class="line"><?= $esc($val('audit_date')) ?></span></div>
        <div class="field"><strong>Access Granted by:</strong><span class="line"><?= $esc($val('access_granted_by')) ?></span></div>
        <div class="field"><strong>Licensed Plumber Present:</strong><span class="options"><?= $checked($val('licensed_plumber_present'), 'Yes') ?> Yes&nbsp;&nbsp; <?= $checked($val('licensed_plumber_present'), 'No') ?> No</span></div>
        <div class="field"><strong>COC Completed Correctly:</strong><span class="options"><?= $checked($val('coc_completed_correctly'), 'Yes') ?> Yes&nbsp;&nbsp; <?= $checked($val('coc_completed_correctly'), 'No') ?> No</span></div>
      </div>
      <div class="workmanship"><strong>Overall Workmanship:</strong>
        <span class="options"><?= $checked($val('workmanship'), 'Very Poor') ?> Very Poor</span>
        <span class="options"><?= $checked($val('workmanship'), 'Poor') ?> Poor</span>
        <span class="options"><?= $checked($val('workmanship'), 'Fair') ?> Fair</span>
        <span class="options"><?= $checked($val('workmanship'), 'Good') ?> Good</span>
        <span class="options"><?= $checked($val('workmanship'), 'Excellent') ?> Excellent</span>
      </div>
      <div class="comments">
        <div class="comments-label">Note/General Comments:</div>
        <?php
        $lines = preg_split('/\R/', (string)$val('comments', ''));
        for ($i=0; $i<$commentLines; $i++):
        ?><div class="comment-line"><?= isset($lines[$i]) ? $esc($lines[$i]) : '&nbsp;' ?></div><?php endfor; ?>
      </div>
    </div>
  </div>

  <table class="two-col"><tr><td style="width:46%; vertical-align:top; padding:0;">
    <div class="panel">
      <div class="section-title">PLUMBER PROFILE</div>
      <div class="profile-body">
        <div class="profile-top">
          <div class="small-lines">
            <div>Plumber Name: <?= $esc($val('plumber_name', '{Name/Surname}')) ?></div>
            <div>Registration No: <?= $esc($val('registration_no', '{Reg No}')) ?></div>
            <div>Specialisations: <?= $esc($val('specialisations')) ?></div>
          </div>
          <?php if ($plumberImage): ?><img class="plumber-photo" src="<?= $esc($plumberImage) ?>" alt="Plumber"><?php else: ?><div class="photo-placeholder">Image of<br>Plumber</div><?php endif; ?>
        </div>
        <div class="muted-label">Contact Information</div>
        <div class="small-lines">
          <?php if ($val('work_phone')): ?>Phone (Work): <?= $esc($val('work_phone')) ?><br><?php endif; ?>
          <?php if ($val('mobile_phone')): ?>Phone (Mobile): <?= $esc($val('mobile_phone')) ?><br><?php endif; ?>
          <?php if ($val('email')): ?>Email Address: <?= $esc($val('email')) ?><?php endif; ?>
        </div>
        <div class="profile-head" style="margin-top:3mm">Professional Overview of Plumber</div>
        <div class="overview"><?= nl2br($esc($val('professional_overview', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'))) ?><div class="ai-note">This is the AI<br>general<br>overview.</div></div>
        <div class="profile-head" style="margin-top:3mm">Professional Standing Snapshot</div>
        <table class="standing-table">
          <?php
          $defaultStanding = ['Professional Standing Certificate'=>'(Status)', 'Professional Performance Score'=>'(Status)', 'Audit Performance Score'=>'(Status)', 'CPD Score'=>'(Status)', 'Corrective Actions Completed'=>'(No)', 'Corrective Actions Outstanding'=>'(No)'];
          foreach (($standing ?: $defaultStanding) as $label=>$status):
          ?><tr><td><?= $esc($label) ?></td><td><?= $esc($status) ?></td></tr><?php endforeach; ?>
        </table>
      </div>
    </div>
    </td><td style="width:54%; vertical-align:top; padding:0;">
    <div class="panel">
      <div class="section-title">AUDIT/COC DETAILS</div>
      <div class="profile-body">
        <div>Date of COC Logged: <?= $esc($val('date_coc_logged')) ?></div>
        <div style="margin-top:5mm">Installation Type (Code): <?= $esc($val('installation_type_code', '1, 2, 3')) ?></div>
        <?php if ($detailsImage): ?><img class="details-image" src="<?= $esc($detailsImage) ?>" alt="Audit and COC details"><?php else: ?>
          <div class="details-placeholder">Audit / COC details<br>image or summary</div>
        <?php endif; ?>
        <?php if ($val('installation_details')): ?>
          <div class="profile-head" style="margin-top:4mm">Installation Details</div>
          <div class="overview"><?= nl2br($esc($val('installation_details'))) ?></div>
        <?php endif; ?>
      </div>
    </div>
    </td></tr></table>
  <div class="footer">© Plumbing Industry Registration Board (PIRB). This Plumber and COC Review Summary remains the property of PIRB. Unauthorised copying, alteration,<br> reproduction or use of this review, including any misrepresentation, is strictly prohibited.</div>
</div>

<div class="page page-break">
  <div class="page-heading-right">Plumber and COC Review Summary<br>COC No: <?= $esc($val('coc_number', '{COC Number}')) ?></div>
  <div class="panel">
    <div class="section-title">Submitted Images/Files</div>
    <div class="gallery">
      <?php if ($submittedImages): ?>
      <table><tbody>
      <?php foreach (array_chunk(array_slice($submittedImages, 0, 8), 4) as $imageRow): ?><tr>
        <?php foreach ($imageRow as $image): ?><td><img src="<?= $esc(is_array($image) ? ($image['src'] ?? '') : $image) ?>" alt="Submitted audit image"></td><?php endforeach; ?>
        <?php for ($blank = count($imageRow); $blank < 4; $blank++): ?><td></td><?php endfor; ?>
      </tr><?php endforeach; ?>
      </tbody></table>
      <?php else: ?><div class="gallery-empty">Submitted images/files will appear here.</div><?php endif; ?>
    </div>
  </div>
  <div class="panel" style="margin-top:12mm">
    <div class="section-title">Top 20 Audit fails</div>
    <div class="panel-body">
      <table class="fails">
        <thead><tr><th>No</th><th>Installation type</th><th>Installation subtype</th><th>Statement</th><th>Findings</th><th>Finding Count</th></tr></thead>
        <tbody>
        <?php for ($i=0; $i<20; $i++):
          $item = $topFails[$i] ?? [];
        ?><tr>
          <td><?= $i+1 ?></td>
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
  <div class="page-heading-right">Plumber and COC Review Summary<br>COC No: <?= $esc($val('coc_number', '{COC Number}')) ?></div>
  <div class="panel">
    <div class="section-title">System Assessment Notice</div>
    <div class="panel-body notice">
      <div class="notice-card">
        <div class="section-title">System Assessment Notice</div>
        <div class="notice-placeholder"><?= nl2br($esc($val('system_assessment_notice', 'To be advised once new SAN is completed'))) ?></div>
      </div>
    </div>
  </div>
  <div class="footer">© Plumbing Industry Registration Board (PIRB). This Plumber and COC Review Summary remains the property of PIRB. Unauthorised copying, alteration,<br> reproduction or use of this review, including any misrepresentation, is strictly prohibited.</div>
</div>
</body>
</html>
