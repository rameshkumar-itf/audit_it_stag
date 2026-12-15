<?php
/**
 * SAP Documents (Sale of Property) view - 04-11-2026
 *
 * Same skeleton as the COC / PSAN Documents views: heading -> search/filters card -> document section.
 * SAP is not live yet, so the document section is a "Coming soon" notice instead of a table.
 * "Purchase Documents" opens the same mixed COC + PSAN side panel used on the PSAN page.
 *
 * BACKEND NOT WIRED YET. Search for "TODO backend" for every hand-off point.
 */

$rootDir        = '';
$plumberstatus  = isset($userdata1['plumberstatus']) ? $userdata1['plumberstatus'] : 0;
$designation    = isset($userdata1['designation']) ? $userdata1['designation'] : 0;
$mobile_phone   = isset($username['mobile_phone']) ? $username['mobile_phone'] : '';
$userid         = isset($username['id']) ? $username['id'] : 0;
$regno          = isset($username['registration_no']) ? $username['registration_no'] : '';

$VAT            = isset($settings['vat_percentage']) ? $settings['vat_percentage'] : '15';
$cpd_mode       = isset($this->settings['cpd_mode']) ? $this->settings['cpd_mode'] : '0';
$discount       = (($cpd_mode == '1' && isset($reward['coc_discount'])) ? $reward['coc_discount'] : '0');

/* COC pricing + remaining purchase limit (same values the COC page computes) */
$cocelectronic  = isset($cocelectronic['amount']) ? $cocelectronic['amount'] : '196.52';   // TODO backend
$coc_counts     = isset($coc_counts) ? (int) $coc_counts : 50;                              // TODO backend
$coc_price_incl = round($cocelectronic * (1 + $VAT / 100), 2);

/* PSAN pricing and limits */
$psan_amount        = (isset($psan['amount']) && $psan['amount'] !== '') ? $psan['amount'] : '82.61';
$psan_purchase_max  = isset($psan_purchase_max) ? (int) $psan_purchase_max : 50;
$psan_price_incl    = round($psan_amount * (1 + $VAT / 100), 2);

/* SAP launch copy */
$sap_launch_text = isset($sap_launch_text) ? $sap_launch_text : 'early 2027'; // TODO backend: optional setting

/* Declaration (same flag as COC) */
$electronic_coc_log    = isset($username['coc_electronic']) ? $username['coc_electronic'] : 1;
$declared_date         = !empty($userdata1['declared_at']) ? $userdata1['declared_at'] : '';
$first_electronic_date = !empty($first_electronic['created_at']) ? $first_electronic['created_at'] : '';
if (!empty($declared_date)) {
	$final_date = date("d/m/Y", strtotime($declared_date));
} elseif (!empty($first_electronic_date)) {
	$final_date = date("d/m/Y", strtotime($first_electronic_date));
} else {
	$final_date = '';
}

$disabled     = ($regno == '') ? 'disabled="disabled"' : '';
$can_purchase = in_array($designation, ['4', '6']) || !isset($userdata1['designation']); // TODO backend: drop the !isset() once the controller passes $userdata1

$plumber_status = array(3, 4, 5);
if (in_array($plumberstatus, $plumber_status)) {
	echo " Access denied ";
} else {
?>

<?php echo isset($notification) ? $notification : ''; ?>

	<div class="document-statement" data-document-view="sap">
		<header class="statement-heading">
			<h1>SAP Documents</h1>
			<p>View your documents, continue a COC or purchase more.</p>
			<?php if ($can_purchase) { ?>
				<button type="button" class="ds-button statement-purchase-launch" data-purchase-open>Purchase Documents</button>
			<?php } ?>
		</header>

		<form class="ds-card statement-filters" aria-label="Document filters" onsubmit="return false;">
			<label class="statement-search">Search documents
				<input type="search" id="statement_search" placeholder="Document no., owner or address" disabled>
			</label>
			<button type="button" class="ds-button outline statement-filter-toggle" id="statement_filter_toggle" aria-expanded="false" aria-controls="statement_filter_options">Filters (1)</button>
			<div class="statement-filter-options" id="statement_filter_options">
				<label>Status
					<select id="statement_status" disabled>
						<option value="all">All statuses</option>
					</select>
				</label>
				<label>From date
					<input type="date" id="statement_from" disabled>
				</label>
				<label>To date
					<input type="date" id="statement_to" disabled>
				</label>
				<button type="button" class="ds-button outline" id="statement_clear" disabled>Clear filters</button>
			</div>
		</form>

		<section class="ds-card document-section document-section-soon" data-statement-section="sap">
			<header class="document-section-header">
				<div class="document-identity">
                <svg class="document-icon" width="30" height="30" viewBox="0 0 24 20" aria-hidden="true">
						<use href="#cocStatementIcon" fill="#416781"></use>
					</svg>
					<div class="document-identity-copy">
						<h2>
							<span class="document-view-title">SAP</span>
							<span class="statement-status statement-status-soon">Coming soon</span>
						</h2>
						<p>Sale of Property</p>
					</div>
				</div>
			</header>

			<div class="statement-soon-copy">
				<p><strong>Watch this space!</strong> An exciting new PIRB Sale of Property feature is launching in <?php echo $sap_launch_text; ?>.</p>
				<p>You will find the new feature here in Document Centre. More details will be shared closer to launch.</p>
			</div>
		</section>

		<?php if ($can_purchase) { ?>
			<button type="button" class="ds-button statement-mobile-purchase" data-purchase-open>Purchase Documents</button>

			<!-- ===================== Purchase Documents side panel (mixed COC + PSAN order) ===================== -->
			<div class="statement-purchase-backdrop" id="statement_purchase_backdrop" hidden></div>
			<div class="statement-purchase-panel" id="statement_purchase_panel" role="dialog" aria-modal="true" aria-labelledby="statement_purchase_title" hidden>
				<header class="statement-purchase-header">
					<h2 id="statement_purchase_title">Purchase Documents</h2>
					<button type="button" class="ds-button outline" id="statement_purchase_close">Close</button>
				</header>

				<form class="form mixed-purchase-form" method="post">
					<div class="mixed-purchase-body">
						<?php if ($electronic_coc_log == 1): ?>
							<p class="purchase-intro">Choose your quantities. You can purchase different document types in one order.</p>

							<div class="mixed-products">
								<section class="mixed-product" data-product="coc">
									<div class="mixed-product-info">
										<h3>COC</h3>
										<p>Certificate of Compliance</p>
										<strong><span class="doc-unit-price">R<?php echo number_format($coc_price_incl, 2); ?></span> <small>each, incl. VAT</small></strong>
									</div>
									<div class="mixed-quantity">
										<button type="button" class="ds-button outline counters" data-step="-1" aria-label="Decrease COC quantity">&minus;</button>
										<input type="number" class="mixed-qty-input" id="coc_purchase" name="coc_purchase" value="0" min="0" max="<?php echo $coc_counts; ?>" inputmode="numeric" <?php echo $disabled; ?>>
										<button type="button" class="ds-button counters" data-step="1" aria-label="Increase COC quantity">+</button>
									</div>
									<p class="mixed-line-total" data-line-total="coc">R0.00</p>
								</section>

								<section class="mixed-product" data-product="psan">
									<div class="mixed-product-info">
										<h3>PSAN</h3>
										<p>PIRB System Assessment Notice</p>
										<strong><span class="doc-unit-price">R<?php echo number_format($psan_price_incl, 2); ?></span> <small>each, incl. VAT</small></strong>
									</div>
									<div class="mixed-quantity">
										<button type="button" class="ds-button outline counters" data-step="-1" aria-label="Decrease PSAN quantity">&minus;</button>
										<input type="number" class="mixed-qty-input" id="psan_purchase" name="psan_purchase" value="1" min="0" max="<?php echo $psan_purchase_max; ?>" inputmode="numeric" <?php echo $disabled; ?>>
										<button type="button" class="ds-button counters" data-step="1" aria-label="Increase PSAN quantity">+</button>
									</div>
									<p class="mixed-line-total" data-line-total="psan">R0.00</p>
								</section>

								<section class="mixed-product mixed-product-soon">
									<h3>SAP <span class="statement-status">Coming soon</span></h3>
									<p>Sale of Property</p>
									<p>Not yet available to purchase.</p>
								</section>
							</div>

							<details class="mixed-declaration">
								<summary>You accepted the Declaration on <?php echo $final_date; ?></summary>
								<p>I Accept and Understand:</p>
								<ul>
									<li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.</li>
									<li>The PIRB's auditing, rectification and disciplinary policies and procedures, and that I fully comply with said policies and procedures. Should I fail to comply with said policies and procedures, it may result in disciplinary action being taken against me, which may include the suspension of my registration with the PIRB.</li>
									<li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
									<li>That Electronic Certificates Of Compliance and PIRB System Assessment Notices will be electronically Signed via the Audit-IT System.</li>
								</ul>
							</details>
						<?php else: ?>
							<p class="purchase-intro">Before you can purchase documents you need to accept the following declaration.</p>
							<div class="mixed-declaration-accept">
								<h3>Accept the Declaration</h3>
								<p>I Accept and Understand:</p>
								<ul>
									<li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.</li>
									<li>The PIRB's auditing, rectification and disciplinary policies and procedures, and that I fully comply with said policies and procedures. Should I fail to comply with said policies and procedures, it may result in disciplinary action being taken against me, which may include the suspension of my registration with the PIRB.</li>
									<li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
									<li>That Electronic Certificates Of Compliance and PIRB System Assessment Notices will be electronically Signed via the Audit-IT System.</li>
								</ul>
								<button type="button" class="ds-button electronic" id="updateButton">I Accept and Understand</button>
							</div>
						<?php endif; ?>
					</div>

					<?php if ($electronic_coc_log == 1): ?>
						<footer class="mixed-purchase-footer calculation">
							<div class="mixed-cart-summary order-summary" aria-live="polite"></div>
							<dl class="mixed-totals">
								<div>
									<dt>Subtotal (excl. VAT)</dt>
									<dd><span class="subtotal_display">R0.00</span></dd>
								</div>
								<?php if ($cpd_mode == '1'): ?>
									<div>
										<dt>Discount @ <?php echo $discount; ?>%</dt>
										<dd><span class="discountprice">-R0.00</span></dd>
									</div>
								<?php endif; ?>
								<div>
									<dt>VAT (<?php echo $VAT; ?>%)</dt>
									<dd><span class="pricevt">R0.00</span></dd>
								</div>
								<div class="mixed-total">
									<dt>Total</dt>
									<dd><span class="total">R0.00</span></dd>
								</div>
							</dl>
							<p class="alert-msg error_class_1"></p>
							<button type="button" id="purchase" name="purchase" value="purchase" class="ds-button mixed-checkout" onclick="showOtpFields()">Purchase</button>
							<p class="mixed-preview-note">Purchase preview only. No purchase will be completed.</p> <!-- TODO backend: remove once payment is wired -->
						</footer>
					<?php endif; ?>

					<input type="hidden" id="coc_cost" name="coc_cost">
					<input type="hidden" id="psan_cost" name="psan_cost">
					<input type="hidden" id="subtotal" name="subtotal">
					<?php if ($cpd_mode == '1'): ?>
						<input type="hidden" id="discount" name="discount">
						<input type="hidden" id="dbdiscount" name="dbdiscount" value="<?php echo $discount; ?>">
					<?php endif; ?>
					<input type="hidden" id="vat" name="vat">
					<input type="hidden" id="totaldue" name="totaldue">
					<input type="hidden" id="dbvat" name="dbvat" value="<?php echo $VAT; ?>">
					<input type="hidden" id="dbcocelectronic" name="dbcocelectronic" value="<?php echo $cocelectronic; ?>">
					<input type="hidden" id="dbpsan" name="dbpsan" value="<?php echo $psan_amount; ?>">
					<input type="hidden" id="coc_max" value="<?php echo $coc_counts; ?>">
					<input type="hidden" id="psan_max" value="<?php echo $psan_purchase_max; ?>">

					<!-- Payment (TODO backend) -->
					<input id="merchant_id" name="merchant_id" value="<?php echo $this->config->item('paymentid'); ?>" type="hidden">
					<input id="merchant_key" name="merchant_key" value="<?php echo $this->config->item('paymentkey'); ?>" type="hidden">
					<input id="return_url" name="return_url" value="<?php echo base_url() . 'plumber/sapstatement/index/paymentsuccess'; ?>" type="hidden">
					<input id="cancel_url" name="cancel_url" value="<?php echo base_url() . 'plumber/sapstatement/index/paymentcancel'; ?>" type="hidden">
					<input id="notify_url" name="notify_url" value="<?php echo base_url() . 'plumber/purchasepsan/index/paymentnotify'; ?>" type="hidden">
					<input id="name_first" name="name_first" value="<?php echo isset($username['name']) ? $username['name'] : ''; ?>" type="hidden">
					<input id="name_last" name="name_last" value="<?php echo isset($username['surname']) ? $username['surname'] : ''; ?>" type="hidden">
					<input id="email_address" name="email_address" value="<?php echo isset($username['email']) ? $username['email'] : ''; ?>" type="hidden">
					<input type="hidden" id="totaldue1" readonly name="amount">
					<input id="item_name" name="item_name" value="Document Purchase" type="hidden">
					<input id="item_description" name="item_description" value="mixed" type="hidden">
					<input type="hidden" name="custom_str1" id="paymentcustomdata">
					<input type="hidden" name="merchantnumber" id="merchantnumber">
				</form>
			</div>

			<!-- ===================== OTP modal ===================== -->
			<div id="skillmodal" class="modal fade" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<form class="skillform">
							<div class="modal-body">
								<div class="row">
									<div class="col-md-12 text-center">
										<div class="form-group">
											<div class="otp_h4">
												<h4 class="mb-15">OTP Verification</h4>
											</div>
										</div>
									</div>
									<div class="col-md-12">
										<div class="form-group">
											<div class="sample_otp">
												<input id="sampleOtp" type="text" class="form-control skill_training displaynone" readonly>
											</div>
											<div class="enter_otp">
												<h3>Enter OTP Sent to &nbsp;<?php echo $mobile_phone; ?></h3>
											</div>
											<div class="purchase_otp">
												<input type="text" id="num1" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num2')">
												<input type="text" id="num2" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num3')">
												<input type="text" id="num3" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num4')">
												<input type="text" id="num4" maxlength="1" oninput="restrictInput(this); combineNumbers(); moveCursor('num5')">
												<input type="text" id="num5" maxlength="1" oninput="restrictInput(this); combineNumbers()">
											</div>
											<input name="otpnumber" id="otpnumber" type="text" class="form-control skill_training" readonly hidden>
											<div class="invalidOTP"> Given OTP is Invalid ! </div>
										</div>
										<div class="otp-status"></div>
									</div>
									<div class="col-md-12 text-center">
										<div class="otp_rest">
											<P class="resent_text"> Didn't receive OTP code?</P> <button type="button" class="btn btn-success resend" onclick="resend()">Resend</button>
										</div>
										<div class="otp_buttons">
											<button type="button" class="btn btn-success" data-dismiss="modal" onclick="cancel()">Cancel</button>
											<button type="button" class="btn btn-success verify">Verify</button>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		<?php } ?>
	</div>

	<div id="responsemodal" class="modal fade" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header justify-content-end">
					<button type="button" class="close res_close" data-dismiss="modal" style="border: none;background: transparent;font-size: 30px;line-height: 16px;">&times;</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12 text-center">
							<div class="form-group">
								<div class="otp_h4">
									<h4 class="mb-15">Payfast portal is currently unavailable, please complete the payment via EFT or contact us for support. Please find the banking details in the below invoice.</h4>
								</div>
							</div>
						</div>
						<div class="col-md-12 text-center">
							<div class="otp_buttons">
								<a href="<?php echo base_url('assets/inv_pdf/') ?>" class="btn btn-success invoice" style="background-color: #806A50;" target="_blank">View Invoice</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<style>
		/* SAP coming-soon section */
		.document-section-soon .document-section-header { border-bottom: 0; padding-bottom: 0; }
		.document-section-soon .document-view-title { font-size: 16px; line-height:22px; font-weight: 700; color: #806a50; }
		.document-section-soon .document-view-title:hover {text-decoration: none !important; }
		.document-section-soon h2 { display: flex; align-items: center; gap: 14px; margin: 0 0 6px; }
		.statement-status-soon { display: inline-block; padding: 8px 12px; border-radius: 6px; background: #f1efeb; color: #4a4a4a; font-size: 13px; font-weight: 700; }
		.document-section-soon .document-identity-copy > p { margin: 0; color: #4a4a4a; }
		.statement-soon-copy { padding: 8px 0 4px;
    color: #9ca3af;
    font-size: 12px;
    line-height: 18px;
    margin-top: 16px; }
		.statement-soon-copy p { margin: 0 0 22px; }
		.statement-soon-copy p:last-child { margin-bottom: 0; }
		.statement-soon-copy strong { color: #8a8a8a; }
		.statement-filters input:disabled, .statement-filters select:disabled { background: #fff; }

		/* Purchase panel (mixed order) */
		.mixed-product { display: grid; grid-template-columns: 1fr auto; grid-template-rows: auto auto; column-gap: 16px; align-items: center; padding: 16px 18px; border: 1px solid #e3ddd3; border-radius: 10px; background: #fff; margin-bottom: 12px; }
		.mixed-product-info { grid-row: 1 / span 2; }
		.mixed-product-info h3 { margin: 0 0 4px; font-size: 18px; color: #806a50; }
		.mixed-product-info p { margin: 0 0 6px; color: #3d3d3d; }
		.mixed-product-info strong { font-size: 16px; }
		.mixed-product-info small { font-weight: 400; color: #6b6b6b; }
		.mixed-quantity { display: flex; align-items: center; gap: 8px; }
		.mixed-quantity .counters { width: 48px; height: 64px; font-size: 20px; padding: 0; border-radius: 8px; }
		.mixed-qty-input { width: 68px; height: 64px; text-align: center; font-size: 18px; border: 1px solid #cfc7bb; border-radius: 8px; -moz-appearance: textfield; }
		.mixed-qty-input::-webkit-outer-spin-button, .mixed-qty-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
		.mixed-qty-input:focus { outline: none; border: 2px solid #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,.25); }
		.mixed-line-total { grid-column: 2; margin: 4px 0 0; text-align: right; font-weight: 700; color: #6b6b6b; }
		.mixed-product-soon { display: block; background: #f3f2ef; border-color: #ece8e1; }
		.mixed-product-soon h3 { display: flex; align-items: center; gap: 12px; margin: 0 0 8px; font-size: 18px; color: #806a50; }
		.mixed-product-soon h3 .statement-status { font-size: 13px; font-weight: 700; color: #5b5b5b; }
		.mixed-product-soon p { margin: 0 0 4px; color: #5b5b5b; }
		.mixed-purchase-footer { border-top: 1px solid #e3ddd3; background: #faf9f7; padding: 16px 24px 12px; }
		.mixed-cart-summary { font-weight: 700; color: #6b6b6b; margin-bottom: 10px; }
		.mixed-totals { margin: 0; }
		.mixed-totals > div { display: flex; justify-content: space-between; margin-bottom: 6px; }
		.mixed-totals dt, .mixed-totals dd { margin: 0; }
		.mixed-totals .mixed-total { margin-top: 10px; font-size: 22px; font-weight: 700; }
		.mixed-checkout { width: 100%; margin-top: 12px; height: 56px; font-size: 16px; }
		.mixed-checkout:disabled { opacity: .55; cursor: not-allowed; }
		.mixed-preview-note { margin: 10px 0 0; text-align: center; font-size: 13px; color: #6b6b6b; }
	</style>

	<script>
		/* SAP Documents: filter toggle + purchase drawer open/close */
		$(function() {
			$('#statement_filter_toggle').on('click', function() {
				var open = $(this).attr('aria-expanded') != 'true';
				$(this).attr('aria-expanded', String(open));
				$('#statement_filter_options').toggleClass('is-open', open);
			});

			var $panel = $('#statement_purchase_panel');
			var $backdrop = $('#statement_purchase_backdrop');
			var purchaseOpener = null;

			function openPurchase(opener) {
				purchaseOpener = opener;
				$panel.add($backdrop).prop('hidden', false);
				$('body').addClass('statement-purchase-open');
				$('#statement_purchase_close').trigger('focus');
			}

			function closePurchase() {
				$panel.add($backdrop).prop('hidden', true);
				$('body').removeClass('statement-purchase-open');
				if (purchaseOpener) $(purchaseOpener).trigger('focus');
			}

			$('.document-statement').on('click', '[data-purchase-open]', function() {
				openPurchase(this);
			});
			$('#statement_purchase_close').on('click', closePurchase);
			$backdrop.on('click', closePurchase);

			$(document).on('keydown', function(e) {
				if ($panel.prop('hidden') !== false || $('#skillmodal').hasClass('show')) return;
				if (e.key === 'Escape') {
					closePurchase();
				} else if (e.key === 'Tab') {
					var $focusable = $panel.find('a, button:not(:disabled), input:not([type=hidden]):not(:disabled), summary').filter(':visible');
					var first = $focusable.first()[0];
					var last = $focusable.last()[0];
					if (e.shiftKey && document.activeElement === first) {
						last.focus();
						e.preventDefault();
					} else if (!e.shiftKey && document.activeElement === last) {
						first.focus();
						e.preventDefault();
					}
				}
			});
		});
	</script>

	<script type="text/javascript">
		/* ===== Declaration ===== */
		var plumberStatus = "<?php echo $plumberstatus; ?>";
		var cpd_mode = '<?php echo $cpd_mode; ?>';

		if (plumberStatus == 1 || plumberStatus == 7 || plumberStatus == 8) {
			$('#updateButton').prop('disabled', false).removeClass('disabledClass');
		} else {
			$('#updateButton').prop('disabled', true).addClass('disabledClass');
		}
		$('#updateButton').on('click', function() {
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . $rootDir . 'plumber/cocstatement/Index/updateCocElectronic'; ?>",
				data: { coc_electronic: 1 },
				success: function() {
					window.location.href = "<?php echo base_url() . $rootDir . 'plumber/sapstatement/index'; ?>?permission=granted";
				}
			});
		});

		/* ===== Mixed order pricing (COC + PSAN in one order) ===== */
		function money2(n) {
			n = parseFloat(n);
			return isNaN(n) ? '0.00' : n.toFixed(2);
		}

		var products = {
			coc:  { input: '#coc_purchase',  price: '#dbcocelectronic', max: '#coc_max',  label: 'COC',  cost: '#coc_cost' },
			psan: { input: '#psan_purchase', price: '#dbpsan',          max: '#psan_max', label: 'PSAN', cost: '#psan_cost' }
		};

		function qty(key) {
			var p = products[key];
			var max = parseInt($(p.max).val(), 10) || 0;
			var v = parseInt($(p.input).val(), 10);
			if (isNaN(v) || v < 0) v = 0;
			if (v > max) v = max;
			return v;
		}

		function maxErrorText(key) {
			var max = $(products[key].max).val();
			if (key == 'coc' && max == '0') {
				return 'Your COC purchase limit has been exceeded. Please contact the PIRB on coc@pirb.co.za / 0861747275 for assistance.';
			}
			return 'You cannot purchase more than ' + max + ' ' + products[key].label + 's at a time. Contact our support for further assistance.';
		}

		function calcOrder() {
			var vat = parseFloat($('#dbvat').val());
			var subtotal = 0;
			var summary = [];
			var units = 0;

			$.each(products, function(key, p) {
				var q = qty(key);
				var max = parseInt($(p.max).val(), 10) || 0;
				var unit = parseFloat($(p.price).val());
				var line = parseFloat(removelastchr(unit * q));
				var lineVat = parseFloat(removelastchr(line * vat / 100));

				$(p.input).val(q);
				$(p.cost).val(line);
				$('[data-line-total="' + key + '"]').text('R' + money2(line + lineVat));

				var $section = $(p.input).closest('.mixed-product');
				$section.find('[data-step="-1"]').toggleClass('disabled', q <= 0);
				$section.find('[data-step="1"]').toggleClass('disabled', q >= max);

				subtotal += line;
				units += q;
				if (q > 0) summary.push(q + ' × ' + p.label);
			});

			var actual = subtotal;
			var discount = 0;
			if (cpd_mode == '1') {
				var pct = parseFloat($('#dbdiscount').val());
				if (pct > 0) {
					discount = parseFloat(removelastchr(subtotal * pct / 100));
					actual = actual - discount;
				}
				$('#discount').val(discount);
				$('.discountprice').text('-R' + money2(discount));
			}

			var vatAmt = parseFloat(removelastchr(actual * vat / 100));
			var total = (actual + vatAmt).toFixed(2);

			$('#subtotal').val(money2(subtotal));
			$('.subtotal_display').text('R' + money2(subtotal));
			$('#vat').val(vatAmt);
			$('.pricevt').text('R' + money2(vatAmt));
			$('#totaldue').val(total);
			$('#totaldue1').val(total);
			$('.total').text('R' + total);
			$('.order-summary').text(summary.length ? summary.join(', ') : 'No documents selected');
			$('#purchase').prop('disabled', units === 0);
			$('.alert-msg').hide();

			return total;
		}

		function getTotal() {
			return calcOrder();
		}

		$(function() {
			$('#skillmodal').modal('hide');
			$('.alert-msg').hide();

			$('.mixed-quantity').on('click', '[data-step]', function() {
				var $input = $(this).siblings('.mixed-qty-input');
				if ($input.prop('disabled')) return;
				var max = parseInt($input.attr('max'), 10) || 0;
				var v = (parseInt($input.val(), 10) || 0) + parseInt($(this).data('step'), 10);
				$input.val(Math.min(max, Math.max(0, v)));
				calcOrder();
			});

			$('.mixed-qty-input').on('input', function() {
				var key = $(this).closest('.mixed-product').data('product');
				var typed = parseInt(this.value, 10);
				var max = parseInt($(products[key].max).val(), 10) || 0;
				calcOrder();
				if (!isNaN(typed) && typed > max) {
					$('.alert-msg').text(maxErrorText(key)).show();
				}
			}).on('blur', function() {
				if (this.value === '') this.value = 0;
				calcOrder();
			});

			if ($('#purchase').length) calcOrder();

			$('#purchase').on('click', function() {
				var total = calcOrder();
				if (parseFloat(total) <= 0) {
					$('.alert-msg').text('Please select at least one document to purchase.').show();
					return false;
				}
				ajaxotp();
				$('#skillmodal').modal('show');
				$('.invalidOTP').hide();
			});

			$('.resend').on('click', ajaxotp);

			$('.verify').on('click', function() {
				ajax('<?php echo base_url() . 'ajax/index/ajaxotpverification'; ?>', { otp: $('#otpnumber').val() }, '', {
					success: function(data) {
						if (data == 0) {
							$('.invalidOTP').show();
							return;
						}
						var customdata = {
							document_type: 'mixed',
							items: {
								coc:  { quantity: qty('coc'),  cost_value: $('#coc_cost').val(),  coc_type: 1 },
								psan: { quantity: qty('psan'), cost_value: $('#psan_cost').val() }
							},
							subtotal: $('#subtotal').val(),
							discount: (cpd_mode == '1') ? $('#discount').val() : 0,
							discountpercentage: (cpd_mode == '1') ? $('#dbdiscount').val() : 0,
							vat: $('#vat').val(),
							total_due: $('#totaldue').val(),
							userid: '<?php echo $userid; ?>'
						};

						if (getTotal() != customdata.total_due) {
							alert('Try Again');
							window.location.href = '<?php echo base_url() . "plumber/sapstatement/index"; ?>';
							return false;
						}
						$('#paymentcustomdata').val(JSON.stringify(customdata));

						/* TODO backend: enable once the mixed-order payment handler exists
						$('.form').prop('action', '<?php echo $this->config->item('paymenturl'); ?>');
						$('.form').submit();
						*/
						$('#skillmodal').modal('hide');
						alert('Purchase preview only. No purchase will be completed.');
					}
				});
			});
		});

		function ajaxotp() {
			ajax('<?php echo base_url() . 'ajax/index/ajaxotp'; ?>', {}, '', {
				success: function(data) {
					if (data != '') {
						$('#sampleOtp').removeClass('displaynone').val(data);
					}
				}
			});
		}

		/******** OTP helpers ********/
		function restrictInput(input) {
			input.value = input.value.replace(/[^0-9]/g, '').substring(0, 1);
		}

		function combineNumbers() {
			var combined = '';
			for (var i = 1; i <= 5; i++) combined += document.getElementById('num' + i).value;
			document.getElementById("otpnumber").value = combined;
			document.querySelector(".invalidOTP").style.display = combined.length === 5 ? "none" : "block";
		}

		function resetInputFields() {
			for (var i = 1; i <= 5; i++) document.getElementById('num' + i).value = '';
			document.getElementById("otpnumber").value = "";
		}

		function cancel() {
			$('#skillmodal').modal('hide');
		}
		$(document).on('click', '.res_close', function() {
			$('#responsemodal').modal('hide');
		});

		function resend() {
			resetInputFields();
		}

		function moveCursor(nextField) {
			document.getElementById(nextField).focus();
		}

		function showOtpFields() {
			resetInputFields();
		}
	</script>

<?php } ?>