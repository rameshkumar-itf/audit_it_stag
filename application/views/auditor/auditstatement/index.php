

<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Audit Statement</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url().'auditor/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Audit Statement</li>

			</ol>

		</div>

	</div>

</div>

<?php echo $notification; ?>


<div class="row adt-sttment--scrollng">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<div class="status_input">
					<label class="mr-2 mb-0" for="auditstatus"><strong>Status:</strong></label>
					<select id="auditstatus" class="form-control form-control-sm" style="width: 200px;">
						<option value="">Any</option>
						<?php 
							foreach ($this->config->item('auditstatus') as $key => $value) {
								 if (in_array($key, [6, 7])) continue; // hide from dropdown
                                echo '<option value="'.$key.'">'.$value.'</option>';
							}
						?>
					</select>
				</div>

				<div class="table-responsive m-t-40">

					<table class="table table-bordered table-striped datatables fullwidth">

						<thead>

							<tr>

								<th>COC Number</th>

								<th>Status</th>

								<th>Plumber</th>

								<th>Phone (Mobile)</th>

								<th>Date Allocated to Auditor</th>

								<th>Refix Due Date</th>

								<th>Refix Complete Date</th>

								<th>Evidence Accepted Date</th>

								<th>Suburb</th>

								<th>Owners Name and Surname</th>

								<th>Owners Tel Number</th>

								<th>Action</th>

								<th class="displaynone">Notification</th>

							</tr>							

						</thead>

					</table>

				</div>



			</div>

		</div>

	</div>

</div>



<script>

	$(function(){

		

		var options = {

			url 	: 	'<?php echo base_url()."auditor/auditstatement/index/DTAuditStatement"; ?>',

			data: function(d) {
    let status = $('#auditstatus').val();

    // If Pending (status=2) is selected, send multiple statuses
    if (status == '2') {
        status = [2, 6, 7]; 
    }

    return $.extend({}, d, {
        page: 'auditorstatement',
        status: status
    });
},

			columns : 	[

							{ "data": "cocno" },

							{ "data": "status" },

							{ "data": "plumber" },

							{ "data": "plumbermobile" },

							{ "data": "allocateddate" },

							{ "data": "refixdate" },

							{ "data": "refixcompletedate" },
							
							{ "data": "evidenceaccepted" },

							{ "data": "suburb" },

							{ "data": "ownername" },

							{ "data": "ownermobile" },

							{ "data": "action" },

							{ "data": "notification" }

						],

			target	:	[10],

			sort	:	'0',

			order 	: 	[[4, 'desc']],

			target1	:	[12],

			visible1:	'0',

			createdrow : createdrow

		};

		

		ajaxdatatables('.datatables', options);
		$('#auditstatus').on('change', function () {
        $('.datatables').DataTable().ajax.reload();
    });


	});

	

	function createdrow(row, data, dataIndex){

		if(data.notification=='2'){

			$(row).addClass('tablestripe');

		}

	}

</script>

