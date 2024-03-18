<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SettingModel extends MY_Model {
  public $tablename = 'setting';
  public $field = [
    "id",
    "parameter",
    "description",
  ];
}

/* End of file VillaModel.php */
