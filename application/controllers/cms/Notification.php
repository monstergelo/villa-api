<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party\google-api-php-client\vendor\autoload.php';

class Notification extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
    $this->load->model('NotificationMessageModel');
    $this->load->model('NotificationTokenModel');
    $this->load->model('UserInfoModel');
    $this->load->model('TransactionVillaModel');
	}

  protected function get_user() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'web');
      $user = '';
      if (!empty($resultAPIToken)) {
        $user = $this->TransactionVillaModel->getOne(["id" => $resultAPIToken->username]);
        $user = [
          "id" => $user["id"],
          "type" => 2,
          "pic" => $user["guest_name"].'/'.$user["room_no"],
        ];
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        $user = $this->UserInfoModel->getOne(["username" => $resultAPIToken->username]);
        $user = [
          "id" => $user["id"],
          "type" => 1,
          "pic" => $user["username"],
        ];
      }

      return $user;
    } catch (Exception $e) {
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return "";
    }
  }

  public function push() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->NotificationMessageModel->pushMessage([
      "user_id" => $postData["user_id"],
      "user_type" => $postData["user_type"],
      "title" => $postData["title"],
      "body" => $postData["body"],
      "status" => 1,
      "pic" => "root",
    ]);

    $this->output->set_output(json_encode($result));
  }

  public function _token($postData) {
    $user = $this->get_user();

    $notification_token = $this->NotificationTokenModel->store_notification_token([
      "user_id" => $user["id"],
      "user_type" => $user["type"], //1: employee, 2: guest,
      "pic" => $user["pic"],
      "token" => $postData["token"]
    ]);

    return $notification_token["token"];
  }

  public function token() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_token"), [
      "postData" => $postData
    ]);

    return $result;
  }
}

//======================================================================
// CONTOH
//======================================================================
// $this->relation = [
//   [
//     "name"  => "service_description",
//     "model" => $this->ServiceDescriptionModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
//   [
//     "name"  => "service_image",
//     "model" => $this->ServiceImageModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
// ];

// $this->params = [
//   "list" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "create" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "update" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "detail" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ]
// ];

// $this->file = [
//   "dir_image" => null
// ];

/* End of file Villa.php */
