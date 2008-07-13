<?php
//##################
///GWebCache Spec. 1 Procedure:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($cache_spec == "1") {
	save_client($client, $version);		//Saving Client Name
	if ($g1_callout == "gnutella") {
///Decide Whether To Accept An Update And/Or Serve A Request...
		if ($cache_url_inprocessing == true || $ip_inprocessing == true) {
//#############################################################################################Update:
//########################
////////////////////Gnutella Updates:
//########################
			stats_write_update();	//Update Stats
			$timer_gnutella_host3 = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists("gnutella/hosts/store.dat") == false) {
					$creation1 = fopen("gnutella/hosts/store.dat", "x");
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					$ip_dissasib = explode(":", $ip_inprocessing);
					if ($ip_dissasib[0] != $incoming_ip && $ip_dissasib[0] == true) {
						$o_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, "Poisoning detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(":", $ip_inprocessing);
				if ($ip_check[0] == false) {									//Checking For IP Number
					$o_count++;
				}
				if ($ip_check_port[0] == false || $ip_check_port[0] > 65535) {	//Checking For Port Number
					$o_count++;
				}
				else {
					if(ctype_digit($ip_check_port[0]) == false) {
						$o_count++;
					}
				}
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
						$o_count++;
						$ip_alrd = true;
					}
				}
				if ($o_count == true) {	//Error
					$ip_bad = true;
				}
				if ($o_count == false && $ip_inprocessing == true) {
					host_save("gnutella", $ip_inprocessing, $timer_gnutella_host3, $limit_g1_hosts_num, $limit_g2_hosts_num, $limit_kad_hosts_num, "", $expire_hosts_num, $client_engine, $date_sve_reada, $leaves);
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
				}
				elseif ($ip_alrd == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "ip_already"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP Updated Already / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_ip"));
					save_warning();
					log_minor($log_size_split, $log_minor_active, "IP BAD / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				if ($single_thread == true) {
					flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($altreader111122);
				}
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
							$url_check_stri1 = ctype_digit(stripos($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg));
							$url_check_stri2 = ctype_digit(stripos($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]));
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true) {
							$d_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_url_inprocessing_porcessed_agg == true) {
					if (ctype_digit(stripos($this_cache_detect3, $cache_url_inprocessing_porcessed_agg)) == true || ctype_digit(stripos($cache_url_inprocessing_porcessed_agg, $this_cache_detect3)) == true) {
						$d_count++;
						$already_updated = true;
					}
				}
				if ($d_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (ctype_digit(strpos($cache_url_inprocessing, "nyud.net")) == true) {
					$d_count++;																//nyud.net NOT allowed: Not a direct gwc link!
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (ctype_digit(strpos($cache_url_inprocessing, "http://")) == true) {
					$cache_url_arr = explode("://", $cache_url_inprocessing);
				}
				else {
					$d_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (ctype_digit(strpos($cache_url_arr[1], "/")) == true) {
					$folder_slash_num = strpos($cache_url_arr[1], "/");						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$d_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (ctype_digit(strpos($folder_carry_later, "//")) == true || ctype_digit(strpos($folder_carry_later, "/.")) == true || ctype_digit(strpos($folder_carry_later, "./")) == true) {
					$d_count++;																//Illegal Format
					$existed_alittle = true;
					$no_connecting = true;
				}
				else {
					$last_dot = strrpos($cache_url_arr[1], ".");
					$last_slash = strrpos($cache_url_arr[1], "/");
					$last_questionmark = strrpos($cache_url_arr[1], "?");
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
				if (ctype_digit(strpos($url_final, ":")) == true) {										//Splitting Port Number & Base Address (without folder)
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
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port For HTTP)
					$cache_url_inprocessing = str_replace(":80", "", $cache_url_inprocessing);
				}
				$bad_check = bad_gwc_check($delete_gwc_time, "gnutella", $cache_url_inprocessing);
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
					$folder_carry_later = $folder_carry_later."?ping=1&client=TEST&version=".$very_short_name."%20".$just_cache_vs."&net=gnutella";	//Adding The Ping Command
					$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= "Host: ".$url_final."\r\n";
					$cacheping .= "User-Agent: ".$cache_ver."\r\n";
					$cacheping .= "Connection: Close"."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (ctype_digit(strpos($parse_median, "PONG ")) == true || ctype_digit(stripos($parse_median, "i|pong")) == true) {
							if (ctype_digit(strpos($parse_median, "PONG ")) == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (ctype_digit(stripos($parse_median, "i|pong|")) == true) {
								$pong_found = str_ireplace("I|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = ctype_digit(strpos($conngets, "PONG"));
					$success_q2 = ctype_digit(stripos($conngets, "I|pong"));
					//$success_q3 = ctype_digit(stripos($conngets, "|gnutella2"));
					$success_q4 = ctype_digit(stripos($conngets, "I|pong|Bazooka"));
					$success_kill = ctype_digit(stripos($conngets, "I|net-not-supported"));
					$success_kill2 = ctype_digit(stripos($conngets, "ERROR: Network not supported"));
					$success_mute = ctype_digit(stripos($conngets, "MWebCache"));
					$bad_html1 = ctype_digit(stripos($conngets, "<html"));
					$bad_html2 = ctype_digit(stripos($conngets, "<head"));
					$bad_html3 = ctype_digit(stripos($conngets, "<font"));
					$bad_html4 = ctype_digit(stripos($conngets, "<script"));
					$bad_html5 = ctype_digit(stripos($conngets, "<body"));
					$blowup1 = ctype_digit(stripos($conngets, "warning"));
					$blowup2 = ctype_digit(stripos($conngets, "error"));
					if ($success_q == false && $success_q2 == false) {
						$d_count++;
						$existed_alittle = true;
					}
					elseif ($success_q4 == true || $success_kill == true || $success_kill2 == true || $success_mute == true) {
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
								$folder_carry_later = $folder_carry_later2."?hostfile=1&get=1&client=TEST&version=".$very_short_name."%20".$just_cache_vs."&net=gnutella";	//Adding The Get / Hostfile Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (ctype_digit(stripos($parse_median, "ERROR")) == true || ctype_digit(stripos($parse_median, "not")) == true) {
										$d_count++;
										$existed_alittle = true;
									}
								}
								fclose($connecting);
								if ($d_count == 0 && $existed_alittle == false) {
									$bad_html1 = ctype_digit(stripos($conngets, "<html"));
									$bad_html2 = ctype_digit(stripos($conngets, "<head"));
									$bad_html3 = ctype_digit(stripos($conngets, "<font"));
									$bad_html4 = ctype_digit(stripos($conngets, "<script"));
									$bad_html5 = ctype_digit(stripos($conngets, "<body"));
									$spec2_only_grab1 = ctype_digit(stripos($conngets, "i|"));
									$spec2_only_grab2 = ctype_digit(stripos($conngets, "u|"));
									$spec2_only_grab3 = ctype_digit(stripos($conngets, "h|"));
									$blowup1 = ctype_digit(stripos($conngets, "warning"));
									$blowup2 = ctype_digit(stripos($conngets, "error"));
									if (strpos($conngets, ":") == true && strpos($conngets, ".")) == true && strpos($conngets, "\n") == true) {
										$spec1_test_ip = explode("\n", $conngets);
										foreach ($spec1_test_ip as $spec1_test_ip2) {
											$spec1_test_ip2 = trim($spec1_test_ip2);
											if (strpos($spec1_test_ip2, ":") == true && substr_count($spec1_test_ip2, ".") == 3) {
												$ip_spec1like_track = strrpos($spec1_test_ip2, ":");
												if ($ip_spec1like_track > 6) {
													$ip_spec1like = substr($spec1_test_ip2, 0, $ip_spec1like_track);
													if (empty($ip_spec1like) == false) {
														$ipspectestdd = ip2long($ip_spec1like);
														if ($ipspectestdd != $ip_spec1like && $ipspectestdd != false) {
															$ip_spec1_final_ans = true;
														}
														else {
															$ip_spec1_final_ans = false;
														}
													}
													else {
														$ip_spec1_final_ans = false;
													}
												}
												else {
													$ip_spec1_final_ans = false;
												}
											}
											else {
												$ip_spec1_final_ans = false;
											}
										}
									}
									else {
										$ip_spec1_final_ans = false;
									}
									if ($bad_html1 == true || $bad_html2 == true || $bad_html3 == true || $bad_html4 == true || $bad_html5 == true || $blowup1 == true || $blowup2 == true) {
										$d_count++;
										$existed_alittle = true;
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										if ($ip_spec1_final_ans == false) {
											$d_count++;
											$existed_alittle = true;
										}
									}
									if ($d_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if ($cacheaddress != false) {
											$cache_me2 = explode("://", $cacheaddress);
											if ($this_cache_detect == $cache_me2[1]) {
												$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
												$folder_carry_later = $folder_carry_later2."?client=TEST&version=".$very_short_name."%20".$just_cache_vs."&net=gnutella&update=1&url=".$cacheaddress;	//Adding The URL Update Command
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
								$url_check_stri3 = ctype_digit(stripos($double_chek_ipper[$double_check22], $cache_url_inprocessing_porcessed_agg));
								$url_check_stri4 = ctype_digit(stripos($cache_url_inprocessing_porcessed_agg, $double_chek_ipper[$double_check22]));
							}
							if ($url_check_stri3 == true || $url_check_stri4 == true) {
								$skipado = true;
							}
							else {
								$skipado = false;
							}
						}
					}
					if ($skipado == false) {
						good_url_save("gnutella", $cache_url_inprocessing, $timer_gnutella_host3, $limit_g1_urls_num, $limit_g2_urls_num, $limit_kad_urls_num, $expire_urls_num, $client_engine, $date_sve_reada, $pong_found);
					}
					if ($single_thread == true) {
						flock($altreader111122, LOCK_UN);	//Allowing The Next Thread To Continue...
						fclose($altreader111122);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
				}
				elseif ($already_updated == true) {
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));	
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "already"));	Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add("gnutella", $cache_url_inprocessing);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_url"));		Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add("gnutella", $cache_url_inprocessing);
					}
					echo (output_info_old($g1_callout, $g2_callout, "", "update", "ok", ""));
					//echo (output_info_old($g1_callout, $g2_callout, "", "update", "warning", "rejected_url"));		Disabled for retarded clients that don't connect ever again after failure :P
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: gnutella / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
//#############################################################################################END Updates
/////////////////////////////////////////////////
		if ($hostfile == true || $urlfile == true || $bffile == true || $statfile == true) {
//#############################################################################################Requests:
//########################
////////////////////Gnutella Requests:
//########################
			$time_rd1 = time();
			$reader1_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader1_reader, LOCK_EX);
			$getting_hosts_g1 = file("gnutella/hosts/store.dat");
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_g1);
			}
			flock($reader1_reader, LOCK_UN);
			fclose($reader1_reader);
			$reader2_reader = fopen("gnutella/hosts/store.dat", "r+");
			flock($reader2_reader, LOCK_EX);
			$getting_caches_g1 = file("gnutella/caches/good/store.dat");
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_g1);
			}
			flock($reader2_reader, LOCK_UN);
			fclose($reader2_reader);
			$k = count($getting_hosts_g1);
			if (count($getting_hosts_g1) > 1) {
				$getting_hosts_g1 = array_reverse($getting_hosts_g1, false);
			}
			$k_k = count($getting_caches_g1);
			if (count($getting_caches_g1) > 1) {
				$getting_caches_g1 = array_reverse($getting_caches_g1, false);
			}
			while ($k >= 0) {
				list($g1_ip_hosts_read[$k], $g1_age_hosts_read[$k], , , ) = explode("|", $getting_hosts_g1[$k]);
				$g1_age_hosts_diff[$k] = $time_rd1 - $g1_age_hosts_read[$k];
				$k--;
			}
			while ($k_k >= 0) {
				list($g1_url_caches_read[$k_k], $g1_age_caches_read[$k_k], , ) = explode("|", $getting_caches_g1[$k_k]);
				$g1_age_caches_diff[$k_k] = $time_rd1 - $g1_age_caches_read[$k_k];
				$k_k--;
			}
//##############Outputting Hosts:
			if ($hostfile == true) {	//Seeing if the hostfile request was given
				stats_write_request();	//Requests Stats
				for ($g = 0; $g < $output_g1_hosts_num;) {
					if ($g1_ip_hosts_read[0] == null) {
						$pong_g1_output .= "0.0.0.0:0\r\n";		//If no hosts exist!
					}
					if ($g1_ip_hosts_read[$g] == null) {
						//$g = $output_g1_hosts_num;	//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g1_ip_hosts_read[$g] != null) {
						$pong_g1_output .= output_host_old($g1_ip_hosts_read[$g]);	//No Age Added In Spec. 1
						$pong_g1_output .= "\r\n";
					}
					$g++;
				}
			}
//##############Outputting Caches:
			if ($urlfile == true) {	//Seeing if the urlfile request was given
				if ($hostfile == false) {
					stats_write_request();	//Requests Stats
				}
				for ($w = 0; $w < $output_g1_urls_num;) {
					if ($g1_url_caches_read[$w] == null) {
						//$w = $output_g1_urls_num;		//To get out of the loop.
						break;						//To get out of the loop.
					}
					if ($g1_url_caches_read[$w] != null) {
						$pong_g1_output .= output_url_old($g1_url_caches_read[$w]);	//No Age Added In Spec. 1
						$pong_g1_output .= "\r\n";
					}
					$w++;
				}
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
				$pong_g1_output .= $stats_total[0]."\r\n".$stats_hour."\r\n".$stats_update."\r\n";	//Outputting Stats
			}
//##############Outputting Result:
			if ($pong_g1_output == true && $pong_g1_output != null) {
				echo ($pong_g1_output);
			}
			else {
				//echo ("ERROR: nothing");
			}
//#############################################################################################END Requests
		}
	}
//Gnutella Disabled...
	else {
		save_warning();
		log_minor($log_size_split, $log_minor_active, "NET Disabled / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die(output_info_old($g1_callout, $g2_callout, "", "bad", "error", "network"));
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $bffile == false && $statfile == false && $ping == false) {
		if ($cache_url_inprocessing == false && $ip_inprocessing == false) {
			save_warning();
			log_minor($log_size_split, $log_minor_active, "Incomplete Request / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old($g1_callout, $g2_callout, "", "bad", "warning", "format"));
		}
	}
}
?>