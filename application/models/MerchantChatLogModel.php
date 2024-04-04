<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantChatLogModel extends MY_Model {
  public $tablename = 'merchant_chat_log';
  public $field = [
    "parent_id",
    "dir_image",
    "comment",
  ];
}

/* End of file MerchantChatLogModel.php */
