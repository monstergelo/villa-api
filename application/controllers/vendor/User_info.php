<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_info extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('UserInfoModel');
    $this->load->model('UserInfoVillaModel');
    $this->load->model('AclModel');
    $this->load->model('VillaModel');
    $this->model = $this->UserInfoModel;
    $this->app_name = "Merchant";

    $this->relation = [
      [
        "name"  => "acl",
        "model" => $this->AclModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "acl_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "acl" => null,
        "username" => null,
        "employee_code" => null,
        "employee_name" => null,
        "profile_picture" => null,
        "email" => null,
        "status" => null,
        "date_inserted" => null,
      ],
      "detail" => [
        "acl" => null,
        "username" => null,
        "employee_code" => null,
        "employee_name" => null,
				"profile_picture" => null,
        "email" => null,
        "status" => null,
        "date_inserted" => null,
      ],
    ];
	}

  public function _list($postData, $option) {
    $list = $this->model->getVillaEmployee($postData, $option);

    return $list;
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
