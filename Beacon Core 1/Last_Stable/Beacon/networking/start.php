<?php
//#############
///Beginning Processing
//#############
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
///////////////////////Checking Environment:
//Detecting PHP Version:
if (phpversion() < "5.0.0") { 
	trigger_error("You need to upgrade your PHP version to at least version 5.0.0", 512);
}
//Testing For File Writing:
if (function_exists("fopen") == true) {
	if(file_exists("setup/test.dat") == false) {
		$acc = fopen("setup/test.dat", "x");
		flock($acc, LOCK_EX);
		flock($acc, LOCK_UN);
		fclose($acc);
	}
	if (file_exists("setup/test.dat") != true) {
		trigger_error("Beacon Cache Failed To Write / Create Files!", 512);
	}
}
else {
	trigger_error("Beacon Cache Can't Write / Create Files!", 256);
}
///////////////////////Installer Detect
if(file_exists("installer.php") == true) {
	die("The installer must be deleted before running Beacon Cache.");
}
///////////////////////Check to see if none of the networks are selected.
if ($g1_active == false && $g2_active == false && $kad_active == false && $other_networks_active == false) {
	die($this_cache." is not in service.");			//No Networks Enabled
}
if ($g1_active == true) {
	$g1_callout = "gnutella";						//Gnutella Enabled
}
else {
	$g1_callout = false;							//Gnutella Disabled
}
if ($g2_active == true) {
	$g2_callout = "gnutella2";						//Gnutella2 Enabled
}
else {
	$g2_callout = false;							//Gnutella2 Disabled
}
if ($kad_active == true) {
	$kad_callout = "kad";							//Kad Enabled
}
else {
	$kad_callout = false;							//Kad Disabled
}
if ($other_networks_active == true) {
	$other_nets_callout = "other-nets";				//Other Networks Enabled
}
else {
	$other_nets_callout = false;					//Other Networks Disabled
}
/////////////////////////////////////////////////
//Current Folder:
$curr_location = $_SERVER["PHP_SELF"];				//Folder of gwc.php
//Incoming Client Address:
$incoming_ip = $_SERVER["REMOTE_ADDR"];				//IP Of Incoming Client
//Server Name Detect:
if ($_SERVER["SERVER_NAME"] != false) {
	$curr_name = $_SERVER["SERVER_NAME"];
}
else {
	$curr_name = $_SERVER["HTTP_HOST"];
}
//Server Port Detect:
if ($_SERVER["SERVER_PORT"] != false) {
	$curr_port = $_SERVER["SERVER_PORT"];
}
else {
	$curr_port = 80;
}
//Server Address Detect:
if ($curr_port == 80) {
	$this_cache_detect = $curr_name.$curr_location;
}
elseif ($curr_port != 80) {
	$this_cache_detect = $curr_name.":".$curr_port.$curr_location;
}
//User-Agent Grab:
$user_agent_super_glob = $_SERVER["HTTP_USER_AGENT"];
//If Moved:
if($cacheaddress != "") {
	if($cacheaddress != "http://") {
		$cache_me = explode("://", $cacheaddress);
		if($this_cache_detect != $cache_me[1]) {
			header("HTTP/1.1 301 Moved Permanently");	//"The Cache Address Has Been Moved" Response
			header("Location: ".$cacheaddress);
			die();
		}
	}
}
?>