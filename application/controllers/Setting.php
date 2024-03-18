<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('SettingModel');
    $this->model = $this->SettingModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
