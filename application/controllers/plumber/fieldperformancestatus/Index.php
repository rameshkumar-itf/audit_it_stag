<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Index extends CC_Controller

{

	public function __construct()
	{

		parent::__construct();

		$this->load->model('FieldPerformanceLevels_model');

		$this->load->model('Auditor_Model');

		$this->load->model('Global_performance_Model');
	}


	public function index()
	{

		$currentUser = $this->getUserID();

		$overall = $this->userperformancescore();

	    $pagedata['levels'] = $this->FieldPerformanceLevels_model->getLevels();

		$pagedata['overall']	= $overall;

		$pagedata['field_performance_score'] 	= $overall['field_performance_score'];
		$pagedata['fps_level']   				= $overall['fps_level'];
		$pagedata['fps_colors']     			= $this->config->item('fps_colors');

		/** new dahboard design 09-04-2026 */
		$pagedata['headertitle'] 			    = 'Field Performance Status Page';
		$pagedata['plumber_status_sidebar'] = $this->getPlumberStatus();

		$rolling				= $this->Global_performance_Model->getPointList('all');

		$rollingMonth = $rolling['12']['point'];

		$pagedata['rollingMonth']  = $rollingMonth;		

		$data['plugins'] = ['datatables', 'dattablesresponsive', 'sweetalert', 'validation', 'knob', 'rating'];

		$data['content'] = $this->load->view('plumbers/plumber/fieldperformancestatus/index', $pagedata, true);

		$this->layout($data);
	}

	public function DTFpsstaments()
	{

		$post 			= $this->input->post();

		$userid 		= $this->getUserID();

		$rollingavg 	= $this->getRollingAverage();

		$date			= date('Y-m-d', strtotime(date('Y-m-d').'-'.$rollingavg.' months'));

		$total 			= $this->Auditor_Model->get_fps_statements('count',['plumber_id'=>$userid,'date' => $date]);

		$results 		= $this->Auditor_Model->get_fps_statements('all',['plumber_id'=>$userid,'date' => $date]+$post);

		$totalrecord 	= [];

		if($total > 0){

	

			foreach($results as $result){	

				 $fullAddress = array_filter([$result['address'] ?? '', $result['street'] ?? '',$result['city'] ?? '']);

						$totalrecord[] = 	[

								'date' 				=> 	!empty($result['auditcompletedate']) ? date('d-m-Y', strtotime($result['auditcompletedate'])) : '-',
								'coc' 				=> 	$result['coc_id'],
								'audit' 			=> 	$this->config->item('auditstatus')[$result['audit_status']] ?? '-',
								'address' 			=> !empty($fullAddress) ? implode(', ', $fullAddress) : '-',
								'workmanship'		=>	round($result['workmanship_point'], 1),
								'plumberpresent'	=> 	round($result['plumberverification_point'], 1),
								'coccorrectness'	=> 	round($result['cocverification_point'], 1),
								'noaudit'			=>	round($result['total_noaudit_point'], 1),
								'refincomplete'		=>	round($result['total_incomplete_point'], 1),								
								'refcomplete'		=>	round($result['total_complete_point'], 1),
								'cautionary'		=>	round($result['total_cautionary_point'], 1),
								'complement'		=>	round($result['total_compliment_point'], 1),
								'fps' 				=> 	round($result['score'], 1),								
						];
		        }

		}

		

		$json = array(

			"draw"            => intval($post['draw']),   

			"recordsTotal"    => $total,  

			"recordsFiltered" => $total,

			"data"            => $totalrecord

		);



		echo json_encode($json);

	}
	
}
