<?php
//#################
//##Updating BAD URL Listings:
//Used to track bad URLs.
//And to limit bad URL reconnects.
//#################
function bad_gwc_add($network, $cache_url_submit) {
	//Checking For The Listing Files
	$existed_net = false;
	$go_return = false;
	if (file_exists($network."/caches/bad/store.dat") == false) {
		$creation5 = fopen($network."/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_net = true;
	}
	//Bad GWC Cache Add (If Not Already There):
	if ($existed_net == false) {
		$control_network = fopen($network."/caches/bad/store.dat", "r+");
		flock($control_network, LOCK_EX);
		$obtain_network = file($network."/caches/bad/store.dat");
		flock($control_network, LOCK_UN);
		fclose($control_network);
		foreach ($obtain_network as $url_look) {
			list($url_look, ) = explode("|", $url_look);
			if ($url_look == $cache_url_submit) {
				$go_return = true;
				break;
			}
		}
		if ($go_return == false) {
			$control_network = fopen($network."/caches/bad/store.dat", "a+");
			flock($control_network, LOCK_EX);
			$time_a = time();
			$cache_url_submit .= "|".$time_a;
			fwrite($control_network, $cache_url_submit);
			flock($control_network, LOCK_UN);
			fclose($control_network);
		}
	}
}
function bad_gwc_check($delete_time, $network, $cache_url_submit) {
	if ($delete_time == false) {
	$delete_time = 86400;
	}
	//Checking For The Listing Files
	if (file_exists($network."/caches/bad/store.dat") == false) {
		$creation5 = fopen($network."/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
	}
	//Scanning Given Network File:
	$go_return = false;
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
	else {
		return false;
	}
}
?>