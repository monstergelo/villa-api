<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_service_image extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaServiceImageModel');
    $this->model = $this->VillaServiceImageModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
