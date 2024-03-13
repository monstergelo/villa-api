<?php

class SimpleXLSX_lib {
	public function __construct(){
		log_message('Debug', 'SimpleXLSX class is loaded.');
		require_once APPPATH.'third_party/shuchkin/SimpleXLSX.php';
		require_once APPPATH.'third_party/shuchkin/SimpleXLSXGen.php';
	}
}
?>
