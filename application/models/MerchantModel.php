<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantModel extends MY_Model {
  public $tablename = 'merchant';
  public $field = [
    "code",
    "name",
    "address",
    "province",
    "district",
    "email",
    "phone",
    "owner_name",
    "wa",
    "geolocation",
    "status",
    "username",
    "password",
    "notes",
  ];
}

/* End of file MerchantModel.php */
