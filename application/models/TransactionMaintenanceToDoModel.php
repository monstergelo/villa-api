<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMaintenanceToDoModel extends MY_Model {
  public $tablename = 'transaction_maintenance_to_do';
  public $field = [
    "parent_id",
    "position",
    "category",
    "description",
    "feedback",
    "status",
  ];
}

/* End of file VillaModel.php */
