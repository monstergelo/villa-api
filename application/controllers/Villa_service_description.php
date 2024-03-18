<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_service_description extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaServiceDescriptionModel');
    $this->model = $this->VillaServiceDescriptionModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
