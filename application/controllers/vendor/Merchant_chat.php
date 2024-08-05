<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merchant_chat extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('MerchantChatLogModel'); 
    $this->load->model('MerchantModel');
    $this->load->model('MerchantChatReadLogModel'); 
    $this->load->model('NotificationMessageModel'); 
    $this->load->model('AclModel'); 

    $this->load->model('ApiToken'); 
    $this->load->helper('function_helper');
    $this->model = $this->MerchantChatLogModel;
    $this->app_name = "Merchant";

    $this->relation = [

    ];

    $this->file = [
      "dir_image" => null,
    ];

    $this->params = [

    ];
	}
//===================================================================================================
  protected function get_username() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'Merchant');
      $username = '';
      if (!empty($resultAPIToken)) {
        $username = $resultAPIToken->username;
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        $username = isset($resultAPIToken->username) ? $resultAPIToken->username : "";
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
//===================================================================================================
  protected function get_user() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'Merchant');
      $user = null;
      if (!empty($resultAPIToken)) {
        $user = $resultAPIToken;
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        $user = $resultAPIToken;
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
  public function _create($postData) {
    if(empty($postData["comment"]) AND empty($postData["dir_image"])) {
      throw new Exception("message can't be empty");
    }

    $user = $this->get_user();
    $merchant = !empty($user) ? $this->MerchantModel->getOne(["code" => $user->user_type]) : null;
    $username = $this->get_username();
    $postData["merchant_id"] = $merchant["id"];

    $this->NotificationMessageModel->merchant_chat_push([
      "username" => $username,
      "merchant_id" => $postData["merchant_id"],
      "comment" => !empty($postData["comment"]) ? $postData["comment"] : 'image sent',
    ]);

    return parent::_create($postData);
  }
//===================================================================================================
  public function test() {
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);
    $limit = $postData["limit"] ?? 20;
    unset($postData["limit"]);
    $this->_send_message(0, $postData, ["limit" =>  $limit]);
  }
  private function _send_message($id, $postData, $custom_option = []) {
    $user = $this->get_user();
    $merchant = !empty($user) ? $this->MerchantModel->getOne(["code" => $user->user_type]) : null;
    $username = $this->get_username();
    $postData["merchant_id"] = $merchant["id"];

    $filter = $postData; $filter = filter_null($filter);
    if(!empty($filter["starting_date"])) {
      $filter["starting_date"] = server_time($filter["starting_date"]);
    }
    $option = [
      "limit"    => isset($custom_option["limit"]) ? $custom_option["limit"] : 20,
      "order_by" => "date_inserted",
      "order" => "desc"
    ];
    
    $this->MerchantChatReadLogModel->log_read(
      $postData["merchant_id"], 
      $this->get_username(), 
      empty($postData["starting_date"]) ? date("Y-m-d H:i:s") : $postData["starting_date"]
    );
    $list = $this->model->getAll($filter, $option);  
    $message = array_map(function($item) {
      $reply = null;
      if(!empty($item["reply_id"]) AND !empty($item["reply_type"])) {
        
        $reply = $this->model->get_reply([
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
          "additional_data" => $additional_reply,
          "reply" => null,
        ];
      }

      $additional_data = [];
      
      return [
        "id" => $item["id"],
        "dir_image" => $item["dir_image"],
        "comment" => $item["comment"],
        "created_date" => local_time($item["date_inserted"]),
        "sender" => $item["pic"] ?? 'guest',
        "additional_data" => (object) $additional_data,
        "reply" => $reply,
      ];

    }, $list);
    
    $grouped_message = array_reduce($message, function($obj, $curr) {
      static $group_date = null;
      static $j = 0;

      $current_date = strtotime($curr["created_date"]); 
      $current_date = date( 'Y-m-d', $current_date ); 
      if($group_date == $current_date) {
        $obj[$j-1]["message"][] = $curr;
      } else {
        $j++;
        $group_date = $current_date;
        $obj[] = [
          "date" => $group_date,
          "message" => [$curr]
        ];
      }

      return $obj;
    }, []);
    
    echo "id: " . $id . PHP_EOL;
    echo "data: " . json_encode($grouped_message) . PHP_EOL;;
    echo PHP_EOL;
    ob_flush();
    flush();

    return coalesce($list[0], []);
  }

  public function _sse($postData) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    set_time_limit(0);

    $latest_message = null;
    $limit = $postData["limit"] ?? 20;
    unset($postData["limit"]);

    $i = 0;
    while(true) {
      $new_message = $this->_send_message($i, $postData, ["limit" =>  $limit]);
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

    $this->_sse($postData);
  }
//===================================================================================================
  public function _list_group_chat() {
    $chat_list = $this->model->get_group();
    $result = [];

    foreach ($chat_list as $i => $chat) {
      $last_read = $this->MerchantChatReadLogModel->getOne([
        "merchant_id" => $chat["merchant_id"],
        "username" => $this->get_username(),
      ]);
      $latest_message = $this->MerchantChatLogModel->getAll([
        "merchant_id" => $chat["merchant_id"],
      ], [
        "limit" => 20,
      ]);

      $unread_count = empty($last_read) ? count($latest_message) : array_reduce($latest_message, function($total, $curr) use($last_read) {
        if(strtotime($curr["date_inserted"]) > strtotime($last_read["date_last_read"])) {
          return $total + 1;
        } else {
          return $total;
        }
      }, 0);

      $unread_count = $unread_count >= 20 ? '20+' : strval($unread_count);

      $result[] = [
        "merchant_id" => $chat["merchant_id"],
        "description" => "$department chat",
        "latest_message" => $latest_message[0]["comment"] ?? null,
        "sender" => $latest_message[0]["pic"] ?? null,
        "latest_date" => !empty($latest_message[0]["date_inserted"]) ? local_time($latest_message[0]["date_inserted"]) : null,
        "unread_count" => $unread_count,
      ];
    }
    usort($result, function($a, $b) {
      return $a["latest_date"] < $b["latest_date"];
    });

    return $result;
  }

  public function list_group_chat() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_list_group_chat"), [
      "postData" => $postData,
      "option" => []
    ]);

    return $result;
  }

  public function _sse_group_chat($postData) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    set_time_limit(0);

    $i = 0;
    while(true) {
      $data = $this->_list_group_chat();

      echo "id: " . $i . PHP_EOL;
      echo "data: " . json_encode($data) . PHP_EOL;
      echo PHP_EOL;
      ob_flush();
      flush();

      $i++;
      sleep(3);
    }
  }
  public function sse_group_chat() {
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);

    $this->_sse_group_chat($postData);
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