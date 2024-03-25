<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaFaqModel extends MY_Model {
  public $tablename = 'villa_faq';
  public $field = [
    "villa_id",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
