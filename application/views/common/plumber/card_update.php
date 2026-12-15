<?php
    //ob_start();
    if (!function_exists('imageconversion')) {

        function imageconversion($path){
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            return 'data:image/' . $type . ';base64,' . base64_encode($data);
        }
    }
    $userid                 =isset($result['id']) ? $result['id'] : '';
    $formstatus             =isset($result['formstatus']) ? $result['formstatus'] : '';
    $name                   = isset($result['name']) ? $result['name'] : '';
    $surname                = isset($result['surname']) ? $result['surname'] : '';
    
    $designation2id         = isset($result['designation']) ? $result['designation'] : '';
    $registration_no        = (isset($result['registration_no']) && (!empty($result['registration_no']))) ? $result['registration_no'] : '-';
    $registration_date      = isset($result['registration_date']) && $result['registration_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['registration_date'])) : '';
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

    $cardcolor = ['1' => 'learner_plumber', '2' => 'technical_assistant', '3' => 'technical_operator', '4' => 'licensed_plumber', '5' => 'qualified_plumber', '6' => 'master_plumber'];

    $card_bg_color = '#e80000';    

    if ($designation2[$designation2id] == 'Learner Plumber') {
        $plumber_icon = imageconversion(base_url().'assets/images/card/Learner_plumber.png');
        $card_bg_color = '#009b00';
    }elseif($designation2[$designation2id] == 'Technical Assistant'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/Technical_Assistant.png');
        $card_bg_color = '#00f';
    }elseif($designation2[$designation2id] == 'Technical Operator'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/Technical_Operator.png');
        $card_bg_color = '#800080';
    }elseif($designation2[$designation2id] == 'Licensed Plumber'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/licensed_plumber.png');
        $card_bg_color = '#e80000';
    }elseif($designation2[$designation2id] == 'Registered Plumber'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/licensed_plumber');
        $card_bg_color = '#e80000';
    }elseif($designation2[$designation2id] == 'Master Plumber'){
        $plumber_icon = imageconversion(base_url().'assets/images/card/Master-plumber.png');
        $card_bg_color = '#ff8000';
    }
    else
    {
        $plumber_icon = imageconversion(base_url().'assets/images/card/Learner_plumber.png');
        $card_bg_color = '#009b00';
    }

    $site_logo = imageconversion(base_url()."assets/images/pitrb-logo.png");
    
?>
    <!--<script src="<?php echo base_url();?>assets/plugins/jquery/jquery-3.2.1.min.js?version=5.0"></script>-->
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js" type="text/javascript"></script>
    <div>
        <div style="position: absolute;top: 50%;left: 20%; margin-left: -80px;margin-top: -73px;opacity: 0;">
           <div id="cardFront" style=" height: 114px; width: 159px;position: relative;background: #F5F8FD;padding:0px 6px 0px 10px;font-family: 'Helvetica' !important;transform: scale(2.65);">
                <img style="width: 70px;margin-bottom: 10px;padding-top: 10px;" src="<?php echo $site_logo;?>">
                <p style=" margin-bottom: 8px;font-size: 6px !important;margin-top: 0;">Reg No: <?php echo $registration_no;?></p>
                <p style=" margin-bottom: 8px;font-size: 6px !important;margin-top: 0;">Renewal Date: <?php echo $renewal_date; ?></p>
                <div style=" width: 48px;height: 54px;position: absolute;top: 0%;right: 9%;border: 2px solid <?php echo $card_bg_color;?>;margin-top: 10px;">
                    <img style=" width: 44px; height: 50px; position: relative; object-fit: cover;" src="<?php echo $photoidimg; ?>">
                    <p style="text-align:center;margin-bottom: 8px;font-size: 6px !important;margin-top: 5px;"><?php echo $name.' '.$surname; ?></p>
                </div>
                <div style="background: <?php echo $card_bg_color;?>; position: absolute;  width: 100%;  left: 0;   margin-top: 16px;color: white;  text-align: center;  height: 24px;">
                    <img style="position: absolute;    background: white;    width: 19px;    top: auto;    left: 0;object-fit: contain;margin-left: 17px;" src="<?php echo $plumber_icon; ?>">
                    <h2 style=" width: 80%;   /* padding: 8px 0px;*/    font-size: 8px;    float: right;"><?php echo isset($designation2[$designation2id]) ? $designation2[$designation2id] : '-'; ?></h2>
                </div>
            </div>
            <br/> 
            <br/> 
            <br/> 
        </div>     
        <div style="position: absolute;top: 50%;left: 60%; margin-left: -80px;margin-top: -73px;opacity: 0;">
            <div id="cardBack" style="width: 300px;height: 270px;position: relative;transform: scale(1.65);">
                <div style="background: #F5F8FD; padding: 20px 0 20px 0; font-family: 'Helvetica' !important;">
                    <div style="width: 100%; padding: 0px 0px 0px 2px; height: auto; min-height: auto;position: relative;top: 0px;float: left;<?php echo (($designation2id != '1' && $designation2id != '2') ? 'border-bottom: 1px solid #737476; ':''); ?>">
                        <?php if($designation2id != '1' && $designation2id != '2'){ ?>
                            <p style="font-size: 9px;text-align: center;width: 90%;margin-bottom: 10px;">This card holder is only entitled to purchase and issue Plumbing COC’s for the following categories of plumbing and plumbing specialisations</p>
                            <p style="margin-left: 6px;margin-top: 2px; height: auto; width: 90%; margin-bottom: 0;">
                                <?php if($designation2id == '3'){ ?>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span><img src="<?php echo $backcard9; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Water Energy Efficiency</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span><img src="<?php echo $backcard3; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Drainage</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;clear: both;">
                                        <span><img src="<?php echo $backcard2; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Cold Water</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span><img src="<?php echo $backcard6; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Hot Water</span>
                                    </span>
                                <?php } else { ?>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span><img src="<?php echo $backcard; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Above Ground Drainage</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span><img src="<?php echo $backcard6; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Hot Water</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;xclear: both;">
                                        <span><img src="<?php echo $backcard1; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Below Ground Drainage</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span style="<?php echo (($designation2id =='5' || $designation2id =='4') ? 'display: none;':''); ?>"><img src="<?php echo $backcard8; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;<?php echo (($designation2id =='5' || $designation2id =='4') ? 'display: none;':''); ?>">Solar Water Heating</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span><img src="<?php echo $backcard; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Rain Water Drainage</span>
                                    </span>
                                     <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span style="<?php echo (($designation2id =='5' || $designation2id =='4') ? 'display: none;':''); ?>"><img src="<?php echo $backcard7; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;<?php echo (($designation2id =='5' || $designation2id =='4') ? 'display: none;':''); ?>">Heat Pumps</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;clear: both;">
                                        <span><img src="<?php echo $backcard2; ?>"  style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;">Cold Water</span>
                                    </span>
                                    <span style="width: 48%;display: inline-block;font-size: 8px;letter-spacing: 0.2px; margin: 0 0 0 2px;">
                                        <span style="<?php echo (($designation2id =='5' || $designation2id =='4') ? 'display: none;':''); ?>"><img src="<?php echo $backcard4; ?>" style="width: 11px;"></span>
                                        <span style="margin-left: 0; margin-right: 0; width: auto;  vertical-align: top;align-items: center; display: inline-block;<?php echo (($designation2id =='5' || $designation2id =='4') ? 'display: none;':''); ?>">Gas</span>
                                    </span>
                                <?php } ?>
                            </p>
                        <?php }else{ echo '<img style="display: block;margin-left: auto;margin-right: auto;width: 20%;" src="'.$logo.'">'; }?>
                    </div>
                     
                    <?php if($designation2id != '1' && $designation2id != '2'){ ?>
                    <div style="clear: both; display: inline-block; width: 100%; height: auto;">
                        <div style="padding: 0;height: 90px; font-size: 8px !important;display: inline-block; vertical-align: top;<?php echo (($designation2id != '3') ? 'border-right: 1px solid #737476;width: 48%;':'');?>">
                            <div style="padding-top: 3px;">
                                <div style="padding-left: 12px;">
                                    <span style="font-size: 9px !important;xfont-weight: bold;">Current</span>
                                    <span style="font-size: 9px !important;">Employer</span>
                                    <p style="position: initial;right: 0; margin: 0 0;font-size: 9px;    width: auto; min-height: auto; margin-top: 8px;"><?php echo  $companyname; ?></p>
                                </div>
                            </div>          
                        </div>            
                        <?php if($designation2id != '1' && $designation2id != '2' && $designation2id != '3'){ ?>
                        <div style="width: 50%;display: inline-block;vertical-align: top;" id="card_specialisations">
                            <p style="font-weight: 600;font-size: 9px;margin-bottom: 0px;padding-top: 3px;">specialisations</p>
                            <?php 
                                if($designation2id != '1' && $designation2id != '2' && $designation2id != '3')
                                { 
                                    if(count($specialisationsid) > 0)
                                    {
                                        foreach($specialisationsid as $specialisationsdata)
                                        {
                                            $spe = (isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '-');
                                            $spe = str_replace(' ','_',$spe);
                                            echo '<p style="font-size: 8px;margin-bottom: 0px;margin-left: 10px;" data-val="'.$spe.'" >'. (isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '-'). '</p>';
                                        }
                                    }
                                    else
                                        echo '<p>-</p>';
                                }
                            ?>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } else { ?>
                        <div style="clear: both; display: inline-block; width: 100%; height: auto;">
                            <div style="padding: 0px 0px 0px 20px;height: 90px; font-size: 8px !important;display: inline-block; vertical-align: middle;">     
                                <span style="font-size: 9px !important;font-weight: bold;">Current</span>
                                <br>
                                <span style="font-size: 9px !important; font-weight: bold;">Employer</span>
                                <p style="position: initial;right: 0; margin: 0 0;font-size: 9px;    width: auto; min-height: auto; margin-top: 8px;"><?php echo  $companyname; ?></p>
                                             
                            </div>          
                        </div>
                    <?php } ?>
                    <div style="padding-left: 12px;position: relative;<?php echo (($designation2id != '1' && $designation2id != '2') ? 'border-top: 1px solid #737476;':''); ?>">
                        <p style="border-top: none !important;font-size: 7px; margin-left: -15px;    padding-left: 15px; margin-top: 0px; padding-bottom: 0px; width: auto !important; display: inline-block;padding: 3px 0 0 15px; padding-right: 0 !important;   margin-right: 0 !important;">Lost or Found <?php echo $work_phone; ?> Verification can be done via www.pirb.co.za</p>
                    </div>
                    <div style="position: absolute; width: 26px; background: <?php echo $card_bg_color;?>; top: 0px; right: 0; height: 200px;">
                    </div>
                    <h2 style="position: absolute;top: 80px; transform: rotate(-90deg);right: -45px;  font-size: 14px; color: white;"><?php echo isset($designation2[$designation2id]) ? $designation2[$designation2id] : '-'; ?></h2>
                </div>  
            </div> 
             <br/> 
            <br/> 
            <br/>  
        </div>
    </div>
    <input type="hidden" name="card_front" id="card_front">
    <input type="hidden" name="card_back" id="card_back">
    <input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id;?>">
    <input type="button" name="clkbtn" id="clkbtn" value="Create ID Card">
<script src="<?php echo base_url().'assets/plugins/jquery/jquery-3.2.1.min.js?version=5.0';?>"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.js" type="text/javascript"></script>   
<script> 
createCardImage();
function createCardImage()    
{
    var front= false;var back= false;
    console.log('hello');
    html2canvas(document.querySelector("#cardFront"), {
            allowTaint: true,
            useCORS: true,           
        }).then(canvas => {     
        //document.body.appendChild(canvas);  
        document.querySelector('#card_front').value = canvas.toDataURL().split(',').pop();    
        front=true;   
    });
    html2canvas(document.querySelector("#cardBack"), {
            allowTaint: true,
            useCORS: true
        }).then(canvas => {        
        document.querySelector('#card_back').value = canvas.toDataURL().split(',').pop();
        back=true;   
        //document.body.appendChild(canvas);
        //return false;
        //$('#plumbersubmit').text('Continue Submit').prop('disabled',false);
        //$('#plumbersubmit').trigger('click');    
       
    });    
} 

$('#clkbtn').on('click',function(){

    var user_id = $('#user_id').val();
    var card_front = $('#card_front').val();
    var card_back = $('#card_back').val();

    $.ajax({
            data: {card_front:card_front,card_back:card_back,user_id:user_id},
            type: 'POST',
            url: '<?php echo base_url().'common/cron/store_card'; ?>',           
            beforeSend:function(){
            },
            success:function(data)
            { 
                console.log(data);
                $('#user_id').val('');
                $('#card_front').val('');
                $('#card_back').val('');
            }
        });
});
</script>
