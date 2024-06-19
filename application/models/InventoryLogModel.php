<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class InventoryLogModel extends MY_Model {
  public $tablename = 'inventory_log';
  public $field = [
    "branch_id", //villa_id
    "date",
    "product_code",
    "product_name",
    "unit",
    "description",
    "qty",
    "ref_table",
    "ref_id",
  ];

  public function getAll($filter = [], $option = []) {
    $this->db->select('i.branch_id');
    $this->db->select('i.product_code');
    $this->db->select('p.name AS product_name');
    $this->db->select('p.category');
    $this->db->select('p.subcategory');
    $this->db->select('p.unit');
    $this->db->select('SUM(i.qty) AS qty');
    $this->db->select('MAX(i.date_last_updated) AS last_updated');
    $this->db->from('inventory_log i');
    $this->db->join('merchant_product p', 'i.product_code = p.code', 'left');
    $this->db->where($filter);
    $this->db->group_by('i.branch_id, i.product_code');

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

    $query = $this->db->get();

    return $query->result_array();
  }

  public function getOne($filter = []) {
    $this->db->select('i.branch_id');
    $this->db->select('i.product_code');
    $this->db->select('p.name AS product_name');
    $this->db->select('p.category');
    $this->db->select('p.subcategory');
    $this->db->select('p.unit');
    $this->db->select('SUM(i.qty) AS qty');
    $this->db->select('MAX(i.date_last_updated) AS last_updated');
    $this->db->from('inventory_log i');
    $this->db->join('merchant_product p', 'i.product_code = p.code', 'left');
    $this->db->where($filter);
    $this->db->group_by('i.branch_id, i.product_code');

    $head = $this->db->get()->row_array();

    $detail = $this->db->where($filter)->get($this->tablename)->result_array();
    $head["log"] = $detail;

    return $head;
  }
}

/* End of file VillaModel.php */
