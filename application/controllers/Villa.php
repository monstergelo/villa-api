<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->name = "villa";
    $this->model = $this->VillaModel;
	}

  protected $params = [
    "create" => [
      "code"              => null, 
      "name"              => null, 
      "title"             => null, 
      "short_description" => null, 
      "description"       => null, 
      "province"          => null, 
      "district"          => null, 
      "geolocation_name"  => null, 
      "geolocation"       => null, 
      "price"             => null, 
      "status"            => 1, 
      "ref_ota_id"        => null
    ]
  ];
}

/* End of file Villa.php */
