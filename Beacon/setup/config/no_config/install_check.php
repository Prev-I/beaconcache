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
if (empty($xio_scan) == false) {
	$master_value_array = explode ("|", $xio_scan);
	$cacheaddress_settings = $master_value_array[0];
	$g1_settings = $master_value_array[1];
	$g2_settings = $master_value_array[2];
	$thread_settings = $master_value_array[3];
	$timeout_settings = $master_value_array[4];
	$poisoning_settings = $master_value_array[5];
	$flood_settings = $master_value_array[6];
	$retries_allowed_settings = $master_value_array[7];
	$port_nonstandard_settings = $master_value_array[8];
	$fsockopen_settings = $master_value_array[9];
	$limit_g1_hosts_settings = $master_value_array[10];
	$limit_g1_urls_settings = $master_value_array[11];
	$limit_g2_hosts_settings = $master_value_array[12];
	$limit_g2_urls_settings = $master_value_array[13];
	$expire_hosts_settings = $master_value_array[14];
	$expire_urls_settings = $master_value_array[15];
	$limit_ip_list_settings = $master_value_array[16];
	$limit_cache_list_settings = $master_value_array[17];
	$limit_host_list_settings = $master_value_array[18];
	$limit_others_settings = $master_value_array[19];
	$ovr_settings = $master_value_array[20];
	$web_front_settings = $master_value_array[21];
	$stats_settings = $master_value_array[22];
	$personal_settings = $master_value_array[23];
	$nickname_settings = $master_value_array[24];
	$site_settings = $master_value_array[25];
}
?>