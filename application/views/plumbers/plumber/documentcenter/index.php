<?php

$deliveryValue              = 0;

$rootDir = '';
$plumberstatus              = $userdata1['plumberstatus'];

if (in_array($plumberstatus, $this->config->item('psidconfig'))) {
    $psidconfig              = '1';
} else {
    $psidconfig              = '0';
}

$designation             = isset($userdata1['designation']) ? $userdata1['designation'] : 0;
$mobile_phone              = $userdata1['mobile_phone'];
$userid                      = $userdata1['id'];
$log_coc                  = $logcoc;

$VAT                      = $settings["vat_percentage"];
$coc_purchase_limit        = $userdata1["coc_purchase_limit"] == '' ? '0' : $userdata1["coc_purchase_limit"];
$electronic_coc_log        = $userdata1["coc_electronic"];

$cocelectronic              = $cocelectronic["amount"] ?? 0;
// $postage                  = $postage["amount"];
// $couriour                  = $couriour["amount"];
// $collectedbypirb          = $collectedbypirb["amount"];
$admin_allot              = isset($userorderstock) ? $userorderstock : '';

if (empty($coc_count))
    $coc_count['count']  = 0;
if (($admin_allot + $log_coc) - $coc_purchase_limit != $coc_count['count']) {
    $coc_count['count']      = "";
    $missing_count = $coc_purchase_limit - ($admin_allot + $log_coc);
    $coc_count['count']      = abs($missing_count);
}

$coc_counts              = $coc_count['count'] == '' ? '0' : $coc_count['count'];
$regno                      = $userdata1['registration_no'];
if ($regno == '') {
    $disabled                  = 'disabled="disabled"';
    $disabledarray              = ['disabled' => 'disabled'];
} else {
    $disabled                  = '';
    $disabledarray              = [];
}

$discount                = (($this->settings['cpd_mode'] == '1') ? $reward['coc_discount'] : '');


/* PSAN (PIRB System Assessment Notice) on 27-10-2026*/
$allow_psan        = isset($userdata1['allow_psan']) ? $userdata1['allow_psan'] : '0';
$psan_amount       = (isset($psan['amount']) && $psan['amount'] !== '') ? $psan['amount'] : '0';
$psan_purchase_max = isset($psan_purchase_max) ? (int) $psan_purchase_max : 50;

// VAT-inclusive prices shown on the selector cards
$coc_price_incl    = round($cocelectronic * (1 + $VAT / 100), 2);
$psan_price_incl   = round($psan_amount * (1 + $VAT / 100), 2);

$declared_date = !empty($userdata1['declared_at']) ? $userdata1['declared_at'] : '';
$first_electronic_date = !empty($first_electronic['created_at']) ? $first_electronic['created_at'] : '';

if (!empty($declared_date)) {
    $final_date = date("d/m/Y", strtotime($declared_date));
} elseif (!empty($first_electronic_date)) {
    $final_date = date("d/m/Y", strtotime($first_electronic_date));
} else {
    $final_date = '';
}



/* Document Centre design 02-11-2026 (COC + PSAN + SAP) */
$can_purchase = in_array($designation, ['4', '6']);
$tab_counts   = isset($coc_tab_counts) ? $coc_tab_counts : ['all' => 0, 'ready' => 0, 'logged' => 0, 'saved' => 0];
$psan_tab_counts = isset($psan_tab_counts) ? $psan_tab_counts : ['all' => 0, 'available' => 0, 'issued' => 0, 'linked' => 0];

$plumber_status = array(3, 4, 5);

?>

<?php echo $notification; ?>

<div class="document-statement statement-brown-filters" data-document-view="documents">
    <header class="statement-heading">
        <h1>Document Centre</h1>
        <p>View your documents, continue a COC or purchase more.</p>
        <?php if ($can_purchase) { ?>
            <button type="button" class="ds-button statement-purchase-launch" data-purchase-open="all">Purchase Documents</button>
        <?php } ?>
    </header>

    <form class="ds-card statement-filters" aria-label="Document filters" onsubmit="return false;">
        <label class="statement-search">Search documents
            <input type="search" id="statement_search" placeholder="Document no., owner or address">
        </label>
        <button type="button" class="ds-button outline statement-filter-toggle" id="statement_filter_toggle" aria-expanded="true" aria-controls="statement_filter_options">Filters</button>
        <div class="statement-filter-options is-open" id="statement_filter_options">
            <label>Document type
                <select id="statement_doctype">
                    <option value="all">All document types</option>
                    <option value="coc">COC</option>
                    <option value="psan">PSAN</option>
                    <option value="sap">SAP</option>
                </select>
            </label>
            <label>Status
                <select id="statement_status">
                    <option value="all">All statuses</option>
                    <option value="ready" data-docs="coc">Available to Log</option>
                    <option value="available" data-docs="coc">Unlogged COC / Available</option>
                    <option value="saved" data-docs="coc">Allocated to Customer</option>
                    <option value="logged" data-docs="coc">Logged</option>
                    <option value="cancelled" data-docs="coc">Cancelled</option>
                    <option value="expired" data-docs="coc">Expired</option>
                    <option value="psan_available" data-docs="psan">Available PSAN</option>
                    <option value="issued" data-docs="psan">Issued PSAN</option>
                </select>
            </label>
            <label>From date
                <input type="date" id="statement_from">
            </label>
            <label>To date
                <input type="date" id="statement_to">
            </label>
            <button type="button" class="ds-button outline" id="statement_clear">Clear filters</button>
        </div>
    </form>

    <!-- ================= COC ================= -->
    <section class="ds-card document-section" data-statement-section="coc">
        <header class="document-section-header">
            <div class="document-identity">
                <svg class="document-icon" width="30" height="30" viewBox="0 0 24 20" aria-hidden="true">
                    <use href="#cocStatementIcon" fill="#416781"></use>
                </svg>
                <div class="document-identity-copy">
                    <h2>
                        <button type="button" class="document-view-title" data-statement-toggle aria-controls="coc_records" aria-expanded="true">COC</button>
                        <a class="document-about-link" href="https://www.pirb.co.za/" target="_blank" rel="noopener noreferrer" aria-label="About COC (opens in a new tab)" title="About COC"><span aria-hidden="true">i</span></a>
                    </h2>
                    <p>Certificate of Compliance</p>
                    <div class="document-metrics">
                        <button type="button" class="statement-metric" data-metric-status="all" aria-pressed="true"><span>All</span><strong><?php echo $tab_counts['all']; ?></strong></button>
                        <button type="button" class="statement-metric" data-metric-status="ready" aria-pressed="false"><span>Available</span><strong><?php echo $tab_counts['ready']; ?></strong></button>
                        <button type="button" class="statement-metric" data-metric-status="logged" aria-pressed="false"><span>Logged</span><strong><?php echo $tab_counts['logged']; ?></strong></button>
                        <button type="button" class="statement-metric" data-metric-status="saved" aria-pressed="false"><span>Allocated</span><strong><?php echo $tab_counts['saved']; ?></strong></button>
                    </div>
                </div>
                <div class="document-actions">
                    <button type="button" class="ds-button outline statement-expand" data-statement-toggle aria-controls="coc_records" aria-expanded="true">Hide COCs ▴</button>
                    <?php if ($can_purchase) { ?>
                        <button type="button" class="ds-button statement-section-purchase" data-purchase-open="coc">Purchase COCs</button>
                    <?php } ?>
                </div>
            </div>
        </header>

        <div class="statement-records" id="coc_records">
            <h3 class="statement-results-heading" tabindex="-1">COC documents</h3>
            <div class="table-scroll">
                <table class="table datatables" id="coc_table">
                    <thead>
                        <tr>
                            <th>Document No</th>
                            <th>Status</th>
                            <th>Owner &amp; Location</th>
                            <th>Date Logged/Allocated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <div class="statement-mobile-cards"></div>
        </div>
    </section>

    <!-- ================= PSAN ================= -->
    <section class="ds-card document-section" data-statement-section="psan">
        <header class="document-section-header">
            <div class="document-identity">
                <svg class="document-icon" width="30" height="30" viewBox="0 0 24 20" aria-hidden="true">
                    <use href="#cocStatementIcon" fill="#416781"></use>
                </svg>
                <div class="document-identity-copy">
                    <h2>
                        <button type="button" class="document-view-title" data-statement-toggle aria-controls="psan_records" aria-expanded="true">PSAN</button>
                        <a class="document-about-link" href="https://www.pirb.co.za/" target="_blank" rel="noopener noreferrer" aria-label="About PSAN (opens in a new tab)" title="About PSAN"><span aria-hidden="true">i</span></a>
                    </h2>
                    <p>PIRB System Assessment Notice</p>
                    <div class="document-metrics">
                        <button type="button" class="statement-metric" data-metric-status="all" aria-pressed="true"><span>All</span><strong><?php echo $psan_tab_counts['all']; ?></strong></button>
                        <button type="button" class="statement-metric" data-metric-status="psan_available" aria-pressed="false"><span>Available</span><strong><?php echo $psan_tab_counts['available']; ?></strong></button>
                        <button type="button" class="statement-metric" data-metric-status="issued" aria-pressed="false"><span>Issued</span><strong><?php echo $psan_tab_counts['issued']; ?></strong></button>
                        <button type="button" class="statement-metric" data-metric-status="linked" aria-pressed="false"><span>Linked to COC</span><strong><?php echo $psan_tab_counts['linked']; ?></strong></button>
                    </div>
                </div>
                <div class="document-actions">
                    <button type="button" class="ds-button outline statement-expand" data-statement-toggle aria-controls="psan_records" aria-expanded="true">Hide PSANs ▴</button>
                    <?php if ($can_purchase) { ?>
                        <button type="button" class="ds-button statement-section-purchase" data-purchase-open="psan">Purchase PSANs</button>
                    <?php } ?>
                </div>
            </div>
        </header>

        <div class="statement-records" id="psan_records">
            <h3 class="statement-results-heading" tabindex="-1">PSAN documents</h3>
            <div class="table-scroll">
                <table class="table datatables" id="psan_table">
                    <thead>
                        <tr>
                            <th>Document No</th>
                            <th>Status</th>
                            <th>Owner &amp; Location</th>
                            <th>Assessment Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <div class="statement-mobile-cards"></div>
        </div>
    </section>

    <!-- ================= SAP (coming soon) ================= -->
    <section class="ds-card document-section is-coming-soon" data-statement-section="sap">
        <header class="document-section-header">
            <div class="document-identity">
                <svg class="document-icon" width="30" height="30" viewBox="0 0 24 20" aria-hidden="true">
                    <use href="#cocStatementIcon" fill="#416781"></use>
                </svg>
                <div class="document-identity-copy">
                    <h2>SAP <span class="statement-status">Coming soon</span></h2>
                    <p>Sale of Property</p>
                </div>
            </div>
        </header>
        <div class="coming-soon-copy">
            <p><strong>Watch this space!</strong> An exciting new PIRB Sale of Property feature is launching in early 2027.</p>
            <p>You will find the new feature here in Document Centre. More details will be shared closer to launch.</p>
        </div>
    </section>

    <?php if ($can_purchase) { ?>
        <button type="button" class="ds-button statement-mobile-purchase" data-purchase-open="all">Purchase Documents</button>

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
                                                <input type="text" class="countervalue" id="coc_number" data-doc="coc" value="0" inputmode="numeric" pattern="[0-9]*" maxlength="5" autocomplete="off" aria-label="COC quantity" <?php echo $disabled; ?>>
                                                <button type="button" class="ds-button counters" id="coc_increase" onclick="changeQty('coc', 1)" aria-label="Increase COC quantity">+</button>
                                                <input type="number" id="coc_purchase" class="form-control" style="display: none;" min="0" value="0" name="coc_purchase" max="<?php echo $coc_counts; ?>" <?php echo $disabled; ?>>
                                            </div>
                                            <p class="mixed-line-total coc-line-total"></p>
                                        </section>

                                        <?php if($allow_psan){ ?>
                                            <section class="mixed-product count" id="psan_card">
                                                <div class="mixed-product-info">
                                                    <h3>PSAN</h3>
                                                    <p>PIRB System Assessment Notice</p>
                                                    <strong><span class="psan-unit-price">R<?php echo number_format($psan_price_incl, 2); ?></span> <small>each, incl. VAT</small></strong>
                                                    <small class="mixed-limit psan-limit">Up to <?php echo $psan_purchase_max; ?> per order</small>
                                                </div>
                                                <div class="mixed-quantity">
                                                    <button type="button" class="ds-button outline counters disabled" id="psan_decrease" onclick="changeQty('psan', -1)" aria-label="Decrease PSAN quantity">&minus;</button>
                                                    <input type="text" class="countervalue" id="psan_number" data-doc="psan" value="0" inputmode="numeric" pattern="[0-9]*" maxlength="5" autocomplete="off" aria-label="PSAN quantity" <?php echo $disabled; ?>>
                                                    <button type="button" class="ds-button counters" id="psan_increase" onclick="changeQty('psan', 1)" aria-label="Increase PSAN quantity">+</button>
                                                    <input type="number" id="psan_purchase" class="form-control" style="display: none;" min="0" value="0" name="psan_purchase" max="<?php echo $psan_purchase_max; ?>" <?php echo $disabled; ?>>
                                                </div>
                                                <p class="mixed-line-total psan-line-total"></p>
                                            </section>
                                        <?php }else{ ?>
                                                <section class="mixed-product mixed-product-soon" id="psan_card">
                                                    <h3>PSAN <span class="statement-status">Locked</span></h3>
                                                    <p>PIRB System Assessment Notice</p>
                                                    <p>Complete the mandatory PSAN course in the Learning Hub to unlock PSAN purchases.</p>
                                                </section>
                                        <?php } ?>

                                        <section class="mixed-product mixed-product-soon">
                                            <h3>SAP <span class="statement-status">Coming soon</span></h3>
                                            <p>Sale of Property</p>
                                            <p>Not yet available to purchase.</p>
                                        </section>
                                    </div>
                                </div>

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
                            <?php /* Shown only when there is a discount (COCs only, so PSAN-only orders hide it) */ ?>
                            <div class="discount-row">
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
                    <button type="button" id="purchase" name="purchase" value="purchase" class="ds-button mixed-checkout">Purchase</button>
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
                <input id="m_payment_id" name="m_payment_id" value="" type="hidden"><!-- [07-12-2026] PayFast log reference -->
                <input type="hidden" id="totaldue1" class="form-control" readonly name="amount">
                <input id="signature" name="signature" value="" type="hidden"><!-- [07-12-2026] PayFast signature, filled by purchaseSubmit -->
                <input id="item_name" name="item_name" value="Coc Purchase" type="hidden">
                <input id="item_description" name="item_description" value="coc" type="hidden">
                <input type="hidden" name="custom_str1" id="paymentcustomdata">
                <input type="hidden" name="merchantnumber" id="merchantnumber">
                <input type="hidden" name="permittedcoc" id="permittedcoc" value="<?php echo $coc_purchase_limit; ?>">
                <input type="hidden" name="user_limit" id="user_limit" value="<?php echo $coc_counts; ?>">
            </form>
        </div>

        <!-- Purchase declaration 10-11-2026: shown after Purchase, before the OTP -->
        <div class="purchase-confirm-backdrop" id="purchase_confirm_backdrop" hidden></div>
        <div class="purchase-confirm" id="purchase_confirm" role="dialog" aria-modal="true" aria-labelledby="purchase_confirm_title" hidden>
            <header class="purchase-confirm-header">
                <h2 id="purchase_confirm_title">Confirm purchase</h2>
                <button type="button" class="ds-button outline" id="purchase_confirm_back">Back</button>
            </header>
            <div class="purchase-confirm-body">
                <p class="purchase-confirm-summary" id="purchase_confirm_summary"></p>
                <h3>Purchase declaration</h3>
                <p>By selecting Confirm purchase and proceeding with the purchase, I confirm that I have read, understood and accept the purchase declaration below.</p>
                <ul>
                    <li>That all plumbing work undertaken by me shall, in all aspects, comply with the requirements of the regulations and laws as defined by the Compulsory National Standards and Local By-Laws for plumbing practices.</li>
                    <li>The PIRB's auditing, rectification and disciplinary policies and procedures, and that I fully comply with said policies and procedures. Should I fail to comply with said policies and procedures, it may result in disciplinary action being taken against me, which may include the suspension of my registration with the PIRB.</li>
                    <li>That, as a professional Plumber, I will abide by the PIRB’s Code of Conduct.</li>
                    <li>That Electronic Certificates Of Compliance will be electronically Signed via the Audit-IT System.</li>
                </ul>
            </div>
            <footer class="purchase-confirm-footer">
                <button type="button" class="ds-button" id="purchase_confirm_ok">Confirm purchase</button>
            </footer>
        </div>
        <?php echo $this->load->view('common/purchase-otp', ['userdata' => $userdata], true); /* 20-11-2026 purchase code popup */ ?>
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

<style>
    .statement-linked-coc { display: block; margin-top: 2px; font-size: 11px; font-weight: 600; color: #806a50; }
</style>

<script>
    /* Document Centre design 02-11-2026: COC + PSAN tables, filters, mobile cards and purchase drawer */
    $(function() {
        var canPurchase = <?php echo $can_purchase ? 'true' : 'false'; ?>;
        var $docType = $('#statement_doctype');
        var $status = $('#statement_status');
        var $from = $('#statement_from');
        var $to = $('#statement_to');
        var $search = $('#statement_search');
        var searchTimer;

        var paperIcon = '<span class="statement-paper-icon" role="img" aria-label="Paper COC" title="Paper COC"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M5 2.5h6.5L16 7v10.5H5z"/><path d="M11 2.5V7h5M7.5 10h6M7.5 13h6"/></svg></span>';

        /* One config per document type. Add a section here (plus its markup) to support another. */
        var sections = {
            coc: {
                label: 'COC',
                noun: 'COCs',
                total: <?php echo (int) $tab_counts['all']; ?>,
                statusParam: 'cocstatus',
                statusMap: {
                    ready: ['4', '5'],
                    available: ['4'],
                    saved: ['5'],
                    logged: ['2'],
                    cancelled: ['7'],
                    expired: ['10']
                },
                noStock: ['ready', 'available'],
                noStockText: 'You have no COCs available to log.',
                dateHeading: 'Logged/Allocated',
                number: function(row) {
                    return '<span class="statement-document-number">' + row.cocno + (row.is_paper ? paperIcon : '') + '</span>';
                }
            },
            psan: {
                label: 'PSAN',
                noun: 'PSANs',
                total: <?php echo (int) $psan_tab_counts['all']; ?>,
                statusParam: 'psanstatus',
                statusMap: {
                    psan_available: ['available'],
                    issued: ['issued'],
                    linked: ['linked']
                },
                noStock: ['psan_available'],
                noStockText: 'You have no PSANs available.',
                dateHeading: 'Assessment Date',
                number: function(row) {
                    var linked = row.linked_coc ? '<span class="statement-linked-coc" title="Linked to ' + row.linked_coc + '">' + row.linked_coc + '</span>' : '';
                    return '<span class="statement-document-number">' + row.psanno + linked + '</span>';
                }
            }
        };

        $.each(sections, function(key, s) {
            s.key = key;
            s.metric = 'all'; // selected metric button for this section
            s.$section = $('[data-statement-section="' + key + '"]');
            s.$table = $('#' + key + '_table');
            s.$records = $('#' + key + '_records');
            s.$cards = s.$records.find('.statement-mobile-cards');
        });

        function statusMarkup(row) {
            return '<span class="statement-status ' + row.status_class + '">' + row.status_label + '</span>';
        }

        function ownerMarkup(row) {
            return '<div class="statement-owner-location"><strong>' + row.owner + '</strong><span>' + row.location + '</span></div>';
        }

        function cardMarkup(s, row) {
            return '<article class="statement-document-card">' +
                '<header><h3>' + s.number(row) + '</h3>' + statusMarkup(row) + '</header>' +
                '<div class="statement-card-owner"><span class="statement-owner-label">Owner &amp; Location</span>' + ownerMarkup(row) + '</div>' +
                '<dl><div><dt>' + s.dateHeading + '</dt><dd>' + row.date_display + '</dd></div></dl>' +
                (row.has_action ? row.action : '<p class="statement-unavailable">' + row.status_label + ' — unavailable</p>') +
                '</article>';
        }

        /* A metric button wins over the global Status select; clicking a metric resets the select */
        function effectiveStatus(s) {
            return s.metric !== 'all' ? s.metric : $status.val();
        }

        function statusLabel(s) {
            if (s.metric !== 'all') return $.trim(s.$section.find('.statement-metric[data-metric-status="' + s.metric + '"] span').text());
            if ($status.val() !== 'all') return $.trim($status.find('option:selected').text());
            return '';
        }

        function emptyMarkup(s) {
            var eff = effectiveStatus(s);
            var onlyStatus = !$search.val() && !$from.val() && !$to.val();
            var noDocuments = s.total == 0;
            var noStock = onlyStatus && $.inArray(eff, s.noStock) > -1;
            var message = noDocuments ? 'You have no ' + s.label + ' documents yet.' : (noStock ? s.noStockText : 'No ' + s.label + ' documents match your filters.');
            var button = '';

            if (noDocuments || noStock) {
                if (canPurchase) button = '<button type="button" class="ds-button" data-purchase-open="' + s.key + '">Purchase ' + s.noun + '</button>';
            } else {
                button = '<button type="button" class="ds-button outline" data-statement-show-all>Show all documents</button>';
            }
            return '<div class="statement-empty-state"><p>' + message + '</p>' + button + '</div>';
        }

        /* Is a section shown for the current document type + status filters? */
        function sectionVisible(key) {
            var type = $docType.val();
            if (type !== 'all' && type !== key) return false;
            var docs = $status.find('option:selected').attr('data-docs');
            return !docs || (' ' + docs + ' ').indexOf(' ' + key + ' ') > -1;
        }

        /* Disable statuses that do not exist for the chosen document type */
        function syncStatusOptions() {
            var type = $docType.val();
            $status.find('option[data-docs]').each(function() {
                var ok = type === 'all' || (' ' + $(this).attr('data-docs') + ' ').indexOf(' ' + type + ' ') > -1;
                $(this).prop('disabled', !ok);
            });
            if ($status.find('option:selected').prop('disabled')) $status.val('all');
        }

        function refresh(reloadData) {
            syncStatusOptions();

            var statusSet = $status.val() !== 'all';
            var count = ($docType.val() !== 'all' ? 1 : 0) + (statusSet ? 1 : 0) + ($from.val() ? 1 : 0) + ($to.val() ? 1 : 0);
            $('#statement_filter_toggle').text('Filters' + (count ? ' (' + count + ')' : ''));

            /* SAP is an announcement: shown for "All document types" or "SAP", and hidden while a status is filtered (it has none) */
            $('[data-statement-section="sap"]').prop('hidden', ($docType.val() !== 'all' && $docType.val() !== 'sap') || statusSet);

            $.each(sections, function(key, s) {
                var visible = sectionVisible(key);
                s.$section.prop('hidden', !visible);
                if (!visible) return;

                var eff = effectiveStatus(s);
                var label = statusLabel(s);
                s.$section.find('.statement-metric').each(function() {
                    $(this).attr('aria-pressed', String($(this).data('metric-status') == eff));
                });
                s.$records.find('.statement-results-heading').text(s.label + ' documents' + (label ? ' · ' + label : ''));
                if (reloadData) {
                    s.$table.DataTable().ajax.reload();
                    s.$table.DataTable().columns.adjust();
                }
            });
        }

        function setExpanded(s, expanded) {
            s.$records.prop('hidden', !expanded);
            s.$section.find('[data-statement-toggle]').attr('aria-expanded', String(expanded));
            s.$section.find('.statement-expand').text((expanded ? 'Hide ' : 'View ') + s.noun + (expanded ? ' ▴' : ' ▾'));
            if (expanded) s.$table.DataTable().columns.adjust();
        }

        function sectionOf(el) {
            return sections[$(el).closest('[data-statement-section]').data('statement-section')];
        }

        var tableLanguage = {
            search: "",
            info: "Showing _START_ to _END_ of _TOTAL_ documents",
            infoEmpty: "Showing 0 to 0 of 0 documents",
            infoFiltered: "",
            paginate: {
                next: '<i class="fa-solid fa-chevron-right"></i>',
                previous: '<i class="fa-solid fa-chevron-left"></i>'
            }
        };

        /* Bind draw.dt first so the very first draw also builds the mobile cards */
        function initTable(s, cfg) {
            s.$table.on('draw.dt', function() {
                var rows = s.$table.DataTable().rows({
                    page: 'current'
                }).data().toArray();
                var empty = rows.length ? '' : emptyMarkup(s);

                s.$table.find('td.dataTables_empty').html(empty);
                /* Cards sit between the table and the info/pagination that DataTables adds */
                s.$cards.insertAfter(s.$table).html(rows.length ? $.map(rows, function(row) {
                    return cardMarkup(s, row);
                }).join('') : empty);
            });

            ajaxdatatables('#' + s.key + '_table', $.extend({
                lengthmenu: [5],
                lengthchange: '0',
                language: tableLanguage,
                order: [
                    [0, 'desc']
                ]
            }, cfg));
        }

        function sharedParams(s, d) {
            var map = s.statusMap[effectiveStatus(s)];
            if (map) d[s.statusParam] = map;
            if ($from.val()) d.documentstartdate = $from.val();
            if ($to.val()) d.documentenddate = $to.val();
        }

        initTable(sections.coc, {
            url: '<?php echo base_url() . $rootDir . "plumber/cocstatement/index/DTCocStatement"; ?>',
            data: function(d) {
                d.page = 'plumberscocstatement';
                d.psidconfig = '<?php echo $psidconfig; ?>';
                sharedParams(sections.coc, d);
            },
            columns: [{
                    "data": "cocno",
                    "render": function(data, type, row) {
                        return sections.coc.number(row);
                    }
                },
                {
                    "data": "status_label",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return statusMarkup(row);
                    }
                },
                {
                    "data": "owner",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return ownerMarkup(row);
                    }
                },
                {
                    "data": "date_display",
                    "orderable": false
                },
                {
                    "data": "action",
                    "orderable": false,
                    "className": "action"
                }
            ]
        });

        initTable(sections.psan, {
            url: '<?php echo base_url() . $rootDir . "plumber/documentcenter/index/DTPsanStatement"; ?>',
            data: function(d) {
                d.page = 'plumberspsanstatement';
                sharedParams(sections.psan, d);
            },
            columns: [{
                    "data": "psanno",
                    "render": function(data, type, row) {
                        return sections.psan.number(row);
                    }
                },
                {
                    "data": "status_label",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return statusMarkup(row);
                    }
                },
                {
                    "data": "owner",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return ownerMarkup(row);
                    }
                },
                {
                    "data": "date_display",
                    "orderable": false
                },
                {
                    "data": "action",
                    "orderable": false,
                    "className": "action"
                }
            ]
        });

        /* ---------- filters ---------- */
        $search.on('input', function() {
            var value = this.value;
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                $.each(sections, function(key, s) {
                    if (sectionVisible(key)) s.$table.DataTable().search(value).draw();
                });
            }, 300);
        });

        $docType.add($from).add($to).on('change', function() {
            refresh(true);
        });

        $status.on('change', function() {
            $.each(sections, function(key, s) {
                s.metric = 'all';
            });
            refresh(true);
        });

        $('.document-statement').on('click', '.statement-metric', function() {
            var s = sectionOf(this);
            $status.val('all');
            s.metric = String($(this).data('metric-status'));
            setExpanded(s, true);
            refresh(true);
            s.$records.find('.statement-results-heading').trigger('focus');
        });

        $('#statement_filter_toggle').on('click', function() {
            var open = $(this).attr('aria-expanded') != 'true';
            $(this).attr('aria-expanded', String(open));
            $('#statement_filter_options').toggleClass('is-open', open);
        });

        /* On phones the filter options start collapsed */
        if (window.matchMedia && window.matchMedia('(max-width: 760px)').matches) {
            $('#statement_filter_toggle').attr('aria-expanded', 'false');
            $('#statement_filter_options').removeClass('is-open');
        }

        function clearFilters() {
            $docType.val('all');
            $status.val('all');
            $from.val('');
            $to.val('');
            $search.val('');
            $.each(sections, function(key, s) {
                s.metric = 'all';
                s.$table.DataTable().search('');
            });
            refresh(true);
        }

        $('#statement_clear').on('click', clearFilters);
        $('.document-statement').on('click', '[data-statement-show-all]', clearFilters);

        $('.document-statement').on('click', '[data-statement-toggle]', function() {
            setExpanded(sectionOf(this), $(this).attr('aria-expanded') != 'true');
        });

        refresh(false);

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
            if ($('#purchase_confirm').prop('hidden') === false) {
                if (e.key === 'Escape') closePurchaseConfirm(true);
                return;
            }
            if ($panel.prop('hidden') !== false || $('#otpmodal').hasClass('show')) return;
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
    var plumberStatus = "<?php echo $plumberstatus; ?>";
    if (plumberStatus == 1 || plumberStatus == 7 || plumberStatus == 8) {
        $('#updateButton').prop('disabled', false).removeClass('disabledClass');
    } else {
        $('#updateButton').prop('disabled', true).addClass('disabledClass');
    }
    $('#updateButton').on('click', function() {
        sendAjaxRequest();
    });

    function sendAjaxRequest() {
        var data = {
            coc_electronic: 1
        };
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . $rootDir . 'plumber/cocstatement/Index/updateCocElectronic'; ?>",
            data: data,
            success: function(response) {
                window.location.href = "<?php echo base_url() . $rootDir . 'plumber/cocstatement/index'; ?>?permission=granted";
            }
        });
    }
    $(document).find(".delivery_card").children('option[value="3"]').hide();

    var cpd_mode = '<?php echo $this->settings["cpd_mode"]; ?>';

    /* ================= document helpers (COC + PSAN in one order) ================= */
    var DOCS = {
        coc: {
            label: 'COC',
            base: '#dbcocelectronic',
            max: '#coc_max',
            input: '#coc_purchase',
            num: '#coc_number',
            dec: '#coc_decrease',
            inc: '#coc_increase',
            card: '#coc_card',
            unit: '.coc-unit-price',
            limit: '.coc-limit',
            line: '.coc-line-total'
        },
        psan: {
            label: 'PSAN',
            base: '#dbpsan',
            max: '#psan_max',
            input: '#psan_purchase',
            num: '#psan_number',
            dec: '#psan_decrease',
            inc: '#psan_increase',
            card: '#psan_card',
            unit: '.psan-unit-price',
            limit: '.psan-limit',
            line: '.psan-line-total'
        }
    };

    /* removelastchr() is the site helper that truncates to 2 decimals; guard it so empty values never give NaN */
    function trunc(n) {
        var r = parseFloat(removelastchr(n));
        return isNaN(r) ? 0 : r;
    }

    function money2(n) {
        n = parseFloat(n);
        return isNaN(n) ? '0.00' : n.toFixed(2);
    }

    /* Purchase declaration 10-11-2026: Purchase -> declaration -> OTP */
    function openPurchaseConfirm() {
        var summary = $.trim($('.order-summary').text());
        $('#purchase_confirm_summary').html($('<span>').text(summary).html() + ' · <strong>R' + money2($('#totaldue').val()) + ' including VAT</strong>');
        $('#purchase_confirm, #purchase_confirm_backdrop').prop('hidden', false);
        $('#purchase_confirm_ok').trigger('focus');
    }

    function closePurchaseConfirm(refocus) {
        $('#purchase_confirm, #purchase_confirm_backdrop').prop('hidden', true);
        if (refocus) $('#purchase').trigger('focus');
    }

    $(function() {
        $('#purchase_confirm_back, #purchase_confirm_backdrop').on('click', function() {
            closePurchaseConfirm(true);
        });
        $('#purchase_confirm_ok').on('click', function() {
            closePurchaseConfirm(false);
            purchaseOtp.open();
        });
    });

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
        $('#otpmodal').modal('hide');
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

            openPurchaseConfirm();
        });

        /* 20-11-2026: called by the purchase code popup (common/purchase-otp) once the code is verified */
        window.purchaseSubmit = function() {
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

            /* The success message names what was bought: COC, PSAN or both */
            var docs = [];
            if (customdata.coc_quantity > 0) docs.push('coc');
            if (customdata.psan_quantity > 0) docs.push('psan');
            $('#return_url').val('<?php echo base_url() . 'plumber/documentcenter/index/paymentsuccess'; ?>?docs=' + docs.join(','));

            /* [07-12-2026] PayFast signature: the form is posted to PayFast as before; only #signature is filled. */
            var signature = '';
            $('#signature').val('');
            $.ajax({
                url: '<?php echo base_url() . 'plumber/documentcenter/index/payfastsign'; ?>',
                type: 'post',
                dataType: 'json',
                async: false,
                data: $('.form').serialize()
            }).done(function(res) {
                if (res && res.status && res.signature) signature = res.signature;
            });
            if (!signature) {
                $('#otpmodal').modal('hide');
                $('.alert-msg').text('The payment could not be prepared. Please try again or contact the PIRB.').show();
                return false;
            }
            $('#signature').val(signature);

            $('.form').prop('action', '<?php echo $this->config->item('paymenturl'); ?>');
            $('.form').submit();

        };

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
            $('.discount-row').toggle(discount_amount > 0);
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
    function setQty(doc, q, keepTyping) {
        var c = DOCS[doc];
        var max = docMax(doc);
        q = Math.max(0, Math.min(parseInt(q, 10) || 0, max));
        $(c.input).val(q);
        if (!keepTyping) $(c.num).val(q);
        $(c.dec).toggleClass('disabled', q <= 0);
        $(c.inc).toggleClass('disabled', q >= max);
        $(c.card).toggleClass('is-empty', q <= 0);
        $('.alert-msg').hide();
        modifycost();
    }

    function changeQty(doc, delta) {
        setQty(doc, docQty(doc) + delta);
    }

    /* The quantity can also be typed (same as the COC Documents page): digits only, kept within the available / per-order limit */
    $(document).on('input', '.mixed-quantity input.countervalue', function() {
        var digits = this.value.replace(/\D/g, '');
        if (digits !== this.value) this.value = digits;
        setQty($(this).data('doc'), digits, digits === '');
    });
    $(document).on('blur', '.mixed-quantity input.countervalue', function() {
        setQty($(this).data('doc'), this.value);
    });
    $(document).on('keydown', '.mixed-quantity input.countervalue', function(e) {
        if (e.key === 'Enter') { // the drawer is inside the purchase form: Enter must not submit it
            e.preventDefault();
            this.blur();
        }
    });
    $(document).on('focus', '.mixed-quantity input.countervalue', function() {
        var input = this;
        setTimeout(function() { input.select(); }, 0); // after the click, so typing replaces the number
    });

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

    function toggleElectronicContent() {
        var result = document.getElementById("result");
        var electronicCOCButton = document.getElementById("electronicCOCButton");
        var paperBasedCOCButton = document.getElementById("paperBasedCOCButton"); // legacy (paper button is removed)

        if (electronicCOCButton && electronicCOCButton.querySelector("input[type='radio']").checked) {
            result.style.display = "block";
            electronicCOCButton.classList.add('active');
            electronicCOCButton.classList.remove('inactive');
            if (paperBasedCOCButton) {
                paperBasedCOCButton.classList.remove('active');
                paperBasedCOCButton.classList.add('inactive');
            }
        } else if (paperBasedCOCButton && paperBasedCOCButton.querySelector("input[type='radio']").checked) {
            result.style.display = "none";
            paperBasedCOCButton.classList.add('active');
            paperBasedCOCButton.classList.remove('inactive');
            if (electronicCOCButton) {
                electronicCOCButton.classList.remove('active');
                electronicCOCButton.classList.add('inactive');
            }
        }
    }

    $(document).ready(function() {
        var permission = '<?php echo isset($_GET["permission"]) ? $_GET["permission"] : ""; ?>';
        if (permission === 'granted') {
            setTimeout(() => {
                $('#electronicCOCButton').click();
            }, 500);
        }

        $('#electronicCOCButton').click(function() {
            $('input[name="coc_type"][value="1"]').prop('checked', true);
            $('#coctype_new').val(1);
            toggleElectronicContent();
            typeclick();
            coctype1(1);
        });

        $('#electronicCOCButton').click();

        coctype1($('input[name="coc_type"]:checked').val());
    });

    function coctype1(value) {

        if (value == '2') { // Paper (legacy)

            $('.deliverygroupdiv').hide();
            $('.count').addClass('d-none');
            $('.calculation').hide();
            $('.doc-selector').hide();
            $('#waitingHeading').show();
            $('#nopaper').show();

        } else if (value == '1') { // Electronic

            if ('<?php echo $electronic_coc_log; ?>' == 1) {

                $('.deliverygroupdiv').hide();
                $('#result').show();
                $('.count').removeClass('d-none');
                $('.calculation').show();
                $('.doc-selector').show();
                $('#waitingHeading').hide();
                $('#nopaper').hide();

            } else {

                // declaration not accepted yet: hide selector, quantity and totals
                $('#result').show();
                $('.count').addClass('d-none');
                $('.calculation').hide();
                $('.doc-selector').hide();
                $('#waitingHeading').hide();
                $('#nopaper').hide();
            }
        }
    }

    /******** OTP helpers ********/



    $(document).on('click', '.res_close', function() {
        $('#responsemodal').modal('hide');
    })




    $(document).ready(function() {
        typeclick();
        coctype1(1);
    });
</script>