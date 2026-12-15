<?php

$colors = $this->config->item('cpd_colors');


$levels = [];
$previousEnd = 0;

foreach ($rewards as $lvl) {

	$reward = $lvl["reward_level"];

    $levels[] = [
        "reward_level" => $lvl["reward_level"],
        "start"        => $previousEnd,
        "end"          => $lvl["points"],   
        "color"        => isset($colors[$reward]) ? $colors[$reward] : "#f3f3f3" // fallback color
    ];

    $previousEnd = $lvl["points"]; 
}

$userPoints = $cpd_score;
$maxPoints = end($levels)["end"];
$cpdLevel = $cpd_level ?? "Inactive";

?>

<style>
	.level-bar {
		height: 14px;
		/* border-radius: 20px; */
		margin: 5px 0;
		position: relative;
		background-color: #f3f3f3;
		/* border: 2px solid transparent; */
		overflow: hidden;
	}

	.level-fill {
		height: 100%;
		/* border-radius: 20px; */
		width: 0;
	}

    .level-label {
        font-weight: 500;
        font-size: 13px;
    }

    .level-label.last-child {
        margin-right: -10px;
    }

    .cpd-graph>div:first-child .level-bar{
        border-radius: 10px 0 0 10px;
    }

    .cpd-graph>div:last-child .level-bar{
        border-radius: 0 10px 10px 0;
    }
    


	/* .level-inactive { border:1px solid #DE0000; }
	.level-limited { border:1px solid #FFFF00; }
	.level-active { border:1px solid #FFAE00; }
	.level-leader { border:1px solid #9BDE00; }
	.level-mastery { border:1px solid #00AB26; } */
</style>

<div class="row">
    <div class="card col-md-12 border-0 bg-white">
            <div class="row align-items-center">
                <div class="col-2 text-center p-0">
                    <h1 id="userPointsDisplay" style="font-size: 26px;font-weight: bold;color: <?php echo $colors[$cpdLevel]; ?>"><?php echo $userPoints; ?></h1>
                    <strong style="font-weight:bold">Points</strong>
                </div>
                <div class="col-10">
                    <div class="d-flex mt-2 g-1 cpd-graph">
                        <?php 
                        $count = count($levels);
                        $maxPoints = $levels[$count - 1]["end"];

                        for ($i = 0; $i < $count; $i++):
                            $start = $levels[$i]["start"];
                            $end   = $levels[$i]["end"];
                            // $width = (($end - $start) / $maxPoints) * 100;
                            $widthValue = [10, 20, 20, 30, 20];
                            $width = $widthValue[$i];
                        ?>

                            <div class="reward-status" style="width: <?php echo $width; ?>%;">
                                
                                <!-- Level Name -->
                                <div class="text-center text-label" style="font-size: 11px; margin-bottom: 5px;">
                                    <?php echo strtoupper($levels[$i]['reward_level']); ?>
                                </div>

                                <!-- Level Bar -->
                                <div>
                                    <div class="level-bar level-<?php echo strtolower($levels[$i]['reward_level']); ?>"
                                        data-start="<?php echo $start; ?>"
                                        data-end="<?php echo $end; ?>">
                                        <div class="level-fill" style="background-color: <?php echo $colors[$cpdLevel]; ?>"></div>
                                    </div>
                                </div>

                                <!-- Start Label -->
                                <div class="d-flex justify-content-between">
                                    <div class="level-label">
                                        <?php echo $start; ?>
                                    </div>
                                    <?php if ($i == $count - 1): ?>
                                        <!-- <div class="level-label last-child">
                                            <?php echo $end; ?>
                                        </div> -->
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endfor; ?>

                    </div>
                </div>
            </div>
    </div>
</div>

<script>

$(document).ready(function () {

    let levels = <?php echo json_encode($levels); ?>;
    let userPoints = <?php echo $userPoints; ?>;
    let maxPoints = levels[levels.length - 1].end;

    // Find current level (for fill color)
    let currentLevelIndex = 0;
    for (let i = 0; i < levels.length; i++) {
        let start = levels[i].start;
        let end = levels[i].end;

        if (userPoints >= start && userPoints < end) {
            currentLevelIndex = i;
            break;
        }
    }

    let fillColor = levels[currentLevelIndex].color;

    //$("#userPointsDisplay").css("color", fillColor);


    $(".level-bar").each(function (index) {

        let start = parseInt($(this).data("start"));
        let end = parseInt($(this).data("end"));
        let totalRange = end - start;

        let fillPercent = 0;

        // CASE 1: user has passed this full range → 100%
        if (userPoints >= end) {
            fillPercent = 100;
        }
        // CASE 2: user is inside this range → partial fill
        else if (userPoints >= start && userPoints <= end) {
            fillPercent = ((userPoints - start) / totalRange) * 100;
        }
        // CASE 3: userPoints < start → 0%
		

        $(this).find(".level-fill").css({
            width: fillPercent + "%",
            //backgroundColor: fillColor
        });
    });

}); 

</script>