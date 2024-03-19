<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('ServiceModel');
    $this->load->model('ServiceDescriptionModel');
    $this->model = $this->ServiceModel;

    $this->model_field = array_to_associative($this->model->field);

    $this->relation = [
      [
        "name"  => "service_description",
        "model" => $this->ServiceDescriptionModel,
        "type"  => "many",
        "from"  => "service_id",
        "to"    => "id",
        "relation" => [],
      ]
    ];

    $this->params = [
      "create" => array_merge($this->model_field, []),
      "update" => array_merge($this->model_field, [
        "id" => null,
      ]),
      "list" => array_merge($this->model_field, [
        "id" => null,
      ]),
      "detail" => array_merge($this->model_field, [
        "id" => null,
        "service_description" => null,
      ]),
    ];
	}
}

/* End of file Villa.php */
