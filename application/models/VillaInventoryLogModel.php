<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryLogModel extends MY_Model {
  public $tablename = 'villa_inventory_log';
  public $field = [
    "parent_id",
    "transaction_date",
    "product_name",
    "unit",
    "description",
    "qty",
  ];
}

/* End of file VillaModel.php */
