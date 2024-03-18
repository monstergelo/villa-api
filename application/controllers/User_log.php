<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('UserLogModel');
    $this->model = $this->UserLogModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
