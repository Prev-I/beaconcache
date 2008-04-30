<br />
<?php
if ($stats_active) {
}
else {
	die("Stats Not Enabled");
}
?>
<center>
<table cellspacing="30" border="0"><tr><td valign="top">
<p><b>Networks Enabled:</b></p>
<table>
<tr>
<td bgcolor="#DDDDFF">
<b>Gnutella:</b>
</td>
<td bgcolor="#ECECEC">
<?php
if ($g1_active) {
print "<font color=\"green\">ON</font>";
}
else {
print "<font color=\"red\">OFF</font>";
}
?>
</td>
</tr>
<tr>
<td bgcolor="#DDDDFF">
<b>Gnutella2:</b>
</td>
<td bgcolor="#ECECEC">
<?php
if ($g2_active) {
print "<font color=\"green\">ON</font>";
}
else {
print "<font color=\"red\">OFF</font>";
}
?>
</td>
</tr>
</table>
<br />
<p><b>General Stats:</b></p>
<table>
<tr>
<?php
if(file_exists("info/statistics/requests_total.dat") == false) {
		$stahhghha = fopen("info/statistics/requests_total.dat", "w");
		fclose($stahhghha);
}
$stats_total = file("info/statistics/requests_total.dat");
$stats_hour = stats_hour();
$stats_update = stats_update();
if(file_exists("info/statistics/warnings.dat") == false) {
		$stajkljkljl = fopen("info/statistics/warnings.dat", "w");
		fclose($stajkljkljl);
}
$warnings_cou = file("info/statistics/warnings.dat");
$warnings_carry = $warnings_cou[0];
if(file_exists("info/statistics/poison.dat") == false) {
		$stajkljkljffdd = fopen("info/statistics/poison.dat", "w");
		fclose($stajkljkljffdd);
}
if ($poisoning_active == true) {
	$poisoning_cou = file("info/statistics/poison.dat");
	$poisoning_carry = $poisoning_cou[0];
}
else {
	$poisoning_carry = "OFF";
}
if ($flood_active == true) {
	$flood_iftrue = "<font color=\"green\"> ON";
}
else {
	$flood_iftrue = "<font color=\"red\"> OFF";
}
echo( "<td bgcolor=\"#DDDDFF\">Total Core Requests:</td><td bgcolor=\"#ECECEC\"> ".$stats_total[0]."</td></tr><tr><td bgcolor=\"#DDDDFF\">Core Requests An Hour:</td><td bgcolor=\"#ECECEC\"> ".$stats_hour."</td></tr><tr><td bgcolor=\"#DDDDFF\">Updates An Hour:</td><td bgcolor=\"#ECECEC\"> ".$stats_update."</td></tr><tr><td bgcolor=\"#DDDDFF\">Total Warnings:</td><td bgcolor=\"#ECECEC\"><font color=\"#999944\"> ".$warnings_carry."</font></td></tr><tr><td bgcolor=\"#DDDDFF\">Poisoning Prevents:</td><td bgcolor=\"#ECECEC\"><font color=\"red\"> ".$poisoning_carry."</font></td></tr><tr><td bgcolor=\"#DDDDFF\">Flood Protection:</td><td bgcolor=\"#ECECEC\">".$flood_iftrue."</font></td>");
?>
</tr>
</table>
<br />
<p><b>Total GWC "Specification" Judgements:</b></p>
<table>
<tr>
<td bgcolor="#DDDDFF">
Spec. 1:
</td>
<td bgcolor="#DDDDFF">
Spec. 2:
</td>
</tr>
<tr>
<td bgcolor="#ECECEC">
<?php
if(file_exists("info/statistics/spec1.dat") == false) {
		$stahkhk = fopen("info/statistics/spec1.dat", "w");
		fclose($stahkhk);
}
$read1 = file("info/statistics/spec1.dat");
echo($read1[0]);
?>
</td>
<td bgcolor="#ECECEC">
<?php
if(file_exists("info/statistics/spec2.dat") == false) {
		$stahkh = fopen("info/statistics/spec2.dat", "w");
		fclose($stahkh);
}
$read2 = file("info/statistics/spec2.dat");
echo($read2[0]);
?>
</td>
</tr>
</table>
<br />
<p><b>Per-Client Hits:</b></p>
<table>
<?php
if(file_exists("info/statistics/client_req.dat") == false) {
		$stahkhjj = fopen("info/statistics/client_req.dat", "x");
		fclose($stahkhjj);
}
echo(read_clients());
?>
</table>
</td><td valign="top">
<center><p><b>Self Hostfile Detect:</b></p></center>
<table>
<tr>
<td bgcolor="#DDDDFF">
Host:
</td>
<td bgcolor="#DDDDFF">
Age(Sec.):
</td>
</tr>
<?php
$abcde = time();
if(file_exists("gnutella/hosts/store.dat") == false) {
		$stadarwats = fopen("gnutella/hosts/store.dat", "w");
		fclose($stadarwats);
}
$stats_file_reads1 = file("gnutella/hosts/store.dat");
$dd_counta = count($stats_file_reads1);
$dd_countb = $dd_counta;
while ($dd_counta >= 0) {
	$dd_counta--;
	list($stats_file_host[$dd_counta], $stats_file_age[$dd_counta], ) = explode("|", $stats_file_reads1[$dd_counta]);
}
print "<tr><td bgcolor=\"#AFAFCC\" colspan=\"2\"><center><b>Gnutella:</b></center></td></tr>";
foreach ($stats_file_host as $hosted) {
	if ($hosted == null) {
	}
	else {
	$dd_countb--;
	$now = $abcde - $stats_file_age[$dd_countb];
	echo("<tr><td bgcolor=\"#ECECEC\"><a href=\"gnutella:host:".$hosted."\">".$hosted."</a></td><td bgcolor=\"#ECECEC\">".$now."</td></tr>");
	}
}
if(file_exists("gnutella2/hosts/store.dat") == false) {
		$stadarwats2 = fopen("gnutella2/hosts/store.dat", "w");
		fclose($stadarwats2);
}
$stats_file_reads2 = file("gnutella2/hosts/store.dat");
$dd_counta1 = count($stats_file_reads2);
$dd_countb1 = $dd_counta1;
while ($dd_counta1 >= 0) {
	$dd_counta1--;
	list($stats_file_host2[$dd_counta1], $stats_file_age2[$dd_counta1], ) = explode("|", $stats_file_reads2[$dd_counta1]);
}
print "<tr><td bgcolor=\"#AFAFCC\" colspan=\"2\"><center><b>Gnutella2:</b></center></td></tr>";
foreach ($stats_file_host2 as $hosted2) {
	if ($hosted2 == null) {
	}
	else {
	$dd_countb1--;
	$now2 = $abcde - $stats_file_age2[$dd_countb1];
	echo("<tr><td bgcolor=\"#ECECEC\"><a href=\"gnutella:host:".$hosted2."\">".$hosted2."</a></td><td bgcolor=\"#ECECEC\">".$now2."</td></tr>");
	}
}
?>
</table>
</td><td valign="top">
<center><p><b>Self Urlfile Detect:</b></p></center>
<table>
<tr>
<td bgcolor="#DDDDFF">
URL:
</td>
<td bgcolor="#DDDDFF">
Age(Sec.):
</td>
</tr>
<?php
$abcdef = time();
if(file_exists("gnutella/caches/good/store.dat") == false) {
		$stahgfgfgfgfgfgfg = fopen("gnutella/caches/good/store.dat", "w");
		fclose($stahgfgfgfgfgfgfg);
}
$stats_file_reads3 = file("gnutella/caches/good/store.dat");
$dd_counta2 = count($stats_file_reads3);
$dd_countb2 = $dd_counta2;
while ($dd_counta2 >= 0) {
	$dd_counta2--;
	list($stats_file_host3[$dd_counta2], $stats_file_age3[$dd_counta2]) = explode("|", $stats_file_reads3[$dd_counta2]);
}
print "<tr><td bgcolor=\"#AFAFCC\" colspan=\"2\"><center><b>Gnutella:</b></center></td></tr>";
foreach ($stats_file_host3 as $hosted3) {
	if ($hosted3 == null) {
	}
	else {
	$dd_countb2--;
	$now3 = $abcdef - $stats_file_age3[$dd_countb2];
	echo("<tr><td bgcolor=\"#ECECEC\"><a href=\"".$hosted3."\">".$hosted3."</a></td><td bgcolor=\"#ECECEC\">".$now3."</td></tr>");
	}
}
if(file_exists("gnutella2/caches/good/store.dat") == false) {
		$stajtttats = fopen("gnutella2/caches/good/store.dat", "w");
		fclose($stajtttats);
}
$stats_file_reads4 = file("gnutella2/caches/good/store.dat");
$dd_counta3 = count($stats_file_reads4);
$dd_countb3 = $dd_counta3;
while ($dd_counta3 >= 0) {
	$dd_counta3--;
	list($stats_file_host4[$dd_counta3], $stats_file_age4[$dd_counta3]) = explode("|", $stats_file_reads4[$dd_counta3]);
}
print "<tr><td bgcolor=\"#AFAFCC\" colspan=\"2\"><center><b>Gnutella2:</b></center></td></tr>";
foreach ($stats_file_host4 as $hosted4) {
	if ($hosted4 == null) {
	}
	else {
	$dd_countb3--;
	$now4 = $abcdef - $stats_file_age4[$dd_countb3];
	echo("<tr><td bgcolor=\"#ECECEC\"><a href=\"".$hosted4."\">".$hosted4."</a></td><td bgcolor=\"#ECECEC\">".$now4."</td></tr>");
	}
}
?>
</table>
</td></tr></table>
</center>
<br />
<center>
<label for="urladd">Add A Gnutella Cache:</label>
<form method="post" action="">
<input name="urladd" type="text" id="urladd" />
<input name="urladder" id="urladder" type="submit" value="Add A G1 Cache" />
</form>
</center>
<center>
<label for="urladd2">Add A Gnutella2 Cache:</label>
<form method="post" action="">
<input name="urladd2" type="text" id="urladd2" />
<input name="urladder2" id="urladder2" type="submit" value="Add A G2 Cache" />
</form></center>
<br />