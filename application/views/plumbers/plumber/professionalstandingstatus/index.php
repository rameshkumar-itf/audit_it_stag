<?php

		$fpsContribution = $overall['field_performance_score'] * $overall['fps_factor'];
        // print_r($overall);exit();

		$cpdContribution = $overall['cpd_score'] * $overall['cpd_factor'];

		$bonusContribution = $overall['bonus_score'] * $overall['bonus_factor'];

		$fpsContribution = $fpsContribution;

		$cpdContribution = $cpdContribution;

		$bonusContribution = $bonusContribution;

		$total_pss = $fpsContribution + $cpdContribution + $bonusContribution;
        $total_pss = round($total_pss);

        $pss_level   =  $overall['psslevel'] ?? 'blue';

        $pss_images = [
            'active' => base_url('assets/images/circular-star.svg'),
            'developing' => base_url('assets/images/medal.svg'),
            'good' => base_url('assets/images/silver-cup.svg'),
            'advanced' => base_url('assets/images/golden-crown.svg'),
            'distinguished' => base_url('assets/images/green-diamond.svg'),
        ];



?>

<div class="pss-statement">
    <div class="dashboard">
        <?php

        $highlight_level = ($pss_level) ? $pss_level : '';
        $pssScore           = $overall['overallScore'] ?? 0;
        // $pssScore           = 50;

        $active_fill_percent = 100;

        $psscurrentLevel = null;
        $pssnextLevel    = null;

        foreach ($prof_rewards as $k => $row) {

            $currentPoint = $row['point'];
            $nextPoint    = $prof_rewards[$k + 1]['point'] ?? 100;

            // $dashOffset = 0;

            if($pssScore >= $prof_rewards[$k]['point']) {
                $psscurrentLevel = $prof_rewards[$k];
                $pssnextLevel    = $prof_rewards[$k + 1] ?? null;
            }
        }

        if($psscurrentLevel && $pssnextLevel) {

            $currentpssPoint = $psscurrentLevel['point'];
            $nextpssPoint    = $pssnextLevel['point'];

            $nextTierrange = ($nextpssPoint !== null) ? max(0, $nextpssPoint - $pssScore) : 0;
        
        }else{
            $nextTierrange = 0;
            
        }

        
        ?>
        <!-- new Professional Standing Status strart -->
        <div class="row">
            <div class="col-md-12 statement mt-3">
                <div class="row gy-3">
                    <div class="col-lg-7">
                        <div class="card primary--card">
                            <div class="card-body p-0">
                                <h1 class="heading title--secondary mb-2">My Professional Standing
                                    <!-- <span class="tool-tip">
                                        <svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                        </svg> 
                                        <span class="col-md-10 tooltiptext2 d-block p-0"> 
                                            <div class="card progress-status border-0 p-3">
                                                <div class="card-body p-0">
                                                    <div class="">
                                                        <h1 class="heading title--secondary mb-3">What is Professional Standing Status(PSS)?</h1>
                                                        <p>Your Professional Standing Status (PPS) represents your combined professional performance and development within the PIRB system.</p>
                                                        <p>It brings together your field performance (FPS) and your commitment to continuous learning (PCS) into one overall score.</p>
                                                        <p>The score is weighted across both components - monitor it closely, as it reflects your overall compliance, workmanship quality, and professional engagement.</p>
                                                        <p>Reminder that your status also determines your place in the PIRB Rewards Programme where higher status levels earn greater recognition and access to exclusive benefits.</p>
                                                    </div>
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
                                            <span>What is My Professional Status?</span>
                                        </div>
                                        '

                                        data-bs-content="
                                            <p>Your Professional Status represents your combined professional performance and development within the PIRB system.</p>
                                            <p>It brings together your field performance (FPS) and your commitment to continuous learning (PCS) into one overall score.</p>
                                            <p>The score is weighted across both components - monitor it closely, as it reflects your overall compliance, workmanship quality, and professional engagement.</p>
                                            <p>Reminder that your status also determines your place in the PIRB Rewards Programme where higher status levels earn greater recognition and access to exclusive benefits.</p>
                                        "
                                        style="cursor:pointer;"
                                    >
                                        <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                        </svg> 
                                    </span>
                                </h1>
                                 <div class="row align-items-center">                                   
                                   
                                    <div class="col-md-12">

                                        <div class="current-level mb-3">
                                            <span class="rounded-pill px-3 py-2" style="background-color:<?= $pss_colors[strtolower($pss_level)] ?>;color:#fff;">
                                                <?php echo ($pss_level) ? ucwords($pss_level) : 'No Level'; ?>
                                            </span>
                                        </div>
                                        <?php
                                        if (!empty($prof_rewards)) {
                                            // Title wrapper creation
                                            $titles = array_reduce($prof_rewards, function ($carry, $prof_rewards) {
                                                return $carry . '<span class="reward_type reward_' . ucwords($prof_rewards['level']) . '">' . ucwords($prof_rewards['level']) . '</span>';
                                            }, ''); ?>

                                            <!-- <div class="circular-progress" style="display: none;">
                                                <div class="title-wrapper">
                                                    <?php //echo $titles; ?>
                                                </div>

                                                <div class="progress-wrapper mt-4">

                                                    <?php 

                                                        // foreach ($prof_rewards as $index => $prof_reward) {
                                                        //     $level_name = strtolower($prof_reward['level']);                                    
                                                        //     $is_highlighted_level = ($level_name == strtolower($highlight_level));

                                                        //     $icon_fill_percent = 0;
                                                        //     $stroke_color = '#d4d4d4'; 

                                                        //     if ($overallScore >= $prof_reward['point']) {
                                                        //         $stroke_color = $pss_colors[strtolower($pss_level)]; 
                                                        //         $icon_fill_percent = 100;
                                                        //     }

                                                        

                                                        //     $current_level_class = ($is_highlighted_level) ? ' active-level-border' : '';

                                                        //     // Calculate stroke-dashoffset. Total circumference is 282.78.
                                                        //     $dash_offset = 282.78 - (282.78 * $icon_fill_percent / 100);

                                                    ?>
                                                        <div class="svg_content">
                                                            <div class="svg_inn<?= $current_level_class ?>">
                                                                <span style="position: absolute;top: 24%;left: -18px;font-size: 8px;">
                                                                    <?php //echo $prof_reward['point'] ?>%
                                                                </span>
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
                                                        //} // end foreach
                                                    ?>
                                                    <div class="p_h_Progress">
                                                        <div class="hbar_content">                                                        
                                                            <div class="hmeter h_bar progress_h_bar">
                                                                <?php
                                                                // $barWidth = 0;
                                                                // $width = max(0, min($overallScore, 100));
                                                                // if($width == 100){
                                                                //     $barWidth = 100;
                                                                // }else{
                                                                //     $barWidth = $width + 20;
                                                                // }                                                        
                                                                ?>

                                                                <span style="width: <?//= $barWidth; ?>%; background-color:<?//= $pss_colors[strtolower($pss_level)] ?>;"></span>
                                                            </div>
                                                        </div>
                                                    </div>                          
                                                </div>
                                            </div> -->

                                            <div class="new-circular-progress">
                                                <div class="img-sec">
                                                    <?php foreach ($prof_rewards as $index => $prof_reward) : 
                                                        $level_name = strtolower($prof_reward['level']);
                                                        $is_highlighted_level = ($level_name == strtolower($highlight_level));
                                                        $current_level_class = ($is_highlighted_level) ? ' active' : '';
                                                    ?>
                                                    <div class="img-cont<?= $current_level_class; ?>">
                                                        <?php if ($is_highlighted_level) : ?>
                                                            <span style="text-shadow: 0px 0px 2px <?= $pss_colors[strtolower($pss_level)] ?>;">
                                                                <?php echo $pssScore ?>%
                                                            </span>
                                                        <?php endif; ?>
                                                        <img src="<?= $pss_images[$level_name] ?>" alt="<?= $level_name ?>">
                                                    </div>
                                                    <?php endforeach; ?>
                                               
                                                    <div class="progress--bar">
                                                        <?php
                                                           $barWidth = 0;
                                                            $width = max(0, min($pssScore, 100));
                                                            if($width == 100){
                                                                $barWidth = 100;
                                                            }else{
                                                                $barWidth = $width + 20;
                                                            }       

                                                        ?>
                                                        <span class="progress-status" style="width: <?= $barWidth; ?>%;background-color: <?= $pss_colors[strtolower($highlight_level)]; ?>;"></span>
                                                    </div>
                                                </div>
                                    
                                                <div class="progress-inn">
                                                    <?php foreach ($prof_rewards as $index => $prof_reward) : 
                                                        $level_name = strtolower($prof_reward['level']);
                                                        $is_highlighted_level = ($level_name == strtolower($highlight_level));
                                                        $current_level_class = ($is_highlighted_level) ? ' active' : '';
                                                    ?>
                                                    <div class="text-sec<?= $current_level_class; ?>">
                                                        <h4><?= ucfirst($level_name) ?></h4>
                                                        <p><?= $prof_reward['point'] ?>%</p>
                                                    </div>
                                                    <?php endforeach; ?>                                                 
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if($pssnextLevel){ ?>

                            <div class="card primary--card--top mt-3 p-3 ">
                                <div class="card-body p-0">
                                    <h6 class="m-0 mb-2">Next Level: <?php echo $pssnextLevel['level']; ?></h6>
                                    <p class="text-base m-0"><?php echo $nextTierrange; ?>% Required to reach <?php echo $pssnextLevel['level']; ?> Tier</p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="col-lg-5">
                        <div class="card primary--card">
                            <h1 class="heading title--secondary mb-1">Professional Standing Status (PSS) Summary</h1>
                            <div class="coc-statement">                             
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <td class=""><div class="truncate"><div class="truncate-content">Component</div></div></td>
                                                <!-- <td class="text-center"><div class="truncate"><div class="truncate-content">Weighting</div></div></td>
                                                <td class="text-center"><div class="truncate"><div class="truncate-content">Score / Level</div></div></td> -->
                                                <td class="text-center"><div class="truncate"><div class="truncate-content">Contribution to Score</div></div></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="status"><div class="truncate"><div class="truncate-content">Field perfomance score</div></div></td>
                                                <!-- <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php //echo $overall['fps_factor']; ?></div></div></td>
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php //echo $overall['field_performance_score']; ?>%
                                                <?//= !empty($overall['fps_level']) ? '(' . $overall['fps_level'] . ')' : '' ?> 
                                                </div></div></td> -->
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo round($fpsContribution); ?>%</div></div></td>
                                            </tr>
                                            <tr>
                                                <td class="status"><div class="truncate"><div class="truncate-content">CPD score</div></div></td>
                                                <!-- <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php //echo $overall['cpd_factor']; ?></div></div></td>
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php //echo $overall['cpd_score']; ?>%
                                                <?//= !empty($overall['cpd_level']) ? '(' . $overall['cpd_level'] . ')' : '' ?> 
                                                </div></div></td> -->
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo round($cpdContribution); ?>%</div></div></td>
                                            </tr>
                                            <tr>
                                                <td class="status"><div class="truncate"><div class="truncate-content">Professional Recognition</div></div></td>
                                                <!-- <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php //echo $overall['bonus_factor']; ?></div></div></td>
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php //echo $overall['bonus_score']; ?>%
                                                </div></div></td> -->
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo round($bonusContribution); ?>%</div></div></td>
                                            </tr>
                                            <td class="status"><div class="truncate"><div class="truncate-content">Total (PSS)</div></div></td>
                                            <!-- <td class="status"><div class="truncate"><div class="truncate-content"></div></div></td>
                                            <td class="status"><div class="truncate"><div class="truncate-content"></div></div></td> -->
                                            <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $total_pss; ?>%</div></div></td>
                                        </tbody>
                                    </table>
                                </div>                            
                            </div>
                        </div>
                    </div>
                </div>    
              
                <div class="card primary--card mt-5 pss-report-table">
                    <!-- <div class="search pt-2 pb-3"></div> -->
                    <h1 class="heading title--secondary ">Your Previous Month's Professional Standing Certificates</h1>
                    <div class="search pt-2 pb-3 newsearch" id="newSearch">
                        <div class="row datas">
                            <div class="table-responsive">
                                <table class="table datatables">
                                    <thead>
                                        <tr>
                                            <td class="text-center status"><div class="truncate"><div class="truncate-content">Month</div></div></td>
                                            <!-- <td class="text-center"><div class="truncate"><div class="truncate-content">Field Performance</div></div></td> -->
                                            <!-- <td class="text-center"><div class="truncate"><div class="truncate-content">CPD Score</div></div></td> -->
                                            <!-- <td class="text-center"><div class="truncate"><div class="truncate-content">Professional Bonus</div></div></td> -->
                                            <!-- <td class="text-center"><div class="truncate"><div class="truncate-content">Total</div></div></td> -->
                                            <td class="text-center"><div class="truncate"><div class="truncate-content"></div></div></td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                
                                    </tbody>

                                </table> 
                            </div>                       
                        </div>
                    </div>
                </div>
                     
            </div> 
        </div> 
        <!-- new Professional Standing Status end -->

    </div>


</div>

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
                emptyTable: "No PSS reports available"
            },

            // url: '<?php //echo base_url()."plumber/professionalstandingstatus/index/DTpssstaments"; ?>',
            url: '<?php echo base_url()."plumber/professionalstandingstatus/index/DTpssstaments"; ?>',

            columns: [
                { data: "month" },
                // { data: "fps" },
                // { data: "cpd" },
                // { data: "bonus" },
                { data: "action" }
            ],

            order: [[0, 'desc']]
        };

        ajaxdatatables('.datatables', options);
    });
</script>

<!-- <script>

    $(function(){
		datatable(0);
	});		
	function datatable(type){
		if (type == 1) {
			$('#DataTables_Table_0_filter').remove();
		}
		var options = {
			lengthmenu: [5],
			lengthchange: '0',
            language: {
                search: "",
                "searchPlaceholder": "Search",
                paginate: {
                    next: '<i class="fa-solid fa-chevron-right"></i>',
                    previous: '<i class="fa-solid fa-chevron-left"></i>'
                },
                emptyTable: "You have 0 Available COCs in stock."
            },			
            url 	: 	'<?php //echo base_url()."plumber/professionalstandingstatus/index/DTpssstaments"; ?>',
			data	: 	{page : 'plumberaccount'},
			columns : 	[
							{"data": "month"},
                            {"data": "fps"},
                            {"data": "cpd"},
                            {"data": "bonus"},
                            {"data": "action", "orderable": false},

						],
			destroy : type,
			order: [3,'desc'],
			initcomplete :  function(){
		        $(".dataTables_filter").detach().appendTo('#newSearch');
		    }
		};		
		ajaxdatatables('.datatables', options);
		$('.dataTables_paginate').addClass('next-prev');		
	}
</script> -->