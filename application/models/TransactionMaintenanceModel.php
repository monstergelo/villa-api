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
    "requestor_name",
    "department",
    "category",
    "repeat_type",
    "priority",
    "title",
    "task_name",
    "description",
    "provider_employee_code",
    "receiver_employee_code",
    "check_in",
    "check_out",
    "cost",
    "status",
  ];
}

/* End of file VillaModel.php */
