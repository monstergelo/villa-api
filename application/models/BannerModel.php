<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BannerModel extends MY_Model {
  public $tablename = 'banner';
  public $field = [
    "type",
    "position",
    "dir_file",
    "status",
  ];
}

/* End of file VillaModel.php */
