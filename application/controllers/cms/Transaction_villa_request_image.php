<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_villa_request_image extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionVillaRequestModel');
    $this->load->model('TransactionVillaRequestImageModel');
    $this->model = $this->TransactionVillaRequestImageModel;

    $this->relation = [
      [
        "name"  => "transaction_villa_request",
        "model" => $this->TransactionVillaRequestModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "request_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [
      "dir_image" => null
    ];

    $this->params = [
      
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