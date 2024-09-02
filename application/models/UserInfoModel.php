<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserInfoModel extends MY_Model {
  public $tablename = 'user_info';
  public $field = [
    "acl_id",
    "username",
    "password",
    "employee_code",
    "employee_name",
    "profile_picture",
    "email",
    "notes",
    "status",
  ];

  public function department_get($department) {
    $query = $this->query(
      "SELECT *
       FROM user_info
       JOIN acl ON acl.id = user_info.acl_id
       WHERE acl.name IN :department
      "
    , 
    [
      ":department" => $department
    ]);

    return $query->result_array();
  }
}

/* End of file VillaModel.php */
