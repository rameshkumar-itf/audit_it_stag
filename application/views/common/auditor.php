<?php

//echo "check";die;	

	$id 			= isset($result['id']) ? $result['id'] : '';

	$usertype 		= isset($result['type']) ? $result['type'] : '5';

	$email  		= isset($result['email']) ? $result['email'] : set_value ('email');

	//$password  		= isset($result['password_raw']) ? $result['password_raw'] : set_value ('password_raw');

	//$allocation_number = isset($result['password_raw']) ? $result['password_raw'] : set_value ('password_raw');

	

	$userdetailid 	= isset($result['userdetailid']) ? $result['userdetailid'] : '';

	$name 			= isset($result['name']) ? $result['name'] : set_value ('name');

	$surname 		= isset($result['surname']) ? $result['surname'] : set_value ('surname');

	$billingname 	= isset($result['company_name']) ? $result['company_name'] : set_value ('company_name');

	$compreg 		= isset($result['reg_no']) ? $result['reg_no'] : set_value ('reg_no');

	$compvat 		= isset($result['vat_no']) ? $result['vat_no'] : set_value ('vat_no');

	$compvatvendor	= isset($result['vat_vendor']) ? $result['vat_vendor'] : set_value ('vat_vendor');

	$billingemail 	= isset($result['billing_email']) ? $result['billing_email'] : '';

	$billingcontact = isset($result['billing_contact']) ? $result['billing_contact'] : '';

	$mobile  		= isset($result['mobile_phone']) ? $result['mobile_phone'] : set_value ('mobile_phone');

	$workphone  	= isset($result['work_phone']) ? $result['work_phone'] : set_value ('work_phone');

	$image 			= isset($result['file1']) ? $result['file1'] : set_value ('file1');	

	$complogo 		= isset($result['file2']) ? $result['file2'] : set_value ('file2');

	$idno 			= isset($result['identity_no']) ? $result['identity_no'] : set_value ('idno');

	$user_status1 	= isset($result['usstatus']) ? $result['usstatus'] : '';

	/*New line 30/01/2023*/	
	$gender 		= isset($result['gender']) ? $result['gender'] : set_value('gender');
	/*Line end*/	





	$auditoravaid 			= isset($result['available']) ? $result['available'] : '';

	$audit_status1 			= isset($result['status']) ? $result['status'] : '';



	$allocation_allowed 	= isset($result['allocation_allowed']) ? $result['allocation_allowed'] : '';


	$useraddressid 	= isset($result['useraddressid']) ? $result['useraddressid'] : '';

	

	$billaddress 	= isset($result['address']) ? $result['address'] : set_value ('address');

	$province 		= isset($result['province']) ? $result['province'] : set_value ('province');

	$city 			= isset($result['city']) ? $result['city'] : set_value ('city');

	$suburb 		= isset($result['suburb']) ? $result['suburb'] : set_value ('suburb');

	$postal 		= isset($result['postal_code']) ? $result['postal_code'] : set_value ('postal_code');



	$userbankid 	= isset($result['userbankid']) ? $result['userbankid'] : '';

	$bank 			= isset($result['bank_name']) ? $result['bank_name'] : set_value ('bankname');

	$branchcode 	= isset($result['branch_code']) ? $result['branch_code'] : set_value ('branchcode');

	$accountname 	= isset($result['account_name']) ? $result['account_name'] : set_value ('account_name');

	$accno 			= isset($result['account_no']) ? $result['account_no'] : set_value ('account_no');

	$type 			= isset($result['account_type']) ? $result['account_type'] : set_value ('account_type');

	$installationid = isset($result['installationtype']) ? explode(',', $result['installationtype']) : [];

	$specialisationid = isset($result['specialisationtype']) ? explode(',', $result['specialisationtype']) : [];


	$user_reg_no	= isset($result['user_reg_no']) ? $result['user_reg_no'] : set_value ('user_reg_no');

	// $areas 			= isset($result['areas']) ? array_filter(explode('@-@', $result['areas'])) : [];



	$areas 			= isset($auditorareas) ? $auditorareas : [];



	$heading 		= isset($result['id']) ? 'Update' : 'Save';   

	$profileimg 			= base_url().'assets/images/profile.jpg';



	$filepath 		= base_url().'assets/uploads/auditor/';

	$filepath1		= (isset($result['file1']) && $result['file1']!='') ? $filepath.$result['file1'] : base_url().'assets/uploads/auditor/profile.jpg';

	$filepath2		= (isset($result['file2']) && $result['file2']!='')  ? $filepath.$result['file2'] : base_url().'assets/uploads/auditor/profile.jpg';	

	$pdfimg 		= base_url().'assets/uploads/auditor/pdf.png';



	if($image!=''){

		$explodefile2 	= explode('.', $image);

		$extfile2 		= array_pop($explodefile2);

		$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath1;

		$photoidurl 	= $filepath1;

	}else{

		$photoidimg 	= $profileimg;

		$photoidurl 	= 'javascript:void(0);';

	}	



	if($complogo!=''){

		$explodefile21 	= explode('.', $complogo);

		$extfile21 		= array_pop($explodefile21);

		$photoidimg1 	= (in_array($extfile21, ['pdf', 'tiff'])) ? $pdfimg : $filepath2;

		$photoidurl1 	= $filepath2;

	}else{

		$photoidimg1 	= $profileimg;

		$photoidurl1 	= 'javascript:void(0);';

	}

	if($roletype=='1'){

		$heading = 'Save';

	}



?>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor"><?php echo $heading ?></h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item">Home</li>

				<li class="breadcrumb-item active"><?php echo $heading ?></li>

			</ol>

		</div>

	</div>

</div>

<?php echo $notification; ?>

<?php if($roletype=='1'){ echo isset($menu) ? $menu : ''; } ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				

				<form class="form" method="post" enctype="multipart/form-data">



					<!-- <h4 class="card-title">My Profile</h4> -->

					<div class="row">

						<?php

									$z = 1;

									$availability = '';

									$nonavailability = '';		

												

									foreach($audit_status as $key => $valse){

										if ($audit_status1 ==  $key) {

											$availability  = 'checked="checked"';

											$nonavailability = '';

										}

										?>

										

										<div class="col-md-3">

											<div class="custom-control custom-radio">

												<input type="radio" id="<?php echo $key.'-'.$valse; ?>" name="auditstatus" <?php echo $availability.$nonavailability; ?> value="<?php echo $key; ?>" class="auditstatus custom-control-input">

												<label class="custom-control-label" for="<?php echo $key.'-'.$valse; ?>"><?php echo $valse; ?></label>

											</div>

										</div>

										<?php 

										$availability = '';

									$nonavailability = '';	

										$z++;

									}

							?>

							<div class="col-md-4" style="vertical-align: top; margin-top: -17px;">

							<div class="form-group">	

								<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">	

									<input type="checkbox" class="custom-control-input" <?php echo ($user_status1=='1') ? 'checked="checked"' : ''; ?> value="1" name="status" id="status">

									<label class="custom-control-label" for="status">Active</label>

								</div>

							</div>

						</div>

								</div>



					<div class="row">

						<div class="col-md-12">



							<div class="row">

								<div class="col-md-6">

									<div class="form-group">

										<label>First Name</label>

										<input type="text" class="form-control"  name="name" value="<?php echo $name; ?>">

									</div>

								</div>

								<div class="col-md-6">

									<div class="form-group">

										<label>Surname</label>

										<input type="text" class="form-control"  name="surname" value="<?php echo $surname; ?>">

									</div>

								</div>

								<div class="col-md-6">
								<!--New line Thilip 24/01/2023-->
									<div class="form-group">

										<label>Gender</label>
										<select name="gender" id="gender" class="form-control">
											<option <?php echo ($gender==0)?'selected':''; ?>value=" "> Select Gender</option>
											<option <?php echo (($gender==1) ? 'selected':''); ?> value="1">Male</option>
											<option <?php echo (($gender==2) ? 'selected':''); ?> value="2">Female</option>
										</select>
										
									</div>
								<!--End line 24/01/2023-->
									<div class="form-group">

										<label>ID Number</label>

										<input type="text" class="form-control percentageslide"  name="idno" value="<?php echo $idno; ?>">

									</div>

								</div>

								<div class="col-md-6">

									<div class="form-group">

										<label>Photo</label>

										<div>
											<!-- 23/05/2023 -->
											<a data-lightbox="img" href="<?php echo $photoidurl; ?>"><img src="<?php echo $photoidimg; ?>" class="auditor_photo" width="100"></a>

										</div>

										<input type="file" class="auditor_image">

										<input type="hidden" name="file1" class="auditor_picture" value="<?php echo $image; ?>">

								<p>(Image/File Size Smaller than 5mb)</p>

							</div>

						</div>

							</div>

						</div>

						

					</div>					

					<div class="row">

						<div class="col-md-6">

							<div class="form-group">

								<label>Email</label>

								<input type="email" class="form-control"  id="email" name="email" value="<?php echo $email; ?>">

							</div>

							<p>Note: all emails notifications will be sent to this email address above</p>

						</div>
						<?php if($id==''):?>
						<div class="col-md-6">

							<div class="form-group">

								<label>Password</label>

								<input type="password" class="form-control" id="password" name="password" >

							</div>

						</div>
						<?php endif;?>
						<div class="col-md-6">

							<div class="form-group">

								<label>Phone (Work)</label>

								<input type="text" class="form-control" id="work_phone" name="work_phone" value="<?php echo $workphone; ?>">

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Phone (Mobile)</label>

								<input type="text" class="form-control" id="mobile_phone" name="mobile_phone" value="<?php echo $mobile; ?>">

							</div>

							<p>Note: all SMS and OTP notifications will be sent to this mobile number above</p>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Auditor Reg. No <span class="badge badge-danger">New</span></label>

								<input type="text" class="form-control" id="user_reg_no" name="user_reg_no" value="<?php echo $user_reg_no; ?>">

							</div>
						</div>

					</div>

					<?php  echo $card; ?>
						
					<?php if($card!=''): ?>
						<div class="row">
							<a href='javascript:void(0)' class="active_link_btn exportcard">Export Card</a>
							<div class="modalloader"></div>							
						</div>
					<?php endif; ?>


					<h4 class="card-title add_top_value">Billing Details</h4>

					<div class="row">

						<div class="col-md-4">

							<div class="form-group">

								<label>Billing Name *</label> <!-- Added on 11/07/2022 -->

								<input type="text" id="billingname" class="form-control" name="company_name" value="<?php echo $billingname; ?>" for="billingname">

							</div>

						</div>

						<div class="col-md-4">

							<div class="form-group">

								<label>Company Reg Number</label>

								<input type="text" class="form-control" name="reg_no" value="<?php echo $compreg; ?>">

							</div>

						</div>

						<div class="col-md-4">

							<div class="form-group">

								<label>Company VAT</label>

								<input type="text" class="form-control" name="vat_no" value="<?php echo $compvat; ?>">

							

								<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">	

									<input type="checkbox" class="custom-control-input" <?php echo ($compvatvendor=='1') ? 'checked="checked"' : ''; ?> value="1" name="vat_vendor" id="vatvendor">

									<label class="custom-control-label" for="vatvendor">VAT Vendor</label>

								</div>

							</div>

						</div>

					</div>



					<h4 class="card-title add_top_value">Billing Address</h4>

					<div class="col-md-12">

						<div class="row">

							<div class="col-md-6">

								<div class="form-group">

									<label>Billing Email *</label>

									<input type="text" class="form-control percentageslide" name="billing_email" value="<?php echo $billingemail; ?>">

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Billing Contact Number *</label>

									<input type="text" class="form-control percentageslide" id="billing_contact" name="billing_contact" value="<?php echo $billingcontact; ?>">

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Billing Address</label>

									<input type="text" class="form-control" name="address" value="<?php echo$billaddress; ?>">

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group"> 

									<label>Province</label>

									<?php echo form_dropdown('province', $provincelist, $province, ['id' => 'province', 'class' => 'form-control province_name']); ?>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>City</label>

									<?php echo form_dropdown('city', [], $city, ['id' => 'city', 'class' => 'form-control city_name']); ?>

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Suburb</label>

									<?php

									echo form_dropdown('suburb', [], $suburb, ['id' => 'suburb', 'class'=>'form-control']);

									?> 

								</div>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>Postal Code</label>

									<input type="text" class="form-control" name="postal_code" value="<?php echo $postal; ?>">

								</div>

							</div>



							<div class="col-md-6">

							<div class="form-group">

								<label>Company Logo</label>

								<div>

									<a href="<?php echo $photoidurl1; ?>" target="_blank"><img src="<?php echo $photoidimg1; ?>" class="comp_logo" width="100"></a>

								</div>

								<input type="file" class="comp_emb">

								<input type="hidden" name="file2" class="comp_photo" value="<?php echo $complogo; ?>">

								<p>(Image/File Size Smaller than 5mb)</p>

							</div>

						</div>

						</div>						

						

					</div>

					

					<h4 class="card-title add_top_value">Banking Details</h4>

					<div class="row">

						<div class="col-md-6">

							<div class="form-group">

								<label>Bank Name</label>

								<input type="text" class="form-control" name="bank_name" value="<?php echo $bank; ?>">

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Account Name</label>

								<input type="text" class="form-control" name="account_name" value="<?php echo $accountname; ?>">

								

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Branch Code</label>

								<input type="text" class="form-control" name="branch_code" value="<?php echo $branchcode; ?>">

								

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Account Number</label>

								<input type="text" class="form-control" name="account_no" value="<?php echo $accno; ?>">

								

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Account Type</label>

								<input type="text" class="form-control" name="account_type" value="<?php echo $type; ?>">

							</div>

						</div>

						

					</div>

					<h4 class="card-title add_top_value">My Auditing Areas</h4>

					<div class="col-md-6">

							<div class="form-group">

								<label>Maximum number of Open COC Allocations allowed: *</label> <!-- Added on 11/07/2022 -->

								<input type="number" class="form-control" min="1" name="allowed" value="<?php echo $allocation_allowed; ?>">

							</div>

						</div>

					

					<h4 class="card-title add_top_value"></h4>

					

					<div class="row ara-audit-tble">

						<div class="col-md-12">

							<table id="area_table" class="table table-bordered table-striped datatables fullwidth">

								<thead>

									<tr>

										<th>Province</th>

										<th>City</th>        

										<th>Suburb</th>

										<th>Status</th>

										<th>Action</th>

									</tr>

								</thead>

								<tbody class="area_body">

								<!--<tr colspan="4" class="area_norecord">No Record Found</tr>-->

								</tbody>

							</table>

						</div>

					</div>

						

					<div class="add_prvnce-ara-table">

						<div class="row" style="margin: 0;">

							<div class="col-md-6">

								<div class="form-group">

									<label>Province</label>

									<?php echo form_dropdown('area_province', $provincelist, '', ['id' => 'area_province', 'class' => 'form-control']); ?>

								</div>

								<span style="color:red" class="province-validate displaynone">Province feild is required</span>

							</div>

							<div class="col-md-6">

								<div class="form-group">

									<label>City</label>

									<?php echo form_dropdown('area_city', [], '', ['id' => 'area_city', 'class' => 'form-control']); ?>

								</div>

							</div>

						</div>

						<div class="row" style="margin: 0;">

							<div class="col-md-6">

								<div class="form-group">

									<label>Suburb</label>

									<?php

									echo form_dropdown('area_suburb', [], '', ['id' => 'area_suburb', 'class'=>'form-control']);

									?>

								</div>

							</div>

							<div class="col-md-6">

								<div class="row form-group">

									<?php foreach($this->config->item('includeexclude') as $includeexcludekey => $includeexcludevalue){ ?>

										<div class="col-md-6">

											<div class="custom-control custom-radio">

												<input type="radio" class="custom-control-input areastatus" name="areastatus" value="<?php echo $includeexcludekey; ?>" id="<?php echo $includeexcludekey.'-'.$includeexcludevalue; ?>">

											<label class="custom-control-label" for="<?php echo $includeexcludekey.'-'.$includeexcludevalue; ?>"><?php echo $includeexcludevalue; ?></label>

											</div>

										</div>

									<?php } ?>

									<span style="color:red" class="areastatus-validate displaynone">Include/Exclude field is required</span>

								</div>

							</div>

						</div>

						<div class="row">
							<div class="col-md-6">

								<button type="submit" name="submit" value="submit" id="submit" class="btn btn-block btn-primary btn-rounded submit"><?php echo $heading; ?> </button>

							</div>

							<div class="col-md-6">

								<button type="button" name="addarea" id="addarea" value="addarea" class="btn btn-block btn-primary btn-rounded">Add Area</button>

							</div>

						</div>

					</div>
					<?php if($roletype=='1'){ ?>
					<h4 class="card-title add_top_value">Exclude Plumbers</h4>
					<div class="row">							
						<div class="col-md-12 plumber_section <?php echo (empty($plumbers)) ? 'displaynone':'';?>">							
							<table id="plumber_table" class="table table-bordered table-striped datatables fullwidth">
								<thead>
									<tr>
										<th>S.no</th>
										<th>Registration Number</th>        
										<th>Plumber Name and Surname</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody class="plumber_body">
									<?php 
										if(!empty($plumbers)): 										 
										$i=1;
										foreach($plumbers as $plumber):
											echo '<tr id="plumber_'.$plumber['user_id'].'">';
											echo '<td>'.$i.'</td>';
											echo '<td>'.$plumber['registration_no'].'</td>';
											echo '<td>'.$plumber['name'].' '.$plumber['surname'].'</td>';
											echo '<td><a href="javascript:;" class="remove_plumber" data-id="'.$plumber['user_id'].'"><i class="fa fa-times"></i></a><input type="hidden" value="'.$plumber['user_id'].'" name="plumber[]" id="plumber_'.$plumber['user_id'].'"></td>';
											echo '</tr>';
											$i++;
										endforeach;
										 endif; 
									?>
								</tbody>
							</table>
						</div>
					</div>	
					<div class="row">&nbsp;</div>
					<div class="row">					    
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-10">
									<div class="form-group">
										<label>Plumber Name and Surname Registration Number</label>
										<input type="search" autocomplete="off" class="form-control" name="user_search" id="user_search">
										<div id="user_suggestion"></div>
										<div class="search_icon search_icon_user">
											<i class="fa fa-search" aria-hidden="true"></i>
										</div>
										<input type="hidden" id="user_id" name="user_id">
									</div>										
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<button type="button" name="add_plumber" id="add_plumber" class="btn btn-block btn-primary btn-rounded add_plumber" style="margin-top:35px; ;">Add</button>
									</div>
								</div>
							</div>
						</div>							
					</div>
					<?php } ?>

					<?php 
					if ($roletype == 1) {?>
						<div class="row add_top_value">
							<table class="table table-bordered table-striped datatables fullwidth">
								<tr>
									<th colspan="2" class="table_title">Type of Installation Carried Out by the Auditor<span>(Clearly tick the appropriate Installation Category Code)</span></th>
									<th style="text-align: center;">Code</th>
									<th style="text-align: center;">Tick</th>
								</tr>
								<?php
									foreach ($installation as $key => $value) {
								?>
										<tr>
											<td colspan="2" style="text-align: left;"><?php echo $value['name']; ?></td>
											<td style="text-align: center;"><?php echo $value['code']; ?></td>
											<td style="text-align: center;">
												<div class="custom-control custom-checkbox">
													<input type="checkbox" name="installationtype[]" class="custom-control-input installationtypebox" id="<?php echo 'installationtype-'.$key.'-'.$value['code']; ?>" value="<?php echo $value['id']; ?>" <?php echo (in_array($value['id'], $installationid)) ? 'checked="checked"' : ''; ?> >
													<label class="custom-control-label" for="<?php echo 'installationtype-'.$key.'-'.$value['code']; ?>"></label>
												</div>
											</td>
										</tr>
								<?php
									}
								?>
							</table>

							<?php if(count($specialisations) > 0){ ?>
								<table class="table table-bordered table-striped datatables fullwidth add_top_value_v2">
									<tr>
										<th colspan="2" class="table_title">Specialisations: To be Carried Out by Auditor<span>(Clearly tick the appropriate Installation Category Code)</span></th>
										<th style="text-align: center;">Code</th>
										<th style="text-align: center;">Tick</th>
									</tr>
									<?php
										foreach ($specialisations as $key => $value) {
									?>
											<tr>
												<td colspan="2" style="text-align: left;"><?php echo $value['name']; ?></td>
												<td style="text-align: center;"><?php echo $value['code']; ?></td>
												<td style="text-align: center;">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" name="specialisations[]" class="custom-control-input specialisationsbox" id="<?php echo 'specialisations-'.$key.'-'.$value['code']; ?>" value="<?php echo $value['id']; ?>" <?php echo (in_array($value['id'], $specialisationid)) ? 'checked="checked"' : ''; ?> >
														<label class="custom-control-label" for="<?php echo 'specialisations-'.$key.'-'.$value['code']; ?>"></label>
													</div>
												</td>
											</tr>
									<?php
										}
									?>
								</table>
							<?php } ?>
							
						</div>
					<?php }

					 ?>
					

					<input type="hidden" name="id" value="<?php echo $id; ?>">

					<input type="hidden" name="userdetailid" value="<?php echo $userdetailid; ?>">

					<input type="hidden" name="useraddressid" value="<?php echo $useraddressid; ?>">

					<input type="hidden" name="auditoravaid" value="<?php echo $auditoravaid; ?>">

					<input type="hidden" name="usertype" value="<?php echo $usertype; ?>">

					<input type="hidden" name="userbankid" value="<?php echo $userbankid; ?>">

					<input type="hidden" id="logincredentials" name="logincredentials" value="0">

					<input type="hidden" id="statusradio" name="statusradio" value="0">

					<div class="col-md-2">
						<button type="submit" name="submit" value="submit" class="btn btn-block btn-primary btn-rounded submit"><?php echo $heading; ?> </button>
					</div>

				</form>



			</div>

		</div>

	</div>

</div>







<script type="text/javascript">

	var audit_id = '<?php echo $id; ?>';

	

	$(function(){

		$('#email').keypress(function(){

			$('#logincredentials').val('1');

		});

		$('#password').keypress(function(){

			//alert("working");

			$('#logincredentials').val('1');

		});

		

		$('.auditstatus').click(function(){

			$('#statusradio').val('1');

		});

		

		select2('#province, #city, #suburb, #area_province, #area_city, #area_suburb');

		

		fileupload([".auditor_image", "./assets/uploads/auditor/", ['jpg','gif','jpeg','png','pdf','tiff','tif']], ['.auditor_picture', '.auditor_photo', '<?php echo base_url()."assets/uploads/auditor/"; ?>']);

	

		fileupload([".comp_emb", "./assets/uploads/auditor/", ['jpg','gif','jpeg','png','pdf','tiff']], ['.comp_photo', '.comp_logo', '<?php echo base_url()."assets/uploads/auditor/"; ?>']);



		

		citysuburb(['#province','#city', '#suburb'], ['<?php echo $city; ?>', '<?php echo $suburb; ?>']);

		//inputmask('#work_phone, #mobile_phone, #billing_contact', 1);



		$('#area_province').on('change', function (){

			var values = $(this).val();

			if(values ==''){

				$('.province-validate').removeClass('displaynone');

			}else{

				$('.province-validate').addClass('displaynone');

			}

		});



		$('.areastatus').on('click', function (){

			var values = $(this).val();

			if(values ==''){

				$('.areastatus-validate').removeClass('displaynone');

			}else{

				$('.areastatus-validate').addClass('displaynone');

			}

		});



		vatvendor();




        // senthil code start

        $('.submit').click(function(e){
       		//e.preventDefault();
       		//alert('123');
			input_check();
	    });

function input_check(){ 

    var work_phone_return = work_phone();

    if (work_phone_return == '1')  var mobile_phone_return = mobile_phone();

    if (mobile_phone_return == '1') var billing_contact_return = billing_contact();





    function work_phone() {
    	$('#work_phone').removeClass('has-error');
        var phone_number=$('#work_phone').val();

        var work_phone= phone_number.trim();

        var work_phonefirstThree = work_phone.substring(0,1);

       



         if(work_phone.indexOf('0')==0){

            var final_return ='true';

         if(work_phone.length < '10'){

            alert("Enter 10 digit Mobile Number");

            $('#work_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

            }

         else if(work_phone.length > '10'){

         	alert("Enter only 10 digit");

         	$('#work_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

         }

            else{

                final_return = 1;

                return final_return;

                //$('.form2').submit();

                

            }

            

       }

       else  if(work_phonefirstThree=='+'){

        if(work_phone.length <'12'){

            alert("Enter 12 digit Mobile Number");

            $('#work_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

        else if(work_phone.length >'12'){

        	alert("Enter only 12 digit");

        	$('#work_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }



        else{  

            final_return = 1;

            return final_return;

        }

        

        }

        else  if(isNaN(work_phone)){

        	alert("Allowed only numbers");

        	$('#work_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

        else{

            alert("Number must start with zero or +");

            $('#work_phone').focus().addClass('has-error');

            event.preventDefault();

        }

    }





function mobile_phone() {
		$('#mobile_phone').removeClass('has-error');
        var phone_number=$('#mobile_phone').val();

        var phone= phone_number.trim();

        var firstThree = phone.substring(0,1);

        



         if(phone.indexOf('0')==0){

            var final_return ='true';

         if(phone.length < '10'){

            alert("Enter 10 digit Mobile Number");

            $('#mobile_phone').focus().addClass('has-error');

            event.preventDefault();

             final_return = 0;

             return final_return;

            }

         else if(phone.length > '10'){

            alert("Enter only 10 digit");

            $('#mobile_phone').focus().addClass('has-error');

            event.preventDefault();

             final_return = 0;

             return final_return;

         }

            else{

                //alert("input is correct_mobilephone");

                final_return = 1;

                return final_return;

                

            }

            

       }

       else  if(firstThree=='+'){

        if(phone.length <'12'){

            var final_return ='true';

            alert("Enter 12 digit Mobile Number");

            $('#mobile_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

        else if(phone.length >'12'){

            alert("Enter only 12 digit");

            $('#mobile_phone').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }



        else{  

            final_return = 1;

            return final_return;

        }

        

        }

        else if(isNaN(phone)){

        	alert("Allowed only numbers");

        	$('#mobile_phone').focus().addClass('has-error');

            event.preventDefault();

             final_return = 0;

             return final_return;

        }

        else{

            alert("Number must start with zero or +");

            $('#mobile_phone').focus();

            event.preventDefault();

        }

    }

// 

function billing_contact() {

		$('#billing_contact').removeClass('has-error');
        var phone_number=$('#billing_contact').val();

        var billing_contact= phone_number.trim();

        var billing_contactfirstThree = billing_contact.substring(0,1);



        

         if(billing_contact.indexOf('0')==0){

            var final_return ='true';

         if(billing_contact.length < '10'){

            alert("Enter 10 digit Mobile Number");

            $('#billing_contact').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

            }

        else if(billing_contact.length > '10'){

        	alert("Enter only 10 digit");

            $('#billing_contact').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

            else{

                final_return = 1;

                return final_return;

                

            }

            

       }

       else  if(billing_contactfirstThree=='+'){

        if(billing_contact.length <'12'){

            alert("Enter 12 digit Mobile Number");

            $('#billing_contact').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

        else if(billing_contact.length <'12'){

            alert("Enter only 12 digit");

        	$('#billing_contact').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

        else{ 

            final_return = 1;

            return final_return;

        }

        

        }

        else if(isNaN(billing_contact)){

        	alert("Allowed only numbers");

        	$('#billing_contact').focus().addClass('has-error');

            event.preventDefault();

            final_return = 0;

            return final_return;

        }

        else{

            alert("Number must start with zero or +");

            $('#billing_contact').focus();

            event.preventDefault();

        }

        

    }

}



$("#password").on("click",function(){

	$(this).val("");

});

// senthil code end



		validation(

			'.form',

			{

				name : {

					required 	:true,
					lettersonly	: true

				},

				surname : {

					required	: true,

					lettersonly	: true

				},

				idno : {

					required	: true,

					number		: true,

				    minlength	: 13,	

				    maxlength	: 13,			

				},

				company_name : {

					required	: true					
				},

				allowed : {

					required	: true,

				},

				email : {

					required	: true,

					email		: true,

					remote		: 	{

										url	: "<?php echo base_url().'authentication/login/emailvalidation'; ?>",

										type: "post",

										async: true,

										data: {

											id 		: '<?php echo $id; ?>',

											type 	: '<?php echo $usertype; ?>'

										}

									}

								},

				password : {

					required	: function(element) {
			          return audit_id == ''; 
			        }

				},

				phonework : {

					required	: true,

				},

				auditstatus : {

					required	: true,

				},

				billingname : {

					required	: true,

				},

				phonemobile : {

					required	: true,

				},

				billingname : {

					required	: true,

				},

				regnumber : {

					required	: true,

				},

				vat : {

					required	: true,

				},

				vat_no : {

					required	: 	function() {

										return $('#vatvendor').is(':checked');

									}

				},

				billing_email : {

					required	: true,

					email		: true

				},

				billing_contact : {

					required	: true

				},

				billingaddress : {

					required	: true,

				},

				postal_code : {

					required	: true,

					number 	: true,

					maxlength	: 4,

					minlength	: 4

				},

				bankname : {

					required	: true,

				},

				accountname : {

					required	: true,

				},

				branchcode : {

					required	: true,	

				},

				accountnumber : {

					required	: true,	

				},

				accounttype : {

					required	: true,	

				}			


			},



			{

				name 	: {

					required	: "Please enter the firstname."

				},

				surname 	: {

					required	: "Please enter the surname."

				},				

				idno : {

					required	: "Please enter the ID",

					number 		: "Numbers Only",

					minlength	: "Please enter only 13 digits",

					maxlength	: "Allowed only 13 digits"

				},

				email : {

					required	: "Please enter the email",					

					remote		: "Email already exists."

				},

				allowed : {

					required	: "Please enter maximum number of open COC allocations allowed"

				},

				auditstatus : {

					required	: "Please select auditor availability",					

				},

				company_name : {

					required	: "Please enter billing name",	

				},

				pass : {

					required	: "Please enter the password"

				},

				phonework : {

					required	: "Please enter the work phone"

				},

				billingname : {

					required	: "Please enter the billing name"

				},

				phonemobile : {

					required	: "Please enter the mobile phone"

				},

				billingname : {

					required	: "Please enter the billing name"

				},

				regnumber : {

					required	: "Please enter the register number"

				},

				vat : {

					required	: "Please enter the VAT"

				},

				vat_no : {

					required	: "Please enter the Company VAT"

				},

				billing_email : {

					required	: "Billing email field is required.",

					email		: "Enter valid email address"

				},

				billing_contact : {

					required	: "Billing contact field is required.",

				},

				billingaddress : {

					required	: "Please enter the billing address"

				},

				postal_code : {

					required	: "Please enter the postal code",

					number 		: "Numbers Only",

					maxlength	: "Please enter 4 number.",

					minlength	: "Please enter 4 number"

				},

				bankname : {

					required	: "Please enter the bank name"

				},				

				accountname : {

					required	: "Please enter the account name"

				},

				branchcode : {

					required	: "Please enter the branch code"	

				},

				accountnumber : {

					required	: "Please enter the account number"	

				},

				accounttype : {

					required	: "Please enter the account type"	

				}

			}



		);

		
      


		var areas = $.parseJSON('<?php echo addslashes(json_encode($areas)); ?>');

		if(areas.length){

			$(areas).each(function(i, v){



				var areadatas = areas[i];

				console.log(areadatas);

				areadata([areadatas['province'],areadatas['city'],areadatas['suburb'],areadatas['id'] ,areadatas['status'], 'pageload'], [areadatas['pname'],areadatas['cname'],areadatas['sname'],areadatas['status']]);

			})			

		}

	});



	$('.province_name').on('change', function(){

		citysuburb(['#province','#city', '#suburb'], ['<?php echo $city; ?>', '<?php echo $suburb; ?>']);

	});



	var areacount = 0;



	$("#addarea").click(function() {



		var provinceValue = $('#area_province').val();

		var areastatusVal = $("input[name='areastatus']:checked").val();



		if (provinceValue !='' && (areastatusVal ==='1' || areastatusVal ==='2')) {

			var areaprovinceval = $('#area_province').val();

	        var areacityval 	= $('#area_city').val();

	        var areasuburbval 	= $('#area_suburb').val();

	        var statusval 		= $('input[name="areastatus"]:checked').val();



	        var areaprovincetxt = $('#area_province :selected').text();

	        var areacitytxt 	= $('#area_city :selected').text();

	        var areasuburbtxt 	= $('#area_suburb :selected').text();



	        areadata([areaprovinceval, areacityval, areasuburbval, '', statusval, 'click'], [areaprovincetxt, areacitytxt, areasuburbtxt, statusval]);

		}else{

			if (provinceValue ==='') {

				$('.province-validate').removeClass('displaynone');

			}else if(areastatusVal !='1' || areastatusVal !='2'){

				$('.areastatus-validate').removeClass('displaynone');

			}

			return false;

		}

          

    });



    $('#area_province').on('change', function(){

		citysuburb(['#area_province','#area_city', '#area_suburb', 'auditoraddarea'], ['<?php echo $city; ?>']);

	});



    function areadata(data1, data2){



		var checkarea = 0;

		$(document).find('.areaprovince').each(function(i, v){



			var count 		= $(this).attr('data-count');

			var province 	= $(this).val();

			var city 		= $('.areacity[data-count="'+count+'"]').val();

			var suburb 		= $('.areasuburb[data-count="'+count+'"]').val();



			if(data1[5] =='pageload' && province==data1[0] && city==data1[1] && suburb==data1[2]){

				checkarea = 1;



			}else if(data1[5] =='click'){



				if (province==data1[0]) {



					if ((data1[1]!='' && data1[2] =='') && (province==data1[0] && city==data1[1] && suburb==data1[2])) {

						checkarea = 1;



					}else if((data1[1]!='' && data1[2]!='') && (province==data1[0] && city==data1[1] && suburb==data1[2])){

						checkarea = 1;



					}else if((data1[1]=='' && data1[2]=='') && (city=='' && suburb=='')){

						checkarea = 1;

					}

				}

			}

		})

		

		if(checkarea==1){

			// sweetalertautoclose('Area already exists.');

			sweetalertautoclose('Kindly remove it before updating the changes.');

			return false;

		}

			if (data2[3] ==='2') {

				var status = '<i class="fa fa-times"></i>';

			}else{

				var status = '<i class="fa fa-check"></i>';

			}

		

			var append			= 	'\
        							<tr class="">\
        								<td>'+data2[0]+'</td>\
        								<td>'+((data2[1]) ? data2[1] : 'Any')+'</td>\
        								<td>'+((data2[2]) ? data2[2] : 'Any')+'</td>\
        								<td>'+status+'<td>\
        									<a href="javascript:void(0);" class="area_remove"><i class="fa fa-trash"></i></a>\
        									<input type="hidden" data-count="'+areacount+'" class="areaprovince" value="'+data1[0]+'" name="area['+areacount+'][province]">\
        									<input type="hidden" data-count="'+areacount+'" class="areacity" value="'+data1[1]+'" name="area['+areacount+'][city]">\
        									<input type="hidden" data-count="'+areacount+'" class="areasuburb" value="'+data1[2]+'" name="area['+areacount+'][suburb]">\
        									<input type="hidden" data-count="'+areacount+'" class="areaid" value="'+((data1[3]) ? data1[3] : "")+'" name="area['+areacount+'][id]">\
        									<input type="hidden" data-count="'+areacount+'" class="areaid" value="'+((data1[4]) ? data1[4] : "")+'" name="area['+areacount+'][status]">\
        								</td>\
        							</tr>\
        						';



        $('#area_table').append(append);

        areacount++;

    	

    }



	$(document).on('click', '.area_remove', function(){

    	$(this).parent().parent().remove();

    });

	

    $(document).on('click', '#vatvendor', function(){

    	vatvendor();

    });

	

	function vatvendor(){

		if($('#vatvendor').is(':checked')){

			$('input[name="vat_no"]').removeAttr('disabled');

		}else{

			$('input[name="vat_no"]').val('').attr('disabled', 'disabled');

		}

	}

	/*** Start - Exclude Plumbers - 01/10/2022 ***/
	$(document).on('keyup', '#user_search', function(){
		$("#user_id").val('');
		$('.error_class_1').remove();
		userautocomplete(['#user_search', '#user_id', '#user_suggestion'], [$(this).val(), 3]);
		$('#add_plumber').show();
	});

	$(document).on('click','#add_plumber',function(){

		$('.error_class_1').remove();
		var plumber_id = $('#user_id').val();
		var plumber = $('#user_search').val();
		var totalplumber = $('#plumber_table >tbody >tr').length;
		if(plumber_id != '')
		{
			if($('#plumber_table >tbody >tr#plumber_'+plumber_id).length > 0)
			{
				$('#user_id').after('<p class="error_class_1">Plumber Already exists.Please choose another plumber</p>');
				$('#add_plumber').hide();
				return false;
			}
			$('.plumber_section').removeClass('displaynone');
			var reg_no = plumber.match(/\((.*)\)/);
			//var reg_no = plumber.slice((plumber.indexOf("(") + 1), plumber.lastIndexOf(")"));
			var plumber_name = plumber.replace(reg_no[0],'');

			var appendData = '<tr id="plumber_'+plumber_id+'"><td>'+(totalplumber+1)+'</td><td>'+reg_no[1]+'</td><td>'+plumber_name+'</td><td><a href="javascript:;" class="remove_plumber" data-id="'+plumber_id+'"><i class="fa fa-times"></i></a><input type="hidden" value="'+plumber_id+'" name="plumber[]" id="plumber_'+plumber_id+'"></td></tr>';
			$('#plumber_table').append(appendData);
			$("#user_id").val('');
			$('#user_search').val('');
		}
		else
		{
			$('#user_id').after('<p class="error_class_1">Please choose plumber</p>');
		}
	});

	$(document).on('click','.remove_plumber',function(){
		var plumber_id = $(this).attr('data-id');		
		$('tr#plumber_'+plumber_id).remove();
		var totalplumber = $('#plumber_table >tbody >tr').length;
		if(totalplumber == 0)
		{
			$('.plumber_section').addClass('displaynone');
		}
	});
	/*** End ***/

	$(document).on('click','.exportcard',function(){
		var id = '<?php echo $id; ?>';
		var form_data = new FormData();
		form_data.append("id", id);
		$.ajax({
			data: form_data,
	        type: 'POST',
	        url: '<?php echo base_url().'admin/audits/index/exportcard'; ?>',
	        contentType: false,  
            cache: false,  
            processData:false,
             beforeSend:function(){
		          $('.modalloader').html('<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" height="50" width="50"/>');
		        },
	            success:function(data)
		        {
		        	$('.modalloader').hide();
		        	sweetalertautoclose('Card Exported Sucessfully.');

		        }
		});
	});

</script>