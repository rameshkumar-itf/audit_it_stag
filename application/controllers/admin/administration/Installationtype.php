<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Installationtype extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Installationtype_Model');
		$this->load->model('Subtype_Model');

		$this->checkUserPermission('2', '1');
	}
	
	public function index($id='')
	{
		if($id!=''){
			$this->checkUserPermission('2', '2', '1');

			$result = $this->Installationtype_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);
			if($result){
				$pagedata['result'] = $result;
			}else{
				set_flash_message('error', 'No Record Found.');
				redirect('admin/administration/installationtype'); 
			}
		}
		
		if($this->input->post()){
			$this->checkUserPermission('2', '2', '1');

			$requestData 	= 	$this->input->post();

			if($requestData['submit']=='submit'){
				$data 	=  $this->Installationtype_Model->action($requestData);
				if($data) $message = 'Installation Type '.(($id=='') ? 'created' : 'updated').' successfully.';
			}else{
				$data 			= 	$this->Installationtype_Model->changestatus($requestData);
				$message		= 	'Installation Type deleted successfully.';
			}

			if(isset($data)) set_flash_message('success', $message);
			else set_flash_message('error', 'Try Later.');
			
			redirect('admin/administration/installationtype'); 
		}
		
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['checkpermission'] = $this->checkUserPermission('2', '2');
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			= $this->load->view('admin/administration/installationtype/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}

	public function newdesign($id='')
	{
		if($id!=''){
			$this->checkUserPermission('2', '2', '1');

			$result = $this->Installationtype_Model->getList('row', ['id' => $id, 'status' => ['0','1']]);
			if($result){
				$pagedata['result'] = $result;
			}else{
				set_flash_message('error', 'No Record Found.');
				redirect('admin/administration/installationtype'); 
			}
		}
		
		if($this->input->post()){
			$this->checkUserPermission('2', '2', '1');

			$requestData 	= 	$this->input->post();

			if($requestData['submit']=='submit'){
				$data 	=  $this->Installationtype_Model->action($requestData);
				if($data) $message = 'Installation Type '.(($id=='') ? 'created' : 'updated').' successfully.';
			}else{
				$data 			= 	$this->Installationtype_Model->changestatus($requestData);
				$message		= 	'Installation Type deleted successfully.';
			}

			if(isset($data)) set_flash_message('success', $message);
			else set_flash_message('error', 'Try Later.');
			
			redirect('admin/administration/installationtype'); 
		}
		
		$pagedata['notification'] 	= $this->getNotification();
		$pagedata['checkpermission'] = $this->checkUserPermission('2', '2');
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation'];
		$data['content'] 			= $this->load->view('admin/administration/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout2($data);
	}
	
	public function DTInstallationType()
	{
		$post 			= $this->input->post();
		$totalcount 	= $this->Installationtype_Model->getList('count', ['status' => ['0','1']]+$post);
		$results 		= $this->Installationtype_Model->getList('all', ['status' => ['0','1']]+$post);

		$checkpermission	=	$this->checkUserPermission('2', '2');
		
		$totalrecord 	= [];
		if(count($results) > 0){
			foreach($results as $result){

				if($checkpermission){
					$action = 	'<div class="table-action">
									<a href="'.base_url().'admin/administration/installationtype/index/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
									<a href="javascript:void(0);" data-id="'.$result['id'].'" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
								</div>';
				}else{
					$action = '';
				}

				$totalrecord[] = 	[
										'name' 		=> 	$result['name'],
										'listing_type' => $this->config->item('installationlistingtype')[$result['listing_type']],
										'status' 	=> 	$this->config->item('statusicon')[$result['status']],
										'action'	=> 	$action
									];
			}
		}
		
		$json = array(
			"draw"            => intval($post['draw']),   
			"recordsTotal"    => intval($totalcount),  
			"recordsFiltered" => intval($totalcount),
			"data"            => $totalrecord
		);

		echo json_encode($json);
	}

	public function DTInstallationType1($pagination=0)
	{
		$post 			= $this->input->post();
		$totalcount 	= $this->Installationtype_Model->getList('count', ['status' => ['0','1']]+$post);
		$results 		= $this->Installationtype_Model->getList('all', ['status' => ['0','1']]+$post);

		$checkpermission	=	$this->checkUserPermission('2', '2');
		
		$totalrecord 	= [];
		if(count($results) > 0){
			foreach($results as $result){
					// print_r($result);exit();
				if($checkpermission){
					$action = 	'<div class="table-action">
									<input type="checkbox" class="check_installation" data-id="installation_type" value="'.$result['id'].'" >
								</div>';
					// $action = 	"<a href='javascript:void(0);' class='cocaccordion' data-coc-count='".$coccountattr."' data-user-id='".$user_id."'><i class='fa fa-caret-up caretup'></i><i class='fa fa-caret-down caretdown displaynone'></i></a>'<div class="table-action">
					// 				<a href="'.base_url().'admin/administration/installationtype/index/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil-alt"></i></a>
					// 				<a href="javascript:void(0);" data-id="'.$result['id'].'" class="delete" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
					// 			</div>';
				}else{
					$action = '';
				}

				$name 	=	"<a href='javascript:void(0);' class='installationtype'  data-id='".$result['id']."'><span class='angle-right caretup'></span><span class='angle-down caretdown displaynone'></span></a><span class='editable' onclick='installationtype(this)'>".$result['name']."</span>";

				$totalrecord[] = 	[
										'name' 		=> 	$name.'<input type="text" id="installation_type" class="install_val" data-id="'.$result['id'].'" data-index = "" value="'.$result['name'].'" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)"  style="display: none;" >',
										'status' 	=> 	$this->config->item('statusbar')[$result['status']].'<ul class="type_status" data-id="'.$result['id'].'" id="installation_type" onblur="status_toggle(this)"  style="display:none;">
												<li class="active" value="1" onclick="update_status(this)">Active</li>
												<li class="inactive" value="0" onclick="update_status(this)">Inactive</li>
												</ul>',
										'action'	=> 	$action
									];
			}
		}
		
		// $json = array(
		// 	"draw"            => intval($post['draw']),   
		// 	"recordsTotal"    => intval($totalcount),  
		// 	"recordsFiltered" => intval($totalcount),
		// 	"data"            => $totalrecord
		// );
		$this->load->library('pagination');
		$config['base_url'] 			= base_url().'admin/audits/cocallocate/index/DTAllocateAudit/';
		$config['total_rows'] 			= count($totalrecord);
		$config['per_page'] 			= 50;
		$config['num_tag_open'] 		= '<span class="paginate_button">';
		$config['num_tag_close'] 		= '</span>';
		$config['cur_tag_open'] 		= '<span class="paginate_button current">';
		$config['cur_tag_close'] 		= '</span>';
		$config['first_link'] 			= FALSE;
		$config['last_link'] 			= FALSE;
		$config['next_link'] 			= '>>';
		$config['next_tag_open'] 		= '<span class="paginate_button next">';
		$config['next_tag_close'] 		= '</span>';
		$config['prev_link'] 			= '<<';
		$config['prev_tag_open'] 		= '<span class="paginate_button previous">';
		$config['prev_tag_close'] 		= '</span>';
        $config['page_query_string'] 	= FALSE;
        $config['use_page_numbers'] 	= TRUE;
		
		$this->pagination->initialize($config);
		
		$perpage = $config['per_page'];
		if($pagination!= 0){
          $pagination = ($pagination-1) * $perpage;
        }
		
		$entries1 = $pagination+1;
		$entries2 = (($pagination+$perpage) >= count($totalrecord)) ? count($totalrecord) : $pagination+$perpage;
		$json = array(
			"data"   		=> array_slice($totalrecord, $pagination, $perpage),
			"pagination"   	=> $this->pagination->create_links(),
			"info"   		=> 'Showing '.$entries1.' to '.$entries2.' of '.count($totalrecord).' entries'
		);

		echo json_encode($json);
	}

	public function subtype()
	{
		$post 			= $this->input->post();

		$totalcount 	= $this->Subtype_Model->getList('count', ['status' => ['0','1']]+$post);
		$results 		= $this->Subtype_Model->getList('all', ['status' => ['0','1']]+$post);
		$totalrecord 	= [];
		if(count($results) > 0){
			foreach($results as $result){
					// print_r($result);exit();
				$action = 	'<div class="table-action">
								<input type="checkbox" class="check_sub" data-id="subtype" data-install="'.$result['installationtype_id'].'" value="'.$result['id'].'"  >
							</div>';	

				$name 	=	"<span class='editable' onclick='subtype(this)'>".$result['name']."</span>";

				$totalrecord[] = 	[
										'name' 		=> 	$name.'<input type="text" id="sub_type" class="sub_val" data-id="'.$result['id'].'" data-index="" data-install="'.$result['installationtype_id'].'" value="'.$result['name'].'" onkeyup="eventhandler(this,event)" onblur="eventonblur(this,event)"  style="display: none;" >',
										'status' 	=> 	$this->config->item('statusbar')[$result['status']].'<ul class="type_status" data-id="'.$result['id'].'" id="subtype" onblur="status_toggle(this)"  style="display:none;">
												<li class="active" value="1" onclick="update_status(this)">Active</li>
												<li class="inactive" value="0" onclick="update_status(this)">Inactive</li>
												</ul>',
										'action'	=> 	$action
									];
			}
		}
		$json = array(
			"data"   		=> $totalrecord
		);

		echo json_encode($json);
	}

	public function installation_sub_type()
	{
		$post 		= $this->input->post();
		if($post['type'] == 'installation_type'){
			$data 	=  $this->Installationtype_Model->action1($post);
			$post['insert_id'] = $data;
		}else{
			$data 	=  $this->Subtype_Model->action1($post);
			$post['insert_id'] = $data;
		}	
		if (!empty($data)) {
			echo json_encode($post); 
		}else{
			echo "false";
		}
	}

	public function delete()
	{
		$post 			= $this->input->post();
		$delete_id  	= isset($post['id']) ? $post['id'] : '';
		$type 			= isset($post['type']) ? $post['type'] : '';
		$sub_delete_id 	= isset($post['sub_id']) ? $post['sub_id'] : '';
		if(!empty($post['id'])){
			foreach ($delete_id as $val) {
				if ($type[0] == "installation_type") {
					$post['id'] 	=  $val;
					$post['type'] 	=  $type[0];
					$data 			=  $this->Installationtype_Model->action1($post);
					$data1 			=  $this->Subtype_Model->action2($post);

				}
			}
		}
		if (!empty($post['sub_id'])) {
			foreach ($sub_delete_id as $val) {
					$post['id'] 	=  $val;
					// $data 			=  $this->Installationtype_Model->action1($post);
					$data1 			=  $this->Subtype_Model->action1($post);	
			}
		}
		echo json_encode($post);
		// redirect('admin/administration/installationtype/newdesign');
	}

	public function duplicate()
	{
		$post 			= $this->input->post();
		// print_r($post);exit();
		$delete_id  	= isset($post['id']) ? $post['id'] : '';
		$type 			= isset($post['type']) ? $post['type'] : '';
		$sub_delete_id 	= isset($post['sub_id']) ? $post['sub_id'] : '';
		if(!empty($post['id'])){
			foreach ($delete_id as $val) {
				$data 				=  	$this->Installationtype_Model->getList('row', ['id' => $val, 'status' => ['0','1']]);
				$request['name'] 	=	$data['name']."(copy)";
				$request['status'] 	=  	$data['status'];
				$install_id 		=  	$this->Installationtype_Model->action1($request);
				$data1 				=  	$this->Subtype_Model->getList('all',['installationtypeid' => $val, 'status' => ['0','1']]);
				foreach ($data1 as $row) {
					$request1['name'] 	= $row['name']."(copy)";
					$request1['status'] = $row['status'];
					$request1['installationtype_id'] = $install_id;
					$insert 			= $this->Subtype_Model->action1($request1);
				}
			}
		}
		if (!empty($post['sub_id'])) {
			foreach ($sub_delete_id as $val) {
				$data 					=  	$this->Subtype_Model->getList('row',['id' => $val, 'status' => ['0','1']]);
				$request2['name'] 		= 	$data['name']."(copy)";
				$request2['status'] 	= 	$data['status'];
				$request2['installationtype_id'] = 	$data['installationtype_id'];
				if(!empty($post['id'])){
					if (!in_array($data['installationtype_id'], $delete_id))
					{
						$insert 		= $this->Subtype_Model->action1($request2);
					}
				}else{
					$insert 		= $this->Subtype_Model->action1($request2);

				}
					
			}
		}
		echo json_encode($post);
		// redirect('admin/administration/installationtype/newdesign');
	}

	public function InstallationTypeValidation()
	{
		$requestData 		= $this->input->post();		
		$data 				= $this->Installationtype_Model->installationtypeValidator($requestData);
		
		echo $data;
	}
}
