<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_facility extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaFacilityModel');
    $this->model = $this->VillaFacilityModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
