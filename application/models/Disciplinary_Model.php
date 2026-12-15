<?php
class Disciplinary_Model extends CC_Model
{

    public function getList($type, $requestdata=[])
    {
        // Filter conditions based on requestdata
        if (isset($requestdata['id'])) {
            $this->db->where('ul.id', $requestdata['id']);
        }
        if (isset($requestdata['status'])) {
            $this->db->where_in('ul.status', $requestdata['status']);
        }

        if (isset($requestdata['user_id'])) {
            $this->db->where_in('ul.user_id', $requestdata['user_id']);
        }

        $this->db->select('ul.*, dl.limitation as user_limitation, u.email, 
        CONCAT(ud.name, " ", ud.surname, " (", up.registration_no, ")") AS registration_noname, 
        ud.name, ud.surname as ud_surname, 
        up.registration_no');
        $this->db->from('users_disciplinary ul');
        $this->db->join('users as u', 'u.id=ul.user_id', 'left');
        $this->db->join('users_detail as ud', 'ud.user_id=ul.user_id', 'left');
        $this->db->join('users_plumber as up', 'up.user_id=ul.user_id', 'left');
        $this->db->join('disciplinary_limitations as dl', 'dl.id=ul.limitation', 'left');


        if (isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])) {
            $column = ['registration_noname',  'up.created_at' ,'up.reason'];
            $this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);
        }

        // Enable search on the concatenated `registration_noname` field
        if (isset($requestdata['search']['value']) && $requestdata['search']['value'] != '') {
            $searchvalue = $requestdata['search']['value'];
            $this->db->group_start();
            $this->db->or_like('registration_noname', $searchvalue);
            $this->db->or_like('reason', $searchvalue);
            $this->db->group_end();
        }

        // Return count or result set based on type
        if ($type == 'count') {
            $result = $this->db->count_all_results();
        } else {
            $query = $this->db->get();
            $result = ($type == 'all') ? $query->result_array() : $query->row_array();
        }

        return $result;
    }


    public function action($data)
    {
        // print_r($data);die;
        $this->db->trans_begin();

        $userid			= 	$this->getUserID();
        $id 			= 	$data['id'];
        $datetime		= 	date('Y-m-d H:i:s');

        if(isset($data['user_id'])) 	$request['user_id'] 		= $data['user_id'];
        if(isset($data['limitation'])) 			$request['limitation'] 			= $data['limitation'];
        if(isset($data['reason'])) 	$request['reason'] 	= $data['reason'];
        if(isset($data['status'])) 		$request['status'] 		= $data['status'];

        if($id==''){
            $request['created_at'] = $datetime;
            $request['created_by'] = $userid;
            $this->db->insert('users_disciplinary', $request);
        }else{
            $request['updated_by'] = $userid;
            $request['modified_at'] = $datetime;
            $this->db->update('users_disciplinary', $request, ['id' => $id]);
        }

        if($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
            return false;
        }
        else
        {
            $this->db->trans_commit();
            return true;
        }
    }

    public function delete($id, $status) 
    {
        // Ensure the $id and $status are not empty
        if (!empty($id) && isset($status)) {
            // Set the condition for the record to be updated
            $this->db->where('id', $id);

            // Prepare the data to update the status
            $request['status'] = $status;  // Use the status passed from the controller

            $request['modified_at'] = date('Y-m-d H:i:s');

            // Perform the update
            $result = $this->db->update('users_disciplinary', $request);

            // Return the result
            return $result;
        } else {
            return false;  // Handle case when ID or status is empty
        }
    }

    // public function get_user_limitations()
    // {
    //     $this->db->select('*')->from('users_disciplinary');        
    //     if(isset($requestdata['user_id']))    $this->db->where_in('user_id', $requestdata['user_id']);
    //     if(isset($requestdata['status']))     $this->db->where_in('status', $requestdata['status']);

    //     if ($type == 'count') {
    //         $result = $this->db->count_all_results();
    //     } else {
    //         $query = $this->db->get();
    //         $result = ($type == 'all') ? $query->result_array() : $query->row_array();
    //     }

    // }



}
