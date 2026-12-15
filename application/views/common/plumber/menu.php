<?php
	

	$checkpermission = isset($checkpermission) ? $checkpermission:'';
	$title	= ($checkpermission!='') ? '': 'title="You don\'t have a access to this action"';
?>



<div class="card-body">
	<div class="col-md-12 breadcrumb_tab">
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/action/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>Plumbers Profile</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/cpd/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>CPD</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/performance/'.$id): 'javascript:;'; ?>" class="stepbar"  <?php echo $title;?>>Professional Status</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/fieldPerformance/'.$id): 'javascript:;'; ?>" class="stepbar"  <?php echo $title;?>>Field Performance Status</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/professionalBonus/'.$id): 'javascript:;'; ?>" class="stepbar"  <?php echo $title;?>>Professional Bonus</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/coc/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>COC</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/audit/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>Audit</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/accounts/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>Accounts</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/documents/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>Documents/Letter</a>
		<a href="<?php echo ($checkpermission!='') ? (base_url().'admin/plumber/index/diary/'.$id): 'javascript:;'; ?>" class="stepbar" <?php echo $title;?>>Diary/Comments</a>
	</div>
</div>
		