<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GetInTouchModel extends MY_Model {
  public $tablename = 'get_in_touch';
  public $field = [
    "guest_name",
    "guest_email",
    "comment",
    "feedback",
  ];
}

/* End of file ChatLogModel.php */
