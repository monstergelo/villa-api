<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_banner extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaBannerModel');
    $this->model = $this->VillaBannerModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
