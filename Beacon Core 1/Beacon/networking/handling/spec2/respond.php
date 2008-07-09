<?php
//////////////////
//###########
//#This page is for
//#determining the
//#output responses.
//###########
//SPECIFICATION: 2
//###########
//////////////////I - Informational Response:
function output_info($gnutella_vs, $g1_iftrue, $g2_iftrue, $kad_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3, $other_nets_iftrue, $other_networks) {
	global $log_size_split, $log_php_active;
	$output = null;
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			if ($g1_iftrue == "gnutella") {
				$network_total_arr[] = "gnutella";
			}
			if ($g2_iftrue == "gnutella2") {
				$network_total_arr[] = "gnutella2";
			}
			if ($kad_iftrue == "kad") {
				$network_total_arr[] = "kad";
			}
			if ($other_nets_iftrue == true) {
				if (isset($other_networks) == true) {
					foreach($other_networks as $extended_networkaa) {
						$network_total_arr[] = $extended_networkaa;
					}
				}
			}
			$imploded_all_nets = implode("-", $network_total_arr);
			if (isset($imploded_all_nets) == true) {
				//PONG Line
				$output .= "I|pong|".$cache_ver."|".$imploded_all_nets."\r\n";	//Ping Line With Networks
				//'networks' Line:
				$output .= "I|"."networks";
				foreach($network_total_arr as $extended_networked) {
					$output .= "|".$extended_networked;
				}
				$output .= "\r\n";
			}
			else {
				//PONG Line
				$output .= "I|pong|".$cache_ver."\r\n";	//Ping Line Without Networks
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 pong - version - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 pong - mishandled"."\r\n");
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			if ($info_field_3 == "already") {									//URL Already In The Cache
				$output .= "I|update|"."OK"."|URL|WARNING|ALREADY"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {							//IP Already In The Cache
				$output .= "I|update|"."OK"."|HOST|WARNING|ALREADY"."\r\n";
			}
			elseif ($info_field_3 == "url_ok") {								//URL OK
				$output .= "I|update|"."OK"."|URL|GOOD"."\r\n";
			}
			elseif ($info_field_3 == "ip_ok") {									//IP OK
				$output .= "I|update|"."OK"."|HOST|GOOD"."\r\n";
			}
			else {																//OK
				$output .= "I|update|"."OK"."|GOOD"."\r\n";
			}
		}
		elseif ($info_field_2 == "ok_safe") {
			$output .= "OK"."\r\n";
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			if ($info_field_3 == "rejected_ip") {										//Rejected IP
				$output .= "I|update|"."OK"."|HOST|WARNING|BAD"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {									//Rejected URL
				$output .= "I|update|"."OK"."|URL|WARNING|BAD"."\r\n";
			}
			elseif ($info_field_3 == "invalid_ip") {									//Rejected IP
				$output .= "I|update|"."OK"."|HOST|WARNING|INVALID"."\r\n";
			}
			elseif ($info_field_3 == "invalid_url") {									//Rejected URL
				$output .= "I|update|"."OK"."|URL|WARNING|INVALID"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 update - warning - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 update - mishandled"."\r\n");
		}
	}
	elseif ($info_field_1 == "bad") {
	//WARNINGS
		if ($info_field_2 == "warning") {
			if ($info_field_3 == "early") {												//Too Early
				$output .= "I|WARNING|CLIENT|EARLY"."\r\n";
			}
			elseif ($info_field_3 == "network") {											//Wrong Network
				$output .= "I|net-not-supported"."\r\n";
			}
			elseif ($info_field_3 == "banned") {										//Client Banned
				$output .= "I|WARNING|CLIENT|BANNED"."\r\n";
			}
			elseif ($info_field_3 == "browser") {										//Client Banned (Browser)
				$output .= "I|WARNING|CLIENT|BANNED|BROWSER"."\r\n";
			}
			elseif ($info_field_3 == "cli_missing") {									//Client Name Missing / Bad
				$output .= "I|WARNING|CLIENT|REQUEST|CLIENT|INVALID"."\r\n";
			}
			elseif ($info_field_3 == "bad_req") {										//Invalid Request
				$output .= "I|WARNING|CLIENT|REQUEST|INVALID"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 bad - warning - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.2 bad - mishandled"."\r\n");
		}
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.2 no grouping - mishandled"."\r\n");
	}
	return $output;
}
//////////////////U - URLs:
function output_url($alt_cache, $age) {
	global $log_size_split, $log_php_active;
	if ($alt_cache == true) {
		$output = "U|".$alt_cache;
		if ($age == true) {
			$output.= "|".$age;													//Adding The Age.
		}
		else {
			$output.= "|"."1";													//Defaults To The Age Of 1 Second If None Present.
		}
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 URL output mishandled"."\r\n");
		return false;
	}
}
//////////////////H - Hosts:
function output_host($host, $age, $cluster) {
	global $log_size_split, $log_php_active;
	if ($host == true) {
		$output = "H|".$host;
		if ($cluster == false) {
			if ($age == true) {
				$output.= "|".$age;												//Adding The Age.
			}
			else {
				$output.= "|"."1";												//Defaults To The Age Of 1 Second If None Present.
			}
		}
		elseif ($cluster == true) {
			if ($age == true) {
				$output.= "|".$age."|".$cluster;								//Adding The Age.
			}
			else {
				$output.= "|"."1"."|".$cluster;									//Defaults To The Age Of 1 Second If None Present.
			}
		}
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 Host output mishandled"."\r\n");
		return false;
	}
}
?>