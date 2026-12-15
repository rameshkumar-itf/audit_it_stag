<?php

if (!function_exists('imageconversion')) {
  function imageconversion($path){
      $type = pathinfo($path, PATHINFO_EXTENSION);
      $data = file_get_contents($path);
      return 'data:image/' . $type . ';base64,' . base64_encode($data);
  }
}

$logo         = imageconversion(base_url().'assets/images/card/auditor/plumber_logo.png');
$iopsalogo    = imageconversion(base_url().'assets/images/card/auditor/IOPSA_LOGO.png');
$iopsa_curve  = imageconversion(base_url().'assets/images/card/auditor/IOPSA_Curved.png');
$clipboard    = imageconversion(base_url().'assets/images/card/auditor/Clipboard_White.png');

$expiry_date  = (isset($settings['auditor_card_expiry_date']) && ($settings['auditor_card_expiry_date']!='') && ($settings['auditor_card_expiry_date']!='0000-00-00')) ? date('d-m-Y', strtotime($settings['auditor_card_expiry_date'])) : '--';

$email        = isset($result['email']) ? $result['email'] : '';
$reg          = (isset($result['user_reg_no']) && ($result['user_reg_no']!='')) ? $result['user_reg_no'] : '--';
$firstname    = isset($result['name']) ? $result['name'] : '';
$surname      = isset($result['surname']) ? $result['surname'] : '';
$name         = $firstname.' '.$surname; 
$name         = ($name!='') ? $name:'--';

$address      = '';
$address     .= isset($result['address']) ? $result['address'] : '';
$address     .= (($address!='') ? ',':'').isset($result['province']) ? $result['province'] : '';
$address     .= (($address!='') ? ',':'').isset($result['city']) ? $result['city'] : '';
$address     .= (($address!='') ? ',':'').isset($result['suburb']) ? $result['suburb'] : '';
$address     .= (($address!='') ? ',':'').isset($result['postal_code']) ? $result['postal_code'] : '';

$mobile       = isset($result['mobile_phone']) ? $result['mobile_phone'] : '';

$image        = isset($result['file1']) ? $result['file1'] : ''; 
$profileimg   = base_url().'assets/images/profile.jpg';
$pdfimg       = base_url().'assets/uploads/auditor/pdf.png';
$filepath     = base_url().'assets/uploads/auditor/';
$filepath1    = (isset($result['file1']) && $result['file1']!='') ? $filepath.$result['file1'] : base_url().'assets/uploads/auditor/profile.jpg';

if($image!='')
{
    $explodefile2   = explode('.', $image);
    $extfile2     = array_pop($explodefile2);
    $photoidimg   = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath1;
}
else
    $photoidimg   = $profileimg;


$auditor_pic  = imageconversion($profileimg);
if(@file_get_contents($photoidimg))
  $auditor_pic  = imageconversion($photoidimg);

?>

<!-- <!DOCTYPE html>
<html lang="en">
<head> -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <style>
        :root {
            --Red: #b13125;
            --Blue: #1260a0;
        }

        .card_back {
            width: 509px;
            max-height: 286px;
            display: flex;
            background: #ffffff;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
        }

        .card_back .card_content {
            width: 93%;
        }

        .card_back .card_content .header {
            margin-top: 10px;
        }

        .card_back .card_content .header .image_set {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 20px 0;
        }

        .card_back .card_content .header .image_set span img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .card_back .card_content .header .image_set span {
            width: 140px;
            display: block;
            height: 80px;
        }

        .card_back .a_side {
            background: #1260a0;
            color: #ffffff;
            width: 7%;
            position: relative;
            justify-content: center;
        }

        .card_back .card_content .header h1 {
            font-size: 10px;
            text-align: center;
        }

        .card_back .card_content .card_body {
            display: flex;
            border: 1px solid #000000;
            border-left: 0;
            border-right: 0;
        }

        .card_back .card_content .card_body .contact_area.bold {
            border-right: 1px solid #000000;
            width: 60%;
            font-weight: 800;
        }

        .card_back .card_content .card_body .contact_area {
            width: 40%;
            padding: 0 0 30px 20px;
        }

        .card_back .card_content .card_body .contact_area p.address_head {
            margin: 10px 0 10px;
        }

        .card_back .card_content .card_body .contact_area .address {
            margin: 0;
        }

        .card_back .card_content .card_body .contact_area .address a {
            color: #000000;
            text-decoration: none;
        }

        .card_back .card_content .card_body .contact_area p {
            font-size: 11px;
            font-weight: 600;
        }

        .card_back .card_content .card_body .contact_area.bold p {
            font-weight: 800;
        }

        .card_back .card_content .footer {
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 12px 0;
        }

        .card_back .card_content .footer p {
            font-size: 10px;
            font-weight: 700;
            margin: 0;
        }

        .card_back .card_content .footer p a {
            color: #000000;
            text-decoration: none;
        }

        .card_back .a_side p {
            transform: translate(-50%, -50%) rotate(-90deg);
            position: absolute;
            top: 42%;
            left: 50%;
            width: 199px;
            font-size: 21px;
            white-space: nowrap;
            font-weight: 700;
            margin: 0;
        }

        span.tick {
            width: 55px;
            height: 21px;
            position: absolute;
            background: url(<?php echo $iopsa_curve; ?>);
            background-position: center bottom;
            background-size: 53px;
            background-repeat: no-repeat;
            bottom: 30px;
            transform: rotate(-90deg) translateX(-22%);
            left: -27%;
        }

        .card_front .id_details .profile .user_profile {
            width: 132px;
	    height: 140px;
            padding: 15px;
            box-shadow: inset #1260a0 0 0 0 5px, inset #ffffff 0 0 0 8px, inset #b13125 0 0 0 13px;
        }

        .card_front {
            width: 509px;
            max-height: 286px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
        }

        .card_front .id_details {
            display: flex;
            justify-content: space-between;
            padding: 20px 15px 10px 25px;
        }

        .card_front .id_details .details img {
            width: 210px;
            height: 100px;
            margin-left: -6px;
        }

        .card_front .id_details .details p {
            margin: 0;
            font-weight: 700;
            margin-top: 10px;
            font-size: 15px;
        }

        .card_front .id_details .details p span {
            margin-left: 20px;
            color: red;
        }

        .card_front .id_details .profile .username {
            font-size: 15px;
            text-align: center;
            margin: 5px 0 0;
            font-weight: 700;
        }

        .card_front .desc {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px 5px 25px;
        }

        .card_front .desc img {
            width: 80px;
        }

        .card_front .desc p {
            font-size: 10px;
            font-weight: 700;
            margin: 0;
        }

        .card_front .footer {
            display: flex;
            padding: 0px 35px;
            background: #1260a0;
            align-items: center;
            gap: 20px;
            margin: 0;
        }

        .card_front .footer img {
            width: 50px;
            background: #ffffff;
            padding-bottom: 5px;
        }

        .card_front .footer p {
            color: #ffffff;
            font-weight: 800;
            font-size: 30px;
            margin: 0;
            background: url(<?php echo $iopsa_curve; ?>);
            background-size: 130px;
            background-repeat: no-repeat;
            background-position: top right;
            padding: 4px 35px 0 0;
        }

        .id_cards {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
            margin: 10px 0 20px;
        }
    </style>
<!-- </head> -->

<!-- <body> -->
  <div class="id_cards">
    <div class="card_front">
        <div class="id_details">
            <div class="details">
                <img src="<?php echo $iopsalogo; ?>" alt="" />
                <p>Reg No: <span><?php echo $reg; ?></span></p>
                <p>Expiry Date: <span class="date"><?php echo $expiry_date; ?></span></p>
            </div>
            <div class="profile">
                <img class="user_profile" src="<?php echo $auditor_pic; ?>" alt="" />                
                <p class="username"><?php echo $name; ?></p>
            </div>
        </div>
        <div class="desc">
            <p>This card holder is eligble to conduct PIRB COC Compliance Audits</p>
            <img src="<?php echo $logo; ?>" alt="" />
        </div>
        <div class="footer">
            <img src="<?php echo $clipboard;?>" alt="" />
            <p>Compliance Auditor</p>
        </div>
    </div>

    <div class="card_back">        
        <div class="card_content">
            <div class="header">
                <h1>This card holder is eligible to conduct PIRB COC compliance audits</h1>
                <div class="image_set">
                    <span><img src="<?php echo $iopsalogo; ?>" alt="" /></span>
                    <span><img src="<?php echo $logo; ?>" alt="" /></span>
                </div>
            </div>
            <div class="card_body">
                <div class="contact_area bold">
                    <p class="address_head">IOPSA Compliance Auditor Office Contact:</p>
                    <p class="address">031 462 0975</p>
                    <p class="address"><a href="javascript:;">inspections@iopsa.org</a></p>
                </div>
                <div class="contact_area">
                    <p class="address_head">IOPSA National Office Contact:</p>
                    <p class="address">011 454 0025</p>
                    <p class="address"><a href="javascript:;">info@iopsa.org</a></p>
                </div>
            </div>
            <div class="footer">
                <p>Verification can be done at<a href="javascript:;">inspections@iopsa.org</a></p>
            </div>
        </div>
        <div class="a_side">
            <p>Compliance Auditor</p>
            <span class="tick"></span>
        </div>
    </div>
  </div>
<!-- </body>
</html> -->