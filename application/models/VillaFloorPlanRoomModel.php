<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaFloorPlanRoomModel extends MY_Model {
  public $tablename = 'villa_floor_plan_room';
  public $field = [
    "id",
    "villa_id",
    "floor_plan_id",
    "room_name",
    "pos_x",
    "pos_y",
  ];
}

/* End of file VillaModel.php */
