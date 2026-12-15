<?php

echo $customview;



$vat 					= $settings["vat_percentage"];

$cocpaperwork 			= $cocpaperwork["amount"];

$cocelectronic 			= $cocelectronic["amount"];

$cocsupplier 			= $cocsupplier["amount"];/* 26/07/2023 */

$postage 				= $postage["amount"];

$couriour 				= $couriour["amount"];

$collectedbypirb 		= $collectedbypirb["amount"];

/* [09-12-2026] PSAN on the same order, plumbers only (rate 27, max per order as the plumber Document Centre) */
$psanrate 				= (isset($psan['amount']) && $psan['amount']!=='') ? $psan['amount'] : '0';
$psan_purchase_max 		= isset($psan_purchase_max) ? (int) $psan_purchase_max : 50;



$created_at 			= (isset($result['created_at']) && date('d-m-Y', strtotime($result['created_at']))!='01-01-1970') ? date('d-m-Y', strtotime($result['created_at'])) : '';



$coc_type 				= isset($result['coc_type']) ? $result['coc_type'] : '';

$id 					= isset($result['id']) ? $result['id'] : '';

// $inv_id 				= isset($result['inv_id']) && $result['created_by']!='' ? $result['inv_id'] : '';

$inv_id 				= isset($result['inv_id']) ? $result['inv_id'] : '';

$inv_id_display			= isset($result['created_by']) && $result['created_by']!='' ? 1 : 0;

$delivery_type 			= isset($result['delivery_type']) ? $result['delivery_type'] : '';

//$quantity 				= isset($result['quantity']) ? $result['quantity'] : '1';

/* [09-12-2026] An order can hold COCs and/or PSANs; $id = COC order id (empty for a PSAN-only order, opened as psan-<id>) */
$is_edit 				= !empty($result);
$quantity 				= $is_edit ? (int) $result['quantity'] : '1';
$psan_order_id 			= isset($result['psan_order_id']) ? $result['psan_order_id'] : '';
$psan_quantity 			= isset($result['psan_quantity']) ? (int) $result['psan_quantity'] : 0;

$internalinv 			= isset($result['internal_inv']) ? $result['internal_inv'] : '';

$trackingno 			= isset($result['tracking_no']) ? $result['tracking_no'] : '';

$emailtrack 			= isset($result['email_track']) ? $result['email_track'] : '';

$smstrack 				= isset($result['sms_track']) ? $result['sms_track'] : '';

$status 				= isset($result['status']) ? $result['status'] : '';

$paymentdate 			= isset($result['payment_date']) ?  date('d-m-Y', strtotime($result['payment_date'])) : date('d-m-Y');



$type 					= isset($result['type']) ? $result['type'] : '';

$full_name 				= isset($full_name) ? $full_name : '';

$user_id				= isset($result['user_id']) ? $result['user_id'] : '';

$count					= isset($result['count']) ? $result['count'] : '';

/* NEW DESIGN */
$msgtrack 			= isset($result['msg_track']) ? $result['msg_track'] : '';


$comment_all = '';

if(!empty($comments)){

	foreach($comments as $key=>$val){

		$comment_all .=  $val['comment'].PHP_EOL;

	}

}



$stock = (isset($stock)) ? $stock : '';

$allocate_button_disbled = (($coc_type==2 && $stock=='')) ? 'disabled' : '';





$tracking_display = ($delivery_type=='' || $delivery_type=='1') ? 'displaynone' : '';

$discount_percentage = isset($result['discount_percentage']) ? $result['discount_percentage'] : '';



?>



<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">COC Orders</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">COC Orders</li>

			</ol>

		</div>

	</div>

</div>

<?php echo $notification; ?>



<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

			<?php if($checkpermission){ ?>

				<form class="form" method="post">

					<div class="row">

						<div class="col-md-12">

							<div class="form-group">

								<label>Date of Order</label>

								<div class="input-group">

									<input type="text" autocomplete="off" class="form-control created_at" name="created_at" data-date="datepicker" value="<?php echo $created_at; ?>">

									<div class="input-group-append">

										<span class="input-group-text"><i class="icon-calender"></i></span>

									</div>

								</div>								

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Order ID</label>

								<input type="text" class="form-control" name="order_id" id="order_id" value="<?php echo $id; ?>" readonly>

							</div>

						</div>

						<input type="hidden" value="<?php echo $inv_id; ?>" name="inv_id">

						<?php if($psan_order_id!=''){ /* [09-12-2026] PSAN part of this order */ ?>
						<div class="col-md-6">
							<div class="form-group">
								<label>PSAN Order ID</label>
								<input type="text" class="form-control" name="psan_order_id" value="<?php echo $psan_order_id; ?>" readonly>
							</div>
						</div>
						<?php } ?>

						<?php if($inv_id_display==1){ ?>

						<div class="col-md-6">

							<div class="form-group">

								<label>Inv Number</label>

								<input type="text" class="form-control" name="inv_display_id" value="<?php echo $inv_id; ?>" readonly>

							</div>

						</div>

						<?php } ?>

					</div>

					<div class="row">

						<div class="col-md-6">

							<div class="row form-group">

								<div class="col-md-3">

									<div class="custom-control custom-radio">



				                        <input type="radio" id="plumber" name="purchase_type" class="custom-control-input" value="3" <?php if($type=='3'){ echo 'checked="checked"'; } if($is_edit){ echo 'disabled'; } ?>>

				                        <label class="custom-control-label" for="plumber">Plumber</label>

				                    </div>

			                	</div>

			                	<div class="col-md-3">

				                    <div class="custom-control custom-radio">

				                        <input type="radio" id="reseller" name="purchase_type" class="custom-control-input" value="6" <?php if($type=='6'){ echo 'checked="checked"'; } if($is_edit){ echo 'disabled'; } ?>>

				                        <label class="custom-control-label" for="reseller">Reseller</label>

				                    </div>

				                </div>

				                <div class="col-md-3">

				                    <div class="custom-control custom-radio">

				                        <input type="radio" id="company" name="purchase_type" class="custom-control-input" value="4" <?php if($type=='4'){ echo 'checked="checked"'; } if($is_edit){ echo 'disabled'; } ?>>

				                        <label class="custom-control-label" for="company">Company</label>

				                    </div>

				                </div>

			            	</div>

						</div>

					</div>

					<div class="row user_wrapper <?php if(!$is_edit){ echo 'displaynone'; } ?>">

						<div class="col-md-6">

							<div class="form-group">

								<label></label>

								<input type="search" autocomplete="off" class="form-control" name="user_search" id="user_search" <?php if($is_edit){ echo 'disabled'; } ?> value="<?php echo $full_name; ?>">

								<div id="user_suggestion" class="<?php if(!isset($id)){ echo 'displaynone'; } ?>"></div>

								<div class="search_icon">

									<i class="fa fa-search" aria-hidden="true"></i>

								</div>

								<input type="hidden" id="user_id" name="user_id" value="<?php echo $user_id; ?>">

							</div>

						</div>

					</div>



					<div class="row">						

						<div class="col-md-6">

							<div class="form-group">

								<label>Number of COC's Permitted to be purchased</label>

								<input type="text" class="form-control" id="user_limit" name="user_limit" readonly value="<?php echo $count; ?>">

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Number Of COC's Requested</label>

								<?php /* [09-12-2026] 0 allowed: a plumber order can be PSAN only (was min = the quantity, 1) */ ?>
								<input type="number" id="quantity" class="form-control" min="0" value="<?php echo $quantity; ?>" name="quantity" for="quantity" <?php if($is_edit){ ?>readonly="true"<?php } ?>>

							</div>

							<p class="adminstock displaynone">Admin Stock : <?php echo $adminstock; ?></p>

						</div>

						<?php /* [09-12-2026] PSANs on the same order: plumbers allowed to buy PSANs only (shown after the plumber is chosen) */ ?>
						<div class="col-md-6 offset-md-6 psan_wrapper <?php if(!($is_edit && $psan_order_id!='')){ echo 'displaynone'; } ?>">
							<div class="form-group">
								<label>Number Of PSAN's Requested</label>
								<input type="number" id="psan_quantity" class="form-control" min="0" max="<?php echo $psan_purchase_max; ?>" value="<?php echo $psan_quantity; ?>" name="psan_quantity" <?php if($is_edit){ ?>readonly="true"<?php } ?>>
								<small class="form-text text-muted">Up to <?php echo $psan_purchase_max; ?> per order</small>
							</div>
						</div>

						<div class="col-md-12 qty_error displaynone">
							<label class="error">Please enter the number of COCs and/or PSANs to order.</label>
						</div>

					</div>

						

						<div class="col-md-6 comments <?php if($id!=''){}else {echo 'displaynone'; }?>">							

							<div class="form-group coment_section">

								<label>Comments</label>

								<textarea class="form-control" id="comments" name="comments" disabled="" placeholder=""><?php echo $comment_all; ?></textarea>

								<input type="text" class="form-control" placeholder="Type your Comment here" name="comment" id="comment">

								<button type="button" id="comment_btn" name="comment_btn" value="" class="btn btn-primary">Add Comment</button>

							</div>							

						</div>					

					



					<div class="row add_top_value add_left_value">

						<?php /* [09-12-2026] Type of COC kept; not shown on a PSAN-only order (no COC part) */ ?>
						<h4 class="card-title add_left_value coc_type_block <?php if($is_edit && $id==''){ echo 'displaynone'; } ?>">Type of COC</h4>

						<div class="col-md-12 coc_type_block <?php if($is_edit && $id==''){ echo 'displaynone'; } ?>">

							<div class="form-group">

								<div class="row mt_40">

									<div class="col-md-4">

										<label>Type of COC</label>		

									</div>

									<div class="col-md-8">

										<div class="row">

											<?php

												foreach($coctype as $key => $value){

													

													if($key==1){

														$class = "electronic";

														$radio = "electronic_radio";

													} else {

														$class = "paper";

														$radio = "paper_radio";														

													}

											?>

													<div class="col-md-5 <?php echo $class; ?>">

														<div class="custom-control custom-radio">

															<input type="radio" name="coc_type" id="<?php echo $key.'-'.$value; ?>" class="custom-control-input coc_type <?php echo $radio; ?>" value="<?php echo $key; ?>" <?php if($coc_type==$key){ echo 'checked="checked"'; } ?>>

															<label class="custom-control-label" for="<?php echo $key.'-'.$value; ?>"><?php echo $value; ?></label>

														</div>

													</div>

											<?php

												}

											?>

										</div>

					            	</div>

					            </div>

				        	</div>

						</div>



						<div class="col-md-12 delivery_type_wrapper <?php if($coc_type==2){ echo ''; } else { echo 'displaynone'; } ?>">

							<div class="form-group col-md-6 row">

								<label>Method Of Delivery</label>

								<?php 

									echo form_dropdown('delivery_type', $deliverycard, $delivery_type, ['id' => 'delivery_type', 'class' => 'form-control delivery_type']); 

								?>

							</div>

						</div>

						

						<div class="col-md-12">

							<div class="form-group">

								<div class="row">

									<div class="col-md-4">

										<label>Payment Status</label>

									</div>								

									<div class="col-md-8">

										<div class="row">

											<div class="col-md-5">

												<div class="custom-control custom-radio">

							                        <input type="radio" id="paid" name="status" class="custom-control-input status" value="1" <?php if($status=='1'){ echo 'checked="checked"'; } ?>>

							                        <label class="custom-control-label" for="paid">Paid</label>

							                    </div>

						                	</div>



						                	<div class="col-md-5">

							                    <div class="custom-control custom-radio">

							                        <input type="radio" id="unpaid" name="status" class="custom-control-input status" value="0" <?php if($status=='0'){ echo 'checked="checked"'; } ?>>	

							                        <label class="custom-control-label" for="unpaid">Unpaid</label>

							                    </div>

							                </div>

						            	</div>

						            </div>

					        	</div>

				        	</div>

						</div>

						<div class="col-md-12">

							<div class="form-group col-md-6 row">

								<label>Internal Acc Invoice Number</label>

								<input type="text" autocomplete="off" class="form-control" name="internal_inv" id="internal_inv" value="<?php echo $internalinv; ?>">

							</div>

						</div>

						<div class="col-md-12 tracking_wrapper <?php echo $tracking_display; ?>">

							<div class="form-group col-md-6 row">

								<label>Tracking No</label>

								<input type="text" autocomplete="off" class="form-control" name="tracking_no" value="<?php echo $trackingno; ?>">

							</div>

							<div class="form-group">

								<div class="custom-control custom-checkbox">

									<input type="checkbox" class="custom-control-input" id="sms_notifi" name="sms_track" value="1" <?php if($smstrack=='1'){ echo 'checked="checked"'; } ?>>

									<label class="custom-control-label" for="sms_notifi">Send a SMS Tracking Notification</label>

								</div>



								<div class="custom-control custom-checkbox">

									<input type="checkbox" class="custom-control-input" id="email_trak_notifi" name="email_track" value="1" <?php if($emailtrack=='1'){ echo 'checked="checked"'; } ?>>

									<label class="custom-control-label" for="email_trak_notifi">Send an Email Tracking Notifiation</label>

								</div>
								<!-- NEW DESIGN -->
								<div class="custom-control custom-checkbox">

									<input type="checkbox" class="custom-control-input" id="msg_track_notifi" name="msg_track" value="1" <?php if($msgtrack=='1'){ echo 'checked="checked"'; } ?>>

									<label class="custom-control-label" for="msg_track_notifi">Send a Message Tracking Notifiation</label>

								</div>
								<!-- NEW DESIGN -->

							</div>

						</div>

						<div class="col-md-12">

							<div class="form-group col-md-6 row">

								<label>Payment Date</label>

								<input type="text" autocomplete="off" class="form-control payment_date" name="payment_date" value="<?php echo $paymentdate; ?>">

							</div>

						</div>

						<div class="col-md-12">

							<div class="row">

								<div class="col-md-12 row order_cancelled <?php if($is_edit){}else { echo 'displaynone'; } ?>">

									<div class="custom-control custom-checkbox">

										<input type="checkbox" class="custom-control-input" id="email_notifi" name="admin_status">

										<label class="custom-control-label" for="email_notifi">Order Cancelled</label>

			                        </div>

		                    	</div>

		                    	<div class="col-md-12 row text-right">

		                    		<button type="submit" name="submit" value="submit" class="btn btn-primary">Update/Add</button>

		                    	</div>

	                    	</div>

						</div>					

					</div>

					<input type="hidden" id="cost_value" class="form-control" name="cost_value">

					<input type="hidden" id="delivery_cost" class="form-control" name="delivery_cost">

					<input type="hidden" id="vat" class="form-control" name="vat">

					<input type="hidden" id="total_due" class="form-control" name="total_due">

					<input type="hidden" id="vat_percentage" class="form-control" name="vat_percentage">

					<input type="hidden" id="discount_percentage" class="form-control" name="discount_percentage" value="<?php echo $discount_percentage;?>">

					<input type="hidden" id="psan_cost_value" class="form-control" name="psan_cost_value"><?php /* [09-12-2026] PSAN cost excl. VAT */ ?>

				</form>



				<form method="POST" class="allocate_form">

					<div class="row mt_20 <?php if($is_edit){}else {echo 'displaynone'; }?>">

						<div class="col-md-12">

							<div class="form-group">

								<div class="cert_start_range">

									<label>Certificate Range</label>

									<input type="text" value="<?php echo $stock; ?>" disabled class="form-control">

									<input type="hidden" name="stock" value="<?php echo $stock; ?>">

								</div>

							</div>

						</div>

						<div class="col-md-4">

							<div class="form-group">

								<div class="custom-control custom-checkbox">

		                            <input type="checkbox" class="custom-control-input" id="start_notifi" name="sms_coc_track" value="1" checked>

		                            <label class="custom-control-label" for="start_notifi">Send a SMS COC Allocation Notification</label>

		                        </div>

							</div>

						</div>

						<div class="col-md-4">

							<div class="form-group">

								<div class="custom-control custom-checkbox">

		                            <input type="checkbox" class="custom-control-input" id="end_notifi" name="email_coc_track" value="1" checked>

		                            <label class="custom-control-label" for="end_notifi">Send a Email COC Allocation Notification</label>

		                        </div>

							</div>

						</div>
						<!-- NEW DESIGN -->
						<div class="col-md-4">
							<div class="form-group">
								<div class="custom-control custom-checkbox">
		                            <input type="checkbox" class="custom-control-input" id="msg_coc_track" name="msg_coc_track" value="1" checked>
		                            <label class="custom-control-label" for="msg_coc_track">Send a Message COC Allocation Notification</label>
		                        </div>
							</div>
						</div>
						<!-- NEW DESIGN -->

						<div class="row text-right">

							<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

							<input type="hidden" name="coc_count" value="<?php echo $quantity; ?>">

							<input type="hidden" class="form-control" name="order_id" id="order_id" value="<?php echo $id; ?>">

							<input type="hidden" class="form-control" name="inv_id" value="<?php echo $inv_id; ?>">

							<input type="hidden" class="form-control" name="type" value="<?php echo $type; ?>">

							<input type="hidden" name="coc_type" value="<?php echo $coc_type; ?>">

							<input type="hidden" name="psan_order_id" value="<?php echo $psan_order_id; ?>"><?php /* [09-12-2026] PSAN part, allocated with the COCs */ ?>

							<button type="submit" name="allocate_certificate" value="submit" class="btn btn-primary" <?php echo $allocate_button_disbled; ?>>Allocate Certificates</button>

							<?php if($allocate_button_disbled=='disabled'){ echo '<p>COC\'S is out of stock. Please allocate in paper management.</p>'; } ?> 

						</div>

					</div>					

				</form>

			<?php } ?>

				<div class="row add_top_value add_left_value">

					<div class="row mb_20">

						<a href="<?php echo base_url(); ?>/admin/cocstatement/cocorders/index" class="active_link_btn">PENDING</a>

						<a href="<?php echo base_url(); ?>/admin/cocstatement/cocorders/index/index/closed" class="archive_link_btn">CLOSED</a>

					</div>

				</div>

				<div class="table-responsive">

						<table class="table table-bordered table-striped datatables fullwidth">

							<thead>

								<tr>

									<th>OrderID</th>

									<?php if($closed_status=='closed'){ ?>

										<th>Description</th>

									<?php } ?>

									<th>Inv Number</th>

									<th>Date of order</th>

									<th>Payment Status</th>

									<th>Internal Inv Number</th>

									<th>Plumber Name and Surname/Reseller/Company</th>

									<th>COC Type</th>

									<th>Total COC</th>

									<th>Total PSAN</th>

									<th>Delivery Method</th>

									<th>Delivery Address</th>

									<th>Tracking Number</th>

									<?php if($closed_status!='closed'){ ?>

									<th>Action</th>

									<?php } ?>

								</tr>

							</thead>

						</table>

					</div>

				</div>

			

			



			

		</div>

	</div>

</div>



<script type="text/javascript">

var vatpercentage 	= '<?php echo $vat; ?>';

var cocpaperwork 	= '<?php echo $cocpaperwork; ?>';

var cocelectronic 	= '<?php echo $cocelectronic; ?>';

var cocsupplier 	= '<?php echo $cocsupplier; ?>'; /* 26/07/2023 */

var postage 		= '<?php echo $postage; ?>';

var couriour 		= '<?php echo $couriour; ?>';

var collectedbypirb = '<?php echo $collectedbypirb; ?>';

var psanrate 		= '<?php echo $psanrate; ?>'; /* [09-12-2026] PSAN rate excl. VAT */

var psanmax 		= parseInt('<?php echo $psan_purchase_max; ?>', 10) || 0;

var isneworder 		= '<?php echo ($is_edit) ? '0' : '1'; ?>'; /* [09-12-2026] new plumber orders: electronic COCs only */



$(function(){

	datepicker('.payment_date');

	datepicker('.created_at');



	validation(

		'.form',

		{

			created_at : {

				required	: true,

			},

			quantity : {

				required	: true,

			},

			coc_type : {

				//required	: true,
				required	: function(){ return (parseInt($('#quantity').val(), 10) || 0) > 0; }, //[09-12-2026] only when COCs are ordered

			},

			status : {

				required	: true,

			},

			internal_inv : {

				required:  	function() {

								return ($('.status:checked').val() == "1");

							}

			},

			tracking_no : {

				required:  	function() {

								return ($("#delivery_type").val() == "2" || $("#delivery_type").val() == "3");

							}			

			},

			purchase_type : {

				required	: true,

			},

			user_id : {

				required	: true,

			},

			payment_date : {

				required	: true,

			},	

			delivery_type : {

				required:  	function() {

								return ($('.coc_type:checked').val() == "2");

							}

			},						

		},

		{

			created_at 	: {

				required	: "Date of order field is required."

			},

			quantity 	: {

				required	: "Number of COC's You Wish to Purchase field is required."

			},			

			coc_type 	: {

				required	: "Please Select Your COC Type."

			},

			status 	: {

				required	: "Please Select Your Payment Type."

			},

			internal_inv 	: {

				required	: "Internal In voice Number is required."

			},

			tracking_no 	: {

				required	: "Tracking Number is required."

			},

			purchase_type 	: {

				required	: "Please select user."

			},

			user_id 	: {

				required	: "Please select user."

			},

			payment_date : {

				required	: "Please select Payment Date."

			},

			delivery_type : {

				required	: "Please select Method Of Delivery."

			},

		},

		{

			ignore : []

		}

	);





	var options = {

		url 	: 	'<?php echo base_url()."admin/cocstatement/cocorders/index/DTCocOrder"; ?>',

		data 	: 	{admin_status : '<?php echo $closed_status; ?>'},

		columns : 	[

						{ "data": "id" },

						<?php if($closed_status=='closed'){ ?>

						{ "data": "description" },

						<?php } ?>

						{ "data": "inv_id" },

						{ "data": "created_at" },

						{ "data": "status" },

						{ "data": "internal_inv" },

						{ "data": "user_id" },

						{ "data": "coc_type" },

						{ "data": "quantity" },

						{ "data": "psan_quantity" },

						{ "data": "delivery_type" },

						{ "data": "address" },

						{ "data": "tracking_no" },

						<?php if($closed_status!='closed'){ ?>

						{ "data": "action" }

						<?php } ?>

					],

					

	};

	<?php if($closed_status!='closed'){ ?>

	//options['target']=	[11];
	options['target']=	[12]; //[09-12-2026] Total PSAN column added: Action moved one place

	options['sort'] =	'0';

	<?php } ?>

	options['order'] = [[0, 'desc']];

	ajaxdatatables('.datatables', options);



	// $(".order_cancelled").hide();

	// $(".comments, .order_cancelled").hide();

	allocation_show();

	cert_range_show();

	coc_type_show();

	paymentdateaction($('input[name="status"]:checked').val());

	

	$("input[name='purchase_type']").click(function(){

		coc_type_show();

	});



});



function coc_type_show(){

	purchase_type_val = $('input[name="purchase_type"]:checked').val();

	if(purchase_type_val==6){

		$('.electronic input').prop("checked",false);	

		$('.electronic input').attr('disabled',true);	

		$('.paper input').removeAttr('disabled');		

	}else if(purchase_type_val==3 && isneworder=='1') { //[09-12-2026] new plumber order: electronic only

		plumberelectronic();

	}else if(purchase_type_val==4) {

		$('.paper input').prop("checked",false);	

		$('.paper input').attr('disabled',true);	

		$('.electronic input').removeAttr('disabled');		

	}else {

		$('.electronic input').removeAttr('disabled');		

		$('.paper input').removeAttr('disabled');		

	}

}



$("#plumber, #reseller, #company").click(function(){

	userwrapper($(this).val())

});



$('input[name="status"]').click(function(){

	paymentdateaction($(this).val());

})



function paymentdateaction(value){

	if(value=='1') $('.payment_date').prop('disabled', false);

	else $('.payment_date').prop('disabled', true);

}



// $('input[name="coc_type"]').click(function(){

// 	cert_range_show();

// })



function cert_range_show(){

	$('.cert_start_range, .cert_end_range').hide();

	paid_status = $('input[name="coc_type"]:checked').val();

	if(paid_status==2){

		$('.cert_start_range, .cert_end_range').show();

	}

}



function allocation_show(){

	$('.allocate_form').hide();

	paid_status = $('input[name="status"]:checked').val();

	if(paid_status==1){

		$('.allocate_form').show();

	}

}



function userwrapper(value){

	$('.electronic_radio').parent().parent().show();	

	$('.paper_radio').parent().parent().show();

	psanshow(false); //[09-12-2026] PSANs shown again once an allowed plumber is chosen

	if(value == 3){

		title = 'Plumber';

	}else if (value == 6) {

		title = 'Reseller';

	}else{

		title = 'Company';

		deliverytype(1);

	}

	//var title = (value==3) ? 'Plumber' : 'Reseller'; 

	$(".user_wrapper").removeClass('displaynone').find('label').text(title);

	$("#user_search, #user_id").val('');

}





$('#user_search').keyup(function(){

	

	var strlength = $.trim($('#user_search').val()).length;	

	if(strlength > 0)  {

		userautocomplete(["#user_search", "#user_id", "#user_suggestion"], [$(this).val(), $('[name="purchase_type"]:checked').val()], custom_user_select);

		console.log(strlength);

		$("#user_suggestion").show();

	}

	else{

		console.log(strlength);

		$("#user_suggestion").hide();

		$("#user_suggestion").html('');

	}

})



function custom_user_select(name, id, limit, electronic) {

	var adminstock = '<?php echo $adminstock; ?>';

	plumberelectronic(); //[09-12-2026] plumber: electronic only (before the paper stock limit below)



	if($('.paper_radio').is(":checked")){
		console.log('admin'+adminstock);

		if (parseInt(limit) >= parseInt(adminstock)) {

		$('#quantity').attr('max', adminstock);

		$('.adminstock').removeClass('displaynone');

		}else if(parseInt(limit) <= parseInt(adminstock)){
			console.log('limit'+limit);

			$('#quantity').attr('max', limit);

			$('.adminstock').addClass('displaynone');

		}

	}else{
		console.log(limit);
		$('#quantity').attr('max', limit);

		$("#user_limit").val(limit);

	}

	

	

	

	if(electronic=='1'){

		$('.electronic_radio').parent().parent().show();	

		$('.paper_radio').parent().parent().show();

	}else if(electronic=='2') {

		$('.paper_radio').parent().parent().hide();

		$('.electronic_radio').parent().parent().show();		

	}else if(electronic=='0') {

		$('.electronic_radio').parent().parent().hide();

		$('.paper_radio').parent().parent().show();

	}

	plumberelectronic(); //[09-12-2026] whatever the plumber's coc_electronic flag

	psanallowed(id); //[09-12-2026] PSAN field for a plumber allowed to buy PSANs
}


/* [09-12-2026] A new plumber order is electronic only: Paper hidden, Electronic chosen, no delivery
 * (whatever the plumber's coc_electronic flag). Existing orders keep their type. */
function plumberelectronic(){

	if(isneworder!='1' || $('input[name="purchase_type"]:checked').val()!='3') return;

	$('.paper_radio').prop('checked', false).parent().parent().hide();

	$('.electronic_radio').removeAttr('disabled').prop('checked', true).parent().parent().show();

	$('.adminstock').addClass('displaynone');

	deliverytype(1);

}



/* [09-12-2026] PSAN field: only for a plumber allowed to buy PSANs (users_plumber.allow_psan) */
function psanshow(allow){

	if(allow){

		$('.psan_wrapper').removeClass('displaynone');

	}else{

		$('.psan_wrapper').addClass('displaynone');

		$('#psan_quantity').val(0);

	}

}

function psanallowed(userid){

	psanshow(false);

	if($('[name="purchase_type"]:checked').val()!='3' || !userid) return;

	ajax('<?php echo base_url()."admin/cocstatement/cocorders/index/allowpsan"; ?>', {'user_id' : userid}, function(data){

		psanshow(data && data.result && data.result.allow_psan=='1');

	});

}





$('#comment_btn').click(function(){

	if($('#comment').val()!=''){

		add_comments();

	}

})



function add_comments()

{

	ajax('<?php echo base_url()."admin/cocstatement/cocorders/index/add_comments"; ?>', {'comment' : $('#comment').val(), 'order_id' : $('#order_id').val()}, comments_display);

}



function comments_display(data){	

	comments_txt = $('#comments').text();

	comment = $('#comment').val();

	new_line = '';

	if(comments_txt!=''){

		new_line = '\n';

	}

	comment_all = comments_txt+new_line+comment;

	$('#comments').text(comment_all);

}



$('#quantity').keyup(function(e){

	if(parseInt($(this).val()) > $('#user_limit').val()){

		$(this).val($('#user_limit').val())

	} 

})	



/* [09-12-2026] PSANs: at most psanmax per order */
$('#psan_quantity').keyup(function(e){

	if(parseInt($(this).val(), 10) > psanmax){

		$(this).val(psanmax)

	}

})



$(".coc_type").click(function(){

	deliverytype($(this).val())

});



function deliverytype(value){

	var adminstock = '<?php echo $adminstock; ?>';

	if(value==2){

		var userLimit = $("#user_limit").val();


		console.log('admin'+adminstock);
		console.log('user_limit'+parseInt(userLimit));

		if (parseInt(userLimit) >= parseInt(adminstock)) {

			$('#quantity').attr('max', adminstock);

			$('.adminstock').removeClass('displaynone');

		}else if(parseInt(userLimit) <= parseInt(adminstock)){

			$('#quantity').attr('max', userLimit);

			$('.adminstock').addClass('displaynone');

		}

		/* 18/01/2023*/

		$(".delivery_type").children('option[value="3"]').hide();

		$('.delivery_type_wrapper').removeClass('displaynone');

	}else{

		$('.delivery_type_wrapper').addClass('displaynone');

	}

}



$(".delivery_type").change(function(){

	trackingno($(this).val())

});



function trackingno(value){

	/* 18/01/2023 - Updated if condition [existing - if(value==1)]*/

	if((value==1) || (value=='')){

		$('.tracking_wrapper').addClass('displaynone');

	}else{

		$('.tracking_wrapper').removeClass('displaynone');

	}

}



$('.form').submit(function(){

	/* [09-12-2026] COCs and/or PSANs: at least one document */
	var cocqty 	= parseInt($('#quantity').val(), 10) || 0;
	var psanqty = $('.psan_wrapper').hasClass('displaynone') ? 0 : (parseInt($('#psan_quantity').val(), 10) || 0);

	if(cocqty + psanqty < 1){
		$('.qty_error').removeClass('displaynone');
		return false;
	}
	$('.qty_error').addClass('displaynone');

	coccalculation();

})



function coccalculation(){

	var coctype = $('.coc_type:checked').val();

	if((parseInt($('#quantity').val(), 10) || 0) <= 0) coctype = ''; //[09-12-2026] PSAN only: no COC cost, no delivery

	var deliverytype = $('.delivery_type').val();

	var quantity = $('#quantity').val();

	var	purchase_type_val = $('input[name="purchase_type"]:checked').val();


	

	var coctypeval = 0;
	/* 26/07/2023 */
	if(purchase_type_val == 6 )
	{
		coctypeval = parseFloat(cocsupplier) * quantity;
	}else
	{
		if(coctype==1) coctypeval = parseFloat(cocelectronic) * quantity;

		else if(coctype==2) coctypeval = parseFloat(cocpaperwork) * quantity;
	}

	

	coctypeval = parseFloat(removelastchr(coctypeval));

	

	var deliverytypeval = 0;

	if(coctype==2){

		if(deliverytype==1) deliverytypeval = parseFloat(collectedbypirb);

		else if(deliverytype==2) deliverytypeval = parseFloat(couriour);

		else if(deliverytype==3) deliverytypeval = parseFloat(postage);

	}

	deliverytypeval = parseFloat(removelastchr(deliverytypeval));

	

	/* [09-12-2026] PSANs (rate 27) on the same invoice; VAT covers COC + delivery + PSAN */
	var psanqty 	= $('.psan_wrapper').hasClass('displaynone') ? 0 : (parseInt($('#psan_quantity').val(), 10) || 0);
	var psanval 	= parseFloat(removelastchr((parseFloat(psanrate) || 0) * psanqty));

	var vat 	= parseFloat(vatpercentage);

	var vatval 	= 0;

	//if(coctypeval!=0){
	if((coctypeval + psanval)!=0){

		//vatval = parseFloat(((coctypeval + deliverytypeval) * vat)/100);
		vatval = parseFloat(((coctypeval + deliverytypeval + psanval) * vat)/100);

	}

	vatval = parseFloat(removelastchr(vatval));

	

	//var totalval = parseFloat(coctypeval + deliverytypeval + vatval);
	var totalval = parseFloat(coctypeval + deliverytypeval + psanval + vatval);

	$('#psan_cost_value').val(removelastchr(psanval));

	

	$('#cost_value').val(removelastchr(coctypeval));

	$('#delivery_cost').val(removelastchr(deliverytypeval));

	$('#vat').val(removelastchr(vatval));

	$('#total_due').val(currencyconvertor(totalval));

	$('#vat_percentage').val(vatpercentage);

}





</script>



