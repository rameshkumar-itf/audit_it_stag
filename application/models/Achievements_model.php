<?php



class achievements_model extends CC_Model

{

	public function getData($type, $requestdata=[],$order = 'desc')
	{    

		$this->db->select('a.*, ac.category_name category');

		$this->db->from('achievements a');

		$this->db->join('achievements_category ac', 'a.category_id=ac.id', 'left');

		

		if(isset($requestdata['id'])) 		$this->db->where('a.id', $requestdata['id']);	

		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = $requestdata['search']['value'];			

			$this->db->group_start();
			$this->db->like('a.credit_type', $searchvalue, 'both');
			$this->db->or_like('a.score_value', $searchvalue, 'both');		

			$this->db->group_end();
		}

		if(isset($requestdata['order']['0']['column']) && $requestdata['order']['0']['column']!='' && isset($requestdata['order']['0']['dir']) && $requestdata['order']['0']['dir']!=''){
				

				$column = ['a.credit_type', 'a.score_value'];
				
				$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

		}

		if($type !=='count' && isset($requestdata['start']) && isset($requestdata['length'])){
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}


		$this->db->order_by('a.id',$order);



		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}
		

		return $result;

	}

	public function action($requestdata)
	{

	    return $this->db->where('id', $requestdata['id'])
		      ->update('achievements', ['score_value' => $requestdata['score_value']]);

		
	}


	public function getCategoriesWithAchievements()
    {
        // Get all categories
        $this->db->select('id, category_name');
        $categories = $this->db->get('achievements_category')->result_array();

        foreach ($categories as &$cat) {

            // Get all achievements under this category
            $this->db->where('category_id', $cat['id']);
            $achievements = $this->db->get('achievements')->result_array();

            $cat['achievements'] = $achievements; // Attach achievements to category
        }

        return $categories;
    }

}