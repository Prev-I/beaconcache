<?php
//#####################
//##Extension Of Variable Validation:
//#####################
////////Blocking MUTE_net:
$user_agent_servervar = $_SERVER["HTTP_USER_AGENT"];
list($mutenet_det, ) = explode(" ", $user_agent_servervar);
if ($mutenet_det != "Mutella" && $client == "MUTE" && $local_override == false) {
	save_warning();
	header("Content-Type: text/plain");	
	if ($cache_spec == "2") {
		log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_servervar);
		die("i|warning|Not a MWebCache");
	}
	elseif ($cache_spec == "1") {
		log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_servervar);
		die("WARNING: Not a MWebCache");
	}
}
////////Blocking Bad User-Agents:
$user_agent_serveras2 = $_SERVER["HTTP_USER_AGENT"];
if ($local_override == false) {
	$user_agent_serve_ban1 = stristr($user_agent_serveras2, "etomi");
	$user_agent_serve_ban2 = stristr($user_agent_serveras2, "Shareaza PRO");
	$user_agent_serve_ban3 = stristr($user_agent_serveras2, "360Share");
	$user_agent_serve_ban4 = stristr($user_agent_serveras2, "WinMX");
	$user_agent_serve_ban5 = stristr($user_agent_serveras2, "Bearshare MP3");
	$user_agent_serve_ban6 = stristr($user_agent_serveras2, "MP3Rocket");
	if ($user_agent_serve_ban1 == true || $user_agent_serve_ban2 == true || $user_agent_serve_ban3 == true || $user_agent_serve_ban4 == true || $user_agent_serve_ban5 == true || $user_agent_serve_ban6 == true) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "BAD Client Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_servervar);
			die("i|warning|BANNED");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "BAD Client Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_servervar);
			die("WARNING: Client BANNED");
		}
	}
}
////////Blocking Browser Updates(IE, Firefox, etc.):
function browser_check() {
	$name_browsed = false;
	if (isset($_SERVER["HTTP_USER_AGENT"]) == true) {
		$user_gnut_agent = $_SERVER["HTTP_USER_AGENT"];
		$user_find = stristr($user_gnut_agent, "mozilla");
		$user_find2 = stristr($user_gnut_agent, "gecko");
		$user_find3 = stristr($user_gnut_agent, "MSIE");
		$user_find4 = stristr($user_gnut_agent, "windows");
		$user_find5 = stristr($user_gnut_agent, "firefox");
		$user_find6 = stristr($user_gnut_agent, "opera");
		if ($user_find == true || $user_find2 == true || $user_find3 == true || $user_find4 == true || $user_find5 == true || $user_find6 == true) {
			$name_browsed = true;
		}
	}
	return $name_browsed;
}
$browser_decider = browser_check();
if ($browser_decider == true && $local_override == false) {
	if ($ip_inprocessing == true) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Web Browsers Not Allowed To Update An IP");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Web Browsers Not Allowed To Update An IP");
		}
	}
}
////////Client Variable Judgement:
if ($client == false && $cache_spec != "none") {
	save_warning();
	header("Content-Type: text/plain");	
	if ($cache_spec == "2") {
		log_major($log_size_split, $log_major_active, "Missing Client Name / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("i|warning|Invalid client");
	}
	elseif ($cache_spec == "1") {
		log_major($log_size_split, $log_major_active, "Missing Client Name / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid client");
	}
}
////////Validating URL Against Local Addresses:
if ($cache_url_inprocessing == true) {
	if (strstr($cache_url_inprocessing, "0.0.0.0") == true) {
		$null_that_url = true;
	}
	elseif (strstr($cache_url_inprocessing, "127.0.0.1") == true) {
		$null_that_url = true;
	}
	elseif (stristr($cache_url_inprocessing, "localhost") == true) {
		$null_that_url = true;
	}
	elseif (strstr($cache_url_inprocessing, "192.168.") == true) {
		$null_that_url = true;
	}
////////Validating URL Against Acceptable Protocols:
	elseif (strstr($cache_url_inprocessing, "://") == true) {
		$cache_acceptable_proto = explode("://", $cache_url_inprocessing);
		if ($cache_acceptable_proto[0] != "http") {
			$null_that_url = true;
		}
	}
	else {
		$null_that_url = false;
	}
	if ($null_that_url == true) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
			die("i|warning|Invalid URL");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
			die("WARNING: Invalid URL");
		}
	}
}
////////Validating IP:
if ($ip_inprocessing == true) {
	list($ip_tested_agh, ) = explode(":", $ip_inprocessing);
	$ip_dot_count_a = substr_count($ip_tested_agh, ".");
	if ($ip_dot_count_a < 3) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Invalid ip");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
		}
	}
	$ip_tested_agg = ip2long($ip_tested_agh);
	if ($ip_tested_agg == false || $ip_tested_agg == $ip_tested_agh) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Invalid IP");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
		}
	}
}
?>