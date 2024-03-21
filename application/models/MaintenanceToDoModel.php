<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MaintenanceToDoModel extends MY_Model {
  public $tablename = 'maintenance_to_do';
  public $field = [
    "parent_id",
    "position",
    "description",
  ];
}

/* End of file VillaModel.php */
