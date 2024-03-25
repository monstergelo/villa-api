<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AclDetailModel extends MY_Model {
  public $tablename = 'acl_detail';
  public $field = [
    "acl_id",
    "mod_pos",
    "mod_category_name",
    "mod_name",
    "status",
  ];

  public function update_alternate($data) {
    foreach ($data as $datum) {
      $this->db->where('acl_id', $datum["acl_id"]);
      $this->db->where('mod_name', $datum["mod_name"]);
      $query = $this->db->update($this->tablename , $datum);

      if($this->db->affected_rows() < 1) {
        $query = $this->db->insert($this->tablename , $datum);
      }
    }
  }
}

/* End of file VillaModel.php */
