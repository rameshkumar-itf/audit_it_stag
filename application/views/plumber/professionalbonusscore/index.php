<div class="audit-statement">
    <h1 class="heading mb-2">Professional Bonus Score<span class="tool-tip ">i<span class="tooltiptext">Shows the progress of each assigned audit.</span></span></h1>

</div>

<div class="page-header">
    <div class="percentage">
    <span>+<?php echo $total_score; ?>%</span>
</div>
    <div class="percentage-text">
        <p>
            A Professional Bonus may be applied to recognise noteworthy professional conduct or positive trends observed during the reporting period.  Bonuse provide additional acknowledgement for behaviours or outcomes that support overall professionalism and strengthen your standing within the PIRB system.  Where applicable, these uplifts are added after your core scores are calculated and will reflect in your overall status for the period.
        </p>
    </div>
</div>
<div class="page-body">
    <div class="cat-section">

        <?php if (!empty($categories)) {
            foreach ($categories as $cat) { ?>

                <h3 class="title mt-4"><?php echo $cat['category_name']; ?></h3>

                <div class="cat-card-wrapper">

                    <?php if (!empty($cat['achievements'])) {
                        foreach ($cat['achievements'] as $row) { ?>

                            <div class="cat-card">
                                <?php
                                $isUnlocked = in_array($row['id'], $unlocked);
                                ?>

                                <div class="cat-card-header" style="background: <?php echo $cat['colorcode']; ?>;">

                                    <span class="percentage">+<?php echo $row['score_value']; ?>%</span>

                                    <?php if ($isUnlocked) { ?>
                                        <img src="https://www.staging.audit-it.co.za/assets/images/badge-price.svg" alt="badge-price">
                                    <?php } else { ?>
                                        <!-- Locked badge (hidden) -->
                                        <img src="https://www.staging.audit-it.co.za/assets/images/badge-price.svg" alt="badge-price" style="opacity:0.2; filter: grayscale(100%);">
                                    <?php } ?>

                                </div>


                                <div class="cat-body">
                                    <p class="">
                                        <?php echo $row['description']; ?>
                                    </p>
                                    <div class="bar-bg">
                                        <div class="bar-fill " style="width: <?php echo $row['score_value']; ?>%; background: <?php echo $cat['colorcode']; ?>;"></div>
                                    </div>
                                </div>


                            </div>

                    <?php }
                    } ?>

                </div>

        <?php }
        } ?>

    </div>
</div>