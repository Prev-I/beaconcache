<?php
//#############
///Ponging The Cache Name
//#############
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
if ($ping == true) {
	stats_write_extended();	//Extended Feature Requests Stats
	if ($which_gnutella == false && $cache_spec == "1" && $g1_callout == "gnutella") {
		echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
	}
	elseif ($which_gnutella == "gnutella" && $cache_spec == "2" && $g1_callout == "gnutella") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	elseif ($which_gnutella == "gnutella2" && $cache_spec == "2" && $g2_callout == "gnutella2") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	elseif ($which_gnutella == "kad" && $cache_spec == "2" && $kad_callout == "kad") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	elseif ($other_nets_callout == "other-nets" && $other_net_known_check == true && $cache_spec == "2") {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", "", $other_networks_active, $other_networks));
	}
	else {
		die(output_info_old($g1_callout, $g2_callout, "", "bad", "error", "network").output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, "", "bad", "warning", "network", $other_networks_active, $other_networks));
	}
}
?>