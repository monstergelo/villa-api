<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantProductModel extends MY_Model {
  public $tablename = 'merchant_product';
  public $field = [
    "type",
    "category",
    "subcategory",
    "code",
    "name",
    "unit",
    "status",
  ];
}

/* End of file MerchantProductModel.php */
