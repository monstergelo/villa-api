<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaBannerModel extends MY_Model {
  public $tablename = 'villa_banner';
  public $field = [
    "id",
    "parent_id",
    "type",
    "position",
    "dir_file",
    "status",
  ];
}

/* End of file VillaModel.php */
