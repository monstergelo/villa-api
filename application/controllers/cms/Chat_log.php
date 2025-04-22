<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ChatLogModel'); 
    $this->load->model('ChatReadLogModel'); 
    $this->load->model('TransactionMaintenanceModel');
    $this->load->model('TransactionVillaGuestChatLogModel'); 
    $this->load->model('TransactionVillaModel'); 
    $this->load->model('NotificationMessageModel'); 
    $this->load->model('AclModel'); 

    $this->load->model('ApiToken'); 
    $this->load->helper('function_helper');
    $this->model = $this->ChatLogModel;

    $this->relation = [

    ];

    $this->file = [
      "dir_image" => null,
    ];

    $this->params = [
      "create" => [
        "department" => null,
        "villa_code" => null,
        "maintenance_no" => null,
      ],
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

    $this->all_roles = [
      "0" => "engineering",
      "1" => "housekeeping",
      "2" => "purchasing",
      "3" => "spv_engineering",
      "4" => "spv_housekeeping",
      "5" => "finance",
      "6" => "customer_service",
      "7" => "general_manager",
      "8" => "owner",
      "9" => "warehouse",
    ];

    $this->department_by_role = [
      "engineering" => [
        $this->all_roles[0],
      ],
      "housekeeping" => [
        $this->all_roles[1],
      ],
      "spv_engineering" => [
        $this->all_roles[0],
        // $this->all_roles[1],
      ],
      "spv_housekeeping" => [
        // $this->all_roles[0],
        $this->all_roles[1],
      ],
      "customer_service" => [
        $this->all_roles[0],
        $this->all_roles[1],
        $this->all_roles[2],
        // $this->all_roles[3],
        // $this->all_roles[4],
        $this->all_roles[6],
        $this->all_roles[7],
        $this->all_roles[9],
      ],
      "warehouse" => [
        $this->all_roles[2],
        $this->all_roles[6],
        $this->all_roles[7],
        $this->all_roles[9]
      ],
      "admin" => array_values($this->all_roles)
    ];
	}
//===================================================================================================
  public function get_all_room() {
    $list = $this->AclModel->getAll([]);
    $list = array_map(function($item){
      return strtolower($item["name"]);
    }, $list);
    unset($list[0]); //remove superadmin
    $list = array_values($list);

    echo json_encode($list);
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
//===================================================================================================
  public function _create($postData) {
    if(empty($postData["comment"]) AND empty($postData["dir_image"])) {
      throw new Exception("message can't be empty");
    }

    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    $this->NotificationMessageModel->chat_push([
      "username" => $employee["username"],
      "user_id" => $employee["employee_id"],
      "user_type" => 1,
      "comment" => !empty($postData["comment"]) ? $postData["comment"] : 'image sent',
      "department" => $postData["department"],
      "villa_code" => $postData["villa_code"],
      "maintenance_no" => $postData["maintenance_no"],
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
    $filter = $postData; $filter = filter_null($filter);
    if(!empty($filter["starting_date"])) {
      $filter["starting_date"] = server_time($filter["starting_date"]);
    }
    $option = [
      "limit"    => isset($custom_option["limit"]) ? $custom_option["limit"] : 20,
    ];

    $this->ChatReadLogModel->log_read(
      $postData["department"], 
      $postData["villa_code"], 
      $postData["maintenance_no"], 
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

        $additional_reply = [];
        if($reply["type"] == 'task') {
          $additional_reply["assigned_to"] = $reply["additional_data"] ?? '';
          $parsed_data = explode(",", $reply["additional_data"]);
          $additional_reply["assigned_to"] = $parsed_data[0] ?? '';
          $additional_reply["priority"] = $parsed_data[1] === '2' ? 'high' : ($parsed_data[1] === '1' ? 'normal' : 'low');
        } 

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
      if($item["type"] == 'task') {
        $parsed_data = explode(",", $item["additional_data"]);
        $additional_data["assigned_to"] = $parsed_data[0] ?? '';
        $additional_data["priority"] = $parsed_data[1] === '2' ? 'high' : ($parsed_data[1] === '1' ? 'normal' : 'low');
      }
      
      return [
        "id" => $item["id"],
        "type" => $item["type"],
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

    return coalesce($list[0]);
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
  public function _list_group_chat($postData) {
    // $bearer = $this->input->get_request_header('Authorization');
    // $token  = str_replace('Bearer ', '', $bearer);
		$token = $postData["token"];
    $employee = $this->ApiToken->get_employee_info($token);
    $role = $this->AclModel->getOne(["id" => $employee["acl_id"]]);
    $role_name = strtolower(coalesce($role["name"]));
    $chat_list = coalesce($this->department_by_role[$role_name], $this->department_by_role["admin"]);
    $chat_list[] = "team";

    //add team-chat
    $result = [];

    foreach ($chat_list as $i => $department) {
      $last_read = $this->ChatReadLogModel->getOne([
        "department" => $department,
        "villa_code" => 1,
        "maintenance_no" => 1,
        "pic" => $this->get_username(),
      ]);
      $latest_message = $this->ChatLogModel->getAll([
        "department" => $department,
        "villa_code" => 1,
        "maintenance_no" => 1,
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
        "department" => $department,
        "villa_code" => "1",
        "maintenance_no" => "1",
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
      $data = $this->_list_group_chat($postData);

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
//===================================================================================================
  public function _list_guest_chat($postData) {
    $token  = $postData["token"];
    $employee = $this->ApiToken->get_employee_info($token);

    if(!empty($postData["transaction_id"])) {
      $transaction = $this->TransactionVillaModel->getOne(["id" => $postData["transaction_id"]]);
      $postData["villa_code"] = $transaction["villa_code"];
      unset($postData["transaction_id"]);
    } else if(strtolower($employee["department"]) == 'customer_service') {
      $villa_list = !empty($employee["villa_code"]) ? $employee["villa_code"] : [];
      $postData["villa_code"] = $villa_list;
    } else if (strtolower($employee["department"]) != 'customer_service' AND strtolower($employee["department"]) != 'superadmin') {
			$my_task = $this->TransactionMaintenanceModel->getAll([
				"receiver_employee_code" => $employee["employee_code"],
				"check_out >" => date("Y-m-d") 
			]);

			$villa_list = [];
			foreach ($my_task as $key => $value) {
				$villa_list[$value["villa_code"]] = true;
			}
			$villa_list = array_keys($villa_list);
			$postData["villa_code"] = $villa_list;
		}
		
		if(isset($villa_list) AND empty($villa_list)) {
			$chat_group = [];
		} else {
			$chat_group = $this->TransactionVillaGuestChatLogModel->get_chat_group(coalesce($postData["villa_code"]));
		}

    foreach ($chat_group as $key => $value) {
      $last_read = $this->ChatReadLogModel->getOne([
        "transaction_id" => $value["transaction_id"],
        "pic" => $this->get_username(),
      ]);
      $latest_message = $this->TransactionVillaGuestChatLogModel->getAll([
        "villa_code" => $value["villa_code"],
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

      $chat_group[$key]['latest_message'] = $latest_message[0]["comment"] ?? null;
      $chat_group[$key]['sender'] = $latest_message[0]["pic"] ?? null;
      $chat_group[$key]['latest_date'] = !empty($latest_message[0]["date_inserted"]) ? local_time($latest_message[0]["date_inserted"]) : null;
      $chat_group[$key]['unread_count'] = $unread_count;
    }
    usort($chat_group, function($a, $b) {
      return $a["latest_date"] < $b["latest_date"];
    });
    
    return $chat_group;
  }

  public function list_guest_chat() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_list_guest_chat"), [
      "postData" => $postData,
      "option" => []
    ]);

    return $result;
  }
  public function _sse_guest_chat($postData) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    set_time_limit(0);

    $i = 0;
    while(true) {
      $data = $this->_list_guest_chat($postData);

      echo "id: " . $i . PHP_EOL;
      echo "data: " . json_encode($data) . PHP_EOL;
      echo PHP_EOL;
      ob_flush();
      flush();

      $i++;
      sleep(3);
    }
  }
  public function sse_guest_chat() {
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);
    // dd($postData);

    $this->_sse_guest_chat($postData);
  }
//===================================================================================================
  public function test_guest() {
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
    if(!empty($filter["transaction_id"])) {
      $transaction = $this->TransactionVillaModel->getOne(["id" => $filter["transaction_id"]]);
      $filter["villa_code"] = $transaction["villa_code"];
      unset($filter["transaction_id"]);
    }
    $option = [
      "limit"    => isset($custom_option["limit"]) ? $custom_option["limit"] : 20,
    ];

    $this->ChatReadLogModel->log_read_guest(
      $postData["transaction_id"], 
      $this->get_username(), 
      empty($postData["starting_date"]) ? date("Y-m-d H:i:s") : $postData["starting_date"]
    );

    $list = $this->TransactionVillaGuestChatLogModel->getAll($filter, $option);  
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
  public function sse_guest() {
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);

    $this->_sse_guest($postData);
  }
//===================================================================================================
  public function _create_guest_chat($postData) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
		
    $employee = $this->ApiToken->get_employee_info($token);

    // $this->NotificationMessageModel->guest_chat_push([
    //   "username" => $employee["username"],
    //   "user_id" => $employee["employee_id"],
    //   "user_type" => 1,
    //   "comment" => !empty($postData["comment"]) ? $postData["comment"] : 'image sent',
    //   "transaction_id" => $postData["transaction_id"],
    // ]);

    $chat = [
      "transaction_id" => $postData["transaction_id"],
      "comment" => $postData["comment"] ?? '',
      "dir_image" => $postData["dir_image"] ?? '',
      "pic" => $this->get_username(),
      "reply_id" => $postData["reply_id"] ?? '',
      "reply_type" => $postData["reply_type"] ?? '',
    ];
    $result = $this->TransactionVillaGuestChatLogModel->insert($chat);

    return !empty($result);
  }

  public function create_guest_chat() {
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
//===================================================================================================
  public function _list_chat_member($postData) {
    $filter = [
      "department" => $postData["department"],
      "villa_code" => $postData["villa_code"] ?? '',
      "maintenance_no" => $postData["maintenance_no"] ?? '',
    ];
    $result = $this->ChatLogModel->get_chat_member($filter);

    return $result;
  }

  public function list_chat_member() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_list_chat_member"), [
      "postData" => $postData,
      "option" => []
    ]);

    return $result;
  }
  //===================================================================================================
  public function _list_image($postData) {
    $filter = [
      "department" => $postData["department"],
      "villa_code" => $postData["villa_code"] ?? '',
      "maintenance_no" => $postData["maintenance_no"] ?? '',
      "pic" => $postData["pic"] ?? '',
    ];
    $filter = filter_null($filter);
    $filter["dir_image <>"] = '';
    $result = $this->ChatLogModel->get($filter);
    $images = array_map(function($item) {
      return $item["dir_image"];
    }, $result);

    return $images;
  }

  public function list_image() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_list_image"), [
      "postData" => $postData,
      "option" => []
    ]);

    return $result;
  }
//===================================================================================================
  public function _list_guest_image($postData) {
    $filter = [
      "transaction_id" => $postData["transaction_id"],
    ];
    $filter = filter_null($filter);
    $filter["dir_image <>"] = '';
    $result = $this->TransactionVillaGuestChatLogModel->get($filter);
    $images = array_map(function($item) {
      return $item["dir_image"];
    }, $result);

    return $images;
  }

  public function list_guest_image() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_list_guest_image"), [
      "postData" => $postData,
      "option" => []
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
