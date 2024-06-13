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
}

/* End of file VillaModel.php */
