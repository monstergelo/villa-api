<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_report extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->load->model('UserInfoModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('TransactionBookingModel');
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
	public function _financial($postData, $root = true) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionVillaModel->report_financial($filter);

		if(empty($list)) {
			return [];
		}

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

		$previous = [];
		if($root) {
			$postData_previous = $postData;
			$postData_previous["start_date"] = date("Y-m-d", strtotime($postData["start_date"]." -1 month"));
			$postData_previous["end_date"] = date("Y-m-t", strtotime($postData["start_date"]." -1 month"));
			$previous = $this->_financial($postData_previous, false);
			$previous = !empty($previous) ? $previous["data"] : null;
			unset($previous["list"]);
			unset($previous["previous"]);
		}

		return [
			"data" => [
				"list" => $list,
				"total_income" => $total_income,
				"total_expense" => $total_expense,
				"tota_profit" => $tota_profit,
				"previous" => $previous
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
	public function _purchasing($postData, $root = true) {
		$filter = [
			"invoice_date >=" => $postData["start_date"],
			"invoice_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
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

			if(!empty($postData["merchant_code"])) {
				$valid = ($valid AND strtolower($item["merchant_code"]) == strtolower($postData["merchant_code"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b > $a;
		});

		$previous = [];
		if($root) {
			$postData_previous = $postData;
			$postData_previous["start_date"] = date("Y-m-d", strtotime($postData["start_date"]." -1 month"));
			$postData_previous["end_date"] = date("Y-m-t", strtotime($postData["start_date"]." -1 month"));
			$previous = $this->_purchasing($postData_previous, false);
			$previous = $previous["data"];
			unset($previous["list"]);
			unset($previous["previous"]);
		}

		return [
			"data" => [
				"list" => $list,
				"total" => $total,
				"total_tunai" => $total_tunai,
				"total_transfer" => $total_transfer,
				"previous" => $previous,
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
	public function _housekeeping($postData, $root = true) {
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

			if(isset($postData["status"]) AND $postData["status"] !== '') {
				$valid = ($valid AND strtolower($item["status"]) == strtolower($postData["status"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b["transaction_date"] > $a["transaction_date"];
		});

		$previous = [];
		if($root) {
			$postData_previous = $postData;
			$postData_previous["start_date"] = date("Y-m-d", strtotime($postData["start_date"]." -1 month"));
			$postData_previous["end_date"] = date("Y-m-t", strtotime($postData["start_date"]." -1 month"));
			$previous = $this->_housekeeping($postData_previous, false);
			$previous = $previous["data"];
			unset($previous["list"]);
			unset($previous["previous"]);
		}

		return [
			"data" => [
				"list" => $list,
				"total_schedule" => $total_schedule,
				"total_request" => $total_request,
				"previous" => $previous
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
	public function _engineering($postData, $root = true) {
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

			if(isset($postData["status"]) AND $postData["status"] !== '') {
				$valid = ($valid AND strtolower($item["status"]) == strtolower($postData["status"]));
			}

			return $valid;
		});
		usort($list, function($a, $b) {
			$b["transaction_date"] > $a["transaction_date"];
		});

		$previous = [];
		if($root) {
			$postData_previous = $postData;
			$postData_previous["start_date"] = date("Y-m-d", strtotime($postData["start_date"]." -1 month"));
			$postData_previous["end_date"] = date("Y-m-t", strtotime($postData["start_date"]." -1 month"));
			$previous = $this->_engineering($postData_previous, false);
			$previous = $previous["data"];
			unset($previous["list"]);
			unset($previous["previous"]);
		}

		return [
			"data" => [
				"list" => $list,
				"total_schedule" => $total_schedule,
				"total_request" => $total_request,
				"previous" => $previous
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
//=================================================================
	public function _service($postData, $root = true) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionBookingModel->getAll($filter);
		$guest = $this->TransactionVillaModel->getAll([]); $guest = array_column($guest, null, "guest_email");
		

		$temp = [];
		$service_count = [];
		foreach ($list as $key => $value) {
			$temp[] = [
				"transaction_date" => $value["transaction_date"],
				"villa_code" => $value["villa_code"],
				"villa_name" => $value["villa_name"],
				"guest_name" => $value["guest_name"],
				"guest_email" => $value["guest_email"],
				"phone_number" => !empty($guest[$value["guest_email"]]) 
					? $guest[$value["guest_email"]]["guest_phone_number"] 
					: "",
				"service_type" => $value["service_type"],
			];

			$service = explode(",",$value["service_type"]);
			foreach ($service as $key2 => $s) {
				if(empty($service_count[$s])) {
					$service_count[$s] = [
						"name" => $s,
						"value" => 0,
					];
				}
				$service_count[$s]["value"] = $service_count[$s]["value"] + 1;
			}
		}
		$service_count = array_values($service_count);
		$list = $temp;

		//filter
		$list = array_filter($list, function($item) use($postData){
			$valid = true;
			
			if(!empty($postData["service_type"])) {
				$valid = ($valid AND strpos($item["service_type"], $postData["service_type"]) !== false);
			}

			return $valid;
		});

		//sort
		usort($list, function($a, $b) {
			return $b["transaction_date"] > $a["transaction_date"];
		});

		usort($service_count, function($a, $b) {
			return $b > $a;
		});

		$max_service = !empty($service_count) ? $service_count[0] : null;
		$min_service = !empty($service_count) ? $service_count[count($service_count) - 1] : null;
		$total_service = array_reduce($service_count, function($total, $current) {
			return $total + $current["value"];
		}, 0);

		$previous = [];
		if($root) {
			$postData_previous = $postData;
			$postData_previous["start_date"] = date("Y-m-d", strtotime($postData["start_date"]." -1 month"));
			$postData_previous["end_date"] = date("Y-m-t", strtotime($postData["start_date"]." -1 month"));
			$previous = $this->_service($postData_previous, false);
			$previous = $previous["data"];
			unset($previous["list"]);
			unset($previous["previous"]);
		}

		return [
			"data" => [
				"list" => $list,
				"max_service" => $max_service,
				"min_service" => $min_service,
				"total_service" => $total_service,
				"previous" => $previous
			],
			"additional" => [
				"message" => "service is successful"
			]
		];
	}
	public function service() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_service"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _villa($postData, $root = true) {
		$filter = [
		];
		$filter = filter_null($filter);
		
		$list = $this->VillaModel->getAll($filter);

		//total
		$total_available = array_reduce($list, function($total, $current) {
			if($current["status"] == '0') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);
		$total_occupied = array_reduce($list, function($total, $current) {
			if($current["status"] == '1') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);
		$total_maintenance = array_reduce($list, function($total, $current) {
			if($current["status"] == '2') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);
		$total_inactive = array_reduce($list, function($total, $current) {
			if($current["status"] == '9') {
				return $total += 1;
			} else {
				return $total;
			}
		}, 0);

		$temp = [];
		foreach ($list as $key => $value) {
			$temp[] = [
				"villa_code" => $value["code"],
				"villa_name" => $value["name"],
				"owner_name" => "John Doe",
				"address" => $value["geolocation_name"],
				"status" => $value["status"],
			];
		}
		$list = $temp;

		return [
			"data" => [
				"list" => $list,
				"total_available" => $total_available,
				"total_occupied" => $total_occupied,
				"total_maintenance" => $total_maintenance,
				"total_inactive" => $total_inactive,
			],
			"additional" => [
				"message" => "villa is successful"
			]
		];
	}
	public function villa() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_villa"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _guest($postData, $root = true) {
		$filter = [];
		$filter = filter_null($filter);
		
		$list = $this->TransactionVillaModel->report_guest($filter);

		//total
		$max_villa_name = null;
		$max_villa = array_reduce($list, function($total, $current) use(&$max_villa_name) {
			if($current["villa_booking_count"] > $total) {
				$max_villa_name = $current["guest_name"];
				return $total = $current["villa_booking_count"];
			} else {
				return $total;
			}
		}, 0);
		$max_service_name = null;
		$max_service = array_reduce($list, function($total, $current) use(&$max_service_name) {
			if($current["service_booking_count"] > $total) {
				$max_service_name = $current["guest_name"];
				return $total = $current["service_booking_count"];
			} else {
				return $total;
			}
		}, 0);
		$max_request_name = null;
		$max_request = array_reduce($list, function($total, $current) use(&$max_request_name) {
			if($current["request_count"] > $total) {
				$max_request_name = $current["guest_name"];
				return $total = $current["request_count"];
			} else {
				return $total;
			}
		}, 0);

		return [
			"data" => [
				"list" => $list,
				"max_villa_name" => $max_villa_name,
				"max_service_name" => $max_service_name,
				"max_request_name" => $max_request_name,
			],
			"additional" => [
				"message" => "guest is successful"
			]
		];
	}
	public function guest() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_guest"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _villa_booking($postData, $root = true) {
		$mock_platform = 'Airbnb';

		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		$filter = filter_null($filter);
		
		$list = $this->TransactionVillaModel->getAll($filter);

		$total_villa_booking = count($list);
		$total_villa = [];
		foreach ($list as $key => $value) {
			if(empty($total_villa[$value["villa_code"]])) {
				$total_villa[$value["villa_code"]] = [
					"villa_code" => $value["villa_code"],
					"villa_name" => $value["villa_name"],
					"value" => 0,
				];
			}
			$total_villa[$value["villa_code"]]["value"]++;
		}

		$temp = [];
		foreach ($list as $key => $value) {
			$temp[] = [
				"transaction_date" => $value["transaction_date"],
				"booking_platform" => $mock_platform,
				"villa_code" => $value["villa_code"],
				"villa_name" => $value["villa_name"],
				"guest_name" => $value["guest_name"],
				"guest_email" => $value["guest_email"],
				"guest_phone_number" => $value["guest_phone_number"],
				"check_in" => $value["check_in"],
				"check_out" => $value["check_out"],
			];
		}
		$list = $temp;

		usort($list, function($a, $b) {
			$b["transaction_date"] > $a["transaction_date"];
		});

		usort($total_villa, function($a, $b) {
			$b["value"] > $a["value"];
		});
		$total_villa = array_values($total_villa);
		$max_villa = !empty($total_villa) ? $total_villa[0]["villa_name"] : null;


		return [
			"data" => [
				"list" => $list,
				"total_villa_booking" => $total_villa_booking,
				"max_villa" => $max_villa,
				"max_platform" => $mock_platform
			],
			"additional" => [
				"message" => "villa_booking is successful"
			]
		];
	}
	public function villa_booking() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_villa_booking"), [
			"postData" => $postData,
		]);

		return $result;
	}
//============================================================

}
