<?php
////////Single Thread Check:
if ($thread_settings == false) {
	$thread_settings = SINGLE_THREAD;
}
switch ($thread_settings) {
	case "yes":
		$single_thread = true;
		break;
	case "no":
		$single_thread = false;
		break;
	default:
		$single_thread = true;
}
//Creating The "Shared" File...
if(file_exists("tracking/thread_track.dat") == false) {
	$createo = fopen("tracking/thread_track.dat", "x");
	flock($createo, LOCK_EX);
	flock($createo, LOCK_UN);
	fclose($createo);
}
//If One Thread Allowed....
if ($single_thread == true) {
	$altreader111122 = fopen("tracking/thread_track.dat", "r+");	//File With A Lock Can Be Processed By Only One Thread. :P
	flock($altreader111122, LOCK_EX);
}
?>