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
if ($expire_host == false) {
	$expire_host = 86400;
}
//Initializing some variables
$escape = 0;
$obtain_gnutella2 = null;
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
			$control_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($control_reader, LOCK_EX);
			$obtain_gnutella = file("gnutella/hosts/store.dat");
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
				if ($gnutella_counter > $g1_max_host_size) {
					$subtract_anti = $gnutella_counter - $g1_max_host_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($ager[$marker2] < $expire_host) {
						fwrite($control_reader, $second_point[$marker2]);
					}
					$marker2++;
				}
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
			}
		}
		elseif ($which_net == "gnutella2") {
			$control_reader2 = fopen("gnutella2/hosts/store.dat", "r+");
			flock($control_reader2, LOCK_EX);
			$obtain_gnutella = file("gnutella2/hosts/store.dat");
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
				if ($gnutella_counter > $g2_max_host_size) {
					$subtract_anti = $gnutella_counter - $g2_max_host_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader2, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($ager[$marker2] < $expire_host) {
						fwrite($control_reader2, $second_point[$marker2]);
					}
					$marker2++;
				}
				flock($control_reader2, LOCK_UN);
				fclose($control_reader2);
			}
		}
		elseif ($which_net == "kad") {
			$control_reader3 = fopen("kad/hosts/store.dat", "r+");
			flock($control_reader3, LOCK_EX);
			$obtain_gnutella = file("kad/hosts/store.dat");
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
				if ($gnutella_counter > $kad_max_host_size) {
					$subtract_anti = $gnutella_counter - $kad_max_host_size;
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
		else {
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
				if ($gnutella_counter > $oth_max_host_size) {
					$subtract_anti = $gnutella_counter - $oth_max_host_size;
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
function control_url($which_net, $g1_max_url_size, $g2_max_url_size, $kad_max_url_size, $oth_max_url_size, $expire_url, $extended) {
if ($expire_url == false) {
	$expire_url = 86400;
}
//Initializing some variables
$escape = 0;
$obtain_gnutella2 = null;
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
			$control_reader4 = fopen("gnutella/caches/good/store.dat", "r+");
			flock($control_reader4, LOCK_EX);
			$obtain_gnutella = file("gnutella/caches/good/store.dat");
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
				if ($gnutella_counter > $g1_max_url_size) {
					$subtract_anti = $gnutella_counter - $g1_max_url_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader4, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($engine[$marker2] == "BCON") {
						$expire_url2 = $expire_url;
						$expire_url = $extended;
					}
					if ($ager[$marker2] < $expire_url) {
						fwrite($control_reader4, $second_point[$marker2]);
					}
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader4, LOCK_UN);
				fclose($control_reader4);
			}
		}
		elseif ($which_net == "gnutella2") {
			$control_reader5 = fopen("gnutella2/caches/good/store.dat", "r+");
			flock($control_reader5, LOCK_EX);
			$obtain_gnutella = file("gnutella2/caches/good/store.dat");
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
				if ($gnutella_counter > $g2_max_url_size) {
					$subtract_anti = $gnutella_counter - $g2_max_url_size;
				}
				else {
					$subtract_anti = 0;
				}
				$marker2 = $subtract_anti;
				ftruncate($control_reader5, 0);
				for ($restrict = $marker; $restrict > $subtract_anti; $restrict--) {
					$ager[$marker2] = time() - $age[$marker2];
					if ($engine[$marker2] == "BCON") {
						$expire_url2 = $expire_url;
						$expire_url = $extended;
					}
					if ($ager[$marker2] < $expire_url) {
						fwrite($control_reader5, $second_point[$marker2]);
					}
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader5, LOCK_UN);
				fclose($control_reader5);
			}
		}
		elseif ($which_net == "kad") {
			$control_reader6 = fopen("kad/caches/good/store.dat", "r+");
			flock($control_reader6, LOCK_EX);
			$obtain_gnutella = file("kad/caches/good/store.dat");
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
				if ($gnutella_counter > $kad_max_url_size) {
					$subtract_anti = $gnutella_counter - $kad_max_url_size;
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
					if ($engine[$marker2] == "BCON") {
						$expire_url = $expire_url2;
					}
					$marker2++;
				}
				flock($control_reader6, LOCK_UN);
				fclose($control_reader6);
			}
		}
		else {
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
				if ($gnutella_counter > $oth_max_url_size) {
					$subtract_anti = $gnutella_counter - $oth_max_url_size;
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
}
//////////////Specification 1 Listings Rebuild:
if ($cache_spec == "1" && $g1_callout == "gnutella") {
	if ($hostfile == true || $ip_inprocessing == true) {
		control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
	}
	if ($urlfile == true || $cache_url_inprocessing == true) {
		control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
	}
}
//////////////Specification 2 Listings Rebuild:
///Rebuild On Request:
if ($cache_spec == "2" && $do_request == true) {
	if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
		control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
	}
	elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
		control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
	}
	elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
		control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
	}
	elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
		foreach($other_networks as $other_ch_nt_ll) {
			control_ip($other_ch_nt_ll, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			control_url($other_ch_nt_ll, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
		}
	}
}
///Rebuild On Update:
elseif ($cache_spec == "2" && $do_ping == true) {
	if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
		if ($ip_inprocessing == true) {
			control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		}
		if ($cache_url_inprocessing == true) {
			control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
		}
	}
	elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
		if ($ip_inprocessing == true) {
			control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		}
		if ($cache_url_inprocessing == true) {
			control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
		}
	}
	elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
		if ($ip_inprocessing == true) {
			control_ip("kad", $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
		}
		if ($cache_url_inprocessing == true) {
			control_url("kad", $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
		}
	}
	elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
		foreach($other_networks as $other_ch_nt_ll) {
			if ($ip_inprocessing == true) {
				control_ip($other_ch_nt_ll, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $limit_other_hosts_num, $expire_hosts_num);
			}
			if ($cache_url_inprocessing == true) {
				control_url($other_ch_nt_ll, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $extend_url);
			}
		}
	}
}
?>