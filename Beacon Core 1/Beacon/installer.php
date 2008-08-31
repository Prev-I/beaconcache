<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
///////////Skimming GET Variables Of PHP Escape Codes:
function remove_escapes_installer($task_str) {
	$task_str = trim($task_str);
	$task_str = str_ireplace("\r", "", $task_str);
	$task_str = str_ireplace("\n", "", $task_str);
	$task_str = str_ireplace("\0", "", $task_str);
	$task_str = str_ireplace("\v", "", $task_str);
	$task_str = str_ireplace("\f", "", $task_str);
	$task_str = str_ireplace("\t", "", $task_str);
	$task_str = str_ireplace("|", "", $task_str);
	return $task_str;
}
///////////Installer Check:
if(file_exists("setup/config/no_config/installer/vars_set_here.dat") == false) {
	$xio = fopen("setup/config/no_config/installer/vars_set_here.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
if (isset($_GET['installed']) == true) {
	$start_install = true;
}
else {
	$start_install = false;
}
if ($start_install == true) { 
	$submitter = $_POST['cache_address'];
		$submitter = remove_escapes_installer($submitter);
		$final_installer_write .= $submitter;
		$final_installer_write .= '|';
	$submitter2 = $_POST['gnutella'];
		$submitter2 = remove_escapes_installer($submitter2);
		$final_installer_write .= $submitter2;
		$final_installer_write .= '|';
	$submitter3 = $_POST['gnutella2'];
		$submitter3 = remove_escapes_installer($submitter3);
		$final_installer_write .= $submitter3;
		$final_installer_write .= '|';
	$submitter4 = $_POST['other_networks'];
		$submitter4 = remove_escapes_installer($submitter4);
		$final_installer_write .= $submitter4;
		$final_installer_write .= '|';
	$submitter5 = $_POST['timeout'];
		$submitter5 = remove_escapes_installer($submitter5);
		$final_installer_write .= $submitter5;
		$final_installer_write .= '|';
	$submitter6 = $_POST['poison'];
		$submitter6 = remove_escapes_installer($submitter6);
		$final_installer_write .= $submitter6;
		$final_installer_write .= '|';
	$submitter7 = $_POST['flood'];
		$submitter7 = remove_escapes_installer($submitter7);
		$final_installer_write .= $submitter7;
		$final_installer_write .= '|';
	$submitter8 = $_POST['max_connects'];
		$submitter8 = remove_escapes_installer($submitter8);
		$final_installer_write .= $submitter8;
		$final_installer_write .= '|';
	$submitter9 = $_POST['other_port'];
		$submitter9 = remove_escapes_installer($submitter9);
		$final_installer_write .= $submitter9;
		$final_installer_write .= '|';
	$submitter10 = $_POST['fsockopen'];
		$submitter10 = remove_escapes_installer($submitter10);
		$final_installer_write .= $submitter10;
		$final_installer_write .= '|';
	$submitter11 = $_POST['g1_hosts'];
		$submitter11 = remove_escapes_installer($submitter11);
		$final_installer_write .= $submitter11;
		$final_installer_write .= '|';
	$submitter12 = $_POST['g1_urls'];
		$submitter12 = remove_escapes_installer($submitter12);
		$final_installer_write .= $submitter12;
		$final_installer_write .= '|';
	$submitter13 = $_POST['g2_hosts'];
		$submitter13 = remove_escapes_installer($submitter13);
		$final_installer_write .= $submitter13;
		$final_installer_write .= '|';
	$submitter14 = $_POST['g2_urls'];
		$submitter14 = remove_escapes_installer($submitter14);
		$final_installer_write .= $submitter14;
		$final_installer_write .= '|';
	$submitter15 = $_POST['expire_hosts'];
		$submitter15 = remove_escapes_installer($submitter15);
		$final_installer_write .= $submitter15;
		$final_installer_write .= '|';
	$submitter16 = $_POST['expire_urls'];
		$submitter16 = remove_escapes_installer($submitter16);
		$final_installer_write .= $submitter16;
		$final_installer_write .= '|';
	$submitter17 = $_POST['limit_ip_list'];
		$submitter17 = remove_escapes_installer($submitter17);
		$final_installer_write .= $submitter17;
		$final_installer_write .= '|';
	$submitter18 = $_POST['limit_cache_list'];
		$submitter18 = remove_escapes_installer($submitter18);
		$final_installer_write .= $submitter18;
		$final_installer_write .= '|';
	$submitter19 = $_POST['limit_host_list'];
		$submitter19 = remove_escapes_installer($submitter19);
		$final_installer_write .= $submitter19;
		$final_installer_write .= '|';
	$submitter20 = $_POST['limit_other_list'];
		$submitter20 = remove_escapes_installer($submitter20);
		$final_installer_write .= $submitter20;
		$final_installer_write .= '|';
	$submitter21 = $_POST['override'];
		$submitter21 = remove_escapes_installer($submitter21);
		$final_installer_write .= $submitter21;
		$final_installer_write .= '|';
	$submitter22 = $_POST['web_front'];
		$submitter22 = remove_escapes_installer($submitter22);
		$final_installer_write .= $submitter22;
		$final_installer_write .= '|';
	$submitter23 = $_POST['stats'];
		$submitter23 = remove_escapes_installer($submitter23);
		$final_installer_write .= $submitter23;
		$final_installer_write .= '|';
	$submitter24 = $_POST['personal'];
		$submitter24 = remove_escapes_installer($submitter24);
		$final_installer_write .= $submitter24;
		$final_installer_write .= '|';
	$submitter25 = $_POST['nickname'];
		$submitter25 = remove_escapes_installer($submitter25);
		$final_installer_write .= $submitter25;
		$final_installer_write .= '|';
	$submitter26 = $_POST['site'];
		$submitter26 = remove_escapes_installer($submitter26);
		$final_installer_write .= $submitter26;
		$final_installer_write .= '|';
	$submitter27 = $_POST['kad'];
		$submitter27 = remove_escapes_installer($submitter27);
		$final_installer_write .= $submitter27;
		$final_installer_write .= '|';
	$submitter28 = $_POST['kad_hosts'];
		$submitter28 = remove_escapes_installer($submitter28);
		$final_installer_write .= $submitter28;
		$final_installer_write .= '|';
	$submitter29 = $_POST['kad_urls'];
		$submitter29 = remove_escapes_installer($submitter29);
		$final_installer_write .= $submitter29;
		$final_installer_write .= '|';
	$submitter30 = $_POST['log_major'];
		$submitter30 = remove_escapes_installer($submitter30);
		$final_installer_write .= $submitter30;
		$final_installer_write .= '|';
	$submitter31 = $_POST['log_minor'];
		$submitter31 = remove_escapes_installer($submitter31);
		$final_installer_write .= $submitter31;
		$final_installer_write .= '|';
	$submitter32 = $_POST['email'];
		$submitter32 = remove_escapes_installer($submitter32);
		$final_installer_write .= $submitter32;
		$final_installer_write .= '|';
	$submitter33 = $_POST['ban_gwcs'];
		$submitter33 = remove_escapes_installer($submitter33);
		$final_installer_write .= $submitter33;
		$final_installer_write .= '|';
	$submitter34 = $_POST['g1_hosts_out'];
		$submitter34 = remove_escapes_installer($submitter34);
		$final_installer_write .= $submitter34;
		$final_installer_write .= '|';
	$submitter35 = $_POST['g1_urls_out'];
		$submitter35 = remove_escapes_installer($submitter35);
		$final_installer_write .= $submitter35;
		$final_installer_write .= '|';
	$submitter36 = $_POST['g2_hosts_out'];
		$submitter36 = remove_escapes_installer($submitter36);
		$final_installer_write .= $submitter36;
		$final_installer_write .= '|';
	$submitter37 = $_POST['g2_urls_out'];
		$submitter37 = remove_escapes_installer($submitter37);
		$final_installer_write .= $submitter37;
		$final_installer_write .= '|';
	$submitter38 = $_POST['kad_hosts_out'];
		$submitter38 = remove_escapes_installer($submitter38);
		$final_installer_write .= $submitter38;
		$final_installer_write .= '|';
	$submitter39 = $_POST['kad_urls_out'];
		$submitter39 = remove_escapes_installer($submitter39);
		$final_installer_write .= $submitter39;
		$final_installer_write .= '|';
	$submitter40 = $_POST['url_add_extend'];
		$submitter40 = remove_escapes_installer($submitter40);
		$final_installer_write .= $submitter40;
		$final_installer_write .= '|';
	$submitter41 = $_POST['log_size_split'];
		$submitter41 = remove_escapes_installer($submitter41);
		$final_installer_write .= $submitter41;
		$final_installer_write .= '|';
	$submitter42 = $_POST['client_tracking_throttle'];
		$submitter42 = remove_escapes_installer($submitter42);
		$final_installer_write .= $submitter42;
		$final_installer_write .= '|';
	$submitter43 = $_POST['shuffle_hosts'];
		$submitter43 = remove_escapes_installer($submitter43);
		$final_installer_write .= $submitter43;
		$final_installer_write .= '|';
	$submitter44 = $_POST['shuffle_urls'];
		$submitter44 = remove_escapes_installer($submitter44);
		$final_installer_write .= $submitter44;
		$final_installer_write .= '|';
	$submitter45 = $_POST['block_vend'];
		$submitter45 = remove_escapes_installer($submitter45);
		$final_installer_write .= $submitter45;
		$final_installer_write .= '|';
	$submitter46 = $_POST['block_uah'];
		$submitter46 = remove_escapes_installer($submitter46);
		$final_installer_write .= $submitter46;
		$final_installer_write .= '|';
	$submitter47 = $_POST['other_net_hosts'];
		$submitter47 = remove_escapes_installer($submitter47);
		$final_installer_write .= $submitter47;
		$final_installer_write .= '|';
	$submitter48 = $_POST['other_net_urls'];
		$submitter48 = remove_escapes_installer($submitter48);
		$final_installer_write .= $submitter48;
		$final_installer_write .= '|';
	$submitter49 = $_POST['oth_hosts_out'];
		$submitter49 = remove_escapes_installer($submitter49);
		$final_installer_write .= $submitter49;
		$final_installer_write .= '|';
	$submitter50 = $_POST['oth_urls_out'];
		$submitter50 = remove_escapes_installer($submitter50);
		$final_installer_write .= $submitter50;
		$final_installer_write .= '|';
	$submitter51 = $_POST['remote_upd'];
		$submitter51 = remove_escapes_installer($submitter51);
		$final_installer_write .= $submitter51;
		$final_installer_write .= '|';
	$submitter52 = $_POST['log_script'];
		$submitter52 = remove_escapes_installer($submitter52);
		$final_installer_write .= $submitter52;
		$final_installer_write .= '|';
	$submitter53 = $_POST['remote_gwc_retry'];
		$submitter53 = remove_escapes_installer($submitter53);
		$final_installer_write .= $submitter53;
		$final_installer_write .= '|';
	$submitter54 = $_POST['throttle_rebuilds'];
		$submitter54 = remove_escapes_installer($submitter54);
		$final_installer_write .= $submitter54;
		$final_installer_write .= '|';
	$submitter55 = $_POST['block_browser'];
		$submitter55 = remove_escapes_installer($submitter55);
		$final_installer_write .= $submitter55;
		$final_installer_write .= '|';
	$xio = fopen("setup/config/no_config/installer/vars_set_here.dat", "w+");
	flock($xio, LOCK_EX);
	fwrite($xio, $final_installer_write);
	flock($xio, LOCK_UN);
	fclose($xio);
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>Installing Beacon Cache</title>
		<meta name="robots" content="noindex,nofollow,noarchive" />
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
		<style type="text/css">
		a.nulled:link {
			color: #444444;
		}
		a.nulled:visited {
			color: #444444;
		}
		a.nulled:hover {
			color: #444444;
		}
		a.nulled:active {
			color: #444444;
		}
		.color1 {
			background-color: #FFFFBF;
		}
		.color2 {
			background-color: #FFECDE;
		}
		.color3 {
			background-color: #FFEFEA;
		}
		.light1 {
			background-color: #FFFFDA;
		}
		</style>
	</head>
	<body bgcolor="#EAFFEA">
	<br />
	<div align="center">
		<table bgcolor="#CCCCCC">
			<tr align="left">
				<td class="color1">
					<font size="+2">
						<b><span style="color: #0000CC"> Beacon Cache </span><span style="color: #BA0000">Web Cache System</span></b>
					</font>
				</td>
			</tr>
			<tr align="left">
				<td class="color2">
					<b>Installer Guide:</b>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<br />
					<div align="left">	
					<?php
					$xio = fopen("setup/config/no_config/installer/vars_set_here.dat", "r+");
					flock($xio, LOCK_EX);
					$xio_scan = file("setup/config/no_config/installer/vars_set_here.dat");
					$xio_scan2 = $xio_scan[0];
					flock($xio, LOCK_UN);
					fclose($xio);
					if (!empty($xio_scan) == true) {
						$poroto = explode("|", $xio_scan2);
					}
					?>
						<form method="post" action="?installed=1">
							<label for="cache_address">Cache Address:</label>
							<input type="text" id="cache_address" name="cache_address" value="<?php 
							if ($poroto[0] == true) {	
								echo($poroto[0]); 
							}
							else {
								echo("http://");
							}
							?>" />
							<br />
							<label for="gnutella">Enable Gnutella:</label>
							<input type="text" id="gnutella" name="gnutella" value="<?php 
							if ($poroto[1] == true) {	
								echo($poroto[1]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="gnutella2">Enable Gnutella2:</label>
							<input type="text" id="gnutella2" name="gnutella2" value="<?php 
							if ($poroto[2] == true) {	
								echo($poroto[2]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="kad">Enable Kad:</label>
							<input type="text" id="kad" name="kad" value="<?php 
							if ($poroto[26] == true) {	
								echo($poroto[26]); 
							}
							else {
								echo("no");
							}
							?>" />
							<br />
							<label for="other_networks">Enable Other Networks (Configure in setup/config/other_networks.php):</label>
							<input type="text" id="other_networks" name="other_networks" value="<?php 
							if ($poroto[3] == true) {	
								echo($poroto[3]); 
							}
							else {
								echo("no");
							}
							?>" />
							<br />
							<br />
							<label for="fsockopen">Enable fsockopen:</label>
							<input type="text" id="fsockopen" name="fsockopen" value="<?php 
							if ($poroto[9] == true) {	
								echo($poroto[9]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="timeout">Max. fsockopen timeout:</label>
							<input type="text" id="timeout" name="timeout" value="<?php 
							if ($poroto[4] == true) {	
								echo($poroto[4]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<label for="remote_upd">Update other caches with your cache's URL?:</label>
							<input type="text" id="remote_upd" name="remote_upd" value="<?php 
							if ($poroto[50] == true) {	
								echo($poroto[50]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="remote_gwc_retry">Retry expired caches to be relisted again?:</label>
							<input type="text" id="remote_gwc_retry" name="remote_gwc_retry" value="<?php 
							if ($poroto[52] == true) {	
								echo($poroto[52]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="other_port">Can the cache connect to non-port 80 caches?:</label>
							<input type="text" id="other_port" name="other_port" value="<?php 
							if ($poroto[8] == true) {	
								echo($poroto[8]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="poison">Prevent non-matching IP updates:</label>
							<input type="text" id="poison" name="poison" value="<?php 
							if ($poroto[5] == true) {	
								echo($poroto[5]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="block_vend">Enable Vendor Code Blocking?:</label>
							<input type="text" id="block_vend" name="block_vend" value="<?php 
							if ($poroto[44] == true) {	
								echo($poroto[44]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="block_uah">Enable User Agent Header Blocking?:</label>
							<input type="text" id="block_uah" name="block_uah" value="<?php 
							if ($poroto[45] == true) {	
								echo($poroto[45]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="block_browser">Enable BROWSER User Agent Header Blocking?:</label>
							<input type="text" id="block_browser" name="block_browser" value="<?php 
							if ($poroto[54] == true) {	
								echo($poroto[54]); 
							}
							else {
								echo("yes");
							}
							?>" />
                            <br />
							<label for="throttle_rebuilds">Listings Rebuilding Throttle In Seconds (type 0 for real-time):</label>
							<input type="text" id="throttle_rebuilds" name="throttle_rebuilds" value="<?php 
							if ($poroto[53] == true) {	
								echo($poroto[53]); 
							}
							else {
								echo("300");
							}
							?>" />
							<br />
							<label for="flood">Enable max. connects limit:</label>
							<input type="text" id="flood" name="flood" value="<?php 
							if ($poroto[6] == true) {	
								echo($poroto[6]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="max_connects">Max. connects allowed from a client per hour:</label>
							<input type="text" id="max_connects" name="max_connects" value="<?php 
							if ($poroto[7] == true) {	
								echo($poroto[7]); 
							}
							else {
								echo("5");
							}
							?>" />
							<br />
							<br />
							<label for="g1_hosts">Max. Gnutella hosts:</label>
							<input type="text" id="g1_hosts" name="g1_hosts" value="<?php 
							if ($poroto[10] == true) {	
								echo($poroto[10]); 
							}
							else {
								echo("50");
							}
							?>" />
							<br />
							<label for="g1_urls">Max. Gnutella URLs:</label>
							<input type="text" id="g1_urls" name="g1_urls" value="<?php 
							if ($poroto[11] == true) {	
								echo($poroto[11]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<label for="g2_hosts">Max. Gnutella2 hosts:</label>
							<input type="text" id="g2_hosts" name="g2_hosts" value="<?php 
							if ($poroto[12] == true) {	
								echo($poroto[12]); 
							}
							else {
								echo("40");
							}
							?>" />
							<br />
							<label for="g2_urls">Max. Gnutella2 URLs:</label>
							<input type="text" id="g2_urls" name="g2_urls" value="<?php 
							if ($poroto[13] == true) {	
								echo($poroto[13]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<label for="kad_hosts">Max. Kad hosts:</label>
							<input type="text" id="kad_hosts" name="kad_hosts" value="<?php 
							if ($poroto[27] == true) {	
								echo($poroto[27]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<label for="kad_urls">Max. Kad URLs:</label>
							<input type="text" id="kad_urls" name="kad_urls" value="<?php 
							if ($poroto[28] == true) {	
								echo($poroto[28]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<label for="other_net_hosts">Max. 'Other Networks' hosts:</label>
							<input type="text" id="other_net_hosts" name="other_net_hosts" value="<?php 
							if ($poroto[46] == true) {	
								echo($poroto[46]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<label for="other_net_urls">Max. 'Other Networks' URLs:</label>
							<input type="text" id="other_net_urls" name="other_net_urls" value="<?php 
							if ($poroto[47] == true) {	
								echo($poroto[47]); 
							}
							else {
								echo("30");
							}
							?>" />
							<br />
							<br />
							<label for="g1_hosts_out">Max. Gnutella hosts for output:</label>
							<input type="text" id="g1_hosts_out" name="g1_hosts_out" value="<?php 
							if ($poroto[33] == true) {	
								echo($poroto[33]); 
							}
							else {
								echo("25");
							}
							?>" />
							<br />
							<label for="g1_urls_out">Max. Gnutella URLs for output:</label>
							<input type="text" id="g1_urls_out" name="g1_urls_out" value="<?php 
							if ($poroto[34] == true) {	
								echo($poroto[34]); 
							}
							else {
								echo("10");
							}
							?>" />
							<br />
							<label for="g2_hosts_out">Max. Gnutella2 hosts for output:</label>
							<input type="text" id="g2_hosts_out" name="g2_hosts_out" value="<?php 
							if ($poroto[35] == true) {	
								echo($poroto[35]); 
							}
							else {
								echo("25");
							}
							?>" />
							<br />
							<label for="g2_urls_out">Max. Gnutella2 URLs for output:</label>
							<input type="text" id="g2_urls_out" name="g2_urls_out" value="<?php 
							if ($poroto[36] == true) {	
								echo($poroto[36]); 
							}
							else {
								echo("10");
							}
							?>" />
							<br />
							<label for="kad_hosts_out">Max. Kad hosts for output:</label>
							<input type="text" id="kad_hosts_out" name="kad_hosts_out" value="<?php 
							if ($poroto[37] == true) {	
								echo($poroto[37]); 
							}
							else {
								echo("25");
							}
							?>" />
							<br />
							<label for="kad_urls_out">Max. Kad URLs for output:</label>
							<input type="text" id="kad_urls_out" name="kad_urls_out" value="<?php 
							if ($poroto[38] == true) {	
								echo($poroto[38]); 
							}
							else {
								echo("10");
							}
							?>" />
							<br />
							<label for="oth_hosts_out">Max. 'other networks' hosts for output:</label>
							<input type="text" id="oth_hosts_out" name="oth_hosts_out" value="<?php 
							if ($poroto[48] == true) {	
								echo($poroto[48]); 
							}
							else {
								echo("25");
							}
							?>" />
							<br />
							<label for="oth_urls_out">Max. 'other networks' URLs for output:</label>
							<input type="text" id="oth_urls_out" name="oth_urls_out" value="<?php 
							if ($poroto[49] == true) {	
								echo($poroto[49]); 
							}
							else {
								echo("10");
							}
							?>" />
							<br />
							<br />
							<label for="expire_hosts">How many hours should a host be in the cache for?:</label>
							<input type="text" id="expire_hosts" name="expire_hosts" value="<?php 
							if ($poroto[14] == true) {	
								echo($poroto[14]); 
							}
							else {
								echo("16");
							}
							?>" />
							<br />
							<label for="expire_urls">How many hours should a URL be in the cache for?:</label>
							<input type="text" id="expire_urls" name="expire_urls" value="<?php 
							if ($poroto[15] == true) {	
								echo($poroto[15]); 
							}
							else {
								echo("24");
							}
							?>" />
							<br />
							<label for="ban_gwcs">How many hours should a URL be banned for?:</label>
							<input type="text" id="ban_gwcs" name="ban_gwcs" value="<?php 
							if ($poroto[32] == true) {	
								echo($poroto[32]); 
							}
							else {
								echo("48");
							}
							?>" />
							<br />
							<label for="url_add_extend">How many hours should a <u>manually added</u> URL be in the cache for?:</label>
							<input type="text" id="url_add_extend" name="url_add_extend" value="<?php 
							if ($poroto[39] == true) {	
								echo($poroto[39]); 
							}
							else {
								echo("72");
							}
							?>" />
							<br />
							<br />
							<label for="limit_ip_list">Max. size of the IP tracking list (Kilobytes):</label>
							<input type="text" id="limit_ip_list" name="limit_ip_list" value="<?php 
							if ($poroto[16] == true) {	
								echo($poroto[16]); 
							}
							else {
								echo("500");
							}
							?>" />
							<br />
							<label for="limit_cache_list">Max. size of the URL lists (Kilobytes):</label>
							<input type="text" id="limit_cache_list" name="limit_cache_list" value="<?php 
							if ($poroto[17] == true) {	
								echo($poroto[17]); 
							}
							else {
								echo("50");
							}
							?>" />
							<br />
							<label for="limit_host_list">Max. size of the host lists (Kilobytes):</label>
							<input type="text" id="limit_host_list" name="limit_host_list" value="<?php 
							if ($poroto[18] == true) {	
								echo($poroto[18]); 
							}
							else {
								echo("75");
							}
							?>" />
							<br />
							<label for="limit_other_list">Max. size of other lists (Kilobytes):</label>
							<input type="text" id="limit_other_list" name="limit_other_list" value="<?php 
							if ($poroto[19] == true) {	
								echo($poroto[19]); 
							}
							else {
								echo("1000");
							}
							?>" />
							<br />
							<br />
							<label for="override">Should the override variable ovr=1 exist?:</label>
							<input type="text" id="override" name="override" value="<?php 
							if ($poroto[20] == true) {	
								echo($poroto[20]); 
							}
							else {
								echo("no");
							}
							?>" />
							<br />
							<label for="shuffle_hosts">Should the cache shuffle its host output?:</label>
							<input type="text" id="shuffle_hosts" name="shuffle_hosts" value="<?php 
							if ($poroto[42] == true) {	
								echo($poroto[42]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="shuffle_urls">Should the cache shuffle its URL output?:</label>
							<input type="text" id="shuffle_urls" name="shuffle_urls" value="<?php 
							if ($poroto[43] == true) {	
								echo($poroto[43]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<br />
							<label for="log_script">Log Script Errors?:</label>
							<input type="text" id="log_script" name="log_script" value="<?php 
							if ($poroto[51] == true) {	
								echo($poroto[51]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="log_major">Log Major Errors?:</label>
							<input type="text" id="log_major" name="log_major" value="<?php 
							if ($poroto[29] == true) {	
								echo($poroto[29]); 
							}
							else {
								echo("no");
							}
							?>" />
							<br />
							<label for="log_minor">Log Minor Errors?:</label>
							<input type="text" id="log_minor" name="log_minor" value="<?php 
							if ($poroto[30] == true) {	
								echo($poroto[30]); 
							}
							else {
								echo("no");
							}
							?>" />
							<br />
							<label for="log_size_split">Max. Log Size Before Log Split (Kilobytes):</label>
							<input type="text" id="log_size_split" name="log_size_split" value="<?php 
							if ($poroto[40] == true) {	
								echo($poroto[40]); 
							}
							else {
								echo("250");
							}
							?>" />
							<br />
							<br />
							<label for="web_front">Should the web front exist?:</label>
							<input type="text" id="web_front" name="web_front" value="<?php 
							if ($poroto[21] == true) {	
								echo($poroto[21]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="stats">Should the stats be shown?:</label>
							<input type="text" id="stats" name="stats" value="<?php 
							if ($poroto[22] == true) {	
								echo($poroto[22]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="client_tracking_throttle">Throttle client tracking by how much?:</label>
							<input type="text" id="client_tracking_throttle" name="client_tracking_throttle" value="<?php 
							if ($poroto[41] == true) {	
								echo($poroto[41]); 
							}
							else {
								echo("999");
							}
							?>" />
							<br />
							<label for="personal">Should the cache display personal info?:</label>
							<input type="text" id="personal" name="personal" value="<?php 
							if ($poroto[23] == true) {	
								echo($poroto[23]); 
							}
							else {
								echo("yes");
							}
							?>" />
							<br />
							<label for="nickname">What's your name?:</label>
							<input type="text" id="nickname" name="nickname" value="<?php 
							if ($poroto[24] == true) {	
								echo($poroto[24]); 
							}
							else {
								echo("");
							}
							?>" />
							<br />
							<label for="email">What's your email?:</label>
							<input type="text" id="email" name="email" value="<?php 
							if ($poroto[31] == true) {	
								echo($poroto[31]); 
							}
							else {
								echo("");
							}
							?>" />
							<br />
							<label for="site">What's your personal own site link?:</label>
							<input type="text" id="site" name="site" value="<?php 
							if ($poroto[25] == true) {	
								echo($poroto[25]); 
							}
							else {
								echo("http://");
							}
							?>" />
							<br />
							<br />
							<center><input type="submit" value="Save Settings" /></center>
							<br />
						</form>
					</div>
				</td>
			</tr>
			<tr align="left">
				<td class="color1">
					<font color="#444444"><b>Powered by <a href="http://sourceforge.net/projects/beaconcache/" class="nulled">Beacon Cache</a></b></font>
				</td>
			</tr>
		</table>
	</div>
	<br />
	<?php
if ($start_install == true) {
$red1 = "<div align=\"left\"><font color=\"red\">SET: ";
$red2 = "</font></div>\r\n";
$xio = fopen("setup/config/no_config/installer/vars_set_here.dat", "r+");
flock($xio, LOCK_EX);
$xio_scan = file("setup/config/no_config/installer/vars_set_here.dat");
$xio_scan2 = $xio_scan[0];
flock($xio, LOCK_UN);
fclose($xio);
if (!empty($xio_scan) == true) {
?>
<script type="text/javascript">
alert("Please delete this file (installer.php) to prevent unauthorized access.");
</script>
<?php
$poroto = explode("|", $xio_scan2);
	echo("<div align=\"center\"><form method=\"post\" action=\"setup/precheck.php\">\r\n");
	echo("<input type=\"submit\" value=\"Continue To Precheck\" />\r\n");
	echo("</form></div>\r\n");
	echo($red1." Cache Address - ".$poroto[0].$red2);
	echo($red1." Gnutella Enabled? - ".$poroto[1].$red2);
	echo($red1." Gnutella2 Enabled? - ".$poroto[2].$red2);
	echo($red1." Kad Enabled? - ".$poroto[26].$red2);
	echo($red1." Other Networks Enabled? - ".$poroto[3].$red2);
	echo($red1." Timeout For Fsockopen In Seconds - ".$poroto[4].$red2);
	echo($red1." Can The Cache Update Others With Self-URL? - ".$poroto[50].$red2);
	echo($red1." Can The Cache Retry Expired Caches? - ".$poroto[52].$red2);
	echo($red1." Protection From Poisoning? - ".$poroto[5].$red2);
	echo($red1." Protection From Flooding? - ".$poroto[6].$red2);
	echo($red1." Limit Before Flood Detected - ".$poroto[7].$red2);
	echo($red1." Block By Vendor Codes? - ".$poroto[44].$red2);
	echo($red1." Block By User-Agent Headers? - ".$poroto[45].$red2);
	echo($red1." Block By BROWSER User-Agent Headers? - ".$poroto[54].$red2);
	echo($red1." Throttle Of Listings Rebuilds (In Seconds) - ".$poroto[53].$red2);
	echo($red1." Can Beacon Connect To Non-Port 80 Caches? - ".$poroto[8].$red2);
	echo($red1." Fsockopen Enabled? - ".$poroto[9].$red2);
	echo($red1." Lisitng Limit For Gnutella Hosts - ".$poroto[10].$red2);
	echo($red1." Lisitng Limit For Gnutella URLs - ".$poroto[11].$red2);
	echo($red1." Lisitng Limit For Gnutella2 Hosts - ".$poroto[12].$red2);
	echo($red1." Lisitng Limit For Gnutella2 URLs - ".$poroto[13].$red2);
	echo($red1." Lisitng Limit For Kad Hosts - ".$poroto[27].$red2);
	echo($red1." Lisitng Limit For Kad URLs - ".$poroto[28].$red2);
	echo($red1." Lisitng Limit For Other Hosts - ".$poroto[46].$red2);
	echo($red1." Lisitng Limit For Other URLs - ".$poroto[47].$red2);
	echo($red1." Output Limit For Gnutella Hosts - ".$poroto[33].$red2);
	echo($red1." Output Limit For Gnutella URLs - ".$poroto[34].$red2);
	echo($red1." Output Limit For Gnutella2 Hosts - ".$poroto[35].$red2);
	echo($red1." Output Limit For Gnutella2 URLs - ".$poroto[36].$red2);
	echo($red1." Output Limit For Kad Hosts - ".$poroto[37].$red2);
	echo($red1." Output Limit For Kad URLs - ".$poroto[38].$red2);
	echo($red1." Output Limit For Other Hosts - ".$poroto[48].$red2);
	echo($red1." Output Limit For Other URLs - ".$poroto[49].$red2);
	echo($red1." Time In Hours Before Host Expire? - ".$poroto[14].$red2);
	echo($red1." Time In Hours Before URL Expire? - ".$poroto[15].$red2);
	echo($red1." Time In Hours Before Manually Added URL Expire? - ".$poroto[39].$red2);
	echo($red1." Time In Hours Minimum To Ban A Cache For? - ".$poroto[32].$red2);
	echo($red1." Max. Size (Kilobytes) For The IP List? - ".$poroto[16].$red2);
	echo($red1." Max. Size (Kilobytes) For The Cache Lists? - ".$poroto[17].$red2);
	echo($red1." Max. Size (Kilobytes) For The Host Lists? - ".$poroto[18].$red2);
	echo($red1." Max. Size (Kilobytes) For The Other Lists? - ".$poroto[19].$red2);
	echo($red1." Enable The ovr=1 Variable? - ".$poroto[20].$red2);
	echo($red1." Enable Host Shuffling? - ".$poroto[42].$red2);
	echo($red1." Enable URL Shuffling? - ".$poroto[43].$red2);
	echo($red1." Log Script Errors? - ".$poroto[51].$red2);
	echo($red1." Log Major Errors? - ".$poroto[29].$red2);
	echo($red1." Log Minor Errors? - ".$poroto[30].$red2);
	echo($red1." Maximum Log Size Each Before Splitting? - ".$poroto[40].$red2);
	echo($red1." Enable The Web Front? - ".$poroto[21].$red2);
	echo($red1." Enable The Stats For Beacon Cache? - ".$poroto[22].$red2);
	echo($red1." Client Tracking Limit - ".$poroto[41].$red2);
	echo($red1." Enable Personal Info? - ".$poroto[23].$red2);
	echo($red1." What's Your Nickname? - ".$poroto[24].$red2);
	echo($red1." What's Your Email? - ".$poroto[31].$red2);
	echo($red1." What's Your Personal Website? - ".$poroto[25].$red2);
	}
}
	?>
</body>
</html>
<!--End XHTML Sequence-->