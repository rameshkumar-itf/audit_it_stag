<style>

	.pss-wrapper{
		color: #10b2ee;
		padding: 20px;
	}

	.card-title{
        color: #00aded;
    }
</style>

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Professional Bonus</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item"><a href="<?php echo base_url().'admin/plumber/index'; ?>">Plumber Register</a></li>

				<li class="breadcrumb-item active">Professional Bonus</li>

			</ol>

		</div>

	</div>

</div>

<?php 

echo $notification; 

echo isset($menu) ? $menu : '';

?>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="p-3">

				<h4 class="card-title">Professional Bonus for <?php echo $userdata['name'].' '.$userdata['surname']; ?></h4>

				<div class="card bg-white rounded-4 border-0">                    

                     <div class="pss-wrapper">

							<h3>Professional Bonus Score : <span><?php echo $bonus_score ?? '0' ?></span></h3>

                     </div>
                </div>

				<!--Bonus Achivements -->
                <div class="card bg-white rounded-4 border-0">
                        <table class="table table-bordered table-striped datatables fullwidth">
                            <thead>
                                <tr>
                                    <th class="text-center">Achievement</th>
                                    <th class="text-center">Points</th>
                                    <th class="text-center">Achieved</th>                                    
                                </tr>
                            </thead>
                            <tbody>
                              
                            </tbody>
                        </table>
                </div>
			</div>



		</div>

	</div>

</div>
 
<script>

    var pagestatus 	= '<?php echo $pagestatus; ?>';
    var id		 	= '<?php echo $id; ?>';

	$(function(){

		var column	= 	[

            { "data": "achivement" },

            { "data": "points" },

            { "data": "achived" },           

        ];	

		var target = [2];


		var options = {

			url 	: 	'<?php echo base_url()."admin/plumber/index/DTprofessionalbonus"; ?>',

			data 	: 	{ page : 'professionalbonus', archive : pagestatus, id:id},

			columns : 	column,

			target	:	target,

			sort	:	'0'

		};

		

		ajaxdatatables('.datatables', options);
    });

</script>