<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_report extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->load->model('TransactionVillaModel');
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
//============================================================

}
