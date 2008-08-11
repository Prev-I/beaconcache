<?php
//#################
//##Updating Listings:
//Used to kill expired listings
//And to control list sizes.
//#################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//Checking IP Listings...
function control_ip($which_net, $g1_max_host_size, $g2_max_host_size, $kad_max_host_size, $oth_max_host_size, $expire_host) {
//Initializing some variables
$escape = 0;
$obtain_gnutella2 = null;
$universal_max_host_size = 86400;
$which_net = strtolower($which_net);	//Making sure it's lower case.
//Making sure files exist...
	if(file_exists($which_net."/hosts/store.dat") == false) {
		$altcreate2 = fopen($which_net."/hosts/store.dat", "x");
		flock($altcreate2, LOCK_EX);
		flock($altcreate2, LOCK_UN);
		fclose($altcreate2);
		$escape = 1;
	}
//###Housekeeping:
//Welcome to Days Inn.
//I make bed now!
//No come at 2... xD
	if ($escape != 1) {
		if ($which_net == "gnutella") {
			$universal_max_host_size = $g1_max_host_size;
		}
		elseif ($which_net == "gnutella2") {
			$universal_max_host_size = $g2_max_host_size;
		}
		elseif ($which_net == "kad") {
			$universal_max_host_size = $kad_max_host_size;
		}
		else {
			$universal_max_host_size = $oth_max_host_size;
		}
		if ($which_net == true) {
			$control_reader3 = fopen($which_net."/hosts/store.dat", "r+");
			flock($control_reader3, LOCK_EX);
			$obtain_gnutella = file($which_net."/hosts/store.dat");
			$gnutella_counter = count($obtain_gnutella);
			foreach ($obtain_gnutella as $hold_val) {
				$obtain_gnutella2 .= $hold_val;
			}
			if ($gnutella_counter >= 1) {
				$marker = 0;
				$marker2 = 0;
				foreach ($obtain_gnutella as $list_point) {
					$second_point[$marker] = $list_point;
					list($third_point[$marker], $age[$marker], $cluster_fluster[$marker], $engine[$marker], $date_sve[$marker], $leaflets[$marker]) = explode("|", $second_point[$marker]);
					for ($double_check22 = $gnutella_counter; $double_check22 >= 0; $double_check22--) {
						if ($third_point[$marker] == true && $obtain_gnutella2 == true) {
							$ip_check_stri1 = substr_count($obtain_gnutella2, $third_point[$marker]);
						}
						if ($ip_check_stri1 >= 2) {
							$age[$marker] = 1;
						}
					}
					$marker++;
				}
				if ($gnutella_counter > $universal_max_host_size) {
					$subtract_anti = $gnutella_counter - $universal_max_host_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader3, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($ager[$marker2] < $expire_host) {
						fwrite($control_reader3, $second_point[$marker2]);
					}
					$marker2++;
				}
				flock($control_reader3, LOCK_UN);
				fclose($control_reader3);
			}
		}
	}
}
//Checking URL Listings...
function control_url($which_net, $g1_max_url_size, $g2_max_url_size, $kad_max_url_size, $oth_max_url_size, $expire_url, $extended, $remote_retry_selfurl) {
//Initializing some variables
$escape = 0;
$obtain_gnutella2 = null;
$universal_max_url_size = 86400;
$which_net = strtolower($which_net);	//Making sure it's lower case.
//Making sure files exist...
	if(file_exists($which_net."/caches/good/store.dat") == false) {
		$altcreate2 = fopen($which_net."/caches/good/store.dat", "x");
		flock($altcreate2, LOCK_EX);
		flock($altcreate2, LOCK_UN);
		fclose($altcreate2);
		$escape = 1;
	}
//###Housekeeping:
//Welcome to Circus Circus.
//I make bed now!
//Ignore the bed lice.
//No come at 2:30... xD
	if ($escape != 1) {
		if ($which_net == "gnutella") {
			$universal_max_url_size = $g1_max_url_size;
		}
		elseif ($which_net == "gnutella2") {
			$universal_max_url_size = $g2_max_url_size;
		}
		elseif ($which_net == "kad") {
			$universal_max_url_size = $kad_max_url_size;
		}
		else {
			$universal_max_url_size = $oth_max_url_size;
		}
		if ($which_net == true) {
			$control_reader6 = fopen($which_net."/caches/good/store.dat", "r+");
			flock($control_reader6, LOCK_EX);
			$obtain_gnutella = file($which_net."/caches/good/store.dat");
			$gnutella_counter = count($obtain_gnutella);
			foreach ($obtain_gnutella as $hold_val) {
				$obtain_gnutella2 .= $hold_val;
			}
			if ($gnutella_counter >= 1) {
				$marker = 0;
				$marker2 = 0;
				foreach ($obtain_gnutella as $list_point) {
					$second_point[$marker] = $list_point;
					list($third_point[$marker], $age[$marker], $engine[$marker], $date_sve[$marker], $pong_http_cache_engine[$marker]) = explode("|", $second_point[$marker]);
					$engine2[$marker] = $engine[$marker];
					$engine[$marker] = substr($engine[$marker], 0, 4);
					for ($double_check22 = $gnutella_counter; $double_check22 >= 0; $double_check22--) {
						if ($third_point[$marker] == true && $obtain_gnutella2 == true) {
							$url_check_stri1 = substr_count($obtain_gnutella2, $third_point[$marker]);
						}
						if ($url_check_stri1 >= 2) {
							$age[$marker] = 1;
						}
					}
					$marker++;
				}
				if ($gnutella_counter > $universal_max_url_size) {
					$subtract_anti = $gnutella_counter - $universal_max_url_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader6, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($engine[$marker2] == "BCON") {
						$expire_url2 = $expire_url;
						$expire_url = $extended;
					}
					if ($ager[$marker2] < $expire_url) {
						fwrite($control_reader6, $second_point[$marker2]);
					}
					elseif ($age[$marker2] > 1 && $ager[$marker2] >= $expire_url) {
						if ($third_point[$marker2] == true) {
							$cache_outdtd_retry = fopen($which_net."/caches/good/retry.dat", "a");
							flock($cache_outdtd_retry, LOCK_EX);
							fwrite($cache_outdtd_retry, $third_point[$marker2]."\r\n");
							flock($cache_outdtd_retry, LOCK_UN);
							fclose($cache_outdtd_retry);
						}
					}
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader6, LOCK_UN);
				fclose($control_reader6);
			}
		}
	}
	if ($remote_retry_selfurl == true) {
		good_gwc_check($which_net);		//Attempting To Retry Expired URLs.
	}
}
//////////////Listings Rebuild Calls Control:
if ($which_gnutella == false) {
	$which_nettoo = "gnutella";
}
else {
	$which_nettoo = $which_gnutella;
}
$time_sttram = time();
if(file_exists("tracking/rebuild_host_".$which_nettoo.".dat") == false) {
	$altcreate2 = fopen("tracking/rebuild_host_".$which_nettoo.".dat", "x");
	flock($altcreate2, LOCK_EX);
	fwrite($altcreate2, $time_sttram);
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$prevent_rebuild_host = true;
}
else {
	$prevent_rebuild_host = false;
}
if(file_exists("tracking/rebuild_url_".$which_nettoo.".dat") == false) {
	$altcreate2 = fopen("tracking/rebuild_url_".$which_nettoo.".dat", "x");
	flock($altcreate2, LOCK_EX);
	fwrite($altcreate2, $time_sttram);
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$prevent_rebuild_url = true;
}
else {
	$prevent_rebuild_url = false;
}
if (($do_request == true || $hostfile == true || $cache_url_inprocessing == true) and ($prevent_rebuild_host == false)) {
	$altcreate2 = fopen("tracking/rebuild_host_".$which_nettoo.".dat", "r");
	flock($altcreate2, LOCK_EX);
	$grabbed_nettoo = file("tracking/rebuild_host_".$which_nettoo.".dat");
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$nettoo_timediff = $time_sttram - $grabbed_nettoo[0];
	if ($nettoo_timediff > $throttled_all_listings) {
		$altcreate3 = fopen("tracking/rebuild_host_".$which_nettoo.".dat", "w+");
		flock($altcreate3, LOCK_EX);
		fwrite($altcreate3, $time_sttram);
		flock($altcreate3, LOCK_UN);
		fclose($altcreate3);
//////////////Specification 1 Host Listings Rebuild:
		if ($cache_spec == "1" && $g1_callout == "gnutella") {
			control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		}
//////////////Specification 2 Host Listings Rebuild:
		elseif ($cache_spec == "2") {
			if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
				control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
				control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
				control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
				control_ip($which_gnutella, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
		}
	}
}
if (($do_request == true || $urlfile == true || $ip_inprocessing == true) and ($prevent_rebuild_url == false)) {
	$altcreate2 = fopen("tracking/rebuild_url_".$which_nettoo.".dat", "r");
	flock($altcreate2, LOCK_EX);
	$grabbed_nettoo = file("tracking/rebuild_url_".$which_nettoo.".dat");
	flock($altcreate2, LOCK_UN);
	fclose($altcreate2);
	$nettoo_timediff = $time_sttram - $grabbed_nettoo[0];
	if ($nettoo_timediff > $throttled_all_listings) {
		$altcreate3 = fopen("tracking/rebuild_url_".$which_nettoo.".dat", "w+");
		flock($altcreate3, LOCK_EX);
		fwrite($altcreate3, $time_sttram);
		flock($altcreate3, LOCK_UN);
		fclose($altcreate3);
//////////////Specification 1 URL Listings Rebuild:
		if ($cache_spec == "1" && $g1_callout == "gnutella") {
			control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
		}
//////////////Specification 2 URL Listings Rebuild:
		elseif ($cache_spec == "2") {
			if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
				control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
			elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
				control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
			elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
				control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
			elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
				control_url($which_gnutella, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url, $remote_retry_selfurl);
			}
		}
	}
}
?>