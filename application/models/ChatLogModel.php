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
//====================================================================
  public function getAll($filter = [], $option = []) {
    $query = $this->query("
      SELECT 
        c.department,
        'chat' AS type,
        c.dir_image,
        c.comment,
        NULL AS 'task_id',	
        c.date_inserted,
        c.pic AS pic
      FROM chat_log c
      WHERE c.department = :department
      AND c.date_inserted < :starting_date
      
      UNION ALL
      
      SELECT
        m.department,
        'task' AS type,
        NULL AS dir_image,
        CONCAT(
          provider.username, 
          ' assign ', 
          receiver.username ,
          ' to task ',
          m.description
        ) AS comment,
        m.id AS 'task_id',
        m.date_last_updated AS date_inserted,
        m.pic AS pic
      FROM transaction_maintenance m
      LEFT JOIN user_info receiver ON m.receiver_employee_code = receiver.employee_code
      LEFT JOIN user_info provider ON m.provider_employee_code = provider.employee_code
      WHERE m.department = :department
      AND m.date_inserted < :starting_date
      
      ORDER BY date_inserted DESC
      LIMIT :limit
    ", [
      ":department" => $filter["department"],
      ":limit" => !empty($option["limit"]) ? intval($option["limit"]) : 20,
      ":starting_date" => !empty($filter["starting_date"]) ? $filter["starting_date"] : date('Y-m-d h:i:s', strtotime("+1 hours")),
    ]);

    return $query->result_array();
  }
//====================================================================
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
//====================================================================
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
