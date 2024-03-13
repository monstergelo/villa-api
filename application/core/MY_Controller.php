<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
  public function __construct() {
    parent::__construct(); 
    $this->load->database();
    $this->load->model('ApiToken');
    $this->load->model('ApiUserAuthentication');
    $this->load->model('UserDetail');
  }

  protected function authorize($apps_name = "") {
    try {
      $this->load->helper('mysql_helper');

      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $user = $this->ApiToken->authenticate($token, $apps_name);
      return $user;
      if (!empty($user)) {
        return true;
      } else {
        $this->output->set_status_header(401)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "SESSION TELAH SELESAI, MOHON RELOGIN KEMBALI"
        )));

        return false;
      }
    } catch (Exception $e) {
      log_message('error', $e->getMessage());
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return false;
    }
  }

  protected function checkPrivilege($category, $action) {
    return true; //add acl-detail to database first

    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);
      $tokenData = $this->ApiToken->authenticate($token, '');

      $actionMap = [
        'READ'    => 1,
        'WRITE'   => 2,
        'UPDATE'  => 3,
        'DELETE'  => 4,
        'PRINT'   => 5,
      ];
      $privilege = $this->UserDetail->checkPrivilege($tokenData->username, $category, $actionMap[$action]);
      return !empty($privilege);
    } catch (Exception $e) {
      log_message('error', $e->getMessage());
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return false;
    }
  }
}

/* End of file MY_Controller.php */
