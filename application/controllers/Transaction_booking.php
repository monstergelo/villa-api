<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
    $this->model = $this->TransactionBookingModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
