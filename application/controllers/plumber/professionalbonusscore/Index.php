<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Index extends CC_Controller

{

	public function __construct()

	{

		parent::__construct();

		$this->load->model('achievements_model');
		$this->load->model('professionalbonus_model');
	}


    public function index() {

        $data = [];

        $currentUser = $this->getUserID();
        
		$this->userbonusachivements(['user_id' => $currentUser]);

        $data['categories'] = $this->achievements_model->getCategoriesWithAchievements();

        $data['unlocked'] = $this->professionalbonus_model->getUserUnlockedAchievements($currentUser);

        $data['total_score'] = $this->professionalbonus_model->getUserTotalScore($currentUser);

        $data['rolling_months'] = $this->getRollingAverage();

        /** new dahboard design 09-04-2026 */
		$data['headertitle'] 			= 'Professional Recognition Credits Page';
		$data['plumber_status_sidebar'] = $this->getPlumberStatus();

        $data['plugins'] = ['datatables', 'dattablesresponsive', 'sweetalert', 'validation', 'knob', 'rating'];

        $data['content'] = $this->load->view('plumbers/plumber/professionalbonusscore/index', $data, true);

        $this->layout($data);
    }




	// public function checkLoginAchievementBonus()
    // {
    //     // $currentUser = $this->session->userdata('user_id');
    //         $currentUser = $this->getUserID();
    //     // print_r($currentUser);exit();
    //     // Get all achievements
    //     $achievements = $this->professional_bonus_score_model->getAchievements();

    //     foreach ($achievements as $achievement) {

    //         // Only check Login Awards
    //         if (stripos($achievement->category_id, '1') !== false) {

    //             $days = $achievement->count;  // dynamic number of login days

    //             // Get plumbers who logged in for required days
    //             $plumbers = $this->professional_bonus_score_model->getEligiblePlumbersByDays($days);

    //             foreach ($plumbers as $plumber) {

    //                 // Check if achievement already exists
    //                 if ($this->professional_bonus_score_model->isBonusExists($plumber->plumber_id, $achievement->id) == 0) {

    //                     // Insert bonus
    //                     $this->professional_bonus_score_model->insertBonus($plumber->plumber_id, $achievement->id);

    //                     // Show alert only for current logged-in user
    //                     if ($plumber->plumber_id == $currentUser) {
    //                         echo "<script>alert('Congratulations! You unlocked the {$days}-Day Login Achievement!');</script>";
    //                     }

    //                 } else {

    //                     // Already achieved → show alert if current user
    //                     if ($plumber->plumber_id == $currentUser) {
    //                         echo "<script>alert('You already unlocked the {$days}-Day Login Achievement.');</script>";
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }


}
