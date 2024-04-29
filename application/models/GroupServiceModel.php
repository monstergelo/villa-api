<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GroupServiceModel extends MY_Model {
  public $tablename = 'group_service';
  public $field = [
    "code",
    "name",
    "content",
    "dir_thumbnail",
    "status",
  ];

  public function getVilla($service_code) {
    $villa = $this->query('
    SELECT 
      v.id,
      v.name,
      vs.group_service_code AS service_code,
      b.dir_file AS dir_image
    FROM villa_group_service vs
    JOIN villa v ON v.id = vs.parent_id
    JOIN villa_banner b ON b.parent_id = v.id
    WHERE vs.group_service_code = :service_code
    GROUP BY v.id
    ', [
      ":service_code" => $service_code
    ]);

    return $villa->result_array();
  }
}

/* End of file VillaModel.php */