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
$poroto = explode("|", $xio_scan);
$poroto_counter = count($poroto);
for ($poroto_counter2 = 0; $poroto_counter2 <= $poroto_counter; $poroto_counter2++) {
	list($listerj[$poroto_counter2]) = $poroto[$poroto_counter2];
}
$cacheaddress_settings = $listerj[0];
$g1_settings = $listerj[1];
$g2_settings = $listerj[2];
$thread_settings = $listerj[3];
$timeout_settings = $listerj[4];
$poisoning_settings = $listerj[5];
$flood_settings = $listerj[6];
$retries_allowed_settings = $listerj[7];
$port_nonstandard_settings = $listerj[8];
$fsockopen_settings = $listerj[9];
$limit_g1_hosts_settings = $listerj[10];
$limit_g1_urls_settings = $listerj[11];
$limit_g2_hosts_settings = $listerj[12];
$limit_g2_urls_settings = $listerj[13];
$expire_hosts_settings = $listerj[14];
$expire_urls_settings = $listerj[15];
$limit_ip_list_settings = $listerj[16];
$limit_cache_list_settings = $listerj[17];
$limit_host_list_settings = $listerj[18];
$limit_others_settings = $listerj[19];
$ovr_settings = $listerj[20];
$web_front_settings = $listerj[21];
$stats_settings = $listerj[22];
$personal_settings = $listerj[23];
$nickname_settings = $listerj[24];
$site_settings = $listerj[25];
}
?>