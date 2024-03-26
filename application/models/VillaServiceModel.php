<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceModel extends MY_Model {
  public $tablename = 'villa_service';
  public $field = [
    "parent_id",
    "service_code",
    "price",
    "unit",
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
      FROM villa_service vs
      JOIN villa v ON v.id = vs.parent_id
      JOIN service s ON s.code = vs.service_code
      JOIN service_image i ON i.service_id = s.id
      WHERE vs.service_code = :service_code
    ', [
      ":service_code" => $service_code
    ]);

    return $villa->result_array();
  }
}

/* End of file VillaModel.php */
