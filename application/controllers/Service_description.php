<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service_description
 extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ServiceDescriptionModel');
    $this->model = $this->ServiceDescriptionModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
