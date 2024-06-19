<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class InventoryMutationDetailModel extends MY_Model {
  public $tablename = 'inventory_mutation_detail';
  public $field = [
    "parent_id",
    "product_code",
    "product_name",
    "unit",
    "qty",
  ];
}

/* End of file VillaModel.php */
