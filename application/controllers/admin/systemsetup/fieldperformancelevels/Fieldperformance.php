<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class fieldperformance extends CC_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('FieldPerformanceLevels_model');
    }

    public function index()
    {
        $pagedata['notification'] = $this->getNotification();
        $pagedata['msggrp'] = $this->config->item('messagegroup');

        // Fetch data from DB
        $pagedata['levels'] = $this->FieldPerformanceLevels_model->getLevels();
        $pagedata['checkpermission'] 		= $this->checkUserPermission('48', '2');

        $data['plugins'] = ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'datepicker'];
        $data['content'] = $this->load->view('admin/systemsetup/fieldperformancelevels/fieldperformancelevels', $pagedata, true);

        $this->layout2($data);
    }

	public function update()
    {
        $ids = $this->input->post('id');
        $values = $this->input->post('level_value');

        // Sort order assumption:
        // 0 = Poor, 1 = SubPar, 2 = Average, 3 = Good, 4 = Exceptional

        if ($values[0] > $values[1]) {
            flash_message('error', 'Poor cannot be greater than SubPar.');
            redirect('admin/systemsetup/fieldperformancelevels/fieldperformance');
        }
        if ($values[1] > $values[2]) {
            flash_message('error', 'SubPar cannot be greater than Average.');
            redirect('admin/systemsetup/fieldperformancelevels/fieldperformance');
        }
        if ($values[2] > $values[3]) {
            flash_message('error', 'Average cannot be greater than Good.');
            redirect('admin/systemsetup/fieldperformancelevels/fieldperformance');
        }
        if ($values[3] > $values[4]) {
            flash_message('error', 'Good cannot be greater than Exceptional.');
            redirect('admin/systemsetup/fieldperformancelevels/fieldperformance');
        }

        // Update all rows
        for ($i = 0; $i < count($ids); $i++) {
            $this->db->where('id', $ids[$i]);
            $this->db->update('performance_levels', [
                'level_value' => $values[$i]
            ]);
        }
        set_flash_message('success', 'Performance levels updated successfully.');
        redirect('admin/systemsetup/fieldperformancelevels/fieldperformance');
    }

}


