<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Audit_Cancellation_Reasons_Model');

        //$this->checkUserPermission('14', '1');
    }

  public function index()
{
    $this->checkUserPermission('51', '1');
    $pagedata['checkpermission'] = $this->checkUserPermission('51', '2');
    $pagedata['notification']   = $this->getNotification();

    // Save / Update
   if ($this->input->post('submit')) {

    $isUpdate = $this->input->post('id') ? true : false;

    $this->Audit_Cancellation_Reasons_Model->action($this->input->post());

    if ($isUpdate) {
        set_flash_message('success', 'Audit cancellation reason updated successfully');
    } else {
        set_flash_message('success', 'Audit cancellation reason added successfully');
    }

    redirect('admin/systemsetup/auditcancelreasons/index'); 
}

    // Edit mode
    if ($this->input->get('id')) {
        $pagedata['result'] = $this->Audit_Cancellation_Reasons_Model->getList('row', [
            'id' => $this->input->get('id')
        ]);
    }

    $data['plugins'] = [
        'datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'
    ];

    $data['content'] = $this->load->view(
        'admin/systemsetup/auditcancelreasons/index',
        $pagedata,
        true
    );

    $this->layout2($data);
}

public function DTAuditReasons()
{
    $post = $this->input->post();

    $total = $this->Audit_Cancellation_Reasons_Model->getList('count', $post);
    $rows  = $this->Audit_Cancellation_Reasons_Model->getList('all', $post);

    foreach ($rows as &$row) {
        $row['status'] = ($row['status'] == '1')
            ? '<span class="text-success">&#10004;</span>'
            : '<span class="text-danger">&#10006;</span>';

        $row['action'] = '
            <a href="?id='.$row['id'].'" class="text-info"><i class="mdi mdi-pencil"></i></a>';
    }

    echo json_encode([
        'draw' => intval($post['draw']),
        'recordsTotal' => $total,
        'recordsFiltered' => $total,
        'data' => $rows
    ]);
}

public function AuditReasonValidation()
{
    echo $this->Audit_Cancellation_Reasons_Model->AuditReasonValidator([
        'id'     => $this->input->post('id'),
        'reason' => $this->input->post('reason')
    ]);
}

public function delete()
{
    $this->Audit_Cancellation_Reasons_Model->softDelete(
        $this->input->post('id')
    );
}


}