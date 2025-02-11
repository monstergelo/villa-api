<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_inventory extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaInventoryModel');
    $this->load->model('VillaInventoryLogModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('VillaModel');
    $this->model = $this->VillaInventoryModel;

    $this->file = [
    
    ];

    $this->relation = [

    ];

    $this->params = [
      "list" => [
        "villa_code" => null,
        "villa_name" => null,
        "category" => null,
        "subcategory" => null,
        "code" => null,
        "name" => null,
        "unit" => null,
        "qty" => null,
        "status" => null,
        "date_last_updated" => null,
      ],
      "detail" => [
        "villa_code" => null,
        "villa_name" => null,
        "category" => null,
        "subcategory" => null,
        "code" => null,
        "name" => null,
        "unit" => null,
        "qty" => null,
        "status" => null,
        "date_last_updated" => null,
        "villa_inventory_log" => null,
      ],
    ];
	}

//=================================================================
	public function _list($postData, $option) {
		unset($postData["start_date"]);
		unset($postData["end_date"]);

		$list = parent::_list($postData, $option);
		if(isset($postData["status"]) AND $postData["status"] == '0') {
			$filter = $postData;
			$filter["status"] = 1;
			$actual = parent::_list($filter, null);
			$actual = array_column($actual, null, "code");

			foreach ($list as $key => &$value) {
				$actual_qty = !empty($actual[$value["code"]]) ? $actual[$value["code"]]["qty"] : 0;
				$value["actual_qty"] = $actual_qty;
			}
		}

		return $list;
	}
//=================================================================
	public function _cctv_list($postData) {
		$filter = [
			"villa_code" => $postData["villa_code"]
		];
		
		$list = [
			[
				"date" => "2024-07-22",
				"division" => "cctv.com/1234",
			],
			[
				"date" => "2024-07-21",
				"division" => "cctv.com/1233",
			],
			[
				"date" => "2024-07-20",
				"division" => "cctv.com/1232",
			],
			[
				"date" => "2024-07-19",
				"division" => "cctv.com/1231",
			],
			[
				"date" => "2024-07-18",
				"division" => "cctv.com/1229",
			],
		];

		return [
			"data" => $list,
			"additional" => [
				"message" => "cctv_list is successful"
			]
		];
	}
	public function cctv_list() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		
		$result = $this->FunctionWrapper(array($this, "_cctv_list"), [
			"postData" => $postData,
		]);

		return $result;
	}
}
