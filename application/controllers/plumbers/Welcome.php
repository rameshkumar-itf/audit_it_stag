<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();		
	}
	
	public function index()
	{
		/*$data['content'] = 'Welcome';
		$this->layout($data);*/

		$data = [];		
		$data['sidebar']	= $this->load->view('common/template/sidebar', $data, true);
		$data['page']		= '';
		$this->load->view('common/template/layout', $data);
	}
}
