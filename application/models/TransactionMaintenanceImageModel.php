<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMaintenanceImageModel extends MY_Model {
  public $tablename = 'transaction_maintenance_image';
  public $field = [
    "parent_id",
    "dir_image",
    "description",
  ];
}

/* End of file VillaModel.php */
