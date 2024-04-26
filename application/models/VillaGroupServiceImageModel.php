<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaGroupServiceImageModel extends MY_Model {
  public $tablename = 'villa_group_service_image';
  public $field = [
    "villa_id",
    "group_service_code",
    "position",
    "title",
    "dir_image",
  ];
}

/* End of file VillaModel.php */
