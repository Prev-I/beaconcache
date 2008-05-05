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
	list($cacheaddress_settings[0], $g1_settings[0], $g2_settings[0], $thread_settings[0], $timeout_settings[0], $poisoning_settings[0],
	$flood_settings[0], $retries_allowed_settings[0], $port_nonstandard_settings[0], $fsockopen_settings[0], $limit_g1_hosts_settings[0],
	$limit_g1_urls_settings[0], $limit_g2_hosts_settings[0], $limit_g2_urls_settings[0], $expire_hosts_settings[0], $expire_urls_settings[0],
	$limit_ip_list_settings[0], $limit_cache_list_settings[0], $limit_host_list_settings[0], $limit_others_settings[0], $ovr_settings[0],
	$web_front_settings[0], $stats_settings[0], $personal_settings[0], $nickname_settings[0], $site_settings) = explode("|", $xio_scan);
}
?>