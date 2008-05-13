<?php
if ($single_thread == true) {
	flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
	fclose($altreader111122);
}
?>