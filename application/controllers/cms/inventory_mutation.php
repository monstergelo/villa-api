<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_mutation extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaModel');
    $this->load->model('InventoryMutationModel');
    $this->load->model('InventoryMutationDetailModel');
    $this->load->model('MerchantProductModel');
    
    $this->model = $this->InventoryMutationModel;

    $this->relation = [
      [
        "name"  => "inventory_mutation_detail",
        "model" => $this->InventoryMutationDetailModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [
    ];

    $this->params = [

    ];
	}

  public function _create($postData){
    $sender = $this->VillaModel->getOne(["code" => $postData["sender_villa_code"]]);
    $receiver = $this->VillaModel->getOne(["code" => $postData["receiver_villa_code"]]);
    $log_detail = [];

    $head = "MU";
    $postData['invoice_no'] = $this->_generate_code($head , 'invoice_no');
    $postData['invoice_date'] = !empty($postData['invoice_date']) ? $postData['invoice_date'] : date('Y-m-d h:i:s');
    $postData['sender_villa_name'] = !empty($sender) ? $sender['name'] : '';
    $postData['receiver_villa_name'] = !empty($receiver) ? $receiver['name'] : '';

    $postData["inventory_mutation_detail"] = array_map(function($item) use(&$log_detail) {
      $product = $this->MerchantProductModel->getOne(["code" => $item["product_code"]]);
      $detail = [
        "product_code" => $product["code"],
        "product_name" => $product["name"],
        "unit" => $product["unit"],
        "qty" => $item["qty"],
      ];
      $log_detail[] = $detail;

      return $detail;
    }, $postData["inventory_mutation_detail"]);
    
    $inserted_id = parent::_create($postData);
    $push = $this->model->pushLog([
      "sender" => $sender,
      "receiver" => $receiver,
      "inserted_id" => $inserted_id,
      "date" => $postData['invoice_date'],
      "detail" => $log_detail
    ]);
    
    return $inserted_id;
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
