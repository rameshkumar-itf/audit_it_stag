<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Expiry extends CC_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<pre>";

        echo "<h3>Below plumbers are still Active for after expiry</h3>";

        $this->db->select('u.id, u.email, u.status, u.expirydate, u.old_expirydate, u.expiryinvoiceid, u.expirystatus, u.renewal_date, ud.status as users_status');
        $this->db->from('users u, users_detail ud');
        $this->db->where('u.id = ud.user_id');
        $this->db->where('u.type', '3');
        $this->db->where('u.status', '1');
        $this->db->where('DATE(u.expirydate) < CURDATE()');

        $query       = $this->db->get();
        $expiry_user = $query->result_array();

        echo $this->db->last_query();
        echo "<br>Total Plumbers : <strong>" . count($expiry_user) . "</strong>";
        echo "<br><br>";
        print_r($expiry_user);

        die();
    }

    public function trigger_renewal_log()
    {
        echo "<pre>";

        echo "<h3>Below details are last 30 days renewal mail sended plumber</h3>";

        $this->db->select('plumber_id,count(1)');
        $this->db->from('trigger_renewal_log');
        $this->db->where('type', '2');
        $this->db->where('created_at >= date_sub(now(),interval 30 day)');
        $this->db->group_by('plumber_id');
        $this->db->having('count(1) > 3');

        $query = $this->db->get();
        $logs  = $query->result_array();

        echo $this->db->last_query();
        echo "<br>";
        print_r($logs);

        die();
    }

    public function payment()
    {
        echo "<pre>";

        echo "<h3>Below details are plumber renewal was paid, but status is expired</h3>";

        $this->db->select('u.id, u.old_expirydate, u.expirydate, u.renewal_date, u.status AS ActiveStatus, inv.payment_at, inv.created_at');
        $this->db->from('users u, invoice inv');
        $this->db->where('u.id = inv.user_id');
        $this->db->where('u.type', '3');
        $this->db->where('inv.status', '1');
        $this->db->like('inv.description', 'renewal');
        $this->db->where('inv.created_at >= DATE_SUB(NOW(), INTERVAL 150 DAY)');
        $this->db->where('u.expirydate <= inv.created_at');

        $query = $this->db->get();
        $logs  = $query->result_array();

        echo $this->db->last_query();
        echo "<br>";
        print_r($logs);

        die();
    }
}
