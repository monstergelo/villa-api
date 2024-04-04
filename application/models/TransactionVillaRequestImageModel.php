<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaRequestImageModel extends MY_Model {
  public $tablename = 'transaction_villa_request_image';
  public $field = [
    "transaction_id",
    "request_id",
    "description",
  ];
}

/* End of file VillaModel.php */
