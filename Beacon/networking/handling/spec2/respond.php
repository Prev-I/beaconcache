<?php
//////////////////
//###########
//#This page is for
//#determining the
//#output responses.
//###########
//////////////////I - Informational Response:
function output_info($gnutella_vs, $g1_iftrue, $g2_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3) {
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			/*if ($info_field_3 == "raza") {
				if ($g1_iftrue == true && $g2_iftrue == true) {
					if ($gnutella_vs == "gnutella2") {
						$output .= "I|pong|".$cache_ver."|".$g2_iftrue."\r\n";		//Workaround To Get Shareaza To See This Cache Supports Gnutella2  --  Check This To See If Even Needed!
					}
					else {
						$output .= "I|pong|".$cache_ver."|".$g1_iftrue."-".$g2_iftrue."\r\n";
					}
				}
				elseif ($g1_iftrue == false && $g2_iftrue == true) {
					$output .= "I|pong|".$cache_ver."|".$g2_iftrue."\r\n";
				}
				elseif ($g1_iftrue == true && $g2_iftrue == false) {
					$output .= "I|pong|".$cache_ver."|".$g1_iftrue."\r\n";
				}
			}
			else {*/
			if ($g1_iftrue == "gnutella" && $g2_iftrue == "gnutella2") {
			$output .= "I|pong|".$cache_ver."|".$g1_iftrue."-".$g2_iftrue."\r\n";
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue != "gnutella2") {
			$output .= "I|pong|".$cache_ver."|".$g1_iftrue."\r\n";
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue == "gnutella2") {
			$output .= "I|pong|".$cache_ver."|".$g2_iftrue."\r\n";
			}
			//}
		}
		else {
			//$output = false;
			//$log_major .= "Bad Informational Response Lookup - Field 1: Pong - Field: 2 Error"."\r\n";
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			if ($info_field_3 == "already") {	//URL Already In The Cache
				$output .= "I|update|"."OK"."|URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {	//URL Already In The Cache
				$output .= "I|update|"."OK"."|IP already updated"."\r\n";
			}
			else {
				$output .= "I|update|"."OK"."\r\n";
			}
		}
		if ($info_field_2 == "ok_safe") {
			$output = "OK"."\r\n";
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			if ($info_field_3 == "early") {
				$output .= "I|WARNING|"."You came back too early"."\r\n";	//Too Early
			}
			elseif ($info_field_3 == "rejected_ip") {	//Rejected IP
				$output .= "I|update|WARNING|"."Invalid host"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {	//Rejected URL
				$output .= "I|update|WARNING|"."Invalid URL"."\r\n";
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
function output_url($alt_cache, $age) {
if ($alt_cache) {
	$output = "U|".$alt_cache;
	if ($age == true) {
		$output.= "|".$age;		//Adding The Age.
	}
	else {
		$output.= "|"."1";	//Defaults To The Age Of 1 Second If None Present.
	}
return $output;
}
}
//////////////////H - Hosts:
function output_host($host, $age, $cluster) {
if ($host) {
	$output = "H|".$host;
	if ($cluster == false) {
		if ($age == true) {
			$output.= "|".$age;		//Adding The Age.
		}
		else {
			$output.= "|"."1";		//Defaults To The Age Of 1 Second If None Present.
		}
	}
	elseif ($cluster == true) {
		if ($age == true) {
			$output.= "|".$age."|".$cluster;		//Adding The Age.
		}
		else {
			$output.= "|"."1"."|".$cluster;			//Defaults To The Age Of 1 Second If None Present.
		}
	}
return $output;
}
}
?>