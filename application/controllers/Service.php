<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ServiceModel');
    $this->model = $this->ServiceModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
