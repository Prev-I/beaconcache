<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>PHP and System Precheck for Beacon Cache</title>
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
					<b>Looking For Required Functions:</b>
				</td>
			</tr>
			<tr align="left">
				<td bgcolor="#FFFFFF">
					<br />
					<div align="left">
					Checking fsockopen: <?php
						function canwrite_question($errno, $errstr) { 
							//Nothing to see...
						}
						set_error_handler("canwrite_question");	
						$problematic = false;
						if (function_exists("fsockopen") == true) {
							$url_1 = "google.com";
							$url_2 = "digg.com";
							$url_3 = "aol.com";
							$eighty = 80;
							$fsock_test = @fsockopen($url_1, $eighty, $errno, $errstr, 60);
							if ($fsock_test == false) {
								$fsock_test2 = @fsockopen($url_2, $eighty, $errno, $errstr, 60);
							}
							if ($fsock_test2 == false) {
								$fsock_test3 = @fsockopen($url_3, $eighty, $errno, $errstr, 60);
							}
							if ($fsock_test == true) {
								echo("<font color=\"green\">Operational</font>");
								$success_ping = true;
								fclose($fsock_test);
							}
							elseif ($fsock_test2 == true) {
								echo("<font color=\"green\">Operational</font>");
								$success_ping = true;
								fclose($fsock_test2);
							}
							elseif ($fsock_test3 == true) {
								echo("<font color=\"green\">Operational</font>");
								$success_ping = true;
								fclose($fsock_test3);
							}
							if ($success_ping == false) {
								echo("<font color=\"red\">ERROR - Failed Ping - You'll need to disable fsockopen in the settings and/or installer.</font>");
								$problematic = true;
							}
						}
						else {
							echo("<font color=\"red\">ERROR - Doesn't Exist - You'll need to disable fsockopen in the settings and/or installer.</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking phpversion: <?php
						if (function_exists("phpversion") == true) {
							$phpvs_detect_dirty = phpversion();
							$phpvs_detect_cleaned = substr($phpvs_detect_dirty, 0, 1);
							if ($phpvs_detect_cleaned < "5") {
								echo("<font color=\"red\">ERROR: Outdated PHP Build</font><br />PHP Series Detected: <font color=\"red\">".$phpvs_detect_cleaned."</font>");
							}
							elseif ($phpvs_detect_cleaned >= "5") {
								echo("<font color=\"green\">Operational</font><br />PHP Series Detected: <font color=\"green\">".$phpvs_detect_cleaned."</font>");
							}
							else {
								echo("<font color=\"red\">ERROR: Couldn't detect the PHP version</font>");
							}
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking header: <?php
						if (function_exists("header") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking time: <?php
						if (function_exists("time") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking mkdir: <?php
						if (function_exists("mkdir") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking file_exists: <?php
						if (function_exists("file_exists") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking filesize: <?php
						if (function_exists("filesize") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking fopen: <?php
						if (function_exists("fopen") == true) {
							if(file_exists("test.dat") == false) {
								$acc = fopen("test.dat", "x");
								flock($acc, LOCK_EX);
								flock($acc, LOCK_UN);
								fclose($acc);
							}
							if (file_exists("test.dat") == true) {
								echo("<font color=\"green\">Operational</font>");
							}
							else {
								echo("<font color=\"red\">ERROR</font>");
								$problematic = true;
							}
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking flock: <?php
						if (function_exists("flock") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking fclose: <?php
						if (function_exists("fclose") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking fwrite: <?php
						if (function_exists("fwrite") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking fgets: <?php
						if (function_exists("fgets") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking feof: <?php
						if (function_exists("feof") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking file: <?php
						if (function_exists("file") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking ctype_digit: <?php
						if (function_exists("ctype_digit") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking floor: <?php
						if (function_exists("floor") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking count: <?php
						if (function_exists("count") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking round: <?php
						if (function_exists("round") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking ip2long: <?php
						if (function_exists("ip2long") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking array_reverse: <?php
						if (function_exists("array_reverse") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking implode: <?php
						if (function_exists("implode") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking explode: <?php
						if (function_exists("explode") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking trim: <?php
						if (function_exists("trim") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking strtoupper: <?php
						if (function_exists("strtoupper") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking strtolower: <?php
						if (function_exists("strtolower") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking trigger_error: <?php
						if (function_exists("trigger_error") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking set_error_handler: <?php
						if (function_exists("set_error_handler") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking str_ireplace: <?php
						if (function_exists("str_ireplace") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking str_replace: <?php
						if (function_exists("str_replace") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking strpos: <?php
						if (function_exists("strpos") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking strrpos: <?php
						if (function_exists("strrpos") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking strripos: <?php
						if (function_exists("strripos") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking strstr: <?php
						if (function_exists("strstr") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking stristr: <?php
						if (function_exists("stristr") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking substr: <?php
						if (function_exists("substr") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					<br />
					Checking substr_count: <?php
						if (function_exists("substr_count") == true) {
							echo("<font color=\"green\">Operational</font>");
						}
						else {
							echo("<font color=\"red\">ERROR</font>");
							$problematic = true;
						}
					?>
					</div>
					<br />
					<?php
						echo("<div align=\"center\"><form method=\"post\" action=\"refer.php\">\r\n");
						echo("<input type=\"submit\" value=\"Continue To Your Cache\" />\r\n");
						echo("</form></div>\r\n");
					?>
					<br />
				</td>
			</tr>
			<tr align="left">
				<td class="color1">
					<font color="#444444"><b>Powered by <a href="http://sourceforge.net/projects/beaconcache/" class="nulled">Beacon Cache</a></b></font>
				</td>
			</tr>
		</table>
		<br />
					<?php
					if ($problematic == true) {
						echo("<div align=\"left\"><font color=\"red\">WARNING: PHP Function Missing and/or Error Detected.</font></div>");
					}
					?>
	</div>
	</body>
</html>
<!--End XHTML Sequence-->