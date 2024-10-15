<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionCheckoutDetailModel extends MY_Model {
  public $tablename = 'transaction_checkout_detail';
  public $field = [
    "transaction_id",
    "room_name",
    "product_code",
    "product_name",
    "product_unit",
    "total_qty",
    "price",
  ];
}

