function baseurl(){
    var base = window.location;

    if(base.host=='localhost'){
        return "http://" + base.host + "/audit_it/";
    }else if(base.host=='diyesh.com'){
        return "https://" + base.host + "/auditit_new/pirb_new/pirb/";
    }else{
        return "https://" + base.host + "/";
    }
}


function datatables(selector, options={}){
    $(selector).DataTable({
        "searching"     : (options.search && options.search=='0') ? false : true,
        "lengthChange"  : (options.length && options.length=='0') ? false : true
    });
}

function ajaxdatatables(selector, options={}){
    console.log(selector);
    console.log(options);
    if(options.destroy && options.destroy==1){
        $(selector).DataTable().destroy();
    }
    
    var order = (options.order) ? options.order : [[0, 'asc']];
    
    var columndefs      = [];
    
    var columndefsobj   = {};
    if(options.target)  columndefsobj['targets']    = options.target;
    if(options.sort)    columndefsobj['orderable']  = (options.sort=='1') ? true : false;
    columndefs.push(columndefsobj);
    
    var columndefsobj1  = {};
    if(options.target1)     columndefsobj1['targets']   = options.target1;
    if(options.visible1)    columndefsobj1['visible']   = (options.visible1=='1') ? true : false;
    if(options.target1 && options.visible1) columndefs.push(columndefsobj1);
    
    var optiondata = {
        'processing'    :   true,
        'serverSide'    :   true,        
        'ajax'          :   {
                                'url'       :   options.url,
                                'data'      :   (options.data) ? options.data : {},
                                'dataType'  :   'json',
                                'type'      :   (options.method) ? options.method : 'post',
                                'complete'  :   function(){
                                                    tooltip();
                                                }
                                
                            },
        'columns'       :   options.columns,
        'order'         :   order,
        'columnDefs'    :   columndefs,
        'searching'     :   (options.search && options.search=='0') ? false : true,
        'lengthMenu'    :   (options.lengthmenu && options.lengthmenu.length > 0) ? options.lengthmenu : [10, 25, 50, 100],
        'lengthChange'  :   (options.lengthchange && options.lengthchange=='0') ? false : true, /* NEW CPD - 28/02/2022*/
            'rowId'         :   (options.rowid && options.rowid!='') ? options.rowid : false,  /* NEW CPD - 28/02/2022*/ 
        'language'      :   (options.language && options.language!='') ? options.language : false,  /* NEW DESIGN - 07/02/2024*/ 
            'initComplete'  :   (options.initcomplete && options.initcomplete!='') ? options.initcomplete : false, /* NEW DESIGN - 07/02/2024 */ 
    };
    
    if(options.createdrow){
        optiondata.createdRow = options.createdrow
    }
    
    $(selector).DataTable(optiondata);
}


/** Jquery Validation **/

function validation(selector, rules, messages, extras=[])
{
    //edit
    $.validator.addMethod("lettersonly", function(value, element) {
      return this.optional(element) || /^[a-z \s]+$/i.test(value);
    }, "Please Enter Letters Only.");
    
    $.validator.addMethod("lettersandhypen", function(value, element) {
      return this.optional(element) || /^[a-z0-9#-\s]+$/i.test(value);
    }, "Please Enter Letters, Number, Asterisk and Hypens Only.");
    
    $.validator.addMethod("lettersandhypenonly", function(value, element) {
      return this.optional(element) || /^[a-zA-Z-\s]+$/i.test(value);
    }, "Please Enter Letters and Hypens Only.");
    
    $.validator.addMethod("noSpace", function(value, element) { 
        return value.indexOf(" ") < 0 && value != ""; 
    }, "No space please and don't leave it empty");
    
    var validation = {};
    
    validation['rules']             =   rules;
    validation['messages']          =   messages;
    validation['errorElement']      =   (extras['errorElement']) ? extras['errorElement'] : 'p';
    validation['errorClass']        =   (extras['errorClass']) ? extras['errorClass'] : 'error_class_1';
    validation['ignore']            =   (extras['ignore']) ? extras['ignore'] : ':hidden';
    validation['errorPlacement']    =   function(error, element) {
                                            if(element.attr('data-date') == 'datepicker' && (!element.hasClass("show-err-nxt"))){
                                                $(element).parent().parent().append(error);
                                            } else if (element.attr('data-checkbox') == 'checkboxs') {                        
                                                $(element).parent().parent().append(error);
                                            }else if(element.attr('data-checkbox') == 'checkbox1'){
                                                $(element).parent().append(error);
                                            }else if(element.attr('data-radio') == 'radio1'){
                                                $(element).parent().append(error);
                                            }else if(element.attr('data-select') == 'select2'){
                                                $(element).parent().append(error);
                                            }else if(element.attr('data-textbox') == 'textbox1'){
                                                $(element).parent().append(error);
                                            }else if(element.attr('data-editor') == 'editor'){
                                                $(element).parent().append(error);
                                            }else if (element.attr('data-group') == 'group') { /* 30-03/2023 */
                                                $(element).parent().parent().append(error);
                                            }else if (element.attr('data-checkbox') == '#checkboxes') {                        
                                                $(element.attr('data-checkbox')).after(error);
                                            } else if (element.attr('data-radio') == '#radio1') {
                                                $(element.attr('data-radio')).after(error);
                                            }else if (element.attr("id") == "province") {
                                                error.insertAfter(element.next());
                                                error.hide();
                                            }else if (element.attr("id") == "suburb") {
                                                error.insertAfter(element.next()); 
                                            }else if (element.attr("id") == "city") {
                                                error.insertAfter(element.next()); 
                                            }else if (element.attr("id") == "ncnotice") {
                                                error.insertAfter(element.next()); 
                                            }else if (element.hasClass("show-err-nxt")) {
                                                error.insertAfter(element.next()); 
                                            }else{
                                                error.insertAfter(element);
                                            }
                                        }
    var validator = $(selector).validate(validation);                       
    if(extras['callback']){
        return validator;
    }
}

function select2(selector){
    $(selector).select2();
}

function tooltip(){
    $('[data-toggle="tooltip"]').tooltip(); 
}

function sweetalert(action, data){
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
            formsubmit(action, data)
        }
    })
}

function sweetalertautoclose(title, html='', timer=''){
    let timerInterval;
    Swal.fire({
        title: title,
        timer: (timer=='') ? 1000 : timer,
        timerProgressBar: true,
        onBeforeOpen: () => {
            Swal.showLoading();
        },
        onClose: () => {
            clearInterval(timerInterval);
        }
    }).then((result) => {})
}

// function datepicker(selector, extras=[], custom={}){
//     var options = {};   
//     //options['format'] = 'dd-mm-yyyy';
//     options['format'] = custom.dateformat || 'dd-mm-yyyy';
//     options['autoclose'] = true;
//     if($.inArray('currentdate', extras) != -1) options['startDate'] = new Date();
//     if($.inArray('enddate', extras) != -1) options['endDate'] = new Date();
//     if($.inArray('pastfivedate', extras) != -1){
//         var pastfivedate = new Date();
//         pastfivedate.setDate(pastfivedate.getDate() - 4)
//         options['startDate'] = pastfivedate;
//     }
//     if(custom.customstartdate) options['startDate'] = new Date(custom.customstartdate);

//     $(selector).datepicker(options).on('keypress paste', function(e){
//         e.preventDefault();
//         return false;
//     });
// }

function datepicker(selector, extras = [], custom = {}) {
    var options = {};

    options['format'] = custom.dateformat || 'dd-mm-yyyy';
    options['autoclose'] = true;
    options['container'] = 'body';

    if ($.inArray('currentdate', extras) != -1) {
        options['startDate'] = new Date();
    }

    if ($.inArray('enddate', extras) != -1) {
        options['endDate'] = new Date();
    }

    if ($.inArray('pastfivedate', extras) != -1) {
        var pastfivedate = new Date();
        pastfivedate.setDate(pastfivedate.getDate() - 4);
        options['startDate'] = pastfivedate;
    }

    if (custom.customstartdate) {
        options['startDate'] = new Date(custom.customstartdate);
    }

    $(selector).datepicker(options)
        .on('show', function () {

            var $input = $(this);
            var offset = $input.offset();

            var top = offset.top + $input.outerHeight();
            var left = offset.left;

            setTimeout(function () {
                $('.datepicker.datepicker-dropdown').css({
                    top: top + 'px',
                    left: left + 'px'
                });
            }, 0);
        })
        .on('keypress paste', function(e) {
            e.preventDefault();
            return false;
        });
}

function formsubmit(action, data){
    $('<form action="'+action+'" method="post">'+data+'</form>').appendTo('body').submit();
}

function ajax(url, data, method, extras=[]){
    var options = {};
    
    options['url']          =   url;
    options['type']         =   (extras['type']) ? extras['type'] : 'post';
    options['data']         =   data;
    options['dataType']     =   (extras['datatype']) ? extras['datatype'] : 'json';
    
    if(extras['contenttype'])   options['contentType']  =   false;
    if(extras['processdata'])   options['processData']  =   false;
    if(extras['asynchronous'])  options['async']        =   false;
    if(extras['beforesend'])    options['beforeSend']   =   extras['beforesend'];
    if(extras['complete'])      options['complete']     =   extras['complete'];
    
    if(extras['success']){
        options['success']      =   extras['success'];
    }else{
        options['success']      =   function(data){ 
                                        method(data);
                                    }
    }   
    
    $.ajax(options);
}

function formatdate(date, type){
    var date = new Date(date)
    if(type==1)             return ('0' + date.getDate()).slice(-2)+"-"+('0' + (date.getMonth()+1)).slice(-2)+ "-" +date.getFullYear();
    else if(type==2)        return date.getFullYear()+"/"+('0' + (date.getMonth()+1)).slice(-2)+ "/" +('0' + date.getDate()).slice(-2);
    else if(type==3)        return ('0' + date.getDate()).slice(-2)+"-"+('0' + (date.getMonth()+1)).slice(-2)+ "-" +date.getFullYear()+' '+('0' + date.getHours()).slice(-2)+':'+('0' + date.getMinutes()).slice(-2)+':'+('0' + date.getSeconds()).slice(-2);
}

function numberonly(selector){
    $(selector).keyup(function(){
        if (/\D/g.test(this.value))
        {
            this.value = this.value.replace(/\D/g, '');
        }
    })
}

function inputmask(selector, type=''){
    
    if(type==1) $(selector).inputmask("(999) 999-9999")
}

function editor(selector, validation='', height=300){
    tinymce.init({
        selector    :   selector,
        height      :   height,
        menubar     :   false,
        statusbar   :   false,
        plugins     :   'hr textcolor table code preview',
        toolbar1    :   'formatselect | bold italic underline strikethrough superscript subscript hr | forecolor backcolor | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent  | table | preview code',
        content_css :   [
                            '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                            '//www.tinymce.com/css/codepen.min.css'
                        ],
        setup       :   function(editor){
                            
                        }
    });
}

function rating(selector, field, values=0){
    $(selector).rating({
        "half":true,
        "click":function(e){
            $(document).find(field).val(e.stars);
        },
        "value": values
    });
}

function fileupload(data1=[], data2=[], multiple='', customfunction=''){

    var ajaxurl     = baseurl()+"ajax/index/ajaxfileupload";
    var loader      = baseurl()+"assets/images/ajax-loader.gif";
    
    var selector    = data1[0];
    var extension   = data1[2] ? data1[2] : ['jpg','jpeg','png'];
    
    $(document).on('change', selector, function(){
        var name        = $(this).val();
        var ext         = name.split('.').pop().toLowerCase();
        
        if($.inArray(ext, extension) !== -1){
            var form_data   = new FormData();
            form_data.append("file", $(selector)[0].files[0]);
            form_data.append("path", data1[1]);
            form_data.append("type", extension.join('|'));
            
            var datasrc = (data2[1]) ? $(document).find(data2[1]).attr('src') : '';
            if(multiple!=''){
                var mutiplesection = $(document).find(data2[1]).parent().find('div:first');
                var defaultimg = mutiplesection.find('img').attr('src');
            }
            
            ajax(ajaxurl, form_data, fileappend, {
                contenttype : 1, 
                processdata : 1,
                beforesend : function(){
                    if(multiple!=''){
                        mutiplesection.show();
                        mutiplesection.find('img').attr('src', loader);
                    }else if(datasrc!=''){
                        $(document).find(data2[1]).attr('src', loader);
                    }
                },
                complete : function(){
                    if(multiple!=''){
                        var mutiplesection = $(document).find(data2[1]).parent().find('div:first');
                        mutiplesection.hide();
                        mutiplesection.find('img').attr('src', defaultimg);
                    }
                }
            });
        }else{
            $(selector).val('');
            alert('Supported file format are '+extension.join(','));
        }
    })
    
    function fileappend(data){
        if(typeof data !== 'object'){
            // alert(data);
             alert($('<div>').html(data).text());
        }
        
        if((data.file_name && data2.length) || (data.file_name && customfunction!='')){
            var file        = data.file_name;
            
            if(customfunction!=''){
                customfunction(file);
            }else{
                if(data2[1] && data2[2]){
                    var ext = data.file_name.split('.').pop().toLowerCase();
                    
                    if(ext=='jpg' || ext=='jpeg' || ext=='png' || ext=='tif' || ext=='tiff' || ext=='webp'){
                        var filesrc = data2[2]+'/'+file;
                    }else if(ext=='pdf'){
                        var filesrc = data2[3];
                    }
                }
                
                if(multiple==''){
                    $(data2[0]).val(file);
                    
                    if(filesrc){
                        $(data2[1]).attr('src', filesrc);

                         var anchor = $(data2[1]).closest('a.pswp-link');

                        if (anchor.length) {
                            anchor.attr('href', filesrc);

                            const img = new Image();

                            img.onload = function () {
                                anchor.attr('data-pswp-width', this.naturalWidth);
                                anchor.attr('data-pswp-height', this.naturalHeight);
                            };

                            img.src = filesrc;
                        }
                                        }               
                }else{
                    if(filesrc){
                        $(data2[1]).append('<div class="multipleupload"><input type="hidden" value="'+file+'" name="'+data2[0]+'"><img src="'+filesrc+'" width="100"><i class="fa fa-times"></i></div>');
                    }
                }
            }
        }
        
        $(selector).val('');
        if (typeof installationdefaultimage !== 'undefined' && $.isFunction(installationdefaultimage)) installationdefaultimage();
    }
    
    $(document).on('click', '.multipleupload i', function(){
        $(this).parent().remove();
        if (typeof installationdefaultimage !== 'undefined' && $.isFunction(installationdefaultimage)) installationdefaultimage();
    })
}

function citysuburb(data1=[], data2=[], data3=[]){
    var cityurl             = baseurl()+"ajax/index/ajaxcity";
    var suburburl           = baseurl()+"ajax/index/ajaxsuburb";
    var cityactionurl       = baseurl()+"ajax/index/ajaxcityaction";
    var suburbactionurl     = baseurl()+"ajax/index/ajaxsuburbaction";
    
    var cityappend      = (data1[1]) ? data1[1].substr(1)+'append' : '';
    var suburbappend    = (data1[2]) ? data1[2].substr(1)+'append' : '';
    
    var citydata        = { provinceid : $(data1[0]).val() };
    
    ajax(cityurl, citydata, city)

    $(document).on('change', data1[0], function(){
        citydata.provinceid = $(this).val();
        ajax(cityurl, citydata, city)
    })

    function city(data){
        $('.'+cityappend).remove();
        $(data1[1]).append('<option value="" class="'+cityappend+'">Select your City</option>');
        
        if(suburbappend!=''){
            $('.'+suburbappend).remove();
            $(data1[2]).append('<option value="" class="'+suburbappend+'">Select your Suburb</option>');
        }
        
        if(data.status=='1'){
            var append = [];
            $(data.result).each(function(i, v){
                var selected = (data2[0] && data2[0]==v.id) ? 'selected="selected"' : '';
                append.push('<option value="'+v.id+'" '+selected+' class="'+cityappend+'">'+v.name+'</option>');
            })

            $(data1[1]).append(append);
            
            var suburbdata  = { provinceid : $(data1[0]).val(), cityid : $(data1[1]).val() };
            if(data1[2]) ajax(suburburl, suburbdata, suburb);
        }
    }

    if(data1[2]){
        $(document).on('change', data1[1], function(){
            var suburbdata  = { provinceid : $(data1[0]).val(), cityid : $(this).val() };
            ajax(suburburl, suburbdata, suburb);
        })

        function suburb(data){
            $('.'+suburbappend).remove();
            $(data1[2]).append('<option value="" class="'+suburbappend+'">Select your Suburb</option>');

            if(data.status=='1'){
                var append = [];
                $(data.result).each(function(i, v){
                    var selected = (data2[1] && data2[1]==v.id) ? 'selected="selected"' : '';
                    append.push('<option value="'+v.id+'" '+selected+' class="'+suburbappend+'">'+v.name+'</option>');
                })

                $(data1[2]).append(append);
            }
        }
    }
    
    if(data3.length > 0){
        $(data3[0]).click(function(){
            $(this).parent().find('input').val('');
            $(this).parent().find('.addcity_wrapper').removeClass('displaynone');
            $(this).hide().after('<a href="javascript:void(0);" class="addcityremove">Hide</a>');
        })
        
        $(document).on('click', data3[1], function(){
            var inputfieldwrapper = $(this).parent().parent();
            
            inputfieldwrapper.parent().find('.tagline').remove();
            
            if($(data1[0]).val()==''){
                inputfieldwrapper.after('<p class="tagline">Please select province.</p>');
                return false;
            }
            
            if(inputfieldwrapper.find('input').val()==''){
                inputfieldwrapper.after('<p class="tagline">Please fill the input field.</p>');
                return false;
            }
            
            if(validation==0){
                return false;
            }
            
            ajax(cityactionurl, { id :'', province : $(data1[0]).val(), city1 : inputfieldwrapper.find('input').val() }, cityaction)
        })
        
        $(document).on('click', '.addcityremove', function(){           
            $(this).remove();
            $(data3[0]).parent().find('.addcity_wrapper').addClass('displaynone');
            $(data3[0]).show();
        })
        
        function cityaction(data){
            if(data.status==1){
                var addcityid   = data.result.id;
                var addcityname = data.result.name;
                
                $(data1[1]).append('<option value="'+addcityid+'" class="'+cityappend+'">'+addcityname+'</option>');
                $(data1[1]).val(addcityid);
                
                $(data3[0]).show();
                $(data3[0]).parent().find('.addcity_wrapper').addClass('displaynone');
                $(data3[0]).parent().find('.addcityremove').remove();
            }else if(data.status==2){
                $(data3[0]).parent().append('<p class="tagline">City Already Exists.</p>');
            }
        }
        
        $(data3[2]).click(function(){
            $(this).parent().find('input').val('');
            $(this).parent().find('.addsuburb_wrapper').removeClass('displaynone');
            $(this).hide().after('<a href="javascript:void(0);" class="addsuburbremove">Hide</a>');
        })
        
        $(document).on('click', data3[3], function(){
            var inputfieldwrapper = $(this).parent().parent();
            
            inputfieldwrapper.parent().find('.tagline').remove();
            
            if($(data1[0]).val()==''){
                inputfieldwrapper.after('<p class="tagline">Please select province.</p>');
                return false;
            }
            
            if($(data1[1]).val()==''){
                inputfieldwrapper.after('<p class="tagline">Please select city.</p>');
                return false;
            }
            
            if(inputfieldwrapper.find('input').val()==''){
                inputfieldwrapper.after('<p class="tagline">Please fill the input field.</p>');
                return false;
            }
            
            ajax(suburbactionurl, { id :'', province : $(data1[0]).val(), city : $(data1[1]).val(), suburb : inputfieldwrapper.find('input').val(), status : '1' }, suburbaction)
        })
        
        $(document).on('click', '.addsuburbremove', function(){     
            $(this).remove();   
            $(data3[2]).parent().find('.addsuburb_wrapper').addClass('displaynone');
            $(data3[2]).show();
        })
        
        function suburbaction(data){
            if(data.status==1){
                var addsuburbid     = data.result.id;
                var addsuburbname   = data.result.name;
                
                $(data1[2]).append('<option value="'+addsuburbid+'" class="'+suburbappend+'">'+addsuburbname+'</option>');
                $(data1[2]).val(addsuburbid);
            
                $(data3[2]).show();
                $(data3[2]).parent().find('.addsuburb_wrapper').addClass('displaynone');
                $(data3[2]).parent().find('.addsuburbremove').remove();
            }else if(data.status==2){
                $(data3[2]).parent().append('<p class="tagline">Suburb Already Exists.</p>');
            }
        }
    }
}

// function subtypereportinglist(data1=[], data2=[], customfunction=''){
//     var subtypeurl              = baseurl()+"ajax/index/ajaxsubtype";
//     var reportlistingurl        = baseurl()+"ajax/index/ajaxreportlisting";
//     var reportstatementurl      = baseurl()+"ajax/index/ajaxreportstatement";
//     var reportfindingurl        = baseurl() + "ajax/index/ajaxreportfinding";
    
//     $('.subtypeappend').remove();
//     // $('.reportlistingappend').remove();
//     $('.reportstatementappend').remove();
//     $('.findingappend').remove();
    

//     var subtypedata             = { installationtypeid : $(data1[0]).val() };
    
//     ajax(subtypeurl, subtypedata, subtypefn)

//     $(document).on('change', data1[0], function(){      
//         $('.subtypeappend').remove();
//         $('.reportstatementappend').remove();
//         $('.findingappend').remove();

//         // $('.reportlistingappend').remove();
        
//         subtypedata.installationtypeid = $(this).val();
//         ajax(subtypeurl, subtypedata, subtypefn)
//     })

//     function subtypefn(data){

//         $('.subtypeappend').remove();

//         if(data.status=='1'){

//             var append = [];

//             $(data.result).each(function(i, v){

//                 var selected = (data2[0] && data2[0]==v.id) ? 'selected' : '';

//                 append.push(
//                     '<option value="'+v.id+'" '+selected+' class="subtypeappend">'+
//                     v.name+
//                     '</option>'
//                 );
//             });

//             $(data1[1]).html(append);

//             // Select saved subtype in edit
//             if(data2[0]){
//                 $(data1[1]).val(data2[0]);
//             }

//             // Load statements
//             $(data1[1]).trigger('change');
//         }

//         if(customfunction!='') customfunction();
//     }
    
//     if(data1[2]){
//         console.log('id:'+ $(data1[2]).attr('id'));

//             $(document).off('change', data1[1]).on('change', data1[1], function(){

//                 $('.reportstatementappend').remove();
//                 $('.findingappend').remove();

//                 var reportstatementdata = {
//                     installationtypeid : $(data1[0]).val(),
//                     subtypeid : $(this).val()
//                 };

//                 ajax(reportstatementurl, reportstatementdata, reportstatementfn);

//             });
//             $(document).off('change', data1[2]).on('change', data1[2], function(){

//                 $('.findingappend').remove();

//                 var reportfindingdata = {
//                     installationtypeid : $(data1[0]).val(),
//                     subtypeid : $(data1[1]).val(),
//                     statementid : $(this).val()
//                 };

//                 ajax(reportfindingurl, reportfindingdata, reportfindingfn);

//             });
//     }

//     if(data1[3]){

//        $(document).off('change', '#r_finding').on('change', '#r_finding', function () {

//             var option = $(this).find('option:selected');

//             $('#r_reference').val(option.data('reference') || '');
//             $('#r_link').val(option.data('link') || '');
//             $('#r_comments').val(option.data('comments') || '');
//             $('#r_point').val(option.data('score') || '');

//             // $('#r_psc_risk_band').val(option.data('riskband') || '');
//             // $('#r_ca_action_required').val(option.data('ca') || '');
//             // $('#r_cautionary_action_required').val(option.data('cautionary') || '');
//             // $('#r_disclosure_action_required').val(option.data('disclosure') || '');

//             reviewpoint();
//         });

//     }   

//     function reportlistingfn(data){
//         $('.reportlistingappend').remove();

//         if(data.status=='1'){
//             var append = [];
//             $(data.result).each(function(i, v){
//                 var selected = (data2[1] && data2[1]==v.id) ? 'selected="selected"' : '';
//                 append.push('<option value="'+v.id+'" '+selected+' class="reportlistingappend" data-reference="'+v.regulation+'" data-link="'+v.knowledge_link+'" data-comments="'+v.comments+'" data-compliment="'+v.compliment+'"  data-cautionary="'+v.cautionary+'" data-refixcomplete="'+v.refix_complete+'"  data-refixincomplete="'+v.refix_incomplete+'">'+v.statement+'</option>');
//             })

//             $(data1[2]).append(append);
//         }
        
//         if(customfunction!='') customfunction();
//     }

//     function reportstatementfn(data){

//         $('.reportstatementappend').remove();

//         if(data.status=='1'){

//             var append=[];

//             append.push('<option value="">Select Report Statement</option>');

//             $(data.result).each(function(i,v){

//                 var selected = (data2[1] && data2[1]==v.id) ? 'selected' : '';

//                 append.push(
//                     '<option value="'+v.id+'" '+selected+' class="reportstatementappend">'+
//                     v.statement+
//                     '</option>'
//                 );

//             });

//             $(data1[2]).html(append);

//             // Select saved statement
//             if(data2[1]){
//                 $(data1[2]).val(data2[1]);
//             }

//             // Load findings
//             $(data1[2]).trigger('change');
//         }

//         if(customfunction!='') customfunction();
//     }

//     function reportfindingfn(data){

//         $('.findingappend').remove();

//         if(data.status=='1'){

//             var append=[];

//             append.push('<option value="">Select Finding</option>');

//             $(data.result).each(function(i,v){

//                 var selected = (data2[2] && data2[2]==v.id) ? 'selected' : '';

//                 append.push(
//                     '<option value="'+v.id+'" '+selected+
//                     ' class="findingappend"'+
//                     ' data-reference="'+v.regulation+'"'+
//                     ' data-link="'+v.knowledge_link+'"'+
//                     ' data-comments="'+v.comments+'"'+
//                     ' data-score="'+v.psc_risk_score+'"'+
//                     ' data-riskband="'+v.psc_risk_band+'"'+
//                     ' data-ca="'+v.ca_action_required+'"'+
//                     ' data-cautionary="'+v.cautionary_action_required+'"'+
//                     ' data-disclosure="'+v.disclosure_action_required+'">'+
//                     v.findings+
//                     '</option>'
//                 );

//             });

//             $(data1[3]).html(append);

//             // Select saved finding
//             if(data2[2]){
//                 $(data1[3]).val(data2[2]);
//             }

//             // Fill Reference, Link, Comments, Score
//             $(data1[3]).trigger('change');
//         }

//         if(customfunction!='') customfunction();
//     }   
        
    
//     if(customfunction!='') customfunction();
// }
function subtypereportinglist(data1 = [], data2 = [], customfunction = '') {


    var subtypeurl         = baseurl() + "ajax/index/ajaxsubtype";
    var reportstatementurl = baseurl() + "ajax/index/ajaxreportstatement";
    var reportfindingurl   = baseurl() + "ajax/index/ajaxreportfinding";

    $('.subtypeappend').remove();
    $('.reportstatementappend').remove();
    $('.findingappend').remove();

    var subtypedata = {
        installationtypeid: $(data1[0]).val()
    };

    ajax(subtypeurl, subtypedata, subtypefn);

    /*Installation Type*/

    $(document).off('change', data1[0]).on('change', data1[0], function () {

            $('.subtypeappend').remove();
            $('.reportstatementappend').remove();
            $('.findingappend').remove();

            $(data1[1]).empty();
            $(data1[2]).empty();
            if (data1[3]) {
                $(data1[3]).empty();
            }

            subtypedata.installationtypeid = $(this).val();

            ajax(subtypeurl, subtypedata, subtypefn);

    });

    function subtypefn(data) {

        $('.subtypeappend').remove();

        if (data.status == '1') {

            var append = [];

            append.push('<option value="">Select Sub Type</option>');

            $(data.result).each(function (i, v) {

                var selected = (data2[0] && data2[0] == v.id) ? 'selected' : '';

                append.push('<option value="' + v.id + '" ' + selected + ' class="subtypeappend">' + v.name +'</option>');

            });

            $(data1[1]).html(append);

            if (data2[0]) {
                $(data1[1]).val(data2[0]);
            }

            $(data1[1]).trigger('change');
        }

        if (customfunction != '') {
            customfunction();
        }
    }

    /* Sub Type */

    $(document).off('change', data1[1]).on('change', data1[1], function () {

        $('.reportstatementappend').remove();
        $('.findingappend').remove();

        $(data1[2]).empty();

        if (data1[3]) {
            $(data1[3]).empty();
        }

        var reportstatementdata = {
            installationtypeid: $(data1[0]).val(),
            subtypeid: $(this).val()
        };

        ajax(reportstatementurl, reportstatementdata, reportstatementfn);

    });

    function reportstatementfn(data) {

        $('.reportstatementappend').remove();

        if (data.status == '1') {

            var append = [];

            append.push('<option value="">Select Report Statement</option>');

            $(data.result).each(function (i, v) {

                var selected = (data2[1] && data2[1] == v.id) ? 'selected' : '';

                append.push(
    '<option value="' + v.id + '" ' + selected +
    ' class="reportstatementappend"' +
    ' data-reference="' + (v.regulation || '') + '"' +
    ' data-comments="' + (v.comments || '') + '">' +
    v.statement +
    '</option>'
);

            });

            $(data1[2]).html(append);

            if (data2[1]) {
                $(data1[2]).val(data2[1]);
            }

            $(data1[2]).trigger('change');
        }

        if (customfunction != '') {
            customfunction();
        }
    }

    /*Statement */

    if (data1[3]) {

        $(document).off('change', data1[2]).on('change', data1[2], function () {

                $('.findingappend').remove();

                $(data1[3]).empty();

                var reportfindingdata = {
                    installationtypeid: $(data1[0]).val(),
                    subtypeid: $(data1[1]).val(),
                    statementid: $(this).val()
                };

                ajax(reportfindingurl, reportfindingdata, reportfindingfn);

        });

    }

    function reportfindingfn(data) {

        $('.findingappend').remove();

        if (data.status == '1') {

            var append = [];

            append.push('<option value="">Select Finding</option>');

            $(data.result).each(function (i, v) {

                var selected = (data2[2] && data2[2] == v.id) ? 'selected' : '';

                append.push(
                    '<option value="' + v.id + '" ' + selected +
                    ' class="findingappend"' +
                    ' data-reference="' + (v.regulation || '') + '"' +
                    ' data-link="' + (v.knowledge_link || '') + '"' +
                    ' data-comments="' + (v.comments || '') + '"' +
                    ' data-score="' + (v.psc_risk_score || '') + '"' +
                    ' data-riskband="' + (v.psc_risk_band || '') + '"' +
                    ' data-ca="' + (v.ca_action_required || '') + '"' +
                    ' data-cautionary="' + (v.cautionary_action_required || '') + '"' +
                    ' data-disclosure="' + (v.disclosure_action_required || '') + '">' +
                    v.findings +
                    '</option>'
                );

            });

            $(data1[3]).html(append);

            if (data2[2]) {
                $(data1[3]).val(data2[2]);
            }

            $(data1[3]).trigger('change');
        }

        if (customfunction != '') {
            customfunction();
        }
    }

    /*Finding */

    if (data1[3]) {

        $(document).off('change', data1[3]).on('change', data1[3], function () {

                var option = $(this).find('option:selected');

                $('#r_reference').val(option.data('reference') || '');
                $('#r_link').val(option.data('link') || '');
                $('#r_comments').val(option.data('comments') || '');
                $('#r_point').val(option.data('score') || '');

                reviewpoint();

                if (customfunction != '') {
                    customfunction();
                }

        });

    }

}



function localstorage(type, name, value){
    if(type=='set'){
        localStorage.setItem(name, value);
    }else if(type=='get'){
        return localStorage.getItem(name);
    }else if(type=='remove'){
        localStorage.removeItem(name);
    }
}

function userautocomplete(data1=[], data2=[], customfunction='', customappend='',mode=''){
    var userurl         = baseurl()+"ajax/index/ajaxuserautocomplete";
    var appendclass     = (data1[0]) ? data1[0].substring(1) : '';
    
    var postdata = {};
    if(data2[2]) postdata       = data2[2];
    postdata['search_keyword']  = data2[0];
    postdata['type']            = data2[1];
    
    if(customappend==''){
        ajax(userurl, postdata, user_search_result);
        
        function user_search_result(data)
        {
            var result = [];
            if (mode == 'select') {
                result.push('<option data-openaudit="" data-mtd=""  data-allowedaudit="" data-id="" data-name="" data-count="" data-electronic="" value="" class="" >Select Auditor</option>');
            } 
            $(data).each(function(i, v){
                var id              = (v.id) ? 'data-id="'+v.id+'"' : '';
                var name            = (v.name) ? 'data-name="'+v.name+'"' : '';
                var count           = (v.count) ? 'data-count="'+v.count+'"' : '';
                var electronic      = (v.coc_electronic) ? 'data-electronic="'+v.coc_electronic+'"' : '';
                
                var openaudit       = (v.openaudit) ? 'data-openaudit="'+v.openaudit+'"' : '';
                var mtd             = (v.mtd) ? 'data-mtd="'+v.mtd+'"' : '';
                var allowedaudit    = (v.allowedaudit) ? 'data-allowedaudit="'+v.allowedaudit+'"' : '';
                var color                  = v.color; 
                if( color=='0' ) var color = ''; 
                if( color=='3' ) var color = 'style="background-color:#f7efc1;"';
                if( color=='4' ) var color = 'style="background-color:#c1dff7;"'; 
                if( color=='5' ) var color = 'style="background-color:#caf7c1;"';
                if( color=='1' ) var color = 'style="background-color:#f7d1c1;"';     

                if (mode == 'select') 
                    result.push('<option ' + openaudit + ' ' + mtd + ' ' + allowedaudit + ' ' + id + ' ' + name + ' ' + count + ' ' + electronic + ' value="'+v.id+'" class="autocompletelist' + appendclass +'" ' +  color  + ' >' + v.name + '</option>');
                else
                    result.push('<li ' + openaudit + ' ' + mtd + ' ' + allowedaudit + ' ' + id + ' ' + name + ' ' + count + ' ' + electronic + ' class="autocompletelist' + appendclass +'" ' +  color  + ' >' + v.name + '</li>');
            })
            
            if (mode == 'select') {
                var append = result.join('');
                $(data1[2]).empty().removeClass('displaynone').append(append);
            }else{
                var append = '<ul class="autocomplete_list">' + result.join('') + '</ul>';
                $(data1[2]).html('').removeClass('displaynone').html(append);
            }
        }
        
        $(document).on('click', '.autocompletelist'+appendclass, function(){
            var id              = $(this).attr('data-id');
            var name            = $(this).attr('data-name');
            var count           = $(this).attr('data-count');
            var electronic      = $(this).attr('data-electronic');
            
            var openaudit       = $(this).attr('data-openaudit');
            var mtd             = $(this).attr('data-mtd');
            var allowedaudit    = $(this).attr('data-allowedaudit');
            
            $(data1[0]).val(name);
            $(data1[1]).val(id);
            $(data1[2]).html('');
            
            if(customfunction!='' && !$(this).attr('data-allowedaudit')) customfunction(name, id, count, electronic);
            else if(customfunction!='' && $(this).attr('data-allowedaudit')) customfunction($(data1[0]), openaudit, mtd, allowedaudit);
        })
    }else{
        var result = [];
        
        ajax(userurl, postdata, '', {
            asynchronous : 1,
            success : function(data){
                result.push(data);
            }
        });
        
        return result;
    }
}

function chat(data1=[], data2=[], data3=[], relationship='',imageLibrary = {}){
    chatcontent({'cocid' : data2[0], 'checkfrom' : data2[1] }, 'initial');
    chatviewed();
    
    var seperatechat = null;
    
    $('#seperatechat').click(function(){
        if($(this).attr('data-url')!=''){
            seperatechat = window.open($(this).attr('data-url'), "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=500,width=400,height=400");
        }
    })
    
    if(relationship=='childparent' || relationship=='parentchild'){
        chatcontent({'cocid' : data2[0], 'id' : data2[3] });
        return false;
    }
    
    var audioselector = document.getElementById('beeepaudio');
    chatcontent({'cocid' : data2[0], 'fromto' : data2[1] });
    startunread();
    
    $(data1[0]).keyup(function(event){
        var keycode = (event.keyCode ? event.keyCode : event.which);
        
        if(keycode == '13' && event.shiftKey){
            $(this).val($(this).val());
        }else if(keycode == '13'){  
            if($.trim($(this).val())=='') $(this).val($(this).val().replace(/\r?\n/gi, ''));
            
            if($.trim($(this).val())!=''){
                var data =  {
                    'cocid'         : data2[0], 
                    'fromid'        : data2[1],
                    'toid'          : data2[2],
                    'message'       : $(this).val(),
                    'state1'        : '0',
                    'type'          : '1'
                }
                
                if($(document).find('.quote').length && $(document).find('.quote').val()!='') data['quote'] = $('.quote').val();
                if($(document).find('.quoteattachment').length && $(document).find('.quoteattachment').val()!='') data['quoteattachment'] = $('.quoteattachment').val();
                
                var chatid = chataction(data);
                chatcontent({'cocid' : data2[0], 'checkfrom' : data2[1] }, 'checkfrom');
                $(data1[0]).val('');
                $(document).find('.chatquote').remove();
                
                if(relationship=='child') window.opener.postMessage('id-'+chatid, "*");
                if(seperatechat!=null) seperatechat.postMessage('id-'+chatid, "*");
            }
        }       
        
    });
    
    function chatcontent(param, state=''){
        ajax(
            baseurl()+'ajax/index/ajaxchat', 
            param, 
            '', 
            { 
                success : function(data){ 
                    if(data.status=='1'){
                        var chatdata    = [];
                        var result      = data.result;
                        var sound       = '0';
                        
                        $(result).each(function(i,v){
                            if(state=='initial'){
                                chataction({'id' : v.id, 'state1' : '1'});
                            }else{
                                sound = '1';
                                
                                // Start Options
                                var options =   '<div class="chatbar_options">\
                                                    <i class="fa fa-chevron-down"></i>\
                                                    <div class="displaynone">';
                                if(data2[1]==v.from_id){
                                    options +=          '<p><a href="javascript:void(0);" class="chatbar_delete" data-id="'+v.id+'">Delete</a></p>';
                                }
                                options     +=          '<p><a href="javascript:void(0);" class="chatbar_quote" data-id="'+v.id+'">Quote</a></p>\
                                                    </div>\
                                                </div>';
                                
                                var quote = '';
                                
                                if(v.quote!=''){
                                    var quote = '<div class="chatbar_quotes">"'+v.quote+'"</div>';
                                }
                                
                                if(v.quoteattachment!=''){
                                    var ext = v.quoteattachment.split('.').pop().toLowerCase();
                                    if(ext=='jpg' || ext=='jpeg' || ext=='png' || ext=='tif' || ext=='tiff'){
                                        var filesrc = data3[0]+'/'+v.quoteattachment;
                                    }else if(ext=='pdf'){
                                        var filesrc = data3[1];
                                    }
                                    var quote = '<div class="chatbar_quotes"><img src="'+filesrc+'" width="100"></div>';
                                }
                                // End Options
                                
                                var viewed = (state=='checkfrom') ? '1' : v.viewed;
                                var chatappend = '<div class="chatbar_section" data-id="'+v.id+'" data-viewed="'+viewed+'"><div class="chatbar_wrapper '+((v.from_id!=data2[1]) ? 'chatbar_wrapper_right' : '')+' '+((v.created_by=='2') ? 'systemchat':'')+'"><p class="chatbar_user">'+v.name+'  '+formatdate(v.created_at, 3)+'</p>';                            
                                if(v.type=='2'){
                                    var ext = v.attachment.split('.').pop().toLowerCase();
                                    if(ext=='jpg' || ext=='jpeg' || ext=='png' || ext=='tif' || ext=='tiff'){
                                        var filesrc = data3[0]+'/'+v.attachment;
                                    }else if(ext=='pdf'){
                                        var filesrc = data3[1];
                                    }
                                    // chatappend += '<div class="pswp-gallery"><div class="chatfile">'+options+'<a clss="pswp-link" href="'+data3[0]+'/'+v.attachment+'" target="_blank"><img src="'+filesrc+'" data-img="'+v.attachment+'" width="100" class="chatattachmentimage"></a><a href="'+data3[2]+'/'+data2[0]+'/'+v.attachment+'" class="chatattachmentdownload"><i class="fa fa-download"></i></a></div></div>';

                                    chatappend += '<div class="pswp-gallery"><div class="chatfile">'+options+'<a clss="pswp-link" href="'+data3[0]+'/'+v.attachment+'" target="_blank"><img src="'+filesrc+'" width="100" class="chatattachmentimage"></a><a href="'+data3[2]+'/'+data2[0]+'/'+v.attachment+'" class="chatattachmentdownload"><i class="fa fa-download"></i></a></div></div>';
                                }else{                                  
                                    chatappend += '<div class="chatbar">'+quote+'<p class="chatbar_message">'+v.message+'</p>'+options+'<div class="clear"></div></div>';
                                }   
                                
                                if(v.from_id!=data2[1]) chatappend += '<div class="clear"></div>';
                                    
                                chatappend += '</div></div>';
                                
                                chatdata.push(chatappend)
                                
                                if(state=='checkfrom') chataction({'id' : v.id, 'state1' : '1'});
                                else if(state=='checkto') chataction({'id' : v.id, 'state2' : '1'});
                            }
                        })
                        
                        if(state!='initial'){
                            
                            if(state=='checkto' && chatdata.length > 0){
                                var newline =   '<span class="chatline">\
                                                    <h2><span>New Message</span></h2>\
                                                </span>';
                                $(data1[1]).append(newline);
                            }
                            
                            $(data1[1]).append(chatdata.join(''));                      
                            if(sound=='1' && state=='checkto') audioselector.play();
                            scrolltobottom(data1[1].substring(1));
                        }


                    }
                },
                asynchronous : 1
            }
        );
    }
    
    function chataction(param){
        var result = '';
        ajax(baseurl()+'ajax/index/ajaxchataction', param, '', { success : function(data){ if(data.status=='1'){ result = data.result.id; } }, asynchronous : 1 });
        return result;
    }
    
    // File Upload
    
    $('#chatattachment').click(function(){
        $('#chatattachmentfile').click();       
    })
    
    fileupload(["#chatattachmentfile", "./assets/uploads/chat/"+data2[0]+"/", ['jpg','gif','jpeg','png','pdf','tiff']], [], '', chatattachmentaction);
        
    // function chatattachmentaction(file){
    //     var data =  {
    //         'cocid'         : data2[0], 
    //         'fromid'        : data2[1],
    //         'toid'          : data2[2],
    //         'attachment'    : file,
    //         'state1'        : '0',
    //         'type'          : '2'
    //     }
        
    //     var chatid = chataction(data);
    //     chatcontent({'cocid' : data2[0], 'checkfrom' : data2[1] }, 'checkfrom');
    //     $('#chatattachmentfile').val('');
        
    //     if(relationship=='child') window.opener.postMessage('id-'+chatid, "*");
    //     if(seperatechat!=null) seperatechat.postMessage('id-'+chatid, "*");
    // }
    
    // Timer
        
    function chatattachmentaction(file) {
        var extension = file.split('.').pop().toLowerCase();

        var imageExtensions = [
            'jpg', 'jpeg', 'png', 'webp', 'gif', 'tif', 'tiff'
        ];

        if (imageExtensions.indexOf(extension) !== -1) {

            // These must match the reference used by the Audit
            // Statement Image Library.
            var libraryData = {
                cocid: data2[0],
                reference_type: imageLibraryReferenceType,
                reference_id: imageLibraryReferenceId,
                file_name: file
            };

            ajax(
                baseurl() + 'ajax/index/saveChatImageToLibrary',
                libraryData,
                '',
                {
                    success: function (response) {
                        if (typeof response === 'string') {
                            response = JSON.parse(response);
                        }

                        if (response.status == true) {
                            // Image is now registered in the Image Library.
                            // Preserve the existing chat attachment behavior.
                            saveChatAttachment(file);
                        } else {
                            alert(
                                response.message ||
                                'Unable to add image to the Image Library.'
                            );
                        }
                    },
                    asynchronous: 1
                }
            );

        } else {
            // PDFs and other non-image attachments retain the old flow.
            saveChatAttachment(file);
        }
    }

    function saveChatAttachment(file) {
        var data = {
            cocid: data2[0],
            fromid: data2[1],
            toid: data2[2],
            attachment: file,
            state1: '0',
            type: '2'
        };

        var chatid = chataction(data);

        chatcontent(
            { cocid: data2[0], checkfrom: data2[1] },
            'checkfrom'
        );

        $('#chatattachmentfile').val('');

        if (relationship == 'child') {
            window.opener.postMessage('id-' + chatid, '*');
        }

        if (seperatechat != null) {
            seperatechat.postMessage('id-' + chatid, '*');
        }
    }

    function chatunread(){
        chatcontent({'cocid' : data2[0], 'checkto' : data2[1] }, 'checkto');
        $(document).find(".chatline").delay(5000).fadeOut(300);
        chatviewed();
    }
    
    var unreadinterval;
    
    function startunread(){
        unreadinterval = setInterval(chatunread, 5000);
    }
    
    function stopunread(){
        clearInterval(unreadinterval);
    }
    
    $(document).on('click', '.chatbar_options i', function(){
        $(this).parent().find('div').toggleClass('displaynone');        
    })
    
    $(document).on('click', '.chatbar_delete', function(){
        var _this = $(this);
        ajax(baseurl()+'ajax/index/ajaxdelete', {id : _this.attr('data-id')}, '', { success : function(data){ if(data.status=='1'){ _this.parents('.chatbar_section').remove(); } }, asynchronous : 1 });   
    })
    
    $(document).on('click', '.chatbar_quote', function(){
        $(document).find('.chatquote').remove();
        $(document).find('.chatbar_options div').addClass('displaynone');
        
        var _this = $(this);
        
        if(_this.parents('.chatbar_section').find('.chatbar_message').length){
            var quotetext   = '"'+_this.parents('.chatbar_section').find('.chatbar_message').text()+'"';
            var quoteval    = _this.parents('.chatbar_section').find('.chatbar_message').text();
            var quotename   = 'quote';
        }else{
            var quotetext   = _this.parents('.chatbar_section').find('.chatattachmentimage').parent().html();
            var quoteval    = _this.parents('.chatbar_section').find('.chatattachmentimage').attr('data-img');
            var quotename   = 'quoteattachment';
        }
        
        var data = '<div class="chatquote">'+quotetext+'<input type="text" class="displaynone '+quotename+'" value="'+quoteval+'"><i class="fa fa-times"></i></div>';
        $('.chatfooter').prepend(data);
    })
    
    $(document).on('click', '.chatquote i', function(){
        $(this).parent().remove();
    })
    
    $(document).on('mouseenter', '.chatbar_section', function() {
        var __this = $(this);
        if(__this.attr('data-viewed')=='0'){
            ajax(
                baseurl()+'ajax/index/ajaxchataction', 
                {id : __this.attr('data-id'), viewed : '1'}, 
                '', 
                { 
                    success : function(data){ 
                        if(data.status=='1'){ 
                            chatviewed();
                            __this.attr('data-viewed', '1');
                        } 
                    }, 
                    asynchronous : 1 
                }
            );  
        }
    });
    
    function chatviewed(){
        ajax(
            baseurl()+'ajax/index/ajaxchatviewed', 
            {
                'cocid'     : data2[0], 
                'viewed'    : data2[1]
            }, 
            '', 
            { 
                success : function(data){ 
                    if(data.status=='1'){ 
                        $(document).find('#chatviewed').text('('+data.result+')');
                    }else{
                        $(document).find('#chatviewed').text('');
                    } 
                }, 
                asynchronous : 1
            }
        );
    }

    // initLightbox();

}

function scrolltobottom(id){
    var div = document.getElementById(id);
    $('#' + id).animate({
        scrollTop: div.scrollHeight - div.clientHeight
    }, 500);
}

function knobchart(){
    $('[data-plugin="knob"]').knob();
}

function piechart(selector, options){
    var myChart = echarts.init(document.getElementById(selector));
    
    option = {
        tooltip : {
            trigger: 'item',
            formatter: "{a} <br/>{b} : {c} ({d}%)"
        },
        legend: {
            orient  : 'vertical',
            x       : 'left',
            data    : options['xaxis']
        },
        calculable : true,
        series : [
            {
                name        :   options['name'],
                type        :   'pie',
                radius      :   '55%',
                center      :   ['50%', '60%'],
                data        :   options['yaxis'],
                itemStyle   :   {
                                    normal : {
                                        label : {
                                            formatter : function (params) {    
                                                return params.name+'\n'+(params.percent - 0).toFixed(0) + '%'
                                            }
                                        }
                                    }
                                }
            }
        ],
        color: options['colors']
    };
    
    myChart.setOption(option, true), $(function() {
        function resize() {
            setTimeout(function() {
                myChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".icon-menu").on("click", resize)
    });
}

function barchart(selector, options){
    var myChart = echarts.init(document.getElementById(selector));
    
    var series = [];
    $(options['series']).each(function(i, v){
        series.push({
            name        :   v.name,
            type        :   'bar',
            barMaxWidth :   60,
            itemStyle   :   {
                                normal: {
                                    color: function(params) {
                                        return (v.colors) ? v.colors[params.dataIndex] : v.color
                                    },
                                    label : {
                                        show: true, 
                                        position: 'top'
                                    }
                                }
                            },
            data        :   v.yaxis
        })
    })
    
    option = {
        tooltip : {
            trigger: 'item'
        },
        calculable : true,
        grid: {
            borderWidth: 0
        },
        xAxis : [
            {
                type : 'category',
                data :  options['xaxis'],
                splitLine: { show: false },
                axisLine: {show: false},    
                axisTick : {show: false},       
                axisLabel:{interval:0}          
            }
        ],
        yAxis : [
            {
                type : 'value',
                axisLine: {show: false}
            }
        ],
        series : series
    };
                    

    myChart.setOption(option, true), $(function() {
        function resize() {
            setTimeout(function() {
                myChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".icon-menu").on("click", resize)
    });
}

function barchart2(selector, options){
    var myChart = echarts.init(document.getElementById(selector));
    
    var series = [];
    $(options['series']).each(function(i, v){
        series.push({
            name        :   v.name,
            type        :   'bar',
            barMaxWidth :   60,
            itemStyle   :   {
                                normal: {
                                    color: function(params) {
                                        return (v.colors) ? v.colors[params.dataIndex] : v.color
                                    },
                                    label : {
                                        show: true, 
                                        position: 'top'
                                    }
                                }
                            },
            data        :   v.yaxis
        })
    })
    
    option = {
        tooltip : {
            trigger: 'item'
        },
        calculable : true,
        grid: {
            borderWidth: 0,
            height :200,
            width:170
        },
        xAxis : [
            {
                type : 'category',
                data :  options['xaxis'],
                splitLine: { show: false },
                axisLine: {show: false},    
                axisTick : {show: false},       
                axisLabel:{interval:0,rotate:-70}           
            }
        ],
        yAxis : [
            {
                show: false
            }
        ],
        series : series
    };
                    

    myChart.setOption(option, true), $(function() {
        function resize() {
            setTimeout(function() {
                myChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".icon-menu").on("click", resize)
    });
}

function barchart3(selector,width,options){
    // console.log('entered');
    // console.log(width);
    var myChart = echarts.init(document.getElementById(selector));
    
    var series = [];

    let barMaxWidth = width;
    // console.log(barMaxWidth);


    
    $(options['series']).each(function(i, v){
        series.push({
            name        : v.name,
            type        : 'bar',
            stack       : 'total',
            // barWidth    : 30,   
            barMaxWidth : 35,
            itemStyle   : {
                normal: {
                    color: v.color,
                    label : {
                        show: false,
                        // position: 'inside' 
                    }
                }
            },
            data : v.yaxis
        })
    })


    option = {
        tooltip : {
            trigger: 'item'
        },

        grid: {
            left: '3%',
            right: '3%',
            // top: '10%',
            //bottom: '10%',
            containLabel: true,
            borderWidth: 0
        },

        xAxis : [
            {
                type : 'value',

                axisLine: {
                    show: false   // removes bottom border
                },

                axisTick: {
                    show: false
                },

                splitLine: {      // keep vertical grid lines
                    show: true,
                    lineStyle: {
                        color: '#ddd',
                        width: 1
                    }
                }
            }
        ],

        yAxis : [
            {
                type : 'category',
                data : options['xaxis'],
                axisLine: { show: false },
                axisTick : { show: false },
                splitLine: { show: false }   // prevents side border
            }
        ],

        series : series
    };
        
    

    myChart.setOption(option, true);

    $(window).on("resize", function(){
        myChart.resize();
    });
}

function linechart(selector, options){
    var linechart = echarts.init(document.getElementById(selector));
    
    var series = [];
    $(options['series']).each(function(i, v){
        var seriesoption = {
            name        :   v.name,
            type        :   'line',
            smooth      :   true,
            data        :   v.yaxis,
            symbolSize  :   v.symbol
        };
        
        if(i!=0) seriesoption['itemStyle'] = {normal: {areaStyle: {color: v.color, type: 'default'}}};
        
        series.push(seriesoption)
    })
    
    option = {     
        tooltip : {
            trigger: 'item'
        },
        color: options['colors'],
        calculable : true,
        grid: {
            borderWidth: 0
        },  
        xAxis : [
            {
                type : 'category',
                boundaryGap : false,
                splitLine: { show: false },
                axisLine: {show: false},    
                axisTick : {show: false},       
                axisLabel:{interval:0},
                data : options['xaxis']
            }
        ],
        yAxis : [
            {
                type : 'value',
                axisLine: {show: false}
            }
        ],
        series : series 
    };

    if (option && typeof option === "object") {
        linechart.setOption(option, true), $(function() {
            function resize() {
                setTimeout(function() {
                    linechart.resize()
                }, 100)
            }
            
            $(window).on("resize", resize), $(".icon-menu").on("click", resize)
        });
    }

}

function gaugechart(selector, options){
    var gaugeChart = echarts.init(document.getElementById(selector));

    option = {
        tooltip : {
            formatter: "{a} <br/>{b} : {c}%"
        },
        series : [
            {
                name        : options.name,
                type        :'gauge',
                detail      : {formatter:'{value}'},
                data        : options.data,
                axisLine    : {            
                                lineStyle: {       
                                    color: options.colors 
                                    
                                }
                              }
                
            }
        ]
    };
           
    gaugeChart.setOption(option, true), $(function() {
        function resize() {
            setTimeout(function(){
                gaugeChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".icon-menu").on("click", resize)
    });
}


function meterchart(selector, value){
    
    var options = {
        type: "gauge",
        'scale-r': {
            aperture:200,
            values: "0:100:25",
            center: {
                size:5,
                'background-color': "#009efb #f62d51",
                'border-color': "none"
            },
            ring: {
                size:10,
                rules: [
                    {
                        rule: "%v >= 0 && %v <= 25",
                        'background-color': "red"
                    },
                    {
                        rule: "%v >= 25 && %v <= 50",
                        'background-color': "orange"
                    },
                    {
                        rule: "%v >= 50 && %v <= 75",
                        'background-color': "black"
                    },
                    {
                        rule: "%v >= 75 && %v <= 100",
                        'background-color': "green"
                    }
                ]
            },
            guide: { 
                'background-color': "#009efb #f62d51",
                alpha:0.2
            }
        },
        plot: {
            csize: "5%",
            size: "100%",
            'background-color': "#000000"
        },
        series: [
            { values: [value]}
        ]
    };
    
    zingchart.render({
        id      : selector,
        data    : options
    });
}


function removelastchr(number){
    return parseFloat(number).toFixed(3).slice(0,-1);
}

function currencyconvertor(currency){
    var amount  = (Math.floor(currency*100)/100).toFixed(2);
    var lastchr = amount[amount.length-1];
    
    if(lastchr < 5){
        amount = amount.substring(0, amount.length - 1)+'0';
    }else{
        amount = amount.substring(0, amount.length - 1)+'5';
    }
    
    return amount;
}

/* 27/05/2023 */
function fileupload1(data1=[], data2=[],data3=[]){
    filetype(data1, data2, data3);

    var filecount   = (data2[2] && data2[2][0] && data2[2][0]!='') ? data2[2][0].split(",").length : 0; 
    
    var loader      = baseurl()+"assets/images/ajax-loader.gif";
    var ajaxurl     = baseurl()+"ajax/index/ajaxfileupload1";
    var pdfimg      = baseurl()+"assets/images/pdf.png";

    // var path     = baseurl()+'assets/uploads/cpdqueue';
    var path        = baseurl()+data1[3];   
    var multiple    = (data1[2]) ? data1[2] : '';
    
    var selector    = '.'+data2[1]+'_file';
    var extension   = (data1[1] && data1[1]!='') ? data1[1] : ['jpg','jpeg','png','gif','tiff','tif'];
    
    $(document).find(selector).change(function(){
        var formdata    = new FormData();
        var filetotal = $(selector)[0].files.length + filecount;        
        if (filetotal <= 5 ) {
            filecount = filetotal;
            for(var i=0; i<$(selector)[0].files.length; i++){
                var file        = $(selector)[0].files[i];
                var name        = file.name;
                var ext         = name.split('.').pop().toLowerCase();
                
                if($.inArray(ext, extension) !== -1){
                    formdata.append("file[]", file);

                    if(multiple!=''){
                        var mutiplesection = $(document).find(selector).parent().find('div:first');
                        var defaultimg = mutiplesection.find('img').attr('src');
                    }               
                }else{
                    $(document).find(selector).val('');
                    alert('Supported file format are '+extension.join(','));
                    return false;
                }               
            }
        }else{
            $(document).find(selector).val('');
            alert('Maximum allowed 5 image/document');
            return false;
        }
        
        formdata.append("path", data1[3]);
        formdata.append("type", extension.join('|'));
        // ajax(ajaxurl, formdata, fileappend, { contenttype : 1, processdata : 1, method : fileappend});

        ajax(ajaxurl, formdata, fileappend, {
            contenttype : 1,
            processdata : 1,
            beforesend : function(){                
                if(multiple!=''){
                    mutiplesection.show();
                    mutiplesection.find('img').attr('src', loader);
                }else if(datasrc!=''){
                    $(document).find(data2[1]).attr('src', loader);
                }               
            },
            complete : function(){
                if(multiple!=''){
                    var mutiplesection = $(document).find(selector).parent().find('div:first');
                    mutiplesection.hide();
                    mutiplesection.find('img').attr('src', defaultimg);
                }
            },
            method : fileappend
        });
    })

    $(document).on('click', '.multipleupload i', function(){
        if($(this).parent().parent().find('.multipleupload').length=='1') $(this).parent().parent().parent().find('.imagecontent').show();
        $(this).parent().remove();
        filecount = filecount - 1;
        if (!$(this).parent().parent().find('.multipleupload').length && $('#attachment').length) $('#attachment').val('');
    })
    
    function fileappend(data){      
        if(data.success){           
            var files       = data.success.split(',');
            var type        = data1[0];
            var multiple    = (data1[2]) ? data1[2] : '';
            var name        = data2[1];
            
            $(files).each(function(index, file){
                var src = path+'/'+file;
                []
                if(multiple==''){
                    var input       = '.'+name+'_input';
                    var source      = '.'+name+'_source';
                    
                    if($(document).find(input).length){
                        $(document).find(input).val(file);
                    }
                    
                    if($(document).find(source).length && src){
                        $(document).find(source).attr('src', src);
                        
                        if(type=='image'){
                            $(document).find(source).parent().attr('href', src);
                        }else if(type=='video' || type=='audio'){
                            $(document).find(source).parent()[0].load();
                        }
                    }
                }else{
                    multiplefileappend(name, file, src);
                }
            })
        }
        
        $(document).find(selector).val('');
    }
}
/* 27/05/2023 */
function filetype(data1, data2, data3){
    var type        = data1[0];
    var multiple    = (data1[2]) ? data1[2] : '';
    var selector    = data2[0];
    var name        = data2[1];
    // console.log(type);
    // console.log(name);
    var input       = data2[2][0];
    var source      = data2[2][1];
    
    var attributes = 'target="_blank"';
    if(data3[0]=="popup")
            // attributes=' data-lightbox="img" ';
        // attributes = ' class="pswp-link" data-pswp-width="1200" data-pswp-height="800" ';
        attributes=''

    if(type=='image'){
        var data =  '\
                        <div class="imagecontent">\
                                <a href="'+source+'" '+attributes+'>\
                                    <img src="'+source+'" class="'+name+'_source" width="100">\
                                </a>\
                        </div>\
                    ';
    }else if(type=='video'){
        var data =  '\
                        <div class="videocontent">\
                            <video width="320" height="240" controls>\
                                <source src="'+source+'" type="video/mp4" class="'+name+'_source">\
                            </video>\
                        </div>\
                    ';
    }else if(type=='audio'){
        var data =  '\
                        <div class="audiocontent">\
                            <audio controls>\
                                <source src="'+source+'" type="audio/mpeg" class="'+name+'_source">\
                            </audio>\
                        </div>\
                    ';
    }
    
    if(multiple==''){
        var fields = '<input type="file" class="'+name+'_file"><input type="hidden" name="'+name+'" class="'+name+'_input" value="'+input+'">';
    }else{
        var fields = '<div class="pswp-gallery"><div class="'+name+'multiple"></div></div><div class="clear"></div><input type="file" class="'+name+'_file" multiple>';
    }
   
    // $(selector).html(data+fields);  
    $(selector).empty();
    $(selector).append(data);
    $(selector).append(fields);

    if(multiple!=''){
        var multipledata    = (data2[2] && data2[2][0] && data2[2][0]!='') ? data2[2][0].split(',') : '';
        var multipleurl     = (data2[2] && data2[2][1] && data2[2][1]!='') ? data2[2][1] : '';      
        if(multipledata!=''){
            $(multipledata).each(function(i, v){                
                multiplefileappend(name, v, multipleurl+'/'+v,data3[0])/* 01/06/2023 */
            })
        }
    }
    // initLightbox();
    // if(data3[0]=="popup")
    //         {var lb = lightbox();}
}
/* 01/06/2023 */
function multiplefileappend(name, value, src, extras){
    // console.log('inside multiple upload func',extras);
    var orgsrc = src;
    var fext = src.split('.').pop().toLowerCase();      
    if(fext=='pdf'){
        var src = baseurl()+"assets/images/pdf.png";
    }

    var imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    var isImage = imageTypes.includes(fext);
    
    var attributes = 'target="_blank"';
        if(extras=="popup" && isImage)
            // attributes=' data-lightbox="img" ';
                attributes = ' class="pswp-link"';
    
    var data =  '<div class="multipleupload " >\
                    <input type="hidden" value="'+value+'" name="'+name+'[]">\
                    <a href="'+orgsrc+'" '+attributes+'><img src="'+src+'" width="100"></a>\
                    <i class="fas fa-times"></i>\
                </div>';
                
    $(document).find('.'+name+'multiple').append(data);
    // $(document).find('.'+name+'multiple').parent().find('.imagecontent').hide();
    $(document).find('.'+name+'multiple').closest('.imageappend').find('.imagecontent').hide();

    if($('#attachment').length) $('#attachment').val('1');
    
    if(extras=="popup")
    //         {var lb = lightbox();}
    			initLightbox();

}
// Plumber chat
function chat_plumber(data1 = [], data2 = [], data3 = [], relationship = '') 
{
    chatcontent({ 'cocid': data2[0], 'checkfrom': data2[1] }, 'initial');
    chatviewed();

    var seperatechat = null;

    $('#seperatechat').click(function() {
        if ($(this).attr('data-url') != '') {
            seperatechat = window.open($(this).attr('data-url'), "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=500,width=400,height=400");
        }
    })

    if (relationship == 'childparent' || relationship == 'parentchild') {
        chatcontent({ 'cocid': data2[0], 'id': data2[3] });
        return false;
    }

    var audioselector = document.getElementById('beeepaudio');
    chatcontent({ 'cocid': data2[0], 'fromto': data2[1] });
    startunread();





    $(data1[0]).keyup(function(event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);

        if (keycode == '13' && event.shiftKey) {
            $(this).val($(this).val());
        } 
        else if (keycode == '13')
         {//alert("fdsf")
            if ($.trim($(this).val()) == '') $(this).val($(this).val().replace(/\r?\n/gi, ''));

            if ($.trim($(this).val()) != '') {
                var data = {
                    'cocid': data2[0],
                    'fromid': data2[1],
                    'toid': data2[2],
                    'message': $(this).val(),
                    'state1': '0',
                    'type': '1'
                }

                if ($(document).find('.quote').length && $(document).find('.quote').val() != '') data['quote'] = $('.quote').val();
                if ($(document).find('.quoteattachment').length && $(document).find('.quoteattachment').val() != '') data['quoteattachment'] = $('.quoteattachment').val();

                var chatid = chataction(data);
                chatcontent({ 'cocid': data2[0], 'checkfrom': data2[1] }, 'checkfrom');
                $(data1[0]).val('');
                $(document).find('.chatquote').remove();

                if (relationship == 'child') window.opener.postMessage('id-' + chatid, "*");
                if (seperatechat != null) seperatechat.postMessage('id-' + chatid, "*");
            }
        }

    });

    function chatcontent(param, state = '') {
        ajax(
            baseurl() + 'ajax/index/ajaxchat',
            param,
            '', {
                success: function(data) {
                    if (data.status == '1') {
                        var chatdata = [];
                        var result = data.result;
                        var sound = '0';
                        var msg_date = [];

                        $(result).each(function(i, v) {

                            if (state == 'initial') {
                                
                                chataction({ 'id': v.id, 'state1': '1' });
                            } else {
                                
                                sound = '1';

                                // Start Options
                                var options = '<div class="chatbar_options d-flex align-items-end">\
                                                    <i class="fa fa-chevron-down"></i>\
                                                    <div class="displaynone chat_options">';
                                if (data2[1] == v.from_id) {
                                    options += '<p><a href="javascript:void(0);" class="chatbar_delete" data-id="' + v.id + '" id="'+i+'">Delete</a></p>';
                                }
                                options += '<p><a href="javascript:void(0);" class="chatbar_quote" data-id="' + v.id + '" id="'+i+'">Quote</a></p>\
                                                    </div>\
                                                </div>';

                                var quote = '';

                                if (v.quote != '') {
                                    var quote = '<div class="chatbar_quotes">"' + v.quote + '"</div>';
                                }

                                if (v.quoteattachment != '') {
                                    var ext = v.quoteattachment.split('.').pop().toLowerCase();
                                    if (ext == 'jpg' || ext == 'jpeg' || ext == 'png' || ext == 'tif' || ext == 'tiff') {
                                        var filesrc = data3[0] + '/' + v.quoteattachment;
                                    } else if (ext == 'pdf') {
                                        var filesrc = data3[1];
                                    }
                                    var quote = '<div class="chatbar_quotes"><img src="' + filesrc + '" width="100"></div>';
                                }
                                // End Options

                                var viewed = (state == 'checkfrom') ? '1' : v.viewed;

                                var chatappend = '<div class="chat-container" id="msg_container_'+i+'" data-viewed="' + viewed + '">';
                               
                                // if(jQuery.inArray(v.msg_date, msg_date) == -1) {


                                //     msg_date.push(v.msg_date);
                                //     chatappend +='<p class="text-center">'+v.msg_date+'</p>';
                                    
                                // }
                                // Assuming v.msg_date is a valid date string or a Date object

                               /*let dateParts = v.msg_date.split(' ');
                               let dateString = dateParts[1] + ' ' + dateParts[0] + ' ' + dateParts[2];
                               let currentDate = new Date(Date.parse(dateString));

                               let day = currentDate.getDate();
                               let monthNumber = currentDate.getMonth() + 1; // Adding 1 because months are zero-based
                               let year = currentDate.getFullYear();

                               const monthAbbreviations = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                               let month = monthAbbreviations[monthNumber - 1];

                               let formattedDate = `${day} ${month} ${year}`;*/

                               chatappend += '<p class="text-center">' + v.msg_date + '</p>';


                                var chat_msg = '';
                                var downloadImg = '';
                                var aTagalign = '';
                                if(v.from_id != data2[1]) {

                                    /*chat_msg ='<div class="left text-left"><span class="name">'+v.name+'</span><span class="message">'+v.message+'</span><sub style="padding-left: 149px;\
    margin-top: -">'+v.msg_time+'</sub>'+options+'</div>';*/
                                    chat_msg ='<div class="left text-left"><div class="d-flex align-items-end"><div class="name-txt"><span class="name">'+v.name+'</span><span class="message">'+v.message+options+'</span></div><span class="mgs_time">'+v.msg_time+'</span></div></div>';
                                    downloadImg = 'style=text-align:left;';
                                    aTagalign = 'style="margin-right: 37px;"';
                                }
                                else{
                                    //chat_msg ='<div class="right text-right"><span class="name">'+v.name+'</span>'+quote+'<span class="message">'+v.message+'</span><sub>'+v.msg_time+'</sub>'+options+'</div>';
                                    chat_msg ='<div class="right text-right"><span class="name">'+v.name+'</span>'+quote+'<div class="d-flex justify-content-between"><div class="d-flex align-items-end"><span class="message">'+v.message+options+'</span><span class="mgs_time">'+v.msg_time+'</span></div></div></div>';
                                    downloadImg = 'style=text-align:right;';
                                     aTagalign = 'style="margin-right: 37px;"';
                                }
                        
                                

                                //var chatappend = '<div class="chatbar_section" data-id="' + v.id + '" data-viewed="' + viewed + '"><div class="chatbar_wrapper ' + ((v.from_id != data2[1]) ? 'chatbar_wrapper_left' : '') + '  '+((v.created_by=='2') ? 'systemchat':'')+'"><p class="chatbar_user" style="display: block;color: #A9A9A9;font-family: Poppins;font-size: 10px;font-style: normal;font-weight: 500;">' + v.name + '  ' + formatdate(v.created_at,2) + '</p>';
                                //var chatappend = '<div class="chat-container" data-id="' + v.id + '" data-viewed="' + viewed + '"> <p class="text-center">'+formatdate(v.created_at, 2)+'</p><div class="right text-right"><span class="name">'+ v.name+'</span>';
                                if (v.type == '2') {
                                    var ext = v.attachment.split('.').pop().toLowerCase();
                                    if (ext == 'jpg' || ext == 'jpeg' || ext == 'png' || ext == 'tif' || ext == 'tiff') {
                                        var filesrc = data3[0] + '/' + v.attachment;
                                    } else if (ext == 'pdf') {
                                        var filesrc = data3[1];
                                    }

                                    chatappend += '<div class="chatfile" '+downloadImg+'>' + options + '<a href="' + data3[0] + '/' + v.attachment + '" target="_blank"><img src="' + filesrc + '" data-img="' + v.attachment + '" width="50" class="chatattachmentimage"></a><a href="' + data3[2] + '/' + data2[0] + '/' + v.attachment + '" class="chatattachmentdownload"><i class="fa fa-download"></i></a></div>';
                                } else {
                                    //chatappend += '<div class="chatbar">' + quote + '<p class="chatbar_message">' + v.message + '</p>' + options + '<div class="clear"></div></div>';
                                    //chatappend += '<span class="message">'+ v.message +'</span><sub>'+formatdate(v.created_at, 1)+'</sub>';
                                    chatappend += chat_msg;
                                    
                                }

                                if (v.from_id != data2[1]) chatappend += '<div class="clear"></div>';

                                //chatappend += '</div></div>';
                                chatappend += '</div>';
                                chatdata.push(chatappend)

                                if (state == 'checkfrom') chataction({ 'id': v.id, 'state1': '1' });
                                else if (state == 'checkto') chataction({ 'id': v.id, 'state2': '1' });
                            }
                        })

                        if (state != 'initial') {

                            if (state == 'checkto' && chatdata.length > 0) {
                                var newline = '<span class="chatline">\
                                                    <h2><span>New Message</span></h2>\
                                                </span>';
                                $(data1[1]).append(newline);
                            }

                            $(data1[1]).append(chatdata.join(''));
                            if (sound == '1' && state == 'checkto') audioselector.play();
                            scrolltobottom(data1[1].substring(1));
                        }
                    }
                },
                asynchronous: 1
            }
        );
    }

    function chataction(param) {
        var result = '';
        ajax(baseurl() + 'ajax/index/ajaxchataction', param, '', { success: function(data) { if (data.status == '1') { result = data.result.id; } }, asynchronous: 1 });
        return result;
    }

    // File Upload

    $('#chatattachment').click(function() {
        $('#chatattachmentfile').click();
    })

    fileupload(["#chatattachmentfile", "./assets/uploads/chat/" + data2[0] + "/", ['jpg', 'gif', 'jpeg', 'png', 'pdf', 'tiff']], [], '', chatattachmentaction);

    function chatattachmentaction(file) {
        var data = {
            'cocid': data2[0],
            'fromid': data2[1],
            'toid': data2[2],
            'attachment': file,
            'state1': '0',
            'type': '2'
        }

        var chatid = chataction(data);
        chatcontent({ 'cocid': data2[0], 'checkfrom': data2[1] }, 'checkfrom');
        $('#chatattachmentfile').val('');

        if (relationship == 'child') window.opener.postMessage('id-' + chatid, "*");
        if (seperatechat != null) seperatechat.postMessage('id-' + chatid, "*");
    }

    // Timer

    function chatunread() {
        chatcontent({ 'cocid': data2[0], 'checkto': data2[1] }, 'checkto');
        $(document).find(".chatline").delay(5000).fadeOut(300);
        chatviewed();
    }

    var unreadinterval;

    function startunread() {
        unreadinterval = setInterval(chatunread, 5000);
    }

    function stopunread() {
        clearInterval(unreadinterval);
    }

    $(document).on('click', '.chatbar_options i', function() {

        $(this).parent().find('div').toggleClass('displaynone');
    })

    $(document).on('click', '.chatbar_delete', function() {
        var _this = $(this);
        var idval = $(this).attr('id');
        // _this.parents('.message').remove();
        ajax(baseurl() + 'ajax/index/ajaxdelete', { id: _this.attr('data-id') }, '', { success: function(data) { if (data.status == '1') {  $('#msg_container_'+idval).remove(); } }, asynchronous: 1 });
    })

    $(document).on('click', '.chatbar_quote', function() {
        $(document).find('.chatquote').remove();
        $(document).find('.chatbar_options div').addClass('displaynone');

        var _this = $(this);

        if (_this.parents('.chat-container').find('.message').length) {
            var quotetext = '"' + _this.parents('.chat-container').find('.message').text() + '"';
            var quoteval = _this.parents('.chat-container').find('.message').text();
            var quotename = 'quote';
        } else {
            var quotetext = _this.parents('.chat-container').find('.chatattachmentimage').parent().html();
            var quoteval = _this.parents('.chat-container').find('.chatattachmentimage').attr('data-img');
            var quotename = 'quoteattachment';
        }

        var data = '<div class="chatquote">' + quotetext + '<input type="text" class="displaynone ' + quotename + '" value="' + quoteval + '"><i class="fa fa-times"></i></div>';
        $('.chatfooter').prepend(data);
    })

    $(document).on('click', '.chatquote i', function() {
        $(this).parent().remove();
    })

    $(document).on('mouseenter', '.chat-container', function() {
        var __this = $(this);
        if (__this.attr('data-viewed') == '0') {
            ajax(
                baseurl() + 'ajax/index/ajaxchataction', { id: __this.attr('data-id'), viewed: '1' },
                '', {
                    success: function(data) {
                        if (data.status == '1') {
                            chatviewed();
                            __this.attr('data-viewed', '1');
                        }
                    },
                    asynchronous: 1
                }
            );
        }
    });

    function chatviewed() {
        ajax(
            baseurl() + 'ajax/index/ajaxchatviewed', {
                'cocid': data2[0],
                'viewed': data2[1]
            },
            '', {
                success: function(data) {
                    if (data.status == '1') {
                        $(document).find('#chatviewed').text('(' + data.result + ')');
                    } else {
                        $(document).find('#chatviewed').text('');
                    }
                },
                asynchronous: 1
            }
        );
    }
}

$("body").click(function(){
    $("#user_suggestion").hide();
});

$("body").click(function(){
    $(".auditor_suggestion").hide();
});
$("input[type=search]").keypress(function () { document.getElementById("user_suggestion").style.display = "block" });

// chinnapparaj added 29.10.2024 
$(document).ready(function() {
    const registerPage = $('.register-page');
    const aside = $('.mini-sidebar aside.left-sidebar');

    if (registerPage.length && aside.length) {
        $('body').addClass('register-container');
    }
});
// date picker add class 
document.addEventListener('DOMContentLoaded', function() {
    // Select the input element
    var inputField = document.querySelector('.modal-body input.form-control.skill_date');
    
    if(inputField){
        // Add a click event listener to the input field
        inputField.addEventListener('click', function() {
            // Select the datepicker dropdown and add a class
            var datepickerDropdown = document.querySelector('.datepicker-dropdown');
            if (datepickerDropdown) {
                datepickerDropdown.classList.add('pop-date-picker');
            }
        });
    }
});

// breadcrumb dropdown
// Set the initial button text based on the active item in the dropdown menu
const activeItem = document.querySelector('.breadcrumb_tab .dropdown-item.active');
const dropdownButton = document.getElementById('breadcrumbDropdown');

// Set the button text to the active item's text content
if (dropdownButton) {
    dropdownButton.textContent = activeItem ? activeItem.textContent : "Select Step";
    
    // Toggle the dropdown menu display
    dropdownButton.addEventListener('click', function() {
        const dropdownMenu = document.getElementById('dropdownMenu');
        dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
    });
}

// Set active class and update button text when an item is selected
document.querySelectorAll('.breadcrumb_tab .dropdown-item').forEach(item => {
    item.addEventListener('click', function() {
        // Remove active class from all items
        document.querySelectorAll('.breadcrumb_tab .dropdown-item').forEach(link => link.classList.remove('active'));
        
        // Add active class to the selected item
        this.classList.add('active');

        // Update dropdown button text to show the selected step
        dropdownButton.textContent = this.textContent;

        // Implement the next action here (e.g., navigate to a new page or load content)
        console.log(`Selected Step ID: ${this.dataset.id}`); // Replace with your action

        // Hide the dropdown after selection
        document.getElementById('dropdownMenu').style.display = 'none';
    });
});

// Close the dropdown if clicked outside of it
document.addEventListener('click', function(event) {
    const dropdownMenu = document.getElementById('dropdownMenu');
    const dropdownButton = document.getElementById('breadcrumbDropdown');
    if (dropdownMenu && dropdownButton) {
        if (!dropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
            dropdownMenu.style.display = 'none';
        }
    }
});

document.addEventListener("DOMContentLoaded", function () {

    let hideTimer;

    document.querySelectorAll('.tool-tip').forEach(tp => {
        const tooltip = tp.querySelector('.tooltiptext2');

        if (!tooltip) return;

        tp.addEventListener('mouseenter', () => {
            clearTimeout(hideTimer);
            tp.classList.add('tooltip-visible');
        });

        tp.addEventListener('mouseleave', () => {
            hideTimer = setTimeout(() => {
                tp.classList.remove('tooltip-visible');
            }, 1000);
        });

        tooltip.addEventListener('mouseenter', () => {
            clearTimeout(hideTimer);
            tp.classList.add('tooltip-visible');
        });

        tooltip.addEventListener('mouseleave', () => {
            hideTimer = setTimeout(() => {
                tp.classList.remove('tooltip-visible');
            }, 1000);
        });
    });

});
// document.addEventListener("DOMContentLoaded", function () {

//     const allTooltips = document.querySelectorAll('.tool-tip');

//     allTooltips.forEach(tp => {
//         const tooltip = tp.querySelector('.tooltiptext2');
//         let hideTimer; // ✅ scoped per tooltip

//         if (!tooltip) return;

//         const showTooltip = () => {
//             // close all other tooltips first
//             allTooltips.forEach(el => {
//                 el.classList.remove('tooltip-visible');
//             });

//             clearTimeout(hideTimer);
//             tp.classList.add('tooltip-visible');
//         };

//         const hideTooltip = () => {
//             hideTimer = setTimeout(() => {
//                 tp.classList.remove('tooltip-visible');
//             }, 300); // smoother UX
//         };

//         // Hover on icon/container
//         tp.addEventListener('mouseenter', showTooltip);
//         tp.addEventListener('mouseleave', hideTooltip);

//         // Hover on tooltip itself
//         tooltip.addEventListener('mouseenter', showTooltip);
//         tooltip.addEventListener('mouseleave', hideTooltip);
//     });

// });

// document.addEventListener("DOMContentLoaded", function () {
//     const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');

//     tooltipTriggerList.forEach(el => {
//         new bootstrap.Tooltip(el, {
//             html: true,
//             placement: 'auto',
//             container: 'body', // 🔥 VERY IMPORTANT (fixes clipping)
//             boundary: 'window'
//         });
//     });
// });

document.addEventListener("DOMContentLoaded", function () {

  const triggers = document.querySelectorAll('[data-bs-toggle="popover"]');

  triggers.forEach(el => {
    const popover = new bootstrap.Popover(el, {
      html: true,
      sanitize: false,
      container: 'body',
      placement: 'auto',
      trigger: 'manual'
    });

    let hideTimeout;

    const show = () => {
      clearTimeout(hideTimeout);
      popover.show();

      const popoverEl = document.querySelector('.popover');

      if (popoverEl) {
        popoverEl.addEventListener('mouseenter', () => {
          clearTimeout(hideTimeout);
        });

        popoverEl.addEventListener('mouseleave', hide);
      }
    };

    const hide = () => {
      hideTimeout = setTimeout(() => {
        popover.hide();
      }, 1000); // adjust delay here (ms)
    };

    el.addEventListener('mouseenter', show);
    el.addEventListener('mouseleave', hide);
  });

});

/** 01-09-2026 */
function imagelibraryfileupload(data1=[], data2=[], multiple='', customfunction=''){

    var ajaxurl     = baseurl()+"ajax/index/ajaxfileupload";
    var loader      = baseurl()+"assets/images/ajax-loader.gif";

    var selector    = data1[0];
    var extension   = data1[2] ? data1[2] : ['jpg','jpeg','png'];

    $(document).off('change.fileupload', selector);

    $(document).on('change.fileupload', selector, function(){

        var name = $(this).val();
        var ext  = name.split('.').pop().toLowerCase();

        if($.inArray(ext, extension) !== -1){

            var form_data = new FormData();

            form_data.append("file", this.files[0]);
            form_data.append("path", data1[1]);
            form_data.append("type", extension.join('|'));

            var datasrc = (data2[1])
                ? $(document).find(data2[1]).attr('src')
                : '';

            var mutiplesection;
            var defaultimg;

            if(multiple != ''){

                mutiplesection = $(document)
                    .find(data2[1])
                    .parent()
                    .find('div:first');

                defaultimg = mutiplesection.find('img').attr('src');
            }

            ajax(ajaxurl, form_data, fileappend, {

                contenttype : 1,
                processdata : 1,

                beforesend : function(){

                    if(multiple != ''){

                        mutiplesection.show();
                        mutiplesection.find('img').attr('src', loader);

                    }else if(datasrc != ''){

                        $(document)
                            .find(data2[1])
                            .attr('src', loader);
                    }
                },

                complete : function(){

                    if(multiple != ''){

                        mutiplesection.hide();
                        mutiplesection.find('img').attr('src', defaultimg);
                    }
                }
            });

        }else{

            $(this).val('');

            alert(
                'Supported file format are ' +
                extension.join(',')
            );
        }
    });

    function fileappend(data){

        if(typeof data !== 'object'){
            alert($('<div>').html(data).text());
            return;
        }

        if(
            (data.file_name && data2.length) ||
            (data.file_name && customfunction != '')
        ){

            var file = data.file_name;

            if(customfunction != ''){

                customfunction(file);

            }else{

                if(data2[1] && data2[2]){

                    var ext = data.file_name
                        .split('.')
                        .pop()
                        .toLowerCase();

                    if(
                        ext == 'jpg' ||
                        ext == 'jpeg' ||
                        ext == 'png' ||
                        ext == 'tif' ||
                        ext == 'tiff' ||
                        ext == 'webp'
                    ){

                        var filesrc = data2[2] + '/' + file;

                    }else if(ext == 'pdf'){

                        var filesrc = data2[3];
                    }
                }

                if(multiple == ''){

                    $(data2[0]).val(file);

                    if(filesrc){

                        $(data2[1]).attr('src', filesrc);

                        var anchor = $(data2[1])
                            .closest('a.pswp-link');

                        if(anchor.length){

                            anchor.attr('href', filesrc);

                            const img = new Image();

                            img.onload = function(){

                                anchor.attr(
                                    'data-pswp-width',
                                    this.naturalWidth
                                );

                                anchor.attr(
                                    'data-pswp-height',
                                    this.naturalHeight
                                );
                            };

                            img.src = filesrc;
                        }
                    }

                }else{

                    if(filesrc){

                        $(data2[1]).append(
                            '<div class="multipleupload">' +
                            '<input type="hidden" value="' +
                            file +
                            '" name="' +
                            data2[0] +
                            '">' +
                            '<img src="' +
                            filesrc +
                            '" width="100">' +
                            '<i class="fa fa-times"></i>' +
                            '</div>'
                        );
                    }
                }
            }
        }

        $(selector).val('');

        if(
            typeof installationdefaultimage !== 'undefined' &&
            $.isFunction(installationdefaultimage)
        ){

            installationdefaultimage();
        }
    }

    $(document)
        .off('click.fileupload', '.multipleupload i')
        .on('click.fileupload', '.multipleupload i', function(){

            $(this).parent().remove();

            if(
                typeof installationdefaultimage !== 'undefined' &&
                $.isFunction(installationdefaultimage)
            ){

                installationdefaultimage();
            }
        });
}

/** 02-10-2026 */


var findingLoadRequest = 0;

function loadFindingGroups(installationTypeId) {

    var requestId = ++findingLoadRequest;

    var url = baseurl() + "ajax/index/ajaxfindingsgroup";
    var $container = $('#findingsAccordion');

    $container.html(
        '<div class="render-message text-center text-muted py-4">Loading findings...</div>'
    );

    ajax(url, {
        installationtypeid: installationTypeId
    }, function (response) {

        if (requestId !== findingLoadRequest) {
            return;
        }

        if (typeof response === 'string') {
            response = JSON.parse(response);
        }

        if (
            response.status != '1' ||
            !response.result ||
            !response.result.length
        ) {
            $container.html(
                '<div class="render-message text-center text-muted py-4">No findings available.</div>'
            );
            return;
        }

        renderFindingGroups(response.result);
    });
}




