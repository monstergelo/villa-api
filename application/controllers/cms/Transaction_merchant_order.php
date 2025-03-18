<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_merchant_order extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('MerchantModel');
    $this->load->model('TransactionMerchantProductModel');
    $this->load->model('TransactionMerchantOrderModel');
    $this->load->model('TransactionMerchantOrderPaymentModel');
    $this->load->model('TransactionMerchantOrderDetailModel');
    $this->load->model('VillaModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('MerchantModel');
    $this->model = $this->TransactionMerchantOrderModel;

    $this->relation = [
      [
        "name"  => "transaction_merchant_order_detail",
        "model" => $this->TransactionMerchantOrderDetailModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [

          [
            "name"  => "merchant_product",
            "model" => $this->MerchantProductModel,
            "type"  => "one",
            "from"  => "code",
            "to"    => "product_code",
            "relation" => [],
            "cascade_delete" => false,
          ],
         

        ],

        "cascade_delete" => false,
      ],
      [
        "name"  => "merchant",
        "model" => $this->MerchantModel,
        "type"  => "one",
        "from"  => "code",
        "to"    => "merchant_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_merchant_order_payment",
        "model" => $this->TransactionMerchantOrderPaymentModel,
        "type"  => "one",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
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
        "payment_type" => null,
        "is_paid" => null,
        "notes" => null,
        "transaction_merchant_order_detail" => null,
      ],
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
        "payment_type" => null,
        "is_paid" => null,
        "notes" => null,
        "merchant" => null,
        "transaction_merchant_order_detail" => null,
        "transaction_merchant_order_payment" => null,
      ]
    ];
	}
//=========================================================================================================
public function _list($postData, $option) {
  $list = parent::_list($postData, $option);
  foreach ($list as $key => &$value) {

    $total = 0;
    if(!empty($value["transaction_merchant_order_detail"])) {
      foreach ($value["transaction_merchant_order_detail"] as $detail) {
        $total += $detail["qty"] * $detail["price"];
      }
    }

    $value["total"] = $total;
    $value["grand_total"] = $total - $value["discount"];
    unset($value["transaction_merchant_order_detail"]);
  }

  return $list;
}
//=========================================================================================================
public function createOrder() {
  $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
  $code = $this->_generate_code("MO", 'invoice_no');
  $merchant = $this->MerchantModel->getOne(["name" => $postData["merchant_name"]]);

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
    "payment_type"=> $postData['payment_type'],
    "villa_code" => $postData['villa_code'],
    "villa_name" => $postData['villa_name'],
    "total" => "",
    "discount_type" => "",
    "discount" => "",
    "discount_percent" => "",
    "grand_total" => "",
    "status" => "0",
    "is_paid" => "0",
    "notes" => "",
    'pic' => $this->get_username(),
  ];

  $insert_id = $this->TransactionMerchantOrderModel->insert($pushData);
  
  foreach ($postData['transaction_merchant_order_detail'] as $key => $value) {
    $product = $this->TransactionMerchantProductModel->getOne(["id" => $value["product_id"]]);
    $merchant = $this->MerchantModel->getOne(["code" => $product["merchant_code"]]);

    $pushDetail[] = [
      'parent_id' => $insert_id,
      'product_code' => $product['code'],
      'product_name' => $product['name'],
      'qty' => $value['qty'],
      'unit' => $product['unit'],
      'price' => $product['price'],
      'date_inserted' => date('Y-m-d h:i:s'),
      'date_last_updated' => date('Y-m-d h:i:s'),
      'pic' => $this->get_username(),

    ];
  }
  
  if(!empty($pushDetail)){
    $this->TransactionMerchantOrderDetailModel->insert_detail($pushDetail);
  }

  $result_total = $this->TransactionMerchantOrderDetailModel->getTotal($insert_id);
  if(!empty($result_total)){
    
    $updateData = [
      'invoice_term' =>$result_total->total,
      'total' => $result_total->total,
      'grand_total' => $result_total->total,
    ];

    $this->TransactionMerchantOrderDetailModel->updateGrandTotal($updateData, $insert_id);
  }


  return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
    "status" => 1,
    "message" => "order created"
  )));


}

//=========================================================================================================
public function updateOrder() {
  $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

  $deleteData = [];
  $updateData = [];

  $parent_id = $postData['parent_id'];

  $order = $postData['order'];
  $postData["id"] = $postData["parent_id"];
  unset($postData['order']);
  unset($postData["parent_id"]);

  parent::_update($postData);

  foreach ($order as $key => $value) {

    if($value['cart_id'] == ""){

      $newItem = $this->TransactionMerchantOrderDetailModel->getProduct($value['product_id']);

      $insertData[] = [
        'parent_id' => $parent_id,
        'product_code' => $newItem->code,
        'product_name' => $newItem->name,
        'qty' => $value['qty'],
        'unit' => $newItem->unit,
        'price' => $newItem->price,
        'date_inserted' => date('Y-m-d h:i:s'),
        'date_last_updated' =>  date('Y-m-d h:i:s'),
        'pic' => $this->get_username(),
      ];
      

    }else{

      $getPrice  =  $this->TransactionMerchantOrderDetailModel->getPrice($value['cart_id']);
      $price = $getPrice->price / $getPrice->qty;
      
      if ($value['qty'] == 0) {
        $deleteData[] = $value['product_id'];
      }else{
        
        $updateData[] = [
          'id' => $value['product_id'],
          'qty' => $value['qty'],
          'price' => $value['qty'] * $price 
          
        ];
      }
    }
  }

  if(!empty($insertData)){
    $this->TransactionMerchantOrderDetailModel->insert_detail($insertData);
  }
  if(!empty($deleteData)){
    $this->TransactionMerchantOrderDetailModel->delete_batch($deleteData);
  }
  if(!empty($updateData)){
    $this->TransactionMerchantOrderDetailModel->updateOrder($updateData);
  }



  return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
    "status" => 1,
    "message" => "order updated"
  )));


}



//=========================================================================================================


public function deleteOrder() {
  $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

  $list = $this->TransactionMerchantOrderModel->getOne(['id' => $postData['order_id']]);
  if(empty($list)){
    return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "order not found"
    )));
  }else{

    if($list['status'] > 1 ){
      return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "order cannot be deleted"
      )));
    }else{

      
      $this->TransactionMerchantOrderModel->deleteOrder($postData['order_id']);
      $this->TransactionMerchantOrderModel->deleteProduct($postData['order_id']);
      
    }
  }

  return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
    "status" => 1,
    "id" => $postData['order_id'],
    "message" => "order deleted"
  )));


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

  public function _detail($postData) {
    
    $data = parent::_detail($postData);

    $merch = [
      'id' => $data['id'],
      'invoice_no' => $data['invoice_no'],
      'invoice_date' => $data['invoice_date'],
      'invoice_term' => $data['invoice_term'],
      'delivery_date' => $data['delivery_date'],
      'merchant_code' => $data['merchant_code'],
      'merchant_name' => $data['merchant_name'],
      'merchant_address' => $data['merchant_address'],
      'merchant_province' => $data['merchant_province'],
      'merchant_district' => $data['merchant_district'],
      'villa_code' => $data['villa_code'],
      'villa_name' => $data['villa_name'],
      'total' => $data['total'],
      'discount_type' => $data['discount_type'],
      'discount' => $data['discount'],
      'discount_percent' => $data['discount_percent'],
      'grand_total' => $data['grand_total'],
      'status' => $data['status'],
      'payment_type' => $data['payment_type'],
      'is_paid' => $data['is_paid'],
      'notes' => $data['notes'],
      'whatsapp' => $data['merchant']['wa'],
      'email' => $data['merchant']['email'],
      'owner_name' => $data['merchant']['owner_name'],
      'address' => $data['merchant']['address'],
    ];

    $total = 0;
    if(!empty($data["transaction_merchant_order_detail"])) {
      foreach ($data["transaction_merchant_order_detail"] as $detail) {
        $total += $detail["qty"] * $detail["price"];
      }
    }

    $merch["total"] = $total;
    $merch["grand_total"] = $total - $merch["discount"];

    $resp = array_merge(
      ['status' => 1], 
      $merch,
      ['transaction_merchant_order_detail' => $data['transaction_merchant_order_detail']],
      ['transaction_merchant_order_payment' => $data['transaction_merchant_order_payment']]
    );

    return $resp;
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

      $newQty = $previous_item['qty'] + ($postData["qty"] ?? 1);
      $newPrice = $newQty * $product['price'];

      $qty = [
        
        "qty" => $newQty,
        "price" => $newPrice,
        
      ];



      $this->TransactionMerchantOrderDetailModel->update($qty, $previous_item["id"]);

      // UPDATE TOTAL PADA TABEL TRANSACTION MERCHANT ORDER
      
      $getTotalPayment = $this->TransactionMerchantOrderDetailModel->getTotalPayment($cart['id']);
      
      $updateTotal = [
        'invoice_term' => $getTotalPayment->total,
        'grand_total' => $getTotalPayment->total,
      ];

      $this->TransactionMerchantOrderDetailModel->updateOrderTotal($cart['id'], $updateTotal);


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
  public function payment() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    // Upload and fill route to postData
    $upload = [];
    foreach ($_FILES as $filename => $value) {
        $uploaded = $this->uploadimage($this->model->tablename, $filename);
        if (!isset($uploaded["err"]["file_name"])) {
            return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
                "status" => 0,
                "message" => "Upload failed"
            )));
        }

        $postData[$filename] = "upload/".$this->model->tablename."/".$uploaded["err"]["file_name"];
    }

    $getTotalPayment = $this->TransactionMerchantOrderDetailModel->getTotalPayment($postData['id']);
    $checkPayment = $this->TransactionMerchantOrderDetailModel->checkExistPayment($postData['id']);

    if (empty($checkPayment)) {
        $insertData = [
            'parent_id' => $postData['id'],
            'payment_date' => $postData['payment_date'],
            'payment_coa_type' => $postData['payment_type'],
            'payment_coa_bank' => ($postData['payment_type'] == 0) ? 0 : 1,
            'payment_coa_no' => ($postData['payment_type'] == 0) ? 0 : 1,
            'payment_coa_name' => $postData['received_name'],
            'payment_status' => $postData['payment_status'],
            'total' => $getTotalPayment->total,
            'image_dir' => $postData['image'],
            'date_inserted' => date('Y-m-d h:i:s'),
            'date_last_updated' => date('Y-m-d h:i:s'),
            'pic' => $this->get_username(),
        ];

        $this->TransactionMerchantOrderModel->insertNew($insertData);
        $this->_update(["id" => $postData['id'], "status" => "5", "is_paid" => '1']);
        return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
            "status" => 1,
            "message" => "Payment inserted successfully"
        )));
    } else {
      $updateData = [
          'parent_id' => coalesce($postData['id'], null),
          'payment_date' => coalesce($postData['payment_date'], null),
          'payment_coa_type' => coalesce($postData['payment_type'], null),
          'payment_coa_bank' => ($postData['payment_type'] == 0) ? 0 : 1,
          'payment_coa_no' => ($postData['payment_type'] == 0) ? 0 : 1,
          'payment_coa_name' => coalesce($postData['received_name'], null),
          'payment_status' => coalesce($postData['payment_status'], null),
          'total' => $getTotalPayment->total,
          'image_dir' => coalesce($postData['image'], null),
          'date_inserted' => date('Y-m-d h:i:s'),
          'date_last_updated' => date('Y-m-d h:i:s'),
          'pic' => $this->get_username(),
      ];
      $updateData = filter_null($updateData);

      $this->TransactionMerchantOrderModel->updatePayment($updateData, $checkPayment->id);  
      $this->_update(["id" => $postData['id'], "status" => "5", "is_paid" => '1']);
      return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 1,
          "message" => "Payment updated successfully"
      )));
    }
  }
//=========================================================================================================
  public function _update($postData) {
    if(isset($postData["villa_code"]) AND $postData["villa_code"] == 0) {
      $postData["villa_name"] = "Central Warehouse";
    }

    if(empty($postData["id"])) {
      throw new Exception("missing ID");
    }

    $order = $this->model->getOne(["id" => $postData["id"]]);
    if(!empty($postData["status"])){
      $not_empty = ["villa_code", "villa_name"];
      foreach ($not_empty as $key => $value) {
        if(isset($order[$value]) AND empty($order[$value])) {
          throw new Exception("$value value is missing");
        }
      }
    }

    return parent::_update($postData);
  }

//=========================================================================================================
  public function _list_villa() {
    $list = $this->VillaModel->getAll(["status <>" => 0]);
    array_unshift($list, [
      "id" => "0",
      "code" => "0",
      "name" => "Central Warehouse",
      "geolocation_name" => "",
      "status" => ""
    ]);

    return $list;
  }

  public function list_villa() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_list_villa"), []);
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
