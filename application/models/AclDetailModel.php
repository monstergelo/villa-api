<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AclDetailModel extends MY_Model {
  public $tablename = 'acl_detail';
  public $field = [
    "id",
    "acl_id",
    "mod_pos",
    "mod_category_name",
    "mod_name",
    "status",
  ];
}

/* End of file VillaModel.php */
