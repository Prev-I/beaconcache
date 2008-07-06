<?php
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//####Flooding Check:
if ($cache_spec == "1" || $cache_spec == "2") {
	$ip_track_1 = too_early($incoming_ip, $retries_allowed);	//Tracking only clients that are here for the cache...
}
//####Skip Flooding Check (Web View):
elseif ($cache_spec == "none") {
//Web View...
}
else {
//Default To Web View...
log_php_err($log_size_split, $log_php_active, "ERROR MESSAGE: - track.php: cache_spec is bad (not: 1, 2, or none)"."\r\n");
}
//####If Client IS Flooding:
if ($flood_active == true) {
	if ($ip_track_1 == $incoming_ip && $local_override == false && $cache_spec != "none") {
		header("HTTP/1.1 404 Not Found\r\n");
		header("Content-Type: text/plain");		
		if ($cache_spec == "2") {
			save_warning();
			log_major($log_size_split, $log_major_active, "Flooding Detected / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info("", "", "", "", "", "bad", "warning", "early", $other_networks_active, $other_networks));
		}
		elseif ($cache_spec == "1") {
			save_warning();
			log_major($log_size_split, $log_major_active, "Flooding Detected / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
			die(output_info_old("", "", "", "bad", "warning", "early"));
		}
	}
}
?>