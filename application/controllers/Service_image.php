<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service_image extends MY_Controller {
  protected $name = "service_image";

	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('ServiceModel');
    $this->load->model('ServiceImageModel');
    $this->model = $this->ServiceImageModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->relation = [
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "single",
        "from"  => "id", // punya model ini
        "to"    => "service_id", // punya model yang dituju
        "relation" => [],
        "cascade_delete" => false,
      ]
    ];

    $this->file = [
      "dir_image" => null
    ];

    $this->params = [
      
    ];
	}
}

/* End of file Villa.php */
