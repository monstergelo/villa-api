<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaGuestChatLogModel extends MY_Model {
  public $tablename = 'transaction_villa_guest_chat_log';
  public $field = [
    "transaction_id",
    "dir_image",
    "comment",
  ];
}

/* End of file VillaModel.php */
