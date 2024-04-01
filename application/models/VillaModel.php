<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaModel extends MY_Model {
  public $tablename = 'villa';
  public $field = [
    "code",
    "name",
    "title",
    "short_description",
    "description",
    "num_bedroom",
    "num_bathroom",
    "province",
    "district",
    "geolocation_name",
    "geolocation",
    "price",
    "status",
    "recommendation",
    "is_featured",
    "ref_ota_id",
  ];
}

/* End of file VillaModel.php */
