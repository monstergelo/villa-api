<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	if ( ! function_exists('excpStr'))
	{
		function excpStr($hostname, $username, $password, $database, $str)
	  {
			$str = str_replace("'", "&#39;", $str);
			$str = str_replace('"', '&#34;', $str);
			$str = str_replace('\\', '/', $str);
			$str = str_replace('//', '/', $str);
			$str = str_replace('	', '', $str);
			$var = mysqli_real_escape_string(mysqli_connect($hostname, $username, $password, $database), $str);
      return $var;
	  }   
	}

	if ( ! function_exists('replaceStr'))
	{
		function replaceStr($str, $flag)
	  {
			if ($flag == '1') {
				$str = str_replace("'", "&#39;", $str);
				$str = str_replace('"', '&#34;', $str);
			} else {
				$str = str_replace("&#39;", "'", $str);
				$str = str_replace('&quot;', '"', $str);
				$str = str_replace('&#34;', '"', $str);
			}
      return $str;
	  }   
	}

	if ( ! function_exists('decodeURLParams'))
	{
		function decodeURLParams($str)
	  {
			$str = str_replace("-quote-", '&#39;', $str);
			$str = str_replace("-doublequote-", '&#34;', $str);
			$str = str_replace("-and-", '&', $str);
			$str = str_replace("-comma-", ',', $str);
			$str = str_replace("-space-", ' ', $str);
			$str = str_replace("-slash-", '/', $str);
			$str = str_replace("-openparenthesis-", '(', $str);
			$str = str_replace("-closeparenthesis-", ')', $str);
			$str = str_replace("%20", ' ', $str);
			$str = str_replace("%26", '&', $str);

      return $str;
	  }   
	}
?>