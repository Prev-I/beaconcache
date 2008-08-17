<?php
//##########################
//Beacon Cache
//Copyright 2008 - The Beacon Cache Development Team 
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
////////////////////////////Cache Name And Version:
define("CACHE_NAME",	"Beacon Cache");			//The name of this cache.
define("CACHE_VERSION",	"0.7.0");					//Version number of this cache.
define("CACHE_BUILD",	"");						//Is this cache alpha or beta?
define("CACHE_PING", 	"BCON");					//Vendor Code For This Cache
/////////////////////////////////////////////////
//Variable used to 'access' files:
$gwc_php = "yes";									//To Prevent Partial Executions
/////////////////////////////////////////////////
//Error Control:
include "networking/error_control.php";				//To Limit Errors And Warnings
/////////////////////////////////////////////////
//Settings:
require "setup/config/settings.php";				//Settings Script
/////////////////////////////////////////////////
//Processing Online Installer Variables:
require "setup/config/no_config/install_check.php";	//Checking for variables set by the online installer...
/////////////////////////////////////////////////
//Beginning Settings And General File Management:
require "setup/config/no_config/manage.php";		//Managing some files and settings...
/////////////////////////////////////////////////
//Start-Up:
require "networking/start.php";						//Beginning Processing
/////////////////////////////////////////////////
//Grabbing URL Variables:
require "networking/handling/universal_vars.php";	//Loading 'GET' Variable Grabbing Functions
/////////////////////////////////////////////////
//Loading Core GWC Functions:
require "networking/handling/spec1/respond.php";	//Ping - Pong Response Resources Script for GWebCache Spec. 1
require "networking/handling/spec2/respond.php";	//Ping - Pong Response Resources Script for GWebCache Spec. 2
require "networking/handling/write.php";			//Writing-To-File Resources Script
require "networking/handling/stale_gwc.php";		//Records Bad GWCs Script
/////////////////////////////////////////////////
//Logging Control
require "logs/logging.php";							//Error Logging-To-File Resources Script
/////////////////////////////////////////////////
//Statistics Functions:
include "tracking/stats.php";						//Main Statistics Functions
/////////////////////////////////////////////////
//Decides whether Spec. 1 OR Spec. 2 to communicate with:
require "networking/handling/decide.php";			//Decide Whether Spec. 1 or Spec. 2
/////////////////////////////////////////////////
//IP Banning:
include "networking/banning/ban_ip.php";			//Processing The Remote And Given IP For Banning
/////////////////////////////////////////////////
//You Came Back Too Early:
include "tracking/track.php";						//Tracking The Client Hits
/////////////////////////////////////////////////
//Header Group:
require "networking/headers.php";					//The Needed HTTP Headers
/////////////////////////////////////////////////
//"Housekeeping" For The Listings:
require "networking/handling/housekeeping.php";		//Managing The Listings (Lists Rebuilding Script)
/////////////////////////////////////////////////
//The Cache's HELLO:
require "networking/handling/pong.php";				//Send a PONG-Type Response
/////////////////////////////////////////////////
//Gnutella Web Cache Specification #2:
require "networking/handling/spec2/act.php";		//Spec. 2 Processing
/////////////////////////////////////////////////
//Gnutella Web Cache Specification #1:
require "networking/handling/spec1/act.php";		//Spec. 1 Processing
/////////////////////////////////////////////////
//Web Front:
include "networking/handling/web.php";				//Outputting The Web Front If No GWC-Type Variables From The URL
?>