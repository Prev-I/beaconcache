<?php
////////###########################
////////This script checks the values in the settings.php file.
////////###########################
////////Cache Address:
$cacheaddress_settings = CACHE_ADDRESS;
if ($cacheaddress_settings == false || $cacheaddress_settings == "http://") {
	$cacheaddress = false;
	}
else {
	$cacheaddress = $cacheaddress_settings;
	}
////////###Network Variables Check:
////////Networks Check:
//Gnutella:
$g1_settings = GNUTELLA;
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
$g2_settings = GNUTELLA2;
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
////////UDP Check:
$udp_settings = UDP;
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
$timeout_settings = TIMEOUT;
if ($timeout_settings == false || $timeout_settings > 55) {
	$timeout_time = 30;
}
else {
	$timeout_time = $timeout_settings;
}
////////Poisoning Check:
$poisoning_settings = POISONING;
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
$flood_settings = FLOOD;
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
////////Flood Check:
$port_nonstandard_settings = OTHER_PORTS;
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
////////Number Of Connects An Hour Allowed:
$retries_allowed_settings = CONNECTS_ALLOWED;
if ($retries_allowed_settings >= 1 && $retries_allowed_settings <= 30) {
$retries_allowed = $retries_allowed_settings;
}
else {
$retries_allowed = "25";
}
////////Number Of G1 Hosts Out Check:
$limit_g1_hosts_settings = LIMIT_G1_HOSTS;
if ($limit_g1_hosts_settings >= 1 && $limit_g1_hosts_settings <= 100) {
$limit_g1_hosts_num = $limit_g1_hosts_settings;
}
else {
$limit_g1_hosts_num = "25";
}
////////Number Of G1 URLs Out Check:
$limit_g1_urls_settings = LIMIT_G1_URLS;
if ($limit_g1_urls_settings >= 1 && $limit_g1_urls_settings <= 50) {
$limit_g1_urls_num = $limit_g1_urls_settings;
}
else {
$limit_g1_urls_num = "10";
}
////////Number Of G2 Hosts Out Check:
$limit_g2_hosts_settings = LIMIT_G2_HOSTS;
if ($limit_g2_hosts_settings >= 1 && $limit_g2_hosts_settings <= 100) {
$limit_g2_hosts_num = $limit_g2_hosts_settings;
}
else {
$limit_g2_hosts_num = "25";
}
////////Number Of G2 URLs Out Check:
$limit_g2_urls_settings = LIMIT_G2_URLS;
if ($limit_g2_urls_settings >= 1 && $limit_g2_urls_settings <= 50) {
$limit_g2_urls_num = $limit_g2_urls_settings;
}
else {
$limit_g2_urls_num = "10";
}
////////Maximum Size Allowed For IP List
$limit_ip_list_settings = LIMIT_IP_LIST;
$hardlimit1 = $limit_ip_list_settings * 1024;
if(file_exists("tracking/store.dat") == false) {
		$xio = fopen("tracking/store.dat", "x");
		fclose($xio);
		}
if (filesize("tracking/store.dat") > $hardlimit1) {
$writeover = fopen("tracking/store.dat", "w");
fclose($writeover);
}
////////Maximum Size Allowed For Cache List
$limit_cache_list_settings = LIMIT_CACHE_LIST;
$hardlimit2 = $limit_cache_list_settings * 1024;
if(file_exists("gnutella/caches/good/store.dat") == false) {
		$iio = fopen("gnutella/caches/good/store.dat", "x");
		fclose($iio);
		}
if (filesize("gnutella/caches/good/store.dat") > $hardlimit2) {
$writeover1 = fopen("gnutella/caches/good/store.dat", "w");
fclose($writeover1);
}
if(file_exists("gnutella2/caches/good/store.dat") == false) {
		$lld = fopen("gnutella2/caches/good/store.dat", "x");
		fclose($lld);
		}
if (filesize("gnutella2/caches/good/store.dat") > $hardlimit2) {
$writeover2 = fopen("gnutella2/caches/good/store.dat", "w");
fclose($writeover2);
}
////////Maximum Size Allowed For Host List
$limit_host_list_settings = LIMIT_HOST_LIST;
$hardlimit3 = $limit_host_list_settings * 1024;
if(file_exists("gnutella/hosts/store.dat") == false) {
		$ad = fopen("gnutella/hosts/store.dat", "x");
		fclose($ad);
		}
if (filesize("gnutella/hosts/store.dat") > $hardlimit3) {
$writeover3 = fopen("gnutella/hosts/store.dat", "w");
fclose($writeover3);
}
if(file_exists("gnutella2/hosts/store.dat") == false) {
		$as = fopen("gnutella2/hosts/store.dat", "x");
		fclose($as);
		}
if (filesize("gnutella2/hosts/store.dat") > $hardlimit3) {
$writeover4 = fopen("gnutella2/hosts/store.dat", "w");
fclose($writeover4);
}
////////Maximum Size Allowed For Other Files
$limit_others_settings = LIMIT_OTHER;
$hardlimit4 = $limit_others_settings * 1024;
//Client Tracking: 
if(file_exists("info/statistics/client_req.dat") == false) {
		$acc = fopen("info/statistics/client_req.dat", "x");
		fclose($acc);
		}
if (filesize("info/statistics/client_req.dat") > $hardlimit4) {
$writeover5 = fopen("info/statistics/client_req.dat", "w");
fclose($writeover5);
}
//Requests An Hour:
if(file_exists("info/statistics/requests_hour.dat") == false) {
		$achg = fopen("info/statistics/requests_hour.dat", "x");
		fclose($achg);
		}
if (filesize("info/statistics/requests_hour.dat") > $hardlimit4) {
$writeover6 = fopen("info/statistics/requests_hour.dat", "w");
fclose($writeover6);
}
$ovr_settings = OVERRIDE;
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
////////###Log Errors Variables Check:
////////Log Major Errors.
$log_major_settings = MAJOR_ERRORS;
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
////////Log Minor Errors.
$log_minor_settings = MINOR_ERRORS;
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
////////###Extra Info Variables Check:
////////Web Front:
$web_front_settings = WEB_FRONT;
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
////////Stats Option.
$stats_settings = STATS;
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
////////Personal Info Display:
$personal_settings = PERSONAL;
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
/////Your Nickname.
$nickname_settings = NICKNAME;
if ($nickname_settings != false) {
$nickname = $nickname_settings;
}
else {
$nickname = false;
}
/////Your Site.
$site_settings = SITE;
if ($site_settings != false) {
$sitenamer = $site_settings;
}
else {
$sitenamer = false;
}
?>