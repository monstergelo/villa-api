<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMaintenanceFeedbackModel extends MY_Model {
  public $tablename = 'transaction_maintenance_feedback';
  public $field = [
    "parent_id",
    "category",
    "notes",
  ];
}

/* End of file VillaModel.php */
