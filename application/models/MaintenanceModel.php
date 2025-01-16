<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MaintenanceModel extends MY_Model {
  public $tablename = 'schedule_maintenance';
  public $field = [
    "name",
    "code",
    "villa_code",
    "villa_name",
    "department",
    "category",
    "repeat_type",
    "repeat_on",
    "priority",
    "description",
    "status",
  ];

  public function getCategory() {
    $this->db->select("LOWER(category) as category");
    $this->db->from("schedule_maintenance");
    $this->db->where("category <>", "");
    $this->db->group_by("LOWER(category)");

    $query = $this->db->get()->result_array();

    return $query;
  }

  public function getScheduled() {
    $this->db->select("*");
    $this->db->from("schedule_maintenance");
    $this->db->where("repeat_type IS NOT NULL");
    $this->db->where("repeat_type <>", "");
    $this->db->where("status", "1");

    $query = $this->db->get()->result_array();
    return $query;
  }
}

/* End of file VillaModel.php */
