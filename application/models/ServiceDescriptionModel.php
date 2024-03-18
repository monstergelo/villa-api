<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ServiceDescriptionModel extends MY_Model {
  public $tablename = 'service_description';
  public $field = [
    "id",
    "service_id",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
