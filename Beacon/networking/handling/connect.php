<?php
//#################
//##Connect to URLs.
//#################
function connect_try($network, $cache_url_inprocessing, $fsockopen_active, $port_nonstandard, $timeout_time) {
	if($network == "gnutella" || $network == "gnutella2" || $network == "kad") {
		if (strstr($cache_url_inprocessing, "nyud.net") == true) {
			$d_count++;
			$existed_alittle = true;
			$no_connecting = true;
		}
		if (strstr($cache_url_inprocessing, "http://") == true) {
			$cache_url_arr = explode("://", $cache_url_inprocessing);
		}
		else {
			$d_count++;
			$existed_alittle = true;
			$no_connecting = true;
		}
		if (strstr($cache_url_arr[1], "/") == true) {
			$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
			$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
			$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
		}
		else {
			$url_final = $cache_url_arr[1];
			if (substr_count($cache_url_inprocessing, "80") == 1) {
				$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
			}
		}
		if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
			$d_count++;
			$existed_alittle = true;
			$no_connecting = true;
		}
		else {
			$last_dot = strripos($cache_url_arr[1], ".");
			$last_slash = strripos($cache_url_arr[1], "/");
			$last_questionmark = strripos($cache_url_arr[1], "?");
			if ($last_dot == true && $last_slash == true && $last_questionmark == true) {
				if ($last_dot > $last_slash) {
					if ($last_questionmark > $last_dot) {
						$d_count++;
						$existed_alittle = true;
						$no_connecting = true;
					}
				}
				elseif ($last_questionmark > $last_slash) {
					$d_count++;
					$existed_alittle = true;
					$no_connecting = true;
				}
			}
		}
		if (strpos($url_final, ":") == true) {
			$url_final_check = explode(":", $url_final);
			$url_final = $url_final_check[0];
		}
		if ($url_final_check[1] == false) {
			$cache_check_port = 80;
		}
		elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {
			$no_connecting = true;
		}
		else {
			$cache_check_port = $url_final_check[1];
		}
		if ($url_final_check[1] == 80) {
			$cache_url_inprocessing = str_replace(":80/", "/", $cache_url_inprocessing);
		}
		$url_final = "".$url_final;
		$bad_check = bad_gwc_check($delete_gwc_time, $network, $cache_url_inprocessing);
		if ($bad_check == true) {
			$no_connecting = true;
		}
		if ($no_connecting == false && $fsockopen_active == true) {
			$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
		}
		if ($connecting == false && $fsockopen_active == true) {	
			$d_count++;
			$existed_alittle = true;
		}
		elseif ($fsockopen_active == false) {
			$cache_url_inprocessing = false;
		}
		else {	//If Connected, Will Try To See If It's A Cache Or Not	
			$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=".$network;	//Adding The Ping Command
			$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
			$cacheping .= "Host: ".$url_final."\r\n";
			$cacheping .= "Connection: Close"."\r\n\r\n";
			fwrite($connecting, $cacheping);		//Sending The Data
			while(!feof($connecting)) {
				$parse_median = fgets($connecting);	//Getting The Data
				$conngets .= $parse_median;
				if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "i|pong") == true) {
					if (strstr($parse_median, "PONG ") == true) {
						$pong_found = str_replace("PONG ", "", $parse_median);
					}
					elseif (stristr($parse_median, "i|pong|") == true) {
						$pong_found = str_ireplace("i|pong|", "", $parse_median);
						$breakpoint_pong = strpos($pong_found, "|");
						$pong_found = substr($pong_found, 0, $breakpoint_pong);
					}
				}
			}
			$success_q = strstr($conngets, "PONG");
			$success_q2 = stristr($conngets, "i|pong");
			$success_q3 = stristr($conngets, "|gnutella2");
			$success_kill = stristr($conngets, "i|net-not-supported");
			$success_kill2 = stristr($conngets, "ERROR: Network not supported");
			$success_mute = stristr($conngets, "MWebCache");
			$bad_html1 = stristr($conngets, "<html");
			$bad_html2 = stristr($conngets, "<head");
			$bad_html3 = stristr($conngets, "<font");
			$bad_html4 = stristr($conngets, "<script");
			$bad_html5 = stristr($conngets, "<body");
			$blowup1 = stristr($conngets, "warning");
			$blowup2 = stristr($conngets, "error");
			if ($success_q == false && $success_q2 == false) {
				$d_count++;
				$existed_alittle = true;
			}
			if ($network == "gnutella2") {
				$success_q3 = false;
			}
			elseif ($success_q3 == true || $success_kill == true || $success_kill2 == true || $success_mute == true) {
				$d_count++;
				$existed_alittle = true;
			}
			elseif ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
				$d_count++;
				$existed_alittle = true;
			}
			else {
			}
			fclose($connecting);
		}
		//Wrap-Up
		if ($cache_url_inprocessing == false) {
			$d_count++;
			$existed_alittle = true;
		}
		if ($d_count == 0 && $existed_alittle == false) {
			return true;
		}
		else {
			return false;
		}
	}
	else {
		return false;
	}
}
?>