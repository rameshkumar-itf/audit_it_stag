<?php

$rootDir = '';

/* CPD Reward Progress - Start */

$rewards = isset($rewards) ? $rewards : '';

$max_reward_point = 0;
$titles = $buttons = '';
$curRewardLevel = 0;
if (!empty($rewards)) {
	$titles = array_reduce($rewards, function ($carry, $reward) use ($user_details) {
		return $carry .  '<span class="reward_type reward_' . ucwords($reward['reward_level']) . '">' . ucwords($reward['reward_level']) . '</span>';
	}, '');
	$buttons = array_reduce($rewards, function ($carry, $reward) use ($user_details) {
		return $carry . '<span class="reward_level level_' . ucwords($reward['reward_level']) . '">' .
			(($user_details['cpd_rewards_point'] >= $reward['points']) ?
				'<h5><span class="acheived_status achieved">Achieved</span></h5>' : ('<h5><span class="acheived_status">+' . (($reward['points'] - $user_details['cpd_rewards_point']) . ' Points</span></h5>'))) .
			'</span>';
	}, '');
	$i = 0;
	foreach ($rewards as $reward) {
		//$titles .= '<span class="reward_type reward_'.ucwords($reward['reward_level']).'">'.ucwords($reward['reward_level']).'</span>';
		//$buttons .= '<span class="reward_level level_'.ucwords($reward['reward_level']).'">'.(($user_details['cpd_rewards_point'] >= $reward['points']) ? '<h5><span class="acheived_status achieved">Achieved</span></h5>': ('<h5><span class="acheived_status">+'.(($reward['points']-$user_details['cpd_rewards_point']).' Points</span></h5>'))).'</span>';
		$max_reward_point = $user_details['cpd_rewards_point'];
		if ($user_details['cpd_rewards_point'] < $reward['points']) {
			$max_reward_point =  $reward['points'];
			$curRewardLevel = $i;
			break;
		}
		if ($i == '4') {
			$max_reward_point =  $reward['points'];
			$curRewardLevel = $i;
		}
		$i++;
	}
}
$percentage = 0;
if ($max_reward_point > 0)
	$percentage = ((($user_details['cpd_rewards_point'] / $max_reward_point) * 100));

/* CPD Reward Progress - End */
$cpd_id 				= isset($result['id']) ? $result['id'] : '';
$user_id 				= isset($result['user_id']) ? $result['user_id'] : $id;
$reg_number 			= isset($result['reg_number']) ? $result['reg_number'] : $user_details['registration_no'];
$name_surname 			= isset($result['name_surname']) ? $result['name_surname'] : $user_details['name'] . ' ' . $user_details['surname'];
$cpd_activity 			= isset($result['cpd_activity']) ? $result['cpd_activity'] : '';
$cpd_start_date 		= isset($result['cpd_start_date']) ? date("d-m-Y", strtotime($result['cpd_start_date'])) : '';
$comments 				= isset($result['comments']) ? $result['comments'] : '';
$admincomments 			= isset($result['admin_comments']) ? $result['admin_comments'] : '';
$points 				= isset($result['points']) ? $result['points'] : '';
$cpd_stream 			= isset($result['cpd_stream']) ? $result['cpd_stream'] : '';
$status 				= isset($result['status']) ? $result['status'] : '';
$admin_comments 		= isset($result['admin_comments']) ? $result['admin_comments'] : '';

$cpdtype_id 			= isset($result['cpdtype_id']) ? $result['cpdtype_id'] : '';

$pendingpoints  		= isset($pending_points) ? $pending_points : '';
$cpd_mode 		  		= isset($cpd_mode) ? $cpd_mode : '';
// print_r($cpd_mode);exit();

$streamname 			= isset($strem_id) ? $strem_id : '';


$profileimg 			= base_url() . 'assets/images/profile.jpg';
$profileimg_ad 			= base_url() . 'assets/images/profile.jpg';
$pdfimg 				= base_url() . 'assets/images/pdf.png';
$image 					= isset($result['file1']) ? $result['file1'] : '';
$image_ad 				= isset($result['file2']) ? $result['file2'] : '';
$filepath 				= base_url() . 'assets/uploads/cpdqueue/';

$filepathcpd = (isset($result['file1']) && $result['file1'] != '') ? $filepath : base_url() . 'assets/uploads/cpdqueue/profile.jpg';

$filepath1				= (isset($result['file1']) && $result['file1'] != '') ? $filepath . $result['file1'] : base_url() . 'assets/uploads/cpdqueue/profile.jpg';

$filepath_ad				= (isset($result['file2']) && $result['file2'] != '') ? $filepath . $result['file2'] : base_url() . 'assets/uploads/cpdqueue/profile.jpg';

$heading 				= isset($result['id']) ? 'Submit' : 'Submit';

if ($image != '') {
	$explodefile2 	= explode('.', $image);
	$extfile2 		= array_pop($explodefile2);
	$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath1;
} else {
	$photoidimg 	= $profileimg;
}

if ($image_ad != '') {
	$explodefile_ad 	= explode('.', $image_ad);
	$extfile_ad 		= array_pop($explodefile_ad);
	$photoidimg2 		= (in_array($extfile_ad, ['pdf', 'tiff'])) ? $pdfimg : $filepath_ad;
} else {
	$photoidimg2 	= $profileimg_ad;
}
$cpdLevel = $cpd_level ?? 'Inactive';
$colors = $this->config->item('cpd_colors');
?>
<?php echo $notification; ?>
<div class="cpd-reward mt-3">
	<div class="row">
		<div class="col-md-8">
			<?php if ($cpd_mode == 1) { ?>

				<!-- commented for new CPD graph 11-12-2025 -->
				<!-- <div class="row">
                    <div class="reward-progress col-md-12">
                        <div class="card">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <div class="points text-center">
                                        <p class="title">YOU HAVE</p>
                                        <span class="point"><? //php echo $user_details['cpd_rewards_point'];
															?></span>
                                        <p class="title">CPD Points</p>
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <? //php
									// if(!empty($rewards))
									// {
									//     echo '<div class="circular-progress">';
									//     echo '<div class="title-wrapper">';
									//     echo $titles;
									//     echo '</div>';
									//     echo '<div class="progress-wrapper">';
									//     $i=0;
									//     foreach($rewards as $reward)
									//     {                                     
									//         
									?>
		                            //             <div class="svg_content">
		                            //                 <div class="svg_inn">
		                            //                     <svg class="cpd_<?php echo strtolower($reward['reward_level']); ?>" viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo (($user_details['cpd_rewards_point'] < $reward['points']) ? ((($user_details['cpd_rewards_id'] + 1) == $reward['reward_id']) ? $percentage : '0') : '100'); ?>" width="100">
		                            //                         <circle r="45" cx="50" cy="50" stroke="#d4d4d4" stroke-opacity="0.5" stroke-width="10" />
		                            //                         <path class="meter meter2 <?php echo (($user_details['cpd_rewards_point'] < $reward['points']) ? 'meter1' : ''); ?>" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="#00aded" stroke-width="10"/>
		                            //                         <text x="50" y="68" text-anchor="middle" dominant-baseline="central"><?php echo $reward['points'] . (($i == '4') ? '+' : ''); ?> CPD</text>
		                            //                         <image href="<?php echo base_url('assets/images/') . strtolower($reward['reward_level']) . '.png'; ?>" width="40"  class="image" x="30" y="20"/> 
		                            //                     </svg> 
		                            //                     <span class="tooltiptext"><?php echo 'COC Dicount: ' . $reward['coc_discount'] . '% <br> Renewal Dicount: ' . $reward['renewal_discount'] . '%'; ?></span>   
		                            //                 </div>
		                            //             </div>                                    
		                            //         <?php
												//         $i++;
												//     }
												//     echo '</div>';
												//     echo '<div class="button-wrapper">';
												//     echo $buttons;
												//     echo '</div>';
												//     
												?>
		                            //         <div class="h_Progress">
		                            //             <div class="hbar_content">
		                            //                 <div class="hmeter h_bar">
		                            //                     <span style="width: 0%;"></span>
		                            //                 </div>
		                            //                 <div class="hmeter h_bar progress_h_bar">
		                            //                     <span style="width: <?php echo (($user_details['cpd_rewards_point'] < $reward['points']) ? '0' : '100'); ?>%;"></span>
		                            //                 </div>  
		                            //             </div>
		                            //         </div>                                     
		                            //     <?php
											//     echo '</div>';
											// }
											?>                       
		                        <div class="circular-progress" style="display:none;">         
		                            <svg viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<? //php echo $percentage;
																										?>" width="100">
		                                <circle r="45" cx="50" cy="50" stroke="blue" stroke-opacity="0.5" />
		                                <path class="meter meter1" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="red"/>
		                                <text x="50" y="68" text-anchor="middle" dominant-baseline="central">10</text>
		                                <text x="50" y="80" text-anchor="middle" dominant-baseline="central">test</text>
		                            </svg>
		                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

				<!-- new CPD graph integraton 11-12-2025 -->
				<div class="primary--card mb-3">
					<h2 class="title--secondary mb-3 ms-0">
						Continuous Professional Development (CPD) Score
						<!-- <span class="tool-tip">
							<svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
							</svg>
							<span class="col-md-10 tooltiptext2 d-block p-0">
								<div class="card progress-status border-0 p-3">
									<div class="card-body p-0">
										<div class="coc-statement">
											<h1 class="heading mt-3 mb-3">What is Continuous Professional Development (CPD)?</h1>
											<p>Your CPD Score reflects your level of professional growth and engagement within the industry.
												It considers your participation in CPD activities, training programs, and your overall commitment to continuous learning and
												development. The score is based on a <?php echo $rollingavg; ?>-month rolling average, showing how consistently
												you maintain your professional growth over time. Maintaining a string CPD score demonstrates
												your dedication to staying current with industry standards and improving your professional capability. </p>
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
								<span>What is Continuous Professional Development (CPD)?</span>
							</div>
							'

							data-bs-content="
									<p>Your CPD Score reflects your level of professional growth and engagement within the industry.
										It considers your participation in CPD activities, training programs, and your overall commitment to continuous learning and
										development. The score is based on a <?php echo $rollingavg; ?>-month rolling average, showing how consistently
										you maintain your professional growth over time. Maintaining a string CPD score demonstrates
										your dedication to staying current with industry standards and improving your professional capability. </p>
							"
							style="cursor:pointer;">
							<svg width="20" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M11.4285 20C14.0806 20 16.6242 18.9464 18.4995 17.0711C20.3749 15.1957 21.4285 12.6522 21.4285 10C21.4285 7.34784 20.3749 4.8043 18.4995 2.92893C16.6242 1.05357 14.0806 0 11.4285 0C8.7763 0 6.23276 1.05357 4.3574 2.92893C2.48204 4.8043 1.42847 7.34784 1.42847 10C1.42847 12.6522 2.48204 15.1957 4.3574 17.0711C6.23276 18.9464 8.7763 20 11.4285 20ZM9.86597 13.125H10.8035V10.625H9.86597C9.34644 10.625 8.92847 10.207 8.92847 9.6875C8.92847 9.16797 9.34644 8.75 9.86597 8.75H11.741C12.2605 8.75 12.6785 9.16797 12.6785 9.6875V13.125H12.991C13.5105 13.125 13.9285 13.543 13.9285 14.0625C13.9285 14.582 13.5105 15 12.991 15H9.86597C9.34644 15 8.92847 14.582 8.92847 14.0625C8.92847 13.543 9.34644 13.125 9.86597 13.125ZM11.4285 5C11.76 5 12.0779 5.1317 12.3124 5.36612C12.5468 5.60054 12.6785 5.91848 12.6785 6.25C12.6785 6.58152 12.5468 6.89946 12.3124 7.13388C12.0779 7.3683 11.76 7.5 11.4285 7.5C11.0969 7.5 10.779 7.3683 10.5446 7.13388C10.3102 6.89946 10.1785 6.58152 10.1785 6.25C10.1785 5.91848 10.3102 5.60054 10.5446 5.36612C10.779 5.1317 11.0969 5 11.4285 5Z" fill="#9CA3AF"></path>
							</svg>
						</span>
					</h2>
					<div class="mb-2">
						<span class="rounded-pill px-2 py-1"
							style="background-color: <?= $colors[$cpdLevel] ?? '#e5e7eb' ?>; color:#fff;">
							<?= $cpdLevel ? strtoupper($cpdLevel) : 'INACTIVE' ?>
						</span>
					</div>

					<!-- <div class="row align-items-center">
						<div class="current-level my-2">
							<span class="rounded-pill px-2 py-1"
								style="background-color: <?= $colors[$cpdLevel] ?? '#e5e7eb' ?>; color:#fff;">
								<?= $cpdLevel ? strtoupper($cpdLevel) : 'INACTIVE' ?>
							</span>
						</div>
					</div> -->

					<div class="cpd--graph">
						<?php echo $cpd_graph; ?>
					</div>
				</div>

			<?php } ?>
			<div class="points d-flex justify-content-between align-items-center">
				<!-- <?php if ($pagestatus != '2') { ?>
					<h1 class="heading mt-3 mb-3">Active CPD Points</h1>
					<span><a class="more" href="<?php echo base_url('plumber/mycpd/index/index/2'); ?>">Browse more points <i class="fas fa-arrow-right"></i> </a></span>
				<?php } else { ?>
					<h1 class="heading mt-3 mb-3">All CPD Points</h1>
					<span><a class="more" href="<?php echo base_url('plumber/mycpd/index'); ?>"><i class="fas fa-arrow-left"></i> Back </a></span>
				<?php } ?>	 -->

				<!-- <h1 class="heading mt-3 mb-3">CPD Points</h1> -->

			</div>
			<div class="row">
				<div class="account-table col-md-12">
					<!-- <?php if ($pendingpoints > 0) { ?>
                    	<span class="pending_points"><?php echo $pendingpoints; ?> Points Pending</span>
                    	<?php } ?> -->
					<div class="primary--card mb-3">
						<div class="search pt-2 pb-3 newsearch align-title-search" id="newSearch">
							<h2 class="title--secondary ms-0">My CPD Activities</h2>
						</div>
						<div class="datas cpd-table-sec">
							<table class="table datatables">
								<thead>
									<tr>
										<th class="col-md-2">Date</th>
										<th class="col-md-2">Activity</th>
										<th class="col-md-2">Comments</th>
										<!-- <th class="col-md-1">Attachment</th> -->
										<th class="col-md-1">Points</th>
										<!-- <th class="col-md-2">Contribution</th> -->
										<th class="col-md-1">Status</th>
										<th class="col-md-1 text-end"></th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>
			</div>

		</div>
		<div class="col-md-4 activity">
			<!-- <h1 class="heading mb-2">Submit CPD Activity</h1> -->
			<!-- <h1 class="heading mb-2">Submit CPD Activity<span>i</span></h1> -->
			<div class="card primary--card mb-3">
				<h3 class="title--secondary mb-2">Add a new CPD Activity</h3>
				<form class="form submit-cpd-form" method="post" enctype="multipart/form-data">
					<div class="form-group fieldset-input mb-3">
						<label for="">CPD Activity</label>
						<div class="customdropdownarrow">
							<input type="text" class="form-control" id="activity" name="activity" placeholder="Select an Activity" <?php echo (($status == '1' || $status == '2') ? "readonly" : 'onclick="search_activity();"'); ?> autocomplete="off" onkeyup="search_activity(this.value);" value="<?php echo $cpd_activity; ?>">
						</div>
						<input type="hidden" id="activity_id_hide" name="activity_id_hide" value="<?php echo $cpdtype_id; ?>">
						<div id="activity_suggesstion" style="display: none;"></div>
					</div>
					<div class="form-group fieldset-input mb-3">
						<label for="">Date of Activity</label>
						<input type="text" <?php echo (($status == '1') ? "readonly" : ''); ?> autocomplete="off" class="form-control" id="startdate" name="startdate" placeholder="Choose a Date" value="<?php echo $cpd_start_date; ?>">
					</div>
					<div class="form-group fieldset-input mb-3">
						<label for="">Comments</label>
						<textarea class="form-control" <?php echo (($status == '1') ? "readonly" : ''); ?> id="comments" placeholder="Add your comment" name="comments"><?php echo $comments; ?></textarea>
					</div>
					<div class="form-group fieldset-input mb-3">
						<label for="">Label</label>
						<div class="upload dropzone dropzone-default dropzone-success dz-clickable" id="file_dropzone">
							<div class="dropzone-previews" id="preview-template"> <span class="circle" id="default-image"></span></div>
							<!-- <span class="circle" id="default-image"></span> -->
							<div class="dz-message needsclick">
								Drop your files here, or <span>Select Files</span>
							</div>
							<div class="file_size">
								Maximum file upload size: 5 Mb
							</div>
						</div>
						<!-- <div class="dropzone-previews" id="preview-template"></div> -->
					</div>
					<!-- Hidden Fields -->
					<input type="hidden" name="image" id="image" value="" />
					<input type="hidden" name="attachment" id="attachment">
					<input type="hidden" id="points" name="points" value="<?php echo $points; ?>">
					<input type="hidden" id="cpdstream" name="cpdstream" value="<?php echo $streamname; ?>">
					<input type="hidden" id="hidden_stream_id" name="hidden_stream_id" value="<?php echo $cpd_stream; ?>">
					<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
					<input type="hidden" name="cpd_id" value="<?php echo $cpd_id; ?>">
					<input type="hidden" id="name_surname" name="name_surname" value="<?php echo $name_surname; ?>">
					<input type="hidden" id="hidden_regnumber" name="hidden_regnumber" value="<?php echo $reg_number; ?>">
					<div class="form-group cpd-declare">
						<div class="declare custom-control custom-checkbox ">
							<!-- <input type="checkbox" class="custom-control-input" <?php if ($status == '0') {
																							echo "checked='checked'";
																						} ?> name="declaration" id="declaration"  value="1"> -->
							<label class="custom-control-label" for="declaration">I declare that the information contained in this CPD Activity form is complete, accurate and true. I further declare that I understand that I must keep verifiable evidence of all my CPD Activities for at least two years, as the PIRB may conduct a random audit of my activities, which would require me to submit the evidence to the PIRB.</label>
						</div>
					</div>
					<p class="declare cpd-error-message error_class_1">Note: Your CPD activities will be sent to the PIRB for approval, this process could take up to 5 days.</p>
					<?php if ($status != '1') { ?>
						<div class="row m-0 mt-2 cpd-sub-btn">
							<?php if ($status != '0') { ?>
								<div class="col-md-6 text-start ps-0">
									<button type="submit" id="addupdate1" name="submit" value="save" class="subBtn save cpd-save">Save</button>
								</div>
							<?php } ?>
							<div class="col-md-6 text-end pe-0">
								<button type="submit" id="addupdate" name="submit" value="submit" class="subBtn submit cpd-subit"><?php echo $heading; ?></button>
							</div>
						</div>
					<?php } ?>
				</form>
			</div>
		</div>
	</div>
</div>


<!-- Modal -->
<div class="modal fade" id="cpdModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal__header">
				<h1 class="modal__title title--secondary">CPD Activity Details</h1>
			</div>
			<div class="modal__body p-0 mt-2">
				<form class="edit_page" enctype="multipart/form-data">
					<div class="form-group body__content">
						<h2 id="cpd_act"></h2>
						<input type="hidden" id="activity_id_hide1" name="activity_id_hide" value="">
						<input type="hidden" id="activity1" name="activity" value="">
					</div>
					<div class="form-group body__content">
						<span class="text__label">Date of submission</span>
						<input type="text" name="date_field" class="form-control" id="date_field" placeholder="Enter Start Date *">
						<input class="form-control" type="hidden" name="startdate" id="date">
					</div>
					<div class="form-group body__content">
						<span class="text__label">Comments</span>
						<textarea class="form-control" name="comments" id="comments_edit"></textarea>

					</div>
					<div class="form-group body__content file_uploads">
						<span class="text__label">Uploads</span>
						<div class="upload__container">
							<div class="upload__content1 dropzone dropzone-default dropzone-success dz-click file_dropzone1" id="file_dropzone1">
								<div class="pswp-gallery">
									<div class="dropzone-previews1 d-flex gap-2 flex-wrap mb-3" id="preview-template"></div>
								</div>
								<span class="circle"></span>
								<div class="dz-message needsclick">
									Drop your files here, or <span>Browse</span>
								</div>
								<div class="file_size">
									Maximum file upload size: 5 Mb
								</div>
							</div>
							<!-- <div class="dropzone-previews1 d-flex" id="preview-template"></div>                      -->
						</div>
						<div class="pswp-gallery">
							<div class="approved_container">
							</div>
						</div>
					</div>
					<input type="hidden" name="image" id="image1" value="" />
					<input type="hidden" name="attachments" id="attachments1" value="">
					<input type="hidden" id="points1" name="points" value="">
					<input type="hidden" id="cpdstream1" name="cpdstream" value="">
					<input type="hidden" id="hidden_stream_id1" name="hidden_stream_id" value="">
					<input type="hidden" name="user_id" id="user_id" value="">
					<input type="hidden" name="cpd_id" id="cpd_id1" value="">
					<input type="hidden" id="name_surname1" name="name_surname" value="">
					<input type="hidden" id="hidden_regnumber1" name="hidden_regnumber" value="">
					<div class="form-group body__content">
						<span class="text__label">Approval Status</span>
						<p class="edit_status"></p>
					</div>
					<div class="form-group body__content admin_comments">
						<span class="text__label">Admin Comments</span>
						<textarea class="admin__comment form-control" name="admincomments" id="admin__comment" cols="30" rows="10" disabled></textarea>
					</div>
					<div class="form-group body__content">
						<div class="declare custom-control custom-checkbox modal_checkbox">
							<input type="checkbox" class="custom-control-input" name="declaration" id="declaration1" value="1">
							<label class="custom-control-label" for="declaration">I declare that the information contained in this CPD Activity form is complete, accurate and true. I further declare that I understand that I must keep verifiable evidence of all my CPD Activities for at least two years.</label>
						</div>
						<p class="pop_up cpd-error-message error_class_1">Note: Your CPD activities will be sent to the PIRB for approval, this process could take up to 5 days.</p>

					</div>
					<div class="form-group modal__footer">
						<div class="d-flex gap-2 flex-wrap justify-content-between">
							<button type="button" class="btn-cancel" data-bs-dismiss='modal' id="modalClose">Cancel</button>
							<button type="button" id="update1" class="cpd-save update subBtn btn-cancel" value="save">Save</button>
							<button type="button" id="update" class="cpd-save update subBtn btn-resubmit" value="submit">Submit</button>

						</div>

						<!-- <div class="btn__left">
						</div>
						<div class="btn__right">
							
						</div> -->
					</div>

				</form>

			</div>
		</div>
	</div>
</div>


<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<!--<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />-->
<script>
	/* Circular Progress Bar - Start */
	var curRewardLevel = '<?php echo $curRewardLevel; ?>';

	var meters = document.querySelectorAll('svg[data-value] .meter');
	meters.forEach((path) => {
		var length = path.getTotalLength();
		var value = parseInt(path.parentNode.getAttribute('data-value'));
		var to = length * ((100 - value) / 100);
		path.getBoundingClientRect();
		path.style.strokeDashoffset = Math.max(0, to);
		if (path.classList.contains("meter1")) {
			// console.log(Math.ceil(180-(value*2)));
			// console.log(Math.ceil((-9/5)*value+180));
			$('.meter1').css('transform', "rotate(" + Math.ceil((-9 / 5) * value + 180) + "deg) scaleX(-1)");
		}
	});

	calculateWidth(curRewardLevel);

	function calculateWidth($level) {
		var tt = Math.min(21 * $level, 100);
		$('.progress_h_bar span').css('width', (tt + '%'));
	}
	/* Circular Progress Bar - End*/

	var update = 0;
	var createDropzone;
	var myDropzone;
	var editDropzone;

	$('#activity').focusout(function() {
		setTimeout(function() {
			$('#activity_suggesstion').hide();
		}, 500);
	});

	$('.edit_page').submit(function() {
		// alert('nadakudha');		
	});

	$('.update').on('click', function() {
		setTimeout(function() {

			if (update == 0) {

				update_editForm();
			}
		}, 3000);
	});

	function update_editForm() {
		var formdata = $('.edit_page').serialize();
		$.ajax({
			type: "POST",
			url: '<?php echo base_url() . $rootDir . "plumber/mycpd/index/edit_page"; ?>',
			data: {
				formdata
			},
			success: function(data) {
				$('#cpdModal').modal('hide');
				$('.update').prop('disabled', false).css('opacity', '1');
				DestroyDropzones();
			}
		});
	}

	function DestroyDropzones() {
		$('.dropzone').each(function() {
			let dropzoneControl = $(this)[0].dropzone;
			if (dropzoneControl) {
				dropzoneControl.destroy();
			}
		});
	}

	Dropzone.autoDiscover = false;
	callback_dropzone('#file_dropzone', '.dropzone-previews');

	function callback_dropzone(selector, previewtag) {
		DestroyDropzones();

		createDropzone = $(selector).dropzone({
			url: "<?php echo base_url() . "ajax/index/ajaxfileupload1"; ?>",
			paramName: "file",
			uploadMultiple: true,
			parallelUploads: 5,
			maxFiles: 5,
			maxFilesize: 5, // MB
			clickable: ['.dz-clickable', '#default-image'],
			//addRemoveLinks: true,
			acceptedFiles: "image/jpeg,image/png,image/jpg,application/pdf",
			thumbnailWidth: "100",
			thumbnailHeight: "100",
			thumbnail: function(file, dataUrl) {
				// Display the image in your file.previewElement
				var ext = file.name.split('.').pop();
				var newimage = file.name;
				if (ext == 'pdf') {
					newimage = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";
				} else {
					newimage = dataUrl;
				}
				var previewImg = file.previewElement.querySelector('img');
				previewImg.src = newimage;
				previewImg.width = 100;
				previewImg.height = 100;
			},
			previewsContainer: previewtag,
			previewTemplate: '<div class="dz-preview dz-image-preview"><div class="dz-image"><img data-dz-thumbnail="" alt="" src="<?php echo base_url("assets/images/ajax-loader.gif"); ?>"><a class="dz-remove" href="javascript:undefined;" data-dz-remove=""><img src="<?php echo base_url('assets/images/img-delete-icon.svg'); ?>" alt="Click me to remove the file."/></a></div><div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div><div class="dz-error-message"><span data-dz-errormessage=""></span></div></div>',
			autoProcessQueue: false,
			init: function() {
				myDropzone = this;

				$(".form").submit(function(e) {
					// alert('init');
					e.preventDefault();
					e.stopPropagation();
					if ($(".form").valid()) {
						myDropzone.processQueue();
					}
				});

				this.on('addedfile', function(file) {
					var ext = file.name.split('.').pop();
					var newimage = file.name;
					var previewImg = file.previewElement.querySelector('img');
					var defaultimage = document.getElementById('default-image');
					defaultimage.style.display = 'none';

					if (ext == 'pdf') {
						newimage = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";
						previewImg.src = newimage;
						previewImg.width = 50;
						previewImg.height = 50;
					}
				});

				this.on("sendingmultiple", function(file, xhr, formData) {
					var data = $('.form').serializeArray();
					formData.append('type', 'jpg|gif|jpeg|png|tiff|tif|pdf');
					formData.append('path', 'assets/uploads/cpdqueue');
				});
				this.on("maxfilesexceeded", function(file) {
					alert("Maximum allowed 5 image/document!");
					myDropzone.removeFile(file);
				});
				this.on("successmultiple", function(files, response) {
					if (response) {
						var retunrVal = jQuery.parseJSON(response);
						$('#image').val(retunrVal.success);
					}
				});
			},
			queuecomplete: function(file, response) {
				$(".form").unbind('submit').submit();
				if ($(".form").valid()) {
					var curSubmit = $(".curClick").attr('value');
					$('#addupdate').after('<input type="hidden" name="submit_type" id="submit_type" value="' + curSubmit + '"/>');
					$(".curClick").click();
					if (curSubmit == 'submit') {
						$('#addupdate').prop('disabled', false).css('opacity', 'unset');
					}
					$(".curClick").click();
					$('#addupdate').prop('disabled', true).css('opacity', '0.4');
				}
			},
		});
	}
</script>
<script type="text/javascript">
	function dropzone_call(selector, dropimages) {

		Dropzone.autoDiscover = false;

		editDropzone = $(selector).dropzone({
			url: "<?php echo base_url() . "ajax/index/ajaxfileupload1"; ?>",
			paramName: "file", // The name that will be used to transfer the file
			uploadMultiple: true,
			parallelUploads: 5,
			maxFiles: 5,
			maxFilesize: 5, // MB
			clickable: '.dz-click',
			//addRemoveLinks: true,
			acceptedFiles: "image/jpeg,image/png,image/jpg,application/pdf",
			thumbnailWidth: "100",
			thumbnailHeight: "100",
			thumbnail: function(file, dataUrl) {
				var ext = file.name.split('.').pop();
				var newimage = file.name;
				if (ext == 'pdf' || ext == 'PDF') {
					newimage = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";
				} else {
					newimage = dataUrl;
				}
				var previewImg = file.previewElement.querySelector('img');
				var parent_tag = previewImg.closest('a');
				previewImg.src = newimage;
				parent_tag.href = "<?php echo base_url('assets/uploads/cpdqueue/'); ?>" + file.name;
				previewImg.width = 100;
				previewImg.height = 100;

			},
			previewsContainer: ".dropzone-previews1",
			previewTemplate: '<div class="dz-preview dz-image-preview"><div class="dz-image d-flex align-item-start"><a  href="" class="pswp-link"><img data-dz-thumbnail="" alt="" src="<?php echo base_url("assets/images/ajax-loader.gif"); ?>" class="upload__content2"></a><a class="dz-remove" href="javascript:undefined;" data-dz-remove=""><img src="<?php echo base_url('assets/images/img-delete-icon.svg'); ?>" alt="Click me to remove the file."/></a></div><div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div><div class="dz-error-message"><span data-dz-errormessage=""></span></div></div>',
			autoProcessQueue: false,
			init: function() {
				var myDropzone1 = this;
				var count = myDropzone1.files.length;

				$(".update").click(function(e) {
					if ($(".edit_page").valid()) {
						var curImageFiles = myDropzone1.files.length;
						if (curImageFiles > 0) {
							e.preventDefault();
							e.stopPropagation();
							myDropzone1.processQueue();
						} else {
							var curSubmit = $(".curClick").attr('value');
							$('#update').after('<input type="hidden" name="submit_type" id="submit_type" value="' + curSubmit + '"/>');
							if (curSubmit == 'submit') {
								$('#update').prop('disabled', false).css('opacity', 'unset');
							}
							$('#update').prop('disabled', true).css('opacity', '0.4');
						}
					}
				});

				if (dropimages.length > 0) {
					var mockFile = '';
					$.each(dropimages, function(key, value) {
						mockFile = {
							name: value.name,
							size: 1024,
							status: Dropzone.QUEUED,
							existingfile: true
						}; //accepted: true,
						myDropzone1.displayExistingFile(mockFile, value.url);
						count = count + 1;
					});
				}
				myDropzone1.options.maxFiles = myDropzone1.options.maxFiles - count;

				this.on('addedfile', function(file) {
					update = 1;
					var ext = file.name.split('.').pop();
					var newimage = file.name;
					var previewImg = file.previewElement.querySelector('img');
					if (ext == 'pdf') {
						newimage = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";
					}
					var previewImg = file.previewElement.querySelector('img');
					var parent_tag = previewImg.closest('a');
					previewImg.src = newimage;
					parent_tag.href = "<?php echo base_url('assets/uploads/cpdqueue/'); ?>" + file.name;
					previewImg.width = 100;
					previewImg.height = 100;
				});

				this.on("removedfile", function(file) {
					if (file.existingfile == true) {
						var imageVal = $('#image1').val();
						var curVal = imageVal.replace(file.name, '');
						var curVal = curVal.replace(',,', ',');
						var curVal = curVal.replace(/^,/, '');
						var curVal = curVal.replace(/,\s*$/, "");
						$('#image1').val(curVal);
						myDropzone1.options.maxFiles = myDropzone1.options.maxFiles + 1;
					}
				});

				this.on("sendingmultiple", function(file, xhr, formData) {
					var data = $('.edit_page').serializeArray();
					formData.append('type', 'jpg|gif|jpeg|png|tiff|tif|pdf');
					formData.append('path', 'assets/uploads/cpdqueue');
				});
				this.on("maxfilesexceeded", function(file) {
					alert("Maximum allowed 5 image/document!");
					myDropzone1.removeFile(file);
				});
				this.on("successmultiple", function(files, response) {
					update = 0;
					if (response) {
						var retunrVal = jQuery.parseJSON(response);
						var imageVal = $('#image1').val();
						var images = imageVal;
						if (imageVal != '')
							images = imageVal + ',' + retunrVal.success;
						else
							images = retunrVal.success;

						var images = images.replace(',,', ',');
						var images = images.replace(/^,/, '');
						var images = images.replace(/,\s*$/, "");
						$('#image1').val(images);
					}
				});

				this.on("queuecomplete", function(file, response) {
					var curFiles = myDropzone1.files.length;
					if ((curFiles > 0) && (myDropzone1.getFilesWithStatus(Dropzone.ERROR).length == 0)) {
						if ($(".edit_page").valid()) {

							var curSubmit = $(".curClick").attr('value');
							$('#update').after('<input type="hidden" name="submit_type" id="submit_type" value="' + curSubmit + '"/>');
							if (curSubmit == 'submit') {
								$('#update').prop('disabled', false).css('opacity', 'unset');
							}
							$('#update1').prop('disabled', true).css('opacity', '0.4');
							update_editForm();

						}
					}
				});
			},
		});
	}
</script>
<script>
	$(function() {
		datatable(0);
	});

	function datatable(type) {
		if (type == 1) {
			$('#DataTables_Table_0_filter').remove();
		}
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
				"emptyTable": "You have 0 available CPD."
			},
			url: '<?php echo base_url() . $rootDir . "plumber/mycpd/index/DTCpdQueue1"; ?>', //code change by thilip on 08/02/2023
			data: {
				page: 'plumberaccount'
			},
			columns: [{
					"data": "date",
					'class': 'date',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "acivity",
					'class': 'activity',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "comments",
					'class': 'comment',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				// { "data": "attachment" ,'class':'image', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
				{
					"data": "points",
					'class': 'point',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				// {
				// 	"data": "weighting",
				// 	'class': 'Weight',
				// 	"render": function(data, type, row) {
				// 		return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
				// 	}
				// },
				{
					"data": "status",
					'class': 'status',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				},
				{
					"data": "action",
					'class': 'text-end',
					"render": function(data, type, row) {
						return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>';
					}
				}
			],
			// data : {pagestatus : '<?php echo $pagestatus; ?>',user_id : '<?php echo $id; ?>'},
			data: {
				pagestatus: '2',
				user_id: '<?php echo $id; ?>'
			},
			target: [4, 5],
			sort: '0',
			destroy: type,
			// order: [3,(('<?php echo $pagestatus; ?>' != '2') ?  'asc' : 'desc')],
			order: [0, 'desc'],
			initcomplete: function() {
				$(".dataTables_filter").detach().appendTo('#newSearch');
				//initLightbox();	

			}
		};
		ajaxdatatables('.datatables', options);
		$('.dataTables_paginate').addClass('next-prev');


		validation(
			'.form', {
				activity_id_hide: {
					required: true,
				},
				startdate: {
					required: true,
				},
				attachment: {
					required: {
						depends: function(element) {
							return $(".dropzone-previews").find('div').length == 0;
						}
					},
				},

			}, {
				activity_id_hide: {
					required: "Activity field is required & choose correct option."
				},
				startdate: {
					required: "Activity date is required."
				},
				attachment: {
					required: "Image is required."
				},
			}, {
				ignore: []
			}
		);
		pendingpoints();

	}

	function pendingpoints() {
		var user_id = '<?php echo $user_id; ?>';

		$.ajax({
			type: "POST",
			url: '<?php echo base_url() . $rootDir . "plumber/mycpd/index/pendingpoints"; ?>',
			data: {
				'id': user_id
			},
			async: false,
			beforeSend: function() {},
			success: function(data) {
				if (data > 0) {
					$('.pending_points').text(data + ' Points Pending');
					$('.pending_points').show();
				} else {
					$('.pending_points').hide();
				}

			}
		});
	}
	$(document).ready(function() {
		datepicker('#startdate', ['enddate']);
		$('#addupdate').prop('disabled', false);
		$('.approved_container').hide();

	});
	var req2 = null;

	function search_activity(value = '') {
		$("#activity_suggesstion").html('');
		$("#points, #cpdstream, #activity_id_hide").val('');
		req2 = $.ajax({
			type: "POST",
			url: '<?php echo base_url() . $rootDir . "plumber/mycpd/index/activityDetails"; ?>',
			data: {
				'search_keyword': value
			},
			async: true,
			beforeSend: function() {},
			success: function(data) {
				console.log(data);
				$("#activity_suggesstion").html('');
				$("#points").val('');
				$("#cpdstream").val('');
				$("#activity_suggesstion").show();
				$("#activity_suggesstion").html(data);
				$("#activity").css("background", "#FFF");
			}
		});
	}

	// $('#declaration').click(function(){
	// 	var checkbox = document.getElementById('declaration');
	// 	if(checkbox.checked){
	// 		$('#addupdate').prop('disabled',false);
	// 	}else{
	// 		$('#addupdate').prop('disabled',true);
	// 	}
	// });

	$('#declaration1').click(function() {
		var checkbox = document.getElementById('declaration1');
		if (checkbox.checked) {
			$('#update').prop('disabled', false);
		} else {
			$('#update').prop('disabled', true);
		}
	});

	function selectActivity(activity, id, strt_date, streams, cpdPoints, streamID) {
		$("#activity").val(activity);
		$("#points").val(cpdPoints);
		$("#cpdstream").val(streams);
		$("#activity_id_hide").val(id);
		$("#hidden_stream_id").val(streamID);
		$("#activity_suggesstion").hide();
	}
	$('.form').submit(function() {
		$('#duplicatesubmit').remove();
		if (!$(this).valid()) {
			if ($('#activity_id_hide').hasClass('error_class_1')) {
				$('#activity').val('');
			}
		} else {
			$('#addupdate').prop('disabled', true).css('opacity', '0.4');
			$('#addupdate').after('<input type="hidden" name="submit" id="duplicatesubmit" value="submit"/>');
		}
	});

	$('.form').submit(function() {
		var stream = $("#hidden_stream_id").val();
		if ($.inArray(stream, ['1', '2', '3']) !== -1) {} else {
			$("#points, #cpdstream, #activity_id_hide").val('');
			$('.form').valid();
			return false;
		}
	});

	$('.subBtn').on('click', function() {
		$('.subBtn').removeClass('curClick');
		$(this).addClass('curClick');
	});


	function tempfunction(page, id) {
		$('#modalContainer').hide();
		$.ajax({
			url: '<?php echo base_url() . "plumber/mycpd/index/edit_cpd"; ?>',
			type: "POST",
			data: {
				page: page,
				id: id
			},
			dataType: 'json',
			success: function(data) {
				var result = data.result;
				var cpd_id = result.id;
				var user_id = result.user_id;
				var created_at = result.created_at;
				var reg_number = result.reg_number;
				var name_surname = result.name_surname;
				var cpd_activity = result.cpd_activity;
				var cpd_start_date = result.cpd_start_date;
				var comments = result.comments;
				var admincomments = result.admin_comments;
				var points = result.points;
				var cpd_stream = result.cpd_stream;
				var status = result.status;
				var cpdtype_id = result.cpdtype_id;
				var image = result.file1;
				var status1 = '';
				var color = '';
				var filepath = '<?php base_url() . 'assets/uploads/cpdqueue/'; ?>';
				var form = $('.edit_page');
				$('#update').html('Submit');
				$('.admin_comments').show();
				$('.approved_container').empty();
				$('.file_uploads').show();
				var edit_div = $('.edit_status');
				edit_div.removeClass("approve reject not-submit pending");
				if (status == 1) {
					$('#date').prop('disabled', true);
					$('#comments_edit').prop('disabled', true);
					$('.upload__container').hide();
					$('.approved_container').show();
					$('#update1').hide();
					$('#update').hide();
					$('.modal_checkbox').hide();
					$('.pop_up').hide();
					edit_div.addClass("approve");
					status1 = 'Approved';
					color = 'green';
				} else if (status == 2) {
					$('.upload__container').show();
					$('.approved_container').hide();
					$('#comments_edit').prop('disabled', false);
					$('#update1').show();
					$('#update').show();
					$('.modal_checkbox').show();
					$('.pop_up').show();
					edit_div.addClass("reject");
					$('#update').html('Re-Submit');
					status1 = 'Rejected';
					color = 'red';
					$('#update').prop('disabled', true);

				} else if (status == 3) {
					$('.upload__container').show();
					$('.approved_container').hide();
					$('#comments_edit').prop('disabled', false);
					$('#update1').show();
					$('#update').show();
					$('.modal_checkbox').show();
					$('.pop_up').show();
					edit_div.addClass("not-submit");
					if (admincomments == '') {
						$('.admin_comments').hide();
					}
					status1 = 'Not submitted';
					color = 'black';
					$('#update').prop('disabled', true);
				} else {
					$('.upload__container').show();
					$('.approved_container').hide();
					$('#comments_edit').prop('disabled', false);
					$('#update1').show();
					$('#update').show();
					$('.modal_checkbox').show();
					$('.pop_up').show();
					edit_div.addClass("pending");
					if (admincomments == '') {
						$('.admin_comments').hide();
					}
					$('#declaration1').prop('checked', true);
					status1 = 'Pending';
					color = 'yellow';
				}
				$('#activity_id_hide1').val(cpdtype_id);
				$('#user_id').val(user_id);
				$('#activity1').val(cpd_activity);
				var date_f = created_at.split(' ');
				var date_split = date_f[0].split('-');
				var format_date = date_split[2] + '/' + date_split[1] + '/' + date_split[0];
				$('#date_field').val(format_date);
				$('#date_field').prop('disabled', true);
				$('#date').val(created_at);
				$('#cpd_act').html(result.cpd_activity);
				$('#comments_edit').val(comments);
				// $('.edit_status').html(status1).css('color', color);
				$('.edit_status').html(status1)
				$('#admin__comment').val(admincomments);
				$('#image1').val(image);
				$('#points1').val(points);
				$('#cpdstream1').val('');
				$('#hidden_stream_id1').val(cpd_stream);
				$('#user_id').val(user_id);
				$('#cpd_id1').val(cpd_id);
				$('#name_surname1').val(name_surname);
				$('#hidden_regnumber1').val(reg_number);

				// Assuming $result is an object with the 'file1' property
				var filepath = "<?php echo base_url() . 'assets/uploads/cpdqueue/'; ?>";
				var dropimages = [];

				if (result.file1 !== undefined && result.file1 !== null && result.file1 !== '') {
					var file1Images = result.file1.split(',');
					file1Images.forEach(function(file) {
						var url = filepath + file;
						var name = file;
						var strFormat = btoa(url);
						var ext = file.split('.').pop().toLowerCase();

						var newimage = url;

						if (ext === 'pdf') {
							newimage = 'assets/images/pdf-icon.svg';
						} else {
							newimage = url;
						}

						dropimages.push({
							'url': newimage,
							'name': name,
							'filename': file,
							'strFormat': strFormat,
							'ext': ext,
							'image': url
						});
					});
				}

				// Now dropimages array contains the equivalent JavaScript representation
				if (status == 1) {
					if (dropimages.length > 0) {

						var containerHTML = '<div class="drag-drop-image dz-image d-flex align-item-start">';

						dropimages.forEach(function(images) {
							var icon = images.url;
							var attribute = '';
							if (images.ext === 'pdf') {
								// icon = 'assets/images/pdf-icon.svg';
								icon = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";								
							} else if (images.ext === 'png') {
								icon = "<?php echo base_url('assets/images/png-icon.svg'); ?>";
								attribute = 'class="pswp-link"';

								// icon = 'assets/images/png-icon.svg';
							} else if (images.ext === 'jpg' || images.ext === 'jpeg') {
								icon = "<?php echo base_url('assets/images/pdf-icon.svg'); ?>";
								attribute = 'class="pswp-link"';
								// icon = 'assets/images/jpg-icon.svg';
							}

							var target = (images.ext === 'pdf') ? 'target="_blank"' : '';

							containerHTML += '<a '+attribute+' href="' + images.image + '" ' + target + '>';
							containerHTML += '<img src="' + images.image + '" width="50" height="50">';
							containerHTML += '</a>';
						});

						containerHTML += '</div>';

						$('.approved_container').append(containerHTML);
					} else {
						$('.file_uploads').hide();
					}


				}
				if (status != 1) {
					//$('.upload__container').show();

					$(document).find('#file_dropzone').removeClass('dropzone');

					DestroyDropzones('2');

					var curItem = 'file_dropzone1' + cpd_id;
					$('.modal__body').find('.dropzone').attr('id', curItem);

					$('.modal__body').find('.dz-preview').remove();

					var curSelector = '#' + curItem;
					dropzone_call(curSelector, dropimages);

				}
				$('#cpdModal').modal('show');

				initLightbox();

			}
		});
	}

	$('#cpdModal').on('hidden.bs.modal', function() {
		Dropzone.autoDiscover = false;
		datatable(1);

	});

	/* 20/04/2023 */
	// $(document).ajaxComplete(function() {
	// 	// const lb = lightbox();
	// 	initLightbox();

	// });
</script>