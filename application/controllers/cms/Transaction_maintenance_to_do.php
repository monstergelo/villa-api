<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_maintenance_to_do extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('TransactionMaintenanceToDoModel');
    $this->load->model('TransactionMaintenanceModel');
    $this->model = $this->TransactionMaintenanceToDoModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [
  
    ];

    $this->relation = [
      [
        "name"  => "transaction_maintenance",
        "model" => $this->TransactionMaintenanceModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "parent_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "detail" => [
        "parent_id" => null,
        "position" => null,
        "category" => null,
        "description" => null,
        "feedback" => null,
        "status" => null,
        "transaction_maintenance" => null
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
