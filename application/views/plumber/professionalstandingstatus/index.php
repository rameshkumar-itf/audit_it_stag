<style>
    /* Existing Styles (Keep them) */
    .p-point {
        font-size: 27px;
        font-weight: 800;
        color: #dd8102;
        text-wrap: nowrap;
        margin-left: -19px;
    }

    .circular-progress .p_h_Progress {
        top: 50%;
        width: 112%;
        position: absolute;
        transform: translateY(-50%);
        margin-left: -29px;
    }

    /* CSS RULE to apply the orange border to the highlighted tier */


    /* Ensure the horizontal bar color is set */
    .hmeter.progress_h_bar span {
        background: #dd8102;
        /* Orange fill color for the progress */
    }
    
</style>

<div class="audit-statement">
    <div class="dashboard">

        <?php

        $highlight_level = ($overallScore > 0) ? 'Blue' : '';

        $active_fill_percent = 100;

        // $pss_colors = [
        //     'blue' 		=> '#2babdb',
        //     'bronze' 	=> '#d67d02',
        //     'silver' 	=> '#b4b6bb',
        //     'gold' 		=> '#ffcd00',
        //     'diamond' 	=> '#d1e7ed'
        // ];
        ?>
        <!-- new Professional Standing Status strart -->
        <div class="row">
            <div class="col-md-8 statement">
                <h1 class="heading mt-3 mb-3">Professional Standing Status(PSS)</h1>
                <div class="card">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <div class="points text-center">
                                <span class="p-point" style="color:<?php echo $pss_colors[strtolower($pss_level)]; ?>"><?= $overallScore ?>%</span>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <?php
                            if (!empty($prof_rewards)) {
                                // Title wrapper creation
                                $titles = array_reduce($prof_rewards, function ($carry, $prof_rewards) {
                                    return $carry . '<span class="reward_type reward_' . ucwords($prof_rewards['level']) . '">' . ucwords($prof_rewards['level']) . '</span>';
                                }, '');

                                echo '<div class="circular-progress">';
                                echo '<div class="title-wrapper">';
                                echo $titles;
                                echo '</div>';

                                echo '<div class="progress-wrapper">';

                                // Loop through all rewards to draw icons
                                foreach ($prof_rewards as $index => $prof_reward) {
                                    $level_name = strtolower($prof_reward['level']);
                                    $is_highlighted_level = ($level_name == strtolower($highlight_level));

                                    $icon_fill_percent = 0;
                                    $stroke_color = '#d4d4d4'; // Default grey 

                                    // Rule: Only color/fill if score is greater than 0 AND has achieved this tier's point
                                    if ($overallScore > 0 && $overallScore >= $prof_reward['point']) {
                                        $stroke_color = $pss_colors[strtolower($pss_level)]; 
                                        $icon_fill_percent = 100;
                                    }

                                    // Specific handling for the Blue tier (The first tier)
                                    if ($level_name == 'blue' && $overallScore > 0) {
                                        $icon_fill_percent = $active_fill_percent; // 100% fill
                                        $stroke_color = $pss_colors[strtolower($pss_level)]; 
                                    }

                                    // If overallScore is 0, ensures everything remains grey (handled by initial $icon_fill_percent = 0 and $stroke_color = '#d4d4d4')

                                    // Apply the orange border class if it is the highlighted level AND score > 0
                                    $current_level_class = ($is_highlighted_level && $overallScore > 0) ? ' active-level-border' : '';

                                    // Calculate stroke-dashoffset. Total circumference is 282.78.
                                    $dash_offset = 282.78 - (282.78 * $icon_fill_percent / 100);
                            ?>
                                    <div class="svg_content">
                                        <div class="svg_inn<?= $current_level_class ?>">
                                            <svg
                                                class="cpd_<?php echo $level_name; ?>"
                                                viewBox="0 0 100 100"
                                                preserveAspectRatio="none"
                                                data-value="<?php echo $icon_fill_percent; ?>"
                                                width="100">

                                                <circle
                                                    r="45"
                                                    cx="50"
                                                    cy="50"
                                                    stroke="#d4d4d4"
                                                    stroke-width="10"
                                                    fill="none" />

                                                <path
                                                    class="meter"
                                                    d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0"
                                                    stroke="<?= $stroke_color ?>"
                                                    stroke-width="10"
                                                    fill="none"
                                                    stroke-linecap="round"
                                                    stroke-dasharray="282.78"
                                                    stroke-dashoffset="<?php echo $dash_offset; ?>" />

                                                <image
                                                    href="<?php echo base_url('assets/images/') . $level_name . '.png'; ?>"
                                                    width="65"
                                                    x="18"
                                                    y="17" />
                                            </svg>
                                        </div>
                                    </div>
                                <?php
                                } // end foreach
                                ?>
                                <div class="p_h_Progress">
                                    <div class="hbar_content">
                                        <div class="hmeter h_bar">
                                            <span style="width: 0%;"></span>
                                        </div>
                                        <div class="hmeter h_bar progress_h_bar">
                                            <?php
                                            $width = max(0, min($overallScore, 100));
                                            ?>

                                            <span style="width: <?= $width ?>%;background-color:<?php echo $stroke_color; ?>"></span>
                                        </div>
                                    </div>
                                </div>
                            <?php
                                echo '</div>'; // close progress-wrapper
                                echo '</div>'; // close circular-progress
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="card mt-5">
                    <h1 class="heading mt-3 mb-3">Professional Standing Status (PSS) summary</h1>
                    <div class="coc-statement">
                        <table class="table">
                            <thead>
                                <tr>
                                    <td class="">Component</td>
                                    <td class="text-center">Weighting</td>
                                    <td class="text-center">Score/Value</td>
                                    <td class="text-center">Contribution to Status</td>

                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="status">Field perfomance score</td>
                                    <td class="text-center status"><?php echo $overall['fps_factor']; ?></td>
                                    <td class="text-center status"><?php echo $overall['field_performance_score']; ?>%</td>
                                    <td class="text-center status"><?php echo $fpsContribution; ?>%</td>
                                </tr>
                                <tr>
                                    <td class="status">CPD score</td>
                                    <td class="text-center status"><?php echo $overall['cpd_factor']; ?></td>
                                    <td class="text-center status"><?php echo $overall['cpd_score']; ?>%</td>
                                    <td class="text-center status"><?php echo $cpdContribution; ?>%</td>
                                </tr>
                                <tr>
                                    <td class="status">Professional Bonus</td>
                                    <td class="text-center status"><?php echo $overall['bonus_factor']; ?></td>
                                    <td class="text-center status"><?php echo $overall['bonus_score']; ?>%</td>
                                    <td class="text-center status"><?php echo $bonusContribution; ?>%</td>
                                </tr>
                                <td class="status">Total (PSS)</td>
                                <td class="status"></td>
                                <td class="status"></td>
                                <td class="text-center status"><?php echo $total_pss; ?>%</td>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mt-5">
                    <h1 class="heading mt-3 mb-3">My Certificates and Reports</h1>
                    <div class="coc-statement">
                        <table class="table">
                            <thead>
                                <tr>
                                    <td class="text-center status">Month / Year</td>
                                    <td class="text-center">FPS</td>
                                    <td class="text-center">CPD Score</td>
                                    <td class="text-center">Professional Bonus</td>
                                    <td class="text-center">Total</td>
                                    <td class="text-center">Action</td>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($reports)) { ?>
                                    <?php foreach ($reports as $report) { ?>
                                        <tr>
                                            <td class="text-center status">
                                                <?= date('F Y', strtotime($report['report_month'])) ?>
                                            </td>

                                            <td class="text-center"><?= $report['fps_score'] ?>%</td>
                                            <td class="text-center"><?= $report['cpd_score'] ?>%</td>
                                            <td class="text-center"><?= $report['bonus_score'] ?>%</td>
                                            <td class="text-center"><strong><?= $report['pss_score'] ?>%</strong></td>

                                            <td class="action text-end">
                                                <a href="<?php echo base_url().'plumber/professionalstandingstatus/index/viewReport/' . $report['id'] ?>" target="_blank">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
                                                        <path d="M2 2L11 9.5L2 17" stroke="#10B2EE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </a>
                                                <!-- <a href="<?php //echo base_url().'plumber/professionalstandingstatus/index/viewHtml/' . $report['id'] ?>" target="_blank">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
                                                        <path d="M2 2L11 9.5L2 17" stroke="#10B2EE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </a> -->
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No performance reports found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4 messages">
                <div class="card">
                    <div class="coc-statement">
                        <h1 class="heading mt-3 mb-3">What is Professional Standing Status (PSS)?</h1>
                        <p>Your Professional Standing Status (PPS) represents your combined professional performance and development within the PIRB system.</p>
                        <p>It brings together your field performance (FPS) and your commitment to continuous learning (PCS) into one overall score.</p>
                        <p>The score is weighted across both components - monitor it closely, as it reflects your overall compliance, workmanship quality, and professional engagement.</p>
                        <p>Reminder that your status also determines your place in the PIRB Rewards Programme where higher status levels earn greater recognition and access to exclusive benefits.</p>
                    </div>
                </div>

            </div>
        </div>
        <!-- new Professional Standing Status end -->




    </div>


</div>
