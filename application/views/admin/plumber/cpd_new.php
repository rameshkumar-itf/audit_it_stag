<?php
	// $reward_colors = [
	// 		    'blue' 		=> '#2babdb',
	// 		    'bronze' 	=> '#d67d02',
	// 		    'silver' 	=> '#b4b6bb',
	// 		    'gold' 		=> '#ffcd00',
	// 		    'diamond' 	=> '#d1e7ed'
	// 		];

	// $nextlevelcolor = '#f4f4f4';$curlevelcolor = '#48bade';
	// $curKey = array_search($user_details['cpd_rewards_id'],array_column($rewards,'reward_id'));
	// $curRewardLevel = strtolower($rewards[$curKey]['reward_level']);
	// $curlevelcolor = $reward_colors[$curRewardLevel];

	// $max_reward_point = 0;
	// if(!empty($rewards))
	// {	
	// 	$i=0;	
	// 	foreach($rewards as $reward)
	// 	{
	// 		$max_reward_point = $user_details['cpd_rewards_point'];
	// 		if($user_details['cpd_rewards_point'] < $reward['points'])
	// 		{
	// 			$max_reward_point =  $reward['points'];
	// 			$nextlevelcolor = $reward_colors[strtolower($reward['reward_level'])];
	// 			break;
	// 		}	
	// 		if($i=='4')
	// 		{
	// 			$max_reward_point =  $reward['points'];
	// 			$nextlevelcolor = $reward_colors['diamond'];
	// 		}
	// 		$i++;
	// 	}
	// }

	// $percentage = 0;
	// if($max_reward_point > 0)
	// 	$percentage = number_format((($user_details['cpd_rewards_point']/$max_reward_point)*100), 2, '.', '');	
?>
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">My CPD</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'plumber/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">My CPD</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $menu; ?>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<!-- <div class="row">
					<div class="col-md-12 col-lg-5">
						<div class="performance-status">
		                   <h2>Performance Status</h2>
		                   <div class="perform-box">	                   
		                        <div class="circular-progress">
	                      			<svg viewBox="0 0 100 100"  preserveAspectRatio="none" data-value="<?php echo $percentage;?>">
										<circle r="45" cx="50" cy="50" stroke="<?php echo $nextlevelcolor;?>" stroke-opacity="0.5" />
										<path class="meter" d="M5,50a45,45 0 1,0 90,0a45,45 0 1,0 -90,0" stroke-linecap="round" stroke-linejoin="round" stroke-dashoffset="282.78302001953125" stroke-dasharray="282.78302001953125" stroke="<?php echo $curlevelcolor;?>" />
										<text x="50" y="68" text-anchor="middle" dominant-baseline="central"><?php echo $user_details['cpd_rewards_point'];?></text>
										<text x="50" y="80" text-anchor="middle" dominant-baseline="central"><?php echo ucwords($rewards[$curKey]['reward_level']);?></text>
										<image href="<?php echo base_url('assets/images/').strtolower($rewards[$curKey]['reward_level']).'.png';?>" width="40"  class="image" x="30" y="20"/>
									</svg>
								</div>
		                        <div class="perform-btn">
		                            <a href="<?php echo $this->config->item('cpd_external_links')['about_cpd'];?>" class="btn btn-info " target="_blank">About CPD</a>
		                            <a href="<?php echo $this->config->item('cpd_external_links')['rewards_benefits'];?>" class="btn btn-info " target="_blank">Rewards & Benefits</a>
		                        </div>
		                    </div>
		              	</div>						
					</div>
					<div class="col-md-12 col-lg-7">
						<div class="premium-grid">
							<?php 
								if(!empty($rewards))
								{
									$user_details['cpd_rewards_point'] = ($user_details['cpd_rewards_point']!='') ? $user_details['cpd_rewards_point']:0;		
									foreach($rewards as $reward)
									{
										echo '<div class="premium-list">';
										echo '<img src="'.base_url('assets/images/').strtolower($reward['reward_level']).'.png'.'">';
										echo '<h3>'.ucwords($reward['reward_level']).'</h3>';
										echo '<span class="premium-number">'.$reward['points'].'</span>';
										echo (($user_details['cpd_rewards_point'] >= $reward['points']) ? '<h5><span class="acheived-color">Achieved</span></h5>': ('<h5>'.(($reward['points']-$user_details['cpd_rewards_point']).'<em>points to </em>'.$reward['reward_level'])).'</h5>');
										echo '</div>';
									}
								}
							?>
						</div>						
					</div>
				</div> -->
				<!-- new CPD graph integraton 11-12-2025 -->
				 <div class="card card-body bg-white">
					<h2>Performance Status</h2>
					<?php echo $cpd_graph; ?>
				 </div>				
				<!-- Performance Status Row Div End -->
				<div class="active-cpd-points">
					<div class="row">							
						<div class="col-md-12 col-lg-12">
							<div class="cpd-points-cnt">
								<h5>
									Active CPD Points
									<?php if($pagestatus!='2'):?>
									<span><a href="<?php echo base_url().'admin/plumber/index/cpd/'.$id.'/2'; ?>">Browse more points <i class="fas fa-arrow-right"></i> </a></span>
									<?php endif;?>
								</h5>										
								<div class="table-responsive">
									<table class="table datatables cpdtable">
										<thead>
											<tr>
												<th class="cpd-act-date"  width="17"><span>Date</span></th>
												<th width="25"><span>Activty</span></th>				
												<th width="20"><span>Comments</span></th>
												<th width="5">Attachment</span></th>		
												<th  width="5"><span>Points</span></th>				
												<th  width="5"><span>Weighting<i class="fa fa-question-circle"  data-placement="top" data-toggle="tooltip" title="The value that your CPD points contribute to your CPD Rewards level"></i>&nbsp; </span></th>	
												<th  width="15"><span>CPD Stream</span></th>							
												<th  width="10"><span>Status</span></th>
												<th  width="3">Action</th>
											</tr>
										</thead>
									</table>
								</div>												
							</div>	
							<a href="<?php echo base_url().'admin/plumber/index/cpd/'.$id; ?>" class="custom-back" style="float: right;<?php echo (($pagestatus!='2') ? 'display:none;':'');?>">Back</a>
						</div>						
					</div>				
				</div>		
			</div>
		</div>
	</div>
</div>
<script>
	/* Circular Progress Bar */
	var meters = document.querySelectorAll('svg[data-value] .meter');
	meters.forEach((path) => {
	  	var length = path.getTotalLength();  
	    var value = parseInt(path.parentNode.getAttribute('data-value'));
	  	var to = length * ((100 - value) / 100);
	  	path.getBoundingClientRect();
	  	path.style.strokeDashoffset = Math.max(0, to);   
	});

	$(function()
	{
		var pagestatus = '<?php echo $pagestatus;?>';	
		
		var options = {
			lengthchange: ((pagestatus != '2') ?  '0' : true),
			search: ((pagestatus != '2') ?  '0' : true),
			url 	: 	'<?php echo base_url()."admin/plumber/index/DTCpdQueue"; ?>',			
			columns : 	[
				{ "data": "date" },
				{ "data": "acivity" },
				{ "data": "comments"},
				{ "data": "attachment",orderable:false },				
				{ "data": "points" },			
				{ "data": "weighting"},	
				{ "data": "streams"},			
				{ "data": "status" },
				{ "data": "action",orderable:false }
			],
			data : {pagestatus : '<?php echo $pagestatus; ?>',user_id : '<?php echo $id; ?>'},
			sort :	'0',
			order: [3,((pagestatus != '2') ?  'asc' : 'desc')],
			rowid: 'row_id',	
		};

		ajaxdatatables('.datatables', options);
		
		/*$(document).on('click','.cpdtable tbody tr', function(e){
			var rowItemId =  $(this).attr('id');
			$(location).attr('href', "<?php echo base_url().'admin/plumber/mycpd/index/index/';?>"+pagestatus+'/'+rowItemId);
		});*/				
	});	
</script>
