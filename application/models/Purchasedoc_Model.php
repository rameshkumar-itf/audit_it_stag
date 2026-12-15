<?php

class Purchasedoc_model extends CC_Model
{

    public function purchasedoc($result)
    {
        $invoicecheck   =   $this->db->get_where('invoice', ['payment_id' => $result['pf_payment_id']])->row_array();
        $settings       =   $this->Systemsettings_Model->getList('row');
        $requestData    =   json_decode(stripslashes($result['custom_str1']), true);

        $userid         =   $requestData['userid'];

        $checkdata      =   '1';

        // if(!$invoicecheck) {
        //  $checkdata = '1';
        // }


        if ($checkdata == '1' && $result['payment_status'] == 'COMPLETE') {

            /** Purchase type: coc / psan / mixed (10-11-2026) */
            $cocqty     = isset($requestData['coc_quantity']) ? (int) $requestData['coc_quantity'] : 0;
            $psanqty    = isset($requestData['psan_quantity']) ? (int) $requestData['psan_quantity'] : 0;
            $coccost    = isset($requestData['coc_cost_value']) ? $requestData['coc_cost_value'] : (isset($requestData['cost_value']) ? $requestData['cost_value'] : 0);
            $psancost   = isset($requestData['psan_cost_value']) ? $requestData['psan_cost_value'] : 0;
            $doctype    = ($cocqty > 0 && $psanqty > 0) ? 'mixed' : ($psanqty > 0 ? 'psan' : 'coc');

            $cocpartial  = '';
            $psanpartial = '';
            $cocdesc     = '';
            $psandesc    = '';
            $psanrate    = 0;

            /** Invoice data creation */
            $cocname = '';

            if ($cocqty > 0) {
                $cocname = 'Electronic';
                if ($requestData['coc_type'] == '1') {
                    $cocname = 'Electronic';
                } elseif ($requestData['coc_type'] == '2') {
                    $cocname = 'Paper-Based';
                }
            }

            if ($doctype == 'coc') {
                $requestData1['description']    =   'Purchase of ' . $cocqty . ' ' . $cocname . ' Certificate(s) of Compliance';
            } else if ($doctype == 'psan') {
                $requestData1['description']    =   'Purchase of ' . $psanqty . ' PSAN(s)';
            } else {
                $requestData1['description']    =   'Purchase of ' . $cocqty . ' ' . $cocname . ' Certificate(s) of Compliance and ' . $psanqty . ' PSAN(s)';
            }

            $requestData1['user_id']        =   $userid;
            $requestData1['vat']            =   $requestData['vat'];
            $requestData1['delivery_type']  =   $requestData['delivery_type'];
            $requestData1['total_cost']     =   $requestData['total_due'];
            $requestData1['created_at']     =   date('Y-m-d H:i:s');
            $requestData1['inv_type']       =   1;
            $requestData1['payment_id']     =   $result['pf_payment_id'];
            $requestData1['payfast_fee']    =   $result['amount_fee'];
            $requestData1['payment_date']   =   date('Y-m-d');

            if ($cocqty > 0) {
                $requestData1['coc_type']   =   $requestData['coc_type'];
                if ($requestData['coc_type'] == '1') $requestData1['order_status'] = '1';
            }

            if ($this->settings['cpd_mode'] == '1') {
                $cpddata['discount_percentage'] = $cpddata1['discount_percentage']  = $requestData['discountpercentage'];
                $cpddata['discount_amount'] = $cpddata1['discount_amount']  = $requestData['discount'];
            }
            $log = 'Invoice - ' . json_encode($requestData1) . PHP_EOL;
            $this->db->insert('invoice', $requestData1);
            $inv_id         = $this->db->insert_id();


            if ($this->settings['cpd_mode'] == '1')
                $cpdresult1 = $this->db->update('invoice', $cpddata1, ['inv_id' => $inv_id]);

            $this->CC_Model->diaryactivity(['plumberid' => $userid, 'action' => '5', 'type' => '2']);

            $userdata1 = $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail']);


            /** coc order Creation */
            if ($cocqty > 0) {

                $requestData2['description']    =   'Purchase of ' . $cocqty . ' ' . $cocname . ' Certificate(s) of Compliance';
                $requestData2['user_id']        =   $userid;
                $requestData2['created_by']     =   $userid;
                $requestData2['created_at']     =   date('Y-m-d H:i:s');
                $requestData2['updated_at']     =   $requestData2['created_at'];
                $requestData2['status']         =   '0';
                $requestData2['inv_id']         =   $inv_id;
                $requestData2['coc_type']       =   $requestData['coc_type'];
                $requestData2['delivery_type']  =   $requestData['delivery_type'];
                $requestData2['cost_value']     =   $coccost;
                $requestData2['quantity']       =   $cocqty;
                $requestData2['delivery_cost']  =   $requestData['delivery_cost'];
                $requestData2['vat']            =   round($coccost * ($settings["vat_percentage"] / 100), 2);
                $requestData2['total_due']      =   $requestData['total_due'];
                $requestData2['payment_date']   =   date('Y-m-d');

                $log .= 'Order - ' . json_encode($requestData2) . PHP_EOL;

                $this->db->insert('coc_orders', $requestData2);
                $coc_order_id   = $this->db->insert_id();

                if ($this->settings['cpd_mode'] == '1')
                    $cpdresult2 = $this->db->update('coc_orders', $cpddata, ['id' => $coc_order_id]);

                $coc_count = $this->db->select('count')->from('coc_count')->where('user_id', $userid)->get()->row_array();
                $requestData0['count']          =   $coc_count['count'] - $cocqty;
                $requestData0['user_id']        =   $userid;
                $requestData0['created_by']     =   $userid;
                $requestData0['created_at']     =   date('Y-m-d H:i:s');
                $log .= 'Coc Count - ' . json_encode($requestData0) . PHP_EOL;
                $this->db->update('coc_count', $requestData0, ['user_id' => $userid]);

                $request_log['user_id']         = $userid;
                $request_log['action']          = 'count updated in purchase COC action';
                $request_log['previous_count']  = $coc_count['count'];
                $request_log['updated_count']   = $requestData0['count'];
                $request_log['up_down']         = '2';
                $this->db->insert('coc_count_log', $request_log);

                $cocrequest['status'] = '1';

                if ($coc_order_id) {

                    if ($cocqty > 100)
                        $this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 7', json_encode($requestData));

                    if ($requestData['coc_type'] == '1') {

                        if ($cocqty > 100)
                           $this->CC_Model->sentMail('rameshkumar@itflexians.com', 'Purchase COC - Step 8', json_encode($requestData));

                        $cstocks   = [];
                        $cdiary    = [];
                        $cqty      = $cocqty;
                        $datetime  = date('Y-m-d H:i:s');
                        $log      .= 'Electronic COC' . PHP_EOL;

                        $cocrequestdata = [
                            'coc_status'                => '4',
                            'type'                      => $requestData['coc_type'],
                            'coc_orders_status'         => null,
                            'user_id'                   => $userid,
                            'inv_id'                    => $inv_id
                        ];

                        if ($cqty > 0) {

                            $this->db->trans_begin();

                           // $this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 1', json_encode(['step' => 'Transaction Started', 'user' => $userid, 'invoice' => $inv_id, 'qty' => $cqty], JSON_PRETTY_PRINT));

                            try {

                                /*  1. Lock & claim free pre-generated stock */
                                $coclockSql = "SELECT id
                                            FROM stock_management
                                            WHERE user_id = 0
                                            AND coc_status = 1
                                            AND coc_orders_status = 6
                                            AND type = 1
                                            ORDER BY id ASC
                                            LIMIT " . $cqty . "
                                            FOR UPDATE";

                                $cocfreeRows = $this->db->query($coclockSql)->result_array();
                                $cocids      = array_column($cocfreeRows, 'id');

                                //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 2', json_encode(['step' => 'Free Stock Retrieved', 'count' => count($cocids), 'ids' => $cocids], JSON_PRETTY_PRINT));

                                if (!empty($cocids)) {

                                    $this->db->where_in('id', $cocids);
                                    $this->db->where('user_id', 0);
                                    $this->db->where('coc_status', 1);
                                    $this->db->where('coc_orders_status', '6');
                                    $this->db->update('stock_management', $cocrequestdata);

                                    //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 3', json_encode(['step' => 'Stock Updated', 'affected_rows' => $this->db->affected_rows()], JSON_PRETTY_PRINT));

                                    if ($this->db->affected_rows() != count($cocids)) {
                                        throw new Exception('COC allocation conflict: claimed ' . $this->db->affected_rows() . ' of ' . count($cocids) . ' locked rows.');
                                    }

                                    foreach ($cocids as $cid) {
                                        $cstocks[] = $cid;
                                        $log    .= $cid . PHP_EOL;
                                        $cdiary[]   = [
                                            'admin_id'  => '1',
                                            'plumber_id' => $userid,
                                            'coc_id'    => $cid,
                                            'action'    => '6',
                                            'type'      => '1',
                                            'datetime'  => $datetime
                                        ];
                                    }
                                }

                                /* --- 2. Shortfall: payment already captured -----------*/
                                $cocshortfall = $cqty - count($cstocks);

                                if ($cocshortfall > 0) {

                                    $coclastRow = $this->db->query("SELECT id FROM stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE")->row_array();
                                    $cocnextId  = ((int) (isset($coclastRow['id']) ? $coclastRow['id'] : 0)) + 1;

                                    $cocfloor = (int) $this->config->item('customstockno');
                                    if ($cocfloor && $cocnextId < $cocfloor) $cocnextId = $cocfloor;

                                    $cocrange_start = $cocnextId;

                                    for ($i = 0; $i < $cocshortfall; $i++, $cocnextId++) {
                                        $row       = $cocrequestdata;
                                        $row['id'] = $cocnextId;
                                        $this->db->insert('stock_management', $row);

                                        $cstocks[] = $cocnextId;
                                        $log    .= $cocnextId . PHP_EOL;
                                        $cdiary[]   = [
                                            'admin_id'  => '1',
                                            'plumber_id' => $userid,
                                            'coc_id'    => $cocnextId,
                                            'action'    => '6',
                                            'type'      => '1',
                                            'datetime'  => $datetime
                                        ];
                                    }

                                    $this->db->insert('stock_log', [
                                        'user_id'       => $userid,
                                        'stock'         => $cocshortfall,
                                        'range_start'   => $cocrange_start,
                                        'range_end'     => $cocnextId - 1
                                    ]);

                                    //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - Step 4', json_encode(['step' => 'New Stock Generated', 'shortfall' => $cocshortfall, 'range_start' => $cocrange_start, 'range_end' => $cocnextId - 1], JSON_PRETTY_PRINT));
                                }

                                if (!empty($cdiary))
                                    $this->db->insert_batch('diary', $cdiary);

                                if ($this->db->trans_status() === FALSE) {
                                    throw new Exception('Transaction failed during COC allocation (deadlock or lock-wait timeout).');
                                }

                                //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - SUCCESS', json_encode(['step' => 'Ready to Commit', 'allocated_stock' => $cstocks, 'status' => 'SUCCESS'], JSON_PRETTY_PRINT));

                                $this->db->trans_commit();
                            } catch (Exception $e) {

                                // allocation since the plumber has already paid.
                                $this->db->trans_rollback();
                                $cstocks = [];
                                $this->CC_Model->sentMail('rameshkumar@itflexians.com', 'COC Allocation - FAILED', json_encode(['step' => 'Exception', 'user' => $userid, 'invoice' => $inv_id, 'qty' => $cqty, 'allocated_stock' => $cstocks, 'error' => $e->getMessage()], JSON_PRETTY_PRINT));
                            }
                        }

                        $cocpartial                 = $this->stockformat($cstocks);
                        $cocrequest['admin_status'] = '1';
                    }

                    if ($cocqty > 100)
                        $this->CC_Model->sentMail('ramesh@itflexians.com', 'Purchase COC - Step 11', json_encode($requestData));

                    $cocdesc                    = trim('Purchase of ' . $cocqty . ' ' . $cocname . ' Certificate(s) of Compliance ' . $cocpartial);
                    $cocrequest['description']  = $cocdesc;
                    $this->db->update('coc_orders', $cocrequest, ['id' => $coc_order_id, 'user_id' => $userid]);

                    /* COC invoice line item */
                    $coc_type_id = ($requestData['coc_type'] == '1') ? '14' : '13';
                    $COC_rate    = $this->db->select('amount')->from('rates')->where('id', $coc_type_id)->get()->row_array();

                    $cocline['inv_id']      = $inv_id;
                    $cocline['description'] = $cocdesc;
                    $cocline['quantity']    = $cocqty;
                    $cocline['cost_value']  = round(isset($COC_rate['amount']) ? $COC_rate['amount'] : 0, 2);
                    $cocline['total']       = $coccost;
                    $this->db->insert('invoice_line_items', $cocline);

                    if ($requestData['coc_type'] == '2') {
                        if ($requestData['delivery_type'] != '1' && $requestData['delivery_cost'] != 0) {
                            $courierline['inv_id']        = $inv_id;
                            $courierline['description']   = 'Courier/Regsitered Post Fee';
                            $courierline['type']          = '7';
                            $courierline['quantity']      = '';
                            $courierline['cost_value']    = $requestData['delivery_cost'];
                            $courierline['total']         = $requestData['delivery_cost'];
                            $this->db->insert('invoice_line_items', $courierline);
                        }
                    }
                }
            }

            /** PSAN order Creation */
            if ($psanqty > 0) {

                $requestData3['description']    =   'Purchase of ' . $psanqty . ' PSAN(s)';
                $requestData3['user_id']        =   $userid;
                $requestData3['created_by']     =   $userid;
                $requestData3['created_at']     =   date('Y-m-d H:i:s');
                $requestData3['updated_at']     =   $requestData3['created_at'];
                $requestData3['status']         =   '0';
                $requestData3['inv_id']         =   $inv_id;
                $requestData3['cost_value']     =   $psancost;
                $requestData3['quantity']       =   $psanqty;
                $requestData3['vat']            =   round($psancost * ($settings["vat_percentage"] / 100), 2);
                $requestData3['total_due']      =   $requestData['total_due'];
                $requestData3['payment_date']   =   date('Y-m-d');

                $log .= 'Order - ' . json_encode($requestData3) . PHP_EOL;

                $this->db->insert('psan_orders', $requestData3);
                $psan_order_id  = $this->db->insert_id();

                if ($this->settings['cpd_mode'] == '1')
                    $cpdresult2 = $this->db->update('psan_orders', $cpddata, ['id' => $psan_order_id]);

                $psanrequest['status'] = '1';

                if ($psan_order_id) {

                    //psan stock allocation
                    $psstocks   = [];
                    $psdiary    = [];
                    $psqty      = $psanqty;
                    $datetime   = date('Y-m-d H:i:s');
                    $log       .= 'PSAN' . PHP_EOL;

                    $psanrequestdata = [
                        'psan_status'               => '4',
                        'psan_orders_status'        => null,
                        'user_id'                   => $userid,
                        'inv_id'                    => $inv_id
                    ];

                    if ($psqty > 0) {

                        $this->db->trans_begin();

                        //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'PSAN Allocation - Step 1', json_encode(['step' => 'Transaction Started', 'user' => $userid, 'invoice' => $inv_id, 'qty' => $psqty], JSON_PRETTY_PRINT));

                        try {

                            /*  1. Lock & claim free pre-generated stock */
                            $pslockSql = "SELECT id FROM psan_stock_management WHERE user_id = 0 AND psan_status = 1 ORDER BY id ASC LIMIT " . $psqty . " FOR UPDATE";
                            $psfreeRows = $this->db->query($pslockSql)->result_array();
                            $psids      = array_column($psfreeRows, 'id');

                            //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'PSAN Allocation - Step 2', json_encode(['step' => 'Free Stock Retrieved', 'count' => count($psids), 'ids' => $psids], JSON_PRETTY_PRINT));

                            if (!empty($psids)) {

                                $this->db->where_in('id', $psids);
                                $this->db->where('user_id', 0);
                                $this->db->where('psan_status', '1');
                                $this->db->update('psan_stock_management', $psanrequestdata);

                                if ($this->db->affected_rows() != count($psids)) {
                                    throw new Exception('PSAN allocation conflict: claimed ' . $this->db->affected_rows() . ' of ' . count($psids) . ' locked rows.');
                                }

                                foreach ($psids as $psid) {
                                    $psstocks[] = $psid;
                                    $log    .= $psid . PHP_EOL;
                                    $psdiary[]   = [
                                        'admin_id'  => '1',
                                        'plumber_id' => $userid,
                                        'coc_id'   => $psid,
                                        'action'    => '6',
                                        'type'      => '1',
                                        'datetime'  => $datetime
                                    ];
                                }
                            }

                            /* --- 2. Shortfall: payment already captured -----------*/
                            $psshortfall = $psqty - count($psstocks);
                            if ($psshortfall > 0) {

                                $pslastRow = $this->db->query("SELECT id FROM psan_stock_management ORDER BY id DESC LIMIT 1 FOR UPDATE")->row_array();
                                $psnextId  = ((int) (isset($pslastRow['id']) ? $pslastRow['id'] : 0)) + 1;

                                $psrange_start = $psnextId;

                                for ($i = 0; $i < $psshortfall; $i++, $psnextId++) {
                                    $row       = $psanrequestdata;
                                    $row['id'] = $psnextId;
                                    $this->db->insert('psan_stock_management', $row);

                                    $psstocks[] = $psnextId;
                                    $log    .= $psnextId . PHP_EOL;
                                    $psdiary[]   = [
                                        'admin_id'  => '1',
                                        'plumber_id' => $userid,
                                        'coc_id'   => $psnextId,
                                        'action'    => '6',
                                        'type'      => '1',
                                        'datetime'  => $datetime
                                    ];
                                }

                                $this->db->insert('psan_stock_log', [
                                    'user_id'       => $userid,
                                    'stock'         => $psshortfall,
                                    'range_start'   => $psrange_start,
                                    'range_end'     => $psnextId - 1
                                ]);

                                //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'PSAN Allocation - Step 4', json_encode(['step' => 'New Stock Generated', 'shortfall' => $psshortfall, 'range_start' => $psrange_start, 'range_end' => $psnextId - 1], JSON_PRETTY_PRINT));
                            }

                            if (!empty($psdiary))
                                $this->db->insert_batch('diary', $psdiary);

                            if ($this->db->trans_status() === FALSE) {
                                throw new Exception('Transaction failed during PSAN allocation (deadlock or lock-wait timeout).');
                            }

                            //$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'PSAN Allocation - SUCCESS', json_encode(['step' => 'Ready to Commit', 'allocated_stock' => $psstocks, 'status' => 'SUCCESS'], JSON_PRETTY_PRINT));

                            $this->db->trans_commit();
                        } catch (Exception $e) {

                            // allocation since the plumber has already paid.
                            $this->db->trans_rollback();
                            $psstocks = [];
                            $this->CC_Model->sentMail('rameshkumar@itflexians.com', 'PSAN Allocation - FAILED', json_encode(['step' => 'Exception', 'user' => $userid, 'invoice' => $inv_id, 'qty' => $psqty, 'allocated_stock' => $psstocks, 'error' => $e->getMessage()], JSON_PRETTY_PRINT));
                        }
                    }

                    $psanpartial                    = $this->stockformat($psstocks);
                    $psandesc                       = trim('Purchase of ' . $psanqty . ' PSAN(s) ' . $psanpartial);
                    $psanrequest['admin_status']    = '1';
                    $psanrequest['description']     = $psandesc;
                    $this->db->update('psan_orders', $psanrequest, ['id' => $psan_order_id, 'user_id' => $userid]);

                    /* PSAN invoice line item */
                    $PSAN_rate  = $this->db->select('amount')->from('rates')->where('id', '27')->get()->row_array();
                    $psanrate   = round(isset($PSAN_rate['amount']) ? $PSAN_rate['amount'] : 0, 2);

                    $psanline['inv_id']      = $inv_id;
                    $psanline['description'] = $psandesc;
                    $psanline['quantity']    = $psanqty;
                    $psanline['cost_value']  = $psanrate;
                    $psanline['total']       = $psancost;
                    $this->db->insert('invoice_line_items', $psanline);
                }
            }

            /** Finalise: one invoice update, one invoice PDF, one email */
            $invdesc = [];
            if ($cocdesc != '')  $invdesc[] = $cocdesc;
            if ($psandesc != '') $invdesc[] = $psandesc;

            $this->db->update('invoice', ['status' => '1', 'description' => implode(' and ', $invdesc)], ['inv_id' => $inv_id, 'user_id' => $userid]);

            if ($doctype == 'coc')       $invtitle = 'PDF Invoice Plumber COC';
            elseif ($doctype == 'psan')  $invtitle = 'PDF Invoice Plumber PSAN';
            else                         $invtitle = 'PDF Invoice Plumber COC and PSAN';

            $invpartial     = ($cocqty > 0) ? $cocpartial : $psanpartial;
            $invdiscount    = ($cocqty > 0) ? 'COC cost ' : 'PSAN cost ';
            $invoicereport = $this->cocreport($inv_id, $invtitle, ['partialdescription' => $invpartial, 'mode' => $this->settings['cpd_mode'], 'discount_text' => $invdiscount]);/* NEW CPD - 27/12/2022 */

            $template   = $this->db->select('id,email_active,category_id,email_body,subject')->from('email_notification')->where(['email_active' => '1', 'id' => '35'])->get()->row_array();

            if ($template) {
                $mail_date  = date("d-m-Y");
                // Purchased document type
                if ($doctype == 'coc') {
                    $purchased_document_type = 'COC';
                } elseif ($doctype == 'psan') {
                    $purchased_document_type = 'PSAN';
                } else {
                    $purchased_document_type = 'COC and PSAN';
                }
                $coctypes   = $this->config->item('coctype');
                // $coctypename = ($cocqty > 0 && isset($coctypes[$requestData['coc_type']])) ? $coctypes[$requestData['coc_type']] : '';

                // $array1 = ['{Plumbers Name and Surname}', '{date of purchase}', '{Number of COC}', '{COC Type}', '{Number of PSAN}'];
                // $array2 = [$userdata1['name'] . " " . $userdata1['surname'], $mail_date, $cocqty, $coctypename, $psanqty];

                $coctypename = '';

                if ($cocqty > 0 && isset($coctypes[$requestData['coc_type']])) {
                    $coctypename = $coctypes[$requestData['coc_type']];
                }

                // Dynamic purchase details
                $purchase_details = '';

                if ($cocqty > 0) {

                    $purchase_details .= '
                        <p style="text-align: justify;">
                            <span style="font-size: 10.5pt; font-family: Helvetica,sans-serif; color: #626262;">
                                Number of COC Purchased: ' . $cocqty . '
                            </span>
                        </p>

                        <p style="text-align: justify;">
                            <span style="font-size: 10.5pt; font-family: Helvetica,sans-serif; color: #626262;">
                                Type of COC: ' . htmlspecialchars($coctypename, ENT_QUOTES, 'UTF-8') . '
                            </span>
                        </p>';
                }

                if ($psanqty > 0) {

                    $purchase_details .= '
                        <p style="text-align: justify;">
                            <span style="font-size: 10.5pt; font-family: Helvetica,sans-serif; color: #626262;">
                                Number of PSAN Purchased: ' . $psanqty . '
                            </span>
                        </p>';
                }

                // Replace email template placeholders
                $array1 = ['{Plumbers Name and Surname}','{date of purchase}','{Purchased Document Type}','{purchase_details}'];

                $array2 = [$userdata1['name'] . ' ' . $userdata1['surname'],$mail_date, $purchased_document_type,$purchase_details];
                $body   = str_replace($array1, $array2, $template['email_body']);

                if ($template['email_active'] == '1') {

                    if($userid == '163504'){
                        $this->CC_Model->sentMail('rameshkumar@itflexians.com', $template['subject'], $body, $invoicereport);
                    }else{
                        $this->CC_Model->sentMail($userdata1['email'], $template['subject'], $body, $invoicereport);
                    }   

                    if ($settings && $settings['otp'] == '1') {
                        $smsdata    = $this->Communication_Model->getList('row', ['id' => '35', 'smsstatus' => '1']);

                        if ($smsdata) {
                            // $sms = str_replace(['{number of COC}', '{number of PSAN}'], [$cocqty, $psanqty], $smsdata['sms_body']);
                            if ($doctype == 'coc') {
                                $purchase_details = $cocqty . ' COC(s)';

                            } elseif ($doctype == 'psan') {
                                $purchase_details = $psanqty . ' PSAN(s)';

                            } else {
                                $purchase_details = $cocqty . ' COC(s) and ' . $psanqty . ' PSAN(s)';
                            }

                            $sms = str_replace('{purchase_details}',$purchase_details,$smsdata['sms_body']);

                            $this->sms(['no' => $userdata1['mobile_phone'], 'msg' => $sms]);
                        }
                    }
                }
            }

            $successfile = fopen("assets/payment/paymentsuccess.txt", "a");
            fwrite($successfile, $log);
            fwrite($successfile, 'Payment - ' . json_encode($result) . PHP_EOL);
            fwrite($successfile, PHP_EOL);
            fwrite($successfile, PHP_EOL);
            fclose($successfile);

        } else {
            // $this->CC_Model->sentMail('azhaguthilip@itflexians.com','failure',json_encode($result));
            $failurefile = fopen("assets/payment/paymentfailure.txt", "a");
            fwrite($failurefile, json_encode($result) . PHP_EOL);
            fclose($failurefile);
        }
        $this->CC_Model->sentMail('azhaguthilip@itflexians.com','working',json_encode($result));
        $currentDate = date("d-m-Y");
        $filepath    = "assets/payment/payment_" . $currentDate . ".txt";
        $directory = dirname($filepath); // fixed: was $filePath (undefined) - notice on PHP 7.4, fatal on PHP 8
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
        $file = fopen($filepath, "a");
        fwrite($file, json_encode($result) . PHP_EOL);
        fclose($file);
    }

    /* [07-12-2026] (from git version, 20-11-2026) PayFast signature: PayFast now refuses a payment without one ("400 Bad Request - The signature field
     * is required"). The purchase form is still posted to PayFast as before; this gives the value for its `signature`
     * field (plumber/documentcenter/index/payfastsign).
     * Only the PayFast fields of the form are signed, in the order PayFast documents (other form fields are ignored by
     * PayFast). Passphrase: $config['paymentpassphrase'] in paymentDetailsConfidential.php (PayFast Settings > Developer
     * Settings > Salt Passphrase); left out when it is not set. */
    public function formSignature($post)
    {
        $order = [
            'merchant_id', 'merchant_key', 'return_url', 'cancel_url', 'notify_url', 'notify_method',
            'name_first', 'name_last', 'email_address', 'cell_number',
            'm_payment_id', 'amount', 'item_name', 'item_description',
            'custom_int1', 'custom_int2', 'custom_int3', 'custom_int4', 'custom_int5',
            'custom_str1', 'custom_str2', 'custom_str3', 'custom_str4', 'custom_str5',
            'email_confirmation', 'confirmation_address', 'currency', 'payment_method'
        ];

        $data = [];
        foreach ($order as $key) {
            if (isset($post[$key])) $data[$key] = (string) $post[$key];
        }

        $passphrase = trim((string) $this->config->item('paymentpassphrase'));
        return $this->generateSignature($data, $passphrase !== '' ? $passphrase : null);
    }

    /* PayFast's signature function (PayFast developer docs) */
    public function generateSignature($data, $passPhrase = null) {
        // Create parameter string
        $pfOutput = '';
        foreach( $data as $key => $val ) {
            if($val !== '') {
                $pfOutput .= $key .'='. urlencode( trim( $val ) ) .'&';
            }
        }
        // Remove last ampersand
        $getString = substr( $pfOutput, 0, -1 );
        if( $passPhrase !== null ) {
            $getString .= '&passphrase='. urlencode( trim( $passPhrase ) );
        }
        return md5( $getString );
    }
}
