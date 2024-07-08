<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merchant extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionMerchantProductModel');
    $this->load->model('MerchantModel');
    $this->load->model('MerchantProductModel');
    $this->model = $this->MerchantModel;

    $this->relation = [
      [
        "name"  => "transaction_merchant_product",
        "model" => $this->TransactionMerchantProductModel,
        "type"  => "many",
        "from"  => "merchant_code",
        "to"    => "code",
        "relation" => [
          [
            "name"  => "merchant_product",
            "model" => $this->MerchantProductModel,
            "type"  => "one",
            "from"  => "code",
            "to"    => "code",
            "relation" => [],
            "cascade_delete" => false,
          ],
        ],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "code" => null,
        "name" => null,
        "address" => null,
        "province" => null,
        "district" => null,
        "email" => null,
        "phone" => null,
        "owner_name" => null,
        "wa" => null,
        "geolocation" => null,
        "status" => null,
        "username" => null,
        "product_count" => null,
        "notes" => null,
      ],
      "detail" => [
        "code" => null,
        "name" => null,
        "address" => null,
        "province" => null,
        "district" => null,
        "email" => null,
        "phone" => null,
        "owner_name" => null,
        "wa" => null,
        "geolocation" => null,
        "status" => null,
        "username" => null,
        "notes" => null,
        "transaction_merchant_product" => null,
      ]
    ];
	}

  //==================================================================
  // TO DO
  //==================================================================
  public function login() {

  }

  protected function get_merchant() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'vendor');
      $username = '';
      if (!empty($resultAPIToken)) {
        $username = $resultAPIToken->pic;
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        $username = isset($resultAPIToken->pic) ? $resultAPIToken->username : "";
      }

      return $username;
    } catch (Exception $e) {
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return "";
    }
  }
  //==================================================================
  
  public function register() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["code"] = $this->_generate_code("MB", "code");
    $postData["password"] = md5($postData["password"]);
    
    $_POST = $postData;
    return parent::create();
  }

  public function update() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    if(!empty($postData["password"])) {
      $postData["password"] = md5($postData["password"]);
    }
    
    $_POST = $postData;
    return parent::update();
  }

  public function _getFilter() {
    $region = $this->model->getRegion();
    $region = array_map(function($item) {
      return [
        "region" => $item["province"],
        "cities" => explode(",",$item["district"])
      ];
    }, $region);

    $city = $this->model->getCity();
    $city = array_map(function($item) {
      return [
        "abjad" => $item["head"],
        "city" => explode(",",$item["district"])
      ];
    }, $city);
    
    return [
      "regionalFilterList" => $region,
      "cityFilterList" => $city,
    ];
  }

  public function getFilter(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_getFilter"), [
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