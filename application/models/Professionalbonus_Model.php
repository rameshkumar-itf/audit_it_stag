<?php

class Professionalbonus_Model extends CC_Model
{

	public function getData($type, $requestdata=[])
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


		$this->db->order_by('a.id','asc');



		if($type=='count'){

			$result = $this->db->count_all_results();

		}else{

			$query = $this->db->get();

			

			if($type=='all') 		$result = $query->result_array();

			elseif($type=='row') 	$result = $query->row_array();

		}
		

		return $result;

	}

	public function isBonusExists($userId, $achievementId)
	{
		return $this->db
			->where('plumber_id', $userId)
			->where('achievement_id', $achievementId)
			->count_all_results('professional_bonus'); 
	}

	public function insertBonus($userId, $achievementId)
	{
		$data = [
			'plumber_id'        => $userId,
			'achievement_id' 	=> $achievementId,
			'date'     			=> date('Y-m-d H:i:s')
		];

		return $this->db->insert('professional_bonus', $data);
	}

	public function revokeBonus($userId, $achievementId)
	{
		return $this->db
			->where('plumber_id', $userId)
			->where('achievement_id', $achievementId)
			->delete('professional_bonus');
	}

	public function getUserUnlockedAchievements($plumber_id)
	{
		$this->db->select('achievement_id');
		$this->db->from('professional_bonus');
		$this->db->where('plumber_id', $plumber_id);
		return array_column($this->db->get()->result_array(), 'achievement_id');
	}


	public function getUserTotalScore($plumber_id)
	{
		$this->db->select_sum('achievements.score_value', 'total_score');
		$this->db->from('professional_bonus');
		$this->db->join('achievements', 'achievements.id = professional_bonus.achievement_id');
		$this->db->where('professional_bonus.plumber_id', $plumber_id);

		$result = $this->db->get()->row();

		return $result ? ($result->total_score ?? 0) : 0;
	}



	
	
}