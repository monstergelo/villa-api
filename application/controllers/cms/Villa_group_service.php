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
        "name"  => "group_service",
        "model" => $this->GroupServiceModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "group_service_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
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
      "icon" => null
    ];

    $this->params = [
      "list" => [
        "parent_id" => null,
        "group_service_code" => null,
        "content" => null,
        "status" => null,
        "group_service" => null,
        "villa_service" => null,
      ],
			"detail" => [
				"group_service_code" => null,
				"content" => null,
				"status" => null,
				"group_service" => null,
				"villa" => null,
				"villa_group_service_faq" => null,
				"villa_group_service_description" => null,
				"villa_group_service_image" => null,
				"villa_service" => null,
			]
    ];
	}
//================================================================================================
  public function _list($postData, $option) {
    $list = parent::_list($postData, $option);
    foreach ($list as $key => &$value) {
      $value["name"] = !empty($value["group_service"]["name"]) ? $value["group_service"]["name"] : "";
      $value["min_price"] = !empty($value["villa_service"]) ? min(array_column($value["villa_service"], "price")) : 0;
      $value["max_price"] = !empty($value["villa_service"]) ? max(array_column($value["villa_service"], "price")) : 0;   

      unset($value["group_service"]);
      unset($value["villa_service"]);
    }

    return $list;
  }
//================================================================================================
  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $icon = array_filter($detail["villa_group_service_image"], function($item) {
      return $item["position"] == 0;
    });

    foreach ($icon as $key => &$value) {
      unset($detail["villa_group_service_image"][$key]);
    }
    
    $detail["villa_group_service_image"] = array_values($detail["villa_group_service_image"]);
    $detail["icon"] = !empty($icon) ? $icon[0]["dir_image"] : "";

    return $detail;
  }
//================================================================================================
  public function _update($postData) {
    $old_data = $this->VillaGroupServiceModel->getOne(["id" => $postData["id"]]);

    if(empty($old_data)) {
      throw new Exception("group service not found");
    }

    if(!empty($postData["icon"])) {
      $icon_data = [
        "villa_id" => $old_data["parent_id"],
        "group_service_code" => $old_data["group_service_code"],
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
//================================================================================================
  public function _create($postData) {
    $postData["content"] = "";

		//check if already exist
		$old = $this->VillaServiceModel->getOne([
			"parent_id" => $postData["parent_id"], 
			"group_service_code" => $postData["group_service_code"]
		]);
		if(!empty($old)) {
			throw new Exception("service already added");
		} else {
			$insert_id = parent::_create($postData);
			$insert_id = !empty($insert_id["data"]) ? $insert_id["data"] : $insert_id;
			$item = $this->VillaGroupServiceModel->getOne(["id" => $insert_id]);
		}
		

    //insert content
    $template = $this->GroupServiceModel->getOne(["code" => $item["group_service_code"]]);
    $update = parent::_update(["id" => $item["id"], "content" => $template["content"]]);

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
          "description" => $child["description"],
        ];
    }, $child_template)]);

    //insert image
    $child_template = $this->GroupServiceImageModel->getAll(["group_service_id" => $template["id"]]);
		$child_template[] = [
			"position" => "0",
			"title" => "icon",
			"dir_image" => $template["dir_thumbnail"],
		];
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
		$pushData = array_map(function($child_service) use($item, $postData) {
			return [
				"parent_id" => $item["parent_id"],
				"group_service_code" => $item["group_service_code"],
				"service_code" => $child_service["code"],
				"name" => $child_service["name"],
				"price" => 0,
				"unit" => "",
				// "status" => isset($postData["status"]) ? $postData["status"] : "1",
				"status" => "0",
			];
		}, $child_template);
    $update = $this->VillaServiceModel->insert_batch($pushData);

    return $insert_id;
  }
//================================================================================================
	public function _submit_submodule($new_data, $old_data, $model, $append_data) {
		$insert_data = array_filter($new_data, function($item) {
			return empty($item["id"]);
		});
		$update_data = array_filter($new_data, function($item) {
			return !empty($item["id"]);
		});
		$newIds = array_map(function($item) {
			return $item["id"];
		}, $update_data);
		$delete_data = array_filter($old_data, function($item) use($newIds) {
			return !in_array($item["id"], $newIds);
		});

		$result = [
			"insert_id" => [],
			"update_id" => [],
			"delete_id" => [],
		];
		//insert
		foreach ($insert_data as $key => $value) {
			$value = $value + $append_data;
			$result["insert_id"][] = $model->insert($value);
		}

		//update
		foreach ($update_data as $key => $value) {
			unset($append_data["code"]);
			$value = $value + $append_data;
			$data = filter_null($value);
			$update_id = $model->update($data, $data["id"]);
			$result["update_id"][] = $data["id"];
		}
		
		//delete
		foreach ($delete_data as $key => $value) {
			$delete_id = $model->delete(["id" => $value["id"]]);
			$result["delete_id"][] = $value["id"];
		}

		return $result; 
	}
	public function _submit($postData) {
		//-insert/update group_service-----------------
		if(empty($postData["id"])) {
			throw new Exception("missing id");
		} else {
			$group_service_data = [
				"content" => coalesce($postData["content"]),
				"status" => coalesce($postData["status"])
			];
			$group_service_data = filter_null($group_service_data);
			$this->VillaGroupServiceModel->update($group_service_data, $postData["id"]);
			$group_service_id = $postData["id"];
		}
		$group_service = $this->VillaGroupServiceModel->getOne(["id" => $group_service_id]);
		$result = ["id" => $group_service_id];

		//-insert/update service----------------------
		if(!empty($postData["villa_service"])) {
			$oldData = $this->VillaServiceModel->getAll([
				"parent_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"]
			]);
			$appendData = [
				"parent_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			];
			$result["villa_service"] = $this->_submit_submodule($postData["villa_service"], $oldData, $this->VillaServiceModel, $appendData);
		}

		//-insert/update group_service_description----
		if(!empty($postData["villa_group_service_description"])) {
			$oldData = $this->VillaGroupServiceDescriptionModel->getAll([
				"villa_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			]);
			$appendData = [
				"villa_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			];
			$result["villa_group_service_description"] = $this->_submit_submodule(
				$postData["villa_group_service_description"], 
				$oldData, 
				$this->VillaGroupServiceDescriptionModel, 
				$appendData
			);
		}

		//-insert/update group_service_image-----------
		if(!empty($postData["villa_group_service_image"])) {
			$oldData = $this->VillaGroupServiceImageModel->getAll([
				"villa_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			]);
			$appendData = [
				"villa_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			];
			$result["villa_group_service_image"] = $this->_submit_submodule(
				$postData["villa_group_service_image"], 
				$oldData, 
				$this->VillaGroupServiceImageModel, 
				$appendData
			);
		}

		//-insert/update group_service_faq-----------
		if(!empty($postData["villa_group_service_faq"])) {
			$oldData = $this->VillaGroupServiceFaqModel->getAll([
				"villa_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			]);
			$appendData = [
				"villa_id" => $group_service["parent_id"],
				"group_service_code" => $group_service["group_service_code"],
			];
			$result["villa_group_service_faq"] = $this->_submit_submodule(
				$postData["villa_group_service_faq"], 
				$oldData, 
				$this->VillaGroupServiceFaqModel, 
				$appendData
			);
		}

		return [
			"data" => $result,
			"additional" => [
				"message" => "success"
			]
		];
	}
	public function submit() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

		$system_files = $_FILES;
		$folder_name = "group_service";
		$upload = [];
		foreach ($system_files as $filename => $value) {
			if(is_array($value["name"])) {
				$arr_files = reArrayFiles($value, "dir_image");

				foreach ($arr_files as $i => $image_file) {
					$_FILES[$filename] = $image_file;
					$uploaded = $this->uploadimage($folder_name , $filename);
					if(!isset($uploaded["err"]) OR $uploaded["status"] == 0) {
						throw new Exception("upload failed");
					}

					$postData[$filename][$i]["dir_image"] = "upload/".$folder_name."/".$uploaded["err"]["file_name"];
				}
			} else {
				$_FILES[$filename] = $value;
				$uploaded = $this->uploadimage($folder_name, $filename);
				if(!isset($uploaded["err"]) OR $uploaded["status"] == 0) {
					throw new Exception("upload failed");
				}

				$postData[$filename] = "upload/".$folder_name."/".$uploaded["err"]["file_name"];
			}
		}
		
		$result = $this->FunctionWrapper(array($this, "_submit"), [
			"postData" => $postData
		]);

		return $result;
	}
//================================================================================================
  public function _delete($postData)
  {
    $old_data = $this->VillaGroupServiceModel->getOne($postData);
    if(empty($old_data)) {
      throw new Exception("data not found");
    }

    $villa_id = $old_data["parent_id"];
    $code = $old_data["group_service_code"];

    parent::_delete($postData);

    $this->VillaGroupServiceFaqModel->delete(["villa_id" => $villa_id, "group_service_code" => $code]);
    $this->VillaGroupServiceDescriptionModel->delete(["villa_id" => $villa_id, "group_service_code" => $code]);
    $this->VillaGroupServiceImageModel->delete(["villa_id" => $villa_id, "group_service_code" => $code]);
    $this->VillaServiceModel->delete(["parent_id" => $villa_id, "group_service_code" => $code]);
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
