<?php
//#############
///Writing to file functions
//#############
///#########################Saving The Hosts:
function host_save($gnutella_typing, $host, $host_age, $limit_g1_hosts_num, $limit_g2_hosts_num, $clustering_in, $timeout_list) {
if ($timeout_list == false) {
	$timeout_list = 86400;
}
if ($host == false) {
//##############HOST List still under max. level set.
}
else {
//##############Processing Gnutella
	if ($gnutella_typing == "gnutella") {
		if(file_exists("gnutella/hosts/store.dat") == false) {
		$altcreate = fopen("gnutella/hosts/store.dat", "x");
		flock($altcreate, LOCK_EX);
		flock($altcreate, LOCK_UN);
		fclose($altcreate);
		}
		$altreader1 = fopen("gnutella/hosts/store.dat", "a");
		flock($altreader1, LOCK_EX);
		if ($clustering_in == false) {
			fwrite($altreader1, $host."|".$host_age."\r\n");
		}
		elseif ($clustering_in == true && $clustering_in != null) {
			fwrite($altreader1, $host."|".$host_age."|".$clustering_in."\r\n");
		}
		flock($altreader1, LOCK_UN);
		fclose($altreader1);
		control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $expire_hosts_num);
		/*$reader1_reader = fopen("gnutella/hosts/store.dat", "r+");
		flock($reader1_reader, LOCK_EX);
		$reads1 = file("gnutella/hosts/store.dat");
		flock($reader1_reader, LOCK_UN);
		fclose($reader1_reader);
		$counter_hostsave = count($reads1);
		$counter43 = 0;
		$counter44 = 0;
		$counter45 = 0;
		if ($counter_hostsave >= 1) {
			foreach ($reads1 as $readshh) {
				list($host2[$counter43], $host_age2[$counter44], $clustering_i[$counter45]) = explode("|", $readshh);
				$counter43++;
				$counter44++;
				$counter45++;
			}
			if ($counter_hostsave > $limit_g1_hosts_num) {
				$cprd = $counter_hostsave - $limit_g1_hosts_num;
				$cprf = $counter_hostsave - $limit_g1_hosts_num;
				$cprk = $counter_hostsave - $limit_g1_hosts_num;
				//$cprd = 1;
				//$cprf = 1;
				//$cprk = 1;
			}
			else {
				$cprd = 0;
				$cprf = 0;
				$cprk = 0;
			}
			$reader1_reader = fopen("gnutella/hosts/store.dat", "w+");
			flock($reader1_reader, LOCK_EX);
			while ($cprd <= $limit_g1_hosts_num) {
				$host_age3 = time() - $host_age2[$cprf];
				if ($host_age3 >= $timeout_list) {
					$host_age2[$cprf] = false;
				}
				if ($host2[$cprd] == true && $host_age2[$cprf] == true && $clustering_i[$cprk] == false) {
					fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]);
				}
				elseif($host2[$cprd] == true && $host_age2[$cprf] == true && $clustering_i[$cprk] == true && $clustering_i[$cprk] != null) {
					fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]."|".$clustering_i[$cprk]);
				}
				$cprd++;
				$cprf++;
				$cprk++;
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
		}*/
	}
//##############Processing Gnutella2
	elseif ($gnutella_typing == "gnutella2") {
		if(file_exists("gnutella2/hosts/store.dat") == false) {
		$create2 = fopen("gnutella2/hosts/store.dat", "x");
		flock($create2, LOCK_EX);
		flock($create2, LOCK_UN);
		fclose($create2);
		}
		$reader2 = fopen("gnutella2/hosts/store.dat", "a");
		flock($reader2, LOCK_EX);
		if ($clustering_in == false) {
			fwrite($reader2, $host."|".$host_age."\r\n");
		}
		elseif ($clustering_in == true && $clustering_in != null) {
			fwrite($reader2, $host."|".$host_age."|".$clustering_in."\r\n");
		}
		flock($reader2, LOCK_UN);
		fclose($reader2);
		control_ip("gnutella2", $limit_g1_hosts_num, $limit_g2_hosts_num, $expire_hosts_num);
		/*$reader1_reader = fopen("gnutella2/hosts/store.dat", "r+");
		flock($reader1_reader, LOCK_EX);
		$reads1 = file("gnutella2/hosts/store.dat");
		$counter_hostsave = count($reads1);
		flock($reader1_reader, LOCK_UN);
		fclose($reader1_reader);
		$counter43 = 0;
		$counter44 = 0;
		$counter45 = 0;
		if ($counter_hostsave >= 1) {
			foreach ($reads1 as $readshh) {
				list($host2[$counter43], $host_age2[$counter44], $clustering_i[$counter45]) = explode("|", $readshh);
				$counter43++;
				$counter44++;
				$counter45++;
			}
			if ($counter_hostsave > $limit_g2_hosts_num) {
				$cprd = $counter_hostsave - $limit_g2_hosts_num;
				$cprf = $counter_hostsave - $limit_g2_hosts_num;
				$cprk = $counter_hostsave - $limit_g2_hosts_num;
				//$cprd = 1;
				//$cprf = 1;
				//$cprk = 1;
			}
			else {
				$cprd = 0;
				$cprf = 0;
				$cprk = 0;
			}
			$reader1_reader = fopen("gnutella2/hosts/store.dat", "w+");
			flock($reader1_reader, LOCK_EX);
			while ($cprd <= $limit_g2_hosts_num) {
				$host_age3 = time() - $host_age2[$cprf];
				if ($host_age3 >= $timeout_list) {
					$host_age2[$cprf] = false;
				}
				if ($host2[$cprd] == true && $host_age2[$cprf] == true && $clustering_i[$cprk] == false) {
					fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]);
				}
				elseif($host2[$cprd] == true && $host_age2[$cprf] == true && $clustering_i[$cprk] == true && $clustering_i[$cprk] != null) {
					fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]."|".$clustering_i[$cprk]);
				}
				$cprd++;
				$cprf++;
				$cprk++;
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
		}*/
	}
//##############Processing Spec. 1 (Gnutella) 
//##############Not In Use By Code - First Block For Both Specs.!!!! (DISABLED)
	else {
		if(file_exists("gnutella/hosts/store.dat") == false) {
		$altcreate = fopen("gnutella/hosts/store.dat", "x");
		flock($altcreate, LOCK_EX);
		flock($altcreate, LOCK_UN);
		fclose($altcreate);
		}
		$altreader1 = fopen("gnutella/hosts/store.dat", "a");
		flock($altreader1, LOCK_EX);
		fwrite($altreader1, $host."|".$host_age."\r\n");
		flock($altreader1, LOCK_UN);
		fclose($altreader1);
		control_ip("gnutella", $limit_g1_hosts_num, $limit_g2_hosts_num, $expire_hosts_num);
		/*$reader1_reader = fopen("gnutella/hosts/store.dat", "r+");
		flock($reader1_reader, LOCK_EX);
		$reads1 = file("gnutella/hosts/store.dat");
		$counter_hostsave = count($reads1);
		flock($reader1_reader, LOCK_UN);
		fclose($reader1_reader);
		$counter43 = 0;
		$counter44 = 0;
		$counter45 = 0;
		if ($counter_hostsave >= 1) {
			foreach ($reads1 as $readshh) {
				list($host2[$counter43], $host_age2[$counter44], $clustering_i[$counter45]) = explode("|", $readshh);
				$counter43++;
				$counter44++;
				$counter45++;
			}
			if ($counter_hostsave > $limit_g1_hosts_num) {
				$cprd = $counter_hostsave - $limit_g1_hosts_num;
				$cprf = $counter_hostsave - $limit_g1_hosts_num;
				//$cprd = 1;
				//$cprf = 1;
			}
			else {
				$cprd = 0;
				$cprf = 0;
			}
			$reader1_reader = fopen("gnutella/hosts/store.dat", "w+");
			flock($reader1_reader, LOCK_EX);
			while ($cprd <= $limit_g1_hosts_num) {
				$host_age3 = time() - $host_age2[$cprf];
				if ($host_age3 >= $timeout_list) {
					$host_age2[$cprf] = false;
				}
				if ($host2[$cprd] == true && $host_age2[$cprf] == true) {
					fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]);
				}
				$cprd++;
				$cprf++;
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
		}*/
	}
}
}
//##############
///#########################Saving The Good URLs:
//##############
function good_url_save($gnutella_typing2, $alt_cache_url, $cache_age, $limit_g1_urls_num, $limit_g2_urls_num, $timeout_list2) {
if ($timeout_list2 == false) {
	$timeout_list2 = 86400;
}
if ($alt_cache_url == false) {
//##############URL List still under max. level set.
}
else {
//##############Processing Gnutella
	if ($gnutella_typing2 == "gnutella") {
		if(file_exists("gnutella/caches/good/store.dat") == false) {
		$create3 = fopen("gnutella/caches/good/store.dat", "x");
		flock($create3, LOCK_EX);
		flock($create3, LOCK_UN);
		fclose($create3);
		}
		$reader3 = fopen("gnutella/caches/good/store.dat", "a");
		flock($reader3, LOCK_EX);
		fwrite($reader3, $alt_cache_url."|".$cache_age."\r\n");
		flock($reader3, LOCK_UN);
		fclose($reader3);
		control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $expire_urls_num);
		/*$reader1_reader = fopen("gnutella/caches/good/store.dat", "r+");
		flock($reader1_reader, LOCK_EX);
		$reads1 = file("gnutella/caches/good/store.dat");
		$counter_hostsave = count($reads1);
		flock($reader1_reader, LOCK_UN);
		fclose($reader1_reader);
		$counter43 = 0;
		$counter44 = 0;
		if ($counter_hostsave >= 1) {
			foreach ($reads1 as $readshh) {
				list($host2[$counter43], $host_age2[$counter44]) = explode("|", $readshh);
				$counter43++;
				$counter44++;
			}
			if ($counter_hostsave > $limit_g1_urls_num) {
				$cprd = $counter_hostsave - $limit_g1_urls_num;
				$cprf = $counter_hostsave - $limit_g1_urls_num;
				//$cprd = 1;
				//$cprf = 1;
			}
			else {
				$cprd = 0;
				$cprf = 0;
			}
			$reader1_reader = fopen("gnutella/caches/good/store.dat", "w+");
			flock($reader1_reader, LOCK_EX);
			while ($cprd <= $limit_g1_urls_num) {
				$host_age3 = time() - $host_age2[$cprf];
				if ($host_age3 >= $timeout_list2) {
					$host_age2[$cprf] = false;
				}
				if ($host2[$cprd] == true && $host_age2[$cprf] == true) {
				fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]);
				}
				$cprd++;
				$cprf++;
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
		}*/
	}
//##############Processing Gnutella2
	elseif ($gnutella_typing2 == "gnutella2") {
	if(file_exists("gnutella2/caches/good/store.dat") == false) {
		$create4 = fopen("gnutella2/caches/good/store.dat", "x");
		flock($create4, LOCK_EX);
		flock($create4, LOCK_UN);
		fclose($create4);
		}
		$reader4 = fopen("gnutella2/caches/good/store.dat", "a");
		flock($reader4, LOCK_EX);
		fwrite($reader4, $alt_cache_url."|".$cache_age."\r\n");
		flock($reader4, LOCK_UN);
		fclose($reader4);
		control_url("gnutella2", $limit_g1_urls_num, $limit_g2_urls_num, $expire_urls_num);
		/*$reader1_reader = fopen("gnutella2/caches/good/store.dat", "r+");
		flock($reader1_reader, LOCK_EX);
		$reads1 = file("gnutella2/caches/good/store.dat");
		$counter_hostsave = count($reads1);
		flock($reader1_reader, LOCK_UN);
		fclose($reader1_reader);
		$counter43 = 0;
		$counter44 = 0;
		if ($counter_hostsave >= 1) {
			foreach ($reads1 as $readshh) {
				list($host2[$counter43], $host_age2[$counter44]) = explode("|", $readshh);
				$counter43++;
				$counter44++;
			}
			if ($counter_hostsave > $limit_g2_urls_num) {
				$cprd = $counter_hostsave - $limit_g2_urls_num;
				$cprf = $counter_hostsave - $limit_g2_urls_num;
				//$cprd = 1;
				//$cprf = 1;
			}
			else {
				$cprd = 0;
				$cprf = 0;
			}
			$reader1_reader = fopen("gnutella2/caches/good/store.dat", "w+");
			flock($reader1_reader, LOCK_EX);
			while ($cprd <= $limit_g2_urls_num) {
				$host_age3 = time() - $host_age2[$cprf];
				if ($host_age3 >= $timeout_list2) {
					$host_age2[$cprf] = false;
				}
				if ($host2[$cprd] == true && $host_age2[$cprf] == true) {
				fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]);
				}
				$cprd++;
				$cprf++;
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
		}*/
	}
//##############Processing Spec. 1 (Gnutella) 
//##############Not In Use By Code - First Block For Both Specs.!!!! (DISABLED)
	else {
		if(file_exists("gnutella/caches/good/store.dat") == false) {
		$create3 = fopen("gnutella/caches/good/store.dat", "x");
		flock($create3, LOCK_EX);
		flock($create3, LOCK_UN);
		fclose($create3);
		}
		$reader3 = fopen("gnutella/caches/good/store.dat", "a");
		flock($reader3, LOCK_EX);
		fwrite($reader3, $alt_cache_url."|".$cache_age."\r\n");
		flock($reader3, LOCK_UN);
		fclose($reader3);
		control_url("gnutella", $limit_g1_urls_num, $limit_g2_urls_num, $expire_urls_num);
		/*$reader1_reader = fopen("gnutella/caches/good/store.dat", "r+");
		flock($reader1_reader, LOCK_EX);
		$reads1 = file("gnutella/caches/good/store.dat");
		$counter_hostsave = count($reads1);
		flock($reader1_reader, LOCK_UN);
		fclose($reader1_reader);
		$counter43 = 0;
		$counter44 = 0;
		if ($counter_hostsave >= 1) {
			foreach ($reads1 as $readshh) {
				list($host2[$counter43], $host_age2[$counter44]) = explode("|", $readshh);
				$counter43++;
				$counter44++;
			}
			if ($counter_hostsave > $limit_g1_urls_num) {
				$cprd = $counter_hostsave - $limit_g1_urls_num;
				$cprf = $counter_hostsave - $limit_g1_urls_num;
				//$cprd = 1;
				//$cprf = 1;
			}
			else {
				$cprd = 0;
				$cprf = 0;
			}
			$reader1_reader = fopen("gnutella/caches/good/store.dat", "w+");
			flock($reader1_reader, LOCK_EX);
			while ($cprd <= $limit_g1_urls_num) {
				$host_age3 = time() - $host_age2[$cprf];
				if ($host_age3 >= $timeout_list2) {
					$host_age2[$cprf] = false;
				}
				if ($host2[$cprd] == true && $host_age2[$cprf] == true) {
				fwrite($reader1_reader, $host2[$cprd]."|".$host_age2[$cprf]);
				}
				$cprd++;
				$cprf++;
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
		}*/
	}
}
}
///#########################Tracking Incoming IP (Writing and Reading):
function too_early($incoming_judge, $connect_times) {
	if(file_exists("tracking/store.dat") == false) {
		$create8 = fopen("tracking/store.dat", "x");
		flock($create8, LOCK_EX);
		flock($create8, LOCK_UN);
		fclose($create8);
	}
	$reader10 = fopen("tracking/store.dat", "a+");
		flock($reader10, LOCK_EX);
		$age_now = time();
		$counter = 0;
		$incoming_full = $incoming_judge."|".$age_now."\r\n";
		fwrite($reader10, $incoming_full);
	$tracker_a = file("tracking/store.dat");
	flock($reader10, LOCK_UN);
	fclose($reader10);
	foreach($tracker_a as $full_track) {
		list($curr_now_ip, $age_read) = explode("|", $full_track);
		$diff_age = $age_now - $age_read;
		if ($diff_age < "3600") {
			if ($curr_now_ip == $incoming_judge) {
				$truth = "yes";
				$counter++;
			}
		}
	}
	if ($counter > $connect_times) {
		return $incoming_judge;
	}
	elseif ($counter <= $connect_times) {
		return false;
	}
	else {
		return false;
	}
}
?>