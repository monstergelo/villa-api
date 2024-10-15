<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionCheckoutHousekeepingImageModel extends MY_Model {
  public $tablename = 'transaction_checkout_housekeeping_image';
  public $field = [
    "transaction_id",
    "housekeeping_id",
    "dir_image",
  ];
}

