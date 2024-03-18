<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ArticleModel extends MY_Model {
  public $tablename = 'article';
  public $field = [
    "id",
    "category",
    "content_date",
    "title",
    "short_description",
    "dir_thumbnail",
    "content",
    "author",
    "source_url",
    "status",
  ];
}

/* End of file VillaModel.php */
