<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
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
        "transaction_villa" => null
      ]
    ];
	}

  public function _create($postData) {
    $code = $this->_generate_code("tb", "transaction_no");
    $postData["transaction_no"] = $code;
    $postData["transaction_date"] = date('Y-m-d H:i:s');

    return parent::_create($postData);
  }

  public function _list($postData, $option) {
    $list = parent::_list($postData, $option);
    $list = array_map(function($item) {
      $item["status_string"] = $this->mapping["status"][$item["status"]];
      $item["guest_phone_number"] = $item["transaction_villa"]["guest_phone_number"];
      unset($item["transaction_villa"]);
      
      return $item;
    }, $list);

    return $list;
  }

  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $detail["status_string"] = $this->mapping["status"][$detail["status"]];
    $detail["check_in"] = $detail["transaction_villa"]["check_in"];
    $detail["check_out"] = $detail["transaction_villa"]["check_out"];
    unset($detail["transaction_villa"]);
    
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
