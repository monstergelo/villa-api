<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaGuestChatLogModel extends MY_Model {
  public $tablename = 'transaction_villa_guest_chat_log';
  public $field = [
    "transaction_id",
    "dir_image",
    "comment",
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
}

/* End of file VillaModel.php */
