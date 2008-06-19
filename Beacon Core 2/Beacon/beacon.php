<?php
//##########################
//Beacon Cache Core 2
//Copyright 2008 - The Beacon Cache Development Team 
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
class gwcRun {
	//Initializing Core Variables
	public $url;
	public $ip;
	public $url1;			//Spec. 1
	public $ip1;			//Spec. 1
	public $ping;
	public $statfile;
	//Initializing Client Variables
	public $client;
	public $version;
	//Initializing Core Specification 2 Variables
	public $update;
	public $net;
	public $get;
	//Initializing 'Extra' Specification 2 Variables
	public $cluster;
	public $leaves;
	public $multi;
	//Initializing Core Specification 1 Variables
	public $hostfile;
	public $urlfile;
	//Initializing 'Extra' Specification 1 Variables
	public $bfile;
	public $gwcs;			//Really Draft Spec. 3
	//Initializing Cross GWC Variables
	public $cache;
	public $support;
	public $info;
	//Initializing Other Variables
	public $remote_ip;
	public $self_url;
	//Initializng Internal Variables
	protected $spec;
	protected $bad_get;
}
////////////Grabbing the 'GET' variables
//url
if(isset($_GET['url']) == true) {
	$get_url = $_GET['url'];
	$gwcRun->$url = $get_url;
}
else {
	$gwcRun->$url = false;
}
//url1
if(isset($_GET['url1']) == true) {
	$get_url1 = $_GET['url1'];
	$gwcRun->$url1 = $get_url1;
}
else {
	$gwcRun->$url1 = false;
}
//ip
if(isset($_GET['ip']) == true) {
	$get_ip = $_GET['ip'];
	$gwcRun->$ip = $get_ip;
}
else {
	$gwcRun->$ip = false;
}
//ip1
if(isset($_GET['ip1']) == true) {
	$get_ip1 = $_GET['ip1'];
	$gwcRun->$ip1 = $get_ip1;
}
else {
	$gwcRun->$ip1 = false;
}

//ping
if(isset($_GET['ping']) == true) {
	$get_ping = $_GET['ping'];
	$gwcRun->$ping = $get_ping;
}
else {
	$gwcRun->$ping = false;
}
//statfile
if(isset($_GET['statfile']) == true) {
	$get_statfile = $_GET['statfile'];
	$gwcRun->$statfile = $get_statfile;
}
else {
	$gwcRun->$statfile = false;
}
//client
if(isset($_GET['client']) == true) {
	$get_client = $_GET['client'];
	$gwcRun->$client = $get_client;
}
else {
	$gwcRun->$client = false;
}
//version
if(isset($_GET['version']) == true) {
	$get_version = $_GET['version'];
	$gwcRun->$version = $get_version;
}
else {
	$gwcRun->$version = false;
}
?>