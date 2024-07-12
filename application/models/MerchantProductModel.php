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

  public function getAll($filter = [], $option = []) {
    if(!empty($filter["villa_code"])) {
      $this->db->where("code NOT IN (
        	SELECT i.code
          FROM villa_inventory i
          WHERE villa_code = '".$filter["villa_code"]."'
      )");
      unset($filter["villa_code"]);
    }
    
    $this->db->where($filter);

    if(!empty($option["limit"])) {
      $limit = $option["limit"] ?? 0;
      $offset = $option["offset"] ?? 0;
      $this->db->limit($limit, $offset);
    }

    if(!empty($option["order_by"])) {
      $order = $option["order"] ?? 'ASC';
      $order_by = $option["order_by"];
      $this->db->order_by($order_by, $order);
    }

    return $this->db->get($this->tablename)->result_array();
  }
}

/* End of file MerchantProductModel.php */