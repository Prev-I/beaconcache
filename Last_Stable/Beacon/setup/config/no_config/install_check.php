<?php
if(file_exists("setup/config/installer_vars/installed.dat") == false) {
	$xio = fopen("setup/config/installer_vars/installed.dat", "r+");
	flock($xio, LOCK_EX);
	$install_cont = file("setup/config/installer_vars/installed.dat");
	flock($xio, LOCK_UN);
	fclose($xio);
}
if(file_exists("setup/config/installer_vars/vars_set_here.dat") == false) {
	$xio = fopen("setup/config/installer_vars/vars_set_here.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
if (empty($install_cont) == true) {
	$submitter = $_POST["cache_address"];
	if ($submitter) {
		$final_installer_write .= $submitter;
		$final_installer_write .= "|";
	}
	$submitter2 = $_POST["gnutella"];
	if ($submitter2) {
		$final_installer_write .= $submitter2;
		$final_installer_write .= "|";
	}
	$submitter3 = $_POST["gnutella2"];
	if ($submitter3) {
		$final_installer_write .= $submitter3;
		$final_installer_write .= "|";
	}
	$submitter4 = $_POST["single_thread"];
	if ($submitter4) {
		$final_installer_write .= $submitter4;
		$final_installer_write .= "|";
	}
	$submitter5 = $_POST["timeout"];
	if ($submitter5) {
		$final_installer_write .= $submitter5;
		$final_installer_write .= "|";
	}
	$submitter6 = $_POST["poison"];
	if ($submitter6) {
		$final_installer_write .= $submitter6;
		$final_installer_write .= "|";
	}
	$submitter7 = $_POST["flood"];
	if ($submitter7) {
		$final_installer_write .= $submitter7;
		$final_installer_write .= "|";
	}
	$submitter8 = $_POST["max_connects"];
	if ($submitter8) {
		$final_installer_write .= $submitter8;
		$final_installer_write .= "|";
	}
	$submitter9 = $_POST["other_port"];
	if ($submitter9) {
		$final_installer_write .= $submitter9;
		$final_installer_write .= "|";
	}
	$submitter10 = $_POST["fsockopen"];
	if ($submitter10) {
		$final_installer_write .= $submitter10;
		$final_installer_write .= "|";
	}
	$submitter11 = $_POST["g1_hosts"];
	if ($submitter11) {
		$final_installer_write .= $submitter11;
		$final_installer_write .= "|";
	}
	$submitter12 = $_POST["g1_urls"];
	if ($submitter12) {
		$final_installer_write .= $submitter12;
		$final_installer_write .= "|";
	}
	$submitter13 = $_POST["g2_hosts"];
	if ($submitter13) {
		$final_installer_write .= $submitter13;
		$final_installer_write .= "|";
	}
	$submitter14 = $_POST["g2_urls"];
	if ($submitter14) {
		$final_installer_write .= $submitter14;
		$final_installer_write .= "|";
	}
	$submitter15 = $_POST["expire_hosts"];
	if ($submitter15) {
		$final_installer_write .= $submitter15;
		$final_installer_write .= "|";
	}
	$submitter16 = $_POST["expire_urls"];
	if ($submitter16) {
		$final_installer_write .= $submitter16;
		$final_installer_write .= "|";
	}
	$submitter17 = $_POST["limit_ip_list"];
	if ($submitter17) {
		$final_installer_write .= $submitter17;
		$final_installer_write .= "|";
	}
	$submitter18 = $_POST["limit_cache_list"];
	if ($submitter18) {
		$final_installer_write .= $submitter18;
		$final_installer_write .= "|";
	}
	$submitter19 = $_POST["limit_host_list"];
	if ($submitter19) {
		$final_installer_write .= $submitter19;
		$final_installer_write .= "|";
	}
	$submitter20 = $_POST["limit_other_list"];
	if ($submitter20) {
		$final_installer_write .= $submitter20;
		$final_installer_write .= "|";
	}
	$submitter21 = $_POST["override"];
	if ($submitter21) {
		$final_installer_write .= $submitter21;
		$final_installer_write .= "|";
	}
	$submitter22 = $_POST["web_front"];
	if ($submitter22) {
		$final_installer_write .= $submitter22;
		$final_installer_write .= "|";
	}
	$submitter23 = $_POST["stats"];
	if ($submitter23) {
		$final_installer_write .= $submitter23;
		$final_installer_write .= "|";
	}
	$submitter24 = $_POST["personal"];
	if ($submitter24) {
		$final_installer_write .= $submitter24;
		$final_installer_write .= "|";
	}
	$submitter25 = $_POST["nickname"];
	if ($submitter25) {
		$final_installer_write .= $submitter25;
		$final_installer_write .= "|";
	}
	$submitter26 = $_POST["g1_urls"];
	if ($submitter26) {
		$final_installer_write .= $submitter26;
		$final_installer_write .= "|";
	}
	$submitter27 = $_POST["g2_hosts"];
	if ($submitter27) {
		$final_installer_write .= $submitter27;
		$final_installer_write .= "|";
	}
	$submitter28 = $_POST["site"];
	if ($submitter28) {
		$final_installer_write .= $submitter28;
	}
	$xio = fopen("setup/config/installer_vars/vars_set_here.dat", "a+");
	flock($xio, LOCK_EX);
	fwrite($xio, $final_installer_write);
	flock($xio, LOCK_UN);
	fclose($xio);
	$xio2 = fopen("setup/config/installer_vars/installed.dat", "a+");
	flock($xio2, LOCK_EX);
	fwrite($xio2, "1");
	flock($xio2, LOCK_UN);
	fclose($xio2);
}
else {
	$xio = fopen("setup/config/installer_vars/vars_set_here.dat", "a+");
	flock($xio, LOCK_EX);
	$xio_scan = file("setup/config/installer_vars/vars_set_here.dat");
	flock($xio, LOCK_UN);
	fclose($xio);
	$master_value_array = expload ("|", $xio_scan);
	$cacheaddress = $master_value_array[0];
	$g1_active = $master_value_array[1];
	$g2_active = $master_value_array[2];
	$single_thread = $master_value_array[3];
	$timeout_time = $master_value_array[4];
	$poisoning_active = $master_value_array[5];
	$flood_active = $master_value_array[6];
	$retries_allowed = $master_value_array[7];
	$port_nonstandard = $master_value_array[8];
	$fsockopen_active = $master_value_array[9];
	$limit_g1_hosts_num = $master_value_array[10];
	$limit_g1_urls_num = $master_value_array[11];
	$limit_g2_hosts_num = $master_value_array[12];
	$limit_g2_urls_num = $master_value_array[13];
	$expire_hosts_num = $master_value_array[14] * 3600;
	$expire_urls_num = $master_value_array[15] * 3600;
	 = $master_value_array[16];
	 = $master_value_array[17];
	 = $master_value_array[18];
	 = $master_value_array[19];
	 = $master_value_array[20];
	 = $master_value_array[21];
	 = $master_value_array[22];
	 = $master_value_array[23];
	 = $master_value_array[24];
	 = $master_value_array[25];
	 = $master_value_array[26];
	 = $master_value_array[27];
}
?>