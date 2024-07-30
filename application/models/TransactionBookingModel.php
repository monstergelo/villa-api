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

  public function getAll($filter = [], $option = []) {
    $this->db->select("transaction_booking.*");
    $this->db->select("GROUP_CONCAT(transaction_booking_service.service_name) AS service_type");
    $this->db->from("transaction_booking");
    $this->db->join("transaction_booking_service", "transaction_booking.id = transaction_booking_service.transaction_id");
    $this->db->group_by("transaction_booking.id");

    if(!empty($filter["search"])) {
      $fields = [
        'transaction_booking.transaction_date',
        'transaction_booking.transaction_no',
        'transaction_booking.guest_email',
        'transaction_booking.guest_name',
        'transaction_booking.villa_code',
        'transaction_booking.villa_name',
        'transaction_booking.room_no',
        'transaction_booking.notes',
        'transaction_booking_service.service_name',
      ];

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $filter["search"]);
      }
      $this->db->group_end();

      unset($filter["search"]);
    }

    if(!empty($filter["service_type"])) {
      foreach ($filter["service_type"] as $key => $value) {
        $this->db->having("GROUP_CONCAT(transaction_booking_service.service_code) LIKE '%".$value."%'");
      }

      unset($filter["service_type"]);
    }
    $this->db->where($filter);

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

    $query = $this->db->get()->result_array();
    return $query;
  }
}

/* End of file VillaModel.php */
