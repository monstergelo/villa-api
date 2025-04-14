<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_merchant_product extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionMerchantProductModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('MerchantModel');
    $this->model = $this->TransactionMerchantProductModel;

    $this->relation = [
      [
        "name"  => "merchant_product",
        "model" => $this->MerchantProductModel,
        "type"  => "one",
        "from"  => "code",
        "to"    => "code",
        "relation" => [],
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
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "merchant" => null,
        "merchant_product" => null,
        "type" => null,
        "code" => null,
        "name" => null,
        "description" => null,
        "dir_image" => null,
        "unit" => null,
        "price" => null,
        "status" => null,
      ]
    ];
	}
//============================================================================================================
  public function _list($postData, $option) {
    $filter = filter_null($postData);
    $query_option = filter_null($option);
    $list = $this->model->getSearch($filter, $query_option);

    return $list;
  }

  public function list() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["t.type"] = !empty($postData["type"]) ? $postData["type"] : '';
    $postData["t.category"] = !empty($postData["category"]) ? $postData["category"] : '';
    $postData["t.subcategory"] = !empty($postData["subcategory"]) ? $postData["subcategory"] : '';
    $postData["m.province"] = !empty($postData["region"]) ? $postData["region"] : '';
    $postData["m.district"] = !empty($postData["city"]) ? $postData["city"] : '';
    $postData["p.status"] = !empty($postData["status"]) ? $postData["status"] : '';

    unset($postData["type"]);
    unset($postData["category"]);
    unset($postData["subcategory"]);
    unset($postData["region"]);
    unset($postData["city"]);
    unset($postData["status"]);

    $_POST = $postData;
    return parent::list();
  }
//============================================================================================================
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