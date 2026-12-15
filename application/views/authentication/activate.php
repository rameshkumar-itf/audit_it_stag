<?php
/**
 * Activate Account View
 * Used by plumbers to set their password after PIRB admin approval.
 * Loaded via authentication/login/activate($token)
 * Uses the same layout1 wrapper as the login page (unauthenticated layout).
 */
?>

<div class="row add_space">
	<div class="col-sm-12">
		<?php if(isset($error) && !empty($error)): ?>
			<div class="alert alert-danger"><?php echo $error; ?></div>
		<?php endif; ?>
	</div>

	<div class="col-sm-6 offset-3">
		<div class="card card-body">
			<h4 class="card-title">
				<i class="fa fa-user-check text-success"></i> Activate Your PIRB Account
			</h4>
			<h5 class="card-subtitle mb-3 text-muted">
				Welcome, <strong><?php echo isset($user['name']) ? $user['name'] . ' ' . $user['surname'] : ''; ?></strong>!<br>
				Your PIRB application has been <strong class="text-success">approved</strong>.<br>
				Please set a password to activate your account.
			</h5>

			<hr>

			<form method="post" action="<?php echo base_url('activate/' . $token); ?>" class="form-horizontal mt-3" id="activateForm">
				<div class="form-group">
					<label for="act_email">Email Address (Login Username)</label>
					<input class="form-control bg-light" type="text" id="act_email" value="<?php echo isset($user['email']) ? $user['email'] : ''; ?>" readonly>
					<small class="text-muted">This is your PIRB login email address. It cannot be changed here.</small>
				</div>

				<div class="form-group">
					<label for="password">New Password *</label>
					<input class="form-control" name="password" id="password" type="password" placeholder="Minimum 6 characters" required minlength="6">
				</div>

				<div class="form-group">
					<label for="confirm_password">Confirm Password *</label>
					<input class="form-control" name="confirm_password" id="confirm_password" type="password" placeholder="Re-enter your password" required minlength="6">
					<div id="pass_match_msg" class="small mt-1"></div>
				</div>

				<div class="alert alert-info small mt-3">
					<strong>Next step after activation:</strong><br>
					After setting your password you will be logged in and redirected to complete your Employment &amp; Company details.
				</div>

				<button type="submit" class="btn btn-success btn-block font-weight-bold" id="activateBtn">
					<i class="fa fa-check"></i> Activate Account &amp; Set Password
				</button>
			</form>

			<div class="text-center mt-3">
				<a href="<?php echo base_url('login/plumber'); ?>" class="text-muted small">Already have an account? Login here</a>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	// Real-time password match validation
	$('#confirm_password').on('keyup', function() {
		var pass    = $('#password').val();
		var confirm = $(this).val();
		var $msg    = $('#pass_match_msg');

		if(confirm === '') {
			$msg.text('').removeClass('text-success text-danger');
		} else if(pass === confirm) {
			$msg.text('Passwords match.').removeClass('text-danger').addClass('text-success');
		} else {
			$msg.text('Passwords do not match.').removeClass('text-success').addClass('text-danger');
		}
	});

	// Prevent submission if passwords don't match
	$('#activateForm').on('submit', function(e) {
		var pass    = $('#password').val();
		var confirm = $('#confirm_password').val();
		if(pass !== confirm) {
			e.preventDefault();
			$('#pass_match_msg').text('Passwords do not match. Please re-enter.').addClass('text-danger');
			$('#confirm_password').focus();
		}
	});
</script>
