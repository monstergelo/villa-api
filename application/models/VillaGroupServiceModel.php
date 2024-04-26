<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaGroupServiceModel extends MY_Model {
  public $tablename = 'villa_group_service';
  public $field = [
    "parent_id",
    "group_service_code",
    "content",
    "status",
  ];

  public function getVilla($service_code) {
    $villa = $this->query('
      SELECT 
        v.id,
        v.name,
        vs.service_code,
        i.dir_image
      FROM villa_group_service vs
      JOIN villa v ON v.id = vs.parent_id
      JOIN group_service s ON s.code = vs.group_service_code
      JOIN group_service_image i ON i.service_id = s.id
      WHERE vs.group_service_code = :service_code
    ', [
      ":service_code" => $service_code
    ]);

    return $villa->result_array();
  }
}

/* End of file VillaModel.php */
