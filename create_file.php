<?php 
	$currentDate = date("d-m-Y",strtotime('+3days'));
	echo $currentDate;
	$filePath = "assets/payment/payment_".$currentDate.".txt";

	$directory = dirname($filePath);
	if (!is_dir($directory)) {
		mkdir($directory, 0777, true);
	}

	$file = fopen($filePath, "a");

	if ($file) {
	    fwrite($file, 'data update' . PHP_EOL)
	    fclose($file);
	}
	// Check if the file was successfully opened
	// if ($file) {
	//     echo "File created successfully!";
	//     // Close the file
	//     fclose($file);
	// } else {
	//     echo "Failed to create the file.";
	// }
?>