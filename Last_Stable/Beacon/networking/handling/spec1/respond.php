<?php
//////////////////
//###########
//#This page is for determining the output responses.
//Code needs cleaning up as some many if statements are commented out.
//###########
//////////////////I - Informational Response:
function output_info_old($g1_iftrue, $g2_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3) {
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			$output .= "PONG ".$cache_ver."\r\n";
			}
		else {
			//$output .= false;
			//$log_major .= "Bad Informational Response Lookup - Field 1: Pong - Field: 2 Error"."\r\n";
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			$output .= "OK"."\r\n";
			}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			$output .= "WARNING: ";
			if ($info_field_3 == "early") {
				$output .= "You came back too early"."\r\n";	//Too Early
			}
			elseif ($info_field_3 == "rejected_ip") {	//Rejected IP
				$output .= "Rejected IP"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {	//Rejected URL
				$output .= "Rejected URL"."\r\n";
			}
			elseif ($info_field_3 == "already") {	//URL Already In The Cache
				$output .= "URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {	//URL Already In The Cache
				$output .= "IP already updated"."\r\n";
			}
			else {
			//$output = false;
			//$log_major .= "Bad Informational Response Lookup - Field 1: Update - Field 2: Warning - Field: 3 Error"."\r\n";
			}
		}
		else {
			//$output = false;
			//$log_major .= "Bad Informational Response Lookup - Field 1: Update - Field: 2 Error"."\r\n";
		}
	}
	else {
	//$output = false;
	//$log_major .= "Bad Informational Response Lookup - Field: 1 Error"."\r\n";
	}
//Carrying The Errors To The Output.
//if ($log_major == true) {
//	$output = "!|".$log_major;
//}
//else {
//	$log_major = false;
//}
return $output;
}
//////////////////U - URLs:
function output_url_old($alt_cache) {
if ($alt_cache) {
	$output = $alt_cache;
return $output;
}
}
//////////////////H - Hosts:
function output_host_old($host) {
if ($host) {
	$output = $host;
	}
return $output;
}
?>