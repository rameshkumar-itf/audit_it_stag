<style>
	input#startdate {
    width: auto;
}
 .input-container {
  position: relative;
}

.input-container i {
  position: absolute;
  left: 80px; /* Adjust the left position as needed */
  top: 50%;
  transform: translateY(-50%);
  color: #555; /* Adjust the color as needed */
   opacity: 0; /* Hide the icons by default */
  transition: opacity 0.3s ease; /
}
.input-container:hover i {
  opacity: 1; /* Show the icons on hover */
}
.input-container i.fa-plus-circle {
  left: auto;
  left: 45px; /* Adjust the right position as needed */
}
.fa-plus-circle:before {
    content: "\f055";
    color: #2496b2;
}
.ui-widget.ui-widget-content {
    border: 1px solid #c5c5c5;
    width: fit-content;
}
 .ui-widget-header {
    border: 0px!important;
    background: #ffffff !important;
    color: #fffbfb !important;
    font-weight: bold;
  }
  .ui-datepicker .ui-datepicker-title {
    margin: 0 2.3em;
    line-height: 1.8em;
    text-align: center;
    color: black;
}
.ui-state-default, .ui-widget-content .ui-state-default, .ui-widget-header .ui-state-default, .ui-button, html .ui-button.ui-state-disabled:hover, html .ui-button.ui-state-disabled:active {
    border: 0px solid #c5c5c5;
    background: #ffffff !important;
    font-weight: normal;
    color: #454545;
}
.ui-state-default, .ui-widget-content .ui-state-default, .ui-widget-header .ui-state-default, .ui-button, html .ui-button.ui-state-disabled:hover, html .ui-button.ui-state-disabled:active {
    border: 0px solid #c5c5c5 !important;
    background: #ffffff !important;
    font-weight: normal;
    color: #454545;
}
.ui-state-highlight, .ui-widget-content .ui-state-highlight, .ui-widget-header .ui-state-highlight {
    border: 1px solid #dad55e;
    background: #0073ea !important;
    color: #777620;
}

.ui-datepicker-trigger {
    position: absolute;
    top: 50%;
    right: 8px; /* Adjust the right value based on your preference */
    transform: translateY(-50%);
    cursor: pointer;
  }
  .input-container {
  position: relative;
}
button.ui-datepicker-close {display: none;}
 input[type="file"] {
            display: none;
        }
               .ui-state-active, .ui-widget-content .ui-state-active, .ui-widget-header .ui-state-active, a.ui-button:active, .ui-button:active, .ui-button.ui-state-active:hover {
    border: 1px solid #003eff;
    background: #007fff;
    font-weight: normal;
    color: #0073ea !important;
}

/* ADDED BY 02-02-2024 */

	div#learnerModal .modal-dialog {
        max-width: 650px;
    }

    .d-grid{
        gap: 20px;
        display: grid;
    }

    .btn__content {
        gap: 50px;
        display: grid;
        align-items: center;
        justify-content: center;
    }

    .learner__content {
        min-height: 400px;
    }

    .learner__btns {
        display: grid;
        align-items: center;
    }

    .combo__content .combo {
        width: 220px;
        align-items: center;
    }

    .filter__btn {
        width: 220px;
        text-align: center;
    }

	.grade__content .grade {
		width: 220px;
		align-items: center;
	}

	.filter__btn button {
		width: 167px !important;
		padding: 10px !important;
	}

	div#learnerModal .btn-primary {
		background: #007bff;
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
    span.chat__icon {
        cursor: pointer;
    }

    .chat__popup {
        width: 0%;
        height: auto;
        position: relative;
        transition: all 0.5s ease;
    }

    .popup__container {
        width: 0%;
        right: 0;
        height: 100svh;
        overflow: hidden;
        position: absolute;
        background: #babfc7;
    }

    .open__modal {
        width: 50%;

    }

    .open__modal .popup__container {
        width: 50%;
    }

    .modal__body {
        display: flex;
        height: 94svh;
        padding: 20px;
        overflow: auto;
        border: 1px solid;

    }


    .open__modal {
    display: block;
    animation: slideLeft .5s ease-in;
}

.chat__popup {
    width: 0%;
    top: 0;
    width: 100%;
    height: 100svh;
    z-index: 99;
    height: auto;
    position: absolute;
    transition: all .5s ease;
}


@keyFrames slideLeft{
    0%{
        transform: translateX(100%);
    }
}

.breadCrumbs {
    display: flex;
    gap: 20px;
}

button.btn-close {
    border: none;
    background: transparent;
    font-size: 26px;
}

span.heading:after {
    content: "";
    position: absolute;
    right: -36px;
    top: -11px;
    background: #babfc7;
    border-left: 1px solid;
    width: 46px;
    height: 39px;
    transform: rotate(-23deg);
}

    span.heading {
        width: 125px;
        padding: 5px 10px;
        display: block;
        cursor: pointer;
        border: 1px solid;
        text-align: center;
        position: relative;
    }

    .head {
        gap: 11px;
        display: flex;
    }

    body {
        margin: 0;
    }

    * {
        transition: all .3s ease;
    }

    .modal__head {
        border: 1px solid;
        padding: 20px 20px 0;
    }

    .chat {
        width: 100%;
    }

    .chat__input input {
        width: 80%;
        height: 40px;
        padding-left: 10px;
        border-radius: 10px;
        border: 1px solid #babfc7;
    }

    .chat__input input:focus-visible {
        outline: none;
    }

    .chat__input {
        display: flex;
        margin-top: 10px;
        align-items: center;
        justify-content: space-around;
    }

    .chat__input span {
        padding: 5px;
        cursor: pointer;
    }

    .chat__input span:hover {
        color: #ffffff;
        border-radius: 6px;
        background: #000000;
    }

    .files {
        width: 89%;
        background: red;
        position: absolute;
        transition: all .5s ease;
        transform: translateX(110%);
    }

    .log {
        width: 90%;
        position: absolute;
        background: burlywood;
        transform: translateX(110%);
    }

    .files.open {
        display: block;
        transform: translateX(0%);
    }

    .files.change {
        transform: translateX(-110%);
    }

    .log.open {
        transform: translateX(0);
    }

    .chat.close {
        transform: translateX(-110%);
    }

    .chat__field {
        height: 92%;
        padding: 0 20px;
        overflow-y: auto;
        border-bottom: 1px solid;
    }

    .from {
        display: grid;
    }

    .to {
        display: flex;
        flex-flow: column;
        justify-content: end;
        align-items: flex-end;
    }

    .to span:nth-child(2) {
        text-align: end;
    }

    span.mgs__content {
        width: 60%;
        background: #fff;
        padding: 15px 20px;
        border-radius: 40px;
    }

    .from span:nth-child(2) {
        margin-top: 5px;
        padding-left: 20px;
        width: fit-content;
    }

    .to span:nth-child(2) {
        margin-top: 5px;
        padding-right: 15px;
    }

    .chat__field::-webkit-scrollbar {
        display: none;
    }
    .table-responsive th, .table-responsive td {
        position: relative;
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
        width: 100%;
        display: flex;
        margin: auto;
        color: #fff;
        height: 30px;
        padding: 0 5px;
        align-items: center;
        justify-content: center;
    }


</style>
<?php
	$games 		= isset($games) ? $games : '';
	$students 	= isset($students) ? $students : '';
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />


<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="table-responsive mt_20">
					<table class="table table-bordered table-striped datatables fullwidth text_left parenttable student_data">
						<thead>
							<tr>
								<th><input type="checkbox" class="check_all"></th>
								<th>Date Of Birth</th>
								<th>Student Name</th>
								<th>Class</th>
								<th>Learner's</th>
								<th>Chat</th>
								<th>Files</th>
								<th>Checkbox</th>
								<th>Lock</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody class="parenttablebody">
							<tr class="norecordfound" >
				                <td><input type="checkbox" class="check_install_type"></td>
				                <td><span id="editable" onclick="additem(this)">+Add new</span></td>
				                <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
				            </tr>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>

            <!-- LEARNER Modal -->
            <div class="modal fade" id="learnerModal" tabindex="-1" role="dialog" aria-labelledby="learnerModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal__title">Learner Selector</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="filter">
                                <p class="title">Filter</p>
                                <div class="grade__content d-flex justify-content-between">
                                    <div class="grade d-flex justify-content-between ">
                                        <label for="grade">Grade</label>
                                        <select name="" id="grade">
                                            <option value="">option1</option>
                                            <option value="">option2</option>
                                            <option value="">option3</option>
                                        </select>
                                    </div>
                                    <div class="filter__btn">
                                        <button class="btn btn-primary">Mass Imports</button>
                                    </div>
                                </div>
                                <div class="combo__content d-flex justify-content-between">
                                    <div class="combo d-flex justify-content-between">
                                        <label for="combo">Class/ Combo</label>
                                        <select name="" id="combo">
                                            <option value="">option1</option>
                                            <option value="">option2</option>
                                            <option value="">option3</option>
                                        </select>
                                    </div>
                                    <div class="filter__btn">
                                        <button class="btn btn-primary">View CSV Templates</button>
                                    </div>
                                </div>
                            </div>
                            <div class="learner">
                                <p class="title">Learners</p>
                                <div class="learner__content d-flex justify-content-between">
                                    <div class="learner__table">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Name/Surename</th>
                                                    <th>Gender</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Maaran</td>
                                                    <td>M</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="learner__btns">
                                        <div class="btn__content">
                                            <div class="d-grid">
                                                <button class="btn btn-primary">Add</button>
                                                <button class="btn btn-primary">Add All</button>
                                            </div>
                                            <div class="d-grid">
                                                <button class="btn btn-primary">Remove</button>
                                                <button class="btn btn-primary">Remove All</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="learner__table">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Name/Surename</th>
                                                    <th>Gender</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Maaran</td>
                                                    <td>M</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Save changes</button>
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
<div class="chat__popup" id="chat__popup">
    <div class="popup__container">
        <div class="modal__head">
            <button class="btn-close" id="closeLearner">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="head">
                <span class="heading" onclick="chat()">Chat</span>
                <span class="heading" onclick="files()">Files</span>
                <span class="heading" onclick="logActivity()">Activity Log</span>
            </div>
        </div>
        <div class="modal__body">

            <div class="chat" id="chat">
               
                  
                        <div class="chat__field" id="chatField">
                        </div>
                    
               
                    <!-- div class="from">
                        <span class="mgs__content">Message Content</span>
                        <span>29-01-2024</span>
                    </div>
                    <div class="to">
                        <span class="mgs__content">Message Content</span>
                        <span>29-01-2024</span>
                    </div>
                </div> -->

                <div class="chat__input">
                      <input type="text" placeholder="Type a message" id="userInput">
            <span onclick="sendMessage()"><i class="fa-solid fa-angles-right"></i></span>
                </div>
            </div>
          
            <div class="files" id="files">
              
                <div id="preview-container"></div><br><br>
        
      <div class="dz-preview dz-processing dz-image-preview dz-success dz-complete"></div>
  <div class="upload dropzone dropzone-default dropzone-success dz-clickable1" id="file_dropzone5">
    <span class="circle"></span>
    <div class="dz-message needsclick">Drop your files here or <span>Browse</span></div>
  </div>
            </div>

            <div class="log" id="log">Activity log</div>

        </div>
    </div>
</div>         
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>

<!-- ADDED BY 02-02-2024 -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Include jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<script type="text/javascript">
	var table 		= $('.student_data').DataTable();
	var id  		= '';
	var type  		= '';
	var date_id  	= '';
	var select_id 	= [];
	var games 		= <?php echo json_encode($games); ?>;
	var students 	= <?php echo json_encode($students); ?>;
	var tempSelectedObj = '';
	var currentItem = '';

	$(document).ready(function() {
		datatable();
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
		setTimeout(function() {

			table.rows().every(function (index) {
			    // Get the row node
			    var rowNode = this.node();
			    
			    // Find and initialize Select2 for select dropdowns in the row
			    $(rowNode).find('select#student'+index).select2().on('select2:open', handleSelect2Open);
			    $(rowNode).find('select#games'+index).select2().on('select2:open', handleSelect2Open);
			    // $(rowNode).find('select.game0').select2();
			    $("#startdate"+index).datepicker({
			      	changeMonth: true,
			      	changeYear: true,
			      	dateFormat: 'yy-mm-dd', 
			       	showButtonPanel: true,
			       	buttonText: "Today",
			       	monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
			       	beforeShow: function (input, inst) {
				      // Add a custom button with the 'today-button' class
			       		date_id  		= $(input).attr('id');
			       		id 				= $(input).data('id');
			       		console.log(id);
				      	var buttonPane 	= $(this).datepicker('widget').find('.ui-datepicker-buttonpane');
				      	var todayButton = $('<button type="button" class="ui-datepicker-current ui-state-default ui-priority-secondary ui-corner-all today-button">Today</button>');
				    }

			    });
			});

			// $('#fa1').on('click', function () {
		    // 	console.log('hello')
		    //   	$("#startdate"+id).datepicker('show');
		    // });
		    $('.learner').on('click', function(){
				id      = $(this).data('id');
			})
	
			date_icon_clickfunction();
		    
			
		}, 1000);
	});

    function status(val){
        var tdelement       = val.closest('td');
        var ulist           = tdelement.querySelector('.type_status');
        ulist.style.display = 'block';
        ulist.tabIndex      = 0;
        ulist.focus();
    }

    function status_toggle(val){
        val.style.display = 'none';
    }

    function update_status(val){
        var tdelement       = val.closest('td');
        var ulist           = tdelement.querySelector('.type_status');
        var span            = tdelement.querySelector('.status');
        var data            = {
                                select_id   : ulist.dataset.id,
                                status      : val.value
                              }

        var res     = add_new_item(data);   
        if(val.value == 1){
            span.classList.remove('status_inactive');

            if(!span.classList.contains('status_active')){
                span.classList.add('status_active');
            }

            span.innerHTML  = "Active";
        }else if(val.value == 0){
            span.classList.remove('status_active');

            if(!span.classList.contains('status_inactive')){
                span.classList.add('status_inactive');
            }

            span.innerHTML  = "Inactive";
        }
        ulist.style.display = "none";      

    }

    $(document).on('click', '.table_checkbox', function(){
        id          = $(this).data('id');
        var value   = ($(this).prop('checked') == true) ? 1 : 0 ;
        var data    = {
                        select_id   : id,
                        checkbox    : value
                      }
        add_new_item(data);

    });

    $(document).on('click', '.switch_input', function(){
        id          = $(this).data('id');
        var value   = ($(this).prop('checked') == true) ? 1 : 0 ;
        var data    = {
                        select_id   : id,
                        lock_value  : value
                      }
        add_new_item(data);

    });

    $(document).on('change','.file_input', function () {
        var formData = new FormData();
        id          = $(this).data('id');
        formData.append('id',id);
        var files   = this.files;
        for (var i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }              
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/fileupload',
            type: 'POST',
            data: {select:id,data:formData},
            processData: false, 
            contentType: false,
            success: function (response) {
                console.log('File(s) uploaded successfully:', response);
            },
            error: function (error) {
                console.error('Error uploading file:', error);
            }
        });              

});

    
        const chatPopup = document.getElementById('chat__popup');
        const closeLearner = document.getElementById('closeLearner');
        const chatt = document.getElementById('chat');
        const file = document.getElementById('files');
        const log = document.getElementById('log');

            const openPopup = () => {
                chatPopup.classList.toggle('open__modal');
                // const chatIcon = document.querySelector('.chat__icon');
                // const dataId = chatIcon.getAttribute('data-id');
               // console.log('dataId:', dataId); 
            }
               closeLearner.addEventListener('click', () => {
               chatPopup.classList.toggle('open__modal');
            })
    const chat = () => {
        file.classList.remove('open');
        file.classList.remove('change');
        file.classList.add('close');
        log.classList.remove('open');
        log.classList.add('close');
        chatt.classList.remove('close');
        chatt.classList.add('open');      
        //console.log("chat");
    }
    const files = () => {
        chatt.classList.remove('open');
        chatt.classList.add('close');
        log.classList.remove('open');
        log.classList.add('close');
        file.classList.remove('close');
        file.classList.remove('change');
        file.classList.add('open');
        console.log("files");
    }
    const logActivity = () => {
        chatt.classList.remove('open');
        chatt.classList.add('close');
        file.classList.remove('open');
        file.classList.remove('close');
        file.classList.add('change');
        log.classList.remove('close');
        log.classList.add('open');
        console.log("log");
    }
	$('.check_all').on('click', function(){
		if($(this).prop('checked') == true){
			$('.check_install_type').prop('checked',true);
		}else{
			$('.check_install_type').prop('checked',false);
		}
		checkbox();
	});

	$(document).on('click', '.check_install_type', function() {
		checkbox();
    });

    function checkbox()
    {
    	var arr 	= [];
    	select_id   = [];
    	$('.student_data input[class="check_install_type"]').each(function(){
    		if($(this).prop('checked') == false){
    			arr.push(false);
    		}else{
    			arr.push(true);
    			select_id.push($(this).data('id'))
    		}
    	})
    	if(!arr.includes(true)){
    		$('#options_popup').hide();
    	}else{
    		$('#options_popup').show();
    	}
    	if(arr.includes(false)){
    		$('.check_all').prop('checked',false);
    	}else {
    		$('.check_all').prop('checked',true);
    	}

    	$('#options_popupLabel ').html(select_id.length);
    }

	function date_icon_clickfunction()
	{
		$('.fa-calendar-alt').on('click', function () {

	    	date_id 	= $(this).closest('.input-container').find('input').attr('id');
	    	id 			= $(this).closest('.input-container').find('input').data('id');
	      	$("#"+date_id).datepicker('show');
	    });
		$('.fa-plus-circle').on('click', function () {
	    	date_id  	= $(this).closest('.input-container').find('input').attr('id');
	    	id 			= $(this).closest('.input-container').find('input').data('id');
	      	$("#"+date_id).datepicker('show');
	    });
	}
	
	function datatable()
	{	
		table.destroy();

		table = $('.student_data').DataTable({
			"sort": false,
			// "searching" : true,
			// "paging" 	: true,
			// "info" 		: true,
			"ajax": {
	            "url": "<?php echo base_url()."admin/administration/eduviz/DTeduviz"; ?>",
	            "type": "POST"
	        },
	        "columns": [
	            { "data": "check" },
	            { "data": "dob" },
	            { "data": "student",'className':'dt-select2' },
	            { "data": "games" },
	            { "data": "learners" },
	            { "data": "chat" },
	            { "data": "files" },
	            { "data": "checkbox" },
	            { "data": "lock" },
	            { "data": "status" }
	        ],
	       
	        "createdRow": function(row, data, dataIndex) {
	        	// console.log(row+dataIndex);
                $(row).find('select').select2();
            }
		});
		


		// $.ajax({
        //     type: 'POST',
        //     url: '<?php echo base_url()."admin/administration/eduviz/DTeduviz"; ?>',
        //     data: { },
        //     success: function(response) {
        //     	console.log(response);
        //     }
        // });
	}

	$(document).on('click', '.ui-datepicker-current[data-handler="today"]', function () {
	    setToday();
	    $('#'+date_id).datepicker('hide');
	});


	function setToday() {
	    var today = new Date();
	    var dd = String(today.getDate()).padStart(2, '0');
	    var mm = String(today.getMonth() + 1).padStart(2, '0');
	    var yyyy = today.getFullYear();
	    //  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
	  	// var mm = monthNames[today.getMonth()];
	  	// console.log(today.getMonth());
	    today = yyyy + '-' + mm + '-' + dd;
	    $("#"+date_id).val(today);
	    $('#fa'+id+', #cir'+id).hide();
	    var data  	= 	{
							select_id : id,
							date 	  : today	
						}
		add_new_item(data);
		if (id == '') {
        	datatable();
        }
	    // $('.fa-calendar-alt, .fa-plus-circle').hide();
	}

	function handleSelect2Open() {
	    if (typeof tempSelectedObj === 'undefined') {
	        tempSelectedObj = null;
	    }
	    tempSelectedObj = this;
	    type 	= $(this).attr('id');
	    id 		= $(this).data('id');
	}

	function additem(val)
	{
		// $('.norecordfound').remove();
		table.destroy();
		table  	= $('.student_data').DataTable();
		var checkbox  		= '<input type="checkbox" class="check_install_type">';
		var datepicker  	= '<div class="input-container"><i class="fas fa-calendar-alt"></i><i class="fas fa-plus-circle"></i><input type="text" class="form-control startdate" name="startdate" id="startdate"  value="" data-id="" autocomplete="off"></div>';
		var student_drop 	= <?php echo json_encode(form_dropdown('students', $students, '','id="student" class="select2 student" data-id=""')); ?>;
		var games_drop 		= <?php echo json_encode(form_dropdown('games', $games, '','id="games" class="select1 game" data-id=""')); ?>;
		var newRowData = [
			                checkbox,
			                datepicker,
			                student_drop,
			                games_drop,
			                '',
			                '',
			                '',
			                '',
			                '',
			                ''
			            ];
        table.row.add(newRowData).draw();

        var rowToRemove = $(val).closest('tr');
        table.row(rowToRemove).remove().draw();
        $('.game').select2().on('select2:open', handleSelect2Open);
        $('.student').select2().on('select2:open', handleSelect2Open);
        $("#startdate").datepicker({
			      	changeMonth: true,
			      	changeYear: true,
			      	dateFormat: 'yy-mm-dd', 
			       	showButtonPanel: true,
			       	buttonText: "Today",
			       	monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
			       	beforeShow: function (input, inst) {
				      // Add a custom button with the 'today-button' class
			       		date_id  		= $(input).attr('id');
			       		id 				= $(input).data('id');
			       		console.log(id);
				      	var buttonPane 	= $(this).datepicker('widget').find('.ui-datepicker-buttonpane');
				      	var todayButton = $('<button type="button" class="ui-datepicker-current ui-state-default ui-priority-secondary ui-corner-all today-button">Today</button>');
				    }

			    });
        date_icon_clickfunction();
        
	}


	$(document).on('keyup','input.select2-search__field',function (e) {

            if (e.keyCode === 13) {

	            var newValue = $(this).val();

	            var newOpt = $('<option>')
	                .val(newValue)
	                .text(newValue);

	            $(tempSelectedObj)
	                .append(newOpt);

	            $(tempSelectedObj)
	                .val(newValue)
	                .select2('close');
	            if (type.indexOf('student') !== -1) {
	            	var data = {
						select_id : id,
						student 	  : value
					}
	            }else {
	            	var data = {
						select_id : id,
						games 	  : value
					}
	            }
	            
	            add_name(newValue);
	            add_new_item(data);
	            if (id == '') {
		        	datatable();
		        }  
	        }
	})

	$(document).on('change','.startdate', function(){
		var value 	= $(this).val();
        id 			= $(this).data('id'); 

		$('#fa'+id+', #cir'+id).hide();
		var data  	= 	{
							select_id : id,
							date 	  : value	
						}
		add_new_item(data);
		if (id == '') {
        	datatable();
        }
	});

	$(document).on('change','.student', function(){
		var value 	= $(this).find(":selected").text();
		type  		= $(this).attr('id');
        id 			= $(this).data('id'); 
        var data = {
						select_id : id,
						student   : value

					}
        add_new_item(data); 
        if (id == '') {
        	datatable();
        }
	});
	$(document).on('change','.game', function(){
		var value 	= $(this).find(":selected").text();
		type  		= $(this).attr('id');
        id 			= $(this).data('id'); 
        var data = {
						select_id : id,
						games 	  : value

					}
        add_new_item(data); 
        if (id == '') {
        	datatable();
        }
	});

	function add_name(value)
	{

		var data = {
						category  : type,
						value 	  : value
					}
		$.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/update_name"; ?>',
            data: { data },
            success: function(response) {
            }
        });		
	}

	function add_new_item(data)
	{
		// alert(type);
		// var data = {
		// 				select_id : id,
		// 				category  : type,
		// 				value 	  : value

		// 			}
		// console.log(data);
		$.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/update"; ?>',
            data: { data },
            success: function(response) {
                return response;
            }
        });
	}

    $(document).on('click', '#delete, #duplicate', function(){
        var type    = $(this).attr('id');
        var action  = '';
        var data    =   {
                            id      : select_id
                        }

        if (type == 'delete') {
            action  = '<?php echo base_url().'admin/administration/eduviz/delete'; ?>';
            sweetalert1(action, data);
        }else {
            action  = '<?php echo base_url().'admin/administration/eduviz/duplicate'; ?>';
            duplicate(action, data);
        }
    });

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

    function sweetalert1(action, data){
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
                toastr.success("Deleting ");
                // console.log(data);
                formsubmit1(action, data);
            }
            
            
        })
    }

    function formsubmit1(action, data){
        $('#options_popup').hide();
        ajax(action, data, '', {
            success: function(data){

                toastr.clear();
                toastr.success("Successfully deleted ");
                datatable();
            }
        });
        
    }
/***popup**/

	document.addEventListener("DOMContentLoaded", function () {
           
        });

        // function sendMessage() {
        //     const userInput = document.getElementById("userInput").value.trim();

        //     if (userInput !== "") {
        //         addMessage("from", userInput);
        //         document.getElementById("userInput").value = "";
        //         const chatField = document.getElementById("chatField");
        //         chatField.scrollTop = chatField.scrollHeight;
        //     }
        // }
     function sendMessage() {
            const userInput = document.getElementById("userInput").value.trim();

            if (userInput !== "") {
                // Add user's message to the chat with "from" class
                addMessage("from", userInput);

                // Clear user input
                document.getElementById("userInput").value = "";

                // Scroll to the bottom of the chat
                const chatField = document.getElementById("chatField");
                chatField.scrollTop = chatField.scrollHeight;
            }
        }
        function getCurrentDate2() {
            const now = new Date();
            const day = now.getDate();
            const month = now.getMonth() + 1; // Month is zero-based, so we add 1
            const year = now.getFullYear();

            const formattedDay = (day < 10) ? `0${day}` : day;
            const formattedMonth = (month < 10) ? `0${month}` : month;

            return `${formattedDay}/${formattedMonth}/${year}`;
        }

        function addMessage(sender, content, date) {alert(45);
            const chatField = document.getElementById("chatField");
            const messageDiv = document.createElement("div");
            messageDiv.className = sender;
            messageDiv.innerHTML = `<div class="from"><span class="mgs__content">${content}</span><span>${getCurrentDate2(date)} ${getTimeDifference2(date)}</span>`;
            chatField.appendChild(messageDiv);
            sendChatMessage(content);
        }
        function getTimeDifference2(date) {
            const now = new Date();
            const timestamp = new Date(date);
            if (isNaN(timestamp)) {
               return '0 sec ago';
        }
        const seconds = Math.floor((now - timestamp) / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);
        const days = Math.floor(hours / 24);

            if (days > 0) {
                 return `${days} day${days > 1 ? 's' : ''} ago`;
                } else if (hours > 0) {
                 const remainingMinutes = minutes % 60;
                return `${hours} hr${hours > 1 ? 's' : ''} ${remainingMinutes} min${remainingMinutes > 1 ? 's' : ''} ago`;
            } else if (minutes > 0) {
                return `${minutes} min${minutes > 1 ? 's' : ''} ago`;
            } else {
                return `${seconds} sec${seconds !== 1 ? 's' : ''} ago`;
            }
            }

const date = "2024-02-07T12:30:00Z"; 
const timeDifference = getTimeDifference(date);
console.log(timeDifference);

function getCurrentDate() {
    const now = new Date();
    return `${now.getDate()}-${now.getMonth() + 1}-${now.getFullYear()}`;
}
function getCurrentDate(inputDate) {//console.log(inputDate);
    const parsedDate = new Date(inputDate);
    const day = parsedDate.getDate();
    const month = parsedDate.getMonth() + 1; 
    const year = parsedDate.getFullYear();

    const formattedDay = (day < 10) ? `0${day}` : day;
    const formattedMonth = (month < 10) ? `0${month}` : month;

    return `${formattedDay}/${formattedMonth}/${year}`;
 }
function getTimeDifference(inputDate) {
    const currentDate = new Date();
    console.log(currentDate);
    const parsedDate = new Date(inputDate);
    console.log(parsedDate);
    const timeDifference = currentDate - parsedDate;
    const seconds = Math.floor(timeDifference / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (days > 0) {
        return `${days} day${days > 1 ? 's' : ''} ago`;
    } else if (hours > 0) {
        const remainingMinutes = minutes % 60;
        return `${hours} hr${hours > 1 ? 's' : ''} ${remainingMinutes} min${remainingMinutes > 1 ? 's' : ''} ago`;
    } else if (minutes > 0) {
        return `${minutes} min${minutes > 1 ? 's' : ''} ago`;
    } else {
        return `${seconds} sec${seconds !== 1 ? 's' : ''} ago`;
    }
}

function getCurrentDateTime(inputDate) {
    const parsedDate = new Date(inputDate);
    const day = parsedDate.getDate();
    const month = parsedDate.getMonth() + 1; // Month is zero-based, so we add 1
    const year = parsedDate.getFullYear();
    const hours = parsedDate.getHours();
    const minutes = parsedDate.getMinutes();

    const formattedDay = (day < 10) ? `0${day}` : day;
    const formattedMonth = (month < 10) ? `0${month}` : month;
    const formattedHours = (hours < 10) ? `0${hours}` : hours;
    const formattedMinutes = (minutes < 10) ? `0${minutes}` : minutes;

    return `${formattedDay}/${formattedMonth}/${year} ${formattedHours}:${formattedMinutes}`;
}

function calculateTimeDifference(insertTime, currentTime) {
    const differenceInSeconds = Math.floor((currentTime - new Date(insertTime)) / 1000);

    if (differenceInSeconds < 60) {
        return `${differenceInSeconds} seconds ago`;
    } else if (differenceInSeconds < 3600) {
        const minutes = Math.floor(differenceInSeconds / 60);
        return `${minutes} minutes ago`;
    } else if (differenceInSeconds < 86400) {
        const hours = Math.floor(differenceInSeconds / 3600);
        return `${hours} hours ago`;
    } else {
        return 'Posted on ' + getCurrentDateTime(insertTime);
    }
}
function sendChatMessage(message) {
    const xhr = new XMLHttpRequest();
    const url = '<?php echo base_url(); ?>admin/administration/Eduviz/eduvizchat';
    const data = 'message=' + encodeURIComponent(message);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (response.chatData) {
                    const chatContent = response.chatData;
                    console.log(chatContent);
                    console.log(chatContent);
                }

                console.log('Message sent successfully:', xhr.responseText);
               
            } else {
                
                console.error('Error sending message:', xhr.statusText);
            }
        }
    };

    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send(data);
}
function getChatData() {
    const xhr = new XMLHttpRequest();
    const url = '<?php echo base_url(); ?>admin/administration/Eduviz/eduvizchat';

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);

                if (response.chatData) {
                    const chatContent = response.chatData;
                    displayChatContent(chatContent);
                }
            } else {
                console.error('Error fetching chat data:', xhr.statusText);
            }
        }
    };

    xhr.open('GET', url, true);
    xhr.send();
}
document.addEventListener('DOMContentLoaded', getChatData);
function displayChatContent(chatContent) {//alert(44636);
    const chatField = document.getElementById("chatField");
 console.log(chatContent);
    for (const message of chatContent) {
        const messageDiv = document.createElement("div");
         messageDiv.className = `from`;
        messageDiv.innerHTML = `
    <div class="from">
        <span class="mgs__content">${message.chat_message}</span>
        <span>${getCurrentDate(message.created_at)}   ${getTimeDifference(message.created_at)}</span>
    </div>`;
        chatField.appendChild(messageDiv);
    }
}

</script>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script> 
<script>
    if (!Dropzone.instances || !Dropzone.instances.length) {
    var myDropzone = new Dropzone("#file_dropzone5", {
        url: "<?php echo base_url()."ajax/index/ajaxfileupload2"; ?>",
        maxFilesize: 5,
        acceptedFiles: ".jpg, .jpeg, .png, .gif",
        addRemoveLinks: true,
        init: function () {
           this.on("success", function (file, response) {
    
    console.log("File uploaded successfully:", response);
     });

            this.on("removedfile", function (file) {
                
                console.log("File removed:", file);
            });

            
            this.on("addedfile", function (file) {
                console.log("File added:", file);
                var removeButton = Dropzone.createElement("<p class='dz-remove-btn' data-dz-remove></p>");
                var _this = this;

                removeButton.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    _this.removeFile(file);
                });

                file.previewElement.appendChild(removeButton);

                $("#preview-container").append(file.previewElement);
            });
        }
    });
} else {
    console.log("Dropzone already attached to the element.");
}
$.ajax({
    type: "GET",
    url: "<?php echo base_url('admin/administration/Eduviz/getInsertFiles'); ?>",
    dataType: "json",
    success: function(response) {
        if (response.chatFiles) {
            const chatFiles = response.chatFiles;

           
            const previewContainer = document.getElementById("preview-container");
            
            let imageCountInRow = 0;

            let currentRow = document.createElement("div");
            currentRow.className = "image-row";

            chatFiles.forEach(file => {
                const fileDiv = document.createElement("div");
                fileDiv.className = "dz-preview dz-processing dz-image-preview dz-success dz-complete";

                const fileContent = document.createElement("div");
                fileContent.className = "dz-details";

                const imageElement = document.createElement("img");
                imageElement.src = "<?php echo base_url('assets/uploads/admin/eduvizchat/'); ?>" + file.file;
                imageElement.alt = "Image";
                imageElement.width = 120;
                imageElement.height = 120;

                const deleteIcon = document.createElement("i");
                deleteIcon.className = "fas fa-trash-alt delete-icon";
                deleteIcon.setAttribute("data-file", file.file); // Store file name as data attribute
                deleteIcon.addEventListener("click", deleteImage);

                const downloadIcon = document.createElement("i");
                downloadIcon.className = "fas fa-download download-icon";
                downloadIcon.setAttribute("data-file", file.file); // Store file name as data attribute
                downloadIcon.addEventListener("click", downloadImage);

                const fileName = document.createElement("div");
                fileName.className = "dz-filename";

                fileName.appendChild(deleteIcon);
                fileName.appendChild(downloadIcon);
                fileName.appendChild(imageElement);

                fileContent.appendChild(fileName);
                fileDiv.appendChild(fileContent);
                currentRow.appendChild(fileDiv);

                imageCountInRow++;

                if (imageCountInRow === 5) {
                    previewContainer.appendChild(currentRow);

                    currentRow = document.createElement("div");
                    currentRow.className = "image-row";

                    imageCountInRow = 0;
                }
            });

            if (imageCountInRow > 0) {
                previewContainer.appendChild(currentRow);
            }
        } else {
            console.error("Error retrieving chatFiles from server.");
        }
    },
    error: function(jqXHR, textStatus, errorThrown) {
        console.error("AJAX Error:", textStatus, errorThrown);
    }
});
function downloadImage() {
    const fileName = this.getAttribute("data-file");
    console.log("Download image:", fileName);

   
}

function downloadImage() {
    const fileName = this.getAttribute("data-file");
    console.log("Download image:", fileName);

    const downloadLink = document.createElement("a");
    downloadLink.href = "<?php echo base_url('assets/uploads/admin/eduvizchat/'); ?>" + fileName;
    downloadLink.download = fileName;

    document.body.appendChild(downloadLink);

    downloadLink.click();

    document.body.removeChild(downloadLink);
}


function deleteImage() {
    
    const fileName = $(this).data("file");

    console.log("Delete image:", fileName);

    let _this = this;

  
    $.ajax({
        type: "POST", 
        url: "<?php echo base_url('admin/administration/Eduviz/deleteImage'); ?>",
        data: { fileName: fileName },
        success: function(response) {
            console.log("File deleted successfully:", response);

            
            const fileDiv = $(_this).closest(".dz-preview");
            if (fileDiv) {
                fileDiv.remove();
            } else {
                console.error("File element not found in the preview container.");
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("AJAX Error:", textStatus, errorThrown);
        }
    });
}


$(document).on("click", ".delete-icon", deleteImage);
</script>

