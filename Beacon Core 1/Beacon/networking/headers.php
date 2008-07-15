<?php
//########
///Header Group
//########
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
if ($cache_spec == '1' || $cache_spec == '2') {
	header('Content-Type: text/plain');									//"To be read as-is"
	if($_SERVER['HTTP_X_FORWARDED_FOR'] == true) {						//The Incoming IP Read Back
		header('X-Remote-IP: '.$_SERVER['HTTP_X_FORWARDED_FOR']);
	}
	else {
		header('X-Remote-IP: '.$incoming_ip);
	}
	if ($cacheaddress != false && strpos($cacheaddress, '://') == true) {
		header('X-GWC-URL: '.$cacheaddress);
	}
}
?>