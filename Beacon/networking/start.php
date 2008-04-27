<?php
//#############
///Beginning Processing
//#############

//Detect PHP Version
if (phpversion() < "4.1.0") { 
die("You need to upgrade your PHP version to at least version 4.1.0");
}
///////////////////////Check to see if none of the networks are selected.
if ($g1_active == false && $g2_active == false) {
	die($this_cache." is not in service.");			//No Networks Enabled
	}
if ($g1_active == true) {
	$g1_callout = "gnutella";						//Gnutella Enabled
	}
if ($g2_active == true) {
	$g2_callout = "gnutella2";						//Gnutella2 Enabled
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

//If Moved:
if(CACHE_ADDRESS != "" && CACHE_ADDRESS != "http://") {
	$cache_me = explode("://", CACHE_ADDRESS);
	if($this_cache_detect != $cache_me[1]) {
		header("HTTP/1.0 301 Moved Permanently");	//"The Cache Address Has Been Moved" Response
		header("Location: ".CACHE_ADDRESS);
		die();
		}
	}
//One client at a time...
if(file_exists("tracking/handle.dat") == false) {
	$createo = fopen("tracking/handle.dat", "x");
	flock($createo, LOCK_EX);
	flock($createo, LOCK_UN);
	fclose($createo);
}
$altreader111122 = fopen("tracking/handle.dat", "r+");
flock($altreader111122, LOCK_EX);
?>