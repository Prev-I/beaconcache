<?php
//#############
///Ponging The Cache Name
//#############
if ($ping == "1") {
	stats_write_extended();	//Extended Feature Requests Stats
	if ($which_gnutella == false) {
		echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", ""));
	}
	else {
		if ($cache_spec == "2") {
			echo (output_info($which_gnutella, $g1_callout, $g2_callout, $kad_callout, $cache_ver, "pong", "version", ""));
		}
		elseif ($ping_question == true && $cache_spec == "1") {
			echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
		}
		elseif ($cache_spec == "1" && $ping_question == false) {
			echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
		}
	}
}
?>