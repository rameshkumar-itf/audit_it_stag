<?php
    
    $aps_score          = $overall['audit_scores'] ?? 0;
    $aps_level          = '';

    $cls_score          = $overall['cls_score'] ?? 0;

    $aps_contribution   = round($aps_score * $overall['aps_factor']);
    $cls_contribution   = round($cls_score * $overall['cls_factor']);

    $totalFPSCon        = round($aps_contribution + $cls_contribution);

?> 
 
 <div class="fps-statement">
     <div class="dashboard">
         <!-- <h1 class="heading mt-3 mb-3">Field Performance Score (FPS)<span class="tool-tip">i<span class="tooltiptext">5 tiers with different incentive structures allocated to each.</span></span></h1> -->
        <!-- modified on 28-12-2026 -->
        
         <!-- new Field Performance Score (FPS) integraton 12-12-2025 -->
         <div class="row">
             <div class="col-md-12 statement mt-4">
                 <div class="row gy-3">
                    <div class="col-md-5">
                        <div class="card bg-white border-0 p-3 primary--card">
                            <?php

                                $dbLevels = $levels;

                                $fpscurrentLevel = null;
                                $fpssnextLevel    = null;

                                $levels = [];

                                foreach ($dbLevels as $k => $row) {

                                    $levels[] = [
                                        "name"  =>  $row['level_name'],
                                        "value" => $row['level_value'],
                                        "color" => $fps_colors[$row['level_name']] ?? "#CCCCCC"
                                    ];

                                    $currentPoint = $row['level_value'];
                                    $nextPoint    = $dbLevels[$k + 1]['level_value'] ?? 100;

                                    // $dashOffset = 0;

                                    if($field_performance_score >= $dbLevels[$k]['level_value']) {
                                        $fpscurrentLevel = $dbLevels[$k];
                                        $fpssnextLevel    = $dbLevels[$k + 1] ?? null;
                                    }
                                }

                                                            
                                if($fpscurrentLevel && $fpssnextLevel) {

                                    $currentfpsPoint = $fpscurrentLevel['level_value'];
                                    $nextfpsPoint    = $fpssnextLevel['level_value'];

                                    $nextTierrange = ($nextfpsPoint !== null) ? max(0, $nextfpsPoint - $field_performance_score) : 0;
                                
                                }else{
                                    $nextTierrange = 0;
                                    
                                }

                                // USER SCORE
                                $userScore = $field_performance_score;
                                $fpsLevel  = $fps_level?? 'Poor';   
                                $maxValue  = 100;

                                ?>


                            <div class="fps-wrapper">
                                <h2 class="heading m-0 title--secondary">
                                    Field Performance Score (FPS)
                                    <!-- <span class="tool-tip">
                                        <svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"/>
                                        </svg>
                                        <span class="col-md-10 tooltiptext2 d-block">
                                            <div class="card progress-status p-3">
                                                <div class="card-body p-0">
                                                    <div class="coc-statement">
                                                        <h1 class="heading mt-0 mb-3">What is Field Performance Score (FPS)?</h1>
                                                        <p>In line with the PIRB Code of Conduct, registered plumbers are required to issue COCs for all regulated plumbing work. This enables PIRB to measure your field performance.</p>

                                                        <p>The Field Performance Score reflects your on-site performance across all COCs completed within the defined reporting period. It combines audit results, workmanship quality, refix behavior, and compliance accuracy into one overall field-performance rating.</p>

                                                        <p>Each job's result is normalized to a common scale so all plumbers are measured fairly, with activity level factored in.</p>

                                                        <p>This score also determines whether performance alerts are issued. Manage it carefully to maintain your professional standing and avoid disciplinary actions.</p>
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
                                            <span>What is Field Performance Score (FPS)?</span>
                                        </div>
                                        '

                                        data-bs-content="
                                                <p>In line with the PIRB Code of Conduct, registered plumbers are required to issue COCs for all regulated plumbing work. This enables PIRB to measure your field performance.</p>
                                                <p>The Field Performance Score reflects your on-site performance across all COCs completed within the defined reporting period. It combines audit results, workmanship quality, refix behavior, and compliance accuracy into one overall field-performance rating.</p>
                                                <p>Each job's result is normalized to a common scale so all plumbers are measured fairly, with activity level factored in.</p>
                                                <p>This score also determines whether performance alerts are issued. Manage it carefully to maintain your professional standing and avoid disciplinary actions.</p>
                                        "
                                        style="cursor:pointer;"
                                    >
                                        <svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
                                        </svg> 
                                    </span>
                                </h2>
                                <div class="row align-items-center">
                                    <div class="current-level my-2">
                                        <span class="rounded-pill px-2 py-1" style="background-color:<?= $fps_colors[$fpsLevel] ?>;">
                                            <?php echo ($fpsLevel) ? ucwords($fpsLevel) : '-'; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="row align-items-center">

                                    <!-- USER SCORE : 2 COLUMNS -->
                                    <div class="col-md-2 text-center p-1">
                                        <div class="fps-percentage" style="color: <?php echo $fps_colors[$fpsLevel]; ?>">
                                            <?php echo $userScore; ?>%
                                        </div>
                                    </div>

                                    <!-- BAR GRAPH : 10 COLUMNS -->
                                    <div class="col-md-10 p-1">

                                        <div class="fps-bar-container">

                                            <?php
                                                for ($i = 0; $i < count($levels); $i++):
                                                    $start  = $levels[$i]["value"];
                                                    $end    = ($i == count($levels) - 1) ? 100 : $levels[$i + 1]["value"];
                                                    $range  = $end - $start;

                                                    $segmentWidth = ($range / $maxValue) * 100;
                                                    // $segmentWidth = 20;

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
                        <?php if($fpssnextLevel){ ?>

                            <div class="card primary--card--top mt-3 p-3 ">
                                <div class="card-body p-0">
                                    <h6 class="m-0 mb-2">Next Level: <?php echo $fpscurrentLevel['level_name']; ?></h6>
                                    <p class="text-base m-0"><?php echo $nextTierrange; ?>% Required to reach <?php echo $fpssnextLevel['level_name']; ?> Tier</p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="col-md-7">
                        <div class="card primary--card">
                            <h1 class="heading m-0 title--secondary">Field Performance Score (FPS) Summary </h1>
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
                                                <td class="status"><div class="truncate"><div class="truncate-content">Audit Performance Score (APS)</div></div></td>
                                                <!-- <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $overall['aps_factor']; ?></div></div></td>
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $aps_score; ?>%</div></div></td> -->
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $aps_contribution ?>%</div></div></td>
                                            </tr>
                                            <tr>
                                                <td class="status"><div class="truncate"><div class="truncate-content">COC Logging Score (CLS)</div></div></td>
                                                <!-- <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $overall['cls_factor']; ?></div></div></td>
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $cls_score; ?>%</div></div></td> -->
                                                <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $cls_contribution; ?>%</div></div></td>
                                            </tr>
                                       
                                            <td class="status"><div class="truncate"><div class="truncate-content">Total (FPS)</div></div></td>
                                            <!-- <td class="status"><div class="truncate"><div class="truncate-content"></div></div></td>
                                            <td class="status"><div class="truncate"><div class="truncate-content"></div></div></td> -->
                                            <td class="text-center status"><div class="truncate"><div class="truncate-content"><?php echo $totalFPSCon; ?>%</div></div></td>
                                        </tbody>
                                    </table>
                                </div>                            
                            </div>
                        </div>
                    </div>
                </div> 
                 

                 <!-- modifyed for new task on  28-01-2026 by Ramesh Kumar R -->
                 <div class="card mt-3 primary--card">
                     <!-- <h1 class="heading mt-3 mb-3">Audits Contributing to the FPS Score</h1> -->
                     <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2"> 
                         <h2 class="heading title--secondary mb-0">Your <?php echo $rollingMonth ?? 'XX'; ?> months Audit Statements</h2>
                        <div class="search newsearch" id="newSearch"></div>
                    </div>

                     <div class="coc-statement">
                        <div class="table-responsive">
                            <table class="table table-striped datatables w-100">
                                <thead>
                                    <tr>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">COC No.</th>
                                        <th class="text-center">Audit Status</th>
                                        <th class="text-center">Client Address</th>
                                        <th class="rotated">Workmanship</th>
                                        <th class="rotated">Plumber Present</th>
                                        <th class="rotated">COC Correctness</th>
                                        <th class="rotated">No Findings</th>
                                        <th class="rotated">Refix Incompleted<br>(Reneged)</th>
                                        <th class="rotated">Refix Completed</th>
                                        <th class="rotated">Cautionary</th>
                                        <th class="rotated">Compliment</th>
                                        <th class="rotated">Audit Performance Score</th>

                                    </tr>
                                </thead>                            
                            </table>
                        </div>


                     </div>
                 </div>
             </div>             
         </div>
         <!-- new Field Performance Score (FPS) integraton 12-12-2025 --> 
     </div>
 </div> 
 <script>
   /** created for server side data rendering on 28-01-2026 by Ramesh kumar R */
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
			language: { "search":"", "searchPlaceholder": "Search","paginate" :{"next" : '<i class="fa-solid fa-chevron-right"></i>', "sPrevious":'<i class="fa-solid fa-chevron-left"></i>'},"emptyTable": "You have 0 Audits."},
			url 	: 	'<?php echo base_url()."plumber/fieldperformancestatus/index/DTFpsstaments"; ?>',
			data	: 	{page : 'plumberaccount'},
			columns : 	[
							{"data": "date","class":'date', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; }},
                            {"data": "coc","class":'number', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data": "audit","class":'status', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data": "address","class":'comment', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "workmanship","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "plumberpresent","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "coccorrectness","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "noaudit","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "refincomplete","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "refcomplete","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "cautionary","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data" : "complement","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
                            {"data": "fps","class":'point', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },

						],
			// data : {pagestatus : '<?//php echo $pagestatus; ?>'},
			target : [3],
			sort : '0',
			destroy : type,
			order: [3,'desc'],
			initcomplete :  function(){
		        $(".dataTables_filter").detach().appendTo('#newSearch');
		    }
		};		
		ajaxdatatables('.datatables', options);
		$('.dataTables_paginate').addClass('next-prev');		
	}
    //  $(document).ready(function() {
    //      $('#fpsTable').DataTable({
    //          pageLength: 10,
    //          lengthChange: false,
    //          searching: true,
    //          ordering: true,
    //          info: true,
    //          autoWidth: false,
    //          responsive: true,
    //          order: [
    //              [0, 'desc']
    //          ], // sort by Date

    //          columnDefs: [{
    //                  orderable: false,
    //                  targets: 5
    //              }, // Disable sorting for Action
    //              {
    //                  className: "text-center",
    //                  targets: "_all"
    //              }
    //          ],

    //          language: {
    //              emptyTable: "No audit records found",
    //              search: "Search audits:",
    //              paginate: {
    //                  previous: "‹",
    //                  next: "›"
    //              }
    //          }
    //      });
    //  });

    function openFPSModal(cocId) {

        // Reset values
        $('#total_noaudit_point, #total_complete_point, #total_incomplete_point, #total_compliment_point, #total_cautionary_point, #workmanship_point, #plumberverification_point, #cocverification_point, #statement_point').text('0');

        // Open modal
        $('#fpsBreakdownModal').modal('show');

        $('#coc_id').text(cocId ?? '');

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