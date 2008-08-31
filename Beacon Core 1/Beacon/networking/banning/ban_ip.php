<?php
//##################
///Banning IPs:
//##################
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
//Initializing some variables
$ip_inprocessing_cutout = null;
$banned_ip_update = false;
$banned_ip_inc = false;
if (isset($local_override) == false) {
	$local_override = false;
}
//Filtering some bad IP updates out:
if ($local_override == false) {
	include 'setup/config/ip_blocklist.php';
	if (empty($ip_inprocessing) == false) {
		$ip_inprocessing_cutout_pre = explode(':', $ip_inprocessing);
		$ip_inprocessing_cutout = $ip_inprocessing_cutout_pre[0];
	}
//Starting IP Filtration:
//Specific IPs:
	foreach ($ip_block_list as $block1)	{
		if ($ip_inprocessing_cutout == true) {
			if ($ip_inprocessing_cutout == $block1) {
				$banned_ip_update = true;
			}
		}
		if ($incoming_ip == $block1) {
			$banned_ip_inc = true;
		}
	}
//IP Ranges:
	foreach ($ip_block_list_vague as $block2) {
		$block_length = strlen($block2);
		if ($ip_inprocessing_cutout == true) {
			if (substr($ip_inprocessing_cutout, 0, $block_length) == $block2) {
				$banned_ip_update = true;
			}
		}
		if (substr($incoming_ip, 0, $block_length) == $block2) {
			$banned_ip_inc = true;
		}
	}
//////////////////////Banning Output:
////////Banned Update:
	if ($banned_ip_update == true) {
		if ($cache_spec == '2') {
			header("HTTP/1.1 404 Not Found\r\n");
			header('Content-Type: text/plain');		
			save_warning();
			log_major($log_size_split, $log_major_active, 'BANNED IP UPDATE / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'bad', 'warning', 'banned', '', ''));
		}
		elseif ($cache_spec == '1') {
			header("HTTP/1.1 404 Not Found\r\n");
			header('Content-Type: text/plain');		
			save_warning();
			log_major($log_size_split, $log_major_active, 'BANNED IP UPDATE / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / Given IP: '.$ip_inprocessing.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old('', '', '', 'bad', 'warning', 'banned'));
		}
	}
////////Banned Incoming IP:
	elseif ($banned_ip_inc == true) {	
		if ($cache_spec == '2') {
			header("HTTP/1.1 404 Not Found\r\n");
			header('Content-Type: text/plain');	
			save_warning();
			log_major($log_size_split, $log_major_active, 'BANNED IP INCOMING / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
			die(output_info('', '', '', '', '', 'bad', 'warning', 'banned', '', ''));
		}
		elseif ($cache_spec == '1') {
			header("HTTP/1.1 404 Not Found\r\n");
			header('Content-Type: text/plain');	
			save_warning();
			log_major($log_size_split, $log_major_active, 'BANNED IP INCOMING / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip);
			die(output_info_old('', '', '', 'bad', 'warning', 'banned'));
		}
	}
}
?>