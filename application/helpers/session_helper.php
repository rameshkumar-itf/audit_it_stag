<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function set_flash_message($type,$message)
{
    $CI =& get_instance();

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $CI->session->set_flashdata($type, $message);

    session_write_close();
}