<?php
$segment1 = $this->uri->segment(1);
$segment2 = $this->uri->segment(2);


$isPlumber = (
	$segment1 === 'plumber' ||
	($segment1 === 'login' && $segment2 === 'plumber')
);

$dismissAttribute = $isPlumber ? 'data-bs-dismiss="alert"' : 'data-dismiss="alert"';
?>




<?php if ($this->session->has_userdata('success')) { ?>

	<div class="alert alert-success alert-rounded my-2">

		<?php echo $this->session->userdata('success'); ?>

		<button type="button" class="close" <?php echo $dismissAttribute; ?> aria-label="Close"> <span aria-hidden="true">×</span> </button>
	</div>

<?php } elseif ($this->session->has_userdata('error')) { ?>

	<div class="alert alert-danger alert-rounded my-2">

		<?php echo $this->session->userdata('error'); ?>

		<button type="button" class="close" <?php echo $dismissAttribute; ?> aria-label="Close"> <span aria-hidden="true">×</span> </button>

	</div>

<?php } ?>

<script>
	setTimeout(function() {
		$('.alert').alert('close');
	}, 8000);
</script>