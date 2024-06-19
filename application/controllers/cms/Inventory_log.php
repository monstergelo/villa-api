<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('InventoryLogModel');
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

  public function _list($postData, $option) {
    $list = parent::_list($postData, $option);

    foreach ($list as $key => &$value) {
      unset($value["id"]);
    }

    return $list;
  }

  public function _detail($postData) {
    $detail = $this->model->getOne($postData);

    return $detail;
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
