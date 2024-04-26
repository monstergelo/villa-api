<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GroupServiceImageModel extends MY_Model {
  public $tablename = 'group_service_image';
  public $field = [
    "group_service_id",
    "position",
    "title",
    "dir_image",
  ];
}

/* End of file VillaModel.php */
