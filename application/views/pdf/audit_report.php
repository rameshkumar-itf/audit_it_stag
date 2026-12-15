<?php
function base64conversion($path)
{
    if (!empty($path) && file_exists($path)) {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
    return '';
}

$result             = $result ?? [];
$audit              = $audit ?? [];
$findings           = $findings ?? [];
$cocid              = isset($result['id']) ? $result['id'] : '';
$auditdate          = isset($result['as_audit_date']) && ($result['as_audit_date'] != '1970-01-01' && $result['as_audit_date'] != '0000-00-00') ? date('d-m-Y', strtotime($result['as_audit_date'])) : '';
$refixdate 			= $result['ar1_refix_date']!='' ? date('d-m-Y', strtotime($result['ar1_refix_date'])) : '';
$plumberregno       = isset($result['plumberregno']) ? $result['plumberregno'] : '-';
$plumbername        = isset($result['u_name']) ? $result['u_name'] : '-';
$plumbercompany     = isset($result['plumbercompany']) ? $result['plumbercompany'] : '-';
$auditorname        = isset($result['auditorname']) ? $result['auditorname'] : '';

$logoPath                   = base64conversion(FCPATH . 'assets/images/pitrb-logo-new.png');
$blue_wrench_icon           = base64conversion(FCPATH . 'assets/images/blue_wrench_icon.png');
$clipboard_checkmark_icon   = base64conversion(FCPATH . 'assets/images/clipboard_checkmark_icon.png');
$cloud_upload_icon          = base64conversion(FCPATH . 'assets/images/cloud_upload_icon.png');
$magnifying_glass_icon      = base64conversion(FCPATH . 'assets/images/magnifying_glass_icon.png');
$megaphone_icon             = base64conversion(FCPATH . 'assets/images/megaphone_icon.png');
$red_alert_icon             = base64conversion(FCPATH . 'assets/images/red-alert-icon.png');


$no_findings_icon           = base64conversion(FCPATH . 'assets/images/nofindings_icon.png');
$compliments_icon           = base64conversion(FCPATH . 'assets/images/compliments_icon.png');
$corrective_actions_icon    = base64conversion(FCPATH . 'assets/images/corrective_actions_icon.png');
$cautionary_icon          = base64conversion(FCPATH . 'assets/images/cautionary_icons.png');


$reviewlist             = isset($reviewlist) && is_array($reviewlist) ? $reviewlist : [];
$overall                = $overall ?? [];
$corrective_count       = isset($corrective_count) ? (int)$corrective_count : 0;
$cautionary_count       = isset($cautionary_count) ? (int)$cautionary_count : 0;
$compliment_count       = isset($compliment_count) ? (int)$compliment_count : 0;
$disclosure_count       = isset($disclosure_count) ? (int)$disclosure_count : 0;
$audit_status           = isset($result['audit_status']) ? (string)$result['audit_status'] : (isset($audit['audit_status']) ? (string)$audit['audit_status'] : '');
$audit_reference        = $audit['reference'] ?? ('AUD-' . date('Y',strtotime($auditdate)) . '-' . str_pad((string)$cocid, 4, '0', STR_PAD_LEFT));
$next_audit_due         = $audit['next_audit_due'] ?? '-';

$refix_items = [];
$disclosure_items = [];
$cautionary_items = [];
$compliment_items = [];
$no_findings_items = [];
$impact_refix = 0;
$impact_disclosure = 0;
$impact_cautionary = 0;
$impact_compliment = 0;
$total_impact = 0;

foreach ($reviewlist as $review) {
    $type = isset($review['reviewtype']) ? (string)$review['reviewtype'] : '';
    $point = isset($review['point']) && is_numeric($review['point']) ? (float)$review['point'] : 0;

    if ($type === '1') {
        $refix_items[] = $review;
        $impact_refix += $point;
        $total_impact += $point;
    } elseif ($type === '2') {
        $cautionary_items[] = $review;
        $impact_cautionary += $point;
        $total_impact += $point;
    } elseif ($type === '3') {
        $compliment_items[] = $review;
        $impact_compliment += $point;
        $total_impact += $point;
    } elseif ($type === '4') {
        $no_findings_items[] = $review;
    } elseif ($type === '5') {
        $disclosure_items[] = $review;
        $impact_disclosure += $point;
        $total_impact += $point;
    }
}

if ($corrective_count === 0) $corrective_count = count($refix_items);
if ($cautionary_count === 0) $cautionary_count = count($cautionary_items);
if ($compliment_count === 0) $compliment_count = count($compliment_items);
if ($disclosure_count === 0) $disclosure_count = count($disclosure_items);

$has_findings = count($refix_items) + count($disclosure_items) + count($cautionary_items) + count($compliment_items) > 0;
// $show_no_findings = ($audit_status === '3' && !$has_findings);
$show_no_findings = (!$has_findings);



$has_refixes = !empty($refix_items);
$all_refix_completed = true;

foreach ($refix_items as $item) {
    if ((string)($item['status'] ?? '0') === '0') {
        $all_refix_completed = false;
        break;
    }
}

// if (!$has_refixes) {
//     $audit_outcome = 'AUDIT COMPLETED';
//     $outcome_description = 'No corrective actions were identified for this audit.';
// } elseif ($all_refix_completed) {
//     $audit_outcome = 'AUDIT COMPLETED';
//     $outcome_description = 'All corrective actions have been completed.';
// } else {
//     $audit_outcome = 'REFIX REQUIRED';
//     $outcome_description = 'Outstanding corrective actions must be completed.';
// }


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Plumber Audit Notice</title>
    <style>
        @page {
            margin: 10mm 10mm 10mm 10mm;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #15214d;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .header-left {
            width: 67%;
            vertical-align: middle;
        }

        .header-right {
            width: 33%;
            text-align: left;
            vertical-align: middle;
            float: right !important;
        }

        .logo {
            max-width: 200px;
            height: auto;
        }

        .header-title {
            font-size: 22px;
            font-weight: bold;
            color: #0b1f44;
            margin: 0 0 4px 0;
        }

        .header-subtitle {
            font-size: 12px;
            color: #444444;
            font-weight: bold;
            margin: 0;
        }

        .main-layout {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .column-left {
            width: 38%;
            vertical-align: top;
            padding-right: 12px;
        }

        .column-right {
            width: 62%;
            vertical-align: top;
        }

        .sidebar-box {
            border: 1px solid #D0D7E1;
            border-radius: 4px;
            overflow: hidden;
        }

        .sidebar-header {
            background-color: #1a365d;
            border: 1px solid #1a365d !important;
            color: #ffffff;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 10px;
        }

        .sidebar-content {
            /* background-color: #f8fafc; */
            padding: 10px 12px;
        }

        .detail-group {
            margin-bottom: 5px;
            border-bottom: 1px solid #CBD3DF;
            padding: 10px 5px;
        }

        .detail-group:last-child {
            margin-bottom: 0;
            border-bottom:0;
        }

        .detail-label {
            font-size: 11px;
            color: #141720;
            margin-bottom: 1px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }

        .outcome-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .outcome-header {
            background-color: #1a365d;
            color: #ffffff;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 10px;
        }

        .outcome-body {
            background-color: #fef2f2;
            padding: 12px;
            text-align: center;
        }

        .outcome-alert-table {
            width: 100%;
            border-collapse: collapse;
        }

        .outcome-alert-icon{
            width:60px;
        }

        .refix-title {
            color: #dc2626;
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 2px 0;
        }

        .refix-desc {
            color: #475569;
            font-size: 10px;
            margin: 0;
        }

        .findings-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .findings-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
        }

        .findings-table th {
            background-color: #f8fafc;
            color: #334155;
            font-size: 12px;
            text-align: left;
            padding: 6px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .findings-table td {
            padding: 7px 10px;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .badge {
            display: inline-block;
            width: 14px;
            height: 14px;
            text-align: center;
            color: white;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
            margin-right: 6px;
            line-height: 14px;
        }

        .badge-red {
            background-color: #dc2626;
        }

        .badge-orange {
            background-color: #ea580c;
        }

        .badge-amber {
            background-color: #d97706;
        }

        .badge-green {
            background-color: #16a34a;
        }

        .total-score-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-top: 1px solid #cbd5e1;
        }

        .total-score-table td {
            padding: 8px 10px;
            font-weight: bold;
            font-size: 12px;
        }

        .score-value {
            color: #dc2626;
            text-align: right;
            font-size: 13px;
        }

        .info-banner {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            padding: 8px 10px;
            font-size: 12px;
            color: #1e40af;
            line-height: 1.3;
        }

        .section-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 12px;
            margin-bottom: 12px;
            background-color: #ffffff;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 6px 0;
            text-transform: uppercase;
        }

        .section-text {
            color: #334155;
            font-size: 12px;
            margin: 0;
            line-height: 1.4;
        }

        .steps-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 3px 0;
            margin-top: 6px;
        }

        .step-cell {
            width: 20%;
            padding: 5px 8px;
            text-align: center;
            vertical-align: middle;
        }

        .step-card {
            width: 100%;
            height: 80px;
            padding: 5px 2px 4px;
            box-sizing: border-box;
            border: 1px solid #dce3ed;
            border-radius: 4px;
            /* background-color: #f8fafc; */
            text-align: center;
        }

        .step-icon {
            height: 25px;
            line-height: 25px;
            margin-bottom: 10px;
            text-align: center;
        }

        .step-icon img {
            width: 40px;
            height: 36px;
            vertical-align: middle;
        }

        .step-label {
            font-size: 10px;
            line-height: 1.15;
            font-weight: bold;
            color: #334155;
        }

        .page-footer {
            position: fixed;
            bottom: -6mm;
            left: 0;
            width: 100%;
            height: 24px;
            border-top: 1px solid #cbd5e1;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 8px;
            color: #64748b;
            box-sizing: border-box;
        }

        .footer-text {
            position: absolute;
            left: 10px;
            top: 7px;
            white-space: nowrap;
        }

        /* Flow and Spacing Fixes */
        .page-break {
            page-break-before: always;
        }

        .page-header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 6px;
        }

        .finding-card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 12px;
            background-color: #ffffff;
            overflow: hidden;
            page-break-inside: avoid;
        }

        .finding-card-header {
            padding: 8px 10px;
            font-weight: bold;
            font-size: 11px;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .finding-card-body {
            padding: 10px 12px;
        }

        .finding-meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .finding-meta-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .finding-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
        }

        .finding-value {
            font-size: 10.5px;
            font-weight: bold;
            color: #0f172a;
        }

        .finding-note {
            background-color: #f8fafc;
            border-left: 3px solid #1a365d;
            padding: 6px 10px;
            font-size: 10px;
            color: #334155;
            margin-bottom: 8px;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            font-size: 9.5px;
            font-weight: bold;
            border-radius: 3px;
            border: 1px solid #dc2626;
            color: #dc2626;
            background-color: #fef2f2;
        }

        .inline-badge-red {
            background-color: #dc2626;
            color: #ffffff;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
            margin-right: 6px;
        }

        .side-by-side-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .side-col {
            width: 50%;
            vertical-align: top;
        }

        .sub-card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            background-color: #ffffff;
            overflow: hidden;
            height: 100%;
        }

        .sub-card-header {
            padding: 8px 10px;
            font-weight: bold;
            font-size: 10.5px;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .sub-card-body {
            padding: 10px;
        }

        .no-findings-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 12px;
            overflow: hidden;
            background-color: #ffffff;
            page-break-inside: avoid;
        }

        .no-findings-header {
            background-color: #16a34a;
            color: #ffffff;
            font-weight: bold;
            font-size: 11px;
            padding: 8px 10px;
        }

        .no-findings-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .no-findings-grid td {
            width: 50%;
            padding: 6px 10px;
            font-size: 10px;
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
            color: #334155;
        }

        .review_icons{
            width: 35px;
            height: 35px;
        }

        
        .side-by-side-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 0 0 12px -10px;
        }

        .side-col {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .category-heading-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .category-icon-cell {
            width: 38px;
            vertical-align: middle;
        }

        .category-icon {
            width: 32px;
            height: 32px;
            display: block;
        }

        .category-title-cell {
            vertical-align: middle;
        }

        .category-title {
            font-size: 14px;
            font-weight: bold;
            line-height: 1.2;
        }

        .cautionary-title {
            color: #d97706;
        }

        .compliments-title {
            color: #15803d;
        }

        .category-card {
            border: 1px solid #dce2ea;
            border-radius: 6px;
            padding: 10px 11px;
            background-color: #ffffff;
        }

        .finding-item {
            font-size: 9.5px;
            line-height: 1.4;
            color: #334155;
            page-break-inside: avoid;
        }

        .finding-item-title {
            margin-bottom: 9px;
            color: #111827;
            font-size: 10px;
        }

        .finding-badge {
            display: inline-block;
            padding: 3px 5px;
            border-radius: 3px;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            margin-right: 5px;
        }

        .cautionary-badge {
            background-color: #d97706;
        }

        .compliments-badge {
            background-color: #15803d;
        }

        .finding-area {
            margin-bottom: 7px;
            color: #334155;
            font-size: 9px;
        }

        .finding-area strong,
        .finding-impact-table strong,
        .finding-description strong {
            color: #1e293b;
            font-size: 9px;
        }

        .finding-impact-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 7px;
        }

        .finding-impact-table td {
            width: 50%;
            vertical-align: top;
            padding: 4px 0;
        }

        .finding-impact {
            text-align: right;
        }

        .finding-impact span {
            color: #d97706;
            font-weight: bold;
        }

        .finding-description {
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            margin-top: 6px;
            font-size: 9px;
            color: #334155;
        }

        .finding-description div {
            margin-top: 3px;
        }

        .finding-divider {
            border-top: 1px solid #e2e8f0;
            margin: 8px 0;
        }

        .finding-item-title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 9px;
        }

        .finding-badge-cell {
            width: 68px;
            padding: 0 6px 0 0;
            vertical-align: middle;
            white-space: nowrap;
        }

        .finding-title-cell {
            vertical-align: middle;
            font-size: 10px;
            line-height: 1.3;
            color: #111827;
            padding: 0;
        }

        .finding-badge {
            display: inline-block;
            padding: 3px 5px;
            border-radius: 3px;
            font-size: 8px;
            line-height: 1.2;
            font-weight: bold;
            white-space: nowrap;
        }

        .no-findings-columns {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin-left: -8px;
        }

        .no-findings-column {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .no-findings-grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 9px;
            color: #334155;
        }

        .no-findings-grid th {
            background-color: #f8fafc;
            color: #475569;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
        }

        .no-findings-grid th:first-child {
            width: 58%;
        }

        .no-findings-grid th:last-child {
            width: 42%;
        }

        .no-findings-grid td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
            line-height: 1.3;
            overflow-wrap: break-word;
        }

    </style>
</head>

<body>

    <!-- ================= PAGE 1 ================= -->
    <table class="header-table">
        <tr>
            <td class="header-left"><img src="<?= $logoPath; ?>" class="logo" alt="PIRB Logo"></td>
            <td class="header-right">
                <h1 class="header-title">Plumber Audit Notice</h1>
                <p class="header-subtitle">SANS 10254 Installation Audit Report</p>
            </td>
        </tr>
    </table>

    <table class="main-layout">
        <tr>
            <td class="column-left">
                <div class="sidebar-box">
                    <div class="sidebar-header">AUDIT DETAILS</div>
                    <div class="sidebar-content">
                        <div class="detail-group">
                            <div class="detail-label">Audit Reference</div>
                            <div class="detail-value"><?= htmlspecialchars($audit_reference, ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">CoC Number</div>
                            <div class="detail-value"><?= htmlspecialchars($cocid); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">Audit Date</div>
                            <div class="detail-value"><?= htmlspecialchars($auditdate ?? '-'); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">Plumber Name</div>
                            <div class="detail-value"><?= htmlspecialchars($plumbername ?? '-'); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">Registration Number</div>
                            <div class="detail-value"><?= htmlspecialchars($plumberregno ?? '-'); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">Business Name</div>
                            <div class="detail-value"><?= htmlspecialchars($plumbercompany ?? '-'); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">Auditor</div>
                            <div class="detail-value"><?= htmlspecialchars($auditorname ?? '-'); ?></div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">corrective action deadline</div>
                            <div class="detail-value"><?= htmlspecialchars($refixdate ?? '-'); ?></div>
                        </div>
                    </div>
                </div>
            </td>
            <td class="column-right">
                <!-- <div class="outcome-box">
                    <div class="outcome-header">AUDIT OUTCOME (OVERALL)</div>
                    <div class="outcome-body">
                        <table class="outcome-alert-table">
                            <tr>
                                <td style="width: 45px;">
                                   <img src="<?= $red_alert_icon; ?>" class="outcome-alert-icon">
                                </td>
                                <td style="padding:10px;">
                                    <div class="refix-title">REFIX REQUIRED</div>
                                    <p class="refix-desc">This audit identified non-compliance issues that require corrective action and/or disclosure.</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div> -->
                
              
                <?php
                    $isNoFindings = !$has_findings;
                    $isAuditCompleted = !$isNoFindings && $all_refix_completed;

                    if ($isNoFindings) {
                        $outcomeTitle = 'NO FINDINGS IDENTIFIED';
                        $outcomeDescription = 'The installation sections were checked and no issues were identified.';
                        $outcomeColor = '#16a34a';
                        $outcomeBackground = '#f0fdf4';
                        $outcomeIcon = $no_findings_icon;
                    } elseif ($isAuditCompleted) {
                        $outcomeTitle = 'AUDIT COMPLETED';
                        $outcomeDescription = 'All corrective actions have been completed.';
                        $outcomeColor = '#16a34a';
                        $outcomeBackground = '#f0fdf4';
                        $outcomeIcon = $no_findings_icon;
                    } else {
                        $outcomeTitle = 'REFIX REQUIRED';
                        $outcomeDescription = 'This audit has outstanding corrective actions and/or other unresolved findings.';
                        $outcomeColor = '#dc2626';
                        $outcomeBackground = '#fef2f2';
                        $outcomeIcon = $red_alert_icon;
                    }
                ?>

                <div class="outcome-box">
                    <div class="outcome-header">AUDIT OUTCOME (OVERALL)</div>

                    <div class="outcome-body"
                        style="background-color:<?= $outcomeBackground; ?>;">

                        <table class="outcome-alert-table">
                            <tr>
                                <td style="width:45px;">
                                    <img src="<?= $outcomeIcon; ?>"
                                        class="outcome-alert-icon"
                                        alt="">
                                </td>

                                <td style="padding:10px;">
                                    <div class="refix-title"
                                        style="color:<?= $outcomeColor; ?>;">
                                        <?= htmlspecialchars($outcomeTitle, ENT_QUOTES, 'UTF-8'); ?>
                                    </div>

                                    <p class="refix-desc">
                                        <?= htmlspecialchars($outcomeDescription, ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>


                <div class="findings-box">
                    <div class="sidebar-header">FINDINGS SUMMARY</div>
                    <table class="findings-table">
                        <thead>
                            <tr>
                                <th>Finding Type</th>
                                <th style="text-align:center;">Count</th>
                                <th style="text-align:right;">PSC Impact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge badge-red">!</span> Corrective Actions</td>
                                <td style="text-align:center;"><?= $corrective_count; ?></td>
                                <td style="text-align:right; color:#dc2626; font-weight:bold;font-size"><?= number_format($impact_refix, 2); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-orange">i</span> Disclosure Items</td>
                                <td style="text-align:center;"><?= $disclosure_count; ?></td>
                                <td style="text-align:right; color:#dc2626; font-weight:bold;"><?= number_format($impact_disclosure, 2); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-amber">!</span> Cautionary Items</td>
                                <td style="text-align:center;"><?= $cautionary_count; ?></td>
                                <td style="text-align:right; color:#dc2626; font-weight:bold;"><?= number_format($impact_cautionary, 2); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-green">&#10003;</span> Compliments</td>
                                <td style="text-align:center;"><?= $compliment_count; ?></td>
                                <td style="text-align:right; font-weight:bold;"><?= number_format($impact_compliment, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="total-score-table">
                        <tr>
                            <td>TOTAL PSC IMPACT SCORE</td>
                            <td class="score-value"><?= number_format($total_impact, 2); ?></td>
                        </tr>
                    </table>
                </div>

                <div class="info-banner">The PSC impact score reflects how confirmed findings may affect your Professional Standing record.</div>
            </td>
        </tr>
    </table>

    <div class="section-box">
        <div class="section-title">EXECUTIVE SUMMARY</div>
        <p class="section-text">
            This audit identified items that require corrective action and disclosure. The main concerns relate to safety-critical components and discharge arrangements that must be corrected before the audit can be closed. Disclosure items must be communicated to the owner/user where applicable through the SAN process.        
        </p>
    </div>

    <div class="section-box" style="margin-bottom: 0;">
        <div class="section-title">WHAT YOU NEED TO DO</div>
        <table class="steps-table">
            <tr>
                <td class="step-cell">
                    <div class="step-card">
                        <div class="step-icon"><img src="<?= $magnifying_glass_icon; ?>"></div>
                        <div class="step-label">Review all findings</div>
                    </div>
                </td>
                <td class="step-cell">
                    <div class="step-card">
                        <div class="step-icon"><img src="<?= $blue_wrench_icon; ?>"></div>
                        <div class="step-label">Complete all refix items</div>
                    </div>
                </td>
                <td class="step-cell">
                    <div class="step-card">
                        <div class="step-icon"><img src="<?= $megaphone_icon; ?>"></div>
                        <div class="step-label">Disclose relevant <br>items to owner/user</div>
                    </div>
                </td>
                <td class="step-cell">
                    <div class="step-card">
                        <div class="step-icon"><img src="<?= $cloud_upload_icon; ?>"></div>
                        <div class="step-label">Upload evidence<br>once corrected</div>
                    </div>
                </td>
                <td class="step-cell">
                    <div class="step-card">
                        <div class="step-icon"><img src="<?= $clipboard_checkmark_icon ?>"></div>
                        <div class="step-label">Mark complete</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- <table class="page-footer">
        <tr>
            <td>PIRB – Protecting the health, safety and integrity of South Africa's plumbing installations.</td>
            <td style="text-align: right;"></td>
        </tr>
    </table> -->
    <!-- <table class="page-footer">
        <tr>
            <td class="footer-text" style="width:75%;">
                PIRB - Protecting the health, safety and integrity of South Africa's plumbing installations.
            </td>
            <td class="footer-page" style="width:25%;">
            </td>
        </tr>
    </table> -->
    <div class="page-footer">
        <span class="footer-text">
            PIRB - Protecting the health, safety and integrity of South Africa's plumbing installations.
        </span>
    </div>


    <!-- ================= FINDING DETAILS ================= -->
    <?php if (!empty($refix_items) || !empty($disclosure_items) || !empty($cautionary_items) || !empty($compliment_items) || $show_no_findings): ?>
        <div class="page-break"></div>
    <?php endif; ?>

    <?php if (!empty($refix_items)): ?>
        <table class="page-header-table" style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="width:70%; vertical-align:middle;">
                    <table style="border-collapse:collapse;">
                        <tr>
                            <td style="width:42px; vertical-align:middle;">
                                <img class="review_icons" src="<?= $corrective_actions_icon; ?>">
                            </td>
                            <td style="vertical-align:middle;">
                                <div style="font-size:15px; font-weight:bold; color:#dc2626; text-transform:uppercase; line-height:1.2;">
                                   REFIX ACTIONS
                                </div>
                                <div style="font-size:9.5px; color:#dc2626; line-height:1.4;">
                                    Corrective action required before close-out.
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>

                <td style="width:30%; text-align:right; vertical-align:middle; font-size:9px; font-weight:bold; color:#334155;">
                    Audit Ref: <?= htmlspecialchars($audit_reference, ENT_QUOTES, 'UTF-8'); ?>
                </td>
            </tr>
        </table>
        <?php foreach ($refix_items as $index => $item): ?>
            <div class="finding-card">

                <div class="finding-card-header">
                    <span class="inline-badge-red">
                        REFIX <?= sprintf('%02d', $index + 1); ?>
                    </span>
                    <?= htmlspecialchars($item['findings'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                </div>

                <div class="finding-card-body">

                    <table class="finding-meta-table">
                        <tr>
                            <td style="width:50%;">
                                <div class="finding-label">Installation Area</div>
                                <div class="finding-value">
                                    <?= htmlspecialchars($item['installationtypename'] ?? '-',ENT_QUOTES,'UTF-8'); ?>
                                </div>
                            </td>

                            <td style="width:35%;">
                                <div class="finding-label">Risk Classification</div>
                                <div class="finding-value">
                                    <?= htmlspecialchars(($item['risk_type_classification'] ?? '-') .' - ' .($item['risk_severity'] ?? '-'),ENT_QUOTES,'UTF-8'); ?>
                                </div>
                            </td>

                            <td style="width:15%; text-align:right;">
                                <div class="finding-label">PSC Impact</div>
                                <div class="finding-value" style="color:#dc2626;">
                                    <?= htmlspecialchars((string)($item['point'] ?? 0),ENT_QUOTES,'UTF-8'); ?>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <div class="finding-note">
                        <strong>Professional Note</strong><br>
                        <?= nl2br(htmlspecialchars($item['comments'] ?? $item['auditor_comments'] ?? '',ENT_QUOTES,'UTF-8')); ?>
                    </div>

                    <table style="width:100%; border-collapse:collapse;">
                        <tr>
                            <td style="width:45%; vertical-align:top; padding-right:10px;">
                                <div class="finding-label">Action Required</div>
                                <div class="section-text">
                                    <?= nl2br(htmlspecialchars(
                                        $item['ca_action_required'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )); ?>
                                </div>
                            </td>                         
                            <td style="width:55%; vertical-align:top; padding-left:10px; border-left:1px solid #e2e8f0;">
                                <div class="finding-label">Evidence Photos</div>

                                <?php
                                $fileIds = [];

                                if (!empty($item['file'])) {
                                    $fileIds = array_merge(
                                        $fileIds,
                                        explode(',', (string) $item['file'])
                                    );
                                }

                                if (!empty($item['evidence_file'])) {
                                    $fileIds = array_merge(
                                        $fileIds,
                                        explode(',', (string) $item['evidence_file'])
                                    );
                                }

                                $fileIds = array_unique(
                                    array_filter(array_map('trim', $fileIds), 'strlen')
                                );
                                ?>

                                <?php if (!empty($fileIds)): ?>
                                   
                                    <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
                                        <tr>
                                            <?php $imageCount = 0; ?>

                                            <?php foreach ($fileIds as $fileId): ?>
                                                <?php
                                                    if (!isset($image_library_map[$fileId])) {
                                                        continue;
                                                    }

                                                    $image = $image_library_map[$fileId];
                                                    $imagePath = FCPATH . $image['file_path'];
                                                    $imageBase64 = base64conversion($imagePath);

                                                    if (empty($imageBase64)) {
                                                        continue;
                                                    }
                                                ?>

                                                <?php if ($imageCount > 0 && $imageCount % 4 === 0): ?>
                                                    </tr><tr>
                                                <?php endif; ?>

                                                <td style="width:25%; padding:3px; vertical-align:top;">
                                                    <img src="<?= $imageBase64; ?>"
                                                        style="width:100%; height:65px;border-radius:5px;"
                                                        alt="Evidence photo">
                                                </td>

                                                <?php $imageCount++; ?>
                                            <?php endforeach; ?>

                                            <?php
                                                // Fill the remaining cells in the final row.
                                                $remainingCells = (4 - ($imageCount % 4)) % 4;
                                                for ($i = 0; $i < $remainingCells; $i++):
                                            ?>
                                                <td style="width:25%; padding:3px;"></td>
                                            <?php endfor; ?>

                                            <?php if ($imageCount === 0): ?>
                                                <td style="font-size:9px; color:#64748b; padding-top:5px;">
                                                    No images available.
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    </table>

                                <?php else: ?>
                                    <div style="font-size:9px;color:#64748b;margin-top:5px;">
                                        No evidence photos uploaded.
                                    </div>
                                <?php endif; ?>
                            </td>

                        </tr>
                    </table>

                    <table style="width:100%; border-collapse:collapse; border-top:1px solid #e2e8f0; margin-top:10px;">
                        <tr>
                            <td style="padding-top:8px; vertical-align:middle; width:42px;">
                                <span style="font-size:9px; color:#64748b; white-space:nowrap;">
                                    STATUS:
                                </span>
                            </td>
                            <td style="padding-top:8px; vertical-align:middle;">
                                <span class="status-badge">
                                    <?= ((string)($item['status'] ?? '0') === '0')
                                        ? 'OPEN'
                                        : 'COMPLETED'; ?>
                                </span>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($disclosure_items)): ?>
        <table class="page-header-table">
            <tr>
                <td style="width:70%; vertical-align:middle;"><span style="font-size:15px; font-weight:bold; color:#ea580c; text-transform:uppercase;">DISCLOSURES</span>
                    <div style="font-size:9.5px; color:#475569;">Disclosure items recorded during the audit.</div>
                </td>
                <td style="width:30%; text-align:right; font-weight:bold; color:#334155;">Audit Ref: <?= htmlspecialchars($audit_reference, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        </table>
        <?php foreach ($disclosure_items as $i => $item): ?>
            <div class="finding-card">
                <div class="finding-card-header"><span style="background:#ea580c;color:#fff;padding:2px 5px;font-size:8.5px;font-weight:bold;border-radius:3px;margin-right:5px;">DISCLOSURE <?= sprintf('%02d', $i + 1); ?></span> <?= htmlspecialchars($item['findings'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="finding-card-body">
                    <div class="finding-meta-table">
                        <div class="finding-label">Installation Area</div>
                        <div class="finding-value"><?= htmlspecialchars($item['installationtypename'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div><?php if (!empty($item['findings'])): ?><div class="finding-note"><strong>Finding</strong><br><?= nl2br(htmlspecialchars($item['findings'], ENT_QUOTES, 'UTF-8')); ?></div><?php endif; ?><?php if (!empty($item['comments']) || !empty($item['auditor_comments'])): ?><div class="finding-note"><strong>Comments</strong><br><?= nl2br(htmlspecialchars(($item['comments'] ?? $item['auditor_comments'] ?? ''), ENT_QUOTES, 'UTF-8')); ?></div><?php endif; ?><?php if (!empty($item['disclosure_action_required'])): ?><div class="finding-note"><strong>Action Required</strong><br><?= nl2br(htmlspecialchars($item['disclosure_action_required'], ENT_QUOTES, 'UTF-8')); ?></div><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>


    <?php if (!empty($cautionary_items) || !empty($compliment_items)): ?>
        <table class="side-by-side-table">
            <tr>
                <!-- CAUTIONARY ITEMS -->
                <td class="side-col">
                    <?php if (!empty($cautionary_items)): ?>
                        <table class="category-heading-table">
                            <tr>
                                <td class="category-icon-cell">
                                    <img class="category-icon"
                                        src="<?= $cautionary_icon; ?>"
                                        alt="">
                                </td>
                                <td class="category-title-cell">
                                    <div class="category-title cautionary-title">
                                        CAUTIONARY ITEM
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <div class="category-card">
                            <?php foreach ($cautionary_items as $i => $item): ?>
                                <div class="finding-item">
                                    <table class="finding-item-title-table">
                                    <tr>
                                        <td class="finding-badge-cell">
                                            <span class="finding-badge cautionary-badge">
                                                CAUTION <?= sprintf('%02d', $i + 1); ?>
                                            </span>
                                        </td>
                                        <td class="finding-title-cell">
                                            <strong>
                                                <?= htmlspecialchars(
                                                    $item['statementname'] ?? $item['findings'] ?? '-',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ); ?>
                                            </strong>
                                        </td>
                                    </tr>
                                </table>

                                    <div class="finding-area">
                                        <strong>Installation Area</strong><br>
                                        <?= htmlspecialchars(
                                            $item['installationtypename'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>
                                        <?php if (!empty($item['subtypename'])): ?>
                                            <br><?= htmlspecialchars(
                                                $item['subtypename'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        <?php endif; ?>
                                    </div>

                                    <table class="finding-impact-table">
                                        <tr>
                                            <td>
                                                <strong>Risk Classification</strong><br>
                                                <?= htmlspecialchars(
                                                    ($item['risk_type_classification'] ?? '-') .
                                                    ' - ' .
                                                    ($item['risk_severity'] ?? '-'),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ); ?>
                                            </td>
                                            <td class="finding-impact">
                                                <strong>PSC Impact</strong><br>
                                                <span>
                                                    <?= htmlspecialchars(
                                                        (string)($item['point'] ?? '0'),
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    </table>

                                    <?php if (!empty($item['comments']) || !empty($item['auditor_comments'])): ?>
                                        <div class="finding-description">
                                            <strong>Professional Note</strong>
                                            <div>
                                                <?= nl2br(htmlspecialchars(
                                                    $item['comments'] ?? $item['auditor_comments'] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                )); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($item['cautionary_action_required'])): ?>
                                        <div class="finding-description">
                                            <strong>Recommendation</strong>
                                            <div>
                                                <?= nl2br(htmlspecialchars(
                                                    $item['cautionary_action_required'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                )); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($i < count($cautionary_items) - 1): ?>
                                        <div class="finding-divider"></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </td>

                <!-- COMPLIMENTS -->
                <td class="side-col">
                    <?php if (!empty($compliment_items)): ?>
                        <table class="category-heading-table">
                            <tr>
                                <td class="category-icon-cell">
                                    <img class="category-icon"
                                        src="<?= $compliments_icon; ?>"
                                        alt="">
                                </td>
                                <td class="category-title-cell">
                                    <div class="category-title compliments-title">
                                        COMPLIMENTS
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <div class="category-card">
                            <?php foreach ($compliment_items as $i => $item): ?>
                                <div class="finding-item">
                                   <table class="finding-item-title-table">
                                        <tr>
                                            <td class="finding-badge-cell">
                                                <span class="finding-badge compliments-badge">
                                                    COMP <?= sprintf('%02d', $i + 1); ?>
                                                </span>
                                            </td>
                                            <td class="finding-title-cell">
                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $item['statementname'] ?? $item['findings'] ?? '-',
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ); ?>
                                                </strong>
                                            </td>
                                        </tr>
                                    </table>

                                    <?php if (!empty($item['installationtypename'])): ?>
                                        <div class="finding-area">
                                            <strong>Installation Area</strong><br>
                                            <?= htmlspecialchars(
                                                $item['installationtypename'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($item['findings'])): ?>
                                        <div class="finding-description">
                                            <div>
                                                <?= nl2br(htmlspecialchars(
                                                    $item['findings'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                )); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($item['comments']) || !empty($item['auditor_comments'])): ?>
                                        <div class="finding-description">
                                            <div>
                                                <?= nl2br(htmlspecialchars(
                                                    $item['comments'] ?? $item['auditor_comments'] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                )); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($i < count($compliment_items) - 1): ?>
                                        <div class="finding-divider"></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    <?php endif; ?>


   <?php if ($show_no_findings): ?>

        <table class="page-header-table" style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="width:70%; vertical-align:middle;">
                    <table style="border-collapse:collapse;">
                        <tr>
                            <td style="width:42px; vertical-align:middle;">
                                <img class="review_icons" src="<?= $no_findings_icon; ?>">
                            </td>
                            <td style="vertical-align:middle;">
                                <div style="font-size:15px; font-weight:bold; color:#dc2626; text-transform:uppercase; line-height:1.2;">
                                NO FINDINGS IDENTIFIED
                                </div>
                                <div style="font-size:9.5px; color:#dc2626; line-height:1.4;">
                                    The following installation sections were checked and no issues were identified.
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>              
            </tr>
        </table>
        <div class="finding-card">
            <div class="finding-card-body">

                <?php
                    $installation_count = is_array($installationtype) ? count($installationtype) : 0;
                    $split_index = (int) ceil($installation_count / 2);

                    $left_installations = array_slice($installationtype ?? [], 0, $split_index);
                    $right_installations = array_slice($installationtype ?? [], $split_index);
                ?>

                <table class="no-findings-columns">
                    <tr>
                        <td class="no-findings-column">

                            <table class="no-findings-grid">
                                <thead>
                                    <tr>
                                        <th>Installation Section</th>
                                        <th>Result</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($left_installations as $item): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars(
                                                    $item['name'] ?? '-',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ); ?>
                                            </td>
                                            <td>No finding identified</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                        </td>

                        <td class="no-findings-column">

                            <table class="no-findings-grid">
                                <thead>
                                    <tr>
                                        <th>Installation Section</th>
                                        <th>Result</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($right_installations as $item): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars(
                                                    $item['name'] ?? '-',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ); ?>
                                            </td>
                                            <td>No finding identified</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                        </td>
                    </tr>
                </table>
            
            </div>
        </div>
    <?php endif; ?>

</body>

</html>