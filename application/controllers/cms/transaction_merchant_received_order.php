<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_merchant_received_order extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaModel');
    $this->load->model('TransactionMerchantReceivedOrderModel');
    $this->load->model('TransactionMerchantReceivedOrderDetailModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('TransactionMerchantOrderModel');
    
    $this->model = $this->TransactionMerchantReceivedOrderModel;

    $this->relation = [
      [
        "name"  => "transaction_merchant_received_order_detail",
        "model" => $this->TransactionMerchantReceivedOrderDetailModel,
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
    $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
    $order = $this->TransactionMerchantOrderModel->getOne(["invoice_no" => $postData["reff_merchant_order_no"]]);
    $log_detail = [];

    $head = "RE";
    $postData['invoice_no'] = $this->_generate_code($head , 'invoice_no');
    $postData['invoice_date'] = !empty($postData['invoice_date']) ? $postData['invoice_date'] : date('Y-m-d h:i:s');
    $postData['villa_name'] = !empty($sender) ? $villa['name'] : '';
    $postData['merchant_code'] = !empty($order) ? $order['merchant_code'] : '';
    $postData['merchant_name'] = !empty($order) ? $order['merchant_name'] : '';

    $postData["transaction_merchant_received_order_detail"] = array_map(function($item) use(&$log_detail) {
      $product = $this->MerchantProductModel->getOne(["code" => $item["product_code"]]);
      $detail = [
        "product_code" => $product["code"],
        "product_name" => $product["name"],
        "unit" => $product["unit"],
        "qty" => $item["qty"],
      ];
      $log_detail[] = $detail;

      return $detail;
    }, $postData["transaction_merchant_received_order_detail"]);
    
    $inserted_id = parent::_create($postData);
    $push = $this->model->pushLog([
      "villa" => $villa,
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
