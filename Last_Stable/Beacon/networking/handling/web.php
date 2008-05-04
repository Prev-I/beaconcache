<?php
//#######################
///Web Front:
//#######################
/*
if(file_exists("setup/config/installer_vars/installed.dat") == false) {
	$xio = fopen("setup/config/installer_vars/installed.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}
if(file_exists("setup/config/installer_vars/vars_set_here.dat") == false) {
	$xio = fopen("setup/config/installer_vars/vars_set_here.dat", "x");
	flock($xio, LOCK_EX);
	flock($xio, LOCK_UN);
	fclose($xio);
}*/
//$installed = file("setup/config/installer_vars/installed.dat");
//if ($web_front_active == true && $cache_spec == "none" && empty($installed) == true) {
	//include "web/installer.php";	//If no variables of GWC being passed and web front is enabled and GWC hasn't been installed!!!
//}
/*else*/if ($web_front_active == true && $cache_spec == "none"/* && $installed == "yes"*/) {
	include "web/index2.php";	//If no variables of GWC being passed and web front is enabled and have been installed!!!
}
?>