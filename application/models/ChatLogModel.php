<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatLogModel extends MY_Model {
  public $tablename = 'chat_log';
  public $field = [
    "department",
    "villa_code",
    "maintenance_no",
    "dir_image",
    "comment",
  ];
}

/* End of file ChatLogModel.php */
