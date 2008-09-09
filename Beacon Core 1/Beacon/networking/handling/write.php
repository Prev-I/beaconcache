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
		if ($clustering == true) {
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
?>