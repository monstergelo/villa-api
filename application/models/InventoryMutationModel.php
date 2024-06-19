<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class InventoryMutationModel extends MY_Model {
  public $tablename = 'inventory_mutation';
  public $field = [
    "invoice_no",
    "invoice_date",
    "sender_villa_code",
    "sender_villa_name",
    "receiver_villa_code",
    "receiver_villa_name",
    "notes",
    "status",
  ];

  public function pushLog($data) {
    $inserted = [];

    foreach ($data["detail"] as $key => $value) {
      $pushData = [
        "branch_id" => !empty($data["sender"]["id"]) ? $data["sender"]["id"] : '0',
        "date"          => $data["date"],
        "product_code"  => $value["product_code"],
        "product_name"  => $value["product_name"],
        "unit"          => $value["unit"],
        "description"   => "",
        "qty"           => -1 * $value["qty"],
        "ref_table"     => 'inventory_mutation',
        "ref_id"        => $data["inserted_id"],
      ];
  
      $query = $this->db->insert("inventory_log", $pushData); 
      $inserted[] = $this->db->insert_id();
      
      $pushData["branch_id"] = !empty($data["receiver"]["id"]) ? $data["receiver"]["id"] : '0';
      $pushData["qty"] = $value["qty"];
      $query = $this->db->insert("inventory_log", $pushData);
      $inserted[] = $this->db->insert_id();
    }
  
    return $inserted;
  }
}

/* End of file VillaModel.php */
