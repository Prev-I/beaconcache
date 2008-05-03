<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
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
							<label for="override">:</label>
							<input type="checkbox" name="override" value="yes" />
							<br />
							<label for="web_front">:</label>
							<input type="checkbox" name="web_front" value="yes" />
							<br />
							<label for="stats">:</label>
							<input type="checkbox" name="stats" value="yes" />
							<br />
							<label for="personal">:</label>
							<input type="checkbox" name="personal" value="yes" />
							<br />
							<label for="nickname">:</label>
							<input type="checkbox" name="nickname" value="yes" />
							<br />
							<label for="site">:</label>
							<input type="checkbox" name="site" value="yes" />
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