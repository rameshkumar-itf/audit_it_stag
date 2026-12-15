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
        
		//To get the view page
		$data['plugins']            = ['validation'];
		$profileDetails['customview'] 	   = $this->load->view('common/custom',  '', true);
		// To get the plumber profile page details
		$result = $this->Plumber_Model->getList('row', ['id' => $id, 'type' => '3', 'status' => ['0','1', '2']], ['users', 'usersdetail', 'usersplumber', 'usersskills', 'company', 'physicaladdress', 'postaladdress', 'billingaddress','documentsletters', 'city']);
        if(empty($result)){
            redirect($this->rootDir.'plumber/profile/index'); 
        }
        $pagedata['notification']          =   $this->getNotification();
		$profileDetails['profileDetails']  = $result;
		$profileDetails['specialisations'] = $this->config->item('specialisations');
		$profileDetails['company'] 		   = $this->getCompanyList();
        $profileDetails['qualificationroute'] = $this->getQualificationRouteList();
        $profileDetails['province']        = $this->getProvinceList();
        $profileDetails['city']            = $this->getCityList();
        $profileDetails['suburb']          = $this->getSuburbList();
        $profileDetails['qualificationtype']      = $this->config->item('qualificationtype');


        $profileDetails['roletype']        = $this->config->item('roleplumber');

        $userid                            = (isset($result['id']) && $result['id'] > 0) ? $result['id'] : '';
        $profileDetails['card']            = $this->plumbercard($userid);


        $dataCard['user_id']               = $id;
        $dataCard['company']               = $this->getCompanyList();
        $dataCard['designation22']         = $this->config->item('designation3');
        $dataCard['specialisations']       = $this->config->item('specialisations');
        $profileDetails['deliverycard']    = $this->config->item('deliverycard');
        $profileDetails['yesno']                 = $this->config->item('yesno');
        $dataCard['settings']              = $this->Systemsettings_Model->getList('row');
        
        $dataCard['result']                = $this->Plumber_Model->getList('row', ['id' => $id], ['users', 'usersdetail', 'usersplumber', 'company']);

        //echo '<pre>';print_r($result);exit;

        $profileDetails['cardImage']       = $this->load->view('common/plumber/card', (isset($dataCard) ? $dataCard : ''), true) ;

        $data['plugins']                   = ['validation','datepicker','inputmask','select2','sweetalert','lightbox'];
		$data['content'] 	               = $this->load->view($this->rootDir.'plumber/profile/index', $profileDetails, true);
		$this->layout($data);

		//$this->plumberprofile($id, ['roletype' => $this->config->item('roleplumber'), 'pagetype' => 'profile'], ['redirect' => 'plumbers/plumber/profile/index']);
	}



	// To get the province List for autocomplete
	public function autocomplete_province_list()
    {
        $postData = $this->input->post();
        $search   = (isset($postData['search']) && $postData['search'] !='') ? $postData['search'] : '';
        $result   = $this->Managearea_Model->getListProvince('all', ['status' => ['1'], 'search' => $search]);      
        echo json_encode($result);
    }
    // To get the city List for autocomplete
	public function autocomplete_city_list()
    {
        $postData = $this->input->post();
        $search   = (isset($postData['search']) && $postData['search'] !='') ? $postData['search'] : '';
        $province_id = (isset($postData['province_id']) && $postData['province_id'] !='') ? $postData['province_id'] : '';
        $result   = $this->Managearea_Model->getListCity('all', ['status' => '1', 'provinceid' => $province_id, 'city_search' => $search]);


        echo json_encode($result);
    }
    // To get the autocomplete_suburb_list for autocomplete
    public function autocomplete_suburb_list()
    {
        $postData = $this->input->post();
        $search   = (isset($postData['search']) && $postData['search'] !='') ? $postData['search'] : '';
        $province_id = (isset($postData['province_id']) && $postData['province_id'] !='') ? $postData['province_id'] : '';
        $city_id  = (isset($postData['city_id']) && $postData['city_id'] !='') ? $postData['city_id'] : '';
        $result   = $this->Managearea_Model->getListSuburb('all', ['status' => '1', 'provinceid' => $province_id, 'cityid' => $city_id, 'search' => $search]);

        echo json_encode($result);
    }
    // To update the address details
    public function updating_address_details()
    {	
    	$postData = $this->input->post();
    	// Updating physical address
    	$physical_address['id'] = $postData['physical_addr_id'];
    	$physical_address['user_id'] = $postData['user_id'];
    	$physical_address['address'] = $postData['physical_address'];
    	$physical_address['province'] = $postData['physical_province_id'];
    	$physical_address['city'] = $postData['physical_city_id'];
    	$physical_address['suburb'] = $postData['physical_suburb_id'];
    	$updatePhysicalResult = $this->Plumber_Model->update_plumber_address($physical_address);
    	// Updating postal address
    	$postal_address['id'] = $postData['postal_addr_id'];
    	$postal_address['user_id'] = $postData['user_id'];
    	$postal_address['address'] = $postData['postal_address'];
    	$postal_address['province'] = $postData['postal_province_id'];
    	$postal_address['city'] = $postData['postal_city_id'];
    	$postal_address['suburb'] = $postData['postal_suburb_id'];
    	$postal_address['postal_code'] = $postData['postal_postalcode'];

    	$updatePostalResult = $this->Plumber_Model->update_plumber_address($postal_address);
    	return $updatePostalResult;

    }
     // To update the billing  details
    public function updating_billing_address_details()
    {	
    	$postData = $this->input->post();
    	// Updating billing address
    	$billing_address['id'] = $postData['billing_addr_id'];
    	$billing_address['user_id'] = $postData['user_id'];
    	$billing_address['address'] = $postData['billing_address'];
    	$billing_address['province'] = $postData['billing_province_id'];
    	$billing_address['city'] = $postData['billing_city_id'];
    	$billing_address['suburb'] = $postData['billing_suburb_id'];
        $billing_address['postal_code'] = $postData['billing_postalcode'];
    	$updatebillingResult = $this->Plumber_Model->update_plumber_address($billing_address);

        
    	return $updatebillingResult;

    }
    // To updating billing details
    public function updating_billing_details()
    {
    	$postData = $this->input->post();
    	$billing_address['company_name'] = $postData['billing_name'];
    	$billing_address['user_id'] = $postData['user_id'];
    	$billing_address['billing_email'] = $postData['billing_email'];
    	$billing_address['vat_no'] = $postData['billing_vat_no'];
    	$billing_address['reg_no'] = $postData['billing_reg_no'];
    	$billing_address['billing_contact'] = $postData['billing_contact_no'];
    	$updatebillingResult = $this->Plumber_Model->updating_billing_details($billing_address);
    
    	return $updatebillingResult;

    }
    // Updating the contact details
    public function updating_contact_details()
    {
        $postData = $this->input->post();
        $contact_details['user_id'] = $postData['user_id'];
        //$contact_details['mobile_phone'] = $postData['plumber_mobilephone'];
        $contact_details['home_phone'] = $postData['plumber_homephone'];
        $contact_details['work_phone'] = $postData['plumber_workphone'];
        $contact_details['email2'] = $postData['plumber_alternative_email'];
        $contact_details['mobile_phone2'] = $postData['plumber_alternative_phone'];
        $updateContactResult = $this->Plumber_Model->updating_contact_details($contact_details);
    
        return $updateContactResult;

    }
    // update delivery card 
    // Updating the contact details
    public function update_delivery_card_details()
    {
        $postData = $this->input->post();
        $delivery_card['user_id'] = $postData['user_id'];
        $delivery_card['registration_card'] = $postData['registration_card'];
        $delivery_card['delivery_card'] = $postData['delivery_card'];
        
        $updateContactResult = $this->Plumber_Model->updating_delivery_details($delivery_card);

        
        return $updateContactResult;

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
        if ($profileImageResult && $old_profile_image != '') {
            $old_image_path = $path . $old_profile_image;    
            if (file_exists($old_image_path)) {
                  if (unlink($old_image_path)) {
                    } else {
                            }
            } 
            echo base_url() . 'assets/uploads/plumber/' . $user_id . '/' . $profile_image;
        } else {
            // Database update failed
            echo "Error: Database update failed.";
        }
       // if($profileImageResult && $old_profile_image != '')
        // {
        //      unlink($path.$old_profile_image);
        // }
        
        //  echo base_url().'assets/uploads/plumber/'.$user_id.'/'.$profile_image;
         die;
        }
    }
    public function getIDCard()
    {
        $postData = $this->input->post();
        $user_id  = $postData['user_id'];
        $dataCard['user_id']            = $user_id;
        
        $dataCard['designation2']       = $this->config->item('designation3');
        $dataCard['specialisations']    = $this->config->item('specialisations');
        $dataCard['settings']           = $this->Systemsettings_Model->getList('row');
        
        $dataCard['result'] = $this->Plumber_Model->getList('row', ['id' => $user_id], ['users', 'usersdetail', 'usersplumber', 'company']);
        $cardImage = $this->load->view('common/plumber/card_new', (isset($dataCard) ? $dataCard : ''), true) ;

        
        echo $cardImage; die;
    }

}
