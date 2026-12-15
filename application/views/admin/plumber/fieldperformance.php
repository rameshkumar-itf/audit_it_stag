 <style>
     .fps-wrapper {
         background: #fff;
         padding: 20px;
         border-radius: 14px;
     }

     .fps-percentage {
         font-size: 26px;
         font-weight: 700;
         color: rgb(255, 176, 0);
     }

     .fps-bar-container {
         display: flex;
         align-items: center;
         margin-top: 10px;
         /* gap: 4px; */
     }

     .fps-segment {
         height: 14px;
         /* border-radius: 20px; */
         position: relative;
         background: #eee;
         overflow: hidden;
         text-align: center;
         
     }

     .fps-segment-fill {
         height: 100%;
         background: #000;
     }

     .fps-label-top {

        font-size: 12px;
        font-weight: bold;
        text-align: left;
        padding-left: 3px;
        margin-bottom: 5px;
     }

     .fps-label-bottom {
         font-size: 11px;
         display: flex;
         justify-content: space-between;
     }



     .fps-modal {
         border-radius: 10px;
         overflow: hidden;
     }

     .fps-header {
         /* background: #8a755c; */
         color: #10b2ee;
         padding: 20px;
     }

     .fps-header h5 {
         font-size: 18px;
         line-height: 1.4;
         margin: 0;
     }

     .fps-row {
         display: flex;
         align-items: center;
         justify-content: space-between;
         margin-bottom: 14px;
         font-size: 14px;
     }

     .fps-box {
         min-width: 42px;
         text-align: center;
         padding: 4px 8px;
         border-radius: 6px;
         border: 1px solid #dcdcdc;
         font-weight: 600;
         background: #fff;
     }

     .fps-box.positive {
         color: #1e7e34;
         border-color: #c3e6cb;
     }

     .fps-box.negative {
         color: #c82333;
         border-color: #f5c6cb;
     }

     .fps-total {
         display: flex;
         justify-content: flex-end;
         align-items: center;
         margin-top: 20px;
         gap: 12px;
         font-weight: 600;
     }

      .fps-total-box {
         background: #1e7e34;
         color: #fff;
         padding: 6px 16px;
         border-radius: 8px;
         font-size: 14px;
     }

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
        border-radius: 5px;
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
    .max-box{
        border:1px solid #1e7e34;
        padding: 6px 16px;
        border-radius: 8px;
        font-size: 12px;
     }

    .audit-score-pill{
        background: #10b2ee;
        color: #fff;
        padding: 6px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
     }

     .modal-dialog{
        width:auto !important;
        max-width:50% !important;
     }

    .gap-2 {
        gap: .5rem !important;
    }

    .card-title{
        color: #00aded;
    }

    .fps-bar-container>div:first-child .fps-segment{
        border-radius: 10px 0 0 10px;
    }
    .fps-bar-container>div:last-child .fps-segment {
        border-radius: 0 10px 10px 0;
    }
    
 </style>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Field Performance Status</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/plumber/index'; ?>">Plumber Register</a></li>

				<li class="breadcrumb-item active">Field Performance Status</li>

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

				<h4 class="card-title">Field Performance Status for <?php echo $userdata['name'].' '.$userdata['surname']; ?></h4>

				<div class="card bg-white rounded-4 border-0">
                    <?php

                        $dbLevels = $levels;

                        $levels = [];

                        foreach ($dbLevels as $row) {

                            $levels[] = [
                                "name"  =>  $row['level_name'],
                                "value" => $row['level_value'],
                                "color" => $fps_colors[$row['level_name']] ?? "#CCCCCC"
                            ];
                        }

                        // USER SCORE
                        $userScore = $field_performance_score;
                        $fpsLevel  = $fps_level?? 'Poor';   
                        $maxValue  = 100;
                        ?>


                     <div class="fps-wrapper">

                         <div class="row align-items-center">

                             <!-- USER SCORE : 2 COLUMNS -->
                             <div class="col-md-2 text-center">
                                 <div class="fps-percentage" style="color: <?php echo $fps_colors[$fpsLevel]; ?>">
                                     <?php echo $userScore; ?>%
                                 </div>
                             </div>

                             <!-- BAR GRAPH : 10 COLUMNS -->
                             <div class="col-md-10">

                                 <div class="fps-bar-container">

                                     <?php
                                        for ($i = 0; $i < count($levels); $i++):
                                            $start  = $levels[$i]["value"];
                                            $end    = ($i == count($levels) - 1) ? 100 : $levels[$i + 1]["value"];
                                            $range  = $end - $start;

                                            $segmentWidth = ($range / $maxValue) * 100;

                                            if ($userScore >= $end) {
                                                $fill = 100;
                                            } elseif ($userScore >= $start && $userScore < $end) {
                                                $fill = (($userScore - $start) / $range) * 100;
                                            } else {
                                                $fill = 0;
                                            }
                                        ?>

                                         <div style="width: <?php echo $segmentWidth; ?>%;">
                                             <div class="fps-label-top">
                                                 <?php echo strtoupper($levels[$i]["name"]); ?>
                                             </div>

                                             <div class="fps-segment">
                                                 <div class="fps-segment-fill"
                                                     style="width: <?php echo $fill; ?>%; background:<?php echo $fps_colors[$fpsLevel]; ?>">
                                                 </div>
                                             </div>

                                             <div class="fps-label-bottom">
                                                 <span><?php echo $start; ?>%</span>
                                                 <?php if ($i == count($levels) - 1): ?>
                                                     <span>100%</span>
                                                 <?php endif; ?>
                                             </div>
                                         </div>

                                     <?php endfor; ?>

                                 </div>
                             </div>

                         </div>
                     </div>
                </div>

                <!-- Confidence modifier-->
                
                <h4 class="card-title">Confidence Modifier</h4>

				<div class="card rounded-4 border-0">
                    <div class="breakdownbox d-flex justify-content-between gap-2">
                        <div class="score-box active">
                            <h5>Audits Conducted</h5>
                            <span><?= $audit_conducted ?? 0 ?></span>
                        </div>
                        <div class="score-box">
                            <h5>Average Field Score</h5>
                            <span><?= number_format($avgAudit,2) ?? 0 ?>%</span>
                        </div>
                        <div class="score-box">
                            <h5>Confidence Modifier</h5>
                            <span><?= number_format($confidenceModifier,2) ?? 0 ?></span>
                        </div>
                        <div class="score-box">
                            <h5>Field Performance Score</h5>
                            <span><?= $userScore ?? 0 ?>%</span>
                        </div>
                    </div>
                </div>	

                <!--Audits Contributing-->

                <h4 class="card-title">Audits Contributing to the FPS Score</h4>

                <div class="card bg-white rounded-4 border-0">
                    <div class="m-t-40">
                        <table class="table table-bordered table-striped datatables fullwidth" id="fpsTable">
                            <thead>
                                <tr>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">COC No.</th>
                                    <th class="text-center">Audit Status</th>
                                    <th class="text-center">Client Address</th>
                                    <th class="text-center">Field Score</th>
                                    <th class="text-center"> </th>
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
 <!-- modal -->
 <div class="modal fade" id="fpsBreakdownModal" tabindex="-1">
     <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content fps-modal">

             <!-- Header -->
             <div class="modal-header fps-header d-flex justify-content-between">
                 <h5 class="modal-title">Audit <span id="coc_id"></span> Breakdown
                 </h5>
                 <div class="d-flex gap-2">
                    <span class="audit-score-pill">
                        Audit Score
                    </span>
                    <span class="audit-score-pill" id="fps_score">                   
                    </span>
                 </div>
                 <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button> -->
             </div>

             <!-- Body -->
             <div class="modal-body">
                 <div class="row g-4">

                     <!-- Left column -->
                     <div class="col-6">
                         <div class="fps-row">
                             <span>No Audit Findings</span>
                             <span class="fps-box" id="total_noaudit_point"></span>
                         </div>
                         <div class="fps-row">
                             <span>Refix Completed</span>
                             <span class="fps-box positive" id="total_complete_point"></span>
                         </div>
                         <div class="fps-row">
                             <span>Refix Incomplete</span>
                             <span class="fps-box negative" id="total_incomplete_point"></span>
                         </div>
                         <div class="fps-row">
                             <span>Cautionary</span>
                             <span class="fps-box negative" id="total_cautionary_point"></span>
                         </div>
                         <div class="fps-row">
                             <span>Complement</span>
                             <span class="fps-box" id="total_compliment_point"></span>
                         </div>
                     </div>

                     <!-- Right column -->
                     <div class="col-6">
                         <div class="fps-row">
                             <span>Workmanship</span>
                             <span class="fps-box positive" id="workmanship_point"></span>
                         </div>
                         <div class="fps-row">
                             <span>Plumber Present</span>
                             <span class="fps-box positive" id="plumberverification_point"></span>
                         </div>
                         <div class="fps-row">
                             <span>COC Correctness</span>
                             <span class="fps-box positive" id="cocverification_point"></span>
                         </div>

                         <!-- Footer -->
                        
                        <div class="fps-total mt-5">
                            <span class="fps-total-box">You Achived</span>
                            <span class="fps-total-box" id="calculated_total_point">0</span>
                        </div>
                        <div class="fps-total">
                            <span class="max-box">Max Available</span>
                            <span class="max-box"><?php echo $max_audit; ?> </span>
                        </div>


                     </div>

                 </div>

                 

             </div>

         </div>
     </div>
 </div>

<script>

    var pagestatus 	= '<?php echo $pagestatus; ?>';
    var id		 	= '<?php echo $id; ?>';

	$(function(){

		var column	= 	[

            { "data": "date" },

            { "data": "coc" },

            { "data": "audit" },

            { "data": "address" },

            { "data": "fps" },

            {"data" : "action"}

        ];

		

		// if(pagestatus !=1){

		// 	column.push({'data' : 'action'});

		// 	var target = [4];

		// }else{

		// 	var target = [4];

		// }

		

		var options = {

			url 	: 	'<?php echo base_url()."admin/plumber/index/DTfieldformancestatus"; ?>',

			data 	: 	{ page : 'plumberfieldstatus', archive : pagestatus, id:id},

			columns : 	column,        

			target: [2, 3, 5],

			sort	:	'0'

		};

		

		ajaxdatatables('.datatables', options);
    });

    function openFPSModal(cocId) {

        // Reset values
        $('#total_noaudit_point, #total_complete_point, #total_incomplete_point, #total_compliment_point, #total_cautionary_point, #workmanship_point, #plumberverification_point, #cocverification_point, #statement_point').text('0');

        // Open modal
        $('#fpsBreakdownModal').modal('show');

        $('#coc_id').text(cocId ?? '');

        // AJAX call
        $.ajax({
            url: "<?= base_url('admin/plumber/index/getfpspoints') ?>",
            type: "POST",
            data: { coc_id: cocId,id : id },
            dataType: "json",
            success: function (res) {

                if (!res) return;
                let noAudit        = Number(res.total_noaudit_point ?? 0);
                let complete       = Number(res.total_complete_point ?? 0);
                let incomplete     = Number(res.total_incomplete_point ?? 0);
                let compliment     = Number(res.total_compliment_point ?? 0);
                let cautionary     = Number(res.total_cautionary_point ?? 0);

                let workmanship    = Number(res.workmanship_point ?? 0);
                let plumberPresent = Number(res.plumberverification_point ?? 0);
                let cocCorrect     = Number(res.cocverification_point ?? 0);

                $('#total_noaudit_point').text(res.total_noaudit_point ?? '0');
                $('#total_complete_point').text(parseInt(res.total_complete_point || 0));
                $('#total_incomplete_point').text(res.total_incomplete_point ?? '0');
                $('#total_compliment_point').text(res.total_compliment_point ?? '0');
                $('#total_cautionary_point').text(res.total_cautionary_point ?? '0');

                $('#workmanship_point').text(res.workmanship_point ?? '0');
                $('#plumberverification_point').text(res.plumberverification_point ?? '0');
                $('#cocverification_point').text(res.cocverification_point ?? '0');
                $('#statement_point').text(res.statement_point ?? '0');

                $('#fps_score').text( (res.score ?? '0') );


                let calculatedTotal =
                    noAudit +
                    complete +
                    incomplete +
                    compliment +
                    cautionary +
                    workmanship +
                    plumberPresent +
                    cocCorrect;

                    console.log(calculatedTotal);

                $('#calculated_total_point').text(
                    isNaN(calculatedTotal) ? '0.00' : parseInt(calculatedTotal || 0)
                );
            },
            error: function () {
                console.error('FPS API failed');
            }
        });
    }

</script>

