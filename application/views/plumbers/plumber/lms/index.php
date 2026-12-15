<?php

$id 					= isset($userdetails['id']) ? $userdetails['id'] :'';
$name 					= isset($result['name']) ? $result['name'] :'';
$surname 				= isset($result['surname']) ? $result['surname'] :'';
$password 				= isset($randon_pass) ? $randon_pass :'';//isset($userdetails['password_raw']) ? $userdetails['password_raw'] :'';
$regno 					= isset($result['registration_no']) ? $result['registration_no'] :'';
$email 					= isset($userdetails['email']) ? $userdetails['email'] :'';

$lms_registration 		= isset($result['lms_registration']) ? $result['lms_registration'] : '';
$lms_status 			= isset($result['lms_status']) ? $result['lms_status'] : '';

if ($lms_status == '1' && $lms_registration == '1') 
{
	$pirbonline_autologin = base_url().'plumbers/plumber/lms/index/iopsa_autologin';
	$dashboard =  base_url().'plumbers/plumber/dashboard/index';
	echo "<script type='text/javascript' language='javascript'>
		   open('$pirbonline_autologin', '_blank');
		   open('$dashboard', '_self');		            
	      </script>";

}

?>
<div class="row">
	<div class="col-12">
		<!-- <div class="card">
			<div class="card-body">
				
				
			</div>
		</div> -->
	</div>
</div>

<!-- <div id="lmsModel" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
            </div>
            <div class="modal-body">
            	<?php //if ($lms_status =='0' && $lms_registration =='1') { ?>
            		<h4>Permssion Required</h4>
            		<p>We need your permission before we can help you login to IOPSA Training.co.za</p>
            		<p>This will allow us to:</p>
            		<ul>
						<li>Register a profile on IOPSA Training.co.za by using your Audit-IT login Credentials.</li>
						<li>Automatically log you into your IOPSA Training.co.za profile from Audit-IT.</li>
					</ul>
							<button id="registerlmsbtn">Grant Permission</button>
            	<?php //} ?>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> -->

<!-- Modal HTML -->
<?php if ($lms_status != '1' || $lms_registration != '1') { ?>
    <div id="lmsModel" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Permission Required</h5>
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                </div>
                <div class="modal-body">
                    <p>We need your permission before we can help you log in to IOPSA Training.co.za</p>
                    <p>This will allow us to:</p>
                    <ul>
                        <li>Register a profile on IOPSA Training.co.za by using your Audit-IT login credentials.</li>
                        <li>Automatically log you into your IOPSA Training.co.za profile from Audit-IT.</li>
                    </ul>
                </div>
                <div class="modalloader"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="registerlmsbtn">Grant Permission</button>
                </div>

                <div class="row lms-success">
                    <div class="form-group col-md-12 appendmessage">
                        <!-- Content for lms-success -->
                    </div>
                </div>

                <input type="hidden" id='firstname' name="firstname" value="<?php echo $name; ?>">
                <input type="hidden" id='surname' name="surname" value="<?php echo $surname; ?>">
                <input type="hidden" id='password' name="password" class="password" value="<?php echo $password; ?>">
                <input type="hidden" id='username' name="username" class="username" value="<?php echo $regno; ?>">
                <input type="hidden" id='email' name="email" class="email" value="<?php echo $email; ?>">
                <input type="hidden" id='nickname' name="nickname" class="nickname" value="<?php echo $regno; ?>">
                <input type="hidden" id='userid' name="id" value="<?php echo $id; ?>">
            </div>
        </div>
    </div>
<?php }  ?>

<script type="text/javascript">
	$(function(){

		var lms_status       = "<?php echo $lms_status; ?>";
		var lms_registration = "<?php echo $lms_registration; ?>";
		if(lms_status !='1' || lms_registration !='1')
		{			
			$("#lmsModel").modal('show');
		}
		

		$('#registerlmsbtn').click(function(){
			lmsRegistration();
		});

		function lmsRegistration()
		{
			var firstname 	= $('#firstname').val();
			var surname 	= $('#surname').val();
			var password 	= $('#password').val();
		    var username 	= $('#username').val();
			var email 		= $('#email').val();
			var nickname 	= $('#nickname').val();
			var uid 		= $('#userid').val();

			console.log(firstname+'---'+surname+'---'+password+'---'+username+'---'+email+'---'+nickname+'---'+uid);//return false;
		      $.ajax({
		      	data: {
		      		firstname: firstname,
			      	surname: surname,
			      	password: password,
			      	username: username,
			      	email: email,
			      	nickname: nickname,
					},
				crossDomain: true,
				//processData: false,
				//cache : false,
		        type: 'GET',
		        url: 'https://iopsatraining.co.za/wp-json/lms/v2/users/register/',
		        beforeSend:function(){
		          $('.modalloader').html('<img src="<?php echo base_url().'assets/images/ajax-loader.gif'; ?>" width="50" height="50"/>');
		        },
	            success:function(data)
		        {
		        	// var obj = $.parseJSON(data)
		        	var status = data.status;
		        	var message = data.message;
		        	var response = data.response;
		        	if((response == 'success') || status == '1')
		        	{
		        		userupdate(uid);			        	
		        	}
		        	else if(response == 'failure')
		        	{
		        		$('.modal-body').html('<p>'+message+'</p>');
		        	}
		        	else if(response == 'error')
		        	{
		        		var pattern = /already exists/;

						if (pattern.test(message)) {
						    userupdate(uid);
						} else {
						    $('.modal-body').html('<p>'+message+'</p>');
						}
		        		
		        	}
		        	/*$('.appendmessage').append('<label for="registerlms-sucess">'+message+'</label>');
		        	$('.modalloader').hide();

		        	var url = "<?php echo base_url().'plumbers/plumber/lms/index/iopsa_autologin'; ?>";

			        // Open the URL in a new tab
			        window.open(url, '_blank');
		        	
		        	
		        	$("#lmsModel").modal('hide');*/
				 // console.log(data);
		        }
		      });
		}

	function userupdate(uid){
		var firstname 	= $('#firstname').val();
		var surname 	= $('#surname').val();
		var password 	= $('#password').val();
		// var username 	= $('#username').val();
		var email 		= $('#email').val();
		var nickname 	= $('#nickname').val();
		var uid 		= $('#userid').val();
		$.ajax({
		      	data: {
		      		uid: uid,
			      	lms_status: '1',
			      	lms_registration:'1'
				},
				crossDomain: true,
				async: false,
		        type: 'POST',
		        url: '<?php echo base_url().'plumbers/plumber/lms/index/lmsaction' ?>',
	            success:function(data)
		        {
		        	window.location.href = '<?php base_url().'plumbers/plumber/lms/index/iopsa_autologin'; ?>';
		        	/*$('.lms-sucess').show();
		        	$('#registerlmsbtn').prop("disabled", true);*/
		        }
		      });
	}
	});
</script>