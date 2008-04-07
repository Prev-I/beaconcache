<?php
//Filtering some IPs out:
if ($local_override == true) {
}
else {
include "networking/banning/ip_blocklist.php";
//Starting IP Filtration:
//All Four Parts Of IP:
foreach ($ip_block_list as $block1)	{
	if ($ip_inprocessing == $block1) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(11 Digits):
foreach ($ip_block_list_oip as $block_ioup)	{
	if (substr($ip_inprocessing, 0, 11) == $block_ioup) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(10 Digits):
foreach ($ip_block_list_ as $block_)	{
	if (substr($ip_inprocessing, 0, 10) == $block_) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(9 Digits):
foreach ($ip_block_list__ as $block__)	{
	if (substr($ip_inprocessing, 0, 9) == $block__) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(8 Digits):
foreach ($ip_block_list_v as $block_vv)	{
	if (substr($ip_inprocessing, 0, 8) == $block_vv) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(7 Digits):
foreach ($ip_block_list_vague as $block2)	{
	if (substr($ip_inprocessing, 0, 7) == $block2) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(6 Digits):
foreach ($ip_block_list_vague_1 as $block3)	{
	if (substr($ip_inprocessing, 0, 6) == $block3) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(5 Digits):
foreach ($ip_block_list_vague_2 as $block4)	{
	if (substr($ip_inprocessing, 0, 5) == $block4) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(4 Digits):
foreach ($ip_block_list_vague_3 as $block5)	{
	if (substr($ip_inprocessing, 0, 4) == $block5) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
//Two Parts Of IP(3 Digits):
foreach ($ip_block_list_vague_4 as $block6)	{
	if (substr($ip_inprocessing, 0, 3) == $block6) {
		if ($cache_spec == "2") {
			save_warning();
			die(output_info("", "", "", "", "update", "warning", "rejected_ip"));
		}
		else {
			save_warning();
			die(output_info_old("", "", "", "update", "warning", "rejected_ip"));
		}
		}
	else {
		}
	}
}
?>