<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class Token extends MY_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->helper('function_helper');
  }

  public function index()
  {
    $this->load->helper('mysql_helper');
    $this->load->model('ApiUserAuthentication');

    $postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
    $email = $postData["email"];
    $roomNo = $postData["roomNo"];

    $guest = $this->ApiUserAuthentication->authenticateGuest($email, $roomNo);
    if (!empty($guest)) {
      if ($this->input->method() == 'post') { 
        $this->generateGuestToken($guest->room_no); 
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
    }else{
      $this->output
      ->set_status_header(401)
      ->set_content_type('application/json')
      ->set_output(json_encode(array(
        "status" => 0,
        "message" => "EMAIL SALAH"
      )));
    }
  }

  public function get_login()
  {
    $this->load->helper('mysql_helper');
    $this->load->model('ApiUserAuthentication');

    $roomNo = $_GET["roomNo"];
    $room = $this->ApiUserAuthentication->selectInfoFromRoom($roomNo);

    if (!empty($room)) {
      if ($this->input->method() == 'get') { 
        $maskedPass = substr_replace(
          $room->guest_email, 
          str_repeat("*", strlen($room->guest_email) - 4 - 4), 
          4, -3
        );

        $this->output
        ->set_status_header(200)
        ->set_content_type('application/json')
        ->set_output(json_encode(array(
          "status" => 1,
          "data" => [
            "email_hint" => $maskedPass,
            "guest_name" => $room->guest_name,
          ]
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
        "message" => "GUEST TIDAK ADA"
      )));
    }
  }

  private function generateGuestToken($roomNo) {
    $this->load->model('ApiToken');
    $this->load->model('ApiUserAuthentication');
    
    $guestInfo = $this->ApiUserAuthentication->selectInfoFromRoom($roomNo);

    if (empty($guestInfo)) {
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
      $username = $guestInfo->guest_name."/".$roomNo;
      $role = 'GUEST';

      $data = array(
        'apps_name' => 'mobile',
        'user_type' => $role,
        'username' => $username,
        'token' => $token,
        'date_expired' => date('Y-m-d H:i:s', strtotime('+1 month')),
        'date_inserted' => date('Y-m-d H:i:s'),
        'date_last_updated' => date('Y-m-d H:i:s'),
      );
      $this->ApiToken->insert_command($data);

      $this->output
      ->set_content_type('application/json')
      ->set_output(json_encode(array(
        "status" => 1,
        "username" => $username,
        "user_role" => $role,
        "token" => $token,
        "expired_at" => strtotime(date('Y-m-d H:i:s', strtotime('+1 month')))
      )));
    }
  }
}

/* End of file Token.php */
