<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_inventory extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaInventoryModel');
    $this->load->model('VillaInventoryLogModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('VillaModel');
    $this->model = $this->VillaInventoryModel;

    $this->file = [
    
    ];

    $this->relation = [
      [
        "name"  => "villa_inventory_log",
        "model" => $this->VillaInventoryLogModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "list" => [
        "villa_code" => null,
        "villa_name" => null,
        "category" => null,
        "subcategory" => null,
        "code" => null,
        "name" => null,
        "unit" => null,
        "qty" => null,
        "status" => null,
        "date_last_updated" => null,
      ],
      "detail" => [
        "villa_code" => null,
        "villa_name" => null,
        "category" => null,
        "subcategory" => null,
        "code" => null,
        "name" => null,
        "unit" => null,
        "qty" => null,
        "status" => null,
        "date_last_updated" => null,
        "villa_inventory_log" => null,
      ],
    ];
	}

  public function _create($postData) {
    if(!empty($postData["status"])) {
      $postData["status"] = '1';
    }

    if(!empty($postData["villa_code"])) {
      $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
      $postData["villa_name"] = !empty($villa) ? $villa["name"] : '';
    }

    if(!empty($postData["code"])) {
      $product = $this->MerchantProductModel->getOne(["code" => $postData["code"]]);
      $postData["category"] = !empty($product) ? $product["category"] : '';
      $postData["subcategory"] = !empty($product) ? $product["subcategory"] : '';
      $postData["name"] = !empty($product) ? $product["name"] : '';
      $postData["unit"] = !empty($product) ? $product["unit"] : '';
    }

    return parent::_create($postData);
  }

  public function _update($postData) {
    if(!empty($postData["villa_code"])) {
      $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
      $postData["villa_name"] = !empty($villa) ? $villa["name"] : '';
    }

    if(!empty($postData["code"])) {
      $product = $this->MerchantProductModel->getOne(["code" => $postData["code"]]);
      $postData["category"] = !empty($product) ? $product["category"] : '';
      $postData["subcategory"] = !empty($product) ? $product["subcategory"] : '';
      $postData["name"] = !empty($product) ? $product["name"] : '';
      $postData["unit"] = !empty($product) ? $product["unit"] : '';
    }

    return parent::_update($postData);
  }
}