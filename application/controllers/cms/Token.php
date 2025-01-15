<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Token extends MY_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->helper('function_helper');
    $this->load->helper('mysql_helper');
    $this->load->model('ApiToken');
    $this->load->model('ApiUserAuthentication');
  }

  public function index()
  {
    $username = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : '';
    $password = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : '';

    $check = $this->ApiUserAuthentication->authenticate($username, md5($password));
    if (!empty($check)) {
      if ($this->input->method() == 'post') { 
        $user_info = $this->generateToken($username); 

        $this->output
          ->set_content_type('application/json')
          ->set_output(json_encode(array(
            "status" => 1,
            "username" => $username,
            "employee_name" => $user_info->employee_name,
            "user_role" => $user_info->position_name,
            "user_role_id" => $user_info->position_id,
            "token" => $user_info->token,
            "expired_at" => strtotime(date('Y-m-d H:i:s', strtotime('+1 month'))),
            'dir_image' => "https://randomuser.me/api/portraits/men/4.jpg"
        )));
      }
      else {
        $this->output
          ->set_status_header(404)
          ->set_content_type('application/json')
          ->set_output(json_encode(array(
            "status" => 0,
            "message" => "URL NOT FOUND"
          )));
      }
    } else {
      $this->output
      ->set_status_header(401)
      ->set_content_type('application/json')
      ->set_output(json_encode(array(
        "status" => 0,
        "message" => "USERNAME ATAU PASSWORD SALAH"
      )));
    }
  }

  public function logout()
  {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    if(!empty($employee)) {
      $check = $this->ApiUserAuthentication->logout([
        "user_id" => $employee["employee_id"],
        "username" => $employee["username"],
      ]);
    }

    $this->output
      ->set_content_type('application/json')
      ->set_output(json_encode(array(
        "status" => 1,
        "message" => "Logout berhasil",
    )));
  }

  private function generateToken($username) 
  {
    $employee_code = '';
    $employee_name = '';
    $user_role = '';
    $user_info     = $this->ApiUserAuthentication->selectInfo($username);

    if (!empty($user_info)) {
      $user_role = $user_info->position_name;
    }

    if (empty($user_info)) {
      $this->output
        ->set_status_header(401)
        ->set_content_type('application/json')
        ->set_output(json_encode(array(
            "status" => 0,
            "message" => "USERNAME TIDAK TERDAFTAR"
        )));
    } else {
      $token = openssl_random_pseudo_bytes(16);
      $token = bin2hex($token);

      $data = array(
        'apps_name' => '',
        'user_type' => $user_role,
        'username' => $username,
        'token' => $token,
        'date_expired' => date('Y-m-d H:i:s', strtotime('+1 month')),
        'date_inserted' => date('Y-m-d H:i:s'),
        'date_last_updated' => date('Y-m-d H:i:s'),
      );
      $this->ApiToken->insert_command($data);

      $user_info->token = $token;
      return $user_info;
    }
  }
}

/* End of file Token.php */
