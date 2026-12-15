<?php if($this->session->has_userdata('success')){ ?>
	<div class="alert alert-success alert-rounded d-flex justify-content-between"> 
		<?php echo $this->session->userdata('success'); ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i"></button>
	</div>
<?php }elseif($this->session->has_userdata('error')){ ?>
	<div class="alert alert-danger alert-rounded d-flex justify-content-between"> 
		<?php echo $this->session->userdata('error'); ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="mxui0i"></button>
	</div>
<?php } ?>
