<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaFloorPlanModel extends MY_Model {
  public $tablename = 'villa_floor_plan';
  public $field = [
    "id",
    "villa_id",
    "position",
    "name",
    "dir_image",
    "status",
  ];
}

/* End of file VillaModel.php */
