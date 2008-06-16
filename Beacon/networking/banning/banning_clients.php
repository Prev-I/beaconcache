<?php
//##################
///Banning Clients:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
/////Checking for local override:
if ($local_override == false) {
////////Blocking MUTE_net:
	$user_agent_servervar = $_SERVER["HTTP_USER_AGENT"];
	list($mutenet_det, ) = explode(" ", $user_agent_servervar);
	if ($mutenet_det != "Mutella" && $client == "MUTE") {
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
	$banned_client_connected = false;	//Initializing Variable
	$user_agent_super_glob = $_SERVER["HTTP_USER_AGENT"];
	foreach ($client_useragents_to_ban as $banned_themaa) {
		if (stristr($user_agent_super_glob, $banned_themaa) == true) {
			$banned_client_connected = true;
		}
	}
////////Blocking Bad Vendor Codes:
	$which_client_ban = strtoupper($client);
///Going Through The Banning Array
	foreach ($clients_to_ban as $banning_some_ass) {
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
			log_major($log_size_split, $log_major_active, "BANNED CLIENT / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die("i|warning|BANNED\r\n");
		}
		elseif ($cache_spec == "1") {
			save_warning();
			log_major($log_size_split, $log_major_active, "BANNED CLIENT / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die("WARNING: Client BANNED\r\n");
		}
	}
}
?>