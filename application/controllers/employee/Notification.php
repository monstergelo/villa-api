<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party/google-api-php-client/vendor/autoload.php';

class Notification extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
    $this->load->model('NotificationMessageModel');
    $this->load->model('ApiToken');
    
    // $this->load->model('NotificationTokenModel');
    // $this->load->model('UserInfoModel');
    // $this->load->model('TransactionVillaModel');

    $this->model = $this->NotificationMessageModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
				"user_id" => null,
				"user_type" => null,
				"type" => null,
				"title" => null,
				"body" => null,
				"data" => null,
				"status" => null,
				"date_inserted" => null,
				"date_last_updated" => null
			]
    ];
	}
//=========================================================================================
  public function _personal_list($postData) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

		$list = [];
		$chat_notif = $this->model->chat_notification($employee["employee_id"]);
		if(!empty($chat_notif)) {
			$temp = $chat_notif[0];
			$title = "";
			foreach ($chat_notif as $key => &$value) {
				$title .= $value["message_count"] . " ". $value["title"];

				if($key < count($chat_notif) - 1) {
					$title .= ", ";
				}

			}
			$additional = (array) json_decode($temp["data"]);
			
			$temp["type"] 						= !empty($additional["type"]) ? $additional["type"] : "";
			$temp["department"] 			= !empty($additional["department"]) ? $additional["department"] : "";
			$temp["villa_code"] 			= !empty($additional["villa_code"]) ? $additional["villa_code"] : "";
			$temp["maintenance_no"] 	= !empty($additional["maintenance_no"]) ? $additional["maintenance_no"] : "";
			$temp["title"] = $title;
			$temp["description"] = $temp["body"];
			
			unset($temp["data"]);
			unset($temp["message_count"]);
			unset($temp["body"]);
		
			$list[] = $temp;
		} else {
			$list[] = [
				"id" => null,
				"type" => "chat",
				"user_id" => $employee["employee_id"],
				"username" => $employee["username"],
				"status" => '0',
				"title" => "0 New message",
				"date_inserted" => null,
			];
		}

		$assign_notif = $this->model->getAll([
			// "user_id" => $employee["employee_id"],
			"type" => ['2', '4'], 
		], [
      "order_by" => "date_inserted",
      "order" => "desc",
    ]);

		foreach ($assign_notif as $key => &$value) {
			$data = (array) json_decode($value["data"]);
			$title = $value["title"];
			if(strtolower($title) == "task assigned to you") {
				$title = "Work Added";
			}

			$value = [
				"id" => $value["id"],
				"type" => "task",
				"task_id" => $data["task_id"],
				"user_id" => $value["user_id"],
				"username" => $value["pic"],
				"status" => $value["status"],
				"title" => $title,
				"description" => $value["body"],
				"date_inserted" => $value["date_inserted"],
			];
		}

		$list = array_merge($list, $assign_notif);
		usort($list, function($a, $b) {
      if(empty($a["date_inserted"])) {
        return true;
      }

			return $a["date_inserted"] < $b["date_inserted"];
		});

    return $list;
  }

  public function personal_list() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_personal_list"), [
      "postData" => $postData
    ]);

    return $result;
  }
//=========================================================================================
	public function _update($postData) {
		if(empty($postData["id"])) {
			throw new Exception("missing ID");
		}

		$notification = $this->model->getOne(["id" => $postData["id"]]);
		if(!empty($notification["type"]) AND $notification["type"] == '1') {
			$chats = $this->model->getAll(["user_id" => $notification["user_id"], "type" => 1]);
			$updateData = array_map(function($item) {
				return [
					"id" => $item["id"],
					"status" => 0,
				];
			}, $chats);

			$this->model->update_batch($updateData);

			return [
				"data" => true,
				"additional" => [
					"message" => "Update Successful"
				]
			];
		} else {
			$filter = $postData;
			$result = parent::_update($postData);
		}


		return $result;
	}
//=========================================================================================
  public function _read_all() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    $query = $this->model->read_all($employee["employee_id"]);
    return $query;
  }

  public function read_all() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_read_all"), [
      "postData" => []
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
