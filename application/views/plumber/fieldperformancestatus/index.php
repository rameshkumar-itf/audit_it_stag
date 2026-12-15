 <style>
     .pss-wrapper {
         background: #fff;
         padding: 20px;
         border-radius: 14px;
     }

     .pss-percentage {
         font-size: 26px;
         font-weight: 700;

         color: rgb(255, 176, 0);
     }

     .pss-bar-container {
         display: flex;
         align-items: center;
         margin-top: 10px;
         gap: 4px;
     }

     .pss-segment {
         height: 22px;
         border-radius: 20px;
         position: relative;
         background: #eee;
         overflow: hidden;
         text-align: center;
     }

     .pss-segment-fill {
         height: 100%;
         background: #000;
     }

     .pss-label-top {
         font-size: 12px;
         font-weight: bold;
         text-align: center;
     }

     .pss-label-bottom {
         font-size: 11px;
         display: flex;
         justify-content: space-between;
     }



     .fps-modal {
         border-radius: 16px;
         overflow: hidden;
     }

     .fps-header {
         background: #8a755c;
         color: #fff;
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
         background: #0d6efd;
         color: #fff;
         padding: 6px 16px;
         border-radius: 8px;
         font-size: 14px;
     }

     .modal-content {
         width: 101%;
         margin: auto;
         padding: 20px;
         margin-top: 28px;
         border-radius: 10px;
         animation: bootstrap 0.3s;
         background-color: #ffffff;
     }
 </style>

 <div class="audit-statement">
     <div class="dashboard">
         <h1 class="heading mt-3 mb-3">Field Performance Score (FPS)<span class="tool-tip">i<span class="tooltiptext">5 tiers with different incentive structures allocated to each.</span></span></h1>
         <!-- new Field Performance Score (FPS) integraton 12-12-2025 -->
         <div class="row">
             <div class="col-md-8 statement">

                 <div class="card bg-white border-0 mt-4 p-3">
                     <?php

                        $dbLevels = $levels;



                        // $fps_colors = [
                        //     "Poor"        => "#DE0000",
                        //     "SubPar"      => "#FF8800",
                        //     "Average"     => "#FFAE00",
                        //     "Good"        => "#9BDE00",
                        //     "Exceptional" => "#00AB26",
                        // ];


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


                     <div class="pss-wrapper">

                         <div class="row align-items-center">

                             <!-- USER SCORE : 2 COLUMNS -->
                             <div class="col-md-2 text-center">
                                 <div class="pss-percentage" style="color: <?php echo $fps_colors[$fpsLevel]; ?>">
                                     <?php echo $userScore; ?>%
                                 </div>
                             </div>

                             <!-- BAR GRAPH : 10 COLUMNS -->
                             <div class="col-md-10">

                                 <div class="pss-bar-container">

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
                                             <div class="pss-label-top">
                                                 <?php echo strtoupper($levels[$i]["name"]); ?>
                                             </div>

                                             <div class="pss-segment" style="border: 2px solid <?php echo $levels[$i]["color"]; ?>">
                                                 <div class="pss-segment-fill"
                                                     style="width: <?php echo $fill; ?>%; background:<?php echo $fps_colors[$fpsLevel]; ?>">
                                                 </div>
                                             </div>

                                             <div class="pss-label-bottom">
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

                 <div class="dashabord-audit-statement mt-4">
                     <h1 class="heading">Confidence Modifier</h1>
                     <div class="status-table ">
                         <div class="card">
                             <div class="progress-status">
                                 <div class="status-count">
                                     <button class="list active">Audits Conducted<span><?php echo $audit_conducted; ?></span></button>
                                     <button class="list">Average Field Score<span><?php echo number_format($avgAudit,2); ?>%</span></button>
                                     <button class="list">Confidence Modifier<span><?php echo number_format($confidenceModifier,2); ?></span></button>
                                     <button class="list">Field Performance Score<span><?php echo $userScore; ?>%</span></button>
                                 </div>
                             </div>
                         </div>
                     </div>

                 </div>

                 <div class="card mt-5">
                     <h1 class="heading mt-3 mb-3">Audits Contributing to the FPS Score</h1>
                     <div class="coc-statement">
                         <table class="table table-striped table-hover" id="fpsTable">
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
                                 <?php if (!empty($FPS_Score)) : ?>
                                     <?php foreach ($FPS_Score as $row) : ?>
                                         <tr>
                                             <td class="text-center">
                                                 <?= date('d-m-Y', strtotime($row['auditcompletedate'])) ?>
                                             </td>
                                             <td class="text-center"><?= $row['coc_id'] ?></td>
                                             <td class="text-center">
                                                <?= $this->config->item('auditstatus')[$row['audit_status']] ?? '-' ?>
                                            </td>
                                           <td class="text-center">
                                                <?php
                                                    $fullAddress = array_filter([
                                                        $row['address'] ?? '',
                                                        $row['street'] ?? '',
                                                        $row['city'] ?? ''
                                                    ]);

                                                    echo !empty($fullAddress)
                                                        ? implode(', ', $fullAddress)
                                                        : '-';
                                                ?>
                                            </td>
                                             <td class="text-center">
                                                 <strong><?= $row['score'] ?></strong>
                                             </td>
                                             <td class="text-center action">
                                                 <a href="javascript:void(0);" onclick="openFPSModal(<?= $row['coc_id'] ?>)">
                                                     <svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
                                                         <path d="M2 2L11 9.5L2 17"
                                                             stroke="#10B2EE"
                                                             stroke-width="3"
                                                             stroke-linecap="round"
                                                             stroke-linejoin="round" />
                                                     </svg>
                                                 </a>
                                             </td>
                                         </tr>
                                     <?php endforeach; ?>
                                 <?php endif; ?>
                             </tbody>
                         </table>
                     </div>
                 </div>


             </div>
             <div class="col-md-4 statement">
                 <div class="card progress-status">
                     <div class="coc-statement">
                         <h1 class="heading mt-3 mb-3">What is Field Performance Score (FPS)?</h1>
                         <p>In line with the PIRB Code of Conduct, registered plumbers are required to issue COCs for all regulated plumbing work, this activity enable PIRB to measure your field performance.</p>
                         <p>The Field Performance Score reflects your on-site performance across all COCs completed within the defined reporting period. It combines audit results, workmanship quality, refix behavior, and compliance accuracy into one overall field-performance rating.</p>
                         <p>Each job's result is balanced to a common scale so all plumbers are measured fairly, and your activity level is factored in.</p>
                         <p>This score also determines whether performance alerts are issued. Manage it carefully to maintain your professional standing and avoid disciplinary actions.</p>
                     </div>
                 </div>
             </div>
         </div>

         <!-- new Field Performance Score (FPS) integraton 12-12-2025 -->



     </div>


 </div>
 <!-- modal -->
 <div class="modal fade" id="fpsBreakdownModal" tabindex="-1">
     <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content fps-modal">

             <!-- Header -->
             <div class="modal-header fps-header">
                 <h5 class="modal-title">
                     Breakdown of Audit<br>
                     Contribution to FPS Score
                 </h5>
                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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
                     </div>

                 </div>

                 <!-- Footer -->
                 
                 <div class="fps-total">
                    <span>Calculated Total</span>
                    <span class="fps-total-box" id="calculated_total_point">0</span>
                </div>

             </div>

         </div>
     </div>
 </div>


 <script>
     $(document).ready(function() {
         $('#fpsTable').DataTable({
             pageLength: 10,
             lengthChange: false,
             searching: true,
             ordering: true,
             info: true,
             autoWidth: false,
             responsive: true,
             order: [
                 [0, 'desc']
             ], // sort by Date

             columnDefs: [{
                     orderable: false,
                     targets: 5
                 }, // Disable sorting for Action
                 {
                     className: "text-center",
                     targets: "_all"
                 }
             ],

             language: {
                 emptyTable: "No audit records found",
                 search: "Search audits:",
                 paginate: {
                     previous: "‹",
                     next: "›"
                 }
             }
         });
     });

     function openFPSModal(cocId) {

    // Reset values
    $('#total_noaudit_point, #total_complete_point, #total_incomplete_point, #total_compliment_point, #total_cautionary_point, #workmanship_point, #plumberverification_point, #cocverification_point, #statement_point').text('0');

    // Open modal
    $('#fpsBreakdownModal').modal('show');

    // AJAX call
    $.ajax({
        url: "<?= base_url('plumber/fieldperformancestatus/index/getfpspoints') ?>",
        type: "POST",
        data: { coc_id: cocId },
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
            $('#total_complete_point').text(res.total_complete_point ?? '0');
            $('#total_incomplete_point').text(res.total_incomplete_point ?? '0');
            $('#total_compliment_point').text(res.total_compliment_point ?? '0');
            $('#total_cautionary_point').text(res.total_cautionary_point ?? '0');

            $('#workmanship_point').text(res.workmanship_point ?? '0');
            $('#plumberverification_point').text(res.plumberverification_point ?? '0');
            $('#cocverification_point').text(res.cocverification_point ?? '0');
             $('#statement_point').text(res.statement_point ?? '0');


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

            $('#calculated_total_point').text(calculatedTotal);
        },
        error: function () {
            console.error('FPS API failed');
        }
    });
}
 </script>