<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Help</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'resellers/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Help</li>

			</ol>

		</div>

	</div>

</div>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

			

				<div class="row">

					<div class="col-md-12 plumberhelpsection">

						<h5>Resellers Help Section</h5>

						<?php foreach($results as $result){ ?>

							<p><a href="javascript:void(0);" data-id="<?php echo $result['id']; ?>" class="helpsection"><?php echo $result['title']; ?></a></p>

						<?php } ?>

					</div>

					

					<?php foreach($results as $result){ ?>

						<div class="col-md-12" id="helpsection<?php echo $result['id']; ?>">

							<h5><?php echo $result['title']; ?></h5>

							<?php

								if (!empty($result['file'])) {

									$videoFile = trim($result['file']);

									$videoPath = FCPATH . 'assets/uploads/help/' . $videoFile;  
									$videoUrl  = base_url('assets/uploads/help/' . $videoFile); 

									if (file_exists($videoPath)) {
								?>
										<div class="text-center">
											<video width="800" controls>
												<source src="<?php echo $videoUrl; ?>" type="video/mp4">
												Your browser does not support the video tag.
											</video>
										</div>
								<?php
									} else {
								?>
										<div class="text-center text-muted">
											<p>Video file not found.</p>
										</div>
								<?php
									}
								}
								?>

							<div><?php echo $result['description']; ?></div>

							
							<?php

							$images = $result['image'] ?? '';

							if (!empty($images)) {

								$images = explode(',', $images);

								foreach ($images as $image) {

									$image = trim($image);

									$filePath = FCPATH . 'assets/uploads/help/' . $image; 
									$fileUrl  = base_url('assets/uploads/help/' . $image);

									$profileImg = base_url('assets/images/profile.jpg');
									$pdfImg     = base_url('assets/images/pdf.png');

									if (!empty($image) && file_exists($filePath)) {

										$extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

										$photoidimg = in_array($extension, ['pdf', 'tiff']) ? $pdfImg : $fileUrl;

										$photoidurl = $fileUrl;

									} else {

										$photoidimg = $profileImg;
										$photoidurl = 'javascript:void(0);';
									}
							?>

									<div class="text-center mb-5">
										<a href="<?php echo $photoidurl; ?>" target="_blank">
											<img src="<?php echo $photoidimg; ?>" class="help_photo img-responsive" alt="Attachment">
										</a>
									</div>

							<?php
								}
							}
							?>



						</div>

					<?php } ?>

				</div>

				

			</div>

		</div>

	</div>

</div>



<script>

$('.helpsection').on('click', function(){  

	var el = $('#helpsection'+$(this).attr('data-id'));

	var elOffset = el.offset().top;

	var elHeight = el.height();

	var windowHeight = $(window).height();

	var offset;



	if (elHeight < windowHeight) {

		offset = elOffset - ((windowHeight / 2) - (elHeight / 2));

	}else {

		offset = elOffset - 300;

	}

	

	$('html, body').animate({scrollTop:offset}, 700);

});

</script>

