<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ServiceImageModel extends MY_Model {
  public $tablename = 'service_image';
  public $field = [
    "id",
    "service_id",
    "position",
    "title",
    "dir_image",
  ];
}

/* End of file VillaModel.php */
