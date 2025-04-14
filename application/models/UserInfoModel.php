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

//=================================================================
	public function employee_summary($filter = [], $option = []) {
		//filter
		foreach ($filter as $key => $value) {
			if(is_array($value)) {
				$this->db->where_in($key, $value);
			} else {
				$this->db->where($key, $value);
			}
		}

		if(!empty($option["limit"])) {
			$limit = $option["limit"] ?? 0;
			$offset = $option["offset"] ?? 0;
			$this->db->limit($limit, $offset);
		}

		$this->db->select("u.employee_name");
		$this->db->select("acl.name AS division");
		$this->db->from("user_info u");
		$this->db->join("acl", "acl.id = u.acl_id");
		$this->db->join("user_info_villa uv", "uv.parent_id = u.id");
		$query = $this->db->get();

		return $query->result_array();
	}

//=================================================================
  public function getVillaEmployee($filter = [], $option = []) {
    //filter
    foreach ($filter as $key => $value) {
      if(is_array($value)) {
        $this->db->where_in("employee.$key", $value);
      } else {
        $this->db->where("employee.$key", $value);
      }
    }

    if(!empty($option["limit"])) {
      $limit = $option["limit"] ?? 0;
      $offset = $option["offset"] ?? 0;
      $this->db->limit($limit, $offset);
    }

    $this->db->select("villa.name");
    $this->db->select("villa.code");
    $this->db->select("employee.*");
    $this->db->from("user_info employee");
    $this->db->join("user_info_villa uv", "uv.parent_id = employee.id");
    $this->db->join("villa", "villa.code = uv.villa_code");
    $query = $this->db->get();

    return $query->result_array();
  }
}

/* End of file VillaModel.php */
