<style>
	.audit-report .chat .card .chat-container .chatbar_options {

		margin-top: 0px;

	}

	span.chat_img {
		font-size: 12px;
	}

	.chatfile {
		position: relative;
	}

	span.chat_img .chatbar_options.d-flex.align-items-end {
		position: absolute;
		left: 5%;
		top: 0;
	}

	a.chatattachmentdownload {
		position: absolute;
		left: 16%;
		margin-top: -21px;
	}

	.text-right {
		width: fit-content !important;
	}

	.left.text-left {
		width: fit-content !important;
	}

	/***Ster new***/


	.audit-report .chat .card .chatinput .chat-area input {
		padding-left: 30px;
		font-size: 10px;
	}

	.audit-report .chat .card .chatinput .chat-area button.send {
		background: none;
		left: 0;
		top: 5px;
	}

	/**/
	.audit-report .chat .card .chat-container p {
		font-size: 11px;
		line-height: 10px;
	}

	.audit-report .chat .card .chat-container span.name {
		font-size: 12px !important;
		margin-bottom: 8px !important;
		line-height: 10px !important;

	}

	.audit-report .chat .card .chat-container span.message {
		font-size: 13px;
	}

	.audit-report .chat .card .chat-container .right span.mgs_time {
		font-size: 10px;
	}

	.audit-report .chat .card .chat-container .left span.mgs_time {
		font-size: 10px;
	}

	.audit-report .chat .card .chat-container .chatbar_options {
		display: inline-block !important;
	}

	.audit-report .chat .card .chat-container .chatfile {
		text-align: left !important;
		margin-top: 15px;
	}

	.audit-report .chat .card .chat-container .chatfile .chatbar_options i.fa.fa-chevron-down {
		position: relative;
		left: 37px !important;
	}

	.audit-report .chat .card .chat-container .chatfile a.chatattachmentdownload {
		display: inline-block;
		/*    right: -60px !important;*/
		left: 21%;
		position: relative;
		top: -20px !important;
	}

	.audit-report .chat .card .chat-container span.message {
		word-break: break-word;
		text-align: left;
		max-width: 250px;
		height: auto !important;
		/*    */
		border-radius: 20px !important;
		padding-left: 15px;
		padding-top: 10px;
		padding-bottom: 10px;
		padding-right: 15px;
		/*    */

	}

	.audit-report .chat .card .chat-container .right .chat_options {
		/*    top: 28px;*/
		top: 100%;
		right: 0px;
		padding: 4px;
		border-radius: 2px;
		z-index: 999;
	}

	.audit-report .chat .card .chat-container .left .chat_options {
		top: 100%;
		right: 0;
		padding: 4px;
		border-radius: 2px;
		z-index: 999;
	}

	.audit-report .chat .card .chat-container .chatbar_options p a {
		font-size: 10px;
		margin: 0;
		padding: 4px 5px;
	}

	.audit-report .chat .card .chat-container .chatfile .chat_options {
		background: #d9d9d9;
		position: absolute;
		left: 20%;
		z-index: 99;
		padding-top: 3px;
		padding-bottom: 3px;
	}

	.audit-report .chat .card .chat-container .chatfile .chat_options p {
		margin-bottom: 0;
	}

	.audit-report .chat .card .chat-container .right {
		text-align: left !important;
		margin-top: 40px;
		margin-bottom: 40px;
	}

	.audit-report .chat .card .chatinput .chat-area input::placeholder {
		font-size: 9px;
	}

	/***05 feb 2024***/
	.audit-report .chat .card button.send-icon i.fa-solid.fa-angle-right {
		color: #fff;
		font-size: 11px;
		font-weight: 900;
		position: absolute;
		right: 0;
		background-color: #00aded;
		padding: 5px 7px;
		border-radius: 50%;
	}

	.audit-report .chat .card button.send-icon {
		position: absolute;
		border: none;
		right: 8px;
		top: 2px;
		right: 5px;
	}

	.audit-report .chat .card .chat-container .left {
		margin-left: auto;
		margin-top: 40px;
		margin-bottom: 40px;
	}

	.audit-report .chat .card .chat-container .left .d-flex.align-items-end {
		flex-direction: row-reverse;
		gap: 5px;
	}

	.audit-report .chat .card .chat-container p {
		line-height: 10px;
	}

	.audit-report .chat .card div#chatcontent>a {
		margin-bottom: 30px;
	}

	.audit-report .chat .card .chat-container .left span.mgs_time {
		line-height: 10px;
	}

	.chatcontent:empty::before {
		content: "No chats available";
		display: flex;
		align-items: center;
		justify-content: center;
		height: 100px;
		background: #f9f9f9;
		border-radius: 8px;
		color: #aaa;
		font-size: 15px;
	}
</style>

<?php

$datetime 			   = date('d-m-Y H:i:s');
$cocid 				   = isset($result['id']) ? $result['id'] : '';

if ($roletype == '1') {

	$heading = 'Manage Allocted Audits';
} else if ($roletype == '3' || $roletype == '5') {

	$heading = 'Audit Report: ' . $cocid;
}
$pdfimg 				= base_url() . 'assets/images/pdf.png';
$profileimg 			= base_url() . 'assets/images/profile.jpg';
$opprofileimg 			= base_url() . 'assets/images/profile.jpg';
$opfile2 				= isset($result['admin_image']) ? $result['admin_image'] : '';
$pdfimg 				= base_url() . 'assets/images/pdf.png';
$filepath1				= base_url() . 'assets/uploads/auditor/statement/';
$adminreason 			= isset($result['admin_comments']) ? $result['admin_comments'] : '';
$opphotoidurl			= $profileimg;

//COC Details
$datetime 				= date('d-m-Y H:i:s');
$completiondate 		= isset($result['cl_completion_date']) && $result['cl_completion_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';
$name 					= isset($result['cl_name']) ? $result['cl_name'] : '';
$address 				= isset($result['cl_address']) ? $result['cl_address'] : '';
$street 				= isset($result['cl_street']) ? $result['cl_street'] : '';
$number 				= isset($result['cl_number']) ? $result['cl_number'] : '';
$provinceid 			= isset($result['cl_province']) ? $result['cl_province'] : '';
$cityid 				= isset($result['cl_city']) ? $result['cl_city'] : '';

if (isset($result['cl_city']) && $result['cl_city'] > 0) {
	$cityname   =   $this->Managearea_Model->getListCity('row', ['id' => $result['cl_city']]);
	$city_name = $cityname['name'];
} else {
	$city_name = '';
}

$suburbid 				= isset($result['cl_suburb']) ? $result['cl_suburb'] : '';


if (isset($result['cl_suburb']) && $result['cl_suburb'] > 0) {
	$suburbname   =   $this->Managearea_Model->getListSuburb('row', ['id' => $result['cl_suburb']]);
	$suburb_name = $suburbname['name'];
} else {
	$suburb_name = '';
}

$contactno 				= (isset($result['cl_contact_no']) && $result['cl_contact_no'] != '') ? $result['cl_contact_no'] : '';
$alternateno 			= (isset($result['cl_alternate_no']) && $result['cl_contact_no'] != '') ? $result['cl_alternate_no'] : '';
$email     			    = (isset($result['cl_email']) && $result['cl_email'] != '') ? $result['cl_email'] : '';
//$incomplete_coc_reason_id  = (isset($result['incomplete_coc_reason']) && $result['incomplete_coc_reason'] !='' ) ? $result['incomplete_coc_reason'] : '';
$coc_incomplete_reason = (isset($result['as_coc_incomplete_reason']) && $result['as_coc_incomplete_reason'] != '') ? explode(',', $result['as_coc_incomplete_reason']) : '';
// Audit Review
$auditorid 				= isset($result['auditorid']) ? $result['auditorid'] : '';
$auditorname 			= isset($result['auditorname']) ? $result['auditorname'] : '';
$auditormobile 			= isset($result['auditormobile']) ? $result['auditormobile'] : '';
$auditordate 			= isset($result['audit_allocation_date']) && $result['audit_allocation_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['audit_allocation_date'])) : '';
$completiondate 		= isset($result['cl_completion_date']) && $result['cl_completion_date'] != '1970-01-01' ? date('d-m-Y', strtotime($result['cl_completion_date'])) : '';
$audit_statusid 		= isset($result['audit_status']) ? $result['audit_status'] : '';
$auditorstatus 			= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';
$status_class = '';
if (in_array($result['audit_status'], ['2', '6']))
	$status_class = 'upcoming';
elseif (in_array($result['audit_status'], ['1', '4']))
	$status_class = 'completed';
elseif (in_array($result['audit_status'], ['3', '5']))
	$status_class = 'incomplete';
$auditdate 				= isset($result['as_audit_date']) && ($result['as_audit_date'] != '1970-01-01' && $result['as_audit_date'] != '0000-00-00') ? date('d-m-Y', strtotime($result['as_audit_date'])) : '';

$workmanshipid 			= isset($result['as_workmanship']) ? $result['as_workmanship'] : '';
if ($workmanshipid == '' && $roletype == '1') $workmanship = [];

$plumberverification 	= isset($result['as_plumber_verification']) ? $result['as_plumber_verification'] : '';

$cocverification 		= isset($result['as_coc_verification']) ? $result['as_coc_verification'] : '';
$hold 					= isset($result['as_hold']) ? $result['as_hold'] : '';
$reason 				= isset($result['as_reason']) ? $result['as_reason'] : '';
$auditcomplete 			= isset($result['as_auditcomplete']) ? $result['as_auditcomplete'] : '';
$approval_status = isset($result['approval_status']) ? $result['approval_status'] : '';
$refixrefuse 			= isset($result['as_refix_refuse']) ? $result['as_refix_refuse'] : '';
if ($roletype == '3' && $approval_status == '0') {

	$disabled1 = 'disabled';
	$disabled1array = ['disabled' => 'disabled'];
	$disabled2 = '';
	$disabled2array = [];

	$disablebtn = '1';
} elseif ($roletype == '3' && $approval_status == '1') {
	$disabled1 = '';
	$disabled1array = [];
	$disabled2 = 'disabled';
	$disabled2array = ['disabled' => 'disabled'];
} else {

	$disabled1 = '';
	$disabled1array = [];
	$disabled2 = '';
	$disabled2array = [];
}

$plumberid 				= isset($result['u_id']) ? $result['u_id'] : '';
$reviewtableclass		= ['1' => 'review_failure', '2' => 'review_cautionary', '3' => 'review_compliment', '4' => 'review_noaudit'];
$filepath				= base_url() . 'assets/uploads/plumber/' . $plumberid . '/';
$chatfilepath			= base_url() . 'assets/uploads/chat/' . $cocid . '/';
$downloadurl			= base_url() . (isset($downloadattachment) ? $downloadattachment : '');
$chatfilepath	= base_url() . 'assets/uploads/chat/' . $cocid . '/';
$reviewpath 			= base_url() . 'assets/uploads/auditor/statement/';

$as_buttonstatus        = isset($result['as_buttonstatus']) ? $result['as_buttonstatus'] : '';

$strrefixdate 			= !empty($result['ar1_refix_date']) ? date('d-m-Y', strtotime($result['ar1_refix_date'])) : '';
$curdatestr 			= date('d-m-Y', strtotime($datetime));
if ($result['as_onhold_setdate'] && $result['as_onhold_days']) {

	$stop_date = $result['as_onhold_setdate'];
	$onhold_date = date('Y-m-d', strtotime($stop_date . ' +' . $result['as_onhold_days'] . ' day'));
	$current_date = strtotime(date('Y-m-d'));
	$onhold_date = strtotime($onhold_date);

	if ($current_date > $onhold_date) {
		$show = 1;
	} else {
		//$result['audit_status'] =0;
		$show = 0;
		//$settings['refix_period'] ='';
	}
} else {
	$show = 1;
}

if ($settings['refix_period']) {
	if ($result['as_onhold_days']) {

		//$onhold_days = $settings['refix_period'] + $result['as_onhold_days'];
		$onhold_days = $result['as_onhold_days'];
	} else {
		$onhold_days = $settings['refix_period'];
	}
} else {

	$onhold_days = '';
}
if ($pagetype == 'action' && ($as_buttonstatus == '0' || $as_buttonstatus == '')) {

	$pagetype 		= '1';

	$disabled1 		= '';

	$disabled1array = [];
} else if ($pagetype == 'action' && $as_buttonstatus != '0') {

	$pagetype 		= '1';

	$disabled1 		= 'disabled';

	$disabled1array	= ['disabled' => 'disabled'];
} else if ($pagetype == 'view') {

	$pagetype 		= '2';

	$disabled1 		= 'disabled';

	$disabled1array	= ['disabled' => 'disabled'];
}

$installation_score = 0;

$installation_score += isset($result['workmanship_point']) && $result['workmanship_point'] !== ''
	? (int)$result['workmanship_point'] : 0;

$installation_score += isset($result['cocverification_point']) && $result['cocverification_point'] !== ''
	? (int)$result['cocverification_point'] : 0;

$installation_score += isset($result['plumberverification_point']) && $result['plumberverification_point'] !== ''
	? (int)$result['plumberverification_point'] : 0;


$installation_cal = (float) ($installation_score ?? 0);
$audit_cal        = (float) ($result['review_point'] ?? 0);
$max_cal          = (float) ($settings['max_possible_score'] ?? 0);

// Total achieved
$total_cal = $installation_cal + $audit_cal;

// Total achieved
$total_cal = $installation_cal + $audit_cal;

// Format function (no decimals if not needed)
function formatPoints($value)
{
	$value = (float) $value;
	return (floor($value) == $value)
		? number_format($value, 0)
		: number_format($value, 2);
}

// echo '<pre>';
// print_r($reviewlist);
// echo '</pre>';
// echo '<pre>';
// print_r($result);
// echo '</pre>';
// exit;
?>
<div class="audit-report mt-3">
	<div class="row">
		<div class="status-table col-lg-5 col-md-6 col-12">
			<!-- <h1 class="heading"><?php //echo $heading; 
										?></h1> -->
			<div class="card">
				<div class="row">
					<div class="coc-details col-md-12">
						
						<div class="audit-info-card">
							<!-- <div class="row">
								<span class="audit-label">Installation Score</span>
								<span class="audit-value">
									<?php echo ($installation_score >= 0 ? '+' : '') . $installation_score; ?> Points
								</span>
							</div> -->

							<!-- <div class="row">
								<span class="audit-label">Audit Findings Score</span>
								<span class="audit-value">
									<?php
									//$point = (float) ($result['review_point'] ?? 0);

									// Check if decimal exists
									//$formattedPoint = (floor($point) == $point)
										//? number_format($point, 0)   // no decimals
										//: number_format($point, 2);  // keep decimals

									//echo ($point >= 0 ? '+' : '') . $formattedPoint . ' Points';
									?>
								</span>
							</div> -->

							<!-- <div class="row total">
								<span class="audit-label">Overall Score:</span>
								<span class="audit-value">
									<?php
									echo (isset($result['aas_point']) && $result['aas_point'] !== ''
										? (($result['aas_point'] >= 0 ? '+' : '') . $result['aas_point'] . ' Points')
										: '-');
									?>
								</span>
							</div> -->
						</div>
					</div>
					<div class="coc-details col-md-12 pt-3">
						<h4 class="heading">Audit Review</h4>

						<div class="audit-info-card">
							<div class="row pb-2">
								<div class="left">
									<span class="audit-label">Date of Audit</span>
									<div class="audit-text">
										<?php
										echo (!empty($auditdate) ? $auditdate : '-');
										?>
									</div>
								</div>
								<div class="right">
									<span class="audit-label">Status</span>
									<div class="audit-text"><?php echo $auditorstatus; ?></div>
								</div>
							</div>

							<div class="row pb-2">
								<div class="left">
									<span class="audit-label">Workmanship</span>
									<div class="audit-text">
										<?php
										if (!empty($result['as_workmanship'])) {
											echo (
												$result['as_workmanship'] == '1' ? 'Very Poor' : ($result['as_workmanship'] == '2' ? 'Poor' : ($result['as_workmanship'] == '3' ? 'Good' : ($result['as_workmanship'] == '4' ? 'Excellent' : ($result['as_workmanship'] == '5' ? 'Fair' : '-'))))
											);
										} else {
											echo '-';
										}
										?>
									</div>
								</div>
								<div class="right">
									<span class="audit-label">Points</span>
									<div class="audit-text">
										<?php
										echo (isset($result['workmanship_point']) && $result['workmanship_point'] !== ''
											? (($result['workmanship_point'] >= 0 ? '+' : '') . $result['workmanship_point'])
											: '-');
										?>
									</div>
								</div>
							</div>

							<div class="row pb-2">
								<div class="left">
									<span class="audit-label">Licensed Plumber Attended</span>
									<div class="audit-text">
										<?php
										echo (isset($result['as_plumber_verification']) && $result['as_plumber_verification'] !== ''
											? ($result['as_plumber_verification'] == '1' ? 'Yes' : 'No')
											: '-');
										?>
									</div>
								</div>
								<div class="right">
									<span class="audit-label">Points</span>
									<div class="audit-text">
										<?php
										echo (isset($result['plumberverification_point']) && $result['plumberverification_point'] !== ''
											? (($result['plumberverification_point'] >= 0 ? '+' : '') . $result['plumberverification_point'])
											: '-');
										?>
									</div>
								</div>
							</div>

							<div class="row pb-2">
								<div class="left">
									<span class="audit-label">Was the COC completed correctly?</span>
									<div class="audit-text">
										<?php
										echo (isset($result['as_coc_verification']) && $result['as_coc_verification'] !== ''
											? ($result['as_coc_verification'] == '1' ? 'Yes' : 'No')
											: '-');
										?>
									</div>
								</div>
								<div class="right">
									<span class="audit-label">Points</span>
									<div class="audit-text">
										<?php
										echo (isset($result['cocverification_point']) && $result['cocverification_point'] !== ''
											? (($result['cocverification_point'] >= 0 ? '+' : '') . $result['cocverification_point'])
											: '-');
										?>
									</div>
								</div>
							</div>

							<?php if (!empty($result['as_coc_incomplete_reason'])) { ?>
								<div class="row column pb-2">
									<span class="audit-label p-0">Incomplete COC reasoning</span>
									<div class="audit-text"><?php echo $result['as_coc_incomplete_reason']; ?></div>
								</div>
							<?php } ?>
						</div>
					</div>
					<div class="coc-details col-md-12 pt-4">
						<h1 class="heading">Auditor Details</h1>

						<div class="audit-info-card">
							<div class="row pb-2">
								<div class="left">
									<span class="audit-label">Auditor’s Name</span>
									<div class="audit-text"><?php echo $auditorname; ?></div>
								</div>
								<div class="right">
									<span class="audit-label">Contact Number</span>
									<div class="audit-text"><?php echo $auditormobile; ?></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="chat col-md-12">
				<h1 class="heading">Auditor Chat Box <span id="chatviewed"></span></h1>
				<div class="card">
					<!-- <a href="javascript:void(0);" data-url="<?php echo isset($seperatechat) ? base_url() . $seperatechat_plumber . '/' . $roletype : ''; ?>" id="seperatechat">Open in separate chat window</a> -->
					<div class="chatcontent" id="chatcontent"></div>

					<?php if (($pagetype == '1' && $roletype == '5') || ($pagetype == '2' && $roletype == '3' && $auditcomplete != '1')) { ?>

						<div class="chatinput chatfooter">
							<div class="chat-area">
								<div>
									<input type="text" placeholder="Type message...." class="chattext form-control" id="chattext" />
									<button class="send" id="chatattachment"><img src="/assets/general/images/attachment.svg"></button>
								</div>
								<div>
									<!-- <button class="send-icon" id=""><i class="fa-solid fa-angle-right"></i></button> -->
									<button class="send-icon" id="chattext1"><i class="fa-solid fa-angle-right"></i></button>
									<input type="file" name="file" class="displaynone" id="chatattachmentfile" style="display: none;">
								</div>

							</div>
						</div>
					<?php } ?>
				</div>
			</div>
		</div> <!--end -->


		<div class="col-lg-7 col-md-6 col-12">
			<h1 class="heading">Audit Performance Score</h1>
			<div class="performance-score-card">
				<div class="score-card border-blue">
					<!-- <span class="performance-score">
						<?php
						$point = (float) ($result['review_point'] ?? 0);

						// Check if decimal exists
						$formattedPoint = (floor($point) == $point)
							? number_format($point, 0)   // no decimals
							: number_format($point, 2);  // keep decimals

						echo ($point >= 0 ? '+' : '') . $formattedPoint . ' Points';
						?>
					</span> -->
					<span class="performance-score"><?php
													$point = (float) ($installation_score ?? 0);

													// Check if decimal exists
													$formattedPoint = (floor($point) == $point)
														? number_format($point, 0)   // no decimals
														: number_format($point, 2);  // keep decimals

													echo ($point >= 0 ? '+' : '') . $formattedPoint . ' Points';
													?></span>
					<span class="performance-text">Audit Review Score</span>
				</div>
				<!-- <div class="score-card border-blue">
					<span class="performance-score"><?php
													//$point = $result['review_point'];

													// Check if decimal exists
													//$formattedPoint = (floor($point) == $point)
														//? number_format($point, 0)   // no decimals
														//: number_format($point, 2);  // keep decimals

													//echo ($point >= 0 ? '+' : '') . $formattedPoint . ' Points';
													?></span>
					<span class="performance-text">Audit Findings Score</span>
				</div> -->

				<div class="score-card border-blue">
						<span class="performance-score">
						<?php
						$point = (float) ($result['review_point'] ?? 0);

						// Check if decimal exists
						$formattedPoint = (floor($point) == $point)
							? number_format($point, 0)   // no decimals
							: number_format($point, 2);  // keep decimals

						echo ($point >= 0 ? '+' : '') . $formattedPoint . ' Points';
						?>
					</span>
					<!-- <span class="performance-score"><?php
													//$point = $installation_score;

													// Check if decimal exists
													//$formattedPoint = (floor($point) == $point)
														//? number_format($point, 0)   // no decimals
														//: number_format($point, 2);  // keep decimals

													//echo ($point >= 0 ? '+' : '') . $formattedPoint . ' Points';
													?></span> -->
					<span class="performance-text">Installation Score</span>
				</div>
				<div class="score-card border-blue">
					<span class="performance-score">
						<?php echo formatPoints($total_cal) . ' of ' . formatPoints($max_cal) . ' Total Points'; ?>
					</span>
					<span class="performance-text">Current Audit Performance</span>
				</div>

				<div id='score_card' class="score-card border-orange">
					<span id="performance_score" class="performance-score"></span>
					<span id="performance_text" class="performance-text"></span>
				</div>
			</div>
			<!-- New table cards -->
			<div class="col-md-12 mt-3">
				<h1 class="heading">Audit Findings:</h1>
				<div class="audit-finding-cards">
					<?php if ($roletype == '3' && $pagetype == '2') { ?>
						<div class="row notice">
							<div class="col-md-12">
								<span>Notice to licensed plumber</span>
								<p>It is your responsibility to complete your refix’s with in the allocated time. Failure to do so within the allocated time will result in the refix being marked as Audit Complete (with Refix(s)) and relevant remediant action will follow.</p>
							</div>
						</div>
					<?php } ?>

					<!-- Cautionary -->
					<!-- <div class="audit-finding-card orange">
						<div class="audit-finding-card-header">
							<h5>Cautionary</h5>
							<button class="audit-finding-btn orange-btn">View Details</button>
						</div>

						<div class="audit-finding-card-body">
							<div class="audit-finding-card-content">
								<p class="label">Details</p>
								<p class="text">The Hot Water System Malfunctioned at a temperature below 55 Degrees ...</p>
							</div>

							<div class="card-side">
								<img src="https://www.staging.audit-it.co.za/assets/uploads/plumber/163504/NTQz011220163504.jpg" alt="user">
							</div>
						</div>
						<div class="audit-finding-card-footer">
							<span class="label">Score</span>
							<span class="score">-2 Points</span>
						</div>
					</div> -->

					<!-- Failure -->
					<!-- <div class="audit-finding-card red">
						<div class="audit-finding-card-header">
							<h5>Failure</h5>
							<button class="audit-finding-btn red-btn">View Details</button>
						</div>

						<div class="audit-finding-card-body">
							<div class="audit-finding-card-content">
								<p class="label">Details</p>
								<p class="text">The Hot Water System Malfunctioned at a temperature below 55 Degrees ...</p>
							</div>

							<div class="card-side">
								<img src="https://www.staging.audit-it.co.za/assets/uploads/plumber/163504/NTQz011220163504.jpg" alt="user">
							</div>
						</div>
						<div class="audit-finding-card-footer">
							<span class="label">Score</span>
							<span class="score">-22 Points</span>
						</div>
					</div> -->

					<!-- No Findings -->
					<!-- <div class="audit-finding-card sky-blue">
						<div class="audit-finding-card-header">
							<h5>No Findings</h5>
							<button class="audit-finding-btn sky-blue-btn">View Details</button>
						</div>

						<div class="audit-finding-card-body">
							<div class="audit-finding-card-content">
								<p class="label">Details</p>
								<p class="text">The Hot Water System Malfunctioned at a temperature below 55 Degrees ...</p>
							</div>

							<div class="card-side">
								<img src="https://www.staging.audit-it.co.za/assets/uploads/plumber/163504/NTQz011220163504.jpg" alt="user">
							</div>
						</div>
						<div class="audit-finding-card-footer">
							<span class="label">Score</span>
							<span class="score">+5 Points</span>
						</div>
					</div> -->

					<!-- Complement -->
					<!-- <div class="audit-finding-card light-green">
						<div class="audit-finding-card-header">
							<h5>Complement</h5>
							<button class="audit-finding-btn light-green-btn">View Details</button>
						</div>

						<div class="audit-finding-card-body">
							<div class="audit-finding-card-content">
								<p class="label">Details</p>
								<p class="text">The Hot Water System Malfunctioned at a temperature below 55 Degrees ...</p>
							</div>

							<div class="card-side">
								<img src="https://www.staging.audit-it.co.za/assets/uploads/plumber/163504/NTQz011220163504.jpg" alt="user">
							</div>
						</div>
						<div class="audit-finding-card-footer">
							<span class="label">Score</span>
							<span class="score">+5 Points</span>
						</div>
					</div> -->

				</div>
			</div>

			<div class="modal fade" id="reviewViewModal" tabindex="-1">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">

						<div class="modal__header">
							<h1 class="modal__title">Audit Finding Details</h1>
						</div>

						<div class="modal__body">

							<div class="form-group body__content text-start">
								<span class="text__label">Review Type</span>
								<p id="view_reviewtype" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Statement</span>
								<p id="view_statement" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Finding</span>
								<p id="view_finding" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Comments</span>
								<p id="view_comments" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Reference</span>
								<p id="view_reference" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Knowledge Link</span>
								<p id="view_link" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Images</span>
								<div id="view_images" class="d-flex flex-wrap px-2"></div>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Points</span>
								<p id="view_points" class="text px-2"></p>
							</div>

							<div class="form-group body__content text-start">
								<span class="text__label">Status</span>
								<p id="view_status" class="px-2"></p>
							</div>

							<?php if ($result['audit_status'] == '3') { ?>
								<div id="evidenceReviewStatus" class="form-group body__content text-start" style="display:none;">
									<label class="text__label">Evidence Review Status</label>
									<p id="evidenceStatusText" class="px-2 mb-2"></p>

									<!-- <div id="evidenceRejectionReasonWrapper"class="form-group body__content text-start" style="display:none;">
										<label class="text__label">Auditor's Rejection Reason</label>
										<p id="evidenceRejectionReason" class="px-2"></p>
									</div> -->
								</div>
								<div class="form-group body__content text-start" id="correctiveEvidenceSection">

									<span class="text__label">Submit Corrective Action Evidence</span>

									<input type="hidden" id="evidence_finding_id" value="">

									<div class="mb-3 mt-2">
										<label for="evidence_comments" class="form-label text__label">
											Comments
										</label>
										<textarea id="evidence_comments" class="form-control" rows="3" placeholder="Describe the corrective action completed"></textarea>
									</div>

									<!-- <div class="mb-3">
										<label for="evidence_files" class="form-label text__label">
											Upload Evidence
										</label>

										<input type="file"
											id="evidence_files"
											class="form-control"
											accept=".jpg,.jpeg,.png,.webp">

										<small class="text-muted">
											Supported formats: JPG, JPEG, PNG and WebP.
											Select files one at a time.
										</small>
									</div> -->

								<div class="form-section">
									<div class="form-group fieldset-input mb-3">
										<label>Corrective Action Evidence</label>

										<div class="evidence_upload">
											<div class="upload">
												<span class="circle"></span>
												<p>Upload Evidence</p>
												<p><label>Browse</label></p>

												<div id="corrective_evidence_dropzone" class="dropzone">
													<div class="dz-message needsclick">
														Drop files here or Browse
													</div>
												</div>
											</div>
										</div>

										<div id="evidence_preview"
											class="d-flex flex-wrap gap-2 mt-2"></div>

										<div id="evidence_message" class="mt-2"></div>

										<button type="button"
											class="btn btn-primary btn-sm"
											id="submitCorrectiveEvidence">
										Submit Evidence
									</button>
									</div>
								</div>
							<?php } ?>
							<div class="form-group body__content text-start">
								<label class="text__label">Evidence Status:</label>
								<p id="view_evidence_status">-</p>
							</div>

							<div class="form-group body__content text-start">
								<label class="text__label">Plumber Comments:</label>
								<p id="view_plumber_comments">-</p>
							</div>

							<!-- <div class="form-group body__content text-start">
								<label class="text__label">Finding Images:</label>
								<div id="view_images"></div>
							</div> -->

							<div class="form-group body__content text-start">
								<label class="text__label">Plumber Evidence Images:</label>
								<div id="view_evidence_images"></div>
							</div>


						</div>

						<div class="modal__footer">
							<button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
						</div>

					</div>
				</div>
			</div>

		</div>
	</div>
	<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
	<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

	<script type="text/javascript">
		var reviewtype = JSON.parse('<?php echo json_encode($reviewtype); ?>');
		var reviewclass = JSON.parse('<?php echo json_encode($reviewtableclass); ?>');
		var workmanshippt = JSON.parse('<?php echo json_encode($workmanshippt); ?>');
		var plumberverificationpt = JSON.parse('<?php echo json_encode($plumberverificationpt); ?>');
		var cocverificationpt = JSON.parse('<?php echo json_encode($cocverificationpt); ?>');
		var refixcompletept = '<?php echo $refixcompletept; ?>';
		var cautionarypt = '<?php echo $cautionarypt; ?>';
		var complimentpt = '<?php echo $complimentpt; ?>';
		var cpdpt = '<?php echo $cpdpt; ?>';
		var noaudit = '<?php echo $noaudit; ?>';
		var filepath = '<?php echo $filepath; ?>';
		var chatpath = '<?php echo $chatfilepath; ?>';
		var downloadurl = '<?php echo $downloadurl; ?>';
		var reviewpath = '<?php echo $reviewpath; ?>';
		var pdfimg = '<?php echo $pdfimg; ?>';
		var pagetype = '<?php echo $pagetype; ?>';
		var roletype = '<?php echo $roletype; ?>';
		var cocid = '<?php echo $cocid; ?>';
		var plumberid = '<?php echo $plumberid; ?>';
		var auditorid = '<?php echo $auditorid; ?>';
		var fromid = (roletype == '3') ? plumberid : auditorid;
		var toid = (roletype == '3') ? auditorid : plumberid;
		var validator;
		var as_buttonstatus = '<?php echo $as_buttonstatus; ?>';
		var auditstatus = '<?php echo $result['audit_status']; ?>';
		var strrefixdate = '<?php echo strtotime($strrefixdate); ?>';
		var curdatestr = '<?php echo strtotime($curdatestr); ?>';
		var checkuserpermission = '<?php echo $checkuserpermission; ?>';
		var usertype = '<?php echo $userdetails['type']; ?>';

		var segment1 = '<?php echo $this->uri->segment(1);; ?>';
		var dirName = '<?php echo str_replace('/', '', $this->rootDir); ?>';
		var result;
		var reviewcheck = 0;
		checkinsType();

		$(function() {


			if ($('#cocverificationId').prop('class') == 'cocverification active' && $('#cocverificationId').attr('data-val') == '2') {

				$('.audit_coc_reason').removeClass('displaynone');

			}


			$(".active").click(function() {

				if ($(this).val() == '2') {

					$('.audit_coc_reason').removeClass('displaynone');

				} else {

					$('.audit_coc_reason').addClass('displaynone');

				}

			});


			select2('#workmanship, #plumberverification, #cocverification, #province, #city, #suburb, #cocverification_reason');
			citysuburb(['#province', '#city', '#suburb'], ['<?php echo $cityid; ?>', '<?php echo $suburbid; ?>']);
			chat_plumber(['.chattext', '.chatcontent'], [cocid, fromid, toid, roletype, segment1, dirName], [chatpath, pdfimg, downloadurl]);



		});

		window.addEventListener('message', function(e) {

			var splitid = e.data.split('-');

			if (splitid[1]) processparent(splitid[1]);

		}, false);

		function processparent(id) {

			chat_plumber(['.chattext', '.chatcontent'], [cocid, fromid, toid, id, roletype], [chatpath, pdfimg, downloadurl], 'childparent');

		}

		// $(function() {

		// 	var reviewlist = $.parseJSON('<?php echo addslashes(json_encode($reviewlist)); ?>');
		// 	var audit_status = '<?php echo $result["audit_status"]; ?>';
		// 	if (reviewlist.length > 0) {
		// 		$(reviewlist).each(function(i, v) {

		// 			if (v.status == 0 && v.reviewtype == 1) {

		// 				reviewcheck = 1;

		// 			}
		// 			var reviewlistdata = {
		// 				status: 1,
		// 				result: {
		// 					id: v.id,
		// 					reviewtype: v.reviewtype,
		// 					statementname: v.statementname,
		// 					comments: v.comments,
		// 					file: v.file,
		// 					point: v.point,
		// 					status: v.status,
		// 					audit_status: audit_status,
		// 					incomplete_point: v.incomplete_point,
		// 					complete_point: v.complete_point,
		// 					reference: v.reference,
		// 					link: v.link,
		// 					created_at: v.created_at,
		// 					installationtype: v.installationtype,
		// 					subtype: v.subtype
		// 				}
		// 			}

		// 			review(reviewlistdata, 'pageload');

		// 		});

		// 		let totalAvailable = 0;

		// 		reviewlist.forEach(v => {
		// 			if (v.reviewtype == 1 && v.status == 0) {
		// 				let incomplete = parseFloat(v.incomplete_point) || 0;
		// 				let complete = parseFloat(v.complete_point) || 0;

		// 				totalAvailable += (incomplete - complete);
		// 			}
		// 		});

		// 		totalAvailable = parseFloat(totalAvailable) || 0;
		// 		totalAvailable = totalAvailable.toFixed(1).replace('.0', '');

		// 		// ALWAYS show card
		// 		$('#score_card').show();

		// 		if (totalAvailable > 0) {
		// 			$('#performance_score').text(totalAvailable + ' Points Available');
		// 			$('#performance_text').text('by Fixing Failures');
		// 		} else {
		// 			$('#performance_score').text('0 Points Available');
		// 			$('#performance_text').text('No pending failures');
		// 		}
		// 	}

		// });


		// $(function() {

		// 	var reviewlist = $.parseJSON('<?php echo addslashes(json_encode($reviewlist)); ?>');
		// 	console.log(reviewlist);
		// 	var audit_status = '<?php echo $result["audit_status"]; ?>';

		// 	let totalAvailable = 0;

		// 	if (reviewlist.length > 0) {

		// 		$(reviewlist).each(function(i, v) {

		// 			if (v.status == 0 && v.reviewtype == 1) {
		// 				reviewcheck = 1;
		// 			}

		// 			var reviewlistdata = {
		// 				status: 1,
		// 				result: {
		// 					id: v.id,
		// 					reviewtype: v.reviewtype,
		// 					statementname: v.statementname,
		// 					findingtext: v.findingtext,
		// 					comments: v.comments,
		// 					file: v.file,
		// 					point: v.point,
		// 					status: v.status,
		// 					audit_status: audit_status,
		// 					incomplete_point: v.incomplete_point,
		// 					complete_point: v.complete_point,
		// 					reference: v.reference,
		// 					link: v.link,
		// 					created_at: v.created_at,
		// 					installationtype: v.installationtype,
		// 					subtype: v.subtype
		// 				}
		// 			};

		// 			review(reviewlistdata, 'pageload');
		// 		});

		// 		reviewlist.forEach(v => {
		// 			if (v.reviewtype == 1 && v.status == 0) {
		// 				let incomplete = parseFloat(v.incomplete_point) || 0;
		// 				let complete = parseFloat(v.complete_point) || 0;

		// 				totalAvailable += (incomplete - complete);
		// 			}
		// 		});
		// 	}

		// 	totalAvailable = parseFloat(totalAvailable) || 0;
		// 	totalAvailable = totalAvailable.toFixed(1).replace('.0', '');

		// 	$('#score_card').show();

		// 	if (totalAvailable > 0) {
		// 		$('#performance_score').text(totalAvailable + ' Points Available');
		// 		$('#performance_text').text('by Fixing Failures');
		// 	} else {
		// 		$('#performance_score').text('0 Points Available');
		// 		$('#performance_text').text('No pending failures');
		// 	}

		// });
		var auditStatus = '<?php echo $result["audit_status"]; ?>';
		var reviewcheck = 0;

		function loadReviewFindings(reviewtype = '') {
			ajax(
				'<?php echo base_url() . "ajax/index/ajaxreviewfindings"; ?>',
				{
					cocid: '<?php echo $cocid; ?>',
					plumber_id: '<?php echo $plumberid; ?>',
					reviewtype: reviewtype
				},
				renderReviewFindings
			);
		}

		function renderReviewFindings(response) {
			console.log('Review findings API response:', response);

			// Support either a direct array or a response object.
			var reviewlist = Array.isArray(response)
				? response
				: (response && Array.isArray(response.result)
					? response.result
					: (response && Array.isArray(response.reviewlist)
						? response.reviewlist
						: []));

			var totalAvailable = 0;
			reviewcheck = 0;

			reviewlist.forEach(function(v) {
				// Track incomplete Corrective Actions.
				if (String(v.status) === '0' &&
					String(v.reviewtype) === '1') {
					reviewcheck = 1;

					var incomplete = parseFloat(v.incomplete_point) || 0;
					var complete = parseFloat(v.complete_point) || 0;

					totalAvailable += (incomplete - complete);
				}

				var reviewlistdata = {
					status: 1,
					result: {
						id: v.id,
						reviewtype: v.reviewtype,
						statementname: v.statementname,
						findingtext: v.findingtext,
						comments: v.comments,
						file: v.file,
						point: v.point,
						status: v.status,
						audit_status: auditStatus,
						incomplete_point: v.incomplete_point,
						complete_point: v.complete_point,
						reference: v.reference,
						link: v.link,
						created_at: v.created_at,
						installationtype: v.installationtype,
						subtype: v.subtype,
						review_images: Array.isArray(v.review_images) ? v.review_images	: [],
						 // Plumber corrective-action evidence
						evidence_file: v.evidence_file ?? '',
						evidence_status: v.evidence_status ?? '',
						plumber_comments: v.plumber_comments ?? '',
						plumber_evidence_images: Array.isArray(v.plumber_evidence_images) ? v.plumber_evidence_images : [],
					}
				};

				review(reviewlistdata, 'pageload');
			});

			totalAvailable = parseFloat(totalAvailable) || 0;
			totalAvailable = totalAvailable.toFixed(1).replace(/\.0$/, '');

			$('#score_card').show();

			if (Number(totalAvailable) > 0) {
				$('#performance_score').text(
					totalAvailable + ' Points Available'
				);
				$('#performance_text').text('by Fixing Failures');
			} else {
				$('#performance_score').text('0 Points Available');
				$('#performance_text').text('No pending failures');
			}
		}

		$(function() {
			loadReviewFindings();
		});


		// function review(data, type = '') {


		// 	if (data.status == 1) {
		// 		var extrafield = '';
		// 		var dropdown = '';
		// 		var action = '';
		// 		var result = data.result;

		// 		var reviewTypeClass = '';
		// 		if (result.reviewtype == 1)
		// 			reviewTypeClass = 'class="incomplete"';
		// 		else if (result.reviewtype == 2)
		// 			reviewTypeClass = 'class="upcoming"';
		// 		else if (result.reviewtype == 3)
		// 			reviewTypeClass = 'class="completed"';
		// 		else if (result.reviewtype == 4)
		// 			reviewTypeClass = 'style="color:#00aded"';


		// 		$(document).find('.reviewappend[data-id="' + result.id + '"]').remove();
		// 		var status = result.status;
		// 		dropdown = (status == '0') ? 'Incomplete' : 'Complete';
		// 		var appenddata = '\
		// 						<tr>\
		// 							<td class="col-md-1 review"><span ' + reviewTypeClass + '>' + reviewtype[result.reviewtype] + '</span></td>\
		// 							<td class="col-md-1 statement">' + ((result.statementname != null) ? result.statementname : "") + '</td>\
		// 							<td class="col-md-3 comments">' + ((result.comments != null) ? result.comments : "") + '</td>\
		// 							<td class="col-md-1 reference text-center">' + ((result.reference != null) ? result.reference : "") + '</td>\
		// 							<td class="col-md-3 reference">' + ((result.link != null) ? '<a href="' + result.link + '" target="_blank">' + result.link + '</a>' : "") + '</td>\
		// 							<td class="col-md-1 images text-center reviewimageview"></td>\
		// 							<td class="col-md-1 performance text-center">' + ((result.point != null) ? result.point : "") + '</td>\
		// 							<td class="col-md-1 status text-center"><span ' + reviewTypeClass + '>' + dropdown + '</span></td>\
		// 						</tr>\
		// 					';

		// 		$('.reviewtable').append(appenddata);
		// 		if (result.reviewtype == '1') {



		// 			$('#refixid').val(function(i, val) {

		// 				return val + (!val ? '' : ',') + result.id;

		// 			});

		// 		}
		// 		if (result.file != '') mutiplereviewfile(result.file, 2, result.id);
		// 		checkinsType();
		// 	}

		// 	$('#reviewmodal').modal('hide');
		// 	reviewextras();

		// }



		// function review(data, type = '') {
			
		// 	if (data.status == 1) {

		// 		var result = data.result;
		// 		console.log(result);

		// 		var cardClass = '';
		// 		var btnClass = '';
		// 		var title = '';


		// 		// Map review type to card styles
		// 		if (result.reviewtype == 2) {
		// 			cardClass = 'orange';
		// 			btnClass = 'orange-btn';
		// 			title = 'Cautionary';

		// 		} else if (result.reviewtype == 1) {
		// 			cardClass = 'red';
		// 			btnClass = 'red-btn';
		// 			let auditStatus = parseInt(result.audit_status);
		// 			let findingStatus = parseInt(result.status);
		// 			console.log(findingStatus);

		// 			if (auditStatus !== 1 && auditStatus !== 4 && findingStatus === 0) {
		// 				title = 'Failure - Pending';
		// 			} else if (findingStatus === 1) {
		// 				title = 'Failure - Fixed';
		// 			} else if ((auditStatus === 1 || auditStatus === 4) && findingStatus === 0) {
		// 				title = 'Failure - Reneged';
		// 			} else {
		// 				title = 'Failure';
		// 			}


		// 		} else if (result.reviewtype == 4) {
		// 			cardClass = 'sky-blue';
		// 			btnClass = 'sky-blue-btn';
		// 			title = 'No Findings';

		// 		} else if (result.reviewtype == 3) {
		// 			cardClass = 'light-green';
		// 			btnClass = 'light-green-btn';
		// 			title = 'Compliment';

		// 		}

		// 		// Remove existing card if updating
		// 		$(document).find('.audit-finding-card[data-id="' + result.id + '"]').remove();

		// 		// var imageHtml = '';
		// 		// if (result.file != '') {
		// 		// 	imageHtml = '<img src="' + result.file + '" alt="image">';
		// 		// }
		// 		// 				
		// 		let point = result.point ?? 0;
		// 		point = point.toString().trim();

		// 		// Add + only if no sign exists
		// 		if (!point.startsWith('+') && !point.startsWith('-') && point !== '0') {
		// 			point = '+' + point;
		// 		}

		// 		let finalScore = point + ' Points';
		// 		if (result.reviewtype == 1 && point !== '' && point !== '0') {
		// 			finalScore += `<span class="improve-text">*You can improve this score by fixing the issues</span>`;
		// 		}

		// 		var appenddata = `
        //     <div class="audit-finding-card ${cardClass}" data-id="${result.id}">
                
        //         <div class="audit-finding-card-header">
        //             <h5>${title}</h5>
        //             <button class="audit-finding-btn ${btnClass} view-details-btn" 
		// 			data-result='${JSON.stringify(result)}'>
		// 			View Details
		// 		</button>
        //         </div>

        //         <div class="audit-finding-card-body">
        //             <div class="audit-finding-card-content">
        //                 <p class="label">Details</p>
        //                 <p class="text">${result.comments ?? ''}</p>
        //             </div>

        //            <div class="card-side reviewimageview" data-id="${result.id}"><div class="pswp-gallery"></div></div>
        //         </div>

        //         <div class="audit-finding-card-footer">
        //             <span class="label">Score</span>
        //            <span class="score">${finalScore}</span>
        //         </div>

        //     </div>
        // `;

		// 		// Append to card container instead of table
		// 		$('.audit-finding-cards').append(appenddata);

		// 		if (result.file != '') {
		// 			mutiplereviewfile(result.file, 2, result.id);
		// 		} else {
		// 			mutiplereviewfile('', 2, result.id);
		// 		}

		// 		// Existing logic
		// 		if (result.reviewtype == '1') {
		// 			$('#refixid').val(function(i, val) {
		// 				return val + (!val ? '' : ',') + result.id;
		// 			});
		// 		}

		// 		checkinsType();
		// 	}

		// 	$('#reviewmodal').modal('hide');
		// 	reviewextras();
		// }


		function review(data, type = '') {
			if (data.status == 1) {
				var result = data.result || {};

				// Support both the existing object and the new API object.
				result.findingtext = result.findingtext ?? result.findings ?? '';
				result.comments = result.comments ?? result.auditor_comments ?? '';
				result.file = result.file ?? '';

				var cardClass = '';
				var btnClass = '';
				var title = '';

				// Map review type to card styles.
				switch (String(result.reviewtype)) {
					case '2':
						cardClass = 'orange';
						btnClass = 'orange-btn';
						title = 'Cautionary';
						break;

					case '1': {
						cardClass = 'red';
						btnClass = 'red-btn';

						var auditStatus = parseInt(result.audit_status, 10);
						var findingStatus = parseInt(result.status, 10);

						if (
							auditStatus !== 1 &&
							auditStatus !== 4 &&
							findingStatus === 0
						) {
							title = 'Corrective Actions - Pending';
						} else if (findingStatus === 1) {
							title = 'Corrective Actions - Fixed';
						} else if (
							(auditStatus === 1 || auditStatus === 4) &&
							findingStatus === 0
						) {
							title = 'Corrective Actions - Reneged';
						} else {
							title = 'Corrective Actions';
						}

						break;
					}

					case '4':
						cardClass = 'sky-blue';
						btnClass = 'sky-blue-btn';
						title = 'No Findings';
						break;

					case '3':
						cardClass = 'light-green';
						btnClass = 'light-green-btn';
						title = 'Compliment';
						break;

					default:
						cardClass = '';
						btnClass = '';
						title = 'Finding';
				}

				// Remove the existing card before re-rendering.
				$('.audit-finding-card')
					.filter(function () {
						return String($(this).attr('data-id')) === String(result.id);
					})
					.remove();

				// Format the score.
				var point = String(result.point ?? 0).trim();

				if (
					point !== '' &&
					point !== '0' &&
					!point.startsWith('+') &&
					!point.startsWith('-')
				) {
					point = '+' + point;
				}

				var finalScore = (point || '0') + ' Points';

				if (String(result.reviewtype) === '1' && point !== '' && point !== '0') {
					finalScore +=
						'<span class="improve-text">' +
						'*You can improve this score by fixing the issues' +
						'</span>';
				}

				// Escape values inserted into HTML text.
				var escapeHtml = function (value) {
					return String(value ?? '').replace(/[&<>"']/g, function (char) {
						return {
							'&': '&amp;',
							'<': '&lt;',
							'>': '&gt;',
							'"': '&quot;',
							"'": '&#39;'
						}[char];
					});
				};

				// Safely serialize the complete result for the View Details button.
				var resultJson = JSON.stringify(result)
					.replace(/&/g, '\\u0026')
					.replace(/</g, '\\u003c')
					.replace(/>/g, '\\u003e')
					.replace(/'/g, '&#39;');

				var appenddata = `
					<div class="audit-finding-card ${cardClass}"
						data-id="${escapeHtml(result.id)}">

						<div class="audit-finding-card-header">
							<h5>${title}</h5>

							<button
								type="button"
								class="audit-finding-btn ${btnClass} view-details-btn"
								data-result='${resultJson}'>
								View Details
							</button>
						</div>

						<div class="audit-finding-card-body">
							<div class="audit-finding-card-content">
								<p class="label">Details</p>
								<p class="text">${escapeHtml(result.comments)}</p>
							</div>

							<div class="card-side reviewimageview"
								data-id="${escapeHtml(result.id)}">
								<div class="pswp-gallery"></div>
							</div>
						</div>

						<div class="audit-finding-card-footer">
							<span class="label">Score</span>
							<span class="score">${finalScore}</span>
						</div>
					</div>
				`;

				$('.audit-finding-cards').append(appenddata);

				// Render auditor finding images.
				// Use the existing image-library renderer.
				if (result.review_images && result.review_images.length > 0) {
					mutiplereviewfile(
						result.review_images.map(function (image) {
							return image.url;
						}).join(','),
						2,
						result.id
					);
				} else if (result.file) {
					mutiplereviewfile(result.file, 2, result.id);
				} else {
					mutiplereviewfile('', 2, result.id);
				}

				// Preserve the existing corrective-action ID list.
				if (String(result.reviewtype) === '1') {
					var currentIds = ($('#refixid').val() || '')
						.split(',')
						.filter(Boolean);

					if (!currentIds.includes(String(result.id))) {
						currentIds.push(String(result.id));
					}

					$('#refixid').val(currentIds.join(','));
				}

				checkinsType();
			}

			$('#reviewmodal').modal('hide');
			reviewextras();
		}


		// function mutiplereviewfile(file, type, id = '') {


		// 	if (file != '') {

		// 		var filesplit = file.split(',');

		// 		$(filesplit).each(function(i, v) {

		// 			var ext = v.split('.').pop().toLowerCase();

		// 			if (ext == 'jpg' || ext == 'jpeg' || ext == 'png') {

		// 				var filesrc = reviewpath + v;

		// 				var fileurl = reviewpath + v;

		// 			} else if (ext == 'pdf') {

		// 				var filesrc = '<?php echo base_url() . "assets/images/pdf.png" ?>';

		// 				var fileurl = reviewpath + v;

		// 			}


		// 			/* 14/04/2023 - Image popup*/
		// 			if (type == 1) {

		// 				$('.rfileappend').append('<div class="multipleupload"><input type="hidden" value="' + v + '" name="file[]"><a data-lightbox="img" href="' + fileurl + '" ><img src="' + filesrc + '" width="100"></a><i class="fa fa-times"></i></div>');

		// 			} else {

		// 				if (id != '') $(document).find('.reviewimageview').append('<div class="image-center"><span class="image"><a data-lightbox="img" href="' + fileurl + '" ><img src="' + filesrc + '" width="50" height="50"></a></span></div><br>');
		// 			}

		// 		})

		// 		const lb = lightbox();

		// 	} else {
		// 		$(document).find('.reviewimageview').append('<div class="image-center"><span class="image">-</span></div><br>');
		// 	}

		// }
		// function mutiplereviewfile(file, type, id = '') {

		// 	if (file != '') {

		// 		var filesplit = file.split(',');

		// 		$(filesplit).each(function(i, v) {

		// 			var ext = v.split('.').pop().toLowerCase();

		// 			if (ext == 'jpg' || ext == 'jpeg' || ext == 'png') {
		// 				var filesrc = reviewpath + v;
		// 				var fileurl = reviewpath + v;
		// 			} else if (ext == 'pdf') {
		// 				var filesrc = '<?php echo base_url() . "assets/images/pdf.png" ?>';
		// 				var fileurl = reviewpath + v;
		// 			}

		// 			if (type == 1) {					

		// 			$('.reviewimageview .pswp-gallery').append(
		// 				'<div class="multipleupload">\
		// 					<input type="hidden" value="' + v + '" name="file[]">\
		// 					<a class="pswp-link" href="' + fileurl + '">\
		// 						<img src="' + filesrc + '" width="100">\
		// 					</a>\
		// 					<i class="fa fa-times"></i>\
		// 				</div>'
		// 			);

		// 			} else {

		// 				if (id != '') {
		// 					$(document)
		// 						.find('.reviewimageview[data-id="' + id + '"] .pswp-gallery')
		// 						.append(
		// 							'<div class="image-center">' +
		// 							'<span class="image">' +
		// 							'<a class="pswp-link" href="' + fileurl + '">' +
		// 							'<img src="' + filesrc + '" width="50" height="50">' +
		// 							'</a></span></div>'
		// 						);
		// 				}
		// 			}

		// 		});

		// 		// const lb = lightbox();
		// 		initLightbox();

		// 	} else {

		// 		$(document)
		// 			.find('.reviewimageview[data-id="' + id + '"]')
		// 			.append('<div class="image-center"><span class="image"></span></div>');
		// 	}
		// }
		function mutiplereviewfile(file, type, id = '') {

			if (!file) return;

			var filesplit = file.split(',');


			$(filesplit).each(function(i, v) {

				var ext = v.split('.').pop().toLowerCase();

				var filesrc, fileurl;
				var attribute = '';

				if (ext == 'jpg' || ext == 'jpeg' || ext == 'png') {
    				filesrc = '<?php echo base_url(); ?>' + v;
					fileurl = v;
					attribute = 'class="pswp-link"';

				} else if (ext == 'pdf') {
					filesrc = '<?php echo base_url() . "assets/images/pdf.png" ?>';
					fileurl = reviewpath + v;
					attribute = 'target="_blank"';
				}

				// LOAD IMAGE FIRST
				// var img = new Image();
				// img.src = fileurl;

				// img.onload = function() {

				// 	var w = this.naturalWidth;
				// 	var h = this.naturalHeight;


				if (type == 1) {

					$('.reviewimageview .pswp-gallery').append(
						'<div class="multipleupload">\
								<input type="hidden" value="' + v + '" name="file[]">\
								<a ' + attribute + ' href="' + fileurl + '">\
									<img src="' + filesrc + '" width="100">\
								</a>\
								<i class="fa fa-times"></i>\
							</div>'
					);

				} else if (id != '') {

					$('.reviewimageview[data-id="' + id + '"] .pswp-gallery')
						.append(
							'<div class="image-center">' +
							'<span class="image">' +
							'<a ' + attribute + ' href="' + fileurl + '" >' +
							'<img src="' + filesrc + '" width="50" height="50">' +
							'</a></span></div>'
						);
				}

				initLightbox();
				//};

			});
		}

		$(document).on('click', '.reviewremove', function() {



			var last_reviewID = $(".reviewtable").find("tr").last().find(':last-child').find('.reviewremove').attr('data-id');

			var _this = $(this);

			if (roletype === '1') {

				if ($('#reasontext').val() !== '' || $('#reasontext').val() === 'NaN') {
					/*** Start - Comment lines on 08/07/2022***/
					/*if ($(this).attr('data-id') === last_reviewID) {

						alert('Please choose other review to delete or add new review to delete this review');

						return false;

					}else{*/
					/*** End ***/

					/*$('#delete_reviewstmt').val(function(i,val) { 

					    return val + (!val ? '' : ',') + _this.attr('data-stmt-name');

					});

					$('#delete_reviewtype').val(function(i,val) { 

					    return val + (!val ? '' : ',') + _this.attr('data-rtype');

					});*/



					/* Get review deatails */

					/*ajax('<? php // echo base_url()."ajax/index/ajaxreviewaction"; 
							?>', {'id' : _this.attr('data-id'), 'action' : 'edit', 'action2' : 'deleterview', "roletype" : roletype}, fetchdeleteReviewData);*/

					$('#deletemodal').modal('show');



					$('.proceed_delete').click(function() {

						if ($('#reviewreason2').val() === '' && $('#reviewreason2').val() === '') {

							alert('Please enter reason before delete the review');

							return false;

						} else {

							ajax('<?php echo base_url() . "ajax/index/ajaxreviewaction"; ?>', {
								'id': _this.attr('data-id'),
								'action': 'delete',
								'reasontext': $('#reviewreason2').val(),
								'image3': $('.photo').val(),
								"roletype": roletype
							}, reviewremove);

							_this.parent().parent().remove();

							reviewextras();



							$('.attachmenthidden').valid();



							var str = $('#refixid').val();

							var strArray = str.split(',');

							for (var i = 0; i < strArray.length; i++) {

								if (strArray[i] === $(this).attr('data-id')) {

									strArray.splice(i, 1);

									$('#refixid').val(strArray.join(","));

								}

							}

							$('#deletemodal').modal('hide');

						}

					});

					//}/*Comment lines on 08/07/2022*/



				} else {

					alert('Please fill the Reason');

					return false;

				}

			} else if (roletype === '5') {

				ajax('<?php echo base_url() . "ajax/index/ajaxreviewaction"; ?>', {
					'id': $(this).attr('data-id'),
					'action': 'delete'
				}, reviewremove);

				$(this).parent().parent().remove();

				reviewextras();



				$('.attachmenthidden').valid();



				var str = $('#refixid').val();

				var strArray = str.split(',');

				for (var i = 0; i < strArray.length; i++) {

					if (strArray[i] === $(this).attr('data-id')) {

						strArray.splice(i, 1);

						$('#refixid').val(strArray.join(","));

					}

				}

			}

			/* 28/10/2022 */
			checkinsType();

		})


		function reviewremove(data) {}

		function reviewmodalclear(data = '') {

			$('.section1, .section2, .section3').addClass('displaynone');

			if (data == '') $('.r_reviewtype').prop('checked', false);



			$('#incompletepoint, #completepoint, #cautionarypoint, #complimentpoint, #noauditpoint').val(0);

			$('.r_auditorreportlist, .r_installationtype, .r_reference, .r_link, .r_comments, .r_file, .r_point, .r_id').val('');

			subtypereportinglist(['#r_installationtype', '#r_subtype', '#r_statement','#r_finding'], ['', ''], reviewpoint);

			$('.rfileappend').html('');

			$('.reviewform').find("p.error_class_1").remove();

			$('.reviewform').find(".error_class_1").removeClass('error_class_1');



			$('.attachmenthidden').valid();

		}

		function reviewextras() {

			if ($(document).find('.reviewappend').length) {

				$('.reviewnotfound').hide();

				$('.attachmenthidden').val('1');

			} else {

				$('.reviewnotfound').show();

				$('.attachmenthidden').val('');

			}



			refixcheck()

		}

		function refixcheck() {

			var refuserefix = '<?php echo $refixrefuse; ?>';

			var refixperiod = '<?php echo $onhold_days; ?>';

			var dbrefixdate = '<?php echo $result['ar1_refix_date']; ?>';



			$('.refix_wrapper, .report_wrapper, .auditcomplete_wrapper, .refixmodaltext, #submitreport1, .refixcompletedate_wrapper').addClass('displaynone');

			if (pagetype != '2') {

				$('#refixcompletedate').val('');

			}

			$('.reviewtyperadio').removeClass('displaynone');



			if (refixperiod == '0') {

				$('#refuserefix').prop('checked', true);

				$('#refuserefix').val(1);

			} else if (refixperiod != '0') {

				if (refuserefix != '1') {

					$('#refuserefix').prop('checked', false);

					$('#refuserefix').val(0);

				}

				// else if(refuserefix =='1'){

				// 	$('#submitreport1').removeClass('displaynone');

				// }

			}





			$('#refuserefix').click(function() {

				if ($(this).is(':checked')) {

					// $('#submitreport1, .auditcomplete_wrapper').removeClass('displaynone');

					$('.auditcomplete_wrapper').removeClass('displaynone');

					$('#refuserefix').val(1);

				} else {
					/* 22/10/2022 */
					if (!$('#plumberrefix').is(':checked'))
						$('.auditcomplete_wrapper').addClass('displaynone');

					$('#submitreport1').addClass('displaynone');

					$('#refuserefix').val(0);

				}



			});



			var reportcheck = 0;

			var newdate;



			$(document).find('.reviewappend').each(function() {

				var reviewtypecolumn = $(this).find('td:eq(0)').attr('data-reviewtype');

				var statuscolumn = $(this).find('.reviewstatus').val();

				//alert("reviewtypecolumn"+reviewtypecolumn);//1

				//alert("statuscolumn"+statuscolumn);//0

				var date = new Date($(this).attr('data-date'));

				newdate = date.setDate(date.getDate() + Number($('#refixperiod').val()));

				var todaydate = new Date();

				var expirydate = new Date(formatdate(newdate, 2));

				if (reviewtypecolumn == 1 || reviewtypecolumn == 2) {

					$('div[data-reviewtyperadio="4"]').addClass('displaynone');

				} else if (reviewtypecolumn == 4) {

					// $('div[data-reviewtyperadio="4"], div[data-reviewtyperadio="1"], div[data-reviewtyperadio="2"]').addClass('displaynone');

					$('div[data-reviewtyperadio="1"], div[data-reviewtyperadio="2"]').addClass('displaynone');

					$('#r_reviewtype4-no_audit_findings').prop('disabled', true)

				}



				if (reviewtypecolumn == 1 && statuscolumn == 0) {

					if (expirydate >= todaydate) {

						reportcheck = 1;

						return false;

					} else {

						reportcheck = 2;

						return false;

					}

				} else if (reviewtypecolumn == 1 && statuscolumn == 1) {

					reportcheck = 3;

				}

			})



			$('#auditstatus').val(1);



			if ($('#hold').is(':checked')) {

				$('.refix_wrapper, .report_wrapper, .auditcomplete_wrapper, .refixmodaltext, #submitreport1, .refuserefix_wrapper').addClass('displaynone');

				$('#auditcomplete').prop('checked', false);



				if (reportcheck == 1) {

					$('#auditstatus').val(0);

				} else if (reportcheck == 1) {

					if ($('.attachmenthidden').val() != '') {

						$('.refix_wrapper, .report_wrapper, .auditcomplete_wrapper, .refixmodaltext, #submitreport1').removeClass('displaynone'); /*22/10/2022*/
						/*20/02/2022*/
						if (auditstatus == '3') {
							$('.refuserefix_wrapper').removeClass('displaynone');
						}

						// if ($('#refuserefix').is(':checked')) {

						if ($('#auditcomplete').is(':checked')) {

							$('.auditcomplete_wrapper, #submitreport1').removeClass('displaynone');

							$('#refuserefix').val(1);

						} else {

							$('.auditcomplete_wrapper, #submitreport1').addClass('displaynone');

							$('#refuserefix').val(0);

						}

						$('.refixdateappend').text(formatdate(newdate, 1));

						$('#auditstatus').val(0);

					}

				}

			} else {

				if (reportcheck == 1) {

					if (roletype === '1') {

						$('#adminauditcomplete').val(0);

					}

					$('#refuserefix').prop('checked', false);

					$('.refix_wrapper').removeClass('displaynone');

					$('.refixdateappend').text(formatdate(newdate, 1));

					$('#auditstatus').val(0);

					//$('.refuserefix_wrapper').removeClass('displaynone');
					/*20/02/2022*/
					if (auditstatus == '3') {
						$('.refuserefix_wrapper').removeClass('displaynone');
					}
					//$('.plumberrefix_wrapper').removeClass('displaynone');/* 22/10/2022 */

					// if ($('#refuserefix').is(':checked')) {

					if ($('#auditcomplete').is(':checked')) {

						//alert("test true");

						$('.auditcomplete_wrapper, #submitreport1').removeClass('displaynone');

						$('#refuserefix').val(1);

					} else {

						//alert("test false");

						$('.auditcomplete_wrapper, #submitreport1').addClass('displaynone');

						$('#refuserefix').val(0);

					}







				} else if (reportcheck == 2) {

					if (roletype === '1') {

						$('#adminauditcomplete').val(0);

					}

					if ($('.attachmenthidden').val() != '') {

						$('.refix_wrapper, .report_wrapper, .auditcomplete_wrapper, .refixmodaltext').removeClass('displaynone');
						/*20/02/2022*/
						if (auditstatus == '3') {
							$('.refuserefix_wrapper').removeClass('displaynone');
						}


						if (refuserefix === '0') {

							if (curdatestr > strrefixdate) {

								$('#refuserefix').prop('checked', false);

								$('#refuserefix').val(0);

								//$('.auditcomplete_wrapper').removeClass('displaynone');

								// $('.refuserefix_wrapper').addClass('displaynone');

								//$('.refuserefix_wrapper').removeClass('displaynone');
								/*20/02/2022*/
								if (auditstatus == '3') {
									$('.refuserefix_wrapper').removeClass('displaynone');
								}

							} else {

								$('#refuserefix').prop('checked', false);

								$('#refuserefix').val(0);

								$('.auditcomplete_wrapper, #submitreport1').addClass('displaynone');

							}

						} else {

							$('#refuserefix').prop('checked', false);

							$('#refuserefix').val(1);

							$('.auditcomplete_wrapper, #submitreport1').removeClass('displaynone');

						}



						$('.refixdateappend').text(formatdate(newdate, 1));

						$('#auditstatus').val(0);

					}

				} else if (reportcheck == 3) {



					// $('#refixcompletedate').val(refixcompletedate);



					if (roletype === '1') {

						$('#adminauditcomplete').val('1');

					}

					if (pagetype != '2') {

						$('#refixcompletedate').val('');

					}

					if (refuserefix === '0') {

						$('#refuserefix').prop('checked', false);

						$('#refuserefix').val(0);

						if ($('.attachmenthidden').val() != '') {

							// $('.report_wrapper, .auditcomplete_wrapper, #submitreport, .refixcompletedate_wrapper').removeClass('displaynone');

							// $('.auditcomplete_wrapper, #submitreport').addClass('displaynone');

							$('.auditcomplete_wrapper').removeClass('displaynone');

							$('.report_wrapper, .refixcompletedate_wrapper').removeClass('displaynone');

							reviewcheck = 1;

						}

					} else {

						if (roletype === '1') {

							$('#adminauditcomplete').val(1);

						}

						$('#refuserefix').prop('checked', true);

						$('#refuserefix').val(1);

						if ($('.attachmenthidden').val() != '') {

							$('.report_wrapper, .auditcomplete_wrapper, .refixcompletedate_wrapper').removeClass('displaynone');

							reviewcheck = 1;

						}

					}

					// $('#refuserefix').prop('checked',true);

					// $('#refuserefix').val(1);

					// if($('.attachmenthidden').val()!='') $('.report_wrapper, .auditcomplete_wrapper, #submitreport, .refixcompletedate_wrapper').removeClass('displaynone');

				} else {



					if (reportcheck == 0) {

						$('.refuserefix_wrapper').addClass('displaynone');
						$('.plumberrefix_wrapper').addClass('displaynone'); /* 28/10/2022 */

					}



					if ($('.attachmenthidden').val() != '') {

						// $('.refuserefix_wrapper').removeClass('displaynone');

						$('.report_wrapper, .auditcomplete_wrapper').removeClass('displaynone');

					}
				}
			}
			/* 28/10/2022 */
			checkinsType();
		}

		$('.form').submit(function() {

			pointcalculation();

		})


		function pointcalculation() {

			var workmanship = $('#workmanship').val();

			var plumberverification = $('#plumberverification').val();

			var cocverification = $('#cocverification').val();



			var workmanshipval = (workmanshippt[workmanship]) ? parseFloat(workmanshippt[workmanship].replace("+", "")) : 0;

			var plumberverificationval = (plumberverificationpt[plumberverification]) ? parseFloat(plumberverificationpt[plumberverification].replace("+", "")) : 0;

			var cocverificationval = (cocverificationpt[cocverification]) ? parseFloat(cocverificationpt[cocverification].replace("+", "")) : 0;



			var reviewval = 0;

			$(document).find('.reviewappend').each(function() {

				reviewval += parseFloat($(this).find('td:eq(6)').text().replace("+", ""));

			})



			// console.log(workmanshipval);

			// console.log(plumberverificationval);

			// console.log(cocverificationval);

			// console.log(reviewval);



			$('#workmanshippoint').val(workmanshipval);

			$('#plumberverificationpoint').val(plumberverificationval);

			$('#cocverificationpoint').val(cocverificationval);

			$('#reviewpoint').val(reviewval);

			$('#point').val(workmanshipval + plumberverificationval + cocverificationval + reviewval);

		}


		$('#r_link').focusin(function() {

			$('.referencelinktagline').removeClass('displaynone');

		});



		$('#r_link').focusout(function() {

			$('.referencelinktagline').addClass('displaynone');

		});

		/* Start - 22/10/2022 */
		$(document).on('click', '#plumberrefix', function() {
			if ($('#plumberrefix').is(':checked')) {
				$('.auditcomplete_wrapper').removeClass('displaynone');
			} else {
				if (!$('#refuserefix').is(':checked'))
					$('.auditcomplete_wrapper').addClass('displaynone');
			}

		});
		/* End */

		/* Start - 28/10/2022 */

		function checkinsType() {
			var instypes = [];
			var subtypes = [];
			$("tr.reviewappend").each(function() {
				if ($(this).find('td:eq(0)').attr('data-reviewtype') == '1')
					instypes.push($(this).data('installation'));
				subtypes.push($(this).data('subtype'));
			});

			$('.plumberrefix_wrapper').addClass('displaynone');
			if ((jQuery.inArray(10, instypes) !== -1) || (jQuery.inArray(12, instypes) !== -1) || (jQuery.inArray(76, subtypes) !== -1) || (jQuery.inArray(77, subtypes) !== -1)) {
				if ((roletype == '5' && pagetype == '1')) {
					if ((auditstatus == '3') || (auditstatus == '5')) {
						$('.plumberrefix_wrapper').removeClass('displaynone');
						/*if($('#plumberrefix').is(':checked')) {
					$('#auditcomplete').val(0);
				}*/
					}
				}
			}

		}

		/* End */

		/*** Start - 08/11/2022 ***/
		$(document).on('click', '.multipleupload i', function() {
			$('#no_image').remove();
			$('.rfileappend').after('<input type="hidden" name="no_image" id="no_image" value="1"/>');
		});
		/*** End ***/


		function formaddress() {

			return new Promise((resolve, reject) => {

				setTimeout(function() {

					var address = [];



					if ($('[name="address"]').val() != '') address.push($.trim($('[name="address"]').val()));

					if ($('[name="street"]').val() != '') address.push($.trim($('[name="street"]').val()));

					if ($('[name="number"]').val() != '') address.push($.trim($('[name="number"]').val()));

					if ($('#province').val() != '') address.push($.trim($('#province option:selected').text()));

					if ($('#city option').length && $('#city').val() != '') address.push($.trim($('#city option:selected').text()));

					if ($('#suburb option').length && $('#suburb').val() != '') address.push($.trim($('#suburb option:selected').text()));



					if (address.join('') != '') {

						address.push('South Africa');

						var result = address.join(', ');

					} else {

						var result = '';

					}

					//console.log(result);
					resolve(result);

				}, 1000);

			});

		}



		// async function addressmap(){

		// 	var address 	= await formaddress();

		// 	var geocoder 	= new google.maps.Geocoder();



		// 	geocoder.geocode(

		// 		{

		// 			'address': address,

		// 			'componentRestrictions': {

		// 				country: 'ZA'

		// 			}

		// 		}, 

		// 		function(results, status){

		// 			var locationtype = new Array('ROOFTOP');



		// 			if (address!='' && status == google.maps.GeocoderStatus.OK && results[0].geometry && $.inArray(results[0].geometry.location_type, locationtype)!= -1){

		// 				var latitude 		= results[0].geometry.location.lat();

		// 				var longitude 		= results[0].geometry.location.lng();

		// 				var markertoggle 	= 1;

		// 			}else{

		// 				var latitude 		= -26.195246;

		// 				var longitude 		= 28.034088;

		// 				var markertoggle 	= 0;

		// 			} 



		// 			var myLatLng = {lat: latitude, lng: longitude};



		// 			var map = new google.maps.Map(document.getElementById('addressmap'), {

		// 				zoom: 9,

		// 				center: myLatLng,

		// 				scrollwheel: false,

		// 				draggable:false,

		// 				disableDefaultUI: true

		// 			});



		// 			if(markertoggle==1){

		// 				var marker = new google.maps.Marker({

		// 					position: myLatLng,

		// 					map: map

		// 				});

		// 			}

		// 		}

		// 	);

		// }



		// $(window).on('load', function(){

		// 	addressmap();

		// })
		// $(document).ready(function() {


		//      var dynamicDataId = result.id;

		//   // Your div structure
		//   var divStructure = '<div class="chatbar_options" data-id="' + dynamicDataId + '">' +
		//                        '<i class="fa fa-chevron-down"></i>' +
		//                        '<div>' +
		//                          '<p><a href="javascript:void(0);" class="chatbar_delete">Delete</a></p>' +
		//                          '<p><a href="javascript:void(0);" class="chatbar_quote">Quote</a></p>' +
		//                        '</div>' +
		//                      '</div>';

		//   // Append the div structure to the span
		//   $('.message').append(divStructure);

		//   });
		$(document).ready(function() {

			if (result && result.id) {
				var dynamicDataId = result.id;

				// Your div structure
				var divStructure = '<div class="chatbar_options" data-id="' + dynamicDataId + '">' +
					'<i class="fa fa-chevron-down"></i>' +
					'<div>' +
					'<p><a href="javascript:void(0);" class="chatbar_delete">Delete</a></p>' +
					'<p><a href="javascript:void(0);" class="chatbar_quote">Quote</a></p>' +
					'</div>' +
					'</div>';

				// Append the div structure to the span
				$('.message').append(divStructure);
			} else {
				console.error();
			}
		});
		$('.send-icon').click(function() {
			var inputElement = $('#chattext');
			var enterEvent = new KeyboardEvent('keyup', {
				'key': 'Enter',
				'code': 'Enter',
				'which': 13,
				'keyCode': 13
			});

			inputElement[0].dispatchEvent(enterEvent);
		});

		// $(document).on('click', '.view-details-btn', function() {

		// 	let result = $(this).data('result');

		// 	//plumber evidence
		// 	var isCorrectiveAction =
		// 		String(result.reviewtype) === '1';

		// 	$('#correctiveEvidenceSection').toggle(
		// 		String(auditstatus) === '3' && isCorrectiveAction
		// 	);

		// 	$('#evidence_finding_id').val(
		// 		isCorrectiveAction ? result.id : ''
		// 	);

		// 	$('#evidence_comments').val('');
		// 	$('#evidence_message').empty();
		// 	$('#evidence_preview').empty();

		// 	correctiveEvidenceImageIds = [];

		// 	// Review type
		// 	$('#view_reviewtype').text(reviewtype[result.reviewtype] ?? '');

		// 	// Statement
		// 	$('#view_statement').text(result.statementname ?? '-');

		// 	$('#view_finding').text(result.findingtext ?? '-');

		// 	// Comments
		// 	$('#view_comments').text(result.comments ?? '-');

		// 	// Reference
		// 	$('#view_reference').text(result.reference ?? '-');

		// 	// Link
		// 	if (result.link) {
		// 		$('#view_link').html('<a href="' + result.link + '" target="_blank">' + result.link + '</a>');
		// 	} else {
		// 		$('#view_link').text('-');
		// 	}

		// 	// Points
		// 	let point = result.point ?? 0;
		// 	let sign = (result.reviewtype == 1 || result.reviewtype == 2) ? '-' : '+';
		// 	point = point.toString().replace('+', '').replace('-', '');
		// 	$('#view_points').text(sign + point + ' Points');

		// 	// Status
		// 	let status = '-';

		// 	if (result.status !== null && result.status !== '' && result.status !== undefined) {
		// 		status = (result.status == '0') ? 'Incomplete' : 'Complete';
		// 	}

		// 	$('#view_status').text(status);

		// 	// Images
		// 	$('#view_images').html('');
		// 	if (result.file) {
		// 		let files = result.file.split(',');

		// 		files.forEach(function(v) {

		// 			let ext = v.split('.').pop().toLowerCase();
		// 			let src = reviewpath + v;

		// 			if (ext === 'pdf') {
		// 				src = '<?php echo base_url() . "assets/images/pdf.png" ?>';
		// 			}

		// 			// $('#view_images').append(
		// 			// 	'<a data-lightbox="img" href="' + (reviewpath + v) + '">' +
		// 			// 	'<img src="' + src + '" width="80" style="margin:5px">' +
		// 			// 	'</a>'
		// 			// );
		// 			$('#view_images').append(
		// 				'<div class="pswp-gallery">' +
		// 				'<a class="pswp-link" href="' + (reviewpath + v) + '">' +
		// 				'<img src="' + src + '" width="80" style="margin:5px">' +
		// 				'</div>' +
		// 				'</a>'
		// 			);
		// 		});

		// 		// lightbox();
		// 		initLightbox();
		// 	} else {
		// 		$('#view_images').html('-');
		// 	}

		// 	// Open modal
		// 	$('#reviewViewModal').modal('show');
		// });

$(document).on('click', '.view-details-btn', function () {

    let result = $(this).data('result') || {};

    // Corrective Action
    var isCorrectiveAction = String(result.reviewtype) === '1';

    $('#correctiveEvidenceSection').toggle(
        String(auditstatus) === '3' && isCorrectiveAction
    );

    $('#evidence_finding_id').val(
        isCorrectiveAction ? result.id : ''
    );

    // Reset evidence upload controls.
    $('#evidence_comments').val('');
    $('#evidence_message').empty();
    $('#evidence_preview').empty();
    correctiveEvidenceImageIds = [];

    // Review type
    $('#view_reviewtype').text(
        reviewtype[result.reviewtype] ?? ''
    );

    // Statement and finding
    $('#view_statement').text(result.statementname ?? '-');
    $('#view_finding').text(
        result.findingtext ?? result.findings ?? '-'
    );

    // Auditor comments
    $('#view_comments').text(
        result.comments ?? result.auditor_comments ?? '-'
    );

    // Reference
    $('#view_reference').text(result.reference ?? '-');

    // Link
    if (result.link && result.link !== 'N/A') {
        let safeUrl = String(result.link);

        $('#view_link').empty().append(
            $('<a>', {
                href: safeUrl,
                text: safeUrl,
                target: '_blank',
                rel: 'noopener noreferrer'
            })
        );
    } else {
        $('#view_link').text('-');
    }

    // Points
    let point = result.point ?? 0;
    let sign = (
        String(result.reviewtype) === '1' ||
        String(result.reviewtype) === '2'
    ) ? '-' : '+';

    point = String(point).replace(/[+-]/g, '');
    $('#view_points').text(sign + point + ' Points');

    // Finding status
    let status = '-';

    if (
        result.status !== null &&
        result.status !== '' &&
        result.status !== undefined
    ) {
        status = String(result.status) === '0'
            ? 'Incomplete'
            : 'Complete';
    }

    $('#view_status').text(status);

    // Evidence status and plumber comments.
    // Add these elements to the modal if they do not already exist.
    $('#view_evidence_status').text(
        getEvidenceStatusLabel(result.evidence_status)
    );

    $('#view_plumber_comments').text(
        result.plumber_comments || '-'
    );

    // Render auditor finding images.
    $('#view_images').empty();

    let reviewImages = Array.isArray(result.review_images)
        ? result.review_images
        : [];

    if (reviewImages.length > 0) {
        renderViewImages(
            '#view_images',
            reviewImages,
            'Finding image'
        );
    } else if (result.file) {
        // Backward compatibility with the existing file-ID list.
        let files = String(result.file).split(',').filter(Boolean);

        files.forEach(function (file) {
            let fileUrl = reviewpath + file;
            let ext = file.split('.').pop().toLowerCase();

            if (ext === 'pdf') {
                $('#view_images').append(
                    $('<a>', {
                        href: fileUrl,
                        text: 'View PDF',
                        target: '_blank',
                        rel: 'noopener noreferrer'
                    })
                );
            } else {
                $('#view_images').append(
                    $('<img>', {
                        src: fileUrl,
                        alt: 'Finding image',
                        width: 80,
                        css: { margin: '5px' }
                    })
                );
            }
        });
    } else {
        $('#view_images').text('-');
    }

    // Render plumber evidence images separately.
    $('#view_evidence_images').empty();

    let evidenceImages = Array.isArray(result.plumber_evidence_images)
        ? result.plumber_evidence_images
        : [];

    if (evidenceImages.length > 0) {
        renderViewImages(
            '#view_evidence_images',
            evidenceImages,
            'Plumber evidence image'
        );
    } else if (result.evidence_file) {
        // Fallback when only evidence image IDs are returned.
        String(result.evidence_file)
            .split(',')
            .filter(Boolean)
            .forEach(function (file) {
                $('#view_evidence_images').append(
                    $('<img>', {
                        src: reviewpath + file,
                        alt: 'Plumber evidence image',
                        width: 80,
                        css: { margin: '5px' }
                    })
                );
            });
    } else {
        $('#view_evidence_images').text('-');
    }

    // Open modal.
    $('#reviewViewModal').modal('show');

});

function getEvidenceStatusLabel(status) {
    switch (String(status ?? '')) {
        case '0':
            return 'Not Submitted';
        case '1':
            return 'Pending Review';
        case '2':
            return 'Accepted';
        case '3':
            return 'Rejected';
        default:
            return '-';
    }
}

function renderViewImages(container, images, altText) {
    let html = '';

    images.forEach(function (image) {
        if (!image || !image.url) {
            return;
        }

        let url = image.url;
        let ext = url.split('?')[0].split('.').pop().toLowerCase();

        if (ext === 'pdf') {
            html += `
                <div class="image-library-selected-image-wrapper">
                    <a href="${url}" target="_blank"
                       rel="noopener noreferrer">View PDF</a>
                </div>
            `;
        } else {
            html += `
                <div class="image-library-selected-image-wrapper">
                    <img src="<?php echo base_url() ?>${url}" alt="${altText}"
                         width="80" style="margin:5px;">                  
                </div>
            `;
        }
    });

    $(container).html(html || '-');
}

		var correctiveEvidenceImageIds = [];
		var correctiveEvidenceUploading = false;

		// function initCorrectiveEvidenceUpload() {

		// 	imagelibraryfileupload(
		// 		[
		// 			'#evidence_files',
		// 			'./assets/uploads/image_library/',
		// 			['jpg', 'jpeg', 'png', 'webp']
		// 		],
		// 		[],
		// 		'',
		// 		function (fileName) {

		// 			correctiveEvidenceUploading = true;

		// 			$.ajax({
		// 				url: baseurl() +
		// 					'ajax/index/saveImageLibrary',
		// 				type: 'POST',
		// 				dataType: 'json',
		// 				data: {
		// 					reference_type: 'coc',
		// 					reference_id: cocid,
		// 					file_name: fileName
		// 				},
		// 				success: function (response) {

		// 					if (
		// 						response.status !== true &&
		// 						response.status !== 1
		// 					) {
		// 						$('#evidence_message')
		// 							.text(response.message ||
		// 								'Unable to save image to Image Library.');
		// 						return;
		// 					}

		// 					correctiveEvidenceImageIds.push(
		// 						String(response.id)
		// 					);

		// 					$('<img>', {
		// 						src: baseurl() +
		// 							'assets/uploads/image_library/' +
		// 							encodeURIComponent(fileName),
		// 						alt: 'Evidence',
		// 						css: {
		// 							width: '100px',
		// 							height: '80px',
		// 							objectFit: 'cover'
		// 						}
		// 					}).appendTo('#evidence_preview');

		// 					$('#evidence_message').text(
		// 						'Evidence uploaded to Image Library.'
		// 					);
		// 				},
		// 				error: function () {
		// 					$('#evidence_message').text(
		// 						'Unable to register the image in Image Library.'
		// 					);
		// 				},
		// 				complete: function () {
		// 					correctiveEvidenceUploading = false;
		// 				}
		// 			});
		// 		}
		// 	);
		// }

		// $(function () {
		// 	initCorrectiveEvidenceUpload();
		// });

var correctiveEvidenceImageIds = [];
var correctiveEvidenceUploading = false;
var correctiveEvidenceDropzone = null;

Dropzone.autoDiscover = false;

function initCorrectiveEvidenceUpload() {

    var element = document.getElementById(
        'corrective_evidence_dropzone'
    );

    if (!element) {
        console.error('Corrective Evidence Dropzone element not found.');
        return;
    }

    if (typeof Dropzone === 'undefined') {
        console.error('Dropzone JavaScript is not loaded.');
        return;
    }

    // Prevent duplicate initialization.
    if (correctiveEvidenceDropzone || element.dropzone) {
        return;
    }

    correctiveEvidenceDropzone = new Dropzone(element, {

        // Use the existing endpoint shown in your Network screenshot.
        url: baseurl() + 'ajax/index/ajaxfileupload',

        paramName: 'file',
        uploadMultiple: false,
        parallelUploads: 1,
        maxFiles: 5,
        maxFilesize: 5,

        acceptedFiles: '.jpg,.jpeg,.png,.webp',

        autoProcessQueue: true,
        addRemoveLinks: true,
        clickable: element,

        params: {
            path: './assets/uploads/image_library/',
            type: 'jpg|jpeg|png|webp'
        },

        init: function () {

            var dz = this;

            dz.on('addedfile', function () {
                $('#evidence_message').text('');
                updateCorrectiveEvidenceUploadState(dz);
            });

            dz.on('sending', function (file, xhr, formData) {

                correctiveEvidenceUploading = true;

                // Match the parameters sent by your existing upload helper.
                formData.set(
                    'path',
                    './assets/uploads/image_library/'
                );

                formData.set(
                    'type',
                    'jpg|jpeg|png|webp'
                );
            });

            dz.on('success', function (file, response) {

                var uploadResponse = response;

                if (typeof response === 'string') {
                    try {
                        uploadResponse = JSON.parse(response);
                    } catch (e) {
                        uploadResponse = null;
                    }
                }

                // ajax/index/ajaxfileupload returns file_name.
                var fileName =
                    uploadResponse &&
                    typeof uploadResponse.file_name === 'string'
                        ? uploadResponse.file_name
                        : '';

                if (!fileName) {

                    file.uploadFailed = true;

                    $('#evidence_message').text(
                        'The upload response did not contain a filename.'
                    );

                    console.error(
                        'Unexpected ajaxfileupload response:',
                        response
                    );

                    updateCorrectiveEvidenceUploadState(dz);
                    return;
                }

                // Register the uploaded file in the Image Library.
                $.ajax({
                    url: baseurl() + 'ajax/index/saveImageLibrary',
                    type: 'POST',
                    dataType: 'json',

                    data: {
                        reference_type: 'coc',
                        reference_id: cocid,
                        file_name: fileName
                    },

                    success: function (result) {

                        console.log(
                            'saveImageLibrary response:',
                            result
                        );

                        if (
                            !result ||
                            (
                                result.status !== true &&
                                result.status !== 1 &&
                                result.status !== '1'
                            ) ||
                            result.id == null
                        ) {

                            file.uploadFailed = true;

                            $('#evidence_message').text(
                                result && result.message
                                    ? result.message
                                    : 'Unable to register the image in the Image Library.'
                            );

                            return;
                        }

                        // Store the database ID for report submission.
                        file.imageLibraryId = String(result.id);
                        file.uploadedFileName = fileName;

                        correctiveEvidenceImageIds.push(
                            file.imageLibraryId
                        );

                        // Display the uploaded image preview.
                        var preview = $('<div>', {
                            class: 'evidence-preview-item'
                        });

                        $('<img>', {
                            src: baseurl() +
                                'assets/uploads/image_library/' +
                                encodeURIComponent(fileName),
                            alt: 'Corrective Action Evidence'
                        }).appendTo(preview);

                        preview.appendTo('#evidence_preview');

                        file.customEvidencePreview = preview;

                        $('#evidence_message').text(
                            'Evidence uploaded and registered successfully.'
                        );
                    },

                    error: function (xhr, status, error) {

                        file.uploadFailed = true;

                        console.error(
                            'saveImageLibrary request failed:',
                            xhr.status,
                            xhr.responseText,
                            error
                        );

                        $('#evidence_message').text(
                            'Image uploaded, but Image Library registration failed.'
                        );
                    },

                    complete: function () {
                        updateCorrectiveEvidenceUploadState(dz);
                    }
                });
            });

            dz.on('removedfile', function (file) {

                // Remove the preview.
                if (file.customEvidencePreview) {
                    file.customEvidencePreview.remove();
                }

                // Remove its ID from the list used for report submission.
                if (file.imageLibraryId) {

                    correctiveEvidenceImageIds =
                        correctiveEvidenceImageIds.filter(function (id) {
                            return id !== file.imageLibraryId;
                        });
                }

                updateCorrectiveEvidenceUploadState(dz);
            });

            dz.on('maxfilesexceeded', function (file) {

                dz.removeFile(file);

                $('#evidence_message').text(
                    'Maximum 5 evidence images are allowed.'
                );
            });

            dz.on('error', function (file, message) {

                if (typeof message !== 'string') {
                    message = 'Unable to upload the image.';
                }

                $('#evidence_message').text(message);

                console.error('Dropzone upload error:', message);

                updateCorrectiveEvidenceUploadState(dz);
            });

            dz.on('queuecomplete', function () {
                updateCorrectiveEvidenceUploadState(dz);
            });
        }
    });
}

function updateCorrectiveEvidenceUploadState(dz) {

    correctiveEvidenceUploading =
        dz.getQueuedFiles().length > 0 ||
        dz.getUploadingFiles().length > 0 ||
        dz.getAcceptedFiles().some(function (file) {
            return !file.imageLibraryId && !file.uploadFailed;
        });
}

// Initialize when the page is ready.
$(function () {
    initCorrectiveEvidenceUpload();
});

		// Initialize when the page is ready.
		$(function () {
			initCorrectiveEvidenceUpload();
		});

		$(document).on('click', '#submitCorrectiveEvidence', function () {

			if (correctiveEvidenceUploading) {
				$('#evidence_message').text(
					'Please wait for the upload to finish.'
				);
				return;
			}

			var findingId = $('#evidence_finding_id').val();
			var comments = $('#evidence_comments').val().trim();

			if (!findingId) {
				$('#evidence_message').text(
					'Please select a Corrective Action.'
				);
				return;
			}

			if (!correctiveEvidenceImageIds.length) {
				$('#evidence_message').text(
					'Please upload at least one evidence image.'
				);
				return;
			}

			var $button = $(this);
			$button.prop('disabled', true).text('Submitting...');

			$.ajax({
				url: baseurl() + 'ajax/index/ajaxfindingaction',
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'submit-corrective-evidence',
					id: findingId,
					cocid: cocid,
					plumber_comments: comments,
					evidence_file: correctiveEvidenceImageIds.join(',')
				},
				success: function (response) {

					$('#evidence_message').text(
						response.message || ''
					);

					if (String(response.status) === '1') {
						correctiveEvidenceImageIds = [];
						$('#evidence_comments').val('');
						$('#evidence_files').val('');
						$('#evidence_preview').empty();
					}
				},
				error: function () {
					$('#evidence_message').text(
						'Unable to submit evidence. Please try again.'
					);
				},
				complete: function () {
					$button.prop('disabled', false)
						.text('Submit Evidence');
				}
			});
		});
	</script>

	<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?php echo $this->config->item('googleapikey'); ?>"></script>