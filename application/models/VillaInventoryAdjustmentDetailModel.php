<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryAdjustmentDetailModel extends MY_Model {
  public $tablename = 'villa_inventory_adjustment_detail';
  public $field = [
    "parent_id",
    "product_code",
    "product_name",
    "unit",
    "qty_system",
    "qty",
    "reason",
  ];
}

/* End of file VillaModel.php */