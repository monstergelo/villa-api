<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GuestModel extends CI_Model {
  public function __construct() {
    parent::__construct();

    $this->load->helper('function_helper');
  }

  public function getGuest($filter = []) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb
      ->where($filter)
      ->order_by('date_inserted', 'DESC')
      ->get('transaction_villa')->result();
    return $query;
  }

  public function insert($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert('transaction_villa' , array_merge($data, generate_date_column()));
    return $this->db->last_query();
    
  }

  public function insert_missing_room($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->query("
    INSERT INTO room (room_no, notes, STATUS, date_inserted, date_last_updated, pic)
    SELECT 
      t.room_no AS room_no,
      '' AS notes,
      1 AS STATUS,
      CURRENT_DATE() AS date_inserted,
      CURRENT_DATE() AS date_last_updated,
      ? AS pic
    FROM transaction_room AS t
    LEFT JOIN room AS r ON t.room_no = r.room_no
    WHERE t.room_no != ''
    AND r.room_no IS NULL    
    ", $data);
    return $thisDb->insert_id();
  }

  public function deleteFromDate($date) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb
      ->where("transaction_date <", date('Y-m-d', strtotime('+1 day', strtotime($date))))
      ->where("transaction_date >=", date('Y-m-d', strtotime('now', strtotime($date))))
      ->delete('transaction_room');

    return $query;
  }

  public function lastSync() {
    $query = $this->db->query("
    SELECT date_inserted
    FROM transaction_room
    ORDER BY date_inserted DESC
    LIMIT 1
    ");

    return $query->row();
  }
}

/* End of file ServiceModel.php */