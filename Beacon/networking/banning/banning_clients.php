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
foreach ($clt_bnned as $banning_those_asses) {
	$banned_dete = stristr($which_client_ban, $banning_some_ass);
	if($banned_dete == true) {
		$banned_client_connected = true;
	}
}
///Give BANNED Signal If True
if ($banned_client_connected == true) {
	die("WARNING: Client BANNED\r\n"."i|warning|BANNED\r\n");
}
?>