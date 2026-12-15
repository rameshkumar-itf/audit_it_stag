<?php 

//edit


// print_r($findar_url);die;
$userid 		    = $userdata['id'];

$username 		  = $userdata['name'];

$designation 	  = $userdata['designation'];

$approvalstatus = $userdata['approvalstatus'];

$type 		 	     = $userdata['type']; 

$formstatus  	   = $userdata['formstatus']; 

$file1  		     = $userdata['file1']; 

$file2  		     = $userdata['file2']; 

$registrationno  = $userdata['registration_no']; 

$expirydate 	   = $userdata['expirydate']; 

$mobile_phone	   = $userdata['mobile_phone'];

$status  		     = $userdata['status']; 

$company_approval = $userdata['c_approvalstatus'];

$email            = $userdata['email'];

$password         = "";//$userdata['password_raw'];

$firstname        = $userdata['firstname'];

$surname          = $userdata['surname'];

$roletype         = $userdata['roletype'];

$password_encode  = $userdata['password'];

$company_name     = $userdata['company'];

$reg_no     = $userdata['reg_no'];

$vat_no     = $userdata['vat_no'];
// print_r($userdata);die;

if(count($permission) > 0){

	$readpermission 	= explode(',', $permission['readpermission']);

	$writepermission 	= explode(',', $permission['writepermission']);

	$parent 			= explode(',', $permission['parent']);

	$menu 				= '2';

}else{

	$menu 				= '1';

}

?>
<aside class="left-sidebar">

	<div class="scroll-sidebar">

		<nav class="sidebar-nav">

			<ul id="sidebarnav">

				<?php if($type=='1' || $type=='2'){ ?>

					<li><a href="<?php echo base_url().'admin/dashboard/index'; ?>"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu1.png'; ?>" alt=""><span class="hide-menu">Dashboard</span></a></li>

					<?php if($menu=='1' || ($menu=='2' && in_array('1', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu2.png'; ?>" alt=""><span class="hide-menu">Administration</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('30', $readpermission) || in_array('30', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/noncompliancelisting/index'; ?>">Non Compliance Listings</a></li>

								<?php }if($menu=='1' || ($menu=='2' && (in_array('53', $readpermission) || in_array('53', $writepermission)))){ ?>
								
									<li><a href="<?php echo base_url().'admin/administration/psanlisting/index'; ?>">PSAN Listings</a></li>


								<!-- <?php }if($menu=='1' || ($menu=='2' && (in_array('56', $readpermission) || in_array('56', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/psanobservations/index'; ?>">PSAN Observations</a></li> -->

								<?php }if($menu=='1' || ($menu=='2' && (in_array('1', $readpermission) || in_array('1', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/reportlisting/index'; ?>">Report Listings</a></li>

								<?php }if($menu=='1' || ($menu=='2' && (in_array('1', $readpermission) || in_array('1', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/reportstatements/index'; ?>">Report Statements</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('2', $readpermission) || in_array('2', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/installationtype'; ?>">Installation Type</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('3', $readpermission) || in_array('3', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/subtype'; ?>">Sub Type</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('4', $readpermission) || in_array('4', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/administration/managearea/managearea'; ?>">Manage Area</a></li>



								<?php } if($menu=='1' || ($menu=='2' && (in_array('36', $readpermission) || in_array('36', $writepermission)))){ ?>

										<li><a href="<?php echo base_url().'admin/administration/audit_reason'; ?>">Audit reason</a></li>
								<?php } if($menu=='1' || ($menu=='2' && (in_array('47', $readpermission) || in_array('47', $writepermission)))){?>
									<li><a href="<?php echo base_url().'admin/administration/insurance_agencies'; ?>">Insurance Agencies</a></li>
								<?php } ?>

							</ul>

						</li>

					<?php } if($menu=='1' || ($menu=='2' && in_array('2', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu3.png'; ?>" alt=""><span class="hide-menu">Communication Management</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('5', $readpermission) || in_array('5', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/communication/notification/index'; ?>">Notification and SMS Templates</a></li>

								<?php } ?>

							</ul>

						</li>

					<?php } if($menu=='1' || ($menu=='2' && in_array('3', $parent))){ ?>

						<li class="coc_manage"> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu4.png'; ?>" alt=""><span class="hide-menu" style="white-space: nowrap;">COC Management</span></a>

							<ul aria-expanded="false" class="collapse">	

								<?php if($menu=='1' || ($menu=='2' && (in_array('6', $readpermission) || in_array('6', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/cocstatement/cocdetails/index'; ?>">COC Details</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('7', $readpermission) || in_array('7', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/cocstatement/cocorders/index'; ?>">COC Orders</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('8', $readpermission) || in_array('8', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/cocstatement/papermanagement/index'; ?>">Paper Management</a></li>

								<?php } ?>

							</ul>						

						</li>	

					<?php } if($menu=='1' || ($menu=='2' && in_array('4', $parent))){ ?>					

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu6.png'; ?>" alt=""><span class="hide-menu">System Setup</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('9', $readpermission) || in_array('9', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/systemusers/systemusers'; ?>">System Users</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('10', $readpermission) || in_array('10', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/rates/rates'; ?>">Rates</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('11', $readpermission) || in_array('11', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/systemsettings/systemsettings'; ?>">System Settings</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('12', $readpermission) || in_array('12', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/qualificationroutes/qualificationroute'; ?>">Qualification Routes</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('13', $readpermission) || in_array('13', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/message/message'; ?>">Messages</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('14', $readpermission) || in_array('14', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/performancesettings/plumberperformance'; ?>">Field Performance Types</a></li>

								<?php }	if($menu=='1' || ($menu=='2' && (in_array('33', $readpermission) || in_array('33', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/performancesettings/companyperformance'; ?>">Company Performance Types</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('15', $readpermission) || in_array('15', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/systemsetup/performancesettings/globalperformance'; ?>">Global Performance Settings</a></li>

								<?php }	if ($menu == '1' || ($menu == '2' && (in_array('48', $readpermission) || in_array('48', $writepermission)))) { ?>

									<li><a href="<?php echo base_url('admin/systemsetup/fieldperformancelevels/fieldperformance'); ?>">Field Performance Levels</a></li>

								<?php } if ($menu == '1' || ($menu == '2' && (in_array('49', $readpermission) || in_array('49', $writepermission)))) { ?>

									<li><a href="<?php echo base_url('admin/systemsetup/professionalbonusbadges/index'); ?>">Professional Bonus Badges</a></li>

								<?php } if ($menu == '1' || ($menu == '2' && (in_array('51', $readpermission) || in_array('51', $writepermission)))) { ?>

									<li><a href="<?php echo base_url('admin/systemsetup/auditcancelreasons/index'); ?>">Audit Cancellation Reasons</a></li>

								<?php } if ($menu == '1' || ($menu == '2' && (in_array('54', $readpermission) || in_array('54', $writepermission)))) { ?>

									<li><a href="<?php echo base_url('admin/systemsetup/apiclients/index'); ?>">API Clients</a></li>

								<?php } ?>

							</ul>						

						</li>

					<?php } if($menu=='1' || ($menu=='2' && in_array('5', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu7.png'; ?>" alt=""><span class="hide-menu">CPD Management</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($this->settings['cpd_mode']=='1'){ if($menu=='1' || ($menu=='2' && (in_array('43', $readpermission) || in_array('43', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/cpd/cpdtypesetup/reward'; ?>">CPD Reward Levels</a></li>	

								<?php }}?>

								<?php if($menu=='1' || ($menu=='2' && (in_array('16', $readpermission) || in_array('16', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/cpd/cpdtypesetup'; ?>">CPD Types</a></li>		

								<?php } if($menu=='1' || ($menu=='2' && (in_array('17', $readpermission) || in_array('17', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/cpd/cpdtypesetup/index_queue'; ?>">CPD Queue</a></li>

								<?php } ?>

							</ul>

						</li>


			<?php } if($menu=='1' || ($menu=='2' && in_array('13', $parent))){ ?>					

            <li class=""> 
			      
	             <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu_disciplinary.png'; ?>" alt=""><span class="hide-menu">Disciplinary</span></a>
      
	            <ul aria-expanded="false" class="collapse">
      
		            <?php if($menu=='1' || ($menu=='2' && (in_array('46', $readpermission) || in_array('46', $writepermission)))){ ?>
      
			           <li><a href="<?php echo base_url().'admin/disciplinary/plumber/plumber'; ?>">Plumber</a></li>
      
		             <?php } ?>
      
	            </ul>						

            </li>

			<?php } if($menu=='1' || ($menu=='2' && in_array('6', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu8.png'; ?>" alt=""><span class="hide-menu">Plumber Registration</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('18', $readpermission) || in_array('18', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/plumber/index'; ?>">Approved Plumbers</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('35', $readpermission) || in_array('35', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/plumber/index/pending'; ?>">Pending Plumbers</a></li>	

								<?php } if($menu=='1' || ($menu=='2' && (in_array('19', $readpermission) || in_array('19', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/plumber/index/rejected'; ?>">Rejected Applications</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('41', $readpermission) || in_array('41', $writepermission)))){ ?>



									<li><a href="<?php echo base_url().'admin/plumber/index/nonsubmit'; ?>">Non-submitted</a></li>



								<?php } ?>

							</ul>

						</li>

					<?php } if($menu=='1' || ($menu=='2' && in_array('7', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu9.png'; ?>" alt=""><span class="hide-menu">Company Registration</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('20', $readpermission) || in_array('20', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/company/index'; ?>">Company</a></li>

								<!--New line 28/01/2023-->

								<?php } if($menu=='1' || ($menu=='2' && (in_array('50', $readpermission) || in_array('50', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/company/index/pending'; ?>">Pending companies</a></li>

								<!-- Line end 28/01/2023 -->

								<?php } if($menu=='1' || ($menu=='2' && (in_array('21', $readpermission) || in_array('21', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/company/index/rejected'; ?>">Rejected Applications</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('40', $readpermission) || in_array('40', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/company/index/nonsubmitted'; ?>">Non-Submitted Applications</a></li>

								<?php } ?>

							</ul>

						</li>

					<?php } if($menu=='1' || ($menu=='2' && in_array('8', $parent))){ ?>

						<li class="">

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu10.png'; ?>" alt=""><span class="hide-menu">Accounts</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('52', $readpermission) || in_array('52', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/manualinvoices/index'; ?>">Manual invoices </a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('22', $readpermission) || in_array('22', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/renewal_plumber/index'; ?>">Renewal Plumber Registration Invoices</a></li>
										
								<?php } if($menu=='1' || ($menu=='2' && (in_array('23', $readpermission) || in_array('23', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/auditorsinvoices/index'; ?>">Auditors Invoices for Payment</a></li>							

								<?php } if($menu=='1' || ($menu=='2' && (in_array('24', $readpermission) || in_array('24', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/accounts'; ?>">Plumber Document Invoices</a></li><?php //[01-12-2026] was Plumber COC Invocies ?>		

								<?php } if($menu=='1' || ($menu=='2' && (in_array('37', $readpermission) || in_array('37', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/companyinvoices/index'; ?>">Company COC Invocies</a></li>	

									<?php } if($menu=='1' || ($menu=='2' && (in_array('42', $readpermission) || in_array('42', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/resellerinvoices/index'; ?>">Reseller COC Invoices</a></li>									

								<?php } if($menu=='1' || ($menu=='2' && (in_array('38', $readpermission) || in_array('38', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/regenerateinvoices/index'; ?>">Regenerate Invoices</a></li>	

								<?php } if($menu=='1' || ($menu=='2' && (in_array('39', $readpermission) || in_array('39', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/accounts/regenerateinvoices/Index/regenerateinvoiceslog'; ?>">Regenerate Invoices Log</a></li>	

								<?php } ?>

							</ul>

						</li>

					<?php } if($menu=='1' || ($menu=='2' && in_array('9', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu11.png'; ?>" alt=""><span class="hide-menu">Audits</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('25', $readpermission) || in_array('25', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/audits/index'; ?>">Manage Auditors</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('26', $readpermission) || in_array('26', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/audits/compulsory_audit/index'; ?>">Compulsory Audit Listing</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('27', $readpermission) || in_array('27', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/audits/cocallocate/indexnew'; ?>">Manage COC Allocation for Audit</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('28', $readpermission) || in_array('28', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/audits/auditstatement/index'; ?>">Manage Allocated Audits</a></li>

								<?php } if($menu=='1' || ($menu=='2' && (in_array('45', $readpermission) || in_array('45', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/audits/restricted_statement/index'; ?>">Review-Restricted Version  
										<?php if (date('Y-m-d') < date('2024-11-10')) { ?>
										<span class="badges badge-danger">New</span>
										<?php } ?>
									</a></li>

								<?php } ?>

							</ul>

						</li>		

					<?php }if($menu=='1' || ($menu=='2' && in_array('12', $parent))){ ?>	

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu11.png'; ?>" alt=""><span class="hide-menu">Reports</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('32', $readpermission) || in_array('32', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/reports/index'; ?>">Reports</a></li>

								<?php } ?>

							</ul>

						</li>	

					<?php } if($menu=='1' || ($menu=='2' && in_array('10', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu13.png'; ?>" alt=""><span class="hide-menu">Resellers Management</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('29', $readpermission) || in_array('29', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/resellers/index'; ?>">Resellers</a></li>

								<?php } ?>

							</ul>

						</li>				      

					<?php }if($menu=='1' || ($menu=='2' && in_array('11', $parent))){ ?>

						<li class=""> 

							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><img class="admin_dash_icon" src="<?php echo base_url().'assets/images/sidebar/menu14.png'; ?>" alt=""><span class="hide-menu">Help</span></a>

							<ul aria-expanded="false" class="collapse">

								<?php if($menu=='1' || ($menu=='2' && (in_array('31', $readpermission) || in_array('31', $writepermission)))){ ?>

									<li><a href="<?php echo base_url().'admin/help/index'; ?>">Help</a></li>

								<?php } ?>

							</ul>

						</li>				      

					<?php } ?>

				<?php 

					}elseif($type=='3'){ 

						$filepath				= base_url().'assets/uploads/plumber/'.$userid.'/';

						$pdfimg 				= base_url().'assets/images/pdf.png';

						$profileimg 			= base_url().'assets/images/profile.jpg';

						

						if($file2!=''){

							$explodefile2 	= explode('.', $file2);

							$extfile2 		= array_pop($explodefile2);

							$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$file2;

							$photoidurl		= $filepath.$file2;

						}else{

							$photoidimg 	= $profileimg;

							$photoidurl		= 'javascript:void(0);';

						}

				?>

					<?php 

						if ($approvalstatus=='1'){

					?>

					<div class="row pro_section">

						<div class="col-sm-9 col-md-9 col-lg-9 side_pro">

							<a data-lightbox="img" href="<?php echo $photoidurl; ?>" target="_blank" class="side_img">

								<img src="<?php echo $photoidimg; ?>" class="photo_image" width="100">

							</a>

							<p class="cus_username"><?php echo $username; ?></p>

						</div>

						<div class="col-sm-3 col-md-3 col-lg-3">

							<p class="cus_icon">

								<a href="<?php echo base_url().'plumber/profile/index'; ?>" target="_blank">

									<i class="fa fa-pencil" aria-hidden="true"></i>

								</a>

							</p>

						</div>

						<div class="reg_sec">

							<?php if($registrationno!=''){ ?>

								<p class="cus_reg">Reg No:<?php echo $registrationno; ?></p>

							<?php } ?>

							<p class="cus_ren">Renewal Date: <?php echo date('jS F Y', strtotime($expirydate)); ?></p>

						</div>

					</div>

					<div class="row side_table displaynone">

						<div class="col-sm-7 col-md-7 col-lg-7 tab_right">  

							<p class="cus_perf"> Performance Score: </p><span class="per_num"><?php echo $performancestatus; ?></span>

						</div>

						<div class="col-sm-5 col-md-5 col-lg-5 tab_left">  

							<div class="tab_top">

								<p class="cus_cou"> Country Ranking: </p><span class="coun_num"><?php echo $overallperformancestatus; ?></span>

							</div>

							<div class="tab_bot">

								<p class="cus_reg_tab"> Regional Ranking: </p> <span class="reg_num"><?php echo $provinceperformancestatus; ?></span>

							</div>

						</div>

					</div>

					

					<li>

						<div class="row side_list">

							<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

							<div class="col-sm-11 col-md-11 col-lg-10 list_name">

								<a href="<?php echo base_url().'plumber/dashboard/index'; ?>" class="cus_li_name"><p class="custom_li">Dashboard</p></a>

							</div>

						</div>

					</li>

					

					<?php } ?>

					

					<?php if($formstatus=='1'){ ?>

					<?php 

                       $this->db->select('*');

                       $this->db->from('messages');                  

                       $this->db->where("groups='1' AND status='1'");

                       $query=$this->db->get();

                       $data= $query->result_array();

                       $msg = "";

                       $countdata = count($data);

					   $iteration = 1;

                       foreach ($data as $key => $value) {



                       	if (count($data) > 1 && ($iteration < $countdata)) $horizontalline = $this->config->item('horizontalline1');

							else $horizontalline = '';

                       		       				            

                       $currentDate = date('Y-m-d');

                       $startdate   = date('Y-m-d',strtotime($value['startdate']));

                       $enddate = date('Y-m-d',strtotime($value['enddate']));

                       if ($currentDate>= $startdate && $currentDate<=$enddate){

                       	$msg = $msg.$value['message'].'</br>'.$horizontalline.'</br>'; 

							

                            }

                            ++$iteration;

                       }

                    ?>

                      

						<?php 

						if (($designation == '4' || $designation == '6') && $approvalstatus=='1'){

						?>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/purchasecoc/index'; ?>" class="cus_li_name"><p class="custom_li">Purchase COC</p></a>

									</div>

								</div>

							</li>

							<?php  } if ($approvalstatus=='1') { ?>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/mycpd/index'; ?>" class="cus_li_name"><p class="custom_li">My CPD</p></a>

									</div>

								</div>

							</li>

							<li><hr class="mt-2 mb-3 ml-4 mr-2"/></li>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name mb-3">

										<b style="font-weight: 600;">Statements</b>									

									</div>

								</div>

							</li>

							<?php } if (($designation == '4' || $designation == '6') && $approvalstatus=='1'){ ?>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/cocstatement/index'; ?>" class="cus_li_name"><p class="custom_li">COC Statement</p></a>										

									</div>

								</div>

							</li>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/auditstatement/index'; ?>" class="cus_li_name"><p class="custom_li">Audit Statement</p></a>

									</div>

								</div>

							</li>

						<?php

						} 

						?>

						

						<?php 

						if ($approvalstatus=='1') {							

						?>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/myaccounts/index'; ?>" class="cus_li_name"><p class="custom_li">My Accounts</p></a>

									</div>

								</div>

							</li>	

							<li><hr class="mt-2 mb-3 ml-4 mr-2"/></li>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name mb-3">

										<b style="font-weight: 600;">Metrics</b>									

									</div>

								</div>

							</li>						

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/performancestatus/index'; ?>" class="cus_li_name"><p class="custom_li">Performance Status</p></a>

									</div>

								</div>

							</li>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="javascript:;" class="cus_li_name"><p class="custom_li">Membership Status</p></a>

									</div>

								</div>

							</li>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/friends/index'; ?>" class="cus_li_name"><p class="custom_li">Friends</p></a>

									</div>

								</div>

							</li>

							<li><hr class="mt-2 mb-3 ml-4 mr-2"/></li>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name mb-3">

										<b style="font-weight: 600;">Settings</b>				

									</div>

								</div>

							</li>

							<?php if ($registrationno !='') { ?>

							<li>

								

								<div class="row side_list">



									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">								

                                       <input type="hidden"  name="email" value="<?php echo $email; ?>">

                                        <input type="hidden" name="usersplumberid" value="<?php echo $email ?>">



										<a href="<?php echo base_url().'plumber/lms/index/pirbonline_autologin' ?>" id="pirblmssubmit" email="<?php echo $email ?>" password="<?php echo $password ?>" class="cus_li_name" target="_blank">										 

											 <p class="custom_li" id="pirblmssubmit" class="btn btn-primary">PIRB Online</p></a>





									</div>					



								</div>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/lms/index'; ?>" class="cus_li_name"><p class="custom_li">IOPSA Training</p></a>

									</div>

								</div>

							</li>

							<?php } ?>

						<?php

						}else{ 

						?>

							<li>

								<div class="row side_list">

									<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

									<div class="col-sm-11 col-md-11 col-lg-10 list_name">

										<a href="<?php echo base_url().'plumber/profile/index'; ?>" class="cus_li_name"><p class="custom_li">My Profile</p></a>

									</div>

								</div>

							</li>

						<?php }?>



						<li>

							<div class="row side_list">

								<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

								<div class="col-sm-11 col-md-11 col-lg-10 list_name">

									<a href="<?php echo base_url('authentication/logout/switchuser'); ?>" class="cus_li_name"><p class="custom_li">Switch to company</p></a>

								</div>

							</div>

						</li>

						<li>

							<div class="row side_list">

								<div class="col-sm-1 col-md-1 col-lg-1 list_icon"></div>

								<div class="col-sm-11 col-md-11 col-lg-10 list_name">

									<a href="<?php echo base_url('authentication/logout'); ?>" class="cus_li_name"><p class="custom_li">Logout</p></a>

								</div>

							</div>

						</li>

						

						<?php if($msg!='' && $approvalstatus=='1'){?>

							<div id="message">

								<?php echo $msg;?>

							</div>

						<?php }?>



					<?php }elseif($formstatus=='0'){ ?>

						<li>

							<div class="row side_list">

								<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

									<a href="<?php echo base_url().'plumber/registration/index'; ?>"><i class="fa fa-user" aria-hidden="true"></i></a>

								</div>

								<div class="col-sm-9 col-md-9 col-lg-9 list_name">

									<a href="<?php echo base_url().'plumber/registration/index'; ?>" class="cus_li_name"><p class="custom_li">My Profile</p></a>

								</div>

							</div>

						</li>

					<?php } ?>

				<?php }elseif($type=='4'){



				 ?>

				 	<?php if ($company_approval =='1') { ?>

						<li><a href="<?php echo base_url().'company/dashboard/index'; ?>">Dashboard</a></li>

					<?php } ?>

					<?php if($formstatus=='1'){ ?>

						<li><a href="<?php echo base_url().'company/profile/index'; ?>">My Profile</a></li>

						<?php if ($company_approval =='1') { ?>

							<li><a href="<?php echo base_url().'company/purchasecoc/index'; ?>">Purchase COC</a></li>

							<li><a href="<?php echo base_url().'company/cocstatement/index'; ?>">COC Statement</a></li>

							<li><a href="<?php echo base_url().'company/auditdetails/index'; ?>">Audit Details</a></li>

							<li><a href="<?php echo base_url().'company/employee_listing'; ?>">Employee Listing</a></li>
					
						
							 <!-- <li><a href="#"  id="autosync_findar" >Connect Findar</a></li> -->

							

						<?php } ?>

						<?php if ($company_approval =='1') { ?>

							<li><a href="<?php echo base_url().'company/accountdetails/index'; ?>">Account Details</a></li>

						<li><a href="<?php echo base_url().'company/performancedetails/index'; ?>">Performance Details</a></li>

						<li><a href="<?php echo base_url().'company/documents/index'; ?>">Documents and Letters</a></li>

						<?php } ?>

						

					<?php }elseif($formstatus=='0'){ ?>

						<li><a href="<?php echo base_url().'company/registration/index'; ?>">My Profile</a></li>

					<?php } ?>

					<li><a href="<?php echo base_url().'company/help/index'; ?>">Help</a></li>

                    <?php 

                        

                       $this->db->select('*');

                       $this->db->from('messages');                  

                       $this->db->where("groups='4' AND status='1'");

                       $query=$this->db->get();

                       $data= $query->result_array();

                       $msg = "";

                       $countdata = count($data);

					   $iteration = 1;



                       foreach ($data as $key => $value) {

                       	if (count($data) > 1 && ($iteration < $countdata)) $horizontalline = $this->config->item('horizontalline1');

							else $horizontalline = '';

                       		       				            

                       $currentDate = date('Y-m-d');

                       $startdate   = date('Y-m-d',strtotime($value['startdate']));

                       $enddate = date('Y-m-d',strtotime($value['enddate']));

                       if ($currentDate>= $startdate && $currentDate<=$enddate){

                       	$msg = $msg.$value['message'].'</br>'.$horizontalline.'</br>'; 

							

                            }

                            ++$iteration;

                       }

                    

						?>

						<?php if($msg!=''){?>



						<div id="message">

							<?php echo $msg;?>

						</div><?php }?>

						 

				<?php }elseif($type=='5'){ 

						$this->db->select('*');

						$this->db->from('messages');                  

						$this->db->where("groups='2' AND status='1'");

						$query=$this->db->get();

						$data= $query->result_array();

						$msg = "";

						$countdata = count($data);

						$iteration = 1;

						

						foreach ($data as $key => $value) {

							if (count($data) > 1 && ($iteration < $countdata)) $horizontalline = $this->config->item('horizontalline1');

							else $horizontalline = '';



							$currentDate = date('Y-m-d');

							$startdate   = date('Y-m-d',strtotime($value['startdate']));

							$enddate = date('Y-m-d',strtotime($value['enddate']));

							if ($currentDate>= $startdate && $currentDate<=$enddate){

								$msg = $msg.$value['message'].'</br>'.$horizontalline.'</br>'; 

							}

							++$iteration;

						}

					   

						$filepath				= base_url().'assets/uploads/auditor/';

						$pdfimg 				= base_url().'assets/images/pdf.png';

						$profileimg 			= base_url().'assets/images/profile.jpg';



						if($file1!=''){

							$explodefile2 	= explode('.', $file1);

							$extfile2 		= array_pop($explodefile2);

							$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$file1;

							$photoidurl		= $filepath.$file1;

						}else{

							$photoidimg 	= $profileimg;

							$photoidurl		= 'javascript:void(0);';

						}

						

						$userstatus = (isset($this->config->item('auditorstatus')[$status])) ? $this->config->item('auditorstatus')[$status] : '';

				?>

					

					<div class="row pro_section">

						<div class="col-sm-9 col-md-9 col-lg-9 side_pro">

							<a data-lightbox="img" href="<?php echo $photoidurl; ?>" class="side_img"><!-- 05/05/2023 -->

								<img src="<?php echo $photoidimg; ?>" class="photo_image" width="100">

							</a>

							<p class="cus_username"><?php echo $username; ?></p>

						</div>

						<div class="col-sm-3 col-md-3 col-lg-3">

							<p class="cus_icon">

								<a href="<?php echo base_url().'auditor/profile/index'; ?>" target="_blank">

									<i class="fa fa-pencil" aria-hidden="true"></i>

								</a>

							</p>

						</div>

						<div class="reg_sec">							

							<p class="cus_reg">My Status:<?php echo isset($this->config->item('auditorstatus')[$auditorstatus]) ? $this->config->item('auditorstatus')[$auditorstatus] : ''; ?></p>

						</div>

					</div>



					<li>

						<table border="1px">

							<thead>

								<tr>

									<td>

										<p class="cus_reg">Open Audits</p>

									</td>

									<td>

										<p class="custom_li"><?php echo $openaudits; ?></p>

									</td>

								</tr>

							</thead>

						</table>

						</br>						

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'auditor/dashboard/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/tachometer.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'auditor/dashboard/index'; ?>" class="cus_li_name"><p class="custom_li">Dashboard</p></a>

							</div>

						</div>

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'auditor/auditstatement/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/list.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'auditor/auditstatement/index'; ?>" class="cus_li_name"><p class="custom_li">Audit Statement</p></a>										

							</div>

						</div>

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'auditor/accounts/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/amount.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'auditor/accounts/index'; ?>" class="cus_li_name"><p class="custom_li">Accounts</p></a>										

							</div>

						</div>

					</li>

					<!-- <li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'auditor/reportlisting/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/pen.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'auditor/reportlisting/index'; ?>" class="cus_li_name"><p class="custom_li">My Report Listing</p></a>										

							</div>

						</div>

					</li> -->

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'auditor/help/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/info.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'auditor/help/index'; ?>" class="cus_li_name"><p class="custom_li">Help</p></a>

							</div>

						</div>

					</li>

					<?php if($msg!='' && $approvalstatus=='1'){?>

						<div id="message">

							<?php echo $msg;?>

						</div>

					<?php }?>



				<?php }elseif($type=='6'){

					

						$this->db->select('*');

						$this->db->from('messages');                  

						$this->db->where("groups='3' AND status='1'");

						$query=$this->db->get();

						$data= $query->result_array();

						$msg = "";

						$countdata = count($data);

						$iteration = 1;



						foreach ($data as $key => $value) {	

						if (count($data) > 1 && ($iteration < $countdata)) $horizontalline = $this->config->item('horizontalline1');

							else $horizontalline = '';



							$currentDate = date('Y-m-d');

							$startdate   = date('Y-m-d',strtotime($value['startdate']));

							$enddate = date('Y-m-d',strtotime($value['enddate']));

							if ($currentDate>= $startdate && $currentDate<=$enddate){

								$msg = $msg.$value['message'].'</br>'.$horizontalline.'</br>'; 

							}

							++$iteration;

						}

						

						$filepath				= base_url().'assets/uploads/resellers/';

						$pdfimg 				= base_url().'assets/images/pdf.png';

						$profileimg 			= base_url().'assets/images/profile.jpg';

						

						if($file2!=''){

							$explodefile2 	= explode('.', $file2);

							$extfile2 		= array_pop($explodefile2);

							$photoidimg 	= (in_array($extfile2, ['pdf', 'tiff'])) ? $pdfimg : $filepath.$file2;

							$photoidurl		= $filepath.$file2;

						}else{

							$photoidimg 	= $profileimg;

							$photoidurl		= 'javascript:void(0);';

						}

				 ?>

					<div class="row pro_section">

						<div class="col-sm-9 col-md-9 col-lg-9 side_pro">

							<!-- 23/05/2023 -->

							<a data-lightbox="img" href="<?php echo $photoidurl; ?>" class="side_img">

								<img src="<?php echo $photoidimg; ?>" class="photo_image" width="100">

							</a>							

							<p class="cus_username"><?php echo $username; ?></p>

						</div>

						<div class="col-sm-3 col-md-3 col-lg-3">

							<p class="cus_icon">

								<a href="<?php echo base_url().'resellers/profile/index'; ?>" target="_blank">

									<i class="fa fa-pencil" aria-hidden="true"></i>

								</a>

							</p>

						</div>

						<div class="reg_sec">							

							<p class="cus_reg">Primary Contact:<?php echo $mobile_phone; ?></p>

						</div>

					</div>

					<li>

						<table border="1px">

							<thead>

								<tr>

									<td>

										<p class="cus_reg">COC Numbers in Stock</p>

									</td>

									<td>

										<p class="custom_li"><?php echo $cocstock;?></p>

									</td>

								</tr>

							</thead>

						</table>

						</br>						

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'resellers/dashboard/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/tachometer.png'; ?>" alt=""></i></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'resellers/dashboard/index'; ?>" class="cus_li_name"><p class="custom_li">Dashboard</p></a>

							</div>

						</div>

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'resellers/cocstatement/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/note.png'; ?>" alt=""></i></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'resellers/cocstatement/index'; ?>" class="cus_li_name"><p class="custom_li">COC Statement</p></a>										

							</div>

						</div>

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'resellers/allocatecoc/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/notego.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'resellers/allocatecoc/index'; ?>" class="cus_li_name"><p class="custom_li">Allocate COC</p></a>										

							</div>

						</div>

					</li>

					<li>

						<div class="row side_list">

							<div class="col-sm-3 col-md-3 col-lg-3 list_icon">

								<a href="<?php echo base_url().'resellers/help/index'; ?>"><img src="<?php echo base_url().'assets/images/sidebar/info.png'; ?>" alt=""></a>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 list_name">

								<a href="<?php echo base_url().'resellers/help/index'; ?>" class="cus_li_name"><p class="custom_li">Help</p></a>

							</div>

						</div>

					</li>

					<?php if($msg!=''){?>

						<div id="message">

							<?php echo $msg;?>

						</div>

					<?php }?>

					

				<?php } ?>	

			</ul>

			<?php if ($company_approval =='1' ) { ?>
				
			<button id="autosync_findar" disabled >Go to Job Manager
			<svg width="800px" height="800px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
	       	<path fill="#000000" fill-rule="evenodd" d="M5.29289,3.70711 C4.90237,3.31658 4.90237,2.68342 5.29289,2.29289 C5.68342,1.90237 6.31658,1.90237 6.70711,2.29289 L11.7071,7.29289 C12.0976,7.68342 12.0976,8.31658 11.7071,8.70711 L6.70711,13.7071 C6.31658,14.0976 5.68342,14.0976 5.29289,13.7071 C4.90237,13.3166 4.90237,12.6834 5.29289,12.2929 L9.58579,8 L5.29289,3.70711 Z"/>
	      	</svg>
			</button>
			<?php } ?>	
		</nav>

	</div>

</aside>

<div class="modal model" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="form-group">
                            <div class="otp_h4">
                                <h4 class="mb-15"></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                        <input type="hidden" name="skill_id" class="skill_id">
                        <div class="otp_buttons">
                            <button type="button" class="btn btn-success findar_login_link" id="findar_login_link" data-dismiss="modal">Go to Findar Login</button>
														<button type="button" class="btn btn-success verify">Grant Permission</button>
                            <button type="button" class="btn btn-success no-btn" data-dismiss="modal">Go Back</button>
													</div>
            </div>
        </div>
    </div>
</div>

<!-- New gif -->
<!-- <img src="<?php //echo base_url().'gif-new.gif'; ?>" alt="Image Description" style="width: 31px;border-radius: 3px;"> -->


<script>
var findar_url 	= <?php echo json_encode($findar_url); ?>;
var user_id 	= "<?php echo $userid; ?>";
$(document).ready(function() {

	$('#autosync_findar').prop('disabled', false);
    $('#autosync_findar').click(function(event) {
		$('#autosync_findar').prop('disabled', true);
        event.preventDefault(); 
        $.ajax({
	        url: '<?php echo base_url().'ajax/index/get_licensedplumber'; ?>',
	        type: 'POST', 
	        data: {companyid : user_id},
	        success: function(response) {
	        	var responsedata = JSON.parse(response)
	        	var plumbercount = responsedata.plumberdata; 
	        	console.log(plumbercount.length)
	        	if (plumbercount.length > 0) {
        			findar_connect();
	        	}else {
	        		var message = 'You need to have at least 1 Active Licenced Plumber on your company profile before you can access the Job Manager.<p>Please confirm your licensed plumbers are active and that they are linked to your company.</p>';
					
					$('.modal-title').text("No Licensed Plumbers");
					$('.modal-body .otp_h4 h4').html(message);
					$('.model').css('display', 'block');
					$('.no-btn').css('display', 'block');
					$('.otp_buttons').css('justify-content', 'center');
					$('.verify').css('display', 'none');
					$('.findar_login_link').css('display', 'none');
					$('.no-btn').click(function() {
						$('.model').css('display', 'none'); 
					});
	        	}
	        },
	    });
    });
});

function findar_connect() {
    
	var dataToSend ={
		userid  		: "<?php echo $userid; ?>",
      	email  		: "<?php echo $email; ?>",
      	company_name: "<?php echo $company_name; ?>",
		type   		: "<?php echo $type; ?>",
		status 		: "<?php echo $status; ?>"
    };
	
   	$.ajax({
        url: '<?php echo base_url().'ajax/index/proxy_url'; ?>',
        type: 'POST', 
        data: dataToSend,
        dataType: 'json',
        success: function(response) {
        	console.log(response);
        	console.log(response.status);
			if ((response.status == 1) && (response.responsedata == "1")) {
		     	var email = encodeURIComponent(dataToSend.email); 
				var url = findar_url + "redirect_login/" + btoa(email)+ "/" + response.otak;
 				window.open(url, '_blank'); 
			} else if ((response.status == 1) && (response.responsedata == "2")){
				$('.modal-title').text("Cannot Create Account");
				$('.modal-body .otp_h4 h4').html("A Findar account with your email address <strong>" + dataToSend.email + "</strong> already exists. To Link Audit-IT with your existing Findar account you need to Login to Findar, go to account settings and find the Link Account section.<br><br>If you do not have a Findar Account, please contact support@findar.co.za for more details.");
				$('.model').css('display', 'block');
				$('.no-btn').css('display', 'block');
				$('.verify').css('display', 'none');
				$('.findar_login_link').css('display', 'block');
				$('.otp_buttons').css('justify-content', 'space-between');
				$('.no-btn').click(function() {
					$('.model').css('display', 'none'); 
				});
			} else if ((response.status == 1) && (response.responsedata == "3")) {
				console.log('3');
				var message = 'By clicking the "Grant Permission" button below, you give Audit-IT permission to create and link an account on your behalf with Findar. This process will also allow Audit-IT to share your relevant information with Findar to facilitate seamless integration and service enhancement. Please ensure you have reviewed and understood the terms of information sharing and account linkage between Audit-IT and Findar before proceeding.<p class="check_terms" style="margin-top:5px;margin-bottom:0px"><input type="checkbox" name="terms" class="terms"> I have read and accepted the <a href="https://www.pirb.co.za/JMS-Terms" target="_blank">Terms and Conditions</a></p>';
					
				$('.modal-title').text("Permission Required");
				$('.modal-body .otp_h4 h4').html(message);
				$('.model').css('display', 'block');
				$('.findar_login_link').css('display', 'none');
				$('.otp_buttons').css('justify-content', 'space-between');
				$('.verify').off('click').on('click', function() {
					if (!$('.terms').is(':checked')) {
				        if ($('.check_terms').next('.error-message').length === 0) {
				            $('.check_terms').after('<span class="error-message" style="color: red; display: block;">Please accept the Terms and Conditions.</span>');
				        }
				        return; 
				    }
				    $('.error-message').remove();
                    create_account_process_findar();
                    $('.model').css('display', 'none');
  				});
				$('.terms').on('click', function() {
					if (!$('.terms').is(':checked')) {
				        if ($('.check_terms').next('.error-message').length === 0) {
				            $('.check_terms').after('<span class="error-message" style="color: red; display: block;">Please accept the Terms and Conditions.</span>');
				        }
				        return; 
				    }
				    $('.error-message').remove();
  				});
					
				$('.no-btn').click(function() {
					$('.model').css('display', 'none'); 
				});
			}
			$('#autosync_findar').prop('disabled', false);
        },
        error: function(xhr, status, error) {
            console.error('Error occurred while sending data:', error);
			$('#autosync_findar').prop('disabled', false);
		}
    });
}

function closeModal() {
        $('.model').css('display', 'none'); 
        $('body').css('overflow', 'auto'); 
    }

    $('.close').click(function() {
        closeModal(); 
    });
function create_account_process_findar(){
    $('#autosync_findar').prop('disabled', true);
	var button 	= $('.verify');  
    if (button.prop('disabled')) return;  
    button.prop('disabled', true);  
		console.log(2);
	var data 	= {
			  		email  		: "<?php echo $email; ?>",
			  		status 		: "<?php echo $status; ?>",
			  		company_name: "<?php echo $company_name; ?>",
			  		type 		: "<?php echo $type; ?>",
			  		mobile_phone: "<?php echo $mobile_phone; ?>",
			  		password_raw: "<?php echo $password; ?>",
			  		firstname 	: "<?php echo $firstname; ?>",
			  		surname 	: "<?php echo $surname; ?>",
					vat_no 		: "<?php echo $vat_no; ?>",
					reg_no 		: "<?php echo $reg_no; ?>",
					audit_userid: "<?php echo $userid; ?>",
						
			    };
	   	$.ajax({
	        url: '<?php echo base_url().'ajax/index/create_process'; ?>',
	        type: 'POST', 
	        data: data,
	        dataType: 'json',
	        success: function(response) {
	        	console.log('1r-'+response);
				if((response.status == 1) && (response.responsedata == "1")){
					console.log('2r');
					$('#autosync_findar').prop('disabled', false);	            	
	            	var email = encodeURIComponent("<?php echo $email; ?>"); 
					var url = findar_url + "redirect_login/" + btoa(email)+ "/" + response.otak;
 					window.open(url, '_blank'); 
	          	}else if((response.status == 1) && (response.responsedata == "4")){
					console.log('3r');		
	            	alert("Try again later");
	          	}
				$('#autosync_findar').prop('disabled', false);
				button.prop('disabled', false);  
	        },
	         error: function(xhr, status, error) {
	            console.error('Error occurred while sending data:', error);
							$('#autosync_findar').prop('disabled', false);
						}
	    });

}


	document.getElementById("findar_login_link").addEventListener("click", function() {
		window.open(findar_url, "_blank"); 

});

</script>