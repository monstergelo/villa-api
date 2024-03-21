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
    "province",
    "district",
    "geolocation_name",
    "geolocation",
    "price",
    "status",
    "ref_ota_id",
    "is_featured",
  ];
}

/* End of file VillaModel.php */
