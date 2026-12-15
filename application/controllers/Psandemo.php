<?php
defined('BASEPATH') or exit('No direct script access allowed');

/* PSAN demo 13-11-2026: public page /psandemo, the demo prototype in a full-screen iframe.
 * Open to anyone with the link, no login. It extends CI_Controller (not CC_Controller) and is outside /plumber/,
 * so the plumber-area login rules do not apply. Plumbers also reach it from the sidebar and the PSAN Documents page.
 * The demo is not part of this application: the address comes from $config['psan_demo_url'] (custom.php). */
class Psandemo extends CI_Controller
{
	public function index()
	{
		/* custom.php is autoloaded (config/autoload.php) */
		$pagedata['demo_url'] 		= (string) $this->config->item('psan_demo_url');
		/* Back with no earlier page on this site: the site home page (works with or without a login) */
		$pagedata['fallback_url'] 	= base_url();

		$this->load->view('plumbers/plumber/psandemo/index', $pagedata);
	}
}
