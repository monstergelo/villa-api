<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_maintenance_summary extends MY_Controller {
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
	public function _work_summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"provider_employee_code" => $postData["employee_code"]
		];

		$list = $this->model->work_summary($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "work_summary is successful"
			]
		];
	}
	public function work_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_work_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//======================================================================================
	public function _housekeeping_work_summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"acl_id" => [3, 6],
		];

		$list = $this->model->division_work_summary($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "housekeeping_work_summary is successful"
			]
		];
	}
	public function housekeeping_work_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_housekeeping_work_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//======================================================================================
	public function _engineering_work_summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"acl_id" => [2, 5],
		];

		$list = $this->model->division_work_summary($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "engineering_work_summary is successful"
			]
		];
	}
	public function engineering_work_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_engineering_work_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
}
