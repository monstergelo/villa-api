<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('MaintenanceModel');
    $this->load->model('MaintenanceToDoModel');
    $this->load->model('VillaModel');
    $this->model = $this->MaintenanceModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [

    ];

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
        "name"  => "maintenance_to_do",
        "model" => $this->MaintenanceToDoModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "list" => [
        "name" => null,
        "code" => null,
        "villa_code" => null,
        "villa_name" => null,
        "department" => null,
        "category" => null,
        "repeat_type" => null,
        "repeat_on" => null,
        "priority" => null,
        "description" => null,
        "status" => null,
        "date_last_updated" => null,
        "pic" => null
      ],
      "detail" => [
        "name" => null,
        "code" => null,
        "villa_code" => null,
        "villa_name" => null,
        "department" => null,
        "category" => null,
        "repeat_type" => null,
        "repeat_on" => null,
        "priority" => null,
        "description" => null,
        "status" => null,
        "date_last_updated" => null,
        "pic" => null,
        "maintenance_to_do" => null
      ]
    ];
	}

  public function _create($postData) {
    $code = $this->_generate_code("sm", "code");
    $postData["code"] = $code;

    return parent::_create($postData);
  }
//======================================================================
  public function _list_category($postData) {
    $list = $this->model->getCategory();

    $data = [];
    foreach ($list as $key => $value) {
      $data[$value["category"]] = $value["category"];
    }
    $data = array_values($data);

    return $data;
  }

  public function list_category(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $result = $this->FunctionWrapper(array($this, "_list_category"), [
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
