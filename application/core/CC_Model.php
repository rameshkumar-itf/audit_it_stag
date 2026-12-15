<?php

require_once 'application/libraries/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

class CC_Model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function sentMail($to, $subject, $message, $file = '', $cc = '')
	{
		$settings 	= 	$this->db->get('settings_details')->row_array();
		$sitename	=	$this->config->item('mailname');

		$this->load->library('email');

		/* 10/06/2025 */
		// $config['protocol'] = 'sendmail';
		// $config['mailpath'] = '/usr/sbin/sendmail';
		// $config['mailtype'] = 'html';
		// $config['charset'] 	= 'iso-8859-1';
		// $config['wordwrap'] = TRUE;

		/*
		$config['protocol']    	= 'mail';
        $config['smtp_host']    = 'ssl://smtp.gmail.com';
        $config['smtp_port']    = '465';
        $config['smtp_user']    = 'norwin.kairo5@gmail.com';
        $config['smtp_pass']    = 'jedczpvjwxdyhqlo';
		$config['mailtype'] 	= 'html';
		$config['charset'] 		= 'iso-8859-1';
		$config['newline']      = '\r\n';
		$config['wordwrap'] 	= TRUE;
		*/

		// SMTP Configuration
		$config['protocol']  	= 'smtp';
		$config['smtp_host'] 	= $this->config->item('SMTP_HOST'); //getenv('SMTP_USER');
		$config['smtp_port'] 	= 587;
		$config['smtp_user'] 	= $this->config->item('SMTP_USER'); //getenv('SMTP_USER');
		$config['smtp_pass'] 	= $this->config->item('SMTP_PASS'); //getenv('SMTP_PASS'); 
		$config['smtp_crypto'] 	= 'tls'; // Use 'ssl' if required
		$config['mailtype']  	= 'html';
		$config['charset']   	= 'utf-8';
		$config['wordwrap']  	= TRUE;
		$config['newline']   	= "\r\n";
		$config['crlf']      	= "\r\n";

		$this->email->initialize($config);
		$this->email->from($settings['system_email'], $sitename);
		// echo '<pre>';
		// var_dump($to);
		// var_dump($this->config->item('SMTP_HOST'));
		// var_dump($settings['system_email']);
		// echo '</pre>';
		// die;
		$this->email->to($to);
		if ($cc != '') $this->email->cc($cc);
		// $this->email->bcc('azhaguthilip@itflexians.com, saravanakumar_r@itflexians.com');
		$this->email->subject($subject);
		$this->email->message($message);

		if ($file != "") $this->email->attach($file);

		if ($this->email->send()) {
			$this->email->clear(true);
			return 'true';
		} else {
			// print_r($this->email->print_debugger());die;
			
			$this->email->clear(true);
			return 'false';
		}
	}

	public function sentattachment_Mail($to, $subject, $message, $file1 = '', $file2 = '', $cc = '')
	{
		$settings 	= 	$this->db->get('settings_details')->row_array();
		$sitename	=	$this->config->item('mailname');

		$this->load->library('email');

		/* 10/06/2025 */
		// $config['protocol'] = 'sendmail';
		// $config['mailpath'] = '/usr/sbin/sendmail';
		// $config['mailtype'] = 'html';
		// $config['charset'] 	= 'iso-8859-1';
		// $config['wordwrap'] = TRUE;

		// SMTP Configuration
		$config['protocol']  	= 'smtp';
		$config['smtp_host'] 	= $this->config->item('SMTP_HOST'); //getenv('SMTP_HOST');
		$config['smtp_port'] 	= 587; // Use 465 for SSL or 587 for TLS
		$config['smtp_user'] 	= $this->config->item('SMTP_USER'); //getenv('SMTP_USER'); // Change this
		$config['smtp_pass'] 	= $this->config->item('SMTP_PASS'); //getenv('SMTP_PASS'); // Change this
		$config['smtp_crypto'] 	= 'tls'; // Use 'ssl' if required
		$config['mailtype']  	= 'html';
		$config['charset']   	= 'utf-8';
		$config['wordwrap']  	= TRUE;
		$config['newline']   	= "\r\n";
		$config['crlf']      	= "\r\n";

		$this->email->initialize($config);
		$this->email->from($settings['system_email'], $sitename);
		$this->email->to($to);
		if ($cc != '') $this->email->cc($cc);
		// $this->email->bcc('azhaguthilip@itflexians.com, saravanakumar_r@itflexians.com');
		$this->email->subject($subject);
		$this->email->message($message);

		if ($file1 != "") $this->email->attach($file1);
		if ($file2 != "") $this->email->attach($file2);

		if ($this->email->send()) {
			$this->email->clear(true);
			return 'true';
		} else {
			//print_r($this->email->print_debugger());die;
			$this->email->clear(true);
			return 'false';
		}
	}

	public function sentMail2($to, $subject, $message)
	{
		$settings 	= 	$this->db->get('settings_details')->row_array();

		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= 'From: <' . $settings['system_email'] . '>' . "\r\n";

		if (mail($to, $subject, $message, $headers)) {
			return 'true';
		} else {
			return 'false';
		}
	}

	public function sentMail3()
	{
		$to 		= "itflexsolutions@pirb.co.za";
		$subject 	= "subject";
		$message 	= "message";

		if (mail($to, $subject, $message)) {
			echo 'true';
		} else {
			echo 'false';
		}
	}

	public function fileUpload($file, $path, $type = '')
	{
		$this->createDirectory($path);

		$config['upload_path']          = $path;
		$config['allowed_types']        = ($type == '') ? 'jpeg|jpg|png' : $type;
		$config['remove_spaces'] 		= true;
		$config['encrypt_name'] 		= true;

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload($file)) {

			// return $this->upload->display_errors();
			return $this->upload->display_errors('', '');
			return '';
		} else {
			$data = $this->upload->data();
			if (in_array($data['image_type'], array('png', 'jpeg', 'jpg'))) {
				//$this->fileResize($data['file_name'], $path);
				$path = rtrim($path, '/') . '/';
				$this->fileResizeCore($path . $data['file_name'], $path . $data['file_name'], 80);
			}
			return $data;
		}
	}

	public function fileResizeCore($source, $destination, $quality)
	{
		$info = getimagesize($source);
		if ($info['mime'] == 'image/jpeg') 		$image = imagecreatefromjpeg($source);
		elseif ($info['mime'] == 'image/gif') 	$image = imagecreatefromgif($source);
		elseif ($info['mime'] == 'image/png') 	$image = imagecreatefrompng($source);

		imagejpeg($image, $destination, $quality);
	}

	public function fileResize($file, $path)
	{
		$config['image_library'] 	= 'gd2';
		$config['source_image'] 	= $path . $file;
		$config['create_thumb'] 	= FALSE;
		$config['maintain_ratio'] 	= FALSE;
		$config['quality'] 			= 10;

		$this->load->library('image_lib', $config);

		if (!$this->image_lib->resize()) {
			//echo $this->image_lib->display_errors();
			return '';
		}

		$this->image_lib->clear();
	}

	public function createDirectory($path)
	{
		$location = explode('/', $path);
		for ($i = 0; $i < count($location); $i++) {
			if ($location[$i] != '.') {
				$dir = implode('/', array_slice($location, 0, $i + 1));
				if (!is_dir($dir)) {
					$mask = umask(0);
					mkdir($dir, 0755);
					umask($mask);
				}
			}
		}
	}

	public function getUserID()
	{
		if ($this->session->has_userdata('userid')) {
			$userid = $this->session->userdata('userid');
			$result = $this->db->select('*')->from('users')->where('id', $userid)->where_in('status', ['0', '1'])->get()->row_array();

			if ($result) {
				return $result['id'];
			} else {
				return '';
			}
		} else {
			return '';
		}
	}

	public function diaryactivity($data)
	{
		//echo "diaryactivity-";print_r($data);die;
		$this->db->trans_begin();

		$datetime		= 	date('Y-m-d H:i:s');

		$request		=	[
			'datetime' 		=> $datetime
		];

		if (isset($data['adminid'])) 	$request['admin_id'] 	= $data['adminid'];
		if (isset($data['plumberid'])) 	$request['plumber_id'] 	= $data['plumberid'];
		if (isset($data['companyid'])) 	$request['company_id'] 	= $data['companyid'];
		if (isset($data['auditorid'])) 	$request['auditor_id'] 	= $data['auditorid'];
		if (isset($data['cocid'])) 		$request['coc_id'] 		= $data['cocid'];
		if (isset($data['actionid'])) 	$request['action_id']	= $data['actionid'];
		if (isset($data['action'])) 		$request['action']	 	= $data['action'];
		if (isset($data['type'])) 		$request['type']	 	= $data['type'];
		if (isset($data['message'])) 	$request['message']	 	= $data['message'];

		$this->db->insert('diary', $request);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	// public function cocreport($id, $title, $extras = [])
	// {
	// 	$invoice_data  			= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $id)->get()->row_array();
	// 	$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'vat percentage', json_encode($invoice_data));
	// 	$pagedata['settings']	= $this->Systemsettings_Model->getList('row');
	// 	if (!empty($invoice_data)) {
	// 		$this->CC_Model->sentMail('rameshkumar@itflexians.com', 'vat percentage', json_encode($pagedata));
	// 		if ($invoice_data['vat_percentage'] != '') {
	// 			$pagedata['settings']['vat_percentage'] = $invoice_data['vat_percentage'];
	// 		} else {
	// 			$this->db->update('invoice_data_log', ['vat_percentage' => $pagedata['settings']['vat_percentage']], ['inv_id' => $id]);
	// 		}
	// 	} else {
	// 		$data['inv_id'] 		= $id;
	// 		$data['vat_percentage'] = $pagedata['settings']['vat_percentage'];
	// 		$this->db->insert('invoice_data_log', $data);
	// 	}

	// 	$pagedata['currency']   = $this->config->item('currency');
	// 	$pagedata['rowData'] 	= $this->Coc_Model->getListPDF('row', ['id' => $id, 'status' => ['0', '1']]);
	// 	$pagedata['rowData1'] 	= $this->Coc_Model->getPermissions('row');
	// 	$pagedata['rowData2'] 	= $this->Coc_Model->getPermissions1('row');
	// 	$pagedata['rowData3']	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $id)->where('type', '1')->get()->row_array();
	// 	$pagedata['title'] 		= $title;
	// 	$pagedata['extras'] 	= $extras;
	// 	$pagedata['inv_id'] 	= $id;
	// 	$VAT          			= $pagedata['settings']["vat_percentage"];
	// 	$currency     			= $this->config->item('currency');
	// 	$rowData 				= $pagedata['rowData'];
	// 	$rowData3 				= $pagedata['rowData3'];

	// 	if ($rowData['inv_type'] == '1') {
	// 		if ($rowData['coc_type'] == '2') {
	// 			if ($rowData['delivery_type'] == '1') {
	// 				$delivery_method = 24;
	// 			} elseif ($rowData['delivery_type'] == '2') {
	// 				$delivery_method = 17;
	// 			} elseif ($rowData['delivery_type'] == '3') {
	// 				$delivery_method = 2;
	// 			} else {
	// 				$delivery_method = '';
	// 			}
	// 			$delivery_rate 	= 	$this->db->select('amount')->from('rates')->where('id', $delivery_method)->get()->row_array();

	// 			if (!empty($delivery_rate) && isset($delivery_rate['amount'])) {
	// 				$deliverrate = $delivery_rate['amount'];
	// 			} else {
	// 				$deliverrate = 0;
	// 			}
	// 		}
	// 	}

	// 	$latesubtotalamount 	= (isset($extras['latesubtotalamount'])) ? $extras['latesubtotalamount'] : 0;
	// 	$latediscount		 	= (isset($extras['latediscount'])) ? $extras['latediscount'] : 0;
	// 	$latevatamount 			= (isset($extras['latevatamount'])) ? $extras['latevatamount'] : 0;
	// 	$latetotalamount 		= (isset($extras['latetotalamount'])) ? $extras['latetotalamount'] : 0;

	// 	$cardfee 				= (isset($extras['cardfee'])) ? $extras['cardfee'] : 0;
	// 	$cardvatfee 			= (isset($extras['cardfee'])) ? round(($extras['cardfee'] * $VAT) / 100, 2) : 0;
	// 	$cardtotal 				= $cardfee + $cardvatfee;

	// 	$deliveryfee 			= (isset($extras['deliveryfee'])) ? $extras['deliveryfee'] : 0;
	// 	$deliveryvatfee 		= (isset($extras['deliveryfee'])) ? round(($extras['deliveryfee'] * $VAT) / 100, 2) : 0;
	// 	$deliverytotal 			= $deliveryfee + $deliveryvatfee;

	// 	$specialisationsfee 	= (isset($extras['specialisationsfee'])) ? $extras['specialisationsfee'] * $extras['specialisationsqty'] : 0;
	// 	$specialisationsvatfee 	= (isset($extras['specialisationsfee'])) ? round(($extras['specialisationsfee'] * $extras['specialisationsqty'] * $VAT) / 100, 2) : 0;
	// 	$specialisationstotal 	= $specialisationsfee + $specialisationsvatfee;

	// 	$assessmentfee 		= (isset($extras['assessmentfee'])) ? $extras['assessmentfee'] : 0;
	// 	$assessmentvatfee 	= (isset($extras['assessmentfee'])) ? round(($extras['assessmentfee'] * $VAT) / 100, 2) : 0;
	// 	$assessmenttotal 	= $assessmentfee + $assessmentvatfee;

	// 	/** 08-05-2026 */
	// 	$adminfee 		= (isset($extras['adminfee'])) ? $extras['adminfee'] : 0;
	// 	$adminvatfee 	= (isset($extras['adminfee'])) ? round(($extras['adminfee'] * $VAT) / 100, 2) : 0;
	// 	$admintotal 	= $adminfee + $adminvatfee;

	// 	$delivery_rate 		= (isset($delivery_rate['amount'])) ? $delivery_rate['amount'] : 0;

	// 	$discountrate = 0;
	// 	$actual_amount = 0;

	// 	$discountdata = $this->db->select('discount_amount')->from('invoice')->where('inv_id', $id)->get()->row_array();

	// 	$discount = (float)($discountdata['discount_amount'] ?? 0);

	// 	if ($rowData['inv_type'] == '1') {

	// 		$actual_amount = $rowData['cost_value'];
	// 		$rowData['vat'] = round(($actual_amount * $VAT) / 100, 2);
	// 		$total_due = $actual_amount + $rowData['vat'];
	// 		$rowData['total_due'] = $total_due;
	// 	} else {

	// 		$base_amount  = $rowData3['cost_value'] ?? $rowData['cost_value'];

	// 		$actual_amount = $base_amount;
	// 		$taxable_amount = max(0, $base_amount - $discount);

	// 		if ($rowData['inv_type'] == '6') {
	// 			$rowData['vat'] = $rowData['vat'] ?? 0;
	// 		} else {
	// 			$rowData['vat'] = round(($taxable_amount * $VAT) / 100, 2);
	// 		}

	// 		$total_due = $taxable_amount + $rowData['vat'];
	// 		$rowData['total_due'] = $total_due;
	// 	}


	// 	if ($rowData['usertype'] == '6') {

	// 		$subtotalrate 	= $delivery_rate + $actual_amount + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee;
	// 		// $rowData['total_due']  = $subtotalrate + $rowData['vat'];
	// 		$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee;
	// 		$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal;
	// 	} else {

	// 		$subtotalrate 	= $delivery_rate + $actual_amount + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee + $assessmentfee + $adminfee;
	// 		$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee + $assessmentvatfee + $adminvatfee;
	// 		$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal + $assessmenttotal + $admintotal;
	// 	}

	// 	$this->db->update('invoice', ['total_cost'      => round($subtotalrate, 2), 'discount_amount' => round($discount, 2), 'vat' => round($vattotalrate, 2), 'total_amount'  => round($totalrate, 2)], ['inv_id' => $id]);

	// 	$html 			= $this->load->view('pdf/coc', (isset($pagedata) ? $pagedata : ''), true);
	// 	$pdfFilePath 	= $id . '.pdf';
	// 	$filePath 		= FCPATH . 'assets/inv_pdf/';

	// 	if (file_exists($filePath . $pdfFilePath)) unlink($filePath . $pdfFilePath);

	// 	$dompdf = new Dompdf();
	// 	$dompdf->loadHtml($html);
	// 	$dompdf->setPaper('A4', 'portrait');
	// 	$dompdf->render();
	// 	$output = $dompdf->output();
	// 	file_put_contents($filePath . $pdfFilePath, $output);

	// 	return $filePath . $pdfFilePath;
	// }

	public function cocreport($id, $title, $extras = [])
	{
		//$this->CC_Model->sentMail('rameshkumar@itflexians.com','PSAN Orders','entered the cocreport');

		$invoice_data  			= $this->db->select('*')->from('invoice_data_log')->where('inv_id', $id)->get()->row_array();

		$pagedata['settings']	= $this->Systemsettings_Model->getList('row');
		
		if (!empty($invoice_data)) {
			if ($invoice_data['vat_percentage'] != '') {
				$pagedata['settings']['vat_percentage'] = $invoice_data['vat_percentage'];
			} else {
				$this->db->update('invoice_data_log', ['vat_percentage' => $pagedata['settings']['vat_percentage']], ['inv_id' => $id]);
			}
		} else {
			$data['inv_id'] 		= $id;
			$data['vat_percentage'] = $pagedata['settings']['vat_percentage'];
			$this->db->insert('invoice_data_log', $data);
		}


		$pagedata['currency']   = $this->config->item('currency');

		$pagedata['rowData'] 	= $this->Coc_Model->getListPDF('row', ['id' => $id, 'status' => ['0', '1']]);

		$pagedata['rowData1'] 	= $this->Coc_Model->getPermissions('row');

		$pagedata['rowData2'] 	= $this->Coc_Model->getPermissions1('row');

		$pagedata['rowData3']	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $id)->where('type', '1')->get()->row_array();

		/** 23-11-2026 all line items, so the view can show the COC and PSAN unit price separately */
		$pagedata['lineItems']	= $this->db->select('*')->from('invoice_line_items')->where('inv_id', $id)->order_by('id', 'ASC')->get()->result_array();

		$pagedata['title'] 		= $title;

		$pagedata['extras'] 	= $extras;

		$pagedata['inv_id'] 	= $id;
		$VAT          			= $pagedata['settings']["vat_percentage"];
		$currency     			= $this->config->item('currency');
		$rowData 				= $pagedata['rowData'];
		$rowData3 				= $pagedata['rowData3'];

		$psanorder = $this->db->select('*')->from('psan_orders')->where('inv_id', $id)->get()->row_array();
		$pagedata['psanorder'] = $psanorder;

		//$this->CC_Model->sentMail('rameshkumar@itflexians.com','PSAN Orders', json_encode($psanorder));


		if ($rowData['inv_type'] == '1') {
			if ($rowData['coc_type'] == '2') {
				if ($rowData['delivery_type'] == '1') {
					$delivery_method = 24;
				} elseif ($rowData['delivery_type'] == '2') {
					$delivery_method = 17;
				} elseif ($rowData['delivery_type'] == '3') {
					$delivery_method = 2;
				} else {
					$delivery_method = '';
				}
				$delivery_rate 	= 	$this->db->select('amount')->from('rates')->where('id', $delivery_method)->get()->row_array();
				if (isset($rowData['delivery_cost']) && $rowData['delivery_cost'] !== '') {
					$delivery_rate = ['amount' => $rowData['delivery_cost']]; //[30-11-2026] fee charged on the order, not today's rate
				}
				$deliverrate 	= 	$delivery_rate['amount'];
			}
		}
		/** 30-11-2026 pdf/coc view needs the delivery rate for the courier line and totals */
		$pagedata['delivery_rate'] = (isset($delivery_rate['amount'])) ? $delivery_rate : ['amount' => 0];

		$latesubtotalamount 	= (isset($extras['latesubtotalamount'])) ? $extras['latesubtotalamount'] : 0;
		$latediscount		 	= (isset($extras['latediscount'])) ? $extras['latediscount'] : 0;
		$latevatamount 			= (isset($extras['latevatamount'])) ? $extras['latevatamount'] : 0;
		$latetotalamount 		= (isset($extras['latetotalamount'])) ? $extras['latetotalamount'] : 0;
		$cardfee 				= (isset($extras['cardfee'])) ? $extras['cardfee'] : 0;
		$cardvatfee 			= (isset($extras['cardfee'])) ? round(($extras['cardfee'] * $VAT) / 100, 2) : 0;
		$cardtotal 				= $cardfee + $cardvatfee;

		$deliveryfee 			= (isset($extras['deliveryfee'])) ? $extras['deliveryfee'] : 0;
		$deliveryvatfee 		= (isset($extras['deliveryfee'])) ? round(($extras['deliveryfee'] * $VAT) / 100, 2) : 0;
		$deliverytotal 			= $deliveryfee + $deliveryvatfee;

		$specialisationsfee 	= (isset($extras['specialisationsfee'])) ? $extras['specialisationsfee'] * $extras['specialisationsqty'] : 0;
		$specialisationsvatfee 	= (isset($extras['specialisationsfee'])) ? round(($extras['specialisationsfee'] * $extras['specialisationsqty'] * $VAT) / 100, 2) : 0;
		$specialisationstotal 	= $specialisationsfee + $specialisationsvatfee;

		$assessmentfee 		= (isset($extras['assessmentfee'])) ? $extras['assessmentfee'] : 0;
		$assessmentvatfee 	= (isset($extras['assessmentfee'])) ? round(($extras['assessmentfee'] * $VAT) / 100, 2) : 0;
		$assessmenttotal 	= $assessmentfee + $assessmentvatfee;

		/** 08-05-2026 */
		$adminfee 		= (isset($extras['adminfee'])) ? $extras['adminfee'] : 0;
		$adminvatfee 	= (isset($extras['adminfee'])) ? round(($extras['adminfee'] * $VAT) / 100, 2) : 0;
		$admintotal 	= $adminfee + $adminvatfee;

		$delivery_rate 		= (isset($delivery_rate['amount'])) ? $delivery_rate['amount'] : 0;
		$discountdata = $this->db->select('discount_amount')->from('invoice')->where('inv_id', $id)->get()->row_array();
		$discount = (float)($discountdata['discount_amount'] ?? 0);

		$actual_amount = 0;
		$psan_cost = 0;
		$coc_cost = 0;

		if ($rowData['inv_type'] == '1') {

			$psan_cost = !empty($psanorder)	? (float) ($psanorder['cost_value'] ?? 0) : 0;
			$coc_cost = (float) ($rowData['cost_value'] ?? 0);
			$base_amount = $psan_cost + $coc_cost;

			$taxable_amount = max(0, $base_amount - $discount) + $delivery_rate; //[30-11-2026] VAT and total include the delivery fee

			$rowData['vat'] = round(($taxable_amount * $VAT) / 100, 2);
			$total_due = $taxable_amount + $rowData['vat'];
			$rowData['total_due'] = $total_due;

		} else {
			
			$base_amount  = $rowData3['cost_value'] ?? $rowData['cost_value'];
			$actual_amount = $base_amount;
			$taxable_amount = max(0, $base_amount - $discount);

			if ($rowData['inv_type'] == '6') {
				$rowData['vat'] = $rowData['vat'] ?? 0;
			} else {
				$rowData['vat'] = round(($taxable_amount * $VAT) / 100, 2);
			}

			$total_due = $taxable_amount + $rowData['vat'];
			$rowData['total_due'] = $total_due;
		}

		$beforeinvoiceupdate = [
			'actual_amount' => $actual_amount,
			'discount' => $discount,
			'vat' => $rowData['vat'],
			'totalrate' => $rowData['total_due']
		];

		//$this->CC_Model->sentMail('rameshkumar@itflexians.com','Before Invoice Update', json_encode($beforeinvoiceupdate));


		if ($rowData['usertype'] == '6') {

			$subtotalrate 	= $delivery_rate + $actual_amount + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee;
			// $rowData['total_due']  = $subtotalrate + $rowData['vat'];
			$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee;
			$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal;
		} else {
			$subtotalrate 	= $delivery_rate + $actual_amount + $latesubtotalamount + $cardfee + $deliveryfee + $specialisationsfee + $assessmentfee + $adminfee;
			$vattotalrate 	= $rowData['vat'] + $latevatamount + $cardvatfee + $deliveryvatfee + $specialisationsvatfee + $assessmentvatfee + $adminvatfee;
			$totalrate 		= $rowData['total_due'] + $latetotalamount + $cardtotal + $deliverytotal + $specialisationstotal + $assessmenttotal + $admintotal;
		}

		$afterinvoiceupdate =[
			'subtotalrate' => $subtotalrate,
			'discount' => $discount,
			'vattotalrate' => $vattotalrate,
			'totalrate' => $totalrate
		];



		//$this->CC_Model->sentMail('rameshkumar@itflexians.com','Before Invoice Update', json_encode($afterinvoiceupdate));


		$this->db->update('invoice', ['total_cost' => $subtotalrate, 'discount_amount' => $discount, 'vat' => $vattotalrate, 'total_amount' => $totalrate], ['inv_id' => $id]);


		$html 			= $this->load->view('pdf/coc', (isset($pagedata) ? $pagedata : ''), true);

		$pdfFilePath 	= $id . '.pdf';

		$filePath 		= FCPATH . 'assets/inv_pdf/';



		if (file_exists($filePath . $pdfFilePath)) {
			// echo $filePath.$pdfFilePath;exit();
			unlink($filePath . $pdfFilePath);
		}



		$dompdf = new Dompdf();

		$dompdf->loadHtml($html);

		$dompdf->setPaper('A4', 'portrait');

		$dompdf->render();

		$output = $dompdf->output();

		file_put_contents($filePath . $pdfFilePath, $output);



		return $filePath . $pdfFilePath;
	}

	function base64conversion($path)
	{
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$data = file_get_contents($path);
		return 'data:image/' . $type . ';base64,' . base64_encode($data);
	}


	function currencyconvertor($currency)
	{
		$amount 	= number_format(floor($currency * 100) / 100, 2, ".", "");
		$lastchr	= $amount[strlen($amount) - 1];

		if ($lastchr < 5) {
			$amount[strlen($amount) - 1] = '0';
		} else {
			$amount[strlen($amount) - 1] = '5';
		}

		return $amount;
	}

	function stockformat($stocks)
	{
		sort($stocks);
		$result = '';

		for ($i = 0; $i < count($stocks); $i++) {
			if ($i == 0) $result .= $stocks[$i];
			elseif ($stocks[$i] != $stocks[$i - 1] + 1) $result .= ', ' . $stocks[$i];
			elseif ($stocks[$i] != $stocks[$i + 1] - 1 || $i == count($stocks) - 1) $result .= ' - ' . $stocks[$i];
		}

		return '(' . $result . ')';
	}

	public function fnbList($type, $requestdata = [])
	{

		$this->db->select('fnb.*');
		$this->db->from('fnb_transaction fnb');

		if (isset($requestdata['merchantid'])) 		$this->db->where('fnb.merchantorder_id', $requestdata['merchantid']);

		if ($type == 'count') {
			$result = $this->db->count_all_results();
		} else {
			$query = $this->db->get();

			if ($type == 'all') 		$result = $query->result_array();
			elseif ($type == 'row') 	$result = $query->row_array();
		}

		return $result;
	}

	public function fnbAction($data = [])
	{

		$datetime		= 	date('Y-m-d H:i:s');

		if (isset($data['userid'])) 			$request['user_id'] 			= $data['userid'];
		if (isset($data['vat'])) 			$request['vat'] 				= $data['vat'];
		if (isset($data['delivery_type'])) 	$request['delivery_type'] 		= $data['delivery_type'];
		if (isset($data['total_due'])) 		$request['total_due'] 			= $data['total_due'];
		if (isset($data['coc_type'])) 		$request['coc_type'] 			= $data['coc_type'];
		if (isset($data['cost_value'])) 		$request['cost_value'] 			= $data['cost_value'];
		if (isset($data['quantity'])) 		$request['quantity'] 			= $data['quantity'];
		if (isset($data['delivery_cost'])) 	$request['delivery_cost'] 		= $data['delivery_cost'];
		if (isset($data['permittedcoc'])) 	$request['permittedcoc'] 		= $data['permittedcoc'];
		if (isset($data['page_type'])) 		$request['page_type'] 			= $data['page_type'];
		if (isset($data['user_type'])) 		$request['user_type'] 			= $data['user_type'];

		$request['created_at'] = $datetime;

		if ($request) {
			$this->db->insert('fnb_transaction', $request);
			$merchantid = $this->db->insert_id();
		}
		return $merchantid;
	}

	public function update_OTAK($user_id, $email, $otak)
	{
		$this->db->update('users', ['otak' => $otak], ['id' => $user_id]);
		return true;
	}
}
