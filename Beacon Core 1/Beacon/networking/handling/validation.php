<?php
//#####################
//##Extension Of Variable Validation:
//#####################
////////Blocking Browser Updates(IE, Firefox, etc.):
function browser_check($user_gnut_agent) {
	$name_browsed = false;
	$user_find = stripos($user_gnut_agent, 'mozilla');
	$user_find2 = stripos($user_gnut_agent, 'gecko');
	$user_find3 = stripos($user_gnut_agent, 'MSIE');
	$user_find4 = stripos($user_gnut_agent, 'windows');
	$user_find5 = stripos($user_gnut_agent, 'firefox');
	$user_find6 = stripos($user_gnut_agent, 'opera');
	$user_find7 = strpos($user_gnut_agent, 'blankuseragent');
	if ($user_find !== false || $user_find2 !== false || $user_find3 !== false || $user_find4 !== false || $user_find5 !== false || $user_find6 !== false || $user_find7 !== false) {
		if ($user_gnut_agent == 'Mozilla/4.0') {
			return false;	//GnucDNA Workaround - GnucDNA User-Agent (Found comment in GnucDNA's GnuCache.cpp: "Get past blocking some "universities" do")
		}
		else {
			return true;	//Browser detected - no IP updates allowed
		}
	}
	else {
		return false;		//No browser detected :)
	}
}
////////Client Variable Judgement:
if ($client == false && $cache_spec != 'none') {
	save_warning();
	header('Content-Type: text/plain');	
	if ($cache_spec == '2') {
		log_major($log_size_split, $log_major_active, 'Missing Client Name / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / USER-AGENT: '.$user_agent_super_glob);
		die(output_info('', '', '', '', '', 'bad', 'warning', 'cli_missing', '', ''));
	}
	elseif ($cache_spec == '1') {
		log_major($log_size_split, $log_major_active, 'Missing Client Name / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / USER-AGENT: '.$user_agent_super_glob);
		die(output_info_old('', '', '', 'bad', 'warning', 'cli_missing'));
	}
}
/////////Browser Check:
$browser_decider = browser_check($user_agent_super_glob);
if ($browser_decider == true && $local_override == false && $block_browser_header_active == true) {
	if ($ip_inprocessing == true) {
		save_warning();
		header('Content-Type: text/plain');	
		if ($cache_spec == '2') {
			log_major($log_size_split, $log_major_active, 'WEB BROWSER DETECTED UPDATING IP / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'bad', 'warning', 'browser', '', ''));
		}
		elseif ($cache_spec == '1') {
			log_major($log_size_split, $log_major_active, 'WEB BROWSER DETECTED UPDATING IP / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old('', '', '', 'bad', 'warning', 'browser'));
		}
	}
}
////////Validating URL Against Local Addresses:
if ($cache_url_inprocessing == true) {
	if (strpos($cache_url_inprocessing, '0.0.0.0') !== false) {
		$null_that_url = true;
	}
	elseif (strpos($cache_url_inprocessing, '127.0.0.1') !== false) {
		$null_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'localhost') !== false) {
		$null_that_url = true;
	}
	elseif (strpos($cache_url_inprocessing, '192.168.') !== false) {
		$null_that_url = true;
	}
	else {
		$null_that_url = false;
	}
////////Validating URL Against Injecting Exploit Terms:
	if (strpos($cache_url_inprocessing, '<') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'MWebCache') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'pong') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'i|') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'h|') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'u|') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'error') !== false) {
		$inval_that_url = true;
	}
	elseif (stripos($cache_url_inprocessing, 'warning') !== false) {
		$inval_that_url = true;
	}
	else {
		$inval_that_url = false;
	}
	include 'setup/config/banned_urls.php';
	$banned_url_now = false;
	//Permanently Banned URLs:
	if (is_array($banned_urls) == true) {
		foreach ($banned_urls as $banned_url_each) {
			if ($banned_url_each != '') {
				if ($banned_url_each == $cache_url_inprocessing) {
					$banned_url_now = true;
					break;
				}
			}
		}
	}
	//nyud.net based-URLs Banned:
	if (stripos($cache_url_inprocessing, 'nyud.net') !== false) {
		$banned_url_now = true;
	}
////////Validating URL Against Acceptable Protocols:
	if (stripos($cache_url_inprocessing, 'http') !== 0 || $banned_url_now == true) {
		save_warning();
		header('Content-Type: text/plain');	
		if ($cache_spec == '2') {
			if ($banned_url_now == false) {
				log_major($log_size_split, $log_major_active, 'BAD URL (NON - HTTP) / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			}
			else {
				log_major($log_size_split, $log_major_active, 'BAD URL (BANNED) / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			}
			die(output_info('', '', '', '', '', 'update', 'warning', 'invalid_url', '', ''));
		}
		elseif ($cache_spec == '1') {
			if ($banned_url_now == false) {
				log_major($log_size_split, $log_major_active, 'BAD URL (NON - HTTP) / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			}
			else {
				log_major($log_size_split, $log_major_active, 'BAD URL (BANNED) / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			}
			die(output_info_old($g1_callout, $g2_callout, '', 'update', 'ok', '').output_info_old('', '', '', 'update', 'warning', 'invalid_url'));
		}
	}
	elseif ($null_that_url == true) {
		save_warning();
		header('Content-Type: text/plain');	
		if ($cache_spec == '2') {
			log_major($log_size_split, $log_major_active, 'BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'update', 'warning', 'invalid_url', '', ''));
		}
		elseif ($cache_spec == '1') {
			log_major($log_size_split, $log_major_active, 'BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old($g1_callout, $g2_callout, '', 'update', 'ok', '').output_info_old('', '', '', 'update', 'warning', 'invalid_url'));
		}
	}
	elseif ($inval_that_url == true) {
		save_warning();
		header('Content-Type: text/plain');	
		if ($cache_spec == '2') {
			log_major($log_size_split, $log_major_active, 'BAD URL (EXPLOIT TERMS) / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'update', 'warning', 'invalid_url', '', ''));
		}
		elseif ($cache_spec == '1') {
			log_major($log_size_split, $log_major_active, 'BAD URL (EXPLOIT TERMS) / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given URL: '.$cache_url_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old($g1_callout, $g2_callout, '', 'update', 'ok', '').output_info_old('', '', '', 'update', 'warning', 'invalid_url'));
		}
	}
}
////////Validating IP:
if ($ip_inprocessing == true) {
	list($ip_tested_agh) = explode(':', $ip_inprocessing);
	$ip_dot_count_a = substr_count($ip_tested_agh, '.');
	if ($ip_dot_count_a < 3) {
		save_warning();
		header('Content-Type: text/plain');	
		if ($cache_spec == '2') {
			log_major($log_size_split, $log_major_active, 'NOT AN IP / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'update', 'warning', 'invalid_ip', '', ''));
		}
		elseif ($cache_spec == '1') {
			log_major($log_size_split, $log_major_active, 'NOT AN IP / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old('', '', '', 'update', 'warning', 'invalid_ip'));
		}
	}
	$ip_tested_agg = ip2long($ip_tested_agh);
	if ($ip_tested_agg == -1 || $ip_tested_agg === false || $ip_tested_agg == $ip_tested_agh) {
		save_warning();
		header('Content-Type: text/plain');	
		if ($cache_spec == '2') {
			log_major($log_size_split, $log_major_active, 'NOT AN IP / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'update', 'warning', 'invalid_ip', '', ''));
		}
		elseif ($cache_spec == '1') {
			log_major($log_size_split, $log_major_active, 'NOT AN IP / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$client.(($version == true) ? $version : '').' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old('', '', '', 'update', 'warning', 'invalid_ip'));
		}
	}
}
?>