<?php
//#############
///Ponging The Cache Name
//#############
if ($ping == "1") {
if ($cache_spec == "2") {
	//if ($client == "RAZA" || $client == "RAZB") {
	//	echo (output_info($which_gnutella, $g1_callout, $g2_callout, $cache_ver, "pong", "version", "raza"));
	//}
	//else {
		echo (output_info($which_gnutella, $g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
	//	}
}
elseif ($ping_question == true && $cache_spec == "1") {
	echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
	//echo (output_info($which_gnutella, $g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
}
elseif ($cache_spec == "1" && $ping_question == false) {
	echo (output_info_old($g1_callout, $g2_callout, $cache_ver, "pong", "version", ""));
}
}
?>