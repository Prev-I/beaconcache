<!DOCTYPE html
PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta name="robots" content="noindex,nofollow,noarchive" />
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
		<title>Beacon Cache II Installer</title>
		<style type="text/css">
			#background {
				background-color: #FFFFFF;
			}
			#title {
				width: 95%;
				background-color: #DEDEFF;
				border-color: #FFCCCC;
				border-width: thin;
				border-style: solid;
				text-align: center;
			}
			a.title_text:link {
				color: #FF8888;
			}
			a.title_text:visited {
				color: #FF8888;
			}
			a.title_text:hover {
				color: #FF8888;
			}
			a.title_text:active {
				color: #FF8888;
			}
			.data_table {
				border-color: #000000;
				border-width: medium;
				border-style: solid;
				max-width: 90%;
				min-width: 80%;
			}
			.table_net_cell	{
				background-color: #BABABA;
				font-weight: bold;
				text-align: center;
			}
			.table_top_cell	{
				background-color: #CCCCCC;
				text-align: center;
			}
			.table_cell	{
				background-color: #DCDCDC;
				text-align: left;
			}
			.table_cell2	{
				background-color: #EDEDED;
				text-align: left;
			}
			.cell1 {
				padding-left: 5px;
				padding-right: 15px;
			}
			.cell2 {
				padding-left: 10px;
				padding-right: 10px;
			}
			.cell3 {
				padding-left: 5px;
				padding-right: 5px;
			}
			.sub_table {
				width: 100%;
			}
			.bottom_rows {
				background-color: #F1F1F1;
			}
			.no_list {
				background-color: #FFFFFF;
				text-align: center;
			}
			.colorific {
				color: #00FF00;
			}
		</style>
		<script type="text/javascript">
			function pop_to_main() {
				location.href="gwc.php";
			}
		</script>
	</head>
	<body id="background">
		<center>
			<table id="title">
				<tr>
					<td>
						<a href="http://sourceforge.net/projects/beaconcache/" class="title_text" target="_blank">Beacon Cache II Installer</a>
					</td>
				</tr>
			</table>
		</center>
		<br />
<?php
	$color_track = false;
	$settings = array(
		'STORAGE' => 'flat',				//Storage system type - either 'mysql' or 'flat' (flat is just regular .dat files). 
		'FOLDER' => 'data',				//Folder name for the GWC data.
//////If you're using SQL instead of flat-file:
		'DBA_ADDRESS' => '',				//SQL server address.
		'DBA_USERNAME' => '',			//SQL server username.
		'DBA_PASSWORD' => '',			//SQL server password.
		'DBA_NAME' => '',				//SQL server database for Beacon.
//////END SQL Settings
		'CACHE_ADDRESS' => '',			//If included,  this address will be enforced (If not, then multiple addresses of your cache are possible).
		'HOSTS_IN' => 30,				//How many hosts to store.
		'HOSTS_OUT' => 25,				//How many hosts to output.
		'URLS_IN' => 100,					//How many URLs to store.
		'URLS_OUT' => 25,				//How many URLs to output.
		'BANNED_URLS_IN' => 100,			//How many temp. banned URLs to keep track of per network.
		'ENABLE_V1' => true,				//Shall the cache accept GWC specification 1 requests?
		'ENABLE_V2' => true,				//Shall the cache accept GWC specification 2 requests?
		'SHUFFLE_HOSTS' => true,			//Shall the cache shuffle hosts on output?
		'SHUFFLE_URLS' => true,			//Shall the cache shuffle URLs on output?
		'EXPIRE_HOSTS' => 16,			//At how many hours shall a host expire?
		'EXPIRE_URLS' => 24,				//At how many hours shall a URL expire?
		'EXPIRE_BANNED_URLS' => 24,		//At how many hours shall a temp. banned URL expire?
		'DEFAULT_NET' => 'gnutella',		//The defaulting network of this cache (This really should not be changed to prevent the leakage of Gnutella onto another network).
		'FSOCKOPEN' => ((function_exists('fsockopen')) ? true : false),				//Can this cache use sockets?
		'IP_ALT_CACHES' => false,		//Shall this cache accept IP addresses as URLs?
		'NON_HTTP' => true,				//Can this cache connect on ports other than port 80 for sockets?
		'RETRY_URLS' => true,			//Can the cache retry expired URLs?
		'RETRY_BAD_URLS' => false,		//Can the cache retry expired bad URLs?
		'TIMEOUT' => 20,					//Timeout for the sockets.
		'WEB_FRONT' => true,				//Shall a web front be displayed?
		'BLOCK_NO_USER_AGENT' => true,	//Shall the cache block clients with no user agent header from updating an IP?
		'WEBFRONT_URL_ADDS' => true,		//Shall the cache accept URL adds through the web front?
		'ENABLE_STATS' => true,			//Shall the cache keep track of statistics? (*Disabling it reduces the load by a lot!*)
		'STATS_THROTTLE' => 1000,		//How many clients shall be kept track of at any one time in the stats?
		'ADD_URL_TO_SHAREAZA' => true,	//This adds the extra link to each URL to let the user have the URL auto-entered into Shareaza.
		'UPDATE_SELF_TO_REMOTE' => true,	//Shall the cache update self-url to other GWCs?
		'LOG_UPDATE_WARNINGS' => false,	//Shall the cache log update warnings generated in the update class?
		'LOG_BAN_WARNINGS' => false,		//Shall the cache log ban warnings generated in the client check class?
		'LOG_SPLIT_SIZE' => 256000,		//The size of a log file in bytes at which a new one is generated.
		'NETWORKS' => array(			//Configure here to enable certain networks to bootstrap from this cache. (**Must be lower-case!**)
			'gnutella',
			'gnutella2'
		),
		'BANNED' => array(				//Banned IPs configured here.
			'38.107.160',
			'38.107.161',
			'38.107.162',
			'38.107.163',
			'72.172.87',
			'72.172.88',
			'72.172.89',
			'72.172.90',
			'72.172.91',
			'129.47.128'
		),
		'VENDOR_CODE_BAN' => array(	//Vendor code bans configured here,
			'FOXY',		//Remove 'FOXY', when adding 'foxy' as a network...
			'MESH',
			'RAZA1'
		),
		'BANNED_URLS' => array(		//Used to ban bad URLs on a permanent basis...
			'http://gwc.nickstallman.net/beta.php',
			'http://websamba.com/doscache/',
			'http://borednow.net/gwebcache/gcache.asp',
			'http://www.engle-enterprises.com/gcache/gcache.php',
			'http://www.pietroam.net/script/gnutella/phpgnucacheII/gwcii.php',
			'http://web-1.bidz.com/3minute.html',
			'http://gwc.the4400.tv/skulls/skulls.php',
			'http://home.zk3d.com/gwebcache/gcache.php',
			'http://www.thebobclan.com/gnetcache/gnetcache.php',
			'http://server925.gisol.com/~enhance/search/files/cache/gcache.php',
			'http://www.inet-one.com/gwebcache-0.7.5/gcache.php',
			'http://60gp.ovh.net/erreur.html',
			'http://gwc.snack-donation.com/skulls.php',
			'http://invalidsubdomain.toddenrentieren.net/gcache.php',
			'http://home.no.net/dforsb/gnet/index.php',
			'http://e.sears.com/a/tA-lvD$AM$zVoAOVOWAAMHVT7Lx/sear63',
			'http://t.az.is.teh.r0x0r.gtkg.de/',
			'http://overbeer.ghostwhitecrab.de/',
			'http://gwc1.nouiz.org/servlet/GWebCache/req',
			'http://www.andi-benni-mexz-carly-pfunds-tobadill.dr.ag/',
			'http://www.melissazone.com/gwebcache/gcache.php',
			'http://www.ryannet.net/gwebcache/gcache.php',
			'http://geocities.com/prae2rian/GNUTELLA.net',
			'http://www.markus-wolf-home.de/GWebCache/gcache.php',
			'http://dr-ag-dr-ag-dr-op.dr.ag/skulls.php',
			'http://torrent.delvedown.com/cgi-bin/perlgcache.cgi',
			'http://gwc2.mycroft.at/bazooka.php',
			'http://www.gamerspage.com/lynn.asp',
			'http://www.la-forza.com/gnucache/gcache.php',
			'http://www.zadox.com/gwebcache',
			'http://www.iwolfnet.com/gcache/gcache.asp',
			'http://gwc.nickstallman.net/',
			'http://gwc1.nickstallman.net/',
			'http://gwc2.nickstallman.net/'
		),
		'USER_AGENT_BAN' => array(		//User agent bans configured here,
			'Etomi',
			'360Share',
			'Shareaza PRO',
			'Morpheus Music',
			'WinMX Mp3',
			'MP3Rocket',
			'CruX',
			'P2P Rocket',
			'Bearshare MP3',
			'Bearshare Music',
			'K-Lite Pro',
			'Fastload.TV',
			'Gnutella Turbo'
		),
		'BROWSER_DETECT' => array(		//Browser detection for IP banning configured here,
			'opera',
			'MSIE',
			'gecko',
			'windows',
			'firefox',
			'infopath',
			'mozilla'
		),
		'NET_SPEC1' => array(			//Isolate certain spec1 clients to prevent network leakage. (Client+Version=>>Network)
			'MUTE'=>'mute'					//In order for mute support to be enabled, mute needs to be added to the $NETWORKS array and BLOCK_NO_USER_AGENT edited to false (to allow updates).
		),
		'BAN_GDNA_CLONES' => array(	//Which vendor codes to block on GDNA clone-catch...
			'LIME',
			'RAZA',
			'RAZB',
			'RZCB'
		),
		'IP_EXCEPTION' => array(
			'mute'
		)
	);
	if (empty($_POST)) {
?>
		<form method="post" action="">
			<center>
				<table class="data_table">
					<tr>
						<td class="table_top_cell" colspan="2">
							Welcome! Let's begin to install Beacon Cache II!
						</td>
					</tr>
<?php
		foreach ($settings as $key=>$value) {
?>
					<tr class="table_cell<?php echo((!$color_track) ? '' : '2'); (!$color_track) ? $color_track = true : $color_track = false; ?>">
						<td class="cell1"><?php echo($key); ?></td>
						<td class="cell3"><input type="text" name="<?php echo($key); ?>" value="<?php
							if (!is_array($value)) {
								echo($value);
							}
							elseif ($key == 'NET_SPEC1') {
								$tt_try = false;
								foreach ($value as $key_=>$value_) {
									if (count($value) > 1 && $tt_try) {
										echo(',');
									}
									echo($key_.'=>'.$value_);
									$tt_try = true;
								}
							}
							else {
								echo(implode(',', $value));
							}
						?>"></td>
					</tr>
<?php
		}
?>
				</table>
			</center>
			<br />
			<center><input type="submit" value="Save Settings" /></center>
		</form>
<?php
	}
	else {
		$_POST = array_map('trim', $_POST);
?>
		<center>
			<table class="data_table">
				<tr>
					<td class="table_top_cell" colspan="2">
						Creating gwc.php...
					</td>
				</tr>
<?php
		foreach ($_POST as $key=>$value) {
?>
				<tr class="table_cell<?php echo((!$color_track) ? '' : '2'); (!$color_track) ? $color_track = true : $color_track = false; ?>">
					<td class="cell1"><?php echo($key); ?></td>
					<td class="cell3 colorific"><?php
							if (strpos($value, ',')) {	$value = explode(',', $value);	}
							if (!is_array($value)) {
								echo($value);
							}
							else {
								echo(implode(', <br />', $value));
							}
						?></td>
				</tr>
<?php
		}
		$final_data = 
	'const STORAGE = '."'".$_POST['STORAGE']."'".';				//Storage system type - either "mysql" or "flat" (flat is just regular .dat files). '."\r\n\t".
	'const FOLDER = '."'".$_POST['FOLDER']."'".';				//Folder name for the GWC data.'."\r\n//////If you're using SQL instead of flat-file:\r\n\t".
	'const DBA_ADDRESS = '."'".$_POST['DBA_ADDRESS']."'".';				//SQL server address.'."\r\n\t".
	'const DBA_USERNAME = '."'".$_POST['DBA_USERNAME']."'".';			//SQL server username.'."\r\n\t".
	'const DBA_PASSWORD = '."'".$_POST['DBA_PASSWORD']."'".';			//SQL server password.'."\r\n\t".
	'const DBA_NAME = '."'".$_POST['DBA_NAME']."'".';				//SQL server database for Beacon.'."\r\n//////END SQL Settings\r\n\t".
	'const CACHE_ADDRESS = '."'".$_POST['CACHE_ADDRESS']."'".';			//If included,  this address will be enforced (If not, then multiple addresses of your cache are possible).'."\r\n\t".
	'const HOSTS_IN = '."'".$_POST['HOSTS_IN']."'".';				//How many hosts to store.'."\r\n\t".
	'const HOSTS_OUT = '."'".$_POST['HOSTS_OUT']."'".';				//How many hosts to output.'."\r\n\t".
	'const URLS_IN = '."'".$_POST['URLS_IN']."'".';					//How many URLs to store.'."\r\n\t".
	'const URLS_OUT = '."'".$_POST['URLS_OUT']."'".';				//How many URLs to output.'."\r\n\t".
	'const BANNED_URLS_IN = '."'".$_POST['BANNED_URLS_IN']."'".';			//How many temp. banned URLs to keep track of per network.'."\r\n\t".
	'const ENABLE_V1 = '."'".$_POST['ENABLE_V1']."'".';				//Shall the cache accept GWC specification 1 requests?'."\r\n\t".
	'const ENABLE_V2 = '."'".$_POST['ENABLE_V2']."'".';				//Shall the cache accept GWC specification 2 requests?'."\r\n\t".
	'const SHUFFLE_HOSTS = '."'".$_POST['SHUFFLE_HOSTS']."'".';			//Shall the cache shuffle hosts on output?'."\r\n\t".
	'const SHUFFLE_URLS = '."'".$_POST['SHUFFLE_URLS']."'".';			//Shall the cache shuffle URLs on output?'."\r\n\t".
	'const EXPIRE_HOSTS = '."'".$_POST['EXPIRE_HOSTS']."'".';			//At how many hours shall a host expire?'."\r\n\t".
	'const EXPIRE_URLS = '."'".$_POST['EXPIRE_URLS']."'".';				//At how many hours shall a URL expire?'."\r\n\t".
	'const EXPIRE_BANNED_URLS = '."'".$_POST['EXPIRE_BANNED_URLS']."'".';		//At how many hours shall a temp. banned URL expire?'."\r\n\t".
	'const DEFAULT_NET = '."'".$_POST['DEFAULT_NET']."'".';		//The defaulting network of this cache (This really should not be changed to prevent the leakage of Gnutella onto another network).'."\r\n\t".
	'const FSOCKOPEN = '."'".$_POST['FSOCKOPEN']."'".';				//Can this cache use sockets?'."\r\n\t".
	'const IP_ALT_CACHES = '."'".$_POST['IP_ALT_CACHES']."'".';				//Shall this cache accept IP addresses as URLs?'."\r\n\t".
	'const NON_HTTP = '."'".$_POST['NON_HTTP']."'".';				//Can this cache connect on ports other than port 80 for sockets?'."\r\n\t".
	'const RETRY_URLS = '."'".$_POST['RETRY_URLS']."'".';			//Can the cache retry expired URLs?'."\r\n\t".
	'const RETRY_BAD_URLS = '."'".$_POST['RETRY_BAD_URLS']."'".';		//Can the cache retry expired bad URLs?'."\r\n\t".
	'const TIMEOUT = '."'".$_POST['TIMEOUT']."'".';					//Timeout for the sockets.'."\r\n\t".
	'const WEB_FRONT = '."'".$_POST['WEB_FRONT']."'".';				//Shall a web front be displayed?'."\r\n\t".
	'const BLOCK_NO_USER_AGENT = '."'".$_POST['BLOCK_NO_USER_AGENT']."'".';	//Shall the cache block clients with no user agent header from updating an IP?'."\r\n\t".
	'const WEBFRONT_URL_ADDS = '."'".$_POST['WEBFRONT_URL_ADDS']."'".';		//Shall the cache accept URL adds through the web front?'."\r\n\t".
	'const ENABLE_STATS = '."'".$_POST['ENABLE_STATS']."'".';			//Shall the cache keep track of statistics? (*Disabling it reduces the load by a lot!*)'."\r\n\t".
	'const STATS_THROTTLE = '."'".$_POST['STATS_THROTTLE']."'".';		//How many clients shall be kept track of at any one time in the stats?'."\r\n\t".
	'const ADD_URL_TO_SHAREAZA = '."'".$_POST['ADD_URL_TO_SHAREAZA']."'".';	//This adds the extra link to each URL to let the user have the URL auto-entered into Shareaza.'."\r\n\t".
	'const UPDATE_SELF_TO_REMOTE = '."'".$_POST['UPDATE_SELF_TO_REMOTE']."'".';	//Shall the cache update self-url to other GWCs?'."\r\n\t".
	'const LOG_UPDATE_WARNINGS = '."'".$_POST['LOG_UPDATE_WARNINGS']."'".';	//Shall the cache log update warnings generated in the update class?'."\r\n\t".
	'const LOG_BAN_WARNINGS = '."'".$_POST['LOG_BAN_WARNINGS']."'".';		//Shall the cache log ban warnings generated in the client check class?'."\r\n\t".
	'const LOG_SPLIT_SIZE = '."'".$_POST['LOG_SPLIT_SIZE']."'".';		//The size of a log file in bytes at which a new one is generated.'."\r\n\t".
	'public $NETWORKS = array(			//Configure here to enable certain networks to bootstrap from this cache. (**Must be lower-case!**)'."\r\n\t".
		((!empty($_POST['NETWORKS'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['NETWORKS']))."'" : '').
	');'."\r\n\t".
	'public $BANNED = array(				//Banned IPs configured here.'."\r\n\t".
		((!empty($_POST['BANNED'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['BANNED']))."'" : '').
	');'."\r\n\t".
	'public $VENDOR_CODE_BAN = array(	//Vendor code bans configured here,'."\r\n\t".
		((!empty($_POST['VENDOR_CODE_BAN'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['VENDOR_CODE_BAN']))."'" : '').
	');'."\r\n\t".
	'public $BANNED_URLS = array(		//Used to ban bad URLs on a permanent basis...'."\r\n\t".
		((!empty($_POST['BANNED_URLS'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['BANNED_URLS']))."'" : '').
	');'."\r\n\t".
	'public $USER_AGENT_BAN = array(		//User agent bans configured here,'."\r\n\t".
		((!empty($_POST['USER_AGENT_BAN'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['USER_AGENT_BAN']))."'" : '').
	');'."\r\n\t".
	'public $BROWSER_DETECT = array(		//Browser detection for IP banning configured here,'."\r\n\t".
		((!empty($_POST['BROWSER_DETECT'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['BROWSER_DETECT']))."'" : '').
	');'."\r\n\t".
	'public $NET_SPEC1 = array(			//Isolate certain spec1 clients to prevent network leakage. (Client+Version=>Network)'."\r\n\t".
		((!empty($_POST['NET_SPEC1'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', implode("'=>'", explode('=>', $_POST['NET_SPEC1']))))."'" : '').
	');'."\r\n\t".
	'public $BAN_GDNA_CLONES = array(	//Which vendor codes to block on GDNA clone-catch...'."\r\n\t".
		((!empty($_POST['BAN_GDNA_CLONES'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['BAN_GDNA_CLONES']))."'" : '').
	');'."\r\n\t".
	'public $IP_EXCEPTION = array(			//Which networks shall submitted IP addresses be ignored and replaced by server-detected IP addresses?'."\r\n\t".
		((!empty($_POST['IP_EXCEPTION'])) ? "\t'".implode("',\r\n\t\t'", explode( ',', $_POST['IP_EXCEPTION']))."'" : '').
	');';
?>
			</table>
		</center>
		<script type="text/javascript">
<?php
		if (file_exists('part.txt')) {
			$data = '<?php'."\r\n".'class settings {'."\r\n\t"."const CACHE_NAME = 'Beacon Cache II';"."\r\n\t"."const CACHE_VERSION = '0.2.0 Beta';"."\r\n\t"."const CACHE_VENDOR = 'BCII';"."\r\n\t".'/////////////////////////////////////////////BEGIN Settings'."\r\n\t";
			$data .= $final_data;
			$data .= file_get_contents('part.txt');
			$file = fopen('gwc.php', 'wb');
			fwrite($file, $data);
			fclose($file);
			unlink('part.txt');
?>
			alert("Please delete this file, thank you.");
<?php
		}
		else {
?>
			alert("The installer has already been run!");
<?php
		}
?>
			var t=setTimeout("pop_to_main()", 5000);
		</script>
<?php
	}
?>
	</body>
</html>