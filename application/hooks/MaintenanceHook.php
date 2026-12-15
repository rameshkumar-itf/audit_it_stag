<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MaintenanceHook
{
    public function check()
    {
        $CI =& get_instance();
        $CI->config->load('custom', TRUE, TRUE);

        if (!$CI->config->item('maintenance_mode')) {
            return;
        }

        $allowedIps = $CI->config->item('maintenance_allowed_ips');
        if (is_array($allowedIps) && in_array($CI->input->ip_address(), $allowedIps)) {
            return;
        }

        header('HTTP/1.1 503 Service Unavailable');

        $viewPath = APPPATH . 'views/maintenance.php';
        $site_name = $CI->config->item('sitename') ?: 'Audit IT';

        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo '<h1>Under Maintenance</h1><p>We\'ll be back shortly.</p>';
        }

        exit();
    }
}
