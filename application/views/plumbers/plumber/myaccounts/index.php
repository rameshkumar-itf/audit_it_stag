<?php
	$rootDir = '';
?>
<?php echo $notification; ?>
<div class="myaccount mt-3">
    <!-- <h1 class="heading">My Accounts</h1> -->
    <div class="row">
        <div class="account-table col-md-12">
            <div class="card primary--card">
            	<div class="search pt-2 pb-3 newsearch d-flex justify-content-between align-items-center gap-2" id="newSearch">
					<h2 class="title--secondary">My Invoices</h2>
				</div>
            	<form id="pyamentform" action="<?php echo $this->config->item('paymenturl'); ?>" method="post">
					<input id="merchant_id" name="merchant_id" value="<?php echo $this->config->item('paymentid'); ?>" type="hidden">
					<input id="merchant_key" name="merchant_key" value="<?php echo $this->config->item('paymentkey'); ?>" type="hidden">
					<input id="return_url" name="return_url" value="<?php echo base_url().$rootDir.'plumber/myaccounts/index/paymentsuccess'; ?>" type="hidden">
					<input id="cancel_url" name="cancel_url" value="<?php echo base_url().$rootDir.'plumber/myaccounts/index/paymentcancel';?>" type="hidden">
					<input id="notify_url" name="notify_url" value="<?php echo base_url().$rootDir.'plumber/myaccounts/index/paymentnotify'; ?>" type="hidden">
					<input id="name_first" name="name_first" type="hidden">
					<input id="name_last" name="name_last" type="hidden">
					<input id="email_address" name="email_address" type="hidden">
					<input type="hidden" id="totaldue1" class="form-control" readonly name="amount">
					<input id="item_name" name="item_name" value="registration" type="hidden">
					<input id="item_description" name="item_description" value="registration" type="hidden">
					<input type="hidden" name="custom_str1" id="paymentcustomdata">
					<input type="submit" name="submit" id="paymentsubmit" value="submit" style="display: none;">
				</form>                
                <div class="datas">
                    <table class="table datatables">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Invoice no</th>
                                <th>Date Invoiced</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment Date</th>
                                <th>Order Status</th>
                                <th></th>                                                
                            </tr>
                        </thead>                        
                    </table>                    
                </div>
            </div>
        </div>
    </div>
</div>
<script>
	$(function(){		
		var options = {
			lengthmenu: [10],
			lengthchange: '0',
			language: { "search":"", "searchPlaceholder": "Search","paginate" :{"next" : '<i class="fa-solid fa-chevron-right"></i>', "sPrevious":'<i class="fa-solid fa-chevron-left"></i>'},"emptyTable": "You have 0 available invoices."},  
			url 	: 	'<?php echo base_url().$rootDir."plumber/myaccounts/index/DTAccounts"; ?>',
			data	: 	{page : 'plumberaccount'},
			columns : 	[
							{ "data": "description" ,'class':'description', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; }},
							{ "data": "invoiceno", 'class':'invoice', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
							{ "data": "invoicedate", 'class':'indate', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
							{ "data": "invoicevalue", 'class':'value', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
							{ "data": "invoicestatus", 'class':'status', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
							{ "data": "paymentdate", 'class':'paydate', "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
							{ "data": "orderstatus", 'class':'order-status','orderable': false, "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } },
							{ "data": "action", 'class':'action','orderable': false, "render": function (data, type, row) { return '<div class="truncate"><div class="truncate-content">' + data + '</div></div>'; } }
						],
			target : [6],
			//sort : '0',
			order  : [[2,'desc'],[4,'asc'],[6,'asc']],
			rowid: 'invoiceno',
			initcomplete :  function(){
		          $(".dataTables_filter").detach().appendTo('#newSearch');
		       }
		};		
		ajaxdatatables('.datatables', options);
		$('.dataTables_paginate').addClass('next-prev');	
	});
</script>