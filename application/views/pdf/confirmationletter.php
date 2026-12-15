<?php
	// if (!function_exists('imageconversion')) {

    //     // function imageconversion($path){
    //     //     $type = pathinfo($path, PATHINFO_EXTENSION);
    //     //     $data = file_get_contents($path);
    //     //     return 'data:image/' . $type . ';base64,' . base64_encode($data);
    //     // }
	// 	function imageconversion($path){
	// 		// Convert URL → LOCAL PATH
	// 		$localPath = str_replace(base_url(), FCPATH, $path);

	// 		if (!file_exists($localPath)) {
	// 			return '';
	// 		}

	// 		$type = pathinfo($localPath, PATHINFO_EXTENSION);
	// 		$data = file_get_contents($localPath);

	// 		return 'data:image/' . $type . ';base64,' . base64_encode($data);
	// 	}
    // }     
	
	if (!function_exists('imageconversion')) {

        function imageconversion($path)
        {
            $localPath = str_replace(base_url(), FCPATH, $path);

            // File exists check
            if (!$localPath || !file_exists($localPath)) {
                return '';
            }

            $imageInfo = @getimagesize($localPath);

            if (!$imageInfo) {
                return '';
            }

            // Mime type
            $mime = $imageInfo['mime'];

            // Direct return for JPEG
            if ($mime == 'image/jpeg' || $mime == 'image/jpg') {

                $data = file_get_contents($localPath);

                return 'data:image/jpeg;base64,' . base64_encode($data);
            }

            // PNG
            if ($mime == 'image/png') {

                $source = @imagecreatefrompng($localPath);

                if (!$source) {
                    return '';
                }

                $width  = imagesx($source);
                $height = imagesy($source);

                // JPG canvas with white background
                $jpg = imagecreatetruecolor($width, $height);

                $white = imagecolorallocate($jpg, 255, 255, 255);

                imagefill($jpg, 0, 0, $white);

                imagecopy($jpg, $source, 0, 0, 0, 0, $width, $height);

                ob_start();

                imagejpeg($jpg, null, 90);

                $data = ob_get_clean();

                imagedestroy($source);
                imagedestroy($jpg);

                return 'data:image/jpeg;base64,' . base64_encode($data);
            }

            // WEBP
            if ($mime == 'image/webp') {

                $source = @imagecreatefromwebp($localPath);

                if (!$source) {
                    return '';
                }

                ob_start();

                imagewebp($source);

                $data = ob_get_clean();

                imagedestroy($source);

                return 'data:image/webp;base64,' . base64_encode($data);
            }

            return '';
        }
    }
	
    $userid                 =isset($result['id']) ? $result['id'] : '';
    $formstatus             =isset($result['formstatus']) ? $result['formstatus'] : '';
    
    $title1                   = isset($result['title']) ? $result['title'] : '';
    $name                   = isset($result['name']) ? $result['name'] : '';
    $surname                = isset($result['surname']) ? $result['surname'] : '';
    
    $designation2id         = isset($result['designation']) ? $result['designation'] : '';
    $registration_no        = (isset($result['registration_no']) && (!empty($result['registration_no']))) ? $result['registration_no'] : '-';
    $registration_date      = isset($result['registration_date']) && $result['registration_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['registration_date'])) : '';
    $old_renewal_date       = ($result['old_expirydate'] != NULL) ? date('d-m-Y', strtotime($result['old_expirydate'])) : (isset($result['created_at']) ? date('d-m-Y', strtotime($result['created_at'])) : '');
    $renewal_date           = date('d-m-Y', strtotime($result['expirydate']));
    $specialisationsid      = isset($result['specialisations']) ? array_filter(explode(',', $result['specialisations'])) : [];
    $companyname            = isset($result['companyname']) ? $result['companyname'] : '';

    $work_phone             = isset($settings['work_phone']) ? $settings['work_phone'] : '';

    $filepath               = base_url().'assets/uploads/plumber/'.$userid.'/';
    $pdfimg                 = imageconversion(base_url().'assets/images/pdf.png');
    $profileimg             = imageconversion(base_url().'assets/images/profile.jpg');
    $logo                   = imageconversion(base_url().'assets/images/card/logo.png');
    $spl1                   = imageconversion(base_url().'assets/images/card/Solar.png');
    $spl2                   = imageconversion(base_url().'assets/images/card/Gas.png');
    $spl3                   = imageconversion(base_url().'assets/images/card/Estimator.png');
    $spl4                   = imageconversion(base_url().'assets/images/card/Heatpump.png');
    $spl5                   = imageconversion(base_url().'assets/images/card/Training_Assessor.png');
    $spl6                   = imageconversion(base_url().'assets/images/card/Arbitrator.png');
    $backcard               = imageconversion(base_url()."assets/images/card/back-card/Above-Ground-Drainage-Icon.png");
    $backcard1              = imageconversion(base_url()."assets/images/card/back-card/Below-Ground-Drainage-Icon.png");
    $backcard2              = imageconversion(base_url()."assets/images/card/back-card/Cold-Water-Icon.png");
    $backcard3              = imageconversion(base_url()."assets/images/card/back-card/Drainage-Icon.png");
    $backcard4              = imageconversion(base_url()."assets/images/card/back-card/Gas.png");
    $backcard5              = imageconversion(base_url()."assets/images/card/back-card/Heatpump.png");
    $backcard6              = imageconversion(base_url()."assets/images/card/back-card/Hot-Water-Icon.png");
    $backcard7              = imageconversion(base_url()."assets/images/card/back-card/Rainwater-Disposal-Icon.png");
    $backcard8              = imageconversion(base_url()."assets/images/card/back-card/Solar.png");
    $backcard9              = imageconversion(base_url()."assets/images/card/back-card/Water-Energy-Efficiency-Icon.png");


    $file2                  = isset($result['file2']) ? $result['file2'] : '';
    if($file2!=''){
        $explodefile2   = explode('.', $file2);
        $extfile2       = array_pop($explodefile2);
        $photoidimg     = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$file2;
    }else{
        $photoidimg     = $profileimg;
    }
    
    $filepath               = base_url().'assets/uploads/plumber/'.$userid.'/';
    $pdfimg                 = base_url().'assets/images/pdf.png';
    $profileimg             = base_url().'assets/images/profile.jpg';

    $card_front             = (isset($result['card_front']) && !empty($result['card_front'])) ? imageconversion(base_url().'assets/uploads/plumber/'.$userid.'/'.$result['card_front']) :'';
    $card_back             = (isset($result['card_front']) && !empty($result['card_front'])) ?  imageconversion(base_url().'assets/uploads/plumber/'.$userid.'/'.$result['card_back']) : '';

    $cardcolor = ['1' => 'learner_plumber', '2' => 'technical_assistant', '3' => 'technical_operator', '4' => 'licensed_plumber', '5' => 'qualified_plumber', '6' => 'master_plumber'];

    $card_bg_color = '#e80000';   $permitted_text = ''; 

    if ($designation2[$designation2id] == 'Learner Plumber') {
        $plumber_icon = imageconversion(base_url().'assets/images/card/Learner_plumber.png');
        $card_bg_color = '#009b00';
        $permitted_text = 'is not';
    }elseif($designation2[$designation2id] == 'Technical Assistant'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/Technical_Assistant.png');
        $card_bg_color = '#00f';
        $permitted_text = 'is not';
    }elseif($designation2[$designation2id] == 'Technical Operator'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/Technical_Operator.png');
        $card_bg_color = '#800080';
        $permitted_text = 'is not';
    }elseif($designation2[$designation2id] == 'Licensed Plumber'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/licensed_plumber.png');
        $card_bg_color = '#e80000';
        $permitted_text = 'is';
    }elseif($designation2[$designation2id] == 'Registered Plumber'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/licensed_plumber');
        $card_bg_color = '#e80000';
        $permitted_text = 'is not';
    }elseif($designation2[$designation2id] == 'Master Plumber'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/Master-plumber.png');
        $card_bg_color = '#ff8000';
        $permitted_text = 'is';
    }
    else
    {
        $plumber_icon = 'assets/images/card/Learner plumber.png';
        $card_bg_color = '#009b00';
        $permitted_text  = ''; 
    }

    $title = $titlesign[$title1];

    $special_html = $special = '';
    if($designation2id != '1' && $designation2id != '2' && $designation2id != '3')
    { 
        if(count($specialisationsid) > 0)
        {
            foreach($specialisationsid as $specialisationsdata)
            {
                $spe = (isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '-');
                $spe = str_replace(' ','_',$spe);
                $special_html .='<p class="spe" data-val="'.$spe.'" >'. (isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '-'). '</p>';

                $special .=  (($special!='') ? ', ':'').(isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '');
            }
        }
        else
            $special_html .= '<p>-</p>';
    }

    $signature = imageconversion(base_url().'assets/images/card/signature.png');
?>
<!DOCTYPE html>
	<head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
      <script src="<?php echo base_url().'assets/plugins/jquery/jquery-3.2.1.min.js?version=5.0'; ?>"></script>

      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title></title>
    </head>
<style type="text/css">
    body {
    	max-width: 700px;
    	margin: 0 auto;
    	/*border: 1px solid #ddd;*/
    	/*position: relative;
    	top: 0px;
    	left: 0px;*/
	}
	.colone-left {
	    width: 50%;
	    xdisplay: inline-block;
	    text-align: right;
	    xfloat: left;
	}
	.col {
	    margin: 0px 2%;
	    width: 96%;
	    xdisplay: inline-block;
	    xfloat: left;
	}
	.colone-right {
	    xfloat: right;
	    width: 50%;
	    text-align: right;
	}

	.colone-center {
	    width: 14%;
	    xdisplay: inline-block;
	    text-align: center;
	}

	.colone-left p {text-align: right;margin-top: 100px;}

	.colone-right span {
	    background: #bfbfbf;
	    padding: 10px 40px;
	    text-transform: uppercase;
	    border: 1px solid #aaa9a9;
	    xmargin-top: 50px;
	    xdisplay: inline-block;
	    display: block;
    	margin-left: 60px;
	}
	h2 {
	    font-size: 20px;
	    /*text-decoration: underline;*/
	}

	p {
	    font-size: 17px;
	}

	h3 {
	    font-size: 15px;
	    font-weight: 500;
	    text-transform: uppercase;
	}
	.col.id_sec {
	    border: 1px solid #000;
	    padding: 10px;
	    width: 92.5%;
	    height: 340px;
	}


	.col.id_sec ul {
	    padding: 0px;
	    list-style: none;
	    padding-left: 10px;
	    height: 80px;

	}

	.col.id_sec ul h3 {
	    margin: 0px;
	    float: left;
	}

	.col.id_sec ul li {
	    width: 100%;
	    xdisplay: inline-block;
	}

	.col.id_sec ul li span {
	    font-size: 16px;
	    color: #0b51a7;
	    /*color: #727272;*/
	}
	.idsec-colleft {
	    box-shadow: rgba(0, 0, 0, 0.19) 0px 10px 20px, rgba(0, 0, 0, 0.23) 0px 6px 6px;
	    width: 48%;
	    xdisplay: inline-block;
	    height: 206px;
	    background: #F5F8FD;
	    float: left;
	}

	.idsec-colright {
	    box-shadow: rgb(0 0 0 / 19%) 0px 10px 20px, rgb(0 0 0 / 23%) 0px 6px 6px;
	    width: 48%;
	    xdisplay: inline-block;
	    float: right;
	    height: 206px;
	    background: #F5F8FD;
	}
	.idf-innerleft {
	    xwidth: 44%;
	    xdisplay: inline-block;
	    float: left;
	    padding-top: 10px;	    
    	padding-left: 20px;
	}

	.idf-innerright {
	    xwidth: 46%;
	    xdisplay: inline-block;
	    text-align: right;
	    padding-top: 10px;	    
    	padding-right: 20px;
	}

	.idf-innerright img {
	    border: 2px solid <?php echo $card_bg_color;?>;
	    max-width: 100px;
	}

	.idf-innerleft img {
	    width: 120px;
	    margin-left: 20px;
	}

	.idf-innerleft li {
	    font-size: 13px;
	    text-transform: initial;
	}

	.idf-innerright p {
	    font-size: 13px;
	    text-transform: initial;
	}

	.left-reg {
	    /*width: 100%;
	    text-align: center;
	    background: <?php echo $card_bg_color;?>;
	    color: #fff;
	    font-size: 19px;
	    text-transform: initial;
	    font-weight: bold;
	    padding: 7px 0px;*/
	    /*width: 33%;
	    text-align: center;
	    background: <?php echo $card_bg_color;?>;
	    color: #fff;
	    font-size: 19px;
	    text-transform: initial;
	    font-weight: bold;
	    height: 47px;
	    position: absolute;
	    top: auto;*/

	    width: 100%;
	    text-align: center;
	    background: #ff8000;
	    color: #fff;
	    font-size: 19px;
	    text-transform: initial;
	    font-weight: bold;
	    height: 42px;
	}

	.left-reg img{
		xleft: 0;
	    xposition: absolute;
	    xtop: 0;
	    width: 8%;
	    object-fit: contain;
	    height: auto;
	    margin-left: 37px;    
	    background: white;
	    float: left;
	    margin-left: 50px;
	    xmargin-top: -2px;
	}
	.left-reg h2{
		text-decoration: none;
		xpadding-top: 10px;
		margin-top: 0px;
	}


	.ids-innerleft > span {
	    font-size: 10px;
	    padding: 10px;
	    xdisplay: inline-block;
	}
	/*.ids-innerleft span {
	    font-size: 13px;
	}*/

	.ids-innerleft {
	    width: 90%;
	    xdisplay: inline-block;
	    text-align: left;
	}

	.ids-innerright {
	    width: 3%;/*10%;*/
	    xdisplay: inline-block;
	    float: right;
	    height: 208px;
	    background: <?php echo $card_bg_color;?>;
	    color: #fff;
	    position: absolute;
	    right: 28%;
	    top: 65%;
	    left: auto;
	}

	.ids-innerleft ul {
	    column-count: 2;
	    column-gap: 20px;
	    margin: 0px !important;
	}
	.ids-innerleft li span {
	    font-size: 10px !important;
	    padding-left: 5px;	   
	    vertical-align: text-top;
	}
	.ids-innerleft img {
	    width: 15px;
	    height: auto;
	}
	.ids-innerbtm {
	    border-top: 1px solid #000;
	}

	.ids-innerbtmleft {
	    width: 65%;
	    border-right: 1px solid #000;
	    float: left;
	    height: 85px;
	}
	span.ids-innercur {
	    font-weight: 600;
	    xdisplay: inline-block;
	    width: 50%;
	    text-align: center;
	    padding-top: 5px;
	    border-bottom: 1px solid #000;
	    padding-bottom: 7px;
	    float: left;
	}
	span.ids-innerbtmlast{
	    xdisplay: inline-block;
	    width: 50%;
	    text-align: center;
	    padding-top: 5px;
	    border-bottom: 1px solid #000;
	    padding-bottom: 7px;
	    float: right;
	}
	.ids-innerbtmrigth {
	    font-size: 10px;
	    padding: 5px 5px;
	    xdisplay: inline-block;
	}
	.profile-pic{
		max-width: 100px;
	    max-height: 100px;
	    height: 120px;
	    object-fit: cover;
	    position: relative;
	}
	.front-txt{
		margin-bottom: 8px;
		margin-top: 0;
		font-weight: 600;
	}
	p.spe{
		font-size: 8px;
		margin-bottom: -8px;
		margin-left: 20px;
	}
	p.spe:first-child{
		margin-top: 2px;
	}
	.right-ribbon{
		left: auto;
	    height: 146px;/*175px;*/
	    position: absolute;
	    top: 10px;/*auto;*/
	    transform: rotate(-90deg);
	    right: -111px;/*92px;*/
	    color: #fff;
	    float: right;
	    text-decoration: none;
	}
	p.vrfy {
	    font-size: 10px !important;
	    text-align: left;
	    float: left;
	    margin: 0px 0 3px 10px;
    }
    p.alter_lost_veri {	    
	    padding: 35px 0 0px 10px;
	    margin-bottom: 0 !important;
	    font-size: 10px;
	}
	.date-txt{
		margin-top: 50px;
	}	
	.row {
    display: flex;
    flex-wrap: wrap;
	}
	.col-md-6 {
	    flex: 0 0 50%;
	    max-width: 50%;
	    margin-bottom: 20px;
	}	
</style>
</head>
<body>
    <div class="col" style="float:left;height: 145px;">
        <!-- <div class="colone-left"></div> -->
        <div class="colone-left" style="float:left;"><img src="<?php echo imageconversion(base_url('assets/images/authenticationlogo.png'));?>"></div>
        <div class="colone-right" style="float:right;margin-top: 40px;display: block;"> 
        	<span style="padding: 10px 40px;">CONFIRMATION LETTER</span>
        	<p class="date-txt"><?php echo date('d F Y');?></p></div>
    </div>
    <div class="col">
        <p>To whom it may concern</p>
        <h2 style="text-decoration: underline;">RE: PIRB REGISTRATION CONFIRMATION LETTER</h2>
        <p>This letter serves to confirm the registration status for the following Plumber as of <b><?php echo date('d F Y');?></b> </p>
    </div>
    <div class="col id_sec">
        <ul>
            <li><h3>NAME & SURNAME : </h3><span> <?php echo $name.' '.$surname; ?></span></li>
            <li><h3>REGISTRATION NO : </h3><span> <?php echo $registration_no;?></span></li>
            <li><h3>DESIGNATION REGISTERED AS : </h3><span> <?php echo isset($designation2[$designation2id]) ? $designation2[$designation2id] : '-';  echo (($special!='') ? (',With '.$special):'');?></span></li>
            <li><h3>REGISTRATION PERIOD VALID FROM : </h3><span> <?php echo date('d F Y',strtotime($old_renewal_date)).' - '.date('d F Y',strtotime($renewal_date)); ?></span></li>
        </ul>
        <div class="row">
        	<table>
        		<tr>
        			<td><img style="width: 300px;height: 206px;margin-right: 20px;box-shadow: rgb(0 0 0 / 19%) 0px 10px 20px, rgb(0 0 0 / 23%) 0px 6px 6px;" src="<?php echo $card_front; ?>"></td>
        			<td><img style="width: 300px;height: 206px; object-fit: contain;box-shadow: rgb(0 0 0 / 19%) 0px 10px 20px, rgb(0 0 0 / 23%) 0px 6px 6px;" src="<?php echo $card_back; ?>"></td>
        		</tr>
        	</table>
        	<?php /* ?><div class="col-md-6">  
		        <img style="width: 300px;height: 206px;" src="<?php echo $card_front; ?>">
		    </div>
		    <div class="col-md-6 alter_img" style="display:none;">
                <img style="width: 300px;height: 206px;" src="<?php echo $card_back; ?>">
            </div> 
	        </div><?php */ ?>
        </div>        
    </div>
   
    <div class="col">
        <p>Please be advised that <?php echo $title.' '.$name.' '.$surname; ?> is registered as a PIRB <?php echo isset($designation2[$designation2id]) ? ucwords(strtolower($designation2[$designation2id])) : '-';?> and <?php echo $permitted_text;?> permitted to issue PIRB Certificate of Compliances.</p>
        <p>Please be advised that PIRB can change the registration status without notice to the recipient of this letter. An online verification can also be made on our website www.pirb.co.za to confirm a PIRB registration.        </p>
        <p>Should you need further information regarding the above, please do not hesitate to contact us.</p>
    </div>
    <div class="col">
    	<p>Yours Faithfully,</p>
    	<img style="width: 20%; height: 10%;" src="<?php echo $signature; ?>">
    	<p>Lea Smith </p>
    	<p>For and behalf of the Plumbing Industry Registration Board</p>
    </div>
    <div>
    	<img style="width: 100%; object-fit: contain; margin:0px;" src="<?php echo imageconversion(base_url('assets/images/btm.png'));?>">
    </div>
    
</body>
</html>