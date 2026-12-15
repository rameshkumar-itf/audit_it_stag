<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
	}
	
	public function index()
	{
		$id = $this->getUserID();
		$this->companyprofile($id, ['roletype' => $this->config->item('rolecompany'), 'pagetype' => 'companyprofile'], ['redirect' => 'company/profile/index']);
	}


	public function updateDeclaration(){
    	$post = $this->input->post();

    	$data = [
    		'declarationdate' => $post['declarationdate'],
    	];

    	$query = $this->db->update('users_company', $data, ['id' => $post['userscompanyid']]);

    	echo "1";
    }
	
}
