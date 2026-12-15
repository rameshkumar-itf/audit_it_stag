<?php
/**
 * PSAN – PIRB System Assessment Notice
 * dompdf HTML template
 *
 * Expects: $d (array) – see generate_psan.php for the data shape.
 * Helpers:  e(), icon(), imgSrc(), nl2p()
 *
 * dompdf notes:
 *  - Layout is table based (no flexbox / grid).
 *  - Header & footer use position:fixed and repeat on every page.
 *  - Page numbers are injected in generate_psan.php via $canvas->page_text().
 */

// ---- Severity / risk-type configuration -------------------------------------
$SEV = [
    'critical' => ['label' => 'Critical', 'sub' => 'Urgent attention required',    'color' => '#c0392b', 'bg' => '#fdecea', 'border' => '#f1b2ab', 'icon' => 'sev-critical',
                   'legend' => 'A serious condition that may pose an immediate risk to people, property or the plumbing system and requires urgent attention.'],
    'high'     => ['label' => 'High',     'sub' => 'Prompt attention recommended', 'color' => '#e0701f', 'bg' => '#fdf1e6', 'border' => '#f3c69e', 'icon' => 'sev-high',
                   'legend' => 'A significant condition that should be assessed and addressed as soon as reasonably possible.'],
    'medium'   => ['label' => 'Medium',   'sub' => 'Attention recommended',        'color' => '#c9a21a', 'bg' => '#fdf8e3', 'border' => '#ecd98a', 'icon' => 'sev-medium',
                   'legend' => 'A condition that should be addressed to prevent further deterioration, inconvenience or future risk.'],
    'low'      => ['label' => 'Low',      'sub' => 'For your information',         'color' => '#2e8b57', 'bg' => '#e9f6ee', 'border' => '#a9dcbb', 'icon' => 'sev-low',
                   'legend' => 'A lower-priority condition that can generally be considered during planned maintenance or future work.'],
];
$RISK = [
    'safety' => ['label' => 'Safety',             'icon' => 'shield-line'],
    'system' => ['label' => 'System performance', 'icon' => 'system'],
];

$counts = ['critical' => 0, 'high' => 0, 'medium' => 0, 'low' => 0];
$riskCounts = ['safety' => 0, 'system' => 0];
foreach ($d['observations'] as $o) {
    $counts[$o['severity']]  = ($counts[$o['severity']] ?? 0) + 1;
    $riskCounts[$o['risk']]  = ($riskCounts[$o['risk']] ?? 0) + 1;
}
$total = count($d['observations']);
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>PSAN <?= e($d['psan_ref']) ?></title>
<style>
    @page { margin: 40mm 12mm 21mm 12mm; }

    * { box-sizing: border-box; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 8.5pt; color: #333; margin: 0; padding: 0; line-height: 1.3; }
    p { margin: 0 0 3px 0; }
    table { border-collapse: collapse; width: 100%; }
    td, th { vertical-align: top; padding: 0; }

    /* ---------- Colours ---------- */
    .blue   { color: #1b4f82; }
    .green  { color: #2e8b57; }
    .muted  { color: #666; }
    .bold   { font-weight: bold; }
    .small  { font-size: 7.5pt; }
    .center { text-align: center; }
    .right  { text-align: right; }

    /* ---------- Fixed header ---------- */
    #header { position: fixed; top: -35mm; left: 0; right: 0; height: 32mm; }
    #header .title   { font-size: 15pt; font-weight: bold; color: #1b4f82; letter-spacing: 0.3px; }
    #header .subtitle{ font-size: 9pt; font-weight: bold; color: #1b4f82; margin-top: 2px; }
    .ref-card { border: 1px solid #c9d6e4; border-radius: 6px; padding: 7px 10px; background: #fff; }
    .ref-card .lbl { font-size: 7.5pt; color: #555; }
    .ref-card .val { font-size: 9pt; font-weight: bold; color: #1b4f82; }
    .notice-band { background: #eaf2fb; border: 1px solid #c9d6e4; border-radius: 6px; padding: 8px 10px; }

    /* ---------- Fixed footer ---------- */
    #footer { position: fixed; bottom: -17mm; left: 0; right: 0; height: 18mm; text-align: center; font-size: 6.8pt; color: #666; }
    #footer .copy { font-weight: bold; color: #444; margin-top: 3px; }

    /* ---------- Cards ---------- */
    .card { border: 1px solid #c9d6e4; border-radius: 8px; padding: 7px 12px; margin-bottom: 5px; background: #fff; }
    .card-green { background: #eef7f0; border-color: #bfe0c9; }
    .card-blue  { background: #eaf2fb; border-color: #c9d6e4; }
    .card-title { font-size: 12pt; font-weight: bold; color: #1b4f82; margin-bottom: 4px; }
    .card-title.green { color: #2e8b57; }
    .section-title { font-size: 11pt; font-weight: bold; color: #1b4f82; }
    .avatar { width: 44px; height: 44px; border-radius: 22px; background: #d6e4f3; text-align: center; vertical-align: middle; }

    /* ---------- Detail tables ---------- */
    .details td { padding: 3px 4px; border-bottom: 1px solid #e3eaf1; font-size: 8pt; vertical-align: middle; line-height: 1.25; }
    .details tr:last-child td { border-bottom: none; }
    .details .ic { width: 16px; padding: 2px 0; }
    .details .k { font-weight: bold; color: #1b4f82; width: 44%; }

    /* ---------- Summary tiles ---------- */
    .tile { border: 1px solid #c9d6e4; border-radius: 8px; text-align: center; padding: 10px 4px; height: 112px; background: #f4f7fb; }
    .tile .t-lbl { font-size: 8pt; font-weight: bold; margin-top: 6px; }
    .tile .t-num { font-size: 22pt; font-weight: bold; margin: 2px 0; }
    .tile .t-sub { font-size: 6.8pt; }
    .grp-head { font-size: 9pt; font-weight: bold; color: #1b4f82; text-align: center; }
    .grp-sub  { font-size: 7pt; color: #555; text-align: center; margin-bottom: 6px; }

    /* ---------- Page 2 ---------- */
    .page-break { page-break-before: always; }
    .bar { background: #1b4f82; color: #fff; font-size: 12pt; font-weight: bold; padding: 8px 12px; border-radius: 4px; margin-bottom: 8px; }
    .legend td { width: 25%; text-align: center; padding: 6px 8px; border-right: 1px solid #c9d6e4; font-size: 8pt; }
    .legend td:last-child { border-right: none; }
    .legend .l-title { font-size: 11pt; font-weight: bold; margin-bottom: 4px; }

    .obs { border: 1px solid #c9d6e4; border-radius: 8px; margin-bottom: 10px; page-break-inside: avoid; }
    .obs .side { width: 38px; background: #1b4f82; border-radius: 8px 0 0 8px; vertical-align: middle; text-align: center; }
    .obs .side .rot { color: #fff; font-size: 8pt; font-weight: bold; transform: rotate(-90deg); transform-origin: center center; width: 150px; margin-left: -56px; white-space: nowrap; }
    .obs .body { padding: 10px 12px; }
    .obs .heading { font-size: 11pt; font-weight: bold; color: #333; }
    .obs .risk-lbl { font-size: 7pt; font-weight: bold; color: #1b4f82; text-align: right; white-space: nowrap; }
    .obs .photos img { border: 1px solid #c9d6e4; border-radius: 4px; }
    .obs-details td { padding: 5px 6px; border-bottom: 1px solid #e3eaf1; font-size: 8.5pt; }
    .obs-details tr:last-child td { border-bottom: none; }
    .obs-details .k { font-weight: bold; color: #1b4f82; width: 34%; }
    .sev-banner { border: 2px solid; border-radius: 4px; text-align: center; padding: 7px; font-weight: bold; font-size: 10pt; margin-top: 8px; }
</style>
</head>
<body>

<!-- ======================= HEADER (repeats) ======================= -->
<div id="header">
    <table>
        <tr>
            <td style="width:68%; padding-right:8px;">
                <table>
                    <tr>
                        <td style="width:120px; vertical-align:middle;">
                            <?php if (!empty($d['logo'])): ?>
                                <img src="<?= imgSrc($d['logo']) ?>" style="width:120px;" alt="PIRB" />
                            <?php endif; ?>
                        </td>
                        <td style="vertical-align:middle; padding-left:8px;">
                            <div class="title">SYSTEM ASSESSMENT NOTICE</div>
                            <div class="subtitle">Professional Plumbing System Condition Report</div>
                        </td>
                    </tr>
                </table>
                <div class="notice-band" style="margin-top:6px;">
                    <table>
                        <tr>
                            <td style="width:44px; vertical-align:middle;"><?= icon('info', '#1b4f82', 32) ?></td>
                            <td style="vertical-align:middle;">
                                <div class="bold blue" style="font-size:9.5pt;">This is a PIRB System Assessment Notice.</div>
                                <div class="small">It records the condition of the plumbing assessed and does not replace a PIRB Certificate of Compliance (COC).</div>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td style="width:32%;">
                <div class="ref-card">
                    <table>
                        <tr>
                            <td style="width:26px; padding:3px 0;"><?= icon('document', '#1b4f82', 18) ?></td>
                            <td style="padding:3px 0;"><div class="lbl">PSAN Reference</div><div class="val"><?= e($d['psan_ref']) ?></div></td>
                        </tr>
                        <tr>
                            <td style="padding:3px 0;"><?= icon('link', '#1b4f82', 18) ?></td>
                            <td style="padding:3px 0;"><div class="lbl">Linked CoC Reference</div><div class="val"><?= e($d['coc_ref'] ?: 'Not linked') ?></div></td>
                        </tr>
                        <tr>
                            <td style="padding:3px 0;"><?= icon('calendar-line', '#1b4f82', 18) ?></td>
                            <td style="padding:3px 0;"><div class="lbl">Issue Date</div><div class="val"><?= e($d['issue_date']) ?></div></td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
</div>

<!-- ======================= FOOTER (repeats) ======================= -->
<div id="footer">
    <div>The information in this Professional System (PIRB) Plumbing Assessment Notice remains the property of PIRB.</div>
    <div>Unauthorised copying, alteration, reproduction or use of this notice, including any reference to it as "System Assessment Notice", is strictly prohibited.</div>
    <div class="copy">&copy; Plumbing Industry Registration Board (PIRB)</div>
</div>

<!-- ======================= PAGE 1 ======================= -->

<!-- About -->
<div class="card card-green">
    <table>
        <tr>
            <td style="width:60px; vertical-align:top; padding-top:4px;"><?= icon('chat', '#2e8b57', 44) ?></td>
            <td>
                <div class="card-title green">About your plumbing assessment</div><div style="font-size:8pt;">
                <p>Your plumber has recorded some existing conditions in the plumbing system to help you understand its condition and plan any maintenance or repairs. This report explains what was observed, why it may matter and the suggested next steps.</p>
                <p>These conditions were already present and are separate from the specific work currently being undertaken. They may not automatically form part of the agreed repair work or any insurance cover.</p>
                <p>You can decide whether to proceed with the suggested work. Please take note of the priority shown for each observation: items left unaddressed may continue to affect the safety, reliability or future compliance of the plumbing system.</p>
                <p style="margin-bottom:0;">Please ask your plumber to explain anything you are unsure about and which items need attention first. You can request a quotation or seek another professional opinion before deciding how to proceed.</p></div>
            </td>
        </tr>
    </table>
</div>

<!-- Consumer verification -->
<div class="card">
    <table>
        <tr>
            <td style="width:60px; vertical-align:top; padding-top:4px;"><?= icon('shield', '#1b4f82', 44) ?></td>
            <td>
                <div class="card-title">Consumer verification</div>
                <p>This notice forms part of our professional assessment and disclosure process. If you would like reassurance that the notice is genuine, confirm the plumber's PIRB registration, or better understand the purpose of the report, scan the QR code, visit <b>www.pirb.co.za</b>, or contact PIRB directly.</p>
                <p style="margin-bottom:0;">Verification of this notice does not require you to accept any quotation or proceed with the recommended work.</p>
            </td>
            <td style="width:100px; padding-left:10px; vertical-align:middle;">
                <?php if (!empty($d['qr_image'])): ?>
                    <img src="<?= imgSrc($d['qr_image']) ?>" style="width:86px; height:86px;" alt="QR" />
                <?php else: ?>
                    <div style="width:86px; height:72px; border:1px dashed #b5c3d3; border-radius:4px; text-align:center; padding-top:20px; color:#8a97a6; font-size:7pt;">
                        <div style="font-size:8.5pt;">QR code</div>Verification URL<br/>pending
                    </div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>

<!-- Property + Plumber -->
<table style="margin-bottom:5px;">
    <tr>
        <td style="width:50%; padding-right:5px;">
            <div class="card" style="margin-bottom:0; height:130px;">
                <div class="section-title"><?= icon('home', '#1b4f82', 16) ?>&nbsp; Property and Assessment Details</div>
                <table class="details" style="margin-top:4px;">
                    <tr><td class="ic"><?= icon('pin', '#1b4f82', 11) ?></td><td class="k">Property Address:</td><td><?= nl2br(e($d['property']['address'])) ?></td></tr>
                    <tr><td class="ic"><?= icon('user', '#1b4f82', 11) ?></td><td class="k">Owner / Customer:</td><td><?= e($d['property']['owner']) ?></td></tr>
                    <tr><td class="ic"><?= icon('phone', '#1b4f82', 11) ?></td><td class="k">Client Contact:</td><td><?= e($d['property']['contact']) ?></td></tr>
                    <tr><td class="ic"><?= icon('mail', '#1b4f82', 11) ?></td><td class="k">Client Email:</td><td><?= e($d['property']['email']) ?></td></tr>
                    <tr><td class="ic"><?= icon('calendar', '#1b4f82', 11) ?></td><td class="k">Date of Assessment:</td><td><?= e($d['property']['assessment_date']) ?></td></tr>
                </table>
            </div>
        </td>
        <td style="width:50%; padding-left:5px;">
            <div class="card" style="margin-bottom:0; height:130px;">
                <div class="section-title"><?= icon('user', '#1b4f82', 16) ?>&nbsp; Plumber Details</div>
                <table class="details" style="margin-top:4px;">
                    <tr><td class="ic"><?= icon('building', '#1b4f82', 11) ?></td><td class="k">Company:</td><td><?= e($d['plumber']['company']) ?></td></tr>
                    <tr><td class="ic"><?= icon('user', '#1b4f82', 11) ?></td><td class="k">Responsible Plumber:</td><td><?= e($d['plumber']['name']) ?></td></tr>
                    <tr><td class="ic"><?= icon('id-card', '#1b4f82', 11) ?></td><td class="k">PIRB Registration Number:</td><td><?= e($d['plumber']['pirb_no']) ?></td></tr>
                    <tr><td class="ic"><?= icon('phone', '#1b4f82', 11) ?></td><td class="k">Contact Number:</td><td><?= e($d['plumber']['contact']) ?></td></tr>
                    <tr><td class="ic"><?= icon('mail', '#1b4f82', 11) ?></td><td class="k">Email:</td><td><?= e($d['plumber']['email'] ?: 'Not recorded') ?></td></tr>
                </table>
            </div>
        </td>
    </tr>
</table>

<!-- Assessment summary -->
<div class="card card-blue">
    <div class="section-title"><?= icon('clipboard', '#1b4f82', 16) ?>&nbsp; Assessment Summary</div>
    <table style="margin-top:6px;">
        <tr>
            <!-- At a glance -->
            <td style="width:22%; padding:0 10px 0 2px; border-right:1px solid #c9d6e4;">
                <div class="grp-head">AT A GLANCE</div>
                <div class="grp-sub">&nbsp;</div>
                <div class="tile">
                    <?= icon('clipboard', '#1b4f82', 22) ?>
                    <div class="t-lbl">Total observations</div>
                    <div class="t-num" style="color:#333;"><?= $total ?></div>
                </div>
            </td>
            <!-- Severity -->
            <td style="width:50%; padding:0 10px; border-right:1px solid #c9d6e4;">
                <div class="grp-head">RISK SEVERITY</div>
                <div class="grp-sub">How serious and urgent the issue is.</div>
                <table>
                    <tr>
                    <?php foreach ($SEV as $key => $s): ?>
                        <td style="width:25%; padding:0 2px;">
                            <div class="tile" style="background:<?= $s['bg'] ?>; border-color:<?= $s['border'] ?>;">
                                <?= icon($s['icon'], $s['color'], 24) ?>
                                <div class="t-lbl" style="color:<?= $s['color'] ?>;"><?= $s['label'] ?></div>
                                <div class="t-num" style="color:<?= $s['color'] ?>;"><?= $counts[$key] ?></div>
                                <div class="t-sub" style="color:<?= $s['color'] ?>;"><?= $s['sub'] ?></div>
                            </div>
                        </td>
                    <?php endforeach; ?>
                    </tr>
                </table>
            </td>
            <!-- Risk type -->
            <td style="width:28%; padding:0 2px 0 10px;">
                <div class="grp-head">RISK TYPE</div>
                <div class="grp-sub">Safety or system performance.</div>
                <table>
                    <tr>
                        <td style="width:50%; padding:0 2px;">
                            <div class="tile">
                                <?= icon('shield-line', '#1b4f82', 24) ?>
                                <div class="t-lbl">Safety</div>
                                <div class="t-num" style="color:#333;"><?= $riskCounts['safety'] ?></div>
                            </div>
                        </td>
                        <td style="width:50%; padding:0 2px;">
                            <div class="tile">
                                <?= icon('system', '#1b4f82', 24) ?>
                                <div class="t-lbl">System</div>
                                <div class="t-num" style="color:#333;"><?= $riskCounts['system'] ?></div>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>

<!-- Overall summary -->
<div class="card" style="padding:8px 14px;">
    <table>
        <tr>
            <td style="width:70px; vertical-align:top;"><?= icon('info-line', '#1b4f82', 46) ?></td>
            <td>
                <div style="font-size:14pt; font-weight:bold; color:#1b4f82; margin-bottom:4px;">Overall Summary</div>
                <div style="font-size:9.5pt; line-height:1.35;"><?= nl2p($d['overall_summary']) ?></div>
            </td>
        </tr>
    </table>
</div>

<!-- Next step -->
<div class="card card-blue">
    <table>
        <tr>
            <td style="width:60px; vertical-align:middle;"><?= icon('trend', '#1b4f82', 44) ?></td>
            <td style="vertical-align:middle;">
                <div class="bold blue" style="font-size:11pt; margin-bottom:3px;">Your next step</div>
                <div>Please ask your plumber to explain any observation you are unsure about and which items need attention first. You can request a quotation and decide how you would like to proceed. You may also seek another professional opinion.</div>
            </td>
            <td style="width:70px; text-align:right; vertical-align:middle;"><?= icon('checklist', '#1b4f82', 54) ?></td>
        </tr>
    </table>
</div>

<!-- ======================= PAGE 2 ======================= -->
<div class="page-break"></div>

<div class="bar">WHAT YOUR PLUMBER NOTICED</div>

<div class="card card-blue" style="padding:8px 12px;">
    <table>
        <tr>
            <td style="width:40px; vertical-align:middle;"><?= icon('info', '#1b4f82', 24) ?></td>
            <td style="vertical-align:middle;" class="bold">Here is what your plumber noticed, why it may matter for your home, and the suggested next steps.</td>
        </tr>
    </table>
</div>

<!-- Priority legend -->
<div class="card" style="padding:8px 6px;">
    <div class="center bold blue" style="font-size:12pt; margin-bottom:4px;">Understanding the priorities</div>
    <table class="legend">
        <tr>
        <?php foreach ($SEV as $s): ?>
            <td>
                <div class="l-title" style="color:<?= $s['color'] ?>;"><?= icon($s['icon'], $s['color'], 20) ?>&nbsp; <?= $s['label'] ?></div>
                <div><?= $s['legend'] ?></div>
            </td>
        <?php endforeach; ?>
        </tr>
    </table>
</div>

<!-- Observations -->
<?php foreach ($d['observations'] as $i => $o):
    $s = $SEV[$o['severity']];
    $r = $RISK[$o['risk']];
    $photos = array_values(array_filter($o['photos'] ?? [], fn($p) => $p && file_exists($p)));
?>
<table class="obs">
    <tr>
        <td class="side">
            <div class="rot"><?= e($o['system']) ?></div>
        </td>
        <?php if ($photos): ?>
        <td style="width:190px; padding:10px 0 10px 10px; vertical-align:top;">
            <div class="photos">
                <img src="<?= imgSrc($photos[0]) ?>" style="width:180px; height:132px;" alt="" />
                <?php if (count($photos) > 1): ?>
                <table style="width:180px; margin-top:4px;">
                    <tr>
                    <?php foreach (array_slice($photos, 1, 2) as $p): ?>
                        <td style="width:50%; padding:0 2px 0 0;"><img src="<?= imgSrc($p) ?>" style="width:88px; height:66px;" alt="" /></td>
                    <?php endforeach; ?>
                    </tr>
                </table>
                <?php endif; ?>
            </div>
        </td>
        <?php endif; ?>
        <td class="body">
            <table>
                <tr>
                    <td class="heading" style="padding-right:10px;"><?= e($o['title']) ?></td>
                    <td class="risk-lbl" style="width:140px; vertical-align:top; padding-top:3px;">
                        <table><tr><td class="risk-lbl" style="vertical-align:middle;">RISK TYPE:&nbsp;</td><td style="width:16px; vertical-align:middle;"><?= icon($r['icon'], '#1b4f82', 13) ?></td><td style="font-size:7.5pt; vertical-align:middle;">&nbsp;<?= $r['label'] ?></td></tr></table>
                    </td>
                </tr>
            </table>
            <table class="obs-details" style="margin-top:8px;">
                <tr><td class="k">Why this matters for your home:</td><td><?= e($o['why']) ?></td></tr>
                <tr><td class="k">Suggested next step:</td><td><?= e($o['next_step']) ?></td></tr>
                <?php if (!empty($o['notes'])): ?>
                <tr><td class="k">Additional notes:</td><td><?= e($o['notes']) ?></td></tr>
                <?php endif; ?>
            </table>
            <div class="sev-banner" style="color:<?= $s['color'] ?>; background:<?= $s['bg'] ?>; border-color:<?= $s['color'] ?>;">
                <?= icon($s['icon'], $s['color'], 18) ?>&nbsp; <?= $s['label'] ?> &ndash; <?= $s['sub'] ?>
            </div>
        </td>
    </tr>
</table>
<?php endforeach; ?>

<!-- Coverage -->
<div class="card">
    <div class="section-title"><?= icon('info-line', '#1b4f82', 18) ?>&nbsp; What this assessment covers</div>
    <div style="margin-top:4px;">This assessment covers visible, accessible plumbing at the time of inspection. Concealed or inaccessible components were not inspected. Conditions can change. This notice does not replace a warranty, guarantee or manufacturer's instructions.</div>
</div>

</body>
</html>
