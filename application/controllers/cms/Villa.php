<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->load->model('VillaPolicyModel');
    $this->load->model('VillaAmenitiesModel');
    $this->load->model('VillaSpecificationModel');
    $this->load->model('VillaFacilityModel');
    $this->load->model('VillaBannerModel');
    $this->load->model('VillaFaqModel');
    $this->load->model('VillaImageModel');
    $this->load->model('VillaFloorPlanModel');
    $this->load->model('VillaFloorPlanRoomModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('VillaLocationModel');
    $this->load->model('GroupServiceModel');
    $this->name = "villa";
    $this->model = $this->VillaModel;

    $this->mapping = [
      "status" => [
        "1" => "available",
        "2" => "occupied",
        "0" => "occupied",
        "3" => "maintenance",
        "9" => "inactive",
      ]
    ];

    $this->relation = [
      [
        "name"  => "villa_policy",
        "model" => $this->VillaPolicyModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_amenities",
        "model" => $this->VillaAmenitiesModel,
        "type"  => "many",
        "from"  => "villa_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_specification",
        "model" => $this->VillaSpecificationModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_facility",
        "model" => $this->VillaFacilityModel,
        "type"  => "many",
        "from"  => "villa_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_banner",
        "model" => $this->VillaBannerModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_faq",
        "model" => $this->VillaFaqModel,
        "type"  => "many",
        "from"  => "villa_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_location",
        "model" => $this->VillaLocationModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_service",
        "model" => $this->VillaServiceModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [
          [
            "name"  => "group_service",
            "model" => $this->GroupServiceModel,
            "type"  => "single",
            "from"  => "code",
            "to"    => "group_service_code",
            "relation" => [],
            "cascade_delete" => false,
          ],
        ],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_floor_plan",
        "model" => $this->VillaFloorPlanModel,
        "type"  => "many",
        "from"  => "villa_id",
        "to"    => "id",
        "relation" => [
          [
            "name"  => "villa_floor_plan_room",
            "model" => $this->VillaFloorPlanRoomModel,
            "type"  => "many",
            "from"  => "floor_plan_id",
            "to"    => "id",
            "relation" => [
              [
                "name"  => "villa_image",
                "model" => $this->VillaImageModel,
                "type"  => "many",
                "from"  => ["parent_id", "floor_plan_room"],
                "to"    => ["villa_id", "room_name"],
                "relation" => [],
                "cascade_delete" => false,
              ]
            ],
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
        "code" => null,
        "name" => null, 
        "geolocation_name" => null,
        "status" => null,
      ],
      "detail" => [
        "code" => null,
        "name" => null,
        "title" => null,
        "short_description" => null,
        "description" => null,
        "province" => null,
        "district" => null,
        "geolocation_name" => null,
        "geolocation" => null,
        "price" => null,
        "status" => null,
        "availability" => null,
        "num_bedrooms" => null,
        "num_bathrooms" => null,
        "ref_ota_id" => null,
        "is_featured" => null,
        "recommendation" => null,
        "villa_policy" => null,
        "villa_amenities" => null,
        "villa_specification" => null,
        "villa_facility" => null,
        "villa_banner" => null,
        "villa_faq" => null,
        "villa_floor_plan" => null,
        "villa_service" => null,
        "villa_location" => null,
      ]
    ];
	}

  public function _create($postData) {
    $code = $this->_generate_code("v", "code");
    $postData["code"] = $code;

    return parent::_create($postData);
  }

  public function _list($postData, $option) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    if(strtolower($employee["department"]) == 'customer_service'){
      $postData["code"] = $employee["villa_code"];
    }

    $today = date('Y-m-d H:i:s');
    $list = parent::_list($postData, $option);
    $availability = $this->VillaModel->isAvailable($today, $today);

    foreach ($list as $index => $value) {
      $available = array_filter($availability, function($row) use($value) { return $row["code"] == $value["code"];});
      $available = array_values($available);

      if(!empty($value["status"])) {
        $list[$index]["status"] = $value["status"] != 1 
          ? $this->mapping["status"][$value["status"]]
          : $this->mapping["status"][$available[0]["available"]];
      }
      // $list[$index]["status"] = $available;
    }

    return $list;
  }

  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $today = date('Y-m-d H:i:s');
    $availability = $this->VillaModel->isAvailable($today, $today);
    $available = array_filter($availability, function($row) use($detail) { return $row["code"] == $detail["code"];});
    $available = array_values($available);

    $detail["status"] = $detail["status"] != 1
      ? $this->mapping["status"][$detail["status"]]
      : $this->mapping["status"][$available[0]["available"]];
    

    return $detail;
  }

  public function _update($postData){
    
    if(!empty($postData["recommendation"]) AND $postData["recommendation"] == '') {
      $postData["recommendation"] = ' ';
    }
    return parent::_update($postData);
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