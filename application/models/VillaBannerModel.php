<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaBannerModel extends MY_Model {
  public $tablename = 'villa_banner';
  public $field = [
    "parent_id",
    "type",
    "title",
    "position",
    "dir_file",
    "status",
  ];
}

/* End of file VillaModel.php */
