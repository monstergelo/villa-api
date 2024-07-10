<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Experience extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('GroupServiceModel');
    $this->load->model('GroupServiceDescriptionModel');
    $this->load->model('GroupServiceImageModel');
    $this->load->model('ServiceModel');
    $this->load->model('VillaServiceModel');
    $this->model = $this->GroupServiceModel ;

    $this->relation = [
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "many",
        "from"  => "group_code",
        "to"    => "code",
        "relation" => [],
        "cascade_delete" => false,
      ],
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
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "id" => null,
        "code" => null,
        "service" => null,
        "content" => null,
        "group_service_description" => null,
        "group_service_image" => null,
      ],
      "detail" => [
        "code" => null,
        "group_service_description" => null,
        "content" => null,
        "status" => null,
        "service" => null,
        "group_service_description" => null,
        "group_service_image" => null
      ]
    ];
	}

  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $detail["service"][0]["service_description"] = $detail["group_service_description"];
    $detail["service"][0]["service_image"] = $detail["group_service_image"];

    return [
      "parent_id" => 1,
      "service_code" => $detail["code"],
      "price" => 3500000,
      "unit" => "trip",
      "content" =>  $detail["content"],
      "status" =>  $detail["status"],
      "service" =>  $detail["service"][0],
      "villa_service_faq" => [],
    ];
  }

  public function _list($postData, $option = []){
    $list = parent::_list($postData, $option);
    $data = array_map(function($item) {
      $has_description = !empty($item["group_service_description"]);
      $has_image = !empty($item["group_service_image"]);
      $villa = $this->model->getVilla($item["code"]);

      return [
        "id" => $item["id"],
        "name" => $item["service"][0]["name"],
        "title" => $has_description ? $item["group_service_description"][0]["title"] : null,
        "description" => $item["content"] ?? null,
        "first_image" => $has_image ? $item["group_service_image"][0] : '',
        "villa" => $villa,
      ];
    }, $list);

    return $data;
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
    $list = $this->VillaServiceModel->getAll($postData, $option);
    $data = array_map(function($item) {

      return $item;
    }, $list);

    return $this->output
      ->set_status_header(200)
      ->set_content_type('application/json')
      ->set_output(json_encode($data));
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
