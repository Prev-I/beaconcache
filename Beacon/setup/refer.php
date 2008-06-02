<?php
/////////////////////////////////////////////////
///Forwarding To gwc.php (*Beacon Cache Main*)
/////////////////////////////////////////////////
//Current Folder:
$curr_location = $_SERVER["PHP_SELF"];				//Folder of gwc.php
$curr_location = str_ireplace("setup/refer.php", "beacon.php", $curr_location);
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
header("HTTP/1.1 301 Moved Permanently");	//"The Cache Address Has Been Moved" Response
header("Location: "."http://".$this_cache_detect);
die();
?>