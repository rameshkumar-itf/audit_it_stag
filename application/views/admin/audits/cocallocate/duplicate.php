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

<?php echo $notification; ?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<form class="mt-4 form" action="" method="post" id="filter">

					

					<h5 class="card-title">Search Range:</h5>

					<div class="row">

						<div class="col-md-6">						

							<div class="form-group">

								<label>Start Date Range</label>

								<div class="input-group">

									<input type="text" autocomplete="off" class="form-control" id="start_date_range" name="start_date_range" data-date="datepicker" value="">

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

									<input type="text" autocomplete="off" class="form-control" id="end_date_range" name="end_date_range" data-date="datepicker" value="">

									<div class="input-group-append">

										<span class="input-group-text"><i class="icon-calender"></i></span>

									</div>

								</div>								

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>Start CoC Range</label>

								<input type="text" class="form-control" id="start_coc_range" name="start_coc_range" value="">

							</div>

						</div>

						<div class="col-md-6">

							<div class="form-group">

								<label>End CoC Range</label>

								<input type="text" class="form-control" id="end_coc_range" name="end_coc_range" value="">

							</div>

						</div>

					</div>

					

					<h5 class="card-title">Filters:</h5>						

					<div class="row">

						<div class="col-md-12">

							<div class="row">

								<div class="col-md-12">

									<div class="form-group">

										<label>Plumber Name and Surname Registration Number</label>

										<input type="search" autocomplete="off" class="form-control" name="user_search" id="user_search">

										<div id="user_suggestion"></div>

										<div class="search_icon search_icon_user">

											<i class="fa fa-search" aria-hidden="true"></i>

										</div>

										<input type="hidden" id="user_id" name="user_id">

									</div>

								</div>

							</div>

						</div>

						<div class="col-md-12">

							<div class="row">

								<div class="col-md-6">

									<div class="form-group">

										<label>Province</label>

										<?php echo form_dropdown('province', $province, '',['id' => 'province1', 'class' => 'form-control']); ?>

									</div>

								</div>

							

								<div class="col-md-6">

									<div class="form-group">

										<label>City</label>

										<?php echo form_dropdown('city', [], '', ['id' => 'city1', 'class' => 'form-control']);  ?>

									</div>

								</div>

							</div>

						</div>

					</div>

					<h5 class="card-title">Auditor Filter:</h5>						

					<div class="row">

						<div class="col-md-12">

							<div class="row">

								<div class="col-md-12">

									<div class="form-group">

										<label>Auditor Name and Surname</label>

										<?php echo form_dropdown('auditors_search', $auditor_list, '', ['id' => 'auditors_search', 'class' => 'form-control']); ?>

										<!-- <input type="search" autocomplete="off" class="form-control" name="auditors_search" id="auditors_search"> -->

										<div id="auditors_suggestion"></div>

										<!-- <div class="search_icon search_icon_user">

											<i class="fa fa-search" aria-hidden="true"></i>

										</div> -->

										<!-- <input type="hidden" id="auditors_id" name="auditors_id"> -->

									</div>

								</div>

							</div>

						</div>

					</div>

					<h5 class="card-title">COC Ranking Criteria:</h5>	

					<div class="row">

						<div class="col-md-12">

							<div class="row form-group">

								<div class="col-md-4">

									<div class="custom-control custom-checkbox">

										<input type="checkbox" id="compulsory_audit" name="compulsory_audit" value="1" class="custom-control-input">

										<label class="custom-control-label" for="compulsory_audit">Compulsory Audit</label>

									</div>

								</div>

							</div>

						</div>
						<!-- Compulsory Audit - Adding New Compulsory Audit - 06/10/2022 -->
						<div class="col-md-12 displaynone" id="installation_section">
							<div class="row form-group">
								<div class="col-md-12">
									<div class="custom-control">				
										<label for="installation_type">Installation Type</label>
										<select class="form-control"  name="installation_type" id="installation_type">
											<option value="0"> Any </option>
											<?php 
												foreach($installations as $installation)
												{
													echo '<option value="'.$installation['id'].'">'.$installation['name'].'</option>';
												}
											?>											
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-12">

							<div class="row form-group">

								<div class="col-md-4">

									<label>Audit Ratio</label>

								</div>

								<div class="col-md-3">

									<label>From</label>

									<input type="number" class="custom_number_box" name="audit_ratio_start" id="audit_ratio_start">

								</div>

								<div class="col-md-3">

									<label>To</label>

									<input type="number" class="custom_number_box" name="audit_ratio_end" id="audit_ratio_end">

								</div>

							</div>

						</div>

						
						<!-- End -->
						<!--<div class="col-md-12">

							<div class="row form-group">

								<div class="col-md-4">

									<label>Overall Performance Rating</label>

								</div>

								<div class="col-md-3">

									<label>Greater than</label>

									<input type="number" class="custom_number_box" name="rating_start" id="rating_start">

								</div>

								<div class="col-md-3">

									<label>but less than</label>

									<input type="number" class="custom_number_box" name="rating_end" id="rating_end">

								</div>

							</div>

						</div>-->



						<div class="col-md-12">

							<div class="row">

								<div class="col-md-6">

									<div class="form-group">

										<label>Number COC for Allocation</label>

										<input type="text" class="form-control" name="no_coc_allocation" id="no_coc_allocation">

									</div>

								</div>

								<div class="col-md-6">

									<div class="form-group">

										<label>Maximum number of Audits allocated per plumber</label>

										<input type="number" class="form-control" name="max_allocate_plumber" id="max_allocate_plumber">

									</div>



									<?php // print_r($settingsdetail);  ?>

								</div>

							</div>

						</div>

					</div>

					

					<div class="row">

						<div class="col-md-12 text-right">

							<button type="button" name="submit" value="submit" class="btn btn-primary search">Search</button>

							<button type="button" name="reset" value="reset" class="btn btn-primary reset">Reset</button>

							<input type="hidden" name="sort" class="sort" id="sort" value="">

						</div>

					</div>

				</form>



				<div class="tableloader displaynone" style="margin-left: 45%;">

					<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" height="50" width="50">

				</div>

				

				<div class="tableaccordion table-responsive m-t-40 displaynone">

					<h4 class="card-title">Recommend Allocation Results</h4>

					<table class="parenttable">

						<thead>

							<tr>

								<th>Plumber</th>

								<th>Reg Number</th>

								<th>Employee Company</th>

								<th>Employee City</th>

								<th>Employee Province</th>

								<th id="annual_ratio">Annual Audit Ratio<span class="sort_ratio"><i id="Asc" class="fas fa-sort-up"></i><i id="Desc" class="fas fa-sort-down"></i></span></th>

								<!-- <th>Cautionary Ratio</th>

								<th>Refix (Complete) Ratio</th>

								<th>Refix (In-Complete) Ratio</th>

								<th>Overall Performance Rating</th>  -->

								<th>Action</th>

							</tr>

						</thead>

						<tbody class="parenttablebody">

							<tr class="norecordfound displaynone"><td colspan="11">No Record Found</td></tr>

						</tbody>

					</table>

					<div class="text-center loadmorewrapper displaynone">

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

	var totalcoccount = '<?php echo $totalcoccount; ?>';

	

	$(function(){
         

		select2('#province1, #city1,#auditors_search');

		datepicker('#start_date_range');

		/*** Start - 19/07/2022 ***/
		//datepicker('#end_date_range');

		/*$('#start_date_range').change(function(){
          		 datepicker('#end_date_range',['currentdate'],$(this).val());
          		 $('#start_date_range').attr('disabled', 'disabled');

		});*/

		$('#start_date_range').change(function(){
		   $("#end_date_range").val('');
		   $("#end_date_range").datepicker("destroy");
	          datepicker('#end_date_range','',{customstartdate:$(this).datepicker('getDate')});
		});
		/*** End ***/

		citysuburb(['#province1','#city1'], ['']);

		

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

		$('#loadmore').attr('data-iteration', '0')

		datatable();

		// $('.tableaccordion').removeClass('displaynone');

		if ($('.tableaccordion').hasClass('displaynone') == false) {

			$('.tableaccordion').addClass('displaynone');

		}

		$('.tableloader').removeClass('displaynone');
	})

	$('.search').on('click',function(){	
		console.log($('#auditors_search').val());

		$('#loadmore').attr('data-iteration', '0')

		datatable();

		// $('.tableaccordion').removeClass('displaynone');

		if ($('.tableaccordion').hasClass('displaynone') == false) {

			$('.tableaccordion').addClass('displaynone');

		}

		$('.tableloader').removeClass('displaynone');

	});



	$('.reset').on('click',function(){

		//$("#start_date_range").removeAttr('disabled');
		//,#audit_ratio_start,#audit_ratio_end,#rating_start,#rating_end,#rating_end
		$('#start_date_range,#end_date_range,#user_search,#auditors_search,#user_id,#no_coc_allocation,#max_allocate_plumber').val('');

		$('#province1,#city1').val('').trigger("change");

		$('#compulsory_audit').prop('checked', false);

		$('.tableaccordion').addClass('displaynone');

		$(document).find('.parenttablecontent').remove();

		$(document).find('.childrow').remove();

		$(document).find('.auditorallocate').remove();

		$('.audit_summary').addClass('displaynone');

		location.reload();

	});

	

		



	function datatable(pagination=0){

		var max_allocate_plumber = $('#max_allocate_plumber').val() ;

		

		$('.norecordfound').addClass('displaynone');

		

		if(pagination==0){

			$(document).find('.parenttablecontent').remove();

			$(document).find('.childrow').remove();

			$(document).find('.auditorallocate').remove();

			$('.audit_summary').addClass('displaynone');

		}

		

		var url 	= 	'<?php echo base_url()."admin/audits/cocallocate/duplicate/DTAllocateAudit"; ?>';

		var data	= 	{ 

							start_date_range		: $('#start_date_range').val(), 

							end_date_range			: $('#end_date_range').val(), 

							start_coc_range			: $('#start_coc_range').val(), 

							end_coc_range			: $('#end_coc_range').val(), 

							user_id					: $('#user_id').val(), 

							auditor_id				: $('#auditors_search').val(), 

							province				: $('#province1').val(), 

							city					: $('#city1').val(), 

							compulsory_audit		: ($('#compulsory_audit').is(':checked')) ? $('#compulsory_audit').val() : '', 

							audit_ratio_start		: $('#audit_ratio_start').val(), 

							audit_ratio_end			: $('#audit_ratio_end').val(), 

							rating_start			: '',//$('#rating_start').val(), 

							rating_end			: '',//$('#rating_end').val(), 

							no_coc_allocation		: '',//$('#no_coc_allocation').val(),

							iterationcount			: $('#loadmore').attr('data-iteration'),
							installation_type		: ($('#compulsory_audit').is(':checked')) ? $('#installation_type').val() : '', /* 06/10/2022 */
							sorting 				: $('#sort').val(),  /* 06/09/2024 */
						};

						

		ajax(url, data, '',  {

			beforesend: function(){ $('.tableloader').removeClass('displaynone');}, 

			success : function(result){

				var table = [];
				/* 02/12/2022 */	
				var insFilterHead = ($('#compulsory_audit').is(':checked')) ? $('#installation_type').val() : '';
				var thead='';
				if(insFilterHead!='')
				{
					thead = '<th>Compulsory Audit Type</th><th>Audits to allocates</th>';
				}

				$(result.data).each(function(i,v){
					/*<td>'+v.cautionary+'</td>\
							<td>'+v.refix_incomplete+'</td>\
							<td>'+v.refix_complete+'</td>\
							<td>'+v.rating+'</td>\*/
					var row = '\
						<tr class="parenttablecontent" data-index="'+i+'">\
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
						</tr>\
					';

					

					table.push(row);

				})



				$('.tableloader').addClass('displaynone');

				$('.tableaccordion').removeClass('displaynone');

				

				

				if(table.length > 0){

					$('.parenttable .parenttablebody').append(table.join(""));

					

					$('.loadmorewrapper').removeClass('displaynone');

					$('#loadmore').attr('data-iteration', result.iterationcount);

					if(result.totalcount==result.iterationcount){
						console.log('iteration')

						$('.loadmorewrapper').addClass('displaynone');

					}

					

					if(max_allocate_plumber!=''){
						console.log('parenttablecontent')
						
						$(document).find('.parenttablecontent').each(function(){

							$(this).find('.cocaccordion').click();

						})

					}

				}else{

					$('.norecordfound').removeClass('displaynone');

				}

			}

		})

	}

	

	$(document).on('click', '#loadmore', function(){

		datatable(1);

	})

	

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

		

		ajax('<?php echo base_url()."admin/audits/cocallocate/index/coc"; ?>', data, '', {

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
		

		

		ajax('<?php echo base_url()."admin/audits/cocallocate/index/actionQueue"; ?>', data, '', {success: function(data){ queuelist(); }});

	}

	

	function queuelist(){

		

		ajax('<?php echo base_url()."admin/audits/cocallocate/index/getQueue"; ?>', {}, '', {beforesend: function(){ $('.tableloader').removeClass('displaynone');}, 

		success: function(data){

			if(data.result.length > 0){

				var table 			= [];

				$('.tableloader').addClass('displaynone');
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
							<td><input type="checkbox" name="cancel" class="cancel" data-cocid="'+v.coc_id+'" ></td>\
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
	 		ajax('<?php echo base_url()."admin/audits/cocallocate/index/actionQueue"; ?>', data, '', {success: function(data){ 
		 			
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

	

	$(document).on('keyup', '#user_search', function(){

		$("#user_id").val('');

		userautocomplete(['#user_search', '#user_id', '#user_suggestion'], [$(this).val(), 3]);

	})

	// $(document).on('keyup', '#auditors_search', function(){

	// 	$("#user_id").val('');

	// 	userautocomplete(['#auditors_search','#auditors_id','#auditors_suggestion'], [$(this).val(), 5]);

	// })

	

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

</script>