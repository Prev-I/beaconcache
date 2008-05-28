<?php
//##################
///GWebCache Spec. Decision Point:
//##################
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
			die("i|warning|Invalid ip");
		}
		elseif ($cache_spec == "1") {
			log_major($log_major_active, "NOT AN IP / NET: gnutella / Specification ".$cache_spec." / IP detected: ".$incoming_ip." / Given IP: ".$ip_inprocessing);
			die("WARNING: Invalid IP");
		}
	}
}
////////Blocking Browser Updates(IE, Firefox, etc.):
function browser_check($client_tdfc) {
	$name2 = $name;
	$name = str_ireplace("LIME" , "Limewire", $name);
	$name = str_ireplace("BEAR" , "Bearshare", $name);
	$name = str_ireplace("RAZA" , "Shareaza", $name);
	$name = str_ireplace("RAZB" , "Shareaza Beta", $name);
	$name = str_ireplace("RZCB" , "Shareazaplus", $name);
	$name = str_ireplace("SNOW" , "Frostwire", $name);
	$name = str_ireplace("MRPH" , "Morpheus", $name);
	$name = str_ireplace("COCO" , "Cocognut", $name);
	$name = str_ireplace("PHEX" , "Phex", $name);
	$name = str_ireplace("MESH" , "iMesh", $name);
	$name = str_ireplace("GOLD" , "Ares Gold", $name);
	$name = str_ireplace("MLDK" , "MLDonkey", $name);
	$name = str_ireplace("MUTE" , "Mutella", $name);
	$name = str_ireplace("MTLL" , "Mutella", $name);
	$name = str_ireplace("GIFT" , "giFT", $name);
	$name = str_ireplace("QTEL" , "Qtella", $name);
	$name = str_ireplace("GNUC" , "Gnucleus", $name);
	$name = str_ireplace("GDNA" , "GnucDNA", $name);
	$name = str_ireplace("AGIO" , "Adagio", $name);
	$name = str_ireplace("iswi" , "iSwipe", $name);
	$name = str_ireplace("ACQL" , "Acqlite", $name);
	$name = str_ireplace("ACQX" , "Acquisition", $name);
	$name = str_ireplace("GTKG" , "GTK Gnutella", $name);
	$name = str_ireplace("TFLS" , "TrustyFiles", $name);
	$name = str_ireplace("FSCP" , "Star Control", $name);
	$name = str_ireplace("KIWI" , "Kiwi Alpha", $name);
	$name = str_ireplace("SWAP" , "Swapper", $name);
	$name = str_ireplace("MNAP" , "MyNapster", $name);
	$name = str_ireplace("JTEL" , "JTella", $name);
	$name = str_ireplace("GCII" , "GWC / PHPGnuCacheII", $name);
	$name = str_ireplace("CHTC" , "GWC / CheaterCache", $name);
	$name = str_ireplace("TEST PGDBScan" , "Jon Atkins GWC Scan", $name);
	$name = str_ireplace("TEST 1" , "GWC Test Ping", $name);
	$name = str_ireplace("TEST BCON" , "GWC / Beacon Cache", $name);
	$name = str_ireplace("TEST" , "GWC / ", $name);
	$name = str_ireplace("bazooka" , " Bazooka ", $name);
	$name = str_ireplace("CANN" , "Skulls Mod", $name);
	$name = str_ireplace("BAZK" , "GWC / Bazooka", $name);
	$name = str_ireplace("SKLL" , "GWC / Skulls", $name);
	$name = str_ireplace("BCON" , "URL-ADD / Beacon Cache", $name);
	$name_browsed = false;
	if ($name2 == $name) {
		if (isset($_SERVER["HTTP_USER_AGENT"]) == true) {
			$user_gnut_agent = $_SERVER["HTTP_USER_AGENT"];
			//$user_hold = strlen($user_gnut_agent);
			$user_find = stristr($user_gnut_agent, "mozilla");
			$user_find2 = stristr($user_gnut_agent, "gecko");
			if ($user_find == true || $user_find2 == true) {
				$name_browsed = true;
			}
		}
	}
	return $name_browsed;
}
$browser_decider = browser_check($client);
if ($browser_decider == true) {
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
if ($leaves == true) {
	$leaves = "(".$leaves.")";
}
elseif ($leaves == false) {
	$leaves = "(?)";
}
//////////////Initalizing Some Variables:
////////Creating Pong Variable:
$pong_found = false;
////////Date feed for the listings:
$date_sve_reada = date("r");
?>