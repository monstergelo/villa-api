<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_floor_plan extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaFloorPlanModel');
    $this->load->model('VillaFloorPlanRoomModel');
    $this->load->model('VillaModel');
    $this->model = $this->VillaFloorPlanModel ;

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "villa_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_floor_plan_room",
        "model" => $this->VillaFloorPlanRoomModel,
        "type"  => "many",
        "from"  => "floor_plan_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [
      "dir_image" => null
    ];

    $this->params = [
      "detail" => [
        "villa_id" => null,
        "position" => null,
        "name" => null,
        "dir_image" => null,
        "status" => null,
        "villa" => null,
        "villa_floor_plan_room" => null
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
