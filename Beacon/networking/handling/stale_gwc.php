<?php
//#################
//##Updating BAD URL Listings:
//Used to track bad URLs.
//And to limit bad URL reconnects.
//#################
function bad_gwc_add($network, $cache_url_submit) {
	//Checking For The Listing Files
	if (file_exists("gnutella/caches/bad/store.dat") == false) {
		$creation3 = fopen("gnutella/caches/bad/store.dat", "x");
		flock($creation3, LOCK_EX);
		flock($creation3, LOCK_UN);
		fclose($creation3);
		$existed_g1 = true;
	}
	if (file_exists("gnutella2/caches/bad/store.dat") == false) {
		$creation4 = fopen("gnutella2/caches/bad/store.dat", "x");
		flock($creation4, LOCK_EX);
		flock($creation4, LOCK_UN);
		fclose($creation4);
		$existed_g2 = true;
	}
	if (file_exists("kad/caches/bad/store.dat") == false) {
		$creation5 = fopen("kad/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_kad = true;
	}
	//Bad GWC Cache Add (If Not Already There):
	if ($existed_g1 == false && $network == "gnutella") {
		$control_g1 = fopen("gnutella/caches/bad/store.dat", "r+");
		flock($control_g1, LOCK_EX);
		$obtain_g1 = file("gnutella/caches/bad/store.dat");
		flock($control_g1, LOCK_UN);
		fclose($control_g1);
		foreach ($obtain_g1 as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
		$control_g1 = fopen("gnutella/caches/bad/store.dat", "a+");
		flock($control_g1, LOCK_EX);
		$time_a = time();
		$cache_url_submit .= "|".$time_a;
		fwrite($control_g1, $cache_url_submit);
		flock($control_g1, LOCK_UN);
		fclose($control_g1);
		}
		else {
		}
	}
	if ($existed_g2 == false && $network == "gnutella2") {
		$control_g2 = fopen("gnutella2/caches/bad/store.dat", "r+");
		flock($control_g2, LOCK_EX);
		$obtain_g2 = file("gnutella2/caches/bad/store.dat");
		flock($control_g2, LOCK_UN);
		fclose($control_g2);
		foreach ($obtain_g2 as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
		$control_g2 = fopen("gnutella2/caches/bad/store.dat", "a+");
		flock($control_g2, LOCK_EX);
		$time_a = time();
		$cache_url_submit .= "|".$time_a;
		fwrite($control_g2, $cache_url_submit);
		flock($control_g2, LOCK_UN);
		fclose($control_g2);
		}
		else {
		}
	}
	if ($existed_kad == false && $network == "kad") {
		$control_kad = fopen("kad/caches/bad/store.dat", "r+");
		flock($control_kad, LOCK_EX);
		$obtain_kad = file("kad/caches/bad/store.dat");
		flock($control_kad, LOCK_UN);
		fclose($control_kad);
		foreach ($obtain_kad as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
			$control_kad = fopen("kad/caches/bad/store.dat", "a+");
			flock($control_kad, LOCK_EX);
			$time_a = time();
			$cache_url_submit .= "|".$time_a;
			fwrite($control_kad, $cache_url_submit);
			flock($control_kad, LOCK_UN);
			fclose($control_kad);
		}
	}
}
function bad_gwc_check($delete_time, $network, $cache_url_submit) {
	if ($delete_time == false) {
	$delete_time = 86400;
	}
	//Checking For The Listing Files
	if (file_exists("gnutella/caches/bad/store.dat") == false) {
		$creation3 = fopen("gnutella/caches/bad/store.dat", "x");
		flock($creation3, LOCK_EX);
		flock($creation3, LOCK_UN);
		fclose($creation3);
	}
	if (file_exists("gnutella2/caches/bad/store.dat") == false) {
		$creation4 = fopen("gnutella2/caches/bad/store.dat", "x");
		flock($creation4, LOCK_EX);
		flock($creation4, LOCK_UN);
		fclose($creation4);
	}
	if (file_exists("kad/caches/bad/store.dat") == false) {
		$creation5 = fopen("kad/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
	}
	//Scanning Given Network File:
	if (file_exists($network."/caches/bad/store.dat") == true) {
		$control_net = fopen($network."/caches/bad/store.dat", "r+");
		flock($control_net, LOCK_EX);
		$obtain_net = file($network."/caches/bad/store.dat");
		foreach ($obtain_net as $url_look) {
			$url_look = rtrim($url_look);
			list($url_look, $url_watch) = explode("|", $url_look);
			$time_contf = time();
			$url_watch2 = $time_contf - $url_watch;
			if ($url_look == $cache_url_submit && $url_watch2 < $delete_time) {
				$go_return = true;
			}
			if ($url_watch2 < $delete_time) {
				$url_combined .= $url_look."|".$url_watch."\r\n";
			}
		}
		ftruncate($control_net, 0);
		fwrite($control_net, $url_combined);
		flock($control_net, LOCK_UN);
		fclose($control_net);
	}
	if ($go_return == true) {
		return true;
	}
}
?>