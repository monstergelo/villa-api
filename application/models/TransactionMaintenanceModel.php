<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMaintenanceModel extends MY_Model {
  public $tablename = 'transaction_maintenance';
  public $field = [
    "transaction_date",
    "transaction_no",
    "villa_code",
    "villa_name",
    "type",
    "category",
    "priority",
    "description",
    "employee_code",
    "cost",
    "status",
  ];
}

/* End of file VillaModel.php */
