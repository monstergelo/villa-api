<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MaintenanceToDoModel extends MY_Model {
  public $tablename = 'schedule_maintenance_to_do';
  public $field = [
    "parent_id",
    "position",
    "category",
    "description",
  ];
}

/* End of file VillaModel.php */
