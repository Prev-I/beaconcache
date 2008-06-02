<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
//###################
//Kickstart Script:
//###################
/////////Finding Beacon's Central Folder:
//Current Folder:
$curr_location = $_SERVER["PHP_SELF"];				//Folder of gwc.php
$curr_location = str_ireplace("setup/kickstart.php", "", $curr_location);
//Server Name Detect:
if ($_SERVER["SERVER_NAME"] != false) {
	//$curr_name = $_SERVER["SERVER_NAME"];
}
else {
	//$curr_name = $_SERVER["HTTP_HOST"];
}
$curr_name = "";
//Server Port Detect:
if ($_SERVER["SERVER_PORT"] != false) {
	$curr_port = $_SERVER["SERVER_PORT"];
}
else {
	$curr_port = 80;
}
//Server Address Detect:
if ($curr_port == 80) {
	$this_cache_detect = $curr_name.$curr_location;
}
elseif ($curr_port != 80) {
	$this_cache_detect = $curr_name.":".$curr_port.$curr_location;
}
//Making sure files exist...
if(file_exists($this_cache_detect."gnutella/hosts/store.dat") == false) {
	$altcreate = fopen($this_cache_detect."gnutella/hosts/store.dat", "x");
	flock($altcreate, LOCK_EX);
	flock($altcreate, LOCK_UN);
	fclose($altcreate);
}
if(file_exists($this_cache_detect."gnutella2/hosts/store.dat") == false) {
	$altcreate2 = fopen($this_cache_detect."gnutella2/hosts/store.dat", "x");
	flock($altcreate2, LOCK_EX);
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
}
if(file_exists($this_cache_detect."kad/hosts/store.dat") == false) {
	$altcreate2 = fopen($this_cache_detect."kad/hosts/store.dat", "x");
	flock($altcreate2, LOCK_EX);
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
}
//Including the write-to-file function:
require $this_cache_detect."networking/handling/write.php";
//GWC Connect Script:
require $this_cache_detect."networking/handling/connect.php";
///////////Skimming GET Variables Of PHP Escape Codes:
function remove_escapes($task_str) {
	$task_str = str_ireplace("\r", "", $task_str);
	$task_str = str_ireplace("\n", "", $task_str);
	$task_str = str_ireplace("\0", "", $task_str);
	$task_str = str_ireplace("\v", "", $task_str);
	$task_str = str_ireplace("\f", "", $task_str);
	$task_str = str_ireplace("\t", "", $task_str);
	$task_str = str_ireplace("|", "", $task_str);
	return $task_str;
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>Kickstart Beacon Cache</title>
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
					<b>Kickstart Guide:</b>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<br />
					<div align="left">	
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