<?php
//#############
///Writing to file functions
//#############
///#########################Saving The Hosts:
function host_save($gnutella_typing, $host, $host_age, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $clustering_in, $timeout_list, $engine, $date_stamp, $leafy) {
	if ($timeout_list == false) {
		$timeout_list = 86400;
	}
	if ($host == true) {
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
				fwrite($altreader1, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			elseif ($clustering_in == true && $clustering_in != null) {
				fwrite($altreader1, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			flock($altreader1, LOCK_UN);
			fclose($altreader1);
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
				fwrite($reader2, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			elseif ($clustering_in == true && $clustering_in != null) {
				fwrite($reader2, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			flock($reader2, LOCK_UN);
			fclose($reader2);
		}
//##############Processing Kad
		elseif ($gnutella_typing == "kad") {
			if(file_exists("kad/hosts/store.dat") == false) {
				$create2 = fopen("kad/hosts/store.dat", "x");
				flock($create2, LOCK_EX);
				flock($create2, LOCK_UN);
				fclose($create2);
			}
			$reader2 = fopen("kad/hosts/store.dat", "a");
			flock($reader2, LOCK_EX);
			if ($clustering_in == false) {
				fwrite($reader2, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			elseif ($clustering_in == true && $clustering_in != null) {
				fwrite($reader2, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			flock($reader2, LOCK_UN);
			fclose($reader2);
		}
//##############Processing 'other networks'
		else {
			if(file_exists($gnutella_typing."/hosts/store.dat") == false) {
				$create2 = fopen($gnutella_typing."/hosts/store.dat", "x");
				flock($create2, LOCK_EX);
				flock($create2, LOCK_UN);
				fclose($create2);
			}
			$reader2 = fopen($gnutella_typing."/hosts/store.dat", "a");
			flock($reader2, LOCK_EX);
			if ($clustering_in == false) {
				fwrite($reader2, $host."|".$host_age."|none|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			elseif ($clustering_in == true && $clustering_in != null) {
				fwrite($reader2, $host."|".$host_age."|".$clustering_in."|".$engine."|".$date_stamp."|".$leafy."\r\n");
			}
			flock($reader2, LOCK_UN);
			fclose($reader2);
		}
	}
}
//##############
///#########################Saving The Good URLs:
//##############
function good_url_save($gnutella_typing2, $alt_cache_url, $cache_age, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $timeout_list2, $engine, $date_stamp, $pong_http_response) {
	if ($timeout_list2 == false) {
		$timeout_list2 = 86400;
	}
	if ($alt_cache_url == true) {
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
			fwrite($reader3, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
			flock($reader3, LOCK_UN);
			fclose($reader3);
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
			fwrite($reader4, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
			flock($reader4, LOCK_UN);
			fclose($reader4);
		}
//##############Processing Kad
		elseif ($gnutella_typing2 == "kad") {
			if(file_exists("kad/caches/good/store.dat") == false) {
				$create4 = fopen("kad/caches/good/store.dat", "x");
				flock($create4, LOCK_EX);
				flock($create4, LOCK_UN);
				fclose($create4);
			}
			$reader4 = fopen("kad/caches/good/store.dat", "a");
			flock($reader4, LOCK_EX);
			fwrite($reader4, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
			flock($reader4, LOCK_UN);
			fclose($reader4);
		}
//##############Processing 'other networks'
		else {
			if(file_exists($gnutella_typing2."/caches/good/store.dat") == false) {
				$create4 = fopen($gnutella_typing2."/caches/good/store.dat", "x");
				flock($create4, LOCK_EX);
				flock($create4, LOCK_UN);
				fclose($create4);
			}
			$reader4 = fopen($gnutella_typing2."/caches/good/store.dat", "a");
			flock($reader4, LOCK_EX);
			fwrite($reader4, $alt_cache_url."|".$cache_age."|".$engine."|".$date_stamp."|".$pong_http_response."\r\n");
			flock($reader4, LOCK_UN);
			fclose($reader4);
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
	///////////////Managing IP Tracking:
	$expire_ip_tracking = 3300;
	$control_reader = fopen("tracking/store.dat", "r+");
	flock($control_reader, LOCK_EX);
	$obtain_ip_tracking = file("tracking/store.dat");
	$ip_tracking_counter = count($obtain_ip_tracking);
	if ($ip_tracking_counter >= 1) {
		$marker = 0;
		$marker2 = 0;
		foreach ($obtain_ip_tracking as $list_point) {
			$second_point[$marker] = $list_point;
			$second_point[$marker] = trim($second_point[$marker]);
			$second_point[$marker] .= "\r\n";
			list( , $age[$marker]) = explode("|", $second_point[$marker]);
			$marker++;
		}
		ftruncate($control_reader, 0);
		for ($restrict = $marker; $restrict > 0; $restrict--) {
			$ager[$marker2] = time() - $age[$marker2];
			if ($ager[$marker2] < $expire_ip_tracking) {
				fwrite($control_reader, $second_point[$marker2]);
			}
			$marker2++;
		}
	}
	flock($control_reader, LOCK_UN);
	fclose($control_reader);
	///////////////Reading and writing IP Tracking:
	$reader10 = fopen("tracking/store.dat", "a+");
	flock($reader10, LOCK_EX);
	$age_now = time();
	$counter = 0;
	$incoming_judge = trim($incoming_judge);
	$age_now = trim($age_now);
	$incoming_full = $incoming_judge."|".$age_now."\r\n";
	fwrite($reader10, $incoming_full);
	$tracker_a = file("tracking/store.dat");
	flock($reader10, LOCK_UN);
	fclose($reader10);
	foreach($tracker_a as $full_track) {
		$full_track = trim($full_track);
		list($curr_now_ip, $age_read) = explode("|", $full_track);
		$diff_age = $age_now - $age_read;
		if ($diff_age < 3300) {
			if ($curr_now_ip == $incoming_judge) {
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