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
    "reply_id",
    "reply_type",
  ];
//====================================================================
  public function getAll($filter = [], $option = []) {
    $query = $this->query(
    "SELECT
      c.id AS id,
      c.department,
      'chat' AS type,
      c.dir_image,
      c.comment,
      c.reply_id,
      c.reply_type,
      c.date_inserted,
      c.pic AS pic,
      '' AS additional_data
    FROM chat_log c
    WHERE c.department = :department
    AND c.villa_code = :villa_code
    AND c.maintenance_no = :maintenance_no
    AND c.date_inserted < :starting_date
    
    UNION ALL
    
    SELECT
      m.id AS id,
      m.department,

      CASE 
        WHEN l.command_code = 'CHAT_LOG_REQUEST_ASSIGN' THEN 'task' 
        WHEN l.command_code = 'CHAT_LOG_REQUEST_CREATE' THEN 'request'
        WHEN l.command_code = 'CHAT_LOG_REQUEST_STATUS' THEN 'request'
      END AS type,

      NULL AS dir_image,

      CASE 
        WHEN l.command_code = 'CHAT_LOG_REQUEST_ASSIGN' THEN CONCAT(
            l.username, 
            ' assign ', 
            receiver.username ,
            ' to task ',
            m.title
          )
        WHEN l.command_code = 'CHAT_LOG_REQUEST_CREATE' THEN CONCAT(
              'request ticket ', 
							m.title,
              ' has opened' 
            )
        WHEN l.command_code = 'CHAT_LOG_REQUEST_STATUS' THEN CONCAT(
              'request ticket ', 
              m.title,
              ' ',
              l.description
            )
      END AS comment,

      '' AS reply_id,
      '' AS reply_type,
      l.date_transaction AS date_inserted,
      m.pic AS pic,
      CONCAT(
        receiver.username,
        ',',
        m.priority,
        ',',
        m.receiver_employee_code
      ) AS additional_data
    FROM user_log l
    JOIN transaction_maintenance m ON m.id = l.ref_id
    LEFT JOIN user_info receiver ON m.receiver_employee_code = receiver.employee_code
    LEFT JOIN user_info provider ON m.provider_employee_code = provider.employee_code
    WHERE (LOWER(m.category) = :department OR LOWER(m.department) = :department )
    AND (
      l.command_code = 'CHAT_LOG_REQUEST_ASSIGN'
      OR l.command_code = 'CHAT_LOG_REQUEST_CREATE'
      OR l.command_code = 'CHAT_LOG_REQUEST_STATUS'
    )
    AND m.date_last_updated < :starting_date
    AND (
      m.villa_code = :villa_code
      OR :villa_code = '1'
    ) 
    AND (
      m.transaction_no = :maintenance_no
      OR :maintenance_no = '1'
    )
    
    ORDER BY date_inserted DESC
    LIMIT :limit
    ", [
      ":department" => $filter["department"],
      ":villa_code" => $filter["villa_code"],
      ":maintenance_no" => $filter["maintenance_no"],
      ":limit" => !empty($option["limit"]) ? intval($option["limit"]) : 20,
      ":starting_date" => !empty($filter["starting_date"]) ? $filter["starting_date"] : date('Y-m-d H:i:s', strtotime("+1 hours")),
    ]);

    return $query->result_array();
  }
//====================================================================
public function get_reply($filter) {
  $type = $filter["reply_type"] ?? null;
  $table_mapping = [
    "chat" => "chat_log",
    "task" => "transaction_maintenance",
    "request" => "transaction_villa_request",
  ];
  $table = $table_mapping[$type] ?? null;

  if (empty($table)) {
    return null;
  }

  $raw = "";
  if($type == "chat") {
    $raw = "SELECT
              c.id AS id,
              c.department,
              'chat' AS type,
              c.dir_image,
              c.comment,
              c.reply_id,
              c.reply_type,
              c.date_inserted,
              c.pic AS pic
            FROM chat_log c
            WHERE c.id = :id
            LIMIT 1
    ";
  } else if($type == "task") {
    $raw = "SELECT
              m.id AS id,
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
              null AS reply_type,
              m.date_last_updated AS date_inserted,
              m.pic AS pic
            FROM transaction_maintenance m
            LEFT JOIN user_info receiver ON m.receiver_employee_code = receiver.employee_code
            LEFT JOIN user_info provider ON m.provider_employee_code = provider.employee_code
            WHERE m.id = :id
            LIMIT 1
    ";

  } else if($type == "request") {
    $raw = "SELECT
              m.id AS id,
              '' AS department,
              'request' AS type,
              '' dir_image,
              CONCAT(
                'request ticket #', 
                m.id,
                ' has opened' 
              ) AS comment,
              null reply_id,	
              null AS reply_type,
              m.date_last_updated AS date_inserted,
              m.pic AS pic
              FROM transaction_maintenance m
            LEFT JOIN user_info receiver ON m.receiver_employee_code = receiver.employee_code
            LEFT JOIN user_info provider ON m.provider_employee_code = provider.employee_code
            WHERE m.id = :id
            LIMIT 1
    ";

  }

  $query = $this->query($raw, [
    ":id" => $filter["reply_id"]
  ]);
  return (array) $query->row();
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
        WHERE c.department = ?
        AND c.villa_code = ?
        GROUP BY c.department, c.villa_code, c.maintenance_no
      )
    ", [$department, $villa_code]);

    return $query->result_array();
  }
//====================================================================
  public function get_chat_member($filter) {
    // $query = $this->query(
    //   "SELECT DISTINCT
    //     u.id AS user_id,
    //     u.username,
    //     u.employee_name
    //   FROM chat_log c
    //   JOIN user_info u ON u.username = c.pic
    //   WHERE c.department = :department
    //   AND c.villa_code = :villa_code
    //   AND c.maintenance_no = :maintenance_no
    //   ", [
    //     ":department" => $filter["department"],
    //     ":villa_code" => $filter["villa_code"],
    //     ":maintenance_no" => $filter["maintenance_no"],
    //   ]);

		$this->db->distinct();
		$this->db->select("u.id AS user_id");
		$this->db->select("u.username");
		$this->db->select("u.employee_name");
		$this->db->from("user_info u");
		$this->db->join("acl r", "u.acl_id = r.id");
		$this->db->where_in("r.name", $filter["department"]);
		$query = $this->db->get();
  
    return $query->result_array();
  }
//====================================================================
  public function get($filter) {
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

    $result = $query->get($this->tablename)->result_array();
    return $result;
  }
}

/* End of file ChatLogModel.php */
