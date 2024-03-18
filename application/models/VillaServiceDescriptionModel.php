<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceDescriptionModel extends MY_Model {
  public $tablename = 'villa_service_description';
  public $field = [
    "id",
    "villa_id",
    "service_code",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
