<?php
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
////////Should The Settings Page Override The Installer?
$rep_install = REPLACE_INSTALLER;
$rep_installer = strtolower($rep_install);
switch ($rep_installer) {
	case "yes":
		$rep_installer_active = true;
		break;
	case "no":
		$rep_installer_active = false;
		break;
	default:
		$rep_installer_active = false;
}
////////Conditional For The Installer Set Variables Grab:
if (empty($xio_scan) != true && $rep_installer_active == false) {
	////////Grabbing Installer Set Variables.
	$poroto = explode("|", $xio_scan2);
	$cacheaddress_settings = $poroto[0];
	$g1_settings = $poroto[1];
	$g2_settings = $poroto[2];
	$kad_settings = $poroto[26];
	$other_networks_settings = $poroto[3];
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
	$limit_other_hosts_settings = $poroto[46];
	$limit_other_urls_settings = $poroto[47];
	$output_oth_hosts_num = $poroto[48];
	$output_oth_urls_settings = $poroto[49];
	$remote_update_selfurl = $poroto[50];
	$log_script_settings = $poroto[51];
	$remote_retry_selfurl = $poroto[52];
	$throttled_all_listings = $poroto[53];
}
?>