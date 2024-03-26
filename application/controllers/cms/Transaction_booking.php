<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
    $this->load->model('TransactionBookingServiceModel');
    $this->load->model('ServiceModel');
    $this->model = $this->TransactionBookingModel;

    $this->relation = [
      [
        "name"  => "transaction_booking_service",
        "model" => $this->TransactionBookingServiceModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "id",
        "relation" => [
          [
            "name"  => "service",
            "model" => $this->ServiceModel,
            "type"  => "single",
            "from"  => "code",
            "to"    => "service_code",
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
        "transaction_date" => null,
        "transaction_no" => null,
        "guest_email" => null,
        "guest_name" => null,
        "room_no" => null,
        "service_type" => null,
        "status" => null,
        "notes" => null,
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
      ]
    ];
	}

  public function _create($postData) {
    $code = $this->_generate_code("tb", "transaction_no");
    $postData["transaction_no"] = $code;

    return parent::_create($postData);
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
