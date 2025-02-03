<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_checkout extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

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
	public function _summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
		];
		
		$list = $this->model->monthly_summary($filter);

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
}
