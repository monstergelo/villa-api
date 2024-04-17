<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('BannerModel');
    $this->load->model('ArticleModel');
    $this->load->model('VillaModel');
    $this->load->model('VillaBannerModel');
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
  public function _list($postData, $limit = 0, $offset = 0){
    $experience = parent::_list($postData, $this);
    $banner = $this->BannerModel->getAll();
    $review = $this->VillaReviewModel->getAll();
    $article = $this->ArticleModel->getAll();
    $villa =  $this->VillaModel->getAll();
    foreach ($villa as $index => $value) {
      $villa_banner = $this->VillaBannerModel->getAll([
        "parent_id" => $value["id"]
      ]);
      $villa[$index]["villa_banner"] = $villa_banner;
    }

    //---mapping---
    $banner = array_map(function($val) {
      return [
        "position" => $val["position"],
        "dir_file" => $val["dir_file"],
        "type" => $val["type"],
      ];
    }, $banner);

    $experience = array_map(function($val) {
      return [
        "id" => $val["id"],
        "thumbnail" => !empty($val["service"]["service_image"]) ? $val["service"]["service_image"][0]["dir_image"] : null,
        "name" => !empty($val["service"]) ? $val["service"]["name"]: null,
      ];
    }, $experience);

    $villa = array_map(function($val) {
      return [
        "id" => $val["id"],
        "name" => $val["name"],
        "location" => $val["district"].", ".$val["province"],
        "price" => $val["price"],
        "num_bedrooms" => $val["num_bedrooms"],
        "num_bathrooms" => $val["num_bathrooms"],
        "thumbnail" => !empty($val["villa_banner"]) ? $val["villa_banner"][0]["dir_file"] : null,
      ];
    }, $villa);

    $review = array_map(function($val) {
      return [
        "guest_name" => $val["guest_name"],
        "city" => $val["city"],
        "comment" => $val["comment"],
      ];
    }, $review);

   
    $article = array_map(function($val) {
      //1: news, 2:guide, 3: tips
      $articleMapping = [
        1 => "news",
        2 => "destination guides",
        3 => "tips",
      ];
      return [
        "title" => $val["title"],
        "category" => $articleMapping[$val["category"]],
        "dir_thumbnail" => $val["dir_thumbnail"],
        "short_description" => $val["short_description"],
        "content_date" => $val["content_date"],
      ];
    }, $article);

    $data = [
      "banner" => $banner,
      "experience" => $experience,
      "villa" => $villa,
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
