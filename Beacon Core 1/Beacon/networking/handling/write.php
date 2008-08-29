<?php
//#############
///Writing to file functions
//#############
///#########################Saving The Hosts:
function host_save($network, $host, $timestamp, $clustering, $client_name, $datestamp, $leaves) {
//##############Processing Given Network:
	if (isset($network) == true && isset($host) == true) {
		$network = strtolower($network);
		if(file_exists($network.'/hosts/store.dat') == false) {
			$createfile = fopen($network.'/hosts/store.dat', 'w');
			flock($createfile, LOCK_EX);
			flock($createfile, LOCK_UN);
			fclose($createfile);
		}
		$writefile = fopen($network.'/hosts/store.dat', 'a');
		flock($writefile, LOCK_EX);
		if (isset($clustering) == true) {
			fwrite($writefile, $host.'|'.$timestamp.'|'.$clustering.'|'.$client_name.'|'.$datestamp.'|'.$leaves."\r\n");
		}
		else {
			fwrite($writefile, $host.'|'.$timestamp.'|none|'.$client_name.'|'.$datestamp.'|'.$leaves."\r\n");
		}
		flock($writefile, LOCK_UN);
		fclose($writefile);
	}
}
//##############
///#########################Saving The Good URLs:
//##############
function good_url_save($network, $cache, $timestamp, $client_name, $datestamp, $cache_name) {
//##############Processing Given Network:
	if (isset($network) == true && isset($cache) == true) {
		$network = strtolower($network);
		if(file_exists($network.'/caches/good/store.dat') == false) {
			$createfile = fopen($network.'/caches/good/store.dat', 'w');
			flock($createfile, LOCK_EX);
			flock($createfile, LOCK_UN);
			fclose($createfile);
		}
		$writefile = fopen($network.'/caches/good/store.dat', 'a');
		flock($writefile, LOCK_EX);
		fwrite($writefile, $cache.'|'.$timestamp.'|'.$client_name.'|'.$datestamp.'|'.$cache_name."\r\n");
		flock($writefile, LOCK_UN);
		fclose($writefile);
	}
}
///#########################Tracking Incoming IP (Writing and Reading):
function too_early($incoming_judge, $connect_times) {
	if(file_exists('tracking/store.dat') == false) {
		$create8 = fopen('tracking/store.dat', 'w');
		flock($create8, LOCK_EX);
		flock($create8, LOCK_UN);
		fclose($create8);
	}
	///////////////Managing IP Tracking:
	$expire_ip_tracking = 3300;
	$control_reader = fopen('tracking/store.dat', 'r+');
	flock($control_reader, LOCK_EX);
	$obtain_ip_tracking = file('tracking/store.dat');
	$ip_tracking_counter = count($obtain_ip_tracking);
	if ($ip_tracking_counter >= 1) {
		$marker = 0;
		$marker2 = 0;
		foreach ($obtain_ip_tracking as $list_point) {
			$second_point[$marker] = $list_point;
			$second_point[$marker] = trim($second_point[$marker]);
			$second_point[$marker] .= "\r\n";
			list( , $age[$marker]) = explode('|', $second_point[$marker]);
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
	$reader10 = fopen('tracking/store.dat', 'a+');
	flock($reader10, LOCK_EX);
	$age_now = time();
	$counter = 0;
	$incoming_judge = trim($incoming_judge);
	$age_now = trim($age_now);
	$incoming_full = $incoming_judge.'|'.$age_now."\r\n";
	fwrite($reader10, $incoming_full);
	$tracker_a = file('tracking/store.dat');
	flock($reader10, LOCK_UN);
	fclose($reader10);
	foreach($tracker_a as $full_track) {
		$full_track = trim($full_track);
		list($curr_now_ip, $age_read) = explode('|', $full_track);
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
	else {
		return false;
	}
}
?>