<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Test extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // ─────────────────────────────────────────────────────────────
    // Slow-query test (existing)
    // URL: /test/newpage
    // ─────────────────────────────────────────────────────────────
    public function newpage()
    {
        $query = $this->db->query("SELECT SLEEP(60) as slow;");
        $row   = $query->row();
        echo "Slow query finished. Value: " . $row->slow;
    }

    // ─────────────────────────────────────────────────────────────
    // Preview the application form as plain HTML in the browser
    // URL: /test/application_view
    // ─────────────────────────────────────────────────────────────
    // public function application_view()
    // {
    //     $this->load->view('pdf/application');
    // }

    // ─────────────────────────────────────────────────────────────
    // Generate & stream the Application PDF inline in the browser
    // URL: /test/application_pdf
    // ─────────────────────────────────────────────────────────────
    public function application_pdf()
    {
        $this->load->library('pdf');

        $html = $this->load->view('pdf/application', [], true);

        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();

        // Attachment => 0  →  opens inline inside the browser tab
        $this->pdf->stream('PIRB_Application_Form.pdf', ['Attachment' => 0]);
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // Download the Application PDF as a file
    // URL: /test/application_pdf_download
    // ─────────────────────────────────────────────────────────────
    public function application_pdf_download()
{
    $this->load->library('pdf');

    $html = $this->load->view('pdf/application', [], true);

    $this->pdf->loadHtml($html);
    $this->pdf->setPaper('A4', 'portrait');
    $this->pdf->render();

    // Display PDF inline in the browser
    $this->pdf->stream('PIRB_Application_Form.pdf', ['Attachment' => 0]);
    exit;
}




    public function application_view()
    {
        $data = array();
        $ticked = array();

        $html = $this->load->view('pdf/application', array(
            'data'   => $data,
            'ticked' => $ticked
        ), true);

        echo $html;
    }
 public function send_email()
    {
        $to = 'girigps333@gmail.com';
        $subject = 'Test Email from PIRB System - ' . date('d-m-Y H:i:s');
        $message = '<h3>Test Email</h3>'
                 . '<p>Hello,</p>'
                 . '<p>This is a test email sent from the PIRB system to verify email delivery.</p>'
                 . '<p><strong>Recipient:</strong> ' . $to . '</p>'
                 . '<p><strong>Sent at:</strong> ' . date('Y-m-d H:i:s') . '</p>'
                 . '<p>Regards,<br>PIRB System</p>';

        $this->load->library('email');

        // SMTP Configuration
        $config['protocol']    = 'smtp';
        $config['smtp_host']   = $this->config->item('SMTP_HOST');
        $config['smtp_port']   = 587;
        $config['smtp_user']   = $this->config->item('SMTP_USER');
        $config['smtp_pass']   = $this->config->item('SMTP_PASS');
        $config['smtp_crypto'] = 'tls';
        $config['mailtype']    = 'html';
        $config['charset']     = 'utf-8';
        $config['wordwrap']    = TRUE;
        $config['newline']     = "\r\n";
        $config['crlf']        = "\r\n";

        $this->email->initialize($config);

        $from_email = $this->config->item('SMTP_USER');
        if (empty($from_email)) {
            $from_email = 'please_do_not_reply@pirb.co.za';
        }
        $from_name = $this->config->item('mailname') ? $this->config->item('mailname') : 'PIRB Support';

        $this->email->from($from_email, $from_name);
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($message);

        echo '<div style="font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">';
        echo '<h2 style="color: #333; margin-top: 0;">Email Test to: <span style="color: #0066cc;">' . htmlspecialchars($to) . '</span></h2>';
        echo '<div style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 20px; font-size: 14px;">';
        echo '<div><strong>SMTP Host:</strong> ' . htmlspecialchars($config['smtp_host']) . '</div>';
        echo '<div><strong>SMTP Port:</strong> ' . htmlspecialchars($config['smtp_port']) . ' (' . htmlspecialchars($config['smtp_crypto']) . ')</div>';
        echo '<div><strong>SMTP User:</strong> ' . htmlspecialchars($config['smtp_user']) . '</div>';
        echo '<div><strong>From Email:</strong> ' . htmlspecialchars($from_email) . ' (' . htmlspecialchars($from_name) . ')</div>';
        echo '</div>';

        if ($this->email->send()) {
            echo '<div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">';
            echo '<h3 style="margin-top:0;">SUCCESS: Email sent successfully!</h3>';
            echo '<p style="margin-bottom:0;">Email has been accepted by the mail server for <strong>' . htmlspecialchars($to) . '</strong>. Please check your Inbox and Spam/Junk folder.</p>';
            echo '</div>';
        } else {
            echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">';
            echo '<h3 style="margin-top:0;">FAILED: Email could not be sent!</h3>';
            echo '<p style="margin-bottom:0;">See the detailed debugger output below to diagnose the issue.</p>';
            echo '</div>';
        }

        echo '<h3 style="margin-bottom: 10px;">Email Debugger Log:</h3>';
        echo '<div style="background-color: #1e1e1e; color: #00ff66; padding: 15px; border-radius: 5px; overflow-x: auto; font-family: Consolas, monospace; font-size: 13px; line-height: 1.5;">';
        echo '<pre style="margin: 0; white-space: pre-wrap;">';
        print_r($this->email->print_debugger());
        echo '</pre>';
        echo '</div>';
        echo '</div>';
    }
}

