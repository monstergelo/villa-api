<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryModel extends MY_Model {
  public $tablename = 'villa_inventory';
  public $field = [
    "villa_code",
    "villa_name",
    "category",
    "subcategory",
    "code",
    "name",
    "unit",
    "qty",
    "status",
  ];
}

/* End of file VillaModel.php */