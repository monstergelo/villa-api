<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guest_chat extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ChatLogModel'); 
    $this->load->model('ChatReadLogModel'); 
    $this->load->model('TransactionMaintenanceModel');
    $this->load->model('TransactionVillaGuestChatLogModel'); 
    $this->load->model('TransactionVillaModel'); 
    $this->load->model('TransactionVillaRequestModel'); 
    $this->load->model('NotificationMessageModel'); 

    $this->load->model('ApiToken'); 
    $this->load->helper('function_helper');
    $this->model = $this->ChatLogModel;
    $this->app_name = "web";

    $this->relation = [

    ];

    $this->file = [
      "dir_image" => null,
    ];

    $this->params = [
      "list" => [
        "type" => null,
        "task_id" => null,
        "department" => null,
        "dir_image" => null,
        "comment" => null,
        "date_inserted" => null,
        "pic" => null,
      ]
    ];

    $this->restricted_role = [
      "housekeeping" => "housekeeping",
      "engineering" => "engineering",
      "spv_housekeeping" => "housekeeping",
      "spv_engineering" => "engineering",
    ];
	}
//===================================================================================================
  protected function get_username() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'web');
      $username = '';
      if (!empty($resultAPIToken)) {
        $username = $resultAPIToken->pic;
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        $username = isset($resultAPIToken->pic) ? $resultAPIToken->username : "";
      }

      return $username;
    } catch (Exception $e) {
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return "";
    }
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
//===================================================================================================
  public function test_guest() {;
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);
    $limit = $postData["limit"] ?? 20;
    unset($postData["limit"]);
    $this->_send_message_guest(0, $postData, ["limit" =>  $limit]);
  }
  private function _send_message_guest($id, $postData, $custom_option = []) {
    $filter = $postData; $filter = filter_null($filter);
    if(!empty($filter["starting_date"])) {
      $filter["starting_date"] = server_time($filter["starting_date"]);
    }
    $option = [
      "limit"    => isset($custom_option["limit"]) ? $custom_option["limit"] : 20,
    ];

    $this->ChatReadLogModel->log_read_guest(
      $postData["transaction_id"], 
      $this->get_username(), 
      empty($postData["starting_date"]) ? date("Y-m-d H:i:s") : $postData["starting_date"]
    );

    $list = $this->TransactionVillaGuestChatLogModel->getPersonal($filter, $option);  
    $message = array_map(function($item) {
      $reply = null;
      if(!empty($item["reply_id"]) AND !empty($item["reply_type"])) {
        $reply = $this->TransactionVillaGuestChatLogModel->get_reply([
          "reply_id" => $item["reply_id"],
          "reply_type" => $item["reply_type"],
        ]); 

        $reply = [
          "id" => $reply["id"],
          "type" => $reply["type"],
          "dir_image" => $reply["dir_image"],
          "comment" => $reply["comment"],
          "created_date" => local_time($reply["date_inserted"]),
          "sender" => $reply["pic"] ?? 'guest',
          "additional_data" => (object) [],
          "reply" => null,
        ];
      }
      
      return [
        "id" => $item["id"],
        "type" => $item["type"],
        "dir_image" => $item["dir_image"],
        "comment" => $item["comment"],
        "created_date" => local_time($item["date_inserted"]),
        "sender" => $item["pic"] ?? 'guest',
        "additional_data" => (object) [],
        "reply" => $reply,
      ];
    }, $list);

    $grouped_message = array_reduce($message, function($obj, $curr) {
      static $group_date = null;
      static $i = 0;

      $current_date = strtotime($curr["created_date"]);
      $current_date = date( 'Y-m-d', $current_date ); 
      if($group_date == $current_date) {
        $obj[$i-1]["message"][] = $curr;
      } else {
        $i++;
        $group_date = $current_date;
        $obj[] = [
          "date" => $current_date,
          "message" => [$curr]
        ];
      }

      return $obj;
    }, []);
    
    echo "id: " . $id . PHP_EOL;
    echo "data: " . json_encode($grouped_message) . PHP_EOL;
    echo PHP_EOL;
    ob_flush();
    flush();

    return $list[0];
  }

  public function _sse_guest($postData) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    set_time_limit(0);

    $latest_message = null;
    $limit = $postData["limit"] ?? 20;
    unset($postData["limit"]);

    $i = 0;
    while(true) {
      $new_message = $this->_send_message_guest($i, $postData, ["limit" => $limit]);
      $i++;
      sleep(3);

      if(empty($latest_message)) {
        $latest_message = $new_message;
      }

      if($latest_message["id"] !== $new_message["id"]) {
        $limit = $limit + 1;
        $latest_message = $new_message;
      }
    }
  }
  public function sse() {
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);
    $result = $this->ApiToken->authenticate($postData["token"], 'web');
    if(empty($result)) {
      $guest = $this->get_user();
      if(empty($guest)) {
        throw new Exception("please login");
      }
    } else {
      $guest = $this->TransactionVillaModel->getOne(["id" => $result->username]);
    }
    $postData["transaction_id"] = $guest["id"];
    $postData["villa_code"] = $guest["villa_code"];
    $this->_sse_guest($postData);
  }
//===================================================================================================
  public function _create_guest_chat($postData) {
    if(empty($postData["comment"]) AND empty($postData["dir_image"])) {
      throw new Exception("message can't be empty");
    }

    $guest = $this->get_user();
    // $this->NotificationMessageModel->guest_chat_push([
    //   "username" => $this->get_username(),
    //   "user_id" => $guest["id"],
    //   "user_type" => 2,
    //   "comment" => !empty($postData["comment"]) ? $postData["comment"] : 'image sent',
    //   "transaction_id" => $guest["id"],
    // ]);
    
    $guest = $this->TransactionVillaModel->getOne(["id" => $guest["id"]]);
    $chat = [
      "transaction_id" => $guest["id"] ?? '',
      "comment" => $postData["comment"] ?? '',
      "dir_image" => $postData["dir_image"] ?? '',
      "pic" => $guest['guest_name'].'/'.$guest['room_no'],
      "reply_id" => $postData["reply_id"] ?? '',
      "reply_type" => $postData["reply_type"] ?? '',
    ];
    
    $check = $this->TransactionVillaRequestModel->getAll(["transaction_id" => $guest["id"], "status" => 0]);
		$valid_date = !empty($guest["check_in"]) ? date("Y-m-d H:i:s") >= $guest["check_in"] : false;
    if(empty($check) AND $valid_date) {
      $this->TransactionVillaRequestModel->insert(
        [
          "transaction_id" => $guest["id"],
          "request_date" => date("Y-m-d H:i:s"),
          "description" => $postData["comment"],
          "pic" => $guest['guest_name'].'/'.$guest['room_no']
        ]
      );
    }

    $result = $this->TransactionVillaGuestChatLogModel->insert($chat);
    

    return !empty($result);
  }

  public function create() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    //upload and fill route to postData
    $upload = [];
    foreach ($_FILES as $filename => $value) {
      $uploaded = $this->uploadimage($this->TransactionVillaGuestChatLogModel->tablename , $filename);
      if(!isset($uploaded["err"]["file_name"])) {
        return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "upload failed"
        )));
      }

      $postData[$filename] = "upload/".$this->TransactionVillaGuestChatLogModel->tablename."/".$uploaded["err"]["file_name"];
    }
    
    $result = $this->FunctionWrapper(array($this, "_create_guest_chat"), [
      "postData" => $postData,
      "option" => []
    ]);

    return $result;
  }
}
