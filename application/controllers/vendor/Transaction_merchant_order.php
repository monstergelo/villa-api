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
    $this->app_name = "Merchant";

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
//=====================================================================================================
  public function view_list() {
    try {
        if ($list = $this->authorizeMerchant('Merchant')) {
          $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            "order.merchant_code" => $list->user_type,
          ];
          $filter_arr = [
            "order.status" => !empty($postData["OrderStatus"]) ? $postData["OrderStatus"] : null,
            "payment.payment_status" => !empty($postData["PaymentStatus"]) ? $postData["PaymentStatus"] : null,
            "order.merchant_code" => !empty($postData["PaymentType"]) ? $postData["PaymentType"] : null,
          ];
          $filter = filter_null($filter);
          $filter_arr = filter_null($filter_arr);
          $search = !empty($postData["SearchValue"]) ? $postData["SearchValue"] : null; 
          $list = $this->TransactionMerchantOrderModel->getSearch($filter, $search, $filter_arr);
          $list_id = array_column($list, "id");
          $detail = $this->TransactionMerchantOrderDetailModel->getAll(["parent_id" => $list_id]);
          $detail = array_compact($detail, "parent_id");
          $data = [];

          if(!empty($list)){
            foreach ($list as $key => $value) {
              $payment_type = ($value['payment_type'] == 0) ? "CBD" : "COD";
              $total = 0;
              $curr_detail = !empty($detail[$value["id"]]) ? $detail[$value["id"]] : [];
              if(!empty($curr_detail)) {
                foreach ($curr_detail as $order_detail) {
                  $total += $order_detail["qty"] * $order_detail["price"];
                }
              } 

              $data[] = [
                'id' => $value['id'],
                'invoice_no' => $value['invoice_no'], 
                'payment_status' => $value['payment_status'],
                'payment_type' => $payment_type,
                'status' => $value['status'],
                'invoice_date' => $value['invoice_date'],
                'order_name' => $value['pic'],
                'villa_name' => $value['villa_name'],
                'is_paid' => $value['is_paid'],
                'total' => $total,
              ];
            }

          }
              $json = [
                'status' => 1,
                'data' => $data,
              ];

            $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($json, JSON_UNESCAPED_SLASHES));


        }
    }catch (Exception $e) {
        log_message('error', $e->getMessage());
        $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
        )));
    }

  }
//=====================================================================================================    
  public function detail_list() {
    try {
        if ($list = $this->authorizeMerchant('Merchant')) {

          $postData = json_decode(file_get_contents('php://input'), true);
          $id =  $this->db->escape_str(trim($postData['id']));


          $list = $this->TransactionMerchantOrderModel->detail($id);

          if(empty($list)){
            return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
              "status" => 0,
              "message" => "id not found"
            )));
          }

          $detailList = $this->TransactionMerchantOrderModel->detailList($id);
          $villaDetail = $this->TransactionMerchantOrderModel->villaDetail($list->villa_code);
          $phone = $this->TransactionMerchantOrderModel->phone();
          $email = $this->TransactionMerchantOrderModel->email();
        
          $data = [];
          $villa = [];
          $product = [];

          if(!empty($list)){

              $orderStatus = ($list->payment_type == 0) ? "CBD" : "COD";
              $total = 0;

              foreach ($detailList as $key => $detail) {
                $total += $detail["qty"] * $detail["price"];
              }
          
              $data = [
                'id' => $list->id,
                'invoice_no' => $list->invoice_no, 
                'payment_status' => $orderStatus,
                'status' => $list->status,
                'invoice_date' => $list->invoice_date,
                'order_name' => $list->pic,
                'villa_name' => $list->villa_name,
                'is_paid' => $list->is_paid,
                'total' => $total,
                'grand_total' => $total - $list->discount,
              ];
            
          }
          if(!empty($villaDetail)){

                  $villa = [
                    'geolocation' => $villaDetail->geolocation, 
                    'address' => $villaDetail->geolocation_name, 
                    'province' => $villaDetail->province,
                    'district' => $villaDetail->district,
                    'phone' => $phone->description,
                    'email' => $email->description,
                    'order_by' => $list->pic,
                    
                  ];
            
          }
          
          if(!empty($detailList)){
            foreach ($detailList as $key => $value) {
              $product[] = [
                'id' => $value['id'],
                'product_code' => $value['product_code'], 
                'product_name' => $value['product_name'],
                'qty' => $value['qty'],
                'unit' => $value['unit'],
                'price' => $value['price'],
                'dir_image' => $value['dir_image'],
              ];

            }
          }

            $json = [
                'status' => 1,
                'data' => [
                  'order_detail' => $data,
                  'villa_detail' => $villa,
                  'product_detail' => $product,
                ],
              ];

            $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($json, JSON_UNESCAPED_SLASHES));


        }
    }catch (Exception $e) {
        log_message('error', $e->getMessage());
        $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
        )));
    }

  }
//=====================================================================================================
  public function update_status() {
    try {
        if ($list = $this->authorizeMerchant('Merchant')) {

          $postData = json_decode(file_get_contents('php://input'), true);
          $id = $this->db->escape_str(trim(isset($postData['id']) ? $postData['id'] : ""));
          $status = $this->db->escape_str(trim(isset($postData['status']) ? $postData['status'] : ""));
          $notes = $this->db->escape_str(trim(isset($postData['notes']) ? $postData['notes'] : ""));


          $checkOrder = $this->TransactionMerchantOrderModel->cekOrder($id);
          if (empty($checkOrder)) {
            return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
              "status" => 0,
              "message" => "order id not found "
            )));
          }else{
            $data = [];

            $data = [
              'status' => $status,
              'notes' => $notes,
            ];

            if(!empty($data)){ $this->TransactionMerchantOrderModel->updateStatus($id, $data);}
          
            $status_map = [
              "0" => "entry", 
              "1" => "waiting", 
              "2" => "progress", 
              "3" => "delivery", 
              "4" => "receiver", 
              "5" => "done", 
              "9" => "reject"
            ];
            $status_string = coalesce($status_map[$status]);

            $json = [
              'status' => 1,
              'message' => 'Status Changed to '.$status_string
            ];

          $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($json, JSON_UNESCAPED_SLASHES));
        }


        }
    }catch (Exception $e) {
        log_message('error', $e->getMessage());
        $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
        )));
    }

  }
//=====================================================================================================
  public function recieved_payment() {
    try {
        if ($list = $this->authorizeMerchant('Merchant')) {

          $postData = json_decode(file_get_contents('php://input'), true);
          $id = $this->db->escape_str(trim(isset($postData['id']) ? $postData['id'] : ""));


          $checkOrder = $this->TransactionMerchantOrderModel->cekOrder($id);
          if (empty($checkOrder)) {
            return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
              "status" => 0,
              "message" => "order id not found "
            )));
          }else{

              $data = [
                'payment_status' => 2
              ];

              if(!empty($data)){ 
                $this->TransactionMerchantOrderModel->receivedOrder($data, $id);
              }

              $json = [
                'status' => 1,
                'message' => 'received successs'
              ];

            $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($json, JSON_UNESCAPED_SLASHES));
          }


        }
    }catch (Exception $e) {
        log_message('error', $e->getMessage());
        $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
        )));
    }

  }
//=====================================================================================================
  public function view_pdf() {
    try {
        if ($list = $this->authorizeMerchant('Merchant')) {

          echo 'pdf';


        }
    }catch (Exception $e) {
        log_message('error', $e->getMessage());
        $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
        )));
    }
  }
//=====================================================================================================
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