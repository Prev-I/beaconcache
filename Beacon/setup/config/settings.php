<?php
///BEGIN SETTINGS
////////###########################
////////Type "yes" for something you want enabled.
////////Type "no" for something you don't want enabled.
////////Type file size in Kilobytes
////////###########################
//Cache URL:
define("CACHE_ADDRESS",		"http://");	//Cache Address (Optional).
///Network Config:
define("GNUTELLA",			"yes");	//If "yes" this cache will handle Gnutella (G1) requests.
define("GNUTELLA2",			"yes");	//If "yes" this cache will handle Gnutella2 (G2) requests.
define("KAD",				"no");	//If "yes" this cache will handle Kademlia (KAD) requests.
define("UDP",				"yes");	//If "yes" this cache will use and allow UDP packets. !!!NOT YET IMPLEMENTED!!!
define("SINGLE_THREAD",		"no");	//If "yes" this cache will process threads one at a time (*Enable If Corruption Occurs*)
define("TIMEOUT",			"10");	//Timeout For Connecting Out To Given GWCs.
define("POISONING",			"yes");	//Should The Cache Check An Incoming IP Against The IP Variable To Prevent Cache Poisoning?
define("FLOOD",				"yes");	//Should The Cache Prevent Flooding?
define("CONNECTS_ALLOWED",	"10");	//How May Connects In A Hour To Tolerate Before Blocking A Client?
define("OTHER_PORTS",		"no");	//Can The Cache Contact Non-Port 80 Caches?
define("FSOCKOPEN",			"yes");	//Can The Cache Contact Outside Sites With the fsockopen PHP function? (Put no if alt. cache list doesn't build while the host list is building)
//Listing Limits:
define("LIMIT_G1_HOSTS",	"40");	//Limit for how many hosts to store.
define("LIMIT_G1_URLS",		"10");	//Limit for how many URLs to store.
define("LIMIT_G2_HOSTS",	"25");	//Limit for how many hosts to store.
define("LIMIT_G2_URLS",		"10");	//Limit for how many URLs to store.
define("LIMIT_KAD_HOSTS",	"25");	//Limit for how many hosts to store.
define("LIMIT_KAD_URLS",	"10");	//Limit for how many URLs to store.
define("OUTPUT_G1_HOSTS",	"40");	//Limit for how many hosts to read off the stored file.
define("OUTPUT_G1_URLS",	"10");	//Limit for how many URLs to read off the stored file.
define("OUTPUT_G2_HOSTS",	"25");	//Limit for how many hosts to read off the stored file.
define("OUTPUT_G2_URLS",	"10");	//Limit for how many URLs to read off the stored file.
define("OUTPUT_KAD_HOSTS",	"25");	//Limit for how many hosts to read off the stored file.
define("OUTPUT_KAD_URLS",	"10");	//Limit for how many URLs to read off the stored file.
//Expire Settings:
define("EXPIRE_HOSTS",		"6");	//Maximum number of hours a host can be in the cache.
define("EXPIRE_URLS",		"24");	//Maximum number of hours a URL can be in the cache.
define("EXPIRE_BAD_GWCS",	"24");	//Minimum number of hours a URL can be blocked.
//File Size Limits:
define("LIMIT_IP_LIST",		"100");	//How big shall the IP tracking list be (In Kilobytes)?
define("LIMIT_CACHE_LIST",	"5");	//How big shall the cache lists be (In Kilobytes)?
define("LIMIT_HOST_LIST",	"10");	//How big shall the host lists be (In Kilobytes)?
define("LIMIT_CLIENT_NAME",	"20");	//How big shall the other files not listed be (In Kilobytes)?
//Over-ride the max. connects block on manual:
define("OVERRIDE",			"no");	//Should the override command exist? (Variable ovr=1 for the URL)
/////////////////////////////////////////////////
///Logging:
define("MAJOR_ERRORS",		"yes");	//Should this cache log major errors?
define("MINOR_ERRORS",		"yes");	//Should this cache log minor errors?
/////////////////////////////////////////////////
///Extra Info:
define("WEB_FRONT",			"yes");	//If "yes" this cache will display the web front.
define("STATS",				"yes");	//If "yes" this cache will display statistics.
define("PERSONAL",			"yes");	//If "yes" this cache will display your personal info.
define("NICKNAME",			"");	//Write your nick here (Optional).
define("EMAIL",				"");	//Write your email address here (Optional).
define("SITE",				"");	//Write your personal website here (Optional).
////////###########################
///END SETTINGS
/////////////////////////////////////////////////
//Processing Online Installer Variables:
require "setup/config/no_config/install_check.php";					//Managing some files and settings...
/////////////////////////////////////////////////
//Beginning Session:
require "networking/begin_session.php";								//Blocking Other Process Threads If SINGLE_THREAD is "yes".
/////////////////////////////////////////////////
//Beginning Settings And General File Management:
require "setup/config/no_config/manage.php";						//Managing some files and settings...
?>