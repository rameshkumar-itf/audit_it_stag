<div class="row page-titles">

  <div class="col-md-5 align-self-center">

    <h4 class="text-themecolor">Resellers List</h4>

  </div>

  <div class="col-md-7 align-self-center text-right">

    <div class="d-flex justify-content-end align-items-center">

      <ol class="breadcrumb">

        <li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>

        <li class="breadcrumb-item active">Resellers List</li>

      </ol>

    </div>

  </div>

</div>



<?php echo $notification; ?>


<div class="row">

  <div class="col-12">

    <div class="card">

      <div class="card-body">

        <form class="mt-4 form " id="searchForm" action="" method="post">

          <div class="row">


            <div class="col-md-6">

              <div class="form-group">

                <label>Province:</label>

                <?php

                echo form_dropdown('province', $province, "", ['id' => 'province1', 'class' => 'form-control']);

                ?>

              </div>

            </div>



            <div class="col-md-6">

              <div class="form-group">
                <label>City:</label>

                <?php

                echo form_dropdown('city', [], "", ['id' => 'city1', 'class' => 'form-control']);

                ?>

              </div>

            </div>

          </div>


          <div class="row">

            <div class="col-md-6">
              <div class="form-group">

                <label>Suburb:</label>

                <?php

                echo form_dropdown('suburb', [], "", ['id' => 'suburb1', 'class' => 'form-control']);

                ?>

              </div>

            </div>


            <div class="col-md-6">
              <div class="form-group">
                <label>Company:</label>

                <?php
                echo form_dropdown('company_details', $company, '', ['id' => 'company_details', 'class' => 'form-control']);
                ?>

              </div>
            </div>

          </div>


          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Email:</label>
                <input type="text" class="form-control" id="email_id" name="email_id" value="">

              </div>
            </div>

            <div class="col-md-6 col-md-6 d-flex justify-content-end align-items-end">

              <button type="button" name="submit" value="submit" class="btn btn-primary reset">Reset</button>
              <button type="button" name="submit" value="submit" class="btn btn-primary search">Search</button>
            </div>

          </div>

        </form>

        <div class="table-responsive m-t-40">

          <table class="table table-bordered table-striped datatables fullwidth">

            <thead>

              <tr>

                <th class="displaynone">ID</th>

                <th>Reseller Name</th>

                <th>Email Address</th>

                <th>Contact Number</th>

                <th>Stock Count</br> (Unallocated)</th>

                <th></th>

              </tr>

            </thead>

          </table>

        </div>


        <div class="col-md-12 text-right">

          <button type="button" name="submit" value="submit"
            onclick="window.location.href='<?php echo base_url() . 'admin/resellers/index/action'; ?>';"
            class="btn btn-primary">Add New</button>

        </div>



      </div>

    </div>

  </div>

</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script type="text/javascript">

document.addEventListener('DOMContentLoaded', function () {
    // Add event listener to the reset button
    document.querySelector('.reset').addEventListener('click', function () {
      // Reset form inputs
      document.getElementById('searchForm').reset();

      // Reset Select2 dropdowns (if you're using Select2 for dropdowns)
      $('#province1').val(null).trigger('change');
      $('#city1').val(null).trigger('change');
      $('#suburb1').val(null).trigger('change');
      $('#company_details').val(null).trigger('change');
      $('#email_id').val(null).trigger('change');

			datatable(1);
    });
  });

  $(function () {


    select2('#province1, #city1, #suburb1 ,#company_details');
    var city   = '<?php echo is_array($city1) ? json_encode($city1, JSON_HEX_APOS | JSON_HEX_QUOT) : addslashes($city1); ?>';
    var suburb = '<?php echo is_array($suburb1) ? json_encode($suburb1, JSON_HEX_APOS | JSON_HEX_QUOT) : addslashes($suburb1); ?>';
    citysuburb(['#province1', '#city1', '#suburb1'], [city, suburb]);



    datepicker('.dob');

    datatable();


  });

  $('.search').on('click', function () {

    datatable(1);

  });



  function datatable(destroy = 0) {

    var selectedText           = $('#company_details option:selected').text();
    var search_company_details = selectedText !== 'Select Company' ? selectedText : '';


    var options = {

      url: '<?php echo base_url() . "admin/resellers/index/DTResellers"; ?>',
      data: { customsearch: 'resellersearch', search_email: $('#email_id').val(), search_suburb: $('#suburb1').val(), search_province: $('#province1').val(), search_city: $('#city1').val(), search_company_details: search_company_details },
      destroy: destroy,
      columns: [

        { "data": "id" },

        { "data": "name" },

        { "data": "email" },

        { "data": "contactnumber" },

        { "data": "stockcount" },

        { "data": "action" }

      ],

      target: [5],

      sort: '0',

      target1: [0],

      visible1: '0',

      order: [[0, 'desc']]

    };



    ajaxdatatables('.datatables', options);

  }






</script>