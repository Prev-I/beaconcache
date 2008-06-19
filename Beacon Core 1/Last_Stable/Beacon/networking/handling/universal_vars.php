<?php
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
?>