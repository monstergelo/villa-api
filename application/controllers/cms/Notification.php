<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party/google-api-php-client/vendor/autoload.php';

class Notification extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
    $this->load->model('NotificationMessageModel');
    $this->load->model('NotificationTokenModel');
    $this->load->model('UserInfoModel');
    $this->load->model('TransactionVillaModel');

    $this->model = $this->NotificationTokenModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];
	}
//=========================================================================================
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
//=========================================================================================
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
//=========================================================================================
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
//=========================================================================================
  public function _generate_access($postData) {
    $user = $this->get_user();

    $notification_token = $this->NotificationTokenModel->generate_token();

    return $notification_token;
  }

  public function generate_access() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_generate_access"), [
      "postData" => $postData
    ]);

    return $result;
  }
//=========================================================================================
  public function test_push() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
    $access_token = 'ya29.a0AXooCgtkK2awbRP2wvcmXpP2ffJu_AkUWHCiTkyI6Of7MpyWSIVTPVsmq6jOKzsnCBZZ-zNTQVaFn1Y5f9YA22Po-vPR0_idiztLO33JU5Mqa9H986JFdcttrBjH4dBGntjpxjOgpfLxfAy2xW4YP1YJlV-Qs40Zhgl7aCgYKAV0SARASFQHGX2Mike48T4Jq8E78zt5yLmjkfA0171';

    $headers = [
      'Authorization: Bearer '. $access_token,
      'Content-Type: application/json'
    ];
    
    //The $in_app_module array above can be empty - I use this to send variables in to my app when it is opened, so the user sees a popup module with the message additional to the generic task tray notification.
    
    $message = [
      'message' => [
        'token' => $postData["token"],
        'notification'  => [
          'title' => $postData["title"],
          'body'  => $postData["body"],
        ],

      ],
    ];
  

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiurl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
   ;
  
    $result = curl_exec($ch); dd($result);
    
    if ($result === FALSE) {
      //Failed
      die('Curl failed: ' . curl_error($ch));
    } 
    
    curl_close($ch);
    
    return true;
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
