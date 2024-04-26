<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_group_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaGroupServiceModel');
    $this->load->model('VillaGroupServiceFaqModel');
    $this->load->model('VillaGroupServiceDescriptionModel');
    $this->load->model('VillaGroupServiceImageModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('VillaModel');
    $this->model = $this->VillaGroupServiceModel ;

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "parent_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_group_service_faq",
        "model" => $this->VillaGroupServiceFaqModel,
        "type"  => "many",
        "from"  => ["villa_id", "group_service_code"],
        "to"    => ["parent_id", "group_service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_group_service_description",
        "model" => $this->VillaGroupServiceDescriptionModel,
        "type"  => "many",
        "from"  => ["villa_id", "group_service_code"],
        "to"    => ["parent_id", "group_service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_group_service_image",
        "model" => $this->VillaGroupServiceImageModel,
        "type"  => "many",
        "from"  => ["villa_id", "group_service_code"],
        "to"    => ["parent_id", "group_service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_service",
        "model" => $this->VillaServiceModel,
        "type"  => "single",
        "from"  => ["parent_id", "group_service_code"],
        "to"    => ["parent_id", "group_service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "price" => null,
        "unit" => null,
        "status" => null,
        "service" => null
      ],
      "detail" => [
        "parent_id" => null,
        "service_code" => null,
        "price" => null,
        "unit" => null,
        "content" => null,
        "status" => null,
        "service" => null,
        "villa_service_faq" => null,
      ]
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
