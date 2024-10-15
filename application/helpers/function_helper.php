<?php
	defined('BASEPATH') OR exit('No direct script access allowed');	
	if ( ! function_exists('dd')) {
		function dd($var){
			
			echo "<pre>";
			print_r ($var);
			echo "</pre>";
			die();
		}
	}

	if ( ! function_exists('hideEmailAddress')) {
		function hideEmailAddress($email)
		{
			if(filter_var($email, FILTER_VALIDATE_EMAIL))
			{
				list($first, $last) = explode('@', $email);
				$first = str_replace(substr($first, '2'), str_repeat('*', strlen($first)-2), $first);
				$last = explode('.', $last);
				$last_domain = str_replace(substr($last['0'], '1'), str_repeat('*', strlen($last['0'])-1), $last['0']);
				$hideEmailAddress = $first.'@'.$last_domain.'.'.$last['1'];
				return $hideEmailAddress;
			}
		}
	}

	if ( ! function_exists('getMonthAndYear')) {
		function getMonthAndYear($period_start , $period_end)
		{
			$time1  = strtotime($period_start);
			$time2  = strtotime($period_end);
			$my1     = date('M', $time1);
			$my2    = date('M', $time2);
			$year1 = date('y', $time1);
			$year2 = date('y', $time2);
			
			$arr = [
				'start' => $my1.' '.$year1,
				'end' => $my2.' '.$year2
			];
			return $arr;
		}
	}

	if ( ! function_exists('validatePassword')) {
		function validatePassword($password) {
			$length = strlen($password);

			if ($length < 8) {
				return "Password harus memiliki setidaknya 8 karakter.";
			}

			if (!preg_match("/[A-Z]/", $password)) {
				return "Password harus mengandung setidaknya satu huruf besar.";
			}

			if (!preg_match("/[a-z]/", $password)) {
				return "Password harus mengandung setidaknya satu huruf kecil.";
			}

			if (!preg_match("/[0-9]/", $password)) {
				return "Password harus mengandung setidaknya satu angka.";
			}

			if (!preg_match("/[^a-zA-Z0-9]/", $password)) {
				return "Password harus mengandung setidaknya satu simbol.";
			}

			return "";
		}
	}

  if ( ! function_exists('generate_random_string')) {
    function generate_random_string($length = 32) {
      $characters = 'abcdefghijklmnopqrstuvwxyz1234567890';
      $randomString = '';
    
      for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
      }
    
      return $randomString;
    }
  }

  if ( ! function_exists('generate_date_column')) {
    function generate_date_column() {
      return [
        "date_inserted" => date('Y-m-d H:i:s'),
        "date_last_updated" => date('Y-m-d H:i:s'),
      ];
    }
  }

  if ( ! function_exists('generate_update_date_column')) {
    function generate_update_date_column() {
      return [
        "date_last_updated" => date('Y-m-d H:i:s'),
      ];
    }
  }

  if ( ! function_exists('filter_null')) {
    function filter_null($array) {
      if(!is_array($array)) { return $array; }
      $array = array_filter($array, function ($value) { return !is_null($value) AND ($value === '0' OR $value === 0 OR !empty($value)) ;});
      $array = array_map(function($item){
        if($item === 'NULL') {
          return "";
        } else {
          return $item;
        }
      }, $array);

      return $array;
    }
  }

  if ( ! function_exists('coalesce_value')) {
    function coalesce_value($value) {
      return isset($value) ? trim($value) : null;
    }
  }
  
  if ( ! function_exists('cell')) {
    function cell($content, $styleCodes) {
      $styleCheat = [
          "yellowBg" => ['<style bgcolor="#FFF200">', '</style>'],
          "bold" => ['<b>', '</b>'],
          "middleCenter" => ['<middle><center>', '</center></middle>'],
          "borderBold" => ['<style border="medium">', '</style>'],
          "border" => ['<style border="thin">', '</style>'],
          "rupiah" => ['<style nf="&quot;Rp&quot;#,##0.00">', '</style>'],
      ];
    
      $styled = $content;
      $log = [];
      foreach ($styleCodes as $code) {
          // If there's multiple style tag, do magic so only property transferred
          $pattern1 = '/<([\w\-]+)/';
          $matchCode; preg_match_all($pattern1, $styleCheat[$code][0], $matchCode);
          $pattern2 ='/<(['.$matchCode[0][0].'\-]+)/';
          $matchResult; preg_match_all($pattern2, $styled, $matchResult);
    
          if (isset($matchResult[0][0])) {
              $log[] = htmlspecialchars($matchResult[0][0]);
              $log[] = $code;
              $log[] = htmlspecialchars($styled);
              $styled = str_replace($matchResult[0][0], rtrim($styleCheat[$code][0], '>'), $styled);
              $log[] = htmlspecialchars($styled);
          } else {
              $styled = $styleCheat[$code][0].$styled.$styleCheat[$code][1];
          }
      };
    
      return $styled;
    }
  }

  if ( ! function_exists('array_with_keys')) {
    function fill_array_keys($data, $keys, $is_add = false) {
      if(empty($data)) {
        return $data;
      }

      //add id, pic, etc
      if(!empty($is_add)) {
        foreach ($is_add as $key => $value) {
          $keys = array($value => null) + $keys;
        }
      }

      $values = [];
      foreach ($keys as $key => $value) {
        $values[] = $value ?? $data[$key] ?? "";
      }

      return array_combine(array_keys($keys), $values);
    }
  }

  if ( ! function_exists('array_to_associative')) {
    function array_to_associative($keys) {
      return array_combine($keys, array_map(function() { return null;}, $keys));
    }
  }
  
  if ( ! function_exists('filter_array')) {
    function filter_array($array) {
      return array_filter($array, function($val) {
        return !is_array($val);
      });
    }
  }

  if ( ! function_exists('get_dates')) {
    function get_dates($month,$year){
      $numbers = array('1','2','3','4','5','6','7','8','9');
      $datesArray = array();
      $num_of_days = date('t',mktime (0,0,0,$month,1,$year));
      for( $i=1; $i<= $num_of_days; $i++) {
        if(in_array($i,$numbers)) $i = '0'.$i;
      
        //complete date in Y-m-d format
        $datesArray[]= $year . "-". $month. "-". $i;
      }
      return $datesArray;
    }
  }

  if( ! function_exists('local_time')) {
    function local_time($datestring) {
      $dt = new DateTime($datestring);
      $dt->setTimezone(new DateTimeZone('Asia/Jakarta'));
      
      return $dt->format('Y-m-d H:i:s');
    }
  }

  if( ! function_exists('server_time')) {
    function server_time($datestring) {
      $dt = new DateTime($datestring, new DateTimeZone('Asia/Jakarta'));
      $dt->setTimezone(new DateTimeZone('GMT'));
      
      return $dt->format('Y-m-d H:i:s');
    }
  }

  if( ! function_exists('get_client_ip')) {
    function get_client_ip() {
      $ipaddress = '';
      if (getenv('HTTP_CLIENT_IP'))
          $ipaddress = getenv('HTTP_CLIENT_IP');
      else if(getenv('HTTP_X_FORWARDED_FOR'))
          $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
      else if(getenv('HTTP_X_FORWARDED'))
          $ipaddress = getenv('HTTP_X_FORWARDED');
      else if(getenv('HTTP_FORWARDED_FOR'))
          $ipaddress = getenv('HTTP_FORWARDED_FOR');
      else if(getenv('HTTP_FORWARDED'))
        $ipaddress = getenv('HTTP_FORWARDED');
      else if(getenv('REMOTE_ADDR'))
          $ipaddress = getenv('REMOTE_ADDR');
      else
          $ipaddress = 'UNKNOWN';
      return $ipaddress;
    }
  }

  if( ! function_exists('coalesce')) {
    function coalesce(&$value, $defaultValue = '') {
      return !empty($value) ? $value : $defaultValue;
    }
  }

  if (!function_exists('array_is_list')) {
    function array_is_list(array $arr)
    {
        if ($arr === []) {
            return true;
        }
        return array_keys($arr) === range(0, count($arr) - 1);
    }
  }

	if ( ! function_exists('reArrayFiles')) {
		function reArrayFiles(&$file_post, $file_key = "dir_file") {
			$file_ary = array();
			$file_count = count($file_post['name']);
			$file_keys = array_keys($file_post);
	
			for ($i=0; $i<$file_count; $i++) {
					foreach ($file_keys as $key) {
							$file_ary[$i][$key] = $file_post[$key][$i][$file_key];
					}
			}
	
			return $file_ary;
		}
	}

	if ( ! function_exists('array_compact')) {
    function array_compact($array, $key, $remove_key = false) {
      if(empty($array)) {
        return [];
      }

      $result = array_reduce($array, function($carry, $item) use ($key) { 
        if(!isset($carry[$item[$key]])) {
            $carry[$item[$key]] = [$item];
        } else {
            $carry[$item[$key]][] = $item;
        }
        return $carry;
      });

      if($remove_key) {
        foreach ($result as $key2 => $value) {
          foreach ($value as $key3 => $value2) {
            unset($result[$key2][$key3][$key]);
          }
        }
      }

      return $result;
    }
  }

  if ( ! function_exists('array_multicolumn')) {
    function array_multicolumn($array, $keys) {
      if(empty($array)) {
        return [];
      }

      $result = [];
      foreach ($array as $key => $value) {
        $result[$key] = [];
        foreach ($keys as $key2 => $element) {
          $result[$key][$element] = isset($array[$key][$element]) ? $array[$key][$element] : null;
        }
      }
      
      return $result;
    }
  }

  if ( ! function_exists('is_array_unique')) {
    function is_array_unique($array) {
      if(empty($array)) {
        return true;
      }

      $temp = array_unique($array);
      $result = count($array) == count($temp);
      
      return $result;
    }
  }

  if ( ! function_exists('array_change_key')) {
    function array_change_key($array, $pair) {
      if(empty($array)) {
        return [];
      }

      foreach ($array as $_ => &$value) {
        foreach ($pair as $old_key => $new_key) {
          if(isset($value[$old_key])) {
            $value[$new_key] = $value[$old_key];
            unset($value[$old_key]);
          }
        }
      }

      return $array;
    }
  }
?>
