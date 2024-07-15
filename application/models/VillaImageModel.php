<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaImageModel extends MY_Model {
  public $tablename = 'villa_image';
  public $field = [
    "parent_id",
    "floor_plan_room",
    "position",
    "type",
    "dir_image",
    "status",
  ];
}

/* End of file VillaModel.php */
