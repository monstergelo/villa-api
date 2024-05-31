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
    $this->db->join('transaction_villa t', 't.id = c.transaction_id', 'left');
  
    $filter = [
      "villa_code" => $villa_code
    ]; $filter = filter_null($filter);
    $this->db->where($filter);
	
    $this->db->group_by(["c.transaction_id"]);
    
    return $this->db->get()->result_array();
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
    WHERE c.transaction_id = :guest_id
    AND c.date_inserted < :starting_date
    
    UNION ALL
    
    SELECT
      r.id AS message_id,
      'request' AS type,
      '' dir_image,
      CONCAT(
        'request ticket #', 
        r.id,
        ' has opennd' 
      ) AS comment,
      null reply_id,	
      null AS reply_type,
      r.date_last_updated AS date_inserted,
      r.pic AS pic,
      '' AS additional_data
    FROM transaction_villa_request r
    LEFT JOIN transaction_villa rt ON r.transaction_id = rt.id
    WHERE r.transaction_id = :guest_id
    AND r.date_last_updated < :starting_date
    
    ORDER BY date_inserted DESC
    LIMIT :limit
    ", [
      ":guest_id" => $filter["transaction_id"],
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
                c.id AS message_id,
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
                r.id AS message_id,
                'request' AS type,
                '' dir_image,
                CONCAT(
                  'request ticket #', 
                  r.id,
                  ' has opened' 
                ) AS comment,
                null reply_id,	
                null AS reply_type,
                r.date_last_updated AS date_inserted,
                r.pic AS pic
              FROM transaction_villa_request r
              LEFT JOIN transaction_villa rt ON r.transaction_id = rt.id
              WHERE r.id = :id
              LIMIT 1
      ";
  
    }
  
    $query = $this->query($raw, [
      ":id" => $filter["reply_id"]
    ]);
    return (array) $query->row();
  }
}

/* End of file VillaModel.php */
