<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Index extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Achievements_model');

        //$this->checkUserPermission('14', '1');
    }

   public function index()
    {
        $result = $this->Achievements_model->getData('all');

        if ($result) {
            $pagedata['result'] = $result;
        } else {
            set_flash_message('error', 'No Record Found.');
            redirect('admin/systemsetup/professionalbonusbadges/index');
        }

        if ($this->input->post()) {

            $idArr    = $this->input->post('id');
            $valueArr = $this->input->post('score_value');

            if (!empty($idArr) && !empty($valueArr)) {

                foreach ($idArr as $key => $id) {

                    $score_value = isset($valueArr[$key]) ? $valueArr[$key] : null;

                    if ($score_value !== null) {

                        $updateData = [
                            'id'              => $id,
                            'score_value'      => $score_value ?? 0
                        ];

                        $this->Achievements_model->action($updateData);
                    }
                }

                set_flash_message('success', 'Professional Bonus Badges updated successfully.');

            } else {
                set_flash_message('error', 'Invalid data submitted.');
            }

            redirect('admin/systemsetup/professionalbonusbadges/index');
        }

        // Page setup
        $pagedata['checkpermission'] = $this->checkUserPermission('49', '4');
        $pagedata['notification']    = $this->getNotification();
        $pagedata['rolling_months']  = $this->getRollingAverage();

        $data['plugins'] = [
            'datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'
        ];

        $data['content'] = $this->load->view(
            'admin/systemsetup/professionalbonusbadges/index',
            (isset($pagedata) ? $pagedata : ''),
            true
        );

        $this->layout2($data);
    }


}
