<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantProductModel extends MY_Model {
  public $tablename = 'transaction_merchant_product';
  public $field = [
    "merchant_code",
    "merchant_name",
    "type",
    "code",
    "name",
    "description",
    "dir_image",
    "unit",
    "price",
    "status",
  ];
}

/* End of file TransactionMerchantOrderDetailModel.php */
