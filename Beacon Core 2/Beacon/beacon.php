<?php
//##########################
//Beacon Cache Core 2
//Copyright 2008 - The Beacon Cache Development Team 
//Run this script at your own risk! xD
//##########################
/////////////////////////////////////////////////
#GWC Main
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
	protected $warning_give = false;
	protected $error_give = false;
	//
	protected function blockrun() {
		if($this->$warning_give == true) {
			if($this->$spec == "1") {
				die("WARNING: Invalid Format");
			}
			elseif($this->$spec == "2") {
				die("i|warning|format|bad");
			}
		}
		if($this->$error_give == true) {
			if($this->$spec == "1") {
				die("WARNING: Invalid Format");
			}
			elseif($this->$spec == "2") {
				die("i|warning|format|bad");
			}
		}
	}
	//##########CONTRUCT 
	__contruct( ) {
		////////////Grabbing the SERVER variables
		//Remote IP
		if(isset($_SERVER['REMOTE_ADDR']) == true) {
			$get_remote_ip = $_SERVER['REMOTE_ADDR'];
			$gwcRun->$remote_ip = $get_remote_ip;
		}
		else {
			$gwcRun->$ = false;
		}
		////////////Grabbing the GET variables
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
		//update
		if(isset($_GET['update']) == true) {
			$get_update = $_GET['update'];
			$gwcRun->$update = $get_update;
		}
		else {
			$gwcRun->$update = false;
		}
		//net
		if(isset($_GET['net']) == true) {
			$get_net = $_GET['net'];
			$gwcRun->$net = $get_net;
		}
		else {
			$gwcRun->$net = false;
		}
		//get
		if(isset($_GET['get']) == true) {
			$get_get = $_GET['get'];
			$gwcRun->$get = $get_get;
		}
		else {
			$gwcRun->$get = false;
		}
		//cluster
		if(isset($_GET['cluster']) == true) {
			$get_cluster = $_GET['cluster'];
			$gwcRun->$cluster = $get_cluster;
		}
		else {
			$gwcRun->$cluster = false;
		}
		//leaves
		if(isset($_GET['x_leaves']) == true) {
			$get_leaves = $_GET['x_leaves'];
			$gwcRun->$leaves = $get_leaves;
		}
		else {
			$gwcRun->$leaves = false;
		}
		//multi
		if(isset($_GET['multi']) == true) {
			$get_multi = $_GET['multi'];
			$gwcRun->$multi = $get_multi;
		}
		else {
			$gwcRun->$multi = false;
		}
		//hostfile
		if(isset($_GET['hostfile']) == true) {
			$get_hostfile = $_GET['hostfile'];
			$gwcRun->$hostfile = $get_hostfile;
		}
		else {
			$gwcRun->$hostfile = false;
		}
		//urlfile
		if(isset($_GET['urlfile']) == true) {
			$get_urlfile = $_GET['urlfile'];
			$gwcRun->$urlfile = $get_urlfile;
		}
		else {
			$gwcRun->$urlfile = false;
		}
		//bfile
		if(isset($_GET['bfile']) == true) {
			$get_bfile = $_GET['bfile'];
			$gwcRun->$bfile = $get_bfile;
		}
		else {
			$gwcRun->$bfile = false;
		}
		//gwcs
		if(isset($_GET['gwcs']) == true) {
			$get_gwcs = $_GET['gwcs'];
			$gwcRun->$gwcs = $get_gwcs;
		}
		else {
			$gwcRun->$gwcs = false;
		}
		//cache
		if(isset($_GET['cache']) == true) {
			$get_cache = $_GET['cache'];
			$gwcRun->$cache = $get_cache;
		}
		else {
			$gwcRun->$cache = false;
		}
		//support
		if(isset($_GET['support']) == true) {
			$get_support = $_GET['support'];
			$gwcRun->$support = $get_support;
		}
		else {
			$gwcRun->$support = false;
		}
		//info
		if(isset($_GET['info']) == true) {
			$get_info = $_GET['info'];
			$gwcRun->$info = $get_;
		}
		else {
			$gwcRun->$info = false;
		}
	}
}
class bockrun extends gwcRun (
)
class stats extends gwcRun {
}
?>