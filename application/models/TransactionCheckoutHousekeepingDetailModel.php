<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionCheckoutHousekeepingDetailModel extends MY_Model {
  public $tablename = 'transaction_checkout_housekeeping_detail';
  public $field = [
    "transaction_id",
    "housekeeping_id",
    "product_code",
    "product_name",
    "product_unit",
    "qty",
    "is_available",
    "actual_qty",
  ];
}

