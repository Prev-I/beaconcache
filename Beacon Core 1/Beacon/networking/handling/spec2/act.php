<?php
//##################
///GWebCache Spec. 2 Procedure:
//##################
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
if ($cache_spec == '2') {
	save_client($client, $version);		//Saving Client Name
///Decide Whether To Accept An Update And/Or Serve A Request...
	if ($do_ping == true) {
		stats_write_update();	//Update Stats
//########################
//#############################################################################################Update:
//########################
		if (($other_net_known_check == true && $other_nets_callout == 'other-nets') or ($which_gnutella == 'gnutella' && $g1_callout == 'gnutella') or ($which_gnutella == 'gnutella2' && $g2_callout == 'gnutella2') or ($which_gnutella == 'kad' && $kad_callout == 'kad')) {
			if ($other_net_known_check == true && $other_nets_callout == 'other-nets') {
				///Already set...
			}
			elseif ($which_gnutella == 'gnutella' && $g1_callout == 'gnutella') {
				$limit_other_hosts_num = $limit_g1_hosts_num;
				$limit_other_urls_num = $limit_g1_urls_num;
			}
			elseif ($which_gnutella == 'gnutella2' && $g2_callout == 'gnutella2') {
				$limit_other_hosts_num = $limit_g2_hosts_num;
				$limit_other_urls_num = $limit_g2_urls_num;
			}
			elseif ($which_gnutella == 'kad' && $kad_callout == 'kad') {
				$limit_other_hosts_num = $limit_kad_hosts_num;
				$limit_other_urls_num = $limit_kad_urls_num;
			}
			save_net_hits($which_gnutella);
			$timer_oth_host = time();
//##############IP Check:
			if ($ip_inprocessing == true) {
/////IP File Check:
				if (file_exists($which_gnutella.'/hosts/store.dat') == false) {
					$creation1 = fopen($which_gnutella.'/hosts/store.dat', 'w');
					flock($creation1, LOCK_EX);
					flock($creation1, LOCK_UN);
					fclose($creation1);
				}
////////IP Variable Poisoning Protection:
				if ($poisoning_active == true) {
					list($ip_dissasib) = explode(':', $ip_inprocessing);
					if ($ip_dissasib != $incoming_ip) {
						$q_count++;
						write_poison();
						log_major($log_size_split, $log_major_active, 'Poisoning detected / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
					}
				}
/////IP Variable Check:
				list($ip_check, $ip_check_port) = explode(':', $ip_inprocessing);
				if ($ip_check == false) {									//Checking For IP Number
					$q_count++;
				}
				if ($ip_check_port == false || $ip_check_port > 65535) {	//Checking For Port Number
					$q_count++;
				}
				else {
					if(ctype_digit($ip_check_port) == false) {
						$q_count++;
					}
				}
//Checking For Duplicates
				if(file_exists('tracking/thread_track_'.$which_gnutella.'_ip.dat') == false) {
					$thread_lockcreate = fopen('tracking/thread_track_'.$which_gnutella.'_ip.dat', 'w');
					flock($thread_lockcreate, LOCK_EX);
					flock($thread_lockcreate, LOCK_UN);
					fclose($thread_lockcreate);
				}
				$thread_lockdown = fopen('tracking/thread_track_'.$which_gnutella.'_ip.dat', 'r');
				flock($thread_lockdown, LOCK_EX);
				$control_reader = fopen($which_gnutella.'/hosts/store.dat', 'r');
				flock($control_reader, LOCK_EX);
				$ip_scanning_loop = file($which_gnutella.'/hosts/store.dat');
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				list($ip_scanning_no_port) = explode(':', $ip_inprocessing);
				foreach ($ip_scanning_loop as $ip_scanning_each) {
					list($ip_scanning_each) = explode('|', $ip_scanning_each);
					list($ip_scanning_each) = explode(':', $ip_scanning_each);
					if ($ip_scanning_each == $ip_scanning_no_port) {
						$q_count++;
						$ip_alrd = true;
					}
				}
//Wrap-Up
				if ($q_count == true) {		//Error
					$ip_bad == true;
				}
				if ($q_count == false && $ip_inprocessing == true) {
					host_save($which_gnutella, $ip_inprocessing, $timer_oth_host, $cluster_out, $client_engine, $date_sve_reada, $leaves);
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'update', 'ok', 'ip_ok', '', ''));
				}
				flock($thread_lockdown, LOCK_UN);	//Allowing The Next Thread To Continue...
				fclose($thread_lockdown);
				if ($ip_alrd == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'update', 'ok', 'ip_already', '', ''));
					save_warning();
					log_minor($log_size_split, $log_minor_active, 'IP Updated Already / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
				}
				elseif ($ip_bad == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'update', 'warning', 'rejected_ip', '', ''));
					save_warning();
					log_minor($log_size_split, $log_minor_active, 'IP BAD / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
				}
				echo ('I|update|period|'.$expire_hosts_num."\r\n");
			}
			if ($cache_url_inprocessing == true) {
//##############URL Check:
//URL File Check:
				if (file_exists($which_gnutella.'/caches/good/store.dat') == false) {
					$creation6 = fopen($which_gnutella.'/caches/good/store.dat', 'w');
					flock($creation6, LOCK_EX);
					flock($creation6, LOCK_UN);
					fclose($creation6);
				}
//Checking For Duplicates:
				$control_reader = fopen($which_gnutella.'/caches/good/store.dat', 'r');
				flock($control_reader, LOCK_EX);
				$url_scan_stored = file($which_gnutella.'/caches/good/store.dat');
				flock($control_reader, LOCK_UN);
				fclose($control_reader);
				$this_cache_detect3 = $this_cache_detect;
				list($this_cache_detect3) = explode(':', $this_cache_detect3);
				list( , $cache_submitted_clean) = explode('://', $cache_url_inprocessing);
				list($cache_submitted_clean) = explode(':', $cache_submitted_clean);
				if (empty($url_scan_stored) == false) {
					foreach ($url_scan_stored as $url_scan_stored2) {
						list($url_scan_stored3) = explode('|', $url_scan_stored2);
						list( , $url_scan_stored3) = explode('://', $url_scan_stored3);
						list($url_scan_stored3) = explode(':', $url_scan_stored3);
						if ($cache_submitted_clean == true && $url_scan_stored3 == true) {
							$url_check_stri1 = stripos($url_scan_stored3, $cache_submitted_clean);
							$url_check_stri2 = stripos($cache_submitted_clean, $url_scan_stored3);
						}
						if ($url_check_stri1 == true || $url_check_stri2 == true || $url_check_stri1 !== false || $url_check_stri2 !== false) {
							$c_count++;
							$already_updated = true;
						}
					}
				}
				if ($cache_submitted_clean == true) {
					if (stristr($this_cache_detect3, $cache_submitted_clean) == true || stristr($cache_submitted_clean, $this_cache_detect3) == true) {
						$c_count++;
						$already_updated = true;
					}
				}
				if ($c_count == true) {
					$no_connecting = true;
					$for_realz = true;
				}
//URL Connection Test:
				if (stripos($cache_url_inprocessing, 'http://') === 0) {
					$cache_url_arr = explode('://', $cache_url_inprocessing);
				}
				else {
					$c_count++;																//No HTTP Protocol Identifier NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($cache_url_arr[1], '/') == true) {
					$folder_slash_num = strpos($cache_url_arr[1], '/');						//Where The Folder Begins...
					$url_final = substr($cache_url_arr[1], 0, $folder_slash_num);			//Getting The Main Site Address
					$folder_carry_later = substr($cache_url_arr[1], $folder_slash_num);		//Getting The Main Site Folder Address
				}
				else {
					$c_count++;																//No folder Slash NOT Allowed
					$existed_alittle = true;
					$no_connecting = true;
				}
				if (strstr($folder_carry_later, '//') == true || strstr($folder_carry_later, '/.') == true || strstr($folder_carry_later, './') == true) {
					$c_count++;																//Illegal Format
					$existed_alittle = true;
					$no_connecting = true;
				}
				else {
					$last_dot = strrpos($cache_url_arr[1], '.');
					$last_slash = strrpos($cache_url_arr[1], '/');
					$last_questionmark = strrpos($cache_url_arr[1], '?');
					if ($last_dot == true && $last_slash == true && $last_questionmark == true) {
						if ($last_questionmark > $last_slash) {
							$c_count++;														//Illegal Format
							$existed_alittle = true;
							$no_connecting = true;
						}
					}
				}
				if (strpos($url_final, ':') == true) {										//Splitting Port Number & Base Address (without folder)
					$url_final_check = explode(':', $url_final);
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
					$cache_url_inprocessing = str_replace(':80', '', $cache_url_inprocessing);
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
					$folder_carry_later = $folder_carry_later.'?ping=1&client=TEST&version='.$very_short_name.'&net='.$which_gnutella;	//Adding The Ping Command
					$cacheping = 'GET '.$folder_carry_later." HTTP/1.1\r\n";
					$cacheping .= 'Host: '.$url_final."\r\n";
					$cacheping .= 'User-Agent: '.$cache_ver."\r\n";
					$cacheping .= 'Connection: Close'."\r\n\r\n";
					fwrite($connecting, $cacheping);		//Sending The Data
					while(!feof($connecting)) {
						$parse_median = fgets($connecting);	//Getting The Data
						$conngets .= $parse_median;
						if (strstr($parse_median, 'PONG ') == true || stristr($parse_median, 'I|pong') == true) {
							if (strstr($parse_median, 'PONG ') == true) {
								$pong_found = str_replace('PONG ', '', $parse_median);
							}
							elseif (stristr($parse_median, 'I|pong|') == true) {
								$pong_found = str_ireplace('I|pong|', '', $parse_median);
								$breakpoint_pong = strpos($pong_found, '|');
								if ($breakpoint_pong != false && $breakpoint_pong > 0) {
									$pong_found = substr($pong_found, 0, $breakpoint_pong);
								}
							}
						}
					}
					fclose($connecting);
					$success_q = strstr($conngets, 'PONG');
					$success_q2 = stristr($conngets, 'I|pong');
					//$success_q3 = stristr($conngets, $which_gnutella);								//Secondary Parameter requirement was too strict (Skulls / Bazooka Style)
					$success_kill = stristr($conngets, 'I|net-not-supported');
					$success_kill2 = stristr($conngets, 'ERROR: Network not supported');
					$success_mute = stristr($conngets, 'MWebCache');
					$bad_html1 = strstr($conngets, '<');
					$blowup1 = stristr($conngets, 'warning');
					$blowup2 = stristr($conngets, 'error');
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
						if ($bad_html1 == true || $blowup1 == true || $blowup2 == true) {
							$c_count++;
							$existed_alittle = true;
						}
						if ($c_count == 0 && $existed_alittle == false) {
							$conngets = '';
							$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
							if ($connecting == true) {
								$folder_carry_later = $folder_carry_later2.'?get=1&hostfile=1&client=TEST&version='.$very_short_name.'&net='.$which_gnutella;	//Adding The Get Command
								$cacheping = 'GET '.$folder_carry_later." HTTP/1.1\r\n";
								$cacheping .= 'Host: '.$url_final."\r\n";
								$cacheping .= 'User-Agent: '.$cache_ver."\r\n";
								$cacheping .= 'Connection: Close'."\r\n\r\n";
								fwrite($connecting, $cacheping);		//Sending The Data
								$spec1_triggert_check = true;
								while(!feof($connecting)) {
									$parse_median = fgets($connecting);	//Getting The Data
									$conngets .= $parse_median;
									if (stristr($parse_median, 'ERROR') == true || stristr($parse_median, 'I|net-not-supported') == true) {
										$c_count++;
										$existed_alittle = true;
									}
									elseif (substr_count($parse_median, ':') == 1 && substr_count($parse_median, '.') == 3) {
										$spec1_ip_check2_colon = strpos($parse_median, ':');
										$spec1_ip_check2_dot = strrpos($parse_median, '.');
										if ($spec1_ip_check2_colon > $spec1_ip_check2_dot) {
											if ($spec1_ip_check2_colon > 7) {
												$spec1_triggert_check = false;
											}
										}
									}
								}
								fclose($connecting);
								if ($c_count == 0 && $existed_alittle == false) {
									$bad_html1 = strpos($conngets, '<');
									$blowup1 = stripos($conngets, 'warning');
									$blowup2 = stripos($conngets, 'error');
									$success_qee = stripos($conngets, 'pong');
									$http_pos = stripos($conngets, 'http://');
									$spec2_only_grab1 = stristr($conngets, 'i|');
									$spec2_only_grab2 = stristr($conngets, 'u|');
									$spec2_only_grab2_bad = stristr($conngets, 'u||');
									$spec2_only_grab3 = stristr($conngets, 'h|');
									$spec2_only_grab3_bad = stristr($conngets, 'h||');
									if ($http_pos === false) {
										if ($bad_html1 !== false) {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($blowup1 !== false) {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($blowup2 !== false) {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($success_qee !== false) {
											$c_count++;
											$existed_alittle = true;
										}
									}
									else {
										if ($bad_html1 !== false) {
											if ($bad_html1 < $http_pos) {
												$c_count++;
												$existed_alittle = true;
											}
										}
										if ($blowup1 !== false) {
											if ($blowup1 < $http_pos) {
												$c_count++;
												$existed_alittle = true;
											}
										}
										if ($blowup2 !== false) {
											if ($blowup2 < $http_pos) {
												$c_count++;
												$existed_alittle = true;
											}
										}
										if ($success_qee !== false) {
											if ($success_qee < $http_pos) {
												$c_count++;
												$existed_alittle = true;
											}
										}
									}
									if ($spec2_only_grab1 == false && $spec2_only_grab2 == false && $spec2_only_grab3 == false) {
										if ($which_gnutella != 'gnutella') {
											$c_count++;
											$existed_alittle = true;
										}
										elseif ($spec1_triggert_check == true) {
											$c_count++;
											$existed_alittle = true;
										}
									}
									elseif ($spec2_only_grab2_bad == true || $spec2_only_grab3_bad == true) {
										$c_count++;
										$existed_alittle = true;
									}
									if ($c_count == 0 && $existed_alittle == false && $remote_update_active == true) {
										if ($cacheaddress != false) {
											$cache_me2 = explode('://', $cacheaddress);
											if ($this_cache_detect == $cache_me2[1]) {
												$connecting = @fsockopen($url_final, $cache_check_port, $errno, $errstr, $timeout_time);	//CONNECTING OUT...
												$folder_carry_later = $folder_carry_later2.'?client=TEST&version='.$very_short_name.'&net='.$which_gnutella.'&update=1&url='.$cacheaddress;	//Adding The URL Update Command
												$cacheping = 'GET '.$folder_carry_later." HTTP/1.1\r\n";
												$cacheping .= 'Host: '.$url_final."\r\n";
												$cacheping .= 'User-Agent: '.$cache_ver."\r\n";
												$cacheping .= 'Connection: Close'."\r\n\r\n";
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
					if(file_exists('tracking/thread_track_'.$which_gnutella.'_url.dat') == false) {
						$thread_lockcreate = fopen('tracking/thread_track_'.$which_gnutella.'_url.dat', 'w');			//Creating file locking file
						flock($thread_lockcreate, LOCK_EX);
						flock($thread_lockcreate, LOCK_UN);
						fclose($thread_lockcreate);
					}
					$reading_cachefile = fopen($which_gnutella.'/caches/good/store.dat', 'r');				//Opening cache file
					flock($reading_cachefile, LOCK_EX);														//Locking cache file from being edited by other processes
					$url_scanning = file($which_gnutella.'/caches/good/store.dat');							//Grabbing data from cache file
					flock($reading_cachefile, LOCK_UN);														//Unlocking cache file
					fclose($reading_cachefile);																//Closing cache file
					$thread_lockdown = fopen('tracking/thread_track_'.$which_gnutella.'_url.dat', 'r');		//Opening file to be used for locking the thread
					flock($thread_lockdown, LOCK_EX);														//Locking thread
					$url_check_save = true;
					if (empty($url_scanning) == false) {
						foreach ($url_scanning as $url_scanning2) {
							list($url_scan_check1) = explode('|', $url_scanning2);
							list( , $url_scan_check1) = explode('://', $url_scan_check1);
							list($url_scan_check1) = explode(':', $url_scan_check1);
							if ($cache_submitted_clean == true && $url_scan_check1 == true) {
								$url_check_against1 = stripos($url_scan_check1, $cache_submitted_clean);
								$url_check_against2 = stripos($cache_submitted_clean, $url_scan_check1);
							}
							if ($url_check_against1 == true || $url_check_against2 == true || $url_check_against1 === 0 || $url_check_against2 === 0) {
								$url_check_save = false;
							}
						}
					}
					if ($url_check_save == true) {
						good_url_save($which_gnutella, $cache_url_inprocessing, $timer_oth_host, $client_engine, $date_sve_reada, $pong_found);
						echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'update', 'ok', 'url_ok', '', ''));
					}
					flock($thread_lockdown, LOCK_UN);	//Allowing The Next Thread To Continue...
					fclose($thread_lockdown);
				}
				if ($already_updated == true) {
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'update', 'ok', 'already', '', ''));
					save_warning();
					log_minor($log_size_split, $log_minor_active, 'URL Updated Already / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / Given URL: '.$cache_url_inprocessing.' / IP detected: '.$incoming_ip.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
				}
				elseif ($existed_alittle == true) {
					if ($for_realz == false) {
						bad_gwc_add($which_gnutella, $cache_url_inprocessing);
					}
					echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'update', 'warning', 'rejected_url', '', ''));
					save_warning();
					log_minor($log_size_split, $log_minor_active, 'URL BAD / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / Given URL: '.$cache_url_inprocessing.' / IP detected: '.$incoming_ip.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
				}
				//echo ($url_final."\r\n".$folder_carry_later."\r\n".$conngets);		//Uncomment for debugging fsockopen!!! It's useful! :P
			}
		}
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, 'NET Disabled / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
			die(output_info_old($g1_callout, $g2_callout, '', 'bad', 'error', 'network').output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'bad', 'warning', 'network', '', ''));
		}
	}
//#############################################################################################END Updates
/////////////////////////////////////////////////
	if ($do_request == true || $hostfile == true || $urlfile == true) {
		stats_write_request();	//Requests Stats
//########################
//#############################################################################################Requests:
//########################
		if (($other_net_known_check == true && $other_nets_callout == 'other-nets') or ($which_gnutella == 'gnutella' && $g1_callout == 'gnutella') or ($which_gnutella == 'gnutella2' && $g2_callout == 'gnutella2') or ($which_gnutella == 'kad' && $kad_callout == 'kad')) {
			if ($other_net_known_check == true && $other_nets_callout == 'other-nets') {
				///Already set...
			}
			elseif ($which_gnutella == 'gnutella' && $g1_callout == 'gnutella') {
				$output_oth_hosts_num = $output_g1_hosts_num;
				$output_oth_urls_num = $output_g1_urls_num;
			}
			elseif ($which_gnutella == 'gnutella2' && $g2_callout == 'gnutella2') {
				$output_oth_hosts_num = $output_g2_hosts_num;
				$output_oth_urls_num = $output_g2_urls_num;
			}
			elseif ($which_gnutella == 'kad' && $kad_callout == 'kad') {
				$output_oth_hosts_num = $output_kad_hosts_num;
				$output_oth_urls_num = $output_kad_urls_num;
			}
			save_net_hits($which_gnutella);
			$time_rd2 = time();
			$reader5_reader = fopen($which_gnutella.'/hosts/store.dat', 'r');
			flock($reader5_reader, LOCK_EX);
			$getting_hosts_oth = file($which_gnutella.'/hosts/store.dat');
			if ($shuffle_hosts_active == true) {
				shuffle($getting_hosts_oth);
			}
			flock($reader5_reader, LOCK_UN);
			fclose($reader5_reader);
			$reader6_reader = fopen($which_gnutella.'/hosts/store.dat', 'r');
			flock($reader6_reader, LOCK_EX);
			$getting_caches_oth = file($which_gnutella.'/caches/good/store.dat');
			if ($shuffle_urls_active == true) {
				shuffle($getting_caches_oth);
			}
			flock($reader6_reader, LOCK_UN);
			fclose($reader6_reader);
			$gh = count($getting_hosts_oth);
			if (count($getting_hosts_oth) > 1 && $shuffle_hosts_active == false) {
				$getting_hosts_oth = array_reverse($getting_hosts_oth, false);
			}
			$gh_gh = count($getting_caches_oth);
			if (count($getting_caches_oth) > 1 && $shuffle_urls_active == false) {
				$getting_caches_oth = array_reverse($getting_caches_oth, false);
			}
			if (empty($getting_hosts_oth) == true && empty($getting_caches_oth) == true) {
				$pong_oth_output .= "I|NO-URL-NO-HOSTS\r\n";
				$pong_oth_output .= "H|0.0.0.0:0\r\n";
			}
			else {
				while ($gh >= 0) {
					list($oth_ip_hosts_read[$gh], $oth_age_hosts_read[$gh], $cluster_outputs[$gh]) = explode('|', $getting_hosts_oth[$gh]);
					if ($cluster_outputs[$gh] == 'none') {
						$cluster_outputs[$gh] = false;
					}
					if ($oth_ip_hosts_read[$gh] != null) {
						$trim_test = trim($oth_ip_hosts_read[$gh]);
						if (empty($trim_test) == true) {
							$oth_ip_hosts_read[$gh] = null;
						}
					}
					$oth_age_hosts_diff[$gh] = $time_rd2 - $oth_age_hosts_read[$gh];
					$gh--;
				}
				while ($gh_gh >= 0) {
					list($oth_url_caches_read[$gh_gh], $oth_age_caches_read[$gh_gh]) = explode('|', $getting_caches_oth[$gh_gh]);
					if ($oth_url_caches_read[$gh_gh] != null) {
						$trim_test = trim($oth_url_caches_read[$gh_gh]);
						if (empty($trim_test) == true) {
							$oth_url_caches_read[$gh_gh] = null;
						}
					}
					$oth_age_caches_diff[$gh_gh] = $time_rd2 - $oth_age_caches_read[$gh_gh];
					$gh_gh--;
				}
				if ($hostfile == true || $urlfile == true || $do_request == true) {
					if ($hostfile == true || $do_request == true) {	//Seeing if the hostfile request was given
//##############Outputting Hosts:
						for ($i = 0; $i < $output_oth_hosts_num;) {
							if ($oth_ip_hosts_read[0] == null) {
								$pong_oth_output .= "I|NO-HOSTS\r\n";
								$pong_oth_output .= 'I|No '.$which_gnutella." hosts detected\r\n";	//No other networks hosts exist!
								$pong_oth_output .= "H|0.0.0.0:0\r\n";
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
					if ($urlfile == true || $do_request == true) {	//Seeing if the urlfile request was given
//##############Outputting Caches:
						for ($j = 0; $j < $output_oth_urls_num;) {
							if ($oth_url_caches_read[0] == null) {
								$pong_oth_output .= "I|NO-URL\r\n";
								$pong_oth_output .= 'I|No '.$which_gnutella." alt. caches detected\r\n";	//No other networks alt. caches exist!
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
			}
//##############Outputting Result:
			if ($pong_oth_output != null || $pong_oth_output == true) {
				echo ($pong_oth_output."I|access|period|3300\r\n");
			}
			else {
				echo ("I|nothing\r\n");
			}
		}
//##############Network Not Supported:
		else {
			save_warning();
			log_minor($log_size_split, $log_minor_active, 'NET Disabled / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
			die(output_info_old($g1_callout, $g2_callout, '', 'bad', 'error', 'network').output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'bad', 'warning', 'network', '', ''));
		}
	}
//#############################################################################################END Requests
	if (($other_net_known_check == true && $other_nets_callout == 'other-nets') or ($which_gnutella == 'gnutella' && $g1_callout == 'gnutella') or ($which_gnutella == 'gnutella2' && $g2_callout == 'gnutella2') or ($which_gnutella == 'kad' && $kad_callout == 'kad')) {
//##############Statfile:
		if ($statfile == true && $stats_active == true) {
			stats_write_extended();	//Extended Feature Requests Stats
			$rer5statew_rde = fopen('info/statistics/requests_total.dat', 'r');
			flock($rer5statew_rde, LOCK_EX);
			$stats_total = file('info/statistics/requests_total.dat');
			flock($rer5statew_rde, LOCK_UN);
			fclose($rer5statew_rde);
			if ($stats_total[0] == false) {
				$stats_total[0] = '0';
			}
			$stats_hour = stats_hour();
			if ($stats_hour == false) {
				$stats_hour = '0';
			}
			$stats_update = stats_update();
			if ($stats_update == false) {
				$stats_update = '0';
			}
			echo ($stats_total[0]."\r\n".$stats_hour."\r\n".$stats_update."\r\n");	//Outputting Stats
		}
//##############Info Of Cache:
		if ($give_info == true) {
			stats_write_extended();	//Extended Feature Requests Stats
			$info_output_detailing = 'I|name|'.$this_cache."\r\n";
			$info_output_detailing .= 'I|ver|'.$just_cache_vs."\r\n";
			$info_output_detailing .= 'I|gwc-site|'.'http://sourceforge.net/projects/beaconcache/'."\r\n";
			$info_output_detailing .= 'I|open-source|'.'1'."\r\n";
			if ($personal_active == true) {
				if ($nickname == true) {
					$info_output_detailing .= 'I|maintainer|'.$nickname."\r\n";
				}
				if ($email == true) {
					$info_output_detailing .= 'I|maintainer|email|'.$email."\r\n";
				}
				if ($sitenamer == true) {
					$info_output_detailing .= 'I|maintainer-site|'.$sitenamer."\r\n";
				}
			}
			echo($info_output_detailing);
		}
//##############Support Of Cache:
		if ($add_support == true) {
			stats_write_extended();	//Extended Feature Requests Stats
			if ($g1_callout == true) {
				$supp_output_detailing = 'I|support|'.$g1_callout."\r\n";
			}
			if ($g2_callout == true) {
				$supp_output_detailing .= 'I|support|'.$g2_callout."\r\n";
			}
			if ($kad_callout == true) {
				$supp_output_detailing .= 'I|support|'.$kad_callout."\r\n";
			}
			if ($other_nets_callout == true) {
				foreach($other_networks as $other_net_known) {
					$supp_output_detailing .= 'I|support|'.$other_net_known."\r\n";
				}
			}
			$supp_output_detailing .= 'I|compression|'.'none'."\r\n";
			if ($fsockopen_active == true) {
				$supp_output_detailing .= 'I|url|'.'1'."\r\n";
			}
			elseif ($fsockopen_active == false) {
				$supp_output_detailing .= 'I|url|'.'0'."\r\n";
			}
			$supp_output_detailing .= 'I|uhc|'.'0'."\r\n";
			$supp_output_detailing .= 'I|ukhl|'.'0'."\r\n";
			echo($supp_output_detailing);
		}
	}
	else {
		save_warning();
		log_minor($log_size_split, $log_minor_active, 'NET Disabled / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
		die(output_info_old($g1_callout, $g2_callout, '', 'bad', 'error', 'network').output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'bad', 'warning', 'network', '', ''));
	}
//WTF - Incomplete Request... :P
	if ($hostfile == false && $urlfile == false && $do_request == false && $statfile == false && $do_ping == false && $give_info == false && $add_support == false && $ping == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, 'Incomplete Request / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
		die(output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'bad', 'warning', 'bad_req', '', ''));
	}
//WTF - Incomplete Update... :P
	elseif ($do_ping == true && $ip_inprocessing == false && $cache_url_inprocessing == false) {
		save_warning();
		log_minor($log_size_split, $log_minor_active, 'Incomplete Update / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
		die(output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, '', 'bad', 'warning', 'bad_req', '', ''));
	}
}
?>