<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_floor_plan extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaFloorPlanModel');
    $this->model = $this->VillaFloorPlanModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
