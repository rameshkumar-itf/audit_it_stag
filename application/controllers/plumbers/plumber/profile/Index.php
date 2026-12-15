<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Plumber_Model');
	}
	
	public function index()
	{
		$id = $this->getUserID();

        $this->plumberprofile($id, ['roletype' => $this->config->item('roleplumber'), 'pagetype' => 'profile'], ['redirect' => 'plumber/profile/index', '_ajax' => '1']);
	}

	// To upload profile image
    public function upload_profile_image()
    {
        $postData = $this->input->post();
        $user_id  = $postData['user_id'];
        $old_profile_image  = $postData['old_profile_image'];

        if($_FILES["file"]["name"] != '')
        {
			$imageName = explode('.', $_FILES["file"]["name"]);
			$ext  = end($imageName);
			$name = rand(100, 999);
			$profile_image = base64_encode($name).date('hmi').$user_id.'.'.$ext;
			$path = FCPATH.'assets/uploads/plumber/'.$user_id.'/';

			$location = $path . $profile_image;  
			move_uploaded_file($_FILES["file"]["tmp_name"], $location);

			$profileImage['profile_image'] = $profile_image;
			$profileImage['user_id'] = $user_id;
			$profileImageResult = $this->Plumber_Model->updating_billing_details($profileImage);
			/**new for unlink old image 10/01/2023**/
			if ($profileImageResult && $old_profile_image != '') 
			{
				$old_image_path = $path . $old_profile_image;    
				if (file_exists($old_image_path)) 
					unlink($old_image_path);
				
				echo base_url() . 'assets/uploads/plumber/' . $user_id . '/' . $profile_image;
			} 
			else 
				echo "Error: Database update failed.";
			       
			die;
		}
    }
    public function getIDCard()
    {
        $postData = $this->input->post();
        $user_id  = $postData['user_id'];
        $dataCard['user_id']            = $user_id;
        
        $dataCard['designation2']       = $this->config->item('designation3');
        $dataCard['designation22'] 		= $this->config->item('designation3');
        $dataCard['specialisations']    = $this->config->item('specialisations');
        $dataCard['settings']           = $this->Systemsettings_Model->getList('row');
        
        $dataCard['result'] = $this->Plumber_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'usersplumber', 'company']);

        $cardImage = $this->load->view('common/plumber/card_new', (isset($dataCard) ? $dataCard : ''), true) ;
        echo $cardImage; die;
    }
}