<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionCheckoutModel extends MY_Model {
  public $tablename = 'transaction_checkout';
  public $field = [
    "transaction_no",
    "transaction_date",
    "villa_code",
    "villa_name",
    "guest_email",
    "guest_name",
    "check_in",
    "check_out",
    "cost",
    "deposit",
    "status",
    "notes",
  ];
}

