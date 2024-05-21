<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceModel extends MY_Model {
  public $tablename = 'villa_service';
  public $field = [
    "parent_id",
    "group_service_code",
    "service_code",
    "name",
    "price",
    "unit",
    "status",
  ];
}

/* End of file VillaModel.php */
