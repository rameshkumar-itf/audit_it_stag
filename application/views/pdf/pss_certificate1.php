<?php
if (!function_exists('imageconversion')) {

    function imageconversion($path)
    {
        if (empty($path)) {
            return '';
        }

        $data = @file_get_contents($path);

        if ($data === false) {
            return '';
        }


        $type = pathinfo($path, PATHINFO_EXTENSION);
        if ($type === 'webp') {
            $image = @imagecreatefromwebp($path);

            if (!$image) {
                return '';
            }

            ob_start();
            imagejpeg($image, null, 90);
            $data = ob_get_clean();

            return 'data:image/jpeg;base64,' . base64_encode($data);
        }
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}

$site_logo    = imageconversion(base_url() . "assets/images/logo-img.png");
$saqr_img    = imageconversion(base_url() . "assets/images/saqr.png");
// $background_img    = imageconversion(base_url()."assets/images/pss_certificate_bg.png");
$background_img    = imageconversion(base_url() . "assets/images/pss_certificte_template.jpg");
$shield_icon    = imageconversion(base_url() . "assets/images/Group1.jpg");

$user_icon = imageconversion(base_url() . "assets/images/certificate/user.jpg");
$id_icon = imageconversion(base_url() . "assets/images/certificate/user-id-card.jpg");
$shield_check = imageconversion(base_url() . "assets/images/certificate/check-shield.jpg");
$bag = imageconversion(base_url() . "assets/images/certificate/briefcase.jpg");
$seal_check= imageconversion(base_url() . "assets/images/certificate/seal-check.jpg");
$shield = imageconversion(base_url() . "assets/images/certificate/shield.jpg");
$camera = imageconversion(base_url() . "assets/images/camera.jpg");
$calendar_icon = imageconversion(base_url() . "assets/images/certificate/calendar.jpg");






$plumber_userid    	    = (isset($userdata['id']) && $userdata['id'] !='') ? $userdata['id'] : '';
$plumber_name      	    = (isset($userdata['name']) && $userdata['name'] !='') ? $userdata['name'] : '';
$reg_no            	    = (isset($userdata['registration_no']) && $userdata['registration_no'] !='') ? $userdata['registration_no'] : '';
$renewal_date    	    = (isset($userdata['expirydate']) &&  $userdata['expirydate']!='1970-01-01') ? date('d F Y', strtotime($userdata['expirydate'])) : '';
$registration_date 	    = (isset($userdata['registration_date']) && $userdata['registration_date']!='1970-01-01') ? date('d F Y', strtotime($userdata['registration_date'])) : '';
$plumber_designation    = (isset($userdata['designation']) && $userdata['designation'] > 0) ? $this->config->item('designation2')[$userdata['designation']] : '';
$plumber_status_id      	= (isset($userdata['plumberstatus']) && $userdata['plumberstatus'] !='') ? $userdata['plumberstatus'] : '';

if($plumber_status_id=='7'){

        $plumber_status_id       = '1';
}
$plumber_status        	= (isset($plumber_status_id) && $plumber_status_id !='') ? $this->config->item('plumberstatus')[$plumber_status_id] : '';
$plumber_company        = (isset($userdata['companyname']) && $userdata['companyname'] !='') ?$userdata['companyname'] : 'Unemployed';
$specialisationsid 		= isset($userdata['specialisations']) ? array_filter(explode(',', $userdata['specialisations'])) : [];

$pssScore           = $pss_Score ?? 0;
$pssLevel           = $pss_Level ?? '';

$level      = strtolower($pssLevel);
$pss_images = [
    'active' => base_url('assets/images/circular-star.svg'),
    'developing' => base_url('assets/images/medal.svg'),
    'good' => base_url('assets/images/silver-cup.svg'),
    'advanced' => base_url('assets/images/golden-crown.svg'),
    'distinguished' => base_url('assets/images/green-diamond.svg'),
];
$iconPath   = imageconversion(base_url()."assets/images/certificate/$level.jpg");

//qr code image
$qr_img    = imageconversion(base_url().$qr_image);

?>
<!DOCTYPE html>
<html>

<head>

    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
        }

        .page {

            /* width: 848px;
            height: 1086px; */
            position: relative;
            background-image: url(<?php echo $background_img; ?>);
            background-repeat: no-repeat;
            background-size: 100% 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        /* ======================
            HEADER
        ====================== */

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-left {

            width: 60%;
            vertical-align: top;
        }

        .logo-left img {

            width: 230px;
        }

        .logo-right {

            width: 40%;
            text-align: right;
            vertical-align: top;
        }

        .right-inner-table {

            /* margin-left:auto; */
            border-collapse: collapse;
        }

        .saqa-logo-cell {

            width: 90px;
            vertical-align: middle;
            padding-right: 15px;
        }

        .saqa-logo-cell img {
            width: 85px;
        }

        .saqa-text-cell {

            border-left: 1px solid #cccccc;
            padding-left: 15px;
            vertical-align: middle;
            text-align: left;
        }

        .saqa-text {

            font-size: 11px;
            line-height: 16px;
            color: #0A2540;
            font-weight: normal;
        }

        /* ======================
            TITLE
        ====================== */

        .title-section {
            text-align: center;
            margin-top: 10px;
        }

        .title-small {
           font-size: 24px;
            font-weight: 700;
            color: #071b58;
            line-height: 34px;
        }

        .title-big {
            font-size: 44px;
            font-weight: bold;
            color: #071b58;
            line-height: 36px;
        }

        /* .gold-line {

            width: 120px;
            height: 2px;
            background: #d5a118;
            display: inline-block;
            vertical-align: middle;
        }

        .gold-icon {

            display: inline-block;
            width: 28px;
            height: 28px;
            line-height: 28px;
            border: 2px solid #d5a118;
            border-radius: 50%;
            color: #d5a118;
            text-align: center;
            margin: 0 12px;
            font-weight: bold;
        } */
        .title-divider-table{

            margin:10px auto 0 auto;
            border-collapse:collapse;
        }

        .divider-line-cell{
            vertical-align:middle;
            width:120px;
        }

        .divider-icon-cell{
            width:40px;
            text-align:center;
            vertical-align:middle;
            padding:0 12px;
        }

        .divider-icon-cell img{
            width:28px;
            display:block;
        }

        .gold-line{
            width:120px;
            height:2px;
            background:#d5a118;
        }

        .subtitle {

            margin-top: 5px;
            font-size: 14px;
            color: #1c2b63;
        }

        /* ======================
        PROFILE BOX
        ====================== */

        .profile-box{
            width:80%;
            margin:30px auto 0 auto;
            background:#ffffff;
            border:1px solid #dcdcdc;
            border-radius:20px;
            padding: 15px 25px;            
            box-sizing:border-box;
        }

        .profile-main-table{
            width:100%;
            border-collapse:collapse;
            table-layout:fixed;
        }

        .profile-column{
            width:48%;
            vertical-align:top;
        }

        .divider-column{
            width:4%;
            text-align:center;
            vertical-align:top;
        }

        .profile-divider{
            width:1px;
            height:160px;
            background:#d7d7d7;
            margin:0 auto;
        }

        .info-table{
            width:100%;
            border-collapse:collapse;
        }

        .info-table td{
            vertical-align:middle;
            padding-bottom:15px;
        }

        .icon-cell{
            width:1%;
            white-space:nowrap;
            padding-right:10px;
            /* vertical-align:top; */
        }

        .icon-cell img{
            width:22px;
            height:22px;
            display:block;
        }

        .text-cell{
            vertical-align:top; 
        }

        .label{
            font-size:14px;
            font-weight:bold;
            color:#071b58;
            line-height:14px;
        }

        .value{
            font-size:14px;
            color:#222222;
            line-height:14px;
            padding-top:2px;
        }

        .active-text{
            color:#36a832;
            font-weight:bold;
        }

        /* ======================
            STANDING
        ====================== */

        .standing-title {
            text-align: center;
            margin-top: 10px;
            font-size: 20px;
            font-weight: bold;
            color: #071b58;
        }

       .standing-box{
            width:80%;
            margin:5px auto 0 auto;
        }
        .standing-table {
            width: 100%;
        }

        .level-image img{
            width:90px
        }

        .gold-side-line{
            height:3px;
            background:#d5a118;
            width:100%;
        }
        .standing-values{
            text-align: center;
        }
        .score {
            font-size: 36px;
            font-weight: bold;
            color: #071b58;
        }

        .score-label {
            font-size: 24px;
            font-weight: bold;
            color: #071b58;
            /* margin-top: 10px; */
        }

        /* ======================
        DESCRIPTION
        ====================== */

        .description {
            margin: 30px auto 0;
            text-align: center;
            padding: 0 60px;
            color: #1c2b63;
            line-height: 16px;
            font-size: 12px;
            max-width: 560px;
        }

        /* ======================
            QR SECTION
        ====================== */

        .qr-section{
            width:80%;
            margin:35px auto 0 auto;
        }

        .qr-table{
            width:100%;
            border-collapse:collapse;
            table-layout:fixed;
        }

        .qr-image{
            width:48%;
            text-align:right;
            vertical-align:middle;
        }

        .qr-image img{

            width:110px;
            height:110px;
            border:3px solid #071b58;
            border-radius:12px;
        }

        .qr-center{
            width:48%;
            vertical-align:middle;
        }

        .camera-cell{
            width:40px;
            vertical-align:middle;
            padding-right:15px;
        }

        .camera-cell img{
            width:26px;
            display:block;
        }
        .mini-divider-column{
            width:4%;
            text-align: center;
            vertical-align: middle;
        }

        .mini-divider{
            width:1px;
            height:70px;
            background:#d6d6d6;
            margin:0 auto;
        }

        .scan-text{

            padding-left:15px;
            font-size:10px;
            line-height:14px;
            color:#071b58;
            font-weight:600;
            /* vertical-align: middle; */
        }

        /* ======================
            FOOTER
        ====================== */

        .footer-line {
            width: 560px;
            height: 2px;
            background: #d5a118;
            margin: 10px auto 0;
        }   

       
        .date-table{
            width:80%;
            margin:15px auto 0 auto;
            border-collapse:collapse;
        }

        .date-box{
            width:48%;
            text-align:center;
            vertical-align:middle;
        }

        .date-divider-column{
            width:4%;
            text-align:center;
        }

        .date-divider{
            width:1px;
            height:40px;
            background:#d6d6d6;
            margin:0 auto;
        }

        .date-icon-cell{
            width:28px;
            vertical-align:middle;
            padding-right:10px;
        }

        .date-icon-cell img{
            width:20px;
            display:block;
        }

        .date-text-cell{
            text-align:left;
        }

        .date-title{
            font-size:14px;
            font-weight:bold;
            color:#071b58;
            line-height:18px;
        }

        .date-value{
            font-size:14px;
            color:#333333;
            line-height:20px;
        }

        .footer-note {

            /* margin-top: 20px; */
            text-align: center;
            font-size: 12px;
            line-height: 16px;
            color: #1c2b63;
            width: 530px;
            margin:20px auto 0;
        }
    </style>

</head>

<body>

    <div class="page">

        <!-- HEADER -->

        <table class="header-table" cellpadding="0" cellspacing="0">
            <tr>
                <!-- LEFT LOGO -->
                <td class="logo-left">
                    <img src="<?php echo $site_logo; ?>">
                </td>

                <!-- RIGHT SECTION -->
                <td class="logo-right">
                    <table class="right-inner-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="saqa-logo-cell">
                                <img src="<?php echo $saqr_img; ?>">
                            </td>

                            <td class="saqa-text-cell">
                                <div class="saqa-text">
                                    <strong>
                                        SAQA PROFESSIONAL<br>
                                        BODY RECOGNITION<br>
                                        NUMBER:
                                    </strong>
                                    <br>
                                    PIRB831
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>

            </tr>

        </table>

        <!-- TITLE -->

        <div class="title-section">

            <div class="title-small">
                PROFESSIONAL STANDING
            </div>

            <div class="title-big">
                CERTIFICATE
            </div>

            <!-- <div style="margin-top:18px;text-align: center;">

                <span class="gold-line"></span>

                <span class="gold-icon">✓</span>

                <span class="gold-line"></span>

            </div> -->
            <table class="title-divider-table" cellpadding="0" cellspacing="0">
                <tr>

                    <td class="divider-line-cell">

                        <div class="gold-line"></div>

                    </td>

                    <td class="divider-icon-cell">

                        <img src="<?php echo $shield_icon; ?>">

                    </td>

                    <td class="divider-line-cell">

                        <div class="gold-line"></div>

                    </td>

                </tr>

            </table>

            <div class="subtitle">
                Issued by the Plumbing Industry Registration Board (PIRB)
            </div>

        </div>

        <!-- PROFILE -->
        <div class="profile-box">
            <table class="profile-main-table" cellpadding="0" cellspacing="0" width="100%">                
                <tr>
                    <!-- LEFT SIDE -->
                    <td class="profile-column">

                        <table class="info-table" cellpadding="0" cellspacing="0">

                            <tr>

                                <td class="icon-cell">
                                    <img src="<?php echo $user_icon; ?>">
                                </td>

                                <td class="text-cell">
                                    <div class="label">
                                        Name:
                                    </div>

                                    <div class="value">
                                        <?= isset($plumber_name) ? $plumber_name : '-'; ?>
                                    </div>

                                </td>

                            </tr>

                            <tr>

                                <td class="icon-cell">
                                    <img src="<?php echo $id_icon; ?>">
                                </td>

                                <td class="text-cell">

                                    <div class="label">
                                        PIRB No.:
                                    </div>

                                    <div class="value">
                                        <?= isset($reg_no) ? $reg_no : '-'; ?>
                                    </div>

                                </td>

                            </tr>

                            <tr>

                                <td class="icon-cell">
                                    <img src="<?php echo $shield_check; ?>">
                                </td>

                                <td class="text-cell">

                                    <div class="label">
                                        Designation:
                                    </div>

                                    <div class="value">
                                       <?= isset($plumber_designation) ? $plumber_designation : '-'; ?>
                                    </div>

                                </td>

                            </tr>

                        </table>

                    </td>

                    <!-- DIVIDER -->

                    <td class="divider-column">

                        <div class="profile-divider"></div>

                    </td>

                    <!-- RIGHT SIDE -->

                    <td class="profile-column">

                        <table class="info-table" cellpadding="0" cellspacing="0">

                            <tr>

                                <td class="icon-cell">
                                    <img src="<?php echo $bag;  ?>">
                                </td>

                                <td class="text-cell">

                                    <div class="label">
                                        Employer:
                                    </div>

                                    <div class="value">
                                        <?= isset($plumber_company) ? $plumber_company : '-'; ?>
                                    </div>

                                </td>

                            </tr>

                            <tr>

                                <td class="icon-cell">
                                    <img src="<?php echo $seal_check; ?>">
                                </td>

                                <td class="text-cell">

                                    <div class="label">
                                        Status / Renewal Date:
                                    </div>

                                    <div class="value">

                                        <span class="active-text">
                                           <?= isset($plumber_status) ? $plumber_status : '-'; ?>
                                        </span>

                                        / <?= isset($renewal_date) ? $renewal_date : '-'; ?>

                                    </div>

                                </td>

                            </tr>

                            <tr>

                                <td class="icon-cell">
                                    <img src="<?php echo $shield; ?>">                                
                                </td>

                                <td class="text-cell">

                                    <div class="label">
                                        Specialisations:
                                    </div>

                                    <div class="value">
                                    <?php

                                        if(count($specialisationsid) > 0)
                                        {
                                            $specialisation_names = array();

                                            foreach($specialisationsid as $specialisationsdata)
                                            {
                                                $specialisation_names[] = isset($specialisations[$specialisationsdata]) 
                                                    ? $specialisations[$specialisationsdata] 
                                                    : '-';
                                            }

                                            $limited_specialisations = array_slice($specialisation_names, 0, 4);

                                            echo implode(', ', $limited_specialisations);
                                        }
                                        else
                                        {
                                            echo '-';
                                        }

                                        ?>
                                    </div>

                                </td>

                            </tr>

                        </table>

                    </td>

                </tr>
            </table>

        </div>

        <!-- STANDING -->

        <div class="standing-title">
            Professional Standing
        </div>

        <div class="standing-box">
            <table width="100%" border="0" cellpadding="0" cellspacing="0">

                <tr>

                    <td width="32%" valign="middle">
                        <div class="gold-side-line"></div>
                    </td>

                    <td width="36%" align="center" valign="middle">

                        <div class="level-image">
                            <img src="<?php echo $iconPath; ?>">
                        </div>                  

                    </td>

                    <td width="32%" valign="middle">
                        <div class="gold-side-line"></div>
                    </td>

                </tr>

            </table>
        </div>
        <div class="standing-values">           

            <div class="score-label">
                <?php echo $pssLevel; ?>
            </div>
            <div class="score">
                <?php echo $pssScore; ?>%
            </div>
        </div>

        <!-- DESCRIPTION -->

        <div class="description">

            Your Professional Standing provides an overall view
            of how you are working as a professional — based on
            quality, consistency and ongoing development.

        </div>

        <!-- QR -->

        <!-- <div class="qr-section">

            <table class="qr-table" border="0" cellpadding="0" cellspacing="0">

                <tr>

                    <td class="qr-image">

                        <img src="<?php echo $qr_img; ?>">

                    </td>

                    <td width="30"></td>

                    <td class="qr-divider"></td>
                   
                     <td class="">

                        <img src="<?php echo $camera; ?>">

                    </td>


                    <td width="30"></td>

                    <td class="qr-text">

                        Scan to view and verify the validity
                        of this certificate.

                    </td>

                </tr>

            </table>

        </div> -->
        <div class="qr-section">

            <table class="qr-table" border="0" cellpadding="0" cellspacing="0">

                <tr>

                    <!-- QR -->

                    <td class="qr-image" valign="middle">

                        <img src="<?php echo $qr_img; ?>">

                    </td>
                    <td class="mini-divider-column" valign="middle">
                        <div class="mini-divider"></div>
                    </td>

                    <!-- CENTER DIVIDER -->

                    <td class="qr-center" valign="middle">

                        <table border="0" cellpadding="0" cellspacing="0">

                            <tr>
                                <td class="camera-cell" valign="middle">
                                    <img src="<?php echo $camera; ?>">
                                </td>
                                <td class="scan-text" valign="middle">
                                    Scan to view<br>
                                    verify the validity<br>
                                    of this Certificate

                                </td>

                            </tr>

                        </table>

                    </td>

                </tr>

            </table>

        </div>

        <!-- FOOTER -->

        <div class="footer-line"></div>

        <!-- <table class="date-table" border="0" cellpadding="0" cellspacing="0">

            <tr>

                <td class="date-box">

                    <div class="date-title">
                        Issued Date
                    </div>

                    <div class="date-value">
                        <?= isset($issued_date) ? $issued_date : '-'; ?>
                    </div>

                </td>
                <td class="date-divider-column" valign="middle">
                    <div class="date-divider"></div>
                </td>
                <td class="date-box">             

                    <div class="date-title">
                        Reissue Date
                    </div>

                    <div class="date-value">
                         <?= isset($reissued_date) ? $reissued_date : '-'; ?>
                    </div>

                </td>

            </tr>

        </table> -->

        <table class="date-table" border="0" cellpadding="0" cellspacing="0">

    <tr>

        <!-- ISSUED DATE -->

        <td class="date-box">

            <table border="0" cellpadding="0" cellspacing="0" align="center">

                <tr>

                    <td class="date-icon-cell">

                        <img src="<?php echo $calendar_icon; ?>">

                    </td>

                    <td class="date-text-cell">

                        <div class="date-title">
                            Issued Date:
                        </div>

                        <div class="date-value">
                            <?= isset($issued_date) ? $issued_date : '-'; ?>
                        </div>

                    </td>

                </tr>

            </table>

        </td>

        <!-- CENTER DIVIDER -->

        <td class="date-divider-column" valign="middle">

            <div class="date-divider"></div>

        </td>

        <!-- REISSUE DATE -->

        <td class="date-box">

            <table border="0" cellpadding="0" cellspacing="0" align="center">

                <tr>

                    <td class="date-icon-cell">

                        <img src="<?php echo $calendar_icon; ?>">

                    </td>

                    <td class="date-text-cell">

                        <div class="date-title">
                            Reissue Date:
                        </div>

                        <div class="date-value">
                            <?= isset($reissued_date) ? $reissued_date : '-'; ?>
                        </div>

                    </td>

                </tr>

            </table>

        </td>

    </tr>

</table>

        <div class="footer-note">

            This certificate reflects your standing at the time
            of issue and may be updated periodically to reflect
            your professional activity over time.

        </div>

    </div>

</body>

</html>