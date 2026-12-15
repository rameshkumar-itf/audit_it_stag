<?php

if (!function_exists('imageconversion')) {

    function imageconversion($path)
    {
        if (empty($path)) {
            return '';
        }
       
        $type = pathinfo($path, PATHINFO_EXTENSION);       
        $data = file_get_contents($path);
        if ($data === false) {
            return '';
        }
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}

// $site_logo    = (base_url() . "assets/images/logo-img.png");
// $saqr_img    = imageconversion(base_url() . "assets/images/saqr.png");
// $user_icon = imageconversion(base_url() . "assets/images/certificate/user.jpg");
// $background_img    = imageconversion(base_url() . "assets/images/certificate/pss_certificte_templatenew.jpg");
// $shield_icon    = imageconversion(base_url() . "assets/images/Group1.jpg");

// $id_icon = imageconversion(base_url() . "assets/images/certificate/user-id-card.jpg");
// $shield_check = imageconversion(base_url() . "assets/images/certificate/check-shield.jpg");
// $bag = imageconversion(base_url() . "assets/images/certificate/briefcase.jpg");
// $seal_check= imageconversion(base_url() . "assets/images/certificate/seal-check.jpg");
// $shield = imageconversion(base_url() . "assets/images/certificate/shield.jpg");
// $camera = imageconversion(base_url() . "assets/images/camera.jpg");
// $calendar_icon = imageconversion(base_url() . "assets/images/certificate/calendar.jpg");


// $goldside_line_right = imageconversion(base_url() . "assets/images/certificate/goldside_line_right.jpg");
// $headerside_line_right = imageconversion(base_url() . "assets/images/certificate/header-side_line.jpg");
// $footer_line = imageconversion(base_url() . "assets/images/certificate/footer-line.jpg");

$site_logo = $pss_images['site_logo'];
$saqr_img = $pss_images['saqr_img'];
$user_icon = $pss_images['user_icon'];
$background_img = $pss_images['background_img'];
$shield_icon = $pss_images['shield_icon'];
$id_icon = $pss_images['id_icon'];
$shield_check = $pss_images['shield_check'];
$bag = $pss_images['bag'];
$seal_check = $pss_images['seal_check'];
$shield = $pss_images['shield'];
$camera = $pss_images['camera'];
$calendar_icon = $pss_images['calendar_icon'];
$goldside_line_right = $pss_images['goldside_line_right'];
$headerside_line_right = $pss_images['headerside_line_right'];
$footer_line = $pss_images['footer_line'];


$plumber_userid    	    = (isset($userdata['id']) && $userdata['id'] !='') ? $userdata['id'] : '';
$name      	            = (isset($userdata['name']) && $userdata['name'] !='') ? $userdata['name'] : '';
$surname                = isset($userdata['surname']) ? $userdata['surname'] : '';
$plumber_name           = trim($name . ' ' . $surname);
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
// $pss_images = [
//     'active' => base_url('assets/images/circular-star.svg'),
//     'developing' => base_url('assets/images/medal.svg'),
//     'good' => base_url('assets/images/silver-cup.svg'),
//     'advanced' => base_url('assets/images/golden-crown.svg'),
//     'distinguished' => base_url('assets/images/green-diamond.svg'),
// ];
$iconPath   = imageconversion(base_url()."assets/images/certificate/$level.jpg");


//qr code image
$qr_img    = imageconversion(FCPATH.$qr_image);

?>
<!DOCTYPE html>
<html>

<head>

    <style>
       @page {
            size: A4 portrait;
            margin: 0;
        }

        html,body {
            width: 210mm;
            height: 297mm;
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
        }

        .page {

            position: relative;
            width:210mm;
            height:297mm;
            margin:0;
            padding:0;
            overflow:hidden;
            background: url('<?php echo $background_img; ?>') no-repeat center center;
            background-size: 100% 100%;
        }

        /* ======================
            HEADER
        ====================== */

        .header-table {
            width: 100%;
            border-collapse: collapse;
            padding-top: 10px;
        }

        .logo-left {
            width: 60%;
            vertical-align: top;
            padding-left:15px;
        }

        .logo-left img {

            width: 230px;
        }

        .logo-right {
            width: 40%;
            text-align: right;
            vertical-align: top;
            padding-right: 15px;

        }

        .right-inner-table {

            /* margin-left:auto; */
            border-collapse: collapse;
        }

        .saqa-logo-cell {

            width: 90px;
            vertical-align: middle;
            padding-right: 40px;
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
            margin-top: 20px;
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
            margin:5px auto 0 auto;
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

        .gold-line-left img{
            width:120px;
            height:4px;
            vertical-align: middle;
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);        
            /* background:#d5a118; */
        }

        .gold-line-right img{
            width:120px;
            height:4px;
            vertical-align: middle;
            /* background:#d5a118; */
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
            margin-top: 20px;
            font-size: 18px;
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

        .gold-side-line-left img{
            height:3px;
            /* background:#d5a118; */
            width:100px;
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);
        }
        .gold-side-line-right img{
            height:3px;
            width:100px;
            /* background:#d5a118; */
        }
        .gold-line-right-1 img{
            width:100px;
            height:1px;
            vertical-align: middle;
            /* background:#d5a118; */
        }
        .standing-values{
            text-align: center;
        }
        .score {
            font-size: 32px;
            font-weight: bold;
            color: #071b58;
        }

        .score-label {
            font-family: DejaVu Sans, sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #071b58;
            margin-bottom:10px;
            /* margin-top: 10px; */
        }

        /* ======================
        DESCRIPTION
        ====================== */

        .description {
            margin: 35px auto 0;
            text-align: center;
            padding: 0 60px;
            color: #1c2b63;
            line-height: 14px;
            font-size: 12px;
            /* max-width: 600px; */
        }

        /* ======================
            QR SECTION
        ====================== */

        .qr-section{
            width:80%;
            margin:30px auto 0 auto;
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

            width:100px;
            height:100px;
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
            /* padding-right:15px; */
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

            /* padding-left:15px; */
            font-size:10px;
            line-height:14px;
            color:#071b58;
            font-weight:bold;
            font-family: DejaVu Sans, sans-serif;
            /* vertical-align: middle; */
        }

        /* ======================
            FOOTER
        ====================== */

        .footer-line {
            width: 560px;
            height: 2px;
            /* background: #d5a118; */
            margin: 10px auto 0;
        }
        .footer-line img{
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

        .date-box-left{
            width:49%;
            text-align:right;
            vertical-align:middle;
            padding-right:5px
        }

        .date-box-left table{
            margin-left:auto;
            border-collapse:collapse;
        }

        .date-box-right{
            width:49%;
            text-align:right;
            vertical-align:middle;
            padding-left:5px;
        }

        .date-box-right table{
            margin-left: 0px;
            border-collapse:collapse;
        }

        .date-divider-column{
            width:2%;
            text-align:center;
        }

        .date-divider{
            width:1px;
            height:40px;
            background:#d6d6d6;
            /* margin:0 auto; */
            margin: 0px auto;
        }

        .date-icon-cell{
            width:28px;
            vertical-align:middle;
            /* padding-right:10px; */
        }

        .date-icon-cell img{
            width:20px;
            display:block;
        }

        .date-text-cell{
            text-align:left;
        }

        .date-title{
            font-size:12px;
            font-weight:bold;
            color:#071b58;
            line-height:12px;
        }

        .date-value{
            font-size:12px;
            color:#333333;
            line-height:12px;
        }

        .footer-note {

            /* margin-top: 20px; */
            text-align: center;
            font-size: 10px;
            line-height: 12px;
            color: #1c2b63;
            width: 680px;
            margin:5px auto 0;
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
                                        SAQA PROFESSIONAL<br>
                                        BODY RECOGNITION<br>
                                        NUMBER:
                                    <br>
                                    <strong>
                                        PIRB831
                                    </strong>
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

            <table class="title-divider-table" cellpadding="0" cellspacing="0">
                <tr>

                    <td class="divider-line-cell">

                        <div class="gold-line-left"><img src="<?php echo $headerside_line_right; ?>"></div>

                    </td>

                    <td class="divider-icon-cell">

                        <img src="<?php echo $shield_icon; ?>">

                    </td>

                    <td class="divider-line-cell">

                        <div class="gold-line-right"><img src="<?php echo $headerside_line_right; ?>"></div>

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

                                            // $limited_specialisations = array_slice($specialisation_names, 0, 4);

                                            echo implode(', ', $specialisation_names);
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

                    <td width="32%" valign="middle" align="left">
                        <div class="gold-side-line-left"><img src="<?php echo $goldside_line_right; ?>"></div>
                    </td>

                    <td width="36%" align="center" valign="middle">

                        <div class="level-image">
                            <img src="<?php echo $iconPath; ?>">
                        </div>                  

                    </td>

                    <td width="32%" valign="middle" align="right">
                        <div class="gold-side-line-right"><img src="<?php echo $goldside_line_right; ?>"></div>
                    </td>

                </tr>

            </table>
        </div>
        <div class="standing-values">           

            <div class="score-label">
                <?php echo $pssLevel; ?>
            </div>
            <div class="gold-line-right-1"><img src="<?php echo $goldside_line_right; ?>"></div>

            <div class="score">
                <?php echo $pssScore; ?>%
            </div>
            <div class="gold-line-right-1"><img src="<?php echo $goldside_line_right; ?>"></div>

        </div>

        <!-- DESCRIPTION -->

        <div class="description">

           <strong>Your Professional Standing provides an overall view of how you are working as a professional,<br> based on quality, consistency and ongoing development, and reflects your standing at the time <br>of issue, which may be updated periodically as your professional activity changes over time.
            </strong>

        </div>

        <!-- QR -->       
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
                                    Scan to view the <br>
                                    validity of this<br>
                                    Certificate

                                </td>

                            </tr>

                        </table>

                    </td>

                </tr>

            </table>

        </div>

        <!-- FOOTER -->

        <div class="footer-line"><img src="<?php echo $footer_line; ?>"></div>      

        <table class="date-table" border="0" cellpadding="0" cellspacing="0">

            <tr>

                <!-- ISSUED DATE -->

                <td class="date-box-left">

                    <table border="0" cellpadding="0" cellspacing="0" align="right">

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

                <td class="date-box-right">

                    <table border="0" cellpadding="0" cellspacing="0" align="left">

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
           <strong>© Plumbing Industry Registration Board (PIRB).</strong> This certificate remains the property of PIRB. Unauthorised copying, alteration,<br> reproduction or use of this certificate, including any misrepresentation of professional standing, is strictly prohibited.

        </div>

    </div>

</body>

</html>