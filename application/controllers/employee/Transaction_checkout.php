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
		];
		
		$list = $this->model->monthly_summary($filter);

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
				$list[] = [
					"year"				=> "2024",
					"monthly"			=> $value,
					"villa_code" 	=> $villa["code"],
					"villa_name" 	=> $villa["name"],
					"total"				=> rand(1000000, 20000000)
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
				"utilities"				=> rand(1000000, 20000000),
				"maintenance"			=> rand(1000000, 20000000),
				"others" 					=> rand(1000000, 20000000),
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
				"management_fee"	=> rand(1000000, 20000000),
				"ff_and_e"				=> rand(1000000, 20000000),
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
					"total"				=> rand(1000000, 20000000)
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
