<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceModel extends MY_Model {
  public $tablename = 'villa_service';
  public $field = [
    "id",
    "parent_id",
    "service_code",
    "price",
    "unit",
    "content",
    "status",
  ];
}

/* End of file VillaModel.php */
