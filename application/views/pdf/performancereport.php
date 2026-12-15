<?php
    // echo "<pre>";print_r($pss_achivements);exit();
    if (!function_exists('imageconversion')) {

        function imageconversion($path){
            if(empty($path)) {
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
                imagejpeg($image, null, 90); // quality 0–100
                $data = ob_get_clean();

                return 'data:image/jpeg;base64,' . base64_encode($data);
            }
            $data = file_get_contents($path);
            return 'data:image/' . $type . ';base64,' . base64_encode($data);
        }
    }
    
    $site_logo    = imageconversion(base_url()."assets/images/authenticationlogo.png");
    // $profile_img  = imageconversion(base_url()."assets/images/profile-image.png");
    $ikee_img    = imageconversion(base_url()."assets/images/ikee.png");
    $saqr_img    = imageconversion(base_url()."assets/images/saqr.png");
    $disclaimer = imageconversion(base_url()."assets/images/disclaimer.jpg");
    // $plumberbadge = imageconversion(base_url()."assets/images/professional-badge.png");
    $plumberbadge = imageconversion(base_url()."assets/images/professional-badge-new.png");
    // $defaulticon = imageconversion(base_url()."assets/images/cpd.png");
    $achribbon     = imageconversion(base_url()."assets/images/achivements/achived.png");
    $availableribbon     = imageconversion(base_url()."assets/images/achivements/available.jpg");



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
    // Plumber Image
    $plumber_image          = isset($userdata['file2']) ? $userdata['file2'] : '-';
    $filepath               = base_url().'assets/uploads/plumber/'.$plumber_userid.'/';
    $profileimg             = base_url().'assets/images/profile.jpg';

    if($plumber_image!=''){

            $explodefile2   = explode('.', $plumber_image);
            $extfile2       = array_pop($explodefile2);
            $photoidimg     = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$plumber_image;
            $photoidurl     = $filepath.$plumber_image;

    }else{

        $photoidimg     = $profileimg;
        $photoidurl     = 'javascript:void(0);';
    }
    //qr code image
    $qr_img    = imageconversion(base_url().$qr_image);

    //badge
    $badge_qr_img  = imageconversion(base_url().$badge_qr);


     //address
    if(isset($settings['physical'])){

		$address1 					= explode('@-@', $settings['physical']);

		$physical_id 				= (isset($address1[0])) ?  $address1[0] : '';

		$physicaladdress    		= (isset($address1[1])) ?  $address1[1] : '';

		$physicaladdress1    		= (isset($address1[2])) ?  $address1[2] : '';

		$physicaladdress2    		= (isset($address1[3])) ?  $address1[3] : '';

		$physicaladdress3    		= (isset($address1[4])) ?  $address1[4] : '';

		$physicaladdress4    		= (isset($address1[5])) ?  $address1[5] : '';


	}

	if(isset($settings['postal'])){

		$address2 					= explode('@-@', $settings['postal']);

		$postal_id 					= (isset($address2[0])) ?  $address2[0] : '';

		$postaladdress    			= (isset($address2[1])) ?  $address2[1] : '';

		$postaladdress1   			= (isset($address2[2])) ?  $address2[2] : '';

		$postaladdress2   			= (isset($address2[3])) ?  $address2[3] : '';

		$postaladdress3  			= (isset($address2[4])) ?  $address2[4] : '';

		$postaladdress4    			= (isset($address2[5])) ?  $address2[5] : '';

		$postaladdress5   			= (isset($address2[6])) ?  $address2[6] : '';

	}
    //audit history
    $inprogress         = isset($audits['inprogress']) ? $audits['inprogress']['count'] : 0;
    $refixincomplete 	= $history['refixincomplete'];


    //score and level
    $aps_score          = $overall['audit_scores'] ?? 0;
    $aps_level          = '';

    $cls_score          = $overall['cls_score'] ?? 0;


    $pssScore           = $overall['overallScore'] ?? 0;
    $pssLevel           = $overall['psslevel'] ?? 'active';
    $highlight_level    = ($pssLevel) ? $pssLevel : '';

    
    $fpsScore           = $overall['field_performance_score'] ?? 0;
    $fpsLevel           = $overall['fps_level'] ?? 'Poor';

    $cpdScore           = $overall['cpd_score'] ?? 0;
    $cpdLevel           = $overall['cpd_level'] ?? 'Inactive';


    $bonusScore         = $overall['bonus_score'] ?? 0;

    $pssContribution    = $fpsScore * $overall['fps_factor'];
    $cpdContribution    = $cpdScore * $overall['cpd_factor'];
    $bonusContribution  = $bonusScore * $overall['bonus_factor'];
    $aps_contribution   = $aps_score * $overall['aps_factor'];
    $cls_contribution   = $cls_score * $overall['cls_factor'];

    $totalFPSCon           = $aps_contribution + $cls_contribution;


    $totalPss           = $pssContribution + $cpdContribution + $bonusContribution;


    $pssScore = $pssScore ?? 0;
    // $pssScore = 30;

    $pss_colors = $this->config->item('pss_colors');
    $dashArray = 282.78; 

    $psscurrentLevel = null;
    $pssnextLevel    = null; 

    $stars = 1;

    foreach ($pss_levels as $k => $row) {

        $currentPoint = $row['point'];
        $nextPoint    = $pss_levels[$k + 1]['point'] ?? 100;

        // $dashOffset = 0;

        if ($pssScore >= $nextPoint) {
            $dashOffset = 0;
        } elseif ($pssScore <= $currentPoint) {
            $dashOffset = $dashArray;

        }else{
            $range      = $nextPoint - $currentPoint;
            $earned     = $pssScore - $currentPoint;
            $percentage = $earned / $range;
            $dashOffset = $dashArray - ($percentage * $dashArray);           
        }

        if($pssScore >= $pss_levels[$k]['point']) {
            $psscurrentLevel = $pss_levels[$k];
            $pssnextLevel    = $pss_levels[$k + 1] ?? null;

            $stars = $k + 1;
        }

       
        $pss_levels[$k]['dash_offset'] = $dashOffset;

    }

    if($psscurrentLevel && $pssnextLevel) {

        $currentpssPoint = $psscurrentLevel['point'];
        $nextpssPoint    = $pssnextLevel['point'];

        $nextTierrange = ($nextpssPoint !== null) ? max(0, $nextpssPoint - $pssScore) : 0;
       
    }else{
        $nextTierrange = 0;
        
    }


    /** FPS */
    $fps_colors = $this->config->item('fps_colors');

    $fpslevels = [];

    foreach ($fps_levels as $row) {
        $fpslevels[] = [
            "name"  =>  $row['level_name'],
            "value" => $row['level_value'],
            "color" => $fps_colors[$row['level_name']] ?? "#CCCCCC"
        ];
    }
  
    $maxValue  = 100;


    /** cpd */
    $cpd_colors = $this->config->item('cpd_colors');

    $cpdlevels = [];
    $previousEnd = 0;

    foreach ($cpd_rewards as $lvl) {

        $reward = $lvl["reward_level"];

        $cpdlevels[] = [
            "reward_level" => $lvl["reward_level"],
            "start"        => $previousEnd,
            "end"          => $lvl["points"],   
            "color"        => isset($cpd_colors[$reward]) ? $cpd_colors[$reward] : "#f3f3f3" 
        ];

        $previousEnd = $lvl["points"]; 
    }

    $maxcpdPoints = end($cpdlevels)["end"];

    $categoryCounts = [];

    foreach ($pss_achivements as $item) {
        $categoryCounts[$item['category']] = ($categoryCounts[$item['category']] ?? 0) + 1;
    }

    usort($pss_achivements, function ($a, $b) {
        $order = [1, 2, 4, 3]; // category order
        return array_search($a['category_id'], $order) <=> array_search($b['category_id'], $order);
    });


   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <style>

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .w-fit {
            width: 130px;
        }

        .w-full {
            width: 100%;
        }

        .mx-auto {
            margin: 0 auto;
        }

        .ms-auto {
            margin-left: auto;
        }

        table {
            border-collapse: collapse;
        }

        .header-logo {
            width: 80px;
        }

        h1.title {
            font-size: 24px;
            /* color: #9ec1ff; */
            color: #004C99;
            margin: 0;
        }
        
        h2.title {
            font-size: 21px;
        }

        .colored {
            /* color: #9ec1ff; */
            color: #004C99;

        }

        .font-bold {
            font-weight: bold;
        }

        .my-20 {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .my-10 {
            margin-top: 10px;
            margin-bottom: 10px;
        }
        
        .my-2 {
            margin: 2px 0;
        }

        .my-1 {
            margin: 1px 0;
            line-height: 1;
        }

        .my-5 {
            margin: 5px 0;
        }

        a {
            color: #85afbd;
        }

        .profile-data {
            font-size: 14px;
        }

        /* .profile-image {
            height: 80px;
            border: 3px solid #ffffff;
            width: 120px;
            object-fit: contain;
        } */

        .profile-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            /* border-radius: 50%; */
            border: 3px solid #ffffff;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .certify-text {
            font-size: 11px;
        }

        .score-table .status-value {
            font-size: 21px;
            font-weight: bold;
            margin: 0;
            /* color: #9ec1ff; */
            color: #004C99;
            
        }

        .dashed-list {
            margin: 10px 0;
            padding-left: 40px;
            list-style: none;
            list-style-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path d='M3 12L21 12' stroke='black' stroke-width='2' stroke-linecap='round'/></svg>");
        }

        .dashed-list li {
            margin: 2px 0;
            font-size: 8px;
        }

        .dashed-list li {
            position: relative;
        }

        ul.dashed-list li::before {
            content: "–";
            position: absolute;
            left: -15px;
            top: 0;
            font-weight: bold;
        }
        
        .my-0 {
            margin: 0;
        }

        .score-table p {
            font-size: 9px;
            line-height: 1.1;
        }

        .score-table .status-badge {
            font-size: 14px;
        }

        .address-details {
            font-size: 9px;
            font-weight: lighter;
            margin-left: auto;
        }

        .address-details img {
            width: 50px;
            object-fit: contain;
        }

        .address-details strong {
            font-weight: bold;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .mt-0 {
            margin-top: 0;
        }

        .row {
            display: flex;
        }

        .align-items-center {
            align-items: center !important;
        }

        .col-md-2 {
            flex: 0 0 auto;
            width: 16.66666667%;
        }

        .col-2 {
            flex: 0 0 auto !important;
            width: 16.66666667% !important;
        }

        .col-md-10 {
            flex: 0 0 auto;
            width: 83.33333333%;
        }
        .col-10 {
            flex: 0 0 auto !important;
            width: 83.33333333% !important;
        }

        .overflow-hidden {
            overflow: hidden;
        }

        .text-center {
            text-align: center !important;
        }

        .p-point {
            font-size: 27px;
            font-weight: bold;
            color: #dd8102;
            text-wrap: nowrap;
        }

        .circular-progress {
            width: 100%;
            position: relative;
        }

        .circular-progress .title-wrapper {
            display: flex;
            width: 100%;
        }

        .circular-progress span.reward_type {
            /* width: 20%; */
            font-size: 10px;
            font-weight: 600;
            text-align: center;
            line-height: 1.8;
            display: block;
            /* margin-bottom: 5px; */
        }

        .circular-progress .progress-wrapper {
            display: flex;
        }

        .circular-progress .progress-wrapper .svg_content {
            width: 20%;
            text-align: center;
        }

        .circular-progress .progress-wrapper .svg_content .svg_inn {
            width: 80%;
            margin: auto;
            position: relative;
        }

        .circular-progress .progress-wrapper .svg_content .svg_inn svg {
            z-index: 4;
            width: 100%;
            background: #000;
            gap: 0 !important;
            overflow: visible;
            position: relative;
        }

        .circular-progress .p_h_Progress {
            top: 50%;
            width: 112%;
            position: absolute;
            transform: translateY(-50%);
            margin-left: -29px;
        }

        .hbar_content {
            width: 96%;
            margin: auto;
            position: relative;
        }

        .hmeter {
            width: 100%;
            height: 6px;
            position: relative;
            background: #d4d4d4;
            top: -55px;
        }

        .hmeter > span {
            display: block;
            width: 100%;
            height: 6px;
            background-color: #00aded;
            position: relative;
            overflow: hidden;
        }

        /* .hmeter.progress_h_bar span {
            background: #dd8102;
        } */

        .pss-table th {
            padding: 8px;
        }

        .pss-table td {
            padding: 8px;
        }

        .pss-label-top {
            font-size: 11px;
            text-align: center;
            line-height: 1.7;
        }

        .pss-segment {
            height: 14px;
            /* border-radius: 10px; */
            position: relative;
            background: #eee;
            overflow: hidden;
            text-align: center;
            border:none !important;
        }

        .pss-segment-fill {
            height: 14px;
            background: #000;
            border:none !important;
        }

        .pss-percentage {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: -10px;
            color: #ffb000;
        }

        .pss-percentage-text {
            font-size: 18px;
            color: #bfc4be;
            font-weight: 600;
            text-align: center;
        }
        .pss-label-bottom {
            font-size: 8px;
          
        }

        .procress-card {
            display: inline-block;
            background: #a6caec;
            color: #000;
            font-size: 11px;
            font-weight: bold;
            padding: 20px;
            margin-right: 40px;
            width: 250px;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .text-white {
            color: #fff;
        }

        .w-30 {
            width: 30%;
        }

        .statements-table th {
            padding: 5px;
        }
        
        .statements-table td {
            padding: 5px;
        }
        
        .statements-table th.comments {
            width: 40%;
        }

        .statements-table th.points {
            width: 10%;
        }

        .rotate {
            width: 30px;
            vertical-align: bottom;
            padding: 0;
        }


        .rotate {
            -moz-transform: rotate(-90.0deg);
            -o-transform: rotate(-90.0deg);
            -webkit-transform: rotate(-90.0deg) translateX(-5px);
            filter: progid: DXImageTransform.Microsoft.BasicImage(rotation=0.083);
            -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)";
            transform: rotate(-90.0deg) translateX(-5px);
        }

        .bonus-percent {
            font-size: 40px;
            padding: 10px 20px;
            text-align: center;
            font-weight: 700;
            /* width: 80px; */
        }

        .procress-card.color-green {
            background: #92d050;
        }

        .highlights ul {
            list-style-position: inside;
        }

        .mt-5 {
            margin-top: 1.5rem;
        }

        .mt-2 {
            margin-top: .5rem !important;
        }
        .d-flex {
            display: flex !important;
        }
       .mb-4 {
            margin-bottom: 1.5rem !important;
        }

        .align-items-center {
            align-items: center !important;
        }
        .row {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 0;
            display: flex;
            flex-wrap: wrap;
            margin-top: calc(var(--bs-gutter-y) * -1);
            margin-right: calc(var(--bs-gutter-x) * -.5);
            margin-left: calc(var(--bs-gutter-x) * -.5);
        }

        .justify-content-between {
            justify-content: space-between !important;
        }

        /** cpd */
        .level-bar {
            height: 22px;
            border-radius: 20px;
            margin: 5px 0;
            position: relative;
            background-color: #f3f3f3;
            border: 2px solid transparent;
            overflow: hidden;
        }

        .level-fill {
            height: 100%;
            border-radius: 20px;
            width: 0;
        }

        .level-label{
            font-weight:bold;
        }

        /* .level-inactive { border:1px solid #DE0000; }
        .level-limited { border:1px solid #FFFF00; }
        .level-active { border:1px solid #FFAE00; }
        .level-leader { border:1px solid #9BDE00; }
        .level-mastery { border:1px solid #00AB26; } */

        table.score-table h3 {
            font-size: 10px;
            line-height: 1.1;
        }

        td.left-table {
            font-size: 11px;
        }

        td.left-footer {
            font-size: 9px;
        }

        .text-start {
            text-align: left;
        }

        .text-base {
            font-size: 11px;
        }

        .text-thin {
            font-size: 7px;
        }

        .text-light {
            font-size: 9px;
        }

        table.overview-table {
            width: 100%;
        }

        table.overview-table td {
            font-size: 11px;
        }

        /* .svg_holder {
            padding: 0 10px;
            position: relative;
            z-index: 9999999;
        } */
        
        /* .svg_holder .svg_inn {
            position: relative;
            z-index: 9999999;
        }
        
        .svg_holder .svg_inn .svg-back {
            background: #fff;
            position: relative;
            z-index: 9999999;
            border-radius: 200%;

        }

        .svg_holder .svg_inn img.svg-inn {
            position: absolute;
            left: 50%;
            top: 10%;
            width: 70px;
            transform: translate(-50%, -60%);
            z-index: 99999999999999;
            border-radius: 200%;
        } */

        .svg_holder {
            padding: 0 5px;
            position: relative;
        }

        .svg_holder .svg_inn {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .svg_holder .svg_inn .svg-back {
            position: absolute;
            left: 0;
            top: 0;
            width: 0px;
            height: 0px;
            z-index: 1;
        }

        /* Position the PNG icon centrally over the ring gap */
        .svg_holder .svg_inn .svg-icon-overlay {
            position: absolute;
            left: 6px;  /* (100px wrapper - 74px icon) / 2 */
            top: 5px;   /* (100px wrapper - 74px icon) / 2 */
            width: 80px;
            height: 80px;
            z-index: 999;
            border-radius: 50%; /* standard fallback fallback circle crop */
        }
  

         .svg_holder .svg_inn.active .svg-icon-overlay {
            position: absolute;        
            width: 100px;
            height: 100px;
            z-index: 999;
            border-radius: 50%; /* standard fallback fallback circle crop */
        }
        .svg_holder .svg_inn.active .svg-icon-score{
            position: absolute;
            top: 45%;
            left: 60%;
            transform: translate(-48%, -50%);
            font-size: 25px;
            font-weight: 700;
            color: #fff;
            z-index:9999;
        }

        h3.sub-title {
            font-size: 12px;
        }

        .sub-title2 {
            font-size: 12px;
        }

        .qr-con{
            background-color:#1B294B;
            width: 120px;
            text-align: center;
            padding: 5px 0px;
            border-radius: 10px;
            /* margin-left: 1.2rem; */
        }

        .qr-image{
            width:100px;
            height:100px;
            margin-top: 15px;
            /* margin-left:5px; */
        }
        .qr-txt{
            font-size: 12px;
            font-weight: bold;
            color: #fff;
            margin: 2px;
        }

        .badge .qr-con{
            background-color:#1B294B;
            width: 70px;
            text-align: center;
            padding: 5px 3px 3px;
            border-radius: 5px;
            margin-left: 105px;
            margin-top: -8px;
            /* margin-left: 1.2rem; */
        }
        
        .badge .qr-image{
            width: 70px;
            height: 70px;
            margin-top: 2px;
            margin-left: 0px;
            border-radius: 4px;
        }
        .badge .qr-txt{
            font-size: 6px;
            font-weight: bold;
            color: #fff;
            margin: 2px 0 0;
        }

        .date-table strong.label {
            /* color: #9ec1ff; */
            color: #004C99;
            margin-right: 5px;
        }

        .plumber-badge {
            /* height: 300px; */
            position: relative;
        }

        .plumber-badge img {
            margin-top: 25px;
            left: 30%;
            /* position: absolute; */
        }

        .star-colored {
            /* color: #ffff00; */
            color: #efef12;
            font-size: 20px;
            font-weight: bold;
        }
        
        .star-empty {
            color: #babfc7;
            font-size: 20px;
        }

        span.designation {
            font-size: 10px;
            font-weight: 800;
        }

       .fps-segments td:nth-child(2) .pss-segment {
            border-radius: 10px 0 0 10px;
        }
        .fps-segments td:last-child .pss-segment {
            border-radius: 0 10px 10px 0;
        }

    </style>

</head>
<body>
    
    <div class="page">

        <div class="header">

            <table>
                <tr>
                    <td class="text-center">
                        <img class="header-logo" src="<?= $site_logo; ?>" alt="plumber-logo">
                    </td>
                    <td style="vertical-align: top;">
                        <h1 class="title text-center">Professional Status Certificate</h1>
                        <table class="date-table" width="100%" cellpadding="3" cellspacing="0">
                            <tr>
                                <td align="center" style="font-size:14px;">
                                    <strong class="label">Issued Date</strong>
                                    <?= isset($issued_date) ? $issued_date : '-'; ?>
                                </td>

                                <td align="center" style="font-size:14px;">
                                    <strong class="label">Reissue Date</strong>
                                    <?= isset($reissued_date) ? $reissued_date : '-'; ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="left-table" style="vertical-align: top;">
                        <div class="my-10 w-fit mx-auto" style="display: none;">
                            <p class="colored font-bold my-1">Enquiries</p>
                            <p class="my-1"><?php echo isset($settings['work_phone']) ? $settings['work_phone'] : '0861 747 275'; ?></p>
                            <a href="info@pirb.coza"><?php echo isset($settings['email']) ? $settings['email'] : 'info@pirb.co.za';?></a>
                        </div>

                        <div class="my-10 w-fit mx-auto">
                            <img class="profile-image" src="<?php echo !empty(imageconversion($photoidimg)) ? imageconversion($photoidimg) : imageconversion($profileimg); ?>" alt="profile-image">
                        </div>

                        <div class="w-fit mx-auto">
                            <p class="colored font-bold my-1">PIRB NO.:</p>
                            <p class="my-1"><?= isset($reg_no) ? $reg_no : '-'; ?></p>
                        </div>
                        <div class="w-fit mx-auto">
                            <p class="colored font-bold my-1">Name:</p>
                            <p class="my-1"><?= isset($plumber_name) ? $plumber_name : '-'; ?></p>
                        </div>
                        <div class="w-fit mx-auto">
                            <p class="colored font-bold my-1">Desingation:</p>
                            <p class="my-1"><?= isset($plumber_designation) ? $plumber_designation : '-'; ?></p>
                        </div>
                         <div class="w-fit mx-auto">
                            <p class="colored font-bold my-1">Status:</p>
                            <p class="my-1"><?= isset($plumber_status) ? $plumber_status : '-'; ?></p>
                        </div>
                         <div class="w-fit mx-auto">
                            <p class="colored font-bold my-1">Renewal Due:</p>
                            <p class="my-1"><?= isset($renewal_date) ? $renewal_date : '-'; ?></p>
                        </div>
                         <div class="w-fit mx-auto">
                            <p class="colored font-bold my-1">Employer: </p>
                            <p class="my-1"><?= isset($plumber_company) ? $plumber_company : '-'; ?></p>
                        </div>                  

                    </td>
                    <td style="vertical-align: top; border-left: 2px solid #156082; padding-left: 20px;">
                        <table class="badge profile-table w-full" style="margin-top: -10px;">
                            <tr>
                                <td>
                                    <table width="100%" cellpadding="0" cellspacing="0" align="center" style="position:relative">

                                        <!-- Badge Image -->
                                        <tr>
                                            <td align="center" class="plumber-badge">
                                                <img src="<?php echo $plumberbadge; ?>" width="270px">

                                                <div style="position:absolute; left: 33%; top: 2%; font-size:10px; font-weight:bold;">

                                                    <!-- Designation -->
                                                    <span class="designation"><?= ucwords($plumber_designation ?? 'Licensed Plumber'); ?></span><br>

                                                    <!-- Reg No -->
                                                    <span style="font-weight: 800; font-size: 10px;">
                                                        Reg No: <strong class="font-size: 14px;"><?= $reg_no ?? '1234/00'; ?></strong>
                                                    </span><br>

                                                    <span style="font-weight: 800; transform: translateX(20px); font-size: 8px;">
                                                        Professional Standing Status
                                                    </span>
                                                    <br>

                                                    <span style="transform: translate(30px, -10px);">
                                                        <?php
                                                            $pss = $pss_score ?? 0;                                                           

                                                            for ($i = 1; $i <= 5; $i++) {
                                                                echo $i <= $stars ? '<span class="star-colored">★</span>' : '<span class="star-empty">☆</span>';
                                                            }
                                                        ?>
                                                    </span>

                                                    <div class="qr-con" >
                                                        <img class="qr-image" src="<?= $badge_qr_img; ?>" alt="performance-qr">
                                                        <p class="qr-txt" style="font-size: 6px;">SCAN ME TO <br>VERIFY</p>
                                                    </div>

                                                </div>

                                            </td>
                                        </tr>

                                    </table>

                                   
                                </td>
                                
                            </tr>
                        </table>

                        <p class="certify-text text-center" style="line-height: 1.1; margin-top: -10px;">
                            This certificate confirms the Registered plumber's current Professional Standing
                            Status with PIRB, based on compliance, field performance, and professional
                            development over the defined reporting period.
                        </p>
                    </td>
                </tr>

                <tr>
                    <td class="text-center" style="vertical-align: bottom;">
                        <div class="qr-con">
                            <img class="qr-image" src="<?= $qr_img; ?>" alt="performance-qr">
                            <p class="qr-txt">SCAN ME TO <br>VERIFY</p>
                        </div>
                    </td>
                    <td style="border-left: 2px solid #156082; padding-left: 20px;">
                        <table class="score-table" border="1">
                            <tr>
                                <td style="padding: 0 10px;">
                                    <h3 class="my-0">
                                        <strong>Professional Standing Status (PSS)</strong>
                                    </h3>
                                    <p class="my-5 mt-0">
                                        Professional Standing Status (PPS) represents your
                                        combined professional performance and development
                                        within the PIRB system. It brings together your field
                                        performance (FPS) and your commitment to continuous
                                        learning (PCS) into one overall score. This score is
                                        weighted across both components, as it reflects your
                                        overall compliance, workmanship quality, and professional
                                        engagement.
                                    </p>
                                </td>
                                <td style="width: 22%;">
                                    <div class="colored text-center">
                                        <p class="status-value"><?php echo $pssScore; ?>/100</p>
                                        <p class="my-5 status-badge"><strong>Status: <?php echo $pssLevel; ?></strong></p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 10px;">
                                    <h3 class="my-0">
                                        <strong>Field Performance Score (FPS)</strong>
                                    </h3>
                                    <p class="my-5 mt-0">
                                        The Score reflects your on-site performance across all
                                        COCS completed within the defined reporting period. It
                                        combines audit userdatas, workmanship quality, refix
                                        behaviour, and compliance accuracy into one overall field-
                                        performance rating.
                                    </p>
                                </td>
                                <td style="width: 22%;">
                                    <div class="colored text-center">
                                        <p class="status-value"><?php echo $fpsScore ?>/100</p>
                                        <p class="my-5 status-badge"><strong>Status: <?php echo $fpsLevel; ?></strong></p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 10px;">
                                    <h3 class="my-0">
                                        <strong>CPD Score (CPD)</strong>
                                    </h3>
                                    <p class="my-5 mt-0">
                                        CPD Score (CPD) reflects the level of professional growth
                                        and engagement within the industry. It considers your
                                        participation in CPD activities, training programmes, and
                                        your overall commitment to continuous learning and
                                        development. The score is based on a <?php echo $rollingavg; ?>-month rolling
                                        average.
                                    </p>
                                </td>
                                <td style="width: 10%;">
                                    <div class="colored text-center">
                                        <p class="status-value"><?php echo $cpdScore; ?>/<?php echo $maxcpdPoints; ?></p>
                                        <p class="my-5 status-badge"><strong>Status: <?php echo $cpdLevel; ?></strong></p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 10px;">
                                    <h3 class="my-0">
                                        <strong>Professional Bonus</strong>
                                    </h3>
                                    <p class="my-5 mt-0">
                                        A Professional Bonus may be applied to recognise noteworthy
                                        professional conduct or positive trends observed during the
                                        reporting period
                                    </p>
                                </td>
                                <td style="width: 10%;">
                                    <div class="colored text-center">
                                        <p class="status-value">+<?php echo $bonusScore; ?>%</p>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td style="border-left: 2px solid #156082; padding-left: 20px;">
                        <ul class="dashed-list">
                            <li>
                                To verify the authenticity of this Certificate, scan the barcode or contact the PIRB directly.
                            </li>
                            <li>
                                A comprehensive breakdown of all scores, activities, and audit userdatas is provided in the
                                detailed Professional Performance Report.
                            </li>
                            <li>
                                This certificate and associated report is issued based on the plumber's standing at the time of
                                assessment. PIRB may suspend, amend, or revoke this certificate at any time in the event of
                                non-compliance or changes in status.
                            </li>
                            <li>
                                This Certificate is issue free of Charge by the PIRB.
                            </li>
                        </ul>
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: lighter;" class="left-footer">
                        <div class="my-5 w-fit ms-auto" style="margin-bottom: 10px;">
                            <p class="my-5"><strong>Tel:</strong> <?php echo isset($settings['work_phone']) ? $settings['work_phone'] : '0861 747 275'; ?></p>
                            <p class="my-5"><strong>Email:</strong><a href="info@pirb.co.za"> <?php echo isset($settings['email']) ? $settings['email'] : 'info@pirb.co.za';?></a></p>
                        </div>
                        <div class="w-fit">
                            <p class="my-5"><strong>Physical Address</strong></p>
                            <p class="my-5"><?php echo $physicaladdress; ?></p>
                            <p class="my-5"><?php echo $physicaladdress1; ?></p>
                        </div>
                    </td>
                    <td style="vertical-align: top; border-left: 2px solid #156082; padding-left: 20px;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 10px;">
                                    <div class="">
                                        <p class="my-5 text-light"><strong>Postal Address</strong></p>
                                        <p class="my-5 text-light"><?php echo $postaladdress; ?></p>
                                        <p class="my-5 text-light"><?php echo $postaladdress1; ?></p>
                                    </div>
                                </td>
                                <td style="width: 10px">
                                    <div class="address-details">
                                        <div class="my-5">
                                            <strong><?php echo $settings['company_name'] ?? 'PIRB (Plumbing Industry Registration Board)'; ?></strong><br>
                                            <strong>Reg. No. <?php echo $settings['reg_no'] ?? '-'; ?></strong>
                                        </div>

                                        <div class="" style="width: 60%; float: left;">
                                            <p class="mt-0">
                                                SAQA Professional Body Recognition Number: <br> PIRB831
                                            </p>
                                            <p class="mt-0">
                                                NPO Registration <br> Number: 256-359 NPO
                                            </p>
                                        </div>
                                        <div class="" style="width: 40%; float: right;">
                                            <img style="height: 30px;" src="<?= $saqr_img; ?>" alt="saqr_img"> 
                                            <br>
                                            <img style="width: 30px;" src="<?= $ikee_img; ?>" alt="ikee_img">

                                            <!-- <img src="./images/saqr.png" alt="saqr">
                                            <img style="width: 50px;" src="./images/ikee.png" alt="ikee"> -->
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </div>

    </div>

    <div class="mb-20">

        <div class="mt-5">
            <h2 class="title colored mb-0 text-start mt-5">Professional Status Report - <?= isset($issued_date) ? $issued_date : '-'; ?></h2>
            <p class="my-5 text-base">
                About This Report: This monthly PIRB Plumber Insights Reports gives you a overview of your registration status, CPD progress, and compliance performance. It’s designed to help you stay informed, measure your progress, and manage your professional growth
                <br>
                For a full understanding of the report visit <a href="www.pirb.coza/statuscertificaite_report">www.pirb.coza/statuscertificaite_report</a>
            </p>
        </div>

        <div class="mb-20 mt-5">
            <table class="overview-table">
                <tr>
                    <td style="width: 40%;"><strong>Personal & Registration Overview</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 40%;"><strong>PIRB No.: </strong> <?php echo $reg_no; ?></td>
                    <td><strong>Name:</strong> <?php echo $plumber_name; ?></td>
                </tr>
                <tr>
                    <td style="width: 40%;"><strong>Designation: </strong> <?php echo $plumber_designation; ?></td>
                    <td><strong>Renewal Due:</strong> <?php echo $renewal_date; ?></td>
                </tr>
                <tr>
                    <td style="width: 40%;"><strong>Status: </strong> <?php echo $plumber_status; ?></td>
                    <td><strong>Employer: </strong><?php echo $plumber_company; ?></td>
                </tr>
                <tr>
                    <td colspan="2"><strong>#Peer Ranking:</strong> National = <?php echo $national_performance; ?> Regional = <?php echo $region_performance; ?></td>
                </tr>
            </table>
        </div>

        <div class="mb-20">
            <h3 class="sub-title mb-0 mt-0 text-base">General Overview</h3>
            <p class="mt-0 text-base">
                <?php echo $overview_template; ?>
                <!-- You maintained a strong audit pass rate of 95%, ranking in the top 10% nationally. Your CPD activity increased this month, moving you closer to Silver status. One outstanding rectification remains open for over 30 days — addressing it promptly will help maintain your compliance streak. Overall, your performance shows steady growth and continued professionalism. -->
            </p>
        </div>

        <div class="mb-20">
            <h4 class="sub-title2 mt-0">Professional Standing Status (PSS)</h3>

            <table class="pss-status circular-progress" border="0" cellspacing="0" cellpadding="0" width="100%">
                <tr>
                    <!-- <td class="points" style="text-align: center; width: 5%; vertical-align: middle;">
                        <span class="p-point" style="color:<?php //echo $pss_colors[strtolower($pssLevel)]; ?>"><?php //echo  $pssScore ?>%</span>
                    </td> -->

                    <td >
                        <table class="pss-status-progress" width="100%">
                            <tr style="position: relative;">
                                <?php foreach ($pss_levels as $row): ?>

                                    <?php
                                        $level      = strtolower($row['level']);
                                        $is_highlighted_level = ($level == strtolower($highlight_level));
                                        $current_level_class = ($is_highlighted_level) ? ' active' : '';
                                        $iconPath   = FCPATH."assets/images/certificate/$level.jpg";
                                        $iconBase64 = base64_encode(file_get_contents($iconPath));
                                        $dashOffset = number_format($row['dash_offset'], 2);

                                        if($pssScore >= $row['point']){
                                            $stroke = $pss_colors[strtolower($pssLevel)];
                                        }else{
                                            $stroke = "#d4d4d4";
                                        }

                                        $barWidth = 0;
                                        $width = max(0, min($pssScore, 100));
                                        if($width == 100){
                                            $barWidth = 100;
                                        }else{
                                            $barWidth = $width + 20;
                                        }       


                                        
                                    ?>

                            <td class="svg_holder" style="position: relative; width: 100px; height: 100px; text-align: center;">                   
                                
                                <div class="svg_inn<?= $current_level_class;?>" style="position: relative; width: 100px; height: 100px; margin: 0 auto;">
                                    <?php 
                                        $svgCode = <<<SVG
                                        <svg class="cpd_blue" preserveAspectRatio="none" viewBox="0 0 100 100" width="100" height="100" xmlns="http://www.w3.org/2000/svg">
                                            <circle r="45" cx="50" cy="50" stroke="#d4d4d4" stroke-width="8" fill="none"/>
                                            
                                            <path class="meter" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke="$stroke"
                                            stroke-width="8" fill="none" stroke-linecap="round" stroke-dasharray="282.78"
                                            stroke-dashoffset="$dashOffset"></path>
                                        </svg>
                                        SVG;

                                        $svgBase64 = base64_encode($svgCode);
                                    ?>

                                    <!-- <img class="svg-back" src="data:image/svg+xml;base64,<?//= $svgBase64; ?>" width="100" height="100" style="position: absolute; left: 0; top: 0; z-index: 1;" /> -->
                                    <?php if($is_highlighted_level) : ?>
                                        <span class="svg-icon-score" style="text-shadow: 0px 0px 2px <?= $pss_colors[strtolower($pssLevel)] ?>;">
                                            <?php echo $pssScore ?>%
                                        </span>
                                    <?php endif; ?>
                                    <img class="svg-icon-overlay" src="data:image/png;base64,<?= $iconBase64; ?>" width="74" height="74" />
                                </div>
                                <div style="display: block; margin-bottom: -30px;">
                                    <span class="reward_type reward_<?= ucfirst($level); ?>" style="">
                                        <?= $row['level']; ?>
                                    </span>
                                <span style="display:block; font-size:8px;">
                                    <?php echo $row['point']; ?> %
                                </span>
                                </div>
                            </td>

                                <?php endforeach; ?>
                            </tr>
                            <tr>
                                <td colspan="5">
                                    <div class="hmeter h_bar progress_h_bar">
                                        <span style="width:<?php echo $barWidth; ?>%;background-color:<?php echo $pss_colors[strtolower($pssLevel)]; ?>"></span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>           
            
        </div>

        <div class="my-20">
            <p class="text-base mt-0">
                Your Professional Standing Status (PSS) reflects your overall standing within the PIRB system based on demonstrated performance and ongoing professional commitment.  It combines: Your Professional Standing Score (FPS): measuring the quality of your work and your compliance behaviour and your CPD participation: confirming continued learning and professional development.  Field performance remains the primary measure, supported by continuous learning. Where consistent positive behaviour is observed, Professional Recognition Credits (PRC) may further strengthen your status.  Your PSS reflects how consistently you meet standards, take accountability, and operate as a professional over time. It determines your tier within the PIRB Rewards Programme, where higher standing is earned through sustained, demonstrated professionalism.
            </p>

            <p class="text-base">
                <?php if($pssnextLevel){ ?>
                 # % Required to Reach next Tier = <?php echo $nextTierrange; ?>
                 <?php } ?>
            </p>

            <table class="pss-table text-base w-full" border="1">
                <thead>
                    <tr>
                        <th colspan="4" align="center">Professional Standing Status (PSS) Summary</th>
                    </tr>
                </thead>
                
                <tbody>
                    <tr>
                        <td><strong>Component</strong></th>
                        <td><strong>Weighting</strong></th>
                        <td><strong>Score/Level</strong></th>
                        <td><strong>Contribution to Score</strong></th>
                    </tr>
                    <tr>
                        <td><strong>Field Performance Score (FPS)</strong></td>
                        <td><?php echo $overall['fps_factor']; ?></td>
                        <td><?php echo $fpsScore.'%'.'('.$fpsLevel.')'; ?></td>
                        <td><strong><?php echo round($pssContribution).'%'; ?></strong></td>
                    </tr>
                    <tr>
                        <td><strong>CPD Score</strong></td>
                        <td><?php echo $overall['cpd_factor']; ?></td>
                        <td><?php echo $cpdScore.'%'.'('.$cpdLevel.')'; ?></td>
                        <td><strong><?php echo round($cpdContribution).'%'; ?></strong></td>
                    </tr>
                    <tr>
                        <td><strong>Professional Recognition Credit</strong></td>
                        <td><?php echo $overall['bonus_factor']; ?></td>
                        <td><?php echo $bonusScore .'%' ?></td>
                        <td><strong><?php echo round($bonusContribution).'%' ?></strong></td>
                    </tr>
                    <tr>
                        <td><strong>Total (PSS)</strong></td>
                        <td></td>
                        <td></td>
                        <td><?php echo round($totalPss).'%'; ?></td>
                    </tr>
                    <tr>
                        <td colspan="4" align="center">
                            <?php if($pssnextLevel){ ?>
                            # % Required to Reach next Tier = <?php echo $nextTierrange; ?>
                            <?php }else{ ?>
                                &nbsp;
                            <?php } ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div style="margin-top: 20px; width: 80%; background: yellow; border-radius: 10px; padding: 10px 10px 0;" cellpadding="5" cellspacing="0">
                <div>
                    <!-- Image -->
                    <div width="1%" align="left" valign="top" style="text-align: center; display: inline-block;">
                        <img src="<?php echo $disclaimer; ?>" width="30px" />
                    </div>

                    <!-- Text -->
                    <div width="600px" align="left" valign="middle" style=" display: inline-block; ">
                        <p style="font-size: 12px; line-height:1.4; margin-top: 0px; margin-bottom: 0px;">
                            For a detailed breakdown of how your scores are calculated, including the individual components
                            and rolling performance metrics, please log into your PIRB Audit-IT portal.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="my-20">
            <h4 class="sub-title2">Field Performance Score (FPS)</h3>

            <table class="fps-segments">
                <tr>
                    <td style="padding-right: 20px;">
                        <div class="pss-percentage text-center" style="font-size: 27px;color:<?php echo $fps_colors[$fpsLevel]; ?>"><?php echo $fpsScore; ?>%</div>
                    </td>
                    <?php

                        $widthmap = [
                            "Poor"        => "90",
                            "SubPar"      => "120",
                            "Average"     => "120",
                            "Good"        => "150",
                            "Exceptional" => "120",
                        ];

                        for ($i = 0; $i < count($fpslevels); $i++){
                            $start  = $fpslevels[$i]["value"];
                            $end    = ($i == count($fpslevels) - 1) ? 100 : $fpslevels[$i + 1]["value"];
                            $range  = $end - $start;

                            // $segmentWidth = ($range / $maxValue) * 100;
                            $segmentWidth  = $widthmap[$fpslevels[$i]["name"]] ?? 100;


                            if ($fpsScore >= $end) {
                                $fill = 100;
                            } elseif ($fpsScore >= $start && $fpsScore < $end) {
                                $fill = (($fpsScore - $start) / $range) * 100;
                            } else {
                                $fill = 0;
                            }
                    ?>
                    <td style="width:<?php echo $segmentWidth; ?>px;padding:0px;">
                        <div style="padding:0px;margin:0px;">
                            <div class="pss-label-top"> <?php echo strtoupper($fpslevels[$i]["name"]); ?></div>
                        
                            <div class="pss-segment" style="padding:0px;">
                                <div class="pss-segment-fill" style="width: <?php echo $fill; ?>%; background: <?php echo $fill > 0 ? $fps_colors[$fpsLevel] : '#eee'; ?>;padding:0px;margin:0px;"></div>
                            </div>
                        
                            <div class="pss-label-bottom">
                                <span><?php echo $start; ?>%</span>
                                <?php if ($i == count($fpslevels) - 1): ?>
                                    <span style="float: right;">100%</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <?php } ?>
                </tr>
            </table>           
        </div>       

        <div class="my-20">

            <div class="procress-card">
                <table class="w-full">
                    <tr>
                        <td>Audits in Progress:</td>
                        <td class="text-center text-white w-30" style="padding: 0 20px"><?php echo $inprogress; ?></td>
                    </tr>
                </table>
            </div>

            <div class="procress-card">
                <table class="w-full">
                    <tr>
                        <td>Refixes Incomplete:</td>
                        <td class="text-center text-white w-30" style="padding: 0 20px"><?php echo $refixincomplete; ?></td>
                    </tr>
                </table>
            </div>

        </div>

        <div class="my-20">
            <p class="text-base mt-0">
                    Your Professional Standing Score (FPS) is PIRB’s measure of your professionalism in practice — not just your registration status.
                It combines: Audit Performance Score (APS): how well your audited work meets quality and compliance standards and CoC Logging Score (CLS): how consistently you log and declare regulated work.  Field performance carries the greater weight, ensuring that quality and accountability remain the primary measure of professionalism.  Your FPS reflects how you work, how you handle compliance, and how consistently you operate within the regulated system. It directly influences your recognised standing within PIRB.

            </p>

            <!-- <table class="statements-table text-thin w-full" style="font-size: 6px" border="1">
                <thead>
                    <tr>
                        <th colspan="14" class="text-center">Field Performance Score (FPS)Summary</th>
                    </tr>
                    <tr>
                        <th style="width:40px;">Date</th>
                        <th>COC No</th>
                        <th>COC Status</th>
                        <th style="width:150px;">Client/ Address</th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Workmanship</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Plumber Present</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">COC Correctness</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">No Audit Findings</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Refix: Incomplete (Renege)</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Refix: Complete</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Refix: Client Refused</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Cautionary</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Compliment</div></th>
                        <th style="height: 90px; vertical-align: middle; width: 10px; word-wrap: break-word;"><div class="rotate">Audit Performance Score</div></th>
                    </tr>
                </thead>
                <tbody>
                    <?php //if(!empty($fps_statements)) { ?>
                      <?php // ($fps_statements as $fps_st) : ?>
                        <tr>
                            <td><?//= date('d-m-Y', strtotime($fps_st['auditcompletedate'])); ?></td>
                            <td><?//= $fps_st['coc_id']; ?></td>
                            <td><?///= $this->config->item('cocauditstatus')[$fps_st['coc_status']] ?? '-'; ?></td>
                            <td>
                                <?php

                                //     $fullAddress = array_filter([
                                //         $fps_st['address'] ?? '',
                                //         $fps_st['street'] ?? '',
                                //         $fps_st['city'] ?? '',
                                //         $fps_st['province'] ?? '',
                                //         $fps_st['suburb']
                                //     ]);

                                //    echo $fps_st['name'] . ' / ' . (
                                //         !empty($fullAddress)
                                //             ? implode(', ', $fullAddress)
                                //             : '-'
                                //     );
                                 ?>
                            </td>
                            <td style="text-align:center;"><?//= $fps_st['workmanship_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['plumberverification_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['cocverification_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['noaudit_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['incomplete_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['complete_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['refix_refuse'] == 1 ? 'Yes' : 'No'; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['cautionary_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['compliment_point']; ?></td>
                            <td style="text-align:center;"><?//= $fps_st['score']; ?></td>
                        </tr>
                        <?php //endforeach; ?>
                    <?php //}else{  
                        //for($i=0;$i<5;$i++){
                    ?>
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>

                    <?php //} }?>

                </tbody>
            </table> -->
             <table class="pss-table text-base w-full" border="1">
                <thead>
                    <tr>
                        <th colspan="4" align="center">Field Performance Score (FPS)Summary</th>
                    </tr>
                </thead>
                
                <tbody>
                    <tr>
                        <td><strong>Component</strong></th>
                        <td><strong>Weighting</strong></th>
                        <td><strong>Score/Level</strong></th>
                        <td><strong>Contribution to Score</strong></th>
                    </tr>
                    <tr>
                        <td><strong>Audit Performance Score (APS)</strong></td>
                        <td><?php echo $overall['aps_factor']; ?></td>
                        <td><?php echo $aps_score.'%'; ?></td>
                        <td><strong><?php echo round($aps_contribution).'%'; ?></strong></td>
                    </tr>
                    <tr>
                        <td><strong>COC Logging Score (CLS)</strong></td>
                        <td><?php echo $overall['cls_factor'];  ?></td>
                        <td><?php echo $cls_score.'%'; ?></td>
                        <td><strong><?php echo round($cls_contribution).'%'; ?></strong></td>
                    </tr>
                  
                    <tr>
                        <td><strong>Total (FPS)</strong></td>
                        <td></td>
                        <td></td>
                        <td><?php echo round($totalFPSCon).'%'; ?></td>
                    </tr>                   
                </tbody>
            </table>
        </div>


        <div class="my-20">
            <h4 class="sub-title2">CPD Score (CPD)</h3>

        
            <table class="fps-segments" >
                <tbody>                    
                    <tr>
                        <td style="padding-right: 20px;">
                            <div class="pss-percentage text-center" style="font-size: 27px;color:<?php echo $cpd_colors[$cpdLevel]; ?>"><?php echo $cpdScore; ?>%</div>
                        </td>
                        <?php 
                            $count = count($cpdlevels);
                            $maxPoints = $cpdlevels[$count - 1]["end"];

                             $widthmap = [
                                "Inactive"  => "90",
                                "Limited"   => "120",
                                "Active"    => "120",
                                "Leader"    => "150",
                                "Mastery"   => "120",
                            ];
          

                            for ($i = 0; $i < $count; $i++){
                                $start = $cpdlevels[$i]["start"];
                                $end   = $cpdlevels[$i]["end"];
                                $range  = $end - $start;
                                //$width = (($end - $start) / $maxPoints) * 100;
                                // $widthValue = [90, 120, 120, 150, 120];
                                $width  = $widthmap[$cpdlevels[$i]["reward_level"]] ?? 100;

                                if ($cpdScore >= $end) {
                                    $fill = 100;
                                } elseif ($cpdScore >= $start && $cpdScore < $end) {
                                    $fill = (($cpdScore - $start) / $range) * 100;
                                } else {
                                    $fill = 0;
                                }

                                // $width = $widthValue[$i];
                            ?>
                        <td style="width: <?php echo $width; ?>px;padding:0px;">
                            <p class="pss-label-top"><?php echo strtoupper($cpdlevels[$i]['reward_level']); ?></p>

                            <div class="pss-segment" style="padding:0px;">
                                <div class="pss-segment-fill" style="width: <?php echo $fill; ?>%; background: <?php echo $fill > 0 ? $cpd_colors[$cpdLevel] : '#eee'; ?>"></div>
                            </div>
    
                            
                            <div class="pss-label-bottom">
                                <span><?php echo $start; ?></span>
                                <?php if ($i == $count - 1): ?>
                                   <span style="float: right;"><?php echo $end; ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php } ?>

                    </tr>
                </tbody>
            </table>

            <p class="text-base">
                Your CPD Score reflects how actively you invest in maintaining the knowledge and understanding required to practise as a professional plumber under the PIRB framework.  It records your participation in CPD activities and training over a <?php echo $rollingavg; ?>-month rolling period, showing whether professional learning is being maintained consistently.  CPD supports professionalism by ensuring you remain informed, current, and capable of explaining the standards you are expected to meet.  While CPD strengthens professional competence, it does not replace on-site performance, it complements it.  Maintaining a strong CPD Score demonstrates that you are taking responsibility for your ongoing professional development, in support of compliant, accountable work in the field.          
            </p>

            <table class="statements-table w-full text-base" border="1">
                <thead>
                    <tr>
                        <th colspan="6" class="text-center">Your <?php echo $rollingavg; ?> months Active CPD Statement</th>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <th>Activity</th>
                        <th class="comments">Comments</th>
                        <th class="points">Points Awarded</th>
                        <th>Weighting</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($cpd_results)){
                        foreach($cpd_results as $cpd){ 
                            $statuz 	= $this->config->item('approvalstatus')[$cpd['status']];

                        ?>
                        <tr>
                            <td style="width:100px;"><?php echo date("d-m-Y", strtotime($cpd['cpd_start_date'])) ?></td>
                            <td><?php echo $cpd['cpd_activity'] ?></td>
                            <td><?php echo $cpd['comments'] ?></td>
                            <td><?php echo $cpd['points'] ?></td>
                            <td><?php echo $cpd['depreciated_value'] ?></td>
                            <td><?php echo $statuz; ?></td>
                        </tr>

                    <?php } 
                      }else{
                        for($i=0;$i<4;$i++){
                    ?>

                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                
                            </tr>                  
                    <?php } 
                    }   ?>
                </tbody>
            </table>
        </div>

        <div class="my-20">
            <h4 class="sub-title2">Professional Recognition Credits</h4>
            <p class="mt-0 text-base">
                Professional Recognition Credits (PRC) may be applied where consistent professional conduct or positive behavioural trends are demonstrated during the reporting period. These credits acknowledge behaviours that reinforce professionalism in practice and contribute positively to your overall standing within the PIRB system Where applicable, credits are applied after core performance measures have been calculated and are reflected in your Professional Standing Status for the period. Any credits awarded are supported by observable behaviour and may also be represented through omfessional badges for clarity and transparency                      
            </p>
             <div class="procress-card color-green">
                <table class="w-full" style="font-size: 11px;">
                    <tbody>
                        <tr>
                            <td>Professional Bonus:</td>
                            <td class="text-center text-white w-30"><?=  $bonusScore; ?>%</td>
                        </tr>
                    </tbody>
                </table>
            </div>   

            <!-- <table class="statements-table text-base" border="1">
                <thead>
                    <tr>
                        <th colspan="5" class="text-center">Professional Recognition Credit Activities</th>
                    </tr>
                </thead>
                <tbody> -->
                    <!-- <?php //foreach($pss_achivements as $achivements){ ?> -->
                        <?php
                            //  $isUnlocked = in_array($achivements['id'], $unlocked);
                            //  if($isUnlocked){
                            //     $score = '+'.$achivements['score_value'].'%';
                            //  } else {$score = "";}
                            ?>
                    <!-- <tr>
                        <td><?php //echo $achivements['category']; ?></td>
                        <td><?php //echo $achivements['credit_type']; ?></td>
                        <td class="text-center">+<?php //echo $achivements['score_value'] ?>%</td>
                        <td>
                            <?php //echo $achivements['description'] ?>
                        </td>
                        <td style="width: 10px;"><?php //echo $score; ?></td>
            
                    </tr> -->
                    <?php //} ?>                   
                <!--</tbody>
            </table> -->
            <table class="mt-3 text-base" width="100%" border="1" cellspacing="0" cellpadding="6" style="border-collapse:collapse; width: 100%; table-layout: fixed; margin-bottom: 20px;">

                <tr>
                    <th colspan="<?php echo count($pss_achivements); ?>" align="center" style="word-wrap: break-word; word-break: break-word; white-space: normal;">
                        Professional Recognition Credit Activities
                    </th>
                </tr>

                <tr>
                    <?php 
                    $printed = [];
                    foreach ($pss_achivements as $ach) {

                        if (in_array($ach['category'], $printed)) continue;

                        $count = $categoryCounts[$ach['category']];
                        $printed[] = $ach['category'];
                    ?>
                        <th colspan="<?php echo $count; ?>" align="center" style="word-wrap: break-word; word-break: break-word; white-space: normal;">
                            <?php echo ucwords($ach['category']); ?>
                        </th>
                    <?php } ?>
                </tr>

                <tr>
                    <?php foreach ($pss_achivements as $ach) { 
                        $isUnlocked = in_array($ach['id'], $unlocked);
                    ?>
                        <td align="center" valign="top" style="word-wrap: break-word; word-break: break-word; white-space: normal;">

                            <div style="<?php echo !$isUnlocked ? 'opacity:0.3;' : ''; ?> position:relative">

                                <img src="<?php echo !$isUnlocked ? $availableribbon : $achribbon; ?>" width="25" height="20" style="position:absolute;left:80px">

                                <?php 
                                    if($ach['credit_type'] == 'Zero-Defect Period'){
                                        $achicon = imageconversion(base_url()."assets/images/achivements/zero-defect.png");
                                    }
                                    if($ach['credit_type'] == 'Consistence Field Professional'){
                                        $achicon = imageconversion(base_url()."assets/images/achivements/consistentence.png");
                                    }
                                    if($ach['credit_type'] == 'Continuous CPD activity'){
                                        $achicon = imageconversion(base_url()."assets/images/achivements/cpd.png");
                                    }
                                    if($ach['credit_type'] == 'Continuous COC activity' && $ach['id'] == 4){
                                        $achicon = imageconversion(base_url()."assets/images/achivements/coc1.png");
                                    }
                                    if($ach['credit_type'] == 'Continuous COC activity' && $ach['id'] == 5){
                                        $achicon = imageconversion(base_url()."assets/images/achivements/coc2.png");
                                    }
                                    if($ach['credit_type'] == 'Continuous COC activity' && $ach['id'] == 6){
                                        $achicon = imageconversion(base_url()."assets/images/achivements/coc3.png");
                                    }
                                ?>

                                <img src="<?php echo $achicon; ?>" width="65" height="57"><br>

                                <!-- <span style="font-size:10px; font-weight:bold;">
                                    <?php //echo ucwords($ach['credit_type']); ?>
                                </span> -->

                            </div>

                        </td>
                    <?php } ?>
                </tr>

                <tr>
                    <?php foreach ($pss_achivements as $ach) { ?>
                        <td style="font-size:10px; text-align: start;  vertical-align:top; word-wrap: break-word; word-break: break-word; white-space: normal;">
                            <?php 
                                echo str_replace(
                                    ['{{count}}','{{months}}'],
                                    [$ach['count'], 6],
                                    $ach['description']
                                ); 
                            ?>
                        </td>
                    <?php } ?>
                </tr>

                <!-- SCORE -->
                <tr>
                    <?php foreach ($pss_achivements as $ach) { 
                        $isUnlocked = in_array($ach['id'], $unlocked);
                    ?>
                        <td align="center" style="font-weight: bold; height: 30px; word-wrap: break-word; word-break: break-word; white-space: normal; font-size: 14px;">
                            <!-- <?php echo $isUnlocked ? '+' . $ach['score_value'] . '%' : ''; ?> -->
                            <?php echo $ach['score_value'] . '%'; ?>

                        </td>
                    <?php } ?>
                </tr>

            </table>

            

            <div style="width: 100%">
            </div>

             <div style="margin-top: 40px; width: 80%; background: yellow; border-radius: 10px; padding: 10px 10px 0;" cellpadding="5" cellspacing="0">
                <div>
                    <!-- Image -->
                    <div width="1%" align="left" valign="top" style="text-align: center; display: inline-block;">
                        <img src="<?php echo $disclaimer; ?>" width="30px" />
                    </div>

                    <!-- Text -->
                    <div width="600px" align="left" valign="middle" style=" display: inline-block; ">
                        <p style="font-size: 12px; line-height:1.4; margin-top: 0px; margin-bottom: 0px;">
                            For a detailed breakdown of how your scores are calculated, including the individual components
                            and rolling performance metrics, please log into your PIRB Audit-IT portal.
                        </p>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="my-20">
            <h4 class="sub-title2 mb-0">COC Statement</h3>
            <p class="mt-0 text-base">
                This section provides a summary of all COCs logged and unlogged for the past <?= $rollingavg; ?> months, including key details for each entry.
            </p>
            <div class="procress-card color-green mt-5">
                <table class="w-full" style="font-size: 11px;">
                    <tbody>
                        <tr>
                            <td>Logged COC's:</td>
                            <td class="text-center text-white w-30"><?=  $logcoc ?? 0; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        
            <div class="procress-card color-green">
                <table class="w-full">
                    <tbody>
                        <tr>
                            <td>Unlogged COC's:</td>
                            <td class="text-center text-white w-30"><?= $nonlogcoc?? 0; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <table class="statements-table mt-5 text-base w-full" border="1">
                <thead>
                    <tr>
                        <th colspan="5" class="text-center">Your <?= $rollingavg; ?> months COC Statements</th>
                    </tr>
                    <tr>
                        <th>COC No</th>
                        <th>COC Status</th>
                        <th>COC Logged On</th>
                        <th>Owner name</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($coc_statements)) { ?>
                      <?php foreach ($coc_statements as $coc_st){ ?>
                        <tr>
                            <td><?=  $coc_st['id']; ?></td>
                            <td><?=  isset($this->config->item('cocauditstatus')[$coc_st['coc_status']]) ? $this->config->item('cocauditstatus')[$coc_st['coc_status']] : ''; ?></td>
                            <td>
                                <?=  (date('d-m-Y', strtotime($coc_st['cl_log_date']))!='01-01-1970') ? date('d-m-Y', strtotime($coc_st['cl_log_date'])) : '-'; ?>
                            </td>
                            <td><?=  $coc_st['cl_name'] ?></td>
                            <td>
                                <?php                              
                              
                                    // $address = $coc_st['cl_address'].','. $coc_st['cl_street'].'<br>'.$coc_st['cl_suburb_name'].'<br>'.$coc_st['cl_city_name'].'<br>'.$coc_st['cl_province_name'];
                               
                                    // echo $address;
                                    $fullAddress = array_filter([ $coc_st['cl_address'] ?? '',$coc_st['cl_street'] ?? '', $coc_st['cl_suburb_name'] ?? '',$coc_st['cl_city_name'] ?? '',
                                        $coc_st['cl_province_name'] ?? '']);

                                   echo !empty($fullAddress)  ? implode(', ', $fullAddress) : '-';
                                ?>
                            </td>                
                        </tr>
                        <?php } ?>
                    <?php }else{ 
                         for($i=0;$i<3;$i++){
                        ?>
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                
                        </tr>
                    
                    <?php } }?>
                </tbody>
            </table>
        
        </div>        

    </div>

    

</body>
</html>