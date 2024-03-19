<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaSpecificationModel extends MY_Model {
  public $tablename = 'villa_specification';
  public $field = [
    "parent_id",
    "parameter",
    "description",
  ];
}

/* End of file VillaModel.php */
