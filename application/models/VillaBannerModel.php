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

	public function insert($data) {
		if(!in_array($this->tablename, $this->no_date_table)){
			$data["date_inserted"] = !empty($data["date_inserted"]) ? $data["date_inserted"] : date("Y-m-d H:i:s"); 
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s"); 
		}

    $query = $this->db->replace($this->tablename , $data);
    return $this->db->insert_id();
  }
}

/* End of file VillaModel.php */
