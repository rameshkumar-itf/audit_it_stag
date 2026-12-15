<?php 
//echo "<pre>";print_r($result);die;
$email 					= isset($result['email']) ? $result['email'] : '';
$password 				= isset($result['password_raw']) ? $result['password_raw'] : '';
$id 				    = isset($result['id']) ? $result['id'] : '';
?>

<html>

<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">PIRB LMS Registration</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'plumber/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">PIRB LMS Registration</li>
			</ol>
		</div>
	</div>
</div>

<form class="pirblms" method="post">
<input type="hidden" name="email" value="<?php echo $email; ?>">
<input type="hidden" name="password" value="<?php echo $password; ?>">
<input type="hidden" name="user_id" value="<?php echo $id; ?>">
<button type="submit" id="pirblmssubmit" class="btn btn-primary">ENTER INTO PIRB LMS</button>
</form>
</html>


<script type="text/javascript">
$/*('#pirblmssubmit').click(function(){
	alert('hi');
	//if($('.pirblms').valid() && $('.pirblms').valid()){
		$('.pirblms').submit();
		//$('#submitbtn').attr('value', 'submit').click();
		
	//}else{
		//$('.error_class_1').parents('.collapse').addClass('show');
	//}
})*/
</script>

