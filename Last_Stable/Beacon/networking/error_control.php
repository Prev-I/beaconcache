<?php
//##################
///Error Output Control:
//##################
function limit_err_beacon($errno, $errstr) {
	if ($errno <= 2) {
		echo ("ERROR: (Run-Time Error) - (Code - ".$errno." / Response - ".$errstr.")\r\n");
	}
	elseif ($errno == 4) {
		echo ("ERROR: (Compile-Time Parser Error) - (Code - ".$errno." / Response - ".$errstr.")\r\n");
	}
	elseif ($errno == 16 || $errno == 32) {
		echo ("ERROR: (PHP Core Error) - (Code - ".$errno." / Response - ".$errstr.")\r\n");
	}
	elseif ($errno == 64 || $errno == 128) {
		echo ("ERROR: (Compile-Time Zend Engine Error) - (Code - ".$errno." / Response - ".$errstr.")\r\n");
	}
}
set_error_handler("limit_err_beacon");
?>