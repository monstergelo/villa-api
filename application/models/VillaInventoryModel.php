<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryModel extends MY_Model {
  public $tablename = 'villa_inventory';
  public $field = [
    "villa_code",
    "villa_name",
    "category",
    "subcategory",
    "code",
    "name",
    "unit",
    "qty",
    "status",
  ];

  public function getAll($filter = [], $option = []) {
    if(!empty($filter["search"])) {
      $fields = [
        "villa_code",
        "villa_name",
        "category",
        "subcategory",
        "code",
        "name",
        "unit",
        "qty",
        "status",
      ];

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $filter["search"]);
      }
      $this->db->group_end();

      unset($filter["search"]);
    }

    return parent::getAll($filter, $option);
  }
}

/* End of file VillaModel.php */