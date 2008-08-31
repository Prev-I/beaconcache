<?php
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
////////Browser User-Agent Block Check:
if ($block_browser_header_settings == false) {
	$block_browser_header_settings = BLOCK_BROWSER;
}
$block_browser_header_settings = strtolower($block_browser_header_settings);
switch ($block_browser_header_settings) {
	case 'yes':
		$block_browser_header_active = true;
		break;
	case 'no':
		$block_browser_header_active = false;
		break;
	default:
		$block_browser_header_active = true;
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
?>