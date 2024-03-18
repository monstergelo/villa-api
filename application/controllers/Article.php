<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ArticleModel');
    $this->model = $this->ArticleModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
