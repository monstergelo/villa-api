<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_amenities extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaAmenitiesModel');
    $this->model = $this->VillaAmenitiesModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
