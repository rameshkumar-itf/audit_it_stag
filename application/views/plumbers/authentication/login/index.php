<?php

//$usertypename='plumbers';
$usertypenameold = 'plumber';

$loginPasswordEmail = $this->session->userdata('login_password_email');


if ($usertype == '3') {
	$card_title = "Login";
	$header_title = "Register with the PIRB";
	$header_title2 = "Register as a Plumber with the PIRB";
	$footer = "Register Plumber with the PIRB";
	$footer2 = "Register your company with the PIRB";
	$pointer_title = "About the Registration Process";
	$btn_name = "Register Now";
}

?>

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">

	<div class="row w-100 justify-content-center">

		<div class="col-12 col-sm-10 col-md-7 col-lg-6 col-xl-5 p-0">

			<div class="w-100 form-box audit-login mt-0">

				<?php echo $notification; ?>

				<!-- LOGIN EMAIL BLOCK -->

				<div class="card" id="loginEmailBlock">
					<div class="card-body">
						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/login-user.png'; ?>" alt="logo" class="login-logo" />
						</div>
						<div class="mb-3">
							<h6>Welcome Back</h6>
							<p>Sign in to access your account</p>
						</div>

						<form id="loginEmailForm" class="loginEmail">

							<div class="form-group fieldset-input mb-2">

								<label for="email1">Email</label>

								<input class="form-control" name="email" id="email1" type="email" value="<?php echo set_value('email'); ?>"
									placeholder="Enter your Email address">
							</div>

							<div id="emailError" class="text-danger" style="display:none;"></div>

							<button type="submit" class="btn btn-login mb-3 mt-2" id="emailContinueBtn">Continue</button>

						</form>

					</div>

					<div class="card-footer login-footer px-1">
						<P>Don’t have an account?</P>
						<a href="<?php echo base_url('plumber/register'); ?>" class="btn btn-submit" id="registerBtn">
							Register Here
						</a>
					</div>
				</div>


				<!-- ACCOUNT NOT FOUND BLOCK -->

				<div id="accountNotFoundBlock" class="card" style="display:none;">
					<div class="card-header py-0 pt-1">
						<a href="javascript:void(0);" aria-label="Go back" id="accountNotFoundBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c" />
							</svg>
						</a>
					</div>
					<div class="card-body pt-0">

						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/account-not-found.png'; ?>" alt="logo" class="login-logo" />
						</div>

						<div class="mb-3">
							<h6>We couldn’t find your account</h6>
							<p>Check your email address and try again</p>
						</div>

						<div class="form-group fieldset-input mb-2">

							<label for="accountNotFoundEmail">Email</label>
							<input class="form-control" id="accountNotFoundEmail" type="email" placeholder="Enter your Email address">

						</div>

						<div id="accountNotFoundError" class="text-danger" style="display:none;"></div>

						<button type="button" class="btn btn-login mb-3 mt-2 submit" id="accountNotFoundContinueBtn">Continue</button>

					</div>

					<div class="card-footer login-footer px-1">
						<p>Forgot your email?</p>
						<a href="javascript:;" id="recoverAccountLink" class="btn btn-submit">Recover my Account</a>
					</div>


				</div>


				<!-- LOGIN PASSWORD BLOCK -->

				<div id="loginPasswordBlock" class="card" style="display:none;">

					<div class="card-header py-0 pt-1">
						<a href="javascript:void(0);" aria-label="Go back" id="passwordBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c" />
							</svg>
						</a>
					</div>
					<div class="card-body pt-0">

						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/password-lock.png'; ?>" alt="logo" class="login-logo" />
						</div>

						<div class="mb-3">
							<h6>Welcome Back</h6>
							<p id="displayLoginEmail"></p>
						</div>

						<form method="post" action="<?php echo base_url('login/' . $usertypename); ?>" id="loginPasswordForm" class="login">

							<input type="hidden"
								name="email"
								id="loginEmailHidden"
								value="<?php echo htmlspecialchars($loginPasswordEmail ?? ''); ?>">

							<div class="form-group fieldset-input mb-2">

								<label for="password1">Password</label>

								<input class="form-control" name="password" id="password1" type="password" placeholder="Enter your password">
								<span class="input-group-text h-100"><i class="fa fa-eye pw-hide"></i></span>
							</div>


							<div id="passwordError" class="text-danger" style="display:none;"></div>

							<div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($this->config->item('turnstile_sitekey')) ?>"></div>

							<button type="submit" name="submit" value="login" class="btn btn-login mb-3 mt-2" id="passwordLoginBtn"> Login</button>

						</form>

					</div>

					<div class="card-footer login-footer px-1">
						<p>Forgot your password?</p>
						<a href="javascript:;" id="forgotPasswordLink" class="btn btn-submit">Reset my Password</a>
					</div>


					<!-- <form method="post" action="<?php echo base_url('login/' . $usertypename); ?>" id="loginPasswordForm" class="login">

							<input type="hidden" name="email" id="loginEmailHidden">

							<div class="form-group">

								<label for="password1">Password</label>

								<div class="input-group">

									<input class="form-control" name="password" id="password1" type="password" placeholder="Password">

									<div class="input-group-append">
										<span class="input-group-text h-100">
											<i class="fa fa-eye pw-hide"></i>
										</span>
									</div>
								</div>
							</div>


							<div id="passwordError" class="text-danger" style="display:none;"></div>

							<div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($this->config->item('turnstile_sitekey')) ?>"></div>


							<button type="submit" name="submit" value="login" class="btn submit" id="passwordLoginBtn"> Login</button>

						</form> -->
				</div>


				<!-- RESET PASSWORD BLOCK -->

				<div id="resetPasswordBlock" class="card" style="display:none;">

					<div class="card-header py-0 pt-1">
						<a href="javascript:void(0);" aria-label="Go back" id="resetPasswordBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c" />
							</svg>
						</a>
					</div>

					<div class="card-body pt-0">

						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/mail.png'; ?>" alt="logo" class="login-logo" />
						</div>

						<div class="mb-3">
							<p>We’ve sent a password reset link to</p>
							<h6 id="resetPasswordEmailDisplay"></h6>
						</div>
						<div id="resetPasswordFeedback" class="alert" style="display:none;"></div>

					</div>

					<div class="card-footer login-footer px-1">
						<p>Didn’t receive it?</p>
						<a href="javascript:;" id="resendResetLinkBtn" class="btn btn-submit">Resend It</a>
					</div>

				</div>


				<!-- RECOVER ACCOUNT BLOCK  -->
				<div id="recoverAccountBlock" class="card" style="display:none;">

					<div class="card-header py-0 pt-1">
						<a href="javascript:void(0);" aria-label="Go back" id="recoverAccountBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c" />
							</svg>
						</a>
					</div>

					<div class="card-body pt-0">

						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/recover-account.png'; ?>" alt="logo" class="login-logo" />
						</div>

						<div class="mb-3">
							<h6>Account Recovery</h6>
							<p>Enter your PIRB Registration Number.</p>
						</div>


						<div class="form-group fieldset-input mb-2">

							<label for="recoverRegNo">PIRB RegNo</label>

							<input class="form-control" name="regno" id="recoverRegNo" type="text" placeholder="Enter your PIRB Registration Number">

						</div>

						<div id="recoverRegNoError" class="text-danger" style="display:none;"></div>

						<button type="button" class="btn btn-login mb-3 mt-2" id="recoverAccountBtn">Recover Account</button>

					</div>

					<div class="card-footer login-footer px-1">
						<p>Don't have your RegNo?</p>
						<a href="mailto:pirb@pirb.co.za" class="btn btn-submit">Contact the PIRB</a>
					</div>

				</div>



				<!-- <div id="recoverAccountBlock" style="display:none;">

						<div class="form-group">

							<label for="recoverRegNo">
								PIRB RegNo
							</label>

							<input
								class="form-control"
								name="regno"
								id="recoverRegNo"
								type="text"
								placeholder="Enter your PIRB Registration Number">

						</div>


						<div
							id="recoverRegNoError"
							class="text-danger"
							style="display:none;"></div>


						<button
							type="button"
							class="btn submit"
							id="recoverAccountBtn">
							Recover Account
						</button>


						<div>

							<span>
								Don't have your RegNo?
							</span>

							<a href="mailto:pirb@pirb.co.za">
								Contact the PIRB
							</a>

						</div>

					</div> -->


				<!-- ACCOUNT RECOVERY FAILED BLOCK -->

				<div id="accountRecoveryFailedBlock" class="card" style="display:none;">

					<div class="card-header py-0 pt-1">
						<a href="javascript:void(0);" aria-label="Go back" id="recoverAccountBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c" />
							</svg>
						</a>
					</div>

					<div class="card-body pt-0">

						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/account-not-found.png'; ?>" alt="logo" class="login-logo" />
						</div>

						<div class="mb-3">
							<h6>We couldn’t find your account</h6>
							<p>Check your RegNo and try again</p>
						</div>


						<div class="form-group fieldset-input mb-2">

							<label for="recoveryFailedRegNo">PIRB RegNo</label>
							<input class="form-control" id="recoveryFailedRegNo" type="text" placeholder="Enter your PIRB Registration Number">

						</div>

						<div id="recoveryFailedError" class="text-danger" style="display:none;"></div>

						<button type="button" class="btn btn-login mb-3 mt-2" id="recoveryFailedBtn"> Recover Account</button>

					</div>

					<div class="card-footer login-footer px-1">
						<p>Cant recall your RegNo?</p>
						<a href="mailto:pirb@pirb.co.za" class="btn btn-submit">Contact the PIRB</a>
					</div>

				</div>

				<!-- <div
						id="accountRecoveryFailedBlock"
						style="display:none;">

						<h4>
							We couldn’t find your account
						</h4>

						<p>
							Check your RegNo and try again
						</p>


						<div class="form-group">

							<label for="recoveryFailedRegNo">PIRB RegNo</label>

							<input class="form-control"	id="recoveryFailedRegNo" type="text" placeholder="Enter your PIRB Registration Number">

						</div>


						<div id="recoveryFailedError" class="text-danger" style="display:none;"></div>


						<button
							type="button"
							class="btn submit"
							id="recoveryFailedBtn">
							Recover Account
						</button>


						<div>

							<span>
								Don't have your RegNo?
							</span>

							<a href="mailto:pirb@pirb.co.za">
								Contact the PIRB
							</a>

						</div>

					</div> -->


				<!-- ACCOUNT FOUND BLOCK -->
				<div id="accountFoundBlock" class="card" style="display:none;">

					<div class="card-header py-0 pt-1">
						<a href="javascript:void(0);" aria-label="Go back" id="recoverAccountBack">
							<svg width="23" height="25" viewBox="0 0 23 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.512.773.717 10.367C.26 10.93 0 11.703 0 12.5s.26 1.57.717 2.133l7.795 9.594c.407.5.952.773 1.524.773 1.187 0 2.152-1.187 2.152-2.648V17.5h8.125c1.123 0 2.031-1.117 2.031-2.5v-5c0-1.383-.908-2.5-2.031-2.5h-8.125V2.648c0-1.46-.965-2.648-2.152-2.648-.572 0-1.117.281-1.524.773" fill="#233a5c" />
							</svg>
						</a>
					</div>

					<div class="card-body pt-0">

						<div class="logo-section text-center">
							<img src="<?php echo base_url() . 'assets/images/login-user.png'; ?>" alt="logo" class="login-logo" />
						</div>

						<div class="mb-3">
							<h6>We found your account</h6>
							<p>The email address linked to your account is:</p>
							<h6 id="recoveredPartialEmail"></h6>
						</div>
						<button type="button" class="btn btn-login mb-3 mt-2" id="returnToLoginBtn">Return to Login</button>

					</div>

					<div class="card-footer login-footer px-1">
						<p>Not your email address?</p>
						<a href="mailto:pirb@pirb.co.za" class="btn btn-submit">Contact the PIRB</a>
					</div>

				</div>

				<!-- <div id="accountFoundBlock" style="display:none;">

						<h4>
							We found your account
						</h4>

						<p>
							The email address linked with your account is:
						</p>


						<div class="form-group">

							<label>
								Email Address
							</label>

							<p id="recoveredPartialEmail"></p>

						</div>


						<button
							type="button"
							class="btn submit"
							id="returnToLoginBtn">
							Return to Login
						</button>


						<div>

							<span>
								Not your email address?
							</span>


							<a href="mailto:pirb@pirb.co.za">
								Contact the PIRB
							</a>

						</div>

					</div> -->
			</div>
			<!-- PWA: Download the app -->
			<div  style = "position:absolute; top:50px; right:20px;"class="pwa-install-wrap text-center">
				<button type="button" id="pwaInstallBtn" class="btn btn-submit pwa-install-btn">
					<i class="fa-solid fa-mobile-screen-button me-1"></i> Download the app
				</button>
			</div>
			<!-- /PWA -->
		</div>
	</div>

</div>
</div>


<!-- =========================================================
     REGISTER POPUP
========================================================= -->

<div
	id="register_popup"
	class="modal fade"
	role="dialog">

	<div class="modal-dialog modal-lg">

		<div class="modal-content register_modal">

			<div class="modal-body">

				<button
					type="button"
					class="btn btn-default close_reg"
					data-bs-dismiss="modal"
					data-toggle="tooltip"
					title="close">
					&times;
				</button>

				<div class="card card-body">

					<h4 class="card-title">
						Register with the PIRB
					</h4>

					<h5 class="card-subtitle">
						Register as a Plumber with the PIRB
					</h5>

					<a href="http://pirb.co.za/registrations/">
						About the Registration Process
					</a>


					<form
						method="post"
						action="<?php echo base_url() . 'login/' . $usertypename; ?>"
						class="form-horizontal mt-4 register">

						<div class="form-group">

							<label for="email2">
								Email Address
							</label>

							<input
								class="form-control"
								name="email"
								id="email2"
								type="text"
								placeholder="Email Address">

						</div>


						<div class="form-group">

							<label for="verifyemail2">
								Verify Email Address
							</label>

							<input
								class="form-control"
								name="verifyemail"
								id="verifyemail2"
								type="text"
								placeholder="Verify Email Address">

						</div>


						<div class="form-group">

							<label for="mobile_phone">
								Mobile Number
							</label>

							<input
								class="form-control"
								name="mobile_phone"
								id="mobile_phone"
								type="text"
								placeholder="Mobile Number">

						</div>


						<div class="row">

							<div class="col-sm-6">

								<div class="form-group mb_0">

									<label for="password2">
										Password
									</label>

									<input
										class="form-control"
										name="password"
										id="password2"
										type="password"
										placeholder="Password">

								</div>

							</div>


							<div class="col-sm-6">

								<div class="form-group mb_0">

									<label for="verifypassword2">
										Verify Password
									</label>

									<input
										class="form-control"
										name="verifypassword"
										id="verifypassword2"
										type="password"
										placeholder="Verify Password">

								</div>

							</div>


							<div class="col-sm-12 text-left">

								<p>
									Password must be 8 to 24 characters,
									is case sensitive, and cannot contain spaces.
								</p>

							</div>

						</div>


						<div class="text-center">

							<?php if ($usertype == '3') { ?>

								<a href="<?php echo base_url('login/company'); ?>">
									Register your company with the PIRB
								</a>

							<?php } ?>


							<?php if ($usertype == '4') { ?>

								<a href="<?php echo base_url('login/plumber'); ?>">
									Register Plumber with the PIRB
								</a>

							<?php } ?>

						</div>


						<input
							type="hidden"
							value="<?php echo $usertype; ?>"
							name="type"
							id="userrole">


						<div
							class="cf-turnstile"
							data-sitekey="<?= htmlspecialchars($this->config->item('turnstile_sitekey')) ?>"></div>


						<button
							type="submit"
							name="submit"
							value="register"
							class="btn btn-success">
							Register Now
						</button>

					</form>

				</div>

			</div>

			

		</div>

	</div>

</div>

<!-- PWA: install instructions (fallback when the native prompt is unavailable) -->
<!-- PWA 26-11-2026: steps are now chosen per browser/device (Android Chrome, Samsung Internet, Firefox, Edge, Opera,
     iPhone/iPad, desktop Chrome/Edge/Safari/Firefox, in-app browsers) and a warning is shown when the page is not on HTTPS. -->
<div class="modal fade" id="pwaInstallModal" tabindex="-1" aria-labelledby="pwaInstallModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="pwaInstallModalLabel">Install the Audit-it app</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div id="pwaInsecureNote" class="alert alert-warning small d-none" role="alert">
					This page is not opened on a secure <strong>https://</strong> address, so the browser cannot install the app here.
					Please open the Audit-it website using its <strong>https://</strong> link and try again.
				</div>
				<p id="pwaStepsIntro"></p>
				<ol id="pwaStepsList" class="pwa-steps"></ol>
				<p id="pwaStepsNote" class="mb-0 small text-muted"></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-login" data-bs-dismiss="modal">Got it</button>
			</div>
		</div>
	</div>
</div>

<style>
	.pwa-install-wrap { margin-top: 16px; }
	.pwa-install-btn { width: auto; min-width: 170px; }
	/* PWA 27-11-2026: stop iOS double-tap zoom when the button / popup is tapped quickly several times. */
	.pwa-install-btn, #pwaInstallModal, #pwaInstallModal .btn, #pwaInstallModal .btn-close, .modal-backdrop { touch-action: manipulation; }
	.pwa-steps li { margin-bottom: 6px; }

	/* PWA 26-11-2026: responsive fallback (install steps) modal. Scoped to #pwaInstallModal so other modals are untouched. */
	#pwaInstallModal .modal-dialog { width: auto; max-width: 480px; margin: 1.75rem auto; }
	#pwaInstallModal .modal-content { border-radius: 12px; overflow: hidden; }
	#pwaInstallModal .modal-header { padding: 14px 18px; align-items: center; gap: 12px; }
	#pwaInstallModal .modal-title { font-size: 1.15rem; line-height: 1.3; font-weight: 600; margin: 0; }
	#pwaInstallModal .modal-body { padding: 16px 18px; font-size: 15px; line-height: 1.5; overflow-wrap: anywhere; }
	#pwaInstallModal .modal-body p { margin-bottom: 10px; }
	#pwaInstallModal .pwa-steps { padding-left: 1.25rem; margin-bottom: 12px; }
	#pwaInstallModal .pwa-steps li { margin-bottom: 8px; padding-left: 2px; }
	#pwaInstallModal .pwa-steps i { margin: 0 2px; }
	#pwaInstallModal #pwaStepsNote { font-size: 13px; line-height: 1.45; }
	#pwaInstallModal .modal-footer { padding: 12px 18px; }
	#pwaInstallModal .modal-footer .btn { min-width: 120px; margin: 0; }
	@media (max-width: 575.98px) {
		#pwaInstallModal .modal-dialog { max-width: none; margin: 12px; min-height: calc(100% - 24px); }
		#pwaInstallModal.modal .modal-dialog-scrollable { height: calc(100% - 24px); }
		#pwaInstallModal .modal-title { font-size: 1.05rem; }
		#pwaInstallModal .modal-header, #pwaInstallModal .modal-body, #pwaInstallModal .modal-footer { padding-left: 16px; padding-right: 16px; }
		#pwaInstallModal .modal-body { font-size: 14px; }
		#pwaInstallModal .modal-footer .btn { width: 100%; }
	}
</style>

<script>
	/* PWA: online-only install support. */
	/* PWA 27-11-2026: no service worker. Remove any one registered earlier (sw.js) from users' devices. */
	if ('serviceWorker' in navigator && navigator.serviceWorker.getRegistrations) {
		navigator.serviceWorker.getRegistrations().then(function (regs) {
			regs.forEach(function (reg) { reg.unregister(); });
		}).catch(function () {});
	}
	(function () {
		var deferredPrompt = null;
		var btn = document.getElementById('pwaInstallBtn');

		// Already running as the installed app: hide the button.
		var isStandalone = (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) ||
			window.navigator.standalone === true;
		if (isStandalone && btn) {
			btn.parentNode.classList.add('d-none');
			return;
		}

		// Chromium browsers (Chrome, Edge, Samsung Internet, Opera): keep the event so the button can trigger it.
		window.addEventListener('beforeinstallprompt', function (e) {
			e.preventDefault();
			deferredPrompt = e;
		});

		window.addEventListener('appinstalled', function () {
			deferredPrompt = null;
			if (btn) btn.parentNode.classList.add('d-none');
		});

		var DOTS = '<i class="fa-solid fa-ellipsis-vertical"></i>';
		var HAMBURGER = '<i class="fa-solid fa-bars"></i>';
		var SHARE = '<i class="fa-solid fa-arrow-up-from-bracket"></i>';
		var PLUS = '<i class="fa-regular fa-square-plus"></i>';

		function detect() {
			var ua = navigator.userAgent || '';
			var ios = /iphone|ipad|ipod/i.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
			var android = /android/i.test(ua);
			var inApp = /FBAN|FBAV|Instagram|Line\/|Snapchat|TikTok|LinkedInApp|MicroMessenger/i.test(ua) ||
				(android && /; wv\)/.test(ua)); // Facebook, Instagram, WhatsApp/Gmail link previews, etc.
			var browser = 'other';
			if (/SamsungBrowser/i.test(ua)) browser = 'samsung';
			else if (/EdgA|EdgiOS|Edg\//i.test(ua)) browser = 'edge';
			else if (/OPR\/|Opera|OPT\//i.test(ua)) browser = 'opera';
			else if (/Firefox|FxiOS/i.test(ua)) browser = 'firefox';
			else if (/CriOS|Chrome/i.test(ua)) browser = 'chrome';
			else if (/Safari/i.test(ua)) browser = 'safari';
			return { ios: ios, android: android, inApp: inApp, browser: browser };
		}

		function stepsFor(d) {
			if (d.inApp) {
				return {
					intro: 'You opened this page inside another app (for example WhatsApp, Facebook or Gmail). Apps can only be installed from a normal browser:',
					steps: ['Tap the menu ' + DOTS + ' at the top of this screen.',
						'Choose <strong>Open in browser</strong> / <strong>Open in Chrome</strong>' + (d.ios ? ' / <strong>Open in Safari</strong>' : '') + '.',
						'On the login page, tap <strong>Download the app</strong> again.'],
					note: ''
				};
			}
			if (d.ios) {
				return {
					intro: 'To install the app on your iPhone or iPad:',
					steps: [(d.browser === 'safari' ? 'You are in <strong>Safari</strong> - good.' : 'Open this page in <strong>Safari</strong> (recommended).'),
						'Tap the <strong>Share</strong> button ' + SHARE + ' (bottom of the screen on iPhone, top on iPad).',
						'Scroll down and tap <strong>Add to Home Screen</strong> ' + PLUS + '.',
						'Make sure <strong>Open as Web App</strong> is switched on, then tap <strong>Add</strong>.'],
					note: 'The Audit-it icon will appear on your Home Screen.'
				};
			}
			if (d.android) {
				switch (d.browser) {
					case 'samsung':
						return {
							intro: 'To install the app in Samsung Internet:',
							steps: ['Tap the menu ' + HAMBURGER + ' at the bottom right.',
								'Tap <strong>Add page to</strong>, then <strong>Home screen</strong> (or tap the <strong>Install</strong> icon in the address bar if you see it).',
								'Tap <strong>Add</strong> / <strong>Install</strong>.'],
							note: 'The Audit-it icon will appear on your Home screen.'
						};
					case 'firefox':
						return {
							intro: 'To install the app in Firefox:',
							steps: ['Tap the menu ' + DOTS + '.',
								'Tap <strong>Add app to Home screen</strong> (older versions: <strong>Install</strong> or <strong>Add to Home screen</strong>).',
								'Tap <strong>Add</strong>.'],
							note: 'For the best experience we recommend Google Chrome.'
						};
					case 'opera':
					case 'edge':
					case 'chrome':
						return {
							intro: 'To install the app:',
							steps: ['Tap the menu ' + DOTS + ' at the top right' + (d.browser === 'edge' ? ' (Edge: bottom centre)' : '') + '.',
								'Tap <strong>Install app</strong> or <strong>Add to Home screen</strong>.',
								'If you chose <strong>Add to Home screen</strong>, pick <strong>Install</strong> (not "Create shortcut") and confirm.'],
							note: 'Do not see "Install app"? Wait a few seconds on this page and tap Download the app again, or check whether Audit-it is already installed on your phone.'
						};
					default:
						return {
							intro: 'Your browser cannot install apps. Please open this page in <strong>Google Chrome</strong>, then:',
							steps: ['Tap the menu ' + DOTS + ' at the top right.',
								'Tap <strong>Install app</strong> or <strong>Add to Home screen</strong>.',
								'Confirm by tapping <strong>Install</strong>.'],
							note: ''
						};
				}
			}
			// Desktop / laptop
			switch (d.browser) {
				case 'chrome':
					return {
						intro: 'To install the app in Google Chrome:',
						steps: ['Click the <strong>install icon</strong> at the right end of the address bar, or open the menu ' + DOTS + '.',
							'Choose <strong>Cast, save and share</strong> &rarr; <strong>Install page as app</strong> (older versions: <strong>Install Audit-it</strong>).',
							'Click <strong>Install</strong>.'],
						note: 'The app opens in its own window and gets a desktop / Start menu icon.'
					};
				case 'edge':
					return {
						intro: 'To install the app in Microsoft Edge:',
						steps: ['Click the <strong>App available</strong> icon in the address bar, or open the menu <i class="fa-solid fa-ellipsis"></i>.',
							'Choose <strong>Apps</strong> &rarr; <strong>Install this site as an app</strong>.',
							'Click <strong>Install</strong>.'],
						note: ''
					};
				case 'safari':
					return {
						intro: 'To install the app in Safari on Mac (macOS Sonoma or newer):',
						steps: ['Open the <strong>File</strong> menu (or the <strong>Share</strong> button ' + SHARE + ').',
							'Choose <strong>Add to Dock</strong>.',
							'Click <strong>Add</strong>.'],
						note: ''
					};
				default:
					return {
						intro: 'This browser cannot install apps. Please open this page in <strong>Google Chrome</strong> or <strong>Microsoft Edge</strong>, then:',
						steps: ['Click the <strong>install icon</strong> at the right end of the address bar.',
							'Click <strong>Install</strong>.'],
						note: ''
					};
			}
		}

		var modalBusy = false; // PWA 27-11-2026: ignore extra taps while the popup is opening or open (prevents stacking / iOS zoom)
		var modalEl = document.getElementById('pwaInstallModal');
		if (modalEl) {
			modalEl.addEventListener('hidden.bs.modal', function () { modalBusy = false; });
		}

		function showInstructions() {
			if (modalBusy) return;
			modalBusy = true;
			var s = stepsFor(detect());
			document.getElementById('pwaInsecureNote').classList.toggle('d-none', window.isSecureContext !== false);
			document.getElementById('pwaStepsIntro').innerHTML = s.intro;
			document.getElementById('pwaStepsList').innerHTML = '<li>' + s.steps.join('</li><li>') + '</li>';
			var note = document.getElementById('pwaStepsNote');
			note.innerHTML = s.note;
			note.classList.toggle('d-none', !s.note);
			bootstrap.Modal.getOrCreateInstance(document.getElementById('pwaInstallModal')).show();
		}

		if (btn) {
			btn.addEventListener('click', function () {
				if (deferredPrompt) {
					var promptEvent = deferredPrompt;
					deferredPrompt = null; // the event can only be used once
					try {
						promptEvent.prompt();
						promptEvent.userChoice.catch(function () {});
					} catch (err) {
						showInstructions();
					}
					return;
				}
				showInstructions(); // iOS, Firefox, Samsung menu, in-app browsers, or prompt not available yet
			});
		}
	})();
</script>
<!-- /PWA -->


<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

<script src="<?php echo base_url('assets/general/js/login.js'); ?>"></script>

<?php if ($this->input->get('stage') == 'password'): ?>

	<script>
		$(document).ready(function() {

			$('#loginEmailBlock').hide();
			$('#accountNotFoundBlock').hide();
			$('#recoverAccountBlock').hide();
			$('#accountRecoveryFailedBlock').hide();
			$('#accountFoundBlock').hide();
			$('#resetPasswordBlock').hide();

			$('#loginPasswordBlock').show();

			var email = $('#loginEmailHidden').val();

			$('#displayLoginEmail').text(email);


			// $('#passwordError')
			// 	.text('Incorrect Password.')
			// 	.show();

			$('#password1')
				.val('')
				.focus();

		});
	</script>

<?php endif; ?>


<script>
	/* =========================================================
	   STEP 1 - CHECK EMAIL
	========================================================= */

	$('#loginEmailForm').on('submit', function(e) {

		e.preventDefault();

		var email = $.trim($('#email1').val());

		$('#emailError')
			.hide()
			.text('');


		if (email === '') {

			$('#emailError')
				.show();

			return;
		}


		$('#emailContinueBtn')
			.prop('disabled', true)
			.text('Checking...');


		$.ajax({

			url: "<?php echo base_url('authentication/login/check_email'); ?>",

			type: "POST",

			dataType: "json",

			data: {
				email: email
			},

			success: function(response) {

				if (response.status === true) {

					/* Account found */

					$('#displayLoginEmail')
						.text(response.email);

					$('#loginEmailHidden')
						.val(response.email);


					$('#loginEmailBlock').hide();

					$('#accountNotFoundBlock').hide();

					$('#recoverAccountBlock').hide();

					$('#accountRecoveryFailedBlock').hide();

					$('#accountFoundBlock').hide();

					$('#resetPasswordBlock').hide();

					$('#loginPasswordBlock').show();


					$('#passwordError')
						.hide()
						.text('');

					$('#password1')
						.val('')
						.focus();

				} else {

					/* Account not found */

					$('#loginEmailBlock').hide();

					$('#loginPasswordBlock').hide();

					$('#recoverAccountBlock').hide();

					$('#accountRecoveryFailedBlock').hide();

					$('#accountFoundBlock').hide();

					$('#resetPasswordBlock').hide();

					$('#accountNotFoundBlock').show();


					/*
					 * Keep the account-not-found email field empty.
					 */

					$('#accountNotFoundEmail')
						.val('')
						.focus();

				}

			},

			error: function() {

				$('#emailError')
					.text('Something went wrong. Please try again.')
					.show();

			},

			complete: function() {

				$('#emailContinueBtn')
					.prop('disabled', false)
					.text('Continue');

			}

		});

	});


	/* =========================================================
	   ACCOUNT NOT FOUND - CONTINUE
	========================================================= */

	$('#accountNotFoundContinueBtn').on('click', function() {

		var email = $.trim(
			$('#accountNotFoundEmail').val()
		);


		$('#accountNotFoundError')
			.hide()
			.text('');


		if (email === '') {

			$('#accountNotFoundError')
				.text('Email field is required.')
				.show();

			$('#accountNotFoundEmail').focus();

			return;
		}


		/*
		 * Return to the normal email block and
		 * run the same check again.
		 */

		$('#email1').val(email);

		$('#accountNotFoundBlock').hide();

		$('#loginEmailBlock').show();

		$('#loginEmailForm').trigger('submit');

	});


	/* =========================================================
	   ACCOUNT NOT FOUND - BACK
	========================================================= */

	$(document).on('click', '#accountNotFoundBack', function() {

		$('#accountNotFoundBlock').hide();

		$('#loginPasswordBlock').hide();

		$('#recoverAccountBlock').hide();

		$('#accountRecoveryFailedBlock').hide();

		$('#accountFoundBlock').hide();

		$('#resetPasswordBlock').hide();

		$('#loginEmailBlock').show();

		$('#email1').focus();

	});


	/* =========================================================
	   PASSWORD - BACK
	========================================================= */

	$(document).on('click', '#passwordBack', function() {

		$('#loginPasswordBlock').hide();

		$('#accountNotFoundBlock').hide();

		$('#recoverAccountBlock').hide();

		$('#accountRecoveryFailedBlock').hide();

		$('#accountFoundBlock').hide();

		$('#resetPasswordBlock').hide();

		$('#loginEmailBlock').show();

		$('#passwordError')
			.hide()
			.text('');

		$('#password1').val('');

		$('#email1').focus();

	});


	/* =========================================================
	   PASSWORD LOGIN
	   
	   Existing Login::index() handles authentication.
	   No AJAX authentication is used here.
	========================================================= */

	$('#loginPasswordForm').on('submit', function(e) {

		var email = $.trim(
			$('#loginEmailHidden').val()
		);

		var password = $('#password1').val();


		$('#passwordError')
			.hide()
			.text('');


		if (email === '') {

			e.preventDefault();

			$('#passwordError')
				.text('Email is required.')
				.show();

			return false;
		}


		if (password === '') {

			e.preventDefault();

			$('#passwordError')
				.text('Password field is required.')
				.show();

			$('#password1').focus();

			return false;
		}


		/*
		 * Allow normal POST.
		 *
		 * Existing controller receives:
		 *
		 * email
		 * password
		 * submit=login
		 */

		return true;

	});


	/* =========================================================
	   RECOVER ACCOUNT
	========================================================= */

	$(document).on('click', '#recoverAccountLink', function() {

		$('#loginEmailBlock').hide();

		$('#loginPasswordBlock').hide();

		$('#accountNotFoundBlock').hide();

		$('#accountRecoveryFailedBlock').hide();

		$('#accountFoundBlock').hide();

		$('#resetPasswordBlock').hide();


		$('#recoverAccountBlock').show();


		$('#recoverRegNoError')
			.hide()
			.text('');


		$('#recoverRegNo')
			.val('')
			.focus();

	});


	/* =========================================================
	   RECOVER ACCOUNT - SUBMIT
	========================================================= */

	$(document).on('click', '#recoverAccountBtn', function() {

		var regno = $.trim(
			$('#recoverRegNo').val()
		);


		$('#recoverRegNoError')
			.hide()
			.text('');


		if (regno === '') {

			$('#recoverRegNoError')
				.text('Registration number is required.')
				.show();

			$('#recoverRegNo').focus();

			return;
		}


		$('#recoverAccountBtn')
			.prop('disabled', true)
			.text('Checking...');


		$.ajax({

			url: "<?php echo base_url('authentication/login/recover_account'); ?>",

			type: "POST",

			dataType: "json",

			data: {
				regno: regno
			},

			success: function(response) {

				if (response.status === true) {

					/*
					 * Account found.
					 */

					$('#recoverAccountBlock').hide();

					$('#accountRecoveryFailedBlock').hide();

					$('#accountFoundBlock').show();


					$('#recoveredPartialEmail')
						.text(response.email);

				} else {

					/*
					 * Account not found.
					 */

					$('#recoverAccountBlock').hide();

					$('#accountFoundBlock').hide();

					$('#accountRecoveryFailedBlock').show();

					$('#recoveryFailedRegNo')
						.val(regno)
						.focus();

				}

			},

			error: function() {

				$('#recoverRegNoError')
					.text('Something went wrong. Please try again.')
					.show();

			},

			complete: function() {

				$('#recoverAccountBtn')
					.prop('disabled', false)
					.text('Recover Account');

			}

		});

	});


	/* =========================================================
	   RECOVERY FAILED - SUBMIT AGAIN
	========================================================= */

	$(document).on('click', '#recoveryFailedBtn', function() {

		var regno = $.trim(
			$('#recoveryFailedRegNo').val()
		);


		$('#recoveryFailedError')
			.hide()
			.text('');


		if (regno === '') {

			$('#recoveryFailedError')
				.text('Registration number is required.')
				.show();

			$('#recoveryFailedRegNo').focus();

			return;
		}


		$('#recoveryFailedBtn')
			.prop('disabled', true)
			.text('Checking...');


		$.ajax({

			url: "<?php echo base_url('authentication/login/recover_account'); ?>",

			type: "POST",

			dataType: "json",

			data: {
				regno: regno
			},

			success: function(response) {

				if (response.status === true) {

					/*
					 * Account found.
					 */

					$('#accountRecoveryFailedBlock').hide();

					$('#accountFoundBlock').show();

					$('#recoveredPartialEmail')
						.text(response.email);

				} else {

					/*
					 * Remain on Account Recovery Failed block.
					 */

					$('#accountRecoveryFailedBlock').show();

					$('#recoveryFailedError')
						.text('Registration number not found.')
						.show();

				}

			},

			error: function() {

				$('#recoveryFailedError')
					.text('Something went wrong. Please try again.')
					.show();

			},

			complete: function() {

				$('#recoveryFailedBtn')
					.prop('disabled', false)
					.text('Recover Account');

			}

		});

	});


	/* =========================================================
	   RECOVER ACCOUNT - BACK
	========================================================= */

	$(document).on('click', '#recoverAccountBack', function() {

		$('#recoverAccountBlock').hide();

		$('#accountRecoveryFailedBlock').hide();

		$('#accountFoundBlock').hide();

		$('#loginPasswordBlock').hide();

		$('#resetPasswordBlock').hide();

		$('#accountNotFoundBlock').show();

	});


	/* =========================================================
	   ACCOUNT FOUND - RETURN TO LOGIN
	========================================================= */

	$(document).on('click', '#returnToLoginBtn', function() {

		$('#accountFoundBlock').hide();

		$('#accountRecoveryFailedBlock').hide();

		$('#recoverAccountBlock').hide();

		$('#accountNotFoundBlock').hide();

		$('#loginPasswordBlock').hide();

		$('#resetPasswordBlock').hide();

		$('#loginEmailBlock').show();

		$('#email1')
			.val('')
			.focus();

	});


	/* =========================================================
	   RESET PASSWORD BLOCK HANDLERS
	========================================================= */

	function sendResetPasswordLinkAjax(email) {
		$('#resendResetLinkBtn')
			.prop('disabled', true)
			.text('Sending...');

		$('#resetPasswordFeedback')
			.hide()
			.removeClass('alert-success alert-danger')
			.text('');

		$.ajax({
			url: "<?php echo base_url('authentication/login/send_reset_link'); ?>",
			type: "POST",
			dataType: "json",
			data: {
				email: email
			},
			success: function(response) {
				if (response.status === true) {
					$('#resetPasswordFeedback')
						.addClass('alert-success')
						.text('A password reset link has been sent to ' + response.email + '.')
						.show();
				} else {
					$('#resetPasswordFeedback')
						.addClass('alert-danger')
						.text(response.message || 'Unable to send reset link. Please try again.')
						.show();
				}
			},
			error: function() {
				$('#resetPasswordFeedback')
					.addClass('alert-danger')
					.text('Something went wrong. Please try again.')
					.show();
			},
			complete: function() {
				$('#resendResetLinkBtn')
					.prop('disabled', false)
					.text('Resend It');
			}
		});
	}

	$(document).on('click', '#forgotPasswordLink', function(e) {
		e.preventDefault();

		var email = $.trim($('#loginEmailHidden').val());
		if (!email) {
			email = $.trim($('#email1').val());
		}

		$('#resetPasswordEmailDisplay').text(email);

		$('#loginEmailBlock').hide();
		$('#loginPasswordBlock').hide();
		$('#accountNotFoundBlock').hide();
		$('#recoverAccountBlock').hide();
		$('#accountRecoveryFailedBlock').hide();
		$('#accountFoundBlock').hide();

		$('#resetPasswordBlock').show();

		// System will create a one-time unique link containing a hashed account ID and email it
		sendResetPasswordLinkAjax(email);
	});

	$(document).on('click', '#resendResetLinkBtn', function() {
		var email = $.trim($('#resetPasswordEmailDisplay').text());
		if (!email) {
			email = $.trim($('#loginEmailHidden').val());
		}
		if (!email) {
			email = $.trim($('#email1').val());
		}

		sendResetPasswordLinkAjax(email);
	});

	$(document).on('click', '#resetPasswordBack', function() {
		$('#resetPasswordBlock').hide();
		$('#loginPasswordBlock').show();
	});


	/* =========================================================
	   DOCUMENT READY
	========================================================= */

	$(function() {

		jQuery.validator.addMethod(
			"noSpace",
			function(value, element) {
				return value.indexOf(" ") < 0 && value != "";
			},
			"No space please and don't leave it empty"
		);


		jQuery.validator.addMethod(
			"pattern",
			function(value, element, param) {
				return this.optional(element) || param.test(value);
			},
			"Invalid format."
		);


		$("#mobile_phone").on('input', function() {
			$(this).valid();
		});


		/* =====================================================
		   EMAIL VALIDATION
		===================================================== */

		validation(
			'.loginEmail', {
				email: {
					required: true,
					email: true
				}
			}, {
				email: {
					required: "Email field is required.",
					email: "Enter Valid Email Address."
				}
			}
		);


		/* =====================================================
		   REGISTER VALIDATION
		===================================================== */

		validation(
			'.register', {
				email: {
					required: true,
					email: true,
					remote: {
						url: "<?php echo base_url() . 'authentication/login/emailvalidation'; ?>",
						type: "post",
						data: {
							email: function() {
								return $("#email2").val();
							},
							type: $("#userrole").val()
						}
					}
				},

				verifyemail: {
					required: true,
					equalTo: "#email2"
				},

				password: {
					required: true,
					minlength: 8,
					maxlength: 24,
					noSpace: true
				},

				verifypassword: {
					required: true,
					equalTo: "#password2",
					noSpace: true
				},

				mobile_phone: {
					required: true,
					pattern: /^(0\d{9}|\+\d{11})$/
				}
			}, {
				email: {
					required: "Email field is required.",
					email: "Enter Valid Email Address.",
					remote: "Email already exists."
				},

				verifyemail: {
					required: "Verify Email field is required.",
					equalTo: "Email is not matched."
				},

				password: {
					required: "Password field is required.",
					minlength: "Password must be minium 8 character..",
					maxlength: "Password must be maximum 24 character.."
				},

				verifypassword: {
					required: "Verify Password field is required.",
					equalTo: "Password is not matched."
				},

				mobile_phone: {
					required: "Mobile phone field is required.",
					pattern: "Mobile number must be 10 digits starting with 0 or 12 digits starting with +."
				}
			}
		);


		/* =====================================================
		   REGISTER POPUP
		===================================================== */

		if (window.location.hash == '#register') {
			$('.modal').modal('show');
		}

	});


	/* =========================================================
	   REGISTER MODAL
	========================================================= */

	$('.modal').on('show.bs.modal', function(e) {

		window.location.hash = 'register';

	});


	$('.modal').on('hidden.bs.modal', function(e) {

		history.replaceState({},
			document.title,
			window.location.href.split('#')[0]
		);

	});


	$(document).on('click', '#registerLink', function() {

		$('.modal').modal('show');

	});


	/* =========================================================
	   PASSWORD SHOW / HIDE
	========================================================= */

	$(document).on('click', '.pw-hide', function() {

		var curType = $('#password1').attr('type');

		var newType = 'password';

		var eyeclass = 'fa fa-eye pw-hide';

		var old_eyeclass = $(this).attr('class');


		if (curType == 'password') {

			newType = 'text';

			eyeclass = 'fa fa-eye-slash pw-hide';

		}


		$(this)
			.removeClass(old_eyeclass)
			.addClass(eyeclass);


		$('#password1')
			.attr('type', newType);

	});


	/* =========================================================
	   REGISTER SESSION STORAGE
	========================================================= */

	document.addEventListener('DOMContentLoaded', function() {

		var registerLink =
			document.getElementById('registerLink');


		if (registerLink) {

			registerLink.addEventListener('click', function() {

				sessionStorage.setItem(
					'previousUrl',
					'plumbers'
				);

			});

		}

	});
</script>
