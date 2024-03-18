<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_info extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('UserInfoModel');
    $this->model = $this->UserInfoModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
