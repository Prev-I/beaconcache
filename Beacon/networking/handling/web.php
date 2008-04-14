<?php
//#######################
///Web Front:
//#######################
if ($web_front_active == true && $cache_spec == "none") {
	include "web/index.php";
}else{
	include "web/index.php"; //Backup for redundancy
}
?>