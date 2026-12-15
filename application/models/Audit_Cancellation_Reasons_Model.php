<?php

class Audit_Cancellation_Reasons_Model extends CC_Model
{
    /* =======================
       LIST / DATATABLES
       ======================= */
    public function getList($type, $requestdata = [])
    {
        $this->db->select('*');
        $this->db->from('audit_cancellation_reasons');

        if (isset($requestdata['id'])) {
            $this->db->where('id', $requestdata['id']);
        }

        if (isset($requestdata['status'])) {
            $this->db->where_in('status', $requestdata['status']);
        }

        if ($type !== 'count' && isset($requestdata['start'], $requestdata['length'])) {
            $this->db->limit($requestdata['length'], $requestdata['start']);
        }

        if (isset($requestdata['order'][0])) {
            $columns = ['reason', 'status'];
            $this->db->order_by(
                $columns[$requestdata['order'][0]['column']],
                $requestdata['order'][0]['dir']
            );
        }

        if (!empty($requestdata['search']['value'])) {
            $this->db->group_start();
            $this->db->like('reason', $requestdata['search']['value']);
            $this->db->or_like('status', $requestdata['search']['value']);
            $this->db->group_end();
        }

        if ($type === 'count') {
            return $this->db->count_all_results();
        }

        $query = $this->db->get();
        return ($type === 'row') ? $query->row_array() : $query->result_array();
    }

    public function action($data)
    {
        $userid   = $this->getUserID();
        $datetime = date('Y-m-d H:i:s');

        $request = [
            'reason'     => $data['reason'],
           'status'     => (isset($data['status'])) ? $data['status'] : '0',
            'updated_at' => $datetime,
            'updated_by' => $userid
        ];

        if ($data['id'] == '') {
            $request['created_at'] = $datetime;
            $request['created_by'] = $userid;
            $this->db->insert('audit_cancellation_reasons', $request);
        } else {
            $this->db->update('audit_cancellation_reasons', $request, ['id' => $data['id']]);
        }

        return true;
    }

    public function changestatus($data)
    {
        return $this->db->update(
            'audit_cancellation_reasons',
            ['status' => $data['status']],
            ['id' => $data['id']]
        );
    }

    public function AuditReasonValidator($data)
    {
        $this->db->where('reason', $data['reason']);
        if ($data['id'] != '') {
            $this->db->where('id !=', $data['id']);
        }

        $query = $this->db->get('audit_cancellation_reasons');

        return ($query->num_rows() > 0) ? 'false' : 'true';
    }
}


