<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaGroupServiceFaqModel extends MY_Model {
  public $tablename = 'villa_group_service_faq';
  public $field = [
    "villa_id",
    "group_service_code",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
