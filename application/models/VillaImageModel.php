<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaImageModel extends MY_Model {
  public $tablename = 'villa_image';
  public $field = [
    "id",
    "parent_id",
    "floor_plan_room",
    "type",
    "dir_image",
    "status",
  ];
}

/* End of file VillaModel.php */
