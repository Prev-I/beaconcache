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
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			$output .= "PONG ".$cache_ver."\r\n";				//PONG Beacon Cache X.X.X
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			$output .= "OK"."\r\n";								//OK
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			$output .= "WARNING: ";
			if ($info_field_3 == "rejected_ip") {				//Rejected IP
				$output .= "Rejected IP"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {			//Rejected URL (*DISABLED*)
				$output .= "Rejected URL"."\r\n";
			}
			if ($info_field_3 == "invalid_ip") {				//Invalid IP
				$output .= "Invalid IP"."\r\n";
			}
			elseif ($info_field_3 == "invalid_url") {			//Invalid URL
				$output .= "Invalid URL"."\r\n";
			}
			elseif ($info_field_3 == "already") {				//URL Already In The Cache (*DISABLED*)
				$output .= "URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {			//IP Already In The Cache
				$output .= "IP already updated"."\r\n";
			}
		}
	}
	elseif ($info_field_1 == "bad") {
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			$output .= "WARNING: ";
			if ($info_field_3 == "early") {						//Too Early
				$output .= "You came back too early"."\r\n";
			}
			elseif ($info_field_3 == "browser") {				//Web Browsers Not Allowed To Update An IP
				$output .= "Web Browsers Not Allowed To Update An IP"."\r\n";
			}
			elseif ($info_field_3 == "mute") {					//MUTE_net on spec. 1 blocked.
				$output .= "Not a MWebCache"."\r\n";
			}
			elseif ($info_field_3 == "cli_missing") {			//Missing the client name!
				$output .= "Invalid Client"."\r\n";
			}
			elseif ($info_field_3 == "banned") {				//Banned client name!
				$output .= "Client BANNED"."\r\n";
			}
		}
	}
	return $output;
}
//////////////////URLs:
function output_url_old($alt_cache) {
	if ($alt_cache == true) {
		$output = $alt_cache;									//Outputting URLs
		return $output;
	}
	else {
		return false;
	}
}
//////////////////Hosts:
function output_host_old($host) {
	if ($host == true) {
		$output = $host;										//Outputting IPs
		return $output;
	}
	else {
		return false;
	}
}
?>