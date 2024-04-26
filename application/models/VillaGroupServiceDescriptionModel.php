<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaGroupServiceDescriptionModel extends MY_Model {
  public $tablename = 'villa_group_service_description';
  public $field = [
    "villa_id",
    "group_service_code",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
