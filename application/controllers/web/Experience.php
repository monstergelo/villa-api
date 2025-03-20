<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Experience extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ApiToken');
    $this->load->model('TransactionVillaModel');
    $this->load->model('UserInfoModel');
    $this->load->model('GroupServiceModel');
    $this->load->model('GroupServiceDescriptionModel');
    $this->load->model('GroupServiceImageModel');
    $this->load->model('ServiceModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('VillaGroupServiceModel');
    $this->load->model('VillaGroupServiceDescriptionModel');
    $this->load->model('VillaGroupServiceFaqModel');
    $this->load->model('VillaGroupServiceImageModel');
    $this->load->model('VillaModel');
    $this->model = $this->VillaGroupServiceModel ;

    $this->relation = [
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "many",
        "from"  => "group_code",
        "to"    => "group_service_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
			[
        "name"  => "group_service",
        "model" => $this->GroupServiceModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "group_service_code",
        "relation" => [
					[
						"name"  => "group_service_description",
						"model" => $this->GroupServiceDescriptionModel,
						"type"  => "many",
						"from"  => "group_service_id",
						"to"    => "id",
						"relation" => [],
						"cascade_delete" => false,
					],
					[
						"name"  => "group_service_image",
						"model" => $this->GroupServiceImageModel,
						"type"  => "many",
						"from"  => "group_service_id",
						"to"    => "id",
						"relation" => [],
						"cascade_delete" => false,
					],
				],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "id" => null,
        "parent_id" => null,
        "group_service_code" => null,
        "service" => null,
        "content" => null,
        "group_service" => null,
      ],
      "detail" => [
        "group_service_code" => null,
        "content" => null,
        "status" => null,
        "service" => null,
        "group_service" => null,
      ]
    ];
	}

  protected function get_user() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'web'); 
      $user = '';
      if (!empty($resultAPIToken)) {
        $user = $this->TransactionVillaModel->getOne(["id" => $resultAPIToken->username]);
        $user = [
          "id" => $user["id"],
          "type" => 2,
          "pic" => $user["guest_name"].'/'.$user["room_no"],
        ];
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        if(empty($resultAPIToken)) {
          throw new Exception("token is invalid");
        }

        $user = $this->UserInfoModel->getOne(["username" => $resultAPIToken->username]);
        $user = [
          "id" => $user["id"],
          "type" => 1,
          "pic" => $user["username"],
        ];
      }

      return $user;
    } catch (Exception $e) {
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return;
    }
  }
//===================================================================================================
  public function _detail($postData) {
    $token = $this->get_user();

    if(!empty($token)) {
      $guest = $this->TransactionVillaModel->getOne(["id" => $token["id"]]);
      $villa = $this->VillaModel->getOne(["code" => $guest["villa_code"]]);

      $detail = $this->VillaGroupServiceModel->getOne($postData);
			if(empty($detail)) {
				throw new Exception("service not found");
			}

			// $villa_service = $this->VillaServiceModel->getAll($postData);
			// if(empty($villa_service)) {
			// 	throw new Exception("service not found");
			// }
			// $detail = $this->VillaGroupServiceModel->getOne([
			// 	"group_service_code" => $villa_service[0]["group_service_code"],
			// 	"parent_id" => $villa_service[0]["parent_id"],
			// ]);

      $villa_service = $this->VillaServiceModel->getAll([
        "parent_id" => $detail["parent_id"],
        "group_service_code" => $detail["group_service_code"],
        "status" => 1
      ]);
      $filter = [
        "villa_id" => $villa_service[0]["parent_id"],
        "group_service_code" => $villa_service[0]["group_service_code"],
      ];
      $group = $this->GroupServiceModel->getOne(["code" => $detail["group_service_code"]]);
      $villa_service_description = $this->VillaGroupServiceDescriptionModel->getAll($filter);
      $villa_service_faq = $this->VillaGroupServiceFaqModel->getAll($filter);
      $villa_service_image = $this->VillaGroupServiceImageModel->getAll($filter);
      $detail["group_service_description"] = $villa_service_description;
      $detail["service"] = $villa_service;
      $detail["code"] = $villa_service[0]["group_service_code"];

      $detail["icon"] = "";
			foreach ($villa_service_image as $key => $value) {
				if($value["position"] == '0' AND $value["title"] == 'icon') {
					$detail["icon"] = $value;
					unset($villa_service_image[$key]);
				}
			}
			$detail["group_service_image"] = array_values($villa_service_image);

      $service_price = !empty($villa_service) ? array_column($villa_service, "price") : [0];
      $price_min = min($service_price);
      $price_max = max($service_price);

      $has_description = !empty($detail["group_service_description"]);
      $has_image = !empty($detail["group_service_image"]);
      $data = [
        "id" => $detail["id"],
        "parent_id" => $detail["parent_id"],
        "name" => !empty($group) ? $group["name"] : "",
        "service_code" => $detail["service"][0]["service_code"],
        "title" => $has_description ? $detail["group_service_description"][0]["title"] : null,
        "description" => $detail["content"] ?? null,
        "price_min" => $price_min,
        "price_max" => $price_max,
        "unit" => $detail["service"][0]["unit"] ?? null,
        "images" => $has_image ? $detail["group_service_image"] : [],
        "icon" => $has_image ? $detail["icon"] : [],
        "villa_service_faq" => !empty($villa_service_faq) ? $villa_service_faq : [],
        "villa_service_description" => !empty($villa_service_description) ? $villa_service_description : [],
        "service" => $villa_service,
      ];

      return $data;
    } else { //----------------------------------------------------------------------------
      $detail = parent::_detail($postData);
      // $detail["service"][0]["service_description"] = $detail["group_service"]["group_service_description"];
      // $detail["service"][0]["service_image"] = $detail["group_service"]["group_service_image"];

      return [
        "parent_id" => 1,
        "service_code" => $detail["group_service_code"],
        "price" => 3500000,
        "unit" => "trip",
        "content" =>  $detail["content"],
        "status" =>  $detail["status"],
        "service" =>  $detail["service"],
        "villa_service_faq" => [],
        "villa_service_description" => $detail["group_service"]["group_service_description"],
        "images" => $detail["group_service"]["group_service_image"]
      ];
    }
  }

  public function _list($postData, $option = []){
    $token = $this->get_user();

    if(!empty($token)) {
      $guest = $this->TransactionVillaModel->getOne(["id" => $token["id"]]);
      $villa = $this->VillaModel->getOne(["code" => $guest["villa_code"]]);

      $list = $this->VillaGroupServiceModel->getAll(["parent_id" => $villa["id"]]);
      foreach ($list as $key => $value) {
        $filter = [
          "villa_id" => $value["parent_id"],
          "group_service_code" => $value["group_service_code"],
        ];
        $villa_service_description = $this->VillaGroupServiceDescriptionModel->getAll($filter);
        $villa_service_image = $this->VillaGroupServiceImageModel->getAll($filter + ["position >" => 0]);
        $villa_service = $this->VillaServiceModel->getAll([
          "parent_id" => $value["parent_id"],
          "group_service_code" => $value["group_service_code"],
        ]);
        $list[$key]["group_service_description"] = $villa_service_description;
        $list[$key]["group_service_image"] = $villa_service_image;
        $list[$key]["service"] = $villa_service;
        $list[$key]["code"] = $value["group_service_code"];
      }
      $data = array_map(function($item) {
        $has_description = !empty($item["group_service_description"]);
        $has_image = !empty($item["group_service_image"]);
        $villa = $this->GroupServiceModel->getVilla($item["group_service_code"]);
  
        return [
          "id" => $item["id"],
          "parent_id" => $item["parent_id"],
          "name" => $item["service"][0]["name"],
          "service_code" => $item["service"][0]["group_service_code"],
          "title" => $has_description ? $item["group_service_description"][0]["title"] : null,
          "description" => $item["content"] ?? null,
          "first_image" => $has_image ? $item["group_service_image"][0]["dir_image"] : '',
          "villa" => $villa,
        ];
      }, $list);
  
      return $data;
    } else { //------------------------------------------------------------------------------------------------------
      $list = $this->GroupServiceModel->getAll();

      $data = array_map(function($item) {
        $has_description = !empty($item["group_service"]["group_service_description"]);
        $has_image = !empty($item["group_service"]["group_service_image"]);
        $villa = $this->GroupServiceModel->getVilla($item["code"]);

				$images = !empty($item["group_service"]["group_service_image"]) ? $item["group_service"]["group_service_image"] : [];
				$first_image = '';
				foreach ($images as $key => $value) {
					if($value["position"] > 0) {
						$first_image = $value["dir_image"];
						break;
					}
				}
  
        return [
          "id" => $item["id"],
          "parent_id" => "",
          "name" => coalesce($item["service"][0]["name"]),
          "title" => $has_description ? $item["group_service"]["group_service_description"][0]["title"] : null,
          "description" => $item["content"] ?? null,
          "first_image" => $first_image,
          "villa" => $villa,
        ];
      }, $list);
  
      return $data;
    }
  }

  public function list_code() {
    $list = $this->ServiceModel->getAll();
    $list = array_map(function($item){
      return [
        "id" => $item["id"],
        "code" => $item["code"],
        "name" => $item["name"],
      ];
    }, $list);

    $res = [
      'status' => 1,
      'data' => $list
    ];

    return $this->output
      ->set_status_header(202)
      ->set_content_type('application/json')
      ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
  }
//=========================================================================================================
  // public function villa_list(){
  //   $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
  //   $limit = $postData["limit"] ?? 0; unset($postData["limit"] );
  //   $offset = $postData["offset"] ?? 0; unset($postData["offset"] );
  //   $order = $postData["order"] ?? null; unset($postData["order"] );
  //   $order_by = $postData["order_by"] ?? null; unset($postData["order_by"] );

  //   $option =  [
  //     "limit" => $limit,
  //     "offset" => $offset,
  //     "order" => $order,
  //     "order_by" => $order_by,
  //   ];

	// 	$token = $this->get_user();

  //   if(!empty($token)) {
  //     $guest = $this->TransactionVillaModel->getOne(["id" => $token["id"]]);
	// 		$villa = $this->VillaModel->getOne(["code" => $guest["villa_code"]]);
	// 		$postData["parent_id"] = $villa["id"];

	// 		$list = $this->VillaServiceModel->getAll($postData, $option);
	// 	} else {
	// 		$list = $this->VillaGroupServiceModel->getAll($postData, $option);
	// 		foreach ($list as $key => &$value) {
	// 			$value["name"] = $value["content"];
	// 		}
	// 	}

	// 	$parent_id = !empty($postData["parent_id"]) ? $postData["parent_id"] : null;
  //   $list_reference = $this->GroupServiceModel->getAll([], $option); 
	// 	$list_reference = array_column($list_reference, null, "code");
  //   $variant = $this->VillaServiceModel->getAll($postData, $option);
	// 	$variant = array_column($variant, null, "group_service_code");
	// 	$images = $this->VillaGroupServiceImageModel->getAll(["villa_id" => $parent_id, "position >" => 0], $option);
	// 	$images = array_column($images, null, "group_service_code");
	// 	$description = $this->VillaGroupServiceDescriptionModel->getAll(["villa_id" => $parent_id], $option);
	// 	$description = array_column($description, null, "group_service_code");

  //   $data = array_map(function($item) use($list_reference, $variant, $images, $description) {
	// 		$curr_reference 	= coalesce($list_reference[$item["group_service_code"]], []);
	// 		$curr_reference_name = !empty($curr_reference["name"]) ? $curr_reference["name"] : "";
	// 		$curr_reference_content = !empty($curr_reference["content"]) ? $curr_reference["content"] : "";
	// 		$curr_image 			= coalesce($images[$item["group_service_code"]], []);
	// 		$curr_description = coalesce($description[$item["group_service_code"]], []);
	// 		$curr_variant 		= coalesce($variant[$item["group_service_code"]], []);
	// 		$curr_variant_price 		= !empty($curr_reference["price"]) ? $curr_reference["price"] : "";
	// 		$curr_variant_unit 			= !empty($curr_reference["unit"]) ? $curr_reference["unit"] : "";
	// 		$curr_variant_code 			= !empty($curr_reference["service_code"]) ? $curr_reference["service_code"] : "";
			
	// 		$name 				= coalesce($item["name"], $curr_reference_name);
	// 		$dir_image 		= coalesce($curr_image["dir_image"], "");
	// 		$title 				= coalesce($curr_description["title"], "");
	// 		$price 				= coalesce($item["price"], $curr_variant_price);
	// 		$unit 				= coalesce($item["unit"], $curr_variant_unit);
	// 		$service_code = coalesce($item["service_code"], $curr_variant_code);

  //     return [
	// 			"id" => $item["id"],
	// 			"parent_id" => $item["parent_id"],
	// 			"name" => $name,
	// 			"group_service_code" => $item["group_service_code"],
	// 			"service_code" => $service_code,
	// 			"title" => $title,
	// 			"description" => $curr_reference_content,
	// 			"first_image" => $dir_image,
	// 			"unit" => $unit,
	// 			"price" => $price,
	// 		];
  //   }, $list);

	// 	$res = [
  //     'status' => 1,
  //     'data' => $data
  //   ];

  //   return $this->output
  //     ->set_status_header(200)
  //     ->set_content_type('application/json')
  //     ->set_output(json_encode($res));
  // }
  public function villa_list(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $limit = $postData["limit"] ?? 0; unset($postData["limit"] );
    $offset = $postData["offset"] ?? 0; unset($postData["offset"] );
    $order = $postData["order"] ?? null; unset($postData["order"] );
    $order_by = $postData["order_by"] ?? null; unset($postData["order_by"] );

    $option =  [
      "limit" => $limit,
      "offset" => $offset,
      "order" => $order,
      "order_by" => $order_by,
    ];

		$token = $this->get_user();

    $list = [];
    if(!empty($token)) {
      $guest = $this->TransactionVillaModel->getOne(["id" => $token["id"]]);
			$villa = $this->VillaModel->getOne(["code" => $guest["villa_code"]]);
			$postData["parent_id"] = $villa["id"];

      //group-service
			$list = $this->VillaGroupServiceModel->getAll($postData, $option);
      $group_service_codes = array_column($list, "group_service_code");

      //subservice
			$service = $this->VillaServiceModel->getAll(["group_service_code" => $group_service_codes, "parent_id" => $postData["parent_id"], "status" => 1]);
      $service = array_compact($service, "group_service_code");
      
      //template service getName
      $master_group = $this->GroupServiceModel->getAll(["code" => $group_service_codes]);
      $master_group = array_column($master_group, null, "code");

      //description
      $description = $this->VillaGroupServiceDescriptionModel->getAll(["villa_id" => $postData["parent_id"]], $option);
		  $description = array_column($description, null, "group_service_code");

      //image
      $images = $this->VillaGroupServiceImageModel->getAll(["villa_id" => $postData["parent_id"], "position >" => 0], $option);
		  $images = array_column($images, null, "group_service_code");
      
      //modify final result
      foreach ($list as $key => &$value) {
        $value["villa_service"] = !empty($service[$value["group_service_code"]]) ? $service[$value["group_service_code"]] : [];
        $value["name"] = !empty($master_group[$value["group_service_code"]]) ? $master_group[$value["group_service_code"]]["name"] : "";
        $value["description"] = !empty($master_group[$value["group_service_code"]]) ? $master_group[$value["group_service_code"]]["content"] : "";
        $value["title"] = !empty($description[$value["group_service_code"]]) ? $description[$value["group_service_code"]]["title"] : "";
        $value["first_image"] = !empty($images[$value["group_service_code"]]) ? $images[$value["group_service_code"]]["dir_image"] : "";

        $prices = !empty($value["villa_service"]) ? array_column($value["villa_service"], "price") : [0];
        $price_min = min($prices);
        $price_max = max($prices);

        $value["price_min"] = $price_min;
        $value["price_max"] = $price_max;
      }
		}

		$res = [
      'status' => 1,
      'data' => $list
    ];

    return $this->output
      ->set_status_header(200)
      ->set_content_type('application/json')
      ->set_output(json_encode($res));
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
