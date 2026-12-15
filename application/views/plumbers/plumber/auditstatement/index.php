<?php

$rootDir = 'plumbers/';


$total          = isset($audits['total']) ? $audits['total']['count'] : 0;
$inprogress     = isset($audits['inprogress']) ? $audits['inprogress']['count'] : 0;
$refixdue       = isset($audits['refixdue']) ? $audits['refixdue']['count'] : 0;

$refixreneged = isset($audits['total_incomplete_point']) ? $audits['total_incomplete_point']['total_incomplete_point'] : 0;

$failure_ratio       = isset($audits['failure_ratio']) ? $audits['failure_ratio']['count'] : 0;
$total_ratio       = isset($audits['total_ratio']) ? $audits['total_ratio']['count'] : 0;

$audit_failed_ratio = 0;
if ($failure_ratio > 0) {
	$failure_percentage = ($failure_ratio / $total_ratio) * 100;
	$audit_failed_ratio = ($failure_percentage > 0) ? ceil($failure_percentage) : 0; //number_format($failure_percentage, 2,".","")
}

// echo '<pre>';
// print_r($audits);
// echo '</pre>';  
?>

<div class="audit-statement mt-3">
	<!-- <h1 class="heading mb-2">Audit Statements<span class="tool-tip ">i<span class="tooltiptext">Shows the progress of each assigned audit.</span></span></h1> -->
	<?php echo $notification; ?>
	<div class="row">
		<div class="status-table col-md-12">

			<div class="coc-card-section">
				<div class="coc-card">
				<div class="coc-innercard">
					<svg width="35" height="30">
						<use href="#infoIcon" fill="#A99B8A"></use>
					</svg>
					<span class="statement-counts"><?php echo $total; ?></span>
				</div>
					<p>Total Audits</p>
				</div>
				<div class="coc-card">
				<div class="coc-innercard">
					<svg width="35" height="30">
						<use href="#toolIcon" fill="#A99B8A"></use>
					</svg>
					<span class="statement-counts"><?php echo $inprogress; ?></span>
               </div>
					<p>In Progress</p>
				</div>
				<div class="coc-card border-blue">
				<div class="coc-innercard">
					<svg width="35" height="30">
						<use href="#multiStarIcon" fill="#5FC1ED"></use>
					</svg>
					<span class="statement-counts"><?php echo $refixdue; ?></span>
				</div>
					<p>Refixes Due</p>
				</div>
				<div class="coc-card border-blue">
				<div class="coc-innercard">
					<svg width="35" height="30">
						<use href="#logoutBlue" fill="#5FC1ED"></use>
					</svg>
					<span class="statement-counts"><?php echo $refixreneged; ?></span>
				</div>
					<p>Refixes Reneged</p>
				</div>
			</div>
			<div class="card primary--card">
				<div class="progress-status" style="display: none;">
					<div class="row">
						<div class="col-md-6">
							<div class="status-count">
								<button class="list active">Total Audits<span><?php echo $total; ?></button>
								<button class="list">In Progress<span><?php echo $inprogress; ?></span></button>
								<button class="list">Refixes Due<span><?php echo $refixdue; ?></span></button>
							</div>
						</div>
						<div class="col-md-6">
							<div class="info text-end"> <!-- Added tool-tip content SRK[21-03-24] -->
								<span class="tool-tip">i<span class="tooltiptext">The percentage of Audits you've Failed compared to the total number of audits.</span></span>
							</div>
							<div class="failed-ratio">
								<div class="circle-big">
									<svg viewBox="0 0 100 100" preserveAspectRatio="none" data-value="<?php echo $audit_failed_ratio; ?>" width="90" height="90">
										<circle r="45" cx="50" cy="50" stroke="#D4D4D4" stroke-opacity="0.5" stroke-width="10" />
										<path class="meter" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="#F44F4F" stroke-width="10" />
										<text x="50" y="38" text-anchor="middle" dominant-baseline="central" class="rank"><?php echo $audit_failed_ratio . '%'; ?></text>
										<text x="50" y="55" text-anchor="middle" dominant-baseline="central" class="performance">Audit Failed</text>
										<text x="50" y="68" text-anchor="middle" dominant-baseline="central" class="performance">Ratio</text>
									</svg>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="search pt-2 pb-3 newsearch" id="newSearch">
					<h2 class="title--secondary m-0">My Audit Statements</h2>
				</div>
				<div class="datas">
					<table class="table datatables">
						<thead>
							<tr>
								<th class="col-md-2">COC no.</th>
								<th class="col-md-1">Status</th>
								<th class="col-md-2">Client</th>
								<th class="col-md-1">Address</th>
								<th class="col-md-1">Date Allocated</th>
								<th class="col-md-1">Refix Due Date</th>
								<!-- <th class="col-md-2">Refix Complete Date</th> -->
								<th class="col-md-1">Auditor</th>
								<th class="col-md-1"></th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="ratingmodal" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form class="ratingform" method="post">
				<div class="modal-header">
					<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
					<h4 class="modal-title">Rating</h4>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Rate your experience with <span class="ratingauditor"></span></label>
								<div id="ratingwrapper"></div>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label>Comments</label>
								<textarea name="comments" id="comments" class="form-control"></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer ratingfooter">
					<input type="hidden" name="rating" id="rating">
					<input type="hidden" name="cocid" class="cocid">
					<input type="hidden" name="auditorid" class="auditorid">
					<button type="submit" class="btn btn-success">Submit</button>
					<button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	var baseurl = '<?php echo base_url(); ?>';
	$(function() {

		$('.circle-big').show();
		var meters = document.querySelectorAll('svg[data-value] .meter');
		meters.forEach((path) => {
			var length = path.getTotalLength();
			var value = parseInt(path.parentNode.getAttribute('data-value'));
			var to = length * ((100 - value) / 100);
			path.getBoundingClientRect();
			path.style.strokeDashoffset = Math.max(0, to);
		});

		var options = {
			lengthmenu: [5],
			lengthchange: '0',
			language: {
				"search": "",
				"searchPlaceholder": "Search",
				"paginate": {
					"next": '<i class="fa-solid fa-chevron-right"></i>',
					"sPrevious": '<i class="fa-solid fa-chevron-left"></i>'
				},
				"emptyTable": "You have 0 available audits."
			},
			url: '<?php echo base_url() . "plumber/auditstatement/index/DTAuditStatement"; ?>',
			data: {
				page: 'plumberauditorstatement'
			},
			columns: [{
					"data": "cocno",
					'class': 'coc-no',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "status",
					'class': 'status',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "consumer",
					'class': 'customer',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "address",
					'class': 'Adress',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "auditordate",
					'class': 'date-allocated',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "refixdate",
					'class': 'refix',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				// { "data": "refixcompletedate",'class':'refix-complete', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
				{
					"data": "auditor",
					'class': 'auditor',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "action",
					'class': 'action',
					'orderable': false,
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "notification",
					'orderable': false,
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				}
			],
			target: [8],
			sort: '0',
			order: [
				[0, 'desc']
			],
			target1: [8],
			visible1: '0',
			createdrow: createdrow,
			rowid: 'cocno',
			initcomplete: function() {
				$(".dataTables_filter").detach().appendTo('#newSearch');
			}
		};

		ajaxdatatables('.datatables', options);
	});

	function createdrow(row, data, dataIndex) {
		if (data.notification == '1') {
			$(row).addClass('tablestripe');
		}
	}

	// $(document).on('click', '.starrating', function(){	

	// 	$('.ratingfooter').hide();
	// 	$('#ratingmodal').modal('show');	
	// 	var cocid 		= $(this).attr('data-cocid');
	// 	var auditorid 	= $(this).attr('data-auditorid');

	// 	$('.cocid').val(cocid);
	// 	$('.auditorid').val(auditorid);		
	// 	$('#comments').val('');
	// 	rating('#ratingwrapper', '#rating', '0');

	// 	ajax('<?php echo base_url() . $rootDir . "ajax/index/ajaxreviewrating"; ?>', {'cocid' : cocid, 'auditorid' : auditorid}, '', { success : function(data){ 
	// 		if(data.status=='1'){				
	// 			$('#comments').val(data.result.comments);
	// 			rating('#ratingwrapper', '#rating', data.result.rating);
	// 		}
	// 		else
	// 		{
	// 			$('.ratingfooter').show();
	// 		}			
	// 	}});
	// });
</script>