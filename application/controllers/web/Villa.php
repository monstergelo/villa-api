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
    $this->load->model('VillaGroupServiceModel');
    $this->load->model('VillaGroupServiceImageModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('VillaLocationModel');
    $this->load->model('VillaReviewModel');
    $this->load->model('VillaPolicyModel');
        
    $this->name = "villa";
    $this->model = $this->VillaModel;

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
      [
        "name"  => "villa_group_service",
        "model" => $this->VillaGroupServiceModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [
          [
            "name"  => "villa_service",
            "model" => $this->VillaServiceModel,
            "type"  => "one",
            "from"  => ["parent_id", "group_service_code"],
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
        ],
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
        "name"  => "villa_review",
        "model" => $this->VillaReviewModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa_policy",
        "model" => $this->VillaPolicyModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "id" => null,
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
        "num_bedrooms" => null,
        "num_bathrooms" => null,
        "status" => null,
        "ref_ota_id" => null,
        "is_featured" => null,
        "villa_policy" => null,
        "villa_amenities" => null,
        "villa_specification" => null,
        "villa_facility" => null,
        "villa_banner" => null,
        "villa_faq" => null,
      ],
      "detail" => [
        "id" => null,
        "code" => null,
        "name" => null,
        "title" => null,
        "short_description" => null,
        "description" => null,
        "province" => null,
        "district" => null,
        "geolocation_name" => null,
        "geolocation" => null,
				"num_bedrooms" => null,
        "num_bathrooms" => null,
        "price" => null,
        "status" => null,
        "ref_ota_id" => null,
        "is_featured" => null,
        "villa_policy" => null,
        "villa_amenities" => null,
        "villa_specification" => null,
        "villa_facility" => null,
        "villa_banner" => null,
        "villa_faq" => null,
        "villa_image" => null,
        "villa_floor_plan" => null,
        "villa_group_service" => null,
        "villa_location" => null,
        "villa_review" => null,
        "villa_policy" => null,
      ]
    ];
	}
//=========================================================================================================
  public function _list($postData = [], $option = []){
    $list = $this->model->getSearch(
      $postData[0],
      $postData[1],
      $option
    );
    $availability = $this->_checkAvailability();
    foreach ($list as $index => $value) {
      $banner = $this->VillaBannerModel->getAll(["parent_id" => $value["id"]]);
      $list[$index]["villa_banner"] = $banner;
    }

    $data = array_map(function($item) use($availability) {
      $available = array_filter($availability, function($row) use($item) { return $row["code"] == $item["code"];});
      $available = array_values($available);

      return [
        "id" => $item["id"],
        "code" => $item["code"],
        "first_image" => isset($item["villa_banner"][1]) ? $item["villa_banner"][1]["dir_file"] : null,
        "district" => $item["district"],
        "province" => $item["province"],
        "geolocation_name" => $item["geolocation_name"],
        "geolocation" => $item["geolocation"],
        "price" => $item["price"],
        "num_bedrooms" => $item["num_bedrooms"],
        "num_bathrooms" => $item["num_bathrooms"],
        "name" => $item["name"],
        "available" => $available[0]["available"]
      ];
    }, $list);;

    return $data;
  }
  public function list(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $filter = [
      "province"        => !empty($postData["province"]) ? $postData["province"] : null,
      "district"        => !empty($postData["city"]) ? $postData["city"] : null,
      "num_bedrooms >="  => !empty($postData["num_bedrooms"]) ? $postData["num_bedrooms"] : null,
      "num_bathrooms >=" => !empty($postData["num_bathrooms"]) ? $postData["num_bathrooms"] : null,
      "v.price >="       => !empty($postData["price_min"]) ? $postData["price_min"] : null,
      "v.price <="       => !empty($postData["price_max"]) ? $postData["price_max"] : null,
    ]; $filter = filter_null($filter);
    $filter_in = [
      "recommendation" => !empty($postData["recommendation"]) ? $postData["recommendation"] : null,
      "service_code" => !empty($postData["villa_service"]) ? $postData["villa_service"] : null,
    ]; $filter_in = filter_null($filter_in);
    $option = [
      "limit" => $postData["limit"] ?? null,
      "offset" => $postData["offset"] ?? null,
      "order_by" => $postData["order_by"] ?? null,
      "order" => $postData["order"] ?? null,
    ]; $option = filter_null($option);
    $custom = [
      "SortByName" => !empty($postData["SortByName"]) ? $postData["SortByName"] : null,
      "SortByPrice" => !empty($postData["SortByPrice"]) ? $postData["SortByPrice"] : null,
    ]; $custom = filter_null($custom);
    $result = $this->FunctionWrapper(array($this, "_list"), [
      "postData" => [$filter, $filter_in],
      "option" => $custom ?? []
    ]);
    return $result;
  }
//=========================================================================================================
  public function _detail($postData){
    $item = parent::_detail($postData);
    $recommended = parent::_list(["is_featured" => 1], []);
    $recommended = array_map(function($item) {return[
      "id" => $item["id"],
      "code" => $item["code"],
      "thumbnail" => isset($item["villa_banner"][0]) ? $item["villa_banner"][0]["dir_file"] : null,
      "district" => $item["district"],
      "province" => $item["province"],
      "geolocation_name" => $item["geolocation_name"],
      "geolocation" => $item["geolocation"],
      "price" => $item["price"],
      "num_bedrooms" => $item["num_bedrooms"],
      "num_bathrooms" => $item["num_bathrooms"],
      "name" => $item["name"],
    ];}, $recommended);

    $i = 0;
    // $roomPick = ["Living Room", "Dining Room"];
    $room = [];
    foreach ($item["villa_floor_plan"] as $key => $value) {
      foreach ($value["villa_floor_plan_room"] as $key2 => $current_room) {
        usort($current_room["villa_image"], function($a, $b){
          return $a["position"] > $b["position"];
        });

        $room[] = [
          "floor" => $value["name"],
          "room_name" => $current_room["room_name"],
          "image" => !empty($current_room["villa_image"]) ? $current_room["villa_image"][0]["dir_image"] : ""
        ];
      }
    }

    $facility = [];
    foreach ($item["villa_facility"] as $key => $value) {
      if(empty($facility[$value["category"]]["image"])) {
        $facility[$value["category"]] = [
          "type" => $value["category"],
          "image" => [$value["dir_image"]],
        ];
      } else {
        $facility[$value["category"]]["image"][] = $value["dir_image"];
      }
      
    }
    $facility = array_values($facility);

    $policy = [];
    foreach ($item["villa_policy"] as $key => $value) {
      if(empty($policy[$value["category"]]["description"])) {
        $policy[$value["category"]] = [
          "category" => $value["category"],
          "description" => [$value["description"]],
        ];
      } else {
        $policy[$value["category"]]["description"][] = $value["description"];
      }
    }
    $policy = array_values($policy);

    $experience = [];
    foreach ($item["villa_group_service"] as $key => $value) {
      $icon = array_search("icon", array_map(function($item) {
        return $item["title"];
      }, $value["villa_group_service_image"]));

      $pushData = [
        "content" => coalesce($value["content"]),
        "name" => coalesce($value["villa_service"]["name"]),
        "icon" => $icon === false ? '' : ($value["villa_group_service_image"][$icon]["dir_image"])
      ];

      $experience[] = $pushData;
    }
    $experience = array_values($experience);

    $data = [
      "id" => $item["id"],
      "code" => $item["code"],
      "geolocation_name" => $item["geolocation_name"],
      "name" => $item["name"],
      "price" => $item["price"],

      "specification" => array_map(function($spec) {return [
          "parameter" => $spec["parameter"],
          "value" => $spec["description"],
        ];}, $item["villa_specification"]),

      "amenities" => array_map(function($spec) {return [
          "category" => $spec["category"],
          "name" => $spec["name"],
          "dir_image" => $spec["dir_image"],
        ];}, $item["villa_amenities"]),

      "banner" => $item["villa_banner"],
      "title" => $item["title"],
      "short_description" => $item["short_description"],
      "description" => $item["description"],

      "room_tour" => array_map(function($spec) {return [
          "dir_image" => $spec["dir_image"],
          "name" => $spec["name"],
          "villa_floor_plan_room" => array_map(function($room) {return [
            "name" => $room["room_name"],
            "x" => $room["pos_x"],
            "y" => $room["pos_y"],
            "dir_image" => array_map(function ($item) {
              return $item["dir_image"];
            }, $room["villa_image"]),
          ];}, $spec["villa_floor_plan_room"]),
        ];}, $item["villa_floor_plan"]),

      "rooms" => $room,
      "facility" => $facility,

      "experience" => $experience,
      "location" => $item["villa_location"],
      "review" => $item["villa_review"],
      "policy" => $policy,
      "faq" => $item["villa_faq"],
      "recommended" => $recommended
    ];

		$data["specification"][] = [
			"parameter" => "bathroom",
			"description" => $item["num_bathrooms"],
		];
		$data["specification"][] = [
			"parameter" => "bedroom",
			"description" => $item["num_bedrooms"],
		];
    return $data;
  }
//=========================================================================================================
  public function _checkAvailability() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $check_in = $postData["check_in"] ?? null;
    $check_out = $postData["check_out"] ?? null;

    return $this->VillaModel->isAvailable($check_in, $check_out);
  }
  public function checkAvailability() {
    $result = $this->FunctionWrapper(array($this, "_checkAvailability"), []);
    return $result;
  }
//=========================================================================================================
  protected function authorize($apps_name = "") {
    return true;
  }
  public function create(){
    return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "USER NOT AUTHORIZED"
    )));
  }

  public function update(){
    return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "USER NOT AUTHORIZED"
    )));
  }

  public function delete(){
    return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "USER NOT AUTHORIZED"
    )));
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
