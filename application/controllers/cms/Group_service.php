<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Group_service extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('GroupServiceModel');
    $this->load->model('GroupServiceDescriptionModel');
    $this->load->model('GroupServiceImageModel');
    $this->load->model('ServiceModel');
    $this->load->model('VillaGroupServiceModel');
    $this->load->model('VillaModel');
    
    $this->model = $this->GroupServiceModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [
      "dir_thumbnail" => null
    ];

    $this->relation = [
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
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "many",
        "from"  => "group_code",
        "to"    => "code",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "detail" => [
        "code" => null,
        "name" => null,
        "content" => null,
        "dir_thumbnail" => null,
        "status" => null,
        "group_service_description" => null,
        "group_service_image" => null,
        "service" => null,
      ]
    ];
	}
//================================================================================================
  public function _list($postData, $option) {
    $villa_code = !empty($postData["villa_code"]) ? $postData["villa_code"] : null;
    unset($postData["villa_code"]);

    $list = parent::_list($postData, $option);

    if(!empty($villa_code)) {
      $villa = $this->VillaModel->getOne(["code" => $villa_code]);
      $already = $this->VillaGroupServiceModel->getAll(["parent_id" => $villa["id"]]);
      $already = array_column($already, "group_service_code");

      $list = array_filter($list, function($item) use($already) {
        return !in_array($item["code"], $already); 
      });
    }
   
    return array_values($list);
  }
//================================================================================================
  public function _create($postData) {
    $code = $this->_generate_code("s", "code");
    $postData["code"] = $code;

    return parent::_create($postData);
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
		if(!empty($append_data["code"])) {
			$code_head = $append_data["code"][0];
			$code_column = $append_data["code"][1];
			unset($append_data["code"]);
		}
    foreach ($insert_data as $key => $value) {
			if(isset($code_head)) {
				$append_data[$code_column] = $this->_generate_code($code_head, $code_column);
			}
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
			$group_service_data = [
				"code" => $this->_generate_code("s", "code"),
				"name" => $postData["name"],
				"content" => $postData["content"],
				"dir_thumbnail" => $postData["dir_thumbnail"],
				"status" => $postData["status"]
			];
			$group_service_id = $this->GroupServiceModel->insert($group_service_data);
		} else {
			$group_service_data = [
				"name" => coalesce($postData["name"]),
				"content" => coalesce($postData["content"]),
				"dir_thumbnail" => coalesce($postData["dir_thumbnail"]),
				"status" => $postData["status"]
			];
			$group_service_data = filter_null($group_service_data);
			$this->GroupServiceModel->update($group_service_data, $postData["id"]);
			$group_service_id = $postData["id"];
		}
		$group_service = $this->GroupServiceModel->getOne(["id" => $group_service_id]);
		$result = ["id" => $group_service_id];

		//-insert/update service----------------------
		if(!empty($postData["service"])) {
			$oldData = $this->ServiceModel->getAll(["group_code" => $group_service["code"]]);
			$appendData = [
				"group_code" => $group_service["code"],
				"code" => ["ss", "code"]
			];
			$this->model = $this->ServiceModel;
			$result["service"] = $this->_submit_submodule($postData["service"], $oldData, $this->ServiceModel, $appendData);
			$this->model = $this->GroupServiceModel;
		}

		//-insert/update group_service_description----
		if(!empty($postData["group_service_description"])) {
			$oldData = $this->GroupServiceDescriptionModel->getAll(["group_service_id" => $group_service["id"]]);
			$appendData = [
				"group_service_id" => $group_service["id"]
			];
			$result["group_service_description"] = $this->_submit_submodule(
				$postData["group_service_description"], 
				$oldData, 
				$this->GroupServiceDescriptionModel, 
				$appendData
			);
		}

		//-insert/update group_service_image-----------
		if(!empty($postData["group_service_image"])) {
			$oldData = $this->GroupServiceImageModel->getAll(["group_service_id" => $group_service["id"]]);
			$appendData = [
				"group_service_id" => $group_service["id"]
			];
			$result["group_service_image"] = $this->_submit_submodule(
				$postData["group_service_image"], 
				$oldData, 
				$this->GroupServiceImageModel, 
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
			} else if(!empty($value["name"])){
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
