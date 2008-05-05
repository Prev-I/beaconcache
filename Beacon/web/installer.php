<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
if(file_exists("setup/config/installer_vars/installed.dat") == false) {
	$xio = fopen("setup/config/installer_vars/installed.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
if(file_exists("setup/config/installer_vars/vars_set_here.dat") == false) {
	$xio = fopen("setup/config/installer_vars/vars_set_here.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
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
	$submitter26 = $_POST["site"];
	if ($submitter26) {
		$final_installer_write .= $submitter28;
	}
	$xio = fopen("setup/config/installer_vars/vars_set_here.dat", "r+");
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
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>Installing <?php echo ($cache_ver); ?></title>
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
						<form method="post" action="">
							<label for="cache_address">Cache Address:</label>
							<input type="text" name="cache_address" value="http://" />
							<br />
							<label for="gnutella">Enable Gnutella:</label>
							<input type="checkbox" name="gnutella" value="yes" />
							<br />
							<label for="gnutella2">Enable Gnutella2:</label>
							<input type="checkbox" name="gnutella2" value="yes" />
							<br />
							<label for="single_thread">One thread limit:</label>
							<input type="checkbox" name="single_thread" value="yes" />
							<br />
							<label for="timeout">Max. fsockopen timeout:</label>
							<input type="text" name="timeout" value="10" />
							<br />
							<label for="poison">Prevent non-matching IP updates:</label>
							<input type="checkbox" name="poison" value="yes" />
							<br />
							<label for="flood">Enable max. connects limit:</label>
							<input type="checkbox" name="flood" value="yes" />
							<br />
							<label for="max_connects">Max. connects allowed from a client per hour:</label>
							<input type="text" name="max_connects" value="10" />
							<br />
							<label for="other_port">Can the cache connect to non-port 80 caches?:</label>
							<input type="checkbox" name="other_port" value="yes" />
							<br />
							<label for="fsockopen">Enable fsockopen:</label>
							<input type="checkbox" name="fsockopen" value="yes" />
							<br />
							<label for="g1_hosts">Max. Gnutella hosts:</label>
							<input type="text" name="g1_hosts" value="40" />
							<br />
							<label for="g1_urls">Max. Gnutella URLs:</label>
							<input type="text" name="g1_urls" value="10" />
							<br />
							<label for="g2_hosts">Max. Gnutella2 hosts:</label>
							<input type="text" name="g2_hosts" value="25" />
							<br />
							<label for="g2_urls">Max. Gnutella2 URLs:</label>
							<input type="text" name="g2_urls" value="10" />
							<br />
							<label for="expire_hosts">How many hours should a host be in the cache for?:</label>
							<input type="text" name="expire_hosts" value="6" />
							<br />
							<label for="expire_urls">How many hours should a URL be in the cache for?:</label>
							<input type="text" name="expire_urls" value="24" />
							<br />
							<label for="limit_ip_list">Max. size of the IP tracking list:</label>
							<input type="text" name="limit_ip_list" value="15" />
							<br />
							<label for="limit_cache_list">Max. size of the URL lists:</label>
							<input type="text" name="limit_cache_list" value="5" />
							<br />
							<label for="limit_host_list">Max. size of the host lists:</label>
							<input type="text" name="limit_host_list" value="10" />
							<br />
							<label for="limit_other_list">Max. size of the other lists:</label>
							<input type="text" name="limit_other_list" value="20" />
							<br />
							<label for="override">Should the override variable ovr=1 exist?:</label>
							<input type="checkbox" name="override" value="yes" />
							<br />
							<label for="web_front">Should the web front exist?:</label>
							<input type="checkbox" name="web_front" value="yes" />
							<br />
							<label for="stats">Should the stats be shown?:</label>
							<input type="checkbox" name="stats" value="yes" />
							<br />
							<label for="personal">Should the cache display personal info:</label>
							<input type="checkbox" name="personal" value="yes" />
							<br />
							<label for="nickname">What's your name?:</label>
							<input type="text" name="site" value="" />
							<br />
							<label for="site">What's your personal own site link?:</label>
							<input type="text" name="site" value="http://" />
							<br />
							<input type="submit" value="Save Settings" />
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
</body>
</html>
<!--End XHTML Sequence-->