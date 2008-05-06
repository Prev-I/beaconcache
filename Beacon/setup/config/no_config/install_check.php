<?php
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
if (!empty($xio_scan)) {
$poroto = explode("|", $xio_scan);
	list($cacheaddress_settings1[0], $g1_settings1[0], $g2_settings1[0], $thread_settings1[0], $timeout_settings1[0], $poisoning_settings1[0],
	$flood_settings1[0], $retries_allowed_settings1[0], $port_nonstandard_settings1[0], $fsockopen_settings1[0], $limit_g1_hosts_settings1[0],
	$limit_g1_urls_settings1[0], $limit_g2_hosts_settings1[0], $limit_g2_urls_settings1[0], $expire_hosts_settings1[0], $expire_urls_settings1[0],
	$limit_ip_list_settings1[0], $limit_cache_list_settings1[0], $limit_host_list_settings1[0], $limit_others_settings1[0], $ovr_settings1[0],
	$web_front_settings1[0], $stats_settings1[0], $personal_settings1[0], $nickname_settings1[0], $site_settings1[0]) = $poroto;
$cacheaddress_settings = $cacheaddress_settings1[0];
$g1_settings = $g1_settings1[0];
$g2_settings = $g2_settings1[0];
$thread_settings = $thread_settings1[0];
$timeout_settings = $timeout_settings1[0];
$poisoning_settings = $poisoning_settings1[0];
$flood_settings = $flood_settings1[0];
$retries_allowed_settings = $retries_allowed_settings1[0];
$port_nonstandard_settings = $port_nonstandard_settings1[0];
$fsockopen_settings = $fsockopen_settings1[0];
$limit_g1_hosts_settings = $limit_g1_hosts_settings1[0];
$limit_g1_urls_settings = $limit_g1_urls_settings1[0];
$limit_g2_hosts_settings = $limit_g2_hosts_settings1[0];
$limit_g2_urls_settings = $limit_g2_urls_settings1[0];
$expire_hosts_settings = $expire_hosts_settings1[0];
$expire_urls_settings = $expire_urls_settings1[0];
$limit_ip_list_settings = $limit_ip_list_settings1[0];
$limit_cache_list_settings = $limit_cache_list_settings1[0];
$limit_host_list_settings = $limit_host_list_settings1[0];
$limit_others_settings = $limit_others_settings1[0];
$ovr_settings = $ovr_settings1[0];
$web_front_settings = $web_front_settings1[0];
$stats_settings = $stats_settings1[0];
$personal_settings = $personal_settings1[0];
$nickname_settings = $nickname_settings1[0];
$site_settings = $site_settings1[0];
}
?>