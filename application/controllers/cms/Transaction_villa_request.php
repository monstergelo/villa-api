<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_villa_request extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionVillaRequestModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('TransactionVillaRequestImageModel');
    $this->model = $this->TransactionVillaRequestModel;

    $this->relation = [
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
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "detail" => [
        "transaction_id" => null,
        "request_date" => null,
        "description" => null,
        "transaction_villa" => null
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