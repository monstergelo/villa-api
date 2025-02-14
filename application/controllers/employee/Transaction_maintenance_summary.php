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
        "name"  => "provider",
        "model" => $this->UserInfoModel,
        "type"  => "single",
        "from"  => "employee_code",
        "to"    => "provider_employee_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "receiver",
        "model" => $this->UserInfoModel,
        "type"  => "single",
        "from"  => "employee_code",
        "to"    => "receiver_employee_code",
        "relation" => [],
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
        "requestor_name" => null,
				"repeat_type" => null,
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
		$employee = $this->get_login_employee();
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"provider_employee_code" => $employee["employee_code"],
			"villa_code" => $postData["villa_code"]
		];

		$list = $this->model->work_summary($filter);
		$list = !empty($list) ? $list : [];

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
			// "acl_id" => [3, 6],
			"department" => "Housekeeping",
			"villa_code" => $postData["villa_code"]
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
			// "acl_id" => [2, 5],
			"department" => "Engineering",
			"villa_code" => $postData["villa_code"]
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
//========================================================================================
	public function _list($postData, $option) {
		if(!empty($postData["start_date"])) {
			$postData["transaction_date >="] = $postData["start_date"];
			unset($postData["start_date"]);
		}

		if(!empty($postData["end_date"])) {
			$postData["transaction_date <="] = $postData["end_date"];
			unset($postData["end_date"]);
		}

		$list = parent::_list($postData, [
			"order_by" => [
				'(CASE WHEN STATUS = 2 THEN 100
					WHEN STATUS = "" THEN 200
					ELSE 1 END)',
				'priority',
				'status',
				'transaction_date',
			],
			"order" => [
				'ASC',
				'DESC',
				'ASC',
				'ASC',
			]
		]);

		foreach ($list as $key => &$value) {
			$value["deadline"] = $value["check_out"];
			$value["repeat_type"] = !empty($value["repeat_type"]) ? strtolower($value["repeat_type"]) : "request";
		}
		
		return $list;
	}
//========================================================================================
	public function _work_count($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];

		$list = $this->model->work_count($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "work_count is successful"
			]
		];
	}
	public function work_count() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_work_count"), [
			"postData" => $postData,
		]);

		return $result;
	}
}
