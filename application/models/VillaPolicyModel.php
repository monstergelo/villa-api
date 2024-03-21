<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaPolicyModel extends MY_Model {
  public $tablename = 'villa_policy';
  public $field = [
    "parent_id",
    "category",
    "position",
    "dir_icon",
    "description",
  ];
}

/* End of file VillaModel.php */
