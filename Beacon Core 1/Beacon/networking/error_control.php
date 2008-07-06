<?php
//##################
///Error Output Control:
//##################
function limit_err_beacon($errno, $errstr, $errfile, $errline) {
	global $log_size_split, $log_php_active;
	if ($errno == 1) {
		$runtime_erra = "ERROR: (Run-Time Error) - (Code - ".$errno." / Response - ".$errstr." / File - ".$errfile." / Line - ".$errline.")<br />\r\n";
		echo ($runtime_erra);
		log_php_err($log_size_split, $log_php_active, $runtime_erra);
	}
	elseif ($errno == 2) {
		//echo ("ERROR: (Run-Time Warning) - (Code - ".$errno." / Response - ".$errstr.")<br />\r\n");
		/*Warnings are suppressed due to a bug in PHP that fetches a warning on no-connect to a non-existent website during fsockopen() function operations 
		where the @ is supposed to suppress its warnings and such, but gives a warning when custom error reporting is present!*/
	}
	elseif ($errno == 4) {
		$runtime_errb = "ERROR: (Compile-Time Parser Error) - (Code - ".$errno." / Response - ".$errstr." / File - ".$errfile." / Line - ".$errline.")<br />\r\n";
		echo ($runtime_errb);
		log_php_err($log_size_split, $log_php_active, $runtime_errb);
	}
	elseif ($errno == 8) {
		//echo ("ERROR: (PHP Notice) - (Code - ".$errno." / Response - ".$errstr." / File - ".$errfile." / Line - ".$errline.")<br />\r\n");
		//Bulls**t notices that mean everything went fine, but PHP wants the format to be perfect.
	}
	elseif ($errno == 16 || $errno == 32) {
		$runtime_errc = "ERROR: (PHP Core Error) - (Code - ".$errno." / Response - ".$errstr." / File - ".$errfile." / Line - ".$errline.")<br />\r\n";
		echo ($runtime_errc);
		log_php_err($log_size_split, $log_php_active, $runtime_errc);
	}
	elseif ($errno == 64 || $errno == 128) {
		$runtime_errd = "ERROR: (Compile-Time Zend Engine Error) - (Code - ".$errno." / Response - ".$errstr." / File - ".$errfile." / Line - ".$errline.")<br />\r\n";
		echo ($runtime_errd);
		log_php_err($log_size_split, $log_php_active, $runtime_errd);
	}
	elseif ($errno == 256 || $errno == 512) {
		$runtime_erre = "ERROR: (Beacon Cache Safety Cut) - (Code - ".$errno." / Response - ".$errstr." / File - ".$errfile." / Line - ".$errline.")<br />\r\n";
		echo ($runtime_erre);
		log_php_err($log_size_split, $log_php_active, $runtime_erre);
	}
}
set_error_handler("limit_err_beacon");
?>