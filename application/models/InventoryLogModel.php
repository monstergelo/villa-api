<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class InventoryLogModel extends MY_Model {
  public $tablename = 'inventory_log';
  public $field = [
    "branch_id", //villa_id
    "date",
    "product_code",
    "product_name",
    "unit",
    "description",
    "qty",
    "ref_table",
    "ref_id",
  ];
}

/* End of file VillaModel.php */
