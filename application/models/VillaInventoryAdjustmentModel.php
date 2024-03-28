<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryAdjustmentModel extends MY_Model {
  public $tablename = 'villa_inventory_adjustment';
  public $field = [
    "voucher_no",
    "date_transaction",
    "villa_code",
    "villa_name",
    "notes",
    "status",
  ];
}

/* End of file VillaModel.php */