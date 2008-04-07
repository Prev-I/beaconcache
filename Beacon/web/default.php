<br />
<?php
echo("<center><b>Welcome To Beacon Cache:</b></center><center><p>This is a Gnutella 1 and 2 GWebCache that supports the GWC specifications 1 and 2.</p></center>");
if ($personal_active == true) {
if ($nickname == true || $sitenamer == true) {
	echo("<div width=\"400\"><center><b>Personal Info:</b></center><center>");
	if ($nickname) {
		echo("<p>This cache is managed by: ".$nickname."</p>");
	}
	if ($sitenamer) {
		echo("<p><a href=\"".$sitenamer."\">The admin's site...</a></p>");
	}
	echo ("</center></div>");
}
}
?>