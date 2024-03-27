<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('BannerModel');
    $this->load->model('ArticleModel');
    $this->load->model('VillaModel');
    $this->load->model('VillaReviewModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('ServiceModel');
    $this->load->model('ServiceDescriptionModel');
    $this->load->model('ServiceImageModel');
    $this->model = $this->VillaServiceModel;

    $this->relation = [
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
          ]
        ],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "service" => null
      ]
    ];
	}
//=========================================================================================================
  public function _list($postData){
    $experience = parent::_list($postData);
    $villa = $this->VillaModel->getAll([
      "is_featured" => 1
    ]);
    $banner = $this->BannerModel->getAll();
    $review = $this->VillaReviewModel->getAll();
    $article = $this->ArticleModel->getAll();
    $data = [
      "experience" => $experience,
      "villa" => $villa,
      "banner" => $banner,
      "review" => $review,
      "article" => $article,
    ];

    return $data;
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
