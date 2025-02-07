<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceModel extends MY_Model {
  public $tablename = 'villa_service';
  public $field = [
    "parent_id",
    "group_service_code",
    "service_code",
    "name",
    "price",
    "unit",
    "status",
  ];

//=================================================================
	public function service_list($filter = [], $option = []) {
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

		$this->db->select("v.code AS villa_code");
		$this->db->select("g.name AS service_name");
		$this->db->from("villa_group_service vg");
		$this->db->join("villa v", "v.id = vg.parent_id");
		$this->db->join("group_service g", "g.code = vg.group_service_code");
		$query = $this->db->get();

		return $query->result_array();
	}
}

/* End of file VillaModel.php */
