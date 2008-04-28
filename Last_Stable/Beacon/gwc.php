<?php
//##########################
//Beacon Cache
//Copyright 2008 - The Beacon Cache Development Team 
//- Grant Galitz (Coolg1026)(Project Admin)
//- Will Erwin (Werwin)(Code Consistency Checker / Code Reviewer)
//Tested on PHP 5.2.5
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
////////////////////////////Cache Name And Version
define("CACHE_NAME",	"Beacon Cache");			//The name of this cache.
define("CACHE_VERSION",	"0.2.0.2");					//Version number of this cache.
define("CACHE_BUILD",	"");						//Is this cache alpha or beta?
define("CACHE_FULL",	CACHE_NAME." ".CACHE_VERSION."".CACHE_BUILD);	//Name And Version Number Combined
$this_cache = CACHE_NAME;							//Just The Name
$just_cache_vs = CACHE_VERSION;						//Just The Version
$cache_ver = CACHE_FULL;							//Name And Version Number
$very_short_name = "BCON";							//Vendor Code For This Cache
/////////////////////////////////////////////////
//Settings...
require "setup/config/settings.php";				//Settings Script
/////////////////////////////////////////////////
//Beginning Session:
require "networking/begin_session.php";				//Blocking Other Process Threads
/////////////////////////////////////////////////
//Start-Up
require "networking/start.php";						//Beginning Processing
/////////////////////////////////////////////////
//Grabbing URL Variables
require "networking/handling/universal_vars.php";	//Script That Inputs Variables From The Client By URL variable "Grab"
/////////////////////////////////////////////////
//Functions For Responding To Spec. Outputs
require "networking/handling/spec1/respond.php";	//Ping - Pong Response Resources Script for GWebCache Spec. 1
require "networking/handling/spec2/respond.php";	//Ping - Pong Response Resources Script for GWebCache Spec. 2
require "networking/handling/write.php";			//Writing-To-File Resources Script
/////////////////////////////////////////////////
///Get Which Network To Serve.
$which_gnutella = var_net();						//Spec. 2 Variable!
/////////////////////////////////////////////////
//Stats
include "tracking/stats.php";						//Counting Stats
/////////////////////////////////////////////////
//Decides whether Spec. 1 OR Spec. 2 to communicate with.
require "networking/handling/decide.php";			//Decide Whether Spec. 1 or Spec. 2
/////////////////////////////////////////////////
//Header Group
require "networking/headers.php";					//The Needed HTTP Headers
/////////////////////////////////////////////////
//You Came Back Too Early
include "tracking/track.php";						//Tracking The Client Hits
/////////////////////////////////////////////////
//Given IP Banning
include "networking/banning/ban_ip.php";			//Processing The Given IP
/////////////////////////////////////////////////
//"Housekeeping" For The Listings :P
require "networking/handling/housekeeping.php";		//Managing The Listings
/////////////////////////////////////////////////
//The Cache's HELLO. :P
require "networking/handling/pong.php";				//Decide type and send a PONG
//#################################################################################
///Specification Processing:
//#################################################################################
//Gnutella Web Cache Specification #2
require "networking/handling/spec2/act.php";		//Spec. 2 Processing
//Gnutella Web Cache Specification #1
require "networking/handling/spec1/act.php";		//Spec. 1 Processing
/////////////////////////////////////////////////
//Web Front:
include "networking/handling/web.php";				//Sending The Web Front If No Variables Accepted From The URL
/////////////////////////////////////////////////
//Ending Session:
require "networking/end_session.php";				//Allowing The Next Thread To Continue...
?>