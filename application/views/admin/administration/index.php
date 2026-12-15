
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<?php
if(isset($result) && $result){

	$id 			= $result['id'];
	$name 			= (set_value('name')) ? set_value('name') : $result['name'];
	$status 		= (set_value('status')) ? set_value('status') : $result['status'];
	
	$heading		= 'Update';
}else{
	$id 			= '';
	$name			= set_value('name');
	$status			= set_value('status');

	$heading		= 'Add';
}
?>
<style>
	
.table-responsive th, .table-responsive td {
    height: 45px !important;
    text-align: center !important;
    position: relative;
}

span.editable {
    height: 30px;
    padding: 5px;
    display: block;
    cursor: pointer;
	margin-left: 35px;
	border-radius: 5px;
    width: fit-content;
	white-space: nowrap;
    border: .5px solid transparent;
}

span.editable:hover {
    border: .5px solid #babfc7;
}

table.table th {
    font-weight: 600;
}

tr.childrow {
    background: #fff !important;
}

.table-striped tbody tr {
    background: #f8f9fa;
}

span.editable {}

input#sub_type {
    margin: auto;
    height: 30px;
    width: 100%;
}

td {}

.table-responsive td ul {
    padding: 10px 15px;
    list-style: none;
    position: absolute;
    border: .5px solid #babfc7;
    background: #fff;
    z-index: 5;
    border-radius: 5px;
    left: 13px;
    top: 93%;
}

.table-responsive td ul li {
    padding: 5px 15px;
    cursor: pointer;
    margin-bottom: 1px;
}

.table-responsive td ul li:hover {
    background: #fcfcfc;
}

.status_active {
    background: #31b131;
    width: 90%;
    display: flex;
    margin: auto;
    color: #fff;
    height: 30px;
    align-items: center;
    justify-content: center;
}

.table-responsive td ul li.inactive {
    background: #d10000;
    color: #fff;
}

.table-responsive td ul li.active {
    background: #31b131;
    color: #fff;
}

span.status {
    cursor: pointer;
    border-radius: 3px;
}

.status_inactive {
        background: #d10000;
    width: 90%;
    display: flex;
    margin: auto;
    color: #fff;
    height: 30px;
    align-items: center;
    justify-content: center;
}

span.angle-right {
    height: 25px;
    width: 25px;
    position: relative;
    display: block;
    border-radius: 5px;
    transition: all .3s ease-in-out;
    border: .5px solid #babfc7;
}

span.angle-right::after {
  position: absolute;
  content: '';
  width: 8px;
  height: 8px;
  border-width: 1px 0 0 1px;
  border-style: solid;
  border-color: #8d97ad;
  left: 26%;
  transform: rotate(134deg) translate(0,-50%);
  transform-origin: top;
  top: 49%;
  transition: all .3s ease-out;
  }

span.angle-down{
    height: 25px;
    width: 25px;
    position: relative;
    display: block;
    border-radius: 5px;
    transition: all .3s ease-in-out;
    border: .5px solid #babfc7;
}

span.angle-down::after {
  position: absolute;
  content: '';
  width: 7px;
  height: 7px;
  border-width: 1px 0 0 1px;
  border-style: solid;
  border-color: #8d97ad;
  left: 38%;
  transform: rotate(-136deg) translate(0,-50%);
  transform-origin: top;
  top: 45%;
  transition: all .3s ease-out;
  }

  .instal__row {
	gap: 10px;
    display: flex;
    align-items: center;
  }

  /*  */

  a.installationtype {
    float: left;
	display: none;
  }

  table.parenttable {
	  border-spacing: 0;
	  border-collapse: separate;
	}

th{border: solid 1px #babfc7;border-style: solid solid solid none;padding: 10px;border-bottom-width: 1px !important;}

td {
  border: solid 1px #babfc7;
  border-style: none solid solid none;
  padding: 10px;
}

tr:first-child th:first-child {
	border-right: 0;
	border-top-left-radius: 5px;
	border-left: 5px solid #0086c0;
}

tr:first-child th:last-child {
	border-left: 0;
}

tr:first-child th:last-child { border-top-right-radius: 10px; }



tr:last-child td:first-child {border-bottom-left-radius: 5px;}
tr:last-child td:last-child { border-bottom-right-radius: 10px; }

tr:first-child td { border-top-style: solid; }
tr td:first-child {border-left-style: solid;border-top-style: none;}


tr.parenttablecontent td:nth-child(1) {
	border-right: 0;
    border-left: 5px solid #0086c0;
}

.parenttable > tbody > tr.childrow td:nth-child(1) {
    border-left: 1px solid #0086c0;
}

table.childtable tr td:nth-child(1) {
    border-left: 5px solid #0086c0 !important;
}

table.childtable tbody tr:nth-child(1) td {
    border-top-style: none;
}

table.parenttable th {
    border-bottom: .5px solid #babfc7;
}

button.btn-add {
	color: #fff;
    border: none;
    padding: 6px 20px;
    border-radius: 5px;
    margin: 0 auto 0 0;
    background: #0086c0;
}

.text-end{
	text-align: end;
	margin-right: 8px;
}

input.install_val {
    margin-left: 40px;
}

div#options_popup {
    top: 88%;
    left: 50%;
    bottom: 0;
    background: #fff;
    width: fit-content;
    border-radius: 5px;
    height: fit-content;
    transform: translateX(-50%);
    box-shadow: 0px 0px 4px -1px #000000;
}

div#options_popup .modal-content {
    border: none;
}

div#options_popup .modal-content .check__action {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

div#options_popup .modal-content .check__action .selected__items {
    gap: 15px;
    display: flex;
    align-items: center;
}

div#options_popup .modal-content .check__action .selected__items p {
    margin: 0;
    font-size: 20px;
    white-space: nowrap;
}

div#options_popup .modal-content .check__action .selected__items .popup_ {
    padding: 7px 20px;
    overflow: hidden;
    background: burlywood;
}

div#options_popup .modal-content .check__action button.close {
    padding: 7px 20px;
    position: relative;
    font-size: 2.3125rem;
}

div#options_popup .modal-content .check__action button.close::before {
    content: "";
    top: 0;
    left: 0;
    width: 2px;
    height: 100%;
    position: absolute;
    background: #babfc7;
}
tr.childrow::after {
    content: "";
    top: 50%;
    left: 0px;
    width: 82%;
    height: 14px;
    position: absolute;
    border-width: .5px;
    border-color: #0086c0;
    border-left-style: solid;
    border-bottom-style: solid;
    border-bottom-left-radius: 62px;
}

.installation__table tr.childrow {
    position: relative;
}

table.parenttable tr.parenttablecontent td:hover a.installationtype {
    display: inline;
}

table.parenttable tr.parenttablecontent td a.installationtype:active {
    background: #c1c1c1;
    border-radius: 5px;
}

table.parenttable tr.parenttablecontent td a.installationtype:active span:after {
	border-color: #fff;
}

tr.parenttablecontent td:nth-child(3) {
    border-left: 0;
}

table.parenttable thead tr:hover {
    background: none !important;
}

.installation__table tr.childrow:hover {
    background: none !important;
}

table.table td {
    border-top: 0;
}

.parenttable > tbody > tr.childrow td:nth-child(3) {
    border-left: 0;
}

table.childtable tbody tr td:nth-child(1) {
    border-right: 0;
}

table.childtable {
    width: 88%;
	z-index: 1;
    border-spacing: 0;
	position: relative;
    margin: 0 0 0 auto;
    border-collapse: separate;
}

div#options_popup .modal-content .check__action span {
    padding: 23px 20px;
    cursor: pointer;
    white-space: nowrap;
}

div#options_popup .modal-content .check__action span:hover {
    background: #eeebeb;
}

div#options_popup .modal-content .check__action button.close:focus {
    outline: none;
}

.installation__table tr:hover {
    background: #f2efef !important;
}

	div#options_popup .modal-content .check__action span:active {
	    background: burlywood;
	}
	.childwrapper::-webkit-scrollbar {
	  width: 6px;
	}

	.childwrapper::-webkit-scrollbar-track {
	  box-shadow: inset 0 0 5px grey; 
	  border-radius: 10px;
	}
	 
	.childwrapper::-webkit-scrollbar-thumb {
	  background: #a2a3a5;
	  border-radius: 10px;
	}

	.childwrapper::-webkit-scrollbar-thumb:hover {
	  background: #696a6c; 
	}

	div#options_popup .modal-content .check__action button.close span:hover {
	    background: none;
	}
	.switch_animation{
	    animation: switch .5s ease-in-out;
	}

	@keyframes switch{
	    0%{
	        transform: translateY(60px);
	    }
	    
	    100%{
	        transform: translateY(0px);
	    }
	}
	table.table td:nth-child(2) {
	    text-align: left !important;
	}





</style>
<div class="row page-titles">
	<div class="col-md-5 align-self-center">
		<h4 class="text-themecolor">Installation Type</h4>
	</div>
	<div class="col-md-7 align-self-center text-right">
		<div class="d-flex justify-content-end align-items-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>
				<li class="breadcrumb-item active">Installation Type</li>
			</ol>
		</div>
	</div>
</div>
<?php echo $notification; ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="text-end">
				 <button class="btn-add" id="add_new_item">Add New Task</button>
				</div>
				<div class="table-responsive mt_20">
					<table class="table table-bordered table-striped datatables fullwidth text_left parenttable installation__table">
						<thead>
							<tr>
								<th><input type="checkbox" class="check_install_type"></th>
								<th>Installation Type</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody class="parenttablebody">
							<tr class="norecordfound displaynone"><td colspan="11">No Record Found</td></tr>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>

<div id="options_popup" class="modal" style="display: none;">
    <div class="modal-content">
		<div class="check__action">
			<div class="selected__items">
				<div class="popup_">
					<h1 class="modal-title" id="options_popupLabel">1</h1>
				</div>
				<p class="">Items selected</p>
			</div>
			<span id="duplicate">Duplicate</span>
			<span id="delete">Delete</span>
			<button type="button" class="close" id="close_option"  data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button>
		</div>
    </div>
</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
	$(function(){

		datatable();
		
	});

	function datatable(pagination=0)
	{
		var url = "<?php echo base_url()."admin/administration/installationtype/DTInstallationType1"; ?>";

		ajax(url, '', '',  {
			success : function(result){
				
				var table = [];
				
				/* 08/12/2022 */
				var index =	''
				$(result.data).each(function(i,v){
					var row = '\
						<tr class="parenttablecontent parent_table" data-index="'+i+'">\
							<td>'+v.action+'</td>\
							<td>'+v.name+'</td>\
							<td>'+v.status+'</td>\
						</tr>\
						<tr class="childrow" id="childrow'+i+'">\
							<td colspan="11">\
								<div class="childwrapper" style="max-height: 350px;overflow: auto;">\
									<table id="childtable'+i+'" class="childtable">\
										<thead>\
											<tr>\
												<th><input type="checkbox" class="check_sub_type"></th>\
												<th>Subtype</th>\
												<th>Status</th>\
											</tr>\
										</thead>\
										<tbody></tbody>\
									</table>\
								</div>\
							</td>\
						</tr>\
					';
					
					table.push(row);
					index = i;
				})
				// console.log(index);
				// $('.tableloader').addClass('displaynone');
				// $('.tableaccordion').removeClass('displaynone');
				
				if(table.length > 0){
					$('.parenttable .parenttablebody').empty();
					$('.parenttable .parenttablebody').append(table.join(""));
					$('.parenttable .parenttablebody').append('<tr id="add_item" class="parenttablecontent parent_table" data-index="">\
							<td></td>\
							<td><span class="editable" onclick="installationtype(this)"><span class="rounded">+</span> Add Installation Type</span><input type="text" id="installation_type" class="install_val" data-index = "'+index+'" data-id="" value="" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)" style="display: none;" ></td>\
							<td></td>\
						</tr>');
				}else{
					$('.norecordfound').removeClass('displaynone');
				}
				// handlebyclick();
			}
		})
	}

	$(document).on('click','#add_new_item', function(){
		var table_length = $('.parenttablecontent').length;
		$('.parenttable .parenttablebody #add_item1').remove();
		$('.parenttable tbody.parenttablebody tr.parenttablecontent:nth-child(1)').before('<tr id="add_item1" class="parenttablecontent parent_table" data-index="">\
							<td></td>\
							<td><input type="text" id="installation_type" class="install_val add_focus" data-index = "'+table_length+'" data-id="" value="" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)" ><span class="editable" onclick="installationtype(this)" style="display: none;"><span class="rounded">+</span> Add Installation Type</span></td>\
							<td></td>\
						</tr>');

		$('.add_focus').focus();
	})

	$(document).on('click', '#close_option', function(){
		$('#options_popup').hide();
	});

	$(document).on('click','.check_sub_type', function(){
		var tableId = $(this).closest('table').attr('id');
		if($('#'+tableId+' .check_sub_type:checked').length == 1){
			$('#'+tableId+' .check_sub').prop('checked', true);
			subtype_popup(tableId);
		}else{
			$('#'+tableId+' .check_sub').prop('checked', false);
			subtype_popup(tableId);
		}
	});

	$(document).on('click','.check_sub', function(){
		var tableId = $(this).closest('table').attr('id');
		subtype_popup(tableId);
	});

	function subtype_popup(tableId){

		$('#options_popup').show();
		var checkedValues 	= [];
		var top_check 		= [];
		var install_check 	= document.querySelectorAll('input.check_installation:checked');
	 	var check_sub 		= document.querySelectorAll('input.check_sub:checked');

		var checkboxes 		= document.querySelectorAll('#' + tableId + ' input[class="check_sub"]');
		checkboxes.forEach(function(checkbox) {
		    if (checkbox.checked) {
		        checkedValues.push(checkbox.value);
		    }else {
		      	top_check.push('true');
		    }
		});

		if (top_check.length == 0 ) {
	    	$('#'+tableId+' .check_sub_type').prop('checked', true);
	    }else {
	     	$('#'+tableId+' .check_sub_type').prop('checked', false);
	 	}
	 	
	 	if (check_sub.length != 0 || install_check.length != 0) {
	    	if(install_check.length == 0){
		 		$('#options_popupLabel ').html(check_sub.length); 
		 	}else {
		 		$('#options_popupLabel ').html(install_check.length);
		 	}
		 }else{
		 	$('#options_popup').hide();
		 }

	 	var count = document.getElementById('options_popupLabel');
	    count.classList.add('switch_animation');
	    setTimeout(function () {
            count.classList.remove('switch_animation');
        }, 500);
	}

	$(document).on('click','.check_install_type', function(){
		if($('.check_install_type:checked').length == 1){
			$('.check_installation').prop('checked', true);
			$('.check_sub').prop('disabled', true).prop('checked',true);;
			$('.check_sub_type').prop('disabled', true).prop('checked',true);;
			options_popup();
		}else{
			$('.check_installation').prop('checked', false);
			$('.check_sub').prop('disabled', false).prop('checked',false);;
			$('.check_sub_type').prop('disabled', false).prop('checked',false);;
			$('#options_popup').hide();
		}
	});

	$(document).on('click','.check_installation', function(){
		var check  	= $(this).prop('checked');
		var data 	= $(this).closest('tr').attr('data-index');
		if(check){
			$('#childtable'+data+' .check_sub').prop('disabled', true).prop('checked',true);
			$('#childtable'+data+' .check_sub_type').prop('disabled', true).prop('checked',true);
		}else{
			$('#childtable'+data+' .check_sub').prop('disabled', false).prop('checked',false);
			$('#childtable'+data+' .check_sub_type').prop('disabled', false).prop('checked',false);
		}
		options_popup();
	});

	function options_popup(){
		$('#options_popup').show();
		var checkedValues 	= [];
		var top_check 		= [];

	    var checkboxes 		= document.querySelectorAll('input[class="check_installation"]');
	    var sub_check 		= document.querySelectorAll('input.check_sub:checked');

	    checkboxes.forEach(function(checkbox) {
	      if (checkbox.checked) {
	        checkedValues.push(checkbox.value);
	      }else {
	      	top_check.push('true');
	      }

	    });

	    if (top_check.length == 0 ) { 
	    	$('.check_install_type').prop('checked', true);
	    }else { 
	    	$('.check_install_type').prop('checked', false);
	    }

	    if (checkedValues.length != 0 || sub_check.length != 0) {
	    	if(checkedValues.length == 0){
		 		$('#options_popupLabel ').html(sub_check.length); 
		 	}else {
		 		$('#options_popupLabel ').html(checkedValues.length);
		 	}
		 }else{
		 	$('#options_popup').hide();
		 }
	    
	    var count = document.getElementById('options_popupLabel');
	    count.classList.add('switch_animation');
	    setTimeout(function () {
            count.classList.remove('switch_animation');
        }, 500);


	
	}

	function installationtype(val){
		val.style.display 	= 'none';
		var tdelement 		= val.closest('td');
		var input 			= tdelement.querySelector('.install_val');
		if (input && typeof input.onblur !== 'function') {
			input.addEventListener('blur', function(event) {
		        eventonblur(this, event);
		    });
		}
		input.style.display = 'block';
		setTimeout(function() {
		    input.focus();
		}, 0);
	}

	function subtype(val){
		val.style.display 	= 'none';
		var tdelement 		= val.closest('td');
		var input 			= tdelement.querySelector('.sub_val');
		if (input && typeof input.onblur !== 'function') {
			input.addEventListener('blur', function(event) {
		        eventonblur(this, event);
		    });
		}
		input.style.display = 'block';
		setTimeout(function() {
		    input.focus();
		}, 0);
	}

	var handleKeyPressCalled 	= false;
	var prevententerkey  		= false;
	function eventhandler(val,event){
		var tdelement  		= val.closest('td');
		var span  			= tdelement.querySelector('.editable');	
		var span_value 		= span.innerHTML;	
		if (event.key == 'Enter' && val.value !== '' && (span_value !== val.value) && prevententerkey  		== false) {
			// console.log('hi');
			event.preventDefault();

			handleKeyPressCalled = true;
			prevententerkey 	 = true;

			handleKeyPress(val,event,2);
		}else if (event.key == 'Enter') {
			span.style.display 	= 'block';
			val.style.display 	= 'none';
		}
	}

	function eventonblur(val,event){
		if (!handleKeyPressCalled) {
		        var tdelement  		= val.closest('td');
				var span  			= tdelement.querySelector('.editable');	
				var span_value 		= span.innerHTML;	
				if(val.value !== '' && (span_value !== val.value)){
					// console.log('helo');
					handleKeyPress(val,event,1)
				}else{
					span.style.display 	= 'block';
					val.style.display 	= 'none';
				}
		}
		
	}


	function handleKeyPress(val,event,type){
		var tdelement  		= val.closest('td');
		var span  			= tdelement.querySelector('.editable');
		var id  			= val.dataset.id;
		var type  			= val.id;
		var index_val   	= val.dataset.index;
		var next_child  	= index_val+1;
		// alert(index_val);
		if (type == 'installation_type') {
			var data 		= {
								id 		: id,
								name 	: val.value,
								type 	: type
							  }
		}else{
			var install_id 	= val.dataset.install
			var data  		= {
								id 		: id,
								name 	: val.value,
								installationtype_id : install_id,
								type 	: type
							  }
		}
		

		ajax('<?php echo base_url()."admin/administration/installationtype/installation_sub_type"; ?>', data, '', {
			success: function(data){
				if (type == 'installation_type') {
					if(id == ''){
						$('.parenttable .parenttablebody #add_item').remove();
						$('.parenttable .parenttablebody #add_item1').remove();
						$('.parenttable .parenttablebody').append('<tr class="parenttablecontent parent_table" data-index="">\
								<td><input type="checkbox" class="check_installation" data-id="installation_type" value="'+data.insert_id+'" ></td>\
								<td><a href="javascript:void(0);" class="installationtype"  data-id="'+data.insert_id+'"><span class="angle-right caretup"></span><span class="angle-down caretdown displaynone"></span></a><span class="editable" onclick="installationtype(this)">'+data.name+'</span><input type="text" id="installation_type" class="install_val" data-id="'+data.insert_id+'" value="'+data.name+'" onkeyup="eventhandler(this,event)"  style="display: none;" /></td>\
								<td><span class="status status_active" onclick="status(this)">Active</span><ul class="type_status" data-id="'+data.insert_id+'" id="installation_type" onblur="status_toggle(this)"  style="display:none;">\
												<li class="active" value="1" onclick="update_status(this)">Active</li>\
												<li class="inactive" value="0" onclick="update_status(this)">Inactive</li>\
												</ul></td>\
							</tr><tr class="childrow" id="childrow'+next_child+'">\
								<td colspan="11">\
									<div class="childwrapper" style="max-height: 350px;overflow: auto;">\
										<table id="childtable'+next_child+'" class="childtable">\
											<thead>\
												<tr>\
													<th><input type="checkbox" class="check_sub_type" data-id="subtype" value="'+data.insert_id+'"></th>\
													<th>Subtype</th>\
													<th>Status</th>\
												</tr>\
											</thead>\
											<tbody><tr id="add_subitem" class="removetype">								<td><div class="table-action">\
									</td>								<td><span class="editable" onclick="subtype(this)"><span class="rounded">+</span> Add Sub Type</span><input type="text" id="sub_type" class="sub_val" data-id="" data-index="'+next_child+'" data-install="'+data.insert_id+'" value="" onkeyup="eventhandler(this,event)"  style="display: none;"></td>								<td></td>							</tr></tbody>\
										</table>\
									</div>\
								</td>\
							</tr><tr id="add_item" class="parenttablecontent parent_table" data-index="">\
								<td></td>\
								<td><span class="editable" onclick="installationtype(this)"><span class="rounded">+</span> Add Installation Type</span><input type="text" id="installation_type" class="install_val" data-id="" value="" onkeyup="eventhandler(this,event)" style="display: none;" ></td>\
								<td></td>\
							</tr>');
						span.innerHTML = "";
					}else{
						span.innerHTML = data.name;
					}
				}else{
					if (id == '') {
						$('#childrow'+index_val+' tbody #add_subitem').remove();
						$('#childrow'+index_val+' tbody').append('><tr  class="removetype">						<td><input type="checkbox" class="check_sub" data-install="'+install_id+'" data-id="subtype" value="'+data.insert_id+'" >\
									</td>								<td><span class="editable" onclick="subtype(this)">'+data.name+'</span><input type="text" id="sub_type" class="sub_val" data-id="'+data.insert_id+'" data-index="" data-install="'+install_id+'" value="'+data.name+'" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)" style="display: none;"></td>								<td><span class="status status_active" onclick="status(this)">Active</span><ul class="type_status" data-id="'+data.insert_id+'" id="subtype" onblur="status_toggle(this)"  style="display:none;">\
												<li class="active" value="1" onclick="update_status(this)">Active</li>\
												<li class="inactive" value="0" onclick="update_status(this)">Inactive</li>\
												</ul></td>							</tr><tr id="add_subitem" class="removetype">								<td><div class="table-action">\
								</td>								<td><span class="editable" onclick="subtype(this)"><span class="rounded">+</span> Add Sub Type</span><input type="text" id="sub_type" class="sub_val" data-id="" data-index="'+index_val+'" data-install="'+install_id+'"value="" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)" style="display: none;"></td>								<td></td>							</tr>')
					}else{
						span.innerHTML = data.name;
					}
				}
				
				
				span.style.display 	= 'block';
				val.style.display 	= 'none';
			}
		});
	setTimeout(function () {
        handleKeyPressCalled = false;
		prevententerkey 	 = true;

    }, 1000);
	

	}

	function status(val){
		var tdelement 		= val.closest('td');
		var ulist 			= tdelement.querySelector('.type_status');
		ulist.style.display = 'block';
		ulist.tabIndex 		= 0;
		ulist.focus();
	}

	function update_status(val){
		var tdelement 		= val.closest('td');
		var ulist 			= tdelement.querySelector('.type_status');
		var span  			= tdelement.querySelector('.status');
		var data 			= {
								id 		: ulist.dataset.id,
								status 	: val.value,
								type 	: ulist.id
							  }

		ajax('<?php echo base_url()."admin/administration/installationtype/installation_sub_type"; ?>', data, '', {
			success: function(data){
				console.log(data.status);
				if(data.status == 1){
					span.classList.remove('status_inactive');

					if(!span.classList.contains('status_active')){
						span.classList.add('status_active');
					}

					span.innerHTML	= "Active";
				}else if(data.status == 0){
					span.classList.remove('status_active');

					if(!span.classList.contains('status_inactive')){
						span.classList.add('status_inactive');
					}

					span.innerHTML	= "Inactive";
				}
				ulist.style.display = "none";
			}
		});

	}

	function status_toggle(val){
		val.style.display = 'none';
	}

	$(document).on('click', '.installationtype', function(){
		var _this					= $(this); 
		var tr 						= $(this).closest('tr');
		var checkbox  				= tr.find('input[type="checkbox"].check_installation:checked');
		var topcheck 				= $('.check_install_type:checked');

		var userid 					= $(this).attr('data-id');
		_this.parent().parent().toggleClass("open").next(".childrow").toggleClass("open");
		var rowindex				= $(this).parent().parent().attr('data-index');

		if(_this.parent().parent().hasClass("open")){
			_this.parent().find('.fa-caret-down').removeClass('displaynone');
			_this.parent().find('.fa-caret-up').addClass('displaynone');
		}else{
			_this.parent().find('.fa-caret-down').addClass('displaynone');
			_this.parent().find('.fa-caret-up').removeClass('displaynone');
		}

		var data =	{
			installationtypeid : userid
		};

		ajax('<?php echo base_url()."admin/administration/installationtype/subtype"; ?>', data, '', {
			success: function(data){
				
				if(data.data.length > 0){
					var table = [];
					
					$(data.data).each(function(i, v){			
						
						var data 	= '\
							<tr class="removetype">\
								<td>'+v.action+'</td>\
								<td>'+v.name+'</td>\
								<td>'+v.status+'</td>\
							</tr>\
						'; 
						
						table.push(data);
					})
					$('#childrow'+rowindex+' tbody').empty();
					$('#childrow'+rowindex+' tbody').append(table.join(''));
						
				}
				$('#childrow'+rowindex+' tbody').append('<tr id="add_subitem" class="removetype">								<td><div class="table-action">\
								</td>								<td><span class="editable" onclick="subtype(this)"><span class="rounded">+</span> Add Sub Type</span><input type="text" id="sub_type" class="sub_val" data-id="" data-index="'+rowindex+'" data-install="'+userid+'"value="" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)" style="display: none;"></td>								<td></td>							</tr>');
			}
		});
		if( checkbox.length == 1 || topcheck.length == 1 ){
			setTimeout(function () {
				$('#childtable'+rowindex+' .check_sub_type').prop('disabled',true).prop('checked', true);
				$('#childtable'+rowindex+' .check_sub').prop('disabled', true).prop('checked', true);
	        }, 500);
		}
	});
	
	
	$(document).on('click', '#delete, #duplicate', function(){
		var id 				= $(this).attr('id');
		var checked_install = [];
		var checked_sub 	= [];
		var install_id 		= [];
		var sub_id 			= [];
		var unchecked_id 	= [];
		var type  			= "";

	    var parent_check 	= document.querySelectorAll('input[class="check_installation"]');
	    var child_check 	= document.querySelectorAll('input[class="check_sub"]');

	    parent_check.forEach(function(checkbox) {
		    if (checkbox.checked) {
		        checked_install.push(checkbox.value);
		        install_id.push(checkbox.dataset.id);
		    }else{
		        var data_id		= checkbox.closest('tr').getAttribute('data-index');
		      	unchecked_id.push(data_id);
		    }

	    });

	    child_check.forEach(function(checkbox) {
	    	if (checkbox.checked) {
		        checked_sub.push(checkbox.value);
		        sub_id.push(checkbox.dataset.id);
		    }
	    });

	    if (checked_install.length >0) {
	    	type 	= "Installation type";
	    }else {
	    	type 	= "Sub type";
	    }

	    var data 	= 	{
							id 		: checked_install,
							type 	: install_id,
							sub_id 	: checked_sub,
							status 	: 2
						}

	    if(id == 'delete'){
	    	var action 	= '<?php echo base_url().'admin/administration/installationtype/delete'; ?>';
		
			sweetalert1(action, data, type);
	    }else{
	    	console.log('duplicate');
	    	var action 	= '<?php echo base_url().'admin/administration/installationtype/duplicate'; ?>';

	    	duplicate(action, data);
	    }

		
	})

	function duplicate(action, data){
		$('#options_popup').hide();
		ajax(action, data, '', {
			success: function(data){

				// toastr.clear();
				// toastr.success("Successfully deleted ");
				datatable();
			}
		});
	}

	function sweetalert1(action, data, type){
		Swal.fire({
			title: 'Are you sure?',
			text: "You want to proceed?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes',
			cancelButtonText:'No'
		}).then((result) => {
			if (result.value) {
				toastr.success("Deleting "+type);
				// console.log(data);
				formsubmit1(action, data, type);
			}
			
			
		})
	}

	function formsubmit1(action, data, type){
		$('#options_popup').hide();
		ajax(action, data, '', {
			success: function(data){

				toastr.clear();
				toastr.success("Successfully deleted ");
				datatable();
			}
		});
		
	}

	$(document).ready(function(){
		toastr.options = {
		  "closeButton": true,
		  "newestOnTop": true,
		  "progressBar": true,
		  "positionClass": "toast-top-center",
		  "preventDuplicates": false,
		  "onclick": null,
		  "showDuration": "3000",
		  "hideDuration": "1000",
		  "timeOut": "5000",
		  "extendedTimeOut": "1000",
		  "showEasing": "swing",
		  "hideEasing": "linear",
		  "showMethod": "fadeIn",
		  "hideMethod": "hide"
		}
	});
</script>
