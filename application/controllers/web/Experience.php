<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Experience extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaServiceModel');
    $this->load->model('VillaServiceFaqModel');
    $this->load->model('VillaModel');
    $this->load->model('ServiceModel');
    $this->load->model('ServiceDescriptionModel');
    $this->load->model('ServiceImageModel');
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
        "name"  => "villa_service_faq",
        "model" => $this->VillaServiceFaqModel,
        "type"  => "many",
        "from"  => ["villa_id", "service_code"],
        "to"    => ["parent_id", "service_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "service",
        "model" => $this->ServiceModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "service_code",
        "relation" => [
          [
            "name"  => "service_description",
            "model" => $this->ServiceDescriptionModel,
            "type"  => "many",
            "from"  => "service_id",
            "to"    => "id",
            "relation" => [],
            "cascade_delete" => false,
          ],
          [
            "name"  => "service_image",
            "model" => $this->ServiceImageModel,
            "type"  => "many",
            "from"  => "service_id",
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
        "price" => null,
        "unit" => null,
        "status" => null,
        "service_code" => null,
        "service" => null
      ],
      "detail" => [
        "parent_id" => null,
        "service_code" => null,
        "price" => null,
        "unit" => null,
        "content" => null,
        "status" => null,
        "service" => null,
        "villa_service_faq" => null
      ]
    ];
	}

  public function _list($postData, $option = []){
    $list = parent::_list($postData, $option);
    $data = array_map(function($item) {
      $has_description = !empty($item["service"]["service_description"]);
      $has_image = !empty($item["service"]["service_image"]);
      $villa = $this->model->getVilla($item["service"]["code"]);

      return [
        "id" => $item["id"],
        "name" => $item["service"]["name"],
        "title" => $has_description ? $item["service"]["service_description"][0]["title"] : null,
        "description" => $has_description ? $item["service"]["service_description"][0]["description"] : null,
        "first_image" => $has_image ? $item["service"]["service_image"][0] : null,
        "villa" => $villa,
      ];
    }, $list);

    return $data;
  }

  public function list_code() {
    $list = parent::_list([], []);
    $list = array_map(function($item){
      return [
        "id" => $item["id"],
        "code" => $item["service"]["code"],
        "name" => $item["service"]["name"],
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
