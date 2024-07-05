<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merchant_product extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    // $this->load->model('MerchantChatLogModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('TransactionMerchantProductModel');
    $this->model = $this->MerchantProductModel;

    $this->relation = [
      [
        "name"  => "transaction_merchant_product",
        "model" => $this->TransactionMerchantProductModel,
        "type"  => "many",
        "from"  => "code",
        "to"    => "code",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "detail" => [
        "type" => null,
        "category" => null,
        "subcategory" => null,
        "code" => null,
        "name" => null,
        "unit" => null,
        "status" => null,
        "transaction_merchant_product" => null,
      ]
    ];
	}

  public function create() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["code"] = $this->_generate_code("PM", "code");
    
    $_POST = $postData;
    return parent::create();
  }

  public function listCategory() {
    // $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $list = $this->MerchantProductModel->listCategory();

    foreach ($list as $key => $value) {

      $sub  = $this->MerchantProductModel->listSub($value['category']);
      $data[] = [ 
        'category' => $value['category'],
        'subcategory' => $sub
      ] ;

    }

    return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 1,
      "data" => $data
    )));
  
  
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