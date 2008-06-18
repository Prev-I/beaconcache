<?php
//##########################
//Beacon Cache
//Copyright 2008 - The Beacon Cache Development Team 
//- Grant Galitz (Coolg1026)(Project Admin)
//- Will Erwin (Werwin)(Past Help)
//Tested on PHP 5.2.6
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
////////////////////////////Cache Name And Version:
define("CACHE_NAME",	"Beacon Cache");			//The name of this cache.
define("CACHE_VERSION",	"0.4.0.4");					//Version number of this cache.
define("CACHE_BUILD",	"");						//Is this cache alpha or beta?
define("CACHE_FULL",	CACHE_NAME." ".CACHE_VERSION."".CACHE_BUILD);	//Name And Version Number Combined
$this_cache = CACHE_NAME;							//Just The Name
$just_cache_vs = CACHE_VERSION;						//Just The Version
$cache_ver = CACHE_FULL;							//Name And Version Number
$very_short_name = "BCON";							//Vendor Code For This Cache
$gwc_php = "yes";									//To Prevent Partial Executions
/////////////////////////////////////////////////
//Error Control:
//##################
///Error Output Control:
//##################
function limit_err_beacon($errno, $errstr) {
	if ($errno <= 2) {
		//echo ("ERROR: (Run-Time Error) - (Code - ".$errno." / Response - ".$errstr.")<br />\r\n");
	}
	elseif ($errno == 4) {
		echo ("ERROR: (Compile-Time Parser Error) - (Code - ".$errno." / Response - ".$errstr.")<br />\r\n");
	}
	elseif ($errno == 16 || $errno == 32) {
		echo ("ERROR: (PHP Core Error) - (Code - ".$errno." / Response - ".$errstr.")<br />\r\n");
	}
	elseif ($errno == 64 || $errno == 128) {
		echo ("ERROR: (Compile-Time Zend Engine Error) - (Code - ".$errno." / Response - ".$errstr.")<br />\r\n");
	}
	elseif ($errno == 256 || $errno == 512) {
		echo ("ERROR: (Beacon Cache Safety Cut) - (Code - ".$errno." / Response - ".$errstr.")<br />\r\n");
	}
}
set_error_handler("limit_err_beacon");
/////////////////////////////////////////////////
//Settings:
///BEGIN SETTINGS
////////###########################
////////Type "yes" for something you want enabled.
////////Type "no" for something you don't want enabled.
////////Type file size in Kilobytes
////////###########################
/////////////////////////////////////////////////
///Cache URL:
define("CACHE_ADDRESS",		"http://");	//Cache Address (Optional).
/////////////////////////////////////////////////
///Networks To Enable:
define("GNUTELLA",			"yes");	//If "yes" this cache will handle Gnutella (G1) requests.
define("GNUTELLA2",			"yes");	//If "yes" this cache will handle Gnutella2 (G2) requests.
define("KAD",				"no");	//If "yes" this cache will handle Kademlia (KAD) requests.
/////////////////////////////////////////////////
///Client Connection Control:
define("FLOOD",				"yes");	//Should The Cache Prevent Flooding?
define("CONNECTS_ALLOWED",	"5");	//How May Connects In A Hour To Tolerate Before Blocking A Client? (If FLOOD is enabled)
define("POISONING",			"yes");	//Should The Cache Check An Incoming IP Against The IP Variable To Prevent Cache Poisoning?
define("BLOCK_VEND",		"yes");	//Should The Cache Check An Incoming Client's Vendor Code Against The Blocked Vendor Codes?
define("BLOCK_USER_AGENT",	"yes");	//Should The Cache Check An Incoming Client's User-Agent Header Against The Blocked User-Agents?
/////////////////////////////////////////////////
///Network GWCs Connect Control:
define("FSOCKOPEN",			"yes");	//Can The Cache Contact Outside Sites With the fsockopen PHP function? (Put no if URLs are not being added)
define("OTHER_PORTS",		"yes");	//Can The Cache Contact Non-Port 80 Caches? (Firewalled?)
define("TIMEOUT",			"10");	//Timeout For Connecting Out To Given GWCs.
/////////////////////////////////////////////////
///Cache Storage Control:
define("LIMIT_G1_HOSTS",	"50");	//Limit for how many hosts to store.
define("LIMIT_G1_URLS",		"30");	//Limit for how many URLs to store.
define("LIMIT_G2_HOSTS",	"40");	//Limit for how many hosts to store.
define("LIMIT_G2_URLS",		"30");	//Limit for how many URLs to store.
define("LIMIT_KAD_HOSTS",	"25");	//Limit for how many hosts to store.
define("LIMIT_KAD_URLS",	"30");	//Limit for how many URLs to store.
/////////////////////////////////////////////////
///Cache Output Limits Control:
define("OUTPUT_G1_HOSTS",	"40");	//Limit for how many hosts to read off the stored file.
define("OUTPUT_G1_URLS",	"10");	//Limit for how many URLs to read off the stored file.
define("OUTPUT_G2_HOSTS",	"25");	//Limit for how many hosts to read off the stored file.
define("OUTPUT_G2_URLS",	"10");	//Limit for how many URLs to read off the stored file.
define("OUTPUT_KAD_HOSTS",	"25");	//Limit for how many hosts to read off the stored file.
define("OUTPUT_KAD_URLS",	"10");	//Limit for how many URLs to read off the stored file.
/////////////////////////////////////////////////
///Expire  Control:
define("EXPIRE_HOSTS",		"6");	//Maximum number of hours a host can be in the cache.
define("EXPIRE_URLS",		"24");	//Maximum number of hours a URL can be in the cache.
define("EXPIRE_BAD_GWCS",	"48");	//Number of hours a URL can be blocked.
define("EXTEND_ADDS",		"72");	//Number of hours a manually added URL can be in the cache.
/////////////////////////////////////////////////
///File Size Limits Control:
define("LIMIT_IP_LIST",		"1500");//How big shall the IP tracking list be (In Kilobytes)?
define("LIMIT_CACHE_LIST",	"50");	//How big shall the cache lists be (In Kilobytes)?
define("LIMIT_HOST_LIST",	"75");	//How big shall the host lists be (In Kilobytes)?
define("LIMIT_OTHER",		"1000");//How big shall the other files not listed be (In Kilobytes)?
/////////////////////////////////////////////////
///Advanced  Control:
define("UDP",				"yes");	//If "yes" this cache will use and allow UDP packets. (*NOT YET IMPLEMENTED*)
define("OVERRIDE",			"no");	//Should the override command exist? (Variable ovr=1 for the URL) - (*Experts Only*)
define("STATS_THROTTLE",	"999");	//Throtting Per-Client Data Stats.
define("SHUFFLE_HOSTS",		"yes");	//Shuffle Output for the hosts.
define("SHUFFLE_URLS",		"yes");	//Shuffle Output for the URLs.
/////////////////////////////////////////////////
///Logging Control:
define("MAJOR_ERRORS",		"no");	//Should this cache log major errors?
define("MINOR_ERRORS",		"no");	//Should this cache log minor errors?
define("LOG_SPLIT",			"500");	//How big shall the maximum size of a log file be before splitting (In Kilobytes)?
/////////////////////////////////////////////////
///Extra Info:
define("WEB_FRONT",			"yes");	//If "yes" this cache will display the web front.
define("STATS",				"yes");	//If "yes" this cache will display statistics.
define("PERSONAL",			"yes");	//If "yes" this cache will display your personal info.
define("NICKNAME",			"");	//Write your nick here (Optional).
define("EMAIL",				"");	//Write your email address here (Optional).
define("SITE",				"");	//Write your personal website here (Optional).
////////###########################
///END SETTINGS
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
$xio_scan2 = $xio_scan[0];
flock($xio, LOCK_UN);
fclose($xio);
if (empty($xio_scan) != true) {
	//Grabbing Installer Set Variables.
	$poroto = explode("|", $xio_scan2);
	$cacheaddress_settings = $poroto[0];
	$g1_settings = $poroto[1];
	$g2_settings = $poroto[2];
	$kad_settings = $poroto[26];
	$udp_settings = $poroto[3];
	$timeout_settings = $poroto[4];
	$poisoning_settings = $poroto[5];
	$flood_settings = $poroto[6];
	$retries_allowed_settings = $poroto[7];
	$port_nonstandard_settings = $poroto[8];
	$fsockopen_settings = $poroto[9];
	$limit_g1_hosts_settings = $poroto[10];
	$limit_g1_urls_settings = $poroto[11];
	$limit_g2_hosts_settings = $poroto[12];
	$limit_g2_urls_settings = $poroto[13];
	$limit_kad_hosts_settings = $poroto[27];
	$limit_kad_urls_settings = $poroto[28];
	$expire_hosts_settings = $poroto[14];
	$expire_urls_settings = $poroto[15];
	$limit_ip_list_settings = $poroto[16];
	$limit_cache_list_settings = $poroto[17];
	$limit_host_list_settings = $poroto[18];
	$limit_other_lists_settings = $poroto[19];
	$ovr_settings = $poroto[20];
	$web_front_settings = $poroto[21];
	$stats_settings = $poroto[22];
	$personal_settings = $poroto[23];
	$nickname_settings = $poroto[24];
	$site_settings = $poroto[25];
	$log_major_settings = $poroto[29];
	$log_minor_settings = $poroto[30];
	$email_settings = $poroto[31];
	$expire_ban_gwc_settings = $poroto[32];
	$output_g1_hosts_settings = $poroto[33];
	$output_g1_urls_settings = $poroto[34];
	$output_g2_hosts_settings = $poroto[35];
	$output_g2_urls_settings = $poroto[36];
	$output_kad_hosts_settings = $poroto[37];
	$output_kad_urls_settings = $poroto[38];
	$extend_url_add = $poroto[39];
	$log_size_split = $poroto[40];
	$throttled_stats_clients = $poroto[41];
	$shuffle_hosts_settings = $poroto[42];
	$shuffle_urls_settings = $poroto[43];
	$block_vend_settings = $poroto[44];
	$block_ua_header_settings = $poroto[45];
}
/////////////////////////////////////////////////
//Beginning Settings And General File Management:
////////###########################
////////This script checks the values in the settings.php file.
////////###########################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
////////Cache Address:
if ($cacheaddress_settings == false) {
	$cacheaddress_settings = CACHE_ADDRESS;
}
if ($cacheaddress_settings == false || $cacheaddress_settings == "http://") {
	$cacheaddress = false;
}
else {
	$cacheaddress = $cacheaddress_settings;
}
////////###Network Folder Check: 
//Gnutella:
if(file_exists("gnutella") == false) {
	mkdir("gnutella");
}
if(file_exists("gnutella/hosts") == false) {
	mkdir("gnutella/hosts");
}
if(file_exists("gnutella/caches") == false) {
	mkdir("gnutella/caches");
}
if(file_exists("gnutella/caches/good") == false) {
	mkdir("gnutella/caches/good");
}
if(file_exists("gnutella/caches/bad") == false) {
	mkdir("gnutella/caches/bad");
}
//Gnutella2:
if(file_exists("gnutella2") == false) {
	mkdir("gnutella2");
}
if(file_exists("gnutella2/hosts") == false) {
	mkdir("gnutella2/hosts");
}
if(file_exists("gnutella2/caches") == false) {
	mkdir("gnutella2/caches");
}
if(file_exists("gnutella2/caches/good") == false) {
	mkdir("gnutella2/caches/good");
}
if(file_exists("gnutella2/caches/bad") == false) {
	mkdir("gnutella2/caches/bad");
}
//Kad:
if(file_exists("kad") == false) {
	mkdir("kad");
}
if(file_exists("kad/hosts") == false) {
	mkdir("kad/hosts");
}
if(file_exists("kad/caches") == false) {
	mkdir("kad/caches");
}
if(file_exists("kad/caches/good") == false) {
	mkdir("kad/caches/good");
}
if(file_exists("kad/caches/bad") == false) {
	mkdir("kad/caches/bad");
}
////////Checking For Stats Folders:
if(file_exists("info") == false) {
	mkdir("info");
}
if(file_exists("info/statistics") == false) {
	mkdir("info/statistics");
}
////////###Network Variables Check:
////////Networks Check:
//Gnutella:
if ($g1_settings == false) {
	$g1_settings = GNUTELLA;
}
$g1_settings = strtolower($g1_settings);
switch ($g1_settings) {
	case "yes":
		$g1_active = true;
		break;
	case "no":
		$g1_active = false;
		break;
	default:
		$g1_active = false;
}
//Gnutella2:
if ($g2_settings == false) {
	$g2_settings = GNUTELLA2;
}
$g2_settings = strtolower($g2_settings);
switch ($g2_settings) {
	case "yes":
		$g2_active = true;
		break;
	case "no":
		$g2_active = false;
		break;
	default:
		$g2_active = false;
}
//Kad:
if ($kad_settings == false) {
	$kad_settings = KAD;
}
$kad_settings = strtolower($kad_settings);
switch ($kad_settings) {
	case "yes":
		$kad_active = true;
		break;
	case "no":
		$kad_active = false;
		break;
	default:
		$kad_active = false;
}
////////UDP Check:
if ($udp_settings == false) {
	$udp_settings = UDP;
}
$udp_settings = strtolower($udp_settings);
switch ($udp_settings) {
	case "yes":
		$udp_active = true;
		break;
	case "no":
		$udp_active = false;
		break;
	default:
		$udp_active = false;
}
////////Timeout Check:
if ($timeout_settings == false) {
	$timeout_settings = TIMEOUT;
}
if ($timeout_settings == false || $timeout_settings > 55) {
	$timeout_time = 30;
}
else {
	$timeout_time = $timeout_settings;
}
////////Single Thread Check (Not Used Anymore):
////The Settings.php define:
//define("SINGLE_THREAD",		"yes");	//If "yes" this cache will process threads one at a time (*Enable If Corruption Occurs*) - (EX: Duplicate URLs Listed For The Same Network)
////The Single Thread Check:
/*if ($thread_settings == false) {
	$thread_settings = SINGLE_THREAD;
}
switch ($thread_settings) {
	case "yes":
		$single_thread = true;
		break;
	case "no":
		$single_thread = false;
		break;
	default:*/
		$single_thread = true;
//}
//Creating The "Shared" File... (Obsolete)
/*if(file_exists("tracking/thread_track.dat") == false) {
	$createo = fopen("tracking/thread_track.dat", "x");
	flock($createo, LOCK_EX);
	flock($createo, LOCK_UN);
	fclose($createo);
}*/
////////Poisoning Check:
if ($poisoning_settings == false) {
	$poisoning_settings = POISONING;
}
$poisoning_settings = strtolower($poisoning_settings);
switch ($poisoning_settings) {
	case "yes":
		$poisoning_active = true;
		break;
	case "no":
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
	case "yes":
		$flood_active = true;
		break;
	case "no":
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
	case "yes":
		$port_nonstandard = true;
		break;
	case "no":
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
	case "yes":
		$fsockopen_active = true;
		break;
	case "no":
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
	$retries_allowed = "25";
}
////////Vendor Code Block Check:
if ($block_vend_settings == false) {
	$block_vend_settings = BLOCK_VEND;
}
$block_vend_settings = strtolower($block_vend_settings);
switch ($block_vend_settings) {
	case "yes":
		$block_vend_active = true;
		break;
	case "no":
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
	case "yes":
		$block_ua_header_active = true;
		break;
	case "no":
		$block_ua_header_active = false;
		break;
	default:
		$block_ua_header_active = true;
}
////////Number Of G1 Hosts Out Check:
if ($limit_g1_hosts_settings == false) {
	$limit_g1_hosts_settings = LIMIT_G1_HOSTS;
}
if ($limit_g1_hosts_settings >= 1 && $limit_g1_hosts_settings <= 100) {
	$limit_g1_hosts_num = $limit_g1_hosts_settings;
}
else {
	$limit_g1_hosts_num = "25";
}
////////Number Of G1 URLs Out Check:
if ($limit_g1_urls_settings == false) {
	$limit_g1_urls_settings = LIMIT_G1_URLS;
}
if ($limit_g1_urls_settings >= 1 && $limit_g1_urls_settings <= 50) {
	$limit_g1_urls_num = $limit_g1_urls_settings;
}
else {
	$limit_g1_urls_num = "10";
}
////////Number Of G2 Hosts Out Check:
if ($limit_g2_hosts_settings == false) {
	$limit_g2_hosts_settings = LIMIT_G2_HOSTS;
}
if ($limit_g2_hosts_settings >= 1 && $limit_g2_hosts_settings <= 100) {
	$limit_g2_hosts_num = $limit_g2_hosts_settings;
}
else {
	$limit_g2_hosts_num = "25";
}
////////Number Of G2 URLs Out Check:
if ($limit_g2_urls_settings == false) {
	$limit_g2_urls_settings = LIMIT_G2_URLS;
}
if ($limit_g2_urls_settings >= 1 && $limit_g2_urls_settings <= 50) {
	$limit_g2_urls_num = $limit_g2_urls_settings;
}
else {
	$limit_g2_urls_num = "10";
}
////////Number Of Kad Hosts Out Check:
if ($limit_kad_hosts_settings == false) {
	$limit_kad_hosts_settings = LIMIT_KAD_HOSTS;
}
if ($limit_kad_hosts_settings >= 1 && $limit_kad_hosts_settings <= 100) {
	$limit_kad_hosts_num = $limit_kad_hosts_settings;
}
else {
	$limit_kad_hosts_num = "25";
}
////////Number Of Kad URLs Out Check:
if ($limit_kad_urls_settings == false) {
	$limit_kad_urls_settings = LIMIT_KAD_URLS;
}
if ($limit_kad_urls_settings >= 1 && $limit_kad_urls_settings <= 50) {
	$limit_kad_urls_num = $limit_kad_urls_settings;
}
else {
	$limit_kad_urls_num = "10";
}
////////Number Of G1 Hosts Read Out Check:
if ($output_g1_hosts_settings == false) {
	$output_g1_hosts_settings = OUTPUT_G1_HOSTS;
}
if ($output_g1_hosts_settings >= 1 && $output_g1_hosts_settings <= 100) {
	$output_g1_hosts_num = $output_g1_hosts_settings;
}
else {
	$output_g1_hosts_num = "25";
}
////////Number Of G1 URLs Out Read Check:
if ($output_g1_urls_settings == false) {
	$output_g1_urls_settings = OUTPUT_G1_URLS;
}
if ($output_g1_urls_settings >= 1 && $output_g1_urls_settings <= 50) {
	$output_g1_urls_num = $output_g1_urls_settings;
}
else {
	$output_g1_urls_num = "10";
}
////////Number Of G2 Hosts Out Read Check:
if ($output_g2_hosts_settings == false) {
	$output_g2_hosts_settings = OUTPUT_G2_HOSTS;
}
if ($output_g2_hosts_settings >= 1 && $output_g2_hosts_settings <= 100) {
	$output_g2_hosts_num = $output_g2_hosts_settings;
}
else {
	$output_g2_hosts_num = "25";
}
////////Number Of G2 URLs Out Read Check:
if ($output_g2_urls_settings == false) {
	$output_g2_urls_settings = OUTPUT_G2_URLS;
}
if ($output_g2_urls_settings >= 1 && $output_g2_urls_settings <= 50) {
	$output_g2_urls_num = $output_g2_urls_settings;
}
else {
	$output_g2_urls_num = "10";
}
////////Number Of Kad Hosts Out Read Check:
if ($output_kad_hosts_settings == false) {
	$output_kad_hosts_settings = OUTPUT_KAD_HOSTS;
}
if ($output_kad_hosts_settings >= 1 && $output_kad_hosts_settings <= 100) {
	$output_kad_hosts_num = $output_kad_hosts_settings;
}
else {
	$output_kad_hosts_num = "25";
}
////////Number Of Kad URLs Out Read Check:
if ($output_kad_urls_settings == false) {
	$output_kad_urls_settings = OUTPUT_KAD_URLS;
}
if ($output_kad_urls_settings >= 1 && $output_kad_urls_settings <= 50) {
	$output_kad_urls_num = $output_kad_urls_settings;
}
else {
	$output_kad_urls_num = "10";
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
if(file_exists("tracking/store.dat") == false) {
	$xio = fopen("tracking/store.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
///////////////
if (filesize("tracking/store.dat") > $hardlimit1) {
	$writeover = fopen("tracking/store.dat", "w");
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
if(file_exists("gnutella/caches/good/store.dat") == false) {
	$iio = fopen("gnutella/caches/good/store.dat", "x");
	flock($iio, LOCK_EX);
	flock($iio, LOCK_UN);
	fclose($iio);
}
if (filesize("gnutella/caches/good/store.dat") > $hardlimit2) {
	$writeovergf = fopen("gnutella/caches/good/store.dat", "w");
	flock($writeovergf, LOCK_EX);
	flock($writeovergf, LOCK_UN);
	fclose($writeovergf);
}
if(file_exists("gnutella2/caches/good/store.dat") == false) {
	$lld = fopen("gnutella2/caches/good/store.dat", "x");
	flock($lld, LOCK_EX);
	flock($lld, LOCK_UN);
	fclose($lld);
}
if (filesize("gnutella2/caches/good/store.dat") > $hardlimit2) {
	$writeover2 = fopen("gnutella2/caches/good/store.dat", "w");
	flock($writeover2, LOCK_EX);
	flock($writeover2, LOCK_UN);
	fclose($writeover2);
}
if(file_exists("kad/caches/good/store.dat") == false) {
	$lld = fopen("kad/caches/good/store.dat", "x");
	flock($lld, LOCK_EX);
	flock($lld, LOCK_UN);
	fclose($lld);
}
if (filesize("kad/caches/good/store.dat") > $hardlimit2) {
	$writeover2 = fopen("kad/caches/good/store.dat", "w");
	flock($writeover2, LOCK_EX);
	flock($writeover2, LOCK_UN);
	fclose($writeover2);
}

if(file_exists("gnutella/caches/bad/store.dat") == false) {
	$iiow = fopen("gnutella/caches/bad/store.dat", "x");
	flock($iiow, LOCK_EX);
	flock($iiow, LOCK_UN);
	fclose($iiow);
}
if (filesize("gnutella/caches/bad/store.dat") > $hardlimit2) {
	$writeover1ww = fopen("gnutella/caches/bad/store.dat", "w");
	flock($writeover1ww, LOCK_EX);
	flock($writeover1ww, LOCK_UN);
	fclose($writeover1ww);
}
if(file_exists("gnutella2/caches/bad/store.dat") == false) {
	$lldqq = fopen("gnutella2/caches/bad/store.dat", "x");
	flock($lldqq, LOCK_EX);
	flock($lldqq, LOCK_UN);
	fclose($lldqq);
}
if (filesize("gnutella2/caches/bad/store.dat") > $hardlimit2) {
	$writeover2xx = fopen("gnutella2/caches/bad/store.dat", "w");
	flock($writeover2xx, LOCK_EX);
	flock($writeover2xx, LOCK_UN);
	fclose($writeover2xx);
}
if(file_exists("kad/caches/bad/store.dat") == false) {
	$lldla = fopen("kad/caches/bad/store.dat", "x");
	flock($lldla, LOCK_EX);
	flock($lldla, LOCK_UN);
	fclose($lldla);
}
if (filesize("kad/caches/bad/store.dat") > $hardlimit2) {
	$writeover2kk = fopen("kad/caches/bad/store.dat", "w");
	flock($writeover2kk, LOCK_EX);
	flock($writeover2kk, LOCK_UN);
	fclose($writeover2kk);
}
////////Maximum Size Allowed For Host List
if ($limit_host_list_settings == false) {
	$limit_host_list_settings = LIMIT_HOST_LIST;
}
if ($limit_host_list_settings == false || $limit_host_list_settings < 5) {
	$limit_host_list_settings = 20;
}
$hardlimit3 = $limit_host_list_settings * 1024;
if(file_exists("gnutella/hosts/store.dat") == false) {
	$ad = fopen("gnutella/hosts/store.dat", "x");
	flock($ad, LOCK_EX);
	flock($ad, LOCK_UN);
	fclose($ad);
}
if (filesize("gnutella/hosts/store.dat") > $hardlimit3) {
	$writeover3 = fopen("gnutella/hosts/store.dat", "w");
	flock($writeover3, LOCK_EX);
	flock($writeover3, LOCK_UN);
	fclose($writeover3);
}
if(file_exists("gnutella2/hosts/store.dat") == false) {
	$as = fopen("gnutella2/hosts/store.dat", "x");
	flock($as, LOCK_EX);
	flock($as, LOCK_UN);
	fclose($as);
}
if (filesize("gnutella2/hosts/store.dat") > $hardlimit3) {
	$writeover4 = fopen("gnutella2/hosts/store.dat", "w");
	flock($writeover4, LOCK_EX);
	flock($writeover4, LOCK_UN);
	fclose($writeover4);
}
if(file_exists("kad/hosts/store.dat") == false) {
	$as = fopen("kad/hosts/store.dat", "x");
	flock($as, LOCK_EX);
	flock($as, LOCK_UN);
	fclose($as);
}
if (filesize("kad/hosts/store.dat") > $hardlimit3) {
	$writeover4 = fopen("kad/hosts/store.dat", "w");
	flock($writeover4, LOCK_EX);
	flock($writeover4, LOCK_UN);
	fclose($writeover4);
}
////////Maximum Size Allowed For Other Lists:
if ($limit_other_lists_settings == false) {
	$limit_other_lists_settings = LIMIT_OTHER;
}
if ($limit_other_lists_settings == false || $limit_other_lists_settings < 5) {
	$limit_other_lists_settings = 20;
}
$hardlimit4 = $limit_other_lists_settings * 1024;
if(file_exists("info/statistics/client_req.dat") == false) {
	$acc = fopen("info/statistics/client_req.dat", "x");
	flock($acc, LOCK_EX);
	flock($acc, LOCK_UN);
	fclose($acc);
}
///////////////
if (filesize("info/statistics/client_req.dat") > $hardlimit4) {
	$writeover5 = fopen("info/statistics/client_req.dat", "w");
	flock($writeover5, LOCK_EX);
	flock($writeover5, LOCK_UN);
	fclose($writeover5);
}
//#######Requests An Hour:
if(file_exists("info/statistics/requests_hour.dat") == false) {
	$achg = fopen("info/statistics/requests_hour.dat", "x");
	flock($achg, LOCK_EX);
	flock($achg, LOCK_UN);
	fclose($achg);
}
///////////////
if (filesize("info/statistics/requests_hour.dat") > $hardlimit4) {
	$writeover6 = fopen("info/statistics/requests_hour.dat", "w");
	flock($writeover6, LOCK_EX);
	flock($writeover6, LOCK_UN);
	fclose($writeover6);
}
//#######Updates An Hour:
if(file_exists("info/statistics/updates_hour.dat") == false) {
	$achgssa = fopen("info/statistics/updates_hour.dat", "x");
	flock($achgssa, LOCK_EX);
	flock($achgssa, LOCK_UN);
	fclose($achgssa);
}
///////////////
if (filesize("info/statistics/updates_hour.dat") > $hardlimit4) {
	$writeover7 = fopen("info/statistics/updates_hour.dat", "w");
	flock($writeover7, LOCK_EX);
	flock($writeover7, LOCK_UN);
	fclose($writeover7);
}
//####################Override When Manual:
if ($ovr_settings == false) {
	$ovr_settings = OVERRIDE;
}
$ovr_settings = strtolower($ovr_settings);
switch ($ovr_settings) {
	case "yes":
		$ovr_active = true;
		break;
	case "no":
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
	case "yes":
		$shuffle_hosts_active = true;
		break;
	case "no":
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
	case "yes":
		$shuffle_urls_active = true;
		break;
	case "no":
		$shuffle_urls_active = false;
		break;
	default:
		$shuffle_urls_active = true;
}
//####################Log Errors Variables Check:
//#######Log Major Errors.
if ($log_major_settings == false) {
	$log_major_settings = MAJOR_ERRORS;
}
$log_major_settings = strtolower($log_major_settings);
switch ($log_major_settings) {
	case "yes":
		$log_major_active = true;
		break;
	case "no":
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
	case "yes":
		$log_minor_active = true;
		break;
	case "no":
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
	case "yes":
		$web_front_active = true;
	break;
	case "no":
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
	case "yes":
		$stats_active = true;
		break;
	case "no":
		$stats_active = false;
		break;
	default:
		$stats_active = false;
}
//#######Throttle Client Tracking Limit.
if ($throttled_stats_clients == false) {
	$throttled_stats_clients = STATS_THROTTLE;
}
if ($throttled_stats_clients > 100000 || $throttled_stats_clients < 10) {
	$throttled_stats_clients = 999;
}
//#######Personal Info Display:
if ($personal_settings == false) {
	$personal_settings = PERSONAL;
}
$personal_settings = strtolower($personal_settings);
switch ($personal_settings) {
	case "yes":
		$personal_active = true;
		break;
	case "no":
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
if ($site_settings != false && $site_settings != "http://") {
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
if ($g1_active == false && $g2_active == false && $kad_active == false) {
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
/////////////////////////////////////////////////
//Grabbing URL Variables:
//########################
///Getting the variables carried in the URL:
//########################
///////////The Get Variable To Send Pongs Or Not:
function var_get() {
	$send = $_GET["get"];
	return $send;
}
///////////The Update Variable To Gain Updates Or Not:
function var_updates() {
	$receive = $_GET["update"];
	return $receive;
}
///////////The Info Variable To Give Details On The Cache:
function var_info() {
	$info_given = $_GET["info"];
	return $info_given;
}
///////////The Client Variable For The Client Name:
function var_clientkind() {
	$clientsee = $_GET["client"];
	$clientsee = remove_escapes($clientsee);
	return $clientsee;
}
///////////The Version Variable For The Client Version:
function var_versionkind() {
	$versionsee = $_GET["version"];
	$versionsee = remove_escapes($versionsee);
	return $versionsee;
}
///////////The Net Variable To Tell Which Network To Communicate With:
function var_net() {
	$connect_net = $_GET["net"];
	return $connect_net;
}
///////////The URL Variable For Caches
function var_url() {
	$url_cache_given = $_GET["url"];
	$url_cache_given = remove_escapes($url_cache_given);
	return $url_cache_given;
}
///////////The Support Variable For Cache Details
function var_support() {
	$supp_given = $_GET["support"];
	return $supp_given;
}
///////////The UHC Variable For UDP
function var_uhc() {
	$uhc_given = $_GET["uhc"];
	return $uhc_given;
}
///////////The UKHL Variable For UDP
function var_ukhl() {
	$ukhl_given = $_GET["ukhl"];
	return $ukhl_given;
}
///////////The Leaves Variable For Gnutella2 Leaf Count
function var_leaves() {
	$leaves_given = $_GET["x_leaves"];
	$leaves_given2 = $_GET["x.leaves"];
	if ($leaves_given == true) {
		$leaves_given3 = $leaves_given;
	}
	else {
		$leaves_given3 = $leaves_given2;
	}
	$leaves_given3 = remove_escapes($leaves_given3);
	return $leaves_given3;
}
///////////The IP Variable For Hosts
function var_ip() {
	$ip_client_given = $_GET["ip"];
	$ip_client_given = remove_escapes($ip_client_given);
	return $ip_client_given;
}
///////////The URL Variable For Caches
function var_url1() {
	$url1_cache_given = $_GET["url1"];
	$url1_cache_given = remove_escapes($url1_cache_given);
	return $url1_cache_given;
}
///////////The IP Variable For Hosts
function var_ip1() {
	$ip1_client_given = $_GET["ip1"];
	$ip1_client_given = remove_escapes($ip1_client_given);
	return $ip1_client_given;
}
///////////The Ping Variable For HELLO
function var_ping_first() {
	$pinger_first_given = $_GET["ping"];
	return $pinger_first_given;
}
///////////The Hostfile Variable For Hosts
function var_hostfile() {
	$hostfile_given = $_GET["hostfile"];
	return $hostfile_given;
}
///////////The URLfile Variable For URLs
function var_urlfile() {
	$urlfile_given = $_GET["urlfile"];
	return $urlfile_given;
}
///////////The GWCS Variable For URLs
function var_gwcs() {
	$gwcs_given = $_GET["gwcs"];
	return $gwcs_given;
}
///////////The BFile Variable Asking For Hosts & Urls
function var_bfile() {
	$bfile_given = $_GET["bfile"];
	return $bfile_given;
}
///////////The Statfile Variable To Gain Updates Or Not:
function var_statfile() {
	$statfile_given = $_GET["statfile"];
	return $statfile_given;
}
///////////The Multi Variable
function var_multi() {
	$multi_given = $_GET["multi"];
	return $multi_given;
}
///////////The Cache Variable
function var_cachevar() {
	$cachevar_given = $_GET["cache"];
	return $cachevar_given;
}
///////////The Data Variable
function var_data() {
	$data_given = $_GET["data"];
	return $data_given;
}
///////////The Cluster Variable
function var_cluster() {
	$cluster_given = $_GET["cluster"];
	$cluster_given = remove_escapes($cluster_given);
	return $cluster_given;
}
///////////The Compression Variable
function var_gwc_compression() {
	$compression_given = $_GET["compression"];
	return $compression_given;
}
///////////Local IP Block Over-Ride
function local_override() {
	$loc_ovr = $_GET["ovr"];
	if ($loc_ovr == "1") {
	}
	else {
		$loc_ovr = false;
	}
	return $loc_ovr;
}
///////////Skimming GET Variables Of PHP Escape Codes:
function remove_escapes($task_str) {
	$task_str = rtrim($task_str);
	$task_str = str_ireplace("\r", "", $task_str);
	$task_str = str_ireplace("\n", "", $task_str);
	$task_str = str_ireplace("\0", "", $task_str);
	$task_str = str_ireplace("\v", "", $task_str);
	$task_str = str_ireplace("\f", "", $task_str);
	$task_str = str_ireplace("\t", "", $task_str);
	$task_str = str_ireplace("|", "", $task_str);
	return $task_str;
}
/////////////////////////////////////////////////
//Loading Core GWC Functions:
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
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			$output .= "PONG ".$cache_ver."\r\n";				//PONG Beacon Cache X.X.X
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
			if ($info_field_3 == "early") {
				$output .= "You came back too early"."\r\n";	//Too Early
			}
			elseif ($info_field_3 == "rejected_ip") {			//Rejected IP (*DISABLED*)
				$output .= "Rejected IP"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {			//Rejected URL (*DISABLED*)
				$output .= "Rejected URL"."\r\n";
			}
			elseif ($info_field_3 == "already") {				//URL Already In The Cache (*DISABLED*)
				$output .= "URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {			//IP Already In The Cache (*DISABLED*)
				$output .= "IP already updated"."\r\n";
			}
		}
	}
	return $output;
}
//////////////////URLs:
function output_url_old($alt_cache) {
	if ($alt_cache == true) {
		$output = $alt_cache;									//Outputting URLs
		return $output;
	}
	else {
		return false;
	}
}
//////////////////Hosts:
function output_host_old($host) {
	if ($host == true) {
		$output = $host;										//Outputting IPs
		return $output;
	}
	else {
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
function output_info($gnutella_vs, $g1_iftrue, $g2_iftrue, $kad_iftrue, $cache_ver, $info_field_1, $info_field_2, $info_field_3) {
///Pong
	if ($info_field_1 == "pong") {
	//Version Pong
		if ($info_field_2 == "version") {
			if ($g1_iftrue == "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue != "kad") {
			$output .= "i|pong|".$cache_ver."|".$g1_iftrue."-".$g2_iftrue."\r\n";						//G1, G2,
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue != "kad") {
			$output .= "i|pong|".$cache_ver."|".$g1_iftrue."\r\n";										//G1
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue != "kad") {
			$output .= "i|pong|".$cache_ver."|".$g2_iftrue."\r\n";										//G2
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue == "kad") {
			$output .= "i|pong|".$cache_ver."|".$kad_iftrue."\r\n";										//Kad
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue == "kad") {
			$output .= "i|pong|".$cache_ver."|".$g1_iftrue."-".$g2_iftrue."-".$kad_iftrue."\r\n";		//G1, G2, Kad
			}
			elseif ($g1_iftrue == "gnutella" && $g2_iftrue != "gnutella2" && $kad_iftrue == "kad") {
			$output .= "i|pong|".$cache_ver."|".$g1_iftrue."-".$kad_iftrue."\r\n";						//G1, Kad
			}
			elseif ($g1_iftrue != "gnutella" && $g2_iftrue == "gnutella2" && $kad_iftrue == "kad") {
			$output .= "i|pong|".$cache_ver."|".$g2_iftrue."-".$kad_iftrue."\r\n";						//G2, Kad
			}
		}
	}
///Update
	elseif ($info_field_1 == "update") {
	//OK
		if ($info_field_2 == "ok") {
			if ($info_field_3 == "already") {									//URL Already In The Cache
				$output .= "i|update|"."OK"."|URL already updated"."\r\n";
			}
			elseif ($info_field_3 == "ip_already") {							//IP Already In The Cache
				$output .= "i|update|"."OK"."|IP already updated"."\r\n";
			}
			else {																//OK
				$output .= "i|update|"."OK"."\r\n";
			}
		}
		if ($info_field_2 == "ok_safe") {
			$output = "OK"."\r\n";
		}
	//WARNINGS
		elseif ($info_field_2 == "warning") {
			if ($info_field_3 == "early") {
				$output .= "i|warning|You came back too early"."\r\n";			//Too Early
			}
			elseif ($info_field_3 == "rejected_ip") {							//Rejected IP
				$output .= "i|update|warning|bad host"."\r\n";
			}
			elseif ($info_field_3 == "rejected_url") {							//Rejected URL
				$output .= "i|update|warning|bad url"."\r\n";
			}
		}
	}
	return $output;
}
//////////////////U - URLs:
function output_url($alt_cache, $age) {
	if ($alt_cache == true) {
		$output = "u|".$alt_cache;
		if ($age == true) {
			$output.= "|".$age;													//Adding The Age.
		}
		else {
			$output.= "|"."1";													//Defaults To The Age Of 1 Second If None Present.
		}
		return $output;
	}
	else {
		return false;
	}
}
//////////////////H - Hosts:
function output_host($host, $age, $cluster) {
	if ($host == true) {
		$output = "h|".$host;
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
		return false;
	}
}
//#############
///Writing to file functions
//#############
///#########################Saving The Hosts:
function host_save($gnutella_typing, $host, $host_age, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $clustering_in, $timeout_list, $engine, $date_stamp, $leafy) {
if ($timeout_list == false) {
	$timeout_list = 86400;
}
if ($host == true) {
//##############Processing Gnutella
	if ($gnutella_typing == "gnutella") {
		if(file_exists("gnutella/hosts/store.dat") == false) {
			$altcreate = fopen("gnutella/hosts/store.dat", "x");
			flock($altcreate, LOCK_EX);
			flock($altcreate, LOCK_UN);
			fclose($altcreate);
		}
		$altreader1 = fopen("gnutella/hosts/store.dat", "a");
		flock($altreader1, LOCK_EX);
		if ($clustering_in == false) {
			fwrite($altreader1, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
		}
		elseif ($clustering_in == true && $clustering_in != null) {
			fwrite($altreader1, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
		}
		flock($altreader1, LOCK_UN);
		fclose($altreader1);
	}
//##############Processing Gnutella2
	elseif ($gnutella_typing == "gnutella2") {
		if(file_exists("gnutella2/hosts/store.dat") == false) {
			$create2 = fopen("gnutella2/hosts/store.dat", "x");
			flock($create2, LOCK_EX);
			flock($create2, LOCK_UN);
			fclose($create2);
		}
		$reader2 = fopen("gnutella2/hosts/store.dat", "a");
		flock($reader2, LOCK_EX);
		if ($clustering_in == false) {
			fwrite($reader2, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
		}
		elseif ($clustering_in == true && $clustering_in != null) {
			fwrite($reader2, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
		}
		flock($reader2, LOCK_UN);
		fclose($reader2);
	}
//##############Processing Kad
	elseif ($gnutella_typing == "kad") {
		if(file_exists("kad/hosts/store.dat") == false) {
			$create2 = fopen("kad/hosts/store.dat", "x");
			flock($create2, LOCK_EX);
			flock($create2, LOCK_UN);
			fclose($create2);
		}
		$reader2 = fopen("kad/hosts/store.dat", "a");
		flock($reader2, LOCK_EX);
		if ($clustering_in == false) {
			fwrite($reader2, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
		}
		elseif ($clustering_in == true && $clustering_in != null) {
			fwrite($reader2, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
		}
		flock($reader2, LOCK_UN);
		fclose($reader2);
	}
//##############Processing Spec. 1 (Gnutella) 
//##############Not In Use By Code - First Block For Both Specs.!!!! (DISABLED)
	else {
		if(file_exists("gnutella/hosts/store.dat") == false) {
			$altcreate = fopen("gnutella/hosts/store.dat", "x");
			flock($altcreate, LOCK_EX);
			flock($altcreate, LOCK_UN);
			fclose($altcreate);
		}
		$altreader1 = fopen("gnutella/hosts/store.dat", "a");
		flock($altreader1, LOCK_EX);
		fwrite($altreader1, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
		flock($altreader1, LOCK_UN);
		fclose($altreader1);
	}
}
}
//##############
///#########################Saving The Good URLs:
//##############
function good_url_save($gnutella_typing2, $alt_cache_url, $cache_age, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $timeout_list2, $engine, $date_stamp, $pong_http_response) {
if ($timeout_list2 == false) {
	$timeout_list2 = 86400;
}
if ($alt_cache_url == true) {
//##############Processing Gnutella
	if ($gnutella_typing2 == "gnutella") {
		if(file_exists("gnutella/caches/good/store.dat") == false) {
			$create3 = fopen("gnutella/caches/good/store.dat", "x");
			flock($create3, LOCK_EX);
			flock($create3, LOCK_UN);
			fclose($create3);
		}
		$reader3 = fopen("gnutella/caches/good/store.dat", "a");
		flock($reader3, LOCK_EX);
		fwrite($reader3, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
		flock($reader3, LOCK_UN);
		fclose($reader3);
	}
//##############Processing Gnutella2
	elseif ($gnutella_typing2 == "gnutella2") {
		if(file_exists("gnutella2/caches/good/store.dat") == false) {
			$create4 = fopen("gnutella2/caches/good/store.dat", "x");
			flock($create4, LOCK_EX);
			flock($create4, LOCK_UN);
			fclose($create4);
		}
		$reader4 = fopen("gnutella2/caches/good/store.dat", "a");
		flock($reader4, LOCK_EX);
		fwrite($reader4, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
		flock($reader4, LOCK_UN);
		fclose($reader4);
	}
//##############Processing Kad
	elseif ($gnutella_typing2 == "kad") {
		if(file_exists("kad/caches/good/store.dat") == false) {
			$create4 = fopen("kad/caches/good/store.dat", "x");
			flock($create4, LOCK_EX);
			flock($create4, LOCK_UN);
			fclose($create4);
		}
		$reader4 = fopen("kad/caches/good/store.dat", "a");
		flock($reader4, LOCK_EX);
		fwrite($reader4, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
		flock($reader4, LOCK_UN);
		fclose($reader4);
	}
//##############Processing Spec. 1 (Gnutella) 
//##############Not In Use By Code - First Block For Both Specs.!!!! (DISABLED)
	else {
		if(file_exists("gnutella/caches/good/store.dat") == false) {
			$create3 = fopen("gnutella/caches/good/store.dat", "x");
			flock($create3, LOCK_EX);
			flock($create3, LOCK_UN);
			fclose($create3);
		}
		$reader3 = fopen("gnutella/caches/good/store.dat", "a");
		flock($reader3, LOCK_EX);
		fwrite($reader3, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
		flock($reader3, LOCK_UN);
		fclose($reader3);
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
			$second_point[$marker] = rtrim($second_point[$marker]);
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
	$incoming_judge = rtrim($incoming_judge);
	$age_now = rtrim($age_now);
	$incoming_full = $incoming_judge."|".$age_now."\r\n";
	fwrite($reader10, $incoming_full);
	$tracker_a = file("tracking/store.dat");
	flock($reader10, LOCK_UN);
	fclose($reader10);
	foreach($tracker_a as $full_track) {
		$full_track = rtrim($full_track);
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
	//Checking For The Listing Files
	if (file_exists("gnutella/caches/bad/store.dat") == false) {
		$creation3 = fopen("gnutella/caches/bad/store.dat", "x");
		flock($creation3, LOCK_EX);
		flock($creation3, LOCK_UN);
		fclose($creation3);
		$existed_g1 = true;
	}
	if (file_exists("gnutella2/caches/bad/store.dat") == false) {
		$creation4 = fopen("gnutella2/caches/bad/store.dat", "x");
		flock($creation4, LOCK_EX);
		flock($creation4, LOCK_UN);
		fclose($creation4);
		$existed_g2 = true;
	}
	if (file_exists("kad/caches/bad/store.dat") == false) {
		$creation5 = fopen("kad/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_kad = true;
	}
	//Bad GWC Cache Add (If Not Already There):
	if ($existed_g1 == false && $network == "gnutella") {
		$control_g1 = fopen("gnutella/caches/bad/store.dat", "r+");
		flock($control_g1, LOCK_EX);
		$obtain_g1 = file("gnutella/caches/bad/store.dat");
		flock($control_g1, LOCK_UN);
		fclose($control_g1);
		foreach ($obtain_g1 as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
		$control_g1 = fopen("gnutella/caches/bad/store.dat", "a+");
		flock($control_g1, LOCK_EX);
		$time_a = time();
		$cache_url_submit .= "|".$time_a;
		fwrite($control_g1, $cache_url_submit);
		flock($control_g1, LOCK_UN);
		fclose($control_g1);
		}
		else {
		}
	}
	if ($existed_g2 == false && $network == "gnutella2") {
		$control_g2 = fopen("gnutella2/caches/bad/store.dat", "r+");
		flock($control_g2, LOCK_EX);
		$obtain_g2 = file("gnutella2/caches/bad/store.dat");
		flock($control_g2, LOCK_UN);
		fclose($control_g2);
		foreach ($obtain_g2 as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
		$control_g2 = fopen("gnutella2/caches/bad/store.dat", "a+");
		flock($control_g2, LOCK_EX);
		$time_a = time();
		$cache_url_submit .= "|".$time_a;
		fwrite($control_g2, $cache_url_submit);
		flock($control_g2, LOCK_UN);
		fclose($control_g2);
		}
		else {
		}
	}
	if ($existed_kad == false && $network == "kad") {
		$control_kad = fopen("kad/caches/bad/store.dat", "r+");
		flock($control_kad, LOCK_EX);
		$obtain_kad = file("kad/caches/bad/store.dat");
		flock($control_kad, LOCK_UN);
		fclose($control_kad);
		foreach ($obtain_kad as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
			$control_kad = fopen("kad/caches/bad/store.dat", "a+");
			flock($control_kad, LOCK_EX);
			$time_a = time();
			$cache_url_submit .= "|".$time_a;
			fwrite($control_kad, $cache_url_submit);
			flock($control_kad, LOCK_UN);
			fclose($control_kad);
		}
	}
}
function bad_gwc_check($delete_time, $network, $cache_url_submit) {
	if ($delete_time == false) {
	$delete_time = 86400;
	}
	//Checking For The Listing Files
	if (file_exists("gnutella/caches/bad/store.dat") == false) {
		$creation3 = fopen("gnutella/caches/bad/store.dat", "x");
		flock($creation3, LOCK_EX);
		flock($creation3, LOCK_UN);
		fclose($creation3);
	}
	if (file_exists("gnutella2/caches/bad/store.dat") == false) {
		$creation4 = fopen("gnutella2/caches/bad/store.dat", "x");
		flock($creation4, LOCK_EX);
		flock($creation4, LOCK_UN);
		fclose($creation4);
	}
	if (file_exists("kad/caches/bad/store.dat") == false) {
		$creation5 = fopen("kad/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
	}
	//Scanning Given Network File:
	if (file_exists($network."/caches/bad/store.dat") == true) {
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
}
//###########
///Logging errors
//###########
/////////////////////////Logging Minor Errors:
function log_minor($log_size_split, $log_minor_active, $complaint) {
	if ($log_minor_active == true) {
		if ($log_size_split == false) {
			$log_size_split = 512000;
		}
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
		if ($log_size_split == false) {
			$log_size_split = 512000;
		}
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
//Saving client name and version:
function save_client($client, $version) {
	if ($version == false || $version == null) {
		$version = "none";
	}
	if(file_exists("info/statistics/client_req.dat") == false) {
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
		ftruncate($req_hold_gf, 0);
		for ($xasa3 = 1; $xasa3 <= $throttle; $xasa3++) {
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
				case "AMUS": {
					$amus++;
					$total++;
					break;
				}
				case "FNET": {
					$fnet++;
					$total++;
					break;
				}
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
				case "ARES": {
					$ares++;
					$total++;
					break;
				}
				case "AP2P": {
					$ap2p++;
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
				case "PGDB": {	//Just in case the format is changed for the scanner :D
					$pgdb++;
					$total++;
					break;
				}
				case "BCON": {	//Beacon Cache GWC Self-Input
					$url_submit++;
					$total++;
					break;
				}
				case "AENE": {	//Aenea GWC Scanner
					$aene++;
					$total++;
					break;
				}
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
	if ($test <= 0) {
		$test = false;				//To Kill The Ghost "0"
	}
	if ($mute <= 0) {
		$mute = false;				//To Kill The Ghost "0"
	}
	//Client Unique Requests Output Combine:
	$clientlist .= "<tr><td bgcolor=\"#AFAFCC\"><b>Total:</b></td><td bgcolor=\"#ECECEC\"> ".$total."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.limewire.com/\">Limewire</a>:</td><td bgcolor=\"#ECECEC\"> ".$lime."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://en.wikipedia.org/wiki/BearShare\">Bearshare</a>:</td><td bgcolor=\"#ECECEC\"> ".$bear."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareaza.sourceforge.net/\">Shareaza</a>:</td><td bgcolor=\"#ECECEC\"> ".$raza."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareaza.sourceforge.net/\">Shareaza Beta</a>:</td><td bgcolor=\"#ECECEC\"> ".$razb."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareazaplus.sourceforge.net/\">ShareazaPlus</a>:</td><td bgcolor=\"#ECECEC\"> ".$rzcb."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://dianlei.com/\">Dianlei</a>:</td><td bgcolor=\"#ECECEC\"> ".$dnli."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.frostwire.com/\">FrostWire</a>:</td><td bgcolor=\"#ECECEC\"> ".$snow."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.morpheus.com/\">Morpheus</a>:</td><td bgcolor=\"#ECECEC\"> ".$mrph."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.alpha-programming.co.uk/software/cocognut/\">CocoGnut</a>:</td><td bgcolor=\"#ECECEC\"> ".$coco."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.aresgold.com/\">Ares Gold</a>:</td><td bgcolor=\"#ECECEC\"> ".$gold."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.phex.org/mambo/\">Phex</a>:</td><td bgcolor=\"#ECECEC\"> ".$phex."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://en.wikipedia.org/wiki/IMesh\">iMesh</a>:</td><td bgcolor=\"#ECECEC\"> ".$mesh."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mldonkey.sourceforge.net/Main_Page\">MLDonkey</a>:</td><td bgcolor=\"#ECECEC\"> ".$mldk."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/gift/\">giFT</a>:</td><td bgcolor=\"#ECECEC\"> ".$gift."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.kiwialpha.com/\">Kiwi Alpha</a>:</td><td bgcolor=\"#ECECEC\"> ".$kiwi."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.revolutionarystuff.com/swapper/\">Swapper</a>:</td><td bgcolor=\"#ECECEC\"> ".$swap."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mynapster.sourceforge.net/\">MyNapster</a>:</td><td bgcolor=\"#ECECEC\"> ".$mnap."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mutella.sourceforge.net/\">Mutella</a>:</td><td bgcolor=\"#ECECEC\"> ".$mute."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://qtella.sourceforge.net/\">Qtella</a>:</td><td bgcolor=\"#ECECEC\"> ".$qtel."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.gnucleus.com/Gnucleus/\">Gnucleus</a>:</td><td bgcolor=\"#ECECEC\"> ".$gnuc."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.mrob.com/gnut/\">Gnut</a>:</td><td bgcolor=\"#ECECEC\"> ".$gnut."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.gnucleus.com/GnucDNA/\">GnucDNA</a>:</td><td bgcolor=\"#ECECEC\"> ".$gdna."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://jtella.sourceforge.net/\">JTella</a>:</td><td bgcolor=\"#ECECEC\"> ".$jtel."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/agio\">Adagio</a>:</td><td bgcolor=\"#ECECEC\"> ".$agio."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.hillmanminx.net/iswipe/\">iSwipe</a>:</td><td bgcolor=\"#ECECEC\"> ".$iswi."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://trustyfiles.com/\">TrustyFiles</a>:</td><td bgcolor=\"#ECECEC\"> ".$tfls."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://gtk-gnutella.sourceforge.net/en/?page=news\">GTK Gnutella</a>:</td><td bgcolor=\"#ECECEC\"> ".$gtkg."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://acqlite.sourceforge.net/\">Acqlite</a>:</td><td bgcolor=\"#ECECEC\"> ".$acql."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.acquisitionp2p.com/\">Acquisition</a>:</td><td bgcolor=\"#ECECEC\"> ".$acqx."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://aresgalaxy.sourceforge.net/\">Ares</a>:</td><td bgcolor=\"#ECECEC\"> ".$ares."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">AMUS:</td><td bgcolor=\"#ECECEC\"> ".$amus."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">FNET:</td><td bgcolor=\"#ECECEC\"> ".$fnet."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">AP2P:</td><td bgcolor=\"#ECECEC\"> ".$ap2p."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">GWCache:</td><td bgcolor=\"#ECECEC\"> ".$test."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://gcachescan.jonatkins.com/\">GWC Scan</a>:</td><td bgcolor=\"#ECECEC\"> ".$pgdb."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://crawler.trillinux.org/\">Aenea Hub Scan</a>:</td><td bgcolor=\"#ECECEC\"> ".$aene."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/beaconcache/\">Beacon Cache</a>:</td><td bgcolor=\"#ECECEC\"> ".$bcon."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">URL Submit:</td><td bgcolor=\"#ECECEC\"> ".$url_submit."</td></tr>\r\n";
	$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Unknown:</td><td bgcolor=\"#ECECEC\"> ".$unknown."</td></tr>\r\n";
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
function browser_check() {
	$name_browsed = false;
	if (isset($_SERVER["HTTP_USER_AGENT"]) == true) {
		$user_gnut_agent = $_SERVER["HTTP_USER_AGENT"];
		$user_find = stristr($user_gnut_agent, "mozilla");
		$user_find2 = stristr($user_gnut_agent, "gecko");
		$user_find3 = stristr($user_gnut_agent, "MSIE");
		$user_find4 = stristr($user_gnut_agent, "windows");
		$user_find5 = stristr($user_gnut_agent, "firefox");
		$user_find6 = stristr($user_gnut_agent, "opera");
		if ($user_find == true || $user_find2 == true || $user_find3 == true || $user_find4 == true || $user_find5 == true || $user_find6 == true) {
			$name_browsed = true;
		}
	}
	return $name_browsed;
}
$browser_decider = browser_check();
if ($browser_decider == true && $local_override == false) {
	if ($ip_inprocessing == true) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Web Browsers Not Allowed To Update An IP");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Web Browsers Not Allowed To Update An IP");
		}
	}
}
////////Client Variable Judgement:
if ($client == false && $cache_spec != "none") {
	save_warning();
	header("Content-Type: text/plain");	
	if ($cache_spec == "2") {
		log_major($log_size_split, $log_major_active, "Missing Client Name / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("i|warning|Invalid client");
	}
	elseif ($cache_spec == "1") {
		log_major($log_size_split, $log_major_active, "Missing Client Name / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid client");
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
				log_major($log_size_split, $log_major_active, "BAD URL (NON - HTTP) / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
				die("i|warning|Invalid URL");
			}
			elseif ($cache_spec == "1") {
				log_major($log_size_split, $log_major_active, "BAD URL (NON - HTTP) / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
				die("WARNING: Invalid URL");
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
			log_major($log_size_split, $log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
			die("i|warning|Invalid URL");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
			die("WARNING: Invalid URL");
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
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Invalid ip");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
		}
	}
	$ip_tested_agg = ip2long($ip_tested_agh);
	if ($ip_tested_agg == false || $ip_tested_agg == $ip_tested_agh) {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Invalid IP");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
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
/////Checking for local override:
if ($local_override == false) {
////////Blocking MUTE_net:
	list($mutenet_det, ) = explode(" ", $user_agent_super_glob);
	if ($mutenet_det != "Mutella" && $client == "MUTE") {
		save_warning();
		header("Content-Type: text/plain");	
		if ($cache_spec == "2") {
			log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_super_glob);
			die("i|warning|Not a MWebCache");
		}
		elseif ($cache_spec == "1") {
			log_major($log_size_split, $log_major_active, "MUTE_net Client Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / USER-AGENT: ".$user_agent_super_glob);
			die("WARNING: Not a MWebCache");
		}
	}
/////////////////
//////////////////////////////////////////////////////////
//#######################SET Clients To Ban Here:
////////////////////////////////////////
////////##Vendor Code Ban:
////////////////////////////////////////
$clients_to_ban[] = "BEAR";
$clients_to_ban[] = "XOLO";
$clients_to_ban[] = "MESH";
////////////////////////////////////////
////////##User-Agent Header Ban:
////////////////////////////////////////
$client_useragents_to_ban[] = "etomi";
$client_useragents_to_ban[] = "Shareaza PRO";
$client_useragents_to_ban[] = "360Share";
$client_useragents_to_ban[] = "WinMX";
$client_useragents_to_ban[] = "Bearshare MP3";
$client_useragents_to_ban[] = "MP3Rocket";
$client_useragents_to_ban[] = "dianlei";
//////////////////////////////////////////////////////////
/////////////////
$banned_client_connected = false;	//Initializing Variable
////////Blocking Bad User-Agents:
	if($block_ua_header_active == true) {
		foreach ($client_useragents_to_ban as $banned_themaa) {
			if (stristr($user_agent_super_glob, $banned_themaa) == true) {
				$banned_client_connected = true;
			}
		}
	}
////////Blocking Bad Vendor Codes:
	if ($block_vend_active == true) {
		$which_client_ban = strtoupper($client);
		foreach ($clients_to_ban as $banning_some_ass) {
			$banned_dete = stristr($which_client_ban, $banning_some_ass);
			if($banned_dete == true) {
				$banned_client_connected = true;
			}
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
////////Hostfile and Urlfile Override For Spec. 2
if ($cache_spec == "2") {
	if ($hostfile == true || $urlfile == true) {
		if ($do_request == true) {
			$hostfile = false;
			$urlfile = false;
			$do_request = true;
		}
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
/////////////////////////////////////////////////
//Header Group:
//########
///Header Group
//########
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($cache_spec == "1" || $cache_spec == "2") {
header("Content-Type: text/plain");									//"To be read as-is"
if($_SERVER["HTTP_X_FORWARDED_FOR"] == true) {						//The Incoming IP Read Back
	header("X-Remote-IP: ".$_SERVER["HTTP_X_FORWARDED_FOR"]);
}
else {
	header("X-Remote-IP: ".$incoming_ip);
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
}
//####If Client IS Flooding:
if ($flood_active == true) {
	if ($ip_track_1 == $incoming_ip && $local_override == false && $cache_spec != "none") {
		if ($cache_spec == "2") {
			save_warning();
			log_major($log_size_split, $log_major_active, "Flooding Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info("", "", "", "", "", "update", "warning", "early"));
		}
		elseif ($cache_spec == "1") {
			save_warning();
			log_major($log_size_split, $log_major_active, "Flooding Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old("", "", "", "update", "warning", "early"));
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
//Filtering some bad IP updates out:
if ($local_override == false) {
//IP Blocklist for the cache when "over-ride" hasn't been activated.
//Specific:
$ip_block_list[0] = "0.0.0.0";
$ip_block_list[1] = "127.0.0.1";
$ip_block_list[2] = "255.255.255.255";
//Almost Specific (11 Characters):
$ip_block_list_oip[0] = "223.255.255";
//Almost Specific (10 Characters):
/////Spammed Beacon Cache with these:
$ip_block_list_[0] = "38.107.160";
$ip_block_list_[1] = "38.107.161";
$ip_block_list_[2] = "38.107.162";
$ip_block_list_[3] = "38.107.163";
//Almost Specific (9 Characters):
/////Spammed Beacon Cache with these:
$ip_block_list__[0] = "72.172.87";
$ip_block_list__[1] = "72.172.88";
$ip_block_list__[2] = "72.172.89";
$ip_block_list__[3] = "72.172.90";
$ip_block_list__[4] = "72.172.91";
//Almost Specific (8 Characters):
$ip_block_list_v[0] = "0.0.0.00";
//Less Specific (7 Characters):
$ip_block_list_vague[0] = "192.168";
$ip_block_list_vague[1] = "169.254";
$ip_block_list_vague[2] = "191.255";
//Less Specific (6 Characters):
$ip_block_list_vague_1[0] = "198.18";
//Less Specific (5 Characters):
$ip_block_list_vague_2[0] = "172.16";
//Less Specific (4 Characters):
$ip_block_list_vague_3[0] = "192.";
//Less Specific (3 Characters):
$ip_block_list_vague_4[0] = "0.0";
$ip_block_list_vague_4[1] = "10.";
$ip_block_list_vague_4[2] = "14.";
	$ip_inprocessing_cutout_pre = explode(":", $ip_inprocessing);
	$ip_inprocessing_cutout = $ip_inprocessing_cutout_pre[0];
//Starting IP Filtration:
//All Four Parts Of IP:
	foreach ($ip_block_list as $block1)	{
		if ($ip_inprocessing_cutout == $block1) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block1) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(11 Digits):
	foreach ($ip_block_list_oip as $block_ioup)	{
		if (substr($ip_inprocessing_cutout, 0, 11) == $block_ioup || $incoming_ip == $block_ioup) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block_ioup) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(10 Digits):
	foreach ($ip_block_list_ as $block_) {
		if (substr($ip_inprocessing_cutout, 0, 10) == $block_ || $incoming_ip == $block_) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block_) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(9 Digits):
	foreach ($ip_block_list__ as $block__)	{
		if (substr($ip_inprocessing_cutout, 0, 9) == $block__ || $incoming_ip == $block__) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block__) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(8 Digits):
	foreach ($ip_block_list_v as $block_vv)	{
		if (substr($ip_inprocessing_cutout, 0, 8) == $block_vv || $incoming_ip == $block_vv) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block_vv) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(7 Digits):
	foreach ($ip_block_list_vague as $block2)	{
		if (substr($ip_inprocessing_cutout, 0, 7) == $block2 || $incoming_ip == $block2) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block2) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(6 Digits):
	foreach ($ip_block_list_vague_1 as $block3)	{
		if (substr($ip_inprocessing_cutout, 0, 6) == $block3 || $incoming_ip == $block3) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block3) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(5 Digits):
	foreach ($ip_block_list_vague_2 as $block4)	{
		if (substr($ip_inprocessing_cutout, 0, 5) == $block4 || $incoming_ip == $block4) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block4) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(4 Digits):
	foreach ($ip_block_list_vague_3 as $block5)	{
		if (substr($ip_inprocessing_cutout, 0, 4) == $block5 || $incoming_ip == $block5) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block5) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(3 Digits):
	foreach ($ip_block_list_vague_4 as $block6)	{
		if (substr($ip_inprocessing_cutout, 0, 3) == $block6) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block6) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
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
function control_ip($which_net, $g1_max_host_size, $g2_max_host_size, $kad_max_host_size, $expire_host) {
if ($expire_host == false) {
	$expire_host = 86400;
}
//Making sure files exist...
	if(file_exists("gnutella/hosts/store.dat") == false) {
		$altcreate = fopen("gnutella/hosts/store.dat", "x");
		flock($altcreate, LOCK_EX);
		flock($altcreate, LOCK_UN);
		fclose($altcreate);
		$escape = 1;
	}
	if(file_exists("gnutella2/hosts/store.dat") == false) {
		$altcreate2 = fopen("gnutella2/hosts/store.dat", "x");
		flock($altcreate2, LOCK_EX);
		flock($altcreate2, LOCK_UN);
		fclose($altcreate2);
		$escape = 1;
	}
	if(file_exists("kad/hosts/store.dat") == false) {
		$altcreate2 = fopen("kad/hosts/store.dat", "x");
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
			$control_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($control_reader, LOCK_EX);
			$obtain_gnutella = file("gnutella/hosts/store.dat");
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
				if ($gnutella_counter > $g1_max_host_size) {
					$subtract_anti = $gnutella_counter - $g1_max_host_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($ager[$marker2] < $expire_host) {
						fwrite($control_reader, $second_point[$marker2]);
					}
					$marker2++;
				}
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
			}
		}
		elseif ($which_net == "gnutella2") {
			$control_reader2 = fopen("gnutella2/hosts/store.dat", "r+");
			flock($control_reader2, LOCK_EX);
			$obtain_gnutella = file("gnutella2/hosts/store.dat");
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
				if ($gnutella_counter > $g2_max_host_size) {
					$subtract_anti = $gnutella_counter - $g2_max_host_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader2, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($ager[$marker2] < $expire_host) {
						fwrite($control_reader2, $second_point[$marker2]);
					}
					$marker2++;
				}
				flock($control_reader2, LOCK_UN);
				fclose($control_reader2);
			}
		}
		elseif ($which_net == "kad") {
			$control_reader3 = fopen("kad/hosts/store.dat", "r+");
			flock($control_reader3, LOCK_EX);
			$obtain_gnutella = file("kad/hosts/store.dat");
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
				if ($gnutella_counter > $kad_max_host_size) {
					$subtract_anti = $gnutella_counter - $kad_max_host_size;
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
function control_url($which_net, $g1_max_url_size, $g2_max_url_size, $kad_max_url_size, $expire_url, $extended) {
if ($expire_url == false) {
	$expire_url = 86400;
}
//Making sure files exist...
	if(file_exists("gnutella/caches/good/store.dat") == false) {
		$altcreate = fopen("gnutella/caches/good/store.dat", "x");
		flock($altcreate, LOCK_EX);
		flock($altcreate, LOCK_UN);
		fclose($altcreate);
		$escape = 1;
	}
	if(file_exists("gnutella2/caches/good/store.dat") == false) {
		$altcreate2 = fopen("gnutella2/caches/good/store.dat", "x");
		flock($altcreate2, LOCK_EX);
		flock($altcreate2, LOCK_UN);
		fclose($altcreate2);
		$escape = 1;
	}
	if(file_exists("kad/caches/good/store.dat") == false) {
		$altcreate2 = fopen("kad/caches/good/store.dat", "x");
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
			$control_reader4 = fopen("gnutella/caches/good/store.dat", "r+");
			flock($control_reader4, LOCK_EX);
			$obtain_gnutella = file("gnutella/caches/good/store.dat");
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
				if ($gnutella_counter > $g1_max_url_size) {
					$subtract_anti = $gnutella_counter - $g1_max_url_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader4, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($engine[$marker2] == "BCON") {
						$expire_url2 = $expire_url;
						$expire_url = $extended;
					}
					if ($ager[$marker2] < $expire_url) {
						fwrite($control_reader4, $second_point[$marker2]);
					}
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader4, LOCK_UN);
				fclose($control_reader4);
			}
		}
		elseif ($which_net == "gnutella2") {
			$control_reader5 = fopen("gnutella2/caches/good/store.dat", "r+");
			flock($control_reader5, LOCK_EX);
			$obtain_gnutella = file("gnutella2/caches/good/store.dat");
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
				if ($gnutella_counter > $g2_max_url_size) {
					$subtract_anti = $gnutella_counter - $g2_max_url_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader5, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($engine[$marker2] == "BCON") {
						$expire_url2 = $expire_url;
						$expire_url = $extended;
					}
					if ($ager[$marker2] < $expire_url) {
						fwrite($control_reader5, $second_point[$marker2]);
					}
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader5, LOCK_UN);
				fclose($control_reader5);
			}
		}
		elseif ($which_net == "kad") {
			$control_reader6 = fopen("kad/caches/good/store.dat", "r+");
			flock($control_reader6, LOCK_EX);
			$obtain_gnutella = file("kad/caches/good/store.dat");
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
				if ($gnutella_counter > $kad_max_url_size) {
					$subtract_anti = $gnutella_counter - $kad_max_url_size;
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
}
//////////////Specification 1 Listings Rebuild:
if ($cache_spec == "1" && $g1_callout == "gnutella") {
	if ($hostfile == true || $ip_inprocessing == true) {
		control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
	}
	if ($urlfile == true || $cache_url_inprocessing == true) {
		control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	}
}
//////////////Specification 2 Listings Rebuild:
///Rebuild On Request:
if ($cache_spec == "2" && $do_request == true) {
	if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
		control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
		control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	}
	elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
		control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
		control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	}
	elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
		control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
		control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	}
}
///Rebuild On Update:
elseif ($cache_spec == "2" && $do_ping == true) {
	if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
		if ($ip_inprocessing == true) {
			control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
		}
		if ($cache_url_inprocessing == true) {
			control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
		}
	}
	elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
		if ($ip_inprocessing == true) {
			control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
		}
		if ($cache_url_inprocessing == true) {
			control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
		}
	}
	elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
		if ($ip_inprocessing == true) {
			control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
		}
		if ($cache_url_inprocessing == true) {
			control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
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
if ($ping == "1") {
	stats_write_extended();	//Extended Feature Requests Stats
	if ($which_gnutella == false && $cache_spec == "1" && $g1_callout == "gnutella") {
		echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
	}
	elseif ($which_gnutella == "gnutella" && $cache_spec == "2" && $g1_callout == "gnutella") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", ""));
	}
	elseif ($which_gnutella == "gnutella2" && $cache_spec == "2" && $g2_callout == "gnutella2") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", ""));
	}
	elseif ($which_gnutella == "kad" && $cache_spec == "2" && $kad_callout == "kad") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", ""));
	}
	else {
		die("ERROR: Network not supported\r\n"."i|net-not-supported\r\n");
	}
}
//#################################################################################
///Specification Processing:
//#################################################################################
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
//#############################################################################################Update:
//########################
////////////////////Gnutella Updates:
//########################
		if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
			$timer_gnutella_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("gnutella/hosts/store.dat") == false) {
					$creation1 = fopen("gnutella/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$ff_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$ff_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$ff_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$ff_count++;
					}
				}
//Checking For Duplicates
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
						$ff_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($ff_count == true) {			//Give Error
					$ip_bad = true;
				}
				if ($ff_count == false && $ip_inprocessing == true) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_g1_ip.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g1_ip.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g1_ip.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					for ($double_check22 = $limit_g1_hosts_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
						list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($double_che_ipper[$double_check22] == $double_cip) {
							$skipperago = true;
						}
						else {
							$skipperago = false;
						}
					}
					if ($skipperago == false) {
						host_save($which_gnutella, $ip_inprocessing, $timer_gnutella_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", ""));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already"));
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					save_warning();
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip"));
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					save_warning();
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip"));
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					save_warning();
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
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
					$last_dot = strripos($cache_url_arr[1], ".");
					$last_slash = strripos($cache_url_arr[1], "/");
					$last_questionmark = strripos($cache_url_arr[1], "?");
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
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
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
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "i|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "i|pong|") == true) {
								$pong_found = str_ireplace("i|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								$pong_found = substr($pong_found, 0, $breakpoint_pong);
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					$success_q3 = stristr($conngets, "|gnutella2");
					$success_q4 = stristr($conngets, "i|pong|Bazooka");
					$success_kill = stristr($conngets, "i|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = stristr($conngets, "<html");
					$bad_html2 = stristr($conngets, "<head");
					$bad_html3 = stristr($conngets, "<font");
					$bad_html4 = stristr($conngets, "<script");
					$bad_html5 = stristr($conngets, "<body");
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
					elseif ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
						$d_count++;
						$existed_alittle = true;
					}
					else {
						if ($d_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&hostfile=1&client=TEST&version=".$very_short_name."&net=gnutella";	//Adding The Ping Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$d_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($d_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$d_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
									//Could be Spec. 1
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
						if(file_exists("tracking/thread_track_g1_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g1_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g1_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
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
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_gnutella_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", ""));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already"));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//########################
////////////////////Gnutella2 Updates:
//########################
		elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
			$timer_gnutella2_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("gnutella2/hosts/store.dat") == false) {
					$creation1 = fopen("gnutella2/hosts/store.dat", "x");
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
				$control_reader = fopen("gnutella2/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella2/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_g2_hosts_num; $double_check22 >= 0; $double_check22--) {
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
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_g2_ip.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g2_ip.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g2_ip.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					for ($double_check22 = $limit_g2_hosts_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
						list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($double_che_ipper[$double_check22] == $double_cip) {
							$skipperago = true;
						}
						else {
							$skipperago = false;
						}
					}
					if ($skipperago == false) {
						host_save($which_gnutella, $ip_inprocessing, $timer_gnutella2_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", ""));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists("gnutella2/caches/good/store.dat") == false) {
					$creation6 = fopen("gnutella2/caches/good/store.dat", "x");
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen("gnutella2/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella2/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_g2_urls_num; $double_check22 >= 0; $double_check22--) {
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
					$last_dot = strripos($cache_url_arr[1], ".");
					$last_slash = strripos($cache_url_arr[1], "/");
					$last_questionmark = strripos($cache_url_arr[1], "?");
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
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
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
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=gnutella2";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
					$cacheping .= "Connection: Close"."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "i|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "i|pong|") == true) {
								$pong_found = str_ireplace("i|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								$pong_found = substr($pong_found, 0, $breakpoint_pong);
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					$success_q3 = stristr($conngets, "gnutella2");
					$success_q4 = stristr($conngets, "GhostWhiteCrab");
					$success_q5 = stristr($conngets, "GWebCache");
					$success_q6 = stristr($conngets, "CheaterCache");
					$success_q7 = stristr($conngets, "PHPGnuCacheII");
					$success_kill = stristr($conngets, "i|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = stristr($conngets, "<html");
					$bad_html2 = stristr($conngets, "<head");
					$bad_html3 = stristr($conngets, "<font");
					$bad_html4 = stristr($conngets, "<script");
					$bad_html5 = stristr($conngets, "<body");
					$blowup1 = stristr($conngets, "warning");
					$blowup2 = stristr($conngets, "error");
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "i|pong" detect...
						if ($success_q3 == false) {	
							if ($success_q4 == false && $success_q5 == false && $success_q6 == false && $success_q7 == false) {
								$c_count++;											//The Exceptioned GWCs Not Detected...
								$existed_alittle = true;
							}
							if ($success_mute == true) {							//MUTE_net detect...
								$c_count++;
								$existed_alittle = true;
							}
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&client=TEST&version=".$very_short_name."&net=gnutella2";	//Adding The Ping Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$c_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										$c_count++;
										$existed_alittle = true;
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
						if(file_exists("tracking/thread_track_g2_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g2_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g2_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_g2_urls_num; $double_check22 >= 0; $double_check22--) {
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
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_gnutella2_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", ""));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already"));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//########################
////////////////////Kad Updates:
//########################
		elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
			$timer_kad_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("kad/hosts/store.dat") == false) {
					$creation1 = fopen("kad/hosts/store.dat", "x");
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
				$control_reader = fopen("kad/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("kad/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_kad_hosts_num; $double_check22 >= 0; $double_check22--) {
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
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_kad_ip.dat") == false) {
							$achgssa = fopen("tracking/thread_track_kad_ip.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_kad_ip.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					for ($double_check22 = $limit_kad_hosts_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
						list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($double_che_ipper[$double_check22] == $double_cip) {
							$skipperago = true;
						}
						else {
							$skipperago = false;
						}
					}
					if ($skipperago == false) {
						host_save($which_gnutella, $ip_inprocessing, $timer_kad_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", ""));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists("kad/caches/good/store.dat") == false) {
					$creation6 = fopen("kad/caches/good/store.dat", "x");
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen("kad/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("kad/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_kad_urls_num; $double_check22 >= 0; $double_check22--) {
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
					$last_dot = strripos($cache_url_arr[1], ".");
					$last_slash = strripos($cache_url_arr[1], "/");
					$last_questionmark = strripos($cache_url_arr[1], "?");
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
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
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
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=kad";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
					$cacheping .= "Connection: Close"."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "i|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "i|pong|") == true) {
								$pong_found = str_ireplace("i|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								$pong_found = substr($pong_found, 0, $breakpoint_pong);
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					$success_q3 = stristr($conngets, "kad");
					$success_q4 = stristr($conngets, "i|pong|Bazooka");
					$success_kill = stristr($conngets, "i|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = stristr($conngets, "<html");
					$bad_html2 = stristr($conngets, "<head");
					$bad_html3 = stristr($conngets, "<font");
					$bad_html4 = stristr($conngets, "<script");
					$bad_html5 = stristr($conngets, "<body");
					$blowup1 = stristr($conngets, "warning");
					$blowup2 = stristr($conngets, "error");
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "i|pong" detect...
						if ($success_q3 == false || $success_q4 == true || $success_mute == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&client=TEST&version=".$very_short_name."&net=kad";	//Adding The Ping Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$c_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										$c_count++;
										$existed_alittle = true;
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
						if(file_exists("tracking/thread_track_kad_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_kad_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_kad_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_kad_urls_num; $double_check22 >= 0; $double_check22--) {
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
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_kad_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", ""));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", ""));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already"));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die("ERROR: Network not supported\r\n"."i|net-not-supported\r\n");
		}
//#############################################################################################END Updates
	}
/////////////////////////////////////////////////
	if ($do_request == true || $hostfile == true || $urlfile == true) {
		stats_write_request();	//Requests Stats
//#############################################################################################Requests:
//########################
////////////////////Gnutella Requests:
//########################
		if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
			$time_rd1 = time();
			$reader3_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader3_reader, LOCK_EX);
			$getting_hosts_g1 = file("gnutella/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_g1);
			}
			flock($reader3_reader, LOCK_UN);
			fclose($reader3_reader);
			$reader4_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader4_reader, LOCK_EX);
			$getting_caches_g1 = file("gnutella/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_g1);
			}
			flock($reader4_reader, LOCK_UN);
			fclose($reader4_reader);
			$k = count($getting_hosts_g1);
			$k_k = count($getting_caches_g1);
			while ($k >= 0) {
				list($g1_ip_hosts_read[$k], $g1_age_hosts_read[$k], $cluster_outputs[$k], , ) = explode("|", $getting_hosts_g1[$k]);
				if ($cluster_outputs[$k] == "none") {
					$cluster_outputs[$k] = false;
				}
				$g1_age_hosts_diff[$k] = $time_rd1 - $g1_age_hosts_read[$k];
				$k--;
			}
			while ($k_k >= 0) {
				list($g1_url_caches_read[$k_k], $g1_age_caches_read[$k_k], , ) = explode("|", $getting_caches_g1[$k_k]);
				$g1_age_caches_diff[$k_k] = $time_rd1 - $g1_age_caches_read[$k_k];
				$k_k--;
			}
			if ($hostfile == true || $urlfile == true) {
				if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
					for ($g = 0; $g < $output_g1_hosts_num;) {
						if ($g1_ip_hosts_read[0] == null) {
							$pong_g1_output .= "i|NO-HOSTS\r\n";
							$pong_g1_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella hosts exist!
						}
						if ($g1_ip_hosts_read[$g] == null) {
							//$g = $output_g1_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g1_ip_hosts_read[$g] != null) {
							if ($cluster_outputs[$g] == false) {
								$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], false);
							}
							elseif ($cluster_outputs[$g] == true) {
								$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], $cluster_outputs[$g]);
							}
							$pong_g1_output .= "\r\n";
						}
						$g++;
					}
				}
				if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
					for ($w = 0; $w < $output_g1_urls_num;) {
						if ($g1_url_caches_read[0] == null) {
							$pong_g1_output .= "i|NO-URL\r\n";
							$pong_g1_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella alt. caches exist!
						}
						if ($g1_url_caches_read[$w] == null) {
							//$w = $output_g1_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g1_url_caches_read[$w] != null) {
							$pong_g1_output .= output_url($g1_url_caches_read[$w], $g1_age_caches_diff[$w]);
							$pong_g1_output .= "\r\n";
						}
						$w++;
					}
				}
			}
			else {
//##############Outputting Hosts And Caches:
				for ($g = 0; $g < $output_g1_hosts_num;) {
					if ($g1_ip_hosts_read[0] == null) {
						$pong_g1_output .= "i|NO-HOSTS\r\n";
						$pong_g1_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella hosts exist!
					}
					if ($g1_ip_hosts_read[$g] == null) {
						//$g = $output_g1_hosts_num;	//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g1_ip_hosts_read[$g] != null) {
						if ($cluster_outputs[$g] == false) {
							$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], false);
						}
						elseif ($cluster_outputs[$g] == true) {
							$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], $cluster_outputs[$g]);
						}
						$pong_g1_output .= "\r\n";
					}
					$g++;
				}
				for ($w = 0; $w < $output_g1_urls_num;) {
					if ($g1_url_caches_read[0] == null) {
						$pong_g1_output .= "i|NO-URL\r\n";
						$pong_g1_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella alt. caches exist!
					}
					if ($g1_url_caches_read[$w] == null) {
						//$w = $output_g1_urls_num;		//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g1_url_caches_read[$w] != null) {
						$pong_g1_output .= output_url($g1_url_caches_read[$w], $g1_age_caches_diff[$w]);
						$pong_g1_output .= "\r\n";
					}
					$w++;
				}
			}
//##############Outputting Result:
			if ($pong_g1_output != null || $pong_g1_output == true) {
				echo ($pong_g1_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing\r\n");
			}
		}
//########################
////////////////////Gnutella2 Requests:
//########################
		elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
			$time_rd2 = time();
			$reader5_reader = fopen("gnutella2/hosts/store.dat", "r+");
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_g2 = file("gnutella2/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_g2);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen("gnutella2/hosts/store.dat", "r+");
			flock($reader6_reader, LOCK_EX);
			$getting_caches_g2 = file("gnutella2/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_g2);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_g2);
			$gh_gh = count($getting_caches_g2);
			while ($gh >= 0) {
				list($g2_ip_hosts_read[$gh], $g2_age_hosts_read[$gh], $cluster_outputs[$gh], , ) = explode("|", $getting_hosts_g2[$gh]);
				if ($cluster_outputs[$gh] == "none") {
					$cluster_outputs[$gh] = false;
				}
				$g2_age_hosts_diff[$gh] = $time_rd2 - $g2_age_hosts_read[$gh];
				$gh--;
			}
			while ($gh_gh >= 0) {
				list($g2_url_caches_read[$gh_gh], $g2_age_caches_read[$gh_gh], , ) = explode("|", $getting_caches_g2[$gh_gh]);
				$g2_age_caches_diff[$gh_gh] = $time_rd2 - $g2_age_caches_read[$gh_gh];
				$gh_gh--;
			}
			if ($hostfile == true || $urlfile == true) {
				if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
					for ($i = 0; $i < $output_g2_hosts_num;) {
						if ($g2_ip_hosts_read[0] == null) {
							$pong_g2_output .= "i|NO-HOSTS\r\n";
							$pong_g2_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella2 hosts exist!
						}
						if ($g2_ip_hosts_read[$i] == null) {
							//$i = $output_g2_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g2_ip_hosts_read[$i] != null) {
							if ($cluster_outputs[$i] == false) {
								$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], false);
							}
							elseif ($cluster_outputs[$i] == true) {
								$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], $cluster_outputs[$i]);
							}
							$pong_g2_output .= "\r\n";
						}
						$i++;
					}
				}
				if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
					for ($j = 0; $j < $output_g2_urls_num;) {
						if ($g2_url_caches_read[0] == null) {
							$pong_g2_output .= "i|NO-URL\r\n";
							$pong_g2_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella2 alt. caches exist!
						}
						if ($g2_url_caches_read[$j] == null) {
							//$j = $output_g2_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g2_url_caches_read[$j] != null) {
							$pong_g2_output .= output_url($g2_url_caches_read[$j], $g2_age_caches_diff[$j]);
							$pong_g2_output .= "\r\n";
						}
						$j++;
					}
				}
			}
			else {
//##############Outputting Hosts And Caches:
				for ($i = 0; $i < $output_g2_hosts_num;) {
					if ($g2_ip_hosts_read[0] == null) {
						$pong_g2_output .= "i|NO-HOSTS\r\n";
						$pong_g2_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella2 hosts exist!
					}
					if ($g2_ip_hosts_read[$i] == null) {
						//$i = $output_g2_hosts_num;	//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g2_ip_hosts_read[$i] != null) {
						if ($cluster_outputs[$i] == false) {
							$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], false);
						}
						elseif ($cluster_outputs[$i] == true) {
							$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], $cluster_outputs[$i]);
						}
						$pong_g2_output .= "\r\n";
					}
					$i++;
				}
				for ($j = 0; $j < $output_g2_urls_num;) {
					if ($g2_url_caches_read[0] == null) {
						$pong_g2_output .= "i|NO-URL\r\n";
						$pong_g2_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella2 alt. caches exist!
					}
					if ($g2_url_caches_read[$j] == null) {
						//$j = $output_g2_urls_num;		//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g2_url_caches_read[$j] != null) {
						$pong_g2_output .= output_url($g2_url_caches_read[$j], $g2_age_caches_diff[$j]);
						$pong_g2_output .= "\r\n";
					}
					$j++;
				}
			}
//##############Outputting Result:
			if ($pong_g2_output != null || $pong_g2_output == true) {
				echo ($pong_g2_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing");
			}
		}
//########################
////////////////////Kad Requests:
//########################
		elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
			$time_rd2 = time();
			$reader5_reader = fopen("kad/hosts/store.dat", "r+");
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_kad = file("kad/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_kad);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen("kad/hosts/store.dat", "r+");
			flock($reader6_reader, LOCK_EX);
			$getting_caches_kad = file("kad/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_kad);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_kad);
			$gh_gh = count($getting_caches_kad);
			while ($gh >= 0) {
				list($kad_ip_hosts_read[$gh], $kad_age_hosts_read[$gh], $cluster_outputs[$gh], , ) = explode("|", $getting_hosts_kad[$gh]);
				if ($cluster_outputs[$gh] == "none") {
					$cluster_outputs[$gh] = false;
				}
				$kad_age_hosts_diff[$gh] = $time_rd2 - $kad_age_hosts_read[$gh];
				$gh--;
			}
			while ($gh_gh >= 0) {
				list($kad_url_caches_read[$gh_gh], $kad_age_caches_read[$gh_gh], , ) = explode("|", $getting_caches_kad[$gh_gh]);
				$kad_age_caches_diff[$gh_gh] = $time_rd2 - $kad_age_caches_read[$gh_gh];
				$gh_gh--;
			}
			if ($hostfile == true || $urlfile == true) {
				if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
					for ($i = 0; $i < $output_kad_hosts_num;) {
						if ($kad_ip_hosts_read[0] == null) {
							$pong_kad_output .= "i|NO-HOSTS\r\n";
							$pong_kad_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No kad hosts exist!
						}
						if ($kad_ip_hosts_read[$i] == null) {
							//$i = $output_kad_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($kad_ip_hosts_read[$i] != null) {
							if ($cluster_outputs[$i] == false) {
								$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], false);
							}
							elseif ($cluster_outputs[$i] == true) {
								$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], $cluster_outputs[$i]);
							}
							$pong_kad_output .= "\r\n";
						}
						$i++;
					}
				}
				if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
					for ($j = 0; $j < $output_kad_urls_num;) {
						if ($kad_url_caches_read[0] == null) {
							$pong_kad_output .= "i|NO-URL\r\n";
							$pong_kad_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No kad alt. caches exist!
						}
						if ($kad_url_caches_read[$j] == null) {
							//$j = $output_kad_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($kad_url_caches_read[$j] != null) {
							$pong_kad_output .= output_url($kad_url_caches_read[$j], $kad_age_caches_diff[$j]);
							$pong_kad_output .= "\r\n";
						}
						$j++;
					}
				}
			}
			else {
//##############Outputting Hosts And Caches:
				for ($i = 0; $i < $output_kad_hosts_num;) {
					if ($kad_ip_hosts_read[0] == null) {
						$pong_kad_output .= "i|NO-HOSTS\r\n";
						$pong_kad_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No kad hosts exist!
					}
					if ($kad_ip_hosts_read[$i] == null) {
						//$i = $output_kad_hosts_num;	//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($kad_ip_hosts_read[$i] != null) {
						if ($cluster_outputs[$i] == false) {
							$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], false);
						}
						elseif ($cluster_outputs[$i] == true) {
							$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], $cluster_outputs[$i]);
						}
						$pong_kad_output .= "\r\n";
					}
					$i++;
				}
				for ($j = 0; $j < $output_kad_urls_num;) {
					if ($kad_url_caches_read[0] == null) {
						$pong_kad_output .= "i|NO-URL\r\n";
						$pong_kad_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No kad alt. caches exist!
					}
					if ($kad_url_caches_read[$j] == null) {
						//$j = $output_kad_urls_num;		//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($kad_url_caches_read[$j] != null) {
						$pong_kad_output .= output_url($kad_url_caches_read[$j], $kad_age_caches_diff[$j]);
						$pong_kad_output .= "\r\n";
					}
					$j++;
				}
			}
//##############Outputting Result:
			if ($pong_kad_output != null || $pong_kad_output == true) {
				echo ($pong_kad_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing");
			}
		}
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die("ERROR: Network not supported\r\n"."i|net-not-supported\r\n");
		}
//#############################################################################################END Requests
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
		echo ($stats_total[0]."\r\n".$stats_hour."\r\n".$stats_update."\r\n");	//Outputting Stats
	}
//##############Info Of Cache:
	if ($give_info == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		$info_output_detailing = "i|name|".$this_cache."\r\n";
		$info_output_detailing .= "i|ver|".$just_cache_vs."\r\n";
		$info_output_detailing .= "i|gwc-site|"."http://sourceforge.net/projects/beaconcache/"."\r\n";
		$info_output_detailing .= "i|open-source|"."1"."\r\n";
		echo($info_output_detailing);
	}
//##############Support Of Cache:
	if ($add_support == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		if ($g1_callout == true) {
			$supp_output_detailing = "i|support|".$g1_callout."\r\n";
		}
		if ($kad_callout == true) {
			$supp_output_detailing .= "i|support|".$g2_callout."\r\n";
		}
		if ($kad_callout == true) {
			$supp_output_detailing .= "i|support|".$kad_callout."\r\n";
		}
		$supp_output_detailing .= "i|compression|"."none"."\r\n";
		$supp_output_detailing .= "i|compression|"."none"."\r\n";
		if ($fsockopen_active == true) {
			$supp_output_detailing .= "i|url|"."1"."\r\n";
		}
		elseif ($fsockopen_active == false) {
			$supp_output_detailing .= "i|url|"."0"."\r\n";
		}
		$supp_output_detailing .= "i|uhc|"."0"."\r\n";
		$supp_output_detailing .= "i|ukhl|"."0"."\r\n";
		echo($supp_output_detailing);
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $do_request == false && $statfile == false && $do_ping == false && $give_info == false && $add_support == false && $ping == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "Incomplete Request / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid Format\r\n"."i|warning|Invalid Format\r\n");
	}
//WTF - Incomplete Update... :P
	elseif ($do_ping == true && $ip_inprocessing == false && $cache_url_inprocessing == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "Incomplete Update / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid Format\r\n"."i|warning|Invalid Format\r\n");
	}
}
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
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_g1_ip.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g1_ip.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g1_ip.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					for ($double_check22 = $limit_g1_hosts_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
						list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($double_che_ipper[$double_check22] == $double_cip) {
							$skipperago = true;
						}
						else {
							$skipperago = false;
						}
					}
					if ($skipperago == false) {
						host_save("gnutella", $ip_inprocessing, $timer_gnutella_host3, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, "", $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
				}
				elseif ($ip_alrd == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "ip_already"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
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
					$last_dot = strripos($cache_url_arr[1], ".");
					$last_slash = strripos($cache_url_arr[1], "/");
					$last_questionmark = strripos($cache_url_arr[1], "?");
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
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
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
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "i|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "i|pong|") == true) {
								$pong_found = str_ireplace("i|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								$pong_found = substr($pong_found, 0, $breakpoint_pong);
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					$success_q3 = stristr($conngets, "|gnutella2");
					$success_q4 = stristr($conngets, "i|pong|Bazooka");
					$success_kill = stristr($conngets, "i|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = stristr($conngets, "<html");
					$bad_html2 = stristr($conngets, "<head");
					$bad_html3 = stristr($conngets, "<font");
					$bad_html4 = stristr($conngets, "<script");
					$bad_html5 = stristr($conngets, "<body");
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
					elseif ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
						$d_count++;
						$existed_alittle = true;
					}
					else {
						if ($d_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?hostfile=1&get=1&client=TEST&version=".$very_short_name."&net=gnutella";	//Adding The Ping Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$d_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($d_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$d_count++;
										$existed_alittle = true;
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
						if(file_exists("tracking/thread_track_g1_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g1_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g1_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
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
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add("gnutella", $cache_url_inprocessing);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_url"));		Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add("gnutella", $cache_url_inprocessing);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_url"));		Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip);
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
			$k_k = count($getting_caches_g1);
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
						//echo ("ERROR: No "."gnutella"." hosts detected\r\n");	//No gnutella hosts exist!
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
					if ($g1_url_caches_read[0] == null) {
						//echo ("ERROR: No "."gnutella"." alt. caches detected\r\n");	//No gnutella alt. caches exist!
					}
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
				echo ("ERROR: nothing");
			}
//#############################################################################################END Requests
		}
	}
//Gnutella Disabled...
	else {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("ERROR: Network not supported\r\n");
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $bffile == false && $statfile == false && $ping == false) {
		if ($cache_url_inprocessing == false && $ip_inprocessing == false) {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "Incomplete Request / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die("WARNING: Invalid Format\r\n");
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
	$submitter = $_POST["urladd"];
	if ($submitter == true) {
		header("Location: http://".$this_cache_detect."?net=gnutella&client=BCON&version=".$just_cache_vs."&update=1&url=".$submitter);
		exit;
	}
	$submitter2 = $_POST["urladd2"];
	if ($submitter2 == true) {
		header("Location: http://".$this_cache_detect."?net=gnutella2&client=BCON&version=".$just_cache_vs."&update=1&url=".$submitter2);
		exit;
	}
	$submitter3 = $_POST["urladd3"];
	if ($submitter3 == true) {
		header("Location: http://".$this_cache_detect."?net=kad&client=BCON&version=".$just_cache_vs."&update=1&url=".$submitter3);
		exit;
	}
function replace_code($name) {
	//Client Name Conversion:
	$name = str_ireplace("LIME" , "<a href=\"http://limewire.com/\">LimeWire</a>", $name);
	$name = str_ireplace("BEAR" , "<a href=\"http://en.wikipedia.org/wiki/BearShare\">BearShare</a>", $name);
	$name = str_ireplace("RAZA" , "<a href=\"http://shareaza.sourceforge.net\">Shareaza</a>", $name);
	$name = str_ireplace("RAZB" , "<a href=\"http://shareaza.sourceforge.net\">Shareaza Beta</a>", $name);
	$name = str_ireplace("RZCB" , "<a href=\"http://shareazaplus.sourceforge.net/\">ShareazaPlus</a>", $name);
	$name = str_ireplace("DNLI" , "<a href=\"http://dianlei.com/\">Dianlei</a>", $name);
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
	//GWC Name Conversion:
	$name = str_ireplace("PgGWC" , "<a href=\"http://gwc.monnsta.net/\">PgGWC</a>", $name);
	$name = str_ireplace("GWebCache" , "<a href=\"http://www.gnucleus.com/gwebcache/\">GWebCache</a>", $name);
	$name = str_ireplace("PHPGnuCacheII" , "<a href=\"http://gwcii.sourceforge.net/\">PHPGnuCacheII</a>", $name);
	$name = str_ireplace("Beacon Cache" , "<a href=\"http://sourceforge.net/projects/beaconcache\">Beacon Cache</a>", $name);
	$name = str_ireplace("Bazooka" , "<a href=\"http://www.bazookanetworks.com\">Bazooka</a>", $name);
	$name = str_ireplace("Skulls" , "<a href=\"http://sourceforge.net/projects/skulls/\">Skulls</a>", $name);
	$name = str_ireplace("Cannon" , "Cannon", $name);
	//Returning Output:
	return $name;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
		if ($nickname == false) {
			$nickname = "None";
		}
		$web_stats_on = $_GET["webstats"];
		$web_supp_on = $_GET["support_2"];
		$web_network_on_host = $_GET["nethost"];
		$web_network_on_url = $_GET["neturl"];
		$web_nothing_on = $_GET["nothing"];
		if ($web_stats_on) {
			$display = "1";
		}
		elseif ($web_network_on_host) {
			$display = "2.1";
		}
		elseif ($web_network_on_url) {
			$display = "2.2";
		}
		elseif ($web_nothing_on) {
			$display = "3";
		}
		elseif ($web_supp_on) {
			$display = "4";
		}
		else {
			$display = "3";
		}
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
					<a href="?nothing=1" class="nulled">Main</a> /
					<a href="?nethost=1" class="nulled">Hosts</a> /
					<a href="?neturl=1" class="nulled">Alternative Caches</a> /
					<a href="?webstats=1" class="nulled">Cache Stats</a> /
					<a href="?support_2=1" class="nulled">Support</a>
				</td>
			</tr>
<?php
if ($display == "1") {	//Cache Stats
if ($stats_active == true) {
if(file_exists("info/statistics/requests_total.dat") == false) {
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
if(file_exists("info/statistics/extended_total.dat") == false) {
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
if(file_exists("info/statistics/warnings.dat") == false) {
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
if(file_exists("info/statistics/poison.dat") == false) {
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
					<br />
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Total Hits:</u>
<?php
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
echo($hits_tota_add);
?>

				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Total Core Requests:</u>
					<?php
					if ($stats_total[0] > 0) { echo ($stats_total[0]);
					}else{
					echo "0";
					}
					?>

				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Core Requests An Hour:</u> <?php
					if ($stats_hour > 0) { echo ($stats_hour);
					}else{
					echo "0";
					}
					?>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Extended Requests Total:</u> <?php
					if ($stats_ext[0] > 0) { echo ($stats_ext[0]);
					}else{
					echo "0";
					}
					?>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Updates An Hour:</u> <?php
					if ($stats_update > 0) { echo ($stats_update);
					}else{
					echo "0";
					}
					?>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Total Warnings:</u> <?php
					if ($warnings_carry > 0) { echo ($warnings_carry);
					}else{
					echo "0";
					}
					?>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Total Poisoning Prevents:</u> <?php
					if ($poisoning_carry > 0) {
					echo ("<font color=\"red\">".$poisoning_carry."</font>\r\n");
					}else{
					echo ("<font color=\"red\">"."0"."</font>\r\n");
					}
					?>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<u>Flood Protection:</u> <?php
					echo ($flood_iftrue);
					?>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<br />
<p><b>Total GWC "Specification" Judgements:</b></p>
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
		<td bgcolor="#ECECEC">
<?php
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
echo($read1[0]);
?>
		</td>
		<td bgcolor="#ECECEC">
<?php
if(file_exists("info/statistics/spec2.dat") == false) {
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
echo($read2[0]);
?>
		</td>
	</tr>
</table>
<br />
<p><b>Per-Client Hits:</b></p>
<table>
<?php
if(file_exists("info/statistics/client_req.dat") == false) {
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
		?>
		<?php
			if ($display == "2.1") {	//Network Info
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
if ($g1_active == true) {
	control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
	if(file_exists("gnutella/hosts/store.dat") == false) {
		$stadarwats = fopen("gnutella/hosts/store.dat", "w");
		flock($stadarwats, LOCK_EX);
		flock($stadarwats, LOCK_UN);
		fclose($stadarwats);
	}
	$stats = fopen("gnutella/hosts/store.dat", "r+");
	flock($stats, LOCK_EX);
	$stats_file_reads1 = file("gnutella/hosts/store.dat");
	flock($stats, LOCK_UN);
	fclose($stats);
	$dd_counta = count($stats_file_reads1);
	$dd_countb = $dd_counta;
	while ($dd_counta >= 0) {
		$dd_counta--;
		list($stats_file_host[$dd_counta], $stats_file_age[$dd_counta], , $host1_engine[$dd_counta], $host1_date[$dd_counta], $leavod1[$dd_counta]) = explode("|", $stats_file_reads1[$dd_counta]);
		$host1_engine[$dd_counta] = replace_code($host1_engine[$dd_counta]);
	}
	print "<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella:</b></center></td></tr>\r\n";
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
			echo("<tr align=\"left\"><td bgcolor=\"#ECECEC\"><a href=\"gnutella:host:".$hosted."\">".$hosted."</a> ".$leavod1[$dd_countb]."</td><td bgcolor=\"#ECECEC\">".$webfront_livetme."</td><td bgcolor=\"#ECECEC\">".$host1_engine[$dd_countb]."</td><td bgcolor=\"#ECECEC\">".$host1_date[$dd_countb]."</td></tr>\r\n");
		}
	}
}
if ($g2_active == true) {
	control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
	if(file_exists("gnutella2/hosts/store.dat") == false) {
		$stadarwats2 = fopen("gnutella2/hosts/store.dat", "w");
		flock($stadarwats2, LOCK_EX);
		flock($stadarwats2, LOCK_UN);
		fclose($stadarwats2);
	}
	$stats = fopen("gnutella2/hosts/store.dat", "r+");
	flock($stats, LOCK_EX);
	$stats_file_reads2 = file("gnutella2/hosts/store.dat");
	flock($stats, LOCK_UN);
	fclose($stats);
	$dd_counta1 = count($stats_file_reads2);
	$dd_countb1 = $dd_counta1;
	while ($dd_counta1 >= 0) {
		$dd_counta1--;
		list($stats_file_host2[$dd_counta1], $stats_file_age2[$dd_counta1], , $host2_engine[$dd_counta1], $host2_date[$dd_counta1], $leavod2[$dd_counta1]) = explode("|", $stats_file_reads2[$dd_counta1]);
		$host2_engine[$dd_counta1] = replace_code($host2_engine[$dd_counta1]);
	}
	print "<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella2:</b></center></td></tr>\r\n";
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
			echo("<tr align=\"left\"><td bgcolor=\"#ECECEC\"><a href=\"gnutella:host:".$hosted2."\">".$hosted2."</a> ".$leavod2[$dd_countb1]."</td><td bgcolor=\"#ECECEC\">".$webfront_livetme2."</td><td bgcolor=\"#ECECEC\">".$host2_engine[$dd_countb1]."</td><td bgcolor=\"#ECECEC\">".$host2_date[$dd_countb1]."</td></tr>\r\n");
		}
	}
}
if ($kad_active == true) {
	control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $expire_hosts_num);
	if(file_exists("kad/hosts/store.dat") == false) {
		$stadarwats2 = fopen("kad/hosts/store.dat", "w");
		flock($stadarwats2, LOCK_EX);
		flock($stadarwats2, LOCK_UN);
		fclose($stadarwats2);
	}
	$stats = fopen("kad/hosts/store.dat", "r+");
	flock($stats, LOCK_EX);
	$stats_file_reads6 = file("kad/hosts/store.dat");
	flock($stats, LOCK_UN);
	fclose($stats);
	$dd_counta6 = count($stats_file_reads6);
	$dd_countb6 = $dd_counta6;
	while ($dd_counta6 >= 0) {
		$dd_counta6--;
		list($stats_file_host6[$dd_counta6], $stats_file_age6[$dd_counta6], , $host6_engine[$dd_counta6], $host6_date[$dd_counta6], $leavod6[$dd_counta6]) = explode("|", $stats_file_reads6[$dd_counta6]);
		$host6_engine[$dd_counta6] = replace_code($host6_engine[$dd_counta6]);
	}
	print "<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Kad:</b></center></td></tr>\r\n";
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
			echo("<tr align=\"left\"><td bgcolor=\"#ECECEC\"><a href=\"kad:host:".$hosted6."\">".$hosted6."</a> ".$leavod6[$dd_countb6]."</td><td bgcolor=\"#ECECEC\">".$webfront_livetme3."</td><td bgcolor=\"#ECECEC\">".$host6_engine[$dd_countb6]."</td><td bgcolor=\"#ECECEC\">".$host6_date[$dd_countb6]."</td></tr>\r\n");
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
		?>
		<?php
			if ($display == "2.2") {	//Network Info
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
<u><b>
Cache Name:</b></u>
</td>
<td bgcolor="#DDDDFF">
<u><b>
Submission By:</b></u>
</td>
<td bgcolor="#DDDDFF">
<u><b>Date Added:</b></u>
</td>
</tr>
<?php
$abcdef = time();
if ($g1_active == true) {
	control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	if(file_exists("gnutella/caches/good/store.dat") == false) {
		$stahgfgfgfgfgfgfg = fopen("gnutella/caches/good/store.dat", "w");
		flock($stahgfgfgfgfgfgfg, LOCK_EX);
		flock($stahgfgfgfgfgfgfg, LOCK_UN);
		fclose($stahgfgfgfgfgfgfg);
	}
	$stats = fopen("gnutella/caches/good/store.dat", "r+");
	flock($stats, LOCK_EX);
	$stats_file_reads3 = file("gnutella/caches/good/store.dat");
	flock($stats, LOCK_UN);
	fclose($stats);
	$dd_counta2 = count($stats_file_reads3);
	$dd_countb2 = $dd_counta2;
	while ($dd_counta2 >= 0) {
		$dd_counta2--;
		list($stats_file_host3[$dd_counta2], $stats_file_age3[$dd_counta2], $host3_engine[$dd_counta2], $host3_date[$dd_counta2], $pong_hits_4_jesus[$dd_counta2]) = explode("|", $stats_file_reads3[$dd_counta2]);
		$host3_engine[$dd_counta2] = replace_code($host3_engine[$dd_counta2]);
	}
	print "<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella:</b></center></td></tr>\r\n";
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
			echo("<tr align=\"left\"><td bgcolor=\"#ECECEC\"><a href=\"".$hosted3."\">".$hosted3."</a></td><td bgcolor=\"#ECECEC\">".$webfront_livetme4."</td><td bgcolor=\"#ECECEC\">".$pong_hits_4_jesus[$dd_countb2]."</td><td bgcolor=\"#ECECEC\">".$host3_engine[$dd_countb2]."</td><td bgcolor=\"#ECECEC\">".$host3_date[$dd_countb2]."</td></tr>\r\n");
		}
	}
}
if ($g2_active == true) {
	control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	if(file_exists("gnutella2/caches/good/store.dat") == false) {
		$stajtttats = fopen("gnutella2/caches/good/store.dat", "w");
		flock($stajtttats, LOCK_EX);
		flock($stajtttats, LOCK_UN);
		fclose($stajtttats);
	}
	$stats = fopen("gnutella2/caches/good/store.dat", "r+");
	flock($stats, LOCK_EX);
	$stats_file_reads4 = file("gnutella2/caches/good/store.dat");
	flock($stats, LOCK_UN);
	fclose($stats);
	$dd_counta3 = count($stats_file_reads4);
	$dd_countb3 = $dd_counta3;
	while ($dd_counta3 >= 0) {
		$dd_counta3--;
		list($stats_file_host4[$dd_counta3], $stats_file_age4[$dd_counta3], $host4_engine[$dd_counta3], $host4_date[$dd_counta3], $pong_hits_4_jesus1[$dd_counta3]) = explode("|", $stats_file_reads4[$dd_counta3]);
		$host4_engine[$dd_counta3] = replace_code($host4_engine[$dd_counta3]);
	}
	print "<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella2:</b></center></td></tr>\r\n";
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
			echo("<tr align=\"left\"><td bgcolor=\"#ECECEC\"><a href=\"".$hosted4."\">".$hosted4."</a></td><td bgcolor=\"#ECECEC\">".$webfront_livetme5."</td><td bgcolor=\"#ECECEC\">".$pong_hits_4_jesus1[$dd_countb3]."</td><td bgcolor=\"#ECECEC\">".$host4_engine[$dd_countb3]."</td><td bgcolor=\"#ECECEC\">".$host4_date[$dd_countb3]."</td></tr>\r\n");
		}
	}
}
if ($kad_active == true) {
	control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $extend_url);
	if(file_exists("kad/caches/good/store.dat") == false) {
		$stajtttats = fopen("kad/caches/good/store.dat", "w");
		flock($stajtttats, LOCK_EX);
		flock($stajtttats, LOCK_UN);
		fclose($stajtttats);
	}
	$stats = fopen("kad/caches/good/store.dat", "r+");
	flock($stats, LOCK_EX);
	$stats_file_reads5 = file("kad/caches/good/store.dat");
	flock($stats, LOCK_UN);
	fclose($stats);
	$dd_counta5 = count($stats_file_reads5);
	$dd_countb5 = $dd_counta5;
	while ($dd_counta5 >= 0) {
		$dd_counta5--;
		list($stats_file_host5[$dd_counta5], $stats_file_age5[$dd_counta5], $host5_engine[$dd_counta5], $host5_date[$dd_counta5], $pong_hits_4_jesus2[$dd_counta5]) = explode("|", $stats_file_reads5[$dd_counta5]);
		$host5_engine[$dd_counta5] = replace_code($host5_engine[$dd_counta5]);
	}
	print "<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Kad:</b></center></td></tr>\r\n";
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
			echo("<tr align=\"left\"><td bgcolor=\"#ECECEC\"><a href=\"".$hosted5."\">".$hosted5."</a></td><td bgcolor=\"#ECECEC\">".$webfront_livetme6."</td><td bgcolor=\"#ECECEC\">".$pong_hits_4_jesus2[$dd_countb5]."</td><td bgcolor=\"#ECECEC\">".$host5_engine[$dd_countb5]."</td><td bgcolor=\"#ECECEC\">".$host5_date[$dd_countb5]."</td></tr>\r\n");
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
</form></center>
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
?>
</td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>
		<?php
		}
	}
		?>
			<?php
			if ($display == "3") {	//Cache Info
			?>
			<tr align="left">
				<td class="color2">
					<b>Cache Info:</b>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
<?php
if ($personal_active == true) {
	if ($nickname == true || $sitenamer == true || $email == true) {
		if ($nickname) {
			echo("<u>Maintainer:</u> ".$nickname."<br />\r\n");
		}
		if ($email) {
			echo("<u>Maintainer's Email:</u> ".$email."<br />\r\n");
		}
		if ($sitenamer) {
			echo("<u>Maintainer's Website:</u> <a href=\"".$sitenamer."\" class=\"nulled\"> Click Here</a><br />\r\n");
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
	}
}
?>
</td>
</tr>
<?php
echo ("<tr align=\"left\"><td class=\"color3\"><b>Cache Build: </b><font color=\"#FF7777\">".$cache_ver."</font></td></tr>\r\n");
print "<tr align=\"left\"><td class=\"color2\"><b>Networks Enabled: </b><font color=\"#7777FF\">\r\n";
//Detecting The Networks Enabled:
if ($g1_active == true && $g2_active == true && $kad_active != true) {
	print "Gnutella and Gnutella2";
}
elseif ($g1_active == true && $g2_active == false && $kad_active == false) {
	print "Gnutella";
}
elseif ($g1_active == false && $g2_active == true && $kad_active == false) {
	print "Gnutella2";
}
elseif ($g1_active == false && $g2_active == false && $kad_active == true) {
	print "Kad";
}
elseif ($g1_active == true && $g2_active == true && $kad_active == true) {
	print "Gnutella, Gnutella2, and Kad";
}
elseif ($g1_active == true && $g2_active == false && $kad_active == true) {
	print "Gnutella and Kad";
}
elseif ($g1_active == false && $g2_active == true && $kad_active == true) {
	print "Gnutella2 and Kad";
}
else {
	print "None :<";
}
?>
					</font>
				</td>
			</tr>
		<?php
		}
		?>
		<?php
			if ($display == "4") {	//Network Info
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
Gnutella Network: <a href="http://gcachescan.jonatkins.com/">Click Here</a><br />
Gnutella2 Network: <a href="http://kevogod.trillinux.org/">Click Here</a><br />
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
?>