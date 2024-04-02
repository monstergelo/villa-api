<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaServiceModel');
    $this->load->model('VillaServiceFaqModel');
    $this->load->model('VillaModel');
    $this->load->model('ServiceModel');
    $this->load->model('ServiceDescriptionModel');
    $this->load->model('ServiceImageModel');
    $this->model = $this->VillaServiceModel ;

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
        "name"  => "villa_service_faq",
        "model" => $this->VillaServiceFaqModel,
        "type"  => "many",
        "from"  => ["villa_id", "service_code"],
        "to"    => ["parent_id", "service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "service_code",
        "relation" => [
          [
            "name"  => "service_description",
            "model" => $this->ServiceDescriptionModel,
            "type"  => "many",
            "from"  => "service_id",
            "to"    => "id",
            "relation" => [],
            "cascade_delete" => false,
          ],
          [
            "name"  => "service_image",
            "model" => $this->ServiceImageModel,
            "type"  => "many",
            "from"  => "service_id",
            "to"    => "id",
            "relation" => [],
            "cascade_delete" => false,
          ]
        ],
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
