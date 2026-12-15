<?php
defined('BASEPATH') or exit('No direct script access allowed');

/* PSAN demo 12-11-2026: the demo prototype in a full-screen iframe for logged-in plumbers.
 * The demo is not part of this application: the web server proxies $config['psan_demo_url'] (/plumber-demo/) to it. */
class Index extends CC_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		/* Same access as the other plumber pages: not logged in -> login page, other user types -> their own area */
		$this->middleware();

		$pagedata['demo_url'] 		= (string) $this->config->item('psan_demo_url');
		$pagedata['fallback_url'] 	= base_url() . 'plumber/dashboard/index';

		$this->load->view('plumbers/plumber/psandemo/index', $pagedata);
	}
}
