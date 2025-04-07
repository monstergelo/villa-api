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

  public function pushLog($data) {
    $inserted;

    foreach ($data["detail"] as $key => $value) {
      $pushData = [
        "branch_id" => !empty($data["villa"]["id"]) ? $data["villa"]["id"] : '0',
        "date"          => $data["date"],
        "product_code"  => $value["product_code"],
        "product_name"  => $value["product_name"],
        "unit"          => $value["unit"],
        "description"   => "",
        "qty"           => $value["qty"],
        "ref_table"     => 'received_order',
        "ref_id"        => $data["inserted_id"],
        "pic"        => $value["pic"],
      ];
  
      $query = $this->db->insert("inventory_log", $pushData); 
      $inserted = $this->db->insert_id();
    }
  
    return $inserted;
  }
}

/* End of file TransactionMerchantOrderDetailModel.php */