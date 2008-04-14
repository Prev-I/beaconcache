<?php
	$submitter = $_POST["urladd"];
	if ($submitter) {
		header("Location: http://".$this_cache_detect."?net=gnutella&client=BCON&version=".$just_cache_vs."&update=1&url=".$submitter);
		exit;
	}
	$submitter2 = $_POST["urladd2"];
	if ($submitter2) {
		header("Location: http://".$this_cache_detect."?net=gnutella2&client=BCON&version=".$just_cache_vs."&update=1&url=".$submitter2);
		exit;
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--Begin XHTML Sequence-->
<?php
		$web_stats_on = $_GET["webstats"];
		$web_supp_on = $_GET["support"];
		if ($web_stats_on) {
			$display = "1";
		}
		elseif ($web_supp_on) {
			$display = "2";
		}
		else {
			$display = "3";
		}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title><?php echo ($cache_ver); ?></title>
		<meta name="robots" content="noindex,nofollow,noarchive" />
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	</head>
	<body <?php
		if ($display == "3" || $display == "2") {
			print "bgcolor=\"#DDDDDD\"";
		}
		?> >
		<center>[<a href="?webstats=1">Complete Stats</a>]   [<a href="?support=1">Support</a>]   [<a href="gwc.php">Main</a>]</center>
		<center><h1>Beacon Cache:</h1></center>
		<?php
		//echo ("<div align=\"left\"><b>Your IP: ".$incoming_ip."</b></div>"); 
		?>
		<?php
		switch ($display) {
			case 1:
				include "web/stats.php";
				break;
			case 2:
				include "web/support.php";
				break;
			case 3:
				include "web/default.php";
				break;
			default:
				include "web/default.php";
		}
		?>
		<br />
		<!--<center><b>More coming soon!</b></center>-->
		<center>Powered by: <a href="http://sourceforge.net/projects/beaconcache/">Beacon Cache</a></center>
		<center>Copyright 2008 - The Beacon Cache Development Team</center>
	</body>
</html>
<!--End XHTML Sequence-->