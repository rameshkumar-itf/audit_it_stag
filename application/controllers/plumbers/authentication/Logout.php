<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logout extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
	}
	
	public function index()
	{
		$data 		= $this->getUserDetails();
		$type 		= $data['type'];
		
		$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/'.(($this->config->item('usertype2')[$data['type']]=='plumber') ? 'plumbers':$this->config->item('usertype2')[$data['type']]) : '';
		
		$this->session->unset_userdata('userid');
		redirect($redirect); 
	}

	public function switchuser()
	{
		$data 		= $this->getUserDetails();
		$type 		= $data['type'];

		if ($type==4) {
			$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/'.$this->config->item('usertype2')['3'] : '';
		}elseif($type==3){
			$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/'.$this->config->item('usertype2')['4'] : '';
		}else{
			$redirect 	= ($this->config->item('usertype2')[$data['type']]) ? 'login/'.$this->config->item('usertype2')[$data['type']] : '';
		}
		
		$this->session->unset_userdata('userid');
		redirect($redirect); 
	}
}
