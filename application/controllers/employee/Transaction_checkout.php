<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_checkout extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

		$this->load->model('VillaModel');
		$this->load->model('TransactionCheckoutDetailModel');
		$this->load->model('TransactionCheckoutModel');
    $this->model = $this->TransactionCheckoutModel;

    $this->relation = [
			[
        "name"  => "transaction_checkout_detail",
        "model" => $this->TransactionCheckoutDetailModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "transaction_no",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "detail" => [
        "transaction_no" => null,
				"transaction_date" => null,
				"villa_code" => null,
				"villa_name" => null,
				"guest_email" => null,
				"guest_name" => null,
				"check_in" => null,
				"check_out" => null,
				"cost" => null,
				"deposit" => null,
				"status" => null,
				"notes" => null,
				"transaction_checkout_detail" => null,
      ]
    ];
	}
//===================================================================
	public function _fine_summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"],
		];
		
		$list = $this->model->monthly_summary($filter);
		$temp = [];
		$villa_name = "";
		foreach ($list as $key => &$value) {
			$temp[$value["year"].'-'.$value["monthly"]] = $value;
			$villa_name = $value["villa_name"];
		}
		$list = $temp;

		//fill empty
		$current_date = $postData["start_date"];
		srand(crc32($postData["villa_code"]));
		while($postData["end_date"] > $current_date) {
			$year = date("Y", strtotime($current_date));
			$month = date("n", strtotime($current_date));

			if(empty($list[$year.'-'.$month])) {
				$list[$year.'-'.$month] = [
					"year" => $year,
					"monthly" => $month,
					"villa_code" => $postData["villa_code"],
					"villa_name" => $villa_name,
					"total" => $month % 2 == 0 ? rand(1000000, 20000000) : rand(1000000, 20000000) * $month,
				];
			}

			$current_date = date('Y-m-01', strtotime($current_date . " +1 month"));
		}

		$list = array_values($list);
		usort($list, function($a, $b) {
			if($a["year"] == $b["year"]) {
				return $a["monthly"] > $b["monthly"];
			} else {
				return $a["year"] > $b["year"];
			}
		});

		return [
			"data" => $list,
			"additional" => [
				"message" => "_fine_summary is successful"
			]
		];
	}
	public function fine_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_fine_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//===================================================================
	public function _payroll_summary($postData) {
		$villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
		
		$list = [];
		if(!empty($villa)) {
			srand(crc32($postData["villa_code"]));
			foreach (range(1, 12) as $key => $value) {
				$payroll = rand(0, 100000) * $value;
				$expenses = (rand(0, 20000000) * $value) + 1000000;
				$list[] = [
					"year"				=> "2024",
					"monthly"			=> $value,
					"villa_code" 	=> $villa["code"],
					"villa_name" 	=> $villa["name"],
					"total_payroll"					=> $payroll,
					"total_expenses"				=> $expenses,
					"correct"								=> $expenses > $payroll
				];
			}
		}

		return [
			"data" => $list,
			"additional" => [
				"message" => "payroll_summary is successful"
			]
		];
	}
	public function payroll_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_payroll_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//===================================================================
	public function _operation_summary($postData) {
		$villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
		
		$list = [];
		if(!empty($villa)) {
			srand(crc32($postData["villa_code"]));
			$list = [
				[
					"name" => "utilities",
					"label" => "Utilities",
					"value" => rand(1000000, 20000000),
				],
				[
					"name" => "maintenance",
					"label" => "Maintenance",
					"value" => rand(1000000, 20000000),
				],
				[
					"name" => "others",
					"label" => "Other Expenses",
					"value" => rand(1000000, 20000000),
				],
			];
		}



		return [
			"data" => $list,
			"additional" => [
				"message" => "operation_summary is successful"
			]
		];
	}
	public function operation_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_operation_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//===================================================================
	public function _gross_profit_summary($postData) {
		$villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
		
		$list = [];
		if(!empty($villa)) {
			srand(crc32($postData["villa_code"]));
			$list = [
				[
					"name" => "management_fee",
					"label" => "Management Fee",
					"value" => rand(1000000, 20000000),
				],
				[
					"name" => "ff_and_e",
					"label" => "FF & E",
					"value" => rand(1000000, 20000000),
				],
			];
		}

		return [
			"data" => $list,
			"additional" => [
				"message" => "gross_profit_summary is successful"
			]
		];
	}
	public function gross_profit_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_gross_profit_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//===================================================================
	public function _nett_summary($postData) {
		$villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
		
		$list = [];
		if(!empty($villa)) {
			srand(crc32($postData["villa_code"]));
			foreach (range(1, 12) as $key => $value) {
				$list[] = [
					"year"				=> "2024",
					"monthly"			=> $value,
					"villa_code" 	=> $villa["code"],
					"villa_name" 	=> $villa["name"],
					"total"				=> $value % 2 == 0 ? rand(1000000, 20000000) : rand(1000000, 20000000) * $value,
				];
			}
		}

		return [
			"data" => $list,
			"additional" => [
				"message" => "nett_summary is successful"
			]
		];
	}
	public function nett_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_nett_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
}
