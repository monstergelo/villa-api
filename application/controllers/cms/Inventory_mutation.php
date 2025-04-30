<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once  "application/core/MY_Exception.php";

class Inventory_mutation extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaModel');
    $this->load->model('InventoryMutationModel');
    $this->load->model('InventoryMutationDetailModel');
    $this->load->model('InventoryLogModel');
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
      "list" => [
        "invoice_date" => null,
        "sender_villa_code" => null,
        "sender_villa_name" => null,
        "receiver_villa_code" => null,
        "receiver_villa_name" => null,
        "sender_name" => null,
        "sender_notes" => null,
        "receiver_name" => null,
        "receiver_notes" => null,
        "status" => null,
        'invoice_no' => null,
        'pic' => null,
      ],

      "detail" => [
        "invoice_date" => null,
        "sender_villa_code" => null,
        "sender_villa_name" => null,
        "receiver_villa_code" => null,
        "receiver_villa_name" => null,
        "sender_name" => null,
        "sender_notes" => null,
        "receiver_name" => null,
        "receiver_notes" => null,
        "status" => null,
        'invoice_no' => null,
        'inventory_mutation_detail' => null,
        'pic' => null,
      ]
    ];
	}
//==============================================================================================================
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
//==============================================================================================================
  public function _create($postData){
    $err_msg = "";
    $err_data = [];
    $sender = $this->VillaModel->getOne(["code" => $postData["sender_villa_code"]]);
    $receiver = $this->VillaModel->getOne(["code" => $postData["receiver_villa_code"]]);
    $log_detail = [];

    $head = "MU";
    $postData['invoice_no'] = $this->_generate_code($head , 'invoice_no');
    $postData['invoice_date'] = !empty($postData['invoice_date']) ? $postData['invoice_date'] : date('Y-m-d h:i:s');
    $postData['sender_villa_name'] = !empty($sender) ? $sender['name'] : 'Central Warehouse';
    $postData['receiver_villa_name'] = !empty($receiver) ? $receiver['name'] : 'Central Warehouse';

    $postData["inventory_mutation_detail"] = array_map(function($item) use(&$log_detail) {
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
    }, $postData["inventory_mutation_detail"]);

    //check quantity
    $villa = $this->VillaModel->getOne(["code" => $sender["code"]]);
    $villa_id = empty($sender) ? '0' : $villa["id"];
    $old_log = $this->InventoryLogModel->getAll(["branch_id" => $villa_id]);
    $old_log = array_column($old_log, null, "product_code");
    foreach ($log_detail as $key => $value) {
      if(empty($old_log[$value["product_code"]])) {
        $err_msg = "barang tidak ada di stok";
        $err_data[] = $value["product_code"];
        // throw new Exception("barang ".$value["product_code"]." tidak ada di stok");
      } else if ($old_log[$value["product_code"]]["qty"] < $value["qty"]) {
        $err_msg = "barang tidak ada di stok";
        $err_data[] = $value["product_code"];
        // throw new Exception("Stok ".$old_log[$value["product_code"]]["product_name"]."(".$old_log[$value["product_code"]]["product_code"].") kurang: mutasi (".$value["qty"]."), tersedia (".$old_log[$value["product_code"]]["qty"].")");
      }
    }

    if(!empty($err_msg)) {
      throw new MY_Exception($err_msg, $err_data);
    }
  
    $inserted_id = parent::_create($postData);
    $inserted_id = !empty($inserted_id["data"]) ? $inserted_id["data"] : $inserted_id;

    if(!empty($postData["status"]) AND $postData["status"] == 2) {
      $push = $this->model->pushLog([
        "sender" => $sender,
        "receiver" => $receiver,
        "inserted_id" => $inserted_id,
        "date" => $postData['invoice_date'],
        "detail" => $log_detail
      ]);
    }
    
    return $inserted_id;
  }
//==============================================================================================================
  public function _update($postData){
    parent::_update($postData);
    
    $sender = $this->VillaModel->getOne(["code" => $postData["sender_villa_code"]]);
    $receiver = $this->VillaModel->getOne(["code" => $postData["receiver_villa_code"]]);

    $sender_id = !empty($sender) ? $sender["id"] : 0;
    $receiver_id = !empty($receiver) ? $receiver["id"] : 0;

    //check quantity
    $old_log = $this->InventoryLogModel->getAll(["branch_id" => $sender_id]);
    $old_log = array_column($old_log, null, "product_code");

    //ini loop untuk memisahkan data baru dan data yang ingin di update 
    foreach ($postData['inventory_mutation_detail'] as $key => $value) {

      if(empty($value['id'])){
        $newData[] = $value;
      }else{
        $update[] = $value;
      }
    }

    if(!empty($newData)){
      foreach ($newData as $key => $value) {
        $product = $this->MerchantProductModel->getOne(["code" => $value["product_code"]]);
        $getRefId = $postData['id'];
        $getProductCode = $value['product_code'];

        if(empty($old_log[$value["product_code"]])) {
          throw new Exception("barang tidak ada di stok");
        }
  
        if($old_log[$value["product_code"]]["qty"] < $value["qty"]) {
          throw new Exception("Stok ".$old_log[$value["product_code"]]["product_name"]."(".$old_log[$value["product_code"]]["product_code"].") kurang: mutasi (".$value["qty"]."), tersedia (".$old_log[$value["product_code"]]["qty"].")");
        }

        $insert[] = [
          'parent_id' => $postData['id'],
          'product_code' => $product['code'],
          'product_name' => $product['name'],
          'unit' => $product['unit'],
          'qty' => $value['qty'],
          'date_inserted' => date('Y-m-d h:i:s'),
          'date_last_updated' => date('Y-m-d h:i:s'),
          'pic' => $this->get_username(),
        ];

        if($postData["status"] == '2') {
          $insertLog[] = [
            'branch_id' => $sender_id,
            'date'  => date('Y-m-d h:i:s'),
            'product_code' => $product['code'],
            'product_name' => $product['name'],
            'unit' => $product['unit'],
            'qty' => '-' . $value['qty'],
            'ref_table' => "inventory_mutation",
            'ref_id' => $postData["id"],
            'date_inserted' => date('Y-m-d h:i:s'),
            'date_last_updated' => date('Y-m-d h:i:s'),
            'pic' => $this->get_username(),
          ];
  
          $insertLog[] = [
            'branch_id' => $receiver_id,
            'date'  => date('Y-m-d h:i:s'),
            'product_code' => $product['code'],
            'product_name' => $product['name'],
            'unit' => $product['unit'],
            'qty' => $value['qty'],
            'ref_table' => "inventory_mutation",
            'ref_id' => $postData["id"],
            'date_inserted' => date('Y-m-d h:i:s'),
            'date_last_updated' => date('Y-m-d h:i:s'),
            'pic' => $this->get_username(),
          ];
        }
      } 
    }
      
    if(!empty($update)){
      foreach ($update as $key => $value) {
        $product = $this->MerchantProductModel->getOne(["code" => $value["product_code"]]);
        $getRefId = $postData['id'];
        $getProductCode = $value['product_code'];

        $old_qty = $this->InventoryLogModel->getAll([
          "product_code" => $value["product_code"], 
          "ref_id" => $postData["id"], 
          "ref_table" => "inventory_mutation",
          "branch_id" => $sender_id,
        ]);
        $old_qty = !empty($old_qty["qty"]) ? $old_qty["qty"] : 0;

        if(empty($old_log[$value["product_code"]])) {
          throw new Exception("barang tidak ada di stok");
        }
  
        if(($old_log[$value["product_code"]]["qty"] - $old_qty) < $value["qty"]) {
          throw new Exception("Stok ".$old_log[$value["product_code"]]["product_name"]."(".$old_log[$value["product_code"]]["product_code"].") kurang: mutasi (".$value["qty"]."), tersedia (".$old_log[$value["product_code"]]["qty"].")");
        }

        if($postData["status"] == '2') {
          $insertLog[] = [
            'branch_id' => $sender_id,
            'date'  => date('Y-m-d h:i:s'),
            'product_code' => $product['code'],
            'product_name' => $product['name'],
            'unit' => $product['unit'],
            'qty' => '-' . $value['qty'],
            'ref_table' => "inventory_mutation",
            'ref_id' => $postData["id"],
            'date_inserted' => date('Y-m-d h:i:s'),
            'date_last_updated' => date('Y-m-d h:i:s'),
            'pic' => $this->get_username(),
          ];
          
          $insertLog[] = [
            'branch_id' => $receiver_id,
            'date'  => date('Y-m-d h:i:s'),
            'product_code' => $product['code'],
            'product_name' => $product['name'],
            'unit' => $product['unit'],
            'qty' => $value['qty'],
            'ref_table' => "inventory_mutation",
            'ref_id' => $postData["id"],
            'date_inserted' => date('Y-m-d h:i:s'),
            'date_last_updated' => date('Y-m-d h:i:s'),
            'pic' => $this->get_username(),
          ];
        }
      }
    }

    if (!empty($insertLog)) {
      $this->InventoryLogModel->delete([
        "ref_table" => "inventory_mutation", 
        "ref_id" => $postData["id"]
      ]);
      $this->InventoryMutationModel->insertLog($insertLog);
    }
    if (!empty($insert)) {
      $this->InventoryMutationModel->insertDetail($insert);
    }

    return 'update Success';
  }
//==============================================================================================================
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
              $checkId = $this->InventoryMutationModel->checkId($id);
            }else if($filter == "1"){
              $checkId = $this->InventoryMutationModel->checkChild($id);
            } 

						if(empty($checkId)) {
							return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
								"status" => 0,
								"message" => "DATA NOT FOUND!"
							)));
						}else{

              if($filter == ""){
                // kalau master di delete childnya juga ikut di delete
                  $this->InventoryMutationModel->delete($id);
                  $this->InventoryMutationModel->deleteAllChild($id);
                  $this->InventoryMutationModel->deleteAllLog($id);
              }else if ($filter == "1"){

                $detailLog = $this->InventoryMutationModel->getDetail($id);
                
                $this->InventoryMutationModel->deleteChild($id);
                $this->InventoryMutationModel->deleteLog($detailLog->parent_id, $detailLog->product_code);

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