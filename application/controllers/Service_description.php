<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service_description
 extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ServiceDescriptionModel');
    $this->load->model('ServiceModel');
    $this->model = $this->ServiceDescriptionModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->relation = [
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "service_id",
        "relation" => [],
        "cascade_delete" => false,
      ]
    ];

    $this->params = [
      "create" => array_merge($this->model_field, []),
      "update" => array_merge($this->model_field, [
        "id" => null,
      ]),
      "list" => array_merge($this->model_field, [
        "id" => null,
        "service" => null,
      ]),
      "detail" => array_merge($this->model_field, [
        "id" => null,
        "service" => null,
      ]),
    ];
  }
}

/* End of file Villa.php */
