<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionBookingServiceModel extends MY_Model {
  public $tablename = 'transaction_booking_service';
  public $field = [
    "transaction_id",
    "service_code",
    "service_name",
    "service_date",
    "qty",
    "price",
    "unit",
    "instruction",
  ];
}

/* End of file VillaModel.php */
