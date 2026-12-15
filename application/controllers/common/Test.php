<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        //[24-11-2026 security] Server diagnostics: command line only. Over the web they return 404.
        if (!is_cli()) {
            show_404();
        }

        // Load DB in each request
        $this->load->database();
    }

    // This will simulate a slow query
    public function newpage()
    {

        if (session_status() === PHP_SESSION_ACTIVE) {
        echo "Session is active<br>";
        } else {
        echo "No active session<br>";
        }
        echo "Connecting to Database<br>";

         // Start timer
        $start = microtime(true);        

        // Run query
        $query = $this->db->query("SELECT SLEEP(60) as slow;");
        $row = $query->row();

        // End timer
        $end = microtime(true);

        // Calculate elapsed seconds
        $elapsed = round($end - $start);

        echo "Slow query finished. Waited for " . $elapsed . " seconds";

    }

    // This will simulate a normal query
    public function secondpage()
    {

        if (session_status() === PHP_SESSION_ACTIVE) {
        echo "Session is active<br>";
        } else {
        echo "No active session<br>";
        }
        
        echo "Connecting to Database<br>";
        $query = $this->db->query("SELECT NOW() as `current_time`");
        $row = $query->row();
        echo "Second page fast query loaded at: " . $row->current_time;

        
       /* $query = $this->db->query("SELECT SYSDATE() as `current_time`");
        $row = $query->row();
        echo "Fast query at: " . $row->current_time;*/
    }

    public function server_check()
    {
        echo "<pre>";

        echo "===== PHP INFORMATION =====\n";
        echo "PHP Version: " . phpversion() . "\n\n";


        echo "===== IMAGEMAGICK CHECK =====\n";

        $magick  = shell_exec("magick -version 2>&1");
        $convert = shell_exec("convert -version 2>&1");

        if ($magick) {
            echo "ImageMagick (magick command):\n";
            echo $magick . "\n";
        } else {
            echo "magick command NOT found\n\n";
        }

        if ($convert) {
            echo "ImageMagick (convert command):\n";
            echo $convert . "\n";
        } else {
            echo "convert command NOT found\n\n";
        }

        echo "===== MAGICK PATH CHECK =====\n";

        $whichMagick = shell_exec("which magick 2>&1");
        echo "PHP magick path: " . $whichMagick . "\n";

        $envPath = getenv('PATH');
        echo "PHP PATH: " . $envPath . "\n\n";

        echo "===== DIRECT PATH TEST =====\n";

        echo shell_exec("/usr/bin/magick -version 2>&1");


        echo "===== GHOSTSCRIPT CHECK =====\n";

        $gs = shell_exec("gs --version 2>&1");

        if ($gs) {
            echo "Ghostscript Version: " . $gs . "\n\n";
        } else {
            echo "Ghostscript NOT installed\n\n";
        }


        echo "===== EXEC FUNCTION CHECK =====\n";

        if (function_exists('exec')) {
            echo "exec() function ENABLED\n\n";
        } else {
            echo "exec() function DISABLED\n\n";
        }


        echo "===== TEMP FOLDER PERMISSION =====\n";

        $temp = FCPATH . "temp/";

        if (file_exists($temp)) {
            if (is_writable($temp)) {
                echo "Temp folder writable\n";
            } else {
                echo "Temp folder NOT writable\n";
            }
        } else {
            echo "Temp folder does not exist\n";
        }

        echo "</pre>";
    }

     public function image_test(){

        $path = FCPATH . 'assets/images/authenticationlogo.png';
        
        echo "<h3>STEP 1: File Exists</h3>";
        echo file_exists($path) ? "YES<br>" : "NO<br>";

        echo "<h3>STEP 2: File Size</h3>";
        $data = file_get_contents($path);
        echo "Size: " . strlen($data) . "<br>";

        echo "<h3>STEP 3: Base64 Test (Browser)</h3>";
        $base64 = 'data:image/png;base64,' . base64_encode($data);
        echo '<img src="'.$base64.'" style="width:200px;"><br>';

        echo "<h3>STEP 4: Direct File Path</h3>";
        echo '<img src="file://'.$path.'" style="width:200px;"><br>';

        echo "<h3>STEP 5: Imagick Extension</h3>";
        echo extension_loaded('imagick') ? "IMAGICK LOADED<br>" : "IMAGICK NOT LOADED<br>";

        echo "<h3>STEP 6: Disable ImageMagick Test</h3>";
        putenv('MAGICK_CONFIGURE_PATH=/dev/null');
        putenv('MAGICK_CODER_MODULE_PATH=/dev/null');

        $data2 = file_get_contents($path);
        $base642 = 'data:image/png;base64,' . base64_encode($data2);
        echo '<img src="'.$base642.'" style="width:200px;"><br>';
    }


     public function png_diagnose()
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        echo "<pre>";

        $file = FCPATH . 'assets/images/authenticationlogo.png';

        echo "==============================\n";
        echo " PNG FULL SERVER DIAGNOSTIC\n";
        echo "==============================\n\n";

        /*
        |--------------------------------------------------------------------------
        | 1. FILE EXISTS
        |--------------------------------------------------------------------------
        */

        echo "1. FILE CHECK\n";
        echo "---------------------------------\n";

        if (!file_exists($file)) {
            echo "PNG FILE NOT FOUND\n";
            exit;
        }

        echo "File Exists : YES\n";
        echo "File Size   : " . filesize($file) . " bytes\n";
        echo "Readable    : " . (is_readable($file) ? 'YES' : 'NO') . "\n";
        echo "Writable    : " . (is_writable($file) ? 'YES' : 'NO') . "\n\n";

        /*
        |--------------------------------------------------------------------------
        | 2. MIME TYPE CHECK
        |--------------------------------------------------------------------------
        */

        echo "2. MIME TYPE CHECK\n";
        echo "---------------------------------\n";

        $mime = mime_content_type($file);
        echo "Mime Type : " . $mime . "\n\n";

        /*
        |--------------------------------------------------------------------------
        | 3. IMAGE INFO CHECK
        |--------------------------------------------------------------------------
        */

        echo "3. GETIMAGESIZE CHECK\n";
        echo "---------------------------------\n";

        $info = @getimagesize($file);

        if ($info) {
            echo "Width  : " . $info[0] . "\n";
            echo "Height : " . $info[1] . "\n";
            echo "Type   : " . image_type_to_mime_type($info[2]) . "\n";
        } else {
            echo "FAILED : getimagesize()\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 4. GD LIBRARY CHECK
        |--------------------------------------------------------------------------
        */

        echo "4. GD LIBRARY CHECK\n";
        echo "---------------------------------\n";

        if (extension_loaded('gd')) {

            echo "GD Enabled : YES\n";

            $gd = gd_info();

            echo "PNG Support : ";
            echo isset($gd['PNG Support']) && $gd['PNG Support']
                ? 'YES'
                : 'NO';

            echo "\n";

            $img = @imagecreatefrompng($file);

            if ($img) {
                echo "PNG Load via GD : SUCCESS\n";

                imagedestroy($img);
            } else {
                echo "PNG Load via GD : FAILED\n";
            }

        } else {

            echo "GD Extension NOT Enabled\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 5. IMAGICK CHECK
        |--------------------------------------------------------------------------
        */

        echo "5. IMAGICK CHECK\n";
        echo "---------------------------------\n";

        if (extension_loaded('imagick')) {

            echo "Imagick Extension : LOADED\n";

            try {

                $imagick = new Imagick($file);

                echo "PNG Read via Imagick : SUCCESS\n";

                echo "Format : " . $imagick->getImageFormat() . "\n";

                echo "Width  : " . $imagick->getImageWidth() . "\n";

                echo "Height : " . $imagick->getImageHeight() . "\n";

                echo "Alpha Channel : ";

                echo $imagick->getImageAlphaChannel()
                    ? "YES"
                    : "NO";

                echo "\n";

            } catch (Exception $e) {

                echo "Imagick ERROR : \n";
                echo $e->getMessage() . "\n";
            }

        } else {

            echo "Imagick Extension NOT Installed\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 6. IMAGEMAGICK BINARY CHECK
        |--------------------------------------------------------------------------
        */

        echo "6. IMAGEMAGICK CLI CHECK\n";
        echo "---------------------------------\n";

        $version = shell_exec("magick -version 2>&1");

        if ($version) {

            echo $version . "\n";

        } else {

            echo "magick command NOT found\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 7. PNG CONVERSION TEST
        |--------------------------------------------------------------------------
        */

        echo "7. PNG CONVERSION TEST\n";
        echo "---------------------------------\n";

        $output = FCPATH . 'temp/test_output.jpg';

        @unlink($output);

        $cmd = "magick " . escapeshellarg($file) . " " . escapeshellarg($output) . " 2>&1";

        $result = shell_exec($cmd);

        if (file_exists($output)) {

            echo "PNG Convert SUCCESS\n";

            echo "Output Size : " . filesize($output) . " bytes\n";

        } else {

            echo "PNG Convert FAILED\n";

            echo $result . "\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 8. POLICY.XML CHECK
        |--------------------------------------------------------------------------
        */

        echo "8. POLICY.XML CHECK\n";
        echo "---------------------------------\n";

        $policy = shell_exec("find /etc -name policy.xml 2>/dev/null");

        if ($policy) {

            echo $policy . "\n";

        } else {

            echo "policy.xml NOT found\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 9. MEMORY CHECK
        |--------------------------------------------------------------------------
        */

        echo "9. PHP MEMORY CHECK\n";
        echo "---------------------------------\n";

        echo "memory_limit      : " . ini_get('memory_limit') . "\n";
        echo "upload_max_filesize : " . ini_get('upload_max_filesize') . "\n";
        echo "post_max_size     : " . ini_get('post_max_size') . "\n";

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 10. TRANSPARENCY TEST
        |--------------------------------------------------------------------------
        */

        echo "10. TRANSPARENCY TEST\n";
        echo "---------------------------------\n";

        try {

            $im = imagecreatefrompng($file);

            imagesavealpha($im, true);

            $rgba = imagecolorat($im, 0, 0);

            $alpha = ($rgba & 0x7F000000) >> 24;

            echo "Alpha Value : " . $alpha . "\n";

            if ($alpha > 0) {
                echo "Transparency Detected : YES\n";
            } else {
                echo "Transparency Detected : NO\n";
            }

            imagedestroy($im);

        } catch (Exception $e) {

            echo "Transparency Test Failed\n";
        }

        echo "\n";

        /*
        |--------------------------------------------------------------------------
        | 11. WEB ACCESS TEST
        |--------------------------------------------------------------------------
        */

        echo "11. WEB ACCESS TEST\n";
        echo "---------------------------------\n";

        $url = base_url('assets/images/authenticationlogo.png');

        echo "Browser URL:\n";
        echo $url . "\n\n";

        echo "Open manually in browser.\n\n";

        /*
        |--------------------------------------------------------------------------
        | 12. BASE64 RENDER TEST
        |--------------------------------------------------------------------------
        */

        echo "12. BASE64 RENDER TEST\n";
        echo "---------------------------------\n";

        $data = base64_encode(file_get_contents($file));

        echo "</pre>";

        echo '<img src="data:image/png;base64,'.$data.'" style="max-width:300px;border:1px solid #ccc;">';
    }
}
