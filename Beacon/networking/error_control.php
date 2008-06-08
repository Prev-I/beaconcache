<?php
//##################
///Error Output Control:
//##################
function kill_err($errno, $errstr) { 
	//echo ("ERROR: ".$errno." / ".$errstr."\r\n");
}
set_error_handler("kill_err");
?>