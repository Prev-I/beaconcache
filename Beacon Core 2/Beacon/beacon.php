<?php
//##########################
//Beacon Cache Core 2
//Copyright 2008 - The Beacon Cache Development Team 
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
class gwcRun {
	//Initializing Core Variables
	public $given_url;
	public $given_ip;
	public $given_url1;		//Spec. 1
	public $given_ip1;		//Spec. 1
	public $ping;
	public $statfile;
	//Initializing Client Variables
	public $client;
	public $version;
	//Initializing Core Specification 2 Variables
	public $given_update;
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
	//Initializng Internal Variables
	protected $spec;
	protected $bad_get;
}
////////////Grabbing the 'GET' variables
if(isset($_GET['url']) == true) {
	$gwcRun->$given_url = $get_url;
}
else {
	$gwcRun->$given_url = false;
}
?>