<?php 

    $pss_level = $overall['psslevel'] ?? 'Active';

	$overallScore = $overall['overallScore'] ?? 0;

	$highlight_level = ($overallScore > 0) ? $pss_level : '';

	$active_fill_percent = 100;

    $pss_images = [
        'active' => base_url('assets/images/circular-star.svg'),
        'developing' => base_url('assets/images/medal.svg'),
        'good' => base_url('assets/images/silver-cup.svg'),
        'advanced' => base_url('assets/images/golden-crown.svg'),
        'distinguished' => base_url('assets/images/green-diamond.svg'),
    ];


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
<style>
	/* .circular-progress {
		width: 90%;
		position: relative;
	}

	.circular-progress {
		float: left;
	}
	.circular-progress .title-wrapper {
		display: flex;
		width: 100%;
	}
	.circular-progress .title-wrapper span.reward_type {
		width: 20%;
		font-size: 10px;
		font-weight: 600;
		text-align: center;
	}
	.circular-progress .progress-wrapper {
		display: flex;
	}
    .circular-progress .progress-wrapper .svg_content {
        width: 20%;
        text-align: center;
    }
    .circular-progress .progress-wrapper .svg_content .svg_inn {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .circular-progress .progress-wrapper .svg_content .svg_inn {
        width: 80%;
        margin: auto;
        position: relative;
    }

    .circular-progress .progress-wrapper .svg_content .svg_inn svg {
        z-index: 4;
        width: 100%;
        background: #fff;
        gap: 0 !important;
        overflow: visible;
        position: relative;
    }

    .circular-progress .progress-wrapper circle {
        fill: none;
        stroke-dasharray: 0;
    }

    .meter {
        fill: none !important;
        transition: stroke-dashoffset 1s cubic-bezier(0.43, 0.41, 0.22, 0.91);
        transform-origin: center center;
        transform: rotate(-90deg) scaleX(-1);
    }

    .circular-progress .p_h_Progress {
        top: 50%;
        width: 112%;
        position: absolute;
        transform: translateY(-50%);
        margin-left: -29px;
    }

    .hbar_content {
        width: 96%;
        margin: auto;
        position: relative;
    }

    @media screen and (max-width: 1540px) {
        .hmeter {
            height: 8px !important;
        }
    }
    .hmeter {
        width: 100%;
        height: 12px;
        position: absolute;
        background: #d4d4d4;
    }
    .hmeter>span {
        display: block;
        height: 100%;
        background-color: #00aded;
        position: relative;
        overflow: hidden;
    } */

    .score-box{
        text-wrap: wrap;
        height: 54px;
        width:250px;
        padding: 10px;
        /* color: #806A50; */
        font-family: Poppins;
        font-size: 12px;
        text-align: center;
        text-wrap: nowrap;
        /* font-style: normal; */
        font-weight: 600;
        line-height: normal;
        border-radius: 9px;
        border: 1px solid #806A50;
        background-color: #fff;
    }
    .score-box h5{
        font-size: 14px;
        margin-bottom: 5px;
        font-weight: 600;
    }
    .score-box.active {
        background-color: #806A50 !important;
        color: #FFF !important;
    }

    .rounded-4{
        border-radius: 16px !important;
    }
  
    /* Existing Styles (Keep them) */
    .p-point {
        font-size: 27px;
        font-weight: 800;
        color: #dd8102;
        text-wrap: nowrap;
        margin-left: -19px;
    }
/* 
    .circular-progress .p_h_Progress {
        top: 50%;
        width: 106%;
        position: absolute;
        transform: translateY(-50%);
        margin-left: -29px;
    }

    .hmeter.progress_h_bar span {
        background: #2babdb;
        
    } */
    
    .card-title{
        color: #00aded;
    }

    /** added on 20-07-2026 */
    .new-circular-progress {
        position: relative;
    }

    .img-sec {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 9;
    }

    .img-sec .img-cont {
        flex: 1;
        position: relative;
        z-index: 9;
    }

    .new-circular-progress .img-sec .img-cont img {
        object-fit: cover;
        width: 70%;
        height: 100%;
        display: block;
        margin: 0px auto;
    }
    .new-circular-progress .img-sec .img-cont span {
        position: absolute;
        top: 50%;
        left: 50%;
        font-size: 30px;
        color: #fff;
        transform: translate(-48%, -50%);
        font-weight: 700;
    }
    .new-circular-progress .img-sec .img-cont.active img {
        width: 86%;
    }  

    .new-circular-progress .progress--bar {
        position: absolute;
        top: 50%;
        left: 0;
        height: 5px;
        width: 100%;
        background: #F6DADA;
        border-radius: 20px;
        transform: translateY(-50%);
        overflow: hidden;
    }

    .new-circular-progress .progress--bar span.progress-status {
        width: 70%;
        display: block;
        background: #E4CA63;
        height: 100%;
    }

    .new-circular-progress .progress-inn {
        position: relative;
        z-index: 1;
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: center;
    }
    .new-circular-progress .progress-inn .text-sec {
        text-align: center;
        flex: 1;
    }
    .new-circular-progress .progress-inn .text-sec h4 {
        font-family: Inter;
        font-weight: 700;
        font-size: 10px;
        letter-spacing: -0.5px;
        text-align: center;
        color: #9CA3AF;
        margin-bottom: 0px;
    }
    .new-circular-progress .progress-inn .text-sec p {
        font-family: Inter;
        font-weight: 400;
        font-size: 8px;
        line-height: 13px;
        letter-spacing: -0.7px;
        text-align: center;
        color: #9CA3AF;
        margin-bottom: 0;
    }
</style>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Performance Status</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/plumber/index'; ?>">Plumber Register</a></li>

				<li class="breadcrumb-item active">Performance Status</li>

			</ol>

		</div>

	</div>

</div>

<?php 

echo $notification; 

echo isset($menu) ? $menu : '';

?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="p-3">

				<h4 class="card-title">Professional Standing Status for <?php echo $userdata['name'].' '.$userdata['surname']; ?></h4>

				<div class="card bg-white rounded-4 border-0 p-2">
                    <div class="card-body p-2">
                        <div class="row justify-content-around align-items-center">
                            <!-- <div class="col-md-2">
                                <div class="points text-center">
                                    <span class="p-point" style="color:<?php //echo $pss_colors[strtolower($pss_level)]; ?>"><?= $overallScore ?>%</span>
                                </div>
                            </div> -->
                            <div class="col-md-10">                          
                                   
                             <?php
                                        if (!empty($prof_rewards)) {
                                            // Title wrapper creation
                                            $titles = array_reduce($prof_rewards, function ($carry, $prof_rewards) {
                                                return $carry . '<span class="reward_type reward_' . ucwords($prof_rewards['level']) . '">' . ucwords($prof_rewards['level']) . '</span>';
                                            }, ''); ?>                                   
                                         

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
                                                                $barWidth = $width + 16;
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
                
                <div class="card rounded-4 border-0" style="background-color: #DEF2FD;">
                    <div class="card-body">
                        <div class="breakdownbox d-flex justify-content-around">
                            <div class="score-box">
                                <h5>Field Performance</h5>
                                <span><?= $overall['field_performance_score'] ?? 0 ?>%</span>
                            </div>
                            <div class="score-box">
                                <h5>CPD Score</h5>
                                <span><?= $overall['cpd_score'] ?? 0 ?>%</span>
                            </div>
                            <div class="score-box active">
                                <h5>Bonus Score</h5>
                                <span><?= $overall['bonus_score'] ?? 0 ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
				

			</div>

		</div>

	</div>

</div>


