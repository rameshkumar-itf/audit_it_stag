<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('Plumber_Model');
		
	}

    public function index()
	{
		$userid 					= $this->getUserID();
		$userdata					= $this->getUserDetails();
		$userdata1					= $this->Plumber_Model->getList('row', ['id' => $userid], ['users', 'usersdetail', 'usersplumber']);
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['userid']			= $userid;
		$pagedata['userdata']		= $userdata;
		$pagedata['userdata1']		= $userdata1;
		$pagedata['username']		= $userdata1;		

	    $pagedata['headertitle'] 			= 'Learning Hub';
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();
        $data['page']               = "learninghub";
		$data['plugins']			= [''];
		$data['content'] 			= $this->load->view('plumbers/plumber/learninghub/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout($data);
	}
	
     public function completePsanCourse()
    {
        // Get logged-in plumber ID
		$userid 					= $this->getUserID();

        if (!$userid) {
            return $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => false,
                    'message' => 'Unauthorized access.'
                ]));
        }

        // Update PSAN permission
        $this->db->where('user_id', $userid);
        $this->db->update('users_plumber', [
            'allow_psan' => '1'
        ]);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => true,
                'message' => 'PSAN features unlocked successfully.'
            ]));
    }

}
