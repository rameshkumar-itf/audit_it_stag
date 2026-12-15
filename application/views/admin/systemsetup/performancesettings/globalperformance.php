<?php

//echo "<pre>";print_r($result);die;

if(isset($result) && $result){

	$heading		= 'Update';

}else{

	$id 			= '';

	$name			= set_value('name');

	$status			= set_value('status');



	$heading		= 'Save';

}

?>



<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Global Performance Settings</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Global Performance Settings</li>

			</ol>

		</div>

	</div>

</div>
<?php echo $notification; ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<div class="table-responsive no_sccroll m-t-40">

					<h4 class="card-title">Global Performance Settings - Point Allocations</h4>

					<form class="mt-4 form" action="" method="post">

					    <table class="table  fullwidth" border="1">

					    	<thead>

								<tr>

									<th>Description</th>

									<th>Point Allocation</th>

									<th>Performance Wording</th>

								</tr>

					 		</thead>

					 		<tbody>

								<?php



								$sortedarray = [];

								foreach ($results as $resultskey => $resultsvalue) {

								if ($resultsvalue['id'] == '3') {

								$sortedarray['2'] = $results['2'];

								$sortedarray['3'] = $results['19'];

								}else{

								$sortedarray[] = $resultsvalue;

								}

								}

								//echo "<pre>";print_r($results);die;

								unset($sortedarray['20']);

								foreach($sortedarray as $key=>$val){

								if(!in_array($val['type'], [0])){

								?>

											<tr>

												<?php if($val['type'] == 1 || $val['type'] == 3 || $val['type'] == 5|| $val['type'] == 7 ){ ?>

													<td class="key" style="font-weight:bold;"><?php echo $val['description'];?></td>

												<?php }else {  ?>

													<td class="key"><?php echo $val['description'];?></td>

												<?php } ?>

												<td class="point">

													<?php if($val['type']!=1 && $val['type']!=3 && $val['type']!=5 ){ ?>

														<input type="text" size="2" name="points[<?php echo $val['id']; ?>]"  value="<?php echo $val['point'];?>" style="margin: 0px 20px;width: 40%;">

													<?php } ?>

												</td>

												<td class="wording" >

													<?php if($val['type']!=1 && $val['type']!=3 && $val['type']!=5 ){ ?>

														<?php echo $val['wording'];?>

													<?php } ?>

												</td>

											</tr>

								<?php 

										} 

									} 

								?>

							</tbody>

					    </table>

						</br></br>

					

			   

						<!-- <h4 class="card-title">Global Performance Settings - Warning Notifications to Plumbers</h4>

					    <table class="table  fullwidth no_padd" border="1">

					    	<thead>

							<tr>

								<th>Performance Warning Status</th>

								<th>Point threshold at which the warning notificaton is sent</th>

								<th>Active</th>

							</tr>

					 		</thead>

					 		<tbody>

					 			<?php foreach($result as $key1=>$val1){ ?>

									<tr>

										<td class="key1"><?php echo $val1['warning'];?></td>

										<td class="point">

											<input type="text" size="2" name="points1[<?php echo $val1['id'];?>]"  value="<?php echo $val1['point'];?>" style="margin: 0px 20px;width: 10%;">

										</td>

										<td>

											<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">

												<input type="checkbox" class="custom-control-input" name="status[<?php echo $val1['id'];?>]" id="status_<?php echo $val1['id'];?>" <?php echo ($val1['status']=='1') ? 'checked="checked"' : ''; ?>>

												<label class="custom-control-label" for="status_<?php echo $val1['id'];?>"></label>

											</div>

										</td>

									</tr>

								<?php } ?>

							</tbody>

					    </table> -->

						<!-- </br> -->
						<!-- professional standing status added on 06-12-2025 start-->
						<h4 class="card-title">Global Performance Settings - Professional Standing Status
							<!-- <img src="<?php //echo base_url(); ?>assets/images/gif-new.gif" alt="Image Description" style="width: 31px;border-radius: 3px;"> -->
						</h4>

					    <table class="table fullwidth no_padd" border="1">

					    	<thead>

							<tr>

								<th>Levels</th>

								<th>Points</th>

							</tr>

					 		</thead>

					 		<tbody>

					 			<?php foreach($prof_standings as $key1=>$val1){ ?>

									<tr>

										<td class="key1"><?php echo $val1['level'];?></td>

										<td class="point">

										<input type="number" size="2" name="points2[<?php echo $val1['id'];?>]"  
											value="<?php echo $val1['point'];?>" min="0" max="100" 
											oninput="validateRange(this);" onblur="validateLevel(this);" 
											style="margin: 0px 20px;width: 10%;">
										%
										<p name="points2[<?php echo $val1['id'];?>]-error" class="error_class_1"></p>


										</td>										

									</tr>

								<?php } ?>

							</tbody>

					    </table>

						</br>
						<!-- professional standing status added on 06-12-2025 end-->

					    <div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label style="font-weight:bold;">Performance Rolling Averages</label>&nbsp&nbsp&nbsp &nbsp &nbsp 

									<input type="text" class="form-group" id="avg" name="points[13]"  value="<?php echo $results['12']['point']; ?>" placeholder="months" >	

									<span>Month(s)</span>				

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label style="font-weight:bold;">Num Months of Audit Statements</label>&nbsp&nbsp&nbsp &nbsp &nbsp 

									<input type="number" min="1" step="1" class="form-group" id="aps_month" name="points[29]"  
									value="<?php echo $results['26']['point']; ?>" 
									placeholder="months" 
									oninput="validateInteger(this)" onblur="fixInteger(this)"
									>	

									<span>Month(s)</span>

								</div>			

							</div>

						</div>

						  <div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label style="font-weight:bold;"> Num Months of COC Logging</label>&nbsp&nbsp&nbsp &nbsp &nbsp 

									<input type="number" class="form-group" id="cls_month" name="points[30]"  oninput="validateInteger(this)" onblur="fixInteger(this)"
									value="<?php echo $results['27']['point']; ?>" placeholder="months" >	

									<span>Month(s)</span>				

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label style="font-weight:bold;">Num Months of CPD Activities</label>&nbsp&nbsp&nbsp &nbsp &nbsp 

									<input type="number" class="form-group" id="cpd_month" name="points[31]"  oninput="validateInteger(this)" onblur="fixInteger(this)"
									value="<?php echo $results['28']['point']; ?>" placeholder="months" >	

									<span>Month(s)</span>

								</div>			

							</div>

						</div>

						

						<h4 class="card-title">Global Performance listing factors</h4>

					    <div class="row">

					    	<div class="col-md-6">

								<div class="form-group">

									<!-- <div class="row"> -->

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['18']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[19]" id="points[19]" value="<?php echo $results['18']['point']; ?>" placeholder="points">	

									<!-- </div>	 -->		

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<!-- <div class="row"> -->

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['13']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[14]" id="points[14]"  value="<?php echo $results['13']['point']; ?>" placeholder="points">	

									<!-- </div>			 -->

								</div>			

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<!-- <div class="row"> -->

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['17']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[18]" id="points[18]"  value="<?php echo $results['17']['point']; ?>" placeholder="points">	

									<!-- </div>			 -->

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<!-- <div class="row"> -->

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['14']['description']; ?></label>

										<input type="text" class="form-group  col-md-6" name="points[15]" id="points[15]"  value="<?php echo $results['14']['point']; ?>" placeholder="points">	

									<!-- </div>			 -->

								</div>			

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<!-- <div class="row"> -->

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['15']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[16]" id="points[16]"  value="<?php echo $results['15']['point']; ?>" placeholder="points">	

									<!-- </div>			 -->

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<!-- <div class="row"> -->

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['16']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[17]" id="points[17]"  value="<?php echo $results['16']['point']; ?>" placeholder="points">	

									<!-- </div>			 -->

								</div>			

							</div>

						</div>

						<!-- new fields added 02-12-2025 -->

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['20']['description']; ?></label>

									<input type="text" class="form-group col-md-6" name="points[21]" id="points[21]"  value="<?php echo $results['20']['point']; ?>" placeholder="points">	

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['21']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[22]" id="points[22]"  value="<?php echo $results['21']['point']; ?>" placeholder="points">	

								</div>			

							</div>

						</div>

						<!-- New fields added on 18-03-2026 -->
						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['22']['description']; ?></label>

									<input type="text" class="form-group col-md-6" name="points[23]" id="points[23]"  value="<?php echo $results['22']['point']; ?>" placeholder="points">	

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['23']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[24]" id="points[24]"  value="<?php echo $results['23']['point']; ?>" placeholder="points">	

								</div>			

							</div>

						</div>

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['24']['description']; ?></label>

									<input type="text" class="form-group col-md-6" name="points[25]" id="points[25]"  value="<?php echo $results['24']['point']; ?>" placeholder="points">	

								</div>			

							</div>

							<div class="col-md-6">

								<div class="form-group">

										<label class="col-md-5 mt-3" style="font-weight:bold;"><?php echo $results['25']['description']; ?></label>

										<input type="text" class="form-group col-md-6" name="points[26]" id="points[26]"  value="<?php echo $results['25']['point']; ?>" placeholder="points">	

								</div>			

							</div>

						</div>


						<!-- FPS Modifiers Section 02-12-2025 -->
						<h4 class="card-title">Field Performance Confidence Modifier
							<!-- <img src="<?php //echo base_url(); ?>assets/images/gif-new.gif" alt="Image Description" style="width: 31px;border-radius: 3px;"> -->
						</h4>
						
					    <table class="table  fullwidth" border="1">

					    	<thead>

								<tr>

									<th>Number Of Audits</th>

									<th>Modifier Wording</th>

									<th>Factor</th>

								</tr>

					 		</thead>

					 		<tbody>

								<?php

								$sortedarray = [];

								foreach ($fps_modifiers as $modifierskey => $modifiersvalue) { ?>

									<tr>
										<td class="point">

											<input type="number" size="2" name="modifier_a[<?php echo $modifiersvalue['id'];?>]"  value="<?php echo $modifiersvalue['audits_count'];?>" min="0" oninput="validateInteger(this)" onblur="fixInteger(this)" style="margin: 0px 20px;width: 15%;">

										</td>

										<td class="key1"><?php echo htmlspecialchars($modifiersvalue['wording']); ?></td>

										<td class="point">

											<input type="number" size="2" name="modifier_f[<?php echo $modifiersvalue['id'];?>]"  
												value="<?php echo $modifiersvalue['factor'];?>" 
												style="margin: 0px 20px;width: 15%;" 
												step="any">

										</td>

									</tr>

								<?php } ?>

							</tbody>

					    </table>

						</br></br>

					    <div class="row">

							<div class="col-md-12 text-right">

								<?php if($checkpermission){ ?>

									<button type="submit" name="submit" value="submit" class="btn btn-primary"><?php echo $heading; ?></button>

								<?php } ?>

							</div>

						</div>

			      </form>		

		    </div>

	    </div>

    </div>

</div>

<script type="text/javascript">

	$(function(){

		// numberonly('#points19');



		validation(

		'.form',

		{

			'points[19]' : {

				numbersfloatonly	: true,

			},

			'points[14]' : {

				numbersfloatonly	: true,

			},

			'points[18]' : {

				numbersfloatonly	: true,

			},

			'points[15]' : {

				numbersfloatonly	: true,

			},

			'points[16]' : {

				numbersfloatonly	: true,

			},

			'points[17]' : {

				numbersfloatonly	: true,

			},

		},{



		},

		{

			ignore : []

		}

		);

	});

	$(".form").on("submit", function(e){

        let hasError = false;

        $(this).find(".error_class_1").each(function(){
            if ($(this).text().trim() !== "") {
                hasError = true;
            }
        });

        if (hasError) {
            e.preventDefault();
            alert("Please fix all validation errors before submitting.");
            return false;
        }
    });

	function validateInteger(el) {
		el.value = el.value.replace(/[^0-9]/g, '');
	}

	function fixInteger(el) {
		let val = parseInt(el.value);

		if (isNaN(val) || val < 0) {
			el.value = 0;  
		}
	}



	function validateRange(el) {

		let value = parseInt(el.value);

		if (isNaN(value)) {
			el.value = '';
			return;
		}

		if (value < 0) {
			el.value = 0;
		} else if (value > 100) {
			el.value = 100;
		}

	}
	

	function validateLevel(el) {
		let table = $(el).closest("table");
		let inputs = table.find("input[type='number']");

		// First, clear all previous errors
		inputs.each(function() {
			$(this).removeClass("error_class_1");
			$(this).closest("td").find(".error_class_1").text("");
		});

		// Now validate each input
		inputs.each(function(index) {
			let currentVal = parseFloat($(this).val());
			let errorSpan = $(this).closest("td").find(".error_class_1");

			if (isNaN(currentVal)) return; 

			// Check previous level
			if (index > 0) {
				let prevVal = parseFloat($(inputs[index - 1]).val());
				if (!isNaN(prevVal) && currentVal <= prevVal) {
					$(this).addClass("error_class_1");
					errorSpan.text("Value must be greater than previous level.");
					return;
				}
			}

			// Check next level
			if (index < inputs.length - 1) {
				let nextVal = parseFloat($(inputs[index + 1]).val());
				if (!isNaN(nextVal) && currentVal >= nextVal) {
					$(this).addClass("error_class_1");
					errorSpan.text("Value must be less than next level.");
					return;
				}
			}
		});
	}

</script>







