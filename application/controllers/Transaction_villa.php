<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionVillaModel');
    $this->model = $this->TransactionVillaModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
