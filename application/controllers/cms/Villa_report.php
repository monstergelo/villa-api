<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_report extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->load->model('UserInfoModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('TransactionMaintenanceModel');
    $this->load->model('TransactionMerchantOrderPaymentModel');
		
    $this->model = $this->VillaModel ;

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "parent_id",
        "relation" => [],
        "cascade_delete" => false,
      ]
    ];

    $this->file = [

		];

    $this->params = [

    ];
	}
//=================================================================
	public function _financial($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionVillaModel->report_financial($filter);

		$list_length = count($list);
		$mock_expense = [];
		srand(crc32($postData["villa_code"]));
		foreach (range(0, $list_length) as $key => $value) {
			$mock_expense[] = [
				"transaction_date" 	=> $list[rand(0, $list_length-1)]["transaction_date"],
				"villa_code" 				=> $list[rand(0, $list_length-1)]["villa_code"],
				"villa_name" 				=> $list[rand(0, $list_length-1)]["villa_name"],
				"category" 					=> 'purchasing',
				"type" 							=> 'expenses',
				"amount" 						=> "".rand(0, 500000),
			];
		}
		$total_income = array_reduce($list, function($total, $current) {
			return $total += $current["amount"];
		}, 0);
		$total_expense = array_reduce($mock_expense, function($total, $current) {
			return $total += $current["amount"];
		}, 0);
		$tota_profit = $total_income - $total_expense;

		$list = array_merge($list, $mock_expense);
		$list = array_filter($list, function($item) use($postData){
			$valid = true;
			
			if(!empty($postData["type"])) {
				$valid = ($valid AND strtolower($item["type"]) == strtolower($postData["type"]));
			}

			if(!empty($postData["category"])) {
				$valid = ($valid AND strtolower($item["category"]) == strtolower($postData["category"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b > $a;
		});

		return [
			"data" => [
				"list" => $list,
				"total_income" => $total_income,
				"total_expense" => $total_expense,
				"tota_profit" => $tota_profit,
			],
			"additional" => [
				"message" => "financial is successful"
			]
		];
	}
	public function financial() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_financial"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _purchasing($postData) {
		$filter = [
			"payment_date >=" => $postData["start_date"],
			"payment_date <=" => $postData["end_date"],
			// "villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionMerchantOrderPaymentModel->report_purchasing($filter);

		$total = array_reduce($list, function($total, $current) {
			return $total += $current["total"];
		}, 0);
		$total_tunai = array_reduce($list, function($total, $current) {
			if($current["type"] == 'tunai') {
				return $total += $current["total"];
			} else {
				return $total;
			}
		}, 0);
		$total_transfer = array_reduce($list, function($total, $current) {
			if($current["type"] == 'transfer') {
				return $total += $current["total"];
			} else {
				return $total;
			}
		}, 0);

		$list = array_filter($list, function($item) use($postData){
			$valid = true;
			
			if(!empty($postData["type"])) {
				$valid = ($valid AND strtolower($item["type"]) == strtolower($postData["type"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b > $a;
		});

		return [
			"data" => [
				"list" => $list,
				"total" => $total,
				"total_tunai" => $total_tunai,
				"total_transfer" => $total_transfer,
			],
			"additional" => [
				"message" => "purchasing is successful"
			]
		];
	}
	public function purchasing() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_purchasing"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _housekeeping($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"department" => "Housekeeping",
			"villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionMaintenanceModel->getAll($filter);
		$employee = $this->UserInfoModel->getAll([]); $employee = array_column($employee, null, "employee_code");

		$total_schedule = array_reduce($list, function($total, $current) {
			if($current["type"] == '1') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);
		$total_request = array_reduce($list, function($total, $current) {
			if($current["type"] == '2') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);

		$temp = [];
		foreach ($list as $key => $value) {
			$temp[] = [
				"transaction_date" => $value["transaction_date"],
				"villa_code" => $value["villa_code"],
				"villa_name" => $value["villa_name"],
				"title" => $value["title"],
				"category" => $value["type"],
				"type" => $value["category"],
				"assign_to" => !empty($employee[$value["receiver_employee_code"]]) 
					? $employee[$value["receiver_employee_code"]]["employee_name"] 
					: "",
				"deadline" => $value["check_out"],
				"status" => $value["status"],
			];
		}
		$list = $temp;

		$list = array_filter($list, function($item) use($postData){
			$valid = true;
			
			if(!empty($postData["type"])) {
				$valid = ($valid AND strtolower($item["type"]) == strtolower($postData["type"]));
			}

			if(!empty($postData["category"])) {
				$valid = ($valid AND strtolower($item["category"]) == strtolower($postData["category"]));
			}

			if(!empty($postData["staff"])) {
				$valid = ($valid AND strtolower($item["assign_to"]) == strtolower($postData["staff"]));
			}

			if(!empty($postData["status"])) {
				$valid = ($valid AND strtolower($item["status"]) == strtolower($postData["status"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b["transaction_date"] > $a["transaction_date"];
		});

		return [
			"data" => [
				"list" => $list,
				"total_schedule" => $total_schedule,
				"total_request" => $total_request,
			],
			"additional" => [
				"message" => "housekeeping is successful"
			]
		];
	}
	public function housekeeping() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_housekeeping"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _engineering($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"department" => "Engineering",
			"villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionMaintenanceModel->getAll($filter);
		$employee = $this->UserInfoModel->getAll([]); $employee = array_column($employee, null, "employee_code");

		$total_schedule = array_reduce($list, function($total, $current) {
			if($current["type"] == '1') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);
		$total_request = array_reduce($list, function($total, $current) {
			if($current["type"] == '2') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);

		$temp = [];
		foreach ($list as $key => $value) {
			$temp[] = [
				"transaction_date" => $value["transaction_date"],
				"villa_code" => $value["villa_code"],
				"villa_name" => $value["villa_name"],
				"title" => $value["title"],
				"category" => $value["type"],
				"type" => $value["category"],
				"assign_to" => !empty($employee[$value["receiver_employee_code"]]) 
					? $employee[$value["receiver_employee_code"]]["employee_name"] 
					: "",
				"deadline" => $value["check_out"],
				"status" => $value["status"],
			];
		}
		$list = $temp;

		$list = array_filter($list, function($item) use($postData){
			$valid = true;
			
			if(!empty($postData["type"])) {
				$valid = ($valid AND strtolower($item["type"]) == strtolower($postData["type"]));
			}

			if(!empty($postData["category"])) {
				$valid = ($valid AND strtolower($item["category"]) == strtolower($postData["category"]));
			}

			if(!empty($postData["staff"])) {
				$valid = ($valid AND strtolower($item["assign_to"]) == strtolower($postData["staff"]));
			}

			if(!empty($postData["status"])) {
				$valid = ($valid AND strtolower($item["status"]) == strtolower($postData["status"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b["transaction_date"] > $a["transaction_date"];
		});

		return [
			"data" => [
				"list" => $list,
				"total_schedule" => $total_schedule,
				"total_request" => $total_request,
			],
			"additional" => [
				"message" => "engineering is successful"
			]
		];
	}
	public function engineering() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_engineering"), [
			"postData" => $postData,
		]);

		return $result;
	}
//============================================================

}
