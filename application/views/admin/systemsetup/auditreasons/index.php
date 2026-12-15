<?php
$id      = isset($result['id']) ? $result['id'] : '';
$reason  = isset($result['reason']) ? $result['reason'] : set_value('reason');
$status  = isset($result['status']) ? $result['status'] : '1'; // default active
$heading = ($id) ? 'Update' : 'Add';
?>

<div class="row page-titles">
    <div class="col-md-5 align-self-center">
        <h4 class="text-themecolor">Audit Cancellation Reasons</h4>
    </div>
    <div class="col-md-7 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="<?= base_url('admin/dashboard'); ?>">Home</a>
                </li>
                <li class="breadcrumb-item active">
                    Audit Cancellation Reasons
                </li>
            </ol>
        </div>
    </div>
</div>

<?= $notification ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <?php if ($checkpermission) { ?>
                <form class="form" method="post" autocomplete="off">

                    <div class="form-group">
                        <label>Cancellation Reason <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control"
                               name="reason"
                               id="reason"
                               value="<?= $reason ?>"
                               placeholder="Enter Cancellation Reason">
                    </div>

                    <div class="row">

						<div class="col-md-6">

							<div class="custom-control custom-checkbox mr-sm-2 mb-3 pt-2">

                        <label class="d-flex align-items-center">
                            <input type="checkbox"
                                   name="status"
                                   <?php if($status=='1') echo 'checked'; ?> value="1" checked>

                            <span class="ml-2">Active</span>
                        </label>
                    </div>

						</div>

						<div class="col-md-6 text-right">

                    <input type="hidden" name="id" id="DBid" value="<?= $id ?>">

                    <button type="submit"
                            name="submit"
                            value="submit"
                            class="btn btn-primary">
                        <?= $heading ?> Reason
                    </button>
					</div>
					</div>

                </form>
                <?php } ?>

                <hr>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped datatables fullwidth">
                        <thead>
                            <tr>
                                <th>Reason</th>
                                <th width="80">Status</th>
                                <th width="120">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
$(function(){

    /* Datatable */
    ajaxdatatables('.datatables', {
        url : "<?= base_url('admin/systemsetup/auditcancelreasons/index/DTAuditReasons') ?>",
        columns : [
            { data : "reason" },
            { data : "status", className : "text-center" },
            { data : "action", orderable:false }
        ]
    });

    /* Form Validation */
    validation(
        '.form',
        {
            reason : {
                required : true,
                remote : {
                    url  : "<?= base_url('admin/systemsetup/auditcancelreasons/index/AuditReasonValidation') ?>",
                    type : "post",
                    async: false, 
                    data : {
                        reason : function () {
                            return $('#reason').val();
                        },
                        id : function () {
                            return $('#DBid').val();
                        }
                    }
                }
            }
        },
        {
            reason : {
                required : "Cancellation Reason field is required.",
                remote   : "Cancellation Reason already exists."
            }
        }
    );

});

/* Soft Delete */
$(document).on('click', '.delete', function(){
    sweetalert(
        "<?= base_url('admin/systemsetup/auditreasons/index/delete') ?>",
        '<input type="hidden" name="id" value="'+$(this).data('id')+'">'
    );
});
</script>
