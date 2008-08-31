<?php
//##################
///Banning Clients:
//##################
////////Checking For Partial Execution:
if ($gwc_php != 'yes') {
	die('Partial Execution NOT Allowed');
}
//Initializing some variables
if (isset($local_override) == false) {
	$local_override = false;
}
/////Checking for local override:
if ($local_override == false) {
////////Blocking MUTE_net On Spec 1 (Can Be Used On Spec 2):
	if (stristr($user_agent_super_glob, 'Mutella') == false && $client == 'MUTE') { //If not Mutella, then possible block...
		if ($which_gnutella != 'mute' && $which_gnutella != 'mute_net') {	//If net parameter is not mute or mute_net, then block...
			if ($cache_spec == '2') {
				save_warning();
				header("HTTP/1.1 404 Not Found\r\n");
				header('Content-Type: text/plain');	
				log_major($log_size_split, $log_major_active, 'MUTE_net Client Detected / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
				die(output_info('', '', '', '', '', 'bad', 'warning', 'banned', '', ''));
			}
			elseif ($cache_spec == '1') {
				save_warning();
				header("HTTP/1.1 404 Not Found\r\n");
				header('Content-Type: text/plain');	
				log_major($log_size_split, $log_major_active, 'MUTE_net Client Detected / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
				die(output_info_old('', '', '', 'bad', 'warning', 'mute'));
			}
		}
	}
/////////////////
	include 'setup/config/ban_clients.php';
/////////////////
$banned_client_connected = false;	//Initializing Variable
////////Blocking Bad User-Agents:
	if($block_ua_header_active == true && isset($client_useragents_to_ban) == true) {
		foreach ($client_useragents_to_ban as $banned_themaa) {
			if (stristr($user_agent_super_glob, $banned_themaa) == true) {
				$banned_client_connected = true;
			}
		}
	}
////////Blocking Bad Vendor Codes:
	if ($block_vend_active == true && isset($clients_to_ban) == true) {
		$which_client_ban = $client;
		if ($version == true) {
			$which_client_ban .= $version;
		}
		foreach ($clients_to_ban as $banning_some_ass) {
			$banned_dete = stristr($which_client_ban, $banning_some_ass);
			if($banned_dete == true) {
				$banned_client_connected = true;
			}
		}
		if (strstr($which_client_ban, '<') == true) {
			$banned_client_connected = true;
		}
	}
///Give BANNED Signal If True
	if ($banned_client_connected == true) {
		if ($cache_spec == '2') {
			save_warning();
			header("HTTP/1.1 404 Not Found\r\n");
			header('Content-Type: text/plain');	
			log_major($log_size_split, $log_major_active, 'BANNED CLIENT / NET: '.$which_gnutella.' / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info('', '', '', '', '', 'bad', 'warning', 'banned', '', ''));
		}
		elseif ($cache_spec == '1') {
			save_warning();
			header("HTTP/1.1 404 Not Found\r\n");
			header('Content-Type: text/plain');	
			log_major($log_size_split, $log_major_active, 'BANNED CLIENT / NET: gnutella / Specification '.$cache_spec.' / IP detected: '.$incoming_ip.' / VENDOR CODE: '.$which_client_ban.' / USER-AGENT: '.$user_agent_super_glob);
			die(output_info_old('', '', '', 'bad', 'warning', 'banned'));
		}
	}
}
?>