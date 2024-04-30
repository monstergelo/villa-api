<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ArticleModel');
    $this->model = $this->ArticleModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];

    $this->category_mapping = [
      1 => 'news',
      2 => 'guide',
      3 => 'tips',
    ];
	}

  public function _list($postData, $option) {
    $list = parent::_list($postData, $option);
    $mapping = $this->category_mapping;

    $list = array_map(function($item) use($mapping) {
      return array_merge($item, ["label" => $mapping[$item["category"]]]);
    }, $list);

    return $list;
  }

  public function _recommended() {
    $result = parent::_list(null, ["limit" => 3]); 

    $result = array_map(function($item) {
      return array_merge($item, ["category" => $this->category_mapping[$item["category"]]]);
    }, $result);

    return $result;
  }

  public function recommended() {
    $result = $this->FunctionWrapper(array($this, "_recommended"), [
      "postData" => [],
      "option" => []
    ]);

    return $result;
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
