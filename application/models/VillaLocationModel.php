<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaLocationModel extends MY_Model {
  public $tablename = 'villa_location';
  public $field = [
    "parent_id",
    "category",
    "geolocation_name",
    "geolocation",
    "status",
  ];
}

/* End of file VillaModel.php */
