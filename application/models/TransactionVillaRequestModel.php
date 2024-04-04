<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaRequestModel extends MY_Model {
  public $tablename = 'transaction_villa_request';
  public $field = [
    "transaction_id",
    "request_date",
    "description",
  ];
}

/* End of file VillaModel.php */
