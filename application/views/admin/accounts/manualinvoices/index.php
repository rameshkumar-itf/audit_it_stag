<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Manual Invoices</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>
                <li class="breadcrumb-item active">Manual Invoices</li>
            </ol>
        </div>
    </div>
</div>
<?php echo $notification; ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form class="mt-4 form" id="manualInvoiceForm" action="" method="post">
                    <div class="row">
                        <div class="form-group col-md-6">

                            <label for="activity">Reg Number:</label>

                            <input type="search" autocomplete="off" class="form-control" id="search_reg_no" name="search_reg_no" placeholder="Search Reg Number" onkeyup="search_func(this.value);" value="">
                            <small id="reg_no_error" class="text-danger"></small>

                            <input type="hidden" id="user_id_hide" name="user_id_hide" value="">

                            <div id="plumber_suggesstion" style="display: none;"></div>


                        </div>
                    </div>

                    <div id="remove_items">
                        <h5 class="card-title">Add line items for invoices</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <input type="checkbox" class="line_items" name="line_items[]" value="5">
                                <label>Add Late renewal Fee</label>
                            </div>
                            <div class="col-md-3">
                                <input type="checkbox" class="line_items" name="line_items[]" value="2">
                                <label>Add Plumber card Fee</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12 text-left">
                            <span class="modalloader displaynone"></span>
                            <?php if ($permission) { ?>
                                <button type="button" class="btn btn-primary generate-btn">
                                    Generate Invoices
                                </button>
                            <?php } ?>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="warningModal" tabindex="-1" role="dialog" aria-labelledby="warningModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="warningModalLabel">Attention</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="warningMessages" class="text-danger mb-3">
                </div>
                <p class="font-weight-bold">Confirmation required - to generate manual invoice.</p>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmTriggerBtn">Trigger Renewal</button>
            </div>
        </div>
    </div>
</div>

<!-- <script>
    
        var req = null;

        function search_func(value)
        {
            $("#user_id_hide").val("");
            $("#plumber_suggesstion").hide().html("");
            $('#reg_no_error').text('');

            if ($.isNumeric(value)) {

                    if (req != null) req.abort();
                

                var type1 = 3;

                var strlength = $.trim($('#search_reg_no').val()).length;

                if(strlength > 0)  { 

                    req = $.ajax({

                        type: "POST",

                        url: '<?php echo base_url() . "admin/accounts/manualinvoices/Index/userRegDetails"; ?>',

                        data: {'search_keyword' : value,type:type1},        

                        beforeSend: function(){

                            // $("#search_reg_no").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px");

                        },

                        success: function(data){
                            
                            if(data){

                                $("#plumber_suggesstion").html('');

                                $("#plumber_suggesstion").show();      	

                                $("#plumber_suggesstion").html(data);			

                                $("#search_reg_no").css("background","#FFF");

                            }else{

                                $("#plumber_suggesstion").html('');
                                $("#plumber_suggesstion").show();
                                $('#reg_no_error').text('please enter valid regno');

                            }

                         

                        }

                    });

                }

                else{

                    $("#plumber_suggesstion").hide();

                }

            }else{

                return false;

            }

            

        }

        function selectuser(val,id,nameSurname,plumberstatus) {

            $("#search_reg_no").val(val);
            $("#user_id_hide").val(id);
            $("#plumber_suggesstion").hide();
       

        }


    $(function(){
        $('.modalloader').html('<img src="<?php echo base_url() . 'assets/images/ajax-loader.gif'; ?>" height="50"/>');


        $('.generate-btn').click(function(){

            var reg_no = $('#search_reg_no').val().trim();
            var user_id = $('#user_id_hide').val().trim();
            
           $('#reg_no_error').text('');

            if (reg_no == '') {
                $('#reg_no_error').text('Please enter a Plumber / Reg Number.');
                $('#search_reg_no').focus();
                return false;
            }


            $('.modalloader').removeClass('displaynone');
            $('.generate-btn').prop('disabled', true);

            // Gather line items
            var line_item = [];
            $('.line_items:checked').each(function(i){
                line_item[i] = $(this).val();
            });

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url() . 'admin/accounts/manualinvoices/Index/checkInvoiceWarnings'; ?>',
                data: { user_id:user_id },
                dataType: 'json',
                success: function(response) {
                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);

                    if(response.status === 'warn') {
                        var html = '<ul>';
                        $.each(response.warnings, function(index, value) {
                            html += '<li><strong>* WARNING *</strong> ' + value + '</li>';
                        });
                        html += '</ul>';
                        
                        $('#warningMessages').html(html);
                        $('#warningModal').modal('show');
                    } else if(response.status === 'success') {
                        processInvoiceGeneration();
                    } else {
                        alert(response.message || 'Error executing request.');
                    }
                },
                error: function() {
                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);
                    alert('An error occurred while validating the registration number.');
                }
            });
        });

        $('#confirmTriggerBtn').click(function(){
            $('#warningModal').modal('hide');
            processInvoiceGeneration();
        });

        function processInvoiceGeneration() {
            $('.modalloader').removeClass('displaynone');
            $('.generate-btn').prop('disabled', true);

            var line_item = [];
            $('.line_items:checked').each(function(i){
                line_item[i] = $(this).val();
            });

            var form_data = new FormData();
            form_data.append("user_id", $('#user_id_hide').val().trim());
            form_data.append("reg_no", $('#search_reg_no').val().trim());

            $.each(line_item, function(i, value){
                form_data.append('line_item[]', value);
            });

            $.ajax({
                data: form_data,
                type: 'POST',
                url: '<?php echo base_url() . 'admin/accounts/manualinvoices/Index/manualtriggerinvoice'; ?>',
                contentType: false,
                cache: false,
                processData: false,
                success: function(data)
                {
                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);
                    sweetalertautoclose('Invoices Regenerated successfully.');
                   
                },
                error: function() {
                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);
                    alert('An error occurred while generating the manual invoice.');
                }
            });
        }
    });
</script> -->

<script>
    var req = null;

    function search_func(value) {
        value = $.trim(value);

        if (value == '') {
            $('#reg_no_error').text('Please enter reg no.');
            return;
        }

        if (req != null) {
            req.abort();
        }

        req = $.ajax({
            type: "POST",
            url: '<?php echo base_url() . "admin/accounts/manualinvoices/Index/userRegDetails"; ?>',
            data: {
                search_keyword: value,
                type: 3
            },
            success: function(data) {

                data = $.trim(data);

                if (data != "") {
                    $("#plumber_suggesstion").html(data).show();
                } else {
                    $("#plumber_suggesstion").hide().html("");
                    $("#user_id_hide").val("");
                    $('#reg_no_error').text('No registration number found.');
                }
            }
        });
    }

    function selectuser(val, id, nameSurname, plumberstatus) {
        $("#search_reg_no").val(val);
        $("#user_id_hide").val(id);
        $("#plumber_suggesstion").hide();
        $('#reg_no_error').text('');
    }

    $(function() {

        $('.modalloader').html('<img src="<?php echo base_url() . 'assets/images/ajax-loader.gif'; ?>" height="50"/>');

        $('#search_reg_no').on('input', function() {

            $("#user_id_hide").val("");
            $("#plumber_suggesstion").hide().html("");
            $('#reg_no_error').text('');

            if ($.trim($(this).val()) == '') {
                $("#user_id_hide").val("");
            }
        });

        $('.generate-btn').click(function() {

            var reg_no = $.trim($('#search_reg_no').val());
            var user_id = $.trim($('#user_id_hide').val());

            $('#reg_no_error').text('');

            if (reg_no == '') {
                $('#reg_no_error').text('Please enter a Plumber / Reg Number.');
                $('#search_reg_no').focus();
                return false;
            }

            if (user_id == '') {
                $('#reg_no_error').text('Please select a valid user from the search result.');
                $('#search_reg_no').focus();
                return false;
            }

            $('.modalloader').removeClass('displaynone');
            $('.generate-btn').prop('disabled', true);

            var line_item = [];
            $('.line_items:checked').each(function() {
                line_item.push($(this).val());
            });

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url() . 'admin/accounts/manualinvoices/Index/checkInvoiceWarnings'; ?>',
                data: {
                    user_id: user_id,
                    line_item: line_item
                },
                dataType: 'json',
                success: function(response) {

                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);

                    if (response.status == 'warn') {

                        var html = '<ul>';

                        $.each(response.warnings, function(index, value) {
                            html += '<li><strong>* WARNING *</strong> ' + value + '</li>';
                        });

                        html += '</ul>';

                        $('#warningMessages').html(html);
                        $('#warningModalLabel').text("Attention: Renewal Warnings");
                        $('#warningModal').modal('show');

                    } else if (response.status == 'success') {

                        $('#warningModalLabel').text("Attention:Confirmation required");
                        $('#warningModal').modal('show');
                        // processInvoiceGeneration();

                    } else {

                        alert(response.message || 'Error executing request.');

                    }
                },
                error: function() {

                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);

                    alert('An error occurred while validating the registration number.');
                }
            });

        });

        $('#confirmTriggerBtn').click(function() {

            $('#warningModal').modal('hide');
            processInvoiceGeneration();

        });

        function processInvoiceGeneration() {

            $('.modalloader').removeClass('displaynone');
            $('.generate-btn').prop('disabled', true);

            var form_data = new FormData();

            form_data.append("user_id", $('#user_id_hide').val());
            form_data.append("reg_no", $('#search_reg_no').val());

            $('.line_items:checked').each(function() {
                form_data.append('line_item[]', $(this).val());
            });

            $.ajax({
                data: form_data,
                type: 'POST',
                url: '<?php echo base_url() . 'admin/accounts/manualinvoices/Index/manualtriggerinvoice'; ?>',
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {

                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);

                    sweetalertautoclose('Invoices Regenerated successfully.');

                    // Reset form
                    $('#manualInvoiceForm')[0].reset();
                    $('#user_id_hide').val('');
                    $('#plumber_suggesstion').hide().html('');

                },
                error: function() {

                    $('.modalloader').addClass('displaynone');
                    $('.generate-btn').prop('disabled', false);

                    alert('An error occurred while generating the manual invoice.');
                }
            });
        }

    });
</script>