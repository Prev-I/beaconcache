<?php
//###########
///Logging errors
//###########
function log_minor($log_minor_active, $complaint) {
if ($log_minor_active == true) {
	if(file_exists("logs/minor_probs.txt") == false) {
		$xio = fopen("logs/minor_probs.txt", "x");
		flock($xio, LOCK_EX);
		flock($xio, LOCK_UN);
		fclose($xio);
	}
	if (!empty($complaint) == true) {
		$complaint .= " / Timestamp: ".date("r")."\r\n";
		$xio = fopen("logs/minor_probs.txt", "a+");
		flock($xio, LOCK_EX);
		fwrite($xio, $complaint);
		flock($xio, LOCK_UN);
		fclose($xio);
	}
}
}
function log_major($log_major_active, $complaint) {
if ($log_major_active == true) {
	if(file_exists("logs/major_probs.txt") == false) {
		$xio = fopen("logs/major_probs.txt", "x");
		flock($xio, LOCK_EX);
		flock($xio, LOCK_UN);
		fclose($xio);
	}
	if (!empty($complaint) == true) {
		$complaint .= " / Timestamp: ".date("r")."\r\n";
		$xio = fopen("logs/major_probs.txt", "a+");
		flock($xio, LOCK_EX);
		fwrite($xio, $complaint);
		flock($xio, LOCK_UN);
		fclose($xio);
	}
}
}
?>