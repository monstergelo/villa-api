<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatReadLogModel extends MY_Model {
  public $tablename = 'chat_read_log';
  public $field = [
    "department",
    "villa_code",
    "maintenance_no",
    "date_last_read",
  ];
}

/* End of file ChatLogModel.php */
