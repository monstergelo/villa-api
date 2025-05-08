<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_maintenance extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('TransactionMaintenanceModel');
    $this->load->model('TransactionMaintenanceToDoModel');
    $this->load->model('TransactionMaintenanceImageModel');
    $this->load->model('TransactionMaintenanceFeedbackImageModel');
    $this->load->model('TransactionMaintenanceFeedbackModel');
    $this->load->model('NotificationMessageModel');
    $this->load->model('VillaModel');
    $this->load->model('UserInfoModel');
    $this->load->model('AclModel');
    $this->load->model('MaintenanceToDoModel');
    $this->load->helper('function_helper');
    $this->model = $this->TransactionMaintenanceModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->restricted_role = [
      "housekeeping" => "housekeeping",
      "engineering" => "engineering",
      "spv_housekeeping" => "housekeeping",
      "spv_engineering" => "engineering",
    ];

    $this->mapping = [
      "type" => [
        "1" => "schedule",
        "2" => "request",
      ],
      "status" => [
        "-1" => "cancelled",
        "0" => "open",
        "1" => "handled",
        "2" => "done",
      ],
      "priority" => [
        "0" => "low",
        "1" => "medium",
        "2" => "high",
      ],
    ];

    $this->file = [

    ];

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "villa_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_maintenance_to_do",
        "model" => $this->TransactionMaintenanceToDoModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_maintenance_image",
        "model" => $this->TransactionMaintenanceImageModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_maintenance_feedback",
        "model" => $this->TransactionMaintenanceFeedbackModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_maintenance_feedback_image",
        "model" => $this->TransactionMaintenanceFeedbackImageModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "provider",
        "model" => $this->UserInfoModel,
        "type"  => "single",
        "from"  => "employee_code",
        "to"    => "provider_employee_code",
        "relation" => [
          [
            "name"  => "acl",
            "model" => $this->AclModel,
            "type"  => "single",
            "from"  => "id",
            "to"    => "acl_id",
            "relation" => [],
            "cascade_delete" => false,
          ]
        ],
        "cascade_delete" => false,
      ],
      [
        "name"  => "receiver",
        "model" => $this->UserInfoModel,
        "type"  => "single",
        "from"  => "employee_code",
        "to"    => "receiver_employee_code",
        "relation" => [
          [
            "name"  => "acl",
            "model" => $this->AclModel,
            "type"  => "single",
            "from"  => "id",
            "to"    => "acl_id",
            "relation" => [],
            "cascade_delete" => false,
          ]
        ],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "list" => [
        "villa" => null,
        "transaction_date" => null,
        "transaction_no" => null,
        "category" => null,
        "type" => null,
        "provider_employee_code" => null,
        "receiver_employee_code" => null,
        "provider" => null,
        "receiver" => null,
        "priority" => null,
        "title" => null,
        "description" => null,
        "status" => null,
        "check_in" => null,
        "check_out" => null,
        "date_inserted" => null,
      ],
      "detail" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "category" => null,
        "priority" => null,
        "villa_code" => null,
        "villa_name" => null,
        "type" => null,
        "requestor_name" => null,
        "department" => null,
        "repeat_type" => null,
        "title" => null,
        "description" => null,
        "provider_employee_code" => null,
        "receiver_employee_code" => null,
        "provider" => null,
        "receiver" => null,
        "check_in" => null,
        "check_out" => null,
        "cost" => null,
        "status" => null,
        "villa" => null,
        "transaction_maintenance_to_do" => null,
        "transaction_maintenance_image" => null,
        "transaction_maintenance_feedback_image" => null,
        "transaction_maintenance_feedback" => null,
        "date_inserted" => null,
      ]
    ];
	}
  protected function get_login_employee() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    return $employee;
  }

//======================================================================================
  public function _create($postData) {
    $code = $this->_generate_code("m", "transaction_no");
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
    $maintenance_template = $this->MaintenanceToDoModel->getAll(["parent_id" => $postData["template_id"]]);

    $postData["transaction_no"] = $code;
    $postData["transaction_date"] = date('Y-m-d H:i:s');
    $postData["provider_employee_code"] = $employee["employee_code"];
    $postData["villa_name"] = $villa["name"];
    $postData["requestor_name"] = "";
    $postData["department"] = "";
    $postData["repeat_type"] = "";
    $postData["cost"] = "0";
    $postData["transaction_maintenance_to_do"] = array_map(function($item) {
      return [
        "position" => $item["position"],
        "category" => $item["category"],
        "description" => $item["description"],
        "feedback" => "",
        "status" => 0
      ];
    }, $maintenance_template);

    return parent::_create($postData);
  }
//======================================================================================
  public function _update($postData) {
    if(empty($postData["id"])) {
      throw new Exception("Id not found");
    }

    $task = $this->model->getOne(["id" => $postData["id"]]);

    if(isset($postData["villa_code"])) {
      $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
      $postData["villa_name"] = $villa["name"];
    }
    
    if(isset($postData["template_id"])) {
      $this->TransactionMaintenanceToDoModel->delete(["parent_id" => $postData["id"]]);

      $maintenance_template = $this->MaintenanceToDoModel->getAll(["parent_id" => $postData["template_id"]]);
      $postData["transaction_maintenance_to_do"] = array_map(function($item) {
        return [
          "position" => $item["position"],
          "category" => $item["category"],
          "description" => $item["description"],
          "feedback" => "",
          "status" => 0
        ];
      }, $maintenance_template);
    }

    if(!empty($postData["start"])) {
      $postData["check_in"] = $postData["start"];
    }

    if(!empty($postData["end"])) {
      $postData["check_out"] = $postData["end"];
    }

    return parent::_update($postData);
  }

  public function update() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		$maintenance = $this->TransactionMaintenanceModel->getOne(["id" => $postData["id"]]);
		$employee = $this->UserInfoModel->getOne(["employee_code" => $maintenance["receiver_employee_code"]]);
    if(!empty($postData["receiver_employee_code"])) {

      $this->NotificationMessageModel->task_assign_push([
        "user_id" => $employee["id"],
        "task_id" => $maintenance["id"],
        "description" => $maintenance["title"].": ".$maintenance["description"],
        "villa_name" => $maintenance["villa_name"],
      ]);

      $postData["log_data"] = [
        "command_code" => "CHAT_LOG_REQUEST_ASSIGN",
        "description" => "assign task",
        "ref_table" => "transaction_maintenance",
        "ref_id" => $postData["id"],
      ];
    }

    if(!empty($postData["status"])) {
			$this->NotificationMessageModel->task_message_push([
        "user_id" => $employee["id"],
        "task_id" => $maintenance["id"],
        "description" => $maintenance["title"].": ".$maintenance["description"],
        "villa_name" => $maintenance["villa_name"],
        "status" => $postData["status"],
        "pic" => $maintenance["pic"],
      ]);

      $new_status = $this->mapping["status"][$postData["status"]];
      $postData["log_data"] = [
        "command_code" => "CHAT_LOG_REQUEST_STATUS",
        "description" => "status chaged to $new_status",
        "ref_table" => "transaction_maintenance",
        "ref_id" => $postData["id"],
      ];
      $_POST = $postData;
    }

    $old_feedback = $this->TransactionMaintenanceFeedbackModel->getAll(["parent_id" => $postData["id"]]);
    if(!empty($old_feedback)) {
      $old_feedback = array_column($old_feedback, "id", "category");
      
      if(!empty($postData["transaction_maintenance_feedback"])) {
        foreach ($postData["transaction_maintenance_feedback"] as $key => &$value) {
          $value["id"] = !empty($old_feedback[$value["category"]]) ? $old_feedback[$value["category"]] : null;
        }
      }
    }

    $_POST = $postData;
    
    return parent::update();
  }
//======================================================================================
  public function _list($postData, $option) {
    $employee = $this->get_login_employee();
    
    // if(in_array(strtolower($employee["department"]), array_keys($this->restricted_role))){
    //   $postData["category"] = $this->restricted_role[strtolower($employee["department"])];
    // }

    $list = parent::_list($postData, $option);
    $list = array_map(function($item) {
      $date1 = date_create($item["check_in"]);
      $date2 = date_create($item["check_out"]);
      $diff = date_diff($date1,$date2);
      $duration = $diff->format("%H:%I:%S");

      $simplified = [
        "id" => $item["id"],
        "transaction_no" => $item["transaction_no"],
        "villa_name" => $item["villa"]["name"] ?? '',
        "category" => $item["category"],
        "title" => $item["title"],
        "description" => $item["description"],
        "type" => $this->mapping["type"][$item["type"]] ?? '',
        "provider" => [
          "name" => $item["provider"]["employee_name"] ?? '',
          "profile_picture" => $item["provider"]["profile_picture"] ?? '',
          "department" => $item["provider"]["acl"]["name"] ?? '',
          "employee_code" => $item["provider_employee_code"] ?? '',
        ],
        "receiver" => [
          "name" => $item["receiver"]["employee_name"] ?? '',
          "profile_picture" => $item["receiver"]["profile_picture"] ?? '',
          "department" => $item["receiver"]["acl"]["name"] ?? '',
          "employee_code" => $item["receiver_employee_code"] ?? '',
        ],
        "start_date" => $item["check_in"],
        "deadline" => $item["check_out"],
        "start_task" => date("H:i:s", strtotime($item["check_in"])),
        "end_task" => date("H:i:s", strtotime($item["check_out"])),
        "duration" => $duration,
        "priority" => $item["priority"],
        "status" => $this->mapping["status"][$item["status"]] ?? '',
        "repeat_type" => !empty($item["repeat_type"]) ? $item["repeat_type"] : "one-time",
        "date_inserted" => $item["date_inserted"],
      ];

      if($simplified["status"] == "handled" AND empty($simplified["receiver"]["employee_code"])){
        $simplified["status"] = 'not yet';
      }

      return $simplified;
    }, $list);

    return $list;
  }
//======================================================================================
public function _personal_list($postData) {
  $employee = $this->get_login_employee();
	if(!empty($employee["villa_code"])) {
		$postData["villa_code"] = $employee["villa_code"];
	} else {
    return [];
  }

  $start_date = $postData["start_date"] ?? null;
  unset($postData["start_date"]);
  if(!empty($start_date)){
    $postData["check_out >="] = $start_date;
  }

  $end_date = $postData["end_date"] ?? null;
  unset($postData["end_date"]);
  if(!empty($start_date)){
    $end_day = strtotime($end_date. '+1 day -1 microsecond');
    $end_day = date("Y-m-d H:i:s", $end_day);
    $postData["check_in <="] = $end_day;
  }

  if(strtolower($employee["department"]) == 'engineering' OR strtolower($employee["department"]) == 'housekeeping') {
    $postData["receiver_employee_code"] = $employee["employee_code"];
  } else {
    if(in_array(strtolower($employee["department"]), array_keys($this->restricted_role))){
      $postData["department"] = $this->restricted_role[strtolower($employee["department"])];
    }
  }
  
  $list = $this->_list($postData, []);

  return $list;
}

public function personal_list() {
  $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
  $result = $this->FunctionWrapper(array($this, "_personal_list"), [
    "postData" => $postData,
  ]);

  return $result;
}
//======================================================================================
public function _personal_monthly_list($postData) {
  $year = $postData["year"] ?? date("Y");
  $month = $postData["month"] ?? date("m");
  $dates = get_dates($month, $year);

  $list = [];
  foreach ($dates as $key => $date) {
    $current_list = $this->_personal_list(["date" => $date]);
    $list[$date] = $current_list;
  }

  return $list;
}

public function personal_monthly_list() {
  $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
  $result = $this->FunctionWrapper(array($this, "_personal_monthly_list"), [
    "postData" => $postData,
  ]);

  return $result;
}
//======================================================================================
  public function _detail($postData) {
    $detail = parent::_detail($postData);
		$date1 = date_create($detail["check_in"]);
		$date2 = date_create($detail["check_out"]);
		$diff = date_diff($date1,$date2);
		$duration = $diff->format("%H:%I:%S");
    $feedback_image = array_compact($detail["transaction_maintenance_feedback_image"], "category");

    // $detail["transaction_maintenance_image"] = array_merge($detail["transaction_maintenance_image"], $detail["transaction_maintenance_feedback_image"]);
    if(!empty($detail["transaction_maintenance_feedback"])) {
      foreach ($detail["transaction_maintenance_feedback"] as $key => $value) {
        if(!in_array($value["category"], array_column($detail["transaction_maintenance_to_do"], "category"))) {
          if(empty($detail["custom_feedback"])) {
            $detail["custom_feedback"] = [];
          }
          $custom_value = $value;
          $custom_value["image"] = !empty($feedback_image[$value["category"]]) ? array_column($feedback_image[$value["category"]], "dir_image") : "";
          $detail["custom_feedback"][] = $custom_value;
        }
      }

    }

    $detail = [
      "id" => $detail["id"],
      "transaction_no" => $detail["transaction_no"],
      "category" => $detail["category"],
      "priority" => $detail["priority"],
      "provider" => [
        "name" => $detail["provider"]["employee_name"] ?? '',
        "profile_picture" => $detail["provider"]["profile_picture"] ?? '',
        "department" => $detail["provider"]["acl"]["id"] ?? '',
        "department_name" => $detail["provider"]["acl"]["name"] ?? '',
        "employee_code" => $detail["provider_employee_code"] ?? '',
      ],
      "receiver" => [
        "name" => $detail["receiver"]["employee_name"] ?? '',
        "profile_picture" => $detail["receiver"]["profile_picture"] ?? '',
        "department" => $detail["receiver"]["acl"]["id"] ?? '',
        "department_name" => $detail["receiver"]["acl"]["name"] ?? '',
        "employee_code" => $detail["receiver_employee_code"] ?? '',
      ],
      "start_date" => $detail["check_in"],
      "deadline" => $detail["check_out"],
      "start_task" => date("H:i:s", strtotime($detail["check_in"])),
      "end_task" => date("H:i:s", strtotime($detail["check_out"])),
      "duration" => $duration,
      "type" => $this->mapping["type"][$detail["type"]] ?? '',
      "villa_name" => $detail["villa"]["name"] ?? '',
      "title" => $detail["title"],
      "description" => $detail["description"],
      "status" => $this->mapping["status"][$detail["status"]] ?? '',
      "date_inserted" => $detail["date_inserted"],
      "repeat_type" => !empty($detail["repeat_type"]) ? $detail["repeat_type"] : "request",
      "custom_feedback" => !empty($detail["custom_feedback"]) ? $detail["custom_feedback"] : [],
      "transaction_maintenance_to_do" => array_reduce($detail["transaction_maintenance_to_do"], function($result, $current) use($detail) {
        $key = $current["category"];
        $val = [
          "id" => $current["id"],
          "position" => $current["position"],
          "description" => $current["description"],
          "feedback" => $current["feedback"],
          "status" => $current["status"],
        ];
        if(isset($result[$key])) {
          $result[$key]["steps"][] = $val;
        } else {
          $images = array_filter($detail["transaction_maintenance_feedback_image"], function($item) use($key) {
            return $item["category"] == $key;
          });
          $images = array_map(function($item) {
            return [
              "id" => $item["id"],
              "dir_image" => $item["dir_image"],
            ];
          }, $images);
          $feedback = array_filter($detail["transaction_maintenance_feedback"], function($item) use($key) {
            return $item["category"] == $key;
          });
          $feedback = array_map(function($item) {
            return [
              "id" => $item["id"],
              "notes" => $item["notes"],
            ];
          }, $feedback);

          $result[$key] = [
            "images" => array_values($images) ?? null,
            "feedback" => array_values($feedback)[0] ?? null,
            "steps" => [$val]
          ];
        }
        return $result;
      }, []),
      "transaction_maintenance_image" => array_map(function($item) {
        return $item["dir_image"];
      }, $detail["transaction_maintenance_image"]),
    ];

    if($detail["status"] == "handled" AND empty($detail["receiver"]["employee_code"])){
      $detail["status"] = 'not yet';
    }

    return $detail;
  }
//======================================================================================
	public function _start_task($postData) {
		if(empty($postData["id"])) {
			throw new Exception("Id not found");
		}

		$task = $this->model->getOne(["id" => $postData["id"]]);
		$current_date = date("Y-m-d");
		$check_in = date("Y-m-d", strtotime($task["check_in"]));
		$check_out = date("Y-m-d", strtotime($task["check_out"]));
		if (!($current_date >= $check_in AND $current_date <= $check_out)) {
			throw new Exception("Task not available today");
		}

		if(empty($postData["start"])) {
			$now = date("H:i:s");
		} else {
			$now = date("H:i:s", strtotime($postData["start"]));
		}
		$check_in = $check_in." ".$now;

		$updateData = [
			"id" => $postData["id"],
			"check_in" => $check_in,
		];

		return parent::_update($updateData);
	}

	public function start_task() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		// $postData["status"] = 1; //on progress

		// $new_status = $this->mapping["status"][$postData["status"]];
		// $postData["log_data"] = [
		// 	"command_code" => "CHAT_LOG_REQUEST_STATUS",
		// 	"description" => "status chaged to $new_status",
		// 	"ref_table" => "transaction_maintenance",
		// 	"ref_id" => $postData["id"],
		// ];
		// $_POST = $postData;

		$result = $this->FunctionWrapper(array($this, "_start_task"), [
			"postData" => $postData,
		]);
	
		return $result;
	}
//======================================================================================
	public function _end_task($postData) {
		if(empty($postData["id"])) {
			throw new Exception("Id not found");
		}

		$task = $this->model->getOne(["id" => $postData["id"]]);
		$current_date = date("Y-m-d");
		$check_in = date("H:i:s", strtotime($task["check_in"]));
		$check_out = date("Y-m-d", strtotime($task["check_out"]));
		if($check_in == "00:00:00" OR $task["status"] < 1) {
			throw new Exception("Task not started yet");
		}

		if($task["status"] > 1) {
			throw new Exception("Task already done");
		}

		if(empty($postData["duration"])) {
			$now = date("H:i:s");
		} else {
			$duration = date("H:i:s", strtotime($postData["duration"]));
			$hour = date("H", strtotime($duration));
			$minute = date("i", strtotime($duration));
			$second = date("s", strtotime($duration));
			$now = date("H:i:s", strtotime($task["check_in"]. " +$hour hours +$minute minutes +$second seconds"));
		}
		$check_out = $check_out." ".$now;

		$updateData = [
			"id" => $postData["id"],
			"check_out" => $check_out,
		];

		return parent::_update($updateData);
	}

	public function end_task() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		// $postData["status"] = 2; //done

		// $new_status = $this->mapping["status"][$postData["status"]];
		// $postData["log_data"] = [
		// 	"command_code" => "CHAT_LOG_REQUEST_STATUS",
		// 	"description" => "status chaged to $new_status",
		// 	"ref_table" => "transaction_maintenance",
		// 	"ref_id" => $postData["id"],
		// ];
		// $_POST = $postData;

		// $result = $this->FunctionWrapper(array($this, "_end_task"), [
		// 	"postData" => $postData,
		// ]);

		return $result;
	}
}
