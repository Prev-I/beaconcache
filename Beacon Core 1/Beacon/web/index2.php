<?php
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
////////Redirection For The URL-ADD:
if (isset($_POST['urladd']) == true) {
	$submitter = $_POST['urladd'];
	header('Location: http://'.$this_cache_detect.'?net=gnutella&client='.$very_short_name2.'&version='.$just_cache_vs.'&update=1&url='.$submitter);
	exit;
}
if (isset($_POST['urladd2']) == true) {
	$submitter2 = $_POST['urladd2'];
	header('Location: http://'.$this_cache_detect.'?net=gnutella2&client='.$very_short_name2.'&version='.$just_cache_vs.'&update=1&url='.$submitter2);
	exit;
}
if (isset($_POST['urladd3']) == true) {
	$submitter3 = $_POST['urladd3'];
	header('Location: http://'.$this_cache_detect.'?net=kad&client='.$very_short_name2.'&version='.$just_cache_vs.'&update=1&url='.$submitter3);
	exit;
}
if ($other_nets_callout == 'other-nets') {
	$oth_count_hhg = 4;
	foreach($other_networks as $other_ch_nt_ll) {
		if (isset($_POST['urladd'.$oth_count_hhg]) == true) {
			$submitter_oth = $_POST['urladd'.$oth_count_hhg];
			header('Location: http://'.$this_cache_detect.'?net='.$other_ch_nt_ll.'&client='.$very_short_name2.'&version='.$just_cache_vs.'&update=1&url='.$submitter_oth);
			exit;
		}
		$oth_count_hhg++;
	}
}
function replace_code($name) {
	//Length Limiter:
	if (strlen($name) > 32) {
		$name = substr($name, 0, 32);
	}
	//Space Adder:
	$name2 = $name;
	(stripos($name, ' ') != 4) ? $name = substr($name2, 0, 4).' '.$name = substr($name2, 4) : $name = $name2;
	//Client Name Conversion:
	$name = str_ireplace('GNZL' , 'Gnoozle', $name);
	$name = str_ireplace('PGII' , 'Pocket G2', $name);
	$name = str_ireplace('LIME' , '<a href="http://limewire.com/">LimeWire</a>', $name);
	$name = str_ireplace('BEAR' , '<a href="http://en.wikipedia.org/wiki/BearShare">BearShare</a>', $name);
	$name = str_ireplace('RAZA' , '<a href="http://shareaza.sourceforge.net">Shareaza</a>', $name);
	$name = str_ireplace('RAZB' , '<a href="http://shareaza.sourceforge.net">Shareaza Beta</a>', $name);
	$name = str_ireplace('RZCB' , '<a href="http://shareazaplus.sourceforge.net/">ShareazaPlus</a>', $name);
	$name = str_ireplace('RAZL' , 'ShareazaLite', $name);
	$name = str_ireplace('FLOX' , '<a href="http://sourceforge.net/projects/flox/">Flox</a>', $name);
	$name = str_ireplace('DNLI' , '<a href="http://dianlei.com/">Dianlei</a>', $name);
	$name = str_ireplace('PNTH' , '<a href="http://pantheraproject.sourceforge.net/">Panthera Project</a>', $name);
	$name = str_ireplace('SNOW' , '<a href="http://www.frostwire.com/">Frostwire</a>', $name);
	$name = str_ireplace('MMMM' , '<a href="http://www.morpheus.com/">Morpheus</a>', $name);
	$name = str_ireplace('MRPH' , '<a href="http://www.morpheus.com/">Morpheus</a>', $name);
	$name = str_ireplace('COCO' , '<a href="http://www.alpha-programming.co.uk/software/cocognut/">CocoGnut</a>', $name);
	$name = str_ireplace('PHEX' , '<a href="http://www.phex.org">Phex</a>', $name);
	$name = str_ireplace('MESH' , '<a href="http://en.wikipedia.org/wiki/IMesh">iMesh</a>', $name);
	$name = str_ireplace('GOLD' , '<a href="http://www.aresgold.com/">Ares Gold</a>', $name);
	$name = str_ireplace('MLDK' , '<a href="http://mldonkey.sourceforge.net/Main_Page">MLDonkey</a>', $name);
	$name = str_ireplace('MUTE' , '<a href="http://mutella.sourceforge.net/">Mutella</a>', $name);
	$name = str_ireplace('MTLL' , '<a href="http://mutella.sourceforge.net/">Mutella</a>', $name);
	$name = str_ireplace('GIFT' , '<a href="http://gift.sourceforge.net/">giFT</a>', $name);
	$name = str_ireplace('QTEL' , '<a href="http://qtella.sourceforge.net/">Qtella</a>', $name);
	$name = str_ireplace('GNUC' , '<a href="http://www.gnucleus.com/Gnucleus/">Gnucleus </a>', $name);	//Client And Version All In Client Variable
	$name = str_ireplace('GDNA' , '<a href="http://www.gnucleus.com/GnucDNA/">GnucDNA</a>', $name);
	$name = str_ireplace('GNUT' , '<a href="http://www.mrob.com/gnut/">Gnut</a>', $name);
	$name = str_ireplace('AGIO' , '<a href="http://sourceforge.net/projects/agio">Adagio</a>', $name);
	$name = str_ireplace('iswip' , '<a href="http://www.hillmanminx.net/iswipe/">iSwipe </a>', $name);	//Client And Version All In Client Variable
	$name = str_ireplace('ACQL' , '<a href="http://acqlite.sourceforge.net/">Acqlite</a>', $name);
	$name = str_ireplace('ACQX' , '<a href="http://www.acquisitionx.com/">Acquisition</a>', $name);
	$name = str_ireplace('GTKG' , '<a href="http://gtk-gnutella.sourceforge.net/en/?page=news">GTK Gnutella</a>', $name);
	$name = str_ireplace('TFLS' , '<a href="http://www.trustyfiles.com/">TrustyFiles</a>', $name);
	$name = str_ireplace('NOVA' , '<a href="http://novap2p.sourceforge.net/">Nova P2P</a>', $name);
	$name = str_ireplace('KIWI' , '<a href="http://www.kiwialpha.com/">Kiwi Alpha</a>', $name);
	$name = str_ireplace('SWAP' , '<a href="http://www.revolutionarystuff.com/swapper/">Swapper</a>', $name);
	$name = str_ireplace('MNAP' , '<a href="http://mynapster.sourceforge.net/">MyNapster</a>', $name);
	$name = str_ireplace('JTEL' , '<a href="http://jtella.sourceforge.net/">JTella</a>', $name);
	$name = str_ireplace('FOXY' , '<a href="http://tw.gofoxy.net/">Foxy P2P</a>', $name);
	//GWC Name Conversion:
	$name = str_ireplace('GCII' , 'GWC / <a href="http://gwcii.sourceforge.net/">PHPGnuCacheII</a>', $name);
	$name = str_ireplace('CHTC' , 'GWC / CheaterCache', $name);
	$name = str_ireplace('TEST PGDBScan' , '<a href="http://gcachescan.jonatkins.com/">Jon Atkins GWC Scan</a>', $name);
	$name = str_ireplace('TEST BCON' , 'GWC / <a href="http://sourceforge.net/projects/beaconcache">Beacon Cache</a>', $name);
	$name = str_ireplace('TESTBazooka' , '<a href="http://www.bazookanetworks.com">Bazooka GWC</a>', $name);
	$name = str_ireplace('CANN' , 'Cannon', $name);
	$name = str_ireplace('JGWC' , '<a href="http://www1.mager.org/GWebCache/">Jums Web Cache</a>', $name);
	$name = str_ireplace('WURM' , '<a href="http://kevogod.trillinux.org/">Wurm Scanner</a>', $name);
	$name = str_ireplace('BAZK' , 'GWC / <a href="http://www.bazookanetworks.com">Bazooka</a>', $name);
	$name = str_ireplace('SKLL' , 'GWC / <a href="http://sourceforge.net/projects/skulls/">Skulls</a>', $name);
	$name = str_ireplace('BCII' , 'GWC / <a href="http://sourceforge.net/projects/beaconcache">Beacon Cache 2</a>', $name);
	$name = str_ireplace('BCON' , 'URL-ADD / <a href="http://sourceforge.net/projects/beaconcache">Beacon Cache</a>', $name);
	//GWC Test Ping Client Code:
	$name = str_ireplace('TEST 1.0' , 'GWC Ping', $name);
	$name = str_ireplace('TEST 1' , 'GWC Ping', $name);
	//Defaulting GWC Ping Conversion:
	$name = str_ireplace('TEST' , 'GWC Ping', $name);
	//Returning Output:
	return $name;
}
function replace_ping_code($name) {
	//Length Limiter:
	if (strlen($name) > 32) {
		$name = substr($name, 0, 32);
	}
	//GWC PONG Name Conversion:
	$name = str_ireplace('Cachechu' , '<a href="http://code.google.com/p/cachechu/">Cachechu</a>', $name);
	$name = str_ireplace('GWebCache' , '<a href="http://www.gnucleus.com/gwebcache/">GWebCache</a>', $name);
	$name = str_ireplace('jumswebcache' , '<a href="http://www1.mager.org/GWebCache/">jumswebcache</a>', $name);
	$name = str_ireplace('PHPGnuCacheII' , '<a href="http://gwcii.sourceforge.net/">PHPGnuCacheII</a>', $name);
	$name = str_ireplace('Beacon Cache' , '<a href="http://sourceforge.net/projects/beaconcache">Beacon Cache</a>', $name);
	$name = str_ireplace('Bazooka' , '<a href="http://www.bazookanetworks.com">Bazooka</a>', $name);
	$name = str_ireplace('Skulls' , '<a href="http://sourceforge.net/projects/skulls/">Skulls</a>', $name);
	//Returning Output:
	return $name;
}
function color_me_well() {
	//This function alternates the list backgrounds.
	global $colorama, $color_control1, $color_control2;
	if ($colorama == $color_control1) {
		$colorama = $color_control2;
	}
	else {
		$colorama = $color_control1;
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
///Checking for what view to display...
if (isset($_GET['netmain']) == true) {
	$display = 'main';			//Main
}
elseif (isset($_GET['nethost']) == true) {
	$display = 'hosts';			//Host Listings
}
elseif (isset($_GET['neturl']) == true) {
	$display = 'urls';			//URL Listings
}
elseif (isset($_GET['webstats']) == true && $stats_active == true) {
	$display = 'stats';			//Statistics
}
elseif (isset($_GET['netsupp']) == true) {
	$display = 'support';		//Support
}
else {
	$display = 'main';			//Main
}
///Color Control
$color_control1 = '#ECECEC';
$color_control2 = '#E3E3E3';
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title><?php echo ($cache_ver); ?></title>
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
<?php
//Super Awesome Information:    :P
echo('<!--Your IP: '.$incoming_ip." -->\r\n");
echo('<!--Detected Cache URL: '.$this_cache_detect." -->\r\n");
echo('<!--Set Cache URL: '.$cacheaddress." -->\r\n");
echo('<!--Your User-Agent: '.$user_agent_super_glob." -->\r\n");
?>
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
					<td class="light1">
						<a href="?netmain=1" class="nulled">Main</a> / 
 						<a href="?nethost=1" class="nulled">Hosts</a> /
						<a href="?neturl=1" class="nulled">Alternative Caches</a> /
<?php 
	if ($stats_active == true) {
 ?>
						<a href="?webstats=1" class="nulled">Cache Stats</a> /
<?php
	}
?>
						<a href="?netsupp=1" class="nulled">Support</a>
					</td>
				</tr>
<?php
if ($display == "main") {	//Main
?>
				<tr align="left">
					<td class="color2">
						<b>Cache Info:</b>
					</td>
				</tr>
<?php
	if ($personal_active == true) {
?>
				<tr align="left">
					<td bgcolor="#FFFFFF">
<?php
		if ($nickname == false) {
			$nickname = "None";
		}
		if ($nickname == true || $sitenamer == true || $email == true) {
			if ($nickname == true) {
				echo("<u>Maintainer:</u> ".$nickname."<br />\r\n");
			}
			if ($email == true) {
				echo("<u>Maintainer's Email:</u> ".$email."<br />\r\n");
			}
			if ($sitenamer == true) {
				echo("<u>Maintainer's Website:</u> <a href=\"".$sitenamer."\" class=\"nulled\"> ");
				echo("Click Here");
				echo("</a><br />\r\n");
			}
		}
		if(file_exists("info/running_since.dat") == false) {
			$aczzgf = fopen("info/running_since.dat", "w");
			flock($aczzgf, LOCK_EX);
			$date_running_since = gmdate("m/d/Y g:i:s A");
			fwrite($aczzgf, $date_running_since);
			flock($aczzgf, LOCK_UN);
			fclose($aczzgf);
		}
		if(file_exists("info/running_since.dat") == true) {
			$aczzgg = fopen("info/running_since.dat", "r+");
			flock($aczzgg, LOCK_EX);
			$date_run_sic = file("info/running_since.dat");
			flock($aczzgg, LOCK_UN);
			fclose($aczzgg);
			echo("<u>Running Since:</u> ".$date_run_sic[0]."\r\n");
		}
?>
					</td>
				</tr>
<?php
	}
?>
				<tr align="left">
					<td class="color3">
						<b>Cache Build: </b><font color="#FF7777"><?php echo($cache_ver); ?></font>
					</td>
				</tr>
				<tr align="left">
					<td class="color2">
						<b>Networks Enabled: </b><font color="#7777FF">
<?php
//Detecting The Networks Enabled:
	if ($g1_active == true || $g2_active == true || $kad_active == true || $other_nets_callout == true) {
		if ($g1_active == true) {
			$network_total_arr[] = "Gnutella";
			}
		if ($g2_active == true) {
			$network_total_arr[] = "Gnutella2";
		}
		if ($kad_active == true) {
			$network_total_arr[] = "Kad";
		}
		if ($other_nets_callout == "other-nets") {
			foreach($other_networks as $extended_networkaa) {
				$network_total_arr[] = $extended_networkaa;
			}
		}
		$imploded_all_nets = implode(", ", $network_total_arr);
		echo($imploded_all_nets);
	}
	else {
		echo("None");
	}
?>
						</font>
					</td>
				</tr>
<?php
}
if ($display == "hosts") {	//Host Listings
?>
				<tr align="left">
					<td class="color2">
						<b>Host Listings:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<table>
							<tr align="left">
								<td valign="top">
									<table>
										<tr align="left">
											<td bgcolor="#DDDDFF">
												<u><b>Host Detect  (leaves):</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Age(H:M:S):</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Client Engine:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Date Added:</b></u>
											</td>
										</tr>
<?php
		$abcde = time();
		$colorama = $color_control2;
		if ($g1_active == true) {
			control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			if(file_exists("gnutella/hosts/store.dat") == false) {
				$stadarwats = fopen("gnutella/hosts/store.dat", "w");
				flock($stadarwats, LOCK_EX);
				flock($stadarwats, LOCK_UN);
				fclose($stadarwats);
			}
			$stats = fopen("gnutella/hosts/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads1 = file("gnutella/hosts/store.dat");
			$stats_file_reads1 = str_replace("\r\n", "", $stats_file_reads1);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta = count($stats_file_reads1);
			$dd_countb = $dd_counta;
			while ($dd_counta >= 0) {
				$dd_counta--;
				list($stats_file_host[$dd_counta], $stats_file_age[$dd_counta], , $host1_engine[$dd_counta], $host1_date[$dd_counta], $leavod1[$dd_counta]) = explode("|", $stats_file_reads1[$dd_counta]);
				$host1_engine[$dd_counta] = replace_code($host1_engine[$dd_counta]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella:</b></center></td></tr>\r\n");
			foreach ($stats_file_host as $hosted) {
				if ($hosted != null) {
					$dd_countb--;
					$now = $abcde - $stats_file_age[$dd_countb];
					$now_hour = $now / 3600;
					$now_hour = floor($now_hour);
					if ($now - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme = $now_hour.":".$now_minute.":".$now_second;
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"gnutella:host:".$hosted."\">".$hosted."</a> ".$leavod1[$dd_countb]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme."</td><td bgcolor=\"".$colorama."\">".$host1_engine[$dd_countb]."</td><td bgcolor=\"".$colorama."\">".$host1_date[$dd_countb]."</td></tr>\r\n");
				}
			}
		}
		if ($g2_active == true) {
			control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			if(file_exists("gnutella2/hosts/store.dat") == false) {
				$stadarwats2 = fopen("gnutella2/hosts/store.dat", "w");
				flock($stadarwats2, LOCK_EX);
				flock($stadarwats2, LOCK_UN);
				fclose($stadarwats2);
			}
			$stats = fopen("gnutella2/hosts/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads2 = file("gnutella2/hosts/store.dat");
			$stats_file_reads2 = str_replace("\r\n", "", $stats_file_reads2);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta1 = count($stats_file_reads2);
			$dd_countb1 = $dd_counta1;
			while ($dd_counta1 >= 0) {
				$dd_counta1--;
				list($stats_file_host2[$dd_counta1], $stats_file_age2[$dd_counta1], , $host2_engine[$dd_counta1], $host2_date[$dd_counta1], $leavod2[$dd_counta1]) = explode("|", $stats_file_reads2[$dd_counta1]);
				$host2_engine[$dd_counta1] = replace_code($host2_engine[$dd_counta1]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella2:</b></center></td></tr>\r\n");
			foreach ($stats_file_host2 as $hosted2) {
				if ($hosted2 != null) {
					$dd_countb1--;
					$now2 = $abcde - $stats_file_age2[$dd_countb1];
					$now_hour = $now2 / 3600;
					$now_hour = floor($now_hour);
					if ($now2 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now2 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme2 = $now_hour.":".$now_minute.":".$now_second;
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"gnutella:host:".$hosted2."\">".$hosted2."</a> ".$leavod2[$dd_countb1]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme2."</td><td bgcolor=\"".$colorama."\">".$host2_engine[$dd_countb1]."</td><td bgcolor=\"".$colorama."\">".$host2_date[$dd_countb1]."</td></tr>\r\n");
				}
			}
		}
		if ($kad_active == true) {
			control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			if(file_exists("kad/hosts/store.dat") == false) {
				$stadarwats2 = fopen("kad/hosts/store.dat", "w");
				flock($stadarwats2, LOCK_EX);
				flock($stadarwats2, LOCK_UN);
				fclose($stadarwats2);
			}
			$stats = fopen("kad/hosts/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads6 = file("kad/hosts/store.dat");
			$stats_file_reads6 = str_replace("\r\n", "", $stats_file_reads6);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta6 = count($stats_file_reads6);
			$dd_countb6 = $dd_counta6;
			while ($dd_counta6 >= 0) {
				$dd_counta6--;
				list($stats_file_host6[$dd_counta6], $stats_file_age6[$dd_counta6], , $host6_engine[$dd_counta6], $host6_date[$dd_counta6], $leavod6[$dd_counta6]) = explode("|", $stats_file_reads6[$dd_counta6]);
				$host6_engine[$dd_counta6] = replace_code($host6_engine[$dd_counta6]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Kad:</b></center></td></tr>\r\n");
			foreach ($stats_file_host6 as $hosted6) {
				if ($hosted6 != null) {
					$dd_countb6--;
					$now6 = $abcde - $stats_file_age6[$dd_countb6];
					$now_hour = $now6 / 3600;
					$now_hour = floor($now_hour);
					if ($now6 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now6 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme3 = $now_hour.":".$now_minute.":".$now_second;
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"kad:host:".$hosted6."\">".$hosted6."</a> ".$leavod6[$dd_countb6]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme3."</td><td bgcolor=\"".$colorama."\">".$host6_engine[$dd_countb6]."</td><td bgcolor=\"".$colorama."\">".$host6_date[$dd_countb6]."</td></tr>\r\n");
				}
			}
		}
		if ($other_nets_callout == "other-nets") {
			foreach($other_networks as $other_ch_nt_ll) {
				$other_ch_nt_lll = $other_ch_nt_ll;
				$other_ch_nt_ll = strtolower($other_ch_nt_ll);
				control_ip($other_ch_nt_ll, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
				if(file_exists($other_ch_nt_ll."/hosts/store.dat") == false) {
					$stadarwats2 = fopen($other_ch_nt_ll."/hosts/store.dat", "w");
					flock($stadarwats2, LOCK_EX);
					flock($stadarwats2, LOCK_UN);
					fclose($stadarwats2);
				}
				$stats = fopen($other_ch_nt_ll."/hosts/store.dat", "r+");
				flock($stats, LOCK_EX);
				$stats_file_reads10 = file($other_ch_nt_ll."/hosts/store.dat");
				$stats_file_reads10 = str_replace("\r\n", "", $stats_file_reads10);
				flock($stats, LOCK_UN);
				fclose($stats);
				$dd_counta10 = count($stats_file_reads10);
				$dd_countb10 = $dd_counta10;
				$stats_file_host10 = array();
				while ($dd_counta10 >= 0) {
					$dd_counta10--;
					list($stats_file_host10[$dd_counta10], $stats_file_age10[$dd_counta10], , $host10_engine[$dd_counta10], $host10_date[$dd_counta10], $leavod10[$dd_counta10]) = explode("|", $stats_file_reads10[$dd_counta10]);
					$host10_engine[$dd_counta10] = replace_code($host10_engine[$dd_counta10]);
				}
				echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>".$other_ch_nt_lll.":</b></center></td></tr>\r\n");
				foreach ($stats_file_host10 as $hosted10) {
					if ($hosted10 != null) {
						$dd_countb10--;
						$now10 = $abcde - $stats_file_age10[$dd_countb10];
						$now_hour = $now10 / 3600;
						$now_hour = floor($now_hour);
						if ($now10 - ($now_hour * 3600) >= 0) {
							$now_minute_handle = $now10 - ($now_hour * 3600);
						}
						$now_minute = $now_minute_handle / 60;
						$now_minute = floor($now_minute);
						if ($now_minute_handle - ($now_minute * 60) >= 0) {
							$now_second = $now_minute_handle - ($now_minute * 60);
						}
						$webfront_livetme4 = $now_hour.":".$now_minute.":".$now_second;
						color_me_well();
						echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$other_ch_nt_ll.":host:".$hosted10."\">".$hosted10."</a> ".$leavod10[$dd_countb10]."</td><td bgcolor=\"".$colorama."\">".$webfront_livetme4."</td><td bgcolor=\"".$colorama."\">".$host10_engine[$dd_countb10]."</td><td bgcolor=\"".$colorama."\">".$host10_date[$dd_countb10]."</td></tr>\r\n");
					}
				}
			}
		}
?>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
<?php
}
if ($display == "urls") {	//URL Listings
?>
				<tr align="left">
					<td class="color2">
						<b>URL Listings:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<table>
							<tr align="left">
								<td valign="top">
									<table>
										<tr align="left">
											<td bgcolor="#DDDDFF">
												<u><b>URL Detect:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Age(H:M:S):</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Cache Name:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Submission By:</b></u>
											</td>
											<td bgcolor="#DDDDFF">
												<u><b>Date Added:</b></u>
											</td>
										</tr>
<?php
		$abcdef = time();
		$colorama = $color_control2;
		if ($g1_active == true) {
			control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			if(file_exists("gnutella/caches/good/store.dat") == false) {
				$stahgfgfgfgfgfgfg = fopen("gnutella/caches/good/store.dat", "w");
				flock($stahgfgfgfgfgfgfg, LOCK_EX);
				flock($stahgfgfgfgfgfgfg, LOCK_UN);
				fclose($stahgfgfgfgfgfgfg);
			}
			$stats = fopen("gnutella/caches/good/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads3 = file("gnutella/caches/good/store.dat");
			$stats_file_reads3 = str_replace("\r\n", "", $stats_file_reads3);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta2 = count($stats_file_reads3);
			$dd_countb2 = $dd_counta2;
			while ($dd_counta2 >= 0) {
				$dd_counta2--;
				list($stats_file_host3[$dd_counta2], $stats_file_age3[$dd_counta2], $host3_engine[$dd_counta2], $host3_date[$dd_counta2], $pong_hits_4_jesus[$dd_counta2]) = explode("|", $stats_file_reads3[$dd_counta2]);
				$host3_engine[$dd_counta2] = replace_code($host3_engine[$dd_counta2]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella:</b></center></td></tr>\r\n");
			foreach ($stats_file_host3 as $hosted3) {
				if ($hosted3 != null) {
					$dd_countb2--;
					$now3 = $abcdef - $stats_file_age3[$dd_countb2];
					$now_hour = $now3 / 3600;
					$now_hour = floor($now_hour);
					if ($now3 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now3 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme4 = $now_hour.":".$now_minute.":".$now_second;
					$pong_hits_4_jesus[$dd_countb2] = replace_ping_code($pong_hits_4_jesus[$dd_countb2]);
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted3."\">".$hosted3."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme4."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus[$dd_countb2]."</td><td bgcolor=\"".$colorama."\">".$host3_engine[$dd_countb2]."</td><td bgcolor=\"".$colorama."\">".$host3_date[$dd_countb2]."</td></tr>\r\n");
				}
			}
		}
		if ($g2_active == true) {
			control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			if(file_exists("gnutella2/caches/good/store.dat") == false) {
				$stajtttats = fopen("gnutella2/caches/good/store.dat", "w");
				flock($stajtttats, LOCK_EX);
				flock($stajtttats, LOCK_UN);
				fclose($stajtttats);
			}
			$stats = fopen("gnutella2/caches/good/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads4 = file("gnutella2/caches/good/store.dat");
			$stats_file_reads4 = str_replace("\r\n", "", $stats_file_reads4);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta3 = count($stats_file_reads4);
			$dd_countb3 = $dd_counta3;
			while ($dd_counta3 >= 0) {
				$dd_counta3--;
				list($stats_file_host4[$dd_counta3], $stats_file_age4[$dd_counta3], $host4_engine[$dd_counta3], $host4_date[$dd_counta3], $pong_hits_4_jesus1[$dd_counta3]) = explode("|", $stats_file_reads4[$dd_counta3]);
				$host4_engine[$dd_counta3] = replace_code($host4_engine[$dd_counta3]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Gnutella2:</b></center></td></tr>\r\n");
			foreach ($stats_file_host4 as $hosted4) {
				if ($hosted4 != null) {
					$dd_countb3--;
					$now4 = $abcdef - $stats_file_age4[$dd_countb3];
					$now_hour = $now4 / 3600;
					$now_hour = floor($now_hour);
					if ($now4 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now4 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme5 = $now_hour.":".$now_minute.":".$now_second;
					$pong_hits_4_jesus1[$dd_countb3] = replace_ping_code($pong_hits_4_jesus1[$dd_countb3]);
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted4."\">".$hosted4."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme5."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus1[$dd_countb3]."</td><td bgcolor=\"".$colorama."\">".$host4_engine[$dd_countb3]."</td><td bgcolor=\"".$colorama."\">".$host4_date[$dd_countb3]."</td></tr>\r\n");
				}
			}
		}
		if ($kad_active == true) {
			control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			if(file_exists("kad/caches/good/store.dat") == false) {
				$stajtttats = fopen("kad/caches/good/store.dat", "w");
				flock($stajtttats, LOCK_EX);
				flock($stajtttats, LOCK_UN);
				fclose($stajtttats);
			}
			$stats = fopen("kad/caches/good/store.dat", "r+");
			flock($stats, LOCK_EX);
			$stats_file_reads5 = file("kad/caches/good/store.dat");
			$stats_file_reads5 = str_replace("\r\n", "", $stats_file_reads5);
			flock($stats, LOCK_UN);
			fclose($stats);
			$dd_counta5 = count($stats_file_reads5);
			$dd_countb5 = $dd_counta5;
			while ($dd_counta5 >= 0) {
				$dd_counta5--;
				list($stats_file_host5[$dd_counta5], $stats_file_age5[$dd_counta5], $host5_engine[$dd_counta5], $host5_date[$dd_counta5], $pong_hits_4_jesus2[$dd_counta5]) = explode("|", $stats_file_reads5[$dd_counta5]);
				$host5_engine[$dd_counta5] = replace_code($host5_engine[$dd_counta5]);
			}
			echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>Kad:</b></center></td></tr>\r\n");
			foreach ($stats_file_host5 as $hosted5) {
				if ($hosted5 != null) {
					$dd_countb5--;
					$now5 = $abcdef - $stats_file_age5[$dd_countb5];
					$now_hour = $now5 / 3600;
					$now_hour = floor($now_hour);
					if ($now5 - ($now_hour * 3600) >= 0) {
						$now_minute_handle = $now5 - ($now_hour * 3600);
					}
					$now_minute = $now_minute_handle / 60;
					$now_minute = floor($now_minute);
					if ($now_minute_handle - ($now_minute * 60) >= 0) {
						$now_second = $now_minute_handle - ($now_minute * 60);
					}
					$webfront_livetme6 = $now_hour.":".$now_minute.":".$now_second;
					$pong_hits_4_jesus2[$dd_countb5] = replace_ping_code($pong_hits_4_jesus2[$dd_countb5]);
					color_me_well();
					echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted5."\">".$hosted5."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme6."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus2[$dd_countb5]."</td><td bgcolor=\"".$colorama."\">".$host5_engine[$dd_countb5]."</td><td bgcolor=\"".$colorama."\">".$host5_date[$dd_countb5]."</td></tr>\r\n");
				}
			}
		}
		if ($other_nets_callout == "other-nets") {
			foreach($other_networks as $other_ch_nt_ll) {
				$other_ch_nt_lll = $other_ch_nt_ll;
				$other_ch_nt_ll = strtolower($other_ch_nt_ll);
				control_url($other_ch_nt_ll, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
				if(file_exists($other_ch_nt_ll."/caches/good/store.dat") == false) {
					$stajtttats = fopen($other_ch_nt_ll."/caches/good/store.dat", "w");
					flock($stajtttats, LOCK_EX);
					flock($stajtttats, LOCK_UN);
					fclose($stajtttats);
				}
				$stats = fopen($other_ch_nt_ll."/caches/good/store.dat", "r+");
				flock($stats, LOCK_EX);
				$stats_file_reads20 = file($other_ch_nt_ll."/caches/good/store.dat");
				$stats_file_reads20 = str_replace("\r\n", "", $stats_file_reads20);
				flock($stats, LOCK_UN);
				fclose($stats);
				$dd_counta20 = count($stats_file_reads20);
				$dd_countb20 = $dd_counta20;
				$stats_file_host20 = array();
				while ($dd_counta20 >= 0) {
					$dd_counta20--;
					list($stats_file_host20[$dd_counta20], $stats_file_age20[$dd_counta20], $host20_engine[$dd_counta20], $host20_date[$dd_counta20], $pong_hits_4_jesus20[$dd_counta20]) = explode("|", $stats_file_reads20[$dd_counta20]);
					$host20_engine[$dd_counta20] = replace_code($host20_engine[$dd_counta20]);
				}
				echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"#AFAFCC\" colspan=\"5\"><center><b>".$other_ch_nt_lll.":</b></center></td></tr>\r\n");
				foreach ($stats_file_host20 as $hosted20) {
					if ($hosted20 != null) {
						$dd_countb20--;
						$now20 = $abcdef - $stats_file_age20[$dd_countb20];
						$now_hour = $now20 / 3600;
						$now_hour = floor($now_hour);
						if ($now20 - ($now_hour * 3600) >= 0) {
							$now_minute_handle = $now20 - ($now_hour * 3600);
						}
						$now_minute = $now_minute_handle / 60;
						$now_minute = floor($now_minute);
						if ($now_minute_handle - ($now_minute * 60) >= 0) {
							$now_second = $now_minute_handle - ($now_minute * 60);
						}
						$webfront_livetme6 = $now_hour.":".$now_minute.":".$now_second;
						$pong_hits_4_jesus20[$dd_countb20] = replace_ping_code($pong_hits_4_jesus20[$dd_countb20]);
						color_me_well();
						echo ("\t\t\t\t\t\t\t\t\t\t"."<tr align=\"left\"><td bgcolor=\"".$colorama."\"><a href=\"".$hosted20."\">".$hosted20."</a></td><td bgcolor=\"".$colorama."\">".$webfront_livetme6."</td><td bgcolor=\"".$colorama."\">".$pong_hits_4_jesus20[$dd_countb20]."</td><td bgcolor=\"".$colorama."\">".$host20_engine[$dd_countb20]."</td><td bgcolor=\"".$colorama."\">".$host20_date[$dd_countb20]."</td></tr>\r\n");
					}
				}
				$dd_counta20 = count($stats_file_reads20);
				while ($dd_counta20 >= 0) {
					$dd_counta20--;
					$stats_file_host20[$dd_counta20] = false;
					$stats_file_age20[$dd_counta20] = false;
					$host20_engine[$dd_counta20] = false;
					$host20_date[$dd_counta20] = false;
					$pong_hits_4_jesus20[$dd_counta20] = false;
				}
			}
		}
?>
									</table>
									<br />
<?php
		if ($g1_active == true) {
?>
									<center>
										<label for="urladd">Add A Gnutella Cache:</label>
										<form method="post" action="">
											<input name="urladd" type="text" id="urladd" />
											<input name="urladder" id="urladder" type="submit" value="Add A G1 Cache" />
										</form>
									</center>
<?php
		}
		if ($g2_active == true) {
?>
									<center>
										<label for="urladd2">Add A Gnutella2 Cache:</label>
										<form method="post" action="">
											<input name="urladd2" type="text" id="urladd2" />
											<input name="urladder2" id="urladder2" type="submit" value="Add A G2 Cache" />
										</form>
									</center>
<?php
		}
		if ($kad_active == true) {
?>
									<center>
										<label for="urladd3">Add A Kad Cache:</label>
										<form method="post" action="">
											<input name="urladd3" type="text" id="urladd3" />
											<input name="urladder3" id="urladder3" type="submit" value="Add A Kad Cache" />
										</form>
									</center>
<?php
		}
		if ($other_nets_callout == "other-nets") {
			$oth_count_hhg = 4;
			foreach($other_networks as $other_ch_nt_ll) {
				echo("\t\t\t\t\t\t\t"."<center>\r\n");
				echo("\t\t\t\t\t\t\t\t"."<label for=\"urladd".$oth_count_hhg."\">Add A ".$other_ch_nt_ll." Cache:</label>\r\n");
				echo("\t\t\t\t\t\t\t\t"."<form method=\"post\" action=\"\">\r\n");
				echo("\t\t\t\t\t\t\t\t\t"."<input name=\"urladd".$oth_count_hhg."\" type=\"text\" id=\"urladd".$oth_count_hhg."\" />\r\n");
				echo("\t\t\t\t\t\t\t\t\t"."<input name=\"urladder".$oth_count_hhg."\" id=\"urladder".$oth_count_hhg."\" type=\"submit\" value=\"Add A ".$other_ch_nt_ll." Cache\" />\r\n");
				echo("\t\t\t\t\t\t\t"."</form></center>\r\n");
				$oth_count_hhg++;
			}
		}
?>
								</td>
							</tr>
						</table>
					</td>
				</tr>
<?php
}
if ($display == "stats") {	//Cache Stats
	if ($stats_active == true) {
		if (file_exists("info/statistics/requests_total.dat") == false) {
			$stahhghha = fopen("info/statistics/requests_total.dat", "w");
			flock($stahhghha, LOCK_EX);
			flock($stahhghha, LOCK_UN);
			fclose($stahhghha);
		}
		$stats = fopen("info/statistics/requests_total.dat", "r+");
		flock($stats, LOCK_EX);
		$stats_total = file("info/statistics/requests_total.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		if (file_exists("info/statistics/extended_total.dat") == false) {
			$stahhghhaw = fopen("info/statistics/extended_total.dat", "w");
			flock($stahhghhaw, LOCK_EX);
			flock($stahhghhaw, LOCK_UN);
			fclose($stahhghhaw);
		}
		$stats = fopen("info/statistics/extended_total.dat", "r+");
		flock($stats, LOCK_EX);
		$stats_ext = file("info/statistics/extended_total.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		$stats_hour = stats_hour();
		$stats_update = stats_update();
		if (file_exists("info/statistics/warnings.dat") == false) {
			$stajkljkljl = fopen("info/statistics/warnings.dat", "w");
			flock($stajkljkljl, LOCK_EX);
			flock($stajkljkljl, LOCK_UN);
			fclose($stajkljkljl);
		}
		$stats = fopen("info/statistics/warnings.dat", "r+");
		flock($stats, LOCK_EX);
		$warnings_cou = file("info/statistics/warnings.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		$warnings_carry = $warnings_cou[0];
		if (file_exists("info/statistics/poison.dat") == false) {
			$stajkljkljffdd = fopen("info/statistics/poison.dat", "w");
			flock($stajkljkljffdd, LOCK_EX);
			flock($stajkljkljffdd, LOCK_UN);
			fclose($stajkljkljffdd);
		}
		if ($poisoning_active == true) {
			$stats = fopen("info/statistics/poison.dat", "r+");
			flock($stats, LOCK_EX);
			$poisoning_cou = file("info/statistics/poison.dat");
			flock($stats, LOCK_UN);
			fclose($stats);
			$poisoning_carry = $poisoning_cou[0];
		}
		else {
			$poisoning_carry = "<font color=\"red\"> OFF</font>\r\n";
		}
		if ($flood_active == true) {
			$flood_iftrue = "<font color=\"green\"> ON</font>\r\n";
		}
		else {
			$flood_iftrue = "<font color=\"red\"> OFF</font>\r\n";
		}
?>
				<tr align="left">
					<td class="color2">
						<b>Cache Stats:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#DBDBDB">
						<b>General Stats:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Hits:</u> <?php
		if(file_exists("info/statistics/spec1.dat") == false) {
			$stahkhk = fopen("info/statistics/spec1.dat", "w");
			flock($stahkhk, LOCK_EX);
			flock($stahkhk, LOCK_UN);
			fclose($stahkhk);
		}
		$stats = fopen("info/statistics/spec1.dat", "r+");
		flock($stats, LOCK_EX);
		$read1 = file("info/statistics/spec1.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		if(file_exists("info/statistics/spec2.dat") == false) {
			$stahkhka = fopen("info/statistics/spec2.dat", "w");
			flock($stahkhka, LOCK_EX);
			flock($stahkhka, LOCK_UN);
			fclose($stahkhka);
		}
		$stats = fopen("info/statistics/spec2.dat", "r+");
		flock($stats, LOCK_EX);
		$read2 = file("info/statistics/spec2.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		$hits_tota_add = $read1[0] + $read2[0];
		echo ($hits_tota_add."\r\n");
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Core Requests:</u> <?php
					if ($stats_total[0] > 0) {
						echo ($stats_total[0]."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Core Requests An Hour:</u> <?php
					if ($stats_hour > 0) {
						echo ($stats_hour."\r\n");
					}
					else {
						echo ("0");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Core Requests A Minute:</u> <?php
					if ($stats_hour > 0) {
						$per_minu_rnd = $stats_hour / 60;
						$per_minu_rnd2 = round($per_minu_rnd, 8);
						echo ($per_minu_rnd2."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Extended Requests Total:</u> <?php
					if ($stats_ext[0] > 0) {
						echo ($stats_ext[0]."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Updates An Hour:</u> <?php
					if ($stats_update > 0) {
						echo ($stats_update."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Warnings:</u> <?php
					if ($warnings_carry > 0) {
						echo ($warnings_carry."\r\n");
					}
					else {
						echo ("0\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Total Poisoning Prevents:</u> <?php
					if ($poisoning_carry > 0) {
						echo ("<font color=\"red\">".$poisoning_carry."</font>\r\n");
					}
					else {
						echo ("<font color=\"red\">"."0"."</font>\r\n");
					}
?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<u>Flood Protection:</u> <?php echo ($flood_iftrue."\r\n"); ?>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<br />
						<center><p><b>Total Hits By Specification:</b></p></center>
						<center>
                            <table>
                                <tr align="left">
                                    <td bgcolor="#DDDDFF">
                                        Spec. 1:
                                    </td>
                                    <td bgcolor="#DDDDFF">
                                        Spec. 2:
                                    </td>
                                </tr>
                                <tr align="left">
                                    <td bgcolor="#ECECEC"> <?php
		if (file_exists("info/statistics/spec1.dat") == false) {
			$stahkhk = fopen("info/statistics/spec1.dat", "w");
			flock($stahkhk, LOCK_EX);
			flock($stahkhk, LOCK_UN);
			fclose($stahkhk);
		}
		$stats = fopen("info/statistics/spec1.dat", "r+");
		flock($stats, LOCK_EX);
		$read1 = file("info/statistics/spec1.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		echo($read1[0]."\r\n");
?>
                                    </td>
                                    <td bgcolor="#ECECEC"> <?php
		if (file_exists("info/statistics/spec2.dat") == false) {
			$stahkh = fopen("info/statistics/spec2.dat", "w");
			flock($stahkh, LOCK_EX);
			flock($stahkh, LOCK_UN);
			fclose($stahkh);
		}
		$stats = fopen("info/statistics/spec2.dat", "r+");
		flock($stats, LOCK_EX);
		$read2 = file("info/statistics/spec2.dat");
		flock($stats, LOCK_UN);
		fclose($stats);
		echo($read2[0]."\r\n");
?>
									</td>
                                </tr>
                            </table>
                        </center>
						<br />
						<center><p><b>Hits Per Network:</b></p></center>
						<center>
                            <table>
<?php
										if ($g1_callout == "gnutella") {
?>
								<tr align="left">
									<td bgcolor="#DDDDFF">
<?php
										echo("Gnutella\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
											echo(read_net_hits('gnutella'));
?>
									</td>
                                 </tr>
<?php
										}
										if ($g2_callout == "gnutella2") {
?>
								<tr align="left">
									<td bgcolor="#DDDDFF">
<?php
											echo("Gnutella2\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
											echo(read_net_hits('gnutella2'));
?>
									</td>
                                 </tr>
<?php
										}
										if ($kad_callout == "kad") {
?>								<tr align="left">
									<td bgcolor="#DDDDFF">

<?php
											echo("Kad\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
											echo(read_net_hits('kad'));
?>
									</td> 
                                 </tr>
<?php
										}
										if ($other_nets_callout == "other-nets") {
											foreach($other_networks as $other_net_known) {
												$other_net_known = strtolower($other_net_known);
?>								<tr align="left">
									<td bgcolor="#DDDDFF">

<?php
												echo($other_net_known."\r\n");
?>
									</td>
                                    <td bgcolor="#ECECEC">
<?php                                    
												echo(read_net_hits($other_net_known));
?>
									</td> 
                                 </tr>
<?php
											}
										}
?>
                            </table>
                        </center>
						<br />
						<center><p><b>Per-Client Hits:</b></p></center>
						<center>
							<table>
<?php
		echo(read_clients($throttled_stats_clients));	//The Client Hits Table
?>
							</table>
						</center>
					</td>
				</tr>
<?php
		}
	}
if ($display == "support") {	//Network Info
?>
				<tr align="left">
					<td class="color2">
						<b>Support:</b>
					</td>
				</tr>
				<tr align="left">
					<td bgcolor="#FFFFFF">
						<b>GWC References:</b>
						<br />
						GWC spec. 1 reference: <a href="http://gnucleus.sourceforge.net/gwebcache/specs.html">Click Here</a><br />
						GWC spec. 2 reference: <a href="http://gnucleus.sourceforge.net/gwebcache/newgwc.html">Click Here</a><br />
						<br />
						<b>GWC Trackers:</b>
						<br />
						The Jonatkins Gnutella Scanner: <a href="http://gcachescan.jonatkins.com/">Click Here</a><br />
						The WURM Multi-Network Scanner: <a href="http://kevogod.trillinux.org/">Click Here</a><br />
						<br />
						<b>Beacon Cache:</b>
						<br />
						Project Page: <a href="http://sourceforge.net/projects/beaconcache/">Click Here</a>
					</td>
				</tr>
<?php
}
?>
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