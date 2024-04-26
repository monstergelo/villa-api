<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Group_service_image extends MY_Controller {
  protected $name = "group_service_image";

	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('GroupServiceModel');
    $this->load->model('GroupServiceImageModel');
    $this->model = $this->GroupServiceImageModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->relation = [
      [
        "name"  => "group_service",
        "model" => $this->GroupServiceModel,
        "type"  => "single",
        "from"  => "id", // punya model ini
        "to"    => "group_service_id", // punya model yang dituju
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

//======================================================================
// CONTOH
//======================================================================
// $this->relation = [
//   [
//     "name"  => "service_description",
//     "model" => $this->ServiceDescriptionModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
//   [
//     "name"  => "service_image",
//     "model" => $this->ServiceImageModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
// ];

// $this->params = [
//   "list" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "create" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "update" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "detail" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ]
// ];

// $this->file = [
//   "dir_image" => null
// ];

/* End of file Villa.php */
