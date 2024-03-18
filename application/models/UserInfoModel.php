<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserInfoModel extends MY_Model {
  public $tablename = 'user_info';
  public $field = [
    "id",
    "acl_id",
    "company_code",
    "username",
    "password",
    "employee_code",
    "employee_name",
    "email",
    "notes",
    "status",
  ];
}

/* End of file VillaModel.php */
