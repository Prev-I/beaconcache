<?php
//#######################
///Web Front:
//#######################
////////Checking For Partial Execution:
if ($gwc_php != "yes") {
	die("Partial Execution NOT Allowed");
}
//If No GWC Variables Passed...
if ($web_front_active == true && $cache_spec == "none") {
	include "web/index2.php";
}
?>