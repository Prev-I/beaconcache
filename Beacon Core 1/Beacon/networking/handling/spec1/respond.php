<?php
//////////////////
//###########
//#This page is for
//#determining the
//#output responses.
//###########
//SPECIFICATION: 1
//###########
//////////////////Informational Response:
function output_info_old($g1_iftrue, $g2_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3) {
	global $log_size_split, $log_php_active;
	$output = null;
///Pong
	if ($info_field_1 == 'pong') {
	//Version Pong
		if ($info_field_2 == 'version') {
			$output .= 'PONG '.$cache_ver."\r\n";				//PONG Beacon Cache X.X.X
		}
		else {
			log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 ping mishandled'."\r\n");
		}
	}
///Update
	elseif ($info_field_1 == 'update') {
	//OK
		if ($info_field_2 == 'ok') {
			$output .= 'OK'."\r\n";								//OK
		}
	//WARNINGS
		elseif ($info_field_2 == 'warning') {
			$output .= 'WARNING: ';
			if ($info_field_3 == 'rejected_ip') {				//Rejected IP
				$output .= 'Rejected IP'."\r\n";
			}
			elseif ($info_field_3 == 'rejected_url') {			//Rejected URL (*DISABLED*)
				$output .= 'Rejected URL'."\r\n";
			}
			elseif ($info_field_3 == 'invalid_ip') {			//Invalid IP
				$output .= 'Invalid IP'."\r\n";
			}
			elseif ($info_field_3 == 'invalid_url') {			//Invalid URL
				$output .= 'Invalid URL'."\r\n";
			}
			elseif ($info_field_3 == 'already') {				//URL Already In The Cache (*DISABLED*)
				$output .= 'URL already updated'."\r\n";
			}
			elseif ($info_field_3 == 'ip_already') {			//IP Already In The Cache
				$output .= 'IP already updated'."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 update - warning - mishandled'."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 update - mishandled'."\r\n");
		}
	}
	elseif ($info_field_1 == 'bad') {
	//WARNINGS
		if ($info_field_2 == 'warning') {
			$output .= 'WARNING: ';
			if ($info_field_3 == 'early') {						//Too Early
				$output .= 'You came back too early'."\r\n";
			}
			elseif ($info_field_3 == 'browser') {				//Web Browsers Not Allowed To Update An IP
				$output .= 'Web Browsers Not Allowed To Update An IP'."\r\n";
			}
			elseif ($info_field_3 == 'mute') {					//MUTE_net on spec. 1 blocked.
				$output .= 'Not a MWebCache'."\r\n";
			}
			elseif ($info_field_3 == 'cli_missing') {			//Missing the client name!
				$output .= 'Invalid Client'."\r\n";
			}
			elseif ($info_field_3 == 'banned') {				//Banned client name!
				$output .= 'Client BANNED'."\r\n";
			}
			elseif ($info_field_3 == 'format') {				//Bad Request!
				$output .= 'Invalid Format'."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 bad - warning - mishandled'."\r\n");
			}
		}
		elseif ($info_field_2 == 'error') {
			$output .= 'ERROR: ';
			if ($info_field_3 == 'network') {						//Wrong Network
				$output .= 'Network not supported'."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 bad - error - mishandled'."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 bad - mishandled'."\r\n");
		}
	}
	else {
		log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec.1 no grouping - mishandled'."\r\n");
	}
	return $output;
}
//////////////////URLs:
function output_url_old($alt_cache) {
	global $log_size_split, $log_php_active;
	if ($alt_cache == true) {
		$output = $alt_cache;									//Outputting URLs
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec. 1 URL output mishandled'."\r\n");
		return false;
	}
}
//////////////////Hosts:
function output_host_old($host) {
	global $log_size_split, $log_php_active;
	if ($host == true) {
		$output = $host;										//Outputting IPs
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, 'ERROR MESSAGE: - (respond.php) spec. 1 Host output mishandled'."\r\n");
		return false;
	}
}
?>