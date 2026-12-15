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
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}

$plumberbadge = imageconversion(base_url() . "assets/images/professional-badge-new.png");

$plumber_userid            = (isset($userdata['id']) && $userdata['id'] != '') ? $userdata['id'] : '';
$plumber_name              = (isset($userdata['name']) && $userdata['name'] != '') ? $userdata['name'] : '';
$reg_no                    = (isset($userdata['registration_no']) && $userdata['registration_no'] != '') ? $userdata['registration_no'] : '';
$renewal_date            = (isset($userdata['expirydate']) &&  $userdata['expirydate'] != '1970-01-01') ? date('d F Y', strtotime($userdata['expirydate'])) : '';
$registration_date         = (isset($userdata['registration_date']) && $userdata['registration_date'] != '1970-01-01') ? date('d F Y', strtotime($userdata['registration_date'])) : '';
$plumber_designation    = (isset($userdata['designation']) && $userdata['designation'] > 0) ? $this->config->item('designation2')[$userdata['designation']] : '';

$pssScore = $pss_Score ?? 0;

$stars = 1;

foreach ($pss_levels as $k => $row) {

    $currentPoint = $row['point'];
    $nextPoint    = $pss_levels[$k + 1]['point'] ?? 100;

    if ($pssScore >= $pss_levels[$k]['point']) {
        $psscurrentLevel = $pss_levels[$k];
        $pssnextLevel    = $pss_levels[$k + 1] ?? null;

        $stars = $k + 1;
    }
}

?>
<!DOCTYPE html>
<html>    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <title>Badge Verification</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            
        }
        .plumber-badge {
            /* height: 300px; */
            position: relative;
        }

        .plumber-badge img {
            margin-top: 25px;
            left: 30%;
            width:250px;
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
            font-size: 9px;
            font-weight: 800;
        }


         /* @media (max-width: 600px) {
            .plumber-badge img {
                width: 300px !important;
            }           
        } */
    </style>
</head>

<body>

    <table width="100%" height="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" valign="middle">

                <!-- YOUR BADGE TABLE -->
                <table cellpadding="0" cellspacing="0" style="text-align:center;">
                    <tr>
                        <td align="center" class="plumber-badge">

                            <!-- Badge Image -->
                            <img src="<?php echo $plumberbadge; ?>">

                            <!-- Overlay Content -->
                            <div style="position:absolute; left: 27%; top: 25%; font-size:10px; font-weight:bold;">

                                <span class="designation"><?= ucwords($plumber_designation ?? 'Licensed Plumber'); ?></span><br>

                                 <!-- Reg No -->
                                <span style="font-weight: 700; font-size: 10px;">
                                    Reg No: <strong style="font-size: 10px;"><?= $reg_no ?? '1234/00'; ?></strong>
                                </span><br>

                                <span style="font-weight: 700; font-size: 7px; position: relative; left: 20px; top: 4px;">
                                    Professional Standing Status
                                </span>

                                <div style="font-size: 8px; font-weight: bold; margin-top: 3px; transform: translateX(20px);">
                                    <div style="margin-top:0px;margin-left: 14px;">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo $i <= $stars
                                                ? '<span style="color:#efef12; font-size:24px;">★</span>'
                                                : '<span style="color:#ccc; font-size:24px;">☆</span>';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <!-- <tr>
                                    <td align="center">

                                        <div style="font-size:16px; font-weight:bold;">
                                            <?//= ucwords($plumber_designation ?? 'Licensed Plumber'); ?>
                                        </div>

                                        <div style="font-size:12px; font-weight:bold; margin-top: 10px;">
                                            <small>Reg No:</small> <?//= $reg_no ?? '-'; ?>
                                        </div> -->
                                        <!-- <div style="font-weight: 800; font-size: 10px;">
                                            Reg No: <strong class="font-size: 14px;"><?//= $reg_no ?? '1234/00'; ?></strong>
                                        </div><br> -->
                                        

                                        <!-- <div style="font-size:8px;font-weight:bold; margin-top:3px;">
                                            <p style="margin-bottom: 0px;">Professional Standing Status</p>
                                            <div style="margin-top:0px;margin-left: 14px;">
                                                <?php
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $stars
                                                        ? '<span style="color:#efef12; font-size:26px;">★</span>'
                                                        : '<span style="color:#ccc; font-size:26px;">☆</span>';
                                                }
                                                ?>
                                            </div>
                                        </div> -->
                                        <!-- <div class="qr-con" >
                                            <img class="qr-image" src="<?//= $badge_qr; ?>" alt="performance-qr">
                                            <p class="qr-txt" style="font-size: 6px;">SCAN ME TO <br>VERIFY</p>
                                        </div> -->
                                                                                

                                    <!-- </td>
                                </tr> --> 
                            </table>

                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>

</html>