<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_floor_plan_room extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaFloorPlanRoomModel');
    $this->model = $this->VillaFloorPlanRoomModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
