<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_inventory_adjustment extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaInventoryAdjustmentDetailModel');
    $this->load->model('VillaInventoryAdjustmentModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('InventoryLogModel');
    $this->load->model('VillaModel');
    $this->model = $this->VillaInventoryAdjustmentModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [
    
    ];

    $this->relation = [
      [
        "name"  => "villa_inventory_adjustment_detail",
        "model" => $this->VillaInventoryAdjustmentDetailModel,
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
    ];

    $this->params = [
      "list" => [
        "voucher_no" => null,
        "date_transaction" => null,
        "villa_code" => null,
        "villa_name" => null,
        "notes" => null,
        "status" => null,
        "pic" => null,
        "date_last_updated" => null,
        // "villa_inventory_adjustment_detail" => null
      ],
      "detail" => [
        "voucher_no" => null,
        "date_transaction" => null,
        "villa_code" => null,
        "villa_name" => null,
        "notes" => null,
        "status" => null,
        "villa_inventory_adjustment_detail" => null,
        "pic" => null,
        "date_last_updated" => null,
      ]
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
    $head = "IN";
    $postData['voucher_no'] = $this->_generate_code($head , 'voucher_no');
    $postData['villa_code'] = !empty($postData['villa_code']) ? $postData['villa_code'] : '0';
    if($postData['villa_code'] != '0') {
      $villa = $this->VillaModel->getOne(["code" => $postData['villa_code']]);
      $postData['villa_name'] = coalesce($villa["name"]);
    } else {!
      $postData['villa_name'] = "central-warehouse";
    }

    $villa_id = !empty($villa) ? $villa["id"] : 0;

    $postData["villa_inventory_adjustment_detail"] = array_map(function($item) use($villa_id) {
      $product = $this->MerchantProductModel->getOne(["code" => $item["product_code"]]);
      $inventory = $this->InventoryLogModel->getAll(["product_code" => $item["product_code"], "branch_id" => $villa_id]);
      $inventory_qty = array_sum(array_column($inventory, "qty"));

      return [
        "product_code" => $product["code"],
        "product_name" => $product["name"],
        "unit" => $product["unit"],
        "qty_system" => !empty($item["qty_system"]) ? $item["qty_system"] : $inventory_qty,
        "qty" => $item["qty"],
        "reason" => $item["reason"],
      ];
    }, $postData["villa_inventory_adjustment_detail"]);
    
    $inserted_id = parent::_create($postData);
    $inserted_id = !empty($inserted_id["data"]) ? $inserted_id["data"] : $inserted_id;

    if(!empty($postData["status"]) AND $postData["status"] == 2) {
      $push = $this->model->pushLog($inserted_id);
    }
    
    return $inserted_id;
  }

  public function _detail($postData){ 
    $detail = parent::_detail($postData);
    foreach ($detail["villa_inventory_adjustment_detail"] as $key => $value) {
      $detail["villa_inventory_adjustment_detail"][$key]["category"] = coalesce($detail["villa_inventory_adjustment_detail"][$key]["merchant_product"]["category"]);
      $detail["villa_inventory_adjustment_detail"][$key]["subcategory"] = coalesce($detail["villa_inventory_adjustment_detail"][$key]["merchant_product"]["subcategory"]);
      unset($detail["villa_inventory_adjustment_detail"][$key]["merchant_product"]);
    }

    return $detail;
  }

  public function _update($postData) {
    if(!empty($postData["villa_inventory_adjustment_detail"])) {
      foreach ($postData["villa_inventory_adjustment_detail"] as $key => $value) {
        if(empty($value["id"])) {
          unset($postData["villa_inventory_adjustment_detail"][$key]["id"]);
        }
      }
    }

    if(!empty($postData["status"]) AND $postData["status"] == 2) {
      $push = $this->model->pushLog($postData["id"]);
    }

    return parent::_update($postData);
  }
}