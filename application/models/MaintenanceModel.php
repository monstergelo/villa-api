<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MaintenanceModel extends MY_Model {
  public $tablename = 'schedule_maintenance';
  public $field = [
    "name",
    "code",
    "villa_code",
    "villa_name",
    "department",
    "category",
    "repeat_type",
    "repeat_on",
    "priority",
    "description",
    "status",
  ];
}

/* End of file VillaModel.php */
