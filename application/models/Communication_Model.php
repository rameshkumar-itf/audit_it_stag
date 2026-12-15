<?php

class Communication_Model extends CC_Model
{
	public function getList($type, $requestdata=[])
	{ 
		
		$query=$this->db->select('t1.*,
			t2.id,
			t2.category_id,
			t2.name,
			t2.subject,
			t2.email_body,
			t2.sms_body,
			t2.email_active,
			t2.sms_active');
		$this->db->from('email_notification_category t1');
		$this->db->join('email_notification t2', 't2.category_id = t1.id', 'left');

		if(isset($requestdata['id'])) $this->db->where('t2.id', $requestdata['id']);
		if(isset($requestdata['categoryid'])) $this->db->where('t2.category_id', $requestdata['id']);
		if(isset($requestdata['emailstatus'])) $this->db->where('t2.email_active', $requestdata['emailstatus']);
		if(isset($requestdata['smsstatus'])) $this->db->where('t2.sms_active', $requestdata['smsstatus']);
		if(isset($requestdata['msgstatus'])) $this->db->where('t2.msg_active', $requestdata['msgstatus']);

		if($type!=='count' && isset($requestdata['start']) && isset($requestdata['length']))
		{
			$this->db->limit($requestdata['length'], $requestdata['start']);
		}
		
		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
		
		return $result;			
	}

	public function getPermissions()
	{ 
		$this->db->select('email_notification.name,email_notification.category_id,email_notification.id,email_notification.email_active,email_notification.sms_active,email_notification.msg_active,email_notification_category.name as cat_name');
		$this->db->from('email_notification');
		$this->db->join('email_notification_category', 'email_notification.category_id = email_notification_category.id');

		
		$query = $this->db->get();
		return $query->result();
	}

	public function action($data)
	{
		$this->db->trans_begin();

		$userid			= 	$this->getUserID();		
		$datetime		= 	date('Y-m-d H:i:s');
		$id				= 	$data['id'];

		if(isset($data['sms_notify'])) 			$request['sms_active'] 			= $data['sms_notify'];
		if(isset($data['subject'])) 			$request['subject'] 			= $data['subject'];
		if(isset($data['email_body'])) 			$request['email_body'] 			= $data['email_body'];
		if(isset($data['sms_body'])) 			$request['sms_body'] 			= $data['sms_body'];
		$request['email_active'] 				= (isset($data['email_notify'])) ? $data['email_notify'] : '0';
		$request['sms_active'] 					= (isset($data['sms_notify'])) ? $data['sms_notify'] : '0';
		$request['msg_active'] 					= (isset($data['msg_notify'])) ? $data['msg_notify'] : '0';
		
		if($id != '')
		{ 
			$request['created_at'] = $datetime;
			$this->db->update('email_notification', $request, ['id' => $id]);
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

	public function getAdminNotificationList($type, $requestdata=[])
	{
		$query=$this->db->select('t1.*,
			t2.category_id,
			t2.name,
			t2.subject as email_subject,
			t2.email_body
			');
		$this->db->from('admin_notification t1');
		$this->db->join('email_notification t2', 't2.id = t1.notification_id', 'left');
		if(isset($requestdata['id'])) $this->db->where('t1.id', $requestdata['id']);
		if(isset($requestdata['plumberid'])) $this->db->where('t1.plumber_id', $requestdata['plumberid']);

		if($type=='count'){
			$result = $this->db->count_all_results();
		}else{
			$query = $this->db->get();
			
			if($type=='all') 		$result = $query->result_array();
			elseif($type=='row') 	$result = $query->row_array();
		}
		
		return $result;	
	}

	public function admin_notification_action($data)
	{
		$id				= 	(isset($data['id'])) ? $data['id']:'';
		if(isset($data['subject'])) 			$request['subject_data'] 		= $data['subject'];
		if(isset($data['body'])) 				$request['body_data'] 			= $data['body'];
		if(isset($data['notification_id'])) 	$request['notification_id'] 	= $data['notification_id'];
		if(isset($data['plumber_id'])) 			$request['plumber_id'] 			= $data['plumber_id'];
		$request['status'] 				= '2';
		if(isset($data['status']))
		{
			$request['status'] 				= $data['status'];
		}
		
		$action = (isset($data['action'])) ? ($data['action']):'';

		if(!empty($request))
		{
			if(($action!='') && ($action=='view'))
			{
				$request1['view_status']  =  '1';
				$this->db->update('admin_notification', $request1, ['plumber_id' => $request['plumber_id']]);
			}
			else
			{
				if($id != '')
				{ 
					$request['updated_at'] = date('Y-m-d H:i:s');
					$this->db->update('admin_notification', $request, ['id' => $id]);
					return true;
				}
				else{
					//$source_template = getList('row', ['id'=> $request['notification_id']]);
					$source_template = $this->getList('row', ['id' => $request['notification_id']]);

					$request['subject'] 	= $source_template['subject'];
					$request['msg_body'] 	= $source_template['email_body'];

					$this->db->insert('admin_notification', $request);
					return true;
				}	
			}			
		}	
		else
			return false;			
	}
}