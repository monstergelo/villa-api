<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GroupServiceModel extends MY_Model {
  public $tablename = 'group_service';
  public $field = [
    "code",
    "name",
    "content",
    "dir_thumbnail",
    "status",
  ];
}

/* End of file VillaModel.php */