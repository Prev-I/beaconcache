<?php
//#################
//##Updating BAD URL Listings:
//Used to track bad URLs.
//And to limit bad URL reconnects.
//#################
function bad_gwc_add($network, $cache_url_submit) {
	$existed_net = false;
	$go_return = false;
	//Checking For The Listing Files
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
function bad_gwc_check($delete_time, $network, $cache_url_submit) {
	$existed_net = false;
	$go_return = false;
	//Checking For The Listing Files
	if (file_exists($network."/caches/bad/store.dat") == false) {
		$creation5 = fopen($network."/caches/bad/store.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_net = true;
	}
	//Scanning Given Network File:
	if ($existed_net == false) {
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
function good_gwc_check($network) {
	global $log_size_split, $log_minor_active, $user_agent_super_glob, $fsockopen_active, $single_thread, $delete_gwc_time, $limit_g1_urls_num , $limit_g2_urls_num, $limit_kad_urls_num, $limit_other_urls_num, $expire_urls_num, $very_short_name, $very_short_name2, $port_nonstandard, $this_cache_detect, $other_net_known_check, $other_nets_callout, $g1_callout, $g2_callout, $kad_callout, $timeout_time, $just_cache_vs;
	//Saving global variables state
	$globed1 = $log_size_split;
	$globed2 = $log_minor_active;
	$globed3 = $user_agent_super_glob;
	$globed4 = $fsockopen_active;
	$globed5 = $single_thread;
	$globed6 = $delete_gwc_time;
	$globed7 = $limit_g1_urls_num;
	$globed8 = $limit_g2_urls_num;
	$globed9 = $limit_kad_urls_num;
	$globed10 = $limit_other_urls_num;
	$globed11 = $expire_urls_num;
	$globed12 = $very_short_name;
	$globed13 = $very_short_name2;
	$globed14 = $port_nonstandard;
	$globed15 = $this_cache_detect;
	$globed16 = $other_net_known_check;
	$globed17 = $other_nets_callout;
	$globed18 = $g1_callout;
	$globed19 = $g2_callout;
	$globed20 = $kad_callout;
	$globed21 = $timeout_time;
	$globed22 = $just_cache_vs;
	//Initializing some variables
	$existed_net = false;
	$for_realz = false;
	$which_gnutella = $network;
	$cache_spec = "2";
	$incoming_ip = "self";
	$date_sve_reada = gmdate("m/d/Y g:i:s A");
	$client_engine = "TEST ".$very_short_name2." ".$just_cache_vs." / Self";
	$which_client_ban = $client_engine;
	//Checking For The Listing Files
	if (file_exists($network."/caches/good/retry.dat") == false) {
		$creation5 = fopen($network."/caches/good/retry.dat", "x");
		flock($creation5, LOCK_EX);
		flock($creation5, LOCK_UN);
		fclose($creation5);
		$existed_net = true;
	}
	if (file_exists($network."/caches/good/store.dat") == false) {
		$creation6 = fopen($network."/caches/good/store.dat", "x");
		flock($creation6, LOCK_EX);
		flock($creation6, LOCK_UN);
		fclose($creation6);
	}
	//Checking Expired URL:
	if ($existed_net == false) {
		$control_reader88 = fopen($which_gnutella."/caches/good/retry.dat", "r+");
		flock($control_reader88, LOCK_EX);
		$cache_url_inprocessing_to_be1 = file($which_gnutella."/caches/good/retry.dat");
		flock($control_reader88, LOCK_UN);
		fclose($control_reader88);
		if ($other_net_known_check == true && $other_nets_callout == "other-nets") {
			///Already set...
		}
		elseif ($which_gnutella == "gnutella" && $g1_callout == "gnutella") {
			$limit_other_urls_num = $limit_g1_urls_num;
		}
		elseif ($which_gnutella == "gnutella2" && $g2_callout == "gnutella2") {
			$limit_other_urls_num = $limit_g2_urls_num;
		}
		elseif ($which_gnutella == "kad" && $kad_callout == "kad") {
			$limit_other_urls_num = $limit_kad_urls_num;
		}
		if (empty($cache_url_inprocessing_to_be1) == false) {
			$add_cachessda = null;
			$counter_for_rebuildss = 0;
			foreach ($cache_url_inprocessing_to_be1 as $rebuilding_retries) {
				if ($counter_for_rebuildss > 0) {
					$add_cachessda .= $rebuilding_retries;
				}
				$counter_for_rebuildss++;
			}
			$control_reader8877 = fopen($which_gnutella."/caches/good/retry.dat", "w+");
			flock($control_reader8877, LOCK_EX);
			fwrite($control_reader8877, $add_cachessda);
			flock($control_reader8877, LOCK_UN);
			fclose($control_reader8877);
			$cache_url_inprocessing = trim($cache_url_inprocessing_to_be1[0]);
			if (empty($cache_url_inprocessing) == false) {
				$timer_oth_host = time();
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
					$last_dot = strrpos($cache_url_arr[1], ".");
					$last_slash = strrpos($cache_url_arr[1], "/");
					$last_questionmark = strrpos($cache_url_arr[1], "?");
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
				if ($url_final_check[1] == 80) {											//Removing Port 80 If It Exists In The Given URL. (Default Port For HTTP)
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
						if (strstr($parse_median, "PONG ") == true || stristr($parse_median, "I|pong") == true) {
							if (strstr($parse_median, "PONG ") == true) {
								$pong_found = str_replace("PONG ", "", $parse_median);
							}
							elseif (stristr($parse_median, "I|pong|") == true) {
								$pong_found = str_ireplace("I|pong|", "", $parse_median);
								$breakpoint_pong = strpos($pong_found, "|");
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, "PONG");
					$success_q2 = stristr($conngets, "I|pong");
					//$success_q3 = stristr($conngets, $which_gnutella);								//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
					$success_kill = stristr($conngets, "I|net-not-supported");
					$success_kill2 = stristr($conngets, "ERROR: Network not supported");
					$success_mute = stristr($conngets, "MWebCache");
					$bad_html1 = stristr($conngets, "<html");
					$bad_html2 = stristr($conngets, "<head");
					$bad_html3 = stristr($conngets, "<font");
					$bad_html4 = stristr($conngets, "<script");
					$bad_html5 = stristr($conngets, "<body");
					$blowup1 = stristr($conngets, "warning");
					$blowup2 = stristr($conngets, "error");
					if ($success_q == true || $success_q2 == true) {				//"PONG" and "I|pong" detect...
						/*if ($success_q3 == false) {											//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
							$c_count++;
							$existed_alittle = true;
						}*/
						if ($success_mute == true) {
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
								$folder_carry_later = $folder_carry_later2."?get=1&hostfile=1&client=TEST&version=".$very_short_name."&net=".$which_gnutella;	//Adding The Get Command
								$cacheping = "GET ".$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= "Host: ".$url_final."\r\n";
								$cacheping .= "User-Agent: ".$cache_ver."\r\n";
								$cacheping .= "Connection: Close"."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								$spec1_triggert_check = true;
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, "ERROR") == true || stristr($parse_median, "I|net-not-supported") == true) {
										$c_count++;
										$existed_alittle = true;
									}
									elseif (substr_count($parse_median, ":") == 1 && substr_count($parse_median, ".") == 3) {
										$spec1_ip_check2_colon = strpos($parse_median, ":");
										$spec1_ip_check2_dot = strrpos($parse_median, ".");
										if ($spec1_ip_check2_colon > $spec1_ip_check2_dot) {
											if ($spec1_ip_check2_colon > 7) {
												$spec1_triggert_check = false;
											}
										}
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
										if ($which_gnutella != "gnutella") {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($spec1_triggert_check == true) {
											$c_count++;
											$existed_alittle = true;
										}
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if ($cacheaddress != false) {
											$cache_me2 = explode("://", $cacheaddress);
											if ($this_cache_detect == $cache_me2[1]) {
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
						if(file_exists("tracking/thread_track_".$which_gnutella."_url.dat") == false) {
							$achgssa = fopen("tracking/thread_track_".$which_gnutella."_url.dat", "x");
							flock($achgssa, LOCK_EX);
							flock($achgssa, LOCK_UN);
							fclose($achgssa);
						}
						$altreader111122 = fopen("tracking/thread_track_".$which_gnutella."_url.dat", "r+");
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
				}
				elseif ($already_updated == true) {
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL Updated Already / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
				else {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					save_warning();
					log_minor($log_size_split, $log_minor_active, "URL BAD / NET: ".$which_gnutella." / Specification ".$cache_spec." / Given URL: ".$cache_url_inprocessing." / IP detected: ".$incoming_ip." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				}
			}
		}
	}
	//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
	//Mapping back global variables state:
	$log_size_split = $globed1;
	$log_minor_active = $globed2;
	$user_agent_super_glob = $globed3;
	$fsockopen_active = $globed4;
	$single_thread = $globed5;
	$delete_gwc_time = $globed6;
	$limit_g1_urls_num = $globed7;
	$limit_g2_urls_num = $globed8;
	$limit_kad_urls_num = $globed9;
	$limit_other_urls_num = $globed10;
	$expire_urls_num = $globed11;
	$very_short_name = $globed12;
	$very_short_name2 = $globed13;
	$port_nonstandard = $globed14;
	$this_cache_detect = $globed15;
	$other_net_known_check = $globed16;
	$other_nets_callout = $globed17;
	$g1_callout = $globed18;
	$g2_callout = $globed19;
	$kad_callout = $globed20;
	$timeout_time = $globed21;
	$just_cache_vs = $globed22;
}
?>