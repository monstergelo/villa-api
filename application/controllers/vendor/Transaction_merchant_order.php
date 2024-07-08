<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_merchant_order extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('MerchantModel');
    $this->load->model('TransactionMerchantProductModel');
    $this->load->model('TransactionMerchantOrderModel');
    $this->load->model('TransactionMerchantOrderDetailModel');
    $this->model = $this->TransactionMerchantOrderModel;

    $this->relation = [
      [
        "name"  => "transaction_merchant_order_detail",
        "model" => $this->TransactionMerchantOrderDetailModel,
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
      "detail" => [
        "invoice_no" => null,
        "invoice_date" => null,
        "invoice_term" => null,
        "delivery_date" => null,
        "merchant_code" => null,
        "merchant_name" => null,
        "merchant_address" => null,
        "merchant_province" => null,
        "merchant_district" => null,
        "villa_code" => null,
        "villa_name" => null,
        "total" => null,
        "discount_type" => null,
        "discount" => null,
        "discount_percent" => null,
        "grand_total" => null,
        "status" => null,
        "is_paid" => null,
        "notes" => null,
        "transaction_merchant_order_detail" => null,
      ]
    ];
	}

  public function _list($postData, $option) {
    $list = parent::_list($postData, $option);

    return $list;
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