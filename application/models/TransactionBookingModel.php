<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionBookingModel extends MY_Model {
  public $tablename = 'transaction_booking';
  public $field = [
    "id",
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
}

/* End of file VillaModel.php */
