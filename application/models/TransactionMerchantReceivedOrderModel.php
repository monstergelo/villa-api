<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantReceivedOrderModel extends MY_Model {
  public $tablename = 'transaction_merchant_received_order';
  public $field = [
    "villa_code",
    "villa_name",
    "invoice_no",
    "invoice_date",
    "merchant_code",
    "merchant_name",
    "reff_merchant_order_no",
    "notes",
    "is_approval",
  ];
}

/* End of file TransactionMerchantOrderDetailModel.php */
