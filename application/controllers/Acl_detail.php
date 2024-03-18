<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Acl_detail extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('AclDetailModel');
    $this->model = $this->AclDetailModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
