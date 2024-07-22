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

    $this->load->model('GroupServiceModel');
    $this->load->model('GroupServiceDescriptionModel');
    $this->load->model('GroupServiceImageModel');
    $this->load->model('ServiceModel');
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
        "type"  => "many",
        "from"  => ["parent_id", "group_service_code"],
        "to"    => ["parent_id", "group_service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [

    ];
	}

  public function _create($postData) {
    $postData["content"] = "";

    $insert_id = parent::_create($postData);
    $insert_id = !empty($insert_id["data"]) ? $insert_id["data"] : $insert_id;
    $item = parent::_detail(["id" => $insert_id]);

    //insert content
    $template = $this->GroupServiceModel->getOne(["code" => $item["group_service_code"]]);
    $update = parent::_update(["id" => $insert_id, "content" => $template["content"]]);

    //insert description
    $child_template = $this->GroupServiceDescriptionModel->getAll(["group_service_id" => $template["id"]]);
    $update = parent::_update([
      "id" => $insert_id, 
      "villa_group_service_description" => array_map(function($child) use($item) {
        return [
          "villa_id" => $item["parent_id"],
          "group_service_code" => $item["group_service_code"],
          "position" => $child["position"],
          "title" => $child["title"],
          "description" => $child["position"],
        ];
    }, $child_template)]);

    //insert image
    $child_template = $this->GroupServiceImageModel->getAll(["group_service_id" => $template["id"]]);
    $update = parent::_update([
      "id" => $insert_id, 
      "villa_group_service_image" => array_map(function($child) use($item) {
        return [
          "villa_id" => $item["parent_id"],
          "group_service_code" => $item["group_service_code"],
          "position" => $child["position"],
          "title" => $child["title"],
          "dir_image" => $child["dir_image"],
        ];
    }, $child_template)]);

    //insert actual service 
    $child_template = $this->ServiceModel->getAll(["group_code" => $template["code"]]);
    $update = parent::_update([
      "id" => $insert_id, 
      "villa_service" => array_map(function($child_service) use($item) {
        return [
          "parent_id" => $item["parent_id"],
          "group_service_code" => $item["group_service_code"],
          "service_code" => $child_service["code"],
          "name" => $child_service["name"],
          "price" => 0,
          "unit" => "",
          "status" => '1'
        ];
    }, $child_template)]);

    return $insert_id;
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
