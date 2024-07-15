<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaImageModel extends MY_Model {
  public $tablename = 'villa_image';
  public $field = [
    "parent_id",
    "floor_plan_room",
    "position",
    "type",
    "dir_image",
    "status",
  ];

  public function getAll($filter = [], $option = []) {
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
    } else {
      $this->db->order_by("position", "ASC");
    }

    return $query->get($this->tablename)->result_array();
  }
}

/* End of file VillaModel.php */
