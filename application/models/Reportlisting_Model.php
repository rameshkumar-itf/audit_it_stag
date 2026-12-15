<?php



class Reportlisting_Model extends CC_Model

{

	public function getList($type, $requestdata=[])

	{

		$this->db->select('t1.*,t1.statement as report_statement_id, t2.name, t3.name insname, t4.statement as statement');

		$this->db->from('report_listing t1');


		$this->db->join('installationsubtype t2','t2.installationtype_id=t1.installation_id AND t2.id=t1.subtype_id	and t2.status!="2"','left');

	 	$this->db->join('installationtype t3','t3.id=t1.installation_id	and t3.status!="2"','left');

		$this->db->join('report_statements t4','t4.id = t1.statement','left');





		if(isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);

		if(isset($requestdata['installationtypeid'])) $this->db->where('t1.installation_id', $requestdata['installationtypeid']);

		if(isset($requestdata['subtypeid'])) $this->db->where('t1.subtype_id', $requestdata['subtypeid']);

		if(isset($requestdata['statementid'])) $this->db->where('t1.statement', $requestdata['statementid']);


		if(isset($requestdata['reference'])) $this->db->where('t1.regulation', $requestdata['reference']);

		if(isset($requestdata['status'])) $this->db->where_in('t1.status', $requestdata['status']);

		



		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length'])){

			$this->db->limit($requestdata['length'], $requestdata['start']);

		}

		if(isset($requestdata['order']['0']['column']) && isset($requestdata['order']['0']['dir'])){

			$column = ['t1.id','t3.name','t2.name','t4.Statement','t1.findings','t1.psc_risk_score','t1.status'];

			$this->db->order_by($column[$requestdata['order']['0']['column']], $requestdata['order']['0']['dir']);

		}



		if(isset($requestdata['search']['value']) && $requestdata['search']['value']!=''){

			$searchvalue = strtolower((trim($requestdata['search']['value'])));

			$this->db->like('t3.name', $searchvalue);

			// $this->db->or_like('t1.id', $searchvalue);

			// $this->db->or_like('t1.installation_id', $searchvalue);

			// $this->db->or_like('t2.name', $searchvalue);

			// $this->db->like('t1.subtype_id', $searchvalue);

			// $this->db->or_like('t1.compliment', $searchvalue);

			// $this->db->or_like('t1.refix_complete', $searchvalue);

			// $this->db->or_like('t1.refix_incomplete', $searchvalue);

			// $this->db->or_like('t1.cautionary', $searchvalue);

			

		}

		



		if($type=='count'){

			$result = $this->db->count_all_results();



		}else{

			$query = $this->db->get();



			if($type=='all') $result = $query->result_array();

			elseif($type=='row') $result = $query->row_array();

		}



		return $result;

	}

	

	public function action($data)

	{ 

		$this->db->trans_begin();

		

		$userid			= 	$this->getUserID();

		$id 			= 	$data['id'];

		$datetime		= 	date('Y-m-d H:i:s');

		

		$request		=	[



			'updated_at' 		=> $datetime,

			'updated_by' 		=> $userid

		];



		if(isset($data['installation'])) $request['installation_id'] = $data['installation'];

		if(isset($data['subtype']))	$request['subtype_id'] = $data['subtype'];

		if(isset($data['statement_id'])) $request['statement'] = $data['statement_id'];

		if(isset($data['regulation'])) $request['regulation'] = $data['regulation'];

		if(isset($data['knowledge'])) $request['knowledge_link'] = $data['knowledge'];

		if(isset($data['comment'])) $request['comments'] = $data['comment'];

		if(isset($data['findings'])) $request['findings'] = $data['findings'];

		if(isset($data['risk_type_classification'])) $request['risk_type_classification'] = $data['risk_type_classification'];

		if(isset($data['risk_severity'])) $request['risk_severity'] = $data['risk_severity'];

		if(isset($data['psc_risk_score'])) $request['psc_risk_score'] = $data['psc_risk_score'];

		if(isset($data['newbuild_default_outcome'])) $request['newbuild_default_outcome'] = $data['newbuild_default_outcome'];

		if(isset($data['oldbuild_default_outcome'])) $request['oldbuild_default_outcome'] = $data['oldbuild_default_outcome'];

		if(isset($data['ca_action_required'])) $request['ca_action_required'] = $data['ca_action_required'];

		if(isset($data['cautionary_action_required'])) $request['cautionary_action_required'] = $data['cautionary_action_required'];

		if(isset($data['disclosure_action_required'])) $request['disclosure_action_required'] = $data['disclosure_action_required'];

		if(isset($data['psc_risk_band'])) $request['psc_risk_band'] = $data['psc_risk_band'];



		$request['status'] 	= (isset($data['status'])) ? $data['status'] : '0';



		if($id=='')

		{

			$request['created_at'] = $datetime;

			$request['created_by'] = $userid;

			

			$this->db->insert('report_listing', $request);

		}

		else

		{

			$this->db->update('report_listing', $request, ['id' => $id]);

		}



		if($this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else

		{

			$this->db->trans_commit();

			return true;

		}

	}



	// public function installationtypeValidator($data)

	// {

	// 	$id 				= $data['id'];

	// 	$installationtype 	= $data['name'];		

	// 	$this->db->where('name', $installationtype);

	// 	if($id!='') $this->db->where('id !=', $id);

	// 	//$this->db->where('status !=', '2');

	// 	$query = $this->db->get('installationtype');

		

	// 	if($query->num_rows() > 0){

	// 		return 'false';

	// 	}else{

	// 		return 'true';

	// 	}

	// }

	

	public function changestatus($data)

	{

		$userid		= 	$this->getUserID();

		$id			= 	$data['id'];

		$status		= 	$data['status'];

		$datetime	= 	date('Y-m-d H:i:s');

		

		$this->db->trans_begin();

		

		$delete 	= 	$this->db->update(

			'report_listing', 

			['status' => $status, 'updated_at' => $datetime, 'updated_by' => $userid], 

			['id' => $id]

		);

		

		if(!$delete || $this->db->trans_status() === FALSE)

		{

			$this->db->trans_rollback();

			return false;

		}

		else

		{

			$this->db->trans_commit();

			return true;

		}

	}

	/** added fro finding groups on 12-10-2026 */
	
	public function getDynamicFindings($installationTypeId)
	{
		$this->db->select('rl.*,ist.name AS subtype_name,rs.id AS statement_id,rs.statement AS statement_name');

		$this->db->from('report_listing rl');

		$this->db->join('installationsubtype ist',	'ist.id = rl.subtype_id	AND ist.installationtype_id = rl.installation_id','inner');

		$this->db->join('report_statements rs','rs.id = rl.statement','inner');

		$this->db->where('rl.installation_id',$installationTypeId);

		$this->db->where('rl.status', '1');
		$this->db->where('ist.status', '1');

		$this->db->order_by('ist.id', 'ASC');
		$this->db->order_by('rs.id', 'ASC');
		$this->db->order_by('rl.id', 'ASC');

		return $this->db->get()->result_array();
	}


}