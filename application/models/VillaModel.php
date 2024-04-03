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
    "num_bedroom",
    "num_bathroom",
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

  public function getSearch($filter = [], $filter_in = [], $custom) {
    $this->db->select("v.*");
    $this->db->select("GROUP_CONCAT(service_code) AS services");
    $this->db->from('villa AS v');
    $this->db->join('villa_service AS vs', 'v.id = vs.parent_id', 'left');

    $this->db->where($filter);
    foreach ($filter_in as $key => $value) {
      $this->db->where_in($key, $value);
    }

    $this->db->group_by("v.id");

    
    $query = $this->db->get()->result_array(); 
    return $query;
  }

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
