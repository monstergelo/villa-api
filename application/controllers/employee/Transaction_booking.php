<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
    $this->load->model('VillaModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('TransactionBookingServiceModel');
    $this->load->model('TransactionVillaModel');
    $this->model = $this->TransactionBookingModel;

    $this->mapping = [
      "status" => [
        "0" => "guest entry",
        "1" => "wait confirmation",
        "2" => "confirmation",
        "3" => "on progress",
        "4" => "done",
        "9" => "reject",
      ]
    ]; 

    $this->relation = [
      [
        "name"  => "transaction_booking_service",
        "model" => $this->TransactionBookingServiceModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_villa",
        "model" => $this->TransactionVillaModel,
        "type"  => "single",
        "from"  => ["guest_email", "villa_code", "room_no"],
        "to"    => ["guest_email", "villa_code", "room_no"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => ["code"],
        "to"    => ["villa_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "villa_name" => null,
        "villa_code" => null,
        "transaction_date" => null,
        "transaction_no" => null,
        "guest_email" => null,
        "guest_name" => null,
        "room_no" => null,
        "service_type" => null,
        "status" => null,
        "notes" => null,
        "transaction_villa" => null
      ],
      "detail" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "guest_email" => null,
        "guest_name" => null,
        "villa_code" => null,
        "villa_name" => null,
        "room_no" => null,
        "status" => null,
        "notes" => null,
        "transaction_booking_service" => null,
        "transaction_villa" => null,
        "villa" => null,
      ]
    ];
	}
//========================================================================================
	public function _summary($postData) {
		$filter = [
			"transaction_date >=" => $postData["start_date"],
			"transaction_date <=" => $postData["end_date"],
			"villa_code" => $postData["villa_code"],
		];
		
		$list = $this->model->summary($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "summary is successful"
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
		
		return parent::_list($postData, [
			"order_by" => "transaction_date",
			"order" => "desc"
		]);
	}
//========================================================================================
	public function _service_list($postData) {
		$filter = [
			"v.code" => $postData["villa_code"],
		];
		
		$list = $this->VillaServiceModel->service_list($filter);

		return [
			"data" => $list,
			"additional" => [
				"message" => "service_list is successful"
			]
		];
	}
	public function service_list() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_service_list"), [
			"postData" => $postData,
		]);

		return $result;
	}
}
