<?php
//###########
///Logging errors
//###########
/////////////////////////Logging Minor Errors:
function log_minor($log_size_split, $log_minor_active, $complaint) {
	if ($log_minor_active == true) {
		$log_count = 0;
		if(file_exists("logs/minor_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/minor_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
		while (filesize("logs/minor_probs_".$log_count.".txt") > $log_size_split) {
			$log_count++;
			if(file_exists("logs/minor_probs_".$log_count.".txt") == false) {
				$xio = fopen("logs/minor_probs_".$log_count.".txt", "x");
				flock($xio, LOCK_EX);
				flock($xio, LOCK_UN);
				fclose($xio);
			}
		}
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".gmdate("m/d/Y g:i:s A")."\r\n";
			$xio = fopen("logs/minor_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
/////////////////////////Logging Major Errors:
function log_major($log_size_split, $log_major_active, $complaint) {
	if ($log_major_active == true) {
		$log_count = 0;
		if(file_exists("logs/major_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/major_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
		while (filesize("logs/major_probs_".$log_count.".txt") > $log_size_split) {
			$log_count++;
			if(file_exists("logs/major_probs_".$log_count.".txt") == false) {
				$xio = fopen("logs/major_probs_".$log_count.".txt", "x");
				flock($xio, LOCK_EX);
				flock($xio, LOCK_UN);
				fclose($xio);
			}
		}
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".gmdate("m/d/Y g:i:s A")."\r\n";
			$xio = fopen("logs/major_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
/////////////////////////Logging PHP Errors:
function log_php_err($log_size_split, $log_php_active, $complaint) {
	if ($log_php_active == true) {
		$log_count = 0;
		if(file_exists("logs/php_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/php_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
		while (filesize("logs/php_probs_".$log_count.".txt") > $log_size_split) {
			$log_count++;
			if(file_exists("logs/php_probs_".$log_count.".txt") == false) {
				$xio = fopen("logs/php_probs_".$log_count.".txt", "x");
				flock($xio, LOCK_EX);
				flock($xio, LOCK_UN);
				fclose($xio);
			}
		}
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".gmdate("m/d/Y g:i:s A")."\r\n";
			$xio = fopen("logs/php_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
?>