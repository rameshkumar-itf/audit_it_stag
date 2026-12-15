<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">

    <div class="row w-100 justify-content-center">

        <div class="col-12 col-sm-10 col-md-7 col-lg-6 col-xl-5">

			<div class="w-100 form-box audit-login mt-0">	

				<div class="card" id="loginEmailBlock">
					<div class="card-header">
						<a href="<?php echo base_url('login/plumbers'); ?>" id="resetPageBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c"/></svg>
						</a>
					</div>
					<div class="card-body">
						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/password-lock.png'; ?>" alt="logo" class="login-logo" />
						</div>
						<div class="mb-3">
							<h6>Create a new password for</h6>
							<p><?php echo htmlspecialchars($email); ?></p>
							<?php if (!empty($errorMessage)) { ?>
								<div class="alert alert-danger" id="serverError"><?php echo $errorMessage; ?></div>
							<?php } ?>
						</div>	
						
						<p id="clientError" class="text-danger" style="display:none;"></p>


						<form method="post" action="<?php echo base_url('reset_password/' . $token); ?>" id="resetPasswordForm">

							<div class="form-group fieldset-input mb-4">
								<label for="newpassword" class="form-label fw-bold">Password</label>
								<input type="password" name="newpassword" id="newpassword" class="form-control" placeholder="Enter your Password" required>
								<span class="input-group-text toggle-password h-100" data-target="#newpassword"><i class="fa fa-eye pw-hide"></i></span>							
							</div>
							
							<div class="form-group fieldset-input mb-4">
								<label for="confirmnewpassword" class="form-label fw-bold">Confirm Password</label>
								<input type="password" name="confirmnewpassword" id="confirmnewpassword" class="form-control" placeholder="Repeat your Password" required>
								<span class="input-group-text toggle-password h-100" data-target="#confirmnewpassword"><i class="fa fa-eye pw-hide"></i></span>							
							</div>


							<button	type="submit" class="btn btn-login mb-3"  id="updatePasswordSubmitBtn">Update Password</button>

						</form>

					</div>
									
				</div>

				<!-- <div class="d-flex align-items-center mb-3">
					<a href="<?php //echo base_url('login/plumbers'); ?>" id="resetPageBack" class="text-decoration-none text-dark fs-4">
						<i class="fa fa-arrow-left"></i>
					</a>
				</div> -->
<!-- 
				<div class="text-center mb-3">
					<div style="display:inline-flex; align-items:center; justify-content:center; width:80px; height:80px; border-radius:50%; background-color:#eef2f7;">
						<svg width="36" height="42" viewBox="0 0 36 42" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M31.5 15.75H29.25V11.25C29.25 5.03625 24.2138 0 18 0C11.7862 0 6.75 5.03625 6.75 11.25V15.75H4.5C2.016 15.75 0 17.766 0 20.25V37.5C0 39.984 2.016 42 4.5 42H31.5C33.984 42 36 39.984 36 37.5V20.25C36 17.766 33.984 15.75 31.5 15.75ZM11.25 11.25C11.25 7.521 14.271 4.5 18 4.5C21.729 4.5 24.75 7.521 24.75 11.25V15.75H11.25V11.25ZM18 32.625C16.137 32.625 14.625 31.113 14.625 29.25C14.625 27.387 16.137 25.875 18 25.875C19.863 25.875 21.375 27.387 21.375 29.25C21.375 31.113 19.863 32.625 18 32.625Z" fill="#2c3e50" />
						</svg>
					</div>
				</div> -->

				<!-- <h3 class="text-center fw-bold mb-1">Create a new password for</h3>
				<p class="text-center text-muted mb-4"><?php echo htmlspecialchars($email); ?></p> -->

				<?php //if (!empty($errorMessage)) { ?>
					<!-- <div class="alert alert-danger" id="serverError"><?php echo $errorMessage; ?></div> -->
				<?php //} ?>

				<!-- <div id="clientError" class="alert alert-danger" style="display:none;"></div> -->

				<!-- <form method="post" action="<?php echo base_url('reset_password/' . $token); ?>" id="resetPasswordForm">

					<div class="form-group mb-3">
						<label for="newpassword" class="form-label fw-bold">Password</label>
						<div class="input-group">
							<input type="password" name="newpassword" id="newpassword" class="form-control" placeholder="Enter your Password" required>
							<span class="input-group-text toggle-password" data-target="#newpassword" style="cursor:pointer;">
								<i class="fa fa-eye"></i>
							</span>
						</div>
					</div>

					<div class="form-group mb-4">
						<label for="confirmnewpassword" class="form-label fw-bold">Confirm Password</label>
						<div class="input-group">
							<input
								type="password"
								name="confirmnewpassword"
								id="confirmnewpassword"
								class="form-control"
								placeholder="Repeat your Password"
								required>
							<span class="input-group-text toggle-password" data-target="#confirmnewpassword" style="cursor:pointer;">
								<i class="fa fa-eye"></i>
							</span>
						</div>
					</div>

					<button type="submit" class="btn btn-primary w-100 py-2 fs-6 fw-bold" id="updatePasswordSubmitBtn" style="background-color:#7f664a; border-color:#7f664a;">
						Update Password
					</button>

				</form> -->

			</div>
		</div>
	</div>
</div>

<!-- <script>
	$(document).ready(function() {

		// Toggle password visibility
		$(document).on('click', '.toggle-password', function() {
			var targetSelector = $(this).data('target');
			var $input = $(targetSelector);
			var $icon = $(this).find('i');

			if ($input.attr('type') === 'password') {
				$input.attr('type', 'text');
				$icon.removeClass('fa-eye').addClass('fa-eye-slash');
			} else {
				$input.attr('type', 'password');
				$icon.removeClass('fa-eye-slash').addClass('fa-eye');
			}
		});

		// Client-side validation
		$('#resetPasswordForm').on('submit', function(e) {
			var newPassword = $('#newpassword').val();
			var confirmPassword = $('#confirmnewpassword').val();
			var error = '';

			$('#clientError').hide().text('');
			if ($('#serverError').length) {
				$('#serverError').hide();
			}

			// min 8 characters
			if (newPassword.length < 8) {
				error = 'Password must be at least 8 characters long.';
			}
			// min 1 uppercase letter
			else if (!/[A-Z]/.test(newPassword)) {
				error = 'Password must contain at least 1 uppercase letter.';
			}
			// min 1 lowercase letter
			else if (!/[a-z]/.test(newPassword)) {
				error = 'Password must contain at least 1 lowercase letter.';
			}
			// min 1 numeric character
			else if (!/[0-9]/.test(newPassword)) {
				error = 'Password must contain at least 1 numeric character.';
			}
			// password and confirmed password matched
			else if (newPassword !== confirmPassword) {
				error = 'Password and confirmed password do not match.';
			}

			if (error !== '') {
				e.preventDefault();
				$('#clientError').text(error).show();
				return false;
			}

			$('#updatePasswordSubmitBtn').prop('disabled', true).text('Updating...');
			return true;
		});

	});
</script> -->

<script>
	$(document).ready(function() {

		// Toggle password visibility
		$(document).on('click', '.toggle-password', function() {
			var targetSelector = $(this).data('target');
			var $input = $(targetSelector);
			var $icon = $(this).find('i');

			if ($input.attr('type') === 'password') {
				$input.attr('type', 'text');
				$icon.removeClass('fa-eye').addClass('fa-eye-slash');
			} else {
				$input.attr('type', 'password');
				$icon.removeClass('fa-eye-slash').addClass('fa-eye');
			}
		});

		function validatePassword() {
			var newPassword = $('#newpassword').val();
			var confirmPassword = $('#confirmnewpassword').val();
			var error = '';

			// Don't show error if password field is empty
			if (newPassword.length > 0 && newPassword.length < 8) {
				error = 'Password must be at least 8 characters long.';
			} else if (newPassword.length > 0 && !/[A-Z]/.test(newPassword)) {
				error = 'Password must contain at least 1 uppercase letter.';
			} else if (newPassword.length > 0 && !/[a-z]/.test(newPassword)) {
				error = 'Password must contain at least 1 lowercase letter.';
			} else if (newPassword.length > 0 && !/[0-9]/.test(newPassword)) {
				error = 'Password must contain at least 1 numeric character.';
			} else if (confirmPassword.length > 0 && newPassword !== confirmPassword) {
				error = 'Password and confirmed password do not match.';
			}

			if (error !== '') {
				$('#clientError').text(error).show();
				return false;
			}

			$('#clientError').hide().text('');
			return true;
		}

		// Validate while typing
		$('#newpassword, #confirmnewpassword').on('input', function() {
			// Hide server error once user starts correcting the password
			if ($('#serverError').length) {
				$('#serverError').hide();
			}

			validatePassword();
		});

		// Final validation when submitting
		$('#resetPasswordForm').on('submit', function(e) {

			if (!validatePassword()) {
				e.preventDefault();
				return false;
			}

			$('#updatePasswordSubmitBtn')
				.prop('disabled', true)
				.text('Updating...');

			return true;
		});

	});
</script>