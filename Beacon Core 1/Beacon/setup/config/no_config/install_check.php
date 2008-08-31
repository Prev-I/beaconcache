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
//Initializing Some Variables:
	$cacheaddress_settings = false;
	$g1_settings = false;
	$g2_settings = false;
	$kad_settings = false;
	$other_networks_settings = false;
	$timeout_settings = false;
	$poisoning_settings = false;
	$flood_settings = false;
	$retries_allowed_settings = false;
	$port_nonstandard_settings = false;
	$fsockopen_settings = false;
	$limit_g1_hosts_settings = false;
	$limit_g1_urls_settings = false;
	$limit_g2_hosts_settings = false;
	$limit_g2_urls_settings = false;
	$limit_kad_hosts_settings = false;
	$limit_kad_urls_settings = false;
	$expire_hosts_settings = false;
	$expire_urls_settings = false;
	$limit_ip_list_settings = false;
	$limit_cache_list_settings = false;
	$limit_host_list_settings = false;
	$limit_other_lists_settings = false;
	$ovr_settings = false;
	$web_front_settings = false;
	$stats_settings = false;
	$personal_settings = false;
	$nickname_settings = false;
	$site_settings = false;
	$log_major_settings = false;
	$log_minor_settings = false;
	$email_settings = false;
	$expire_ban_gwc_settings = false;
	$output_g1_hosts_settings = false;
	$output_g1_urls_settings = false;
	$output_g2_hosts_settings = false;
	$output_g2_urls_settings = false;
	$output_kad_hosts_settings = false;
	$output_kad_urls_settings = false;
	$extend_url_add = false;
	$log_size_split = false;
	$throttled_stats_clients = false;
	$shuffle_hosts_settings = false;
	$shuffle_urls_settings = false;
	$block_vend_settings = false;
	$block_ua_header_settings = false;
	$limit_other_hosts_settings = false;
	$limit_other_urls_settings = false;
	$output_oth_hosts_num = false;
	$output_oth_urls_settings = false;
	$remote_update_selfurl = false;
	$log_script_settings = false;
	$remote_retry_selfurl = false;
	$throttled_all_listings = false;
	$block_browser_header_settings = false;
////////Conditional For The Installer Set Variables Grab:
if (empty($xio_scan) == false && $rep_installer_active == false) {
	////////Grabbing Installer Set Variables.
	$xio_scan2 = $xio_scan[0];
	list($cacheaddress_settings,
	$g1_settings,
	$g2_settings,
	$other_networks_settings,
	$timeout_settings,
	$poisoning_settings,
	$flood_settings,
	$retries_allowed_settings,
	$port_nonstandard_settings,
	$fsockopen_settings,
	$limit_g1_hosts_settings,
	$limit_g1_urls_settings,
	$limit_g2_hosts_settings,
	$limit_g2_urls_settings,
	$expire_hosts_settings,
	$expire_urls_settings,
	$limit_ip_list_settings,
	$limit_cache_list_settings,
	$limit_host_list_settings,
	$limit_other_lists_settings,
	$ovr_settings,
	$web_front_settings,
	$stats_settings,
	$personal_settings,
	$nickname_settings,
	$site_settings,
	$kad_settings,
	$limit_kad_hosts_settings,
	$limit_kad_urls_settings,
	$log_major_settings,
	$log_minor_settings,
	$email_settings,
	$expire_ban_gwc_settings,
	$output_g1_hosts_settings,
	$output_g1_urls_settings,
	$output_g2_hosts_settings,
	$output_g2_urls_settings,
	$output_kad_hosts_settings,
	$output_kad_urls_settings,
	$extend_url_add,
	$log_size_split,
	$throttled_stats_clients,
	$shuffle_hosts_settings,
	$shuffle_urls_settings,
	$block_vend_settings,
	$block_ua_header_settings,
	$limit_other_hosts_settings,
	$limit_other_urls_settings,
	$output_oth_hosts_num,
	$output_oth_urls_settings,
	$remote_update_selfurl,
	$log_script_settings,
	$remote_retry_selfurl,
	$throttled_all_listings,
	$block_browser_header_settings) = explode("|", $xio_scan2);
}
?>