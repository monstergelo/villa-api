<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaReviewModel extends MY_Model {
  public $tablename = 'villa_review';
  public $field = [
    "id",
    "parent_id",
    "review_date",
    "guest_name",
    "city",
    "country",
    "comment",
    "status",
  ];
}

/* End of file VillaModel.php */
