<?php 
	$audit_percentage 		= (set_value('audit_percentage')) ? set_value('audit_percentage') : $getrecommendradio['audit_percentage'];
	$auditorcount 			= (set_value('auditorcount')) ? set_value('auditorcount') : $auditorcount;
	$coclogged 				= (set_value('coclogged')) ? set_value('coclogged') : $coclogged;

	$is_admin = (isset($userdetails['type']) && ($userdetails['type']=='1') ) ? "1":"";

	$today = new DateTime();
	$thisWeekSunday = clone $today;
	if ($today->format('w') == 0) {
	    $thisWeekSunday = $today;
	} else {
	    $thisWeekSunday->modify('last sunday');
	}

	$lastWeekMonday = clone $thisWeekSunday;
	$lastWeekMonday->modify('-6 days');

	$from_date = $lastWeekMonday->format('Y-m-d');
	$to_date   = $thisWeekSunday->format('Y-m-d');

	$default_ratio = 4.5;
	$default_operator = 'less';

?>	
<style>
.parenttable {border:none !important}
.childtable thead th{font-weight: unset !important;}
.parenttablecontent{background-color: #ddebf5;}
</style>
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">COC Allocation for Audit</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">COC Allocation for Audit</li>
			</ol>
		</div>
	</div>
</div>

<?php echo $notification; ?>

<div class="row">
	<div class="col-12">
		<div class="card">			
			<div class="card-body">
				<div class="col-md-12 text-right">
					<a href="<?php echo base_url().'admin/audits/cocallocate/index'; ?>" class="btn btn-primary">Click for more filter</a>				
				</div>
				<?php if($is_admin=='1' || (isset($checkpermission)  && $checkpermission=='1')){?>
					<form class="mt-4 form" action="" method="post" id="filter">								
						<h5 class="card-title">Find COCs to Allocate:</h5>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Start Date Range</label>
									<div class="input-group">
										<input type="text" autocomplete="off" class="form-control" id="start_date_range" name="start_date_range" data-date="datepicker" value="<?php echo $from_date;?>">
										<div class="input-group-append">
											<span class="input-group-text"><i class="icon-calender"></i></span>
										</div>
									</div>						
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>End Date Range</label>
									<div class="input-group">
										<input type="text" autocomplete="off" class="form-control" id="end_date_range" name="end_date_range" data-date="datepicker" value="<?php echo $to_date;?>">
										<div class="input-group-append">
											<span class="input-group-text"><i class="icon-calender"></i></span>
										</div>
									</div>							
								</div>
							</div>
							<div class="col-md-12">
								<div class="row form-group">									
									<div class="col-md-2">
										<label class="mt-3">Audit Ratio</label>	
									</div>
									<div class="col-md-2">
										<div class="input-group">	
											<div class="input-group-prepend">
									    		<span class="input-group-text audit_ratio_symbol" id="basic-addon2"><i class="fa fa-<?php echo $default_operator;?>-than" aria-hidden="true"></i></span>
									  		</div>						
											<input type="number" class="form-control" name="audit_ratio" id="audit_ratio" min="5" value="<?php echo $default_ratio;?>">
												
									  	</div>	
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="row form-group">
									<div class="col-md-2 mt-2">
										<div class="custom-control custom-checkbox">
											<input type="checkbox" id="compulsory_audit" name="compulsory_audit" value="1" class="custom-control-input">
											<label class="custom-control-label" for="compulsory_audit">Compulsory Audit</label>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 text-right">
								<button type="button" name="submit" value="submit" class="btn btn-primary search actionbtn">Search</button>
								<button type="button" name="reset" value="reset" class="btn btn-primary reset actionbtn">Reset</button>
								<input type="hidden" name="sort" class="sort" id="sort" value="">
								<input type="hidden" value="0" name="actionsrc" id="actionsrc">
							</div>
						</div>
						<h5 class="card-title">Special Audit:</h5>
						<div class="row">						
							<div class="col-md-12">
								<div class="form-group">
									<label>COC Number</label>
								</div>
								<div class="form-group">									
									<input type="text" class="form-control col-md-3" id="coc_number" name="coc_number" value="">
								</div>
							</div>
							<div class="col-md-12">
								<button type="button" name="submit" value="submit" class="btn btn-primary mt-3 allocate_queue">Allocate to Queue</button>
							</div>
						</div>							
					</form>
				<?php } ?>
				<div class="tableloader displaynone" style="margin-left: 45%;">
					<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" height="50" width="50">
				</div>
				<div class="tableaccordion table-responsive m-t-40 displaynone">
					<h4 class="card-title">Recommend Allocation Results</h4>
					<table class="parenttable datatables table table-bordered datatables fullwidth">
						<thead>
							<tr>
								<th>Plumber</th>
								<th>Reg Number</th>
								<th>Employee Company</th>
								<th>Employee City</th>
								<th>Employee Province</th>
								<th id="annual_ratio">Annual Audit Ratio<span class="sort_ratio"><i id="Asc" class="fas fa-sort-up"></i><i id="Desc" class="fas fa-sort-down"></i></span></th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody class="parenttablebody">
							<tr class="norecordfound displaynone"><td colspan="11">No Record Found</td></tr>
						</tbody>
					</table>	
					<div  class="text-center loadmorewrapper displaynone">
						<button id="loadmore" class="btn btn-success" data-iteration="0">Load More</button>
					</div>		
				</div>

				<div class="audit_queue displaynone m-t-30">
					<h4 class="card-title">Allocation Queue</h4>
						<table class="table table-bordered table-striped queue_table fullwidth m-t-15">
							<thead>
								<tr>
									<th>COC Number</th>
									<th>Installation Code(s) of COC</th>
									<th>Suburb</th>
									<th>City</th>
									<th>Province</th>
									<th class="auditor">Auditor Name</th>
									<th>Audit Allocation MTD</th>
									<th>Open Audits</th>
									<th>Allocate</th>
									<th>Cancel</th>
								</tr>
							</thead>
						</table>
					</form>
				</div>			
				<div class="audit_summary displaynone m-t-30">
					<h4 class="card-title">Audit Summary</h4>
					<div class="row">
						<div class="col-md-4">
							<p>Number COC recommended for audit:</p>
						</div>
						<div class="col-md-4">
							<input type="text" class="form-control markedcount" placeholder="Count of all COC marked for allocation" disabled>
						</div>
						<div class="col-md-4">
							<input type="text" class="form-control markedcountpercentage" placeholder="Count of all COC marked for allocation as a % of the cocs brought back per date range" disabled>
						</div>
					</div>
					<form action="" method="post">
						<table class="table table-bordered table-striped auditor_table fullwidth m-t-15">
							<thead>
								<tr>
									<th>Auditor Name</th>
									<th>Audit Allocation MTD</th>
									<th>Open Audits</th>
									<th>Allocation for above selection</th>
								</tr>
							</thead>
						</table>
				 <?php if($userdetails['type']=='1' || ($userdetails['type']=='2' && $checkpermission=='1')){?>
						<div class="text-right">
							<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#confirmmodal">Allocate Audits</button>
							<input type="hidden" name="adminid" id="adminid" value="<?php echo $userdetails['id'];?>">
							<button type="submit" class="summarysubmit displaynone"></button>
						</div>
				 <?php }?>
					</form>
				</div>	
			</div>
		</div>
	</div>
</div>
<div id="confirmmodal" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12 text-center">
						<div class="form-group">
							<h4 class="mb-15">Confirm that you wish to Allocate <span class="confirmcoc"></span> Audits.</h4>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<input type="text" class="form-control confirmtext" name="confirmtext" placeholder="Type in Yes to Confirm">
							<span class="tagline confirmtagline displaynone">Please fill with confirm text.</span>
						</div>
					</div>
					<div class="col-md-12 text-center">
						<button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-success confirmsubmit">Confirm</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$(function(){
		let today = new Date();
    	let thirtyFiveDaysAgo = new Date(); 
    	thirtyFiveDaysAgo.setDate(today.getDate() - 35);
    	console.log(thirtyFiveDaysAgo);
		datepicker('#start_date_range',['enddate'],{customstartdate:thirtyFiveDaysAgo});
		datepicker('#end_date_range',['enddate'],{customstartdate:thirtyFiveDaysAgo});
		$('#start_date_range').change(function(){
		   $("#end_date_range").val('');
		   $("#end_date_range").datepicker("destroy");
	       datepicker('#end_date_range',['enddate'],{customstartdate:$(this).datepicker('getDate')});
		});
		//datatable();		
		datatable();
		queuelist();
	});

	$('#annual_ratio').on('click', function(){
		var sort_val = $('#sort').val();
		if (sort_val == '') {
			$('#sort').val('Asc');
		}else if (sort_val == 'Asc'){
			$('#sort').val('Desc');
		}else if (sort_val == 'Desc') {
			$('#sort').val('Asc');
		}
		var id =$(this).attr('id');

		$('.tableaccordion').removeClass('displaynone');
		datatable(1);
		//$('.tableloader').addClass('displaynone');
	})

	$('.search').on('click',function(){		
		$('#actionsrc').val(1);
		datatable(1);
		//$('.tableloader').addClass('displaynone');	
		$('.tableaccordion').removeClass('displaynone');	
	});

	$('.reset').on('click',function(){		
		$('#coc_number, #audit_ratio').val('');
		$('#compulsory_audit').prop('checked', false);
		$('.tableaccordion').addClass('displaynone');
		$(document).find('.parenttablecontent').remove();
		$(document).find('.childrow').remove();
		$(document).find('.auditorallocate').remove();
		$('.audit_summary').addClass('displaynone');
		location.reload();
	});

	$(document).on('click', '#loadmore', function(){
		datatable(1);
	})

	function datatable(pagination=0){	
		$('.tableloader').removeClass('displaynone');	
		$('.actionbtn').hide();

		let page = parseInt($('#loadmore').attr('data-page')) || 0;
		const limit = 20;
		let start = page * limit;

		if (!pagination) {
		    page = 0;
		    start = 0;
		    $('#loadmore').attr('data-page', 0);
		}

		$('.norecordfound').addClass('displaynone');		

		if(pagination==0){
			$(document).find('.parenttablecontent').remove();
			$(document).find('.childrow').remove();
			$(document).find('.auditorallocate').remove();
			$('.audit_summary').addClass('displaynone');
		}		

		var url 	= 	'<?php echo base_url()."admin/audits/cocallocate/indexnew/new"; ?>';
		var data	= 	{ 
							coc_number			: $('#coc_number').val(), 
							compulsory_audit	: ($('#compulsory_audit').is(':checked')) ? $('#compulsory_audit').val() : '', 
							audit_ratio			: $('#audit_ratio').val(),
							start_date_range	: $('#start_date_range').val(),
							end_date_range		: $('#end_date_range').val(),
							sorting 			: $('#sort').val(), 
							iterationcount		: $('#loadmore').attr('data-iteration'),
							start 				: start,
   							length 				: limit
						};						

		ajax(url, data, '',  {
			beforesend: function(){ $('.tableloader').removeClass('displaynone');}, 
			success : function(result){
				var table = [];
				var insFilterHead = '';
				var thead='';
				if(insFilterHead!='')
				{
					thead = '<th>Compulsory Audit Type</th><th>Audits to allocates</th>';
				}
				$(result.data).each(function(i,v){					
					var row = '\
						<tr class="parenttablecontent" data-index="'+i+'" data-plumber="'+v.user_id+'">\
							<td>'+v.plumbername+'</td>\
							<td>'+v.regno+'</td>\
							<td>'+v.company+'</td>\
							<td>'+v.city+'</td>\
							<td>'+v.province+'</td>\
							<td>'+v.audit+'</td>\
							<td>'+v.coc_link+'</td>\
						</tr>\
						<tr class="childrow" id="childrow'+i+'">\
							<td colspan="11">\
								<div class="childwrapper" style="max-height: 350px;overflow: auto;">\
									<table class="childtable fullwidth">\
										<thead>\
											<tr>\
												<th>COC Number</th>\
												<th>Installation Code(s) of COC</th>\
												'+thead+'\
												<th>Suburb</th>\
												<th>City</th>\
												<th>Province</th>\
												<th>Add to Queue</th>\
											</tr>\
										</thead>\
										<tbody></tbody>\
									</table>\
								</div>\
							</td>\
						</tr>\
					';				
					table.push(row);
				});

				//$('.tableloader').addClass('displaynone');
				$('.tableaccordion').removeClass('displaynone');

				if(table.length > 0){
					$('.parenttable .parenttablebody').append(table.join(""));
					$('.loadmorewrapper').removeClass('displaynone');
					//$('#loadmore').attr('data-iteration', result.draw);
					$('#loadmore').attr('data-page', page + 1);
					// if(result.recordsTotal==result.draw){
					// 	$('.loadmorewrapper').addClass('displaynone');
					// }	
				}else{
					$('.loadmorewrapper').addClass('displaynone');
					if ($('.parenttable tbody tr').length <= 0) {
				        $('.norecordfound').removeClass('displaynone');
				    }					
				}

				$('.actionbtn').show();
				$('.tableloader').addClass('displaynone');
			}
		});
	}

	function datatable1(destroy=0){	

		//$('.norecordfound').addClass('displaynone');		

		$('.norecordfound').addClass('displaynone');		

		if(destroy==0){
			$(document).find('.parenttablecontent').remove();
			$(document).find('.childrow').remove();
			$(document).find('.auditorallocate').remove();
			$('.audit_summary').addClass('displaynone');
		}

		var options = {
			url 	: '<?php echo base_url()."admin/audits/cocallocate/indexnew/new"; ?>',
			data    :   { 
							coc_number			: $('#coc_number').val(), 
							compulsory_audit	: ($('#compulsory_audit').is(':checked')) ? $('#compulsory_audit').val() : '', 
							audit_ratio			: $('#audit_ratio').val(),
							start_date_range	: $('#start_date_range').val(),
							end_date_range		: $('#end_date_range').val(),
							sorting 			: $('#sort').val(), 
							actionsrc 			: $('#actionsrc').val(), 
						},  
			destroy :   destroy, 
			columns : 	[		
					{ "data": "plumbername" },
					{ "data": "regno" },
					{ "data": "company" },
					{ "data": "city" },
					{ "data": "province"},
					{ "data": "audit" },
					{ "data": "coc_link" }		
			],
			sort : '0',
			createdrow : createdrow,
			//target : [5],
			
			//order : [[4, 'asc']]
			
		};
		$('.tableaccordion').removeClass('displaynone');
		$('.tableloader').addClass('displaynone');
		ajaxdatatables('.datatables', options);
	}	

	function createdrow(row, data, dataIndex){
		$(row).addClass('parenttablecontent');
		$(row).attr('data-index',dataIndex);
		var insFilterHead = '';
		var thead='';
		if(insFilterHead!='')
		{
			thead = '<th>Compulsory Audit Type</th><th>Audits to allocates</th>';
		}
		var childRow = '<tr class="childrow" id="childrow'+dataIndex+'">\
				<td colspan="11">\
					<div class="childwrapper" style="max-height: 350px;overflow: auto;">\
						<table class="childtable">\
							<thead>\
								<tr>\
									<th>COC Number</th>\
									<th>Installation Code(s) of COC</th>\
									'+thead+'\
									<th>Suburb</th>\
									<th>City</th>\
									<th>Province</th>\
									<th>Add to Queue</th>\
								</tr>\
							</thead>\
							<tbody></tbody>\
						</table>\
					</div>\
				</td>\
			</tr>';
        
		setTimeout(function(){
	        $(row).after(childRow);
	    }, 0);
	}

	$(document).on('click', '.cocaccordion', function(){
		console.log('enters');
		var _this					= $(this);
		var rowindex				= $(this).parent().parent().attr('data-index');
		var userid 					= $(this).attr('data-user-id');
		var coc_count 				= $(this).attr('data-coc-count');
		var max_allocate_plumber 	= $('#max_allocate_plumber').val();	

		_this.parent().parent().toggleClass("open").next(".childrow").toggleClass("open");	

		if(_this.parent().parent().hasClass("open")){
			_this.parent().find('.fa-caret-down').removeClass('displaynone');
			_this.parent().find('.fa-caret-up').addClass('displaynone');
		}else{
			_this.parent().find('.fa-caret-down').addClass('displaynone');
			_this.parent().find('.fa-caret-up').removeClass('displaynone');
		}

		$(document).find('#childrow'+rowindex+' .removecoc').remove();

		console.log(rowindex);

		// _this.closest('tr').toggleClass("open").next(".childrow").toggleClass("open");    

	    // _this.find('.fa-caret-down').toggleClass('displaynone', !_this.closest('tr').hasClass('open'));
	    // _this.find('.fa-caret-up').toggleClass('displaynone', _this.closest('tr').hasClass('open'));

		/* 02/12/2022 */		
		var insFilter = '';
		var data = {
			user_id					: userid, 
			coc_count				: coc_count, 
			coc_number				: $('#coc_number').val(), 
			compulsory_audit		: ($('#compulsory_audit').is(':checked')) ? $('#compulsory_audit').val() : '', 
			audit_ratio				: $('#audit_ratio').val(),
			start_date_range		: $('#start_date_range').val(),
			end_date_range			: $('#end_date_range').val(),
			installation_type		: ($('#compulsory_audit').is(':checked')) ? $('#installation_type').val() : '', /* 06/10/2022 */
		}

		ajax('<?php echo base_url()."admin/audits/cocallocate/indexnew/coc_new"; ?>', data, '', {
			success: function(data){		

				if(data.result.length > 0){
					var table = [];					

					$(data.result).each(function(i, v){
						
						/*var installationcode = (v.installationcode.charAt(0)==',') ? v.installationcode.substring(1) : v.installationcode;*/

						var installationcode = (v.installationcode || '').toString();

					    if (installationcode.startsWith(',')) {
					        installationcode = installationcode.substring(1);
					    }

						var tbody 	='';												

						var data 	='\
							<tr class="removecoc">\
								<td>'+v.coc_id+'</td>\
								<td>'+installationcode+'</td>\
								'+tbody+'\
								<td>'+v.suburbname+'</td>\
								<td>'+v.cityname+'</td>\
								<td>'+v.provincename+'\
									<input type="hidden" class="auditor_id" value="">\
									<input type="hidden" class="plumber_id" id="plumber_id_'+v.coc_id+'" value="'+userid+'">\
								</td>\
								<td><input type="checkbox" name="queue" class="queue" data-cocid="'+v.coc_id+'" data-plumber="'+userid+'"></td>\
							</tr>\
						'; 
						table.push(data);
					});
					$('#childrow'+rowindex+' tbody').append(table.join(''));
				}
			}
		});
	});

	$(document).on('click', '.queue', function(){
		var _thistr			= $(this).parent().parent();
		var parenttable 	= $(this).parent();

	    var childRow = $(this).closest('.childrow'); 
    	var parentRow = childRow.prev('.parenttablecontent');
    	var table = childRow.find('.childtable'); 

    	var rowCount = table.find('tbody tr').length;
	    if (rowCount <= 1) {
	        //table.find('thead').hide();
	        parentRow.hide();
	        childRow.addClass('displaynone');
	    }
		queueaction(_thistr, 'insert');
		_thistr.remove();
	});

	$(document).on('click', '.cancel', function(){
		$(document).find('.parenttablecontent').removeClass('open');
		$(document).find('.childrow').removeClass('open');
		$(document).find('.fa-caret-up').removeClass('displaynone');
		$(document).find('.fa-caret-down').addClass('displaynone');
		
		/* Remove from Audit Summary 21-05-2026 */

		var cocid = $(this).attr('data-cocid');
		var auditorid = $('#auditor_id_'+cocid).val();

		removeauditsummary(cocid, auditorid);
		/* Remove from Audit Summary 21-05-2026 end*/


		queueaction($(this).parent().parent(), 'delete');
		$(this).parent().parent().remove();
		var item = $(this).data('plumber');
		var parentRow = $('tr.parenttablecontent[data-plumber="'+item+'"]');
		if(parentRow.length === 0) {
			datatable();return;
		}
		$('tr.parenttablecontent[data-plumber="'+item+'"]').show();
		$('tr.parenttablecontent[data-plumber="'+item+'"]').nextAll('tr.childrow').first().removeClass('displaynone');
	});	

	function queueaction(_this, type){
		var cocid = _this.find('td:eq(0)').text();
		var length = _this.find('td').length;

		
		if (length > '7') {
			var auditorid = ($(document).find('#auditor_id_'+cocid).length && $(document).find('#auditor_id_'+cocid).val()!=0) ? $(document).find('#auditor_id_'+cocid).val() : _this.find('td:eq(6) .auditor_id').val();
			var data = {

				coc_id 				: _this.find('td:eq(0)').text(),
				installation_code 	: _this.find('td:eq(1)').text(),
				suburb 				: _this.find('td:eq(4)').text(),
				city 				: _this.find('td:eq(5)').text(),
				province 			: _this.find('td:eq(6)').text(),
				plumber_id 			: _this.find('td:eq(6) .plumber_id').val(),
				auditor_id 			: auditorid,
				type				: type
			}
		}else {
			var auditorid = ($(document).find('#auditor_id_'+cocid).length && $(document).find('#auditor_id_'+cocid).val()!=0) ? $(document).find('#auditor_id_'+cocid).val() : _this.find('td:eq(4) .auditor_id').val();
			var data = {

				coc_id 				: _this.find('td:eq(0)').text(),
				installation_code 	: _this.find('td:eq(1)').text(),
				suburb 				: _this.find('td:eq(2)').text(),
				city 				: _this.find('td:eq(3)').text(),
				province 			: _this.find('td:eq(4)').text(),
				plumber_id 			: _this.find('td:eq(4) .plumber_id').val(),
				auditor_id 			: auditorid,
				type				: type
			}
		}	

		ajax('<?php echo base_url()."admin/audits/cocallocate/index/actionQueue"; ?>', data, '', {success: function(response){ 
			// queuelist('new'); 
			 	if(type === 'insert'){
                    console.log('Queue inserted');
                    $('.audit_queue').removeClass('displaynone');
					console.log('data', data);
					appendsinglequeue(cocid);
                }
                else if(type === 'update'){
                    console.log('Queue updated');

                }
                else if(type === 'delete'){

                    console.log('Queue deleted');

                    if($('.queue_table .removequeue').length < 1){
                        $('.audit_queue').addClass('displaynone');
                    }
                }
		}});
	}

	function queuelist(mode=""){		

		ajax('<?php echo base_url()."admin/audits/cocallocate/index/getQueue"; ?>', {}, '', {beforesend: function(){ /*$('.tableloader').removeClass('displaynone');*/}, 

		success: function(data){
			if(data.result.length > 0){
				var table 			= [];

				//$('.tableloader').addClass('displaynone');
				$('.audit_queue').removeClass('displaynone');
				$(document).find('.queue_table .removequeue').remove();

				$(data.result).each(function(i, v){	

					var auditorname 	= '';
					var allowedaudit 	= '0';
					var mtd				= '0';
					var openaudit		= '0';
					var checkallocate 	= ($(document).find('.postcocid[value="'+v.coc_id+'"]').length > 0) ? 'checked="checked"' : '';			

					var auditoridset = 0;

					// if(mode==""){
						if(v.auditor_id != 0){
							// console.log('auditoridset', v.auditor_id);
							//var autoresult 		= userautocomplete([], ['', 5, {auditorid : v.auditor_id, row : '1'}], '', 1);
							auditoridset = v.auditor_id;
							auditorname = v.auditor_name;
							allowedaudit = v.allowedaudit;
							mtd = v.mtd;
							openaudit = v.openaudit;
						}
						else{
							console.log('auditoridset', 0);
							var autoresult 		= userautocomplete([], ['', 5, {suburb : v.suburb,city : v.city, province : v.province, row : '1'}], '', 1);
							$(autoresult).each(function(index, values){
								if(values==null) return false;
								auditoridset	= values.id;
								auditorname 	= values.name;
								allowedaudit 	= values.allowedaudit;
								mtd				= values.mtd;
								openaudit		= values.openaudit;
							});
						}

						
					// }

						var data 	= '\
							<tr class="removequeue">\
								<td>'+v.coc_id+'</td>\
								<td>'+v.installation_code+'</td>\
								<td>'+v.suburb+'</td>\
								<td>'+v.city+'</td>\
								<td>'+v.province+'</td>\
								<td>\
									<select class="form-control auditor_search" id="auditor_search_'+v.coc_id+'" data-cocid="'+v.coc_id+'" data-suburb="'+v.suburb+'"  data-city="'+v.city+'"  data-province="'+v.province+'" data-allowedaudit="'+allowedaudit+'" data-ins_code="'+v.installation_code+'" value="'+auditorname+'" style="width:100px"></select>\
									<input type="hidden" class="auditor_id" id="auditor_id_'+v.coc_id+'" value="'+auditoridset+'">\
									<input type="hidden" class="plumber_id" id="plumber_id_'+v.coc_id+'" value="'+v.plumber_id+'">\
									<div class="auditor_suggestion" id="auditor_suggestion_'+v.coc_id+'"></div>\
								</td>\
								<td class="">'+mtd+'</td>\
								<td class="openaudit">'+openaudit+'</td>\
								<td><input type="checkbox" name="allocate" class="allocate" data-cocid="'+v.coc_id+'" '+checkallocate+'></td>\
								<td><input type="checkbox" name="cancel" class="cancel" data-cocid="'+v.coc_id+'" data-plumber="'+v.plumber_id+'" ></td>\
							</tr>\
						'; 

						table.push(data);
						// auditor_list(v);	
						$('.queue_table').append(data);
						userautocomplete(['#auditor_search_'+v.coc_id, '#auditor_id_'+v.coc_id, '#auditor_search_'+v.coc_id], ["", 5, {suburb : v.suburb,city : v.city,province : v.province,plumber:v.plumber_id,code:v.installation_code}], auditextras,'','select');
						// $('#auditor_search_'+v.coc_id).select2();
						var selector = '#auditor_search_'+v.coc_id;
						initializeSelect2(selector);

				});

				$("input[type=text]").keyup(function(){ 
					var id="#auditor_suggestion_"+$(this).data("cocid");
					var text=$(this).val();
					if(text.length==0)
						$(id).css('display','none');
					else
						$(id).css('display','block'); 
				});			

			}else{
				//$('.tableloader').addClass('displaynone');
				$('.audit_queue').addClass('displaynone');
			}
			setTimeout(function(){
		 		auditor_list();
		 		// $('.tableloader').addClass('displaynone');
	        },1000);		
		}});	
	}

	function initializeSelect2(selector) {
	    $(selector).select2({
	        templateResult: function(data) {
	            if (!data.element) {
	                return data.text;
	            }
	            var $element = $(data.element);
	            var backgroundColor = $element.attr('style') ? $element.css('background-color') : '';
	            var $wrapper = $('<span class="auditors_list"></span>').text(data.text);
	            if (backgroundColor) {
	                $wrapper.css('background-color', backgroundColor);
	            }
	            return $wrapper;
	        },
	        templateSelection: function(data) {
	            if (!data.element) {
	                return data.text;
	            }
	            var $element = $(data.element);
	            var backgroundColor = $element.attr('style') ? $element.css('background-color') : '';
	            var $wrapper = $('<span class=""></span>').text(data.text);
	            if (backgroundColor) {
	                $wrapper.css('background-color', backgroundColor);
	            }
	            return $wrapper;
	        }
	    });
	}

	function auditor_list(){
		 $('.queue_table').each(function() {

	        $(this).find('tr:gt(0)').each(function() {

	            var sixthColumn = $(this).find('td').eq(5);
	            var select 		= sixthColumn.find('select');
	            var cocid 		= select.attr('data-cocid');
	            var suburb 		= select.attr('data-suburb');
	 			var city 		= select.attr('data-city');
				var province 	= select.attr('data-province');
				var ins_code  	= select.attr('data-ins_code');
				var plumber 	= $('#plumber_id_'+cocid).val();
	 			var auditor 	= $("#auditor_id_"+cocid).val();  

	 			if (auditor != '0') {
	 				$('#auditor_search_' + cocid).val(auditor).trigger('change');	
	 			}
	        });
	    });
	}

	$(document).on('change', '.auditor_search', function(){

	 	var cocid 		= $(this).attr('data-cocid');
	 	var value       = $(this).val();
	 	var auditor_    = $("#auditor_id_"+cocid).val();

	 	if (value != null && auditor_ != value) {

			/* Remove previous auditor from summary on 21-05-2026 */
			removeauditsummary(cocid, auditor_);
			var allocateChecked = $('.allocate[data-cocid="'+cocid+'"]').is(':checked');
			/* Remove previous auditor from summary on 21-05-2026 end*/


	 		var select 		= $(this);
	 		var this_td 	= $(this).closest('td');
		 	var mtd_td  	= this_td.next('td');
		 	var open_audit  = mtd_td.next('td');
		 	var auditor_set = $("#auditor_id_"+cocid);
	 		var data  	= {
	 					type 	: 'update',
	 					coc_id 	: cocid,
	 					auditor_id : value
	 				}
	 		ajax('<?php echo base_url()."admin/audits/cocallocate/index/actionQueue"; ?>', data, '', {success: function(data){ 
	 				var autoresult 		= userautocomplete([], ['', 5, {auditorid : value, row : '1'}], '', 1);
	 				$(autoresult).each(function(index, values){
						if(values==null) return false;
						select.attr('data-allowedaudit',values.allowedaudit);
						select.attr('value',values.name);
						mtd_td.text(values.mtd);
						open_audit.text(values.openaudit);
						auditor_set.val(values.id);

						// Add new auditor summary
						if(allocateChecked){
							auditsummary(cocid,$('#plumber_id_'+cocid).val(),values.id,	values.name,values.mtd,	values.openaudit);
						}
					});
	 			}
	 		});
	 	}
	});

	function auditextras(_this, openaudit, mtd, allowedaudit){
		_this.attr('data-allowedaudit', allowedaudit);
		_this.parent().parent().find('td:nth-child(7)').text(mtd);
		_this.parent().parent().find('td:nth-child(8)').text(openaudit);
		queueaction(_this.parent().parent(), 'update');
	}

	$(document).on('keyup', '#user_search', function(){
		$("#user_id").val('');
		userautocomplete(['#user_search', '#user_id', '#user_suggestion'], [$(this).val(), 3]);
	});

	$(document).on('click', '.allocate', function(){		

		var _thistr			= $(this).parent().parent();
		if($(this).attr('data-automation')=='1'){
			var suburbname 		= _thistr.find('td:nth-child(3)').text();
			var cityname 		= _thistr.find('td:nth-child(4)').text();
			var provincename 	= _thistr.find('td:nth-child(5)').text();		

			var autoresult 		= userautocomplete([], ['', 5, {suburb : suburbname,city : cityname,province : provincename}], '', 1);

			$(autoresult).each(function(ii, vv){

				$(vv).each(function(index, values){
					var postauditorname1 		= values.name;
					var postauditorid1 			= values.id;
					var openaudit1 				= values.openaudit;
					var allowedaudit1 			= values.allowedaudit;
					var mtd1 					= values.mtd;
					var dynamicallowedaudit1 	= (parseInt($(document).find('.postauditorid[value="'+postauditorid1+'"]').length) + parseInt(openaudit1));				

					if(allowedaudit1 <= dynamicallowedaudit1){
						return;
					}

					_thistr.find('.auditor_search').attr('data-allowedaudit', allowedaudit1).val(postauditorname1);
					_thistr.find('.auditor_id').val(postauditorid1);
					_thistr.find('td:nth-child(7)').text(mtd1);
					_thistr.find('td:nth-child(8)').text(openaudit1);
					return false;
				});
			});
		}


		$(this).removeAttr('data-automation');		

		var cocid 			= $(this).attr('data-cocid');
		var auditorsearch	= _thistr.find('#auditor_search_'+cocid);
		var auditorid 		= _thistr.find('#auditor_id_'+cocid).val();
		/* 17/08/2024 */
		var auditorname 	= _thistr.find('#auditor_search_'+cocid).attr('value');
		var plumberid 		= _thistr.find('#plumber_id_'+cocid).val();
		var mtd 			= _thistr.find('td:nth-child(7)').text();
		var openaudit 		= _thistr.find('td:nth-child(8)').text();

		if(auditorid==''){
			$(this).prop('checked', false);
			_thistr.find('#auditor_id_'+cocid).focus();
			return false;
		}

		if($(this).is(':checked')){
			var allowedaudit 		= auditorsearch.attr('data-allowedaudit');
			var dynamicallowedaudit = (parseInt($(document).find('.postauditorid[value="'+auditorid+'"]').length) + parseInt(openaudit));

			if(allowedaudit <= dynamicallowedaudit){
				sweetalertautoclose('Auditor has reached maximum no of allocation.');
				$(this).prop('checked', false);
				return false;
			}

			auditsummary(cocid, plumberid, auditorid, auditorname, mtd, openaudit);		

			var coclength 		= $(document).find('.auditorcocid').length;
			var nococrecommended = '<?php echo ($audit_percentage / 100 ); ?>';
			var auditorcount = '<?php echo $auditorcount; ?>';
			var coclogged = '<?php echo $coclogged; ?>';

			// Number COC recommended - Calculation
			var recommendednumber = ( nococrecommended * parseInt(coclogged) ) - (parseInt(auditorcount) -  parseInt(coclength) ) ;
			// Current Audit Radio - Calculation				
			var auditradiovalue = ((( parseInt(auditorcount) + parseInt(coclength) )*100)   / parseInt(coclogged));

			var auditradiovaluedecialtwo = parseFloat(auditradiovalue).toFixed(2);
			var auditradiovaluedecialtwo = auditradiovaluedecialtwo+'%';	

			$('.confirmcoc').text(coclength);	

			$('.markedcount').val(parseFloat(recommendednumber).toFixed(2)); // Pass Number COC recommended value

			$('.markedcountpercentage').val(auditradiovaluedecialtwo)+'%'; // Pass Current Audit Radio value
		}else{
			removeauditsummary(cocid, auditorid);
		}
	});

	function removeauditsummary(cocid, auditorid=''){
		if(auditorid!=''){
			$(document).find('.auditorcocid[data-auditorcocid="'+cocid+'"]').remove();
			if($(document).find('.auditorallocate[data-auditorid="'+auditorid+'"]').find('.auditorcocid').length==0){
				$(document).find('.auditorallocate[data-auditorid="'+auditorid+'"]').remove();
			}else{
				var auditval = $(document).find('.auditorallocate[data-auditorid="'+auditorid+'"] td:nth-child(4) span').text();
				$(document).find('.auditorallocate[data-auditorid="'+auditorid+'"] td:nth-child(4) span').text(parseInt(auditval)-1);	
			}
		}else{
			var cocidremove = $(document).find('.auditorcocid[data-auditorcocid="'+cocid+'"]');		

			if(cocidremove.parent().find('.auditorcocid').length < 2){
				cocidremove.parent().parent().remove();
			}else{
				var auditval = cocidremove.parent().parent().find('td:nth-child(4) span').text();
				cocidremove.parent().parent().find('td:nth-child(4) span').text(parseInt(auditval)-1);
			}
		}

		if($(document).find('.auditorallocate').length==0) $('.audit_summary').addClass('displaynone');
	}

	var auditorcount = 1;

	function auditsummary(cocid, plumberid, auditorid, auditorname, mtd, openaudit){

		var checkauditor 	= 	$(document).find('.auditorallocate[data-auditorid="'+auditorid+'"]').length;
		var appendfield		= 	'<div class="auditorcocid" data-auditorcocid="'+cocid+'">\
									<input type="hidden" name="allocate['+(auditorcount)+'][auditorid]" class="postauditorid" value="'+auditorid+'">\
									<input type="hidden" name="allocate['+(auditorcount)+'][plumberid]" class="postplumberid" value="'+plumberid+'">\
									<input type="hidden" name="allocate['+(auditorcount++)+'][cocid]" class="postcocid" value="'+cocid+'">\
								</div>';

		if(checkauditor > 0){

			var auditval = $(document).find('.auditorallocate[data-auditorid="'+auditorid+'"] td:nth-child(4) span').text();
			$(document).find('.auditorallocate[data-auditorid="'+auditorid+'"] td:nth-child(4) span').text(parseInt(auditval)+1);
			$(document).find('.auditorallocate[data-auditorid="'+auditorid+'"] td:nth-child(4)').append(appendfield);
		}else{

			var auditortable = 	'<tr data-auditorid="'+auditorid+'" class="auditorallocate">\
									<td>'+auditorname+'</td>\
									<td>'+mtd+'</td>\
									<td>'+openaudit+'</td>\
									<td>\
										<span>1</span>\
										'+appendfield+'\
									</td>\
								</tr>';

			$('.auditor_table').append(auditortable);	
			$('.audit_summary').removeClass('displaynone');
		}
	}

	$('.confirmsubmit').click(function(){
		$('.confirmtagline').addClass('displaynone');	

		if($('.confirmtext').val().toLowerCase()=='yes'){
			$('.summarysubmit').click();
		}else{
			$('.confirmtagline').removeClass('displaynone');
		}
	});
	/*** Start - 08/09/2022 ***/
	$(document).on('click','.plumber_report',function(){
		var element = $(this);
		var plumber_id = $(this).attr('data-user-id');
		var report_type = $(this).attr('data-fetch-report');
		var url = '<?php echo base_url()."admin/audits/cocallocate/index/getPlumberReport"; ?>';
		var data = {plumber_id:plumber_id,report_type:report_type};
		ajax(url, data, '',  {
			beforesend: function(){ element.hide();element.after('<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" id="rating_loader_'+plumber_id+'" height="50" width="50">');}, 
			success : function(result){		
				$('#rating_loader_'+plumber_id).remove();
				element.after('<span>'+result.report+'</span>');
			}
		});	
	});
	/*** End ***/
	/*** Start - 06/10/2022 ***/
	$(document).on('change','#compulsory_audit',function(){
		$('#installation_section').addClass('displaynone');
		if($('#compulsory_audit').is(':checked'))
		{
			$('#installation_section').removeClass('displaynone');
		}
	});
	/*** End ***/

	$(document).on('click', '.allocate_queue', function(){	
		var coc_number			= $('#coc_number').val();		
		if(coc_number!=''){
			ajax('<?php echo base_url()."admin/audits/cocallocate/indexnew/getcoc"; ?>', {coc_number:coc_number}, '', {
				success: function(data){
					if(data.result){
						var response = data.result;	

						if(response.coc_status != '2' ){
							sweetalertautoclose('The entered coc is not in the logged status.','',5000);
						}else{

							var data = {
								coc_id 				: response.coc_id,
								installation_code 	: response.installationcode,
								suburb 				: response.suburbname,
								city 				: response.cityname,
								province 			: response.provincename,
								plumber_id 			: response.user_id,
								type				: 'insert'
							}	
							ajax('<?php echo base_url()."admin/audits/cocallocate/index/actionQueue"; ?>', data, '', {
								success: function(response){ 
									// queuelist(); 
									appendQueueRow(data);

								}
							});
						}
						$('#coc_number').val('');
					}else{
						sweetalertautoclose('The entered coc is not in the logged status. Please try another one.','',5000);
						$('#coc_number').val('');
					}
				}
			});
		}		
	});

	/*$(document).ready(function() {
	  let originalHTML = $('.audit_ratio_symbol').html(); 
	  console.log(originalHTML);

	  $('#audit_ratio').focus(function() {
	    $(this).val(''); 
	    $('.audit_ratio_symbol').html('<i class="fa fa-less-than"></i>'); 
	  });

	  $('#audit_ratio').on('input', function() {
	    if ($(this).val().length > 0) {
	      $('.audit_ratio_symbol').html('<i class="fa fa-less-than"></i>');
	    } else {
	      $('.audit_ratio_symbol').html('<i class="fa fa-greater-than"></i>');
	    }
	  });

	  $('#audit_ratio').blur(function() {
	    if ($(this).val().length === 0) {
	      $('.audit_ratio_symbol').html(originalHTML);
	    } else {
	      $('.audit_ratio_symbol').html('<i class="fa fa-less-than"></i>');
	    }
	  });
	});*/


	function appendsinglequeue(id){		

		ajax('<?php echo base_url()."admin/audits/cocallocate/index/getQueueRow"; ?>', {'coc_id': id}, '', {beforesend: function(){ $('.tableloader').removeClass('displaynone');}, 

		success: function(data){
			console.log('appendsinglequeue', data);
			if(data){		

				var v = data;

				var auditorname 	= '';
				var allowedaudit 	= '0';
				var mtd				= '0';
				var openaudit		= '0';
				var checkallocate 	= ($(document).find('.postcocid[value="'+v.coc_id+'"]').length > 0) ? 'checked="checked"' : '';			

				var auditoridset = 0;

				console.log('auditoridset', 0);

				if(v.auditor_id != 0){
					// console.log('auditoridset', v.auditor_id);
					//var autoresult 		= userautocomplete([], ['', 5, {auditorid : v.auditor_id, row : '1'}], '', 1);
					auditoridset = v.auditor_id;
					auditorname = v.auditor_name;
					allowedaudit = v.allowedaudit;
					mtd = v.mtd;
					openaudit = v.openaudit;
				}
				else{
					console.log('auditoridset', 0);
					var autoresult 		= userautocomplete([], ['', 5, {suburb : v.suburb,city : v.city, province : v.province, row : '1'}], '', 1);
					$(autoresult).each(function(index, values){
						if(values==null) return false;
						auditoridset	= values.id;
						auditorname 	= values.name;
						allowedaudit 	= values.allowedaudit;
						mtd				= values.mtd;
						openaudit		= values.openaudit;
					});
				}

				var row 	= '\
					<tr class="removequeue">\
						<td>'+v.coc_id+'</td>\
						<td>'+v.installation_code+'</td>\
						<td>'+v.suburb+'</td>\
						<td>'+v.city+'</td>\
						<td>'+v.province+'</td>\
						<td>\
							<select class="form-control auditor_search" id="auditor_search_'+v.coc_id+'" data-cocid="'+v.coc_id+'" data-suburb="'+v.suburb+'"  data-city="'+v.city+'"  data-province="'+v.province+'" data-ins_code="'+v.installation_code+'" style="width:100px"></select>\
							<input type="hidden" class="auditor_id" id="auditor_id_'+v.coc_id+'" value="0">\
							<input type="hidden" class="plumber_id" id="plumber_id_'+v.coc_id+'" value="'+v.plumber_id+'">\
							<div class="auditor_suggestion" id="auditor_suggestion_'+v.coc_id+'"></div>\
						</td>\
						<td class="">'+mtd+'</td>\
						<td class="openaudit">'+openaudit+'</td>\
						<td><input type="checkbox" name="allocate" class="allocate" data-cocid="'+v.coc_id+'" '+checkallocate+'></td>\
						<td><input type="checkbox" name="cancel" class="cancel" data-cocid="'+v.coc_id+'" data-plumber="'+v.plumber_id+'" ></td>\
					</tr>\
				'; 

				$('.queue_table').append(row);
				userautocomplete(['#auditor_search_'+v.coc_id, '#auditor_id_'+v.coc_id, '#auditor_search_'+v.coc_id], ["", 5, {suburb : v.suburb,city : v.city,province : v.province,plumber:v.plumber_id,code:v.installation_code}], auditextras,'','select');
				var selector = '#auditor_search_'+v.coc_id;
				initializeSelect2(selector);


				$("input[type=text]").keyup(function(){ 
					var id="#auditor_suggestion_"+$(this).data("cocid");
					var text=$(this).val();
					if(text.length==0)
						$(id).css('display','none');
					else
						$(id).css('display','block'); 
				});			

			}else{
				$('.audit_queue').addClass('displaynone');
			}
			setTimeout(function(){
		 		auditor_list();
		 		$('.tableloader').addClass('displaynone');
	        },1000);		
		}});	
	}

	function appendQueueRow(v)
	{
		var row = '\
		<tr class="removequeue" data-cocid="'+v.coc_id+'">\
			<td>'+v.coc_id+'</td>\
			<td>'+v.installation_code+'</td>\
			<td>'+v.suburb+'</td>\
			<td>'+v.city+'</td>\
			<td>'+v.province+'</td>\
			<td>\
				<select class="form-control auditor_search" \
					id="auditor_search_'+v.coc_id+'" \
					data-cocid="'+v.coc_id+'" \
					data-suburb="'+v.suburb+'" \
					data-city="'+v.city+'" \
					data-province="'+v.province+'" \
					data-ins_code="'+v.installation_code+'" \
					style="width:100px">\
				</select>\
				<input type="hidden" class="auditor_id" id="auditor_id_'+v.coc_id+'" value="0">\
				<input type="hidden" class="plumber_id" id="plumber_id_'+v.coc_id+'" value="'+v.plumber_id+'">\
				<div class="auditor_suggestion" id="auditor_suggestion_'+v.coc_id+'"></div>\
			</td>\
			<td>0</td>\
			<td>0</td>\
			<td><input type="checkbox" class="allocate" data-cocid="'+v.coc_id+'"></td>\
			<td><input type="checkbox" class="cancel" data-cocid="'+v.coc_id+'" data-plumber="'+v.plumber_id+'"></td>\
		</tr>';

		$('.queue_table').append(row);
		userautocomplete(['#auditor_search_'+v.coc_id, '#auditor_id_'+v.coc_id, '#auditor_search_'+v.coc_id], ["", 5, {suburb : v.suburb,city : v.city,province : v.province,plumber:v.plumber_id,code:v.installation_code}], auditextras,'','select');
		let selector = '#auditor_search_'+v.coc_id;
		initializeSelect2(selector);
	}

</script>