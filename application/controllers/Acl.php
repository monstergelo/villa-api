<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Acl extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('AclModel');
    $this->model = $this->AclModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
