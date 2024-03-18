<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_review extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaReviewModel');
    $this->model = $this->VillaReviewModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
