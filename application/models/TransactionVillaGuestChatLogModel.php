<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaGuestChatLogModel extends MY_Model {
  public $tablename = 'transaction_villa_guest_chat_log';
  public $field = [
    "transaction_id",
    "dir_image",
    "comment",
    "reply_id",
    "reply_type",
  ];

  public function get_chat_group($villa_code) {
    $this->db->select('c.transaction_id');
    $this->db->select('t.villa_code');
    $this->db->select('t.villa_name');
    $this->db->select('t.guest_name');
    $this->db->select('t.room_no');
    $this->db->select('t.check_in');
    $this->db->select('t.check_out');
    $this->db->from('transaction_villa_guest_chat_log c');
    $this->db->join('transaction_villa t', 't.id = c.transaction_id');
    $this->db->join('(
      SELECT
        id,
        villa_code,
        MAX(transaction_date) AS transaction_date
      FROM transaction_villa
      GROUP BY villa_code
    ) t2', 't2.transaction_date = t.transaction_date AND t2.villa_code = t.villa_code');
  
    $filter = [
      "t.villa_code" => $villa_code
    ]; $filter = filter_null($filter);

		foreach ($filter as $key => $value) {
			if(is_array($value)) {
				$this->db->where_in($key, $value);
			} else {
				$this->db->where($key, $value);
			}
		}
	
    $this->db->group_by(["t.villa_code"]);
    $this->db->order_by("t.check_in", "DESC");
    
    $query = $this->db->get()->result_array();
    return $query;
  }

  public function getPersonal($filter = [], $option = []) {
    $query = $this->query(
    "SELECT
        c.id AS id,
        'chat' AS type,
        c.dir_image,
        c.comment,
        c.reply_id,
        c.reply_type,
        c.date_inserted,
        c.pic AS pic,
        '' AS additional_data
    FROM transaction_villa_guest_chat_log c
    JOIN transaction_villa t 
      ON t.id = c.transaction_id
    WHERE c.date_inserted < :starting_date
    AND t.id = :transaction_id
      
    UNION ALL
      
    SELECT
        l.id,
        'request' AS type,
        '' dir_image,
        CASE
          WHEN l.command_code = 'CHAT_LOG_REQUEST_CREATE' THEN CONCAT(
              'request ticket #', 
              m.id,
              ' has opened' 
            )
        WHEN l.command_code = 'CHAT_LOG_REQUEST_ASSIGN' THEN CONCAT(
              'request ticket #', 
              m.id,
              ' has been assigned' 
            )
        WHEN l.command_code = 'CHAT_LOG_REQUEST_STATUS' THEN CONCAT(
            'request ticket #', 
              m.id,
              ' ', 
              l.description
            )
      END AS COMMENT,
        
        null reply_id,	
        null AS reply_type,
        l.date_transaction AS date_inserted,
        l.username AS pic,
        '' AS additional_data
    FROM user_log l
    LEFT JOIN transaction_maintenance m ON l.ref_id = m.id
    LEFT JOIN transaction_villa t 
      ON t.villa_code = m.villa_code
      AND t.check_in < m.transaction_date
    WHERE command_code <> ''
    AND t.id = :transaction_id
    AND l.date_transaction < :starting_date
    
    ORDER BY date_inserted DESC
    LIMIT :limit
    ", [
      ":transaction_id" => $filter["transaction_id"],
      ":limit" => !empty($option["limit"]) ? intval($option["limit"]) : 20,
      ":starting_date" => !empty($filter["starting_date"]) ? $filter["starting_date"] : date('Y-m-d H:i:s', strtotime("+1 hours")),
    ]);

    return $query->result_array();
  }

  public function getAll($filter = [], $option = []) {
    $query = $this->query(
    "SELECT
        c.id AS id,
        'chat' AS type,
        c.dir_image,
        c.comment,
        c.reply_id,
        c.reply_type,
        c.date_inserted,
        c.pic AS pic,
        '' AS additional_data
    FROM transaction_villa_guest_chat_log c
    JOIN transaction_villa t 
      ON t.id = c.transaction_id
      AND t.villa_code = :villa_code
    WHERE c.date_inserted < :starting_date
      
    UNION ALL
      
    SELECT
        l.id,
        'request' AS type,
        '' dir_image,
        CASE
          WHEN l.command_code = 'CHAT_LOG_REQUEST_CREATE' THEN CONCAT(
              'request ticket #', 
              m.id,
              ' has opened' 
            )
        WHEN l.command_code = 'CHAT_LOG_REQUEST_ASSIGN' THEN CONCAT(
              'request ticket #', 
              m.id,
              ' has been assigned' 
            )
        WHEN l.command_code = 'CHAT_LOG_REQUEST_STATUS' THEN CONCAT(
            'request ticket #', 
              m.id,
              ' ', 
              l.description
            )
      END AS COMMENT,
        
        null reply_id,	
        null AS reply_type,
        l.date_transaction AS date_inserted,
        l.username AS pic,
        '' AS additional_data
    FROM user_log l
    LEFT JOIN transaction_maintenance m ON l.ref_id = m.id
    WHERE command_code <> ''
    AND m.villa_code = :villa_code
    AND l.date_transaction < :starting_date
    
    ORDER BY date_inserted DESC
    LIMIT :limit
    ", [
      ":villa_code" => $filter["villa_code"],
      ":limit" => !empty($option["limit"]) ? intval($option["limit"]) : 20,
      ":starting_date" => !empty($filter["starting_date"]) ? $filter["starting_date"] : date('Y-m-d H:i:s', strtotime("+1 hours")),
    ]);

    return $query->result_array();
  }

  public function get_reply($filter) {
    $type = $filter["reply_type"] ?? null;
    $table_mapping = [
      "chat" => "transaction_villa_guest_chat_log",
      "request" => "transaction_villa_request",
    ];
    $table = $table_mapping[$type] ?? null;
  
    if (empty($table)) {
      return null;
    }
  
    $raw = "";
    if($type == "chat") {
      $raw = "SELECT
                c.id,
                'chat' AS type,
                c.dir_image,
                c.comment,
                c.reply_id,
                c.reply_type,
                c.date_inserted,
                c.pic AS pic
              FROM transaction_villa_guest_chat_log c
              WHERE c.id = :id
              LIMIT 1
      ";
    } else if($type == "request") {
      $raw = "SELECT
                l.id,
                'request' AS type,
                '' dir_image,
                CASE
                  WHEN l.command_code = 'CHAT_LOG_REQUEST_CREATE' THEN CONCAT(
                      'request ticket #', 
                      m.id,
                      ' has opened' 
                    )
                WHEN l.command_code = 'CHAT_LOG_REQUEST_ASSIGN' THEN CONCAT(
                      'request ticket #', 
                      m.id,
                      ' has been assigned' 
                    )
                WHEN l.command_code = 'CHAT_LOG_REQUEST_STATUS' THEN CONCAT(
                    'request ticket #', 
                      m.id,
                      ' ', 
                      l.description
                    )
              END AS COMMENT,
                
                null reply_id,	
                null AS reply_type,
                l.date_transaction AS date_inserted,
                l.username AS pic,
                '' AS additional_data
              FROM user_log l
              LEFT JOIN transaction_maintenance m ON l.ref_id = m.id
              LEFT JOIN transaction_villa t 
                ON t.villa_code = m.villa_code
              WHERE command_code <> ''
              AND l.id = :id
              LIMIT 1
      ";
  
    }
  
    $query = $this->query($raw, [
      ":id" => $filter["reply_id"]
    ]);
    return (array) $query->row();
  }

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

/* End of file VillaModel.php */
