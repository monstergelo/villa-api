<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatLogModel extends MY_Model {
  public $tablename = 'chat_log';
  public $field = [
    "department",
    "villa_code",
    "maintenance_no",
    "dir_image",
    "comment",
  ];

  public function getAll($filter = [], $option = []) {
    $filter["comment <>"] = '';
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

    return $query->get($this->tablename)->result_array();
  }

  public function get_chat_group($filter) {
    $this->db->select('c.department');
    $this->db->select('c.villa_code');
    $this->db->select('c.maintenance_no');
    $this->db->select('m.description');
    $this->db->from('chat_log c');
    $this->db->join('transaction_maintenance m', 'c.maintenance_no = m.transaction_no', 'left');

    $filter = [
      "c.department" => $filter["department"] ?? null,
      "c.villa_code" => $filter["villa_code"] ?? null,
    ]; $filter = filter_null($filter);
    $this->db->where($filter);

    $this->db->group_by(['c.department', 'c.villa_code', 'c.maintenance_no']);

    $result = $this->db->get()->result_array();
    return $result;
  }

  public function get_maintenance($department, $villa_code) {
    $query = $this->db->query
    ("SELECT 
        m.transaction_no,
        m.description,
        m.villa_code
      FROM transaction_maintenance m
      WHERE m.transaction_no NOT IN (
        SELECT 
          c.maintenance_no
        FROM chat_log c
        LEFT JOIN transaction_maintenance m ON c.maintenance_no = m.transaction_no
        WHERE c.department = 'housekeeping'
        AND c.villa_code = 'v24030001'
        GROUP BY c.department, c.villa_code, c.maintenance_no
      )
    ", [$department, $villa_code]);

    return $query->result_array();
  }
}

/* End of file ChatLogModel.php */
