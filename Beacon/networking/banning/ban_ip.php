<?php
//##################
///Banning IPs:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//Filtering some bad IP updates out:
if ($local_override == false) {
	include "networking/banning/ip_blocklist.php";
	$ip_inprocessing_cutout_pre = explode(":", $ip_inprocessing);
	$ip_inprocessing_cutout = $ip_inprocessing_cutout_pre[0];
//Starting IP Filtration:
//All Four Parts Of IP:
	foreach ($ip_block_list as $block1)	{
		if ($ip_inprocessing_cutout == $block1) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block1) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(11 Digits):
	foreach ($ip_block_list_oip as $block_ioup)	{
		if (substr($ip_inprocessing_cutout, 0, 11) == $block_ioup || $incoming_ip == $block_ioup) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block_ioup) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(10 Digits):
	foreach ($ip_block_list_ as $block_) {
		if (substr($ip_inprocessing_cutout, 0, 10) == $block_ || $incoming_ip == $block_) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block_) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(9 Digits):
	foreach ($ip_block_list__ as $block__)	{
		if (substr($ip_inprocessing_cutout, 0, 9) == $block__ || $incoming_ip == $block__) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block__) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(8 Digits):
	foreach ($ip_block_list_v as $block_vv)	{
		if (substr($ip_inprocessing_cutout, 0, 8) == $block_vv || $incoming_ip == $block_vv) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block_vv) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(7 Digits):
	foreach ($ip_block_list_vague as $block2)	{
		if (substr($ip_inprocessing_cutout, 0, 7) == $block2 || $incoming_ip == $block2) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block2) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(6 Digits):
	foreach ($ip_block_list_vague_1 as $block3)	{
		if (substr($ip_inprocessing_cutout, 0, 6) == $block3 || $incoming_ip == $block3) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block3) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(5 Digits):
	foreach ($ip_block_list_vague_2 as $block4)	{
		if (substr($ip_inprocessing_cutout, 0, 5) == $block4 || $incoming_ip == $block4) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block4) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(4 Digits):
	foreach ($ip_block_list_vague_3 as $block5)	{
		if (substr($ip_inprocessing_cutout, 0, 4) == $block5 || $incoming_ip == $block5) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block5) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
//IP(3 Digits):
	foreach ($ip_block_list_vague_4 as $block6)	{
		if (substr($ip_inprocessing_cutout, 0, 3) == $block6) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info("", "", "", "", "", "update", "warning", "rejected_ip"));
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP UPDATE / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing." / VENDOR CODE: ".$which_client_ban." / USER-AGENT: ".$user_agent_super_glob);
				die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
			}
		}
		if ($incoming_ip == $block6) {
			if ($cache_spec == "2") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("i|warning|BANNED\r\n");
			}
			elseif ($cache_spec == "1") {
				save_warning();
				log_major($log_size_split, $log_major_active, "BANNED IP INCOMING / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
				die("WARNING: BANNED\r\n");
			}
		}
	}
}
?>