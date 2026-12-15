<?php

error_reporting(0);

    $userid                 =isset($result['id']) ? $result['id'] : '';

    $formstatus             =isset($result['formstatus']) ? $result['formstatus'] : '';

    $name                   = isset($result['name']) ? $result['name'] : '';

    $surname                = isset($result['surname']) ? $result['surname'] : '';

    

    $designation2id         = isset($result['designation']) ? $result['designation'] : '';

    $registration_no        = isset($result['registration_no']) ? $result['registration_no'] : '';

    $registration_date      = isset($result['registration_date']) && $result['registration_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['registration_date'])) : '';

    $renewal_date           = date('d-m-Y', strtotime($result['expirydate']));

    $specialisationsid      = isset($result['specialisations']) ? array_filter(explode(',', $result['specialisations'])) : [];

    $companyname        	= isset($result['companyname']) ? $result['companyname'] : '';



    $work_phone         	= isset($settings['work_phone']) ? $settings['work_phone'] : '';



    $filepath               = base_url().'assets/uploads/plumber/'.$userid.'/';

    $pdfimg                 = base_url().'assets/images/pdf.png';

    $profileimg             = base_url().'assets/images/profile.jpg';

    $logo                   = base_url().'assets/images/card/logo.png';

    $spl1                   = base_url().'assets/images/card/Solar.png';

    $spl2                   = base_url().'assets/images/card/Gas.png';

    $spl3                   = base_url().'assets/images/card/Estimator.png';

    $spl4                   = base_url().'assets/images/card/Heatpump.png';

    $spl5                   = base_url().'assets/images/card/Training Assessor.png';

    $spl6                   = base_url().'assets/images/card/Arbitrator.png';

    $backcard               = base_url().'assets/images/card/back-card/Above Ground Drainage Icon.png';

    $backcard1              = base_url().'assets/images/card/back-card/Below Ground Drainage Icon.png';

    $backcard2              = base_url().'assets/images/card/back-card/Cold Water Icon.png';

    $backcard3              = base_url().'assets/images/card/back-card/Drainage Icon.png';

    $backcard4              = base_url().'assets/images/card/back-card/Gas.png';

    $backcard5              = base_url().'assets/images/card/back-card/Heatpump.png';

    $backcard6              = base_url().'assets/images/card/back-card/Hot Water Icon.png';

    $backcard7              = base_url().'assets/images/card/back-card/Rainwater Disposal Icon.png';

    $backcard8              = base_url().'assets/images/card/back-card/Solar.png';

    $backcard9              = base_url().'assets/images/card/back-card/Water Energy Efficiency Icon.png';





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

    $back_img = '';

    if ($designation2[$designation2id] == 'Learner Plumber') {

        $plumber_icon = 'assets/images/card/Learner plumber.png';

        $plumber_left = 'assets/images/lear_left.jpg';

        $plumber_right = 'assets/images/learn_right.jpg';
        $back_img   = '';



    }elseif($designation2[$designation2id] == 'Technical Assistant'){

        $plumber_icon = 'assets/images/card/Technical Assistant.png';

        $plumber_left = 'assets/images/ass_left.jpg';

        $plumber_right = 'assets/images/ass_right.jpg';
        $back_img   = '';



    }elseif($designation2[$designation2id] == 'Technical Operator'){

        $plumber_icon = 'assets/images/card/Technical Operator.png';

        $plumber_left = 'assets/images/tech_left.jpg';

        $plumber_right = 'assets/images/tech_right.jpg';
        $back_img   = 'assets/images/card/operator-list.jpg';



    }elseif($designation2[$designation2id] == 'Licensed Plumber'){

        $plumber_icon = 'assets/images/card/licensed plumber.png';

        $plumber_left = 'assets/images/licen_left.jpg';

        $plumber_right = 'assets/images/licen_Right.jpg';
        $back_img   = 'assets/images/card/licen_list.jpg';



    }elseif($designation2[$designation2id] == 'Registered Plumber'){

        $plumber_icon = 'assets/images/card/licensed plumber';

        $plumber_left = 'assets/images/reg_left.jpg';

        $plumber_right = 'assets/images/reg_right.jpg';
        $back_img   = 'assets/images/card/licen_list.jpg';



    }elseif($designation2[$designation2id] == 'Master Plumber'){

        $plumber_icon = 'assets/images/card/Master-plumber.png';

        $plumber_left = 'assets/images/mas_left.jpg';

        $plumber_right = 'assets/images/mas_right.jpg';
        $back_img   = 'assets/images/card/master-list.jpg';

    }

    

?>



<?php if($formstatus!='0'){?>

<div class="row add_top_value <?php echo (isset($cardcolor[$designation2id]) ? $cardcolor[$designation2id] : ''); ?>">

    <div class="col-md-6">  
        <table id="id_Card" width="442" height="285" class="front--card--design">

            <tbody>

                <tr>

                    <td>

                        <img class="id_logo" src="<?php echo base_url();?>assets/images/pitrb-logo.png">

                        <p class="register-num">Reg No: <?php echo ($registration_no!='') ? $registration_no : '-'; ?></p>

                        <p class="rene-date">Renewal Date: <?php echo $renewal_date; ?></p>

                    </td>

                    <td style="vertical-align: baseline;">

                        <img class="id_admin" src="<?php echo $photoidimg; ?>" style="object-fit: contain;">

                        <p><?php echo $name.' '.$surname; ?></p>

                    </td>

                </tr>

                <tr class="add_idcard_color" >

                    <td colspan="2"> 

                            <img class="plum_lic_btm" src="<?php echo base_url().$plumber_left; ?>">

                      

                        <!-- <div class="idcard--name">

                            <p class="license"><?php echo isset($designation2[$designation2id]) ? $designation2[$designation2id] : '-'; ?></p> -->

                        </div>                   

                    </td>

                        

                </tr>

            </tbody>
        </table>

    </div>

    <div class="col-md-6 alter_img">

        <table id="id_Card_back" width="442" height="285" class="back---card--design">

            <tbody class="left_tbody">


                <?php if($designation2id > '3'){ ?>
                
                <tr class="stct---icons">
                    <td colspan="2" class="add_width img-txt">
                        <img src="<?php echo base_url().$back_img; ?>">                                  
                    </td>
                </tr>            
                <?php if($designation2id >= '4'){ ?>
                <tr class="dynmci---icns">
                    <?php 
                        if(!empty($specialisationsid)){
                            $specialisationskey = 0; ?>
                            <td colspan="2" class="add_width img-txt">
                                <?php
                                    foreach($specialisationsid as $specialkey => $specialisationsdata)
                                    {
                                            if($specialisationskey==0){                    
                                            }

                                            if($specialisationsdata  =='1'){ echo "<span><p><img src='".$spl1 ."'></p></span>";} 

                                            if($specialisationsdata  =='2'){ echo "<span><p><img src='".$spl2 ."'></p></span>";} 

                                            if($specialisationsdata  =='3'){ echo "<span><p><img src='".$spl3 ."'></p></span>";} 

                                            if($specialisationsdata  =='4'){ echo "<span><p><img src='".$spl4 ."'></p></span>";} 

                                            if($specialisationsdata  =='5'){ echo "<span><p><img src='".$spl5 ."'></p></span>";} 

                                            else{

                                            if($specialisationsdata  =='6'){ echo "<span><p><img src='".$spl6 ."'></p></span>";}

                                    }
                                ?>
                                <div class="txt-img-card"><?php echo isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '-'; ?></div>
                                    <?php if($specialkey=='4'){ echo '<br>'; } 
                                    if($specialisationskey==2 || (count($specialisationsid)-1)==$specialisationskey){

                                    }

                                    $specialisationskey++;
                                    if($specialisationskey==3) $specialisationskey=0;

                                } ?>

                            </td>

                            <?php

                        }else{

                        ?>
                            <td class="add_width empty-data" style="vertical-align: top;">-</td>

                        <?php 
                        }                        

                    }  else{
                        ?>

                        <td colspan="2">
                            <img src="<?php echo $logo?>">
                        </td>
                        <?php
                    }
                    ?>
                </tr>
                <?php } elseif($designation2id == '3'){  ?>

                <tr class="stct---icons">
                    <td colspan="2" class="add_width img-txt">
                        <img src="<?php echo base_url().$back_img; ?>">                                  
                    </td>
                </tr> 
                
                <?php } elseif($designation2id < '3'){  ?>

                <tr class="back--crd--logo">

                    <td colspan="2">

                        <img src="<?php echo base_url();?>assets/images/logo.png">

                    </td>

                </tr>
            <?php } ?>
               <!--  <tr class="technical----operator--top--cntnt">

                    <td colspan="2">

                        <p class="first-card-txt">This card holder is technically proficient and declared competent in the following categories:</p>

                    </td>

                </tr> 

                <tr class="back--crd--logo">

                    <td colspan="2">

                        <img src="<?php echo base_url();?>assets/images/logo.png">

                    </td>

                </tr>

                <tr class="technical----operator--static-icons">

                    <td colspan="2" class="add_width img-txt">



                        <img src="<?php echo base_url().$back_img; ?>">-->

                       <!-- <span class="wtr--efncy---img"><p><img src="<?php echo $backcard9; ?>"></p></span>

                       <div class="txt-img-card wtr--efncy--ttle">Water Energy Efficiency</div>



                       <span class="drngee---img"><p><img src="<?php echo $backcard3; ?>"></p></span>

                       <div class="txt-img-card drngee--ttle">Drainage</div>



                       <span class="cold--wtr---img"><p><img src="<?php echo $backcard2; ?>"></p></span>       

                       <div class="txt-img-card cold---ttle">Cold Water</div>



                       <span class="hot--wtr---img"><p><img src="<?php echo $backcard6; ?>"></p></span>

                       <div class="txt-img-card ht--wtr--ttle">Hot Water</div> -->

                     <!--</td>

                </tr>-->

                <tr class="btm_tr"  <?php echo ($designation2id > '3') ? 'style="border-top: 1px solid #000;"':'';?>>

                    <td class="curr_emptxt" <?php echo ($designation2id > '3') ? 'style="border-right: 1px solid #000;"':'';?>>

                        <span class="curr_txts"><p class="emp_title">Current <br> Employer </p> 

                        <p class="plumber_name add_style"><?php echo  $companyname; ?></p></span>

                        <p class="alter_lost_veri" style="width: 100%;">Lost or Found <?php echo $work_phone; ?></p>

						<p class="vrfy">Verification can be done via www.pirb.co.za</p>

                        <img class="tchn--asiiisss" src="<?php echo base_url().$plumber_icon; ?>">

                    </td>

                    <?php if($designation2id != '1' and $designation2id != '2' and $designation2id != '3'){ ?>

                    <td class="spclizatn---sctn" style=" vertical-align: top;">

                        <p style="width: 100%; margin-right: 0; margin-left: 0;">Specialisations</p>

                        <div>

                        <?php 

                            if(count($specialisationsid) > 0){

                                foreach($specialisationsid as $specialisationsdata){

                                    

                               

                                

                        ?>

                                    <div><?php echo  isset($specialisations[$specialisationsdata]) ? $specialisations[$specialisationsdata] : '-';?></div>

                        <?php   

                                }

                            }else{

                            

                        ?>

                                <p>-</p>

                        <?php 

                            }

                        }



                        ?>

                        </div>

                    </td>



                </tr>

                

            </tbody>

            <tbody class="rght-rotate-txt">

                <tr >

                <td>  <img class="plum_lic_btm" src="<?php echo base_url().$plumber_right; ?>"></td>

                    <!-- <td class="add_idcard_color" colspan="2" style="text-align: center; padding: 0px;">

                        <p class="back_license" style="transform: rotate(-90deg) !important;margin: -48px;"><?php echo isset($designation2[$designation2id]) ? $designation2[$designation2id] : '-'; ?></p>

                    </td> -->

                </tr>

            </tbody>

        </table>

    </div>

</div>

<?php } ?>