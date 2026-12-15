<?php
if (!function_exists('imageconversion')) {

        function imageconversion($path){
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            return 'data:image/' . $type . ';base64,' . base64_encode($data);
        }
}
$profileDetails = $result;
$logo         = imageconversion(base_url().'assets/images/card/logo.png');
$site_logo    = imageconversion(base_url()."assets/images/pitrb-logo.png");

$spl1         = imageconversion(base_url().'assets/images/card/Solar.png');
$spl2         = imageconversion(base_url().'assets/images/card/Gas.png');
$spl3         = imageconversion(base_url().'assets/images/card/Estimator.png');
$spl4         = imageconversion(base_url().'assets/images/card/Heatpump.png');
$spl5         = imageconversion(base_url().'assets/images/card/Training_Assessor.png');
$spl6         = imageconversion(base_url().'assets/images/card/Arbitrator.png');
$backcard     = imageconversion(base_url()."assets/images/card/back-card/Above-Ground-Drainage-Icon.png");
$backcard1    = imageconversion(base_url()."assets/images/card/back-card/Below-Ground-Drainage-Icon.png");
$backcard2    = imageconversion(base_url()."assets/images/card/back-card/Cold-Water-Icon.png");
$backcard3    = imageconversion(base_url()."assets/images/card/back-card/Drainage-Icon.png");
$backcard4    = imageconversion(base_url()."assets/images/card/back-card/Gas.png");
$backcard5    = imageconversion(base_url()."assets/images/card/back-card/Heatpump.png");
$backcard6    = imageconversion(base_url()."assets/images/card/back-card/Hot-Water-Icon.png");
$backcard7    = imageconversion(base_url()."assets/images/card/back-card/Rainwater-Disposal-Icon.png");
$backcard8    = imageconversion(base_url()."assets/images/card/back-card/Solar.png");
$backcard9    = imageconversion(base_url()."assets/images/card/back-card/Water-Energy-Efficiency-Icon.png");

$plumber_userid    = (isset($profileDetails['id']) && $profileDetails['id'] !='') ? $profileDetails['id'] : '';
$plumber_name      = (isset($profileDetails['name']) && $profileDetails['name'] !='') ? $profileDetails['name'] : '';
$plumber_surname   = (isset($profileDetails['surname']) && $profileDetails['surname'] !='') ? $profileDetails['surname'] : '';
$reg_no            = (isset($profileDetails['registration_no']) && $profileDetails['registration_no'] !='') ? $profileDetails['registration_no'] : '';
$registration_date = (isset($profileDetails['registration_date']) && $profileDetails['registration_date']!='1970-01-01') ? date('d-m-Y', strtotime($profileDetails['registration_date'])) : '';
$renewal_date    = (isset($profileDetails['expirydate']) &&  $profileDetails['expirydate']!='1970-01-01') ? date('d-m-Y', strtotime($profileDetails['expirydate'])) : '';
$plumber_specialisations = (isset($profileDetails['specialisations']) && $profileDetails['specialisations']!='') ? array_filter(explode(',', $profileDetails['specialisations'])) : '';
$plumber_designation    = (isset($profileDetails['designation']) && $profileDetails['designation'] > 0) ? $this->config->item('designation2')[$profileDetails['designation']] : '';
$plumner_designation_id = $profileDetails['designation'];
$year_of_qualification  = (isset($profileDetails['qualification_year']) && $profileDetails['qualification_year'] !='') ? $profileDetails['qualification_year'] : '';
$plumber_status_id      = (isset($profileDetails['plumberstatus']) && $profileDetails['plumberstatus'] !='') ? $profileDetails['plumberstatus'] : '';

if($plumber_status_id=='7' && $pagetype=='profile'){

           $plumber_status_id       = '1';
}

$plumber_status        = (isset($plumber_status_id) && $plumber_status_id !='') ? $this->config->item('plumberstatus')[$plumber_status_id] : '';
// Physical Address
$physicaladdress        = (isset($profileDetails['physicaladdress']) && $profileDetails['physicaladdress']!='') ? explode('@-@', $profileDetails['physicaladdress']) : [];


if(isset($physicaladdress[4]) && $physicaladdress[4] !='')
{
    $cityname   =   $this->Managearea_Model->getListCity('row', ['id' => $physicaladdress[4]]);
    $physical_city = $cityname['name'];
    $physical_province = $cityname['provincename'];

}
else{
    $physical_city = '';
    $physical_province = '';
}

if(isset($physicaladdress[3]) && $physicaladdress[3] !='')
{
    $suburbname =   $this->Managearea_Model->getListSuburb('row', ['id' => $physicaladdress[3]]);
    $physical_suburb = $suburbname['name'];
}
else{
    $physical_suburb = '';
}

$physical_addr_id       = isset($physicaladdress[0]) ? $physicaladdress[0] : '';
$physical_address       = (isset($physicaladdress[2]) && $physicaladdress[2] !='') ? $physicaladdress[2] : '-';
$physical_suburb_id     = (isset($physicaladdress[3]) && $physicaladdress[3] !='') ? $physicaladdress[3] : '-';
$physical_city_id       = (isset($physicaladdress[4]) && $physicaladdress[4] !='') ? $physicaladdress[4] : '-';
$physical_province_id   = (isset($physicaladdress[5]) && $physicaladdress[5] !='') ? $physicaladdress[5] : '-';
$physical_postalcode    = (isset($physicaladdress[6]) && $physicaladdress[6] !='') ? $physicaladdress[6] : '-';

// Postal Address
$postaladdress          = (isset($profileDetails['postaladdress']) && $profileDetails['postaladdress']!='') ? explode('@-@', $profileDetails['postaladdress']) : [];

if(isset($postaladdress[4]) && $postaladdress[4] !='')
{
    $postal_cityname   =   $this->Managearea_Model->getListCity('row', ['id' => $postaladdress[4]]);
    $postal_city       = $postal_cityname['name'];
    $postal_province   = $postal_cityname['provincename'];

}
else{
    $postal_city       = '-';
    $postal_province   = '-';
}

if(isset($postaladdress[3]) && $postaladdress[3] !='')
{
    $postal_suburbname =   $this->Managearea_Model->getListSuburb('row', ['id' => $postaladdress[3]]);
    $postal_suburb     = $postal_suburbname['name'];
}
else{
    $postal_suburb = '';
}

$postal_addr_id       = isset($postaladdress[0]) ? $postaladdress[0] : '';
$postal_address       = (isset($postaladdress[2]) && $postaladdress[2] !='') ? $postaladdress[2] : '-';
$postal_suburb_id     = (isset($postaladdress[3]) && $postaladdress[3] !='') ? $postaladdress[3] : '-';
$postal_city_id       = (isset($postaladdress[4]) && $postaladdress[4] !='') ? $postaladdress[4] : '-';
$postal_province_id   = (isset($postaladdress[5]) && $postaladdress[5] !='') ? $postaladdress[5] : '-';
$postal_postalcode    = (isset($postaladdress[6]) && $postaladdress[6] !='') ? $postaladdress[6] : '-';

// Billing Address
$billingaddress       = (isset($profileDetails['billingaddress']) && $profileDetails['billingaddress']!='') ? explode('@-@', $profileDetails['billingaddress']) : [];

if(isset($billingaddress[4]) && $billingaddress[4] !='')
{
    $billing_cityname   =   $this->Managearea_Model->getListCity('row', ['id' => $billingaddress[4]]);
    $billing_city       = $billing_cityname['name'];
    $billing_province   = $billing_cityname['provincename'];

}
else{
    $billing_city       = '-';
    $billing_province   = '-';
}

if(isset($billingaddress[3]) && $billingaddress[3] !='')
{
    $billing_suburbname = $this->Managearea_Model->getListSuburb('row', ['id' => $billingaddress[3]]);
    $billing_suburb     = $billing_suburbname['name'];
}
else{
    $billing_suburb = '-';
}

$billing_addr_id       = isset($billingaddress[0]) ? $billingaddress[0] : '';
$billing_address       = (isset($billingaddress[2]) && $billingaddress[2] !='') ? $billingaddress[2] : '-';
$billing_suburb_id     = (isset($billingaddress[3]) && $billingaddress[3] !='') ? $billingaddress[3] : '-';
$billing_city_id       = (isset($billingaddress[4]) && $billingaddress[4] !='') ? $billingaddress[4] : '-';
$billing_province_id   = (isset($billingaddress[5]) && $billingaddress[5] !='') ? $billingaddress[5] : '-';
$billing_postalcode    = (isset($billingaddress[6]) && $billingaddress[6] !='') ? $billingaddress[6] : '-';

// Billing Details
$billing_name           = (isset($profileDetails['company_name']) && $profileDetails['company_name'] !='') ? $profileDetails['company_name'] : '-';
$billing_reg_no         = (isset($profileDetails['reg_no']) && $profileDetails['reg_no'] !='') ? $profileDetails['reg_no'] : '-';
$billing_vat_no         = (isset($profileDetails['vat_no']) && $profileDetails['vat_no'] !='') ? $profileDetails['vat_no'] : '-';
$billing_email          = (isset($profileDetails['billing_email']) && $profileDetails['billing_email'] !='') ? $profileDetails['billing_email'] : '-';
$billing_contact_no     = (isset($profileDetails['billing_contact']) && $profileDetails['billing_contact'] !='') ? $profileDetails['billing_contact'] : '-';
// Employment Details
if(isset($profileDetails['employment_details']) && $profileDetails['employment_details'] == 1)
{
    $employment_status  = 'Employed';
}
else if(isset($profileDetails['employment_details']) && $profileDetails['employment_details'] == 2)
{
    $employment_status  = 'Unemployed';
}
else{
    $employment_status  = '-';
}

// Personal Details
$title                  = (isset($profileDetails['title']) && $profileDetails['title'] !='') ? $this->config->item('titlesign')[$profileDetails['title']] : '-';
$plumber_dob            = isset($profileDetails['dob'])  && $profileDetails['dob']!='1970-01-01' ? date('d-m-Y', strtotime($profileDetails['dob'])) : '-';
$plumber_gender         = (isset($profileDetails['gender']) && $profileDetails['gender'] !='') ? $this->config->item('gender')[$profileDetails['gender']] : '-';
$plumber_racial         = (isset($profileDetails['racial']) && $profileDetails['racial'] !='') ? $this->config->item('racial')[$profileDetails['racial']] : '-';
$plumber_south_african_nationality = (isset($profileDetails['nationality']) && $profileDetails['nationality'] !='') ? $this->config->item('yesno')[$profileDetails['nationality']] : '-';
$plumber_idcard         = (isset($profileDetails['idcard']) && $profileDetails['idcard'] !='') ? $profileDetails['idcard'] : '-';
$plumber_othernationality = (isset($profileDetails['othernationality']) && $profileDetails['othernationality'] !='') ? $this->config->item('othernationality')[$profileDetails['othernationality']] : '-';
$plumber_disability     = (isset($profileDetails['disability']) && $profileDetails['disability'] > 0) ? $this->config->item('disability')[$profileDetails['disability']] : '-';
$plumber_homelanguage   = (isset($profileDetails['homelanguage']) && $profileDetails['homelanguage'] !='') ? $this->config->item('homelanguage')[$profileDetails['homelanguage']] : '-';
$plumber_citizen        = (isset($profileDetails['citizen']) && $profileDetails['citizen'] !='') ? $this->config->item('citizen')[$profileDetails['citizen']] : '-';
$plumber_mobilephone    = (isset($profileDetails['mobile_phone']) && $profileDetails['mobile_phone'] !='') ? $profileDetails['mobile_phone'] : '-';
$plumber_email          = (isset($profileDetails['email']) && $profileDetails['email'] !='') ? $profileDetails['email'] : '-';

$plumber_homephone      = (isset($profileDetails['home_phone']) && $profileDetails['home_phone'] !='') ? $profileDetails['home_phone'] : '-';
$plumber_alternative_email = (isset($profileDetails['email2']) && $profileDetails['email2'] !='') ? $profileDetails['email2'] : '-';
$plumber_workphone      = (isset($profileDetails['work_phone']) && $profileDetails['work_phone'] !='') ? $profileDetails['work_phone'] : '-';
$plumber_alternative_phone = (isset($profileDetails['mobile_phone2']) && $profileDetails['mobile_phone2'] !='') ? $profileDetails['mobile_phone2'] : '-';
$plumber_company        = (isset($profileDetails['company_details']) && $profileDetails['company_details'] !='') ? $company[$profileDetails['company_details']] : 'Unemployed';

// Plumber Image
$plumber_image          = isset($profileDetails['file2']) ? $profileDetails['file2'] : '';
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

// Qualification Skill
if(isset($profileDetails['skills']) && $profileDetails['skills'] !='')
{
    $plumberQualifications = (isset($profileDetails['skills']) && $profileDetails['skills'] !='') ? explode('@@@', $profileDetails['skills']) : '-';
    $qulificatinType       = (isset($plumberQualifications[4]) && $plumberQualifications[4] !='') ? $this->config->item('qualificationtype')[$plumberQualifications[4]] : '-';
    $certificate_no        = (isset($plumberQualifications[3]) && $plumberQualifications[3] !='') ? $plumberQualifications[3] : '-';
    $qualificationDate     = (isset($plumberQualifications[2]) && $plumberQualifications[2] !='') ?  date('d-m-Y', strtotime($plumberQualifications[2])) : '-';
    $qualificationRoute    = (isset($plumberQualifications[16]) && $plumberQualifications[16] !='') ? $plumberQualifications[16] : '-';

}
else{
    $plumberQualifications = '-';
    $qulificatinType       = '-';
    $certificate_no        = '-';
    $qualificationDate     = '-';
    $qualificationRoute    = '-';
}
// ID Card

$roletype               = isset($roletype) ? $roletype : '';
$approval_status        = isset($profileDetails['approval_status']) ? $profileDetails['approval_status'] : '';
$plumberstatusid        = isset($result['plumberstatus']) ? $result['plumberstatus'] : '';

$backCardTitle = '';

if ($plumber_designation == 'Learner Plumber') {
    $plumber_icon  = imageconversion(base_url().'assets/images/card/Learner_plumber.png');
    $card_bg_color = '#009b00';
    $backCardTitle = "";
}elseif($plumber_designation == 'Technical Assistant'){
    $plumber_icon = imageconversion(base_url().'assets/images/card/Technical_Assistant.png');
    $card_bg_color = '#00f';
    $backCardTitle = "";
}elseif($plumber_designation == 'Technical Operator'){
    $plumber_icon = imageconversion(base_url().'assets/images/card/Technical_Operator.png');
    $card_bg_color = '#800080';
    $backCardTitle = "This card holder is technically proficient and declared competent in the following categories:";
}elseif($plumber_designation == 'Licensed Plumber'){
    $plumber_icon = imageconversion(base_url().'assets/images/card/licensed_plumber.png');
    $card_bg_color = '#e80000';
    $backCardTitle = "This card holder is only entitled to purchase and issue Plumbing COC's for the following categories of plumbing and plumbing specialisations";
}elseif($plumber_designation == 'Registered Plumber'){
    $plumber_icon = imageconversion(base_url().'assets/images/card/licensed_plumber.png');
    $card_bg_color = '#804000';
    $backCardTitle = "This card holder is only entitled to purchase and issue Plumbing COC's for the following categories of plumbing and plumbing specialisations";
}elseif($plumber_designation == 'Master Plumber'){
    $plumber_icon = imageconversion(base_url().'assets/images/card/Master-plumber.png');
    $card_bg_color = '#ff8000';
    $backCardTitle = "This card holder is only entitled to purchase and issue Plumbing COC's for the following categories of plumbing and plumbing specialisations";
}
else
{
    $plumber_icon = imageconversion(base_url().'assets/images/card/Learner_plumber.png');
    $card_bg_color = '#009b00';
}

$AboveGroundDrainageIcon = imageconversion(base_url()."assets/images/card/back-card/Above-Ground-Drainage-Icon.png");
$BelowGroundDrainageIcon = imageconversion(base_url()."assets/images/card/back-card/Below-Ground-Drainage-Icon.png");
$ColdWaterIcon           = imageconversion(base_url()."assets/images/card/back-card/Cold-Water-Icon.png");
$DrainageIcon            = imageconversion(base_url()."assets/images/card/back-card/Drainage-Icon.png");
$Gas                     = imageconversion(base_url()."assets/images/card/back-card/Gas.png");
$Heatpump                = imageconversion(base_url()."assets/images/card/back-card/Heatpump.png");
$HotWaterIcon            = imageconversion(base_url()."assets/images/card/back-card/Hot-Water-Icon.png");
$RainwaterDisposalIcon   = imageconversion(base_url()."assets/images/card/back-card/Rainwater-Disposal-Icon.png");
$Solar                   = imageconversion(base_url()."assets/images/card/back-card/Solar.png");
$WaterEnergyEfficiencyIcon = imageconversion(base_url()."assets/images/card/back-card/Water-Energy-Efficiency-Icon.png");


$cardcolor = ['1' => 'learner_plumber', '2' => 'technical_assistant', '3' => 'technical_operator', '4' => 'licensed_plumber', '5' => 'qualified_plumber', '6' => 'master_plumber'];

?>


<table id="id_Card" width="100%" height="100" class="front--card--design">
                                    <tbody>
                                        <tr>
                                            <td class="logo_content">
                                                <img class="id_logo" src="<?php echo $site_logo; ?>">
                                                <p class="register-num">Reg No: <?php echo $reg_no; ?></p>
                                                <p class="rene-date">Renewal Date: <?php echo $renewal_date; ?></p>
                                            </td>
                                            <td class="profile_content">
                                                <!-- class="id_admin" -->
                                                <img  style=" width: 66%;
    margin-bottom: 10px;border: 2px solid;border-color: <?php echo $card_bg_color; ?>" id="idcardPlumberImage" src="<?php echo $photoidimg; ?>">


                                                <p class="user_name"><?php echo $plumber_name.' '.$plumber_surname; ?></p>
                                            </td>
                                        </tr>
                                        <!-- class="add_idcard_color" -->
                                        <tr style="height: 27px !important;background-color:<?php echo $card_bg_color; ?>">
                                            <td colspan="2">
                                                <div class="idcard_icon">
                                                    <img class="plum_lic" src="<?php echo $plumber_icon; ?>">
                                                </div>
                                                <div class="idcard--name">
                                                    <p class="license"><?php echo $plumber_designation; ?></p>
                                                </div>                   
                                            </td>
                                                
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="card_back">
                                    <div class="card_content">
                                        <div class="content_top">
                                            <div class="item_title">
                                                <p class="title"><?php echo $backCardTitle;?></p>
                                            </div>
                                            <div class="item_list">
                                                <div class="list_1">
                                                    <?php if($plumner_designation_id == 6 || $plumner_designation_id == 5 || $plumner_designation_id == 4){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $AboveGroundDrainageIcon; ?>">
                                                        </span>
                                                        <span class="list_text">Above Ground Drainage</span>
                                                    </div>
                                                    <?php } ?>
                                                    <?php if($plumner_designation_id == 6 || $plumner_designation_id == 5 || $plumner_designation_id == 4){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $BelowGroundDrainageIcon; ?>">
                                                        </span>
                                                        <span class="list_text">Below Ground Drainage</span>
                                                    </div>
                                                    <?php } ?>
                                                    <?php if($plumner_designation_id == 6 || $plumner_designation_id == 5 || $plumner_designation_id == 4){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $RainwaterDisposalIcon; ?>">
                                                        </span>
                                                        <span class="list_text">Rain Water Drainage</span>
                                                    </div>
                                                    <?php } ?>
                                                    <?php if($plumner_designation_id == 6 || $plumner_designation_id == 5 || $plumner_designation_id == 4 || $plumner_designation_id == 3){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $ColdWaterIcon; ?>">
                                                        </span>
                                                        <span class="list_text">Cold Water</span>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="list_2">
                                                    <?php if($plumner_designation_id == 6 || $plumner_designation_id == 5 || $plumner_designation_id == 4 || $plumner_designation_id == 3){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $HotWaterIcon; ?>">
                                                        </span>
                                                        <span class="list_text">Hot Water</span>
                                                    </div>
                                                     <?php } ?>

                                                     <?php if($plumner_designation_id == 3 ){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $WaterEnergyEfficiencyIcon; ?>">
                                                        </span>
                                                        <span class="list_text">Water Energy Efficiency</span>
                                                    </div>
                                                     <?php } ?>

                                                     
                                                     <?php if($plumner_designation_id == 6){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $Solar; ?>">
                                                        </span>
                                                        <span class="list_text">Solar Water Heating</span>
                                                    </div>
                                                    <?php } ?>
                                                    <?php if($plumner_designation_id == 6){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $Heatpump; ?>">
                                                        </span>
                                                        <span class="list_text">Heat Pumps</span>
                                                    </div>
                                                    <?php } ?>
                                                    <?php if($plumner_designation_id == 6){ ?>
                                                    <div class="list_content">
                                                        <span class="list_img">
                                                            <img src="<?php echo $Gas; ?>">
                                                        </span>
                                                        <span class="list_text">Gas</span>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content_bottom">
                                            <div class="emp_detail">
                                                <div class="details">
                                                    <span class="name">Current Employer</span>
                                                    <span class="role"><?php echo $plumber_company; ?></span>
                                                </div>
                                                <div class="verification">
                                                    <p>Lost or Found 086174727555</p>
                                                    <p>Verification can be done via www.pirb.co.za</p>
                                                </div>
                                            </div>
                                            <div class="Specialisation">
                                                <p>Specialisations</p>
                                                <ul>
                                                    
                                                 <?php
                                                        if(!empty($specialisations))
                                                        {
                                                            foreach ($specialisations as $key => $specialisation) { 

                                                                if(isset($plumber_specialisations) && $plumber_specialisations !='')
                                                                { ?>
                                                                    
                                                                    <li><?php echo (in_array($key, $plumber_specialisations)) ? $specialisation : ''; ?></li>
                                                          <?php } ?>

                                                            <?php }
                                                        }
                                                    ?>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card_footer" style="position: relative;background-color: <?php echo $card_bg_color; ?>; width: 10%;">
                                        <span class="master_plumb"><?php echo $plumber_designation; ?></span>
                                    </div>
                                </div>