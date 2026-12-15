<?php
/**
 * PSAN (PIRB System Assessment Notice) PDF, rendered with dompdf like pdf/electroniccocreport.php.
 * Built by plumber/psanstatement/index (reportPdf) when the PSAN is issued.
 *
 * $report = [
 *   reference, cocreference, issuedate, logo (data uri), qr (data uri or ''),
 *   property  => [address, owner, contact, email, date],
 *   plumber   => [company, name, registration, contact, email],
 *   counts    => [total, critical, high, medium, low, safety, system],
 *   overview,
 *   observations => [[title, installation, risktypes [], why, action, notes, risk, photos [data uri, ...]], ...]
 * ]
 * Layout uses tables and fixed header/footer only: dompdf has no flexbox or grid. "Page x of y" is added by the controller (page_text).
 */

$r = $report;

if (!function_exists('psanText')) {
	function psanText($value, $empty = 'Not recorded')
	{
		$value = trim((string) $value);
		return $value === '' ? $empty : nl2br(html_escape($value));
	}
}

/* Small icons as SVG images (dompdf cannot draw inline <svg>) */
if (!function_exists('psanIcon')) {
	function psanIcon($name, $color, $size = 16)
	{
		$c = $color;
		$shapes = [
			'document' 	=> '<path d="M6 2h9l5 5v15H6z" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M9 11h8M9 15h8M9 19h5" stroke="' . $c . '" stroke-width="2"/>',
			'link' 		=> '<path d="M10 14a4 4 0 0 1 0-6l3-3a4 4 0 0 1 6 6l-2 2M14 10a4 4 0 0 1 0 6l-3 3a4 4 0 0 1-6-6l2-2" fill="none" stroke="' . $c . '" stroke-width="2"/>',
			'calendar' 	=> '<rect x="3" y="5" width="18" height="16" rx="2" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M3 10h18M8 3v4M16 3v4M7 14h3M14 14h3M7 18h3" stroke="' . $c . '" stroke-width="2"/>',
			'info' 		=> '<circle cx="12" cy="12" r="11" fill="' . $c . '"/><rect x="10.5" y="10" width="3" height="8" fill="#fff"/><circle cx="12" cy="6.5" r="1.8" fill="#fff"/>',
			'infoline' 	=> '<circle cx="12" cy="12" r="10" fill="none" stroke="' . $c . '" stroke-width="1.6"/><rect x="11" y="10" width="2" height="7" fill="' . $c . '"/><circle cx="12" cy="7" r="1.3" fill="' . $c . '"/>',
			'chat' 		=> '<circle cx="12" cy="12" r="11" fill="none" stroke="' . $c . '" stroke-width="1.5"/><circle cx="9" cy="10" r="3" fill="' . $c . '"/><path d="M4 19c1-3 3-5 5-5s4 2 5 5z" fill="' . $c . '"/><circle cx="16.5" cy="7.5" r="3.5" fill="' . $c . '"/>',
			'shield' 	=> '<path d="M12 2l9 3v6c0 6-4 10-9 12C7 21 3 17 3 11V5z" fill="' . $c . '"/><path d="M7.5 12l3 3 6-6" fill="none" stroke="#fff" stroke-width="2.4"/>',
			'home' 		=> '<path d="M2 12L12 3l10 9h-3v9h-5v-6h-4v6H5v-9z" fill="' . $c . '"/>',
			'pin' 		=> '<path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7z" fill="' . $c . '"/><circle cx="12" cy="9" r="2.5" fill="#fff"/>',
			'person' 	=> '<circle cx="12" cy="7" r="5" fill="' . $c . '"/><path d="M3 22c0-5 4-8 9-8s9 3 9 8z" fill="' . $c . '"/>',
			'phone' 	=> '<path d="M6 2l4 4-2 3c1 3 4 6 7 7l3-2 4 4-3 4C10 22 2 14 2 5z" fill="' . $c . '"/>',
			'mail' 		=> '<rect x="2" y="5" width="20" height="14" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M2 6l10 7 10-7" fill="none" stroke="' . $c . '" stroke-width="2"/>',
			'building' 	=> '<rect x="4" y="2" width="11" height="20" fill="' . $c . '"/><rect x="15" y="9" width="6" height="13" fill="' . $c . '"/><rect x="7" y="5" width="2" height="2" fill="#fff"/><rect x="10" y="5" width="2" height="2" fill="#fff"/><rect x="7" y="9" width="2" height="2" fill="#fff"/><rect x="10" y="9" width="2" height="2" fill="#fff"/><rect x="7" y="13" width="2" height="2" fill="#fff"/><rect x="10" y="13" width="2" height="2" fill="#fff"/>',
			'badge' 	=> '<rect x="3" y="3" width="18" height="18" rx="2" fill="' . $c . '"/><circle cx="12" cy="10" r="3" fill="#fff"/><path d="M7 18c1-3 3-4 5-4s4 1 5 4z" fill="#fff"/>',
			'clipboard' => '<rect x="4" y="4" width="16" height="18" rx="2" fill="none" stroke="' . $c . '" stroke-width="2"/><rect x="8" y="2" width="8" height="4" fill="' . $c . '"/><path d="M7 11l1.5 1.5L11 10M13 11h4M7 16l1.5 1.5L11 15M13 16h4" fill="none" stroke="' . $c . '" stroke-width="1.6"/>',
			'critical' 	=> '<path d="M12 2l9 3v6c0 6-4 10-9 12C7 21 3 17 3 11V5z" fill="' . $c . '"/><rect x="10.7" y="7" width="2.6" height="7" fill="#fff"/><circle cx="12" cy="17" r="1.5" fill="#fff"/>',
			'high' 		=> '<path d="M12 2L23 21H1z" fill="' . $c . '"/><rect x="10.8" y="9" width="2.4" height="6" fill="#fff"/><circle cx="12" cy="17.6" r="1.4" fill="#fff"/>',
			'medium' 	=> '<circle cx="12" cy="12" r="11" fill="' . $c . '"/><rect x="10.7" y="5.5" width="2.6" height="8.5" fill="#fff"/><circle cx="12" cy="17.5" r="1.6" fill="#fff"/>',
			'low' 		=> '<path d="M12 2l9 3v6c0 6-4 10-9 12C7 21 3 17 3 11V5z" fill="' . $c . '"/><path d="M7.5 12l3 3 6-6" fill="none" stroke="#fff" stroke-width="2.6"/>',
			'safety' 	=> '<path d="M12 2l9 3v6c0 6-4 10-9 12C7 21 3 17 3 11V5z" fill="none" stroke="' . $c . '" stroke-width="1.8"/><rect x="11" y="7" width="2" height="7" fill="' . $c . '"/><circle cx="12" cy="17" r="1.2" fill="' . $c . '"/>',
			'system' 	=> '<path d="M3 21V11h6v4h6V9h6v12" fill="none" stroke="' . $c . '" stroke-width="2"/><circle cx="12" cy="5" r="3" fill="none" stroke="' . $c . '" stroke-width="1.8"/><path d="M1 21h4M19 21h4" stroke="' . $c . '" stroke-width="2"/>',
			'trend' 	=> '<circle cx="12" cy="12" r="12" fill="' . $c . '"/><path d="M5 16l5-5 3 3 5-6M14 8h4v4" fill="none" stroke="#fff" stroke-width="2.2"/>',
			'checklist' => '<rect x="3" y="3" width="15" height="19" rx="2" fill="none" stroke="' . $c . '" stroke-width="1.6"/><path d="M6 8l1.5 1.5L10 7M12 8h4M6 13l1.5 1.5L10 12M12 13h4M6 18h4" fill="none" stroke="' . $c . '" stroke-width="1.5"/><circle cx="18" cy="18" r="5" fill="' . $c . '"/><path d="M15.5 18l2 2 3-3.5" fill="none" stroke="#fff" stroke-width="1.6"/>'
		];
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">' . $shapes[$name] . '</svg>';
		return '<img src="data:image/svg+xml;base64,' . base64_encode($svg) . '" style="width: ' . $size . 'px; height: ' . $size . 'px; vertical-align: middle;">';
	}
}

$severities = [
	'critical' 	=> ['label' => 'Critical', 'note' => 'Urgent attention required', 'badge' => 'Critical – Urgent attention required', 'color' => '#c62828', 'bg' => '#fdecec', 'border' => '#f1b5b5', 'help' => 'A serious condition that may pose an immediate risk to people, property or the plumbing system and requires urgent attention.'],
	'high' 		=> ['label' => 'High', 'note' => 'Prompt attention recommended', 'badge' => 'High – Prompt attention recommended', 'color' => '#e8710a', 'bg' => '#fff1e6', 'border' => '#f6c49a', 'help' => 'A significant condition that should be assessed and addressed as soon as reasonably possible.'],
	'medium' 	=> ['label' => 'Medium', 'note' => 'Attention recommended', 'badge' => 'Medium – Attention recommended', 'color' => '#d29b00', 'bg' => '#fff8e1', 'border' => '#f0d78a', 'help' => 'A condition that should be addressed to prevent further deterioration, inconvenience or future risk.'],
	'low' 		=> ['label' => 'Low', 'note' => 'For your information', 'badge' => 'Low – For your information', 'color' => '#2e7d32', 'bg' => '#edf7ee', 'border' => '#b6dcb8', 'help' => 'A lower-priority condition that can generally be considered during planned maintenance or future work.']
];
$navy = '#1f4e79';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>System Assessment Notice <?php echo html_escape($r['reference']); ?></title>
	<style>
		@page { margin: 150px 34px 72px 34px; }
		body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; line-height: 1.35; color: #1d2b3a; }
		table { border-collapse: collapse; }
		p { margin: 0 0 3px 0; }

		#header { position: fixed; top: -138px; left: 0; right: 0; height: 132px; }
		#footer { position: fixed; bottom: -60px; left: 0; right: 0; height: 56px; text-align: center; font-size: 7px; color: #444; }

		.title { font-size: 19px; font-weight: bold; color: #1d2b3a; margin: 4px 0 4px 0; }
		.subtitle { font-size: 10px; font-weight: bold; color: #2b6cb0; }
		.box { border: 1px solid #c9d6e3; border-radius: 6px; background: #f4f7fb; }
		.refbox td { padding: 4px 6px; }
		.reflabel { font-size: 9px; color: #333; }
		.refvalue { font-size: 11px; font-weight: bold; color: #1d2b3a; }

		.section { border: 1px solid #c9d6e3; border-radius: 6px; margin-bottom: 9px; }
		.section-green { background: #eef6f1; border-color: #b9d8c3; }
		.section-blue { background: #f4f7fb; }
		.section h2 { font-size: 12.5px; color: <?php echo $navy; ?>; margin: 0 0 3px 0; }
		.section .icon { width: 66px; text-align: center; vertical-align: middle; }
		.section .body { padding: 8px 10px 8px 0; vertical-align: top; }

		.details { width: 100%; }
		.details td { padding: 2px 3px; border-bottom: 1px solid #e3e9f0; vertical-align: top; }
		.details .label { font-weight: bold; color: <?php echo $navy; ?>; width: 42%; }
		.details .ic { width: 16px; }

		.counts { width: 100%; }
		.count-card { border: 1px solid #c9d6e3; border-radius: 6px; text-align: center; padding: 8px 2px; background: #f7f9fc; }
		.count-card .num { font-size: 26px; font-weight: bold; line-height: 30px; }
		.count-card .lbl { font-size: 9px; font-weight: bold; }
		.count-card .note { font-size: 7.5px; height: 20px; }
		.group-title { font-size: 10px; font-weight: bold; color: <?php echo $navy; ?>; text-align: center; }
		.group-sub { font-size: 7.5px; text-align: center; color: #444; padding-bottom: 5px; }

		.banner { background: #245a7a; color: #fff; font-weight: bold; font-size: 13px; padding: 8px 10px; margin-bottom: 7px; }
		.legend td { vertical-align: top; text-align: center; padding: 3px 8px; font-size: 9px; border-right: 1px solid #c9d6e3; }
		.legend td.last { border-right: 0; }
		.legend .name { font-size: 13px; font-weight: bold; }

		.finding { border: 1px solid #c9d6e3; border-radius: 6px; margin-bottom: 9px; page-break-inside: avoid; }
		.finding .bar { width: 34px; background: <?php echo $navy; ?>; color: #fff; vertical-align: middle; text-align: center; }
		.finding .bar .vertical { width: 28px; height: 150px; }
		.finding .photos { width: 206px; padding: 8px 6px 8px 8px; vertical-align: top; }
		.finding .content { padding: 8px 10px 8px 6px; vertical-align: top; }
		.finding h3 { font-size: 12px; margin: 0; }
		.finding .risktype { font-size: 7px; font-weight: bold; text-align: right; white-space: nowrap; vertical-align: top; width: 120px; }
		.finding .risktype span { font-size: 8.5px; font-weight: normal; }
		.rows { width: 100%; margin-top: 6px; }
		.rows td { padding: 5px 3px; border-bottom: 1px solid #e3e9f0; vertical-align: top; }
		.rows td.label { width: 140px; font-weight: bold; color: <?php echo $navy; ?>; }
		.rows tr.last td { border-bottom: 0; }
		.severity-badge { margin: 6px 0 0 140px; border: 2px solid; padding: 6px; text-align: center; font-weight: bold; font-size: 10.5px; }
	</style>
</head>
<body>

	<!-- ===== Header, repeated on every page ===== -->
	<div id="header">
		<table style="width: 100%;">
			<tr>
				<td style="width: 69%; vertical-align: top; padding-right: 8px;">
					<table style="width: 100%;">
						<tr>
							<td style="width: 160px; vertical-align: middle;"><img src="<?php echo $r['logo']; ?>" style="width: 152px;"></td>
							<td style="vertical-align: middle;">
								<div class="title">SYSTEM ASSESSMENT NOTICE</div>
								<div class="subtitle">Professional Plumbing System Condition Report</div>
							</td>
						</tr>
					</table>
					<table class="box" style="width: 100%; margin-top: 10px;">
						<tr>
							<td style="width: 50px; text-align: center; padding: 10px 0;"><?php echo psanIcon('info', $navy, 26); ?></td>
							<td style="padding: 9px 8px 9px 0;">
								<div style="font-size: 11px; font-weight: bold; color: <?php echo $navy; ?>; margin-bottom: 3px;">This is a PIRB System Assessment Notice.</div>
								<div style="font-size: 8.5px;">It records the condition of the plumbing assessed and does not replace a PIRB Certificate of Compliance (COC).</div>
							</td>
						</tr>
					</table>
				</td>
				<td style="vertical-align: top;">
					<table class="box refbox" style="width: 100%;">
						<tr><td style="width: 26px; padding-top: 10px;"><?php echo psanIcon('document', $navy, 18); ?></td><td style="padding-top: 10px;"><div class="reflabel">PSAN Reference</div><div class="refvalue"><?php echo html_escape($r['reference']); ?></div></td></tr>
						<tr><td><?php echo psanIcon('link', $navy, 18); ?></td><td><div class="reflabel">Linked CoC Reference</div><div class="refvalue"><?php echo html_escape($r['cocreference']); ?></div></td></tr>
						<tr><td style="padding-bottom: 10px;"><?php echo psanIcon('calendar', $navy, 18); ?></td><td style="padding-bottom: 10px;"><div class="reflabel">Issue Date</div><div class="refvalue"><?php echo html_escape($r['issuedate']); ?></div></td></tr>
					</table>
				</td>
			</tr>
		</table>
	</div>

	<!-- ===== Footer, repeated on every page ===== -->
	<div id="footer">
		<div>The information in this Professional System (PIRB) Plumbing Assessment Notice remains the property of PIRB.</div>
		<div>Unauthorised copying, alteration, reproduction or use of this notice, including any reference to it as "System Assessment Notice", is strictly prohibited.</div>
		<div style="font-weight: bold; font-size: 7.5px; margin-top: 4px;">&copy; Plumbing Industry Registration Board (PIRB)</div>
	</div>

	<!-- ===== Page 1: about, verification, details, summary ===== -->
	<table class="section section-green" style="width: 100%;">
		<tr>
			<td class="icon"><?php echo psanIcon('chat', '#2e7d5b', 44); ?></td>
			<td class="body">
				<h2>About your plumbing assessment</h2>
				<p>Your plumber has recorded some existing conditions in the plumbing system to help you understand its condition and plan any maintenance or repairs. This report explains what was observed, why it may matter and the suggested next steps.</p>
				<p>These conditions were already present and are separate from the specific work currently being undertaken. They may not automatically form part of the agreed repair work or any insurance cover.</p>
				<p>You can decide whether to proceed with the suggested work. Please take note of the priority shown for each observation: items left unaddressed may continue to affect the safety, reliability or future compliance of the plumbing system.</p>
				<p>Please ask your plumber to explain anything you are unsure about and which items need attention first. You can request a quotation or seek another professional opinion before deciding how to proceed.</p>
			</td>
		</tr>
	</table>

	<table class="section section-blue" style="width: 100%;">
		<tr>
			<td class="icon"><?php echo psanIcon('shield', '#2b5fa8', 38); ?></td>
			<td class="body">
				<h2>Consumer verification</h2>
				<p>This notice forms part of our professional assessment and disclosure process. If you would like reassurance that the notice is genuine, confirm the plumber’s PIRB registration, or better understand the purpose of the report, scan the QR code, visit <strong>www.pirb.co.za</strong>, or contact PIRB directly.</p>
				<p>Verification of this notice does not require you to accept any quotation or proceed with the recommended work.</p>
			</td>
			<td style="width: 104px; padding: 8px 10px 8px 0; vertical-align: middle;">
				<?php if (!empty($r['qr'])) { ?>
					<img src="<?php echo $r['qr']; ?>" style="width: 90px; height: 90px;">
				<?php } else { ?>
					<div style="border: 1px dashed #9aa9b8; height: 62px; text-align: center; color: #6b7b8c; padding-top: 14px;">
						<div style="font-size: 9px;">QR code</div>
						<div style="font-size: 7px;">Verification URL<br>pending</div>
					</div>
				<?php } ?>
			</td>
		</tr>
	</table>

	<table style="width: 100%; margin-bottom: 9px;">
		<tr>
			<td style="width: 50%; padding-right: 5px; vertical-align: top;">
				<table class="section" style="width: 100%; margin: 0;">
					<tr><td style="padding: 8px 10px;">
						<h2 style="font-size: 11.5px; color: <?php echo $navy; ?>; margin: 0 0 4px 0;"><?php echo psanIcon('home', $navy, 16); ?> Property and Assessment Details</h2>
						<table class="details">
							<tr><td class="ic"><?php echo psanIcon('pin', $navy, 11); ?></td><td class="label">Property Address:</td><td><?php echo psanText($r['property']['address']); ?></td></tr>
							<tr><td class="ic"><?php echo psanIcon('person', $navy, 11); ?></td><td class="label">Owner / Customer:</td><td><?php echo psanText($r['property']['owner']); ?></td></tr>
							<tr><td class="ic"><?php echo psanIcon('phone', $navy, 11); ?></td><td class="label">Client Contact:</td><td><?php echo psanText($r['property']['contact']); ?></td></tr>
							<tr><td class="ic"><?php echo psanIcon('mail', $navy, 11); ?></td><td class="label">Client Email:</td><td><?php echo psanText($r['property']['email']); ?></td></tr>
							<tr><td class="ic" style="border-bottom: 0;"><?php echo psanIcon('calendar', $navy, 11); ?></td><td class="label" style="border-bottom: 0;">Date of Assessment:</td><td style="border-bottom: 0;"><?php echo psanText($r['property']['date']); ?></td></tr>
						</table>
					</td></tr>
				</table>
			</td>
			<td style="width: 50%; padding-left: 5px; vertical-align: top;">
				<table class="section" style="width: 100%; margin: 0;">
					<tr><td style="padding: 8px 10px;">
						<h2 style="font-size: 11.5px; color: <?php echo $navy; ?>; margin: 0 0 4px 0;"><?php echo psanIcon('person', $navy, 16); ?> Plumber Details</h2>
						<table class="details">
							<tr><td class="ic"><?php echo psanIcon('building', $navy, 11); ?></td><td class="label">Company:</td><td><?php echo psanText($r['plumber']['company']); ?></td></tr>
							<tr><td class="ic"><?php echo psanIcon('person', $navy, 11); ?></td><td class="label">Responsible Plumber:</td><td><?php echo psanText($r['plumber']['name']); ?></td></tr>
							<tr><td class="ic"><?php echo psanIcon('badge', $navy, 11); ?></td><td class="label">PIRB Registration Number:</td><td><?php echo psanText($r['plumber']['registration']); ?></td></tr>
							<tr><td class="ic"><?php echo psanIcon('phone', $navy, 11); ?></td><td class="label">Contact Number:</td><td><?php echo psanText($r['plumber']['contact']); ?></td></tr>
							<tr><td class="ic" style="border-bottom: 0;"><?php echo psanIcon('mail', $navy, 11); ?></td><td class="label" style="border-bottom: 0;">Email:</td><td style="border-bottom: 0;"><?php echo psanText($r['plumber']['email']); ?></td></tr>
						</table>
					</td></tr>
				</table>
			</td>
		</tr>
	</table>

	<table class="section section-blue" style="width: 100%;">
		<tr><td style="padding: 8px 10px;">
			<h2 style="font-size: 12.5px; color: <?php echo $navy; ?>; margin: 0 0 6px 0;"><?php echo psanIcon('clipboard', $navy, 15); ?> &nbsp;Assessment Summary</h2>
			<table class="counts">
				<tr>
					<td style="width: 20%; vertical-align: top; padding-right: 8px; border-right: 1px solid #c9d6e3;">
						<div class="group-title">AT A GLANCE</div>
						<div class="group-sub">&nbsp;</div>
						<div class="count-card" style="padding-top: 14px; padding-bottom: 14px;">
							<?php echo psanIcon('clipboard', '#1d2b3a', 20); ?>
							<div class="lbl" style="margin-top: 6px;">Total observations</div>
							<div class="num"><?php echo (int) $r['counts']['total']; ?></div>
						</div>
					</td>
					<td style="width: 52%; vertical-align: top; padding: 0 8px; border-right: 1px solid #c9d6e3;">
						<div class="group-title">RISK SEVERITY</div>
						<div class="group-sub">How serious and urgent the issue is.</div>
						<table style="width: 100%;">
							<tr>
								<?php foreach ($severities as $key => $s) { ?>
									<td style="width: 25%; padding: 0 2px;">
										<div class="count-card" style="border-color: <?php echo $s['border']; ?>; background: <?php echo $s['bg']; ?>; color: <?php echo $s['color']; ?>;">
											<?php echo psanIcon($key, $s['color'], 18); ?>
											<div class="lbl" style="margin-top: 4px;"><?php echo $s['label']; ?></div>
											<div class="num"><?php echo (int) $r['counts'][$key]; ?></div>
											<div class="note"><?php echo $s['note']; ?></div>
										</div>
									</td>
								<?php } ?>
							</tr>
						</table>
					</td>
					<td style="width: 28%; vertical-align: top; padding-left: 8px;">
						<div class="group-title">RISK TYPE</div>
						<div class="group-sub">Safety or system performance.</div>
						<table style="width: 100%;">
							<tr>
								<td style="width: 50%; padding: 0 2px;">
									<div class="count-card"><?php echo psanIcon('safety', '#1d2b3a', 18); ?><div class="lbl" style="margin-top: 4px;">Safety</div><div class="num"><?php echo (int) $r['counts']['safety']; ?></div><div class="note">&nbsp;</div></div>
								</td>
								<td style="width: 50%; padding: 0 2px;">
									<div class="count-card"><?php echo psanIcon('system', $navy, 18); ?><div class="lbl" style="margin-top: 4px;">System</div><div class="num"><?php echo (int) $r['counts']['system']; ?></div><div class="note">&nbsp;</div></div>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td></tr>
	</table>

	<?php /* A div, not a table cell: dompdf cannot split one table row across pages, so a long overview overflowed the page.
	         The heading row is a small table (icon + title); the text below it flows onto the next page when needed. */ ?>
	<div class="section">
		<table style="width: 100%; page-break-after: avoid;">
			<tr>
				<td class="icon" style="vertical-align: top; padding-top: 12px;"><?php echo psanIcon('infoline', '#1d2b3a', 30); ?></td>
				<td class="body" style="padding-top: 10px; padding-bottom: 0; vertical-align: middle;">
					<h2 style="font-size: 16px; color: <?php echo $navy; ?>; margin: 0;">Overall Summary</h2>
				</td>
			</tr>
		</table>
		<div style="padding: 2px 10px 12px 66px; font-size: 11px; line-height: 1.45;"><?php echo psanText($r['overview'], 'The assessment overview has not been recorded.'); ?></div>
	</div>

	<table class="section section-blue" style="width: 100%; page-break-inside: avoid;">
		<tr>
			<td class="icon"><?php echo psanIcon('trend', '#24527a', 34); ?></td>
			<td class="body">
				<h2 style="font-size: 11.5px;">Your next step</h2>
				<p>Please ask your plumber to explain any observation you are unsure about and which items need attention first. You can request a quotation and decide how you would like to proceed. You may also seek another professional opinion.</p>
			</td>
			<td style="width: 60px; text-align: center; vertical-align: middle;"><?php echo psanIcon('checklist', $navy, 38); ?></td>
		</tr>
	</table>

	<!-- ===== Page 2 onwards: observations ===== -->
	<?php /* No forced page break: when the summary runs onto page 2, the observations follow it there instead of leaving page 2 almost empty.
	         The heading, legend and first observation stay together, so on a normal report they still start on a new page. */ ?>
	<div style="page-break-inside: avoid;">

	<div class="banner">WHAT YOUR PLUMBER NOTICED</div>

	<table class="box" style="width: 100%; margin-bottom: 7px;">
		<tr>
			<td style="width: 40px; text-align: center; padding: 7px 0;"><?php echo psanIcon('info', $navy, 18); ?></td>
			<td style="font-weight: bold; font-size: 9.5px;">Here is what your plumber noticed, why it may matter for your home, and the suggested next steps.</td>
		</tr>
	</table>

	<table class="section" style="width: 100%;">
		<tr><td style="padding: 6px 6px 8px 6px;">
			<div style="text-align: center; font-size: 13px; font-weight: bold; color: <?php echo $navy; ?>; margin-bottom: 4px;">Understanding the priorities</div>
			<table class="legend" style="width: 100%;">
				<tr>
					<?php $i = 0; foreach ($severities as $key => $s) { $i++; ?>
						<td style="width: 25%;" class="<?php echo $i === 4 ? 'last' : ''; ?>">
							<div style="margin-bottom: 3px;"><?php echo psanIcon($key, $s['color'], 16); ?> <span class="name" style="color: <?php echo $s['color']; ?>;"><?php echo $s['label']; ?></span></div>
							<?php echo $s['help']; ?>
						</td>
					<?php } ?>
				</tr>
			</table>
		</td></tr>
	</table>

	<?php if (empty($r['observations'])) { ?>
		<p style="padding: 8px;">No observations were recorded.</p>
	</div>
	<?php } ?>

	<?php $first = true; foreach ($r['observations'] as $o) { $s = $severities[$o['risk']]; ?>
		<div class="finding">
			<table style="width: 100%;">
				<tr>
					<td class="bar">
						<?php /* dompdf cannot rotate text, so the installation type is an SVG image turned on its side */ ?>
						<?php echo $o['barimage']; ?>
					</td>
					<?php if (!empty($o['photos'])) { ?>
						<td class="photos">
							<img src="<?php echo $o['photos'][0]; ?>" style="width: 200px; height: 150px; border-radius: 4px;">
							<?php if (count($o['photos']) > 1) { ?>
								<table style="width: 200px; margin-top: 4px;">
									<tr>
										<?php for ($p = 1; $p < count($o['photos']); $p++) { ?>
											<td style="width: 50%; padding-right: <?php echo $p === 1 ? '2px' : '0'; ?>; padding-left: <?php echo $p === 2 ? '2px' : '0'; ?>;"><img src="<?php echo $o['photos'][$p]; ?>" style="width: 98px; height: 74px;"></td>
										<?php } ?>
									</tr>
								</table>
							<?php } ?>
						</td>
					<?php } ?>
					<td class="content">
						<table style="width: 100%;">
							<tr>
								<td style="vertical-align: top;"><h3><?php echo html_escape($o['title']); ?></h3></td>
								<td class="risktype">RISK TYPE:
									<?php foreach ($o['risktypes'] as $type) { ?>
										&nbsp;<?php echo psanIcon($type, $type === 'safety' ? '#1d2b3a' : $navy, 13); ?> <span><?php echo $type === 'safety' ? 'Safety' : 'System performance'; ?></span>
									<?php } ?>
									<?php if (empty($o['risktypes'])) { ?><span>Not recorded</span><?php } ?>
								</td>
							</tr>
						</table>
						<?php
						$rows = [['Why this matters for your home:', $o['why']], ['Suggested next step:', $o['action']]];
						if (trim($o['notes']) !== '') $rows[] = ['Additional notes:', $o['notes']];
						?>
						<table class="rows">
							<?php foreach ($rows as $n => $row) { ?>
								<tr class="<?php echo $n === count($rows) - 1 ? 'last' : ''; ?>"><td class="label"><?php echo $row[0]; ?></td><td><?php echo psanText($row[1]); ?></td></tr>
							<?php } ?>
						</table>
						<div class="severity-badge" style="border-color: <?php echo $s['color']; ?>; background: <?php echo $s['bg']; ?>; color: <?php echo $o['risk'] === 'medium' ? '#8a6500' : $s['color']; ?>;">
							<?php echo psanIcon($o['risk'], $s['color'], 15); ?> &nbsp;<?php echo $s['badge']; ?>
						</div>
					</td>
				</tr>
			</table>
		</div>
		<?php if ($first) { $first = false; ?></div><?php } /* closes the heading + first observation group */ ?>
	<?php } ?>

	<table class="section" style="width: 100%; page-break-inside: avoid;">
		<tr><td style="padding: 8px 10px;">
			<h2 style="font-size: 11.5px; color: <?php echo $navy; ?>;"><?php echo psanIcon('infoline', '#1d2b3a', 16); ?> What this assessment covers</h2>
			<p>This assessment covers visible, accessible plumbing at the time of inspection. Concealed or inaccessible components were not inspected. Conditions can change. This notice does not replace a warranty, guarantee or manufacturer’s instructions.</p>
		</td></tr>
	</table>

</body>
</html>
