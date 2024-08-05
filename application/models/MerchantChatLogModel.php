<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantChatLogModel extends MY_Model {
  public $tablename = 'merchant_chat_log';
  public $field = [
    "merchant_id",
    "reply_id",
    "reply_type",
    "dir_image",
    "comment",
  ];

//====================================================================
  public function get_reply($filter) {
    $raw = 
      "SELECT
        c.id AS id,
        'chat' AS type,
        c.dir_image,
        c.comment,
        c.reply_id,
        c.reply_type,
        c.date_inserted,
        c.pic AS pic
      FROM merchant_chat_log c
      WHERE c.id = :id
      LIMIT 1
      ";

    $query = $this->query($raw, [
      ":id" => $filter["reply_id"]
    ]);
    return (array) $query->row();
  }
//====================================================================
  public function get_group() {
    $this->db->select("*");
    $this->db->from($this->tablename);
    $this->db->group_by("merchant_id");
    $this->db->get();

    $query = $this->db->result_array();
    return $query;
  }
}

/* End of file MerchantChatLogModel.php */
