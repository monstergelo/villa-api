<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('SettingModel');
    $this->model = $this->SettingModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];
	}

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
