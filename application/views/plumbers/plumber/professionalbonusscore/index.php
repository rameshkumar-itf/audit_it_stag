<?php

$total_possible = 0;

$achievedList = [];
$availableList = [];

foreach ($categories as $cat) {
    foreach ($cat['achievements'] as $row) {

        $row['category_name'] = $cat['category_name'];

        if($row['credit_type'] == 'Zero-Defect Period'){
            $achicon = base_url()."assets/images/achivements/zero-defect.png";
        }
        if($row['credit_type'] == 'Consistence Field Professional'){
            $achicon = base_url()."assets/images/achivements/consistentence.png";
        }
        if($row['credit_type'] == 'Continuous CPD activity'){
            $achicon = base_url()."assets/images/achivements/cpd.png";
        }
        if($row['credit_type'] == 'Continuous COC activity' && $row['id'] == 4){
            $achicon =base_url()."assets/images/achivements/coc1.png";
        }
        if($row['credit_type'] == 'Continuous COC activity' && $row['id'] == 5){
            $achicon = base_url()."assets/images/achivements/coc2.png";
        }
        if($row['credit_type'] == 'Continuous COC activity' && $row['id'] == 6){
            $achicon = base_url()."assets/images/achivements/coc3.png";
        }

        $row['achicon'] = $achicon;

        $total_possible += $row['score_value'];

        if (in_array($row['id'], $unlocked)) {
            $achievedList[] = $row;
        } else {
            $availableList[] = $row;
        }
    }
}

$achieved = $total_score;
$available = $total_possible - $achieved;

?>

<div class="professional-bonus mt-3">
    <div class="row">
        <div class="col-md-4">
            <div class="primary--card mb-3">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h1 class="heading mb-2 title--secondary">Professional Recognition Credits
                            <!-- <span class="tool-tip">
                                <svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                </svg>
                                <span class="col-md-10 tooltiptext2 d-block">
                                    <div class="card progress-status border-0 p-3">
                                        <div class="card-body p-0">
                                            <div class="coc-statement">
                                                <h1 class="heading mt-3 mb-3">What is Professional Bonus Score?</h1>
                                                <p>
                                                    A Professional Bonus may be applied to recognise noteworthy professional conduct or positive trends observed during the reporting period.  Bonuse provide additional acknowledgement for behaviours or outcomes that support overall professionalism and strengthen your standing within the PIRB system.  Where applicable, these uplifts are added after your core scores are calculated and will reflect in your overall status for the period.
                                                </p>
                                            </div>
                                        </div>
                                </span>
                             
                            </span> -->
                               <span 
                                    data-bs-toggle="popover"
                                    data-bs-html="true"
                                    data-bs-placement="auto"
                                    data-bs-trigger="hover focus" 
                                    data-bs-custom-class="custom-popover"
                                    
                                    data-bs-title='
                                    <div style="display:flex; justify-content:space-between; align-items:center;">
                                        <span>What is Professional Bonus Score?</span>
                                    </div>
                                    '

                                    data-bs-content="
                                        <p>
                                            A Professional Bonus may be applied to recognise noteworthy professional conduct or positive trends observed during the reporting period.  Bonuse provide additional acknowledgement for behaviours or outcomes that support overall professionalism and strengthen your standing within the PIRB system.  Where applicable, these uplifts are added after your core scores are calculated and will reflect in your overall status for the period.
                                        </p>
                                    "
                                    style="cursor:pointer;"
                                >
                                    <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                    </svg> 
                                </span>
                        </h1>
                    </div>
                    <div class="primary--card--top border-light-green mb-2 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-success">
                            +<?php echo $achieved; ?>%
                        </span>
                        <span class="small text-muted">
                            Credits Achieved
                        </span>
                    </div>
                    <div class="primary--card--top border-orange d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-warning">
                            +<?php echo $available; ?>%
                        </span>
                        <span class="small text-muted">
                            Credits Available
                        </span>
                    </div>
                </div>
             </div>
        </div>       
        <div class="col-md-8">
            <div class="">
                <h5 class="title--secondary mb-3">Awarded</h5>

                <div class="row g-3">
                    <?php foreach ($achievedList as $row) { ?>
                        <div class="col-12 col-lg-6 col-xl-4">

                            <div class="primary--card--top border-light-blue award-card">
                                <!-- Badge -->
                                <span class="badge bg-primary rounded-pill w-75 p-2">
                                    Achieved +<?php echo $row['score_value']; ?> Points
                                </span>
                                <div class="card-body text-center">
                                    <!-- Icon Circle -->
                                    <div class="d-flex align-items-center justify-content-center mx-auto mb-1"
                                        style="width:70px;height:70px;">
                                        <!-- <img src="<?php //echo base_url(); ?>assets/images/badge-price.svg" width="30"> -->
                                         <span class="card-img">
                                             <img src="<?php echo $row['achicon']; ?>" width="92" height="92" class="opacity-50">
                                        </span>

                                         <!-- <svg class="opacity-50" width="92" height="92" viewBox="0 0 92 92" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g filter="url(#filter0_dd_6147_12719)">
                                                <path d="M6 42C6 19.9086 23.9086 2 46 2C68.0914 2 86 19.9086 86 42C86 64.0914 68.0914 82 46 82C23.9086 82 6 64.0914 6 42Z" fill="white"/>
                                                <path d="M46 4C66.9868 4 84 21.0132 84 42C84 62.9868 66.9868 80 46 80C25.0132 80 8 62.9868 8 42C8 21.0132 25.0132 4 46 4Z" stroke="#0EA5E9" stroke-width="4"/>
                                                <g clip-path="url(#clip0_6147_12719)">
                                                    <path d="M74.1684 23.2303C75.8088 24.8706 75.8088 27.5346 74.1684 29.175L40.5737 62.7697C38.9333 64.4101 36.2693 64.4101 34.629 62.7697L17.8316 45.9724C16.1912 44.332 16.1912 41.668 17.8316 40.0277C19.472 38.3873 22.1359 38.3873 23.7763 40.0277L37.6079 53.8461L68.2368 23.2303C69.8772 21.5899 72.5412 21.5899 74.1815 23.2303H74.1684Z" fill="#0EA5E9"/>
                                                </g>
                                            </g>
                                        </svg> -->
                                    </div>
                                    <!-- Title -->
                                    <h6 class="fw-bold">
                                        <?php echo $row['category_name']; ?>
                                    </h6>
                                    <!-- Description -->
                                    <p class="text-muted small">
                                        <?php
                                        $desc = str_replace('{{months}}', $rolling_months, $row['description']);
                                        $desc = str_replace('{{count}}', $row['count'], $desc);
                                        echo $desc;
                                        ?>
                                    </p>
                                </div>
                            </div>

                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="mt-4">
                <h5 class="title--secondary mb-3">Available</h5>



                <div class="row g-3 mb-3">
                    <?php foreach ($availableList as $row) { ?>
                        <div class="col-12 col-lg-6 col-xl-4">

                            <div class="primary--card--top border-light-blue available-card position-relative h-100 bg-light opacity-75">

                                <!-- Badge -->
                                <span class="badge bg-secondary rounded-pill w-75">
                                    +<?php echo $row['score_value']; ?> Points Available
                                </span>

                                <div class="card-body text-center p-2">

                                    <!-- Icon Circle -->
                                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                                        style="width:70px;height:70px;">
                                        <!-- <img src="<?php // echo base_url(); ?>assets/images/badge-price.svg"
                                            width="30"
                                            class="opacity-50"> -->
                                        <span class="card-img">
                                            <img src="<?php echo $row['achicon']; ?>" width="92" height="92" class="opacity-50">
                                        </span>

                                        <!-- <svg class="opacity-50" width="92" height="92" viewBox="0 0 92 92" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g filter="url(#filter0_dd_6147_12719)">
                                                <path d="M6 42C6 19.9086 23.9086 2 46 2C68.0914 2 86 19.9086 86 42C86 64.0914 68.0914 82 46 82C23.9086 82 6 64.0914 6 42Z" fill="white"/>
                                                <path d="M46 4C66.9868 4 84 21.0132 84 42C84 62.9868 66.9868 80 46 80C25.0132 80 8 62.9868 8 42C8 21.0132 25.0132 4 46 4Z" stroke="#0EA5E9" stroke-width="4"/>
                                                <g clip-path="url(#clip0_6147_12719)">
                                                    <path d="M74.1684 23.2303C75.8088 24.8706 75.8088 27.5346 74.1684 29.175L40.5737 62.7697C38.9333 64.4101 36.2693 64.4101 34.629 62.7697L17.8316 45.9724C16.1912 44.332 16.1912 41.668 17.8316 40.0277C19.472 38.3873 22.1359 38.3873 23.7763 40.0277L37.6079 53.8461L68.2368 23.2303C69.8772 21.5899 72.5412 21.5899 74.1815 23.2303H74.1684Z" fill="#0EA5E9"/>
                                                </g>
                                            </g>
                                        </svg> -->

                                    </div>

                                    <!-- Title -->
                                    <h6 class="fw-bold">
                                        <?php echo $row['category_name']; ?>
                                    </h6>

                                    <!-- Description -->
                                    <p class="text-muted small">
                                        <?php
                                        $desc = str_replace('{{months}}', $rolling_months, $row['description']);
                                        $desc = str_replace('{{count}}', $row['count'], $desc);
                                        echo $desc;
                                        ?>
                                    </p>

                                </div>
                            </div>

                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>   
</div>
