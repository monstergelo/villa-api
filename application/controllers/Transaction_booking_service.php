<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingServiceModel');
    $this->model = $this->TransactionBookingServiceModel;
	}

  protected $params = [
  
  ];
}

/* End of file Villa.php */
