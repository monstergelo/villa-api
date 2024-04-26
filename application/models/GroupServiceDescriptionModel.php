<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GroupServiceDescriptionModel extends MY_Model {
  public $tablename = 'group_service_description';
  public $field = [
    "group_service_id",
    "position",
    "title",
    "description",
  ];
}

/* End of file VillaModel.php */
