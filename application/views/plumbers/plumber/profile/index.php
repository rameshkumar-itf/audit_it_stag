<?php
if (!function_exists('imageconversion')) {

    function imageconversion($path)
    {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}
$logo         = imageconversion(base_url() . 'assets/images/card/logo.png');
$site_logo    = imageconversion(base_url() . "assets/images/pitrb-logo.png");

$spl1         = imageconversion(base_url() . 'assets/images/card/Solar.png');
$spl2         = imageconversion(base_url() . 'assets/images/card/Gas.png');
$spl3         = imageconversion(base_url() . 'assets/images/card/Estimator.png');
$spl4         = imageconversion(base_url() . 'assets/images/card/Heatpump.png');
$spl5         = imageconversion(base_url() . 'assets/images/card/Training_Assessor.png');
$spl6         = imageconversion(base_url() . 'assets/images/card/Arbitrator.png');
$backcard     = imageconversion(base_url() . "assets/images/card/back-card/Above-Ground-Drainage-Icon.png");
$backcard1    = imageconversion(base_url() . "assets/images/card/back-card/Below-Ground-Drainage-Icon.png");
$backcard2    = imageconversion(base_url() . "assets/images/card/back-card/Cold-Water-Icon.png");
$backcard3    = imageconversion(base_url() . "assets/images/card/back-card/Drainage-Icon.png");
$backcard4    = imageconversion(base_url() . "assets/images/card/back-card/Gas.png");
$backcard5    = imageconversion(base_url() . "assets/images/card/back-card/Heatpump.png");
$backcard6    = imageconversion(base_url() . "assets/images/card/back-card/Hot-Water-Icon.png");
$backcard7    = imageconversion(base_url() . "assets/images/card/back-card/Rainwater-Disposal-Icon.png");
$backcard8    = imageconversion(base_url() . "assets/images/card/back-card/Solar.png");
$backcard9    = imageconversion(base_url() . "assets/images/card/back-card/Water-Energy-Efficiency-Icon.png");

$plumber_userid        = (isset($result['id']) && $result['id'] != '') ? $result['id'] : '';
$plumber_name          = (isset($result['name']) && $result['name'] != '') ? $result['name'] : '';
$plumber_surname       = (isset($result['surname']) && $result['surname'] != '') ? $result['surname'] : '';
$reg_no                = (isset($result['registration_no']) && $result['registration_no'] != '') ? $result['registration_no'] : '';

$usersdetailid         = isset($result['usersdetailid']) ? $result['usersdetailid'] : '';
$usersplumberid     = isset($result['usersplumberid']) ? $result['usersplumberid'] : '';

$registration_date     = (isset($result['registration_date']) && $result['registration_date'] != '1970-01-01') ? date('d/m/Y', strtotime($result['registration_date'])) : '';

$renewal_date        = (isset($result['expirydate']) &&  $result['expirydate'] != '1970-01-01') ? date('d/m/Y', strtotime($result['expirydate'])) : '';

$plumber_specialisations     = (isset($result['specialisations']) && $result['specialisations'] != '') ? array_filter(explode(',', $result['specialisations'])) : '';

$plumber_designation        = (isset($result['designation']) && $result['designation'] > 0) ? $this->config->item('designation2')[$result['designation']] : '';

$year_of_qualification      = (isset($result['qualification_year']) && $result['qualification_year'] != '') ? $result['qualification_year'] : '';

$plumber_status_id          = (isset($result['plumberstatus']) && $result['plumberstatus'] != '') ? $result['plumberstatus'] : '';

if ($plumber_status_id == '7' && $pagetype == 'profile') {

    $plumber_status_id       = '1';
}

$plumber_status            = (isset($plumber_status_id) && $plumber_status_id != '') ? $this->config->item('plumberstatus')[$plumber_status_id] : '';
// Physical Address
$physicaladdress        = (isset($result['physicaladdress']) && $result['physicaladdress'] != '') ? explode('@-@', $result['physicaladdress']) : [];

// print_r($physicaladdress);
// exit;

$physical_city         = (isset($physicaladdress[5]) && $physicaladdress[5] != '') ? $city[$physicaladdress[5]] : '';
$physical_province  = (isset($physicaladdress[6]) && $physicaladdress[6] != '') ? $province[$physicaladdress[6]] : '';
$physical_suburb     = (isset($physicaladdress[4]) && $physicaladdress[4] != '') ? $suburb[$physicaladdress[4]] : '';

$physical_addr_id       = isset($physicaladdress[0]) ? $physicaladdress[0] : '';
$physical_address       = (isset($physicaladdress[2]) && $physicaladdress[2] != '') ? $physicaladdress[2] : '';
$house1                  = isset($physicaladdress[3]) ? $physicaladdress[3] : '';
$physical_suburb_id     = (isset($physicaladdress[4]) && $physicaladdress[4] != '') ? $physicaladdress[4] : '';
$suburb1                = isset($physicaladdress[4]) ? $physicaladdress[4] : '';
$physical_city_id       = (isset($physicaladdress[5]) && $physicaladdress[5] != '') ? $physicaladdress[5] : '';
$city1                  = isset($physicaladdress[5]) ? $physicaladdress[5] : '';
$physical_province_id   = (isset($physicaladdress[6]) && $physicaladdress[6] != '') ? $physicaladdress[6] : '';
$province1              = isset($physicaladdress[6]) ? $physicaladdress[6] : '';
$physical_postalcode    = (isset($physicaladdress[7]) && $physicaladdress[7] != '') ? $physicaladdress[7] : '';

// Postal Address
$postaladdress          = (isset($result['postaladdress']) && $result['postaladdress'] != '') ? explode('@-@', $result['postaladdress']) : [];

$postal_city         = (isset($postaladdress[5]) && $postaladdress[5] != '') ? $city[$postaladdress[5]] : '';
$postal_province      = (isset($postaladdress[6]) && $postaladdress[6] != '') ? $province[$postaladdress[6]] : '';
$postal_suburb         = (isset($postaladdress[4]) && $postaladdress[4] != '') ? $suburb[$postaladdress[4]] : '';

$postal_addr_id           = isset($postaladdress[0]) ? $postaladdress[0] : '';
$postal_address           = (isset($postaladdress[2]) && $postaladdress[2] != '') ? $postaladdress[2] : '';
$house2                   = isset($postaladdress[3]) ? $postaladdress[3] : '';
$postal_suburb_id         = (isset($postaladdress[4]) && $postaladdress[4] != '') ? $postaladdress[4] : '';
$suburb2                  = isset($postaladdress[4]) ? $postaladdress[4] : '';
$postal_city_id           = (isset($postaladdress[5]) && $postaladdress[5] != '') ? $postaladdress[5] : '';
$city2                    = isset($postaladdress[5]) ? $postaladdress[5] : '';
$postal_province_id       = (isset($postaladdress[6]) && $postaladdress[6] != '') ? $postaladdress[6] : '';
$province2                = isset($postaladdress[6]) ? $postaladdress[6] : '';

$postal_postalcode        = (isset($postaladdress[7]) && $postaladdress[7] != '') ? $postaladdress[7] : '';

// Billing Address
$billingaddress           = (isset($result['billingaddress']) && $result['billingaddress'] != '') ? explode('@-@', $result['billingaddress']) : [];

$postal_city         = (isset($billingaddress[5]) && $billingaddress[5] != '') ? $city[$billingaddress[5]] : '';
$postal_province      = (isset($billingaddress[6]) && $billingaddress[6] != '') ? $province[$billingaddress[6]] : '';
$postal_suburb         = (isset($billingaddress[4]) && $billingaddress[4] != '') ? $suburb[$billingaddress[4]] : '';

$billing_addr_id           = isset($billingaddress[0]) ? $billingaddress[0] : '';
$billing_address           = (isset($billingaddress[2]) && $billingaddress[2] != '') ? $billingaddress[2] : '';
$house3                    = isset($billingaddress[3]) ? $billingaddress[3] : '';
$billing_suburb_id         = (isset($billingaddress[4]) && $billingaddress[4] != '') ? $billingaddress[4] : '';
$suburb3                   = isset($billingaddress[4]) ? $billingaddress[4] : '';
$billing_city_id           = (isset($billingaddress[5]) && $billingaddress[5] != '') ? $billingaddress[5] : '';
$city3                     = isset($billingaddress[5]) ? $billingaddress[5] : '';
$billing_province_id       = (isset($billingaddress[6]) && $billingaddress[6] != '') ? $billingaddress[6] : '';
$province3                 = isset($billingaddress[6]) ? $billingaddress[6] : '';
$billing_postalcode        = (isset($billingaddress[7]) && $billingaddress[7] != '') ? $billingaddress[7] : '';

// Billing Details
$billing_name           = (isset($result['company_name']) && $result['company_name'] != '') ? $result['company_name'] : '';
$billing_reg_no         = (isset($result['reg_no']) && $result['reg_no'] != '') ? $result['reg_no'] : '';
$billing_vat_no         = (isset($result['vat_no']) && $result['vat_no'] != '') ? $result['vat_no'] : '';
$billing_email          = (isset($result['billing_email']) && $result['billing_email'] != '') ? $result['billing_email'] : '';
$billing_contact_no     = (isset($result['billing_contact']) && $result['billing_contact'] != '') ? $result['billing_contact'] : '';
// Employment Details
if (isset($result['employment_details']) && $result['employment_details'] == 1) {
    $employment_status  = 'Employed';
} else if (isset($result['employment_details']) && $result['employment_details'] == 2) {
    $employment_status  = 'Unemployed';
} else {
    $employment_status  = '-';
}

// Personal Details
$title                  = (isset($result['title']) && $result['title'] != '') ? $this->config->item('titlesign')[$result['title']] : '-';
$plumber_dob            = isset($result['dob'])  && $result['dob'] != '1970-01-01' ? date('d/m/Y', strtotime($result['dob'])) : '-';
$plumber_gender         = (isset($result['gender']) && $result['gender'] != '') ? $this->config->item('gender')[$result['gender']] : '-';
$plumber_racial         = (isset($result['racial']) && $result['racial'] != '') ? $this->config->item('racial')[$result['racial']] : '-';
// $plumber_south_african_nationality = (isset($result['nationality']) && $result['nationality'] != '') ? $this->config->item('yesno')[$result['nationality']] : '-';

// $plumber_othernationality = (isset($result['othernationality']) && $result['othernationality'] != '') ? $this->config->item('othernationality')[$result['othernationality']] : '-';

// $otheridcard            = (isset($result['otheridcard']) &&  $result['otheridcard'] != '') ? $result['otheridcard'] : '-';

// $plumber_idcard         = (isset($result['idcard']) && $result['idcard'] != '' && $plumber_south_african_nationality == 'Yes') ? $result['idcard'] : $otheridcard;

// $plumber_idcardTitle       = (isset($result['idcard']) && $result['idcard'] != '' && $plumber_south_african_nationality == 'Yes') ? 'ID Number' : 'Alternative ID Card';

$plumber_south_african_nationality = (isset($result['nationality']) && $result['nationality'] !== '') ? ((string)$result['nationality'] === '0' ? 'Yes' : 'No') : '-';

$plumber_idcard = (isset($result['idcard']) && $result['idcard'] != '') ? $result['idcard'] : '-';

$plumber_disability     = (isset($result['disability']) && $result['disability'] > 0) ? $this->config->item('disability')[$result['disability']] : '-';
$plumber_homelanguage   = (isset($result['homelanguage']) && $result['homelanguage'] != '') ? $this->config->item('homelanguage')[$result['homelanguage']] : '-';
$plumber_citizen        = (isset($result['citizen']) && $result['citizen'] != '') ? $this->config->item('citizen')[$result['citizen']] : '-';
$plumber_mobilephone    = (isset($result['mobile_phone']) && $result['mobile_phone'] != '') ? $result['mobile_phone'] : '-';
$plumber_email          = (isset($result['email']) && $result['email'] != '') ? $result['email'] : '-';

$plumber_homephone      = (isset($result['home_phone']) && $result['home_phone'] != '') ? $result['home_phone'] : '-';
$plumber_alternative_email = (isset($result['email2']) && $result['email2'] != '') ? $result['email2'] : '';
$plumber_workphone      = (isset($result['work_phone']) && $result['work_phone'] != '') ? $result['work_phone'] : '-';
$plumber_alternative_phone = (isset($result['mobile_phone2']) && $result['mobile_phone2'] != '') ? $result['mobile_phone2'] : '-';
$plumber_company        = (isset($result['company_details']) && $result['company_details'] != '') ? $company[$result['company_details']] : 'Unemployed';
$registrationcard       = isset($result['registration_card']) ? $result['registration_card'] : '';
$deliverycardid         = isset($result['delivery_card']) ? $result['delivery_card'] : '';

$is_postal_same_as_physical = (isset($result['is_postal_same_as_physical']) && ($result['is_postal_same_as_physical'] == '1')) ? $result['is_postal_same_as_physical'] : '';

$is_billing_same_as_physical  = (isset($result['is_billing_same_as_physical']) && ($result['is_billing_same_as_physical'] == '1')) ? $result['is_billing_same_as_physical'] : '';

// Plumber Image
$plumber_image          = isset($result['file2']) ? $result['file2'] : '-';
$filepath               = base_url() . 'assets/uploads/plumber/' . $plumber_userid . '/';
$profileimg             = base_url() . 'assets/images/profile.jpg';
$pdfimg                 = base_url() . 'assets/images/pdf.png';
if ($plumber_image != '') {

    $explodefile2   = explode('.', $plumber_image);
    $extfile2       = array_pop($explodefile2);
    $photoidimg     = (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath . $plumber_image;
    $photoidurl     = $filepath . $plumber_image;
} else {

    $photoidimg     = $profileimg;
    $photoidurl     = 'javascript:void(0);';
}

// Qualification Skill
if (isset($result['skills']) && $result['skills'] != '') {
    $plumberQualifications = (isset($result['skills']) && $result['skills'] != '') ? explode('@@@', $result['skills']) : '';
    $qulificatinType       = (isset($plumberQualifications[4]) && $plumberQualifications[4] != '') ? $this->config->item('qualificationtype')[$plumberQualifications[4]] : '';
    $certificate_no        = (isset($plumberQualifications[3]) && $plumberQualifications[3] != '') ? $plumberQualifications[3] : '';
    $qualificationDate     = (isset($plumberQualifications[2]) && $plumberQualifications[2] != '') ?  date('d/m/Y', strtotime($plumberQualifications[2])) : '';
    $qualificationRoute    = (isset($plumberQualifications[16]) && $plumberQualifications[16] != '') ? $plumberQualifications[16] : '';
} else {
    $plumberQualifications = '';
    $qulificatinType       = '';
    $certificate_no        = '';
    $qualificationDate     = '';
    $qualificationRoute    = '';
}

$skill_html = '';
if (isset($result['skills']) && $result['skills'] != '') {
    $skills                 = isset($result['skills']) ? array_filter(explode('@-@', $result['skills'])) : [];
    foreach ($skills as $skillset) {
        $skill = explode('@@@', $skillset);

        $skill_html .= '<tr class=" m-0" id="skill_' . (isset($skill[0]) ? $skill[0] : '') . '">';
        $skill_html .= '<td class=""><div class="truncate"><div class="truncate-content"><span class="certificateno">' . (isset($skill[3]) ? $skill[3] : '') . '</span></div></div></td>';
        $skill_html .= '<td class=""><div class="truncate"><div class="truncate-content"><span class="qc-route">' . (isset($skill[8]) ? $skill[8] : '') . '</span></div></div></td>';
        $skill_html .= '<td class=""><div class="truncate"><div class="truncate-content"><span class="qc-route">' . (isset($skill[8]) ? $skill[8] : '') . '</span></div></div></td>';
        $skill_html .= '<td class=""><div class="truncate"><div class="truncate-content"><span class="date">' . (isset($skill[2]) ? date('d/m/Y', strtotime($skill[2])) : '') . '</span></div></div></td>';
        $skill_html .= '<td class=""><div class="truncate"><div class="truncate-content"><span class="view_skill secondary--btn" data-content="' . $skillset . '" data-item="' . (isset($skill[0]) ? $skill[0] : '') . '" >View Qualification</span></div></div></td>';
        $skill_html .= '</tr>';
    }
} else {
    $skill_html .= '<tr class="row m-0"><td class="col-md-12"><div class="truncate"><div class="truncate-content">No Record Found</div></div></td></tr>';
}
// ID Card
$roletype               = isset($roletype) ? $roletype : '';
$approval_status        = isset($result['approval_status']) ? $result['approval_status'] : '';
$plumberstatusid        = isset($result['plumberstatus']) ? $result['plumberstatus'] : '';

if ($plumber_designation == 'Learner Plumber') {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/Learner_plumber.png');
    $card_bg_color = '#009b00';
} elseif ($plumber_designation == 'Technical Assistant') {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/Technical_Assistant.png');
    $card_bg_color = '#00f';
} elseif ($plumber_designation == 'Technical Operator') {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/Technical_Operator.png');
    $card_bg_color = '#800080';
} elseif ($plumber_designation == 'Licensed Plumber') {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/licensed_plumber.png');
    $card_bg_color = '#e80000';
} elseif ($plumber_designation == 'Registered Plumber') {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/licensed_plumber.png');
    $card_bg_color = '#804000';
} elseif ($plumber_designation == 'Master Plumber') {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/Master-plumber.png');
    $card_bg_color = '#ff8000';
} else {
    $plumber_icon = imageconversion(base_url() . 'assets/images/card/Learner_plumber.png');
    $card_bg_color = '#009b00';
}

$AboveGroundDrainageIcon = imageconversion(base_url() . "assets/images/card/back-card/Above-Ground-Drainage-Icon.png");
$BelowGroundDrainageIcon = imageconversion(base_url() . "assets/images/card/back-card/Below-Ground-Drainage-Icon.png");
$ColdWaterIcon           = imageconversion(base_url() . "assets/images/card/back-card/Cold-Water-Icon.png");
$DrainageIcon            = imageconversion(base_url() . "assets/images/card/back-card/Drainage-Icon.png");
$Gas                     = imageconversion(base_url() . "assets/images/card/back-card/Gas.png");
$Heatpump                = imageconversion(base_url() . "assets/images/card/back-card/Heatpump.png");
$HotWaterIcon            = imageconversion(base_url() . "assets/images/card/back-card/Hot-Water-Icon.png");
$RainwaterDisposalIcon   = imageconversion(base_url() . "assets/images/card/back-card/Rainwater-Disposal-Icon.png");
$Solar                   = imageconversion(base_url() . "assets/images/card/back-card/Solar.png");
$WaterEnergyEfficiencyIcon = imageconversion(base_url() . "assets/images/card/back-card/Water-Energy-Efficiency-Icon.png");


$cardcolor = ['1' => 'learner_plumber', '2' => 'technical_assistant', '3' => 'technical_operator', '4' => 'licensed_plumber', '5' => 'qualified_plumber', '6' => 'master_plumber'];

if ($roletype != '1' && in_array($plumberstatusid, $this->config->item('psidconfig'))) {

    if ($roletype == '3' && $approval_status == '1') {

        unset($psidconfig);
    } else {

        $psidconfig = '1';
    }
}
$disabled3 = '';
if ($roletype == '3' && $approval_status == '0') {

    $disabled1          = 'disabled';

    $disabled1array     = ['disabled' => 'disabled'];

    $disabled2          = '';

    $disabled2array     = [];



    $disablebtn         = '1';
} elseif ($roletype == '3' && $approval_status == '1') {

    $disabled1          = '';

    $disabled1array     = [];

    $disabled2          = 'disabled';

    $disabled2array     = ['disabled' => 'disabled'];
    $disabled3          = 'disabled';
} else {

    $disabled1          = '';

    $disabled1array     = [];

    $disabled2          = '';

    $disabled2array     = [];
}

?>

<?php if ($this->input->get('status') === 'success'): ?>
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-12">
                <div class="card text-center p-5 border-success">
                    <div class="card-body">
                        <div class="display-3 text-success mb-3">
                            <i class="fa fa-check-circle"></i>
                        </div>

                        <h2 class="font-weight-bold">Application Submitted Successfully!</h2>

                        <p class="lead text-muted">
                            Thank you. Your PIRB registration application has been successfully submitted,
                            and your payment has been received.
                        </p>

                        <hr class="my-4">

                        <div class="border border-info bg-light text-start p-4 mb-4">
                            <h4 class="mb-3">
                                <i class="fa fa-info-circle text-info"></i> PIRB Induction Course
                            </h4>

                            <p>
                                We remind you as part of the PIRB registration process, all applicants are
                                required to complete the PIRB induction course free of charge online in your own time.
                            </p>

                            <a href="https://www.pirb.co.za/my-courses/"
                                target="_blank"
                                class="btn btn-primary font-weight-bold">
                                Go to PIRB Induction Course
                            </a>
                        </div>

                        <p class="text-muted">
                            For assistance, email registration@pirb.co.za or contact PIRB offices on
                            0861 747 275 (Office Hrs: 8h30 to 16h00 Mon to Fri).
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <div class="">
        <div class="content123">
            <div class="edit-profile mt-4">       
                <div class="row">
                    <?php echo isset($notification1) ? $notification1 : ''; ?>
                    <div class="col-lg-4 col-lg-5 pirb" id="card1">
                        <div class="card primary--card">
                            <h3 class="title--secondary">My Profile</h3>
                            <div class="profile">
                                <div class="image">
                                    <span class="img_back">
                                        <img src="<?php echo $photoidimg; ?>" id="profile_image" class="photo_image" width="100">
                                    </span>
                                    <!-- <svg xmlns="<?php echo $photoidimg; ?>" width="82" height="82" viewBox="0 0 82 82" fill="none">
                                        <circle cx="41" cy="41" r="41" fill="#00ADED"/>
                                    </svg> -->
                                    <input type="file" name="file" id="upload_profile_image" style="display: none;" />
                                    <span class="error_class_1" id="plumber_image_error"></span>
                                </div>
                                <div class="details">
                                    <p class="name"><?php echo $plumber_name; ?></p>
                                    <p class="role"><?php echo $plumber_surname; ?></p>
                                    <div class="date-section">
                                        <div class="reg text-start">
                                            <span>Reg no:</span>
                                        </div>
                                        <div class="reg-count text-right">
                                            <span><?php echo $reg_no; ?></span>
                                        </div>
                                    </div>
                                    <div class="date-section">
                                        <div class="reg text-start">
                                            <span>Renewal:</span>
                                        </div>
                                        <div class="reg-count text-right">
                                            <span><?php echo $renewal_date; ?></span>
                                        </div>
                                    </div>
                                    <div class="date-section">
                                        <div class="reg text-start">
                                            <span>Company</span>
                                        </div>
                                        <div class="reg-count text-right">
                                            <span><?php echo $plumber_company; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="specialize">
                                <label>Specializations</label>
                                <!-- <p>Installations and Specialization</p> -->
                                <div class="row">


                                    <?php
                                    if (!empty($specialisations)) {
                                        foreach ($specialisations as $key => $specialisation) {

                                            if (isset($plumber_specialisations) && $plumber_specialisations != '') {
                                                $plumber_special = (in_array($key, $plumber_specialisations)) ? '#1F2937' : '#A9A9A9';
                                            } else {
                                                $plumber_special = '#A9A9A9';
                                            }

                                    ?>
                                            <!-- <div class="col-md-6">
                                                <ul>
                                                    <li>
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 17 17" fill="none">
                                                            <circle cx="8.5" cy="8.5" r="8" fill="#9ca3af" stroke="#D1D5DB" stroke-width="1"></circle>
                                                            <path d="M5.5 5.5 L11.5 11.5 M11.5 5.5 L5.5 11.5" stroke="#E53935" stroke-width="1.8" stroke-linecap="round"></path>
                                                        </svg>
                                                    </span>
                                                        <p><?php echo ucwords($specialisation); ?> </p>
                                                    </li>
                                                </ul>
                                            </div> -->

                                            <div class="col-md-6">
                                                <ul>
                                                    <li>
                                                        <span>
                                                            <?php if ($plumber_special === '#1F2937') { ?>
                                                                <!-- PRESENT: blue fill with grey border -->
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 17 17" fill="none">
                                                                    <circle
                                                                        cx="8.5"
                                                                        cy="8.5"
                                                                        r="8"
                                                                        fill="#0EA5E9"
                                                                        stroke="#D1D5DB"
                                                                        stroke-width="1">
                                                                    </circle>
                                                                </svg>

                                                            <?php } else { ?>
                                                                <!-- NOT PRESENT: red X -->
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 17 17" fill="none">
                                                                    <circle cx="8.5" cy="8.5" r="8"
                                                                        fill="#9CA3AF"
                                                                        stroke="#D1D5DB"
                                                                        stroke-width="1">
                                                                    </circle>

                                                                    <path d="M5.5 5.5 L11.5 11.5 M11.5 5.5 L5.5 11.5"
                                                                        stroke="#E53935"
                                                                        stroke-width="1.8"
                                                                        stroke-linecap="round" />
                                                                </svg>
                                                            <?php } ?>
                                                        </span>

                                                        <p><?php echo ucwords($specialisation); ?></p>
                                                    </li>
                                                </ul>
                                            </div>

                                    <?php }
                                    }
                                    ?>
                                </div>
                            </div>
                            <!-- <div class="current-emp">
                                <p class="my-2">Current Employer:</p>
                                <h5><?php echo $plumber_company; ?></h5>
                            </div> -->

                            <div class="details mt-1">
                                <div class="row">
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>First Registration Date</label>
                                        <p><?php echo $registration_date; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Status</label>
                                        <p class="status"><?php echo $plumber_status; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>PIRB Designation</label>
                                        <p><?php echo $plumber_designation; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Year of Qualification</label>
                                        <p><?php echo $year_of_qualification; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>ID Number</label>
                                        <p><?php echo $plumber_idcard; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Date of Birth</label>
                                        <p><?php echo $plumber_dob; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Gender</label>
                                        <p><?php echo $plumber_gender; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Racial Status</label>
                                        <p><?php echo $plumber_racial; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Disability</label>
                                        <p><?php echo $plumber_disability; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>South African Citizen?</label>
                                        <p><?php echo $plumber_south_african_nationality; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Home Language</label>
                                        <p><?php echo $plumber_homelanguage; ?></p>
                                    </div>
                                    <div class="col-md-6 col-md-5 desc">
                                        <label>Residential Status</label>
                                        <p><?php echo $plumber_citizen; ?></p>
                                    </div>
                                </div>
                            </div>

                            <button class="apply mt-3 ms-auto"><a href="<?php echo base_url(); ?>assets/uploads/edit_profile_PDF/request_change_.pdf" download="new_speacialization.pdf">Request Change</a></button>

                        </div>

                        <h1 class="heading pt-3 title--primary">My PIRB Card</h1>
                        <div class="card primary--card">
                            <h6 class="heading title--secondary mb-3">Digital Card</h6>
                            <?php //if($roletype=='1' || ($roletype=='3' && $approval_status=='1')){ 
                            ?>
                            <div class="id-card text-center">

                                <?php

                                if ($roletype == '1' || ($roletype == '3' && $approval_status == '1')) {

                                    echo $card;
                                }
                                ?>

                            </div>

                            <?php //} 
                            ?>
                            <form class="physical_card">
                                <h6 class="heading title--secondary mb-3">Physical Card</h6>
                                <div class="text-center">
                                    <span class="physical_card_succes alert_success displaynone">Physical Details Updated Successfully</span>
                                </div>
                                <div class="row address">
                                    <div class="alert alert-success alert-rounded" id="delivery_card-alert-success" style="display: none;">
                                        <div class="d-flex justify-content-between">
                                            <p class="m-0">Delivery Card Details updated successfully.</p>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i"></button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="usersplumberid" value="<?php echo $usersplumberid; ?>">
                                    <input type="hidden" name="usersdetailid" value="<?php echo $usersdetailid; ?>">
                                    <div class="col-md-12">
                                        <div class="form-group fieldset-input mb-3">
                                            <label>Would you like a Printed Card?</label>

                                            <?php
                                            echo form_dropdown('registration_card', $yesno, $registrationcard, ['id' => 'registration_card', 'class' => 'form-control', 'id' => 'registration_card'] + $disabled1array);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-12" id="delivery_card_div">
                                        <div class="form-group fieldset-input">
                                            <label>How do you prefer the card to be delivered?</label>

                                            <?php
                                            unset($deliverycard[1]);
                                            echo form_dropdown('delivery_card', $deliverycard, $deliverycardid, ['id' => 'delivery_card', 'class' => 'form-control'] + $disabled1array);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button class="update" data-item="physical_card" id="deliverCardUpdation">Update</button>
                                    </div>
                                </div>
                            </form>

                        </div>

                    </div>
                    <div class="col-lg-5 col-lg-7 pirb" id="card2">


                        <form class="address_card">
                            <h3 class="heading title--primary">Address Details</h3>
                            <div class="card primary--card">
                                <div class="text-center">
                                    <span class="address_card_succes alert_success displaynone">Address Details Updated Successfully</span>

                                </div>
                                <?php echo isset($notification) ? $notification : ''; ?>
                                <input type="hidden" name="usersplumberid" value="<?php echo $usersplumberid; ?>">
                                <input type="hidden" name="usersdetailid" value="<?php echo $usersdetailid; ?>">
                                <input type="hidden" class="form-control" name="address[1][id]" value="<?php echo $physical_addr_id; ?>">
                                <input type="hidden" class="form-control" name="address[1][type]" value="1">
                                <div class="row address">
                                    <div class="col-md-5">
                                        <h6 class="heading title--secondary mb-3">Physical Address</h6>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Address</label>
                                            <input type="input" name="address[1][address]" id="physical_address" placeholder="Address" value="<?php echo $physical_address; ?>" />
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>House Number</label>
                                            <input type="input" name="address[1][house]" id="physical_house" placeholder="House Number" value="<?php echo $house1; ?>" />
                                        </div>

                                        <div class="form-group t-dropdown-select fieldset-input mb-3">
                                            <label>Province</label>
                                            <?php
                                            echo form_dropdown('address[1][province]', $province, $province1, ['id' => 'province1', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>City</label>
                                            <?php
                                            echo form_dropdown('address[1][city]', [], $city1, ['id' => 'city1', 'class' => 'form-control'] + $disabled1array);
                                            ?>
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Suburb</label>
                                            <!-- <input type="input" class="t-dropdown-input-suburb" placeholder="Suburb" name="physical_suburb" id="physical_suburb" value="<?php echo $physical_suburb; ?>" />
                                            <input type="hidden" name="physical_suburb_id" id="physical_suburb_id" value="<?php echo $physical_suburb_id; ?>" />
                                            <ul class="t-dropdown-list-suburb">
                                            </ul> -->
                                            <?php
                                            echo form_dropdown('address[1][suburb]', [], $suburb1, ['id' => 'suburb1', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>
                                        <div class="form-group fieldset-input mb-3">
                                            <label>Area Code</label>
                                            <input type="input" name="address[1][postal_code]" id="physical_postalcode" placeholder="Area Code" value="<?php echo $physical_postalcode; ?>" maxlength="4" />
                                        </div>

                                    </div>
                                    <div class="col-md-7">
                                        <h6 class="heading title--secondary mb-3">Postal Address</h6>

                                        <input type="hidden" class="form-control" name="address[2][id]" value="<?php echo $postal_addr_id; ?>">
                                        <input type="hidden" class="form-control" name="address[2][type]" value="2">
                                        <div class="form-group fieldset-input mb-3">
                                            <!-- <label>Address</label> -->
                                            <label>Address</label>
                                            <input type="input" name="address[2][address]" id="postal_address" class="form-control" placeholder="<?php echo $postal_address; ?>" value="<?php echo $postal_address; ?>" />
                                        </div>
                                        <div class="form-group fieldset-input mb-3">
                                            <label>House Number</label>
                                            <input type="input" name="address[2][house]" id="postal_house" placeholder="House Number" value="<?php echo $house2; ?>" />
                                        </div>
                                        <div class="form-group fieldset-input mb-3">
                                            <label>Province</label>
                                            <?php
                                            echo form_dropdown('address[2][province]', $province, $province2, ['id' => 'province2', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>City</label>
                                            <?php
                                            echo form_dropdown('address[2][city]', [], $city2, ['id' => 'city2', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>
                                        <div class="form-group fieldset-input mb-3">
                                            <label>Suburb</label>
                                            <!-- <input type="input" class="t-dropdown-input-postal-suburb" name="postal_suburb" id="postal_suburb" placeholder="Suburb" value="<?php //echo $postal_suburb; 
                                                                                                                                                                                ?>" />
                                            <input type="hidden" name="postal_suburb_id" id="postal_suburb_id" value="<?php //echo $postal_suburb_id; 
                                                                                                                        ?>" />
                                            <ul class="t-dropdown-list-postal-suburb">
                                            </ul> -->
                                            <?php
                                            echo form_dropdown('address[2][suburb]', [], $suburb2, ['id' => 'suburb2', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>
                                        <div class="form-group fieldset-input mb-3">
                                            <label>Area Code</label>
                                            <input type="input" name="address[2][postal_code]" id="postal_postalcode" placeholder="Area Code" value="<?php echo $postal_postalcode; ?>" maxlength="4" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row address">

                                    <div class="col-md-8">
                                        <label class="checkbox">
                                            <input type="checkbox" class="same_as_chk" name="is_postal_same_as_physical_checkbox" data-checkbox="checkbox1" value="1" <?php echo (($is_postal_same_as_physical != '1') ? 'checked="checked"' : ''); ?>>
                                            <span class="checkmark"></span>
                                            <p class="chklabel">I have a different Postal Address</p>
                                            <input type="hidden" name="is_postal_same_as_physical" data-checkbox="checkbox1" value="<?php echo (($is_postal_same_as_physical == '1') ? '1' : '0'); ?>">
                                        </label>
                                    </div>

                                    <div class="col-md-4 d-flex justify-content-end align-items-end">
                                        <button class="update" data-item="address_card" id="updateAddressDetails">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <h3 class="heading pt-3 title--primary mb-3">Contact Details</h3>
                        <div class="card primary--card">
                            <div class="alert alert-success alert-rounded" id="contact_details-alert-success" style="display: none;">
                                <div class="d-flex justify-content-between">
                                    <p class="m-0"> Contact Details updated successfully.</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i"></button>
                                </div>
                            </div>

                            <!-- <div class="alert-success" id="contact_details-alert-success" style="font-size: 9px;padding-top: 12px;padding-bottom: 12px;padding-left: 4px;font-family: Poppins;font-size: 10px;font-style: normal;font-weight: 600;display:none;"> 
                                Contact Details updated successfully.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i" style="font-size: 9px;margin-left: 145px;margin-top: -10px;"></button>
                            </div> -->
                            <p class="card-desc">Your contact details are used to send important notifications and One-Time Pins.</p>
                            <div class="row address">
                                <div class="col-md-4">
                                    <h6 class="heading title--secondary">Contact Details</h6>
                                    <div class="form-group">
                                        <label class="mb-0">Mobile Phone Number:</label>
                                        <?php /*?><input type="input" class="phnoMaxlen validPhoneNo" name="plumber_mobilephone" id="plumber_mobilephone" placeholder="Mobile Phone" value="<?php echo $plumber_mobilephone; ?>" maxlength="10"/>
                                        <span id="plumber_mobilephone_error" class="error_class_1"></span><?php */ ?>
                                        <p id="display_p" class="result"><?php echo $plumber_mobilephone; ?></p>
                                    </div>
                                    <div class="form-group">
                                        <label class="mb-0">Email Address</label>
                                        <p class="result"><?php echo $plumber_email; ?></p>
                                    </div>
                                    <div class="apply mt-3">
                                        <button class="apply"><a href="<?php echo base_url(); ?>assets/uploads/edit_profile_PDF/request_change_.pdf" download="request_change_.pdf">Request Change</a></button>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <form class="contact_card">
                                        <div class="row address">
                                            <div class="col-md-12 mb-3">
                                                <h6 class="heading title--secondary">Alternative Contact Details (optional)</h6>
                                                <div class="text-center">
                                                    <span class="contact_card_succes alert_success displaynone">Contact Details Updated Successfully</span>
                                                </div>
                                            </div>
                                            <div class="col-md-5 col-md-6">
                                                <input type="hidden" name="usersplumberid" value="<?php echo $usersplumberid; ?>">
                                                <input type="hidden" name="usersdetailid" value="<?php echo $usersdetailid; ?>">

                                                <div class="form-group fieldset-input mb-3">
                                                    <label>Home Phone</label>
                                                    <input type="input" class="phnoMaxlen validPhoneNo" name="home_phone" id="plumber_homephone" placeholder="Home Phone" value="<?php echo $plumber_homephone; ?>" />
                                                </div>
                                                <div class="form-group fieldset-input mb-3">
                                                    <label>Work Phone</label>
                                                    <input type="input" class="phnoMaxlen validPhoneNo" name="work_phone" id="plumber_workphone"
                                                        placeholder="Work Phone"
                                                        value="<?php echo !empty($plumber_workphone) ? $plumber_workphone : $plumber_mobilephone; ?>" />
                                                </div>
                                            </div>
                                            <div class="col-md-5 col-md-6">
                                                <div class="form-group fieldset-input mb-3">
                                                    <label>Secondary Mobile Phone</label>
                                                    <input type="input" class="phnoMaxlen validPhoneNo" name="mobile_phone2" id="mobile_phone2" placeholder="Secondary Mobile Phone" value="<?php echo $plumber_alternative_phone; ?>" />
                                                </div>
                                                <div class="form-group fieldset-input mb-3">
                                                    <label>Secondary Email Address</label>
                                                    <input type="input" name="email2" id="plumber_alternative_email" placeholder="Email Address" value="<?php echo $plumber_alternative_email; ?>" />
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex justify-content-end mt-3">
                                                <button class="update" data-item="contact_card" id="updateContactDetails">Update</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                        <h3 class="heading pt-3 title--primary">Billing Details</h3>
                        <div class="card primary--card">
                            <p class="card-desc">Your billing details will be used for invoicing purposes.</p>
                            <div class="alert alert-success alert-rounded" id="billing_address-alert-success" style="display: none;">
                                <div class="d-flex justify-content-between">
                                    <p class="m-0"> Billing Details updated successully.</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i"></button>
                                </div>
                            </div>
                            <!-- <div class="alert-success" id="billing_address-alert-success" style="padding-top: 12px;padding-bottom: 12px;padding-left: 8px;font-family: Poppins;font-size: 10px;font-style: normal;font-weight: 600;display: none;"> 
                                Billing Details updated successully.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i" style="margin-left: 87px;margin-top: -10px;font-family: Poppins;font-size: 10px;font-style: normal;font-weight: 600;"></button>
                                </div> -->
                            <form class="billing_card">
                                <div class="text-center">
                                    <span class="billing_card_succes alert_success displaynone">Billing Details Updated Successfully</span>
                                </div>
                                <input type="hidden" name="usersplumberid" value="<?php echo $usersplumberid; ?>">
                                <input type="hidden" name="usersdetailid" value="<?php echo $usersdetailid; ?>">

                                <div class="row address">
                                    <div class="col-md-6">
                                        <h6 class="heading title--secondary mb-3">Billing Details</h6>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Fullname or Copmany Name</label>
                                            <input type="input" name="company_name" id="billing_name" placeholder="Billing Name" value="<?php echo $billing_name; ?>" />
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>VAT Number (Optional)</label>
                                            <input type="input" name="vat_no" id="billing_vat_no" placeholder="Company VAT no." value="<?php echo $billing_vat_no; ?>" />
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Company Reg No (Optional)</label>
                                            <input type="input" name="reg_no" id="billing_reg_no" placeholder="Company Reg no." value="<?php echo $billing_reg_no; ?>" />
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Billing Email Address</label>
                                            <input type="input" name="billing_email" id="billing_email" placeholder="Billing Email" value="<?php echo $billing_email; ?>" />
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Billing Contact Number</label>
                                            <input type="input" class="phnoMaxlen" name="billing_contact" id="billing_contact_no" placeholder="Billing Contact" value="<?php echo $billing_contact_no; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="heading title--secondary mb-3">Billing Address</h6>

                                        <input type="hidden" class="form-control" name="address[3][id]" value="<?php echo $billing_addr_id; ?>">
                                        <input type="hidden" class="form-control" name="address[3][type]" value="3">
                                        <div class="form-group fieldset-input mb-3">
                                            <label>Address</label>
                                            <input type="input" name="address[3][address]" id="billing_address" class="form-control" placeholder="Address" value="<?php echo $billing_address; ?>" />
                                        </div>
                                        <div class="form-group fieldset-input mb-3">
                                            <label>House Number</label>
                                            <input type="input" name="address[3][house]" id="billing_house" placeholder="House Number" value="<?php echo $house3; ?>" />
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Province</label>
                                            <?php
                                            echo form_dropdown('address[3][province]', $province, $province3, ['id' => 'province3', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>City</label>
                                            <?php
                                            echo form_dropdown('address[3][city]', [], $city3, ['id' => 'city3', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Suburb</label>
                                            <?php
                                            echo form_dropdown('address[3][suburb]', [], $suburb3, ['id' => 'suburb3', 'class' => 'form-control', 'data-select' => 'select2'] + $disabled1array);
                                            ?>
                                        </div>

                                        <div class="form-group fieldset-input mb-3">
                                            <label>Area Code</label>
                                            <input type="input" name="address[3][postal_code]" id="billing_postalcode" placeholder="Area Code"
                                                value="<?php echo $billing_postalcode; ?>" maxlength="4" />
                                        </div>
                                    </div>
                                </div>

                                <div class="row address">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="checkbox">
                                                <input type="checkbox" class="same_as_chk" name="is_billing_same_as_physical_checkbox" data-checkbox="checkbox1" value="1" <?php echo (($is_billing_same_as_physical != '1') ? 'checked="checked"' : ''); ?>>
                                                <span class="checkmark"></span>
                                                <p class="chklabel">I have a different Billing Address</p>
                                                <input type="hidden" name="is_billing_same_as_physical" data-checkbox="checkbox1" value="<?php echo (($is_billing_same_as_physical == '1') ? '1' : '0'); ?>">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex justify-content-end align-items-end">
                                        <button class="update" data-item="billing_card" id="updateBillingAddressDetails">Update</button>
                                    </div>
                                </div>
                            </form>

                        </div>

                        <h3 class="heading pt-3 title--primary">My Qualifications and Awards</h3>
                        <div class="card primary--card">

                            <div class="performance">
                                <h2 class="heading title--secondary ps-0">Qualifications</h2>
                                <table class="table datatables">
                                    <thead>
                                        <tr class="m-0">
                                            <th class="text-center"><span>COC No</span></th>
                                            <th class="text-center"><span>Qualification Route</span></th>
                                            <th class="text-center"><span>Qualification Type</span></th>
                                            <th class="text-center" style="width: 100px;"><span>Date Obtained</span></th>
                                            <th class="text-center"><span></span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <?php echo $skill_html; ?> -->
                                        <?php /* ?><?php if($certificate_no != '' || $qualificationDate !='' && $qulificatinType != '' || $qualificationRoute !=''){ ?>
                                        <tr class="row m-0">
                                            <td class="col-md-3"><span class="certificateno"><?php echo $certificate_no; ?></span><span class="date">
                                                <?php echo $qualificationDate; ?></span></td>
                                            <td class="col-md-7"><span class="qc-type"><?php echo (isset($qulificatinType) && $qulificatinType !='') ? $qulificatinType : ''; ?> </span><span class="qc-route"><?php echo $qualificationRoute;?> </span></td>
                                            <td class="col-md-2">
                                                <?php
                                                    if($certificate_no || $qualificationDate || $qulificatinType || $qualificationRoute)
                                                    { ?>
                                                        <span class="view_skill" style="cursor: pointer;" data-item="5">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
                                                                <path d="M2 2L11 9.5L2 17" stroke="#00ADED" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                        </span>
                                                <?php  }
                                                ?>
                                            
                                        </td>
                                        </tr>
                                    <?php }else{ ?>
                                        <tr class="row m-0">
                                            <td class="col-md-12">No Record Found</td>
                                            
                                        </tr>
                                        <?php } ?><?php */ ?>
                                        <!--  <tr class="row m-0">
                                            <td class="col-md-3"><span class="certificateno">433946</span><span class="date">433946</span></td>
                                            <td class="col-md-7"><span class="qc-type">M.A.</span><span class="qc-route">IOPSA Training</span></td>
                                            <td class="col-md-2"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
                                                <path d="M2 2L11 9.5L2 17" stroke="#00ADED" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg></td>
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div>
                            <!-- <div class="apply text-end">
                                <button class="apply"><a href="<?php echo base_url(); ?>assets/uploads/edit_profile_PDF/request_change_.pdf" download="request_change_.pdf">Request Change</a></button>
                            </div> -->
                        </div>

                        <!-- <h1 class="heading pt-3 title--primary">PERSONAL DETAILS</h1>
                        <div class="card primary--card">
                            <div class="personal-details">
                                <div class="row labels m-0">
                                    <div class="col-md-1 title p-0">
                                        <p>Title</p>
                                        <p class="result"><?php echo $title; ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p>Name</p>
                                        <p class="result"><?php echo $plumber_name; ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p>Surname</p>
                                        <p class="result"><?php echo $plumber_surname; ?></p>
                                    </div>
                                    <div class="col-md-2">
                                        <p>Gender</p>
                                        <p class="result"><?php echo $plumber_gender; ?></p>
                                    </div>
                                    <div class="col-md-3 p-0">
                                        <p>Racial Status</p>
                                        <p class="result"><?php echo $plumber_racial; ?></p>
                                    </div>
                                </div>
                                <div class="row labels m-0">
                                    <div class="col-md-4 p-0">
                                        <p>Date of Birth</p>
                                        <p class="result"><?php echo $plumber_dob; ?></p>
                                    </div>
                                    <div class="col-md-4">
                                        <p><?php echo $plumber_idcardTitle; ?></p>
                                        <p class="result"><?php echo $plumber_idcard; ?></p>
                                    </div>
                                    <div class="col-md-4">
                                        <p>Disability</p>
                                        <p class="result"><?php echo $plumber_disability; ?></p>
                                    </div>
                                </div>
                                <div class="row labels m-0">
                                    <div class="col-md-3 col-md-4 p-0">
                                        <p>Home Language</p>
                                        <p class="result"><?php echo $plumber_homelanguage; ?></p>
                                    </div>
                                    <div class="col-md-3 col-md-4">
                                        <p>South African Citizen</p>
                                        <p class="result"><?php echo $plumber_south_african_nationality; ?></p>
                                    </div>
                                    <div class="col-md-3 col-md-4">
                                        <p>Citizen Residential Status</p>
                                        <p class="result"><?php echo $plumber_citizen; ?></p>
                                    </div>
                                </div>
                                <div class="apply text-end">
                                    <button class="apply"><a href="<?php echo base_url(); ?>assets/uploads/edit_profile_PDF/request_change_.pdf" download="request_change_.pdf">Request Change</a></button>
                                </div>
                            </div>
                        </div> -->


                        <!-- <h3 class="heading pt-3 title--primary">EMPLOYMENT DETAILS </h3>
                        <div class="card primary--card">
                            <div class="row labels">
                                <div class="col-md-4 col-md-5">
                                    <p>Employment Status</p>
                                </div>
                                <div class="col-md-4 col-md-5">
                                    <p>Company </p>
                                </div>
                                <div class="col-md-4 col-md-5">
                                </div>
                            </div>
                            <div class="row result">
                                <div class="col-md-4 col-md-5">
                                    <p><?php echo $employment_status; ?></p>
                                </div>
                                <div class="col-md-4 col-md-5">
                                    <p><?php echo $plumber_company; ?></p>
                                </div>
                                <div class="text-end">
                                    <button class="request">
                                    <a href="<?php echo base_url(); ?>assets/uploads/edit_profile_PDF/request_change_.pdf" download="request_change_.pdf">Request Change</a>
                                    </button>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>          
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade mw-100" id="skillModal" tabindex="-1" aria-hidden="true" aria-labelledby="skillModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title title--secondary" id="skillModalLabel">Qualification Details</h5>
            </div>
            <div class="modal-body">
                <div class="append_skill_body"></div>
            </div>
            <div class="modal-footer">
                <div class="append_skill_footer"></div>
            </div>
        </div>
    </div>
</div>


<!-- To show the ID Card Generation -->
<div id="generateIDCard">

</div>
<input type="hidden" name="card_front" id="card_front">
<input type="hidden" name="card_back" id="card_back">
<input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id; ?>">

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

<script src="<?php echo base_url() . 'assets/plugins/jquery/jquery-3.2.1.min.js?version=5.0'; ?>"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.js" type="text/javascript"></script>
<script type="text/javascript">
    var oldAddressData = {};
    var filepath = '<?php echo $filepath; ?>';
    var pdfimg = '<?php echo $pdfimg; ?>';
    var qualificationtype = $.parseJSON('<?php echo json_encode($qualificationtype); ?>');
    $(function() {

        select2('#province1, #city1, #suburb1,#province2, #city2, #suburb2, #province3, #city3, #suburb3, #registration_card,#delivery_card');
        var emailRegularExpression = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

        function lettersOnly(input) {
            var regex = /[0-9]/g;
            input.value = input.value.replace(regex, "");
        }

        citysuburb(['#province1', '#city1', '#suburb1'], ['<?php echo addslashes($city1); ?>', '<?php echo addslashes($suburb1); ?>']);
        //if (!$('input[name="is_postal_same_as_physical"]').is(':checked')) {
        citysuburb(['#province2', '#city2', '#suburb2'], ['<?php echo addslashes($city2); ?>', '<?php echo addslashes($suburb2); ?>']);
        //}
        citysuburb(['#province3', '#city3', '#suburb3'], ['<?php echo addslashes($city3); ?>', '<?php echo addslashes($suburb3); ?>']);

        $(document).on(
            'input',
            'input[name="address[1][house]"], input[name="address[2][house]"], input[name="address[3][house]"]',
            function() {
                $(this).valid();
            }
        );

        //  inputmask('#plumber_workphone', 1);
    })

    $(document).on('click', '.update', function(e) {
        e.preventDefault();
        var class_value = $(this).data('item');

        // Strip spaces from phone numbers before serialization
        var phoneFields = ['#plumber_homephone', '#plumber_workphone', '#mobile_phone2', '#billing_contact_no'];
        var originalValues = {};
        phoneFields.forEach(function(selector) {
            var el = $(selector);
            if (el.length) {
                originalValues[selector] = el.val();
                el.val(el.val().replace(/\s/g, ''));
            }
        });

        validate(class_value);
        var isValid = $('.' + class_value).valid();

        if (isValid) {
            var form_data = $('.' + class_value).serialize();
        }

        // Restore formatted phone numbers
        phoneFields.forEach(function(selector) {
            var el = $(selector);
            if (el.length && originalValues[selector] !== undefined) {
                el.val(originalValues[selector]);
            }
        });

        if (isValid) {
            $.ajax({
                url: "<?php echo base_url(); ?>ajax/index/plumbersprofile",
                type: 'post',
                //dataType: "json",
                data: {
                    formdata: form_data,
                    request: 'plumber',
                    is_ajax: '1'
                },
                success: function(data) {
                    console.log(data.length);
                    var res_data = JSON.parse(data);
                    if (typeof res_data.usersdetailid !== 'undefined' || typeof res_data.usersplumberid !== 'undefined' || typeof res_data.usersaddressinsertid !== 'undefined') {
                        $('.' + class_value + '_succes').removeClass('displaynone');
                        setTimeout(function() {
                            $('.' + class_value + '_succes').addClass('displaynone');
                        }, 2000)
                    }
                }
            });
        }
    })

    function validate(class_value) {
        $(".physical_card").validate({
            rules: {
                registration_card: {
                    required: true
                },
                delivery_card: {
                    required: true
                }
            },
            messages: {
                registration_card: {
                    required: "Registration Card field is required."
                },
                delivery_card: {
                    required: "Delivery_card field is required."
                }
            }
        });
        $(".address_card").validate({
            rules: {
                'address[1][address]': {
                    required: true
                },
                'address[1][house]': {
                    digits: true
                },
                'address[1][province]': {
                    required: true
                },
                'address[1][city]': {
                    required: true
                },
                'address[1][suburb]': {
                    required: true
                },
                'address[1][postal_code]': {
                    number: true,
                    maxlength: 4,
                    minlength: 4
                },
                'address[2][address]': {
                    required: true
                },
                'address[2][house]': {
                    digits: true
                },
                'address[2][province]': {
                    required: true
                },
                'address[2][city]': {
                    required: true
                },
                'address[2][suburb]': {
                    required: true
                },
                'address[2][postal_code]': {
                    number: true,
                    maxlength: 4,
                    minlength: 4
                }
            },
            messages: {
                'address[1][address]': {
                    required: "Address  field is required."
                },
                'address[1][house]': {
                    digits: "Please Enter Numbers Only."
                },
                'address[1][province]': {
                    required: "Province  field is required."
                },
                'address[1][city]': {
                    required: "City  field is required."
                },
                'address[1][suburb]': {
                    required: "Suburb  field is required."
                },
                'address[1][postal_code]': {
                    number: "Numbers Only.",
                    maxlength: "Please enter 4 number.",
                    minlength: "Please enter 4 number"
                },
                'address[2][address]': {
                    required: "Address  field is required."
                },
                'address[2][house]': {
                    digits: "Please Enter Numbers Only."
                },
                'address[2][province]': {
                    required: "Province  field is required."
                },
                'address[2][city]': {
                    required: "City  field is required."
                },
                'address[2][suburb]': {
                    required: "Suburb  field is required."
                },
                'address[2][postal_code]': {
                    number: "Numbers Only.",
                    maxlength: "Please enter 4 number.",
                    minlength: "Please enter 4 number"
                }
            },
        });
        $(".billing_card").validate({

            errorElement: 'p',

            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            rules: {
                company_name: {
                    required: true
                },
                billing_email: {
                    required: true,
                    email: true
                },
                billing_contact: {
                    normalizer: function(value) {
                        return value.replace(/\s/g, '');
                    },
                    minlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        }
                    },
                    maxlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        } else {
                            return 0;
                        }
                    },
                },
                'address[3][address]': {
                    required: true
                },
                'address[3][house]': {
                    digits: true
                },
                'address[3][province]': {
                    required: true
                },
                'address[3][city]': {
                    required: true
                },
                'address[3][suburb]': {
                    required: true
                },
                'address[3][postal_code]': {
                    number: true,
                    maxlength: 4,
                    minlength: 4
                }
            },
            // Specify validation error messages
            messages: {
                company_name: {
                    required: "Billing name field is required.    "
                },
                billing_email: {
                    required: "Billing email field is required.",
                    email: "Enter valid email address."
                },
                billing_contact: {
                    minlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Please enter 10 digits starting with 0 OR 12 digits starting with +";
                    },
                    maxlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "enter 10 digit only for 0";
                        if (value.startsWith('+')) return "enter 12 digit only for +";
                        return "Enter valid number";
                    },
                },
                'address[3][address]': {
                    required: "Address field is required."
                },
                'address[3][house]': {
                    digits: "Please Enter Numbers Only."
                },
                'address[3][province]': {
                    required: "Province field is required."
                },
                'address[3][city]': {
                    required: "City field is required."
                },
                'address[3][suburb]': {
                    required: "Suburb field is required."
                },
                'address[3][postal_code]': {
                    number: "Numbers Only.",
                    maxlength: "Please enter 4 number.",
                    minlength: "Please enter 4 number"
                }
            },
        });
        $(".contact_card").validate({

            errorElement: 'p',

            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            rules: {
                home_phone: {
                    normalizer: function(value) {
                        return value.replace(/\s/g, '');
                    },
                    minlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        }
                    },
                    maxlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        } else {
                            return 0;
                        }
                    },
                },
                work_phone: {

                    normalizer: function(value) {
                        return value.replace(/\s/g, '');
                    },
                    minlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        }
                    },
                    maxlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        } else {
                            return 0;
                        }
                    },
                },
                email2: {
                    required: true,
                    email: true
                },
                mobile_phone2: {
                    normalizer: function(value) {
                        return value.replace(/\s/g, '');
                    },
                    minlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        }
                    },
                    maxlength: function(element) {
                        var value = $(element).val().replace(/\s/g, '');
                        if (value.charAt(0) == '0') {
                            return 10;
                        }
                        if (value.charAt(0) == '+') {
                            return 12;
                        } else {
                            return 0;
                        }
                    },
                }
            },
            messages: {
                home_phone: {
                    minlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Please enter 10 digits starting with 0 OR 12 digits starting with +";
                    },
                    maxlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Enter valid number";
                    },
                },
                work_phone: {
                    minlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Please enter 10 digits starting with 0 OR 12 digits starting with +";
                    },
                    maxlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Enter valid number";
                    },
                },
                email2: {
                    required: "Please enter your alternative email address.",
                    email: "Please enter a valid email address."
                },
                mobile_phone2: {
                    minlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Please enter 10 digits starting with 0 OR 12 digits starting with +";
                    },
                    maxlength: function(params, element) {
                        var value = $(element).val().replace(/\s/g, '').trim();
                        if (value.startsWith('0')) return "Enter 10 digit only for 0";
                        if (value.startsWith('+')) return "Enter 12 digit only for +";
                        return "Enter valid number";
                    },
                }
            }
        });
    }

    // $(document).on('click', '.view_skill', function() {
    //     var curItem = $(this).attr('data-item');
    //     var curContent = $(this).attr('data-content');
    //     var skillsplit = curContent.split('@@@');
    //     var skillHTML = '';
    //     if (skillsplit.length > 0) {
    //         skillHTML += '<div class="row append_skill_body">';
    //         skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Certificate Number : </span><span>' + (((skillsplit[3] != undefined) && (skillsplit[3] != '')) ? skillsplit[3] : "-") + '</span></div>';
    //         skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Date : </span><span>' + (((skillsplit[2] != undefined) && (skillsplit[2] != '')) ? (formatdate(skillsplit[2], 1).replace(/-/g, '/')) : "-") + '</span></div>';
    //         skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Qualification : </span><span>' + (((skillsplit[4] != undefined) && (skillsplit[4] > 0)) ? qualificationtype[skillsplit[4]] : "-") + '</span></div>';
    //         skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Training Provider : </span><span>' + (((skillsplit[6] != undefined) && (skillsplit[6] != '')) ? skillsplit[6] : "-") + '</span></div>';
    //         skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Qualification Route : </span><span>' + (((skillsplit[8] != undefined) && (skillsplit[8] != '')) ? skillsplit[8] : "-") + '</span></div>';
    //         skillHTML += '<div class="col-md-12 mb-1"><span class="text__label">Attachments:</span></div>';
    //         if ((skillsplit[7] != undefined) && (skillsplit[7] != ''))
    //             skillHTML += '<div class="col-md-12 pop-images mt-2"><a data-lightbox="img" href="' + filepath + '/' + skillsplit[7] + '"class="lb-initialized"><img src="' + filepath + '/' + skillsplit[7] + '" width="50"></a></div>';
    //         else
    //             skillHTML += '<div class="col-md-12 pop-images mt-2"><span>-</span></div>';

    //         skillHTML += '</div>';
    //     }

    //     $('.append_skill_body').html('');
    //     $('.append_skill_body').html(skillHTML);
    //     $('#skillModal').modal('show');
    //     const lb = lightbox();
    // });

    $(document).on('click', '.view_skill', function() {
        var curItem = $(this).attr('data-item');
        var curContent = $(this).attr('data-content');
        var skillsplit = curContent.split('@@@');
        var skillHTML = '';

        if (skillsplit.length > 0) {

            skillHTML += '<div class="row append_skill_body">';

            skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Certificate Number : </span><span>' +
                (((skillsplit[3] != undefined) && (skillsplit[3] != '')) ? skillsplit[3] : "-") +
                '</span></div>';

            skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Date : </span><span>' +
                (((skillsplit[2] != undefined) && (skillsplit[2] != '')) ? (formatdate(skillsplit[2], 1).replace(/-/g, '/')) : "-") +
                '</span></div>';

            skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Qualification : </span><span>' +
                (((skillsplit[4] != undefined) && (skillsplit[4] > 0)) ? qualificationtype[skillsplit[4]] : "-") +
                '</span></div>';

            skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Training Provider : </span><span>' +
                (((skillsplit[6] != undefined) && (skillsplit[6] != '')) ? skillsplit[6] : "-") +
                '</span></div>';

            skillHTML += '<div class="col-md-6 mb-1"><span class="text__label">Qualification Route : </span><span>' +
                (((skillsplit[8] != undefined) && (skillsplit[8] != '')) ? skillsplit[8] : "-") +
                '</span></div>';

            skillHTML += '<div class="col-md-12 mb-1"><span class="text__label">Attachments:</span></div>';

            if ((skillsplit[7] != undefined) && (skillsplit[7] != '')) {

                var attachment = skillsplit[7];
                var attachmentUrl = filepath + '/' + attachment;
                var extension = attachment.split('.').pop().toLowerCase();

                // PDF attachment
                if (extension == 'pdf') {

                    skillHTML += '<div class="col-md-12 pop-images mt-2">';
                    skillHTML += '<a href="' + attachmentUrl + '" target="_blank" title="View PDF">';
                    skillHTML += '<img src="' + pdfimg + '" width="50" alt="PDF">';
                    skillHTML += '</a>';
                    skillHTML += '</div>';

                    // Image attachment
                } else if (
                    extension == 'jpg' ||
                    extension == 'jpeg' ||
                    extension == 'png' ||
                    extension == 'gif' ||
                    extension == 'webp'
                ) {

                    skillHTML += '<div class="col-md-12 pop-images mt-2">';
                    skillHTML += '<a data-lightbox="img" href="' + attachmentUrl + '" class="lb-initialized">';
                    skillHTML += '<img src="' + attachmentUrl + '" width="50">';
                    skillHTML += '</a>';
                    skillHTML += '</div>';

                    // Other file types
                } else {

                    skillHTML += '<div class="col-md-12 pop-images mt-2">';
                    skillHTML += '<a href="' + attachmentUrl + '" target="_blank" title="View Attachment">';
                    skillHTML += '<img src="' + pdfimg + '" width="50" alt="Attachment">';
                    skillHTML += '</a>';
                    skillHTML += '</div>';
                }

            } else {

                skillHTML += '<div class="col-md-12 pop-images mt-2"><span>-</span></div>';

            }

            skillHTML += '</div>';
        }

        $('.append_skill_body').html('');
        $('.append_skill_body').html(skillHTML);

        $('#skillModal').modal('show');

        const lb = lightbox();
    });

    $(document).ready(function() {
        $(window).resize(function() {
            if (window.innerWidth < 1500) {
                $("#card1").removeClass("col-lg-4").addClass("col-lg-5");
                $("#card2").removeClass("col-lg-5").addClass("col-lg-6");
            } else {
                $("#card1").removeClass("col-md-5").addClass("col-lg-4");
                $("#card2").removeClass("col-md-6").addClass("col-lg-5");
            }
        });
    });

    $("#profile_image").click(function() {
        $('#upload_profile_image').trigger('click');
    });

    $(document).on('change', '#upload_profile_image', function() {
        console.log('test');
        profileImageUpload();
    });

    function profileImageUpload() {
        var name = document.getElementById("upload_profile_image").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
        if (jQuery.inArray(ext, ['gif', 'png', 'jpg', 'jpeg']) == -1) {
            $('#plumber_image_error').empty().html('Invalid Image File');
        }

        var oFReader = new FileReader();
        oFReader.readAsDataURL(document.getElementById("upload_profile_image").files[0]);
        var f = document.getElementById("upload_profile_image").files[0];
        var fsize = f.size || f.fileSize;
        if (fsize > 2000000) {
            $('#plumber_image_error').empty().html('Image File Size is very big');
        } else {
            form_data.append("file", document.getElementById('upload_profile_image').files[0]);
            form_data.append("user_id", "<?php echo $plumber_userid; ?>");
            form_data.append("old_profile_image", "<?php echo $plumber_image; ?>");

            $.ajax({
                url: "<?php echo base_url(); ?><?php echo $this->rootDir; ?>plumber/profile/index/upload_profile_image",
                method: "POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {
                    $('#profile_image').empty().prop('src', data);
                    $('.rounded-circle.my-3').empty().prop('src', data);
                    $('#idcardPlumberImage').empty().prop('src', data);
                    getIDCard();
                }
            });
        }
    }

    function getIDCard() {
        var user_id = "<?php echo $plumber_userid; ?>";

        $.ajax({
            url: "<?php echo base_url(); ?><?php echo $this->rootDir; ?>plumber/profile/index/getIDCard",
            method: "POST",
            data: {
                user_id: "<?php echo $plumber_userid; ?>"
            },
            success: function(data) {
                console.log('Enter');
                console.log(data);
                $('#generateIDCard').empty().append(data);
                createCardImage();
            }
        });
    }

    function createCardImage() {
        var front = false;
        var back = false;
        html2canvas(document.querySelector("#cardFront"), {
            allowTaint: true,
            useCORS: true,
        }).then(canvas => {
            document.querySelector('#card_front').value = canvas.toDataURL().split(',').pop();
            front = true;
            updateCard();
        });
        html2canvas(document.querySelector("#cardBack"), {
            allowTaint: true,
            useCORS: true
        }).then(canvas => {
            document.querySelector('#card_back').value = canvas.toDataURL().split(',').pop();
            back = true;
        });
    }

    function updateCard() {
        var user_id = $('#user_id').val();
        var card_front = $('#card_front').val();
        var card_back = $('#card_back').val();

        $.ajax({
            data: {
                card_front: card_front,
                user_id: user_id
            },
            type: 'POST',
            url: '<?php echo base_url() . 'common/cron/store_card'; ?>',
            beforeSend: function() {},
            success: function(data) {
                $('#user_id').val('');
                $('#card_front').val('');
                $('#card_back').val('');
                $('#generateIDCard').empty().append('');
            }
        });
    }

    function handlePostalCheckbox(element, targetIndex) {
        const isSame = !element.is(':checked');

        // Target fields
        const addressInput = $(`input[name="address[${targetIndex}][address]"]`);
        const houseInput = $(`input[name="address[${targetIndex}][house]"]`);
        const postalCodeInput = $(`input[name="address[${targetIndex}][postal_code]"]`);

        // Physical fields
        const physicalAddressInput = $('input[name="address[1][address]"]');
        const physicalHouseInput = $('input[name="address[1][house]"]');
        const physicalPostalCodeInput = $('input[name="address[1][postal_code]"]');

        if (isSame) {

            // Store original values only once
            if (!oldAddressData[targetIndex]) {
                oldAddressData[targetIndex] = {
                    address: addressInput.val(),
                    house: houseInput.val(),
                    postal_code: postalCodeInput.val()
                };
            }

            // Address
            addressInput
                .attr('readonly', true)
                .val(physicalAddressInput.val());

            // House Number
            houseInput
                .attr('readonly', true)
                .val(physicalHouseInput.val());

            // Area Code
            postalCodeInput
                .attr('readonly', true)
                .val(physicalPostalCodeInput.val());

            if (targetIndex == 2) {
                $('input[name="is_postal_same_as_physical"]').val('1');
            }

            if (targetIndex == 3) {
                $('input[name="is_billing_same_as_physical"]').val('1');
            }

            // Province, City, Suburb
            syncAddressField('province', targetIndex);
            syncAddressField('city', targetIndex);
            syncAddressField('suburb', targetIndex);

        } else {

            // Make fields editable
            addressInput.removeAttr('readonly');
            houseInput.removeAttr('readonly');
            postalCodeInput.removeAttr('readonly');

            // Restore original values
            if (oldAddressData[targetIndex]) {

                addressInput.val(oldAddressData[targetIndex].address);
                houseInput.val(oldAddressData[targetIndex].house);
                postalCodeInput.val(oldAddressData[targetIndex].postal_code);

                delete oldAddressData[targetIndex];
            }

            if (targetIndex == 2) {
                $('input[name="is_postal_same_as_physical"]').val('0');
            }

            if (targetIndex == 3) {
                $('input[name="is_billing_same_as_physical"]').val('0');
            }

            removeDisplayField('province', targetIndex);
            removeDisplayField('city', targetIndex);
            removeDisplayField('suburb', targetIndex);
        }
    }

    function syncAddressField(type, targetIndex) {
        const source = $(`#${type}1`);
        const targetSelect = $(`select#${type}${targetIndex}`);
        const displayId = `${type}${targetIndex}_display`;
        const tempId = `${type}${targetIndex}_temp`;

        let text = '';
        // Try reliable ways to get the selected text
        const selectedOption = source.find('option:selected');
        if (selectedOption.length > 0 && selectedOption.val() !== "") {
            text = selectedOption.text();
        } else {
            try {
                const data = source.select2('data');
                text = (data && data.length > 0) ? data[0].text : '';
            } catch (e) {}
        }

        // If still empty or just placeholder, don't overwrite with bad data if we already have something? 
        // Actually, let's just use what we found.
        const val = source.val() || '';

        targetSelect.prop('disabled', true);
        targetSelect.hide();
        targetSelect.siblings('.select2-container').hide();

        if (!$(`#${displayId}`).length) {
            targetSelect.after(`
            <input type="text" id="${displayId}" class="form-control" readonly value="${text}">
            <input type="hidden" name="address[${targetIndex}][${type}]" id="${tempId}" value="${val}">
        `);
        } else {
            $(`#${displayId}`).val(text);
            $(`#${tempId}`).val(val);
        }
    }

    function removeDisplayField(type, targetIndex) {
        const targetSelect = $(`select#${type}${targetIndex}`);
        const displayId = `${type}${targetIndex}_display`;
        const tempId = `${type}${targetIndex}_temp`;

        targetSelect.siblings('.select2-container').show();
        targetSelect.prop('disabled', false);
        targetSelect.show(); // Ensure original select is shown
        $(`#${displayId}, #${tempId}`).remove();
    }

    $(document).on(
        'input change',
        'input[name="address[1][address]"], input[name="address[1][house]"], input[name="address[1][postal_code]"], #province1, #city1, #suburb1',
        function() {
            // ✅ POSTAL
            if (!$('input[name="is_postal_same_as_physical_checkbox"]').is(':checked')) {
                syncPhysicalToTarget(2);
            }

            // ✅ BILLING
            if (!$('input[name="is_billing_same_as_physical_checkbox"]').is(':checked')) {
                syncPhysicalToTarget(3);
            }
        }
    );



    function syncPhysicalToTarget(targetIndex) {

        // Address
        $(`input[name="address[${targetIndex}][address]"]`)
            .val($('input[name="address[1][address]"]').val());

        // House Number
        $(`input[name="address[${targetIndex}][house]"]`)
            .val($('input[name="address[1][house]"]').val());

        // Area Code
        $(`input[name="address[${targetIndex}][postal_code]"]`)
            .val($('input[name="address[1][postal_code]"]').val());

        // Province, City, Suburb
        syncAddressField('province', targetIndex);
        syncAddressField('city', targetIndex);
        syncAddressField('suburb', targetIndex);
    }

    function formatPhone(val) {

        val = val.replace(/[^0-9+]/g, '');

        if (val.startsWith('+')) {

            val = '+' + val.substring(1).replace(/\D/g, '').substring(0, 11);

            if (val.length > 3 && val.length <= 5) {
                val = val.substring(0, 3) + ' ' + val.substring(3);
            } else if (val.length > 5 && val.length <= 8) {
                val = val.substring(0, 3) + ' ' + val.substring(3, 5) + ' ' + val.substring(5);
            } else if (val.length > 8) {
                val = val.substring(0, 3) + ' ' + val.substring(3, 5) + ' ' + val.substring(5, 8) + ' ' + val.substring(8);
            }

        } else {

            val = val.replace(/\D/g, '').substring(0, 10);

            if (val.length > 3 && val.length <= 6) {
                val = val.substring(0, 3) + ' ' + val.substring(3);
            } else if (val.length > 6) {
                val = val.substring(0, 3) + ' ' + val.substring(3, 6) + ' ' + val.substring(6);
            }
        }

        return val;
    }


    $(document).ready(function() {
        $('input[name="is_postal_same_as_physical_checkbox"]').click(function() {
            handlePostalCheckbox($(this), 2);
        });

        $('input[name="is_billing_same_as_physical_checkbox"]').click(function() {
            handlePostalCheckbox($(this), 3);
        });

        // Initial state based on checkbox
        // Multiple stage sync to ensure async data is captured
        [500, 1000, 2000, 5000].forEach(delay => {
            setTimeout(function() {
                handlePostalCheckbox($('input[name="is_postal_same_as_physical_checkbox"]'), 2);
                handlePostalCheckbox($('input[name="is_billing_same_as_physical_checkbox"]'), 3);
            }, delay);
        });

        // if ($('input[name="is_postal_same_as_physical"]').is(':checked')) {
        //     setInterval(function() {
        //         handlePostalCheckbox($('input[name="is_postal_same_as_physical"]'),2);
        //     },5000);
        // }
        // if ($('input[name="is_billing_same_as_physical"]').is(':checked')) {
        //     setInterval(function() {
        //         handlePostalCheckbox($('input[name="is_billing_same_as_physical"]'),3);
        //     },5000);
        // }

        // $('#plumber_workphone, #plumber_homephone, #mobile_phone2').on('input', function() {

        //     let val = $(this).val();

        //     // Allow only numbers and +
        //     val = val.replace(/[^0-9+]/g, '');

        //     // If starts with +
        //     if (val.startsWith('+')) {

        //         // keep + and max 11 digits after +
        //         val = '+' + val.substring(1).replace(/\D/g, '').substring(0, 11);

        //         // Format: +27 83 000 0000
        //         if (val.length > 3 && val.length <= 5) {
        //             val = val.substring(0, 3) + ' ' + val.substring(3);
        //         } else if (val.length > 5 && val.length <= 8) {
        //             val = val.substring(0, 3) + ' ' + val.substring(3, 5) + ' ' + val.substring(5);
        //         } else if (val.length > 8) {
        //             val = val.substring(0, 3) + ' ' + val.substring(3, 5) + ' ' + val.substring(5, 8) + ' ' + val.substring(8);
        //         }

        //     } else {

        //         // Normal 10 digit number
        //         val = val.replace(/\D/g, '').substring(0, 10);

        //         // Format: 083 000 0000
        //         if (val.length > 3 && val.length <= 6) {
        //             val = val.substring(0, 3) + ' ' + val.substring(3);
        //         } else if (val.length > 6) {
        //             val = val.substring(0, 3) + ' ' + val.substring(3, 6) + ' ' + val.substring(6);
        //         }
        //     }

        //     $(this).val(val);
        // });

        $('#plumber_workphone, #plumber_homephone, #mobile_phone2,#billing_contact_no').each(function() {
            let val = $(this).val();
            $(this).val(formatPhone(val));
        });


        $('#plumber_workphone, #plumber_homephone, #mobile_phone2,#billing_contact_no').on('input', function() {
            $(this).val(formatPhone($(this).val()));
        });

        $('#display_p').each(function() {
            let val = $(this).text();
            $(this).text(formatPhone(val));
        });
    });
</script>
<script>
    $(document).ready(function() {

        var options = {
            lengthmenu: [10],
            lengthchange: '0',
            language: {
                search: "",
                searchPlaceholder: "Search",
                paginate: {
                    next: '<i class="fa-solid fa-chevron-right"></i>',
                    previous: '<i class="fa-solid fa-chevron-left"></i>'
                },
                emptyTable: "No Qualifications Found."
            },
            url: '<?php echo base_url() . $rootDir . "plumber/profile/index/DTSkills"; ?>',
            data: {
                page: 'plumberskills'
            },
            columns: [{
                    "data": "cocno",
                    "render": function(data) {
                        return '<div class="truncate"><div class="truncate-content">' +
                            '<span class="certificateno">' + (data ?? '') + '</span>' +
                            '</div></div>';
                    }
                },
                {
                    "data": "route",
                    "render": function(data) {
                        return '<div class="truncate"><div class="truncate-content">' +
                            '<span class="qc-route">' + (data ?? '') + '</span>' +
                            '</div></div>';
                    }
                },
                {
                    "data": "type",
                    "render": function(data) {
                        return '<div class="truncate"><div class="truncate-content">' +
                            '<span class="qc-route">' + (data ?? '') + '</span>' +
                            '</div></div>';
                    }
                },
                {
                    "data": "date",
                    "render": function(data) {
                        return '<div class="truncate"><div class="truncate-content">' +
                            '<span class="date">' + (data ?? '') + '</span>' +
                            '</div></div>';
                    }
                },
                {
                    "data": "action",
                    "className": "action text-end",
                    "orderable": false,
                    "render": function(data) {
                        return '<div class="truncate"><div class="truncate-content">' +
                            data +
                            '</div></div>';
                    }
                }
            ],
            order: [
                [0, 'desc']
            ]
        };

        ajaxdatatables('.datatables', options);

    });
</script>

<script>
    /* Profile tabs (17-11-2026): show the pane named in the URL hash (#learning-hub), keep the hash in sync */
    $(document).ready(function() {
        function showProfileTab(id, updateHash) {
            if (!$('.profile-tab-pane#' + id).length) id = 'my-profile';
            $('.profile-tab-pane').prop('hidden', true);
            $('#' + id).prop('hidden', false);
            $('.profile-tabs a').removeClass('active').attr('aria-selected', 'false');
            $('.profile-tabs a[href="#' + id + '"]').addClass('active').attr('aria-selected', 'true');
            if (updateHash && history.replaceState) history.replaceState(null, '', '#' + id);
        }

        $(document).on('click', '.profile-tabs a', function(e) {
            e.preventDefault();
            showProfileTab($(this).attr('href').substring(1), true);
        });

        $(window).on('hashchange', function() {
            showProfileTab(location.hash.substring(1), false);
        });

        if (location.hash) showProfileTab(location.hash.substring(1), false);

        /* Learning Hub: mark the PSAN course complete (sets users_plumber.allow_psan = 1) */
        $(document).on('click', '#complete_psan_course', function() {
            var $btn = $(this);
            var $message = $('#psan_course_message');
            $btn.prop('disabled', true);

            $.ajax({
                url: "<?php echo base_url(); ?>ajax/index/ajaxCompletePsanCourse",
                type: 'post',
                dataType: 'json',
                success: function(data) {
                    $message.text(data.message || '').show();
                    if (data.status == '1') {
                        $('#psan_course_status').text('Completed').removeClass('todo').addClass('done');
                        $btn.hide();
                    } else {
                        $btn.prop('disabled', false);
                    }
                },
                error: function() {
                    $message.text('Unable to complete the course. Please try again.').show();
                    $btn.prop('disabled', false);
                }
            });
        });
    });
</script>