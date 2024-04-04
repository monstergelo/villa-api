<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantOrderDetailModel extends MY_Model {
  public $tablename = 'transaction_merchant_order_detail';
  public $field = [
    "parent_id",
    "product_code",
    "product_name",
    "qty",
    "unity",
    "price",
  ];
}

/* End of file TransactionMerchantOrderDetailModel.php */
