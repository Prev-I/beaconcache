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
if (!empty($xio_scan) == true) {
	list($cacheaddress_settings, $g1_settings, $g2_settings, $thread_settings, $timeout_settings, $poisoning_settings,
	$flood_settings, $retries_allowed_settings, $port_nonstandard_settings, $fsockopen_settings, $limit_g1_hosts_settings,
	$limit_g1_urls_settings, $limit_g2_hosts_settings, $limit_g2_urls_settings, $expire_hosts_settings, $expire_urls_settings,
	$limit_ip_list_settings, $limit_cache_list_settings, $limit_host_list_settings, $limit_others_settings, $ovr_settings,
	$web_front_settings, $stats_settings, $personal_settings, $nickname_settings, $site_settings) = explode("|", $xio_scan);
}
?>