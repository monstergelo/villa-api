<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingServiceModel');
    $this->load->model('TransactionBookingModel');
    $this->load->model('VillaServiceModel');
    $this->model = $this->TransactionBookingServiceModel;

    $this->relation = [
      [
        "name"  => "transaction_booking",
        "model" => $this->TransactionBookingModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "transaction_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_service",
        "model" => $this->VillaServiceModel,
        "type"  => "single",
        "from"  => "service_code",
        "to"    => "service_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "detail" => [
        "transaction_id" => null,
        "service_code" => null,
        "service_name" => null,
        "service_date" => null,
        "qty" => null,
        "instruction" => null,
        "villa_service" => null,
      ]
    ];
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
