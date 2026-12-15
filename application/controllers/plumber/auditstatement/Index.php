<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Index extends CC_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Coc_Model');
		$this->load->model('Auditor_Model');
	}
	
	public function index()
	{
		if($this->input->post()){
			$requestData 	=  $this->input->post();
			$data 			=  $this->Auditor_Model->actionReviewRating($requestData);
						
			if($data){
				set_flash_message('success', 'Successfully Rated.');
			}else{
				set_flash_message('error', 'Try Later.');
			}
			
			redirect('plumber/auditstatement/index'); 
		}
		
		$id 										= $this->getUserID();
		$history									= $this->Auditor_Model->getReviewHistoryCount(['plumberid' => $id]);
		$loggedcoc									= $this->Coc_Model->getCOCList('count', ['user_id' => $id, 'coc_status' => ['2']]);
		if($loggedcoc > 0 && $history['count'] > 0) $auditorratio 	= round(($history['count']/$loggedcoc)*100,2).'%';

		$pagedata['auditcoc'] 						= $history['total'];
		$pagedata['auditrefixincomplete'] 			= $history['refixincomplete'];
		$pagedata['auditorratio']					= isset($auditorratio) ? $auditorratio : '0%';
		// $auditorratio								= $this->Auditor_Model->getAuditorRatio('row', ['userid' => $id]);
		// $pagedata['auditorratio']					= ($auditorratio) ? $auditorratio['audit'].'%' : '0%';
		
		$pagedata['audits'] = $this->Auditor_Model->getAuditStatementReport(['plumberid' => $id]);
		$pagedata['notification'] 	= $this->getNotification();
		/** new dahboard design 09-04-2026 */
		$pagedata['headertitle'] 			= 'Audit Statements Page';	
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();
		
		$data['plugins']			= ['datatables', 'datatablesresponsive', 'sweetalert', 'validation', 'knob', 'rating'];
		$data['content'] 			= $this->load->view($this->rootDir.'plumber/auditstatement/index', (isset($pagedata) ? $pagedata : ''), true);
		$this->layout($data);
	}
	
	// public function DTAuditStatement()
	// {
	// 	$userid 		= $this->getUserID();
	// 	$post 			= $this->input->post();
	// 	$totalcount 	= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'], 'user_id' => $userid, 'noaudit' => '']+$post, ['coclog', 'auditordetails', 'auditorstatement']);
	// 	$results 		= $this->Coc_Model->getCOCList('all', ['coc_status' => ['2'], 'user_id' => $userid, 'noaudit' => '']+$post, ['coclog', 'auditordetails', 'auditorstatement']);	
		
	// 	$totalrecord 	= [];
	// 	if(count($results) > 0){
	// 		foreach($results as $result){
	// 			$auditstatus 	= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';
	// 			$action 		= '<a href="'.base_url().'plumber/auditstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View"><i class="fa fa-eye"></i></a>';
				
	// 			if($result['as_auditcomplete']=='1'){
	// 				$action 	.= '<a href="javascript:void(0);" class="starrating" data-auditorid="'.$result['auditorid'].'" data-cocid="'.$result['id'].'" data-toggle="modal" data-target="#ratingmodal"><i class="fa fa-star"></i></a>';
	// 			}
				
	// 			$refixdate 			= ($result['ar1_refix_date']!='') ? '<p class="'.((date('Y-m-d') > date('Y-m-d', strtotime($result['ar1_refix_date']))) && $result['as_refixcompletedate']=='' ? "tagline" : "").'">'.date('d-m-Y', strtotime($result['ar1_refix_date'])).'</p>' : '';
	// 			$refixcompletedate 	= ($result['as_refixcompletedate']!='') ? '<p class="successtagline">'.date('d-m-Y', strtotime($result['as_refixcompletedate'])).'</p>' : '';
				
	// 			$totalrecord[] 	= 	[
	// 									'notification' 		=> 	$result['notification'],
	// 									'cocno' 			=> 	$result['id'],
	// 									'status' 			=> 	$auditstatus,
	// 									'consumer' 			=> 	$result['cl_name'],
	// 									'address' 			=> 	$result['cl_address'],
	// 									'refixdate' 		=> 	$refixdate,
	// 									'refixcompletedate' => 	$refixcompletedate,
	// 									'auditordate' 		=> 	isset($result['audit_allocation_date']) && $result['audit_allocation_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['audit_allocation_date'])) : '',
	// 									'auditor' 			=> 	$result['auditorname'],
	// 									'action'			=> 	'
	// 																<div class="table-action">
	// 																	'.$action.'
	// 																</div>
	// 															'
	// 								];
	// 		}
	// 	}
		
	// 	$json = array(
	// 		"draw"            => intval($post['draw']),   
	// 		"recordsTotal"    => intval($totalcount),  
	// 		"recordsFiltered" => intval($totalcount),
	// 		"data"            => $totalrecord
	// 	);

	// 	echo json_encode($json);
	// }

	public function DTAuditStatement()
	{
		$userid 		= $this->getUserID();
		$post 			= $this->input->post();
		$totalcount 	= $this->Coc_Model->getCOCList('count', ['coc_status' => ['2'], 'user_id' => $userid, 'noaudit' => '']+$post, ['coclog', 'auditordetails', 'auditorstatement']);
		$results 		= $this->Coc_Model->getCOCList('all', ['coc_status' => ['2'], 'user_id' => $userid, 'noaudit' => '']+$post, ['coclog', 'auditordetails', 'auditorstatement']);	
		
		$totalrecord 	= [];
		if(count($results) > 0){
			/*add new user for testing */
			$icon = 'fa-solid fa-chevron-right';//(isset($userid) && ($userid=='8229'|| $userid == '7146')) ? 'fa-solid fa-chevron-right':'fa fa-eye'; /* NEW DESIGN - 08/02/2024 */
			foreach($results as $result){
				$auditstatus 	= isset($this->config->item('auditstatus')[$result['audit_status']]) ? $this->config->item('auditstatus')[$result['audit_status']] : '';

				$action = '';
				if(!empty($result['ar1_refix_date'])){
				$action 	.= '<a class="starrating" href="'.base_url().'plumber/auditstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View">View Refixes</a>';

				} else {
				 
				
				$action 		= '<a class="view-audit" href="'.base_url().'plumber/auditstatement/index/view/'.$result['id'].'" data-toggle="tooltip" data-placement="top" title="View">View Audit</a>';

				}
				
				// if($result['as_auditcomplete']=='1'){
				// 	$action 	.= '<a href="javascript:void(0);" class="starrating" data-auditorid="'.$result['auditorid'].'" data-cocid="'.$result['id'].'" data-toggle="modal" data-target="#ratingmodal">View Refixes</a>';
				// }
				
				$refixdate 			= ($result['ar1_refix_date']!='') ? '<p class="'.((date('Y-m-d') > date('Y-m-d', strtotime($result['ar1_refix_date']))) && $result['as_refixcompletedate']=='' ? "tagline" : "").'">'.date('d-m-Y', strtotime($result['ar1_refix_date'])).'</p>' : '';
				/* NEW DESIGN - 08/02/2024 */
				//if(isset($userid) && ($userid=='8229'|| $userid == '7146'))
					$refixcompletedate 	= ($result['as_refixcompletedate']!='') ? '<p class="successtagline">'.date('d/m/Y', strtotime($result['as_refixcompletedate'])).'</p>' : '';
				/*else
					$refixcompletedate 	= ($result['as_refixcompletedate']!='') ? '<p class="successtagline">'.date('d-m-Y', strtotime($result['as_refixcompletedate'])).'</p>' : '';*/

				$status_class = '';
				if(in_array($result['audit_status'],['2','6']))
					$status_class = 'upcoming';
				elseif(in_array($result['audit_status'],['1','4']))
					$status_class = 'completed';
				elseif(in_array($result['audit_status'],['3','5']))
					$status_class = 'incomplete';
				/*if(isset($userid) && ($userid=='8229'|| $userid == '7146'))
				{*/
					$totalrecord[] 	= 	[
										'notification' 		=> 	$result['notification'],
										'cocno' 			=> 	'<span class="'.$status_class.'">'.$result['id'].'</span>',
										'status' 			=> 	$auditstatus,
										'consumer' 			=> 	$result['cl_name'],
										'address' 			=> 	$result['cl_address'],
										'refixdate' 		=> 	'<span class="'.$status_class.'">'.$refixdate.'</span>',
										'refixcompletedate' => 	'<span class="'.$status_class.'">'.$refixcompletedate.'</span>',
										'auditordate' 		=> 	isset($result['audit_allocation_date']) && $result['audit_allocation_date']!='1970-01-01' ? date('d/m/Y', strtotime($result['audit_allocation_date'])) : '',
										'auditor' 			=> 	$result['auditorname'],
										'action'			=> 	'
																	<div class="table-action">
																		'.$action.'
																	</div>
																'
									];
				/*}
				else
				{				
					$totalrecord[] 	= 	[
											'notification' 		=> 	$result['notification'],
											'cocno' 			=> 	$result['id'],
											'status' 			=> 	$auditstatus,
											'consumer' 			=> 	$result['cl_name'],
											'address' 			=> 	$result['cl_address'],
											'refixdate' 		=> 	$refixdate,
											'refixcompletedate' => 	$refixcompletedate,
											'auditordate' 		=> 	isset($result['audit_allocation_date']) && $result['audit_allocation_date']!='1970-01-01' ? date('d-m-Y', strtotime($result['audit_allocation_date'])) : '',
											'auditor' 			=> 	$result['auditorname'],
											'action'			=> 	'
																		<div class="table-action">
																			'.$action.'
																		</div>
																	'
										];
				}*/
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
	
	public function view($id)
	{
		$this->getauditreview($id, ['pagetype' => 'view', 'viewcoc' => 'plumber/auditstatement/index/viewcoc', 'downloadattachment' => 'plumber/auditstatement/index/downloadattachment', 'seperatechat_plumber' => 'plumber/auditstatement/index/seperatechat_plumber/'.$id.'/view', 'seperatechat' => 'plumber/auditstatement/index/seperatechat/'.$id.'/view', 'auditreport' => 'plumber/auditstatement/index/auditreport/'.$id, 'roletype' => $this->config->item('roleplumber')], ['redirect' => 'plumber/auditstatement/index', 'plumberid' => $this->getUserID(), 'notification' => '1']);
	}
	
	public function viewcoc($id, $plumberid)
	{
		$this->coclogaction(
			$id, 
			['pagetype' => 'view', 'roletype' => $this->config->item('roleplumber'), 'electroniccocreport' => 'plumber/auditstatement/index/electroniccocreport/'.$id.'/'.$plumberid, 'noncompliancereport' => 'plumber/auditstatement/index/noncompliancereport/'.$id.'/'.$plumberid], 
			['redirect' => 'plumber/auditstatement/index', 'userid' => $plumberid]
		);
	}
	
	public function seperatechat($id, $pagetype)
	{
		$this->getchat($id, ['roletype' => $this->config->item('roleplumber'), 'pagetype' => $pagetype], ['redirect' => 'plumber/auditstatement/index']);
	}
	
	public function auditreport($id)
	{
		$this->pdfauditreport($id);
	}
	
	public function electroniccocreport($id, $userid)
	{	
		$this->pdfelectroniccocreport($id, $userid);
	}
	
	public function noncompliancereport($id, $userid)
	{	
		$this->pdfnoncompliancereport($id, $userid);
	}
	
	public function downloadattachment($cocid, $file){
		$file = './assets/uploads/chat/'.$cocid.'/'.$file;
		$this->downloadfile($file);
	}

	public function seperatechat_plumber($id, $pagetype, $plumberRoleType)
	{
		$this->getchat($id, ['roletype' => $this->config->item('roleplumber'), 'pagetype' => $pagetype, 'plumberRoleType' => $plumberRoleType],  ['redirect' => 'plumber/auditstatement/index']);
	}
}
