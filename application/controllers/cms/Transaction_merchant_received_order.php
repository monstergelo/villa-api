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
      "list" => [
        "villa_code" => null,
        "villa_name" => null,
        "invoice_no" => null,
        "invoice_date" => null,
        "merchant_code" => null,
        "merchant_name" => null,
        "reff_merchant_order_no" => null,
        "notes" => null,
        "is_approval" => null,
      ],
      "detail" => [
        "villa_code" => null,
        "villa_name" => null,
        "invoice_no" => null,
        "invoice_date" => null,
        "merchant_code" => null,
        "merchant_name" => null,
        "reff_merchant_order_no" => null,
        "notes" => null,
        "is_approval" => null,
        "pic" => null,
        "transaction_merchant_received_order_detail" => null,
      ],
    ];
	}

  public function _list($postData, $option){
    $filter = $postData;
    if(!empty($filter["start_date"])) {
      $filter["invoice_date >="] = $filter["start_date"];
      unset($filter["start_date"]);
    }
    if(!empty($filter["end_date"])) {
      $filter["invoice_date <="] = $filter["end_date"];
      unset($filter["end_date"]);
    }

    $list = parent::_list($filter, $option);
    return $list;
  }

  public function _create($postData){
    $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
    // dd($villa);
    $order = $this->TransactionMerchantOrderModel->getOne(["invoice_no" => $postData["reff_merchant_order_no"]]);
    $log_detail = [];

    $head = "RE";
    $postData['invoice_no'] = $this->_generate_code($head , 'invoice_no');
    $postData['invoice_date'] = !empty($postData['invoice_date']) ? $postData['invoice_date'] : date('Y-m-d h:i:s');
    $postData['villa_name'] = !empty($villa) ? $villa['name'] : '';
    $postData['merchant_code'] = !empty($order) ? $order['merchant_code'] : '';
    $postData['merchant_name'] = !empty($order) ? $order['merchant_name'] : '';
    $postData['is_approval'] = $postData['status'];
    unset($postData['status']);

    $postData["transaction_merchant_received_order_detail"] = array_map(function($item) use(&$log_detail) {
      $product = $this->MerchantProductModel->getOne(["code" => $item["product_code"]]);
      $detail = [
        "product_code" => $product["code"],
        "product_name" => $product["name"],
        "unit" => $product["unit"],
        "qty" => $item["qty"],
        "pic" => $this->get_username()
      ];
      $log_detail[] = $detail;

      return $detail;
    }, $postData["transaction_merchant_received_order_detail"]);


    
    $inserted_id = parent::_create($postData);
    $inserted_id = !empty($inserted_id["data"]) ? $inserted_id["data"] : $inserted_id;

    if(!empty($postData["is_approval"]) AND $postData["is_approval"] == 2) {
      $push = $this->model->pushLog([
        "villa" => $villa,
        "inserted_id" => $inserted_id,
        "date" => $postData['invoice_date'],
        "detail" => $log_detail
      ]);
    }
    
    return $inserted_id;
  }
  
  public function _update($postData){
    parent::_update($postData);

    $data = [
      'is_approval' => $postData['status']
    ];

    $oldData = $this->model->getOne(["id" => $postData["id"]]);
    $oldDetail = $this->TransactionMerchantReceivedOrderDetailModel->getAll(["parent_id" => $postData["id"]]);

    if($postData["status"] == '2') {
      $push = $this->model->pushLog([
        "villa" => $oldData["villa_name"],
        "inserted_id" => $oldData["id"],
        "date" => date("Y-m-d"),
        "detail" => $oldDetail
      ]);
    }

    foreach ($postData['transaction_merchant_received_order_detail'] as $key => $value) {
      $getRefId = $postData['id'];
      $getProductCode = $value['product_code'];

      $pushLog = [];
      if($postData["status"] == '2') {
        $gg = $this->TransactionMerchantOrderModel->getLog($getRefId, $getProductCode);
        $pushLog[] = [
          'id' => $gg->id,
          'qty' => $value['qty'],
        ];
      }
    }

    if (!empty($pushLog)) {
      $this->TransactionMerchantOrderModel->updateBatch($pushLog);
    }
    if (!empty($data)) {
      $this->TransactionMerchantOrderModel->updateData($data, $postData['id']);
    }

    $newData = $this->TransactionMerchantReceivedOrderModel->getOne(["id" => $postData["id"]]);
    if($newData["is_approval"] == '2') {
      $order = $this->TransactionMerchantOrderModel->getOne(["invoice_no" => $newData["reff_merchant_order_no"]]);
      $payment_type = $order["payment_type"];
      $order_update = [
        "status" => 5,
        // "is_paid" => $payment_type == '1' ? '1' : null,
      ];
      $order_update = filter_null($order_update);

      $this->TransactionMerchantOrderModel->update($order_update, $order["id"]);
    }

    return 'update Success';
  }

  public function deleteChild() {

		if ($this->input->method() == 'post') {
			try {
					$postData = json_decode(file_get_contents('php://input'), true);

					$id					= $this->db->escape_str(($postData['id']));
					$filter					= $this->db->escape_str(($postData['filter']));

					if ($id == '') {
						$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
							"status" => 0,
							"message" => "DATA NOT FOUND!"
						)));
					} 
					else {
            if($filter == ""){
              $checkId = $this->TransactionMerchantOrderModel->checkId($id);
            }else if($filter == "1"){
              $checkId = $this->TransactionMerchantOrderModel->checkChild($id);
            } 

						if(empty($checkId)) {
							return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
								"status" => 0,
								"message" => "DATA NOT FOUND!"
							)));
						}else{

              if($filter == ""){
                // kalau master di delete childnya juga ikut di delete
                  $this->TransactionMerchantOrderModel->delete($id);
                  $this->TransactionMerchantOrderModel->deleteAllChild($id);
                  $this->TransactionMerchantOrderModel->deleteAllLog($id);
              }else if ($filter == "1"){

                $detailLog = $this->TransactionMerchantOrderModel->getDetail($id);
                
                $this->TransactionMerchantOrderModel->deleteChild($id);
                $this->TransactionMerchantOrderModel->deleteLog($detailLog->parent_id, $detailLog->product_code);

              }
							
							$json = [
								'status' => 1,
								'data' => 'INVENTORY MUTATION SUCCESSFULL DELETED'
							];

							$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($json, JSON_UNESCAPED_SLASHES));
						}
					}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}
        else {
            $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
                "status" => 0,
                "message" => "URL NOT FOUND"
            )));
        }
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