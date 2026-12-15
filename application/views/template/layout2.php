<?php 
	$sitename	= $this->config->item('sitename');
	$userid		= $userdata['id'];
	$type       = $userdata['type'];
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="">
		<meta name="author" content="">
		<link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url().'assets/images/logo.png'; ?>">
		<title><?php echo $sitename; ?></title>		
		<link href="<?php echo base_url().'assets/css/style.min.css'; ?>" rel="stylesheet">
		<?php
			if(in_array('datatables', $plugins)){ 
				echo '<link href="'.base_url().'assets/plugins/datatables/css/jquery.dataTables.min.css" rel="stylesheet">';
			}
			if(in_array('datatablesresponsive', $plugins)){ 
				echo '<link href="'.base_url().'assets/plugins/datatables/css/responsive.dataTables.min.css" rel="stylesheet">';
			}
			if(in_array('sweetalert', $plugins)){ 
				echo '<link href="'.base_url().'assets/plugins/sweetalert2/sweetalert2.min.css" rel="stylesheet">';
			}
			//print_r($plugins);die;
			if(in_array('select2', $plugins)){ 
				echo '<link href="'.base_url().'assets/plugins/select2/select2.min.css" rel="stylesheet">';
			}
			if(in_array('datepicker', $plugins)){ 
				echo '<link href="'.base_url().'assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet">';
			}
			if(in_array('csschart', $plugins)){ 
				echo '<link href="'.base_url().'assets/plugins/css-chart/css-chart.css" rel="stylesheet">';
			}/* 12/04/2023*/
			// if((($type=='3') || ($type=='4') || ($type=='5') ||($type=='6') ) || (in_array('lightbox', $plugins))){
			// 	//echo '<link href="'.base_url().'assets/plugins/responsive-mini-lightbox/css/main.css" rel="stylesheet">';
			// 	echo '<link href="'.base_url().'assets/plugins/responsive-mini-lightbox/css/lightbox.min.css" rel="stylesheet">';
			// }

			if((($type=='3') || ($type=='4') || ($type=='5') ||($type=='6') ) || (in_array('photoswipe', $plugins))){
				echo '<link href="'.base_url().'assets/plugins/photoswipe/photoswipe.css" rel="stylesheet">';
			}



		?>
		<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
			<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
		<link href="<?php echo base_url().'assets/css/custom.css?version=6.47'; ?>" rel="stylesheet">
		<?php
			if(in_array('cpd', $plugins)){ 
				echo '<link href="'.base_url().'assets/css/cpd-style.css?version=1.0" rel="stylesheet">';
			}			
		?>
		<script src="<?php echo base_url().'assets/plugins/jquery/jquery-3.2.1.min.js?version=5.0'; ?>"></script>

	</head>

	<body class="skin-blue fixed-layout">
		<div class="preloader">
			<div class="loader">
				<div class="loader__figure"></div>
				<p class="loader__label">PIRB</p>
			</div>
		</div>
		<div id="main-wrapper">
			<header class="topbar">
				<nav class="navbar top-navbar navbar-expand-md navbar-dark">
					<div class="navbar-header">
						<a class="navbar-brand" href="<?php echo base_url(); ?>">
							<img class="logo" src="<?php echo base_url().'assets/images/logo_resize.png'; ?>" alt="Auditit"/>
							<img class="navbar_logo" src="<?php echo base_url().'assets/images/logo.png'; ?>" alt="Auditit"/>
						</a>
					</div>
					<div class="navbar-collapse">
						<ul class="navbar-nav mr-auto">
							<li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
							<li class="nav-item"> <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a> </li>
						</ul>
						<ul class="navbar-nav my-lg-0">
							<li class="nav-item dropdown u-pro">
								<a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo base_url().'assets/images/profile.jpg'; ?>" alt="profile" class=""> <span class="hidden-md-down">&nbsp;<i class="fa fa-angle-down"></i></span> </a>
								<div class="dropdown-menu dropdown-menu-right animated flipInY">
									<a href="<?php echo base_url('authentication/logout'); ?>" class="dropdown-item"><i class="fa fa-power-off"></i> Logout</a>

									<?php if( $type==3){?>
									<a href="<?php echo base_url('authentication/logout/switchuser'); ?>" class="dropdown-item"><i class="fa fa-refresh" aria-hidden="true"></i> Switch to company</a>
								   <?php }elseif($type==4){ ?>
									<a href="<?php echo base_url('authentication/logout/switchuser'); ?>" class="dropdown-item"><i class="fa fa-refresh" aria-hidden="true"></i> Switch to plumber</a>
								   <?php } ?>

								</div>
							</li>
						</ul>
					</div>
				</nav>
			</header>
			<?php echo (isset($sidebar) ? $sidebar : ''); ?>
			<div class="page-wrapper">
				<div class="container-fluid">
					<?php echo (isset($content) ? $content : ''); ?>
				</div>
			</div>
			<footer class="footer">
				<?php echo $sitename; ?>
			</footer>
		</div>
		
		<script src="<?php echo base_url().'assets/plugins/popper/popper.min.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/plugins/bootstrap/dist/js/bootstrap.min.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/js/perfect-scrollbar.jquery.min.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/js/waves.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/js/sidebarmenu.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/plugins/sticky-kit-master/dist/sticky-kit.min.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/plugins/sparkline/jquery.sparkline.min.js'; ?>"></script>
		
		<?php
			if(in_array('rating', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/rating/rating.js"></script>';
			}
			if(in_array('datatables', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/datatables/js/jquery.dataTables.min.js"></script>';
			}
			if(in_array('datatablesresponsive', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/datatables/js/dataTables.responsive.min.js"></script>';
			}
			if(in_array('sweetalert', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/sweetalert2/sweetalert2.min.js"></script>';
			}
			if(in_array('select2', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/select2/select2.min.js"></script>';
			}
			if(in_array('validation', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/jquery-validation/jquery.validate.min.js"></script>';
			}
			if(in_array('datepicker', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>';
			}
			if(in_array('inputmask', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/inputmask/jquery.inputmask.bundle.min.js"></script>';
			}
			if(in_array('tinymce', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/tinymce/js/tinymce.min.js"></script>';
			}
			if(in_array('echarts', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/echarts/echarts-all.js"></script>';
			}
			if(in_array('knob', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/knob/jquery.knob.js"></script>';
			}
			if(in_array('zingchart', $plugins)){ 
				echo '<script src="'.base_url().'assets/plugins/zingchart/zingchart.min.js"></script>';
			}/* 12/04/2023 */
			if((($type=='3') || ($type=='4') || ($type=='5') ||($type=='6') ) || (in_array('lightbox', $plugins))){
				echo '<script src="'.base_url().'assets/plugins/responsive-mini-lightbox/js/lightbox.min.js?version=1.1"></script>';
			}			
		
		?>		
		<script src="<?php echo base_url().'assets/js/custom.min.js'; ?>"></script>
		<script src="<?php echo base_url().'assets/js/custom.js?version=10.67'; ?>"></script>
		<!--  12/04/2023  -->
	 	<?php if((($type=='3') || ($type=='4') || ($type=='5') ||($type=='6') ) || (in_array('lightbox', $plugins))){ ?> 
			<script type="text/javascript">
				// const lb = lightbox();
				// $('.lb-initialized').find('img').attr('width','100');
			</script>
		<?php } ?>
		<script type="text/javascript">
			// $('.lightbox-img').on('click',function(){
			// 	var notication= false;

			// 	var actual_width = $(this).prop('naturalWidth');
			// 	var actual_height = $(this).prop('naturalHeight');
			//     var maxWidth = $(this).css("max-width");
			//     maxWidth = maxWidth.replace('px','');
			//     var maxWidth_new = parseInt(maxWidth)+parseInt(50); 

			//     var widthlimit = parseInt($(this).attr("data-maxwidth"))+parseInt(200);

			//     var heigthlimit = parseInt($(this).attr("data-maxheight"))+parseInt(200);

			//     var maxHeight = $(this).css("max-height");
			//     maxHeight = maxHeight.replace('px','');
			//     var maxHeight_new = parseInt(maxHeight)+parseInt(50);


			//     widthlimit = !isNaN(widthlimit) ? widthlimit:maxWidth;
			//     heigthlimit = !isNaN(heigthlimit) ? heigthlimit:maxHeight;

			//     if((maxWidth_new <= widthlimit) && (maxHeight_new <= heigthlimit))
			//     {
			//     	if(actual_height <= parseInt($(this).attr("data-maxheight")))
			//     		alert('Image is too small.');	
			//     	else if((parseInt(actual_height)+parseInt(50))<= maxHeight_new)
			//     		notication = true;
			//     	else
			//     	{
			//     		$(this).css("max-width",maxWidth_new);
			//     		$(this).css("max-height",maxHeight_new);
			//     	}
			//     }
			//     else
			//     	notication = true;

			//     if(notication == true)
			//     	alert('Maximum zoom-in level reached.');	

			// });
		</script>

		<!-- 15/04/2026 -->
		<?php if((($type=='3') || ($type=='4') || ($type=='5') ||($type=='6') ) || (in_array('photoswipe', $plugins))){ ?> 
		<script src="<?= base_url() ?>assets/plugins/photoswipe/umd/photoswipe.umd.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/photoswipe/umd/photoswipe-lightbox.umd.min.js"></script>
		<script src="<?= base_url() ?>assets/plugins/exif/exif.min.js"></script>

		<script>

			function initLightbox() {

			 	preparePswpLinks();

				const lightbox = new PhotoSwipeLightbox({
					gallery: '.pswp-gallery',
					children: 'a.pswp-link',
					pswpModule: PhotoSwipe,
					wheelToZoom: true,
					padding: { top: 40, bottom: 40, left: 100, right: 100 }
				});

				/* Register metadata UI */
				lightbox.on('uiRegister', function () {
					lightbox.pswp.ui.registerElement({
						name: 'custom-caption',
						order: 9,
						isButton: false,
						appendTo: 'root',
						html: '<div id="pswp-meta">Loading metadata...</div>'
					});
				});

			/* Load EXIF when image opens */
				lightbox.on('change', () => {

					const currSlide = lightbox.pswp.currSlide;
					const imgSrc = currSlide.data.src;

					const img = new Image();
					img.src = imgSrc;

					img.onload = function () {

						EXIF.getData(img, function () {

							const dateRaw = EXIF.getTag(this, "DateTime");
							const model = EXIF.getTag(this, "Model");

							const lat = EXIF.getTag(this, "GPSLatitude");
							const latRef = EXIF.getTag(this, "GPSLatitudeRef");

							const lng = EXIF.getTag(this, "GPSLongitude");
							const lngRef = EXIF.getTag(this, "GPSLongitudeRef");

							let latitude = null;
							let longitude = null;

							if (lat && lng && latRef && lngRef) {
								latitude = convertDMSToDD(lat, latRef);
								longitude = convertDMSToDD(lng, lngRef);
							}

							/* Format date */
							let date = dateRaw 
								? dateRaw.replace(/^(\d{4}):(\d{2}):(\d{2})/, '$1-$2-$3')
								: 'N/A';

							let html = `
								<strong>Date:</strong> ${date}<br>
								<strong>Location:</strong> ${latitude ? latitude + ', ' + longitude : 'No GPS'}
							`;

						
							document.getElementById('pswp-meta').innerHTML = html;
						});
					};
				});				


				function convertDMSToDD(dms, ref) {
					let dd = dms[0] + (dms[1] / 60) + (dms[2] / 3600);
					return (ref === "S" || ref === "W") ? -dd : dd;
				}

				lightbox.init();
			}


			function preparePswpLinks() {

				document.querySelectorAll('a.pswp-link').forEach(anchor => {

					// skip if already processed
					if (anchor.dataset.pswpWidth) return;

					const img = new Image();
					img.src = anchor.href;

					img.onload = function () {
						anchor.setAttribute('data-pswp-width', this.naturalWidth);
						anchor.setAttribute('data-pswp-height', this.naturalHeight);
					};
				});
			}
		</script>

		<script>
			document.addEventListener("DOMContentLoaded", function () {
				if (typeof initLightbox === "function" && document.querySelector('.pswp-link')) {
					initLightbox();
				}
			});
		</script>	


		<?php }  ?>
	</body>
</html>