<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RestrictedAccess extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		/*if (!$this->session->userdata('userid')) {
            redirect('login'); // Redirect to your login page if not logged in.
        }*/
	}

	public function index()
	{
		echo 'ji';exit;
		if (!$this->session->userdata('userid')) {
            redirect('login'); // Redirect to your login page if not logged in.
        }
	}

}
