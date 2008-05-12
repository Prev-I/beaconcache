<?php
//###########
///Logging errors
//###########
function log_minor($log_minor_active, $complaint) {
	$log_count = 0;
	if(file_exists("logs/minor_probs_".$log_count.".txt") == false) {
		$xio = fopen("logs/minor_probs_".$log_count.".txt", "x");
		flock($xio, LOCK_EX);
		flock($xio, LOCK_UN);
		fclose($xio);
	}
	while (filesize("logs/minor_probs_".$log_count.".txt") > 512000) {
		$log_count++;
		if(file_exists("logs/minor_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/minor_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
	if ($log_count >= 1) {
		$log_count = $log_count - 1;
	}
	if ($log_minor_active == true) {
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".date("r")."\r\n";
			$xio = fopen("logs/minor_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
function log_major($log_major_active, $complaint) {
	$log_count = 0;
	if(file_exists("logs/major_probs_".$log_count.".txt") == false) {
		$xio = fopen("logs/major_probs_".$log_count.".txt", "x");
		flock($xio, LOCK_EX);
		flock($xio, LOCK_UN);
		fclose($xio);
	}
	while (filesize("logs/major_probs_".$log_count.".txt") > 512000) {
		$log_count++;
		if(file_exists("logs/major_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/major_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
	if ($log_count >= 1) {
		$log_count = $log_count - 1;
	}
	if ($log_major_active == true) {
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".date("r")."\r\n";
			$xio = fopen("logs/major_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
?>