<?php

if(!defined('BASEPATH')) exit('No direct script access allowed');

//To load .env file
function load_env($path=__DIR__ . '/../../.env')
{
    static $loaded = false;
    if ($loaded) {
        return; 
    }
    $loaded = true;

    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (strpos($line, '=') === false) continue;

        list($name, $value) = explode('=', $line, 2);

        $name = trim($name);
        $value = trim($value);

        $value = trim($value, "\"'");

        putenv("$name=$value");
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}
