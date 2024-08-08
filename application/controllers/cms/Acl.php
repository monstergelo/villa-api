<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Acl extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('AclModel');
    $this->load->model('AclDetailModel');
    $this->model = $this->AclModel;

    $this->relation = [
      [
        "name"  => "acl_detail",
        "model" => $this->AclDetailModel,
        "type"  => "many",
        "from"  => "acl_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "create" => [
        "name" => null,
      ],
      "list" => [
        "name" => null,
        "acl_detail" => null,
        "approval_term" => null,
      ],
      "detail" => [
        "name" => null,
        "acl_detail" => null,
        "approval_term" => null,
      ],
    ];
	}
//=================================================================
  public function _create($postData) {
    $arr = [];
    $index = 1;
    if(!empty($postData["acl_detail"])) {
      foreach ($postData["acl_detail"] as $key => $value) {
        $arr[] = [
          "mod_pos" => $index,
          "mod_category_name" => $key,
          "mod_name" => strtolower(trim($key)),
          "status" => $value
        ];
      }
    }

    if(!empty($postData["status"])) {
      $postData["approval_term"] = $postData["status"];
      unset($postData["status"]);
    }

    $postData["acl_detail"] = $arr;
    return parent::_create($postData);
  }
//=================================================================
  public function _update($postData) {
    $arr = [];
    $index = 1;
    if(!empty($postData["acl_detail"])) {
      foreach ($postData["acl_detail"] as $key => $value) {
        $arr[] = [
          "acl_id" => $postData["id"],
          "mod_pos" => $index,
          "mod_category_name" => $key,
          "mod_name" => strtolower(trim($key)),
          "status" => $value
        ];
      }
    }

    if(!empty($postData["status"])) {
      $postData["approval_term"] = $postData["status"];
      unset($postData["status"]);
    }

    $postData["acl_detail"] = $arr;
    return parent::_update($postData);
  }
  public function _relation_create($relation, $postData, $entityData) 
  {
    $model_field = array_to_associative($relation["model"]->field);

    $insert_data = [];
    foreach ($postData as $key => $value) {
      $pushData = $value; //fill_array_keys($value, $this->params["create"][$relation["name"]] ?? $model_field);
      $pushData['pic'] = $this->get_username();
      $pushData['acl_id'] = $entityData["id"];
      $insert_data[] = $pushData;
    }
    $relation["model"]->update_alternate($insert_data);

    return true;
  }
//=================================================================
  public function _list($filter, $option = []) {
    $list = parent::_list($filter, $option);

    foreach ($list as $key => $value) {
      $customProp = [];
      if(!empty($value["acl_detail"])){
        foreach ($value["acl_detail"] as $detail) {
          $customProp = $customProp + [$detail["mod_category_name"] => $detail["status"]];
        }
        $list[$key]["acl_detail"] = $customProp;
      }

      $list[$key]["status"] = $list[$key]["approval_term"];
      unset($list[$key]["approval_term"]);
    }
    return $list;
  }
//=================================================================
  public function _detail($filter) {
    $detail = parent::_detail($filter);

    $customProp = [];
    if(!empty($detail["acl_detail"])){
      foreach ($detail["acl_detail"] as $value) {
        $customProp = $customProp + [$value["mod_category_name"] => $value["status"]];
      }
      $detail["acl_detail"] = $customProp;
    }

    $detail["status"] = $detail["approval_term"];
    unset($detail["approval_term"]);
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
