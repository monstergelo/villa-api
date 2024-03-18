<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_service_faq extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaServiceFaqModel');
    $this->model = $this->VillaServiceFaqModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
