<?php
//##################
///GWebCache Spec. 2 Procedure:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($cache_spec == "2") {
	save_client($client, $version);		//Saving Client Name
///Decide Whether To Accept An Update And/Or Serve A Request...
	if ($do_ping == true) {
		stats_write_update();	//Update Stats
//#############################################################################################Update:
//########################
////////////////////Gnutella Updates:
//########################
		if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
			$timer_gnutella_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("gnutella/hosts/store.dat") == false) {
					$creation1 = fopen("gnutella/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$ff_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$ff_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$ff_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$ff_count++;
					}
				}
//Checking For Duplicates
				if ($single_thread == true) {
					if(file_exists("tracking/thread_track_g1_ip.dat") == false) {
						$achgssa = fopen("tracking/thread_track_g1_ip.dat", "x");
						flock($achgssa, LOCK_EX);
						flock($achgssa, LOCK_UN);
						fclose($achgssa);
					}
					$altreader111122 = fopen("tracking/thread_track_g1_ip.dat", "r+");
					flock($altreader111122, LOCK_EX);
				}
				$control_reader = fopen("gnutella/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_g1_hosts_num; $double_check22 >= 0; $double_check22--) {
					list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
					list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
					if ($double_che_ipper[$double_check22] == $double_cip) {
						$ff_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($ff_count == true) {			//Give Error
					$ip_bad = true;
				}
				if ($ff_count == false && $ip_inprocessing == true) {
					host_save($which_gnutella, $ip_inprocessing, $timer_gnutella_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already", $other_networks_active, $other_networks));
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					save_warning();
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					save_warning();
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					save_warning();
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists("gnutella/caches/good/store.dat") == false) {
					$creation3 = fopen("gnutella/caches/good/store.dat", "x");
					flock($creation3, LOCK_EX);
					flock($creation3, LOCK_UN);
					fclose($creation3);
				}
//Checking For Duplicates:
				$control_reader = fopen("gnutella/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_g1_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$d_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$d_count++;
						$already_updated = true;
					}
				}
				if ($d_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$d_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$d_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$d_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$d_count++;																//Illegal Format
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
								$d_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$d_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, $which_gnutella, $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$d_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=gnutella";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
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
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					$success_q3 = stristr($conngets, "|gnutella2");
					$success_q4 = stristr($conngets, "i|pong|Bazooka");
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
					elseif ($success_q3 == true || $success_q4 == true || $success_kill == true || $success_kill2 == true || $success_mute == true) {
						$d_count++;
						$existed_alittle = true;
					}
					elseif ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
						$d_count++;
						$existed_alittle = true;
					}
					else {
						if ($d_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&hostfile=1&client=TEST&version=".$very_short_name."&net=gnutella";	//Adding The Get / Hostfile Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$d_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($d_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$d_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
									//Could be Spec. 1
									}
									if ($d_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if($cacheaddress != "") {
											if($cacheaddress != "http://") {
												$cache_me2 = explode("://", $cacheaddress);
												if($this_cache_detect == $cache_me2[1]) {
													$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
													$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=gnutella&update=1&url=".$cacheaddress;	//Adding The URL Update Command
													$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
													$cacheping .= "Host: ".$url_final."\r\n";
													$cacheping .= "User-Agent: ".$cache_ver."\r\n";
													$cacheping .= "Connection: Close"."\r\n\r\n";
													fwrite($connecting, $cacheping);		//Sending The Data
													fclose($connecting);
												}
											}
										}
									}
								}
							}
						}
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$d_count++;
					$existed_alittle = true;
				}
				if ($d_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_g1_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g1_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g1_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen("gnutella/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file("gnutella/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_g1_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_gnutella_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already", $other_networks_active, $other_networks));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//########################
////////////////////Gnutella2 Updates:
//########################
		elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
			$timer_gnutella2_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("gnutella2/hosts/store.dat") == false) {
					$creation1 = fopen("gnutella2/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$q_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$q_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$q_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$q_count++;
					}
				}
//Checking For Duplicates
				if ($single_thread == true) {
					if(file_exists("tracking/thread_track_g2_ip.dat") == false) {
						$achgssa = fopen("tracking/thread_track_g2_ip.dat", "x");
						flock($achgssa, LOCK_EX);
						flock($achgssa, LOCK_UN);
						fclose($achgssa);
					}
					$altreader111122 = fopen("tracking/thread_track_g2_ip.dat", "r+");
					flock($altreader111122, LOCK_EX);
				}
				$control_reader = fopen("gnutella2/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella2/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_g2_hosts_num; $double_check22 >= 0; $double_check22--) {
					list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
					list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
					if ($double_che_ipper[$double_check22] == $double_cip) {
						$q_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($q_count == true) {		//Error
					$ip_bad == true;
				}
				if ($q_count == false && $ip_inprocessing == true) {
					host_save($which_gnutella, $ip_inprocessing, $timer_gnutella2_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists("gnutella2/caches/good/store.dat") == false) {
					$creation6 = fopen("gnutella2/caches/good/store.dat", "x");
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen("gnutella2/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("gnutella2/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_g2_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$c_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$c_count++;
						$already_updated = true;
					}
				}
				if ($c_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$c_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$c_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$c_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$c_count++;																//Illegal Format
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
								$c_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$c_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, $which_gnutella, $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$c_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=gnutella2";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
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
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					$success_q3 = stristr($conngets, "gnutella2");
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
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "i|pong" detect...
						if ($success_q3 == false) {	
							if ($success_mute == true) {							//MUTE_net detect...
								$c_count++;
								$existed_alittle = true;
							}
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&client=TEST&version=".$very_short_name."&net=gnutella2";	//Adding The Get Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$c_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if($cacheaddress != "") {
											if($cacheaddress != "http://") {
												$cache_me2 = explode("://", $cacheaddress);
												if($this_cache_detect == $cache_me2[1]) {
													$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
													$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=gnutella2&update=1&url=".$cacheaddress;	//Adding The URL Update Command
													$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
													$cacheping .= "Host: ".$url_final."\r\n";
													$cacheping .= "User-Agent: ".$cache_ver."\r\n";
													$cacheping .= "Connection: Close"."\r\n\r\n";
													fwrite($connecting, $cacheping);		//Sending The Data
													fclose($connecting);
												}
											}
										}
									}
								}
							}
						}
					}
					else {															//NOT A GWebCache...
						$c_count++;
						$existed_alittle = true;
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$c_count++;
					$existed_alittle = true;
				}
				if ($c_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_g2_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_g2_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_g2_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen("gnutella2/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file("gnutella2/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_g2_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_gnutella2_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already", $other_networks_active, $other_networks));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//########################
////////////////////Kad Updates:
//########################
		elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
			$timer_kad_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("kad/hosts/store.dat") == false) {
					$creation1 = fopen("kad/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$q_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$q_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$q_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$q_count++;
					}
				}
//Checking For Duplicates
				if ($single_thread == true) {
					if(file_exists("tracking/thread_track_kad_ip.dat") == false) {
						$achgssa = fopen("tracking/thread_track_kad_ip.dat", "x");
						flock($achgssa, LOCK_EX);
						flock($achgssa, LOCK_UN);
						fclose($achgssa);
					}
					$altreader111122 = fopen("tracking/thread_track_kad_ip.dat", "r+");
					flock($altreader111122, LOCK_EX);
				}
				$control_reader = fopen("kad/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("kad/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_kad_hosts_num; $double_check22 >= 0; $double_check22--) {
					list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
					list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
					if ($double_che_ipper[$double_check22] == $double_cip) {
						$q_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($q_count == true) {		//Error
					$ip_bad == true;
				}
				if ($q_count == false && $ip_inprocessing == true) {
					host_save($which_gnutella, $ip_inprocessing, $timer_kad_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists("kad/caches/good/store.dat") == false) {
					$creation6 = fopen("kad/caches/good/store.dat", "x");
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen("kad/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file("kad/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_kad_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$c_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$c_count++;
						$already_updated = true;
					}
				}
				if ($c_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$c_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$c_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$c_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$c_count++;																//Illegal Format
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
								$c_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$c_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, $which_gnutella, $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$c_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=kad";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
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
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					//$success_q3 = stristr($conngets, "kad");					//Secondary Parameter requirement was too strict :P
					$success_q4 = stristr($conngets, "i|pong|Bazooka");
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
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "i|pong" detect...
						/*if ($success_q3 == false) {
							$c_count++;
							$existed_alittle = true;
						}*/
						if ($success_q4 == true || $success_mute == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&client=TEST&version=".$very_short_name."&net=kad";	//Adding The Get Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$c_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if($cacheaddress != "") {
											if($cacheaddress != "http://") {
												$cache_me2 = explode("://", $cacheaddress);
												if($this_cache_detect == $cache_me2[1]) {
													$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
													$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=kad&update=1&url=".$cacheaddress;	//Adding The URL Update Command
													$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
													$cacheping .= "Host: ".$url_final."\r\n";
													$cacheping .= "User-Agent: ".$cache_ver."\r\n";
													$cacheping .= "Connection: Close"."\r\n\r\n";
													fwrite($connecting, $cacheping);		//Sending The Data
													fclose($connecting);
												}
											}
										}
									}
								}
							}
						}
					}
					else {															//NOT A GWebCache...
						$c_count++;
						$existed_alittle = true;
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$c_count++;
					$existed_alittle = true;
				}
				if ($c_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_kad_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_kad_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_kad_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen("kad/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file("kad/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_kad_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_kad_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already", $other_networks_active, $other_networks));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//########################
////////////////////Other Networks Updates:
//########################
		elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
			$timer_oth_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists($which_gnutella."/hosts/store.dat") == false) {
					$creation1 = fopen($which_gnutella."/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$q_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$q_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$q_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$q_count++;
					}
				}
//Checking For Duplicates
				if ($single_thread == true) {
					if(file_exists("tracking/thread_track_oth_".$which_gnutella."_ip.dat") == false) {
						$achgssa = fopen("tracking/thread_track_oth_".$which_gnutella."_ip.dat", "x");
						flock($achgssa, LOCK_EX);
						flock($achgssa, LOCK_UN);
						fclose($achgssa);
					}
					$altreader111122 = fopen("tracking/thread_track_oth_".$which_gnutella."_ip.dat", "r+");
					flock($altreader111122, LOCK_EX);
				}
				$control_reader = fopen($which_gnutella."/hosts/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file($which_gnutella."/hosts/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($double_cip, ) = explode(":", $ip_inprocessing);
				for ($double_check22 = $limit_other_hosts_num; $double_check22 >= 0; $double_check22--) {
					list($double_chek_ipper[$double_check22], , ) = explode("|", $double_checker[$double_check22]);
					list($double_che_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
					if ($double_che_ipper[$double_check22] == $double_cip) {
						$q_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($q_count == true) {		//Error
					$ip_bad == true;
				}
				if ($q_count == false && $ip_inprocessing == true) {
					host_save($which_gnutella, $ip_inprocessing, $timer_oth_host, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, $cluster_out, $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "ip_already", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_ip", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
				echo ("i|update|period|".$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists($which_gnutella."/caches/good/store.dat") == false) {
					$creation6 = fopen($which_gnutella."/caches/good/store.dat", "x");
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen($which_gnutella."/caches/good/store.dat", "r+");
				flock($control_reader, LOCK_EX);
				$double_checker = file($which_gnutella."/caches/good/store.dat");
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect2 = "http://".$this_cache_detect;
				list( , $this_cache_detect3) = explode("://", $this_cache_detect2);
				list($this_cache_detect3, ) = explode(":", $this_cache_detect3);
				list( , $cache_url_inprocessing_porcessed_agg) = explode("://", $cache_url_inprocessing);
				list($cache_url_inprocessing_porcessed_agg, ) = explode(":", $cache_url_inprocessing_porcessed_agg);
				if (!empty($double_checker) == true) {
					for ($double_check22 = $limit_other_urls_num; $double_check22 >= 0; $double_check22--) {
						list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
						list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
						list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
						if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
							$url_check_stri1 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
							$url_check_stri2 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$c_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (stristr($this_cache_detect3, $cache_url_inprocessing_porcessed_agg) == true || stristr($cache_url_inprocessing_porcessed_agg, $this_cache_detect3) == true) {
						$c_count++;
						$already_updated = true;
					}
				}
				if ($c_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (strstr($cache_url_inprocessing, "nyud.net") == true) {
					$c_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_inprocessing, "http://") == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$c_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], "/") == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$c_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, "//") == true || strstr($folder_carry_later, "/.") == true || strstr($folder_carry_later, "./") == true) {
					$c_count++;																//Illegal Format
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
								$c_count++;													//Illegal Format
								$existed_alittle = true;
								$no_connecting = true;
							}
						}
						elseif ($last_questionmark > $last_slash) {
							$c_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ":") == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(":", $url_final);
					$url_final = $url_final_check[0];
				}
				if ($url_final_check[1] == false) {											//Defaulting Port Number To 80.
					$cache_check_port = 80;
				}
				elseif ($url_final_check[1] != 80 && $port_nonstandard == false) {			//Firewalled :(
					$no_connecting = true;
				}
				else {																		//Grabbing Port Number From The Split Earlier
					$cache_check_port = $url_final_check[1];
				}
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port Fro HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, $which_gnutella, $cache_url_inprocessing);
				if ($bad_check == true) {													//No Connect - Temp. Ban.
					$no_connecting = true;
				}
				if ($no_connecting == false && $fsockopen_active == true) {
					$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
				}
				if ($connecting == false && $fsockopen_active == true) {	
					$c_count++;
					$existed_alittle = true;
				}
				elseif ($fsockopen_active == false) {										//URL ALWAYS Passes If fsockopen Is Disabled
					$cache_url_inprocessing = $cache_url_inprocessing;
				}
				else {	//If Connected, Will Try To See If It's A Cache Or Not	
					$folder_carry_later2 = $folder_carry_later;
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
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
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "i|pong");
					//$success_q3 = stristr($conngets, $which_gnutella);					//Secondary Parameter requirement was too strict :P
					$success_q4 = stristr($conngets, "i|pong|Bazooka");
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
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "i|pong" detect...
						/*if ($success_q3 == false) {
							$c_count++;
							$existed_alittle = true;
						}*/
						if ($success_q4 == true || $success_mute == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($success_kill == true || $success_kill2 == true) {		//"net-not-supported" detect...
							$c_count++;
							$existed_alittle = true;
						}
						if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2."?get=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Get Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "not") == true) {
										$c_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = stristr($conngets, "<html");
									$bad_html2 = stristr($conngets, "<head");
									$bad_html3 = stristr($conngets, "<font");
									$bad_html4 = stristr($conngets, "<script");
									$bad_html5 = stristr($conngets, "<body");
									$spec2_only_grab1 = stristr($conngets, "i|");
									$spec2_only_grab2 = stristr($conngets, "u|");
									$spec2_only_grab3 = stristr($conngets, "h|");
									$blowup1 = stristr($conngets, "warning");
									$blowup2 = stristr($conngets, "error");
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if($cacheaddress != "") {
											if($cacheaddress != "http://") {
												$cache_me2 = explode("://", $cacheaddress);
												if($this_cache_detect == $cache_me2[1]) {
													$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
													$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."&net=".$which_gnutella."&update=1&url=".$cacheaddress;	//Adding The URL Update Command
													$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
													$cacheping .= "Host: ".$url_final."\r\n";
													$cacheping .= "User-Agent: ".$cache_ver."\r\n";
													$cacheping .= "Connection: Close"."\r\n\r\n";
													fwrite($connecting, $cacheping);		//Sending The Data
													fclose($connecting);
												}
											}
										}
									}
								}
							}
						}
					}
					else {															//NOT A GWebCache...
						$c_count++;
						$existed_alittle = true;
					}
				}
//Wrap-Up
				if ($cache_url_inprocessing == false) {
					$c_count++;
					$existed_alittle = true;
				}
				if ($c_count == false && $cache_url_inprocessing != false) {
					if ($single_thread == true) {
						if(file_exists("tracking/thread_track_oth_".$which_gnutella."_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_oth_".$which_gnutella."_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_oth_".$which_gnutella."_url.dat", "r+");
						flock($altreader111122, LOCK_EX);
					}
					$control_reader = fopen($which_gnutella."/caches/good/store.dat", "r+");
					flock($control_reader, LOCK_EX);
					$double_checker = file($which_gnutella."/caches/good/store.dat");
					flock($control_reader, LOCK_UN);
					fclose($control_reader);
					if (!empty($double_checker) == true) {
						for ($double_check22 = $limit_other_urls_num; $double_check22 >= 0; $double_check22--) {
							list($double_chek_ipper[$double_check22], ) = explode("|", $double_checker[$double_check22]);
							list( , $double_chek_ipper[$double_check22]) = explode("://", $double_chek_ipper[$double_check22]);
							list($double_chek_ipper[$double_check22], ) = explode(":", $double_chek_ipper[$double_check22]);
							if ($cache_url_inprocessing_porcessed_agg == true && $double_chek_ipper[$double_check22] == true) {
								$url_check_stri3 = stristr($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg);
								$url_check_stri4 = stristr($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]);
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipapade = true;
							}
							else {
								$skipapade = false;
							}
						}
					}
					if ($skipapade == false) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_oth_host, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					}
				}
				elseif ($already_updated == true) {
					if ($ok_safer == true) {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok_safe", "", $other_networks_active, $other_networks));
					}
					else {
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "already", $other_networks_active, $other_networks));
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "ok", "", $other_networks_active, $other_networks));
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "update", "warning", "rejected_url", $other_networks_active, $other_networks));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ("i|update|period|".$expire_urls_num."\r\n");
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die("ERROR: Network not supported\r\n"."i|net-not-supported\r\n");
		}
//#############################################################################################END Updates
	}
/////////////////////////////////////////////////
	if ($do_request == true || $hostfile == true || $urlfile == true) {
		stats_write_request();	//Requests Stats
//#############################################################################################Requests:
//########################
////////////////////Gnutella Requests:
//########################
		if ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
			$time_rd1 = time();
			$reader3_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader3_reader, LOCK_EX);
			$getting_hosts_g1 = file("gnutella/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_g1);
			}
			flock($reader3_reader, LOCK_UN);
			fclose($reader3_reader);
			$reader4_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader4_reader, LOCK_EX);
			$getting_caches_g1 = file("gnutella/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_g1);
			}
			flock($reader4_reader, LOCK_UN);
			fclose($reader4_reader);
			$k = count($getting_hosts_g1);
			$count_offset_host = $k;
			$k_k = count($getting_caches_g1);
			$count_offset_url = $k_k;
			if (empty($getting_hosts_g1) == true && empty($getting_caches_g1) == true) {
				$pong_g1_output .= "i|NO-URL-NO-HOSTS\r\n";
				$pong_g1_output .= "h|0.0.0.0:0\r\n";
			}
			else {
				while ($k >= 0) {
					list($g1_ip_hosts_read[$k], $g1_age_hosts_read[$k], $cluster_outputs[$k], , ) = explode("|", $getting_hosts_g1[$k]);
					if ($cluster_outputs[$k] == "none") {
						$cluster_outputs[$k] = false;
					}
					$g1_age_hosts_diff[$k] = $time_rd1 - $g1_age_hosts_read[$k];
					$k--;
				}
				while ($k_k >= 0) {
					list($g1_url_caches_read[$k_k], $g1_age_caches_read[$k_k], , ) = explode("|", $getting_caches_g1[$k_k]);
					$g1_age_caches_diff[$k_k] = $time_rd1 - $g1_age_caches_read[$k_k];
					$k_k--;
				}
				if ($hostfile == true || $urlfile == true) {
					if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
						if ($count_offset_host > $output_g1_hosts_num) {
							$g1_output_offset_host = $count_offset_host - $output_g1_hosts_num;
							$output_g1_hosts_num2 = $g1_output_offset_host + $output_g1_hosts_num;
						}
						else {
							$g1_output_offset_host = 0;
							$output_g1_hosts_num2 = $output_g1_hosts_num;
						}
						for ($g = $g1_output_offset_host; $g < $output_g1_hosts_num2;) {
							if ($g1_ip_hosts_read[$g1_output_offset_host] == null) {
								$pong_g1_output .= "i|NO-HOSTS\r\n";
								$pong_g1_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella hosts exist!
								$pong_g1_output .= "h|0.0.0.0:0\r\n";
							}
							if ($g1_ip_hosts_read[$g] == null) {
								//$g = $output_g1_hosts_num;	//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($g1_ip_hosts_read[$g] != null) {
								if ($cluster_outputs[$g] == false) {
									$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], false);
								}
								elseif ($cluster_outputs[$g] == true) {
									$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], $cluster_outputs[$g]);
								}
								$pong_g1_output .= "\r\n";
							}
							$g++;
						}
					}
					if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
						if ($count_offset_url > $output_g1_urls_num) {
							$g1_output_offset_url = $count_offset_url - $output_g1_urls_num;
							$output_g1_urls_num2 = $g1_output_offset_url + $output_g1_urls_num;
						}
						else {
							$g1_output_offset_url = 0;
							$output_g1_urls_num2 = $output_g1_urls_num;
						}
						for ($w = $g1_output_offset_url; $w < $output_g1_urls_num2;) {
							if ($g1_url_caches_read[$g1_output_offset_url] == null) {
								$pong_g1_output .= "i|NO-URL\r\n";
								$pong_g1_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella alt. caches exist!
							}
							if ($g1_url_caches_read[$w] == null) {
								//$w = $output_g1_urls_num;		//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($g1_url_caches_read[$w] != null) {
								$pong_g1_output .= output_url($g1_url_caches_read[$w], $g1_age_caches_diff[$w]);
								$pong_g1_output .= "\r\n";
							}
							$w++;
						}
					}
				}
				else {
//##############Outputting Hosts And Caches:
					if ($count_offset_host > $output_g1_hosts_num) {
						$g1_output_offset_host = $count_offset_host - $output_g1_hosts_num;
						$output_g1_hosts_num2 = $g1_output_offset_host + $output_g1_hosts_num;
					}
					else {
						$g1_output_offset_host = 0;
						$output_g1_hosts_num2 = $output_g1_hosts_num;
					}
					for ($g = $g1_output_offset_host; $g < $output_g1_hosts_num2;) {
						if ($g1_ip_hosts_read[$g1_output_offset_host] == null) {
							$pong_g1_output .= "i|NO-HOSTS\r\n";
							$pong_g1_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella hosts exist!
							$pong_g1_output .= "h|0.0.0.0:0\r\n";
						}
						if ($g1_ip_hosts_read[$g] == null) {
							//$g = $output_g1_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g1_ip_hosts_read[$g] != null) {
							if ($cluster_outputs[$g] == false) {
								$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], false);
							}
							elseif ($cluster_outputs[$g] == true) {
								$pong_g1_output .= output_host($g1_ip_hosts_read[$g], $g1_age_hosts_diff[$g], $cluster_outputs[$g]);
							}
							$pong_g1_output .= "\r\n";
						}
						$g++;
					}
					if ($count_offset_url > $output_g1_urls_num) {
						$g1_output_offset_url = $count_offset_url - $output_g1_urls_num;
						$output_g1_urls_num2 = $g1_output_offset_url + $output_g1_urls_num;
					}
					else {
						$g1_output_offset_url = 0;
						$output_g1_urls_num2 = $output_g1_urls_num;
					}
					for ($w = $g1_output_offset_url; $w < $output_g1_urls_num2;) {
						if ($g1_url_caches_read[$g1_output_offset_url] == null) {
							$pong_g1_output .= "i|NO-URL\r\n";
							$pong_g1_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella alt. caches exist!
						}
						if ($g1_url_caches_read[$w] == null) {
							//$w = $output_g1_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g1_url_caches_read[$w] != null) {
							$pong_g1_output .= output_url($g1_url_caches_read[$w], $g1_age_caches_diff[$w]);
							$pong_g1_output .= "\r\n";
						}
						$w++;
					}
				}
			}
//##############Outputting Result:
			if ($pong_g1_output != null || $pong_g1_output == true) {
				echo ($pong_g1_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing\r\n");
			}
		}
//########################
////////////////////Gnutella2 Requests:
//########################
		elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
			$time_rd2 = time();
			$reader5_reader = fopen("gnutella2/hosts/store.dat", "r+");
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_g2 = file("gnutella2/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_g2);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen("gnutella2/hosts/store.dat", "r+");
			flock($reader6_reader, LOCK_EX);
			$getting_caches_g2 = file("gnutella2/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_g2);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_g2);
			$count_offset_host = $gh;
			$gh_gh = count($getting_caches_g2);
			$count_offset_url = $gh_gh;
			if (empty($getting_hosts_g2) == true && empty($getting_caches_g2) == true) {
				$pong_g2_output .= "i|NO-URL-NO-HOSTS\r\n";
				$pong_g2_output .= "h|0.0.0.0:0\r\n";
			}
			else {
				while ($gh >= 0) {
					list($g2_ip_hosts_read[$gh], $g2_age_hosts_read[$gh], $cluster_outputs[$gh], , ) = explode("|", $getting_hosts_g2[$gh]);
					if ($cluster_outputs[$gh] == "none") {
						$cluster_outputs[$gh] = false;
					}
					$g2_age_hosts_diff[$gh] = $time_rd2 - $g2_age_hosts_read[$gh];
					$gh--;
				}
				while ($gh_gh >= 0) {
					list($g2_url_caches_read[$gh_gh], $g2_age_caches_read[$gh_gh], , ) = explode("|", $getting_caches_g2[$gh_gh]);
					$g2_age_caches_diff[$gh_gh] = $time_rd2 - $g2_age_caches_read[$gh_gh];
					$gh_gh--;
				}
				if ($hostfile == true || $urlfile == true) {
					if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
						if ($count_offset_host > $output_g2_hosts_num) {
							$g2_output_offset_host = $count_offset_host - $output_g2_hosts_num;
							$output_g2_hosts_num2 = $g2_output_offset_host + $output_g2_hosts_num;
						}
						else {
							$g2_output_offset_host = 0;
							$output_g2_hosts_num2 = $output_g2_hosts_num;
						}
						for ($i = $g2_output_offset_host; $i < $output_g2_hosts_num2;) {
							if ($g2_ip_hosts_read[$g2_output_offset_host] == null) {
								$pong_g2_output .= "i|NO-HOSTS\r\n";
								$pong_g2_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella2 hosts exist!
								$pong_g2_output .= "h|0.0.0.0:0\r\n";
							}
							if ($g2_ip_hosts_read[$i] == null) {
								//$i = $output_g2_hosts_num;	//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($g2_ip_hosts_read[$i] != null) {
								if ($cluster_outputs[$i] == false) {
									$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], false);
								}
								elseif ($cluster_outputs[$i] == true) {
									$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], $cluster_outputs[$i]);
								}
								$pong_g2_output .= "\r\n";
							}
							$i++;
						}
					}
					if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
						if ($count_offset_url > $output_g2_urls_num) {
							$g2_output_offset_url = $count_offset_url - $output_g2_urls_num;
							$output_g2_urls_num2 = $g2_output_offset_url + $output_g2_urls_num;
						}
						else {
							$g2_output_offset_url = 0;
							$output_g2_urls_num2 = $output_g2_urls_num;
						}
						for ($j = $g2_output_offset_url; $j < $output_g2_urls_num2;) {
							if ($g2_url_caches_read[$g2_output_offset_url] == null) {
								$pong_g2_output .= "i|NO-URL\r\n";
								$pong_g2_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella2 alt. caches exist!
							}
							if ($g2_url_caches_read[$j] == null) {
								//$j = $output_g2_urls_num;		//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($g2_url_caches_read[$j] != null) {
								$pong_g2_output .= output_url($g2_url_caches_read[$j], $g2_age_caches_diff[$j]);
								$pong_g2_output .= "\r\n";
							}
							$j++;
						}
					}
				}
				else {
//##############Outputting Hosts And Caches:
					if ($count_offset_host > $output_g2_hosts_num) {
						$g2_output_offset_host = $count_offset_host - $output_g2_hosts_num;
						$output_g2_hosts_num2 = $g2_output_offset_host + $output_g2_hosts_num;
					}
					else {
						$g2_output_offset_host = 0;
						$output_g2_hosts_num2 = $output_g2_hosts_num;
					}
					for ($i = $g2_output_offset_host; $i < $output_g2_hosts_num2;) {
						if ($g2_ip_hosts_read[$g2_output_offset_host] == null) {
							$pong_g2_output .= "i|NO-HOSTS\r\n";
							$pong_g2_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No gnutella2 hosts exist!
							$pong_g2_output .= "h|0.0.0.0:0\r\n";
						}
						if ($g2_ip_hosts_read[$i] == null) {
							//$i = $output_g2_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g2_ip_hosts_read[$i] != null) {
							if ($cluster_outputs[$i] == false) {
								$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], false);
							}
							elseif ($cluster_outputs[$i] == true) {
								$pong_g2_output .= output_host($g2_ip_hosts_read[$i], $g2_age_hosts_diff[$i], $cluster_outputs[$i]);
							}
							$pong_g2_output .= "\r\n";
						}
						$i++;
					}
					if ($count_offset_url > $output_g2_urls_num) {
						$g2_output_offset_url = $count_offset_url - $output_g2_urls_num;
						$output_g2_urls_num2 = $g2_output_offset_url + $output_g2_urls_num;
					}
					else {
						$g2_output_offset_url = 0;
						$output_g2_urls_num2 = $output_g2_urls_num;
					}
					for ($j = $g2_output_offset_url; $j < $output_g2_urls_num2;) {
						if ($g2_url_caches_read[$g2_output_offset_url] == null) {
							$pong_g2_output .= "i|NO-URL\r\n";
							$pong_g2_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No gnutella2 alt. caches exist!
						}
						if ($g2_url_caches_read[$j] == null) {
							//$j = $output_g2_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($g2_url_caches_read[$j] != null) {
							$pong_g2_output .= output_url($g2_url_caches_read[$j], $g2_age_caches_diff[$j]);
							$pong_g2_output .= "\r\n";
						}
						$j++;
					}
				}
			}
//##############Outputting Result:
			if ($pong_g2_output != null || $pong_g2_output == true) {
				echo ($pong_g2_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing");
			}
		}
//########################
////////////////////Kad Requests:
//########################
		elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
			$time_rd2 = time();
			$reader5_reader = fopen("kad/hosts/store.dat", "r+");
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_kad = file("kad/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_kad);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen("kad/hosts/store.dat", "r+");
			flock($reader6_reader, LOCK_EX);
			$getting_caches_kad = file("kad/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_kad);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_kad);
			$count_offset_host = $gh;
			$gh_gh = count($getting_caches_kad);
			$count_offset_url = $gh_gh;
			if (empty($getting_hosts_kad) == true && empty($getting_caches_kad) == true) {
				$pong_kad_output .= "i|NO-URL-NO-HOSTS\r\n";
				$pong_kad_output .= "h|0.0.0.0:0\r\n";
			}
			else {
				while ($gh >= 0) {
					list($kad_ip_hosts_read[$gh], $kad_age_hosts_read[$gh], $cluster_outputs[$gh], , ) = explode("|", $getting_hosts_kad[$gh]);
					if ($cluster_outputs[$gh] == "none") {
						$cluster_outputs[$gh] = false;
					}
					$kad_age_hosts_diff[$gh] = $time_rd2 - $kad_age_hosts_read[$gh];
					$gh--;
				}
				while ($gh_gh >= 0) {
					list($kad_url_caches_read[$gh_gh], $kad_age_caches_read[$gh_gh], , ) = explode("|", $getting_caches_kad[$gh_gh]);
					$kad_age_caches_diff[$gh_gh] = $time_rd2 - $kad_age_caches_read[$gh_gh];
					$gh_gh--;
				}
				if ($hostfile == true || $urlfile == true) {
					if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
						if ($count_offset_host > $output_kad_hosts_num) {
							$kad_output_offset_host = $count_offset_host - $output_kad_hosts_num;
							$output_kad_hosts_num2 = $kad_output_offset_host + $output_kad_hosts_num;
						}
						else {
							$kad_output_offset_host = 0;
							$output_kad_hosts_num2 = $output_kad_hosts_num;
						}
						for ($i = $kad_output_offset_host; $i < $output_kad_hosts_num2;) {
							if ($kad_ip_hosts_read[$kad_output_offset_host] == null) {
								$pong_kad_output .= "i|NO-HOSTS\r\n";
								$pong_kad_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No kad hosts exist!
								$pong_kad_output .= "h|0.0.0.0:0\r\n";
							}
							if ($kad_ip_hosts_read[$i] == null) {
								//$i = $output_kad_hosts_num;	//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($kad_ip_hosts_read[$i] != null) {
								if ($cluster_outputs[$i] == false) {
									$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], false);
								}
								elseif ($cluster_outputs[$i] == true) {
									$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], $cluster_outputs[$i]);
								}
								$pong_kad_output .= "\r\n";
							}
							$i++;
						}
					}
					if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
						if ($count_offset_url > $output_kad_urls_num) {
							$kad_output_offset_url = $count_offset_url - $output_kad_urls_num;
							$output_kad_urls_num2 = $kad_output_offset_url + $output_kad_urls_num;
						}
						else {
							$kad_output_offset_url = 0;
							$output_kad_urls_num2 = $output_kad_urls_num;
						}
						for ($j = $kad_output_offset_url; $j < $output_kad_urls_num2;) {
							if ($kad_url_caches_read[$kad_output_offset_url] == null) {
								$pong_kad_output .= "i|NO-URL\r\n";
								$pong_kad_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No kad alt. caches exist!
							}
							if ($kad_url_caches_read[$j] == null) {
								//$j = $output_kad_urls_num;		//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($kad_url_caches_read[$j] != null) {
								$pong_kad_output .= output_url($kad_url_caches_read[$j], $kad_age_caches_diff[$j]);
								$pong_kad_output .= "\r\n";
							}
							$j++;
						}
					}
				}
				else {
//##############Outputting Hosts And Caches:
					if ($count_offset_host > $output_kad_hosts_num) {
						$kad_output_offset_host = $count_offset_host - $output_kad_hosts_num;
						$output_kad_hosts_num2 = $kad_output_offset_host + $output_kad_hosts_num;
					}
					else {
						$kad_output_offset_host = 0;
						$output_kad_hosts_num2 = $output_kad_hosts_num;
					}
					for ($i = $kad_output_offset_host; $i < $output_kad_hosts_num2;) {
						if ($kad_ip_hosts_read[$kad_output_offset_host] == null) {
							$pong_kad_output .= "i|NO-HOSTS\r\n";
							$pong_kad_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No kad hosts exist!
							$pong_kad_output .= "h|0.0.0.0:0\r\n";
						}
						if ($kad_ip_hosts_read[$i] == null) {
							//$i = $output_kad_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($kad_ip_hosts_read[$i] != null) {
							if ($cluster_outputs[$i] == false) {
								$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], false);
							}
							elseif ($cluster_outputs[$i] == true) {
								$pong_kad_output .= output_host($kad_ip_hosts_read[$i], $kad_age_hosts_diff[$i], $cluster_outputs[$i]);
							}
							$pong_kad_output .= "\r\n";
						}
						$i++;
					}
					if ($count_offset_url > $output_kad_urls_num) {
						$kad_output_offset_url = $count_offset_url - $output_kad_urls_num;
						$output_kad_urls_num2 = $kad_output_offset_url + $output_kad_urls_num;
					}
					else {
						$kad_output_offset_url = 0;
						$output_kad_urls_num2 = $output_kad_urls_num;
					}
					for ($j = $kad_output_offset_url; $j < $output_kad_urls_num2;) {
						if ($kad_url_caches_read[$kad_output_offset_url] == null) {
							$pong_kad_output .= "i|NO-URL\r\n";
							$pong_kad_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No kad alt. caches exist!
						}
						if ($kad_url_caches_read[$j] == null) {
							//$j = $output_kad_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($kad_url_caches_read[$j] != null) {
							$pong_kad_output .= output_url($kad_url_caches_read[$j], $kad_age_caches_diff[$j]);
							$pong_kad_output .= "\r\n";
						}
						$j++;
					}
				}
			}
//##############Outputting Result:
			if ($pong_kad_output != null || $pong_kad_output == true) {
				echo ($pong_kad_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing");
			}
		}
//########################
////////////////////Other Network Requests:
//########################
		elseif ($other_net_known_check == true && $other_nets_callout == "other-nets") {
			$time_rd2 = time();
			$reader5_reader = fopen($which_gnutella."/hosts/store.dat", "r+");
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_oth = file($which_gnutella."/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_oth);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen($which_gnutella."/hosts/store.dat", "r+");
			flock($reader6_reader, LOCK_EX);
			$getting_caches_oth = file($which_gnutella."/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_oth);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_oth);
			$count_offset_host = $gh;
			$gh_gh = count($getting_caches_oth);
			$count_offset_url = $gh_gh;
			if (empty($getting_hosts_oth) == true && empty($getting_caches_oth) == true) {
				$pong_oth_output .= "i|NO-URL-NO-HOSTS\r\n";
				$pong_oth_output .= "h|0.0.0.0:0\r\n";
			}
			else {
				while ($gh >= 0) {
					list($oth_ip_hosts_read[$gh], $oth_age_hosts_read[$gh], $cluster_outputs[$gh], , ) = explode("|", $getting_hosts_oth[$gh]);
					if ($cluster_outputs[$gh] == "none") {
						$cluster_outputs[$gh] = false;
					}
					$oth_age_hosts_diff[$gh] = $time_rd2 - $oth_age_hosts_read[$gh];
					$gh--;
				}
				while ($gh_gh >= 0) {
					list($oth_url_caches_read[$gh_gh], $oth_age_caches_read[$gh_gh], , ) = explode("|", $getting_caches_oth[$gh_gh]);
					$oth_age_caches_diff[$gh_gh] = $time_rd2 - $oth_age_caches_read[$gh_gh];
					$gh_gh--;
				}
				if ($hostfile == true || $urlfile == true) {
					if ($hostfile == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
						if ($count_offset_host > $output_oth_hosts_num) {
							$oth_output_offset_host = $count_offset_host - $output_oth_hosts_num;
							$output_oth_hosts_num2 = $oth_output_offset_host + $output_oth_hosts_num;
						}
						else {
							$oth_output_offset_host = 0;
							$output_oth_hosts_num2 = $output_oth_hosts_num;
						}
						for ($i = $oth_output_offset_host; $i < $output_oth_hosts_num2;) {
							if ($oth_ip_hosts_read[$oth_output_offset_host] == null) {
								$pong_oth_output .= "i|NO-HOSTS\r\n";
								$pong_oth_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No other networks hosts exist!
								$pong_oth_output .= "h|0.0.0.0:0\r\n";
							}
							if ($oth_ip_hosts_read[$i] == null) {
								//$i = $output_oth_hosts_num;	//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($oth_ip_hosts_read[$i] != null) {
								if ($cluster_outputs[$i] == false) {
									$pong_oth_output .= output_host($oth_ip_hosts_read[$i], $oth_age_hosts_diff[$i], false);
								}
								elseif ($cluster_outputs[$i] == true) {
									$pong_oth_output .= output_host($oth_ip_hosts_read[$i], $oth_age_hosts_diff[$i], $cluster_outputs[$i]);
								}
								$pong_oth_output .= "\r\n";
							}
							$i++;
						}
					}
					if ($urlfile == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
						if ($count_offset_url > $output_oth_urls_num) {
							$oth_output_offset_url = $count_offset_url - $output_oth_urls_num;
							$output_oth_urls_num2 = $oth_output_offset_url + $output_oth_urls_num;
						}
						else {
							$oth_output_offset_url = 0;
							$output_oth_urls_num2 = $output_oth_urls_num;
						}
						for ($j = $oth_output_offset_url; $j < $output_oth_urls_num2;) {
							if ($oth_url_caches_read[$oth_output_offset_url] == null) {
								$pong_oth_output .= "i|NO-URL\r\n";
								$pong_oth_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No other networks alt. caches exist!
							}
							if ($oth_url_caches_read[$j] == null) {
								//$j = $output_oth_urls_num;		//To get out of the loop.
								break;						//To get out of the loop.
							}
							if ($oth_url_caches_read[$j] != null) {
								$pong_oth_output .= output_url($oth_url_caches_read[$j], $oth_age_caches_diff[$j]);
								$pong_oth_output .= "\r\n";
							}
							$j++;
						}
					}
				}
				else {
//##############Outputting Hosts And Caches:
					if ($count_offset_host > $output_oth_hosts_num) {
						$oth_output_offset_host = $count_offset_host - $output_oth_hosts_num;
						$output_oth_hosts_num2 = $oth_output_offset_host + $output_oth_hosts_num;
					}
					else {
						$oth_output_offset_host = 0;
						$output_oth_hosts_num2 = $output_oth_hosts_num;
					}
					for ($i = $oth_output_offset_host; $i < $output_oth_hosts_num2;) {
						if ($oth_ip_hosts_read[$oth_output_offset_host] == null) {
							$pong_oth_output .= "i|NO-HOSTS\r\n";
							$pong_oth_output .= "i|No ".$which_gnutella." hosts detected\r\n";	//No other networks hosts exist!
							$pong_oth_output .= "h|0.0.0.0:0\r\n";
						}
						if ($oth_ip_hosts_read[$i] == null) {
							//$i = $output_oth_hosts_num;	//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($oth_ip_hosts_read[$i] != null) {
							if ($cluster_outputs[$i] == false) {
								$pong_oth_output .= output_host($oth_ip_hosts_read[$i], $oth_age_hosts_diff[$i], false);
							}
							elseif ($cluster_outputs[$i] == true) {
								$pong_oth_output .= output_host($oth_ip_hosts_read[$i], $oth_age_hosts_diff[$i], $cluster_outputs[$i]);
							}
							$pong_oth_output .= "\r\n";
						}
						$i++;
					}
					if ($count_offset_url > $output_oth_urls_num) {
						$oth_output_offset_url = $count_offset_url - $output_oth_urls_num;
						$output_oth_urls_num2 = $oth_output_offset_url + $output_oth_urls_num;
					}
					else {
						$oth_output_offset_url = 0;
						$output_oth_urls_num2 = $output_oth_urls_num;
					}
					for ($j = $oth_output_offset_url; $j < $output_oth_urls_num2;) {
						if ($oth_url_caches_read[$oth_output_offset_url] == null) {
							$pong_oth_output .= "i|NO-URL\r\n";
							$pong_oth_output .= "i|No ".$which_gnutella." alt. caches detected\r\n";	//No other networks alt. caches exist!
						}
						if ($oth_url_caches_read[$j] == null) {
							//$j = $output_oth_urls_num;		//To get out of the loop.
							break;						//To get out of the loop.
						}
						if ($oth_url_caches_read[$j] != null) {
							$pong_oth_output .= output_url($oth_url_caches_read[$j], $oth_age_caches_diff[$j]);
							$pong_oth_output .= "\r\n";
						}
						$j++;
					}
				}
			}
//##############Outputting Result:
			if ($pong_oth_output != null || $pong_oth_output == true) {
				echo ($pong_oth_output."i|access|period|3300\r\n");
			}
			else {
				echo ("i|nothing");
			}
		}
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die("ERROR: Network not supported\r\n"."i|net-not-supported\r\n");
		}
//#############################################################################################END Requests
	}
//##############Statfile:
	if ($statfile == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		$rer5statew_rde = fopen("info/statistics/requests_total.dat", "r+");
		flock($rer5statew_rde, LOCK_EX);
		$stats_total = file("info/statistics/requests_total.dat");
		flock($rer5statew_rde, LOCK_UN);
		fclose($rer5statew_rde);
		if ($stats_total[0] == false) {
			$stats_total[0] = "0";
		}
		$stats_hour = stats_hour();
		if ($stats_hour == false) {
			$stats_hour = "0";
		}
		$stats_update = stats_update();
		if ($stats_update == false) {
			$stats_update = "0";
		}
		echo ($stats_total[0]."\r\n".$stats_hour."\r\n".$stats_update."\r\n");	//Outputting Stats
	}
//##############Info Of Cache:
	if ($give_info == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		$info_output_detailing = "i|name|".$this_cache."\r\n";
		$info_output_detailing .= "i|ver|".$just_cache_vs."\r\n";
		$info_output_detailing .= "i|gwc-site|"."http://sourceforge.net/projects/beaconcache/"."\r\n";
		$info_output_detailing .= "i|open-source|"."1"."\r\n";
		if ($personal_active == true) {
			if ($nickname == true) {
				$info_output_detailing .= "i|maintainer|".$nickname."\r\n";
			}
			if ($email == true) {
				$info_output_detailing .= "i|maintainer|email|".$email."\r\n";
			}
			if ($sitenamer == true) {
				$info_output_detailing .= "i|maintainer-site|".$sitenamer."\r\n";
			}
		}
		echo($info_output_detailing);
	}
//##############Support Of Cache:
	if ($add_support == true) {
		stats_write_extended();	//Extended Feature Requests Stats
		if ($g1_callout == true) {
			$supp_output_detailing = "i|support|".$g1_callout."\r\n";
		}
		if ($g2_callout == true) {
			$supp_output_detailing .= "i|support|".$g2_callout."\r\n";
		}
		if ($kad_callout == true) {
			$supp_output_detailing .= "i|support|".$kad_callout."\r\n";
		}
		if ($other_nets_callout == true) {
			$supp_output_detailing .= "i|support|".$other_nets_callout;
			foreach($other_networks as $other_net_known) {
				$supp_output_detailing .= "|".$other_net_known;
			}
			$supp_output_detailing .= "\r\n";
		}
		$supp_output_detailing .= "i|compression|"."none"."\r\n";
		if ($fsockopen_active == true) {
			$supp_output_detailing .= "i|url|"."1"."\r\n";
		}
		elseif ($fsockopen_active == false) {
			$supp_output_detailing .= "i|url|"."0"."\r\n";
		}
		$supp_output_detailing .= "i|uhc|"."0"."\r\n";
		$supp_output_detailing .= "i|ukhl|"."0"."\r\n";
		echo($supp_output_detailing);
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $do_request == false && $statfile == false && $do_ping == false && $give_info == false && $add_support == false && $ping == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "Incomplete Request / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid Format\r\n"."i|warning|Invalid Format\r\n");
	}
//WTF - Incomplete Update... :P
	elseif ($do_ping == true && $ip_inprocessing == false && $cache_url_inprocessing == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "Incomplete Update / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid Format\r\n"."i|warning|Invalid Format\r\n");
	}
}
?>