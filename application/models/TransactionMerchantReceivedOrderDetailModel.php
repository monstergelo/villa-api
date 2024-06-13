<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantReceivedOrderDetailModel extends MY_Model {
  public $tablename = 'transaction_merchant_received_order_detail';
  public $field = [
    "parent_id",
    "product_code",
    "product_name",
    "unit",
    "qty",
  ];
}

/* End of file TransactionMerchantOrderDetailModel.php */
