<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

		$this->load->model('TransactionCheckoutModel');
		$this->load->model('TransactionCheckoutHousekeepingModel');
		$this->load->model('TransactionCheckoutHousekeepingDetailModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('VillaInventoryModel');
		
    $this->model = $this->TransactionVillaModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];
	}
//=================================================================
	public function _summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
		];
		
		$list = $this->model->monthly($filter);
		$temp = [];
		foreach ($list as $key => &$value) {
			$temp[$value["year"].'-'.$value["monthly"]] = $value;
		}
		$list = $temp;

		//fill empty
		$current_date = $postData["start_date"];

		while($postData["end_date"] > $current_date) {
			$year = date("Y", strtotime($current_date));
			$month = date("n", strtotime($current_date));

			if(empty($list[$year.'-'.$month])) {
				$list[$year.'-'.$month] = [
					"year" => $year,
					"monthly" => $month,
					"total_cost" => 0,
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
				"message" => "monthly_summary is successful"
			]
		];
	}
	public function summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_summary"), [
      "postData" => $postData,
    ]);

    return $result;
	}
//=================================================================
	public function _occupancy_summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"],
		];
		
		$list = $this->model->occupancy_summary($filter);

		$filter_previous = $filter;
		$filter_previous["transaction_date >="] = date("Y-m-d", strtotime($postData["start_date"]." -1 year"));
		$filter_previous["transaction_date <="] = date("Y-m-d", strtotime($postData["end_date"]." -1 year"));
		$previous = $this->model->occupancy_summary($filter_previous);
		$list["day_available_percent"] 			= empty($previous["day_available"]) ? 0 : ($list["day_available"] - $previous["day_available"]) / $previous["day_available"]  * 100;
		$list["day_empty_percent"] 					= empty($previous["day_empty"]) ? 0 : ($list["day_empty"] - $previous["day_empty"]) / $previous["day_empty"] * 100;
		$list["day_occupied_percent"] 			= empty($previous["day_occupied"]) ? 0 : ($list["day_occupied"] - $previous["day_occupied"]) / $previous["day_occupied"] * 100;
		$list["room_paid_percent"] 					= empty($previous["room_paid"]) ? 0 : ($list["room_paid"] - $previous["room_paid"]) / $previous["room_paid"] * 100;
		$list["room_complimentary_percent"] = empty($previous["room_complimentary"]) ? 0 : ($list["room_complimentary"] - $previous["room_complimentary"]) / $previous["room_complimentary"] * 100;

		return [
			"data" => $list,
			"additional" => [
				"message" => "occupancy_summary is successful"
			]
		];
	}
	public function occupancy_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_occupancy_summary"), [
      "postData" => $postData,
    ]);

    return $result;
	}
//=================================================================
	public function _inventory_summary($postData) {
		$filter = [
			// "transaction_date >=" => $postData["start_date"],
			// "transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		
		$list = $this->model->inventory_summary($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "inventory_summary is successful"
			]
		];
	}
	public function inventory_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_inventory_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _cost_summary($postData) {
		$filter = [
			"start_date" => $postData["start_date"],
			"end_date" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		
		$list = $this->model->cost_summary($filter);
		foreach ($list as $key => &$value) {
			$value = $value + 0; //remove trailing zero
		}

		return [
			"data" => $list,
			"additional" => [
				"message" => "cost_summary is successful"
			]
		];
	}
	public function cost_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_cost_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
//=================================================================
	public function _income_summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"]
		];
		
		$list = $this->model->income_summary($filter);
		$list = [
			[
				"name" => "room_income",
				"label" => "Room",
				"value" => $list["room_income"],
			],
			[
				"name" => "service_income",
				"label" => "Other income",
				"value" => $list["service_income"]
			],
		];

		return [
			"data" => $list,
			"additional" => [
				"message" => "income_summary is successful"
			]
		];
	}
	public function income_summary() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_income_summary"), [
			"postData" => $postData,
		]);

		return $result;
	}
}
