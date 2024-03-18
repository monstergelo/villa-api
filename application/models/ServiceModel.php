<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ServiceModel extends MY_Model {
  public $tablename = 'service';
  public $field = [
    "id",
    "code",
    "name",
    "content",
    "dir_thumbnail",
    "status",
    "pic",
  ];
}

/* End of file VillaModel.php */
