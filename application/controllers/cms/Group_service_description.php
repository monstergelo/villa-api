<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Group_service_description extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('GroupServiceDescriptionModel');
    $this->load->model('GroupServiceModel');
    $this->model = $this->GroupServiceDescriptionModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [

    ];

    $this->relation = [
      [
        "name"  => "group_service",
        "model" => $this->GroupServiceModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "group_service_id",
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
        "group_service" => null,
      ]),
      "detail" => array_merge($this->model_field, [
        "id" => null,
        "group_service" => null,
      ]),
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
