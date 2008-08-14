<?php
////Writing The Stats
//Writing the update time stamp:
function stats_write_update() {
	if(file_exists("info/statistics/updates_hour.dat") == false) {
		$stats1 = fopen("info/statistics/updates_hour.dat", "x");
		flock($stats1, LOCK_EX);
		flock($stats1, LOCK_UN);
		fclose($stats1);
	}
	$stats_aa = time();
	$stats_1 = fopen("info/statistics/updates_hour.dat", "a");
	flock($stats_1, LOCK_EX);
	fwrite($stats_1, $stats_aa."\r\n");
	flock($stats_1, LOCK_UN);
	fclose($stats_1);
}
//Writing the number of requests total and per-hour:
function stats_write_request() {
	if(file_exists("info/statistics/requests_total.dat") == false) {
		$stats2 = fopen("info/statistics/requests_total.dat", "x");
		flock($stats2, LOCK_EX);
		flock($stats2, LOCK_UN);
		fclose($stats2);
	}
	$stats_2 = fopen("info/statistics/requests_total.dat", "r+");
	flock($stats_2, LOCK_EX);
	$stats2_counter_first = file("info/statistics/requests_total.dat");
	ftruncate($stats_2, 0);
	$stats2_counter_result = $stats2_counter_first[0] + 1;
	fwrite($stats_2, $stats2_counter_result);
	flock($stats_2, LOCK_UN);
	fclose($stats_2);
	if(file_exists("info/statistics/requests_hour.dat") == false) {
		$stats3 = fopen("info/statistics/requests_hour.dat", "x");
		flock($stats3, LOCK_EX);
		flock($stats3, LOCK_UN);
		fclose($stats3);
	}
	$stats_ab = time();
	$stats_3 = fopen("info/statistics/requests_hour.dat", "a");
	flock($stats_3, LOCK_EX);
	fwrite($stats_3, $stats_ab."\r\n");
	flock($stats_3, LOCK_UN);
	fclose($stats_3);
}
function stats_write_extended() {
	if(file_exists("info/statistics/extended_total.dat") == false) {
		$stats2 = fopen("info/statistics/extended_total.dat", "x");
		flock($stats2, LOCK_EX);
		flock($stats2, LOCK_UN);
		fclose($stats2);
	}
	$stats_2 = fopen("info/statistics/extended_total.dat", "r+");
	flock($stats_2, LOCK_EX);
	$stats2_counter_first = file("info/statistics/extended_total.dat");
	ftruncate($stats_2, 0);
	$stats2_counter_result = $stats2_counter_first[0] + 1;
	fwrite($stats_2, $stats2_counter_result);
	flock($stats_2, LOCK_UN);
	fclose($stats_2);
}
//Writing the number of specs. requested each:
function write_spec($speccer) {
	if ($speccer == "1") {
		if(file_exists("info/statistics/spec1.dat") == false) {
			$fgffdgk = fopen("info/statistics/spec1.dat", "x");
			flock($fgffdgk, LOCK_EX);
			flock($fgffdgk, LOCK_UN);
			fclose($fgffdgk);
		}
		$stats_speccer1 = fopen("info/statistics/spec1.dat", "r+");
		flock($stats_speccer1, LOCK_EX);
		$speccer1_read = file("info/statistics/spec1.dat");
		ftruncate($stats_speccer1, 0);
		$speccer1_final = $speccer1_read[0] + 1;
		fwrite($stats_speccer1, $speccer1_final);
		flock($stats_speccer1, LOCK_UN);
		fclose($stats_speccer1);
	}
	if ($speccer == "2") {
		if(file_exists("info/statistics/spec2.dat") == false) {
			$confirmok = fopen("info/statistics/spec2.dat", "x");
			flock($confirmok, LOCK_EX);
			flock($confirmok, LOCK_UN);
			fclose($confirmok);
		}
		$stats_speccer2 = fopen("info/statistics/spec2.dat", "r+");
		flock($stats_speccer2, LOCK_EX);
		$speccer2_read = file("info/statistics/spec2.dat");
		ftruncate($stats_speccer2, 0);
		$speccer2_final = $speccer2_read[0] + 1;
		fwrite($stats_speccer2, $speccer2_final);
		flock($stats_speccer2, LOCK_UN);
		fclose($stats_speccer2);
	}
}
//Saving network name
function save_net_hits($network) {
	if ($network == false) {
		$network = 'gnutella';
	}
	$network = trim($network);
	if (file_exists('info/statistics/network_req_'.$network.'.dat') == false) {
		$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'x');
		flock($stats_net, LOCK_EX);
		flock($stats_net, LOCK_UN);
		fclose($stats_net);
	}
	$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'r+');
	flock($stats_net, LOCK_EX);
	$network_counts = file('info/statistics/network_req_'.$network.'.dat');
	$network_counted = $network_counts[0] + 1;
	ftruncate($stats_net, 0);
	fwrite($stats_net, $network_counted);
	flock($stats_net, LOCK_UN);
	fclose($stats_net);
}
//Saving client name and version:
function save_client($client, $version) {
	if ($version == false || $version == null) {
		$version = "none";
	}
	if (file_exists("info/statistics/client_req.dat") == false) {
		$stats_cli = fopen("info/statistics/client_req.dat", "x");
		flock($stats_cli, LOCK_EX);
		flock($stats_cli, LOCK_UN);
		fclose($stats_cli);
	}
	$cli_sv = fopen("info/statistics/client_req.dat", "a");
	flock($cli_sv, LOCK_EX);
	fwrite($cli_sv, $client."|".$version."\r\n");
	flock($cli_sv, LOCK_UN);
	fclose($cli_sv);
}
//Writing the number of warnings:
function save_warning() {
	if(file_exists("info/statistics/warnings.dat") == false) {
		$stats_w = fopen("info/statistics/warnings.dat", "x");
		flock($stats_w, LOCK_EX);
		flock($stats_w, LOCK_UN);
		fclose($stats_w);
	}
	$w_sv = fopen("info/statistics/warnings.dat", "r+");
	flock($w_sv, LOCK_EX);
	$za = file("info/statistics/warnings.dat");
	ftruncate($w_sv, 0);
	$val_w = $za[0] + 1;
	fwrite($w_sv, $val_w."\r\n");
	flock($w_sv, LOCK_UN);
	fclose($w_sv);
}
//Writing the number of poisionings:
function write_poison() {
	if(file_exists("info/statistics/poison.dat") == false) {
		$stats_w = fopen("info/statistics/poison.dat", "x");
		flock($stats_w, LOCK_EX);
		flock($stats_w, LOCK_UN);
		fclose($stats_w);
	}
	$w_sv = fopen("info/statistics/poison.dat", "r+");
	flock($w_sv, LOCK_EX);
	$za = file("info/statistics/poison.dat");
	ftruncate($w_sv, 0);
	$val_w = $za[0] + 1;
	fwrite($w_sv, $val_w."\r\n");
	flock($w_sv, LOCK_UN);
	fclose($w_sv);
}
//Reading network name
function read_net_hits($network) {
	if ($network == false) {
		$network = 'gnutella';
	}
	$network = trim($network);
	if (file_exists('info/statistics/network_req_'.$network.'.dat') == false) {
		$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'x');
		flock($stats_net, LOCK_EX);
		flock($stats_net, LOCK_UN);
		fclose($stats_net);
	}
	$stats_net = fopen('info/statistics/network_req_'.$network.'.dat', 'r+');
	flock($stats_net, LOCK_EX);
	$network_counts = file('info/statistics/network_req_'.$network.'.dat');
	flock($stats_net, LOCK_UN);
	fclose($stats_net);
	return $network_counts[0];
}
////Reading The Stats
//Read-out the number of requests an hour:
function stats_hour() {
	if(file_exists("info/statistics/requests_hour.dat") == false) {
		$stats_qq = fopen("info/statistics/requests_hour.dat", "x");
		flock($stats_qq, LOCK_EX);
		flock($stats_qq, LOCK_UN);
		fclose($stats_qq);
	}
	///////////////Managing the requests tracking:
	$stats_real_time = time();
	$req_hold_gr = fopen("info/statistics/requests_hour.dat", "r+");
	flock($req_hold_gr, LOCK_EX);
	$stats_reading_hour1 = file("info/statistics/requests_hour.dat");
	flock($req_hold_gr, LOCK_UN);
	fclose($req_hold_gr);
	$subtract_hours1 = 0;
	foreach ($stats_reading_hour1 as $time_stats) {
		$full_time_alloc = $stats_real_time - $time_stats;
		if ($full_time_alloc > 3600) {
			$subtract_hours1++;
		}
	}
	if ($subtract_hours1 == true) {
		$req_hold_ee = fopen("info/statistics/requests_hour.dat", "r+");
		flock($req_hold_ee, LOCK_EX);
		$subtr_req_hours = count($stats_reading_hour1);
		if ($subtract_hours1 > 0) {
			ftruncate($req_hold_ee, 0);
			for ($xasa = $subtract_hours1; $xasa <= $subtr_req_hours; $xasa++) {
				fwrite($req_hold_ee, $stats_reading_hour1[$xasa]);
			}
		}
		flock($req_hold_ee, LOCK_UN);
		fclose($req_hold_ee);
	}
	///////////////Reading:
	$w_satapa_q = fopen("info/statistics/requests_hour.dat", "r+");
	flock($w_satapa_q, LOCK_EX);
	$stats_real_time = time();
	$stats_reading_hour = file("info/statistics/requests_hour.dat");
	flock($w_satapa_q, LOCK_UN);
	fclose($w_satapa_q);
	foreach ($stats_reading_hour as $time_stats) {
		$full_time_alloc = $stats_real_time - $time_stats;
		if ($full_time_alloc <= 3600) {
			$stats_return_hour++;
		}
	}
	return $stats_return_hour;
}
//Read-out the number of updates an hour:
function stats_update() {
	if(file_exists("info/statistics/updates_hour.dat") == false) {
		$stats_pp = fopen("info/statistics/updates_hour.dat", "x");
		flock($stats_pp, LOCK_EX);
		flock($stats_pp, LOCK_UN);
		fclose($stats_pp);
	}
	///////////////Managing the Updates an hour tracking:
	$stats_real_time1 = time();
	$req_hold_ga = fopen("info/statistics/updates_hour.dat", "r+");
	flock($req_hold_ga, LOCK_EX);
	$stats_reading_hour3 = file("info/statistics/updates_hour.dat");
	flock($req_hold_ga, LOCK_UN);
	fclose($req_hold_ga);
	$subtract_hours1 = 0;
	foreach ($stats_reading_hour3 as $time_stats1) {
		$full_time_alloc = $stats_real_time1 - $time_stats1;
		if ($full_time_alloc > 3600) {
			$subtract_hours2++;
		}
	}
	if ($subtract_hours2 == true) {
		$req_hold_ee2 = fopen("info/statistics/updates_hour.dat", "r+");
		flock($req_hold_ee2, LOCK_EX);
		$subtr_req_hours2 = count($stats_reading_hour3);
		if ($subtract_hours2 > 0) {
			ftruncate($req_hold_ee2, 0);
			for ($xasa2 = $subtract_hours2; $xasa2 <= $subtr_req_hours2; $xasa2++) {
				fwrite($req_hold_ee2, $stats_reading_hour3[$xasa2]);
			}
		}
		flock($req_hold_ee2, LOCK_UN);
		fclose($req_hold_ee2);
	}
	///////////////Reading:
	$w_satapa_q = fopen("info/statistics/updates_hour.dat", "r+");
	flock($w_satapa_q, LOCK_EX);
	$stats_real_time = time();
	$stats_reading_update = file("info/statistics/updates_hour.dat");
	flock($w_satapa_q, LOCK_UN);
	fclose($w_satapa_q);
	foreach ($stats_reading_update as $time_stats2) {
		$full_time_alloc2 = $stats_real_time - $time_stats2;
		if ($full_time_alloc2 <= 3600) {
			$stats_return_update++;
		}
	}
	return $stats_return_update;
}
//Read-out the clients detected:
function read_clients($throttle) {
	if(file_exists("info/statistics/client_req.dat") == false) {
		$stahkhjja = fopen("info/statistics/client_req.dat", "x");
		flock($stahkhjja, LOCK_EX);
		flock($stahkhjja, LOCK_UN);
		fclose($stahkhjja);
	}
	///////////////Managing the Client Info Tracking:
	$req_hold_gf = fopen("info/statistics/client_req.dat", "r+");
	flock($req_hold_gf, LOCK_EX);
	$stats_reading_cli = file("info/statistics/client_req.dat");
	$cli_counterosoa = count($stats_reading_cli);
	if ($cli_counterosoa > $throttle && $cli_counterosoa == true) {
		$throttle_keeper = $cli_counterosoa - $throttle;
		ftruncate($req_hold_gf, 0);
		for ($xasa3 = $throttle_keeper; $xasa3 < $cli_counterosoa; $xasa3++) {
			fwrite($req_hold_gf, $stats_reading_cli[$xasa3]);
		}
	}
	flock($req_hold_gf, LOCK_UN);
	fclose($req_hold_gf);
	///////////////Reading:
	$w_satapa_q = fopen("info/statistics/client_req.dat", "r+");
	flock($w_satapa_q, LOCK_EX);
	$all_clients = file("info/statistics/client_req.dat");
	flock($w_satapa_q, LOCK_UN);
	fclose($w_satapa_q);
	$cli_counter = count($all_clients);
	while($cli_counter >= 0) {
		list($cl_[$cli_counter], $ver[$cli_counter]) = explode("|", $all_clients[$cli_counter]);
		$cli_counter--;
	}
	//Initializing Some Variables:
	$lime = 0;
	$bear = 0;
	$raza = 0;
	$razb = 0;
	$rzcb = 0;
	$dnli = 0;
	$snow = 0;
	$mrph = 0;
	$coco = 0;
	$phex = 0;
	$mesh = 0;
	$gold = 0;
	$mldk = 0;
	$mute = 0;
	$mtll = 0;
	$gift = 0;
	$qtel = 0;
	$gnuc = 0;
	$gnut = 0;
	$gdna = 0;
	$agio = 0;
	$iswi = 0;
	$acql = 0;
	$acqx = 0;
	$gtkg = 0;
	$tfls = 0;
	$kiwi = 0;
	$swap = 0;
	$mnap = 0;
	$jtel = 0;
	$gnzl = 0;
	$nova = 0;
	$test = 0;
	$pgdb = 0;
	$bcon = 0;
	$url_submit = 0;
	$unknown = 0;
	$wurm = 0;
	$total = 0;
	$pocketg2 = 0;
	$clientlist = null;
	if (empty($all_clients) != true) {
	//Skimming For Client Name:
		foreach ($cl_ as $clier) {
			$clier = substr($clier , 0, 4);
			switch($clier) {
				case "LIME": {
					$lime++;
					$total++;
					break;
				}
				case "BEAR": {
					$bear++;
					$total++;
					break;
				}
				case "RAZA": {
					$raza++;
					$total++;
					break;
				}
				case "RAZB": {
					$razb++;
					$total++;
					break;
				}
				case "RZCB": {
					$rzcb++;
					$total++;
					break;
				}
				case "DNLI": {
					$dnli++;
					$total++;
					break;
				}
				case "SNOW": {
					$snow++;
					$total++;
					break;
				}
				case "MMMM": {
					$mrph++;
					$total++;
					break;
				}
				case "MRPH": {
					$mrph++;
					$total++;
					break;
				}
				case "COCO": {
					$coco++;
					$total++;
					break;
				}
				case "PHEX": {
					$phex++;
					$total++;
					break;
				}
				case "MESH": {
					$mesh++;
					$total++;
					break;
				}
				case "GOLD": {
					$gold++;
					$total++;
					break;
				}
				case "MLDK": {
					$mldk++;
					$total++;
					break;
				}
				case "MUTE": {
					$mute++;
					$total++;
					break;
				}
				case "MTLL": {
					$mtll++;
					$total++;
					break;
				}
				case "GIFT": {
					$gift++;
					$total++;
					break;
				}
				case "QTEL": {
					$qtel++;
					$total++;
					break;
				}
				case "GNUC": {
					$gnuc++;
					$total++;
					break;
				}
				case "GNUT": {
					$gnut++;
					$total++;
					break;
				}
				case "GDNA": {
					$gdna++;
					$total++;
					break;
				}
				case "AGIO": {
					$agio++;
					$total++;
					break;
				}
				case "iswi": {
					$iswi++;
					$total++;
					break;
				}
				case "ACQL": {
					$acql++;
					$total++;
					break;
				}
				case "ACQX": {
					$acql++;
					$total++;
					break;
				}
				case "GTKG": {
					$gtkg++;
					$total++;
					break;
				}
				case "TFLS": {
					$tfls++;
					$total++;
					break;
				}
				/*case "AMUS": {
					$amus++;
					$total++;
					break;
				}
				case "FNET": {
					$fnet++;
					$total++;
					break;
				}*/
				case "KIWI": {
					$kiwi++;
					$total++;
					break;
				}
				case "SWAP": {
					$swap++;
					$total++;
					break;
				}
				case "MNAP": {
					$mnap++;
					$total++;
					break;
				}
				case "JTEL": {
					$jtel++;
					$total++;
					break;
				}
				case "GNZL": {
					$gnzl++;
					$total++;
					break;
				}
				case "NOVA": {
					$nova++;
					$total++;
					break;
				}
				case "PNTH": {
					$pnth++;
					$total++;
					break;
				}
				case "RAZL": {
					$razl++;
					$total++;
					break;
				}
				case "FLOX": {
					$flox++;
					$total++;
					break;
				}
				/*case "AP2P": {
					$ap2p++;
					$total++;
					break;
				}*/
				case "PGII": {
					$pocketg2++;
					$total++;
					break;
				}
				case "GCII": {	//PHPGnuCacheII GWC
					$test++;
					$total++;
					break;
				}
				case "CHTC": {	//CheaterCache GWC
					$test++;
					$total++;
					break;
				}
				case "TEST": {	//Other GWCs
					$test++;
					$total++;
					break;
				}
				case "SKLL": {	//Skulls GWC
					$test++;
					$total++;
					break;
				}
				case "BAZK": {	//Bazooka GWC
					$test++;
					$total++;
					break;
				}
				case "CANN": {	//Skulls clone...
					$test++;
					$total++;
					break;
				}
				case "JGWC": {	//Jumswebcache
					$test++;
					$total++;
					break;
				}
				case "PGDB": {	//Just in case the format is changed for the scanner :D
					$pgdb++;
					$total++;
					break;
				}
				case "WURM": {	//Kevogod's GWC Scanner
					$wurm++;
					$total++;
					break;
				}
				case "BCON": {	//Beacon Cache GWC Self-Input
					$url_submit++;
					$total++;
					break;
				}
				/*case "AENE": {	//Aenea G2 Hub Scanner
					$aene++;
					$total++;
					break;
				}*/
				case " ": {
					break;
				}
				case "\r\n": {
					break;
				}
				case "": {
					break;
				}
				case null: {
					break;
				}
				default: {
					$client_store[] = $clier;
					$unknown++;
					$total++;
				}
			}
		}
	}
	//Skimming For GWC Scanner and Beacon Cache within the TEST name:
	if (empty($all_clients) != true) {
		foreach ($ver as $veriois) {
			$veriois = substr($veriois , 0, 4);
			if ($veriois == "PGDB") {
				$pgdb++;
			}
			if ($veriois == "BCON") {
				$bcon++;
			}
		}
	}
	$test = $test - $pgdb;			//Because the scanner is seen as a GWCache too.
	$test = $test - $bcon;			//Because Beacon Cache pings differently than its self-input.
	$mute = $mtll + $mute;			//Mutella Vendor Code Combine...
	//Client Unique Requests Output Combine:
	if ($total > 0) {
		$clientlist .= "<tr><td bgcolor=\"#AFAFCC\"><b>Total:</b></td><td bgcolor=\"#ECECEC\"> ".$total."</td></tr>\r\n";
	}
	else {
		$clientlist .= "<tr><td align=\"center\" colspan=\"2\" bgcolor=\"#AFAFCC\"><b>None</b></td></tr>\r\n";
	}
	if ($lime > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.limewire.com/\">Limewire</a>:</td><td bgcolor=\"#ECECEC\"> ".$lime."</td></tr>\r\n";
	}
	if ($bear > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://en.wikipedia.org/wiki/BearShare\">Bearshare</a>:</td><td bgcolor=\"#ECECEC\"> ".$bear."</td></tr>\r\n";
	}
	if ($raza > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareaza.sourceforge.net/\">Shareaza</a>:</td><td bgcolor=\"#ECECEC\"> ".$raza."</td></tr>\r\n";
	}
	if ($razb > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareaza.sourceforge.net/\">Shareaza Beta</a>:</td><td bgcolor=\"#ECECEC\"> ".$razb."</td></tr>\r\n";
	}
	if ($rzcb > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://shareazaplus.sourceforge.net/\">ShareazaPlus</a>:</td><td bgcolor=\"#ECECEC\"> ".$rzcb."</td></tr>\r\n";
	}
	if ($razl > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">ShareazaLite:</td><td bgcolor=\"#ECECEC\"> ".$razl."</td></tr>\r\n";
	}
	if ($flox > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/flox/\">Flox</a>:</td><td bgcolor=\"#ECECEC\"> ".$flox."</td></tr>\r\n";
	}
	if ($dnli > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://dianlei.com/\">Dianlei</a>:</td><td bgcolor=\"#ECECEC\"> ".$dnli."</td></tr>\r\n";
	}
	if ($snow > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.frostwire.com/\">FrostWire</a>:</td><td bgcolor=\"#ECECEC\"> ".$snow."</td></tr>\r\n";
	}
	if ($mrph > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.morpheus.com/\">Morpheus</a>:</td><td bgcolor=\"#ECECEC\"> ".$mrph."</td></tr>\r\n";
	}
	if ($coco > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.alpha-programming.co.uk/software/cocognut/\">CocoGnut</a>:</td><td bgcolor=\"#ECECEC\"> ".$coco."</td></tr>\r\n";
	}
	if ($gold > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.aresgold.com/\">Ares Gold</a>:</td><td bgcolor=\"#ECECEC\"> ".$gold."</td></tr>\r\n";
	}
	if ($phex > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.phex.org/mambo/\">Phex</a>:</td><td bgcolor=\"#ECECEC\"> ".$phex."</td></tr>\r\n";
	}
	if ($mesh > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://en.wikipedia.org/wiki/IMesh\">iMesh</a>:</td><td bgcolor=\"#ECECEC\"> ".$mesh."</td></tr>\r\n";
	}
	if ($mldk > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mldonkey.sourceforge.net/Main_Page\">MLDonkey</a>:</td><td bgcolor=\"#ECECEC\"> ".$mldk."</td></tr>\r\n";
	}
	if ($gift > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/gift/\">giFT</a>:</td><td bgcolor=\"#ECECEC\"> ".$gift."</td></tr>\r\n";
	}
	if ($kiwi > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.kiwialpha.com/\">Kiwi Alpha</a>:</td><td bgcolor=\"#ECECEC\"> ".$kiwi."</td></tr>\r\n";
	}
	if ($swap > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.revolutionarystuff.com/swapper/\">Swapper</a>:</td><td bgcolor=\"#ECECEC\"> ".$swap."</td></tr>\r\n";
	}
	if ($mnap > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mynapster.sourceforge.net/\">MyNapster</a>:</td><td bgcolor=\"#ECECEC\"> ".$mnap."</td></tr>\r\n";
	}
	if ($mute > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://mutella.sourceforge.net/\">Mutella</a>:</td><td bgcolor=\"#ECECEC\"> ".$mute."</td></tr>\r\n";
	}
	if ($qtel > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://qtella.sourceforge.net/\">Qtella</a>:</td><td bgcolor=\"#ECECEC\"> ".$qtel."</td></tr>\r\n";
	}
	if ($gnuc > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.gnucleus.com/Gnucleus/\">Gnucleus</a>:</td><td bgcolor=\"#ECECEC\"> ".$gnuc."</td></tr>\r\n";
	}
	if ($gnut > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.mrob.com/gnut/\">Gnut</a>:</td><td bgcolor=\"#ECECEC\"> ".$gnut."</td></tr>\r\n";
	}
	if ($gdna > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.gnucleus.com/GnucDNA/\">GnucDNA</a>:</td><td bgcolor=\"#ECECEC\"> ".$gdna."</td></tr>\r\n";
	}
	if ($jtel > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://jtella.sourceforge.net/\">JTella</a>:</td><td bgcolor=\"#ECECEC\"> ".$jtel."</td></tr>\r\n";
	}
	if ($agio > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/agio\">Adagio</a>:</td><td bgcolor=\"#ECECEC\"> ".$agio."</td></tr>\r\n";
	}
	if ($iswi > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.hillmanminx.net/iswipe/\">iSwipe</a>:</td><td bgcolor=\"#ECECEC\"> ".$iswi."</td></tr>\r\n";
	}
	if ($tfls > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://trustyfiles.com/\">TrustyFiles</a>:</td><td bgcolor=\"#ECECEC\"> ".$tfls."</td></tr>\r\n";
	}
	if ($gtkg > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://gtk-gnutella.sourceforge.net/en/?page=news\">GTK Gnutella</a>:</td><td bgcolor=\"#ECECEC\"> ".$gtkg."</td></tr>\r\n";
	}
	if ($acql > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://acqlite.sourceforge.net/\">Acqlite</a>:</td><td bgcolor=\"#ECECEC\"> ".$acql."</td></tr>\r\n";
	}
	if ($acqx > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://www.acquisitionp2p.com/\">Acquisition</a>:</td><td bgcolor=\"#ECECEC\"> ".$acqx."</td></tr>\r\n";
	}
	if ($nova > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://novap2p.sourceforge.net/\">Nova P2P</a>:</td><td bgcolor=\"#ECECEC\"> ".$nova."</td></tr>\r\n";
	}
	if ($pnth > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://pantheraproject.sourceforge.net/\">Panthera Project</a>:</td><td bgcolor=\"#ECECEC\"> ".$pnth."</td></tr>\r\n";
	}
	if ($gnzl > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Gnoozle:</td><td bgcolor=\"#ECECEC\"> ".$gnzl."</td></tr>\r\n";
	}
	if ($pocketg2 > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Pocket G2:</td><td bgcolor=\"#ECECEC\"> ".$pocketg2."</td></tr>\r\n";
	}
	if ($test > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">GWCache:</td><td bgcolor=\"#ECECEC\"> ".$test."</td></tr>\r\n";
	}
	if ($pgdb > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://gcachescan.jonatkins.com/\">PGDB Scanner</a>:</td><td bgcolor=\"#ECECEC\"> ".$pgdb."</td></tr>\r\n";
	}
	if ($wurm > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://kevogod.trillinux.org/\">WURM Scanner</a>:</td><td bgcolor=\"#ECECEC\"> ".$wurm."</td></tr>\r\n";
	}
	if ($bcon > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\"><a href=\"http://sourceforge.net/projects/beaconcache/\">Beacon Cache</a>:</td><td bgcolor=\"#ECECEC\"> ".$bcon."</td></tr>\r\n";
	}
	if ($url_submit > 0) {
		$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">URL Submit:</td><td bgcolor=\"#ECECEC\"> ".$url_submit."</td></tr>\r\n";
	}
	if ($unknown > 0) {
		//$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">Other:</td><td bgcolor=\"#ECECEC\"> ".$unknown."</td></tr>\r\n";
		if (isset($client_store) == true) {
			foreach ($client_store as $other_client_seen) {
				if (isset($building_arr_others[$other_client_seen]) == false) {
					$building_arr_others[$other_client_seen] = 0;
				}
				$building_arr_others[$other_client_seen]++;
			}
			foreach ($building_arr_others as $separated_other_names=>$separated_other_values) {
				$clientlist .= "<tr><td bgcolor=\"#DDDDFF\">".$separated_other_names.":</td><td bgcolor=\"#ECECEC\"> ".$separated_other_values."</td></tr>\r\n";
			}
		}
	}
	return $clientlist;
}
?>