<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DepositLogModel extends MY_Model {
  public $tablename = 'deposit_log';
  public $field = [
    "deposit_id",
    "status",
    "description",
  ];
}

/* End of file VillaModel.php */
