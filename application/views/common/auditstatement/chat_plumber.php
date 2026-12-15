<style>
    .audit-report .chat .card .chat-container .chatbar_options {
   
     margin-top: 0px; 
  
}
span.chat_img {
    font-size: 12px;
}

.chatfile {
    position: relative;
}

span.chat_img .chatbar_options.d-flex.align-items-end {
    position: absolute;
    left: 22px;
    top: 0;
}
.text-right {
    width: fit-content !important;
}
.left.text-left {
    width: fit-content !important;
}

/*a.chatattachmentdownload {
    position: absolute;
    left: 3.6%;
    top: 91%;
    margin-top: -21px;
}*/
/***new***/
.audit-it.separate._chat .audit-report .chat .card .chatinput .chat-area input {
    padding-left: 37px;
}

.audit-it.separate._chat .audit-report .chat .card .chatinput .chat-area button.send {
    background: none;
    left: 0;
    top: 5px;
}
/**/
.audit-it.separate._chat .audit-report .chat .card .chat-container p {
    font-size: 11px;
     font-family: Poppins !important;
      line-height: 10px;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container span.name {
    font-size: 12px !important;
     font-family: Poppins !important;
     margin-bottom: 8px !important;
    line-height: 10px !important;
}

/*.audit-it.separate._chat .audit-report .chat .card .chat-container span.message {
    font-size: 13px;
     font-family: Poppins !important;
}*/

.audit-it.separate._chat .audit-report .chat .card .chat-container .right span.mgs_time {
    font-size: 10px;
     font-family: Poppins !important;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .left span.mgs_time {
    font-size: 10px;
     font-family: Poppins !important;
     line-height: 10px;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .chatbar_options {
    display: inline-block !important;
}

.audit-report .chat .card .chat-container .chatfile {
    text-align: left !important;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .chatfile  .chatbar_options i.fa.fa-chevron-down {
    position: relative;
    left: 37px !important;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .chatfile a.chatattachmentdownload {
    display: inline-block;
    /*    right: -60px !important;*/
    / left: 21%; /
    position: absolute;
    bottom: 0px !important;
    nt; */
}

.audit-it.separate._chat .audit-report .chat .card .chat-container span.message {
    word-break: break-word;
    text-align: left;
    max-width: 250px;
    height: auto !important;
     border-radius: 20px !important;
    padding-left: 15px;
    padding-top: 10px;
    padding-bottom: 10px;
    padding-right: 15px;
      font-size: 13px;
     font-family: Poppins !important;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .right .chat_options {
/*    top: 28px;*/
    top:100%;
    right: 0px;
    padding: 4px;
    border-radius: 2px;
    z-index: 999;
}
.audit-it.separate._chat .audit-report .chat .card .chat-container .left .chat_options {
    top: 28px;
/*    right: 10px;*/
    padding: 4px;
    border-radius: 2px;
     top: 100%;
    right: 0;
    z-index: 999;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .chatbar_options p a {
    font-size: 11px;
    margin: 0;
    padding: 4px 5px;
    font-family: Poppins !important;
}
.audit-it.separate._chat .audit-report .chat .card .chat-container .chatfile .chat_options {
        background: #d9d9d9;
        position: absolute;
        left: 48px;
        z-index: 99;
        padding-top: 3px;
        padding-bottom: 3px;
        padding-left: 5px;
        padding-right: 5px;
}
.audit-it.separate._chat .audit-report .chat .card .chat-container .chatfile .chat_options p {
    margin-bottom: 0;
}

.audit-it.separate._chat img.chatattachmentimage {
    width: 100px;
    object-fit: contain;
}

.separate._chat .content .audit-report .chat .chatbar_options {
    left: 60px;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .chatbar_options p a {
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .chatbar_options p {
    padding: 5px;
}

.audit-it.separate._chat .audit-report .chat .card .chat-container .right {
    text-align: left !important;
    margin-top: 30px;
    margin-bottom: 30px;
}

.audit-it.separate._chat .audit-it.separate._chat {
    font-family: Poppins !important;
}


.separate._chat .content .audit-report .chat input#chattext::placeholder {
    font-size: 11px;
}
.audit-it.separate._chat .audit-report .chat .card .chat-container .chatfile a.chatattachmentdownload {
    top: 20px;
    position: relative;
}
/***/
.audit-it.separate._chat .audit-report .chat .card button.send-icon i.fa-solid.fa-angle-right {
    color: #fff;
    font-size: 11px;
    font-weight: 900;
    position: absolute;
    right: 0;
    background-color: #00aded;
    padding: 5px 7px;
    border-radius: 50%;
}

.audit-it.separate._chat .audit-report .chat .card button.send-icon {
    position: absolute;
    border: none;
    right: 8px;
    top: 2px;
    right: 5px;

}
.audit-it.separate._chat .audit-report .chat .card .chat-container .left {
    margin-left: auto;
      margin-top: 35px;
    margin-bottom: 35px;
}
.audit-report .chat .card .chat-container .left .d-flex.align-items-end {
    flex-direction: row-reverse;
    gap: 5px;
}
.audit-it.separate._chat .audit-report .chat .card .chat-container .chatfile {
    margin-top: 15px;
}
.audit-it.separate._chat div#chatcontent {
    padding-right: 20px;
}
.audit-report .chat .card div#chatcontent>a {
    margin-bottom: 30px;
}

</style>
<?php
	$cocid 					= isset($result['id']) ? $result['id'] : '';
	$plumberid 				= isset($result['u_id']) ? $result['u_id'] : '';
	$auditorid 				= isset($result['auditorid']) ? $result['auditorid'] : '';
	$auditcomplete 			= isset($result['as_auditcomplete']) ? $result['as_auditcomplete'] : '';
	
	$chatfilepath			= base_url().'assets/uploads/chat/'.$cocid.'/';
	$chatfilepath2			= './assets/uploads/chat/'.$cocid.'/';	
	$pdfimg 				= base_url().'assets/images/pdf.png';
	
	if($pagetype=='action'){
		$pagetype 		= '1';
	}else if($pagetype=='view'){
		$pagetype 		= '2';
	}
?>
<link href="<?php echo base_url(); ?>assets/general/css/A.all.min.css.pagespeed.cf.3AxS0t2_6C.css" rel="stylesheet">	    
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>/htmltemplate/css/custom.css" rel="stylesheet">


<link href="<?php echo base_url().'assets/css/style.min.css'; ?>" rel="stylesheet">
<link href="<?php echo base_url().'assets/css/custom.css?vers=2.0'; ?>" rel="stylesheet">
<script src="<?php echo base_url().'assets/plugins/jquery/jquery-3.2.1.min.js'; ?>"></script>
<script src="<?php echo base_url().'assets/js/custom.js'; ?>"></script>

<!-- <div class="audit-report">
    <div class="row">
        <div class="status-table chat col-md-10">
            <h1 class="heading">Chats <span id="chatviewed"></span></h1>
            <div class="card">
            	<div class="chatcontent" id="chatcontent">
                 	<a href="javascript:void(0);" data-url="<?php echo isset($seperatechat) ? base_url().$seperatechat_plumber.'/'.$roletype : ''; ?>" id="seperatechat">Open in separate chat window</a>
             	</div>
                <?php if(($pagetype=='1' && $roletype=='5') || ($pagetype=='2' && $roletype=='3' && $auditcomplete!='1')){ ?>
             
                <div class="chatinput chatfooter"> 
                    <div class="chat-area">
                        <input type="text" placeholder="Type your message here" class="chattext" id="chattext"/>
                        <button class="send" id="chatattachment"><i class="fa-solid fa-angle-right"></i></button>
                        <input type="file" name="file" class="displaynone" id="chatattachmentfile" style="display: none;">

                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
       
    </div>
</div> -->
 <div class="container-fluid">
        <div class="audit-it  separate _chat">
            <div class="content">            
                <div class="audit-report">  
                    <div class="row">
                        <div class="chat col-md-12">              
                            <!-- <div class="chat col-md-10"> -->
                            <!-- <div class="status-table chat col-md-10"> -->
                            <h1 class="heading">Chat</h1>
                            <div class="card">
                                <!-- <a class="newpage" href="#" target="_blank">Open in separate chat window</a> -->
                                <div class="chat-container chatcontent" id="chatcontent"></div>
                                <div class="chatinput">
                                    <div class="chat-area">
                                        <input type="text" placeholder="Type your message here" class="chattext" id="chattext"/>
                                        <button class="send" id="chatattachment"><img src="/assets/general/images/Group 219.png"></button>
                                        <button class="send-icon" id="chattext1"><i class="fa-solid fa-angle-right"></i></button>
                                        <input type="file" name="file" class="displaynone" id="chatattachmentfile" style="display: none;">
                                    </div>
                                </div>
                            </div>
                            <!-- </div> -->
                        </div>   
                    </div>
                </div>
            </div>            
        </div>
    </div>
<script type="text/javascript">
var roletype 	= '<?php echo $roletype; ?>';
var chatpath 	= '<?php echo $chatfilepath; ?>';
var chatpath2 	= '<?php echo $chatfilepath2; ?>';
var pdfimg		= '<?php echo $pdfimg; ?>';
var cocid 		= '<?php echo $cocid; ?>';
var plumberid 	= '<?php echo $plumberid; ?>';
var auditorid 	= '<?php echo $auditorid; ?>';
var fromid		= (roletype=='3') ? plumberid : auditorid;
var toid		= (roletype=='3') ? auditorid : plumberid;

$(function(){
	chat_plumber(['.chattext', '.chatcontent'], [cocid, fromid, toid], [chatpath, pdfimg, chatpath2], 'child');

		window.addEventListener('message', function(e) {
		var splitid = e.data.split('-');
		if(splitid[1]) processchild(splitid[1]); 
	} , false);

	function processchild(id) {
		chat_plumber(['.chattext', '.chatcontent'], [cocid, fromid, toid, id], [chatpath, pdfimg, chatpath2], 'parentchild');
	}
});
$('.send-icon').click(function () {
    var inputElement = $('#chattext');
    var enterEvent = new KeyboardEvent('keyup', { 'key': 'Enter', 'code': 'Enter', 'which': 13, 'keyCode': 13 });

    inputElement[0].dispatchEvent(enterEvent);
});

 // $(document).ready(function() {
 //    // Your div structure
 //    var divStructure = '<div class="chatbar_options">' +
 //                         '<i class="fa fa-chevron-down"></i>' +
 //                         '<div>' +
 //                           '<p><a href="javascript:void(0);" class="chatbar_delete" data-id="517" id="4">Delete</a></p>' +
 //                           '<p><a href="javascript:void(0);" class="chatbar_quote" data-id="517" id="4">Quote</a></p>' +
 //                         '</div>' +
 //                       '</div>';

 //    // Append the div structure to the span
 //    $('.message').append(divStructure);
 //  });
</script>

