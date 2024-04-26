<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserInfoVillaModel extends MY_Model {
  public $tablename = 'user_info_villa';
  public $field = [
    "parent_id",
    "villa_code",
  ];
}

/* End of file VillaModel.php */
