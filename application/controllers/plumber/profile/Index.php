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

	public function DTSkills()
{
    $userid = $this->getUserID();
    $post   = $this->input->post();

    // Get data
    $result = $this->Plumber_Model->getList(
        'row',
        ['id' => $userid, 'type' => '3', 'status' => ['0', '1', '2']],
        ['users', 'usersdetail', 'usersplumber', 'usersskills']
    );

    $totalrecord = [];

    if(isset($result['skills']) && $result['skills'] != '')
    {
        $skills = array_filter(explode('@-@', $result['skills']));

        foreach($skills as $skillset)
        {
            $skill = explode('@@@', $skillset);

            // Qualification Type mapping
            $qualificationType = '';
            if(isset($skill[4]) && $skill[4] != ''){
                $qualificationType = isset($this->config->item('qualificationtype')[$skill[4]])
                    ? $this->config->item('qualificationtype')[$skill[4]]
                    : $skill[4];
            }

            $totalrecord[] = [
                'cocno'  => $skill[3] ?? '',
                'route'  => $skill[8] ?? '',
                'type'   => $qualificationType,
                'date'   => !empty($skill[2]) ? date('d/m/Y', strtotime($skill[2])) : '-',
                'action' => '
                    <div class="table-action">
                        <span class="view_skill btn btn-outline-secondary btn-sm"
                              data-content="'.$skillset.'"
                              data-item="'.($skill[0] ?? '').'">
                              View Qualification
                        </span>
                    </div>
                '
            ];
        }
    }

    // 🔹 SEARCH
    if(!empty($post['search']['value']))
    {
        $search = strtolower($post['search']['value']);

        $totalrecord = array_filter($totalrecord, function($row) use ($search){
            return (
                strpos(strtolower($row['cocno']), $search) !== false ||
                strpos(strtolower($row['route']), $search) !== false ||
                strpos(strtolower($row['type']), $search) !== false ||
                strpos(strtolower($row['date']), $search) !== false
            );
        });
    }

    // 🔹 SORTING (SERVER SIDE)
    $orderColumn = $post['order'][0]['column'] ?? 0;
    $orderDir    = $post['order'][0]['dir'] ?? 'asc';

    $columns = [
        0 => 'cocno',
        1 => 'route',
        2 => 'type',
        3 => 'date'
    ];

    if(isset($columns[$orderColumn])) {

        usort($totalrecord, function($a, $b) use ($columns, $orderColumn, $orderDir) {

            $key = $columns[$orderColumn];

            $valA = $a[$key] ?? '';
            $valB = $b[$key] ?? '';

            //  Numeric sort for COC No
            if($key == 'cocno'){
                $valA = (int)$valA;
                $valB = (int)$valB;
            }

            //  Date sort (convert DD/MM/YYYY → timestamp)
            elseif($key == 'date'){
                $valA = !empty($valA) && $valA != '-' ? strtotime(str_replace('/', '-', $valA)) : 0;
                $valB = !empty($valB) && $valB != '-' ? strtotime(str_replace('/', '-', $valB)) : 0;
            }

            //  Text sort (case-insensitive)
            else {
                $valA = strtolower($valA);
                $valB = strtolower($valB);
            }

            if($orderDir === 'asc'){
                return $valA <=> $valB;
            } else {
                return $valB <=> $valA;
            }
        });
    }

    //  TOTAL COUNT AFTER FILTER
    $totalcount = count($totalrecord);

    //  PAGINATION
    $start  = $post['start'] ?? 0;
    $length = $post['length'] ?? 10;

    $data = array_slice($totalrecord, $start, $length);

    //  RESPONSE
    $json = [
        "draw"            => intval($post['draw']),
        "recordsTotal"    => intval($totalcount),
        "recordsFiltered" => intval($totalcount),
        "data"            => array_values($data)
    ];

    echo json_encode($json);
}
}
