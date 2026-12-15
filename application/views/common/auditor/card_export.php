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
$frame        = imageconversion(base_url().'assets/images/card/auditor/frame.png');

$expiry_date  = isset($settings['auditor_card_expiry_date']) ? date('d-m-Y', strtotime($settings['auditor_card_expiry_date'])) : '--';


$email        = isset($result['email']) ? $result['email'] : '';
$reg          = isset($result['user_reg_no']) ? $result['user_reg_no'] : '--';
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
<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title></title>
  </head>
  <body>
    <style>
      @page {
        margin: 0px 0px 0px 0px !important;
        padding: 0px 0px 0px 0px !important;
        font-family: 'Helvetica' !important;
      }
      * {
        box-sizing: border-box;
      }
      html,
      body {
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Helvetica' !important;
      }
      
      .pb_bar {
        position: absolute;
        width: 60px;
        background: #1260a0;
        top: 0;
        right: 0;
        height: 550px;
      }
      .right {      
        position: absolute;
        bottom: 60px;
        transform: rotate(-90deg);
        right: -25px;
        z-index: 11;
        font-size: 24px;
        color: white;
      }
    </style>

    <div class="idcards">
      <!-- Front Side -->
      <div
        style="
          width: 100%;
          background: #f5f8fd;
          box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
          padding-top: 50px;
          padding-bottom: 0px;
          padding-left: 15px;
          padding-right: 5px;
        "
      >
        <table style="width: 100%; table-layout: fixed">
          <tbody>
            <tr>
              <td
                style="
                  width: 40%;
                  text-align: start;
                  padding-left: 0 !important;
                  vertical-align: top;
                "
              >
                <img
                  class="logo"
                  style="width: 360px; height: 165px"
                  src="<?php echo $iopsalogo; ?>"
                />
                <p
                  style="
                    margin: 0;
                    font-weight: 700;
                    margin-top: 10px;
                    font-size: 28px;
                    padding-left: 10px;
                    padding-bottom: 35px;
		    white-space: no-wrap;
                  "
                >
                  Reg No: <?php echo $reg; ?>
                </p>
                <p
                  style="
                    margin: 0;
                    font-weight: 700;
                    margin-top: 5px;
                    font-size: 32px;
                    padding-left: 10px;
                  "
                >
                  Expiry Date: <span style="color: red; padding-left: 20px;"><?php echo $expiry_date; ?></span>
                </p>
              </td>
              <td
                style="
                  width: 40%;
                  text-align: right;
                  padding-top: 10px;
                  padding-right: 40px;
                  position: relative;
                  height: 60px;
                  vertical-align: top;
                "
              >
                <img
                  class="frame"
                  src="<?php echo $frame; ?>"
                  alt=""
                  style="
                    width: 255px;
                    height: 273px;
                    position: absolute;
                    top: -28px;
                    right: 12px;
                  "
                />

                <img
                  class="profile-image"
                  style="
                    width: 210px;
                    height: 225px;
                    position: absolute;
                    right: 35px;
                    top: -30px;
                    object-fit: contain;
                    padding: 25px 5px 5px;
                    overflow: hidden;
                    padding-right: 0;
                  "
                  src="<?php echo $auditor_pic; ?>"
                  alt=""
                />
                <p
                  style="
                    font-size: 28px;
                    float: right;
                    margin: 0;
                    font-weight: 700;
                    margin-top: 250px;
                  "
                >
                  <?php echo $name; ?>
                </p>
              </td>
            </tr>
          </tbody>
        </table>
        <table style="width: 100%; margin-top: 10px; margin-bottom: 10px">
          <tbody>
            <tr>
              <td
                style="
                  width: 75%;
                  font-size: 17px;
                  font-weight: 700;
                  text-align: start;
                  padding-left: 10px;
                "
              >
                This card holder is eligible to conduct PIRB COC Compliance
                Audits
              </td>
              <td style="width: 25%; text-align: right">
                <img
                  style="width: 110px; object-fit: contain; margin-right: 25px;"
                  src="<?php echo $logo; ?>"
                  alt=""
                />
              </td>
            </tr>
          </tbody>
        </table>

        <table
          style="
            border-collapse: collapse;
            margin: 0;
            width: 108%;
            background-color: #1260a0;
            height: 115px;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0px;
            text-align: center;
            font-weight: bold;
          "
        >
          <tbody>
            <tr >
              <td style="width: 100px; padding-left: 40px; margin: 0;">
                <img
                  style="
                   padding: 5px; background: #ffffff; 
                    margin-top: -4px;
                    padding-bottom: 15px;
                    padding-top: 10px;
                    width: 90px;
                    object-fit: contain;
                  "
                  src="<?php echo $clipboard;?>"
                  alt=""
                />
              </td>
              <td style="padding-left: 20px">
                <p
                  style="
                    color: #ffffff;
                    font-weight: 800;
                    font-size: 60px;
                    padding-bottom: 20px;
                    margin-top: -20px;
                    margin: 0px;
                    margin-left: -10px;
                    background-size: 80%;
                    background-repeat: no-repeat;
                    background-position: top right;
                    width: 80%;
                    position: relative;
                    margin-top: 0px;
                    font-family: 'Helvetica' !important;
                  "
                >
                  Compliance Auditor  <img style=" width: 255px; position:
                  absolute; right: -25px; top: -5px; "
                  src="<?php echo $iopsa_curve;?>" alt="">
                </p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Back Side -->
      <div
        style="
          display: block;
          background: #f5f8fd;
          box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
          position: relative;
          padding: 0px 0px;
          margin-top: -5px;
        "
      >
        <table style="width: 100%; position: relative;" >
          <tbody>
            <tr>
              <td style="width: 93%; padding-top: 20px;">
                <table style="margin-left: -20px; width: 100%;">
                  <tbody>
                    <tr>
                      <td
                        style="
                          width: 75%;
                          font-size: 17px;
                          font-weight: 700;
                          text-align: center;
                          margin-top: 20px;
                          padding-right: 0 !important;
                        "
                        colspan="2"
                      >
                        This card holder is eligible to conduct PIRB COC
                        Compliance Audits
                      </td>
                    </tr>
                    <tr>
                      <td
                        style="
                          padding-top: 30px; 
                          width: 60%;
                          text-align: center;
                        "
                      >
                        <img
                          style="
                           margin-top: 10px;
                            width: 220px;
                            height: 140px;
                            display: inline-block;
                            object-fit: contain;
                          "
                          src="<?php echo $iopsalogo; ?>"
                          alt=""
                        />
                      </td>
                      <td style="width: 40%; font-size: 10px;
                          font-weight: 700;
                          padding-top: 30px; 
                          text-align: left;
                          padding-right: 0 !important;">
                        <img
                          style="
                            margin-top: 10px;
                            margin-left: -30px;
                            width: 300px;
                            object-fit: contain;
                            display: inline-block;
                          "
                          src="<?php echo $logo;?>"
                          alt=""
                        />
                      </td>
                    </tr>
                  </tbody>
                </table>
                <table
                  style="
                    width: 100%;
                    border-top: 1px solid #000000;
                    border-bottom: 1px solid #000000;
                    margin-top: 40px;
                  "
                >
                  <tbody>
                    <tr>
                      <td
                        style="
                          width: 60%;
                          padding: 10px 10px 30px;
                          border-right: 1px solid #000000;
                          font-weight: 800;
                        "
                      >
                        <p style="font-size: 18px; margin: 0; font-weight: 700;">
                          IOPSA Compliance Auditor Office Contact:
                        </p>
                        <p style="font-size: 18px; margin: 10px 0; font-weight: 700;">
                          031 462 0975
                        </p>
                        <p style="font-size: 18px; margin: 0; font-weight: 700;  margin-bottom: 20px;">
                          <a
                            href="mailto:inspections@iopsa.org"
                            style="color: #000000; text-decoration: none"
                            >inspections@iopsa.org</a
                          >
                        </p>
                      </td>
                      <td style="width: 40%; padding: 10px 10px 30px">
                        <p style="font-size: 18px; margin: 0">
                          IOPSA National Office Contact:
                        </p>
                        <p style="font-size: 18px; margin: 10px 0">
                          011 454 0025
                        </p>
                        <p style="font-size: 18px; margin: 0; margin-bottom: 20px;">
                          <a
                            href="mailto:info@iopsa.org"
                            style="color: #000000; text-decoration: none"
                            >info@iopsa.org</a
                          >
                        </p>
                      </td>
                    </tr>
                  </tbody>
                </table>                
              </td>
              <td style="width: 7%;">
              </td>
              <div
                  style="text-align: center; padding: 10px; padding-top: 30px; padding-bottom: 30px; margin-left: -20px; position: absolute; bottom: 0; background: #f5f8fd; z-index: -1;"
                >
                  <p style="font-size: 18px;  font-weight: 700">
                    Verification can be done at
                    <a
                      href="mailto:inspections@iopsa.org"
                      style="color: #000000; text-decoration: none"
                      >inspections@iopsa.org</a
                    >
                  </p>
                </div>
                <div class="pb_bar"></div>
                <div class="right">
                <p
                  style="                 
                    width: 10px;
                    font-size: 38px;
                    white-space: nowrap;
                    font-weight: 700;
                    margin: 0;
                    padding-left: 100px;
                    padding-top: 0px;
                  "
                >
                  Compliance Auditor
                </p>
                <img
                  style="
                    width: 90px;
                    height: 40px;
                    padding-top: -35px;
                    
                  "
                  src="<?php echo $iopsa_curve;?>"
                />
              </div>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>
