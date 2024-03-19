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
      $array = array_filter($array, function ($value) { return !is_null($value);});
  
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

  if ( ! function_exists('uploadimage')) {
    function uploadimage($dir , $upload) {
      if(!is_dir("upload")) {
        mkdir("upload", 0777, true);
      }
  
      if(!is_dir("upload/$dir")) {
        mkdir("upload/$dir", 0777, true);
      }
      $image_path = realpath('./../api-lunaola/upload/'.$dir);
      
  
      $config['upload_path']          = $image_path;
      $config['allowed_types']        = 'jpg|jpeg|png|mp4|avi|csv|svg';
      
      $config['encrypt_name'] 		= TRUE;
      $config['max_size']             = 100000; // 100MB
      $config['max_width']            = 4480;
      $config['max_height']           = 4480;
      $config['overwrite']            = TRUE;
  
      $this->load->library('upload', $config);
  
      if ($this->upload->do_upload($upload)) {
        $data = $this->upload->data();
        return [
          'status' => 1,
          'err' => $data,
        ];
      }else {
        return [
          'status' => 0,
          'err' => $this->upload->display_errors(),
        ];
      }
    }
  }

  if ( ! function_exists('getData')) {
    function getData($postData, $field) {
      $data = array_map(function($key) use($field, $postData) {
        return isset($field[$key]) 
          ? $field[$key]
          : (isset($postData[$key])
            ? $postData[$key]
            : null
          );
      }, array_keys($field));
      $data = array_combine(array_keys($field), $data);

      return $data;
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
?>