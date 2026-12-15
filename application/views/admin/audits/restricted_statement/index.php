<?php 



	$audit_percentage 				= (set_value('audit_percentage')) ? set_value('audit_percentage') : $getrecommendradio['audit_percentage'];



	$auditorcount 				= (set_value('auditorcount')) ? set_value('auditorcount') : $auditorcount;



	$coclogged 				= (set_value('coclogged')) ? set_value('coclogged') : $coclogged;



?>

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
<input type="hidden" name="sort" class="sort" id="sort" value="">
<?php echo $notification; ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<div class="tableloader displaynone" style="margin-left: 45%;">

					<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" height="50" width="50">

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

								</tr>

							</thead>

						</table>

					</form>

				</div>

				<div class="empty_queue displaynone" >
					<h4 style="text-align: center;">Allocation Queue table will be available if any of COC is allocated to it</h4>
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



<script>

	var totalcoccount = '<?php echo $totalcoccount; ?>';
	var permission 	  = '<?php echo $checkpermission; ?>'

	$(function(){
	// console.log('permission'+permission);

		allocation_results();
		queuelist();
	});


	function allocation_results() {

		$('#loadmore').attr('data-iteration', '0')


		if ($('.tableaccordion').hasClass('displaynone') == false) {

			$('.tableaccordion').addClass('displaynone');

		}

		$('.tableloader').removeClass('displaynone');
	}

	$(document).on('click', '.cocaccordion', function(){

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

		/* 02/12/2022 */		
		var insFilter= ($('#compulsory_audit').is(':checked')) ? $('#installation_type').val() : '';

		var data = {

			user_id					: userid, 

			coc_count				: coc_count, 

			start_date_range		: $('#start_date_range').val(), 

			end_date_range			: $('#end_date_range').val(), 

			start_coc_range			: $('#start_coc_range').val(), 

			end_coc_range			: $('#end_coc_range').val(), 

			no_coc_allocation		: $('#no_coc_allocation').val(), 

			max_allocate_plumber	: $('#max_allocate_plumber').val(),

			province				: $('#province1').val(), 

			city					: $('#city1').val(), 
			installation_type		: ($('#compulsory_audit').is(':checked')) ? $('#installation_type').val() : '', /* 06/10/2022 */

		}

		

		ajax('<?php echo base_url()."admin/audits/restricted_statement/index/coc"; ?>', data, '', {

			success: function(data){

				

				if(data.result.length > 0){

					var table = [];

					

					$(data.result).each(function(i, v){								

						var installationcode = (v.installationcode.charAt(0)==',') ? v.installationcode.substring(1) : v.installationcode;

						/* 02/12/2022 */	
						var tbody ='';
						if(insFilter!='')
						{
							var installationtype = (v.installation_type.charAt(0)==',') ? v.installation_type.substring(1) : v.installation_type;

							var auditassign = (v.auditassign.charAt(0)==',') ? v.auditassign.substring(1) : v.auditassign;
							var auditallocate = (v.auditallocate.charAt(0)==',') ? v.auditallocate.substring(1) : v.auditallocate;
							var auditcomplete = (v.auditcomplete.charAt(0)==',') ? v.auditcomplete.substring(1) : v.auditcomplete;

							var audits_to_allocates = parseInt(auditassign) - (parseInt(auditallocate)+parseInt(auditcomplete))

							if(audits_to_allocates < 0)
								audits_to_allocates = 0;

							if(installationtype == '0')
								installationtype = 'Any';

							tbody = '<td>'+installationtype+'</td><td>'+audits_to_allocates+'</td>';

						}
						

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
								<td><input type="checkbox" name="queue" class="queue" data-cocid="'+v.coc_id+'"></td>\
							</tr>\
						'; 

						

						table.push(data);

					})

					

					$('#childrow'+rowindex+' tbody').append(table.join(''));				

				}

			}

		});

	})	

	

	$(document).on('click', '.queue', function(){		

		var _thistr			= $(this).parent().parent();

		queueaction(_thistr, 'insert');

		_thistr.remove();

	});

	

	$(document).on('click', '.cancel', function(){

		$(document).find('.parenttablecontent').removeClass('open');

		$(document).find('.childrow').removeClass('open');

		$(document).find('.fa-caret-up').removeClass('displaynone');

		$(document).find('.fa-caret-down').addClass('displaynone');

		

		queueaction($(this).parent().parent(), 'delete');

		$(this).parent().parent().remove();

	});

	

	function queueaction(_this, type){
		console.log(_this);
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
		

		

		ajax('<?php echo base_url()."admin/audits/restricted_statement/index/actionQueue"; ?>', data, '', {success: function(data){ queuelist(); }});

	}

	

	function queuelist(){

		

		ajax('<?php echo base_url()."admin/audits/restricted_statement/index/getQueue"; ?>', {}, '', {beforesend: function(){ $('.tableloader').removeClass('displaynone');}, 

		success: function(data){
			var permission = data.permission;
			console.log(permission)
			if(data.result.length > 0){

				var table 			= [];

				$('.tableloader').addClass('displaynone');
				$('.empty_queue').addClass('displaynone');
				$('.audit_queue').removeClass('displaynone');
				$(document).find('.queue_table .removequeue').remove();

				$(data.result).each(function(i, v){	

					var auditorname 	= '';

					var allowedaudit 	= '0';

					var mtd				= '0';

					var openaudit		= '0';

					var checkallocate 	= ($(document).find('.postcocid[value="'+v.coc_id+'"]').length > 0) ? 'checked="checked"' : '';

					

					var auditoridset = 0;

					if(v.auditor_id!=0){

						var autoresult 		= userautocomplete([], ['', 5, {auditorid : v.auditor_id, row : '1'}], '', 1);

					}else{

						var autoresult 		= userautocomplete([], ['', 5, {suburb : v.suburb,city : v.city, province : v.province, row : '1'}], '', 1);

					}

					

					$(autoresult).each(function(index, values){

						if(values==null) return false;

						auditoridset	= values.id;

						auditorname 	= values.name;

						allowedaudit 	= values.allowedaudit;

						mtd				= values.mtd;

						openaudit		= values.openaudit;

					});

					if (permission) {
						var select 	= '<select class="form-control auditor_search" id="auditor_search_'+v.coc_id+'" data-cocid="'+v.coc_id+'" data-suburb="'+v.suburb+'"  data-city="'+v.city+'"  data-province="'+v.province+'" data-allowedaudit="'+allowedaudit+'" data-ins_code="'+v.installation_code+'" value="'+auditorname+'" style="width:100px"></select>';
					} else {
						var select 	= '<select class="form-control auditor_search" id="auditor_search_'+v.coc_id+'" data-cocid="'+v.coc_id+'" data-suburb="'+v.suburb+'"  data-city="'+v.city+'"  data-province="'+v.province+'" data-allowedaudit="'+allowedaudit+'" data-ins_code="'+v.installation_code+'" value="'+auditorname+'" style="width:100px" disabled></select>';
					}

					var data 	= '\
						<tr class="removequeue">\
							<td>'+v.coc_id+'</td>\
							<td>'+v.installation_code+'</td>\
							<td>'+v.suburb+'</td>\
							<td>'+v.city+'</td>\
							<td>'+v.province+'</td>\
							<td>\
								'+select+'\
								<input type="hidden" class="auditor_id" id="auditor_id_'+v.coc_id+'" value="'+auditoridset+'">\
								<input type="hidden" class="plumber_id" id="plumber_id_'+v.coc_id+'" value="'+v.plumber_id+'">\
								<div class="auditor_suggestion" id="auditor_suggestion_'+v.coc_id+'"></div>\
							</td>\
							<td class="">'+mtd+'</td>\
							<td class="openaudit">'+openaudit+'</td>\
						</tr>\
					'; 

					

					table.push(data);
					// auditor_list(v);	
					$('.queue_table').append(data);
					userautocomplete(['#auditor_search_'+v.coc_id, '#auditor_id_'+v.coc_id, '#auditor_search_'+v.coc_id], ["", 5, {suburb : v.suburb,city : v.city,province : v.province,plumber:v.plumber_id,code:v.installation_code}], auditextras,'','select');
					// $('#auditor_search_'+v.coc_id).select2();
					var selector = '#auditor_search_'+v.coc_id;
    				initializeSelect2(selector);

				})

				

				

				

				// $('.queue_table').append(table);
				

				$("input[type=text]").keyup(function(){ 

					var id="#auditor_suggestion_"+$(this).data("cocid");

					var text=$(this).val();

					if(text.length==0)

						$(id).css('display','none');

					else

						$(id).css('display','block'); 

				});

				

			}else{
				$('.empty_queue').removeClass('displaynone');

				$('.tableloader').addClass('displaynone');

				$('.audit_queue').addClass('displaynone');

			}
			setTimeout(function(){
		 			auditor_list();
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
		// console.log(data);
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
	 			// userautocomplete(['#auditor_search_'+cocid, '#auditor_id_'+cocid, '#auditor_search_'+cocid], ["", 5, {suburb : suburb,city : city,province : province,plumber:plumber,code:ins_code}], auditextras,'','select');
	 			// select2('#auditor_search_'+cocid);  
	 			// var options = select.find('option');

	 			// options.each(function() {
			    //     var option = $(this);
			    //     console.log('Option value:', '"' + option.val() + '"', 'Option text:', '"' + option.text() + '"');
			    // });
	 			// select.val(auditor);
	 			// auditor = auditor.trim();

	 			// var auditorExists = $('#auditor_search_' + cocid + ' option[value="' + auditor + '"]').length > 0;
	 			// console.log('Auditor exists:', auditorExists);
		        // console.log('Auditor value:', auditor);

		        // if (auditorExists) {
		        //     // Set the value and trigger the change event
		        //     $('#auditor_search_' + cocid).val(auditor).trigger('change');
		        //     console.log('Value changed to:', auditor);
		        // } else {
		        //     console.error('Auditor value is invalid:', auditor);
		        // }
				
	 			// console.log($('#auditor_search_' + cocid).length);
	 			if (auditor != '0') {
	 				console.log(auditor);
	 				$('#auditor_search_' + cocid).val(auditor).trigger('change');	
	 			}
	 			// setTimeout(function(){
	 				
                // },5000); 
                    
             
	 			// $('#auditor_search_'+cocid).val(auditor).trigger('change'); 

	        });
	    });
	}

	 $(document).on('change', '.auditor_search', function(){

		 // console.log("1");

	 	var cocid 		= $(this).attr('data-cocid');
	 	var value       = $(this).val();
	 	var auditor_    = $("#auditor_id_"+cocid).val();
	 	// console.log(auditor_+'++'+value)
	 	if (value != null && auditor_ != value) {
	 		var select 		= $(this);
	 		var this_td 	= $(this).closest('td');
		 	var mtd_td  	= this_td.next('td');
		 	var open_audit  = mtd_td.next('td');
		 	var auditor_set = $("#auditor_id_"+cocid);
	 		// console.log('value');
	 		var data  	= {
	 					type 	: 'update',
	 					coc_id 	: cocid,
	 					auditor_id : value
	 				}
	 		ajax('<?php echo base_url()."admin/audits/restricted_statement/index/actionQueue"; ?>', data, '', {success: function(data){ 
		 			
						// console.log(select.val());

	 				var autoresult 		= userautocomplete([], ['', 5, {auditorid : value, row : '1'}], '', 1);
	 				$(autoresult).each(function(index, values){
						if(values==null) return false;
						console.log(values.name);
						select.attr('data-allowedaudit',values.allowedaudit);
						select.attr('value',values.name);
						mtd_td.text(values.mtd);
						open_audit.text(values.openaudit);
						auditor_set.val(values.id);
					});
	 			}
	 		});
	 	}
		
	})






	

	function auditextras(_this, openaudit, mtd, allowedaudit){

		_this.attr('data-allowedaudit', allowedaudit);

		_this.parent().parent().find('td:nth-child(7)').text(mtd);

		_this.parent().parent().find('td:nth-child(8)').text(openaudit);

		queueaction(_this.parent().parent(), 'update');

	}

	

	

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

				})

			})

		}


		$(this).removeAttr('data-automation');

		

		var cocid 			= $(this).attr('data-cocid');

		var auditorsearch	= _thistr.find('#auditor_search_'+cocid);

		var auditorid 		= _thistr.find('#auditor_id_'+cocid).val();

		/* 17/08/2024 */
		var auditorname 	= _thistr.find('#auditor_search_'+cocid).attr('value');//_thistr.find('#auditor_search_'+cocid).val();

		var plumberid 		= _thistr.find('#plumber_id_'+cocid).val();

		var mtd 			= _thistr.find('td:nth-child(7)').text();

		var openaudit 		= _thistr.find('td:nth-child(8)').text();

		console.log(auditorname);

		if(auditorid==''){

			$(this).prop('checked', false);

			_thistr.find('#auditor_id_'+cocid).focus();

			return false;

		}

		console.log('allocate')	
		

		if($(this).is(':checked')){

			var allowedaudit 		= auditorsearch.attr('data-allowedaudit');

			var dynamicallowedaudit = (parseInt($(document).find('.postauditorid[value="'+auditorid+'"]').length) + parseInt(openaudit));

			console.log(dynamicallowedaudit+'++'+allowedaudit);

			if(allowedaudit <= dynamicallowedaudit){

				sweetalertautoclose('Auditor has reached maximum no of allocation.');

				$(this).prop('checked', false);

				return false;

			}

			

			auditsummary(cocid, plumberid, auditorid, auditorname, mtd, openaudit);			

			var coclength 		= $(document).find('.auditorcocid').length; // Get selected checkbox count length

			var nococrecommended = '<?php echo ($audit_percentage / 100 ); ?>';

			var auditorcount = '<?php echo $auditorcount; ?>';

			var coclogged = '<?php echo $coclogged; ?>';



			console.log('selected checkbox-'+coclength);

			console.log('Recommended Audit ratio (from System Settings)-'+nococrecommended);

			console.log('Total Number of Audits-'+auditorcount);

			console.log('Number of COCs Logged-'+coclogged);



			/* var cocpercentage 	= ((coclength/totalcoccount)*100).toFixed(2)+'%'; // Old code

			$('.markedcountpercentage').val(cocpercentage); // Old code */





			// Number COC recommended - Calculation

			var recommendednumber = ( nococrecommended * parseInt(coclogged) ) - (parseInt(auditorcount) -  parseInt(coclength) ) ;

			

			// Current Audit Radio - Calculation
			/*** Start - 22/07/2022 - Card 208***/
			//Exist
			//var auditradiovalue = parseInt(auditorcount) + ( parseInt(coclength)   / parseInt(coclogged) );	
			var auditradiovalue = ((( parseInt(auditorcount) + parseInt(coclength) )*100)   / parseInt(coclogged));
			/*** End ***/	



			var auditradiovaluedecialtwo = parseFloat(auditradiovalue).toFixed(2);	



			var auditradiovaluedecialtwo = auditradiovaluedecialtwo+'%';	



			$('.confirmcoc').text(coclength);	



			/* $('.markedcount').val(coclength); - old code

			$('.markedcountpercentage').val(markedcountpercentage); - old code */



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
	$(document).on('click','.plumber_report',function(){
		var element = $(this);
		var plumber_id = $(this).attr('data-user-id');
		var report_type = $(this).attr('data-fetch-report');
		var url = '<?php echo base_url()."admin/audits/restricted_statement/index/getPlumberReport"; ?>';
		var data = {plumber_id:plumber_id,report_type:report_type};
		ajax(url, data, '',  {
			beforesend: function(){ element.hide();element.after('<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" id="rating_loader_'+plumber_id+'" height="50" width="50">');}, 
			success : function(result){		
				$('#rating_loader_'+plumber_id).remove();
				element.after('<span>'+result.report+'</span>');
			}
		});	
	});
	

</script>