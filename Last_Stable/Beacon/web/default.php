<br />
<center>
<table width="400" border="2">
<tr>
<td bgcolor="#CCCCCC">
<center>
<b>Welcome To Beacon Cache:</b>
</center>
</td>
</tr>
<tr>
<td bgcolor="#EAEAEA">
<center><b>About:</b></center>
<center>
<p>This is a Gnutella 1 and 2 GWebCache that supports the GWC specifications 1 and 2.</p>
</center>
<br />
<?php
if ($personal_active == true) {
if ($nickname == true || $sitenamer == true) {
	echo("<center><b>Personal Info:</b></center>");
	if ($nickname) {
		echo("<p>This cache is managed by: ".$nickname."</p>");
	}
	if ($sitenamer) {
		echo("<p><a href=\"".$sitenamer."\">The admin's site...</a></p>");
	}
}
}
print "</td></tr>";
echo ("<tr><td bgcolor=\"#DCDCDC\"><b>Cache Version: </b><font color=\"#FF7777\">".$cache_ver."</font></td></tr>");
print "<tr><td bgcolor=\"#CCCCCC\"><b>Networks Enabled: </b><font color=\"#7777FF\">";
if ($g1_active == true && $g2_active == true) {
	print "Gnutella and Gnutella2";
}
elseif ($g1_active == true && $g2_active == false) {
	print "Gnutella";
}
elseif ($g1_active == false && $g2_active == true) {
	print "Gnutella2";
}
else {
	print "None. :<";
}
?>
</font>
<br />
</td>
</tr>
</table>
</center>