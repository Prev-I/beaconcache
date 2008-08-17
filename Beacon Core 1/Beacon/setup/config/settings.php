<?php
///BEGIN SETTINGS
////////###########################
////////Type "yes" for something you want enabled.
////////Type "no" for something you don't want enabled.
////////Type file size in Kilobytes
////////###########################
/////////////////////////////////////////////////
///Cache URL:
define("CACHE_ADDRESS",		"http://");	//Cache Address (Optional).
//HINT: Add The Port Number If Non-Standard (Not Port 80).
//WARNING: If set incorrectly, your copy of Beacon will send 301 responses to all clients.
/////////////////////////////////////////////////
///Core Networks To Enable:
define("GNUTELLA",			"yes");	//If "yes" this cache will handle Gnutella (G1) requests.
define("GNUTELLA2",			"yes");	//If "yes" this cache will handle Gnutella2 (G2) requests.
define("KAD",				"no");	//If "yes" this cache will handle Kademlia (KAD) requests.
///Other Networks To Enable:
define("OTHER_NETS",		"no");	//If "yes" this cache will accept and proces the other networks listed here.
/////////////////////////////////////////////////
///Client Connection Control:
define("FLOOD",				"yes");	//Should The Cache Prevent Flooding?
define("CONNECTS_ALLOWED",	"5");	//How May Connects In A Hour To Tolerate Before Blocking A Client? (If FLOOD is enabled)
define("POISONING",			"yes");	//Should The Cache Check An Incoming IP Against The IP Variable To Prevent Cache Poisoning?
define("BLOCK_VEND",		"yes");	//Should The Cache Check An Incoming Client's Vendor Code Against The Blocked Vendor Codes?
define("BLOCK_USER_AGENT",	"yes");	//Should The Cache Check An Incoming Client's User-Agent Header Against The Blocked User-Agents?
/////////////////////////////////////////////////
///Network GWCs Connect Control:
define("FSOCKOPEN",			"yes");	//Can The Cache Contact Outside Sites With the fsockopen PHP function? (Put no if URLs are not being added)
define("OTHER_PORTS",		"yes");	//Can The Cache Contact Non-Port 80 Caches? (Firewalled?)
define("TIMEOUT",			"30");	//Timeout For Connecting Out To Given GWCs.
define("REMOTE_UPDATE",		"yes");	//Can The Cache Contact Confirmed Caches With An Update Of Its CACHE_ADDRESS (Address must be typed in to work)?
define("REMOTE_RETRY", 		"yes");	//Can The Cache Retry Expired URL Listings So They Can Be Relisted Again?
/////////////////////////////////////////////////
///Cache Storage Control:
define("LIMIT_G1_HOSTS",	"50");	//Limit for how many hosts to store (Gnutella).
define("LIMIT_G1_URLS",		"30");	//Limit for how many URLs to store (Gnutella).
define("LIMIT_G2_HOSTS",	"40");	//Limit for how many hosts to store (Gnutella2).
define("LIMIT_G2_URLS",		"30");	//Limit for how many URLs to store (Gnutella2).
define("LIMIT_KAD_HOSTS",	"30");	//Limit for how many hosts to store (Kad).
define("LIMIT_KAD_URLS",	"30");	//Limit for how many URLs to store (Kad).
define("LIMIT_OTHER_HOSTS",	"30");	//Limit for how many hosts to store (For 'other' networks).
define("LIMIT_OTHER_URLS",	"30");	//Limit for how many URLs to store (For 'other' networks).
/////////////////////////////////////////////////
///Cache Output Limits Control:
define("OUTPUT_G1_HOSTS",	"25");	//Limit for how many hosts to read off the stored file (Gnutella).
define("OUTPUT_G1_URLS",	"10");	//Limit for how many URLs to read off the stored file (Gnutella).
define("OUTPUT_G2_HOSTS",	"25");	//Limit for how many hosts to read off the stored file (Gnutella2).
define("OUTPUT_G2_URLS",	"10");	//Limit for how many URLs to read off the stored file (Gnutella2).
define("OUTPUT_KAD_HOSTS",	"25");	//Limit for how many hosts to read off the stored file (Kad).
define("OUTPUT_KAD_URLS",	"10");	//Limit for how many URLs to read off the stored file (Kad).
define("OUTPUT_OTHER_HOSTS","25");	//Limit for how many hosts to read off the stored file (For 'other' networks).
define("OUTPUT_OTHER_URLS",	"10");	//Limit for how many URLs to read off the stored file (For 'other' networks).
/////////////////////////////////////////////////
///Expire  Control:
define("EXPIRE_HOSTS",		"16");	//Maximum number of hours a host can be in the cache.
define("EXPIRE_URLS",		"24");	//Maximum number of hours a URL can be in the cache.
define("EXPIRE_BAD_GWCS",	"48");	//Number of hours a URL can be blocked.
define("EXTEND_ADDS",		"72");	//Number of hours a manually added URL can be in the cache.
/////////////////////////////////////////////////
///File Size Limits Control:
define("LIMIT_IP_LIST",		"500");	//How big shall the IP tracking list be (In Kilobytes)?
define("LIMIT_CACHE_LIST",	"50");	//How big shall the cache lists be (In Kilobytes)?
define("LIMIT_HOST_LIST",	"75");	//How big shall the host lists be (In Kilobytes)?
define("LIMIT_OTHER",		"1000");//How big shall the other files not listed be (In Kilobytes)?
/////////////////////////////////////////////////
///Advanced  Control:
define("OVERRIDE",			"no");	//Should the override command exist? (Variable ovr=1 for the URL) - (*Experts Only*)
define("STATS_THROTTLE",	"999");	//Throtting Per-Client Data Stats.
define("SHUFFLE_HOSTS",		"yes");	//Shuffle Output for the hosts.
define("SHUFFLE_URLS",		"yes");	//Shuffle Output for the URLs.
define("LISTINGS_THROTTLE",	"300");	//Throtting Host and URL Data (Set to 0 for real-time).
/////////////////////////////////////////////////
///Logging Control:
define("SCRIPT_ERRORS",		"yes");	//Should this cache log script errors?
define("MAJOR_ERRORS",		"no");	//Should this cache log major errors?
define("MINOR_ERRORS",		"no");	//Should this cache log minor errors?
define("LOG_SPLIT",			"250");	//How big shall the maximum size of a log file be before splitting (In Kilobytes)?
/////////////////////////////////////////////////
///Extra Info:
define("WEB_FRONT",			"yes");	//If "yes" this cache will display the web front.
define("STATS",				"yes");	//If "yes" this cache will display statistics.
define("PERSONAL",			"yes");	//If "yes" this cache will display your personal info.
define("NICKNAME",			"");	//Write your nick here (Optional).
define("EMAIL",				"");	//Write your email address here (Optional).
define("SITE",				"");	//Write your personal website here (Optional).
/////////////////////////////////////////////////
define("REPLACE_INSTALLER",	"no");	//If the installer has been run, you can reactivate this page by typing yes.
////////###########################
///END SETTINGS
/////////////////////////////////////////////////
//Processing Online Installer Variables:
require "setup/config/no_config/install_check.php";					//Checking for variables set by the online installer...
/////////////////////////////////////////////////
//Beginning Settings And General File Management:
require "setup/config/no_config/manage.php";						//Managing some files and settings...
?>