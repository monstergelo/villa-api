<?php

class Cron_maintenance extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
    if ( ! is_cli() ) exit('Only CLI access allowed');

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
  public function _create($postData) {
    $code = $this->_generate_code("m", "transaction_no");
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);

    if(empty($postData["template_id"]) AND coalesce($postData["type"]) == '1') {
      throw new Exception("backlog missing");
    }

    if(empty($postData["provider_employee_code"])) {
      $postData["provider_employee_code"] = $employee["employee_code"];
    }

    $postData["transaction_no"] = $code;
    $postData["transaction_date"] = !empty($postData["transaction_date"]) ? $postData["transaction_date"] : date('Y-m-d h:i:s');
    
    $postData["villa_name"] = $villa["name"];
    $postData["requestor_name"] = "";
    $postData["department"] = $postData["category"];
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
//======================================================================================
  public function create_scheduled() {
    $list = $this->MaintenanceModel->getScheduled();
    foreach ($list as $key => $value) {
      $err = false;
      $required = ["category", "name", "villa_code"];
      foreach ($required as $key1 => $field) {
        if(empty($value[$field]) OR $value[$field] == '-') {
          $err = true;
        }
      }

      if($err) {
        continue;
      }

      $insert_data = [
        "transaction_date" => date('Y-m-d'),
        "category" => $value["department"],
        "title" => $value["name"],
        "task_name" => $value["name"],
        "villa_code" => $value["villa_code"],
        "priority" => $value["priority"],
        "type" => "1",
        "description" => $value["description"],
        "check_in" => date('Y-m-d'),
        "status" => "0",
        "cost" => "0",
        "template_id" => $value["id"],
        "provider_employee_code" => "000",
        "repeat_type" => $value["repeat_type"]
      ];

      switch (strtolower($value["repeat_type"])) {
        case 'daily':
          $already_existing = $this->model->getOne([
            "type" => "1",
            "transaction_date" => date('Y-m-d'),
            "task_name" => $value["name"],
            "villa_code" => $value["villa_code"],
            "repeat_type" => $value["repeat_type"],
            "provider_employee_code" => "000"
          ]);
    
          if(empty($already_existing)) {
            $insert_data["check_out"] = date('Y-m-d', strtotime($insert_data["check_in"]. ' + 1 days'));
            $this->_create($insert_data);
          }
          break;
        
        case 'weekly':
          $current_day = date("D");
          if(strtolower($current_day) == strtolower($value["repeat_on"])) {
            $already_existing = $this->model->getOne([
              "type" => "1",
              "transaction_date" => date('Y-m-d'),
              "task_name" => $value["name"],
              "villa_code" => $value["villa_code"],
              "repeat_type" => $value["repeat_type"],
              "provider_employee_code" => "000"
            ]);
      
            if(empty($already_existing)) {
              $insert_data["check_out"] = date('Y-m-d', strtotime($insert_data["check_in"]. ' + 1 weeks'));
              $this->_create($insert_data);
            } 
          }
          break;
        
        case 'monthly':
          $current_day = date("d");
          if(ltrim($current_day, '0') == ltrim(($value["repeat_on"]), '0')) {
            $already_existing = $this->model->getOne([
              "type" => "1",
              "transaction_date" => date('Y-m-d'),
              "task_name" => $value["name"],
              "villa_code" => $value["villa_code"],
              "repeat_type" => $value["repeat_type"],
              "provider_employee_code" => "000"
            ]);
      
            if(empty($already_existing)) {
              $insert_data["check_out"] = date('Y-m-d', strtotime($insert_data["check_in"]. ' + 1 weeks'));
              $this->_create($insert_data);
            } 
          }
          break;
        
              
        case 'yearly':
          $current_day = date("m-d");
          if($current_day == $value["repeat_on"]) {
            $already_existing = $this->model->getOne([
              "type" => "1",
              "transaction_date" => date('Y-m-d'),
              "task_name" => $value["name"],
              "villa_code" => $value["villa_code"],
              "repeat_type" => $value["repeat_type"],
              "provider_employee_code" => "000"
            ]);
      
            if(empty($already_existing)) {
              $insert_data["check_out"] = date('Y-m-d', strtotime($insert_data["check_in"]. ' + 1 weeks'));
              $this->_create($insert_data);
            } 
          }
          break;
      }
    }

    echo "test";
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
