<?php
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
?>