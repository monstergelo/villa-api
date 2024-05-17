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
    $query = $this->query(
    "SELECT 
      c.department,
      'chat' AS type,
      c.dir_image,
      c.comment,
      c.reply_id,
      NULL AS 'task_id',	
      c.date_inserted,
      c.pic AS pic
    FROM chat_log c
    WHERE c.department = :department
    AND c.villa_code = :villa_code
    AND c.maintenance_no = :maintenance_no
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
      null AS reply_id,
      m.id AS 'task_id',
      m.date_last_updated AS date_inserted,
      m.pic AS pic
    FROM transaction_maintenance m
    LEFT JOIN user_info receiver ON m.receiver_employee_code = receiver.employee_code
    LEFT JOIN user_info provider ON m.provider_employee_code = provider.employee_code
    WHERE m.department = :department
    AND m.date_last_updated < :starting_date
    AND (
      m.villa_code = :villa_code
      OR m.villa_code = 0
    ) 
    AND (
      m.transaction_no = :maintenance_no
      OR m.transaction_no = 0
    )
    
    UNION ALL
    
    SELECT
      '' AS department,
      'request' AS type,
      '' dir_image,
      CONCAT(
        'request ticket #', 
        r.id,
        ' has openend' 
      ) AS comment,
      null reply_id,
      r.id AS 'task_id',	
      r.date_last_updated AS date_inserted,
      r.pic AS pic
    FROM transaction_villa_request r
    LEFT JOIN transaction_villa rt ON r.transaction_id = rt.id
    WHERE r.date_last_updated < :starting_date
    
    ORDER BY date_inserted DESC
    LIMIT 20  
    ", [
      ":department" => $filter["department"],
      ":villa_code" => $filter["villa_code"],
      ":maintenance_no" => $filter["maintenance_no"],
      ":limit" => !empty($option["limit"]) ? intval($option["limit"]) : 20,
      ":starting_date" => !empty($filter["starting_date"]) ? $filter["starting_date"] : date('Y-m-d h:i:s', strtotime("+1 hours")),
    ]);

    return $query->result_array();
  }
//====================================================================
  public function get_chat_group($filter) {
    $this->db->select('m.department');
    $this->db->select('m.villa_code');
    $this->db->select('m.transaction_no AS maintenance_no');
    $this->db->select('m.description');
    $this->db->from('transaction_maintenance m');

    $filter = [
      "m.department" => $filter["department"] ?? null,
      "m.villa_code" => $filter["villa_code"] ?? null,
    ]; $filter = filter_null($filter);
    $this->db->where($filter);

    $this->db->group_by(['m.department', 'm.villa_code', 'm.transaction_no']);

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
