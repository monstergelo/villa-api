<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_image extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaImageModel');
    $this->model = $this->VillaImageModel ;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
