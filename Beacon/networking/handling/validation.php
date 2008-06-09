<?php
//#####################
//##Extension Of Variable Validation:
//#####################
////////Blocking MUTE_net
$user_agent_servervar = $_SERVER["HTTP_USER_AGENT"];
list($mutenet_det, ) = explode(" ", $user_agent_servervar);
if ($mutenet_det != "Mutella" && $client == "MUTE" && $local_override == false) {
	save_warning();
	if ($cache_spec == "2") {
		log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_servervar);
		die("i|warning|Not a MWebCache");
	}
	elseif ($cache_spec == "1") {
		log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_servervar);
		die("WARNING: Not a MWebCache");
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
		if ($user_find == true || $user_find2 == true || $user_find3 == true || $user_find4 == true || $user_find5 == true) {
			$name_browsed = true;
		}
	}
	return $name_browsed;
}
$browser_decider = browser_check();
if ($browser_decider == true && $local_override == false) {
	if ($ip_inprocessing == true) {
		save_warning();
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
	else {
		$null_that_url = false;
	}
	if ($null_that_url == true) {
		save_warning();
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