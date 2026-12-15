<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">		
		<meta name="description" content="">
		<meta name="author" content="">
		<link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url().'assets/images/logo.png'; ?>">
		<title>Audit IT</title>

		<link rel="alternate" href="android-app://com.app.plumber/https/masterportal.co.za" />
		<link rel="alternate" href="android-app://com.app.plumber/https/audit-it.co.za" />
		<link rel="alternate" href="android-app://com.app.plumber/https/staging.audit-it.co.za" />
		<link rel="alternate" href="android-app://com.itflex.app.plumber/https/staging.audit-it.co.za" />

		<link href="<?php echo base_url().'assets/css/style.min.css'; ?>" rel="stylesheet">
		<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
			<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
		<link href="<?php echo base_url().'assets/css/custom.css?version=6.6'; ?>" rel="stylesheet">		
	</head>

	<body class="skin-default card-no-border">
		<section id="wrapper">
			<div class="col-sm-12 authenticationlogo">
				<img src="<?php echo base_url().'assets/images/authenticationlogo.png'; ?>" width="100">
			</div>
			<div class="row add_space">
				<div class="col-sm-6 offset-sm-3">
					<div class="card card-body">
						<h4 class="card-title"><?php echo (isset($status) && ($status!='')) ? $status : 'Your payment action has failed.';?></h4>
						<a href="https://staging.masterportal.co.za/purchasecocreturn?refer=applink" class="btn btn-success mt-2 col-sm-2" style="color: #FFF;    margin: auto;">Return to App</a>
					</div>
				</div>
			</div>
		</section>
	</body>
</html>


