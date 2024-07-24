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
    if(!empty($filter["search"])) {
      $search = $filter["search"];
      unset($filter["search"]);
    }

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

    if(!empty($search)) {
      $fields = [
        'i.branch_id',
        'i.product_code',
        'p.name',
        'p.category',
        'p.subcategory',
        'p.unit',
      ];

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $search);
      }
      $this->db->group_end();
    }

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
    $this->db->select('Coalesce(v.name, "Central Warehouse") AS warehouse');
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
    $this->db->join('villa v', 'v.id = i.branch_id', 'left');
    $this->db->where($filter);
    $this->db->group_by('i.branch_id, i.product_code');

    $head = $this->db->get()->row_array();

    $this->db->select('i.*');
    $this->db->select('COALESCE(m.invoice_no, a.voucher_no, r.invoice_no) AS ref_no');
    $this->db->from('inventory_log i');
    $this->db->where($filter);
    $this->db->join('inventory_mutation m', 'i.ref_table = "inventory_mutation" AND i.ref_id = m.id', 'left');
    $this->db->join('villa_inventory_adjustment a', 'i.ref_table = "inventory_adjustment" AND i.ref_id = a.id', 'left');
    $this->db->join('transaction_merchant_received_order r', 'i.ref_table = "received_order" AND i.ref_id = r.id', 'left');
    $this->db->order_by('i.date DESC');
    $detail = $this->db->get()->result_array();

    $balance = 0;
    $length = count($detail) - 1;
    foreach ($detail as $key => $value) {
      $index = $length - $key;
      $balance = $balance + $detail[$index]["qty"];
      $detail[$index]["balance"] = $balance;
    }
    $head["log"] = $detail;

    return $head;
  }
}

/* End of file VillaModel.php */
