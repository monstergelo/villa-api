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
//=========================================================================================================
  public function _create_cart($merchant) {
    $code = $this->_generate_code("MO", 'invoice_no');

    $pushData = [
      "invoice_no" => $code,
      "invoice_date" => date("Y-m-d H:i:s"),
      "invoice_term" => "",
      "delivery_date" => "",
      "merchant_code" => $merchant["code"],
      "merchant_name" => $merchant["name"],
      "merchant_address" => $merchant["address"],
      "merchant_province" => $merchant["province"],
      "merchant_district" => $merchant["district"],
      "villa_code" => "",
      "villa_name" => "",
      "total" => "",
      "discount_type" => "",
      "discount" => "",
      "discount_percent" => "",
      "grand_total" => "",
      "status" => "0",
      "is_paid" => "0",
      "notes" => "",
    ];

    $insert_id = $this->TransactionMerchantOrderModel->insert($pushData);
    return  $this->TransactionMerchantOrderModel->getOne(["id" => $insert_id]);
  }
//=========================================================================================================
  public function _get_cart($merchant_code) {
    $list = $this->TransactionMerchantOrderModel->getOne(["status" => '0', "merchant_code" => $merchant_code]);

    return $list;
  }
//=========================================================================================================
  public function _add_to_cart($postData) {
    $product = $this->TransactionMerchantProductModel->getOne(["id" => $postData["product_id"]]);
    $merchant = $this->MerchantModel->getOne(["code" => $product["merchant_code"]]);

    //get cart
    $cart = $this->_get_cart($merchant["code"]);
    if(empty($cart)) {
      $cart = $this->_create_cart($merchant);
    }

    //add item
    $previous_item = $this->TransactionMerchantOrderDetailModel->getOne(["parent_id" => $cart["id"], "product_code" => $product["code"]]);
    if(empty($previous_item)) {
      $this->TransactionMerchantOrderDetailModel->insert([
        "parent_id" => $cart["id"], 
        "product_code" => $product["code"],
        "product_name" => $product["name"],
        "qty" => $postData["qty"] ?? 1,
        "unit" => $product["unit"],
        "price" => $product["price"],
      ]);
    } else {
      $this->TransactionMerchantOrderDetailModel->update([
        "id" => $previous_item["id"],
        "qty" => $postData["qty"] ?? 1,
      ]);
    }
    
    return true;
  }

  public function add_to_cart() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_add_to_cart"), [
      "postData" => $postData
    ]);
  }
//=========================================================================================================
  public function _remove_from_cart($postData) {
    $result = $this->TransactionBookingServiceModel->delete(["id" => $postData["id"]]);
    
    return [
      "data" => $result,
      "additional" => [

      ]
    ];
  }

  public function remove_from_cart() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_remove_from_cart"), [
      "postData" => $postData
    ]);
  }
//=========================================================================================================
  public function _submit($postData) {
    $result = parent::_update([
      "id" => $postData["id"],
      "status" => 1
    ]);
    
    return [
      "data" => $result,
      "additional" => [

      ]
    ];
  }

  public function submit() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);

    //guest ambil dari token
    $acl = $this->ApiToken->authenticate($token, "web");
    $guest = $this->TransactionVillaModel->getOne(["id" => $acl->username]); 

    $cart = parent::_detail([
      "guest_email" => $guest["guest_email"],
      "villa_code" => $guest["villa_code"],
      "room_no" => $guest["room_no"],
      "status" => 0,
      "transaction_date > " => $guest["check_in"],
      "transaction_date < " => $guest["check_out"],
    ]); 

    $this->FunctionWrapper(array($this, "_submit"), [
      "postData" => ["id" => $cart["id"]]
    ]);
  }
//=========================================================================================================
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