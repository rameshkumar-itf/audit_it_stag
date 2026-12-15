<?php

defined('BASEPATH') OR exit('No direct script access allowed');



/*

| -------------------------------------------------------------------------

| Hooks

| -------------------------------------------------------------------------

| This file lets you define "hooks" to extend CI without hacking the core

| files.  Please see the user guide for info:

|

|	https://codeigniter.com/user_guide/general/hooks.html

|

*/

// Maintenance Mode hook — fires on every request
$hook['post_controller_constructor'][] = [
    'class'    => 'MaintenanceHook',
    'function' => 'check',
    'filename' => 'MaintenanceHook.php',
    'filepath' => 'hooks',
    'params'   => [],
];
