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
