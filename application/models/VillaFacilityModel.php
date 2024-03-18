<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaFacilityModel extends MY_Model {
  public $tablename = 'villa_facility';
  public $field = [
    "id",
    "villa_id",
    "category",
    "position",
    "name",
    "dir_image",
    "status",
  ];
}

/* End of file VillaModel.php */
