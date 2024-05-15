<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaModel extends MY_Model {
  public $tablename = 'transaction_villa';
  public $field = [
    "transaction_date",
    "guest_email",
    "guest_name",
    "guest_phone_number",
    "villa_code",
    "villa_name",
    "room_no",
    "bookability",
    "check_in",
    "check_out",
    "message",
    "total_cost",
    "is_void",
  ];
}

/* End of file VillaModel.php */
