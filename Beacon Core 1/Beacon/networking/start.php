<?php
//#############
///Beginning Processing
//#############
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
/////////////////////////////////////////////////
////////////////////////////Cache Name Processing:
$cache_build_full1 = CACHE_NAME.' '.CACHE_VERSION;	//Combining the name and version.
if (CACHE_BUILD != '') {
	$cache_build_full1 .= ' '.CACHE_BUILD;			//Combining the status (alpha / beta)
}
define('CACHE_FULL',	$cache_build_full1);		//Name And Version Number Combined
$this_cache = CACHE_NAME;							//Just The Name
$just_cache_vs = CACHE_VERSION;						//Just The Version
$cache_ver = CACHE_FULL;							//Name And Version Number
$very_short_name = CACHE_PING;						//Vendor Code For This Cache
$very_short_name2 = $very_short_name;				//Carrying The Name
$very_short_name .= '%20'.$just_cache_vs;			//Appending Version Information To The Vendor Code.
///////////////////////Checking Environment:
//Detecting PHP Version:
if (function_exists('phpversion') == true) {
	$phpvs_detect_dirty = phpversion();
	$phpvs_detect_cleaned = (float) $phpvs_detect_dirty;
	$phpvs_detect_cleaned = round($phpvs_detect_cleaned, 1);
	if ($phpvs_detect_cleaned < 4.4) {
		trigger_error('Please upgrade your PHP build to the version 5 series, thank you.', 256);
	}
}
//Testing For File Creating / Writing:
if (function_exists('fopen') == true) {				//Does fopen exist?
	if(file_exists('setup/test.dat') == false) {	//Does this file exist?
		$acc = fopen('setup/test.dat', 'w');		//Create the test file.
		flock($acc, LOCK_EX);
		flock($acc, LOCK_UN);
		fclose($acc);
	}
	if (file_exists('setup/test.dat') != true) {	//Does this file exist?
		trigger_error('Beacon Cache Failed To Create A Test File!', 512);
	}
}
else {
	trigger_error('Beacon Cache Can Not Write / Create Files!', 256);
}
///////////////////////Installer Detect
if (file_exists('installer.php') == true) {
	die('The installer must be deleted before running Beacon Cache.');
}
///////////////////////Check to see if none of the networks are selected.
if ($g1_active == false && $g2_active == false && $kad_active == false && $other_networks_active == false) {
	die($this_cache.' is not in service.');					//No Networks Enabled
}
if ($g1_active == true) {
	$g1_callout = 'gnutella';								//Gnutella Enabled
}
else {
	$g1_callout = false;									//Gnutella Disabled
}
if ($g2_active == true) {
	$g2_callout = 'gnutella2';								//Gnutella2 Enabled
}
else {
	$g2_callout = false;									//Gnutella2 Disabled
}
if ($kad_active == true) {
	$kad_callout = 'kad';									//Kad Enabled
}
else {
	$kad_callout = false;									//Kad Disabled
}
if ($other_networks_active == true) {
	$other_nets_callout = 'other-nets';						//Other Networks Enabled
}
else {
	$other_nets_callout = false;							//Other Networks Disabled
}
/////////////////////////////////////////////////
//Current Filepath:
if (isset($_SERVER['PHP_SELF']) == true) {					//Filepath of gwc.php
	$curr_location = $_SERVER['PHP_SELF'];
	if (strpos($curr_location, '?') == true || strpos($curr_location, '?') === 0) {
		$curr_location_bff = explode('?', $curr_location);
		$curr_location = $curr_location_bff[0];
	}
}
else {
	trigger_error('No Self-Filepath Reference', 256);
}
//Incoming Client Address:
if (isset($_SERVER['REMOTE_ADDR']) == true) {				//IP Of Incoming Client
	$incoming_ip = $_SERVER['REMOTE_ADDR'];
}
else {
	trigger_error('No Remote IP Reference', 256);
}
//Server Base Address Detect:
if (isset($_SERVER['SERVER_NAME']) == true) {				//Server Host Name
	$curr_name = $_SERVER['SERVER_NAME'];
}
elseif (isset($_SERVER['HTTP_HOST']) == true) {				//Host Header From Request
	$curr_name = $_SERVER['HTTP_HOST'];
}
else {
	trigger_error('No Self-URL Reference', 256);
}
//Server Port Detect:
if (isset($_SERVER['SERVER_PORT']) == true) {				//Port Of Which This Script Is Running At
	$curr_port = $_SERVER['SERVER_PORT'];
}
else {
	trigger_error('No Self-Port Reference', 512);
}
//Server Address Combinations (80 or non-80):
if ($curr_port == 80) {
	$this_cache_detect = $curr_name.$curr_location;			//Port 80, no appending of the ":80"
}
elseif ($curr_port != 80) {									//Appending port format ":XXX"
	$this_cache_detect = $curr_name.':'.$curr_port.$curr_location;
}
//User-Agent Grab:
if (isset($_SERVER['HTTP_USER_AGENT']) == true) {			//User Agent Of A Given Client
	$user_agent_super_glob = $_SERVER['HTTP_USER_AGENT'];
}
else {
	$user_agent_super_glob = 'blankuseragent';				//No IP updates allowed from the unknown! (That name is passed later into validation.php to prevent IP updates from the unknown)
}
//If Moved (Give 301):
if ($cacheaddress != false) {
	if (stripos($cacheaddress, 'http://') === 0) {			//Detecting The Protocol string.
		$cache_me = explode('://', $cacheaddress);
		if($this_cache_detect != $cache_me[1]) {			//Address With Protocol Given Compare
			header('HTTP/1.1 301 Moved Permanently');		//"The Cache Address Has Been Moved" Response
			header('Location: '.$cacheaddress);
			exit;
		}
	}
	elseif ($this_cache_detect != $cacheaddress) {			//Plain Address Given Compare
		header('HTTP/1.1 301 Moved Permanently');			//"The Cache Address Has Been Moved" Response
		header('Location: '.$cacheaddress);
		exit;
	}
}
?>