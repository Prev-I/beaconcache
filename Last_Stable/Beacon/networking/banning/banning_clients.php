<?php
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
/////////////////
include "setup/config/ban_clients.php";
/////////////////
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