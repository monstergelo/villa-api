<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('InventoryLogModel');
    $this->load->model('MerchantProductModel');
    $this->model = $this->InventoryLogModel;

    $this->relation = [

    ];

    $this->file = [
    ];

    $this->params = [
      "list" => [
        "branch_id" => null,
        "product_code" => null,
        "product_name" => null,
        "category" => null,
        "subcategory" => null,
        "unit" => null,
        "qty" => null,
        "last_updated" => null,
      ]
    ];
	}
//==============================================================================================================
  public function _list($postData, $option) {
    $is_all = false;
    if(strtoupper($postData["branch_id"]) == "ALL") {
      $postData["branch_id <>"] = 0;
      unset($postData["branch_id"]);
      $is_all = true;
    }

    $list = parent::_list($postData, $option);

    foreach ($list as $key => &$value) {
      unset($value["id"]);
    }

    if($is_all) {
      $result = [];
      foreach ($list as $key => $value) {
        if(empty($result[$value["product_code"]])) {
          $result[$value["product_code"]] = $value;
          $result[$value["product_code"]]["branch_id"] = "ALL";
        } else {
          $result[$value["product_code"]]["qty"] += $value["qty"];
        }
      }

      $list = $result;
    }

    return array_values($list);
  }
//==============================================================================================================
  public function _detail($postData) {
    $detail = $this->model->getOne($postData);

    return $detail;
  }
//==============================================================================================================
  public function _product_list($postData) {
    if(!isset($postData["branch_id"])) {
      throw new Exception("villa id kosong");
    }

    $list = parent::_list($postData, []);
    $product_list = $this->MerchantProductModel->getAll(["status" => 1]);
    $result = [];

    foreach ($list as $key => &$value) {
      unset($value["id"]);
    }
    $list = array_column($list, null, "product_code");

    foreach ($product_list as $key => $value) {
      if(empty($value["code"])) {
        continue;
      }

      if(!empty($list[$value["code"]])) {
        $result[] = $list[$value["code"]];
      } else {
        $result[] = [
          "branch_id" => $postData["branch_id"],
          "product_code" => $value["code"],
          "product_name" => $value["name"],
          "category" => $value["category"],
          "subcategory" => $value["subcategory"],
          "unit" => $value["unit"],
          "qty" => 0,
          "last_updated" => null,
        ];
      }
    }

    return $result;
  }
  public function product_list() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_product_list"), [
      "postData" => $postData
    ]);

    return $result;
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
