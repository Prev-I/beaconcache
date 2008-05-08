<?php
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
}
//####If Client IS Flooding:
if ($flood_active == true) {
	if ($ip_track_1 == $incoming_ip && $local_override != "1" && $cache_spec != "none") {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "", "update", "warning", "early"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "early"));
		}
	}
}
?>