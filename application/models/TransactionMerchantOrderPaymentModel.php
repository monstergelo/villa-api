<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantOrderPaymentModel extends MY_Model {
  public $tablename = 'transaction_merchant_order_payment';
  public $field = [
    "parent_id",
    "payment_date",
    "payment_coa_type",
    "payment_coa_bank",
    "payment_coa_no",
    "payment_coa_name",
    "total",
    "payment_status",
    "image_dir",
    "notes"
  ];
}

/* End of file TransactionMerchantOrderModel.php */