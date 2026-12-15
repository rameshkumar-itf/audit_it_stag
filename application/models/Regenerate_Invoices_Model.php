<?php
class Regenerate_Invoices_Model extends CC_Model
{
    public function getInvoiceList($type, $requestdata = [])
    {
        $this->db->select('inv.*,ud.name name, ud.surname surname, ud.company company_name,u.type,');
        $this->db->from('invoice inv');
        $this->db->join('users as u', 'u.id=inv.user_id', 'left');
        $this->db->join('users_detail as ud', 'ud.user_id=inv.user_id', 'left');

        // $this->db->where('inv.inv_type !=','5');

        if (isset($requestdata['invstatus'])) {
            $this->db->where_in('inv.status', $requestdata['invstatus']);
        }

        if (isset($requestdata['id'])) {
            $this->db->where('inv.inv_id', $requestdata['id']);
        }

        if (isset($requestdata['user_id'])) {
            $this->db->where('inv.user_id', $requestdata['user_id']);
        }

        if (isset($requestdata['type'])) {
            $this->db->where_in('u.type', $requestdata['type']);
        }

        if (isset($requestdata['inv_type'])) {
            $this->db->where('inv.inv_type', $requestdata['inv_type']);
        }

        if (isset($requestdata['searchname']) && $requestdata['searchname'] != '') {
            $this->db->group_start();
            $this->db->like('ud.name', $requestdata['searchname']);
            $this->db->or_like('ud.surname', $requestdata['searchname']);
            $this->db->group_end();
        }

        if (isset($requestdata['start_invoice_range']) && $requestdata['start_invoice_range'] != '') {
            $this->db->where('inv.inv_id >=', $requestdata['start_invoice_range']);
        }

        if (isset($requestdata['end_invoice_range']) && $requestdata['end_invoice_range'] != '') {
            $this->db->where('inv.inv_id <=', $requestdata['end_invoice_range']);
        }

        if (isset($requestdata['start_date_range']) && $requestdata['start_date_range'] != '') {
            $this->db->where('DATE(inv.created_at) >=', date('Y-m-d', strtotime($requestdata['start_date_range'])));
        }

        if (isset($requestdata['end_date_range']) && $requestdata['end_date_range'] != '') {
            $this->db->where('DATE(inv.created_at) <=', date('Y-m-d', strtotime($requestdata['end_date_range'])));
        }

        if (isset($requestdata['Renewal'])) {
            $this->db->group_start();
            $this->db->where('inv.inv_type', '2');
            $this->db->or_where('inv.inv_type', '3');
            $this->db->or_where('inv.inv_type', '4');
            $this->db->group_end();

            /** added on 14-05-2026 start*/
            $this->db->where('inv.order_status !=','2');
            /** added on 14-05-2026 end*/
        }

        if (isset($requestdata['Registration'])) {
            $this->db->where('inv.inv_type', '5');
        }

        if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
            $this->db->limit($requestdata['length'], $requestdata['start']);
        }
        if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
            $column = ['', 'inv.inv_id', 'inv.created_at', 'ud.name', 'inv.description', 'inv.total_cost'];
            $this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
        }
        if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
            $searchvalue = trim($requestdata['search']['value']);
            $this->db->group_start();
            $this->db->like('inv.inv_id', $searchvalue);
            $this->db->or_like('inv.description', $searchvalue);
            $this->db->or_like('inv.invoice_no', $searchvalue);
            // $this->db->or_like('inv.invoice_date', $searchvalue);
            $this->db->or_like('inv.created_at', $searchvalue);
            $this->db->or_like('inv.total_cost', $searchvalue);
            $this->db->or_like('inv.internal_inv', $searchvalue);
            $this->db->group_end();
            /** added on 14-05-2026 start*/
            $this->db->where('inv.order_status !=','2');
            /** added on 14-05-2026 end*/
        }

        // $this->db->group_by('u.id');

        if ($type == 'count') {
            $result = $this->db->count_all_results();
        } else {
            $query = $this->db->get();
            // echo $this->db->last_query();exit();

            if ($type == 'all') {
                $result = $query->result_array();
            } elseif ($type == 'row') {
                $result = $query->row_array();
            }
        }
        return $result;
    }

    public function getLog($type, $requestdata = [])
    {
        $this->db->select('log.*,ud.name name, ud.surname surname, ud.company_name company_name,');
        $this->db->from('regenerateinvoices_log log');
        $this->db->join('users as u', 'u.id=log.admin_id', 'left');
        $this->db->join('users_detail as ud', 'ud.user_id=log.admin_id', 'left');

        if (isset($requestdata['searchname']) && $requestdata['searchname'] != '') {
            $this->db->group_start();
            $this->db->like('ud.name', $requestdata['searchname']);
            $this->db->or_like('ud.surname', $requestdata['searchname']);
            $this->db->group_end();
        }

        if ($type !== 'count' && isset($requestdata['start']) && isset($requestdata['length'])) {
            $this->db->limit($requestdata['length'], $requestdata['start']);
        }

        if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
            $column = ['ud.name', 'log.created_at', 'log.invoice_id'];
            $this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
        }

        if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
            $searchvalue = trim($requestdata['search']['value']);
            $this->db->group_start();
            $this->db->like('ud.name', $searchvalue);
            $this->db->or_like('log.created_at', $searchvalue);
            $this->db->or_like('log.invoice_id', $searchvalue);
            $this->db->group_end();
        }

        if ($type == 'count') {
            $result = $this->db->count_all_results();
        } else {
            $query = $this->db->get();

            if ($type == 'all') {
                $result = $query->result_array();
            } elseif ($type == 'row') {
                $result = $query->row_array();
            }
        }
        return $result;
    }
}
