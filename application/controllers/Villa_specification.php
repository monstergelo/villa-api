<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_specification extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaSpecificationModel');
    $this->model = $this->VillaSpecificationModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
