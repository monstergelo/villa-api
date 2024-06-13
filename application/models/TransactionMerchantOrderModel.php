<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantOrderModel extends MY_Model {
  public $tablename = 'transaction_merchant_order';
  public $field = [
    "invoice_no",
    "invoice_date",
    "invoice_term",
    "delivery_date",
    "merchant_code",
    "merchant_name",
    "merchant_address",
    "merchant_province",
    "merchant_district",
    "villa_code",
    "villa_name",
    "total",
    "discount_type",
    "discount",
    "discount_percent",
    "grand_total",
    "status",
    "is_paid",
    "notes",
  ];
}

/* End of file TransactionMerchantOrderModel.php */
