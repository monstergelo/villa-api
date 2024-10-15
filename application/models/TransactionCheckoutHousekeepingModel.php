<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionCheckoutHousekeepingModel extends MY_Model {
  public $tablename = 'transaction_checkout_housekeeping';
  public $field = [
    "transaction_id",
    "inspection_date",
    "room_name",
    "receiver_employee_code",
    "status",
    "notes",
  ];
}

