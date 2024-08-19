<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->load->model('VillaGroupServiceModel');
    $this->load->model('VillaGroupServiceDescriptionModel');
    $this->load->model('VillaGroupServiceFaqModel');
    $this->load->model('VillaGroupServiceImageModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('ServiceModel');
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
        "name"  => "villa_group_service",
        "model" => $this->VillaGroupServiceModel,
        "type"  => "single",
        "from"  => ["parent_id", "group_service_code"],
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
        "name"  => "villa_group_service_faq",
        "model" => $this->VillaGroupServiceFaqModel,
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
    ];

    $this->file = [
      "icon" => null
    ];

    $this->params = [
      "list" => [
        "parent_id" => null,
        "group_service_code" => null,
        "service_code" => null,
        "name" => null,
        "price" => null,
        "unit" => null,
        "status" => null,
        "villa_group_service" => null,
        "villa_group_service_image" => null,
      ],
      "detail" => [
        "parent_id" => null,
        "group_service_code" => null,
        "service_code" => null,
        "name" => null,
        "price" => null,
        "unit" => null,
        "status" => null,
        "villa_group_service" => null,
        "villa_group_service_description" => null,
        "villa_group_service_faq" => null,
        "villa_group_service_image" => null,
      ]
    ];
	}

  public function _create($postData) {
    if(!empty($postData["service_code"])) {
      $service = $this->ServiceModel->getOne(["code" => $postData["service_code"]]);
      $postData["group_service_code"] = $service["group_code"];
      $postData["name"] = $service["name"];
    }
    if(!empty($postData["status"])) {
      $postData["status"] = '1';
    }
    if(!empty($postData["icon"])) {
      $icon_data = [
        "villa_id" => $postData["parent_id"],
        "group_service_code" => $postData["group_service_code"],
        "position" => "0",
        "title" => "icon",
        "dir_image" => $postData["icon"],
      ];
      unset($postData["icon"]);
      $this->VillaGroupServiceImageModel->insert($icon_data);
    }
    $transaction = parent::_create($postData);

    return $transaction;
  }

  public function _update($postData) {
    $old_service = $this->model->getOne(["id" => $postData["id"]]);
    $postData["parent_id"] = $old_service["parent_id"];
    if(!empty($postData["service_code"])) {
      $service = $this->ServiceModel->getOne(["code" => $postData["service_code"]]);
      $postData["group_service_code"] = $service["group_code"];
      $postData["name"] = $service["name"];
    }
    
    if(!empty($postData["content"])) {
      $group_service = $this->VillaGroupServiceModel->getOne([
        "parent_id" => $old_service["parent_id"], 
        "group_service_code" => $old_service["group_service_code"], 
      ]);
      $this->VillaGroupServiceModel->update(["content" => $postData["content"]], $group_service["id"]);
      unset($postData["content"]);
    }
    if(!empty($postData["status"])) {
      $postData["status"] = '1';
    }
    if(!empty($postData["icon"])) {
      $icon_data = [
        "villa_id" => $postData["parent_id"],
        "group_service_code" => $old_service["group_service_code"],
        "position" => "0",
        "title" => "icon",
      ];
      $old_icon = $this->VillaGroupServiceImageModel->getOne($icon_data);
      $icon_data["dir_image"] = $postData["icon"];
      unset($postData["icon"]);
			if(empty($old_icon["id"])) {
				$this->VillaGroupServiceImageModel->insert($icon_data);
			} else {
				$this->VillaGroupServiceImageModel->update($icon_data, $old_icon["id"]);
			}
    }
    $transaction = parent::_update($postData);

    return $transaction;
  }

  public function _list($postData, $option) {
    if(!empty($postData["villa_code"])) {
      $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
      if(!empty($villa)) {
        $postData["parent_id"] = $villa["id"];
        unset($postData["villa_code"]);
      }
    }

    $list = parent::_list($postData, $option);
    foreach ($list as $key => $value) {
      $list[$key]["content"] = coalesce($list[$key]["villa_group_service"]["content"]);
      unset($list[$key]["villa_group_service"]);

      $icon = array_search("icon", array_map(function($item) {
        return $item["title"];
      }, $value["villa_group_service_image"]));
      $list[$key]["icon"] = $icon === false ? '' : ($list[$key]["villa_group_service_image"][$icon]["dir_image"]);
      unset($list[$key]["villa_group_service_image"]);
    }
    
    return $list;
  }

  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $detail["content"] = coalesce($detail["villa_group_service"]["content"]);

    $icon = array_search("icon", array_map(function($item) {
      return $item["title"];
    }, $detail["villa_group_service_image"]));

		if($icon !== 'false') {
			$detail["icon"] = ($detail["villa_group_service_image"][$icon]["dir_image"]);
			unset($detail["villa_group_service_image"][$icon]);
			$detail["villa_group_service_image"] = array_values($detail["villa_group_service_image"]);
		} else {
			$detail["icon"] = '';
		}
    
    return $detail;
  }

	public function _delete($postData) {
		$old = $this->VillaServiceModel->getOne($postData);
		if(empty($old)) {
			throw new Exception("service not found");
		}
    $detail = parent::_delete($postData);

		$isAllDeleted = empty($this->VillaServiceModel->getAll([
			"parent_id" => $old["parent_id"], 
			"group_service_code" => $old["group_service_code"], 
		]));

		if($isAllDeleted) {
			$filter = [
				"villa_id" => $old["parent_id"], 
				"group_service_code" => $old["group_service_code"], 
			];
			$this->VillaGroupServiceDescriptionModel->delete($filter);
			$this->VillaGroupServiceFaqModel->delete($filter);
			$this->VillaGroupServiceImageModel->delete($filter);

			$this->VillaGroupServiceModel->delete([
				"parent_id" => $old["parent_id"], 
				"group_service_code" => $old["group_service_code"], 
			]);
		}
    
    return $detail;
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
