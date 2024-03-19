<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaServiceFaqModel extends MY_Model {
  public $tablename = 'villa_service_faq';
  public $field = [
    "villa_id",
    "service_code",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
