<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_villa_request extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionVillaRequestModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('TransactionVillaRequestImageModel');
    $this->load->model('VillaModel');
    $this->model = $this->TransactionVillaRequestModel;

    $this->mapping = [
      "status" => [
        "0" => "open",
        "1" => "handed",
      ]
    ];

    $this->relation = [
      [
        "name"  => "requests",
        "model" => $this->TransactionVillaRequestModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "transaction_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_villa_request_image",
        "model" => $this->TransactionVillaRequestImageModel,
        "type"  => "single",
        "from"  => "request_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_villa",
        "model" => $this->TransactionVillaModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "transaction_id",
        "relation" => [
          [
            "name"  => "villa",
            "model" => $this->VillaModel,
            "type"  => "single",
            "from"  => "code",
            "to"    => "villa_code",
            "relation" => [],
            "cascade_delete" => false,
          ],
        ],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "guest_id" => null,
        "villa_name" => null,
        "guest_name" => null,
        "check_in" => null,
        "check_out" => null,
        "done_count" => null,
        "request_count" => null,
      ],
      "detail" => [
        "transaction_id" => null,
        "request_date" => null,
        "description" => null,
        "transaction_villa" => null,
        "requests" => null
      ]
    ];
	}

  public function _list($postData = [], $option = []) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    if(strtolower($employee["department"]) == 'customer_service'){
      $postData["villa_code"] = $employee["villa_code"];
    }

    $model_field = array_to_associative($this->model->field);
		if(!empty($postData["villa_code"])) {
			$postData["v.code"] = $postData["villa_code"];
			unset($postData["villa_code"]);
		}
		if(!empty($postData["villa_id"])) {
			$postData["v.id"] = $postData["villa_id"];
			unset($postData["villa_id"]);
		}
    $filter = $postData ?? [];
    $filter = filter_null($filter);
    $list = $this->TransactionVillaRequestModel->getList($filter, $option);
    return $list;
  }

  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $detail = [
      "villa_name" => $detail["transaction_villa"]["villa"]["name"] ?? '',
      "villa_province" => $detail["transaction_villa"]["villa"]["province"] ?? '',
      "villa_city" => $detail["transaction_villa"]["villa"]["district"] ?? '',
      "villa_num_bedrooms" => $detail["transaction_villa"]["villa"]["num_bedrooms"] ?? '',

      "guest_id" => $detail["transaction_villa"]["id"],
      "guest_name" => $detail["transaction_villa"]["guest_name"],
      "guest_phone_number" => $detail["transaction_villa"]["guest_phone_number"],
      "check_in" => $detail["transaction_villa"]["check_in"],
      "check_out" => $detail["transaction_villa"]["check_out"],
      "guest_email" => $detail["transaction_villa"]["guest_email"],

      "requests" => array_map(function($item) {
        return [
          "code" => $item["id"],
          "title" => $item["description"],
          "status" => $this->mapping["status"][$item["status"]],
        ];
      }, $detail["requests"])
    ];

    return $detail;
  }
  
}


//======================================================================
// CONTOH
//======================================================================
// $this->relation = [
//   [
//     "name"  => "service_description",
//     "model" => $this->ServiceDescriptionModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
//   [
//     "name"  => "service_image",
//     "model" => $this->ServiceImageModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
// ];

// $this->params = [
//   "list" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "create" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "update" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "detail" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ]
// ];

// $this->file = [
//   "dir_image" => null
// ];

/* End of file Villa.php */
