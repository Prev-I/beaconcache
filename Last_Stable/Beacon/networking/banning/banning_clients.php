<?php
//##################
///Banning Clients:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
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
/////////////////
include "setup/config/ban_clients.php";
/////////////////
////////Blocking Bad User-Agents:
$user_agent_serveras2 = $_SERVER["HTTP_USER_AGENT"];
if ($local_override == false) {
	$user_agent_serve_ban = explode("/", $client_useragents_to_ban);	//Splitting List Into An Array
	foreach ($user_agent_serve_ban as $banned_themaa) {
		if (stristr($user_agent_serveras2, $banned_themaa) == true) {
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
}
////////Blocking Bad Vendor Codes:
$clt_bnned = explode(" ", $clients_to_ban);	//Splitting List Into An Array
$banned_client_connected = false;	//Initializing Variable
$which_client_ban = strtoupper($client);
///Going Through The Banning Array
foreach ($clt_bnned as $banning_some_ass) {
	$banned_dete = stristr($which_client_ban, $banning_some_ass);
	if($banned_dete == true) {
		$banned_client_connected = true;
	}
}
///Give BANNED Signal If True
if ($banned_client_connected == true) {
	header("Content-Type: text/plain");	
	if ($cache_spec == "2") {
		save_warning();
		log_major($log_size_split, $log_major_active, "BANNED CLIENT / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("i|warning|BANNED\r\n");
	}
	elseif ($cache_spec == "1") {
		save_warning();
		log_major($log_size_split, $log_major_active, "BANNED CLIENT / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Client BANNED\r\n");
	}
}
?>