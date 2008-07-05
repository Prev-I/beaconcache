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
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			if ($g1_iftrue == "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue == "kad") {
				$output .= "i|pong|".$cache_ver."|".$g1_iftrue."-".$g2_iftrue."-".$kad_iftrue."\r\n";	//G1-G2-Kad
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue != "kad") {
				$output .= "i|pong|".$cache_ver."|".$g1_iftrue."-".$g2_iftrue."\r\n";					//G1-G2
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue != "kad") {
				$output .= "i|pong|".$cache_ver."|".$g1_iftrue."\r\n";									//G1
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue != "kad") {
				$output .= "i|pong|".$cache_ver."|".$g2_iftrue."\r\n";									//G2
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue == "kad") {
				$output .= "i|pong|".$cache_ver."|".$kad_iftrue."\r\n";									//Kad
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue == "kad") {
				$output .= "i|pong|".$cache_ver."|".$g1_iftrue."-".$kad_iftrue."\r\n";					//G1-Kad
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue == "kad") {
				$output .= "i|pong|".$cache_ver."|".$g2_iftrue."-".$kad_iftrue."\r\n";					//G2 - Kad
			}
			elseif($g1_iftrue != "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue != "kad" && $other_nets_iftrue == true) {
				$output .= "i|pong|".$cache_ver."\r\n";													//No Core Networks
			}
			if ($other_nets_iftrue == true) {
				$output .= "i|"."other-nets";
				foreach($other_networks as $extended_network) {
					$output .= "|".$extended_network;													//Adding Other Networks
				}
				$output .= "\r\n";
			}
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			if ($info_field_3 == "already") {									//URL Already In The Cache
				$output .= "i|update|"."OK"."|URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {							//IP Already In The Cache
				$output .= "i|update|"."OK"."|IP already updated"."\r\n";
			}
			else {																//OK
				$output .= "i|update|"."OK"."\r\n";
			}
		}
		if ($info_field_2 == "ok_safe") {
			$output = "OK"."\r\n";
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			if ($info_field_3 == "early") {
				$output .= "i|warning|You came back too early"."\r\n";			//Too Early
			}
			elseif ($info_field_3 == "rejected_ip") {							//Rejected IP
				$output .= "i|update|warning|HOST|bad"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {							//Rejected URL
				$output .= "i|update|warning|URL|bad"."\r\n";
			}
		}
	}
	return $output;
}
//////////////////U - URLs:
function output_url($alt_cache, $age) {
	if ($alt_cache == true) {
		$output = "u|".$alt_cache;
		if ($age == true) {
			$output.= "|".$age;													//Adding The Age.
		}
		else {
			$output.= "|"."1";													//Defaults To The Age Of 1 Second If None Present.
		}
		return $output;
	}
	else {
		return false;
	}
}
//////////////////H - Hosts:
function output_host($host, $age, $cluster) {
	if ($host == true) {
		$output = "h|".$host;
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
		return false;
	}
}
?>