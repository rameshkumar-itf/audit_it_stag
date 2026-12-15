<?php //test edit?>
<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">My Accounts</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/plumber/index'; ?>">Home</a></li>

				<li class="breadcrumb-item active">My Accounts</li>

			</ol>

		</div>

	</div>

</div>

<link rel="stylesheet" href="<?php echo base_url().'assets/css/font-awesome.min.css'; ?>">

<?php 

echo $notification; 

if($roletype=='1'){ echo isset($menu) ? $menu : ''; } 

?>

				

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<h4 class="card-title">Account Details for <?php echo $user_details['name']." ".$user_details['surname']?></h4>

			
			<?php
		 		/*if($invoicedetails){					
		                	$expirydate = $user_details['expirydate'];
		                	$expirydateminus90 =  strtotime($expirydate) - 7776000;
							$expirydateminus120 =  strtotime($expirydate.'- 120 days');
							$expirydateminus365 =  strtotime($expirydate.'- 365 days');
		                	$invoice_createddate = date('Y-m-d',strtotime($invoicedetails['created_at']));
		                 	$current_date=date("Y-m-d");
		                 	$date = date('Y-m-d', strtotime($invoice_createddate));
		                 	$diff=date_diff(date_create($invoice_createddate),date_create($current_date));                 
		                 	$invoicedateminus30= $diff->format("%a");
		                	$invoicestatus = $invoicedetails['status']; */
							/* NEW CPD 28/02/2022 */
		                 	/*if(($current_date > date("Y-m-d",$expirydateminus365) && ($invoicestatus!=0 ||  $invoicedateminus30 > 30 )&& ($user_details['plumberstatus'] =='1' || $user_details['plumberstatus'] =='7' || $user_details['plumberstatus'] =='8' || $user_details['plumberstatus'] =='2' || $user_details['plumberstatus'] =='3' || $user_details['plumberstatus'] =='6' )))  {
							?>
								<a href="javascript:void(0);" class="active_link_btn trigerr-btn" style="margin-left: 112px !important;">  Trigger Renewal</a>
						<?php } 
						}else{ 
		                	$expirydate = $user_details['expirydate'];
		                	$expirydateminus90 =  strtotime($expirydate) - 7776000;
							$expirydateminus120 =  strtotime($expirydate.'- 120 days');
							$expirydateminus365 =  strtotime($expirydate.'- 365 days');
		                	$current_date=date("Y-m-d"); */               	
		               		/* NEW CPD 28/02/2022 */
		                	/*if(($current_date > date("Y-m-d",$expirydateminus365) && ($user_details['plumberstatus'] =='1' || $user_details['plumberstatus'] =='7' || $user_details['plumberstatus'] =='8' || $user_details['plumberstatus'] =='2' || $user_details['plumberstatus'] =='3' || $user_details['plumberstatus'] =='6' )))  {
					?>
						<a href="javascript:void(0);" class="active_link_btn trigerr-btn" style="margin-left: 112px !important;">Trigger Renewal</a>
				<?php }
				}*/ ?>
				<?php
					$expirydate            = $user_details['expirydate'];
					$expirydateminus90     = strtotime($expirydate . ' -90 days');
					$expirydateminus120    = strtotime($expirydate . ' -120 days');
					$expirydateminus365    = strtotime($expirydate . ' -365 days');
					$current_date          = date("Y-m-d");
					$plumberstatus         = $user_details['plumberstatus'];

					if($invoicedetails){

						$invoice_createddate   = date('Y-m-d',strtotime($invoicedetails['created_at']));
						$diff                  = date_diff(date_create($invoice_createddate),date_create($current_date));
						$invoice_days          = $diff->format("%a");
						$invoicestatus         = $invoicedetails['status'];

						/*Plumber expired AND there is NOT an unpaid renewal invoice less than 1 year old*/
						if(($current_date > $expirydate	&&	!($invoicestatus == 0 && $invoice_days < 365))	&& ($plumberstatus =='3' || $plumberstatus =='6' || $plumberstatus =='2')) { ?>
							<a href="javascript:void(0);" class="active_link_btn trigerr-btn" style="margin-left: 112px !important;">Trigger Renewal</a>

				<?php 
						}
						/*Plumber active AND next renewal date is less than 3 months away*/
						else if(($current_date <= $expirydate && $current_date > date("Y-m-d",$expirydateminus90)) && ($plumberstatus =='1'|| $plumberstatus =='7' || $plumberstatus =='8')) {	?>
							<a href="javascript:void(0);" class="active_link_btn trigerr-btn" style="margin-left: 112px !important;">Trigger Renewal</a>
				<?php	}

					}else{

						/*No invoice Exists*/

						if(($current_date > $expirydate	) &&	($plumberstatus =='3' || $plumberstatus =='6' || $plumberstatus =='2')) {
				?>
							<a href="javascript:void(0);" class="active_link_btn trigerr-btn" style="margin-left: 112px !important;">Trigger Renewal</a>

				<?php
						}else if(($current_date <= $expirydate && $current_date > date("Y-m-d",$expirydateminus90))	&& ($plumberstatus =='1'|| $plumberstatus =='7' || $plumberstatus =='8') ) {
				?>
							<a href="javascript:void(0);" class="active_link_btn trigerr-btn" style="margin-left: 112px !important;">Trigger Renewal</a>

				<?php
						}
					}
				?>

				

				<div class="modalloader displaynone"></div>

				<div id="active" class="table-responsive m-t-40">

					<table class="table table-bordered table-striped datatables fullwidth">

						<thead>

							<tr>

								<th>Description</th>

								<th>Invoice Number</th>

								<th>Invoice Date</th>

								<th>Invoice Value</th>

								<th>Invoice Status</th>
								<th>Payment Date</th><!-- Added on 18/07/2022 -->
								<th>Order Status</th>

								<th>Action</th>	

							</tr>

						</thead>

					</table>

				</div>

				<h5 class="">Note: "Trigger Renewal" button will not available if active Invoice generated in last 30 days</h4>

			</div>

		</div>

	</div>

</div>



<script>

	$(function(){



$('.modalloader').html('<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" height="50"/>');

		

		var options = {

			url 	: 	'<?php echo base_url()."admin/plumber/index/DTAccounts"; ?>',

			data    : 	{ user_id : '<?php echo $id; ?>'},

			columns : 	[

							{ "data": "description" },

							{ "data": "invoiceno" },

							{ "data": "invoicedate" },

							{ "data": "invoicevalue" },

							{ "data": "invoicestatus" },
							{ "data": "paymentdate" },/* Added on 18/07/2022*/
							{ "data": "orderstatus" },

							{ "data": "action" }

						]			

		};

		

		ajaxdatatables('.datatables', options);



		$('.trigerr-btn').click(function(){

			$('.modalloader').removeClass('displaynone');

			$(this).prop('disabled', true);

			var form_data = new FormData();

	        form_data.append("id", '<?php echo $user_details['id']; ?>');



	        $.ajax({

		      	data: form_data,

		        type: 'POST',

		        url: '<?php echo base_url().'admin/plumber/index/triggerrenewal'; ?>',

		        contentType: false,  

	            cache: false,  

	            processData:false,

	            success:function(data)

		        {

		        	$('.modalloader').addClass('displaynone');

		        	sweetalertautoclose('Renewal triggered sucessfully.');

		        	location.reload();

		        }

		      });



		});



		$(document).on('click', '.regenerateinvoices', function(){			

			var inv_id = $(this).attr("data-inv_id");

			var user_id = $(this).attr("data-user_id");

	        

	        $('.modalloader').removeClass('displaynone');

			$(this).prop('disabled', true);



			var form_data = new FormData();

		    form_data.append("inv_id", inv_id);

		    form_data.append("user_id", user_id);		    



		    $.ajax({

				data: form_data,

			    type: 'POST',

			    url: '<?php echo base_url() . 'admin/plumber/index/regenerateinvoice'; ?>',

			    contentType: false,

		        cache: false,

		        processData:false,

		        success:function(data)

			    {

			    	// alert(data);

			        $('.modalloader').addClass('displaynone');

			        sweetalertautoclose('Invoices Regenerated sucessfully.');

			        location.reload();

			    }

			});		    

		});

	

	});

	

</script>

