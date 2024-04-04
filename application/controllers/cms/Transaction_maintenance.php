<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_maintenance extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('TransactionMaintenanceModel');
    $this->load->model('TransactionMaintenanceToDoModel');
    $this->load->model('VillaModel');
    $this->model = $this->TransactionMaintenanceModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [

    ];

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "villa_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_maintenance_to_do",
        "model" => $this->TransactionMaintenanceToDoModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "create" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "villa_code" => null,
        "villa_name" => null,
        "type" => null,
        "requestor_name" => null,
        "department" => null,
        "category" => null,
        "repeat_type" => null,
        "priority" => null,
        "description" => null,
        "provider_employee_code" => null,
        "receiver_employee_code" => null,
        "cost" => null,
        "status" => null,
      ],
      "list" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "category" => null,
        "type" => null,
        "provider_employee_code" => null,
        "receiver_employee_code" => null,
        "priority" => null,
        "description" => null,
        "status" => null,
      ],
      "detail" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "villa_code" => null,
        "villa_name" => null,
        "type" => null,
        "requestor_name" => null,
        "department" => null,
        "category" => null,
        "repeat_type" => null,
        "priority" => null,
        "description" => null,
        "provider_employee_code" => null,
        "receiver_employee_code" => null,
        "check_in" => null,
        "check_out" => null,
        "cost" => null,
        "status" => null,
        "villa" => null,
        "transaction_maintenance_to_do" => null
      ]
    ];
	}

  public function _create($postData) {
    $code = $this->_generate_code("m", "transaction_no");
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
