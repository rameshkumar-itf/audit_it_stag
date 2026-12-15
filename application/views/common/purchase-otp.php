<?php
/* 20-11-2026: one-time code before purchasing COCs / PSANs. Same popup and steps as Log COC (#otpmodal.coc-otp-modal,
 * styled in htmltemplate/css/custom.css): choose email or SMS -> enter the code -> Verify & pay.
 * Used by the purchase drawer on Document Centre, COC Documents, PSAN Statements and SAP Statements.
 * Data: $userdata (getUserDetails). The page opens it with purchaseOtp.open() and must define window.purchaseSubmit(),
 * which builds the PayFast order and submits the form (returns false when it does not). */
$purchaseOtpEmail 	= trim((string) ($userdata['email'] ?? ''));
$purchaseOtpDigits 	= preg_replace('/\D/', '', (string) ($userdata['mobile_phone'] ?? ''));
$purchaseOtpEmailMasked 	= filter_var($purchaseOtpEmail, FILTER_VALIDATE_EMAIL) ? substr($purchaseOtpEmail, 0, 1) . '******' . substr($purchaseOtpEmail, strrpos($purchaseOtpEmail, '@')) : '';
$purchaseOtpMobileMasked 	= strlen($purchaseOtpDigits) >= 7 ? substr($purchaseOtpDigits, 0, 3) . ' *** ' . substr($purchaseOtpDigits, -4) : '';
?>
<div class="modal fade coc-otp-modal" id="otpmodal" tabindex="-1" role="dialog" aria-labelledby="otpmodalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <header class="coc-otp-head">
                    <h2 id="otpmodalLabel">Verify and purchase</h2>
                    <button type="button" class="coc-otp-close otpclose" aria-label="Close">&times;</button>
                </header>
                <div class="coc-otp-body" data-otp-body></div>
            </div>
        </div>
    </div>
</div>
<script>
    var purchaseOtp = (function($) {
        var busy = false,
            method = '',
            emailMasked = <?php echo json_encode($purchaseOtpEmailMasked); ?>,
            mobileMasked = <?php echo json_encode($purchaseOtpMobileMasked); ?>,
            $modal = $('#otpmodal'),
            $body = $modal.find('[data-otp-body]');

        function esc(value) {
            return $('<div>').text(value == null ? '' : String(value)).html();
        }

        /* The order and amount from the "Confirm purchase" step */
        function summary() {
            var html = $.trim($('#purchase_confirm_summary').html() || '');
            return html ? '<p class="purchase-otp-summary">' + html + '</p>' : '';
        }

        function error(text) {
            $body.find('[data-otp-error]').text(text || '');
        }

        /* Step 1: where to send the code (registered plumber email or mobile; WhatsApp later) */
        function choose() {
            var first = (method === 'email' && emailMasked) || (method === 'sms' && mobileMasked) ? method : (emailMasked ? 'email' : (mobileMasked ? 'sms' : ''));

            function option(value, label, masked) {
                return '<label class="issue-delivery-option' + (masked ? '' : ' is-disabled') + '"><input type="radio" name="issue-delivery" value="' + value + '"' + (value === first ? ' checked' : '') + (masked ? '' : ' disabled') + '><span>' + label + (masked ? ' · ' + esc(masked) : ' · not on your profile') + '</span></label>';
            }

            $body.html(summary() +
                '<p>Choose where to receive your one-time code using your registered plumber contact details.</p>' +
                '<fieldset class="issue-delivery"><legend>Delivery method</legend>' +
                option('email', 'Email', emailMasked) +
                option('sms', 'SMS', mobileMasked) +
                '<label class="issue-delivery-option is-disabled"><input type="radio" name="issue-delivery" value="whatsapp" disabled><span>WhatsApp</span><small class="issue-delivery-soon">Coming soon</small></label>' +
                '</fieldset>' +
                (first ? '' : '<p role="alert">No registered email address or mobile number was found on your profile. Update your profile, then try again.</p>') +
                '<p role="alert" data-otp-error></p><button type="button" class="ds-button" data-otp-send' + (first ? '' : ' disabled') + '>Send code</button>');
        }

        /* The code goes only to the chosen method */
        function send(resend) {
            if (busy) return;
            if (!resend) method = $body.find('[name=issue-delivery]:checked').val() || '';
            if (!method) return error('Choose where to receive the code.');

            busy = true;
            error('');
            $body.find('[data-otp-send], [data-otp-resend]').prop('disabled', true);

            $.ajax({
                url: '<?php echo base_url() . 'ajax/index/ajaxpurchasecode'; ?>',
                type: 'post',
                dataType: 'json',
                data: { method: method }
            }).done(function(res) {
                busy = false;
                if (!res || !res.status) {
                    $body.find('[data-otp-send], [data-otp-resend]').prop('disabled', false);
                    return error((res && res.message) || 'The code could not be sent. Try again.');
                }
                enter(res.sample || '', resend, res.sentto || '');
            }).fail(function() {
                busy = false;
                $body.find('[data-otp-send], [data-otp-resend]').prop('disabled', false);
                error('The code could not be sent. Try again.');
            });
        }

        /* Step 2: enter the code */
        function enter(sample, resend, sentto) {
            var to = (method === 'email' ? 'email ' : 'SMS ') + esc(sentto);
            $body.html(summary() +
                '<p>Verify your code to continue to payment.</p>' +
                '<p role="status">' + (resend ? 'A new code was sent to ' : 'Code sent to ') + to + '.</p>' +
                (/^\d+$/.test(sample) ? '<p class="issue-otp-demo">Test mode: use code <strong>' + esc(sample) + '</strong>.</p>' : '') +
                '<label class="issue-otp-code"><span>One-time code</span><input type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="5" pattern="[0-9]{5}" data-otp-code></label><p role="alert" data-otp-error></p>' +
                '<div class="issue-otp-actions"><button type="button" class="ds-button outline" data-otp-change>Change delivery method</button><button type="button" class="ds-button outline" data-otp-resend>Resend code</button><button type="button" class="ds-button" data-otp-verify disabled>Verify &amp; pay</button></div>');
            $body.find('[data-otp-code]').trigger('focus');
        }

        function codeOk() {
            return /^\d{5}$/.test($body.find('[data-otp-code]').val() || '');
        }

        /* Checked by ajaxotpverification, then the page sends the order to PayFast (window.purchaseSubmit) */
        function verify() {
            if (busy || !codeOk()) return;
            busy = true;
            var $verify = $body.find('[data-otp-verify]').prop('disabled', true).text('Checking…');
            error('');

            function failed(text) {
                busy = false;
                $verify.prop('disabled', !codeOk()).html('Verify &amp; pay');
                error(text);
                $body.find('[data-otp-code]').trigger('focus');
            }

            $.ajax({
                url: '<?php echo base_url() . 'ajax/index/ajaxotpverification'; ?>',
                type: 'post',
                data: { otp: $body.find('[data-otp-code]').val() }
            }).done(function(data) {
                if ($.trim(String(data)) !== '1') return failed('The code is incorrect. Check it and try again.');
                $verify.text('Opening payment…');
                $body.find('button').prop('disabled', true);
                /* purchaseSubmit returns false when the order is not sent (it shows its own message) */
                if (typeof window.purchaseSubmit !== 'function' || window.purchaseSubmit() === false) {
                    busy = false;
                    $modal.modal('hide');
                }
            }).fail(function() {
                failed('The code could not be checked. Check your connection and try again.');
            });
        }

        $(document).on('click', '#otpmodal [data-otp-send]', function() { send(false); });
        $(document).on('click', '#otpmodal [data-otp-resend]', function() { send(true); });
        $(document).on('click', '#otpmodal [data-otp-change]', function() { if (!busy) choose(); });
        $(document).on('click', '#otpmodal [data-otp-verify]', verify);
        $(document).on('input', '#otpmodal [data-otp-code]', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 5);
            $body.find('[data-otp-verify]').prop('disabled', !codeOk());
            error('');
        });
        $(document).on('keydown', '#otpmodal [data-otp-code]', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                verify();
            }
        });
        $(document).on('click', '#otpmodal .otpclose', function() {
            if (!busy) $modal.modal('hide');
        });
        /* While the code is checked or the payment opens, the popup stays open */
        $modal.on('hide.bs.modal', function(e) {
            if (busy) e.preventDefault();
        });

        return {
            open: function() {
                busy = false;
                choose();
                $modal.modal('show');
            }
        };
    })(jQuery);
</script>
