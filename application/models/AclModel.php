<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AclModel extends MY_Model {
  public $tablename = 'acl';
  public $field = [
    "id",
    "name",
    "is_approval",
    "is_expired_password",
    "approval_term",
  ];
}

/* End of file VillaModel.php */
