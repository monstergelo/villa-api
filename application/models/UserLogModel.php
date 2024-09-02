<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserLogModel extends MY_Model {
  public $tablename = 'user_log';
  public $field = [
    "company_code",
    "date_transaction",
    "user_ip",
    "user_id",
    "username",
    "ref_table",
    "ref_id",
    "user_command",
    "description",
    "command_code",
    "endpoint",
    "request_body",
    "description",
  ];
}

/* End of file VillaModel.php */
