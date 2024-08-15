<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merchant_product_category extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('MerchantProductCategoryModel');
    $this->model = $this->MerchantProductCategoryModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];
	}
//===============================================================================================
  public function create() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["code"] = $this->_generate_code("PC", "code");
    
    $_POST = $postData;
    return parent::create();
  }
//===============================================================================================
	public function _list_nested($postData, $option = []) {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		$list = parent::_list($postData, $option = []);

		$nested = [];
		foreach ($list as $key => $value) {
			if(isset($nested[$value["category"]])) {
				$nested[$value["category"]]["data"][] = [
					"id" =>  $value["id"],
					"code" =>  $value["code"],
					"subcategory" =>  $value["subcategory"],
					"image_dir" =>  $value["image_dir"],
				];
			} else {
				$nested[$value["category"]] = [
					"type" => $value["type"],
					"category" => $value["category"],
					"data" =>	[
						[
							"id" =>  $value["id"],
							"code" =>  $value["code"],
							"subcategory" =>  $value["subcategory"],
							"image_dir" =>  $value["image_dir"],
						]
					]
				];
			}
		}

		return array_values($nested);
	}
	public function list_nested() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		$limit = $postData["limit"] ?? 0; unset($postData["limit"] );
		$offset = $postData["offset"] ?? 0; unset($postData["offset"] );
		$order = $postData["order"] ?? null; unset($postData["order"] );
		$order_by = $postData["order_by"] ?? null; unset($postData["order_by"] );
		
		$result = $this->FunctionWrapper(array($this, "_list_nested"), [
			"postData" => $postData,
			"option" => [
				"limit" => $limit,
				"offset" => $offset,
				"order" => $order,
				"order_by" => $order_by,
			]
		]);

		return $result;
	}
//===============================================================================================
	public function _submit($postData) {
		if(!empty($postData["old_category"])) {
			$oldData = $this->model->getAll(["category" => $postData["old_category"]]);
		} else if (!empty($postData["category"])) {
			$oldData = $this->model->getAll(["category" => $postData["category"]]);
		} else {
			$oldData = [];
		}
		
    $insert_data = array_filter($postData["data"], function($item) {
      return empty($item["id"]);
    });
    $update_data = array_filter($postData["data"], function($item) {
      return !empty($item["id"]);
    });
    $newIds = array_map(function($item) {
      return $item["id"];
    }, $update_data);
    $delete_data = array_filter($oldData, function($item) use($newIds) {
      return !in_array($item["id"], $newIds);
    });

    $result = [
      "insert_id" => [],
      "update_id" => [],
      "delete_id" => [],
    ];
    //insert
    foreach ($insert_data as $key => $value) {
      $value["category"] = $postData["category"];
      $value["type"] = $postData["type"];
			$value["code"] = $this->_generate_code("PC", "code");
      $result["insert_id"][] = $this->model->insert($value);
    }

    //update
    foreach ($update_data as $key => $value) {
      $value["category"] = $postData["category"];
      $value["type"] = $postData["type"];
      $data = filter_null($value);
      $update_id = $this->model->update($data, $data["id"]);
      $result["update_id"][] = $data["id"];
    }
    
    //delete
    foreach ($delete_data as $key => $value) {
      $delete_id = $this->model->delete(["id" => $value["id"]]);
      $result["delete_id"][] = $value["id"];
    }

    return $result; 
  }
  public function submit() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_submit"), [
      "postData" => $postData
    ]);

    return $result;
	}
//===============================================================================================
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
