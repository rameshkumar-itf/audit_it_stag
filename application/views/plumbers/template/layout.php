<?php
$sitename	= $this->config->item('sitename');
$userid		= (isset($userdata) && !empty($userdata['id'])) ? $userdata['id'] : '';
$type       = (isset($userdata) && !empty($userdata['type'])) ? $userdata['type'] : 'plumber';
$page		= (isset($page) && !empty($page)) ? $page : '';

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title><?php echo (!empty($sitename)) ? $sitename : 'Audit IT'; ?></title>

	<link rel="manifest" href="<?php echo base_url('manifest.webmanifest'); ?>">
	<meta name="theme-color" content="#806a50">
	<link rel="icon" type="image/png" sizes="192x192" href="<?php echo base_url('assets/images/pwa/icon-192.png'); ?>">
	<link rel="apple-touch-icon" href="<?php echo base_url('assets/images/pwa/apple-touch-icon.png'); ?>">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="Audit-it">
	<meta name="apple-mobile-web-app-status-bar-style" content="default">
	<!-- CSS-->
	<!--<link href="<?php echo base_url('assets/general/css/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet">  -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('assets/general/css/all.min.css'); ?>" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

	<!-- <link href="<?php //echo base_url('assets/general/css/custom.css?v=1.4'); 
						?>" rel="stylesheet" /> -->
	<!-- <link href="<?php //echo base_url('htmltemplate/css/custom.css?version=2.0.99'); ?>" rel="stylesheet" /> -->
	<link href="<?php echo base_url('assets/general/css/custom.css?version=2.1.3'); ?>" rel="stylesheet" />

	<!-- JS-->
	<script src="<?php echo base_url('assets/general/plugins/jquery-3.6.0.min.js'); ?>"></script>
	<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	    <title>audit-IT</title>
	    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	    <link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
		<link href="https://staging.audit-it.co.za/htmltemplate/css/custom.css" rel="stylesheet"/> -->
	<?php
	if (in_array('datatables', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/datatables/css/jquery.dataTables.min.css" rel="stylesheet">';
	}
	if (in_array('datatablesresponsive', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/datatables/css/responsive.dataTables.min.css" rel="stylesheet">';
	}
	if (in_array('sweetalert', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/sweetalert2/sweetalert2.min.css" rel="stylesheet">';
	}
	if (in_array('select2', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/select2/select2.min.css" rel="stylesheet">';
	}
	if (in_array('datepicker', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/bootstrap-datepicker5/bootstrap-datepicker.min.css" rel="stylesheet">';
	}
	if (in_array('csschart', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/css-chart/css-chart.css" rel="stylesheet">';
	}
	if (in_array('lightbox', $plugins)) {
		echo '<link href="' . base_url() . 'assets/plugins/responsive-mini-lightbox/css/main.css" rel="stylesheet">';
		echo '<link href="' . base_url() . 'assets/plugins/responsive-mini-lightbox/css/lightbox.min.css" rel="stylesheet">';
	}
	if (($page != 'login' || $page != 'register') || (($type == '3') || ($type == '4') || ($type == '5') || ($type == '6')) || (in_array('lightbox', $plugins))) {
		//echo '<link href="'.base_url().'assets/plugins/responsive-mini-lightbox/css/main.css" rel="stylesheet">';
		echo '<link href="' . base_url() . 'assets/plugins/responsive-mini-lightbox/css/lightbox.min.css" rel="stylesheet">';
	}


	// if((($type=='3') || ($type=='4') || ($type=='5') ||($type=='6') ) || (in_array('photoswipe', $plugins))){
	echo '<link href="' . base_url() . 'assets/plugins/photoswipe/photoswipe.css" rel="stylesheet">';

	//}

	if($page == 'learninghub'){
		echo '<link href="' . base_url() . 'assets/learning_hub/learning-hub.css?v=1.2" rel="stylesheet">';
	}
	?>
</head>

<body>
	<div class="container-fluid">
		<nav class="hearder-main">
			<div class="empty-side">
				<button class="menu-toggle">
					<svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
						<g clip-path="url(#clip0_5806_12469)">
							<path d="M0.25 1.16667C0.25 0.521354 0.760714 0 1.39286 0H15.1071C15.7393 0 16.25 0.521354 16.25 1.16667C16.25 1.81198 15.7393 2.33333 15.1071 2.33333H1.39286C0.760714 2.33333 0.25 1.81198 0.25 1.16667ZM0.25 7C0.25 6.35469 0.760714 5.83333 1.39286 5.83333H15.1071C15.7393 5.83333 16.25 6.35469 16.25 7C16.25 7.64531 15.7393 8.16667 15.1071 8.16667H1.39286C0.760714 8.16667 0.25 7.64531 0.25 7ZM16.25 12.8333C16.25 13.4786 15.7393 14 15.1071 14H1.39286C0.760714 14 0.25 13.4786 0.25 12.8333C0.25 12.188 0.760714 11.6667 1.39286 11.6667H15.1071C15.7393 11.6667 16.25 12.188 16.25 12.8333Z" fill="#806A50" />
						</g>
						<defs>
							<clipPath id="clip0_5806_12469">
								<rect width="16.5" height="14" fill="white" />
							</clipPath>
						</defs>
					</svg>

				</button>
			</div>
			<div class="header-content">
				<h1 class="header-title"><?php echo !empty($headertitle) ? $headertitle : 'Plumber Portal'; ?></h1>
				<div class="dropdown">
					<button class="notification btn p-0 position-relative" id="messageDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">

						<svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_5616_7872)">
								<mask id="path-1-inside-1_5616_7872" fill="white">
									<path d="M17.4297 6.00106C17.4297 4.40948 16.7974 2.88309 15.672 1.75767C14.5466 0.632253 13.0202 0 11.4286 0C9.83702 0 8.31062 0.632253 7.1852 1.75767C6.05979 2.88309 5.42753 4.40948 5.42753 6.00106C5.42753 13.0023 2.427 15.0027 2.427 15.0027H20.4302C20.4302 15.0027 17.4297 13.0023 17.4297 6.00106Z" />
									<path d="M15.9308 17.2294C15.5944 17.4247 14.5455 18.6986 13.1602 19.3912C12.1754 20 11.779 20 11.4286 20C11.0782 20 10.4636 19.8915 9.69702 19.3912C8.27121 18.4608 7.1023 17.6506 6.92646 17.2294" />
								</mask>
								<path d="M17.4297 6.00106C17.4297 4.40948 16.7974 2.88309 15.672 1.75767C14.5466 0.632253 13.0202 0 11.4286 0C9.83702 0 8.31062 0.632253 7.1852 1.75767C6.05979 2.88309 5.42753 4.40948 5.42753 6.00106C5.42753 13.0023 2.427 15.0027 2.427 15.0027H20.4302C20.4302 15.0027 17.4297 13.0023 17.4297 6.00106Z" fill="#9CA3AF" />
								<path d="M15.9308 17.2294C15.5944 17.4247 14.5455 18.6986 13.1602 19.3912C12.1754 20 11.779 20 11.4286 20C11.0782 20 10.4636 19.8915 9.69702 19.3912C8.27121 18.4608 7.1023 17.6506 6.92646 17.2294" fill="#9CA3AF" />
							</g>
							<defs>
								<clipPath id="clip0_5616_7872">
									<rect width="22.8571" height="20" fill="white" />
								</clipPath>
							</defs>
						</svg>

					</button>
					<div class="dropdown-menu dropdown-menu-end shadow p-2" style="width:350px; max-height:400px; overflow-y:auto;" id="messageDropdown">
						<div id="messageList">
							<p class="text-center">Loading...</p>
						</div>
					</div>
				</div>
			</div>
		</nav>
		<div class="audit-it <?php echo ($page == 'register' || $page == 'login') ? 'guest-wrapper' : 'main-wrapper'; ?>">
			<?php echo (isset($sidebar) ? $sidebar : ''); ?>
			<div class="content">
				<?php echo (isset($content) ? $content : ''); ?>
			</div>
		</div>
	</div>
	<!-- Footer Scripts-->

	<script src="<?php echo base_url() . 'assets/plugins/popper/popper.min.js'; ?>"></script>
	<!--<script src="<?php echo base_url() . 'assets/plugins/bootstrap/dist/js/bootstrap.min.js'; ?>"></script> -->
	<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/js/bootstrap.min.js" ></script> -->
	<script src="<?php echo base_url() . 'assets/plugins/bootstrap/dist/js/bootstrap.bundle.min.js'; ?>"></script>
	<script src="<?php echo base_url() . 'assets/js/perfect-scrollbar.jquery.min.js'; ?>"></script>
	<script src="<?php echo base_url() . 'assets/js/waves.js'; ?>"></script>
	<script src="<?php echo base_url() . 'assets/js/sidebarmenu.js'; ?>"></script>
	<script src="<?php echo base_url() . 'assets/plugins/sticky-kit-master/dist/sticky-kit.min.js'; ?>"></script>
	<script src="<?php echo base_url() . 'assets/plugins/sparkline/jquery.sparkline.min.js'; ?>"></script>

	<?php
	if (in_array('rating', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/rating/rating.js"></script>';
	}
	if (in_array('datatables', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/datatables/js/jquery.dataTables.min.js"></script>';
	}
	if (in_array('datatablesresponsive', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/datatables/js/dataTables.responsive.min.js"></script>';
	}
	if (in_array('sweetalert', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/sweetalert2/sweetalert2.min.js"></script>';
	}
	if (in_array('select2', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/select2/select2.min.js"></script>';
	}
	if (in_array('validation', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/jquery-validation/jquery.validate.min.js"></script>';
	}
	if (in_array('datepicker', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/bootstrap-datepicker5/bootstrap-datepicker.min.js"></script>';
	}
	if (in_array('inputmask', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/inputmask/jquery.inputmask.bundle.min.js"></script>';
	}
	if (in_array('tinymce', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/tinymce/js/tinymce.min.js"></script>';
	}
	if (in_array('echarts', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/echarts/echarts-all.js"></script>';
	}
	if (in_array('knob', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/knob/jquery.knob.js"></script>';
	}
	if (in_array('zingchart', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/zingchart/zingchart.min.js"></script>';
	}
	if ($page != 'login' || in_array('lightbox', $plugins)) {
		echo '<script src="' . base_url() . 'assets/plugins/responsive-mini-lightbox/js/lightbox.min.js?version=1.1"></script>';
	}
	?>
	<!-- <script src="<?php //echo base_url().'assets/js/custom.min.js'; 
						?>"></script> -->
	<script src="<?php echo base_url() . 'assets/js/custom.js?version=10.48'; ?>"></script>
	<!--  12/04/2023  -->
	<?php if ($page != 'login' || in_array('lightbox', $plugins)) { ?>
		<script type="text/javascript">
			const lb = lightbox();
			$('.lb-initialized').find('img').attr('width', '100');
		</script>
		<script type="text/javascript">
			$('.lightbox-img').on('click', function() {
				var notication = false;

				var actual_width = $(this).prop('naturalWidth');
				var actual_height = $(this).prop('naturalHeight');
				var maxWidth = $(this).css("max-width");
				maxWidth = maxWidth.replace('px', '');
				var maxWidth_new = parseInt(maxWidth) + parseInt(50);

				var widthlimit = parseInt($(this).attr("data-maxwidth")) + parseInt(200);

				var heigthlimit = parseInt($(this).attr("data-maxheight")) + parseInt(200);

				var maxHeight = $(this).css("max-height");
				maxHeight = maxHeight.replace('px', '');
				var maxHeight_new = parseInt(maxHeight) + parseInt(50);


				widthlimit = !isNaN(widthlimit) ? widthlimit : maxWidth;
				heigthlimit = !isNaN(heigthlimit) ? heigthlimit : maxHeight;

				if ((maxWidth_new <= widthlimit) && (maxHeight_new <= heigthlimit)) {
					if (actual_height <= parseInt($(this).attr("data-maxheight")))
						alert('Image is too small.');
					else if ((parseInt(actual_height) + parseInt(50)) <= maxHeight_new)
						notication = true;
					else {
						$(this).css("max-width", maxWidth_new);
						$(this).css("max-height", maxHeight_new);
					}
				} else
					notication = true;

				if (notication == true)
					alert('Maximum zoom-in level reached.');

			});
		</script>
	<?php } ?>
	<!-- 04-04-2023 -->
	<!-- new interface 2026-->
	<script>
		$(document).ready(function() {

			$('#messageDropdownBtn').on('shown.bs.dropdown', function() {

				$.ajax({
					url: "<?= base_url() . 'plumber/dashboard/Index/getmessages' ?>",
					type: "POST",
					dataType: "json",
					success: function(res) {
						$('#messageList').html(res.html);
					},
					error: function() {
						$('#messageList').html('<p class="text-danger text-center">Failed to load</p>');
					}
				});

			});

		});
	</script>

	<script>
		$(document).ready(function() {
			$('.menu-toggle').on('click', function() {
				$('.sidebar').toggleClass('show');
			});
		});
	</script>

	<!-- 25-04-2026 -->
	<?php if ($page != 'login' || in_array('photoswipe', $plugins)) { ?>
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
					showHideAnimationType: 'none',
					zoomAnimationDuration: 0,
					padding: {
						top: 40,
						bottom: 40,
						left: 100,
						right: 100
					}
				});

				/* Register metadata UI */
				lightbox.on('uiRegister', function() {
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

					img.onload = function() {

						EXIF.getData(img, function() {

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
							let date = dateRaw ?
								dateRaw.replace(/^(\d{4}):(\d{2}):(\d{2})/, '$1-$2-$3') :
								'N/A';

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

					img.onload = function() {
						anchor.setAttribute('data-pswp-width', this.naturalWidth);
						anchor.setAttribute('data-pswp-height', this.naturalHeight);
					};
				});
			}
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function() {
				if (typeof initLightbox === "function" && document.querySelector('.pswp-link')) {
					initLightbox();
				}
			});
		</script>

	<?php } ?>

	<?php if($page =="learninghub"){ ?>
		<!-- Learning Hub Scripts -->
		<script src="<?php echo base_url('assets/learning_hub/learning-hub-media.js?v=1.1'); ?>"></script>

		<script src="<?php echo base_url('assets/learning_hub/artisan-course.js'); ?>"></script>

		<script src="<?php echo base_url('assets/learning_hub/learning-hub.js?v=1.5'); ?>"></script>

		<script src="<?php echo base_url('assets/learning_hub/learning-hub-mount.js?v=1.2'); ?>"></script>
	<?php } ?>
</body>

</html>