<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantProductModel extends MY_Model {
  public $tablename = 'merchant_product';
  public $field = [
    "type",
    "category",
    "subcategory",
    "code",
    "name",
    "unit",
    "status",
  ];


  public function listCategory() {
    try {
      $query = $this->db->query("SELECT DISTINCT category
                     FROM merchant_product 
                     ");
      $result = $query->result_array();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function listSub($category) {
    try {
        $query = $this->db->query("SELECT DISTINCT subcategory FROM merchant_product WHERE category = '".$category."'");
        $result = $query->result();

        // Extract the subcategory values
        $subcategories = array_map(function($obj) {
            return $obj->subcategory;
        }, $result);

        return $subcategories;

    } catch(Exception $e) {
        // Handle the exception
        log_message('error', $e->getMessage());
        return [];
    }
}

}

/* End of file MerchantProductModel.php */