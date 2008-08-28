<?php
//##########################
//Beacon Cache
//Copyright 2008 - The Beacon Cache Development Team 
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
////////////////////////////Cache Name And Version:
define("CACHE_NAME",	"Beacon Cache");			//The name of this cache.
define("CACHE_VERSION",	"0.7.0");					//Version number of this cache.
define("CACHE_BUILD",	"Lite");					//Is this cache alpha or beta?
define("CACHE_PING", 	"BCON");					//Vendor Code For This Cache.
/////////////////////////////////////////////////
//Variable used to 'access' files:
$gwc_php = "yes";									//To Prevent Partial Executions.
/////////////////////////////////////////////////
//Error Control:
//##################
///Error Output Control:
//##################
function limit_err_beacon($errno, $errstr, $errfile, $errline) {
	global $log_size_split, $log_php_active;
	if ($errno == 1) {
		$runtime_erra = 'ERROR: (Run-Time Error) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n";
		echo ($runtime_erra);
		if (function_exists('log_php_err') == true) {
			log_php_err($log_size_split, $log_php_active, $runtime_erra);
		}
	}
	elseif ($errno == 2) {
		$runtime_errab = 'ERROR: (Run-Time Warning) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n";
		if (stripos($errstr, 'getaddrinfo') == false && stripos($errstr, 'unable to connect') == false) {	//Suppressing fsockopen() errors
			echo ($runtime_errab);
			if (function_exists('log_php_err') == true) {
				log_php_err($log_size_split, $log_php_active, $runtime_errab);
			}
		}
	}
	elseif ($errno == 4) {
		$runtime_errb = 'ERROR: (Compile-Time Parser Error) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n";
		echo ($runtime_errb);
		if (function_exists('log_php_err') == true) {
			log_php_err($log_size_split, $log_php_active, $runtime_errb);
		}
	}
	elseif ($errno == 8) {
		//echo ('ERROR: (PHP Notice) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n");
		//Bulls**t notices that mean everything went fine, but PHP wants the format to be perfect.
	}
	elseif ($errno == 16 || $errno == 32) {
		$runtime_errc = 'ERROR: (PHP Core Error) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n";
		echo ($runtime_errc);
		if (function_exists('log_php_err') == true) {
			log_php_err($log_size_split, $log_php_active, $runtime_errc);
		}
	}
	elseif ($errno == 64 || $errno == 128) {
		$runtime_errd = 'ERROR: (Compile-Time Zend Engine Error) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n";
		echo ($runtime_errd);
		if (function_exists('log_php_err') == true) {
			log_php_err($log_size_split, $log_php_active, $runtime_errd);
		}
	}
	elseif ($errno == 256 || $errno == 512) {
		$runtime_erre = 'ERROR: (Beacon Cache Safety Cut) - (Code - '.$errno.' / Response - '.$errstr.' / File - '.$errfile.' / Line - '.$errline.")<br />\r\n";
		echo ($runtime_erre);
		if (function_exists('log_php_err') == true) {
			log_php_err($log_size_split, $log_php_active, $runtime_erre);
		}
	}
}
set_error_handler('limit_err_beacon');
/////////////////////////////////////////////////
require "setup/config/settings.php";
/////////////////////////////////////////////////
//Processing Online Installer Variables:
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
////////Installer Folder Check:
if(file_exists("setup/config/no_config/installer") == false) {
	mkdir("setup/config/no_config/installer");
}
if(file_exists("setup/config/no_config/installer/vars_set_here.dat") == false) {
	$xio = fopen("setup/config/no_config/installer/vars_set_here.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
$xio = fopen("setup/config/no_config/installer/vars_set_here.dat", "r+");
flock($xio, LOCK_EX);
$xio_scan = file("setup/config/no_config/installer/vars_set_here.dat");
flock($xio, LOCK_UN);
fclose($xio);
////////Should The Settings Page Override The Installer?
$rep_install = REPLACE_INSTALLER;
$rep_installer = strtolower($rep_install);
switch ($rep_installer) {
	case "yes":
		$rep_installer_active = true;
		break;
	case "no":
		$rep_installer_active = false;
		break;
	default:
		$rep_installer_active = false;
}
//Initializing Some Variables:
	$cacheaddress_settings = false;
	$g1_settings = false;
	$g2_settings = false;
	$kad_settings = false;
	$other_networks_settings = false;
	$timeout_settings = false;
	$poisoning_settings = false;
	$flood_settings = false;
	$retries_allowed_settings = false;
	$port_nonstandard_settings = false;
	$fsockopen_settings = false;
	$limit_g1_hosts_settings = false;
	$limit_g1_urls_settings = false;
	$limit_g2_hosts_settings = false;
	$limit_g2_urls_settings = false;
	$limit_kad_hosts_settings = false;
	$limit_kad_urls_settings = false;
	$expire_hosts_settings = false;
	$expire_urls_settings = false;
	$limit_ip_list_settings = false;
	$limit_cache_list_settings = false;
	$limit_host_list_settings = false;
	$limit_other_lists_settings = false;
	$ovr_settings = false;
	$web_front_settings = false;
	$stats_settings = false;
	$personal_settings = false;
	$nickname_settings = false;
	$site_settings = false;
	$log_major_settings = false;
	$log_minor_settings = false;
	$email_settings = false;
	$expire_ban_gwc_settings = false;
	$output_g1_hosts_settings = false;
	$output_g1_urls_settings = false;
	$output_g2_hosts_settings = false;
	$output_g2_urls_settings = false;
	$output_kad_hosts_settings = false;
	$output_kad_urls_settings = false;
	$extend_url_add = false;
	$log_size_split = false;
	$throttled_stats_clients = false;
	$shuffle_hosts_settings = false;
	$shuffle_urls_settings = false;
	$block_vend_settings = false;
	$block_ua_header_settings = false;
	$limit_other_hosts_settings = false;
	$limit_other_urls_settings = false;
	$output_oth_hosts_num = false;
	$output_oth_urls_settings = false;
	$remote_update_selfurl = false;
	$log_script_settings = false;
	$remote_retry_selfurl = false;
	$throttled_all_listings = false;
////////Conditional For The Installer Set Variables Grab:
if (empty($xio_scan) == false && $rep_installer_active == false) {
	////////Grabbing Installer Set Variables.
	$xio_scan2 = $xio_scan[0];
	list($cacheaddress_settings,
	$g1_settings,
	$g2_settings,
	$other_networks_settings,
	$timeout_settings,
	$poisoning_settings,
	$flood_settings,
	$retries_allowed_settings,
	$port_nonstandard_settings,
	$fsockopen_settings,
	$limit_g1_hosts_settings,
	$limit_g1_urls_settings,
	$limit_g2_hosts_settings,
	$limit_g2_urls_settings,
	$expire_hosts_settings,
	$expire_urls_settings,
	$limit_ip_list_settings,
	$limit_cache_list_settings,
	$limit_host_list_settings,
	$limit_other_lists_settings,
	$ovr_settings,
	$web_front_settings,
	$stats_settings,
	$personal_settings,
	$nickname_settings,
	$site_settings,
	$kad_settings,
	$limit_kad_hosts_settings,
	$limit_kad_urls_settings,
	$log_major_settings,
	$log_minor_settings,
	$email_settings,
	$expire_ban_gwc_settings,
	$output_g1_hosts_settings,
	$output_g1_urls_settings,
	$output_g2_hosts_settings,
	$output_g2_urls_settings,
	$output_kad_hosts_settings,
	$output_kad_urls_settings,
	$extend_url_add,
	$log_size_split,
	$throttled_stats_clients,
	$shuffle_hosts_settings,
	$shuffle_urls_settings,
	$block_vend_settings,
	$block_ua_header_settings,
	$limit_other_hosts_settings,
	$limit_other_urls_settings,
	$output_oth_hosts_num,
	$output_oth_urls_settings,
	$remote_update_selfurl,
	$log_script_settings,
	$remote_retry_selfurl,
	$throttled_all_listings) = explode("|", $xio_scan2);
}
/////////////////////////////////////////////////
//Beginning Settings And General File Management:
////////###########################
////////This script checks the values in the settings.php file.
////////###########################
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
////////Cache Address:
if ($cacheaddress_settings == false) {
	$cacheaddress_settings = CACHE_ADDRESS;
}
if ($cacheaddress_settings == false || $cacheaddress_settings == 'http://') {
	$cacheaddress = false;
}
else {
	$cacheaddress = $cacheaddress_settings;
}
//////Checking For Stats Folders:
if(file_exists('info') == false) {
	mkdir('info');
}
if(file_exists('info/statistics') == false) {
	mkdir('info/statistics');
}
////////##Other Networks To Enable Check:
if ($other_networks_settings == false) {
	$other_networks_settings = OTHER_NETS;
}
$other_networks_settings = strtolower($other_networks_settings);
switch ($other_networks_settings) {
	case 'yes':
		$other_networks_active = true;
		break;
	case 'no':
		$other_networks_active = false;
		break;
	default:
		$other_networks_active = false;
}
////Loading Other Networks
if ($other_networks_active == true) {
	include 'setup/config/other_networks.php';
////Checking Other Networks Directories
	if (isset($other_networks) == true) {
		foreach($other_networks as $other_net_known) {
			if ($other_net_known == '') {
				die("Beacon Cache misconfigured: Empty 'other-network' array (inside setup/config/other_networks.php).<br />\r\n Please disable the other-networks option or correct the problem.\r\n");
			}
			$other_net_known = strtolower($other_net_known);
			if(file_exists($other_net_known) == false) {
				mkdir($other_net_known);
			}
			if(file_exists($other_net_known.'/hosts') == false) {
				mkdir($other_net_known.'/hosts');
			}
			if(file_exists($other_net_known.'/caches') == false) {
				mkdir($other_net_known.'/caches');
			}
			if(file_exists($other_net_known.'/caches/good') == false) {
				mkdir($other_net_known.'/caches/good');
			}
			if(file_exists($other_net_known.'/caches/bad') == false) {
				mkdir($other_net_known.'/caches/bad');
			}
		}
	}
	else {
		$other_networks_active = false;
	}
}
////////###Network Variables Check:
////////Networks Check:
//Gnutella:
if ($g1_settings == false) {
	$g1_settings = GNUTELLA;
}
$g1_settings = strtolower($g1_settings);
switch ($g1_settings) {
	case 'yes':
		$g1_active = true;
		break;
	case 'no':
		$g1_active = false;
		break;
	default:
		$g1_active = false;
}
//Folder Check:
if ($g1_active == true) {
	if(file_exists('gnutella') == false) {
		mkdir('gnutella');
	}
	if(file_exists('gnutella/hosts') == false) {
		mkdir('gnutella/hosts');
	}
	if(file_exists('gnutella/caches') == false) {
		mkdir('gnutella/caches');
	}
	if(file_exists('gnutella/caches/good') == false) {
		mkdir('gnutella/caches/good');
	}
	if(file_exists('gnutella/caches/bad') == false) {
		mkdir('gnutella/caches/bad');
	}
}
//Gnutella2:
if ($g2_settings == false) {
	$g2_settings = GNUTELLA2;
}
$g2_settings = strtolower($g2_settings);
switch ($g2_settings) {
	case 'yes':
		$g2_active = true;
		break;
	case 'no':
		$g2_active = false;
		break;
	default:
		$g2_active = false;
}
//Folder Check:
if ($g2_active == true) {
	if(file_exists('gnutella2') == false) {
		mkdir('gnutella2');
	}
	if(file_exists('gnutella2/hosts') == false) {
		mkdir('gnutella2/hosts');
	}
	if(file_exists('gnutella2/caches') == false) {
		mkdir('gnutella2/caches');
	}
	if(file_exists('gnutella2/caches/good') == false) {
		mkdir('gnutella2/caches/good');
	}
	if(file_exists('gnutella2/caches/bad') == false) {
		mkdir('gnutella2/caches/bad');
	}
}
//Kad:
if ($kad_settings == false) {
	$kad_settings = KAD;
}
$kad_settings = strtolower($kad_settings);
switch ($kad_settings) {
	case 'yes':
		$kad_active = true;
		break;
	case 'no':
		$kad_active = false;
		break;
	default:
		$kad_active = false;
}
//Folder Check:
if ($kad_active == true) {
	if(file_exists('kad') == false) {
		mkdir('kad');
	}
	if(file_exists('kad/hosts') == false) {
		mkdir('kad/hosts');
	}
	if(file_exists('kad/caches') == false) {
		mkdir('kad/caches');
	}
	if(file_exists('kad/caches/good') == false) {
		mkdir('kad/caches/good');
	}
	if(file_exists('kad/caches/bad') == false) {
		mkdir('kad/caches/bad');
	}
}
////////Timeout Check:
if ($timeout_settings == false) {
	$timeout_settings = TIMEOUT;
}
if ($timeout_settings < 2 || $timeout_settings > 55) {
	$timeout_time = 30;
}
else {
	$timeout_time = $timeout_settings;
}
////////Single Thread Check (Not Used Anymore):
	$single_thread = true;	//On Always Now
////////Poisoning Check:
if ($poisoning_settings == false) {
	$poisoning_settings = POISONING;
}
$poisoning_settings = strtolower($poisoning_settings);
switch ($poisoning_settings) {
	case 'yes':
		$poisoning_active = true;
		break;
	case 'no':
		$poisoning_active = false;
		break;
	default:
		$poisoning_active = true;
}
////////Flood Check:
if ($flood_settings == false) {
	$flood_settings = FLOOD;
}
$flood_settings = strtolower($flood_settings);
switch ($flood_settings) {
	case 'yes':
		$flood_active = true;
		break;
	case 'no':
		$flood_active = false;
		break;
	default:
		$flood_active = true;
}
////////Nonstandard Ports Capability Check:
if ($port_nonstandard_settings == false) {
	$port_nonstandard_settings = OTHER_PORTS;
}
$port_nonstandard_settings = strtolower($port_nonstandard_settings);
switch ($port_nonstandard_settings) {
	case 'yes':
		$port_nonstandard = true;
		break;
	case 'no':
		$port_nonstandard = false;
		break;
	default:
		$port_nonstandard = false;
}
////////Fsockopen Function Check:
if ($fsockopen_settings == false) {
	$fsockopen_settings = FSOCKOPEN;
}
$fsockopen_settings = strtolower($fsockopen_settings);
switch ($fsockopen_settings) {
	case 'yes':
		$fsockopen_active = true;
		break;
	case 'no':
		$fsockopen_active = false;
		break;
	default:
		$fsockopen_active = true;
}
////////Number Of Connects An Hour Allowed:
if ($retries_allowed_settings == false) {
	$retries_allowed_settings = CONNECTS_ALLOWED;
}
if ($retries_allowed_settings >= 5 && $retries_allowed_settings <= 30) {
	$retries_allowed = $retries_allowed_settings;
}
else {
	$retries_allowed = 10;
}
////////Remote Update Check:
if ($remote_update_selfurl == false) {
	$remote_update_selfurl = REMOTE_UPDATE;
}
$remote_update_selfurl = strtolower($remote_update_selfurl);
switch ($remote_update_selfurl) {
	case 'yes':
		$remote_update_active = true;
		break;
	case 'no':
		$remote_update_active = false;
		break;
	default:
		$remote_update_active = false;
}
////////Remote Retry Check:
if ($remote_retry_selfurl == false) {
	$remote_retry_selfurl = REMOTE_RETRY;
}
$remote_retry_selfurl = strtolower($remote_retry_selfurl);
switch ($remote_retry_selfurl) {
	case 'yes':
		$remote_retry_active = true;
		break;
	case 'no':
		$remote_retry_active = false;
		break;
	default:
		$remote_retry_active = false;
}
////////Vendor Code Block Check:
if ($block_vend_settings == false) {
	$block_vend_settings = BLOCK_VEND;
}
$block_vend_settings = strtolower($block_vend_settings);
switch ($block_vend_settings) {
	case 'yes':
		$block_vend_active = true;
		break;
	case 'no':
		$block_vend_active = false;
		break;
	default:
		$block_vend_active = true;
}
////////User-Agent Block Check:
if ($block_ua_header_settings == false) {
	$block_ua_header_settings = BLOCK_USER_AGENT;
}
$block_ua_header_settings = strtolower($block_ua_header_settings);
switch ($block_ua_header_settings) {
	case 'yes':
		$block_ua_header_active = true;
		break;
	case 'no':
		$block_ua_header_active = false;
		break;
	default:
		$block_ua_header_active = true;
}
//#######Throttle Client Tracking Limit.
if ($throttled_stats_clients == false) {
	$throttled_stats_clients = STATS_THROTTLE;
}
if ($throttled_stats_clients > 100000 || $throttled_stats_clients < 10) {
	$throttled_stats_clients = 999;
}
//#######Throttle Listings Rebuild Limit.
if ($throttled_all_listings == false) {
	$throttled_all_listings = LISTINGS_THROTTLE;
}
if ($throttled_all_listings > 3600 || $throttled_all_listings < 0) {
	$throttled_all_listings = 300;
}
////////Number Of G1 Hosts Out Check:
if ($limit_g1_hosts_settings == false) {
	$limit_g1_hosts_settings = LIMIT_G1_HOSTS;
}
if ($limit_g1_hosts_settings >= 1 && $limit_g1_hosts_settings <= 100) {
	$limit_g1_hosts_num = $limit_g1_hosts_settings;
}
else {
	$limit_g1_hosts_num = 25;
}
////////Number Of G1 URLs Out Check:
if ($limit_g1_urls_settings == false) {
	$limit_g1_urls_settings = LIMIT_G1_URLS;
}
if ($limit_g1_urls_settings >= 1 && $limit_g1_urls_settings <= 50) {
	$limit_g1_urls_num = $limit_g1_urls_settings;
}
else {
	$limit_g1_urls_num = 10;
}
////////Number Of G2 Hosts Out Check:
if ($limit_g2_hosts_settings == false) {
	$limit_g2_hosts_settings = LIMIT_G2_HOSTS;
}
if ($limit_g2_hosts_settings >= 1 && $limit_g2_hosts_settings <= 100) {
	$limit_g2_hosts_num = $limit_g2_hosts_settings;
}
else {
	$limit_g2_hosts_num = 25;
}
////////Number Of G2 URLs Out Check:
if ($limit_g2_urls_settings == false) {
	$limit_g2_urls_settings = LIMIT_G2_URLS;
}
if ($limit_g2_urls_settings >= 1 && $limit_g2_urls_settings <= 50) {
	$limit_g2_urls_num = $limit_g2_urls_settings;
}
else {
	$limit_g2_urls_num = 10;
}
////////Number Of Kad Hosts Out Check:
if ($limit_kad_hosts_settings == false) {
	$limit_kad_hosts_settings = LIMIT_KAD_HOSTS;
}
if ($limit_kad_hosts_settings >= 1 && $limit_kad_hosts_settings <= 100) {
	$limit_kad_hosts_num = $limit_kad_hosts_settings;
}
else {
	$limit_kad_hosts_num = 25;
}
////////Number Of Kad URLs Out Check:
if ($limit_kad_urls_settings == false) {
	$limit_kad_urls_settings = LIMIT_KAD_URLS;
}
if ($limit_kad_urls_settings >= 1 && $limit_kad_urls_settings <= 50) {
	$limit_kad_urls_num = $limit_kad_urls_settings;
}
else {
	$limit_kad_urls_num = 10;
}
////////Number Of 'Other Networks' Hosts Out Check:
if ($limit_other_hosts_settings == false) {
	$limit_other_hosts_settings = LIMIT_OTHER_HOSTS;
}
if ($limit_other_hosts_settings >= 1 && $limit_other_hosts_settings <= 100) {
	$limit_other_hosts_num = $limit_other_hosts_settings;
}
else {
	$limit_other_hosts_num = 25;
}
////////Number Of 'Other Networks' URLs Out Check:
if ($limit_other_urls_settings == false) {
	$limit_other_urls_settings = LIMIT_OTHER_URLS;
}
if ($limit_other_urls_settings >= 1 && $limit_other_urls_settings <= 50) {
	$limit_other_urls_num = $limit_other_urls_settings;
}
else {
	$limit_other_urls_num = 10;
}
////////Number Of G1 Hosts Read Out Check:
if ($output_g1_hosts_settings == false) {
	$output_g1_hosts_settings = OUTPUT_G1_HOSTS;
}
if ($output_g1_hosts_settings >= 1 && $output_g1_hosts_settings <= 100) {
	$output_g1_hosts_num = $output_g1_hosts_settings;
}
else {
	$output_g1_hosts_num = 25;
}
////////Number Of G1 URLs Out Read Check:
if ($output_g1_urls_settings == false) {
	$output_g1_urls_settings = OUTPUT_G1_URLS;
}
if ($output_g1_urls_settings >= 1 && $output_g1_urls_settings <= 50) {
	$output_g1_urls_num = $output_g1_urls_settings;
}
else {
	$output_g1_urls_num = 10;
}
////////Number Of G2 Hosts Out Read Check:
if ($output_g2_hosts_settings == false) {
	$output_g2_hosts_settings = OUTPUT_G2_HOSTS;
}
if ($output_g2_hosts_settings >= 1 && $output_g2_hosts_settings <= 100) {
	$output_g2_hosts_num = $output_g2_hosts_settings;
}
else {
	$output_g2_hosts_num = 25;
}
////////Number Of G2 URLs Out Read Check:
if ($output_g2_urls_settings == false) {
	$output_g2_urls_settings = OUTPUT_G2_URLS;
}
if ($output_g2_urls_settings >= 1 && $output_g2_urls_settings <= 50) {
	$output_g2_urls_num = $output_g2_urls_settings;
}
else {
	$output_g2_urls_num = 10;
}
////////Number Of Kad Hosts Out Read Check:
if ($output_kad_hosts_settings == false) {
	$output_kad_hosts_settings = OUTPUT_KAD_HOSTS;
}
if ($output_kad_hosts_settings >= 1 && $output_kad_hosts_settings <= 100) {
	$output_kad_hosts_num = $output_kad_hosts_settings;
}
else {
	$output_kad_hosts_num = 25;
}
////////Number Of Kad URLs Out Read Check:
if ($output_kad_urls_settings == false) {
	$output_kad_urls_settings = OUTPUT_KAD_URLS;
}
if ($output_kad_urls_settings >= 1 && $output_kad_urls_settings <= 50) {
	$output_kad_urls_num = $output_kad_urls_settings;
}
else {
	$output_kad_urls_num = 10;
}
////////Number Of 'other networks' Hosts Out Read Check:
if ($output_oth_hosts_settings == false) {
	$output_oth_hosts_settings = OUTPUT_OTHER_HOSTS;
}
if ($output_oth_hosts_settings >= 1 && $output_oth_hosts_settings <= 100) {
	$output_oth_hosts_num = $output_oth_hosts_settings;
}
else {
	$output_oth_hosts_num = 25;
}
////////Number Of 'other networks' URLs Out Read Check:
if ($output_oth_urls_settings == false) {
	$output_oth_urls_settings = OUTPUT_OTHER_URLS;
}
if ($output_oth_urls_settings >= 1 && $output_oth_urls_settings <= 50) {
	$output_oth_urls_num = $output_oth_urls_settings;
}
else {
	$output_oth_urls_num = 10;
}
////////Max. Number Of Hours For Hosts Before Expire:
if ($expire_hosts_settings == false) {
	$expire_hosts_settings = EXPIRE_HOSTS;
}
if ($expire_hosts_settings >= 1 && $expire_hosts_settings <= 48) {
	$expire_hosts_num = $expire_hosts_settings;
}
else {
	$expire_hosts_num = 24;
}
$expire_hosts_num = $expire_hosts_num * 3600;
////////Max. Number Of Hours For URLs Before Expire:
if ($expire_urls_settings == false) {
	$expire_urls_settings = EXPIRE_URLS;
}
if ($expire_urls_settings >= 1 && $expire_urls_settings <= 72) {
	$expire_urls_num = $expire_urls_settings;
}
else {
	$expire_urls_num = 48;
}
$expire_urls_num = $expire_urls_num * 3600;
////////Number Of Hours For URLs Before Ban Expires:
if ($expire_ban_gwc_settings == false) {
	$expire_ban_gwc_settings = EXPIRE_BAD_GWCS;
}
if ($expire_ban_gwc_settings >= 1 && $expire_ban_gwc_settings <= 72) {
	$delete_gwc_time = $expire_ban_gwc_settings;
}
else {
	$delete_gwc_time = 48;
}
$delete_gwc_time = $delete_gwc_time * 3600;
////////Number Of Hours For URLs Added Manually Before Expire:
if ($extend_url_add == false) {
	$extend_url_add = EXTEND_ADDS;
}
if ($extend_url_add >= 1 && $extend_url_add <= 72) {
	$extend_url = $extend_url_add;
}
else {
	$extend_url = 48;
}
$extend_url = $extend_url * 3600;
////////Maximum Size Allowed For IP List
if ($limit_ip_list_settings == false) {
	$limit_ip_list_settings = LIMIT_IP_LIST;
}
if ($limit_ip_list_settings == false || $limit_ip_list_settings < 5) {
	$limit_ip_list_settings = 20;
}
$hardlimit1 = $limit_ip_list_settings * 1024;
if(file_exists('tracking/store.dat') == false) {
	$xio = fopen('tracking/store.dat', 'x');
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
///////////////Checking File Size:
if (filesize('tracking/store.dat') > $hardlimit1) {
	$writeover = fopen('tracking/store.dat', 'w');
	flock($writeover, LOCK_EX);
	flock($writeover, LOCK_UN);
	fclose($writeover);
}
////////Maximum Size Allowed For Cache List
if ($limit_cache_list_settings == false) {
	$limit_cache_list_settings = LIMIT_CACHE_LIST;
}
if ($limit_cache_list_settings == false || $limit_cache_list_settings < 5) {
	$limit_cache_list_settings = 20;
}
$hardlimit2 = $limit_cache_list_settings * 1024;
if ($g1_active == true) {
	if(file_exists('gnutella/caches/good/store.dat') == false) {
		$iio = fopen('gnutella/caches/good/store.dat', 'x');
		flock($iio, LOCK_EX);
		flock($iio, LOCK_UN);
		fclose($iio);
	}
	if (filesize('gnutella/caches/good/store.dat') > $hardlimit2) {
		$writeovergf = fopen('gnutella/caches/good/store.dat', 'w');
		flock($writeovergf, LOCK_EX);
		flock($writeovergf, LOCK_UN);
		fclose($writeovergf);
	}
}
if ($g2_active == true) {
	if(file_exists('gnutella2/caches/good/store.dat') == false) {
		$lld = fopen('gnutella2/caches/good/store.dat', 'x');
		flock($lld, LOCK_EX);
		flock($lld, LOCK_UN);
		fclose($lld);
	}
	if (filesize('gnutella2/caches/good/store.dat') > $hardlimit2) {
		$writeover2 = fopen('gnutella2/caches/good/store.dat', 'w');
		flock($writeover2, LOCK_EX);
		flock($writeover2, LOCK_UN);
		fclose($writeover2);
	}
}
if ($kad_active == true) {
	if(file_exists('kad/caches/good/store.dat') == false) {
		$lld = fopen('kad/caches/good/store.dat', 'x');
		flock($lld, LOCK_EX);
		flock($lld, LOCK_UN);
		fclose($lld);
	}
	if (filesize('kad/caches/good/store.dat') > $hardlimit2) {
		$writeover2 = fopen('kad/caches/good/store.dat', 'w');
		flock($writeover2, LOCK_EX);
		flock($writeover2, LOCK_UN);
		fclose($writeover2);
	}
}
if ($g1_active == true) {
	if(file_exists('gnutella/caches/bad/store.dat') == false) {
		$iiow = fopen('gnutella/caches/bad/store.dat', 'x');
		flock($iiow, LOCK_EX);
		flock($iiow, LOCK_UN);
		fclose($iiow);
	}
	if (filesize('gnutella/caches/bad/store.dat') > $hardlimit2) {
		$writeover1ww = fopen('gnutella/caches/bad/store.dat', 'w');
		flock($writeover1ww, LOCK_EX);
		flock($writeover1ww, LOCK_UN);
		fclose($writeover1ww);
	}
}
if ($g2_active == true) {
	if(file_exists('gnutella2/caches/bad/store.dat') == false) {
		$lldqq = fopen('gnutella2/caches/bad/store.dat', 'x');
		flock($lldqq, LOCK_EX);
		flock($lldqq, LOCK_UN);
		fclose($lldqq);
	}
	if (filesize('gnutella2/caches/bad/store.dat') > $hardlimit2) {
		$writeover2xx = fopen('gnutella2/caches/bad/store.dat', 'w');
		flock($writeover2xx, LOCK_EX);
		flock($writeover2xx, LOCK_UN);
		fclose($writeover2xx);
	}
}
if ($kad_active == true) {
	if(file_exists('kad/caches/bad/store.dat') == false) {
		$lldla = fopen('kad/caches/bad/store.dat', 'x');
		flock($lldla, LOCK_EX);
		flock($lldla, LOCK_UN);
		fclose($lldla);
	}
	if (filesize('kad/caches/bad/store.dat') > $hardlimit2) {
		$writeover2kk = fopen('kad/caches/bad/store.dat', 'w');
		flock($writeover2kk, LOCK_EX);
		flock($writeover2kk, LOCK_UN);
		fclose($writeover2kk);
	}
}
if ($other_networks_active == true) {
	foreach($other_networks as $other_net_known) {
		$other_net_known = strtolower($other_net_known);
		if(file_exists($other_net_known.'/caches/good/store.dat') == false) {
			$lldla = fopen($other_net_known.'/caches/good/store.dat', 'x');
			flock($lldla, LOCK_EX);
			flock($lldla, LOCK_UN);
			fclose($lldla);
		}
		if (filesize($other_net_known.'/caches/good/store.dat') > $hardlimit2) {
			$writeover2kk = fopen($other_net_known.'/caches/good/store.dat', 'w');
			flock($writeover2kk, LOCK_EX);
			flock($writeover2kk, LOCK_UN);
			fclose($writeover2kk);
		}
		if(file_exists($other_net_known.'/caches/bad/store.dat') == false) {
			$lldla = fopen($other_net_known.'/caches/bad/store.dat', 'x');
			flock($lldla, LOCK_EX);
			flock($lldla, LOCK_UN);
			fclose($lldla);
		}
		if (filesize($other_net_known.'/caches/bad/store.dat') > $hardlimit2) {
			$writeover2kk = fopen($other_net_known.'/caches/bad/store.dat', 'w');
			flock($writeover2kk, LOCK_EX);
			flock($writeover2kk, LOCK_UN);
			fclose($writeover2kk);
		}
	}
}
////////Maximum Size Allowed For Host List
if ($limit_host_list_settings == false) {
	$limit_host_list_settings = LIMIT_HOST_LIST;
}
if ($limit_host_list_settings == false || $limit_host_list_settings < 5) {
	$limit_host_list_settings = 20;
}
$hardlimit3 = $limit_host_list_settings * 1024;
if ($g1_active == true) {
	if(file_exists('gnutella/hosts/store.dat') == false) {
		$ad = fopen('gnutella/hosts/store.dat', 'x');
		flock($ad, LOCK_EX);
		flock($ad, LOCK_UN);
		fclose($ad);
	}
	if (filesize('gnutella/hosts/store.dat') > $hardlimit3) {
		$writeover3 = fopen('gnutella/hosts/store.dat', 'w');
		flock($writeover3, LOCK_EX);
		flock($writeover3, LOCK_UN);
		fclose($writeover3);
	}
}
if ($g2_active == true) {
	if(file_exists('gnutella2/hosts/store.dat') == false) {
		$as = fopen('gnutella2/hosts/store.dat', 'x');
		flock($as, LOCK_EX);
		flock($as, LOCK_UN);
		fclose($as);
	}
	if (filesize('gnutella2/hosts/store.dat') > $hardlimit3) {
		$writeover4 = fopen('gnutella2/hosts/store.dat', 'w');
		flock($writeover4, LOCK_EX);
		flock($writeover4, LOCK_UN);
		fclose($writeover4);
	}
}
if ($kad_active == true) {
	if(file_exists('kad/hosts/store.dat') == false) {
		$as = fopen('kad/hosts/store.dat', 'x');
		flock($as, LOCK_EX);
		flock($as, LOCK_UN);
		fclose($as);
	}
	if (filesize('kad/hosts/store.dat') > $hardlimit3) {
		$writeover4 = fopen('kad/hosts/store.dat', 'w');
		flock($writeover4, LOCK_EX);
		flock($writeover4, LOCK_UN);
		fclose($writeover4);
	}
}
if ($other_networks_active == true) {
	foreach($other_networks as $other_net_known) {
		$other_net_known = strtolower($other_net_known);
		if(file_exists($other_net_known.'/hosts/store.dat') == false) {
			$lldla = fopen($other_net_known.'/hosts/store.dat', 'x');
			flock($lldla, LOCK_EX);
			flock($lldla, LOCK_UN);
			fclose($lldla);
		}
		if (filesize($other_net_known.'/hosts/store.dat') > $hardlimit2) {
			$writeover2kk = fopen($other_net_known.'/hosts/store.dat', 'w');
			flock($writeover2kk, LOCK_EX);
			flock($writeover2kk, LOCK_UN);
			fclose($writeover2kk);
		}
	}
}
////////Maximum Size Allowed For Other Lists:
if ($limit_other_lists_settings == false) {
	$limit_other_lists_settings = LIMIT_OTHER;
}
if ($limit_other_lists_settings == false || $limit_other_lists_settings < 5) {
	$limit_other_lists_settings = 20;
}
$hardlimit4 = $limit_other_lists_settings * 1024;
//#######Client Info Tracking:
if(file_exists('info/statistics/client_req.dat') == false) {
	$acc = fopen('info/statistics/client_req.dat', 'x');
	flock($acc, LOCK_EX);
	flock($acc, LOCK_UN);
	fclose($acc);
}
///////////////Checking File Size:
if (filesize('info/statistics/client_req.dat') > $hardlimit4) {
	///////////////Managing the Client Info Tracking:
	$req_hold_gf = fopen('info/statistics/client_req.dat', 'r+');
	flock($req_hold_gf, LOCK_EX);
	$stats_reading_cli = file('info/statistics/client_req.dat');
	$cli_counterosoa = count($stats_reading_cli);
	if ($cli_counterosoa > $throttled_stats_clients && $cli_counterosoa == true) {
		$throttle_keeper = $cli_counterosoa - $throttled_stats_clients;
		ftruncate($req_hold_gf, 0);
		for ($xasa3 = $throttle_keeper; $xasa3 < $cli_counterosoa; $xasa3++) {
			fwrite($req_hold_gf, $stats_reading_cli[$xasa3]);
		}
	}
	flock($req_hold_gf, LOCK_UN);
	fclose($req_hold_gf);
	///////////////Checking File Size:
	if (filesize('info/statistics/client_req.dat') > $hardlimit4) {
		$writeover5 = fopen('info/statistics/client_req.dat', 'w');
		flock($writeover5, LOCK_EX);
		flock($writeover5, LOCK_UN);
		fclose($writeover5);
	}
}
//#######Requests An Hour:
if(file_exists('info/statistics/requests_hour.dat') == false) {
	$achg = fopen('info/statistics/requests_hour.dat', 'x');
	flock($achg, LOCK_EX);
	flock($achg, LOCK_UN);
	fclose($achg);
}
///////////////Checking File Size:
if (filesize('info/statistics/requests_hour.dat') > $hardlimit4) {
	///////////////Managing the requests tracking:
	$stats_real_time = time();
	$req_hold_gr = fopen('info/statistics/requests_hour.dat', 'r+');
	flock($req_hold_gr, LOCK_EX);
	$stats_reading_hour1 = file('info/statistics/requests_hour.dat');
	flock($req_hold_gr, LOCK_UN);
	fclose($req_hold_gr);
	$subtract_hours1 = 0;
	foreach ($stats_reading_hour1 as $time_stats) {
		$full_time_alloc = $stats_real_time - $time_stats;
		if ($full_time_alloc > 3600) {
			$subtract_hours1++;
		}
	}
	if ($subtract_hours1 == true) {
		$req_hold_ee = fopen('info/statistics/requests_hour.dat', 'r+');
		flock($req_hold_ee, LOCK_EX);
		$subtr_req_hours = count($stats_reading_hour1);
		if ($subtract_hours1 > 0) {
			ftruncate($req_hold_ee, 0);
			for ($xasa = $subtract_hours1; $xasa <= $subtr_req_hours; $xasa++) {
				fwrite($req_hold_ee, $stats_reading_hour1[$xasa]);
			}
		}
		flock($req_hold_ee, LOCK_UN);
		fclose($req_hold_ee);
	}
	///////////////Checking File Size:
	if (filesize('info/statistics/requests_hour.dat') > $hardlimit4) {
		$writeover6 = fopen('info/statistics/requests_hour.dat', 'w');
		flock($writeover6, LOCK_EX);
		flock($writeover6, LOCK_UN);
		fclose($writeover6);
	}
}
//#######Updates An Hour:
if(file_exists('info/statistics/updates_hour.dat') == false) {
	$achgssa = fopen('info/statistics/updates_hour.dat', 'x');
	flock($achgssa, LOCK_EX);
	flock($achgssa, LOCK_UN);
	fclose($achgssa);
}
///////////////Checking File Size:
if (filesize('info/statistics/updates_hour.dat') > $hardlimit4) {
	///////////////Managing the Updates an hour tracking:
	$stats_real_time1 = time();
	$req_hold_ga = fopen('info/statistics/updates_hour.dat', 'r+');
	flock($req_hold_ga, LOCK_EX);
	$stats_reading_hour3 = file('info/statistics/updates_hour.dat');
	flock($req_hold_ga, LOCK_UN);
	fclose($req_hold_ga);
	$subtract_hours1 = 0;
	foreach ($stats_reading_hour3 as $time_stats1) {
		$full_time_alloc = $stats_real_time1 - $time_stats1;
		if ($full_time_alloc > 3600) {
			$subtract_hours2++;
		}
	}
	if ($subtract_hours2 == true) {
		$req_hold_ee2 = fopen('info/statistics/updates_hour.dat', 'r+');
		flock($req_hold_ee2, LOCK_EX);
		$subtr_req_hours2 = count($stats_reading_hour3);
		if ($subtract_hours2 > 0) {
			ftruncate($req_hold_ee2, 0);
			for ($xasa2 = $subtract_hours2; $xasa2 <= $subtr_req_hours2; $xasa2++) {
				fwrite($req_hold_ee2, $stats_reading_hour3[$xasa2]);
			}
		}
		flock($req_hold_ee2, LOCK_UN);
		fclose($req_hold_ee2);
	}
	///////////////Checking File Size:
	if (filesize('info/statistics/updates_hour.dat') > $hardlimit4) {	
		$writeover7 = fopen('info/statistics/updates_hour.dat', 'w');
		flock($writeover7, LOCK_EX);
		flock($writeover7, LOCK_UN);
		fclose($writeover7);
	}
}
//####################Override When Manual:
if ($ovr_settings == false) {
	$ovr_settings = OVERRIDE;
}
$ovr_settings = strtolower($ovr_settings);
switch ($ovr_settings) {
	case 'yes':
		$ovr_active = true;
		break;
	case 'no':
		$ovr_active = false;
		break;
	default:
		$ovr_active = false;
}
//####################Shuffle Hosts Check:
if ($shuffle_hosts_settings == false) {
	$shuffle_hosts_settings = SHUFFLE_HOSTS;
}
$shuffle_hosts_settings = strtolower($shuffle_hosts_settings);
switch ($shuffle_hosts_settings) {
	case 'yes':
		$shuffle_hosts_active = true;
		break;
	case 'no':
		$shuffle_hosts_active = false;
		break;
	default:
		$shuffle_hosts_active = true;
}
//####################Shuffle URLs Check:
if ($shuffle_urls_settings == false) {
	$shuffle_urls_settings = SHUFFLE_URLS;
}
$shuffle_urls_settings = strtolower($shuffle_urls_settings);
switch ($shuffle_urls_settings) {
	case 'yes':
		$shuffle_urls_active = true;
		break;
	case 'no':
		$shuffle_urls_active = false;
		break;
	default:
		$shuffle_urls_active = true;
}
//####################Log Errors Variables Check:
//#######Log Major Errors.
if ($log_script_settings == false) {
	$log_script_settings = SCRIPT_ERRORS;
}
$log_script_settings = strtolower($log_script_settings);
switch ($log_script_settings) {
	case 'yes':
		$log_php_active = true;
		break;
	case 'no':
		$log_php_active = false;
		break;
	default:
		$log_php_active = false;
}
//#######Log Major Errors.
if ($log_major_settings == false) {
	$log_major_settings = MAJOR_ERRORS;
}
$log_major_settings = strtolower($log_major_settings);
switch ($log_major_settings) {
	case 'yes':
		$log_major_active = true;
		break;
	case 'no':
		$log_major_active = false;
		break;
	default:
		$log_major_active = false;
}
//#######Log Minor Errors.
if ($log_minor_settings == false) {
	$log_minor_settings = MINOR_ERRORS;
}
$log_minor_settings = strtolower($log_minor_settings);
switch ($log_minor_settings) {
	case 'yes':
		$log_minor_active = true;
		break;
	case 'no':
		$log_minor_active = false;
		break;
	default:
		$log_minor_active = false;
}
//#######Log Split Size Limit.
if($log_size_split == false) {
	$log_size_split = LOG_SPLIT;
}
if ($log_size_split == false || $log_size_split < 5) {
	$log_size_split = 512;
}
$log_size_split = $log_size_split * 1024;
//####################Extra Info Variables Check:
//#######Web Front:
if ($web_front_settings == false) {
	$web_front_settings = WEB_FRONT;
}
$web_front_settings = strtolower($web_front_settings);
switch ($web_front_settings) {
	case 'yes':
		$web_front_active = true;
		break;
	case 'no':
		$web_front_active = false;
		break;
	default:
		$web_front_active = false;
}
//#######Stats Option.
if ($stats_settings == false) {
	$stats_settings = STATS;
}
$stats_settings = strtolower($stats_settings);
switch ($stats_settings) {
	case 'yes':
		$stats_active = true;
		break;
	case 'no':
		$stats_active = false;
		break;
	default:
		$stats_active = false;
}
//#######Personal Info Display:
if ($personal_settings == false) {
	$personal_settings = PERSONAL;
}
$personal_settings = strtolower($personal_settings);
switch ($personal_settings) {
	case 'yes':
		$personal_active = true;
		break;
	case 'no':
		$personal_active = false;
		break;
	default:
		$personal_active = false;
}
//#######Your Nickname.
if ($nickname_settings == false) {
	$nickname_settings = NICKNAME;
}
if ($nickname_settings != false) {
	$nickname = $nickname_settings;
}
else {
	$nickname = false;
}
//#######Your Email.
if ($email_settings == false) {
	$email_settings = EMAIL;
}
if ($email_settings != false) {
	$email = $email_settings;
}
else {
	$email = false;
}
//#######Your Site.
if ($site_settings == false) {
	$site_settings = SITE;
}
if ($site_settings != false && $site_settings != 'http://') {
	$sitenamer = $site_settings;
}
else {
	$sitenamer = false;
}
/////////////////////////////////////////////////
//Start-Up:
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
	$phpvs_detect_cleaned = substr($phpvs_detect_dirty, 0, 1);
	if ($phpvs_detect_cleaned < '5') { 
		trigger_error('Please upgrade your PHP build to the version 5 series, thank you.', 256);
	}
}
//Testing For File Creating / Writing:
if (function_exists('fopen') == true) {				//Does fopen exist?
	if(file_exists('setup/test.dat') == false) {	//Does this file exist?
		$acc = fopen('setup/test.dat', 'x');		//Create the test file.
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
/////////////////////////////////////////////////
//Loading Core GWC Functions:
//########################
///Getting the variables carried in the URL:
//########################
///////////The Client Variable For The Client Name:
function var_clientkind() {
	if (isset($_GET['client']) == true) {
		$clientsee = $_GET['client'];
		$clientsee = remove_escapes($clientsee);
		return $clientsee;
	}
	else {
		return false;
	}
}
///////////The Version Variable For The Client Version:
function var_versionkind() {
	if (isset($_GET['version']) == true) {
		$versionsee = $_GET['version'];
		$versionsee = remove_escapes($versionsee);
		return $versionsee;
	}
	else {
		return false;
	}
}
///////////The Net Variable To Tell Which Network To Communicate With:
function var_net() {
	if (isset($_GET['net']) == true) {
		$connect_net = $_GET['net'];
		$connect_net = remove_escapes($connect_net);
		return $connect_net;
	}
	else {
		return false;
	}
}
///////////The Get Variable To Send Hosts And URLs Or Not:
function var_get() {
	if (isset($_GET['get']) == true) {
		$send = $_GET['get'];
		return $send;
	}
	else {
		return false;
	}
}
///////////The Update Variable To Gain Updates Or Not:
function var_updates() {
	if (isset($_GET['update']) == true) {
		$receive = $_GET['update'];
		return $receive;
	}
	else {
		return false;
	}
}
///////////The IP Variable For Hosts
function var_ip() {
	if (isset($_GET['ip']) == true) {
		$ip_client_given = $_GET['ip'];
		$ip_client_given = remove_escapes($ip_client_given);
		return $ip_client_given;
	}
	else {
		return false;
	}
}
///////////The IP Variable For Hosts
function var_ip1() {
	if (isset($_GET['ip1']) == true) {
		$ip1_client_given = $_GET['ip1'];
		$ip1_client_given = remove_escapes($ip1_client_given);
		return $ip1_client_given;
	}
	else {
		return false;
	}
}
///////////The URL Variable For Caches
function var_url() {
	if (isset($_GET['url']) == true) {
		$url_cache_given = $_GET['url'];
		$url_cache_given = remove_escapes($url_cache_given);
		return $url_cache_given;
	}
	else {
		return false;
	}
}
///////////The URL Variable For Caches
function var_url1() {
	if (isset($_GET['url1']) == true) {
		$url1_cache_given = $_GET['url1'];
		$url1_cache_given = remove_escapes($url1_cache_given);
		return $url1_cache_given;
	}
	else {
		return false;
	}
}
///////////The Cluster Variable
function var_cluster() {
	if (isset($_GET['cluster']) == true) {
		$cluster_given = $_GET['cluster'];
		$cluster_given = remove_escapes($cluster_given);
		return $cluster_given;
	}
	else {
		return false;
	}
}
///////////The Leaves Variable For Gnutella2 Leaf Count
function var_leaves() {
	if (isset($_GET['x_leaves']) == true) {
		$leaves_given = $_GET['x_leaves'];
		$leaves_given = remove_escapes($leaves_given);
		return $leaves_given;
	}
	else {
		return false;
	}
}
///////////The Statfile Variable To Gain Updates Or Not:
function var_statfile() {
	if (isset($_GET['statfile']) == true) {
		$statfile_given = $_GET['statfile'];
		return $statfile_given;
	}
	else {
		return false;
	}
}
///////////The Support Variable For Cache Details
function var_support() {
	if (isset($_GET['support']) == true) {
		$supp_given = $_GET['support'];
		return $supp_given;
	}
	else {
		return false;
	}
}
///////////The Info Variable To Give Details On The Cache:
function var_info() {
	if (isset($_GET['info']) == true) {
		$info_given = $_GET['info'];
		return $info_given;
	}
	else {
		return false;
	}
}
///////////The Ping Variable For HELLO:
function var_ping_first() {
	if (isset($_GET['ping']) == true) {
		$pinger_first_given = $_GET['ping'];
		return $pinger_first_given;
	}
	else {
		return false;
	}
}
///////////The Hostfile Variable For Hosts:
function var_hostfile() {
	if (isset($_GET['hostfile']) == true) {
		$hostfile_given = $_GET['hostfile'];
		return $hostfile_given;
	}
	else {
		return false;
	}
}
///////////The URLfile Variable For URLs:
function var_urlfile() {
	if (isset($_GET['urlfile']) == true) {
		$urlfile_given = $_GET['urlfile'];
		return $urlfile_given;
	}
	else {
		return false;
	}
}
///////////The GWCS Variable For URLs:
function var_gwcs() {
	if (isset($_GET['gwcs']) == true) {
		$gwcs_given = $_GET['gwcs'];
		return $gwcs_given;
	}
	else {
		return false;
	}
}
///////////The bfile Variable Asking For Hosts & Urls:
function var_bfile() {
	if (isset($_GET['bfile']) == true) {
		$bfile_given = $_GET['bfile'];
		return $bfile_given;
	}
	else {
		return false;
	}
}
///////////The Multi Variable:
function var_multi() {
	if (isset($_GET['multi']) == true) {
		$multi_given = $_GET['multi'];
		return $multi_given;
	}
	else {
		return false;
	}
}
///////////The Cache Variable:
function var_cachevar() {
	if (isset($_GET['cache']) == true) {
		$cachevar_given = $_GET['cache'];
		return $cachevar_given;
	}
	else {
		return false;
	}
}
///////////Block Over-Ride:
function local_override() {
	if (isset($_GET['ovr']) == true) {
		$loc_ovr = $_GET['ovr'];
		return $loc_ovr;
	}
	else {
		return false;
	}
}
///////////The Compression Variable(*Not Implemented*):
function var_gwc_compression() {
	if (isset($_GET['compression']) == true) {
		$compression_given = $_GET['compression'];
		return $compression_given;
	}
	else {
		return false;
	}
}
///////////The Data Variable(*Not Implemented*):
function var_data() {
	if (isset($_GET['data']) == true) {
		$data_given = $_GET['data'];
		return $data_given;
	}
	else {
		return false;
	}
}
///////////The UHC Variable For UDP(*Not Implemented*):
function var_uhc() {
	if (isset($_GET['uhc']) == true) {
		$uhc_given = $_GET['uhc'];
		return $uhc_given;
	}
	else {
		return false;
	}
}
///////////The UKHL Variable For UDP(*Not Implemented*):
function var_ukhl() {
	if (isset($_GET['ukhl']) == true) {
		$ukhl_given = $_GET['ukhl'];
		return $ukhl_given;
	}
	else {
		return false;
	}
}
///////////The ipv6 Variable For Requesting IPv6 IP Addresses(*Not Implemented*):
function var_ipv6() {
	if (isset($_GET['ipv6']) == true) {
		$ipv6_given = $_GET['ipv6'];
		if ($ipv6_given == '0') {
			return '0';		//IPv4 only
		}
		elseif ($ipv6_given == '1') {
			return '1';	//Any IP (v4 and v6)
		}
		elseif ($ipv6_given == '2') {
			return '2';		//IPv6 only
		}
		else {
			return '3';	//Any IP (v4 and v6)
		}
	}
	else {
		return '0';			//IPv4 assumed
	}
}
///////////Skimming GET Variables Of PHP Escape Codes:
function remove_escapes($task_str) {
	$task_str = str_ireplace("\r", "", $task_str);
	$task_str = str_ireplace("\n", "", $task_str);
	$task_str = str_ireplace("\0", "", $task_str);
	$task_str = str_ireplace("\v", "", $task_str);
	$task_str = str_ireplace("\f", "", $task_str);
	$task_str = str_ireplace("\t", "", $task_str);
	$task_str = str_ireplace("|", "", $task_str);
	return $task_str;
}
//////////////////
//###########
//#This page is for
//#determining the
//#output responses.
//###########
//SPECIFICATION: 1
//###########
//////////////////Informational Response:
function output_info_old($g1_iftrue, $g2_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3) {
	global $log_size_split, $log_php_active;
	$output = null;
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			$output .= "PONG ".$cache_ver."\r\n";				//PONG Beacon Cache X.X.X
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 ping mishandled"."\r\n");
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			$output .= "OK"."\r\n";								//OK
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			$output .= "WARNING: ";
			if ($info_field_3 == "rejected_ip") {				//Rejected IP
				$output .= "Rejected IP"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {			//Rejected URL (*DISABLED*)
				$output .= "Rejected URL"."\r\n";
			}
			elseif ($info_field_3 == "invalid_ip") {			//Invalid IP
				$output .= "Invalid IP"."\r\n";
			}
			elseif ($info_field_3 == "invalid_url") {			//Invalid URL
				$output .= "Invalid URL"."\r\n";
			}
			elseif ($info_field_3 == "already") {				//URL Already In The Cache (*DISABLED*)
				$output .= "URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {			//IP Already In The Cache
				$output .= "IP already updated"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 update - warning - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 update - mishandled"."\r\n");
		}
	}
	elseif ($info_field_1 == "bad") {
	//WARNINGS
		if ($info_field_2 == "warning") {
			$output .= "WARNING: ";
			if ($info_field_3 == "early") {						//Too Early
				$output .= "You came back too early"."\r\n";
			}
			elseif ($info_field_3 == "browser") {				//Web Browsers Not Allowed To Update An IP
				$output .= "Web Browsers Not Allowed To Update An IP"."\r\n";
			}
			elseif ($info_field_3 == "mute") {					//MUTE_net on spec. 1 blocked.
				$output .= "Not a MWebCache"."\r\n";
			}
			elseif ($info_field_3 == "cli_missing") {			//Missing the client name!
				$output .= "Invalid Client"."\r\n";
			}
			elseif ($info_field_3 == "banned") {				//Banned client name!
				$output .= "Client BANNED"."\r\n";
			}
			elseif ($info_field_3 == "format") {				//Bad Request!
				$output .= "Invalid Format"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 bad - warning - mishandled"."\r\n");
			}
		}
		elseif ($info_field_2 == "error") {
			$output .= "ERROR: ";
			if ($info_field_3 == "network") {						//Wrong Network
				$output .= "Network not supported"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 bad - error - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 bad - mishandled"."\r\n");
		}
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.1 no grouping - mishandled"."\r\n");
	}
	return $output;
}
//////////////////URLs:
function output_url_old($alt_cache) {
	global $log_size_split, $log_php_active;
	if ($alt_cache == true) {
		$output = $alt_cache;									//Outputting URLs
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 1 URL output mishandled"."\r\n");
		return false;
	}
}
//////////////////Hosts:
function output_host_old($host) {
	global $log_size_split, $log_php_active;
	if ($host == true) {
		$output = $host;										//Outputting IPs
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 1 Host output mishandled"."\r\n");
		return false;
	}
}
//////////////////
//###########
//#This page is for
//#determining the
//#output responses.
//###########
//SPECIFICATION: 2
//###########
//////////////////I - Informational Response:
function output_info($gnutella_vs, $g1_iftrue, $g2_iftrue, $kad_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3, $other_nets_iftrue, $other_networks) {
	global $log_size_split, $log_php_active;
	$output = null;
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			if ($g1_iftrue == "gnutella") {
				$network_total_arr[] = "gnutella";
			}
			if ($g2_iftrue == "gnutella2") {
				$network_total_arr[] = "gnutella2";
			}
			if ($kad_iftrue == "kad") {
				$network_total_arr[] = "kad";
			}
			if ($other_nets_iftrue == true) {
				if (isset($other_networks) == true) {
					foreach($other_networks as $extended_networkaa) {
						$network_total_arr[] = $extended_networkaa;
					}
				}
			}
			$imploded_all_nets = implode("-", $network_total_arr);
			if (isset($imploded_all_nets) == true) {
				//PONG Line
				$output .= "I|pong|".$cache_ver."|".$imploded_all_nets."\r\n";	//Ping Line With Networks
				//'networks' Line:
				$output .= "I|"."networks";
				foreach($network_total_arr as $extended_networked) {
					$output .= "|".$extended_networked;
				}
				$output .= "\r\n";
			}
			else {
				//PONG Line
				$output .= "I|pong|".$cache_ver."\r\n";	//Ping Line Without Networks
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 pong - version - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 pong - mishandled"."\r\n");
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			if ($info_field_3 == "already") {									//URL Already In The Cache
				$output .= "I|update|"."OK"."|URL|WARNING|ALREADY"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {							//IP Already In The Cache
				$output .= "I|update|"."OK"."|HOST|WARNING|ALREADY"."\r\n";
			}
			elseif ($info_field_3 == "url_ok") {								//URL OK
				$output .= "I|update|"."OK"."|URL|GOOD"."\r\n";
			}
			elseif ($info_field_3 == "ip_ok") {									//IP OK
				$output .= "I|update|"."OK"."|HOST|GOOD"."\r\n";
			}
			else {																//OK
				$output .= "I|update|"."OK"."|GOOD"."\r\n";
			}
		}
		elseif ($info_field_2 == "ok_safe") {
			$output .= "OK"."\r\n";
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			if ($info_field_3 == "rejected_ip") {										//Rejected IP
				$output .= "I|update|"."OK"."|HOST|WARNING|BAD"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {									//Rejected URL
				$output .= "I|update|"."OK"."|URL|WARNING|BAD"."\r\n";
			}
			elseif ($info_field_3 == "invalid_ip") {									//Rejected IP
				$output .= "I|update|"."OK"."|HOST|WARNING|INVALID"."\r\n";
			}
			elseif ($info_field_3 == "invalid_url") {									//Rejected URL
				$output .= "I|update|"."OK"."|URL|WARNING|INVALID"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 update - warning - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 update - mishandled"."\r\n");
		}
	}
	elseif ($info_field_1 == "bad") {
	//WARNINGS
		if ($info_field_2 == "warning") {
			if ($info_field_3 == "early") {												//Too Early
				$output .= "I|WARNING|CLIENT|EARLY"."\r\n";
			}
			elseif ($info_field_3 == "network") {											//Wrong Network
				$output .= "I|net-not-supported"."\r\n";
			}
			elseif ($info_field_3 == "banned") {										//Client Banned
				$output .= "I|WARNING|CLIENT|BANNED"."\r\n";
			}
			elseif ($info_field_3 == "browser") {										//Client Banned (Browser)
				$output .= "I|WARNING|CLIENT|BANNED|BROWSER"."\r\n";
			}
			elseif ($info_field_3 == "cli_missing") {									//Client Name Missing / Bad
				$output .= "I|WARNING|CLIENT|REQUEST|CLIENT|INVALID"."\r\n";
			}
			elseif ($info_field_3 == "bad_req") {										//Invalid Request
				$output .= "I|WARNING|CLIENT|REQUEST|INVALID"."\r\n";
			}
			else {
				log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 bad - warning - mishandled"."\r\n");
			}
		}
		else {
			log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.2 bad - mishandled"."\r\n");
		}
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec.2 no grouping - mishandled"."\r\n");
	}
	return $output;
}
//////////////////U - URLs:
function output_url($alt_cache, $age) {
	global $log_size_split, $log_php_active;
	if ($alt_cache == true) {
		$output = "U|".$alt_cache;
		if ($age == true) {
			$output.= "|".$age;													//Adding The Age.
		}
		else {
			$output.= "|"."1";													//Defaults To The Age Of 1 Second If None Present.
		}
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 URL output mishandled"."\r\n");
		return false;
	}
}
//////////////////H - Hosts:
function output_host($host, $age, $cluster) {
	global $log_size_split, $log_php_active;
	if ($host == true) {
		$output = "H|".$host;
		if ($cluster == false) {
			if ($age == true) {
				$output.= "|".$age;												//Adding The Age.
			}
			else {
				$output.= "|"."1";												//Defaults To The Age Of 1 Second If None Present.
			}
		}
		elseif ($cluster == true) {
			if ($age == true) {
				$output.= "|".$age."|".$cluster;								//Adding The Age.
			}
			else {
				$output.= "|"."1"."|".$cluster;									//Defaults To The Age Of 1 Second If None Present.
			}
		}
		return $output;
	}
	else {
		log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - (respond.php) spec. 2 Host output mishandled"."\r\n");
		return false;
	}
}
//#############
///Writing to file functions
//#############
///#########################Saving The Hosts:
function host_save($gnutella_typing, $host, $host_age, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $clustering_in, $timeout_list, $engine, $date_stamp, $leafy) {
	if ($host == true) {
//##############Processing Given Network:
		if ($gnutella_typing == true) {
			$gnutella_typing = strtolower($gnutella_typing);
			if(file_exists($gnutella_typing."/hosts/store.dat") == false) {
				$create = fopen($gnutella_typing."/hosts/store.dat", "x");
				flock($create, LOCK_EX);
				flock($create, LOCK_UN);
				fclose($create);
			}
			$reader = fopen($gnutella_typing."/hosts/store.dat", "a");
			flock($reader, LOCK_EX);
			if ($clustering_in == false) {
				fwrite($reader, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			elseif ($clustering_in == true && $clustering_in != null) {
				fwrite($reader, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			flock($reader, LOCK_UN);
			fclose($reader);
		}
	}
}
//##############
///#########################Saving The Good URLs:
//##############
function good_url_save($gnutella_typing2, $alt_cache_url, $cache_age, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $timeout_list2, $engine, $date_stamp, $pong_http_response) {
	if ($alt_cache_url == true) {
//##############Processing Given Network:
		if ($gnutella_typing2 == true) {
			$gnutella_typing2 = strtolower($gnutella_typing2);
			if(file_exists($gnutella_typing2."/caches/good/store.dat") == false) {
				$create = fopen($gnutella_typing2."/caches/good/store.dat", "x");
				flock($create, LOCK_EX);
				flock($create, LOCK_UN);
				fclose($create);
			}
			$reader = fopen($gnutella_typing2."/caches/good/store.dat", "a");
			flock($reader, LOCK_EX);
			fwrite($reader, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
			flock($reader, LOCK_UN);
			fclose($reader);
		}
	}
}
///#########################Tracking Incoming IP (Writing and Reading):
function too_early($incoming_judge, $connect_times) {
	if(file_exists("tracking/store.dat") == false) {
		$create8 = fopen("tracking/store.dat", "x");
		flock($create8, LOCK_EX);
		flock($create8, LOCK_UN);
		fclose($create8);
	}
	///////////////Managing IP Tracking:
	$expire_ip_tracking = 3300;
	$control_reader = fopen("tracking/store.dat", "r+");
	flock($control_reader, LOCK_EX);
	$obtain_ip_tracking = file("tracking/store.dat");
	$ip_tracking_counter = count($obtain_ip_tracking);
	if ($ip_tracking_counter >= 1) {
		$marker = 0;
		$marker2 = 0;
		foreach ($obtain_ip_tracking as $list_point) {
			$second_point[$marker] = $list_point;
			$second_point[$marker] = trim($second_point[$marker]);
			$second_point[$marker] .= "\r\n";
			list( , $age[$marker]) = explode("|", $second_point[$marker]);
			$marker++;
		}
		ftruncate($control_reader, 0);
		for ($restrict = $marker; $restrict > 0; $restrict--) {
			$ager[$marker2] = time() - $age[$marker2];
			if ($ager[$marker2] < $expire_ip_tracking) {
				fwrite($control_reader, $second_point[$marker2]);
			}
			$marker2++;
		}
	}
	flock($control_reader, LOCK_UN);
	fclose($control_reader);
	///////////////Reading and writing IP Tracking:
	$reader10 = fopen("tracking/store.dat", "a+");
	flock($reader10, LOCK_EX);
	$age_now = time();
	$counter = 0;
	$incoming_judge = trim($incoming_judge);
	$age_now = trim($age_now);
	$incoming_full = $incoming_judge."|".$age_now."\r\n";
	fwrite($reader10, $incoming_full);
	$tracker_a = file("tracking/store.dat");
	flock($reader10, LOCK_UN);
	fclose($reader10);
	foreach($tracker_a as $full_track) {
		$full_track = trim($full_track);
		list($curr_now_ip, $age_read) = explode("|", $full_track);
		$diff_age = $age_now - $age_read;
		if ($diff_age < 3300) {
			if ($curr_now_ip == $incoming_judge) {
				$counter++;
			}
		}
	}
	if ($counter > $connect_times) {
		return $incoming_judge;
	}
	elseif ($counter <= $connect_times) {
		return false;
	}
	else {
		return false;
	}
}
//#################
//##Updating BAD URL Listings:
//Used to track bad URLs.
//And to limit bad URL reconnects.
//#################
function bad_gwc_add($network, $cache_url_submit) {
	$existed_net = false;
	$go_return = false;
	//Checking For The Listing Files
	if (file_exists($network."/caches/bad/store.dat") == false) {
		$creation5 = fopen($network."/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_net = true;
	}
	//Bad GWC Cache Add (If Not Already There):
	if ($existed_net == false) {
		$control_network = fopen($network."/caches/bad/store.dat", "r+");
		flock($control_network, LOCK_EX);
		$obtain_network = file($network."/caches/bad/store.dat");
		flock($control_network, LOCK_UN);
		fclose($control_network);
		foreach ($obtain_network as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
	}
	if ($go_return == false) {
		$control_network = fopen($network."/caches/bad/store.dat", "a+");
		flock($control_network, LOCK_EX);
		$time_a = time();
		$cache_url_submit .= "|".$time_a;
		fwrite($control_network, $cache_url_submit);
		flock($control_network, LOCK_UN);
		fclose($control_network);
	}
}
function bad_gwc_check($delete_time, $network, $cache_url_submit) {
	$existed_net = false;
	$go_return = false;
	//Checking For The Listing Files
	if (file_exists($network."/caches/bad/store.dat") == false) {
		$creation5 = fopen($network."/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_net = true;
	}
	//Scanning Given Network File:
	if ($existed_net == false) {
		$control_net = fopen($network."/caches/bad/store.dat", "r+");
		flock($control_net, LOCK_EX);
		$obtain_net = file($network."/caches/bad/store.dat");
		foreach ($obtain_net as $url_look) {
			$url_look = rtrim($url_look);
			list($url_look, $url_watch) = explode("|", $url_look);
			$time_contf = time();
			$url_watch2 = $time_contf - $url_watch;
			if ($url_look == $cache_url_submit && $url_watch2 < $delete_time) {
				$go_return = true;
			}
			if ($url_watch2 < $delete_time) {
				$url_combined .= $url_look."|".$url_watch."\r\n";
			}
		}
		ftruncate($control_net, 0);
		fwrite($control_net, $url_combined);
		flock($control_net, LOCK_UN);
		fclose($control_net);
	}
	if ($go_return == true) {
		return true;
	}
	else {
		return false;
	}
}
function good_gwc_check($network) {
	global $log_size_split, $log_minor_active, $user_agent_super_glob, $fsockopen_active, $single_thread, $delete_gwc_time, $limit_g1_urls_num , $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $very_short_name, $very_short_name2, $port_nonstandard, $this_cache_detect, $other_net_known_check, $other_nets_callout, $g1_callout, $g2_callout, $kad_callout, $timeout_time, $just_cache_vs;
	//Saving global variables state
	$globed1 = $log_size_split;
	$globed2 = $log_minor_active;
	$globed3 = $user_agent_super_glob;
	$globed4 = $fsockopen_active;
	$globed5 = $single_thread;
	$globed6 = $delete_gwc_time;
	$globed7 = $limit_g1_urls_num;
	$globed8 = $limit_g2_urls_num;
	$globed9 = $limit_kad_urls_num;
	$globed10 = $limit_other_urls_num;
	$globed11 = $expire_urls_num;
	$globed12 = $very_short_name;
	$globed13 = $very_short_name2;
	$globed14 = $port_nonstandard;
	$globed15 = $this_cache_detect;
	$globed16 = $other_net_known_check;
	$globed17 = $other_nets_callout;
	$globed18 = $g1_callout;
	$globed19 = $g2_callout;
	$globed20 = $kad_callout;
	$globed21 = $timeout_time;
	$globed22 = $just_cache_vs;
	//Initializing some variables
	$existed_net = false;
	$for_realz = false;
	$which_gnutella = $network;
	$cache_spec = "2";
	$incoming_ip = "self";
	$date_sve_reada = gmdate("m/d/Y g:i:s A");
	$client_engine = "TEST ".$very_short_name2." ".$just_cache_vs." / Self";
	$which_client_ban = $client_engine;
	//Checking For The Listing Files
	if (file_exists($network."/caches/good/retry.dat") == false) {
		$creation5 = fopen($network."/caches/good/retry.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_net = true;
	}
	if (file_exists($network."/caches/good/store.dat") == false) {
		$creation6 = fopen($network."/caches/good/store.dat", "x");
		flock($creation6, LOCK_EX);
		flock($creation6, LOCK_UN);
		fclose($creation6);
	}
	//Checking Expired URL:
	if ($existed_net == false) {
		$control_reader88 = fopen($which_gnutella."/caches/good/retry.dat", "r+");
		flock($control_reader88, LOCK_EX);
		$cache_url_inprocessing_to_be1 = file($which_gnutella."/caches/good/retry.dat");
		flock($control_reader88, LOCK_UN);
		fclose($control_reader88);
		if ($other_net_known_check == true && $other_nets_callout == "other-nets") {
			///Already set...
		}
		elseif ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
			$limit_other_urls_num = $limit_g1_urls_num;
		}
		elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
			$limit_other_urls_num = $limit_g2_urls_num;
		}
		elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
			$limit_other_urls_num = $limit_kad_urls_num;
		}
		if (empty($cache_url_inprocessing_to_be1) == false) {
			$add_cachessda = null;
			$counter_for_rebuildss = 0;
			foreach ($cache_url_inprocessing_to_be1 as $rebuilding_retries) {
				if ($counter_for_rebuildss > 0) {
					$add_cachessda .= $rebuilding_retries;
				}
				$counter_for_rebuildss++;
			}
			$control_reader8877 = fopen($which_gnutella."/caches/good/retry.dat", "w+");
			flock($control_reader8877, LOCK_EX);
			fwrite($control_reader8877, $add_cachessda);
			flock($control_reader8877, LOCK_UN);
			fclose($control_reader8877);
			$cache_url_inprocessing = trim($cache_url_inprocessing_to_be1[0]);
			if (empty($cache_url_inprocessing) == false) {
				$timer_oth_host = time();
				//Checking For Duplicates:
				$control_reader = fopen($which_gnutella."/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file($which_gnutella."/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_other_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$c_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$c_count++;
						$already_updated = true;
					}
				}
				if ($c_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$c_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$c_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$c_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$c_count++;																//Illegal Format
					$existed_alittle = true;
					$no_connecting = true;
				}
				else {
					$last_dot = strrpos($cache_url_arr[1], ".");
					$last_slash = strrpos($cache_url_arr[1], "/");
					$last_questionmark = strrpos($cache_url_arr[1], "?");
					if ($last_dot == true && $last_slash == true && $last_questionmark == true) {
						if ($last_dot > $last_slash) {
							if ($last_questionmark > $last_dot) {
								$c_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$c_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port For HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, $which_gnutella, $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$c_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
					$pong_found = "[Unknown]";
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
					$cacheping .= "Connection: Close"."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					$pong_found = "[Unknown]";
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "I|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "I|pong|") == true) {
								$pong_found = str_ireplace("I|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "I|pong");
					//$success_q3 = stristr($conngets, $which_gnutella);								//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
					$success_kill = stristr($conngets, "I|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = strstr($conngets, '<');
					$blowup1 = stristr($conngets, "warning");
					$blowup2 = stristr($conngets, "error");
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "I|pong" detect...
						/*if ($success_q3 == false) {											//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
							$c_count++;
							$existed_alittle = true;
						}*/
						if ($success_mute == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$conngets = "";
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&hostfile=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Get Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								$spec1_triggert_check = true;
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "I|net-not-supported") == true) {
										$c_count++;
										$existed_alittle = true;
									}
									elseif (substr_count($parse_median, ":") == 1 && substr_count($parse_median, ".") == 3) {
										$spec1_ip_check2_colon = strpos($parse_median, ":");
										$spec1_ip_check2_dot = strrpos($parse_median, ".");
										if ($spec1_ip_check2_colon > $spec1_ip_check2_dot) {
											if ($spec1_ip_check2_colon > 7) {
												$spec1_triggert_check = false;
											}
										}
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = strstr($conngets, '<');
									$success_qee = stristr($conngets, "pong");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab2_bad = stristr($conngets, "u||");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$spec2_only_grab3_bad = stristr($conngets, "h||");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										if ($which_gnutella != "gnutella") {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($spec1_triggert_check == true) {
											$c_count++;
											$existed_alittle = true;
										}
									}
									elseif ($spec2_only_grab2_bad == true || $spec2_only_grab3_bad == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($success_qee == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if ($cacheaddress != false) {
											$cache_me2 = explode("://", $cacheaddress);
											if ($this_cache_detect == $cache_me2[1]) {
												$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
												$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=".$which_gnutella."&update=1&url=".$cacheaddress;	//Adding The URL Update Command
												$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
												$cacheping .= "Host: ".$url_final."\r\n";
												$cacheping .= "User-Agent: ".$cache_ver."\r\n";
												$cacheping .= "Connection: Close"."\r\n\r\n";
												fwrite($connecting, $cacheping);		//Sending The Data
												fclose($connecting);
											}
										}
									}
								}
							}
						}
					}
					else {															//NOT A GWebCache...
						$c_count++;
						$existed_alittle = true;
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$c_count++;
					$existed_alittle = true;
				}
				if ($c_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_".$which_gnutella."_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_".$which_gnutella."_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_".$which_gnutella."_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen($which_gnutella."/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file($which_gnutella."/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_other_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_oth_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
				}
				elseif ($already_updated == true) {
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
			}
		}
	}
	//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
	//Mapping back global variables state:
	$log_size_split = $globed1;
	$log_minor_active = $globed2;
	$user_agent_super_glob = $globed3;
	$fsockopen_active = $globed4;
	$single_thread = $globed5;
	$delete_gwc_time = $globed6;
	$limit_g1_urls_num = $globed7;
	$limit_g2_urls_num = $globed8;
	$limit_kad_urls_num = $globed9;
	$limit_other_urls_num = $globed10;
	$expire_urls_num = $globed11;
	$very_short_name = $globed12;
	$very_short_name2 = $globed13;
	$port_nonstandard = $globed14;
	$this_cache_detect = $globed15;
	$other_net_known_check = $globed16;
	$other_nets_callout = $globed17;
	$g1_callout = $globed18;
	$g2_callout = $globed19;
	$kad_callout = $globed20;
	$timeout_time = $globed21;
	$just_cache_vs = $globed22;
}
/////////////////////////////////////////////////
//Logging Control
//###########
///Logging errors
//###########
/////////////////////////Logging Minor Errors:
function log_minor($log_size_split, $log_minor_active, $complaint) {
	if ($log_minor_active == true) {
		$log_count = 0;
		if(file_exists("logs/minor_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/minor_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
		while (filesize("logs/minor_probs_".$log_count.".txt") > $log_size_split) {
			$log_count++;
			if(file_exists("logs/minor_probs_".$log_count.".txt") == false) {
				$xio = fopen("logs/minor_probs_".$log_count.".txt", "x");
				flock($xio, LOCK_EX);
				flock($xio, LOCK_UN);
				fclose($xio);
			}
		}
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".gmdate("m/d/Y g:i:s A")."\r\n";
			$xio = fopen("logs/minor_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
/////////////////////////Logging Major Errors:
function log_major($log_size_split, $log_major_active, $complaint) {
	if ($log_major_active == true) {
		$log_count = 0;
		if(file_exists("logs/major_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/major_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
		while (filesize("logs/major_probs_".$log_count.".txt") > $log_size_split) {
			$log_count++;
			if(file_exists("logs/major_probs_".$log_count.".txt") == false) {
				$xio = fopen("logs/major_probs_".$log_count.".txt", "x");
				flock($xio, LOCK_EX);
				flock($xio, LOCK_UN);
				fclose($xio);
			}
		}
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".gmdate("m/d/Y g:i:s A")."\r\n";
			$xio = fopen("logs/major_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
/////////////////////////Logging PHP Errors:
function log_php_err($log_size_split, $log_php_active, $complaint) {
	if ($log_php_active == true) {
		$log_count = 0;
		if(file_exists("logs/php_probs_".$log_count.".txt") == false) {
			$xio = fopen("logs/php_probs_".$log_count.".txt", "x");
			flock($xio, LOCK_EX);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
		while (filesize("logs/php_probs_".$log_count.".txt") > $log_size_split) {
			$log_count++;
			if(file_exists("logs/php_probs_".$log_count.".txt") == false) {
				$xio = fopen("logs/php_probs_".$log_count.".txt", "x");
				flock($xio, LOCK_EX);
				flock($xio, LOCK_UN);
				fclose($xio);
			}
		}
		if (!empty($complaint) == true) {
			$complaint .= " / Timestamp: ".gmdate("m/d/Y g:i:s A")."\r\n";
			$xio = fopen("logs/php_probs_".$log_count.".txt", "a+");
			flock($xio, LOCK_EX);
			fwrite($xio, $complaint);
			flock($xio, LOCK_UN);
			fclose($xio);
		}
	}
}
/////////////////////////////////////////////////
//Statistics Functions:
////Writing The Stats
//Writing the update time stamp:
function stats_write_update() {
	if(file_exists("info/statistics/updates_hour.dat") == false) {
		$stats1 = fopen("info/statistics/updates_hour.dat", "x");
		flock($stats1, LOCK_EX);
		flock($stats1, LOCK_UN);
		fclose($stats1);
	}
	$stats_aa = time();
	$stats_1 = fopen("info/statistics/updates_hour.dat", "a");
	flock($stats_1, LOCK_EX);
	fwrite($stats_1, $stats_aa."\r\n");
	flock($stats_1, LOCK_UN);
	fclose($stats_1);
}
//Writing the number of requests total and per-hour:
function stats_write_request() {
	if(file_exists("info/statistics/requests_total.dat") == false) {
		$stats2 = fopen("info/statistics/requests_total.dat", "x");
		flock($stats2, LOCK_EX);
		flock($stats2, LOCK_UN);
		fclose($stats2);
	}
	$stats_2 = fopen("info/statistics/requests_total.dat", "r+");
	flock($stats_2, LOCK_EX);
	$stats2_counter_first = file("info/statistics/requests_total.dat");
	ftruncate($stats_2, 0);
	$stats2_counter_result = $stats2_counter_first[0] + 1;
	fwrite($stats_2, $stats2_counter_result);
	flock($stats_2, LOCK_UN);
	fclose($stats_2);
	if(file_exists("info/statistics/requests_hour.dat") == false) {
		$stats3 = fopen("info/statistics/requests_hour.dat", "x");
		flock($stats3, LOCK_EX);
		flock($stats3, LOCK_UN);
		fclose($stats3);
	}
	$stats_ab = time();
	$stats_3 = fopen("info/statistics/requests_hour.dat", "a");
	flock($stats_3, LOCK_EX);
	fwrite($stats_3, $stats_ab."\r\n");
	flock($stats_3, LOCK_UN);
	fclose($stats_3);
}
function stats_write_extended() {
	if(file_exists("info/statistics/extended_total.dat") == false) {
		$stats2 = fopen("info/statistics/extended_total.dat", "x");
		flock($stats2, LOCK_EX);
		flock($stats2, LOCK_UN);
		fclose($stats2);
	}
	$stats_2 = fopen("info/statistics/extended_total.dat", "r+");
	flock($stats_2, LOCK_EX);
	$stats2_counter_first = file("info/statistics/extended_total.dat");
	ftruncate($stats_2, 0);
	$stats2_counter_result = $stats2_counter_first[0] + 1;
	fwrite($stats_2, $stats2_counter_result);
	flock($stats_2, LOCK_UN);
	fclose($stats_2);
}
//Writing the number of specs. requested each:
function write_spec($speccer) {
	if ($speccer == "1") {
		if(file_exists("info/statistics/spec1.dat") == false) {
			$fgffdgk = fopen("info/statistics/spec1.dat", "x");
			flock($fgffdgk, LOCK_EX);
			flock($fgffdgk, LOCK_UN);
			fclose($fgffdgk);
		}
		$stats_speccer1 = fopen("info/statistics/spec1.dat", "r+");
		flock($stats_speccer1, LOCK_EX);
		$speccer1_read = file("info/statistics/spec1.dat");
		ftruncate($stats_speccer1, 0);
		$speccer1_final = $speccer1_read[0] + 1;
		fwrite($stats_speccer1, $speccer1_final);
		flock($stats_speccer1, LOCK_UN);
		fclose($stats_speccer1);
	}
	if ($speccer == "2") {
		if(file_exists("info/statistics/spec2.dat") == false) {
			$confirmok = fopen("info/statistics/spec2.dat", "x");
			flock($confirmok, LOCK_EX);
			flock($confirmok, LOCK_UN);
			fclose($confirmok);
		}
		$stats_speccer2 = fopen("info/statistics/spec2.dat", "r+");
		flock($stats_speccer2, LOCK_EX);
		$speccer2_read = file("info/statistics/spec2.dat");
		ftruncate($stats_speccer2, 0);
		$speccer2_final = $speccer2_read[0] + 1;
		fwrite($stats_speccer2, $speccer2_final);
		flock($stats_speccer2, LOCK_UN);
		fclose($stats_speccer2);
	}
}
//Saving network name
function save_net_hits($network) {
	if ($network == false) {
		$network = 'gnutella';
	}
	$network = trim($network);
	if (file_exists('info/statistics/network_req_'.$network.'.dat') == false) {
		$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'x');
		flock($stats_net, LOCK_EX);
		flock($stats_net, LOCK_UN);
		fclose($stats_net);
	}
	$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'r+');
	flock($stats_net, LOCK_EX);
	$network_counts = file('info/statistics/network_req_'.$network.'.dat');
	$network_counted = $network_counts[0] + 1;
	ftruncate($stats_net, 0);
	fwrite($stats_net, $network_counted);
	flock($stats_net, LOCK_UN);
	fclose($stats_net);
}
//Saving client name and version:
function save_client($client, $version) {
	if ($version == false || $version == null) {
		$version = "none";
	}
	if (file_exists("info/statistics/client_req.dat") == false) {
		$stats_cli = fopen("info/statistics/client_req.dat", "x");
		flock($stats_cli, LOCK_EX);
		flock($stats_cli, LOCK_UN);
		fclose($stats_cli);
	}
	$cli_sv = fopen("info/statistics/client_req.dat", "a");
	flock($cli_sv, LOCK_EX);
	fwrite($cli_sv, $client."|".$version."\r\n");
	flock($cli_sv, LOCK_UN);
	fclose($cli_sv);
}
//Writing the number of warnings:
function save_warning() {
	if(file_exists("info/statistics/warnings.dat") == false) {
		$stats_w = fopen("info/statistics/warnings.dat", "x");
		flock($stats_w, LOCK_EX);
		flock($stats_w, LOCK_UN);
		fclose($stats_w);
	}
	$w_sv = fopen("info/statistics/warnings.dat", "r+");
	flock($w_sv, LOCK_EX);
	$za = file("info/statistics/warnings.dat");
	ftruncate($w_sv, 0);
	$val_w = $za[0] + 1;
	fwrite($w_sv, $val_w."\r\n");
	flock($w_sv, LOCK_UN);
	fclose($w_sv);
}
//Writing the number of poisionings:
function write_poison() {
	if(file_exists("info/statistics/poison.dat") == false) {
		$stats_w = fopen("info/statistics/poison.dat", "x");
		flock($stats_w, LOCK_EX);
		flock($stats_w, LOCK_UN);
		fclose($stats_w);
	}
	$w_sv = fopen("info/statistics/poison.dat", "r+");
	flock($w_sv, LOCK_EX);
	$za = file("info/statistics/poison.dat");
	ftruncate($w_sv, 0);
	$val_w = $za[0] + 1;
	fwrite($w_sv, $val_w."\r\n");
	flock($w_sv, LOCK_UN);
	fclose($w_sv);
}
//Reading network name
function read_net_hits($network) {
	if ($network == false) {
		$network = 'gnutella';
	}
	$network = trim($network);
	if (file_exists('info/statistics/network_req_'.$network.'.dat') == false) {
		$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'x');
		flock($stats_net, LOCK_EX);
		flock($stats_net, LOCK_UN);
		fclose($stats_net);
	}
	$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'r+');
	flock($stats_net, LOCK_EX);
	$network_counts = file('info/statistics/network_req_'.$network.'.dat');
	flock($stats_net, LOCK_UN);
	fclose($stats_net);
	return $network_counts[0];
}
////Reading The Stats
//Read-out the number of requests an hour:
function stats_hour() {
	if(file_exists("info/statistics/requests_hour.dat") == false) {
		$stats_qq = fopen("info/statistics/requests_hour.dat", "x");
		flock($stats_qq, LOCK_EX);
		flock($stats_qq, LOCK_UN);
		fclose($stats_qq);
	}
	///////////////Managing the requests tracking:
	$stats_real_time = time();
	$req_hold_gr = fopen("info/statistics/requests_hour.dat", "r+");
	flock($req_hold_gr, LOCK_EX);
	$stats_reading_hour1 = file("info/statistics/requests_hour.dat");
	flock($req_hold_gr, LOCK_UN);
	fclose($req_hold_gr);
	$subtract_hours1 = 0;
	foreach ($stats_reading_hour1 as $time_stats) {
		$full_time_alloc = $stats_real_time - $time_stats;
		if ($full_time_alloc > 3600) {
			$subtract_hours1++;
		}
	}
	if ($subtract_hours1 == true) {
		$req_hold_ee = fopen("info/statistics/requests_hour.dat", "r+");
		flock($req_hold_ee, LOCK_EX);
		$subtr_req_hours = count($stats_reading_hour1);
		if ($subtract_hours1 > 0) {
			ftruncate($req_hold_ee, 0);
			for ($xasa = $subtract_hours1; $xasa <= $subtr_req_hours; $xasa++) {
				fwrite($req_hold_ee, $stats_reading_hour1[$xasa]);
			}
		}
		flock($req_hold_ee, LOCK_UN);
		fclose($req_hold_ee);
	}
	///////////////Reading:
	$w_satapa_q = fopen("info/statistics/requests_hour.dat", "r+");
	flock($w_satapa_q, LOCK_EX);
	$stats_real_time = time();
	$stats_reading_hour = file("info/statistics/requests_hour.dat");
	flock($w_satapa_q, LOCK_UN);
	fclose($w_satapa_q);
	foreach ($stats_reading_hour as $time_stats) {
		$full_time_alloc = $stats_real_time - $time_stats;
		if ($full_time_alloc <= 3600) {
			$stats_return_hour++;
		}
	}
	return $stats_return_hour;
}
//Read-out the number of updates an hour:
function stats_update() {
	if(file_exists("info/statistics/updates_hour.dat") == false) {
		$stats_pp = fopen("info/statistics/updates_hour.dat", "x");
		flock($stats_pp, LOCK_EX);
		flock($stats_pp, LOCK_UN);
		fclose($stats_pp);
	}
	///////////////Managing the Updates an hour tracking:
	$stats_real_time1 = time();
	$req_hold_ga = fopen("info/statistics/updates_hour.dat", "r+");
	flock($req_hold_ga, LOCK_EX);
	$stats_reading_hour3 = file("info/statistics/updates_hour.dat");
	flock($req_hold_ga, LOCK_UN);
	fclose($req_hold_ga);
	$subtract_hours1 = 0;
	foreach ($stats_reading_hour3 as $time_stats1) {
		$full_time_alloc = $stats_real_time1 - $time_stats1;
		if ($full_time_alloc > 3600) {
			$subtract_hours2++;
		}
	}
	if ($subtract_hours2 == true) {
		$req_hold_ee2 = fopen("info/statistics/updates_hour.dat", "r+");
		flock($req_hold_ee2, LOCK_EX);
		$subtr_req_hours2 = count($stats_reading_hour3);
		if ($subtract_hours2 > 0) {
			ftruncate($req_hold_ee2, 0);
			for ($xasa2 = $subtract_hours2; $xasa2 <= $subtr_req_hours2; $xasa2++) {
				fwrite($req_hold_ee2, $stats_reading_hour3[$xasa2]);
			}
		}
		flock($req_hold_ee2, LOCK_UN);
		fclose($req_hold_ee2);
	}
	///////////////Reading:
	$w_satapa_q = fopen("info/statistics/updates_hour.dat", "r+");
	flock($w_satapa_q, LOCK_EX);
	$stats_real_time = time();
	$stats_reading_update = file("info/statistics/updates_hour.dat");
	flock($w_satapa_q, LOCK_UN);
	fclose($w_satapa_q);
	foreach ($stats_reading_update as $time_stats2) {
		$full_time_alloc2 = $stats_real_time - $time_stats2;
		if ($full_time_alloc2 <= 3600) {
			$stats_return_update++;
		}
	}
	return $stats_return_update;
}
//Read-out the clients detected:
function read_clients($throttle) {
	if(file_exists("info/statistics/client_req.dat") == false) {
		$stahkhjja = fopen("info/statistics/client_req.dat", "x");
		flock($stahkhjja, LOCK_EX);
		flock($stahkhjja, LOCK_UN);
		fclose($stahkhjja);
	}
	///////////////Managing the Client Info Tracking:
	$req_hold_gf = fopen("info/statistics/client_req.dat", "r+");
	flock($req_hold_gf, LOCK_EX);
	$stats_reading_cli = file("info/statistics/client_req.dat");
	$cli_counterosoa = count($stats_reading_cli);
	if ($cli_counterosoa > $throttle && $cli_counterosoa == true) {
		$throttle_keeper = $cli_counterosoa - $throttle;
		ftruncate($req_hold_gf, 0);
		for ($xasa3 = $throttle_keeper; $xasa3 < $cli_counterosoa; $xasa3++) {
			fwrite($req_hold_gf, $stats_reading_cli[$xasa3]);
		}
	}
	flock($req_hold_gf, LOCK_UN);
	fclose($req_hold_gf);
	///////////////Reading:
	$w_satapa_q = fopen("info/statistics/client_req.dat", "r+");
	flock($w_satapa_q, LOCK_EX);
	$all_clients = file("info/statistics/client_req.dat");
	flock($w_satapa_q, LOCK_UN);
	fclose($w_satapa_q);
	$cli_counter = count($all_clients);
	while($cli_counter >= 0) {
		list($cl_[$cli_counter], $ver[$cli_counter]) = explode("|", $all_clients[$cli_counter]);
		$cli_counter--;
	}
	//Initializing Some Variables:
	$lime = 0;
	$bear = 0;
	$raza = 0;
	$razb = 0;
	$rzcb = 0;
	$dnli = 0;
	$snow = 0;
	$mrph = 0;
	$coco = 0;
	$phex = 0;
	$mesh = 0;
	$gold = 0;
	$mldk = 0;
	$mute = 0;
	$mtll = 0;
	$gift = 0;
	$qtel = 0;
	$gnuc = 0;
	$gnut = 0;
	$gdna = 0;
	$agio = 0;
	$iswi = 0;
	$acql = 0;
	$acqx = 0;
	$gtkg = 0;
	$tfls = 0;
	$kiwi = 0;
	$swap = 0;
	$mnap = 0;
	$jtel = 0;
	$gnzl = 0;
	$nova = 0;
	$test = 0;
	$pgdb = 0;
	$bcon = 0;
	$url_submit = 0;
	$unknown = 0;
	$wurm = 0;
	$total = 0;
	$pocketg2 = 0;
	$clientlist = null;
	if (empty($all_clients) != true) {
	//Skimming For Client Name:
		foreach ($cl_ as $clier) {
			$clier = substr($clier , 0, 4);
			switch($clier) {
				case "LIME": {
					$lime++;
					$total++;
					break;
				}
				case "BEAR": {
					$bear++;
					$total++;
					break;
				}
				case "RAZA": {
					$raza++;
					$total++;
					break;
				}
				case "RAZB": {
					$razb++;
					$total++;
					break;
				}
				case "RZCB": {
					$rzcb++;
					$total++;
					break;
				}
				case "DNLI": {
					$dnli++;
					$total++;
					break;
				}
				case "SNOW": {
					$snow++;
					$total++;
					break;
				}
				case "MMMM": {
					$mrph++;
					$total++;
					break;
				}
				case "MRPH": {
					$mrph++;
					$total++;
					break;
				}
				case "COCO": {
					$coco++;
					$total++;
					break;
				}
				case "PHEX": {
					$phex++;
					$total++;
					break;
				}
				case "MESH": {
					$mesh++;
					$total++;
					break;
				}
				case "GOLD": {
					$gold++;
					$total++;
					break;
				}
				case "MLDK": {
					$mldk++;
					$total++;
					break;
				}
				case "MUTE": {
					$mute++;
					$total++;
					break;
				}
				case "MTLL": {
					$mtll++;
					$total++;
					break;
				}
				case "GIFT": {
					$gift++;
					$total++;
					break;
				}
				case "QTEL": {
					$qtel++;
					$total++;
					break;
				}
				case "GNUC": {
					$gnuc++;
					$total++;
					break;
				}
				case "GNUT": {
					$gnut++;
					$total++;
					break;
				}
				case "GDNA": {
					$gdna++;
					$total++;
					break;
				}
				case "AGIO": {
					$agio++;
					$total++;
					break;
				}
				case "iswi": {
					$iswi++;
					$total++;
					break;
				}
				case "ACQL": {
					$acql++;
					$total++;
					break;
				}
				case "ACQX": {
					$acql++;
					$total++;
					break;
				}
				case "GTKG": {
					$gtkg++;
					$total++;
					break;
				}
				case "TFLS": {
					$tfls++;
					$total++;
					break;
				}
				/*case "AMUS": {
					$amus++;
					$total++;
					break;
				}
				case "FNET": {
					$fnet++;
					$total++;
					break;
				}*/
				case "KIWI": {
					$kiwi++;
					$total++;
					break;
				}
				case "SWAP": {
					$swap++;
					$total++;
					break;
				}
				case "MNAP": {
					$mnap++;
					$total++;
					break;
				}
				case "JTEL": {
					$jtel++;
					$total++;
					break;
				}
				case "GNZL": {
					$gnzl++;
					$total++;
					break;
				}
				case "NOVA": {
					$nova++;
					$total++;
					break;
				}
				case "PNTH": {
					$pnth++;
					$total++;
					break;
				}
				case "RAZL": {
					$razl++;
					$total++;
					break;
				}
				case "FLOX": {
					$flox++;
					$total++;
					break;
				}
				/*case "AP2P": {
					$ap2p++;
					$total++;
					break;
				}*/
				case "PGII": {
					$pocketg2++;
					$total++;
					break;
				}
				case "GCII": {	//PHPGnuCacheII GWC
					$test++;
					$total++;
					break;
				}
				case "CHTC": {	//CheaterCache GWC
					$test++;
					$total++;
					break;
				}
				case "TEST": {	//Other GWCs
					$test++;
					$total++;
					break;
				}
				case "SKLL": {	//Skulls GWC
					$test++;
					$total++;
					break;
				}
				case "BAZK": {	//Bazooka GWC
					$test++;
					$total++;
					break;
				}
				case "CANN": {	//Skulls clone...
					$test++;
					$total++;
					break;
				}
				case "JGWC": {	//Jumswebcache
					$test++;
					$total++;
					break;
				}
				case "PGDB": {	//Just in case the format is changed for the scanner :D
					$pgdb++;
					$total++;
					break;
				}
				case "WURM": {	//Kevogod's GWC Scanner
					$wurm++;
					$total++;
					break;
				}
				case "BCON": {	//Beacon Cache GWC Self-Input
					$url_submit++;
					$total++;
					break;
				}
				/*case "AENE": {	//Aenea G2 Hub Scanner
					$aene++;
					$total++;
					break;
				}*/
				case " ": {
					break;
				}
				case "\r\n": {
					break;
				}
				case "": {
					break;
				}
				case null: {
					break;
				}
				default: {
					$client_store[] = $clier;
					$unknown++;
					$total++;
				}
			}
		}
	}
	//Skimming For GWC Scanner and Beacon Cache within the TEST name:
	if (empty($all_clients) != true) {
		foreach ($ver as $veriois) {
			$veriois = substr($veriois , 0, 4);
			if ($veriois == "PGDB") {
				$pgdb++;
			}
			if ($veriois == "BCON") {
				$bcon++;
			}
		}
	}
	$test = $test - $pgdb;			//Because the scanner is seen as a GWCache too.
	$test = $test - $bcon;			//Because Beacon Cache pings differently than its self-input.
	$mute = $mtll + $mute;			//Mutella Vendor Code Combine...
	//Client Unique Requests Output Combine:
	if ($total > 0) {
		$clientlist .= "<tr><td bgcolor=\"#AFAFCC\"><b>Total:</b></td><td bgcolor=\"#ECECEC\"> ".$total."</td></tr>\r\n";
	}
	else {
		$clientlist .= "<tr><td align=\"center\" colspan=\"2\" bgcolor=\"#AFAFCC\"><b>None</b></td></tr>\r\n";
	}
	if ($lime > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.limewire.com/\">Limewire</a>:</td><td bgcolor=\"#ECECEC\"> ".$lime."</td></tr>\r\n";
	}
	if ($bear > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://en.wikipedia.org/wiki/BearShare\">Bearshare</a>:</td><td bgcolor=\"#ECECEC\"> ".$bear."</td></tr>\r\n";
	}
	if ($raza > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareaza.sourceforge.net/\">Shareaza</a>:</td><td bgcolor=\"#ECECEC\"> ".$raza."</td></tr>\r\n";
	}
	if ($razb > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareaza.sourceforge.net/\">Shareaza Beta</a>:</td><td bgcolor=\"#ECECEC\"> ".$razb."</td></tr>\r\n";
	}
	if ($rzcb > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareazaplus.sourceforge.net/\">ShareazaPlus</a>:</td><td bgcolor=\"#ECECEC\"> ".$rzcb."</td></tr>\r\n";
	}
	if ($razl > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">ShareazaLite:</td><td bgcolor=\"#ECECEC\"> ".$razl."</td></tr>\r\n";
	}
	if ($flox > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/flox/\">Flox</a>:</td><td bgcolor=\"#ECECEC\"> ".$flox."</td></tr>\r\n";
	}
	if ($dnli > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://dianlei.com/\">Dianlei</a>:</td><td bgcolor=\"#ECECEC\"> ".$dnli."</td></tr>\r\n";
	}
	if ($snow > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.frostwire.com/\">FrostWire</a>:</td><td bgcolor=\"#ECECEC\"> ".$snow."</td></tr>\r\n";
	}
	if ($mrph > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.morpheus.com/\">Morpheus</a>:</td><td bgcolor=\"#ECECEC\"> ".$mrph."</td></tr>\r\n";
	}
	if ($coco > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.alpha-programming.co.uk/software/cocognut/\">CocoGnut</a>:</td><td bgcolor=\"#ECECEC\"> ".$coco."</td></tr>\r\n";
	}
	if ($gold > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.aresgold.com/\">Ares Gold</a>:</td><td bgcolor=\"#ECECEC\"> ".$gold."</td></tr>\r\n";
	}
	if ($phex > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.phex.org/mambo/\">Phex</a>:</td><td bgcolor=\"#ECECEC\"> ".$phex."</td></tr>\r\n";
	}
	if ($mesh > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://en.wikipedia.org/wiki/IMesh\">iMesh</a>:</td><td bgcolor=\"#ECECEC\"> ".$mesh."</td></tr>\r\n";
	}
	if ($mldk > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mldonkey.sourceforge.net/Main_Page\">MLDonkey</a>:</td><td bgcolor=\"#ECECEC\"> ".$mldk."</td></tr>\r\n";
	}
	if ($gift > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/gift/\">giFT</a>:</td><td bgcolor=\"#ECECEC\"> ".$gift."</td></tr>\r\n";
	}
	if ($kiwi > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.kiwialpha.com/\">Kiwi Alpha</a>:</td><td bgcolor=\"#ECECEC\"> ".$kiwi."</td></tr>\r\n";
	}
	if ($swap > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.revolutionarystuff.com/swapper/\">Swapper</a>:</td><td bgcolor=\"#ECECEC\"> ".$swap."</td></tr>\r\n";
	}
	if ($mnap > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mynapster.sourceforge.net/\">MyNapster</a>:</td><td bgcolor=\"#ECECEC\"> ".$mnap."</td></tr>\r\n";
	}
	if ($mute > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mutella.sourceforge.net/\">Mutella</a>:</td><td bgcolor=\"#ECECEC\"> ".$mute."</td></tr>\r\n";
	}
	if ($qtel > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://qtella.sourceforge.net/\">Qtella</a>:</td><td bgcolor=\"#ECECEC\"> ".$qtel."</td></tr>\r\n";
	}
	if ($gnuc > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.gnucleus.com/Gnucleus/\">Gnucleus</a>:</td><td bgcolor=\"#ECECEC\"> ".$gnuc."</td></tr>\r\n";
	}
	if ($gnut > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.mrob.com/gnut/\">Gnut</a>:</td><td bgcolor=\"#ECECEC\"> ".$gnut."</td></tr>\r\n";
	}
	if ($gdna > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.gnucleus.com/GnucDNA/\">GnucDNA</a>:</td><td bgcolor=\"#ECECEC\"> ".$gdna."</td></tr>\r\n";
	}
	if ($jtel > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://jtella.sourceforge.net/\">JTella</a>:</td><td bgcolor=\"#ECECEC\"> ".$jtel."</td></tr>\r\n";
	}
	if ($agio > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/agio\">Adagio</a>:</td><td bgcolor=\"#ECECEC\"> ".$agio."</td></tr>\r\n";
	}
	if ($iswi > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.hillmanminx.net/iswipe/\">iSwipe</a>:</td><td bgcolor=\"#ECECEC\"> ".$iswi."</td></tr>\r\n";
	}
	if ($tfls > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://trustyfiles.com/\">TrustyFiles</a>:</td><td bgcolor=\"#ECECEC\"> ".$tfls."</td></tr>\r\n";
	}
	if ($gtkg > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://gtk-gnutella.sourceforge.net/en/?page=news\">GTK Gnutella</a>:</td><td bgcolor=\"#ECECEC\"> ".$gtkg."</td></tr>\r\n";
	}
	if ($acql > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://acqlite.sourceforge.net/\">Acqlite</a>:</td><td bgcolor=\"#ECECEC\"> ".$acql."</td></tr>\r\n";
	}
	if ($acqx > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.acquisitionp2p.com/\">Acquisition</a>:</td><td bgcolor=\"#ECECEC\"> ".$acqx."</td></tr>\r\n";
	}
	if ($nova > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://novap2p.sourceforge.net/\">Nova P2P</a>:</td><td bgcolor=\"#ECECEC\"> ".$nova."</td></tr>\r\n";
	}
	if ($pnth > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://pantheraproject.sourceforge.net/\">Panthera Project</a>:</td><td bgcolor=\"#ECECEC\"> ".$pnth."</td></tr>\r\n";
	}
	if ($gnzl > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Gnoozle:</td><td bgcolor=\"#ECECEC\"> ".$gnzl."</td></tr>\r\n";
	}
	if ($pocketg2 > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Pocket G2:</td><td bgcolor=\"#ECECEC\"> ".$pocketg2."</td></tr>\r\n";
	}
	if ($test > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">GWCache:</td><td bgcolor=\"#ECECEC\"> ".$test."</td></tr>\r\n";
	}
	if ($pgdb > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://gcachescan.jonatkins.com/\">PGDB Scanner</a>:</td><td bgcolor=\"#ECECEC\"> ".$pgdb."</td></tr>\r\n";
	}
	if ($wurm > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://kevogod.trillinux.org/\">WURM Scanner</a>:</td><td bgcolor=\"#ECECEC\"> ".$wurm."</td></tr>\r\n";
	}
	if ($bcon > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/beaconcache/\">Beacon Cache</a>:</td><td bgcolor=\"#ECECEC\"> ".$bcon."</td></tr>\r\n";
	}
	if ($url_submit > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">URL Submit:</td><td bgcolor=\"#ECECEC\"> ".$url_submit."</td></tr>\r\n";
	}
	if ($unknown > 0) {
		//$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Other:</td><td bgcolor=\"#ECECEC\"> ".$unknown."</td></tr>\r\n";
		if (isset($client_store) == true) {
			foreach ($client_store as $other_client_seen) {
				if (isset($building_arr_others[$other_client_seen]) == false) {
					$building_arr_others[$other_client_seen] = 0;
				}
				$building_arr_others[$other_client_seen]++;
			}
			foreach ($building_arr_others as $separated_other_names=>$separated_other_values) {
				$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">".$separated_other_names.":</td><td bgcolor=\"#ECECEC\"> ".$separated_other_values."</td></tr>\r\n";
			}
		}
	}
	return $clientlist;
}
/////////////////////////////////////////////////
//Decides whether Spec. 1 OR Spec. 2 to communicate with:
//##################
///GWebCache Spec. Decision Point:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//#################################Variable Grab:
////////Universal Variables:
if ($ovr_active == true) {
$local_override = local_override();		//Block Override Variable
}
$client = var_clientkind();				//Client Name Variable
$version = var_versionkind();			//Client Version Variable
$ping = var_ping_first();				//Ping String Request
$ip_inprocessing_old = var_ip1();		//Old Update IP
$ip_inprocessing = var_ip();			//Update IP
$cache_url_inprocessing_old = var_url1();//Old Update Cache
$cache_url_inprocessing = var_url();	//Update Cache
////////Spec. 1 Variables:
$urlfile = var_urlfile();				//Urlfile Variable
$hostfile = var_hostfile();				//Hostfile Variable
$bfile = var_bfile();					//BFile Variable To Ask For Hosts And URLs
$gwcs = var_gwcs();						//Exactly Like urlfile, but combined with hostfile (For the support of spec. 3 draft)
$statfile = var_statfile();				//Statfile Variable To Ask For Stats
////////Spec. 2 Variables:
$which_gnutella = var_net();			//Spec. 2 Network Variable
$do_ping = var_updates();				//Update Variable
$give_info = var_info();				//Cache Info Variable
$do_request = var_get();				//Get Variable
$multi = var_multi();					//Multi Variable (Skulls GWC Ping)
$cachevar = var_cachevar();				//Cache Variable (Skulls GWC Ping)
$leaves = var_leaves();					//Number Of Leaves In A Hub (For Shareaza on G2)
$add_support = var_support();			//Support Variable
$cluster = var_cluster();				//Cluster Variable To Add Info For Each Host
//#################################Variable Instance Handling:
////////Making Sure All Letters Are Lower-Case:
$which_gnutella = strtolower($which_gnutella);
////////Making Sure Non-Shareaza Clients Aren't RAZA:
if ($client == "RAZA" && stristr($user_agent_super_glob, "Shareaza") == false) {
	if (stristr($user_agent_super_glob, "dianlei") == true) {
		$client = "DNLI";
	}
}
////////Set Hostfile And Urlfile True If bfile Is True:
if ($bfile == true) {					
	$hostfile = "1";
	$urlfile = "1";
}
////////Exactly Like urlfile, but combined with hostfile (For the support of spec. 3 draft):
if ($gwcs == true) {					
	$urlfile = "1";
}
////////KAD Alternate Name Workaround:
if ($which_gnutella == "kademlia") {
	$which_gnutella = "kad";
}
////////Very Old IP Updating From Spec. 1:
if ($ip_inprocessing_old == true) {
	$ip_inprocessing = $ip_inprocessing_old;
}
////////Very Old URL Updating From Spec. 1:
if ($cache_url_inprocessing_old == true) {
	$cache_url_inprocessing = $cache_url_inprocessing_old;
}
////////GWCs Shouldn't Be Updating An IP.
if ($client == "TEST") {
	if ($ip_inprocessing == true) {
		$ip_inprocessing = false;
	}
}
//#################################Spec. 2 Check:
if ($which_gnutella == true) {
	$cache_spec = "2";
}
if ($do_request == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($do_ping == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($cluster == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($multi == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($cachevar == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($give_info == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($add_support == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
//#################################Spec. 1 Check:
if ($which_gnutella == false) {
	$cache_spec = "1";
}
if ($ip_inprocessing_old == true || $cache_url_inprocessing_old == true) {
	$cache_spec = "1";
}
////////If None Yet:
if ($cache_spec != "1" && $cache_spec != "2") {
	$cache_spec = "1";
}
//#################################Post Specification Check Variable Handling:
////////For The Spec. 2 Updating Without The Update Variable:
if ($do_ping == false && $do_request == false && $cache_spec == "2") {
	if ($cache_url_inprocessing == true || $ip_inprocessing == true) {
		$do_ping = true;
		$ok_safer = true;
	}
}
////////Web Front If No Variables Detected
if ($client == false && $ping == false && $version == false && $hostfile == false && $urlfile == false && $gwcs == false && $bfile == false && $which_gnutella == false) {
	if ($do_ping == false && $do_request == false && $cluster == false && $multi == false && $statfile == false && $give_info == false && $add_support == false) {
		$cache_spec = "none";
	}
}
////////Variable Validation:
//#####################
//##Extension Of Variable Validation:
//#####################
////////Blocking Browser Updates(IE, Firefox, etc.):
function browser_check($user_gnut_agent) {
	$name_browsed = false;
	$user_find = stristr($user_gnut_agent, "mozilla");
	$user_find2 = stristr($user_gnut_agent, "gecko");
	$user_find3 = stristr($user_gnut_agent, "MSIE");
	$user_find4 = stristr($user_gnut_agent, "windows");
	$user_find5 = stristr($user_gnut_agent, "firefox");
	$user_find6 = stristr($user_gnut_agent, "opera");
	$user_find7 = stristr($user_gnut_agent, "blankuseragent");
	if ($user_find == true || $user_find2 == true || $user_find3 == true || $user_find4 == true || $user_find5 == true || $user_find6 == true || $user_find7 == true) {
		return true;	//Browser detected - no IP updates allowed
	}
	else {
		return false;	//No browser detected :)
	}
}
$browser_decider = browser_check($user_agent_super_glob);
if ($browser_decider == true && $local_override == false && $block_vend_active == true) {
	if ($ip_inprocessing == true) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info("", "", "", "", "", "bad", "warning", "browser", "", ""));
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info_old("", "", "", "bad", "warning", "browser"));
		}
	}
}
////////Client Variable Judgement:
if ($client == false && $cache_spec != "none") {
	save_warning();
	header("Content-Type: text/plain");	
	if ($cache_spec == "2") {
		log_major($log_size_split, $log_major_active, "Missing Client Name / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_super_glob);
		die(output_info("", "", "", "", "", "bad", "warning", "cli_missing", "", ""));
	}
	elseif ($cache_spec == "1") {
		log_major($log_size_split, $log_major_active, "Missing Client Name / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_super_glob);
		die(output_info_old("", "", "", "bad", "warning", "cli_missing"));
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
////////Validating URL Against Acceptable Protocols:
	elseif (strstr($cache_url_inprocessing, "://") == true) {
		$cache_acceptable_proto = explode("://", $cache_url_inprocessing);
		if ($cache_acceptable_proto[0] != "http") {
			header("Content-Type: text/plain");	
			if ($cache_spec == "2") {
				log_major($log_size_split, $log_major_active, "BAD URL (NON - HTTP) / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "invalid_url", "", ""));
			}
			elseif ($cache_spec == "1") {
				log_major($log_size_split, $log_major_active, "BAD URL (NON - HTTP) / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "invalid_url"));
			}
		}
	}
	else {
		$null_that_url = false;
	}
	if ($null_that_url == true) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info("", "", "", "", "", "update", "warning", "invalid_url", "", ""));
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info_old("", "", "", "update", "warning", "invalid_url"));
		}
	}
}
////////Validating IP:
if ($ip_inprocessing == true) {
	list($ip_tested_agh, ) = explode(":", $ip_inprocessing);
	$ip_dot_count_a = substr_count($ip_tested_agh, ".");
	if ($ip_dot_count_a < 3) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info("", "", "", "", "", "update", "warning", "invalid_ip", "", ""));
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info_old("", "", "", "update", "warning", "invalid_ip"));
		}
	}
	$ip_tested_agg = ip2long($ip_tested_agh);
	if ($ip_tested_agg == false || $ip_tested_agg == $ip_tested_agh) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info("", "", "", "", "", "update", "warning", "invalid_ip", "", ""));
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info_old("", "", "", "update", "warning", "invalid_ip"));
		}
	}
}
////////Banning Clients:
//##################
///Banning Clients:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//Initializing some variables
if (isset($local_override) == false) {
	$local_override = false;
}
/////Checking for local override:
if ($local_override == false) {
////////Blocking MUTE_net On Spec 1 (Can Be Used On Spec 2):
	if (stristr($user_agent_super_glob, "Mutella") == false && $client == "MUTE") { //If not Mutella, then possible block...
		if ($which_gnutella != "mute" && $which_gnutella != "mute_net") {	//If net parameter is not mute or mute_net, then block...
			save_warning();
			header("HTTP/1.1 404 Not Found\r\n");
			header("Content-Type: text/plain");	
			if ($cache_spec == "2") {
				log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "bad", "warning", "banned", "", ""));
			}
			elseif ($cache_spec == "1") {
				log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "bad", "warning", "mute"));
			}
		}
	}
/////////////////
	include "setup/config/ban_clients.php";
/////////////////
$banned_client_connected = false;	//Initializing Variable
////////Blocking Bad User-Agents:
	if($block_ua_header_active == true && isset($client_useragents_to_ban) == true) {
		foreach ($client_useragents_to_ban as $banned_themaa) {
			if (stristr($user_agent_super_glob, $banned_themaa) == true) {
				$banned_client_connected = true;
			}
		}
	}
////////Blocking Bad Vendor Codes:
	if ($block_vend_active == true && isset($clients_to_ban) == true) {
		$which_client_ban = $client;
		if ($version == true) {
			$which_client_ban .= $version;
		}
		foreach ($clients_to_ban as $banning_some_ass) {
			$banned_dete = stristr($which_client_ban, $banning_some_ass);
			if($banned_dete == true) {
				$banned_client_connected = true;
			}
		}
		if (strstr($which_client_ban, '<') == true) {
			$banned_client_connected = true;
		}
	}
///Give BANNED Signal If True
	if ($banned_client_connected == true) {
		save_warning();
		header("HTTP/1.1 404 Not Found\r\n");
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "BANNED CLIENT / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info("", "", "", "", "", "bad", "warning", "banned", "", ""));
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "BANNED CLIENT / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info_old("", "", "", "bad", "warning", "banned"));
		}
	}
}
////////Clustering Info For Spec. 2
if ($cache_spec == "2") {
	if ($cluster == true) {
		$cluster_size = strlen($cluster);
		if ($cluster_size < 256) {
			$cluster_out = $cluster;
		}
		else {
			$cluster_out = false;
		}
	}
	else {
		$cluster_out = false;
	}
}
////////Number Of Leaves Per Hub.
if ($leaves == true && ctype_digit($leaves) == true) {
	$leaves = "(".$leaves.")";
}
elseif ($leaves == false) {
	$leaves = "";
	//$leaves = "(?)";			//Not until G1 Supports Leaf #'s.
}
else {
	$leaves = "(ERR)";	//WTF?
}
////////Spec. Counter:
if ($cache_spec == "1") {
	write_spec("1");
}
elseif ($cache_spec == "2") {
	write_spec("2");
}
//#################################Initalizing Some Variables:
////////Creating Pong Variable (Replaced with a cache engine name unless fsockopen() is disabled):
$pong_found = "[Unknown]";
////////Date feed for the listings:
$date_sve_reada = gmdate("m/d/Y g:i:s A");
////////Combining Client Name and Version:
$client_engine = $client." ".$version;
$which_client_ban = $client_engine;
////////Validating the net variable as 'other network.'
$other_net_known_check = false;
if ($other_nets_callout == "other-nets") {
	foreach($other_networks as $other_net_known) {
		$other_net_known = strtolower($other_net_known);
		if ($other_net_known == $which_gnutella) {
			$other_net_known_check = true;
		}
	}
}
/////////////////////////////////////////////////
//IP Banning:
//##################
///Banning IPs:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//Initializing some variables
$ip_inprocessing_cutout = null;
$banned_ip_update = false;
$banned_ip_inc = false;
if (isset($local_override) == false) {
	$local_override = false;
}
//Filtering some bad IP updates out:
if ($local_override == false) {
	include "setup/config/ip_blocklist.php";
	if (empty($ip_inprocessing) == false) {
		$ip_inprocessing_cutout_pre = explode(":", $ip_inprocessing);
		$ip_inprocessing_cutout = $ip_inprocessing_cutout_pre[0];
	}
//Starting IP Filtration:
//Specific IPs:
	foreach ($ip_block_list as $block1)	{
		if ($ip_inprocessing_cutout == true) {
			if ($ip_inprocessing_cutout == $block1) {
				$banned_ip_update = true;
			}
		}
		if ($incoming_ip == $block1) {
			$banned_ip_inc = true;
		}
	}
//IP Ranges:
	foreach ($ip_block_list_vague as $block2) {
		$block_length = strlen($block2);
		if ($ip_inprocessing_cutout == true) {
			if (substr($ip_inprocessing_cutout, 0, $block_length) == $block2) {
				$banned_ip_update = true;
			}
		}
		if (substr($incoming_ip, 0, $block_length) == $block2) {
			$banned_ip_inc = true;
		}
	}
//////////////////////Banning Output:
////////Banned Update:
	if ($banned_ip_update == true) {
		header("HTTP/1.1 404 Not Found\r\n");
		header("Content-Type: text/plain");		
		if ($cache_spec == "2") {
			save_warning();
			log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info("", "", "", "", "", "bad", "warning", "banned", "", ""));
		}
		elseif ($cache_spec == "1") {
			save_warning();
			log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
			die(output_info_old("", "", "", "bad", "warning", "banned"));
		}
	}
////////Banned Incoming IP:
	elseif ($banned_ip_inc == true) {	
		if ($cache_spec == "2") {
			header("HTTP/1.1 404 Not Found\r\n");
			header("Content-Type: text/plain");	
			save_warning();
			log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info("", "", "", "", "", "bad", "warning", "banned", "", ""));
		}
		elseif ($cache_spec == "1") {
			header("HTTP/1.1 404 Not Found\r\n");
			header("Content-Type: text/plain");	
			save_warning();
			log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old("", "", "", "bad", "warning", "banned"));
		}
	}
}
/////////////////////////////////////////////////
//You Came Back Too Early:
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//####Flooding Check:
if ($cache_spec == "1" || $cache_spec == "2") {
	$ip_track_1 = too_early($incoming_ip, $retries_allowed);	//Tracking only clients that are here for the cache...
}
//####Skip Flooding Check (Web View):
elseif ($cache_spec == "none") {
//Web View...
}
else {
//Default To Web View...
log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - track.php: cache_spec is bad (not: 1, 2, or none)"."\r\n");
}
//####If Client IS Flooding:
if ($flood_active == true) {
	if ($ip_track_1 == $incoming_ip && $local_override == false && $cache_spec != "none") {
		header("HTTP/1.1 404 Not Found\r\n");
		header("Content-Type: text/plain");		
		if ($cache_spec == "2") {
			save_warning();
			log_major($log_size_split, $log_major_active, "Flooding Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info("", "", "", "", "", "bad", "warning", "early", "", ""));
		}
		elseif ($cache_spec == "1") {
			save_warning();
			log_major($log_size_split, $log_major_active, "Flooding Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old("", "", "", "bad", "warning", "early"));
		}
	}
}
/////////////////////////////////////////////////
//Header Group:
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
/////////////////////////////////////////////////
//"Housekeeping" For The Listings:
//#################
//##Updating Listings:
//Used to kill expired listings
//And to control list sizes.
//#################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//Checking IP Listings...
function control_ip($which_net, $g1_max_host_size, $g2_max_host_size, $kad_max_host_size, $oth_max_host_size, $expire_host) {
//Initializing some variables
$escape = 0;
$obtain_gnutella2 = null;
$universal_max_host_size = 86400;
$which_net = strtolower($which_net);	//Making sure it's lower case.
//Making sure files exist...
	if(file_exists($which_net."/hosts/store.dat") == false) {
		$altcreate2 = fopen($which_net."/hosts/store.dat", "x");
		flock($altcreate2, LOCK_EX);
		flock($altcreate2, LOCK_UN);
		fclose($altcreate2);
		$escape = 1;
	}
//###Housekeeping:
//Welcome to Days Inn.
//I make bed now!
//No come at 2... xD
	if ($escape != 1) {
		if ($which_net == "gnutella") {
			$universal_max_host_size = $g1_max_host_size;
		}
		elseif ($which_net == "gnutella2") {
			$universal_max_host_size = $g2_max_host_size;
		}
		elseif ($which_net == "kad") {
			$universal_max_host_size = $kad_max_host_size;
		}
		else {
			$universal_max_host_size = $oth_max_host_size;
		}
		if ($which_net == true) {
			$control_reader3 = fopen($which_net."/hosts/store.dat", "r+");
			flock($control_reader3, LOCK_EX);
			$obtain_gnutella = file($which_net."/hosts/store.dat");
			$gnutella_counter = count($obtain_gnutella);
			foreach ($obtain_gnutella as $hold_val) {
				$obtain_gnutella2 .= $hold_val;
			}
			if ($gnutella_counter >= 1) {
				$marker = 0;
				$marker2 = 0;
				foreach ($obtain_gnutella as $list_point) {
					$second_point[$marker] = $list_point;
					list($third_point[$marker], $age[$marker], $cluster_fluster[$marker], $engine[$marker], $date_sve[$marker], $leaflets[$marker]) = explode("|", $second_point[$marker]);
					for ($double_check22 = $gnutella_counter; $double_check22 >= 0; $double_check22--) {
						if ($third_point[$marker] == true && $obtain_gnutella2 == true) {
							$ip_check_stri1 = substr_count($obtain_gnutella2, $third_point[$marker]);
						}
						if ($ip_check_stri1 >= 2) {
							$age[$marker] = 1;
						}
					}
					$marker++;
				}
				if ($gnutella_counter > $universal_max_host_size) {
					$subtract_anti = $gnutella_counter - $universal_max_host_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader3, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($ager[$marker2] < $expire_host) {
						fwrite($control_reader3, $second_point[$marker2]);
					}
					$marker2++;
				}
				flock($control_reader3, LOCK_UN);
				fclose($control_reader3);
			}
		}
	}
}
//Checking URL Listings...
function control_url($which_net, $g1_max_url_size, $g2_max_url_size, $kad_max_url_size, $oth_max_url_size, $expire_url, $extended, $remote_retry_selfurl) {
//Initializing some variables
$escape = 0;
$obtain_gnutella2 = null;
$universal_max_url_size = 86400;
$which_net = strtolower($which_net);	//Making sure it's lower case.
//Making sure files exist...
	if(file_exists($which_net."/caches/good/store.dat") == false) {
		$altcreate2 = fopen($which_net."/caches/good/store.dat", "x");
		flock($altcreate2, LOCK_EX);
		flock($altcreate2, LOCK_UN);
		fclose($altcreate2);
		$escape = 1;
	}
//###Housekeeping:
//Welcome to Circus Circus.
//I make bed now!
//Ignore the bed lice.
//No come at 2:30... xD
	if ($escape != 1) {
		if ($which_net == "gnutella") {
			$universal_max_url_size = $g1_max_url_size;
		}
		elseif ($which_net == "gnutella2") {
			$universal_max_url_size = $g2_max_url_size;
		}
		elseif ($which_net == "kad") {
			$universal_max_url_size = $kad_max_url_size;
		}
		else {
			$universal_max_url_size = $oth_max_url_size;
		}
		if ($which_net == true) {
			$control_reader6 = fopen($which_net."/caches/good/store.dat", "r+");
			flock($control_reader6, LOCK_EX);
			$obtain_gnutella = file($which_net."/caches/good/store.dat");
			$gnutella_counter = count($obtain_gnutella);
			foreach ($obtain_gnutella as $hold_val) {
				$obtain_gnutella2 .= $hold_val;
			}
			if ($gnutella_counter >= 1) {
				$marker = 0;
				$marker2 = 0;
				foreach ($obtain_gnutella as $list_point) {
					$second_point[$marker] = $list_point;
					list($third_point[$marker], $age[$marker], $engine[$marker], $date_sve[$marker], $pong_http_cache_engine[$marker]) = explode("|", $second_point[$marker]);
					$engine2[$marker] = $engine[$marker];
					$engine[$marker] = substr($engine[$marker], 0, 4);
					for ($double_check22 = $gnutella_counter; $double_check22 >= 0; $double_check22--) {
						if ($third_point[$marker] == true && $obtain_gnutella2 == true) {
							$url_check_stri1 = substr_count($obtain_gnutella2, $third_point[$marker]);
						}
						if ($url_check_stri1 >= 2) {
							$age[$marker] = 1;
						}
					}
					$marker++;
				}
				if ($gnutella_counter > $universal_max_url_size) {
					$subtract_anti = $gnutella_counter - $universal_max_url_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader6, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($engine[$marker2] == "BCON") {
						$expire_url2 = $expire_url;
						$expire_url = $extended;
					}
					if ($ager[$marker2] < $expire_url) {
						fwrite($control_reader6, $second_point[$marker2]);
					}
					elseif ($age[$marker2] > 1 && $ager[$marker2] >= $expire_url) {
						if ($third_point[$marker2] == true) {
							$cache_outdtd_retry = fopen($which_net."/caches/good/retry.dat", "a");
							flock($cache_outdtd_retry, LOCK_EX);
							fwrite($cache_outdtd_retry, $third_point[$marker2]."\r\n");
							flock($cache_outdtd_retry, LOCK_UN);
							fclose($cache_outdtd_retry);
						}
					}
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader6, LOCK_UN);
				fclose($control_reader6);
			}
		}
	}
	if ($remote_retry_selfurl == true) {
		good_gwc_check($which_net);		//Attempting To Retry Expired URLs.
	}
}
//////////////Listings Rebuild Calls Control:
if ($which_gnutella == false) {
	$which_nettoo = "gnutella";
}
else {
	$which_nettoo = $which_gnutella;
}
$time_sttram = time();
if(file_exists("tracking/rebuild_host_".$which_nettoo.".dat") == false) {
	$altcreate2 = fopen("tracking/rebuild_host_".$which_nettoo.".dat", "x");
	flock($altcreate2, LOCK_EX);
	fwrite($altcreate2, $time_sttram);
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$prevent_rebuild_host = true;
}
else {
	$prevent_rebuild_host = false;
}
if(file_exists("tracking/rebuild_url_".$which_nettoo.".dat") == false) {
	$altcreate2 = fopen("tracking/rebuild_url_".$which_nettoo.".dat", "x");
	flock($altcreate2, LOCK_EX);
	fwrite($altcreate2, $time_sttram);
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$prevent_rebuild_url = true;
}
else {
	$prevent_rebuild_url = false;
}
if (($do_request == true || $hostfile == true || $cache_url_inprocessing == true) and ($prevent_rebuild_host == false)) {
	$altcreate2 = fopen("tracking/rebuild_host_".$which_nettoo.".dat", "r");
	flock($altcreate2, LOCK_EX);
	$grabbed_nettoo = file("tracking/rebuild_host_".$which_nettoo.".dat");
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$nettoo_timediff = $time_sttram - $grabbed_nettoo[0];
	if ($nettoo_timediff > $throttled_all_listings) {
		$altcreate3 = fopen("tracking/rebuild_host_".$which_nettoo.".dat", "w+");
		flock($altcreate3, LOCK_EX);
		fwrite($altcreate3, $time_sttram);
		flock($altcreate3, LOCK_UN);
		fclose($altcreate3);
//////////////Specification 1 Host Listings Rebuild:
		if ($cache_spec == "1" && $g1_callout == "gnutella") {
			control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		}
//////////////Specification 2 Host Listings Rebuild:
		elseif ($cache_spec == "2") {
			if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
				control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
				control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
				control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
				control_ip($which_gnutella, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
		}
	}
}
if (($do_request == true || $urlfile == true || $ip_inprocessing == true) and ($prevent_rebuild_url == false)) {
	$altcreate2 = fopen("tracking/rebuild_url_".$which_nettoo.".dat", "r");
	flock($altcreate2, LOCK_EX);
	$grabbed_nettoo = file("tracking/rebuild_url_".$which_nettoo.".dat");
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$nettoo_timediff = $time_sttram - $grabbed_nettoo[0];
	if ($nettoo_timediff > $throttled_all_listings) {
		$altcreate3 = fopen("tracking/rebuild_url_".$which_nettoo.".dat", "w+");
		flock($altcreate3, LOCK_EX);
		fwrite($altcreate3, $time_sttram);
		flock($altcreate3, LOCK_UN);
		fclose($altcreate3);
//////////////Specification 1 URL Listings Rebuild:
		if ($cache_spec == "1" && $g1_callout == "gnutella") {
			control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
		}
//////////////Specification 2 URL Listings Rebuild:
		elseif ($cache_spec == "2") {
			if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
				control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
			elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
				control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
			elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
				control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
			elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
				control_url($which_gnutella, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
		}
	}
}
/////////////////////////////////////////////////
//The Cache's HELLO:
//#############
///Ponging The Cache Name
//#############
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($ping == true) {
	stats_write_extended();	//Extended Feature Requests Stats
	if ($which_gnutella == false && $cache_spec == "1" && $g1_callout == "gnutella") {
		echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
	}
	elseif ($which_gnutella == "gnutella" && $cache_spec == "2" && $g1_callout == "gnutella") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	elseif ($which_gnutella == "gnutella2" && $cache_spec == "2" && $g2_callout == "gnutella2") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	elseif ($which_gnutella == "kad" && $cache_spec == "2" && $kad_callout == "kad") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	elseif ($other_nets_callout == "other-nets" && $cache_spec == "2") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	else {
		die(output_info_old($g1_callout, $g2_callout, "", "bad", "error", "network").output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "bad", "warning", "network", $other_networks_active, $other_networks));
	}
}
/////////////////////////////////////////////////
//Gnutella Web Cache Specification #2:
//##################
///GWebCache Spec. 2 Procedure:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($cache_spec == "2") {
	save_client($client, $version);		//Saving Client Name
///Decide Whether To Accept An Update And/Or Serve A Request...
	if ($do_ping == true) {
		stats_write_update();	//Update Stats
//########################
//#############################################################################################Update:
//########################
		if (($other_net_known_check == true && $other_nets_callout == "other-nets") or ($which_gnutella == "gnutella" && $g1_callout == "gnutella") or ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") or ($which_gnutella == "kad" && $kad_callout == "kad")) {
			if ($other_net_known_check == true && $other_nets_callout == "other-nets") {
				///Already set...
			}
			elseif ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
				$limit_other_hosts_num = $limit_g1_hosts_num;
				$limit_other_urls_num = $limit_g1_urls_num;
			}
			elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
				$limit_other_hosts_num = $limit_g2_hosts_num;
				$limit_other_urls_num = $limit_g2_urls_num;
			}
			elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
				$limit_other_hosts_num = $limit_kad_hosts_num;
				$limit_other_urls_num = $limit_kad_urls_num;
			}
			save_net_hits($which_gnutella);
			$timer_oth_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists($which_gnutella."/hosts/store.dat") == false) {
					$creation1 = fopen($which_gnutella."/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$q_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$q_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$q_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$q_count++;
					}
				}
//Checking For Duplicates
				if ($single_thread == true) {
					if(file_exists("tracking/thread_track_".$which_gnutella."_ip.dat") == false) {
						$achgssa = fopen("tracking/thread_track_".$which_gnutella."_ip.dat", "x");
						flock($achgssa, LOCK_EX);
						flock($achgssa, LOCK_UN);
						fclose($achgssa);
					}
					$altreader111122 = fopen("tracking/thread_track_".$which_gnutella."_ip.dat", "r+");
					flock($altreader111122, LOCK_EX);
				}
				$control_reader = fopen($which_gnutella."/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file($which_gnutella."/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_other_hosts_num; $double_check22 >= 0; $double_check22--) {
					list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
					list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
					if ($double_che_ipper[$double_check22] == $double_cip) {
						$q_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($q_count == true) {		//Error
					$ip_bad == true;
				}
				if ($q_count == false && $ip_inprocessing == true) {
					host_save($which_gnutella, $ip_inprocessing, $timer_oth_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", "", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_ok", "", ""));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already", "", ""));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", "", ""));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", "", ""));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
				echo ("I|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists($which_gnutella."/caches/good/store.dat") == false) {
					$creation6 = fopen($which_gnutella."/caches/good/store.dat", "x");
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen($which_gnutella."/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file($which_gnutella."/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_other_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$c_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$c_count++;
						$already_updated = true;
					}
				}
				if ($c_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$c_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$c_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$c_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$c_count++;																//Illegal Format
					$existed_alittle = true;
					$no_connecting = true;
				}
				else {
					$last_dot = strrpos($cache_url_arr[1], ".");
					$last_slash = strrpos($cache_url_arr[1], "/");
					$last_questionmark = strrpos($cache_url_arr[1], "?");
					if ($last_dot == true && $last_slash == true && $last_questionmark == true) {
						if ($last_dot > $last_slash) {
							if ($last_questionmark > $last_dot) {
								$c_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$c_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port For HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, $which_gnutella, $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$c_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
					$cacheping .= "Connection: Close"."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "I|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "I|pong|") == true) {
								$pong_found = str_ireplace("I|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "I|pong");
					//$success_q3 = stristr($conngets, $which_gnutella);								//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
					$success_kill = stristr($conngets, "I|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = strstr($conngets, '<');
					$blowup1 = stristr($conngets, "warning");
					$blowup2 = stristr($conngets, "error");
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "I|pong" detect...
						/*if ($success_q3 == false) {											//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
							$c_count++;
							$existed_alittle = true;
						}*/
						if ($success_mute == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$conngets = "";
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&hostfile=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Get Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								$spec1_triggert_check = true;
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "I|net-not-supported") == true) {
										$c_count++;
										$existed_alittle = true;
									}
									elseif (substr_count($parse_median, ":") == 1 && substr_count($parse_median, ".") == 3) {
										$spec1_ip_check2_colon = strpos($parse_median, ":");
										$spec1_ip_check2_dot = strrpos($parse_median, ".");
										if ($spec1_ip_check2_colon > $spec1_ip_check2_dot) {
											if ($spec1_ip_check2_colon > 7) {
												$spec1_triggert_check = false;
											}
										}
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = strstr($conngets, '<');
									$success_qee = stristr($conngets, "pong");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab2_bad = stristr($conngets, "u||");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$spec2_only_grab3_bad = stristr($conngets, "h||");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										if ($which_gnutella != "gnutella") {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($spec1_triggert_check == true) {
											$c_count++;
											$existed_alittle = true;
										}
									}
									elseif ($spec2_only_grab2_bad == true || $spec2_only_grab3_bad == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($success_qee == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if ($cacheaddress != false) {
											$cache_me2 = explode("://", $cacheaddress);
											if ($this_cache_detect == $cache_me2[1]) {
												$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
												$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=".$which_gnutella."&update=1&url=".$cacheaddress;	//Adding The URL Update Command
												$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
												$cacheping .= "Host: ".$url_final."\r\n";
												$cacheping .= "User-Agent: ".$cache_ver."\r\n";
												$cacheping .= "Connection: Close"."\r\n\r\n";
												fwrite($connecting, $cacheping);		//Sending The Data
												fclose($connecting);
											}
										}
									}
								}
							}
						}
					}
					else {															//NOT A GWebCache...
						$c_count++;
						$existed_alittle = true;
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$c_count++;
					$existed_alittle = true;
				}
				if ($c_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_".$which_gnutella."_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_".$which_gnutella."_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_".$which_gnutella."_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen($which_gnutella."/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file($which_gnutella."/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_other_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_oth_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", "", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "url_ok", "", ""));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", "", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already", "", ""));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", "", ""));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", "", ""));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ("I|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old($g1_callout, $g2_callout, "", "bad", "error", "network").output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "bad", "warning", "network", "", ""));
		}
	}
//#############################################################################################END Updates
/////////////////////////////////////////////////
	if ($do_request == true || $hostfile == true || $urlfile == true) {
		stats_write_request();	//Requests Stats
//########################
//#############################################################################################Requests:
//########################
		if (($other_net_known_check == true && $other_nets_callout == "other-nets") or ($which_gnutella == "gnutella" && $g1_callout == "gnutella") or ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") or ($which_gnutella == "kad" && $kad_callout == "kad")) {
			if ($other_net_known_check == true && $other_nets_callout == "other-nets") {
				///Already set...
			}
			elseif ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
				$output_oth_hosts_num = $output_g1_hosts_num;
				$output_oth_urls_num = $output_g1_urls_num;
			}
			elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
				$output_oth_hosts_num = $output_g2_hosts_num;
				$output_oth_urls_num = $output_g2_urls_num;
			}
			elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
				$output_oth_hosts_num = $output_kad_hosts_num;
				$output_oth_urls_num = $output_kad_urls_num;
			}
			save_net_hits($which_gnutella);
			$time_rd2 = time();
			$reader5_reader = fopen($which_gnutella."/hosts/store.dat", "r+");
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_oth = file($which_gnutella."/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_oth);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen($which_gnutella."/hosts/store.dat", "r+");
			flock($reader6_reader, LOCK_EX);
			$getting_caches_oth = file($which_gnutella."/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_oth);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_oth);
			if (count($getting_hosts_oth) > 1 && $shuffle_hosts_active == false) {
				$getting_hosts_oth = array_reverse($getting_hosts_oth, false);
			}
			$gh_gh = count($getting_caches_oth);
			if (count($getting_caches_oth) > 1 && $shuffle_urls_active == false) {
				$getting_caches_oth = array_reverse($getting_caches_oth, false);
			}
			if (empty($getting_hosts_oth) == true && empty($getting_caches_oth) == true) {
				$pong_oth_output .= "I|NO-URL-NO-HOSTS\r\n";
				$pong_oth_output .= "h|0.0.0.0:0\r\n";
			}
			else {
				while ($gh >= 0) {
					list($oth_ip_hosts_read[$gh], $oth_age_hosts_read[$gh], $cluster_outputs[$gh], , ) = explode("|", $getting_hosts_oth[$gh]);
					if ($cluster_outputs[$gh] == "none") {
						$cluster_outputs[$gh] = false;
					}
					$oth_age_hosts_diff[$gh] = $time_rd2 - $oth_age_hosts_read[$gh];
					$gh--;
				}
				while ($gh_gh >= 0) {
					list($oth_url_caches_read[$gh_gh], $oth_age_caches_read[$gh_gh], , ) = explode("|", $getting_caches_oth[$gh_gh]);
					$oth_age_caches_diff[$gh_gh] = $time_rd2 - $oth_age_caches_read[$gh_gh];
					$gh_gh--;
				}
				if ($hostfile == true || $urlfile == true || $do_request == true) {
					if ($hostfile == true || $do_request == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
						for ($i = 0; $i < $output_oth_hosts_num;) {
							if ($oth_ip_hosts_read[0] == null) {
								$pong_oth_output .= "I|NO-HOSTS\r\n";
								$pong_oth_output .= "I|No ".$which_gnutella." hosts detected\r\n";	//No other networks hosts exist!
								$pong_oth_output .= "h|0.0.0.0:0\r\n";
							}
							if ($oth_ip_hosts_read[$i] == null) {
								//$i = $output_oth_hosts_num;	//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($oth_ip_hosts_read[$i] != null) {
								if ($cluster_outputs[$i] == false) {
									$pong_oth_output .= output_host($oth_ip_hosts_read[$i], $oth_age_hosts_diff[$i], false);
								}
								elseif ($cluster_outputs[$i] == true) {
									$pong_oth_output .= output_host($oth_ip_hosts_read[$i], $oth_age_hosts_diff[$i], $cluster_outputs[$i]);
								}
								$pong_oth_output .= "\r\n";
							}
							$i++;
						}
					}
					if ($urlfile == true || $do_request == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
						for ($j = 0; $j < $output_oth_urls_num;) {
							if ($oth_url_caches_read[0] == null) {
								$pong_oth_output .= "I|NO-URL\r\n";
								$pong_oth_output .= "I|No ".$which_gnutella." alt. caches detected\r\n";	//No other networks alt. caches exist!
							}
							if ($oth_url_caches_read[$j] == null) {
								//$j = $output_oth_urls_num;		//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($oth_url_caches_read[$j] != null) {
								$pong_oth_output .= output_url($oth_url_caches_read[$j], $oth_age_caches_diff[$j]);
								$pong_oth_output .= "\r\n";
							}
							$j++;
						}
					}
				}
			}
//##############Outputting Result:
			if ($pong_oth_output != null || $pong_oth_output == true) {
				echo ($pong_oth_output."I|access|period|3300\r\n");
			}
			else {
				echo ("I|nothing");
			}
		}
//##############Network Not Supported:
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old($g1_callout, $g2_callout, "", "bad", "error", "network").output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "bad", "warning", "network", "", ""));
		}
	}
//#############################################################################################END Requests
//##############Statfile:
	if ($statfile == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		$rer5statew_rde = fopen("info/statistics/requests_total.dat", "r+");
		flock($rer5statew_rde, LOCK_EX);
		$stats_total = file("info/statistics/requests_total.dat");
		flock($rer5statew_rde, LOCK_UN);
		fclose($rer5statew_rde);
		if ($stats_total[0] == false) {
			$stats_total[0] = "0";
		}
		$stats_hour = stats_hour();
		if ($stats_hour == false) {
			$stats_hour = "0";
		}
		$stats_update = stats_update();
		if ($stats_update == false) {
			$stats_update = "0";
		}
		echo ($stats_total[0]."\r\n".$stats_hour."\r\n".$stats_update."\r\n");	//Outputting Stats
	}
//##############Info Of Cache:
	if ($give_info == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		$info_output_detailing = "I|name|".$this_cache."\r\n";
		$info_output_detailing .= "I|ver|".$just_cache_vs."\r\n";
		$info_output_detailing .= "I|gwc-site|"."http://sourceforge.net/projects/beaconcache/"."\r\n";
		$info_output_detailing .= "I|open-source|"."1"."\r\n";
		if ($personal_active == true) {
			if ($nickname == true) {
				$info_output_detailing .= "I|maintainer|".$nickname."\r\n";
			}
			if ($email == true) {
				$info_output_detailing .= "I|maintainer|email|".$email."\r\n";
			}
			if ($sitenamer == true) {
				$info_output_detailing .= "I|maintainer-site|".$sitenamer."\r\n";
			}
		}
		echo($info_output_detailing);
	}
//##############Support Of Cache:
	if ($add_support == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		if ($g1_callout == true) {
			$supp_output_detailing = "I|support|".$g1_callout."\r\n";
		}
		if ($g2_callout == true) {
			$supp_output_detailing .= "I|support|".$g2_callout."\r\n";
		}
		if ($kad_callout == true) {
			$supp_output_detailing .= "I|support|".$kad_callout."\r\n";
		}
		if ($other_nets_callout == true) {
			foreach($other_networks as $other_net_known) {
				$supp_output_detailing .= "I|support|".$other_net_known."\r\n";
			}
		}
		$supp_output_detailing .= "I|compression|"."none"."\r\n";
		if ($fsockopen_active == true) {
			$supp_output_detailing .= "I|url|"."1"."\r\n";
		}
		elseif ($fsockopen_active == false) {
			$supp_output_detailing .= "I|url|"."0"."\r\n";
		}
		$supp_output_detailing .= "I|uhc|"."0"."\r\n";
		$supp_output_detailing .= "I|ukhl|"."0"."\r\n";
		echo($supp_output_detailing);
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $do_request == false && $statfile == false && $do_ping == false && $give_info == false && $add_support == false && $ping == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "Incomplete Request / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die(output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "bad", "warning", "bad_req", "", ""));
	}
//WTF - Incomplete Update... :P
	elseif ($do_ping == true && $ip_inprocessing == false && $cache_url_inprocessing == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "Incomplete Update / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die(output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "bad", "warning", "bad_req", "", ""));
	}
}
/////////////////////////////////////////////////
//Gnutella Web Cache Specification #1:
//##################
///GWebCache Spec. 1 Procedure:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($cache_spec == "1") {
	save_client($client, $version);		//Saving Client Name
	if ($g1_callout == "gnutella") {
		save_net_hits('gnutella');
///Decide Whether To Accept An Update And/Or Serve A Request...
		if ($cache_url_inprocessing == true || $ip_inprocessing == true) {
//#############################################################################################Update:
//########################
////////////////////Gnutella Updates:
//########################
			stats_write_update();	//Update Stats
			$timer_gnutella_host3 = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("gnutella/hosts/store.dat") == false) {
					$creation1 = fopen("gnutella/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$o_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$o_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$o_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$o_count++;
					}
				}
				if ($single_thread == true) {
					if(file_exists("tracking/thread_track_gnutella_ip.dat") == false) {
						$achgssa = fopen("tracking/thread_track_gnutella_ip.dat", "x");
						flock($achgssa, LOCK_EX);
						flock($achgssa, LOCK_UN);
						fclose($achgssa);
					}
					$altreader111122 = fopen("tracking/thread_track_gnutella_ip.dat", "r+");
					flock($altreader111122, LOCK_EX);
				}
				$control_reader = fopen("gnutella/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_g1_hosts_num; $double_check22 >= 0; $double_check22--) {
					list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
					list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
					if ($double_che_ipper[$double_check22] == $double_cip) {
						$o_count++;
						$ip_alrd = true;
					}
				}
				if ($o_count == true) {	//Error
					$ip_bad = true;
				}
				if ($o_count == false && $ip_inprocessing == true) {
					host_save("gnutella", $ip_inprocessing, $timer_gnutella_host3, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, "", $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
				}
				elseif ($ip_alrd == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "ip_already"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists("gnutella/caches/good/store.dat") == false) {
					$creation3 = fopen("gnutella/caches/good/store.dat", "x");
					flock($creation3, LOCK_EX);
					flock($creation3, LOCK_UN);
					fclose($creation3);
				}
//Checking For Duplicates:
				$control_reader = fopen("gnutella/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_g1_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$d_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$d_count++;
						$already_updated = true;
					}
				}
				if ($d_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$d_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$d_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$d_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$d_count++;																//Illegal Format
					$existed_alittle = true;
					$no_connecting = true;
				}
				else {
					$last_dot = strrpos($cache_url_arr[1], ".");
					$last_slash = strrpos($cache_url_arr[1], "/");
					$last_questionmark = strrpos($cache_url_arr[1], "?");
					if ($last_dot == true && $last_slash == true && $last_questionmark == true) {
						if ($last_dot > $last_slash) {
							if ($last_questionmark > $last_dot) {
								$d_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$d_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port For HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, "gnutella", $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$d_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=gnutella";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
					$cacheping .= "Connection: Close"."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "I|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "I|pong|") == true) {
								$pong_found = str_ireplace("I|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "I|pong");
					$success_q3 = stristr($conngets, "|gnutella2");			//G2 only!
					$success_q4 = stristr($conngets, "I|pong|Bazooka");		//Bazooka is G2 only!
					$success_kill = stristr($conngets, "I|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = strstr($conngets, '<');
					$blowup1 = stristr($conngets, "warning");
					$blowup2 = stristr($conngets, "error");
					if ($success_q == false && $success_q2 == false) {
						$d_count++;
						$existed_alittle = true;
					}
					elseif ($success_q3 == true || $success_q4 == true || $success_kill == true || $success_kill2 == true || $success_mute == true) {
						$d_count++;
						$existed_alittle = true;
					}
					elseif ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
						$d_count++;
						$existed_alittle = true;
					}
					else {
						if ($d_count == 0 && $existed_alittle == false) {
							$conngets = "";
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&hostfile=1&client=TEST&version=".$very_short_name."&net=gnutella";	//Adding The Get / Hostfile Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								$spec1_triggert_check = true;
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "I|net-not-supported") == true) {
										$d_count++;
										$existed_alittle = true;
									}
									elseif (substr_count($parse_median, ":") == 1 && substr_count($parse_median, ".") == 3) {
										$spec1_ip_check2_colon = strpos($parse_median, ":");
										$spec1_ip_check2_dot = strrpos($parse_median, ".");
										if ($spec1_ip_check2_colon > $spec1_ip_check2_dot) {
											if ($spec1_ip_check2_colon > 7) {
												$spec1_triggert_check = false;
											}
										}
									}
								}
								fclose($connecting);
								if ($d_count == 0 && $existed_alittle == false) {
									$bad_html1 = strstr($conngets, '<');
									$success_qee = stristr($conngets, "pong");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab2_bad = stristr($conngets, "u||");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$spec2_only_grab3_bad = stristr($conngets, "h||");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
										$d_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										if ($spec1_triggert_check == true) {
											$d_count++;
											$existed_alittle = true;
										}
									}
									elseif ($spec2_only_grab2_bad == true || $spec2_only_grab3_bad == true) {
										$d_count++;
										$existed_alittle = true;
									}
									if ($success_qee == true) {
										$d_count++;
										$existed_alittle = true;
									}
									if ($d_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if ($cacheaddress != false) {
											$cache_me2 = explode("://", $cacheaddress);
											if ($this_cache_detect == $cache_me2[1]) {
												$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
												$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=gnutella&update=1&url=".$cacheaddress;	//Adding The URL Update Command
												$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
												$cacheping .= "Host: ".$url_final."\r\n";
												$cacheping .= "User-Agent: ".$cache_ver."\r\n";
												$cacheping .= "Connection: Close"."\r\n\r\n";
												fwrite($connecting, $cacheping);		//Sending The Data
												fclose($connecting);
											}
										}
									}
								}
							}
						}
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$d_count++;
					$existed_alittle = true;
				}
				if ($d_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_gnutella_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_gnutella_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_gnutella_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen("gnutella/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file("gnutella/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_g1_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipado = true;
							}
							else {
								$skipado = false;
							}
						}
					}
					if ($skipado == false) {
						good_url_save("gnutella", $cache_url_inprocessing, $timer_gnutella_host3, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
				}
				elseif ($already_updated == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));	
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "already"));	Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add("gnutella", $cache_url_inprocessing);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_url"));		Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add("gnutella", $cache_url_inprocessing);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_url"));		Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//#############################################################################################END Updates
/////////////////////////////////////////////////
		if ($hostfile == true || $urlfile == true || $bffile == true || $statfile == true) {
//#############################################################################################Requests:
//########################
////////////////////Gnutella Requests:
//########################
			$time_rd1 = time();
			$reader1_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader1_reader, LOCK_EX);
			$getting_hosts_g1 = file("gnutella/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_g1);
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
			$reader2_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader2_reader, LOCK_EX);
			$getting_caches_g1 = file("gnutella/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_g1);
			}
			flock($reader2_reader, LOCK_UN);
			fclose($reader2_reader);
			$k = count($getting_hosts_g1);
			if (count($getting_hosts_g1) > 1 && $shuffle_hosts_active == false) {
				$getting_hosts_g1 = array_reverse($getting_hosts_g1, false);
			}
			$k_k = count($getting_caches_g1);
			if (count($getting_caches_g1) > 1 && $shuffle_urls_active == false) {
				$getting_caches_g1 = array_reverse($getting_caches_g1, false);
			}
			while ($k >= 0) {
				list($g1_ip_hosts_read[$k], $g1_age_hosts_read[$k], , , ) = explode("|", $getting_hosts_g1[$k]);
				$g1_age_hosts_diff[$k] = $time_rd1 - $g1_age_hosts_read[$k];
				$k--;
			}
			while ($k_k >= 0) {
				list($g1_url_caches_read[$k_k], $g1_age_caches_read[$k_k], , ) = explode("|", $getting_caches_g1[$k_k]);
				$g1_age_caches_diff[$k_k] = $time_rd1 - $g1_age_caches_read[$k_k];
				$k_k--;
			}
//##############Outputting Hosts:
			if ($hostfile == true) {	//Seeing if the hostfile request was given
				stats_write_request();	//Requests Stats
				for ($g = 0; $g < $output_g1_hosts_num;) {
					if ($g1_ip_hosts_read[0] == null) {
						$pong_g1_output .= "0.0.0.0:0\r\n";		//If no hosts exist!
					}
					if ($g1_ip_hosts_read[$g] == null) {
						//$g = $output_g1_hosts_num;	//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g1_ip_hosts_read[$g] != null) {
						$pong_g1_output .= output_host_old($g1_ip_hosts_read[$g]);	//No Age Added In Spec. 1
						$pong_g1_output .= "\r\n";
					}
					$g++;
				}
			}
//##############Outputting Caches:
			if ($urlfile == true) {	//Seeing if the urlfile request was given
				if ($hostfile == false) {
					stats_write_request();	//Requests Stats
				}
				for ($w = 0; $w < $output_g1_urls_num;) {
					if ($g1_url_caches_read[$w] == null) {
						//$w = $output_g1_urls_num;		//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g1_url_caches_read[$w] != null) {
						$pong_g1_output .= output_url_old($g1_url_caches_read[$w]);	//No Age Added In Spec. 1
						$pong_g1_output .= "\r\n";
					}
					$w++;
				}
			}
//##############Statfile:
			if ($statfile == true) {
				stats_write_extended();	//Extended Feature Requests Stats
				$rer5statew_rde = fopen("info/statistics/requests_total.dat", "r+");
				flock($rer5statew_rde, LOCK_EX);
				$stats_total = file("info/statistics/requests_total.dat");
				flock($rer5statew_rde, LOCK_UN);
				fclose($rer5statew_rde);
				if ($stats_total[0] == false) {
					$stats_total[0] = "0";
				}
				$stats_hour = stats_hour();
				if ($stats_hour == false) {
					$stats_hour = "0";
				}
				$stats_update = stats_update();
				if ($stats_update == false) {
					$stats_update = "0";
				}
				$pong_g1_output .= $stats_total[0]."\r\n".$stats_hour."\r\n".$stats_update."\r\n";	//Outputting Stats
			}
//##############Outputting Result:
			if ($pong_g1_output == true && $pong_g1_output != null) {
				echo ($pong_g1_output);
			}
			else {
				//echo ("ERROR: nothing");
			}
//#############################################################################################END Requests
		}
	}
//Gnutella Disabled...
	else {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die(output_info_old($g1_callout, $g2_callout, "", "bad", "error", "network"));
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $bffile == false && $statfile == false && $ping == false) {
		if ($cache_url_inprocessing == false && $ip_inprocessing == false) {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "Incomplete Request / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old($g1_callout, $g2_callout, "", "bad", "warning", "format"));
		}
	}
}
/////////////////////////////////////////////////
//Web Front:
//#######################
///Web Front:
//#######################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//If No GWC Variables Passed...
if ($web_front_active == true && $cache_spec == "none") {
	////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
////////Redirection For The URL-ADD:
if (isset($_POST["urladd"]) == true) {
	$submitter = $_POST["urladd"];
	header("Location: http://".$this_cache_detect."?net=gnutella&client=".$very_short_name2."&version=".$just_cache_vs."&update=1&url=".$submitter);
	exit;
}
if (isset($_POST["urladd2"]) == true) {
	$submitter2 = $_POST["urladd2"];
	header("Location: http://".$this_cache_detect."?net=gnutella2&client=".$very_short_name2."&version=".$just_cache_vs."&update=1&url=".$submitter2);
	exit;
}
if (isset($_POST["urladd3"]) == true) {
	$submitter3 = $_POST["urladd3"];
	header("Location: http://".$this_cache_detect."?net=kad&client=".$very_short_name2."&version=".$just_cache_vs."&update=1&url=".$submitter3);
	exit;
}
if ($other_nets_callout == "other-nets") {
	$oth_count_hhg = 4;
	foreach($other_networks as $other_ch_nt_ll) {
		if (isset($_POST["urladd".$oth_count_hhg]) == true) {
			$submitter_oth = $_POST["urladd".$oth_count_hhg];
			header("Location: http://".$this_cache_detect."?net=".$other_ch_nt_ll."&client=".$very_short_name2."&version=".$just_cache_vs."&update=1&url=".$submitter_oth);
			exit;
		}
		$oth_count_hhg++;
	}
}
function replace_code($name) {
	//Length Limiter:
	if (strlen($name) > 32) {
		$name = substr($name, 0, 32);
	}
	//Client Name Conversion:
	$name = str_ireplace("GNZL" , "Gnoozle", $name);
	$name = str_ireplace("PGII" , "Pocket G2", $name);
	$name = str_ireplace("LIME" , "<a href=\"http://limewire.com/\">LimeWire</a>", $name);
	$name = str_ireplace("BEAR" , "<a href=\"http://en.wikipedia.org/wiki/BearShare\">BearShare</a>", $name);
	$name = str_ireplace("RAZA" , "<a href=\"http://shareaza.sourceforge.net\">Shareaza</a>", $name);
	$name = str_ireplace("RAZB" , "<a href=\"http://shareaza.sourceforge.net\">Shareaza Beta</a>", $name);
	$name = str_ireplace("RZCB" , "<a href=\"http://shareazaplus.sourceforge.net/\">ShareazaPlus</a>", $name);
	$name = str_ireplace("RAZL" , "ShareazaLite", $name);
	$name = str_ireplace("FLOX" , "<a href=\"http://sourceforge.net/projects/flox/\">Flox</a>", $name);
	$name = str_ireplace("DNLI" , "<a href=\"http://dianlei.com/\">Dianlei</a>", $name);
	$name = str_ireplace("PNTH" , "<a href=\"http://pantheraproject.sourceforge.net/\">Panthera Project</a>", $name);
	$name = str_ireplace("SNOW" , "<a href=\"http://www.frostwire.com/\">Frostwire</a>", $name);
	$name = str_ireplace("MMMM" , "<a href=\"http://www.morpheus.com/\">Morpheus</a>", $name);
	$name = str_ireplace("MRPH" , "<a href=\"http://www.morpheus.com/\">Morpheus</a>", $name);
	$name = str_ireplace("COCO" , "<a href=\"http://www.alpha-programming.co.uk/software/cocognut/\">CocoGnut</a>", $name);
	$name = str_ireplace("PHEX" , "<a href=\"http://www.phex.org\">Phex</a>", $name);
	$name = str_ireplace("MESH" , "<a href=\"http://en.wikipedia.org/wiki/IMesh\">iMesh</a>", $name);
	$name = str_ireplace("GOLD" , "<a href=\"http://www.aresgold.com/\">Ares Gold</a>", $name);
	$name = str_ireplace("MLDK" , "<a href=\"http://mldonkey.sourceforge.net/Main_Page\">MLDonkey</a>", $name);
	$name = str_ireplace("MUTE" , "<a href=\"http://mutella.sourceforge.net/\">Mutella</a>", $name);
	$name = str_ireplace("MTLL" , "<a href=\"http://mutella.sourceforge.net/\">Mutella</a>", $name);
	$name = str_ireplace("GIFT" , "<a href=\"http://gift.sourceforge.net/\">giFT</a>", $name);
	$name = str_ireplace("QTEL" , "<a href=\"http://qtella.sourceforge.net/\">Qtella</a>", $name);
	$name = str_ireplace("GNUC" , "<a href=\"http://www.gnucleus.com/Gnucleus/\">Gnucleus </a>", $name);	//Client And Version All In Client Variable
	$name = str_ireplace("GDNA" , "<a href=\"http://www.gnucleus.com/GnucDNA/\">GnucDNA</a>", $name);
	$name = str_ireplace("GNUT" , "<a href=\"http://www.mrob.com/gnut/\">Gnut</a>", $name);
	$name = str_ireplace("AGIO" , "<a href=\"http://sourceforge.net/projects/agio\">Adagio</a>", $name);
	$name = str_ireplace("iswip" , "<a href=\"http://www.hillmanminx.net/iswipe/\">iSwipe </a>", $name);	//Client And Version All In Client Variable
	$name = str_ireplace("ACQL" , "<a href=\"http://acqlite.sourceforge.net/\">Acqlite</a>", $name);
	$name = str_ireplace("ACQX" , "<a href=\"http://www.acquisitionx.com/\">Acquisition</a>", $name);
	$name = str_ireplace("GTKG" , "<a href=\"http://gtk-gnutella.sourceforge.net/en/?page=news\">GTK Gnutella</a>", $name);
	$name = str_ireplace("TFLS" , "<a href=\"http://www.trustyfiles.com/\">TrustyFiles</a>", $name);
	$name = str_ireplace("NOVA" , "<a href=\"http://novap2p.sourceforge.net/\">Nova P2P</a>", $name);
	$name = str_ireplace("KIWI" , "<a href=\"http://www.kiwialpha.com/\">Kiwi Alpha</a>", $name);
	$name = str_ireplace("SWAP" , "<a href=\"http://www.revolutionarystuff.com/swapper/\">Swapper</a>", $name);
	$name = str_ireplace("MNAP" , "<a href=\"http://mynapster.sourceforge.net/\">MyNapster</a>", $name);
	$name = str_ireplace("JTEL" , "<a href=\"http://jtella.sourceforge.net/\">JTella</a>", $name);
	//GWC Name Conversion:
	$name = str_ireplace("GCII" , "GWC / <a href=\"http://gwcii.sourceforge.net/\">PHPGnuCacheII</a>", $name);
	$name = str_ireplace("CHTC" , "GWC / CheaterCache", $name);
	$name = str_ireplace("TEST PGDBScan" , "<a href=\"http://gcachescan.jonatkins.com/\">Jon Atkins GWC Scan</a>", $name);
	$name = str_ireplace("TEST BCON" , "GWC / <a href=\"http://sourceforge.net/projects/beaconcache\">Beacon Cache</a>", $name);
	$name = str_ireplace("TESTBazooka" , "<a href=\"http://www.bazookanetworks.com\">Bazooka GWC</a>", $name);
	$name = str_ireplace("CANN" , "Cannon", $name);
	$name = str_ireplace("JGWC" , "Jums Web Cache", $name);
	$name = str_ireplace("WURM" , "<a href=\"http://kevogod.trillinux.org/\">Wurm Scanner</a>", $name);
	$name = str_ireplace("BAZK" , "GWC / <a href=\"http://www.bazookanetworks.com\">Bazooka</a>", $name);
	$name = str_ireplace("SKLL" , "GWC / <a href=\"http://sourceforge.net/projects/skulls/\">Skulls</a>", $name);
	$name = str_ireplace("BCON" , "URL-ADD / <a href=\"http://sourceforge.net/projects/beaconcache\">Beacon Cache</a>", $name);
	$name = str_ireplace("TEST 1" , "GWC Ping", $name);
	//Defaulting GWC Ping Conversion:
	$name = str_ireplace("TEST" , "GWC Ping", $name);
	//Returning Output:
	return $name;
}
function replace_ping_code($name) {
	//Length Limiter:
	if (strlen($name) > 32) {
		$name = substr($name, 0, 32);
	}
	//GWC PONG Name Conversion:
	$name = str_ireplace("PgGWC" , "<a href=\"http://gwc.monnsta.net/\">PgGWC</a>", $name);
	$name = str_ireplace("GWebCache" , "<a href=\"http://www.gnucleus.com/gwebcache/\">GWebCache</a>", $name);
	$name = str_ireplace("PHPGnuCacheII" , "<a href=\"http://gwcii.sourceforge.net/\">PHPGnuCacheII</a>", $name);
	$name = str_ireplace("Beacon Cache" , "<a href=\"http://sourceforge.net/projects/beaconcache\">Beacon Cache</a>", $name);
	$name = str_ireplace("Bazooka" , "<a href=\"http://www.bazookanetworks.com\">Bazooka</a>", $name);
	$name = str_ireplace("Skulls" , "<a href=\"http://sourceforge.net/projects/skulls/\">Skulls</a>", $name);
	//Returning Output:
	return $name;
}
function color_me_well() {
	//This function alternates the list backgrounds.
	global $colorama, $color_control1, $color_control2;
	if ($colorama == $color_control1) {
		$colorama = $color_control2;
	}
	else {
		$colorama = $color_control1;
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
///Checking for what view to display...
if (isset($_GET['netmain']) == true) {
	$display = "main";			//Main
}
elseif (isset($_GET['nethost']) == true && $stats_active == true) {
	$display = "hosts";			//Host Listings
}
elseif (isset($_GET['neturl']) == true && $stats_active == true) {
	$display = "urls";			//URL Listings
}
elseif (isset($_GET['webstats']) == true && $stats_active == true) {
	$display = "stats";			//Statistics
}
elseif (isset($_GET['netsupp']) == true) {
	$display = "support";		//Support
}
else {
	$display = "main";			//Main
}
///Color Control
$color_control1 = "#ECECEC";
$color_control2 = "#E3E3E3";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title><?php echo ($cache_ver); ?></title>
		<meta name="robots" content="noindex,nofollow,noarchive" />
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
		<style type="text/css">
		a.nulled:link {
			color: #444444;
		}
		a.nulled:visited {
			color: #444444;
		}
		a.nulled:hover {
			color: #444444;
		}
		a.nulled:active {
			color: #444444;
		}
		.color1 {
			background-color: #FFFFBF;
		}
		.color2 {
			background-color: #FFECDE;
		}
		.color3 {
			background-color: #FFEFEA;
		}
		.light1 {
			background-color: #FFFFDA;
		}
		</style>
	</head>
	<body bgcolor="#EAFFEA">
<?php
//Super Awesome Information:    :P
echo("<!--Your IP: ".$incoming_ip." -->\r\n");
echo("<!--Detected Cache URL: ".$this_cache_detect." -->\r\n");
echo("<!--Set Cache URL: ".$cacheaddress." -->\r\n");
echo("<!--Your User-Agent: ".$user_agent_super_glob." -->\r\n");
?>
		<br />
		<div align="center">
			<table bgcolor="#CCCCCC">
				<tr align="left">
					<td class="color1">
						<font size="+2">
							<b><span style="color: #0000CC"> Beacon Cache </span><span style="color: #BA0000">Web Cache System</span></b>
						</font>
					</td>
				</tr>
				<tr align="left">
					<td class="light1">
						<a href="?netmain=1" class="nulled">Main</a> / 
<?php 
	if ($stats_active == true) {
 ?>
 						<a href="?nethost=1" class="nulled">Hosts</a> /
						<a href="?neturl=1" class="nulled">Alternative Caches</a> /
						<a href="?webstats=1" class="nulled">Cache Stats</a> /
<?php
	}
?>
						<a href="?netsupp=1" class="nulled">Support</a>
					</td>
				</tr>
<?php
if ($display == "main") {	//Main
?>
				<tr align="left">
					<td class="color2">
						<b>Cache Info:</b>
					</td>
				</tr>
<?php
	if ($personal_active == true) {
?>
				<tr align="left">
					<td bgcolor="#FFFFFF">
<?php
		if ($nickname == false) {
			$nickname = "None";
		}
		if ($nickname == true || $sitenamer == true || $email == true) {
			if ($nickname == true) {
				echo("<u>Maintainer:</u> ".$nickname."<br />\r\n");
			}
			if ($email == true) {
				echo("<u>Maintainer's Email:</u> ".$email."<br />\r\n");
			}
			if ($sitenamer == true) {
				echo("<u>Maintainer's Website:</u> <a href=\"".$sitenamer."\" class=\"nulled\"> ");
				echo("Click Here");
				echo("</a><br />\r\n");
			}
		}
		if(file_exists("info/running_since.dat") == false) {
			$aczzgf = fopen("info/running_since.dat", "w");
			flock($aczzgf, LOCK_EX);
			$date_running_since = gmdate("m/d/Y g:i:s A");
			fwrite($aczzgf, $date_running_since);
			flock($aczzgf, LOCK_UN);
			fclose($aczzgf);
		}
		if(file_exists("info/running_since.dat") == true) {
			$aczzgg = fopen("info/running_since.dat", "r+");
			flock($aczzgg, LOCK_EX);
			$date_run_sic = file("info/running_since.dat");
			flock($aczzgg, LOCK_UN);
			fclose($aczzgg);
			echo("<u>Running Since:</u> ".$date_run_sic[0]."\r\n");
		}
?>
					</td>
				</tr>
<?php
	}
?>
				<tr align="left">
					<td class="color3">
						<b>Cache Build: </b><font color="#FF7777"><?php echo($cache_ver); ?></font>
					</td>
				</tr>
				<tr align="left">
					<td class="color2">
						<b>Networks Enabled: </b><font color="#7777FF">
<?php
//Detecting The Networks Enabled:
	if ($g1_active == true || $g2_active == true || $kad_active == true || $other_nets_callout == true) {
		if ($g1_active == true) {
			$network_total_arr[] = "Gnutella";
			}
		if ($g2_active == true) {
			$network_total_arr[] = "Gnutella2";
		}
		if ($kad_active == true) {
			$network_total_arr[] = "Kad";
		}
		if ($other_nets_callout == "other-nets") {
			foreach($other_networks as $extended_networkaa) {
				$network_total_arr[] = $extended_networkaa;
			}
		}
		$imploded_all_nets = implode(", ", $network_total_arr);
		echo($imploded_all_nets);
	}
	else {
		echo("None");
	}
?>
						</font>
					</td>
				</tr>
<?php
}
if ($display == "hosts") {	//Host Listings
	if ($stats_active == true) {
?>
				<tr align="left">
					<td class="color2">
						<b>Host Listings:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<table>
							<tr align="left">
								<td valign="top">
									<table>
										<tr align="left">
											<td bgcolor="#DDDDFF">
												<u><b>Host Detect  (leaves):</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Age(H:M:S):</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Client Engine:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Date Added:</b></u>
											</td>
										</tr>
<?php
		$abcde = time();
		$colorama = $color_control2;
		if ($g1_active == true) {
			control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			if(file_exists("gnutella/hosts/store.dat") == false) {
				$stadarwats = fopen("gnutella/hosts/store.dat", "w");
				flock($stadarwats, LOCK_EX);
				flock($stadarwats, LOCK_UN);
				fclose($stadarwats);
			}
			$stats = fopen("gnutella/hosts/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads1 = file("gnutella/hosts/store.dat");
			$stats_file_reads1 = str_replace("\r\n", "", $stats_file_reads1);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta = count($stats_file_reads1);
			$dd_countb = $dd_counta;
			while ($dd_counta >= 0) {
				$dd_counta--;
				list($stats_file_host[$dd_counta], $stats_file_age[$dd_counta], , $host1_engine[$dd_counta], $host1_date[$dd_counta], $leavod1[$dd_counta]) = explode("|", $stats_file_reads1[$dd_counta]);
				$host1_engine[$dd_counta] = replace_code($host1_engine[$dd_counta]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella:</b></center></td></tr>\r\n");
			foreach ($stats_file_host as $hosted) {
				if ($hosted != null) {
					$dd_countb--;
					$now = $abcde - $stats_file_age[$dd_countb];
					$now_hour = $now / 3600;
					$now_hour = floor($now_hour);
					if ($now - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme = $now_hour.":".$now_minute.":".$now_second;
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"gnutella:host:".$hosted."\">".$hosted."</a> ".$leavod1[$dd_countb]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme."</td><td bgcolor=\"".$colorama."\">".$host1_engine[$dd_countb]."</td><td bgcolor=\"".$colorama."\">".$host1_date[$dd_countb]."</td></tr>\r\n");
				}
			}
		}
		if ($g2_active == true) {
			control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			if(file_exists("gnutella2/hosts/store.dat") == false) {
				$stadarwats2 = fopen("gnutella2/hosts/store.dat", "w");
				flock($stadarwats2, LOCK_EX);
				flock($stadarwats2, LOCK_UN);
				fclose($stadarwats2);
			}
			$stats = fopen("gnutella2/hosts/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads2 = file("gnutella2/hosts/store.dat");
			$stats_file_reads2 = str_replace("\r\n", "", $stats_file_reads2);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta1 = count($stats_file_reads2);
			$dd_countb1 = $dd_counta1;
			while ($dd_counta1 >= 0) {
				$dd_counta1--;
				list($stats_file_host2[$dd_counta1], $stats_file_age2[$dd_counta1], , $host2_engine[$dd_counta1], $host2_date[$dd_counta1], $leavod2[$dd_counta1]) = explode("|", $stats_file_reads2[$dd_counta1]);
				$host2_engine[$dd_counta1] = replace_code($host2_engine[$dd_counta1]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella2:</b></center></td></tr>\r\n");
			foreach ($stats_file_host2 as $hosted2) {
				if ($hosted2 != null) {
					$dd_countb1--;
					$now2 = $abcde - $stats_file_age2[$dd_countb1];
					$now_hour = $now2 / 3600;
					$now_hour = floor($now_hour);
					if ($now2 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now2 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme2 = $now_hour.":".$now_minute.":".$now_second;
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"gnutella:host:".$hosted2."\">".$hosted2."</a> ".$leavod2[$dd_countb1]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme2."</td><td bgcolor=\"".$colorama."\">".$host2_engine[$dd_countb1]."</td><td bgcolor=\"".$colorama."\">".$host2_date[$dd_countb1]."</td></tr>\r\n");
				}
			}
		}
		if ($kad_active == true) {
			control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			if(file_exists("kad/hosts/store.dat") == false) {
				$stadarwats2 = fopen("kad/hosts/store.dat", "w");
				flock($stadarwats2, LOCK_EX);
				flock($stadarwats2, LOCK_UN);
				fclose($stadarwats2);
			}
			$stats = fopen("kad/hosts/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads6 = file("kad/hosts/store.dat");
			$stats_file_reads6 = str_replace("\r\n", "", $stats_file_reads6);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta6 = count($stats_file_reads6);
			$dd_countb6 = $dd_counta6;
			while ($dd_counta6 >= 0) {
				$dd_counta6--;
				list($stats_file_host6[$dd_counta6], $stats_file_age6[$dd_counta6], , $host6_engine[$dd_counta6], $host6_date[$dd_counta6], $leavod6[$dd_counta6]) = explode("|", $stats_file_reads6[$dd_counta6]);
				$host6_engine[$dd_counta6] = replace_code($host6_engine[$dd_counta6]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Kad:</b></center></td></tr>\r\n");
			foreach ($stats_file_host6 as $hosted6) {
				if ($hosted6 != null) {
					$dd_countb6--;
					$now6 = $abcde - $stats_file_age6[$dd_countb6];
					$now_hour = $now6 / 3600;
					$now_hour = floor($now_hour);
					if ($now6 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now6 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme3 = $now_hour.":".$now_minute.":".$now_second;
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"kad:host:".$hosted6."\">".$hosted6."</a> ".$leavod6[$dd_countb6]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme3."</td><td bgcolor=\"".$colorama."\">".$host6_engine[$dd_countb6]."</td><td bgcolor=\"".$colorama."\">".$host6_date[$dd_countb6]."</td></tr>\r\n");
				}
			}
		}
		if ($other_nets_callout == "other-nets") {
			foreach($other_networks as $other_ch_nt_ll) {
				$other_ch_nt_lll = $other_ch_nt_ll;
				$other_ch_nt_ll = strtolower($other_ch_nt_ll);
				control_ip($other_ch_nt_ll, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
				if(file_exists($other_ch_nt_ll."/hosts/store.dat") == false) {
					$stadarwats2 = fopen($other_ch_nt_ll."/hosts/store.dat", "w");
					flock($stadarwats2, LOCK_EX);
					flock($stadarwats2, LOCK_UN);
					fclose($stadarwats2);
				}
				$stats = fopen($other_ch_nt_ll."/hosts/store.dat", "r+");
				flock($stats, LOCK_EX);
				$stats_file_reads10 = file($other_ch_nt_ll."/hosts/store.dat");
				$stats_file_reads10 = str_replace("\r\n", "", $stats_file_reads10);
				flock($stats, LOCK_UN);
				fclose($stats);
				$dd_counta10 = count($stats_file_reads10);
				$dd_countb10 = $dd_counta10;
				while ($dd_counta10 >= 0) {
					$dd_counta10--;
					list($stats_file_host10[$dd_counta10], $stats_file_age10[$dd_counta10], , $host10_engine[$dd_counta10], $host10_date[$dd_counta10], $leavod10[$dd_counta10]) = explode("|", $stats_file_reads10[$dd_counta10]);
					$host10_engine[$dd_counta10] = replace_code($host10_engine[$dd_counta10]);
				}
				echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>".$other_ch_nt_lll.":</b></center></td></tr>\r\n");
				foreach ($stats_file_host10 as $hosted10) {
					if ($hosted10 != null) {
						$dd_countb10--;
						$now10 = $abcde - $stats_file_age10[$dd_countb10];
						$now_hour = $now10 / 3600;
						$now_hour = floor($now_hour);
						if ($now10 - ($now_hour * 3600) >= 0) {
							$now_minute_handle = $now10 - ($now_hour * 3600);
						}
						$now_minute = $now_minute_handle / 60;
						$now_minute = floor($now_minute);
						if ($now_minute_handle - ($now_minute * 60) >= 0) {
							$now_second = $now_minute_handle - ($now_minute * 60);
						}
						$webfront_livetme4 = $now_hour.":".$now_minute.":".$now_second;
						color_me_well();
						echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$other_ch_nt_ll.":host:".$hosted10."\">".$hosted10."</a> ".$leavod10[$dd_countb10]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme4."</td><td bgcolor=\"".$colorama."\">".$host10_engine[$dd_countb10]."</td><td bgcolor=\"".$colorama."\">".$host10_date[$dd_countb10]."</td></tr>\r\n");
					}
				}
			}
		}
?>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
<?php
	}
}
if ($display == "urls") {	//URL Listings
	if ($stats_active == true) {
?>
				<tr align="left">
					<td class="color2">
						<b>URL Listings:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<table>
							<tr align="left">
								<td valign="top">
									<table>
										<tr align="left">
											<td bgcolor="#DDDDFF">
												<u><b>URL Detect:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Age(H:M:S):</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Cache Name:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Submission By:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Date Added:</b></u>
											</td>
										</tr>
<?php
		$abcdef = time();
		$colorama = $color_control2;
		if ($g1_active == true) {
			control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			if(file_exists("gnutella/caches/good/store.dat") == false) {
				$stahgfgfgfgfgfgfg = fopen("gnutella/caches/good/store.dat", "w");
				flock($stahgfgfgfgfgfgfg, LOCK_EX);
				flock($stahgfgfgfgfgfgfg, LOCK_UN);
				fclose($stahgfgfgfgfgfgfg);
			}
			$stats = fopen("gnutella/caches/good/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads3 = file("gnutella/caches/good/store.dat");
			$stats_file_reads3 = str_replace("\r\n", "", $stats_file_reads3);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta2 = count($stats_file_reads3);
			$dd_countb2 = $dd_counta2;
			while ($dd_counta2 >= 0) {
				$dd_counta2--;
				list($stats_file_host3[$dd_counta2], $stats_file_age3[$dd_counta2], $host3_engine[$dd_counta2], $host3_date[$dd_counta2], $pong_hits_4_jesus[$dd_counta2]) = explode("|", $stats_file_reads3[$dd_counta2]);
				$host3_engine[$dd_counta2] = replace_code($host3_engine[$dd_counta2]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella:</b></center></td></tr>\r\n");
			foreach ($stats_file_host3 as $hosted3) {
				if ($hosted3 != null) {
					$dd_countb2--;
					$now3 = $abcdef - $stats_file_age3[$dd_countb2];
					$now_hour = $now3 / 3600;
					$now_hour = floor($now_hour);
					if ($now3 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now3 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme4 = $now_hour.":".$now_minute.":".$now_second;
					$pong_hits_4_jesus[$dd_countb2] = replace_ping_code($pong_hits_4_jesus[$dd_countb2]);
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted3."\">".$hosted3."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme4."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus[$dd_countb2]."</td><td bgcolor=\"".$colorama."\">".$host3_engine[$dd_countb2]."</td><td bgcolor=\"".$colorama."\">".$host3_date[$dd_countb2]."</td></tr>\r\n");
				}
			}
		}
		if ($g2_active == true) {
			control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			if(file_exists("gnutella2/caches/good/store.dat") == false) {
				$stajtttats = fopen("gnutella2/caches/good/store.dat", "w");
				flock($stajtttats, LOCK_EX);
				flock($stajtttats, LOCK_UN);
				fclose($stajtttats);
			}
			$stats = fopen("gnutella2/caches/good/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads4 = file("gnutella2/caches/good/store.dat");
			$stats_file_reads4 = str_replace("\r\n", "", $stats_file_reads4);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta3 = count($stats_file_reads4);
			$dd_countb3 = $dd_counta3;
			while ($dd_counta3 >= 0) {
				$dd_counta3--;
				list($stats_file_host4[$dd_counta3], $stats_file_age4[$dd_counta3], $host4_engine[$dd_counta3], $host4_date[$dd_counta3], $pong_hits_4_jesus1[$dd_counta3]) = explode("|", $stats_file_reads4[$dd_counta3]);
				$host4_engine[$dd_counta3] = replace_code($host4_engine[$dd_counta3]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella2:</b></center></td></tr>\r\n");
			foreach ($stats_file_host4 as $hosted4) {
				if ($hosted4 != null) {
					$dd_countb3--;
					$now4 = $abcdef - $stats_file_age4[$dd_countb3];
					$now_hour = $now4 / 3600;
					$now_hour = floor($now_hour);
					if ($now4 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now4 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme5 = $now_hour.":".$now_minute.":".$now_second;
					$pong_hits_4_jesus1[$dd_countb3] = replace_ping_code($pong_hits_4_jesus1[$dd_countb3]);
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted4."\">".$hosted4."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme5."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus1[$dd_countb3]."</td><td bgcolor=\"".$colorama."\">".$host4_engine[$dd_countb3]."</td><td bgcolor=\"".$colorama."\">".$host4_date[$dd_countb3]."</td></tr>\r\n");
				}
			}
		}
		if ($kad_active == true) {
			control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			if(file_exists("kad/caches/good/store.dat") == false) {
				$stajtttats = fopen("kad/caches/good/store.dat", "w");
				flock($stajtttats, LOCK_EX);
				flock($stajtttats, LOCK_UN);
				fclose($stajtttats);
			}
			$stats = fopen("kad/caches/good/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads5 = file("kad/caches/good/store.dat");
			$stats_file_reads5 = str_replace("\r\n", "", $stats_file_reads5);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta5 = count($stats_file_reads5);
			$dd_countb5 = $dd_counta5;
			while ($dd_counta5 >= 0) {
				$dd_counta5--;
				list($stats_file_host5[$dd_counta5], $stats_file_age5[$dd_counta5], $host5_engine[$dd_counta5], $host5_date[$dd_counta5], $pong_hits_4_jesus2[$dd_counta5]) = explode("|", $stats_file_reads5[$dd_counta5]);
				$host5_engine[$dd_counta5] = replace_code($host5_engine[$dd_counta5]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Kad:</b></center></td></tr>\r\n");
			foreach ($stats_file_host5 as $hosted5) {
				if ($hosted5 != null) {
					$dd_countb5--;
					$now5 = $abcdef - $stats_file_age5[$dd_countb5];
					$now_hour = $now5 / 3600;
					$now_hour = floor($now_hour);
					if ($now5 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now5 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme6 = $now_hour.":".$now_minute.":".$now_second;
					$pong_hits_4_jesus2[$dd_countb5] = replace_ping_code($pong_hits_4_jesus2[$dd_countb5]);
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted5."\">".$hosted5."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme6."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus2[$dd_countb5]."</td><td bgcolor=\"".$colorama."\">".$host5_engine[$dd_countb5]."</td><td bgcolor=\"".$colorama."\">".$host5_date[$dd_countb5]."</td></tr>\r\n");
				}
			}
		}
		if ($other_nets_callout == "other-nets") {
			foreach($other_networks as $other_ch_nt_ll) {
				$other_ch_nt_lll = $other_ch_nt_ll;
				$other_ch_nt_ll = strtolower($other_ch_nt_ll);
				control_url($other_ch_nt_ll, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
				if(file_exists($other_ch_nt_ll."/caches/good/store.dat") == false) {
					$stajtttats = fopen($other_ch_nt_ll."/caches/good/store.dat", "w");
					flock($stajtttats, LOCK_EX);
					flock($stajtttats, LOCK_UN);
					fclose($stajtttats);
				}
				$stats = fopen($other_ch_nt_ll."/caches/good/store.dat", "r+");
				flock($stats, LOCK_EX);
				$stats_file_reads20 = file($other_ch_nt_ll."/caches/good/store.dat");
				$stats_file_reads20 = str_replace("\r\n", "", $stats_file_reads20);
				flock($stats, LOCK_UN);
				fclose($stats);
				$dd_counta20 = count($stats_file_reads20);
				$dd_countb20 = $dd_counta20;
				while ($dd_counta20 >= 0) {
					$dd_counta20--;
					list($stats_file_host20[$dd_counta20], $stats_file_age20[$dd_counta20], $host20_engine[$dd_counta20], $host20_date[$dd_counta20], $pong_hits_4_jesus20[$dd_counta20]) = explode("|", $stats_file_reads20[$dd_counta20]);
					$host20_engine[$dd_counta20] = replace_code($host20_engine[$dd_counta20]);
				}
				echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>".$other_ch_nt_lll.":</b></center></td></tr>\r\n");
				foreach ($stats_file_host20 as $hosted20) {
					if ($hosted20 != null) {
						$dd_countb20--;
						$now20 = $abcdef - $stats_file_age20[$dd_countb20];
						$now_hour = $now20 / 3600;
						$now_hour = floor($now_hour);
						if ($now20 - ($now_hour * 3600) >= 0) {
							$now_minute_handle = $now20 - ($now_hour * 3600);
						}
						$now_minute = $now_minute_handle / 60;
						$now_minute = floor($now_minute);
						if ($now_minute_handle - ($now_minute * 60) >= 0) {
							$now_second = $now_minute_handle - ($now_minute * 60);
						}
						$webfront_livetme6 = $now_hour.":".$now_minute.":".$now_second;
						$pong_hits_4_jesus20[$dd_countb20] = replace_ping_code($pong_hits_4_jesus20[$dd_countb20]);
						color_me_well();
						echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted20."\">".$hosted20."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme6."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus20[$dd_countb20]."</td><td bgcolor=\"".$colorama."\">".$host20_engine[$dd_countb20]."</td><td bgcolor=\"".$colorama."\">".$host20_date[$dd_countb20]."</td></tr>\r\n");
					}
				}
				$dd_counta20 = count($stats_file_reads20);
				while ($dd_counta20 >= 0) {
					$dd_counta20--;
					$stats_file_host20[$dd_counta20] = false;
					$stats_file_age20[$dd_counta20] = false;
					$host20_engine[$dd_counta20] = false;
					$host20_date[$dd_counta20] = false;
					$pong_hits_4_jesus20[$dd_counta20] = false;
				}
			}
		}
?>
									</table>
									<br />
<?php
		if ($g1_active == true) {
?>
									<center>
										<label for="urladd">Add A Gnutella Cache:</label>
										<form method="post" action="">
											<input name="urladd" type="text" id="urladd" />
											<input name="urladder" id="urladder" type="submit" value="Add A G1 Cache" />
										</form>
									</center>
<?php
		}
		if ($g2_active == true) {
?>
									<center>
										<label for="urladd2">Add A Gnutella2 Cache:</label>
										<form method="post" action="">
											<input name="urladd2" type="text" id="urladd2" />
											<input name="urladder2" id="urladder2" type="submit" value="Add A G2 Cache" />
										</form>
									</center>
<?php
		}
		if ($kad_active == true) {
?>
									<center>
										<label for="urladd3">Add A Kad Cache:</label>
										<form method="post" action="">
											<input name="urladd3" type="text" id="urladd3" />
											<input name="urladder3" id="urladder3" type="submit" value="Add A Kad Cache" />
										</form>
									</center>
<?php
		}
		if ($other_nets_callout == "other-nets") {
			$oth_count_hhg = 4;
			foreach($other_networks as $other_ch_nt_ll) {
				echo("\t\t\t\t\t\t\t"."<center>\r\n");
				echo("\t\t\t\t\t\t\t\t"."<label for=\"urladd".$oth_count_hhg."\">Add A ".$other_ch_nt_ll." Cache:</label>\r\n");
				echo("\t\t\t\t\t\t\t\t"."<form method=\"post\" action=\"\">\r\n");
				echo("\t\t\t\t\t\t\t\t\t"."<input name=\"urladd".$oth_count_hhg."\" type=\"text\" id=\"urladd".$oth_count_hhg."\" />\r\n");
				echo("\t\t\t\t\t\t\t\t\t"."<input name=\"urladder".$oth_count_hhg."\" id=\"urladder".$oth_count_hhg."\" type=\"submit\" value=\"Add A ".$other_ch_nt_ll." Cache\" />\r\n");
				echo("\t\t\t\t\t\t\t"."</form></center>\r\n");
				$oth_count_hhg++;
			}
		}
?>
								</td>
							</tr>
						</table>
					</td>
				</tr>
<?php
	}
}
if ($display == "stats") {	//Cache Stats
	if ($stats_active == true) {
		if (file_exists("info/statistics/requests_total.dat") == false) {
			$stahhghha = fopen("info/statistics/requests_total.dat", "w");
			flock($stahhghha, LOCK_EX);
			flock($stahhghha, LOCK_UN);
			fclose($stahhghha);
		}
		$stats = fopen("info/statistics/requests_total.dat", "r+");
		flock($stats, LOCK_EX);
		$stats_total = file("info/statistics/requests_total.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		if (file_exists("info/statistics/extended_total.dat") == false) {
			$stahhghhaw = fopen("info/statistics/extended_total.dat", "w");
			flock($stahhghhaw, LOCK_EX);
			flock($stahhghhaw, LOCK_UN);
			fclose($stahhghhaw);
		}
		$stats = fopen("info/statistics/extended_total.dat", "r+");
		flock($stats, LOCK_EX);
		$stats_ext = file("info/statistics/extended_total.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		$stats_hour = stats_hour();
		$stats_update = stats_update();
		if (file_exists("info/statistics/warnings.dat") == false) {
			$stajkljkljl = fopen("info/statistics/warnings.dat", "w");
			flock($stajkljkljl, LOCK_EX);
			flock($stajkljkljl, LOCK_UN);
			fclose($stajkljkljl);
		}
		$stats = fopen("info/statistics/warnings.dat", "r+");
		flock($stats, LOCK_EX);
		$warnings_cou = file("info/statistics/warnings.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		$warnings_carry = $warnings_cou[0];
		if (file_exists("info/statistics/poison.dat") == false) {
			$stajkljkljffdd = fopen("info/statistics/poison.dat", "w");
			flock($stajkljkljffdd, LOCK_EX);
			flock($stajkljkljffdd, LOCK_UN);
			fclose($stajkljkljffdd);
		}
		if ($poisoning_active == true) {
			$stats = fopen("info/statistics/poison.dat", "r+");
			flock($stats, LOCK_EX);
			$poisoning_cou = file("info/statistics/poison.dat");
			flock($stats, LOCK_UN);
			fclose($stats);
			$poisoning_carry = $poisoning_cou[0];
		}
		else {
			$poisoning_carry = "<font color=\"red\"> OFF</font>\r\n";
		}
		if ($flood_active == true) {
			$flood_iftrue = "<font color=\"green\"> ON</font>\r\n";
		}
		else {
			$flood_iftrue = "<font color=\"red\"> OFF</font>\r\n";
		}
?>
				<tr align="left">
					<td class="color2">
						<b>Cache Stats:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#DBDBDB">
						<b>General Stats:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Hits:</u> <?php
		if(file_exists("info/statistics/spec1.dat") == false) {
			$stahkhk = fopen("info/statistics/spec1.dat", "w");
			flock($stahkhk, LOCK_EX);
			flock($stahkhk, LOCK_UN);
			fclose($stahkhk);
		}
		$stats = fopen("info/statistics/spec1.dat", "r+");
		flock($stats, LOCK_EX);
		$read1 = file("info/statistics/spec1.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		if(file_exists("info/statistics/spec2.dat") == false) {
			$stahkhka = fopen("info/statistics/spec2.dat", "w");
			flock($stahkhka, LOCK_EX);
			flock($stahkhka, LOCK_UN);
			fclose($stahkhka);
		}
		$stats = fopen("info/statistics/spec2.dat", "r+");
		flock($stats, LOCK_EX);
		$read2 = file("info/statistics/spec2.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		$hits_tota_add = $read1[0] + $read2[0];
		echo ($hits_tota_add."\r\n");
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Core Requests:</u> <?php
					if ($stats_total[0] > 0) {
						echo ($stats_total[0]."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Core Requests An Hour:</u> <?php
					if ($stats_hour > 0) {
						echo ($stats_hour."\r\n");
					}
					else {
						echo ("0");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Core Requests A Minute:</u> <?php
					if ($stats_hour > 0) {
						$per_minu_rnd = $stats_hour / 60;
						$per_minu_rnd2 = round($per_minu_rnd, 8);
						echo ($per_minu_rnd2."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Extended Requests Total:</u> <?php
					if ($stats_ext[0] > 0) {
						echo ($stats_ext[0]."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Updates An Hour:</u> <?php
					if ($stats_update > 0) {
						echo ($stats_update."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Warnings:</u> <?php
					if ($warnings_carry > 0) {
						echo ($warnings_carry."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Poisoning Prevents:</u> <?php
					if ($poisoning_carry > 0) {
						echo ("<font color=\"red\">".$poisoning_carry."</font>\r\n");
					}
					else {
						echo ("<font color=\"red\">"."0"."</font>\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Flood Protection:</u> <?php echo ($flood_iftrue."\r\n"); ?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<br />
						<p><b>Total GWC "Specification" Judgements:</b></p>
						<center>
                            <table>
                                <tr align="left">
                                    <td bgcolor="#DDDDFF">
                                        Spec. 1:
                                    </td>
                                    <td bgcolor="#DDDDFF">
                                        Spec. 2:
                                    </td>
                                </tr>
                                <tr align="left">
                                    <td bgcolor="#ECECEC"> <?php
		if (file_exists("info/statistics/spec1.dat") == false) {
			$stahkhk = fopen("info/statistics/spec1.dat", "w");
			flock($stahkhk, LOCK_EX);
			flock($stahkhk, LOCK_UN);
			fclose($stahkhk);
		}
		$stats = fopen("info/statistics/spec1.dat", "r+");
		flock($stats, LOCK_EX);
		$read1 = file("info/statistics/spec1.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		echo($read1[0]."\r\n");
?>
                                    </td>
                                    <td bgcolor="#ECECEC"> <?php
		if (file_exists("info/statistics/spec2.dat") == false) {
			$stahkh = fopen("info/statistics/spec2.dat", "w");
			flock($stahkh, LOCK_EX);
			flock($stahkh, LOCK_UN);
			fclose($stahkh);
		}
		$stats = fopen("info/statistics/spec2.dat", "r+");
		flock($stats, LOCK_EX);
		$read2 = file("info/statistics/spec2.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		echo($read2[0]."\r\n");
?>
									</td>
                                </tr>
                            </table>
                        </center>
						<br />
						<p><b>Hits Per Network:</b></p>
						<center>
                            <table>
<?php
										if ($g1_callout == "gnutella") {
?>
								<tr align="left">
									<td bgcolor="#DDDDFF">
<?php
										echo("Gnutella\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
											echo(read_net_hits('gnutella'));
?>
									</td>
                                 </tr>
<?php
										}
										if ($g2_callout == "gnutella2") {
?>
								<tr align="left">
									<td bgcolor="#DDDDFF">
<?php
											echo("Gnutella2\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
											echo(read_net_hits('gnutella2'));
?>
									</td>
                                 </tr>
<?php
										}
										if ($kad_callout == "kad") {
?>								<tr align="left">
									<td bgcolor="#DDDDFF">

<?php
											echo("Kad\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
											echo(read_net_hits('kad'));
?>
									</td> 
                                 </tr>
<?php
										}
										if ($other_nets_callout == "other-nets") {
											foreach($other_networks as $other_net_known) {
												$other_net_known = strtolower($other_net_known);
?>								<tr align="left">
									<td bgcolor="#DDDDFF">

<?php
												echo($other_net_known."\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
												echo(read_net_hits($other_net_known));
?>
									</td> 
                                 </tr>
<?php
											}
										}
?>
                            </table>
                        </center>
						<br />
						<p><b>Per-Client Hits:</b></p>
						<table>
<?php
		if (file_exists("info/statistics/client_req.dat") == false) {
			$stahkhjj = fopen("info/statistics/client_req.dat", "x");
			flock($stahkhjj, LOCK_EX);
			flock($stahkhjj, LOCK_UN);
			fclose($stahkhjj);
		}
		echo(read_clients($throttled_stats_clients));
?>
						</table>
					</td>
				</tr>
<?php
		}
	}
if ($display == "support") {	//Network Info
?>
				<tr align="left">
					<td class="color2">
						<b>Support:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<b>GWC References:</b>
						<br />
						GWC spec. 1 reference: <a href="http://gnucleus.sourceforge.net/gwebcache/specs.html">Click Here</a><br />
						GWC spec. 2 reference: <a href="http://gnucleus.sourceforge.net/gwebcache/newgwc.html">Click Here</a><br />
						<br />
						<b>GWC Trackers:</b>
						<br />
						The Jonatkins Gnutella Scanner: <a href="http://gcachescan.jonatkins.com/">Click Here</a><br />
						The WURM Multi-Network Scanner: <a href="http://kevogod.trillinux.org/">Click Here</a><br />
						<br />
						<b>Beacon Cache:</b>
						<br />
						Project Page: <a href="http://sourceforge.net/projects/beaconcache/">Click Here</a>
					</td>
				</tr>
<?php
}
?>
				<tr align="left">
					<td class="color1">
						<font color="#444444"><b>Powered by <a href="http://sourceforge.net/projects/beaconcache/" class="nulled">Beacon Cache</a></b></font>
					</td>
				</tr>
			</table>
		</div>
	</body>
</html>
<!--End XHTML Sequence-->
<?php
}
/////////////////////////////////////////////////
?>