<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceImageModel extends MY_Model {
  public $tablename = 'villa_service_image';
  public $field = [
    "id",
    "villa_id",
    "service_code",
    "position",
    "title",
    "dir_image",
  ];
}

/* End of file VillaModel.php */
