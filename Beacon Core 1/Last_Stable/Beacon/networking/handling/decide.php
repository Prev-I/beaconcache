<?php
//##################
///GWebCache Spec. Decision Point:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//#################################Variable Grab:
////////Universal Variables:
if ($ovr_active == true) {
$local_override = local_override();		//Block Override Variable
}
$client = var_clientkind();				//Client Name Variable
$version = var_versionkind();			//Client Version Variable
$ping = var_ping_first();				//Ping String Request
$ip_inprocessing_old = var_ip1();		//Old Update IP
$ip_inprocessing = var_ip();			//Update IP
$cache_url_inprocessing_old = var_url1();//Old Update Cache
$cache_url_inprocessing = var_url();	//Update Cache
////////Spec. 1 Variables:
$urlfile = var_urlfile();				//Urlfile Variable
$hostfile = var_hostfile();				//Hostfile Variable
$bfile = var_bfile();					//BFile Variable To Ask For Hosts And URLs
$gwcs = var_gwcs();						//Exactly Like urlfile, but combined with hostfile (For the support of spec. 3 draft)
$statfile = var_statfile();				//Statfile Variable To Ask For Stats
////////Spec. 2 Variables:
$which_gnutella = var_net();			//Spec. 2 Network Variable
$do_ping = var_updates();				//Update Variable
$give_info = var_info();				//Cache Info Variable
$do_request = var_get();				//Get Variable
$multi = var_multi();					//Multi Variable (Skulls GWC Ping)
$cachevar = var_cachevar();				//Cache Variable (Skulls GWC Ping)
$leaves = var_leaves();					//Number Of Leaves In A Hub (For Shareaza on G2)
$add_support = var_support();			//Support Variable
$cluster = var_cluster();				//Cluster Variable To Add Info For Each Host
//#################################Variable Instance Handling:
////////Making Sure All Letters Are Lower-Case:
$which_gnutella = strtolower($which_gnutella);
////////Making Sure Non-Shareaza Clients Aren't RAZA:
if ($client == "RAZA" && stristr($user_agent_super_glob, "Shareaza") == false) {
	if (stristr($user_agent_super_glob, "dianlei") == true) {
		$client = "DNLI";
	}
}
////////Set Hostfile And Urlfile True If bfile Is True:
if ($bfile == true) {					
	$hostfile = "1";
	$urlfile = "1";
}
////////Exactly Like urlfile, but combined with hostfile (For the support of spec. 3 draft):
if ($gwcs == true) {					
	$urlfile = "1";
}
////////KAD Alternate Name Workaround:
if ($which_gnutella == "kademlia") {
	$which_gnutella = "kad";
}
////////Very Old IP Updating From Spec. 1:
if ($ip_inprocessing_old == true) {
	$ip_inprocessing = $ip_inprocessing_old;
}
////////Very Old URL Updating From Spec. 1:
if ($cache_url_inprocessing_old == true) {
	$cache_url_inprocessing = $cache_url_inprocessing_old;
}
////////GWCs Shouldn't Be Updating An IP.
if ($client == "TEST") {
	if ($ip_inprocessing == true) {
		$ip_inprocessing = false;
	}
}
//#################################Spec. 2 Check:
if ($which_gnutella == true) {
	$cache_spec = "2";
}
if ($do_request == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($do_ping == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($cluster == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($multi == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($cachevar == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($give_info == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
if ($add_support == true) {
	$cache_spec = "2";
	if ($which_gnutella == false) {
		$which_gnutella = "gnutella";
	}
}
//#################################Spec. 1 Check:
if ($which_gnutella == false) {
	$cache_spec = "1";
}
if ($ip_inprocessing_old == true || $cache_url_inprocessing_old == true) {
	$cache_spec = "1";
}
////////If None Yet:
if ($cache_spec != "1" && $cache_spec != "2") {
	$cache_spec = "1";
}
//#################################Post Specification Check Variable Handling:
////////For The Spec. 2 Updating Without The Update Variable:
if ($do_ping == false && $do_request == false && $cache_spec == "2") {
	if ($cache_url_inprocessing == true || $ip_inprocessing == true) {
		$do_ping = true;
		$ok_safer = true;
	}
}
////////Web Front If No Variables Detected
if ($client == false && $ping == false && $version == false && $hostfile == false && $urlfile == false && $gwcs == false && $bfile == false && $which_gnutella == false) {
	if ($do_ping == false && $do_request == false && $cluster == false && $multi == false && $statfile == false && $give_info == false && $add_support == false) {
		$cache_spec = "none";
	}
}
////////Variable Validation:
include "networking/handling/validation.php";		//Validating Some Variable...
////////Banning Clients:
include "networking/banning/banning_clients.php";	//Banning Client Names...
////////Clustering Info For Spec. 2
if ($cache_spec == "2") {
	if ($cluster == true) {
		$cluster_size = strlen($cluster);
		if ($cluster_size < 256) {
			$cluster_out = $cluster;
		}
		else {
			$cluster_out = false;
		}
	}
	else {
		$cluster_out = false;
	}
}
////////Hostfile and Urlfile Override For Spec. 2
if ($cache_spec == "2") {
	if ($hostfile == true || $urlfile == true) {
		if ($do_request == true) {
			$hostfile = false;
			$urlfile = false;
			$do_request = true;
		}
	}
}
////////Number Of Leaves Per Hub.
if ($leaves == true && ctype_digit($leaves) == true) {
	$leaves = "(".$leaves.")";
}
elseif ($leaves == false) {
	$leaves = "";
	//$leaves = "(?)";			//Not until G1 Supports Leaf #'s.
}
else {
	$leaves = "(ERR)";	//WTF?
}
////////Spec. Counter:
if ($cache_spec == "1") {
	write_spec("1");
}
elseif ($cache_spec == "2") {
	write_spec("2");
}
//#################################Initalizing Some Variables:
////////Creating Pong Variable (Replaced with a cache engine name unless fsockopen() is disabled):
$pong_found = "[Unknown]";
////////Date feed for the listings:
$date_sve_reada = gmdate("m/d/Y g:i:s A");
////////Combining Client Name and Version:
$client_engine = $client." ".$version;
$which_client_ban = $client_engine;
////////Validating the net variable as 'other network.'
$other_net_known_check = false;
if ($other_nets_callout == "other-nets") {
	foreach($other_networks as $other_net_known) {
		$other_net_known = strtolower($other_net_known);
		if ($other_net_known == $which_gnutella) {
			$other_net_known_check = true;
		}
	}
}
?>