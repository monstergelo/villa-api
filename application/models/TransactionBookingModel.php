<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionBookingModel extends MY_Model {
  public $tablename = 'transaction_booking';
  public $field = [
    "transaction_date",
    "transaction_no",
    "guest_email",
    "guest_name",
    "villa_code",
    "villa_name",
    "room_no",
    "status",
    "notes",
  ];

  public function getAll($filter = []) {
    $this->db->select("transaction_booking.*");
    $this->db->select("GROUP_CONCAT(transaction_booking_service.service_name) AS service_type");
    $this->db->from("transaction_booking");
    $this->db->join("transaction_booking_service", "transaction_booking.id = transaction_booking_service.transaction_id");
    $this->db->where($filter);
    $this->db->group_by("transaction_booking.id");

    $query = $this->db->get()->result_array();
    return $query;
  }
}

/* End of file VillaModel.php */
