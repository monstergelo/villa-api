<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaServiceModel');
    $this->model = $this->VillaServiceModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
