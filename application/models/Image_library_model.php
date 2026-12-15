<?php

class Image_library_model extends CC_Model
{

    public function getList($type, $requestdata = [])
    {

        $this->db->select('il.*');

        $this->db->from('image_library il');

        if (isset($requestdata['id']))
            $this->db->where('il.id', $requestdata['id']);

        if (isset($requestdata['reference_type']))
            $this->db->where('il.reference_type', $requestdata['reference_type']);

        if (isset($requestdata['reference_id']))
            $this->db->where('il.reference_id', $requestdata['reference_id']);

        if (isset($requestdata['status']))
            $this->db->where_in('il.status', $requestdata['status']);

        if (isset($requestdata['created_by']))
            $this->db->where('il.created_by', $requestdata['created_by']);

        if (isset($requestdata['limit']))
            $this->db->limit($requestdata['limit']);

        $this->db->order_by('il.id', 'DESC');

        if ($type == 'count') {

            $result = $this->db->count_all_results();

        } else {

            $query = $this->db->get();

            if ($type == 'all')
                $result = $query->result_array();

            elseif ($type == 'row')
                $result = $query->row_array();

        }

        return $result;

    }

    public function action($data)
    {
        $this->db->trans_begin();

        $userid   = $this->getUserID();
        $id       = isset($data['id']) ? $data['id'] : '';
        $datetime = date('Y-m-d H:i:s');

        $request = [
            'updated_at' => $datetime,
            'updated_by' => $userid
        ];

        if (isset($data['reference_type']))
            $request['reference_type'] = $data['reference_type'];

        if (isset($data['reference_id']))
            $request['reference_id'] = $data['reference_id'];

        if (isset($data['file_name']))
            $request['file_name'] = $data['file_name'];

        if (isset($data['original_name']))
            $request['original_name'] = $data['original_name'];

        if (isset($data['file_path']))
            $request['file_path'] = $data['file_path'];

        if (isset($data['mime_type']))
            $request['mime_type'] = $data['mime_type'];

        if (isset($data['file_size']))
            $request['file_size'] = $data['file_size'];

        if (isset($data['status']))
            $request['status'] = $data['status'];

        if ($id == '') {

            $request['created_at'] = $datetime;
            $request['created_by'] = $userid;

            $this->db->insert('image_library', $request);

            $result = $this->db->insert_id();

        } else {

            $this->db->update(
                'image_library',
                $request,
                ['id' => $id]
            );

            $result = $id;
        }

        if ($this->db->trans_status() === FALSE) {

            $this->db->trans_rollback();

            return false;
        }

        $this->db->trans_commit();

        return $result;
    }


    public function remove($data)
    {

        $id = $data['id'];

        $this->db->trans_begin();

        $delete = $this->db->update('image_library',['status'     => 0,'updated_at' => date('Y-m-d H:i:s'),'updated_by' => $this->getUserID()],['id' => $id]);


        if (!$delete || $this->db->trans_status() === FALSE) {

            $this->db->trans_rollback();

            return false;

        } else {

            $this->db->trans_commit();

            return true;

        }

    }

}