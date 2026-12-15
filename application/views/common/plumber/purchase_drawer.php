<!-- Purchase Documents side panel (mixed COC + PSAN + SAP order) -->

<div class="statement-purchase-backdrop" id="statement_purchase_backdrop" hidden></div>
<div class="statement-purchase-panel" id="statement_purchase_panel" role="dialog" aria-modal="true" aria-labelledby="statement_purchase_title" hidden>
    <header class="statement-purchase-header">
        <h2 id="statement_purchase_title">Purchase Documents</h2>
        <button type="button" class="ds-button outline" id="statement_purchase_close">Close</button>
    </header>

    <form class="form mixed-purchase-form" method="post">
        <div class="mixed-purchase-body">
            <div class="purchase-btns" style="display: none;">
                <label class="electronic" id="electronicCOCButton">
                    <input type="radio" name="coc_type1" value="1" autocomplete="off" style="display: none;" checked onclick="toggleElectronicContent()"> Electronic
                </label>
            </div>

            <div class="Permission">
                <div id="result" style="display: none;">
                    <?php if ($electronic_coc_log == 1): ?>
                        <div class="doc-selector">
                            <p class="purchase-intro">Choose your quantities. You can purchase different document types in one order.</p>
                            <div class="mixed-products">
                                <section class="mixed-product count" id="coc_card">
                                    <div class="mixed-product-info">
                                        <h3>COC</h3>
                                        <p>Certificate of Compliance</p>
                                        <strong><span class="coc-unit-price">R<?php echo number_format($coc_price_incl, 2); ?></span> <small>each, incl. VAT</small></strong>
                                        <small class="mixed-limit coc-limit"><?php echo ($coc_counts > 0) ? 'Up to ' . $coc_counts . ' available' : 'Purchase limit reached'; ?></small>
                                    </div>
                                    <div class="mixed-quantity">
                                        <button type="button" class="ds-button outline counters disabled" id="coc_decrease" onclick="changeQty('coc', -1)" aria-label="Decrease COC quantity">&minus;</button>
                                        <span class="countervalue" id="coc_number" aria-live="polite">0</span>
                                        <button type="button" class="ds-button counters" id="coc_increase" onclick="changeQty('coc', 1)" aria-label="Increase COC quantity">+</button>
                                        <input type="number" id="coc_purchase" class="form-control" style="display: none;" min="0" value="0" name="coc_purchase" max="<?php echo $coc_counts; ?>" <?php echo $disabled; ?>>
                                    </div>
                                    <p class="mixed-line-total coc-line-total"></p>
                                </section>

                                <section class="mixed-product count" id="psan_card">
                                    <div class="mixed-product-info">
                                        <h3>PSAN</h3>
                                        <p>PIRB System Assessment Notice</p>
                                        <strong><span class="psan-unit-price">R<?php echo number_format($psan_price_incl, 2); ?></span> <small>each, incl. VAT</small></strong>
                                        <small class="mixed-limit psan-limit">Up to <?php echo $psan_purchase_max; ?> per order</small>
                                    </div>
                                    <div class="mixed-quantity">
                                        <button type="button" class="ds-button outline counters disabled" id="psan_decrease" onclick="changeQty('psan', -1)" aria-label="Decrease PSAN quantity">&minus;</button>
                                        <span class="countervalue" id="psan_number" aria-live="polite">0</span>
                                        <button type="button" class="ds-button counters" id="psan_increase" onclick="changeQty('psan', 1)" aria-label="Increase PSAN quantity">+</button>
                                        <input type="number" id="psan_purchase" class="form-control" style="display: none;" min="0" value="0" name="psan_purchase" max="<?php echo $psan_purchase_max; ?>" <?php echo $disabled; ?>>
                                    </div>
                                    <p class="mixed-line-total psan-line-total"></p>
                                </section>

                                <section class="mixed-product mixed-product-soon">
                                    <h3>SAP <span class="statement-status">Coming soon</span></h3>
                                    <p>Sale of Property</p>
                                    <p>Not yet available to purchase.</p>
                                </section>
                            </div>
                        </div>

                        <details class="mixed-declaration">
                            <summary>You accepted the Declaration on <?php echo $final_date; ?></summary>
                            <p>I Accept and Understand:</p>
                            <ul>
                                <li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.</li>
                                <li>The PIRB's auditing, rectification and disciplinary policies and procedures, and that I fully comply with said policies and procedures. Should I fail to comply with said policies and procedures, it may result in disciplinary action being taken against me, which may include the suspension of my registration with the PIRB.</li>
                                <li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
                                <li>That Electronic Certificates Of Compliance will be electronically Signed via the Audit-IT System.</li>
                            </ul>
                        </details>
                    <?php else: ?>
                        <p class="purchase-intro">Before you can purchase Certificates of Compliance you need to accept the following declaration.</p>
                        <div class="mixed-declaration-accept">
                            <h3>Accept the Declaration</h3>
                            <p>I Accept and Understand:</p>
                            <ul>
                                <li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.</li>
                                <li>The PIRB's auditing, rectification and disciplinary policies and procedures, and that I fully comply with said policies and procedures. Should I fail to comply with said policies and procedures, it may result in disciplinary action being taken against me, which may include the suspension of my registration with the PIRB.</li>
                                <li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
                                <li>That Electronic Certificates Of Compliance will be electronically Signed via the Audit-IT System.</li>
                            </ul>
                            <button type="button" class="ds-button electronic" id="updateButton">I Accept and Understand</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="delivery">
                <h3 id="waitingHeading" class="heading" style="display: none;">Paper COCs are no longer Available</h3>
                <div style="display: none;">
                    <?php echo form_dropdown('delivery_card', $deliverycard, '', ['id' => 'delivery_card', 'class' => 'delivery_card'] + $disabledarray); ?>
                </div>
            </div>

            <div style="display: none;">
                <?php
                if ($electronic_coc_log == 1) {
                    foreach ($coctype as $key => $type) {
                ?>
                        <input type="radio"
                            id="<?php echo $key . '-' . $type; ?>"
                            name="coc_type"
                            value="<?php echo $key; ?>"
                            class="coc_type"
                            onclick="typeclick();"
                            <?php echo $disabled; ?>
                            <?php echo $key === '1' ? 'checked="checked"' : ''; ?>>
                <?php
                    }
                }
                ?>
            </div>

            <div id="nopaper" class="disclaimer" style="display: none;">
                <p>We have begun phasing out paper Certificates of Compliance (COCs) and is moving fully to the digital COC format</p>
                <ul>
                    <li>You will no longer be able to Purchase Paper COCs from the PIRB.</li>
                    <li>Some resellers may still have stock available. Contact your nearest reseller.</li>
                    <li>You will still be able to Log any Paper COCs that you have purchased.</li>
                    <li>You can purchase Electronic COCs by switching to the Electronic View above.</li>
                </ul>
                <button type="button" class="ds-button outline" onclick="window.open('https://www.pirb.co.za/#colophon', '_blank')">Contact the PIRB</button>
            </div>
        </div>

        <footer class="mixed-purchase-footer calculation">
            <div class="mixed-cart-summary order-summary" aria-live="polite"></div>
            <dl class="mixed-totals">
                <div>
                    <dt>Subtotal (excl. VAT)</dt>
                    <dd><span class="doc_cost_display"></span></dd>
                </div>
                <div class="deliverygroupdiv">
                    <dt>Delivery Fee</dt>
                    <dd><span class="deliverycost"></span></dd>
                </div>
                <?php if ($this->settings['cpd_mode'] == '1'): ?>
                    <div>
                        <dt>Discount @ <?php echo $discount; ?>%</dt>
                        <dd><span class="discountprice"></span></dd>
                    </div>
                <?php endif; ?>
                <div>
                    <dt>VAT (<?php echo $VAT; ?>%)</dt>
                    <dd><span class="pricevt"></span></dd>
                </div>
                <div class="mixed-total">
                    <dt>Total</dt>
                    <dd><span class="total"></span></dd>
                </div>
            </dl>
            <p class="alert-msg error_class_1"></p>
            <button type="button" id="purchase" name="purchase" value="purchase" class="ds-button mixed-checkout" onclick="showOtpFields()">Purchase</button>
        </footer>

        <input type="hidden" id="doc_cost" class="pricing" readonly name="doc_cost">
        <input type="hidden" id="coc_cost" class="pricing" readonly name="coc_cost">
        <input type="hidden" id="psan_cost" class="pricing" readonly name="psan_cost">
        <input type="hidden" id="cost_f_delivery" class="price no-border deliveryclass" readonly name="cost_f_delivery">
        <!-- <input type="hidden" name="deliveryclass1" id="deliveryclass1" value="<?php //echo $collectedbypirb ?>">
        <input type="hidden" name="deliveryclass2" id="deliveryclass2" value="<?php// echo $couriour; ?>">
        <input type="hidden" name="deliveryclass3" id="deliveryclass3" value="<?php //echo $postage; ?>"> -->
        <input type="hidden" name="deliveryclass" id="deliveryclass" value="0.00">
        <?php if ($this->settings['cpd_mode'] == '1'): ?>
            <input type="hidden" id="discount" class="price" readonly name="discount">
            <input type="hidden" id="dbdiscount" name="dbdiscount" value="<?php echo $discount; ?>">
            <input type="hidden" id="totalamount" name="totalamount">
            <input type="hidden" id="totalamount" name="total_amt_with">
        <?php endif; ?>
        <input type="hidden" id="vat" class="pricevat" readonly name="vat">
        <input type="hidden" id="totaldue" class="price total_taxes" readonly name="totaldue">
        <input type="hidden" id="dbvat" name="dbvat" value="<?php echo $VAT; ?>">
        <!-- <input type="hidden" id="dbcocpaperwork" name="dbcocpaperwork" value="<?php //echo $cocpaperwork; ?>"> -->
        <input type="hidden" id="dbcocelectronic" name="dbcocelectronic" value="<?php echo $cocelectronic; ?>">
        <input type="hidden" id="dbpsan" name="dbpsan" value="<?php echo $psan_amount; ?>">
        <input type="hidden" id="coc_max" value="<?php echo $coc_counts; ?>">
        <input type="hidden" id="psan_max" value="<?php echo $psan_purchase_max; ?>">

        <!---	Payment	--->
        <input id="merchant_id" name="merchant_id" value="<?php echo $this->config->item('paymentid'); ?>" type="hidden">
        <input id="merchant_key" name="merchant_key" value="<?php echo $this->config->item('paymentkey'); ?>" type="hidden">
        <input id="return_url" name="return_url" value="<?php echo base_url() . 'plumber/documentcenter/index/paymentsuccess'; ?>" type="hidden">
        <input id="cancel_url" name="cancel_url" value="<?php echo base_url() . 'plumber/documentcenter/index/paymentcancel'; ?>" type="hidden">
        <input id="notify_url" name="notify_url" value="<?php echo base_url() . 'plumber/purchasecoc/index/paymentnotify'; ?>" type="hidden">
        <input id="name_first" name="name_first" value="<?php echo $userdata1['name']; ?>" type="hidden">
        <input id="name_last" name="name_last" value="<?php echo $userdata1['surname']; ?>" type="hidden">
        <input id="email_address" name="email_address" value="<?php echo $userdata1['email']; ?>" type="hidden">
        <input type="hidden" id="totaldue1" class="form-control" readonly name="amount">
        <input id="item_name" name="item_name" value="Coc Purchase" type="hidden">
        <input id="item_description" name="item_description" value="coc" type="hidden">
        <input type="hidden" name="custom_str1" id="paymentcustomdata">
        <input type="hidden" name="merchantnumber" id="merchantnumber">
        <input type="hidden" name="permittedcoc" id="permittedcoc" value="<?php echo $coc_purchase_limit; ?>">
        <input type="hidden" name="user_limit" id="user_limit" value="<?php echo $coc_counts; ?>">
    </form>
</div>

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
                                    <h3>Enter OTP Sent to <?php echo "&nbsp;"; ?><?php echo $mobile_phone; ?></h3>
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
                            <input type="hidden" name="skill_id" class="skill_id">
                            <div class="otp_rest">
                                <P class="resent_text"> Didn't receive OTP code?</P> <button type="button" class="btn btn-success resend" onclick="resend()">Resend</button>
                            </div>
                            <div class="otp_buttons">
                                <input type="hidden" name="skill_id" class="skill_id">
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
                    <div class="col-md-12">
                        <div class="form-group"></div>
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


<script>
    
    /* ---------- purchase drawer ---------- */
    /* A plain panel rather than <dialog>, so the bootstrap OTP modal can open above it */
    var $panel = $('#statement_purchase_panel');
    var $backdrop = $('#statement_purchase_backdrop');
    var purchaseOpener = null;
    /* mode: 'all' starts with one COC and one PSAN; 'coc' / 'psan' (from a section) starts with that type only */
    function openPurchase(opener, mode) {
        mode = (mode === 'coc' || mode === 'psan') ? mode : 'all';
        purchaseOpener = opener;

        if (typeof presetPurchase === 'function') presetPurchase(mode);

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
        openPurchase(this, $(this).attr('data-purchase-open'));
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


    /* removelastchr() is the site helper that truncates to 2 decimals; guard it so empty values never give NaN */
    function trunc(n) {
        var r = parseFloat(removelastchr(n));
        return isNaN(r) ? 0 : r;
    }

    function money2(n) {
        n = parseFloat(n);
        return isNaN(n) ? '0.00' : n.toFixed(2);
    }

    function docQty(doc) {
        return parseInt($(DOCS[doc].input).val(), 10) || 0;
    }

    function docMax(doc) {
        return parseInt($(DOCS[doc].max).val(), 10) || 0;
    }

    function docUnit(doc) {
        return parseFloat($(DOCS[doc].base).val()) || 0;
    }

    /* Price excl. VAT for the quantity chosen */
    function docCost(doc) {
        return trunc(docUnit(doc) * docQty(doc));
    }

    function vatOf(amount) {
        return amount ? trunc(amount * (parseFloat($('#dbvat').val()) || 0) / 100) : 0;
    }

    /* Same VAT truncation as calc(), so the unit price always agrees with the total */
    function docUnitInclVat(doc) {
        var base = docUnit(doc);
        return base + vatOf(base);
    }

    function orderType() {
        var c = docQty('coc') > 0;
        var p = docQty('psan') > 0;
        return (c && p) ? 'mixed' : (p ? 'psan' : 'coc');
    }

    function maxErrorText(doc) {
        var m = docMax(doc);
        if (doc == 'psan') {
            return 'You cannot purchase more than ' + m + ' PSANs at a time. Contact our support for further assistance.';
        }
        if (m == 0) {
            return 'Your purchase limit has been exceeded. Please contact the PIRB on coc@pirb.co.za / 0861747275 for assistance.';
        }
        return 'You cannot purchase more than ' + m + ' COCs. Contact our support for further assistance.';
    }

    /* Unit prices and limits shown on the two cards */
    function refreshDocLabels() {
        $.each(DOCS, function(doc, c) {
            $(c.unit).text('R' + money2(docUnitInclVat(doc)));
        });
        var cocMax = docMax('coc');
        $('.coc-limit').text(cocMax > 0 ? 'Up to ' + cocMax + ' available' : 'Purchase limit reached');
        $('.psan-limit').text('Up to ' + docMax('psan') + ' per order');
    }
    /* =============================================================== */

    $(function() {
        $('.deliverygroupdiv').hide();
        $('#skillmodal').modal('hide');
        coctype1($('.coc_type:checked').val());
        delivery($('.delivery_card').val());

        $('.alert-msg').hide();

        validation(
            '.form', {
                coc_purchase: {
                    required: true,
                },
                delivery_card: {
                    required: true,
                },
                disclaimer: {
                    required: true,
                },
                coc_type: {
                    required: true,
                },
            }, {
                coc_purchase: {
                    required: "Number of COC's You Wish to Purchase field is required.",
                    max: function() {
                        return maxErrorText('coc');
                    }
                },
                delivery_card: {
                    required: "Method of delivery field is required."
                },
                disclaimer: {
                    required: "Disclaimer is required."
                },
                coc_type: {
                    required: "Please Select Your COC Type."
                },
            }
        );

        /* One of each to start; the quantity buttons do the rest */
        refreshDocLabels();
        presetPurchase('all');

        $('#purchase').on('click', function() {
            if (!$('.form').valid()) return false;

            var cocQty = docQty('coc');
            var psanQty = docQty('psan');
            var error = '';

            if (cocQty + psanQty < 1) error = 'Please choose at least one document to purchase.';
            else if (cocQty > docMax('coc')) error = maxErrorText('coc');
            else if (psanQty > docMax('psan')) error = maxErrorText('psan');

            if (error) {
                $('.alert-msg').text(error).show();
                return false;
            }

            ajaxotp();
            $('#skillmodal').modal('show');
            $('.invalidOTP').hide();
        });

        $('.resend').on('click', function() {
            ajaxotp();
        });

        $('.verify').on('click', function() {
            var otpver = $('#otpnumber').val();

            ajax('<?php echo base_url() . 'ajax/index/ajaxotpverification'; ?>', {
                otp: otpver
            }, '', {
                success: function(data) {
                    if (data == 0) {
                        $('.invalidOTP').show();
                    } else {
                        var discountval = ((cpd_mode == '1') ? $('#discount').val() : 0);
                        var discountpercentage = ((cpd_mode == '1') ? $('#dbdiscount').val() : 0);
                        var customdata = {
                            //document_type: orderType(), // 'coc' | 'psan' | 'mixed'
                            coc_quantity: docQty('coc'),
                            psan_quantity: docQty('psan'),
                            coc_type: $('.coc_type:checked').val(),
                            delivery_type: ($('.methodofdelivery').css('display') == 'none') ? 0 : $('#delivery_card').val(),
                            coc_cost_value: $('#coc_cost').val(),
                            psan_cost_value: $('#psan_cost').val(),
                            quantity: docQty('coc') + docQty('psan'),
                            discount: discountval,
                            discountpercentage: discountpercentage,
                            vat: $('#vat').val(),
                            total_due: $('#totaldue').val(),
                            delivery_cost: ($('.deliverygroupdiv').css('display') == 'none') ? 0 : $('#cost_f_delivery').val(),
                            permittedcoc: $('#number_of_purchase_coc').val(),
                            userid: '<?php echo $userid; ?>'
                        };
                        console.log(customdata);

                        if (getTotal() != customdata.total_due) {
                            alert('Try Again');
                            window.location.href = '<?php echo base_url() . "plumber/cocstatement/index"; ?>';
                            return false;
                        }
                        $('#paymentcustomdata').val(JSON.stringify(customdata));

                        $('.form').prop('action', '<?php echo $this->config->item('paymenturl'); ?>');
                        $('.form').submit();
                    }
                }
            })
        });

        $('.coc_type').click(function() {
            coctype1($(this).val());
        });

        $('.delivery_card').change(function() {
            delivery($(this).val());
        });
    });

    function typeclick() {
        var coc_types = $("input[name='coc_type']:checked").val();
        if (coc_types == '1') {
            $('.methodofdelivery').hide();
        } else {
            $('.methodofdelivery').show();
        }
        delivery($('.delivery_card').val());
    }

    function ajaxotp() {
        ajax('<?php echo base_url() . 'ajax/index/ajaxotp'; ?>', {}, '', {
            success: function(data) {
                if (data != '') {
                    $('#sampleOtp').removeClass('displaynone').val(data);
                }
            }
        })
    }

    function calc() {
        var cocCost = docCost('coc');
        var psanCost = docCost('psan');
        var subtotal = cocCost + psanCost;
        var actual_amount = subtotal;
        var discount_amount = 0;

        if (cpd_mode == '1') {
            var discount_percentage = parseFloat($('#dbdiscount').val());
            if (discount_percentage > 0) {
                discount_amount = trunc(cocCost * (discount_percentage / 100)); // discount applies to COCs only
                actual_amount = actual_amount - discount_amount;
            }
            $('#discount').val(discount_amount);
            $('.discountprice').text("-R" + money2(discount_amount));
        }

        var vat1 = vatOf(actual_amount);
        var total = (actual_amount + vat1).toFixed(2);

        $('#coc_cost').val(cocCost);
        $('#psan_cost').val(psanCost);
        $('.doc_cost_display').text("R" + money2(subtotal));
        $('.deliverycost').text("R0.00");
        $('#vat').val(vat1);
        $('.pricevt').text("R" + money2(vat1));
        $('#totaldue').val(total);
        $('.total').text("R" + total);
        $('#totaldue1').val(total);

        /* per-card line totals (incl. VAT, before any discount) and the order summary line */
        $.each(DOCS, function(doc, c) {
            var cost = docCost(doc);
            $(c.line).text("R" + money2(cost + vatOf(cost)));
        });

        var parts = [];
        if (docQty('coc') > 0) parts.push(docQty('coc') + ' × COC');
        if (docQty('psan') > 0) parts.push(docQty('psan') + ' × PSAN');
        $('.order-summary').text(parts.length ? parts.join(' + ') : 'No documents selected');
    }

    function modifycost() {
        var type = orderType();
        $('#item_name').val(type == 'psan' ? 'PSAN Purchase' : (type == 'mixed' ? 'COC and PSAN Purchase' : 'Coc Purchase'));
        $('#item_description').val(type == 'mixed' ? 'coc and psan' : type);
        calc();
    }

    function delivery(value) {
        $('.deliveryclass').val($('#deliveryclass' + value).val());
        value = value === "" ? "0" : value;
        modifycost();
    }

    /* Recomputed from the database prices (not the displayed totals) and compared with the total before payment */
    function getTotal() {
        var cocVal = docCost('coc');
        var actual_amount = cocVal + docCost('psan');
        if (cpd_mode == '1') {
            var discount_percentage = parseFloat($('#dbdiscount').val());
            if (discount_percentage > 0) {
                actual_amount = actual_amount - trunc(cocVal * (discount_percentage / 100)); // discount applies to COCs only
            }
        }
        return (actual_amount + vatOf(actual_amount)).toFixed(2);
    }

    /******** quantity controls (one counter per document type) ********/
    function setQty(doc, q) {
        var c = DOCS[doc];
        var max = docMax(doc);
        q = Math.max(0, Math.min(parseInt(q, 10) || 0, max));
        $(c.input).val(q);
        $(c.num).text(q);
        $(c.dec).toggleClass('disabled', q <= 0);
        $(c.inc).toggleClass('disabled', q >= max);
        $(c.card).toggleClass('is-empty', q <= 0);
        $('.alert-msg').hide();
        modifycost();
    }

    function changeQty(doc, delta) {
        setQty(doc, docQty(doc) + delta);
    }

    /* "Purchase Documents" starts with one of each; a section button starts with one of that type only */
    function presetPurchase(mode) {
        if (mode !== 'coc' && mode !== 'psan') {
            setQty('coc', 0);
            setQty('psan', 0);
        } else {
            setQty('coc', (mode !== 'psan' && docMax('coc') > 0) ? 1 : 0);
            setQty('psan', (mode !== 'coc' && docMax('psan') > 0) ? 1 : 0);
        }

    }

     /******** OTP helpers ********/
    function restrictInput(input) {
        input.value = input.value.replace(/[^0-9]/g, '').substring(0, 1);
    }

    function combineNumbers() {
        var num1 = document.getElementById("num1").value;
        var num2 = document.getElementById("num2").value;
        var num3 = document.getElementById("num3").value;
        var num4 = document.getElementById("num4").value;
        var num5 = document.getElementById("num5").value;

        var combinedNumbers = num1 + num2 + num3 + num4 + num5;
        document.getElementById("otpnumber").value = combinedNumbers;

        if (combinedNumbers.length === 5) {
            document.querySelector(".invalidOTP").style.display = "none";
        } else {
            document.querySelector(".invalidOTP").style.display = "block";
        }
    }

    function resetInputFields() {
        document.getElementById("num1").value = "";
        document.getElementById("num2").value = "";
        document.getElementById("num3").value = "";
        document.getElementById("num4").value = "";
        document.getElementById("num5").value = "";
        document.getElementById("otpnumber").value = "";
    }

    function cancel() {
        $('#skillmodal').modal('hide');
    }
    $(document).on('click', '.res_close', function() {
        $('#responsemodal').modal('hide');
    })

    function resend() {
        resetInputFields();
    }

    function moveCursor(nextField) {
        var nextInput = document.getElementById(nextField);
        nextInput.focus();
    }

    function showOtpFields() {
        resetInputFields();
    }

    $(document).ready(function() {
        typeclick();
        coctype1(1);
    });

</script>