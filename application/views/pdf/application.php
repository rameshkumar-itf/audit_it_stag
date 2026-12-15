<?php
/*
 * PIRB Registration Application Form  -  redesigned to the new client reference (2 x A4 portrait).
 * Every element is positioned absolutely; helper functions below take PIXEL values of a 200 dpi
 * A4 page (1654 x 2339 px) and convert them to mm (1 px = 0.127 mm).
 *
 * dynamic data (unchanged): $data['first_name'] = 'John'; $ticked = array('title_mr', 'lang_english');
 * "Other" lines (title_other, lang_other, gender_other, race_other, sa_other, res_other) only print
 * their value when the same key is also in $ticked.  Declaration tick keys: decl_1 ... decl_6
 * Assets (FCPATH . 'assets/app_pdf/'): logo.png, step_1..8.png, arrow.png, card_icon.png, icon_warn.png,
 * footer_target.png, footer_stairs.png, qr_conduct.png, qr_terms.png
 */

if (!function_exists('imageconversion')) {
	function imageconversion($path)
	{
		if (!file_exists($path) && strpos($path, 'http') !== 0) {
			return '';
		}
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$data = @file_get_contents($path);
		if ($data === false) {
			return '';
		}
		return 'data:image/' . $type . ';base64,' . base64_encode($data);
	}
}

$asset_dir = defined('FCPATH') ? FCPATH . 'assets/app_pdf/' : '';
$logo_path = (defined('FCPATH') && file_exists(FCPATH . "assets/app_pdf/logo_old.png")) ? (FCPATH . "assets/app_pdf/logo_old.png") : (function_exists('base_url') ? base_url() . "assets/app_pdf/logo_old.png" : "");
$logo = imageconversion($logo_path);
$total_pages = 2;

$pf_img = array();
foreach (array('arrow', 'card_icon', 'icon_warn', 'footer_target', 'footer_stairs', 'qr_conduct', 'qr_terms') as $n) {
	$pf_img[$n] = ($asset_dir !== '') ? imageconversion($asset_dir . $n . '.png') : '';
}
$pf_img['logo'] = $logo;
$pf_img['step'] = array();
for ($si = 1; $si <= 8; $si++) {
	$pf_img['step'][$si] = ($asset_dir !== '') ? imageconversion($asset_dir . 'step_' . $si . '.png') : '';
}
$pf_img['hdr'] = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgODAwIDIwMCI+PHBvbHlnb24gZmlsbD0iIzAwMjA0OSIgcG9pbnRzPSIxNCwxOCA3ODEsMjQgNzc2LDMyIDc3MSw0MCA3NjUsNDggNzYwLDU2IDc1NSw2NCA3NTAsNzIgNzQ1LDgwIDczOSw4OCA3MzQsOTYgNzI5LDEwNCA3MjQsMTEyIDcxOSwxMjAgNzEzLDEyOCA3MDgsMTM2IDcwMywxNDQgNjk4LDE1MiA2OTQsMTU4IDY5MywxNTkgNjkzLDE2MCA2OTIsMTYxIDY5MSwxNjIgNjkxLDE2MyA2OTAsMTY0IDY5MCwxNjUgNjg5LDE2NiA2ODgsMTY3IDY4NywxNjggNjg3LDE2OSA2ODYsMTcwIDY4NSwxNzEgNjg0LDE3MiA2ODIsMTczIDY4MSwxNzQgNjc5LDE3NSA2NzYsMTc2IDY3MiwxNzcgNjcyLDE3OCAxNCwxNzgiLz48L3N2Zz4=';
$pf_img['info'] = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2NCIgaGVpZ2h0PSI2NCIgdmlld0JveD0iMCAwIDY0IDY0Ij48Y2lyY2xlIGN4PSIzMiIgY3k9IjMyIiByPSIzMiIgZmlsbD0iIzAwMjA0OSIvPjxjaXJjbGUgY3g9IjMyIiBjeT0iMTgiIHI9IjQuNiIgZmlsbD0iI2ZmZiIvPjxyZWN0IHg9IjI3LjQiIHk9IjI2IiB3aWR0aD0iOS4yIiBoZWlnaHQ9IjIzIiByeD0iMS4yIiBmaWxsPSIjZmZmIi8+PC9zdmc+';
$pf_img['tick'] = 'data:image/svg+xml;base64,' . base64_encode(	'<svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23">'	. '<polyline points="4.5,12 9.5,17 18.5,5.5" fill="none" stroke="#002049" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>'	. '</svg>');

/* ---------- dynamic data (fill these later; empty = blank printable form) ---------- */
if (!isset($data) || !is_array($data)) { $data = array(); }
if (!isset($ticked) || !is_array($ticked)) { $ticked = array(); }
if (empty($data['company_name']) && !empty($data['company_details'])) {
	$data['company_name'] = $data['company_details'];
}
$GLOBALS['data'] = $data;     // helpers read these via $GLOBALS (works inside CodeIgniter's view scope)
$GLOBALS['ticked'] = $ticked;
$GLOBALS['pf_img'] = $pf_img;

/* ---------- helpers (dompdf-safe, absolutely positioned; arguments in px @ 200 dpi) ---------- */
if (!function_exists('pf_mm')) {

	function pf_mm($v)
	{
		return sprintf('%.3fmm', $v * 0.127);
	}

	/* generic absolutely positioned box ; inner size = outer size - borders (dompdf uses content-box) */
	function pf_r($x0, $y0, $x1, $y1, $css = '', $b = 0, $bc = '')
	{
		echo '<div style="position: absolute; left: ' . pf_mm($x0) . '; top: ' . pf_mm($y0) . '; width: ' . pf_mm($x1 - $x0 - 2 * $b) . '; height: ' . pf_mm($y1 - $y0 - 2 * $b) . '; '
			. ($b > 0 ? 'border: ' . pf_mm($b) . ' solid ' . $bc . '; ' : '') . $css . '"></div>';
	}

	function pf_img($key, $x, $y, $w, $h, $idx = null)
	{
		$src = ($idx === null) ? $GLOBALS['pf_img'][$key] : $GLOBALS['pf_img'][$key][$idx];
		if ($src === '') {
			return;
		}
		echo '<img src="' . $src . '" style="position: absolute; left: ' . pf_mm($x) . '; top: ' . pf_mm($y) . '; width: ' . pf_mm($w) . '; height: ' . pf_mm($h) . ';">';
	}

	/* text : $x = left edge of the text origin, $base = baseline y (px) ; $fl = 'b' bold / 'i' italic */
	function pf_t($x, $base, $txt, $fs, $fl = '', $col = '#002049', $ls = 0)
	{
		$px = $fs * 200 / 72;
		$top = $base - 0.811 * $px;
		echo '<div style="position: absolute; left: ' . pf_mm($x) . '; top: ' . pf_mm($top) . '; height: ' . pf_mm($px) . '; font-size: ' . $fs . 'pt; line-height: 1; white-space: nowrap; color: ' . $col . ';' . (abs($ls) > 0.005 ? ' letter-spacing: ' . pf_mm($ls) . ';' : '')
			. (strpos($fl, 'b') !== false ? ' font-weight: bold;' : '') . (strpos($fl, 'i') !== false ? ' font-style: italic;' : '') . '">' . htmlspecialchars($txt) . '</div>';
	}

	function pf_panel($x0, $y0, $x1, $y1, $bw = 0.85)
	{
		pf_r($x0, $y0, $x1, $y1, 'background: #ffffff; border-radius: ' . pf_mm(10) . ';', $bw, '#90b9e3');
	}

	/* section bar ; colours: navy / green / light */
	function pf_bar($x0, $y0, $x1, $y1, $color)
	{
		$c = array('navy' => '#002049', 'green' => '#568e09', 'light' => '#90b9e3');
		$r = pf_mm(10);
		pf_r($x0, $y0, $x1, $y1, 'background: ' . $c[$color] . '; border-top-left-radius: ' . $r . '; border-top-right-radius: ' . $r . ';');
	}

	function pf_dot($x, $y, $d)
	{
		pf_r($x, $y, $x + $d, $y + $d, 'background: #002049; border-radius: ' . pf_mm($d / 2) . ';');
	}

	function pf_circle($x, $y, $d)
	{
		pf_r($x, $y, $x + $d, $y + $d, 'background: #ffffff; border-radius: ' . pf_mm($d / 2) . ';');
	}

	function pf_header($n)
	{
		pf_img('hdr', 0, 0, 800, 200);
		pf_img('logo', 764, 7, 472, 171);
	}

	function pf_footer()
	{
		pf_r(0, 2128, 1654, 2252, 'background: #002049;');
		pf_img('footer_target', 38, 2140, 97, 98);
		pf_img('footer_stairs', 1515, 2140, 91, 99);
		pf_img('logo', 37, 2256, 153, 53);
	}

	/* light-blue info box with the navy (i) icon */
	function pf_info($x0, $y0, $x1, $y1, $ix, $iy)
	{
		pf_r($x0, $y0, $x1, $y1, 'background: #e6f7ff; border-radius: ' . pf_mm(8) . ';', 0.9, '#90b9e3');
		pf_img('info', $ix, $iy, 32, 33);
	}

	function pf_step($n, $x, $y)
	{
		pf_img('step', $x, $y, 96, 96, $n);
	}

	function pf_arrow($x, $y)
	{
		pf_img('arrow', $x, $y, 50, 38);
	}

	function pf_vline($x, $y0, $y1)
	{
		pf_r($x, $y0, $x + 0.85, $y1, 'background: #90b9e3;');
	}

	function pf_warnbox()
	{
		pf_r(142, 694.3, 1577.4, 790, 'background: #fff7d6; border-radius: ' . pf_mm(14) . ';', 0.9, '#ff8029');
		pf_img('icon_warn', 205, 705, 73, 76);
	}

	function pf_photobox()
	{
		pf_r(1161, 885, 1549, 1051, 'background: #e6f7ff; border-radius: ' . pf_mm(12) . ';', 0.85, '#90b9e3');
	}

	function pf_card($x0, $y0, $x1, $y1, $ix, $iy, $icon, $qr, $qx0, $qy0, $qx1, $qy1)
	{
		pf_r($x0, $y0, $x1, $y1, 'background: #ffffff; border-radius: ' . pf_mm(14) . ';', 0.85, '#90b9e3');
		pf_img('card_icon', $ix, $iy, 74, 75);
		if ($qr !== '') {
			echo '<img src="' . $qr . '" style="position: absolute; left: ' . pf_mm($qx0 - 2) . '; top: ' . pf_mm($qy0 - 2) . '; width: ' . pf_mm($qx1 - $qx0 + 4) . '; height: ' . pf_mm($qy1 - $qy0 + 4) . ';">';
		}
	}

	/* tick box ; $key lets the dynamic data tick it later (ticked = solid navy box) ; $variant 'w' = box on a coloured bar */
	function pf_cb($x, $y, $key = '', $variant = ''){	$ticked = (isset($GLOBALS['ticked']) && is_array($GLOBALS['ticked'])) ? $GLOBALS['ticked'] : array();	$on = ($key !== '' && (in_array($key, $ticked, true) || preg_match('/^decl_[1-6]$/', $key)));	pf_r($x, $y, $x + 23, $y + 23, 'background: #ffffff; border-radius: ' . pf_mm(3) . ';', 1.4, ($on ? '#002049' : '#90b9e3'));	if ($on) {		pf_img('tick', $x, $y, 23, 23);	}}

	/* value for a line: $gate (optional) = tick key that must be ticked for the value to print */
	function pf_val($key, $gate = '')
	{
		$data = (isset($GLOBALS['data']) && is_array($GLOBALS['data'])) ? $GLOBALS['data'] : array();
		$ticked = (isset($GLOBALS['ticked']) && is_array($GLOBALS['ticked'])) ? $GLOBALS['ticked'] : array();
		if ($key === '' || ($gate !== '' && !in_array($gate, $ticked, true))) {
			return '';
		}
		return (isset($data[$key]) && $data[$key] !== '') ? (string) $data[$key] : '';
	}

	/* underline (thin light-blue rule) + dynamic value printed on it */
	function pf_ln($x0, $x1, $y, $key = '', $gate = '')
	{
		pf_r($x0, $y, $x1, $y + 0.85, 'background: #90b9e3;');
		$v = pf_val($key, $gate);
		if ($v !== '') {
			pf_t($x0 + 8, $y - 9, $v, 7.3);
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PIRB Registration Application Form</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        html, body { margin: 0; padding: 0; background: #ffffff; }
        body { font-family: Helvetica, Arial, sans-serif; color: #002049; }
        .page { position: relative; width: 210mm; height: 296.5mm; overflow: hidden; background: #ffffff; }
    </style>
</head>

<body>
<!-- ======================= PAGE 1 ======================= -->
<div class="page" style="page-break-after: always;">
<?php
pf_r(47, 207, 1608, 804, 'background: #ffffff; border-radius: ' . pf_mm(10) . '; padding-bottom: 2px;', 2, '#90b9e3');
pf_panel(46,817,1608,1439,0.85);
pf_panel(46,1456,1608,1620,0.85);
pf_panel(46,1637,814,1923,0.85);
pf_panel(839,1637,1608,1923,0.85);
pf_panel(46,1939,1608,2106,0.85);
pf_bar(47,207,1607,264,'light');
pf_circle(61,216,38);
pf_bar(47,817,1607,875,'green');
pf_circle(61,827,38);
pf_bar(47,1456,1607,1514,'navy');
pf_circle(61,1466,38);
pf_bar(47,1637,813,1694,'green');
pf_circle(61,1646,38);
pf_bar(840,1637,1607,1694,'green');
pf_circle(854,1646,38);
pf_bar(47,1939,1607,1997,'navy');
pf_circle(61,1949,38);
pf_header(1);
pf_footer();
pf_info(59,738,1595,797,74,751);
pf_info(59,1560,1595,1615,74,1571);
pf_info(59,2039,1595,2093,74,2049);
pf_step(1,109,476);
pf_step(2,301,476);
pf_step(3,490,476);
pf_step(4,680,476);
pf_step(5,870,476);
pf_step(6,1059,476);
pf_step(7,1249,476);
pf_step(8,1439,476);
pf_arrow(214,510);
pf_arrow(404,510);
pf_arrow(594,510);
pf_arrow(784,510);
pf_arrow(974,510);
pf_arrow(1163,510);
pf_arrow(1353,510);
pf_vline(821,1309,1389);
pf_cb(303,891,'title_mr');
pf_cb(484,891,'title_mrs');
pf_cb(664,891,'title_ms');
pf_cb(845,891,'title_dr');
pf_cb(1025,891,'title_other');
pf_cb(59,1108,'lang_english');
pf_cb(303,1108,'lang_afrikaans');
pf_cb(548,1108,'lang_isizulu');
pf_cb(792,1108,'lang_isixhosa');
pf_cb(1037,1108,'lang_sesotho');
pf_cb(1281,1108,'lang_setswana');
pf_cb(59,1147,'lang_siswati');
pf_cb(303,1147,'lang_tshivenda');
pf_cb(548,1147,'lang_isindebele');
pf_cb(792,1147,'lang_other');
pf_cb(303,1191,'gender_male');
pf_cb(526,1191,'gender_female');
pf_cb(748,1191,'gender_other');
pf_cb(59,1274,'race_black');
pf_cb(303,1274,'race_coloured');
pf_cb(548,1274,'race_indian');
pf_cb(792,1274,'race_white');
pf_cb(1037,1274,'race_other');
pf_cb(401,1319,'sa_citizen');
pf_cb(1214,1319,'res_citizen');
pf_cb(59,1358,'sa_pr');
pf_cb(370,1358,'sa_other');
pf_cb(853,1358,'res_pr');
pf_cb(1164,1358,'res_other');
pf_cb(303,1402,'disability_yes');
pf_cb(526,1402,'disability_no');
pf_cb(59,2011,'apply_licensed');
pf_cb(404,2011,'apply_operator');
pf_cb(878,2011,'apply_assistant');
pf_cb(1328,2011,'apply_learner');
pf_cb(1254,1655,'post_same_as_phys','w');
pf_ln(1144,1586,911,'title_other','title_other');
pf_ln(231,805,955,'first_name','');
pf_ln(977,1585,955,'surname','');
pf_ln(269,813,1000,'id_number','');
pf_ln(1141,1585,1000,'dob','');
pf_ln(211,1585,1044,'nationality','');
pf_ln(925,1585,1166,'lang_other','lang_other');
pf_ln(889,1585,1211,'gender_other','gender_other');
pf_ln(1180,1586,1294,'race_other','race_other');
pf_ln(475,797,1377,'sa_other','sa_other');
pf_ln(1269,1585,1377,'res_other','res_other');
pf_ln(908,1585,1422,'disability_text','');
pf_ln(269,805,1555,'mobile','');
pf_ln(1038,1586,1555,'email','');
pf_ln(305,797,1734,'phys_street','');
pf_ln(194,797,1776,'phys_province','');
pf_ln(125,797,1817,'phys_city','');
pf_ln(153,797,1859,'phys_suburb','');
pf_ln(183,797,1901,'phys_code','');
pf_ln(1099,1591,1734,'post_street','');
pf_ln(988,1591,1776,'post_province','');
pf_ln(919,1591,1817,'post_city','');
pf_ln(947,1591,1859,'post_suburb','');
pf_ln(977,1591,1901,'post_code','');
pf_t(69.0,88.2,'PIRB Registration',22.6,'b','#FFFFFF',0.645);
pf_t(69.5,151.9,'Application Form',22.7,'b','#FFFFFF',0.504);
pf_t(1404.5,109.4,'Page 1 of 2',7.8,'b','#002049',0.361);
pf_t(150.0,2179.0,'Your PIRB registration is the start of your professional  journey. It lies in your hands to keep it active and credible.',9.6,'i','#FFFFFF',0.113);
pf_t(153.0,2213.9,'Apply correctly. Complete the process. Keep it active.',8.8,'bi','#568E09',0.068);
pf_t(206.6,2287.7,'www.pirb.co.za / 0861 747 275 / mail@pirb.co.za',9.2,'b','#002049',0.075);
pf_t(1284.5,2289.8,'Copyright PIRB. All rights reserved.',7.3,'','#002049',0.116);
pf_t(122.0,244.8,'REGISTRATION PROCEDURE',8.9,'b','#FFFFFF',0.208);
pf_t(70.6,244.7,'1',10.2,'b','#002049',0.000);
pf_t(122.0,855.8,'APPLICANT DETAILS',8.9,'b','#FFFFFF',0.119);
pf_t(72.1,855.9,'2',10.2,'b','#002049',0.000);
pf_t(122.0,1494.8,'CONTACT DETAILS',8.9,'b','#FFFFFF',0.109);
pf_t(72.1,1494.2,'3',10.2,'b','#002049',0.000);
pf_t(122.0,1674.8,'PHYSICAL ADDRESS',8.9,'b','#FFFFFF',0.216);
pf_t(72.1,1674.7,'4',10.2,'b','#002049',0.000);
pf_t(915.0,1674.8,'POSTAL ADDRESS',8.9,'b','#FFFFFF',0.229);
pf_t(865.1,1675.1,'5',10.2,'b','#002049',0.000);
pf_t(121.5,1977.8,'WHAT ARE YOU APPLYING FOR?',8.9,'b','#FFFFFF',0.238);
pf_t(541.0,1974.1,'(tick one)',6.8,'','#FFFFFF',0.258);
pf_t(72.1,1978.2,'6',10.2,'b','#002049',0.000);
pf_t(60.5,301.0,'Please read this before completing your application:',6.8,'b','#002049',0.054);
pf_t(60.5,333.0,'Complete all required sections in full, attach the required supporting documents and submit your application to PIRB. Once received, PIRB will provide you with the applicable',7.0,'','#002049',0.008);
pf_t(60.5,359.0,'payment details. Your application will be processed once payment has been received. Registration remains subject to PIRB verification and approval.',7.0,'','#002049',-0.007);
pf_t(61.5,391.0,'Follow the registration steps below:',6.8,'b','#002049',0.052);
pf_t(61.5,425.2,'The steps below show what you must do, what PIRB will check, and what happens after your application is submitted. If information is missing or unclear, PIRB may',7.4,'','#002049',0.006);
pf_t(62.5,451.3,'contact you and your application may be delayed.',7.2,'','#002049',0.294);
pf_t(111.0,592.2,'Complete',6.6,'b','#002049',0.639);
pf_t(106.0,612.2,'Application',6.6,'b','#002049',0.218);
pf_t(88.0,646.3,'Start your PIRB',7.3,'','#002049',0.010);
pf_t(106.5,671.8,'registration',7.3,'','#002049',0.336);
pf_t(106.5,698.3,'application.',7.3,'','#002049',0.310);
pf_t(316.0,593.8,'Submit',6.6,'b','#002049',0.775);
pf_t(296.0,612.2,'Application',6.6,'b','#002049',0.518);
pf_t(271.0,646.3,'Submit completed',7.3,'','#002049',-0.487);
pf_t(283.0,672.3,'application and',7.3,'','#002049',-0.387);
pf_t(303.0,697.8,'supporting',7.3,'','#002049',-0.521);
pf_t(298.5,724.3,'documents.',7.3,'','#002049',-0.425);
pf_t(512.0,593.3,'Make',6.6,'b','#002049',1.047);
pf_t(500.0,611.7,'Payment',6.6,'b','#002049',0.430);
pf_t(469.5,645.3,'PIRB will provide',6.4,'','#002049',0.165);
pf_t(452.5,666.3,'payment instructions.',6.4,'','#002049',0.151);
pf_t(457.5,687.3,'Payment is required',6.4,'','#002049',0.161);
pf_t(446.0,708.3,'before your application',6.4,'','#002049',0.097);
pf_t(463.0,728.3,'can be processed.',6.4,'','#002049',0.170);
pf_t(704.0,592.0,'PIRB',6.6,'b','#002049',-0.266);
pf_t(693.0,612.8,'Verifies',6.6,'b','#002049',0.394);
pf_t(672.5,646.3,'PIRB checks',7.3,'','#002049',-0.007);
pf_t(657.0,672.3,'your details and',7.3,'','#002049',0.123);
pf_t(676.5,698.3,'documents.',7.3,'','#002049',0.352);
pf_t(881.0,592.1,'Missing',6.6,'b','#002049',0.125);
pf_t(867.0,613.3,'Information',6.6,'b','#002049',0.117);
pf_t(876.5,646.3,'PIRB may',7.3,'','#002049',-0.324);
pf_t(858.0,672.3,'contact you if',7.3,'','#002049',0.421);
pf_t(871.0,698.3,'anything is',7.3,'','#002049',0.306);
pf_t(884.5,724.3,'unclear.',7.3,'','#002049',-0.021);
pf_t(1052.5,592.1,'Registration',6.6,'b','#002049',0.276);
pf_t(1068.0,613.3,'Decision',6.6,'b','#002049',0.226);
pf_t(1037.5,646.3,'Your application',7.3,'','#002049',0.172);
pf_t(1047.5,672.3,'is approved or',7.3,'','#002049',0.039);
pf_t(1067.0,698.3,'declined.',7.3,'','#002049',0.228);
pf_t(1260.0,593.8,'Activate',6.6,'b','#002049',0.382);
pf_t(1268.0,612.8,'Profile',6.6,'b','#002049',0.159);
pf_t(1247.0,646.3,'If approved,',7.3,'','#002049',0.173);
pf_t(1243.5,671.8,'activate your',7.3,'','#002049',0.253);
pf_t(1248.5,698.3,'PIRB online',7.3,'','#002049',-0.008);
pf_t(1267.5,724.3,'profile.',7.3,'','#002049',0.305);
pf_t(1443.0,592.2,'Complete',6.6,'b','#002049',0.496);
pf_t(1445.0,612.8,'Induction',6.6,'b','#002049',0.064);
pf_t(1402.0,646.3,'Create a free PIRB',7.3,'','#002049',-0.077);
pf_t(1406.5,672.3,'LMS account and',7.3,'','#002049',0.156);
pf_t(1444.0,698.3,'complete',7.3,'','#002049',0.389);
pf_t(1441.5,724.3,'induction.',7.3,'','#002049',0.355);
pf_t(203.5,761.2,'Payment does not guarantee registration. Registration remains subject to PIRB verification and approval. Refunds, where applicable, are',7.4,'','#002049',0.037);
pf_t(639.5,786.2,'handled in line with PIRB’s refund policy.',7.4,'','#002049',-0.057);
pf_t(61.0,906.8,'Title (tick one):',7.3,'','#002049',0.252);
pf_t(333.5,906.5,'Mr',7.3,'','#002049',1.356);
pf_t(513.5,907.3,'Mrs',7.3,'','#002049',0.608);
pf_t(694.5,907.3,'Ms',7.3,'','#002049',-0.031);
pf_t(874.5,906.5,'Dr',7.3,'','#002049',0.603);
pf_t(1055.5,907.3,'Other',7.3,'','#002049',0.321);
pf_t(61.0,951.8,'First Name/s:',7.3,'','#002049',0.287);
pf_t(852.5,951.8,'Surname:',7.3,'','#002049',0.012);
pf_t(61.0,996.3,'ID / Passport Number:',7.3,'','#002049',0.170);
pf_t(852.0,995.8,'Date of Birth (DD/MM/YYYY):',7.3,'','#002049',0.349);
pf_t(61.5,1040.3,'Nationality:',7.3,'','#002049',0.335);
pf_t(61.5,1084.8,'Home Language (tick one):',7.3,'','#002049',0.100);
pf_t(88.0,1124.3,'English',7.3,'','#002049',0.416);
pf_t(333.0,1124.3,'Afrikaans',7.3,'','#002049',0.309);
pf_t(577.5,1124.3,'isiZulu',7.3,'','#002049',0.401);
pf_t(822.0,1124.3,'isiXhosa',7.3,'','#002049',0.048);
pf_t(1066.0,1123.8,'Sesotho',7.3,'','#002049',0.266);
pf_t(1311.0,1123.8,'Setswana',7.3,'','#002049',-0.010);
pf_t(89.0,1162.8,'isiSwati',7.3,'','#002049',0.181);
pf_t(333.0,1162.8,'Tshivenda',7.3,'','#002049',-0.197);
pf_t(578.0,1162.8,'isiNdebele',7.3,'','#002049',0.146);
pf_t(822.5,1162.8,'Other',7.3,'','#002049',0.321);
pf_t(61.5,1206.8,'Gender (tick one):',7.3,'','#002049',0.218);
pf_t(333.5,1207.3,'Male',7.3,'','#002049',0.017);
pf_t(555.5,1207.3,'Female',7.3,'','#002049',-0.123);
pf_t(778.5,1207.3,'Other',7.3,'','#002049',0.321);
pf_t(61.0,1251.3,'Racial Status (tick one):',7.3,'','#002049',0.203);
pf_t(88.0,1290.3,'Black',7.3,'','#002049',0.593);
pf_t(333.0,1290.3,'Coloured',7.3,'','#002049',0.245);
pf_t(577.0,1290.3,'Indian',7.3,'','#002049',0.351);
pf_t(822.5,1290.3,'White',7.3,'','#002049',0.042);
pf_t(1067.5,1290.3,'Other',7.3,'','#002049',0.071);
pf_t(60.5,1334.3,'South African Status (tick one):',7.3,'','#002049',0.274);
pf_t(430.0,1334.8,'South African Citizen',7.3,'','#002049',0.233);
pf_t(855.0,1334.3,'Residential Status (tick one):',7.3,'','#002049',0.203);
pf_t(1243.5,1334.3,'South African Citizen',7.3,'','#002049',-0.367);
pf_t(88.5,1373.8,'Permanent Resident',7.3,'','#002049',0.185);
pf_t(400.5,1373.8,'Other',7.3,'','#002049',0.321);
pf_t(883.5,1373.8,'Permanent Resident',7.3,'','#002049',0.126);
pf_t(1194.5,1373.8,'Other',7.3,'','#002049',0.321);
pf_t(61.0,1417.8,'Disability (tick one):',7.3,'','#002049',0.248);
pf_t(333.0,1418.3,'Yes',7.3,'','#002049',-0.971);
pf_t(555.5,1418.3,'No',7.3,'','#002049',0.082);
pf_t(680.0,1418.3,'If yes, please specify:',7.3,'','#002049',0.143);
pf_t(61.5,1551.3,'Mobile Number:',7.3,'','#002049',0.067);
pf_t(852.0,1551.3,'Email Address:',7.3,'','#002049',0.049);
pf_t(144.5,1593.0,'Your mobile number and email address will be used to contact you. Your email address will also be your PIRB login username.',7.0,'','#002049',0.005);
pf_t(60.5,1730.3,'Street Number & Name:',7.3,'','#002049',0.131);
pf_t(854.5,1730.3,'Street Number & Name:',7.3,'','#002049',0.131);
pf_t(61.0,1772.3,'Province:',7.3,'','#002049',0.184);
pf_t(855.0,1772.3,'Province:',7.3,'','#002049',0.184);
pf_t(60.5,1813.3,'City:',7.3,'','#002049',0.360);
pf_t(854.5,1813.3,'City:',7.3,'','#002049',0.610);
pf_t(60.5,1855.3,'Suburb:',7.3,'','#002049',0.329);
pf_t(854.5,1855.3,'Suburb:',7.3,'','#002049',0.329);
pf_t(61.0,1897.3,'Area Code:',7.3,'','#002049',-0.065);
pf_t(855.5,1897.3,'Area Code:',7.3,'','#002049',0.158);
pf_t(88.5,2027.3,'Licensed Plumber',7.3,'','#002049',0.179);
pf_t(434.0,2027.3,'Technical Operator Practitioner',7.3,'','#002049',0.146);
pf_t(907.5,2027.3,'Technical Assistant Practitioner',7.3,'','#002049',0.197);
pf_t(1358.0,2027.3,'Learner Plumber',7.3,'','#002049',-0.002);
pf_t(154.5,2058.1,'Not sure which registration category applies to you? Details of each category and the applicable registration fees are available on the PIRB website or from PIRB on request.',6.7,'','#002049',-0.003);
pf_t(346.5,2078.1,'Specialisation and Master Plumber designations can only be applied for after your initial PIRB registration has been approved.',6.7,'','#002049',-0.005);
pf_t(1286.0,1671.8,'Same as physical address',7.3,'','#002049',-0.030);
?>
</div>
<!-- ======================= PAGE 2 ======================= -->
<div class="page">
<?php
pf_panel(45,204,1607,420,0.85);
pf_panel(45,437,1607,804,0.85);
pf_panel(45,820,1607,1131,0.85);
pf_panel(45,1148,1607,1453,0.85);
pf_panel(45,1470,1607,2078,0.85);
pf_bar(46,204,1606,261,'navy');
pf_circle(60,214,38);
pf_bar(46,437,1606,495,'green');
pf_circle(60,447,38);
pf_bar(46,820,1606,878,'navy');
pf_circle(60,830,38);
pf_bar(46,1148,1606,1205,'green');
pf_circle(60,1158,38);
pf_bar(46,1470,1606,1527,'navy');
pf_circle(60,1480,38);
pf_header(2);
pf_footer();
pf_info(60,352,1593,408,74,362);
pf_info(103,1063,1549,1118,122,1078);
pf_info(56,1377,1596,1440,122,1387);
pf_warnbox();
pf_photobox();
pf_card(56,1219,822,1363,94,1253,'card_icon.png',$GLOBALS['pf_img']['qr_conduct'],692,1243,787,1338);
pf_card(828,1219,1597,1363,866,1253,'card_icon.png',$GLOBALS['pf_img']['qr_terms'],1463,1241,1561,1340);
pf_cb(499,275,'card_yes');
pf_cb(579,275,'card_no');
pf_cb(289,318,'card_collect');
pf_cb(443,318,'card_mail');
pf_cb(566,317,'card_courier');
pf_cb(61,511,'bill_applicant');
pf_cb(526,511,'bill_company');
pf_cb(77,897,'doc_id');
pf_cb(76,941,'doc_photo');
pf_cb(76,986,'doc_trade');
pf_cb(76,1030,'doc_experience');
pf_cb(77,1582,'decl_1');
pf_cb(77,1630,'decl_2');
pf_cb(77,1677,'decl_3');
pf_cb(77,1724,'decl_4');
pf_cb(77,1771,'decl_5');
pf_cb(77,1818,'decl_6');
pf_ln(223,1566,596,'company_name','');
pf_ln(452,1566,635,'company_reg','');
pf_ln(376,1565,673,'company_vat','');
pf_ln(228,1552,1887,'sign_name','');
pf_ln(228,1552,1940,'sign_id','');
pf_ln(228,1552,1992,'sign_signature','');
pf_ln(228,1552,2045,'sign_date','');
pf_t(69.0,88.2,'PIRB Registration',22.6,'b','#FFFFFF',0.645);
pf_t(69.5,151.9,'Application Form',22.7,'b','#FFFFFF',0.504);
pf_t(1404.5,109.4,'Page 2 of 2',7.8,'b','#002049',0.361);
pf_t(150.0,2179.0,'Your PIRB registration is the start of your professional  journey. It lies in your hands to keep it active and credible.',9.6,'i','#FFFFFF',0.113);
pf_t(153.0,2213.9,'Apply correctly. Complete the process. Keep it active.',8.8,'bi','#568E09',0.068);
pf_t(206.6,2287.7,'www.pirb.co.za / 0861 747 275 / mail@pirb.co.za',9.2,'b','#002049',0.075);
pf_t(1284.5,2289.8,'Copyright PIRB. All rights reserved.',7.3,'','#002049',0.116);
pf_t(120.5,241.8,'REGISTRATION CARD',8.9,'b','#FFFFFF',0.120);
pf_t(71.1,241.7,'7',10.2,'b','#002049',0.000);
pf_t(120.5,475.8,'BILLING AND PAYMENT DETAILS',8.9,'b','#FFFFFF',0.128);
pf_t(538.0,472.6,'(tick applicable)',6.8,'','#FFFFFF',0.298);
pf_t(71.1,475.2,'8',10.2,'b','#002049',0.000);
pf_t(120.5,858.6,'REQUIRED DOCUMENTS',8.9,'b','#FFFFFF',0.136);
pf_t(434.5,855.6,'(tick if attached)',6.8,'','#FFFFFF',0.216);
pf_t(71.1,859.2,'9',10.2,'b','#002049',0.000);
pf_t(120.5,1185.8,'CODE OF CONDUCT AND TERMS OF REGISTRATION',8.9,'b','#FFFFFF',0.181);
pf_t(63.7,1186.2,'10',10.2,'b','#002049',0.000);
pf_t(121.0,1508.1,'APPLICANT DECLARATION, ACCEPTANCE AND SIGNATURE',9.0,'b','#FFFFFF',-0.016);
pf_t(62.2,1507.7,'11',10.2,'b','#002049',0.000);
pf_t(61.5,293.3,'Do you require a physical registration ID card?',7.3,'','#002049',0.152);
pf_t(529.0,294.3,'Yes',7.3,'','#002049',-1.471);
pf_t(608.5,294.3,'No',7.3,'','#002049',1.082);
pf_t(61.0,335.8,'Delivery method (if yes):',7.3,'','#002049',0.141);
pf_t(318.0,337.3,'Collect',7.3,'','#002049',0.502);
pf_t(472.5,337.8,'Mail',7.3,'','#002049',0.275);
pf_t(596.5,336.8,'Courier',7.3,'','#002049',0.085);
pf_t(176.5,376.2,'A physical PIRB registration card is optional. If you choose to receive one, the applicable card and delivery fees will apply. These fees can be viewed on the PIRB website or',6.5,'','#002049',0.000);
pf_t(777.5,399.3,'requested from PIRB.',6.4,'','#002049',0.161);
pf_t(90.5,526.3,'Invoice to be raised in the applicant’s name',7.3,'','#002049',0.165);
pf_t(555.5,526.3,'Invoice to be raised in the company’s name',7.3,'','#002049',0.122);
pf_t(61.5,559.0,'Complete the company details below only if the invoice must be issued in a company’s name.',7.0,'','#002049',-0.012);
pf_t(61.5,592.3,'Company Name:',7.3,'','#002049',-0.012);
pf_t(61.5,630.8,'Company Registration Number (optional):',7.3,'','#002049',0.153);
pf_t(61.5,669.3,'Company VAT Number (optional):',7.3,'','#002049',-0.014);
pf_t(345.0,724.2,'It is important to note and understand that payment does not guarantee registration. Registration remains subject to PIRB',7.4,'','#002049',0.095);
pf_t(334.5,746.2,'verification and approval. If your application is not approved, any refund will be handled in line with PIRB’s refund policy, less',7.4,'','#002049',0.021);
pf_t(761.5,768.2,'any applicable fees and costs.',7.4,'','#002049',0.021);
pf_t(106.0,914.1,'ID / Passport Copy',7.3,'','#002049',0.225);
pf_t(105.5,957.8,'Photo ID / Profile Photo',7.3,'','#002049',0.222);
pf_t(105.0,1002.9,'Trade Certificate / Results / Proof of Training (where applicable)',7.3,'','#002049',0.223);
pf_t(105.0,1046.8,'Proof of Practising Experience (where applicable to designation applied for)',7.3,'','#002049',0.222);
pf_t(1189.5,908.9,'PHOTO ID REQUIREMENTS:',6.6,'b','#002049',0.166);
pf_t(1223.0,935.3,'Recent (less than 6 months old)',7.3,'','#002049',0.190);
pf_t(1223.5,957.3,'Clear and in colour',7.3,'','#002049',0.100);
pf_t(1223.0,977.8,'Head-and-shoulders only',7.3,'','#002049',0.156);
pf_t(1223.5,998.8,'Plain / white background',7.3,'','#002049',0.307);
pf_t(1223.5,1019.3,'No sunglasses or hats',7.3,'','#002049',0.069);
pf_t(1223.5,1040.3,'No Ai-generated images allowed',7.3,'','#002049',0.136);
pf_t(181.0,1086.7,'Applications may be delayed or placed on hold if the required supporting documents are missing, unclear, or not applicable to the registration',7.5,'','#002049',-0.044);
pf_t(741.0,1109.9,'category selected.',7.4,'','#002049',0.481);
pf_t(187.0,1250.8,'PIRB Plumber’s Code of Conduct',7.0,'b','#002049',0.004);
pf_t(959.5,1250.9,'PIRB Terms and Conditions of Registration',7.0,'b','#002049',0.007);
pf_t(187.0,1283.0,'This explains the professional conduct,',7.0,'','#002049',-0.002);
pf_t(187.0,1306.0,'responsibilities, and accountabilities of a',7.0,'','#002049',0.000);
pf_t(186.0,1328.0,'PIRB-registered plumber.',7.0,'','#002049',0.027);
pf_t(960.0,1283.0,'This explains how PIRB registration is applied for,',7.0,'','#002049',-0.020);
pf_t(960.0,1306.5,'verified, maintained, renewed, recorded, and',7.0,'','#002049',0.005);
pf_t(959.5,1328.8,'administered.',7.0,'','#002049',0.023);
pf_t(192.5,1401.3,'Before signing, please read the PIRB Plumbers’ Code of Conduct and the PIRB Terms and Conditions of Registration, available on the PIRB',7.3,'','#002049',0.066);
pf_t(676.0,1423.2,'website or from PIRB on request.',7.4,'','#002049',-0.026);
pf_t(77.5,1561.1,'By signing this application, I confirm that:',6.7,'b','#002049',0.065);
pf_t(111.0,1597.7,'The information and documents submitted in this application are true, correct, and complete.',7.5,'','#002049',-0.011);
pf_t(110.0,1645.2,'I understand that PIRB may verify my identity, qualification, documents, and application details.',7.4,'','#002049',0.075);
pf_t(110.0,1692.7,'I understand that payment does not guarantee registration and that my registration is subject to verification and approval, and may be declined.',7.5,'','#002049',-0.033);
pf_t(110.0,1739.7,'I understand that all applicants must complete the free, online PIRB induction course, which forms part of the registration process.',7.5,'','#002049',-0.023);
pf_t(110.0,1787.3,'I have read, understood, and agree to comply with the PIRB Plumbers’ Code of Conduct and the PIRB Terms and Conditions of Registration.',7.3,'','#002049',0.093);
pf_t(110.5,1833.7,'I consent to the processing of my personal information for registration, verification, compliance, and related administrative purposes.',7.5,'','#002049',0.002);
pf_t(77.0,1883.3,'Full Name:',7.3,'','#002049',-0.004);
pf_t(76.0,1936.3,'ID/Passport No:',7.3,'','#002049',0.277);
pf_t(77.5,1988.3,'Signature:',7.3,'','#002049',0.284);
pf_t(77.0,2041.3,'Date:',7.3,'','#002049',0.382);
pf_dot(1205,927,5);
pf_dot(1205,948,5);
pf_dot(1205,969,5);
pf_dot(1205,990,5);
pf_dot(1205,1010,5);
pf_dot(1205,1031,5);
?>
</div>
</body>

</html>
