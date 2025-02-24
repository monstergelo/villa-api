<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantModel extends MY_Model {
  public $tablename = 'merchant';
  public $field = [
    "code",
    "name",
    "address",
    "province",
    "district",
    "email",
    "phone",
    "owner_name",
    "wa",
    "geolocation",
    "status",
    "username",
    "password",
    "notes",
  ];

  public function getAll($filter = [], $option = []) {
    if(!empty($filter["status"])) {
      $filter["m.status"] = $filter["status"];
      unset($filter["status"]);
    } else if (isset($filter["status"]) AND $filter["status"] == '0') {
      $filter["m.status"] = '';
      unset($filter["status"]);
    }

    $this->db->select('m.*');
    $this->db->select('SUM(CASE WHEN p.id IS NULL THEN 0 ELSE 1 END) AS product_count');
    $this->db->from('merchant m');
    $this->db->join('transaction_merchant_product p', 'p.merchant_code = m.code', 'left');
    $this->db->group_by('m.code');
    $query = $this->db->where($filter); 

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

    $result = $this->db->get()->result_array(); 
    return $result;
  }
  
  public function getRegion(){
    $this->db->select("province");
    $this->db->select("GROUP_CONCAT(district) AS district");
    $this->db->from("merchant");
    $this->db->group_by("province");

    return $this->db->get()->result_array();
  }

  public function getCity(){
    $this->db->select("LOWER(LEFT(district, 1)) AS head");
    $this->db->select("GROUP_CONCAT(district) AS district");
    $this->db->from("merchant");
    $this->db->group_by("LOWER(LEFT(district, 1))");

    return $this->db->get()->result_array();
  }
}

/* End of file MerchantModel.php */
