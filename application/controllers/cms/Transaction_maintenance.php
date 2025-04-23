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
    $this->load->model('VillaModel');
    $this->load->model('UserInfoModel');
    $this->load->model('NotificationMessageModel');
    $this->load->model('AclModel');
    $this->load->model('MaintenanceModel');
    $this->load->model('MaintenanceToDoModel');
    $this->model = $this->TransactionMaintenanceModel;
    $this->model_field = array_to_associative($this->model->field);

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
        "1" => "normal",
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
        "name"  => "transaction_maintenance_feedback_image",
        "model" => $this->TransactionMaintenanceFeedbackImageModel,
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
        "task_name" => null,
        "description" => null,
        "status" => null,
        "check_out" => null,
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
        "task_name" => null,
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
      ]
    ];
	}
//======================================================================================
  public function create_empty() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $code = $this->_generate_code("m", "transaction_no");
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    $postData["transaction_no"] = $code;
		$postData["transaction_date"] = date('Y-m-d h:i:s');
    $postData["provider_employee_code"] = $employee["employee_code"];

    $postData["log_data"] = [
      "command_code" => "CHAT_LOG_REQUEST_CREATE",
      "description" => "request ticket #",
      "ref_table" => "transaction_maintenance",
    ];

    $_POST = $postData;

    return parent::create_empty();
  }
//======================================================================================
  public function _create($postData) {
    $code = $this->_generate_code("m", "transaction_no");
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);

    if(empty($postData["template_id"]) AND coalesce($postData["type"]) == '1') {
      throw new Exception("backlog missing");
    }

    $postData["transaction_no"] = $code;
    $postData["transaction_date"] = date('Y-m-d h:i:s');
    $postData["provider_employee_code"] = $employee["employee_code"];
    $postData["villa_name"] = $villa["name"];
    $postData["requestor_name"] = "";
    $postData["department"] = $postData["category"];
    $postData["repeat_type"] = "";
    $postData["cost"] = "0";
    if(!empty($postData["template_id"])) {
      $maintenance_template = $this->MaintenanceToDoModel->getAll(["parent_id" => $postData["template_id"]]);
      $maintenance = $this->MaintenanceModel->getOne(["id" => $postData["template_id"]]);

      $postData["task_name"] = coalesce($maintenance['name']);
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

    return parent::_create($postData);
  }

  public function create() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["log_data"] = [
      "command_code" => "CHAT_LOG_REQUEST_CREATE",
      "description" => "request ticket #",
      "ref_table" => "transaction_maintenance",
    ];
    $_POST = $postData;

    return parent::create();
  }
//======================================================================================
  public function _update($postData) {
    if(empty($postData["id"])) {
      throw new Exception("Id not found");
    }

    $old_task = $this->model->getOne(["id" => $postData["id"]]); 

    if(empty($old_task["provider_employee_code"])) {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);
      $employee = $this->ApiToken->get_employee_info($token);
      $postData["provider_employee_code"] = $employee["employee_code"];
    }

    if(isset($postData["villa_code"])) {
      $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
      $postData["villa_name"] = $villa["name"];
    }

    if(isset($postData["category"])) {
      $postData["department"] = $postData["category"];
    }
    
    if(!empty($postData["template_id"])) {
      $this->TransactionMaintenanceToDoModel->delete(["parent_id" => $postData["id"]]);

      $maintenance_template = $this->MaintenanceToDoModel->getAll(["parent_id" => $postData["template_id"]]);
      $maintenance = $this->MaintenanceModel->getOne(["id" => $postData["template_id"]]);
      $postData["transaction_maintenance_to_do"] = array_map(function($item) {
        return [
          "position" => $item["position"],
          "category" => $item["category"],
          "description" => $item["description"],
          "feedback" => "",
          "status" => 0
        ];
      }, $maintenance_template);
      $postData["task_name"] = $maintenance['name'];
    } else if(isset($postData["template_id"]) AND empty($postData["template_id"])) {
      $this->TransactionMaintenanceToDoModel->delete(["parent_id" => $postData["id"]]);
    }

    if(isset($postData["repeat_type"]) AND empty($postData["repeat_type"])) {
      $postData["repeat_type"] = 'NULL';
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
      $_POST = $postData;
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
  
    return parent::update();
  }
//======================================================================================
  public function _list($postData, $option) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    if(strtolower($employee["department"]) == 'customer_service'){
      $postData["villa_code"] = $employee["villa_code"];
    }

    $list = parent::_list($postData, $option);
    $list = array_map(function($item) {
      $simplified = [
        "id" => $item["id"],
        "transaction_date" => $item["transaction_date"],
        "transaction_no" => $item["transaction_no"],
        "villa_name" => $item["villa"]["name"]  ?? '',
        "category" => $item["category"],
        "title" => $item["title"],
        "task_name" => $item["task_name"],
        "description" => $item["description"],
        "type" => $this->mapping["type"][$item["type"]] ?? '',
        "provider" => [
          "name" => $item["provider"]["employee_name"]  ?? '',
          "department" => $item["provider"]["acl"]["name"]  ?? '',
          "employee_code" => $item["provider_employee_code"]  ?? '',
        ],
        "receiver" => [
          "name" => $item["receiver"]["employee_name"]  ?? '',
          "department" => $item["receiver"]["acl"]["name"] ?? '',
          "employee_code" => $item["receiver_employee_code"]  ?? '',
        ],
        "deadline" => $item["check_out"],
        "priority" => $this->mapping["priority"][$item["priority"]] ?? '',
        "status" => $this->mapping["status"][$item["status"]] ?? '',
      ];

      return $simplified;
    }, $list);

    return $list;
  }
//======================================================================================
  public function _detail($postData) {
    $detail = parent::_detail($postData);
    if(empty($detail)) {
      throw new Exception("transaction maintenance not found");
    }

    $todo = array_reduce($detail["transaction_maintenance_to_do"], function($result, $current) use($detail) {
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
          "category" => $current["category"] ?? null,
          "images" => array_values($images) ?? null,
          "feedback" => array_values($feedback)[0] ?? null,
          "steps" => [$val]
        ];
      }
      return $result;
    }, []);
    $todo = array_values($todo);

    $detail = [
      "id" => $detail["id"],
      "transaction_date" => $detail["transaction_date"],
      "transaction_no" => $detail["transaction_no"],
      "category" => $detail["category"],
      "priority" => $this->mapping["priority"][$detail["priority"]] ?? '',
      "provider" => [
        "name" => $detail["provider"]["employee_name"] ?? '',
        "department" => $detail["provider"]["acl"]["name"] ?? '',
        "employee_code" => $detail["provider_employee_code"] ?? '',
      ],
      "receiver" => [
        "name" => $detail["receiver"]["employee_name"] ?? '',
        "department" => $detail["receiver"]["acl"]["name"] ?? '',
        "employee_code" => $detail["receiver_employee_code"] ?? '',
      ],
      "check_in" => $detail["check_in"],
      "check_out" => $detail["check_out"],
      "type" => $this->mapping["type"][$detail["type"]] ?? '',
      "villa_name" => $detail["villa"]["name"] ?? '',
      "title" => $detail["title"],
      "task_name" => $detail["task_name"],
      "description" => $detail["description"],
      "repeat_type" => $detail["repeat_type"],
      "status" => $this->mapping["status"][$detail["status"]] ?? '',
      "transaction_maintenance_to_do" => $todo,
      "transaction_maintenance_image" => array_map(function($item) {
        return [
          "id" => $item["id"],
          "dir_image" => $item["dir_image"],
        ];
      }, $detail["transaction_maintenance_image"]),
    ];

    return $detail;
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
