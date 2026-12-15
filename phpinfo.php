<?php


echo phpinfo();

if (extension_loaded('imagick')) {     
    $imagick = new Imagick();     
    $formats = $imagick->queryFormats('PNG*');     
    echo "PNG Support in PHP: " . (in_array('PNG', $formats) ? 'YES' : 'NO'); 
} else {     
    echo "Imagick extension not loaded in PHP."; 
}

?>