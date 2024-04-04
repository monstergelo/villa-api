<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMaintenanceFeedbackImageModel extends MY_Model {
  public $tablename = 'transaction_maintenance_feedback_image';
  public $field = [
    "parent_id",
    "category",
    "dir_image",
    "description",
  ];
}

/* End of file VillaModel.php */
