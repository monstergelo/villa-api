<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaModel extends MY_Model {
  public $tablename = 'villa';
  public $field = [
    "code",
    "name",
    "title",
    "short_description",
    "description",
    "num_bedrooms",
    "num_bathrooms",
    "province",
    "district",
    "geolocation_name",
    "geolocation",
    "price",
    "status",
    "recommendation",
    "is_featured",
    "ref_ota_id",
  ];
  public $statusMap = [
    "0" => "occupied",
    "1" => "available",
    "9" => "maintenance",
  ];
  //=========================================================================================
  public function getSearch($filter = [], $filter_in = [], $option) {
    $this->db->select("v.*");
    $this->db->select("GROUP_CONCAT(service_code) AS services");
    $this->db->from('villa AS v');
    $this->db->join('villa_service AS vs', 'v.id = vs.parent_id', 'left');

    $this->db->where($filter);
    foreach ($filter_in as $key => $value) {
      $this->db->where_in($key, $value);
    }

    $this->db->group_by("v.id");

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

    if(!empty($option["SortByName"])) {
      $order = strtolower($option["SortByName"]) === 'asc' ? 'asc' : 'desc';
      $this->db->order_by('district', $order);
    }

    if(!empty($option["SortByPrice"])) {
      $order = strtolower($option["SortByPrice"]) === 'asc' ? 'asc' : 'desc';
      $this->db->order_by('price', $order);
    }
    
    $query = $this->db->get()->result_array(); 
    return $query;
  }

  //=========================================================================================
  public function getAll($filter = [], $option = []) {
    $list = parent::getAll($filter, $option);

    $today = date('Y-m-d H:i:s');
    $availability = $this->isAvailable($today, $today);

    foreach ($list as $index => $item) {
      $available = array_filter($availability, function($row) use($item) { return $row["code"] == $item["code"];});
      $available = array_values($available);

      $list[$index]["availability"] = $available[0]["available"];
    }

    return $list;
  }
  //=========================================================================================
  public function getOne($filter = []) {
    $item = parent::getOne($filter); if(empty($item)) { return null; }

    $today = date('Y-m-d H:i:s');
    $availability = $this->isAvailable($today, $today);

    $available = array_filter($availability, function($row) use($item) { return $row["code"] == $item["code"];});
    $available = array_values($available);

    $item["availability"] = $available[0]["available"];

    return $item;
  }
  //=========================================================================================
  public function isAvailable($check_in, $check_out) {
    $raw_query = "
      SELECT
        villa.code,
        CASE WHEN check_in IS NULL THEN TRUE ELSE FALSE END AS available
      FROM villa
      LEFT JOIN transaction_villa AS ts 
        ON villa.code = ts.villa_code 
        AND ts.is_void = 0
        AND (
          ( check_in < :check_in AND check_out > :check_in )
          OR 
          ( check_in < :check_out AND check_out > :check_out )
        ) 
      WHERE TRUE
      GROUP BY villa.code
      ORDER BY villa.code  
    ";

    $result = $this->query($raw_query, [
      ":check_in" => $check_in,
      ":check_out" => $check_out,
    ]);

    return $result->result_array();
  }
}

/* End of file VillaModel.php */
