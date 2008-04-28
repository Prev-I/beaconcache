<?php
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