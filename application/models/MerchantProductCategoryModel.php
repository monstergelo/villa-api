<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantProductCategoryModel extends MY_Model {
  public $tablename = 'merchant_product_category';
  public $field = [
    "code",
    "type",
    "category",
    "subcategory",
    "image_dir",
    "status",
    "notes",
  ];
}

/* End of file MerchantProductModel.php */
