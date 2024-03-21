<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MaintenanceModel extends MY_Model {
  public $tablename = 'maintenance';
  public $field = [
    "name",
    "villa_code",
    "villa_name",
    "category",
    "priority",
    "description",
  ];
}

/* End of file VillaModel.php */
