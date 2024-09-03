<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_info_villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('UserInfoVillaModel');
    $this->load->model('UserInfoModel');
    $this->load->model('VillaModel');
    $this->model = $this->UserInfoVillaModel;

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "villa_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "user_info",
        "model" => $this->UserInfoModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "parent_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "user_info" => null,
        "villa" => null
      ],
      "detail" => [
        "user_info" => null,
        "villa" => null
      ]
    ];
	}

	//===============================================================================================
	public function _submit($postData) {
		if (!empty($postData["parent_id"])) {
			$oldData = $this->model->getAll(["parent_id" => $postData["parent_id"]]);
		} else {
			$oldData = [];
		}
		
    $insert_data = array_filter($postData["data"], function($item) {
      return empty($item["id"]);
    });
    $update_data = array_filter($postData["data"], function($item) {
      return !empty($item["id"]);
    });
    $newIds = array_map(function($item) {
      return $item["id"];
    }, $update_data);
    $delete_data = array_filter($oldData, function($item) use($newIds) {
      return !in_array($item["id"], $newIds);
    });

    $result = [
      "insert_id" => [],
      "update_id" => [],
      "delete_id" => [],
    ];
    //insert
    foreach ($insert_data as $key => $value) {
      $value["parent_id"] = $postData["parent_id"];
      $result["insert_id"][] = $this->model->insert($value);
    }

    //update
    foreach ($update_data as $key => $value) {
      $value["parent_id"] = $postData["parent_id"];
      $data = filter_null($value);
      $update_id = $this->model->update($data, $data["id"]);
      $result["update_id"][] = $data["id"];
    }
    
    //delete
    foreach ($delete_data as $key => $value) {
      $delete_id = $this->model->delete(["id" => $value["id"]]);
      $result["delete_id"][] = $value["id"];
    }

    return $result; 
  }
  public function submit() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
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
