<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_merchant_product extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionMerchantProductModel');
    $this->load->model('MerchantProductCategoryModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('MerchantModel');
    $this->model = $this->TransactionMerchantProductModel;
    $this->app_name = 'Merchant';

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
      "dir_image" => null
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
      ],
      "detail" => [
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

  public function view_list() {
    try {
        if ($list = $this->authorizeMerchant('Merchant')) {
          $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
          $field = 
          [
            "m.code" => $list->user_type, 
            "p.type" => $postData['ProductType'], 
            "p.status" => $postData['ProductStatus']
          ];
          $field = filter_null($field);
          $search = !empty($postData['SearchValue']) ? $postData['SearchValue'] : '';

          $list = $this->TransactionMerchantProductModel->getSearch($field, [], $search);
          $data = [];

          if(!empty($list)){
            foreach ($list as $key => $value) {
              $data[] = [
                'id' => $value['id'],
                // 'merchant_code' => $value['merchant_code'], 
                // 'merchant_name' => $value['merchant_name'], 
                'type' => $value['type'], 
                'code' => $value['code'], 
                'name' => $value['product_name'], 
                'sub_product' => $value['name'], 
                'price' => $value['price'],
                'unit' => $value['unit'],
                'description' => $value['description'],
                'icon_dir' => !empty($value["dir_image"]) ? $value["dir_image"] : null,
                'status' => $value['status'],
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
  public function view_category() {
    try {
      if ($list = $this->authorizeMerchant('Merchant')) {
        $list = $this->TransactionMerchantProductModel->getCategory();
        $data = [];

        foreach ($list as $product) {
          $type = $product['type'];
          $category = $product['category'];
          $subcategory = $product['subcategory'];
          $name = $product['name'];
  
          if (!isset($data[$type])) {
              $data[$type] = [];
          }
  
          if (!isset($data[$type][$category])) {
              $data[$type][$category] = [];
          }
  
          if (!isset($data[$type][$category][$subcategory])) {
              $data[$type][$category][$subcategory] = [];
          }
  
          $data[$type][$category][$subcategory][] = [
            "label" => $product['name'],
            "unit" => $product['unit'],
            "value" => $product['code']
          ];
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
//============================================================================================================
  public function _create($postData) {
    $token = $this->authorizeMerchant('Merchant');
    $merchant = $this->MerchantModel->getOne(["code" => $token->user_type]);
    $category = $this->MerchantProductModel->getOne(["code" => $postData["code"]]);

    $postData["merchant_code"] = $merchant["code"];
    $postData["merchant_name"] = $merchant["name"];

    $result = parent::_create($postData);
    $result["additional"]["message"] = "New Product Added";
    return $result;
  }
//=====================================================================================================
  public function _detail($postData) {
    $detail = parent::_detail($postData);
    if(!empty($detail["merchant"])) {
      unset($detail["merchant"]);
    }
    if(!empty($detail["merchant_product"])) {
      $detail["category"] = $detail["merchant_product"]["category"];
      $detail["subcategory"] = $detail["merchant_product"]["subcategory"];
      $detail["sub_product"] = $detail["merchant_product"]["name"];

      unset($detail["merchant_product"]);
    }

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