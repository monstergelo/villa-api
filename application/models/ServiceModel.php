<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ServiceModel extends MY_Model {
  public $tablename = 'service';
  public $field = [
    "group_code",
    "code",
    "name",
    "status",
  ];
}

/* End of file VillaModel.php */