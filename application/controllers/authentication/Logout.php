<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Logout extends CC_Controller

{

	public function __construct()

	{

		parent::__construct();
	}



	public function index()

	{

		$data 		= $this->getUserDetails();

		if ($data == '') {
			$this->Users_Model->actionLogoutLog($this->session->userdata('loginlogid')); /* 27-11-2026 Login log */
		$this->session->unset_userdata(['userid', 'loginlogid']);
			redirect('login');
			return;
		}

		$type 		= $data['type'];



		$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/' . $this->config->item('usertype2')[$data['type']] : '';



		$this->Users_Model->actionLogoutLog($this->session->userdata('loginlogid')); /* 27-11-2026 Login log */
		$this->session->unset_userdata(['userid', 'loginlogid']);

		redirect($redirect);
	}



	public function switchuser()

	{

		$data 		= $this->getUserDetails();

		if ($data == '') {
			$this->Users_Model->actionLogoutLog($this->session->userdata('loginlogid')); /* 27-11-2026 Login log */
		$this->session->unset_userdata(['userid', 'loginlogid']);
			redirect('login');
			return;
		}

		$type 		= $data['type'];



		if ($type == 4) {

			$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/' . $this->config->item('usertype2')['3'] : '';
		} elseif ($type == 3) {

			$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/' . $this->config->item('usertype2')['4'] : '';
		} else {

			$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/' . $this->config->item('usertype2')[$data['type']] : '';
		}



		$this->Users_Model->actionLogoutLog($this->session->userdata('loginlogid')); /* 27-11-2026 Login log */
		$this->session->unset_userdata(['userid', 'loginlogid']);

		redirect($redirect);
	}
}
