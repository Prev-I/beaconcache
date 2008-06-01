<?php
//##################
///GWebCache Spec. Decision Point:
//##################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
////////Universal Variables:
if ($ovr_active) {
$local_override = local_override();		//Block Override Variable
}
$client = var_clientkind();				//Client Name Variable
$version = var_versionkind();			//Client Version Variable
$do_ping = var_updates();				//Update Variable
$ping = var_ping_first();				//Ping String Request
$ip_inprocessing_old = var_ip1();		//Old Update IP
$ip_inprocessing = var_ip();			//Update IP
$cache_url_inprocessing_old = var_url1();//Old Update Cache
$cache_url_inprocessing = var_url();	//Update Cache
////////Combining Client Name and Version:
$client_engine = $client." ".$version;
////////Very Old IP Updating From Spec. 1?
if ($ip_inprocessing_old == true) {
	$ip_inprocessing = $ip_inprocessing_old;
}
////////Very Old URL Updating From Spec. 1?
if ($cache_url_inprocessing_old == true) {
	$cache_url_inprocessing = $cache_url_inprocessing_old;
}
////////GWCs Shouldn't Be Updating An IP.
if ($client == "TEST") {
	if ($ip_inprocessing == true) {
		$ip_inprocessing = false;
	}
}
////////Spec. 1 Variables:
$urlfile = var_urlfile();				//Urlfile Variable
$hostfile = var_hostfile();				//Hostfile Variable
$bfile = var_bfile();					//BFile Variable To Ask For Hosts And URLs
$gwcs = var_gwcs();						//Exactly Like urlfile, but combined with hostfile (For the support of spec. 3 draft)
$statfile = var_statfile();				//Statfile Variable To Ask For Stats
////////Set Hostfile And Urlfile True If bfile Is True
if ($bfile == true) {					
	$hostfile = "1";
	$urlfile = "1";
}
////////Exactly Like urlfile, but combined with hostfile (For the support of spec. 3 draft)
if ($gwcs == true) {					
	$urlfile = "1";
}
////////Spec. 2 Variables:
$give_info = var_info();				//Cache Info Variable
$do_request = var_get();				//Get Variable
$multi = var_multi();					//Multi Variable (Skulls Ping)
$cachevar = var_cachevar();				//Cache Variable (Skulls Ping)
$leaves = var_leaves();					//Number Of Leaves In A Hub (For Shareaza on G2)
$add_support = var_support();			//Support Variable
$cluster = var_cluster();				//Cluster Variable To Add Info For Each Host
////////KAD Alternate Name Workaround:
if ($which_gnutella == "kademlia") {
		$which_gnutella = "kad";
	}
////////Spec. 2 Check:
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
////////Spec. 1 Check:
if ($which_gnutella == false) {
	$cache_spec = "1";
}
if ($ip_inprocessing_old == true || $cache_url_inprocessing_old == true) {
	$cache_spec = "1";
}
////////If None Yet:
if ($cache_spec == "1" || $cache_spec == "2") {
}
else {
	$cache_spec = "1";
}
////////For The Spec. 1 Updating Without The Update Variable:
if ($do_ping == false && $do_request == false && $cache_spec == "1") {
	if ($cache_url_inprocessing == true || $ip_inprocessing == true) {
		$do_ping = true;
	}
}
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
////////Spec. Counter:
if ($cache_spec == "1") {
	write_spec("1");
}
elseif ($cache_spec == "2") {
	write_spec("2");
}
////////Client Variable Judgement:
if ($client == false && $cache_spec != "none") {
	save_warning();
	if ($cache_spec == "2") {
		log_major($log_major_active, "Missing Client Name / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("i|warning|Invalid client");
	}
	elseif ($cache_spec == "1") {
		log_major($log_major_active, "Missing Client Name / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip);
		die("WARNING: Invalid client");
	}
}
////////Validating URL Against Local Addresses:
if ($cache_url_inprocessing == true) {
	if (strstr($cache_url_inprocessing, "0.0.0.0") == true) {
		$null_that_url = true;
	}
	elseif (strstr($cache_url_inprocessing, "127.0.0.1") == true) {
		$null_that_url = true;
	}
	elseif (stristr($cache_url_inprocessing, "localhost") == true) {
		$null_that_url = true;
	}
	elseif (strstr($cache_url_inprocessing, "192.168.") == true) {
		$null_that_url = true;
	}
	else {
		$null_that_url = false;
	}
	if ($null_that_url == true) {
		save_warning();
		if ($cache_spec == "2") {
			log_major($log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
			die("i|warning|Invalid URL");
		}
		elseif ($cache_spec == "1") {
			log_major($log_major_active, "BAD URL (ATTEMPTED LOOPBACK / LOCAL) / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given URL: ".$cache_url_inprocessing);
			die("WARNING: Invalid URL");
		}
	}
}
////////Validating IP:
if ($ip_inprocessing == true) {
	list($ip_tested_agh, ) = explode(":", $ip_inprocessing);
	$ip_dot_count_a = substr_count($ip_tested_agh, ".");
	if ($ip_dot_count_a < 3) {
		save_warning();
		if ($cache_spec == "2") {
			log_major($log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Invalid ip");
		}
		elseif ($cache_spec == "1") {
			log_major($log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
		}
	}
	$ip_tested_agg = ip2long($ip_tested_agh);
	if ($ip_tested_agg == false || $ip_tested_agg == $ip_tested_agh) {
		save_warning();
		if ($cache_spec == "2") {
			log_major($log_major_active, "NOT AN IP / NET: ".$which_gnutella." / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("i|warning|Invalid IP");
		}
		elseif ($cache_spec == "1") {
			log_major($log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
		}
	}
}
////////Blocking Browser Updates(IE, Firefox, etc.):
function browser_check() {
	$name_browsed = false;
	if (isset($_SERVER["HTTP_USER_AGENT"]) == true) {
		$user_gnut_agent = $_SERVER["HTTP_USER_AGENT"];
		$user_find = stristr($user_gnut_agent, "mozilla");
		$user_find2 = stristr($user_gnut_agent, "gecko");
		$user_find3 = stristr($user_gnut_agent, "MSIE");
		$user_find4 = stristr($user_gnut_agent, "windows");
		$user_find5 = stristr($user_gnut_agent, "firefox");
		if ($user_find == true || $user_find2 == true || $user_find3 == true || $user_find4 == true || $user_find5 == true) {
			$name_browsed = true;
		}
	}
	return $name_browsed;
}
$browser_decider = browser_check();
if ($browser_decider == true && $local_override == false) {
	if ($ip_inprocessing == true) {
		save_warning();
		log_major($log_major_active, "WEB BROWSER DETECTED UPDATING IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
		die("WARNING: Web Browsers Not Allowed To Update An IP");
	}
}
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
//////////////Initalizing Some Variables:
////////Creating Pong Variable (Replaced with name unless fsockopen() was disabled):
$pong_found = "[Unknown]";
////////Date feed for the listings:
$date_sve_reada = date("m/d/Y g:i:s A");
?>