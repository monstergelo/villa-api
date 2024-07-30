<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryLogModel extends MY_Model {
  public $tablename = 'villa_inventory_log';
  public $field = [
    "parent_id",
    "transaction_date",
    "product_name",
    "unit",
    "description",
    "qty",
  ];

  // public function getAll($filter = [], $option = []) {
  //   $this->db->select("i.id");
  //   $this->db->select("i.parent_id,");
  //   $this->db->select("i.transaction_date,");
  //   $this->db->select("i.product_name,");
  //   $this->db->select("i.unit,");
  //   $this->db->select("i.description,");
  //   $this->db->select("SUM(i.qty) AS qty,");
  //   $this->db->select("i.date_inserted,");
  //   $this->db->select("i.date_last_updated,");
  //   $this->db->select("i.pic");
  //   $this->db->from("villa_inventory_log AS i");
  //   $this->db->where($filter);
  //   $this->db->group_by("i.product_name");

  //   if(!empty($option["limit"])) {
  //     $limit = $option["limit"] ?? 0;
  //     $offset = $option["offset"] ?? 0;
  //     $this->db->limit($limit, $offset);
  //   }

  //   if(!empty($option["order_by"])) {
  //     $order = $option["order"] ?? 'ASC';
  //     $order_by = $option["order_by"];
  //     $this->db->order_by($order_by, $order);
  //   }

  //   $query = $this->db->get()->result_array(); 
  //   return $query;
  // }
}

/* End of file VillaModel.php */
