<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaAmenitiesModel extends MY_Model {
  public $tablename = 'villa_amenities';
  public $field = [
    "id",
    "villa_id",
    "category",
    "name",
    "dir_image",
    "status",
  ];
}

/* End of file VillaModel.php */
