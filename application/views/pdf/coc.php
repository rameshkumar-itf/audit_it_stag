<?php

//echo "currency".$currency;
if (!function_exists('imageconversion')) {

	function imageconversion($path)
	{

		$type = pathinfo($path, PATHINFO_EXTENSION);

		$data = file_get_contents($path);

		return 'data:image/' . $type . ';base64,' . base64_encode($data);
	}
}

if (!function_exists('currencyconvertors')) {

	function currencyconvertors($currency)
	{
		/* Changed on 19/082022 */
		//$amount 	= number_format(floor($currency*100)/100, 2,".","");
		$amount 	= number_format(($currency * 100) / 100, 2, ".", "");
		/*$lastchr	= $amount[strlen($amount)-1];
			if($lastchr < 5){
				$amount[strlen($amount)-1] = '0';
			}else{
				$amount[strlen($amount)-1] = '5';
			}

			*/

		return $amount;
	}
}

if (!function_exists('url_exists')) {

	function url_exists($url)
	{

		$headers = get_headers($url);

		return stripos($headers[0], "200 OK") ? true : false;
	}
}


$invoiceDate = (!empty($rowData['invoice_date']) &&	date("d-m-Y", strtotime($rowData['invoice_date'])) != '01-01-1970')
	? date("d-m-Y", strtotime($rowData['invoice_date']))
	: (!empty($rowData['created_at']) ? date("d-m-Y", strtotime($rowData['created_at'])) : '');

$VAT          = $settings["vat_percentage"];

$currency     = $this->config->item('currency');


/** 10-11-2026 rates come from cocreport() (CC_Controller / CC_Model); this view does not query the db */
$PDF_rate 		= (isset($PDF_rate)) ? $PDF_rate : [];
$delivery_rate 	= (isset($delivery_rate['amount'])) ? $delivery_rate : ['amount' => 0];

$courierdetails 			= "";



if ($rowData['coc_type'] == '1') {

	$cocname = 'Electronic';
} elseif ($rowData['coc_type'] == '2') {

	$cocname = 'Paper-Based';

	//$deliverrate 	= 	currencyconvertors($delivery_rate['amount']);

	$deliverrate 	= 	$delivery_rate['amount'];

	if (!isset($extras['delivery_lineitem'])) {
		if ($rowData['delivery_type'] != '1' && $deliverrate != 0) {
			$courierdetails = '<tr>

					<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Courier/Registered Post Fee</td>				

					<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;"></td>

					<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;">' . $currency . $deliverrate . '</td>

					<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;">' . $currency . $deliverrate . '</td>

				</tr>';
		}
	}
}



$partialdescription 	= (isset($extras['partialdescription'])) ? $extras['partialdescription'] : '';

//$pdfrate 				= (isset($PDF_rate['amount'])) ? currencyconvertors($PDF_rate['amount']) : currencyconvertors($rowData['cost_value']);
$pdfrate = 0;
$coc_unit_amount = 0;
$psan_unit_amount = 0;
$psan_pdfrate = 0;
$cocpdfrate = 0;

if ($rowData['inv_type'] == '1') {

	/** 23-11-2026 COC and PSAN unit price from their own line items (both are type 1, so rowData3 only held the first one) */
	$coc_line  = [];
	$psan_line = [];
	foreach ((isset($lineItems) && is_array($lineItems)) ? $lineItems : [] as $lineItem) {
		$linedesc = isset($lineItem['description']) ? $lineItem['description'] : '';
		if (empty($psan_line) && stripos($linedesc, 'PSAN') !== false) {
			$psan_line = $lineItem;
		} elseif (empty($coc_line) && stripos($linedesc, 'Certificate(s) of Compliance') !== false) {
			$coc_line = $lineItem;
		}
	}

	$cocpdfrate 	= $rowData['cost_value'] ?? '0';
	if (!empty($coc_line)) {
		$coc_unit_amount = (float) $coc_line['cost_value'];
	} elseif (!empty($rowData['quantity'])) {
		$coc_unit_amount = (float) $cocpdfrate / $rowData['quantity'];
	}
	$coc_unit_amount = currencyconvertors($coc_unit_amount);

	if(!empty($psanorder)){
		$psan_pdfrate = $psanorder['cost_value'] ?? '0';
		if (!empty($psan_line)) {
			$psan_unit_amount = (float) $psan_line['cost_value'];
		} elseif (!empty($psanorder['quantity'])) {
			$psan_unit_amount = (float) $psan_pdfrate / $psanorder['quantity'];
		}
		$psan_unit_amount = currencyconvertors($psan_unit_amount);
	}

	$pdfrate = $cocpdfrate + $psan_pdfrate;

	$discount = (float)($rowData['discount_amount'] ?? 0);
	$taxableRate = max(0, $pdfrate - $discount) + $delivery_rate['amount']; //[30-11-2026] VAT and total include the delivery fee

	$rowData['vat'] = round(($taxableRate * $VAT) / 100, 2);

	$rowData['total_due'] = $taxableRate + $rowData['vat'];

	// $rowData['quantity'] = $rowData['quantity'] ? $rowData['quantity'] : 1;		
	// $rowData['vat'] = round(($pdfrate * $VAT) / 100, 2);
	// $rowData['total_due'] = $pdfrate + $rowData['vat'];

} else {
	if (!empty($rowData3)) {
		$pdfrate = isset($rowData3['cost_value']) ? $rowData3['cost_value'] : 0;
		$rowData['quantity'] = isset($rowData3['quantity']) ? $rowData3['quantity'] : 1;
	} else {
		$pdfrate = isset($rowData['cost_value']) ? $rowData['cost_value'] : 0;
		$rowData['quantity'] = isset($rowData['quantity']) ? $rowData['quantity'] : 1;
	}

	$discount = (float)($rowData['discount_amount'] ?? 0);
	$taxableRate = max(0, $pdfrate - $discount);

	if ($rowData['inv_type'] == '6') {
		$rowData['vat'] = $rowData['vat'] ?? 0;
	} else {
		$rowData['vat'] = round(($taxableRate * $VAT) / 100, 2);
	}

	$rowData['total_due'] = $taxableRate + $rowData['vat'];
}

// if ($rowData3 != '') {
// 	$pdfrate 			= $rowData3['cost_value'];
// }else {
// 	$pdfrate 			= (isset($PDF_rate['amount'])) ? $PDF_rate['amount'] : $rowData['cost_value'];
// }


$latesubtotalamount 	= (isset($extras['latesubtotalamount'])) ? $extras['latesubtotalamount'] : 0;

$latediscount		 	= (isset($extras['latediscount'])) ? $extras['latediscount'] : 0;

$latevatamount 			= (isset($extras['latevatamount'])) ? $extras['latevatamount'] : 0;

$latetotalamount 		= (isset($extras['latetotalamount'])) ? $extras['latetotalamount'] : 0;

$cardfee 				= (isset($extras['cardfee'])) ? $extras['cardfee'] : 0;
$cardvatfee 			= (isset($extras['cardfee'])) ? round(($extras['cardfee'] * $VAT) / 100, 2) : 0;
$cardtotal 	= $cardfee + $cardvatfee;

$deliveryfee 			= (isset($extras['deliveryfee'])) ? $extras['deliveryfee'] : 0;
$deliveryvatfee 		= (isset($extras['deliveryfee'])) ? round(($extras['deliveryfee'] * $VAT) / 100, 2) : 0;
$deliverytotal 			= $deliveryfee + $deliveryvatfee;


$specialisationsfee 	= (isset($extras['specialisationsfee'])) ? $extras['specialisationsfee'] * $extras['specialisationsqty'] : 0;

$specialisationsvatfee 	= (isset($extras['specialisationsfee'])) ? round(($extras['specialisationsfee'] * $extras['specialisationsqty'] * $VAT) / 100, 2) : 0;
$specialisationstotal 	= $specialisationsfee + $specialisationsvatfee;

/* 10/05/2023 */
$assessmentfee 		= (isset($extras['assessmentfee'])) ? $extras['assessmentfee'] : 0;
$assessmentvatfee 	= (isset($extras['assessmentfee'])) ? round(($extras['assessmentfee'] * $VAT) / 100, 2) : 0;
$assessmenttotal 	= $assessmentfee + $assessmentvatfee;


/** 08-05-2026 */
$adminfee 		= (isset($extras['adminfee'])) ? $extras['adminfee'] : 0;
$adminvatfee 	= (isset($extras['adminfee'])) ? round(($extras['adminfee'] * $VAT) / 100, 2) : 0;
$admintotal 	= $adminfee + $adminvatfee;

$psan_amount = (isset($psanorder['cost_value'])) ? $psanorder['cost_value'] : 0;


$discountrate = 0;
if ($rowData['usertype'] == '6') {   // For Reseller COC 

	$subtotalrate 	= currencyconvertors($delivery_rate['amount'] + $pdfrate + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee);

	$rowData['total_due']  = currencyconvertors($subtotalrate + $rowData['vat']);
	$vattotalrate 	= currencyconvertors($rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee);
	$totalrate 		= currencyconvertors($rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal);
} else {

	$subtotalrate 	= currencyconvertors($delivery_rate['amount'] + $pdfrate + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee + $assessmentfee + $adminfee);
	//echo $rowData['vat'].'--'.$latevatamount.'--'.$cardvatfee.'--'.$deliveryvatfee.'--'.$specialisationsvatfee;
	$vattotalrate 	= currencyconvertors($rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee + $assessmentvatfee + $adminvatfee);
	$totalrate 		= currencyconvertors($rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal + $assessmenttotal + $admintotal);

	/* NEW CPD - 27/12/2022 */
	$discountrate 	= 0;
	$discount_text = '';
	if ((isset($extras['mode']) && ($extras['mode'] == '1')) || (isset($rowData['discount_amount']) && ($rowData['discount_amount'] > 0))) {
		$discount_text = (isset($extras['discount_text'])) ? $extras['discount_text'] : '';
		$discount 		= $rowData['discount_percentage'];

		//$discountrate 	=  currencyconvertors($rowData['discount']+$latediscount+$cardfeediscount+$deliveryfeediscount+$specialisationsfeediscount);	

		if (isset($rowData['discount_amount']) && $rowData['discount_amount'] > 0) {

			$discount_amount = $rowData['discount_amount'] ?? 0;
			$discountrate 	=  currencyconvertors($discount_amount);
		}
	}
}


$base_url		= base_url();



if ($rowData["status"] == '1') {

	$paid = '<img class="paid" style="width: 250px;" src="' . imageconversion(base_url() . "assets/images/paid.png") . '">';

	$paid_status = "PAID";
} else {

	$paid = '<img class="paid" style="width: 250px;" src="' . imageconversion(base_url() . "assets/images/unpaid.png") . '">';

	$paid_status = 'UNPAID';
}



$string_aarr 		= explode("@-@", $rowData['areas']);
$stringaarr 		= explode("@@@", $string_aarr[0]);

$provincesettings 	= explode("@@@", $rowData2['provincesettings']);

$usertype = $rowData['usertype'];

$logowidth = "250px";
if (isset($extras['logo'])) {

	if ($extras['logo'] != '' && url_exists($extras['logo'])) {
		$logo = imageconversion($extras['logo']);
	} elseif ($usertype == '5') {
		$logo = imageconversion(base_url() . "assets/images/profile.jpg");
		$logowidth = "180px";
	} else {
		$logo = imageconversion(base_url() . "assets/images/pitrb-logo.png");
	}
} else {
	$logo = imageconversion(base_url() . "assets/images/pitrb-logo.png");
}


?>

<html>

<head>

	<title><?php echo $title; ?></title>

	<style type="text/css">
		td {

			width: 50%;

		}

		body {

			font-family: "Segoe UI";

		}

		table.custom_reg_uniq th,
		table.regist_fee_uniq th {

			border: 1px solid #000;

			border-bottom: 0;

			border-right: 0px;

		}

		table.custom_reg_uniq td,
		table.regist_fee_uniq td {

			border: 1px solid #000;

			border-right: 0px;

		}

		table.custom_reg_uniq th:last-child,
		table.regist_fee_uniq th:last-child {

			border-right: 1px solid #000;

		}

		table.custom_reg_uniq td:last-child,
		table.regist_fee_uniq td:last-child {

			border-right: 1px solid #000;

		}

		table.invoice_uniq,
		table.custom_reg_uniq,
		table.regist_fee_uniq,
		table.total_uniq,
		table.comp_detail_uniq,

		table.bill_detail_uniq,
		table.term_uniq {

			border-collapse: collapse;

		}

		table.comp_detail_uniq *,
		table.bill_detail_uniq * {

			padding-left: 10px;

			padding-right: 10px;

		}
	</style>

</head>

<body>

	<table style="width: 100%; margin: 0 auto; border: 1px solid #000; padding: 0 10px 0 10px;">

		<tbody>

			<tr>

				<td>

					<img class="logo" style="width: <?php echo $logowidth; ?>; margin-top:10px;" src="<?php echo $logo; ?>">

				</td>

				<td style="vertical-align: top;">

					<table align="right" class="invoice_uniq" style="margin-top:10px;">

						<thead>

							<tr>

								<th style="border: 1px solid #000; padding: 8px 30px 8px 30px;">Invoice Number</th>

								<th style="padding: 8px 30px 8px 30px; border: 1px solid #000;"><?php echo ((isset($rowData['invoice_no']) && $rowData['invoice_no'] != '') ? $rowData['invoice_no'] : $rowData['inv_id']); ?></th>

							</tr>

						</thead>

					</table>

				</td>

			</tr>

			<?php if (!isset($extras['type']) || (isset($extras['type']) && $extras['type'] != '2')) { ?>

				<tr>

					<td style="vertical-align: top;">

						<table class="comp_detail_uniq" style="margin-top:5px; border: 1px solid #000; width: 250px;">

							<thead>

								<tr>

									<th style="text-align: left; border-bottom: 1px solid #000; padding-bottom: 5px; padding-top: 5px;"><?php echo $rowData1['company_name']; ?></th>

								</tr>

							</thead>

							<tbody>

								<tr>
									<td><?php echo $rowData2['address']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData2['name']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData2['suburb']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData2['city']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData1['work_phone']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData1['email']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData1['reg_no']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData1['vat_no']; ?></td>
								</tr>

							</tbody>

						</table>

					</td>

					<td>

						<table align="right" style="margin-top: 5px;">

							<thead>

								<tr>

									<th>

										<?php echo $paid; ?>

									</th>

								</tr>

							</thead>

						</table>

					</td>

				</tr>

			<?php } ?>



			<tr>

				<td>

					<table class="bill_detail_uniq" style="margin-top:5px; border: 1px solid #000; width: 250px;">

						<thead>

							<tr>

								<th style="text-align: left; border-bottom: 1px solid #000; padding-bottom: 5px; padding-top: 5px;">

									<?php

									if (isset($extras['type']) && $extras['type'] == '2') {
										echo $rowData['company_name'];
									} else {
										if ($usertype == '4') {
											//echo (isset($rowData1['company_name']) ? $rowData1['company_name'] : ''); 
											echo (isset($rowData['company']) ? $rowData['company'] : ''); /* 16/10/2023 */
										} else {
											if ($rowData['usertype'] == '6') {
												echo (isset($rowData['company']) ? $rowData['company'] : '');
											} elseif ($rowData['usertype'] == '3') {
												echo $rowData['company_name'];
											} else {
												echo (isset($rowData['username']) ? $rowData['username'] : '') . ' ' . (isset($rowData['surname']) ? $rowData['surname'] : '');
											}
										}
									}

									?>

								</th>

							</tr>

						</thead>

						<tbody>

							<tr>
								<td><?php echo $rowData['address']; ?></td>
							</tr>

							<?php if (isset($extras['type']) && $extras['type'] == '2') {
								echo '1'; ?>

								<tr>
									<td><?php echo $rowData['suburb']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData['city'] ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData['province']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData['postal_code']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData['billingcontact']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData['billingemail']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData['reg_no']; ?></td>
								</tr>

								<?php if ($usertype == '5' && (isset($rowData['vat_vendor']) && $rowData['vat_vendor'] == '1')) { ?>

									<tr>
										<td><?php echo $rowData['vat_no']; ?></td>
									</tr>

								<?php } elseif ($usertype != '5') { ?>

									<tr>
										<td><?php echo $rowData['vat_no']; ?></td>
									</tr>

								<?php } ?>



							<?php } else { ?>

								<?php if (!empty($stringaarr[7])) { ?>
									<tr>
										<td><?php echo $stringaarr[7]; ?></td>
									</tr>
								<?php } ?>

								<tr>
									<td><?php echo isset($stringaarr[6]) ? $stringaarr[6] : ''; ?></td>
								</tr>

								<tr>
									<td><?php echo isset($stringaarr[5]) ? $stringaarr[5] : ''; ?></td>
								</tr>

								<tr>
									<td><?php echo isset($stringaarr[4]) ? $stringaarr[4] : ''; ?></td>
								</tr>

								<?php if (isset($extras['type']) && $extras['type'] == '1') {
									echo '3'; ?>

									<tr>
										<td><?php echo $rowData['home_phone']; ?></td>
									</tr>

									<tr>
										<td><?php echo $rowData['email2']; ?></td>
									</tr>

								<?php } else { ?>
									<?php
									if ($rowData['usertype'] == '3') { ?>
										<tr>
											<td><?php echo $rowData['billingemail']; ?></td>
										</tr>
									<?php } else { ?>
										<tr>
											<td><?php echo $rowData1['export_email']; ?></td>
										</tr>
									<?php } ?>
									<tr>
										<td><?php echo $rowData['billingcontact']; ?></td>
									</tr>


								<?php } ?>

							<?php } ?>

						</tbody>

					</table>

				</td>

				<?php if ($rowData['usertype'] != '6') {
				?>

					<?php if (isset($extras['sublogo']) && !empty($extras['sublogo'])) { ?>

						<td>

							<img class="paid" style="width: 250px;" src="<?php echo imageconversion($extras['sublogo']); ?>">

						</td>

				<?php }
				} ?>



				<?php if (!isset($extras['type']) || (isset($extras['type']) && $extras['type'] != '2')) { ?>

					<td style="vertical-align: top;">

						<table align="right" class="custom_reg_uniq" style="margin-top: 5px;">

							<thead>

								<tr>

									<th style="padding: 10px;   font-size: 14px; text-align: center;">Customer Company Reg</th>

									<th style="padding: 10px;   font-size: 14px; text-align: center;">Customer VAT Reg</th>

									<th style="padding: 10px;   font-size: 14px; text-align: center;">Invoice Date</th>

								</tr>

							</thead>

							<tbody>

								<tr>

									<td style="padding: 10px;   font-size: 14px; text-align: center;"><?php echo $rowData['reg_no']; ?></td>

									<td style="padding: 10px;   font-size: 14px; text-align: center;"><?php echo $rowData['vat_no']; ?></td>

									<td style="padding: 10px;   font-size: 14px; text-align: center;"><?php echo $invoiceDate; ?></td>

								</tr>

							</tbody>

						</table>

					</td>

				<?php } ?>



			</tr>



			<?php if (isset($extras['type']) && $extras['type'] == '2') { ?>

				<tr>

					<td style="vertical-align: top;">

						<table class="comp_detail_uniq" style="margin-top:10px; border: 1px solid #000; width: 200px;">

							<thead>

								<tr>

									<th style="text-align: left; border-bottom: 1px solid #000; padding-bottom: 5px; padding-top: 5px;">Name / Address</th>

								</tr>

							</thead>

							<tbody>

								<tr>
									<td>Plumbing Industry Registration Board</td>
								</tr>

								<tr>
									<td><?php echo $rowData2['address']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData2['name']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData2['suburb']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData2['city']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData1['work_phone']; ?></td>
								</tr>

								<tr>
									<td><?php echo $rowData1['email']; ?></td>
								</tr>

							</tbody>

						</table>

					</td>



					<td style="vertical-align: top;">

						<table align="right" class="custom_reg_uniq" style="margin-top: 5px;">

							<thead>

								<tr>

									<th style="padding: 10px;   font-size: 14px; text-align: center;">Customer Company Reg</th>

									<th style="padding: 10px;   font-size: 14px; text-align: center;">Customer VAT Reg</th>

									<th style="padding: 10px;   font-size: 14px; text-align: center;">Invoice Date</th>

								</tr>

							</thead>

							<tbody>

								<tr>

									<td style="padding: 10px;   font-size: 14px; text-align: center;"><?php echo $settings['reg_no']; ?></td>

									<td style="padding: 10px;   font-size: 14px; text-align: center;"><?php echo $settings['vat_no']; ?></td>

									<td style="padding: 10px;   font-size: 14px; text-align: center;"><?php echo $invoiceDate; ?></td>

								</tr>

							</tbody>

						</table>

					</td>

				</tr>

			<?php } ?>



			<tr>

				<td>

					<table style="border: 1px solid #000;margin-top: 10px;" class="term_uniq">

						<thead>

							<tr>

								<th style="border-bottom: 1px solid #000; padding:5px 30px;text-align: center;">

									Terms

								</th>

							</tr>

						</thead>

						<tbody>

							<tr>

								<td style="text-align: center; padding:5px 30px;">

									<?php echo (isset($extras['terms'])) ? $extras['terms'] : 'COD'; ?>

								</td>

							</tr>

						</tbody>

					</table>

				</td>

			</tr>



			<tr>

				<td colspan="2">

					<table class="regist_fee_uniq" style="margin-top: 5px; width: 100%">

						<thead>

							<tr>

								<th style="width: 50%;  margin: 0; padding: 10px 0 10px 0; text-align: center;">Description</th>

								<th style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;">QTY</th>

								<th style="width: 19%; margin: 0; padding: 10px 0 10px 0;text-align: center;">Rate</th>

								<th style="width: 18%;  margin: 0; padding: 10px 0 10px 0;text-align: center;">Amount</th>

							</tr>

						</thead>

						<tbody>

							<?php if($rowData['quantity'] > 0){ ?>

							<tr>

								<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">

									<?php if (isset($extras['description'])) { ?>

										<?php echo $extras['description']; ?>

									<?php } else { ?>

										Purchase of <?php echo $rowData['quantity']; ?> <?php if (isset($cocname)) {
																							echo ' ' . $cocname . ' ';
																						} ?> Certificate(s) of Compliance <?php echo $partialdescription; ?>

									<?php } ?>

								</td>

								<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;"><?php echo $rowData['quantity']; ?></td>

								<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo ($rowData['inv_type'] == '1') ? $currency . $coc_unit_amount : $currency . $pdfrate; ?></td>

								<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo ($rowData['inv_type'] == '1') ? $currency . $cocpdfrate : $currency . $pdfrate; ?></td>

							</tr>
							<?php } ?>

							<?php echo $courierdetails; ?>

							<?php if (!empty($psanorder)) { ?>

								<tr>

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;"><?php echo ($psanorder['description'] != '') ? $psanorder['description'] : 'Purchase of ' . $psanorder['quantity'] . ' PSAN(s)'; ?></td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;"><?php echo $psanorder['quantity']; ?></td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $psan_unit_amount; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . currencyconvertors($psan_pdfrate); ?></td>

								</tr>

							<?php } ?>

							<?php if (isset($extras['cardfee'])) { ?>

								<tr>

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Plumber ID Card</td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;">1</td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['cardfee']; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['cardfee']; ?></td>

								</tr>

							<?php } ?>

							<?php if (isset($extras['deliverycard'])) { ?>

								<tr>

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;"><?php echo ($extras['deliverycard'] == '1') ? 'Delivery By Registered Post' : 'Delivery by Courier'; ?></td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;"></td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['deliveryfee']; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['deliveryfee']; ?></td>

								</tr>

							<?php } ?>

							<?php if (isset($extras['specialisationsfee'])) { ?>

								<tr>

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Specialization Rate</td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;"><?php echo $extras['specialisationsqty']; ?></td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['specialisationsfee']; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . ($extras['specialisationsqty'] * $extras['specialisationsfee']); ?></td>

								</tr>

							<?php } ?>

							<?php if (isset($extras['latesubtotalamount'])) { ?>

								<tr>

									<!-- <td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Late Penalty Fee</td>				 -->

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Late Renewal Fee</td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;">1</td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $latesubtotalamount; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $latesubtotalamount; ?></td>

								</tr>

							<?php } ?>

							<?php if (isset($extras['assessmentfee'])) { ?>

								<tr>

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Admin / Induction fee</td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;">1</td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['assessmentfee']; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['assessmentfee']; ?></td>

								</tr>

							<?php } ?>


							<?php if (isset($extras['adminfee'])) { ?>

								<tr>

									<td style="width: 50%;  margin: 0; padding: 10px 0 10px 5px;">Admin fee</td>

									<td style="width: 10%;  margin: 0; padding: 10px 0 10px 0;text-align: center;">1</td>

									<td style="width: 19%; margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['adminfee']; ?></td>

									<td style="width: 18%;  margin: 0; padding: 10px 0 10px 0;    text-align: center;"><?php echo $currency . $extras['adminfee']; ?></td>

								</tr>

							<?php } ?>


						</tbody>

					</table>

				</td>

			</tr>



			<tr>

				<td>

					<table style="margin-top: 10px;">

						<thead>

							<tr>

								<th style="text-align: left;">Banking Details</th>

							</tr>

						</thead>

						<tbody>
							<?php if ($usertype == '5') { ?>
								<tr>
									<td><?php echo ($rowData['bank_name'] != '') ? $rowData['bank_name'] : '&nbsp;'; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData['branch_code'] != '') ? $rowData['branch_code'] : '&nbsp;'; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData['account_name'] != '') ? $rowData['account_name'] : '&nbsp;'; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData['account_no'] != '') ? $rowData['account_no'] : '&nbsp;'; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData['account_type'] != '') ? $rowData['account_type'] : '&nbsp;'; ?></td>
								</tr>
							<?php } else { ?>
								<tr>
									<td><?php echo ($rowData1['account_name'] != '') ?  $rowData1['account_name'] : ''; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData1['bank_name'] != '') ? $rowData1['bank_name'] : ''; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData1['account_no'] != '') ? '<strong>Acc Nr:</strong> ' . $rowData1['account_no'] : ''; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData1['branch_code'] != '') ?  '<strong>Branch Code:</strong> ' . $rowData1['branch_code'] : ''; ?></td>
								</tr>
								<tr>
									<td><?php echo ($rowData1['account_type'] != '') ?  '<strong>Type:</strong> ' . $rowData1['account_type'] : ''; ?></td>
								</tr>
							<?php } ?>
						</tbody>

					</table>

				</td>

				<td style="vertical-align: top;">

					<table align="right" class="total_uniq" style="margin-top: 10px;">

						<tbody>

							<tr style="text-align: center;">

								<td style="margin: 0; padding: 5px 25px; border: 1px solid #000; font-weight: bold;">Sub Total</td>

								<td style="margin: 0; padding: 5px 50px; border: 1px solid #000; "><?php echo $currency . $subtotalrate; ?></td>

							</tr>
							<!-- NEW CPD - 27/12/2022 -->
							<?php if ($discountrate > 0): ?>
								<tr style="text-align: center;">
									<td style="margin: 0; padding: 5px 25px; border: 1px solid #000; font-weight: bold;"><?php echo $discount_text . 'Discount ' . $discount; ?>%</td>
									<td style="margin: 0; padding: 5px 50px; border: 1px solid #000; "><?php echo $currency . $discountrate; ?></td>
								</tr>
							<?php endif; ?>

							<tr style="text-align: center;">

								<td style="margin: 0; padding: 5px 25px; border: 1px solid #000; font-weight: bold;">VAT <?php echo ' ' . $VAT; ?>%</td>

								<td style="margin: 0; padding: 5px 50px; border: 1px solid #000; "><?php echo $currency . $vattotalrate; ?></td>

							</tr>

							<tr style="text-align: center;">

								<td bgcolor="#ccc" style="margin: 0; padding: 5px 25px; border: 1px solid #000; font-weight: bold;">Total</td>

								<td bgcolor="#ccc" style="margin: 0; padding: 5px 50px; border: 1px solid #000;"><?php echo $currency . $totalrate; ?></td>

							</tr>

						</tbody>

					</table>

				</td>

			</tr>
		</tbody>

	</table>

	<?php if (!isset($rowData['inv_type']) || $rowData['inv_type'] == '1') { ?>

		<div style="margin:50px auto 0; padding-top:10px; text-align:center; line-height:16px; font-size:10pt; max-width:560px; page-break-inside:avoid; break-inside:avoid;">
			This invoice is valid for 90 days from the date of issue.
			Fees are subject to change thereafter, and a revised invoice may be required.
		</div>
	<?php } ?>




</body>

</html>