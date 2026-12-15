<?php
class FieldPerformanceLevels_model extends CI_Model
{
    public function getLevels()
    {
        return $this->db->get('performance_levels')->result_array();
    }

    public function updateLevel($id, $value)
    {
        return $this->db->where('id', $id)->update('performance_levels', [
            'level_value' => $value
        ]);
    }

}
